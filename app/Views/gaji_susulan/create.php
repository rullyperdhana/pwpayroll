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
          <select name="periode_month" class="form-select" required>
            <?php for ($m = 1; $m <= 12; $m++): ?>
              <option value="<?= $m ?>"><?= bulan_indo($m) ?></option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Tahun Periode</label>
          <input type="number" name="periode_year" class="form-control" value="<?= (int) $activeYear ?>">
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
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
      <h3 style="font-size:1rem; font-weight:700;">2. Pilih Pegawai Penerima Gaji Susulan</h3>
      <input type="text" id="gsSearch" class="form-control" style="max-width:240px;" placeholder="Cari nama / NIP...">
    </div>

    <div class="table-responsive" style="max-height:460px; overflow-y:auto;">
      <table class="table">
        <thead>
          <tr>
            <th style="width:42px;" class="text-center">#</th>
            <th>Nama Pegawai & NIP</th>
            <th>Jabatan</th>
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
  var rkaEl = document.getElementById('gs_rka');
  var card  = document.getElementById('gsCard');
  var tbody = document.getElementById('gsTbody');

  rkaEl.addEventListener('change', function () {
    if (!this.value) { card.style.display = 'none'; return; }
    card.style.display = 'block';
    tbody.innerHTML = '<tr><td colspan="4" class="text-center" style="padding:20px;">Memuat pegawai SKPD...</td></tr>';
    fetch('<?= site_url('gaji13/employees-for-rka') ?>?rka_id=' + encodeURIComponent(this.value))
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res.success) { alert(res.message || 'Gagal memuat pegawai'); return; }
        var html = '';
        res.employees.forEach(function (e) {
          html += '<tr class="gs-row" data-q="' + (e.nama + ' ' + e.nip).toLowerCase().replace(/"/g, '') + '">' +
            '<td class="text-center"><input type="checkbox" name="emp_ids[]" value="' + e.id + '"></td>' +
            '<td><div style="font-weight:700;">' + e.nama + '</div><div style="font-size:0.75rem; color:var(--text-3);">' + e.nip + '</div></td>' +
            '<td>' + (e.jabatan || '-') + '</td>' +
            '<td class="text-right">Rp ' + Math.round(e.gapok || 0).toLocaleString('id-ID') + '</td>' +
          '</tr>';
        });
        tbody.innerHTML = html || '<tr><td colspan="4" class="text-center">Tidak ada pegawai.</td></tr>';
      });
  });

  document.getElementById('gsSearch').addEventListener('input', function () {
    var q = this.value.trim().toLowerCase();
    tbody.querySelectorAll('tr.gs-row').forEach(function (tr) {
      tr.style.display = (!q || tr.getAttribute('data-q').indexOf(q) !== -1) ? '' : 'none';
    });
  });
})();
</script>
<?= $this->endSection() ?>

