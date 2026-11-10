<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Demografi Pegawai PPPK-PW</title>
</head>
<body>
  <h3>LAPORAN DEMOGRAFI &amp; PROFIL KEPEGAWAIAN PPPK PARUH WAKTU</h3>
  <h4>PEMERINTAH PROVINSI KALIMANTAN SELATAN</h4>
  <p>Tanggal Unduh: <?= date('d/m/Y H:i:s') ?></p>

  <!-- 1. Ringkasan Makro -->
  <table border="1" cellpadding="5" cellspacing="0" style="margin-bottom:15px;">
    <tr style="background:#EEF2FF; font-weight:bold;">
      <th colspan="2">RINGKASAN MAKRO SDM</th>
    </tr>
    <tr>
      <td>Total Pegawai Terdaftar</td>
      <td><?= (int) ($macro['total_terdaftar'] ?? 0) ?></td>
    </tr>
    <tr>
      <td>Total Pegawai Aktif</td>
      <td><strong><?= (int) ($macro['total_aktif'] ?? 0) ?></strong></td>
    </tr>
    <tr>
      <td>Total Pegawai Pensiun / BUP</td>
      <td><?= (int) ($macro['total_pensiun'] ?? 0) ?></td>
    </tr>
    <tr>
      <td>Total Pegawai Nonaktif / Berhenti</td>
      <td><?= (int) ($macro['total_nonaktif'] ?? 0) ?></td>
    </tr>
    <tr>
      <td>Laki-laki (Aktif)</td>
      <td><?= (int) ($macro['total_laki'] ?? 0) ?></td>
    </tr>
    <tr>
      <td>Perempuan (Aktif)</td>
      <td><?= (int) ($macro['total_perempuan'] ?? 0) ?></td>
    </tr>
    <tr>
      <td>Kelengkapan Rekening Bank Kalsel</td>
      <td><?= (int) ($macro['total_rek'] ?? 0) ?></td>
    </tr>
    <tr>
      <td>Kelengkapan NPWP</td>
      <td><?= (int) ($macro['total_npwp'] ?? 0) ?></td>
    </tr>
    <tr>
      <td>Kelengkapan BPJS Kesehatan / Ketenagakerjaan</td>
      <td><?= (int) ($macro['total_bpjs'] ?? 0) ?></td>
    </tr>
    <tr>
      <td>Total Pegawai Aktif — Sumber Dana APBD</td>
      <td><?= (int) ($macro['total_apbd'] ?? 0) ?></td>
    </tr>
    <tr>
      <td>Total Pegawai Aktif — Sumber Dana BLUD</td>
      <td><?= (int) ($macro['total_blud'] ?? 0) ?></td>
    </tr>
    <tr>
      <td>Beban Gaji Pokok APBD (1 Bulan)</td>
      <td><?= (float) ($macro['sum_gapok_apbd'] ?? 0) ?></td>
    </tr>
    <tr>
      <td>Beban Gaji Pokok BLUD (1 Bulan)</td>
      <td><?= (float) ($macro['sum_gapok_blud'] ?? 0) ?></td>
    </tr>
    <tr>
      <td>Total Beban Gaji Pokok (1 Bulan)</td>
      <td><?= (float) ($macro['sum_gapok'] ?? 0) ?></td>
    </tr>
    <tr>
      <td>Total Estimasi Netto (1 Bulan)</td>
      <td><?= (float) ($macro['sum_netto'] ?? 0) ?></td>
    </tr>
  </table>

  <!-- 2. Pendidikan -->
  <table border="1" cellpadding="5" cellspacing="0" style="margin-bottom:15px;">
    <tr style="background:#EEF2FF; font-weight:bold;">
      <th>No</th>
      <th>Jenjang Pendidikan Formal</th>
      <th>Jumlah Pegawai (Orang)</th>
    </tr>
    <?php $noE = 1; foreach ($eduRows as $er): ?>
    <tr>
      <td><?= $noE++ ?></td>
      <td><?= esc($er['jenjang']) ?></td>
      <td><?= (int) $er['total'] ?></td>
    </tr>
    <?php endforeach; ?>
  </table>

  <!-- 3. Kelompok Usia -->
  <table border="1" cellpadding="5" cellspacing="0" style="margin-bottom:15px;">
    <tr style="background:#EEF2FF; font-weight:bold;">
      <th>No</th>
      <th>Kelompok Usia Pegawai</th>
      <th>Jumlah Pegawai (Orang)</th>
    </tr>
    <?php $noA = 1; foreach ($ageRows as $ar): ?>
    <tr>
      <td><?= $noA++ ?></td>
      <td><?= esc($ar['kelompok_usia']) ?></td>
      <td><?= (int) $ar['total'] ?></td>
    </tr>
    <?php endforeach; ?>
  </table>

  <!-- 4. Rekapitulasi per SKPD -->
  <table border="1" cellpadding="5" cellspacing="0">
    <thead>
      <tr style="background:#D1D5DB; font-weight:bold;">
        <th rowspan="2">No</th>
        <th rowspan="2">Kode SKPD</th>
        <th rowspan="2">Nama Satuan Kerja Perangkat Daerah (SKPD)</th>
        <th rowspan="2">Sumber Dana</th>
        <th rowspan="2">Total SDM</th>
        <th colspan="2">Jenis Kelamin</th>
        <th colspan="4">Jenjang Pendidikan</th>
        <th colspan="3">Kelengkapan Administrasi</th>
        <th rowspan="2">Beban Gaji Pokok (Rp)</th>
        <th rowspan="2">Estimasi Netto (Rp)</th>
      </tr>
      <tr style="background:#E5E7EB; font-weight:bold;">
        <th>Laki-laki</th>
        <th>Perempuan</th>
        <th>S1 / D4</th>
        <th>D3</th>
        <th>SMA/SMK</th>
        <th>Lainnya</th>
        <th>Rekening Bank</th>
        <th>NPWP</th>
        <th>BPJS</th>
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
        <td><?= $noS++ ?></td>
        <td style="mso-number-format:'\@';"><?= esc($sr['kode_skpd'] ?: '-') ?></td>
        <td><?= esc($sr['nama_skpd']) ?></td>
        <td><?= esc($sr['sumber_dana'] ?? 'APBD') ?></td>
        <td><?= (int) $sr['total_pegawai'] ?></td>
        <td><?= (int) $sr['laki'] ?></td>
        <td><?= (int) $sr['perempuan'] ?></td>
        <td><?= (int) $sr['s1'] ?></td>
        <td><?= (int) $sr['d3'] ?></td>
        <td><?= (int) $sr['sma'] ?></td>
        <td><?= (int) $sr['lain'] ?></td>
        <td><?= (int) $sr['rek_ok'] ?></td>
        <td><?= (int) $sr['npwp_ok'] ?></td>
        <td><?= (int) $sr['bpjs_ok'] ?></td>
        <td><?= (float) $sr['total_gapok'] ?></td>
        <td><?= (float) $sr['total_netto'] ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr style="background:#F3F4F6; font-weight:bold;">
        <td colspan="4" align="center">TOTAL KESELURUHAN</td>
        <td><?= $totAllSDM ?></td>
        <td><?= $totAllL ?></td>
        <td><?= $totAllP ?></td>
        <td><?= $totAllS1 ?></td>
        <td><?= $totAllD3 ?></td>
        <td><?= $totAllSMA ?></td>
        <td><?= $totAllLain ?></td>
        <td><?= $totAllRek ?></td>
        <td><?= $totAllNpwp ?></td>
        <td><?= $totAllBpjs ?></td>
        <td><?= $totAllGapok ?></td>
        <td><?= $totAllNetto ?></td>
      </tr>
    </tfoot>
  </table>
</body>
</html>
