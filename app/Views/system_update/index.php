<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <div style="display:flex; align-items:center; gap:8px;">
      <h1 class="page-title">Pusat Pembaruan Sistem (GitHub Updater)</h1>
      <span class="badge badge-warning" style="font-size:0.75rem; text-transform:uppercase;">
        <i class="bi bi-shield-lock-fill"></i> Khusus Superadmin / Admin
      </span>
    </div>
    <p class="page-desc">
      Tarik pembaruan kode aplikasi langsung dari GitHub ke server tanpa memerlukan akses File Manager atau SSH terminal VPS.
    </p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <a href="<?= site_url('settings/backup-db') ?>" class="btn btn-success" title="Cadangkan database sebelum memperbarui aplikasi">
      <i class="bi bi-cloud-arrow-down-fill"></i> Backup Database (.sql)
    </a>
    <a href="<?= site_url('system-update') ?>" class="btn btn-secondary">
      <i class="bi bi-arrow-clockwise"></i> Cek Ulang Status
    </a>
  </div>
</div>

<!-- Log Output Konsol Terakhir (Jika ada aktivitas update) -->
<?php if (! empty($recentLogs)): ?>
<div class="card" style="background:#0f172a; border-color:#1e293b; color:#f8fafc; margin-bottom:20px;">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; border-bottom:1px solid #334155; padding-bottom:8px;">
    <span style="font-size:0.85rem; font-weight:700; color:#38bdf8; display:flex; align-items:center; gap:6px;">
      <i class="bi bi-terminal-fill"></i> Log Eksekusi Pembaruan Terakhir
    </span>
    <span style="font-size:0.75rem; color:#94a3b8;"><?= date('d/m/Y H:i:s') ?></span>
  </div>
  <pre style="margin:0; padding:8px 0; font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace; font-size:0.78rem; line-height:1.5; color:#e2e8f0; white-space:pre-wrap; word-break:break-all; max-height:220px; overflow-y:auto;"><?php foreach ($recentLogs as $lg): ?><?= esc($lg) . "\n" ?><?php endforeach; ?></pre>
</div>
<?php endif; ?>

