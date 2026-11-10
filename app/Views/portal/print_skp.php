<?php
  use App\Libraries\QrCodeSvg;

  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, $emp['nama_skpd'] ?? $emp['skpd'] ?? '');
  $namaBend   = $reportSetting['nama_bendahara'] ?: '-';
  $nipBend    = $reportSetting['nip_bendahara'] ?: '-';
  $jabBend    = $reportSetting['jabatan_bendahara'] ?: 'Bendahara Pengeluaran';
  $namaKepala = $reportSetting['nama_kepala'] ?: '-';
  $nipKepala  = $reportSetting['nip_kepala'] ?: '-';
  $jabKepala  = $reportSetting['jabatan_kepala'] ?: 'Kepala SKPD';

  $gp     = (float) ($latestSlip['gaji_pokok'] ?? $emp['gapok'] ?? 0);
  $tj     = (float) ($latestSlip['tunjangan'] ?? $emp['tunjangan'] ?? 0);
  $kotor  = $gp + $tj;
  $pjk    = (float) ($latestSlip['pajak'] ?? $emp['pajak'] ?? 0);
  $iwp    = (float) ($latestSlip['iwp'] ?? $emp['iwp'] ?? 0);
  $pot    = (float) ($latestSlip['potongan'] ?? $emp['potongan'] ?? 0);
  $totPot = $pjk + $iwp + $pot;
  $net    = $kotor - $totPot;

  $token     = make_slip_token('S', (int) $year, (int) $emp['id']);
  $verifyUrl = site_url('verify-slip?t=' . $token);
  $qrSvg     = QrCodeSvg::render($verifyUrl, 92, 2);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Surat Keterangan Penghasilan (SKP) - <?= esc($emp['nama']) ?></title>
  <style>
    @page { size: A4 portrait; margin: 16mm 18mm; }
    body { font-family: "Times New Roman", Times, serif; font-size: 11.5pt; color: #000; line-height: 1.45; margin: 0; padding: 20px; }
    .print-bar { font-family: Arial, sans-serif; max-width: 760px; margin: 0 auto 18px; background: #EEF2FF; border: 1px solid #C7D2FE; padding: 10px 16px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; font-size: 10pt; }
    .print-btn { background: #4F46E5; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; cursor: pointer; }
    @media print { .print-bar { display: none !important; } body { padding: 0; } }
    .doc-box { max-width: 760px; margin: 0 auto; }
    .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 16px; font-family: Arial, sans-serif; }
    .kop .l1 { font-size: 12pt; font-weight: bold; }
    .kop .l2 { font-size: 14pt; font-weight: bold; margin: 2px 0; }
    .kop .l3 { font-size: 9pt; }
    table.meta td { padding: 2px 4px; vertical-align: top; }
    table.rincian { width: 100%; border-collapse: collapse; margin: 10px 0; }
    table.rincian td { padding: 4px 8px; border: 1px solid #000; }
  </style>
</head>
<body>
  <div class="print-bar">
    <div><strong>Surat Keterangan Penghasilan (SKP) PPPK-PW</strong> — <?= esc($emp['nama']) ?></div>
    <button class="print-btn" onclick="window.print()">Cetak / Simpan PDF</button>
  </div>

  <div class="doc-box">
    <?= render_report_kop($kop1, $kop2, $kop3, $reportSetting ?? null) ?>

    <div style="text-align:center; margin-bottom:16px;">
      <div style="font-size:13pt; font-weight:bold; text-decoration:underline;">SURAT KETERANGAN PENGHASILAN (SKP)</div>
      <div style="font-size:10.5pt;">Nomor Registrasi Sistem: SKP/<?= (int) $year ?>/<?= str_pad((string) $emp['id'], 5, '0', STR_PAD_LEFT) ?>/PW-KALSEL</div>
    </div>

    <p style="margin:0 0 8px;">Yang bertanda tangan di bawah ini, <?= esc($jabBend) ?> pada <strong><?= esc($emp['nama_skpd'] ?: $emp['skpd']) ?></strong> Pemerintah Provinsi Kalimantan Selatan, menerangkan dengan sebenarnya bahwa:</p>

    <table class="meta" style="width:100%; margin-left:12px; margin-bottom:10px;">
      <tr><td style="width:190px;">Nama Lengkap</td><td style="width:12px;">:</td><td><strong><?= esc($emp['nama']) ?></strong></td></tr>
      <tr><td>NIP PPPK Paruh Waktu</td><td>:</td><td><?= esc($emp['nip']) ?></td></tr>
      <tr><td>Jabatan / Golongan</td><td>:</td><td><?= esc($emp['jabatan'] ?: '-') ?> / <?= esc($emp['golru'] ?: '-') ?></td></tr>
      <tr><td>Unit Kerja / Instansi</td><td>:</td><td><?= esc($emp['nama_skpd'] ?: $emp['skpd']) ?><?= ! empty($emp['upt']) ? ' (' . esc($emp['upt']) . ')' : '' ?> — Sumber Dana: <strong><?= esc($emp['sumber_dana'] ?: ($emp['skpd_sumber_dana'] ?? 'APBD')) ?></strong></td></tr>
      <tr><td>Rekening Gaji Terdaftar</td><td>:</td><td><?= esc(($emp['nama_bank'] ?: 'BANK KALSEL') . ' — ' . ($emp['no_rekening'] ?: '-')) ?></td></tr>
      <tr><td>Status PTKP</td><td>:</td><td><?= esc($emp['status_ptkp'] ?? 'TK/0') ?></td></tr>
    </table>

    <p style="margin:6px 0;">Berdasarkan daftar pembayaran gaji PPPK Paruh Waktu pada sistem <strong>PW-PAYROLL Pemprov Kalsel</strong>, rincian penghasilan bulanan pegawai yang bersangkutan adalah sebagai berikut:</p>

    <table class="rincian">
      <tr style="background:#F1F5F9; font-weight:bold;">
        <td>Uraian Komponen Penghasilan &amp; Potongan</td>
        <td style="width:180px; text-align:right;">Jumlah (Rp)</td>
      </tr>
      <tr><td>1. Gaji Pokok / Upah PPPK Paruh Waktu</td><td align="right"><?= rupiah($gp, false) ?></td></tr>
      <tr><td>2. Tunjangan Melekat</td><td align="right"><?= rupiah($tj, false) ?></td></tr>
      <tr style="font-weight:bold;"><td>Jumlah Penghasilan Kotor (Bruto)</td><td align="right"><?= rupiah($kotor, false) ?></td></tr>
      <tr><td>3. Potongan Pajak Penghasilan (PPh Pasal 21 TER)</td><td align="right"><?= rupiah($pjk, false) ?></td></tr>
      <tr><td>4. Potongan IWP / Jaminan Kesehatan (BPJS)</td><td align="right"><?= rupiah($iwp, false) ?></td></tr>
      <tr><td>5. Potongan Lain-lain yang Sah</td><td align="right"><?= rupiah($pot, false) ?></td></tr>
      <tr style="font-weight:bold;"><td>Jumlah Potongan</td><td align="right"><?= rupiah($totPot, false) ?></td></tr>
      <tr style="background:#F8FAFC; font-weight:bold; font-size:12pt;">
        <td>PENGHASILAN BERSIH DITERIMA PER BULAN</td>
        <td align="right">Rp <?= rupiah($net, false) ?></td>
      </tr>
    </table>

    <div style="font-style:italic; font-size:10.5pt; margin-bottom:12px;">
      Terbilang: <strong># <?= esc(terbilang($net)) ?> #</strong>
    </div>

    <p style="margin:0 0 18px;">Demikian Surat Keterangan Penghasilan ini diterbitkan secara elektronik untuk dapat dipergunakan sebagaimana mestinya.</p>

    <table style="width:100%; text-align:center; margin-top:16px; page-break-inside:avoid;">
      <tr>
        <td style="width:38%; vertical-align:top;">
          Mengetahui,<br>
          <strong><?= esc($jabKepala) ?></strong><br><br><br><br>
          <strong><u><?= esc($namaKepala) ?></u></strong><br>
          NIP. <?= esc($nipKepala) ?>
        </td>
        <td style="width:24%; vertical-align:middle; font-family:Arial,sans-serif;">
          <div style="display:inline-block; border:1px solid #94a3b8; padding:5px; border-radius:6px;">
            <?= $qrSvg ?>
          </div>
          <div style="font-size:7.5pt; margin-top:3px;">
            Token Verifikasi:<br><strong><?= esc($token) ?></strong>
          </div>
        </td>
        <td style="width:38%; vertical-align:top;">
          Banjarbaru, <?= tgl_indo(date('Y-m-d')) ?><br>
          <strong><?= esc($jabBend) ?></strong><br><br><br><br>
          <strong><u><?= esc($namaBend) ?></u></strong><br>
          NIP. <?= esc($nipBend) ?>
        </td>
      </tr>
    </table>
  </div>
</body>
</html>

