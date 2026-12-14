<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $sumEmp = 0;
  $sumAmt = 0.0;
  foreach ($list as $it) {
      $sumEmp += (int) $it['total_employees'];
      $sumAmt += (float) $it['total_amount'];
  }
?>
<div class="page-header">
  <div>
    <h1 class="page-title">Modul Tunjangan Hari Raya (THR) Keagamaan</h1>
    <p class="page-desc">Rekapitulasi pencairan THR Keagamaan PPPK Paruh Waktu — Tahun Anggaran <?= (int) $activeYear ?></p>
  </div>
  <?php if ($canAction('create', 'thr')): ?>
  <a href="<?= site_url('thr/create') ?>" class="btn btn-primary">
    <i class="bi bi-plus-circle"></i> Proses THR Baru
  </a>
  <?php endif; ?>
</div>

<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(235px, 1fr));">
  <div class="stat-card">
    <div class="stat-icon amber"><i class="bi bi-stars"></i></div>
    <div>
      <div class="stat-value"><?= number_format(count($list), 0, ',', '.') ?></div>
      <div class="stat-label">Daftar SPJ THR</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon indigo"><i class="bi bi-people"></i></div>
    <div>
      <div class="stat-value"><?= number_format($sumEmp, 0, ',', '.') ?></div>
      <div class="stat-label">Total Penerima THR</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon emerald"><i class="bi bi-cash-coin"></i></div>
    <div>
      <div class="stat-value nominal" title="<?= rupiah($sumAmt) ?>"><?= rupiah($sumAmt) ?></div>
      <div class="stat-label" title="Total Realisasi THR">Total Realisasi THR</div>
    </div>
  </div>
</div>

<div class="card">
  <form method="get" action="<?= site_url('thr') ?>" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px; align-items:flex-end;">
    <?php if (! empty($canFilterSkpd)): ?>
    <div style="flex:1; min-width:240px;">
      <label class="form-label">Filter SKPD</label>
      <select name="skpd_id" class="form-select">
        <option value="">-- Semua SKPD dalam Kewenangan --</option>
        <?php foreach ($skpdList as $s): ?>
          <option value="<?= (int) $s['id_skpd'] ?>" <?= (int) $filterSkpd === (int) $s['id_skpd'] ? 'selected' : '' ?>>
            <?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="width:165px;">
      <label class="form-label">Sumber Dana</label>
      <select name="sumber_dana" class="form-select">
        <option value="">-- Semua Dana --</option>
        <option value="APBD" <?= ($filterSumberDana ?? '') === 'APBD' ? 'selected' : '' ?>>APBD Murni</option>
        <option value="BLUD" <?= ($filterSumberDana ?? '') === 'BLUD' ? 'selected' : '' ?>>BLUD</option>
      </select>
    </div>
    <?php endif; ?>

    <div style="flex:1; min-width:220px;">
      <label class="form-label">Pencarian</label>
      <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" placeholder="Cari SKPD / Sub-Kegiatan / Penerima...">
    </div>

    <div style="display:flex; gap:8px;">
      <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
      <?php if ($search !== '' || $filterSkpd || ! empty($filterSumberDana)): ?>
        <a href="<?= site_url('thr') ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:45px;">No</th>
          <th>Tanggal Bayar</th>
          <th>SKPD & Sub-Kegiatan</th>
          <th>Metode Hitung</th>
          <th>Status SP2D</th>
          <th class="text-center">Penerima</th>
          <th class="text-right">Total Dibayarkan</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($list)): ?>
        <tr>
          <td colspan="8" class="text-center" style="padding:28px; color:var(--text-3);">Belum ada data pembayaran THR Keagamaan pada TA <?= (int) $activeYear ?>.</td>
        </tr>
        <?php else: ?>
          <?php foreach ($list as $i => $row): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= tgl_indo($row['payment_date']) ?></td>
            <td>
              <div style="font-weight:700; font-size:0.83rem;">
                <?= esc($row['nama_skpd']) ?>
                <?php $sd = $row['sumber_dana'] ?? 'APBD'; ?>
                <span class="badge <?= $sd === 'BLUD' ? 'badge-warning' : 'badge-info' ?>" style="font-size:0.65rem; padding:1px 6px; margin-left:4px;"><?= esc($sd) ?></span>
              </div>
              <div style="font-size:0.76rem; color:var(--text-3);"><?= esc($row['kode_sub_giat']) ?> — <?= esc($row['nama_sub_giat']) ?></div>
            </td>
            <td>
              <?php if ($row['jenis_perhitungan'] === 'fix'): ?>
                <span class="badge badge-info">Nominal Fix (<?= rupiah($row['nilai_fix']) ?>)</span>
              <?php else: ?>
                <span class="badge badge-warning">Proporsional (n/12)</span>
              <?php endif; ?>
            </td>
            <td>
              <?= workflow_badge($row['workflow_status'] ?? 'draft') ?>
              <?php if (! empty($row['no_sp2d'])): ?>
                <div style="font-size:0.72rem; color:var(--text-3); margin-top:2px;">SP2D: <?= esc($row['no_sp2d']) ?></div>
              <?php endif; ?>
            </td>
            <td class="text-center"><strong><?= (int) $row['total_employees'] ?></strong> org</td>
            <td class="text-right" style="font-weight:800; color:var(--success);"><?= rupiah($row['total_amount']) ?></td>
            <td class="text-center">
              <div style="display:inline-flex; gap:5px;">
                <a href="<?= site_url('thr/detail/' . $row['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-eye"></i> Detail</a>
                <?php if ($canAction('export', 'thr')): ?>
                <a href="<?= site_url('thr/print-daftar/' . $row['id']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Daftar"><i class="bi bi-printer"></i></a>
                <a href="<?= site_url('thr/print-rekap/' . $row['id']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Rekap (Kulit Gaji)"><i class="bi bi-file-earmark-text"></i></a>
                <?php endif; ?>
                <?php if (($row['workflow_status'] ?? 'draft') !== 'sp2d' && $canAction('delete', 'thr')): ?>
                <form action="<?= site_url('thr/delete/' . $row['id']) ?>" method="post" onsubmit="return confirm('Hapus pembayaran THR ini?');" style="margin:0;">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

