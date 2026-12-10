<?php

namespace App\Controllers;

use App\Models\PerencanaanAnggaranModel;
use App\Models\ReportSettingModel;

class PerencanaanAnggaranController extends BaseController
{
    protected PerencanaanAnggaranModel $planModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->planModel = new PerencanaanAnggaranModel();
    }

    /**
     * Halaman Utama Perencanaan Anggaran Belanja PPPK Paruh Waktu (Admin Only).
     */
    public function index()
    {
        if (! $this->canAccess('perencanaan-anggaran') && ! $this->isSuper && ($this->session->get('role') !== 'admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Menu Perencanaan Anggaran Belanja hanya dapat diakses oleh Admin BPKAD / Superadmin.');
        }

        $filter = $this->getFilterParams();

        // Cek jika pengguna memilih skenario tersimpan
        $scenarioId = (int) ($this->request->getGet('scenario_id') ?: 0);
        $activeScenario = null;
        if ($scenarioId > 0) {
            $activeScenario = $this->planModel->find($scenarioId);
            if ($activeScenario) {
                $filter['year']        = (int) $activeScenario['tahun_anggaran'];
                $filter['durasi_upah'] = (int) $activeScenario['durasi_upah'];
                $filter['durasi_bpjs'] = (int) $activeScenario['durasi_bpjs'];
                $filter['durasi_jkk']  = (int) $activeScenario['durasi_jkk'];
                $filter['durasi_jkm']  = (int) $activeScenario['durasi_jkm'];
                $filter['sumber_dana'] = $activeScenario['sumber_dana'];
            }
        }

        $calcData = $this->planModel->calculateSimulation($filter['year'], $filter, $filter['skpd_id'] > 0 ? $filter['skpd_id'] : null);
        $savedScenarios = $this->planModel->where('tahun_anggaran', $filter['year'])->orderBy('id', 'DESC')->findAll();

        return $this->render('perencanaan_anggaran/index', array_merge($calcData, [
            'title'          => 'Perencanaan Anggaran Belanja & Jaminan Sosial PPPK-PW',
            'activeMenu'     => 'perencanaan-anggaran',
            'filter'         => $filter,
            'skpdList'       => $this->getScopedSkpdDropdown(),
            'savedScenarios' => $savedScenarios,
            'activeScenario' => $activeScenario,
        ]));
    }

    /**
     * Simpan skenario perencanaan ke database (Draf / Final).
     */
    public function saveScenario()
    {
        if (! $this->canAccess('perencanaan-anggaran') && ! $this->isSuper && ($this->session->get('role') !== 'admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $year       = (int) ($this->request->getPost('tahun_anggaran') ?: $this->activeYear);
        $judul      = trim((string) ($this->request->getPost('judul') ?: 'Rencana Kebutuhan Belanja PPPK-PW TA ' . $year));
        $sumberDana = trim((string) ($this->request->getPost('sumber_dana') ?: 'SEMUA'));
        if (! in_array(strtoupper($sumberDana), ['APBD', 'BLUD', 'SEMUA'], true)) {
            $sumberDana = 'SEMUA';
        }
        $sumberDana = strtoupper($sumberDana);
        $durUpah    = max(1, min(14, (int) ($this->request->getPost('durasi_upah') ?: 12)));
        $durBpjs    = max(1, min(14, (int) ($this->request->getPost('durasi_bpjs') ?: 12)));
        $durJkk     = max(1, min(14, (int) ($this->request->getPost('durasi_jkk') ?: 12)));
        $durJkm     = max(1, min(14, (int) ($this->request->getPost('durasi_jkm') ?: 12)));
        $status     = $this->request->getPost('status') === 'final' ? 'final' : 'draf';
        $catatan    = trim((string) ($this->request->getPost('catatan') ?: ''));
        $scenarioId = (int) ($this->request->getPost('scenario_id') ?: 0);

        // Jalankan perhitungan untuk menyimpan angka snapshot riil
        $calc = $this->planModel->calculateSimulation($year, [
            'durasi_upah' => $durUpah,
            'durasi_bpjs' => $durBpjs,
            'durasi_jkk'  => $durJkk,
            'durasi_jkm'  => $durJkm,
            'sumber_dana' => $sumberDana,
        ]);

        $savedId = $this->planModel->saveScenario([
            'id'                 => $scenarioId > 0 ? $scenarioId : null,
            'tahun_anggaran'     => $year,
            'judul'              => $judul,
            'sumber_dana'        => $sumberDana,
            'durasi_upah'        => $durUpah,
            'durasi_bpjs'        => $durBpjs,
            'durasi_jkk'         => $durJkk,
            'durasi_jkm'         => $durJkm,
            'total_pegawai'      => $calc['summary']['total_pegawai'],
            'total_upah'         => $calc['summary']['total_upah'],
            'total_bpjs'         => $calc['summary']['total_bpjs'],
            'total_jkk'          => $calc['summary']['total_jkk'],
            'total_jkm'          => $calc['summary']['total_jkm'],
            'grand_total'        => $calc['summary']['grand_total'],
            'status'             => $status,
            'catatan'            => $catatan,
            'data_snapshot_json' => [
                'summary'     => $calc['summary'],
                'rekapRumpun' => $calc['rekapRumpun'],
            ],
            'created_by'         => (int) ($this->currentUser['id'] ?? 1),
        ]);

        return redirect()->to('/perencanaan-anggaran?year=' . $year . '&scenario_id=' . $savedId)
            ->with('success', sprintf('Skenario Perencanaan Anggaran "%s" berhasil disimpan dengan status %s.', esc($judul), strtoupper($status)));
    }

    /**
     * Hapus skenario tersimpan.
     */
    public function deleteScenario(int $id)
    {
        if (! $this->canAccess('perencanaan-anggaran') && ! $this->isSuper && ($this->session->get('role') !== 'admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $row = $this->planModel->find($id);
        if ($row) {
            $this->planModel->delete($id);
            return redirect()->to('/perencanaan-anggaran?year=' . $row['tahun_anggaran'])
                ->with('success', 'Skenario perencanaan anggaran berhasil dihapus.');
        }

        return redirect()->to('/perencanaan-anggaran')->with('error', 'Skenario tidak ditemukan.');
    }

    /**
     * Cetak Lembar Kertas Kerja Perencanaan Anggaran A4 Landscape.
     */
    public function print()
    {
        if (! $this->canAccess('perencanaan-anggaran') && ! $this->isSuper && ($this->session->get('role') !== 'admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $filter     = $this->getFilterParams();
        $calcData   = $this->planModel->calculateSimulation($filter['year'], $filter, $filter['skpd_id'] > 0 ? $filter['skpd_id'] : null);
        $repModel   = new ReportSettingModel();
        $repSetting = $repModel->first() ?? [];

        $scenarioId = (int) ($this->request->getGet('scenario_id') ?: 0);
        $status     = 'draf';
        $judulDoc   = 'KERTAS KERJA PERENCANAAN ANGGARAN BELANJA JASA & IURAN JAMINAN SOSIAL PPPK PARUH WAKTU';

        if ($scenarioId > 0) {
            $sc = $this->planModel->find($scenarioId);
            if ($sc) {
                $status   = $sc['status'];
                $judulDoc = strtoupper($sc['judul']);
            }
        }

        return view('perencanaan_anggaran/print', array_merge($calcData, [
            'filter'        => $filter,
            'reportSetting' => $repSetting,
            'status'        => $status,
            'judulDoc'      => $judulDoc,
            'mode'          => (string) ($this->request->getGet('mode') ?: 'rka'),
        ]));
    }

    /**
     * Ekspor Data Perencanaan Anggaran ke CSV (Format Siap Salin ke SIPD-RI).
     */
    public function export()
    {
        if (! $this->canAccess('perencanaan-anggaran') && ! $this->isSuper && ($this->session->get('role') !== 'admin')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $filter   = $this->getFilterParams();
        $mode     = (string) ($this->request->getGet('mode') ?: 'rka');
        if ($mode === 'byname') {
            $filter['detail_limit'] = 0; // Tarik seluruh pegawai aktif tanpa batas 150 baris
        }
        $calcData = $this->planModel->calculateSimulation($filter['year'], $filter, $filter['skpd_id'] > 0 ? $filter['skpd_id'] : null);

        $filename = sprintf('RKA_PERENCANAAN_PPPK_PW_TA%d_%s.csv', $filter['year'], strtoupper($mode));

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        // Output UTF-8 BOM agar terbaca sempurna di Excel Indonesia
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

        $jkkLblCsv = rtrim(rtrim(number_format(\App\Libraries\TaxCalculator::getActiveJkkRate(), 2, ',', ''), '0'), ',') . '%';
        $jkmLblCsv = rtrim(rtrim(number_format(\App\Libraries\TaxCalculator::getActiveJkmRate(), 2, ',', ''), '0'), ',') . '%';

        if ($mode === 'byname') {
            // Ekspor Rincian By Name (Seluruh Pegawai Aktif — tanpa batas 150 baris)
            fputcsv($out, [
                'No',
                'NIP',
                'Nama Pegawai',
                'Jabatan',
                'Rumpun SIPD',
                'Kode SKPD',
                'SKPD / Unit Kerja',
                'Sumber Dana',
                'Upah Flat/Bln (Rp)',
                'BPJS 4%/Bln (Rp)',
                "JKK {$jkkLblCsv}/Bln (Rp)",
                "JKM {$jkmLblCsv}/Bln (Rp)",
                'Upah Setahun (Rp)',
                'BPJS 4% Setahun (Rp)',
                "JKK {$jkkLblCsv} Setahun (Rp)",
                "JKM {$jkmLblCsv} Setahun (Rp)",
                'Total Beban 1 Tahun (Rp)',
            ], ';');
            $no = 1;
            foreach ($calcData['detailPegawai'] as $dp) {
                $nipSafe = ! empty($dp['nip']) ? '="' . $dp['nip'] . '"' : '';
                fputcsv($out, [
                    $no++,
                    $nipSafe,
                    $dp['nama'],
                    $dp['jabatan'],
                    $dp['cluster_label'],
                    $dp['kode_skpd'] ?? '',
                    $dp['skpd'],
                    $dp['sumber_dana'] ?? 'APBD',
                    number_format((float) $dp['bruto_bln'], 2, ',', ''),
                    number_format((float) $dp['bpjs_bln'], 2, ',', ''),
                    number_format((float) $dp['jkk_bln'], 2, ',', ''),
                    number_format((float) $dp['jkm_bln'], 2, ',', ''),
                    number_format((float) ($dp['upah_thn'] ?? 0), 2, ',', ''),
                    number_format((float) ($dp['bpjs_thn'] ?? 0), 2, ',', ''),
                    number_format((float) ($dp['jkk_thn'] ?? 0), 2, ',', ''),
                    number_format((float) ($dp['jkm_thn'] ?? 0), 2, ',', ''),
                    number_format((float) $dp['total_setahun'], 2, ',', ''),
                ], ';');
            }
        } elseif ($mode === 'skpd') {
            // Ekspor Rekap per SKPD
            fputcsv($out, ['No', 'Kode SKPD', 'Nama SKPD / Unit Kerja', 'Jumlah Jiwa', 'Belanja Upah (Rp)', 'BPJS 4% Pemda (Rp)', "JKK {$jkkLblCsv} Pemda (Rp)", "JKM {$jkmLblCsv} Pemda (Rp)", 'Total Kebutuhan Anggaran (Rp)'], ';');
            $no = 1;
            foreach ($calcData['rekapSkpd'] as $rs) {
                fputcsv($out, [
                    $no++,
                    $rs['kode_skpd'],
                    $rs['nama_skpd'],
                    $rs['count'],
                    number_format($rs['anggaran_upah'], 2, ',', ''),
                    number_format($rs['anggaran_bpjs'], 2, ',', ''),
                    number_format($rs['anggaran_jkk'], 2, ',', ''),
                    number_format($rs['anggaran_jkm'], 2, ',', ''),
                    number_format($rs['total_anggaran'], 2, ',', ''),
                ], ';');
            }
        } elseif ($mode === 'gaji_skpd_tree') {
            // Ekspor Penjabaran Gaji per SKPD Induk & Unit Turunannya (DPA SKPD)
            fputcsv($out, [
                'No', 'Level Organisasi', 'Kode SKPD', 'Nama SKPD / Unit Kerja',
                'Klasifikasi Unit', 'Induk Pembina / Rumpun', 'Jumlah Jiwa',
                'Kebutuhan Gaji 1 Bulan (Rp)', 'Anggaran Gaji 12 Bulan / Reguler (Rp)',
                'Anggaran Gaji 13 Bulan / Termasuk Gaji 13 (Rp)',
                'Anggaran Gaji 14 Bulan / Termasuk Gaji 13 & THR (Rp)'
            ], ';');

            $noB = 1;
            foreach ($calcData['gajiSkpdTree'] as $branch) {
                // Baris Cabang / Induk SKPD (Rollup)
                fputcsv($out, [
                    $noB++,
                    $branch['has_children'] ? 'SKPD INDUK (ROLLUP KESELURUHAN)' : 'SKPD INDUK (TUNGGAL)',
                    $branch['kode_skpd'],
                    $branch['nama_skpd'],
                    $branch['unit_label'],
                    '-',
                    $branch['rollup_count'],
                    number_format($branch['rollup_gaji_bln'], 2, ',', ''),
                    number_format($branch['rollup_gaji_12'], 2, ',', ''),
                    number_format($branch['rollup_gaji_13'], 2, ',', ''),
                    number_format($branch['rollup_gaji_14'], 2, ',', ''),
                ], ';');

                // Jika memiliki sub-unit dan kantor induk sendiri memiliki pegawai
                if ($branch['has_children'] && ! empty($branch['induk_item'])) {
                    $ii = $branch['induk_item'];
                    fputcsv($out, [
                        '',
                        '  ↳ KANTOR INDUK',
                        $ii['kode_skpd'],
                        'Kantor Induk ' . $ii['nama_skpd'],
                        $ii['unit_label'],
                        $branch['nama_skpd'],
                        $ii['count'],
                        number_format($ii['gaji_bln'], 2, ',', ''),
                        number_format($ii['gaji_12bln'], 2, ',', ''),
                        number_format($ii['gaji_13bln'], 2, ',', ''),
                        number_format($ii['gaji_14bln'], 2, ',', ''),
                    ], ';');

                    if (! empty($ii['jabatan'])) {
                        foreach ($ii['jabatan'] as $j) {
                            fputcsv($out, [
                                '',
                                '    ↳ • RINCIAN JABATAN',
                                '-',
                                $j['nama_jabatan'],
                                'Jabatan Induk',
                                'Kantor Induk ' . $ii['nama_skpd'],
                                $j['count'],
                                number_format($j['gaji_bln'], 2, ',', ''),
                                number_format($j['gaji_12bln'], 2, ',', ''),
                                number_format($j['gaji_13bln'], 2, ',', ''),
                                number_format($j['gaji_14bln'], 2, ',', ''),
                            ], ';');
                        }
                    }
                }

                // Baris Sub-Unit / Turunan (UPTD, Balai, Biro, UPPD Samsat, dll.)
                if (! empty($branch['children'])) {
                    foreach ($branch['children'] as $child) {
                        fputcsv($out, [
                            '',
                            '  ↳ SUB-UNIT / UPTD',
                            $child['kode_skpd'],
                            $child['nama_skpd'],
                            $child['unit_label'],
                            $branch['nama_skpd'],
                            $child['count'],
                            number_format($child['gaji_bln'], 2, ',', ''),
                            number_format($child['gaji_12bln'], 2, ',', ''),
                            number_format($child['gaji_13bln'], 2, ',', ''),
                            number_format($child['gaji_14bln'], 2, ',', ''),
                        ], ';');

                        if (! empty($child['jabatan'])) {
                            foreach ($child['jabatan'] as $j) {
                                fputcsv($out, [
                                    '',
                                    '    ↳ • RINCIAN JABATAN',
                                    '-',
                                    $j['nama_jabatan'],
                                    'Jabatan Unit',
                                    $child['nama_skpd'],
                                    $j['count'],
                                    number_format($j['gaji_bln'], 2, ',', ''),
                                    number_format($j['gaji_12bln'], 2, ',', ''),
                                    number_format($j['gaji_13bln'], 2, ',', ''),
                                    number_format($j['gaji_14bln'], 2, ',', ''),
                                ], ';');
                            }
                        }
                    }
                }

                // Jika SKPD Tunggal tanpa sub-unit, tampilkan rincian jabatan langsung
                if (! $branch['has_children'] && ! empty($branch['rollup_jabatan'])) {
                    foreach ($branch['rollup_jabatan'] as $j) {
                        fputcsv($out, [
                            '',
                            '  ↳ • RINCIAN JABATAN',
                            '-',
                            $j['nama_jabatan'],
                            'Jabatan SKPD',
                            $branch['nama_skpd'],
                            $j['count'],
                            number_format($j['gaji_bln'], 2, ',', ''),
                            number_format($j['gaji_12bln'], 2, ',', ''),
                            number_format($j['gaji_13bln'], 2, ',', ''),
                            number_format($j['gaji_14bln'], 2, ',', ''),
                        ], ';');
                    }
                }
            }
        } elseif ($mode === 'gaji') {
            // Ekspor Khusus Anggaran Gaji PPPK Paruh Waktu
            fputcsv($out, [
                'No', 'Nama Jabatan PPPK-PW', 'Rumpun SIPD', 'Jumlah Jiwa',
                'Gaji Terendah (Rp)', 'Gaji Tertinggi (Rp)', 'Rata-rata Gaji/Bln (Rp)',
                'Kebutuhan Gaji 1 Bulan (Rp)', 'Anggaran Gaji 12 Bulan (Rp)',
                'Anggaran Gaji 13 Bulan / Termasuk Gaji 13 (Rp)',
                'Anggaran Gaji 14 Bulan / Termasuk Gaji 13 & THR (Rp)'
            ], ';');
            $no = 1;
            foreach ($calcData['rekapJabatanSpesifik'] as $rj) {
                fputcsv($out, [
                    $no++,
                    $rj['jabatan'],
                    strtoupper($rj['cluster_key']),
                    $rj['count'],
                    number_format($rj['min_bruto'], 2, ',', ''),
                    number_format($rj['max_bruto'], 2, ',', ''),
                    number_format($rj['avg_bruto'], 2, ',', ''),
                    number_format($rj['tot_bruto_bln'], 2, ',', ''),
                    number_format($rj['gaji_12bln'], 2, ',', ''),
                    number_format($rj['gaji_13bln'], 2, ',', ''),
                    number_format($rj['gaji_14bln'], 2, ',', ''),
                ], ';');
            }
        } elseif ($mode === 'jabatan') {
            // Ekspor Rekap Jabatan Spesifik
            fputcsv($out, ['No', 'Nama Jabatan Pegawai PPPK-PW', 'Rumpun SIPD', 'Jumlah Jiwa', 'Rata-rata Upah/Bulan (Rp)', 'Belanja Upah (Rp)', 'BPJS 4% Pemda (Rp)', "JKK {$jkkLblCsv} Pemda (Rp)", "JKM {$jkmLblCsv} Pemda (Rp)", 'Total Anggaran (Rp)'], ';');
            $no = 1;
            foreach ($calcData['rekapJabatanSpesifik'] as $rj) {
                $avgU = $rj['count'] > 0 ? round($rj['tot_bruto_bln'] / $rj['count']) : 0;
                fputcsv($out, [
                    $no++,
                    $rj['jabatan'],
                    strtoupper($rj['cluster_key']),
                    $rj['count'],
                    number_format($avgU, 2, ',', ''),
                    number_format($rj['anggaran_upah'], 2, ',', ''),
                    number_format($rj['anggaran_bpjs'], 2, ',', ''),
                    number_format($rj['anggaran_jkk'], 2, ',', ''),
                    number_format($rj['anggaran_jkm'], 2, ',', ''),
                    number_format($rj['total_anggaran'], 2, ',', ''),
                ], ';');
            }
        } else {
            // Format RKA SIPD-RI (Persis seperti layout screenshot)
            fputcsv($out, [
                'Kode Rekening',
                'Uraian Rekening Belanja',
                'Header Kelompok [#]',
                'Sumber Dana',
                'Sub Rincian [-]',
                'Spesifikasi',
                'Koefisien Volume',
                'Satuan',
                'Tarif / Harga Satuan (Rp)',
                'Total Jumlah Anggaran (Rp)'
            ], ';');

            foreach ($calcData['rekapRumpun'] as $cr) {
                if ($cr['count'] === 0) continue;

                // 1. Baris BPJS Kesehatan Pemda (4%)
                fputcsv($out, [
                    $cr['kode_bpjs'],
                    'Belanja Iuran Jaminan Kesehatan bagi PPPK Paruh Waktu pada ' . $cr['label'],
                    '[#] Belanja Iuran Jaminan Kesehatan bagi PPPK Paruh Waktu pada ' . $cr['label'],
                    $cr['sumber_dana'],
                    '[-] ' . $cr['sub_bpjs'],
                    'Belanja Iuran Jaminan Kesehatan bagi PPPK Paruh Waktu (4% Pemda)',
                    sprintf('%d Orang x %d Bulan', $cr['count'], $cr['durasi_bpjs']),
                    'Orang / Bulan',
                    number_format($cr['avg_bpjs_bln'], 2, ',', ''),
                    number_format($cr['anggaran_bpjs'], 2, ',', '')
                ], ';');

                // 2. Baris JKK (0,24%)
                fputcsv($out, [
                    $cr['kode_jkk'],
                    'Belanja Iuran Jaminan Kecelakaan Kerja bagi PPPK Paruh Waktu pada ' . $cr['label'],
                    '[#] Belanja Iuran Jaminan Kecelakaan Kerja bagi PPPK Paruh Waktu pada ' . $cr['label'],
                    $cr['sumber_dana'],
                    '[-] ' . $cr['sub_jkk'],
                    $cr['spesifikasi_upah'],
                    sprintf('%d Orang x %d Bulan', $cr['count'], $cr['durasi_jkk']),
                    'Orang / Bulan',
                    number_format($cr['avg_jkk_bln'], 2, ',', ''),
                    number_format($cr['anggaran_jkk'], 2, ',', '')
                ], ';');

                // 3. Baris JKM (0,72%)
                fputcsv($out, [
                    $cr['kode_jkm'],
                    'Belanja Iuran Jaminan Kematian bagi PPPK Paruh Waktu pada ' . $cr['label'],
                    '[#] Belanja Iuran Jaminan Kematian bagi PPPK Paruh Waktu pada ' . $cr['label'],
                    $cr['sumber_dana'],
                    '[-] ' . $cr['sub_jkm'],
                    $cr['spesifikasi_upah'],
                    sprintf('%d Orang x %d Bulan', $cr['count'], $cr['durasi_jkm']),
                    'Orang / Bulan',
                    number_format($cr['avg_jkm_bln'], 2, ',', ''),
                    number_format($cr['anggaran_jkm'], 2, ',', '')
                ], ';');

                // 4. Baris Upah/Jasa Tenaga
                fputcsv($out, [
                    $cr['kode_upah'],
                    'Belanja Jasa Tenaga PPPK Paruh Waktu pada ' . $cr['label'],
                    '[#] Belanja Jasa Tenaga PPPK Paruh Waktu pada ' . $cr['label'],
                    $cr['sumber_dana'],
                    '[-] ' . $cr['sub_upah'],
                    'Honorarium / Kompensasi Upah PPPK Paruh Waktu (Flat Database)',
                    sprintf('%d Orang x %d Bulan', $cr['count'], $cr['durasi_upah']),
                    'Orang / Bulan',
                    number_format($cr['avg_bruto_bln'], 2, ',', ''),
                    number_format($cr['anggaran_upah'], 2, ',', '')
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
        $year        = (int) ($this->request->getGet('year') ?: $this->activeYear);
        $durUpah     = max(1, min(14, (int) ($this->request->getGet('durasi_upah') ?: 12)));
        $durBpjs     = max(1, min(14, (int) ($this->request->getGet('durasi_bpjs') ?: 12)));
        $durJkk      = max(1, min(14, (int) ($this->request->getGet('durasi_jkk') ?: 12)));
        $durJkm      = max(1, min(14, (int) ($this->request->getGet('durasi_jkm') ?: 12)));
        $sumberDana  = trim((string) ($this->request->getGet('sumber_dana') ?: 'SEMUA'));
        if (! in_array(strtoupper($sumberDana), ['APBD', 'BLUD', 'SEMUA'], true)) {
            $sumberDana = 'SEMUA';
        }
        $sumberDana  = strtoupper($sumberDana);
        $skpdId      = (int) ($this->request->getGet('skpd_id') ?: 0);

        return [
            'year'        => $year,
            'durasi_upah' => $durUpah,
            'durasi_bpjs' => $durBpjs,
            'durasi_jkk'  => $durJkk,
            'durasi_jkm'  => $durJkm,
            'sumber_dana' => $sumberDana,
            'skpd_id'     => $skpdId,
        ];
    }
}

