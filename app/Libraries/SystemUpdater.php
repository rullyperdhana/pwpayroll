<?php

namespace App\Libraries;

use App\Models\SystemSettingModel;
use Config\Database;
use Throwable;
use ZipArchive;

class SystemUpdater
{
    protected string $repo;
    protected string $branch;
    protected ?string $token;
    protected string $webhookSecret;
    protected string $rootPath;
    protected string $writePath;
    protected SystemSettingModel $settingModel;

    public function __construct()
    {
        $this->rootPath     = rtrim(ROOTPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $this->writePath    = rtrim(WRITEPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $this->settingModel = new SystemSettingModel();

        $this->repo          = $this->settingModel->getVal('github_repo', 'rullyperdhana/pwpayroll');
        $this->branch        = $this->settingModel->getVal('github_branch', 'main');
        $this->token         = $this->settingModel->getVal('github_token') ?: null;
        $this->webhookSecret = (string) $this->settingModel->getVal('github_webhook_secret', '');

        if (empty($this->webhookSecret)) {
            $this->webhookSecret = bin2hex(random_bytes(16));
            $this->settingModel->setVal('github_webhook_secret', $this->webhookSecret);
        }
    }

    /**
     * Dapatkan ringkasan diagnostik kapabilitas server (Git CLI, exec, cURL, ZipArchive, permissions).
     */
    public function getSystemDiagnostics(): array
    {
        $disabledStr   = (string) ini_get('disable_functions');
        $disabledFuncs = array_map('trim', explode(',', $disabledStr));

        $canExec      = function_exists('exec') && ! in_array('exec', $disabledFuncs, true);
        $canShellExec = function_exists('shell_exec') && ! in_array('shell_exec', $disabledFuncs, true);

        $hasGitBinary = false;
        $gitVersion   = null;

        if ($canExec) {
            $check = @exec('git --version 2>&1', $out, $ret);
            if ($ret === 0 && ! empty($check)) {
                $hasGitBinary = true;
                $gitVersion   = $check;
            }
        }

        $isGitRepo       = is_dir($this->rootPath . '.git');
        $hasZip          = class_exists('ZipArchive');
        $hasCurl         = extension_loaded('curl');
        $isRootWritable  = is_writable($this->rootPath);
        $isAppWritable   = is_writable($this->rootPath . 'app');
        $isPublicWritable = is_writable($this->rootPath . 'public');

        $supportsGit = $canExec && $hasGitBinary && $isGitRepo;
        $supportsZip = $hasZip && $hasCurl && $isRootWritable;

        $preferred = 'none';
        if ($supportsGit) {
            $preferred = 'git';
        } elseif ($supportsZip) {
            $preferred = 'zip';
        }

        return [
            'can_exec'           => $canExec,
            'can_shell_exec'     => $canShellExec,
            'has_git_binary'     => $hasGitBinary,
            'git_version'        => $gitVersion,
            'is_git_repo'        => $isGitRepo,
            'has_zip_archive'    => $hasZip,
            'has_curl'           => $hasCurl,
            'is_root_writable'   => $isRootWritable,
            'is_app_writable'    => $isAppWritable,
            'is_public_writable' => $isPublicWritable,
            'supports_git'       => $supportsGit,
            'supports_zip'       => $supportsZip,
            'preferred_engine'   => $preferred,
            'github_repo'        => $this->repo,
            'github_branch'      => $this->branch,
            'has_token'          => ! empty($this->token),
            'webhook_secret'     => $this->webhookSecret,
        ];
    }

    /**
     * Dapatkan informasi commit lokal saat ini di server.
     */
    public function getLocalCommitInfo(): array
    {
        $diag = $this->getSystemDiagnostics();

        if ($diag['supports_git']) {
            $hashCmd = 'cd ' . escapeshellarg($this->rootPath) . ' && git rev-parse HEAD 2>&1';
            $hash    = trim((string) @exec($hashCmd));

            $logCmd = 'cd ' . escapeshellarg($this->rootPath) . ' && git log -1 --pretty=format:"%h|%an|%s|%ci" 2>&1';
            $logOut = trim((string) @exec($logCmd));

            $parts = explode('|', $logOut);
            if (count($parts) >= 4) {
                return [
                    'hash'       => $hash,
                    'short_hash' => $parts[0] ?: substr($hash, 0, 7),
                    'author'     => $parts[1] ?: 'Git Local',
                    'message'    => $parts[2] ?: 'Local branch commit',
                    'date'       => $parts[3] ?: date('Y-m-d H:i:s'),
                    'source'     => 'git_cli',
                ];
            }
        }

        // Fallback jika tidak ada git binary atau info tersimpan di system_settings
        $savedHash = $this->settingModel->getVal('last_commit_hash', '');
        $savedMsg  = $this->settingModel->getVal('last_update_message', 'Versi terpasang di server');
        $savedDate = $this->settingModel->getVal('last_update_at', date('Y-m-d H:i:s'));

        if (! empty($savedHash)) {
            return [
                'hash'       => $savedHash,
                'short_hash' => substr($savedHash, 0, 7),
                'author'     => 'GitHub Pull',
                'message'    => $savedMsg,
                'date'       => $savedDate,
                'source'     => 'system_settings',
            ];
        }

        // Coba baca file .git/HEAD langsung jika ada folder .git
        $headFile = $this->rootPath . '.git/HEAD';
        if (file_exists($headFile)) {
            $headContent = trim((string) @file_get_contents($headFile));
            if (str_starts_with($headContent, 'ref: ')) {
                $refPath = $this->rootPath . '.git/' . substr($headContent, 5);
                if (file_exists($refPath)) {
                    $rawHash = trim((string) @file_get_contents($refPath));
                    return [
                        'hash'       => $rawHash,
                        'short_hash' => substr($rawHash, 0, 7),
                        'author'     => 'Git HEAD Reference',
                        'message'    => 'Commit dari .git/refs',
                        'date'       => date('Y-m-d H:i:s', filemtime($refPath)),
                        'source'     => 'git_head_file',
                    ];
                }
            }
        }

        return [
            'hash'       => 'unknown',
            'short_hash' => 'v' . app_version(),
            'author'     => 'PW-PAYROLL System',
            'message'    => 'Versi terpasang: ' . app_version(),
            'date'       => app_build_date(),
            'source'     => 'app_constant',
        ];
    }

    /**
     * Dapatkan informasi commit terbaru dari repository GitHub melalui GitHub REST API.
     */
    public function getRemoteCommitInfo(): array
    {
        $apiUrl = "https://api.github.com/repos/{$this->repo}/commits/{$this->branch}";

        $headers = [
            'User-Agent: PWPayroll-SystemUpdater',
            'Accept: application/vnd.github.v3+json',
        ];
        if (! empty($this->token)) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }

        $response = $this->httpGet($apiUrl, $headers);

        if (! $response['success']) {
            return [
                'success' => false,
                'message' => 'Gagal terhubung ke GitHub API: ' . $response['message'],
                'data'    => null,
            ];
        }

        $json = json_decode($response['body'], true);
        if (! is_array($json) || empty($json['sha'])) {
            $apiMsg = $json['message'] ?? 'Respons GitHub tidak valid.';
            return [
                'success' => false,
                'message' => 'GitHub API: ' . $apiMsg,
                'data'    => null,
            ];
        }

        return [
            'success' => true,
            'message' => 'Berhasil mengambil data commit GitHub.',
            'data'    => [
                'hash'       => $json['sha'],
                'short_hash' => substr($json['sha'], 0, 7),
                'author'     => $json['commit']['author']['name'] ?? ($json['author']['login'] ?? 'Unknown'),
                'message'    => trim(explode("\n", (string) ($json['commit']['message'] ?? ''))[0]),
                'date'       => ! empty($json['commit']['author']['date']) ? date('Y-m-d H:i:s', strtotime($json['commit']['author']['date'])) : date('Y-m-d H:i:s'),
                'html_url'   => $json['html_url'] ?? "https://github.com/{$this->repo}/commit/{$json['sha']}",
            ],
        ];
    }

    /**
     * Memeriksa status apakah aplikasi sudah versi terbaru atau ada pembaruan baru.
     */
    public function checkForUpdates(): array
    {
        $local  = $this->getLocalCommitInfo();
        $remote = $this->getRemoteCommitInfo();

        $isUpToDate = false;
        if ($remote['success'] && ! empty($remote['data']['hash'])) {
            $remoteHash = $remote['data']['hash'];
            $localHash  = $local['hash'];

            if ($localHash !== 'unknown' && ($localHash === $remoteHash || str_starts_with($remoteHash, $localHash) || str_starts_with($localHash, $remoteHash))) {
                $isUpToDate = true;
            }
        }

        return [
            'is_up_to_date' => $isUpToDate,
            'local'         => $local,
            'remote'        => $remote,
            'checked_at'    => date('Y-m-d H:i:s'),
        ];
    }

    /**
     * Menjalankan pembaruan otomatis cerdas (Auto-Detect Engine).
     * Memprioritaskan Git CLI jika tersedia, atau fallback ke Pure-PHP ZIP.
     */
    public function pull(string $engine = 'auto'): array
    {
        $diag = $this->getSystemDiagnostics();

        if ($engine === 'auto') {
            if ($diag['supports_git']) {
                $engine = 'git';
            } elseif ($diag['supports_zip']) {
                $engine = 'zip';
            } else {
                return [
                    'success' => false,
                    'message' => 'Server tidak mendukung metode Git CLI (exec dinonaktifkan) maupun Pure-PHP ZIP (direktori tidak dapat ditulisi / ZipArchive tidak aktif).',
                    'logs'    => [],
                ];
            }
        }

        if ($engine === 'git') {
            return $this->pullViaGit();
        }

        return $this->pullViaZip();
    }

    /**
     * Metode 1: Tarik kode via Git CLI (git pull origin <branch>).
     */
    public function pullViaGit(): array
    {
        $diag = $this->getSystemDiagnostics();
        if (! $diag['supports_git']) {
            return [
                'success' => false,
                'message' => 'Git CLI tidak tersedia atau fungsi exec dinonaktifkan di server ini. Silakan gunakan metode Pure-PHP ZIP.',
                'logs'    => [],
            ];
        }

        $logs = [];
        $snap = $this->createPreUpdateBackup();
        if ($snap['success']) {
            $logs[] = '[BACKUP] ' . $snap['message'];
        }
        $cmdCd = 'cd ' . escapeshellarg($this->rootPath) . ' && ';

        // 1. Git fetch
        $fetchCmd = $cmdCd . 'git fetch origin ' . escapeshellarg($this->branch) . ' 2>&1';
        $outFetch = [];
        exec($fetchCmd, $outFetch, $retFetch);
        $logs[] = '[GIT FETCH] ' . (implode("\n", $outFetch) ?: 'OK');

        if ($retFetch !== 0) {
            return [
                'success' => false,
                'message' => 'Gagal menjalankan git fetch: ' . implode(' ', $outFetch),
                'logs'    => $logs,
            ];
        }

        // 2. Git pull origin
        $pullCmd = $cmdCd . 'git pull origin ' . escapeshellarg($this->branch) . ' 2>&1';
        $outPull = [];
        exec($pullCmd, $outPull, $retPull);
        $logs[] = '[GIT PULL] ' . (implode("\n", $outPull) ?: 'OK');

        if ($retPull !== 0) {
            return [
                'success' => false,
                'message' => 'Gagal menjalankan git pull: ' . implode(' ', $outPull),
                'logs'    => $logs,
            ];
        }

        // Dapatkan commit baru
        $newLocal = $this->getLocalCommitInfo();
        $this->settingModel->setVal('last_commit_hash', $newLocal['hash']);
        $this->settingModel->setVal('last_update_message', $newLocal['message']);
        $this->settingModel->setVal('last_update_at', date('Y-m-d H:i:s'));
        $this->settingModel->setVal('last_update_engine', 'git');

        // Jalankan tugas pasca-pembaruan
        $postRes = $this->runPostUpdateTasks();
        $logs    = array_merge($logs, $postRes['logs']);

        return [
            'success' => true,
            'message' => "Pembaruan berhasil ditarik via Git! Aplikasi kini berada pada commit {$newLocal['short_hash']}: {$newLocal['message']}",
            'logs'    => $logs,
        ];
    }

    /**
     * Metode 2: Tarik kode via Pure-PHP ZIP (Tanpa Git binary, tanpa SSH, tanpa exec!).
     */
    public function pullViaZip(): array
    {
        $diag = $this->getSystemDiagnostics();
        if (! $diag['has_zip_archive']) {
            return [
                'success' => false,
                'message' => 'Ekstensi PHP ZipArchive tidak terpasang di server VPS.',
                'logs'    => [],
            ];
        }
        if (! $diag['is_root_writable']) {
            return [
                'success' => false,
                'message' => 'Direktori aplikasi (' . $this->rootPath . ') tidak memiliki izin tulis untuk user web server (misal www-data / nobody). Pastikan CHMOD 755 / 775.',
                'logs'    => [],
            ];
        }

        $logs     = [];
        $snap     = $this->createPreUpdateBackup();
        if ($snap['success']) {
            $logs[] = '[BACKUP] ' . $snap['message'];
        } elseif (! empty($snap['message'])) {
            $logs[] = '[BACKUP-WARN] ' . $snap['message'];
        }
        $updateDir = $this->writePath . 'updates' . DIRECTORY_SEPARATOR;
        if (! is_dir($updateDir)) {
            @mkdir($updateDir, 0755, true);
        }

        $zipPath    = $updateDir . 'github_update_' . time() . '.zip';
        $extractDir = $updateDir . 'extracted_' . time() . DIRECTORY_SEPARATOR;

        // 1. Download Zipball dari GitHub
        $zipUrl = "https://github.com/{$this->repo}/archive/refs/heads/{$this->branch}.zip";
        $logs[] = "[DOWNLOAD] Mengunduh arsip zip dari: {$zipUrl}";

        $headers = [
            'User-Agent: PWPayroll-SystemUpdater',
        ];
        if (! empty($this->token)) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }

        $downloadRes = $this->downloadFile($zipUrl, $zipPath, $headers);
        if (! $downloadRes['success']) {
            // Coba alternatif API endpoint zipball
            $altUrl      = "https://api.github.com/repos/{$this->repo}/zipball/{$this->branch}";
            $logs[]      = "[DOWNLOAD] Mencoba URL alternatif API: {$altUrl}";
            $headers[]   = 'Accept: application/vnd.github.v3+json';
            $downloadRes = $this->downloadFile($altUrl, $zipPath, $headers);

            if (! $downloadRes['success']) {
                return [
                    'success' => false,
                    'message' => 'Gagal mengunduh arsip zip dari GitHub: ' . $downloadRes['message'],
                    'logs'    => $logs,
                ];
            }
        }

        $logs[] = '[DOWNLOAD] Berkas zip berhasil diunduh (' . number_format(filesize($zipPath) / 1024 / 1024, 2) . ' MB).';

        // 2. Ekstrak Berkas Zip
        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            @unlink($zipPath);
            return [
                'success' => false,
                'message' => 'Gagal membuka berkas zip yang diunduh (arsip rusak atau terpotong).',
                'logs'    => $logs,
            ];
        }

