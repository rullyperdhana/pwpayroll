<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Modul Gaji Susulan / Rapel PPPK-PW</h1>
    <p class="page-desc">Pembayaran gaji susulan atau kekurangan gaji pegawai PPPK Paruh Waktu — TA <?= (int) $activeYear ?></p>
  </div>
  <?php if ($canAction('create', 'gaji-susulan')): ?>
  <a href="<?= site_url('gaji-susulan/create') ?>" class="btn btn-primary">
    <i class="bi bi-plus-circle"></i> Buat Gaji Susulan Baru
  </a>
  <?php endif; ?>
</div>

<div class="card">
  <?php if (! empty($canFilterSkpd)): ?>
  <form method="get" action="<?= site_url('gaji-susulan') ?>" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:16px; align-items:flex-end;">
    <div style="width:180px;">
      <label class="form-label">Filter Sumber Dana</label>
      <select name="sumber_dana" class="form-select">
        <option value="">-- Semua Dana --</option>
        <option value="APBD" <?= ($filterSumberDana ?? '') === 'APBD' ? 'selected' : '' ?>>APBD Murni</option>
        <option value="BLUD" <?= ($filterSumberDana ?? '') === 'BLUD' ? 'selected' : '' ?>>BLUD</option>
      </select>
    </div>
    <div style="display:flex; gap:8px;">
      <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Terapkan</button>
      <?php if (! empty($filterSumberDana)): ?>
        <a href="<?= site_url('gaji-susulan') ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>
  <?php endif; ?>
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:45px;">No</th>
          <th>Tanggal Bayar</th>
          <th>SKPD & Sub-Kegiatan</th>
          <th>Dasar Pembayaran</th>
          <th class="text-center">Pegawai</th>
          <th class="text-right">Total Dibayarkan</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($list)): ?>
        <tr>
          <td colspan="7" class="text-center" style="padding:28px; color:var(--text-3);">Belum ada transaksi Gaji Susulan pada Tahun Anggaran <?= (int) $activeYear ?>.</td>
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
            <td><?= esc($row['dasar_pembayaran'] ?: ($row['notes'] ?: '-')) ?></td>
            <td class="text-center"><span class="badge badge-info"><?= (int) $row['total_employees'] ?> org</span></td>
            <td class="text-right" style="font-weight:800; color:var(--success);"><?= rupiah($row['total_amount']) ?></td>
            <td class="text-center">
              <div style="display:inline-flex; gap:5px; flex-wrap:wrap; justify-content:center;">
                <a href="<?= site_url('gaji-susulan/detail/' . $row['id']) ?>" class="btn btn-sm btn-primary" title="Lihat Rincian"><i class="bi bi-eye"></i> Detail</a>
                <?php if ($canAction('export', 'gaji-susulan')): ?>
                <a href="<?= site_url('gaji-susulan/print-daftar/' . $row['id']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Daftar Gaji Susulan"><i class="bi bi-printer"></i></a>
                <a href="<?= site_url('gaji-susulan/print-rekap/' . $row['id']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Rekap Kulit (Kulit Gaji)"><i class="bi bi-file-earmark-bar-graph"></i></a>
                <a href="<?= site_url('gaji-susulan/print-kwitansi/' . $row['id']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Kwitansi"><i class="bi bi-receipt"></i></a>
                <?php endif; ?>
                <?php if ($canAction('delete', 'gaji-susulan')): ?>
                <form action="<?= site_url('gaji-susulan/delete/' . $row['id']) ?>" method="post" onsubmit="return confirm('Hapus pembayaran gaji susulan ini?');" style="margin:0;">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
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

