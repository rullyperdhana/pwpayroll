<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'tb_payment';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'rka_id', 'month', 'year', 'payment_date', 'total_amount', 'total_employees',
        'notes', 'nama_penerima', 'jabatan_penerima',
        'nip_kepala', 'nama_kepala', 'jabatan_kepala',
        'nip_bendahara', 'nama_bendahara', 'jabatan_bendahara',
        'workflow_status', 'no_spp', 'no_spm', 'no_sp2d', 'tgl_sp2d', 'verified_by', 'verified_at',
        'created_by', 'created_at', 'updated_by', 'updated_at',
    ];

    public function getList(
        int $year,
        ?int $month = null,
        ?int $skpdId = null,
        ?string $search = null,
        int $limit = 300,
        ?array $skpdIds = null,
        ?string $workflowStatus = null,
        ?string $sumberDana = null
    ): array {
        $builder = $this->db->table('tb_payment p')
            ->select('p.*, r.kode_sub_giat, r.nama_sub_giat, r.kode_giat, r.nama_giat, pt.skpd_id, pt.nama_pptk, s.nama_skpd, s.sumber_dana')
            ->join('rka_settings r', 'r.id = p.rka_id', 'inner')
            ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
            ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
            ->where('p.year', $year);

        if ($month) {
            $builder->where('p.month', $month);
        }
        if (! empty($skpdIds)) {
            $builder->whereIn('pt.skpd_id', $skpdIds);
        } elseif ($skpdId) {
            $builder->where('pt.skpd_id', $skpdId);
        }
        if (! empty($workflowStatus)) {
            $builder->where('p.workflow_status', $workflowStatus);
        }
        if (! empty($sumberDana)) {
            $builder->where('s.sumber_dana', $sumberDana);
        }
        if (! empty($search)) {
            $builder->groupStart()
                ->like('s.nama_skpd', $search)
                ->orLike('r.nama_sub_giat', $search)
                ->orLike('r.kode_sub_giat', $search)
                ->orLike('p.nama_penerima', $search)
                ->orLike('p.no_sp2d', $search)
                ->groupEnd();
        }

        return $builder->orderBy('p.month', 'DESC')
                       ->orderBy('p.id', 'DESC')
                       ->limit($limit)
                       ->get()
                       ->getResultArray();
    }

    public function getPaginatedList(
        int $year,
        ?int $month = null,
        ?int $skpdId = null,
        ?string $search = null,
        int $perPage = 25,
        ?array $skpdIds = null,
        ?string $workflowStatus = null,
        ?string $sumberDana = null
    ): array {
        $this->select('tb_payment.*, r.kode_sub_giat, r.nama_sub_giat, r.kode_giat, r.nama_giat, pt.skpd_id, pt.nama_pptk, s.nama_skpd, s.sumber_dana')
            ->join('rka_settings r', 'r.id = tb_payment.rka_id', 'inner')
            ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
            ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
            ->where('tb_payment.year', $year);

        if ($month) {
            $this->where('tb_payment.month', $month);
        }
        if (! empty($skpdIds)) {
            $this->whereIn('pt.skpd_id', $skpdIds);
        } elseif ($skpdId) {
            $this->where('pt.skpd_id', $skpdId);
        }
        if (! empty($workflowStatus)) {
            $this->where('tb_payment.workflow_status', $workflowStatus);
        }
        if (! empty($sumberDana)) {
            $this->where('s.sumber_dana', $sumberDana);
        }
        if (! empty($search)) {
            $this->groupStart()
                ->like('s.nama_skpd', $search)
                ->orLike('r.nama_sub_giat', $search)
                ->orLike('r.kode_sub_giat', $search)
                ->orLike('tb_payment.nama_penerima', $search)
                ->orLike('tb_payment.no_sp2d', $search)
                ->groupEnd();
        }

        return $this->orderBy('tb_payment.month', 'DESC')
                    ->orderBy('tb_payment.id', 'DESC')
                    ->paginate($perPage, 'default');
    }

    public function getTotalsSummary(
        int $year,
        ?int $month = null,
        ?int $skpdId = null,
        ?string $search = null,
        ?array $skpdIds = null,
        ?string $workflowStatus = null,
        ?string $sumberDana = null
    ): array {
        $builder = $this->db->table('tb_payment p')
            ->select('COALESCE(SUM(p.total_amount), 0) AS sum_amount, COALESCE(SUM(p.total_employees), 0) AS sum_employees, COUNT(p.id) AS total_count')
            ->join('rka_settings r', 'r.id = p.rka_id', 'inner')
            ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
            ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
            ->where('p.year', $year);

        if ($month) {
            $builder->where('p.month', $month);
        }
        if (! empty($skpdIds)) {
            $builder->whereIn('pt.skpd_id', $skpdIds);
        } elseif ($skpdId) {
            $builder->where('pt.skpd_id', $skpdId);
        }
        if (! empty($workflowStatus)) {
            $builder->where('p.workflow_status', $workflowStatus);
        }
        if (! empty($sumberDana)) {
            $builder->where('s.sumber_dana', $sumberDana);
        }
        if (! empty($search)) {
            $builder->groupStart()
                ->like('s.nama_skpd', $search)
                ->orLike('r.nama_sub_giat', $search)
                ->orLike('r.kode_sub_giat', $search)
                ->orLike('p.nama_penerima', $search)
                ->orLike('p.no_sp2d', $search)
                ->groupEnd();
        }

        return $builder->get()->getRowArray() ?? ['sum_amount' => 0, 'sum_employees' => 0, 'total_count' => 0];
    }

    /**
     * Rekapitulasi Timeline Pembayaran 12 Bulan (Januari - Desember) per tahun anggaran.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getMonthlyTimelineSummary(
        int $year,
        ?int $skpdId = null,
        ?string $search = null,
        ?array $skpdIds = null,
        ?string $workflowStatus = null,
        ?string $sumberDana = null
    ): array {
        $builder = $this->db->table('tb_payment p')
            ->select("
                p.month,
                COUNT(DISTINCT p.rka_id) AS sub_keg_count,
                COUNT(p.id) AS tx_count,
                COALESCE(SUM(p.total_amount), 0) AS total_amount,
                COALESCE(SUM(p.total_employees), 0) AS total_employees,
                SUM(CASE WHEN p.workflow_status = 'sp2d' THEN 1 ELSE 0 END) AS sp2d_count,
                SUM(CASE WHEN p.workflow_status IN ('verified','spm') THEN 1 ELSE 0 END) AS verified_count,
                SUM(CASE WHEN p.workflow_status IS NULL OR p.workflow_status = 'draft' THEN 1 ELSE 0 END) AS draft_count,
                COALESCE((
                    SELECT SUM(d.iwp)
                    FROM tb_payment_detail d
                    JOIN tb_payment p2 ON p2.id = d.payment_id
                    JOIN rka_settings r2 ON r2.id = p2.rka_id
                    JOIN pptk_settings pt2 ON pt2.id = r2.pptk_id
                    JOIN skpd s2 ON s2.id_skpd = pt2.skpd_id
                    WHERE p2.year = p.year AND p2.month = p.month
                " . ($skpdIds ? " AND pt2.skpd_id IN (" . implode(',', array_map('intval', $skpdIds)) . ")" : ($skpdId ? " AND pt2.skpd_id = " . (int) $skpdId : '')) . "
                " . ($workflowStatus ? " AND p2.workflow_status = " . $this->db->escape($workflowStatus) : '') . "
                " . ($sumberDana ? " AND s2.sumber_dana = " . $this->db->escape($sumberDana) : '') . "
                ), 0) AS total_iwp
            ")
            ->join('rka_settings r', 'r.id = p.rka_id', 'inner')
            ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
            ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
            ->where('p.year', $year);

        if (! empty($skpdIds)) {
            $builder->whereIn('pt.skpd_id', $skpdIds);
        } elseif ($skpdId) {
            $builder->where('pt.skpd_id', $skpdId);
        }
        if (! empty($workflowStatus)) {
            $builder->where('p.workflow_status', $workflowStatus);
        }
        if (! empty($sumberDana)) {
            $builder->where('s.sumber_dana', $sumberDana);
        }
        if (! empty($search)) {
            $builder->groupStart()
                ->like('s.nama_skpd', $search)
                ->orLike('r.nama_sub_giat', $search)
                ->orLike('r.kode_sub_giat', $search)
                ->orLike('p.nama_penerima', $search)
                ->orLike('p.no_sp2d', $search)
                ->groupEnd();
        }

        $rows = $builder->groupBy('p.month')->get()->getResultArray();
        $map  = [];
        for ($m = 1; $m <= 12; $m++) {
            $map[$m] = [
                'month'           => $m,
                'sub_keg_count'   => 0,
                'tx_count'        => 0,
                'total_amount'    => 0.0,
                'total_employees' => 0,
                'total_iwp'       => 0.0,
                'sp2d_count'      => 0,
                'verified_count'  => 0,
                'draft_count'     => 0,
            ];
        }
        foreach ($rows as $r) {
            $m = (int) ($r['month'] ?? 0);
            if ($m >= 1 && $m <= 12) {
                $map[$m] = [
                    'month'           => $m,
                    'sub_keg_count'   => (int) ($r['sub_keg_count'] ?? 0),
                    'tx_count'        => (int) ($r['tx_count'] ?? 0),
                    'total_amount'    => (float) ($r['total_amount'] ?? 0),
                    'total_employees' => (int) ($r['total_employees'] ?? 0),
                    'total_iwp'       => (float) ($r['total_iwp'] ?? 0),
                    'sp2d_count'      => (int) ($r['sp2d_count'] ?? 0),
                    'verified_count'  => (int) ($r['verified_count'] ?? 0),
                    'draft_count'     => (int) ($r['draft_count'] ?? 0),
                ];
            }
        }

        return $map;
    }

    public function getFullHeader(int $id): ?array
    {
        return $this->db->table('tb_payment p')
            ->select('p.*, r.kode_giat, r.nama_giat, r.kode_sub_giat, r.nama_sub_giat, r.pagu_anggaran,
                      pt.skpd_id, pt.nama_pptk, pt.nip_pptk, pt.pangkat_pptk,
                      s.nama_skpd, s.kode_skpd, s.sumber_dana')
            ->join('rka_settings r', 'r.id = p.rka_id', 'inner')
            ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
            ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
            ->where('p.id', $id)
            ->get()
            ->getRowArray();
    }

    public function getDetails(int $paymentId): array
    {
        return $this->db->table('tb_payment_detail d')
            ->select('d.*, e.nip, e.nama, e.nik, e.jabatan, e.golru, e.upt, e.satker, e.sumber_dana,
                      e.no_rekening, e.nama_bank, e.nama_rekening, e.npwp, e.no_bpjs, e.status_ptkp')
            ->join('pegawai_pw e', 'e.id = d.employee_id', 'inner')
            ->where('d.payment_id', $paymentId)
            ->orderBy('e.nama', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getAlreadyPaidMap(int $skpdId, int $month, int $year, ?int $excludePaymentId = null): array
    {
        $map = [];

        // 1. Cek Gaji Bulanan pada bulan & tahun yang sama (termasuk lintas SKPD untuk pegawai di SKPD ini)
        $builder = $this->db->table('tb_payment_detail d')
            ->select('d.employee_id, r.nama_sub_giat, r.kode_sub_giat')
            ->join('tb_payment p', 'p.id = d.payment_id', 'inner')
            ->join('rka_settings r', 'r.id = p.rka_id', 'inner')
            ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
            ->join('pegawai_pw e', 'e.id = d.employee_id', 'left')
            ->groupStart()
                ->where('pt.skpd_id', $skpdId)
                ->orWhere('e.idskpd', $skpdId)
            ->groupEnd()
            ->where('p.month', $month)
            ->where('p.year', $year);

        if ($excludePaymentId) {
            $builder->where('p.id !=', $excludePaymentId);
        }

        foreach ($builder->get()->getResultArray() as $row) {
            $map[(int) $row['employee_id']] = 'Gaji Bulanan (' . $row['kode_sub_giat'] . ' - ' . $row['nama_sub_giat'] . ')';
        }

        // 2. Cek Gaji Susulan pada periode bulan & tahun yang sama agar tidak terjadi pembayaran ganda
        $susulanRows = $this->db->table('tb_gaji_susulan_detail sd')
            ->select('sd.employee_id, r.nama_sub_giat, r.kode_sub_giat')
            ->join('tb_gaji_susulan s', 's.id = sd.susulan_id', 'inner')
            ->join('rka_settings r', 'r.id = s.rka_id', 'inner')
            ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
            ->join('pegawai_pw e', 'e.id = sd.employee_id', 'left')
            ->groupStart()
                ->where('pt.skpd_id', $skpdId)
                ->orWhere('e.idskpd', $skpdId)
            ->groupEnd()
            ->where('sd.periode_month', $month)
            ->where('sd.periode_year', $year)
            ->get()
            ->getResultArray();

        foreach ($susulanRows as $row) {
            $empId = (int) $row['employee_id'];
            if (! isset($map[$empId])) {
                $map[$empId] = 'Gaji Susulan (' . $row['kode_sub_giat'] . ' - ' . $row['nama_sub_giat'] . ')';
            }
        }

        return $map;
    }

    public function getPreviousRkaEmployeeIds(int $rkaId): array
    {
        $lastPayment = $this->where('rka_id', $rkaId)
                            ->orderBy('year', 'DESC')
                            ->orderBy('month', 'DESC')
                            ->first();
        if (! $lastPayment) {
            return [];
        }

        $rows = $this->db->table('tb_payment_detail')
            ->select('employee_id')
            ->where('payment_id', $lastPayment['id'])
            ->get()
            ->getResultArray();

        return array_map(static fn ($r) => (int) $r['employee_id'], $rows);
    }
}
