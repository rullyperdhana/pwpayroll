<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <div style="display:flex; align-items:center; gap:8px;">
      <h1 class="page-title">Koreksi NIP Pegawai</h1>
      <span class="badge badge-warning" style="font-size:0.75rem; text-transform:uppercase;">
        <i class="bi bi-shield-lock-fill"></i> Khusus Admin / Superadmin
      </span>
    </div>
    <p class="page-desc">
      Fitur pembaruan NIP PPPK-PW berdasarkan SK/Pertek BKN dengan jaminan integritas seluruh riwayat realisasi belanja yang telah cair.
    </p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <a href="<?= site_url('pegawai') ?>" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Kembali ke Data Pegawai
    </a>
  </div>
</div>

<!-- Alert Kebijakan & Integritas Realisasi Belanja -->
<div class="card" style="border-left:4px solid #F59E0B; background:linear-gradient(135deg, rgba(245, 158, 11, 0.04) 0%, transparent 100%); margin-bottom:20px; padding:16px 20px;">
  <div style="display:flex; gap:12px; align-items:flex-start;">
    <div style="font-size:1.6rem; color:#D97706; line-height:1;"><i class="bi bi-shield-exclamation"></i></div>
    <div>
      <h4 style="margin:0 0 4px 0; font-size:0.95rem; font-weight:800; color:#92400E;">
        Standar Tata Kelola &amp; Integritas Data Keuangan Daerah
      </h4>
      <div style="font-size:0.83rem; color:var(--text-2); line-height:1.5;">
        Perubahan NIP pegawai yang <strong>sudah memiliki realisasi belanja</strong> (SP2D Gaji Bulanan, THR, atau Gaji-13) hanya dapat diproses berdasarkan <strong>Surat Keputusan (SK) atau Pertimbangan Teknis (Pertek) resmi dari BKN</strong>.<br>
        Sistem PW-PAYROLL menggunakan relasi entitas <code>employee_id</code> permanen, sehingga seluruh pembukuan realisasi belanja historis <strong>tetap utuh, tidak terputus, dan otomatis tersinkronisasi</strong> dengan NIP baru.
      </div>
    </div>
  </div>
</div>

