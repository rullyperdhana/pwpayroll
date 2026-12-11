<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Proses Pembayaran THR Keagamaan (TA <?= (int) $activeYear ?>)</h1>
    <p class="page-desc">Pilih RKA Sub-Kegiatan dan metode perhitungan Tunjangan Hari Raya PPPK Paruh Waktu</p>
  </div>
  <a href="<?= site_url('thr') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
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

<form action="<?= site_url('thr/store') ?>" method="post" id="thrForm">
  <?= csrf_field() ?>
  <input type="hidden" name="payload_json" id="thr_payload_json" value="">

  <div class="card">
    <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;">1. Pengaturan RKA & Metode Perhitungan THR</h3>

    <div class="grid-2">
      <div class="form-group">
        <label class="form-label">Pilih RKA Sub-Kegiatan <span style="color:var(--error);">*</span></label>
        <select name="rka_id" id="thr_rka" class="form-select" required>
          <option value="">-- Pilih RKA Sub-Kegiatan --</option>
          <?php foreach ($rkaList as $r): ?>
            <option value="<?= (int) $r['id'] ?>">
              <?= ! empty($canFilterSkpd) ? '[' . esc($r['nama_skpd']) . '] ' : '' ?><?= esc($r['kode_sub_giat']) ?> — <?= esc($r['nama_sub_giat']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="grid-3">
        <div class="form-group">
          <label class="form-label">Metode Perhitungan</label>
          <select name="jenis_perhitungan" id="thr_type" class="form-select">
            <option value="fix" <?= $calcType === 'fix' ? 'selected' : '' ?>>Nominal Fix Merata</option>
            <option value="proporsional" <?= $calcType === 'proporsional' ? 'selected' : '' ?>>Proporsional Masa Kerja (n/12)</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Nilai Fix (Rp)</label>
          <input type="text" inputmode="numeric" name="nilai_fix" id="thr_fix" class="form-control rupiah-input" value="<?= (float) $fixValue ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Pembayaran <span style="color:var(--error);">*</span></label>
          <input type="date" name="payment_date" class="form-control" required value="<?= date('Y-m-d') ?>">
        </div>
      </div>
    </div>

    <!-- Indikator Pagu RKA Real-Time -->
    <div id="thrBudgetBanner" style="display:none; padding:12px 16px; border-radius:var(--radius-sm); border:1px solid var(--border); background:var(--field); margin-bottom:14px;">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; font-size:0.82rem;">
        <div>
          <strong>Pagu RKA:</strong> <span id="tb_pagu">Rp 0</span> &middot;
          <strong>Terealisasi:</strong> <span id="tb_real">Rp 0</span> &middot;
          <strong>Sisa Pagu:</strong> <span id="tb_sisa" style="font-weight:700; color:var(--success);">Rp 0</span>
        </div>
        <span id="tb_badge" class="badge badge-success">Pagu Mencukupi</span>
      </div>
    </div>

    <div class="grid-3">
      <div class="form-group">
        <label class="form-label">Nama Penerima Kwitansi</label>
        <input type="text" name="nama_penerima" class="form-control" placeholder="Bendahara Pengeluaran">
      </div>
      <div class="form-group">
        <label class="form-label">Jabatan Penerima</label>
        <input type="text" name="jabatan_penerima" class="form-control" placeholder="Bendahara Pengeluaran">
      </div>
      <div class="form-group">
        <label class="form-label">Keterangan / Catatan</label>
        <input type="text" name="notes" class="form-control" placeholder="Pembayaran THR Keagamaan PPPK-PW...">
      </div>
    </div>
  </div>

  <div class="card" id="thrCard" style="display:none;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; flex-wrap:wrap; gap:10px;">
      <div>
        <h3 style="font-size:1rem; font-weight:700;">2. Daftar Pegawai Aktif Penerima THR</h3>
        <div style="font-size:0.75rem; color:#059669; margin-top:2px;">
          <i class="bi bi-shield-check"></i> Hanya pegawai berstatus <strong>Aktif</strong> yang ditampilkan. Pegawai berstatus <strong>Pensiun/BUP</strong> otomatis dikunci dan tidak diikutsertakan.
        </div>
      </div>
      <div style="display:flex; gap:8px;">
        <button type="button" class="btn btn-sm btn-secondary" id="thrCheckAll">Pilih Semua Belum Dibayar</button>
        <button type="button" class="btn btn-sm btn-secondary" id="thrUncheck">Kosongkan</button>
      </div>
    </div>

    <div class="table-responsive" style="max-height:520px; overflow-y:auto;">
      <table class="table">
        <thead>
          <tr>
            <th style="width:42px;" class="text-center">#</th>
            <th>Nama Pegawai, NIP & Rekening</th>
            <th style="width:140px;">Gapok Acuan (Rp)</th>
            <th style="width:110px;">Bulan Kerja</th>
            <th style="width:150px;">THR Bruto (Rp)</th>
            <th style="width:120px;">Pajak (Rp)</th>
            <th class="text-right" style="width:150px;">Bersih Diterima</th>
          </tr>
        </thead>
        <tbody id="thrTbody"></tbody>
      </table>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:16px; padding-top:14px; border-top:1px solid var(--border);">
      <div>
        Dipilih: <strong id="thrCount">0</strong> pegawai |
        <strong style="color:var(--success); font-size:1.05rem;">Total: <span id="thrTotal">Rp 0</span></strong>
      </div>
      <button type="submit" id="thrSubmitBtn" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Pembayaran THR</button>
    </div>
  </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  var rkaEl     = document.getElementById('thr_rka');
  var typeEl    = document.getElementById('thr_type');
  var fixEl     = document.getElementById('thr_fix');
  var tbody     = document.getElementById('thrTbody');
  var card      = document.getElementById('thrCard');
  var banner    = document.getElementById('thrBudgetBanner');
  var submitBtn = document.getElementById('thrSubmitBtn');
  var curBudget = null;
  var guardMode = '<?= esc($guardMode ?? 'hard') ?>';

  function fmtIDR(n) { return 'Rp ' + Math.round(n || 0).toLocaleString('id-ID'); }

  function recalc() {
    var cnt = 0, sum = 0;
    tbody.querySelectorAll('tr.t-row').forEach(function (tr) {
      var cb  = tr.querySelector('.t-cb');
      var br  = window.parseAngkaId(tr.querySelector('.t-bruto').value);
      var pjk = window.parseAngkaId(tr.querySelector('.t-pajak').value);
      var net = br - pjk;
      tr.querySelector('.t-net').textContent = fmtIDR(net);
      if (cb && cb.checked && !cb.disabled) { cnt++; sum += net; }
    });
    document.getElementById('thrCount').textContent = cnt;
    document.getElementById('thrTotal').textContent = fmtIDR(sum);

    if (curBudget && curBudget.pagu > 0) {
      var over = sum > curBudget.sisa;
      var bEl  = document.getElementById('tb_badge');
      if (over) {
        bEl.className = 'badge badge-danger';
        bEl.textContent = 'Melebihi Sisa Pagu (' + fmtIDR(sum - curBudget.sisa) + ')';
        submitBtn.disabled = (guardMode === 'hard');
      } else {
        bEl.className = 'badge badge-success';
        bEl.textContent = 'Pagu Mencukupi';
        submitBtn.disabled = false;
      }
    } else {
      submitBtn.disabled = false;
    }
  }

  function loadEmp() {
    if (!rkaEl.value) { card.style.display = 'none'; banner.style.display = 'none'; return; }
    card.style.display = 'block';
    tbody.innerHTML = '<tr><td colspan="7" class="text-center" style="padding:20px;">Memuat pegawai aktif...</td></tr>';
    var url = '<?= site_url('thr/employees-for-rka') ?>?rka_id=' + encodeURIComponent(rkaEl.value) +
              '&calc_type=' + encodeURIComponent(typeEl.value) + '&nilai_fix=' + encodeURIComponent(window.parseAngkaId(fixEl.value));
    fetch(url).then(function (r) { return r.json(); }).then(function (res) {
      if (!res.success) { alert(res.message || 'Gagal memuat pegawai'); return; }
      curBudget = res.budget || null;
      guardMode = res.guardMode || guardMode;
      if (curBudget && curBudget.pagu > 0) {
        banner.style.display = 'block';
        document.getElementById('tb_pagu').textContent = fmtIDR(curBudget.pagu);
        document.getElementById('tb_real').textContent = fmtIDR(curBudget.realisasi_total);
        document.getElementById('tb_sisa').textContent = fmtIDR(curBudget.sisa);
      } else {
        banner.style.display = 'none';
      }

      var html = '';
      res.employees.forEach(function (e) {
        var dis = e.alreadyPaid ? 'disabled' : '';
        var chk = e.alreadyPaid ? '' : 'checked';
        var rek = e.no_rekening ? '<span style="color:var(--success);">Rek: ' + e.no_rekening + '</span>' : '<span style="color:var(--warning);">Rekening belum diisi</span>';
        html += '<tr class="t-row" style="' + (e.alreadyPaid ? 'opacity:0.55;' : '') + '">' +
          '<td class="text-center"><input type="checkbox" class="t-cb" name="emp_ids[]" value="' + e.id + '" ' + dis + ' ' + chk + '></td>' +
          '<td><div style="font-weight:700;">' + e.nama + '</div><div style="font-size:0.75rem; color:var(--text-3);">' + e.nip + ' · ' + rek + (e.alreadyPaid ? ' · <span style="color:var(--warning);font-weight:700;">Sudah Dibayar</span>' : '') + '</div></td>' +
          '<td><input type="text" inputmode="numeric" name="gapok[' + e.id + ']" class="form-control t-gapok rupiah-input" value="' + e.gapok + '" ' + dis + '></td>' +
          '<td><input type="number" step="0.5" name="bulan_kerja[' + e.id + ']" class="form-control t-bln" value="' + e.bulan_kerja + '" ' + dis + '></td>' +
          '<td><input type="text" inputmode="numeric" name="bruto[' + e.id + ']" class="form-control t-bruto rupiah-input" value="' + e.bruto + '" ' + dis + '></td>' +
          '<td><input type="text" inputmode="numeric" name="pajak[' + e.id + ']" class="form-control t-pajak rupiah-input" value="' + e.pajak + '" ' + dis + '></td>' +
          '<td class="text-right t-net" style="font-weight:700; color:var(--success);">' + fmtIDR(e.total) + '</td>' +
        '</tr>';
      });
      tbody.innerHTML = html || '<tr><td colspan="7" class="text-center">Tidak ada data pegawai aktif.</td></tr>';
      if (window.initRupiahInputs) window.initRupiahInputs(tbody);
      tbody.querySelectorAll('tr.t-row').forEach(function (tr) {
        var gpEl = tr.querySelector('.t-gapok');
        var blEl = tr.querySelector('.t-bln');
        var brEl = tr.querySelector('.t-bruto');
        function autoBruto() {
          if (typeEl.value === 'proporsional') {
            window.setRupiahValue(brEl, Math.round(window.parseAngkaId(gpEl.value) * ((parseFloat(blEl.value) || 0) / 12)));
          }
          recalc();
        }
        gpEl.addEventListener('input', autoBruto);
        blEl.addEventListener('input', autoBruto);
        brEl.addEventListener('input', recalc);
        tr.querySelector('.t-pajak').addEventListener('input', recalc);
        tr.querySelector('.t-cb').addEventListener('change', recalc);
      });
      recalc();
    });
  }

  rkaEl.addEventListener('change', loadEmp);
  typeEl.addEventListener('change', loadEmp);
  fixEl.addEventListener('change', loadEmp);

  document.getElementById('thrCheckAll').addEventListener('click', function () {
    tbody.querySelectorAll('.t-cb').forEach(function (c) { if (!c.disabled) c.checked = true; });
    recalc();
  });
  document.getElementById('thrUncheck').addEventListener('click', function () {
    tbody.querySelectorAll('.t-cb').forEach(function (c) { c.checked = false; });
    recalc();
  });

  var thrForm = document.getElementById('thrForm');
  if (thrForm) {
    thrForm.addEventListener('submit', function (e) {
      var rows = [];
      tbody.querySelectorAll('tr.t-row').forEach(function (tr) {
        var cb = tr.querySelector('.t-cb');
        if (cb && !cb.disabled && cb.checked) {
          var eid = parseInt(cb.value, 10);
          if (!isNaN(eid) && eid > 0) {
            var gpEl  = tr.querySelector('.t-gapok');
            var blnEl = tr.querySelector('.t-bln');
            var brEl  = tr.querySelector('.t-bruto');
            var pjkEl = tr.querySelector('.t-pajak');
            rows.push({
              id: eid,
              gapok: gpEl ? (window.parseAngkaId ? window.parseAngkaId(gpEl.value) : (parseFloat(gpEl.value) || 0)) : 0,
              bulan_kerja: blnEl ? (parseFloat(blnEl.value) || 0) : 12,
              bruto: brEl ? (window.parseAngkaId ? window.parseAngkaId(brEl.value) : (parseFloat(brEl.value) || 0)) : 0,
              pajak: pjkEl ? (window.parseAngkaId ? window.parseAngkaId(pjkEl.value) : (parseFloat(pjkEl.value) || 0)) : 0
            });
          }
        }
      });

      if (rows.length === 0) {
        e.preventDefault();
        alert('Pilih minimal 1 pegawai penerima THR.');
        return;
      }

      var payloadEl = document.getElementById('thr_payload_json');
      if (payloadEl) {
        payloadEl.value = JSON.stringify({ rows: rows });
        tbody.querySelectorAll('input').forEach(function (el) {
          el.disabled = true;
        });
      }

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Menyimpan ' + rows.length.toLocaleString('id-ID') + ' pegawai...';
      }
    });
  }
})();
</script>
<?= $this->endSection() ?>

