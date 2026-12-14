<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Rincian Pembayaran Gaji Susulan</h1>
    <p class="page-desc"><?= esc($header['nama_skpd']) ?> · <?= esc($header['kode_sub_giat']) ?> — <?= esc($header['nama_sub_giat']) ?></p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <a href="<?= site_url('gaji-susulan') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    <?php if ($canAction('export', 'gaji-susulan')): ?>
    <a href="<?= site_url('gaji-susulan/print-daftar/' . $header['id']) ?>" target="_blank" class="btn btn-primary">
      <i class="bi bi-printer"></i> Daftar Gaji
    </a>
    <a href="<?= site_url('gaji-susulan/print-rekap/' . $header['id']) ?>" target="_blank" class="btn btn-primary" style="background:#4338CA; border-color:#4338CA;">
      <i class="bi bi-file-earmark-bar-graph"></i> Rekap Kulit
    </a>
    <a href="<?= site_url('gaji-susulan/print-kwitansi/' . $header['id']) ?>" target="_blank" class="btn btn-secondary">
      <i class="bi bi-receipt"></i> Cetak Kwitansi
    </a>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <div class="grid-3">
    <div>
      <div style="font-size:0.75rem; color:var(--text-3); font-weight:700;">SKPD, SUMBER DANA &amp; PPTK</div>
      <div style="font-weight:700; margin-top:3px;">
        <?= esc($header['nama_skpd']) ?>
        <?php $sdHdr = $header['sumber_dana'] ?? 'APBD'; ?>
        <span class="badge <?= $sdHdr === 'BLUD' ? 'badge-warning' : 'badge-info' ?>" style="font-size:0.68rem; margin-left:4px;"><?= esc($sdHdr) ?></span>
      </div>
      <div style="font-size:0.83rem; color:var(--text-2);">PPTK: <?= esc($header['nama_pptk'] ?: '-') ?></div>
    </div>
    <div>
      <div style="font-size:0.75rem; color:var(--text-3); font-weight:700;">DASAR PEMBAYARAN & TANGGAL</div>
      <div style="font-weight:600; margin-top:3px;"><?= esc($header['dasar_pembayaran'] ?: '-') ?></div>
      <div style="font-size:0.83rem; color:var(--text-2);">Tanggal Bayar: <?= tgl_indo($header['payment_date']) ?></div>
    </div>
    <div style="background:var(--accent-soft); padding:12px 16px; border-radius:var(--radius-sm);">
      <div style="font-size:0.75rem; color:var(--accent); font-weight:700;">TOTAL GAJI SUSULAN (<?= (int) $header['total_employees'] ?> ORANG)</div>
      <div style="font-size:1.35rem; font-weight:800; color:var(--accent);"><?= rupiah($header['total_amount']) ?></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:45px;">No</th>
          <th>Nama Pegawai & NIP</th>
          <th>Periode Susulan</th>
          <th class="text-right">Gaji Pokok</th>
          <th class="text-right">Pajak</th>
          <th class="text-right">IWP / BPJS</th>
          <th class="text-right">Potongan</th>
          <th class="text-right">Jumlah Bersih</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($details as $i => $d): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td>
            <div style="font-weight:700;">
              <?= esc($d['nama']) ?>
              <?php $sdEmp = $d['sumber_dana'] ?? ($header['sumber_dana'] ?? 'APBD'); ?>
              <span class="badge <?= $sdEmp === 'BLUD' ? 'badge-warning' : 'badge-info' ?>" style="font-size:0.62rem; padding:1px 5px; margin-left:4px;"><?= esc($sdEmp) ?></span>
            </div>
            <div style="font-size:0.76rem; color:var(--text-3);">NIP: <?= esc($d['nip']) ?></div>
          </td>
          <td><span class="badge badge-info"><?= bulan_indo((int) $d['periode_month']) ?> <?= (int) $d['periode_year'] ?></span></td>
          <td class="text-right"><?= rupiah($d['gaji_pokok']) ?></td>
          <td class="text-right"><?= rupiah($d['pajak']) ?></td>
          <td class="text-right"><?= rupiah($d['iwp']) ?></td>
          <td class="text-right"><?= rupiah($d['potongan']) ?></td>
          <td class="text-right" style="font-weight:800; color:var(--success);"><?= rupiah($d['total_amount']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

