<?php

namespace App\Controllers;

use App\Models\RkaModel;
use App\Models\SkpdModel;
use App\Models\ReportSettingModel;

class ExecutiveController extends BaseController
{
    /**
     * Tampilan Utama Executive BI Dashboard Pemprov Kalimantan Selatan.
     */
    public function index()
    {
        if (! $this->canAccess('executive-dashboard') && ! $this->canAccess('dashboard') && ! $this->isSuper && ! $this->isAdminBpkad) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak ke Executive BI Dashboard.');
        }

        $year       = (int) ($this->request->getGet('year') ?: $this->activeYear);
        $sumberDana = trim((string) $this->request->getGet('sumber_dana')) ?: null;
        if ($sumberDana !== null && ! in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $sumberDana = null;
        }
        $search  = trim((string) $this->request->getGet('q'));
        $perPage = (int) ($this->request->getGet('per_page') ?: 15);
        if (! in_array($perPage, [10, 15, 20, 25, 50, 100], true)) {
            $perPage = 15;
        }
        $page = max(1, (int) ($this->request->getGet('page') ?: 1));

        $data = $this->aggregateExecutiveData($year, $sumberDana);
        $fullLeaderboard = $data['skpdLeaderboard'] ?? [];

        // Filter leaderboard jika ada pencarian nama / kode / klaster SKPD
        if ($search !== '') {
            $fullLeaderboard = array_values(array_filter($fullLeaderboard, static function ($item) use ($search) {
                return (stripos($item['nama_skpd'], $search) !== false)
                    || (stripos((string) $item['kode_skpd'], $search) !== false)
                    || (stripos($item['cluster'], $search) !== false)
                    || (stripos((string) ($item['sumber_dana'] ?? ''), $search) !== false);
            }));
        }

        $totalSkpd = count($fullLeaderboard);
        $offset = ($page - 1) * $perPage;
        $pagedLeaderboard = array_slice($fullLeaderboard, $offset, $perPage);

        $pager = service('pager');
        $pager->store('default', $page, $perPage, $totalSkpd);

