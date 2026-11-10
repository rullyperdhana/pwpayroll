<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Pengaturan Sistem Global &amp; Backup Database</h1>
    <p class="page-desc">Kontrol kebijakan Pengunci Pagu RKA, modul THR &amp; Gaji Ke-13, pendaftaran akun operator, serta pencadangan database (.sql)</p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <?php if (! empty($isSuper)): ?>
    <a href="<?= site_url('system-update') ?>" class="btn btn-primary">
      <i class="bi bi-cloud-arrow-down"></i> Pembaruan Sistem (GitHub)
    </a>
    <?php endif; ?>
    <a href="<?= site_url('settings/backup-db') ?>" class="btn btn-success">
      <i class="bi bi-cloud-arrow-down-fill"></i> Download Backup (.sql)
    </a>
  </div>
</div>

<form action="<?= site_url('settings/save') ?>" method="post" enctype="multipart/form-data">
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

      <!-- Gateway WhatsApp Notifikasi Pegawai (Pelayanan SP2D Cair) -->
      <div class="card" style="border-left: 4px solid #10b981;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
          <h3 style="font-size:1rem; font-weight:700; margin:0; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-whatsapp" style="color:#10b981;"></i> 3. Gateway WhatsApp Notifikasi Pegawai (SP2D Cair)
          </h3>
          <span class="badge badge-success" style="font-size:0.75rem;"><i class="bi bi-lightning-charge-fill"></i> Notifikasi Otomatis</span>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Status Gateway WhatsApp</label>
            <?php $waEn = $settings['wa_enabled'] ?? '1'; ?>
            <select name="wa_enabled" class="form-select">
              <option value="1" <?= $waEn === '1' ? 'selected' : '' ?>>Aktif (Kirim notifikasi saat SP2D Cair)</option>
              <option value="0" <?= $waEn !== '1' ? 'selected' : '' ?>>Nonaktif (Matikan layanan pesan)</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Penyedia Gateway (Provider)</label>
            <?php $waProv = $settings['wa_provider'] ?? 'fonnte'; ?>
            <select name="wa_provider" class="form-select">
              <option value="fonnte" <?= $waProv === 'fonnte' ? 'selected' : '' ?>>Fonnte (Rekomendasi Indonesia)</option>
              <option value="wablas" <?= $waProv === 'wablas' ? 'selected' : '' ?>>Wablas</option>
              <option value="generic" <?= $waProv === 'generic' ? 'selected' : '' ?>>Generic HTTP POST / REST API</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">URL Endpoint API Gateway</label>
          <input type="text" name="wa_api_url" class="form-control" value="<?= esc($settings['wa_api_url'] ?? 'https://api.fonnte.com/send') ?>" placeholder="https://api.fonnte.com/send">
        </div>

        <div class="form-group">
          <label class="form-label">API Token / Kunci Otorisasi</label>
          <input type="password" name="wa_api_token" class="form-control" value="<?= esc($settings['wa_api_token'] ?? '') ?>" placeholder="Masukkan API Token / Authorization Bearer (Kosongkan jika simulasi)">
          <small class="text-muted" style="display:block; margin-top:4px;">
            <i class="bi bi-shield-check"></i> Jika token dikosongkan, sistem berjalan dalam <strong>Mode Simulasi Sandbox</strong> (aman untuk uji coba tanpa pulsa/kredit terpotong).
          </small>
        </div>

        <div class="form-group">
          <label class="form-label">Template Pesan Gaji Bulanan</label>
          <textarea name="wa_template_gaji" class="form-control" rows="3"><?= esc($settings['wa_template_gaji'] ?? 'Yth. Bpk/Ibu {nama} (NIP. {nip}), Gaji PPPK-PW Anda bulan {bulan} {tahun} sebesar {nominal} telah dicairkan ke rekening Bank Kalsel Anda ({no_rekening}) melalui SP2D No. {no_sp2d} tgl {tgl_sp2d}. Cek slip digital Anda di: {link_slip}.') ?></textarea>
          <small class="text-muted" style="display:block; margin-top:4px; font-size:0.75rem;">
            Placeholder: <code>{nama}</code>, <code>{nip}</code>, <code>{bulan}</code>, <code>{tahun}</code>, <code>{nominal}</code>, <code>{no_rekening}</code>, <code>{nama_skpd}</code>, <code>{no_sp2d}</code>, <code>{tgl_sp2d}</code>, <code>{link_slip}</code>
          </small>
        </div>

        <div class="grid-2">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Template THR Keagamaan</label>
            <textarea name="wa_template_thr" class="form-control" rows="3"><?= esc($settings['wa_template_thr'] ?? 'Yth. Bpk/Ibu {nama}, THR Keagamaan PPPK-PW TA {tahun} sebesar {nominal} telah dicairkan ke rekening Bank Kalsel ({no_rekening}). Terima kasih.') ?></textarea>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Template Gaji Ke-13</label>
            <textarea name="wa_template_gaji13" class="form-control" rows="3"><?= esc($settings['wa_template_gaji13'] ?? 'Yth. Bpk/Ibu {nama}, Gaji Ke-13 PPPK-PW TA {tahun} sebesar {nominal} telah dicairkan ke rekening Bank Kalsel ({no_rekening}). Terima kasih.') ?></textarea>
          </div>
        </div>
      </div>

      <!-- Informasi Versi, Lingkungan & Disaster Recovery -->
      <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
          <h3 style="font-size:1rem; font-weight:700; margin:0;"><i class="bi bi-info-circle-fill"></i> 6. Informasi Versi &amp; Cadangan Sistem</h3>
          <span class="badge badge-success" style="font-size:0.75rem;"><i class="bi bi-check-circle"></i> Versi Stabil</span>
        </div>
        <div class="table-responsive">
          <table class="table">
            <tbody>
              <tr>
                <td style="font-weight:600; width:40%;">Versi Aplikasi</td>
                <td>
                  <strong>PW-PAYROLL <?= app_version() ?></strong>
                  <span class="text-muted" style="font-size:0.8rem; margin-left:4px;">(<?= app_codename() ?>)</span>
                </td>
              </tr>
              <tr>
                <td style="font-weight:600;">Tanggal Rilis / Build</td>
                <td><?= app_build_date() ?></td>
              </tr>
              <tr>
                <td style="font-weight:600;">Framework &amp; Runtime</td>
                <td>CodeIgniter <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?> (PHP <?= esc(PHP_VERSION) ?>)</td>
              </tr>
              <tr>
                <td style="font-weight:600;">Database Engine</td>
                <td>MySQL 8.0+ (InnoDB)</td>
              </tr>
              <tr>
                <td style="font-weight:600;">Riwayat Perubahan</td>
                <td>
                  <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('modalChangelog').style.display='flex'">
                    <i class="bi bi-journal-text"></i> Lihat Catatan Versi (Changelog)
                  </button>
                </td>
              </tr>
              <tr>
                <td style="font-weight:600;">Pencadangan Mandiri</td>
                <td>
                  <a href="<?= site_url('settings/backup-db') ?>" class="btn btn-sm btn-success">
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

      <!-- Logo Resmi Pemerintah Daerah (Pemprov Kalsel) -->
      <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
          <h3 style="font-size:1rem; font-weight:700; margin:0;"><i class="bi bi-image"></i> 4. Logo Resmi Pemerintah Daerah (Pemprov Kalsel)</h3>
          <span class="badge badge-info" style="font-size:0.75rem;"><i class="bi bi-award-fill"></i> Kop &amp; Branding</span>
        </div>

        <div style="display:flex; gap:16px; align-items:center; background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:14px; margin-bottom:14px;">
          <div style="width:78px; height:78px; background:#fff; border:1px solid var(--border); border-radius:8px; display:flex; align-items:center; justify-content:center; padding:6px; flex-shrink:0; box-shadow:0 1px 3px rgba(0,0,0,0.06);">
            <img id="previewGlobalLogo" src="<?= esc(get_report_logo_url()) ?>" alt="Logo Pemprov Kalsel" style="max-height:100%; max-width:100%; object-fit:contain;">
          </div>
          <div style="flex:1; min-width:0;">
            <div style="font-weight:700; font-size:0.9rem; color:var(--text); margin-bottom:3px;">Lambang Resmi Aktif</div>
            <div style="font-size:0.78rem; color:var(--text-3); word-break:break-all; margin-bottom:6px;">
              Path: <code><?= esc($settings['app_logo'] ?? 'assets/img/logo-kalsel.png') ?></code>
            </div>
            <div style="font-size:0.78rem; color:var(--text-2);">
              Digunakan secara default pada seluruh Kop Dokumen Cetak SKPD, Slip Gaji, Halaman Login, dan Sidebar Navigasi.
            </div>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Unggah File Logo Baru (Opsional)</label>
          <input type="file" name="app_logo_file" id="app_logo_file" class="form-control" accept="image/png,image/jpeg,image/svg+xml,image/webp">
          <small class="text-muted" style="display:block; margin-top:6px; font-size:0.78rem; line-height:1.4;">
            Format didukung: <strong>PNG transparan</strong>, <strong>SVG</strong>, <strong>JPG</strong>, <strong>WebP</strong> (Maks. 5 MB).
          </small>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label style="display:flex; align-items:center; gap:8px; font-size:0.85rem; cursor:pointer; color:var(--text-2);">
            <input type="checkbox" name="reset_logo" id="reset_logo" value="1">
            <span>Kembalikan ke Logo Default Resmi Pemprov Kalimantan Selatan (Aset Bawaan)</span>
          </label>
        </div>
      </div>

      <!-- Pendaftaran Akun Operator SKPD -->
      <div class="card" style="border-left: 4px solid var(--accent);">
        <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-person-plus"></i> 5. Pendaftaran Akun Operator SKPD (Registrasi Mandiri)</h3>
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

