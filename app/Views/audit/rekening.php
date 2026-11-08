<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-shield-lock-fill" style="color:var(--accent);"></i> Pengawasan &amp; Verifikasi Rekening Bank Kalsel</h1>
    <p class="page-desc">Sistem kontrol integritas rekening penyaluran gaji Bank Kalsel, verifikasi pengajuan mandiri pegawai (Skema 3 Hibrida), audit trail, dan deteksi rekening ganda (Anti-Fraud)</p>
  </div>
  <div style="display:flex; gap:8px;">
    <a href="<?= site_url('pegawai') ?>" class="btn btn-secondary">
      <i class="bi bi-person-lines-fill"></i> Master Pegawai
    </a>
  </div>
</div>

<!-- Statistik Ringkas / 4 Status Box -->
<div class="grid-4" style="margin-bottom:20px; display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:14px;">
  <!-- Antrean Pengajuan (Skema 3) -->
  <div class="card" style="padding:16px; border-left:4px solid <?= ($pendingCount ?? 0) > 0 ? '#f59e0b' : '#10b981' ?>; margin-bottom:0;">
    <div style="font-size:0.76rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">Antrean Pengajuan (Pending)</div>
    <div style="font-size:1.6rem; font-weight:800; color:<?= ($pendingCount ?? 0) > 0 ? '#d97706' : '#10b981' ?>; margin-top:4px;">
      <?= number_format((int) ($pendingCount ?? 0)) ?> <span style="font-size:0.85rem; font-weight:500; color:var(--text-3);">pengajuan</span>
    </div>
    <div style="font-size:0.75rem; color:var(--text-3); margin-top:4px;">
      <?= ($pendingCount ?? 0) > 0 ? 'Menunggu verifikasi buku tabungan' : 'Semua pengajuan telah diproses' ?>
    </div>
  </div>

  <!-- Total Perubahan Terekam -->
  <div class="card" style="padding:16px; border-left:4px solid var(--accent); margin-bottom:0;">
    <div style="font-size:0.76rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">Riwayat Audit Rekening</div>
    <div style="font-size:1.6rem; font-weight:800; color:var(--text); margin-top:4px;">
      <?= number_format((int) ($totalLogs ?? count($logs))) ?> <span style="font-size:0.85rem; font-weight:500; color:var(--text-3);">kejadian</span>
    </div>
    <div style="font-size:0.75rem; color:var(--text-3); margin-top:4px;">Audit trail pergantian nomor rekening</div>
  </div>

  <!-- Deteksi Rekening Ganda -->
  <div class="card" style="padding:16px; border-left:4px solid <?= count($duplicates) > 0 ? '#dc2626' : '#16a34a' ?>; margin-bottom:0;">
    <div style="font-size:0.76rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">Deteksi Rekening Ganda</div>
    <div style="font-size:1.6rem; font-weight:800; color:<?= count($duplicates) > 0 ? '#dc2626' : '#16a34a' ?>; margin-top:4px;">
      <?= number_format(count($duplicates)) ?> <span style="font-size:0.85rem; font-weight:500; color:var(--text-3);">anomali</span>
    </div>
    <div style="font-size:0.75rem; color:var(--text-3); margin-top:4px;">
      <?= count($duplicates) > 0 ? 'Potensi rekening dipakai >1 pegawai' : 'Semua nomor rekening unik dan aman' ?>
    </div>
  </div>

  <!-- Standar Penyalur -->
  <div class="card" style="padding:16px; border-left:4px solid #2563eb; margin-bottom:0;">
    <div style="font-size:0.76rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">Standar Bank Penyalur</div>
    <div style="font-size:1.35rem; font-weight:800; color:var(--text); margin-top:4px;">
      BANK KALSEL
    </div>
    <div style="font-size:0.75rem; color:var(--text-3); margin-top:4px;">CMS Payroll Pemprov Kalsel</div>
  </div>
</div>

