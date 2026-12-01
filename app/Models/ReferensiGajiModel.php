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
        if (! in_array('tmt_gaji', $cols, true)) {
            $this->db->query("ALTER TABLE `pegawai_pw` ADD COLUMN `tmt_gaji` DATE NULL DEFAULT NULL AFTER `no_sk_gaji`");
        }

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `pegawai_gaji_logs` (
              `id` INT NOT NULL AUTO_INCREMENT,
              `pegawai_id` INT NOT NULL,
              `nip` VARCHAR(30) DEFAULT NULL,
              `nama` VARCHAR(180) DEFAULT NULL,
              `gapok_lama` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
              `gapok_baru` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
              `tunjangan_lama` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
              `tunjangan_baru` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
              `pajak_lama` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
              `pajak_baru` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
              `iwp_lama` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
              `iwp_baru` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
              `potongan_lama` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
              `potongan_baru` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
              `metode_lama` VARCHAR(20) DEFAULT NULL,
              `metode_baru` VARCHAR(20) DEFAULT NULL,
              `ref_gaji_id_lama` INT DEFAULT NULL,
              `ref_gaji_id_baru` INT DEFAULT NULL,
              `no_sk_gaji` VARCHAR(120) DEFAULT NULL,
              `tmt_gaji` DATE DEFAULT NULL,
              `alasan_perubahan` VARCHAR(255) DEFAULT NULL,
              `sumber_aksi` VARCHAR(30) NOT NULL DEFAULT 'FORM_PEGAWAI',
              `changed_by` INT DEFAULT NULL,
              `changed_by_name` VARCHAR(120) DEFAULT NULL,
              `created_at` DATETIME DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `idx_pegawai_gaji_log` (`pegawai_id`, `created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $logCols = array_map('strtolower', $this->db->getFieldNames('pegawai_gaji_logs'));
        if (! in_array('tmt_gaji', $logCols, true)) {
            $this->db->query("ALTER TABLE `pegawai_gaji_logs` ADD COLUMN `tmt_gaji` DATE NULL DEFAULT NULL AFTER `no_sk_gaji`");
        }

        // Hapus otomatis seed dummy lama (STD-GOL-*) jika belum ada pegawai yang terhubung
        $cnt = (int) $this->db->table('ref_standar_gaji')->countAllResults();
        if ($cnt > 0) {
            $nonDummy = (int) $this->db->query("SELECT COUNT(*) AS c FROM ref_standar_gaji WHERE kode_referensi NOT LIKE 'STD-GOL-%'")->getRow()->c;
            $usedRef  = (int) $this->db->query("SELECT COUNT(*) AS c FROM pegawai_pw WHERE ref_gaji_id IS NOT NULL AND ref_gaji_id > 0")->getRow()->c;
            if ($nonDummy === 0 && $usedRef === 0) {
                $this->db->table('ref_standar_gaji')->truncate();
                $cnt = 0;
            }
        }

        // Bangun referensi otomatis dari daftar gaji pegawai_pw yang sudah ada (tidak membuat nominal fiktif baru)
        if ($cnt === 0) {
            $this->seedFromExistingPegawai();
        }
    }

    /**
     * Hasilkan daftar Referensi Standar Gaji berdasarkan kombinasi gaji eksisting di pegawai_pw
     * dan hubungkan pegawai aktif yang cocok ke referensi tersebut.
     */
    public function seedFromExistingPegawai(): array
    {
        $rows = $this->db->query("
            SELECT
                UPPER(TRIM(COALESCE(golru, ''))) AS golru_norm,
                ROUND(COALESCE(gapok, 0), 2) AS gapok_val,
                ROUND(COALESCE(tunjangan, 0), 2) AS tunj_val,
                COUNT(*) AS jml_pegawai,
                COUNT(DISTINCT NULLIF(TRIM(jabatan), '')) AS cnt_jabatan,
                MAX(NULLIF(TRIM(jabatan), '')) AS sample_jabatan,
                COUNT(DISTINCT COALESCE(sumber_dana, 'APBD')) AS cnt_sd,
                MAX(COALESCE(sumber_dana, 'APBD')) AS sample_sd
            FROM pegawai_pw
            WHERE COALESCE(gapok, 0) > 0
            GROUP BY golru_norm, gapok_val, tunj_val
            ORDER BY jml_pegawai DESC, gapok_val ASC
        ")->getResultArray();

        $now     = date('Y-m-d H:i:s');
        $created = 0;
        $linked  = 0;
        $seq     = 1;

        foreach ($rows as $r) {
            $golruNorm = trim((string) ($r['golru_norm'] ?? ''));
            $gapokVal  = (float) ($r['gapok_val'] ?? 0);
            $tunjVal   = (float) ($r['tunj_val'] ?? 0);
            $jml       = (int) ($r['jml_pegawai'] ?? 0);
            $cntJab    = (int) ($r['cnt_jabatan'] ?? 0);
            $sampleJab = trim((string) ($r['sample_jabatan'] ?? ''));
            $cntSd     = (int) ($r['cnt_sd'] ?? 0);
            $sampleSd  = strtoupper(trim((string) ($r['sample_sd'] ?? 'APBD')));

            $existingRef = $this->db->query("
                SELECT id FROM ref_standar_gaji
                WHERE COALESCE(UPPER(TRIM(golru)), '') = ?
                  AND ROUND(gapok_referensi, 2) = ?
                  AND ROUND(tunjangan_referensi, 2) = ?
                LIMIT 1
            ", [$golruNorm, $gapokVal, $tunjVal])->getRowArray();

            if ($existingRef) {
                $refId = (int) $existingRef['id'];
            } else {
                do {
                    $kode = 'REF-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
                    $seq++;
                    $kodeExists = (int) $this->db->table('ref_standar_gaji')->where('kode_referensi', $kode)->countAllResults() > 0;
                } while ($kodeExists);

                $nama = 'Standar ' . ($golruNorm !== '' ? 'Gol. ' . $golruNorm . ' — ' : '') . 'Rp ' . number_format($gapokVal, 0, ',', '.');
                if ($cntJab === 1 && $sampleJab !== '') {
                    $nama .= ' (' . mb_substr($sampleJab, 0, 55) . ')';
                }

                $this->db->table('ref_standar_gaji')->insert([
                    'kode_referensi'      => $kode,
                    'nama_referensi'      => $nama,
                    'golru'               => $golruNorm !== '' ? $golruNorm : null,
                    'jabatan'             => ($cntJab === 1 && $sampleJab !== '') ? $sampleJab : null,
                    'sumber_dana'         => ($cntSd === 1 && in_array($sampleSd, ['APBD', 'BLUD'], true)) ? $sampleSd : 'SEMUA',
                    'gapok_referensi'     => $gapokVal,
                    'tunjangan_referensi' => $tunjVal,
                    'batas_min'           => null,
                    'batas_maks'          => null,
                    'dasar_hukum'         => 'Daftar gaji pegawai eksisting (' . $jml . ' pegawai)',
                    'is_active'           => 1,
                    'created_at'          => $now,
                ]);
                $refId = (int) $this->db->insertID();
                $created++;
            }

            if ($refId > 0) {
                $this->db->query("
                    UPDATE pegawai_pw
                    SET ref_gaji_id = ?, metode_gaji = 'standar'
                    WHERE COALESCE(UPPER(TRIM(golru)), '') = ?
                      AND ROUND(COALESCE(gapok, 0), 2) = ?
                      AND ROUND(COALESCE(tunjangan, 0), 2) = ?
                      AND (ref_gaji_id IS NULL OR ref_gaji_id = 0)
                ", [$refId, $golruNorm, $gapokVal, $tunjVal]);
                $linked += (int) $this->db->affectedRows();
            }
        }

        return ['created' => $created, 'linked' => $linked];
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

    /**
     * Catat riwayat perubahan komponen gaji pegawai jika terdapat perubahan nilai atau metode.
     */
    public function logGajiChange(array $oldRow, array $newRow, array $meta = []): void
    {
        $this->ensureSchema();
        $isNew = empty($oldRow);

        $gpOld  = round((float) ($oldRow['gapok'] ?? 0), 2);
        $gpNew  = round((float) ($newRow['gapok'] ?? 0), 2);
        $tjOld  = round((float) ($oldRow['tunjangan'] ?? 0), 2);
        $tjNew  = round((float) ($newRow['tunjangan'] ?? 0), 2);
        $pjOld  = round((float) ($oldRow['pajak'] ?? 0), 2);
        $pjNew  = round((float) ($newRow['pajak'] ?? 0), 2);
        $iwOld  = round((float) ($oldRow['iwp'] ?? 0), 2);
        $iwNew  = round((float) ($newRow['iwp'] ?? 0), 2);
        $ptOld  = round((float) ($oldRow['potongan'] ?? 0), 2);
        $ptNew  = round((float) ($newRow['potongan'] ?? 0), 2);
        $mtOld  = (string) ($oldRow['metode_gaji'] ?? 'standar');
        $mtNew  = (string) ($newRow['metode_gaji'] ?? 'standar');
        $rfOld  = ! empty($oldRow['ref_gaji_id']) ? (int) $oldRow['ref_gaji_id'] : null;
        $rfNew  = ! empty($newRow['ref_gaji_id']) ? (int) $newRow['ref_gaji_id'] : null;
        $skOld  = trim((string) ($oldRow['no_sk_gaji'] ?? ''));
        $skNew  = trim((string) ($newRow['no_sk_gaji'] ?? ''));
        $tmtOld = trim((string) ($oldRow['tmt_gaji'] ?? ''));
        $tmtNew = trim((string) ($newRow['tmt_gaji'] ?? ($meta['tmt_gaji'] ?? '')));

        $hasChanged = $isNew
            ? ($gpNew > 0 || $tjNew > 0)
            : ($gpOld !== $gpNew || $tjOld !== $tjNew || $pjOld !== $pjNew || $iwOld !== $iwNew || $ptOld !== $ptNew || $mtOld !== $mtNew || $rfOld !== $rfNew || $skOld !== $skNew || $tmtOld !== $tmtNew);

        if (! $hasChanged) {
            return;
        }

        $pegawaiId = (int) ($meta['pegawai_id'] ?? ($newRow['id'] ?? ($oldRow['id'] ?? 0)));
        if ($pegawaiId <= 0) {
            return;
        }

        $this->db->table('pegawai_gaji_logs')->insert([
            'pegawai_id'       => $pegawaiId,
            'nip'              => (string) ($newRow['nip'] ?? ($oldRow['nip'] ?? '')),
            'nama'             => (string) ($newRow['nama'] ?? ($oldRow['nama'] ?? '')),
            'gapok_lama'       => $gpOld,
            'gapok_baru'       => $gpNew,
            'tunjangan_lama'   => $tjOld,
            'tunjangan_baru'   => $tjNew,
            'pajak_lama'       => $pjOld,
            'pajak_baru'       => $pjNew,
            'iwp_lama'         => $iwOld,
            'iwp_baru'         => $iwNew,
            'potongan_lama'    => $ptOld,
            'potongan_baru'    => $ptNew,
            'metode_lama'      => $isNew ? null : $mtOld,
            'metode_baru'      => $mtNew,
            'ref_gaji_id_lama' => $isNew ? null : $rfOld,
            'ref_gaji_id_baru' => $rfNew,
            'no_sk_gaji'       => $skNew !== '' ? $skNew : null,
            'tmt_gaji'         => $tmtNew !== '' ? $tmtNew : null,
            'alasan_perubahan' => trim((string) ($meta['alasan_perubahan'] ?? ($isNew ? 'Penetapan gaji awal pegawai' : 'Pembaruan komponen gaji'))),
            'sumber_aksi'      => (string) ($meta['sumber_aksi'] ?? ($isNew ? 'INISIALISASI' : 'FORM_PEGAWAI')),
            'changed_by'       => ! empty($meta['changed_by']) ? (int) $meta['changed_by'] : null,
            'changed_by_name'  => trim((string) ($meta['changed_by_name'] ?? 'Sistem')),
            'created_at'       => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Ambil riwayat perubahan gaji untuk satu pegawai.
     */
    public function getGajiHistory(int $pegawaiId, int $limit = 30): array
    {
        $this->ensureSchema();
        return $this->db->query("
            SELECT l.*,
                   r1.kode_referensi AS kode_ref_lama, r1.nama_referensi AS nama_ref_lama,
                   r2.kode_referensi AS kode_ref_baru, r2.nama_referensi AS nama_ref_baru
            FROM pegawai_gaji_logs l
            LEFT JOIN ref_standar_gaji r1 ON r1.id = l.ref_gaji_id_lama
            LEFT JOIN ref_standar_gaji r2 ON r2.id = l.ref_gaji_id_baru
            WHERE l.pegawai_id = ?
            ORDER BY l.id DESC
            LIMIT ?
        ", [$pegawaiId, $limit])->getResultArray();
    }
}
