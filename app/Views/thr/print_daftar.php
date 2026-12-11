<?php
  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, $header['nama_skpd'] ?? '');
  $namaKepala = $reportSetting['nama_kepala'] ?: '-';
  $nipKepala  = $reportSetting['nip_kepala'] ?: '-';
  $jabKepala  = $reportSetting['jabatan_kepala'] ?: 'Kepala SKPD';
  $namaBend   = $reportSetting['nama_bendahara'] ?: '-';
  $nipBend    = $reportSetting['nip_bendahara'] ?: '-';
  $jabBend    = $reportSetting['jabatan_bendahara'] ?: 'Bendahara Pengeluaran';
  $printPrep   = prepare_print_daftar_groups($details ?? []);
  $printGroups = $printPrep['groups'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar THR Keagamaan - <?= esc($header['nama_skpd']) ?></title>
  <style>
    @page { size: A4 landscape; margin: 10mm 12mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 9.5pt; color: #000; margin: 0; padding: 18px; }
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
      .upt-page-section {
        page-break-before: always;
        margin-top: 0 !important;
        padding-top: 0 !important;
        border-top: none !important;
      }
    }
    .upt-page-section {
      margin-top: 28px;
      padding-top: 20px;
      border-top: 2px dashed #CBD5E1;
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
  <?= print_draft_watermark($header['workflow_status'] ?? 'draft') ?>

  <div class="print-bar">
    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
      <div>
        <strong>Pratinjau Cetak Daftar Pembayaran THR</strong> — <?= esc($header['nama_skpd']) ?>
        <span class="paper-badge"><i class="bi bi-file-earmark"></i> Kertas: A4 (Landscape)</span>
      </div>
      <?php if (is_draft_status($header['workflow_status'] ?? null)): ?>
        <span class="status-draft-badge">⚠️ STATUS: DRAF (Tercetak Watermark DRAF)</span>
      <?php else: ?>
        <span class="status-ok-badge">✓ STATUS: <?= workflow_label($header['workflow_status']) ?> (Dokumen Resmi)</span>
      <?php endif; ?>
    </div>
    <button class="print-btn" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / Simpan PDF (A4)</button>
    <?= render_print_daftar_filter_bar($printPrep) ?>
  </div>

  <?php if (empty($printGroups)): ?>
    <div style="padding:36px; text-align:center; border:1px dashed #CBD5E1; border-radius:8px; color:#64748B;">
      Tidak ada data pegawai yang sesuai dengan filter cetak yang dipilih.
    </div>
  <?php else: ?>
    <?php foreach ($printGroups as $gIdx => $grp): ?>
      <?php $grpRows = $grp['rows']; ?>
      <div class="<?= $gIdx > 0 ? 'upt-page-section' : '' ?>">
        <?= render_report_kop($kop1, $kop2, $kop3, $reportSetting ?? null) ?>

        <div style="text-align:center; font-weight:bold; font-size:11.5pt; margin-bottom:6px;">
          DAFTAR PEMBAYARAN TUNJANGAN HARI RAYA (THR) KEAGAMAAN PPPK PARUH WAKTU TAHUN ANGGARAN <?= (int) $header['year'] ?><br>
          SUB-KEGIATAN: <?= esc($header['kode_sub_giat']) ?> — <?= esc($header['nama_sub_giat']) ?> (SUMBER DANA: <?= esc($printPrep['filter_sd'] ?: ($header['sumber_dana'] ?? 'APBD')) ?>)
          <?php if ($printPrep['mode'] === 'per_upt' || $printPrep['filter_upt'] !== '' || $printPrep['filter_jabatan'] !== ''): ?>
            <br><span style="font-size:10pt;">UNIT / UPT: <?= esc(strtoupper($grp['label'])) ?> (<?= count($grpRows) ?> Orang)</span>
          <?php endif; ?>
        </div>

        <?= print_draft_stamp($header['workflow_status'] ?? 'draft') ?>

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
              foreach ($grpRows as $i => $d):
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
              <td colspan="6" class="ctr">JUMLAH<?= $printPrep['mode'] === 'per_upt' ? ' (' . esc($grp['label']) . ')' : ' KESELURUHAN' ?></td>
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
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</body>
</html>

