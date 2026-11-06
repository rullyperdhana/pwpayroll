<?php
  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, $header['nama_skpd'] ?? '');
  $namaKepala    = $header['nama_kepala'] ?: ($reportSetting['nama_kepala'] ?? '-');
  $nipKepala     = $header['nip_kepala'] ?: ($reportSetting['nip_kepala'] ?? '-');
  $pangkatKepala = $reportSetting['pangkat_kepala'] ?? '-';
  $jabKepala     = $header['jabatan_kepala'] ?: ($reportSetting['jabatan_kepala'] ?: 'Kepala SKPD');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SPTJM - <?= esc($header['nama_skpd']) ?></title>
  <style>
    @page { size: A4 portrait; margin: 18mm 20mm; }
    body { font-family: "Times New Roman", Times, serif; font-size: 12pt; color: #000; line-height: 1.55; margin: 0; padding: 20px; }
    .print-bar { font-family: Arial, sans-serif; background: #EEF2FF; border: 1px solid #C7D2FE; padding: 10px 16px; margin-bottom: 18px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; font-size: 10pt; flex-wrap: wrap; gap: 10px; }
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
      font-family: Arial, Helvetica, sans-serif;
      background: #FEF2F2;
      border: 1.5px dashed #DC2626;
      color: #991B1B;
      padding: 6px 14px;
      margin: 8px 0 12px;
      text-align: center;
      border-radius: 6px;
      font-weight: 800;
      font-size: 9pt;
      letter-spacing: 0.5px;
    }
    .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 18px; }
    .kop .l1 { font-size: 13pt; font-weight: bold; text-transform: uppercase; }
    .kop .l2 { font-size: 15pt; font-weight: bold; text-transform: uppercase; margin: 2px 0; }
    .kop .l3 { font-size: 10pt; }
    .judul { text-align: center; font-weight: bold; text-decoration: underline; font-size: 12.5pt; margin-bottom: 4px; }
    .nomor { text-align: center; margin-bottom: 10px; }
    .identitas td { padding: 2px 6px; vertical-align: top; }
    ol li { margin-bottom: 10px; text-align: justify; }
  </style>
</head>
<body>
  <?= print_draft_watermark($header['workflow_status'] ?? 'draft') ?>

  <div class="print-bar">
    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
      <div>
        <strong>Pratinjau Cetak SPTJM</strong> — <?= esc($header['nama_skpd']) ?>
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

  <div class="kop">
    <div class="l1"><?= esc($kop1) ?></div>
    <div class="l2"><?= esc($kop2) ?></div>
    <div class="l3"><?= esc($kop3) ?></div>
  </div>

  <div class="judul">SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTJM)</div>
  <div class="nomor">Nomor: 900/SPTJM-PW/<?= (int) $header['id'] ?>/<?= (int) $header['year'] ?></div>

  <?= print_draft_stamp($header['workflow_status'] ?? 'draft') ?>

  <p>Yang bertanda tangan di bawah ini:</p>
  <table class="identitas" style="margin-bottom:14px;">
    <tr>
      <td style="width:160px;">Nama</td>
      <td>:</td>
      <td><strong><?= esc($namaKepala) ?></strong></td>
    </tr>
    <tr>
      <td>NIP</td>
      <td>:</td>
      <td><?= esc($nipKepala) ?></td>
    </tr>
    <tr>
      <td>Pangkat / Golongan</td>
      <td>:</td>
      <td><?= esc($pangkatKepala) ?></td>
    </tr>
    <tr>
      <td>Jabatan</td>
      <td>:</td>
      <td><?= esc($jabKepala) ?></td>
    </tr>
    <tr>
      <td>Instansi / SKPD</td>
      <td>:</td>
      <td><?= esc($header['nama_skpd']) ?> Provinsi Kalimantan Selatan</td>
    </tr>
  </table>

  <p style="text-align:justify;">Menyatakan dengan sesungguhnya bahwa:</p>
  <ol>
    <li>
      Perhitungan dan pembayaran Gaji Pegawai Pemerintah dengan Perjanjian Kerja Paruh Waktu (PPPK-PW) untuk bulan
      <strong><?= bulan_indo((int) $header['month']) ?> <?= (int) $header['year'] ?></strong> pada Sub-Kegiatan
      <strong><?= esc($header['kode_sub_giat']) ?> — <?= esc($header['nama_sub_giat']) ?></strong> sebanyak
      <strong><?= (int) $header['total_employees'] ?> orang</strong> dengan nilai bersih sebesar
      <strong><?= rupiah($header['total_amount']) ?></strong> (<em><?= esc(terbilang($header['total_amount'])) ?></em>)
      telah dihitung dengan benar sesuai ketentuan peraturan perundang-undangan yang berlaku.
    </li>
    <li>
      Seluruh pegawai PPPK Paruh Waktu yang tercantum dalam Daftar Pembayaran Gaji tersebut benar-benar aktif melaksanakan tugas pada
      <?= esc($header['nama_skpd']) ?> Pemerintah Provinsi Kalimantan Selatan dan tidak menerima pembayaran ganda pada Sub-Kegiatan lainnya di bulan yang sama.
    </li>
    <li>
      Apabila di kemudian hari terdapat kelebihan pembayaran atau kerugian daerah atas pembayaran tersebut, kami bersedia bertanggung jawab penuh dan menyetorkan kembali kelebihan dimaksud ke Kas Daerah Pemerintah Provinsi Kalimantan Selatan.
    </li>
  </ol>

  <p>Demikian Surat Pernyataan Tanggung Jawab Mutlak ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.</p>

  <div style="float:right; width:300px; text-align:center; margin-top:26px;">
    Banjarbaru, <?= tgl_indo($header['payment_date']) ?><br>
    <strong><?= esc($jabKepala) ?></strong>
    <div style="height:78px;"></div>
    <strong><u><?= esc($namaKepala) ?></u></strong><br>
    NIP. <?= esc($nipKepala) ?>
  </div>
</body>
</html>

