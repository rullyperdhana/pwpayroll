<?php
  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, $header['nama_skpd'] ?? '');
  $namaKepala   = $header['nama_kepala'] ?: ($reportSetting['nama_kepala'] ?? '-');
  $nipKepala    = $header['nip_kepala'] ?: ($reportSetting['nip_kepala'] ?? '-');
  $jabKepala    = $header['jabatan_kepala'] ?: ($reportSetting['jabatan_kepala'] ?: 'Pengguna Anggaran / Kepala SKPD');
  $namaBend     = $header['nama_bendahara'] ?: ($reportSetting['nama_bendahara'] ?? '-');
  $nipBend      = $header['nip_bendahara'] ?: ($reportSetting['nip_bendahara'] ?? '-');
  $jabBend      = $header['jabatan_bendahara'] ?: ($reportSetting['jabatan_bendahara'] ?: 'Bendahara Pengeluaran');
  $printPrep    = prepare_print_daftar_groups($details ?? []);
  $printGroups  = $printPrep['groups'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Gaji PPPK-PW - <?= esc($header['nama_skpd']) ?> - <?= bulan_indo((int) $header['month']) ?> <?= (int) $header['year'] ?></title>
  <style>
    @page { size: A4 landscape; margin: 10mm 12mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 10pt; color: #000; margin: 0; padding: 18px; }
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
    .kop .l1 { font-size: 12pt; font-weight: bold; text-transform: uppercase; }
    .kop .l2 { font-size: 14pt; font-weight: bold; text-transform: uppercase; margin: 2px 0; }
    .kop .l3 { font-size: 9pt; }
    .doc-title { text-align: center; font-weight: bold; font-size: 11.5pt; margin: 10px 0 4px; text-transform: uppercase; }
    .meta-table { width: 100%; font-size: 9.5pt; margin-bottom: 10px; border-collapse: collapse; }
    .meta-table td { padding: 2px 4px; vertical-align: top; }
    table.data { width: 100%; border-collapse: collapse; font-size: 8.8pt; }
    table.data th, table.data td { border: 1px solid #000; padding: 4px 6px; }
    table.data th { background: #F1F5F9; text-align: center; font-weight: bold; }
    .num { text-align: right; white-space: nowrap; }
    .ctr { text-align: center; }
    .sign-grid { width: 100%; margin-top: 22px; border-collapse: collapse; font-size: 9.5pt; page-break-inside: avoid; }
    .sign-grid td { width: 33.33%; text-align: center; vertical-align: top; padding: 4px 10px; }
    .sign-space { height: 62px; }
  </style>
</head>
<body>
  <?= print_draft_watermark($header['workflow_status'] ?? 'draft') ?>

  <div class="print-bar">
    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
      <div>
        <strong>Pratinjau Cetak Daftar Gaji</strong> — <?= esc($header['nama_skpd']) ?>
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

        <div class="doc-title">
          DAFTAR PEMBAYARAN GAJI PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA PARUH WAKTU (PPPK-PW)<br>
          BULAN <?= strtoupper(bulan_indo((int) $header['month'])) ?> TAHUN ANGGARAN <?= (int) $header['year'] ?>
        </div>

        <?= print_draft_stamp($header['workflow_status'] ?? 'draft') ?>

        <table class="meta-table">
          <tr>
            <td style="width:140px;"><strong>Kegiatan</strong></td>
            <td style="width:10px;">:</td>
            <td><?= esc($header['kode_giat']) ?> — <?= esc($header['nama_giat']) ?></td>
            <td style="width:130px;"><strong>Tanggal Daftar</strong></td>
            <td style="width:10px;">:</td>
            <td style="width:180px;"><?= tgl_indo($header['payment_date']) ?></td>
          </tr>
          <tr>
            <td><strong>Sub-Kegiatan</strong></td>
            <td>:</td>
            <td><?= esc($header['kode_sub_giat']) ?> — <?= esc($header['nama_sub_giat']) ?></td>
            <td><strong>Jumlah / Sumber Dana</strong></td>
            <td>:</td>
            <td><?= count($grpRows) ?> Orang (<strong><?= esc($printPrep['filter_sd'] ?: ($header['sumber_dana'] ?? 'APBD')) ?></strong>)</td>
          </tr>
          <?php if ($printPrep['mode'] === 'per_upt' || $printPrep['filter_upt'] !== '' || $printPrep['filter_jabatan'] !== ''): ?>
          <tr>
            <td><strong>Unit / UPT</strong></td>
            <td>:</td>
            <td colspan="4"><strong><?= esc($grp['label']) ?></strong><?= $printPrep['filter_jabatan'] !== '' && $printPrep['mode'] === 'per_upt' ? ' · Jabatan: ' . esc($printPrep['filter_jabatan']) : '' ?></td>
          </tr>
          <?php endif; ?>
        </table>

        <table class="data">
          <thead>
            <tr>
              <th style="width:30px;">No</th>
              <th>Nama Pegawai / NIP</th>
              <th>Gol</th>
              <th>Jabatan</th>
              <th>Gaji Pokok (Rp)</th>
              <th>Tunjangan (Rp)</th>
              <th>Jumlah Kotor (Rp)</th>
              <th>Pajak (Rp)</th>
              <th>IWP / BPJS (Rp)</th>
              <th>Potongan Lain (Rp)</th>
              <th>Jumlah Bersih Diterima (Rp)</th>
              <th style="width:95px;">Tanda Tangan / Ket</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $sGp = 0; $sTj = 0; $sBruto = 0; $sPjk = 0; $sIwp = 0; $sPot = 0; $sNet = 0;
              foreach ($grpRows as $i => $d):
                $gp = (float) $d['gaji_pokok'];
                $tj = (float) $d['tunjangan'];
                $bruto = $gp + $tj;
                $pjk = (float) $d['pajak'];
                $iwp = (float) $d['iwp'];
                $pot = (float) $d['potongan'];
                $net = (float) $d['total_amount'];
                $sGp += $gp; $sTj += $tj; $sBruto += $bruto; $sPjk += $pjk; $sIwp += $iwp; $sPot += $pot; $sNet += $net;
            ?>
            <tr>
              <td class="ctr"><?= $i + 1 ?></td>
              <td>
                <strong><?= esc($d['nama']) ?></strong><br>
                <span style="font-size:8pt;">NIP. <?= esc($d['nip']) ?></span>
              </td>
              <td class="ctr"><?= esc($d['golru'] ?: '-') ?></td>
              <td><?= esc($d['jabatan'] ?: '-') ?></td>
              <td class="num"><?= rupiah($gp, false) ?></td>
              <td class="num"><?= rupiah($tj, false) ?></td>
              <td class="num"><?= rupiah($bruto, false) ?></td>
              <td class="num"><?= rupiah($pjk, false) ?></td>
              <td class="num"><?= rupiah($iwp, false) ?></td>
              <td class="num"><?= rupiah($pot, false) ?></td>
              <td class="num"><strong><?= rupiah($net, false) ?></strong></td>
              <td style="font-size:8pt;"><?= ($i + 1) ?>. .............. <?= esc($d['notes'] ?? '') ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr style="font-weight:bold; background:#F8FAFC;">
              <td colspan="4" class="ctr">JUMLAH<?= $printPrep['mode'] === 'per_upt' ? ' (' . esc($grp['label']) . ')' : ' KESELURUHAN' ?></td>
              <td class="num"><?= rupiah($sGp, false) ?></td>
              <td class="num"><?= rupiah($sTj, false) ?></td>
              <td class="num"><?= rupiah($sBruto, false) ?></td>
              <td class="num"><?= rupiah($sPjk, false) ?></td>
              <td class="num"><?= rupiah($sIwp, false) ?></td>
              <td class="num"><?= rupiah($sPot, false) ?></td>
              <td class="num"><?= rupiah($sNet, false) ?></td>
              <td></td>
            </tr>
          </tfoot>
        </table>

        <div style="margin-top:8px; font-size:9.5pt;">
          <strong>Terbilang:</strong> <em># <?= esc(terbilang($sNet)) ?> #</em>
        </div>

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
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</body>
</html>

