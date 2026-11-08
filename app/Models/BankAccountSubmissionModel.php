<?php

namespace App\Models;

use CodeIgniter\Model;

class BankAccountSubmissionModel extends Model
{
    protected $table            = 'bank_account_submissions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'employee_id',
        'nip',
        'nama',
        'skpd_id',
        'nama_skpd',
        'submission_type',
        'bank_lama',
        'no_rek_lama',
        'nama_rek_lama',
        'no_hp_lama',
        'bank_baru',
        'no_rek_baru',
        'nama_rek_baru',
        'no_hp_baru',
        'alasan',
        'file_buku_tabungan',
        'status',
        'catatan_verifikator',
        'verified_by_user_id',
        'verified_by_username',
        'verified_at',
        'ip_address',
        'user_agent',
        'created_at',
        'updated_at',
    ];

    /**
     * Hitung total pengajuan yang masih berstatus pending.
     */
    public function countPending(?int $skpdId = null, ?array $scopedIds = null): int
    {
        $builder = $this->where('status', 'pending');

        if (! empty($scopedIds)) {
            $builder->whereIn('skpd_id', $scopedIds);
        } elseif ($skpdId) {
            $builder->where('skpd_id', $skpdId);
        }

        return $builder->countAllResults();
    }

    /**
     * Dapatkan daftar pengajuan dengan filter dan paginasi.
     */
    public function getSubmissionsPaginated(
        ?string $status = null,
        ?int $skpdId = null,
        ?string $search = null,
        ?array $scopedIds = null,
        int $perPage = 25
    ): array {
        $this->orderBy('created_at', 'DESC');

        if (! empty($status) && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $this->where('status', $status);
        }

        if (! empty($scopedIds)) {
            $this->whereIn('skpd_id', $scopedIds);
        } elseif ($skpdId) {
            $this->where('skpd_id', $skpdId);
        }

        if (! empty($search)) {
            $this->groupStart()
                ->like('nip', $search)
                ->orLike('nama', $search)
                ->orLike('no_rek_baru', $search)
                ->orLike('no_rek_lama', $search)
                ->orLike('nama_skpd', $search)
                ->orLike('no_hp_baru', $search)
            ->groupEnd();
        }

        return $this->paginate($perPage, 'submissions');
    }

    /**
     * Cek apakah seorang pegawai sedang memiliki pengajuan yang masih 'pending'.
     */
    public function hasPendingSubmission(int $employeeId): bool
    {
        return $this->where('employee_id', $employeeId)
            ->where('status', 'pending')
            ->countAllResults() > 0;
    }

    /**
     * Riwayat pengajuan milik satu pegawai tertentu (untuk Portal Mandiri).
     */
    public function getRecentByEmployee(int $employeeId, int $limit = 10): array
    {
        return $this->where('employee_id', $employeeId)
            ->orderBy('id', 'DESC')
            ->findAll($limit);
    }
}

