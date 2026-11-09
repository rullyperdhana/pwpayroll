<?php

namespace App\Models;

use CodeIgniter\Model;

class SkpdModel extends Model
{
    protected $table            = 'skpd';
    protected $primaryKey       = 'id_skpd';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['kode_skpd', 'nama_skpd', 'is_skpd', 'sumber_dana'];

    /**
     * Extract the 7-segment SKPD Induk prefix before the trailing 4-digit sub-unit code (.XXXX).
     * Example: "4.01.0.00.0.00.01.0007" -> "4.01.0.00.0.00.01"
     */
    public static function extractParentPrefix(string $kodeSkpd): string
    {
        $clean = trim($kodeSkpd);
        return preg_replace('/\.\d{4}$/', '', $clean) ?? $clean;
    }

    /**
     * Extract the trailing 4-digit unit suffix (e.g. "0000", "0001").
     */
    public static function extractUnitSuffix(string $kodeSkpd): string
    {
        if (preg_match('/\.(\d{4})$/', trim($kodeSkpd), $m)) {
            return $m[1];
        }
        return '0000';
    }

    /**
     * Classify unit badge label from SKPD / Sub-Unit name.
     */
    public static function detectUnitLabel(string $namaSkpd, int $isSkpd): string
    {
        if ($isSkpd === 1) {
            return 'SKPD Induk';
        }

        $u = mb_strtoupper(trim($namaSkpd), 'UTF-8');
        if (str_starts_with($u, 'BIRO ')) {
            return 'Biro Setda';
        }
        if (str_contains($u, 'UNIT PELAYANAN PENDAPATAN DAERAH') || str_starts_with($u, 'UPPD ')) {
            return 'UPPD Samsat';
        }
        if (str_starts_with($u, 'BLUD ')) {
            return 'BLUD / UPTD';
        }
        if (str_contains($u, 'KESATUAN PENGELOLAAN HUTAN')) {
            return 'UPTD KPH';
        }
        if (str_contains($u, 'PANTI ')) {
            return 'UPTD Panti';
        }
        if (str_starts_with($u, 'UPTD ')) {
            return 'UPTD';
        }
        if (str_starts_with($u, 'BALAI ')) {
            return 'Balai / UPTD';
        }
        if (str_starts_with($u, 'LABORATORIUM ')) {
            return 'Lab / UPTD';
        }
        if (str_starts_with($u, 'PELABUHAN ')) {
            return 'Pelabuhan / UPTD';
        }
        if (str_starts_with($u, 'INSTALASI ')) {
            return 'Instalasi / UPTD';
        }

        return 'Sub-Unit';
    }

    /**
     * Normalize UPT/Sub-Unit name for matching centralized UPT placements under parent SKPD.
     */
    public static function normalizeUptKey(?string $name): string
    {
        $s = trim((string) $name);
        if ($s === '' || $s === '-') {
            return '';
        }

        $s = preg_replace('/\s+/', ' ', mb_strtoupper($s, 'UTF-8')) ?? '';
        if (str_starts_with($s, 'UPTD ')) {
            $s = trim(substr($s, 5));
        }
        if (str_starts_with($s, 'BLUD ')) {
            $s = trim(substr($s, 5));
        }

        $aliases = [
            'UNIT LAYANAN DISABILITAS PENDIDIKAN'                                     => 'PUSAT LAYANAN DISABILITAS DAN PENDIDIKAN INKLUSI',
            'BALAI PENGAWASAN, SERTIFIKASI BENIH DAN PROTEKSI TANAMAN PERKEBUNAN'     => 'BALAI PENGAWASAN DAN SERTIFIKASI BENIH PERKEBUNAN',
        ];

        return $aliases[$s] ?? $s;
    }

