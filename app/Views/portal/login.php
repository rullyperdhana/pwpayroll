<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Portal Mandiri Pegawai PPPK-PW') ?></title>
  <script>
    (function () {
      var t = null;
      try { t = localStorage.getItem('theme'); } catch (e) {}
      if (!t) t = (window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
  <style>
    .portal-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 28px 18px; background: radial-gradient(circle at top right, rgba(79,70,229,0.12), transparent 55%), var(--bg); }
    .portal-card { width: 100%; max-width: 460px; background: var(--surface); border: 1px solid var(--border); border-radius: 18px; padding: 34px; box-shadow: var(--shadow); }
  </style>
</head>
<body>
  <main class="portal-wrap">
    <div class="portal-card">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
        <div style="display:flex; align-items:center; gap:10px;">
          <div style="width:42px; height:42px; border-radius:12px; display:grid; place-items:center; background:linear-gradient(135deg,#059669,#10B981); color:#fff; font-size:1.2rem;">
            <i class="bi bi-person-vcard"></i>
          </div>
          <div>
            <div style="font-weight:800; font-size:1.05rem;">PORTAL MANDIRI PPPK-PW</div>
            <div style="font-size:0.75rem; color:var(--text-3);">Pemerintah Provinsi Kalimantan Selatan</div>
          </div>
        </div>
        <a href="<?= site_url('login') ?>" class="btn btn-sm btn-secondary" title="Login Operator SKPD">
          <i class="bi bi-shield-lock"></i> Operator
        </a>
      </div>

      <h1 style="font-size:1.3rem; font-weight:800; margin-bottom:6px;">Unduh Slip Gaji &amp; SKP Resmi</h1>
      <p style="font-size:0.84rem; color:var(--text-3); margin-bottom:20px; line-height:1.5;">
        Layanan mandiri bagi Pegawai PPPK Paruh Waktu Pemprov Kalsel untuk melihat rincian penghasilan, mengunduh Slip Gaji ber-QR Code, dan mencetak Surat Keterangan Penghasilan (SKP).
      </p>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <span><?= esc(session()->getFlashdata('error')) ?></span></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><i class="bi bi-check-circle"></i> <span><?= esc(session()->getFlashdata('success')) ?></span></div>
      <?php endif; ?>

      <form action="<?= site_url('portal-pegawai/login') ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label">NIP PPPK Paruh Waktu (18 Digit) <span style="color:var(--error);">*</span></label>
          <input type="text" name="nip" class="form-control" value="<?= esc(old('nip')) ?>" placeholder="Contoh: 199005142025211002" required autofocus>
        </div>

        <div class="form-group">
          <label class="form-label">Tanggal Lahir atau NIK KTP <span style="color:var(--error);">*</span></label>
          <input type="text" name="credential" class="form-control" placeholder="YYYY-MM-DD (mis. 1990-05-14) atau 16 digit NIK" required>
          <div style="font-size:0.74rem; color:var(--text-3); margin-top:4px;">
            Ketik tanggal lahir format <code>YYYY-MM-DD</code> / <code>DD-MM-YYYY</code> atau 16 digit NIK KTP Anda.
          </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%; padding:11px; font-size:0.94rem; margin-top:6px;">
          <i class="bi bi-box-arrow-in-right"></i> Masuk Portal Pegawai
        </button>
      </form>

      <div style="margin-top:14px; text-align:center;">
        <a href="<?= site_url('aktivasi-rekening') ?>" class="btn btn-outline-primary" style="width:100%; padding:10px; font-size:0.86rem; font-weight:700;">
          <i class="bi bi-bank2"></i> Aktivasi &amp; Ubah Rekening Bank Kalsel
        </a>
      </div>

      <div style="border-top:1px solid var(--border); margin-top:18px; padding-top:14px; display:flex; justify-content:space-between; font-size:0.8rem;">
        <a href="<?= site_url('verify-slip') ?>"><i class="bi bi-qr-code-scan"></i> Cek Keaslian Slip QR</a>
        <a href="<?= site_url('login') ?>">Login Operator SKPD &rarr;</a>
      </div>
      <div style="text-align:center; font-size:0.72rem; color:var(--text-3); margin-top:12px;">
        PW-PAYROLL <?= app_version() ?> &middot; Pemprov Kalsel
      </div>
    </div>
  </main>
</body>
</html>

