<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\WhatsAppGateway;
use App\Models\BankAccountLogModel;
use App\Models\BankAccountSubmissionModel;
use App\Models\PaymentModel;
use App\Models\PegawaiModel;
use App\Models\ReportSettingModel;

class PortalPegawaiController extends BaseController
{
    public function login()
    {
        if ($this->session->get('portal_logged_in')) {
            return redirect()->to('/portal-pegawai/dashboard');
        }

        return view('portal/login', [
            'title' => 'Portal Mandiri Pegawai PPPK-PW — Pemprov Kalsel',
        ]);
    }

    public function attemptLogin()
    {
        $nip        = preg_replace('/\s+/', '', (string) $this->request->getPost('nip'));
        $credential = trim((string) $this->request->getPost('credential'));
        $ip         = (string) $this->request->getIPAddress();
        $fromTab    = $this->request->getPost('from_login_tab') === '1';
        $failBack   = static fn () => $fromTab ? redirect()->to('/login?tab=pegawai') : redirect()->back();

        if ($nip === '' || $credential === '') {
            return $failBack()->withInput()->with('error', 'NIP PPPK-PW dan Tanggal Lahir / NIK wajib diisi.');
        }

        $db          = \Config\Database::connect();
        $windowStart = date('Y-m-d H:i:s', time() - 900);
        $failCount   = (int) $db->table('login_attempts')
            ->where('success', 0)
            ->where('attempted_at >=', $windowStart)
            ->groupStart()
                ->where('ip_address', $ip)
                ->orWhere('username', 'portal:' . $nip)
            ->groupEnd()
            ->countAllResults();

        if ($failCount >= 5) {
            return $failBack()->withInput()->with('error', 'Terlalu banyak percobaan gagal. Silakan tunggu 15 menit sebelum mencoba kembali.');
        }

        $pegModel = new PegawaiModel();
        $emp      = $pegModel->where('nip', $nip)->first();

        $matched = false;
        if ($emp) {
            $credClean = preg_replace('/[^0-9\-]/', '', $credential);
            $tglDb     = trim((string) ($emp['tgl_lahir'] ?? '')); // YYYY-MM-DD
            $nikDb     = preg_replace('/\s+/', '', (string) ($emp['nik'] ?? ''));

            if ($nikDb !== '' && strlen($credClean) >= 15 && hash_equals($nikDb, $credClean)) {
                $matched = true;
            } elseif ($tglDb !== '' && $tglDb !== '0000-00-00') {
                $ts = strtotime($tglDb);
                $variants = array_filter([
                    $tglDb,
                    $ts ? date('d-m-Y', $ts) : '',
                    $ts ? date('dmY', $ts) : '',
                    $ts ? date('Ymd', $ts) : '',
                ]);
                if (in_array($credClean, $variants, true)) {
                    $matched = true;
                }
            }
        }

        $db->table('login_attempts')->insert([
            'ip_address'   => $ip,
            'username'     => 'portal:' . substr($nip, 0, 30),
            'success'      => $matched ? 1 : 0,
            'attempted_at' => date('Y-m-d H:i:s'),
        ]);

        if (! $matched) {
            return $failBack()->withInput()->with('error', 'NIP PPPK-PW atau Tanggal Lahir / NIK KTP tidak sesuai.');
        }

        $this->session->set([
            'portal_logged_in' => true,
            'portal_emp_id'    => (int) $emp['id'],
            'portal_nip'       => $emp['nip'],
            'portal_nama'      => $emp['nama'],
        ]);

        AuditLogger::log('PORTAL_LOGIN', "Pegawai {$emp['nama']} ({$emp['nip']}) masuk ke Portal Mandiri", 'pegawai_pw', (int) $emp['id']);

        return redirect()->to('/portal-pegawai/dashboard');
    }

