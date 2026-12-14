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

if (! function_exists('prepare_print_daftar_groups')) {
    /**
     * Saring & kelompokkan daftar detail pembayaran untuk halaman cetak daftar gaji.
     * Default mode: 'per_upt' (pisah halaman otomatis per UPT/Bidang).
     *
     * @param list<array<string, mixed>> $details
     * @param array<string, mixed>|null  $query
     * @return array<string, mixed>
     */
    function prepare_print_daftar_groups(array $details, ?array $query = null): array
    {
        $q = $query ?? $_GET;

        $mode = (string) ($q['mode'] ?? 'per_upt');
        if (! in_array($mode, ['per_upt', 'gabungan'], true)) {
            $mode = 'per_upt';
        }
        $filterUpt = trim((string) ($q['upt'] ?? ''));
        $filterSd  = trim((string) ($q['sumber_dana'] ?? ''));
        $filterJab = trim((string) ($q['jabatan'] ?? ''));

        $hasInduk   = false;
        $uptSet     = [];
        $sdSet      = [];
        $jabSet     = [];
        $uniqueUpts = [];

        foreach ($details as $d) {
            $u  = trim((string) ($d['upt'] ?? ''));
            $sd = strtoupper(trim((string) ($d['sumber_dana'] ?? '')));
            $jb = trim((string) ($d['jabatan'] ?? ''));

            if ($u === '') {
                $hasInduk = true;
                $uniqueUpts['__INDUK__'] = true;
            } else {
                $uptSet[$u] = $u;
                $uniqueUpts['UPT::' . $u] = true;
            }
            if ($sd !== '') {
                $sdSet[$sd] = $sd;
            }
            if ($jb !== '') {
                $jabSet[$jb] = $jb;
            }
        }

        $uptList = array_values($uptSet);
        sort($uptList, SORT_NATURAL | SORT_FLAG_CASE);
        $uptOptions = [];
        if ($hasInduk) {
            $uptOptions['__INDUK__'] = 'Induk SKPD (Tanpa UPT)';
        }
        foreach ($uptList as $uName) {
            $uptOptions[$uName] = $uName;
        }

        $sdOptions = array_values($sdSet);
        sort($sdOptions, SORT_STRING);

        $jabatanOptions = array_values($jabSet);
        sort($jabatanOptions, SORT_NATURAL | SORT_FLAG_CASE);

        $filtered = array_values(array_filter($details, static function (array $d) use ($filterUpt, $filterSd, $filterJab): bool {
            $u  = trim((string) ($d['upt'] ?? ''));
            $sd = trim((string) ($d['sumber_dana'] ?? ''));
            $jb = trim((string) ($d['jabatan'] ?? ''));

            if ($filterUpt === '__INDUK__' && $u !== '') {
                return false;
            }
            if ($filterUpt !== '' && $filterUpt !== '__INDUK__' && $u !== $filterUpt) {
                return false;
            }
            if ($filterSd !== '' && strcasecmp($sd, $filterSd) !== 0) {
                return false;
            }
            if ($filterJab !== '' && $jb !== $filterJab) {
                return false;
            }
            return true;
        }));

        $groups = [];
        if (! empty($filtered)) {
            if ($mode === 'per_upt') {
                $buckets = [];
                foreach ($filtered as $row) {
                    $u   = trim((string) ($row['upt'] ?? ''));
                    $key = $u === '' ? '__INDUK__' : $u;
                    if (! isset($buckets[$key])) {
                        $buckets[$key] = [
                            'key'   => $key,
                            'label' => $u === '' ? 'Induk SKPD (Tanpa UPT)' : $u,
                            'rows'  => [],
                        ];
                    }
                    $buckets[$key]['rows'][] = $row;
                }
                uksort($buckets, static function (string $a, string $b): int {
                    if ($a === '__INDUK__' && $b !== '__INDUK__') {
                        return -1;
                    }
                    if ($b === '__INDUK__' && $a !== '__INDUK__') {
                        return 1;
                    }
                    return strnatcasecmp($a, $b);
                });
                $groups = array_values($buckets);
            } else {
                $parts = [];
                if ($filterUpt === '__INDUK__') {
                    $parts[] = 'Induk SKPD (Tanpa UPT)';
                } elseif ($filterUpt !== '') {
                    $parts[] = $filterUpt;
                }
                if ($filterSd !== '') {
                    $parts[] = 'Sumber Dana ' . strtoupper($filterSd);
                }
                if ($filterJab !== '') {
                    $parts[] = 'Jabatan ' . $filterJab;
                }
                $label    = ! empty($parts) ? implode(' · ', $parts) : 'Semua Unit / Gabungan';
                $groups[] = [
                    'key'   => 'ALL',
                    'label' => $label,
                    'rows'  => $filtered,
                ];
            }
        }

        return [
            'mode'             => $mode,
            'filter_upt'       => $filterUpt,
            'filter_sd'        => $filterSd,
            'filter_jabatan'   => $filterJab,
            'upt_options'      => $uptOptions,
            'sd_options'       => $sdOptions,
            'jabatan_options'  => $jabatanOptions,
            'total_all'        => count($details),
            'total_filtered'   => count($filtered),
            'groups'           => $groups,
            'has_multiple_upt' => count($uniqueUpts) > 1,
        ];
    }
}

