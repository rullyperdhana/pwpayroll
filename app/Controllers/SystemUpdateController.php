<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\SystemUpdater;
use CodeIgniter\HTTP\ResponseInterface;

class SystemUpdateController extends BaseController
{
    /**
     * Tampilan utama pusat pembaruan sistem dialihkan ke tab Pembaruan Sistem di /settings.
     */
    public function index()
    {
        return redirect()->to('/settings?tab=update');
    }

    /**
     * Eksekusi penarikan kode pembaruan dari GitHub.
     */
    public function pull()
    {
        if (! $this->isSuper) {
            return redirect()->to('/settings?tab=update')->with('error', 'Akses ditolak.');
        }

        $engine  = (string) ($this->request->getPost('engine') ?: 'auto');
        $updater = new SystemUpdater();

        $res = $updater->pull($engine);

        if ($res['success']) {
            return redirect()->to('/settings?tab=update')
                ->with('success', $res['message'])
                ->with('update_logs', $res['logs']);
        }

        return redirect()->to('/settings?tab=update')
            ->with('error', $res['message'])
            ->with('update_logs', $res['logs']);
    }

    /**
     * Simpan konfigurasi GitHub repository, branch, token, dan webhook secret.
     */
    public function saveConfig()
    {
        if (! $this->isSuper) {
            return redirect()->to('/settings?tab=update')->with('error', 'Akses ditolak.');
        }

        $repo          = trim((string) $this->request->getPost('github_repo'));
        $branch        = trim((string) $this->request->getPost('github_branch'));
        $token         = trim((string) $this->request->getPost('github_token'));
        $webhookSecret = trim((string) $this->request->getPost('github_webhook_secret'));

        if (empty($repo) || empty($branch)) {
            return redirect()->to('/settings?tab=update')->with('error', 'Nama repositori GitHub dan Branch tidak boleh kosong.');
        }

        $updater = new SystemUpdater();
        $updater->saveConfig($repo, $branch, $token, $webhookSecret);

        AuditLogger::log('UPDATE_CONFIG', "Memperbarui konfigurasi GitHub updater ({$repo}@{$branch})", 'system_settings');

        return redirect()->to('/settings?tab=update')->with('success', 'Konfigurasi GitHub updater berhasil disimpan.');
    }

    /**
     * Jalankan sinkronisasi struktur skema basis data secara manual.
     */
    public function syncDb()
    {
        if (! $this->isSuper) {
            return redirect()->to('/settings?tab=update')->with('error', 'Akses ditolak.');
        }

        $updater = new SystemUpdater();
        $res     = $updater->syncDatabaseSchema();

        if ($res['success']) {
            return redirect()->to('/settings?tab=update')->with('success', $res['message']);
        }

        return redirect()->to('/settings?tab=update')->with('error', $res['message']);
    }

    /**
     * Bersihkan file cache CodeIgniter dan reset OPcache secara manual.
     */
    public function clearCache()
    {
        if (! $this->isSuper) {
            return redirect()->to('/settings?tab=update')->with('error', 'Akses ditolak.');
        }

        $updater = new SystemUpdater();
        $res     = $updater->runPostUpdateTasks();

        return redirect()->to('/settings?tab=update')
            ->with('success', 'Cache aplikasi dan OPcache PHP berhasil dibersihkan.')
            ->with('update_logs', $res['logs']);
    }

    /**
     * Rollback kode aplikasi dari snapshot backup lokal sebelum update.
     */
    public function rollbackLocal()
    {
        if (! $this->isSuper) {
            return redirect()->to('/settings?tab=update')->with('error', 'Akses ditolak.');
        }

        $filename = (string) $this->request->getPost('filename');
        $updater  = new SystemUpdater();
        $res      = $updater->rollbackFromBackup($filename);

        if ($res['success']) {
            AuditLogger::log('ROLLBACK_LOCAL', $res['message'], 'system_update');
            return redirect()->to('/settings?tab=update')
                ->with('success', $res['message'])
                ->with('update_logs', $res['logs']);
        }

        return redirect()->to('/settings?tab=update')
            ->with('error', $res['message'])
            ->with('update_logs', $res['logs']);
    }

    /**
     * Rollback kode aplikasi ke hash commit GitHub tertentu via Pure-PHP ZIP.
     */
    public function rollbackCommit()
    {
        if (! $this->isSuper) {
            return redirect()->to('/settings?tab=update')->with('error', 'Akses ditolak.');
        }

        $commitHash = trim((string) $this->request->getPost('commit_hash'));
        $updater    = new SystemUpdater();
        $res        = $updater->pullCommitRef($commitHash);

        if ($res['success']) {
            AuditLogger::log('ROLLBACK_GITHUB', $res['message'], 'system_update');
            return redirect()->to('/settings?tab=update')
                ->with('success', $res['message'])
                ->with('update_logs', $res['logs']);
        }

        return redirect()->to('/settings?tab=update')
            ->with('error', $res['message'])
            ->with('update_logs', $res['logs']);
    }

    /**
     * Endpoint Webhook Otomatis dari GitHub (Trigger saat `git push origin main`).
     * Tidak memerlukan session login karena divalidasi dengan signature HMAC SHA256 / secret token.
     */
    public function webhook(): ResponseInterface
    {
        $updater = new SystemUpdater();

        if (! $updater->validateWebhookRequest($this->request)) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Validasi secret webhook atau signature X-Hub-Signature-256 gagal.',
            ]);
        }

        // Tangani event ping dari GitHub saat webhook pertama kali dibuat
        $event = (string) $this->request->getHeaderLine('X-GitHub-Event');
        if ($event === 'ping') {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'PONG! GitHub Webhook terhubung dengan sukses ke PW-PAYROLL.',
            ]);
        }

        // Jalankan update secara otomatis
        $res = $updater->pull('auto');

        if ($res['success']) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => $res['message'],
                'logs'    => $res['logs'],
            ]);
        }

        return $this->response->setStatusCode(500)->setJSON([
            'status'  => 'error',
            'message' => $res['message'],
            'logs'    => $res['logs'],
        ]);
    }
}

