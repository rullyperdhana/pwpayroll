<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-shield-lock-fill" style="color:var(--accent);"></i> Pengawasan &amp; Audit Rekening Bank Kalsel</h1>
    <p class="page-desc">Sistem kontrol integritas rekening penyaluran gaji Bank Kalsel, audit trail perubahan data, scan buku tabungan, serta deteksi rekening ganda (Anti-Fraud)</p>
  </div>
  <div style="display:flex; gap:8px;">
    <a href="<?= site_url('pegawai') ?>" class="btn btn-secondary">
      <i class="bi bi-person-lines-fill"></i> Master Pegawai
    </a>
  </div>
</div>

<!-- Statistik Ringkas / Alert Box -->
<div class="grid-3" style="margin-bottom:20px;">
  <div class="card" style="padding:16px; border-left:4px solid var(--accent); margin-bottom:0;">
    <div style="font-size:0.78rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">Total Perubahan Terekam</div>
    <div style="font-size:1.6rem; font-weight:800; color:var(--text); margin-top:4px;">
      <?= number_format(count($logs)) ?> <span style="font-size:0.85rem; font-weight:500; color:var(--text-3);">kejadian</span>
    </div>
    <div style="font-size:0.75rem; color:var(--text-3); margin-top:4px;">Audit trail penggantian nomor rekening</div>
  </div>

  <div class="card" style="padding:16px; border-left:4px solid <?= count($duplicates) > 0 ? '#dc2626' : '#16a34a' ?>; margin-bottom:0;">
    <div style="font-size:0.78rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">Deteksi Rekening Ganda</div>
    <div style="font-size:1.6rem; font-weight:800; color:<?= count($duplicates) > 0 ? '#dc2626' : '#16a34a' ?>; margin-top:4px;">
      <?= number_format(count($duplicates)) ?> <span style="font-size:0.85rem; font-weight:500; color:var(--text-3);">anomali</span>
    </div>
    <div style="font-size:0.75rem; color:var(--text-3); margin-top:4px;">
      <?= count($duplicates) > 0 ? 'Potensi rekening digunakan bersama >1 pegawai' : 'Semua nomor rekening unik dan aman' ?>
    </div>
  </div>

  <div class="card" style="padding:16px; border-left:4px solid #2563eb; margin-bottom:0;">
    <div style="font-size:0.78rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">Standar Bank Penyalur</div>
    <div style="font-size:1.4rem; font-weight:800; color:var(--text); margin-top:4px;">
      BANK KALSEL
    </div>
    <div style="font-size:0.75rem; color:var(--text-3); margin-top:4px;">Penyaluran via CMS Payroll Pemprov Kalsel</div>
  </div>
</div>

<!-- Tab Navigation -->
<div style="display:flex; gap:10px; border-bottom:2px solid var(--border); margin-bottom:18px;">
  <button type="button" class="btn-tab active" id="tabBtnLogs" onclick="switchAuditTab('logs')" style="padding:10px 18px; font-weight:700; border:none; background:transparent; cursor:pointer; border-bottom:3px solid var(--accent); color:var(--accent); font-size:0.92rem;">
    <i class="bi bi-clock-history"></i> Riwayat Audit Perubahan Rekening
    <span class="badge badge-info" style="margin-left:6px;"><?= count($logs) ?></span>
  </button>
  <button type="button" class="btn-tab" id="tabBtnDup" onclick="switchAuditTab('dup')" style="padding:10px 18px; font-weight:600; border:none; background:transparent; cursor:pointer; border-bottom:3px solid transparent; color:var(--text-3); font-size:0.92rem;">
    <i class="bi bi-exclamation-triangle-fill" style="color:<?= count($duplicates) > 0 ? '#dc2626' : 'inherit' ?>;"></i> Deteksi Rekening Ganda (Anti-Fraud)
    <?php if (count($duplicates) > 0): ?>
      <span class="badge badge-danger" style="margin-left:6px;"><?= count($duplicates) ?> PERINGATAN</span>
    <?php else: ?>
      <span class="badge badge-success" style="margin-left:6px;">0</span>
    <?php endif; ?>
  </button>
</div>

<!-- Tab 1: Riwayat Audit Perubahan Rekening -->
<div id="tabContentLogs" class="card">
  <form method="get" action="<?= site_url('audit-rekening') ?>" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px; align-items:flex-end;">
    <?php if ($canFilterSkpd): ?>
    <div style="min-width:240px; flex:1;">
      <label class="form-label">Filter SKPD</label>
      <select name="skpd_id" class="form-select">
        <option value="">-- Semua SKPD --</option>
        <?php foreach ($skpdList as $s): ?>
          <option value="<?= (int) $s['id_skpd'] ?>" <?= $selectedSkpd === (int) $s['id_skpd'] ? 'selected' : '' ?>>
            <?= esc($s['nama_skpd']) ?>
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
        <a href="<?= site_url('audit-rekening') ?>" class="btn btn-secondary">Reset</a>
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
                <a href="<?= site_url('audit-rekening/buku-tabungan/' . urlencode($l['file_buku_tabungan'])) ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Lihat Scan Buku Tabungan">
                  <i class="bi bi-file-earmark-image"></i> Scan
                </a>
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

<!-- Tab 2: Deteksi Rekening Ganda (Anti-Fraud) -->
<div id="tabContentDup" class="card" style="display:none;">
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

<script>
function switchAuditTab(tab) {
  const btnLogs = document.getElementById('tabBtnLogs');
  const btnDup  = document.getElementById('tabBtnDup');
  const cLogs   = document.getElementById('tabContentLogs');
  const cDup    = document.getElementById('tabContentDup');

  if (tab === 'logs') {
    btnLogs.style.borderBottomColor = 'var(--accent)';
    btnLogs.style.color = 'var(--accent)';
    btnLogs.style.fontWeight = '700';

    btnDup.style.borderBottomColor = 'transparent';
    btnDup.style.color = 'var(--text-3)';
    btnDup.style.fontWeight = '600';

    cLogs.style.display = 'block';
    cDup.style.display = 'none';
  } else {
    btnDup.style.borderBottomColor = 'var(--accent)';
    btnDup.style.color = 'var(--accent)';
    btnDup.style.fontWeight = '700';

    btnLogs.style.borderBottomColor = 'transparent';
    btnLogs.style.color = 'var(--text-3)';
    btnLogs.style.fontWeight = '600';

    cLogs.style.display = 'none';
    cDup.style.display = 'block';
  }
}
</script>
<?= $this->endSection() ?>

