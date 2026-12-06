<?php

namespace App\Libraries;

/**
 * Kalkulator Otomatis PPh 21 Tarif Efektif Rata-Rata (TER - PP 58 Tahun 2023 / PMK 168 Tahun 2023)
 * dan Iuran Wajib Pegawai (IWP / JKN BPJS Kesehatan 1%) untuk PPPK Paruh Waktu.
 */
class TaxCalculator
{
    public const UMR_DEFAULT      = 3725000.0;
    public const BPJS_MAX_CAP     = 12000000.0;
    public const JKK_RATE_DEFAULT = 0.24; // 0,24% dari Gaji Pokok (Beban Pemda)
    public const JKM_RATE_DEFAULT = 0.72; // 0,72% dari Gaji Pokok (Beban Pemda)

    private static ?float $cachedUmr     = null;
    private static ?float $cachedCap     = null;
    private static ?float $cachedJkkRate = null;
    private static ?float $cachedJkmRate = null;

    /**
     * Ambil nilai UMP/UMR acuan BPJS Kesehatan aktif dari system_settings (fallback UMR_DEFAULT).
     */
    public static function getActiveUmr(): float
    {
        if (self::$cachedUmr !== null) {
            return self::$cachedUmr;
        }
        try {
            $val = (new \App\Models\SystemSettingModel())->getVal('bpjs_umr', '');
            $num = (float) preg_replace('/[^\d.]/', '', str_replace(',', '.', (string) $val));
            self::$cachedUmr = $num > 0 ? $num : self::UMR_DEFAULT;
        } catch (\Throwable $e) {
            self::$cachedUmr = self::UMR_DEFAULT;
        }
        return self::$cachedUmr;
    }

    /**
     * Ambil plafon batas atas gaji BPJS Kesehatan aktif dari system_settings (fallback BPJS_MAX_CAP).
     */
    public static function getActiveBpjsCap(): float
    {
        if (self::$cachedCap !== null) {
            return self::$cachedCap;
        }
        try {
            $val = (new \App\Models\SystemSettingModel())->getVal('bpjs_max_cap', '');
            $num = (float) preg_replace('/[^\d.]/', '', str_replace(',', '.', (string) $val));
            self::$cachedCap = $num > 0 ? $num : self::BPJS_MAX_CAP;
        } catch (\Throwable $e) {
            self::$cachedCap = self::BPJS_MAX_CAP;
        }
        return self::$cachedCap;
    }

    /**
     * Ambil tarif persentase JKK aktif (%) dari system_settings (default 0.24%).
     */
    public static function getActiveJkkRate(): float
    {
        if (self::$cachedJkkRate !== null) {
            return self::$cachedJkkRate;
        }
        try {
            $val = (new \App\Models\SystemSettingModel())->getVal('jkk_rate_pct', '');
            $num = (float) preg_replace('/[^\d.]/', '', str_replace(',', '.', (string) $val));
            self::$cachedJkkRate = ($num > 0 && $num <= 10) ? $num : self::JKK_RATE_DEFAULT;
        } catch (\Throwable $e) {
            self::$cachedJkkRate = self::JKK_RATE_DEFAULT;
        }
        return self::$cachedJkkRate;
    }

    /**
     * Ambil tarif persentase JKM aktif (%) dari system_settings (default 0.72%).
     */
    public static function getActiveJkmRate(): float
    {
        if (self::$cachedJkmRate !== null) {
            return self::$cachedJkmRate;
        }
        try {
            $val = (new \App\Models\SystemSettingModel())->getVal('jkm_rate_pct', '');
            $num = (float) preg_replace('/[^\d.]/', '', str_replace(',', '.', (string) $val));
            self::$cachedJkmRate = ($num > 0 && $num <= 10) ? $num : self::JKM_RATE_DEFAULT;
        } catch (\Throwable $e) {
            self::$cachedJkmRate = self::JKM_RATE_DEFAULT;
        }
        return self::$cachedJkmRate;
    }

    /**
     * Hitung iuran JKK (100% beban Pemda, tidak memotong gaji bersih pegawai).
     */
    public static function calculateJkk(float $gapok): float
    {
        if ($gapok <= 0) {
            return 0.0;
        }
        return round($gapok * (self::getActiveJkkRate() / 100.0));
    }

    /**
     * Hitung iuran JKM (100% beban Pemda, tidak memotong gaji bersih pegawai).
     */
    public static function calculateJkm(float $gapok): float
    {
        if ($gapok <= 0) {
            return 0.0;
        }
        return round($gapok * (self::getActiveJkmRate() / 100.0));
    }

    /**
     * Bersihkan cache runtime setelah pengaturan UMR/plafon/tarif diperbarui.
     */
    public static function clearRuntimeCache(): void
    {
        self::$cachedUmr     = null;
        self::$cachedCap     = null;
        self::$cachedJkkRate = null;
        self::$cachedJkmRate = null;
    }

