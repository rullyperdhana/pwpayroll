<?php

namespace App\Libraries;

use App\Models\AuditLogModel;

class AuditLogger
{
    public static function log(
        string $action,
        string $description,
        ?string $entityType = null,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void {
        try {
            $session = service('session');
            $request = service('request');

            $model = new AuditLogModel();
            $model->insert([
                'user_id'     => $session->get('user_id') ? (int) $session->get('user_id') : null,
                'username'    => $session->get('username') ?: ($session->get('portal_nip') ?: 'guest'),
                'role'        => $session->get('role') ?: ($session->get('portal_logged_in') ? 'pegawai' : 'public'),
                'action'      => $action,
                'entity_type' => $entityType,
                'entity_id'   => $entityId,
                'description' => mb_substr($description, 0, 250),
                'old_values'  => $oldValues !== null ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : null,
                'new_values'  => $newValues !== null ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : null,
                'ip_address'  => method_exists($request, 'getIPAddress') ? $request->getIPAddress() : null,
                'user_agent'  => isset($_SERVER['HTTP_USER_AGENT']) ? mb_substr((string) $_SERVER['HTTP_USER_AGENT'], 0, 250) : null,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            // Never break main business flow if audit log write fails
        }
    }
}

