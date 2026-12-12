<?php
  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, 'BADAN PENGELOLA KEUANGAN DAN ASET DAERAH (BPKAD)');
  $periodeLabel = 'TA ' . (int) $activeYear . (! empty($filterMonth) ? ' — Bulan ' . bulan_indo((int) $filterMonth) : ' (Semua Bulan)');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= esc($title) ?></title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-kalsel.png?v=' . APP_VERSION) ?>">
  <style>
    @page { size: A4 landscape; margin: 12mm 14mm; }
    *, *::before, *::after { box-sizing: border-box; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 8.5pt; color: #000; margin: 0; padding: 18px; line-height: 1.3; }
    .print-bar { background: #EEF2FF; border: 1px solid #C7D2FE; padding: 10px 16px; margin-bottom: 14px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; }
    .print-btn { background: #4F46E5; color: #fff; border: none; padding: 8px 18px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 13px; }
    @media print {
      body { padding: 0; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
      .print-bar { display: none !important; }
    }
    .doc-title { text-align: center; font-weight: bold; font-size: 11pt; margin: 6px 0 2px; text-transform: uppercase; }
    .doc-sub { text-align: center; font-size: 9pt; font-weight: bold; margin-bottom: 10px; }
    .kpi-grid { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 8pt; }
    .kpi-grid td { border: 1px solid #000; padding: 5px 8px; text-align: center; background: #F8FAFC; }
    table.data-grid { width: 100%; border-collapse: collapse; font-size: 7.8pt; }
    table.data-grid th, table.data-grid td { border: 1px solid #000; padding: 4px 5px; vertical-align: top; }
    table.data-grid th { background: #F1F5F9; font-weight: bold; text-align: center; }
    .num { text-align: right; white-space: nowrap; }
    .ctr { text-align: center; }
  </style>
</head>
<body>
  <div class="print-bar">
    <div>
      <strong>Pratinjau Monitoring Verifikasi Berkas Usulan SP2D</strong> — <?= esc($periodeLabel) ?> (A4 Landscape)
    </div>
    <button class="print-btn" onclick="window.print()">Cetak / Simpan PDF (A4)</button>
  </div>

  <?= render_report_kop($kop1, $kop2, $kop3, $reportSetting ?? null) ?>

  <div class="doc-title">
    REKAPITULASI MONITORING VERIFIKASI &amp; CEKLIST BERKAS USULAN SP2D<br>
    GAJI PPPK PARUH WAKTU — PEMERINTAH PROVINSI KALIMANTAN SELATAN
  </div>
  <div class="doc-sub">PERIODE: <?= esc(strtoupper($periodeLabel)) ?></div>

  <table class="kpi-grid">
    <tr>
      <td>Total Usulan<br><strong><?= number_format((int) ($kpi['total_usulan'] ?? 0), 0, ',', '.') ?> berkas</strong></td>
      <td>Belum Dicek<br><strong><?= number_format((int) ($kpi['belum_dicek'] ?? 0), 0, ',', '.') ?></strong></td>
      <td>Dicetak / Diterima<br><strong><?= number_format((int) ($kpi['sudah_dicetak'] ?? 0), 0, ',', '.') ?> / <?= number_format((int) ($kpi['berkas_diterima'] ?? 0), 0, ',', '.') ?></strong></td>
      <td>Revisi / Selisih<br><strong><?= number_format((int) ($kpi['revisi'] ?? 0), 0, ',', '.') ?> / <?= number_format((int) ($kpi['selisih_count'] ?? 0), 0, ',', '.') ?></strong></td>
      <td>Sesuai &amp; Layak SP2D<br><strong><?= number_format((int) ($kpi['sesuai'] ?? 0), 0, ',', '.') ?></strong></td>
      <td>SP2D Terbit<br><strong><?= number_format((int) ($kpi['sp2d_terbit'] ?? 0), 0, ',', '.') ?></strong></td>
    </tr>
  </table>

  <table class="data-grid">
    <thead>
      <tr>
        <th style="width:28px;">No</th>
        <th>SKPD / Unit Kerja &amp; Sub-Kegiatan</th>
        <th>Jenis &amp; Periode</th>
        <th>Sistem (Org / Rp)</th>
        <th>Usulan (Org / Rp)</th>
        <th>Cocok</th>
        <th>Dicetak / Diterima</th>
        <th>Status &amp; No. SP2D</th>
        <th>Verifikator &amp; Catatan</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($rows)): ?>
        <tr><td colspan="9" class="ctr" style="padding:18px;">Tidak ada data usulan sesuai filter.</td></tr>
      <?php else: ?>
        <?php foreach ($rows as $i => $r):
          $stLabel = $statusMeta[$r['status_verifikasi']]['label'] ?? $r['status_verifikasi'];
          $matchLbl = $r['is_match_system'] === null ? '-' : ($r['is_match_system'] ? 'COCOK' : 'SELISIH');
        ?>
        <tr>
          <td class="ctr"><?= $i + 1 ?></td>
          <td><strong><?= esc($r['nama_skpd']) ?></strong><br><?= esc($r['kode_sub_giat']) ?> — <?= esc($r['nama_sub_giat']) ?></td>
          <td><?= esc($r['type_label']) ?><br><?= $r['month'] > 0 ? esc(bulan_indo($r['month'])) . ' ' : '' ?><?= (int) $r['year'] ?></td>
          <td class="num"><?= (int) $r['sys_employees'] ?> org<br><strong><?= rupiah((float) $r['sys_amount']) ?></strong></td>
          <td class="num">
            <?php if ($r['usulan_employees'] !== null && $r['usulan_amount'] !== null): ?>
              <?= (int) $r['usulan_employees'] ?> org<br><strong><?= rupiah((float) $r['usulan_amount']) ?></strong>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
          <td class="ctr"><strong><?= esc($matchLbl) ?></strong></td>
          <td class="ctr">
            Cetak: <?= $r['chk_daftar_dicetak'] ? 'Ya' : 'Belum' ?><br>
            Terima: <?= $r['chk_berkas_diterima'] ? 'Ya' : 'Belum' ?>
          </td>
          <td>
            <strong><?= esc($stLabel) ?></strong>
            <?= $r['no_sp2d'] !== '' ? '<br>SP2D: ' . esc($r['no_sp2d']) : '' ?>
          </td>
          <td>
            <?= $r['verified_by_name'] !== '' ? '<strong>' . esc($r['verified_by_name']) . '</strong><br>' : '' ?>
            <?= esc($r['catatan'] ?: '-') ?>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>