<!-- Tab Navigation -->
<div style="display:flex; gap:10px; border-bottom:2px solid var(--border); margin-bottom:18px; flex-wrap:wrap;">
  <button type="button" class="btn-tab <?= ($activeTab ?? 'submissions') === 'submissions' ? 'active' : '' ?>" id="tabBtnSubm" onclick="switchAuditTab('submissions')" style="padding:10px 18px; font-weight:700; border:none; background:transparent; cursor:pointer; border-bottom:3px solid <?= ($activeTab ?? 'submissions') === 'submissions' ? 'var(--accent)' : 'transparent' ?>; color:<?= ($activeTab ?? 'submissions') === 'submissions' ? 'var(--accent)' : 'var(--text-3)' ?>; font-size:0.92rem;">
    <i class="bi bi-inbox-fill"></i> Antrean Pengajuan Pegawai (Skema 3)
    <?php if (($pendingCount ?? 0) > 0): ?>
      <span class="badge badge-warning" style="margin-left:6px;"><?= (int) $pendingCount ?> PENDING</span>
    <?php else: ?>
      <span class="badge badge-info" style="margin-left:6px;"><?= count($submissions ?? []) ?></span>
    <?php endif; ?>
  </button>

  <button type="button" class="btn-tab <?= ($activeTab ?? '') === 'logs' ? 'active' : '' ?>" id="tabBtnLogs" onclick="switchAuditTab('logs')" style="padding:10px 18px; font-weight:600; border:none; background:transparent; cursor:pointer; border-bottom:3px solid <?= ($activeTab ?? '') === 'logs' ? 'var(--accent)' : 'transparent' ?>; color:<?= ($activeTab ?? '') === 'logs' ? 'var(--accent)' : 'var(--text-3)' ?>; font-size:0.92rem;">
    <i class="bi bi-clock-history"></i> Riwayat Audit Perubahan Rekening
    <span class="badge badge-info" style="margin-left:6px;"><?= (int) ($totalLogs ?? count($logs)) ?></span>
  </button>

  <button type="button" class="btn-tab <?= ($activeTab ?? '') === 'dup' ? 'active' : '' ?>" id="tabBtnDup" onclick="switchAuditTab('dup')" style="padding:10px 18px; font-weight:600; border:none; background:transparent; cursor:pointer; border-bottom:3px solid <?= ($activeTab ?? '') === 'dup' ? 'var(--accent)' : 'transparent' ?>; color:<?= ($activeTab ?? '') === 'dup' ? 'var(--accent)' : 'var(--text-3)' ?>; font-size:0.92rem;">
    <i class="bi bi-exclamation-triangle-fill" style="color:<?= count($duplicates) > 0 ? '#dc2626' : 'inherit' ?>;"></i> Deteksi Rekening Ganda (Anti-Fraud)
    <?php if (count($duplicates) > 0): ?>
      <span class="badge badge-danger" style="margin-left:6px;"><?= count($duplicates) ?> PERINGATAN</span>
    <?php else: ?>
      <span class="badge badge-success" style="margin-left:6px;">0</span>
    <?php endif; ?>
  </button>
</div>

