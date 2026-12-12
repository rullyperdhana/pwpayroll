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
        'payment_type',
        'payment_id',
        'skpd_id',
        'year',
        'month',
        'sys_employees',
        'sys_amount',
        'usulan_employees',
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
     * Pastikan tabel tb_verifikasi_sp2d tersedia di database.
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
                `payment_type` VARCHAR(20) NOT NULL COMMENT 'gaji|susulan|thr|gaji13',
                `payment_id` INT UNSIGNED NOT NULL,
                `skpd_id` INT UNSIGNED NOT NULL,
                `year` SMALLINT UNSIGNED NOT NULL,
                `month` TINYINT UNSIGNED DEFAULT NULL,
                `sys_employees` INT UNSIGNED NOT NULL DEFAULT 0,
                `sys_amount` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
                `usulan_employees` INT UNSIGNED DEFAULT NULL,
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
                KEY `idx_verif_skpd` (`skpd_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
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
     * Ambil metadata target pembayaran dari sistem berdasarkan jenis dan ID.
     *
     * @return array<string, mixed>|null
     */
    public function findTargetPayment(string $type, int $id): ?array
    {
        if ($id <= 0) {
            return null;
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

            return [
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

            return [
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

            return [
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

            return [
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
     * Ambil gabungan seluruh usulan daftar gaji (Bulanan, Susulan, THR, Gaji-13)
     * beserta status verifikasi ceklist & ringkasan KPI monitoring.
     *
     * @param list<int>|null $allowedSkpdIds
     * @return array{kpi: array<string, int|float>, rows: list<array<string, mixed>>}
     */
    public function getMonitoringData(
        int $year,
        ?string $type = null,
        ?int $month = null,
        ?int $skpdId = null,
        ?array $allowedSkpdIds = null,
        ?string $statusFilter = null,
        ?string $search = null
    ): array {
        $this->ensureTable();

        $applyScope = static function ($builder) use ($skpdId, $allowedSkpdIds): void {
            if (! empty($allowedSkpdIds)) {
                $builder->whereIn('pt.skpd_id', $allowedSkpdIds);
            } elseif ($skpdId) {
                $builder->where('pt.skpd_id', $skpdId);
            }
        };

        $verifRows = $this->db->table('tb_verifikasi_sp2d')
            ->where('year', $year)
            ->get()
            ->getResultArray();
        $verifMap = [];
        foreach ($verifRows as $vr) {
            $verifMap[$vr['payment_type'] . ':' . (int) $vr['payment_id']] = $vr;
        }

        $items = [];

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
            $items[] = [
                'payment_type'        => 'gaji',
                'payment_id'          => (int) $r['id'],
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
                'sys_amount'          => (float) ($r['total_amount'] ?? 0),
                'workflow_status'     => (string) ($r['workflow_status'] ?? 'draft'),
                'sys_no_spp'          => (string) ($r['no_spp'] ?? ''),
                'sys_no_spm'          => (string) ($r['no_spm'] ?? ''),
                'sys_no_sp2d'         => (string) ($r['no_sp2d'] ?? ''),
                'sys_tgl_sp2d'        => (string) ($r['tgl_sp2d'] ?? ''),
                'created_at'          => (string) ($r['created_at'] ?? ''),
                'detail_url'          => site_url('payment/detail/' . $r['id']),
                'print_daftar_url'    => site_url('payment/print-daftar/' . $r['id']),
                'print_checklist_url' => site_url('payment/print-checklist/' . $r['id']),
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
            $items[] = [
                'payment_type'        => 'susulan',
                'payment_id'          => (int) $r['id'],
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
                'sys_amount'          => (float) ($r['total_amount'] ?? 0),
                'workflow_status'     => 'draft',
                'sys_no_spp'          => '',
                'sys_no_spm'          => '',
                'sys_no_sp2d'         => '',
                'sys_tgl_sp2d'        => '',
                'created_at'          => (string) ($r['created_at'] ?? ''),
                'detail_url'          => site_url('gaji-susulan/detail/' . $r['id']),
                'print_daftar_url'    => site_url('gaji-susulan/print-daftar/' . $r['id']),
                'print_checklist_url' => site_url('gaji-susulan/print-rekap/' . $r['id']),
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
            $items[] = [
                'payment_type'        => 'thr',
                'payment_id'          => (int) $r['id'],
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
                'sys_amount'          => (float) ($r['total_amount'] ?? 0),
                'workflow_status'     => (string) ($r['workflow_status'] ?? 'draft'),
                'sys_no_spp'          => '',
                'sys_no_spm'          => '',
                'sys_no_sp2d'         => (string) ($r['no_sp2d'] ?? ''),
                'sys_tgl_sp2d'        => (string) ($r['tgl_sp2d'] ?? ''),
                'created_at'          => (string) ($r['created_at'] ?? ''),
                'detail_url'          => site_url('thr/detail/' . $r['id']),
                'print_daftar_url'    => site_url('thr/print-daftar/' . $r['id']),
                'print_checklist_url' => site_url('thr/print-checklist/' . $r['id']),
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
            $items[] = [
                'payment_type'        => 'gaji13',
                'payment_id'          => (int) $r['id'],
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
                'sys_amount'          => (float) ($r['total_amount'] ?? 0),
                'workflow_status'     => (string) ($r['workflow_status'] ?? 'draft'),
                'sys_no_spp'          => '',
                'sys_no_spm'          => '',
                'sys_no_sp2d'         => (string) ($r['no_sp2d'] ?? ''),
                'sys_tgl_sp2d'        => (string) ($r['tgl_sp2d'] ?? ''),
                'created_at'          => (string) ($r['created_at'] ?? ''),
                'detail_url'          => site_url('gaji13/detail/' . $r['id']),
                'print_daftar_url'    => site_url('gaji13/print-daftar/' . $r['id']),
                'print_checklist_url' => site_url('gaji13/print-checklist/' . $r['id']),
            ];
        }

        $typeLabels = self::typeLabelMap();
        $kpi = [
            'total_usulan'      => 0,
            'belum_dicek'       => 0,
            'berkas_diterima'   => 0,
            'sudah_dicetak'     => 0,
            'revisi'            => 0,
            'sesuai'            => 0,
            'sp2d_terbit'       => 0,
            'selisih_count'     => 0,
            'total_nilai_sistem'=> 0.0,
        ];

        $enriched = [];
        foreach ($items as $it) {
            $key = $it['payment_type'] . ':' . $it['payment_id'];
            $v   = $verifMap[$key] ?? null;

            $effNoSpp  = ($v && ! empty($v['no_spp'])) ? (string) $v['no_spp'] : $it['sys_no_spp'];
            $effNoSpm  = ($v && ! empty($v['no_spm'])) ? (string) $v['no_spm'] : $it['sys_no_spm'];
            $effNoSp2d = ($v && ! empty($v['no_sp2d'])) ? (string) $v['no_sp2d'] : $it['sys_no_sp2d'];
            $effTglSp2d = ($v && ! empty($v['tgl_sp2d'])) ? (string) $v['tgl_sp2d'] : $it['sys_tgl_sp2d'];

            $statusVerif = $v['status_verifikasi']
                ?? (($it['workflow_status'] === 'sp2d' || $effNoSp2d !== '') ? 'sp2d_terbit' : 'belum_dicek');

            $usulanEmp = ($v && $v['usulan_employees'] !== null) ? (int) $v['usulan_employees'] : null;
            $usulanAmt = ($v && $v['usulan_amount'] !== null) ? (float) $v['usulan_amount'] : null;

            $isMatch = null;
            if ($usulanEmp !== null && $usulanAmt !== null) {
                $isMatch = ($usulanEmp === $it['sys_employees']) && (abs($usulanAmt - $it['sys_amount']) < 1.0);
            }

            $chkDicetak  = (int) ($v['chk_daftar_dicetak'] ?? 0);
            $chkRekap    = (int) ($v['chk_rekap_kwitansi'] ?? 0);
            $chkSptjm    = (int) ($v['chk_sptjm'] ?? 0);
            $chkRekening = (int) ($v['chk_rekening_valid'] ?? 0);
            $chkSesuai   = (int) ($v['chk_sesuai_sistem'] ?? 0);
            $chkDiterima = (int) ($v['chk_berkas_diterima'] ?? 0);
            $chkDone     = $chkDicetak + $chkRekap + $chkSptjm + $chkRekening + $chkSesuai + $chkDiterima;

            $row = array_merge($it, [
                'type_label'          => $typeLabels[$it['payment_type']] ?? strtoupper($it['payment_type']),
                'verif_id'            => $v ? (int) $v['id'] : null,
                'usulan_employees'    => $usulanEmp,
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

        // Urutkan: terbaru bulan/tanggal di atas
        usort($enriched, static function (array $a, array $b): int {
            $cmp = ($b['month'] <=> $a['month']);
            if ($cmp !== 0) {
                return $cmp;
            }
            $cmpDate = strcmp($b['payment_date'], $a['payment_date']);
            if ($cmpDate !== 0) {
                return $cmpDate;
            }
            return ($b['payment_id'] <=> $a['payment_id']);
        });

        // Hitung KPI pada cakupan SKPD/Tahun (atau filter tipe/bulan bila dipilih) dan terapkan filter tampilan
        $filtered = [];
        foreach ($enriched as $row) {
            if ($type !== null && $type !== '' && $row['payment_type'] !== $type) {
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
                    $row['nama_skpd'] . ' ' . $row['kode_sub_giat'] . ' ' . $row['nama_sub_giat'] . ' '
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
