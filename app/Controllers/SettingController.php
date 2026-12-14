<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\MarkdownViewer;
use App\Libraries\SystemUpdater;
use App\Models\SystemSettingModel;

class SettingController extends BaseController
{
    public function index()
    {
        if (! $this->canAccess('settings')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Pengaturan Sistem.');
        }

        $model     = new SystemSettingModel();
        $activeTab = trim((string) $this->request->getGet('tab')) ?: 'policy';
        $validTabs = ['policy', 'branding', 'whatsapp', 'update', 'system', 'manual'];
        if (! in_array($activeTab, $validTabs, true)) {
            $activeTab = 'policy';
        }

        $updater = new SystemUpdater();
        $diag    = $updater->getSystemDiagnostics();
        $check   = $updater->checkForUpdates();

        return $this->render('settings/index', [
            'title'         => 'Pengaturan Sistem, Pembaruan & Buku Manual',
            'activeMenu'    => 'settings',
            'activeTab'     => $activeTab,
            'settings'      => $model->getMap(),
            'rows'          => $model->orderBy('id', 'ASC')->findAll(),
            'diag'          => $diag,
            'check'         => $check,
            'local'         => $check['local'],
            'remote'        => $check['remote'],
            'isUpToDate'    => $check['is_up_to_date'],
            'recentLogs'    => session()->getFlashdata('update_logs') ?: [],
            'codeBackups'   => $activeTab === 'update' ? $updater->getLocalBackups() : [],
            'recentCommits' => $activeTab === 'update' ? $updater->getRecentRemoteCommits(8) : [],
            'webhookUrl'    => site_url('system-update/webhook'),
            'cleanerStats' => $this->getDataCleanerStats(),
            'manualBook'   => MarkdownViewer::renderFile(ROOTPATH . 'MANUAL_BOOK_PROBIS.md'),
            'readmeDoc'    => MarkdownViewer::renderFile(ROOTPATH . 'README.md'),
            'changelogDoc' => MarkdownViewer::renderFile(ROOTPATH . 'CHANGELOG.md'),
        ]);
    }