    public function getAllWithStats(?int $skpdId = null, ?string $search = null, ?int $tahun = null): array
    {
        $params = [];

        $pptkYearSql = '';
        if ($tahun !== null) {
            $pptkYearSql = ' AND pt.tahun = ?';
            $params[]    = $tahun;
        }

        $paguYearSql = '';
        if ($tahun !== null) {
            $paguYearSql = ' AND pt2.tahun = ? AND r.tahun = ?';
            $params[]    = $tahun;
            $params[]    = (string) $tahun;
        }

        $sql = "
            SELECT s.*,
                   (SELECT COUNT(*) FROM pegawai_pw p WHERE p.idskpd = s.id_skpd) AS total_pegawai,
                   (SELECT COUNT(*) FROM pptk_settings pt WHERE pt.skpd_id = s.id_skpd{$pptkYearSql}) AS total_pptk,
                   COALESCE((
                       SELECT SUM(r.pagu_anggaran)
                       FROM rka_settings r
                       JOIN pptk_settings pt2 ON pt2.id = r.pptk_id
                       WHERE pt2.skpd_id = s.id_skpd{$paguYearSql}
                   ), 0) AS total_pagu
            FROM skpd s
            WHERE 1=1
        ";

        if ($skpdId) {
            $sql .= " AND s.id_skpd = ?";
            $params[] = $skpdId;
        }
        if (! empty($search)) {
            $sql .= " AND (s.nama_skpd LIKE ? OR s.kode_skpd LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $sql .= " ORDER BY s.kode_skpd ASC, s.is_skpd DESC, s.nama_skpd ASC";

        return $this->db->query($sql, $params)->getResultArray();
    }

    /**
     * Build the complete 2-level SKPD Induk -> Sub-Unit/UPTD/Biro/UPPD tree with rollup statistics.
     *
     * @return array{
     *   tree: list<array<string, mixed>>,
     *   summary: array<string, int|float>,
     *   indukOptions: list<array<string, mixed>>
     * }
     */
    public function getHierarchyTree(?string $search = null, string $filterType = 'all', ?int $tahun = null): array
    {
        $allRows = $this->getAllWithStats(null, null, $tahun);

        // Build lookup of UPT employee counts placed under parent SKPD Induk (centralized payroll UPTDs)
        $uptRows = $this->db->query("
            SELECT idskpd, upt, COUNT(*) AS cnt
            FROM pegawai_pw
            WHERE idskpd IS NOT NULL AND upt IS NOT NULL AND upt != '' AND upt != '-'
            GROUP BY idskpd, upt
        ")->getResultArray();

        $centralizedUptCounts = []; // [parent_skpd_id][normalized_upt] => count
        $centralizedUptRaw    = []; // [parent_skpd_id][normalized_upt] => original upt string
        foreach ($uptRows as $ur) {
            $pid  = (int) $ur['idskpd'];
            $nKey = self::normalizeUptKey((string) $ur['upt']);
            if ($nKey !== '') {
                $centralizedUptCounts[$pid][$nKey] = ($centralizedUptCounts[$pid][$nKey] ?? 0) + (int) $ur['cnt'];
                $centralizedUptRaw[$pid][$nKey]    = (string) $ur['upt'];
            }
        }

        $parentsByPrefix = [];
        $childrenByPref  = [];
        $maxSuffixByPref = [];

        foreach ($allRows as $row) {
            $kode   = trim((string) $row['kode_skpd']);
            $prefix = self::extractParentPrefix($kode);
            $suffix = self::extractUnitSuffix($kode);
            $isSkpd = (int) $row['is_skpd'];

            $row['prefix']     = $prefix;
            $row['suffix']     = $suffix;
            $row['unit_label'] = self::detectUnitLabel((string) $row['nama_skpd'], $isSkpd);

            $sfxInt = (int) $suffix;
            if (! isset($maxSuffixByPref[$prefix]) || $sfxInt > $maxSuffixByPref[$prefix]) {
                $maxSuffixByPref[$prefix] = $sfxInt;
            }

            if ($isSkpd === 1 || $suffix === '0000') {
                $parentsByPrefix[$prefix] = $row;
            } else {
                $childrenByPref[$prefix][] = $row;
            }
        }

        // Attach orphan sub-units (if any custom kode_skpd was added without a .0000 parent) as standalone roots
        foreach ($childrenByPref as $pref => $chList) {
            if (! isset($parentsByPrefix[$pref])) {
                $first = $chList[0];
                $parentsByPrefix[$pref] = [
                    'id_skpd'       => (int) $first['id_skpd'],
                    'kode_skpd'     => $pref . '.0000',
                    'nama_skpd'     => $first['nama_skpd'],
                    'is_skpd'       => 1,
                    'total_pegawai' => 0,
                    'total_pptk'    => 0,
                    'total_pagu'    => 0,
                    'prefix'        => $pref,
                    'suffix'        => '0000',
                    'unit_label'    => 'SKPD Induk',
                    '_virtual'      => true,
                ];
            }
        }

        ksort($parentsByPrefix, SORT_NATURAL);

        $summary = [
            'total_all'       => count($allRows),
            'total_induk'     => 0,
            'total_subunit'   => 0,
            'induk_with_sub'  => 0,
            'grand_pegawai'   => 0,
            'grand_pptk'      => 0,
            'grand_pagu'      => 0.0,
        ];

        $indukOptions = [];
        $tree         = [];
        $qUpper       = $search !== null && trim($search) !== '' ? mb_strtoupper(trim($search), 'UTF-8') : '';

        foreach ($parentsByPrefix as $pref => $parent) {
            $parentId = (int) $parent['id_skpd'];
            $rawKids  = $childrenByPref[$pref] ?? [];

            usort($rawKids, static fn (array $a, array $b): int => strcmp((string) $a['kode_skpd'], (string) $b['kode_skpd']));

            $nextSuffix    = ($maxSuffixByPref[$pref] ?? 0) + 1;
            $nextChildKode = $pref . '.' . str_pad((string) $nextSuffix, 4, '0', STR_PAD_LEFT);

            if (empty($parent['_virtual'])) {
                $summary['total_induk']++;
                $indukOptions[] = [
                    'id_skpd'         => $parentId,
                    'kode_skpd'       => $parent['kode_skpd'],
                    'nama_skpd'       => $parent['nama_skpd'],
                    'prefix'          => $pref,
                    'next_child_kode' => $nextChildKode,
                ];
            }

            $directPegawai = (int) $parent['total_pegawai'];
            $directPptk    = (int) $parent['total_pptk'];
            $directPagu    = (float) $parent['total_pagu'];

            $subPegawai        = 0;
            $subPptk           = 0;
            $subPagu           = 0.0;
            $centralizedInSub  = 0;
            $enrichedChildren  = [];

            foreach ($rawKids as $child) {
                $summary['total_subunit']++;

                $cPeg  = (int) $child['total_pegawai'];
                $cPptk = (int) $child['total_pptk'];
                $cPagu = (float) $child['total_pagu'];

                $subPegawai += $cPeg;
                $subPptk    += $cPptk;
                $subPagu    += $cPagu;

                // Check if payroll is centralized under parent SKPD Induk
                $uptKey         = self::normalizeUptKey((string) $child['nama_skpd']);
                $centralizedCnt = ($cPeg === 0 && $uptKey !== '' && isset($centralizedUptCounts[$parentId][$uptKey]))
                    ? (int) $centralizedUptCounts[$parentId][$uptKey]
                    : 0;
                $centralizedRawName = ($centralizedCnt > 0)
                    ? ($centralizedUptRaw[$parentId][$uptKey] ?? $child['nama_skpd'])
                    : '';

                $centralizedInSub += $centralizedCnt;

                $child['parent_id']            = $parentId;
                $child['parent_nama']          = $parent['nama_skpd'];
                $child['centralized_pegawai']  = $centralizedCnt;
                $child['centralized_upt_name'] = $centralizedRawName;
                $child['is_matched']           = $qUpper !== '' && (
                    str_contains(mb_strtoupper((string) $child['nama_skpd'], 'UTF-8'), $qUpper)
                    || str_contains(mb_strtoupper((string) $child['kode_skpd'], 'UTF-8'), $qUpper)
                );

                $enrichedChildren[] = $child;
            }

            if (count($enrichedChildren) > 0) {
                $summary['induk_with_sub']++;
            }

            $rollupPegawai = $directPegawai + $subPegawai;
            $rollupPptk    = $directPptk + $subPptk;
            $rollupPagu    = $directPagu + $subPagu;

            $summary['grand_pegawai'] += $rollupPegawai;
            $summary['grand_pptk']    += $rollupPptk;
            $summary['grand_pagu']    += $rollupPagu;

            // Apply search filter while preserving parent-child context
            $parentMatched = $qUpper === ''
                || str_contains(mb_strtoupper((string) $parent['nama_skpd'], 'UTF-8'), $qUpper)
                || str_contains(mb_strtoupper((string) $parent['kode_skpd'], 'UTF-8'), $qUpper);

            $matchingChildren = array_values(array_filter(
                $enrichedChildren,
                static fn (array $c): bool => (bool) $c['is_matched']
            ));

            if ($qUpper !== '') {
                if (! $parentMatched && empty($matchingChildren)) {
                    continue;
                }
                // If only specific sub-units matched (not the parent name), show only matching sub-units under their parent
                if (! $parentMatched) {
                    $enrichedChildren = $matchingChildren;
                }
            }

            // Apply view filter
            if ($filterType === 'with_sub' && count($rawKids) === 0) {
                continue;
            }

            $parent['direct_pegawai']      = $directPegawai;
            $parent['direct_pptk']         = $directPptk;
            $parent['direct_pagu']         = $directPagu;
            $parent['sub_pegawai']         = $subPegawai;
            $parent['sub_pptk']            = $subPptk;
            $parent['sub_pagu']            = $subPagu;
            $parent['centralized_in_sub']  = $centralizedInSub;
            $parent['rollup_pegawai']      = $rollupPegawai;
            $parent['rollup_pptk']         = $rollupPptk;
            $parent['rollup_pagu']         = $rollupPagu;
            $parent['child_count']         = count($rawKids);
            $parent['next_child_kode']     = $nextChildKode;
            $parent['is_matched']          = $qUpper !== '' && $parentMatched;
            $parent['children']            = $filterType === 'induk' ? [] : $enrichedChildren;

            $tree[] = $parent;
        }

        return [
            'tree'         => $tree,
            'summary'      => $summary,
            'indukOptions' => $indukOptions,
        ];
    }

    /**
     * Get all SKPD IDs belonging to an SKPD Induk (including itself and all its Sub-Units).
     *
     * @return list<int>
     */
    public function getSubtreeIds(int $skpdId): array
    {
        $row = $this->find($skpdId);
        if (! $row) {
            return [$skpdId];
        }

        if ((int) $row['is_skpd'] !== 1 && self::extractUnitSuffix((string) $row['kode_skpd']) !== '0000') {
            return [$skpdId];
        }

        $prefix = self::extractParentPrefix((string) $row['kode_skpd']);
        $rows   = $this->select('id_skpd')
                       ->like('kode_skpd', $prefix . '.', 'after')
                       ->findAll();

        $ids = array_map(static fn (array $r): int => (int) $r['id_skpd'], $rows);
        return ! empty($ids) ? $ids : [$skpdId];
    }

    /**
     * Return all SKPD rows ordered hierarchically by kode_skpd (Parent Induk followed immediately by its Sub-Units),
     * adding `label_hirarki` for clean `<select>` dropdown rendering across the app.
     *
     * @return list<array<string, mixed>>
     */
    public function getOrderedForDropdown(): array
    {
        $rows = $this->orderBy('kode_skpd', 'ASC')
                     ->orderBy('is_skpd', 'DESC')
                     ->orderBy('nama_skpd', 'ASC')
                     ->findAll();

        foreach ($rows as &$r) {
            $isInduk = (int) ($r['is_skpd'] ?? 0) === 1 || self::extractUnitSuffix((string) $r['kode_skpd']) === '0000';
            $r['label_hirarki'] = $isInduk
                ? (string) $r['nama_skpd']
                : "\u{00A0}\u{00A0}\u{00A0}↳ " . (string) $r['nama_skpd'];
        }
        unset($r);

        return $rows;
    }
}
