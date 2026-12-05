<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Pembaruan Rekening Bank Kalsel — Portal Pegawai') ?></title>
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
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
  <div style="max-width:1040px; margin:0 auto; padding:24px 18px;">
    <!-- Top Header -->
    <header style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; padding:16px 20px; background:var(--surface); border:1px solid var(--border); border-radius:14px; margin-bottom:20px;">
      <div style="display:flex; align-items:center; gap:12px;">
        <div style="width:42px; height:42px; border-radius:12px; display:grid; place-items:center; background:linear-gradient(135deg,#059669,#10B981); color:#fff; font-size:1.25rem;">
          <i class="bi bi-bank2"></i>
        </div>
        <div>
          <div style="font-weight:800; font-size:1rem;"><?= esc($emp['nama']) ?></div>
          <div style="font-size:0.78rem; color:var(--text-3);">NIP: <code><?= esc($emp['nip']) ?></code> &middot; <?= esc($emp['nama_skpd'] ?: $emp['skpd']) ?></div>
        </div>
      </div>

      <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <a href="<?= site_url('portal-pegawai/dashboard') ?>" class="btn btn-secondary">
          <i class="bi bi-speedometer2"></i> Dashboard Portal
        </a>
        <a href="<?= site_url('portal-pegawai/logout') ?>" class="btn btn-secondary">
          <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
      </div>
    </header>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-error" style="margin-bottom:18px;"><i class="bi bi-exclamation-circle"></i> <span><?= esc(session()->getFlashdata('error')) ?></span></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success" style="margin-bottom:18px;"><i class="bi bi-check-circle"></i> <span><?= esc(session()->getFlashdata('success')) ?></span></div>
    <?php endif; ?>

    <!-- Banner Pengajuan Pending -->
    <?php if (! empty($pending)): ?>
      <div style="background:#fef3c7; border:1px solid #f59e0b; border-radius:12px; padding:18px 20px; margin-bottom:24px; color:#92400e; display:flex; gap:14px; align-items:flex-start;">
        <i class="bi bi-hourglass-split" style="font-size:1.6rem; color:#d97706; flex-shrink:0;"></i>
        <div style="flex:1;">
          <div style="font-weight:800; font-size:0.95rem; margin-bottom:4px;">Pengajuan Perubahan Rekening Sedang Menunggu Verifikasi Operator SKPD</div>
          <div style="font-size:0.84rem; line-height:1.5;">
            Anda mengajukan perubahan rekening ke <strong><?= esc($pending['no_rek_baru']) ?></strong> (a.n <?= esc($pending['nama_rek_baru']) ?>) pada <em><?= esc($pending['created_at']) ?></em> (ID: #<?= (int) $pending['id'] ?>).
            Demi keamanan dana penggajian, rekening Anda akan diperbarui setelah Operator SKPD memeriksa keabsahan foto buku tabungan Anda.
          </div>
        </div>
      </div>
    <?php endif; ?>

    <div class="grid-2" style="gap:24px; align-items:start; margin-bottom:24px;">
      <!-- Kartu 1: Status Rekening Saat Ini -->
      <div class="card" style="margin-bottom:0;">
        <h3 style="font-size:1rem; font-weight:700; margin-bottom:16px;"><i class="bi bi-credit-card-2-front"></i> Rekening Penerima Gaji Terdaftar</h3>

        <?php $hasRek = ! empty($emp['no_rekening']) && trim($emp['no_rekening']) !== ''; ?>
        
        <div style="background:var(--surface-2); border:1px solid var(--border); border-radius:12px; padding:18px; margin-bottom:16px;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
            <span style="font-size:0.75rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">Bank Penyalur</span>
            <span class="badge badge-info">CMS BANK KALSEL</span>
          </div>
          <div style="font-size:1.35rem; font-family:monospace; font-weight:800; color:<?= $hasRek ? '#16a34a' : 'var(--text-3)' ?>; margin-bottom:4px;">
            <?= $hasRek ? esc($emp['no_rekening']) : 'BELUM TERDAFTAR' ?>
          </div>
          <div style="font-size:0.86rem; font-weight:700; color:var(--text);">
            <?= $hasRek ? esc($emp['nama_rekening'] ?: $emp['nama']) : 'Silakan lakukan aktivasi rekening perdana di samping.' ?>
          </div>
        </div>

        <div style="font-size:0.82rem; line-height:1.8; color:var(--text-2);">
          <div style="display:flex; justify-content:space-between; border-bottom:1px solid var(--border); padding-bottom:6px;">
            <span style="color:var(--text-3);">Nomor WhatsApp:</span>
            <strong><?= esc($emp['no_hp'] ?: 'Belum diisi') ?></strong>
          </div>
          <div style="display:flex; justify-content:space-between; border-bottom:1px solid var(--border); padding:6px 0;">
            <span style="color:var(--text-3);">NPWP:</span>
            <span><?= esc($emp['npwp'] ?: '-') ?></span>
          </div>
          <div style="display:flex; justify-content:space-between; border-bottom:1px solid var(--border); padding:6px 0;">
            <span style="color:var(--text-3);">BPJS Kesehatan:</span>
            <span><?= esc($emp['no_bpjs'] ?: '-') ?></span>
          </div>
          <div style="display:flex; justify-content:space-between; padding-top:6px;">
            <span style="color:var(--text-3);">Status Kepegawaian:</span>
            <span class="badge badge-success"><?= esc($emp['status_aktif'] ?: 'Aktif') ?></span>
          </div>
        </div>

        <div style="margin-top:16px; padding:12px; border-radius:8px; background:rgba(37,99,235,0.06); border:1px solid rgba(37,99,235,0.2); font-size:0.78rem; color:var(--text-2); line-height:1.5;">
          <i class="bi bi-shield-check" style="color:var(--accent); margin-right:4px;"></i>
          <strong>Aturan Skema 3:</strong> Aktivasi perdana akan langsung aktif otomatis. Perubahan rekening yang sudah ada akan diverifikasi oleh Operator SKPD demi mencegah kesalahan transfer atau manipulasi rekening.
        </div>
      </div>

      <!-- Kartu 2: Formulir Pengajuan / Aktivasi -->
      <div class="card" style="margin-bottom:0;">
        <h3 style="font-size:1rem; font-weight:700; margin-bottom:6px;">
          <i class="bi bi-pencil-square"></i> <?= $hasRek ? 'Formulir Perubahan Rekening' : 'Aktivasi Rekening Perdana' ?>
        </h3>
        <p style="font-size:0.80rem; color:var(--text-3); margin-bottom:18px;">
          <?= $hasRek ? 'Isi formulir di bawah jika Anda ingin mengganti rekening Bank Kalsel.' : 'Lengkapi data rekening Bank Kalsel Anda untuk menerima transfer gaji rutin.' ?>
        </p>

        <?php if (! empty($pending)): ?>
          <div style="text-align:center; padding:28px 16px; background:var(--surface-2); border-radius:12px; border:1px dashed var(--border);">
            <i class="bi bi-clock-history" style="font-size:2.4rem; color:#d97706; display:block; margin-bottom:10px;"></i>
            <div style="font-weight:700; font-size:0.92rem; margin-bottom:4px;">Formulir Terkunci Sementara</div>
            <div style="font-size:0.80rem; color:var(--text-3); max-width:340px; margin:0 auto;">
              Anda sedang memiliki permohonan yang belum diverifikasi operator. Anda dapat mengajukan kembali setelah proses verifikasi selesai.
            </div>
          </div>
        <?php else: ?>
          <form action="<?= site_url('portal-pegawai/rekening/save') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-group" style="margin-bottom:12px;">
              <label class="form-label">Bank Penyalur</label>
              <input type="text" class="form-control" value="BANK KALSEL" readonly style="background:var(--surface-2); font-weight:700;">
            </div>

            <div class="grid-2" style="gap:10px; margin-bottom:12px;">
              <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Nomor Rekening Baru <span style="color:var(--error);">*</span></label>
                <input type="text" name="no_rek_baru" class="form-control" placeholder="0010301012345" required maxlength="20" style="font-family:monospace; font-weight:700;">
              </div>
              <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Ulangi Nomor Rekening <span style="color:var(--error);">*</span></label>
                <input type="text" name="no_rek_baru_confirm" class="form-control" placeholder="Ketik ulang" required maxlength="20" style="font-family:monospace; font-weight:700;">
              </div>
            </div>

            <div class="form-group" style="margin-bottom:12px;">
              <label class="form-label">Nama Pemilik Rekening Sesuai Buku Tabungan <span style="color:var(--error);">*</span></label>
              <input type="text" name="nama_rek_baru" class="form-control" value="<?= esc(old('nama_rek_baru') ?: $emp['nama']) ?>" required style="text-transform:uppercase; font-weight:600;">
            </div>

            <div class="form-group" style="margin-bottom:12px;">
              <label class="form-label">Nomor WhatsApp Aktif <span style="color:var(--error);">*</span></label>
              <div style="display:flex; align-items:center;">
                <span style="background:var(--border); padding:8px 12px; border-radius:8px 0 0 8px; font-weight:700; font-size:0.88rem; border:1px solid var(--border); border-right:none;">+62</span>
                <input type="text" name="no_hp_baru" class="form-control" value="<?= esc(old('no_hp_baru') ?: preg_replace('/^(\+?62|0)/', '', (string) ($emp['no_hp'] ?? ''))) ?>" placeholder="81234567890" required style="border-radius:0 8px 8px 0; font-weight:600;">
              </div>
            </div>

            <?php if ($hasRek): ?>
              <div class="form-group" style="margin-bottom:12px;">
                <label class="form-label">Alasan Perubahan Rekening <span style="color:var(--error);">*</span></label>
                <textarea name="alasan" class="form-control" rows="2" placeholder="Contoh: Buku tabungan lama hilang, penggantian kartu, dsb" required><?= esc(old('alasan')) ?></textarea>
              </div>
            <?php endif; ?>

            <div class="form-group" style="margin-bottom:18px;">
              <label class="form-label">Foto / Scan Halaman Depan Buku Tabungan <span style="color:var(--error);">*</span></label>
              <input type="file" name="file_buku_tabungan" class="form-control" accept="image/jpeg,image/png,image/jpg,application/pdf" required>
              <small style="font-size:0.72rem; color:var(--text-3); display:block; margin-top:4px;">
                Format: JPG, PNG, atau PDF. Maks. 2 MB. Pastikan nomor rekening dan nama terlihat jelas.
              </small>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; padding:11px; font-weight:700;">
              <i class="bi bi-send-check-fill"></i> <?= $hasRek ? 'Ajukan Perubahan Rekening' : 'Aktivasi Rekening Sekarang' ?>
            </button>
          </form>
        <?php endif; ?>
      </div>
    </div>

    <!-- Riwayat Pengajuan Rekening -->
    <div class="card">
      <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-clock-history"></i> Riwayat Pengajuan &amp; Pembaruan Rekening Anda</h3>
      
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th style="width:40px;">No</th>
              <th style="width:130px;">Waktu</th>
              <th>Jenis Pengajuan</th>
              <th>Nomor Rekening</th>
              <th>Atas Nama</th>
              <th style="width:120px;" class="text-center">Status</th>
              <th>Catatan Verifikator</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($submissions)): ?>
              <tr>
                <td colspan="7" class="text-center" style="padding:24px; color:var(--text-3);">
                  Belum ada riwayat pengajuan rekening.
                </td>
              </tr>
            <?php else: ?>
              <?php $no = 1; foreach ($submissions as $s): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td style="font-size:0.76rem; font-family:monospace;"><?= esc($s['created_at']) ?></td>
                  <td>
                    <?php if ($s['submission_type'] === 'aktivasi_awal'): ?>
                      <span class="badge badge-success"><i class="bi bi-plus-circle"></i> Aktivasi Perdana</span>
                    <?php else: ?>
                      <span class="badge badge-info"><i class="bi bi-arrow-repeat"></i> Perubahan Rekening</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div style="font-family:monospace; font-weight:700;"><?= esc($s['no_rek_baru']) ?></div>
                    <?php if (! empty($s['no_rek_lama'])): ?>
                      <div style="font-size:0.72rem; color:var(--text-3); text-decoration:line-through;">Lama: <?= esc($s['no_rek_lama']) ?></div>
                    <?php endif; ?>
                  </td>
                  <td style="font-size:0.82rem; font-weight:600;"><?= esc($s['nama_rek_baru']) ?></td>
                  <td class="text-center">
                    <?php if ($s['status'] === 'approved'): ?>
                      <span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Disetujui</span>
                    <?php elseif ($s['status'] === 'rejected'): ?>
                      <span class="badge badge-danger"><i class="bi bi-x-circle-fill"></i> Ditolak</span>
                    <?php else: ?>
                      <span class="badge badge-warning"><i class="bi bi-hourglass-split"></i> Pending</span>
                    <?php endif; ?>
                  </td>
                  <td style="font-size:0.80rem; color:var(--text-2);">
                    <?= esc($s['catatan_verifikator'] ?: '—') ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>

