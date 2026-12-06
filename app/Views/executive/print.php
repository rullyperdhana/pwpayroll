<?php
  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, 'BADAN PENGELOLA KEUANGAN DAN ASET DAERAH (BPKAD)');
  $namaKepala = ($reportSetting['nama_kepala'] ?? '') ?: 'H. AHMAD BAGIAWAN, S.Pd, M.M.';
  $nipKepala  = ($reportSetting['nip_kepala'] ?? '') ?: '19700812 199512 1 002';
  $jabKepala  = ($reportSetting['jabatan_kepala'] ?? '') ?: 'Kepala Badan Pengelola Keuangan dan Aset Daerah';
  $namaBend   = ($reportSetting['nama_bendahara'] ?? '') ?: 'Hj. SITI MARYAM, S.E., M.Si.';
  $nipBend    = ($reportSetting['nip_bendahara'] ?? '') ?: '19780415 200212 2 003';
  $jabBend    = ($reportSetting['jabatan_bendahara'] ?? '') ?: 'Kepala Bidang Perbendaharaan dan Akuntansi Daerah';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ringkasan Eksekutif Belanja Pegawai PPPK-PW TA <?= $year ?> - Pemprov Kalsel</title>
  <style>
    @page { size: A4 landscape; margin: 12mm 14mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 8.5pt; color: #000; margin: 0; padding: 18px; line-height: 1.3; }
    .print-bar { background: #EEF2FF; border: 1px solid #C7D2FE; padding: 10px 16px; margin-bottom: 16px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; }
    .print-btn { background: #1E3A8A; color: #fff; border: none; padding: 8px 18px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 13px; }
    .paper-badge { font-size: 11px; background: #fff; color: #374151; padding: 3px 8px; border-radius: 4px; border: 1px solid #D1D5DB; font-weight: 600; margin-left: 6px; }
    @media print {
      body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; padding: 0; }
      .print-bar { display: none !important; }
      .page-break { page-break-before: always; }
    }
    .doc-title { text-align: center; font-weight: bold; font-size: 11.5pt; margin: 6px 0 2px; text-transform: uppercase; line-height: 1.3; }
    .doc-sub { text-align: center; font-size: 9pt; font-weight: bold; margin-bottom: 12px; }
    table.kpi-box { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 8.5pt; }
    table.kpi-box td { border: 1px solid #000; padding: 6px 8px; vertical-align: top; }
    .kpi-title { font-size: 7.5pt; text-transform: uppercase; color: #4B5563; font-weight: bold; }
    .kpi-val { font-size: 11.5pt; font-weight: bold; margin-top: 2px; }
    table.data-grid { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 8pt; }
    table.data-grid th, table.data-grid td { border: 1px solid #000; padding: 4px 6px; }
    table.data-grid th { background: #F1F5F9; font-weight: bold; text-align: center; }
    .num { text-align: right; white-space: nowrap; }
    .ctr { text-align: center; }
    .sign-grid { width: 100%; margin-top: 14px; border-collapse: collapse; font-size: 8.5pt; page-break-inside: avoid; }
    .sign-grid td { width: 50%; text-align: center; vertical-align: top; padding: 4px 18px; }
    .sign-space { height: 50px; }
  </style>
</head>
<body>
  <div class="print-bar">
    <div>
      <strong>Pratinjau Ringkasan Eksekutif Belanja Pegawai (BI Dashboard)</strong> — Pemprov Kalsel
      <span class="paper-badge">Kertas: A4 (Landscape)</span>
    </div>
    <button class="print-btn" onclick="window.print()">Cetak / Simpan PDF (A4)</button>
  </div>

  <?= render_report_kop($kop1, $kop2, $kop3, $reportSetting ?? null) ?>

  <div class="doc-title">
    RINGKASAN EKSEKUTIF ANALITIK BELANJA PEGAWAI PPPK PARUH WAKTU<br>
    PEMERINTAH PROVINSI KALIMANTAN SELATAN
  </div>
  <div class="doc-sub">
    TAHUN ANGGARAN <?= $year ?> — SUMBER DANA: <?= ! empty($sumberDana) ? esc($sumberDana) : 'APBD &amp; BLUD (KONSOLIDASI)' ?> — POSISI S.D. <?= strtoupper(tgl_indo(date('Y-m-d'))) ?>
  </div>

  <!-- Indikator Makro Keuangan APBD -->
  <table class="kpi-box">
    <tr>
      <td style="width:25%;">
        <div class="kpi-title">Total Pagu Belanja Pegawai (RKA)</div>
        <div class="kpi-val" style="color:#1E3A8A;"><?= rupiah($totalPagu) ?></div>
        <div style="font-size:7.5pt; color:#6B7280; margin-top:2px;">Alokasi APBD Seluruh SKPD</div>
      </td>
      <td style="width:25%;">
        <div class="kpi-title">Total Realisasi SP2D Cair</div>
        <div class="kpi-val" style="color:#059669;"><?= rupiah($totalRealisasi) ?></div>
        <div style="font-size:7.5pt; color:#6B7280; margin-top:2px;">Serapan Pagu: <strong><?= $persenSerapan ?>%</strong></div>
      </td>
      <td style="width:25%;">
        <div class="kpi-title">Sisa Pagu Anggaran</div>
        <div class="kpi-val" style="color:#D97706;"><?= rupiah($sisaPagu) ?></div>
        <div style="font-size:7.5pt; color:#6B7280; margin-top:2px;">Sisa Pagu Tersedia</div>
      </td>
      <td style="width:25%;">
        <div class="kpi-title">Jumlah Pegawai &amp; Sumber Dana</div>
        <div class="kpi-val"><?= number_format($totalPegawaiAktif) ?> <span style="font-size:8.5pt;">Orang</span></div>
        <div style="font-size:7.5pt; color:#6B7280; margin-top:2px;">APBD: <?= number_format((int) ($pegApbd ?? 0)) ?> | BLUD: <?= number_format((int) ($pegBlud ?? 0)) ?></div>
      </td>
    </tr>
  </table>

  <!-- Tabel 1: Realisasi Bulanan Gaji Rutin, THR & Gaji 13 -->
  <div style="font-weight:bold; font-size:8.5pt; margin-bottom:4px; text-transform:uppercase;">
    I. Realisasi Belanja Pegawai Bulanan (Gaji Rutin, THR Keagamaan, dan Gaji Ke-13)
  </div>
  <table class="data-grid">
    <thead>
      <tr>
        <th style="width:40px;">No</th>
        <th>Bulan Anggaran</th>
        <th style="width:170px;">Gaji Rutin (SP2D)</th>
        <th style="width:170px;">THR Keagamaan (SP2D)</th>
        <th style="width:170px;">Gaji Ke-13 (SP2D)</th>
        <th style="width:180px;">Total Realisasi (Rp)</th>
        <th style="width:110px;">Pegawai Terbayar</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($monthlyTrend as $mNum => $mt): ?>
      <tr>
        <td class="ctr"><?= $mNum ?></td>
        <td style="font-weight:bold;"><?= $mt['month_name'] ?> <?= $year ?></td>
        <td class="num"><?= rupiah($mt['gaji']) ?></td>
        <td class="num"><?= rupiah($mt['thr']) ?></td>
        <td class="num"><?= rupiah($mt['gaji13']) ?></td>
        <td class="num" style="font-weight:bold;"><?= rupiah($mt['total']) ?></td>
        <td class="ctr"><?= $mt['total_pegawai'] > 0 ? number_format($mt['total_pegawai']) . ' org' : '—' ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr style="background:#F1F5F9; font-weight:bold;">
        <td colspan="2" class="ctr">TOTAL AKUMULASI TAHUN <?= $year ?></td>
        <td class="num"><?= rupiah($gajiCair) ?></td>
        <td class="num"><?= rupiah($thrCair) ?></td>
        <td class="num"><?= rupiah($gaji13Cair) ?></td>
        <td class="num"><?= rupiah($totalRealisasi) ?></td>
        <td class="ctr"><?= number_format($totalPegawaiAktif) ?> org</td>
      </tr>
    </tfoot>
  </table>

  <!-- Tabel 2: Komposisi Klaster Sektor -->
  <div style="font-weight:bold; font-size:8.5pt; margin-top:10px; margin-bottom:4px; text-transform:uppercase;">
    II. Distribusi Belanja Pegawai Berdasarkan Klaster Sektor Layanan Publik
  </div>
  <table class="data-grid">
    <thead>
      <tr>
        <th style="width:40px;">No</th>
        <th>Klaster Sektor Layanan</th>
        <th style="width:100px;">Jumlah SKPD</th>
        <th style="width:110px;">Jumlah Pegawai</th>
        <th style="width:180px;">Pagu Anggaran (Rp)</th>
        <th style="width:180px;">Realisasi SP2D (Rp)</th>
        <th style="width:100px;">% Serapan</th>
      </tr>
    </thead>
    <tbody>
      <?php $noK = 1; foreach ($clusters as $cKey => $c): ?>
      <tr>
        <td class="ctr"><?= $noK++ ?></td>
        <td style="font-weight:bold;"><?= esc($c['nama']) ?></td>
        <td class="ctr"><?= $c['total_skpd'] ?> Unit</td>
        <td class="ctr"><?= number_format($c['total_pegawai']) ?> Org</td>
        <td class="num"><?= rupiah($c['pagu']) ?></td>
        <td class="num" style="font-weight:bold;"><?= rupiah($c['realisasi']) ?></td>
        <td class="ctr" style="font-weight:bold;"><?= $c['persen'] ?>%</td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr style="background:#F1F5F9; font-weight:bold;">
        <td colspan="3" class="ctr">TOTAL KESELURUHAN</td>
        <td class="ctr"><?= number_format($totalPegawaiAktif) ?> Org</td>
        <td class="num"><?= rupiah($totalPagu) ?></td>
        <td class="num"><?= rupiah($totalRealisasi) ?></td>
        <td class="ctr"><?= $persenSerapan ?>%</td>
      </tr>
    </tfoot>
  </table>

  <!-- Tanda Tangan Resmi Pengesahan -->
  <table class="sign-grid">
    <tr>
      <td>
        Mengetahui / Menyetujui,<br>
        <strong><?= esc($jabKepala) ?></strong>
        <div class="sign-space"></div>
        <u><strong><?= esc($namaKepala) ?></strong></u><br>
        NIP. <?= esc($nipKepala) ?>
      </td>
      <td>
        Banjarbaru, <?= tgl_indo(date('Y-m-d')) ?><br>
        <strong><?= esc($jabBend) ?></strong>
        <div class="sign-space"></div>
        <u><strong><?= esc($namaBend) ?></strong></u><br>
        NIP. <?= esc($nipBend) ?>
      </td>
    </tr>
  </table>
</body>
</html>

