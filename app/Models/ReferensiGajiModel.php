<?php

namespace App\Models;

use CodeIgniter\Model;

class ReferensiGajiModel extends Model
{
    protected $table            = 'ref_standar_gaji';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'kode_referensi',
        'nama_referensi',
        'golru',
        'jabatan',
        'sumber_dana',
        'gapok_referensi',
        'tunjangan_referensi',
        'batas_min',
        'batas_maks',
        'dasar_hukum',
        'is_active',
        'created_by',
        'created_at',
        'updated_at',
    ];

    /**
     * Pastikan tabel ref_standar_gaji dan kolom penetapan gaji di pegawai_pw tersedia.
     */
    public function ensureSchema(): void
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `ref_standar_gaji` (
              `id` INT NOT NULL AUTO_INCREMENT,
              `kode_referensi` VARCHAR(40) NOT NULL,
              `nama_referensi` VARCHAR(180) NOT NULL,
              `golru` VARCHAR(10) DEFAULT NULL,
              `jabatan` VARCHAR(180) DEFAULT NULL,
              `sumber_dana` ENUM('SEMUA','APBD','BLUD') NOT NULL DEFAULT 'SEMUA',
              `gapok_referensi` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
              `tunjangan_referensi` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
              `batas_min` DECIMAL(15,2) DEFAULT NULL,
              `batas_maks` DECIMAL(15,2) DEFAULT NULL,
              `dasar_hukum` VARCHAR(255) DEFAULT NULL,
              `is_active` TINYINT(1) NOT NULL DEFAULT 1,
              `created_by` INT DEFAULT NULL,
              `created_at` DATETIME DEFAULT NULL,
              `updated_at` DATETIME DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `idx_gol_jab` (`golru`, `jabatan`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $cols = array_map('strtolower', $this->db->getFieldNames('pegawai_pw'));
        if (! in_array('ref_gaji_id', $cols, true)) {
            $this->db->query("ALTER TABLE `pegawai_pw` ADD COLUMN `ref_gaji_id` INT NULL DEFAULT NULL AFTER `potongan`");
        }
        if (! in_array('metode_gaji', $cols, true)) {
            $this->db->query("ALTER TABLE `pegawai_pw` ADD COLUMN `metode_gaji` VARCHAR(20) NOT NULL DEFAULT 'standar' AFTER `ref_gaji_id`");
        }
        if (! in_array('no_sk_gaji', $cols, true)) {
            $this->db->query("ALTER TABLE `pegawai_pw` ADD COLUMN `no_sk_gaji` VARCHAR(120) NULL DEFAULT NULL AFTER `metode_gaji`");
        }
        if (! in_array('catatan_gaji', $cols, true)) {
            $this->db->query("ALTER TABLE `pegawai_pw` ADD COLUMN `catatan_gaji` VARCHAR(255) NULL DEFAULT NULL AFTER `no_sk_gaji`");
        }

        // Seed data awal otomatis jika tabel referensi masih kosong
        $cnt = (int) $this->db->table('ref_standar_gaji')->countAllResults();
        if ($cnt === 0) {
            $now = date('Y-m-d H:i:s');
            $defaults = [
                [
                    'kode_referensi'      => 'STD-GOL-I',
                    'nama_referensi'      => 'Standar Golongan I (SD / Sederajat)',
                    'golru'               => 'I',
                    'jabatan'             => null,
                    'sumber_dana'         => 'SEMUA',
                    'gapok_referensi'     => 2100000,
                    'tunjangan_referensi' => 0,
                    'batas_min'           => 1500000,
                    'batas_maks'          => 3500000,
                    'dasar_hukum'         => 'Standar Acuan Upah PPPK-PW Pemprov Kalsel',
                    'is_active'           => 1,
                    'created_at'          => $now,
                ],
                [
                    'kode_referensi'      => 'STD-GOL-IV',
                    'nama_referensi'      => 'Standar Golongan IV (SMP / Sederajat)',
                    'golru'               => 'IV',
                    'jabatan'             => null,
                    'sumber_dana'         => 'SEMUA',
                    'gapok_referensi'     => 2300000,
                    'tunjangan_referensi' => 0,
                    'batas_min'           => 1500000,
                    'batas_maks'          => 3725000,
                    'dasar_hukum'         => 'Standar Acuan Upah PPPK-PW Pemprov Kalsel',
                    'is_active'           => 1,
                    'created_at'          => $now,
                ],
                [
                    'kode_referensi'      => 'STD-GOL-V',
                    'nama_referensi'      => 'Standar Golongan V (SMA/SMK / D-I — Operator/Teknis)',
                    'golru'               => 'V',
                    'jabatan'             => null,
                    'sumber_dana'         => 'SEMUA',
                    'gapok_referensi'     => 2500000,
                    'tunjangan_referensi' => 0,
                    'batas_min'           => 1800000,
                    'batas_maks'          => 4500000,
                    'dasar_hukum'         => 'Standar Acuan Upah PPPK-PW Pemprov Kalsel',
                    'is_active'           => 1,
                    'created_at'          => $now,
                ],
                [
                    'kode_referensi'      => 'STD-GOL-VII',
                    'nama_referensi'      => 'Standar Golongan VI & VII (D-II / D-III — Tenaga Terampil)',
                    'golru'               => 'VII',
                    'jabatan'             => null,
                    'sumber_dana'         => 'SEMUA',
                    'gapok_referensi'     => 2800000,
                    'tunjangan_referensi' => 0,
                    'batas_min'           => 2000000,
                    'batas_maks'          => 5000000,
                    'dasar_hukum'         => 'Standar Acuan Upah PPPK-PW Pemprov Kalsel',
                    'is_active'           => 1,
                    'created_at'          => $now,
                ],
                [
                    'kode_referensi'      => 'STD-GOL-IX',
                    'nama_referensi'      => 'Standar Golongan IX (S-1 / D-IV — Penata/Ahli Pertama)',
                    'golru'               => 'IX',
                    'jabatan'             => null,
                    'sumber_dana'         => 'SEMUA',
                    'gapok_referensi'     => 3200000,
                    'tunjangan_referensi' => 0,
                    'batas_min'           => 2200000,
                    'batas_maks'          => 6000000,
                    'dasar_hukum'         => 'Standar Acuan Upah PPPK-PW Pemprov Kalsel',
                    'is_active'           => 1,
                    'created_at'          => $now,
                ],
                [
                    'kode_referensi'      => 'STD-GOL-X',
                    'nama_referensi'      => 'Standar Golongan X & XI (Magister S-2 / Doktor S-3)',
                    'golru'               => 'X',
                    'jabatan'             => null,
                    'sumber_dana'         => 'SEMUA',
                    'gapok_referensi'     => 3725000,
                    'tunjangan_referensi' => 0,
                    'batas_min'           => 2500000,
                    'batas_maks'          => 7500000,
                    'dasar_hukum'         => 'Standar Acuan Upah PPPK-PW Pemprov Kalsel',
                    'is_active'           => 1,
                    'created_at'          => $now,
                ],
            ];
            $this->db->table('ref_standar_gaji')->insertBatch($defaults);
        }
    }

    public function getActiveList(): array
    {
        $this->ensureSchema();
        return $this->where('is_active', 1)
            ->orderBy('kode_referensi', 'ASC')
            ->orderBy('gapok_referensi', 'ASC')
            ->findAll();
    }

    public function getAllWithUsageCount(): array
    {
        $this->ensureSchema();
        return $this->db->query("
            SELECT r.*,
                   (SELECT COUNT(*) FROM pegawai_pw p WHERE p.ref_gaji_id = r.id AND p.status_aktif = 'Aktif') AS jumlah_pegawai
            FROM ref_standar_gaji r
            ORDER BY r.is_active DESC, r.kode_referensi ASC
        ")->getResultArray();
    }
}
