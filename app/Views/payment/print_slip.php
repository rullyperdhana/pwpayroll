<?php
  use App\Libraries\QrCodeSvg;

  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, $header['nama_skpd'] ?? '');
  $namaBend = $header['nama_bendahara'] ?: ($reportSetting['nama_bendahara'] ?? '-');
  $nipBend  = $header['nip_bendahara'] ?: ($reportSetting['nip_bendahara'] ?? '-');
  $jabBend  = $header['jabatan_bendahara'] ?: ($reportSetting['jabatan_bendahara'] ?: 'Bendahara Pengeluaran');
  $gp       = (float) $slip['gaji_pokok'];
  $tj       = (float) $slip['tunjangan'];
  $kotor    = $gp + $tj;
  $pjk      = (float) $slip['pajak'];
  $iwp      = (float) $slip['iwp'];
  $pot      = (float) $slip['potongan'];
  $totPot   = $pjk + $iwp + $pot;
  $net      = (float) $slip['total_amount'];

  $token     = make_slip_token('M', (int) $header['id'], (int) $slip['employee_id']);
  $verifyUrl = site_url('verify-slip?t=' . $token);
  $qrSvg     = QrCodeSvg::render($verifyUrl, 84, 2);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Slip Gaji - <?= esc($slip['nama']) ?></title>
  <style>
    @page { size: A5 landscape; margin: 9mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 9.5pt; color: #000; margin: 0; padding: 18px; }
    .print-bar { max-width: 740px; margin: 0 auto 14px; background: #EEF2FF; border: 1px solid #C7D2FE; padding: 10px 16px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; }
    .print-btn { background: #4F46E5; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; cursor: pointer; }
    @media print { .print-bar { display: none !important; } body { padding: 0; } }
    .slip-card { max-width: 740px; margin: 0 auto; border: 1.5px solid #000; padding: 14px 18px; position: relative; }
    .kop { text-align: center; border-bottom: 2px solid #000; padding-bottom: 6px; margin-bottom: 8px; }
    .kop .l1 { font-size: 9.5pt; font-weight: bold; }
    .kop .l2 { font-size: 11pt; font-weight: bold; }
    .kop .l3 { font-size: 8pt; }
    .cols { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 8px; }
    table.comp { width: 100%; border-collapse: collapse; font-size: 9pt; }
    table.comp td { padding: 3.5px 2px; border-bottom: 1px dashed #cbd5e1; }
    .net-banner { margin-top: 10px; padding: 7px 12px; background: #F1F5F9; border: 1px solid #000; display: flex; justify-content: space-between; font-weight: bold; font-size: 10.5pt; }
  </style>
</head>
<body>
  <div class="print-bar">
    <div><strong>Slip Gaji Pegawai PPPK-PW (Terverifikasi QR)</strong> — <?= esc($slip['nama']) ?></div>
    <button class="print-btn" onclick="window.print()">Cetak / Simpan PDF</button>
  </div>

  <div class="slip-card">
    <div class="kop">
      <div class="l1"><?= esc($kop1) ?></div>
      <div class="l2"><?= esc($kop2) ?></div>
      <div class="l3"><?= esc($kop3) ?></div>
    </div>

    <div style="text-align:center; font-weight:bold; font-size:10.5pt; margin-bottom:8px;">
      SLIP PEMBAYARAN GAJI PPPK PARUH WAKTU — <?= strtoupper(bulan_indo((int) $header['month'])) ?> <?= (int) $header['year'] ?>
    </div>

    <table style="width:100%; font-size:9pt; margin-bottom:6px;">
      <tr>
        <td style="width:105px;"><strong>Nama Pegawai</strong></td>
        <td>: <?= esc($slip['nama']) ?></td>
        <td style="width:105px;"><strong>Golongan / PTKP</strong></td>
        <td>: <?= esc($slip['golru'] ?: '-') ?> / <?= esc($slip['status_ptkp'] ?? 'TK/0') ?></td>
      </tr>
      <tr>
        <td><strong>NIP PPPK-PW</strong></td>
        <td>: <?= esc($slip['nip']) ?></td>
        <td><strong>Rekening Bank</strong></td>
        <td>: <?= esc(($slip['nama_bank'] ?? 'BANK KALSEL') . ' ' . ($slip['no_rekening'] ?: '-')) ?></td>
      </tr>
      <tr>
        <td><strong>Jabatan</strong></td>
        <td>: <?= esc($slip['jabatan'] ?: '-') ?></td>
        <td><strong>Status SP2D</strong></td>
        <td>: <?= esc(workflow_label($header['workflow_status'] ?? 'draft')) ?><?= ! empty($header['no_sp2d']) ? ' (' . esc($header['no_sp2d']) . ')' : '' ?></td>
      </tr>
      <tr>
        <td><strong>Sub-Kegiatan</strong></td>
        <td colspan="3">: <?= esc($header['kode_sub_giat']) ?> — <?= esc($header['nama_sub_giat']) ?></td>
      </tr>
    </table>

    <div class="cols">
      <div>
        <div style="font-weight:bold; margin-bottom:4px; border-bottom:1px solid #000;">A. PENGHASILAN</div>
        <table class="comp">
          <tr><td>Gaji Pokok / Upah PPPK-PW</td><td align="right"><?= rupiah($gp) ?></td></tr>
          <tr><td>Tunjangan</td><td align="right"><?= rupiah($tj) ?></td></tr>
          <tr style="font-weight:bold;"><td>Jumlah Penghasilan Kotor</td><td align="right"><?= rupiah($kotor) ?></td></tr>
        </table>
      </div>
      <div>
        <div style="font-weight:bold; margin-bottom:4px; border-bottom:1px solid #000;">B. POTONGAN</div>
        <table class="comp">
          <tr><td>Pajak PPh 21 (TER)</td><td align="right"><?= rupiah($pjk) ?></td></tr>
          <tr><td>IWP / BPJS Kesehatan</td><td align="right"><?= rupiah($iwp) ?></td></tr>
          <tr><td>Potongan Lainnya</td><td align="right"><?= rupiah($pot) ?></td></tr>
          <tr style="font-weight:bold;"><td>Jumlah Potongan</td><td align="right"><?= rupiah($totPot) ?></td></tr>
        </table>
      </div>
    </div>

    <div class="net-banner">
      <span>JUMLAH BERSIH DITERIMA (A - B)</span>
      <span><?= rupiah($net) ?></span>
    </div>
    <div style="font-size:8pt; font-style:italic; margin-top:3px;">Terbilang: <?= esc(terbilang($net)) ?></div>

    <table style="width:100%; margin-top:12px; font-size:8.5pt; text-align:center;">
      <tr>
        <td style="width:36%; vertical-align:top;">
          Penerima,<br><br><br><br>
          <strong><u><?= esc($slip['nama']) ?></u></strong><br>
          NIP. <?= esc($slip['nip']) ?>
        </td>
        <td style="width:28%; vertical-align:middle;">
          <div style="display:inline-block; border:1px solid #cbd5e1; padding:4px; border-radius:6px; background:#fff;">
            <?= $qrSvg ?>
          </div>
          <div style="font-size:7pt; color:#334155; margin-top:2px;">
            Verifikasi Keaslian:<br>
            <strong><?= esc($token) ?></strong>
          </div>
        </td>
        <td style="width:36%; vertical-align:top;">
          Banjarbaru, <?= tgl_indo($header['payment_date']) ?><br>
          <?= esc($jabBend) ?><br><br><br>
          <strong><u><?= esc($namaBend) ?></u></strong><br>
          NIP. <?= esc($nipBend) ?>
        </td>
      </tr>
    </table>
  </div>
</body>
</html>
