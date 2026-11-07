<?php

namespace App\Models;

use CodeIgniter\Model;

class WaNotificationLogModel extends Model
{
    protected $table            = 'wa_notification_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'payment_type', 'payment_id', 'employee_id',
        'nip', 'nama', 'no_hp', 'pesan',
        'status', 'response', 'sent_at', 'created_at',
    ];

    /**
     * Dapatkan riwayat notifikasi WA untuk pembayaran tertentu.
     */
    public function getLogsByPayment(string $type, int $paymentId, int $limit = 150): array
    {
        return $this->where('payment_type', $type)
            ->where('payment_id', $paymentId)
            ->orderBy('id', 'DESC')
            ->findAll($limit);
    }

    /**
     * Dapatkan ringkasan statistik kirim WA (total, sent, failed, pending).
     */
    public function getStatsByPayment(string $type, int $paymentId): array
    {
        $row = $this->select("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent_count,
            SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_count,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count
        ")
        ->where('payment_type', $type)
        ->where('payment_id', $paymentId)
        ->first();

        return [
            'total'   => (int) ($row['total'] ?? 0),
            'sent'    => (int) ($row['sent_count'] ?? 0),
            'failed'  => (int) ($row['failed_count'] ?? 0),
            'pending' => (int) ($row['pending_count'] ?? 0),
        ];
    }
}

