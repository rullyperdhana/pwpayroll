<?php

if (! function_exists('rupiah')) {
    function rupiah($angka, bool $prefix = true): string
    {
        $val = (float) ($angka ?? 0);
        $formatted = number_format($val, 0, ',', '.');
        return $prefix ? 'Rp ' . $formatted : $formatted;
    }
}

if (! function_exists('bulan_indo')) {
    function bulan_indo(int $bulan): string
    {
        $list = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        return $list[$bulan] ?? '-';
    }
}

if (! function_exists('nama_bulan')) {
    function nama_bulan(int $bulan): string
    {
        return bulan_indo($bulan);
    }
}

if (! function_exists('tgl_indo')) {
    function tgl_indo(?string $tanggal): string
    {
        if (empty($tanggal) || $tanggal === '0000-00-00') {
            return '-';
        }
        $ts = strtotime($tanggal);
        if (! $ts) {
            return $tanggal;
        }
        return (int) date('d', $ts) . ' ' . bulan_indo((int) date('n', $ts)) . ' ' . date('Y', $ts);
    }
}

if (! function_exists('terbilang_kata')) {
    function terbilang_kata(float $nilai): string
    {
        $nilai = abs(floor($nilai));
        $huruf = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
        if ($nilai < 12) {
            return $huruf[(int) $nilai];
        }
        if ($nilai < 20) {
            return terbilang_kata($nilai - 10) . ' Belas';
        }
        if ($nilai < 100) {
            return trim(terbilang_kata(floor($nilai / 10)) . ' Puluh ' . terbilang_kata(fmod($nilai, 10)));
        }
        if ($nilai < 200) {
            return trim('Seratus ' . terbilang_kata($nilai - 100));
        }
        if ($nilai < 1000) {
            return trim(terbilang_kata(floor($nilai / 100)) . ' Ratus ' . terbilang_kata(fmod($nilai, 100)));
        }
        if ($nilai < 2000) {
            return trim('Seribu ' . terbilang_kata($nilai - 1000));
        }
        if ($nilai < 1000000) {
            return trim(terbilang_kata(floor($nilai / 1000)) . ' Ribu ' . terbilang_kata(fmod($nilai, 1000)));
        }
        if ($nilai < 1000000000) {
            return trim(terbilang_kata(floor($nilai / 1000000)) . ' Juta ' . terbilang_kata(fmod($nilai, 1000000)));
        }
        if ($nilai < 1000000000000) {
            return trim(terbilang_kata(floor($nilai / 1000000000)) . ' Miliar ' . terbilang_kata(fmod($nilai, 1000000000)));
        }
        return trim(terbilang_kata(floor($nilai / 1000000000000)) . ' Triliun ' . terbilang_kata(fmod($nilai, 1000000000000)));
    }
}

if (! function_exists('terbilang')) {
    function terbilang($nilai): string
    {
        $n = (float) ($nilai ?? 0);
        if ($n <= 0) {
            return 'Nol Rupiah';
        }
        return trim(preg_replace('/\s+/', ' ', terbilang_kata($n))) . ' Rupiah';
    }
}

if (! function_exists('parse_kop_fields')) {
    /**
     * Pecah data kop_surat menjadi 5 field terstruktur sesuai standar Tata Naskah Dinas Pemprov Kalsel:
     * - line1: Pemerintah Daerah (Baris 1)
     * - line2: Nama SKPD / Badan / Dinas (mendukung 1-2 baris via Enter)
     * - line3: Alamat Jalan & Kota
     * - line4: Keterangan Kawasan / Kompleks / Kode Pos (opsional)
     * - line5: Laman / Website, Pos-el / Email, Telepon (opsional)
     *
     * @return array{line1: string, line2: string, line3: string, line4: string, line5: string}
     */
    function parse_kop_fields(?string $kopSurat, string $fallbackSkpd = ''): array
    {
        $default1 = 'PEMERINTAH PROVINSI KALIMANTAN SELATAN';
        $default2 = $fallbackSkpd ?: 'SATUAN KERJA PERANGKAT DAERAH';
        $default3 = 'Jalan Dharma Praja Banjarbaru, Kalimantan Selatan';
        $default4 = '(Kawasan Perkantoran Pemerintah Provinsi Kalimantan Selatan)';
        $default5 = '';

        if (empty($kopSurat)) {
            return [
                'line1' => $default1,
                'line2' => $default2,
                'line3' => $default3,
                'line4' => $default4,
                'line5' => $default5,
            ];
        }

        $parts = explode('|', $kopSurat);
        $l1    = trim($parts[0] ?? '') ?: $default1;
        $l2    = trim($parts[1] ?? '') ?: $default2;

        if (count($parts) >= 4) {
            $l3 = trim($parts[2] ?? '');
            $l4 = trim($parts[3] ?? '');
            $l5 = trim($parts[4] ?? '');
        } else {
            $rawAddr = trim($parts[2] ?? '');
            $addrLines = $rawAddr !== '' ? preg_split('/\r\n|\r|\n/', $rawAddr) : [];
            $l3 = trim($addrLines[0] ?? '') ?: $default3;
            $l4 = trim($addrLines[1] ?? '');
            $l5 = trim($addrLines[2] ?? '');
        }

        return [
            'line1' => $l1,
            'line2' => $l2,
            'line3' => $l3,
            'line4' => $l4,
            'line5' => $l5,
        ];
    }
}