<!-- ========================================================================= -->
<!-- TAB 0: ANTREAN PENGAJUAN REKENING PEGAWAI (SKEMA 3) -->
<!-- ========================================================================= -->
<div id="tabContentSubm" class="card" style="display:<?= ($activeTab ?? 'submissions') === 'submissions' ? 'block' : 'none' ?>;">
  <form method="get" action="<?= site_url('audit-rekening') ?>" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px; align-items:flex-end;">
    <input type="hidden" name="tab" value="submissions">

    <?php if (! empty($canFilterSkpd)): ?>
    <div style="min-width:220px; flex:1;">
      <label class="form-label">Filter SKPD</label>
      <select name="skpd_id" class="form-select">
        <option value="">-- Semua SKPD --</option>
        <?php foreach ($skpdList as $s): ?>
          <option value="<?= (int) $s['id_skpd'] ?>" <?= $selectedSkpd === (int) $s['id_skpd'] ? 'selected' : '' ?>>
            <?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <div style="min-width:140px;">
      <label class="form-label">Status Verifikasi</label>
      <select name="status" class="form-select" onchange="this.form.submit()">
        <option value="" <?= empty($submStatus) ? 'selected' : '' ?>>Semua Status</option>
        <option value="pending" <?= ($submStatus ?? '') === 'pending' ? 'selected' : '' ?>>Pending (Menunggu)</option>
        <option value="approved" <?= ($submStatus ?? '') === 'approved' ? 'selected' : '' ?>>Disetujui (Approved)</option>
        <option value="rejected" <?= ($submStatus ?? '') === 'rejected' ? 'selected' : '' ?>>Ditolak (Rejected)</option>
      </select>
    </div>

    <div style="min-width:260px; flex:2;">
      <label class="form-label">Cari NIP / Nama / No. Rekening / WhatsApp</label>
      <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" placeholder="Ketik NIP, Nama, atau Rekening...">
    </div>

    <div style="min-width:115px;">
      <label class="form-label">Tampilkan</label>
      <select name="per_page" class="form-select" onchange="this.form.submit()">
        <option value="15" <?= ($perPage ?? 25) === 15 ? 'selected' : '' ?>>15 / hal</option>
        <option value="25" <?= ($perPage ?? 25) === 25 ? 'selected' : '' ?>>25 / hal</option>
        <option value="50" <?= ($perPage ?? 25) === 50 ? 'selected' : '' ?>>50 / hal</option>
        <option value="100" <?= ($perPage ?? 25) === 100 ? 'selected' : '' ?>>100 / hal</option>
      </select>
    </div>

    <div style="display:flex; gap:8px;">
      <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
      <?php if ($selectedSkpd || $search || $submStatus): ?>
        <a href="<?= site_url('audit-rekening?tab=submissions') ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:130px;">ID &amp; Waktu</th>
          <th style="width:200px;">Pegawai</th>
          <th style="width:140px;">Jenis Pengajuan</th>
          <th style="width:190px;">Rekening Baru &amp; HP</th>
          <th style="width:170px;">Rekening Lama</th>
          <th>Alasan &amp; Bukti Tabungan</th>
          <th style="width:130px;" class="text-center">Status</th>
          <th style="width:150px;" class="text-center">Aksi / Verifikasi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($submissions)): ?>
        <tr>
          <td colspan="8" class="text-center" style="padding:32px; color:var(--text-3);">
            <i class="bi bi-inbox" style="font-size:2rem; display:block; margin-bottom:8px; color:var(--accent);"></i>
            Tidak ada pengajuan rekening yang ditemukan.
          </td>
        </tr>
        <?php else: ?>
          <?php foreach ($submissions as $s): ?>
          <tr>
            <td>
              <div style="font-weight:800; font-family:monospace; color:var(--accent); font-size:0.85rem;">#<?= (int) $s['id'] ?></div>
              <div style="font-size:0.75rem; color:var(--text); font-family:monospace;"><?= esc($s['created_at']) ?></div>
              <div style="font-size:0.70rem; color:var(--text-3); font-family:monospace;"><?= esc($s['ip_address'] ?: '-') ?></div>
            </td>
            <td>
              <div style="font-weight:700; font-size:0.85rem; color:var(--text);"><?= esc($s['nama']) ?></div>
              <div style="font-size:0.74rem; font-family:monospace; color:var(--text-2);">NIP: <?= esc($s['nip']) ?></div>
              <div style="font-size:0.72rem; color:var(--text-3);"><?= esc($s['nama_skpd']) ?></div>
            </td>
            <td>
              <?php if ($s['submission_type'] === 'aktivasi_awal'): ?>
                <span class="badge badge-success" style="font-size:0.75rem;"><i class="bi bi-stars"></i> Aktivasi Perdana</span>
              <?php else: ?>
                <span class="badge badge-info" style="font-size:0.75rem;"><i class="bi bi-arrow-repeat"></i> Ganti Rekening</span>
              <?php endif; ?>
            </td>
            <td>
              <div style="font-size:0.70rem; color:var(--text-3); text-transform:uppercase;"><?= esc($s['bank_baru'] ?: 'BANK KALSEL') ?></div>
              <div style="font-size:0.88rem; font-family:monospace; font-weight:800; color:#16a34a;">
                <?= esc($s['no_rek_baru']) ?>
              </div>
              <div style="font-size:0.74rem; font-weight:600; color:var(--text);"><?= esc($s['nama_rek_baru']) ?></div>
              <?php if (! empty($s['no_hp_baru'])): ?>
                <div style="font-size:0.72rem; color:var(--text-3); margin-top:2px;">
                  <i class="bi bi-whatsapp" style="color:#25d366;"></i> +<?= esc($s['no_hp_baru']) ?>
                </div>
              <?php endif; ?>
            </td>
            <td>
              <?php if (! empty($s['no_rek_lama'])): ?>
                <div style="font-size:0.70rem; color:var(--text-3);"><?= esc($s['bank_lama'] ?: 'BANK KALSEL') ?></div>
                <div style="font-size:0.84rem; font-family:monospace; font-weight:700; color:#dc2626; text-decoration:line-through;">
                  <?= esc($s['no_rek_lama']) ?>
                </div>
                <div style="font-size:0.72rem; color:var(--text-2);"><?= esc($s['nama_rek_lama'] ?: '-') ?></div>
              <?php else: ?>
                <span style="font-size:0.75rem; color:var(--text-3);">— (Belum Ada)</span>
              <?php endif; ?>
            </td>
            <td>
              <div style="font-size:0.80rem; color:var(--text); margin-bottom:6px;">
                <?= esc($s['alasan'] ?: 'Aktivasi rekening baru') ?>
              </div>
              <?php if (! empty($s['file_buku_tabungan'])): ?>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="previewBukuTabungan('<?= esc($s['file_buku_tabungan']) ?>', '<?= esc(addslashes($s['nama'])) ?>', '<?= esc($s['no_rek_baru']) ?>')" style="padding:3px 8px; font-size:0.74rem;">
                  <i class="bi bi-image"></i> Cek Buku Tabungan
                </button>
              <?php else: ?>
                <span style="font-size:0.72rem; color:var(--text-3);">Tanpa lampiran</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <?php if ($s['status'] === 'approved'): ?>
                <span class="badge badge-success" style="display:inline-block; margin-bottom:4px;"><i class="bi bi-check-circle-fill"></i> Disetujui</span>
                <div style="font-size:0.70rem; color:var(--text-3);"><?= esc($s['verified_by_username'] ?: 'sistem') ?></div>
                <div style="font-size:0.68rem; color:var(--text-3); font-family:monospace;"><?= esc($s['verified_at']) ?></div>
              <?php elseif ($s['status'] === 'rejected'): ?>
                <span class="badge badge-danger" style="display:inline-block; margin-bottom:4px;"><i class="bi bi-x-circle-fill"></i> Ditolak</span>
                <div style="font-size:0.70rem; color:var(--text-3);"><?= esc($s['verified_by_username'] ?: 'operator') ?></div>
                <div style="font-size:0.72rem; color:#dc2626; margin-top:2px;" title="<?= esc($s['catatan_verifikator']) ?>"><?= esc(mb_strimwidth($s['catatan_verifikator'] ?? '', 0, 30, '...')) ?></div>
              <?php else: ?>
                <span class="badge badge-warning"><i class="bi bi-hourglass-split"></i> Menunggu Verifikasi</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <?php if ($s['status'] === 'pending'): ?>
                <div style="display:flex; gap:6px; justify-content:center;">
                  <button type="button" class="btn btn-sm btn-success" onclick="openApproveModal(<?= (int) $s['id'] ?>, '<?= esc(addslashes($s['nama'])) ?>', '<?= esc($s['no_rek_baru']) ?>', '<?= esc(addslashes($s['nama_rek_baru'])) ?>')" title="Setujui Perubahan Rekening" style="padding:4px 9px; font-size:0.78rem;">
                    <i class="bi bi-check-lg"></i> Setujui
                  </button>
                  <button type="button" class="btn btn-sm btn-danger" onclick="openRejectModal(<?= (int) $s['id'] ?>, '<?= esc(addslashes($s['nama'])) ?>')" title="Tolak Pengajuan" style="padding:4px 9px; font-size:0.78rem;">
                    <i class="bi bi-x-lg"></i> Tolak
                  </button>
                </div>
              <?php else: ?>
                <span style="font-size:0.75rem; color:var(--text-3);"><i class="bi bi-check-all"></i> Selesai</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if (! empty($submPager) && $submPager->getPageCount('submissions') > 1): ?>
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-top:16px; padding-top:12px; border-top:1px solid var(--border);">
    <div style="font-size:0.84rem; color:var(--text-2);">
      Halaman <?= $submPager->getCurrentPage('submissions') ?> dari <?= $submPager->getPageCount('submissions') ?>
    </div>
    <div class="pagination-wrapper">
      <?= $submPager->links('submissions', 'default_full') ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- ========================================================================= -->
