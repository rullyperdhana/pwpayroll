<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Buat Pembayaran Gaji Susulan</h1>
    <p class="page-desc">Input daftar penerima gaji susulan / rapel untuk periode bulan yang tertinggal</p>
  </div>
  <a href="<?= site_url('gaji-susulan') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<?php if (empty($rkaList)): ?>
<div class="alert alert-warning" style="justify-content:space-between; flex-wrap:wrap;">
  <div>
    <i class="bi bi-info-circle-fill"></i>
    Belum ada data <strong>Pejabat PPTK &amp; RKA Sub-Kegiatan</strong> untuk Tahun Anggaran <strong><?= (int) $activeYear ?></strong>.
  </div>
  <div style="display:flex; gap:8px;">
    <a href="<?= site_url('pptk') ?>" class="btn btn-sm btn-secondary">1. Input PPTK</a>
    <a href="<?= site_url('rka') ?>" class="btn btn-sm btn-primary">2. Input RKA</a>
  </div>
</div>
<?php endif; ?>

<form action="<?= site_url('gaji-susulan/store') ?>" method="post">
  <?= csrf_field() ?>

  <div class="card">
    <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;">1. Informasi Anggaran & Dasar Pembayaran</h3>

    <div class="grid-2">
      <div class="form-group">
        <label class="form-label">Pilih RKA Sub-Kegiatan <span style="color:var(--error);">*</span></label>
        <select name="rka_id" id="gs_rka" class="form-select" required>
          <option value="">-- Pilih Sub-Kegiatan --</option>
          <?php foreach ($rkaList as $r): ?>
            <option value="<?= (int) $r['id'] ?>">
              <?= $isSuper ? '[' . esc($r['nama_skpd']) . '] ' : '' ?><?= esc($r['kode_sub_giat']) ?> — <?= esc($r['nama_sub_giat']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="grid-3">
        <div class="form-group">
          <label class="form-label">Bulan Susulan <span style="color:var(--error);">*</span></label>
          <select name="periode_month" id="gs_month" class="form-select" required>
            <?php for ($m = 1; $m <= 12; $m++): ?>
              <option value="<?= $m ?>"><?= bulan_indo($m) ?></option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Tahun Periode</label>
          <input type="number" name="periode_year" id="gs_year" class="form-control" value="<?= (int) $activeYear ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Bayar <span style="color:var(--error);">*</span></label>
          <input type="date" name="payment_date" class="form-control" required value="<?= date('Y-m-d') ?>">
        </div>
      </div>
    </div>

    <div class="grid-3">
      <div class="form-group">
        <label class="form-label">Dasar Pembayaran (Nomor SK / SPMT)</label>
        <input type="text" name="dasar_pembayaran" class="form-control" placeholder="Contoh: SK Gubernur / SPMT Susulan...">
      </div>
      <div class="form-group">
        <label class="form-label">Nama Penerima Kwitansi</label>
        <input type="text" name="nama_penerima" class="form-control" placeholder="Bendahara Pengeluaran">
      </div>
      <div class="form-group">
        <label class="form-label">Jabatan Penerima</label>
        <input type="text" name="jabatan_penerima" class="form-control" placeholder="Bendahara Pengeluaran">
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Uraian / Catatan Tambahan</label>
      <input type="text" name="notes" class="form-control" placeholder="Keterangan pembayaran gaji susulan...">
    </div>
  </div>

  <div class="card" id="gsCard" style="display:none;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
      <div>
        <h3 style="font-size:1rem; font-weight:700; margin:0;">2. Pilih Pegawai Penerima Gaji Susulan</h3>
        <div id="gsSummary" style="font-size:0.78rem; color:var(--text-3); margin-top:2px;"></div>
      </div>
      <input type="text" id="gsSearch" class="form-control" style="max-width:240px;" placeholder="Cari nama / NIP...">
    </div>

    <div class="table-responsive" style="max-height:460px; overflow-y:auto;">
      <table class="table">
        <thead>
          <tr>
            <th style="width:42px;" class="text-center">#</th>
            <th>Nama Pegawai & NIP</th>
            <th>Jabatan</th>
            <th>Status Periode</th>
            <th class="text-right">Gaji Pokok Acuan</th>
          </tr>
        </thead>
        <tbody id="gsTbody"></tbody>
      </table>
    </div>

    <div style="display:flex; justify-content:flex-end; margin-top:16px;">
      <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Pembayaran Gaji Susulan</button>
    </div>
  </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  var rkaEl     = document.getElementById('gs_rka');
  var monthEl   = document.getElementById('gs_month');
  var yearEl    = document.getElementById('gs_year');
  var card      = document.getElementById('gsCard');
  var tbody     = document.getElementById('gsTbody');
  var summaryEl = document.getElementById('gsSummary');

  function escHtml(str) {
    return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function loadEmployees() {
    if (!rkaEl.value) { card.style.display = 'none'; return; }
    card.style.display = 'block';
    tbody.innerHTML = '<tr><td colspan="5" class="text-center" style="padding:20px;">Memuat pegawai SKPD &amp; memeriksa riwayat gaji periode terpilih...</td></tr>';
    if (summaryEl) summaryEl.textContent = '';

    var url = '<?= site_url('gaji-susulan/employees-for-rka') ?>?rka_id=' + encodeURIComponent(rkaEl.value) +
              '&periode_month=' + encodeURIComponent(monthEl.value) +
              '&periode_year=' + encodeURIComponent(yearEl.value);

    fetch(url)
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res.success) { alert(res.message || 'Gagal memuat pegawai'); return; }
        var paidMap = res.alreadyPaid || {};
        var availCount = 0;
        var paidCount  = 0;
        var html = '';

        (res.employees || []).forEach(function (e) {
          var paidReason = paidMap[String(e.id)] || paidMap[e.id] || '';
          var isPaid = !!paidReason;
          if (isPaid) { paidCount++; } else { availCount++; }

          var statusBadge = isPaid
            ? '<span class="badge badge-danger" style="font-size:0.72rem;" title="' + escHtml(paidReason) + '"><i class="bi bi-lock-fill"></i> Sudah Dibayar (' + escHtml(paidReason) + ')</span>'
            : '<span class="badge badge-success" style="font-size:0.72rem;"><i class="bi bi-check-circle"></i> Belum Ada Gaji</span>';

          html += '<tr class="gs-row" data-q="' + escHtml((e.nama + ' ' + e.nip).toLowerCase()) + '"' + (isPaid ? ' style="opacity:0.6; background:var(--field);"' : '') + '>' +
            '<td class="text-center"><input type="checkbox" name="emp_ids[]" value="' + e.id + '"' + (isPaid ? ' disabled title="Sudah menerima penghasilan pada periode ini"' : '') + '></td>' +
            '<td><div style="font-weight:700;">' + escHtml(e.nama) + '</div><div style="font-size:0.75rem; color:var(--text-3);">' + escHtml(e.nip) + '</div></td>' +
            '<td>' + escHtml(e.jabatan || '-') + '</td>' +
            '<td>' + statusBadge + '</td>' +
            '<td class="text-right">Rp ' + Math.round(e.gapok || 0).toLocaleString('id-ID') + '</td>' +
          '</tr>';
        });

        tbody.innerHTML = html || '<tr><td colspan="5" class="text-center">Tidak ada pegawai aktif pada SKPD ini.</td></tr>';
        if (summaryEl) {
          summaryEl.innerHTML = 'Periode <strong>' + escHtml(res.periodeLabel || '') + '</strong>: <strong>' + availCount + '</strong> pegawai dapat diusulkan, <strong>' + paidCount + '</strong> pegawai terkunci (sudah menerima gaji pada periode ini).';
        }
      });
  }

  rkaEl.addEventListener('change', loadEmployees);
  monthEl.addEventListener('change', loadEmployees);
  yearEl.addEventListener('change', loadEmployees);

  document.getElementById('gsSearch').addEventListener('input', function () {
    var q = this.value.trim().toLowerCase();
    tbody.querySelectorAll('tr.gs-row').forEach(function (tr) {
      tr.style.display = (!q || tr.getAttribute('data-q').indexOf(q) !== -1) ? '' : 'none';
    });
  });
})();
</script>
<?= $this->endSection() ?>