        @mkdir($extractDir, 0755, true);
        $zip->extractTo($extractDir);
        $zip->close();
        @unlink($zipPath);

        $logs[] = '[EXTRACT] Arsip zip berhasil diekstrak ke direktori sementara.';

        // 3. Cari subfolder teratas yang dibuat oleh GitHub
        $subdirs = glob($extractDir . '*', GLOB_ONLYDIR);
        $sourceDir = (! empty($subdirs)) ? $subdirs[0] . DIRECTORY_SEPARATOR : $extractDir;

        // 4. Salin berkas ke ROOTPATH dengan proteksi ketat
        $copyResult = $this->syncExtractedFiles($sourceDir, $this->rootPath);
        $logs[]     = "[COPY] Memperbarui berkas sistem: {$copyResult['updated']} diperbarui, {$copyResult['created']} baru dibuat, {$copyResult['skipped']} dilewati (diproteksi).";

        // 5. Bersihkan folder sementara
        $this->deleteDirectory($extractDir);

        // 6. Catat metadata commit
        $remoteInfo = $this->getRemoteCommitInfo();
        if ($remoteInfo['success'] && ! empty($remoteInfo['data']['hash'])) {
            $this->settingModel->setVal('last_commit_hash', $remoteInfo['data']['hash']);
            $this->settingModel->setVal('last_update_message', $remoteInfo['data']['message']);
        }
        $this->settingModel->setVal('last_update_at', date('Y-m-d H:i:s'));
        $this->settingModel->setVal('last_update_engine', 'pure_php_zip');

