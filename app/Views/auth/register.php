<?php
  $tsConfig  = \App\Libraries\TurnstileVerifier::getConfig($sysSettings ?? []);
  $tsEnabled = $tsConfig['enabled'];
  $tsSiteKey = $tsConfig['site_key'];
?>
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
  <?php if ($tsEnabled): ?>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  <?php endif; ?>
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

    <form action="<?= site_url('register') ?>" method="post" enctype="multipart/form-data" id="registerForm">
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
        <label class="form-label">Kata Sandi <span style="color:var(--error);">*</span></label>
        <input type="password" name="password" id="regPwdInput" class="form-control" minlength="8" autocomplete="new-password" placeholder="Min. 8 karakter (Huruf Besar, Kecil, Angka & Simbol)" required>
        <div id="regPwdChecklist" style="display:grid; grid-template-columns:1fr 1fr; gap:4px 12px; margin-top:8px; padding:10px 12px; border-radius:var(--radius-sm); background:var(--field); border:1px solid var(--border); font-size:0.74rem; color:var(--text-3);">
          <div id="regChkLen"><i class="bi bi-circle"></i> Minimal 8 karakter</div>
          <div id="regChkUpper"><i class="bi bi-circle"></i> Huruf besar (A-Z)</div>
          <div id="regChkLower"><i class="bi bi-circle"></i> Huruf kecil (a-z)</div>
          <div id="regChkNum"><i class="bi bi-circle"></i> Angka (0-9)</div>
          <div id="regChkSym" style="grid-column:1 / -1;"><i class="bi bi-circle"></i> Simbol (!@#$%^&amp;* dll.)</div>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Unggah SK Penunjukan / Surat Tugas (Wajib, khusus PDF maks. 2 MB) <span style="color:var(--error);">*</span></label>
        <input type="file" name="upload_file" id="regUploadFile" class="form-control" accept=".pdf,application/pdf" required>
        <div style="font-size:0.74rem; color:var(--text-3); margin-top:4px;">Wajib melampirkan dokumen SK Penunjukan resmi dalam format <strong>PDF</strong> dengan ukuran maksimal <strong>2 MB</strong>.</div>
        <div id="regFileError" style="font-size:0.75rem; color:var(--error); font-weight:600; margin-top:4px; display:none;"></div>
      </div>

      <?php if ($tsEnabled): ?>
      <div style="background:#f0f9ff; border:1px solid #bae6fd; border-radius:10px; padding:10px 12px; margin:12px 0 14px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; font-size:0.74rem; font-weight:700; color:#0369a1;">
          <span><i class="bi bi-shield-check"></i> Verifikasi Keamanan</span>
          <span style="font-size:0.66rem; font-weight:800; background:#fff; color:#0284c7; border:1px solid #bae6fd; padding:2px 8px; border-radius:999px;">Cloudflare Turnstile</span>
        </div>
        <div style="display:flex; justify-content:center; min-height:65px;">
          <div class="cf-turnstile" data-sitekey="<?= esc($tsSiteKey) ?>" data-theme="light" data-size="flexible"></div>
        </div>
      </div>
      <?php endif; ?>

      <button type="submit" class="btn btn-primary" style="width:100%; padding:11px; margin-top:6px;">
        <i class="bi bi-send"></i> Kirim Permohonan Pendaftaran
      </button>
    </form>

    <div style="border-top:1px solid var(--border); margin-top:20px; padding-top:16px; text-align:center; font-size:0.86rem;">
      <a href="<?= site_url('login') ?>"><i class="bi bi-arrow-left"></i> Kembali ke halaman Masuk</a>
    </div>
  </div>
  <script>
  (function () {
    var pwdEl   = document.getElementById('regPwdInput');
    var fileEl  = document.getElementById('regUploadFile');
    var fileErr = document.getElementById('regFileError');
    var formEl  = document.getElementById('registerForm');
    var cLen    = document.getElementById('regChkLen');
    var cUpper  = document.getElementById('regChkUpper');
    var cLower  = document.getElementById('regChkLower');
    var cNum    = document.getElementById('regChkNum');
    var cSym    = document.getElementById('regChkSym');

    function setRule(el, ok, label) {
      if (!el) return;
      el.style.color = ok ? 'var(--success)' : 'var(--text-3)';
      el.style.fontWeight = ok ? '700' : '400';
      el.innerHTML = '<i class="bi ' + (ok ? 'bi-check-circle-fill' : 'bi-circle') + '"></i> ' + label;
    }

    function checkPasswordRules() {
      var v = pwdEl ? pwdEl.value : '';
      var okLen   = v.length >= 8;
      var okUpper = /[A-Z]/.test(v);
      var okLower = /[a-z]/.test(v);
      var okNum   = /[0-9]/.test(v);
      var okSym   = /[^A-Za-z0-9\s]/.test(v);
      setRule(cLen,   okLen,   'Minimal 8 karakter');
      setRule(cUpper, okUpper, 'Huruf besar (A-Z)');
      setRule(cLower, okLower, 'Huruf kecil (a-z)');
      setRule(cNum,   okNum,   'Angka (0-9)');
      setRule(cSym,   okSym,   'Simbol (!@#$%^&* dll.)');
      return okLen && okUpper && okLower && okNum && okSym;
    }

    function validateFile() {
      if (!fileEl) return false;
      var f = fileEl.files && fileEl.files[0];
      if (!f) {
        if (fileErr) {
          fileErr.textContent = 'SK Penunjukan / Surat Tugas (PDF) wajib diunggah.';
          fileErr.style.display = 'block';
        }
        return false;
      }
      var isPdf = /\.pdf$/i.test(f.name) && (!f.type || f.type === 'application/pdf' || f.type === 'application/x-pdf');
      if (!isPdf) {
        if (fileErr) {
          fileErr.textContent = 'Format file harus PDF (.pdf).';
          fileErr.style.display = 'block';
        }
        fileEl.value = '';
        return false;
      }
      if (f.size > 2 * 1024 * 1024) {
        if (fileErr) {
          fileErr.textContent = 'Ukuran file SK Penunjukan maksimal 2 MB (file Anda: ' + (f.size / (1024 * 1024)).toFixed(2) + ' MB).';
          fileErr.style.display = 'block';
        }
        fileEl.value = '';
        return false;
      }
      if (fileErr) {
        fileErr.style.display = 'none';
        fileErr.textContent = '';
      }
      return true;
    }

    if (pwdEl) pwdEl.addEventListener('input', checkPasswordRules);
    if (fileEl) fileEl.addEventListener('change', validateFile);
    if (formEl) {
      formEl.addEventListener('submit', function (e) {
        if (!checkPasswordRules()) {
          e.preventDefault();
          alert('Kata sandi wajib minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, angka, dan simbol.');
          if (pwdEl) pwdEl.focus();
          return;
        }
        if (!validateFile()) {
          e.preventDefault();
          if (fileEl) fileEl.focus();
        }
      });
    }
  })();
  </script>
</body>
</html>

