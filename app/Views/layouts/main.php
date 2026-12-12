<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'PW-PAYROLL - Pemprov Kalsel') ?></title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-kalsel.png?v=' . APP_VERSION) ?>">
  <link rel="shortcut icon" href="<?= base_url('favicon.ico?v=' . APP_VERSION) ?>">
  <link rel="apple-touch-icon" href="<?= base_url('assets/img/logo-kalsel.png?v=' . APP_VERSION) ?>">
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
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css?v=' . APP_VERSION) ?>">
</head>
<body>
<div class="app-shell" id="appShell">

  <!-- Mobile Backdrop Overlay -->
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <div class="logo-badge" style="background:#fff; border:1px solid var(--border); padding:3px; box-shadow:0 1px 3px rgba(0,0,0,0.06);">
        <img src="<?= esc(get_report_logo_url()) ?>" alt="Logo Pemprov Kalsel" style="max-height:32px; max-width:32px; object-fit:contain;">
      </div>
      <div style="flex:1; min-width:0;">
        <div class="app-name">PW-PAYROLL <span class="version-pill"><?= app_version() ?></span></div>
        <div class="sub-name">Pemprov Kalimantan Selatan</div>
      </div>
      <button type="button" class="sidebar-close-btn" id="sidebarCloseBtn" title="Tutup Menu">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <?php
      $activeMenuKey   = (string) ($activeMenu ?? '');
      $activeTreeGroup = '';
      if (in_array($activeMenuKey, ['executive-dashboard', 'monitoring', 'rekon-iwp', 'audit-rekening'], true)) {
          $activeTreeGroup = 'eksekutif';
      } elseif (in_array($activeMenuKey, ['pegawai', 'laporan-pegawai', 'mutasi', 'koreksi-nip'], true)) {
          $activeTreeGroup = 'sdm';
      } elseif (in_array($activeMenuKey, ['verifikasi-sp2d', 'payment', 'thr', 'gaji13', 'gaji-susulan'], true)) {
          $activeTreeGroup = 'payroll';
      } elseif (in_array($activeMenuKey, ['perencanaan-anggaran', 'referensi-gaji', 'rka', 'pptk', 'reports', 'skpd', 'kegiatan'], true)) {
          $activeTreeGroup = 'anggaran';
      } elseif (in_array($activeMenuKey, ['users', 'audit-logs', 'settings'], true)) {
          $activeTreeGroup = 'sistem';
      }
    ?>
    <nav class="sidebar-menu">
      <!-- DASHBOARD UTAMA (1 Klik Langsung) -->
      <?php if ($canAccess('dashboard')): ?>
      <a href="<?= site_url('dashboard') ?>" class="nav-item <?= $activeMenuKey === 'dashboard' ? 'active' : '' ?>" style="margin-bottom:4px;">
        <i class="bi bi-grid-1x2"></i> <span>Dashboard Utama</span>
      </a>
      <?php endif; ?>

      <!-- 1. EKSEKUTIF & PENGAWASAN -->
      <?php if ($canAccess('executive-dashboard') || $canAccess('monitoring') || $canAccess('rekon-iwp') || $canAccess('audit-rekening') || $isSuper || ($currentUser['role'] ?? '') === 'admin'):
        $isGrpOpen = ($activeTreeGroup === 'eksekutif');
      ?>
      <div class="nav-tree-group <?= $isGrpOpen ? 'has-active is-open' : '' ?>" data-tree-group="eksekutif">
        <button type="button" class="nav-tree-toggle" aria-expanded="<?= $isGrpOpen ? 'true' : 'false' ?>">
          <i class="bi bi-speedometer2 nav-tree-icon"></i>
          <span>Eksekutif &amp; Pengawasan</span>
          <i class="bi bi-chevron-right nav-tree-chevron"></i>
        </button>
        <div class="nav-tree-children">
          <?php if ($canAccess('executive-dashboard') || $isSuper || ($currentUser['role'] ?? '') === 'admin'): ?>
          <a href="<?= site_url('executive-dashboard') ?>" class="nav-item <?= $activeMenuKey === 'executive-dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> <span>Executive BI Dashboard</span>
            <span class="badge badge-success" style="font-size:0.6rem; margin-left:auto; text-transform:uppercase;">BI</span>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('monitoring')): ?>
          <a href="<?= site_url('monitoring') ?>" class="nav-item <?= $activeMenuKey === 'monitoring' ? 'active' : '' ?>">
            <i class="bi bi-calendar2-check"></i> <span>Matriks Kepatuhan</span>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('rekon-iwp') || $isSuper || ($currentUser['role'] ?? '') === 'admin'): ?>
          <a href="<?= site_url('rekon-iwp') ?>" class="nav-item <?= $activeMenuKey === 'rekon-iwp' ? 'active' : '' ?>">
            <i class="bi bi-shield-check"></i> <span>Rekon IWP BPJS</span>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('audit-rekening') || $isSuper || ($currentUser['role'] ?? '') === 'admin'): ?>
          <a href="<?= site_url('audit-rekening') ?>" class="nav-item <?= $activeMenuKey === 'audit-rekening' ? 'active' : '' ?>">
            <i class="bi bi-shield-lock-fill"></i> <span>Audit Rekening Bank</span>
          </a>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- 2. KEPEGAWAIAN (SDM) -->
      <?php if ($canAccess('pegawai') || $canAccess('laporan-pegawai') || $canAccess('mutasi') || $isSuper):
        $isGrpOpen = ($activeTreeGroup === 'sdm');
      ?>
      <div class="nav-tree-group <?= $isGrpOpen ? 'has-active is-open' : '' ?>" data-tree-group="sdm">
        <button type="button" class="nav-tree-toggle" aria-expanded="<?= $isGrpOpen ? 'true' : 'false' ?>">
          <i class="bi bi-people nav-tree-icon"></i>
          <span>Kepegawaian (SDM)</span>
          <i class="bi bi-chevron-right nav-tree-chevron"></i>
        </button>
        <div class="nav-tree-children">
          <?php if ($canAccess('pegawai')): ?>
          <a href="<?= site_url('pegawai') ?>" class="nav-item <?= $activeMenuKey === 'pegawai' ? 'active' : '' ?>">
            <i class="bi bi-person-lines-fill"></i> <span>Data Pegawai PPPK-PW</span>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('laporan-pegawai') || $canAccess('pegawai')): ?>
          <a href="<?= site_url('pegawai/laporan') ?>" class="nav-item <?= $activeMenuKey === 'laporan-pegawai' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line-fill"></i> <span>Dashboard &amp; Laporan SDM</span>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('mutasi')): ?>
          <a href="<?= site_url('mutasi') ?>" class="nav-item <?= $activeMenuKey === 'mutasi' ? 'active' : '' ?>">
            <i class="bi bi-arrow-left-right"></i> <span>Mutasi &amp; Status BUP</span>
          </a>
          <?php endif; ?>
          <?php if ($isSuper): ?>
          <a href="<?= site_url('pegawai/koreksi-nip') ?>" class="nav-item <?= $activeMenuKey === 'koreksi-nip' ? 'active' : '' ?>">
            <i class="bi bi-person-vcard"></i> <span>Koreksi NIP Pegawai</span>
          </a>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- 3. PENGGAJIAN (PAYROLL) -->
      <?php if ($canAccess('payment') || $canAccess('thr') || $canAccess('gaji13') || $canAccess('gaji-susulan') || $canAccess('verifikasi-sp2d') || $isSuper || ! empty($isVerifikator)):
        $isGrpOpen = ($activeTreeGroup === 'payroll');
      ?>
      <div class="nav-tree-group <?= $isGrpOpen ? 'has-active is-open' : '' ?>" data-tree-group="payroll">
        <button type="button" class="nav-tree-toggle" aria-expanded="<?= $isGrpOpen ? 'true' : 'false' ?>">
          <i class="bi bi-cash-stack nav-tree-icon"></i>
          <span>Penggajian (Payroll)</span>
          <i class="bi bi-chevron-right nav-tree-chevron"></i>
        </button>
        <div class="nav-tree-children">
          <?php if ($canAccess('verifikasi-sp2d') || $isSuper || ! empty($isVerifikator)): ?>
          <a href="<?= site_url('verifikasi-sp2d') ?>" class="nav-item <?= $activeMenuKey === 'verifikasi-sp2d' ? 'active' : '' ?>">
            <i class="bi bi-clipboard2-check-fill"></i> <span>Verifikasi &amp; Ceklist SP2D</span>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('payment')): ?>
          <a href="<?= site_url('payment') ?>" class="nav-item <?= $activeMenuKey === 'payment' ? 'active' : '' ?>">
            <i class="bi bi-cash"></i> <span>Gaji Bulanan</span>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('thr') && ($isSuper || ($sysSettings['thr_enabled'] ?? '1') === '1')): ?>
          <a href="<?= site_url('thr') ?>" class="nav-item <?= $activeMenuKey === 'thr' ? 'active' : '' ?>">
            <i class="bi bi-stars"></i> <span>THR Keagamaan</span>
            <?php if ($isSuper && ($sysSettings['thr_enabled'] ?? '1') !== '1'): ?>
              <span class="badge badge-warning" style="margin-left:auto;">Off</span>
            <?php endif; ?>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('gaji13') && ($isSuper || ($sysSettings['gaji13_enabled'] ?? '0') === '1')): ?>
          <a href="<?= site_url('gaji13') ?>" class="nav-item <?= $activeMenuKey === 'gaji13' ? 'active' : '' ?>">
            <i class="bi bi-gift"></i> <span>Gaji Ke-13</span>
            <?php if ($isSuper && ($sysSettings['gaji13_enabled'] ?? '0') !== '1'): ?>
              <span class="badge badge-warning" style="margin-left:auto;">Off</span>
            <?php endif; ?>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('gaji-susulan')): ?>
          <a href="<?= site_url('gaji-susulan') ?>" class="nav-item <?= $activeMenuKey === 'gaji-susulan' ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i> <span>Gaji Susulan / Rapel</span>
          </a>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- 4. PERENCANAAN & ANGGARAN -->
      <?php if ($canAccess('perencanaan-anggaran') || $canAccess('rka') || $canAccess('pptk') || $canAccess('report-settings') || $canAccess('skpd') || $canAccess('kegiatan') || $isSuper || ($currentUser['role'] ?? '') === 'admin'):
        $isGrpOpen = ($activeTreeGroup === 'anggaran');
      ?>
      <div class="nav-tree-group <?= $isGrpOpen ? 'has-active is-open' : '' ?>" data-tree-group="anggaran">
        <button type="button" class="nav-tree-toggle" aria-expanded="<?= $isGrpOpen ? 'true' : 'false' ?>">
          <i class="bi bi-calculator nav-tree-icon"></i>
          <span>Perencanaan &amp; Anggaran</span>
          <i class="bi bi-chevron-right nav-tree-chevron"></i>
        </button>
        <div class="nav-tree-children">
          <?php if ($canAccess('perencanaan-anggaran') || $isSuper || ($currentUser['role'] ?? '') === 'admin'): ?>
          <a href="<?= site_url('perencanaan-anggaran') ?>" class="nav-item <?= $activeMenuKey === 'perencanaan-anggaran' ? 'active' : '' ?>">
            <i class="bi bi-calculator-fill"></i> <span>Perencanaan Anggaran</span>
            <span class="badge badge-info" style="font-size:0.6rem; margin-left:auto; text-transform:uppercase;">Admin</span>
          </a>
          <?php endif; ?>
          <?php if ($isSuper || ($currentUser['role'] ?? '') === 'admin'): ?>
          <a href="<?= site_url('referensi-gaji') ?>" class="nav-item <?= $activeMenuKey === 'referensi-gaji' ? 'active' : '' ?>">
            <i class="bi bi-cash-coin"></i> <span>Referensi Standar Gaji</span>
            <span class="badge badge-info" style="font-size:0.6rem; margin-left:auto; text-transform:uppercase;">Admin</span>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('rka')): ?>
          <a href="<?= site_url('rka') ?>" class="nav-item <?= $activeMenuKey === 'rka' ? 'active' : '' ?>">
            <i class="bi bi-card-checklist"></i> <span>RKA Sub-Kegiatan</span>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('pptk')): ?>
          <a href="<?= site_url('pptk') ?>" class="nav-item <?= $activeMenuKey === 'pptk' ? 'active' : '' ?>">
            <i class="bi bi-person-badge"></i> <span>Pejabat PPTK</span>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('report-settings')): ?>
          <a href="<?= site_url('report-settings') ?>" class="nav-item <?= $activeMenuKey === 'reports' ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-text"></i> <span>Kop &amp; Penandatangan</span>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('skpd')): ?>
          <a href="<?= site_url('skpd') ?>" class="nav-item <?= $activeMenuKey === 'skpd' ? 'active' : '' ?>">
            <i class="bi bi-buildings"></i> <span>Master SKPD</span>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('kegiatan')): ?>
          <a href="<?= site_url('kegiatan') ?>" class="nav-item <?= $activeMenuKey === 'kegiatan' ? 'active' : '' ?>">
            <i class="bi bi-journal-code"></i> <span>Kegiatan APBD</span>
          </a>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- 5. ADMINISTRASI & SISTEM -->
      <?php if ($canAccess('users') || $canAccess('audit-logs') || $canAccess('settings')):
        $isGrpOpen = ($activeTreeGroup === 'sistem');
      ?>
      <div class="nav-tree-group <?= $isGrpOpen ? 'has-active is-open' : '' ?>" data-tree-group="sistem">
        <button type="button" class="nav-tree-toggle" aria-expanded="<?= $isGrpOpen ? 'true' : 'false' ?>">
          <i class="bi bi-shield-lock nav-tree-icon"></i>
          <span>Administrasi &amp; Sistem</span>
          <?php if (($pendingCount ?? 0) > 0 && $canAccess('users')): ?>
            <span class="nav-badge nav-tree-parent-badge" title="<?= (int) $pendingCount ?> menunggu approval"><?= (int) $pendingCount ?></span>
          <?php endif; ?>
          <i class="bi bi-chevron-right nav-tree-chevron" <?= (($pendingCount ?? 0) > 0 && $canAccess('users')) ? 'style="margin-left:4px;"' : '' ?>></i>
        </button>
        <div class="nav-tree-children">
          <?php if ($canAccess('users')): ?>
          <a href="<?= site_url('users') ?>" class="nav-item <?= $activeMenuKey === 'users' ? 'active' : '' ?>">
            <i class="bi bi-person-gear"></i> <span>Pengguna &amp; Approval</span>
            <?php if (($pendingCount ?? 0) > 0): ?>
              <span class="nav-badge"><?= (int) $pendingCount ?></span>
            <?php endif; ?>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('audit-logs')): ?>
          <a href="<?= site_url('audit-logs') ?>" class="nav-item <?= $activeMenuKey === 'audit-logs' ? 'active' : '' ?>">
            <i class="bi bi-journal-check"></i> <span>Audit Trail Sistem</span>
          </a>
          <?php endif; ?>
          <?php if ($canAccess('settings')): ?>
          <a href="<?= site_url('settings') ?>" class="nav-item <?= ($activeMenuKey === 'settings' && ($activeTab ?? '') !== 'manual') ? 'active' : '' ?>">
            <i class="bi bi-sliders"></i> <span>Pengaturan &amp; Backup</span>
          </a>
          <a href="<?= site_url('settings?tab=manual') ?>" class="nav-item <?= ($activeMenuKey === 'settings' && ($activeTab ?? '') === 'manual') ? 'active' : '' ?>">
            <i class="bi bi-book-half"></i> <span>Buku Manual &amp; SOP</span>
          </a>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
      <a href="<?= site_url('profile') ?>" class="user-avatar" title="Profil Saya">
        <?= esc(strtoupper(substr($currentUser['username'] ?? 'U', 0, 1))) ?>
      </a>
      <div class="user-info">
        <a href="<?= site_url('profile') ?>" class="user-name" style="display:block;"><?= esc($currentUser['username'] ?? '-') ?></a>
        <div class="user-role"><?= esc($currentUser['role'] ?? '-') ?></div>
      </div>
      <a href="<?= site_url('logout') ?>" class="btn btn-secondary btn-icon" title="Keluar" onclick="return confirm('Keluar dari aplikasi PW-PAYROLL?')">
        <i class="bi bi-box-arrow-right"></i>
      </a>
    </div>

    <div class="sidebar-version-info">
      <span>PW-PAYROLL <?= app_version() ?></span>
      <span class="badge" style="font-size:0.65rem; background:var(--field); color:var(--text-3); border:1px solid var(--border);" title="Rilis <?= app_build_date() ?>">TA <?= esc($activeYear) ?></span>
    </div>
  </aside>

  <!-- Main Wrapper -->
  <div class="main-wrapper">
    <header class="topbar">
      <div class="topbar-left">
        <button type="button" class="btn btn-secondary btn-icon" id="sidebarToggleBtn" title="Toggle Menu Sidebar" aria-label="Toggle Menu Sidebar">
          <i class="bi bi-list"></i>
        </button>
        <form action="<?= site_url('pegawai') ?>" method="get" class="topbar-search" title="Cari cepat pegawai berdasarkan Nama atau NIP">
          <i class="bi bi-search" style="color:var(--text-3); font-size:0.85rem;"></i>
          <input type="text" name="q" placeholder="Cari Pegawai (Nama / NIP)..." autocomplete="off">
        </form>
        <div class="topbar-page-title" style="display:none;"><?= esc($title ?? 'PW-PAYROLL') ?></div>
      </div>

      <div class="topbar-right">
        <?php
          $nowDt        = new \DateTime('now', new \DateTimeZone('Asia/Makassar'));
          $hariArr      = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
          $blnArr       = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
          $hariStr      = $hariArr[(int) $nowDt->format('w')] ?? '';
          $blnStr       = $blnArr[(int) $nowDt->format('n')] ?? '';
          $initDateText = $hariStr . ', ' . $nowDt->format('d') . ' ' . $blnStr . ' ' . $nowDt->format('Y');
          $initTimeText = $nowDt->format('H:i:s') . ' WITA';
        ?>
        <div class="clock-chip" id="liveClockChip" data-server-ts="<?= $nowDt->getTimestamp() * 1000 ?>" title="Waktu Server WITA (Kalimantan Selatan)">
          <i class="bi bi-calendar3 clock-date-icon" style="color:var(--accent);"></i>
          <span class="clock-date" id="liveDateText"><?= esc($initDateText) ?></span>
          <span class="clock-sep" style="color:var(--border);">|</span>
          <i class="bi bi-clock" style="color:var(--accent);"></i>
          <span class="clock-time" id="liveTimeText"><?= esc($initTimeText) ?></span>
        </div>

        <div class="skpd-chip" title="<?= esc($currentUser['nama_skpd'] ?? '') ?>">
          <i class="bi bi-building"></i> <span><?= esc($currentUser['nama_skpd'] ?? 'Pemprov Kalimantan Selatan') ?></span>
        </div>

        <?php $hdrYears = ! empty($enabledFiscalYears) ? $enabledFiscalYears : [(int) $activeYear]; ?>
        <?php if (! empty($fiscalYearLocked) || count($hdrYears) <= 1): ?>
          <span class="year-select" style="cursor:default; display:inline-flex; align-items:center; gap:5px;" title="Tahun Anggaran aktif: TA <?= (int) $activeYear ?>">
            <i class="bi bi-lock-fill" style="font-size:0.72rem;"></i> TA <?= (int) $activeYear ?>
          </span>
        <?php else: ?>
          <form action="<?= site_url('switch-year') ?>" method="post" style="margin:0;">
            <?= csrf_field() ?>
            <select name="year" class="year-select" onchange="this.form.submit()" title="Tahun Anggaran Aktif">
              <?php foreach ($hdrYears as $y): ?>
                <option value="<?= (int) $y ?>" <?= (int) $activeYear === (int) $y ? 'selected' : '' ?>>TA <?= (int) $y ?></option>
              <?php endforeach; ?>
            </select>
          </form>
        <?php endif; ?>

        <button type="button" id="theme-toggle" class="btn btn-secondary btn-icon" title="Mode Terang / Gelap">
          <i class="bi bi-moon-stars"></i>
        </button>

        <?php $avatarLetter = strtoupper(substr($currentUser['username'] ?? 'U', 0, 1)); ?>
        <div class="sneat-user-wrap" id="sneatUserWrap">
          <button type="button" class="sneat-user-btn" id="sneatUserBtn" title="Menu Akun (<?= esc($currentUser['username'] ?? 'Profil') ?>)" aria-expanded="false">
            <?= esc($avatarLetter) ?>
            <span class="topbar-avatar-dot"></span>
          </button>

          <div class="sneat-user-menu" id="sneatUserMenu">
            <div class="sneat-user-head">
              <div class="sneat-user-btn" style="cursor:default; pointer-events:none; flex-shrink:0;">
                <?= esc($avatarLetter) ?>
                <span class="topbar-avatar-dot"></span>
              </div>
              <div style="min-width:0;">
                <div style="font-weight:700; font-size:0.9rem; color:var(--text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                  <?= esc($currentUser['username'] ?? '-') ?>
                </div>
                <div style="font-size:0.77rem; color:var(--text-3); text-transform:capitalize;">
                  <?= esc($currentUser['role'] ?? 'Operator') ?>
                </div>
              </div>
            </div>

            <a href="<?= site_url('profile') ?>" class="sneat-user-item">
              <i class="bi bi-person"></i> <span>Profil Saya</span>
            </a>

            <?php if ($canAccess('settings')): ?>
            <a href="<?= site_url('settings') ?>" class="sneat-user-item">
              <i class="bi bi-gear"></i> <span>Pengaturan</span>
            </a>
            <?php endif; ?>

            <?php if ($canAccess('users')): ?>
            <a href="<?= site_url('users?status=pending') ?>" class="sneat-user-item">
              <i class="bi bi-person-check"></i> <span>Approval Akun</span>
              <?php if (($pendingCount ?? 0) > 0): ?>
                <span class="sneat-red-pill"><?= (int) $pendingCount ?></span>
              <?php endif; ?>
            </a>
            <?php else: ?>
            <a href="<?= site_url('settings?tab=manual') ?>" class="sneat-user-item">
              <i class="bi bi-book"></i> <span>Buku Manual</span>
            </a>
            <?php endif; ?>

            <div class="sneat-user-divider"></div>

            <a href="<?= site_url('logout') ?>" class="sneat-user-item" onclick="return confirm('Keluar dari aplikasi PW-PAYROLL?')">
              <i class="bi bi-power"></i> <span>Keluar</span>
            </a>
          </div>
        </div>
      </div>
    </header>

    <main class="page-container">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
          <i class="bi bi-check-circle-fill"></i>
          <span><?= esc(session()->getFlashdata('success')) ?></span>
        </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
          <i class="bi bi-exclamation-triangle-fill"></i>
          <span><?= esc(session()->getFlashdata('error')) ?></span>
        </div>
      <?php endif; ?>

      <?= $this->renderSection('content') ?>
    </main>

    <footer class="app-footer">
      <span>&copy; <?= date('Y') ?> <strong>PW-PAYROLL</strong> &mdash; Pemerintah Provinsi Kalimantan Selatan</span>
      <span><?= app_version() ?> &middot; TA <?= esc($activeYear) ?></span>
    </footer>
  </div>
