<?php

namespace App\Models;

use CodeIgniter\Model;

class PerencanaanAnggaranModel extends Model
{
    protected $table            = 'tb_perencanaan_anggaran';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'tahun_anggaran', 'judul', 'sumber_dana',
        'durasi_upah', 'durasi_bpjs', 'durasi_jkk', 'durasi_jkm',
        'durasi_custom_json',
        'total_pegawai', 'total_upah', 'total_bpjs', 'total_jkk', 'total_jkm',
        'grand_total', 'status', 'catatan', 'data_snapshot_json',
        'created_by', 'created_at', 'updated_at',
    ];

    /**
     * Pastikan tabel tb_perencanaan_anggaran sudah tersedia di database.
     */
    public function ensureTableExists(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS `tb_perencanaan_anggaran` (
          `id` INT NOT NULL AUTO_INCREMENT,
          `tahun_anggaran` INT NOT NULL,
          `judul` VARCHAR(255) NOT NULL,
          `sumber_dana` VARCHAR(255) NOT NULL DEFAULT 'PENDAPATAN ASLI DAERAH (PAD) / SISA DANA PEMBIAYAAN',
          `durasi_upah` INT NOT NULL DEFAULT 12,
          `durasi_bpjs` INT NOT NULL DEFAULT 12,
          `durasi_jkk` INT NOT NULL DEFAULT 12,
          `durasi_jkm` INT NOT NULL DEFAULT 12,
          `durasi_custom_json` TEXT DEFAULT NULL,
          `total_pegawai` INT NOT NULL DEFAULT 0,
          `total_upah` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
          `total_bpjs` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
          `total_jkk` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
          `total_jkm` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
          `grand_total` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
          `status` ENUM('draf','final') NOT NULL DEFAULT 'draf',
          `catatan` TEXT DEFAULT NULL,
          `data_snapshot_json` LONGTEXT DEFAULT NULL,
          `created_by` INT DEFAULT NULL,
          `created_at` DATETIME DEFAULT NULL,
          `updated_at` DATETIME DEFAULT NULL,
          PRIMARY KEY (`id`),
          KEY `idx_tahun` (`tahun_anggaran`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        $this->db->query($sql);
    }

    /**
     * Definisi 7 Rumpun Akun RKA SIPD-RI Belanja Barang & Jasa (Akun 5.1.02.02.0002.xxxxx)
     */
    public function getClusters(): array
    {
        return [
            'guru' => [
                'key'         => 'guru',
                'label'       => 'Jabatan Guru',
                'tag'         => 'Belanja Iuran Jaminan Sosial & Upah PPPK Paruh Waktu pada Jabatan Guru',
                'kode_upah'   => '5.1.02.02.0002.00008',
                'kode_bpjs'   => '5.1.02.02.0002.00014',
                'kode_jkk'    => '5.1.02.02.0002.00022',
                'kode_jkm'    => '5.1.02.02.0002.00030',
                'sub_bpjs'    => 'BPJS KESEHATAN GURU',
                'sub_jkk'     => 'JKK GURU',
                'sub_jkm'     => 'JKM GURU',
                'sub_upah'    => 'Jasa Tenaga Guru PPPK Paruh Waktu',
                'default_bpjs_bln' => 12,
                'default_jkk_bln'  => 12,
                'default_jkm_bln'  => 12,
                'default_upah_bln' => 12,
            ],
            'nakes' => [
                'key'         => 'nakes',
                'label'       => 'Jabatan Tenaga Kesehatan',
                'tag'         => 'Belanja Iuran Jaminan Sosial & Upah PPPK Paruh Waktu pada Jabatan Tenaga Kesehatan',
                'kode_upah'   => '5.1.02.02.0002.00009',
                'kode_bpjs'   => '5.1.02.02.0002.00016',
                'kode_jkk'    => '5.1.02.02.0002.00024',
                'kode_jkm'    => '5.1.02.02.0002.00032',
                'sub_bpjs'    => 'BPJS KESEHATAN TENAGA KESEHATAN',
                'sub_jkk'     => 'JKK Tenaga Kesehatan',
                'sub_jkm'     => 'JKM Tenaga Kesehatan',
                'sub_upah'    => 'Jasa Tenaga Kesehatan PPPK Paruh Waktu',
                'default_bpjs_bln' => 12,
                'default_jkk_bln'  => 12,
                'default_jkm_bln'  => 12,
                'default_upah_bln' => 12,
            ],
            'pengelola_umum' => [
                'key'         => 'pengelola_umum',
                'label'       => 'Jabatan Pengelola Umum Operasional',
                'tag'         => 'Belanja Iuran Jaminan Sosial & Upah PPPK Paruh Waktu pada Jabatan Pengelola Umum Operasional',
                'kode_upah'   => '5.1.02.02.0002.00010',
                'kode_bpjs'   => '5.1.02.02.0002.00018',
                'kode_jkk'    => '5.1.02.02.0002.00026',
                'kode_jkm'    => '5.1.02.02.0002.00034',
                'sub_bpjs'    => 'BPJS Kesehatan Pengelola Umum Operasional',
                'sub_jkk'     => 'JKK Pengelola Umum Operasional',
                'sub_jkm'     => 'JKM Pengelola Umum Operasional',
                'sub_upah'    => 'Jasa Pengelola Umum Operasional PPPK Paruh Waktu',
                'default_bpjs_bln' => 12,
                'default_jkk_bln'  => 12,
                'default_jkm_bln'  => 12,
                'default_upah_bln' => 12,
            ],
            'operator_layanan' => [
                'key'         => 'operator_layanan',
                'label'       => 'Jabatan Operator Layanan Operasional',
                'tag'         => 'Belanja Iuran Jaminan Sosial & Upah PPPK Paruh Waktu pada Jabatan Operator Layanan Operasional',
                'kode_upah'   => '5.1.02.02.0002.00011',
                'kode_bpjs'   => '5.1.02.02.0002.00019',
                'kode_jkk'    => '5.1.02.02.0002.00027',
                'kode_jkm'    => '5.1.02.02.0002.00035',
                'sub_bpjs'    => 'BPJS kesehatan Operator Layanan Operasional',
                'sub_jkk'     => 'JKK Operator Layanan Operasional',
                'sub_jkm'     => 'JKM Operator Layanan Operasional',
                'sub_upah'    => 'Jasa Operator Layanan Operasional PPPK Paruh Waktu',
                'default_bpjs_bln' => 12,
                'default_jkk_bln'  => 12,
                'default_jkm_bln'  => 12,
                'default_upah_bln' => 12,
            ],
            'pengelola_layanan' => [
                'key'         => 'pengelola_layanan',
                'label'       => 'Jabatan Pengelola Layanan Operasional',
                'tag'         => 'Belanja Iuran Jaminan Sosial & Upah PPPK Paruh Waktu pada Jabatan Pengelola Layanan Operasional',
                'kode_upah'   => '5.1.02.02.0002.00012',
                'kode_bpjs'   => '5.1.02.02.0002.00020',
                'kode_jkk'    => '5.1.02.02.0002.00028',
                'kode_jkm'    => '5.1.02.02.0002.00036',
                'sub_bpjs'    => 'BPJS Kesehatan Pengelola Layanan Operasional',
                'sub_jkk'     => 'JKK Pengelola Layanan Operasional',
                'sub_jkm'     => 'JKM Pengelola Layanan Operasional',
                'sub_upah'    => 'Jasa Pengelola Layanan Operasional PPPK Paruh Waktu',
                'default_bpjs_bln' => 12,
                'default_jkk_bln'  => 12,
                'default_jkm_bln'  => 12,
                'default_upah_bln' => 12,
            ],
            'penata_layanan' => [
                'key'         => 'penata_layanan',
                'label'       => 'Jabatan Penata Layanan Operasional',
                'tag'         => 'Belanja Iuran Jaminan Sosial & Upah PPPK Paruh Waktu pada Jabatan Penata Layanan Operasional',
                'kode_upah'   => '5.1.02.02.0002.00013',
                'kode_bpjs'   => '5.1.02.02.0002.00021',
                'kode_jkk'    => '5.1.02.02.0002.00029',
                'kode_jkm'    => '5.1.02.02.0002.00037',
                'sub_bpjs'    => 'BPJS Kesehatan Penata Layanan Operasional',
                'sub_jkk'     => 'JKK Penata Layanan Operasional',
                'sub_jkm'     => 'JKM Penata Layanan Operasional',
                'sub_upah'    => 'Jasa Penata Layanan Operasional PPPK Paruh Waktu',
                'default_bpjs_bln' => 12,
                'default_jkk_bln'  => 12,
                'default_jkm_bln'  => 12,
                'default_upah_bln' => 12,
            ],
            'petugas_lainnya' => [
                'key'         => 'petugas_lainnya',
                'label'       => 'Jabatan Petugas Layanan Operasional / Non ASN',
                'tag'         => 'Petugas Layanan Operasional',
                'kode_upah'   => '5.1.02.02.0002.00002',
                'kode_bpjs'   => '5.1.02.02.0002.00015',
                'kode_jkk'    => '5.1.02.02.0002.00023',
                'kode_jkm'    => '5.1.02.02.0002.00007', // Sesuai baris 1 screenshot RKA
                'sub_bpjs'    => 'BPJS KESEHATAN NON ASN',
                'sub_jkk'     => 'JKK NON ASN',
                'sub_jkm'     => 'JKM NON ASN',
                'sub_upah'    => 'Beban Upah Petugas Layanan Operasional',
                'default_bpjs_bln' => 12,
                'default_jkk_bln'  => 12,
                'default_jkm_bln'  => 12,
                'default_upah_bln' => 12,
            ],
        ];
    }

    /**
     * Klasifikasikan teks nama jabatan ke salah satu rumpun cluster RKA SIPD.
     */
    public function classifyJabatan(string $jabatan): string
    {
        $uj = strtoupper(trim($jabatan));

        // 1. Guru
        if (str_contains($uj, 'GURU')) {
            return 'guru';
        }

        // 2. Tenaga Kesehatan
        $nakesTerms = [
            'DOKTER', 'PERAWAT', 'BIDAN', 'NUTRISIONIS', 'APOTEKER', 'FARMASI',
            'ADMINISTRATOR KESEHATAN', 'SANITARIAN', 'SANITASI', 'LABORATORIUM KESEHATAN',
            'PEREKAM MEDIS', 'FISIOTERAPIS', 'KESEHATAN', 'MEDIK', 'EPIDEMIOLOG',
            'RADIOGRAFER', 'REFRAKSIONIS', 'TERAPIS GIGI', 'PSIKOLOG KLINIS'
        ];
        foreach ($nakesTerms as $term) {
            if (str_contains($uj, $term)) {
                return 'nakes';
            }
        }

        // 3. Pengelola Umum Operasional
        if (str_contains($uj, 'PENGELOLA UMUM OPERASIONAL') || str_contains($uj, 'PENGELOLA UMUM')) {
            return 'pengelola_umum';
        }

        // 4. Operator Layanan Operasional
        if (str_contains($uj, 'OPERATOR LAYANAN OPERASIONAL') || str_contains($uj, 'OPERATOR LAYANAN')) {
            return 'operator_layanan';
        }

        // 5. Pengelola Layanan Operasional
        if (str_contains($uj, 'PENGELOLA LAYANAN OPERASIONAL') || str_contains($uj, 'PENGELOLA LAYANAN')) {
            return 'pengelola_layanan';
        }

        // 6. Penata Layanan Operasional
        if (str_contains($uj, 'PENATA LAYANAN OPERASIONAL') || str_contains($uj, 'PENATA LAYANAN')) {
            return 'penata_layanan';
        }

        // 7. Default Petugas Layanan Operasional / Non-ASN
        return 'petugas_lainnya';
    }

    /**
     * Hitung kalkulasi perencanaan anggaran belanja secara instan berbasis data riil database.
     *
     * @param int   $year     Tahun Anggaran
     * @param array $options  [durasi_upah, durasi_bpjs, durasi_jkk, durasi_jkm, sumber_dana, custom_months]
     * @param int|null $skpdId Filter SKPD jika ada
     * @return array
     */
    public function calculateSimulation(int $year, array $options = [], ?int $skpdId = null): array
    {
        $this->ensureTableExists();

        $clusters = $this->getClusters();

        $defUpahBln = (int) ($options['durasi_upah'] ?? 12);
        $defBpjsBln = (int) ($options['durasi_bpjs'] ?? 12);
        $defJkkBln  = (int) ($options['durasi_jkk'] ?? 12);
        $defJkmBln    = (int) ($options['durasi_jkm'] ?? 12);
        $detailLimit  = array_key_exists('detail_limit', $options) ? (int) $options['detail_limit'] : 150;
        $sumberDana   = trim((string) ($options['sumber_dana'] ?? 'SEMUA'));
        if ($sumberDana === '' || $sumberDana === 'PENDAPATAN ASLI DAERAH (PAD) / SISA DANA PEMBIAYAAN') {
            $sumberDana = 'SEMUA';
        }

        $labelSumberDana = match (strtoupper($sumberDana)) {
            'APBD'  => 'APBD (Anggaran Pendapatan dan Belanja Daerah)',
            'BLUD'  => 'BLUD (Badan Layanan Umum Daerah)',
            default => 'SEMUA (Gabungan APBD & BLUD)',
        };

        $customJson = $options['durasi_custom_json'] ?? null;
        $customMap  = [];
        if (! empty($customJson)) {
            $customMap = is_array($customJson) ? $customJson : (json_decode($customJson, true) ?: []);
        }

        // Tarik data pegawai aktif dari pegawai_pw
        $builder = $this->db->table('pegawai_pw p')
            ->select('p.id, p.nama, p.nip, p.nik, p.jabatan, p.gapok, p.tunjangan, p.idskpd, p.sumber_dana, s.nama_skpd, s.kode_skpd')
            ->join('skpd s', 's.id_skpd = p.idskpd', 'left')
            ->where("(p.status_aktif = 'Aktif' OR p.status_aktif IS NULL)");

        if ($skpdId && $skpdId > 0) {
            $builder->where('p.idskpd', $skpdId);
        }

        if (in_array(strtoupper($sumberDana), ['APBD', 'BLUD'], true)) {
            $builder->where('p.sumber_dana', strtoupper($sumberDana));
        }

        $pegawaiList = $builder->orderBy('p.jabatan', 'ASC')
                               ->orderBy('p.nama', 'ASC')
                               ->get()
                               ->getResultArray();

        // Siapkan wadah agregasi per Rumpun Cluster SIPD (Default Standar 12 Bulan)
        $rekapRumpun = [];
        foreach ($clusters as $cKey => $cDef) {
            $upahBln = isset($customMap[$cKey]['upah']) ? (int) $customMap[$cKey]['upah'] : $defUpahBln;
            $bpjsBln = isset($customMap[$cKey]['bpjs']) ? (int) $customMap[$cKey]['bpjs'] : $defBpjsBln;
            $jkkBln  = isset($customMap[$cKey]['jkk'])  ? (int) $customMap[$cKey]['jkk']  : $defJkkBln;
            $jkmBln  = isset($customMap[$cKey]['jkm'])  ? (int) $customMap[$cKey]['jkm']  : $defJkmBln;

            $rekapRumpun[$cKey] = [
                'cluster_key'   => $cKey,
                'label'         => $cDef['label'],
                'tag'           => $cDef['tag'],
                'sumber_dana'   => $labelSumberDana,
                'kode_upah'     => $cDef['kode_upah'],
                'kode_bpjs'     => $cDef['kode_bpjs'],
                'kode_jkk'      => $cDef['kode_jkk'],
                'kode_jkm'      => $cDef['kode_jkm'],
                'sub_upah'      => $cDef['sub_upah'],
                'sub_bpjs'      => $cDef['sub_bpjs'],
                'sub_jkk'       => $cDef['sub_jkk'],
                'sub_jkm'       => $cDef['sub_jkm'],
                'durasi_upah'   => $upahBln,
                'durasi_bpjs'   => $bpjsBln,
                'durasi_jkk'    => $jkkBln,
                'durasi_jkm'    => $jkmBln,
                'count'         => 0,
                'tot_gapok_bln' => 0.0,
                'tot_tunj_bln'  => 0.0,
                'tot_bruto_bln' => 0.0,
                'tot_bpjs_bln'  => 0.0,
                'tot_jkk_bln'   => 0.0,
                'tot_jkm_bln'   => 0.0,
                // Total setahun sesuai perkalian koefisien bulan
                'anggaran_upah' => 0.0,
                'anggaran_bpjs' => 0.0,
                'anggaran_jkk'  => 0.0,
                'anggaran_jkm'  => 0.0,
                'total_anggaran'=> 0.0,
                'min_bruto'     => PHP_FLOAT_MAX,
                'max_bruto'     => 0.0,
                'jabatan_breakdown' => [],
            ];
        }

        // Wadah Agregasi per Jabatan Spesifik
        $rekapJabatanSpesifik = [];

        // Wadah Agregasi per SKPD
        $rekapSkpd = [];

        // Rincian Pegawai Ringkas (By Name)
        $detailPegawai = [];

        $totJiwa     = 0;
        $totUpahTh   = 0.0;
        $totBpjsTh   = 0.0;
        $totJkkTh    = 0.0;
        $totJkmTh    = 0.0;
        $totGrand    = 0.0;
        $totGajiBln  = 0.0;
        $totGapokBln = 0.0;
        $totTunjBln  = 0.0;

        foreach ($pegawaiList as $p) {
            $rawJab = trim((string) ($p['jabatan'] ?: 'Petugas Layanan Operasional'));
            $cKey   = $this->classifyJabatan($rawJab);

            $gp = (float) $p['gapok'];
            $tj = (float) ($p['tunjangan'] ?? 0);
            $br = $gp + $tj;

            // BPJS 4% Pemda = 4 x IWP 1% pegawai (mengikuti referensi UMR & plafon BPJS aktif)
            $bpjs4_bln = \App\Libraries\TaxCalculator::calculateBpjs4Percent($br);
            // JKK Pemda (mengikuti tarif aktif di Settings, default 0.24%)
            $jkk_bln   = \App\Libraries\TaxCalculator::calculateJkk($gp);
            // JKM Pemda (mengikuti tarif aktif di Settings, default 0.72%)
            $jkm_bln   = \App\Libraries\TaxCalculator::calculateJkm($gp);

            // Koefisien bulan untuk rumpun ini
            $bUpah = $rekapRumpun[$cKey]['durasi_upah'];
            $bBpjs = $rekapRumpun[$cKey]['durasi_bpjs'];
            $bJkk  = $rekapRumpun[$cKey]['durasi_jkk'];
            $bJkm  = $rekapRumpun[$cKey]['durasi_jkm'];

            $upahTh = $br * $bUpah;
            $bpjsTh = $bpjs4_bln * $bBpjs;
            $jkkTh  = $jkk_bln * $bJkk;
            $jkmTh  = $jkm_bln * $bJkm;
            $totTh  = $upahTh + $bpjsTh + $jkkTh + $jkmTh;

            $totJiwa++;
            $totUpahTh   += $upahTh;
            $totBpjsTh   += $bpjsTh;
            $totJkkTh    += $jkkTh;
            $totJkmTh    += $jkmTh;
            $totGrand    += $totTh;
            $totGajiBln  += $br;
            $totGapokBln += $gp;
            $totTunjBln  += $tj;

            // 1. Akumulasi ke Rumpun Cluster SIPD
            $rekapRumpun[$cKey]['count']++;
            $rekapRumpun[$cKey]['tot_gapok_bln'] += $gp;
            $rekapRumpun[$cKey]['tot_tunj_bln']  += $tj;
            $rekapRumpun[$cKey]['tot_bruto_bln'] += $br;
            $rekapRumpun[$cKey]['tot_bpjs_bln']  += $bpjs4_bln;
            $rekapRumpun[$cKey]['tot_jkk_bln']   += $jkk_bln;
            $rekapRumpun[$cKey]['tot_jkm_bln']   += $jkm_bln;

            $rekapRumpun[$cKey]['anggaran_upah'] += $upahTh;
            $rekapRumpun[$cKey]['anggaran_bpjs'] += $bpjsTh;
            $rekapRumpun[$cKey]['anggaran_jkk']  += $jkkTh;
            $rekapRumpun[$cKey]['anggaran_jkm']  += $jkmTh;
            $rekapRumpun[$cKey]['total_anggaran']+= $totTh;

            if ($br < $rekapRumpun[$cKey]['min_bruto']) {
                $rekapRumpun[$cKey]['min_bruto'] = $br;
            }
            if ($br > $rekapRumpun[$cKey]['max_bruto']) {
                $rekapRumpun[$cKey]['max_bruto'] = $br;
            }

            // Catat komposisi jabatan riil di dalam rumpun
            $rekapRumpun[$cKey]['jabatan_breakdown'][$rawJab] = ($rekapRumpun[$cKey]['jabatan_breakdown'][$rawJab] ?? 0) + 1;

            // 2. Akumulasi per Jabatan Spesifik
            if (! isset($rekapJabatanSpesifik[$rawJab])) {
                $rekapJabatanSpesifik[$rawJab] = [
                    'jabatan'       => $rawJab,
                    'cluster_key'   => $cKey,
                    'count'         => 0,
                    'avg_bruto'     => 0.0,
                    'tot_bruto_bln' => 0.0,
                    'min_bruto'     => PHP_FLOAT_MAX,
                    'max_bruto'     => 0.0,
                    'anggaran_upah' => 0.0,
                    'anggaran_bpjs' => 0.0,
                    'anggaran_jkk'  => 0.0,
                    'anggaran_jkm'  => 0.0,
                    'total_anggaran'=> 0.0,
                    'gaji_12bln'    => 0.0,
                    'gaji_13bln'    => 0.0,
                    'gaji_14bln'    => 0.0,
                ];
            }
            $rekapJabatanSpesifik[$rawJab]['count']++;
            $rekapJabatanSpesifik[$rawJab]['tot_bruto_bln'] += $br;
            $rekapJabatanSpesifik[$rawJab]['anggaran_upah'] += $upahTh;
            $rekapJabatanSpesifik[$rawJab]['anggaran_bpjs'] += $bpjsTh;
            $rekapJabatanSpesifik[$rawJab]['anggaran_jkk']  += $jkkTh;
            $rekapJabatanSpesifik[$rawJab]['anggaran_jkm']  += $jkmTh;
            $rekapJabatanSpesifik[$rawJab]['total_anggaran']+= $totTh;
            if ($br < $rekapJabatanSpesifik[$rawJab]['min_bruto']) {
                $rekapJabatanSpesifik[$rawJab]['min_bruto'] = $br;
            }
            if ($br > $rekapJabatanSpesifik[$rawJab]['max_bruto']) {
                $rekapJabatanSpesifik[$rawJab]['max_bruto'] = $br;
            }

            // 3. Akumulasi per SKPD
            $sid = (int) ($p['idskpd'] ?? 0);
            $ks  = (string) ($p['kode_skpd'] ?: '-');
            $ns  = (string) ($p['nama_skpd'] ?: 'SKPD Belum Ditentukan');

            if (! isset($rekapSkpd[$sid])) {
                $rekapSkpd[$sid] = [
                    'skpd_id'       => $sid,
                    'kode_skpd'     => $ks,
                    'nama_skpd'     => $ns,
                    'count'         => 0,
                    'anggaran_upah' => 0.0,
                    'anggaran_bpjs' => 0.0,
                    'anggaran_jkk'  => 0.0,
                    'anggaran_jkm'  => 0.0,
                    'total_anggaran'=> 0.0,
                ];
            }
            $rekapSkpd[$sid]['count']++;
            $rekapSkpd[$sid]['anggaran_upah'] += $upahTh;
            $rekapSkpd[$sid]['anggaran_bpjs'] += $bpjsTh;
            $rekapSkpd[$sid]['anggaran_jkk']  += $jkkTh;
            $rekapSkpd[$sid]['anggaran_jkm']  += $jkmTh;
            $rekapSkpd[$sid]['total_anggaran']+= $totTh;

            // 4. Detail Pegawai Ringkas (By Name — 150 baris untuk pratinjau cepat tab, atau 0 = semua untuk ekspor CSV)
            if ($detailLimit <= 0 || count($detailPegawai) < $detailLimit) {
                $detailPegawai[] = [
                    'id'            => (int) $p['id'],
                    'nama'          => $p['nama'],
                    'nip'           => $p['nip'],
                    'jabatan'       => $rawJab,
                    'cluster_label' => $rekapRumpun[$cKey]['label'],
                    'kode_skpd'     => $ks,
                    'skpd'          => $ns,
                    'sumber_dana'   => strtoupper(trim((string) ($p['sumber_dana'] ?? 'APBD')) ?: 'APBD'),
                    'bruto_bln'     => $br,
                    'bpjs_bln'      => $bpjs4_bln,
                    'jkk_bln'       => $jkk_bln,
                    'jkm_bln'       => $jkm_bln,
                    'upah_thn'      => $upahTh,
                    'bpjs_thn'      => $bpjsTh,
                    'jkk_thn'       => $jkkTh,
                    'jkm_thn'       => $jkmTh,
                    'total_setahun' => $totTh,
                ];
            }
        }

        // Hitung rata-rata dan spesifikasi range gaji untuk rumpun
        foreach ($rekapRumpun as $k => &$r) {
            if (! empty($r['jabatan_breakdown'])) {
                arsort($r['jabatan_breakdown']);
            }
            $r['tot_gaji_bln'] = $r['tot_bruto_bln'];
            $r['gaji_12bln']   = $r['tot_bruto_bln'] * 12;
            $r['gaji_13bln']   = $r['tot_bruto_bln'] * 13;
            $r['gaji_14bln']   = $r['tot_bruto_bln'] * 14;

            if ($r['count'] > 0) {
                $r['avg_bruto_bln'] = round($r['tot_bruto_bln'] / $r['count']);
                $r['avg_bpjs_bln']  = round($r['tot_bpjs_bln'] / $r['count']);
                $r['avg_jkk_bln']   = round($r['tot_jkk_bln'] / $r['count']);
                $r['avg_jkm_bln']   = round($r['tot_jkm_bln'] / $r['count']);
                $r['spesifikasi_upah'] = sprintf('Nilai Upah Rp %s - Rp %s', number_format($r['min_bruto'], 0, ',', '.'), number_format($r['max_bruto'], 0, ',', '.'));
            } else {
                $r['avg_bruto_bln'] = 0.0;
                $r['avg_bpjs_bln']  = 0.0;
                $r['avg_jkk_bln']   = 0.0;
                $r['avg_jkm_bln']   = 0.0;
                $r['spesifikasi_upah'] = 'Nilai Upah Rp 3.000.000 - Rp 4.999.000';
            }
        }
        unset($r);

        // Perhitungan rata-rata dan proyeksi gaji untuk rekap jabatan spesifik
        foreach ($rekapJabatanSpesifik as &$rj) {
            $rj['avg_bruto']  = $rj['count'] > 0 ? round($rj['tot_bruto_bln'] / $rj['count']) : 0;
            $rj['gaji_12bln'] = $rj['tot_bruto_bln'] * 12;
            $rj['gaji_13bln'] = $rj['tot_bruto_bln'] * 13;
            $rj['gaji_14bln'] = $rj['tot_bruto_bln'] * 14;
        }
        unset($rj);

        // Sorting
        ksort($rekapJabatanSpesifik);
        uasort($rekapSkpd, fn ($a, $b) => strcmp($a['kode_skpd'], $b['kode_skpd']));

        // Bangun Hierarchical Tree Gaji per SKPD Induk & Turunannya (DPA SKPD)
        $allSkpdRows = $this->db->table('skpd')
            ->select('id_skpd, kode_skpd, nama_skpd, is_skpd')
            ->orderBy('kode_skpd', 'ASC')
            ->get()
            ->getResultArray();

        // Hitung total pegawai, gaji, dan rincian jabatan per id_skpd dari pegawaiList
        $skpdStats = [];
        foreach ($pegawaiList as $p) {
            $sid = (int) ($p['idskpd'] ?? 0);
            if ($sid <= 0) {
                continue;
            }
            $rawJab = trim((string) ($p['jabatan'] ?: 'Petugas Layanan Operasional'));
            $cKey   = $this->classifyJabatan($rawJab);
            $br     = (float) $p['gapok'] + (float) ($p['tunjangan'] ?? 0);

            if (! isset($skpdStats[$sid])) {
                $skpdStats[$sid] = [
                    'count'    => 0,
                    'gaji_bln' => 0.0,
                    'jabatan'  => [],
                ];
            }
            $skpdStats[$sid]['count']++;
            $skpdStats[$sid]['gaji_bln'] += $br;

            if (! isset($skpdStats[$sid]['jabatan'][$rawJab])) {
                $skpdStats[$sid]['jabatan'][$rawJab] = [
                    'nama_jabatan' => $rawJab,
                    'cluster_key'  => $cKey,
                    'count'        => 0,
                    'gaji_bln'     => 0.0,
                    'gaji_12bln'   => 0.0,
                    'gaji_13bln'   => 0.0,
                    'gaji_14bln'   => 0.0,
                ];
            }
            $skpdStats[$sid]['jabatan'][$rawJab]['count']++;
            $skpdStats[$sid]['jabatan'][$rawJab]['gaji_bln']   += $br;
            $skpdStats[$sid]['jabatan'][$rawJab]['gaji_12bln'] += $br * 12;
            $skpdStats[$sid]['jabatan'][$rawJab]['gaji_13bln'] += $br * 13;
            $skpdStats[$sid]['jabatan'][$rawJab]['gaji_14bln'] += $br * 14;
        }

        // Urutkan jabatan per SKPD berdasarkan jumlah jiwa terbanyak
        foreach ($skpdStats as &$ss) {
            uasort($ss['jabatan'], fn ($a, $b) => $b['count'] <=> $a['count'] ?: strcmp($a['nama_jabatan'], $b['nama_jabatan']));
            $ss['jabatan'] = array_values($ss['jabatan']);
        }
        unset($ss);

        // Kelompokkan SKPD berdasarkan prefix 7-segment induk
        $treeMap = [];
        foreach ($allSkpdRows as $s) {
            $sid     = (int) $s['id_skpd'];
            $kode    = trim((string) $s['kode_skpd']);
            $prefix  = SkpdModel::extractParentPrefix($kode);
            $suffix  = SkpdModel::extractUnitSuffix($kode);
            $isInduk = ((int) $s['is_skpd'] === 1 || $suffix === '0000');

            $cnt     = $skpdStats[$sid]['count'] ?? 0;
            $gaji    = $skpdStats[$sid]['gaji_bln'] ?? 0.0;
            $jabatan = $skpdStats[$sid]['jabatan'] ?? [];

            $unitItem = [
                'id_skpd'    => $sid,
                'kode_skpd'  => $kode,
                'nama_skpd'  => $s['nama_skpd'],
                'is_skpd'    => (int) $s['is_skpd'],
                'unit_label' => SkpdModel::detectUnitLabel($s['nama_skpd'], (int) $s['is_skpd']),
                'count'      => $cnt,
                'gaji_bln'   => $gaji,
                'gaji_12bln' => $gaji * 12,
                'gaji_13bln' => $gaji * 13,
                'gaji_14bln' => $gaji * 14,
                'prefix'     => $prefix,
                'suffix'     => $suffix,
                'jabatan'    => $jabatan,
            ];

            if (! isset($treeMap[$prefix])) {
                $treeMap[$prefix] = [
                    'prefix'   => $prefix,
                    'induk'    => null,
                    'children' => [],
                ];
            }

            if ($isInduk) {
                $treeMap[$prefix]['induk'] = $unitItem;
            } else {
                $treeMap[$prefix]['children'][] = $unitItem;
            }
        }

        // Susun daftar cabang SKPD dengan rollup pegawai, gaji, dan rincian jabatan
        $gajiSkpdTree       = [];
        $totActiveSkpdCount = 0;

        foreach ($treeMap as $prefix => $node) {
            $induk    = $node['induk'];
            $children = $node['children'];

            // Filter sub-unit yang memiliki pegawai
            $activeKids = [];
            foreach ($children as $c) {
                if ($c['count'] > 0) {
                    $activeKids[] = $c;
                    $totActiveSkpdCount++;
                }
            }

            $indukCount = $induk ? (int) $induk['count'] : 0;
            $indukGaji  = $induk ? (float) $induk['gaji_bln'] : 0.0;
            if ($indukCount > 0) {
                $totActiveSkpdCount++;
            }

            $childCount = array_sum(array_column($activeKids, 'count'));
            $childGaji  = array_sum(array_column($activeKids, 'gaji_bln'));

            $rollupCount = $indukCount + $childCount;
            $rollupGaji  = $indukGaji + $childGaji;

            // Hanya sertakan cabang yang memiliki pegawai aktif
            if ($rollupCount === 0) {
                continue;
            }

            $hasChildren = count($activeKids) > 0;

            // Hitung agregasi rollup_jabatan untuk seluruh cabang (induk + semua sub-unit)
            $rollupJabMap = [];
            if ($induk && ! empty($induk['jabatan'])) {
                foreach ($induk['jabatan'] as $j) {
                    $nj = $j['nama_jabatan'];
                    if (! isset($rollupJabMap[$nj])) {
                        $rollupJabMap[$nj] = $j;
                    } else {
                        $rollupJabMap[$nj]['count']      += $j['count'];
                        $rollupJabMap[$nj]['gaji_bln']   += $j['gaji_bln'];
                        $rollupJabMap[$nj]['gaji_12bln'] += $j['gaji_12bln'];
                        $rollupJabMap[$nj]['gaji_13bln'] += $j['gaji_13bln'];
                        $rollupJabMap[$nj]['gaji_14bln'] += $j['gaji_14bln'];
                    }
                }
            }
            foreach ($activeKids as $k) {
                if (! empty($k['jabatan'])) {
                    foreach ($k['jabatan'] as $j) {
                        $nj = $j['nama_jabatan'];
                        if (! isset($rollupJabMap[$nj])) {
                            $rollupJabMap[$nj] = $j;
                        } else {
                            $rollupJabMap[$nj]['count']      += $j['count'];
                            $rollupJabMap[$nj]['gaji_bln']   += $j['gaji_bln'];
                            $rollupJabMap[$nj]['gaji_12bln'] += $j['gaji_12bln'];
                            $rollupJabMap[$nj]['gaji_13bln'] += $j['gaji_13bln'];
                            $rollupJabMap[$nj]['gaji_14bln'] += $j['gaji_14bln'];
                        }
                    }
                }
            }
            uasort($rollupJabMap, fn ($a, $b) => $b['count'] <=> $a['count'] ?: strcmp($a['nama_jabatan'], $b['nama_jabatan']));
            $rollupJabatan = array_values($rollupJabMap);

            // Jika ada filter skpdId tertentu, saring hanya cabang / unit terkait
            if ($skpdId && $skpdId > 0) {
                $isMatch = ($induk && $induk['id_skpd'] === $skpdId);
                if (! $isMatch) {
                    foreach ($activeKids as $k) {
                        if ($k['id_skpd'] === $skpdId) {
                            $isMatch = true;
                            break;
                        }
                    }
                }
                if (! $isMatch) {
                    continue;
                }
            }

            $gajiSkpdTree[] = [
                'prefix'          => $prefix,
                'id_skpd'         => $induk ? $induk['id_skpd'] : ($activeKids[0]['id_skpd'] ?? 0),
                'kode_skpd'       => $induk ? $induk['kode_skpd'] : ($prefix . '.0000'),
                'nama_skpd'       => $induk ? $induk['nama_skpd'] : ($activeKids[0]['nama_skpd'] ?? 'SKPD Induk'),
                'unit_label'      => $induk ? $induk['unit_label'] : 'SKPD Induk',
                'has_children'    => $hasChildren,
                'child_count'     => count($activeKids),
                'induk_item'      => $indukCount > 0 ? $induk : null,
                'rollup_count'    => $rollupCount,
                'rollup_gaji_bln' => $rollupGaji,
                'rollup_gaji_12'  => $rollupGaji * 12,
                'rollup_gaji_13'  => $rollupGaji * 13,
                'rollup_gaji_14'  => $rollupGaji * 14,
                'children'        => $activeKids,
                'rollup_jabatan'  => $rollupJabatan,
            ];
        }

        // Urutkan pohon cabang berdasarkan kode_skpd
        usort($gajiSkpdTree, fn ($a, $b) => strcmp($a['kode_skpd'], $b['kode_skpd']));

        return [
            'tahun_anggaran' => $year,
            'sumber_dana'    => $sumberDana,
            'summary'        => [
                'total_pegawai'       => $totJiwa,
                'total_gaji_bln'      => $totGajiBln,
                'total_gapok_bln'     => $totGapokBln,
                'total_tunj_bln'      => $totTunjBln,
                'total_gaji_12bln'    => $totGajiBln * 12,
                'total_gaji_13bln'    => $totGajiBln * 13,
                'total_gaji_14bln'    => $totGajiBln * 14,
                'total_upah'          => $totUpahTh,
                'total_bpjs'          => $totBpjsTh,
                'total_jkk'           => $totJkkTh,
                'total_jkm'           => $totJkmTh,
                'grand_total'         => $totGrand,
                'total_skpd'          => count($rekapSkpd),
                'total_jabatan'       => count($rekapJabatanSpesifik),
                // Pemisahan Pagu APBD (Dual Budgeting Segregation)
                'pagu_dpa_skpd_12bln' => $totGajiBln * 12,
                'pagu_dpa_skpd_13bln' => $totGajiBln * 13,
                'pagu_dpa_skpd_14bln' => $totGajiBln * 14,
                'pagu_dpa_ppkd_bpjs'  => $totBpjsTh,
                'pagu_dpa_ppkd_jkk'   => $totJkkTh,
                'pagu_dpa_ppkd_jkm'   => $totJkmTh,
                'pagu_dpa_ppkd_total' => $totBpjsTh + $totJkkTh + $totJkmTh,
                'total_skpd_branches' => count($gajiSkpdTree),
                'total_skpd_units'    => $totActiveSkpdCount,
            ],
            'rekapRumpun'          => array_values($rekapRumpun),
            'rekapJabatanSpesifik' => array_values($rekapJabatanSpesifik),
            'rekapSkpd'            => array_values($rekapSkpd),
            'gajiSkpdTree'         => $gajiSkpdTree,
            'detailPegawai'        => $detailPegawai,
            'total_pegawai_count'  => count($pegawaiList),
        ];
    }

    /**
     * Simpan skenario perencanaan anggaran (Draf / Final).
     */
    public function saveScenario(array $payload): int
    {
        $this->ensureTableExists();

        $data = [
            'tahun_anggaran'     => (int) ($payload['tahun_anggaran'] ?? date('Y')),
            'judul'              => trim((string) ($payload['judul'] ?? 'Rencana Kebutuhan Belanja PPPK-PW')),
            'sumber_dana'        => trim((string) ($payload['sumber_dana'] ?? 'PENDAPATAN ASLI DAERAH (PAD) / SISA DANA PEMBIAYAAN')),
            'durasi_upah'        => (int) ($payload['durasi_upah'] ?? 12),
            'durasi_bpjs'        => (int) ($payload['durasi_bpjs'] ?? 12),
            'durasi_jkk'         => (int) ($payload['durasi_jkk'] ?? 12),
            'durasi_jkm'         => (int) ($payload['durasi_jkm'] ?? 12),
            'durasi_custom_json' => ! empty($payload['durasi_custom_json']) ? (is_array($payload['durasi_custom_json']) ? json_encode($payload['durasi_custom_json']) : $payload['durasi_custom_json']) : null,
            'total_pegawai'      => (int) ($payload['total_pegawai'] ?? 0),
            'total_upah'         => (float) ($payload['total_upah'] ?? 0),
            'total_bpjs'         => (float) ($payload['total_bpjs'] ?? 0),
            'total_jkk'          => (float) ($payload['total_jkk'] ?? 0),
            'total_jkm'          => (float) ($payload['total_jkm'] ?? 0),
            'grand_total'        => (float) ($payload['grand_total'] ?? 0),
            'status'             => in_array($payload['status'] ?? 'draf', ['draf', 'final'], true) ? $payload['status'] : 'draf',
            'catatan'            => trim((string) ($payload['catatan'] ?? '')),
            'data_snapshot_json' => ! empty($payload['data_snapshot_json']) ? (is_array($payload['data_snapshot_json']) ? json_encode($payload['data_snapshot_json']) : $payload['data_snapshot_json']) : null,
            'created_by'         => (int) ($payload['created_by'] ?? 1),
            'updated_at'         => date('Y-m-d H:i:s'),
        ];

        if (! empty($payload['id']) && (int) $payload['id'] > 0) {
            $id = (int) $payload['id'];
            $this->update($id, $data);
            return $id;
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        return (int) $this->insert($data);
    }
}

