<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Pengaturan Sistem Global &amp; Backup Database</h1>
    <p class="page-desc">Kontrol kebijakan Pengunci Pagu RKA, modul THR &amp; Gaji Ke-13, pendaftaran akun operator, serta pencadangan database (.sql)</p>
  </div>
  <a href="<?= site_url('settings/backup-db') ?>" class="btn btn-success">
    <i class="bi bi-cloud-arrow-down-fill"></i> Download Full Backup Database (.sql)
  </a>
</div>

<form action="<?= site_url('settings/save') ?>" method="post">
  <?= csrf_field() ?>

  <div class="grid-2" style="align-items:start;">
    <!-- Kolom Kiri -->
    <div>
      <!-- Kebijakan Pengunci Pagu Anggaran -->
      <div class="card">
        <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-shield-lock"></i> 1. Kebijakan Pengunci Pagu Anggaran RKA</h3>
        <?php $bgMode = $settings['budget_guard_mode'] ?? 'hard'; ?>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Mode Validasi Pagu Sub-Kegiatan saat Input Gaji / THR / Gaji-13</label>
          <select name="budget_guard_mode" class="form-select">
            <option value="hard" <?= $bgMode === 'hard' ? 'selected' : '' ?>>Ketat / Hard Lock — Tolak otomatis jika pengajuan melebihi sisa pagu RKA (Rekomendasi)</option>
            <option value="soft" <?= $bgMode === 'soft' ? 'selected' : '' ?>>Peringatan / Soft Warning — Tampilkan peringatan merah namun tetap izinkan simpan</option>
          </select>
        </div>
      </div>

      <!-- Parameter THR Keagamaan -->
      <div class="card">
        <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-stars"></i> 2. Parameter Modul THR Keagamaan</h3>

        <div class="form-group">
          <label class="form-label">Status Akses Modul THR untuk Operator SKPD</label>
          <?php $thrEn = $settings['thr_enabled'] ?? '1'; ?>
          <select name="thr_enabled" class="form-select">
            <option value="1" <?= $thrEn === '1' ? 'selected' : '' ?>>Dibuka / Aktif (Operator &amp; Koordinator SKPD dapat menginput)</option>
            <option value="0" <?= $thrEn !== '1' ? 'selected' : '' ?>>Ditutup / Nonaktif (Hanya Superadmin &amp; Admin)</option>
          </select>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Metode Hitung Default THR</label>
            <?php $thrCt = $settings['thr_calc_type'] ?? 'fix'; ?>
            <select name="thr_calc_type" class="form-select">
              <option value="fix" <?= $thrCt === 'fix' ? 'selected' : '' ?>>Nominal Fix Merata</option>
              <option value="proporsional" <?= $thrCt === 'proporsional' ? 'selected' : '' ?>>Proporsional (n/12)</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Nominal Fix THR (Rp)</label>
            <input type="number" step="1" name="thr_fix_value" class="form-control" value="<?= esc($settings['thr_fix_value'] ?? '600000') ?>">
          </div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Bulan Acuan THR</label>
          <?php $thrRm = (int) ($settings['thr_reference_month'] ?? 3); ?>
          <select name="thr_reference_month" class="form-select">
            <?php for ($m = 1; $m <= 12; $m++): ?>
              <option value="<?= $m ?>" <?= $thrRm === $m ? 'selected' : '' ?>><?= bulan_indo($m) ?> (Bulan ke-<?= $m ?>)</option>
            <?php endfor; ?>
          </select>
        </div>
      </div>

      <!-- Informasi Lingkungan & Disaster Recovery -->
      <div class="card">
        <h3 style="font-size:1rem; font-weight:700; margin-bottom:12px;"><i class="bi bi-database-check"></i> 5. Informasi Lingkungan &amp; Cadangan</h3>
        <div class="table-responsive">
          <table class="table">
            <tbody>
              <tr>
                <td style="font-weight:600;">Framework &amp; Runtime</td>
                <td>CodeIgniter <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?> (PHP <?= esc(PHP_VERSION) ?>)</td>
              </tr>
              <tr>
                <td style="font-weight:600;">Database Aktif</td>
                <td>MySQL 8.0 (<code>u921668730_payroll</code>)</td>
              </tr>
              <tr>
                <td style="font-weight:600;">Pencadangan Mandiri</td>
                <td>
                  <a href="<?= site_url('settings/backup-db') ?>" class="btn btn-sm btn-secondary">
                    <i class="bi bi-download"></i> Unduh Snapshot SQL
                  </a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Kolom Kanan -->
    <div>
      <!-- Parameter Gaji Ke-13 -->
      <div class="card">
        <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-gift"></i> 3. Parameter Modul Gaji Ke-13</h3>

        <div class="form-group">
          <label class="form-label">Status Akses Modul Gaji Ke-13 untuk Operator SKPD</label>
          <?php $en = $settings['gaji13_enabled'] ?? '0'; ?>
          <select name="gaji13_enabled" class="form-select">
            <option value="1" <?= $en === '1' ? 'selected' : '' ?>>Dibuka / Aktif (Operator &amp; Koordinator SKPD dapat menginput)</option>
            <option value="0" <?= $en !== '1' ? 'selected' : '' ?>>Ditutup / Nonaktif (Hanya Superadmin &amp; Admin)</option>
          </select>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Metode Hitung Default Gaji-13</label>
            <?php $ct = $settings['gaji13_calc_type'] ?? 'fix'; ?>
            <select name="gaji13_calc_type" class="form-select">
              <option value="fix" <?= $ct === 'fix' ? 'selected' : '' ?>>Nominal Fix Merata</option>
              <option value="proporsional" <?= $ct === 'proporsional' ? 'selected' : '' ?>>Proporsional (n/12)</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Nominal Fix Gaji-13 (Rp)</label>
            <input type="number" step="1" name="gaji13_fix_value" class="form-control" value="<?= esc($settings['gaji13_fix_value'] ?? '600000') ?>">
          </div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Bulan Acuan Gaji Ke-13</label>
          <?php $rm = (int) ($settings['gaji13_reference_month'] ?? 6); ?>
          <select name="gaji13_reference_month" class="form-select">
            <?php for ($m = 1; $m <= 12; $m++): ?>
              <option value="<?= $m ?>" <?= $rm === $m ? 'selected' : '' ?>><?= bulan_indo($m) ?> (Bulan ke-<?= $m ?>)</option>
            <?php endfor; ?>
          </select>
        </div>
      </div>

      <!-- Pendaftaran Akun Operator SKPD -->
      <div class="card" style="border-left: 4px solid var(--accent);">
        <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-person-plus"></i> 4. Pendaftaran Akun Operator SKPD (Registrasi Mandiri)</h3>
        <?php $allowReg = $settings['allow_registration'] ?? '1'; ?>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Status Form Registrasi Operator Baru (<code>/register</code>)</label>
          <select name="allow_registration" class="form-select">
            <option value="1" <?= $allowReg === '1' ? 'selected' : '' ?>>Dibuka / Aktif — Operator SKPD baru dapat mendaftar mandiri via halaman Login</option>
            <option value="0" <?= $allowReg !== '1' ? 'selected' : '' ?>>Ditutup / Nonaktif — Form registrasi ditutup (Akun hanya dibuat manual oleh Superadmin)</option>
          </select>
          <small class="text-muted" style="display:block; margin-top:8px; line-height:1.45;">
            <i class="bi bi-info-circle"></i> Jika dinonaktifkan, tautan registrasi di halaman login akan bertanda terkunci dan URL <code>/register</code> otomatis dialihkan kembali ke login dengan pemberitahuan.
          </small>
        </div>
      </div>

      <div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
        <button type="submit" class="btn btn-primary" style="padding:11px 22px; font-size:0.95rem; font-weight:700; width:100%; justify-content:center;">
          <i class="bi bi-check2-circle"></i> Simpan Seluruh Pengaturan Global
        </button>
      </div>
    </div>
  </div>
</form>
<?= $this->endSection() ?>
