<?php

namespace App\Libraries;

/**
 * Generator QR Code SVG Murni (ISO/IEC 18004 Byte Mode, Error Correction Level L, Versions 1..6).
 * Tanpa dependensi paket eksternal maupun koneksi internet.
 */
class QrCodeSvg
{
    /** @var array<int, array{total:int, blocks:int, dataPerBlock:int, ecPerBlock:int, align:list<int>}> */
    private const VERSION_SPECS = [
        1 => ['total' => 26,  'blocks' => 1, 'dataPerBlock' => 19,  'ecPerBlock' => 7,  'align' => []],
        2 => ['total' => 44,  'blocks' => 1, 'dataPerBlock' => 34,  'ecPerBlock' => 10, 'align' => [6, 18]],
        3 => ['total' => 70,  'blocks' => 1, 'dataPerBlock' => 55,  'ecPerBlock' => 15, 'align' => [6, 22]],
        4 => ['total' => 100, 'blocks' => 1, 'dataPerBlock' => 80,  'ecPerBlock' => 20, 'align' => [6, 26]],
        5 => ['total' => 134, 'blocks' => 1, 'dataPerBlock' => 108, 'ecPerBlock' => 26, 'align' => [6, 30]],
        6 => ['total' => 172, 'blocks' => 2, 'dataPerBlock' => 68,  'ecPerBlock' => 18, 'align' => [6, 34]],
    ];

