<?php

namespace App\Models;

use CodeIgniter\Model;

class SubKegiatanModel extends Model
{
    protected $table            = 'sub_kegiatan';
    protected $primaryKey       = 'id_sub_giat';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_giat', 'kode_sub_giat', 'nama_sub_giat'];

    public function getWithKegiatan(?string $search = null, int $limit = 100): array
    {
        $builder = $this->db->table('sub_kegiatan sk')
            ->select('sk.*, k.kode_giat, k.nama_giat')
            ->join('kegiatan k', 'k.id_giat = sk.id_giat', 'inner');

        if (! empty($search)) {
            $builder->groupStart()
                ->like('sk.kode_sub_giat', $search)
                ->orLike('sk.nama_sub_giat', $search)
                ->orLike('k.kode_giat', $search)
                ->orLike('k.nama_giat', $search)
                ->groupEnd();
        }

        return $builder->orderBy('sk.kode_sub_giat', 'ASC')
                       ->limit($limit)
                       ->get()
                       ->getResultArray();
    }
}

