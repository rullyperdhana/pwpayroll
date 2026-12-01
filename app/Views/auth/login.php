<?php
  $activeTab = (($_GET['tab'] ?? '') === 'pegawai' || old('nip') !== null) ? 'pegawai' : 'operator';
  $ss        = $sysSettings ?? [];

  $badgeText   = $ss['login_badge_text']    ?? 'Sistem Informasi Penggajian Terintegrasi BPKAD';
  $heroTitle   = $ss['login_hero_title']    ?? 'Sistem Pembayaran Gaji PPPK Paruh Waktu';
  $heroSub     = $ss['login_hero_subtitle'] ?? 'Platform terpadu penatausahaan belanja pegawai, daftar gaji bulanan, THR, Gaji Ke-13, gaji susulan, serta pencetakan Kuitansi, Kulit Gaji, dan SPTJM SKPD se-Provinsi Kalimantan Selatan.';

  $feat1Title  = $ss['login_feat1_title']   ?? 'Multi Sumber Dana (APBD & BLUD)';
  $feat1Desc   = $ss['login_feat1_desc']    ?? 'Pemisahan & konsolidasi otomatis belanja pegawai Kas Daerah (APBD) dan unit BLUD RSUD.';
  $feat2Title  = $ss['login_feat2_title']   ?? 'Integrasi CMS Bank Kalsel';
  $feat2Desc   = $ss['login_feat2_desc']    ?? 'Ekspor batch payroll siap unggah & verifikasi perubahan rekening berlapis anti-fraud.';
  $feat3Title  = $ss['login_feat3_title']   ?? 'Pajak PPh 21 TER & IWP BPJS';
  $feat3Desc   = $ss['login_feat3_desc']    ?? 'Kalkulasi otomatis tarif efektif PP 58/2023 serta potongan IWP 1% berdasar ketentuan UMR.';
  $feat4Title  = $ss['login_feat4_title']   ?? 'Dokumen SPJ & Slip QR Digital';
  $feat4Desc   = $ss['login_feat4_desc']    ?? 'Cetak Kuitansi, Kulit Gaji, SPTJM, Ceklist SPJ, serta Slip Gaji & SKP ber-QR Code.';

  $annEnabled  = ($ss['login_announce_enabled'] ?? '1') === '1';
  $annTitle    = $ss['login_announce_title'] ?? 'Informasi Penatausahaan Gaji PPPK Paruh Waktu:';
  $annText     = $ss['login_announce_text']  ?? 'Pastikan seluruh pegawai penerima gaji telah memiliki Nomor Rekening Aktif Bank Kalsel dan status keaktifan/BUP telah diperbarui sebelum mengajukan verifikasi daftar gaji ke BPKAD.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - PW-PAYROLL Pemprov Kalsel</title>
  <script>
    (function () {
      var t = null;
      try { t = localStorage.getItem('theme'); } catch (e) {}
      if (!t) t = (window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
  <style>
    .auth-grid {
      min-height: 100vh;
      display: grid;
      grid-template-columns: minmax(0, 1.12fr) minmax(0, 1fr);
    }
    .brand-panel {
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 40px 52px;
      color: #fff;
      background: linear-gradient(145deg, #5457E6 0%, #696CFF 52%, #8588FF 100%);
    }
    .brand-panel::before, .brand-panel::after {
      content: '';
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.07);
      pointer-events: none;
    }
    .brand-panel::before { width: 440px; height: 440px; right: -150px; top: -130px; }
    .brand-panel::after  { width: 320px; height: 320px; left: -110px; bottom: -120px; }
    .brand-panel > * { position: relative; z-index: 1; }

    /* Live Clock Pill on Brand Panel */
    .brand-clock-pill {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: rgba(255, 255, 255, 0.14);
      border: 1px solid rgba(255, 255, 255, 0.24);
      backdrop-filter: blur(8px);
      padding: 7px 14px;
      border-radius: 999px;
      font-size: 0.78rem;
      font-weight: 600;
      color: #fff;
    }
    .brand-clock-time {
      font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
      font-weight: 800;
      font-size: 0.84rem;
      background: rgba(15, 23, 42, 0.28);
      padding: 2px 8px;
      border-radius: 999px;
      letter-spacing: 0.5px;
    }

    /* Feature Highlights Grid on Left Panel */
    .feature-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
      margin-top: 22px;
    }
    .feature-item {
      background: rgba(255, 255, 255, 0.10);
      border: 1px solid rgba(255, 255, 255, 0.18);
      border-radius: 12px;
      padding: 12px 14px;
      display: flex;
      align-items: flex-start;
      gap: 11px;
      backdrop-filter: blur(6px);
      transition: transform 0.18s ease, background 0.18s ease;
    }
    .feature-item:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: translateY(-2px);
    }
    .feature-icon {
      width: 34px;
      height: 34px;
      border-radius: 9px;
      background: rgba(255, 255, 255, 0.2);
      display: grid;
      place-items: center;
      font-size: 1rem;
      flex-shrink: 0;
    }
    .feature-title {
      font-weight: 700;
      font-size: 0.83rem;
      margin-bottom: 2px;
    }
    .feature-desc {
      font-size: 0.73rem;
      color: rgba(255, 255, 255, 0.82);
      line-height: 1.38;
    }

    /* Official BPKAD Announcement Box */
    .bpkad-announce {
      margin-top: 16px;
      background: rgba(15, 23, 42, 0.24);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-left: 4px solid #34D399;
      border-radius: 12px;
      padding: 12px 15px;
      font-size: 0.77rem;
      line-height: 1.48;
      color: rgba(255, 255, 255, 0.92);
    }

    /* Auth Right Panel */
    .auth-panel {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 28px 24px;
      background: radial-gradient(circle at top right, rgba(79, 70, 229, 0.07), transparent 50%), var(--bg);
    }
    .auth-card {
      width: 100%;
      max-width: 455px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 18px;
      padding: 30px 32px;
      box-shadow: var(--shadow);
    }

    /* Compact Clock Bar Inside Card */
    .card-clock-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: var(--field);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 6px 12px;
      margin-bottom: 18px;
      font-size: 0.75rem;
      color: var(--text-2);
    }
    .card-clock-time {
      font-family: 'SFMono-Regular', Consolas, monospace;
      font-weight: 800;
      color: var(--primary);
      font-size: 0.8rem;
    }

    /* Dual-Tab Switcher */
    .login-tabs {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 6px;
      background: var(--field);
      border: 1px solid var(--border);
      padding: 5px;
      border-radius: 12px;
      margin-bottom: 20px;
    }
    .login-tab-btn {
      border: none;
      background: transparent;
      color: var(--text-2);
      font-size: 0.8rem;
      font-weight: 700;
      padding: 9px 10px;
      border-radius: 8px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      transition: all 0.15s ease;
    }
    .login-tab-btn:hover {
      color: var(--text);
    }
    .login-tab-btn.active {
      background: var(--surface);
      color: var(--primary);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }
    .login-tab-btn.active.tab-pegawai-btn {
      color: #059669;
    }

    /* Caps Lock Warning */
    .capslock-warn {
      display: none;
      align-items: center;
      gap: 6px;
      margin-top: 6px;
      padding: 6px 10px;
      border-radius: 6px;
      background: #FEF3C7;
      border: 1px solid #F59E0B;
      color: #92400E;
      font-size: 0.74rem;
      font-weight: 700;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }
    .spin-icon {
      display: inline-block;
      animation: spin 0.8s linear infinite;
    }

    @media (max-width: 920px) {
      .auth-grid { grid-template-columns: 1fr; }
      .brand-panel { display: none; }
      .mobile-brand-logo { display: flex !important; }
    }
  </style>
