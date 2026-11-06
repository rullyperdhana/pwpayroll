<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Modul Gaji Susulan / Rapel PPPK-PW</h1>
    <p class="page-desc">Pembayaran gaji susulan atau kekurangan gaji pegawai PPPK Paruh Waktu — TA <?= (int) $activeYear ?></p>
  </div>
  <a href="<?= site_url('gaji-susulan/create') ?>" class="btn btn-primary">
    <i class="bi bi-plus-circle"></i> Buat Gaji Susulan Baru
  </a>
</div>

<div class="card">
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
              <div style="font-weight:700; font-size:0.83rem;"><?= esc($row['nama_skpd']) ?></div>
              <div style="font-size:0.76rem; color:var(--text-3);"><?= esc($row['kode_sub_giat']) ?> — <?= esc($row['nama_sub_giat']) ?></div>
            </td>
            <td><?= esc($row['dasar_pembayaran'] ?: ($row['notes'] ?: '-')) ?></td>
            <td class="text-center"><span class="badge badge-info"><?= (int) $row['total_employees'] ?> org</span></td>
            <td class="text-right" style="font-weight:800; color:var(--success);"><?= rupiah($row['total_amount']) ?></td>
            <td class="text-center">
              <div style="display:inline-flex; gap:5px;">
                <a href="<?= site_url('gaji-susulan/detail/' . $row['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-eye"></i> Detail</a>
                <form action="<?= site_url('gaji-susulan/delete/' . $row['id']) ?>" method="post" onsubmit="return confirm('Hapus pembayaran gaji susulan ini?');" style="margin:0;">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                </form>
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

