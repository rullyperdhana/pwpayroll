<?php

namespace App\Libraries;

use App\Models\SystemSettingModel;

/**
 * Klien Single Sign-On (SSO) Google berbasis OAuth 2.0 / OpenID Connect.
 * Mendukung konfigurasi via database (system_settings) maupun .env
 * (GOOGLE_SSO_CLIENT_ID & GOOGLE_SSO_CLIENT_SECRET).
 */
class GoogleSsoClient
{
    public const AUTH_URL     = 'https://accounts.google.com/o/oauth2/v2/auth';
    public const TOKEN_URL    = 'https://oauth2.googleapis.com/token';
    public const USERINFO_URL = 'https://openidconnect.googleapis.com/v1/userinfo';

    /**
     * Ambil konfigurasi aktif Google SSO.
     *
     * @return array{enabled: bool, client_id: string, client_secret: string, allowed_domains: list<string>, allowed_domains_raw: string}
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

        $clientId     = trim((string) ($sysSettings['google_sso_client_id'] ?? ''));
        $clientSecret = trim((string) ($sysSettings['google_sso_client_secret'] ?? ''));
        $domainsRaw   = trim((string) ($sysSettings['google_sso_allowed_domains'] ?? ''));

        if ($clientId === '') {
            $clientId = trim((string) (getenv('GOOGLE_SSO_CLIENT_ID') ?: ($_ENV['GOOGLE_SSO_CLIENT_ID'] ?? '')));
        }
        if ($clientSecret === '') {
            $clientSecret = trim((string) (getenv('GOOGLE_SSO_CLIENT_SECRET') ?: ($_ENV['GOOGLE_SSO_CLIENT_SECRET'] ?? '')));
        }

        $flagVal = $sysSettings['google_sso_enabled'] ?? null;
        if ($flagVal === null) {
            $enabled = ($clientId !== '' && $clientSecret !== '');
        } else {
            $enabled = ($flagVal === '1') && ($clientId !== '' && $clientSecret !== '');
        }

        $allowedDomains = [];
        if ($domainsRaw !== '') {
            foreach (preg_split('/[\s,;]+/', strtolower($domainsRaw)) ?: [] as $dom) {
                $dom = ltrim(trim($dom), '@');
                if ($dom !== '') {
                    $allowedDomains[] = $dom;
                }
            }
            $allowedDomains = array_values(array_unique($allowedDomains));
        }

        return [
            'enabled'             => $enabled,
            'client_id'           => $clientId,
            'client_secret'       => $clientSecret,
            'allowed_domains'     => $allowedDomains,
            'allowed_domains_raw' => $domainsRaw,
        ];
    }

    public static function isEnabled(?array $sysSettings = null): bool
    {
        return self::getConfig($sysSettings)['enabled'];
    }

    public static function getRedirectUri(): string
    {
        return site_url('auth/google/callback');
    }

    /**
     * Susun URL otorisasi Google OAuth 2.0.
     */
    public static function buildAuthUrl(string $state, ?array $sysSettings = null): string
    {
        $cfg = self::getConfig($sysSettings);
        $params = [
            'client_id'     => $cfg['client_id'],
            'redirect_uri'  => self::getRedirectUri(),
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
            'access_type'   => 'online',
        ];

        return self::AUTH_URL . '?' . http_build_query($params);
    }

