<?php
  $activeTab = (($_GET['tab'] ?? '') === 'pegawai' || old('nip') !== null) ? 'pegawai' : 'operator';
  $ss        = $sysSettings ?? [];

  $heroTitle  = $ss['login_hero_title']       ?? 'SISTEM PENGGAJIAN PPPK PARUH WAKTU';
  $heroSub    = $ss['login_hero_subtitle']    ?? 'Masuk ke akun PW-PAYROLL untuk mengakses penatausahaan belanja pegawai, daftar gaji, THR, Gaji-13, dan cetak dokumen SPJ.';
  $annEnabled = ($ss['login_announce_enabled'] ?? '1') === '1';
  $annTitle   = $ss['login_announce_title']   ?? 'Informasi BPKAD:';
  $annText    = $ss['login_announce_text']    ?? 'Pastikan seluruh pegawai penerima gaji telah memiliki Nomor Rekening Aktif Bank Kalsel dan status keaktifan/BUP telah diperbarui sebelum mengajukan verifikasi daftar gaji ke BPKAD.';

  $tsConfig   = \App\Libraries\TurnstileVerifier::getConfig($ss);
  $tsEnabled  = $tsConfig['enabled'];
  $tsSiteKey  = $tsConfig['site_key'];

  $googleSsoEnabled = \App\Libraries\GoogleSsoClient::isEnabled($ss);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - PW-PAYROLL Pemprov Kalimantan Selatan</title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-kalsel.png?v=' . APP_VERSION) ?>">
  <link rel="shortcut icon" href="<?= base_url('favicon.ico?v=' . APP_VERSION) ?>">
  <link rel="apple-touch-icon" href="<?= base_url('assets/img/logo-kalsel.png?v=' . APP_VERSION) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <?php if ($tsEnabled): ?>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  <?php endif; ?>
  <style>
    *, *::before, *::after { box-sizing: border-box; }
    html, body {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      color: #0f172a;
      overflow-x: hidden;
      background: linear-gradient(135deg, #001938 0%, #00346f 50%, #004b99 100%);
      background-attachment: fixed;
    }

    /* Animated Bioluminescent Fireflies Canvas */
    #fireflies-canvas {
      position: fixed;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 1;
      pointer-events: none;
    }

    /* 3-Zone Full-Viewport Wrapper */
    .page-shell {
      position: relative;
      z-index: 10;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    /* Glassmorphism Header */
    .top-header {
      width: 100%;
      padding: 14px 36px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }
    .glass-pill {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 7px 14px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.14);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.25);
      color: #ffffff;
      text-decoration: none;
      font-size: 0.8rem;
      font-weight: 600;
      transition: background 0.18s ease, transform 0.15s ease;
    }
    a.glass-pill:hover {
      background: rgba(255, 255, 255, 0.22);
      transform: translateY(-1px);
    }
    .brand-pill-logo {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: #ffffff;
      padding: 3px;
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }
    .brand-pill-logo img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }
    .brand-pill-text {
      display: flex;
      flex-direction: column;
      line-height: 1.15;
    }
    .brand-pill-name {
      font-weight: 800;
      font-size: 0.84rem;
      letter-spacing: 0.02em;
    }
    .brand-pill-sub {
      font-size: 0.67rem;
      color: rgba(255, 255, 255, 0.82);
      font-weight: 500;
    }
    .header-right {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .clock-pill {
      font-variant-numeric: tabular-nums;
      letter-spacing: 0.02em;
    }
    .clock-pill .wita-time {
      font-weight: 800;
    }

    /* Main Centered Card Zone */
    .main-center {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 10px 16px 14px;
    }
    .login-card {
      width: 100%;
      max-width: 448px;
      background: #ffffff;
      border-radius: 1.5rem;
      padding: 26px 30px;
      box-shadow: 0 25px 50px -12px rgba(0, 15, 45, 0.48), 0 0 0 1px rgba(255, 255, 255, 0.14) inset;
    }

    /* Card Header Branding */
    .card-brand-top {
      text-align: center;
      margin-bottom: 18px;
    }
    .emblem-box {
      width: 58px;
      height: 58px;
      margin: 0 auto 10px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 1rem;
      padding: 9px;
      display: grid;
      place-items: center;
      box-shadow: 0 4px 12px rgba(0, 52, 111, 0.08);
    }
    .emblem-box img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }
    .pemprov-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 3px 11px;
      border-radius: 999px;
      background: #eff6ff;
      border: 1px solid #bfdbfe;
      color: #00346f;
      font-size: 0.64rem;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 8px;
    }
    .pulse-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #0284c7;
      display: inline-block;
      animation: pulseDot 1.8s ease-in-out infinite;
    }
    @keyframes pulseDot {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.45; transform: scale(0.82); }
    }
    .card-inst {
      font-size: 0.78rem;
      font-weight: 700;
      color: #475569;
      margin: 0 0 3px;
    }
    .card-title {
      font-size: 1.12rem;
      font-weight: 900;
      color: #0f172a;
      text-transform: uppercase;
      letter-spacing: -0.01em;
      line-height: 1.25;
      margin: 0 0 6px;
    }
    .card-tagline {
      font-size: 0.77rem;
      color: #64748b;
      line-height: 1.45;
      margin: 0;
    }

    /* Dual-Tab Switcher */
    .login-tabs {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 5px;
      background: #f1f5f9;
      border: 1px solid #e2e8f0;
      padding: 4px;
      border-radius: 12px;
      margin-bottom: 16px;
    }
    .login-tab-btn {
      border: none;
      background: transparent;
      color: #475569;
      font-family: inherit;
      font-size: 0.76rem;
      font-weight: 700;
      padding: 8px 8px;
      border-radius: 9px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      transition: all 0.16s ease;
    }
    .login-tab-btn:hover { color: #0f172a; }
    .login-tab-btn.active {
      background: #ffffff;
      color: #00346f;
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }
    .login-tab-btn.active.tab-pegawai {
      color: #047857;
    }

    /* Alerts */
    .alert-box {
      display: flex;
      align-items: flex-start;
      gap: 8px;
      padding: 10px 12px;
      border-radius: 10px;
      font-size: 0.78rem;
      font-weight: 600;
      margin-bottom: 14px;
      line-height: 1.4;
    }
    .alert-err {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #991b1b;
    }
    .alert-ok {
      background: #ecfdf5;
      border: 1px solid #a7f3d0;
      color: #065f46;
    }

    /* Form Controls */
    .field-group {
      margin-bottom: 12px;
    }
    .field-label {
      display: block;
      font-size: 0.75rem;
      font-weight: 700;
      color: #334155;
      margin-bottom: 5px;
    }
    .input-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }
    .input-icon {
      position: absolute;
      left: 12px;
      color: #94a3b8;
      font-size: 0.95rem;
      pointer-events: none;
    }
    .field-input, .field-select {
      width: 100%;
      padding: 10px 12px 10px 38px;
      border-radius: 11px;
      border: 1.5px solid #cbd5e1;
      background: #f8fafc;
      color: #1e293b;
      font-family: inherit;
      font-size: 0.86rem;
      font-weight: 500;
      outline: none;
      transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
    }
    .field-select {
      font-weight: 700;
      cursor: pointer;
    }
    .field-input::placeholder {
      color: #94a3b8;
      font-weight: 400;
    }
    .field-input:focus, .field-select:focus {
      background: #ffffff;
      border-color: #00346f;
      box-shadow: 0 0 0 3.5px rgba(0, 52, 111, 0.14);
    }
    .field-input.has-toggle {
      padding-right: 40px;
    }
    .pwd-toggle {
      position: absolute;
      right: 10px;
      background: none;
      border: none;
      color: #64748b;
      cursor: pointer;
      padding: 4px 6px;
      font-size: 0.98rem;
      border-radius: 6px;
      display: inline-flex;
      align-items: center;
    }
    .pwd-toggle:hover { color: #00346f; }

    /* Caps Lock Warning */
    .capslock-warn {
      display: none;
      align-items: center;
      gap: 6px;
      margin-top: 6px;
      padding: 6px 10px;
      border-radius: 8px;
      background: #fef3c7;
      border: 1px solid #f59e0b;
      color: #92400e;
      font-size: 0.72rem;
      font-weight: 700;
    }

    /* Cloudflare Turnstile Security Container */
    .security-box {
      background: #f0f9ff;
      border: 1px solid #bae6fd;
      border-radius: 12px;
      padding: 10px 12px;
      margin: 12px 0 14px;
    }
    .security-box-hdr {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 8px;
      font-size: 0.74rem;
      font-weight: 700;
      color: #00346f;
    }
    .security-badge {
      font-size: 0.66rem;
      font-weight: 800;
      background: #ffffff;
      color: #0284c7;
      border: 1px solid #bae6fd;
      padding: 2px 8px;
      border-radius: 999px;
    }
    .turnstile-slot {
      display: flex;
      justify-content: center;
      min-height: 65px;
    }

    /* Submit Buttons */
    .btn-navy {
      width: 100%;
      padding: 11px 16px;
      border: none;
      border-radius: 11px;
      background: linear-gradient(135deg, #00346f 0%, #004b99 100%);
      color: #ffffff;
      font-family: inherit;
      font-size: 0.9rem;
      font-weight: 800;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow: 0 8px 20px -4px rgba(0, 52, 111, 0.45);
      transition: transform 0.15s ease, box-shadow 0.15s ease, opacity 0.15s ease;
    }
    .btn-navy:hover {
      transform: translateY(-1px);
      box-shadow: 0 12px 24px -4px rgba(0, 52, 111, 0.55);
    }
    .btn-navy:disabled {
      opacity: 0.75;
      cursor: not-allowed;
      transform: none;
    }
    .btn-emerald {
      background: linear-gradient(135deg, #047857 0%, #059669 100%);
      box-shadow: 0 8px 20px -4px rgba(5, 150, 105, 0.42);
    }
    .btn-emerald:hover {
      box-shadow: 0 12px 24px -4px rgba(5, 150, 105, 0.52);
    }
    .sso-divider {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 12px 0;
      font-size: 0.74rem;
      font-weight: 700;
      color: #64748b;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }
    .sso-divider::before,
    .sso-divider::after {
      content: "";
      flex: 1;
      height: 1px;
      background: #e2e8f0;
    }
    .btn-google-sso {
      width: 100%;
      padding: 10px 16px;
      border: 1px solid #cbd5e1;
      border-radius: 11px;
      background: #ffffff;
      color: #1e293b;
      font-family: inherit;
      font-size: 0.88rem;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);
      transition: background 0.15s ease, border-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
    }
    .btn-google-sso:hover {
      background: #f8fafc;
      border-color: #94a3b8;
      transform: translateY(-1px);
      box-shadow: 0 6px 14px rgba(15, 23, 42, 0.08);
    }

    /* Card Footer Links */
    .card-links {
      border-top: 1px solid #e2e8f0;
      margin-top: 14px;
      padding-top: 12px;
      text-align: center;
      font-size: 0.76rem;
      color: #64748b;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
    }
    .card-links a {
      color: #00346f;
      font-weight: 700;
      text-decoration: none;
    }
    .card-links a:hover { text-decoration: underline; }

    /* Compact Announcement Strip Below Card */
    .announce-strip {
      width: 100%;
      max-width: 448px;
      margin-top: 12px;
      padding: 10px 14px;
      border-radius: 14px;
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.22);
      color: rgba(255, 255, 255, 0.94);
      font-size: 0.74rem;
      line-height: 1.45;
    }
    .announce-strip strong {
      color: #fde68a;
    }

    /* Footer */
    .bottom-footer {
      text-align: center;
      padding: 10px 16px 16px;
    }
    .footer-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 16px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: rgba(255, 255, 255, 0.9);
      font-size: 0.72rem;
      font-weight: 500;
    }

    @keyframes spin { to { transform: rotate(360deg); } }
    .spin-icon { display: inline-block; animation: spin 0.8s linear infinite; }

    @media (max-width: 640px) {
      .top-header { padding: 12px 16px; }
      .clock-pill { display: none; }
      .login-card { padding: 20px 18px; border-radius: 1.25rem; }
      .card-title { font-size: 1rem; }
    }
    @media (prefers-reduced-motion: reduce) {
      .pulse-dot { animation: none; }
      #fireflies-canvas { display: none; }
    }
  </style>
</head>
<body>
  <canvas id="fireflies-canvas" aria-hidden="true"></canvas>

  <div class="page-shell">
    <!-- HEADER GLASSMORPHISM -->
    <header class="top-header">
      <a href="<?= site_url('login') ?>" class="glass-pill">
        <span class="brand-pill-logo">
          <img src="<?= esc(get_report_logo_url()) ?>" alt="Logo Pemprov Kalsel">
        </span>
        <span class="brand-pill-text">
          <span class="brand-pill-name">PW-PAYROLL</span>
          <span class="brand-pill-sub">Pemprov Kalimantan Selatan</span>
        </span>
      </a>

      <div class="header-right">
        <div class="glass-pill clock-pill" title="Waktu Indonesia Tengah (WITA / UTC+8)">
          <i class="bi bi-clock" aria-hidden="true"></i>
          <span class="js-live-time wita-time">--:--:--</span>
          <span>WITA</span>
        </div>
        <a href="<?= site_url('verify-slip') ?>" class="glass-pill">
          <i class="bi bi-qr-code-scan" aria-hidden="true"></i>
          <span>Cek QR Slip</span>
        </a>
      </div>
    </header>

    <!-- KARTU LOGIN TENGAH -->
    <main class="main-center">
      <div class="login-card">
        <div class="card-brand-top">
          <div class="emblem-box">
            <img src="<?= esc(get_report_logo_url()) ?>" alt="Lambang Provinsi Kalimantan Selatan">
          </div>
          <div class="pemprov-badge">
            <span class="pulse-dot" aria-hidden="true"></span>
            <span>PEMPROV KALIMANTAN SELATAN</span>
          </div>
          <p class="card-inst">BPKAD Provinsi Kalimantan Selatan</p>
          <h1 class="card-title" id="loginHeading"><?= esc($heroTitle) ?></h1>
          <p class="card-tagline" id="loginSubheading">
            <?= $activeTab === 'pegawai'
                ? 'Unduh Slip Gaji QR, SKP, &amp; kelola rekening Bank Kalsel Anda secara mandiri.'
                : esc($heroSub) ?>
          </p>
        </div>

        <!-- Dual-Tab Switcher -->
        <div class="login-tabs" role="tablist" aria-label="Pilih Jenis Akun Login">
          <button type="button" id="btnTabOperator" role="tab" aria-selected="<?= $activeTab === 'operator' ? 'true' : 'false' ?>"
            class="login-tab-btn <?= $activeTab === 'operator' ? 'active' : '' ?>" onclick="switchLoginTab('operator')">
            <i class="bi bi-shield-lock-fill" aria-hidden="true"></i> Operator / Admin SKPD
          </button>
          <button type="button" id="btnTabPegawai" role="tab" aria-selected="<?= $activeTab === 'pegawai' ? 'true' : 'false' ?>"
            class="login-tab-btn tab-pegawai <?= $activeTab === 'pegawai' ? 'active' : '' ?>" onclick="switchLoginTab('pegawai')">
            <i class="bi bi-person-badge-fill" aria-hidden="true"></i> Pegawai PPPK-PW
          </button>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert-box alert-err" role="alert">
            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
            <span><?= esc(session()->getFlashdata('error')) ?></span>
          </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert-box alert-ok" role="status">
            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
            <span><?= esc(session()->getFlashdata('success')) ?></span>
          </div>
        <?php endif; ?>

        <!-- TAB 1: FORM LOGIN OPERATOR / ADMIN SKPD -->
        <div id="paneOperator" style="display:<?= $activeTab === 'operator' ? 'block' : 'none' ?>;">
          <form action="<?= site_url('login') ?>" method="post" class="js-auth-form">
            <?= csrf_field() ?>

            <div class="field-group">
              <label class="field-label" for="username">Username / NIP / Email</label>
              <div class="input-wrap">
                <i class="bi bi-person input-icon" aria-hidden="true"></i>
                <input type="text" id="username" name="username" class="field-input"
                  value="<?= esc(old('username')) ?>" placeholder="Ketik username, NIP, atau email akun"
                  required <?= $activeTab === 'operator' ? 'autofocus' : '' ?>>
              </div>
            </div>

            <div class="field-group">
              <label class="field-label" for="password">Kata Sandi</label>
              <div class="input-wrap">
                <i class="bi bi-lock input-icon" aria-hidden="true"></i>
                <input type="password" id="password" name="password" class="field-input has-toggle"
                  placeholder="••••••••" required>
                <button type="button" id="toggle-pwd" class="pwd-toggle" aria-label="Tampilkan atau sembunyikan kata sandi">
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
              </div>
              <div id="capsLockWarn" class="capslock-warn">
                <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                <span>Caps Lock aktif — perhatikan huruf besar/kecil sandi Anda.</span>
              </div>
            </div>

            <?php
              $defLoginYear  = (int) ($ss['active_fiscal_year'] ?? 2027);
              $isLockFyLogin = ($ss['lock_fiscal_year_skpd'] ?? '0') === '1';
              $rawLoginYrs   = trim((string) ($ss['enabled_fiscal_years'] ?? ''));
              $loginYearOpts = [];
              if ($rawLoginYrs !== '') {
                  foreach (explode(',', $rawLoginYrs) as $yp) {
                      $yi = (int) trim($yp);
                      if ($yi >= 2020 && $yi <= 2035) {
                          $loginYearOpts[$yi] = $yi;
                      }
                  }
              }
              if (empty($loginYearOpts)) {
                  $loginYearOpts[$defLoginYear] = $defLoginYear;
              } else {
                  $loginYearOpts[$defLoginYear] = $defLoginYear;
              }
              krsort($loginYearOpts);
              $loginYearOpts = array_values($loginYearOpts);
            ?>
            <div class="field-group">
              <label class="field-label" for="login_year">Tahun Anggaran</label>
              <div class="input-wrap">
                <i class="bi bi-calendar3 input-icon" aria-hidden="true"></i>
                <select id="login_year" name="login_year" class="field-select" required>
                  <?php foreach ($loginYearOpts as $y): ?>
                    <option value="<?= $y ?>" <?= $y === $defLoginYear ? 'selected' : '' ?>>Tahun Anggaran <?= $y ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <?php if ($isLockFyLogin || count($loginYearOpts) === 1): ?>
                <div style="font-size:0.73rem; color:#475569; margin-top:5px; display:flex; align-items:center; gap:5px;">
                  <i class="bi bi-lock-fill" style="color:#2563EB;"></i>
                  <span>Tahun Anggaran aktif ditetapkan pada <strong>TA <?= $defLoginYear ?></strong>.</span>
                </div>
              <?php endif; ?>
            </div>

            <?php if ($tsEnabled): ?>
            <div class="security-box">
              <div class="security-box-hdr">
                <span><i class="bi bi-shield-check" aria-hidden="true"></i> Verifikasi Keamanan</span>
                <span class="security-badge">Cloudflare Turnstile</span>
              </div>
              <div class="turnstile-slot">
                <div class="cf-turnstile" data-sitekey="<?= esc($tsSiteKey) ?>" data-theme="light" data-size="flexible"></div>
              </div>
            </div>
            <?php endif; ?>

            <button type="submit" class="btn-navy js-submit-btn">
              <span>Masuk ke Sistem</span>
              <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </button>
          </form>

          <?php if ($googleSsoEnabled): ?>
          <div class="sso-divider">atau</div>
          <a href="<?= site_url('auth/google') ?>" id="btnGoogleSso" class="btn-google-sso">
            <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
              <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z"/>
              <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.13-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z"/>
              <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
            </svg>
            <span>Masuk dengan Google (SSO)</span>
          </a>
          <?php endif; ?>

          <div class="card-links">
            <?php if (($allowRegistration ?? '1') === '1'): ?>
              <span>Operator SKPD baru? <a href="<?= site_url('register') ?>"><i class="bi bi-person-plus" aria-hidden="true"></i> Daftar Akun</a></span>
              <span>&middot;</span>
            <?php else: ?>
              <span><i class="bi bi-lock-fill" aria-hidden="true"></i> Pendaftaran Operator Ditutup</span>
              <span>&middot;</span>
            <?php endif; ?>
            <a href="<?= site_url('verify-slip') ?>"><i class="bi bi-qr-code-scan" aria-hidden="true"></i> Verifikasi Slip QR</a>
          </div>
        </div>

        <!-- TAB 2: FORM LOGIN PORTAL MANDIRI PEGAWAI PPPK-PW -->
        <div id="panePegawai" style="display:<?= $activeTab === 'pegawai' ? 'block' : 'none' ?>;">
          <form action="<?= site_url('portal-pegawai/login') ?>" method="post" class="js-auth-form">
            <?= csrf_field() ?>
            <input type="hidden" name="from_login_tab" value="1">

            <div class="field-group">
              <label class="field-label" for="portal_nip">NIP PPPK Paruh Waktu (18 Digit)</label>
              <div class="input-wrap">
                <i class="bi bi-person-vcard input-icon" aria-hidden="true"></i>
                <input type="text" id="portal_nip" name="nip" class="field-input"
                  value="<?= esc(old('nip')) ?>" placeholder="Contoh: 199005142025211002"
                  required <?= $activeTab === 'pegawai' ? 'autofocus' : '' ?>>
              </div>
            </div>

            <div class="field-group">
              <label class="field-label" for="portal_cred">NIK KTP (16 Digit)</label>
              <div class="input-wrap">
                <i class="bi bi-shield-lock input-icon" aria-hidden="true"></i>
                <input type="password" inputmode="numeric" maxlength="16" id="portal_cred" name="credential" class="field-input has-toggle"
                  placeholder="Masukkan 16 digit NIK sesuai e-KTP" required>
                <button type="button" id="toggle-portal-nik" class="pwd-toggle" aria-label="Tampilkan atau sembunyikan NIK KTP">
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
              </div>
            </div>

            <?php if ($tsEnabled): ?>
            <div class="security-box">
              <div class="security-box-hdr">
                <span><i class="bi bi-shield-check" aria-hidden="true"></i> Verifikasi Keamanan</span>
                <span class="security-badge">Cloudflare Turnstile</span>
              </div>
              <div class="turnstile-slot">
                <div class="cf-turnstile" data-sitekey="<?= esc($tsSiteKey) ?>" data-theme="light" data-size="flexible"></div>
              </div>
            </div>
            <?php endif; ?>

            <button type="submit" class="btn-navy btn-emerald js-submit-btn">
              <span>Masuk Portal Pegawai</span>
              <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </button>
          </form>

          <div class="card-links">
            <a href="<?= site_url('verify-slip') ?>"><i class="bi bi-qr-code-scan" aria-hidden="true"></i> Verifikasi Keaslian Slip Gaji / SKP QR</a>
          </div>
        </div>
      </div>

      <?php if ($annEnabled && trim((string) $annText) !== ''): ?>
      <div class="announce-strip">
        <i class="bi bi-megaphone-fill" aria-hidden="true" style="color:#fde68a; margin-right:4px;"></i>
        <strong><?= esc($annTitle) ?></strong> <?= esc($annText) ?>
      </div>
      <?php endif; ?>
    </main>

    <!-- FOOTER GLASSMORPHISM -->
    <footer class="bottom-footer">
      <div class="footer-pill">
        <span>&copy; <?= date('Y') ?> Badan Keuangan dan Aset Daerah (BPKAD) Pemerintah Provinsi Kalimantan Selatan &middot; PW-PAYROLL <?= app_version() ?></span>
      </div>
    </footer>
  </div>

  <script>
    var defaultTitleOp = <?= json_encode($heroTitle) ?>;
    var defaultSubOp   = <?= json_encode($heroSub) ?>;

    function switchLoginTab(tab) {
      var isPegawai = (tab === 'pegawai');
      document.getElementById('paneOperator').style.display = isPegawai ? 'none' : 'block';
      document.getElementById('panePegawai').style.display  = isPegawai ? 'block' : 'none';
      document.getElementById('btnTabOperator').classList.toggle('active', !isPegawai);
      document.getElementById('btnTabPegawai').classList.toggle('active', isPegawai);
      document.getElementById('btnTabOperator').setAttribute('aria-selected', !isPegawai ? 'true' : 'false');
      document.getElementById('btnTabPegawai').setAttribute('aria-selected', isPegawai ? 'true' : 'false');

      document.getElementById('loginHeading').textContent = isPegawai
        ? 'PORTAL MANDIRI PEGAWAI PPPK-PW'
        : defaultTitleOp;
      document.getElementById('loginSubheading').textContent = isPegawai
        ? 'Unduh Slip Gaji QR, SKP, & kelola rekening Bank Kalsel Anda secara mandiri.'
        : defaultSubOp;

      var targetInput = document.getElementById(isPegawai ? 'portal_nip' : 'username');
      if (targetInput) setTimeout(function () { targetInput.focus(); }, 30);
    }

    (function () {
      // 1. Toggle Tampilkan / Sembunyikan Kata Sandi
      var pwd = document.getElementById('password');
      var eye = document.getElementById('toggle-pwd');
      if (pwd && eye) {
        eye.addEventListener('click', function () {
          var show = pwd.type === 'password';
          pwd.type = show ? 'text' : 'password';
          eye.firstElementChild.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
      }
      var pNik = document.getElementById('portal_cred');
      var pEye = document.getElementById('toggle-portal-nik');
      if (pNik && pEye) {
        pEye.addEventListener('click', function () {
          var show = pNik.type === 'password';
          pNik.type = show ? 'text' : 'password';
          pEye.firstElementChild.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
      }

      // 2. Deteksi Caps Lock
      var capsWarn = document.getElementById('capsLockWarn');
      function checkCaps(e) {
        if (!capsWarn || typeof e.getModifierState !== 'function') return;
        capsWarn.style.display = e.getModifierState('CapsLock') ? 'flex' : 'none';
      }
      if (pwd) {
        pwd.addEventListener('keydown', checkCaps);
        pwd.addEventListener('keyup', checkCaps);
        pwd.addEventListener('blur', function () { if (capsWarn) capsWarn.style.display = 'none'; });
      }

      // 3. Anti Double-Submit & Loading State
      document.querySelectorAll('.js-auth-form').forEach(function (form) {
        form.addEventListener('submit', function () {
          var btn = form.querySelector('.js-submit-btn');
          if (btn && !btn.disabled) {
            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-arrow-repeat spin-icon" aria-hidden="true"></i> <span>Memverifikasi...</span>';
          }
        });
      });

      // 3b. Teruskan Tahun Anggaran terpilih saat klik tombol SSO Google
      var btnGoogle = document.getElementById('btnGoogleSso');
      if (btnGoogle) {
        btnGoogle.addEventListener('click', function () {
          var yrSel = document.getElementById('login_year');
          if (yrSel && yrSel.value) {
            btnGoogle.href = <?= json_encode(site_url('auth/google')) ?> + '?year=' + encodeURIComponent(yrSel.value);
          }
        });
      }

      // 4. Jam Digital Real-Time WITA (UTC+8)
      var timeEls = document.querySelectorAll('.js-live-time');
      function pad2(n) { return n < 10 ? '0' + n : '' + n; }
      function tickClock() {
        var now   = new Date();
        var utcMs = now.getTime() + (now.getTimezoneOffset() * 60000);
        var wita  = new Date(utcMs + (8 * 3600000));
        var str   = pad2(wita.getHours()) + ':' + pad2(wita.getMinutes()) + ':' + pad2(wita.getSeconds());
        timeEls.forEach(function (el) { el.textContent = str; });
      }
      tickClock();
      setInterval(tickClock, 1000);

      // 5. Bioluminescent Golden Fireflies Canvas Animation (Interactive Mouse & Tuned Speed)
      var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var canvas = document.getElementById('fireflies-canvas');
      if (canvas && !prefersReduced) {
        var ctx = canvas.getContext('2d');
        var w = 0, h = 0;
        var flies = [];
        var count = window.innerWidth < 640 ? 28 : 56;
        var mouse = { x: -9999, y: -9999, radius: 165, active: false };

        window.addEventListener('mousemove', function (e) {
          mouse.x = e.clientX;
          mouse.y = e.clientY;
          mouse.active = true;
        }, { passive: true });

        window.addEventListener('mouseleave', function () {
          mouse.active = false;
          mouse.x = -9999;
          mouse.y = -9999;
        });

        window.addEventListener('touchmove', function (e) {
          if (e.touches && e.touches[0]) {
            mouse.x = e.touches[0].clientX;
            mouse.y = e.touches[0].clientY;
            mouse.active = true;
          }
        }, { passive: true });

        window.addEventListener('touchend', function () {
          mouse.active = false;
          mouse.x = -9999;
          mouse.y = -9999;
        });

        function resize() {
          w = canvas.width = window.innerWidth;
          h = canvas.height = window.innerHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        var palette = [
          // Emas hangat
          { core: '255, 255, 235', inner: '254, 249, 195', mid: '250, 204, 21' },
          // Hijau bioluminesen kunang-kunang
          { core: '236, 253, 245', inner: '217, 249, 157', mid: '74, 222, 128' },
          // Hijau limau lembut
          { core: '247, 254, 231', inner: '190, 242, 100', mid: '132, 204, 22' }
        ];

        for (var i = 0; i < count; i++) {
          var angle = Math.random() * Math.PI * 2;
          var baseSpeed = 0.22 + Math.random() * 0.30; // Melayang santai & tenang
          var col = palette[i % palette.length];
          flies.push({
            x: Math.random() * w,
            y: Math.random() * h,
            r: Math.random() * 2.1 + 1.2,
            color: col,
            baseVx: Math.cos(angle) * baseSpeed,
            baseVy: Math.sin(angle) * baseSpeed,
            vx: Math.cos(angle) * baseSpeed,
            vy: Math.sin(angle) * baseSpeed,
            phase: Math.random() * Math.PI * 2,
            pulseSpeed: 0.014 + Math.random() * 0.018,
            driftPhase: Math.random() * Math.PI * 2
          });
        }

        function draw() {
          ctx.clearRect(0, 0, w, h);

          // Aura lembut di sekitar kursor saat bergerak di area latar
          if (mouse.active) {
            var mGrad = ctx.createRadialGradient(mouse.x, mouse.y, 0, mouse.x, mouse.y, mouse.radius * 0.72);
            mGrad.addColorStop(0, 'rgba(190, 242, 100, 0.08)');
            mGrad.addColorStop(1, 'rgba(190, 242, 100, 0)');
            ctx.beginPath();
            ctx.fillStyle = mGrad;
            ctx.arc(mouse.x, mouse.y, mouse.radius * 0.72, 0, Math.PI * 2);
            ctx.fill();
          }

          for (var i = 0; i < flies.length; i++) {
            var f = flies[i];
            f.phase += f.pulseSpeed;
            f.driftPhase += 0.009;

            var nearBoost = 0;

            // Interaksi responsif halus terhadap kursor mouse / sentuhan
            if (mouse.active) {
              var dx = f.x - mouse.x;
              var dy = f.y - mouse.y;
              var dist = Math.sqrt(dx * dx + dy * dy);
              if (dist < mouse.radius && dist > 0.001) {
                var force = (mouse.radius - dist) / mouse.radius;
                nearBoost = force;
                var push = force * 0.38;
                f.vx += (dx / dist) * push - (dy / dist) * (push * 0.18);
                f.vy += (dy / dist) * push + (dx / dist) * (push * 0.18);
              }
            }

            // Kembali perlahan ke kecepatan jelajah santai
            var targetVx = f.baseVx + Math.sin(f.driftPhase) * 0.12;
            var targetVy = f.baseVy + Math.cos(f.driftPhase) * 0.12;
            f.vx += (targetVx - f.vx) * 0.035;
            f.vy += (targetVy - f.vy) * 0.035;

            // Batasi kecepatan maksimum agar tetap lembut & elegan
            var spd = Math.sqrt(f.vx * f.vx + f.vy * f.vy);
            if (spd > 2.4) {
              f.vx = (f.vx / spd) * 2.4;
              f.vy = (f.vy / spd) * 2.4;
            }

            f.x += f.vx;
            f.y += f.vy;

            if (f.x < -16) f.x = w + 16;
            if (f.x > w + 16) f.x = -16;
            if (f.y < -16) f.y = h + 16;
            if (f.y > h + 16) f.y = -16;

            var alpha = Math.min(1, 0.30 + 0.55 * (0.5 + 0.5 * Math.sin(f.phase)) + nearBoost * 0.4);
            var glowRadius = f.r * (5.2 + nearBoost * 2.8);

            var grad = ctx.createRadialGradient(f.x, f.y, 0, f.x, f.y, glowRadius);
            grad.addColorStop(0, 'rgba(' + f.color.inner + ', ' + alpha.toFixed(3) + ')');
            grad.addColorStop(0.35, 'rgba(' + f.color.mid + ', ' + (alpha * 0.45).toFixed(3) + ')');
            grad.addColorStop(1, 'rgba(' + f.color.mid + ', 0)');

            ctx.beginPath();
            ctx.fillStyle = grad;
            ctx.arc(f.x, f.y, glowRadius, 0, Math.PI * 2);
            ctx.fill();

            // Inti cahaya kecil agar tampak tajam & berkilau
            ctx.beginPath();
            ctx.fillStyle = 'rgba(' + f.color.core + ', ' + Math.min(1, alpha + 0.15).toFixed(3) + ')';
            ctx.arc(f.x, f.y, f.r * (0.65 + nearBoost * 0.32), 0, Math.PI * 2);
            ctx.fill();
          }
          requestAnimationFrame(draw);
        }
        draw();
      }
    })();
  </script>
</body>
</html>