    public const PTKP_OPTIONS = [
        'TK/0' => 'TK/0 — Tidak Kawin, 0 Tanggungan (TER A)',
        'TK/1' => 'TK/1 — Tidak Kawin, 1 Tanggungan (TER A)',
        'K/0'  => 'K/0  — Kawin, 0 Tanggungan (TER A)',
        'TK/2' => 'TK/2 — Tidak Kawin, 2 Tanggungan (TER B)',
        'TK/3' => 'TK/3 — Tidak Kawin, 3 Tanggungan (TER B)',
        'K/1'  => 'K/1  — Kawin, 1 Tanggungan (TER B)',
        'K/2'  => 'K/2  — Kawin, 2 Tanggungan (TER B)',
        'K/3'  => 'K/3  — Kawin, 3 Tanggungan (TER C)',
    ];

    public const GOLRU_OPTIONS = [
        'I'   => 'Golongan I — Lulusan Sekolah Dasar (SD)',
        'IV'  => 'Golongan IV — Lulusan Sekolah Menengah Pertama (SMP)',
        'V'   => 'Golongan V — Lulusan SMA/SMK / Diploma I (D1) — Tenaga Teknis/Administrasi Pemula',
        'VI'  => 'Golongan VI — Lulusan Diploma II (D2) — Tenaga Terampil',
        'VII' => 'Golongan VII — Lulusan Diploma III (D3) — Tenaga Terampil',
        'IX'  => 'Golongan IX — Lulusan Sarjana (S1) / Diploma IV (D4) — Ahli Pertama',
        'X'   => 'Golongan X — Lulusan Magister (S2)',
        'XI'  => 'Golongan XI — Lulusan Doktor (S3)',
    ];

    public const IJAZAH_OPTIONS = [
        'SD'      => 'SD / Sederajat (Gol. I)',
        'SMP'     => 'SMP / Sederajat (Gol. IV)',
        'SMA/SMK' => 'SMA / SMK / Sederajat (Gol. V)',
        'D-I'     => 'Diploma I / D-I (Gol. V)',
        'D-II'    => 'Diploma II / D-II (Gol. VI)',
        'D-III'   => 'Diploma III / D-III (Gol. VII)',
        'D-IV'    => 'Diploma IV / D-IV (Gol. IX)',
        'S-1'     => 'Sarjana / S-1 (Gol. IX)',
        'S-2'     => 'Magister / S-2 (Gol. X)',
        'S-3'     => 'Doktor / S-3 (Gol. XI)',
    ];

