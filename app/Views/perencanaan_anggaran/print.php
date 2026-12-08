<?php
[$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, 'BADAN PENGELOLA KEUANGAN DAN ASET DAERAH (BPKAD)');
$namaKepala = ($reportSetting['nama_kepala'] ?? '') ?: '-';
$nipKepala = ($reportSetting['nip_kepala'] ?? '') ?: '-';
$jabKepala = ($reportSetting['jabatan_kepala'] ?? '') ?: 'Kepala BPKAD Provinsi Kalimantan Selatan';
$namaBend = ($reportSetting['nama_bendahara'] ?? '') ?: '-';
$nipBend = ($reportSetting['nip_bendahara'] ?? '') ?: '-';
$jabBend = ($reportSetting['jabatan_bendahara'] ?? '') ?: 'Kuasa Bendahara Umum Daerah (BUD)';

$isDraft = ($status === 'draf');
$jkkLblPA = rtrim(rtrim(number_format(\App\Libraries\TaxCalculator::getActiveJkkRate(), 2, ',', ''), '0'), ',') . '%';
$jkmLblPA = rtrim(rtrim(number_format(\App\Libraries\TaxCalculator::getActiveJkmRate(), 2, ',', ''), '0'), ',') . '%';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title><?= esc($judulDoc) ?> - TA <?= (int) $filter['year'] ?></title>
  <style>
    @page {
      size: A4 landscape;
      margin: 12mm 14mm;
    }

    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 8.5pt;
      color: #000;
      margin: 0;
      padding: 18px;
      line-height: 1.3;
      position: relative;
    }

    .print-bar {
      background: #EEF2FF;
      border: 1px solid #C7D2FE;
      padding: 10px 16px;
      margin-bottom: 16px;
      border-radius: 8px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .print-btn {
      background: #4F46E5;
      color: #fff;
      border: none;
      padding: 8px 18px;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      font-size: 13px;
    }

    .paper-badge {
      font-size: 11px;
      background: #fff;
      color: #374151;
      padding: 3px 8px;
      border-radius: 4px;
      border: 1px solid #D1D5DB;
      font-weight: 600;
      margin-left: 6px;
    }

    @media print {
      body {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        padding: 0;
      }

      .print-bar {
        display: none !important;
      }

      .page-break {
        page-break-before: always;
      }
    }

    .kop {
      text-align: center;
      border-bottom: 3px double #000;
      padding-bottom: 6px;
      margin-bottom: 10px;
    }

    .kop .l1 {
      font-size: 11pt;
      font-weight: bold;
      text-transform: uppercase;
    }

    .kop .l2 {
      font-size: 13pt;
      font-weight: bold;
      text-transform: uppercase;
      margin: 1px 0;
    }

    .kop .l3 {
      font-size: 8.5pt;
    }

    .doc-title {
      text-align: center;
      font-weight: bold;
      font-size: 11pt;
      margin: 6px 0 2px;
      text-transform: uppercase;
      line-height: 1.3;
    }

    .doc-sub {
      text-align: center;
      font-size: 9pt;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .meta-box {
      width: 100%;
      border: 1px solid #000;
      border-collapse: collapse;
      margin-bottom: 10px;
      font-size: 8.5pt;
    }

    .meta-box td {
      padding: 4px 8px;
      border: 1px solid #000;
    }

    .meta-lbl {
      width: 160px;
      font-weight: bold;
      background: #F8FAFC;
    }

    table.data-grid {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 10px;
      font-size: 8pt;
    }

    table.data-grid th,
    table.data-grid td {
      border: 1px solid #000;
      padding: 4px 6px;
    }

    table.data-grid th {
      background: #F1F5F9;
      font-weight: bold;
      text-align: center;
    }

    .num {
      text-align: right;
      white-space: nowrap;
      font-family: monospace;
    }

    .ctr {
      text-align: center;
    }

    .sign-grid {
      width: 100%;
      margin-top: 14px;
      border-collapse: collapse;
      font-size: 8.5pt;
      page-break-inside: avoid;
    }

    .sign-grid td {
      width: 33.33%;
      text-align: center;
      vertical-align: top;
      padding: 2px 8px;
    }

    .sign-space {
      height: 48px;
    }

    /* WATERMARK DRAF */
    .watermark-container {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(-30deg);
      font-size: 110pt;
      font-weight: 900;
      color: rgba(220, 38, 38, 0.12);
      pointer-events: none;
      z-index: 9999;
      user-select: none;
      text-transform: uppercase;
      letter-spacing: 12px;
    }

    .draft-badge-banner {
      background: #FEF2F2;
      border: 1px dashed #EF4444;
      color: #991B1B;
      padding: 6px 12px;
      font-size: 8pt;
      font-weight: bold;
      text-align: center;
      margin-bottom: 10px;
    }
  </style>
</head>

<body>

  <?php if ($isDraft): ?>
    <div class="watermark-container">DRAF</div>
  <?php endif; ?>

  <div class="print-bar">
    <div>
      <strong>Pratinjau Kertas Kerja Perencanaan Anggaran Belanja PPPK-PW</strong> — Pemprov Kalsel
      <span class="paper-badge">Kertas: A4 (Landscape)</span>
      <span class="paper-badge"
        style="background:<?= $isDraft ? '#FEF2F2; color:#991B1B;' : '#ECFDF5; color:#065F46;' ?>">
        Status: <?= strtoupper($status) ?>
      </span>
    </div>
    <button class="print-btn" onclick="window.print()">Cetak / Simpan PDF (A4)</button>
  </div>

  <?php if ($isDraft): ?>
    <div class="draft-badge-banner">
      *** STATUS DOKUMEN: DRAF SIMULASI — BELUM DISETUJUI TAPD / HANYA UNTUK KEPERLUAN ANALISIS PERENCANAAN ANGGARAN ***
    </div>
  <?php endif; ?>

  <?= render_report_kop($kop1, $kop2, $kop3, $reportSetting ?? null) ?>

  <div class="doc-title">
    <?= esc($judulDoc) ?><br>
    <span style="font-size:9.5pt; font-weight:bold;">BELANJA BARANG DAN JASA (AKUN REKENING BAS 5.1.02)</span>
  </div>
  <div class="doc-sub">
    TAHUN ANGGARAN <?= (int) $filter['year'] ?> — PEMERINTAH PROVINSI KALIMANTAN SELATAN
  </div>

  <table class="meta-box">
    <tr>
      <td class="meta-lbl">Tahun Anggaran</td>
      <td><strong>TA <?= (int) $filter['year'] ?></strong></td>
      <td class="meta-lbl">Total Jiwa PPPK-PW</td>
      <td><strong><?= number_format($summary['total_pegawai'], 0, ',', '.') ?> Jiwa</strong></td>
    </tr>
    <tr>
      <td class="meta-lbl">Sumber Dana</td>
      <td>
        <?php
          $sdUpper = strtoupper($filter['sumber_dana'] ?? 'SEMUA');
          echo match($sdUpper) {
            'APBD'  => 'APBD (Anggaran Pendapatan dan Belanja Daerah Murni)',
            'BLUD'  => 'BLUD (Badan Layanan Umum Daerah - Rumah Sakit Daerah)',
            default => 'SEMUA (Gabungan APBD & BLUD)',
          };
        ?>
      </td>
      <td class="meta-lbl">Total Belanja Upah/Honor</td>
      <td><strong><?= rupiah($summary['total_upah']) ?></strong></td>
    </tr>
    <tr>
      <td class="meta-lbl">Dasar Penganggaran</td>
      <td>Permendagri 90/2019, PP 70/2015, Perpres 64/2020</td>
      <td class="meta-lbl">Total Iuran Pemda (BPJS+JKK+JKM)</td>
      <td><strong><?= rupiah($summary['total_bpjs'] + $summary['total_jkk'] + $summary['total_jkm']) ?></strong></td>
    </tr>
    <tr>
      <td class="meta-lbl">Status Dokumen</td>
      <td><strong><?= strtoupper($status) ?></strong> <?= $isDraft ? '(DRAF SIMULASI)' : '(DOKUMEN DEFINITIF)' ?></td>
      <td class="meta-lbl" style="background:#ECFDF5; color:#065F46;">GRAND TOTAL KEBUTUHAN APBD</td>
      <td style="background:#ECFDF5;"><strong
          style="font-size:10pt; color:#059669;"><?= rupiah($summary['grand_total']) ?></strong></td>
    </tr>
    <tr>
      <td class="meta-lbl" style="background:#EFF6FF; color:#1E40AF; font-size:7.5pt;">1. PAGU DPA SKPD (GAJI)</td>
      <td style="background:#EFF6FF;">
        <strong style="color:#1E40AF;"><?= rupiah($summary['total_upah']) ?></strong>
        <span style="font-size:7pt; color:#4B5563;">(Dianggarkan di 41 SKPD Induk &amp; Turunannya &bull;
          <?= number_format($summary['total_pegawai'], 0, ',', '.') ?> Jiwa)</span>
      </td>
      <td class="meta-lbl" style="background:#F5F3FF; color:#5B21B6; font-size:7.5pt;">2. PAGU DPA PPKD (JAMSOS)</td>
      <td style="background:#F5F3FF;">
        <strong style="color:#5B21B6;"><?= rupiah($summary['pagu_dpa_ppkd_total']) ?></strong>
        <span style="font-size:7pt; color:#4B5563;">(Dianggarkan terpusat di BPKAD selaku PPKD &bull; BPJS 4%, JKK,
          JKM)</span>
      </td>
    </tr>
  </table>

  <!-- TABEL RINCIAN BELANJA RKA SIPD-RI -->
  <table class="data-grid">
    <thead>
      <tr>
        <th style="width:145px;">Kode Rekening</th>
        <th>Uraian Rekening Belanja &amp; Rincian Komponen</th>
        <th style="width:160px;">Koefisien Volume</th>
        <th style="width:85px;">Satuan</th>
        <th style="width:115px;">Harga Satuan (Rp)</th>
        <th style="width:145px;">Jumlah Total (Rp)</th>
      </tr>
    </thead>
    <tbody>
      <!-- I. BELANJA GAJI / JASA TENAGA PPPK PARUH WAKTU -->
      <tr style="background:#F0FDF4; font-weight:bold;">
        <td colspan="6" style="padding:4px 8px; font-size:8.5pt; color:#166534;">
          I. BELANJA GAJI / JASA TENAGA PPPK PARUH WAKTU (AKUN BAS 5.1.02.02.0002.00008 s/d 00013) &mdash; Koefisien:
          <?= $filter['durasi_upah'] ?> Bulan
        </td>
      </tr>
      <?php foreach ($rekapRumpun as $cr): ?>
        <?php if ($cr['count'] === 0)
          continue; ?>
        <tr>
          <td style="font-family:monospace; font-weight:bold;"><?= esc($cr['kode_upah']) ?></td>
          <td>
            <strong><?= esc('Belanja Gaji / Jasa Tenaga PPPK Paruh Waktu pada ' . $cr['label']) ?></strong><br>
            <span style="font-size:7.5pt; color:#374151;">[#]
              <?= esc('Belanja Gaji PPPK Paruh Waktu pada ' . $cr['label']) ?></span><br>
            <span style="font-size:7pt; color:#4B5563;">Sumber Dana: <?= esc($cr['sumber_dana']) ?></span><br>
            <span style="font-size:7.5pt;">[-] <?= esc($cr['sub_upah']) ?></span><br>
            <span style="font-size:7pt; font-style:italic; color:#6B7280;">Spesifikasi: Gaji Flat Riil Database
              (<?= esc($cr['spesifikasi_upah']) ?>)</span>
            <?php if (!empty($cr['jabatan_breakdown'])): ?>
              <br><span style="font-size:6.8pt; color:#1F2937; font-weight:bold;">Komposisi Jabatan:</span>
              <span style="font-size:6.8pt; color:#4B5563;">
                <?php
                $pList = [];
                foreach ($cr['jabatan_breakdown'] as $jn => $jc) {
                  $pList[] = esc($jn) . ' (' . number_format($jc, 0, ',', '.') . ')';
                }
                echo implode(', ', $pList);
                ?>
              </span>
            <?php endif; ?>
          </td>
          <td class="ctr" style="font-weight:bold;"><?= number_format($cr['count'], 0, ',', '.') ?> Orang &times;
            <?= $cr['durasi_upah'] ?> Bulan
          </td>
          <td class="ctr">Orang / Bulan</td>
          <td class="num"><?= rupiah($cr['avg_bruto_bln'], false) ?></td>
          <td class="num" style="font-weight:bold;"><?= rupiah($cr['anggaran_upah'], false) ?></td>
        </tr>
      <?php endforeach; ?>
      <tr style="background:#F0FDF4; font-weight:bold;">
        <td colspan="5" style="text-align:right; padding:4px 8px; font-size:8pt; color:#166534;">SUB TOTAL BELANJA GAJI
          PPPK PARUH WAKTU:</td>
        <td class="num" style="font-weight:bold; color:#166534; padding:4px 8px;">
          <?= rupiah($summary['total_upah'], false) ?>
        </td>
      </tr>

      <!-- II. BELANJA IURAN JAMINAN KESEHATAN (BPJS 4%) -->
      <tr style="background:#EFF6FF; font-weight:bold;">
        <td colspan="6" style="padding:4px 8px; font-size:8.5pt; color:#1E40AF;">
          II. BELANJA IURAN JAMINAN KESEHATAN (BPJS 4% BEBAN PEMDA) (AKUN BAS 5.1.02.02.0002.00014 s/d 00021) &mdash;
          Koefisien: <?= $filter['durasi_bpjs'] ?> Bulan
        </td>
      </tr>
      <?php foreach ($rekapRumpun as $cr): ?>
        <?php if ($cr['count'] === 0)
          continue; ?>
        <tr>
          <td style="font-family:monospace; font-weight:bold;"><?= esc($cr['kode_bpjs']) ?></td>
          <td>
            <strong><?= esc('Belanja Iuran Jaminan Kesehatan bagi PPPK Paruh Waktu pada ' . $cr['label']) ?></strong><br>
            <span style="font-size:7.5pt; color:#374151;">[#]
              <?= esc('Belanja Iuran Jaminan Kesehatan bagi PPPK Paruh Waktu pada ' . $cr['label']) ?></span><br>
            <span style="font-size:7pt; color:#4B5563;">Sumber Dana: <?= esc($cr['sumber_dana']) ?></span><br>
            <span style="font-size:7.5pt;">[-] <?= esc($cr['sub_bpjs']) ?></span><br>
            <span style="font-size:7pt; font-style:italic; color:#6B7280;">Spesifikasi: Belanja Iuran Jaminan Kesehatan
              bagi PPPK Paruh Waktu (4% Pemda)</span>
          </td>
          <td class="ctr" style="font-weight:bold;"><?= number_format($cr['count'], 0, ',', '.') ?> Orang &times;
            <?= $cr['durasi_bpjs'] ?> Bulan
          </td>
          <td class="ctr">Orang / Bulan</td>
          <td class="num"><?= rupiah($cr['avg_bpjs_bln'], false) ?></td>
          <td class="num" style="font-weight:bold;"><?= rupiah($cr['anggaran_bpjs'], false) ?></td>
        </tr>
      <?php endforeach; ?>
      <tr style="background:#EFF6FF; font-weight:bold;">
        <td colspan="5" style="text-align:right; padding:4px 8px; font-size:8pt; color:#1E40AF;">SUB TOTAL IURAN JAMINAN
          KESEHATAN (4% PEMDA):</td>
        <td class="num" style="font-weight:bold; color:#1E40AF; padding:4px 8px;">
          <?= rupiah($summary['total_bpjs'], false) ?>
        </td>
      </tr>

      <!-- III. BELANJA IURAN JAMINAN KECELAKAAN KERJA (JKK 0,24%) -->
      <tr style="background:#FFFBEB; font-weight:bold;">
        <td colspan="6" style="padding:4px 8px; font-size:8.5pt; color:#92400E;">
          III. BELANJA IURAN JAMINAN KECELAKAAN KERJA (JKK <?= esc($jkkLblPA) ?> BEBAN PEMDA) (AKUN BAS 5.1.02.02.0002.00022 s/d 00029)
          &mdash; Koefisien: <?= $filter['durasi_jkk'] ?> Bulan
        </td>
      </tr>
      <?php foreach ($rekapRumpun as $cr): ?>
        <?php if ($cr['count'] === 0)
          continue; ?>
        <tr>
          <td style="font-family:monospace; font-weight:bold;"><?= esc($cr['kode_jkk']) ?></td>
          <td>
            <strong><?= esc('Belanja Iuran Jaminan Kecelakaan Kerja bagi PPPK Paruh Waktu pada ' . $cr['label']) ?></strong><br>
            <span style="font-size:7.5pt; color:#374151;">[#]
              <?= esc('Belanja Iuran Jaminan Kecelakaan Kerja bagi PPPK Paruh Waktu pada ' . $cr['label']) ?></span><br>
            <span style="font-size:7.5pt;">[-] <?= esc($cr['sub_jkk']) ?></span><br>
            <span style="font-size:7pt; font-style:italic; color:#6B7280;">Spesifikasi:
              <?= esc($cr['spesifikasi_upah']) ?> (<?= esc($jkkLblPA) ?> Pemda)</span>
          </td>
          <td class="ctr" style="font-weight:bold;"><?= number_format($cr['count'], 0, ',', '.') ?> Orang &times;
            <?= $cr['durasi_jkk'] ?> Bulan
          </td>
          <td class="ctr">Orang / Bulan</td>
          <td class="num"><?= rupiah($cr['avg_jkk_bln'], false) ?></td>
          <td class="num" style="font-weight:bold;"><?= rupiah($cr['anggaran_jkk'], false) ?></td>
        </tr>
      <?php endforeach; ?>
      <tr style="background:#FFFBEB; font-weight:bold;">
        <td colspan="5" style="text-align:right; padding:4px 8px; font-size:8pt; color:#92400E;">SUB TOTAL IURAN JKK
          (<?= esc($jkkLblPA) ?> PEMDA):</td>
        <td class="num" style="font-weight:bold; color:#92400E; padding:4px 8px;">
          <?= rupiah($summary['total_jkk'], false) ?>
        </td>
      </tr>

      <!-- IV. BELANJA IURAN JAMINAN KEMATIAN (JKM 0,72%) -->
      <tr style="background:#FEF2F2; font-weight:bold;">
        <td colspan="6" style="padding:4px 8px; font-size:8.5pt; color:#991B1B;">
          IV. BELANJA IURAN JAMINAN KEMATIAN (JKM <?= esc($jkmLblPA) ?> BEBAN PEMDA) (AKUN BAS 5.1.02.02.0002.00030 s/d 00037) &mdash;
          Koefisien: <?= $filter['durasi_jkm'] ?> Bulan
        </td>
      </tr>
      <?php foreach ($rekapRumpun as $cr): ?>
        <?php if ($cr['count'] === 0)
          continue; ?>
        <tr>
          <td style="font-family:monospace; font-weight:bold;"><?= esc($cr['kode_jkm']) ?></td>
          <td>
            <strong><?= esc('Belanja Iuran Jaminan Kematian bagi PPPK Paruh Waktu pada ' . $cr['label']) ?></strong><br>
            <span style="font-size:7.5pt; color:#374151;">[#]
              <?= esc('Belanja Iuran Jaminan Kematian bagi PPPK Paruh Waktu pada ' . $cr['label']) ?></span><br>
            <span style="font-size:7.5pt;">[-] <?= esc($cr['sub_jkm']) ?></span><br>
            <span style="font-size:7pt; font-style:italic; color:#6B7280;">Spesifikasi:
              <?= esc($cr['spesifikasi_upah']) ?> (<?= esc($jkmLblPA) ?> Pemda)</span>
          </td>
          <td class="ctr" style="font-weight:bold;"><?= number_format($cr['count'], 0, ',', '.') ?> Orang &times;
            <?= $cr['durasi_jkm'] ?> Bulan
          </td>
          <td class="ctr">Orang / Bulan</td>
          <td class="num"><?= rupiah($cr['avg_jkm_bln'], false) ?></td>
          <td class="num" style="font-weight:bold;"><?= rupiah($cr['anggaran_jkm'], false) ?></td>
        </tr>
      <?php endforeach; ?>
      <tr style="background:#FEF2F2; font-weight:bold;">
        <td colspan="5" style="text-align:right; padding:4px 8px; font-size:8pt; color:#991B1B;">SUB TOTAL IURAN JKM
          (<?= esc($jkmLblPA) ?> PEMDA):</td>
        <td class="num" style="font-weight:bold; color:#991B1B; padding:4px 8px;">
          <?= rupiah($summary['total_jkm'], false) ?>
        </td>
      </tr>
    </tbody>
    <tfoot>
      <tr style="background:#F1F5F9; font-weight:bold;">
        <td colspan="5" style="text-align:right; padding:6px 10px;">TOTAL ANGGARAN BELANJA BARANG &amp; JASA (APBD):
        </td>
        <td class="num" style="font-size:9pt; color:#065F46; padding:6px 8px;"><?= rupiah($summary['grand_total']) ?>
        </td>
      </tr>
    </tfoot>
  </table>

  <!-- TANDA TANGAN / PENGESAHAN DOKUMEN HALAMAN UTAMA -->
  <table class="sign-grid">
    <tr>
      <td>
        Mengetahui,<br>
        <strong>Tim Anggaran Pemerintah Daerah (TAPD)</strong><br>
        Provinsi Kalimantan Selatan
        <div class="sign-space"></div>
        <strong><u>H. SYAMSIR RAHMAN, S.T., M.Si.</u></strong><br>
        NIP. 19710815 199803 1 005
      </td>
      <td>
        Disetujui Oleh,<br>
        <strong><?= esc($jabKepala) ?></strong>
        <div class="sign-space"></div>
        <strong><u><?= esc($namaKepala) ?></u></strong><br>
        NIP. <?= esc($nipKepala) ?>
      </td>
      <td>
        Banjarbaru, <?= tgl_indo(date('Y-m-d')) ?><br>
        <strong><?= esc($jabBend) ?></strong>
        <div class="sign-space"></div>
        <strong><u><?= esc($namaBend) ?></u></strong><br>
        NIP. <?= esc($nipBend) ?>
      </td>
    </tr>
  </table>

  <!-- ======================================================== -->
  <!-- LAMPIRAN: PENJABARAN ALOKASI GAJI PER SKPD & TURUNANNYA   -->
  <!-- ======================================================== -->
  <div class="page-break"></div>

  <?= render_report_kop($kop1, $kop2, $kop3, $reportSetting ?? null, ['style' => 'margin-top:8px;']) ?>

  <div class="doc-title">
    LAMPIRAN: PENJABARAN ALOKASI PAGU BELANJA GAJI PPPK PARUH WAKTU<br>
    <span style="font-size:9pt; font-weight:bold;">PAGU DOKUMEN PELAKSANAAN ANGGARAN (DPA) MASING-MASING SKPD INDUK
      &amp; UNIT TURUNANNYA</span>
  </div>
  <div class="doc-sub">
    TAHUN ANGGARAN <?= (int) $filter['year'] ?> — PEMERINTAH PROVINSI KALIMANTAN SELATAN
  </div>

  <div style="font-size:7.5pt; color:#374151; margin-bottom:8px; line-height:1.4;">
    <strong>Catatan Penganggaran Dual Budgeting:</strong> Rincian di bawah ini merupakan alokasi <strong>Belanja Jasa
      Tenaga (Gaji Flat)</strong> yang dianggarkan langsung pada <strong>DPA SKPD Induk beserta unit-unit
      turunannya</strong> (UPTD, Balai, Biro, UPPD Samsat). Premi Jaminan Sosial (BPJS 4%, JKK, JKM) sebesar
    <strong><?= rupiah($summary['pagu_dpa_ppkd_total']) ?></strong> dianggarkan tersentralisasi pada DPA BPKAD selaku
    PPKD.
  </div>

  <table class="data-grid">
    <thead>
      <tr>
        <th style="width:25px;">No</th>
        <th style="width:130px;">Kode SKPD</th>
        <th>Satuan Kerja Perangkat Daerah (SKPD) &amp; Unit Turunan</th>
        <th style="width:85px;">Klasifikasi</th>
        <th style="width:40px;">Jiwa</th>
        <th style="width:105px;">Gaji 1 Bulan (Flat)</th>
        <th style="width:115px;">Anggaran 12 Bln (Reguler)</th>
        <th style="width:115px;">Anggaran 13 Bln (+Gaji 13)</th>
      </tr>
    </thead>
    <tbody>
      <?php $pNo = 1;
      foreach ($gajiSkpdTree as $b): ?>
        <tr style="background:<?= $b['has_children'] ? '#F1F5F9' : '#fff' ?>; font-weight:bold;">
          <td class="ctr"><?= $pNo++ ?></td>
          <td style="font-family:monospace;"><?= esc($b['kode_skpd']) ?></td>
          <td>
            <?= esc($b['nama_skpd']) ?>
            <?= $b['has_children'] ? ' (' . $b['child_count'] . ' Sub-Unit)' : '' ?>
          </td>
          <td class="ctr" style="font-size:7pt;"><?= esc($b['unit_label']) ?></td>
          <td class="ctr"><?= number_format($b['rollup_count'], 0, ',', '.') ?></td>
          <td class="num"><?= rupiah($b['rollup_gaji_bln'], false) ?></td>
          <td class="num"><?= rupiah($b['rollup_gaji_12'], false) ?></td>
          <td class="num"><?= rupiah($b['rollup_gaji_13'], false) ?></td>
        </tr>
        <?php if ($b['has_children'] && !empty($b['induk_item'])): ?>
          <tr style="font-size:7.5pt; color:#1F2937; background:#F8FAFC; font-weight:600;">
            <td></td>
            <td style="font-family:monospace; padding-left:10px;">↳ <?= esc($b['induk_item']['kode_skpd']) ?></td>
            <td style="padding-left:12px;">Kantor Induk <?= esc($b['nama_skpd']) ?></td>
            <td class="ctr" style="font-size:7pt; color:#4B5563;"><?= esc($b['induk_item']['unit_label']) ?></td>
            <td class="ctr"><?= number_format($b['induk_item']['count'], 0, ',', '.') ?></td>
            <td class="num"><?= rupiah($b['induk_item']['gaji_bln'], false) ?></td>
            <td class="num"><?= rupiah($b['induk_item']['gaji_12bln'], false) ?></td>
            <td class="num"><?= rupiah($b['induk_item']['gaji_13bln'], false) ?></td>
          </tr>
          <?php if (!empty($b['induk_item']['jabatan'])): ?>
            <?php foreach ($b['induk_item']['jabatan'] as $j): ?>
              <tr style="font-size:6.8pt; color:#4B5563;">
                <td></td>
                <td style="font-family:monospace; padding-left:18px; color:#9CA3AF;">↳ &bull;</td>
                <td style="padding-left:20px;"><?= esc($j['nama_jabatan']) ?></td>
                <td class="ctr" style="font-size:6.5pt; color:#6B7280;">Jabatan Induk</td>
                <td class="ctr"><?= number_format($j['count'], 0, ',', '.') ?></td>
                <td class="num"><?= rupiah($j['gaji_bln'], false) ?></td>
                <td class="num"><?= rupiah($j['gaji_12bln'], false) ?></td>
                <td class="num"><?= rupiah($j['gaji_13bln'], false) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        <?php endif; ?>

        <?php if ($b['has_children'] && !empty($b['children'])): ?>
          <?php foreach ($b['children'] as $ck): ?>
            <tr style="font-size:7.5pt; color:#1F2937; background:#F8FAFC; font-weight:600;">
              <td></td>
              <td style="font-family:monospace; padding-left:10px;">↳ <?= esc($ck['kode_skpd']) ?></td>
              <td style="padding-left:12px;"><?= esc($ck['nama_skpd']) ?></td>
              <td class="ctr" style="font-size:7pt; color:#4B5563;"><?= esc($ck['unit_label']) ?></td>
              <td class="ctr"><?= number_format($ck['count'], 0, ',', '.') ?></td>
              <td class="num"><?= rupiah($ck['gaji_bln'], false) ?></td>
              <td class="num"><?= rupiah($ck['gaji_12bln'], false) ?></td>
              <td class="num"><?= rupiah($ck['gaji_13bln'], false) ?></td>
            </tr>
            <?php if (!empty($ck['jabatan'])): ?>
              <?php foreach ($ck['jabatan'] as $j): ?>
                <tr style="font-size:6.8pt; color:#4B5563;">
                  <td></td>
                  <td style="font-family:monospace; padding-left:18px; color:#9CA3AF;">↳ &bull;</td>
                  <td style="padding-left:20px;"><?= esc($j['nama_jabatan']) ?></td>
                  <td class="ctr" style="font-size:6.5pt; color:#6B7280;">Jabatan Unit</td>
                  <td class="ctr"><?= number_format($j['count'], 0, ',', '.') ?></td>
                  <td class="num"><?= rupiah($j['gaji_bln'], false) ?></td>
                  <td class="num"><?= rupiah($j['gaji_12bln'], false) ?></td>
                  <td class="num"><?= rupiah($j['gaji_13bln'], false) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!$b['has_children'] && !empty($b['rollup_jabatan'])): ?>
          <?php foreach ($b['rollup_jabatan'] as $j): ?>
            <tr style="font-size:6.8pt; color:#4B5563;">
              <td></td>
              <td style="font-family:monospace; padding-left:14px; color:#9CA3AF;">↳ &bull;</td>
              <td style="padding-left:16px;"><?= esc($j['nama_jabatan']) ?></td>
              <td class="ctr" style="font-size:6.5pt; color:#6B7280;">Jabatan SKPD</td>
              <td class="ctr"><?= number_format($j['count'], 0, ',', '.') ?></td>
              <td class="num"><?= rupiah($j['gaji_bln'], false) ?></td>
              <td class="num"><?= rupiah($j['gaji_12bln'], false) ?></td>
              <td class="num"><?= rupiah($j['gaji_13bln'], false) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr style="background:#F1F5F9; font-weight:bold;">
        <td colspan="4" style="text-align:right; padding:6px 10px;">TOTAL PAGU BELANJA GAJI DPA SKPD SE-PEMPROV:</td>
        <td class="ctr"><?= number_format($summary['total_pegawai'], 0, ',', '.') ?></td>
        <td class="num"><?= rupiah($summary['total_gaji_bln'], false) ?></td>
        <td class="num" style="color:#166534;"><?= rupiah($summary['total_gaji_12bln'], false) ?></td>
        <td class="num" style="color:#1E40AF;"><?= rupiah($summary['total_gaji_13bln'], false) ?></td>
      </tr>
    </tfoot>
  </table>

  <!-- TANDA TANGAN / PENGESAHAN DOKUMEN LAMPIRAN -->
  <table class="sign-grid">
    <tr>
      <td>
        Mengetahui,<br>
        <strong>Tim Anggaran Pemerintah Daerah (TAPD)</strong><br>
        Provinsi Kalimantan Selatan
        <div class="sign-space"></div>
        <strong><u>H. SYAMSIR RAHMAN, S.T., M.Si.</u></strong><br>
        NIP. 19710815 199803 1 005
      </td>
      <td>
        Disetujui Oleh,<br>
        <strong><?= esc($jabKepala) ?></strong>
        <div class="sign-space"></div>
        <strong><u><?= esc($namaKepala) ?></u></strong><br>
        NIP. <?= esc($nipKepala) ?>
      </td>
      <td>
        Banjarbaru, <?= tgl_indo(date('Y-m-d')) ?><br>
        <strong><?= esc($jabBend) ?></strong>
        <div class="sign-space"></div>
        <strong><u><?= esc($namaBend) ?></u></strong><br>
        NIP. <?= esc($nipBend) ?>
      </td>
    </tr>
  </table>

</body>

</html>