        // 7. Jalankan tugas pasca-pembaruan
        $postRes = $this->runPostUpdateTasks();
        $logs    = array_merge($logs, $postRes['logs']);

        return [
            'success' => true,
            'message' => "Pembaruan Pure-PHP ZIP berhasil diterapkan! {$copyResult['updated']} berkas diperbarui tanpa mengganggu data atau konfigurasi server.",
            'logs'    => $logs,
        ];
    }

    /**
     * Salin berkas secara rekursif dari folder sumber ke folder tujuan
     * dengan proteksi ketat agar tidak menimpa .env, public/uploads, atau writable.
     */
    protected function syncExtractedFiles(string $source, string $dest): array
    {
        $updated = 0;
        $created = 0;
        $skipped = 0;

        $dirIterator = new \RecursiveDirectoryIterator($source, \RecursiveDirectoryIterator::SKIP_DOTS);
        $iterator    = new \RecursiveIteratorIterator($dirIterator, \RecursiveIteratorIterator::SELF_FIRST);

        foreach ($iterator as $item) {
            $subPath = substr($item->getPathname(), strlen($source));

            // Normalisasi pemisah path ke slash
            $normalizedSubPath = str_replace('\\', '/', $subPath);

            // ATURAN PROTEKSI KRUSIAL (JANGAN TIMPA):
            // 1. File konfigurasi rahasia server
            if ($normalizedSubPath === '.env' || $normalizedSubPath === '.env.production') {
                $skipped++;
                continue;
            }
            // 2. Folder writable (cache, session, logs, temp)
            if ($normalizedSubPath === 'writable' || str_starts_with($normalizedSubPath, 'writable/')) {
                $skipped++;
                continue;
            }
            // 3. Folder uploads user (foto, sk_pensiun, sk_nip, logo, buku tabungan)
            if (str_starts_with($normalizedSubPath, 'public/uploads/')) {
                // Jika berkas sudah ada, jangan pernah timpa user upload
                if (file_exists($dest . $subPath)) {
                    $skipped++;
                    continue;
                }
            }
            // 4. Folder git jika sudah ada
            if ($normalizedSubPath === '.git' || str_starts_with($normalizedSubPath, '.git/')) {
                $skipped++;
                continue;
            }

            $targetPath = $dest . $subPath;

            if ($item->isDir()) {
                if (! is_dir($targetPath)) {
                    @mkdir($targetPath, 0755, true);
                    $created++;
                }
            } else {
                $targetDir = dirname($targetPath);
                if (! is_dir($targetDir)) {
                    @mkdir($targetDir, 0755, true);
                }

                $isNew = ! file_exists($targetPath);
                if (@copy($item->getPathname(), $targetPath)) {
                    if ($isNew) {
                        $created++;
                    } else {
                        $updated++;
                    }
                } else {
                    $skipped++;
                }
            }
        }

        return [
            'updated' => $updated,
            'created' => $created,
            'skipped' => $skipped,
        ];
    }

    /**
     * Menjalankan tugas pasca-pembaruan:
     * 1. Pembersihan cache CodeIgniter 4 & OPcache.
     * 2. Sinkronisasi skema basis data otomatis.
     * 3. Pencatatan audit log.
     */
    public function runPostUpdateTasks(): array
    {
        $logs = [];

        // 1. Bersihkan OPcache jika aktif
        if (function_exists('opcache_reset')) {
            @opcache_reset();
            $logs[] = '[CACHE] OPcache PHP berhasil direset.';
        }

        // 2. Bersihkan file cache CodeIgniter
        $cacheDir = $this->writePath . 'cache' . DIRECTORY_SEPARATOR;
        if (is_dir($cacheDir)) {
            $files = glob($cacheDir . '*');
            $cleared = 0;
            foreach ($files as $f) {
                if (is_file($f) && basename($f) !== '.gitkeep' && basename($f) !== 'index.html') {
                    @unlink($f);
                    $cleared++;
                }
            }
            $logs[] = "[CACHE] {$cleared} berkas cache CodeIgniter dibersihkan.";
        }

        // 3. Sinkronisasi Skema Database
        $dbSync = $this->syncDatabaseSchema();
        $logs[] = '[DATABASE] ' . $dbSync['message'];

        // 4. Audit Log
        AuditLogger::log(
            'SYSTEM_UPDATE',
            'Pembaruan aplikasi berhasil diterapkan dari GitHub (' . $this->repo . '@' . $this->branch . ')',
            'system_settings',
            null,
            null,
            ['repo' => $this->repo, 'branch' => $this->branch, 'time' => date('Y-m-d H:i:s')]
        );

        return [
            'success' => true,
            'logs'    => $logs,
        ];
    }

    /**
     * Sinkronisasi struktur tabel & kolom database untuk mencegah missing tables/columns.
     */
    public function syncDatabaseSchema(): array
    {
        try {
            $db = Database::connect();
            $applied = [];

            // 1. Pastikan tabel nip_change_logs ada
            if (! $db->tableExists('nip_change_logs')) {
                $sqlNipLogs = "
                    CREATE TABLE IF NOT EXISTS `nip_change_logs` (
                      `id` int unsigned NOT NULL AUTO_INCREMENT,
                      `employee_id` int NOT NULL,
                      `nip_lama` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
                      `nip_baru` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
                      `nama_pegawai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
                      `skpd_id` int DEFAULT NULL,
                      `nama_skpd` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
                      `alasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
                      `no_sk_bkn` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
                      `tgl_sk_bkn` date DEFAULT NULL,
                      `berkas_sk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
                      `jumlah_realisasi_terkait` int NOT NULL DEFAULT 0,
                      `detail_realisasi` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
                      `changed_by_user_id` int NOT NULL,
                      `changed_by_username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
                      `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
                      `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                      PRIMARY KEY (`id`),
                      KEY `idx_nip_change_emp` (`employee_id`),
                      KEY `idx_nip_change_old` (`nip_lama`),
                      KEY `idx_nip_change_new` (`nip_baru`),
                      KEY `idx_nip_change_created` (`created_at`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                ";
                $db->query($sqlNipLogs);
                $applied[] = 'Tabel nip_change_logs dibuat';
            }

            // 2. Pastikan kolom sumber_dana ada di tabel pegawai_pw
            if ($db->tableExists('pegawai_pw') && ! $db->fieldExists('sumber_dana', 'pegawai_pw')) {
                $db->query("ALTER TABLE `pegawai_pw` ADD COLUMN `sumber_dana` ENUM('APBD', 'BLUD') NOT NULL DEFAULT 'APBD' AFTER `status_aktif`");
                $applied[] = 'Kolom pegawai_pw.sumber_dana ditambahkan';
            }

            // 3. Pastikan kolom SK pensiun ada di tabel pegawai_pw
            if ($db->tableExists('pegawai_pw')) {
                if (! $db->fieldExists('file_sk_pensiun', 'pegawai_pw')) {
                    $db->query("ALTER TABLE `pegawai_pw` ADD COLUMN `file_sk_pensiun` VARCHAR(255) DEFAULT NULL");
                    $applied[] = 'Kolom pegawai_pw.file_sk_pensiun ditambahkan';
                }
                if (! $db->fieldExists('no_sk_pensiun', 'pegawai_pw')) {
                    $db->query("ALTER TABLE `pegawai_pw` ADD COLUMN `no_sk_pensiun` VARCHAR(100) DEFAULT NULL");
                    $applied[] = 'Kolom pegawai_pw.no_sk_pensiun ditambahkan';
                }
                if (! $db->fieldExists('tgl_sk_pensiun', 'pegawai_pw')) {
                    $db->query("ALTER TABLE `pegawai_pw` ADD COLUMN `tgl_sk_pensiun` DATE DEFAULT NULL");
                    $applied[] = 'Kolom pegawai_pw.tgl_sk_pensiun ditambahkan';
                }
                if (! $db->fieldExists('tmt_pensiun', 'pegawai_pw')) {
                    $db->query("ALTER TABLE `pegawai_pw` ADD COLUMN `tmt_pensiun` DATE DEFAULT NULL");
                    $applied[] = 'Kolom pegawai_pw.tmt_pensiun ditambahkan';
                }
            }

            // 4. Pastikan kolom tgl_sk & file_sk ada di tabel riwayat_mutasi_pegawai
            if ($db->tableExists('riwayat_mutasi_pegawai')) {
                if (! $db->fieldExists('tgl_sk', 'riwayat_mutasi_pegawai')) {
                    $db->query("ALTER TABLE `riwayat_mutasi_pegawai` ADD COLUMN `tgl_sk` DATE DEFAULT NULL AFTER `no_sk`");
                    $applied[] = 'Kolom riwayat_mutasi_pegawai.tgl_sk ditambahkan';
                }
                if (! $db->fieldExists('file_sk', 'riwayat_mutasi_pegawai')) {
                    $db->query("ALTER TABLE `riwayat_mutasi_pegawai` ADD COLUMN `file_sk` VARCHAR(255) DEFAULT NULL AFTER `tgl_sk`");
                    $applied[] = 'Kolom riwayat_mutasi_pegawai.file_sk ditambahkan';
                }
            }

            // 5. Pastikan kolom sumber_dana ada di skpd
            if ($db->tableExists('skpd') && ! $db->fieldExists('sumber_dana', 'skpd')) {
                $db->query("ALTER TABLE `skpd` ADD COLUMN `sumber_dana` ENUM('APBD', 'BLUD') NOT NULL DEFAULT 'APBD'");
                $applied[] = 'Kolom skpd.sumber_dana ditambahkan';
            }

            // 6. Pastikan kolom must_change_password & password_changed_at ada di users
            if ($db->tableExists('users')) {
                if (! $db->fieldExists('must_change_password', 'users')) {
                    $db->query("ALTER TABLE `users` ADD COLUMN `must_change_password` TINYINT(1) NOT NULL DEFAULT 0 AFTER `status`");
                    $applied[] = 'Kolom users.must_change_password ditambahkan';
                }
                if (! $db->fieldExists('password_changed_at', 'users')) {
                    $db->query("ALTER TABLE `users` ADD COLUMN `password_changed_at` DATETIME DEFAULT NULL AFTER `must_change_password`");
                    $applied[] = 'Kolom users.password_changed_at ditambahkan';
                }
            }

            $msg = empty($applied)
                ? 'Struktur skema database sudah sesuai dan lengkap.'
                : 'Sinkronisasi skema database selesai: ' . implode(', ', $applied);

            return [
                'success' => true,
                'message' => $msg,
                'applied' => $applied,
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => 'Peringatan migrasi database: ' . $e->getMessage(),
                'applied' => [],
            ];
        }
    }

    /**
     * Memvalidasi request Webhook dari GitHub (HMAC SHA256 signature atau secret token).
     */
    public function validateWebhookRequest($request): bool
    {
        $expectedSecret = (string) $this->webhookSecret;
        if (empty($expectedSecret)) {
            return false;
        }

        // Cek 1: Token query parameter (?secret=xxx)
        $querySecret = (string) $request->getGet('secret');
        if (! empty($querySecret) && hash_equals($expectedSecret, $querySecret)) {
            return true;
        }

        // Cek 2: Header X-Hub-Signature-256 dari GitHub
        $signatureHeader = (string) $request->getHeaderLine('X-Hub-Signature-256');
        if (! empty($signatureHeader) && str_starts_with($signatureHeader, 'sha256=')) {
            $rawBody   = (string) $request->getBody();
            $knownHash = substr($signatureHeader, 7);
            $calcHash  = hash_hmac('sha256', $rawBody, $expectedSecret);
            if (hash_equals($knownHash, $calcHash)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Simpan konfigurasi repository GitHub.
     */
    public function saveConfig(string $repo, string $branch, ?string $token = null, ?string $webhookSecret = null): void
    {
        $this->settingModel->setVal('github_repo', trim($repo));
        $this->settingModel->setVal('github_branch', trim($branch));

        if ($token !== null) {
            $this->settingModel->setVal('github_token', trim($token));
        }

        if (! empty($webhookSecret)) {
            $this->settingModel->setVal('github_webhook_secret', trim($webhookSecret));
        }
    }

    /**
     * Helper download file via cURL dengan stream buffer.
     */
    protected function downloadFile(string $url, string $savePath, array $headers = []): array
    {
        $fp = @fopen($savePath, 'w+');
        if (! $fp) {
            return [
                'success' => false,
                'message' => "Tidak dapat membuat file target penyimpanan di: {$savePath}",
            ];
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 300);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $exec = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        fclose($fp);

        if (! $exec || $httpCode < 200 || $httpCode >= 400) {
            @unlink($savePath);
            return [
                'success' => false,
                'message' => "HTTP {$httpCode}: " . ($error ?: 'Gagal mengunduh berkas dari server GitHub.'),
            ];
        }

        return [
            'success' => true,
            'message' => 'Berkas berhasil diunduh.',
        ];
    }

    /**
     * Helper HTTP GET via cURL.
     */
    protected function httpGet(string $url, array $headers = []): array
    {
        if (! extension_loaded('curl')) {
            $opts = [
                'http' => [
                    'method' => 'GET',
                    'header' => implode("\r\n", $headers),
                    'timeout' => 15,
                ],
            ];
            $context = stream_context_create($opts);
            $res = @file_get_contents($url, false, $context);
            if ($res === false) {
                return ['success' => false, 'message' => 'Gagal membuka koneksi stream ke URL.'];
            }
            return ['success' => true, 'body' => $res];
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $body     = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300 && $body !== false) {
            return ['success' => true, 'body' => $body];
        }

        return [
            'success' => false,
            'message' => "HTTP {$httpCode}: " . ($error ?: 'Tidak ada respon dari server.'),
            'body'    => $body,
        ];
    }

    /**
     * Hapus direktori rekursif.
     */
    protected function deleteDirectory(string $dir): bool
    {
        if (! is_dir($dir)) {
            return true;
        }
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . DIRECTORY_SEPARATOR . $file;
            is_dir($path) ? $this->deleteDirectory($path) : @unlink($path);
        }
        return @rmdir($dir);
    }

    /**
     * Buat arsip ZIP snapshot kode saat ini sebelum melakukan update (Auto-Backup).
     */
    public function createPreUpdateBackup(): array
    {
        if (! class_exists('ZipArchive')) {
            return ['success' => false, 'message' => 'ZipArchive tidak tersedia untuk auto-backup.'];
        }

        $backupDir = $this->writePath . 'updates' . DIRECTORY_SEPARATOR . 'backups' . DIRECTORY_SEPARATOR;
        if (! is_dir($backupDir)) {
            @mkdir($backupDir, 0755, true);
        }

        $localInfo = $this->getLocalCommitInfo();
        $tag       = preg_replace('/[^a-zA-Z0-9._-]/', '', (string) ($localInfo['short_hash'] ?? 'app'));
        $filename  = 'snapshot_' . date('Ymd_His') . '_' . ($tag ?: 'app') . '.zip';
        $zipPath   = $backupDir . $filename;

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return ['success' => false, 'message' => 'Gagal membuat file snapshot backup di ' . $backupDir];
        }

        $excludePrefixes = ['.env', 'writable/', 'public/uploads/', '.git/', 'node_modules/', 'vendor/'];
        $dirIterator     = new \RecursiveDirectoryIterator($this->rootPath, \RecursiveDirectoryIterator::SKIP_DOTS);
        $iterator        = new \RecursiveIteratorIterator($dirIterator, \RecursiveIteratorIterator::LEAVES_ONLY);

        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }
            $relPath = str_replace('\\', '/', substr($file->getPathname(), strlen($this->rootPath)));
            $skip    = false;
            foreach ($excludePrefixes as $pref) {
                if ($relPath === rtrim($pref, '/') || str_starts_with($relPath, $pref)) {
                    $skip = true;
                    break;
                }
            }
            if ($skip) {
                continue;
            }
            $zip->addFile($file->getPathname(), $relPath);
        }

        $zip->close();

        // Pertahankan maksimal 5 snapshot terbaru agar disk VPS tetap hemat
        $allZips = glob($backupDir . 'snapshot_*.zip') ?: [];
        rsort($allZips);
        if (count($allZips) > 5) {
            foreach (array_slice($allZips, 5) as $oldZip) {
                @unlink($oldZip);
            }
        }

        $sizeMb = number_format((@filesize($zipPath) ?: 0) / 1024 / 1024, 2);
        return [
            'success'  => true,
            'filename' => $filename,
            'message'  => "Snapshot kode sebelum update disimpan: {$filename} ({$sizeMb} MB).",
        ];
    }

    /**
     * Daftar snapshot backup lokal yang tersedia untuk rollback.
     */
    public function getLocalBackups(): array
    {
        $backupDir = $this->writePath . 'updates' . DIRECTORY_SEPARATOR . 'backups' . DIRECTORY_SEPARATOR;
        if (! is_dir($backupDir)) {
            return [];
        }

        $files = glob($backupDir . 'snapshot_*.zip') ?: [];
        rsort($files);

        $list = [];
        foreach ($files as $f) {
            $list[] = [
                'filename'   => basename($f),
                'size_mb'    => number_format((@filesize($f) ?: 0) / 1024 / 1024, 2),
                'created_at' => date('Y-m-d H:i:s', @filemtime($f) ?: time()),
            ];
        }
        return $list;
    }

    /**
     * Pulihkan kode aplikasi dari snapshot backup lokal tertentu.
     */
    public function rollbackFromBackup(string $filename): array
    {
        $cleanName = basename(trim($filename));
        if ($cleanName === '' || ! str_ends_with($cleanName, '.zip')) {
            return ['success' => false, 'message' => 'Nama berkas snapshot tidak valid.', 'logs' => []];
        }

        $backupDir = $this->writePath . 'updates' . DIRECTORY_SEPARATOR . 'backups' . DIRECTORY_SEPARATOR;
        $zipPath   = $backupDir . $cleanName;
        if (! is_file($zipPath)) {
            return ['success' => false, 'message' => 'Berkas snapshot tidak ditemukan di server.', 'logs' => []];
        }

        $diag = $this->getSystemDiagnostics();
        if (! $diag['has_zip_archive'] || ! $diag['is_root_writable']) {
            return ['success' => false, 'message' => 'Server tidak memiliki ZipArchive atau izin tulis direktori root.', 'logs' => []];
        }

        $extractDir = $this->writePath . 'updates' . DIRECTORY_SEPARATOR . 'rollback_' . time() . DIRECTORY_SEPARATOR;
        $logs       = ["[ROLLBACK] Memulihkan snapshot lokal: {$cleanName}"];

        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            return ['success' => false, 'message' => 'Gagal membuka berkas snapshot ZIP.', 'logs' => $logs];
        }

        @mkdir($extractDir, 0755, true);
        $zip->extractTo($extractDir);
        $zip->close();

        $copyResult = $this->syncExtractedFiles($extractDir, $this->rootPath);
        $logs[]     = "[RESTORE] {$copyResult['updated']} berkas dipulihkan, {$copyResult['created']} dibuat, {$copyResult['skipped']} diproteksi.";
        $this->deleteDirectory($extractDir);

        $this->settingModel->setVal('last_update_at', date('Y-m-d H:i:s'));
        $this->settingModel->setVal('last_update_engine', 'rollback_snapshot');
        $this->settingModel->setVal('last_update_message', 'Rollback dari snapshot ' . $cleanName);

        $postRes = $this->runPostUpdateTasks();
        $logs    = array_merge($logs, $postRes['logs']);

        return [
            'success' => true,
            'message' => "Rollback berhasil! Aplikasi dipulihkan ke snapshot {$cleanName} tanpa menyentuh database maupun .env.",
            'logs'    => $logs,
        ];
    }

    /**
     * Ambil daftar commit terbaru dari GitHub untuk opsi rollback ke versi sebelumnya.
     */
    public function getRecentRemoteCommits(int $limit = 8): array
    {
        $url     = "https://api.github.com/repos/{$this->repo}/commits?sha={$this->branch}&per_page=" . max(1, min(20, $limit));
        $headers = [
            'User-Agent: PWPayroll-SystemUpdater',
            'Accept: application/vnd.github.v3+json',
        ];
        if (! empty($this->token)) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }

        $res = $this->httpGet($url, $headers);
        if (! $res['success']) {
            return [];
        }

        $data = json_decode((string) $res['body'], true);
        if (! is_array($data)) {
            return [];
        }

        $commits = [];
        foreach ($data as $item) {
            if (! is_array($item) || empty($item['sha'])) {
                continue;
            }
            $commits[] = [
                'hash'       => $item['sha'],
                'short_hash' => substr($item['sha'], 0, 7),
                'message'    => strtok((string) ($item['commit']['message'] ?? ''), "\n") ?: '-',
                'author'     => (string) ($item['commit']['author']['name'] ?? 'GitHub'),
                'date'       => ! empty($item['commit']['author']['date']) ? date('Y-m-d H:i:s', strtotime($item['commit']['author']['date'])) : '',
            ];
        }
        return $commits;
    }

    /**
     * Unduh dan terapkan commit hash tertentu dari GitHub via Pure-PHP ZIP (Rollback ke versi commit).
     */
    public function pullCommitRef(string $commitHash): array
    {
        $commitHash = trim($commitHash);
        if (! preg_match('/^[a-f0-9]{7,40}$/i', $commitHash)) {
            return ['success' => false, 'message' => 'Format hash commit GitHub tidak valid (harus 7-40 karakter hex).', 'logs' => []];
        }

        $diag = $this->getSystemDiagnostics();
        if (! $diag['has_zip_archive'] || ! $diag['is_root_writable']) {
            return ['success' => false, 'message' => 'Server tidak mendukung Pure-PHP ZIP atau folder root tidak dapat ditulisi.', 'logs' => []];
        }

        $logs = [];
        $snap = $this->createPreUpdateBackup();
        if ($snap['success']) {
            $logs[] = '[BACKUP] ' . $snap['message'];
        }

        $updateDir  = $this->writePath . 'updates' . DIRECTORY_SEPARATOR;
        if (! is_dir($updateDir)) {
            @mkdir($updateDir, 0755, true);
        }
        $zipPath    = $updateDir . 'rollback_gh_' . time() . '.zip';
        $extractDir = $updateDir . 'extracted_rb_' . time() . DIRECTORY_SEPARATOR;

        $zipUrl  = "https://github.com/{$this->repo}/archive/{$commitHash}.zip";
        $headers = ['User-Agent: PWPayroll-SystemUpdater'];
        if (! empty($this->token)) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }
        $logs[]      = "[ROLLBACK-GH] Mengunduh commit {$commitHash} dari {$zipUrl}";
        $downloadRes = $this->downloadFile($zipUrl, $zipPath, $headers);

        if (! $downloadRes['success']) {
            $altUrl      = "https://api.github.com/repos/{$this->repo}/zipball/{$commitHash}";
            $headers[]   = 'Accept: application/vnd.github.v3+json';
            $logs[]      = "[ROLLBACK-GH] Mencoba API zipball: {$altUrl}";
            $downloadRes = $this->downloadFile($altUrl, $zipPath, $headers);
            if (! $downloadRes['success']) {
                return ['success' => false, 'message' => 'Gagal mengunduh commit dari GitHub: ' . $downloadRes['message'], 'logs' => $logs];
            }
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            @unlink($zipPath);
            return ['success' => false, 'message' => 'Berkas ZIP commit dari GitHub rusak atau tidak dapat dibuka.', 'logs' => $logs];
        }

        @mkdir($extractDir, 0755, true);
        $zip->extractTo($extractDir);
        $zip->close();
        @unlink($zipPath);

        $subdirs    = glob($extractDir . '*', GLOB_ONLYDIR);
        $sourceDir  = (! empty($subdirs)) ? $subdirs[0] . DIRECTORY_SEPARATOR : $extractDir;
        $copyResult = $this->syncExtractedFiles($sourceDir, $this->rootPath);
        $logs[]     = "[RESTORE] {$copyResult['updated']} berkas diperbarui, {$copyResult['created']} dibuat, {$copyResult['skipped']} diproteksi.";
        $this->deleteDirectory($extractDir);

        $short = substr($commitHash, 0, 7);
        $this->settingModel->setVal('last_commit_hash', $commitHash);
        $this->settingModel->setVal('last_update_message', 'Rollback ke commit ' . $short);
        $this->settingModel->setVal('last_update_at', date('Y-m-d H:i:s'));
        $this->settingModel->setVal('last_update_engine', 'rollback_github');

        $postRes = $this->runPostUpdateTasks();
        $logs    = array_merge($logs, $postRes['logs']);

        return [
            'success' => true,
            'message' => "Rollback ke commit {$short} berhasil diterapkan tanpa mengganggu database maupun .env.",
            'logs'    => $logs,
        ];
    }
}

