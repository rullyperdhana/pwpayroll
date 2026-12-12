<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\ReportSettingModel;
use App\Models\VerifikasiSp2dModel;

class VerifikasiSp2dController extends BaseController
{
    public function index()
    {
        if (! $this->canAccess('verifikasi-sp2d') && ! $this->isSuper && ! $this->isVerifikator) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Verifikasi & Ceklist SP2D.');
        }

        $filters = $this->readFilters();
        $model   = new VerifikasiSp2dModel();
        $data    = $model->getMonitoringData(
            $this->activeYear,
            $filters['type'],
            $filters['month'],
            $filters['skpdId'],
            $filters['skpdIds'],
            $filters['status'],
            $filters['search']
        );

        return $this->render('verifikasi_sp2d/index', [
            'title'          => 'Verifikasi & Monitoring Berkas SP2D',
            'activeMenu'     => 'verifikasi-sp2d',
            'kpi'            => $data['kpi'],
            'rows'           => $data['rows'],
            'statusMeta'     => VerifikasiSp2dModel::statusMetaMap(),
            'typeLabels'     => VerifikasiSp2dModel::typeLabelMap(),
            'skpdList'       => $this->getScopedSkpdDropdown(),
            'filterType'     => $filters['type'],
            'filterMonth'    => $filters['month'],
            'filterSkpd'     => $filters['skpdId'],
            'filterStatus'   => $filters['status'],
            'search'         => $filters['search'] ?? '',
            'canEditVerif'   => $this->canEditVerif(),
        ]);
    }

    public function save()
    {
        if (! $this->canEditVerif()) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Akses ditolak: Hanya Verifikator / Admin / Superadmin yang dapat menyimpan hasil ceklist verifikasi.');
        }

        $type = trim((string) $this->request->getPost('payment_type'));
        $pid  = (int) $this->request->getPost('payment_id');
        if (! in_array($type, ['gaji', 'susulan', 'thr', 'gaji13'], true) || $pid <= 0) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Target usulan gaji tidak valid.');
        }

        $model = new VerifikasiSp2dModel();
        $model->ensureTable();

        $target = $model->findTargetPayment($type, $pid);
        if (! $target || ! $this->canAccessSkpd((int) $target['skpd_id'])) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Data usulan gaji tidak ditemukan atau di luar kewenangan.');
        }

        $rawUsulanEmp = trim((string) $this->request->getPost('usulan_employees'));
        $usulanEmp    = ($rawUsulanEmp !== '' && is_numeric(preg_replace('/\D/', '', $rawUsulanEmp)))
            ? max(0, (int) preg_replace('/\D/', '', $rawUsulanEmp))
            : null;

        $rawUsulanAmt = trim((string) $this->request->getPost('usulan_amount'));
        $usulanAmt    = $this->parseRupiahNullable($rawUsulanAmt);

        $sysEmp = (int) $target['sys_employees'];
        $sysAmt = (float) $target['sys_amount'];

        $isMatch = null;
        if ($usulanEmp !== null && $usulanAmt !== null) {
            $isMatch = ($usulanEmp === $sysEmp && abs($usulanAmt - $sysAmt) < 1.0) ? 1 : 0;
        }

        $statusVerif = trim((string) $this->request->getPost('status_verifikasi'));
        $validStatuses = array_keys(VerifikasiSp2dModel::statusMetaMap());
        if (! in_array($statusVerif, $validStatuses, true)) {
            $statusVerif = 'berkas_diterima';
        }

        $tglTerima = trim((string) $this->request->getPost('tgl_terima_berkas')) ?: null;
        $noSpp     = trim((string) $this->request->getPost('no_spp')) ?: null;
        $noSpm     = trim((string) $this->request->getPost('no_spm')) ?: null;
        $noSp2d    = trim((string) $this->request->getPost('no_sp2d')) ?: null;
        $tglSp2d   = trim((string) $this->request->getPost('tgl_sp2d')) ?: null;
        $catatan   = trim((string) $this->request->getPost('catatan')) ?: null;

        $now     = date('Y-m-d H:i:s');
        $userId  = (int) $this->session->get('user_id');
        $verName = trim((string) ($this->session->get('username') ?: 'Verifikator'));

        $payload = [
            'payment_type'        => $type,
            'payment_id'          => $pid,
            'skpd_id'             => (int) $target['skpd_id'],
            'year'                => (int) $target['year'],
            'month'               => (int) $target['month'],
            'sys_employees'       => $sysEmp,
            'sys_amount'          => $sysAmt,
            'usulan_employees'    => $usulanEmp,
            'usulan_amount'       => $usulanAmt,
            'is_match_system'     => $isMatch,
            'chk_daftar_dicetak'  => $this->request->getPost('chk_daftar_dicetak') ? 1 : 0,
            'chk_rekap_kwitansi'  => $this->request->getPost('chk_rekap_kwitansi') ? 1 : 0,
            'chk_sptjm'           => $this->request->getPost('chk_sptjm') ? 1 : 0,
            'chk_rekening_valid'  => $this->request->getPost('chk_rekening_valid') ? 1 : 0,
            'chk_sesuai_sistem'   => $this->request->getPost('chk_sesuai_sistem') ? 1 : 0,
            'chk_berkas_diterima' => $this->request->getPost('chk_berkas_diterima') ? 1 : 0,
            'status_verifikasi'   => $statusVerif,
            'tgl_terima_berkas'   => $tglTerima,
            'tgl_verifikasi'      => $now,
            'no_spp'              => $noSpp,
            'no_spm'              => $noSpm,
            'no_sp2d'             => $noSp2d,
            'tgl_sp2d'            => $tglSp2d,
            'catatan'             => $catatan,
            'verified_by'         => $userId ?: null,
            'verified_by_name'    => $verName,
            'updated_at'          => $now,
        ];

        $existing = $model->where('payment_type', $type)->where('payment_id', $pid)->first();
        if ($existing) {
            $model->update((int) $existing['id'], $payload);
            $recordId = (int) $existing['id'];
        } else {
            $payload['created_at'] = $now;
            $recordId = (int) $model->insert($payload, true);
        }

        $typeLabels = VerifikasiSp2dModel::typeLabelMap();
        $typeLabel  = $typeLabels[$type] ?? strtoupper($type);
        AuditLogger::log(
            'VERIFIKASI_SP2D',
            "Verifikasi berkas {$typeLabel} #{$pid} ({$target['nama_skpd']}) -> Status: {$statusVerif}",
            'tb_verifikasi_sp2d',
            $recordId
        );

        return redirect()->back()->with('success', "Ceklist verifikasi {$typeLabel} ({$target['nama_skpd']}) berhasil disimpan.");
    }

    public function exportCsv()
    {
        if (! $this->canAccess('verifikasi-sp2d') && ! $this->isSuper && ! $this->isVerifikator) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $filters = $this->readFilters();
        $model   = new VerifikasiSp2dModel();
        $data    = $model->getMonitoringData(
            $this->activeYear,
            $filters['type'],
            $filters['month'],
            $filters['skpdId'],
            $filters['skpdIds'],
            $filters['status'],
            $filters['search']
        );

        $statusMeta = VerifikasiSp2dModel::statusMetaMap();
        $filename   = 'monitoring_verifikasi_sp2d_TA_' . $this->activeYear . '_' . date('Ymd_His') . '.csv';

        $fh = fopen('php://temp', 'r+');
        fwrite($fh, "\xEF\xBB\xBF");
        fputcsv($fh, [
            'No',
            'Jenis Gaji',
            'Periode Bulan',
            'Tahun',
            'SKPD / Unit Kerja',
            'Kode Sub-Kegiatan',
            'Nama Sub-Kegiatan',
            'Pegawai Sistem',
            'Nominal Sistem (Rp)',
            'Pegawai Usulan',
            'Nominal Usulan (Rp)',
            'Kecocokan Sistem',
            'Daftar Dicetak',
            'Berkas Diterima',
            'Ceklist Lengkap (dari 6)',
            'Status Verifikasi',
            'Tgl Terima Berkas',
            'No SPP',
            'No SPM',
            'No SP2D',
            'Tgl SP2D',
            'Verifikator',
            'Catatan',
        ], ';');

        foreach ($data['rows'] as $idx => $r) {
            $matchLabel = $r['is_match_system'] === null ? 'Belum Diinput' : ($r['is_match_system'] ? 'COCOK' : 'SELISIH');
            $stLabel    = $statusMeta[$r['status_verifikasi']]['label'] ?? $r['status_verifikasi'];
            $bulanLabel = $r['month'] > 0 ? bulan_indo((int) $r['month']) : '-';

            fputcsv($fh, [
                $idx + 1,
                $r['type_label'],
                $bulanLabel,
                $r['year'],
                $r['nama_skpd'],
                $r['kode_sub_giat'],
                $r['nama_sub_giat'],
                $r['sys_employees'],
                number_format((float) $r['sys_amount'], 0, ',', ''),
                $r['usulan_employees'] !== null ? $r['usulan_employees'] : '',
                $r['usulan_amount'] !== null ? number_format((float) $r['usulan_amount'], 0, ',', '') : '',
                $matchLabel,
                $r['chk_daftar_dicetak'] ? 'Ya' : 'Belum',
                $r['chk_berkas_diterima'] ? 'Ya' : 'Belum',
                $r['chk_done'] . '/6',
                $stLabel,
                $r['tgl_terima_berkas'] ?: '',
                $r['no_spp'] ?: '',
                $r['no_spm'] ?: '',
                $r['no_sp2d'] ?: '',
                $r['tgl_sp2d'] ?: '',
                $r['verified_by_name'] ?: '',
                $r['catatan'] ?: '',
            ], ';');
        }

        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody((string) $csv);
    }

    public function printMonitoring()
    {
        if (! $this->canAccess('verifikasi-sp2d') && ! $this->isSuper && ! $this->isVerifikator) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $filters = $this->readFilters();
        $model   = new VerifikasiSp2dModel();
        $data    = $model->getMonitoringData(
            $this->activeYear,
            $filters['type'],
            $filters['month'],
            $filters['skpdId'],
            $filters['skpdIds'],
            $filters['status'],
            $filters['search']
        );

        $repModel    = new ReportSettingModel();
        $targetSkpd  = $filters['skpdId'] ?: ($this->userSkpdId ?: 1);
        $repSetting  = $repModel->getBySkpd($targetSkpd);

        return $this->render('verifikasi_sp2d/print', [
            'title'        => 'Cetak Monitoring Verifikasi Berkas SP2D TA ' . $this->activeYear,
            'kpi'          => $data['kpi'],
            'rows'         => $data['rows'],
            'statusMeta'   => VerifikasiSp2dModel::statusMetaMap(),
            'reportSetting'=> $repSetting,
            'filterMonth'  => $filters['month'],
            'filterType'   => $filters['type'],
            'filterStatus' => $filters['status'],
        ]);
    }

    private function canEditVerif(): bool
    {
        return $this->isSuper
            || $this->isVerifikator
            || $this->can('verify', 'verifikasi-sp2d')
            || $this->can('edit', 'verifikasi-sp2d')
            || $this->can('create', 'verifikasi-sp2d');
    }

    /**
     * @return array{type: ?string, month: ?int, skpdId: ?int, skpdIds: ?array, status: ?string, search: ?string}
     */
    private function readFilters(): array
    {
        $type = trim((string) $this->request->getGet('type')) ?: null;
        if ($type !== null && ! in_array($type, ['gaji', 'susulan', 'thr', 'gaji13'], true)) {
            $type = null;
        }

        $month = $this->request->getGet('month') ? (int) $this->request->getGet('month') : null;
        if ($month !== null && ($month < 1 || $month > 12)) {
            $month = null;
        }

        if ($this->isSuper || $this->isVerifikator) {
            $skpdId  = ($this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== '') ? (int) $this->request->getGet('skpd_id') : null;
            $skpdIds = null;
        } elseif ($this->isKoordinator) {
            $reqSkpd = ($this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== '') ? (int) $this->request->getGet('skpd_id') : null;
            $skpdId  = ($reqSkpd && $this->canAccessSkpd($reqSkpd)) ? $reqSkpd : null;
            $skpdIds = $skpdId ? null : $this->allowedSkpdIds;
        } else {
            $skpdId  = $this->userSkpdId;
            $skpdIds = null;
        }

        $status = trim((string) $this->request->getGet('status')) ?: null;
        $allowedStatusFilters = array_merge(array_keys(VerifikasiSp2dModel::statusMetaMap()), ['selisih', 'dicetak']);
        if ($status !== null && ! in_array($status, $allowedStatusFilters, true)) {
            $status = null;
        }

        $search = trim((string) $this->request->getGet('q')) ?: null;

        return [
            'type'    => $type,
            'month'   => $month,
            'skpdId'  => $skpdId,
            'skpdIds' => $skpdIds,
            'status'  => $status,
            'search'  => $search,
        ];
    }

    private function parseRupiahNullable(string $raw): ?float
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        $clean = str_replace(['Rp', 'rp', ' ', "\u{00A0}"], '', $raw);
        if (strpos($clean, ',') !== false && strpos($clean, '.') !== false) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        } elseif (strpos($clean, '.') !== false && preg_match('/^\d{1,3}(\.\d{3})+$/', $clean)) {
            $clean = str_replace('.', '', $clean);
        } elseif (strpos($clean, ',') !== false) {
            $clean = str_replace(',', '.', $clean);
        }
        $clean = preg_replace('/[^0-9.]/', '', $clean);
        if ($clean === '') {
            return null;
        }
        return round((float) $clean, 2);
    }
}
