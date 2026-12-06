<?php
  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, 'BADAN PENGELOLA KEUANGAN DAN ASET DAERAH (BPKAD)');
  $namaKepala = ($reportSetting['nama_kepala'] ?? '') ?: '-';
  $nipKepala  = ($reportSetting['nip_kepala'] ?? '') ?: '-';
  $jabKepala  = ($reportSetting['jabatan_kepala'] ?? '') ?: 'Kepala BPKAD Provinsi Kalimantan Selatan';
  $namaBend   = ($reportSetting['nama_bendahara'] ?? '') ?: '-';
  $nipBend    = ($reportSetting['nip_bendahara'] ?? '') ?: '-';
  $jabBend    = ($reportSetting['jabatan_bendahara'] ?? '') ?: 'Kuasa Bendahara Umum Daerah (BUD)';

  $periodeLabel = 'TA ' . $filter['year'] . ($filter['month'] > 0 ? ' — Bulan ' . bulan_indo($filter['month']) : ' (Akumulasi Tahunan)');
  $isJkkDoc     = (($docType ?? 'bpjs') === 'jkk');
  $jkkRate      = (float) ($summary['jkk_rate'] ?? \App\Libraries\TaxCalculator::getActiveJkkRate());
  $jkmRate      = (float) ($summary['jkm_rate'] ?? \App\Libraries\TaxCalculator::getActiveJkmRate());
  $jkkLbl       = rtrim(rtrim(number_format($jkkRate, 2, ',', ''), '0'), ',') . '%';
  $jkmLbl       = rtrim(rtrim(number_format($jkmRate, 2, ',', ''), '0'), ',') . '%';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= $isJkkDoc ? 'Laporan Pembayaran Iuran JKK & JKM' : 'Laporan Rekonsiliasi IWP & BPJS Kesehatan' ?> - <?= esc($periodeLabel) ?></title>
  <style>
    @page { size: A4 landscape; margin: 12mm 14mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 8.5pt; color: #000; margin: 0; padding: 18px; line-height: 1.3; }
    .print-bar { background: #EEF2FF; border: 1px solid #C7D2FE; padding: 10px 16px; margin-bottom: 16px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; }
    .print-btn { background: #4F46E5; color: #fff; border: none; padding: 8px 18px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 13px; }
    .paper-badge { font-size: 11px; background: #fff; color: #374151; padding: 3px 8px; border-radius: 4px; border: 1px solid #D1D5DB; font-weight: 600; margin-left: 6px; }
    @media print {
      body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; padding: 0; }
      .print-bar { display: none !important; }
      .page-break { page-break-before: always; }
    }
    .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 6px; margin-bottom: 10px; }
    .kop .l1 { font-size: 11pt; font-weight: bold; text-transform: uppercase; }
    .kop .l2 { font-size: 13pt; font-weight: bold; text-transform: uppercase; margin: 1px 0; }
    .kop .l3 { font-size: 8.5pt; }
    .doc-title { text-align: center; font-weight: bold; font-size: 11pt; margin: 6px 0 2px; text-transform: uppercase; line-height: 1.3; }
    .doc-sub { text-align: center; font-size: 9pt; font-weight: bold; margin-bottom: 10px; }
    .meta-box { width: 100%; border: 1px solid #000; border-collapse: collapse; margin-bottom: 10px; font-size: 8.5pt; }
    .meta-box td { padding: 4px 8px; border: 1px solid #000; }
    .meta-lbl { width: 140px; font-weight: bold; background: #F8FAFC; }
    table.data-grid { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 8pt; }
    table.data-grid th, table.data-grid td { border: 1px solid #000; padding: 4px 5px; }
    table.data-grid th { background: #F1F5F9; font-weight: bold; text-align: center; }
    .num { text-align: right; white-space: nowrap; }
    .ctr { text-align: center; }
    .total-box { border: 2px solid #000; background: #F8FAFC; padding: 8px 12px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; }
    .sign-grid { width: 100%; margin-top: 14px; border-collapse: collapse; font-size: 8.5pt; page-break-inside: avoid; }
    .sign-grid td { width: 33.33%; text-align: center; vertical-align: top; padding: 2px 8px; }
    .sign-space { height: 50px; }
  </style>
</head>
<body>
  <div class="print-bar">
    <div>
      <strong><?= $isJkkDoc ? 'Pratinjau Dokumen Perhitungan & Pembayaran JKK / JKM' : 'Pratinjau Dokumen Rekonsiliasi IWP BPJS Kesehatan' ?></strong> — Pemprov Kalsel
      <span class="paper-badge">Kertas: A4 (Landscape)</span>
    </div>
    <button class="print-btn" onclick="window.print()">Cetak / Simpan PDF (A4)</button>
  </div>

  <?= render_report_kop($kop1, $kop2, $kop3, $reportSetting ?? null) ?>

  <?php if ($isJkkDoc): ?>
  <div class="doc-title">
    LAPORAN PERHITUNGAN &amp; REKONSILIASI PEMBAYARAN IURAN JKK (<?= esc($jkkLbl) ?>) &amp; JKM (<?= esc($jkmLbl) ?>)<br>
    PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA PARUH WAKTU (PPPK-PW)<br>
    <span style="font-size:9pt; font-weight:bold;">PEMERINTAH PROVINSI KALIMANTAN SELATAN</span>
  </div>
  <div class="doc-sub">
    PERIODE: <?= esc(strtoupper($periodeLabel)) ?>
  </div>

  <table class="meta-box">
    <tr>
      <td class="meta-lbl">Tahun Anggaran</td>
      <td><strong><?= (int) $filter['year'] ?></strong></td>
      <td class="meta-lbl">Total Jiwa Pegawai</td>
      <td><strong><?= number_format($summary['total_jiwa'], 0, ',', '.') ?> Orang</strong></td>
    </tr>
    <tr>
      <td class="meta-lbl">Tarif Aktif (Beban Pemda)</td>
      <td>JKK <strong><?= esc($jkkLbl) ?></strong> &amp; JKM <strong><?= esc($jkmLbl) ?></strong> dari Gaji Pokok (100% beban Pemda)</td>
      <td class="meta-lbl">Dasar Gaji Pokok</td>
      <td><strong><?= rupiah($summary['total_gapok'] ?? 0) ?></strong></td>
    </tr>
    <tr>
      <td class="meta-lbl">Sumber Dana</td>
      <td><strong><?= ($filter['sumber_dana'] ?? 'all') !== 'all' ? esc($filter['sumber_dana']) : 'APBD &amp; BLUD' ?></strong></td>
      <td class="meta-lbl">Total Pembayaran JKK + JKM</td>
      <td><strong style="font-size:10pt; color:#0F766E;"><?= rupiah($summary['grand_total_jkk_jkm'] ?? 0) ?></strong></td>
    </tr>
  </table>

  <div style="font-weight:bold; font-size:8.8pt; margin-bottom:4px; text-transform:uppercase;">
    I. Rekapitulasi Pembayaran Iuran JKK &amp; JKM per Jabatan Pegawai PPPK-PW
  </div>
  <table class="data-grid">
    <thead>
      <tr>
        <th style="width:30px;">No</th>
        <th style="width:95px;">Bulan</th>
        <th style="width:85px;">Jenis Gaji</th>
        <th>Nama Jabatan Pegawai</th>
        <th style="width:50px;">Jiwa</th>
        <th>Dasar Gaji Pokok (Rp)</th>
        <th style="width:120px;">JKK <?= esc($jkkLbl) ?> (Rp)</th>
        <th style="width:120px;">JKM <?= esc($jkmLbl) ?> (Rp)</th>
        <th style="width:130px;">Total JKK + JKM (Rp)</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $nJkkJ = 1; $tJkkPegJ = 0; $tJkkGpJ = 0; $tJkkJ = 0; $tJkmJ = 0; $tJkkTotJ = 0;
        if (empty($rekapJabatan)):
      ?>
      <tr>
        <td colspan="9" class="ctr" style="padding:12px; color:#64748B;">Belum ada data pembayaran pada periode filter ini.</td>
      </tr>
      <?php else:
        foreach ($rekapJabatan as $rj):
          $tJkkPegJ += $rj['count'];
          $tJkkGpJ  += $rj['gapok'];
          $tJkkJ    += $rj['jkk'];
          $tJkmJ    += $rj['jkm'];
          $tJkkTotJ += $rj['total_jkk_jkm'];
      ?>
      <tr>
        <td class="ctr"><?= $nJkkJ++ ?></td>
        <td class="ctr" style="white-space:nowrap;"><?= bulan_indo((int) ($rj['month'] ?? 1)) ?> <?= (int) ($rj['year'] ?? $filter['year']) ?></td>
        <td class="ctr"><?= esc($rj['source_type'] ?? 'Gaji Bulanan') ?></td>
        <td><strong><?= esc($rj['jabatan']) ?></strong></td>
        <td class="ctr"><?= $rj['count'] ?></td>
        <td class="num"><?= rupiah($rj['gapok'], false) ?></td>
        <td class="num" style="color:#B45309; font-weight:700;"><?= rupiah($rj['jkk'], false) ?></td>
        <td class="num" style="color:#C2410C; font-weight:700;"><?= rupiah($rj['jkm'], false) ?></td>
        <td class="num"><strong><?= rupiah($rj['total_jkk_jkm'], false) ?></strong></td>
      </tr>
      <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
    <tfoot>
      <tr style="font-weight:bold; background:#F1F5F9;">
        <td colspan="4" class="ctr">TOTAL KESELURUHAN JABATAN</td>
        <td class="ctr"><?= $tJkkPegJ ?></td>
        <td class="num"><?= rupiah($tJkkGpJ, false) ?></td>
        <td class="num" style="color:#B45309; font-weight:800;"><?= rupiah($tJkkJ, false) ?></td>
        <td class="num" style="color:#C2410C; font-weight:800;"><?= rupiah($tJkmJ, false) ?></td>
        <td class="num" style="color:#0F766E; font-weight:800;"><?= rupiah($tJkkTotJ, false) ?></td>
      </tr>
    </tfoot>
  </table>

  <div style="font-weight:bold; font-size:8.8pt; margin-top:10px; margin-bottom:4px; text-transform:uppercase;">
    II. Rekapitulasi Pembayaran Iuran JKK &amp; JKM per SKPD / Unit Kerja
  </div>
  <table class="data-grid">
    <thead>
      <tr>
        <th style="width:28px;">No</th>
        <th style="width:88px;">Bulan</th>
        <th style="width:80px;">Jenis Gaji</th>
        <th style="width:105px;">Kode SKPD</th>
        <th>Nama Satuan Kerja Perangkat Daerah (SKPD)</th>
        <th style="width:45px;">Jiwa</th>
        <th>Dasar Gaji Pokok (Rp)</th>
        <th style="width:110px;">JKK <?= esc($jkkLbl) ?> (Rp)</th>
        <th style="width:110px;">JKM <?= esc($jkmLbl) ?> (Rp)</th>
        <th style="width:120px;">Total JKK + JKM (Rp)</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $nJkkS = 1; $tJkkPegS = 0; $tJkkGpS = 0; $tJkkS = 0; $tJkmS = 0; $tJkkTotS = 0;
        foreach ($rekapSkpd as $rs):
          $tJkkPegS += $rs['count'];
          $tJkkGpS  += $rs['gapok'];
          $tJkkS    += $rs['jkk'];
          $tJkmS    += $rs['jkm'];
          $tJkkTotS += $rs['total_jkk_jkm'];
      ?>
      <tr>
        <td class="ctr"><?= $nJkkS++ ?></td>
        <td class="ctr" style="white-space:nowrap;"><?= bulan_indo((int) ($rs['month'] ?? 1)) ?> <?= (int) ($rs['year'] ?? $filter['year']) ?></td>
        <td class="ctr"><?= esc($rs['source_type'] ?? 'Gaji Bulanan') ?></td>
        <td><code><?= esc($rs['kode_skpd']) ?></code></td>
        <td><strong><?= esc($rs['nama_skpd']) ?></strong> <span style="font-size:7pt; color:#4B5563;">(<?= esc($rs['sumber_dana'] ?? 'APBD') ?>)</span></td>
        <td class="ctr"><?= $rs['count'] ?></td>
        <td class="num"><?= rupiah($rs['gapok'], false) ?></td>
        <td class="num" style="color:#B45309; font-weight:700;"><?= rupiah($rs['jkk'], false) ?></td>
        <td class="num" style="color:#C2410C; font-weight:700;"><?= rupiah($rs['jkm'], false) ?></td>
        <td class="num"><strong><?= rupiah($rs['total_jkk_jkm'], false) ?></strong></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr style="font-weight:bold; background:#F1F5F9;">
        <td colspan="5" class="ctr">TOTAL KESELURUHAN SKPD</td>
        <td class="ctr"><?= $tJkkPegS ?></td>
        <td class="num"><?= rupiah($tJkkGpS, false) ?></td>
        <td class="num" style="color:#B45309; font-weight:800;"><?= rupiah($tJkkS, false) ?></td>
        <td class="num" style="color:#C2410C; font-weight:800;"><?= rupiah($tJkmS, false) ?></td>
        <td class="num" style="color:#0F766E; font-weight:800;"><?= rupiah($tJkkTotS, false) ?></td>
      </tr>
    </tfoot>
  </table>

  <div class="total-box">
    <div>
      <span style="font-size:9.5pt; font-weight:bold;">TOTAL PEMBAYARAN IURAN JKK (<?= esc($jkkLbl) ?>) &amp; JKM (<?= esc($jkmLbl) ?>) BEBAN PEMDA:</span><br>
      <span style="font-size:8.2pt; font-style:italic;"><strong>Terbilang:</strong> # <?= esc(terbilang($summary['grand_total_jkk_jkm'] ?? 0)) ?> #</span>
    </div>
    <div style="font-size:13pt; font-weight:bold; color:#0F766E;">
      <?= rupiah($summary['grand_total_jkk_jkm'] ?? 0) ?>
    </div>
  </div>

  <table class="sign-grid">
    <tr>
      <td>
        Pihak I (Pemberi Kerja),<br>
        <strong><?= esc($jabKepala) ?></strong>
        <div class="sign-space"></div>
        <strong><u><?= esc($namaKepala) ?></u></strong><br>
        NIP. <?= esc($nipKepala) ?>
      </td>
      <td>
        Kuasa Bendahara Umum Daerah,<br>
        <strong><?= esc($jabBend) ?></strong>
        <div class="sign-space"></div>
        <strong><u><?= esc($namaBend) ?></u></strong><br>
        NIP. <?= esc($nipBend) ?>
      </td>
      <td>
        Banjarbaru, <?= date('d') . ' ' . bulan_indo((int) date('m')) . ' ' . date('Y') ?><br>
        Pihak II (Pengelola Jaminan),<br>
        <strong>PT TASPEN (Persero) / BPJS Ketenagakerjaan</strong>
        <div class="sign-space"></div>
        <strong><u>....................................................</u></strong><br>
        NPP / NIP. ....................................
      </td>
    </tr>
  </table>

  <div style="margin-top:12px; font-size:7.5pt; color:#475569; display:flex; justify-content:space-between; border-top:1px dashed #cbd5e1; padding-top:4px;">
    <span>Sistem PW-PAYROLL Pemprov Kalsel — Laporan Perhitungan &amp; Pembayaran Iuran JKK/JKM Pemda</span>
    <span>Tanggal Cetak: <?= date('d/m/Y H:i') ?> WITA</span>
  </div>
  <?php else: ?>
  <div class="doc-title">
    LAPORAN REKONSILIASI IURAN JAMINAN KESEHATAN (IWP &amp; BPJS KESEHATAN 5%)<br>
    PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA PARUH WAKTU (PPPK-PW)<br>
    <span style="font-size:9pt; font-weight:bold;">PEMERINTAH PROVINSI KALIMANTAN SELATAN</span>
  </div>
  <div class="doc-sub">
    PERIODE: <?= esc(strtoupper($periodeLabel)) ?>
  </div>

  <table class="meta-box">
    <tr>
      <td class="meta-lbl">Tahun Anggaran</td>
      <td><strong><?= (int) $filter['year'] ?></strong></td>
      <td class="meta-lbl">Total Jiwa Pegawai</td>
      <td><strong><?= number_format($summary['total_jiwa'], 0, ',', '.') ?> Orang</strong></td>
    </tr>
    <tr>
      <td class="meta-lbl">Bulan Pembayaran</td>
      <td><?= $filter['month'] > 0 ? bulan_indo($filter['month']) : 'Akumulasi 12 Bulan (Tahunan)' ?></td>
      <td class="meta-lbl">Dasar Pengenaan Iuran (Bruto)</td>
      <td><strong><?= rupiah($summary['total_bruto']) ?></strong></td>
    </tr>
    <tr>
      <td class="meta-lbl">Regulasi Acuan</td>
      <td>Perpres No. 75/2019 &amp; Perpres No. 64/2020 (Sumber Dana: <strong><?= ($filter['sumber_dana'] ?? 'all') !== 'all' ? esc($filter['sumber_dana']) : 'APBD &amp; BLUD' ?></strong>)</td>
      <td class="meta-lbl">Total Iuran 5% (Setor BPJS)</td>
      <td><strong style="font-size:10pt; color:#1E3A8A;"><?= rupiah($summary['grand_total_5']) ?></strong></td>
    </tr>
  </table>

  <!-- BAGIAN I: REKAPITULASI BERDASARKAN JABATAN PEGAWAI -->
  <div style="font-weight:bold; font-size:8.8pt; margin-bottom:4px; text-transform:uppercase;">
    I. Rekapitulasi Iuran BPJS Kesehatan Berdasarkan Jabatan Pegawai PPPK-PW
  </div>
  <table class="data-grid">
    <thead>
      <tr>
        <th style="width:30px;">No</th>
        <th style="width:95px;">Bulan</th>
        <th style="width:85px;">Jenis Gaji</th>
        <th>Nama Jabatan Pegawai</th>
        <th style="width:50px;">Jiwa</th>
        <th>Penghasilan Bruto (Rp)</th>
        <th style="width:120px;">IWP 1% Pegawai (Rp)</th>
        <th style="width:120px;">Iuran 4% Pemda (Rp)</th>
        <th style="width:130px;">Total Iuran 5% (Rp)</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $noJ = 1;
        $totPegJ = 0; $totBrutoJ = 0; $totIwpPegJ = 0; $totIwpPemJ = 0; $totIuranJ = 0;
        foreach ($rekapJabatan as $rj):
          $totPegJ    += $rj['count'];
          $totBrutoJ  += $rj['bruto'];
          $totIwpPegJ += $rj['iwp_pegawai'];
          $totIwpPemJ += $rj['iwp_pemda'];
          $totIuranJ  += $rj['total_iuran'];
      ?>
      <tr>
        <td class="ctr"><?= $noJ++ ?></td>
        <td class="ctr" style="white-space:nowrap;"><?= bulan_indo((int) ($rj['month'] ?? 1)) ?> <?= (int) ($rj['year'] ?? $filter['year']) ?></td>
        <td class="ctr"><?= esc($rj['source_type'] ?? 'Gaji Bulanan') ?></td>
        <td><strong><?= esc($rj['jabatan']) ?></strong></td>
        <td class="ctr"><?= $rj['count'] ?></td>
        <td class="num"><?= rupiah($rj['bruto'], false) ?></td>
        <td class="num" style="color:#DC2626; font-weight:700;"><?= rupiah($rj['iwp_pegawai'], false) ?></td>
        <td class="num" style="color:#2563EB;"><?= rupiah($rj['iwp_pemda'], false) ?></td>
        <td class="num"><strong><?= rupiah($rj['total_iuran'], false) ?></strong></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr style="font-weight:bold; background:#F1F5F9;">
        <td colspan="4" class="ctr">TOTAL KESELURUHAN JABATAN</td>
        <td class="ctr"><?= $totPegJ ?></td>
        <td class="num"><?= rupiah($totBrutoJ, false) ?></td>
        <td class="num" style="color:#DC2626; font-weight:800;"><?= rupiah($totIwpPegJ, false) ?></td>
        <td class="num" style="color:#2563EB; font-weight:800;"><?= rupiah($totIwpPemJ, false) ?></td>
        <td class="num" style="color:#1E3A8A; font-weight:800;"><?= rupiah($totIuranJ, false) ?></td>
      </tr>
    </tfoot>
  </table>

  <!-- BAGIAN II: REKAPITULASI PER SKPD / UNIT KERJA -->
  <div style="font-weight:bold; font-size:8.8pt; margin-top:10px; margin-bottom:4px; text-transform:uppercase;">
    II. Rekapitulasi Iuran BPJS Kesehatan per SKPD / Unit Kerja
  </div>
  <table class="data-grid">
    <thead>
      <tr>
        <th style="width:28px;">No</th>
        <th style="width:88px;">Bulan</th>
        <th style="width:80px;">Jenis Gaji</th>
        <th style="width:105px;">Kode SKPD</th>
        <th>Nama Satuan Kerja Perangkat Daerah (SKPD)</th>
        <th style="width:45px;">Jiwa</th>
        <th>Penghasilan Bruto (Rp)</th>
        <th style="width:110px;">IWP 1% Pegawai (Rp)</th>
        <th style="width:110px;">Iuran 4% Pemda (Rp)</th>
        <th style="width:120px;">Total Iuran 5% (Rp)</th>
        <th style="width:75px;">Status</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $noS = 1;
        $totPegS = 0; $totBrutoS = 0; $totIwpPegS = 0; $totIwpPemS = 0; $totIuranS = 0;
        foreach ($rekapSkpd as $rs):
          $totPegS    += $rs['count'];
          $totBrutoS  += $rs['bruto'];
          $totIwpPegS += $rs['iwp_pegawai'];
          $totIwpPemS += $rs['iwp_pemda'];
          $totIuranS  += $rs['total_iuran'];
      ?>
      <tr>
        <td class="ctr"><?= $noS++ ?></td>
        <td class="ctr" style="white-space:nowrap;"><?= bulan_indo((int) ($rs['month'] ?? 1)) ?> <?= (int) ($rs['year'] ?? $filter['year']) ?></td>
        <td class="ctr"><?= esc($rs['source_type'] ?? 'Gaji Bulanan') ?></td>
        <td><code><?= esc($rs['kode_skpd']) ?></code></td>
        <td><strong><?= esc($rs['nama_skpd']) ?></strong> <span style="font-size:7pt; color:#4B5563;">(<?= esc($rs['sumber_dana'] ?? 'APBD') ?>)</span></td>
        <td class="ctr"><?= $rs['count'] ?></td>
        <td class="num"><?= rupiah($rs['bruto'], false) ?></td>
        <td class="num" style="color:#DC2626; font-weight:700;"><?= rupiah($rs['iwp_pegawai'], false) ?></td>
        <td class="num" style="color:#2563EB;"><?= rupiah($rs['iwp_pemda'], false) ?></td>
        <td class="num"><strong><?= rupiah($rs['total_iuran'], false) ?></strong></td>
        <td class="ctr" style="font-size:7pt;"><?= esc($rs['status_label']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr style="font-weight:bold; background:#F1F5F9;">
        <td colspan="5" class="ctr">TOTAL KESELURUHAN SKPD</td>
        <td class="ctr"><?= $totPegS ?></td>
        <td class="num"><?= rupiah($totBrutoS, false) ?></td>
        <td class="num" style="color:#DC2626; font-weight:800;"><?= rupiah($totIwpPegS, false) ?></td>
        <td class="num" style="color:#2563EB; font-weight:800;"><?= rupiah($totIwpPemS, false) ?></td>
        <td class="num" style="color:#1E3A8A; font-weight:800;"><?= rupiah($totIuranS, false) ?></td>
        <td></td>
      </tr>
    </tfoot>
  </table>

  <div class="total-box">
    <div>
      <span style="font-size:9.5pt; font-weight:bold;">TOTAL SETORAN IURAN BPJS KESEHATAN (5%):</span><br>
      <span style="font-size:8.2pt; font-style:italic;"><strong>Terbilang:</strong> # <?= esc(terbilang($summary['grand_total_5'])) ?> #</span>
    </div>
    <div style="font-size:13pt; font-weight:bold; color:#1E3A8A;">
      <?= rupiah($summary['grand_total_5']) ?>
    </div>
  </div>

  <table class="sign-grid">
    <tr>
      <td>
        Pihak I (Pemberi Kerja),<br>
        <strong><?= esc($jabKepala) ?></strong>
        <div class="sign-space"></div>
        <strong><u><?= esc($namaKepala) ?></u></strong><br>
        NIP. <?= esc($nipKepala) ?>
      </td>
      <td>
        Kuasa Bendahara Umum Daerah,<br>
        <strong><?= esc($jabBend) ?></strong>
        <div class="sign-space"></div>
        <strong><u><?= esc($namaBend) ?></u></strong><br>
        NIP. <?= esc($nipBend) ?>
      </td>
      <td>
        Banjarbaru, <?= date('d') . ' ' . bulan_indo((int) date('m')) . ' ' . date('Y') ?><br>
        Pihak II (Pengelola Jaminan),<br>
        <strong>BPJS Kesehatan Kantor Cabang Banjarmasin</strong>
        <div class="sign-space"></div>
        <strong><u>....................................................</u></strong><br>
        NPP / NIP. ....................................
      </td>
    </tr>
  </table>

  <div style="margin-top:12px; font-size:7.5pt; color:#475569; display:flex; justify-content:space-between; border-top:1px dashed #cbd5e1; padding-top:4px;">
    <span>Sistem PW-PAYROLL Pemprov Kalsel — Laporan Rekonsiliasi Iuran JKN BPJS Kesehatan 5%</span>
    <span>Tanggal Cetak: <?= date('d/m/Y H:i') ?> WITA</span>
  </div>
  <?php endif; ?>
</body>
</html>