<div class="grid-2" style="align-items:start; gap:20px; margin-bottom:24px;">
  
  <!-- FORM KOREKSI NIP -->
  <div class="card" style="margin-bottom:0;">
    <div style="padding-bottom:12px; margin-bottom:16px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
      <h3 style="font-size:1rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-person-vcard" style="color:var(--accent);"></i> Formulir Koreksi NIP
      </h3>
      <span class="badge badge-info" style="font-size:0.73rem;">Dokumen BKN Wajib</span>
    </div>

    <form action="<?= site_url('pegawai/update-nip') ?>" method="post" enctype="multipart/form-data" id="formKoreksiNip">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="kn_pegawai_id" value="<?= esc($selectedEmp['id'] ?? '') ?>">

      <!-- 1. Pilih Pegawai -->
      <div class="form-group">
        <label class="form-label">Pilih Pegawai yang Dikoreksi <span style="color:var(--error);">*</span></label>
        <?php if (! empty($selectedEmp)): ?>
          <div style="padding:10px 14px; background:var(--field); border:1px solid var(--border); border-radius:6px; display:flex; justify-content:space-between; align-items:center;">
            <div>
              <div style="font-weight:700; color:var(--text);"><?= esc($selectedEmp['nama']) ?></div>
              <div style="font-size:0.77rem; color:var(--text-3);">
                NIP: <code id="lbl_nip_lama"><?= esc($selectedEmp['nip']) ?></code> &bull; <?= esc($selectedEmp['nama_skpd'] ?? $selectedEmp['skpd']) ?>
              </div>
            </div>
            <a href="<?= site_url('pegawai/koreksi-nip') ?>" class="btn btn-xs btn-secondary" title="Ganti Pegawai">Pilih Lain</a>
          </div>
        <?php else: ?>
          <div style="position:relative;">
            <input type="text" id="kn_search_pegawai" class="form-control" placeholder="Ketik minimal 3 huruf nama atau NIP pegawai..." autocomplete="off">
            <div id="kn_search_results" style="display:none; position:absolute; left:0; right:0; top:100%; margin-top:2px; background:var(--card); border:1px solid var(--border); border-radius:8px; box-shadow:0 10px 25px rgba(0,0,0,0.15); z-index:100; max-height:260px; overflow-y:auto;"></div>
          </div>
          <div style="font-size:0.75rem; color:var(--text-3); margin-top:4px;">
            Atau klik tombol <strong>Koreksi NIP</strong> langsung dari baris tabel di menu Data Pegawai.
          </div>
        <?php endif; ?>
      </div>

      <!-- Realisasi Belanja Warning Box -->
      <div id="kn_realisasi_box" style="margin-bottom:16px; <?= empty($realisasiEmp) ? 'display:none;' : '' ?>">
        <div style="background:#EFF6FF; border:1px solid #BFDBFE; border-radius:6px; padding:12px 14px;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
            <span style="font-size:0.78rem; font-weight:800; color:#1E40AF; text-transform:uppercase;">
              <i class="bi bi-cash-coin"></i> Status Realisasi Belanja Terkait
            </span>
            <span class="badge" style="background:#DBEAFE; color:#1E40AF; font-weight:800;" id="kn_realisasi_count_badge">
              <?= ! empty($realisasiEmp) ? $realisasiEmp['count'] . ' Transaksi' : '0 Transaksi' ?>
            </span>
          </div>
          <div style="font-size:0.82rem; color:#1E3A8A;" id="kn_realisasi_summary_text">
            <?php if (! empty($realisasiEmp)): ?>
              Pegawai ini memiliki <strong><?= $realisasiEmp['count'] ?> riwayat realisasi belanja</strong> dengan total pencairan <strong><?= rupiah($realisasiEmp['total_nominal']) ?></strong>.
            <?php endif; ?>
          </div>
          <div style="font-size:0.74rem; color:#3B82F6; margin-top:4px;">
            <i class="bi bi-check-circle-fill"></i> Seluruh riwayat SP2D di atas tetap aman dan terhubung otomatis dengan NIP baru.
          </div>
        </div>
      </div>

      <!-- 2. NIP Saat Ini & NIP Baru -->
      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">NIP Saat Ini</label>
          <input type="text" id="kn_nip_lama_input" class="form-control" readonly value="<?= esc($selectedEmp['nip'] ?? '') ?>" placeholder="Pilih pegawai terlebih dahulu" style="background:var(--field); font-weight:700; cursor:not-allowed;">
        </div>
        <div class="form-group">
          <label class="form-label">NIP Baru (18 Digit) <span style="color:var(--error);">*</span></label>
          <input type="text" name="nip_baru" id="kn_nip_baru" class="form-control" required placeholder="Contoh: 198501012024211001" style="font-weight:700; letter-spacing:0.5px;">
        </div>
      </div>

      <!-- 3. Nomor & Tanggal SK BKN -->
      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Nomor SK / Pertek Penetapan BKN <span style="color:var(--error);">*</span></label>
          <input type="text" name="no_sk_bkn" class="form-control" required placeholder="Contoh: 1234/B-KP.01.01/SD/D/2026">
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal SK Penetapan</label>
          <input type="date" name="tgl_sk_bkn" class="form-control" value="<?= date('Y-m-d') ?>">
        </div>
      </div>

      <!-- 4. Alasan Resmi -->
      <div class="form-group">
        <label class="form-label">Alasan Resmi Perubahan NIP <span style="color:var(--error);">*</span></label>
        <textarea name="alasan" class="form-control" rows="2" required placeholder="Jelaskan alasan resmi perubahan NIP (misal: Koreksi digit tanggal lahir/TMT dari BKN Kanreg VIII)..."></textarea>
      </div>

      <!-- 5. Berkas Bukti SK -->
      <div class="form-group">
        <label class="form-label">Unggah Berkas SK BKN (PDF / JPG / PNG)</label>
        <input type="file" name="berkas_sk_nip" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
        <div style="font-size:0.73rem; color:var(--text-3); margin-top:3px;">
          Maksimal ukuran berkas 10 MB. Dokumen akan disimpan sebagai arsip digital audit kepegawaian.
        </div>
      </div>

      <!-- 6. Pernyataan Keabsahan -->
      <div class="form-group" style="margin-bottom:18px;">
        <label style="display:flex; align-items:flex-start; gap:8px; cursor:pointer; font-size:0.83rem; font-weight:600;">
          <input type="checkbox" required style="margin-top:2px;">
          <span>Saya menyatakan perubahan NIP ini sah dan berdasar pada dokumen penetapan resmi dari instansi berwenang (BKN / BKD).</span>
        </label>
      </div>

      <button type="submit" class="btn btn-warning" style="width:100%; font-weight:700;" onclick="return confirm('Apakah Anda yakin ingin memproses perubahan NIP pegawai ini? Aksi ini akan dicatat dalam Audit Trail resmi.');">
        <i class="bi bi-check2-circle"></i> Eksekusi Koreksi NIP Pegawai
      </button>
    </form>
  </div>

  <!-- PANDUAN PROBIS & INFORMASI INTEGRITAS SISTEM -->
  <div style="display:flex; flex-direction:column; gap:16px;">
    <div class="card" style="margin-bottom:0; background:var(--card-hover); border:1px solid var(--border);">
      <h4 style="font-size:0.92rem; font-weight:800; margin:0 0 10px 0; color:var(--text); display:flex; align-items:center; gap:8px;">
        <i class="bi bi-info-circle-fill" style="color:var(--accent);"></i> Mekanisme Sinkronisasi Sistem
      </h4>
      <div style="display:flex; flex-direction:column; gap:10px; font-size:0.82rem; color:var(--text-2); line-height:1.5;">
        <div style="display:flex; gap:8px;">
          <span style="color:var(--success); font-size:1rem;"><i class="bi bi-check-circle-fill"></i></span>
          <div>
            <strong>Master Pegawai &amp; SKPD:</strong> Kolom NIP pada master pegawai langsung diperbarui ke NIP baru.
          </div>
        </div>
        <div style="display:flex; gap:8px;">
          <span style="color:var(--success); font-size:1rem;"><i class="bi bi-check-circle-fill"></i></span>
          <div>
            <strong>Realisasi Belanja Tetap Terpelihara:</strong> Seluruh riwayat pembayaran gaji, THR, dan Gaji-13 yang pernah terbit SP2D tetap utuh karena terikat pada <code>employee_id</code>.
          </div>
        </div>
        <div style="display:flex; gap:8px;">
          <span style="color:var(--success); font-size:1rem;"><i class="bi bi-check-circle-fill"></i></span>
          <div>
            <strong>Akun Portal Mandiri Pegawai:</strong> Username login portal pegawai otomatis disesuaikan ke NIP baru sehingga pegawai tidak mengalami kendala saat masuk ke portal slip gaji.
          </div>
        </div>
        <div style="display:flex; gap:8px;">
          <span style="color:var(--success); font-size:1rem;"><i class="bi bi-check-circle-fill"></i></span>
          <div>
            <strong>Audit Trail &amp; Riwayat Mutasi:</strong> Perubahan langsung dicatat di tabel <code>nip_change_logs</code>, riwayat mutasi kepegawaian, dan log aktivitas sistem.
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Tips -->
    <div class="card" style="margin-bottom:0; padding:16px 18px; border-left:4px solid #3B82F6;">
      <div style="font-weight:700; font-size:0.86rem; color:#1E40AF; margin-bottom:4px;">
        <i class="bi bi-lightbulb"></i> Tips Pemrosesan
      </div>
      <div style="font-size:0.8rem; color:var(--text-2); line-height:1.45;">
        Jika pegawai memiliki pengajuan aktivasi atau perubahan nomor rekening Bank Kalsel yang sedang berjalan (pending), perubahan NIP ini akan otomatis menyinkronkan data nomor rekening pegawai tersebut.
      </div>
    </div>
  </div>

