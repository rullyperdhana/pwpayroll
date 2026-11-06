<?php

namespace App\Models;

use CodeIgniter\Model;

class MutasiModel extends Model
{
    protected $table            = 'riwayat_mutasi_pegawai';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'pegawai_id', 'nip', 'nama_pegawai', 'jenis_perubahan',
        'dari_skpd_id', 'ke_skpd_id', 'status_sebelum', 'status_sesudah',
        'no_sk', 'tgl_sk', 'file_sk', 'tgl_efektif', 'keterangan', 'created_by', 'created_at',
    ];

    public function getList(?array $allowedSkpdIds = null, ?string $search = null, int $limit = 200): array
    {
        $builder = $this->db->table('riwayat_mutasi_pegawai m')
            ->select('m.*, s1.nama_skpd AS nama_skpd_asal, s2.nama_skpd AS nama_skpd_tujuan, u.username AS dibuat_oleh')
            ->join('skpd s1', 's1.id_skpd = m.dari_skpd_id', 'left')
            ->join('skpd s2', 's2.id_skpd = m.ke_skpd_id', 'left')
            ->join('users u', 'u.id = m.created_by', 'left');

        if (! empty($allowedSkpdIds)) {
            $builder->groupStart()
                ->whereIn('m.dari_skpd_id', $allowedSkpdIds)
                ->orWhereIn('m.ke_skpd_id', $allowedSkpdIds)
                ->groupEnd();
        }

        if (! empty($search)) {
            $builder->groupStart()
                ->like('m.nip', $search)
                ->orLike('m.nama_pegawai', $search)
                ->orLike('m.no_sk', $search)
                ->orLike('m.keterangan', $search)
                ->groupEnd();
        }

        return $builder->orderBy('m.id', 'DESC')
                       ->limit($limit)
                       ->get()
                       ->getResultArray();
    }
}

