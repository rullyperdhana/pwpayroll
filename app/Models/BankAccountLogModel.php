<?php

namespace App\Models;

use CodeIgniter\Model;

class BankAccountLogModel extends Model
{
    protected $table            = 'bank_account_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'employee_id', 'nip', 'nama', 'skpd_id', 'nama_skpd',
        'bank_lama', 'no_rek_lama', 'nama_rek_lama',
        'bank_baru', 'no_rek_baru', 'nama_rek_baru',
        'alasan', 'file_buku_tabungan',
        'changed_by_user_id', 'changed_by_username', 'ip_address', 'created_at',
    ];

    /**
     * Ambil riwayat audit perubahan rekening dengan filter.
     */
    public function getLogs(?int $skpdId = null, ?string $search = null, ?array $skpdIds = null, int $limit = 100): array
    {
        $builder = $this->orderBy('created_at', 'DESC');

        if (! empty($skpdIds)) {
            $builder->whereIn('skpd_id', $skpdIds);
        } elseif ($skpdId) {
            $builder->where('skpd_id', $skpdId);
        }

        if (! empty($search)) {
            $builder->groupStart()
                ->like('nip', $search)
                ->orLike('nama', $search)
                ->orLike('no_rek_lama', $search)
                ->orLike('no_rek_baru', $search)
                ->orLike('nama_skpd', $search)
                ->orLike('changed_by_username', $search)
            ->groupEnd();
        }

        return $builder->findAll($limit);
    }

    /**
     * Ambil riwayat audit perubahan rekening dengan paginasi.
     */
    public function getLogsPaginated(?int $skpdId = null, ?string $search = null, ?array $skpdIds = null, int $perPage = 25): array
    {
        $this->orderBy('created_at', 'DESC');

        if (! empty($skpdIds)) {
            $this->whereIn('skpd_id', $skpdIds);
        } elseif ($skpdId) {
            $this->where('skpd_id', $skpdId);
        }

        if (! empty($search)) {
            $this->groupStart()
                ->like('nip', $search)
                ->orLike('nama', $search)
                ->orLike('no_rek_lama', $search)
                ->orLike('no_rek_baru', $search)
                ->orLike('nama_skpd', $search)
                ->orLike('changed_by_username', $search)
            ->groupEnd();
        }

        return $this->paginate($perPage, 'default');
    }

    /**
     * Deteksi potensi rekening ganda / nomor rekening yang dipakai bersama oleh >1 pegawai.
     */
    public function getDuplicateAccounts(?array $skpdIds = null): array
    {
        $sql = "
            SELECT no_rekening, MAX(nama_bank) as nama_bank, COUNT(*) as total_pegawai,
                   GROUP_CONCAT(CONCAT(nama, ' (NIP: ', nip, ' - ', skpd, ')') SEPARATOR '<br>') as daftar_pegawai
            FROM pegawai_pw
            WHERE status_aktif = 'Aktif'
              AND no_rekening IS NOT NULL
              AND TRIM(no_rekening) != ''
        ";

        $params = [];
        if (! empty($skpdIds)) {
            $ph   = implode(',', array_fill(0, count($skpdIds), '?'));
            $sql .= " AND idskpd IN ({$ph})";
            $params = array_map('intval', $skpdIds);
        }

        $sql .= " GROUP BY no_rekening HAVING COUNT(*) > 1 ORDER BY total_pegawai DESC";

        return $this->db->query($sql, $params)->getResultArray();
    }
}