if (! function_exists('parse_kop')) {
    function parse_kop(?string $kopSurat, string $fallbackSkpd = ''): array
    {
        $f = parse_kop_fields($kopSurat, $fallbackSkpd);
        $bottomLines = array_values(array_filter(
            [$f['line3'], $f['line4'], $f['line5']],
            static fn (string $v): bool => $v !== ''
        ));
        $kop3 = ! empty($bottomLines)
            ? implode("\n", $bottomLines)
            : 'Kawasan Perkantoran Pemerintah Provinsi Kalimantan Selatan, Banjarbaru';

        return [$f['line1'], $f['line2'], $kop3];
    }
}

if (! function_exists('get_report_logo_url')) {
    function get_report_logo_url(?array $reportSetting = null): string
    {
        $toUrl = static function (string $p): string {
            $p = ltrim($p, '/');
            return function_exists('base_url') ? base_url($p) : '/' . $p;
        };

        // 1. SKPD-specific logo from report_settings
        if (! empty($reportSetting['logo_kop'])) {
            $path = ltrim((string) $reportSetting['logo_kop'], '/');
            if (is_file(FCPATH . $path)) {
                return $toUrl($path);
            }
        }

        // 2. Global system setting app_logo
        static $globalLogo = null;
        if ($globalLogo === null) {
            try {
                if (class_exists('\\Config\\Database')) {
                    $db = \Config\Database::connect();
                    $row = $db->table('system_settings')->where('key_name', 'app_logo')->get()->getRowArray();
                    if ($row && ! empty($row['val'])) {
                        $globalLogo = ltrim((string) $row['val'], '/');
                    } else {
                        $globalLogo = 'assets/img/logo-kalsel.png';
                    }
                } else {
                    $globalLogo = 'assets/img/logo-kalsel.png';
                }
            } catch (\Throwable $e) {
                $globalLogo = 'assets/img/logo-kalsel.png';
            }
        }

        if (! empty($globalLogo) && is_file(FCPATH . $globalLogo)) {
            return $toUrl($globalLogo);
        }

        // 3. Fallback default asset
        if (is_file(FCPATH . 'assets/img/logo-kalsel.png')) {
            return $toUrl('assets/img/logo-kalsel.png');
        }

        return $toUrl('assets/img/logo-kalsel.svg');
    }
}

if (! function_exists('render_report_kop')) {
    function render_report_kop(string $kop1, string $kop2, string $kop3, ?array $reportSetting = null, array $options = []): string
    {
        $escape = static function ($v): string {
            return function_exists('esc') ? esc($v) : htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        };

        $logoUrl    = get_report_logo_url($reportSetting);
        $logoWidth  = (int) ($options['logo_width'] ?? 75);
        $logoHeight = (int) ($options['logo_height'] ?? 80);
        $extraClass = ! empty($options['class']) ? ' ' . $escape($options['class']) : '';
        $extraStyle = ! empty($options['style']) ? $escape($options['style']) : '';

        $html  = '<div class="kop' . $extraClass . '" style="' . $extraStyle . '">';
        $html .= '<table style="width:100%; border:none; border-collapse:collapse; margin:0; padding:0; background:transparent;">';
        $html .= '<tr>';
        $html .= '<td style="width:' . $logoWidth . 'px; text-align:center; vertical-align:middle; padding:0 8px 0 0; border:none;">';
        $html .= '<img src="' . $escape($logoUrl) . '" alt="Logo Pemprov Kalsel" style="max-height:' . $logoHeight . 'px; max-width:' . ($logoWidth - 5) . 'px; object-fit:contain; display:inline-block;">';
        $html .= '</td>';
        $html .= '<td style="text-align:center; vertical-align:middle; border:none; padding:0 6px;">';
        $html .= '<div class="l1" style="line-height:1.2;">' . nl2br($escape($kop1)) . '</div>';
        $html .= '<div class="l2" style="line-height:1.18;">' . nl2br($escape($kop2)) . '</div>';
        $html .= '<div class="l3" style="line-height:1.32;">' . nl2br($escape($kop3)) . '</div>';
        $html .= '</td>';
        $html .= '<td style="width:' . $logoWidth . 'px; border:none; padding:0;"></td>';
        $html .= '</tr>';
        $html .= '</table>';
        $html .= '</div>';

        return $html;
    }
}

if (! function_exists('workflow_label')) {
    function workflow_label(?string $status): string
    {
        return match ($status) {
            'sp2d'            => 'SP2D Cair',
            'verified', 'spm' => 'Terverifikasi SKPD',
            default           => 'Draft SKPD',
        };
    }
}

