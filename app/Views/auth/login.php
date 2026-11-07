<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - PW-PAYROLL</title>
  <script>
    (function () {
      var t = null;
      try { t = localStorage.getItem('theme'); } catch (e) {}
      if (!t) t = (window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
  <style>
    .auth-grid { min-height: 100vh; display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr); }
    .brand-panel {
      position: relative; overflow: hidden; display: flex; flex-direction: column;
      justify-content: space-between; padding: 48px 56px; color: #fff;
      background: linear-gradient(145deg, #4F46E5 0%, #6366F1 45%, #8B5CF6 100%);
    }
    .brand-panel::before, .brand-panel::after {
      content: ''; position: absolute; border-radius: 50%; background: rgba(255,255,255,.08);
    }
    .brand-panel::before { width: 420px; height: 420px; right: -140px; top: -120px; }
    .brand-panel::after  { width: 300px; height: 300px; left: -100px; bottom: -110px; }
    .brand-panel > * { position: relative; z-index: 1; }
    .auth-panel { display: flex; align-items: center; justify-content: center; padding: 36px 24px; }
    .auth-card {
      width: 100%; max-width: 440px; background: var(--surface); border: 1px solid var(--border);
      border-radius: 18px; padding: 36px; box-shadow: var(--shadow);
    }
    @media (max-width: 900px) {
      .auth-grid { grid-template-columns: 1fr; }
      .brand-panel { display: none; }
      .mobile-brand-logo { display: flex !important; }
    }
  </style>
</head>
<body>
  <main class="auth-grid">
    <section class="brand-panel">
      <div style="display:flex; align-items:center; gap:14px; font-weight:800; font-size:1.25rem;">
        <div style="width:48px; height:48px; border-radius:12px; display:grid; place-items:center; background:#fff; border:1px solid rgba(255,255,255,.3); padding:4px; box-shadow:0 4px 12px rgba(0,0,0,0.12);">
          <img src="<?= esc(get_report_logo_url()) ?>" alt="Logo Pemprov Kalsel" style="max-height:38px; max-width:38px; object-fit:contain;">
        </div>
        <div>
          <div>PW-PAYROLL</div>
          <div style="font-size:0.78rem; font-weight:500; opacity:.9;">Pemerintah Provinsi Kalimantan Selatan</div>
        </div>
      </div>

      <div>
        <h1 style="font-size:clamp(1.8rem,2.6vw,2.35rem); font-weight:800; line-height:1.2; letter-spacing:-.03em; margin-bottom:14px;">
          Sistem Pembayaran Gaji PPPK Paruh Waktu
        </h1>
        <p style="font-size:1rem; line-height:1.65; color:rgba(255,255,255,.85);">
          Platform terpadu penatausahaan belanja pegawai, daftar pembayaran gaji bulanan, Gaji Ke-13, gaji susulan, serta pencetakan SPTJM dan Kwitansi SKPD se-Provinsi Kalimantan Selatan.
        </p>
      </div>

      <div style="font-size:0.82rem; opacity:.85; display:flex; justify-content:space-between; align-items:center;">
        <span>&copy; <?= date('Y') ?> Pemerintah Provinsi Kalimantan Selatan</span>
        <span style="background:rgba(255,255,255,.18); padding:3px 9px; border-radius:999px; font-weight:700; font-size:0.75rem;">PW-PAYROLL <?= app_version() ?></span>
      </div>
    </section>

    <section class="auth-panel">
      <div class="auth-card">
        <div class="mobile-brand-logo" style="display:none; align-items:center; gap:12px; margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid var(--border);">
          <div style="width:42px; height:42px; border-radius:10px; background:#fff; border:1px solid var(--border); display:grid; place-items:center; padding:4px;">
            <img src="<?= esc(get_report_logo_url()) ?>" alt="Logo Pemprov Kalsel" style="max-height:34px; max-width:34px; object-fit:contain;">
          </div>
          <div>
            <div style="font-weight:800; font-size:1.05rem; line-height:1.2;">PW-PAYROLL</div>
            <div style="font-size:0.75rem; color:var(--text-3);">Pemprov Kalimantan Selatan</div>
          </div>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
          <h2 style="font-size:1.5rem; font-weight:800; letter-spacing:-.02em;">Selamat Datang</h2>
          <button type="button" id="theme-toggle" class="btn btn-secondary btn-icon" title="Ganti Tema">
            <i class="bi bi-moon-stars"></i>
          </button>
        </div>
        <p style="color:var(--text-3); font-size:0.88rem; margin-bottom:24px;">Masuk menggunakan NIP atau akun operator SKPD Anda</p>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <span><?= esc(session()->getFlashdata('error')) ?></span></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success"><i class="bi bi-check-circle"></i> <span><?= esc(session()->getFlashdata('success')) ?></span></div>
        <?php endif; ?>

        <form action="<?= site_url('login') ?>" method="post">
          <?= csrf_field() ?>
          <div class="form-group">
            <label class="form-label" for="username">Nama Pengguna / NIP</label>
            <input type="text" id="username" name="username" class="form-control" value="<?= esc(old('username')) ?>" placeholder="Contoh: 198501012010011001 atau username" required autofocus>
          </div>

          <div class="form-group">
            <label class="form-label" for="password">Kata Sandi</label>
            <div style="position:relative;">
              <input type="password" id="password" name="password" class="form-control" style="padding-right:42px;" placeholder="Masukkan kata sandi" required>
              <button type="button" id="toggle-pwd" style="position:absolute; right:12px; top:9px; background:none; border:none; color:var(--text-3); cursor:pointer;">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="login_year">Tahun Anggaran</label>
            <select id="login_year" name="login_year" class="form-select" required>
              <?php for ($y = 2028; $y >= 2027; $y--): ?>
                <option value="<?= $y ?>" <?= $y === 2027 ? 'selected' : '' ?>><?= $y ?></option>
              <?php endfor; ?>
            </select>
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%; padding:11px; font-size:0.95rem; margin-top:6px;">
            <i class="bi bi-box-arrow-in-right"></i> Masuk
          </button>
        </form>

        <div style="border-top:1px solid var(--border); margin-top:22px; padding-top:16px; display:flex; flex-direction:column; gap:10px;">
          <a href="<?= site_url('portal-pegawai') ?>" class="btn btn-secondary" style="width:100%; justify-content:center;">
            <i class="bi bi-person-vcard" style="color:var(--success);"></i> Portal Slip Gaji &amp; SKP Pegawai PPPK-PW
          </a>
          <div style="text-align:center; font-size:0.84rem; color:var(--text-2);">
            <?php if (($allowRegistration ?? '1') === '1'): ?>
              Operator SKPD baru? <a href="<?= site_url('register') ?>" style="font-weight:700;"><i class="bi bi-person-plus"></i> Daftar Akun Operator</a>
              &middot;
            <?php else: ?>
              <span class="badge" style="background:var(--field); color:var(--text-3); font-size:0.75rem; border:1px solid var(--border);" title="Pendaftaran mandiri dinonaktifkan Superadmin"><i class="bi bi-lock-fill"></i> Pendaftaran Operator Ditutup</span>
              &middot;
            <?php endif; ?>
            <a href="<?= site_url('verify-slip') ?>">Cek QR Slip</a>
          </div>
          <div style="text-align:center; font-size:0.73rem; color:var(--text-3); margin-top:4px;">
            PW-PAYROLL <?= app_version() ?> (Rilis: <?= app_build_date() ?>)
          </div>
        </div>
      </div>
    </section>
  </main>

  <script>
    (function () {
      var html = document.documentElement;
      var tBtn = document.getElementById('theme-toggle');
      function sync() { tBtn.firstElementChild.className = html.getAttribute('data-theme') === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars'; }
      sync();
      tBtn.addEventListener('click', function () {
        var next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        try { localStorage.setItem('theme', next); } catch (e) {}
        sync();
      });

      var pwd = document.getElementById('password');
      var eye = document.getElementById('toggle-pwd');
      eye.addEventListener('click', function () {
        var show = pwd.type === 'password';
        pwd.type = show ? 'text' : 'password';
        eye.firstElementChild.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
      });
    })();
  </script>
</body>
</html>

