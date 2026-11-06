<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Profil & Keamanan Akun</h1>
    <p class="page-desc">Informasi pengguna aktif dan pembaruan kata sandi</p>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <h3 style="font-size:1.05rem; font-weight:700; margin-bottom:16px;">Informasi Akun</h3>
    <table class="table">
      <tr><th style="width:38%;">Username / NIP</th><td><strong><?= esc($currentUser['username']) ?></strong></td></tr>
      <tr><th>Email</th><td><?= esc($currentUser['email']) ?></td></tr>
      <tr><th>Peran (Role)</th><td><span class="badge badge-info"><?= esc(strtoupper($currentUser['role'])) ?></span></td></tr>
      <tr><th>Instansi / SKPD</th><td><?= esc($currentUser['nama_skpd']) ?></td></tr>
      <tr><th>Tahun Anggaran</th><td><strong><?= (int) $activeYear ?></strong></td></tr>
    </table>
  </div>

  <div class="card">
    <h3 style="font-size:1.05rem; font-weight:700; margin-bottom:16px;">Ubah Kata Sandi</h3>
    <form action="<?= site_url('profile/password') ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Kata Sandi Saat Ini</label>
        <input type="password" name="current_password" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">Kata Sandi Baru</label>
        <input type="password" name="new_password" class="form-control" minlength="6" required>
      </div>
      <div class="form-group">
        <label class="form-label">Konfirmasi Kata Sandi Baru</label>
        <input type="password" name="confirm_password" class="form-control" minlength="6" required>
      </div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-shield-lock"></i> Simpan Kata Sandi Baru</button>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