<!-- TAB 1: RIWAYAT AUDIT PERUBAHAN REKENING (LOGS) -->
<!-- ========================================================================= -->
<div id="tabContentLogs" class="card" style="display:<?= ($activeTab ?? '') === 'logs' ? 'block' : 'none' ?>;">
  <form method="get" action="<?= site_url('audit-rekening') ?>" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px; align-items:flex-end;">
    <input type="hidden" name="tab" value="logs">

    <?php if (! empty($canFilterSkpd)): ?>
    <div style="min-width:240px; flex:1;">
      <label class="form-label">Filter SKPD</label>
      <select name="skpd_id" class="form-select">
        <option value="">-- Semua SKPD --</option>
        <?php foreach ($skpdList as $s): ?>
          <option value="<?= (int) $s['id_skpd'] ?>" <?= $selectedSkpd === (int) $s['id_skpd'] ? 'selected' : '' ?>>
            <?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <div style="min-width:280px; flex:2;">
      <label class="form-label">Cari NIP / Nama / Nomor Rekening / Petugas</label>
      <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" placeholder="Ketik kata kunci...">
    </div>

    <div style="min-width:115px;">
      <label class="form-label">Tampilkan</label>
      <select name="per_page" class="form-select" onchange="this.form.submit()">
        <option value="15" <?= ($perPage ?? 25) === 15 ? 'selected' : '' ?>>15 / hal</option>
        <option value="25" <?= ($perPage ?? 25) === 25 ? 'selected' : '' ?>>25 / hal</option>
        <option value="50" <?= ($perPage ?? 25) === 50 ? 'selected' : '' ?>>50 / hal</option>
        <option value="100" <?= ($perPage ?? 25) === 100 ? 'selected' : '' ?>>100 / hal</option>
      </select>
    </div>

    <div style="display:flex; gap:8px;">
      <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
      <?php if ($selectedSkpd || $search): ?>
        <a href="<?= site_url('audit-rekening?tab=logs') ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:145px;">Waktu &amp; IP</th>
          <th style="width:220px;">Pegawai</th>
          <th style="width:200px;">Rekening Lama</th>
          <th style="width:200px;">Rekening Baru</th>
          <th>Alasan Perubahan</th>
          <th style="width:110px;" class="text-center">Buku Tabungan</th>
          <th style="width:140px;">Diubah Oleh</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($logs)): ?>
        <tr>
          <td colspan="7" class="text-center" style="padding:32px; color:var(--text-3);">
            <i class="bi bi-shield-check" style="font-size:2rem; display:block; margin-bottom:8px; color:#16a34a;"></i>
            Tidak ada catatan perubahan rekening bank yang ditemukan.
          </td>
        </tr>
        <?php else: ?>
          <?php foreach ($logs as $l): ?>
          <tr>
            <td>
              <div style="font-size:0.78rem; font-family:monospace; color:var(--text); font-weight:600;"><?= esc($l['created_at']) ?></div>
              <div style="font-size:0.72rem; color:var(--text-3); font-family:monospace;"><?= esc($l['ip_address'] ?: '-') ?></div>
            </td>
            <td>
              <div style="font-weight:700; font-size:0.85rem; color:var(--text);"><?= esc($l['nama']) ?></div>
              <div style="font-size:0.74rem; font-family:monospace; color:var(--text-2);">NIP: <?= esc($l['nip']) ?></div>
              <div style="font-size:0.72rem; color:var(--text-3);"><?= esc($l['nama_skpd']) ?></div>
            </td>
            <td>
              <div style="font-size:0.74rem; color:var(--text-3); text-transform:uppercase;"><?= esc($l['bank_lama'] ?: 'BANK KALSEL') ?></div>
              <div style="font-size:0.84rem; font-family:monospace; font-weight:700; color:#dc2626; text-decoration:line-through;">
                <?= esc($l['no_rek_lama']) ?>
              </div>
              <div style="font-size:0.73rem; color:var(--text-2);"><?= esc($l['nama_rek_lama']) ?></div>
            </td>
            <td>
              <div style="font-size:0.74rem; color:var(--text-3); text-transform:uppercase;"><?= esc($l['bank_baru'] ?: 'BANK KALSEL') ?></div>
              <div style="font-size:0.84rem; font-family:monospace; font-weight:800; color:#16a34a;">
                <?= esc($l['no_rek_baru']) ?>
              </div>
              <div style="font-size:0.73rem; color:var(--text-2);"><?= esc($l['nama_rek_baru']) ?></div>
            </td>
            <td style="font-size:0.82rem; color:var(--text);">
              <?= esc($l['alasan'] ?: 'Perubahan nomor rekening') ?>
            </td>
            <td class="text-center">
              <?php if (! empty($l['file_buku_tabungan'])): ?>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="previewBukuTabungan('<?= esc($l['file_buku_tabungan']) ?>', '<?= esc(addslashes($l['nama'])) ?>', '<?= esc($l['no_rek_baru']) ?>')" title="Lihat Scan Buku Tabungan" style="padding:3px 8px; font-size:0.74rem;">
                  <i class="bi bi-file-earmark-image"></i> Scan
                </button>
              <?php else: ?>
                <span style="font-size:0.75rem; color:var(--text-3);">—</span>
              <?php endif; ?>
            </td>
            <td>
              <div style="font-weight:700; font-size:0.82rem;"><?= esc($l['changed_by_username'] ?: 'system') ?></div>
              <div style="font-size:0.70rem; color:var(--text-3);">UID: #<?= (int) $l['changed_by_user_id'] ?></div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if (! empty($pager) && $pager->getPageCount('default') > 0): ?>
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-top:16px; padding-top:12px; border-top:1px solid var(--border);">
    <div style="font-size:0.84rem; color:var(--text-2);">
      Menampilkan <?= count($logs) ?> dari total <strong><?= number_format((int) ($totalLogs ?? count($logs)), 0, ',', '.') ?></strong> log perubahan
      <?php if ($pager->getPageCount('default') > 1): ?>
        <span style="color:var(--text-3); margin-left:6px;">(Halaman <?= $pager->getCurrentPage('default') ?> dari <?= $pager->getPageCount('default') ?>)</span>
      <?php endif; ?>
    </div>
    <div class="pagination-wrapper">
      <?= $pager->links('default', 'default_full') ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- ========================================================================= -->
