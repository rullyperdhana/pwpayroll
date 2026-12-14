<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\GoogleSsoClient;
use App\Libraries\PasswordPolicy;
use App\Libraries\TurnstileVerifier;
use App\Models\SkpdModel;
use App\Models\SystemSettingModel;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if ($this->session->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        $sysModel = new SystemSettingModel();
        $sysMap   = $sysModel->getMap();
        return view('auth/login', [
            'title'             => 'Masuk - PW-PAYROLL',
            'allowRegistration' => $sysMap['allow_registration'] ?? '1',
            'sysSettings'       => $sysMap,
        ]);
    }

    public function attemptLogin()
    {
        $username  = trim((string) $this->request->getPost('username'));
        $password  = (string) $this->request->getPost('password');
        $loginYear = (int) ($this->request->getPost('login_year') ?: 2027);
        $ip        = (string) $this->request->getIPAddress();

        if ($username === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Nama pengguna / NIP dan kata sandi wajib diisi.');
        }

        // Verifikasi Cloudflare Turnstile jika aktif
        $tsToken = (string) $this->request->getPost('cf-turnstile-response');
        $tsCheck = TurnstileVerifier::verify($tsToken, $ip);
        if (! $tsCheck['success']) {
            return redirect()->back()->withInput()->with('error', $tsCheck['message']);
        }

        $db          = \Config\Database::connect();
        $windowStart = date('Y-m-d H:i:s', time() - 900); // 15 minutes window
        $recentFails = (int) $db->table('login_attempts')
            ->where('success', 0)
            ->where('attempted_at >=', $windowStart)
            ->groupStart()
                ->where('ip_address', $ip)
                ->orWhere('username', $username)
            ->groupEnd()
            ->countAllResults();

        if ($recentFails >= 5) {
            AuditLogger::log('LOGIN_BLOCKED', "Percobaan login diblokir sementara (rate-limit) untuk akun {$username} dari IP {$ip}");
            return redirect()->back()->withInput()->with(
                'error',
                'Terlalu banyak percobaan login yang gagal (maksimal 5x). Silakan tunggu 15 menit sebelum mencoba kembali.'
            );
        }

        PasswordPolicy::ensureSchemaColumn();
        $userModel = new UserModel();
        $user      = $userModel->findByUsernameOrEmail($username);

        if (! $user || ! password_verify($password, $user['password'])) {
            $db->table('login_attempts')->insert([
                'ip_address'   => $ip,
                'username'     => substr($username, 0, 80),
                'success'      => 0,
                'attempted_at' => date('Y-m-d H:i:s'),
            ]);
            AuditLogger::log('LOGIN_FAILED', "Gagal login operator/admin untuk username: {$username}");
            return redirect()->back()->withInput()->with('error', 'Nama pengguna atau kata sandi tidak sesuai.');
        }

        if ($user['status'] === 'pending') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang menunggu verifikasi dan persetujuan Superadmin.');
        }

        if ($user['status'] === 'rejected') {
            return redirect()->back()->withInput()->with('error', 'Permohonan akun Anda ditolak oleh Administrator.');
        }

        $db->table('login_attempts')->insert([
            'ip_address'   => $ip,
            'username'     => substr($user['username'], 0, 80),
            'success'      => 1,
            'attempted_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->completeUserLogin($user, $loginYear, 'local');
    }

    /**
     * Redirect pengguna ke layar otorisasi Google OAuth 2.0.
     */
    public function googleRedirect()
    {
        if ($this->session->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        if (! GoogleSsoClient::isEnabled()) {
            return redirect()->to('/login')->with('error', 'Login Single Sign-On (Google) belum diaktifkan oleh Administrator.');
        }

        $state     = bin2hex(random_bytes(24));
        $loginYear = (int) ($this->request->getGet('year') ?: 0);

        $this->session->set([
            'google_sso_state'    => $state,
            'google_sso_state_ts' => time(),
            'google_sso_year'     => $loginYear,
        ]);

        return redirect()->to(GoogleSsoClient::buildAuthUrl($state));
    }

    /**
     * Callback Google OAuth 2.0: validasi state, profil terverifikasi, dan pencocokan akun PW-PAYROLL.
     */
    public function googleCallback()
    {
        if ($this->session->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        $errParam = trim((string) $this->request->getGet('error'));
        if ($errParam !== '') {
            $this->session->remove(['google_sso_state', 'google_sso_state_ts', 'google_sso_year']);
            return redirect()->to('/login')->with('error', 'Login dengan Google dibatalkan atau ditolak (' . $errParam . ').');
        }

        $reqState   = (string) $this->request->getGet('state');
        $savedState = (string) $this->session->get('google_sso_state');
        $stateTs    = (int) ($this->session->get('google_sso_state_ts') ?: 0);
        $loginYear  = (int) ($this->session->get('google_sso_year') ?: 0);

        $this->session->remove(['google_sso_state', 'google_sso_state_ts', 'google_sso_year']);

        if ($savedState === '' || $reqState === '' || ! hash_equals($savedState, $reqState) || (time() - $stateTs) > 600) {
            AuditLogger::log('LOGIN_SSO_FAILED', 'State OAuth Google tidak valid atau telah kedaluwarsa.');
            return redirect()->to('/login')->with('error', 'Sesi otorisasi Google tidak valid atau telah kedaluwarsa. Silakan coba klik Masuk dengan Google lagi.');
        }

        $code   = (string) $this->request->getGet('code');
        $result = GoogleSsoClient::exchangeCodeAndGetUser($code);
        if (empty($result['success'])) {
            AuditLogger::log('LOGIN_SSO_FAILED', 'Gagal verifikasi SSO Google: ' . ($result['message'] ?? 'unknown error'));
            return redirect()->to('/login')->with('error', $result['message'] ?? 'Gagal memverifikasi akun Google.');
        }

        $email = strtolower(trim((string) ($result['email'] ?? '')));
        PasswordPolicy::ensureSchemaColumn();
        $userModel = new UserModel();
        $matches   = $userModel->where('LOWER(email)', $email)->findAll();

        if (count($matches) > 1) {
            AuditLogger::log('LOGIN_SSO_FAILED', "Login SSO Google ditolak karena email {$email} terdaftar di lebih dari 1 akun.");
            return redirect()->to('/login')->with('error', 'Email Google (' . $email . ') terdaftar pada lebih dari satu akun. Hubungi Superadmin untuk merapikan data email.');
        }

        if (empty($matches)) {
            AuditLogger::log('LOGIN_SSO_FAILED', "Login SSO Google ditolak karena email {$email} belum terdaftar di tabel users.");
            return redirect()->to('/login')->with('error', 'Akun dengan email Google ' . $email . ' belum terdaftar di PW-PAYROLL. Pastikan alamat email Anda sudah diisi pada menu Pengguna (/users).');
        }

        $user = $matches[0];
        if ($user['status'] === 'pending') {
            return redirect()->to('/login')->with('error', 'Akun Anda sedang menunggu verifikasi dan persetujuan Superadmin.');
        }

        if ($user['status'] === 'rejected') {
            return redirect()->to('/login')->with('error', 'Permohonan akun Anda ditolak oleh Administrator.');
        }

        $ip = (string) $this->request->getIPAddress();
        \Config\Database::connect()->table('login_attempts')->insert([
            'ip_address'   => $ip,
            'username'     => substr($user['username'], 0, 80),
            'success'      => 1,
            'attempted_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->completeUserLogin($user, $loginYear, 'google');
    }

    /**
     * Selesaikan pembuatan sesi login user untuk login lokal maupun SSO Google.
     */
    private function completeUserLogin(array $user, int $loginYear, string $method = 'local')
    {
        UserModel::ensureVerifikatorSkpdSchema();
        $namaSkpd      = 'Pemerintah Provinsi Kalimantan Selatan';
        $verifSkpdRaw  = (string) ($user['verifikator_skpd_ids'] ?? '');
        if (($user['role'] ?? '') === 'verifikator') {
            $vIds = UserModel::parseSkpdIds($verifSkpdRaw);
            if (count($vIds) === 1) {
                $skpd = (new SkpdModel())->find($vIds[0]);
                $namaSkpd = $skpd ? (string) $skpd['nama_skpd'] : '1 SKPD Binaan Verifikator';
            } elseif (count($vIds) > 1) {
                $namaSkpd = count($vIds) . ' SKPD Binaan Verifikator';
            } else {
                $namaSkpd = 'Seluruh SKPD Pemprov Kalsel';
            }
        } elseif (! empty($user['institution']) && is_numeric($user['institution'])) {
            $skpdModel = new SkpdModel();
            $skpd      = $skpdModel->find((int) $user['institution']);
            if ($skpd) {
                $namaSkpd = $skpd['nama_skpd'];
            }
        }

        $sysModel    = new SystemSettingModel();
        $defaultYear = (int) ($sysModel->getVal('active_fiscal_year', '2027') ?: 2027);
        $lockFySkpd  = $sysModel->getVal('lock_fiscal_year_skpd', '0') === '1';
        $rawEnabled  = trim((string) $sysModel->getVal('enabled_fiscal_years', ''));
        $enabledYrs  = [];
        if ($rawEnabled !== '') {
            foreach (explode(',', $rawEnabled) as $yp) {
                $yi = (int) trim($yp);
                if ($yi >= 2020 && $yi <= 2035) {
                    $enabledYrs[] = $yi;
                }
            }
        }
        if (empty($enabledYrs)) {
            $enabledYrs = [$defaultYear];
        } elseif (! in_array($defaultYear, $enabledYrs, true)) {
            $enabledYrs[] = $defaultYear;
        }
        $isAdminRole = in_array((string) ($user['role'] ?? ''), ['superadmin', 'admin'], true);

        if (($lockFySkpd && ! $isAdminRole) || ! in_array($loginYear, $enabledYrs, true)) {
            $loginYear = $defaultYear;
        }

        $mustChangePwd = (int) ($user['must_change_password'] ?? 0);

        $this->session->regenerate(true);
        $this->session->set([
            'logged_in'            => true,
            'user_id'              => (int) $user['id'],
            'username'             => $user['username'],
            'email'                => $user['email'],
            'role'                 => $user['role'],
            'institution'          => $user['institution'],
            'verifikator_skpd_ids' => $verifSkpdRaw,
            'nama_skpd'            => $namaSkpd,
            'profile_photo'        => $user['profile_photo'],
            'login_year'           => $loginYear,
            'must_change_password' => $mustChangePwd,
            'login_method'         => $method,
        ]);

        if ($method === 'google') {
            AuditLogger::log('LOGIN_SSO_SUCCESS', "Pengguna {$user['username']} ({$user['role']}) berhasil masuk via SSO Google ({$user['email']}, TA {$loginYear})", 'users', (int) $user['id']);
        } else {
            AuditLogger::log('LOGIN_SUCCESS', "Pengguna {$user['username']} ({$user['role']}) berhasil masuk ke sistem (TA {$loginYear})", 'users', (int) $user['id']);
        }

        if ($mustChangePwd === 1) {
            return redirect()->to('/profile?force_pwd=1')->with(
                'warning',
                'Selamat datang! Demi keamanan akun, Anda wajib mengganti kata sandi awal sebelum menggunakan aplikasi.'
            );
        }

        return redirect()->to('/dashboard')->with('success', 'Selamat datang kembali, ' . $user['username'] . '!');
    }

    public function register()
    {
        if ($this->session->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        $sysModel = new SystemSettingModel();
        $sysMap = $sysModel->getMap();
        if (($sysMap['allow_registration'] ?? '1') !== '1') {
            return redirect()->to('/login')->with('error', 'Pendaftaran akun operator mandiri sedang dinonaktifkan oleh Administrator.');
        }

        $skpdModel = new SkpdModel();
        return view('auth/register', [
            'title'       => 'Daftar Operator - PW-PAYROLL',
            'skpdList'    => $skpdModel->getOrderedForDropdown(),
            'sysSettings' => $sysMap,
        ]);
    }

    public function attemptRegister()
    {
        $sysModel = new SystemSettingModel();
        if ($sysModel->getVal('allow_registration', '1') !== '1') {
            return redirect()->to('/login')->with('error', 'Pendaftaran akun operator mandiri sedang dinonaktifkan oleh Administrator.');
        }

        // Verifikasi Cloudflare Turnstile jika aktif
        $ip      = (string) $this->request->getIPAddress();
        $tsToken = (string) $this->request->getPost('cf-turnstile-response');
        $tsCheck = TurnstileVerifier::verify($tsToken, $ip);
        if (! $tsCheck['success']) {
            return redirect()->back()->withInput()->with('error', $tsCheck['message']);
        }

        $username    = trim((string) $this->request->getPost('username'));
        $email       = trim((string) $this->request->getPost('email'));
        $password    = (string) $this->request->getPost('password');
        $institution = trim((string) $this->request->getPost('institution'));

        if ($username === '' || $email === '' || $password === '' || $institution === '') {
            return redirect()->back()->withInput()->with('error', 'Seluruh kolom wajib diisi.');
        }

        $pwdCheck = PasswordPolicy::validate($password);
        if (! $pwdCheck['valid']) {
            return redirect()->back()->withInput()->with('error', $pwdCheck['message']);
        }

        $userModel = new UserModel();
        if ($userModel->where('username', $username)->first()) {
            return redirect()->back()->withInput()->with('error', 'Nama pengguna / NIP sudah terdaftar.');
        }
        if ($userModel->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Alamat email sudah terdaftar.');
        }

        $file = $this->request->getFile('upload_file');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return redirect()->back()->withInput()->with('error', 'SK Penunjukan / Surat Tugas (PDF) wajib diunggah.');
        }
        if ($file->getError() === UPLOAD_ERR_INI_SIZE || $file->getError() === UPLOAD_ERR_FORM_SIZE) {
            return redirect()->back()->withInput()->with('error', 'Ukuran file SK Penunjukan maksimal 2 MB.');
        }
        if (! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengunggah file SK Penunjukan. Pastikan file berformat PDF dan berukuran maksimal 2 MB.');
        }

        $ext = strtolower($file->getClientExtension());
        if ($ext !== 'pdf' || ! in_array($file->getMimeType(), ['application/pdf', 'application/x-pdf'], true)) {
            return redirect()->back()->withInput()->with('error', 'Format dokumen SK tidak valid. Harap unggah khusus file PDF asli.');
        }

        $tmpPath = $file->getTempName();
        $magic   = '';
        if ($tmpPath !== '' && is_readable($tmpPath)) {
            $fh = @fopen($tmpPath, 'rb');
            if ($fh !== false) {
                $magic = (string) fread($fh, 5);
                fclose($fh);
            }
        }
        if ($magic !== '%PDF-') {
            return redirect()->back()->withInput()->with('error', 'Format dokumen SK tidak valid. Harap unggah file PDF asli.');
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return redirect()->back()->withInput()->with('error', 'Ukuran file SK Penunjukan maksimal 2 MB.');
        }

        $uploadPath = FCPATH . 'uploads';
        if (! is_dir($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }
        $uploadedFileName = $file->getRandomName();
        $file->move($uploadPath, $uploadedFileName);

        $newUserId = (int) $userModel->insert([
            'username'    => $username,
            'email'       => $email,
            'password'    => password_hash($password, PASSWORD_BCRYPT),
            'role'        => 'operator',
            'institution' => $institution,
            'app_access'  => 'payroll',
            'status'      => 'pending',
            'upload_file' => $uploadedFileName,
        ], true);

        AuditLogger::log('REGISTER_OPERATOR', "Pendaftaran akun operator baru: {$username} (SKPD ID #{$institution})", 'users', $newUserId);

        return redirect()->to('/login')->with('success', 'Pendaftaran berhasil dikirim! Silakan tunggu persetujuan Superadmin sebelum login.');
    }

    public function switchYear()
    {
        if ($this->fiscalYearLocked || count($this->enabledFiscalYears) <= 1) {
            return redirect()->back()->with('error', 'Tahun anggaran aktif saat ini hanya TA ' . $this->defaultFiscalYear . '.');
        }
        $year = (int) $this->request->getPost('year');
        if (! in_array($year, $this->enabledFiscalYears, true)) {
            return redirect()->back()->with('error', 'Tahun anggaran ' . $year . ' sedang dinonaktifkan oleh Administrator.');
        }
        $this->session->set('login_year', $year);
        return redirect()->back()->with('success', 'Tahun anggaran diubah ke ' . $year . '.');
    }

    public function profile()
    {
        return $this->render('auth/profile', [
            'title'      => 'Profil & Keamanan Akun',
            'activeMenu' => 'profile',
        ]);
    }

    public function updatePassword()
    {
        PasswordPolicy::ensureSchemaColumn();

        $currentPwd = (string) $this->request->getPost('current_password');
        $newPwd     = (string) $this->request->getPost('new_password');
        $confirmPwd = (string) $this->request->getPost('confirm_password');

        $pwdCheck = PasswordPolicy::validate($newPwd);
        if (! $pwdCheck['valid']) {
            return redirect()->back()->with('error', $pwdCheck['message']);
        }
        if ($newPwd !== $confirmPwd) {
            return redirect()->back()->with('error', 'Konfirmasi kata sandi baru tidak cocok.');
        }
        if ($newPwd === $currentPwd) {
            return redirect()->back()->with('error', 'Kata sandi baru tidak boleh sama dengan kata sandi saat ini.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($this->session->get('user_id'));

        if (! $user || ! password_verify($currentPwd, $user['password'])) {
            return redirect()->back()->with('error', 'Kata sandi saat ini salah.');
        }

        $wasForced = ((int) $this->session->get('must_change_password') === 1) || ((int) ($user['must_change_password'] ?? 0) === 1);

        $userModel->update($user['id'], [
            'password'             => password_hash($newPwd, PASSWORD_BCRYPT),
            'must_change_password' => 0,
            'password_changed_at'  => date('Y-m-d H:i:s'),
        ]);

        $this->session->set('must_change_password', 0);
        $this->session->regenerate(true);

        AuditLogger::log('UPDATE_PASSWORD', "Pengguna {$user['username']} memperbarui kata sandi akun", 'users', (int) $user['id']);

        if ($wasForced) {
            return redirect()->to('/dashboard')->with('success', 'Kata sandi baru berhasil disimpan. Akun Anda kini aktif penuh.');
        }

        return redirect()->back()->with('success', 'Kata sandi berhasil diperbarui.');
    }

    public function logout()
    {
        if ($this->session->get('logged_in')) {
            AuditLogger::log('LOGOUT', 'Pengguna keluar dari sistem PW-PAYROLL', 'users', (int) $this->session->get('user_id'));
        }
        $this->session->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sistem.');
    }
}
