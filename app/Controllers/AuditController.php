<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\BankAccountLogModel;
use App\Models\SkpdModel;

class AuditController extends BaseController
{
    public function index()
    {
        if (! $this->canAccess('audit-logs')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Audit Trail.');
        }

        $model  = new AuditLogModel();
        $action = trim((string) $this->request->getGet('action')) ?: null;
        $search = trim((string) $this->request->getGet('q')) ?: null;

        $db      = \Config\Database::connect();
        $actions = $db->query("SELECT DISTINCT action FROM audit_logs ORDER BY action ASC")->getResultArray();

        $logs = $model->getFiltered($action, $search, 30);

        return $this->render('audit/index', [
            'title'        => 'Audit Trail & Log Aktivitas Sistem',
            'activeMenu'   => 'audit-logs',
            'logs'         => $logs,
            'pager'        => $model->pager,
            'actions'      => $actions,
            'filterAction' => $action ?? '',
            'search'       => $search ?? '',
        ]);
    }

    /**
     * Audit Trail Perubahan Nomor Rekening Bank Kalsel & Deteksi Rekening Ganda.
     */
    public function rekening()
    {
        if (! $this->canAccess('audit-rekening') && ! $this->canAccess('audit-logs') && ! $this->isSuper && ! $this->isAdminBpkad) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin melihat audit rekening.');
        }

        $logModel = new BankAccountLogModel();
        $search   = trim((string) $this->request->getGet('q')) ?: null;
        $skpdId   = (int) $this->request->getGet('skpd_id') ?: null;

        $scopedIds = $this->allowedSkpdIds;

        $perPage = (int) ($this->request->getGet('per_page') ?: 25);
        if (! in_array($perPage, [15, 25, 50, 100], true)) {
            $perPage = 25;
        }

        $logs       = $logModel->getLogsPaginated($skpdId, $search, $scopedIds, $perPage);
        $duplicates = $logModel->getDuplicateAccounts($scopedIds);
        $skpdList   = $this->getScopedSkpdDropdown();

        return $this->render('audit/rekening', [
            'title'        => 'Pengawasan & Audit Rekening Bank Kalsel',
            'activeMenu'   => 'audit-rekening',
            'logs'         => $logs,
            'pager'        => $logModel->pager,
            'totalLogs'    => $logModel->pager->getTotal('default'),
            'duplicates'   => $duplicates,
            'skpdList'     => $skpdList,
            'search'       => $search ?? '',
            'selectedSkpd' => $skpdId,
            'perPage'      => $perPage,
        ]);
    }

    /**
     * Unduh berkas scan/foto buku tabungan pendukung perubahan rekening.
     */
    public function downloadBukuTabungan(string $filename)
    {
        if (! $this->canAccess('audit-rekening') && ! $this->canAccess('audit-logs') && ! $this->isSuper && ! $this->isAdminBpkad && ! $this->isKoordinator) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $cleanFilename = basename($filename);
        $filepath      = FCPATH . 'uploads/buku_tabungan/' . $cleanFilename;

        if (! file_exists($filepath)) {
            return redirect()->back()->with('error', 'Berkas buku tabungan tidak ditemukan di server.');
        }

        return $this->response->download($filepath, null);
    }
}

