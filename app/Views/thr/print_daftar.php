<?php
  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, $header['nama_skpd'] ?? '');
  $namaKepala = $reportSetting['nama_kepala'] ?: '-';
  $nipKepala  = $reportSetting['nip_kepala'] ?: '-';
  $jabKepala  = $reportSetting['jabatan_kepala'] ?: 'Kepala SKPD';
  $namaBend   = $reportSetting['nama_bendahara'] ?: '-';
  $nipBend    = $reportSetting['nip_bendahara'] ?: '-';
  $jabBend    = $reportSetting['jabatan_bendahara'] ?: 'Bendahara Pengeluaran';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar THR Keagamaan - <?= esc($header['nama_skpd']) ?></title>
  <style>
    @page { size: A4 landscape; margin: 12mm 14mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 9.5pt; color: #000; margin: 0; padding: 18px; }
    .print-bar { background: #EEF2FF; border: 1px solid #C7D2FE; padding: 10px 16px; margin-bottom: 16px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; }
    .print-btn { background: #4F46E5; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; cursor: pointer; }
    @media print { .print-bar { display: none !important; } body { padding: 0; } }
    .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 12px; }
    .kop .l1 { font-size: 12pt; font-weight: bold; }
    .kop .l2 { font-size: 14pt; font-weight: bold; margin: 2px 0; }
    .kop .l3 { font-size: 9pt; }
    table.data { width: 100%; border-collapse: collapse; font-size: 9pt; margin-top: 10px; }
    table.data th, table.data td { border: 1px solid #000; padding: 4px 6px; }
    table.data th { background: #F1F5F9; }
    .num { text-align: right; white-space: nowrap; }
    .ctr { text-align: center; }
  </style>
</head>
<body>
  <div class="print-bar">
    <div><strong>Pratinjau Daftar Pembayaran THR Keagamaan</strong> — <?= esc($header['nama_skpd']) ?></div>
    <button class="print-btn" onclick="window.print()">Cetak / Simpan PDF</button>
  </div>

  <div class="kop">
    <div class="l1"><?= esc($kop1) ?></div>
    <div class="l2"><?= esc($kop2) ?></div>
    <div class="l3"><?= esc($kop3) ?></div>
  </div>

  <div style="text-align:center; font-weight:bold; font-size:11.5pt; margin-bottom:10px;">
    DAFTAR PEMBAYARAN TUNJANGAN HARI RAYA (THR) KEAGAMAAN PPPK PARUH WAKTU TAHUN ANGGARAN <?= (int) $header['year'] ?><br>
    SUB-KEGIATAN: <?= esc($header['kode_sub_giat']) ?> — <?= esc($header['nama_sub_giat']) ?>
  </div>

  <table class="data">
    <thead>
      <tr>
        <th style="width:32px;">No</th>
        <th>Nama Pegawai / NIP</th>
        <th>Jabatan</th>
        <th>No. Rekening</th>
        <th>Gapok Acuan (Rp)</th>
        <th>Bulan Kerja</th>
        <th>THR Bruto (Rp)</th>
        <th>Pajak (Rp)</th>
        <th>Jumlah Bersih (Rp)</th>
        <th style="width:110px;">Tanda Tangan</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $sBruto = 0; $sPjk = 0; $sNet = 0;
        foreach ($details as $i => $d):
          $sBruto += (float) $d['thr_bruto'];
          $sPjk   += (float) $d['pajak'];
          $sNet   += (float) $d['total_amount'];
      ?>
      <tr>
        <td class="ctr"><?= $i + 1 ?></td>
        <td><strong><?= esc($d['nama']) ?></strong><br><span style="font-size:8pt;">NIP. <?= esc($d['nip']) ?></span></td>
        <td><?= esc($d['jabatan'] ?: '-') ?></td>
        <td class="ctr"><?= esc($d['no_rekening'] ?: '-') ?></td>
        <td class="num"><?= rupiah($d['gaji_pokok'], false) ?></td>
        <td class="ctr"><?= (float) $d['bulan_kerja'] ?></td>
        <td class="num"><?= rupiah($d['thr_bruto'], false) ?></td>
        <td class="num"><?= rupiah($d['pajak'], false) ?></td>
        <td class="num"><strong><?= rupiah($d['total_amount'], false) ?></strong></td>
        <td><?= $i + 1 ?>. ...............</td>
      </tr>
      <?php endforeach; ?>
      <tr style="font-weight:bold; background:#F8FAFC;">
        <td colspan="6" class="ctr">JUMLAH KESELURUHAN</td>
        <td class="num"><?= rupiah($sBruto, false) ?></td>
        <td class="num"><?= rupiah($sPjk, false) ?></td>
        <td class="num"><?= rupiah($sNet, false) ?></td>
        <td></td>
      </tr>
    </tbody>
  </table>

  <div style="margin-top:8px;"><strong>Terbilang:</strong> <em># <?= esc(terbilang($sNet)) ?> #</em></div>

  <table style="width:100%; margin-top:24px; text-align:center; page-break-inside:avoid;">
    <tr>
      <td style="width:33%;">
        Mengetahui / Menyetujui,<br><strong><?= esc($jabKepala) ?></strong><br><br><br><br>
        <strong><u><?= esc($namaKepala) ?></u></strong><br>NIP. <?= esc($nipKepala) ?>
      </td>
      <td style="width:33%;">
        Pejabat Pelaksana Teknis Kegiatan,<br><strong>PPTK</strong><br><br><br><br>
        <strong><u><?= esc($header['nama_pptk'] ?: '-') ?></u></strong><br>NIP. <?= esc($header['nip_pptk'] ?: '-') ?>
      </td>
      <td style="width:33%;">
        Banjarbaru, <?= tgl_indo($header['payment_date']) ?><br><strong><?= esc($jabBend) ?></strong><br><br><br><br>
        <strong><u><?= esc($namaBend) ?></u></strong><br>NIP. <?= esc($nipBend) ?>
      </td>
    </tr>
  </table>
</body>
</html>

