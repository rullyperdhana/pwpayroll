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

<form action="<?= site_url('gaji-susulan/store') ?>" method="post" id="gajiSusulanForm">
  <?= csrf_field() ?>
  <input type="hidden" name="payload_json" id="gs_payload_json" value="">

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
      <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
        <input type="text" id="gsSearch" class="form-control" style="max-width:220px;" placeholder="Cari nama / NIP...">
        <button type="button" class="btn btn-sm btn-secondary" id="gsBtnCheckAll">Pilih Semua Tersedia</button>
        <button type="button" class="btn btn-sm btn-secondary" id="gsBtnUncheckAll">Kosongkan</button>
      </div>
    </div>

    <!-- Ringkasan Cepat Pegawai Tercentang & Anggaran Keluar (Selalu Terlihat di Atas Tabel) -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(190px, 1fr)); gap:10px; margin-bottom:14px;">
      <div style="background:var(--accent-soft); border:1px solid rgba(105,108,255,0.22); border-radius:var(--radius-sm); padding:10px 14px; display:flex; align-items:center; gap:10px;">
        <div style="width:34px; height:34px; border-radius:8px; background:var(--accent); color:#fff; display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0;">
          <i class="bi bi-people-fill"></i>
        </div>
        <div>
          <div style="font-size:0.72rem; color:var(--text-3); font-weight:600;">Pegawai Tercentang</div>
          <div style="font-size:1rem; font-weight:800; color:var(--accent);"><span id="gsTopCount">0</span> <span style="font-size:0.76rem; font-weight:600; color:var(--text-3);">/ <span id="gsTopAvail">0</span> tersedia</span></div>
        </div>
      </div>
      <div style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:10px 14px; display:flex; align-items:center; gap:10px;">
        <div style="width:34px; height:34px; border-radius:8px; background:#0ea5e91a; color:#0284c7; display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0;">
          <i class="bi bi-wallet2"></i>
        </div>
        <div>
          <div style="font-size:0.72rem; color:var(--text-3); font-weight:600;">Total Bruto (Anggaran Keluar)</div>
          <div id="gsTopBruto" style="font-size:1rem; font-weight:800; color:var(--text);">Rp 0</div>
        </div>
      </div>
      <div style="background:var(--success-bg); border:1px solid rgba(16,185,129,0.25); border-radius:var(--radius-sm); padding:10px 14px; display:flex; align-items:center; gap:10px;">
        <div style="width:34px; height:34px; border-radius:8px; background:#10b98122; color:#059669; display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0;">
          <i class="bi bi-cash-stack"></i>
        </div>
        <div>
          <div style="font-size:0.72rem; color:#065f46; font-weight:600;">Estimasi Pencairan Bersih</div>
          <div id="gsTopNet" style="font-size:1rem; font-weight:800; color:var(--success);">Rp 0</div>
        </div>
      </div>
    </div>

    <div class="table-responsive" style="max-height:460px; overflow-y:auto;">
      <table class="table">
        <thead>
          <tr>
            <th style="width:42px;" class="text-center"><input type="checkbox" id="gsMasterCheck"></th>
            <th>Nama Pegawai & NIP</th>
            <th>Jabatan</th>
            <th>Status Periode</th>
            <th class="text-right">Gaji Pokok Acuan</th>
          </tr>
        </thead>
        <tbody id="gsTbody"></tbody>
      </table>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; margin-top:16px; padding-top:14px; border-top:1px solid var(--border);">
      <div>
        <span style="font-size:0.85rem; color:var(--text-2);">Pegawai Dipilih: <strong id="gsBotCount">0</strong> orang</span>
        <span style="margin:0 10px; color:var(--border);">|</span>
        <span style="font-size:0.95rem; font-weight:800; color:var(--success);">Estimasi Pencairan: <span id="gsBotNet">Rp 0</span></span>
      </div>
      <button type="submit" id="gsSubmitBtn" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Pembayaran Gaji Susulan</button>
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

  function fmtIDR(n) {
    return 'Rp ' + Math.round(n || 0).toLocaleString('id-ID');
  }

  function recalcGsSummary() {
    var count = 0;
    var avail = 0;
    var bruto = 0;
    var net   = 0;
    tbody.querySelectorAll('tr.gs-row').forEach(function (tr) {
      var cb = tr.querySelector('.gs-cb');
      if (cb && !cb.disabled) {
        avail++;
        if (cb.checked) {
          count++;
          bruto += parseFloat(tr.getAttribute('data-bruto') || '0') || 0;
          net   += parseFloat(tr.getAttribute('data-net') || '0') || 0;
        }
      }
    });
    var cStr = count.toLocaleString('id-ID');
    var aStr = avail.toLocaleString('id-ID');
    var bStr = fmtIDR(bruto);
    var nStr = fmtIDR(net);
    if (document.getElementById('gsTopCount')) document.getElementById('gsTopCount').textContent = cStr;
    if (document.getElementById('gsTopAvail')) document.getElementById('gsTopAvail').textContent = aStr;
    if (document.getElementById('gsTopBruto')) document.getElementById('gsTopBruto').textContent = bStr;
    if (document.getElementById('gsTopNet'))   document.getElementById('gsTopNet').textContent   = nStr;
    if (document.getElementById('gsBotCount')) document.getElementById('gsBotCount').textContent = cStr;
    if (document.getElementById('gsBotNet'))   document.getElementById('gsBotNet').textContent   = nStr;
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

          var gp    = parseFloat(e.gapok || 0) || 0;
          var tj    = parseFloat(e.tunjangan || 0) || 0;
          var pjk   = parseFloat(e.pajak || 0) || 0;
          var iwp   = parseFloat(e.iwp || 0) || 0;
          var pot   = parseFloat(e.potongan || 0) || 0;
          var bruto = gp + tj;
          var net   = Math.max(0, bruto - (pjk + iwp + pot));

          var statusBadge = isPaid
            ? '<span class="badge badge-danger" style="font-size:0.72rem;" title="' + escHtml(paidReason) + '"><i class="bi bi-lock-fill"></i> Sudah Dibayar (' + escHtml(paidReason) + ')</span>'
            : '<span class="badge badge-success" style="font-size:0.72rem;"><i class="bi bi-check-circle"></i> Belum Ada Gaji</span>';

          html += '<tr class="gs-row" data-bruto="' + bruto + '" data-net="' + net + '" data-q="' + escHtml((e.nama + ' ' + e.nip).toLowerCase()) + '"' + (isPaid ? ' style="opacity:0.6; background:var(--field);"' : '') + '>' +
            '<td class="text-center"><input type="checkbox" class="gs-cb" name="emp_ids[]" value="' + e.id + '"' + (isPaid ? ' disabled title="Sudah menerima penghasilan pada periode ini"' : '') + '></td>' +
            '<td><div style="font-weight:700;">' + escHtml(e.nama) + '</div><div style="font-size:0.75rem; color:var(--text-3);">' + escHtml(e.nip) + '</div></td>' +
            '<td>' + escHtml(e.jabatan || '-') + '</td>' +
            '<td>' + statusBadge + '</td>' +
            '<td class="text-right">Rp ' + Math.round(gp).toLocaleString('id-ID') + '</td>' +
          '</tr>';
        });

        tbody.innerHTML = html || '<tr><td colspan="5" class="text-center">Tidak ada pegawai aktif pada SKPD ini.</td></tr>';
        tbody.querySelectorAll('.gs-cb').forEach(function (cb) {
          cb.addEventListener('change', recalcGsSummary);
        });
        if (document.getElementById('gsMasterCheck')) {
          document.getElementById('gsMasterCheck').checked = false;
        }
        recalcGsSummary();
        if (summaryEl) {
          summaryEl.innerHTML = 'Periode <strong>' + escHtml(res.periodeLabel || '') + '</strong>: <strong>' + availCount + '</strong> pegawai dapat diusulkan, <strong>' + paidCount + '</strong> pegawai terkunci (sudah menerima gaji pada periode ini).';
        }
      });
  }

  rkaEl.addEventListener('change', loadEmployees);
  monthEl.addEventListener('change', loadEmployees);
  yearEl.addEventListener('change', loadEmployees);

  var gsMaster = document.getElementById('gsMasterCheck');
  if (gsMaster) {
    gsMaster.addEventListener('change', function () {
      var chk = this.checked;
      tbody.querySelectorAll('tr.gs-row').forEach(function (tr) {
        if (tr.style.display === 'none') return;
        var cb = tr.querySelector('.gs-cb');
        if (cb && !cb.disabled) cb.checked = chk;
      });
      recalcGsSummary();
    });
  }
  var gsBtnAll = document.getElementById('gsBtnCheckAll');
  if (gsBtnAll) {
    gsBtnAll.addEventListener('click', function () {
      tbody.querySelectorAll('tr.gs-row').forEach(function (tr) {
        if (tr.style.display === 'none') return;
        var cb = tr.querySelector('.gs-cb');
        if (cb && !cb.disabled) cb.checked = true;
      });
      if (gsMaster) gsMaster.checked = true;
      recalcGsSummary();
    });
  }
  var gsBtnNone = document.getElementById('gsBtnUncheckAll');
  if (gsBtnNone) {
    gsBtnNone.addEventListener('click', function () {
      tbody.querySelectorAll('.gs-cb').forEach(function (cb) { cb.checked = false; });
      if (gsMaster) gsMaster.checked = false;
      recalcGsSummary();
    });
  }

  document.getElementById('gsSearch').addEventListener('input', function () {
    var q = this.value.trim().toLowerCase();
    tbody.querySelectorAll('tr.gs-row').forEach(function (tr) {
      tr.style.display = (!q || tr.getAttribute('data-q').indexOf(q) !== -1) ? '' : 'none';
    });
  });

  var gsForm = document.getElementById('gajiSusulanForm');
  if (gsForm) {
    gsForm.addEventListener('submit', function (e) {
      var empIds = [];
      tbody.querySelectorAll('.gs-cb').forEach(function (cb) {
        if (!cb.disabled && cb.checked) {
          var eid = parseInt(cb.value, 10);
          if (!isNaN(eid) && eid > 0) empIds.push(eid);
        }
      });

      if (empIds.length === 0) {
        e.preventDefault();
        alert('Pilih minimal 1 pegawai penerima gaji susulan.');
        return;
      }

      var payloadEl = document.getElementById('gs_payload_json');
      if (payloadEl) {
        payloadEl.value = JSON.stringify({ emp_ids: empIds });
        tbody.querySelectorAll('.gs-cb').forEach(function (cb) {
          cb.disabled = true;
        });
      }

      var submitBtn = document.getElementById('gsSubmitBtn');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Menyimpan ' + empIds.length.toLocaleString('id-ID') + ' pegawai...';
      }
    });
  }
})();
</script>
<?= $this->endSection() ?>