<!-- STATUS KOMPARASI COMMIT LOKAL VS GITHUB -->
<div class="card" style="margin-bottom:20px;">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
    <h3 style="font-size:1.05rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-github" style="color:var(--text);"></i> Status Sinkronisasi Repositori GitHub
    </h3>
    <div>
      <?php if ($isUpToDate): ?>
        <span class="badge badge-success" style="font-size:0.82rem; padding:6px 12px;">
          <i class="bi bi-check-circle-fill"></i> Versi Sistem Terbaru (Up-to-Date)
        </span>
      <?php else: ?>
        <span class="badge badge-warning" style="font-size:0.82rem; padding:6px 12px;">
          <i class="bi bi-arrow-down-circle-fill"></i> Pembaruan Baru Tersedia di GitHub
        </span>
      <?php endif; ?>
    </div>
  </div>

  <div class="grid-2" style="gap:16px;">
    <!-- Commit Lokal Server -->
    <div style="background:var(--field); border:1px solid var(--border); border-radius:8px; padding:14px;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
        <span style="font-size:0.75rem; font-weight:800; color:var(--text-3); text-transform:uppercase;">
          <i class="bi bi-hdd-network"></i> Versi di Server Anda Saat Ini
        </span>
        <span class="badge" style="background:#e2e8f0; color:#334155; font-family:monospace; font-weight:700;">
          <?= esc($local['short_hash'] ?? '-') ?>
        </span>
      </div>
      <div style="font-weight:700; font-size:0.92rem; color:var(--text); margin-bottom:4px;">
        <?= esc($local['message'] ?? 'Tidak ada data commit') ?>
      </div>
      <div style="font-size:0.78rem; color:var(--text-3);">
        Oleh: <strong><?= esc($local['author'] ?? '-') ?></strong> &bull; Waktu: <?= esc($local['date'] ?? '-') ?>
      </div>
      <div style="font-size:0.72rem; color:var(--text-3); margin-top:6px;">
        Sumber Info: <code><?= esc($local['source'] ?? '-') ?></code>
      </div>
    </div>

    <!-- Commit Remote GitHub -->
    <div style="background:var(--field); border:1px solid var(--border); border-radius:8px; padding:14px;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
        <span style="font-size:0.75rem; font-weight:800; color:var(--text-3); text-transform:uppercase;">
          <i class="bi bi-cloud-check"></i> Commit Terbaru di GitHub (Branch: <?= esc($diag['github_branch']) ?>)
        </span>
        <?php if (! empty($remote['data']['short_hash'])): ?>
          <span class="badge badge-info" style="font-family:monospace; font-weight:700;">
            <?= esc($remote['data']['short_hash']) ?>
          </span>
        <?php endif; ?>
      </div>

      <?php if (! empty($remote['success']) && ! empty($remote['data'])): ?>
        <div style="font-weight:700; font-size:0.92rem; color:var(--text); margin-bottom:4px;">
          <?= esc($remote['data']['message'] ?? '-') ?>
        </div>
        <div style="font-size:0.78rem; color:var(--text-3);">
          Oleh: <strong><?= esc($remote['data']['author'] ?? '-') ?></strong> &bull; Waktu: <?= esc($remote['data']['date'] ?? '-') ?>
        </div>
        <div style="font-size:0.74rem; margin-top:6px;">
          <a href="<?= esc($remote['data']['html_url']) ?>" target="_blank" style="color:var(--accent); font-weight:700; text-decoration:none;">
            <i class="bi bi-box-arrow-up-right"></i> Lihat Rincian Commit di GitHub
          </a>
        </div>
      <?php else: ?>
        <div style="font-size:0.83rem; color:var(--text-2); margin-top:4px;">
          <?= esc($remote['message'] ?? 'Tidak dapat membaca commit GitHub API.') ?>
        </div>
        <div style="font-size:0.74rem; color:var(--text-3); margin-top:6px;">
          <em>Tip: Anda tetap dapat menarik kode via tombol di bawah meskipun status API tidak terbaca.</em>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Tombol Aksi Update -->
  <div style="margin-top:20px; padding-top:16px; border-top:1px solid var(--border); display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
    <!-- Mode Auto (Cerdas) -->
    <form action="<?= site_url('system-update/pull') ?>" method="post" style="margin:0;" onsubmit="return confirm('Mulai proses update otomatis? Sistem akan menarik file terbaru dan menyinkronkan database.');">
      <?= csrf_field() ?>
      <input type="hidden" name="engine" value="auto">
      <button type="submit" class="btn btn-primary" style="font-weight:700; padding:10px 18px;">
        <i class="bi bi-lightning-charge-fill"></i> Tarik Pembaruan Sekarang (Rekomendasi Cerdas)
      </button>
    </form>

    <!-- Mode Git Pull Langsung -->
    <?php if ($diag['supports_git']): ?>
      <form action="<?= site_url('system-update/pull') ?>" method="post" style="margin:0;" onsubmit="return confirm('Jalankan Git Pull?');">
        <?= csrf_field() ?>
        <input type="hidden" name="engine" value="git">
        <button type="submit" class="btn btn-secondary" title="Jalankan git pull origin branch">
          <i class="bi bi-git"></i> Tarik via Git CLI
        </button>
      </form>
    <?php endif; ?>

    <!-- Mode Pure-PHP ZIP -->
    <?php if ($diag['supports_zip']): ?>
      <form action="<?= site_url('system-update/pull') ?>" method="post" style="margin:0;" onsubmit="return confirm('Jalankan Pure-PHP ZIP Extractor?');">
        <?= csrf_field() ?>
        <input type="hidden" name="engine" value="zip">
        <button type="submit" class="btn btn-secondary" title="Ekstraksi file ZIP via PHP murni (tanpa git binary/SSH)">
          <i class="bi bi-file-earmark-zip"></i> Tarik via Pure-PHP ZIP
        </button>
      </form>
    <?php endif; ?>

    <!-- Sinkronisasi Skema Database Manual -->
    <form action="<?= site_url('system-update/sync-db') ?>" method="post" style="margin:0;">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-outline-primary" title="Pastikan tabel baru seperti nip_change_logs dan kolom baru sudah terbuat">
        <i class="bi bi-database-check"></i> Sinkronisasi Skema Database
      </button>
    </form>

    <!-- Bersihkan Cache -->
    <form action="<?= site_url('system-update/clear-cache') ?>" method="post" style="margin:0;">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-outline-secondary" title="Bersihkan cache CodeIgniter & reset OPcache">
        <i class="bi bi-trash"></i> Bersihkan Cache
      </button>
    </form>
  </div>
