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
     * Menerima parameter ($type, $paymentId) atau ($paymentId, $type).
     */
    public function getLogsByPayment($param1, $param2, int $limit = 150): array
    {
        if (is_numeric($param1)) {
            $paymentId = (int) $param1;
            $type      = (string) $param2;
        } else {
            $type      = (string) $param1;
            $paymentId = (int) $param2;
        }

        return $this->where('payment_type', $type)
            ->where('payment_id', $paymentId)
            ->orderBy('id', 'DESC')
            ->findAll($limit);
    }

    /**
     * Dapatkan ringkasan statistik kirim WA (total, sent, failed, pending, last_sent).
     * Menerima parameter ($type, $paymentId) atau ($paymentId, $type).
     */
    public function getStatsByPayment($param1, $param2): array
    {
        if (is_numeric($param1)) {
            $paymentId = (int) $param1;
            $type      = (string) $param2;
        } else {
            $type      = (string) $param1;
            $paymentId = (int) $param2;
        }

        $row = $this->select("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent_count,
            SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_count,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
            MAX(sent_at) as last_sent
        ")
        ->where('payment_type', $type)
        ->where('payment_id', $paymentId)
        ->first();

        return [
            'total'     => (int) ($row['total'] ?? 0),
            'sent'      => (int) ($row['sent_count'] ?? 0),
            'failed'    => (int) ($row['failed_count'] ?? 0),
            'pending'   => (int) ($row['pending_count'] ?? 0),
            'last_sent' => $row['last_sent'] ?? null,
        ];
    }
}

