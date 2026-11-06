<?php

namespace App\Controllers;

use App\Models\AuditLogModel;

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
}