</div>

<div class="grid-2" style="align-items:start; gap:20px; margin-bottom:24px;">

  <!-- DIAGNOSTIK SERVER VPS -->
  <div class="card" style="margin-bottom:0;">
    <h3 style="font-size:1rem; font-weight:800; margin-bottom:14px; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-cpu" style="color:var(--accent);"></i> Diagnostik Lingkungan Server VPS
    </h3>

    <table class="table" style="font-size:0.83rem; margin-bottom:12px;">
      <tbody>
        <tr>
          <td><strong>Versi PHP Server</strong></td>
          <td class="text-right"><code><?= PHP_VERSION ?></code></td>
        </tr>
        <tr>
          <td><strong>Fungsi Shell (exec)</strong></td>
          <td class="text-right">
            <?php if ($diag['can_exec']): ?>
              <span class="badge badge-success"><i class="bi bi-check"></i> Aktif</span>
            <?php else: ?>
              <span class="badge badge-warning" title="Dinonaktifkan via php.ini disable_functions"><i class="bi bi-x"></i> Dinonaktifkan</span>
            <?php endif; ?>
          </td>
        </tr>
        <tr>
          <td><strong>Aplikasi Git Binary</strong></td>
          <td class="text-right">
            <?php if ($diag['has_git_binary']): ?>
              <span class="badge badge-success"><i class="bi bi-check"></i> <?= esc($diag['git_version'] ?? 'Terpasang') ?></span>
            <?php else: ?>
              <span class="badge badge-danger">Tidak Terdeteksi</span>
            <?php endif; ?>
          </td>
        </tr>
        <tr>
          <td><strong>Repositori Git Lokal (.git)</strong></td>
          <td class="text-right">
            <?php if ($diag['is_git_repo']): ?>
              <span class="badge badge-success"><i class="bi bi-check"></i> Terhubung</span>
            <?php else: ?>
              <span class="badge badge-secondary">Tidak Ada .git</span>
            <?php endif; ?>
          </td>
        </tr>
        <tr>
          <td><strong>Ekstensi PHP ZipArchive</strong></td>
          <td class="text-right">
            <?php if ($diag['has_zip_archive']): ?>
              <span class="badge badge-success"><i class="bi bi-check"></i> Aktif</span>
            <?php else: ?>
              <span class="badge badge-danger">Tidak Aktif</span>
            <?php endif; ?>
          </td>
        </tr>
        <tr>
          <td><strong>Ekstensi PHP cURL</strong></td>
          <td class="text-right">
            <?php if ($diag['has_curl']): ?>
              <span class="badge badge-success"><i class="bi bi-check"></i> Aktif</span>
            <?php else: ?>
              <span class="badge badge-danger">Tidak Aktif</span>
            <?php endif; ?>
          </td>
        </tr>
        <tr>
          <td><strong>Izin Tulis Folder Root</strong></td>
          <td class="text-right">
            <?php if ($diag['is_root_writable']): ?>
              <span class="badge badge-success"><i class="bi bi-check"></i> Dapat Ditulisi</span>
            <?php else: ?>
              <span class="badge badge-danger">Terkunci (Read Only)</span>
            <?php endif; ?>
          </td>
        </tr>
        <tr style="background:var(--accent-soft);">
          <td><strong>Mesin Rekomendasi</strong></td>
          <td class="text-right">
            <?php if ($diag['preferred_engine'] === 'git'): ?>
              <strong style="color:var(--accent);"><i class="bi bi-git"></i> Git CLI (Tercepat)</strong>
            <?php elseif ($diag['preferred_engine'] === 'zip'): ?>
              <strong style="color:#059669;"><i class="bi bi-file-earmark-zip"></i> Pure-PHP ZIP (Tanpa SSH)</strong>
            <?php else: ?>
              <strong style="color:var(--error);"><i class="bi bi-exclamation-octagon"></i> Perlu Penyesuaian Izin</strong>
            <?php endif; ?>
          </td>
        </tr>
      </tbody>
    </table>

    <div style="background:var(--field); border-radius:6px; padding:10px 12px; font-size:0.75rem; color:var(--text-3); line-height:1.4;">
      <i class="bi bi-shield-check" style="color:var(--success);"></i> <strong>Jaminan Keamanan Data:</strong> Pembaruan kode <strong>tidak akan pernah</strong> menimpa berkas <code>.env</code> (koneksi database), folder berkas unggahan <code>public/uploads/</code>, maupun log transaksi <code>writable/</code>.
    </div>
  </div>

  <!-- KONFIGURASI GITHUB REPOSITORY -->
  <div class="card" style="margin-bottom:0;">
    <h3 style="font-size:1rem; font-weight:800; margin-bottom:14px; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-sliders" style="color:var(--accent);"></i> Konfigurasi Repositori GitHub
    </h3>

    <form action="<?= site_url('system-update/save-config') ?>" method="post">
      <?= csrf_field() ?>

      <div class="form-group">
        <label class="form-label">Repositori GitHub (Owner/Repo) <span style="color:var(--error);">*</span></label>
        <input type="text" name="github_repo" class="form-control" value="<?= esc($diag['github_repo']) ?>" required placeholder="Contoh: rullyperdhana/pwpayroll">
      </div>

      <div class="form-group">
        <label class="form-label">Nama Branch Target <span style="color:var(--error);">*</span></label>
        <input type="text" name="github_branch" class="form-control" value="<?= esc($diag['github_branch']) ?>" required placeholder="Contoh: main">
      </div>

      <div class="form-group">
        <label class="form-label">GitHub Personal Access Token (PAT) <span style="font-size:0.75rem; color:var(--text-3);">(Opsional)</span></label>
        <input type="password" name="github_token" class="form-control" placeholder="<?= $diag['has_token'] ? 'Token telah tersimpan (Biarkan kosong jika tidak diubah)' : 'Wajib diisi jika repositori bersifat Private (github_pat_...)' ?>" autocomplete="off">
        <div style="font-size:0.72rem; color:var(--text-3); margin-top:3px;">
          Hanya diperlukan jika repository GitHub di-setting <strong>Private</strong> atau untuk meningkatkan batas kuota request GitHub API.
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Secret Key Webhook</label>
        <div style="display:flex; gap:6px;">
          <input type="text" name="github_webhook_secret" id="inp_webhook_secret" class="form-control" value="<?= esc($diag['webhook_secret']) ?>" required readonly style="font-family:monospace; background:var(--field);">
          <button type="button" class="btn btn-secondary" onclick="copyWebhookSecret()" title="Salin Secret"><i class="bi bi-clipboard"></i></button>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%; font-weight:700;">
        <i class="bi bi-check2-circle"></i> Simpan Konfigurasi GitHub
      </button>
    </form>
  </div>
