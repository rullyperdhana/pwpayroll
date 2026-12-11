<?php
  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, $header['nama_skpd'] ?? '');
  $namaKepala   = $reportSetting['nama_kepala'] ?? '-';
  $nipKepala    = $reportSetting['nip_kepala'] ?? '-';
  $jabKepala    = $reportSetting['jabatan_kepala'] ?: 'Pengguna Anggaran / Kepala SKPD';
  $namaBend     = $reportSetting['nama_bendahara'] ?? '-';
  $nipBend      = $reportSetting['nip_bendahara'] ?? '-';
  $jabBend      = $reportSetting['jabatan_bendahara'] ?: 'Bendahara Pengeluaran';
  $periodeLabel = $header['periode_label'] ?? ('TA ' . (int) $header['year']);
  $printPrep    = prepare_print_daftar_groups($details ?? []);
  $printGroups  = $printPrep['groups'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Gaji Susulan PPPK-PW - <?= esc($header['nama_skpd']) ?> - <?= esc($periodeLabel) ?></title>
  <style>
    @page { size: A4 landscape; margin: 10mm 12mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 10pt; color: #000; margin: 0; padding: 18px; }
    .print-bar { background: #EEF2FF; border: 1px solid #C7D2FE; padding: 10px 16px; margin-bottom: 16px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
    .print-btn { background: #4F46E5; color: #fff; border: none; padding: 8px 18px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 13px; }
    .paper-badge { font-size: 11px; background: #fff; color: #374151; padding: 3px 8px; border-radius: 4px; border: 1px solid #D1D5DB; font-weight: 600; margin-left: 6px; }
    @media print {
      body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; padding: 0; }
      .print-bar { display: none !important; }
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
  <div class="print-bar">
    <div>
      <strong>Pratinjau Cetak Daftar Gaji Susulan</strong> — <?= esc($header['nama_skpd']) ?>
      <span class="paper-badge">Kertas: A4 (Landscape)</span>
    </div>
    <button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF (A4 Landscape)</button>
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
          DAFTAR PEMBAYARAN GAJI SUSULAN PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA PARUH WAKTU (PPPK-PW)<br>
          PERIODE SUSULAN <?= strtoupper(esc($periodeLabel)) ?> — TAHUN ANGGARAN <?= (int) $header['year'] ?>
        </div>

        <table class="meta-table">
          <tr>
            <td style="width:140px;"><strong>Kegiatan</strong></td>
            <td style="width:10px;">:</td>
            <td><?= esc($header['kode_giat']) ?> — <?= esc($header['nama_giat']) ?></td>
            <td style="width:140px;"><strong>Tanggal Bayar</strong></td>
            <td style="width:10px;">:</td>
            <td style="width:190px;"><?= tgl_indo($header['payment_date']) ?></td>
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
          <?php if (! empty($header['dasar_pembayaran'])): ?>
          <tr>
            <td><strong>Dasar Pembayaran</strong></td>
            <td>:</td>
            <td colspan="4"><?= esc($header['dasar_pembayaran']) ?></td>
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
              <th>Periode Susulan</th>
              <th>Gaji Pokok (Rp)</th>
              <th>Pajak (Rp)</th>
              <th>IWP / BPJS (Rp)</th>
              <th>Potongan Lain (Rp)</th>
              <th>Jumlah Bersih Diterima (Rp)</th>
              <th style="width:95px;">Tanda Tangan / Ket</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $sGp = 0; $sPjk = 0; $sIwp = 0; $sPot = 0; $sNet = 0;
              foreach ($grpRows as $i => $d):
                $gp  = (float) ($d['gaji_pokok'] ?? 0);
                $pjk = (float) ($d['pajak'] ?? 0);
                $iwp = (float) ($d['iwp'] ?? 0);
                $pot = (float) ($d['potongan'] ?? 0);
                $net = (float) ($d['total_amount'] ?? 0);
                $sGp += $gp; $sPjk += $pjk; $sIwp += $iwp; $sPot += $pot; $sNet += $net;
            ?>
            <tr>
              <td class="ctr"><?= $i + 1 ?></td>
              <td>
                <strong><?= esc($d['nama']) ?></strong><br>
                <span style="font-size:8pt;">NIP. <?= esc($d['nip']) ?></span>
              </td>
              <td class="ctr"><?= esc($d['golru'] ?: '-') ?></td>
              <td><?= esc($d['jabatan'] ?: '-') ?></td>
              <td class="ctr" style="white-space:nowrap;"><?= bulan_indo((int) $d['periode_month']) ?> <?= (int) $d['periode_year'] ?></td>
              <td class="num"><?= rupiah($gp, false) ?></td>
              <td class="num"><?= rupiah($pjk, false) ?></td>
              <td class="num"><?= rupiah($iwp, false) ?></td>
              <td class="num"><?= rupiah($pot, false) ?></td>
              <td class="num"><strong><?= rupiah($net, false) ?></strong></td>
              <td style="font-size:8pt;"><?= ($i + 1) ?>. .............. <?= esc($d['keterangan'] ?? '') ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr style="font-weight:bold; background:#F8FAFC;">
              <td colspan="5" class="ctr">JUMLAH<?= $printPrep['mode'] === 'per_upt' ? ' (' . esc($grp['label']) . ')' : ' KESELURUHAN' ?></td>
              <td class="num"><?= rupiah($sGp, false) ?></td>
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
