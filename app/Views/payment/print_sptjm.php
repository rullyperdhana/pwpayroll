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
    .print-bar { font-family: Arial, sans-serif; background: #EEF2FF; border: 1px solid #C7D2FE; padding: 10px 16px; margin-bottom: 18px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; font-size: 10pt; }
    .print-btn { background: #4F46E5; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; cursor: pointer; }
    @media print { .print-bar { display: none !important; } body { padding: 0; } }
    .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 18px; }
    .kop .l1 { font-size: 13pt; font-weight: bold; text-transform: uppercase; }
    .kop .l2 { font-size: 15pt; font-weight: bold; text-transform: uppercase; margin: 2px 0; }
    .kop .l3 { font-size: 10pt; }
    .judul { text-align: center; font-weight: bold; text-decoration: underline; font-size: 12.5pt; margin-bottom: 4px; }
    .nomor { text-align: center; margin-bottom: 18px; }
    .identitas td { padding: 2px 6px; vertical-align: top; }
    ol li { margin-bottom: 10px; text-align: justify; }
  </style>
</head>
<body>
  <div class="print-bar">
    <div><strong>Pratinjau Cetak SPTJM</strong> — <?= esc($header['nama_skpd']) ?></div>
    <button class="print-btn" onclick="window.print()">Cetak / Simpan PDF</button>
  </div>

  <div class="kop">
    <div class="l1"><?= esc($kop1) ?></div>
    <div class="l2"><?= esc($kop2) ?></div>
    <div class="l3"><?= esc($kop3) ?></div>
  </div>

  <div class="judul">SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTJM)</div>
  <div class="nomor">Nomor: 900/SPTJM-PW/<?= (int) $header['id'] ?>/<?= (int) $header['year'] ?></div>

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