if (! function_exists('workflow_badge')) {
    function workflow_badge(?string $status): string
    {
        return match ($status) {
            'sp2d'            => '<span class="badge badge-success"><i class="bi bi-check-circle-fill" style="margin-right:4px;"></i>SP2D Cair</span>',
            'verified', 'spm' => '<span class="badge badge-info"><i class="bi bi-shield-check" style="margin-right:4px;"></i>Terverifikasi SKPD</span>',
            default           => '<span class="badge badge-warning"><i class="bi bi-pencil-square" style="margin-right:4px;"></i>Draft SKPD</span>',
        };
    }
}

if (! function_exists('is_draft_status')) {
    function is_draft_status(?string $status): bool
    {
        return empty($status) || $status === 'draft';
    }
}

if (! function_exists('print_draft_watermark')) {
    function print_draft_watermark(?string $status): string
    {
        if (is_draft_status($status)) {
            return '<div class="watermark-draft">DRAF</div>';
        }
        return '';
    }
}

if (! function_exists('print_draft_stamp')) {
    function print_draft_stamp(?string $status): string
    {
        if (is_draft_status($status)) {
            return '<div class="draft-badge-banner">*** DRAF — BELUM DIVERIFIKASI SKPD / TIDAK BERLAKU UNTUK PENCAIRAN ***</div>';
        }
        return '';
    }
}

if (! function_exists('default_paper_size')) {
    function default_paper_size(): string
    {
        return 'A4';
    }
}

if (! function_exists('slip_hmac_secret')) {
    function slip_hmac_secret(): string
    {
        $envKey = (string) env('encryption.key', '');
        return $envKey !== '' ? $envKey : 'PW_PAYROLL_PEMPROV_KALSEL_2027_VERIFY_SECRET_KEY';
    }
}

if (! function_exists('make_slip_token')) {
    /**
     * Generate compact tamper-proof verification token (< 32 chars) for QR Code URL.
     * $docType: 'M' (Monthly Payment), 'G' (Gaji-13), 'T' (THR), 'S' (SKP)
     */
    function make_slip_token(string $docType, int $docId, int $empId): string
    {
        $payload = strtoupper(substr($docType, 0, 1)) . '.' . $docId . '.' . $empId;
        $sig     = substr(hash_hmac('sha256', $payload, slip_hmac_secret()), 0, 12);
        return $payload . '.' . $sig;
    }
}

if (! function_exists('parse_slip_token')) {
    /**
     * @return array{type:string, doc_id:int, emp_id:int}|null
     */
    function parse_slip_token(string $token): ?array
    {
        $parts = explode('.', trim($token));
        if (count($parts) !== 4) {
            return null;
        }
        [$type, $docIdStr, $empIdStr, $sig] = $parts;
        if (! in_array($type, ['M', 'G', 'T', 'S'], true) || ! ctype_digit($docIdStr) || ! ctype_digit($empIdStr)) {
            return null;
        }
        $payload  = $type . '.' . ((int) $docIdStr) . '.' . ((int) $empIdStr);
        $expected = substr(hash_hmac('sha256', $payload, slip_hmac_secret()), 0, 12);
        if (! hash_equals($expected, $sig)) {
            return null;
        }
        return [
            'type'   => $type,
            'doc_id' => (int) $docIdStr,
            'emp_id' => (int) $empIdStr,
        ];
    }
}

if (! function_exists('can_access_menu')) {
    /**
     * Cek apakah pengguna saat ini berhak membuka menu tertentu
     */
    function can_access_menu(string $menuKey, ?int $userId = null, ?string $role = null): bool
    {
        return \App\Libraries\PermissionManager::canAccessMenu($menuKey, $userId, $role);
    }
}

if (! function_exists('can_action')) {
    /**
     * Cek apakah pengguna saat ini berhak melakukan aksi tertentu ('view', 'create', 'edit', 'delete', 'export', 'verify')
     */
    function can_action(string $action, string $menuKey, ?int $userId = null, ?string $role = null): bool
    {
        return \App\Libraries\PermissionManager::can($action, $menuKey, $userId, $role);
    }
}

if (! function_exists('app_version')) {
    /**
     * Mengembalikan versi aplikasi terformat (contoh: 'v2.1.0')
     */
    function app_version(): string
    {
        return defined('APP_VERSION') ? 'v' . APP_VERSION : 'v2.1.0';
    }
}

if (! function_exists('app_build_date')) {
    /**
     * Mengembalikan tanggal rilis/build versi aktif
     */
    function app_build_date(): string
    {
        return defined('APP_BUILD_DATE') ? APP_BUILD_DATE : '2026-11-06';
    }
}

if (! function_exists('app_codename')) {
    /**
     * Mengembalikan codename versi aplikasi
     */
    function app_codename(): string
    {
        return defined('APP_CODENAME') ? APP_CODENAME : 'Bumi Lambung Mangkurat';
    }
}
