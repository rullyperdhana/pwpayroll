<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Master Kegiatan & Sub-Kegiatan APBD</h1>
    <p class="page-desc">Referensi nomenklatur Kegiatan (<?= count($giatList) ?> giat) dan Sub-Kegiatan APBD Pemprov Kalimantan Selatan</p>
  </div>
</div>

<div class="card">
  <form method="get" action="<?= site_url('kegiatan') ?>" style="display:flex; gap:10px; margin-bottom:16px; max-width:540px;">
    <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" placeholder="Cari kode atau nama kegiatan / sub-kegiatan...">
    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
    <?php if ($search !== ''): ?>
      <a href="<?= site_url('kegiatan') ?>" class="btn btn-secondary">Reset</a>
    <?php endif; ?>
  </form>

  <div style="font-size:0.8rem; color:var(--text-3); margin-bottom:10px;">
    Menampilkan maksimal 150 Sub-Kegiatan pertama sesuai kata kunci pencarian.
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:50px;">No</th>
          <th>Kode Kegiatan</th>
          <th>Nama Kegiatan</th>
          <th>Kode Sub-Kegiatan</th>
          <th>Nama Sub-Kegiatan</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($subList as $i => $s): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><code><?= esc($s['kode_giat']) ?></code></td>
          <td><?= esc($s['nama_giat']) ?></td>
          <td><code><?= esc($s['kode_sub_giat']) ?></code></td>
          <td style="font-weight:600;"><?= esc($s['nama_sub_giat']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

