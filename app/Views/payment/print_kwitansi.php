<?php
  $namaKepala = $header['nama_kepala'] ?: ($reportSetting['nama_kepala'] ?? '-');
  $nipKepala  = $header['nip_kepala'] ?: ($reportSetting['nip_kepala'] ?? '-');
  $rawJabKpl  = trim((string) ($header['jabatan_kepala'] ?: ($reportSetting['jabatan_kepala'] ?? '')));
  $jabKepala  = ($rawJabKpl === '' || stripos($rawJabKpl, 'Kepala') !== false || stripos($rawJabKpl, 'Pengguna Anggaran') !== false)
      ? 'Pengguna Anggaran/ Kuasa Pengguna Anggaran'
      : $rawJabKpl;

  $namaBend   = $header['nama_bendahara'] ?: ($reportSetting['nama_bendahara'] ?? '-');
  $nipBend    = $header['nip_bendahara'] ?: ($reportSetting['nip_bendahara'] ?? '-');
  $jabBend    = $header['jabatan_bendahara'] ?: ($reportSetting['jabatan_bendahara'] ?: 'Bendahara Pengeluaran');

  $namaPptk   = $header['nama_pptk'] ?: '-';
  $nipPptk    = $header['nip_pptk'] ?: '-';

  // Penentuan Penerima Kwitansi (Default ke pegawai pertama apabila di database masih berisi Bendahara Pengeluaran / kosong)
  $firstEmp    = $details[0] ?? [];
  $rawPenerima = trim((string) ($header['nama_penerima'] ?? ''));
  $rawJabPen   = trim((string) ($header['jabatan_penerima'] ?? ''));

  if (
      $rawPenerima === ''
      || strcasecmp($rawPenerima, 'Bendahara Pengeluaran') === 0
      || ($namaBend !== '-' && strcasecmp($rawPenerima, (string) $namaBend) === 0)
  ) {
      $namaPenerima = $firstEmp['nama'] ?? ($rawPenerima ?: '-');
      $jabPenerima  = $firstEmp['jabatan'] ?? 'Penata Layanan Operasional';
  } else {
      $namaPenerima = $rawPenerima;
      $jabPenerima  = ($rawJabPen !== '' && strcasecmp($rawJabPen, 'Bendahara Pengeluaran') !== 0)
          ? $rawJabPen
          : ($firstEmp['jabatan'] ?? $rawJabPen ?: 'Penata Layanan Operasional');
  }

  // Ringkasan Komponen Gaji & Rekap per Jabatan
  $s        = $summary ?? [];
  $totGp    = (float) ($s['tot_gp'] ?? 0);
  $totTj    = (float) ($s['tot_tj'] ?? 0);
  $totBruto = (float) ($s['tot_bruto'] ?? ($totGp + $totTj));
  $totPjk   = (float) ($s['tot_pajak'] ?? 0);
  $totIwp   = (float) ($s['tot_iwp'] ?? 0);
  $totPot   = (float) ($s['tot_pot'] ?? 0);
  $totNet   = (float) ($s['tot_net'] ?? ($header['total_amount'] ?? 0));
  $rekapJab = $s['rekapJabatan'] ?? [];

  if ($totBruto <= 0 && ! empty($details)) {
      $totBruto = 0; $totPjk = 0; $totIwp = 0; $totPot = 0; $totNet = 0;
      foreach ($details as $d) {
          $totBruto += (float) $d['gaji_pokok'] + (float) $d['tunjangan'];
          $totPjk   += (float) $d['pajak'];
          $totIwp   += (float) $d['iwp'];
          $totPot   += (float) $d['potongan'];
          $totNet   += (float) $d['total_amount'];
      }
  }

  $banyaknyaUang = $totBruto > 0
      ? trim(preg_replace('/\s+/', ' ', terbilang_kata($totBruto)))
      : 'Nol';

  $defaultUraian = 'Honorarium Paruh Waktu ub. ' . bulan_indo((int) $header['month']) . ' ' . (int) $header['year'];
  $uraian        = ! empty($header['notes']) ? $header['notes'] : $defaultUraian;
  $terimaDari    = 'BENDAHARA PENGELUARAN ' . strtoupper(trim((string) $header['nama_skpd']));

  // Format tanggal dengan 2 digit hari (contoh: 06 November 2026)
  $tsPay = ! empty($header['payment_date']) && $header['payment_date'] !== '0000-00-00'
      ? strtotime($header['payment_date'])
      : false;
  $tglKwitansi = $tsPay
      ? date('d', $tsPay) . ' ' . bulan_indo((int) date('n', $tsPay)) . ' ' . date('Y', $tsPay)
      : tgl_indo($header['payment_date']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kuitansi - <?= esc($header['nama_skpd']) ?> - <?= bulan_indo((int) $header['month']) ?> <?= (int) $header['year'] ?></title>
  <style>
    @page { size: A4 portrait; margin: 18mm 20mm; }
    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 10pt;
      color: #000;
      margin: 0;
      padding: 20px;
      line-height: 1.38;
      background: #fff;
    }
    .print-bar {
      max-width: 780px;
      margin: 0 auto 18px;
      background: #EEF2FF;
      border: 1px solid #C7D2FE;
      padding: 12px 16px;
      border-radius: 8px;
      font-size: 9.5pt;
    }
    .print-bar-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }
    .print-bar-controls {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 10px;
      padding-top: 10px;
      border-top: 1px dashed #C7D2FE;
      align-items: flex-end;
    }
    .ctrl-group {
      display: flex;
      flex-direction: column;
      gap: 3px;
      font-size: 8.5pt;
      color: #1E293B;
    }
    .ctrl-group label { font-weight: 700; }
    .ctrl-input {
      padding: 5px 8px;
      border: 1px solid #CBD5E1;
      border-radius: 5px;
      font-size: 8.8pt;
      background: #fff;
    }
    .print-btn {
      background: #4F46E5;
      color: #fff;
      border: none;
      padding: 8px 18px;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      font-size: 13px;
    }
    .paper-badge {
      font-size: 11px;
      background: #fff;
      color: #374151;
      padding: 3px 8px;
      border-radius: 4px;
      border: 1px solid #D1D5DB;
      font-weight: 600;
      margin-left: 6px;
    }
    .status-draft-badge {
      background: #FEE2E2;
      color: #991B1B;
      border: 1px solid #F87171;
      padding: 3px 10px;
      border-radius: 6px;
      font-weight: bold;
      font-size: 11.5px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    .status-ok-badge {
      background: #DCFCE7;
      color: #166534;
      border: 1px solid #86EFAC;
      padding: 3px 10px;
      border-radius: 6px;
      font-weight: bold;
      font-size: 11.5px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    @media print {
      body {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        padding: 0;
      }
      .print-bar { display: none !important; }
      .watermark-draft {
        position: fixed !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) rotate(-25deg) !important;
        color: rgba(200, 30, 30, 0.14) !important;
        border-color: rgba(200, 30, 30, 0.20) !important;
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
      padding: 6px 14px;
      margin: 6px 0 10px;
      text-align: center;
      border-radius: 6px;
      font-weight: 800;
      font-size: 8.5pt;
      letter-spacing: 0.5px;
    }

    /* Container Kuitansi */
    .kuitansi-sheet {
      max-width: 720px;
      margin: 0 auto;
      background: #fff;
    }

    /* Metadata Kiri Atas */
    .top-meta {
      border-collapse: collapse;
      font-size: 10pt;
      margin-bottom: 18px;
    }
    .top-meta td {
      padding: 1.5px 2px;
      vertical-align: top;
    }
    .top-meta .lbl {
      width: 96px;
    }
    .top-meta .sep {
      width: 8px;
    }
    .top-meta .val {
      max-width: 280px;
      line-height: 1.32;
    }

    /* Judul KUITANSI */
    .kw-title-wrap {
      text-align: center;
      border-bottom: 1.8px solid #000;
      padding-bottom: 10px;
      margin-bottom: 18px;
    }
    .kw-title {
      font-size: 12.5pt;
      font-weight: normal;
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }

    /* Tabel Isi Utama (Sudah terima dari, Banyaknya Uang, Untuk Pembayaran) */
    .main-info {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 16px;
      font-size: 10pt;
    }
    .main-info td {
      padding: 6px 4px;
      vertical-align: top;
    }
    .main-info .m-lbl {
      width: 155px;
      font-weight: bold;
    }
    .main-info .m-sep {
      width: 14px;
      text-align: center;
    }

    /* Tabel Rincian Perhitungan (Terbilang, Pajak, IWP, Dibayar) */
    .calc-table {
      border-collapse: collapse;
      margin-top: 6px;
      margin-bottom: 34px;
      font-size: 10pt;
    }
    .calc-table td {
      padding: 2px 4px;
      vertical-align: middle;
    }
    .calc-table .c-lbl {
      width: 105px;
    }
    .calc-table .c-rp {
      width: 34px;
      white-space: nowrap;
    }
    .calc-table .c-val {
      width: 118px;
      text-align: right;
      white-space: nowrap;
    }
    .calc-table tr.sub-jab td {
      padding-top: 2px;
      padding-bottom: 2px;
      color: #333;
    }
    .calc-table .sub-jab-name {
      padding-left: 16px;
      font-size: 7.5pt;
      text-transform: uppercase;
      line-height: 1.22;
      max-width: 92px;
    }
    .calc-table .sub-jab-rp {
      font-size: 7.5pt;
      white-space: nowrap;
    }
    .calc-table .sub-jab-val {
      font-size: 7.5pt;
      text-align: right;
      white-space: nowrap;
    }
    .calc-table tr.dibayar-row td {
      border-top: 3px double #000;
      padding-top: 4px;
    }

    /* Tabel Tanda Tangan 2x2 */
    .sign-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 10pt;
      page-break-inside: avoid;
    }
    .sign-table td {
      width: 50%;
      text-align: center;
      vertical-align: top;
      padding: 6px 10px 26px;
    }
    .sign-space {
      height: 58px;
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
    <div class="print-bar-top">
      <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
        <div>
          <strong>Pratinjau Cetak Kuitansi Pembayaran</strong> — <?= esc($header['nama_skpd']) ?>
          <span class="paper-badge">Kertas: A4 (Portrait)</span>
        </div>
        <?php if (is_draft_status($header['workflow_status'] ?? null)): ?>
          <span class="status-draft-badge">⚠️ STATUS: DRAF (Tercetak Watermark DRAF)</span>
        <?php else: ?>
          <span class="status-ok-badge">✓ STATUS: <?= workflow_label($header['workflow_status']) ?> (Dokumen Resmi)</span>
        <?php endif; ?>
      </div>
      <button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF (A4)</button>
    </div>

    <div class="print-bar-controls">
      <div class="ctrl-group">
        <label>No. BKU (Opsional)</label>
        <input type="text" id="in_bku" class="ctrl-input" style="width:130px;" placeholder="Kosongkan jika belum" oninput="syncKwitansiFields()">
      </div>
      <div class="ctrl-group">
        <label>Tanggal BKU (Opsional)</label>
        <input type="text" id="in_tgl_bku" class="ctrl-input" style="width:140px;" placeholder="Kosongkan jika belum" oninput="syncKwitansiFields()">
      </div>
      <?php if (! empty($details)): ?>
      <div class="ctrl-group">
        <label>Pilih Pegawai Penerima</label>
        <select id="sel_penerima" class="ctrl-input" style="max-width:210px;" onchange="pickRecipient(this)">
          <option value="">-- Sesuai Data Tersimpan --</option>
          <?php foreach ($details as $dt): ?>
            <option value="<?= esc($dt['nama']) ?>" data-jab="<?= esc($dt['jabatan'] ?: 'Penata Layanan Operasional') ?>" <?= $dt['nama'] === $namaPenerima ? 'selected' : '' ?>>
              <?= esc($dt['nama']) ?> (<?= esc($dt['jabatan'] ?: '-') ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>
      <div class="ctrl-group">
        <label>Nama Penerima</label>
        <input type="text" id="in_nama_pen" class="ctrl-input" style="width:175px;" value="<?= esc($namaPenerima) ?>" oninput="syncKwitansiFields()">
      </div>
      <div class="ctrl-group">
        <label>Jabatan Penerima</label>
        <input type="text" id="in_jab_pen" class="ctrl-input" style="width:185px;" value="<?= esc($jabPenerima) ?>" oninput="syncKwitansiFields()">
      </div>
    </div>
  </div>

  <div class="kuitansi-sheet">
    <?= print_draft_stamp($header['workflow_status'] ?? 'draft') ?>

    <!-- Metadata Kiri Atas -->
    <table class="top-meta">
      <tr>
        <td class="lbl">No. BKU</td>
        <td class="sep">:</td>
        <td class="val" id="out_bku"></td>
      </tr>
      <tr>
        <td class="lbl">Tanggal</td>
        <td class="sep">:</td>
        <td class="val" id="out_tgl_bku"></td>
      </tr>
      <tr>
        <td class="lbl">Kode Sub</td>
        <td class="sep">:</td>
        <td class="val"><?= esc($header['kode_sub_giat']) ?></td>
      </tr>
      <tr>
        <td class="lbl">Sub Kegiatan</td>
        <td class="sep">:</td>
        <td class="val"><?= esc($header['nama_sub_giat']) ?></td>
      </tr>
    </table>

    <!-- Judul KUITANSI & Garis Pembatas -->
    <div class="kw-title-wrap">
      <div class="kw-title">KUITANSI</div>
    </div>

    <!-- Uraian Penerimaan -->
    <table class="main-info">
      <tr>
        <td class="m-lbl">Sudah terima dari</td>
        <td class="m-sep">:</td>
        <td><?= esc($terimaDari) ?></td>
      </tr>
      <tr>
        <td class="m-lbl">Banyaknya Uang</td>
        <td class="m-sep">:</td>
        <td style="font-style:italic;"><?= esc($banyaknyaUang) ?></td>
      </tr>
      <tr>
        <td class="m-lbl">Untuk Pembayaran</td>
        <td class="m-sep">:</td>
        <td><?= esc($uraian) ?></td>
      </tr>
    </table>

    <!-- Rincian Perhitungan (Terbilang Bruto, Rincian per Jabatan, Pajak, IWP per Jabatan, Dibayar) -->
    <table class="calc-table">
      <tr>
        <td class="c-lbl">Terbilang</td>
        <td class="c-rp">: Rp</td>
        <td class="c-val"><?= rupiah($totBruto, false) ?></td>
      </tr>
      <?php foreach ($rekapJab as $rj): ?>
      <tr class="sub-jab">
        <td class="sub-jab-name">- <?= esc(strtoupper($rj['jabatan'])) ?></td>
        <td class="sub-jab-rp">: Rp</td>
        <td class="sub-jab-val"><?= rupiah($rj['net'], false) ?></td>
      </tr>
      <?php endforeach; ?>

      <tr>
        <td class="c-lbl">Pajak</td>
        <td class="c-rp">: Rp</td>
        <td class="c-val"><?= rupiah($totPjk, false) ?></td>
      </tr>
      <?php if ($totPjk > 0): ?>
        <?php foreach ($rekapJab as $rj): ?>
          <?php if (($rj['pajak'] ?? 0) > 0): ?>
          <tr class="sub-jab">
            <td class="sub-jab-name">- <?= esc(strtoupper($rj['jabatan'])) ?></td>
            <td class="sub-jab-rp">: Rp</td>
            <td class="sub-jab-val"><?= rupiah($rj['pajak'], false) ?></td>
          </tr>
          <?php endif; ?>
        <?php endforeach; ?>
      <?php endif; ?>

      <tr>
        <td class="c-lbl">IWP</td>
        <td class="c-rp">: Rp</td>
        <td class="c-val"><?= rupiah($totIwp, false) ?></td>
      </tr>
      <?php foreach ($rekapJab as $rj): ?>
      <tr class="sub-jab">
        <td class="sub-jab-name">- <?= esc(strtoupper($rj['jabatan'])) ?></td>
        <td class="sub-jab-rp">: Rp</td>
        <td class="sub-jab-val"><?= rupiah($rj['iwp_pegawai'], false) ?></td>
      </tr>
      <?php endforeach; ?>

      <?php if ($totPot > 0): ?>
      <tr>
        <td class="c-lbl">Potongan Lain</td>
        <td class="c-rp">: Rp</td>
        <td class="c-val"><?= rupiah($totPot, false) ?></td>
      </tr>
      <?php endif; ?>

      <tr class="dibayar-row">
        <td class="c-lbl">Dibayar</td>
        <td class="c-rp">: Rp</td>
        <td class="c-val"><?= rupiah($totNet, false) ?></td>
      </tr>
    </table>

    <!-- Blok Tanda Tangan 4 Pihak (2x2) -->
    <table class="sign-table">
      <tr>
        <td>
          &nbsp;<br>
          <strong><?= esc($jabBend) ?></strong>
          <div class="sign-space"></div>
          <div class="sign-name"><?= esc($namaBend) ?></div>
          <div>NIP. <?= esc($nipBend) ?></div>
        </td>
        <td>
          <strong>Banjarbaru, <?= esc($tglKwitansi) ?></strong><br>
          <strong id="out_jab_pen"><?= esc($jabPenerima) ?></strong>
          <div class="sign-space"></div>
          <div class="sign-name" id="out_nama_pen"><?= esc($namaPenerima) ?></div>
        </td>
      </tr>
      <tr>
        <td>
          <strong>Mengetahui/Menyetujui,</strong><br>
          <strong><?= esc($jabKepala) ?></strong>
          <div class="sign-space"></div>
          <div class="sign-name"><?= esc($namaKepala) ?></div>
          <div>NIP. <?= esc($nipKepala) ?></div>
        </td>
        <td>
          &nbsp;<br>
          <strong>Pejabat Pelaksana Teknis Kegiatan</strong>
          <div class="sign-space"></div>
          <div class="sign-name"><?= esc($namaPptk) ?></div>
          <div>NIP. <?= esc($nipPptk) ?></div>
        </td>
      </tr>
    </table>
  </div>

  <script>
    function pickRecipient(sel) {
      if (!sel.value) return;
      var opt = sel.options[sel.selectedIndex];
      document.getElementById('in_nama_pen').value = sel.value;
      document.getElementById('in_jab_pen').value  = opt.getAttribute('data-jab') || '';
      syncKwitansiFields();
    }

    function syncKwitansiFields() {
      document.getElementById('out_bku').textContent      = document.getElementById('in_bku').value;
      document.getElementById('out_tgl_bku').textContent  = document.getElementById('in_tgl_bku').value;
      document.getElementById('out_nama_pen').textContent = document.getElementById('in_nama_pen').value || '-';
      document.getElementById('out_jab_pen').textContent  = document.getElementById('in_jab_pen').value || '-';
    }
  </script>
</body>
</html>
