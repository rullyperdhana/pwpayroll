<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Export Data Pegawai PPPK-PW</title>
</head>
<body>
  <h3>DATA PEGAWAI PPPK PARUH WAKTU - PEMERINTAH PROVINSI KALIMANTAN SELATAN</h3>
  <table border="1" cellpadding="5" cellspacing="0">
    <thead>
      <tr style="background:#EEF2FF; font-weight:bold;">
        <th>No</th>
        <th>SKPD / Instansi</th>
        <th>UPT / Satker</th>
        <th>NIP</th>
        <th>NIK</th>
        <th>Nama Lengkap</th>
        <th>Jenis Kelamin</th>
        <th>Golru</th>
        <th>Jabatan</th>
        <th>Status Aktif</th>
        <th>Sumber Dana</th>
        <th>PTKP</th>
        <th>Nama Bank</th>
        <th>No. Rekening</th>
        <th>NPWP</th>
        <th>No. BPJS</th>
        <th>Gaji Pokok</th>
        <th>Tunjangan</th>
        <th>Pajak</th>
        <th>IWP / BPJS</th>
        <th>Potongan Lain</th>
        <th>Gaji Bersih</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $sumGapok = 0; $sumTunj = 0; $sumNet = 0;
        foreach ($rows as $i => $r):
          $gp  = (float) ($r['gapok'] ?? 0);
          $tj  = (float) ($r['tunjangan'] ?? 0);
          $pjk = (float) ($r['pajak'] ?? 0);
          $iwp = (float) ($r['iwp'] ?? 0);
          $pot = (float) ($r['potongan'] ?? 0);
          $net = ($gp + $tj) - ($pjk + $iwp + $pot);
          $sumGapok += $gp;
          $sumTunj  += $tj;
          $sumNet   += $net;
      ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= esc($r['nama_skpd'] ?: $r['skpd']) ?></td>
        <td><?= esc($r['upt'] ?: $r['satker']) ?></td>
        <td style="mso-number-format:'\@';"><?= esc($r['nip']) ?></td>
        <td style="mso-number-format:'\@';"><?= esc($r['nik']) ?></td>
        <td><?= esc($r['nama']) ?></td>
        <td><?= esc($r['jk']) ?></td>
        <td><?= esc($r['golru']) ?></td>
        <td><?= esc($r['jabatan']) ?></td>
        <td><?= esc($r['status_aktif'] ?? 'Aktif') ?></td>
        <td><?= esc($r['sumber_dana'] ?? 'APBD') ?></td>
        <td><?= esc($r['status_ptkp'] ?? 'TK/0') ?></td>
        <td><?= esc($r['nama_bank'] ?? 'BANK KALSEL') ?></td>
        <td style="mso-number-format:'\@';"><?= esc($r['no_rekening'] ?? '') ?></td>
        <td style="mso-number-format:'\@';"><?= esc($r['npwp'] ?? '') ?></td>
        <td style="mso-number-format:'\@';"><?= esc($r['no_bpjs'] ?? '') ?></td>
        <td><?= $gp ?></td>
        <td><?= $tj ?></td>
        <td><?= $pjk ?></td>
        <td><?= $iwp ?></td>
        <td><?= $pot ?></td>
        <td><?= $net ?></td>
      </tr>
      <?php endforeach; ?>
      <tr style="font-weight:bold; background:#F8FAFC;">
        <td colspan="16" align="right">TOTAL KESELURUHAN</td>
        <td><?= $sumGapok ?></td>
        <td><?= $sumTunj ?></td>
        <td colspan="3"></td>
        <td><?= $sumNet ?></td>
      </tr>
    </tbody>
  </table>
</body>
</html>