if (! function_exists('render_print_daftar_filter_bar')) {
    /**
     * Render toolbar filter pilihan cetak di dalam .print-bar (tersembunyi saat print/PDF).
     *
     * @param array<string, mixed> $prep Hasil prepare_print_daftar_groups()
     */
    function render_print_daftar_filter_bar(array $prep, array $preserveParams = []): string
    {
        $escape = static function ($v): string {
            return function_exists('esc') ? esc($v) : htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        };

        $actionUrl = strtok((string) ($_SERVER['REQUEST_URI'] ?? ''), '?') ?: '';
        $hasFilter = ($prep['mode'] !== 'per_upt')
            || $prep['filter_upt'] !== ''
            || $prep['filter_sd'] !== ''
            || $prep['filter_jabatan'] !== '';

        $selStyle = 'padding:5px 8px; border:1px solid #C7D2FE; border-radius:6px; background:#fff; color:#1E293B; font-size:12px; font-weight:600; max-width:210px;';

        $html  = '<form method="get" action="' . $escape($actionUrl) . '" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; width:100%; padding-top:8px; margin-top:8px; border-top:1px dashed #C7D2FE;">';
        foreach ($preserveParams as $pKey => $pVal) {
            if ($pVal !== '' && $pVal !== null) {
                $html .= '<input type="hidden" name="' . $escape($pKey) . '" value="' . $escape($pVal) . '">';
            }
        }

        $html .= '<label style="font-size:11.5px; font-weight:700; color:#3730A3;">Mode:</label>';
        $html .= '<select name="mode" onchange="this.form.submit()" style="' . $selStyle . '">';
        $html .= '<option value="per_upt"' . ($prep['mode'] === 'per_upt' ? ' selected' : '') . '>Pisah Halaman per UPT (Default)</option>';
        $html .= '<option value="gabungan"' . ($prep['mode'] === 'gabungan' ? ' selected' : '') . '>Gabungan Semua (1 Daftar)</option>';
        $html .= '</select>';

        $html .= '<label style="font-size:11.5px; font-weight:700; color:#3730A3;">UPT:</label>';
        $html .= '<select name="upt" onchange="this.form.submit()" style="' . $selStyle . '">';
        $html .= '<option value="">Semua UPT (' . count($prep['upt_options']) . ')</option>';
        foreach ($prep['upt_options'] as $uVal => $uLabel) {
            $sel = ((string) $prep['filter_upt'] === (string) $uVal) ? ' selected' : '';
            $html .= '<option value="' . $escape($uVal) . '"' . $sel . '>' . $escape($uLabel) . '</option>';
        }
        $html .= '</select>';

        if (! empty($prep['sd_options'])) {
            $html .= '<label style="font-size:11.5px; font-weight:700; color:#3730A3;">Dana:</label>';
            $html .= '<select name="sumber_dana" onchange="this.form.submit()" style="' . $selStyle . '">';
            $html .= '<option value="">Semua</option>';
            foreach ($prep['sd_options'] as $sdVal) {
                $sel = (strcasecmp((string) $prep['filter_sd'], (string) $sdVal) === 0) ? ' selected' : '';
                $html .= '<option value="' . $escape($sdVal) . '"' . $sel . '>' . $escape($sdVal) . '</option>';
            }
            $html .= '</select>';
        }

        if (! empty($prep['jabatan_options'])) {
            $html .= '<label style="font-size:11.5px; font-weight:700; color:#3730A3;">Jabatan:</label>';
            $html .= '<select name="jabatan" onchange="this.form.submit()" style="' . $selStyle . '">';
            $html .= '<option value="">Semua Jabatan</option>';
            foreach ($prep['jabatan_options'] as $jbVal) {
                $sel = ((string) $prep['filter_jabatan'] === (string) $jbVal) ? ' selected' : '';
                $html .= '<option value="' . $escape($jbVal) . '"' . $sel . '>' . $escape($jbVal) . '</option>';
            }
            $html .= '</select>';
        }

        $groupCount = count($prep['groups']);
        $html .= '<span style="font-size:11.5px; color:#334155; font-weight:600; margin-left:auto;">';
        $html .= 'Menampilkan <strong>' . (int) $prep['total_filtered'] . '</strong> dari ' . (int) $prep['total_all'] . ' pegawai &middot; <strong>' . $groupCount . '</strong> halaman/grup';
        $html .= '</span>';

        if ($hasFilter) {
            $resetUrl = $actionUrl . (! empty($preserveParams) ? '?' . http_build_query($preserveParams) : '');
            $html .= '<a href="' . $escape($resetUrl) . '" style="padding:4px 10px; background:#fff; border:1px solid #C7D2FE; border-radius:6px; color:#4338CA; font-size:11.5px; font-weight:700; text-decoration:none;">Reset</a>';
        }

        $html .= '</form>';

        return $html;
    }
}

