<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Riwayat Mutasi & Monitoring BUP Pegawai</h1>
    <p class="page-desc">Pencatatan perpindahan antar-SKPD, perubahan status keaktifan, serta peringatan dini Batas Usia Pensiun (BUP) TA <?= (int) $activeYear ?></p>
  </div>
  <a href="<?= site_url('pegawai') ?>" class="btn btn-secondary"><i class="bi bi-people"></i> Kembali ke Master Pegawai</a>
</div>

<?php if (! empty($bupWarnings)): ?>
<div class="card" style="border-left:4px solid var(--warning);">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:12px;">
    <div>
      <h3 style="font-size:1rem; font-weight:700; color:var(--warning);">
        <i class="bi bi-exclamation-triangle-fill"></i> Peringatan Dini Batas Usia Pensiun (BUP) — Tahun <?= (int) $activeYear ?> (<?= count($bupWarnings) ?> Pegawai Aktif)
      </h3>
      <div style="font-size:0.79rem; color:var(--text-3);">
        Pegawai berikut mencapai usia BUP pada atau sebelum TA <?= (int) $activeYear ?> namun masih berstatus <strong>Aktif</strong>. Pastikan penghentian gaji dilakukan tepat bulan BUP agar terhindar dari TGR.
      </div>
    </div>
  </div>

  <div class="table-responsive" style="max-height:290px; overflow-y:auto;">
    <table class="table">
      <thead>
        <tr>
          <th>Nama & NIP</th>
          <th>SKPD / Unit Kerja</th>
          <th>Tgl Lahir</th>
          <th class="text-center">Usia BUP</th>
          <th>Tanggal Jatuh BUP</th>
          <th class="text-right">Gaji Pokok</th>
          <th class="text-center">Tindak Lanjut</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($bupWarnings as $bw): ?>
        <tr>
          <td>
            <div style="font-weight:700;"><?= esc($bw['nama']) ?></div>
            <div style="font-size:0.76rem; color:var(--text-3);">NIP: <code><?= esc($bw['nip']) ?></code></div>
          </td>
          <td style="font-size:0.82rem; font-weight:600;"><?= esc($bw['nama_skpd']) ?></td>
          <td><?= tgl_indo($bw['tgl_lahir']) ?></td>
          <td class="text-center"><span class="badge badge-warning"><?= (int) $bw['bup_age'] ?> Thn</span></td>
          <td style="font-weight:700; color:var(--error);"><?= tgl_indo($bw['tgl_bup']) ?></td>
          <td class="text-right"><?= rupiah($bw['gapok']) ?></td>
          <td class="text-center">
            <?php if ($canAction('create', 'mutasi') || $canAction('edit', 'pegawai')): ?>
            <?php
              $bwPayload = [
                  'id'           => (int) $bw['id'],
                  'nama'         => $bw['nama'],
                  'nip'          => $bw['nip'],
                  'idskpd'       => (int) $bw['idskpd'],
                  'nama_skpd'    => $bw['nama_skpd'],
                  'status_aktif' => 'Aktif',
                  'tmt_pensiun'  => $bw['tgl_bup'],
                  'is_bup'       => true,
              ];
            ?>
            <button type="button" class="btn btn-sm btn-warning" onclick='openMutasiModal(<?= json_encode($bwPayload, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' style="display:inline-flex; align-items:center; gap:4px;">
              <i class="bi bi-file-earmark-arrow-up-fill"></i> Tetapkan Pensiun &amp; SK
            </button>
            <?php else: ?>
            <span style="font-size:0.75rem; color:var(--text-3);">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
    <h3 style="font-size:1rem; font-weight:700; margin:0;"><i class="bi bi-clock-history"></i> Log Riwayat Mutasi & Perubahan Status Pegawai</h3>
    <form method="get" action="<?= site_url('mutasi') ?>" style="display:flex; gap:8px;">
      <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" style="width:250px;" placeholder="Cari nama, NIP, atau No. SK...">
      <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:48px;">No</th>
          <th>Tanggal Efektif</th>
          <th>Pegawai & NIP</th>
          <th>Jenis Perubahan</th>
          <th>SKPD Asal &rarr; Tujuan</th>
          <th>Perubahan Status</th>
          <th>Nomor SK & Catatan</th>
          <th>Petugas</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($list)): ?>
        <tr>
          <td colspan="8" class="text-center" style="padding:28px; color:var(--text-3);">Belum ada riwayat mutasi atau perubahan status keaktifan pegawai.</td>
        </tr>
        <?php else: ?>
          <?php foreach ($list as $i => $row): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td style="font-weight:600;"><?= tgl_indo($row['tgl_efektif']) ?></td>
            <td>
              <div style="font-weight:700;"><?= esc($row['nama_pegawai']) ?></div>
              <div style="font-size:0.76rem; color:var(--text-3);"><code><?= esc($row['nip']) ?></code></div>
            </td>
            <td>
              <span class="badge <?= $row['jenis_perubahan'] === 'Mutasi SKPD' ? 'badge-info' : 'badge-warning' ?>">
                <?= esc($row['jenis_perubahan']) ?>
              </span>
            </td>
            <td style="font-size:0.8rem;">
              <?php if ((int) $row['dari_skpd_id'] !== (int) $row['ke_skpd_id']): ?>
                <div><?= esc($row['nama_skpd_asal'] ?: '-') ?></div>
                <div style="color:var(--accent); font-weight:700;">&rarr; <?= esc($row['nama_skpd_tujuan'] ?: '-') ?></div>
              <?php else: ?>
                <span><?= esc($row['nama_skpd_asal'] ?: '-') ?></span>
              <?php endif; ?>
            </td>
            <td>
              <span class="badge badge-info"><?= esc($row['status_sebelum']) ?></span>
              &rarr;
              <span class="badge <?= $row['status_sesudah'] === 'Aktif' ? 'badge-success' : 'badge-danger' ?>"><?= esc($row['status_sesudah']) ?></span>
            </td>
            <td style="font-size:0.8rem;">
              <?php if (! empty($row['no_sk'])): ?>
                <div><strong>SK:</strong> <?= esc($row['no_sk']) ?></div>
              <?php endif; ?>
              <?php if (! empty($row['tgl_sk'])): ?>
                <div style="font-size:0.73rem; color:var(--text-3);">Tgl SK: <?= tgl_indo($row['tgl_sk']) ?></div>
              <?php endif; ?>
              <?php if (! empty($row['file_sk'])): ?>
                <div style="margin-top:3px;">
                  <a href="<?= site_url('pegawai/sk-pensiun/' . esc($row['file_sk'])) ?>" target="_blank" class="badge" style="background:#fee2e2; color:#991b1b; text-decoration:none; display:inline-flex; align-items:center; gap:3px;" title="Unduh Berkas SK: <?= esc($row['no_sk'] ?? '') ?>">
                    <i class="bi bi-file-earmark-pdf-fill"></i> Berkas SK
                  </a>
                </div>
              <?php endif; ?>
              <div style="color:var(--text-3); margin-top:2px;"><?= esc($row['keterangan'] ?: '-') ?></div>
            </td>
            <td style="font-size:0.78rem; color:var(--text-3);">
              <?= esc($row['dibuat_oleh'] ?: '-') ?>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Mutasi SKPD / Penetapan Pensiun -->