<!-- TAB 2: DETEKSI REKENING GANDA (ANTI-FRAUD) -->
<!-- ========================================================================= -->
<div id="tabContentDup" class="card" style="display:<?= ($activeTab ?? '') === 'dup' ? 'block' : 'none' ?>;">
  <?php if (! empty($duplicates)): ?>
    <div style="background:#fee2e2; border:1px solid #ef4444; border-radius:var(--radius-sm); padding:14px 18px; margin-bottom:18px; color:#991b1b; display:flex; gap:12px; align-items:flex-start;">
      <i class="bi bi-exclamation-octagon-fill" style="font-size:1.4rem; color:#dc2626; flex-shrink:0; margin-top:2px;"></i>
      <div>
        <div style="font-weight:700; font-size:0.92rem; margin-bottom:4px;">Peringatan Anomali Rekening Bersama!</div>
        <div style="font-size:0.82rem; line-height:1.5;">
          Ditemukan <strong><?= count($duplicates) ?> nomor rekening</strong> yang terdaftar pada lebih dari 1 pegawai aktif. Hal ini memerlukan verifikasi fisik buku tabungan untuk mencegah transfer ganda atau data fiktif.
        </div>
      </div>
    </div>
  <?php else: ?>
    <div style="background:#dcfce7; border:1px solid #86efac; border-radius:var(--radius-sm); padding:14px 18px; margin-bottom:18px; color:#166534; display:flex; gap:12px; align-items:center;">
      <i class="bi bi-check-circle-fill" style="font-size:1.4rem; color:#16a34a; flex-shrink:0;"></i>
      <div>
        <div style="font-weight:700; font-size:0.92rem;">Semua Rekening Bersih &amp; Unik</div>
        <div style="font-size:0.82rem;">Tidak terdeteksi nomor rekening ganda yang dipakai lebih dari satu pegawai pada basis data aktif.</div>
      </div>
    </div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:50px;">No</th>
          <th style="width:200px;">Nomor Rekening</th>
          <th style="width:160px;">Bank Penyalur</th>
          <th style="width:140px;" class="text-center">Jumlah Pegawai</th>
          <th>Daftar Pegawai &amp; SKPD Pengguna Rekening</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($duplicates)): ?>
        <tr>
          <td colspan="5" class="text-center" style="padding:28px; color:var(--text-3);">
            Nihil anomali rekening ganda.
          </td>
        </tr>
        <?php else: ?>
          <?php $no = 1; foreach ($duplicates as $dup): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td>
              <div style="font-family:monospace; font-weight:800; font-size:0.95rem; color:#dc2626;">
                <?= esc($dup['no_rekening']) ?>
              </div>
            </td>
            <td>
              <span class="badge badge-info"><?= esc($dup['nama_bank'] ?: 'BANK KALSEL') ?></span>
            </td>
            <td class="text-center">
              <span class="badge badge-danger" style="font-size:0.85rem; padding:4px 10px;">
                <i class="bi bi-people-fill"></i> <?= (int) $dup['total_pegawai'] ?> Pegawai
              </span>
            </td>
            <td style="font-size:0.84rem; line-height:1.6;">
              <?= $dup['daftar_pegawai'] ?>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: PREVIEW SCAN BUKU TABUNGAN -->
