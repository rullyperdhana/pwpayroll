<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $wf = $header['workflow_status'] ?? 'draft';
  $missingRekCount = 0;
  foreach ($details as $dt) {
      if (empty($dt['no_rekening'])) {
          $missingRekCount++;
      }
  }
?>
<div class="page-header">
  <div>
    <h1 class="page-title">
      Rincian THR Keagamaan — TA <?= (int) $header['year'] ?>
      <span style="margin-left:8px; vertical-align:middle;"><?= workflow_badge($wf) ?></span>
    </h1>
    <p class="page-desc"><?= esc($header['nama_skpd']) ?> · <?= esc($header['kode_sub_giat']) ?> — <?= esc($header['nama_sub_giat']) ?></p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <a href="<?= site_url('thr') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    <a href="<?= site_url('thr/print-daftar/' . $header['id']) ?>" target="_blank" class="btn btn-primary">
      <i class="bi bi-printer"></i> Cetak Daftar THR
    </a>
    <a href="<?= site_url('thr/export-bank/' . $header['id']) ?>" class="btn btn-success">
      <i class="bi bi-bank"></i> Export CMS Bank Kalsel
    </a>
  </div>
</div>

<?php if ($missingRekCount > 0): ?>
<div class="alert alert-warning">
  <i class="bi bi-exclamation-triangle-fill"></i>
  <span>Terdapat <strong><?= $missingRekCount ?> pegawai</strong> dalam daftar ini yang belum memiliki Nomor Rekening Bank Kalsel pada Master Pegawai.</span>
</div>
<?php endif; ?>

<div class="card">
  <div class="grid-3">
    <div>
      <div style="font-size:0.75rem; color:var(--text-3); font-weight:700; text-transform:uppercase;">SKPD & PPTK</div>
      <div style="font-weight:700; margin-top:3px;"><?= esc($header['nama_skpd']) ?></div>
      <div style="font-size:0.83rem; color:var(--text-2);">PPTK: <?= esc($header['nama_pptk'] ?: '-') ?></div>
    </div>
    <div>
      <div style="font-size:0.75rem; color:var(--text-3); font-weight:700; text-transform:uppercase;">Metode & Tanggal Bayar</div>
      <div style="font-weight:700; margin-top:3px;">
        <?= $header['jenis_perhitungan'] === 'fix' ? 'Nominal Fix (' . rupiah($header['nilai_fix']) . ')' : 'Proporsional Masa Kerja' ?>
      </div>
      <div style="font-size:0.83rem; color:var(--text-2);">Tanggal: <?= tgl_indo($header['payment_date']) ?></div>
    </div>
    <div style="background:var(--accent-soft); padding:12px 16px; border-radius:var(--radius-sm);">
      <div style="font-size:0.75rem; color:var(--accent); font-weight:700;">TOTAL THR KEAGAMAAN (<?= (int) $header['total_employees'] ?> ORANG)</div>
      <div style="font-size:1.35rem; font-weight:800; color:var(--accent);"><?= rupiah($header['total_amount']) ?></div>
    </div>
  </div>
</div>

<div class="card">
  <h3 style="font-size:0.95rem; font-weight:700; margin-bottom:12px;"><i class="bi bi-diagram-3"></i> Status Pencairan & Dokumen SP2D THR</h3>
  <form action="<?= site_url('thr/workflow/' . $header['id']) ?>" method="post" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
    <?= csrf_field() ?>
    <div style="min-width:220px;">
      <label class="form-label">Status Pencairan</label>
      <select name="workflow_status" class="form-select">
        <option value="draft" <?= $wf === 'draft' ? 'selected' : '' ?>>1. Draft Operator</option>
        <option value="verified" <?= $wf === 'verified' ? 'selected' : '' ?>>2. Terverifikasi Keuangan</option>
        <option value="spm" <?= $wf === 'spm' ? 'selected' : '' ?>>3. SPM Diajukan</option>
        <option value="sp2d" <?= $wf === 'sp2d' ? 'selected' : '' ?>>4. SP2D Cair Bank Kalsel</option>
      </select>
    </div>
    <div style="flex:1; min-width:200px;">
      <label class="form-label">Nomor SP2D</label>
      <input type="text" name="no_sp2d" class="form-control" value="<?= esc($header['no_sp2d'] ?? '') ?>" placeholder="Nomor SP2D BPKAD">
    </div>
    <div style="width:170px;">
      <label class="form-label">Tanggal SP2D</label>
      <input type="date" name="tgl_sp2d" class="form-control" value="<?= esc($header['tgl_sp2d'] ?? '') ?>">
    </div>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Status</button>
  </form>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:45px;">No</th>
          <th>Nama Pegawai & NIP</th>
          <th>Rekening Bank</th>
          <th>Jabatan / Gol</th>
          <th class="text-right">Gapok Acuan</th>
          <th class="text-center">Bulan Kerja</th>
          <th class="text-right">THR Bruto</th>
          <th class="text-right">Pajak</th>
          <th class="text-right">Bersih Diterima</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($details as $i => $d): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td>
            <div style="font-weight:700;"><?= esc($d['nama']) ?></div>
            <div style="font-size:0.76rem; color:var(--text-3);">NIP: <?= esc($d['nip']) ?></div>
          </td>
          <td style="font-size:0.8rem;">
            <?php if (! empty($d['no_rekening'])): ?>
              <div style="font-weight:600;"><?= esc($d['nama_bank'] ?: 'BANK KALSEL') ?></div>
              <code><?= esc($d['no_rekening']) ?></code>
            <?php else: ?>
              <span class="badge badge-warning">Belum diisi</span>
            <?php endif; ?>
          </td>
          <td><?= esc($d['jabatan'] ?: '-') ?> <?= $d['golru'] ? '(' . esc($d['golru']) . ')' : '' ?></td>
          <td class="text-right"><?= rupiah($d['gaji_pokok']) ?></td>
          <td class="text-center"><?= (float) $d['bulan_kerja'] ?> bln</td>
          <td class="text-right"><?= rupiah($d['thr_bruto']) ?></td>
          <td class="text-right"><?= rupiah($d['pajak']) ?></td>
          <td class="text-right" style="font-weight:800; color:var(--success);"><?= rupiah($d['total_amount']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

