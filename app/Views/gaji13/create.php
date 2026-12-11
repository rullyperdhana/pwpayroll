<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Proses Pembayaran Gaji Ke-13 (TA <?= (int) $activeYear ?>)</h1>
    <p class="page-desc">Pilih RKA Sub-Kegiatan dan metode perhitungan Gaji Ke-13 PPPK Paruh Waktu</p>
  </div>
  <a href="<?= site_url('gaji13') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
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

<form action="<?= site_url('gaji13/store') ?>" method="post" id="gaji13Form">
  <?= csrf_field() ?>
  <input type="hidden" name="payload_json" id="g13_payload_json" value="">

  <div class="card">
    <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;">1. Pengaturan RKA & Metode Perhitungan</h3>

    <div class="grid-2">
      <div class="form-group">
        <label class="form-label">Pilih RKA Sub-Kegiatan <span style="color:var(--error);">*</span></label>
        <select name="rka_id" id="g13_rka" class="form-select" required>
          <option value="">-- Pilih RKA Sub-Kegiatan --</option>
          <?php foreach ($rkaList as $r): ?>
            <option value="<?= (int) $r['id'] ?>">
              <?= $isSuper ? '[' . esc($r['nama_skpd']) . '] ' : '' ?><?= esc($r['kode_sub_giat']) ?> — <?= esc($r['nama_sub_giat']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="grid-3">
        <div class="form-group">
          <label class="form-label">Metode Perhitungan</label>
          <select name="jenis_perhitungan" id="g13_type" class="form-select">
            <option value="fix" <?= $calcType === 'fix' ? 'selected' : '' ?>>Nominal Fix Merata</option>
            <option value="proporsional" <?= $calcType === 'proporsional' ? 'selected' : '' ?>>Proporsional Masa Kerja (n/12)</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Nilai Fix (Rp)</label>
          <input type="text" inputmode="numeric" name="nilai_fix" id="g13_fix" class="form-control rupiah-input" value="<?= (float) $fixValue ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Pembayaran <span style="color:var(--error);">*</span></label>
          <input type="date" name="payment_date" class="form-control" required value="<?= date('Y-m-d') ?>">
        </div>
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
        <input type="text" name="notes" class="form-control" placeholder="Pembayaran Gaji Ke-13 PPPK-PW...">
      </div>
    </div>
  </div>

  <div class="card" id="g13Card" style="display:none;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; flex-wrap:wrap; gap:10px;">
      <div>
        <h3 style="font-size:1rem; font-weight:700;">2. Daftar Pegawai Penerima Gaji Ke-13</h3>
        <div style="font-size:0.75rem; color:#059669; margin-top:2px;">
          <i class="bi bi-shield-check"></i> Hanya pegawai berstatus <strong>Aktif</strong> yang ditampilkan. Pegawai berstatus <strong>Pensiun/BUP</strong> otomatis dikunci dan tidak diikutsertakan.
        </div>
      </div>
      <div style="display:flex; gap:8px;">
        <button type="button" class="btn btn-sm btn-secondary" id="g13CheckAll">Pilih Semua Belum Dibayar</button>
        <button type="button" class="btn btn-sm btn-secondary" id="g13Uncheck">Kosongkan</button>
      </div>
    </div>

    <!-- Banner Peringatan Pegawai Melewati BUP (Terkunci Otomatis) -->
    <div id="bupWarningBanner" style="display:none; margin-bottom:14px; padding:11px 14px; border-radius:var(--radius-sm); background:#fef2f2; border:1px solid #fecaca; color:#991b1b; font-size:0.82rem; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
      <div>
        <i class="bi bi-person-x-fill"></i>
        <strong>Perhatian BUP:</strong> Terdapat <strong id="bupBannerCount">0</strong> pegawai aktif yang telah memasuki/melewati Batas Usia Pensiun (TMT BUP) dan <strong>dikunci otomatis</strong>.
      </div>
      <button type="button" class="btn btn-sm" style="background:#dc2626; color:#fff; border:none;" onclick="document.getElementById('bupBlockedModal').classList.add('show')">
        <i class="bi bi-list-ul"></i> Lihat Daftar Pegawai BUP (<span id="bupBannerBtnCount">0</span>)
      </button>
    </div>

    <div class="table-responsive" style="max-height:520px; overflow-y:auto;">
      <table class="table">
        <thead>
          <tr>
            <th style="width:42px;" class="text-center">#</th>
            <th>Nama Pegawai & NIP</th>
            <th style="width:140px;">Gapok Acuan (Rp)</th>
            <th style="width:110px;">Bulan Kerja</th>
            <th style="width:150px;">Gaji 13 Bruto (Rp)</th>
            <th style="width:120px;">Pajak (Rp)</th>
            <th class="text-right" style="width:150px;">Bersih Diterima</th>
          </tr>
        </thead>
        <tbody id="g13Tbody"></tbody>
      </table>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:16px; padding-top:14px; border-top:1px solid var(--border);">
      <div>
        Dipilih: <strong id="g13Count">0</strong> pegawai |
        <strong style="color:var(--success); font-size:1.05rem;">Total: <span id="g13Total">Rp 0</span></strong>
      </div>
      <button type="submit" id="g13SubmitBtn" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Pembayaran Gaji Ke-13</button>
    </div>
  </div>
</form>

<!-- Pop-Out Peringatan Pegawai Melewati BUP -->
<div class="modal-backdrop" id="bupBlockedModal">
  <div class="modal-box" style="max-width:680px;">
    <div class="modal-header" style="background:#fef2f2; border-bottom:1px solid #fecaca; color:#991b1b;">
      <span style="display:flex; align-items:center; gap:8px; font-weight:700;">
        <i class="bi bi-person-x-fill" style="font-size:1.1rem;"></i> Pegawai Melewati BUP Dikunci Otomatis
      </span>
      <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('bupBlockedModal').classList.remove('show')">✕</button>
    </div>
    <div class="modal-body">
      <div style="font-size:0.86rem; color:var(--text); line-height:1.5; margin-bottom:12px;">
        Sebanyak <strong id="bupModalCount" style="color:#dc2626;">0</strong> pegawai berikut telah memasuki/melewati <strong>Batas Usia Pensiun (BUP)</strong> pada periode Gaji Ke-13 ini, sehingga <strong>diblokir otomatis</strong>.
      </div>
      <div class="table-responsive" style="max-height:280px; overflow-y:auto; border:1px solid var(--border); border-radius:var(--radius-sm);">
        <table class="table" style="margin-bottom:0; font-size:0.8rem;">
          <thead>
            <tr>
              <th>Nama Pegawai &amp; NIP</th>
              <th>Tgl Lahir</th>
              <th class="text-center">Usia BUP</th>
              <th>TMT BUP</th>
            </tr>
          </thead>
          <tbody id="bupBlockedTbody"></tbody>
        </table>
      </div>
      <div style="font-size:0.76rem; color:var(--text-3); margin-top:10px; line-height:1.45;">
        Segera tetapkan status <strong>Pensiun/BUP</strong> melalui menu <strong>Riwayat Mutasi &amp; BUP</strong>, atau sesuaikan angka <strong>Usia BUP</strong> di menu Edit Pegawai apabila pegawai termasuk jabatan fungsional.
      </div>
    </div>
    <div class="modal-footer" style="justify-content:space-between; flex-wrap:wrap; gap:8px;">
      <a href="<?= site_url('mutasi') ?>" class="btn btn-warning"><i class="bi bi-file-earmark-arrow-up"></i> Proses SK Pensiun / BUP</a>
      <button type="button" class="btn btn-primary" onclick="document.getElementById('bupBlockedModal').classList.remove('show')"><i class="bi bi-check2"></i> Mengerti, Lanjutkan</button>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  var rkaEl  = document.getElementById('g13_rka');
  var typeEl = document.getElementById('g13_type');
  var fixEl  = document.getElementById('g13_fix');
  var tbody  = document.getElementById('g13Tbody');
  var card   = document.getElementById('g13Card');

  function fmtIDR(n) { return 'Rp ' + Math.round(n || 0).toLocaleString('id-ID'); }

  function escHtml(str) {
    return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function renderBupBlockedModal(bupList) {
    var banner = document.getElementById('bupWarningBanner');
    var tbBup  = document.getElementById('bupBlockedTbody');
    var modal  = document.getElementById('bupBlockedModal');
    if (!bupList || bupList.length === 0) {
      if (banner) banner.style.display = 'none';
      if (tbBup) tbBup.innerHTML = '';
      return;
    }
    var cntText = bupList.length.toLocaleString('id-ID');
    if (document.getElementById('bupBannerCount')) document.getElementById('bupBannerCount').textContent = cntText;
    if (document.getElementById('bupBannerBtnCount')) document.getElementById('bupBannerBtnCount').textContent = cntText;
    if (document.getElementById('bupModalCount')) document.getElementById('bupModalCount').textContent = cntText;
    if (tbBup) {
      var rowsHtml = '';
      bupList.forEach(function (b) {
        rowsHtml += '<tr>' +
          '<td><div style="font-weight:700;">' + escHtml(b.nama) + '</div><div style="font-size:0.73rem; color:var(--text-3);">' + escHtml(b.nip) + '</div></td>' +
          '<td>' + escHtml(b.tgl_lahir || '-') + '</td>' +
          '<td class="text-center"><span class="badge badge-warning">' + escHtml(b.bup_age) + ' Thn</span></td>' +
          '<td style="font-weight:700; color:#dc2626;">' + escHtml(b.tmt_bup_indo || b.tmt_bup || '-') + '</td>' +
        '</tr>';
      });
      tbBup.innerHTML = rowsHtml;
    }
    if (banner) banner.style.display = 'flex';
    if (modal) modal.classList.add('show');
  }

  function recalc() {
    var cnt = 0, sum = 0;
    tbody.querySelectorAll('tr.g-row').forEach(function (tr) {
      var cb  = tr.querySelector('.g-cb');
      var br  = window.parseAngkaId(tr.querySelector('.g-bruto').value);
      var pjk = window.parseAngkaId(tr.querySelector('.g-pajak').value);
      var net = br - pjk;
      tr.querySelector('.g-net').textContent = fmtIDR(net);
      if (cb && cb.checked && !cb.disabled) { cnt++; sum += net; }
    });
    document.getElementById('g13Count').textContent = cnt;
    document.getElementById('g13Total').textContent = fmtIDR(sum);
  }

  function loadEmp() {
    if (!rkaEl.value) { card.style.display = 'none'; return; }
    card.style.display = 'block';
    tbody.innerHTML = '<tr><td colspan="7" class="text-center" style="padding:20px;">Memuat pegawai...</td></tr>';
    var url = '<?= site_url('gaji13/employees-for-rka') ?>?rka_id=' + encodeURIComponent(rkaEl.value) +
              '&calc_type=' + encodeURIComponent(typeEl.value) + '&nilai_fix=' + encodeURIComponent(window.parseAngkaId(fixEl.value));
    fetch(url).then(function (r) { return r.json(); }).then(function (res) {
      if (!res.success) { alert(res.message || 'Gagal memuat pegawai'); return; }
      var html = '';
      var bupList = [];
      res.employees.forEach(function (e) {
        var isBup = !!e.bup_blocked;
        if (isBup) bupList.push(e);
        var dis = (e.alreadyPaid || isBup) ? 'disabled' : '';
        var chk = (e.alreadyPaid || isBup) ? '' : 'checked';
        var bupBadge = isBup
          ? ' · <button type="button" class="badge badge-danger" style="border:0; cursor:pointer; font-size:0.68rem;" onclick="document.getElementById(\'bupBlockedModal\').classList.add(\'show\')"><i class="bi bi-person-x-fill"></i> Terkunci BUP (TMT ' + escHtml(e.tmt_bup_indo || '-') + ')</button>'
          : '';
        var rowStyle = isBup ? 'background:#fef2f2; opacity:0.84;' : (e.alreadyPaid ? 'opacity:0.55;' : '');
        html += '<tr class="g-row" style="' + rowStyle + '">' +
          '<td class="text-center"><input type="checkbox" class="g-cb" name="emp_ids[]" value="' + e.id + '" ' + dis + ' ' + chk + '></td>' +
          '<td><div style="font-weight:700;">' + escHtml(e.nama) + bupBadge + '</div><div style="font-size:0.75rem; color:var(--text-3);">' + escHtml(e.nip) + (e.alreadyPaid ? ' · <span style="color:var(--warning);font-weight:700;">Sudah Dibayar</span>' : '') + '</div></td>' +
          '<td><input type="text" inputmode="numeric" name="gapok[' + e.id + ']" class="form-control g-gapok rupiah-input" value="' + e.gapok + '" ' + dis + '></td>' +
          '<td><input type="number" step="0.5" name="bulan_kerja[' + e.id + ']" class="form-control g-bln" value="' + e.bulan_kerja + '" ' + dis + '></td>' +
          '<td><input type="text" inputmode="numeric" name="bruto[' + e.id + ']" class="form-control g-bruto rupiah-input" value="' + e.bruto + '" ' + dis + '></td>' +
          '<td><input type="text" inputmode="numeric" name="pajak[' + e.id + ']" class="form-control g-pajak rupiah-input" value="' + e.pajak + '" ' + dis + '></td>' +
          '<td class="text-right g-net" style="font-weight:700; color:var(--success);">' + fmtIDR(e.total) + '</td>' +
        '</tr>';
      });
      tbody.innerHTML = html || '<tr><td colspan="7" class="text-center">Tidak ada data pegawai.</td></tr>';
      if (window.initRupiahInputs) window.initRupiahInputs(tbody);
      tbody.querySelectorAll('tr.g-row').forEach(function (tr) {
        var gpEl = tr.querySelector('.g-gapok');
        var blEl = tr.querySelector('.g-bln');
        var brEl = tr.querySelector('.g-bruto');
        function autoBruto() {
          if (typeEl.value === 'proporsional') {
            window.setRupiahValue(brEl, Math.round(window.parseAngkaId(gpEl.value) * ((parseFloat(blEl.value) || 0) / 12)));
          }
          recalc();
        }
        gpEl.addEventListener('input', autoBruto);
        blEl.addEventListener('input', autoBruto);
        brEl.addEventListener('input', recalc);
        tr.querySelector('.g-pajak').addEventListener('input', recalc);
        tr.querySelector('.g-cb').addEventListener('change', recalc);
      });
      recalc();
      renderBupBlockedModal(bupList);
    });
  }

  rkaEl.addEventListener('change', loadEmp);
  typeEl.addEventListener('change', loadEmp);
  fixEl.addEventListener('change', loadEmp);

  document.getElementById('g13CheckAll').addEventListener('click', function () {
    tbody.querySelectorAll('.g-cb').forEach(function (c) { if (!c.disabled) c.checked = true; });
    recalc();
  });
  document.getElementById('g13Uncheck').addEventListener('click', function () {
    tbody.querySelectorAll('.g-cb').forEach(function (c) { c.checked = false; });
    recalc();
  });

  var g13Form = document.getElementById('gaji13Form');
  if (g13Form) {
    g13Form.addEventListener('submit', function (e) {
      var rows = [];
      tbody.querySelectorAll('tr.g-row').forEach(function (tr) {
        var cb = tr.querySelector('.g-cb');
        if (cb && !cb.disabled && cb.checked) {
          var eid = parseInt(cb.value, 10);
          if (!isNaN(eid) && eid > 0) {
            var gpEl  = tr.querySelector('.g-gapok');
            var blnEl = tr.querySelector('.g-bln');
            var brEl  = tr.querySelector('.g-bruto');
            var pjkEl = tr.querySelector('.g-pajak');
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
        alert('Pilih minimal 1 pegawai penerima Gaji Ke-13.');
        return;
      }

      var payloadEl = document.getElementById('g13_payload_json');
      if (payloadEl) {
        payloadEl.value = JSON.stringify({ rows: rows });
        tbody.querySelectorAll('input').forEach(function (el) {
          el.disabled = true;
        });
      }

      var submitBtn = document.getElementById('g13SubmitBtn');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Menyimpan ' + rows.length.toLocaleString('id-ID') + ' pegawai...';
      }
    });
  }
})();
</script>
<?= $this->endSection() ?>