</head>
<body>
  <main class="auth-grid">
    <!-- PANEL KIRI: BRANDING, JAM REAL-TIME, FEATURE HIGHLIGHTS & PENGUMUMAN BPKAD -->
    <section class="brand-panel">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div style="display:flex; align-items:center; gap:14px; font-weight:800; font-size:1.22rem;">
          <div style="width:48px; height:48px; border-radius:12px; display:grid; place-items:center; background:#fff; border:1px solid rgba(255,255,255,.3); padding:4px; box-shadow:0 4px 12px rgba(0,0,0,0.12);">
            <img src="<?= esc(get_report_logo_url()) ?>" alt="Logo Pemprov Kalsel" style="max-height:38px; max-width:38px; object-fit:contain;">
          </div>
          <div>
            <div>PW-PAYROLL</div>
            <div style="font-size:0.78rem; font-weight:500; opacity:.9;">Pemerintah Provinsi Kalimantan Selatan</div>
          </div>
        </div>

        <div class="brand-clock-pill" title="Waktu Server & Zona Waktu Kalimantan Selatan (WITA / UTC+8)">
          <i class="bi bi-calendar3"></i>
          <span class="js-live-date">Memuat tanggal...</span>
          <span class="brand-clock-time"><i class="bi bi-clock"></i> <span class="js-live-time">--:--:--</span> WITA</span>
        </div>
      </div>

      <div style="my:auto;">
        <?php if (trim((string) $badgeText) !== ''): ?>
        <div style="display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.16); padding:4px 12px; border-radius:999px; font-size:0.75rem; font-weight:700; margin-bottom:12px;">
          <i class="bi bi-shield-check"></i> <?= esc($badgeText) ?>
        </div>
        <?php endif; ?>
        <h1 style="font-size:clamp(1.7rem,2.4vw,2.2rem); font-weight:800; line-height:1.22; letter-spacing:-.03em; margin-bottom:10px;">
          <?= esc($heroTitle) ?>
        </h1>
        <p style="font-size:0.93rem; line-height:1.6; color:rgba(255,255,255,.86); margin-bottom:0;">
          <?= esc($heroSub) ?>
        </p>

        <!-- 4 Highlight Fitur Utama -->
        <div class="feature-grid">
          <div class="feature-item">
            <div class="feature-icon"><i class="bi bi-diagram-3-fill"></i></div>
            <div>
              <div class="feature-title"><?= esc($feat1Title) ?></div>
              <div class="feature-desc"><?= esc($feat1Desc) ?></div>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon"><i class="bi bi-bank2"></i></div>
            <div>
              <div class="feature-title"><?= esc($feat2Title) ?></div>
              <div class="feature-desc"><?= esc($feat2Desc) ?></div>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon"><i class="bi bi-calculator-fill"></i></div>
            <div>
              <div class="feature-title"><?= esc($feat3Title) ?></div>
              <div class="feature-desc"><?= esc($feat3Desc) ?></div>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon"><i class="bi bi-qr-code-scan"></i></div>
            <div>
              <div class="feature-title"><?= esc($feat4Title) ?></div>
              <div class="feature-desc"><?= esc($feat4Desc) ?></div>
            </div>
          </div>
        </div>

        <!-- Papan Pengumuman & Informasi Layanan -->
        <?php if ($annEnabled && trim((string) $annText) !== ''): ?>
        <div class="bpkad-announce">
          <div style="font-weight:800; font-size:0.8rem; margin-bottom:3px; display:flex; align-items:center; gap:6px; color:#6EE7B7;">
            <i class="bi bi-megaphone-fill"></i> <?= esc($annTitle) ?>
          </div>
          <?= nl2br(esc($annText)) ?>
        </div>
        <?php endif; ?>
      </div>

      <div style="font-size:0.8rem; opacity:.88; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
        <span>&copy; <?= date('Y') ?> Pemerintah Provinsi Kalimantan Selatan</span>
        <span style="background:rgba(255,255,255,.18); padding:3px 10px; border-radius:999px; font-weight:700; font-size:0.74rem;">
          PW-PAYROLL <?= app_version() ?> &middot; <?= app_codename() ?>
        </span>
      </div>
    </section>

    <!-- PANEL KANAN: KARTU LOGIN DUAL-TAB (OPERATOR SKPD & PEGAWAI PPPK-PW) -->
    <section class="auth-panel">
      <div class="auth-card">
        <div class="mobile-brand-logo" style="display:none; align-items:center; gap:12px; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid var(--border);">
          <div style="width:42px; height:42px; border-radius:10px; background:#fff; border:1px solid var(--border); display:grid; place-items:center; padding:4px;">
            <img src="<?= esc(get_report_logo_url()) ?>" alt="Logo Pemprov Kalsel" style="max-height:34px; max-width:34px; object-fit:contain;">
          </div>
          <div>
            <div style="font-weight:800; font-size:1.05rem; line-height:1.2;">PW-PAYROLL</div>
            <div style="font-size:0.75rem; color:var(--text-3);">Pemprov Kalimantan Selatan</div>
          </div>
        </div>

        <!-- Bar Waktu Real-Time WITA -->
        <div class="card-clock-bar">
          <span><i class="bi bi-calendar-event" style="color:var(--primary); margin-right:4px;"></i> <span class="js-live-date">Memuat...</span></span>
          <span class="card-clock-time"><i class="bi bi-clock-history"></i> <span class="js-live-time">--:--:--</span> WITA</span>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
          <h2 id="loginHeading" style="font-size:1.42rem; font-weight:800; letter-spacing:-.02em; margin:0;">
            <?= $activeTab === 'pegawai' ? 'Portal Mandiri Pegawai' : 'Selamat Datang' ?>
          </h2>
          <button type="button" id="theme-toggle" class="btn btn-secondary btn-icon" title="Ganti Tema Terang / Gelap">
            <i class="bi bi-moon-stars"></i>
          </button>
        </div>
        <p id="loginSubheading" style="color:var(--text-3); font-size:0.84rem; margin-bottom:16px;">
          <?= $activeTab === 'pegawai'
              ? 'Unduh Slip Gaji QR, SKP, & kelola rekening Bank Kalsel Anda'
              : 'Masuk menggunakan akun Operator SKPD atau Admin BPKAD' ?>
        </p>

        <!-- Dual-Tab Switcher -->
        <div class="login-tabs" role="tablist">
          <button type="button" id="btnTabOperator" class="login-tab-btn <?= $activeTab === 'operator' ? 'active' : '' ?>" onclick="switchLoginTab('operator')">
            <i class="bi bi-shield-lock-fill"></i> Operator / Admin SKPD
          </button>
          <button type="button" id="btnTabPegawai" class="login-tab-btn tab-pegawai-btn <?= $activeTab === 'pegawai' ? 'active' : '' ?>" onclick="switchLoginTab('pegawai')">
            <i class="bi bi-person-badge-fill"></i> Pegawai PPPK-PW
          </button>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <span><?= esc(session()->getFlashdata('error')) ?></span></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success"><i class="bi bi-check-circle"></i> <span><?= esc(session()->getFlashdata('success')) ?></span></div>
        <?php endif; ?>

        <!-- TAB 1: FORM LOGIN OPERATOR / ADMIN SKPD -->
        <div id="paneOperator" style="display:<?= $activeTab === 'operator' ? 'block' : 'none' ?>;">
          <form action="<?= site_url('login') ?>" method="post" class="js-auth-form">
            <?= csrf_field() ?>
            <div class="form-group">
              <label class="form-label" for="username">Nama Pengguna / NIP Operator</label>
              <input type="text" id="username" name="username" class="form-control" value="<?= esc(old('username')) ?>" placeholder="Contoh: 198501012010011001 atau username" required <?= $activeTab === 'operator' ? 'autofocus' : '' ?>>
            </div>

            <div class="form-group">
              <label class="form-label" for="password">Kata Sandi</label>
              <div style="position:relative;">
                <input type="password" id="password" name="password" class="form-control" style="padding-right:42px;" placeholder="Masukkan kata sandi" required>
                <button type="button" id="toggle-pwd" style="position:absolute; right:12px; top:9px; background:none; border:none; color:var(--text-3); cursor:pointer;" title="Tampilkan / Sembunyikan Kata Sandi">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
              <div id="capsLockWarn" class="capslock-warn">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>Caps Lock sedang aktif — perhatikan huruf besar/kecil sandi Anda.</span>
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

            <button type="submit" class="btn btn-primary js-submit-btn" style="width:100%; padding:11px; font-size:0.94rem; margin-top:4px;">
              <i class="bi bi-box-arrow-in-right"></i> <span>Masuk ke Sistem</span>
            </button>
          </form>

          <div style="border-top:1px solid var(--border); margin-top:18px; padding-top:14px; text-align:center; font-size:0.83rem; color:var(--text-2);">
            <?php if (($allowRegistration ?? '1') === '1'): ?>
              Operator SKPD baru? <a href="<?= site_url('register') ?>" style="font-weight:700;"><i class="bi bi-person-plus"></i> Daftar Akun Operator</a>
              &middot;
            <?php else: ?>
              <span class="badge" style="background:var(--field); color:var(--text-3); font-size:0.74rem; border:1px solid var(--border);" title="Pendaftaran mandiri dinonaktifkan Superadmin"><i class="bi bi-lock-fill"></i> Pendaftaran Operator Ditutup</span>
              &middot;
            <?php endif; ?>
            <a href="<?= site_url('verify-slip') ?>"><i class="bi bi-qr-code-scan"></i> Cek QR Slip</a>
          </div>
        </div>

        <!-- TAB 2: FORM LOGIN PORTAL MANDIRI PEGAWAI PPPK-PW -->
        <div id="panePegawai" style="display:<?= $activeTab === 'pegawai' ? 'block' : 'none' ?>;">
          <form action="<?= site_url('portal-pegawai/login') ?>" method="post" class="js-auth-form">
            <?= csrf_field() ?>
            <input type="hidden" name="from_login_tab" value="1">

            <div class="form-group">
              <label class="form-label" for="portal_nip">NIP PPPK Paruh Waktu (18 Digit) <span style="color:var(--error);">*</span></label>
              <input type="text" id="portal_nip" name="nip" class="form-control" value="<?= esc(old('nip')) ?>" placeholder="Contoh: 199005142025211002" required <?= $activeTab === 'pegawai' ? 'autofocus' : '' ?>>
            </div>

            <div class="form-group">
              <label class="form-label" for="portal_cred">Tanggal Lahir atau NIK KTP <span style="color:var(--error);">*</span></label>
              <input type="text" id="portal_cred" name="credential" class="form-control" placeholder="YYYY-MM-DD (mis. 1990-05-14) atau 16 digit NIK" required>
              <div style="font-size:0.73rem; color:var(--text-3); margin-top:4px;">
                Gunakan tanggal lahir format <code>YYYY-MM-DD</code> / <code>DD-MM-YYYY</code> atau 16 digit NIK KTP Anda.
              </div>
            </div>

            <button type="submit" class="btn btn-success js-submit-btn" style="width:100%; padding:11px; font-size:0.94rem; margin-top:4px; background:#059669; border-color:#059669; color:#fff;">
              <i class="bi bi-person-check-fill"></i> <span>Masuk Portal Pegawai</span>
            </button>
          </form>

          <div style="border-top:1px solid var(--border); margin-top:16px; padding-top:14px; display:flex; flex-direction:column; gap:8px;">
            <a href="<?= site_url('aktivasi-rekening') ?>" class="btn btn-secondary" style="width:100%; justify-content:center; font-size:0.83rem; font-weight:700;">
              <i class="bi bi-bank2" style="color:var(--primary);"></i> Aktivasi &amp; Ubah Rekening Bank Kalsel
            </a>
            <div style="text-align:center; font-size:0.8rem; color:var(--text-2); margin-top:2px;">
              <a href="<?= site_url('verify-slip') ?>"><i class="bi bi-qr-code-scan"></i> Verifikasi Keaslian Slip Gaji / SKP QR</a>
            </div>
          </div>
        </div>

        <div style="text-align:center; font-size:0.72rem; color:var(--text-3); margin-top:14px;">
          PW-PAYROLL <?= app_version() ?> (Rilis: <?= app_build_date() ?>)
        </div>
      </div>
    </section>
  </main>

  <script>
    // Fungsi pindah Tab Login (Operator SKPD vs Pegawai PPPK-PW)
    function switchLoginTab(tab) {
      var isPegawai = (tab === 'pegawai');
      document.getElementById('paneOperator').style.display = isPegawai ? 'none' : 'block';
      document.getElementById('panePegawai').style.display  = isPegawai ? 'block' : 'none';
      document.getElementById('btnTabOperator').classList.toggle('active', !isPegawai);
      document.getElementById('btnTabPegawai').classList.toggle('active', isPegawai);

      document.getElementById('loginHeading').textContent = isPegawai
        ? 'Portal Mandiri Pegawai'
        : 'Selamat Datang';
      document.getElementById('loginSubheading').textContent = isPegawai
        ? 'Unduh Slip Gaji QR, SKP, & kelola rekening Bank Kalsel Anda'
        : 'Masuk menggunakan akun Operator SKPD atau Admin BPKAD';

      var targetInput = document.getElementById(isPegawai ? 'portal_nip' : 'username');
      if (targetInput) setTimeout(function () { targetInput.focus(); }, 30);
    }

    (function () {
      // 1. Toggle Tema Terang / Gelap
      var html = document.documentElement;
      var tBtn = document.getElementById('theme-toggle');
      function syncThemeIcon() {
        tBtn.firstElementChild.className = html.getAttribute('data-theme') === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
      }
      syncThemeIcon();
      tBtn.addEventListener('click', function () {
        var next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        try { localStorage.setItem('theme', next); } catch (e) {}
        syncThemeIcon();
      });

      // 2. Toggle Tampilkan / Sembunyikan Kata Sandi
      var pwd = document.getElementById('password');
      var eye = document.getElementById('toggle-pwd');
      if (pwd && eye) {
        eye.addEventListener('click', function () {
          var show = pwd.type === 'password';
          pwd.type = show ? 'text' : 'password';
          eye.firstElementChild.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
      }

      // 3. Deteksi Caps Lock Otomatis pada Input Kata Sandi
      var capsWarn = document.getElementById('capsLockWarn');
      function checkCapsLock(e) {
        if (!capsWarn || typeof e.getModifierState !== 'function') return;
        var isCaps = e.getModifierState('CapsLock');
        capsWarn.style.display = isCaps ? 'flex' : 'none';
      }
      if (pwd) {
        pwd.addEventListener('keydown', checkCapsLock);
        pwd.addEventListener('keyup', checkCapsLock);
        pwd.addEventListener('blur', function () {
          if (capsWarn) capsWarn.style.display = 'none';
        });
      }

      // 4. Animasi Loading & Anti Double-Submit pada Form Login
      document.querySelectorAll('.js-auth-form').forEach(function (form) {
        form.addEventListener('submit', function () {
          var btn = form.querySelector('.js-submit-btn');
          if (btn && !btn.disabled) {
            btn.disabled = true;
            btn.style.opacity = '0.85';
            btn.innerHTML = '<i class="bi bi-arrow-repeat spin-icon"></i> <span>Memverifikasi kredensial...</span>';
          }
        });
      });

      // 5. Jam & Tanggal Digital Real-Time (WITA / Asia/Makassar)
      var hariList  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
      var bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
      var dateEls   = document.querySelectorAll('.js-live-date');
      var timeEls   = document.querySelectorAll('.js-live-time');

      function pad2(n) { return n < 10 ? '0' + n : '' + n; }

      function tickClock() {
        var now = new Date();
        // Konversi ke WITA (UTC+8)
        var utcMs  = now.getTime() + (now.getTimezoneOffset() * 60000);
        var wita   = new Date(utcMs + (8 * 3600000));
        var dateStr = hariList[wita.getDay()] + ', ' + pad2(wita.getDate()) + ' ' + bulanList[wita.getMonth()] + ' ' + wita.getFullYear();
        var timeStr = pad2(wita.getHours()) + ':' + pad2(wita.getMinutes()) + ':' + pad2(wita.getSeconds());

        dateEls.forEach(function (el) { el.textContent = dateStr; });
        timeEls.forEach(function (el) { el.textContent = timeStr; });
      }
      tickClock();
      setInterval(tickClock, 1000);
    })();
  </script>
</body>
</html>
