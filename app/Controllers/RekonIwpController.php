<?php

namespace App\Controllers;

use App\Models\ReportSettingModel;
use App\Models\SkpdModel;

class RekonIwpController extends BaseController
{
    /**
     * Halaman Dashboard Rekonsiliasi IWP / BPJS Kesehatan Admin (1% Pegawai + 4% Pemda = 5% BPJS).
     */
    public function index()
    {
        if (! $this->canAccess('rekon-iwp') && ! $this->isSuper && ($this->session->get('role') !== 'admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Menu Rekon IWP BPJS Kesehatan hanya dapat diakses oleh Admin BPKAD / Superadmin.');
        }

        $filter = $this->getFilterParams();
        $data   = $this->fetchRekonData($filter);

        return $this->render('rekon_iwp/index', array_merge($data, [
            'title'      => 'Rekonsiliasi IWP BPJS Kesehatan & JKK/JKM',
            'activeMenu' => 'rekon-iwp',
            'filter'     => $filter,
            'skpdList'   => $this->getScopedSkpdDropdown(),
        ]));
    }

    /**
     * Cetak Lembar Rekonsiliasi Iuran JKN BPJS Kesehatan atau JKK/JKM (A4 Landscape).
     */
    public function print()
    {
        if (! $this->canAccess('rekon-iwp') && ! $this->isSuper && ($this->session->get('role') !== 'admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $filter   = $this->getFilterParams();
        $data     = $this->fetchRekonData($filter);
        $repModel = new ReportSettingModel();
        $docType  = (string) ($this->request->getGet('doc') === 'jkk' ? 'jkk' : 'bpjs');

        // Ambil setting kop/tanda tangan BPKAD atau SKPD terpilih (aman meskipun tabel report_settings masih kosong)
        $repSetting = ($filter['skpd_id'] ?? 0) > 0
            ? $repModel->getBySkpd((int) $filter['skpd_id'])
            : array_merge([
                'kop_surat'         => null,
                'logo_kop'          => null,
                'nama_kepala'       => '',
                'nip_kepala'        => '',
                'jabatan_kepala'    => 'Kepala BPKAD Provinsi Kalimantan Selatan',
                'nama_bendahara'    => '',
                'nip_bendahara'     => '',
                'jabatan_bendahara' => 'Kuasa Bendahara Umum Daerah (BUD)',
            ], $repModel->first() ?? []);

        return view('rekon_iwp/print', array_merge($data, [
            'filter'        => $filter,
            'reportSetting' => $repSetting,
            'docType'       => $docType,
        ]));
    }

    /**
     * Ekspor Data Rekonsiliasi ke CSV untuk BPJS Kesehatan & Kasda.
     */
    public function export()
    {
        if (! $this->canAccess('rekon-iwp') && ! $this->isSuper && ($this->session->get('role') !== 'admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $filter = $this->getFilterParams();
        $data   = $this->fetchRekonData($filter);
        $mode   = (string) ($this->request->getGet('export_mode') ?: 'skpd');

        $filename = sprintf('REKON_BPJS_KALSEL_TA%d_BLN%s_%s.csv', $filter['year'], $filter['month'] ?: 'ALL', strtoupper($mode));

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        // UTF-8 BOM
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

        $jkkLbl = rtrim(rtrim(number_format($data['summary']['jkk_rate'], 2, ',', ''), '0'), ',') . '%';
        $jkmLbl = rtrim(rtrim(number_format($data['summary']['jkm_rate'], 2, ',', ''), '0'), ',') . '%';

        if ($mode === 'jabatan') {
            fputcsv($out, ['No', 'Bulan Pembayaran', 'Jenis Gaji', 'Nama Jabatan Pegawai PPPK-PW', 'Jumlah Jiwa', 'Gaji Pokok (Rp)', 'Penghasilan Bruto (Rp)', 'IWP 1% Pegawai (Rp)', 'Iuran 4% Pemda Kalsel (Rp)', 'Total Iuran 5% BPJS (Rp)', "JKK {$jkkLbl} Pemda (Rp)", "JKM {$jkmLbl} Pemda (Rp)", 'Total JKK + JKM (Rp)'], ';');
            $no = 1;
            foreach ($data['rekapJabatan'] as $rj) {
                fputcsv($out, [
                    $no++,
                    bulan_indo((int) $rj['month']) . ' ' . (int) $rj['year'],
                    $rj['source_type'],
                    $rj['jabatan'],
                    $rj['count'],
                    number_format($rj['gapok'], 2, ',', ''),
                    number_format($rj['bruto'], 2, ',', ''),
                    number_format($rj['iwp_pegawai'], 2, ',', ''),
                    number_format($rj['iwp_pemda'], 2, ',', ''),
                    number_format($rj['total_iuran'], 2, ',', ''),
                    number_format($rj['jkk'], 2, ',', ''),
                    number_format($rj['jkm'], 2, ',', ''),
                    number_format($rj['total_jkk_jkm'], 2, ',', ''),
                ], ';');
            }
        } elseif ($mode === 'periode') {
            fputcsv($out, ['No', 'Bulan Pembayaran', 'Jenis Gaji', 'Jumlah SKPD', 'Jumlah Jiwa', 'Gaji Pokok (Rp)', 'Penghasilan Bruto (Rp)', 'IWP 1% Pegawai (Rp)', 'Iuran 4% Pemda Kalsel (Rp)', 'Total Iuran 5% BPJS (Rp)', "JKK {$jkkLbl} Pemda (Rp)", "JKM {$jkmLbl} Pemda (Rp)", 'Total JKK + JKM (Rp)'], ';');
            $no = 1;
            foreach ($data['rekapPeriode'] as $rp) {
                fputcsv($out, [
                    $no++,
                    bulan_indo((int) $rp['month']) . ' ' . (int) $rp['year'],
                    $rp['source_type'],
                    $rp['skpd_count'],
                    $rp['count'],
                    number_format($rp['gapok'], 2, ',', ''),
                    number_format($rp['bruto'], 2, ',', ''),
                    number_format($rp['iwp_pegawai'], 2, ',', ''),
                    number_format($rp['iwp_pemda'], 2, ',', ''),
                    number_format($rp['total_iuran'], 2, ',', ''),
                    number_format($rp['jkk'], 2, ',', ''),
                    number_format($rp['jkm'], 2, ',', ''),
                    number_format($rp['total_jkk_jkm'], 2, ',', ''),
                ], ';');
            }
        } else {
            fputcsv($out, ['No', 'Bulan Pembayaran', 'Jenis Gaji', 'Kode SKPD', 'Nama SKPD / Unit Kerja', 'Sumber Dana', 'Jumlah Jiwa', 'Gaji Pokok (Rp)', 'Penghasilan Bruto (Rp)', 'IWP 1% Pegawai (Rp)', 'Iuran 4% Pemda Kalsel (Rp)', 'Total Iuran 5% BPJS (Rp)', "JKK {$jkkLbl} Pemda (Rp)", "JKM {$jkmLbl} Pemda (Rp)", 'Total JKK + JKM (Rp)', 'Status SP2D'], ';');
            $no = 1;
            foreach ($data['rekapSkpd'] as $rs) {
                fputcsv($out, [
                    $no++,
                    bulan_indo((int) $rs['month']) . ' ' . (int) $rs['year'],
                    $rs['source_type'],
                    $rs['kode_skpd'],
                    $rs['nama_skpd'],
                    $rs['sumber_dana'] ?? 'APBD',
                    $rs['count'],
                    number_format($rs['gapok'], 2, ',', ''),
                    number_format($rs['bruto'], 2, ',', ''),
                    number_format($rs['iwp_pegawai'], 2, ',', ''),
                    number_format($rs['iwp_pemda'], 2, ',', ''),
                    number_format($rs['total_iuran'], 2, ',', ''),
                    number_format($rs['jkk'], 2, ',', ''),
                    number_format($rs['jkm'], 2, ',', ''),
                    number_format($rs['total_jkk_jkm'], 2, ',', ''),
                    $rs['status_label'],
                ], ';');
            }
        }

        fclose($out);
        exit;
    }

    /**
     * Ambil parameter filter dari request GET.
     */
    private function getFilterParams(): array
    {
        $year       = (int) ($this->request->getGet('year') ?: $this->activeYear);
        $month      = (int) ($this->request->getGet('month') ?? 0); // 0 = Semua Bulan (dipisah per bulan)
        $skpdId     = (int) ($this->request->getGet('skpd_id') ?: 0);
        $source     = (string) ($this->request->getGet('source') ?: 'all'); // 'all', 'payment', 'susulan'
        if (! in_array($source, ['all', 'payment', 'susulan'], true)) {
            $source = 'all';
        }
        $status     = (string) ($this->request->getGet('status') ?: 'all'); // 'all', 'sp2d', 'verified', 'draft'
        $sumberDana = trim((string) ($this->request->getGet('sumber_dana') ?: 'all'));
        if (! in_array($sumberDana, ['all', 'APBD', 'BLUD'], true)) {
            $sumberDana = 'all';
        }

        if ($this->isKoordinator && ! empty($this->allowedSkpdIds)) {
            if (! in_array($skpdId, $this->allowedSkpdIds, true)) {
                $skpdId = 0;
            }
        }

        return [
            'year'        => $year,
            'month'       => $month,
            'skpd_id'     => $skpdId,
            'source'      => $source,
            'status'      => $status,
            'sumber_dana' => $sumberDana,
        ];
    }

    /**
     * Tarik dan hitung data rekonsiliasi IWP (1% pekerja & 4% Pemda = 4 x 1%) dipisah per Bulan & Jenis Gaji.
     */
    private function fetchRekonData(array $f): array
    {
        $db   = \Config\Database::connect();
        $rows = [];

        // 1. Transaksi Gaji Bulanan (Rutin)
        if (in_array($f['source'], ['payment', 'all'], true)) {
            $builder = $db->table('tb_payment_detail d')
                ->select('d.employee_id, d.gaji_pokok, d.tunjangan, d.iwp,
                          e.nama, e.nip, e.jabatan, e.golru, e.sumber_dana AS emp_sumber_dana,
                          s.id_skpd, s.kode_skpd, s.nama_skpd, s.sumber_dana,
                          p.month, p.year, p.workflow_status, p.no_sp2d, p.tgl_sp2d')
                ->join('tb_payment p', 'p.id = d.payment_id', 'inner')
                ->join('pegawai_pw e', 'e.id = d.employee_id', 'inner')
                ->join('rka_settings r', 'r.id = p.rka_id', 'inner')
                ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
                ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
                ->where('p.year', $f['year']);

            if ($f['month'] > 0) {
                $builder->where('p.month', $f['month']);
            }
            if ($f['skpd_id'] > 0) {
                $builder->where('pt.skpd_id', $f['skpd_id']);
            } elseif ($this->isKoordinator && ! empty($this->allowedSkpdIds)) {
                $builder->whereIn('pt.skpd_id', $this->allowedSkpdIds);
            }
            if ($f['status'] !== 'all') {
                $builder->where('p.workflow_status', $f['status']);
            }
            if (! empty($f['sumber_dana']) && $f['sumber_dana'] !== 'all') {
                $builder->where('e.sumber_dana', $f['sumber_dana']);
            }

            foreach ($builder->get()->getResultArray() as $pr) {
                $pr['source_key']  = 'payment';
                $pr['source_type'] = 'Gaji Bulanan';
                $rows[]            = $pr;
            }
        }

        // 2. Transaksi Gaji Susulan / Rapel (memiliki potongan IWP 1% per periode_month)
        if (in_array($f['source'], ['susulan', 'all'], true) && $f['status'] === 'all') {
            $sBuilder = $db->table('tb_gaji_susulan_detail d')
                ->select('d.employee_id, d.gaji_pokok, 0 AS tunjangan, d.iwp,
                          d.periode_month AS month, d.periode_year AS year,
                          e.nama, e.nip, e.jabatan, e.golru, e.sumber_dana AS emp_sumber_dana,
                          s.id_skpd, s.kode_skpd, s.nama_skpd, s.sumber_dana')
                ->join('tb_gaji_susulan gs', 'gs.id = d.susulan_id', 'inner')
                ->join('pegawai_pw e', 'e.id = d.employee_id', 'inner')
                ->join('rka_settings r', 'r.id = gs.rka_id', 'inner')
                ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
                ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
                ->where('d.periode_year', $f['year']);

            if ($f['month'] > 0) {
                $sBuilder->where('d.periode_month', $f['month']);
            }
            if ($f['skpd_id'] > 0) {
                $sBuilder->where('pt.skpd_id', $f['skpd_id']);
            } elseif ($this->isKoordinator && ! empty($this->allowedSkpdIds)) {
                $sBuilder->whereIn('pt.skpd_id', $this->allowedSkpdIds);
            }
            if (! empty($f['sumber_dana']) && $f['sumber_dana'] !== 'all') {
                $sBuilder->where('e.sumber_dana', $f['sumber_dana']);
            }

            foreach ($sBuilder->get()->getResultArray() as $sr) {
                $sr['workflow_status'] = 'verified';
                $sr['no_sp2d']         = null;
                $sr['tgl_sp2d']        = null;
                $sr['source_key']      = 'susulan';
                $sr['source_type']     = 'Gaji Susulan';
                $rows[]                = $sr;
            }
        }

        // Agregasi Data (Dipisah per Bulan Pembayaran & Jenis Gaji)
        $rekapPeriode = [];
        $rekapSkpd    = [];
        $rekapJabatan = [];
        $uniqueEmps   = [];
        $uniqueSkpds  = [];
        $uniqueJabs   = [];

        $totGapok    = 0.0;
        $totBruto    = 0.0;
        $totIwpPeg   = 0.0;
        $totIwpPemda = 0.0;
        $totIuran    = 0.0;
        $totJkk      = 0.0;
        $totJkm      = 0.0;
        $totJkkJkm   = 0.0;
        $jkkRate     = \App\Libraries\TaxCalculator::getActiveJkkRate();
        $jkmRate     = \App\Libraries\TaxCalculator::getActiveJkmRate();

        foreach ($rows as $r) {
            $sid        = (int) $r['id_skpd'];
            $ks         = (string) ($r['kode_skpd'] ?: '-');
            $ns         = (string) ($r['nama_skpd'] ?: 'SKPD');
            $jab        = trim((string) ($r['jabatan'] ?: 'Tenaga Administrasi / Umum'));
            $eid        = (int) $r['employee_id'];
            $m          = (int) ($r['month'] ?? 1);
            $yr         = (int) ($r['year'] ?? $f['year']);
            $srcKey     = (string) ($r['source_key'] ?? 'payment');
            $srcType    = (string) ($r['source_type'] ?? 'Gaji Bulanan');

            $gp   = (float) $r['gaji_pokok'];
            $tj   = (float) ($r['tunjangan'] ?? 0);
            $br   = $gp + $tj;
            $iwp1 = (float) $r['iwp'];
            // Kontribusi 4% Pemda = 4 x pembayaran IWP 1% pegawai
            $iwp4 = \App\Libraries\TaxCalculator::calculateBpjs4Percent($br, $iwp1);
            $iwp5 = $iwp1 + $iwp4;
            // JKK & JKM 100% beban Pemda (dari Gaji Pokok sesuai tarif aktif di Settings)
            $jkk  = \App\Libraries\TaxCalculator::calculateJkk($gp);
            $jkm  = \App\Libraries\TaxCalculator::calculateJkm($gp);
            $jTot = $jkk + $jkm;

            $uniqueEmps[$eid]  = true;
            $uniqueSkpds[$sid] = true;
            $uniqueJabs[$jab]  = true;

            $totGapok    += $gp;
            $totBruto    += $br;
            $totIwpPeg   += $iwp1;
            $totIwpPemda += $iwp4;
            $totIuran    += $iwp5;
            $totJkk      += $jkk;
            $totJkm      += $jkm;
            $totJkkJkm   += $jTot;

            // 1. Grouping per Bulan & Jenis Gaji
            $pKey = sprintf('%04d-%02d|%s', $yr, $m, $srcKey);
            if (! isset($rekapPeriode[$pKey])) {
                $rekapPeriode[$pKey] = [
                    'year'          => $yr,
                    'month'         => $m,
                    'source_key'    => $srcKey,
                    'source_type'   => $srcType,
                    'skpd_set'      => [],
                    'skpd_count'    => 0,
                    'count'         => 0,
                    'gapok'         => 0.0,
                    'bruto'         => 0.0,
                    'iwp_pegawai'   => 0.0,
                    'iwp_pemda'     => 0.0,
                    'total_iuran'   => 0.0,
                    'jkk'           => 0.0,
                    'jkm'           => 0.0,
                    'total_jkk_jkm' => 0.0,
                ];
            }
            $rekapPeriode[$pKey]['skpd_set'][$sid] = true;
            $rekapPeriode[$pKey]['skpd_count']     = count($rekapPeriode[$pKey]['skpd_set']);
            $rekapPeriode[$pKey]['count']++;
            $rekapPeriode[$pKey]['gapok']         += $gp;
            $rekapPeriode[$pKey]['bruto']         += $br;
            $rekapPeriode[$pKey]['iwp_pegawai']   += $iwp1;
            $rekapPeriode[$pKey]['iwp_pemda']     += $iwp4;
            $rekapPeriode[$pKey]['total_iuran']   += $iwp5;
            $rekapPeriode[$pKey]['jkk']           += $jkk;
            $rekapPeriode[$pKey]['jkm']           += $jkm;
            $rekapPeriode[$pKey]['total_jkk_jkm'] += $jTot;

            // 2. Grouping per (Bulan, Jenis Gaji, SKPD)
            $sKey = sprintf('%04d-%02d|%s|%d', $yr, $m, $srcKey, $sid);
            if (! isset($rekapSkpd[$sKey])) {
                $rekapSkpd[$sKey] = [
                    'year'          => $yr,
                    'month'         => $m,
                    'source_key'    => $srcKey,
                    'source_type'   => $srcType,
                    'skpd_id'       => $sid,
                    'kode_skpd'     => $ks,
                    'nama_skpd'     => $ns,
                    'sumber_dana'   => $r['sumber_dana'] ?? 'APBD',
                    'count'         => 0,
                    'gapok'         => 0.0,
                    'bruto'         => 0.0,
                    'iwp_pegawai'   => 0.0,
                    'iwp_pemda'     => 0.0,
                    'total_iuran'   => 0.0,
                    'jkk'           => 0.0,
                    'jkm'           => 0.0,
                    'total_jkk_jkm' => 0.0,
                    'status_label'  => $srcKey === 'susulan' ? 'Gaji Susulan' : workflow_label($r['workflow_status'] ?? 'draft'),
                    'no_sp2d'       => $r['no_sp2d'] ?? null,
                ];
            }
            $rekapSkpd[$sKey]['count']++;
            $rekapSkpd[$sKey]['gapok']         += $gp;
            $rekapSkpd[$sKey]['bruto']         += $br;
            $rekapSkpd[$sKey]['iwp_pegawai']   += $iwp1;
            $rekapSkpd[$sKey]['iwp_pemda']     += $iwp4;
            $rekapSkpd[$sKey]['total_iuran']   += $iwp5;
            $rekapSkpd[$sKey]['jkk']           += $jkk;
            $rekapSkpd[$sKey]['jkm']           += $jkm;
            $rekapSkpd[$sKey]['total_jkk_jkm'] += $jTot;

            // 3. Grouping per (Bulan, Jenis Gaji, Jabatan)
            $jKey = sprintf('%04d-%02d|%s|%s', $yr, $m, $srcKey, $jab);
            if (! isset($rekapJabatan[$jKey])) {
                $rekapJabatan[$jKey] = [
                    'year'          => $yr,
                    'month'         => $m,
                    'source_key'    => $srcKey,
                    'source_type'   => $srcType,
                    'jabatan'       => $jab,
                    'count'         => 0,
                    'gapok'         => 0.0,
                    'bruto'         => 0.0,
                    'iwp_pegawai'   => 0.0,
                    'iwp_pemda'     => 0.0,
                    'total_iuran'   => 0.0,
                    'jkk'           => 0.0,
                    'jkm'           => 0.0,
                    'total_jkk_jkm' => 0.0,
                ];
            }
            $rekapJabatan[$jKey]['count']++;
            $rekapJabatan[$jKey]['gapok']         += $gp;
            $rekapJabatan[$jKey]['bruto']         += $br;
            $rekapJabatan[$jKey]['iwp_pegawai']   += $iwp1;
            $rekapJabatan[$jKey]['iwp_pemda']     += $iwp4;
            $rekapJabatan[$jKey]['total_iuran']   += $iwp5;
            $rekapJabatan[$jKey]['jkk']           += $jkk;
            $rekapJabatan[$jKey]['jkm']           += $jkm;
            $rekapJabatan[$jKey]['total_jkk_jkm'] += $jTot;
        }

        // Bersihkan helper skpd_set sebelum dikirim ke view
        foreach ($rekapPeriode as &$rp) {
            unset($rp['skpd_set']);
        }
        unset($rp);

        ksort($rekapPeriode);
        uasort($rekapSkpd, static function ($a, $b) {
            return ($a['month'] <=> $b['month'])
                ?: strcmp($a['source_key'], $b['source_key'])
                ?: strcmp($a['kode_skpd'], $b['kode_skpd']);
        });
        uasort($rekapJabatan, static function ($a, $b) {
            return ($a['month'] <=> $b['month'])
                ?: strcmp($a['source_key'], $b['source_key'])
                ?: strcmp($a['jabatan'], $b['jabatan']);
        });

        return [
            'summary' => [
                'total_records'       => count($rows),
                'total_jiwa'          => count($uniqueEmps),
                'total_gapok'         => $totGapok,
                'total_bruto'         => $totBruto,
                'total_iwp_peg'       => $totIwpPeg,
                'total_iwp_pemda'     => $totIwpPemda,
                'grand_total_5'       => $totIuran,
                'total_jkk'           => $totJkk,
                'total_jkm'           => $totJkm,
                'grand_total_jkk_jkm' => $totJkkJkm,
                'jkk_rate'            => $jkkRate,
                'jkm_rate'            => $jkmRate,
                'total_skpd'          => count($uniqueSkpds),
                'total_jabatan'       => count($uniqueJabs),
                'total_periode'       => count($rekapPeriode),
            ],
            'rekapPeriode' => array_values($rekapPeriode),
            'rekapSkpd'    => array_values($rekapSkpd),
            'rekapJabatan' => array_values($rekapJabatan),
        ];
    }
}

