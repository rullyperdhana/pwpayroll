<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Gaji <?= esc($header['nama_skpd']) ?></title>
</head>
<body>
  <h3>DAFTAR PEMBAYARAN GAJI PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA PARUH WAKTU (PPPK-PW)</h3>
  <?php if (is_draft_status($header['workflow_status'] ?? null)): ?>
    <div style="background:#FEE2E2; color:#991B1B; border:2px dashed #DC2626; padding:8px 14px; font-weight:bold; font-size:12pt; margin-bottom:10px;">
      *** DRAF — BELUM DIVERIFIKASI SKPD (TIDAK BERLAKU UNTUK PENCAIRAN) ***
    </div>
  <?php endif; ?>
  <p>
    <strong>SKPD:</strong> <?= esc($header['nama_skpd']) ?> (Sumber Dana: <strong><?= esc($header['sumber_dana'] ?? 'APBD') ?></strong>)<br>
    <strong>Sub-Kegiatan:</strong> <?= esc($header['kode_sub_giat']) ?> - <?= esc($header['nama_sub_giat']) ?><br>
    <strong>Periode:</strong> <?= bulan_indo((int) $header['month']) ?> <?= (int) $header['year'] ?> |
    <strong>Tanggal Bayar:</strong> <?= tgl_indo($header['payment_date']) ?> |
    <strong>Status:</strong> <?= esc(workflow_label($header['workflow_status'] ?? 'draft')) ?>
  </p>

  <table border="1" cellpadding="5" cellspacing="0">
    <thead>
      <tr style="background:#EEF2FF; font-weight:bold;">
        <th>No</th>
        <th>NIP</th>
        <th>NIK</th>
        <th>Nama Pegawai</th>
        <th>Gol</th>
        <th>Jabatan</th>
        <th>Gaji Pokok</th>
        <th>Tunjangan</th>
        <th>Jumlah Kotor</th>
        <th>Pajak</th>
        <th>IWP / BPJS</th>
        <th>Potongan Lain</th>
        <th>Jumlah Bersih</th>
        <th>Keterangan</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $sGp = 0; $sTj = 0; $sKotor = 0; $sPjk = 0; $sIwp = 0; $sPot = 0; $sNet = 0;
        foreach ($details as $i => $d):
          $gp = (float) $d['gaji_pokok'];
          $tj = (float) $d['tunjangan'];
          $kotor = $gp + $tj;
          $pjk = (float) $d['pajak'];
          $iwp = (float) $d['iwp'];
          $pot = (float) $d['potongan'];
          $net = (float) $d['total_amount'];
          $sGp += $gp; $sTj += $tj; $sKotor += $kotor; $sPjk += $pjk; $sIwp += $iwp; $sPot += $pot; $sNet += $net;
      ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td style="mso-number-format:'\@';"><?= esc($d['nip']) ?></td>
        <td style="mso-number-format:'\@';"><?= esc($d['nik']) ?></td>
        <td><?= esc($d['nama']) ?></td>
        <td><?= esc($d['golru']) ?></td>
        <td><?= esc($d['jabatan']) ?></td>
        <td><?= $gp ?></td>
        <td><?= $tj ?></td>
        <td><?= $kotor ?></td>
        <td><?= $pjk ?></td>
        <td><?= $iwp ?></td>
        <td><?= $pot ?></td>
        <td><?= $net ?></td>
        <td><?= esc($d['notes'] ?? '') ?></td>
      </tr>
      <?php endforeach; ?>
      <tr style="font-weight:bold; background:#F8FAFC;">
        <td colspan="6" align="right">JUMLAH TOTAL</td>
        <td><?= $sGp ?></td>
        <td><?= $sTj ?></td>
        <td><?= $sKotor ?></td>
        <td><?= $sPjk ?></td>
        <td><?= $sIwp ?></td>
        <td><?= $sPot ?></td>
        <td><?= $sNet ?></td>
        <td></td>
      </tr>
    </tbody>
  </table>
</body>
</html>

