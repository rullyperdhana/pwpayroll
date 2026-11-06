<?php

namespace App\Libraries;

/**
 * Kalkulator Otomatis PPh 21 Tarif Efektif Rata-Rata (TER - PP 58 Tahun 2023 / PMK 168 Tahun 2023)
 * dan Iuran Wajib Pegawai (IWP / JKN BPJS Kesehatan 1%) untuk PPPK Paruh Waktu.
 */
class TaxCalculator
{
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
     * @return array{bruto: float, kategori_ter: string, tarif_ter_persen: float, pajak: float, iwp: float, bersih: float}
     */
    public static function calculateComponents(float $gapok, float $tunjangan = 0.0, string $ptkp = 'TK/0', float $potonganLain = 0.0): array
    {
        $bruto = max(0.0, $gapok + $tunjangan);
        $cat   = self::getTerCategory($ptkp);
        $rate  = self::getTerRatePercent($bruto, $ptkp);
        $pajak = floor($bruto * ($rate / 100.0));

        // IWP / JKN BPJS Kesehatan Pekerja 1% (batas atas upah Rp 12.000.000)
        $dasarBpjs = min($bruto, 12000000.0);
        $iwp       = round($dasarBpjs * 0.01);

        $bersih = $bruto - ($pajak + $iwp + $potonganLain);

        return [
            'bruto'            => $bruto,
            'kategori_ter'     => $cat,
            'tarif_ter_persen' => $rate,
            'pajak'            => $pajak,
            'iwp'              => $iwp,
            'bersih'           => $bersih,
        ];
    }
}

