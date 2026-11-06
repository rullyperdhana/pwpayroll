<?php
  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, $header['nama_skpd'] ?? '');
  $namaKepala = $header['nama_kepala'] ?: ($reportSetting['nama_kepala'] ?? '-');
  $nipKepala  = $header['nip_kepala'] ?: ($reportSetting['nip_kepala'] ?? '-');
  $jabKepala  = $header['jabatan_kepala'] ?: ($reportSetting['jabatan_kepala'] ?: 'Pengguna Anggaran');
  $namaBend   = $header['nama_bendahara'] ?: ($reportSetting['nama_bendahara'] ?? '-');
  $nipBend    = $header['nip_bendahara'] ?: ($reportSetting['nip_bendahara'] ?? '-');
  $jabBend    = $header['jabatan_bendahara'] ?: ($reportSetting['jabatan_bendahara'] ?: 'Bendahara Pengeluaran');
  $uraian     = $header['notes'] ?: ('Pembayaran Gaji Pegawai Pemerintah dengan Perjanjian Kerja Paruh Waktu (PPPK-PW) Bulan ' . bulan_indo((int) $header['month']) . ' Tahun ' . (int) $header['year'] . ' sebanyak ' . (int) $header['total_employees'] . ' orang pada Sub-Kegiatan ' . $header['nama_sub_giat'] . ' pada ' . $header['nama_skpd'] . '.');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kwitansi Gaji - <?= esc($header['nama_skpd']) ?></title>
  <style>
    @page { size: A4 portrait; margin: 15mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; color: #000; margin: 0; padding: 20px; }
    .print-bar { background: #EEF2FF; border: 1px solid #C7D2FE; padding: 10px 16px; margin-bottom: 16px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
    .print-btn { background: #4F46E5; color: #fff; border: none; padding: 8px 18px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 13px; }
    .paper-badge { font-size: 11px; background: #fff; color: #374151; padding: 3px 8px; border-radius: 4px; border: 1px solid #D1D5DB; font-weight: 600; margin-left: 6px; }
    .status-draft-badge { background: #FEE2E2; color: #991B1B; border: 1px solid #F87171; padding: 3px 10px; border-radius: 6px; font-weight: bold; font-size: 11.5px; display: inline-flex; align-items: center; gap: 5px; }
    .status-ok-badge { background: #DCFCE7; color: #166534; border: 1px solid #86EFAC; padding: 3px 10px; border-radius: 6px; font-weight: bold; font-size: 11.5px; display: inline-flex; align-items: center; gap: 5px; }
    @media print {
      body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; padding: 0; }
      .print-bar { display: none !important; }
      .watermark-draft {
        position: fixed !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) rotate(-25deg) !important;
        color: rgba(200, 30, 30, 0.16) !important;
        border-color: rgba(200, 30, 30, 0.22) !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      .draft-badge-banner {
        background: #FEF2F2 !important;
        border-color: #DC2626 !important;
        color: #991B1B !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
    }
    .watermark-draft {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(-25deg);
      font-size: 96pt;
      font-weight: 900;
      color: rgba(220, 38, 38, 0.14);
      border: 8px dashed rgba(220, 38, 38, 0.20);
      padding: 16px 64px;
      border-radius: 18px;
      letter-spacing: 22px;
      text-transform: uppercase;
      pointer-events: none;
      z-index: 99999;
      user-select: none;
      white-space: nowrap;
      font-family: Arial, Helvetica, sans-serif;
      line-height: 1;
    }
    .draft-badge-banner {
      background: #FEF2F2;
      border: 1.5px dashed #DC2626;
      color: #991B1B;
      padding: 6px 14px;
      margin: 6px 0 10px;
      text-align: center;
      border-radius: 6px;
      font-weight: 800;
      font-size: 9pt;
      letter-spacing: 0.5px;
    }
    .kwitansi-box { border: 2px solid #000; padding: 18px 22px; position: relative; background: #fff; }
    .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 14px; }
    .kop .l1 { font-size: 11.5pt; font-weight: bold; text-transform: uppercase; }
    .kop .l2 { font-size: 13pt; font-weight: bold; text-transform: uppercase; margin: 2px 0; }
    .kop .l3 { font-size: 9pt; }
    .kw-title { text-align: center; font-size: 14pt; font-weight: bold; letter-spacing: 3px; text-decoration: underline; margin: 12px 0 6px; }
    .row-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
    .row-table td { padding: 6px 4px; vertical-align: top; }
    .terbilang-box { background: #F1F5F9; border: 1px solid #000; padding: 8px 12px; font-style: italic; font-weight: bold; }
    .jumlah-box { display: inline-block; border: 2px solid #000; background: #F8FAFC; padding: 8px 22px; font-size: 13pt; font-weight: bold; margin: 10px 0 18px; }
    .sign-table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 9.5pt; }
    .sign-table td { width: 50%; text-align: center; vertical-align: top; padding: 10px 8px; }
    .sign-space { height: 64px; }
  </style>
</head>
<body>
  <?= print_draft_watermark($header['workflow_status'] ?? 'draft') ?>

  <div class="print-bar">
    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
      <div>
        <strong>Pratinjau Cetak Kwitansi Pembayaran</strong> — <?= esc($header['nama_skpd']) ?>
        <span class="paper-badge"><i class="bi bi-file-earmark"></i> Kertas: A4 (Portrait)</span>
      </div>
      <?php if (is_draft_status($header['workflow_status'] ?? null)): ?>
        <span class="status-draft-badge">⚠️ STATUS: DRAF (Tercetak Watermark DRAF)</span>
      <?php else: ?>
        <span class="status-ok-badge">✓ STATUS: <?= workflow_label($header['workflow_status']) ?> (Dokumen Resmi)</span>
      <?php endif; ?>
    </div>
    <button class="print-btn" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / Simpan PDF (A4)</button>
  </div>

  <div class="kwitansi-box">
    <div class="kop">
      <div class="l1"><?= esc($kop1) ?></div>
      <div class="l2"><?= esc($kop2) ?></div>
      <div class="l3"><?= esc($kop3) ?></div>
    </div>

    <?= print_draft_stamp($header['workflow_status'] ?? 'draft') ?>

    <table style="width:100%; font-size:9.5pt; margin-bottom:6px;">
      <tr>
        <td style="width:55%;"></td>
        <td style="width:130px;">Tahun Anggaran</td>
        <td>: <strong><?= (int) $header['year'] ?></strong></td>
      </tr>
      <tr>
        <td></td>
        <td>Kode Sub-Kegiatan</td>
        <td>: <?= esc($header['kode_sub_giat']) ?></td>
      </tr>
      <tr>
        <td></td>
        <td>Nomor Bukti</td>
        <td>: KW-PW/<?= (int) $header['id'] ?>/<?= (int) $header['month'] ?>/<?= (int) $header['year'] ?></td>
      </tr>
    </table>

    <div class="kw-title">KWITANSI / BUKTI PEMBAYARAN</div>

    <table class="row-table">
      <tr>
        <td style="width:165px;"><strong>Sudah Terima Dari</strong></td>
        <td style="width:14px;">:</td>
        <td>Pengguna Anggaran / Kuasa Pengguna Anggaran <?= esc($header['nama_skpd']) ?> Provinsi Kalimantan Selatan</td>
      </tr>
      <tr>
        <td><strong>Uang Sejumlah</strong></td>
        <td>:</td>
        <td><div class="terbilang-box"># <?= esc(terbilang($header['total_amount'])) ?> #</div></td>
      </tr>
      <tr>
        <td><strong>Untuk Pembayaran</strong></td>
        <td>:</td>
        <td style="line-height:1.5;"><?= esc($uraian) ?></td>
      </tr>
    </table>

    <div>
      <span style="font-weight:bold; margin-right:10px;">TERBILANG Rp :</span>
      <div class="jumlah-box"><?= rupiah($header['total_amount']) ?></div>
    </div>

    <table class="sign-table">
      <tr>
        <td>
          Setuju Dibayar,<br>
          <strong><?= esc($jabKepala) ?></strong>
          <div class="sign-space"></div>
          <strong><u><?= esc($namaKepala) ?></u></strong><br>
          NIP. <?= esc($nipKepala) ?>
        </td>
        <td>
          Banjarbaru, <?= tgl_indo($header['payment_date']) ?><br>
          Yang Menerima,<br>
          <strong><?= esc($header['jabatan_penerima'] ?: 'Penerima') ?></strong>
          <div class="sign-space"></div>
          <strong><u><?= esc($header['nama_penerima'] ?: '-') ?></u></strong>
        </td>
      </tr>
      <tr>
        <td>
          Mengetahui,<br>
          <strong>Pejabat Pelaksana Teknis Kegiatan (PPTK)</strong>
          <div class="sign-space"></div>
          <strong><u><?= esc($header['nama_pptk'] ?: '-') ?></u></strong><br>
          NIP. <?= esc($header['nip_pptk'] ?: '-') ?>
        </td>
        <td>
          Lunas Dibayar Tanggal: <?= tgl_indo($header['payment_date']) ?><br>
          <strong><?= esc($jabBend) ?></strong>
          <div class="sign-space"></div>
          <strong><u><?= esc($namaBend) ?></u></strong><br>
          NIP. <?= esc($nipBend) ?>
        </td>
      </tr>
    </table>
  </div>
</body>
</html>

