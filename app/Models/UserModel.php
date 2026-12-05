<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'username', 'email', 'password', 'role', 'has_custom_permissions', 'institution',
        'app_access', 'status', 'must_change_password', 'password_changed_at',
        'upload_file', 'profile_photo',
        'created_at', 'updated_at',
    ];

    public function findByUsernameOrEmail(string $identity): ?array
    {
        return $this->where('username', $identity)
                    ->orWhere('email', $identity)
                    ->first();
    }

    public function getUsersWithSkpd(?string $status = null, ?string $search = null): array
    {
        $builder = $this->db->table('users u')
            ->select('u.id, u.username, u.email, u.role, u.has_custom_permissions, u.institution,
                      u.status, u.upload_file, u.profile_photo, u.created_at, u.updated_at,
                      s.nama_skpd, s.kode_skpd')
            ->join('skpd s', 's.id_skpd = CAST(NULLIF(u.institution, "") AS UNSIGNED)', 'left');

        if (! empty($status)) {
            $builder->where('u.status', $status);
        }
        if (! empty($search)) {
            $builder->groupStart()
                ->like('u.username', $search)
                ->orLike('u.email', $search)
                ->orLike('s.nama_skpd', $search)
                ->groupEnd();
        }

        return $builder->orderBy("FIELD(u.status, 'pending', 'approved', 'rejected')", '', false)
                       ->orderBy('u.id', 'DESC')
                       ->get()
                       ->getResultArray();
    }

    public function countPending(): int
    {
        return (int) $this->where('status', 'pending')->countAllResults();
    }
}

