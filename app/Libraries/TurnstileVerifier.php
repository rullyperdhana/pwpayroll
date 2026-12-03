<?php

namespace App\Libraries;

use App\Models\SystemSettingModel;

/**
 * Verifikator Cloudflare Turnstile untuk keamanan halaman login.
 * Mendukung konfigurasi via database (system_settings) maupun .env
 * (TURNSTILE_SITE_KEY & TURNSTILE_SECRET_KEY).
 */
class TurnstileVerifier
{
    public const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    /**
     * Ambil konfigurasi aktif Turnstile.
     *
     * @return array{enabled: bool, site_key: string, secret_key: string}
     */
    public static function getConfig(?array $sysSettings = null): array
    {
        if ($sysSettings === null) {
            try {
                $sysSettings = (new SystemSettingModel())->getMap();
            } catch (\Throwable $e) {
                $sysSettings = [];
            }
        }

        $siteKey   = trim((string) ($sysSettings['turnstile_site_key'] ?? ''));
        $secretKey = trim((string) ($sysSettings['turnstile_secret_key'] ?? ''));

        if ($siteKey === '') {
            $siteKey = trim((string) (getenv('TURNSTILE_SITE_KEY') ?: ($_ENV['TURNSTILE_SITE_KEY'] ?? '')));
        }
        if ($secretKey === '') {
            $secretKey = trim((string) (getenv('TURNSTILE_SECRET_KEY') ?: ($_ENV['TURNSTILE_SECRET_KEY'] ?? '')));
        }

        $flagVal = $sysSettings['turnstile_enabled'] ?? null;
        if ($flagVal === null) {
            // Jika dikonfigurasi via .env tanpa flag DB, aktif otomatis jika key terisi
            $enabled = ($siteKey !== '' && $secretKey !== '');
        } else {
            $enabled = ($flagVal === '1') && ($siteKey !== '' && $secretKey !== '');
        }

        return [
            'enabled'    => $enabled,
            'site_key'   => $siteKey,
            'secret_key' => $secretKey,
        ];
    }

    public static function isEnabled(?array $sysSettings = null): bool
    {
        return self::getConfig($sysSettings)['enabled'];
    }

    public static function getSiteKey(?array $sysSettings = null): string
    {
        return self::getConfig($sysSettings)['site_key'];
    }

    /**
     * Verifikasi token cf-turnstile-response ke server Cloudflare.
     *
     * @return array{success: bool, message: string, codes?: list<string>}
     */
    public static function verify(string $token, string $remoteIp = '', ?array $sysSettings = null): array
    {
        $cfg = self::getConfig($sysSettings);
        if (! $cfg['enabled']) {
            return ['success' => true, 'message' => 'Turnstile tidak aktif.'];
        }

        $token = trim($token);
        if ($token === '') {
            return [
                'success' => false,
                'message' => 'Verifikasi keamanan Cloudflare Turnstile belum selesai. Silakan tunggu atau centang verifikasi terlebih dahulu.',
            ];
        }

        $postFields = http_build_query([
            'secret'   => $cfg['secret_key'],
            'response' => $token,
            'remoteip' => $remoteIp,
        ]);

        $rawResponse = false;
        if (function_exists('curl_init')) {
            $ch = curl_init(self::VERIFY_URL);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $postFields,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 8,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
            ]);
            $rawResponse = curl_exec($ch);
            curl_close($ch);
        } else {
            $ctx = stream_context_create([
                'http' => [
                    'method'  => 'POST',
                    'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
                    'content' => $postFields,
                    'timeout' => 8,
                ],
            ]);
            $rawResponse = @file_get_contents(self::VERIFY_URL, false, $ctx);
        }

        if ($rawResponse === false || $rawResponse === '') {
            log_message('error', 'Cloudflare Turnstile: gagal menghubungi endpoint siteverify.');
            return [
                'success' => false,
                'message' => 'Gagal menghubungi server verifikasi Cloudflare Turnstile. Silakan muat ulang halaman dan coba lagi.',
            ];
        }

        $decoded = json_decode((string) $rawResponse, true);
        if (! is_array($decoded) || empty($decoded['success'])) {
            $codes = is_array($decoded['error-codes'] ?? null) ? $decoded['error-codes'] : [];
            log_message('warning', 'Cloudflare Turnstile gagal: ' . implode(', ', $codes));
            return [
                'success' => false,
                'message' => 'Verifikasi keamanan Cloudflare Turnstile tidak valid atau kedaluwarsa. Silakan coba kembali.',
                'codes'   => $codes,
            ];
        }

        return ['success' => true, 'message' => 'OK'];
    }
}
