<?php

namespace App\Controllers;

use App\Models\SkpdModel;

class MonitoringController extends BaseController
{
    public function index()
    {
        if (! $this->canAccess('monitoring')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Matriks Kepatuhan.');
        }

        $db         = \Config\Database::connect();
        $skpdModel  = new SkpdModel();
        $year       = $this->activeYear;
        $search     = trim((string) $this->request->getGet('q'));
        $indukId    = (int) ($this->request->getGet('induk_id') ?: 0);
        $sumberDana = trim((string) $this->request->getGet('sumber_dana')) ?: null;
        if ($sumberDana !== null && ! in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $sumberDana = null;
        }

        $targetIds = null;
        if ($this->isKoordinator) {
            $targetIds = $this->allowedSkpdIds ?: [0];
        } elseif ($indukId > 0) {
            $targetIds = $skpdModel->getSubtreeIds($indukId);
        }

        // Load active payroll units (units that have >0 active PPPK-PW employees or payments in the active year)
        $unitSql = "
            SELECT s.id_skpd, s.kode_skpd, s.nama_skpd, s.is_skpd, s.sumber_dana,
                   (SELECT COUNT(*) FROM pegawai_pw pw WHERE pw.idskpd = s.id_skpd AND pw.status_aktif = 'Aktif') AS pegawai_aktif
            FROM skpd s
            WHERE 1=1
        ";
        $params = [];

        if (! empty($targetIds)) {
            $placeholders = implode(',', array_fill(0, count($targetIds), '?'));
            $unitSql     .= " AND s.id_skpd IN ({$placeholders})";
            $params       = array_merge($params, $targetIds);
        }

        if ($sumberDana !== null) {
            $unitSql .= " AND s.sumber_dana = ?";
            $params[] = $sumberDana;
        }

        if ($search !== '') {
            $unitSql .= " AND (s.nama_skpd LIKE ? OR s.kode_skpd LIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $unitSql .= " ORDER BY s.kode_skpd ASC";
        $rawUnits = $db->query($unitSql, $params)->getResultArray();

        // Aggregate monthly payment records per (skpd_id, month)
        $paySql = "
            SELECT pt.skpd_id, p.month,
                   COUNT(p.id) AS tx_count,
                   MIN(p.id) AS first_payment_id,
                   SUM(p.total_employees) AS paid_emp,
                   SUM(p.total_amount) AS paid_amount,
                   MAX(CASE p.workflow_status
                       WHEN 'sp2d' THEN 3
                       WHEN 'verified' THEN 2
                       WHEN 'spm' THEN 2
                       ELSE 1
                   END) AS status_rank
            FROM tb_payment p
            JOIN rka_settings r ON r.id = p.rka_id
            JOIN pptk_settings pt ON pt.id = r.pptk_id
            WHERE p.year = ?
            GROUP BY pt.skpd_id, p.month
        ";
        $payRows = $db->query($paySql, [$year])->getResultArray();

        $rankToStatus = [
            3 => 'sp2d',
            2 => 'verified',
            1 => 'draft',
        ];

        $payMatrix = [];
        foreach ($payRows as $pr) {
            $sid = (int) $pr['skpd_id'];
            $m   = (int) $pr['month'];
            $payMatrix[$sid][$m] = [
                'tx_count'   => (int) $pr['tx_count'],
                'payment_id' => (int) $pr['first_payment_id'],
                'paid_emp'   => (int) $pr['paid_emp'],
                'amount'     => (float) $pr['paid_amount'],
                'status'     => $rankToStatus[(int) $pr['status_rank']] ?? 'draft',
            ];
        }

        // Filter to operational units that actually have active employees or transactions in this year
        $units = [];
        foreach ($rawUnits as $u) {
            $sid    = (int) $u['id_skpd'];
            $pegCnt = (int) $u['pegawai_aktif'];
            if ($pegCnt <= 0 && empty($payMatrix[$sid])) {
                continue;
            }
            $u['is_sub'] = SkpdModel::extractUnitSuffix((string) $u['kode_skpd']) !== '0000';
            $u['months'] = $payMatrix[$sid] ?? [];
            $units[]     = $u;
        }

        $totalActiveUnits = count($units);
        $monthStats       = [];
        for ($m = 1; $m <= 12; $m++) {
            $doneUnits = 0;
            $sp2dUnits = 0;
            $sumAmt    = 0.0;
            foreach ($units as $u) {
                if (isset($u['months'][$m])) {
                    $doneUnits++;
                    $sumAmt += $u['months'][$m]['amount'];
                    if ($u['months'][$m]['status'] === 'sp2d') {
                        $sp2dUnits++;
                    }
                }
            }
            $monthStats[$m] = [
                'done'   => $doneUnits,
                'sp2d'   => $sp2dUnits,
                'amount' => $sumAmt,
                'pct'    => $totalActiveUnits > 0 ? round(($doneUnits / $totalActiveUnits) * 100, 1) : 0.0,
            ];
        }

        // Pagination setup agar tabel matriks tidak terlalu panjang ke bawah
        $perPage = (int) ($this->request->getGet('per_page') ?: 20);
        if (! in_array($perPage, [10, 15, 20, 25, 50, 100], true)) {
            $perPage = 20;
        }
        $page = max(1, (int) ($this->request->getGet('page') ?: 1));
        $offset = ($page - 1) * $perPage;
        $pagedUnits = array_slice($units, $offset, $perPage);

        $pager = service('pager');
        $pager->store('default', $page, $perPage, $totalActiveUnits);

        // Induk options for top-level filter (Superadmin/Admin)
        $indukOptions = [];
        if ($this->isSuper) {
            $hierarchy    = $skpdModel->getHierarchyTree('', 'all', $year);
            $indukOptions = $hierarchy['indukOptions'];
        }

        return $this->render('monitoring/index', [
            'title'            => 'Matriks Kepatuhan Penggajian 12 Bulan',
            'activeMenu'       => 'monitoring',
            'units'            => $pagedUnits,
            'totalActiveUnits' => $totalActiveUnits,
            'monthStats'       => $monthStats,
            'indukOptions'     => $indukOptions,
            'filterInduk'      => $indukId,
            'filterSumberDana' => $sumberDana,
            'search'           => $search,
            'perPage'          => $perPage,
            'currentPage'      => $page,
            'pager'            => $pager,
        ]);
    }
}