    public function dashboard()
    {
        if (! $this->session->get('portal_logged_in')) {
            return redirect()->to('/portal-pegawai')->with('error', 'Silakan masuk menggunakan NIP dan Tanggal Lahir / NIK Anda.');
        }

        $empId = (int) $this->session->get('portal_emp_id');
        $db    = \Config\Database::connect();

        $emp = $db->table('pegawai_pw p')
            ->select('p.*, s.nama_skpd, s.kode_skpd, s.sumber_dana AS skpd_sumber_dana')
            ->join('skpd s', 's.id_skpd = p.idskpd', 'left')
            ->where('p.id', $empId)
            ->get()
            ->getRowArray();

        if (! $emp) {
            $this->session->remove(['portal_logged_in', 'portal_emp_id', 'portal_nip', 'portal_nama']);
            return redirect()->to('/portal-pegawai')->with('error', 'Data pegawai tidak ditemukan.');
        }

        $slips = $db->query(
            "SELECT d.*, p.id AS payment_id, p.month, p.year, p.payment_date, p.workflow_status, p.no_sp2d,
                    r.kode_sub_giat, r.nama_sub_giat, s.nama_skpd
             FROM tb_payment_detail d
             JOIN tb_payment p ON p.id = d.payment_id
             JOIN rka_settings r ON r.id = p.rka_id
             JOIN pptk_settings pt ON pt.id = r.pptk_id
             JOIN skpd s ON s.id_skpd = pt.skpd_id
             WHERE d.employee_id = ?
             ORDER BY p.year DESC, p.month DESC",
            [$empId]
        )->getResultArray();

        $thrList = $db->query(
            "SELECT d.*, t.year, t.payment_date, t.workflow_status, t.no_sp2d
             FROM tb_thr_detail d
             JOIN tb_thr t ON t.id = d.thr_id
             WHERE d.employee_id = ?
             ORDER BY t.year DESC",
            [$empId]
        )->getResultArray();

        $gaji13List = $db->query(
            "SELECT d.*, g.year, g.payment_date, g.workflow_status, g.no_sp2d
             FROM tb_gaji13_detail d
             JOIN tb_gaji13 g ON g.id = d.gaji13_id
             WHERE d.employee_id = ?
             ORDER BY g.year DESC",
            [$empId]
        )->getResultArray();

        return view('portal/dashboard', [
            'title'      => 'Portal Slip Gaji & SKP — ' . $emp['nama'],
            'emp'        => $emp,
            'slips'      => $slips,
            'thrList'    => $thrList,
            'gaji13List' => $gaji13List,
        ]);
    }

