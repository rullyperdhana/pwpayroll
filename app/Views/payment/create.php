<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Buat Pembayaran Gaji Bulanan</h1>
    <p class="page-desc">Pilih RKA Sub-Kegiatan dan periode bulan — dilengkapi Pengunci Pagu RKA Real-Time (Mode: <strong><?= strtoupper(esc($guardMode ?? 'hard')) ?></strong>)</p>
  </div>
  <a href="<?= site_url('payment') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<?php if (empty($rkaList)): ?>
<div class="alert alert-warning" style="justify-content:space-between; flex-wrap:wrap;">
  <div>
    <i class="bi bi-info-circle-fill"></i>
    Belum ada data <strong>Pejabat PPTK &amp; RKA Sub-Kegiatan</strong> untuk Tahun Anggaran <strong><?= (int) $activeYear ?></strong>. Silakan lengkapi terlebih dahulu sebelum membuat pembayaran gaji.
  </div>
  <div style="display:flex; gap:8px;">
    <a href="<?= site_url('pptk') ?>" class="btn btn-sm btn-secondary">1. Input PPTK</a>
    <a href="<?= site_url('rka') ?>" class="btn btn-sm btn-primary">2. Input RKA Sub-Kegiatan</a>
  </div>
</div>
<?php endif; ?>

