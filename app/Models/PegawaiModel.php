<?php

namespace App\Models;

use CodeIgniter\Model;

class PegawaiModel extends Model
{
    protected $table            = 'pegawai_pw';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'idskpd', 'nip', 'nama', 'tempat_lahir', 'tgl_lahir', 'jk', 'status',
        'agama', 'nik', 'golru', 'tmt_golru', 'jabatan', 'eselon', 'jenis_jabatan',
        'tmt_jabatan', 'skpd', 'upt', 'satker', 'mk_thn', 'mk_bln', 'tk_ijazah',
        'nm_pendidikan', 'th_lulus', 'usia', 'usia_bup', 'keterangan',
        'no_rekening', 'nama_bank', 'nama_rekening', 'npwp', 'no_bpjs', 'no_hp',
        'status_ptkp', 'status_aktif', 'sumber_dana', 'tgl_nonaktif',
        'no_sk_pensiun', 'tgl_sk_pensiun', 'tmt_pensiun', 'file_sk_pensiun',
        'gapok', 'tunjangan', 'pajak', 'iwp', 'potongan',
        'ref_gaji_id', 'metode_gaji', 'no_sk_gaji', 'tmt_gaji', 'catatan_gaji',
        'created_at', 'updated_at',
    ];

    public function getFiltered(
        ?int $skpdId = null,
        ?string $search = null,
        int $perPage = 25,
        ?array $skpdIds = null,
        ?string $statusAktif = null,
        ?string $sumberDana = null
    ): array {
        $this->select('
            pegawai_pw.id, pegawai_pw.idskpd, pegawai_pw.nip, pegawai_pw.nama, pegawai_pw.nik,
            pegawai_pw.jabatan, pegawai_pw.golru, pegawai_pw.skpd, pegawai_pw.upt, pegawai_pw.satker,
            pegawai_pw.status_ptkp, pegawai_pw.status_aktif, pegawai_pw.sumber_dana, pegawai_pw.no_rekening, pegawai_pw.nama_bank,
            pegawai_pw.nama_rekening, pegawai_pw.npwp, pegawai_pw.no_bpjs, pegawai_pw.gapok,
            pegawai_pw.tunjangan, pegawai_pw.potongan, pegawai_pw.pajak, pegawai_pw.iwp,
            pegawai_pw.ref_gaji_id, pegawai_pw.metode_gaji, pegawai_pw.no_sk_gaji, pegawai_pw.tmt_gaji, pegawai_pw.catatan_gaji,
            pegawai_pw.no_sk_pensiun, pegawai_pw.tgl_sk_pensiun, pegawai_pw.tmt_pensiun,
            pegawai_pw.file_sk_pensiun, pegawai_pw.tgl_nonaktif, pegawai_pw.tgl_lahir,
            skpd.nama_skpd
        ')
             ->join('skpd', 'skpd.id_skpd = pegawai_pw.idskpd', 'left');

        if (! empty($skpdIds)) {
            $this->whereIn('pegawai_pw.idskpd', $skpdIds);
        } elseif ($skpdId) {
            $this->where('pegawai_pw.idskpd', $skpdId);
        }

        if (! empty($statusAktif)) {
            if ($statusAktif === 'nonaktif_all') {
                $this->where('pegawai_pw.status_aktif !=', 'Aktif');
            } else {
                $this->where('pegawai_pw.status_aktif', $statusAktif);
            }
        }

        if (! empty($sumberDana) && in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $this->where('pegawai_pw.sumber_dana', $sumberDana);
        }

        if (! empty($search)) {
            $this->groupStart()
                 ->like('pegawai_pw.nip', $search)
                 ->orLike('pegawai_pw.nama', $search)
                 ->orLike('pegawai_pw.nik', $search)
                 ->orLike('pegawai_pw.jabatan', $search)
                 ->orLike('pegawai_pw.upt', $search)
                 ->orLike('pegawai_pw.satker', $search)
                 ->orLike('pegawai_pw.no_rekening', $search)
                 ->groupEnd();
        }

        return $this->orderBy('pegawai_pw.nama', 'ASC')->paginate($perPage, 'default');
    }

    public function getAllForExport(
        ?int $skpdId = null,
        ?string $search = null,
        ?array $skpdIds = null,
        ?string $statusAktif = null,
        ?string $sumberDana = null
    ): array {
        $builder = $this->db->table('pegawai_pw p')
            ->select('p.*, s.nama_skpd')
            ->join('skpd s', 's.id_skpd = p.idskpd', 'left');

        if (! empty($skpdIds)) {
            $builder->whereIn('p.idskpd', $skpdIds);
        } elseif ($skpdId) {
            $builder->where('p.idskpd', $skpdId);
        }

        if (! empty($statusAktif)) {
            if ($statusAktif === 'nonaktif_all') {
                $builder->where('p.status_aktif !=', 'Aktif');
            } else {
                $builder->where('p.status_aktif', $statusAktif);
            }
        }

        if (! empty($sumberDana) && in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $builder->where('p.sumber_dana', $sumberDana);
        }

        if (! empty($search)) {
            $builder->groupStart()
                ->like('p.nip', $search)
                ->orLike('p.nama', $search)
                ->orLike('p.nik', $search)
                ->orLike('p.jabatan', $search)
                ->orLike('p.upt', $search)
                ->orLike('p.satker', $search)
                ->orLike('p.no_rekening', $search)
                ->groupEnd();
        }

        return $builder->orderBy('s.kode_skpd', 'ASC')
                       ->orderBy('p.nama', 'ASC')
                       ->get()
                       ->getResultArray();
    }

    public function getBySkpd(int $skpdId, bool $onlyActive = true): array
    {
        $builder = $this->where('idskpd', $skpdId);
        if ($onlyActive) {
            $builder->where('status_aktif', 'Aktif');
        }
        return $builder->orderBy('nama', 'ASC')->findAll();
    }

    /**
     * Find active employees reaching Batas Usia Pensiun (BUP) in or before $targetYear.
     *
     * @param list<int>|null $allowedSkpdIds
     * @return list<array<string, mixed>>
     */
    public function getBupWarnings(int $targetYear, ?array $allowedSkpdIds = null, int $limit = 60, int $defaultBupAge = 58): array
    {
        $bupAgeSql = ($defaultBupAge >= 40 && $defaultBupAge <= 75) ? $defaultBupAge : 58;
        $params    = [$targetYear];
        $skpdWhere = '';
        if (! empty($allowedSkpdIds)) {
            $placeholders = implode(',', array_fill(0, count($allowedSkpdIds), '?'));
            $skpdWhere    = " AND p.idskpd IN ({$placeholders})";
            foreach ($allowedSkpdIds as $sid) {
                $params[] = (int) $sid;
            }
        }
        $params[] = $limit;

        $sql = "
            SELECT p.id, p.nip, p.nama, p.tgl_lahir, p.jabatan, p.idskpd, p.gapok,
                   COALESCE(NULLIF(CAST(p.usia_bup AS UNSIGNED), 0), {$bupAgeSql}) AS bup_age,
                   DATE_ADD(p.tgl_lahir, INTERVAL COALESCE(NULLIF(CAST(p.usia_bup AS UNSIGNED), 0), {$bupAgeSql}) YEAR) AS tgl_bup,
                   s.nama_skpd
            FROM pegawai_pw p
            LEFT JOIN skpd s ON s.id_skpd = p.idskpd
            WHERE p.status_aktif = 'Aktif'
              AND p.tgl_lahir IS NOT NULL
              AND YEAR(p.tgl_lahir) > 1940
              AND YEAR(DATE_ADD(p.tgl_lahir, INTERVAL COALESCE(NULLIF(CAST(p.usia_bup AS UNSIGNED), 0), {$bupAgeSql}) YEAR)) <= ?
              {$skpdWhere}
            ORDER BY tgl_bup ASC
            LIMIT ?
        ";

        return $this->db->query($sql, $params)->getResultArray();
    }
}
