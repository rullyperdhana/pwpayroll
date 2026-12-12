<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $isForcePwd = ((int) session('must_change_password') === 1) || (($_GET['force_pwd'] ?? '') === '1'); ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Profil &amp; Keamanan Akun</h1>
    <p class="page-desc">Informasi pengguna aktif dan pembaruan kata sandi sesuai kebijakan keamanan</p>
  </div>
</div>

<?php if ($isForcePwd): ?>
<div class="alert alert-warning" style="display:flex; align-items:flex-start; gap:12px; margin-bottom:18px; border-left:4px solid var(--warning);">
  <i class="bi bi-shield-exclamation" style="font-size:1.35rem; flex-shrink:0; margin-top:2px;"></i>
  <div>
    <div style="font-weight:800; margin-bottom:2px;">Wajib Ganti Kata Sandi Sebelum Melanjutkan</div>
    <div style="font-size:0.84rem; line-height:1.45;">
      Akun Anda menggunakan kata sandi awal atau baru saja direset oleh Administrator. Silakan buat kata sandi baru yang kuat di sebelah kanan agar seluruh menu aplikasi dapat diakses kembali.
    </div>
  </div>
</div>
<?php endif; ?>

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

  <div class="card" style="<?= $isForcePwd ? 'border:2px solid var(--warning);' : '' ?>">
    <h3 style="font-size:1.05rem; font-weight:700; margin-bottom:12px;">
      <i class="bi bi-shield-lock-fill" style="color:var(--accent);"></i> Ubah Kata Sandi
    </h3>
    <form action="<?= site_url('profile/password') ?>" method="post" id="changePwdForm">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Kata Sandi Saat Ini</label>
        <input type="password" name="current_password" class="form-control" autocomplete="current-password" required>
      </div>
      <div class="form-group">
        <label class="form-label">Kata Sandi Baru</label>
        <input type="password" name="new_password" id="newPwdInput" class="form-control" minlength="8" autocomplete="new-password" placeholder="Min. 8 karakter (Huruf Besar, Kecil, Angka & Simbol)" required>
        <div id="pwdPolicyChecklist" style="display:grid; grid-template-columns:1fr 1fr; gap:4px 12px; margin-top:8px; padding:10px 12px; border-radius:var(--radius-sm); background:var(--field); border:1px solid var(--border); font-size:0.75rem; color:var(--text-3);">
          <div id="chkLen"><i class="bi bi-circle"></i> Minimal 8 karakter</div>
          <div id="chkUpper"><i class="bi bi-circle"></i> Huruf besar (A-Z)</div>
          <div id="chkLower"><i class="bi bi-circle"></i> Huruf kecil (a-z)</div>
          <div id="chkNum"><i class="bi bi-circle"></i> Angka (0-9)</div>
          <div id="chkSym" style="grid-column:1 / -1;"><i class="bi bi-circle"></i> Simbol (!@#$%^&amp;* dll.)</div>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Konfirmasi Kata Sandi Baru</label>
        <input type="password" name="confirm_password" id="confirmPwdInput" class="form-control" minlength="8" autocomplete="new-password" required>
        <div id="chkMatch" style="font-size:0.74rem; margin-top:4px; display:none;"></div>
      </div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-shield-lock"></i> Simpan Kata Sandi Baru</button>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  var np = document.getElementById('newPwdInput');
  var cp = document.getElementById('confirmPwdInput');
  var cLen   = document.getElementById('chkLen');
  var cUpper = document.getElementById('chkUpper');
  var cLower = document.getElementById('chkLower');
  var cNum   = document.getElementById('chkNum');
  var cSym   = document.getElementById('chkSym');
  var cMatch = document.getElementById('chkMatch');

  function setRule(el, ok, label) {
    if (!el) return;
    el.style.color = ok ? 'var(--success)' : 'var(--text-3)';
    el.style.fontWeight = ok ? '700' : '400';
    el.innerHTML = '<i class="bi ' + (ok ? 'bi-check-circle-fill' : 'bi-circle') + '"></i> ' + label;
  }

  function checkRules() {
    var v = np ? np.value : '';
    setRule(cLen,   v.length >= 8,            'Minimal 8 karakter');
    setRule(cUpper, /[A-Z]/.test(v),          'Huruf besar (A-Z)');
    setRule(cLower, /[a-z]/.test(v),          'Huruf kecil (a-z)');
    setRule(cNum,   /[0-9]/.test(v),          'Angka (0-9)');
    setRule(cSym,   /[^A-Za-z0-9\s]/.test(v), 'Simbol (!@#$%^&* dll.)');
    checkMatch();
  }

  function checkMatch() {
    if (!cp || !cMatch) return;
    if (!cp.value) { cMatch.style.display = 'none'; return; }
    cMatch.style.display = 'block';
    if (np && np.value === cp.value) {
      cMatch.style.color = 'var(--success)';
      cMatch.innerHTML = '<i class="bi bi-check-circle-fill"></i> Konfirmasi kata sandi cocok.';
    } else {
      cMatch.style.color = 'var(--error)';
      cMatch.innerHTML = '<i class="bi bi-x-circle-fill"></i> Konfirmasi kata sandi belum cocok.';
    }
  }

  if (np) np.addEventListener('input', checkRules);
  if (cp) cp.addEventListener('input', checkMatch);
})();
</script>
<?= $this->endSection() ?>