<!-- ========================================================================= -->
<div id="modalPreviewTabungan" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:9999; align-items:center; justify-content:center; padding:16px;">
  <div style="background:var(--surface); border:1px solid var(--border); border-radius:16px; width:100%; max-width:680px; max-height:90vh; display:flex; flex-direction:column; overflow:hidden; box-shadow:var(--shadow-lg);">
    <div style="padding:14px 20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
      <div>
        <div style="font-weight:700; font-size:0.95rem;" id="prevEmpName">Buku Tabungan Pegawai</div>
        <div style="font-size:0.75rem; color:var(--text-3);" id="prevNoRek">Rekening Baru: —</div>
      </div>
      <button type="button" class="btn btn-sm btn-secondary" onclick="closePreviewModal()" style="border:none; font-size:1.1rem; padding:4px 8px;">&times;</button>
    </div>
    <div style="padding:16px; overflow-y:auto; text-align:center; background:var(--surface-2); min-height:280px; display:grid; place-items:center;" id="prevContainer">
      <img id="prevImg" src="" alt="Scan Buku Tabungan" style="max-width:100%; max-height:65vh; border-radius:8px; border:1px solid var(--border); box-shadow:var(--shadow);">
      <iframe id="prevPdf" src="" style="width:100%; height:65vh; border:none; display:none;"></iframe>
    </div>
    <div style="padding:12px 20px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
      <a id="prevDownloadLink" href="#" target="_blank" class="btn btn-sm btn-primary">
        <i class="bi bi-box-arrow-up-right"></i> Buka / Unduh Asli
      </a>
      <button type="button" class="btn btn-sm btn-secondary" onclick="closePreviewModal()">Tutup</button>
    </div>
  </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: PERSETUJUAN (APPROVE) REKENING -->
