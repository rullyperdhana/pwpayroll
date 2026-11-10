<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\SystemUpdater;
use CodeIgniter\HTTP\ResponseInterface;

class SystemUpdateController extends BaseController
{
    /**
     * Tampilan utama pusat pembaruan sistem dari GitHub.
     */
    public function index()
    {
        if (! $this->isSuper) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Hanya Admin / Superadmin yang dapat mengakses fitur Pembaruan Sistem.');
        }

        $updater = new SystemUpdater();
        $diag    = $updater->getSystemDiagnostics();
        $check   = $updater->checkForUpdates();

        return $this->render('system_update/index', [
            'title'        => 'Pembaruan Sistem (GitHub Auto-Updater)',
            'activeMenu'   => 'system-update',
            'diag'         => $diag,
            'check'        => $check,
            'local'        => $check['local'],
            'remote'       => $check['remote'],
            'isUpToDate'   => $check['is_up_to_date'],
            'recentLogs'   => session()->getFlashdata('update_logs') ?: [],
            'webhookUrl'   => site_url('system-update/webhook'),
        ]);
    }

    /**
     * Eksekusi penarikan kode pembaruan dari GitHub.
     */
    public function pull()
    {
        if (! $this->isSuper) {
            return redirect()->to('/system-update')->with('error', 'Akses ditolak.');
        }

        $engine  = (string) ($this->request->getPost('engine') ?: 'auto');
        $updater = new SystemUpdater();

        $res = $updater->pull($engine);

        if ($res['success']) {
            return redirect()->to('/system-update')
                ->with('success', $res['message'])
                ->with('update_logs', $res['logs']);
        }

        return redirect()->to('/system-update')
            ->with('error', $res['message'])
            ->with('update_logs', $res['logs']);
    }

    /**
     * Simpan konfigurasi GitHub repository, branch, token, dan webhook secret.
     */
    public function saveConfig()
    {
        if (! $this->isSuper) {
            return redirect()->to('/system-update')->with('error', 'Akses ditolak.');
        }

        $repo          = trim((string) $this->request->getPost('github_repo'));
        $branch        = trim((string) $this->request->getPost('github_branch'));
        $token         = trim((string) $this->request->getPost('github_token'));
        $webhookSecret = trim((string) $this->request->getPost('github_webhook_secret'));

        if (empty($repo) || empty($branch)) {
            return redirect()->to('/system-update')->with('error', 'Nama repositori GitHub dan Branch tidak boleh kosong.');
        }

        $updater = new SystemUpdater();
        $updater->saveConfig($repo, $branch, $token, $webhookSecret);

        AuditLogger::log('UPDATE_CONFIG', "Memperbarui konfigurasi GitHub updater ({$repo}@{$branch})", 'system_settings');

        return redirect()->to('/system-update')->with('success', 'Konfigurasi GitHub updater berhasil disimpan.');
    }

    /**
     * Jalankan sinkronisasi struktur skema basis data secara manual.
     */
    public function syncDb()
    {
        if (! $this->isSuper) {
            return redirect()->to('/system-update')->with('error', 'Akses ditolak.');
        }

        $updater = new SystemUpdater();
        $res     = $updater->syncDatabaseSchema();

        if ($res['success']) {
            return redirect()->to('/system-update')->with('success', $res['message']);
        }

        return redirect()->to('/system-update')->with('error', $res['message']);
    }

    /**
     * Bersihkan file cache CodeIgniter dan reset OPcache secara manual.
     */
    public function clearCache()
    {
        if (! $this->isSuper) {
            return redirect()->to('/system-update')->with('error', 'Akses ditolak.');
        }

        $updater = new SystemUpdater();
        $res     = $updater->runPostUpdateTasks();

        return redirect()->to('/system-update')
            ->with('success', 'Cache aplikasi dan OPcache PHP berhasil dibersihkan.')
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
