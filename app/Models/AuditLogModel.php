<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table            = 'audit_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'user_id', 'username', 'role', 'action', 'entity_type', 'entity_id',
        'description', 'old_values', 'new_values', 'ip_address', 'user_agent', 'created_at',
    ];

    public function getFiltered(?string $action = null, ?string $search = null, int $perPage = 30): array
    {
        if (! empty($action)) {
            $this->where('action', $action);
        }
        if (! empty($search)) {
            $this->groupStart()
                 ->like('username', $search)
                 ->orLike('description', $search)
                 ->orLike('ip_address', $search)
                 ->orLike('entity_type', $search)
                 ->groupEnd();
        }

        return $this->orderBy('id', 'DESC')->paginate($perPage, 'default');
    }
}