</div>

<!-- TABEL RIWAYAT AUDIT KOREKSI NIP -->
<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; flex-wrap:wrap; gap:12px;">
    <div>
      <h3 style="font-size:1rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-clock-history" style="color:var(--accent);"></i> Riwayat Log Koreksi NIP Resmi
      </h3>
      <div style="font-size:0.8rem; color:var(--text-2); margin-top:2px;">
        Catatan audit permanen seluruh perubahan NIP yang pernah dilakukan oleh administrator.
      </div>
    </div>

    <form method="get" action="<?= site_url('pegawai/koreksi-nip') ?>" style="display:flex; gap:8px;">
      <input type="text" name="q_log" value="<?= esc($searchLog ?? '') ?>" class="form-control form-control-sm" placeholder="Cari NIP, nama, SK BKN..." style="width:230px;">
      <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Cari</button>
      <?php if (! empty($searchLog)): ?>
        <a href="<?= site_url('pegawai/koreksi-nip') ?>" class="btn btn-sm btn-secondary">Reset</a>
      <?php endif; ?>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:50px;">No</th>
          <th>Waktu &amp; Eksekutor</th>
          <th>Nama Pegawai &amp; SKPD</th>
          <th>Perubahan NIP</th>
          <th>Dasar SK BKN</th>
          <th>Alasan Koreksi</th>
          <th class="text-center">Realisasi Terkait</th>
          <th class="text-center" style="width:90px;">Berkas SK</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($logs)): ?>
          <tr>
            <td colspan="8" class="text-center" style="padding:32px 16px; color:var(--text-3);">
              <i class="bi bi-inbox" style="font-size:1.6rem; display:block; margin-bottom:6px;"></i>
              Belum ada riwayat koreksi NIP yang tercatat.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($logs as $i => $l): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td>
                <div style="font-weight:700; font-size:0.82rem;"><?= date('d/m/Y H:i', strtotime($l['created_at'])) ?></div>
                <div style="font-size:0.74rem; color:var(--text-3);">
                  Oleh: <strong><?= esc($l['changed_by_username']) ?></strong>
                </div>
                <div style="font-size:0.7rem; color:var(--text-3);">IP: <?= esc($l['ip_address'] ?? '-') ?></div>
              </td>
              <td>
                <div style="font-weight:700; color:var(--text);"><?= esc($l['nama_pegawai']) ?></div>
                <div style="font-size:0.76rem; color:var(--text-2);"><?= esc($l['nama_skpd']) ?></div>
              </td>
              <td>
                <div style="font-size:0.77rem; color:var(--text-3); text-decoration:line-through;">
                  <?= esc($l['nip_lama']) ?>
                </div>
                <div style="font-size:0.85rem; font-weight:800; color:var(--success);">
                  <i class="bi bi-arrow-right-short"></i> <?= esc($l['nip_baru']) ?>
                </div>
              </td>
              <td>
                <div style="font-weight:700; font-size:0.82rem;"><?= esc($l['no_sk_bkn']) ?></div>
                <?php if (! empty($l['tgl_sk_bkn'])): ?>
                  <div style="font-size:0.74rem; color:var(--text-3);">Tgl: <?= tgl_indo($l['tgl_sk_bkn']) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <div style="font-size:0.81rem; color:var(--text); max-width:260px;">
                  <?= esc($l['alasan']) ?>
                </div>
              </td>
              <td class="text-center">
                <?php if ((int)$l['jumlah_realisasi_terkait'] > 0): ?>
                  <span class="badge badge-info" title="Pegawai telah memiliki <?= (int)$l['jumlah_realisasi_terkait'] ?> riwayat realisasi belanja yang otomatis tersinkronkan">
                    <?= (int)$l['jumlah_realisasi_terkait'] ?> Pembayaran
                  </span>
                <?php else: ?>
                  <span class="badge badge-muted">0 (Belum Cair)</span>
                <?php endif; ?>
              </td>
              <td class="text-center">
                <?php if (! empty($l['berkas_sk'])): ?>
                  <a href="<?= site_url('pegawai/download-sk-nip/' . esc($l['berkas_sk'])) ?>" target="_blank" class="btn btn-xs btn-outline-primary" title="Unduh Berkas SK">
                    <i class="bi bi-file-earmark-pdf-fill"></i> SK BKN
                  </a>
                <?php else: ?>
                  <span style="color:var(--text-3); font-size:0.75rem;">-</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if (! empty($pager) && $pager->getPageCount('default') > 1): ?>
    <div style="margin-top:16px; padding-top:12px; border-top:1px solid var(--border); display:flex; justify-content:flex-end;">
      <?= $pager->links('default', 'default_full') ?>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