</div>

<!-- Global Popout Alert Modal -->
<div class="modal-backdrop" id="globalPopoutAlert" style="z-index:1100;">
  <div class="modal-box" style="max-width:460px; width:92%; text-align:center; padding:26px 24px 22px;">
    <div id="gpaIconWrap" style="width:58px; height:58px; border-radius:50%; margin:0 auto 14px; display:grid; place-items:center; font-size:1.75rem;">
      <i id="gpaIcon" class="bi bi-check-circle-fill"></i>
    </div>
    <h3 id="gpaTitle" style="font-size:1.1rem; font-weight:800; margin:0 0 8px; color:var(--text);">Berhasil</h3>
    <div id="gpaMessage" style="font-size:0.88rem; color:var(--text-2); line-height:1.55; margin-bottom:20px;"></div>
    <button type="button" id="gpaCloseBtn" class="btn btn-primary" style="min-width:130px; justify-content:center;" onclick="closePopoutAlert()">
      <i class="bi bi-check2"></i> Mengerti
    </button>
  </div>
</div>

<script>
  (function () {
    // Theme toggle
    var html = document.documentElement;
    var btn = document.getElementById('theme-toggle');
    function syncTheme() {
      if (!btn) return;
      btn.firstElementChild.className = html.getAttribute('data-theme') === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
    }
    syncTheme();
    if (btn) {
      btn.addEventListener('click', function () {
        var next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        try { localStorage.setItem('theme', next); } catch (e) {}
        syncTheme();
      });
    }

    // Sidebar & Hamburger toggle (Desktop collapse & Mobile drawer)
    var shell = document.getElementById('appShell');
    var sidebar = document.getElementById('sidebar');
    var toggleBtn = document.getElementById('sidebarToggleBtn');
    var closeBtn = document.getElementById('sidebarCloseBtn');
    var backdrop = document.getElementById('sidebarBackdrop');

    function isMobile() {
      return window.innerWidth < 992;
    }

    function openMobileSidebar() {
      if (!sidebar) return;
      sidebar.classList.add('open');
      if (backdrop) backdrop.classList.add('show');
      document.body.classList.add('drawer-open');
    }

    function closeMobileSidebar() {
      if (!sidebar) return;
      sidebar.classList.remove('open');
      if (backdrop) backdrop.classList.remove('show');
      document.body.classList.remove('drawer-open');
    }

    // Restore desktop collapsed preference
    try {
      if (!isMobile() && localStorage.getItem('sidebar_collapsed') === '1') {
        shell.classList.add('sidebar-collapsed');
      }
    } catch (e) {}

    if (toggleBtn) {
      toggleBtn.addEventListener('click', function (e) {
        e.preventDefault();
        if (isMobile()) {
          if (sidebar.classList.contains('open')) {
            closeMobileSidebar();
          } else {
            openMobileSidebar();
          }
        } else {
          var isCollapsed = shell.classList.toggle('sidebar-collapsed');
          try {
            localStorage.setItem('sidebar_collapsed', isCollapsed ? '1' : '0');
          } catch (e) {}
        }
      });
    }

    if (closeBtn) {
      closeBtn.addEventListener('click', function (e) {
        e.preventDefault();
        closeMobileSidebar();
      });
    }

    if (backdrop) {
      backdrop.addEventListener('click', function () {
        closeMobileSidebar();
      });
    }

    // Auto-close on link click if mobile
    if (sidebar) {
      var navLinks = sidebar.querySelectorAll('.nav-item');
      navLinks.forEach(function (link) {
        link.addEventListener('click', function () {
          if (isMobile()) {
            closeMobileSidebar();
          }
        });
      });

      // Sidebar Model Tree / Accordion Cerdas
      var treeGroups = sidebar.querySelectorAll('.nav-tree-group');
      function saveTreeState() {
        var openKeys = [];
        treeGroups.forEach(function (grp) {
          if (grp.classList.contains('is-open')) {
            openKeys.push(grp.getAttribute('data-tree-group'));
          }
        });
        try {
          localStorage.setItem('pw_sidebar_tree_open', JSON.stringify(openKeys));
        } catch (e) {}
      }

      try {
        var savedRaw = localStorage.getItem('pw_sidebar_tree_open');
        if (savedRaw) {
          var savedOpen = JSON.parse(savedRaw);
          if (Array.isArray(savedOpen)) {
            treeGroups.forEach(function (grp) {
              var key = grp.getAttribute('data-tree-group');
              var shouldOpen = grp.classList.contains('has-active') || savedOpen.indexOf(key) !== -1;
              grp.classList.toggle('is-open', shouldOpen);
              var tgl = grp.querySelector('.nav-tree-toggle');
              if (tgl) tgl.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
            });
          }
        }
      } catch (e) {}

      treeGroups.forEach(function (grp) {
        var tgl = grp.querySelector('.nav-tree-toggle');
        if (!tgl) return;
        tgl.addEventListener('click', function () {
          var nextOpen = !grp.classList.contains('is-open');
          grp.classList.toggle('is-open', nextOpen);
          tgl.setAttribute('aria-expanded', nextOpen ? 'true' : 'false');
          saveTreeState();
        });
      });
    }

    window.addEventListener('resize', function () {
      if (!isMobile()) {
        closeMobileSidebar();
      }
    });

    // Live Clock & Date WITA (UTC+8 Synchronized with Server Time)
    var clockChip = document.getElementById('liveClockChip');
    var dateEl    = document.getElementById('liveDateText');
    var timeEl    = document.getElementById('liveTimeText');
    if (clockChip && dateEl && timeEl) {
      var serverTs   = parseInt(clockChip.getAttribute('data-server-ts'), 10) || Date.now();
      var timeOffset = serverTs - Date.now();
      var hariNames  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
      var blnNames   = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      var pad2       = function (n) { return n < 10 ? '0' + n : '' + n; };

      function tickServerClock() {
        var nowUtcMs  = Date.now() + timeOffset;
        var witaDate  = new Date(nowUtcMs + (8 * 3600 * 1000));
        var dName     = hariNames[witaDate.getUTCDay()];
        var dNum      = pad2(witaDate.getUTCDate());
        var mName     = blnNames[witaDate.getUTCMonth()];
        var yr        = witaDate.getUTCFullYear();
        var hh        = pad2(witaDate.getUTCHours());
        var mm        = pad2(witaDate.getUTCMinutes());
        var ss        = pad2(witaDate.getUTCSeconds());

        dateEl.textContent = dName + ', ' + dNum + ' ' + mName + ' ' + yr;
        timeEl.textContent = hh + ':' + mm + ':' + ss + ' WITA';
      }

      setInterval(tickServerClock, 1000);
    }

    // Sneat Topbar User Dropdown
    var uWrap = document.getElementById('sneatUserWrap');
    var uBtn  = document.getElementById('sneatUserBtn');
    if (uWrap && uBtn) {
      uBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        var isOpen = uWrap.classList.toggle('open');
        uBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });
      document.addEventListener('click', function (e) {
        if (!uWrap.contains(e.target)) {
          uWrap.classList.remove('open');
          uBtn.setAttribute('aria-expanded', 'false');
        }
      });
    }

    // Sneat Auto Table Pagination (untuk semua tabel data > 15 baris yang belum punya pagination server-side)
    document.querySelectorAll('.table-responsive').forEach(function (wrap) {
      if (wrap.getAttribute('data-no-paginate') === '1') return;
      if (wrap.closest('.modal-box')) return;
      if (wrap.style && wrap.style.maxHeight) return;

      var parentCard = wrap.closest('.card') || wrap.parentElement;
      if (parentCard && (parentCard.querySelector('.pagination-wrapper') || parentCard.querySelector('nav ul.pagination'))) return;

      var table = wrap.querySelector('table.table');
      if (!table || !table.tBodies || !table.tBodies[0]) return;

      var rows = Array.from(table.tBodies[0].rows);
      if (rows.length <= 15) return;

      // Skip tabel terkelompok (memiliki colspan/rowspan atau checkbox pilihan pegawai)
      var hasComplex = rows.some(function (r) {
        if (r.querySelector('input[type="checkbox"]')) return true;
        return Array.from(r.cells).some(function (c) {
          return c.colSpan > 1 || c.rowSpan > 1;
        });
      });
      if (hasComplex) return;

      var perPage = 15;
      var curPage = 1;

      var bar = document.createElement('div');
      bar.className = 'auto-pager-bar';
      wrap.parentNode.insertBefore(bar, wrap.nextSibling);

      function renderPager() {
        var total = rows.length;
        var limit = perPage === 0 ? total : perPage;
        var totalPages = Math.max(1, Math.ceil(total / limit));
        if (curPage > totalPages) curPage = totalPages;

        var startIdx = (curPage - 1) * limit;
        var endIdx   = Math.min(startIdx + limit, total);

        rows.forEach(function (r, idx) {
          r.style.display = (idx >= startIdx && idx < endIdx) ? '' : 'none';
        });

        var infoHtml = '<span>Menampilkan <strong>' + (startIdx + 1) + '–' + endIdx + '</strong> dari <strong>' + total.toLocaleString('id-ID') + '</strong> data</span>';

        var sizeOpts = [15, 25, 50, 100, 0].map(function (sz) {
          var lbl = sz === 0 ? 'Semua' : (sz + ' / hal');
          return '<option value="' + sz + '"' + (perPage === sz ? ' selected' : '') + '>' + lbl + '</option>';
        }).join('');

        var btnsHtml = '';
        if (totalPages > 1) {
          btnsHtml += '<button type="button" class="auto-pager-btn" data-p="' + (curPage - 1) + '"' + (curPage <= 1 ? ' disabled' : '') + '>&lsaquo;</button>';
          var startP = Math.max(1, curPage - 2);
          var endP   = Math.min(totalPages, curPage + 2);
          if (startP > 1) {
            btnsHtml += '<button type="button" class="auto-pager-btn" data-p="1">1</button>';
            if (startP > 2) btnsHtml += '<span style="padding:0 4px;">…</span>';
          }
          for (var p = startP; p <= endP; p++) {
            btnsHtml += '<button type="button" class="auto-pager-btn' + (p === curPage ? ' active' : '') + '" data-p="' + p + '">' + p + '</button>';
          }
          if (endP < totalPages) {
            if (endP < totalPages - 1) btnsHtml += '<span style="padding:0 4px;">…</span>';
            btnsHtml += '<button type="button" class="auto-pager-btn" data-p="' + totalPages + '">' + totalPages + '</button>';
          }
          btnsHtml += '<button type="button" class="auto-pager-btn" data-p="' + (curPage + 1) + '"' + (curPage >= totalPages ? ' disabled' : '') + '>&rsaquo;</button>';
        }

        bar.innerHTML = infoHtml +
          '<div class="auto-pager-controls">' +
            '<select class="auto-pager-size" title="Jumlah baris per halaman">' + sizeOpts + '</select>' +
            '<div class="auto-pager-btns">' + btnsHtml + '</div>' +
          '</div>';

        bar.querySelector('.auto-pager-size').addEventListener('change', function () {
          perPage = parseInt(this.value, 10);
          curPage = 1;
          renderPager();
        });
        bar.querySelectorAll('.auto-pager-btn').forEach(function (b) {
          b.addEventListener('click', function () {
            var np = parseInt(this.getAttribute('data-p'), 10);
            if (!isNaN(np) && np >= 1 && np <= totalPages) {
              curPage = np;
              renderPager();
            }
          });
        });
      }

      renderPager();
    });
  })();

  // Global Thousand-Separator Formatter (.rupiah-input)
  (function () {
    function parseAngkaId(val) {
      if (typeof val === 'number') return isNaN(val) ? 0 : val;
      var s = String(val === null || val === undefined ? '' : val).trim();
      if (!s) return 0;
      s = s.replace(/\./g, '').replace(',', '.').replace(/[^0-9.\-]/g, '');
      var n = parseFloat(s);
      return isNaN(n) ? 0 : n;
    }

    function formatAngkaId(val) {
      if (val === '' || val === null || val === undefined) return '';
      var n = (typeof val === 'number') ? val : parseAngkaId(val);
      if (isNaN(n)) return '';
      return Math.round(n).toLocaleString('id-ID');
    }

    function formatLiveDigits(raw) {
      var s = String(raw || '');
      var neg = s.trim().charAt(0) === '-' ? '-' : '';
      var digits = s.replace(/\D/g, '');
      if (!digits) return neg;
      return neg + digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function bindRupiahInput(el) {
      if (!el || el.dataset.rupiahInit === '1') return;
      el.dataset.rupiahInit = '1';
      if (el.type === 'number') {
        el.type = 'text';
      }
      el.setAttribute('inputmode', 'numeric');
      if (!el.style.textAlign) {
        el.style.textAlign = 'right';
      }
      if (el.value !== '') {
        el.value = formatAngkaId(el.value);
      }

      el.addEventListener('input', function () {
        var oldVal = el.value;
        var selEnd = el.selectionEnd || oldVal.length;
        var digitsRight = oldVal.slice(selEnd).replace(/\D/g, '').length;
        var formatted = formatLiveDigits(oldVal);
        el.value = formatted;

        if (document.activeElement === el && el.setSelectionRange) {
          var pos = formatted.length;
          if (digitsRight > 0) {
            var count = 0;
            for (var i = formatted.length - 1; i >= 0; i--) {
              if (/\d/.test(formatted.charAt(i))) {
                count++;
                if (count === digitsRight) {
                  pos = i;
                  break;
                }
              }
            }
          }
          try { el.setSelectionRange(pos, pos); } catch (err) {}
        }
      });

      el.addEventListener('blur', function () {
        if (el.value !== '') {
          el.value = formatLiveDigits(el.value);
        }
      });
    }

    function initRupiahInputs(root) {
      var scope = root || document;
      scope.querySelectorAll('.rupiah-input').forEach(bindRupiahInput);
    }

    function setRupiahValue(el, val) {
      if (!el) return;
      if (val === '' || val === null || val === undefined) {
        el.value = '';
        return;
      }
      bindRupiahInput(el);
      el.value = formatAngkaId(val);
    }

    window.parseAngkaId = parseAngkaId;
    window.formatAngkaId = formatAngkaId;
    window.initRupiahInputs = initRupiahInputs;
    window.setRupiahValue = setRupiahValue;

    document.addEventListener('DOMContentLoaded', function () {
      initRupiahInputs(document);
    });

    // Bersihkan pemisah ribuan sebelum form dikirim ke server
    document.addEventListener('submit', function (e) {
      var form = e.target;
      if (!form || !form.querySelectorAll) return;
      var inputs = form.querySelectorAll('.rupiah-input');
      if (!inputs.length) return;
      inputs.forEach(function (el) {
        if (el.value !== '') {
          el.value = String(parseAngkaId(el.value));
        }
      });
      setTimeout(function () {
        inputs.forEach(function (el) {
          if (el.value !== '') {
            el.value = formatAngkaId(el.value);
          }
        });
      }, 60);
    }, true);
  })();
  // Global Popout Alert Helper & Auto-Trigger Flashdata
  (function () {
    var modal = document.getElementById('globalPopoutAlert');
    var iconWrap = document.getElementById('gpaIconWrap');
    var iconEl = document.getElementById('gpaIcon');
    var titleEl = document.getElementById('gpaTitle');
    var msgEl = document.getElementById('gpaMessage');
    var closeBtn = document.getElementById('gpaCloseBtn');

    window.showPopoutAlert = function (type, title, message) {
      if (!modal) return;
      var isErr = (type === 'error' || type === 'danger' || type === 'warning');
      iconWrap.style.background = isErr ? 'var(--error-bg, #fee2e2)' : 'var(--success-bg, #dcfce7)';
      iconWrap.style.color = isErr ? 'var(--error, #dc2626)' : 'var(--success, #059669)';
      iconEl.className = isErr ? 'bi bi-exclamation-triangle-fill' : 'bi bi-check-circle-fill';
      titleEl.textContent = title || (isErr ? 'Perhatian' : 'Berhasil Disimpan');
      msgEl.innerHTML = message || '';
      closeBtn.className = isErr ? 'btn btn-danger' : 'btn btn-primary';
      modal.classList.add('show');
      setTimeout(function () { if (closeBtn) closeBtn.focus(); }, 50);
    };

    window.closePopoutAlert = function () {
      if (modal) modal.classList.remove('show');
    };

    if (modal) {
      modal.addEventListener('click', function (e) {
        if (e.target === modal) window.closePopoutAlert();
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('show')) {
          window.closePopoutAlert();
        }
      });
    }

    <?php if (session()->getFlashdata('success')): ?>
      document.addEventListener('DOMContentLoaded', function () {
        window.showPopoutAlert('success', 'Berhasil Disimpan', <?= json_encode((string) session()->getFlashdata('success'), JSON_UNESCAPED_UNICODE) ?>);
      });
    <?php elseif (session()->getFlashdata('error')): ?>
      document.addEventListener('DOMContentLoaded', function () {
        window.showPopoutAlert('error', 'Perhatian / Validasi Gagal', <?= json_encode((string) session()->getFlashdata('error'), JSON_UNESCAPED_UNICODE) ?>);
      });
    <?php endif; ?>
  })();
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
