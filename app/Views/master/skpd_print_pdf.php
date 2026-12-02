<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Rekapitulasi SKPD &amp; Unit Kerja — PW-PAYROLL TA <?= (int) $activeYear ?></title>
  <style>
    @page { size: A4 landscape; margin: 12mm 14mm; }
    * { box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      font-size: 9pt;
      color: #111827;
      margin: 0;
      padding: 16px;
      background: #f8fafc;
    }
    .sheet {
      background: #ffffff;
      max-width: 1120px;
      margin: 0 auto;
      padding: 20px 24px;
      box-shadow: 0 2px 10px rgba(0,0,0,.08);
    }
    .toolbar {
      max-width: 1120px;
      margin: 0 auto 12px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
      background: #1e293b;
      color: #fff;
      padding: 10px 16px;
      border-radius: 8px;
    }
    .btn-print {
      background: #4f46e5;
      color: #fff;
      border: none;
      padding: 7px 14px;
      border-radius: 6px;
      font-weight: 700;
      cursor: pointer;
      font-size: 9pt;
      text-decoration: none;
    }
    .btn-close {
      background: #475569;
      color: #fff;
      border: none;
      padding: 7px 14px;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
      font-size: 9pt;
      text-decoration: none;
    }
    .kop {
      border-bottom: 3px double #111827;
      padding-bottom: 10px;
      margin-bottom: 14px;
      text-align: center;
    }
    .kop h2 { margin: 0; font-size: 13pt; text-transform: uppercase; letter-spacing: .5px; }
    .kop h3 { margin: 2px 0; font-size: 11pt; text-transform: uppercase; }
    .kop p { margin: 2px 0 0; font-size: 8.5pt; color: #475569; }
    .summary-row {
      display: flex;
      gap: 10px;
      margin-bottom: 14px;
    }
    .sum-box {
      flex: 1;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      padding: 8px 12px;
      background: #f8fafc;
    }
    .sum-lbl { font-size: 7.5pt; color: #64748b; text-transform: uppercase; font-weight: 700; }
    .sum-val { font-size: 11pt; font-weight: 800; color: #0f172a; margin-top: 2px; }
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 8.3pt;
    }
    th, td {
      border: 1px solid #cbd5e1;
      padding: 5px 7px;
      vertical-align: middle;
    }
    thead th {
      background: #e2e8f0;
      color: #0f172a;
      font-weight: 700;
      text-align: center;
    }
    .row-induk td { background: #f8fafc; font-weight: 700; }
    .row-sub td { background: #ffffff; }
    .text-right { text-align: right; }
    .text-center { text-align: center; }
    .badge {
      display: inline-block;
      padding: 1px 6px;
      border-radius: 4px;
      font-size: 7pt;
      font-weight: 700;
    }
    .b-apbd { background: #dbeafe; color: #1d4ed8; }
    .b-blud { background: #f3e8ff; color: #7e22ce; }
    .b-mandiri { background: #dcfce7; color: #15803d; }
    .b-pusat { background: #fef3c7; color: #b45309; }
    tfoot td {
      background: #e2e8f0;
      font-weight: 800;
    }
    @media print {
      body { background: #fff; padding: 0; }
      .sheet { box-shadow: none; padding: 0; max-width: none; }
      .toolbar { display: none; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <div>
      <strong>Pratinjau Cetak / Simpan PDF — Laporan Rekapitulasi SKPD &amp; Unit Kerja (TA <?= (int) $activeYear ?>)</strong>
      <?php if (! empty($search)): ?>
        <span style="font-size:8pt; color:#cbd5e1; margin-left:8px;">Filter: "<?= esc($search) ?>"</span>
      <?php endif; ?>
    </div>
    <div style="display:flex; gap:8px;">
      <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
      <a href="<?= site_url('skpd/export-excel') . (! empty($search) ? '?q=' . urlencode($search) : '') ?>" class="btn-close">Unduh Excel</a>
      <button type="button" class="btn-close" onclick="window.close()">Tutup</button>
    </div>
  </div>

  <div class="sheet">
    <div class="kop">
      <h2>PEMERINTAH PROVINSI KALIMANTAN SELATAN</h2>
      <h3>LAPORAN REKAPITULASI HIRARKI SKPD, PEGAWAI &amp; ANGGARAN PPPK PARUH WAKTU</h3>
      <p>Tahun Anggaran <?= (int) $activeYear ?> &middot; Dicetak pada: <?= date('d/m/Y H:i') ?> WITA</p>
    </div>

    <div class="summary-row">
      <div class="sum-box">
        <div class="sum-lbl">SKPD Induk</div>
        <div class="sum-val"><?= number_format((int) ($summary['total_induk'] ?? 0), 0, ',', '.') ?></div>
      </div>
      <div class="sum-box">
        <div class="sum-lbl">Sub-Unit / UPTD / Biro</div>
        <div class="sum-val"><?= number_format((int) ($summary['total_subunit'] ?? 0), 0, ',', '.') ?></div>
      </div>
      <div class="sum-box">
        <div class="sum-lbl">Total Pegawai PPPK-PW</div>
        <div class="sum-val"><?= number_format((int) ($summary['grand_pegawai'] ?? 0), 0, ',', '.') ?> Org</div>
      </div>
      <div class="sum-box">
        <div class="sum-lbl">Total Pagu RKA (TA <?= (int) $activeYear ?>)</div>
        <div class="sum-val"><?= rupiah((float) ($summary['grand_pagu'] ?? 0)) ?></div>
      </div>
      <div class="sum-box">
        <div class="sum-lbl">Realisasi SP2D (TA <?= (int) $activeYear ?>)</div>
        <div class="sum-val"><?= rupiah((float) ($grandRealisasi ?? 0)) ?></div>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th style="width:42px;">No</th>
          <th style="width:140px;">Kode SKPD</th>
          <th>Nama SKPD Induk / Sub-Unit</th>
          <th style="width:75px;">Kategori</th>
          <th style="width:58px;">Dana</th>
          <th style="width:95px;">Status Gaji</th>
          <th style="width:65px;">Pegawai</th>
          <th style="width:45px;">PPTK</th>
          <th style="width:120px;">Pagu RKA (Rp)</th>
          <th style="width:120px;">Realisasi SP2D (Rp)</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($tree as $group):
          $p    = $group;
          $kids = $group['children'] ?? [];
          $pId  = (int) ($p['id_skpd'] ?? 0);
          $pReal = (float) ($realisasiMap[$pId] ?? 0);
        ?>
          <tr class="row-induk">
            <td class="text-center"><?= $no ?></td>
            <td style="font-family:monospace; font-size:7.6pt;"><?= esc($p['kode_skpd']) ?></td>
            <td><?= esc($p['nama_skpd']) ?></td>
            <td class="text-center">SKPD Induk</td>
            <td class="text-center">
              <span class="badge <?= ($p['sumber_dana'] ?? 'APBD') === 'BLUD' ? 'b-blud' : 'b-apbd' ?>"><?= esc($p['sumber_dana'] ?? 'APBD') ?></span>
            </td>
            <td class="text-center"><span class="badge b-mandiri">Induk</span></td>
            <td class="text-center"><?= number_format((int) $group['rollup_pegawai'], 0, ',', '.') ?></td>
            <td class="text-center"><?= (int) $group['rollup_pptk'] ?></td>
            <td class="text-right"><?= rupiah((float) $group['rollup_pagu']) ?></td>
            <td class="text-right"><?= rupiah($pReal + (float) ($group['children_realisasi'] ?? 0)) ?></td>
          </tr>
          <?php $subNo = 1; foreach ($kids as $c):
            $cId      = (int) $c['id_skpd'];
            $cPeg     = (int) $c['total_pegawai'];
            $cCentPeg = (int) ($c['centralized_pegawai'] ?? 0);
            $cReal    = (float) ($realisasiMap[$cId] ?? 0);
            $stGaji   = ($cPeg === 0 && $cCentPeg > 0) ? 'Terpusat di Induk' : ($cPeg > 0 ? 'Mandiri' : 'Belum Ada Pegawai');
          ?>
            <tr class="row-sub">
              <td class="text-center"><?= $no . '.' . $subNo ?></td>
              <td style="font-family:monospace; font-size:7.4pt; color:#475569;"><?= esc($c['kode_skpd']) ?></td>
              <td style="padding-left:18px;">&#8627; <?= esc($c['nama_skpd']) ?></td>
              <td class="text-center"><?= esc($c['unit_label']) ?></td>
              <td class="text-center">
                <span class="badge <?= ($c['sumber_dana'] ?? 'APBD') === 'BLUD' ? 'b-blud' : 'b-apbd' ?>"><?= esc($c['sumber_dana'] ?? 'APBD') ?></span>
              </td>
              <td class="text-center">
                <span class="badge <?= $stGaji === 'Terpusat di Induk' ? 'b-pusat' : ($stGaji === 'Mandiri' ? 'b-mandiri' : '') ?>"><?= esc($stGaji) ?></span>
              </td>
              <td class="text-center">
                <?= $cPeg > 0 ? number_format($cPeg, 0, ',', '.') : ($cCentPeg > 0 ? number_format($cCentPeg, 0, ',', '.') . ' (Induk)' : '0') ?>
              </td>
              <td class="text-center"><?= (int) $c['total_pptk'] ?></td>
              <td class="text-right"><?= rupiah((float) $c['total_pagu']) ?></td>
              <td class="text-right"><?= rupiah($cReal) ?></td>
            </tr>
          <?php $subNo++; endforeach; ?>
        <?php $no++; endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="6" class="text-right">TOTAL KESELURUHAN</td>
          <td class="text-center"><?= number_format((int) ($summary['grand_pegawai'] ?? 0), 0, ',', '.') ?></td>
          <td class="text-center"><?= number_format((int) ($summary['grand_pptk'] ?? 0), 0, ',', '.') ?></td>
          <td class="text-right"><?= rupiah((float) ($summary['grand_pagu'] ?? 0)) ?></td>
          <td class="text-right"><?= rupiah((float) ($grandRealisasi ?? 0)) ?></td>
        </tr>
      </tfoot>
    </table>
  </div>
</body>
</html>