<div class="modal-backdrop" id="mutasiModal">
  <div class="modal-box" style="max-width:560px;">
    <form id="mutasiForm" action="<?= site_url('pegawai/mutasi') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="pegawai_id" id="mut_id" value="0">
      <div class="modal-header">
        <span><i class="bi bi-file-earmark-lock-fill"></i> Mutasi / Penetapan Pensiun Pegawai</span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('mutasiModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:10px 14px; margin-bottom:14px;">
          <div style="font-weight:700;" id="mut_nama">-</div>
          <div style="font-size:0.78rem; color:var(--text-3);" id="mut_info">-</div>
        </div>

        <div class="form-group">
          <label class="form-label">Jenis Perubahan <span style="color:var(--error);">*</span></label>
          <select name="jenis_perubahan" id="mut_jenis" class="form-select" onchange="syncMutasiForm()">
            <option value="Perubahan Status" selected>Perubahan Status Keaktifan (Pensiun/BUP / Berhenti / PPPK Penuh Waktu)</option>
          </select>
        </div>

        <div class="form-group" id="wrap_mut_skpd" style="display:none;">
          <label class="form-label">SKPD / Sub-Unit Tujuan <span style="color:var(--error);">*</span></label>
          <select name="ke_skpd_id" id="mut_ke_skpd" class="form-select">
            <option value="">-- Pilih SKPD / Unit Kerja Tujuan --</option>
            <?php foreach (($allSkpdList ?? []) as $s): ?>
              <option value="<?= (int) $s['id_skpd'] ?>"><?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group" id="wrap_mut_status">
          <label class="form-label">Status Keaktifan Baru <span style="color:var(--error);">*</span></label>
          <select name="status_baru" id="mut_status" class="form-select" onchange="syncMutasiForm()">
            <option value="Pensiun/BUP">Pensiun / Mencapai BUP</option>
            <option value="PPPK Penuh Waktu">Diangkat PPPK Penuh Waktu</option>
            <option value="Mengundurkan Diri">Mengundurkan Diri / Putus Kontrak</option>
            <option value="Nonaktif">Nonaktif Sementara</option>
            <?php if (($currentUser['role'] ?? '') === 'superadmin'): ?>
              <option value="Aktif">Aktif Kembali (Khusus Superadmin)</option>
            <?php endif; ?>
          </select>
        </div>

        <!-- Khusus Pensiun / BUP: Inputan & Upload SK Pensiun -->
        <div id="wrap_pensiun_fields" style="background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:14px; margin-bottom:14px;">
          <div style="font-weight:700; color:#991b1b; font-size:0.88rem; margin-bottom:10px; display:flex; align-items:center; gap:6px;">
            <i class="bi bi-file-earmark-lock-fill"></i> Data & Berkas Penetapan SK Pensiun
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label" style="color:#7f1d1d; font-size:0.8rem;">Nomor SK Pensiun / BUP</label>
              <input type="text" name="no_sk_pensiun" id="mut_no_sk_pensiun" class="form-control" placeholder="Contoh: 800.1.2/145/BKD/2027">
            </div>
            <div class="form-group">
              <label class="form-label" style="color:#7f1d1d; font-size:0.8rem;">Tanggal Surat Keputusan (SK)</label>
              <input type="date" name="tgl_sk_pensiun" id="mut_tgl_sk_pensiun" class="form-control">
            </div>
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label" style="color:#7f1d1d; font-size:0.8rem;">TMT Pensiun / Mulai Berlaku <span style="color:var(--error);">*</span></label>
              <input type="date" name="tmt_pensiun" id="mut_tmt_pensiun" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
              <label class="form-label" style="color:#7f1d1d; font-size:0.8rem;">Unggah Berkas SK Pensiun</label>
              <input type="file" name="file_sk_pensiun" id="mut_file_sk_pensiun" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
              <div style="font-size:0.71rem; color:#b91c1c; margin-top:2px;">Format PDF, JPG, atau PNG (Maks <strong>2 MB</strong>)</div>
              <div id="mut_file_feedback" style="display:none; font-size:0.74rem; margin-top:5px; padding:5px 8px; border-radius:5px;"></div>
            </div>
          </div>
          <div id="mut_existing_file" style="display:none; font-size:0.76rem; margin-top:4px; padding:6px 10px; background:#fff; border:1px solid #fca5a5; border-radius:4px;"></div>
          <div style="font-size:0.75rem; color:#991b1b; margin-top:8px; line-height:1.4;">
            <i class="bi bi-shield-lock-fill"></i> <strong>Proteksi Otomatis:</strong> Pegawai yang berstatus <strong>Pensiun/BUP</strong> akan langsung dikunci dan tidak dapat dibuatkan daftar Gaji Bulanan, Gaji 13, THR, maupun Gaji Susulan.
          </div>
        </div>

        <!-- Generic SK untuk Mutasi SKPD / Status Lainnya -->
        <div id="wrap_generic_sk" style="display:none;">
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label">Nomor SK / Dokumen Dasar</label>
              <input type="text" name="no_sk" id="mut_no_sk" class="form-control" placeholder="Contoh: 800.1.2/145/BKD/2027">
            </div>
            <div class="form-group">
              <label class="form-label">Tanggal Efektif Berlaku</label>
              <input type="date" name="tgl_efektif" id="mut_tgl_efektif" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
          </div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Keterangan / Catatan Alasan</label>
          <input type="text" name="keterangan" id="mut_keterangan" class="form-control" placeholder="Catatan alasan pensiun / mutasi / pemberhentian...">
        </div>

        <!-- Panel Progres & Notifikasi Perubahan Data / Upload SK Pensiun -->
        <div id="mut_progress_wrap" style="display:none; margin-top:14px; padding:12px 14px; border-radius:8px; border:1px solid #BFDBFE; background:#EFF6FF;">
          <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.8rem; font-weight:700; color:#1E40AF; margin-bottom:6px;">
            <span id="mut_progress_label"><i class="bi bi-cloud-arrow-up-fill"></i> Mengunggah berkas &amp; menyimpan perubahan...</span>
            <span id="mut_progress_pct">0%</span>
          </div>
          <div style="width:100%; height:8px; background:#DBEAFE; border-radius:999px; overflow:hidden;">
            <div id="mut_progress_bar" style="width:0%; height:100%; background:#2563EB; transition:width 0.2s ease;"></div>
          </div>
        </div>
        <div id="mut_result_alert" style="display:none; margin-top:12px; padding:10px 14px; border-radius:8px; font-size:0.82rem; font-weight:600;"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" id="mut_cancel_btn" onclick="document.getElementById('mutasiModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary" id="mut_submit_btn"><i class="bi bi-check2-circle"></i> Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
var MUT_MAX_BYTES = 2 * 1024 * 1024; // 2 MB

function syncMutasiForm() {
  var isMutasi = document.getElementById('mut_jenis').value === 'Mutasi SKPD';
  var isPensiun = !isMutasi && (document.getElementById('mut_status').value === 'Pensiun/BUP');
  document.getElementById('wrap_mut_skpd').style.display = isMutasi ? 'block' : 'none';
  document.getElementById('wrap_mut_status').style.display = isMutasi ? 'none' : 'block';
  document.getElementById('wrap_pensiun_fields').style.display = isPensiun ? 'block' : 'none';
  document.getElementById('wrap_generic_sk').style.display = isPensiun ? 'none' : 'block';
}

function resetMutasiFeedback() {
  var fb = document.getElementById('mut_file_feedback');
  var pw = document.getElementById('mut_progress_wrap');
  var ra = document.getElementById('mut_result_alert');
  var pb = document.getElementById('mut_progress_bar');
  var pp = document.getElementById('mut_progress_pct');
  if (fb) { fb.style.display = 'none'; fb.innerHTML = ''; }
  if (pw) { pw.style.display = 'none'; }
  if (ra) { ra.style.display = 'none'; ra.innerHTML = ''; }
  if (pb) { pb.style.width = '0%'; pb.style.background = '#2563EB'; }
  if (pp) { pp.textContent = '0%'; }
  var btn = document.getElementById('mut_submit_btn');
  if (btn) { btn.disabled = false; btn.innerHTML = '<i class="bi bi-check2-circle"></i> Simpan Perubahan'; }
}

function showMutResultAlert(ok, msg) {
  var ra = document.getElementById('mut_result_alert');
  if (!ra) return;
  ra.style.display = 'block';
  if (ok) {
    ra.style.background = '#ECFDF5';
    ra.style.border = '1px solid #6EE7B7';
    ra.style.color = '#065F46';
    ra.innerHTML = '<i class="bi bi-check-circle-fill"></i> ' + msg;
  } else {
    ra.style.background = '#FEF2F2';
    ra.style.border = '1px solid #FCA5A5';
    ra.style.color = '#991B1B';
    ra.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> ' + msg;
  }
}

function openMutasiModal(p) {
  document.getElementById('mut_id').value = p.id;
  document.getElementById('mut_nama').textContent = p.nama + ' (' + p.nip + ')';
  document.getElementById('mut_info').textContent = 'SKPD: ' + (p.nama_skpd || '-') + ' · Status: ' + (p.status_aktif || 'Aktif');
  document.getElementById('mut_ke_skpd').value = p.idskpd || '';
  document.getElementById('mut_jenis').value = 'Perubahan Status';
  var mutStatusEl = document.getElementById('mut_status');
  var hasAktifOpt = !!mutStatusEl.querySelector('option[value="Aktif"]');
  if (p.status_aktif && p.status_aktif !== 'Aktif' && hasAktifOpt) {
    mutStatusEl.value = 'Aktif';
  } else {
    mutStatusEl.value = 'Pensiun/BUP';
  }

  document.getElementById('mut_no_sk_pensiun').value = p.no_sk_pensiun || '';
  document.getElementById('mut_tgl_sk_pensiun').value = p.tgl_sk_pensiun || '';
  document.getElementById('mut_tmt_pensiun').value = p.tmt_pensiun || (new Date().toISOString().slice(0, 10));
  document.getElementById('mut_file_sk_pensiun').value = '';
  resetMutasiFeedback();

  var existDiv = document.getElementById('mut_existing_file');
  if (p.file_sk_pensiun) {
    existDiv.style.display = 'block';
    existDiv.innerHTML = '<span style="color:#059669;"><i class="bi bi-file-earmark-check-fill"></i> Berkas SK telah ada: <strong>' + p.file_sk_pensiun + '</strong></span> · <a href="<?= site_url('pegawai/sk-pensiun') ?>/' + encodeURIComponent(p.file_sk_pensiun) + '" target="_blank" style="color:#2563EB; font-weight:700;">Buka / Unduh Berkas</a>';
  } else {
    existDiv.style.display = 'none';
    existDiv.innerHTML = '';
  }

  syncMutasiForm();
  document.getElementById('mutasiModal').classList.add('show');
}

(function () {
  var fileInput = document.getElementById('mut_file_sk_pensiun');
  var fb        = document.getElementById('mut_file_feedback');
  var form      = document.getElementById('mutasiForm');

  if (fileInput && fb) {
    fileInput.addEventListener('change', function () {
      var f = this.files && this.files[0];
      if (!f) { fb.style.display = 'none'; fb.innerHTML = ''; return; }
      var sizeMb = (f.size / (1024 * 1024)).toFixed(2);
      var ext = (f.name.split('.').pop() || '').toLowerCase();
      var allowed = ['pdf', 'jpg', 'jpeg', 'png'];

      if (allowed.indexOf(ext) === -1) {
        fb.style.display = 'block';
        fb.style.background = '#FEF2F2';
        fb.style.border = '1px solid #FCA5A5';
        fb.style.color = '#991B1B';
        fb.innerHTML = '<i class="bi bi-x-circle-fill"></i> Format <strong>.' + ext + '</strong> tidak didukung. Gunakan PDF, JPG, atau PNG.';
        this.value = '';
        return;
      }
      if (f.size > MUT_MAX_BYTES) {
        fb.style.display = 'block';
        fb.style.background = '#FEF2F2';
        fb.style.border = '1px solid #FCA5A5';
        fb.style.color = '#991B1B';
        fb.innerHTML = '<i class="bi bi-exclamation-octagon-fill"></i> Ukuran berkas <strong>' + sizeMb + ' MB</strong> melebihi batas maksimal <strong>2 MB</strong>. Silakan kompres berkas terlebih dahulu.';
        this.value = '';
        return;
      }
      fb.style.display = 'block';
      fb.style.background = '#ECFDF5';
      fb.style.border = '1px solid #6EE7B7';
      fb.style.color = '#065F46';
      fb.innerHTML = '<i class="bi bi-check-circle-fill"></i> Berkas siap diunggah: <strong>' + f.name + '</strong> (' + sizeMb + ' MB)';
    });
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();

      var f = fileInput && fileInput.files && fileInput.files[0];
      if (f && f.size > MUT_MAX_BYTES) {
        showMutResultAlert(false, 'Ukuran berkas SK Pensiun melebihi batas maksimal 2 MB.');
        return;
      }

      var submitBtn = document.getElementById('mut_submit_btn');
      var progWrap  = document.getElementById('mut_progress_wrap');
      var progBar   = document.getElementById('mut_progress_bar');
      var progPct   = document.getElementById('mut_progress_pct');
      var progLbl   = document.getElementById('mut_progress_label');
      var resAlert  = document.getElementById('mut_result_alert');

      if (resAlert) resAlert.style.display = 'none';
      if (progWrap) progWrap.style.display = 'block';
      if (progBar)  { progBar.style.width = '10%'; progBar.style.background = '#2563EB'; }
      if (progPct)  progPct.textContent = '10%';
      if (progLbl)  progLbl.innerHTML = f
        ? '<i class="bi bi-cloud-arrow-up-fill"></i> Mengunggah berkas SK Pensiun (' + f.name + ')...'
        : '<i class="bi bi-arrow-repeat"></i> Menyimpan perubahan data pegawai...';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Memproses...';
      }

      var xhr = new XMLHttpRequest();
      xhr.open('POST', form.getAttribute('action'), true);
      xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

      xhr.upload.addEventListener('progress', function (ev) {
        if (ev.lengthComputable) {
          var pct = Math.min(95, Math.round((ev.loaded / ev.total) * 100));
          if (progBar) progBar.style.width = pct + '%';
          if (progPct) progPct.textContent = pct + '%';
          if (pct >= 95 && progLbl) {
            progLbl.innerHTML = '<i class="bi bi-database-check"></i> Memproses &amp; mencatat riwayat di server...';
          }
        }
      });

      xhr.onreadystatechange = function () {
        if (xhr.readyState !== 4) return;
        var res = null;
        try { res = JSON.parse(xhr.responseText); } catch (err) { res = null; }

        if (res && res.csrf_token && res.csrf_hash) {
          var csrfInput = form.querySelector('input[name="' + res.csrf_token + '"]');
          if (csrfInput) csrfInput.value = res.csrf_hash;
        }

        if (xhr.status >= 200 && xhr.status < 300 && res && res.success) {
          if (progBar) { progBar.style.width = '100%'; progBar.style.background = '#059669'; }
          if (progPct) progPct.textContent = '100%';
          if (progLbl) progLbl.innerHTML = '<i class="bi bi-check-circle-fill"></i> Selesai! Memuat ulang halaman...';
          showMutResultAlert(true, res.message || 'Perubahan berhasil disimpan.');
          setTimeout(function () { window.location.reload(); }, 900);
        } else {
          if (progWrap) progWrap.style.display = 'none';
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check2-circle"></i> Simpan Perubahan';
          }
          var errMsg = (res && res.message) ? res.message : 'Gagal menyimpan perubahan (HTTP ' + xhr.status + '). Periksa ukuran file (maks 2 MB) dan coba lagi.';
          showMutResultAlert(false, errMsg);
        }
      };

      xhr.onerror = function () {
        if (progWrap) progWrap.style.display = 'none';
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="bi bi-check2-circle"></i> Simpan Perubahan';
        }
        showMutResultAlert(false, 'Koneksi terputus saat mengunggah data. Silakan coba lagi.');
      };

      xhr.send(new FormData(form));
    });
  }
})();
</script>
<?= $this->endSection() ?>