    /**
     * Render scannable inline `<svg>` QR Code for the given text/URL.
     */
    public static function render(string $text, int $sizePx = 96, int $marginModules = 2): string
    {
        $bytes = array_values(unpack('C*', $text) ?: []);
        $len   = count($bytes);

        $version = 6;
        foreach (self::VERSION_SPECS as $v => $spec) {
            $maxBytes = ($spec['blocks'] * $spec['dataPerBlock']) - 2;
            if ($len <= $maxBytes) {
                $version = $v;
                break;
            }
        }

        $spec      = self::VERSION_SPECS[$version];
        $totalData = $spec['blocks'] * $spec['dataPerBlock'];
        if ($len > $totalData - 2) {
            $bytes = array_slice($bytes, 0, $totalData - 2);
            $len   = count($bytes);
        }

        // Encode bit stream: Mode 0100 (4 bits) + Length (8 bits) + Payload + Terminator
        $bits = '0100' . str_pad(decbin($len), 8, '0', STR_PAD_LEFT);
        foreach ($bytes as $b) {
            $bits .= str_pad(decbin($b), 8, '0', STR_PAD_LEFT);
        }
        $maxDataBits = $totalData * 8;
        $bits .= str_repeat('0', min(4, $maxDataBits - strlen($bits)));
        if (strlen($bits) % 8 !== 0) {
            $bits .= str_repeat('0', 8 - (strlen($bits) % 8));
        }

        $dataCodewords = [];
        for ($i = 0; $i < strlen($bits); $i += 8) {
            $dataCodewords[] = bindec(substr($bits, $i, 8));
        }
        $padBytes = [0xEC, 0x11];
        $pIdx     = 0;
        while (count($dataCodewords) < $totalData) {
            $dataCodewords[] = $padBytes[$pIdx % 2];
            $pIdx++;
        }

        // Split blocks & compute Reed-Solomon EC codewords
        $dataBlocks = [];
        $ecBlocks   = [];
        $offset     = 0;
        for ($b = 0; $b < $spec['blocks']; $b++) {
            $blk          = array_slice($dataCodewords, $offset, $spec['dataPerBlock']);
            $offset      += $spec['dataPerBlock'];
            $dataBlocks[] = $blk;
            $ecBlocks[]   = self::reedSolomonEncode($blk, $spec['ecPerBlock']);
        }

        // Interleave data + EC blocks
        $finalCodewords = [];
        for ($i = 0; $i < $spec['dataPerBlock']; $i++) {
            for ($b = 0; $b < $spec['blocks']; $b++) {
                $finalCodewords[] = $dataBlocks[$b][$i];
            }
        }
        for ($i = 0; $i < $spec['ecPerBlock']; $i++) {
            for ($b = 0; $b < $spec['blocks']; $b++) {
                $finalCodewords[] = $ecBlocks[$b][$i];
            }
        }

        $dim      = 17 + ($version * 4);
        $matrix   = array_fill(0, $dim, array_fill(0, $dim, 0));
        $reserved = array_fill(0, $dim, array_fill(0, $dim, false));

        // Finder patterns + separators
        self::placeFinder($matrix, $reserved, 0, 0, $dim);
        self::placeFinder($matrix, $reserved, $dim - 7, 0, $dim);
        self::placeFinder($matrix, $reserved, 0, $dim - 7, $dim);

        // Alignment patterns
        $align = $spec['align'];
        foreach ($align as $ar) {
            foreach ($align as $ac) {
                if (($ar <= 8 && $ac <= 8) || ($ar <= 8 && $ac >= $dim - 8) || ($ar >= $dim - 8 && $ac <= 8)) {
                    continue;
                }
                self::placeAlignment($matrix, $reserved, $ar, $ac);
            }
        }

        // Timing patterns
        for ($i = 8; $i < $dim - 8; $i++) {
            $bit = ($i % 2 === 0) ? 1 : 0;
            if (! $reserved[6][$i]) {
                $matrix[6][$i]   = $bit;
                $reserved[6][$i] = true;
            }
            if (! $reserved[$i][6]) {
                $matrix[$i][6]   = $bit;
                $reserved[$i][6] = true;
            }
        }

        // Dark module & reserve format info positions
        $matrix[$dim - 8][8]   = 1;
        $reserved[$dim - 8][8] = true;
        for ($i = 0; $i < 9; $i++) {
            if ($i < $dim) {
                $reserved[8][$i] = true;
                $reserved[$i][8] = true;
            }
        }
        for ($i = 0; $i < 8; $i++) {
            $reserved[8][$dim - 1 - $i] = true;
            $reserved[$dim - 1 - $i][8] = true;
        }

        // Build full bit stream (including remainder bits: V2..6 have 7 remainder bits)
        $fullBits = '';
        foreach ($finalCodewords as $cw) {
            $fullBits .= str_pad(decbin($cw), 8, '0', STR_PAD_LEFT);
        }
        if ($version >= 2 && $version <= 6) {
            $fullBits .= '0000000';
        }

        // Place data bits upward/downward in 2-column zig-zag
        $bitIdx = 0;
        $upward = true;
        for ($col = $dim - 1; $col > 0; $col -= 2) {
            if ($col === 6) {
                $col--;
            }
            for ($step = 0; $step < $dim; $step++) {
                $row = $upward ? ($dim - 1 - $step) : $step;
                for ($c = 0; $c < 2; $c++) {
                    $cc = $col - $c;
                    if (! $reserved[$row][$cc]) {
                        $val = ($bitIdx < strlen($fullBits) && $fullBits[$bitIdx] === '1') ? 1 : 0;
                        $bitIdx++;
                        // Apply Mask 0: (row + cc) % 2 == 0
                        if (($row + $cc) % 2 === 0) {
                            $val ^= 1;
                        }
                        $matrix[$row][$cc] = $val;
                    }
                }
            }
            $upward = ! $upward;
        }

        // Write Format Info for EC Level L (01) + Mask 0 (000) => BCH + XOR = 0x77C4
        $fmtBits = 0x77C4;
        $fmtCoords1 = [
            [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
            [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8],
        ];
        for ($i = 0; $i < 15; $i++) {
            $bit = ($fmtBits >> (14 - $i)) & 1;
            [$r1, $c1] = $fmtCoords1[$i];
            $matrix[$r1][$c1] = $bit;

            if ($i < 7) {
                $matrix[$dim - 1 - $i][8] = $bit;
            } else {
                $matrix[8][$dim - 15 + $i] = $bit;
            }
        }

        $totalModules = $dim + ($marginModules * 2);
        $paths        = '';
        for ($r = 0; $r < $dim; $r++) {
            for ($c = 0; $c < $dim; $c++) {
                if ($matrix[$r][$c] === 1) {
                    $x = $c + $marginModules;
                    $y = $r + $marginModules;
                    $paths .= "M{$x},{$y}h1v1h-1z";
                }
            }
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $sizePx . '" height="' . $sizePx . '" viewBox="0 0 ' . $totalModules . ' ' . $totalModules . '" shape-rendering="crispEdges">'
            . '<rect width="100%" height="100%" fill="#ffffff"/>'
            . '<path d="' . $paths . '" fill="#000000"/>'
            . '</svg>';
    }

    private static function placeFinder(array &$matrix, array &$reserved, int $top, int $left, int $dim): void
    {
        for ($r = -1; $r <= 7; $r++) {
            for ($c = -1; $c <= 7; $c++) {
                $rr = $top + $r;
                $cc = $left + $c;
                if ($rr < 0 || $rr >= $dim || $cc < 0 || $cc >= $dim) {
                    continue;
                }
                $inOuter = ($r >= 0 && $r <= 6 && $c >= 0 && $c <= 6);
                $isDark  = $inOuter && ($r === 0 || $r === 6 || $c === 0 || $c === 6 || ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4));
                $matrix[$rr][$cc]   = $isDark ? 1 : 0;
                $reserved[$rr][$cc] = true;
            }
        }
    }

    private static function placeAlignment(array &$matrix, array &$reserved, int $centerR, int $centerC): void
    {
        for ($r = -2; $r <= 2; $r++) {
            for ($c = -2; $c <= 2; $c++) {
                $rr = $centerR + $r;
                $cc = $centerC + $c;
                $isDark = (abs($r) === 2 || abs($c) === 2 || ($r === 0 && $c === 0));
                $matrix[$rr][$cc]   = $isDark ? 1 : 0;
                $reserved[$rr][$cc] = true;
            }
        }
    }

    /**
     * GF(256) Reed-Solomon generator with primitive polynomial 0x11D.
     *
     * @param list<int> $data
     * @return list<int>
     */
    private static function reedSolomonEncode(array $data, int $ecCount): array
    {
        static $exp = null;
        static $log = null;
        if ($exp === null) {
            $exp = array_fill(0, 512, 0);
            $log = array_fill(0, 256, 0);
            $x   = 1;
            for ($i = 0; $i < 255; $i++) {
                $exp[$i] = $x;
                $log[$x] = $i;
                $x <<= 1;
                if ($x & 0x100) {
                    $x ^= 0x11D;
                }
            }
            for ($i = 255; $i < 512; $i++) {
                $exp[$i] = $exp[$i - 255];
            }
        }

        $gfMul = static function (int $a, int $b) use ($exp, $log): int {
            if ($a === 0 || $b === 0) {
                return 0;
            }
            return $exp[$log[$a] + $log[$b]];
        };

        // Build generator polynomial of degree $ecCount
        $gen = [1];
        for ($i = 0; $i < $ecCount; $i++) {
            $next = array_fill(0, count($gen) + 1, 0);
            $root = $exp[$i];
            for ($j = 0; $j < count($gen); $j++) {
                $next[$j]     ^= $gen[$j];
                $next[$j + 1] ^= $gfMul($gen[$j], $root);
            }
            $gen = $next;
        }

        $rem = array_fill(0, $ecCount, 0);
        foreach ($data as $byte) {
            $factor = $byte ^ array_shift($rem);
            $rem[]  = 0;
            for ($j = 0; $j < $ecCount; $j++) {
                $rem[$j] ^= $gfMul($gen[$j + 1], $factor);
            }
        }

        return $rem;
    }
}