<!-- Card Uji Coba Pengiriman Pesan WhatsApp (Test Gateway) -->
<div class="card" style="margin-top:20px; border-left:4px solid #059669;">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
    <div>
      <h3 style="font-size:1rem; font-weight:700; margin:0; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-send-check" style="color:#059669;"></i> Uji Coba Pengiriman Pesan WhatsApp (Test Gateway Connection)
      </h3>
      <p style="font-size:0.8rem; color:var(--text-3); margin-top:3px; margin-bottom:0;">
        Kirim pesan tes ke nomor ponsel Anda untuk memastikan API Token dan URL Gateway berfungsi dengan baik.
      </p>
    </div>
  </div>

  <form action="<?= site_url('settings/test-wa') ?>" method="post" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
    <?= csrf_field() ?>
    <div style="flex:1; min-width:240px;">
      <label class="form-label">Nomor WhatsApp Tujuan Uji Coba</label>
      <input type="text" name="test_phone" class="form-control" placeholder="Contoh: 08123456789 atau 628123456789" required>
    </div>
    <button type="submit" class="btn" style="background:#059669; color:#fff; font-weight:700; padding:9px 18px;">
      <i class="bi bi-send-fill"></i> Kirim Pesan Tes WhatsApp
    </button>
  </form>
</div>