    /**
     * Deteksi Jenis Kelamin otomatis dari NIP 18 digit (digit ke-4 dari belakang: 1 = LAKI - LAKI, 2 = PEREMPUAN).
     */
    public static function resolveGenderFromNip(?string $nip): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $nip) ?? '';
        if (strlen($digits) >= 4) {
            $digit4FromBack = substr($digits, -4, 1);
            if ($digit4FromBack === '1') {
                return 'LAKI - LAKI';
            }
            if ($digit4FromBack === '2') {
                return 'PEREMPUAN';
            }
        }
        return null;
    }

    /**
     * Petakan Tingkat Ijazah ke Golongan PPPK sesuai ketentuan BKN.
     */
    public static function resolveGolruFromIjazah(?string $ijazah): ?string
    {
        $norm = strtoupper(trim((string) $ijazah));
        return match ($norm) {
            'SD', 'SEKOLAH DASAR'                     => 'I',
            'SMP', 'SLTP'                             => 'IV',
            'SMA', 'SMK', 'SMA/SMK', 'SLTA', 'D-I', 'D1', 'DI' => 'V',
            'D-II', 'D2', 'DII'                       => 'VI',
            'D-III', 'D3', 'DIII'                     => 'VII',
            'D-IV', 'D4', 'DIV', 'S-1', 'S1'          => 'IX',
            'S-2', 'S2'                               => 'X',
            'S-3', 'S3'                               => 'XI',
            default                                   => null,
        };
    }

    /**
     * Hitung potongan IWP / BPJS Kesehatan 1% dengan ketentuan referensi dinamis:
     * - Apabila gaji (bruto) di bawah/sama dengan UMR aktif, maka nilai potongan IWP adalah 1% dari UMR.
     * - Apabila nilai gaji di atas UMR, maka dihitung 1% dari gaji (dengan batas atas plafon BPJS aktif).
     */
    public static function calculateIwp1Percent(float $bruto, ?float $umr = null, ?float $maxCap = null): float
    {
        if ($bruto <= 0) {
            return 0.0;
        }
        $umrVal = ($umr !== null && $umr > 0) ? $umr : self::getActiveUmr();
        $capVal = ($maxCap !== null && $maxCap > 0) ? $maxCap : self::getActiveBpjsCap();

        if ($bruto <= $umrVal) {
            return round($umrVal * 0.01);
        }
        $dasarBpjs = min($bruto, $capVal);
        return round($dasarBpjs * 0.01);
    }

    /**
     * Hitung kontribusi BPJS Kesehatan 4% Pemda = 4 × pembayaran IWP 1% pegawai.
     */
    public static function calculateBpjs4Percent(float $bruto, ?float $iwp1 = null, ?float $umr = null, ?float $maxCap = null): float
    {
        $baseIwp1 = ($iwp1 !== null && $iwp1 > 0)
            ? $iwp1
            : self::calculateIwp1Percent($bruto, $umr, $maxCap);
        if ($baseIwp1 <= 0) {
            return 0.0;
        }
        return round($baseIwp1 * 4.0);
    }

    public static function getTerCategory(string $ptkp): string
    {
        $norm = strtoupper(trim($ptkp));
        return match ($norm) {
            'TK/2', 'TK/3', 'K/1', 'K/2' => 'B',
            'K/3'                        => 'C',
            default                      => 'A',
        };
    }

    /**
     * Get TER rate (percentage, e.g. 0.25 means 0.25%) for monthly gross income (PP 58/2023).
     */
    public static function getTerRatePercent(float $bruto, string $ptkp = 'TK/0'): float
    {
        if ($bruto <= 0) {
            return 0.0;
        }

        $cat = self::getTerCategory($ptkp);

        if ($cat === 'A') {
            $brackets = [
                [5400000, 0.0],
                [5650000, 0.25],
                [5950000, 0.50],
                [6300000, 0.75],
                [6750000, 1.00],
                [7500000, 1.25],
                [8550000, 1.50],
                [9650000, 1.75],
                [10050000, 2.00],
                [10350000, 2.25],
                [10700000, 2.50],
                [11050000, 3.00],
                [11600000, 3.50],
                [12500000, 4.00],
                [13750000, 5.00],
                [15100000, 6.00],
                [16950000, 7.00],
                [19750000, 8.00],
                [24150000, 9.00],
                [26450000, 10.00],
            ];
        } elseif ($cat === 'B') {
            $brackets = [
                [6200000, 0.0],
                [6500000, 0.25],
                [6850000, 0.50],
                [7300000, 0.75],
                [9200000, 1.00],
                [10750000, 1.50],
                [11250000, 2.00],
                [11600000, 2.50],
                [12600000, 3.00],
                [13600000, 4.00],
                [14950000, 5.00],
                [16400000, 6.00],
                [18450000, 7.00],
                [21850000, 8.00],
                [26000000, 9.00],
                [27700000, 10.00],
            ];
        } else {
            $brackets = [
                [6600000, 0.0],
                [6950000, 0.25],
                [7350000, 0.50],
                [7800000, 0.75],
                [8850000, 1.00],
                [9800000, 1.25],
                [10950000, 1.50],
                [11200000, 1.75],
                [12050000, 2.00],
                [12950000, 3.00],
                [14150000, 4.00],
                [15550000, 5.00],
                [17050000, 6.00],
                [19500000, 7.00],
                [22700000, 8.00],
                [26600000, 9.00],
                [28100000, 10.00],
            ];
        }

        foreach ($brackets as [$maxBruto, $rate]) {
            if ($bruto <= $maxBruto) {
                return $rate;
            }
        }

        return 11.00;
    }

    /**
     * Calculate PPh 21 TER and 1% IWP/JKN BPJS Kesehatan deduction.
     *
     * @return array{bruto: float, kategori_ter: string, tarif_ter_persen: float, pajak: float, iwp: float, bersih: float, umr: float, is_under_umr: bool}
     */
    public static function calculateComponents(float $gapok, float $tunjangan = 0.0, string $ptkp = 'TK/0', float $potonganLain = 0.0): array
    {
        $bruto = max(0.0, $gapok + $tunjangan);
        $cat   = self::getTerCategory($ptkp);
        $rate  = self::getTerRatePercent($bruto, $ptkp);
        $pajak = floor($bruto * ($rate / 100.0));

        // IWP / JKN BPJS Kesehatan Pekerja 1% & Kontribusi Pemda 4% (= 4 x 1%) mengikuti referensi UMR & Plafon aktif
        $umrVal    = self::getActiveUmr();
        $capVal    = self::getActiveBpjsCap();
        $iwp       = self::calculateIwp1Percent($bruto, $umrVal, $capVal);
        $bpjsPemda = self::calculateBpjs4Percent($bruto, $iwp, $umrVal, $capVal);

        $bersih = $bruto - ($pajak + $iwp + $potonganLain);

        return [
            'bruto'            => $bruto,
            'kategori_ter'     => $cat,
            'tarif_ter_persen' => $rate,
            'pajak'            => $pajak,
            'iwp'              => $iwp,
            'bpjs_pemda'       => $bpjsPemda,
            'bersih'           => $bersih,
            'umr'              => $umrVal,
            'bpjs_cap'         => $capVal,
            'is_under_umr'     => ($bruto > 0 && $bruto <= $umrVal),
        ];
    }
}