    public function printSlip(int $paymentId)
    {
        if (! $this->session->get('portal_logged_in')) {
            return redirect()->to('/portal-pegawai')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $empId        = (int) $this->session->get('portal_emp_id');
        $paymentModel = new PaymentModel();
        $header       = $paymentModel->getFullHeader($paymentId);
        if (! $header) {
            return redirect()->to('/portal-pegawai/dashboard')->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $details  = $paymentModel->getDetails($paymentId);
        $selected = null;
        foreach ($details as $d) {
            if ((int) $d['employee_id'] === $empId) {
                $selected = $d;
                break;
            }
        }
        if (! $selected) {
            return redirect()->to('/portal-pegawai/dashboard')->with('error', 'Slip gaji tidak ditemukan untuk akun Anda.');
        }

        $repModel = new ReportSettingModel();
        return view('payment/print_slip', [
            'header'        => $header,
            'slip'          => $selected,
            'reportSetting' => $repModel->getBySkpd((int) $header['skpd_id']),
        ]);
    }

    public function printSkp()
    {
        $empId = 0;
        if ($this->session->get('portal_logged_in')) {
            $empId = (int) $this->session->get('portal_emp_id');
        } elseif ($this->session->get('logged_in') && $this->request->getGet('emp_id')) {
            $reqEmp = (new PegawaiModel())->find((int) $this->request->getGet('emp_id'));
            if ($reqEmp && $this->canAccessSkpd((int) $reqEmp['idskpd'])) {
                $empId = (int) $reqEmp['id'];
            }
        }

        if ($empId <= 0) {
            return redirect()->to('/portal-pegawai')->with('error', 'Silakan masuk terlebih dahulu untuk mencetak SKP.');
        }

        $db  = \Config\Database::connect();
        $emp = $db->table('pegawai_pw p')
            ->select('p.*, s.nama_skpd, s.kode_skpd, s.sumber_dana AS skpd_sumber_dana')
            ->join('skpd s', 's.id_skpd = p.idskpd', 'left')
            ->where('p.id', $empId)
            ->get()
            ->getRowArray();

        if (! $emp) {
            return redirect()->to('/portal-pegawai')->with('error', 'Pegawai tidak ditemukan.');
        }

        $latestSlip = $db->query(
            "SELECT d.*, p.month, p.year, p.payment_date
             FROM tb_payment_detail d
             JOIN tb_payment p ON p.id = d.payment_id
             WHERE d.employee_id = ?
             ORDER BY p.year DESC, p.month DESC LIMIT 1",
            [$empId]
        )->getRowArray();

        $year     = (int) ($latestSlip['year'] ?? 2027);
        $repModel = new ReportSettingModel();

        return view('portal/print_skp', [
            'emp'           => $emp,
            'latestSlip'    => $latestSlip,
            'year'          => $year,
            'reportSetting' => $repModel->getBySkpd((int) $emp['idskpd']),
        ]);
    }

    public function logout()
    {
        $this->session->remove(['portal_logged_in', 'portal_emp_id', 'portal_nip', 'portal_nama']);
        return redirect()->to('/portal-pegawai')->with('success', 'Anda telah keluar dari Portal Pegawai.');
    }

    /**
     * Public QR Code Document Verification Endpoint (/verify-slip?t=...)
     */
    public function verifySlip()
    {
        $token  = trim((string) $this->request->getGet('t'));
        $parsed = $token !== '' ? parse_slip_token($token) : null;
        $record = null;

        if ($parsed !== null) {
            $db = \Config\Database::connect();
            if ($parsed['type'] === 'M') {
                $record = $db->query(
                    "SELECT d.*, p.month, p.year, p.payment_date, p.workflow_status, p.no_sp2d,
                            e.nip, e.nama, e.jabatan, s.nama_skpd
                     FROM tb_payment_detail d
                     JOIN tb_payment p ON p.id = d.payment_id
                     JOIN pegawai_pw e ON e.id = d.employee_id
                     JOIN rka_settings r ON r.id = p.rka_id
                     JOIN pptk_settings pt ON pt.id = r.pptk_id
                     JOIN skpd s ON s.id_skpd = pt.skpd_id
                     WHERE d.payment_id = ? AND d.employee_id = ? LIMIT 1",
                    [$parsed['doc_id'], $parsed['emp_id']]
                )->getRowArray();
                if ($record) {
                    $record['jenis_dokumen'] = 'Slip Gaji Bulanan PPPK Paruh Waktu';
                    $record['periode_label'] = bulan_indo((int) $record['month']) . ' ' . $record['year'];
                }
            } elseif ($parsed['type'] === 'S') {
                $emp = $db->table('pegawai_pw p')
                    ->select('p.*, s.nama_skpd')
                    ->join('skpd s', 's.id_skpd = p.idskpd', 'left')
                    ->where('p.id', $parsed['emp_id'])
                    ->get()
                    ->getRowArray();
                if ($emp) {
                    $gp  = (float) ($emp['gapok'] ?? 0);
                    $tj  = (float) ($emp['tunjangan'] ?? 0);
                    $pot = (float) ($emp['pajak'] ?? 0) + (float) ($emp['iwp'] ?? 0) + (float) ($emp['potongan'] ?? 0);
                    $record = [
                        'jenis_dokumen'   => 'Surat Keterangan Penghasilan (SKP) PPPK-PW',
                        'periode_label'   => 'Tahun Anggaran ' . $parsed['doc_id'],
                        'nama'            => $emp['nama'],
                        'nip'             => $emp['nip'],
                        'jabatan'         => $emp['jabatan'],
                        'nama_skpd'       => $emp['nama_skpd'] ?: $emp['skpd'],
                        'total_amount'    => ($gp + $tj) - $pot,
                        'workflow_status' => 'verified',
                        'payment_date'    => date('Y-m-d'),
                    ];
                }
            }
        }

        return view('portal/verify_slip', [
            'title'   => 'Verifikasi Dokumen Elektronik — PW-PAYROLL Pemprov Kalsel',
            'token'   => $token,
            'isValid' => ($parsed !== null && $record !== null),
            'record'  => $record,
        ]);
    }

    /**
     * Halaman Pengelolaan Rekening & Kontak di Portal Mandiri Pegawai.
     */
    public function rekening()
    {
        if (! $this->session->get('portal_logged_in')) {
            return redirect()->to('/portal-pegawai')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $empId = (int) $this->session->get('portal_emp_id');
        $db    = \Config\Database::connect();

        $emp = $db->table('pegawai_pw p')
            ->select('p.*, s.nama_skpd')
            ->join('skpd s', 's.id_skpd = p.idskpd', 'left')
            ->where('p.id', $empId)
            ->get()
            ->getRowArray();

        if (! $emp) {
            return redirect()->to('/portal-pegawai')->with('error', 'Data pegawai tidak ditemukan.');
        }

        $submModel   = new BankAccountSubmissionModel();
        $submissions = $submModel->getRecentByEmployee($empId, 10);
        $pending     = $submModel->where('employee_id', $empId)->where('status', 'pending')->first();

        return view('portal/rekening', [
            'title'       => 'Pembaruan & Riwayat Rekening Bank Kalsel — ' . $emp['nama'],
            'emp'         => $emp,
            'submissions' => $submissions,
            'pending'     => $pending,
        ]);
    }

    /**
     * Simpan Pengajuan Rekening Bank dari Portal Mandiri (Skema 3).
     */
    public function saveRekening()
    {
        if (! $this->session->get('portal_logged_in')) {
            return redirect()->to('/portal-pegawai')->with('error', 'Sesi Anda telah berakhir.');
        }

        $empId = (int) $this->session->get('portal_emp_id');
        $db    = \Config\Database::connect();

        $emp = $db->table('pegawai_pw p')
            ->select('p.*, s.nama_skpd')
            ->join('skpd s', 's.id_skpd = p.idskpd', 'left')
            ->where('p.id', $empId)
            ->get()
            ->getRowArray();

        if (! $emp) {
            return redirect()->to('/portal-pegawai')->with('error', 'Data pegawai tidak valid.');
        }

        $submModel = new BankAccountSubmissionModel();
        if ($submModel->hasPendingSubmission($empId)) {
            return redirect()->back()->with('error', 'Anda masih memiliki permohonan rekening yang sedang dalam antrean verifikasi operator.');
        }

        $noRekBaru        = preg_replace('/\D/', '', (string) $this->request->getPost('no_rek_baru'));
        $noRekBaruConfirm = preg_replace('/\D/', '', (string) $this->request->getPost('no_rek_baru_confirm'));
        $namaRekBaru      = strtoupper(trim((string) $this->request->getPost('nama_rek_baru')));
        $noHpBaru         = trim((string) $this->request->getPost('no_hp_baru'));
        $alasan           = trim((string) $this->request->getPost('alasan'));
        $ip               = (string) $this->request->getIPAddress();
        $userAgent        = substr((string) ($this->request->getUserAgent() ?? ''), 0, 250);

        // Validasi Nomor Rekening
        if (strlen($noRekBaru) < 8 || strlen($noRekBaru) > 20) {
            return redirect()->back()->withInput()->with('error', 'Nomor rekening Bank Kalsel harus berupa angka 8–20 digit.');
        }

        if ($noRekBaru !== $noRekBaruConfirm) {
            return redirect()->back()->withInput()->with('error', 'Konfirmasi nomor rekening tidak sama.');
        }

        if (strlen($namaRekBaru) < 3) {
            return redirect()->back()->withInput()->with('error', 'Nama pemilik rekening wajib diisi sesuai buku tabungan.');
        }

        $cleanPhone = WhatsAppGateway::normalizePhone($noHpBaru);
        if (! $cleanPhone || strlen($cleanPhone) < 10) {
            return redirect()->back()->withInput()->with('error', 'Nomor WhatsApp tidak valid.');
        }

        // Anti-Fraud
        $duplicate = $db->table('pegawai_pw')
            ->select('id, nip, nama')
            ->where('no_rekening', $noRekBaru)
            ->where('id !=', $empId)
            ->where('status_aktif', 'Aktif')
            ->get()
            ->getRowArray();

        if ($duplicate) {
            return redirect()->back()->withInput()->with('error', 'Nomor rekening tersebut sudah terdaftar pada pegawai lain di sistem. Demi keamanan, penggunaan rekening bersama tidak diizinkan.');
        }

        // Berkas Foto Buku Tabungan
        $file = $this->request->getFile('file_buku_tabungan');
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->withInput()->with('error', 'Foto buku tabungan Bank Kalsel wajib diunggah.');
        }

        $validMimes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
        if (! in_array($file->getMimeType(), $validMimes, true)) {
            return redirect()->back()->withInput()->with('error', 'Format berkas harus JPG, PNG, atau PDF.');
        }

        if ($file->getSizeByUnit('kb') > 2048) {
            return redirect()->back()->withInput()->with('error', 'Ukuran foto maksimal 2 MB.');
        }

        $uploadDir = FCPATH . 'uploads/buku_tabungan';
        if (! is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }

        $ext      = $file->guessExtension() ?: 'jpg';
        $filename = 'buku_' . $empId . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move($uploadDir, $filename);

        $currentRek = trim((string) ($emp['no_rekening'] ?? ''));
        $isPerdana  = ($currentRek === '');
        $skpdNama   = (string) ($emp['nama_skpd'] ?: $emp['skpd']);

        if ($isPerdana) {
            // KONDISI A: AKTIVASI PERDANA (LANGSUNG AKTIF)
            $db->table('pegawai_pw')->where('id', $empId)->update([
                'no_rekening'   => $noRekBaru,
                'nama_bank'     => 'BANK KALSEL',
                'nama_rekening' => $namaRekBaru,
                'no_hp'         => $cleanPhone,
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);

            $logModel = new BankAccountLogModel();
            $logModel->insert([
                'employee_id'         => $empId,
                'nip'                 => $emp['nip'],
                'nama'                => $emp['nama'],
                'skpd_id'             => (int) $emp['idskpd'],
                'nama_skpd'           => $skpdNama,
                'bank_lama'           => '-',
                'no_rek_lama'         => '-',
                'nama_rek_lama'       => '-',
                'bank_baru'           => 'BANK KALSEL',
                'no_rek_baru'         => $noRekBaru,
                'nama_rek_baru'       => $namaRekBaru,
                'alasan'              => 'Aktivasi rekening perdana mandiri via Portal',
                'file_buku_tabungan'  => $filename,
                'changed_by_user_id'  => null,
                'changed_by_username' => 'PORTAL: ' . $emp['nip'],
                'ip_address'          => $ip,
                'created_at'          => date('Y-m-d H:i:s'),
            ]);

            $submModel->insert([
                'employee_id'          => $empId,
                'nip'                  => $emp['nip'],
                'nama'                 => $emp['nama'],
                'skpd_id'              => (int) $emp['idskpd'],
                'nama_skpd'            => $skpdNama,
                'submission_type'      => 'aktivasi_awal',
                'bank_lama'            => null,
                'no_rek_lama'          => null,
                'nama_rek_lama'        => null,
                'no_hp_lama'           => $emp['no_hp'] ?: null,
                'bank_baru'            => 'BANK KALSEL',
                'no_rek_baru'          => $noRekBaru,
                'nama_rek_baru'        => $namaRekBaru,
                'no_hp_baru'           => $cleanPhone,
                'alasan'               => 'Aktivasi rekening perdana mandiri via Portal',
                'file_buku_tabungan'   => $filename,
                'status'               => 'approved',
                'catatan_verifikator'  => 'Aktivasi rekening perdana mandiri diverifikasi otomatis oleh sistem.',
                'verified_by_user_id'  => null,
                'verified_by_username' => 'SISTEM (AUTO-VERIFIED)',
                'verified_at'          => date('Y-m-d H:i:s'),
                'ip_address'           => $ip,
                'user_agent'           => $userAgent,
                'created_at'           => date('Y-m-d H:i:s'),
            ]);

            $waMessage = "Halo Bapak/Ibu *{$emp['nama']}*,\n\n"
                       . "Selamat! Aktivasi rekening Bank Kalsel Anda telah *BERHASIL & LANGSUNG AKTIF*.\n\n"
                       . "📋 *Rincian Rekening:* \n"
                       . "• Bank: BANK KALSEL\n"
                       . "• No. Rekening: *{$noRekBaru}*\n"
                       . "• Atas Nama: {$namaRekBaru}\n"
                       . "• No. WhatsApp: {$cleanPhone}\n\n"
                       . "Data telah tersimpan di sistem PW-PAYROLL untuk penyaluran gaji berikutnya.";
            WhatsAppGateway::sendSingle($cleanPhone, $waMessage);

            AuditLogger::log('AKTIVASI_REKENING_PERDANA', "Pegawai {$emp['nama']} ({$emp['nip']}) aktivasi rekening perdana Bank Kalsel: {$noRekBaru}", 'pegawai_pw', $empId);

            return redirect()->to('/portal-pegawai/rekening')->with('success', 'Aktivasi rekening perdana berhasil! Rekening Bank Kalsel Anda telah aktif.');
        } else {
            // KONDISI B: PERUBAHAN REKENING (PENDING VERIFIKASI)
            if (empty($alasan)) {
                return redirect()->back()->withInput()->with('error', 'Alasan perubahan rekening wajib diisi.');
            }

            $submId = $submModel->insert([
                'employee_id'          => $empId,
                'nip'                  => $emp['nip'],
                'nama'                 => $emp['nama'],
                'skpd_id'              => (int) $emp['idskpd'],
                'nama_skpd'            => $skpdNama,
                'submission_type'      => 'perubahan_rekening',
                'bank_lama'            => $emp['nama_bank'] ?: 'BANK KALSEL',
                'no_rek_lama'          => $emp['no_rekening'],
                'nama_rek_lama'        => $emp['nama_rekening'],
                'no_hp_lama'           => $emp['no_hp'] ?: null,
                'bank_baru'            => 'BANK KALSEL',
                'no_rek_baru'          => $noRekBaru,
                'nama_rek_baru'        => $namaRekBaru,
                'no_hp_baru'           => $cleanPhone,
                'alasan'               => $alasan,
                'file_buku_tabungan'   => $filename,
                'status'               => 'pending',
                'catatan_verifikator'  => null,
                'ip_address'           => $ip,
                'user_agent'           => $userAgent,
                'created_at'           => date('Y-m-d H:i:s'),
            ]);

            $waMessage = "Halo Bapak/Ibu *{$emp['nama']}*,\n\n"
                       . "Pengajuan perubahan rekening Bank Kalsel Anda telah kami terima (*ID Antrean: #{$submId}*).\n\n"
                       . "🔒 *Rincian Pengajuan:* \n"
                       . "• Rekening Lama: {$emp['no_rekening']} ({$emp['nama_rekening']})\n"
                       . "• Rekening Baru: *{$noRekBaru}* ({$namaRekBaru})\n"
                       . "• Alasan: {$alasan}\n"
                       . "• Status: *MENUNGGU VERIFIKASI OPERATOR SKPD*\n\n"
                       . "Demi integritas data penyaluran gaji, rekening akan aktif setelah diverifikasi operator SKPD/BPKAD.";
            WhatsAppGateway::sendSingle($cleanPhone, $waMessage);

            AuditLogger::log('PENGAJUAN_GANTI_REKENING', "Pegawai {$emp['nama']} ({$emp['nip']}) mengajukan ganti rekening ke {$noRekBaru} (ID: #{$submId})", 'bank_account_submissions', (int) $submId);

            return redirect()->to('/portal-pegawai/rekening')->with('success', 'Pengajuan perubahan rekening berhasil diajukan dan sedang menunggu verifikasi Operator SKPD.');
        }
    }
}
