<?php

namespace App\Models;

use CodeIgniter\Model;

class RkaModel extends Model
{
    protected $table            = 'rka_settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'pptk_id', 'kode_giat', 'nama_giat', 'kode_sub_giat',
        'nama_sub_giat', 'pagu_anggaran', 'tahun', 'created_at',
    ];

    public function getWithDetails(int $tahun, ?int $skpdId = null, ?string $search = null, ?array $skpdIds = null, ?string $sumberDana = null): array
    {
        $sql = "
            SELECT r.*, pt.nama_pptk, pt.nip_pptk, pt.pangkat_pptk, pt.skpd_id,
                   s.nama_skpd, s.kode_skpd, s.sumber_dana,
                   (
                     COALESCE((SELECT SUM(p.total_amount) FROM tb_payment p WHERE p.rka_id = r.id AND p.year = ?), 0) +
                     COALESCE((SELECT SUM(g.total_amount) FROM tb_gaji13 g WHERE g.rka_id = r.id AND g.year = ?), 0) +
                     COALESCE((SELECT SUM(t.total_amount) FROM tb_thr t WHERE t.rka_id = r.id AND t.year = ?), 0)
                   ) AS realisasi_anggaran,
                   (SELECT COUNT(*) FROM tb_payment p2 WHERE p2.rka_id = r.id AND p2.year = ?) AS jumlah_bulan_bayar
            FROM rka_settings r
            JOIN pptk_settings pt ON pt.id = r.pptk_id
            JOIN skpd s ON s.id_skpd = pt.skpd_id
            WHERE r.tahun = ?
        ";
        $params = [$tahun, $tahun, $tahun, $tahun, (string) $tahun];

        if (! empty($skpdIds)) {
            $ph     = implode(',', array_fill(0, count($skpdIds), '?'));
            $sql   .= " AND pt.skpd_id IN ({$ph})";
            foreach ($skpdIds as $sid) {
                $params[] = (int) $sid;
            }
        } elseif ($skpdId) {
            $sql .= " AND pt.skpd_id = ?";
            $params[] = $skpdId;
        }

        if ($sumberDana !== null && in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $sql .= " AND s.sumber_dana = ?";
            $params[] = $sumberDana;
        }

        if (! empty($search)) {
            $sql .= " AND (r.nama_sub_giat LIKE ? OR r.kode_sub_giat LIKE ? OR s.nama_skpd LIKE ? OR pt.nama_pptk LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $sql .= " ORDER BY s.kode_skpd ASC, r.kode_sub_giat ASC";

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function findDetail(int $id): ?array
    {
        return $this->db->table('rka_settings r')
            ->select('r.*, pt.nama_pptk, pt.nip_pptk, pt.pangkat_pptk, pt.skpd_id, s.nama_skpd, s.kode_skpd, s.sumber_dana')
            ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
            ->join('skpd s', 's.id_skpd = pt.skpd_id', 'inner')
            ->where('r.id', $id)
            ->get()
            ->getRowArray();
    }

    /**
     * Calculate real-time budget usage (Gaji Bulanan + Gaji-13 + THR) against RKA Pagu.
     *
     * @return array{pagu:float, realisasi:float, sisa:float, persen:float}
     */
    public function getBudgetSummary(int $rkaId, int $year): array
    {
        $rka  = $this->find($rkaId);
        $pagu = (float) ($rka['pagu_anggaran'] ?? 0);

        $row = $this->db->query(
            "SELECT
               COALESCE((SELECT SUM(total_amount) FROM tb_payment WHERE rka_id = ? AND year = ?), 0) +
               COALESCE((SELECT SUM(total_amount) FROM tb_gaji13 WHERE rka_id = ? AND year = ?), 0) +
               COALESCE((SELECT SUM(total_amount) FROM tb_thr WHERE rka_id = ? AND year = ?), 0) AS used_total",
            [$rkaId, $year, $rkaId, $year, $rkaId, $year]
        )->getRowArray();

        $realisasi = (float) ($row['used_total'] ?? 0);
        $sisa      = $pagu - $realisasi;
        $persen    = $pagu > 0 ? round(($realisasi / $pagu) * 100, 2) : 0.0;

        return [
            'pagu'      => $pagu,
            'realisasi' => $realisasi,
            'sisa'      => $sisa,
            'persen'    => $persen,
        ];
    }

    /**
     * Dapatkan ringkasan pagu & realisasi berdasarkan SKPD, Kode Sub-Kegiatan, dan Tahun.
     */
    public function getBudgetGuard(int $skpdId, string $kodeSubGiat, int $year): array
    {
        $row = $this->db->table('rka_settings r')
            ->select('r.id')
            ->join('pptk_settings pt', 'pt.id = r.pptk_id', 'inner')
            ->where('pt.skpd_id', $skpdId)
            ->where('r.kode_sub_giat', $kodeSubGiat)
            ->where('r.tahun', $year)
            ->get()
            ->getRowArray();

        if ($row && ! empty($row['id'])) {
            return $this->getBudgetSummary((int) $row['id'], $year);
        }

        return [
            'pagu'      => 0.0,
            'realisasi' => 0.0,
            'sisa'      => 0.0,
            'persen'    => 0.0,
        ];
    }
}
