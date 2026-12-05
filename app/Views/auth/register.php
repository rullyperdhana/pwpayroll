<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Operator - PW-PAYROLL</title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-kalsel.png?v=' . APP_VERSION) ?>">
  <link rel="shortcut icon" href="<?= base_url('favicon.ico?v=' . APP_VERSION) ?>">
  <link rel="apple-touch-icon" href="<?= base_url('assets/img/logo-kalsel.png?v=' . APP_VERSION) ?>">
  <script>
    (function () {
      var t = localStorage.getItem('theme') || 'light';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css?v=' . APP_VERSION) ?>">
</head>
<body style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding:32px 16px;">
  <div class="card" style="width:100%; max-width:540px; padding:34px; margin:0;">
    <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
      <div class="logo-badge"><i class="bi bi-wallet2"></i></div>
      <div>
        <h2 style="font-size:1.3rem; font-weight:800;">Pendaftaran Operator SKPD</h2>
        <div style="font-size:0.82rem; color:var(--text-3);">PW-PAYROLL Pemerintah Provinsi Kalimantan Selatan</div>
      </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <span><?= esc(session()->getFlashdata('error')) ?></span></div>
    <?php endif; ?>

    <form action="<?= site_url('register') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Nama Pengguna / NIP</label>
          <input type="text" name="username" class="form-control" value="<?= esc(old('username')) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email Aktif</label>
          <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Satuan Kerja Perangkat Daerah (SKPD)</label>
        <select name="institution" class="form-select" required>
          <option value="">-- Pilih SKPD / Unit Kerja --</option>
          <?php foreach ($skpdList as $s): ?>
            <option value="<?= (int) $s['id_skpd'] ?>" <?= old('institution') == $s['id_skpd'] ? 'selected' : '' ?>>
              <?= esc($s['label_hirarki'] ?? ($s['kode_skpd'] . ' - ' . $s['nama_skpd'])) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Kata Sandi</label>
        <input type="password" name="password" class="form-control" minlength="8" placeholder="Min. 8 karakter (Huruf Besar, Kecil & Angka)" required>
        <div style="font-size:0.74rem; color:var(--text-3); margin-top:4px;">Wajib minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, dan angka.</div>
      </div>

      <div class="form-group">
        <label class="form-label">Unggah SK Penunjukan / Surat Tugas (PDF, DOC, JPG maks. 5 MB)</label>
        <input type="file" name="upload_file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%; padding:11px; margin-top:6px;">
        <i class="bi bi-send"></i> Kirim Permohonan Pendaftaran
      </button>
    </form>

    <div style="border-top:1px solid var(--border); margin-top:20px; padding-top:16px; text-align:center; font-size:0.86rem;">
      <a href="<?= site_url('login') ?>"><i class="bi bi-arrow-left"></i> Kembali ke halaman Masuk</a>
    </div>
  </div>
</body>
</html>

