<?php

namespace App\Models;

use CodeIgniter\Model;

class VerifikasiSp2dModel extends Model
{
    protected $table            = 'tb_verifikasi_sp2d';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'kategori',
        'is_external',
        'payment_type',
        'payment_id',
        'skpd_id',
        'nama_unit_custom',
        'year',
        'month',
        'sys_employees',
        'sys_bruto',
        'sys_iwp1',
        'sys_iwp8',
        'sys_pph',
        'sys_amount',
        'usulan_employees',
        'usulan_bruto',
        'usulan_iwp1',
        'usulan_iwp8',
        'usulan_pph',
        'usulan_amount',
        'is_match_system',
        'chk_daftar_dicetak',
        'chk_rekap_kwitansi',
        'chk_sptjm',
        'chk_rekening_valid',
        'chk_sesuai_sistem',
        'chk_berkas_diterima',
        'status_verifikasi',
        'tgl_terima_berkas',
        'tgl_verifikasi',
        'no_spp',
        'no_spm',
        'no_sp2d',
        'tgl_sp2d',
        'catatan',
        'verified_by',
        'verified_by_name',
        'created_at',
        'updated_at',
    ];

    private static bool $tableEnsured = false;

    /**
     * Pastikan tabel & kolom tambahan tb_verifikasi_sp2d tersedia di database.
     */
    public function ensureTable(): void
    {
        if (self::$tableEnsured) {
            return;
        }
        self::$tableEnsured = true;

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `tb_verifikasi_sp2d` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `kategori` VARCHAR(30) NOT NULL DEFAULT 'pppk_pw' COMMENT 'pppk_pw|pns|pppk_penuh|kd_wkd',
                `is_external` TINYINT(1) NOT NULL DEFAULT 0,
                `payment_type` VARCHAR(40) NOT NULL COMMENT 'gaji|susulan|thr|gaji13|ext_*',
                `payment_id` INT UNSIGNED NOT NULL,
                `skpd_id` INT UNSIGNED NOT NULL DEFAULT 0,
                `nama_unit_custom` VARCHAR(200) DEFAULT NULL,
                `year` SMALLINT UNSIGNED NOT NULL,
                `month` TINYINT UNSIGNED DEFAULT NULL,
                `sys_employees` INT UNSIGNED NOT NULL DEFAULT 0,
                `sys_bruto` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
                `sys_iwp1` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
                `sys_iwp8` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
                `sys_pph` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
                `sys_amount` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
                `usulan_employees` INT UNSIGNED DEFAULT NULL,
                `usulan_bruto` DECIMAL(18,2) DEFAULT NULL,
                `usulan_iwp1` DECIMAL(18,2) DEFAULT NULL,
                `usulan_iwp8` DECIMAL(18,2) DEFAULT NULL,
                `usulan_pph` DECIMAL(18,2) DEFAULT NULL,
                `usulan_amount` DECIMAL(18,2) DEFAULT NULL,
                `is_match_system` TINYINT(1) DEFAULT NULL,
                `chk_daftar_dicetak` TINYINT(1) NOT NULL DEFAULT 0,
                `chk_rekap_kwitansi` TINYINT(1) NOT NULL DEFAULT 0,
                `chk_sptjm` TINYINT(1) NOT NULL DEFAULT 0,
                `chk_rekening_valid` TINYINT(1) NOT NULL DEFAULT 0,
                `chk_sesuai_sistem` TINYINT(1) NOT NULL DEFAULT 0,
                `chk_berkas_diterima` TINYINT(1) NOT NULL DEFAULT 0,
                `status_verifikasi` VARCHAR(30) NOT NULL DEFAULT 'belum_dicek',
                `tgl_terima_berkas` DATE DEFAULT NULL,
                `tgl_verifikasi` DATETIME DEFAULT NULL,
                `no_spp` VARCHAR(100) DEFAULT NULL,
                `no_spm` VARCHAR(100) DEFAULT NULL,
                `no_sp2d` VARCHAR(100) DEFAULT NULL,
                `tgl_sp2d` DATE DEFAULT NULL,
                `catatan` TEXT DEFAULT NULL,
                `verified_by` INT UNSIGNED DEFAULT NULL,
                `verified_by_name` VARCHAR(120) DEFAULT NULL,
                `created_at` DATETIME DEFAULT NULL,
                `updated_at` DATETIME DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_verif_type_pid` (`payment_type`, `payment_id`),
                KEY `idx_verif_year_status` (`year`, `status_verifikasi`),
                KEY `idx_verif_kategori` (`kategori`),
                KEY `idx_verif_skpd` (`skpd_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Migrasi aman jika tabel sudah terbuat dari v2.29.0
        $extraCols = [
            'kategori'         => "ALTER TABLE `tb_verifikasi_sp2d` ADD COLUMN `kategori` VARCHAR(30) NOT NULL DEFAULT 'pppk_pw' AFTER `id`",
            'is_external'      => "ALTER TABLE `tb_verifikasi_sp2d` ADD COLUMN `is_external` TINYINT(1) NOT NULL DEFAULT 0 AFTER `kategori`",
            'nama_unit_custom' => "ALTER TABLE `tb_verifikasi_sp2d` ADD COLUMN `nama_unit_custom` VARCHAR(200) DEFAULT NULL AFTER `skpd_id`",
            'sys_bruto'        => "ALTER TABLE `tb_verifikasi_sp2d` ADD COLUMN `sys_bruto` DECIMAL(18,2) NOT NULL DEFAULT 0.00 AFTER `sys_employees`",
            'sys_iwp1'         => "ALTER TABLE `tb_verifikasi_sp2d` ADD COLUMN `sys_iwp1` DECIMAL(18,2) NOT NULL DEFAULT 0.00 AFTER `sys_bruto`",
            'sys_iwp8'         => "ALTER TABLE `tb_verifikasi_sp2d` ADD COLUMN `sys_iwp8` DECIMAL(18,2) NOT NULL DEFAULT 0.00 AFTER `sys_iwp1`",
            'sys_pph'          => "ALTER TABLE `tb_verifikasi_sp2d` ADD COLUMN `sys_pph` DECIMAL(18,2) NOT NULL DEFAULT 0.00 AFTER `sys_iwp8`",
            'usulan_bruto'     => "ALTER TABLE `tb_verifikasi_sp2d` ADD COLUMN `usulan_bruto` DECIMAL(18,2) DEFAULT NULL AFTER `usulan_employees`",
            'usulan_iwp1'      => "ALTER TABLE `tb_verifikasi_sp2d` ADD COLUMN `usulan_iwp1` DECIMAL(18,2) DEFAULT NULL AFTER `usulan_bruto`",
            'usulan_iwp8'      => "ALTER TABLE `tb_verifikasi_sp2d` ADD COLUMN `usulan_iwp8` DECIMAL(18,2) DEFAULT NULL AFTER `usulan_iwp1`",
            'usulan_pph'       => "ALTER TABLE `tb_verifikasi_sp2d` ADD COLUMN `usulan_pph` DECIMAL(18,2) DEFAULT NULL AFTER `usulan_iwp8`",
        ];

        foreach ($extraCols as $col => $alterSql) {
            if (! $this->db->fieldExists($col, 'tb_verifikasi_sp2d')) {
                $this->db->query($alterSql);
            }
        }

        try {
            $colInfo = $this->db->query("SHOW COLUMNS FROM `tb_verifikasi_sp2d` LIKE 'payment_type'")->getRowArray();
            if ($colInfo && stripos((string) ($colInfo['Type'] ?? ''), 'varchar(20)') !== false) {
                $this->db->query("ALTER TABLE `tb_verifikasi_sp2d` MODIFY COLUMN `payment_type` VARCHAR(40) NOT NULL");
            }
        } catch (\Throwable $e) {
            // Abaikan jika tipe sudah mencukupi
        }
    }

    /**
     * Daftar kategori pegawai/gaji pada monitoring SP2D.
     *
     * @return array<string, string>
     */
    public static function kategoriLabelMap(): array
    {
        return [
            'pppk_pw'    => 'PPPK Paruh Waktu',
            'pns'        => 'PNS',
            'pppk_penuh' => 'PPPK Penuh Waktu',
            'kd_wkd'     => 'KD & WKD',
            'tpp_pns'    => 'TPP PNS',
            'tpp_pppk'   => 'TPP PPPK',
        ];
    }

    /**
     * Apakah kategori termasuk modul TPP (Tambahan Penghasilan Pegawai).
     */
    public static function isTppKategori(string $kategori): bool
    {
        return in_array($kategori, ['tpp_pns', 'tpp_pppk'], true);
    }

    /**
     * Daftar label status verifikasi berkas usulan SP2D.
     *
     * @return array<string, array{label:string, badge:string, icon:string}>
     */
    public static function statusMetaMap(): array
    {
        return [
            'belum_dicek' => [
                'label' => 'Belum Dicek',
                'badge' => 'badge-secondary',
                'icon'  => 'bi-hourglass-split',
            ],
            'berkas_diterima' => [
                'label' => 'Berkas Dicetak & Diterima',
                'badge' => 'badge-info',
                'icon'  => 'bi-inbox-fill',
            ],
            'revisi' => [
                'label' => 'Perlu Revisi / Selisih',
                'badge' => 'badge-danger',
                'icon'  => 'bi-exclamation-triangle-fill',
            ],
            'sesuai' => [
                'label' => 'Sesuai & Layak SP2D',
                'badge' => 'badge-success',
                'icon'  => 'bi-check2-circle',
            ],
            'sp2d_terbit' => [
                'label' => 'SP2D Terbit',
                'badge' => 'badge-primary',
                'icon'  => 'bi-bank',
            ],
        ];
    }

    /**
     * Label jenis gaji.
     *
     * @return array<string, string>
     */
    public static function typeLabelMap(): array
    {
        return [
            'gaji'    => 'Gaji Bulanan',
            'susulan' => 'Gaji Susulan',
            'thr'     => 'THR Keagamaan',
            'gaji13'  => 'Gaji Ke-13',
        ];
    }

    /**
     * Hasilkan payment_id deterministik unik untuk baris nilai dasar eksternal (SKPD/Unit + Tahun + Bulan).
     */
    public static function makeExternalPaymentId(int $skpdId, string $customName, int $year, int $month): int
    {
        $m = max(0, min(12, $month));
        if ($skpdId > 0 && $skpdId <= 40000) {
            return ($skpdId * 10000) + (($year % 100) * 100) + $m;
        }
        $norm = strtolower(trim($customName));
        $hash = crc32($skpdId . '|' . $norm . '|' . $year . '|' . $m);
        return 1000000000 + ($hash % 3000000000);
    }

    /**
     * Evaluasi kecocokan 5 kolom Rekap SPM (JUM.PEG, 1%, 8%, PPH, Netto) terhadap nilai acuan sistem/dasar.
     */
    public static function evaluateMatch5(
        int $sysEmp,
        float $sysIwp1,
        float $sysIwp8,
        float $sysPph,
        float $sysAmt,
        ?int $uEmp,
        ?float $uIwp1,
        ?float $uIwp8,
        ?float $uPph,
        ?float $uAmt
    ): ?bool {
        if ($uEmp === null && $uIwp1 === null && $uIwp8 === null && $uPph === null && $uAmt === null) {
            return null;
        }
        if ($uEmp === null || $uIwp1 === null || $uIwp8 === null || $uPph === null || $uAmt === null) {
            return false;
        }

        return $uEmp === $sysEmp
            && abs($uIwp1 - $sysIwp1) < 1.0
            && abs($uIwp8 - $sysIwp8) < 1.0
            && abs($uPph - $sysPph) < 1.0
            && abs($uAmt - $sysAmt) < 1.0;
    }

    /**
     * Ekstrak jenis gaji ('gaji'|'susulan'|'thr'|'gaji13') dari payment_type internal atau ext_<kat>_<jenis>.
     */
    public static function extractJenisGaji(string $paymentType): string
    {
        if (str_starts_with($paymentType, 'ext_')) {
            $parts = explode('_', $paymentType);
            return end($parts) ?: 'gaji';
        }
        return $paymentType;
    }

    /**
     * Ambil metadata target pembayaran dari sistem maupun data eksternal.
     *
     * @return array<string, mixed>|null
     */
    public function findTargetPayment(string $type, int $id): ?array
    {
        $this->ensureTable();
        if ($id <= 0) {
            return null;
        }

        if (str_starts_with($type, 'ext_')) {
            $row = $this->db->table('tb_verifikasi_sp2d v')
                ->select('v.*, s.nama_skpd, s.sumber_dana')
                ->join('skpd s', 's.id_skpd = v.skpd_id', 'left')
                ->where('v.payment_type', $type)
                ->where('v.payment_id', $id)
                ->where('v.is_external', 1)
                ->get()
                ->getRowArray();

            if (! $row) {
                return null;
            }

            $namaSkpd = trim((string) ($row['nama_skpd'] ?: ($row['nama_unit_custom'] ?: 'Unit Eksternal')));
            $kat      = (string) ($row['kategori'] ?? 'pns');

            return [
                'kategori'            => $kat,
                'is_tpp'              => self::isTppKategori($kat) ? 1 : 0,
                'is_external'         => 1,
                'payment_type'        => $type,
                'payment_id'          => $id,
                'skpd_id'             => (int) ($row['skpd_id'] ?? 0),
                'nama_skpd'           => $namaSkpd,
                'sumber_dana'         => (string) ($row['sumber_dana'] ?? 'APBD'),
                'kode_sub_giat'       => '-',
                'nama_sub_giat'       => 'Data Nilai Dasar Aplikasi Lain (' . (self::kategoriLabelMap()[$kat] ?? strtoupper($kat)) . ')',
                'year'                => (int) $row['year'],
                'month'               => (int) ($row['month'] ?? 0),
                'payment_date'        => '',
                'sys_employees'       => (int) ($row['sys_employees'] ?? 0),
                'sys_bruto'           => (float) ($row['sys_bruto'] ?? 0),
                'sys_iwp1'            => (float) ($row['sys_iwp1'] ?? 0),
                'sys_iwp8'            => (float) ($row['sys_iwp8'] ?? 0),
                'sys_pph'             => (float) ($row['sys_pph'] ?? 0),
                'sys_amount'          => (float) ($row['sys_amount'] ?? 0),
                'workflow_status'     => 'draft',
                'no_spp'              => (string) ($row['no_spp'] ?? ''),
                'no_spm'              => (string) ($row['no_spm'] ?? ''),
                'no_sp2d'             => (string) ($row['no_sp2d'] ?? ''),
                'tgl_sp2d'            => (string) ($row['tgl_sp2d'] ?? ''),
                'detail_url'          => '',
                'print_daftar_url'    => '',
                'print_checklist_url' => '',
            ];
        }

        if ($type === 'gaji') {
            $row = $this->db->table('tb_payment p')
                ->select('p.id, p.year, p.month, p.payment_date, p.total_employees, p.total_amount, p.workflow_status, p.no_spp, p.no_spm, p.no_sp2d, p.tgl_sp2d,
                          r.kode_sub_giat, r.nama_sub_giat, pt.skpd_id, s.nama_skpd, s.sumber_dana')
                ->join('rka_settings r', 'r.id = p.rka_id', 'inner')
                ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
                ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
                ->where('p.id', $id)
                ->get()
                ->getRowArray();

            if (! $row) {
                return null;
            }

            $agg = $this->db->table('tb_payment_detail')
                ->select('COALESCE(SUM(iwp), 0) AS sum_iwp, COALESCE(SUM(pajak), 0) AS sum_pph')
                ->where('payment_id', $id)
                ->get()
                ->getRowArray();

            return [
                'kategori'            => 'pppk_pw',
                'is_external'         => 0,
                'payment_type'        => 'gaji',
                'payment_id'          => (int) $row['id'],
                'skpd_id'             => (int) $row['skpd_id'],
                'nama_skpd'           => (string) $row['nama_skpd'],
                'sumber_dana'         => (string) ($row['sumber_dana'] ?? 'APBD'),
                'kode_sub_giat'       => (string) ($row['kode_sub_giat'] ?? ''),
                'nama_sub_giat'       => (string) ($row['nama_sub_giat'] ?? ''),
                'year'                => (int) $row['year'],
                'month'               => (int) $row['month'],
                'payment_date'        => (string) ($row['payment_date'] ?? ''),
                'sys_employees'       => (int) ($row['total_employees'] ?? 0),
                'sys_iwp1'            => (float) ($agg['sum_iwp'] ?? 0),
                'sys_iwp8'            => 0.0,
                'sys_pph'             => (float) ($agg['sum_pph'] ?? 0),
                'sys_amount'          => (float) ($row['total_amount'] ?? 0),
                'workflow_status'     => (string) ($row['workflow_status'] ?? 'draft'),
                'no_spp'              => (string) ($row['no_spp'] ?? ''),
                'no_spm'              => (string) ($row['no_spm'] ?? ''),
                'no_sp2d'             => (string) ($row['no_sp2d'] ?? ''),
                'tgl_sp2d'            => (string) ($row['tgl_sp2d'] ?? ''),
                'detail_url'          => site_url('payment/detail/' . $id),
                'print_daftar_url'    => site_url('payment/print-daftar/' . $id),
                'print_checklist_url' => site_url('payment/print-checklist/' . $id),
            ];
        }

        if ($type === 'susulan') {
            $row = $this->db->table('tb_gaji_susulan gs')
                ->select('gs.id, gs.year, MONTH(gs.payment_date) AS month, gs.payment_date, gs.total_employees, gs.total_amount,
                          r.kode_sub_giat, r.nama_sub_giat, pt.skpd_id, s.nama_skpd, s.sumber_dana')
                ->join('rka_settings r', 'r.id = gs.rka_id', 'inner')
                ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
                ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
                ->where('gs.id', $id)
                ->get()
                ->getRowArray();

            if (! $row) {
                return null;
            }

            $agg = $this->db->table('tb_gaji_susulan_detail')
                ->select('COALESCE(SUM(iwp), 0) AS sum_iwp, COALESCE(SUM(pajak), 0) AS sum_pph')
                ->where('susulan_id', $id)
                ->get()
                ->getRowArray();

            return [
                'kategori'            => 'pppk_pw',
                'is_external'         => 0,
                'payment_type'        => 'susulan',
                'payment_id'          => (int) $row['id'],
                'skpd_id'             => (int) $row['skpd_id'],
                'nama_skpd'           => (string) $row['nama_skpd'],
                'sumber_dana'         => (string) ($row['sumber_dana'] ?? 'APBD'),
                'kode_sub_giat'       => (string) ($row['kode_sub_giat'] ?? ''),
                'nama_sub_giat'       => (string) ($row['nama_sub_giat'] ?? ''),
                'year'                => (int) $row['year'],
                'month'               => (int) ($row['month'] ?? 0),
                'payment_date'        => (string) ($row['payment_date'] ?? ''),
                'sys_employees'       => (int) ($row['total_employees'] ?? 0),
                'sys_iwp1'            => (float) ($agg['sum_iwp'] ?? 0),
                'sys_iwp8'            => 0.0,
                'sys_pph'             => (float) ($agg['sum_pph'] ?? 0),
                'sys_amount'          => (float) ($row['total_amount'] ?? 0),
                'workflow_status'     => 'draft',
                'no_spp'              => '',
                'no_spm'              => '',
                'no_sp2d'             => '',
                'tgl_sp2d'            => '',
                'detail_url'          => site_url('gaji-susulan/detail/' . $id),
                'print_daftar_url'    => site_url('gaji-susulan/print-daftar/' . $id),
                'print_checklist_url' => site_url('gaji-susulan/print-rekap/' . $id),
            ];
        }

        if ($type === 'thr') {
            $row = $this->db->table('tb_thr t')
                ->select('t.id, t.year, MONTH(t.payment_date) AS month, t.payment_date, t.total_employees, t.total_amount, t.workflow_status, t.no_sp2d, t.tgl_sp2d,
                          r.kode_sub_giat, r.nama_sub_giat, pt.skpd_id, s.nama_skpd, s.sumber_dana')
                ->join('rka_settings r', 'r.id = t.rka_id', 'inner')
                ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
                ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
                ->where('t.id', $id)
                ->get()
                ->getRowArray();

            if (! $row) {
                return null;
            }

            $agg = $this->db->table('tb_thr_detail')
                ->select('COALESCE(SUM(iwp), 0) AS sum_iwp, COALESCE(SUM(pajak), 0) AS sum_pph')
                ->where('thr_id', $id)
                ->get()
                ->getRowArray();

            return [
                'kategori'            => 'pppk_pw',
                'is_external'         => 0,
                'payment_type'        => 'thr',
                'payment_id'          => (int) $row['id'],
                'skpd_id'             => (int) $row['skpd_id'],
                'nama_skpd'           => (string) $row['nama_skpd'],
                'sumber_dana'         => (string) ($row['sumber_dana'] ?? 'APBD'),
                'kode_sub_giat'       => (string) ($row['kode_sub_giat'] ?? ''),
                'nama_sub_giat'       => (string) ($row['nama_sub_giat'] ?? ''),
                'year'                => (int) $row['year'],
                'month'               => (int) ($row['month'] ?? 0),
                'payment_date'        => (string) ($row['payment_date'] ?? ''),
                'sys_employees'       => (int) ($row['total_employees'] ?? 0),
                'sys_iwp1'            => (float) ($agg['sum_iwp'] ?? 0),
                'sys_iwp8'            => 0.0,
                'sys_pph'             => (float) ($agg['sum_pph'] ?? 0),
                'sys_amount'          => (float) ($row['total_amount'] ?? 0),
                'workflow_status'     => (string) ($row['workflow_status'] ?? 'draft'),
                'no_spp'              => '',
                'no_spm'              => '',
                'no_sp2d'             => (string) ($row['no_sp2d'] ?? ''),
                'tgl_sp2d'            => (string) ($row['tgl_sp2d'] ?? ''),
                'detail_url'          => site_url('thr/detail/' . $id),
                'print_daftar_url'    => site_url('thr/print-daftar/' . $id),
                'print_checklist_url' => site_url('thr/print-checklist/' . $id),
            ];
        }

        if ($type === 'gaji13') {
            $row = $this->db->table('tb_gaji13 g')
                ->select('g.id, g.year, MONTH(g.payment_date) AS month, g.payment_date, g.total_employees, g.total_amount, g.workflow_status, g.no_sp2d, g.tgl_sp2d,
                          r.kode_sub_giat, r.nama_sub_giat, pt.skpd_id, s.nama_skpd, s.sumber_dana')
                ->join('rka_settings r', 'r.id = g.rka_id', 'inner')
                ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
                ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
                ->where('g.id', $id)
                ->get()
                ->getRowArray();

            if (! $row) {
                return null;
            }

            $agg = $this->db->table('tb_gaji13_detail')
                ->select('COALESCE(SUM(iwp), 0) AS sum_iwp, COALESCE(SUM(pajak), 0) AS sum_pph')
                ->where('gaji13_id', $id)
                ->get()
                ->getRowArray();

            return [
                'kategori'            => 'pppk_pw',
                'is_external'         => 0,
                'payment_type'        => 'gaji13',
                'payment_id'          => (int) $row['id'],
                'skpd_id'             => (int) $row['skpd_id'],
                'nama_skpd'           => (string) $row['nama_skpd'],
                'sumber_dana'         => (string) ($row['sumber_dana'] ?? 'APBD'),
                'kode_sub_giat'       => (string) ($row['kode_sub_giat'] ?? ''),
                'nama_sub_giat'       => (string) ($row['nama_sub_giat'] ?? ''),
                'year'                => (int) $row['year'],
                'month'               => (int) ($row['month'] ?? 0),
                'payment_date'        => (string) ($row['payment_date'] ?? ''),
                'sys_employees'       => (int) ($row['total_employees'] ?? 0),
                'sys_iwp1'            => (float) ($agg['sum_iwp'] ?? 0),
                'sys_iwp8'            => 0.0,
                'sys_pph'             => (float) ($agg['sum_pph'] ?? 0),
                'sys_amount'          => (float) ($row['total_amount'] ?? 0),
                'workflow_status'     => (string) ($row['workflow_status'] ?? 'draft'),
                'no_spp'              => '',
                'no_spm'              => '',
                'no_sp2d'             => (string) ($row['no_sp2d'] ?? ''),
                'tgl_sp2d'            => (string) ($row['tgl_sp2d'] ?? ''),
                'detail_url'          => site_url('gaji13/detail/' . $id),
                'print_daftar_url'    => site_url('gaji13/print-daftar/' . $id),
                'print_checklist_url' => site_url('gaji13/print-checklist/' . $id),
            ];
        }

        return null;
    }

    /**
     * Ambil gabungan seluruh usulan daftar gaji (PPPK-PW + PNS/PPPK Penuh/KD & WKD eksternal)
     * beserta pencocokan 5 kolom Rekap SPM (JUM.PEG, 1%, 8%, PPH, Netto) dan KPI monitoring.
     *
     * @param list<int>|null $allowedSkpdIds
     * @return array{kpi: array<string, int|float>, rows: list<array<string, mixed>>}
     */
    public function getMonitoringData(
        int $year,
        ?string $kategori = null,
        ?string $type = null,
        ?int $month = null,
        ?int $skpdId = null,
        ?array $allowedSkpdIds = null,
        ?string $statusFilter = null,
        ?string $search = null
    ): array {
        $this->ensureTable();

        $applyScope = static function ($builder, string $col = 'pt.skpd_id') use ($skpdId, $allowedSkpdIds): void {
            if (! empty($allowedSkpdIds)) {
                $builder->whereIn($col, $allowedSkpdIds);
            } elseif ($skpdId) {
                $builder->where($col, $skpdId);
            }
        };

        $verifRows = $this->db->table('tb_verifikasi_sp2d v')
            ->select('v.*, s.nama_skpd, s.kode_skpd, s.sumber_dana')
            ->join('skpd s', 's.id_skpd = v.skpd_id', 'left')
            ->where('v.year', $year)
            ->get()
            ->getResultArray();

        $verifMap     = [];
        $externalRows = [];
        foreach ($verifRows as $vr) {
            if (! empty($vr['is_external'])) {
                $sid = (int) ($vr['skpd_id'] ?? 0);
                if (! empty($allowedSkpdIds) && ! in_array($sid, $allowedSkpdIds, true)) {
                    continue;
                }
                if ($skpdId && $sid !== $skpdId) {
                    continue;
                }
                $externalRows[] = $vr;
            } else {
                $verifMap[$vr['payment_type'] . ':' . (int) $vr['payment_id']] = $vr;
            }
        }

        $loadAggMap = function (string $detailTable, string $fkCol): array {
            $rows = $this->db->table($detailTable)
                ->select("{$fkCol} AS pid, COALESCE(SUM(iwp), 0) AS sum_iwp, COALESCE(SUM(pajak), 0) AS sum_pph")
                ->groupBy($fkCol)
                ->get()
                ->getResultArray();
            $out = [];
            foreach ($rows as $row) {
                $out[(int) $row['pid']] = [
                    'iwp' => (float) ($row['sum_iwp'] ?? 0),
                    'pph' => (float) ($row['sum_pph'] ?? 0),
                ];
            }
            return $out;
        };

        $items = [];
        $includeInternal = ($kategori === null || $kategori === '' || $kategori === 'pppk_pw');

        if ($includeInternal) {
            $aggPay = $loadAggMap('tb_payment_detail', 'payment_id');
            $aggSus = $loadAggMap('tb_gaji_susulan_detail', 'susulan_id');
            $aggThr = $loadAggMap('tb_thr_detail', 'thr_id');
            $aggG13 = $loadAggMap('tb_gaji13_detail', 'gaji13_id');

            // 1. Gaji Bulanan
            $b1 = $this->db->table('tb_payment p')
                ->select('p.id, p.year, p.month, p.payment_date, p.total_employees, p.total_amount, p.workflow_status, p.no_spp, p.no_spm, p.no_sp2d, p.tgl_sp2d, p.created_at,
                          r.kode_sub_giat, r.nama_sub_giat, pt.skpd_id, s.nama_skpd, s.kode_skpd, s.sumber_dana')
                ->join('rka_settings r', 'r.id = p.rka_id', 'inner')
                ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
                ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
                ->where('p.year', $year);
            $applyScope($b1);
            foreach ($b1->get()->getResultArray() as $r) {
                $pid = (int) $r['id'];
                $items[] = [
                    'kategori'            => 'pppk_pw',
                    'is_external'         => 0,
                    'payment_type'        => 'gaji',
                    'jenis_gaji'          => 'gaji',
                    'payment_id'          => $pid,
                    'skpd_id'             => (int) $r['skpd_id'],
                    'kode_skpd'           => (string) ($r['kode_skpd'] ?? ''),
                    'nama_skpd'           => (string) $r['nama_skpd'],
                    'sumber_dana'         => (string) ($r['sumber_dana'] ?? 'APBD'),
                    'kode_sub_giat'       => (string) ($r['kode_sub_giat'] ?? ''),
                    'nama_sub_giat'       => (string) ($r['nama_sub_giat'] ?? ''),
                    'year'                => (int) $r['year'],
                    'month'               => (int) $r['month'],
                    'payment_date'        => (string) ($r['payment_date'] ?? ''),
                    'sys_employees'       => (int) ($r['total_employees'] ?? 0),
                    'sys_iwp1'            => $aggPay[$pid]['iwp'] ?? 0.0,
                    'sys_iwp8'            => 0.0,
                    'sys_pph'             => $aggPay[$pid]['pph'] ?? 0.0,
                    'sys_amount'          => (float) ($r['total_amount'] ?? 0),
                    'workflow_status'     => (string) ($r['workflow_status'] ?? 'draft'),
                    'sys_no_spp'          => (string) ($r['no_spp'] ?? ''),
                    'sys_no_spm'          => (string) ($r['no_spm'] ?? ''),
                    'sys_no_sp2d'         => (string) ($r['no_sp2d'] ?? ''),
                    'sys_tgl_sp2d'        => (string) ($r['tgl_sp2d'] ?? ''),
                    'created_at'          => (string) ($r['created_at'] ?? ''),
                    'detail_url'          => site_url('payment/detail/' . $pid),
                    'print_daftar_url'    => site_url('payment/print-daftar/' . $pid),
                    'print_checklist_url' => site_url('payment/print-checklist/' . $pid),
                ];
            }

            // 2. Gaji Susulan
            $b2 = $this->db->table('tb_gaji_susulan gs')
                ->select('gs.id, gs.year, MONTH(gs.payment_date) AS month, gs.payment_date, gs.total_employees, gs.total_amount, gs.created_at,
                          r.kode_sub_giat, r.nama_sub_giat, pt.skpd_id, s.nama_skpd, s.kode_skpd, s.sumber_dana')
                ->join('rka_settings r', 'r.id = gs.rka_id', 'inner')
                ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
                ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
                ->where('gs.year', $year);
            $applyScope($b2);
            foreach ($b2->get()->getResultArray() as $r) {
                $pid = (int) $r['id'];
                $items[] = [
                    'kategori'            => 'pppk_pw',
                    'is_external'         => 0,
                    'payment_type'        => 'susulan',
                    'jenis_gaji'          => 'susulan',
                    'payment_id'          => $pid,
                    'skpd_id'             => (int) $r['skpd_id'],
                    'kode_skpd'           => (string) ($r['kode_skpd'] ?? ''),
                    'nama_skpd'           => (string) $r['nama_skpd'],
                    'sumber_dana'         => (string) ($r['sumber_dana'] ?? 'APBD'),
                    'kode_sub_giat'       => (string) ($r['kode_sub_giat'] ?? ''),
                    'nama_sub_giat'       => (string) ($r['nama_sub_giat'] ?? ''),
                    'year'                => (int) $r['year'],
                    'month'               => (int) ($r['month'] ?? 0),
                    'payment_date'        => (string) ($r['payment_date'] ?? ''),
                    'sys_employees'       => (int) ($r['total_employees'] ?? 0),
                    'sys_iwp1'            => $aggSus[$pid]['iwp'] ?? 0.0,
                    'sys_iwp8'            => 0.0,
                    'sys_pph'             => $aggSus[$pid]['pph'] ?? 0.0,
                    'sys_amount'          => (float) ($r['total_amount'] ?? 0),
                    'workflow_status'     => 'draft',
                    'sys_no_spp'          => '',
                    'sys_no_spm'          => '',
                    'sys_no_sp2d'         => '',
                    'sys_tgl_sp2d'        => '',
                    'created_at'          => (string) ($r['created_at'] ?? ''),
                    'detail_url'          => site_url('gaji-susulan/detail/' . $pid),
                    'print_daftar_url'    => site_url('gaji-susulan/print-daftar/' . $pid),
                    'print_checklist_url' => site_url('gaji-susulan/print-rekap/' . $pid),
                ];
            }

            // 3. THR Keagamaan
            $b3 = $this->db->table('tb_thr t')
                ->select('t.id, t.year, MONTH(t.payment_date) AS month, t.payment_date, t.total_employees, t.total_amount, t.workflow_status, t.no_sp2d, t.tgl_sp2d, t.created_at,
                          r.kode_sub_giat, r.nama_sub_giat, pt.skpd_id, s.nama_skpd, s.kode_skpd, s.sumber_dana')
                ->join('rka_settings r', 'r.id = t.rka_id', 'inner')
                ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
                ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
                ->where('t.year', $year);
            $applyScope($b3);
            foreach ($b3->get()->getResultArray() as $r) {
                $pid = (int) $r['id'];
                $items[] = [
                    'kategori'            => 'pppk_pw',
                    'is_external'         => 0,
                    'payment_type'        => 'thr',
                    'jenis_gaji'          => 'thr',
                    'payment_id'          => $pid,
                    'skpd_id'             => (int) $r['skpd_id'],
                    'kode_skpd'           => (string) ($r['kode_skpd'] ?? ''),
                    'nama_skpd'           => (string) $r['nama_skpd'],
                    'sumber_dana'         => (string) ($r['sumber_dana'] ?? 'APBD'),
                    'kode_sub_giat'       => (string) ($r['kode_sub_giat'] ?? ''),
                    'nama_sub_giat'       => (string) ($r['nama_sub_giat'] ?? ''),
                    'year'                => (int) $r['year'],
                    'month'               => (int) ($r['month'] ?? 0),
                    'payment_date'        => (string) ($r['payment_date'] ?? ''),
                    'sys_employees'       => (int) ($r['total_employees'] ?? 0),
                    'sys_iwp1'            => $aggThr[$pid]['iwp'] ?? 0.0,
                    'sys_iwp8'            => 0.0,
                    'sys_pph'             => $aggThr[$pid]['pph'] ?? 0.0,
                    'sys_amount'          => (float) ($r['total_amount'] ?? 0),
                    'workflow_status'     => (string) ($r['workflow_status'] ?? 'draft'),
                    'sys_no_spp'          => '',
                    'sys_no_spm'          => '',
                    'sys_no_sp2d'         => (string) ($r['no_sp2d'] ?? ''),
                    'sys_tgl_sp2d'        => (string) ($r['tgl_sp2d'] ?? ''),
                    'created_at'          => (string) ($r['created_at'] ?? ''),
                    'detail_url'          => site_url('thr/detail/' . $pid),
                    'print_daftar_url'    => site_url('thr/print-daftar/' . $pid),
                    'print_checklist_url' => site_url('thr/print-checklist/' . $pid),
                ];
            }

            // 4. Gaji Ke-13
            $b4 = $this->db->table('tb_gaji13 g')
                ->select('g.id, g.year, MONTH(g.payment_date) AS month, g.payment_date, g.total_employees, g.total_amount, g.workflow_status, g.no_sp2d, g.tgl_sp2d, g.created_at,
                          r.kode_sub_giat, r.nama_sub_giat, pt.skpd_id, s.nama_skpd, s.kode_skpd, s.sumber_dana')
                ->join('rka_settings r', 'r.id = g.rka_id', 'inner')
                ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
                ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
                ->where('g.year', $year);
            $applyScope($b4);
            foreach ($b4->get()->getResultArray() as $r) {
                $pid = (int) $r['id'];
                $items[] = [
                    'kategori'            => 'pppk_pw',
                    'is_external'         => 0,
                    'payment_type'        => 'gaji13',
                    'jenis_gaji'          => 'gaji13',
                    'payment_id'          => $pid,
                    'skpd_id'             => (int) $r['skpd_id'],
                    'kode_skpd'           => (string) ($r['kode_skpd'] ?? ''),
                    'nama_skpd'           => (string) $r['nama_skpd'],
                    'sumber_dana'         => (string) ($r['sumber_dana'] ?? 'APBD'),
                    'kode_sub_giat'       => (string) ($r['kode_sub_giat'] ?? ''),
                    'nama_sub_giat'       => (string) ($r['nama_sub_giat'] ?? ''),
                    'year'                => (int) $r['year'],
                    'month'               => (int) ($r['month'] ?? 0),
                    'payment_date'        => (string) ($r['payment_date'] ?? ''),
                    'sys_employees'       => (int) ($r['total_employees'] ?? 0),
                    'sys_iwp1'            => $aggG13[$pid]['iwp'] ?? 0.0,
                    'sys_iwp8'            => 0.0,
                    'sys_pph'             => $aggG13[$pid]['pph'] ?? 0.0,
                    'sys_amount'          => (float) ($r['total_amount'] ?? 0),
                    'workflow_status'     => (string) ($r['workflow_status'] ?? 'draft'),
                    'sys_no_spp'          => '',
                    'sys_no_spm'          => '',
                    'sys_no_sp2d'         => (string) ($r['no_sp2d'] ?? ''),
                    'sys_tgl_sp2d'        => (string) ($r['tgl_sp2d'] ?? ''),
                    'created_at'          => (string) ($r['created_at'] ?? ''),
                    'detail_url'          => site_url('gaji13/detail/' . $pid),
                    'print_daftar_url'    => site_url('gaji13/print-daftar/' . $pid),
                    'print_checklist_url' => site_url('gaji13/print-checklist/' . $pid),
                ];
            }
        }

        // 5. Data Nilai Dasar Eksternal (PNS, PPPK Penuh Waktu, KD & WKD)
        foreach ($externalRows as $er) {
            $kat  = (string) ($er['kategori'] ?? 'pns');
            $jns  = self::extractJenisGaji((string) $er['payment_type']);
            $nama = trim((string) ($er['nama_skpd'] ?: ($er['nama_unit_custom'] ?: 'Unit Eksternal')));

            $items[] = [
                'kategori'            => $kat,
                'is_tpp'              => self::isTppKategori($kat) ? 1 : 0,
                'is_external'         => 1,
                'payment_type'        => (string) $er['payment_type'],
                'jenis_gaji'          => $jns,
                'payment_id'          => (int) $er['payment_id'],
                'skpd_id'             => (int) ($er['skpd_id'] ?? 0),
                'kode_skpd'           => (string) ($er['kode_skpd'] ?? ''),
                'nama_skpd'           => $nama,
                'nama_unit_custom'    => (string) ($er['nama_unit_custom'] ?? ''),
                'sumber_dana'         => (string) ($er['sumber_dana'] ?? 'APBD'),
                'kode_sub_giat'       => self::isTppKategori($kat) ? 'Nilai Dasar TPP' : 'Nilai Dasar',
                'nama_sub_giat'       => 'Data Aplikasi Lain (Upload/Input Admin)',
                'year'                => (int) $er['year'],
                'month'               => (int) ($er['month'] ?? 0),
                'payment_date'        => '',
                'sys_employees'       => (int) ($er['sys_employees'] ?? 0),
                'sys_bruto'           => (float) ($er['sys_bruto'] ?? 0),
                'sys_iwp1'            => (float) ($er['sys_iwp1'] ?? 0),
                'sys_iwp8'            => (float) ($er['sys_iwp8'] ?? 0),
                'sys_pph'             => (float) ($er['sys_pph'] ?? 0),
                'sys_amount'          => (float) ($er['sys_amount'] ?? 0),
                'workflow_status'     => 'draft',
                'sys_no_spp'          => '',
                'sys_no_spm'          => '',
                'sys_no_sp2d'         => '',
                'sys_tgl_sp2d'        => '',
                'created_at'          => (string) ($er['created_at'] ?? ''),
                'detail_url'          => '',
                'print_daftar_url'    => '',
                'print_checklist_url' => '',
                '_ext_row'            => $er,
            ];
        }

        $typeLabels = self::typeLabelMap();
        $katLabels  = self::kategoriLabelMap();
        $kpi = [
            'total_usulan'       => 0,
            'belum_dicek'        => 0,
            'berkas_diterima'    => 0,
            'sudah_dicetak'      => 0,
            'revisi'             => 0,
            'sesuai'             => 0,
            'sp2d_terbit'        => 0,
            'selisih_count'      => 0,
            'total_nilai_sistem' => 0.0,
        ];

        $enriched = [];
        foreach ($items as $it) {
            if (! empty($it['_ext_row'])) {
                $v = $it['_ext_row'];
                unset($it['_ext_row']);
            } else {
                $key = $it['payment_type'] . ':' . $it['payment_id'];
                $v   = $verifMap[$key] ?? null;
            }

            $effNoSpp   = ($v && ! empty($v['no_spp'])) ? (string) $v['no_spp'] : $it['sys_no_spp'];
            $effNoSpm   = ($v && ! empty($v['no_spm'])) ? (string) $v['no_spm'] : $it['sys_no_spm'];
            $effNoSp2d  = ($v && ! empty($v['no_sp2d'])) ? (string) $v['no_sp2d'] : $it['sys_no_sp2d'];
            $effTglSp2d = ($v && ! empty($v['tgl_sp2d'])) ? (string) $v['tgl_sp2d'] : $it['sys_tgl_sp2d'];

            $statusVerif = $v['status_verifikasi']
                ?? (($it['workflow_status'] === 'sp2d' || $effNoSp2d !== '') ? 'sp2d_terbit' : 'belum_dicek');

            $isTpp      = self::isTppKategori((string) $it['kategori']);
            $sysBruto   = (float) ($it['sys_bruto'] ?? 0);
            $usulanEmp  = ($v && $v['usulan_employees'] !== null) ? (int) $v['usulan_employees'] : null;
            $usulanBruto = ($v && isset($v['usulan_bruto']) && $v['usulan_bruto'] !== null) ? (float) $v['usulan_bruto'] : null;
            $usulanIwp1 = ($v && $v['usulan_iwp1'] !== null) ? (float) $v['usulan_iwp1'] : null;
            $usulanIwp8 = ($v && $v['usulan_iwp8'] !== null) ? (float) $v['usulan_iwp8'] : null;
            $usulanPph  = ($v && $v['usulan_pph'] !== null) ? (float) $v['usulan_pph'] : null;
            $usulanAmt  = ($v && $v['usulan_amount'] !== null) ? (float) $v['usulan_amount'] : null;

            if ($isTpp) {
                $isMatch = self::evaluateMatch5(
                    (int) $it['sys_employees'],
                    $sysBruto,
                    (float) $it['sys_iwp1'],
                    (float) $it['sys_pph'],
                    (float) $it['sys_amount'],
                    $usulanEmp,
                    $usulanBruto,
                    $usulanIwp1,
                    $usulanPph,
                    $usulanAmt
                );
            } elseif ($usulanEmp !== null && $usulanAmt !== null && $usulanIwp1 === null && $usulanIwp8 === null && $usulanPph === null) {
                // Kompatibilitas 5 kolom vs 2 kolom (jika v2.29.0 hanya mengisi emp & netto)
                $isMatch = ($usulanEmp === $it['sys_employees']) && (abs($usulanAmt - $it['sys_amount']) < 1.0);
            } else {
                $isMatch = self::evaluateMatch5(
                    (int) $it['sys_employees'],
                    (float) $it['sys_iwp1'],
                    (float) $it['sys_iwp8'],
                    (float) $it['sys_pph'],
                    (float) $it['sys_amount'],
                    $usulanEmp,
                    $usulanIwp1,
                    $usulanIwp8,
                    $usulanPph,
                    $usulanAmt
                );
            }

            $chkDicetak  = (int) ($v['chk_daftar_dicetak'] ?? 0);
            $chkRekap    = (int) ($v['chk_rekap_kwitansi'] ?? 0);
            $chkSptjm    = (int) ($v['chk_sptjm'] ?? 0);
            $chkRekening = (int) ($v['chk_rekening_valid'] ?? 0);
            $chkSesuai   = (int) ($v['chk_sesuai_sistem'] ?? 0);
            $chkDiterima = (int) ($v['chk_berkas_diterima'] ?? 0);
            $chkDone     = $chkDicetak + $chkRekap + $chkSptjm + $chkRekening + $chkSesuai + $chkDiterima;

            $tppTypeLabels = [
                'gaji'    => 'TPP Bulanan',
                'susulan' => 'TPP Susulan',
                'thr'     => 'TPP THR',
                'gaji13'  => 'TPP Ke-13',
            ];
            $resolvedTypeLabel = $isTpp
                ? ($tppTypeLabels[$it['jenis_gaji']] ?? 'TPP')
                : ($typeLabels[$it['jenis_gaji']] ?? strtoupper($it['jenis_gaji']));

            $row = array_merge($it, [
                'is_tpp'              => $isTpp ? 1 : 0,
                'sys_bruto'           => $sysBruto,
                'kategori_label'      => $katLabels[$it['kategori']] ?? strtoupper($it['kategori']),
                'type_label'          => $resolvedTypeLabel,
                'verif_id'            => $v ? (int) $v['id'] : null,
                'usulan_employees'    => $usulanEmp,
                'usulan_bruto'        => $usulanBruto,
                'usulan_iwp1'         => $usulanIwp1,
                'usulan_iwp8'         => $usulanIwp8,
                'usulan_pph'          => $usulanPph,
                'usulan_amount'       => $usulanAmt,
                'is_match_system'     => $isMatch,
                'chk_daftar_dicetak'  => $chkDicetak,
                'chk_rekap_kwitansi'  => $chkRekap,
                'chk_sptjm'           => $chkSptjm,
                'chk_rekening_valid'  => $chkRekening,
                'chk_sesuai_sistem'   => $chkSesuai,
                'chk_berkas_diterima' => $chkDiterima,
                'chk_done'            => $chkDone,
                'status_verifikasi'   => $statusVerif,
                'tgl_terima_berkas'   => (string) ($v['tgl_terima_berkas'] ?? ''),
                'tgl_verifikasi'      => (string) ($v['tgl_verifikasi'] ?? ''),
                'no_spp'              => $effNoSpp,
                'no_spm'              => $effNoSpm,
                'no_sp2d'             => $effNoSp2d,
                'tgl_sp2d'            => $effTglSp2d,
                'catatan'             => (string) ($v['catatan'] ?? ''),
                'verified_by_name'    => (string) ($v['verified_by_name'] ?? ''),
            ]);

            $enriched[] = $row;
        }

        usort($enriched, static function (array $a, array $b): int {
            $cmp = ($b['month'] <=> $a['month']);
            if ($cmp !== 0) {
                return $cmp;
            }
            $cmpSkpd = strcmp($a['nama_skpd'], $b['nama_skpd']);
            if ($cmpSkpd !== 0) {
                return $cmpSkpd;
            }
            return ($b['payment_id'] <=> $a['payment_id']);
        });

        $filtered = [];
        foreach ($enriched as $row) {
            if ($kategori !== null && $kategori !== '' && $row['kategori'] !== $kategori) {
                continue;
            }
            if ($type !== null && $type !== '' && $row['jenis_gaji'] !== $type) {
                continue;
            }
            if ($month !== null && $month > 0 && $row['month'] !== $month) {
                continue;
            }

            $kpi['total_usulan']++;
            $kpi['total_nilai_sistem'] += $row['sys_amount'];
            if (isset($kpi[$row['status_verifikasi']])) {
                $kpi[$row['status_verifikasi']]++;
            }
            if ($row['chk_daftar_dicetak'] === 1) {
                $kpi['sudah_dicetak']++;
            }
            if ($row['is_match_system'] === false) {
                $kpi['selisih_count']++;
            }

            if ($statusFilter !== null && $statusFilter !== '') {
                if ($statusFilter === 'selisih') {
                    if ($row['is_match_system'] !== false) {
                        continue;
                    }
                } elseif ($statusFilter === 'dicetak') {
                    if ($row['chk_daftar_dicetak'] !== 1) {
                        continue;
                    }
                } elseif ($row['status_verifikasi'] !== $statusFilter) {
                    continue;
                }
            }

            if ($search !== null && $search !== '') {
                $haystack = strtolower(
                    $row['kategori_label'] . ' ' . $row['nama_skpd'] . ' ' . $row['kode_skpd'] . ' '
                    . $row['kode_sub_giat'] . ' ' . $row['nama_sub_giat'] . ' '
                    . $row['no_sp2d'] . ' ' . $row['verified_by_name'] . ' ' . $row['catatan']
                );
                if (strpos($haystack, strtolower($search)) === false) {
                    continue;
                }
            }

            $filtered[] = $row;
        }

        return [
            'kpi'  => $kpi,
            'rows' => $filtered,
        ];
    }
}