<form action="<?= site_url('payment/store') ?>" method="post" id="paymentForm">
  <?= csrf_field() ?>
  <input type="hidden" name="year" id="f_year" value="<?= (int) $activeYear ?>">
  <input type="hidden" name="payload_json" id="f_payload_json" value="">

  <div class="card">
    <h3 style="font-size:1rem; font-weight:700; margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--border);">
      <i class="bi bi-journal-check"></i> 1. Parameter Anggaran (RKA) & Kwitansi Pembayaran
    </h3>

    <div class="grid-2">
      <div class="form-group">
        <label class="form-label">Pilih RKA / Sub-Kegiatan (TA <?= (int) $activeYear ?>) <span style="color:var(--error);">*</span></label>
        <select name="rka_id" id="f_rka" class="form-select" required>
          <option value="">-- Pilih Sub-Kegiatan RKA --</option>
          <?php foreach ($rkaList as $r): ?>
            <option value="<?= (int) $r['id'] ?>">
              <?= ! empty($canFilterSkpd) ? '[' . esc($r['nama_skpd']) . '] ' : '' ?><?= esc($r['kode_sub_giat']) ?> — <?= esc($r['nama_sub_giat']) ?> (Pagu: <?= rupiah($r['pagu_anggaran']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Bulan Gaji <span style="color:var(--error);">*</span></label>
          <?php
            $reqM        = (int) ($_GET['month'] ?? 0);
            $isMonthLock = ($reqM >= 1 && $reqM <= 12);
            $curM        = $isMonthLock ? $reqM : (int) date('n');
            $defaultPayDate = ((int) date('Y') === (int) $activeYear && (int) date('n') === $curM)
                ? date('Y-m-d')
                : sprintf('%04d-%02d-01', (int) $activeYear, $curM);
          ?>
          <?php if ($isMonthLock): ?>
            <input type="hidden" name="month" id="f_month" value="<?= $curM ?>">
            <div class="form-control" style="background:var(--field); font-weight:700; color:var(--text); display:flex; align-items:center; justify-content:space-between; cursor:not-allowed;" title="Bulan pembayaran sudah dikunci sesuai periode yang dipilih">
              <span><?= bulan_indo($curM) ?> <?= (int) $activeYear ?></span>
              <span class="badge badge-info" style="font-size:0.68rem;"><i class="bi bi-lock-fill"></i> Terkunci</span>
            </div>
          <?php else: ?>
            <select name="month" id="f_month" class="form-select" required>
              <?php for ($m = 1; $m <= 12; $m++): ?>
                <option value="<?= $m ?>" <?= $m === $curM ? 'selected' : '' ?>><?= bulan_indo($m) ?> <?= (int) $activeYear ?></option>
              <?php endfor; ?>
            </select>
          <?php endif; ?>
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Pembayaran / SPJ <span style="color:var(--error);">*</span></label>
          <input type="date" name="payment_date" class="form-control" required value="<?= esc($defaultPayDate) ?>">
        </div>
      </div>
    </div>

    <div class="grid-3">
      <div class="form-group">
        <label class="form-label">Nama Penerima pada Kwitansi</label>
        <input type="text" name="nama_penerima" id="f_penerima" class="form-control" placeholder="Otomatis dari perwakilan pegawai penerima">
      </div>
      <div class="form-group">
        <label class="form-label">Jabatan Penerima pada Kwitansi</label>
        <input type="text" name="jabatan_penerima" id="f_jab_penerima" class="form-control" placeholder="Contoh: Penata Layanan Operasional">
      </div>
      <div class="form-group">
        <label class="form-label">Catatan / Uraian Kwitansi (Opsional)</label>
        <input type="text" name="notes" id="f_notes" class="form-control" placeholder="Honorarium Paruh Waktu ub. ...">
      </div>
    </div>
  </div>

  <div id="dupAlert" class="alert alert-warning" style="display:none; justify-content:space-between; flex-wrap:wrap;">
    <span id="dupMsg"></span>
    <a href="#" id="dupLink" class="btn btn-sm btn-primary">Lihat Pembayaran Tersebut</a>
  </div>

  <div class="card" id="empCard" style="display:none;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
      <div>
        <h3 style="font-size:1rem; font-weight:700;">2. Daftar Pegawai Aktif Penerima Gaji</h3>
        <div id="rkaSubInfo" style="font-size:0.8rem; color:var(--text-3);"></div>
        <div style="font-size:0.75rem; color:#059669; margin-top:2px;">
          <i class="bi bi-shield-check"></i> Hanya pegawai berstatus <strong>Aktif</strong> yang ditampilkan (pegawai <strong>Pensiun/BUP</strong> otomatis dikunci). Nominal gaji, pajak, &amp; IWP ditarik otomatis dari Master Pegawai (<em>read-only</em>).
        </div>
      </div>

      <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
        <input type="text" id="empSearch" class="form-control" style="width:220px;" placeholder="Cari nama / NIP di tabel...">
        <button type="button" class="btn btn-sm btn-secondary" id="btnCheckAll">Pilih Semua Tersedia</button>
        <button type="button" class="btn btn-sm btn-secondary" id="btnUncheckAll">Kosongkan</button>
      </div>
    </div>

    <!-- Panel Terpadu: Ringkasan Pegawai Tercentang, Anggaran Keluar & Kontrol Pagu RKA -->
    <div style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:12px 14px; margin-bottom:14px;">
      <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(190px, 1fr)); gap:10px;">
        <div style="background:var(--surface); border:1px solid rgba(105,108,255,0.22); border-radius:var(--radius-sm); padding:10px 14px; display:flex; align-items:center; gap:10px;">
          <div style="width:34px; height:34px; border-radius:8px; background:var(--accent); color:#fff; display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0;">
            <i class="bi bi-people-fill"></i>
          </div>
          <div>
            <div style="font-size:0.72rem; color:var(--text-3); font-weight:600;">Pegawai Tercentang</div>
            <div style="font-size:1rem; font-weight:800; color:var(--accent);"><span id="topSumCount">0</span> <span style="font-size:0.76rem; font-weight:600; color:var(--text-3);">/ <span id="topTotalAvail">0</span> tersedia</span></div>
          </div>
        </div>
        <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-sm); padding:10px 14px; display:flex; align-items:center; gap:10px;">
          <div style="width:34px; height:34px; border-radius:8px; background:#0ea5e91a; color:#0284c7; display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0;">
            <i class="bi bi-wallet2"></i>
          </div>
          <div>
            <div style="font-size:0.72rem; color:var(--text-3); font-weight:600;">Total Bruto (Anggaran Keluar)</div>
            <div id="topSumBruto" style="font-size:1rem; font-weight:800; color:var(--text);">Rp 0</div>
          </div>
        </div>
        <div style="background:var(--success-bg); border:1px solid rgba(16,185,129,0.25); border-radius:var(--radius-sm); padding:10px 14px; display:flex; align-items:center; gap:10px;">
          <div style="width:34px; height:34px; border-radius:8px; background:#10b98122; color:#059669; display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0;">
            <i class="bi bi-cash-stack"></i>
          </div>
          <div>
            <div style="font-size:0.72rem; color:#065f46; font-weight:600;">Total Pencairan Bersih</div>
            <div id="topSumTotal" style="font-size:1rem; font-weight:800; color:var(--success);">Rp 0</div>
          </div>
        </div>
      </div>

      <!-- Kontrol Pagu RKA Real-time (Tergabung di Bagian 2) -->
      <div id="budgetGuardBox" style="display:none; margin-top:12px; padding-top:12px; border-top:1px dashed var(--border);">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; font-size:0.82rem;">
          <div>
            <strong><i class="bi bi-shield-check" style="color:var(--accent);"></i> Kontrol Pagu RKA:</strong>
            Pagu <strong id="bgPagu">Rp 0</strong>
            &bull; Realisasi Sebelumnya <strong id="bgUsed">Rp 0</strong>
            &bull; Sisa Pagu Tersedia: <strong id="bgSisa" style="color:var(--success);">Rp 0</strong>
          </div>
          <div id="bgStatusBadge" class="badge badge-success">Aman dalam Pagu</div>
        </div>
        <div style="height:8px; background:var(--surface); border-radius:99px; overflow:hidden; border:1px solid var(--border); margin-top:8px;">
          <div id="bgBar" style="height:100%; width:0%; background:var(--success); transition:width .2s ease;"></div>
        </div>
        <!-- Peringatan Jelas Saat Usulan Melebihi Sisa Pagu -->
        <div id="overBudgetAlert" style="display:none; margin-top:10px; padding:10px 14px; border-radius:var(--radius-sm); background:#fef2f2; border:1px solid #fecaca; color:#991b1b; font-size:0.82rem; line-height:1.45;">
          <div style="font-weight:700; display:flex; align-items:center; gap:6px; margin-bottom:2px;">
            <i class="bi bi-exclamation-octagon-fill"></i> Peringatan: Usulan Melebihi Sisa Pagu Anggaran!
          </div>
          <div id="overBudgetAlertText"></div>
        </div>
      </div>
    </div>

    <!-- Banner Peringatan Pegawai Melewati BUP (Terkunci Otomatis) -->
    <div id="bupWarningBanner" style="display:none; margin-bottom:14px; padding:11px 14px; border-radius:var(--radius-sm); background:#fef2f2; border:1px solid #fecaca; color:#991b1b; font-size:0.82rem; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
      <div>
        <i class="bi bi-person-x-fill"></i>
        <strong>Perhatian BUP:</strong> Terdapat <strong id="bupBannerCount">0</strong> pegawai aktif yang telah memasuki/melewati Batas Usia Pensiun (TMT BUP) untuk periode ini dan <strong>dikunci otomatis</strong>.
      </div>
      <button type="button" class="btn btn-sm" style="background:#dc2626; color:#fff; border:none;" onclick="document.getElementById('bupBlockedModal').classList.add('show')">
        <i class="bi bi-list-ul"></i> Lihat Daftar Pegawai BUP (<span id="bupBannerBtnCount">0</span>)
      </button>
    </div>

    <div class="table-responsive" style="max-height:540px; overflow-y:auto;">
      <table class="table" id="empTable">
        <thead style="position:sticky; top:0; z-index:5;">
          <tr>
            <th style="width:42px;" class="text-center"><input type="checkbox" id="masterCheck"></th>
            <th>Nama Pegawai, NIP & Rekening</th>
            <th class="text-right" style="width:125px;">Gaji Pokok</th>
            <th class="text-right" style="width:105px;">Pajak</th>
            <th class="text-right" style="width:105px;">IWP/BPJS</th>
            <th class="text-right" style="width:105px;">Potongan</th>
            <th class="text-right" style="width:135px;">Bersih</th>
            <th style="width:155px;">Ket / Status</th>
          </tr>
        </thead>
        <tbody id="empTbody"></tbody>
      </table>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-top:18px; padding-top:16px; border-top:1px solid var(--border);">
      <div>
        <span style="font-size:0.85rem; color:var(--text-2);">Pegawai Dipilih: <strong id="sumCount">0</strong> orang</span>
        <span style="margin:0 10px; color:var(--border);">|</span>
        <span style="font-size:1rem; font-weight:800; color:var(--success);">Total Pencairan: <span id="sumTotal">Rp 0</span></span>
      </div>
      <button type="submit" class="btn btn-primary" id="btnSubmit">
        <i class="bi bi-check2-circle"></i> Simpan & Proses Pembayaran Gaji
      </button>
    </div>
  </div>
