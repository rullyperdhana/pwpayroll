<?php

namespace App\Models;

use CodeIgniter\Model;

class PptkModel extends Model
{
    protected $table            = 'pptk_settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['tahun', 'nip_pptk', 'nama_pptk', 'pangkat_pptk', 'skpd_id', 'created_at'];

    public function getByYearAndSkpd(int $tahun, ?int $skpdId = null, ?string $search = null, ?array $skpdIds = null): array
    {
        $builder = $this->db->table('pptk_settings p')
            ->select('p.*, s.nama_skpd, s.kode_skpd')
            ->join('skpd s', 's.id_skpd = p.skpd_id', 'inner')
            ->where('p.tahun', $tahun);

        if (! empty($skpdIds)) {
            $builder->whereIn('p.skpd_id', $skpdIds);
        } elseif ($skpdId) {
            $builder->where('p.skpd_id', $skpdId);
        }
        if (! empty($search)) {
            $builder->groupStart()
                ->like('p.nama_pptk', $search)
                ->orLike('p.nip_pptk', $search)
                ->orLike('s.nama_skpd', $search)
                ->groupEnd();
        }

        return $builder->orderBy('s.nama_skpd', 'ASC')
                       ->orderBy('p.nama_pptk', 'ASC')
                       ->get()
                       ->getResultArray();
    }
}
