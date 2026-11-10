<?php
  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, 'BADAN KEPEGAWAIAN DAERAH PROVINSI KALIMANTAN SELATAN');
  $namaKepala = !empty($reportSetting['nama_kepala']) ? $reportSetting['nama_kepala'] : 'H. DINANSYAH, S.Sos., M.M.';
  $nipKepala  = !empty($reportSetting['nip_kepala']) ? $reportSetting['nip_kepala'] : '19690514 199003 1 005';
  $jabKepala  = !empty($reportSetting['jabatan_kepala']) ? $reportSetting['jabatan_kepala'] : 'Kepala Badan Kepegawaian Daerah';
  $namaBend   = !empty($reportSetting['nama_bendahara']) ? $reportSetting['nama_bendahara'] : 'Hj. SITI MARYAM, S.E., M.Si.';
  $nipBend    = !empty($reportSetting['nip_bendahara']) ? $reportSetting['nip_bendahara'] : '19780415 200212 2 003';
  $jabBend    = !empty($reportSetting['jabatan_bendahara']) ? $reportSetting['jabatan_bendahara'] : 'Analis SDM Aparatur / Pengadministrasi Kepegawaian';

  $totalAktif = (int) ($macro['total_aktif'] ?? 0);
  $totalLaki  = (int) ($macro['total_laki'] ?? 0);
  $totalPerem = (int) ($macro['total_perempuan'] ?? 0);
  $pctLaki    = $totalAktif > 0 ? round(($totalLaki / $totalAktif) * 100, 1) : 0;
  $pctPerem   = $totalAktif > 0 ? round(($totalPerem / $totalAktif) * 100, 1) : 0;

  $pctRek  = $totalAktif > 0 ? round(((int) ($macro['total_rek'] ?? 0) / $totalAktif) * 100, 1) : 0;
  $pctNpwp = $totalAktif > 0 ? round(((int) ($macro['total_npwp'] ?? 0) / $totalAktif) * 100, 1) : 0;
  $pctBpjs = $totalAktif > 0 ? round(((int) ($macro['total_bpjs'] ?? 0) / $totalAktif) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Profil &amp; Demografi Pegawai PPPK-PW - Pemprov Kalsel</title>
  <style>
    @page { size: A4 landscape; margin: 10mm 12mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 8pt; color: #000; margin: 0; padding: 16px; line-height: 1.3; }
    .print-bar { background: #EEF2FF; border: 1px solid #C7D2FE; padding: 10px 16px; margin-bottom: 14px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; }
    .print-btn { background: #1E3A8A; color: #fff; border: none; padding: 8px 18px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 13px; }
    .paper-badge { font-size: 11px; background: #fff; color: #374151; padding: 3px 8px; border-radius: 4px; border: 1px solid #D1D5DB; font-weight: 600; margin-left: 6px; }
    @media print {
      body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; padding: 0; }
      .print-bar { display: none !important; }
      .page-break { page-break-before: always; }
    }
    .doc-title { text-align: center; font-weight: bold; font-size: 11pt; margin: 6px 0 2px; text-transform: uppercase; line-height: 1.3; }
    .doc-sub { text-align: center; font-size: 8.5pt; font-weight: bold; margin-bottom: 12px; color: #374151; }
    
    table.kpi-box { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 8pt; }
    table.kpi-box td { border: 1px solid #000; padding: 6px 10px; vertical-align: top; }
    .kpi-title { font-size: 7pt; text-transform: uppercase; color: #4B5563; font-weight: bold; }
    .kpi-val { font-size: 11pt; font-weight: bold; margin-top: 2px; }

    table.data-grid { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 7.5pt; }
    table.data-grid th, table.data-grid td { border: 1px solid #000; padding: 4px 6px; }
    table.data-grid th { background: #F1F5F9; font-weight: bold; text-align: center; }
    .num { text-align: right; white-space: nowrap; }
    .ctr { text-align: center; }

    .sign-grid { width: 100%; margin-top: 14px; border-collapse: collapse; font-size: 8pt; page-break-inside: avoid; }
    .sign-grid td { width: 50%; text-align: center; vertical-align: top; padding: 4px 18px; }
    .sign-space { height: 48px; }
  </style>
</head>
<body>
  <div class="print-bar">
    <div>
      <strong>Pratinjau Cetak Laporan Profil Demografi Pegawai PPPK-PW</strong> — Pemprov Kalsel
      <span class="paper-badge">Kertas: A4 (Landscape)</span>
    </div>
    <button class="print-btn" onclick="window.print()">Cetak / Simpan PDF (A4)</button>
  </div>

  <?= render_report_kop($kop1, $kop2, $kop3, $reportSetting ?? null) ?>

  <div class="doc-title">
    LAPORAN PROFIL &amp; DEMOGRAFI KEPEGAWAIAN PPPK PARUH WAKTU<br>
    PEMERINTAH PROVINSI KALIMANTAN SELATAN
  </div>
  <div class="doc-sub">
    POSISI DATA S.D. <?= strtoupper(tgl_indo(date('Y-m-d'))) ?>
  </div>

  <!-- Indikator Makro Kepegawaian -->
  <table class="kpi-box">
    <tr>
      <td style="width:25%;">
        <div class="kpi-title">Total Pegawai Aktif Terdaftar</div>
        <div class="kpi-val" style="color:#1E3A8A;"><?= number_format($totalAktif, 0, ',', '.') ?> <span style="font-size:8pt; font-weight:normal;">Orang</span></div>
        <div style="font-size:7pt; color:#4B5563; margin-top:2px;">
          Pensiun: <?= number_format((int) ($macro['total_pensiun'] ?? 0)) ?> | Nonaktif: <?= number_format((int) ($macro['total_nonaktif'] ?? 0)) ?>
        </div>
      </td>
      <td style="width:25%;">
        <div class="kpi-title">Komposisi Jenis Kelamin</div>
        <div class="kpi-val" style="font-size:9.5pt;">
          Laki-laki: <strong><?= number_format($totalLaki, 0, ',', '.') ?></strong> (<?= $pctLaki ?>%)<br>
          Perempuan: <strong><?= number_format($totalPerem, 0, ',', '.') ?></strong> (<?= $pctPerem ?>%)
        </div>
      </td>
      <td style="width:25%;">
        <div class="kpi-title">Kelengkapan Rekening &amp; Pajak</div>
        <div class="kpi-val" style="font-size:9.5pt; color:#059669;">
          Rek. Bank Kalsel: <?= $pctRek ?>%<br>
          <span style="font-size:7.5pt; color:#4B5563; font-weight:normal;">NPWP: <?= $pctNpwp ?>% | BPJS: <?= $pctBpjs ?>%</span>
        </div>
      </td>
      <td style="width:25%;">
        <div class="kpi-title">Beban Belanja Gaji Pokok (1 Bln)</div>
        <div class="kpi-val" style="color:#D97706;"><?= rupiah((float) ($macro['sum_gapok'] ?? 0)) ?></div>
        <div style="font-size:7pt; color:#4B5563; margin-top:2px;">
          APBD: <?= number_format((int) ($macro['total_apbd'] ?? 0)) ?> org | BLUD: <?= number_format((int) ($macro['total_blud'] ?? 0)) ?> org
        </div>
      </td>
    </tr>
  </table>

  <!-- Bagian I: Dua Kolom (Pendidikan & Usia) -->
  <div style="display:flex; gap:14px; margin-bottom:12px;">
    <!-- Sub-tabel Pendidikan -->
    <div style="flex:1;">
      <div style="font-weight:bold; font-size:7.8pt; margin-bottom:4px; text-transform:uppercase;">
        I. Distribusi Jenjang Pendidikan Formal
      </div>
      <table class="data-grid">
        <thead>
          <tr>
            <th style="width:30px;">No</th>
            <th>Tingkat / Jenjang Ijazah</th>
            <th style="width:80px;">Jumlah</th>
            <th style="width:60px;">Persentase</th>
          </tr>
        </thead>
        <tbody>
          <?php $noE = 1; foreach ($eduRows as $er): 
            $pctE = $totalAktif > 0 ? round(($er['total'] / $totalAktif) * 100, 1) : 0;
          ?>
          <tr>
            <td class="ctr"><?= $noE++ ?></td>
            <td><?= esc($er['jenjang']) ?></td>
            <td class="num"><strong><?= number_format($er['total'], 0, ',', '.') ?></strong> orang</td>
            <td class="ctr"><?= $pctE ?>%</td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Sub-tabel Usia -->
    <div style="flex:1;">
      <div style="font-weight:bold; font-size:7.8pt; margin-bottom:4px; text-transform:uppercase;">
        II. Distribusi Kelompok Usia Pegawai
      </div>
      <table class="data-grid">
        <thead>
          <tr>
            <th style="width:30px;">No</th>
            <th>Rentang Kelompok Usia</th>
            <th style="width:80px;">Jumlah</th>
            <th style="width:60px;">Persentase</th>
          </tr>
        </thead>
        <tbody>
          <?php $noA = 1; foreach ($ageRows as $ar): 
            $pctA = $totalAktif > 0 ? round(($ar['total'] / $totalAktif) * 100, 1) : 0;
          ?>
          <tr>
            <td class="ctr"><?= $noA++ ?></td>
            <td><?= esc($ar['kelompok_usia']) ?></td>
            <td class="num"><strong><?= number_format($ar['total'], 0, ',', '.') ?></strong> orang</td>
            <td class="ctr"><?= $pctA ?>%</td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Bagian II: Rekapitulasi Demografi per SKPD -->
  <div style="font-weight:bold; font-size:7.8pt; margin-bottom:4px; text-transform:uppercase;">
    III. Rekapitulasi Demografi Pegawai PPPK-PW per Satuan Kerja Perangkat Daerah (SKPD)
  </div>
  <table class="data-grid">
    <thead>
      <tr>
        <th rowspan="2" style="width:25px;">No</th>
        <th rowspan="2">Nama Satuan Kerja Perangkat Daerah (SKPD)</th>
        <th rowspan="2" style="width:50px;">Total SDM</th>
        <th colspan="2" style="width:80px;">Jenis Kelamin</th>
        <th colspan="4" style="width:140px;">Jenjang Pendidikan</th>
        <th colspan="3" style="width:110px;">Administrasi</th>
        <th rowspan="2" style="width:110px;">Beban Gaji Pokok (Rp)</th>
        <th rowspan="2" style="width:110px;">Estimasi Netto (Rp)</th>
      </tr>
      <tr>
        <th style="width:40px;">L</th>
        <th style="width:40px;">P</th>
        <th style="width:35px;">S1</th>
        <th style="width:35px;">D3</th>
        <th style="width:35px;">SMA</th>
        <th style="width:35px;">Lain</th>
        <th style="width:36px;">Bank</th>
        <th style="width:36px;">NPWP</th>
        <th style="width:36px;">BPJS</th>
      </tr>
    </thead>
    <tbody>
      <?php 
        $noS = 1;
        $totAllSDM  = 0;
        $totAllL    = 0;
        $totAllP    = 0;
        $totAllS1   = 0;
        $totAllD3   = 0;
        $totAllSMA  = 0;
        $totAllLain = 0;
        $totAllRek  = 0;
        $totAllNpwp = 0;
        $totAllBpjs = 0;
        $totAllGapok= 0;
        $totAllNetto= 0;

        foreach ($skpdRows as $sr):
          $totAllSDM  += (int) $sr['total_pegawai'];
          $totAllL    += (int) $sr['laki'];
          $totAllP    += (int) $sr['perempuan'];
          $totAllS1   += (int) $sr['s1'];
          $totAllD3   += (int) $sr['d3'];
          $totAllSMA  += (int) $sr['sma'];
          $totAllLain += (int) $sr['lain'];
          $totAllRek  += (int) $sr['rek_ok'];
          $totAllNpwp += (int) $sr['npwp_ok'];
          $totAllBpjs += (int) $sr['bpjs_ok'];
          $totAllGapok+= (float) $sr['total_gapok'];
          $totAllNetto+= (float) $sr['total_netto'];
      ?>
      <tr>
        <td class="ctr"><?= $noS++ ?></td>
        <td>
          <strong><?= esc($sr['nama_skpd']) ?></strong>
          <span style="color:#6B7280; font-size:6.8pt;">(<?= esc($sr['kode_skpd'] ?: '-') ?> &bull; <?= esc($sr['sumber_dana'] ?? 'APBD') ?>)</span>
        </td>
        <td class="ctr"><strong><?= number_format((int) $sr['total_pegawai']) ?></strong></td>
        <td class="ctr"><?= number_format((int) $sr['laki']) ?></td>
        <td class="ctr"><?= number_format((int) $sr['perempuan']) ?></td>
        <td class="ctr"><?= number_format((int) $sr['s1']) ?></td>
        <td class="ctr"><?= number_format((int) $sr['d3']) ?></td>
        <td class="ctr"><?= number_format((int) $sr['sma']) ?></td>
        <td class="ctr"><?= number_format((int) $sr['lain']) ?></td>
        <td class="ctr"><?= number_format((int) $sr['rek_ok']) ?></td>
        <td class="ctr"><?= number_format((int) $sr['npwp_ok']) ?></td>
        <td class="ctr"><?= number_format((int) $sr['bpjs_ok']) ?></td>
        <td class="num"><?= rupiah((float) $sr['total_gapok']) ?></td>
        <td class="num"><?= rupiah((float) $sr['total_netto']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr style="background:#F1F5F9; font-weight:bold;">
        <td colspan="2" class="ctr">TOTAL KESELURUHAN</td>
        <td class="ctr"><?= number_format($totAllSDM) ?></td>
        <td class="ctr"><?= number_format($totAllL) ?></td>
        <td class="ctr"><?= number_format($totAllP) ?></td>
        <td class="ctr"><?= number_format($totAllS1) ?></td>
        <td class="ctr"><?= number_format($totAllD3) ?></td>
        <td class="ctr"><?= number_format($totAllSMA) ?></td>
        <td class="ctr"><?= number_format($totAllLain) ?></td>
        <td class="ctr"><?= number_format($totAllRek) ?></td>
        <td class="ctr"><?= number_format($totAllNpwp) ?></td>
        <td class="ctr"><?= number_format($totAllBpjs) ?></td>
        <td class="num"><?= rupiah($totAllGapok) ?></td>
        <td class="num"><?= rupiah($totAllNetto) ?></td>
      </tr>
    </tfoot>
  </table>

  <!-- Tanda Tangan Resmi -->
  <table class="sign-grid">
    <tr>
      <td>
        Mengetahui / Memeriksa,<br>
        <strong><?= esc($jabBend) ?></strong>
        <div class="sign-space"></div>
        <strong><u><?= esc($namaBend) ?></u></strong><br>
        NIP. <?= esc($nipBend) ?>
      </td>
      <td>
        Banjarbaru, <?= tgl_indo(date('Y-m-d')) ?><br>
        <strong><?= esc($jabKepala) ?></strong>
        <div class="sign-space"></div>
        <strong><u><?= esc($namaKepala) ?></u></strong><br>
        NIP. <?= esc($nipKepala) ?>
      </td>
    </tr>
  </table>
</body>
</html>