if (! function_exists('default_usia_bup')) {
    /**
     * Ambil usia BUP default sistem (dibatasi 40..75 tahun, fallback 58).
     */
    function default_usia_bup(array $sysSettings): int
    {
        $age = (int) ($sysSettings['default_usia_bup'] ?? 58);
        if ($age < 40 || $age > 75) {
            return 58;
        }
        return $age;
    }
}

if (! function_exists('evaluate_employee_bup')) {
    /**
     * Evaluasi apakah seorang pegawai telah melewati Batas Usia Pensiun (BUP)
     * pada periode gaji tertentu (TMT BUP = tanggal 1 bulan berikutnya setelah ulang tahun BUP).
     *
     * @return array{
     *   blocked: bool,
     *   bup_age: int,
     *   tgl_lahir: string|null,
     *   tgl_bup: string|null,
     *   tmt_bup: string|null,
     *   tmt_bup_indo: string
     * }
     */
    function evaluate_employee_bup(array $emp, int $targetYear, int $targetMonth, int $defaultBupAge = 58): array
    {
        $rawEmpBup = (int) ($emp['usia_bup'] ?? 0);
        $bupAge    = ($rawEmpBup >= 40 && $rawEmpBup <= 75)
            ? $rawEmpBup
            : (($defaultBupAge >= 40 && $defaultBupAge <= 75) ? $defaultBupAge : 58);

        $emptyResult = [
            'blocked'      => false,
            'bup_age'      => $bupAge,
            'tgl_lahir'    => null,
            'tgl_bup'      => null,
            'tmt_bup'      => null,
            'tmt_bup_indo' => '',
        ];

        $rawBirth = trim((string) ($emp['tgl_lahir'] ?? ''));
        if ($rawBirth === '' || $rawBirth === '0000-00-00') {
            return $emptyResult;
        }

        try {
            $birth = new \DateTimeImmutable(substr($rawBirth, 0, 10));
        } catch (\Throwable $e) {
            return $emptyResult;
        }

        $birthYear = (int) $birth->format('Y');
        if ($birthYear <= 1940) {
            return $emptyResult;
        }

        $tglBup      = $birth->modify("+{$bupAge} years");
        $tmtBup      = $tglBup->modify('first day of next month');
        $safeMonth   = max(1, min(12, $targetMonth));
        $periodStart = new \DateTimeImmutable(sprintf('%04d-%02d-01', $targetYear, $safeMonth));

        $tmtStr = $tmtBup->format('Y-m-d');

        return [
            'blocked'      => $periodStart >= $tmtBup,
            'bup_age'      => $bupAge,
            'tgl_lahir'    => $birth->format('Y-m-d'),
            'tgl_bup'      => $tglBup->format('Y-m-d'),
            'tmt_bup'      => $tmtStr,
            'tmt_bup_indo' => tgl_indo($tmtStr),
        ];
    }
}