</form>

<!-- Pop-Out Peringatan Usulan Melebihi Anggaran / Sisa Pagu -->
<div class="modal-backdrop" id="overBudgetModal">
  <div class="modal-box" style="max-width:480px;">
    <div class="modal-header" style="background:#fef2f2; border-bottom:1px solid #fecaca; color:#991b1b;">
      <span style="display:flex; align-items:center; gap:8px; font-weight:700;">
        <i class="bi bi-exclamation-octagon-fill" style="font-size:1.1rem;"></i> Data Tidak Dapat Disimpan
      </span>
      <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('overBudgetModal').classList.remove('show')">✕</button>
    </div>
    <div class="modal-body">
      <div style="font-size:0.88rem; color:var(--text); line-height:1.5; margin-bottom:14px;">
        Data pembayaran gaji <strong>tidak dapat disimpan</strong> dikarenakan total usulan pencairan <strong>melebihi anggaran (sisa pagu RKA) yang tersedia</strong>.
      </div>
      <div style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:12px 14px; font-size:0.83rem; display:grid; gap:6px;">
        <div style="display:flex; justify-content:space-between; gap:10px;">
          <span style="color:var(--text-3);">Pagu RKA Sub-Kegiatan</span>
          <strong id="obmPagu">Rp 0</strong>
        </div>
        <div style="display:flex; justify-content:space-between; gap:10px;">
          <span style="color:var(--text-3);">Realisasi Sebelumnya</span>
          <strong id="obmUsed">Rp 0</strong>
        </div>
        <div style="display:flex; justify-content:space-between; gap:10px;">
          <span style="color:var(--text-3);">Sisa Pagu Tersedia</span>
          <strong id="obmSisa" style="color:var(--success);">Rp 0</strong>
        </div>
        <div style="display:flex; justify-content:space-between; gap:10px; padding-top:6px; border-top:1px dashed var(--border);">
          <span style="color:var(--text-3);">Total Usulan (<span id="obmCount">0</span> pegawai)</span>
          <strong id="obmUsulan" style="color:var(--text);">Rp 0</strong>
        </div>
        <div style="display:flex; justify-content:space-between; gap:10px;">
          <span style="color:#991b1b; font-weight:700;">Kekurangan / Melebihi Pagu</span>
          <strong id="obmDefisit" style="color:#dc2626;">Rp 0</strong>
        </div>
      </div>
      <div style="font-size:0.78rem; color:var(--text-3); margin-top:12px; line-height:1.45;">
        Silakan kurangi jumlah pegawai yang dicentang sesuai sisa pagu yang tersedia, atau lakukan penyesuaian Pagu RKA terlebih dahulu melalui menu <strong>Master RKA</strong>.
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-primary" onclick="document.getElementById('overBudgetModal').classList.remove('show')">
        <i class="bi bi-check2"></i> Mengerti, Sesuaikan Pilihan
      </button>
    </div>
  </div>