<!-- ========================================================================= -->
<div id="modalApprove" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65); z-index:9999; align-items:center; justify-content:center; padding:16px;">
  <div style="background:var(--surface); border:1px solid var(--border); border-radius:16px; width:100%; max-width:500px; padding:24px; box-shadow:var(--shadow-lg);">
    <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px;">
      <div style="width:40px; height:40px; border-radius:10px; display:grid; place-items:center; background:#dcfce7; color:#16a34a; font-size:1.3rem;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div>
        <h3 style="font-size:1.05rem; font-weight:800; margin:0;">Setujui Perubahan Rekening</h3>
        <p style="font-size:0.76rem; color:var(--text-3); margin:0;">Perbarui data rekening di basis data master pegawai</p>
      </div>
    </div>

    <div style="background:var(--surface-2); border:1px solid var(--border); border-radius:10px; padding:12px 14px; margin-bottom:16px; font-size:0.82rem; line-height:1.6;">
      <div><strong>Pegawai:</strong> <span id="apprEmpName">—</span></div>
      <div><strong>Rekening Baru:</strong> <span id="apprRekBaru" style="font-family:monospace; font-weight:700; color:#16a34a;">—</span></div>
      <div><strong>Atas Nama:</strong> <span id="apprNamaRek">—</span></div>
    </div>

    <form id="formApprove" method="post" action="">
      <?= csrf_field() ?>
      <div class="form-group" style="margin-bottom:18px;">
        <label class="form-label">Catatan Verifikator (Opsional)</label>
        <input type="text" name="catatan" class="form-control" value="Sesuai buku tabungan dan disetujui" placeholder="Catatan verifikasi...">
        <small style="font-size:0.72rem; color:var(--text-3); display:block; margin-top:4px;">Catatan ini akan dikirimkan ke pesan WhatsApp pegawai.</small>
      </div>

      <div style="display:flex; gap:10px; justify-content:flex-end;">
        <button type="button" class="btn btn-secondary" onclick="closeApproveModal()">Batal</button>
        <button type="submit" class="btn btn-success" style="font-weight:700;">
          <i class="bi bi-check-lg"></i> Ya, Setujui &amp; Aktifkan Rekening
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: PENOLAKAN (REJECT) REKENING -->
<!-- ========================================================================= -->
<div id="modalReject" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65); z-index:9999; align-items:center; justify-content:center; padding:16px;">
  <div style="background:var(--surface); border:1px solid var(--border); border-radius:16px; width:100%; max-width:500px; padding:24px; box-shadow:var(--shadow-lg);">
    <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px;">
      <div style="width:40px; height:40px; border-radius:10px; display:grid; place-items:center; background:#fee2e2; color:#dc2626; font-size:1.3rem;">
        <i class="bi bi-x-circle-fill"></i>
      </div>
      <div>
        <h3 style="font-size:1.05rem; font-weight:800; margin:0; color:#991b1b;">Tolak Pengajuan Rekening</h3>
        <p style="font-size:0.76rem; color:var(--text-3); margin:0;">Rekening master pegawai tidak akan diubah</p>
      </div>
    </div>

    <div style="background:#fff1f2; border:1px solid #fecdd3; border-radius:10px; padding:12px 14px; margin-bottom:16px; font-size:0.82rem; color:#9f1239;">
      Pengajuan atas nama: <strong id="rejEmpName">—</strong>
    </div>

    <form id="formReject" method="post" action="">
      <?= csrf_field() ?>
      <div class="form-group" style="margin-bottom:18px;">
        <label class="form-label">Alasan Penolakan <span style="color:var(--error);">*</span></label>
        <textarea name="catatan" class="form-control" rows="3" required placeholder="Contoh: Foto buku tabungan buram / nama di rekening tidak sesuai NIK KTP pegawai..."></textarea>
        <small style="font-size:0.72rem; color:var(--text-3); display:block; margin-top:4px;">Alasan ini wajib diisi dan akan diteruskan via WhatsApp kepada pegawai yang bersangkutan.</small>
      </div>

      <div style="display:flex; gap:10px; justify-content:flex-end;">
        <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">Batal</button>
        <button type="submit" class="btn btn-danger" style="font-weight:700;">
          <i class="bi bi-x-lg"></i> Tolak Pengajuan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function switchAuditTab(tab) {
  const btnSubm = document.getElementById('tabBtnSubm');
  const btnLogs = document.getElementById('tabBtnLogs');
  const btnDup  = document.getElementById('tabBtnDup');

  const cSubm = document.getElementById('tabContentSubm');
  const cLogs = document.getElementById('tabContentLogs');
  const cDup  = document.getElementById('tabContentDup');

  // Reset tab buttons
  [btnSubm, btnLogs, btnDup].forEach(b => {
    b.style.borderBottomColor = 'transparent';
    b.style.color = 'var(--text-3)';
    b.style.fontWeight = '600';
  });

  // Hide all contents
  cSubm.style.display = 'none';
  cLogs.style.display = 'none';
  cDup.style.display = 'none';

  if (tab === 'submissions') {
    btnSubm.style.borderBottomColor = 'var(--accent)';
    btnSubm.style.color = 'var(--accent)';
    btnSubm.style.fontWeight = '700';
    cSubm.style.display = 'block';
  } else if (tab === 'logs') {
    btnLogs.style.borderBottomColor = 'var(--accent)';
    btnLogs.style.color = 'var(--accent)';
    btnLogs.style.fontWeight = '700';
    cLogs.style.display = 'block';
  } else {
    btnDup.style.borderBottomColor = 'var(--accent)';
    btnDup.style.color = 'var(--accent)';
    btnDup.style.fontWeight = '700';
    cDup.style.display = 'block';
  }
}

