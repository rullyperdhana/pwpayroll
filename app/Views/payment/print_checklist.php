<?php
  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, $header['nama_skpd'] ?? '');
  $namaKepala    = $header['nama_kepala'] ?: ($reportSetting['nama_kepala'] ?? '-');
  $nipKepala     = $header['nip_kepala'] ?: ($reportSetting['nip_kepala'] ?? '-');
  $pangkatKepala = $reportSetting['pangkat_kepala'] ?? '';
  $jabKepala     = $header['jabatan_kepala'] ?: ($reportSetting['jabatan_kepala'] ?: 'Pengguna Anggaran / Kepala SKPD');

  $namaBend      = $header['nama_bendahara'] ?: ($reportSetting['nama_bendahara'] ?? '-');
  $nipBend       = $header['nip_bendahara'] ?: ($reportSetting['nip_bendahara'] ?? '-');
  $pangkatBend   = $reportSetting['pangkat_bendahara'] ?? '';
  $jabBend       = $header['jabatan_bendahara'] ?: ($reportSetting['jabatan_bendahara'] ?: 'Bendahara Pengeluaran');

  $namaPptk      = $header['nama_pptk'] ?: '-';
  $nipPptk       = $header['nip_pptk'] ?: '-';

  $paymentType   = $payment_type ?? 'gaji';
  $typeLabel     = match ($paymentType) {
      'thr'    => 'Tunjangan Hari Raya (THR) Keagamaan',
      'gaji13' => 'Gaji Ke-13',
      default  => 'Gaji Bulanan',
  };
  $backUrl       = match ($paymentType) {
      'thr'    => site_url('thr/detail/' . $header['id']),
      'gaji13' => site_url('gaji13/detail/' . $header['id']),
      default  => site_url('payment/detail/' . $header['id']),
  };
  $periodTitle   = isset($header['month']) && (int) $header['month'] > 0
      ? ('BULAN ' . strtoupper(bulan_indo((int) $header['month'])))
      : strtoupper($typeLabel);

  $totBruto = $summary['totGp'] ?? $header['total_amount'];
  $totPot   = $summary['totPot'] ?? 0;
  $totNet   = (float) $header['total_amount'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ceklist Berkas Usulan Pembayaran <?= esc($typeLabel) ?> - <?= esc($header['nama_skpd']) ?> - <?= (int) $header['year'] ?></title>
  <style>
    @page {
      size: A4 portrait;
      margin: 10mm 14mm 12mm 14mm;
    }
    *, *::before, *::after {
      box-sizing: border-box;
    }
    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 8.5pt;
      color: #000;
      background: #fff;
      margin: 0;
      padding: 16px 20px;
      line-height: 1.3;
    }
    .print-bar {
      background: #EEF2FF;
      border: 1px solid #C7D2FE;
      padding: 10px 16px;
      margin-bottom: 14px;
      border-radius: 8px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      font-size: 11px;
    }
    .print-btn {
      background: #4F46E5;
      color: #fff;
      border: none;
      padding: 7px 16px;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      font-size: 12px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .btn-action {
      background: #fff;
      color: #374151;
      border: 1px solid #D1D5DB;
      padding: 6px 12px;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
      font-size: 11px;
    }
    .btn-action:hover {
      background: #F3F4F6;
    }
    .paper-badge {
      font-size: 10.5px;
      background: #fff;
      color: #374151;
      padding: 3px 8px;
      border-radius: 4px;
      border: 1px solid #D1D5DB;
      font-weight: 600;
    }
    .status-draft-badge {
      background: #FEE2E2;
      color: #991B1B;
      border: 1px solid #F87171;
      padding: 3px 9px;
      border-radius: 6px;
      font-weight: bold;
      font-size: 10.5px;
    }
    .status-ok-badge {
      background: #DCFCE7;
      color: #166534;
      border: 1px solid #86EFAC;
      padding: 3px 9px;
      border-radius: 6px;
      font-weight: bold;
      font-size: 10.5px;
    }
    @media print {
      body {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        padding: 0 !important;
      }
      .print-bar { display: none !important; }
      .watermark-draft {
        position: fixed !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) rotate(-25deg) !important;
        color: rgba(200, 30, 30, 0.12) !important;
        border-color: rgba(200, 30, 30, 0.18) !important;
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
      font-size: 80pt;
      font-weight: 900;
      color: rgba(220, 38, 38, 0.12);
      border: 8px dashed rgba(220, 38, 38, 0.18);
      padding: 14px 50px;
      border-radius: 18px;
      letter-spacing: 18px;
      text-transform: uppercase;
      pointer-events: none;
      z-index: 99999;
      user-select: none;
      white-space: nowrap;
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
    .doc-header {
      text-align: center;
      margin: 6px 0 10px;
    }
    .doc-title {
      font-size: 11pt;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      text-decoration: underline;
    }
    .doc-sub {
      font-size: 9.5pt;
      font-weight: bold;
      text-transform: uppercase;
      margin-top: 2px;
    }
    .doc-period {
      font-size: 8.5pt;
      color: #222;
      margin-top: 1px;
    }

    /* Meta Table */
    .meta-card {
      border: 1px solid #000;
      margin-bottom: 9px;
      font-size: 8pt;
      background: #FAFBFD;
    }
    .meta-table {
      width: 100%;
      border-collapse: collapse;
    }
    .meta-table td {
      padding: 3px 6px;
      vertical-align: top;
    }
    .meta-table tr + tr td {
      border-top: 1px dotted #ccc;
    }

    /* Checklist Table */
    table.checklist-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 7.9pt;
      margin-bottom: 8px;
    }
    table.checklist-table th,
    table.checklist-table td {
      border: 1px solid #000;
      padding: 3.5px 5px;
      vertical-align: middle;
    }
    table.checklist-table th {
      background: #E2E8F0;
      text-align: center;
      font-weight: bold;
      font-size: 8pt;
      line-height: 1.2;
    }
    table.checklist-table tr.group-header td {
      background: #F1F5F9;
      font-weight: bold;
      font-size: 8pt;
      text-transform: uppercase;
      padding: 4px 6px;
    }
    .ctr { text-align: center; }
    .col-ada { width: 55px; text-align: center; }
    .col-sesuai { width: 62px; text-align: center; }
    .col-ket { width: 155px; font-size: 7.6pt; color: #222; }

    /* Custom Checkbox */
    .cb-cell {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      user-select: none;
    }
    .cb-cell input[type="checkbox"] {
      width: 13px;
      height: 13px;
      margin: 0;
      cursor: pointer;
      accent-color: #059669;
    }

    /* Verification Box */
    .verif-box {
      border: 1.5px solid #000;
      background: #F8FAFC;
      padding: 7px 10px;
      font-size: 8pt;
      margin-bottom: 9px;
    }
    .verif-title {
      font-weight: bold;
      text-transform: uppercase;
      margin-bottom: 4px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .verif-options {
      display: flex;
      gap: 24px;
      margin-bottom: 4px;
    }
    .verif-label {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      cursor: pointer;
      font-size: 8pt;
    }
    .verif-notes {
      font-size: 7.8pt;
      color: #333;
      margin-top: 3px;
    }
    .line-dot {
      border-bottom: 1px dotted #666;
      height: 14px;
      margin-top: 1px;
    }

    /* Signature Grid */
    .sign-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 8pt;
      text-align: center;
      page-break-inside: avoid;
    }
    .sign-table td {
      width: 33.33%;
      vertical-align: top;
      padding: 0 8px;
    }
    .sign-space {
      height: 42px;
    }
    .sign-name {
      font-weight: bold;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <?= print_draft_watermark($header['workflow_status'] ?? 'draft') ?>

  <div class="print-bar">
    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
      <a href="<?= $backUrl ?>" class="btn-action" style="text-decoration:none;">
        ← Kembali ke Rincian
      </a>
      <strong>Lembar Ceklist Kelengkapan Berkas</strong> — <?= esc($header['nama_skpd']) ?> (<?= esc($header['sumber_dana'] ?? 'APBD') ?>)
      <span class="paper-badge">Kertas: A4 (Portrait)</span>
      <?php if (is_draft_status($header['workflow_status'] ?? null)): ?>
        <span class="status-draft-badge">⚠️ DRAF</span>
      <?php else: ?>
        <span class="status-ok-badge">✓ <?= workflow_label($header['workflow_status']) ?></span>
      <?php endif; ?>
    </div>
    <div style="display:flex; align-items:center; gap:8px;">
      <button type="button" class="btn-action" onclick="checkAll(true)">✓ Centang Semua</button>
      <button type="button" class="btn-action" onclick="checkAll(false)">✕ Kosongkan</button>
      <button type="button" class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF (A4)</button>
    </div>
  </div>

  <!-- Kop Surat Resmi Pemerintah Provinsi Kalimantan Selatan -->
  <?= render_report_kop($kop1, $kop2, $kop3, $reportSetting ?? null) ?>

  <div class="doc-header">
    <div class="doc-title">LEMBAR KENDALI &amp; CEKLIST KELENGKAPAN BERKAS USULAN PEMBAYARAN</div>
    <div class="doc-sub">PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA PARUH WAKTU (PPPK-PW)</div>
    <div class="doc-period">
      TAHUN ANGGARAN <?= (int) $header['year'] ?> · <?= esc($periodTitle) ?> · SUMBER DANA: <?= esc($header['sumber_dana'] ?? 'APBD') ?>
    </div>
  </div>

  <?= print_draft_stamp($header['workflow_status'] ?? 'draft') ?>

  <!-- Metadata Pengajuan Box -->
  <div class="meta-card">
    <table class="meta-table">
      <tr>
        <td style="width:115px; font-weight:bold;">SKPD / Dinas</td>
        <td style="width:8px;">:</td>
        <td style="font-weight:bold;"><?= esc($header['nama_skpd']) ?> (Sumber Dana: <strong><?= esc($header['sumber_dana'] ?? 'APBD') ?></strong>)</td>
        <td style="width:125px; font-weight:bold;">Nomor / ID Usulan</td>
        <td style="width:8px;">:</td>
        <td><code>#<?= strtoupper($paymentType) ?>-<?= str_pad((string) $header['id'], 5, '0', STR_PAD_LEFT) ?></code></td>
      </tr>
      <tr>
        <td style="font-weight:bold;">Kegiatan</td>
        <td>:</td>
        <td><?= esc($header['kode_giat']) ?> — <?= esc($header['nama_giat']) ?></td>
        <td style="font-weight:bold;">Tanggal Pengusulan</td>
        <td>:</td>
        <td><?= tgl_indo($header['payment_date']) ?></td>
      </tr>
      <tr>
        <td style="font-weight:bold;">Sub-Kegiatan</td>
        <td>:</td>
        <td><?= esc($header['kode_sub_giat']) ?> — <?= esc($header['nama_sub_giat']) ?></td>
        <td style="font-weight:bold;">Jumlah Penerima</td>
        <td>:</td>
        <td><strong><?= (int) $header['total_employees'] ?> Orang</strong> (Pegawai Aktif)</td>
      </tr>
      <tr>
        <td style="font-weight:bold;">Akun Belanja (BAS)</td>
        <td>:</td>
        <td>5.1.02.02.01.xxxx (Belanja Jasa Tenaga Pegawai PPPK-PW)</td>
        <td style="font-weight:bold;">Nilai Dimohonkan</td>
        <td>:</td>
        <td><strong><?= rupiah($totNet) ?></strong></td>
      </tr>
      <?php if (! empty($budget) && $budget['pagu'] > 0): ?>
      <tr>
        <td style="font-weight:bold;">Kontrol Pagu RKA</td>
        <td>:</td>
        <td colspan="4">
          Pagu DPA: <strong><?= rupiah($budget['pagu']) ?></strong> ·
          Realisasi Komparasi: <strong><?= rupiah($budget['realisasi']) ?></strong> (<?= esc($budget['persen'] ?? 0) ?>%) ·
          Sisa Pagu Tersedia: <strong style="color:#059669;"><?= rupiah($budget['sisa']) ?></strong>
        </td>
      </tr>
      <?php endif; ?>
    </table>
  </div>

  <!-- Checklist Table -->
  <table class="checklist-table">
    <thead>
      <tr>
        <th style="width:26px;">No</th>
        <th>Uraian Dokumen Persyaratan &amp; Kelengkapan Usulan</th>
        <th class="col-ada">Ada<br><span style="font-size:6.8pt; font-weight:normal;">[✓]</span></th>
        <th class="col-sesuai">Sesuai<br><span style="font-size:6.8pt; font-weight:normal;">[✓]</span></th>
        <th class="col-ket">Catatan / Identitas Dokumen</th>
      </tr>
    </thead>
    <tbody>
      <!-- Kelompok I -->
      <tr class="group-header">
        <td class="ctr">I</td>
        <td colspan="4">DOKUMEN UTAMA PERTANGGUNGJAWABAN PENGAJUAN (SPJ)</td>
      </tr>
      <tr>
        <td class="ctr">1</td>
        <td>
          <strong>Surat Pengantar Usulan Pembayaran Gaji SKPD</strong><br>
          <span style="color:#444;">Ditandatangani oleh Pengguna Anggaran (PA/KPA) ditujukan kepada BPKAD</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">Asli, bertanggal &amp; cap resmi</td>
      </tr>
      <tr>
        <td class="ctr">2</td>
        <td>
          <strong>Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)</strong><br>
          <span style="color:#444;">Bermaterai cukup (Rp 10.000) ditandatangani Pengguna Anggaran / Kepala SKPD</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">Nomor: 900/SPTJM-PW/<?= (int) $header['id'] ?>/<?= (int) $header['year'] ?></td>
      </tr>
      <tr>
        <td class="ctr">3</td>
        <td>
          <strong>Daftar Pembayaran Gaji PPPK-PW (Rincian per Pegawai)</strong><br>
          <span style="color:#444;">Memuat rincian NIP, nama, jabatan, golongan, gaji pokok, potongan, dan nominal bersih</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket"><?= (int) $header['total_employees'] ?> jiwa / <?= rupiah($totNet) ?></td>
      </tr>
      <tr>
        <td class="ctr">4</td>
        <td>
          <strong>Rekapitulasi Pembayaran Gaji (Lembar Kulit Gaji)</strong><br>
          <span style="color:#444;">Ringkasan pembebanan anggaran per golongan ruang, jabatan, dan unit kerja</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">Ditandatangani Bendahara &amp; PA</td>
      </tr>
      <tr>
        <td class="ctr">5</td>
        <td>
          <strong>Kwitansi Pembayaran / Tanda Terima Belanja Pegawai</strong><br>
          <span style="color:#444;">Dokumen tanda bukti penerimaan pembayaran honorarium / belanja jasa pegawai</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">Sebesar <?= rupiah($totNet) ?></td>
      </tr>

      <!-- Kelompok II -->
      <tr class="group-header">
        <td class="ctr">II</td>
        <td colspan="4">DOKUMEN PENYALURAN REKENING BANK &amp; DAFTAR NOMINATIF</td>
      </tr>
      <tr>
        <td class="ctr">6</td>
        <td>
          <strong>Daftar Nominatif Penerima &amp; Nomor Rekening Bank Kalsel</strong><br>
          <span style="color:#444;">Memastikan rekening pegawai berstatus aktif dan sesuai nama penerima yang sah</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">Rekening Bank Kalsel terverifikasi</td>
      </tr>
      <tr>
        <td class="ctr">7</td>
        <td>
          <strong>File / Berkas Pengantar Batch CMS Payroll Bank Kalsel</strong><br>
          <span style="color:#444;">Format data transfer elektronik terenkripsi siap upload pada Corporate Internet Banking</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">Format CMS Payroll Bank Kalsel</td>
      </tr>

      <!-- Kelompok III -->
      <tr class="group-header">
        <td class="ctr">III</td>
        <td colspan="4">DOKUMEN KEPATUHAN IURAN JAMINAN SOSIAL &amp; PAJAK</td>
      </tr>
      <tr>
        <td class="ctr">8</td>
        <td>
          <strong>Rekapitulasi Iuran BPJS Kesehatan (IWP 1% &amp; BPJS 4%)</strong><br>
          <span style="color:#444;">Rincian potongan 1% gaji pekerja dan 4% alokasi premi pemberi kerja Pemda</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">Sesuai data Rekon IWP BPJS</td>
      </tr>
      <tr>
        <td class="ctr">9</td>
        <td>
          <strong>Rekapitulasi Iuran JKK (0,24%) &amp; JKM (0,72%) Ketenagakerjaan</strong><br>
          <span style="color:#444;">Perhitungan premi jaminan kecelakaan kerja &amp; jaminan kematian pemda</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">Terhitung sesuai pagu PPKD</td>
      </tr>
      <tr>
        <td class="ctr">10</td>
        <td>
          <strong>Rekapitulasi Pemotongan Pajak PPh Pasal 21 (TER PP 58/2023)</strong><br>
          <span style="color:#444;">Daftar pemotongan PPh 21 berdasarkan skema Tarif Efektif Rata-Rata bulanan</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">Nihil / Sesuai PTKP &amp; TER</td>
      </tr>

      <!-- Kelompok IV -->
      <tr class="group-header">
        <td class="ctr">IV</td>
        <td colspan="4">DOKUMEN KEABSAHAN PEGAWAI &amp; PENGENDALIAN MUTASI / PENSIUN</td>
      </tr>
      <tr>
        <td class="ctr">11</td>
        <td>
          <strong>Surat Keputusan (SK) Pengangkatan / Perjanjian Kerja PPPK-PW</strong><br>
          <span style="color:#444;">Surat Perjanjian Kerja yang sah dan masih berlaku di lingkungan Pemprov Kalsel</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">SK Perjanjian Kerja aktif</td>
      </tr>
      <tr>
        <td class="ctr">12</td>
        <td>
          <strong>Surat Pernyataan Melaksanakan Tugas (SPMT) / Rekap Kehadiran</strong><br>
          <span style="color:#444;">Rekapitulasi daftar hadir / presensi kerja bulan berkenaan dari atasan langsung</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">Diverifikasi Kasubag Kepegawaian</td>
      </tr>
      <tr>
        <td class="ctr">13</td>
        <td>
          <strong>Verifikasi Batas Usia Pensiun (BUP) &amp; Berkas SK Pensiun</strong><br>
          <span style="color:#444;">Pengendalian pensiun: pegawai yang mencapai BUP dipastikan telah dinonaktifkan</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">Terkunci otomatis dari daftar gaji</td>
      </tr>
      <tr>
        <td class="ctr">14</td>
        <td>
          <strong>Surat Keterangan Perubahan Status / Mutasi Antar Unit Kerja</strong><br>
          <span style="color:#444;">Surat mutasi unit kerja / pelepasan tugas bagi pegawai yang berpindah satker</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">Sesuai riwayat mutasi pegawai</td>
      </tr>

      <!-- Kelompok V -->
      <tr class="group-header">
        <td class="ctr">V</td>
        <td colspan="4">DOKUMEN KETERSEDIAAN PAGU ANGGARAN DPA</td>
      </tr>
      <tr>
        <td class="ctr">15</td>
        <td>
          <strong>Lembar Kontrol Ketersediaan Pagu Anggaran Kas DPA-SKPD</strong><br>
          <span style="color:#444;">Validasi Budget Guard memastikan sisa pagu mencukupi dan tidak melampaui alokasi</span>
        </td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-ada" checked></td>
        <td class="ctr cb-cell"><input type="checkbox" class="chk-item chk-sesuai" checked></td>
        <td class="col-ket">Status Budget Guard: Lolos</td>
      </tr>
    </tbody>
  </table>

  <!-- Kotak Kesimpulan Hasil Verifikasi -->
  <div class="verif-box">
    <div class="verif-title">
      <span>KESIMPULAN PENELITIAN &amp; VERIFIKASI DOKUMEN:</span>
      <span style="font-size:7.5pt; font-weight:normal; color:#444;">Tanggal Verifikasi: <?= date('d/m/Y') ?></span>
    </div>
    <div class="verif-options">
      <label class="verif-label">
        <input type="checkbox" id="res_ok" checked onclick="toggleVerif('ok')">
        <strong>[ ✓ ] LENGKAP &amp; MEMENUHI SYARAT</strong> (Dapat diproses penerbitan SPP-LS / SPM / SP2D)
      </label>
      <label class="verif-label">
        <input type="checkbox" id="res_reject" onclick="toggleVerif('reject')">
        <strong>[   ] TIDAK LENGKAP / PERLU PERBAIKAN</strong> (Dikembalikan ke SKPD untuk dilengkapi)
      </label>
    </div>
    <div class="verif-notes">
      <strong>Catatan Khusus Tim Verifikator:</strong>
      <div class="line-dot"></div>
    </div>
  </div>

  <!-- Format Tanda Tangan Resmi (3 Pihak) -->
  <table class="sign-table">
    <tr>
      <td>
        <div>Diteliti &amp; Disiapkan oleh:</div>
        <div style="font-weight:bold;">Operator / Pembuat Daftar Gaji</div>
        <div class="sign-space"></div>
        <div class="sign-name"><?= esc($header['nama_pptk'] ?: ($reportSetting['nama_bendahara'] ? 'Operator SKPD' : 'Operator Keuangan')) ?></div>
        <div>NIP. <?= esc($header['nip_pptk'] ?: '................................................') ?></div>
      </td>
      <td>
        <div>Diverifikasi &amp; Diperiksa oleh:</div>
        <div style="font-weight:bold;">PPK-SKPD / Verifikator Keuangan</div>
        <div class="sign-space"></div>
        <div class="sign-name">.........................................................</div>
        <div>NIP. .....................................................</div>
      </td>
      <td>
        <div>Menyetujui / Mengetahui:</div>
        <div style="font-weight:bold;"><?= esc($jabBend) ?></div>
        <div class="sign-space"></div>
        <div class="sign-name"><?= esc($namaBend) ?></div>
        <div>NIP. <?= esc($nipBend) ?></div>
      </td>
    </tr>
  </table>

  <script>
    function checkAll(val) {
      document.querySelectorAll('.chk-item').forEach(function(el) {
        el.checked = val;
      });
    }

    function toggleVerif(type) {
      var ok = document.getElementById('res_ok');
      var rj = document.getElementById('res_reject');
      if (type === 'ok') {
        if (ok.checked) rj.checked = false;
      } else {
        if (rj.checked) ok.checked = false;
      }
    }
  </script>
</body>
</html>