</div>

<!-- OTOMASI GITHUB WEBHOOK (AUTO DEPLOY SAAT GIT PUSH) -->
<div class="card" style="border-left:4px solid #3B82F6;">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px; flex-wrap:wrap; gap:10px;">
    <div>
      <h3 style="font-size:1rem; font-weight:800; margin:0 0 4px 0; color:#1D4ED8; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-arrow-repeat"></i> Otomasi Penuh: Update Otomatis saat Anda Melakukan "git push"
      </h3>
      <div style="font-size:0.83rem; color:var(--text-2);">
        Anda tidak perlu membuka aplikasi untuk mengupdate! Cukup pasang <strong>GitHub Webhook</strong> sekali saja, maka setiap kali Anda melakukan <code>git push origin main</code> dari laptop, server VPS akan memperbarui dirinya sendiri seketika.
      </div>
    </div>
    <span class="badge badge-info" style="font-weight:700;">Zero-Click Deployment</span>
  </div>

  <div style="background:var(--field); border:1px solid var(--border); border-radius:8px; padding:14px; margin-bottom:14px;">
    <div class="grid-2" style="gap:14px;">
      <div>
        <label style="font-size:0.76rem; font-weight:700; color:var(--text-3); display:block; margin-bottom:4px;">1. PAYLOAD URL (Masukkan di GitHub):</label>
        <div style="display:flex; gap:6px;">
          <input type="text" id="inp_webhook_url" class="form-control" value="<?= esc($webhookUrl) ?>" readonly style="font-family:monospace; font-size:0.8rem; background:#fff;">
          <button type="button" class="btn btn-sm btn-secondary" onclick="copyWebhookUrl()"><i class="bi bi-clipboard"></i> Salin</button>
        </div>
      </div>
      <div>
        <label style="font-size:0.76rem; font-weight:700; color:var(--text-3); display:block; margin-bottom:4px;">2. SECRET (Masukkan di GitHub):</label>
        <div style="display:flex; gap:6px;">
          <input type="text" id="inp_webhook_secret_display" class="form-control" value="<?= esc($diag['webhook_secret']) ?>" readonly style="font-family:monospace; font-size:0.8rem; background:#fff;">
          <button type="button" class="btn btn-sm btn-secondary" onclick="copyWebhookSecret()"><i class="bi bi-clipboard"></i> Salin</button>
        </div>
      </div>
    </div>
  </div>

  <div style="font-size:0.8rem; color:var(--text-2); line-height:1.6;">
    <strong>Langkah Pemasangan di GitHub (Hanya 1 Menit):</strong>
    <ol style="margin:6px 0 0 18px; padding:0;">
      <li>Buka repository Anda di GitHub: <code>https://github.com/<?= esc($diag['github_repo']) ?></code></li>
      <li>Klik menu <strong>Settings</strong> &rarr; pilih <strong>Webhooks</strong> di bilah navigasi kiri &rarr; klik tombol <strong>Add webhook</strong>.</li>
      <li>Tempelkan <strong>Payload URL</strong> dan <strong>Secret</strong> di atas.</li>
      <li>Pada opsi <em>Content type</em>, pilih <strong>application/json</strong>.</li>
      <li>Pada bagian <em>Which events would you like to trigger this webhook?</em>, pilih <strong>Just the push event</strong>.</li>
      <li>Pastikan kotak centang <strong>Active</strong> tercentang, lalu klik <strong>Add webhook</strong>. Selesai!</li>
    </ol>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function copyWebhookUrl() {
  var copyText = document.getElementById("inp_webhook_url");
  copyText.select();
  copyText.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(copyText.value).then(function() {
    alert("Payload URL Webhook berhasil disalin ke clipboard!");
  });
}

function copyWebhookSecret() {
  var copyText = document.getElementById("inp_webhook_secret");
  copyText.select();
  copyText.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(copyText.value).then(function() {
    alert("Secret Key Webhook berhasil disalin ke clipboard!");
  });
}
</script>
<?= $this->endSection() ?>