// Modal Preview Buku Tabungan
function previewBukuTabungan(filename, empName, noRek) {
  const url = '<?= site_url('audit-rekening/buku-tabungan') ?>/' + encodeURIComponent(filename);
  const isPdf = filename.toLowerCase().endsWith('.pdf');

  document.getElementById('prevEmpName').textContent = 'Buku Tabungan: ' + empName;
  document.getElementById('prevNoRek').textContent = 'Rekening Diajukan: ' + noRek;
  document.getElementById('prevDownloadLink').href = url;

  const img = document.getElementById('prevImg');
  const pdf = document.getElementById('prevPdf');

  if (isPdf) {
    img.style.display = 'none';
    pdf.style.display = 'block';
    pdf.src = url;
  } else {
    pdf.style.display = 'none';
    img.style.display = 'block';
    img.src = url;
  }

  const modal = document.getElementById('modalPreviewTabungan');
  modal.style.display = 'flex';
}

function closePreviewModal() {
  document.getElementById('modalPreviewTabungan').style.display = 'none';
  document.getElementById('prevPdf').src = '';
  document.getElementById('prevImg').src = '';
}

// Modal Approve
function openApproveModal(id, nama, noRek, namaRek) {
  document.getElementById('apprEmpName').textContent = nama;
  document.getElementById('apprRekBaru').textContent = noRek;
  document.getElementById('apprNamaRek').textContent = namaRek;
  document.getElementById('formApprove').action = '<?= site_url('audit-rekening/approve') ?>/' + id;
  document.getElementById('modalApprove').style.display = 'flex';
}

function closeApproveModal() {
  document.getElementById('modalApprove').style.display = 'none';
}

// Modal Reject
function openRejectModal(id, nama) {
  document.getElementById('rejEmpName').textContent = nama;
  document.getElementById('formReject').action = '<?= site_url('audit-rekening/reject') ?>/' + id;
  document.getElementById('modalReject').style.display = 'flex';
}

function closeRejectModal() {
  document.getElementById('modalReject').style.display = 'none';
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closePreviewModal();
    closeApproveModal();
    closeRejectModal();
  }
});
</script>
<?= $this->endSection() ?>