        return $this->render('executive/index', array_merge($data, [
            'title'           => 'Executive BI Dashboard Belanja Pegawai',
            'activeMenu'      => 'executive-dashboard',
            'year'            => $year,
            'sumberDana'      => $sumberDana,
            'search'          => $search,
            'perPage'         => $perPage,
            'currentPage'     => $page,
            'totalSkpd'       => $totalSkpd,
            'skpdLeaderboard' => $pagedLeaderboard,
            'pager'           => $pager,
        ]));
    }

    /**
     * Cetak Ringkasan Eksekutif Resmi Format A4 Landscape.
     */
    public function print()
    {
        if (! $this->canAccess('executive-dashboard') && ! $this->canAccess('dashboard') && ! $this->isSuper && ! $this->isAdminBpkad) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $year       = (int) ($this->request->getGet('year') ?: $this->activeYear);
        $sumberDana = trim((string) $this->request->getGet('sumber_dana')) ?: null;
        if ($sumberDana !== null && ! in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $sumberDana = null;
        }
        $data = $this->aggregateExecutiveData($year, $sumberDana);

        $repModel = new ReportSettingModel();
        $rep = $repModel->getBySkpd(0); // SKPD 0 = Induk Pemprov Kalsel

        return view('executive/print', array_merge($data, [
            'year'          => $year,
            'sumberDana'    => $sumberDana,
            'reportSetting' => $rep,
            'sysSettings'   => $this->sysSettings,
        ]));
    }

    /**
     * Kumpulan kalkulasi analitik makro belanja pegawai APBD & BLUD.
     */
    protected function aggregateExecutiveData(int $year, ?string $sumberDana = null): array
    {
        $db = \Config\Database::connect();
        $scopedIds = $this->allowedSkpdIds;

        // 1. Pagu Anggaran RKA Belanja Pegawai PPPK-PW
        $paguSql = "
            SELECT COALESCE(SUM(r.pagu_anggaran), 0) AS total_pagu
            FROM rka_settings r
            JOIN pptk_settings pt ON pt.id = r.pptk_id
            JOIN skpd s ON s.id_skpd = pt.skpd_id
            WHERE r.tahun = ?
        ";
        $paguParams = [(string) $year];
        if (! empty($scopedIds)) {
            $ph = implode(',', array_fill(0, count($scopedIds), '?'));
            $paguSql .= " AND pt.skpd_id IN ({$ph})";
            $paguParams = array_merge($paguParams, $scopedIds);
        }
        if ($sumberDana !== null) {
            $paguSql .= " AND s.sumber_dana = ?";
            $paguParams[] = $sumberDana;
        }
        $totalPagu = (float) ($db->query($paguSql, $paguParams)->getRowArray()['total_pagu'] ?? 0);

        // 2. Realisasi Gaji Rutin (tb_payment)
        $gajiSql = "
            SELECT COALESCE(SUM(p.total_amount), 0) AS total_gaji,
                   COALESCE(SUM(CASE WHEN p.workflow_status = 'sp2d' THEN p.total_amount ELSE 0 END), 0) AS gaji_cair
            FROM tb_payment p
            JOIN rka_settings r ON r.id = p.rka_id
            JOIN pptk_settings pt ON pt.id = r.pptk_id
            JOIN skpd s ON s.id_skpd = pt.skpd_id
            WHERE p.year = ?
        ";
        $gajiParams = [$year];
        if (! empty($scopedIds)) {
            $ph = implode(',', array_fill(0, count($scopedIds), '?'));
            $gajiSql .= " AND pt.skpd_id IN ({$ph})";
            $gajiParams = array_merge($gajiParams, $scopedIds);
        }
        if ($sumberDana !== null) {
            $gajiSql .= " AND s.sumber_dana = ?";
            $gajiParams[] = $sumberDana;
        }
        $gajiRow = $db->query($gajiSql, $gajiParams)->getRowArray();
        $gajiCair = (float) ($gajiRow['gaji_cair'] ?? 0);

        // 3. Realisasi THR Keagamaan (tb_thr)
        $thrSql = "
            SELECT COALESCE(SUM(CASE WHEN t.workflow_status = 'sp2d' THEN t.total_amount ELSE 0 END), 0) AS thr_cair
            FROM tb_thr t
            JOIN rka_settings r ON r.id = t.rka_id
            JOIN pptk_settings pt ON pt.id = r.pptk_id
            JOIN skpd s ON s.id_skpd = pt.skpd_id
            WHERE t.year = ?
        ";
        $thrParams = [$year];
        if (! empty($scopedIds)) {
            $ph = implode(',', array_fill(0, count($scopedIds), '?'));
            $thrSql .= " AND pt.skpd_id IN ({$ph})";
            $thrParams = array_merge($thrParams, $scopedIds);
        }
        if ($sumberDana !== null) {
            $thrSql .= " AND s.sumber_dana = ?";
            $thrParams[] = $sumberDana;
        }
        $thrCair = (float) ($db->query($thrSql, $thrParams)->getRowArray()['thr_cair'] ?? 0);

        // 4. Realisasi Gaji Ke-13 (tb_gaji13)
        $gaji13Sql = "
            SELECT COALESCE(SUM(CASE WHEN g.workflow_status = 'sp2d' THEN g.total_amount ELSE 0 END), 0) AS gaji13_cair
            FROM tb_gaji13 g
            JOIN rka_settings r ON r.id = g.rka_id
            JOIN pptk_settings pt ON pt.id = r.pptk_id
            JOIN skpd s ON s.id_skpd = pt.skpd_id
            WHERE g.year = ?
        ";
        $gaji13Params = [$year];
        if (! empty($scopedIds)) {
            $ph = implode(',', array_fill(0, count($scopedIds), '?'));
            $gaji13Sql .= " AND pt.skpd_id IN ({$ph})";
            $gaji13Params = array_merge($gaji13Params, $scopedIds);
        }
        if ($sumberDana !== null) {
            $gaji13Sql .= " AND s.sumber_dana = ?";
            $gaji13Params[] = $sumberDana;
        }
        $gaji13Cair = (float) ($db->query($gaji13Sql, $gaji13Params)->getRowArray()['gaji13_cair'] ?? 0);

        // Total Realisasi & Sisa Pagu
        $totalRealisasi = $gajiCair + $thrCair + $gaji13Cair;
        $sisaPagu       = max(0.0, $totalPagu - $totalRealisasi);
        $persenSerapan  = $totalPagu > 0 ? round(($totalRealisasi / $totalPagu) * 100, 2) : 0;

        // 5. Data Pegawai Aktif & Rata-rata Take Home Pay
        $pegSql = "
            SELECT COUNT(*) AS total_pegawai,
                   SUM(CASE WHEN sumber_dana = 'APBD' THEN 1 ELSE 0 END) AS peg_apbd,
                   SUM(CASE WHEN sumber_dana = 'BLUD' THEN 1 ELSE 0 END) AS peg_blud,
                   COALESCE(AVG(gapok + tunjangan - pajak - iwp - potongan), 0) AS avg_netto,
                   COALESCE(SUM(gapok + tunjangan - pajak - iwp - potongan), 0) AS sum_netto_per_bulan
            FROM pegawai_pw
            WHERE status_aktif = 'Aktif'
        ";
        $pegParams = [];
        if (! empty($scopedIds)) {
            $ph = implode(',', array_fill(0, count($scopedIds), '?'));
            $pegSql .= " AND idskpd IN ({$ph})";
            $pegParams = $scopedIds;
        }
        if ($sumberDana !== null) {
            $pegSql .= " AND sumber_dana = ?";
            $pegParams[] = $sumberDana;
        }
        $pegRow = $db->query($pegSql, $pegParams)->getRowArray();
        $totalPegawaiAktif = (int) ($pegRow['total_pegawai'] ?? 0);
        $pegApbd           = (int) ($pegRow['peg_apbd'] ?? 0);
        $pegBlud           = (int) ($pegRow['peg_blud'] ?? 0);
        $avgNetto          = (float) ($pegRow['avg_netto'] ?? 0);

        // 6. Tren Realisasi Bulanan (Bulan 1 sampai 12)
        $monthlyTrend = [];
        for ($m = 1; $m <= 12; $m++) {
            // Gaji rutin per bulan
            $mGajiSql = "
                SELECT COALESCE(SUM(p.total_amount), 0) AS cair,
                       COALESCE(SUM(p.total_employees), 0) AS emp
                FROM tb_payment p
                JOIN rka_settings r ON r.id = p.rka_id
                JOIN pptk_settings pt ON pt.id = r.pptk_id
                JOIN skpd s ON s.id_skpd = pt.skpd_id
                WHERE p.year = ? AND p.month = ? AND p.workflow_status = 'sp2d'
            ";
            $mGajiParams = [$year, $m];
            if (! empty($scopedIds)) {
                $ph = implode(',', array_fill(0, count($scopedIds), '?'));
                $mGajiSql .= " AND pt.skpd_id IN ({$ph})";
                $mGajiParams = array_merge($mGajiParams, $scopedIds);
            }
            if ($sumberDana !== null) {
                $mGajiSql .= " AND s.sumber_dana = ?";
                $mGajiParams[] = $sumberDana;
            }
            $mGajiRow = $db->query($mGajiSql, $mGajiParams)->getRowArray();
            $mGaji    = (float) ($mGajiRow['cair'] ?? 0);
            $mEmp     = (int) ($mGajiRow['emp'] ?? 0);

            // THR per bulan (berdasarkan bulan bayar)
            $mThrSql = "
                SELECT COALESCE(SUM(t.total_amount), 0) AS cair
                FROM tb_thr t
                JOIN rka_settings r ON r.id = t.rka_id
                JOIN pptk_settings pt ON pt.id = r.pptk_id
                JOIN skpd s ON s.id_skpd = pt.skpd_id
                WHERE t.year = ? AND MONTH(t.payment_date) = ? AND t.workflow_status = 'sp2d'
            ";
            $mThrParams = [$year, $m];
            if (! empty($scopedIds)) {
                $ph = implode(',', array_fill(0, count($scopedIds), '?'));
                $mThrSql .= " AND pt.skpd_id IN ({$ph})";
                $mThrParams = array_merge($mThrParams, $scopedIds);
            }
            if ($sumberDana !== null) {
                $mThrSql .= " AND s.sumber_dana = ?";
                $mThrParams[] = $sumberDana;
            }
            $mThr = (float) ($db->query($mThrSql, $mThrParams)->getRowArray()['cair'] ?? 0);

            // Gaji 13 per bulan (berdasarkan bulan bayar)
            $mG13Sql = "
                SELECT COALESCE(SUM(g.total_amount), 0) AS cair
                FROM tb_gaji13 g
                JOIN rka_settings r ON r.id = g.rka_id
                JOIN pptk_settings pt ON pt.id = r.pptk_id
                JOIN skpd s ON s.id_skpd = pt.skpd_id
                WHERE g.year = ? AND MONTH(g.payment_date) = ? AND g.workflow_status = 'sp2d'
            ";
            $mG13Params = [$year, $m];
            if (! empty($scopedIds)) {
                $ph = implode(',', array_fill(0, count($scopedIds), '?'));
                $mG13Sql .= " AND pt.skpd_id IN ({$ph})";
                $mG13Params = array_merge($mG13Params, $scopedIds);
            }
            if ($sumberDana !== null) {
                $mG13Sql .= " AND s.sumber_dana = ?";
                $mG13Params[] = $sumberDana;
            }
            $mG13 = (float) ($db->query($mG13Sql, $mG13Params)->getRowArray()['cair'] ?? 0);

            $monthlyTrend[$m] = [
                'month'        => $m,
                'month_name'   => bulan_indo($m),
                'gaji'         => $mGaji,
                'thr'          => $mThr,
                'gaji13'       => $mG13,
                'total'        => $mGaji + $mThr + $mG13,
                'total_pegawai'=> $mEmp,
            ];
        }

        // 7. Klaster Sektor Layanan Publik (Pendidikan, Kesehatan, Teknis & Umum)
        $clusters = [
            'pendidikan' => [
                'nama'          => 'Sektor Pendidikan & Kebudayaan',
                'deskripsi'     => 'Dinas Pendidikan, Cabang Dinas & Satuan Pendidikan Daerah',
                'icon'          => 'bi-mortarboard-fill',
                'color'         => '#2563eb',
                'keywords'      => ['Pendidikan', 'Kebudayaan', 'Sekolah', 'Cabang Dinas'],
                'total_skpd'    => 0,
                'total_pegawai' => 0,
                'pagu'          => 0.0,
                'realisasi'     => 0.0,
            ],
            'kesehatan' => [
                'nama'          => 'Sektor Kesehatan & Rumah Sakit',
                'deskripsi'     => 'Dinas Kesehatan, RSUD Ulin, RSUD Moch Ansari Saleh, RSJ Sambang Lihum',
                'icon'          => 'bi-heart-pulse-fill',
                'color'         => '#059669',
                'keywords'      => ['Kesehatan', 'RSUD', 'Rumah Sakit', 'Ansari', 'Ulin', 'Sambang Lihum'],
                'total_skpd'    => 0,
                'total_pegawai' => 0,
                'pagu'          => 0.0,
                'realisasi'     => 0.0,
            ],
            'teknis' => [
                'nama'          => 'Sektor Teknis, Operasional & Administrasi Daerah',
                'deskripsi'     => 'Biro, Dinas Teknis (PUPR, Dishub, Dinsos, Satpol PP, dsb) & Badan Daerah',
                'icon'          => 'bi-buildings-fill',
                'color'         => '#d97706',
                'keywords'      => [],
                'total_skpd'    => 0,
                'total_pegawai' => 0,
                'pagu'          => 0.0,
                'realisasi'     => 0.0,
            ],
        ];

        // 8. Leaderboard & Kepatuhan Pengajuan SKPD
        $skpdSql = "
            SELECT s.id_skpd, s.kode_skpd, s.nama_skpd, s.sumber_dana,
                   (SELECT COUNT(*) FROM pegawai_pw pw WHERE pw.idskpd = s.id_skpd AND pw.status_aktif = 'Aktif') AS pegawai_aktif,
                   (
                       SELECT COALESCE(SUM(r.pagu_anggaran), 0)
                       FROM rka_settings r
                       JOIN pptk_settings pt ON pt.id = r.pptk_id
                       WHERE pt.skpd_id = s.id_skpd AND r.tahun = ?
                   ) AS pagu_skpd,
                   (
                       SELECT COALESCE(SUM(p.total_amount), 0)
                       FROM tb_payment p
                       JOIN rka_settings r2 ON r2.id = p.rka_id
                       JOIN pptk_settings pt2 ON pt2.id = r2.pptk_id
                       WHERE pt2.skpd_id = s.id_skpd AND p.year = ? AND p.workflow_status = 'sp2d'
                   ) AS realisasi_gaji_cair,
                   (
                       SELECT COALESCE(SUM(t.total_amount), 0)
                       FROM tb_thr t
                       JOIN rka_settings rt ON rt.id = t.rka_id
                       JOIN pptk_settings ptt ON ptt.id = rt.pptk_id
                       WHERE ptt.skpd_id = s.id_skpd AND t.year = ? AND t.workflow_status = 'sp2d'
                   ) AS realisasi_thr_cair,
                   (
                       SELECT COALESCE(SUM(g.total_amount), 0)
                       FROM tb_gaji13 g
                       JOIN rka_settings rg ON rg.id = g.rka_id
                       JOIN pptk_settings ptg ON ptg.id = rg.pptk_id
                       WHERE ptg.skpd_id = s.id_skpd AND g.year = ? AND g.workflow_status = 'sp2d'
                   ) AS realisasi_g13_cair,
                   (
                       SELECT MAX(CASE p3.workflow_status
                           WHEN 'sp2d' THEN 3
                           WHEN 'verified' THEN 2
                           ELSE 1
                       END)
                       FROM tb_payment p3
                       JOIN rka_settings r3 ON r3.id = p3.rka_id
                       JOIN pptk_settings pt3 ON pt3.id = r3.pptk_id
                       WHERE pt3.skpd_id = s.id_skpd AND p3.year = ?
                   ) AS last_status_rank
            FROM skpd s
            WHERE 1=1
        ";
        $skpdParams = [(string) $year, $year, $year, $year, $year];
        if (! empty($scopedIds)) {
            $ph = implode(',', array_fill(0, count($scopedIds), '?'));
            $skpdSql .= " AND s.id_skpd IN ({$ph})";
            $skpdParams = array_merge($skpdParams, $scopedIds);
        }
        if ($sumberDana !== null) {
            $skpdSql .= " AND s.sumber_dana = ?";
            $skpdParams[] = $sumberDana;
        }
        $skpdSql .= " ORDER BY pegawai_aktif DESC, s.nama_skpd ASC";
        $skpdRows = $db->query($skpdSql, $skpdParams)->getResultArray();

        $skpdLeaderboard = [];
        foreach ($skpdRows as $s) {
            $pagu     = (float) ($s['pagu_skpd'] ?? 0);
            $real     = (float) ($s['realisasi_gaji_cair'] ?? 0) + (float) ($s['realisasi_thr_cair'] ?? 0) + (float) ($s['realisasi_g13_cair'] ?? 0);
            $pegCount = (int) ($s['pegawai_aktif'] ?? 0);
            $persen   = $pagu > 0 ? round(($real / $pagu) * 100, 1) : 0;

            // Klasifikasikan ke Klaster Sektor
            $namaSkpd = $s['nama_skpd'];
            $targetCluster = 'teknis';
            foreach ($clusters['pendidikan']['keywords'] as $kw) {
                if (stripos($namaSkpd, $kw) !== false) {
                    $targetCluster = 'pendidikan';
                    break;
                }
            }
            if ($targetCluster === 'teknis') {
                foreach ($clusters['kesehatan']['keywords'] as $kw) {
                    if (stripos($namaSkpd, $kw) !== false) {
                        $targetCluster = 'kesehatan';
                        break;
                    }
                }
            }

            $clusters[$targetCluster]['total_skpd']++;
            $clusters[$targetCluster]['total_pegawai'] += $pegCount;
            $clusters[$targetCluster]['pagu']          += $pagu;
            $clusters[$targetCluster]['realisasi']     += $real;

            // Status Kepatuhan Terakhir
            $rank = (int) ($s['last_status_rank'] ?? 0);
            $statusLabel = 'Belum Mengajukan';
            $statusBadge = 'badge-danger';
            if ($rank === 3) {
                $statusLabel = 'SP2D Cair';
                $statusBadge = 'badge-success';
            } elseif ($rank === 2) {
                $statusLabel = 'Verifikasi SKPD';
                $statusBadge = 'badge-info';
            } elseif ($rank === 1) {
                $statusLabel = 'Draft SKPD';
                $statusBadge = 'badge-warning';
            }

            $skpdLeaderboard[] = [
                'id_skpd'      => (int) $s['id_skpd'],
                'kode_skpd'    => $s['kode_skpd'],
                'nama_skpd'    => $s['nama_skpd'],
                'sumber_dana'  => $s['sumber_dana'] ?? 'APBD',
                'cluster'      => $clusters[$targetCluster]['nama'],
                'pegawai'      => $pegCount,
                'pagu'         => $pagu,
                'realisasi'    => $real,
                'persen'       => $persen,
                'status_label' => $statusLabel,
                'status_badge' => $statusBadge,
            ];
        }

        // Hitung persentase serapan klaster
        foreach ($clusters as $k => $c) {
            $clusters[$k]['persen'] = $c['pagu'] > 0 ? round(($c['realisasi'] / $c['pagu']) * 100, 1) : 0;
        }

        return [
            'totalPagu'         => $totalPagu,
            'gajiCair'          => $gajiCair,
            'thrCair'           => $thrCair,
            'gaji13Cair'        => $gaji13Cair,
            'totalRealisasi'    => $totalRealisasi,
            'sisaPagu'          => $sisaPagu,
            'persenSerapan'     => $persenSerapan,
            'totalPegawaiAktif' => $totalPegawaiAktif,
            'pegApbd'           => $pegApbd,
            'pegBlud'           => $pegBlud,
            'avgNetto'          => $avgNetto,
            'monthlyTrend'      => $monthlyTrend,
            'clusters'          => $clusters,
            'skpdLeaderboard'   => $skpdLeaderboard,
        ];
    }
}