<!-- Modal Changelog / Catatan Versi -->
<div id="modalChangelog" class="modal-backdrop" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:9999; align-items:center; justify-content:center; padding:20px;">
  <div style="background:var(--surface); border:1px solid var(--border); border-radius:14px; max-width:680px; width:100%; max-height:85vh; display:flex; flex-direction:column; box-shadow:var(--shadow-lg);">
    <div style="padding:18px 24px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:36px; height:36px; border-radius:10px; background:var(--accent-soft); color:var(--accent); display:grid; place-items:center; font-size:1.1rem;">
          <i class="bi bi-clock-history"></i>
        </div>
        <div>
          <h3 style="font-size:1.05rem; font-weight:800; margin:0;">Catatan Rilis &amp; Riwayat Versi (Changelog)</h3>
          <div style="font-size:0.75rem; color:var(--text-3);">Aplikasi PW-PAYROLL Pemprov Kalimantan Selatan</div>
        </div>
      </div>
      <button type="button" class="btn btn-secondary btn-icon" onclick="document.getElementById('modalChangelog').style.display='none'">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <div style="padding:24px; overflow-y:auto; flex:1; font-size:0.88rem; line-height:1.6;">
      <!-- Versi 2.3.1 -->
      <div style="margin-bottom:24px; border-left:3px solid var(--accent); padding-left:14px;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
          <strong style="font-size:1rem; color:var(--text);">Versi 2.3.1</strong>
          <span class="badge badge-success" style="font-size:0.7rem;">Rilis Terbaru</span>
          <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 November 2026</span>
        </div>
        <ul style="margin:0 0 0 16px; padding:0;">
          <li><strong>Penyelarasan Volume Koefisien Bulan</strong>: Menyeragamkan default volume bulan menjadi 12 Bulan penuh sesuai standar tahun anggaran APBD, serta memprioritaskan input formulir pengguna secara dinamis saat melakukan hitung ulang.</li>
        </ul>
      </div>

      <!-- Versi 2.3.0 -->
      <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
          <strong style="font-size:1rem; color:var(--text);">Versi 2.3.0</strong>
          <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Modul Perencanaan</span>
          <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 November 2026</span>
        </div>
        <ul style="margin:0 0 0 16px; padding:0;">
          <li><strong>Modul Baru: Perencanaan Anggaran Belanja PPPK-PW (<code>/perencanaan-anggaran</code>)</strong>: Menghadirkan modul perencanaan kebutuhan belanja berbasis Akun BAS <strong>5.1.02 (Belanja Barang &amp; Jasa)</strong> khusus <strong>Admin BPKAD / Superadmin</strong> untuk penyusunan usulan RKA/DPA APBD.</li>
          <li><strong>Basis Data Gaji Flat Riil Database</strong>: Mengagregasi data upah pokok dan tunjangan secara riil dari master data <code>pegawai_pw</code>, serta menghitung otomatis 4 komponen beban APBD (Upah Flat, Iuran BPJS 4% Pemda plafon 12jt, Iuran JKK 0,24% Pemda, Iuran JKM 0,72% Pemda).</li>
          <li><strong>Penyusunan Kertas Kerja Format Standar RKA SIPD-RI</strong>: Menyusun rincian belanja ke dalam 7 klaster nomenklatur jabatan pelaksana lengkap dengan kode rekening (<code>5.1.02.02.0002.xxxxx</code>), koefisien volume <code>Orang × Bulan</code>, satuan <code>Orang / Bulan</code>, dan spesifikasi rentang upah.</li>
          <li><strong>Cetak Kertas Kerja A4 &amp; Ekspor Excel SIPD</strong>: Lembar cetak resmi A4 Landscape dengan tanda watermark <strong>DRAF</strong> jika berstatus draf, serta tombol ekspor CSV/Excel siap salin ke sistem SIPD-RI.</li>
        </ul>
      </div>

      <!-- Versi 2.2.3 -->
      <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
          <strong style="font-size:1rem; color:var(--text);">Versi 2.2.3</strong>
          <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Bug Fix</span>
          <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 November 2026</span>
        </div>
        <ul style="margin:0 0 0 16px; padding:0;">
          <li><strong>Perbaikan Bug Helper Bulan pada Menu Rekon IWP</strong>: Memperbaiki kendala pemanggilan nama bulan pada formulir filter dan cetak laporan <code>/rekon-iwp</code>, serta mendaftarkan <code>nama_bulan()</code> dan <code>bulan_indo()</code> secara permanen di helper sistem.</li>
        </ul>
      </div>

      <!-- Versi 2.2.2 -->
      <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
          <strong style="font-size:1rem; color:var(--text);">Versi 2.2.2</strong>
          <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Rekon BPJS &amp; IWP</span>
          <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 November 2026</span>
        </div>
        <ul style="margin:0 0 0 16px; padding:0;">
          <li><strong>Menu Khusus Rekon IWP BPJS Kesehatan Admin (<code>/rekon-iwp</code>)</strong>: Modul rekonsiliasi iuran BPJS Kesehatan resmi untuk BPKAD dan Kasda, memuat ringkasan KPI eksekutif (Jiwa, Bruto, IWP 1% Pegawai, Iuran 4% Pemda, Grand Total 5%), filter periode bulanan/tahunan, tab ganda (Rekon per SKPD dan Rekon per Jabatan), cetak dokumen resmi A4 Landscape, dan ekspor CSV.</li>
          <li><strong>Penyederhanaan Lembar Kulit Gaji</strong>: Menghilangkan kolom 4% Pemda dan 5% Total Iuran dari lembar cetak Kulit Gaji (<code>/payment/print-rekap</code>, <code>/thr/print-rekap</code>, <code>/gaji13/print-rekap</code>) dan tampilan detail gaji, berfokus murni pada potongan riil <strong>IWP 1% Berdasarkan Jabatan</strong>.</li>
        </ul>
      </div>

      <!-- Versi 2.2.1 -->
      <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
          <strong style="font-size:1rem; color:var(--text);">Versi 2.2.1</strong>
          <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">IWP per Jabatan</span>
          <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 November 2026</span>
        </div>
        <ul style="margin:0 0 0 16px; padding:0;">
          <li><strong>Pengelompokan Iuran Wajib Pegawai (IWP) Berdasarkan Jabatan</strong>: Menghadirkan tabel rekapitulasi potongan IWP (BPJS Kesehatan) yang dikelompokkan berdasarkan nama jabatan pegawai PPPK-PW, merinci jumlah jiwa, total bruto, potongan IWP 1% pegawai, iuran 4% pemberi kerja (Pemprov Kalsel), dan total setoran iuran 5% sesuai Perpres 75/2019 &amp; 64/2020.</li>
          <li><strong>Penyajian pada Lembar Rekap (Kulit Gaji)</strong>: Terintegrasi sebagai Bagian III pada lembar cetak Kulit Gaji (<code>/payment/print-rekap</code>, <code>/thr/print-rekap</code>, dan <code>/gaji13/print-rekap</code>).</li>
          <li><strong>Ringkasan Interaktif di Layar Detail Penggajian</strong>: Kartu ringkasan interaktif IWP per Jabatan disematkan langsung di bawah daftar nominatif pada layar <code>/payment/detail</code>.</li>
        </ul>
      </div>

      <!-- Versi 2.2.0 -->
      <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
          <strong style="font-size:1rem; color:var(--text);">Versi 2.2.0</strong>
          <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Kulit Gaji SIMGAJI</span>
          <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 November 2026</span>
        </div>
        <ul style="margin:0 0 0 16px; padding:0;">
          <li><strong>Dokumen Cetak Baru: Rekapitulasi Gaji (Kulit Gaji SIMGAJI)</strong>: Menghadirkan dokumen sampul rekapitulasi eksekutif (*Kulit Gaji*) yang memuat ikhtisar komponen belanja pegawai (Gaji Pokok, Tunjangan, PPh 21 TER, IWP BPJS), tabel rekapitulasi beban per golongan ruang, dan lembar pengesahan tanda tangan 3 pejabat (Kepala SKPD, PPTK, Bendahara Pengeluaran).</li>
          <li><strong>Terintegrasi di Seluruh Modul Penggajian</strong>: Tersedia pada Gaji Bulanan (<code>/payment/print-rekap</code>), THR (<code>/thr/print-rekap</code>), dan Gaji Ke-13 (<code>/gaji13/print-rekap</code>) dengan tombol aksi langsung di halaman rincian dan tabel daftar.</li>
          <li><strong>Standar Kertas A4 &amp; Proteksi Status</strong>: Diformat pas 1 lembar A4 Portrait serta terintegrasi otomatis dengan proteksi watermark <strong>DRAF</strong> saat status masih berupa draft.</li>
        </ul>
      </div>

      <!-- Versi 2.1.3 -->
      <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.9;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
          <strong style="font-size:1rem; color:var(--text);">Versi 2.1.3</strong>
          <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Kertas A4 &amp; DRAF</span>
          <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 November 2026</span>
        </div>
        <ul style="margin:0 0 0 16px; padding:0;">
          <li><strong>Standarisasi Kertas Cetak A4</strong>: Seluruh dokumen resmi (Daftar Gaji, THR, Gaji-13, Kwitansi, SPTJM, dan Slip Gaji) terstandarisasi otomatis ke kertas A4 (ISO 216).</li>
          <li><strong>Proteksi Watermark &amp; Tulisan DRAF</strong>: Dokumen yang masih berstatus <em>Draft SKPD</em> otomatis mencantumkan watermark tulisan <strong>DRAF</strong> besar melintang serta pita peringatan dinas untuk mencegah pencairan sebelum verifikasi.</li>
        </ul>
      </div>

      <!-- Versi 2.1.2 -->
      <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.9;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
          <strong style="font-size:1rem; color:var(--text);">Versi 2.1.2</strong>
          <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Alur 3-Tier</span>
          <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 November 2026</span>
        </div>
        <ul style="margin:0 0 0 16px; padding:0;">
          <li><strong>Penyederhanaan Workflow (Penghapusan Status SPM)</strong>: Mengeliminasi status SPM yang redundan, diselaraskan dengan kenyataan operasional bahwa dokumen SPP/SPM di SIPD-RI baru dapat disusun setelah daftar nominatif berstatus terverifikasi dan dicetak sebagai lampiran.</li>
          <li><strong>Alur Status 3-Tier yang Bersih</strong>: Alur pencairan kini terdiri dari 3 tahap tegas: <em>Draft SKPD</em> &rarr; <em>Terverifikasi SKPD (Siap Lampiran)</em> &rarr; <em>SP2D Cair (Admin BPKAD)</em>.</li>
          <li><strong>Penyelarasan Seluruh Modul</strong>: Modul Gaji Bulanan, THR, Gaji Ke-13, dan Matriks Monitoring Kepatuhan 12 Bulan telah dibersihkan dari opsi status dan input Nomor SPM.</li>
        </ul>
      </div>

      <!-- Versi 2.1.1 -->
      <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.9;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
          <strong style="font-size:1rem; color:var(--text);">Versi 2.1.1</strong>
          <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Pemisahan Wewenang</span>
          <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 November 2026</span>
        </div>
        <ul style="margin:0 0 0 16px; padding:0;">
          <li><strong>Pemisahan Wewenang Workflow Penggajian (SKPD vs BPKAD)</strong>: SKPD hanya berwenang memeriksa dan menandai <em>Terverifikasi Benar</em>. Wewenang penerbitan, pengesahan, dan input Nomor &amp; Tanggal SP2D dialihkan sepenuhnya ke Admin BPKAD.</li>
          <li><strong>Proteksi Akses Berlapis</strong>: Validasi backend otomatis menolak upaya pengubahan status ke SP2D oleh akun SKPD.</li>
          <li><strong>Tampilan Alur Dinamis</strong>: Panel status terpisah yang informatif pada modul Gaji Bulanan, THR, dan Gaji Ke-13.</li>
        </ul>
      </div>

      <!-- Versi 2.1.0 -->
      <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.9;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
          <strong style="font-size:1rem; color:var(--text);">Versi 2.1.0</strong>
          <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Fitur RBAC &amp; Mobile</span>
          <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 November 2026</span>
        </div>
        <ul style="margin:0 0 0 16px; padding:0;">
          <li><strong>Role-Based Access Control (RBAC) Dinamis</strong>: Konfigurasi matriks 16 modul &amp; 6 aksi (View, Create, Edit, Delete, Export, Verify) serta Custom User Overrides.</li>
          <li><strong>Responsivitas Mobile &amp; Hamburger Menu</strong>: Navigasi sidebar drawer responsif dengan backdrop dan auto-close.</li>
          <li><strong>Pengelompokan Navigasi Side Menu</strong>: Dikelompokkan ke 4 kategori fungsional (Eksekutif, Kepegawaian, Penggajian, Master &amp; Administrasi).</li>
          <li><strong>Manajemen Pendaftaran Operator</strong>: Saklar buka/tutup form pendaftaran mandiri operator SKPD via halaman login.</li>
          <li><strong>Pembersihan Data Rahasia</strong>: Template basis data <code>database_schema.sql</code> bersih tanpa data pribadi untuk kemudahan deployment.</li>
        </ul>
      </div>

      <!-- Versi 2.0.0 -->
      <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.9;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
          <strong style="font-size:1rem; color:var(--text);">Versi 2.0.0</strong>
          <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Major Upgrade</span>
          <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">05 November 2026</span>
        </div>
        <ul style="margin:0 0 0 16px; padding:0;">
          <li>Migrasi penuh ke <strong>CodeIgniter 4.7.5</strong> &amp; <strong>PHP 8.2+ / 8.3</strong> dengan database <strong>MySQL 8.0+</strong>.</li>
          <li>Penyesuaian <strong>Tahun Anggaran 2027</strong> dan pemetaan 6.322 pegawai aktif PPPK-PW se-Kalsel.</li>
          <li>Implementasi perhitungan <strong>PPh 21 TER (PP 58/2023 &amp; PMK 168/2023)</strong> Kategori A, B, dan C.</li>
          <li>Ekspor berkas batch transfer <strong>CMS Bank Kalsel</strong>.</li>
          <li>Verifikasi Slip Gaji anti-pemalsuan dengan <strong>QR Code SVG mandiri</strong> &amp; hash <strong>HMAC-SHA256</strong>.</li>
          <li>Fitur <strong>Budget Guard</strong> (pengunci pagu RKA sub-kegiatan).</li>
          <li>Modul Gaji Ke-13, THR Keagamaan, Gaji Susulan, dan Audit Trail.</li>
        </ul>
      </div>

      <!-- Versi 1.0.0 -->
      <div style="border-left:3px solid var(--border); padding-left:14px; opacity:.75;">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
          <strong style="font-size:1rem; color:var(--text);">Versi 1.0.0</strong>
          <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-3);">Legacy</span>
          <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">2024 / 2025</span>
        </div>
        <ul style="margin:0 0 0 16px; padding:0;">
          <li>Sistem awal penatausahaan honorarium dan slip gaji manual PPPK-PW.</li>
        </ul>
      </div>
    </div>

    <div style="padding:14px 24px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
      <span style="font-size:0.78rem; color:var(--text-3);">Standar Penomoran Versi: Semantic Versioning (vMAJOR.MINOR.PATCH)</span>
      <button type="button" class="btn btn-secondary" onclick="document.getElementById('modalChangelog').style.display='none'">Tutup</button>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('app_logo_file')?.addEventListener('change', function () {
  if (this.files && this.files[0]) {
    var reader = new FileReader();
    reader.onload = function (e) {
      var pv = document.getElementById('previewGlobalLogo');
      if (pv) pv.src = e.target.result;
    };
    reader.readAsDataURL(this.files[0]);
  }
});
</script>
<?= $this->endSection() ?>
