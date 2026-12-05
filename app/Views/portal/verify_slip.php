<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Verifikasi Slip Gaji QR') ?></title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-kalsel.png?v=' . APP_VERSION) ?>">
  <link rel="shortcut icon" href="<?= base_url('favicon.ico?v=' . APP_VERSION) ?>">
  <link rel="apple-touch-icon" href="<?= base_url('assets/img/logo-kalsel.png?v=' . APP_VERSION) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css?v=' . APP_VERSION) ?>">
</head>
<body>
  <main style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding:28px 16px;">
    <div style="width:100%; max-width:540px; background:var(--surface); border:1px solid var(--border); border-radius:18px; padding:32px; box-shadow:var(--shadow);">
      <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
        <div style="width:44px; height:44px; border-radius:12px; display:grid; place-items:center; background:var(--accent-soft); color:var(--accent); font-size:1.3rem;">
          <i class="bi bi-qr-code-scan"></i>
        </div>
        <div>
          <div style="font-weight:800; font-size:1.05rem;">VERIFIKASI DOKUMEN ELEKTRONIK</div>
          <div style="font-size:0.78rem; color:var(--text-3);">Sistem PW-PAYROLL Pemerintah Provinsi Kalimantan Selatan</div>
        </div>
      </div>

      <form method="get" action="<?= site_url('verify-slip') ?>" style="display:flex; gap:8px; margin-bottom:20px;">
        <input type="text" name="t" value="<?= esc($token) ?>" class="form-control" placeholder="Masukkan kode token QR (contoh: M.12.405.a1b2c3d4e5f6)" required>
        <button type="submit" class="btn btn-primary">Verifikasi</button>
      </form>

      <?php if ($token !== ''): ?>
        <?php if ($isValid && $record): ?>
          <div style="background:var(--success-bg); border:1px solid rgba(16,185,129,.4); border-radius:12px; padding:18px; margin-bottom:18px;">
            <div style="display:flex; align-items:center; gap:10px; color:var(--success); font-weight:800; font-size:1rem; margin-bottom:10px;">
              <i class="bi bi-patch-check-fill" style="font-size:1.35rem;"></i>
              <span>DOKUMEN ASLI &amp; TERVERIFIKASI SISTEM</span>
            </div>
            <table style="width:100%; font-size:0.84rem; border-collapse:collapse;">
              <tr><td style="padding:4px 0; color:var(--text-3); width:145px;">Jenis Dokumen</td><td style="font-weight:700;"><?= esc($record['jenis_dokumen']) ?></td></tr>
              <tr><td style="padding:4px 0; color:var(--text-3);">Periode</td><td style="font-weight:700;"><?= esc($record['periode_label']) ?></td></tr>
              <tr><td style="padding:4px 0; color:var(--text-3);">Nama Pegawai</td><td style="font-weight:700;"><?= esc($record['nama']) ?></td></tr>
              <tr><td style="padding:4px 0; color:var(--text-3);">NIP PPPK-PW</td><td><code><?= esc($record['nip']) ?></code></td></tr>
              <tr><td style="padding:4px 0; color:var(--text-3);">Instansi / SKPD</td><td><?= esc($record['nama_skpd']) ?></td></tr>
              <tr><td style="padding:4px 0; color:var(--text-3);">Penghasilan Bersih</td><td style="font-weight:800; color:var(--success); font-size:1rem;"><?= rupiah($record['total_amount']) ?></td></tr>
              <tr><td style="padding:4px 0; color:var(--text-3);">Status Pencairan</td><td><?= workflow_badge($record['workflow_status'] ?? 'draft') ?></td></tr>
            </table>
          </div>
        <?php else: ?>
          <div class="alert alert-error">
            <i class="bi bi-shield-exclamation"></i>
            <span><strong>TIDAK VALID!</strong> Kode tanda tangan digital QR tidak cocok atau dokumen tidak terdaftar pada database PW-PAYROLL Pemprov Kalsel.</span>
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <div style="display:flex; justify-content:space-between; font-size:0.82rem; border-top:1px solid var(--border); padding-top:14px;">
        <a href="<?= site_url('portal-pegawai') ?>">&larr; Portal Mandiri Pegawai</a>
        <a href="<?= site_url('login') ?>">Halaman Operator SKPD</a>
      </div>
    </div>
  </main>
</body>
</html>