</div>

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
        Sebanyak <strong id="bupModalCount" style="color:#dc2626;">0</strong> pegawai berikut telah memasuki/melewati <strong>Batas Usia Pensiun (BUP)</strong> pada periode gaji yang dipilih, sehingga <strong>diblokir otomatis</strong> dan tidak dapat dicentang untuk mencegah kelebihan bayar (TGR).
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
        Segera tetapkan status <strong>Pensiun/BUP</strong> &amp; unggah SK melalui menu <strong>Riwayat Mutasi &amp; BUP</strong>, atau sesuaikan angka <strong>Usia BUP</strong> di menu Edit Pegawai apabila pegawai termasuk jabatan fungsional (misal 60 tahun).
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
  var rkaEl     = document.getElementById('f_rka');
  var monthEl   = document.getElementById('f_month');
  var yearEl    = document.getElementById('f_year');
  var tbody     = document.getElementById('empTbody');
  var empCard   = document.getElementById('empCard');
  var dupBox    = document.getElementById('dupAlert');
  var bgBox     = document.getElementById('budgetGuardBox');
  var curBudget = { pagu: 0, realisasi: 0, sisa: 0 };
  var guardMode = 'hard';
  var lastGrand = 0;
  var lastCount = 0;

  function fmtIDR(n) {
    return 'Rp ' + Math.round(n || 0).toLocaleString('id-ID');
  }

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

  function updateBudgetIndicator(grand) {
    var alertBox  = document.getElementById('overBudgetAlert');
    var alertText = document.getElementById('overBudgetAlertText');
    if (!curBudget || curBudget.pagu <= 0) {
      document.getElementById('bgStatusBadge').className = 'badge badge-info';
      document.getElementById('bgStatusBadge').textContent = 'Pagu RKA Rp 0 (Belum Diatur)';
      document.getElementById('bgBar').style.width = '0%';
      if (alertBox) alertBox.style.display = 'none';
      return;
    }

    var projected = curBudget.realisasi + grand;
    var pct = Math.min(100, Math.round((projected / curBudget.pagu) * 100));
    var over = grand > curBudget.sisa;
    var bar = document.getElementById('bgBar');
    var badge = document.getElementById('bgStatusBadge');

    bar.style.width = pct + '%';
    if (over) {
      var defisit = grand - Math.max(0, curBudget.sisa);
      bar.style.background = 'var(--error)';
      badge.className = 'badge badge-danger';
      badge.textContent = 'Melebihi Sisa Pagu (' + fmtIDR(defisit) + ')!';
      if (alertBox && alertText) {
        alertBox.style.display = 'block';
        alertText.innerHTML = 'Total usulan <strong>' + fmtIDR(grand) + '</strong> melebihi sisa pagu tersedia <strong>' + fmtIDR(Math.max(0, curBudget.sisa)) + '</strong> sebesar <strong>' + fmtIDR(defisit) + '</strong>. ' +
          (guardMode === 'hard'
            ? 'Data <strong>tidak dapat disimpan</strong> sebelum pilihan pegawai disesuaikan atau Pagu RKA ditambah.'
            : 'Harap periksa kembali alokasi anggaran sebelum melanjutkan.');
      }
    } else {
      bar.style.background = pct > 85 ? 'var(--warning)' : 'var(--success)';
      badge.className = pct > 85 ? 'badge badge-warning' : 'badge badge-success';
      badge.textContent = 'Proyeksi Serapan: ' + pct + '% (Sisa Setelah Ini: ' + fmtIDR(curBudget.sisa - grand) + ')';
      if (alertBox) alertBox.style.display = 'none';
    }
  }

  function recalcAll() {
    var count = 0;
    var avail = 0;
    var grandBruto = 0;
    var grand = 0;
    tbody.querySelectorAll('tr.emp-row').forEach(function (tr) {
      var cb    = tr.querySelector('.emp-cb');
      var net   = parseFloat(tr.getAttribute('data-net') || '0') || 0;
      var bruto = parseFloat(tr.getAttribute('data-bruto') || '0') || 0;
      if (cb && !cb.disabled) {
        avail++;
        if (cb.checked) {
          count++;
          grandBruto += bruto;
          grand += net;
        }
      }
    });
    var cntStr = count.toLocaleString('id-ID');
    var avlStr = avail.toLocaleString('id-ID');
    var netStr = fmtIDR(grand);
    var brtStr = fmtIDR(grandBruto);

    document.getElementById('sumCount').textContent = cntStr;
    document.getElementById('sumTotal').textContent = netStr;
    var topCnt = document.getElementById('topSumCount');
    var topAvl = document.getElementById('topTotalAvail');
    var topBrt = document.getElementById('topSumBruto');
    var topNet = document.getElementById('topSumTotal');
    if (topCnt) topCnt.textContent = cntStr;
    if (topAvl) topAvl.textContent = avlStr;
    if (topBrt) topBrt.textContent = brtStr;
    if (topNet) topNet.textContent = netStr;

    lastGrand = grand;
    lastCount = count;
    updateBudgetIndicator(grand);
  }

  function loadEmployees() {
    var rkaId = rkaEl.value;
    var month = monthEl.value;
    var year  = yearEl.value;
    dupBox.style.display = 'none';
    if (!rkaId) {
      empCard.style.display = 'none';
      bgBox.style.display = 'none';
      return;
    }

    tbody.innerHTML = '<tr><td colspan="8" class="text-center" style="padding:24px;">Memuat data pegawai aktif & pagu RKA...</td></tr>';
    empCard.style.display = 'block';

    var url = '<?= site_url('payment/employees-for-rka') ?>?rka_id=' + encodeURIComponent(rkaId) + '&month=' + encodeURIComponent(month) + '&year=' + encodeURIComponent(year);
    fetch(url, { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res.success) {
          empCard.style.display = 'none';
          bgBox.style.display = 'none';
          if (res.duplicateId) {
            document.getElementById('dupMsg').textContent = res.message;
            document.getElementById('dupLink').href = '<?= site_url('payment/detail/') ?>' + res.duplicateId;
            dupBox.style.display = 'flex';
          } else {
            alert(res.message || 'Gagal memuat data pegawai.');
          }
          return;
        }

        curBudget = res.budget || { pagu: 0, realisasi: 0, sisa: 0 };
        guardMode = res.guardMode || 'hard';
        bgBox.style.display = 'block';
        document.getElementById('bgPagu').textContent = fmtIDR(curBudget.pagu);
        document.getElementById('bgUsed').textContent = fmtIDR(curBudget.realisasi);
        document.getElementById('bgSisa').textContent = fmtIDR(curBudget.sisa);

        if (res.employees && res.employees.length > 0) {
          var firstEmp = res.employees.find(function (x) { return !x.paid_in && !x.bup_blocked; }) || res.employees[0];
          var pen = document.getElementById('f_penerima');
          var jab = document.getElementById('f_jab_penerima');
          if (!pen.value && firstEmp.nama) pen.value = firstEmp.nama;
          if (!jab.value && firstEmp.jabatan) jab.value = firstEmp.jabatan;
        }

        document.getElementById('rkaSubInfo').textContent =
          res.rka.nama_skpd + ' — Pagu RKA: ' + fmtIDR(res.rka.pagu_anggaran) +
          (res.hasPrevGroup ? ' (Otomatis mencentang kelompok pegawai bulan sebelumnya)' : '');

        var html = '';
        var bupList = [];
        res.employees.forEach(function (e) {
          var isBup    = !!e.bup_blocked;
          if (isBup) bupList.push(e);
          var disabled = (e.paid_in || isBup) ? 'disabled' : '';
          var checked  = (!e.paid_in && !isBup && e.preselected) ? 'checked' : '';
          var rowStyle = isBup
            ? 'background:#fef2f2; opacity:0.84;'
            : (e.paid_in ? 'opacity:0.55; background:var(--field);' : '');
          var rekInfo  = e.no_rekening ? (' · Rek: ' + e.no_rekening) : ' · <span style="color:var(--warning);">Rek belum diisi</span>';
          var statusCell = isBup
            ? '<button type="button" class="badge badge-danger" style="border:0; cursor:pointer; font-size:0.71rem;" onclick="document.getElementById(\'bupBlockedModal\').classList.add(\'show\')" title="Klik untuk melihat daftar pegawai BUP"><i class="bi bi-person-x-fill"></i> Terkunci BUP (TMT ' + escHtml(e.tmt_bup_indo || '-') + ')</button>'
            : (e.paid_in
                ? '<span class="badge badge-warning" title="' + e.paid_in.replace(/"/g, '&quot;') + '">Sudah dibayar di RKA lain</span>'
                : '<input type="text" name="emp_notes[' + e.id + ']" class="form-control" style="padding:5px 8px; font-size:0.78rem;" placeholder="Catatan...">');

          var sdBadge  = (e.sumber_dana === 'BLUD')
            ? ' <span class="badge" style="background:#7c3aed15; color:#7c3aed; border:1px solid #7c3aed30; font-size:0.62rem;">BLUD</span>'
            : ' <span class="badge" style="background:#2563eb12; color:#2563eb; border:1px solid #2563eb25; font-size:0.62rem;">APBD</span>';

          var rowBruto = (parseFloat(e.gapok) || 0) + (parseFloat(e.tunjangan) || 0);
          html += '<tr class="emp-row" data-bruto="' + rowBruto + '" data-net="' + (e.total || 0) + '" style="' + rowStyle + '" data-search="' + (e.nama + ' ' + e.nip + ' ' + (e.jabatan || '') + ' ' + (e.sumber_dana || 'APBD')).toLowerCase().replace(/"/g, '') + '">' +
            '<td class="text-center"><input type="checkbox" class="emp-cb" name="emp_ids[]" value="' + e.id + '" ' + disabled + ' ' + checked + '></td>' +
            '<td><div style="font-weight:700; font-size:0.82rem;">' + e.nama + sdBadge + '</div><div style="font-size:0.74rem; color:var(--text-3);">' + e.nip + (e.golru ? ' · Gol ' + e.golru : '') + rekInfo + '</div></td>' +
            '<td class="text-right" style="font-weight:600; white-space:nowrap;">' + fmtIDR(e.gapok) + '</td>' +
            '<td class="text-right" style="color:var(--error); white-space:nowrap;">' + fmtIDR(e.pajak) + '</td>' +
            '<td class="text-right" style="color:var(--error); white-space:nowrap;">' + fmtIDR(e.iwp) + '</td>' +
            '<td class="text-right" style="color:var(--error); white-space:nowrap;">' + fmtIDR(e.potongan) + '</td>' +
            '<td class="text-right row-net" style="font-weight:700; color:var(--success); white-space:nowrap;">' + fmtIDR(e.total) + '</td>' +
            '<td>' + statusCell + '</td>' +
          '</tr>';
        });

        tbody.innerHTML = html || '<tr><td colspan="8" class="text-center" style="padding:24px;">Tidak ada pegawai aktif pada SKPD ini.</td></tr>';
        tbody.querySelectorAll('.emp-cb').forEach(function (cb) {
          cb.addEventListener('change', recalcAll);
        });
        recalcAll();
        renderBupBlockedModal(bupList);
      });
  }

  rkaEl.addEventListener('change', loadEmployees);
  if (monthEl && monthEl.tagName === 'SELECT') {
    monthEl.addEventListener('change', loadEmployees);
  }

  document.getElementById('btnCheckAll').addEventListener('click', function () {
    tbody.querySelectorAll('tr.emp-row').forEach(function (tr) {
      if (tr.style.display === 'none') return;
      var cb = tr.querySelector('.emp-cb');
      if (cb && !cb.disabled) cb.checked = true;
    });
    recalcAll();
  });

  document.getElementById('btnUncheckAll').addEventListener('click', function () {
    tbody.querySelectorAll('.emp-cb').forEach(function (cb) { cb.checked = false; });
    recalcAll();
  });

  document.getElementById('masterCheck').addEventListener('change', function () {
    var checked = this.checked;
    tbody.querySelectorAll('tr.emp-row').forEach(function (tr) {
      if (tr.style.display === 'none') return;
      var cb = tr.querySelector('.emp-cb');
      if (cb && !cb.disabled) cb.checked = checked;
    });
    recalcAll();
  });

  document.getElementById('empSearch').addEventListener('input', function () {
    var q = this.value.trim().toLowerCase();
    tbody.querySelectorAll('tr.emp-row').forEach(function (tr) {
      tr.style.display = (!q || tr.getAttribute('data-search').indexOf(q) !== -1) ? '' : 'none';
    });
  });

  // Pop-out blokir saat tombol Simpan diklik ketika usulan melebihi sisa pagu anggaran + kompresi payload ke JSON
  var payForm = document.getElementById('paymentForm');
  if (payForm) {
    payForm.addEventListener('submit', function (e) {
      if (curBudget && curBudget.pagu > 0 && lastGrand > curBudget.sisa && guardMode === 'hard') {
        e.preventDefault();
        var sisaAman = Math.max(0, curBudget.sisa);
        var defisit  = lastGrand - sisaAman;
        document.getElementById('obmPagu').textContent    = fmtIDR(curBudget.pagu);
        document.getElementById('obmUsed').textContent    = fmtIDR(curBudget.realisasi);
        document.getElementById('obmSisa').textContent    = fmtIDR(sisaAman);
        document.getElementById('obmCount').textContent   = lastCount.toLocaleString('id-ID');
        document.getElementById('obmUsulan').textContent  = fmtIDR(lastGrand);
        document.getElementById('obmDefisit').textContent = fmtIDR(defisit);
        document.getElementById('overBudgetModal').classList.add('show');
        return;
      }

      var empIds = [];
      var empNotes = {};
      tbody.querySelectorAll('tr.emp-row').forEach(function (tr) {
        var cb = tr.querySelector('.emp-cb');
        if (cb && !cb.disabled && cb.checked) {
          var eid = parseInt(cb.value, 10);
          if (!isNaN(eid) && eid > 0) {
            empIds.push(eid);
            var noteInput = tr.querySelector('input[name^="emp_notes["]');
            if (noteInput) {
              var noteVal = noteInput.value.trim();
              if (noteVal !== '') {
                empNotes[eid] = noteVal;
              }
            }
          }
        }
      });

      if (empIds.length === 0) {
        e.preventDefault();
        alert('Pilih minimal 1 pegawai penerima gaji.');
        return;
      }

      var payloadEl = document.getElementById('f_payload_json');
      if (payloadEl) {
        payloadEl.value = JSON.stringify({ emp_ids: empIds, emp_notes: empNotes });
        tbody.querySelectorAll('input[name^="emp_ids"], input[name^="emp_notes"]').forEach(function (el) {
          el.disabled = true;
        });
      }

      var submitBtn = document.getElementById('btnSubmit');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Menyimpan ' + empIds.length.toLocaleString('id-ID') + ' pegawai...';
      }
    });
  }
})();
</script>
<?= $this->endSection() ?>
