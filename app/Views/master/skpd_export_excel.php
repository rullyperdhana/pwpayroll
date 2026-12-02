<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Rekapitulasi SKPD PPPK-PW</title>
</head>
<body>
  <h3>LAPORAN REKAPITULASI HIRARKI SKPD, PEGAWAI &amp; ANGGARAN PPPK PARUH WAKTU</h3>
  <h4>PEMERINTAH PROVINSI KALIMANTAN SELATAN — TAHUN ANGGARAN <?= (int) $activeYear ?></h4>
  <p>Tanggal Unduh: <?= date('d/m/Y H:i:s') ?> WITA <?= ! empty($search) ? ' | Filter: ' . esc($search) : '' ?></p>

  <table border="1" cellpadding="5" cellspacing="0" style="margin-bottom:15px;">
    <tr style="background:#EEF2FF; font-weight:bold;">
      <th colspan="2">RINGKASAN EKSEKUTIF SKPD</th>
    </tr>
    <tr><td>Total SKPD Induk</td><td><?= (int) ($summary['total_induk'] ?? 0) ?></td></tr>
    <tr><td>Total Sub-Unit / Biro / UPTD / UPPD</td><td><?= (int) ($summary['total_subunit'] ?? 0) ?></td></tr>
    <tr><td>Total Pegawai PPPK-PW</td><td><?= (int) ($summary['grand_pegawai'] ?? 0) ?></td></tr>
    <tr><td>Total Pejabat PPTK</td><td><?= (int) ($summary['grand_pptk'] ?? 0) ?></td></tr>
    <tr><td>Total Pagu RKA (TA <?= (int) $activeYear ?>)</td><td><?= (float) ($summary['grand_pagu'] ?? 0) ?></td></tr>
    <tr><td>Total Realisasi SP2D (TA <?= (int) $activeYear ?>)</td><td><?= (float) ($grandRealisasi ?? 0) ?></td></tr>
  </table>

  <table border="1" cellpadding="5" cellspacing="0">
    <thead>
      <tr style="background:#E2E8F0; font-weight:bold;">
        <th>NO</th>
        <th>TIPE</th>
        <th>KODE SKPD</th>
        <th>NAMA SKPD / SUB-UNIT</th>
        <th>KATEGORI UNIT</th>
        <th>SUMBER DANA</th>
        <th>STATUS PENGGAJIAN</th>
        <th>PEGAWAI LANGSUNG</th>
        <th>PEGAWAI VIA INDUK</th>
        <th>TOTAL PPTK</th>
        <th>PAGU RKA (RP)</th>
        <th>REALISASI SP2D (RP)</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; foreach ($tree as $group):
        $p     = $group;
        $kids  = $group['children'] ?? [];
        $pId   = (int) ($p['id_skpd'] ?? 0);
        $pReal = (float) ($realisasiMap[$pId] ?? 0) + (float) ($group['children_realisasi'] ?? 0);
      ?>
        <tr style="background:#F8FAFC; font-weight:bold;">
          <td><?= $no ?></td>
          <td>INDUK</td>
          <td style="mso-number-format:'\@';"><?= esc($p['kode_skpd']) ?></td>
          <td><?= esc($p['nama_skpd']) ?></td>
          <td>SKPD Induk</td>
          <td><?= esc($p['sumber_dana'] ?? 'APBD') ?></td>
          <td>Induk</td>
          <td><?= (int) $p['total_pegawai'] ?></td>
          <td>0</td>
          <td><?= (int) $group['rollup_pptk'] ?></td>
          <td><?= (float) $group['rollup_pagu'] ?></td>
          <td><?= $pReal ?></td>
        </tr>
        <?php $subNo = 1; foreach ($kids as $c):
          $cId      = (int) $c['id_skpd'];
          $cPeg     = (int) $c['total_pegawai'];
          $cCentPeg = (int) ($c['centralized_pegawai'] ?? 0);
          $cReal    = (float) ($realisasiMap[$cId] ?? 0);
          $stGaji   = ($cPeg === 0 && $cCentPeg > 0) ? 'Terpusat di Induk' : ($cPeg > 0 ? 'Mandiri' : 'Belum Ada Pegawai');
        ?>
          <tr>
            <td><?= $no . '.' . $subNo ?></td>
            <td>SUB-UNIT</td>
            <td style="mso-number-format:'\@';"><?= esc($c['kode_skpd']) ?></td>
            <td><?= esc($c['nama_skpd']) ?></td>
            <td><?= esc($c['unit_label']) ?></td>
            <td><?= esc($c['sumber_dana'] ?? 'APBD') ?></td>
            <td><?= esc($stGaji) ?></td>
            <td><?= $cPeg ?></td>
            <td><?= $cCentPeg ?></td>
            <td><?= (int) $c['total_pptk'] ?></td>
            <td><?= (float) $c['total_pagu'] ?></td>
            <td><?= $cReal ?></td>
          </tr>
        <?php $subNo++; endforeach; ?>
      <?php $no++; endforeach; ?>
    </tbody>
  </table>
</body>
</html>
