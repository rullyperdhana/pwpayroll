<?php

namespace App\Models;

use CodeIgniter\Model;

class NipChangeLogModel extends Model
{
    protected $table            = 'nip_change_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'employee_id',
        'nip_lama',
        'nip_baru',
        'nama_pegawai',
        'skpd_id',
        'nama_skpd',
        'alasan',
        'no_sk_bkn',
        'tgl_sk_bkn',
        'berkas_sk',
        'jumlah_realisasi_terkait',
        'detail_realisasi',
        'changed_by_user_id',
        'changed_by_username',
        'ip_address',
        'created_at',
    ];

    /**
     * Get paginated logs with optional search by NIP or employee name.
     */
    public function getLogs(?string $search = null, int $perPage = 25): array
    {
        if (! empty($search)) {
            $this->groupStart()
                ->like('nip_lama', $search)
                ->orLike('nip_baru', $search)
                ->orLike('nama_pegawai', $search)
                ->orLike('no_sk_bkn', $search)
                ->orLike('nama_skpd', $search)
                ->groupEnd();
        }

        return $this->orderBy('created_at', 'DESC')
            ->paginate($perPage, 'default');
    }
}