    public function save()
    {
        if (! $this->can('edit', 'settings')) {
            return redirect()->to('/settings')->with('error', 'Akses ditolak: Anda tidak memiliki izin mengubah pengaturan sistem.');
        }

        $activeTab = trim((string) $this->request->getPost('active_tab')) ?: 'policy';
        $validTabs = ['policy', 'branding', 'whatsapp', 'update', 'system', 'manual'];
        if (! in_array($activeTab, $validTabs, true)) {
            $activeTab = 'policy';
        }

        $model = new SystemSettingModel();
        $keys  = [
            'gaji13_enabled',
            'gaji13_calc_type',
            'gaji13_fix_value',
            'gaji13_reference_month',
            'thr_enabled',
            'thr_calc_type',
            'thr_fix_value',
            'thr_reference_month',
            'budget_guard_mode',
            'allow_registration',
            'wa_enabled',
            'wa_provider',
            'wa_api_url',
            'wa_api_token',
            'wa_template_gaji',
            'wa_template_thr',
            'wa_template_gaji13',
            'admin_manual_notes',
            'login_badge_text',
            'login_hero_title',
            'login_hero_subtitle',
            'login_feat1_title',
            'login_feat1_desc',
            'login_feat2_title',
            'login_feat2_desc',
            'login_feat3_title',
            'login_feat3_desc',
            'login_feat4_title',
            'login_feat4_desc',
            'login_announce_enabled',
            'login_announce_title',
            'login_announce_text',
            'turnstile_enabled',
            'turnstile_site_key',
            'turnstile_secret_key',
            'google_sso_enabled',
            'google_sso_client_id',
            'google_sso_client_secret',
            'google_sso_allowed_domains',
            'bpjs_umr',
            'bpjs_max_cap',
            'bpjs_sk_dasar',
            'jkk_rate_pct',
            'jkm_rate_pct',
            'active_fiscal_year',
            'lock_fiscal_year_skpd',
            'default_usia_bup',
        ];

        $updated = [];
        foreach ($keys as $k) {
            $val = $this->request->getPost($k);
            if ($val !== null) {
                $clean = trim((string) $val);
                if (in_array($k, ['bpjs_umr', 'bpjs_max_cap'], true)) {
                    $numVal = $this->parseRupiahInput($clean);
                    if ($numVal > 0) {
                        $clean = (string) round($numVal);
                    } else {
                        continue;
                    }
                } elseif (in_array($k, ['jkk_rate_pct', 'jkm_rate_pct'], true)) {
                    $numVal = (float) preg_replace('/[^\d.]/', '', str_replace(',', '.', $clean));
                    if ($numVal > 0 && $numVal <= 10) {
                        $clean = rtrim(rtrim(number_format($numVal, 4, '.', ''), '0'), '.');
                    } else {
                        continue;
                    }
                } elseif ($k === 'active_fiscal_year') {
                    $yrVal = (int) $clean;
                    if ($yrVal >= 2020 && $yrVal <= 2035) {
                        $clean = (string) $yrVal;
                    } else {
                        continue;
                    }
                } elseif ($k === 'lock_fiscal_year_skpd') {
                    $clean = $clean === '1' ? '1' : '0';
                } elseif ($k === 'default_usia_bup') {
                    $bupVal = (int) $clean;
                    $clean  = (string) (($bupVal >= 40 && $bupVal <= 75) ? $bupVal : 58);
                }
                $model->setVal($k, $clean);
                $updated[$k] = $clean;
            }
        }

        // Simpan daftar Tahun Anggaran yang diaktifkan (checkbox enabled_fiscal_years[])
        if ($this->request->getPost('active_fiscal_year') !== null) {
            $activeFy = (int) ($updated['active_fiscal_year'] ?? $model->getVal('active_fiscal_year', '2027'));
            if ($activeFy < 2020 || $activeFy > 2035) {
                $activeFy = 2027;
            }
            $postedYears = $this->request->getPost('enabled_fiscal_years');
            $validYears  = [];
            if (is_array($postedYears)) {
                foreach ($postedYears as $py) {
                    $yi = (int) $py;
                    if ($yi >= 2020 && $yi <= 2035) {
                        $validYears[$yi] = $yi;
                    }
                }
            }
            // Pastikan Tahun Anggaran Aktif selalu masuk dalam daftar yang diaktifkan
            $validYears[$activeFy] = $activeFy;
            krsort($validYears);
            $enabledStr = implode(',', array_values($validYears));
            $model->setVal('enabled_fiscal_years', $enabledStr);
            $updated['enabled_fiscal_years'] = $enabledStr;
        }
        \App\Libraries\TaxCalculator::clearRuntimeCache();

        // Upload Logo Resmi Pemerintah Daerah (Pemprov Kalsel)
        if ($this->request->getPost('reset_logo') === '1') {
            $model->setVal('app_logo', 'assets/img/logo-kalsel.png');
            $updated['app_logo'] = 'assets/img/logo-kalsel.png';
        } else {
            $logoFile = $this->request->getFile('app_logo_file');
            if ($logoFile && $logoFile->isValid() && ! $logoFile->hasMoved()) {
                $allowedMimes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
                $ext          = strtolower((string) ($logoFile->getExtension() ?: $logoFile->getClientExtension()));
                if (! in_array($logoFile->getMimeType(), $allowedMimes, true) || ! in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                    return redirect()->to('/settings?tab=branding')->withInput()->with('error', 'Format logo tidak didukung demi keamanan. Harap unggah berkas PNG, JPG, atau WebP.');
                }
                if ($logoFile->getSizeByUnit('mb') > 5) {
                    return redirect()->to('/settings?tab=branding')->withInput()->with('error', 'Ukuran berkas logo melebihi 5 MB.');
                }
                $uploadDir = FCPATH . 'uploads/logo/';
                if (! is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $filename = 'logo_pemprov_' . time() . '.' . $ext;
                $logoFile->move($uploadDir, $filename);

                $model->setVal('app_logo', 'uploads/logo/' . $filename);
                $updated['app_logo'] = 'uploads/logo/' . $filename;
            }
        }

        AuditLogger::log('UPDATE_SETTINGS', 'Memperbarui parameter sistem global dan logo daerah', 'system_settings', null, null, $updated);

        return redirect()->to('/settings?tab=' . $activeTab)->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }

    /**
     * Parse input angka Rupiah (mendukung 3.725.000, 3.725.000,00, 3725000.00, 3725000) tanpa menggandakan .00 menjadi 00.
     */
    private function parseRupiahInput(string $raw): float
    {
        $s = trim(preg_replace('/[^\d.,]/', '', $raw) ?? '');
        if ($s === '') {
            return 0.0;
        }
        // Format Indonesia dengan koma desimal (misal 3.725.000,50 atau 3725000,00)
        if (str_contains($s, ',')) {
            $s = str_replace('.', '', $s);
            $s = str_replace(',', '.', $s);
            return (float) $s;
        }
        // Format desimal titik di akhir (misal 3725000.00 atau 3725000.5) — tepat 1 titik dan 1-2 digit desimal
        if (substr_count($s, '.') === 1 && preg_match('/\.\d{1,2}$/', $s)) {
            return (float) $s;
        }
        // Format pemisah ribuan titik (misal 3.725.000 atau 12.000.000)
        return (float) str_replace('.', '', $s);
    }

    /**
     * Sinkronisasi massal IWP / BPJS Kesehatan 1% seluruh pegawai aktif berdasarkan Referensi UMR & Plafon aktif.
     */
    public function syncBpjsIwp()
    {
        if (! $this->can('edit', 'settings')) {
            return redirect()->to('/settings?tab=policy')->with('error', 'Akses ditolak: Anda tidak memiliki izin menjalankan sinkronisasi BPJS.');
        }

        $model = new SystemSettingModel();

        // Jika form mengirimkan nilai baru sekaligus sinkronkan, simpan terlebih dahulu
        $postUmr = $this->request->getPost('bpjs_umr');
        $postCap = $this->request->getPost('bpjs_max_cap');
        $postSk  = $this->request->getPost('bpjs_sk_dasar');
        if ($postUmr !== null) {
            $numUmr = $this->parseRupiahInput((string) $postUmr);
            if ($numUmr > 0) {
                $model->setVal('bpjs_umr', (string) round($numUmr));
            }
        }
        if ($postCap !== null) {
            $numCap = $this->parseRupiahInput((string) $postCap);
            if ($numCap > 0) {
                $model->setVal('bpjs_max_cap', (string) round($numCap));
            }
        }
        if ($postSk !== null) {
            $model->setVal('bpjs_sk_dasar', trim((string) $postSk));
        }
        foreach (['jkk_rate_pct', 'jkm_rate_pct'] as $rk) {
            $rv = $this->request->getPost($rk);
            if ($rv !== null) {
                $numRate = (float) preg_replace('/[^\d.]/', '', str_replace(',', '.', trim((string) $rv)));
                if ($numRate > 0 && $numRate <= 10) {
                    $model->setVal($rk, rtrim(rtrim(number_format($numRate, 4, '.', ''), '0'), '.'));
                }
            }
        }

        \App\Libraries\TaxCalculator::clearRuntimeCache();
        $umr    = \App\Libraries\TaxCalculator::getActiveUmr();
        $cap    = \App\Libraries\TaxCalculator::getActiveBpjsCap();
        $minIwp = round($umr * 0.01);

        $db = \Config\Database::connect();
        $db->query(
            "UPDATE pegawai_pw
             SET iwp = CASE
                 WHEN (COALESCE(gapok, 0) + COALESCE(tunjangan, 0)) <= ? THEN ?
                 ELSE ROUND(LEAST(COALESCE(gapok, 0) + COALESCE(tunjangan, 0), ?) * 0.01)
             END,
             updated_at = ?
             WHERE status_aktif = 'Aktif'
               AND (COALESCE(gapok, 0) + COALESCE(tunjangan, 0)) > 0
               AND (
                 ((COALESCE(gapok, 0) + COALESCE(tunjangan, 0)) <= ? AND COALESCE(iwp, 0) != ?)
                 OR
                 ((COALESCE(gapok, 0) + COALESCE(tunjangan, 0)) > ? AND COALESCE(iwp, 0) != ROUND(LEAST(COALESCE(gapok, 0) + COALESCE(tunjangan, 0), ?) * 0.01))
               )",
            [$umr, $minIwp, $cap, date('Y-m-d H:i:s'), $umr, $minIwp, $umr, $cap]
        );
        $affected = $db->affectedRows();

        AuditLogger::log(
            'SYNC_BPJS_IWP',
            "Sinkronisasi massal IWP BPJS 1% seluruh pegawai aktif (UMR: Rp " . number_format($umr, 0, ',', '.') . ", Plafon: Rp " . number_format($cap, 0, ',', '.') . ") — {$affected} pegawai diperbarui",
            'pegawai_pw'
        );

        return redirect()->to('/settings?tab=policy')->with(
            'success',
            'Sinkronisasi BPJS selesai! ' . number_format($affected, 0, ',', '.') . ' pegawai aktif diperbarui sesuai UMP/UMR Rp ' . number_format($umr, 0, ',', '.') . ' (IWP 1% Min: Rp ' . number_format($minIwp, 0, ',', '.') . ', BPJS 4% Pemda Min: Rp ' . number_format($minIwp * 4, 0, ',', '.') . ').'
        );
    }

    /**
     * Kembalikan Logo Pemprov ke file aset default.
     */
    public function resetLogo()
    {
        if (! $this->can('edit', 'settings')) {
            return redirect()->to('/settings?tab=branding')->with('error', 'Akses ditolak: Anda tidak memiliki izin.');
        }
        $model = new SystemSettingModel();
        $model->setVal('app_logo', 'assets/img/logo-kalsel.png');
        AuditLogger::log('RESET_LOGO', 'Mengembalikan logo resmi ke default Pemprov Kalimantan Selatan', 'system_settings', null, null, ['app_logo' => 'assets/img/logo-kalsel.png']);
        return redirect()->to('/settings?tab=branding')->with('success', 'Logo resmi berhasil dikembalikan ke standar Pemerintah Provinsi Kalimantan Selatan.');
    }

    /**
     * Uji coba pengiriman pesan WhatsApp Gateway.
     */
    public function testWa()
    {
        if (! $this->can('edit', 'settings')) {
            return redirect()->to('/settings?tab=whatsapp')->with('error', 'Akses ditolak.');
        }

        $phone = trim((string) $this->request->getPost('test_phone'));
        if (empty($phone)) {
            return redirect()->to('/settings?tab=whatsapp')->with('error', 'Nomor WhatsApp tujuan tes tidak boleh kosong.');
        }

        $msg = "Halo! Ini adalah pesan uji coba WhatsApp Gateway dari Sistem PW-PAYROLL Pemerintah Provinsi Kalimantan Selatan (" . date('d/m/Y H:i:s') . " WITA). Layanan aktif dan siap digunakan.";

        $res = \App\Libraries\WhatsAppGateway::sendSingle($phone, $msg);
        if ($res['success']) {
            $simText = ! empty($res['simulated']) ? ' (Mode Simulasi Sandbox - Token belum diisi)' : '';
            return redirect()->to('/settings?tab=whatsapp')->with('success', 'Uji coba pesan WhatsApp berhasil dikirim ke ' . $phone . $simText);
        }

        return redirect()->to('/settings?tab=whatsapp')->with('error', 'Gagal mengirim pesan WhatsApp: ' . ($res['message'] ?? 'Error gateway'));
    }

    /**
     * Pure-PHP One-Click MySQL Database Dump (.sql) for Disaster Recovery.
     */
    public function backupDb()
    {
        if (! $this->can('export', 'settings')) {
            return redirect()->to('/settings')->with('error', 'Akses ditolak: Anda tidak memiliki izin mengunduh cadangan database.');
        }

        $db     = \Config\Database::connect();
        $dbName = $db->getDatabase();
        $tables = $db->listTables();

        $out   = [];
        $out[] = "-- ============================================================================";
        $out[] = "-- PW-PAYROLL Pemerintah Provinsi Kalimantan Selatan — Database Backup";
        $out[] = "-- Database : {$dbName}";
        $out[] = "-- Generated: " . date('Y-m-d H:i:s') . " WITA";
        $out[] = "-- ============================================================================\n";
        $out[] = "SET NAMES utf8mb4;";
        $out[] = "SET FOREIGN_KEY_CHECKS = 0;\n";

        foreach ($tables as $table) {
            $createRow = $db->query("SHOW CREATE TABLE `{$table}`")->getRowArray();
            $createSql = $createRow['Create Table'] ?? '';
            if ($createSql === '') {
                continue;
            }

            $out[] = "-- ----------------------------------------------------------------------------";
            $out[] = "-- Struktur & Data Tabel `{$table}`";
            $out[] = "-- ----------------------------------------------------------------------------";
            $out[] = "DROP TABLE IF EXISTS `{$table}`;";
            $out[] = $createSql . ";\n";

            $rows = $db->query("SELECT * FROM `{$table}`")->getResultArray();
            if (! empty($rows)) {
                $cols    = array_keys($rows[0]);
                $colList = '`' . implode('`, `', $cols) . '`';
                $chunks  = array_chunk($rows, 250);

                foreach ($chunks as $chunk) {
                    $valTuples = [];
                    foreach ($chunk as $r) {
                        $escapedVals = [];
                        foreach ($r as $v) {
                            $escapedVals[] = ($v === null) ? 'NULL' : $db->escape($v);
                        }
                        $valTuples[] = '(' . implode(', ', $escapedVals) . ')';
                    }
                    $out[] = "INSERT INTO `{$table}` ({$colList}) VALUES\n" . implode(",\n", $valTuples) . ";";
                }
                $out[] = "";
            }
        }

        $out[] = "SET FOREIGN_KEY_CHECKS = 1;\n";

        AuditLogger::log('BACKUP_DB', "Mengunduh full backup SQL database ({$dbName})");

        $filename = 'Backup_PW_PAYROLL_Kalsel_' . date('Ymd_His') . '.sql';

        return $this->response
            ->setHeader('Content-Type', 'application/sql; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody(implode("\n", $out));
    }

    /**
     * Pure-PHP Restore Database dari berkas .sql atau .zip hasil backup.
     */
    public function restoreDb()
    {
        if (! $this->isSuper) {
            return redirect()->to('/settings?tab=system')->with('error', 'Akses ditolak: Hanya Superadmin / Admin yang dapat melakukan restore database.');
        }

        $file = $this->request->getFile('sql_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->to('/settings?tab=system')->with('error', 'Berkas backup SQL/ZIP tidak valid atau gagal diunggah.');
        }

        $ext = strtolower((string) $file->getClientExtension());
        if (! in_array($ext, ['sql', 'zip'], true)) {
            return redirect()->to('/settings?tab=system')->with('error', 'Format berkas tidak didukung. Harap unggah berkas .sql atau .zip.');
        }

        if ($file->getSizeByUnit('mb') > 50) {
            return redirect()->to('/settings?tab=system')->with('error', 'Ukuran berkas melebihi batas maksimal 50 MB.');
        }

        @set_time_limit(0);
        @ini_set('memory_limit', '512M');

        $sqlContent = '';
        $tmpPath    = $file->getTempName();

        if ($ext === 'zip') {
            if (! class_exists('ZipArchive')) {
                return redirect()->to('/settings?tab=system')->with('error', 'Ekstensi PHP ZipArchive tidak aktif untuk mengekstrak berkas .zip.');
            }
            $zip = new \ZipArchive();
            if ($zip->open($tmpPath) !== true) {
                return redirect()->to('/settings?tab=system')->with('error', 'Gagal membuka arsip ZIP backup.');
            }
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                if (is_string($name) && str_ends_with(strtolower($name), '.sql')) {
                    $sqlContent = (string) $zip->getFromIndex($i);
                    break;
                }
            }
            $zip->close();
            if (trim($sqlContent) === '') {
                return redirect()->to('/settings?tab=system')->with('error', 'Tidak ditemukan berkas .sql di dalam arsip ZIP.');
            }
        } else {
            $sqlContent = (string) file_get_contents($tmpPath);
        }

        if (trim($sqlContent) === '' || (stripos($sqlContent, 'CREATE TABLE') === false && stripos($sqlContent, 'INSERT INTO') === false)) {
            return redirect()->to('/settings?tab=system')->with('error', 'Isi berkas tidak terlihat seperti dump SQL PW-PAYROLL yang valid.');
        }

        $db = \Config\Database::connect();

        // Buat safety snapshot otomatis sebelum restore
        $safeDir = WRITEPATH . 'updates' . DIRECTORY_SEPARATOR . 'db_backups' . DIRECTORY_SEPARATOR;
        if (! is_dir($safeDir)) {
            @mkdir($safeDir, 0755, true);
        }
        $safeFile = $safeDir . 'pre_restore_' . date('Ymd_His') . '.sql';
        try {
            $tables  = $db->listTables();
            $safeOut = ["SET NAMES utf8mb4;", "SET FOREIGN_KEY_CHECKS = 0;"];
            foreach ($tables as $t) {
                $cr = $db->query("SHOW CREATE TABLE `{$t}`")->getRowArray();
                if (! empty($cr['Create Table'])) {
                    $safeOut[] = "DROP TABLE IF EXISTS `{$t}`;";
                    $safeOut[] = $cr['Create Table'] . ";";
                    $rows = $db->query("SELECT * FROM `{$t}`")->getResultArray();
                    if (! empty($rows)) {
                        $cols = '`' . implode('`, `', array_keys($rows[0])) . '`';
                        foreach (array_chunk($rows, 250) as $chunk) {
                            $tuples = [];
                            foreach ($chunk as $r) {
                                $vals = [];
                                foreach ($r as $v) {
                                    $vals[] = ($v === null) ? 'NULL' : $db->escape($v);
                                }
                                $tuples[] = '(' . implode(', ', $vals) . ')';
                            }
                            $safeOut[] = "INSERT INTO `{$t}` ({$cols}) VALUES\n" . implode(",\n", $tuples) . ";";
                        }
                    }
                }
            }
            $safeOut[] = "SET FOREIGN_KEY_CHECKS = 1;";
            @file_put_contents($safeFile, implode("\n", $safeOut));
            $oldSafes = glob($safeDir . 'pre_restore_*.sql') ?: [];
            rsort($oldSafes);
            foreach (array_slice($oldSafes, 3) as $oldS) {
                @unlink($oldS);
            }
        } catch (\Throwable $e) {
            // Lanjutkan restore meski safety dump gagal
        }

        // Normalisasi collation yang tidak dikenal oleh server target (misal MariaDB utf8mb3_uca1400_ai_ci -> MySQL)
        try {
            $availRows = $db->query('SHOW COLLATION')->getResultArray();
            $availColl = [];
            foreach ($availRows as $cr) {
                if (! empty($cr['Collation'])) {
                    $availColl[strtolower($cr['Collation'])] = true;
                }
            }
            if (! empty($availColl)) {
                $sqlContent = preg_replace_callback(
                    '/\b(utf8mb4|utf8mb3|utf8)_[a-z0-9_]+_ci\b/i',
                    static function ($m) use ($availColl) {
                        $coll = strtolower($m[0]);
                        if (isset($availColl[$coll])) {
                            return $m[0];
                        }
                        $charset = strtolower($m[1]);
                        if ($charset === 'utf8mb4') {
                            return isset($availColl['utf8mb4_unicode_ci']) ? 'utf8mb4_unicode_ci' : 'utf8mb4_general_ci';
                        }
                        if (isset($availColl['utf8mb3_unicode_ci'])) {
                            return 'utf8mb3_unicode_ci';
                        }
                        return isset($availColl['utf8_unicode_ci']) ? 'utf8_unicode_ci' : 'utf8_general_ci';
                    },
                    $sqlContent
                );
            }
        } catch (\Throwable $e) {
            // Abaikan jika gagal membaca SHOW COLLATION
        }

        // Eksekusi SQL Restore menggunakan mysqli::multi_query
        $conn = $db->connID;
        if ($conn instanceof \mysqli) {
            try {
                $fullSql = "SET FOREIGN_KEY_CHECKS = 0;\n" . $sqlContent . "\nSET FOREIGN_KEY_CHECKS = 1;";
                if (! $conn->multi_query($fullSql)) {
                    return redirect()->to('/settings?tab=system')->with('error', 'Restore SQL gagal dimulai: ' . $conn->error);
                }

                $stmtCount = 0;
                do {
                    if ($res = $conn->store_result()) {
                        $res->free();
                    }
                    $stmtCount++;
                    if ($conn->errno) {
                        $errMsg = $conn->error;
                        while ($conn->more_results() && $conn->next_result()) {
                            if ($r = $conn->store_result()) {
                                $r->free();
                            }
                        }
                        @$conn->query('SET FOREIGN_KEY_CHECKS = 1');
                        return redirect()->to('/settings?tab=system')->with('error', "Restore berhenti pada statement ke-{$stmtCount}: {$errMsg}");
                    }
                } while ($conn->more_results() && $conn->next_result());

                @$conn->query('SET FOREIGN_KEY_CHECKS = 1');
            } catch (\Throwable $e) {
                while (@$conn->more_results() && @$conn->next_result()) {
                    if ($r = @$conn->store_result()) {
                        $r->free();
                    }
                }
                @$conn->query('SET FOREIGN_KEY_CHECKS = 1');
                return redirect()->to('/settings?tab=system')->with('error', 'Restore SQL gagal: ' . $e->getMessage());
            }
        } else {
            return redirect()->to('/settings?tab=system')->with('error', 'Driver database saat ini tidak mendukung multi_query MySQLi untuk restore otomatis.');
        }

        AuditLogger::log('RESTORE_DB', 'Melakukan restore database dari berkas: ' . $file->getClientName() . " ({$stmtCount} statement SQL)", 'database');

        return redirect()->to('/settings?tab=system')->with(
            'success',
            'Restore database berhasil dijalankan (' . number_format($stmtCount, 0, ',', '.') . ' perintah SQL dieksekusi). Snapshot kondisi sebelumnya disimpan di writable/updates/db_backups/.'
        );
    }

    /**
     * Hitung jumlah baris di setiap kategori tabel untuk panel Reset & Hapus Data Dummy.
     */
    protected function getDataCleanerStats(): array
    {
        $db = \Config\Database::connect();
        $cnt = static function (string $table) use ($db): int {
            if (! $db->tableExists($table)) {
                return 0;
            }
            return (int) $db->table($table)->countAllResults();
        };

        $portalUsers = 0;
        $opUsers     = 0;
        if ($db->tableExists('users')) {
            $portalUsers = (int) $db->table('users')->like('username', 'portal:', 'after')->countAllResults();
            $opUsers     = (int) $db->table('users')
                ->whereNotIn('role', ['superadmin', 'admin', 'verifikator'])
                ->notLike('username', 'portal:', 'after')
                ->countAllResults();
        }

        $verifTotal    = $cnt('tb_verifikasi_sp2d');
        $verifExternal = 0;
        if ($db->tableExists('tb_verifikasi_sp2d') && $db->fieldExists('kategori', 'tb_verifikasi_sp2d')) {
            $verifExternal = (int) $db->table('tb_verifikasi_sp2d')->where('kategori !=', 'pppk_pw')->countAllResults();
        }
        $verifPppkPw = max(0, $verifTotal - $verifExternal);

        return [
            'payroll_transactions' => [
                'payment'      => $cnt('tb_payment'),
                'payment_det'  => $cnt('tb_payment_detail'),
                'thr'          => $cnt('tb_thr'),
                'thr_det'      => $cnt('tb_thr_detail'),
                'gaji13'       => $cnt('tb_gaji13'),
                'gaji13_det'   => $cnt('tb_gaji13_detail'),
                'susulan'      => $cnt('tb_gaji_susulan'),
                'susulan_det'  => $cnt('tb_gaji_susulan_detail'),
                'wa_logs'      => $cnt('wa_notification_logs'),
                'total'        => $cnt('tb_payment') + $cnt('tb_thr') + $cnt('tb_gaji13') + $cnt('tb_gaji_susulan'),
                'total_detail' => $cnt('tb_payment_detail') + $cnt('tb_thr_detail') + $cnt('tb_gaji13_detail') + $cnt('tb_gaji_susulan_detail'),
            ],
            'verifikasi_sp2d' => [
                'total'    => $verifTotal,
                'pppk_pw'  => $verifPppkPw,
                'external' => $verifExternal,
            ],
            'budget_planning' => [
                'perencanaan' => $cnt('tb_perencanaan_anggaran'),
                'rka'         => $cnt('rka_settings'),
                'total'       => $cnt('tb_perencanaan_anggaran') + $cnt('rka_settings'),
            ],
            'employees_data' => [
                'pegawai'     => $cnt('pegawai_pw'),
                'mutasi'      => $cnt('riwayat_mutasi_pegawai'),
                'nip_logs'    => $cnt('nip_change_logs'),
                'bank_subm'   => $cnt('bank_account_submissions'),
                'bank_logs'   => $cnt('bank_account_logs'),
                'portal_user' => $portalUsers,
                'total'       => $cnt('pegawai_pw'),
            ],
            'mutasi_logs' => [
                'total' => $cnt('riwayat_mutasi_pegawai'),
            ],
            'signatories_settings' => [
                'pptk'   => $cnt('pptk_settings'),
                'report' => $cnt('report_settings'),
                'total'  => $cnt('pptk_settings') + $cnt('report_settings'),
            ],
            'operator_users' => [
                'users' => $opUsers,
                'total' => $opUsers,
            ],
            'security_logs' => [
                'audit'    => $cnt('audit_logs'),
                'attempts' => $cnt('login_attempts'),
                'total'    => $cnt('audit_logs') + $cnt('login_attempts'),
            ],
        ];
    }

    /**
     * Eksekusi pembersihan / penghapusan data dummy untuk persiapan Go-Live Produksi.
     * Hanya diizinkan untuk Superadmin / Admin dengan validasi kode otorisasi keamanan dinamis.
     */
    public function purgeDummyData()
    {
        if (! $this->isSuper) {
            return redirect()->to('/settings?tab=system')->with('error', 'Akses ditolak: Hanya Superadmin / Admin yang memiliki otoritas menghapus data.');
        }

        $inputPin = trim((string) $this->request->getPost('confirm_text'));
        $nowWita  = new \DateTime('now', new \DateTimeZone('Asia/Makassar'));
        $validPins = [
            $nowWita->format('Hmd'),
            $nowWita->format('Gmd'),
        ];

        $isPinValid = false;
        foreach ($validPins as $vp) {
            if ($inputPin !== '' && hash_equals($vp, $inputPin)) {
                $isPinValid = true;
                break;
            }
        }

        if (! $isPinValid) {
            return redirect()->to('/settings?tab=system')->with('error', 'Otorisasi gagal: Kode Otorisasi Keamanan yang Anda masukkan tidak valid.');
        }

        $categories = (array) $this->request->getPost('categories');
        $cleanFiles = ($this->request->getPost('clean_uploaded_files') === '1');

        if (empty($categories) && ! $cleanFiles) {
            return redirect()->to('/settings?tab=system')->with('error', 'Pilih minimal satu kategori data yang ingin dibersihkan.');
        }

        $db          = \Config\Database::connect();
        $cleanedList = [];

        $truncateSafe = static function (array $tables) use ($db): void {
            foreach ($tables as $t) {
                if ($db->tableExists($t)) {
                    $db->query("TRUNCATE TABLE `{$t}`");
                }
            }
        };

        $db->query('SET FOREIGN_KEY_CHECKS = 0');

        try {
            // 1. Transaksi & Realisasi Penggajian
            if (in_array('payroll_transactions', $categories, true)) {
                $truncateSafe([
                    'tb_payment_detail',
                    'tb_payment',
                    'tb_thr_detail',
                    'tb_thr',
                    'tb_gaji13_detail',
                    'tb_gaji13',
                    'tb_gaji_susulan_detail',
                    'tb_gaji_susulan',
                    'wa_notification_logs',
                ]);
                // Bersihkan juga baris ceklist SP2D PPPK-PW yang terkait ke daftar gaji yang dihapus
                if ($db->tableExists('tb_verifikasi_sp2d') && ! in_array('verifikasi_sp2d', $categories, true)) {
                    if ($db->fieldExists('kategori', 'tb_verifikasi_sp2d')) {
                        $db->table('tb_verifikasi_sp2d')->where('kategori', 'pppk_pw')->delete();
                    } else {
                        $db->table('tb_verifikasi_sp2d')->where('payment_id >', 0)->delete();
                    }
                }
                $cleanedList[] = 'Transaksi Penggajian (Gaji Bulanan, THR, Gaji-13, Susulan & Log WA)';
            }

            // 1b. Verifikasi & Ceklist Berkas SP2D (Termasuk Nilai Dasar PNS, PPPK, KD/WKD & TPP)
            if (in_array('verifikasi_sp2d', $categories, true)) {
                $truncateSafe([
                    'tb_verifikasi_sp2d',
                ]);
                $cleanedList[] = 'Verifikasi & Ceklist Berkas SP2D (PPPK-PW, Nilai Dasar PNS/PPPK/KD-WKD/TPP & Rekap SPM)';
            }

            // 2. Perencanaan Anggaran & Pagu RKA
            if (in_array('budget_planning', $categories, true)) {
                $truncateSafe([
                    'tb_perencanaan_anggaran',
                    'rka_settings',
                ]);
                $cleanedList[] = 'Perencanaan Anggaran & Pagu RKA Sub-Kegiatan';
            }

            // 3. Data Pegawai & Riwayat SDM
            if (in_array('employees_data', $categories, true)) {
                $truncateSafe([
                    'pegawai_pw',
                    'pegawai_pw_nonik',
                    'riwayat_mutasi_pegawai',
                    'nip_change_logs',
                    'bank_account_submissions',
                    'bank_account_logs',
                    'employee_documents',
                ]);
                if ($db->tableExists('users')) {
                    $db->table('users')->like('username', 'portal:', 'after')->delete();
                }
                $cleanedList[] = 'Master Data Pegawai, Riwayat Mutasi, Koreksi NIP, Rekening & Akun Portal Pegawai';
            }

            // 3b. Log Riwayat Mutasi & Perubahan Status Pegawai (Tanpa Menghapus Master Pegawai)
            if (in_array('mutasi_logs', $categories, true) && ! in_array('employees_data', $categories, true)) {
                $truncateSafe([
                    'riwayat_mutasi_pegawai',
                ]);
                $cleanedList[] = 'Log Riwayat Mutasi & Perubahan Status Pegawai (Master Pegawai Tetap Utuh)';
            }

            // 4. Pejabat Penandatangan & PPTK
            if (in_array('signatories_settings', $categories, true)) {
                $truncateSafe([
                    'pptk_settings',
                    'report_settings',
                ]);
                $cleanedList[] = 'Data Pejabat PPTK & Pengaturan Kop/Penandatangan SKPD';
            }

            // 5. Akun Operator & Koordinator SKPD (Akun Admin/Superadmin Tetap Aman)
            if (in_array('operator_users', $categories, true) && $db->tableExists('users')) {
                $currentUserId = (int) $this->session->get('user_id');
                $opRows = $db->table('users')
                    ->select('id')
                    ->whereNotIn('role', ['superadmin', 'admin', 'verifikator'])
                    ->notLike('username', 'portal:', 'after')
                    ->where('id !=', $currentUserId)
                    ->get()
                    ->getResultArray();

                $opIds = array_map( static fn ($r) => (int) $r['id'], $opRows);
                if (! empty($opIds)) {
                    if ($db->tableExists('user_permissions')) {
                        $db->table('user_permissions')->whereIn('user_id', $opIds)->delete();
                    }
                    $db->table('users')->whereIn('id', $opIds)->delete();
                }
                $cleanedList[] = count($opIds) . ' Akun Operator/Koordinator SKPD';
            }

            // 6. Log Audit & Riwayat Keamanan
            if (in_array('security_logs', $categories, true)) {
                $truncateSafe([
                    'audit_logs',
                    'login_attempts',
                ]);
                $cleanedList[] = 'Log Audit Sistem & Riwayat Percobaan Login';
            }

            // 7. Berkas Fisik Unggahan Dummy (SK Pensiun, SK NIP, Buku Tabungan)
            if ($cleanFiles) {
                $uploadFolders = ['sk_pensiun', 'sk_nip', 'buku_tabungan'];
                $deletedFiles  = 0;
                foreach ($uploadFolders as $folder) {
                    $dirPath = FCPATH . 'uploads/' . $folder . '/';
                    if (is_dir($dirPath)) {
                        foreach (glob($dirPath . '*') as $file) {
                            if (is_file($file) && ! in_array(basename($file), ['.gitkeep', 'index.html'], true)) {
                                @unlink($file);
                                $deletedFiles++;
                            }
                        }
                    }
                }
                $cleanedList[] = "{$deletedFiles} Berkas Unggahan Dokumen Dummy";
            }
        } finally {
            $db->query('SET FOREIGN_KEY_CHECKS = 1');
        }

        $summaryText = implode('; ', $cleanedList);
        AuditLogger::log(
            'PURGE_DUMMY_DATA',
            "Membersihkan data uji coba (dummy) untuk persiapan produksi: {$summaryText}",
            'system_settings',
            null,
            null,
            ['categories' => $categories, 'clean_files' => $cleanFiles]
        );

        return redirect()->to('/settings?tab=system')->with(
            'success',
            'Pembersihan data berhasil dieksekusi! Kategori yang telah direset: ' . $summaryText
        );
    }
}
