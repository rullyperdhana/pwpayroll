<?php

namespace App\Libraries;

/**
 * PasswordPolicy
 * Kebijakan kekuatan kata sandi & helper skema Force Change Password (must_change_password).
 */
class PasswordPolicy
{
    public const MIN_LENGTH = 8;

    private static bool $schemaChecked = false;

    /**
     * Validasi kekuatan kata sandi:
     * - Minimal 8 karakter
     * - Minimal 1 huruf besar (A-Z)
     * - Minimal 1 huruf kecil (a-z)
     * - Minimal 1 angka (0-9)
     * - Minimal 1 simbol (!@#$%^&* dll.)
     *
     * @return array{valid: bool, errors: list<string>, message: string}
     */
    public static function validate(string $password): array
    {
        $errors = [];

        if (mb_strlen($password) < self::MIN_LENGTH) {
            $errors[] = 'minimal ' . self::MIN_LENGTH . ' karakter';
        }
        if (! preg_match('/[A-Z]/', $password)) {
            $errors[] = 'minimal 1 huruf besar (A-Z)';
        }
        if (! preg_match('/[a-z]/', $password)) {
            $errors[] = 'minimal 1 huruf kecil (a-z)';
        }
        if (! preg_match('/[0-9]/', $password)) {
            $errors[] = 'minimal 1 angka (0-9)';
        }
        if (! preg_match('/[^A-Za-z0-9\s]/', $password)) {
            $errors[] = 'minimal 1 simbol (!@#$%^&* dll.)';
        }

        if (! empty($errors)) {
            return [
                'valid'   => false,
                'errors'  => $errors,
                'message' => 'Kata sandi belum memenuhi syarat keamanan: harus mengandung ' . implode(', ', $errors) . '.',
            ];
        }

        return [
            'valid'   => true,
            'errors'  => [],
            'message' => '',
        ];
    }

    /**
     * Pastikan kolom must_change_password & password_changed_at tersedia pada tabel users.
     */
    public static function ensureSchemaColumn(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            $db = \Config\Database::connect();
            if (! $db->tableExists('users')) {
                return;
            }
            if (! $db->fieldExists('must_change_password', 'users')) {
                $db->query("ALTER TABLE `users` ADD COLUMN `must_change_password` TINYINT(1) NOT NULL DEFAULT 0 AFTER `status`");
            }
            if (! $db->fieldExists('password_changed_at', 'users')) {
                $db->query("ALTER TABLE `users` ADD COLUMN `password_changed_at` DATETIME DEFAULT NULL AFTER `must_change_password`");
            }
        } catch (\Throwable $e) {
            log_message('warning', '[PasswordPolicy] Gagal memastikan kolom must_change_password: ' . $e->getMessage());
        }
    }
}
