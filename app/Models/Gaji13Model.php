<?php

namespace App\Models;

use CodeIgniter\Model;

class Gaji13Model extends Model
{
    protected $table            = 'tb_gaji13';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'year', 'rka_id', 'jenis_perhitungan', 'nilai_fix', 'payment_date',
        'total_employees', 'total_amount', 'nama_penerima', 'jabatan_penerima',
        'notes', 'workflow_status', 'no_sp2d', 'tgl_sp2d', 'created_at', 'updated_at',
    ];

    public function getList(int $year, ?int $skpdId = null, ?string $search = null, ?array $skpdIds = null, ?string $sumberDana = null): array
    {
        $builder = $this->db->table('tb_gaji13 g')
            ->select('g.*, r.kode_sub_giat, r.nama_sub_giat, pt.skpd_id, pt.nama_pptk, s.nama_skpd, s.sumber_dana')
            ->join('rka_settings r', 'r.id = g.rka_id', 'inner')
            ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
            ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
            ->where('g.year', $year);

        if (! empty($skpdIds)) {
            $builder->whereIn('pt.skpd_id', $skpdIds);
        } elseif ($skpdId) {
            $builder->where('pt.skpd_id', $skpdId);
        }

        if ($sumberDana !== null && in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $builder->where('s.sumber_dana', $sumberDana);
        }

        if (! empty($search)) {
            $builder->groupStart()
                ->like('s.nama_skpd', $search)
                ->orLike('r.nama_sub_giat', $search)
                ->orLike('g.nama_penerima', $search)
                ->groupEnd();
        }

        return $builder->orderBy('g.id', 'DESC')->get()->getResultArray();
    }

    public function getFullHeader(int $id): ?array
    {
        return $this->db->table('tb_gaji13 g')
            ->select('g.*, r.kode_giat, r.nama_giat, r.kode_sub_giat, r.nama_sub_giat, r.pagu_anggaran,
                      pt.skpd_id, pt.nama_pptk, pt.nip_pptk, pt.pangkat_pptk,
                      s.nama_skpd, s.kode_skpd, s.sumber_dana')
            ->join('rka_settings r', 'r.id = g.rka_id', 'inner')
            ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
            ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
            ->where('g.id', $id)
            ->get()
            ->getRowArray();
    }

    public function getDetails(int $gaji13Id): array
    {
        return $this->db->table('tb_gaji13_detail d')
            ->select('d.*, e.nip, e.nama, e.nik, e.jabatan, e.golru, e.upt, e.satker, e.no_rekening, e.nama_bank, e.nama_rekening, e.npwp, e.sumber_dana')
            ->join('pegawai_pw e', 'e.id = d.employee_id', 'inner')
            ->where('d.gaji13_id', $gaji13Id)
            ->orderBy('e.nama', 'ASC')
            ->get()
            ->getResultArray();
    }
}