    /**
     * Tukar authorization code dengan access_token dan ambil profil user terverifikasi.
     *
     * @return array{success: bool, message?: string, email?: string, name?: string, sub?: string, picture?: string}
     */
    public static function exchangeCodeAndGetUser(string $code, ?array $sysSettings = null): array
    {
        $cfg = self::getConfig($sysSettings);
        if (! $cfg['enabled']) {
            return ['success' => false, 'message' => 'Login SSO Google belum diaktifkan oleh Administrator.'];
        }

        $code = trim($code);
        if ($code === '') {
            return ['success' => false, 'message' => 'Kode otorisasi Google tidak ditemukan.'];
        }

        $tokenBody = http_build_query([
            'code'          => $code,
            'client_id'     => $cfg['client_id'],
            'client_secret' => $cfg['client_secret'],
            'redirect_uri'  => self::getRedirectUri(),
            'grant_type'    => 'authorization_code',
        ]);

        $tokenRaw = self::httpRequest(self::TOKEN_URL, 'POST', $tokenBody, [
            'Content-Type: application/x-www-form-urlencoded',
            'Accept: application/json',
        ]);

        if ($tokenRaw === null) {
            log_message('error', 'Google SSO: gagal menghubungi endpoint token Google.');
            return ['success' => false, 'message' => 'Gagal menghubungi server autentikasi Google. Silakan coba lagi atau gunakan login manual.'];
        }

        $tokenData = json_decode($tokenRaw, true);
        if (! is_array($tokenData) || empty($tokenData['access_token'])) {
            $errDesc = is_array($tokenData) ? (string) ($tokenData['error_description'] ?? ($tokenData['error'] ?? '')) : '';
            log_message('warning', 'Google SSO token error: ' . $errDesc);
            return ['success' => false, 'message' => 'Token otorisasi Google ditolak atau sudah kedaluwarsa. Silakan ulangi login.'];
        }

        $userRaw = self::httpRequest(self::USERINFO_URL, 'GET', null, [
            'Authorization: Bearer ' . $tokenData['access_token'],
            'Accept: application/json',
        ]);

        if ($userRaw === null) {
            log_message('error', 'Google SSO: gagal mengambil userinfo dari Google.');
            return ['success' => false, 'message' => 'Gagal mengambil informasi akun dari Google.'];
        }

        $profile = json_decode($userRaw, true);
        if (! is_array($profile) || empty($profile['email'])) {
            return ['success' => false, 'message' => 'Google tidak mengembalikan alamat email yang valid.'];
        }

        $emailVerified = filter_var($profile['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if (! $emailVerified) {
            return ['success' => false, 'message' => 'Email akun Google Anda belum terverifikasi oleh Google.'];
        }

        $email = strtolower(trim((string) $profile['email']));
        if (! empty($cfg['allowed_domains'])) {
            $parts  = explode('@', $email);
            $domain = strtolower((string) ($parts[1] ?? ''));
            if (! in_array($domain, $cfg['allowed_domains'], true)) {
                return [
                    'success' => false,
                    'message' => 'Domain email (' . $domain . ') tidak diizinkan untuk login SSO pada instansi ini.',
                ];
            }
        }

        return [
            'success' => true,
            'email'   => $email,
            'name'    => trim((string) ($profile['name'] ?? '')),
            'sub'     => trim((string) ($profile['sub'] ?? '')),
            'picture' => trim((string) ($profile['picture'] ?? '')),
        ];
    }

    /**
     * Jalankan HTTP request sederhana via cURL dengan fallback stream context.
     *
     * @param list<string> $headers
     */
    private static function httpRequest(string $url, string $method = 'GET', ?string $body = null, array $headers = []): ?string
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            $opts = [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 10,
                CURLOPT_CONNECTTIMEOUT => 6,
                CURLOPT_HTTPHEADER     => $headers,
            ];
            if ($method === 'POST') {
                $opts[CURLOPT_POST]       = true;
                $opts[CURLOPT_POSTFIELDS] = (string) $body;
            }
            curl_setopt_array($ch, $opts);
            $res = curl_exec($ch);
            curl_close($ch);
            return ($res !== false && $res !== '') ? (string) $res : null;
        }

        $httpOpts = [
            'method'        => $method,
            'header'        => implode("\r\n", $headers) . "\r\n",
            'timeout'       => 10,
            'ignore_errors' => true,
        ];
        if ($method === 'POST' && $body !== null) {
            $httpOpts['content'] = $body;
        }

        $ctx = stream_context_create(['http' => $httpOpts]);
        $res = @file_get_contents($url, false, $ctx);
        return ($res !== false && $res !== '') ? (string) $res : null;
    }
}
