<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use ZipArchive;

class PegawaiExcelImporter
{
    /**
     * Sub-units in `skpd` table that do not manage independent payroll (paid under parent Dinas).
     */
    private const INACTIVE_SUBUNITS = [2, 3, 4, 5, 18, 31, 60, 61];

    private BaseConnection $db;

    /** @var array<int, string> id_skpd => nama_skpd */
    private array $skpdNames = [];

    /** @var array<int, string> id_skpd => sumber_dana (APBD|BLUD) */
    private array $skpdSumberDana = [];

    /** @var array<string, int> normalized_name => id_skpd */
    private array $skpdLookup = [];

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
        $this->buildSkpdLookup();
    }

    private function buildSkpdLookup(): void
    {
        $rows = $this->db->table('skpd')->get()->getResultArray();
        foreach ($rows as $r) {
            $sid  = (int) $r['id_skpd'];
            $nama = (string) $r['nama_skpd'];
            $this->skpdNames[$sid]      = $nama;
            $this->skpdSumberDana[$sid] = (($r['sumber_dana'] ?? 'APBD') === 'BLUD') ? 'BLUD' : 'APBD';

            if (in_array($sid, self::INACTIVE_SUBUNITS, true)) {
                continue;
            }

            $norm = $this->normalizeUnitName($nama);
            if ($norm !== '') {
                $this->skpdLookup[$norm] = $sid;
            }
        }
    }

    public function normalizeUnitName(?string $name): string
    {
        $s = trim((string) $name);
        if ($s === '' || $s === '-') {
            return '';
        }

        $s = preg_replace('/\s+/', ' ', mb_strtoupper($s, 'UTF-8')) ?? '';

        $replacements = [
            ', DAN '                           => ' DAN ',
            'DR. H. MOCH. ANSARI'              => 'DR. H. MOCH ANSARI',
            'RUMAH SAKIT DAERAH '              => 'RUMAH SAKIT UMUM DAERAH ',
            'RUMAH SAKIT DR.'                  => 'RUMAH SAKIT UMUM DR.',
            'EPIDEMI'                          => 'EPEDEMI',
            'SUMBERDAYA'                       => 'SUMBER DAYA',
            'MUTU HASIL PERIKANAN BANJARBARU'  => 'MUTU HASIL PERIKANAN',
        ];
        $s = str_replace(array_keys($replacements), array_values($replacements), $s);

        if (str_starts_with($s, 'UPTD ')) {
            $s = trim(substr($s, 5));
        }

        return $s;
    }

    public function resolveSkpdId(?string $skpdCol, ?string $uptCol): ?int
    {
        $normUpt  = $this->normalizeUnitName($uptCol);
        $normSkpd = $this->normalizeUnitName($skpdCol);

        if ($normUpt !== '' && isset($this->skpdLookup[$normUpt])) {
            return $this->skpdLookup[$normUpt];
        }
        if ($normSkpd !== '' && isset($this->skpdLookup[$normSkpd])) {
            return $this->skpdLookup[$normSkpd];
        }

        return null;
    }

    /**
     * Parse an .xlsx file into an array of associative rows keyed by uppercase header names.
     *
     * @return list<array<string, string>>
     */
    public function parseXlsx(string $filePath): array
    {
        if (! is_file($filePath)) {
            throw new \RuntimeException('File Excel tidak ditemukan.');
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new \RuntimeException('Gagal membuka berkas .xlsx. Pastikan format file adalah Excel (.xlsx).');
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $sx = @simplexml_load_string($sharedXml);
            if ($sx !== false) {
                foreach ($sx->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } else {
                        $parts = [];
                        foreach ($si->r as $run) {
                            $parts[] = (string) $run->t;
                        }
                        $sharedStrings[] = implode('', $parts);
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            throw new \RuntimeException('Worksheet pertama (sheet1.xml) tidak ditemukan di dalam file .xlsx.');
        }

        $sheet = @simplexml_load_string($sheetXml);
        if ($sheet === false || ! isset($sheet->sheetData)) {
            throw new \RuntimeException('Struktur XML pada file .xlsx tidak valid.');
        }

        $headers = [];
        $rows    = [];

        foreach ($sheet->sheetData->row as $rowEl) {
            $rowCells = [];
            foreach ($rowEl->c as $c) {
                $ref   = (string) $c['r'];
                $col   = preg_replace('/[0-9]+/', '', $ref) ?? '';
                $type  = (string) $c['t'];
                $value = '';

                if ($type === 's' && isset($c->v)) {
                    $idx   = (int) ((string) $c->v);
                    $value = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr' && isset($c->is)) {
                    if (isset($c->is->t)) {
                        $value = (string) $c->is->t;
                    } else {
                        $parts = [];
                        foreach ($c->is->r as $run) {
                            $parts[] = (string) $run->t;
                        }
                        $value = implode('', $parts);
                    }
                } elseif (isset($c->v)) {
                    $value = (string) $c->v;
                }

                $rowCells[$col] = trim($value);
            }

            if (empty($headers)) {
                foreach ($rowCells as $col => $hVal) {
                    if ($hVal !== '') {
                        $normHeader = preg_replace('/[^A-Z0-9_]/', '_', strtoupper(trim($hVal))) ?? '';
                        $headers[$col] = $normHeader;
                    }
                }
                continue;
            }

            $assoc = [];
            foreach ($headers as $col => $hName) {
                $assoc[$hName] = $rowCells[$col] ?? '';
            }

            if (! empty($assoc['NIP']) || ! empty($assoc['NAMA'])) {
                $rows[] = $assoc;
            }
        }

        return $rows;
    }

    public function parseDate(?string $raw): ?string
    {
        $val = trim((string) $raw);
        if ($val === '' || $val === '-' || $val === '00-00-0000' || $val === '0000-00-00') {
            return null;
        }

        // DD-MM-YYYY or DD/MM/YYYY
        if (preg_match('/^(\d{1,2})[-\/](\d{1,2})[-\/](\d{4})$/', $val, $m)) {
            return sprintf('%04d-%02d-%02d', (int) $m[3], (int) $m[2], (int) $m[1]);
        }

        // YYYY-MM-DD
        if (preg_match('/^(\d{4})[-\/](\d{1,2})[-\/](\d{1,2})$/', $val, $m)) {
            return sprintf('%04d-%02d-%02d', (int) $m[1], (int) $m[2], (int) $m[3]);
        }

        // Excel numeric serial date
        if (is_numeric($val) && (int) $val > 10000 && (int) $val < 80000) {
            $unix = ((int) $val - 25569) * 86400;
            return gmdate('Y-m-d', $unix);
        }

        return null;
    }

    public function parseMoney(?string $raw): ?float
    {
        $val = trim((string) $raw);
        if ($val === '' || $val === '-') {
            return null;
        }
        // Strip Rp and thousand separators if formatted as string
        $clean = preg_replace('/[^0-9.,-]/', '', $val) ?? '';
        if ($clean === '') {
            return null;
        }
        // Handle Indonesian format 3.400.000,00 vs plain 3400000.00
        if (substr_count($clean, '.') > 1 || (str_contains($clean, '.') && str_contains($clean, ','))) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        } elseif (str_contains($clean, ',') && ! str_contains($clean, '.')) {
            $clean = str_replace(',', '.', $clean);
        }

        return is_numeric($clean) ? (float) $clean : null;
    }

    /**
     * Import parsed Excel rows into `pegawai_pw`.
     *
     * @param string $mode 'upsert' (add new + update existing by NIP) or 'replace' (replace entire table with Excel list)
     * @param array<string, array{nik:?string, gapok:float, tunjangan:float, pajak:float, iwp:float, potongan:float}>|null $externalSalaryMap
     * @return array{total:int, inserted:int, updated:int, unmapped:int}
     */
    public function importFile(string $filePath, string $mode = 'upsert', ?array $externalSalaryMap = null): array
    {
        $excelRows = $this->parseXlsx($filePath);
        if (empty($excelRows)) {
            throw new \RuntimeException('Tidak ada baris data pegawai yang ditemukan di dalam file Excel.');
        }

        // Build existing salary/NIK map & peer defaults from current pegawai_pw (plus optional external map)
        $existingByNip = [];
        $peerDefaults  = []; // [idskpd . '|' . JABATAN] => [gapok, tunj, pajak, iwp, pot]
        $skpdDefaults  = []; // [idskpd] => [gapok, tunj, pajak, iwp, pot]

        $curRows = $this->db->table('pegawai_pw')->get()->getResultArray();
        foreach ($curRows as $cr) {
            $nip = trim((string) ($cr['nip'] ?? ''));
            if ($nip === '') {
                continue;
            }
            $existingByNip[$nip] = [
                'id'            => (int) $cr['id'],
                'nik'           => $cr['nik'] ?: null,
                'no_rekening'   => $cr['no_rekening'] ?? null,
                'nama_bank'     => $cr['nama_bank'] ?? 'BANK KALSEL',
                'nama_rekening' => $cr['nama_rekening'] ?? null,
                'npwp'          => $cr['npwp'] ?? null,
                'no_bpjs'       => $cr['no_bpjs'] ?? null,
                'status_ptkp'   => $cr['status_ptkp'] ?? 'TK/0',
                'status_aktif'  => $cr['status_aktif'] ?? 'Aktif',
                'sumber_dana'   => $cr['sumber_dana'] ?? null,
                'gapok'         => (float) ($cr['gapok'] ?? 0),
                'tunjangan'     => (float) ($cr['tunjangan'] ?? 0),
                'pajak'         => (float) ($cr['pajak'] ?? 0),
                'iwp'           => (float) ($cr['iwp'] ?? 0),
                'potongan'      => (float) ($cr['potongan'] ?? 0),
            ];
        }

        if ($externalSalaryMap !== null) {
            foreach ($externalSalaryMap as $nip => $sal) {
                $existingByNip[$nip] = array_merge($existingByNip[$nip] ?? ['id' => 0], $sal);
            }
        }

        // Build peer salary lookup per (idskpd, jabatan) from existing records with gapok > 0
        $peerCounts = [];
        $skpdCounts = [];
        foreach ($curRows as $cr) {
            $nip = trim((string) ($cr['nip'] ?? ''));
            $sal = $existingByNip[$nip] ?? null;
            $gp  = (float) ($sal['gapok'] ?? $cr['gapok'] ?? 0);
            if ($gp <= 0) {
                continue;
            }
            $sid = (int) ($cr['idskpd'] ?? 0);
            $jab = strtoupper(trim((string) ($cr['jabatan'] ?? '')));
            $sig = implode('|', [
                $gp,
                (float) ($sal['tunjangan'] ?? $cr['tunjangan'] ?? 0),
                (float) ($sal['pajak'] ?? $cr['pajak'] ?? 0),
                (float) ($sal['iwp'] ?? $cr['iwp'] ?? 0),
                (float) ($sal['potongan'] ?? $cr['potongan'] ?? 0),
            ]);
            if ($sid > 0) {
                $peerCounts[$sid . '#' . $jab][$sig] = ($peerCounts[$sid . '#' . $jab][$sig] ?? 0) + 1;
                $skpdCounts[$sid][$sig]              = ($skpdCounts[$sid][$sig] ?? 0) + 1;
            }
        }

        foreach ($peerCounts as $k => $sigs) {
            arsort($sigs);
            $top = array_key_first($sigs);
            $peerDefaults[$k] = array_map('floatval', explode('|', (string) $top));
        }
        foreach ($skpdCounts as $sid => $sigs) {
            arsort($sigs);
            $top = array_key_first($sigs);
            $skpdDefaults[$sid] = array_map('floatval', explode('|', (string) $top));
        }

        $cleanVal = static function (?string $v): ?string {
            $t = trim((string) $v);
            return ($t === '' || $t === '-') ? null : $t;
        };

        $prepared = [];
        $unmapped = 0;

        foreach ($excelRows as $row) {
            $nip  = trim((string) ($row['NIP'] ?? ''));
            $nama = trim((string) ($row['NAMA'] ?? ''));
            if ($nip === '' || $nama === '') {
                continue;
            }

            $skpdRaw = $row['SKPD'] ?? '';
            $uptRaw  = $row['UPT'] ?? '';
            $idskpd  = $this->resolveSkpdId($skpdRaw, $uptRaw);
            if ($idskpd === null) {
                $unmapped++;
            }

            $jabatan = $cleanVal($row['JABATAN'] ?? null);
            $jabKey  = strtoupper((string) $jabatan);

            $prev = $existingByNip[$nip] ?? null;
            $peer = ($idskpd && isset($peerDefaults[$idskpd . '#' . $jabKey]))
                ? $peerDefaults[$idskpd . '#' . $jabKey]
                : (($idskpd && isset($skpdDefaults[$idskpd])) ? $skpdDefaults[$idskpd] : [0.0, 0.0, 0.0, 0.0, 0.0]);

            $exGapok = $this->parseMoney($row['GAPOK'] ?? null);
            $exTunj  = $this->parseMoney($row['TUNJANGAN'] ?? null);
            $exPajak = $this->parseMoney($row['PAJAK'] ?? null);
            $exIwp   = $this->parseMoney($row['IWP'] ?? null);
            $exPot   = $this->parseMoney($row['POTONGAN'] ?? null);

            $gapok     = ($exGapok !== null && $exGapok > 0) ? $exGapok : ($prev ? $prev['gapok'] : $peer[0]);
            $tunjangan = ($exTunj !== null) ? $exTunj : ($prev ? $prev['tunjangan'] : $peer[1]);
            $pajak     = ($exPajak !== null) ? $exPajak : ($prev ? $prev['pajak'] : $peer[2]);
            $iwp       = ($exIwp !== null) ? $exIwp : ($prev ? $prev['iwp'] : $peer[3]);
            $potongan  = ($exPot !== null) ? $exPot : ($prev ? $prev['potongan'] : $peer[4]);

            $jkFromNip = TaxCalculator::resolveGenderFromNip($nip);
            $jkRaw     = strtoupper(trim((string) ($row['JK'] ?? '')));
            $jk        = $jkFromNip ?? (str_contains($jkRaw, 'PEREMPUAN') || $jkRaw === 'P' ? 'PEREMPUAN' : 'LAKI - LAKI');

            $tkIjazah = $cleanVal($row['TK_IJAZAH'] ?? null);
            $golruRaw = $cleanVal($row['GOLRU'] ?? null);
            $golru    = $golruRaw ?: TaxCalculator::resolveGolruFromIjazah($tkIjazah);

            $namaSkpdDb = $idskpd ? ($this->skpdNames[$idskpd] ?? $skpdRaw) : $skpdRaw;
            $rawSd      = strtoupper(trim((string) ($row['SUMBER_DANA'] ?? '')));
            $defaultSd  = $idskpd ? ($this->skpdSumberDana[$idskpd] ?? 'APBD') : 'APBD';
            $sumberDana = in_array($rawSd, ['APBD', 'BLUD'], true)
                ? $rawSd
                : (($prev['sumber_dana'] ?? '') !== '' ? $prev['sumber_dana'] : $defaultSd);

            $prepared[] = [
                '_existing_id'  => $prev['id'] ?? 0,
                'data'          => [
                    'idskpd'        => $idskpd,
                    'nip'           => $nip,
                    'nama'          => $nama,
                    'tempat_lahir'  => $cleanVal($row['TEMPAT_LAHIR'] ?? null),
                    'tgl_lahir'     => $this->parseDate($row['TGL_LAHIR'] ?? null),
                    'jk'            => $jk,
                    'status'        => $cleanVal($row['STATUS'] ?? null) ?? 'PPPK PARUH WAKTU',
                    'agama'         => $cleanVal($row['AGAMA'] ?? null),
                    'nik'           => $cleanVal($row['NIK'] ?? null) ?? ($prev['nik'] ?? null),
                    'golru'         => $golru,
                    'tmt_golru'     => $this->parseDate($row['TMT_GOLRU'] ?? null),
                    'jabatan'       => $jabatan,
                    'eselon'        => $cleanVal($row['ESELON'] ?? null),
                    'jenis_jabatan' => $cleanVal($row['JENIS_JABATAN'] ?? null),
                    'tmt_jabatan'   => $this->parseDate($row['TMT_JABATAN'] ?? null),
                    'skpd'          => $cleanVal($namaSkpdDb),
                    'upt'           => $cleanVal($uptRaw),
                    'satker'        => $cleanVal($row['SATKER'] ?? null),
                    'mk_thn'        => $cleanVal($row['MK_THN'] ?? null) ?? '0',
                    'mk_bln'        => $cleanVal($row['MK_BLN'] ?? null) ?? '0',
                    'tk_ijazah'     => $tkIjazah,
                    'nm_pendidikan' => $cleanVal($row['NM_PENDIDIKAN'] ?? null),
                    'th_lulus'      => $cleanVal($row['TH_LULUS'] ?? null),
                    'usia'          => $cleanVal($row['USIA'] ?? null),
                    'usia_bup'      => $cleanVal($row['USIA_BUP'] ?? null),
                    'keterangan'    => $cleanVal($row['KETERANGAN'] ?? null),
                    'no_rekening'   => $cleanVal($row['NO_REKENING'] ?? null) ?? ($prev['no_rekening'] ?? null),
                    'nama_bank'     => $cleanVal($row['NAMA_BANK'] ?? null) ?? ($prev['nama_bank'] ?? 'BANK KALSEL'),
                    'nama_rekening' => $cleanVal($row['NAMA_REKENING'] ?? null) ?? ($prev['nama_rekening'] ?? $nama),
                    'npwp'          => $cleanVal($row['NPWP'] ?? null) ?? ($prev['npwp'] ?? null),
                    'no_bpjs'       => $cleanVal($row['NO_BPJS'] ?? null) ?? ($prev['no_bpjs'] ?? null),
                    'status_ptkp'   => $cleanVal($row['STATUS_PTKP'] ?? null) ?? ($prev['status_ptkp'] ?? 'TK/0'),
                    'status_aktif'  => $cleanVal($row['STATUS_AKTIF'] ?? null) ?? ($prev['status_aktif'] ?? 'Aktif'),
                    'sumber_dana'   => $sumberDana,
                    'gapok'         => $gapok,
                    'tunjangan'     => $tunjangan,
                    'pajak'         => $pajak,
                    'iwp'           => $iwp,
                    'potongan'      => $potongan,
                ],
            ];
        }

        $inserted = 0;
        $updated  = 0;

        $this->db->transStart();

        if ($mode === 'replace') {
            $this->db->table('pegawai_pw')->emptyTable();

            $batch = [];
            foreach ($prepared as $item) {
                $batch[] = $item['data'];
                if (count($batch) >= 250) {
                    $this->db->table('pegawai_pw')->insertBatch($batch);
                    $inserted += count($batch);
                    $batch = [];
                }
            }
            if (! empty($batch)) {
                $this->db->table('pegawai_pw')->insertBatch($batch);
                $inserted += count($batch);
            }
        } else {
            $batchInsert = [];
            foreach ($prepared as $item) {
                $eid = (int) $item['_existing_id'];
                if ($eid > 0) {
                    $this->db->table('pegawai_pw')->where('id', $eid)->update($item['data']);
                    $updated++;
                } else {
                    $batchInsert[] = $item['data'];
                    if (count($batchInsert) >= 250) {
                        $this->db->table('pegawai_pw')->insertBatch($batchInsert);
                        $inserted += count($batchInsert);
                        $batchInsert = [];
                    }
                }
            }
            if (! empty($batchInsert)) {
                $this->db->table('pegawai_pw')->insertBatch($batchInsert);
                $inserted += count($batchInsert);
            }
        }

        $this->db->transComplete();

        if (! $this->db->transStatus()) {
            throw new \RuntimeException('Transaksi database gagal saat menyimpan data import pegawai.');
        }

        return [
            'total'    => count($prepared),
            'inserted' => $inserted,
            'updated'  => $updated,
            'unmapped' => $unmapped,
        ];
    }
}
