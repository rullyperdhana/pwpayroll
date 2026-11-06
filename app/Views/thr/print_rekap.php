<?php
  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, $header['nama_skpd'] ?? '');
  $namaKepala = $reportSetting['nama_kepala'] ?: '-';
  $nipKepala  = $reportSetting['nip_kepala'] ?: '-';
  $jabKepala  = $reportSetting['jabatan_kepala'] ?: 'Pengguna Anggaran / Kepala SKPD';
  $namaBend   = $reportSetting['nama_bendahara'] ?: '-';
  $nipBend    = $reportSetting['nip_bendahara'] ?: '-';
  $jabBend    = $reportSetting['jabatan_bendahara'] ?: 'Bendahara Pengeluaran';

  $s = $summary ?? [];
  $totGp    = (float) ($s['tot_gp'] ?? 0);
  $totBruto = (float) ($s['tot_bruto'] ?? $totGp);
  $totPjk   = (float) ($s['tot_pajak'] ?? 0);
  $totIwp   = (float) ($s['tot_iwp'] ?? 0);
  $totPot   = (float) ($s['tot_pot'] ?? 0);
  $totTotPot= $totPjk + $totIwp + $totPot;
  $totNet   = (float) ($s['tot_net'] ?? ($totBruto - $totTotPot));
  $rekapGol = $s['rekapGolru'] ?? [];
  $rekapJab = $s['rekapJabatan'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Rekap THR Keagamaan (Kulit Gaji) - <?= esc($header['nama_skpd']) ?> - <?= (int) $header['year'] ?></title>
  <style>
    @page { size: A4 portrait; margin: 12mm 15mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 8.8pt; color: #000; margin: 0; padding: 18px; line-height: 1.3; }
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
      padding: 5px 12px;
      margin: 4px 0 8px;
      text-align: center;
      border-radius: 6px;
      font-weight: 800;
      font-size: 8.5pt;
      letter-spacing: 0.5px;
    }
    .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 6px; margin-bottom: 10px; }
    .kop .l1 { font-size: 11pt; font-weight: bold; text-transform: uppercase; }
    .kop .l2 { font-size: 13pt; font-weight: bold; text-transform: uppercase; margin: 1px 0; }
    .kop .l3 { font-size: 8.5pt; }
    .doc-title { text-align: center; font-weight: bold; font-size: 11pt; margin: 6px 0 2px; text-transform: uppercase; line-height: 1.3; }
    .meta-box { width: 100%; border: 1px solid #000; border-collapse: collapse; margin-top: 8px; margin-bottom: 10px; font-size: 8.5pt; }
    .meta-box td { padding: 4px 6px; border: 1px solid #000; vertical-align: top; }
    .meta-lbl { width: 135px; font-weight: bold; background: #F8FAFC; }
    table.summary-grid { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 8.5pt; }
    table.summary-grid th, table.summary-grid td { border: 1px solid #000; padding: 4px 6px; }
    table.summary-grid th { background: #F1F5F9; font-weight: bold; text-align: center; }
    .num { text-align: right; white-space: nowrap; }
    .ctr { text-align: center; }
    .net-total-box { border: 2px solid #000; background: #F8FAFC; padding: 8px 12px; margin-bottom: 10px; }
    .sign-grid { width: 100%; margin-top: 14px; border-collapse: collapse; font-size: 8.8pt; page-break-inside: avoid; }
    .sign-grid td { width: 33.33%; text-align: center; vertical-align: top; padding: 2px 8px; }
    .sign-space { height: 55px; }
  </style>
</head>
<body>
  <?= print_draft_watermark($header['workflow_status'] ?? 'draft') ?>

  <div class="print-bar">
    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
      <div>
        <strong>Pratinjau Cetak Rekapitulasi Pembayaran THR (Kulit Gaji)</strong> — <?= esc($header['nama_skpd']) ?>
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

  <div class="doc-title">
    REKAPITULASI PEMBAYARAN TUNJANGAN HARI RAYA (THR) KEAGAMAAN<br>
    PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA PARUH WAKTU (PPPK-PW)<br>
    <span style="font-size:9.5pt; font-weight:bold;">TAHUN ANGGARAN <?= (int) $header['year'] ?></span>
  </div>

  <?= print_draft_stamp($header['workflow_status'] ?? 'draft') ?>

  <table class="meta-box">
    <tr>
      <td class="meta-lbl">SKPD / Unit Kerja</td>
      <td style="width:35%;"><strong><?= esc($header['nama_skpd']) ?></strong> (<code><?= esc($header['kode_skpd'] ?? '-') ?></code>)</td>
      <td class="meta-lbl">Tahun Anggaran</td>
      <td><strong><?= (int) $header['year'] ?></strong></td>
    </tr>
    <tr>
      <td class="meta-lbl">Sub-Kegiatan APBD</td>
      <td><?= esc($header['kode_sub_giat']) ?> — <?= esc($header['nama_sub_giat']) ?></td>
      <td class="meta-lbl">Tanggal Pengajuan</td>
      <td><?= tgl_indo($header['payment_date']) ?></td>
    </tr>
    <tr>
      <td class="meta-lbl">Pejabat PPTK</td>
      <td><?= esc($header['nama_pptk'] ?: '-') ?> (NIP. <?= esc($header['nip_pptk'] ?: '-') ?>)</td>
      <td class="meta-lbl">Jumlah Penerima</td>
      <td><strong><?= count($details) ?> Orang</strong> PPPK Paruh Waktu</td>
    </tr>
    <tr>
      <td class="meta-lbl">Bendahara Pengeluaran</td>
      <td><?= esc($namaBend) ?> (NIP. <?= esc($nipBend) ?>)</td>
      <td class="meta-lbl">Status SP2D</td>
      <td>
        <strong><?= esc(workflow_label($header['workflow_status'] ?? 'draft')) ?></strong>
        <?php if (! empty($header['no_sp2d'])): ?>
          <br><small>No. SP2D: <code><?= esc($header['no_sp2d']) ?></code> (<?= tgl_indo($header['tgl_sp2d']) ?>)</small>
        <?php endif; ?>
      </td>
    </tr>
  </table>

  <div style="font-weight:bold; font-size:9pt; margin-bottom:4px; text-transform:uppercase;">
    I. Ikhtisar Komponen Pembayaran THR Keagamaan
  </div>
  <table class="summary-grid">
    <thead>
      <tr>
        <th style="width:35px;">No</th>
        <th>Uraian Komponen</th>
        <th style="width:180px;">Jumlah (Rupiah)</th>
        <th>Keterangan</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="ctr">1</td>
        <td>Total Bruto Tunjangan Hari Raya (THR)</td>
        <td class="num"><strong><?= rupiah($totBruto, false) ?></strong></td>
        <td>Sesuai Kebijakan &amp; Parameter THR TA <?= (int) $header['year'] ?></td>
      </tr>
      <tr>
        <td class="ctr">2</td>
        <td>Potongan Pajak PPh 21 (TER)</td>
        <td class="num"><?= rupiah($totPjk, false) ?></td>
        <td>PP 58/2023 &amp; PMK 168/2023</td>
      </tr>
      <tr>
        <td class="ctr">3</td>
        <td>Potongan IWP / BPJS &amp; Lain-lain</td>
        <td class="num"><?= rupiah($totIwp + $totPot, false) ?></td>
        <td>Sesuai Ketentuan Potongan</td>
      </tr>
      <tr style="background:#F1F5F9; font-weight:bold;">
        <td class="ctr"></td>
        <td>TOTAL POTONGAN</td>
        <td class="num" style="color:#DC2626;"><?= rupiah($totTotPot, false) ?></td>
        <td>Kewajiban Pegawai</td>
      </tr>
    </tbody>
  </table>

  <div class="net-total-box">
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <span style="font-size:10pt; font-weight:bold; letter-spacing:0.5px;">TOTAL BERSIH THR YANG DIBAYARKAN:</span>
      <span style="font-size:13pt; font-weight:bold; color:#1E3A8A;"><?= rupiah($totNet) ?></span>
    </div>
    <div style="margin-top:4px; font-size:8.5pt; font-style:italic;">
      <strong>Terbilang:</strong> # <?= esc(terbilang($totNet)) ?> #
    </div>
  </div>

  <div style="font-weight:bold; font-size:9pt; margin-bottom:4px; text-transform:uppercase;">
    II. Rekapitulasi Beban THR per Golongan Ruang
  </div>
  <table class="summary-grid">
    <thead>
      <tr>
        <th style="width:30px;">No</th>
        <th>Golongan</th>
        <th style="width:50px;">Jiwa</th>
        <th>Total Bruto (Rp)</th>
        <th>PPh 21 (Rp)</th>
        <th>Potongan Lain (Rp)</th>
        <th>Total Bersih (Rp)</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $no = 1;
        $jPeg = 0; $jBruto = 0; $jPjk = 0; $jPot = 0; $jNet = 0;
        foreach ($rekapGol as $rg):
          $jPeg   += $rg['count'];
          $jBruto += $rg['bruto'];
          $jPjk   += $rg['pajak'];
          $jPot   += ($rg['iwp'] + $rg['pot']);
          $jNet   += $rg['net'];
      ?>
      <tr>
        <td class="ctr"><?= $no++ ?></td>
        <td class="ctr"><strong>Gol. <?= esc($rg['golru']) ?></strong></td>
        <td class="ctr"><?= $rg['count'] ?></td>
        <td class="num"><?= rupiah($rg['bruto'], false) ?></td>
        <td class="num"><?= rupiah($rg['pajak'], false) ?></td>
        <td class="num"><?= rupiah($rg['iwp'] + $rg['pot'], false) ?></td>
        <td class="num"><strong><?= rupiah($rg['net'], false) ?></strong></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr style="font-weight:bold; background:#F1F5F9;">
        <td colspan="2" class="ctr">TOTAL KESELURUHAN</td>
        <td class="ctr"><?= $jPeg ?></td>
        <td class="num"><?= rupiah($jBruto, false) ?></td>
        <td class="num"><?= rupiah($jPjk, false) ?></td>
        <td class="num"><?= rupiah($jPot, false) ?></td>
        <td class="num" style="color:#1E3A8A;"><?= rupiah($jNet, false) ?></td>
      </tr>
    </tfoot>
  </table>

  <?php if (! empty($rekapJab)): ?>
  <div style="font-weight:bold; font-size:9pt; margin-top:8px; margin-bottom:4px; text-transform:uppercase;">
    III. Rekapitulasi Iuran Wajib Pegawai (IWP / BPJS) Berdasarkan Jabatan
  </div>
  <table class="summary-grid">
    <thead>
      <tr>
        <th style="width:30px;">No</th>
        <th>Nama Jabatan Pegawai PPPK-PW</th>
        <th style="width:50px;">Jiwa</th>
        <th>Total Bruto (Rp)</th>
        <th style="width:115px;">IWP 1% Pegawai (Rp)</th>
        <th style="width:115px;">Iuran 4% Pemda (Rp)</th>
        <th style="width:120px;">Total Iuran 5% (Rp)</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $noJ = 1;
        $jPegJ = 0; $jBrutoJ = 0; $jIwpPegJ = 0; $jIwpPemdaJ = 0; $jTotIuranJ = 0;
        foreach ($rekapJab as $rj):
          $jPegJ      += $rj['count'];
          $jBrutoJ    += $rj['bruto'];
          $jIwpPegJ   += $rj['iwp_pegawai'];
          $jIwpPemdaJ += $rj['iwp_pemda'];
          $jTotIuranJ += $rj['total_iuran'];
      ?>
      <tr>
        <td class="ctr"><?= $noJ++ ?></td>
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
        <td colspan="2" class="ctr">TOTAL KESELURUHAN IWP</td>
        <td class="ctr"><?= $jPegJ ?></td>
        <td class="num"><?= rupiah($jBrutoJ, false) ?></td>
        <td class="num" style="color:#DC2626; font-weight:800;"><?= rupiah($jIwpPegJ, false) ?></td>
        <td class="num" style="color:#2563EB; font-weight:800;"><?= rupiah($jIwpPemdaJ, false) ?></td>
        <td class="num" style="color:#1E3A8A; font-weight:800;"><?= rupiah($jTotIuranJ, false) ?></td>
      </tr>
    </tfoot>
  </table>
  <?php endif; ?>

  <table class="sign-grid">
    <tr>
      <td>
        Mengetahui / Menyetujui,<br>
        <strong><?= esc($jabKepala) ?></strong>
        <div class="sign-space"></div>
        <strong><u><?= esc($namaKepala) ?></u></strong><br>
        NIP. <?= esc($nipKepala) ?>
      </td>
      <td>
        Mengetahui,<br>
        <strong>Pejabat Pelaksana Teknis Kegiatan (PPTK)</strong>
        <div class="sign-space"></div>
        <strong><u><?= esc($header['nama_pptk'] ?: '-') ?></u></strong><br>
        NIP. <?= esc($header['nip_pptk'] ?: '-') ?>
      </td>
      <td>
        Banjarbaru, <?= tgl_indo($header['payment_date']) ?><br>
        <strong><?= esc($jabBend) ?></strong>
        <div class="sign-space"></div>
        <strong><u><?= esc($namaBend) ?></u></strong><br>
        NIP. <?= esc($nipBend) ?>
      </td>
    </tr>
  </table>

  <div style="margin-top:12px; font-size:7.5pt; color:#475569; display:flex; justify-content:space-between; border-top:1px dashed #cbd5e1; padding-top:4px;">
    <span>Sistem PW-PAYROLL Pemprov Kalsel — Dokumen Rekapitulasi THR (Kulit Gaji)</span>
    <span>Tanggal &amp; Waktu Cetak: <?= date('d/m/Y H:i') ?> WITA</span>
  </div>
</body>
</html>