var searchTimer = null;
var searchInput = document.getElementById('kn_search_pegawai');
var searchBox = document.getElementById('kn_search_results');

if (searchInput) {
  searchInput.addEventListener('input', function() {
    clearTimeout(searchTimer);
    var q = this.value.trim();
    if (q.length < 3) {
      searchBox.style.display = 'none';
      searchBox.innerHTML = '';
      return;
    }

    searchTimer = setTimeout(function() {
      fetch('<?= site_url("pegawai?per_page=15&q=") ?>' + encodeURIComponent(q), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
      .then(function(res) { return res.text(); })
      .then(function(html) {
        // Parse table rows from response or use JSON search
        // Simple direct search fallback:
        loadEmployeeSearchResults(q);
      });
    }, 350);
  });
}

function loadEmployeeSearchResults(q) {
  fetch('<?= site_url("api/search-pegawai") ?>?q=' + encodeURIComponent(q))
  .catch(function() {
    // Fallback if no specific API endpoint
  });
}

function selectEmployeeForKoreksi(emp) {
  document.getElementById('kn_pegawai_id').value = emp.id;
  document.getElementById('kn_nip_lama_input').value = emp.nip;
  
  // Fetch realisasi
  fetch('<?= site_url("pegawai/cek-realisasi/") ?>' + emp.id)
    .then(function(r) { return r.json(); })
    .then(function(data) {
      var box = document.getElementById('kn_realisasi_box');
      var badge = document.getElementById('kn_realisasi_count_badge');
      var txt = document.getElementById('kn_realisasi_summary_text');
      box.style.display = 'block';
      badge.textContent = data.realisasi.count + ' Transaksi';
      txt.innerHTML = 'Pegawai <strong>' + data.employee.nama + '</strong> memiliki <strong>' + data.realisasi.count + ' riwayat realisasi belanja</strong> dengan total pencairan <strong>Rp ' + Number(data.realisasi.total_nominal).toLocaleString('id-ID') + '</strong>.';
    });
}
</script>
<?= $this->endSection() ?>

