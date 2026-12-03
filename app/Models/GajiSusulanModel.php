<?php

namespace App\Models;

use CodeIgniter\Model;

class GajiSusulanModel extends Model
{
    protected $table            = 'tb_gaji_susulan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'rka_id', 'year', 'payment_date', 'dasar_pembayaran',
        'total_employees', 'total_amount', 'nama_penerima', 'jabatan_penerima',
        'notes', 'created_by', 'created_at',
    ];

    public function getList(int $year, ?int $skpdId = null, ?array $skpdIds = null, ?string $sumberDana = null): array
    {
        $builder = $this->db->table('tb_gaji_susulan gs')
            ->select('gs.*, r.kode_sub_giat, r.nama_sub_giat, pt.skpd_id, s.nama_skpd, s.sumber_dana')
            ->join('rka_settings r', 'r.id = gs.rka_id', 'inner')
            ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
            ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
            ->where('gs.year', $year);

        if (! empty($skpdIds)) {
            $builder->whereIn('pt.skpd_id', $skpdIds);
        } elseif ($skpdId) {
            $builder->where('pt.skpd_id', $skpdId);
        }

        if ($sumberDana !== null && in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $builder->where('s.sumber_dana', $sumberDana);
        }

        return $builder->orderBy('gs.id', 'DESC')->get()->getResultArray();
    }

    public function getFullHeader(int $id): ?array
    {
        return $this->db->table('tb_gaji_susulan gs')
            ->select('gs.*, r.kode_giat, r.nama_giat, r.kode_sub_giat, r.nama_sub_giat,
                      pt.skpd_id, pt.nama_pptk, pt.nip_pptk, pt.pangkat_pptk,
                      s.nama_skpd, s.kode_skpd, s.sumber_dana')
            ->join('rka_settings r', 'r.id = gs.rka_id', 'inner')
            ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
            ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
            ->where('gs.id', $id)
            ->get()
            ->getRowArray();
    }

    public function getDetails(int $susulanId): array
    {
        return $this->db->table('tb_gaji_susulan_detail d')
            ->select('d.*, e.nip, e.nama, e.nik, e.jabatan, e.golru, e.sumber_dana, e.upt, e.satker, e.no_rekening, e.nama_bank')
            ->join('pegawai_pw e', 'e.id = d.employee_id', 'inner')
            ->where('d.susulan_id', $susulanId)
            ->orderBy('e.nama', 'ASC')
            ->orderBy('d.periode_year', 'ASC')
            ->orderBy('d.periode_month', 'ASC')
            ->get()
            ->getResultArray();
    }
}
