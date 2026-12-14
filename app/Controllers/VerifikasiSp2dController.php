<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\ReportSettingModel;
use App\Models\SkpdModel;
use App\Models\VerifikasiSp2dModel;
use ZipArchive;

class VerifikasiSp2dController extends BaseController
{
    public function index()
    {
        if (! $this->canAccess('verifikasi-sp2d') && ! $this->isSuper && ! $this->isVerifikator) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Verifikasi & Ceklist SP2D.');
        }

        $filters = $this->readFilters();
        $model   = new VerifikasiSp2dModel();
        $data    = $model->getMonitoringData(
            $this->activeYear,
            $filters['kategori'],
            $filters['type'],
            $filters['month'],
            $filters['skpdId'],
            $filters['skpdIds'],
            $filters['status'],
            $filters['search']
        );

        $allSkpd = $this->isSuper ? (new SkpdModel())->getOrderedForDropdown() : $this->getScopedSkpdDropdown();

        return $this->render('verifikasi_sp2d/index', [
            'title'           => 'Verifikasi & Monitoring Berkas SP2D',
            'activeMenu'      => 'verifikasi-sp2d',
            'kpi'             => $data['kpi'],
            'rows'            => $data['rows'],
            'kategoriLabels'  => VerifikasiSp2dModel::kategoriLabelMap(),
            'statusMeta'      => VerifikasiSp2dModel::statusMetaMap(),
            'typeLabels'      => VerifikasiSp2dModel::typeLabelMap(),
            'skpdList'        => $this->getScopedSkpdDropdown(),
            'allSkpdList'     => $allSkpd,
            'filterKategori'  => $filters['kategori'],
            'filterType'      => $filters['type'],
            'filterMonth'     => $filters['month'],
            'filterSkpd'      => $filters['skpdId'],
            'filterStatus'    => $filters['status'],
            'search'          => $filters['search'] ?? '',
            'canEditVerif'    => $this->canEditVerif(),
            'isAdminBaseline' => $this->isSuper,
        ]);
    }

    /**
     * Unduh Template Excel (.xlsx) tunggal berisi pilihan KATEGORI (PNS / PPPK / KD_WKD),
     * Kode & Nama SKPD PW-PAYROLL, serta 5 kolom nilai dasar: JUM.PEG, 1%, 8%, PPH, Netto.
     */
    public function downloadTemplate()
    {
        if (! $this->isSuper) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Akses ditolak: Hanya Admin / Superadmin yang dapat mengunduh template nilai dasar.');
        }

        $db   = \Config\Database::connect();
        $rows = $db->table('skpd')
            ->select('kode_skpd, nama_skpd')
            ->orderBy('kode_skpd', 'ASC')
            ->get()
            ->getResultArray();

        $headers = ['KATEGORI', 'KODE_SKPD', 'NAMA_SKPD', 'JUM.PEG', '1%', '8%', 'PPH', 'Netto'];

        $colName = static function (int $idx): string {
            $s = '';
            $n = $idx + 1;
            while ($n > 0) {
                $m = ($n - 1) % 26;
                $s = chr(65 + $m) . $s;
                $n = intdiv($n - $m, 26);
            }
            return $s;
        };

        $buildRowXml = static function (int $rNum, array $vals, array $numCols = []) use ($colName): string {
            $xml = '<row r="' . $rNum . '">';
            foreach ($vals as $i => $v) {
                $ref = $colName($i) . $rNum;
                if (in_array($i, $numCols, true) && is_numeric($v)) {
                    $xml .= '<c r="' . $ref . '"><v>' . $v . '</v></c>';
                } else {
                    $xml .= '<c r="' . $ref . '" t="inlineStr"><is><t>' . htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</t></is></c>';
                }
            }
            return $xml . '</row>';
        };

        $rowsXml = $buildRowXml(1, $headers);
        $rNum    = 2;

        // Blok PNS & Blok PPPK dalam 1 file template yang sama (+ pilihan dropdown di kolom KATEGORI)
        foreach (['PNS', 'PPPK'] as $katOpt) {
            foreach ($rows as $s) {
                $rowsXml .= $buildRowXml($rNum++, [
                    $katOpt,
                    (string) ($s['kode_skpd'] ?? ''),
                    (string) ($s['nama_skpd'] ?? ''),
                    0, 0, 0, 0, 0,
                ], [3, 4, 5, 6, 7]);
            }
        }
        // Baris khusus KD & WKD
        $maxRow   = $rNum;
        $rowsXml .= $buildRowXml($rNum, ['KD_WKD', 'KD_WKD', 'KD & WKD (Kepala Daerah & Wakil Kepala Daerah)', 0, 0, 0, 0, 0], [3, 4, 5, 6, 7]);

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . '<dataValidations count="1">'
            . '<dataValidation type="list" allowBlank="1" showInputMessage="1" showErrorMessage="1" sqref="A2:A' . $maxRow . '">'
            . '<formula1>"PNS,PPPK,KD_WKD"</formula1>'
            . '</dataValidation>'
            . '</dataValidations>'
            . '</worksheet>';

        $tmpFile = tempnam(sys_get_temp_dir(), 'tpl_sp2d_') . '.xlsx';
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Nilai_Dasar_SP2D" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        $bytes = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="Template_Nilai_Dasar_SP2D_TA_' . $this->activeYear . '.xlsx"')
            ->setBody($bytes);
    }

    /**
     * Unduh Template Excel (.xlsx) tunggal untuk TPP (TPP_PNS & TPP_PPPK),
     * berisi kolom KATEGORI, KODE_SKPD, NAMA_SKPD, serta 5 kolom TPP:
     * JUM.PEG, NILAI SPM BRUTO TPP, IWP 1 %, PPH TPP, NETTO.
     */
    public function downloadTppTemplate()
    {
        if (! $this->isSuper) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Akses ditolak: Hanya Admin / Superadmin yang dapat mengunduh template TPP.');
        }

        $db   = \Config\Database::connect();
        $rows = $db->table('skpd')
            ->select('kode_skpd, nama_skpd')
            ->orderBy('kode_skpd', 'ASC')
            ->get()
            ->getResultArray();

        $headers = ['KATEGORI', 'KODE_SKPD', 'NAMA_SKPD', 'JUM.PEG', 'NILAI SPM BRUTO TPP', 'IWP 1 %', 'PPH TPP', 'NETTO'];

        $colName = static function (int $idx): string {
            $s = '';
            $n = $idx + 1;
            while ($n > 0) {
                $m = ($n - 1) % 26;
                $s = chr(65 + $m) . $s;
                $n = intdiv($n - $m, 26);
            }
            return $s;
        };

        $buildRowXml = static function (int $rNum, array $vals, array $numCols = []) use ($colName): string {
            $xml = '<row r="' . $rNum . '">';
            foreach ($vals as $i => $v) {
                $ref = $colName($i) . $rNum;
                if (in_array($i, $numCols, true) && is_numeric($v)) {
                    $xml .= '<c r="' . $ref . '"><v>' . $v . '</v></c>';
                } else {
                    $xml .= '<c r="' . $ref . '" t="inlineStr"><is><t>' . htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</t></is></c>';
                }
            }
            return $xml . '</row>';
        };

        $rowsXml = $buildRowXml(1, $headers);
        $rNum    = 2;
        foreach (['TPP_PNS', 'TPP_PPPK'] as $katOpt) {
            foreach ($rows as $s) {
                $rowsXml .= $buildRowXml($rNum++, [
                    $katOpt,
                    (string) ($s['kode_skpd'] ?? ''),
                    (string) ($s['nama_skpd'] ?? ''),
                    0, 0, 0, 0, 0,
                ], [3, 4, 5, 6, 7]);
            }
        }
        $maxRow = max(2, $rNum - 1);

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . '<dataValidations count="1">'
            . '<dataValidation type="list" allowBlank="1" showInputMessage="1" showErrorMessage="1" sqref="A2:A' . $maxRow . '">'
            . '<formula1>"TPP_PNS,TPP_PPPK"</formula1>'
            . '</dataValidation>'
            . '</dataValidations>'
            . '</worksheet>';

        $tmpFile = tempnam(sys_get_temp_dir(), 'tpl_tpp_') . '.xlsx';
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Nilai_Dasar_TPP" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        $bytes = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="Template_Nilai_Dasar_TPP_TA_' . $this->activeYear . '.xlsx"')
            ->setBody($bytes);
    }

    /**
     * Upload Excel (.xlsx / .csv) Nilai Dasar oleh Admin (JUM.PEG, 1%, 8%, PPH, Netto).
     * Mendukung 1 file gabungan dengan kolom KATEGORI (PNS / PPPK / KD_WKD) maupun fallback kategori tunggal.
     */
    public function importBaseline()
    {
        if (! $this->isSuper) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Akses ditolak: Hanya Admin / Superadmin yang dapat mengunggah nilai dasar.');
        }

        $formKat   = trim((string) ($this->request->getPost('kategori') ?: 'auto'));
        $jenisGaji = trim((string) $this->request->getPost('jenis_gaji'));
        $month     = (int) $this->request->getPost('month');
        $year      = $this->activeYear;

        if (! in_array($formKat, ['auto', 'pns', 'pppk_penuh', 'kd_wkd', 'tpp_pns', 'tpp_pppk'], true)) {
            $formKat = 'auto';
        }
        if (! in_array($jenisGaji, ['gaji', 'susulan', 'thr', 'gaji13'], true)) {
            $jenisGaji = 'gaji';
        }
        if ($month < 1 || $month > 12) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Pilih periode bulan (1–12) yang valid.');
        }

        $file = $this->request->getFile('excel_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Pilih file Excel (.xlsx) atau CSV (.csv) yang valid untuk diunggah.');
        }

        $ext = strtolower($file->getClientExtension());
        if (! in_array($ext, ['xlsx', 'csv'], true)) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Format berkas harus .xlsx atau .csv.');
        }

        try {
            $parsedRows = $ext === 'xlsx'
                ? $this->parseXlsxRows($file->getTempName())
                : $this->parseCsvRows($file->getTempName());
        } catch (\Throwable $e) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Gagal membaca berkas: ' . $e->getMessage());
        }

        if (empty($parsedRows)) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'File tidak berisi data yang dapat diimpor. Pastikan menggunakan header KATEGORI, NAMA_SKPD, JUM.PEG, 1%, 8%, PPH, Netto.');
        }

        $model = new VerifikasiSp2dModel();
        $model->ensureTable();

        // Lookup SKPD PW-PAYROLL berdasarkan kode dan nama yang dinormalisasi
        $db       = \Config\Database::connect();
        $skpdRows = $db->table('skpd')->select('id_skpd, kode_skpd, nama_skpd')->get()->getResultArray();
        $byKode   = [];
        $byName   = [];
        foreach ($skpdRows as $sr) {
            $sid = (int) $sr['id_skpd'];
            $kd  = preg_replace('/[^a-z0-9]/', '', strtolower((string) ($sr['kode_skpd'] ?? '')));
            if ($kd !== '') {
                $byKode[$kd] = $sid;
            }
            $nm = $this->normalizeSkpdName((string) ($sr['nama_skpd'] ?? ''));
            if ($nm !== '') {
                $byName[$nm] = $sid;
            }
        }

        $now         = date('Y-m-d H:i:s');
        $imported    = 0;
        $skipped     = 0;
        $countsByKat = ['pns' => 0, 'pppk_penuh' => 0, 'kd_wkd' => 0, 'tpp_pns' => 0, 'tpp_pppk' => 0];

        foreach ($parsedRows as $row) {
            $rawKat  = trim((string) ($row['KATEGORI'] ?? $row['KAT'] ?? $row['JENISPEGAWAI'] ?? ''));
            $rawKode = trim((string) ($row['KODESKPD'] ?? $row['KODE'] ?? ''));
            $rawNama = trim((string) ($row['NAMASKPD'] ?? $row['SKPD'] ?? $row['OPD'] ?? $row['UNITKERJA'] ?? ''));

            $empVal = $this->parseNumberCell($row['JUMPEG'] ?? $row['UMPEG'] ?? $row['JUMLAHPEGAWAI'] ?? $row['PEG'] ?? '');
            $bruto  = $this->parseNumberCell($row['NILAISPMBRUTOTPP'] ?? $row['BRUTOTPP'] ?? $row['NILAIBRUTO'] ?? $row['BRUTO'] ?? '');
            $iwp1   = $this->parseNumberCell($row['IWP1%'] ?? $row['1%'] ?? $row['IWP1'] ?? $row['1'] ?? '');
            $iwp8   = $this->parseNumberCell($row['8%'] ?? $row['IWP8%'] ?? $row['IWP8'] ?? $row['BPJS8%'] ?? $row['8'] ?? '');
            $pph    = $this->parseNumberCell($row['PPHTPP'] ?? $row['PPH'] ?? $row['PPH21'] ?? $row['PAJAK'] ?? '');
            $netto  = $this->parseNumberCell($row['NETTO'] ?? $row['JUMLAHNETTO'] ?? $row['BERSIH'] ?? $row['TOTAL'] ?? '');

            // Lewati baris kosong atau seluruh nilai 0
            if ($rawNama === '' && $rawKode === '') {
                continue;
            }
            if ($empVal <= 0 && $bruto <= 0 && $iwp1 <= 0 && $iwp8 <= 0 && $pph <= 0 && $netto <= 0) {
                $skipped++;
                continue;
            }

            $rowKat = $this->resolveRowKategori($rawKat, $formKat);
            if ($rowKat === null) {
                $skipped++;
                continue;
            }

            $isTppRow = VerifikasiSp2dModel::isTppKategori($rowKat);
            if ($isTppRow) {
                $iwp8 = 0.0;
            } else {
                $bruto = 0.0;
            }

            $payType  = 'ext_' . $rowKat . '_' . $jenisGaji;
            $kodeNorm = preg_replace('/[^a-z0-9]/', '', strtolower($rawKode));
            $namaNorm = $this->normalizeSkpdName($rawNama);

            $skpdId = 0;
            if ($kodeNorm !== '' && isset($byKode[$kodeNorm])) {
                $skpdId = $byKode[$kodeNorm];
            } elseif ($namaNorm !== '' && isset($byName[$namaNorm])) {
                $skpdId = $byName[$namaNorm];
            }

            $customName = $skpdId > 0 ? null : ($rawNama !== '' ? $rawNama : $rawKode);
            $pid        = VerifikasiSp2dModel::makeExternalPaymentId($skpdId, (string) ($customName ?? ''), $year, $month);

            $existing = $model->where('payment_type', $payType)->where('payment_id', $pid)->first();
            $sysEmp   = (int) round($empVal);

            if ($existing) {
                $uEmp   = $existing['usulan_employees'] !== null ? (int) $existing['usulan_employees'] : null;
                $uBruto = isset($existing['usulan_bruto']) && $existing['usulan_bruto'] !== null ? (float) $existing['usulan_bruto'] : null;
                $uIwp1  = $existing['usulan_iwp1'] !== null ? (float) $existing['usulan_iwp1'] : null;
                $uIwp8  = $existing['usulan_iwp8'] !== null ? (float) $existing['usulan_iwp8'] : null;
                $uPph   = $existing['usulan_pph'] !== null ? (float) $existing['usulan_pph'] : null;
                $uAmt   = $existing['usulan_amount'] !== null ? (float) $existing['usulan_amount'] : null;

                $isMatch = $isTppRow
                    ? VerifikasiSp2dModel::evaluateMatch5($sysEmp, $bruto, $iwp1, $pph, $netto, $uEmp, $uBruto, $uIwp1, $uPph, $uAmt)
                    : VerifikasiSp2dModel::evaluateMatch5($sysEmp, $iwp1, $iwp8, $pph, $netto, $uEmp, $uIwp1, $uIwp8, $uPph, $uAmt);

                $model->update((int) $existing['id'], [
                    'kategori'         => $rowKat,
                    'is_external'      => 1,
                    'skpd_id'          => $skpdId,
                    'nama_unit_custom' => $customName,
                    'sys_employees'    => $sysEmp,
                    'sys_bruto'        => $bruto,
                    'sys_iwp1'         => $iwp1,
                    'sys_iwp8'         => $iwp8,
                    'sys_pph'          => $pph,
                    'sys_amount'       => $netto,
                    'is_match_system'  => $isMatch === null ? null : ($isMatch ? 1 : 0),
                    'updated_at'       => $now,
                ]);
            } else {
                $model->insert([
                    'kategori'          => $rowKat,
                    'is_external'       => 1,
                    'payment_type'      => $payType,
                    'payment_id'        => $pid,
                    'skpd_id'           => $skpdId,
                    'nama_unit_custom'  => $customName,
                    'year'              => $year,
                    'month'             => $month,
                    'sys_employees'     => $sysEmp,
                    'sys_bruto'         => $bruto,
                    'sys_iwp1'          => $iwp1,
                    'sys_iwp8'          => $iwp8,
                    'sys_pph'           => $pph,
                    'sys_amount'        => $netto,
                    'status_verifikasi' => 'belum_dicek',
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ]);
            }
            $imported++;
            $countsByKat[$rowKat]++;
        }

        $katLabels = VerifikasiSp2dModel::kategoriLabelMap();
        $breakdown = [];
        foreach ($countsByKat as $kKey => $cnt) {
            if ($cnt > 0) {
                $breakdown[] = ($katLabels[$kKey] ?? strtoupper($kKey)) . ': ' . $cnt;
            }
        }
        $detailTxt = ! empty($breakdown) ? ' (' . implode(', ', $breakdown) . ')' : '';

        AuditLogger::log(
            'IMPORT_BASELINE_SP2D',
            "Upload {$imported} baris Nilai Dasar{$detailTxt} (" . bulan_indo($month) . " {$year})",
            'tb_verifikasi_sp2d',
            0
        );

        $redirectUrl = '/verifikasi-sp2d?month=' . $month;
        $nonZeroKats = array_keys(array_filter($countsByKat, static fn ($c) => $c > 0));
        if (count($nonZeroKats) === 1) {
            $redirectUrl .= '&kategori=' . urlencode($nonZeroKats[0]);
        }

        return redirect()->to($redirectUrl)
            ->with('success', "Berhasil mengimpor {$imported} data Nilai Dasar{$detailTxt} periode " . bulan_indo($month) . " {$year}" . ($skipped > 0 ? " ({$skipped} baris kosong/tanpa kategori dilewati)." : '.'));
    }

    /**
     * Input atau edit satuan Nilai Dasar oleh Admin (berguna untuk KD & WKD atau menambah kekurangan 1-2 SKPD).
     */
    public function saveBaseline()
    {
        if (! $this->isSuper) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Akses ditolak: Hanya Admin / Superadmin yang dapat menginput nilai dasar.');
        }

        $baselineId = (int) $this->request->getPost('baseline_id');
        $kategori   = trim((string) $this->request->getPost('kategori'));
        $jenisGaji  = trim((string) $this->request->getPost('jenis_gaji'));
        $month      = (int) $this->request->getPost('month');
        $year       = $this->activeYear;
        $skpdId     = (int) $this->request->getPost('skpd_id');
        $customName = trim((string) $this->request->getPost('nama_unit_custom'));

        if (! in_array($kategori, ['pns', 'pppk_penuh', 'kd_wkd', 'tpp_pns', 'tpp_pppk'], true)) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Kategori eksternal tidak valid.');
        }
        if (! in_array($jenisGaji, ['gaji', 'susulan', 'thr', 'gaji13'], true)) {
            $jenisGaji = 'gaji';
        }
        if ($month < 1 || $month > 12) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Pilih periode bulan yang valid.');
        }
        if ($skpdId <= 0 && $customName === '') {
            if ($kategori === 'kd_wkd') {
                $customName = 'KD & WKD (Kepala Daerah & Wakil Kepala Daerah)';
            } else {
                return redirect()->to('/verifikasi-sp2d')->with('error', 'Pilih SKPD atau isi Nama Unit.');
            }
        }
        if ($skpdId > 0) {
            $customName = '';
        }

        $isTpp    = VerifikasiSp2dModel::isTppKategori($kategori);
        $sysEmp   = max(0, (int) preg_replace('/\D/', '', (string) $this->request->getPost('sys_employees')));
        $sysBruto = $isTpp ? ($this->parseRupiahNullable((string) $this->request->getPost('sys_bruto')) ?? 0.0) : 0.0;
        $sysIwp1  = $this->parseRupiahNullable((string) $this->request->getPost('sys_iwp1')) ?? 0.0;
        $sysIwp8  = $isTpp ? 0.0 : ($this->parseRupiahNullable((string) $this->request->getPost('sys_iwp8')) ?? 0.0);
        $sysPph   = $this->parseRupiahNullable((string) $this->request->getPost('sys_pph')) ?? 0.0;
        $sysNetto = $this->parseRupiahNullable((string) $this->request->getPost('sys_amount')) ?? 0.0;

        $model = new VerifikasiSp2dModel();
        $model->ensureTable();

        $payType = 'ext_' . $kategori . '_' . $jenisGaji;
        $pid     = VerifikasiSp2dModel::makeExternalPaymentId($skpdId, $customName, $year, $month);
        $now     = date('Y-m-d H:i:s');

        $existing = null;
        if ($baselineId > 0) {
            $row = $model->find($baselineId);
            if ($row && ! empty($row['is_external'])) {
                $existing = $row;
            }
        }
        if (! $existing) {
            $existing = $model->where('payment_type', $payType)->where('payment_id', $pid)->first();
        }

        if ($existing) {
            $uEmp   = $existing['usulan_employees'] !== null ? (int) $existing['usulan_employees'] : null;
            $uBruto = isset($existing['usulan_bruto']) && $existing['usulan_bruto'] !== null ? (float) $existing['usulan_bruto'] : null;
            $uIwp1  = $existing['usulan_iwp1'] !== null ? (float) $existing['usulan_iwp1'] : null;
            $uIwp8  = $existing['usulan_iwp8'] !== null ? (float) $existing['usulan_iwp8'] : null;
            $uPph   = $existing['usulan_pph'] !== null ? (float) $existing['usulan_pph'] : null;
            $uAmt   = $existing['usulan_amount'] !== null ? (float) $existing['usulan_amount'] : null;

            $isMatch = $isTpp
                ? VerifikasiSp2dModel::evaluateMatch5($sysEmp, $sysBruto, $sysIwp1, $sysPph, $sysNetto, $uEmp, $uBruto, $uIwp1, $uPph, $uAmt)
                : VerifikasiSp2dModel::evaluateMatch5($sysEmp, $sysIwp1, $sysIwp8, $sysPph, $sysNetto, $uEmp, $uIwp1, $uIwp8, $uPph, $uAmt);

            $model->update((int) $existing['id'], [
                'kategori'         => $kategori,
                'payment_type'     => $payType,
                'payment_id'       => $pid,
                'skpd_id'          => $skpdId,
                'nama_unit_custom' => $customName !== '' ? $customName : null,
                'month'            => $month,
                'sys_employees'    => $sysEmp,
                'sys_bruto'        => $sysBruto,
                'sys_iwp1'         => $sysIwp1,
                'sys_iwp8'         => $sysIwp8,
                'sys_pph'          => $sysPph,
                'sys_amount'       => $sysNetto,
                'is_match_system'  => $isMatch === null ? null : ($isMatch ? 1 : 0),
                'updated_at'       => $now,
            ]);
            $recId = (int) $existing['id'];
        } else {
            $recId = (int) $model->insert([
                'kategori'          => $kategori,
                'is_external'       => 1,
                'payment_type'      => $payType,
                'payment_id'        => $pid,
                'skpd_id'           => $skpdId,
                'nama_unit_custom'  => $customName !== '' ? $customName : null,
                'year'              => $year,
                'month'             => $month,
                'sys_employees'     => $sysEmp,
                'sys_bruto'         => $sysBruto,
                'sys_iwp1'          => $sysIwp1,
                'sys_iwp8'          => $sysIwp8,
                'sys_pph'           => $sysPph,
                'sys_amount'        => $sysNetto,
                'status_verifikasi' => 'belum_dicek',
                'created_at'        => $now,
                'updated_at'        => $now,
            ], true);
        }

        $katLabels = VerifikasiSp2dModel::kategoriLabelMap();
        AuditLogger::log('SAVE_BASELINE_SP2D', "Simpan satuan Nilai Dasar " . ($katLabels[$kategori] ?? $kategori) . " ({$month}/{$year})", 'tb_verifikasi_sp2d', $recId);

        return redirect()->to('/verifikasi-sp2d?kategori=' . urlencode($kategori) . '&month=' . $month)
            ->with('success', 'Data Nilai Dasar berhasil disimpan.');
    }

    public function deleteBaseline(int $id)
    {
        if (! $this->isSuper) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Akses ditolak.');
        }

        $model = new VerifikasiSp2dModel();
        $model->ensureTable();
        $row = $model->find($id);
        if (! $row || empty($row['is_external'])) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Data eksternal tidak ditemukan.');
        }

        $model->delete($id);
        AuditLogger::log('DELETE_BASELINE_SP2D', "Hapus Nilai Dasar eksternal #{$id}", 'tb_verifikasi_sp2d', $id);

        return redirect()->back()->with('success', 'Data Nilai Dasar eksternal berhasil dihapus.');
    }

    public function save()
    {
        if (! $this->canEditVerif()) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Akses ditolak: Hanya Verifikator / Admin / Superadmin yang dapat menyimpan hasil ceklist verifikasi.');
        }

        $type = trim((string) $this->request->getPost('payment_type'));
        $pid  = (int) $this->request->getPost('payment_id');
        if ($type === '' || $pid <= 0 || (! in_array($type, ['gaji', 'susulan', 'thr', 'gaji13'], true) && ! str_starts_with($type, 'ext_'))) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Target usulan gaji tidak valid.');
        }

        $model = new VerifikasiSp2dModel();
        $model->ensureTable();

        $target = $model->findTargetPayment($type, $pid);
        if (! $target) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Data usulan gaji tidak ditemukan.');
        }
        if ($this->allowedSkpdIds !== null) {
            if ((int) $target['skpd_id'] <= 0 || ! $this->canAccessSkpd((int) $target['skpd_id'])) {
                return redirect()->to('/verifikasi-sp2d')->with('error', 'Data usulan di luar kewenangan SKPD Anda.');
            }
        } elseif ((int) $target['skpd_id'] > 0 && ! $this->canAccessSkpd((int) $target['skpd_id'])) {
            return redirect()->to('/verifikasi-sp2d')->with('error', 'Data usulan di luar kewenangan SKPD Anda.');
        }

        $rawUsulanEmp = trim((string) $this->request->getPost('usulan_employees'));
        $usulanEmp    = ($rawUsulanEmp !== '' && is_numeric(preg_replace('/\D/', '', $rawUsulanEmp)))
            ? max(0, (int) preg_replace('/\D/', '', $rawUsulanEmp))
            : null;

        $usulanBruto = $this->parseRupiahNullable((string) $this->request->getPost('usulan_bruto'));
        $usulanIwp1  = $this->parseRupiahNullable((string) $this->request->getPost('usulan_iwp1'));
        $usulanIwp8  = $this->parseRupiahNullable((string) $this->request->getPost('usulan_iwp8'));
        $usulanPph   = $this->parseRupiahNullable((string) $this->request->getPost('usulan_pph'));
        $usulanAmt   = $this->parseRupiahNullable((string) $this->request->getPost('usulan_amount'));

        $targetKat = (string) ($target['kategori'] ?? 'pppk_pw');
        $isTpp     = VerifikasiSp2dModel::isTppKategori($targetKat);

        $sysEmp   = (int) $target['sys_employees'];
        $sysBruto = (float) ($target['sys_bruto'] ?? 0);
        $sysIwp1  = (float) ($target['sys_iwp1'] ?? 0);
        $sysIwp8  = (float) ($target['sys_iwp8'] ?? 0);
        $sysPph   = (float) ($target['sys_pph'] ?? 0);
        $sysAmt   = (float) $target['sys_amount'];

        if ($isTpp) {
            $usulanIwp8 = 0.0;
            $matchBool  = VerifikasiSp2dModel::evaluateMatch5(
                $sysEmp, $sysBruto, $sysIwp1, $sysPph, $sysAmt,
                $usulanEmp, $usulanBruto, $usulanIwp1, $usulanPph, $usulanAmt
            );
        } else {
            $usulanBruto = null;
            $matchBool   = VerifikasiSp2dModel::evaluateMatch5(
                $sysEmp, $sysIwp1, $sysIwp8, $sysPph, $sysAmt,
                $usulanEmp, $usulanIwp1, $usulanIwp8, $usulanPph, $usulanAmt
            );
        }
        $isMatch = $matchBool === null ? null : ($matchBool ? 1 : 0);

        $statusVerif   = trim((string) $this->request->getPost('status_verifikasi'));
        $validStatuses = array_keys(VerifikasiSp2dModel::statusMetaMap());
        if (! in_array($statusVerif, $validStatuses, true)) {
            $statusVerif = 'berkas_diterima';
        }

        $tglTerima = trim((string) $this->request->getPost('tgl_terima_berkas')) ?: null;
        $noSpp     = trim((string) $this->request->getPost('no_spp')) ?: null;
        $noSpm     = trim((string) $this->request->getPost('no_spm')) ?: null;
        $noSp2d    = trim((string) $this->request->getPost('no_sp2d')) ?: null;
        $tglSp2d   = trim((string) $this->request->getPost('tgl_sp2d')) ?: null;
        $catatan   = trim((string) $this->request->getPost('catatan')) ?: null;

        $now     = date('Y-m-d H:i:s');
        $userId  = (int) $this->session->get('user_id');
        $verName = trim((string) ($this->session->get('username') ?: 'Verifikator'));

        $payload = [
            'kategori'            => (string) ($target['kategori'] ?? 'pppk_pw'),
            'is_external'         => (int) ($target['is_external'] ?? 0),
            'payment_type'        => $type,
            'payment_id'          => $pid,
            'skpd_id'             => (int) $target['skpd_id'],
            'year'                => (int) $target['year'],
            'month'               => (int) $target['month'],
            'sys_employees'       => $sysEmp,
            'sys_bruto'           => $sysBruto,
            'sys_iwp1'            => $sysIwp1,
            'sys_iwp8'            => $sysIwp8,
            'sys_pph'             => $sysPph,
            'sys_amount'          => $sysAmt,
            'usulan_employees'    => $usulanEmp,
            'usulan_bruto'        => $usulanBruto,
            'usulan_iwp1'         => $usulanIwp1,
            'usulan_iwp8'         => $usulanIwp8,
            'usulan_pph'          => $usulanPph,
            'usulan_amount'       => $usulanAmt,
            'is_match_system'     => $isMatch,
            'chk_daftar_dicetak'  => $this->request->getPost('chk_daftar_dicetak') ? 1 : 0,
            'chk_rekap_kwitansi'  => $this->request->getPost('chk_rekap_kwitansi') ? 1 : 0,
            'chk_sptjm'           => $this->request->getPost('chk_sptjm') ? 1 : 0,
            'chk_rekening_valid'  => $this->request->getPost('chk_rekening_valid') ? 1 : 0,
            'chk_sesuai_sistem'   => $this->request->getPost('chk_sesuai_sistem') ? 1 : 0,
            'chk_berkas_diterima' => $this->request->getPost('chk_berkas_diterima') ? 1 : 0,
            'status_verifikasi'   => $statusVerif,
            'tgl_terima_berkas'   => $tglTerima,
            'tgl_verifikasi'      => $now,
            'no_spp'              => $noSpp,
            'no_spm'              => $noSpm,
            'no_sp2d'             => $noSp2d,
            'tgl_sp2d'            => $tglSp2d,
            'catatan'             => $catatan,
            'verified_by'         => $userId ?: null,
            'verified_by_name'    => $verName,
            'updated_at'          => $now,
        ];

        $existing = $model->where('payment_type', $type)->where('payment_id', $pid)->first();
        if ($existing) {
            $model->update((int) $existing['id'], $payload);
            $recordId = (int) $existing['id'];
        } else {
            $payload['created_at'] = $now;
            $recordId = (int) $model->insert($payload, true);
        }

        $katLabels = VerifikasiSp2dModel::kategoriLabelMap();
        $katLbl    = $katLabels[$target['kategori'] ?? 'pppk_pw'] ?? 'PPPK-PW';
        AuditLogger::log(
            'VERIFIKASI_SP2D',
            "Verifikasi berkas [{$katLbl}] {$type} #{$pid} ({$target['nama_skpd']}) -> Status: {$statusVerif}",
            'tb_verifikasi_sp2d',
            $recordId
        );

        return redirect()->back()->with('success', "Ceklist verifikasi [{$katLbl}] {$target['nama_skpd']} berhasil disimpan.");
    }

    public function exportCsv()
    {
        if (! $this->canAccess('verifikasi-sp2d') && ! $this->isSuper && ! $this->isVerifikator) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $filters = $this->readFilters();
        $model   = new VerifikasiSp2dModel();
        $data    = $model->getMonitoringData(
            $this->activeYear,
            $filters['kategori'],
            $filters['type'],
            $filters['month'],
            $filters['skpdId'],
            $filters['skpdIds'],
            $filters['status'],
            $filters['search']
        );

        $statusMeta = VerifikasiSp2dModel::statusMetaMap();
        $filename   = 'monitoring_verifikasi_sp2d_TA_' . $this->activeYear . '_' . date('Ymd_His') . '.csv';

        $fh = fopen('php://temp', 'r+');
        fwrite($fh, "\xEF\xBB\xBF");
        fputcsv($fh, [
            'No',
            'Kategori',
            'Jenis Gaji',
            'Periode Bulan',
            'Tahun',
            'SKPD / Unit Kerja',
            'Kode Sub-Kegiatan',
            'Acuan JUM.PEG',
            'Acuan Bruto TPP',
            'Acuan 1%',
            'Acuan 8%',
            'Acuan PPH',
            'Acuan Netto',
            'Rekap SPM JUM.PEG',
            'Rekap SPM Bruto TPP',
            'Rekap SPM 1%',
            'Rekap SPM 8%',
            'Rekap SPM PPH',
            'Rekap SPM Netto',
            'Kecocokan',
            'Daftar Dicetak',
            'Berkas Diterima',
            'Ceklist (dari 6)',
            'Status Verifikasi',
            'Tgl Terima Berkas',
            'No SPP',
            'No SPM',
            'No SP2D',
            'Tgl SP2D',
            'Verifikator',
            'Catatan',
        ], ';');

        foreach ($data['rows'] as $idx => $r) {
            $matchLabel = $r['is_match_system'] === null ? 'Belum Diinput' : ($r['is_match_system'] ? 'COCOK' : 'SELISIH');
            $stLabel    = $statusMeta[$r['status_verifikasi']]['label'] ?? $r['status_verifikasi'];
            $bulanLabel = $r['month'] > 0 ? bulan_indo((int) $r['month']) : '-';
            $fmtNum     = static fn ($v) => $v !== null ? number_format((float) $v, 0, ',', '') : '';

            fputcsv($fh, [
                $idx + 1,
                $r['kategori_label'],
                $r['type_label'],
                $bulanLabel,
                $r['year'],
                $r['nama_skpd'],
                $r['kode_sub_giat'],
                $r['sys_employees'],
                $fmtNum($r['sys_bruto'] ?? 0),
                $fmtNum($r['sys_iwp1']),
                $fmtNum($r['sys_iwp8']),
                $fmtNum($r['sys_pph']),
                $fmtNum($r['sys_amount']),
                $r['usulan_employees'] !== null ? $r['usulan_employees'] : '',
                $fmtNum($r['usulan_bruto'] ?? null),
                $fmtNum($r['usulan_iwp1']),
                $fmtNum($r['usulan_iwp8']),
                $fmtNum($r['usulan_pph']),
                $fmtNum($r['usulan_amount']),
                $matchLabel,
                $r['chk_daftar_dicetak'] ? 'Ya' : 'Belum',
                $r['chk_berkas_diterima'] ? 'Ya' : 'Belum',
                $r['chk_done'] . '/6',
                $stLabel,
                $r['tgl_terima_berkas'] ?: '',
                $r['no_spp'] ?: '',
                $r['no_spm'] ?: '',
                $r['no_sp2d'] ?: '',
                $r['tgl_sp2d'] ?: '',
                $r['verified_by_name'] ?: '',
                $r['catatan'] ?: '',
            ], ';');
        }

        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody((string) $csv);
    }

    public function printMonitoring()
    {
        if (! $this->canAccess('verifikasi-sp2d') && ! $this->isSuper && ! $this->isVerifikator) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $filters = $this->readFilters();
        $model   = new VerifikasiSp2dModel();
        $data    = $model->getMonitoringData(
            $this->activeYear,
            $filters['kategori'],
            $filters['type'],
            $filters['month'],
            $filters['skpdId'],
            $filters['skpdIds'],
            $filters['status'],
            $filters['search']
        );

        $repModel   = new ReportSettingModel();
        $targetSkpd = $filters['skpdId'] ?: ($this->userSkpdId ?: 1);
        $repSetting = $repModel->getBySkpd($targetSkpd);

        return $this->render('verifikasi_sp2d/print', [
            'title'          => 'Cetak Monitoring Verifikasi Berkas SP2D TA ' . $this->activeYear,
            'kpi'            => $data['kpi'],
            'rows'           => $data['rows'],
            'kategoriLabels' => VerifikasiSp2dModel::kategoriLabelMap(),
            'statusMeta'     => VerifikasiSp2dModel::statusMetaMap(),
            'reportSetting'  => $repSetting,
            'filterKategori' => $filters['kategori'],
            'filterMonth'    => $filters['month'],
            'filterType'     => $filters['type'],
            'filterStatus'   => $filters['status'],
        ]);
    }

    private function canEditVerif(): bool
    {
        return $this->isSuper
            || $this->isVerifikator
            || $this->can('verify', 'verifikasi-sp2d')
            || $this->can('edit', 'verifikasi-sp2d')
            || $this->can('create', 'verifikasi-sp2d');
    }

    /**
     * @return array{kategori: ?string, type: ?string, month: ?int, skpdId: ?int, skpdIds: ?array, status: ?string, search: ?string}
     */
    private function readFilters(): array
    {
        $kategori = trim((string) $this->request->getGet('kategori')) ?: null;
        if ($kategori !== null && ! array_key_exists($kategori, VerifikasiSp2dModel::kategoriLabelMap())) {
            $kategori = null;
        }

        $type = trim((string) $this->request->getGet('type')) ?: null;
        if ($type !== null && ! in_array($type, ['gaji', 'susulan', 'thr', 'gaji13'], true)) {
            $type = null;
        }

        $month = $this->request->getGet('month') ? (int) $this->request->getGet('month') : null;
        if ($month !== null && ($month < 1 || $month > 12)) {
            $month = null;
        }

        if ($this->isSuper || ($this->isVerifikator && $this->allowedSkpdIds === null)) {
            $skpdId  = ($this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== '') ? (int) $this->request->getGet('skpd_id') : null;
            $skpdIds = null;
        } elseif ($this->isKoordinator || ($this->isVerifikator && ! empty($this->allowedSkpdIds))) {
            $reqSkpd = ($this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== '') ? (int) $this->request->getGet('skpd_id') : null;
            $skpdId  = ($reqSkpd && $this->canAccessSkpd($reqSkpd)) ? $reqSkpd : null;
            $skpdIds = $skpdId ? null : $this->allowedSkpdIds;
        } else {
            $skpdId  = $this->userSkpdId;
            $skpdIds = null;
        }

        $status               = trim((string) $this->request->getGet('status')) ?: null;
        $allowedStatusFilters = array_merge(array_keys(VerifikasiSp2dModel::statusMetaMap()), ['selisih', 'dicetak']);
        if ($status !== null && ! in_array($status, $allowedStatusFilters, true)) {
            $status = null;
        }

        $search = trim((string) $this->request->getGet('q')) ?: null;

        return [
            'kategori' => $kategori,
            'type'     => $type,
            'month'    => $month,
            'skpdId'   => $skpdId,
            'skpdIds'  => $skpdIds,
            'status'   => $status,
            'search'   => $search,
        ];
    }

    /**
     * Parse worksheet pertama file .xlsx menjadi array baris asosiatif bernormalisasi header.
     *
     * @return list<array<string, string>>
     */
    private function parseXlsxRows(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new \RuntimeException('File .xlsx tidak dapat dibuka.');
        }

        $sharedStrings = [];
        $ssXml         = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $sx = @simplexml_load_string($ssXml);
            if ($sx !== false && isset($sx->si)) {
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
            throw new \RuntimeException('Worksheet pertama (sheet1.xml) tidak ditemukan.');
        }

        $sheet = @simplexml_load_string($sheetXml);
        if ($sheet === false || ! isset($sheet->sheetData)) {
            throw new \RuntimeException('Struktur XML sheet1 tidak valid.');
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
                    $value = $sharedStrings[(int) ((string) $c->v)] ?? '';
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
                $tempHeaders = [];
                foreach ($rowCells as $col => $hVal) {
                    if ($hVal !== '') {
                        $tempHeaders[$col] = preg_replace('/[^A-Z0-9%]/', '', strtoupper($hVal)) ?? '';
                    }
                }
                if (in_array('NETTO', $tempHeaders, true) || in_array('JUMPEG', $tempHeaders, true) || in_array('UMPEG', $tempHeaders, true)) {
                    $headers = $tempHeaders;
                }
                continue;
            }

            $assoc = [];
            foreach ($headers as $col => $hKey) {
                $assoc[$hKey] = $rowCells[$col] ?? '';
            }
            $rows[] = $assoc;
        }

        return $rows;
    }

    /**
     * Parse file .csv menjadi array baris asosiatif bernormalisasi header.
     *
     * @return list<array<string, string>>
     */
    private function parseCsvRows(string $path): array
    {
        $fh = fopen($path, 'rb');
        if ($fh === false) {
            throw new \RuntimeException('File CSV tidak dapat dibaca.');
        }

        $firstLine = (string) fgets($fh);
        rewind($fh);
        $delim = (substr_count($firstLine, ';') >= substr_count($firstLine, ',')) ? ';' : ',';

        $headers = [];
        $rows    = [];
        while (($line = fgetcsv($fh, 0, $delim)) !== false) {
            if (empty($headers)) {
                $temp = [];
                foreach ($line as $idx => $hVal) {
                    $hClean = preg_replace('/^\xEF\xBB\xBF/', '', trim((string) $hVal));
                    $norm   = preg_replace('/[^A-Z0-9%]/', '', strtoupper((string) $hClean)) ?? '';
                    if ($norm !== '') {
                        $temp[$idx] = $norm;
                    }
                }
                if (! empty($temp)) {
                    $headers = $temp;
                }
                continue;
            }

            $assoc = [];
            foreach ($headers as $idx => $hKey) {
                $assoc[$hKey] = trim((string) ($line[$idx] ?? ''));
            }
            $rows[] = $assoc;
        }
        fclose($fh);

        return $rows;
    }

    private function resolveRowKategori(string $rawKat, string $fallback): ?string
    {
        $k = preg_replace('/[^A-Z0-9]/', '', strtoupper(trim($rawKat))) ?? '';
        if ($k !== '') {
            if (str_contains($k, 'TPP') && (str_contains($k, 'PPPK') || str_contains($k, 'P3K'))) {
                return 'tpp_pppk';
            }
            if (str_contains($k, 'TPP') && str_contains($k, 'PNS')) {
                return 'tpp_pns';
            }
            if (str_contains($k, 'KD') || str_contains($k, 'WKD') || str_contains($k, 'KEPALADAERAH')) {
                return 'kd_wkd';
            }
            if (str_contains($k, 'PPPK') || str_contains($k, 'P3K')) {
                return 'pppk_penuh';
            }
            if (str_contains($k, 'PNS')) {
                return 'pns';
            }
            return null;
        }
        return in_array($fallback, ['pns', 'pppk_penuh', 'kd_wkd', 'tpp_pns', 'tpp_pppk'], true) ? $fallback : null;
    }

    private function normalizeSkpdName(string $name): string
    {
        $s = strtolower(trim($name));
        $s = str_replace(['&', 'prov. kalsel', 'provinsi kalimantan selatan', 'pemerintah provinsi'], ['dan', '', '', ''], $s);
        $s = preg_replace('/[^a-z0-9]/', '', $s) ?? '';
        return $s;
    }

    private function parseNumberCell($val): float
    {
        $parsed = $this->parseRupiahNullable((string) $val);
        return $parsed ?? 0.0;
    }

    private function parseRupiahNullable(string $raw): ?float
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        $clean = str_replace(['Rp', 'rp', ' ', "\u{00A0}"], '', $raw);
        if (strpos($clean, ',') !== false && strpos($clean, '.') !== false) {
            // Deteksi format Indonesia (1.234.567,89) vs Inggris (1,234,567.89)
            $lastComma = strrpos($clean, ',');
            $lastDot   = strrpos($clean, '.');
            if ($lastComma > $lastDot) {
                $clean = str_replace('.', '', $clean);
                $clean = str_replace(',', '.', $clean);
            } else {
                $clean = str_replace(',', '', $clean);
            }
        } elseif (strpos($clean, '.') !== false && preg_match('/^\d{1,3}(\.\d{3})+$/', $clean)) {
            $clean = str_replace('.', '', $clean);
        } elseif (strpos($clean, ',') !== false) {
            if (preg_match('/^\d{1,3}(,\d{3})+$/', $clean)) {
                $clean = str_replace(',', '', $clean);
            } else {
                $clean = str_replace(',', '.', $clean);
            }
        }
        $clean = preg_replace('/[^0-9.]/', '', $clean);
        if ($clean === '') {
            return null;
        }
        return round((float) $clean, 2);
    }
}
