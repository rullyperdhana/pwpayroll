<?php

namespace App\Controllers;

use App\Models\PegawaiModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $db   = \Config\Database::connect();
        $year = $this->activeYear;

        if ($this->isSuper) {
            $totalPegawai    = (int) $db->table('pegawai_pw')->where('status_aktif', 'Aktif')->countAllResults();
            $pegawaiApbd     = (int) $db->table('pegawai_pw')->where('status_aktif', 'Aktif')->where('sumber_dana', 'APBD')->countAllResults();
            $pegawaiBlud     = (int) $db->table('pegawai_pw')->where('status_aktif', 'Aktif')->where('sumber_dana', 'BLUD')->countAllResults();
            $missingRekCount = (int) $db->table('pegawai_pw')
                ->where('status_aktif', 'Aktif')
                ->groupStart()
                    ->where('no_rekening IS NULL')
                    ->orWhere('no_rekening', '')
                ->groupEnd()
                ->countAllResults();
            $totalSkpd = (int) $db->table('skpd')->countAllResults();

            $payRow = $db->query(
                "SELECT COALESCE(SUM(p.total_amount), 0) AS total_amount,
                        COALESCE(SUM(CASE WHEN s.sumber_dana = 'BLUD' THEN p.total_amount ELSE 0 END), 0) AS blud_amount,
                        COALESCE(SUM(CASE WHEN s.sumber_dana != 'BLUD' OR s.sumber_dana IS NULL THEN p.total_amount ELSE 0 END), 0) AS apbd_amount,
                        COUNT(p.id) AS total_tx,
                        SUM(CASE WHEN p.workflow_status = 'sp2d' THEN 1 ELSE 0 END) AS sp2d_tx,
                        COALESCE(SUM(p.total_employees), 0) AS total_emp
                 FROM tb_payment p
                 JOIN rka_settings r ON r.id = p.rka_id
                 JOIN pptk_settings pt ON pt.id = r.pptk_id
                 JOIN skpd s ON s.id_skpd = pt.skpd_id
                 WHERE p.year = ?",
                [$year]
            )->getRowArray();

            $g13Row = $db->query(
                "SELECT COALESCE(SUM(total_amount), 0) AS total_amount, COUNT(*) AS total_tx
                 FROM tb_gaji13 WHERE year = ?",
                [$year]
            )->getRowArray();

            $thrRow = $db->query(
                "SELECT COALESCE(SUM(total_amount), 0) AS total_amount, COUNT(*) AS total_tx
                 FROM tb_thr WHERE year = ?",
                [$year]
            )->getRowArray();

            $paguRow = $db->query(
                "SELECT COALESCE(SUM(pagu_anggaran), 0) AS total_pagu FROM rka_settings WHERE tahun = ?",
                [(string) $year]
            )->getRowArray();

            $monthlyRows = $db->query(
                "SELECT month, SUM(total_amount) AS amount, SUM(total_employees) AS employees, COUNT(*) AS tx_count
                 FROM tb_payment WHERE year = ? GROUP BY month ORDER BY month ASC",
                [$year]
            )->getResultArray();

            $recentPayments = $db->query(
                "SELECT p.*, r.kode_sub_giat, r.nama_sub_giat, s.nama_skpd, s.sumber_dana
                 FROM tb_payment p
                 JOIN rka_settings r ON r.id = p.rka_id
                 JOIN pptk_settings pt ON pt.id = r.pptk_id
                 JOIN skpd s ON s.id_skpd = pt.skpd_id
                 WHERE p.year = ?
                 ORDER BY p.id DESC LIMIT 10",
                [$year]
            )->getResultArray();

            $topSkpd = $db->query(
                "SELECT s.nama_skpd, s.sumber_dana, COUNT(pw.id) AS jumlah_pegawai, COALESCE(SUM(pw.gapok), 0) AS estimasi_gapok
                 FROM skpd s
                 JOIN pegawai_pw pw ON pw.idskpd = s.id_skpd AND pw.status_aktif = 'Aktif'
                 GROUP BY s.id_skpd
                 ORDER BY jumlah_pegawai DESC LIMIT 6"
            )->getResultArray();
        } else {
            $skpdIds      = $this->allowedSkpdIds ?: [(int) $this->userSkpdId];
            $placeholders = implode(',', array_fill(0, count($skpdIds), '?'));

            $totalPegawai = (int) $db->table('pegawai_pw')
                ->whereIn('idskpd', $skpdIds)
                ->where('status_aktif', 'Aktif')
                ->countAllResults();
            $pegawaiApbd = (int) $db->table('pegawai_pw')
                ->whereIn('idskpd', $skpdIds)
                ->where('status_aktif', 'Aktif')
                ->where('sumber_dana', 'APBD')
                ->countAllResults();
            $pegawaiBlud = (int) $db->table('pegawai_pw')
                ->whereIn('idskpd', $skpdIds)
                ->where('status_aktif', 'Aktif')
                ->where('sumber_dana', 'BLUD')
                ->countAllResults();

            $missingRekCount = (int) $db->table('pegawai_pw')
                ->whereIn('idskpd', $skpdIds)
                ->where('status_aktif', 'Aktif')
                ->groupStart()
                    ->where('no_rekening IS NULL')
                    ->orWhere('no_rekening', '')
                ->groupEnd()
                ->countAllResults();

            $totalSkpd = count($skpdIds);

            $payRow = $db->query(
                "SELECT COALESCE(SUM(p.total_amount), 0) AS total_amount,
                        COALESCE(SUM(CASE WHEN s.sumber_dana = 'BLUD' THEN p.total_amount ELSE 0 END), 0) AS blud_amount,
                        COALESCE(SUM(CASE WHEN s.sumber_dana != 'BLUD' OR s.sumber_dana IS NULL THEN p.total_amount ELSE 0 END), 0) AS apbd_amount,
                        COUNT(p.id) AS total_tx,
                        SUM(CASE WHEN p.workflow_status = 'sp2d' THEN 1 ELSE 0 END) AS sp2d_tx,
                        COALESCE(SUM(p.total_employees), 0) AS total_emp
                 FROM tb_payment p
                 JOIN rka_settings r ON r.id = p.rka_id
                 JOIN pptk_settings pt ON pt.id = r.pptk_id
                 JOIN skpd s ON s.id_skpd = pt.skpd_id
                 WHERE pt.skpd_id IN ({$placeholders}) AND p.year = ?",
                array_merge($skpdIds, [$year])
            )->getRowArray();

            $g13Row = $db->query(
                "SELECT COALESCE(SUM(g.total_amount), 0) AS total_amount, COUNT(g.id) AS total_tx
                 FROM tb_gaji13 g
                 JOIN rka_settings r ON r.id = g.rka_id
                 JOIN pptk_settings pt ON pt.id = r.pptk_id
                 WHERE pt.skpd_id IN ({$placeholders}) AND g.year = ?",
                array_merge($skpdIds, [$year])
            )->getRowArray();

            $thrRow = $db->query(
                "SELECT COALESCE(SUM(t.total_amount), 0) AS total_amount, COUNT(t.id) AS total_tx
                 FROM tb_thr t
                 JOIN rka_settings r ON r.id = t.rka_id
                 JOIN pptk_settings pt ON pt.id = r.pptk_id
                 WHERE pt.skpd_id IN ({$placeholders}) AND t.year = ?",
                array_merge($skpdIds, [$year])
            )->getRowArray();

            $paguRow = $db->query(
                "SELECT COALESCE(SUM(r.pagu_anggaran), 0) AS total_pagu
                 FROM rka_settings r
                 JOIN pptk_settings pt ON pt.id = r.pptk_id
                 WHERE pt.skpd_id IN ({$placeholders}) AND r.tahun = ?",
                array_merge($skpdIds, [(string) $year])
            )->getRowArray();

            $monthlyRows = $db->query(
                "SELECT p.month, SUM(p.total_amount) AS amount, SUM(p.total_employees) AS employees, COUNT(p.id) AS tx_count
                 FROM tb_payment p
                 JOIN rka_settings r ON r.id = p.rka_id
                 JOIN pptk_settings pt ON pt.id = r.pptk_id
                 WHERE pt.skpd_id IN ({$placeholders}) AND p.year = ?
                 GROUP BY p.month ORDER BY p.month ASC",
                array_merge($skpdIds, [$year])
            )->getResultArray();

            $recentPayments = $db->query(
                "SELECT p.*, r.kode_sub_giat, r.nama_sub_giat, s.nama_skpd, s.sumber_dana
                 FROM tb_payment p
                 JOIN rka_settings r ON r.id = p.rka_id
                 JOIN pptk_settings pt ON pt.id = r.pptk_id
                 JOIN skpd s ON s.id_skpd = pt.skpd_id
                 WHERE pt.skpd_id IN ({$placeholders}) AND p.year = ?
                 ORDER BY p.id DESC LIMIT 10",
                array_merge($skpdIds, [$year])
            )->getResultArray();

            $topSkpd = [];
        }

        $monthlyMap = [];
        foreach ($monthlyRows as $m) {
            $monthlyMap[(int) $m['month']] = $m;
        }

        $pegModel    = new PegawaiModel();
        $bupWarnings = $pegModel->getBupWarnings($year, $this->allowedSkpdIds, 100, default_usia_bup($this->sysSettings));

        return $this->render('dashboard/index', [
            'title'           => 'Dashboard - PW-PAYROLL',
            'activeMenu'      => 'dashboard',
            'totalPegawai'    => $totalPegawai,
            'pegawaiApbd'     => $pegawaiApbd,
            'pegawaiBlud'     => $pegawaiBlud,
            'missingRekCount' => $missingRekCount,
            'totalSkpd'       => $totalSkpd,
            'totalRealisasi'  => (float) ($payRow['total_amount'] ?? 0),
            'realisasiApbd'   => (float) ($payRow['apbd_amount'] ?? 0),
            'realisasiBlud'   => (float) ($payRow['blud_amount'] ?? 0),
            'totalTransaksi'  => (int) ($payRow['total_tx'] ?? 0),
            'sp2dTransaksi'   => (int) ($payRow['sp2d_tx'] ?? 0),
            'totalGaji13'     => (float) ($g13Row['total_amount'] ?? 0),
            'totalThr'        => (float) ($thrRow['total_amount'] ?? 0),
            'totalPagu'       => (float) ($paguRow['total_pagu'] ?? 0),
            'monthlyMap'      => $monthlyMap,
            'recentPayments'  => $recentPayments,
            'topSkpd'         => $topSkpd,
            'bupWarnings'     => $bupWarnings,
        ]);
    }
}
