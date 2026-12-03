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
            'title'      => 'Rekonsiliasi Iuran Wajib Pegawai (IWP) & BPJS Kesehatan',
            'activeMenu' => 'rekon-iwp',
            'filter'     => $filter,
            'skpdList'   => $this->getScopedSkpdDropdown(),
        ]));
    }

    /**
     * Cetak Lembar Rekonsiliasi Iuran JKN BPJS Kesehatan (A4 Landscape).
     */
    public function print()
    {
        if (! $this->canAccess('rekon-iwp') && ! $this->isSuper && ($this->session->get('role') !== 'admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $filter   = $this->getFilterParams();
        $data     = $this->fetchRekonData($filter);
        $repModel = new ReportSettingModel();

        // Ambil setting kop/tanda tangan BPKAD atau SKPD induk
        $repSetting = $repModel->first() ?? [];

        return view('rekon_iwp/print', array_merge($data, [
            'filter'        => $filter,
            'reportSetting' => $repSetting,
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

        if ($mode === 'jabatan') {
            fputcsv($out, ['No', 'Nama Jabatan Pegawai PPPK-PW', 'Jumlah Jiwa', 'Penghasilan Bruto (Rp)', 'IWP 1% Pegawai (Rp)', 'Iuran 4% Pemda Kalsel (Rp)', 'Total Iuran 5% BPJS (Rp)'], ';');
            $no = 1;
            foreach ($data['rekapJabatan'] as $rj) {
                fputcsv($out, [
                    $no++,
                    $rj['jabatan'],
                    $rj['count'],
                    number_format($rj['bruto'], 2, ',', ''),
                    number_format($rj['iwp_pegawai'], 2, ',', ''),
                    number_format($rj['iwp_pemda'], 2, ',', ''),
                    number_format($rj['total_iuran'], 2, ',', ''),
                ], ';');
            }
        } else {
            fputcsv($out, ['No', 'Kode SKPD', 'Nama SKPD / Unit Kerja', 'Sumber Dana', 'Jumlah Jiwa', 'Penghasilan Bruto (Rp)', 'IWP 1% Pegawai (Rp)', 'Iuran 4% Pemda Kalsel (Rp)', 'Total Iuran 5% BPJS (Rp)', 'Status SP2D'], ';');
            $no = 1;
            foreach ($data['rekapSkpd'] as $rs) {
                fputcsv($out, [
                    $no++,
                    $rs['kode_skpd'],
                    $rs['nama_skpd'],
                    $rs['sumber_dana'] ?? 'APBD',
                    $rs['count'],
                    number_format($rs['bruto'], 2, ',', ''),
                    number_format($rs['iwp_pegawai'], 2, ',', ''),
                    number_format($rs['iwp_pemda'], 2, ',', ''),
                    number_format($rs['total_iuran'], 2, ',', ''),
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
        $month      = (int) ($this->request->getGet('month') ?? 0); // 0 = Semua Bulan
        $skpdId     = (int) ($this->request->getGet('skpd_id') ?: 0);
        $source     = (string) ($this->request->getGet('source') ?: 'payment'); // 'payment', 'thr', 'gaji13', 'all'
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
     * Tarik dan hitung data rekonsiliasi IWP (1% pekerja & 4% Pemda / 5% BPJS).
     */
    private function fetchRekonData(array $f): array
    {
        $db = \Config\Database::connect();

        // 1. Ambil transaksi Gaji Bulanan jika dipilih
        $rows = [];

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

            $payRows = $builder->get()->getResultArray();
            foreach ($payRows as $pr) {
                $pr['source_type'] = 'Gaji Rutin';
                $rows[] = $pr;
            }
        }

        // Agregasi Data
        $rekapSkpd    = [];
        $rekapJabatan = [];
        $uniqueEmps   = [];

        $totBruto    = 0;
        $totIwpPeg   = 0;
        $totIwpPemda = 0;
        $totIuran    = 0;

        foreach ($rows as $r) {
            $sid  = (int) $r['id_skpd'];
            $ks   = (string) ($r['kode_skpd'] ?: '-');
            $ns   = (string) ($r['nama_skpd'] ?: 'SKPD');
            $jab  = trim((string) ($r['jabatan'] ?: 'Tenaga Administrasi / Umum'));
            $eid  = (int) $r['employee_id'];

            $gp   = (float) $r['gaji_pokok'];
            $tj   = (float) ($r['tunjangan'] ?? 0);
            $br   = $gp + $tj;
            $iwp1 = (float) $r['iwp'];
            // Kontribusi 4% Pemda = 4 x pembayaran IWP 1% pegawai (mengikuti referensi UMR & plafon BPJS aktif)
            $iwp4 = \App\Libraries\TaxCalculator::calculateBpjs4Percent($br, $iwp1);
            $iwp5 = $iwp1 + $iwp4;

            $uniqueEmps[$eid] = true;
            $totBruto    += $br;
            $totIwpPeg   += $iwp1;
            $totIwpPemda += $iwp4;
            $totIuran    += $iwp5;

            // Grouping per SKPD
            if (! isset($rekapSkpd[$sid])) {
                $rekapSkpd[$sid] = [
                    'skpd_id'      => $sid,
                    'kode_skpd'    => $ks,
                    'nama_skpd'    => $ns,
                    'sumber_dana'  => $r['sumber_dana'] ?? 'APBD',
                    'count'        => 0,
                    'bruto'        => 0,
                    'iwp_pegawai'  => 0,
                    'iwp_pemda'    => 0,
                    'total_iuran'  => 0,
                    'status_label' => workflow_label($r['workflow_status'] ?? 'draft'),
                    'no_sp2d'      => $r['no_sp2d'] ?? null,
                ];
            }
            $rekapSkpd[$sid]['count']++;
            $rekapSkpd[$sid]['bruto']       += $br;
            $rekapSkpd[$sid]['iwp_pegawai'] += $iwp1;
            $rekapSkpd[$sid]['iwp_pemda']   += $iwp4;
            $rekapSkpd[$sid]['total_iuran'] += $iwp5;

            // Grouping per Jabatan
            if (! isset($rekapJabatan[$jab])) {
                $rekapJabatan[$jab] = [
                    'jabatan'     => $jab,
                    'count'       => 0,
                    'bruto'       => 0,
                    'iwp_pegawai' => 0,
                    'iwp_pemda'   => 0,
                    'total_iuran' => 0,
                ];
            }
            $rekapJabatan[$jab]['count']++;
            $rekapJabatan[$jab]['bruto']       += $br;
            $rekapJabatan[$jab]['iwp_pegawai'] += $iwp1;
            $rekapJabatan[$jab]['iwp_pemda']   += $iwp4;
            $rekapJabatan[$jab]['total_iuran'] += $iwp5;
        }

        // Urutkan
        uasort($rekapSkpd, fn ($a, $b) => strcmp($a['kode_skpd'], $b['kode_skpd']));
        ksort($rekapJabatan);

        return [
            'summary' => [
                'total_records'   => count($rows),
                'total_jiwa'      => count($uniqueEmps),
                'total_bruto'     => $totBruto,
                'total_iwp_peg'   => $totIwpPeg,
                'total_iwp_pemda' => $totIwpPemda,
                'grand_total_5'   => $totIuran,
                'total_skpd'      => count($rekapSkpd),
                'total_jabatan'   => count($rekapJabatan),
            ],
            'rekapSkpd'    => array_values($rekapSkpd),
            'rekapJabatan' => array_values($rekapJabatan),
        ];
    }
}

