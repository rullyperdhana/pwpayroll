<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
  .skpd-tree-parent {
    cursor: pointer;
    background: var(--field);
    transition: background 0.15s ease;
  }
  .skpd-tree-parent:hover {
    background: rgba(105, 108, 255, 0.06);
  }
  .skpd-tree-parent.is-open {
    background: rgba(105, 108, 255, 0.09);
  }
  .skpd-tree-parent .tree-chevron {
    display: inline-block;
    transition: transform 0.18s ease;
    color: var(--accent);
    font-size: 0.85rem;
  }
  .skpd-tree-parent.is-open .tree-chevron {
    transform: rotate(90deg);
  }
  .skpd-tree-child {
    background: var(--surface);
  }
  .skpd-tree-child td:first-child {
    border-left: 3px solid var(--accent);
  }
  .skpd-tree-connector {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    color: var(--text-3);
    font-size: 0.85rem;
    margin-right: 4px;
    user-select: none;
  }
  .mini-pill-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 6px;
  }
  .mini-pill {
    font-size: 0.69rem;
    padding: 2px 8px;
    border-radius: 999px;
    font-weight: 600;
    border: 1px solid transparent;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    line-height: 1.35;
    transition: transform 0.12s ease, box-shadow 0.12s ease;
  }
  .mini-pill:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
  }
  .mini-pill.mp-sp2d {
    background: rgba(79, 70, 229, 0.12);
    color: #4f46e5;
    border-color: rgba(79, 70, 229, 0.35);
  }
  .mini-pill.mp-sesuai {
    background: rgba(21, 128, 61, 0.12);
    color: #15803d;
    border-color: rgba(21, 128, 61, 0.35);
  }
  .mini-pill.mp-revisi {
    background: rgba(185, 28, 28, 0.12);
    color: #b91c1c;
    border-color: rgba(185, 28, 28, 0.35);
  }
  .mini-pill.mp-diterima {
    background: rgba(3, 105, 161, 0.12);
    color: #0369a1;
    border-color: rgba(3, 105, 161, 0.35);
  }
  .mini-pill.mp-belum {
    background: var(--surface);
    color: var(--text-2);
    border-color: var(--border);
  }
  .tree-progress-track {
    width: 100%;
    max-width: 190px;
    height: 6px;
    background: var(--border);
    border-radius: 999px;
    overflow: hidden;
    margin: 4px 0;
  }
  .tree-progress-fill {
    height: 100%;
    background: var(--success);
    border-radius: 999px;
    transition: width 0.2s ease;
  }

  /* Mobile-first enhancements for /verifikasi-sp2d */
  .verif-filter-toggle {
    display: none;
    width: 100%;
    justify-content: space-between;
    align-items: center;
    background: none;
    border: none;
    padding: 2px 0;
    color: var(--text);
    font-weight: 700;
    font-size: 0.88rem;
    cursor: pointer;
  }
  #verifMobileView {
    display: none;
  }
  .m-quick-bar {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 12px;
  }
  .m-quick-actions {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 6px;
  }
  .m-skpd-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 12px;
    margin-bottom: 10px;
    overflow: hidden;
  }
  .m-skpd-head {
    padding: 12px 14px;
    cursor: pointer;
    background: var(--field);
    user-select: none;
  }
  .m-skpd-head .tree-chevron {
    display: inline-block;
    transition: transform 0.18s ease;
    color: var(--accent);
    font-size: 0.9rem;
  }
  .m-skpd-card.is-open .m-skpd-head .tree-chevron {
    transform: rotate(90deg);
  }
  .m-skpd-body {
    display: none;
    padding: 10px 12px 12px;
    border-top: 1px solid var(--border);
    background: var(--surface);
  }
  .m-skpd-card.is-open .m-skpd-body {
    display: block;
  }
  .m-child-card {
    border: 1px solid var(--border);
    border-left: 3px solid var(--accent);
    border-radius: 10px;
    padding: 10px 12px;
    margin-bottom: 8px;
    background: var(--surface);
  }
  .m-child-card:last-child {
    margin-bottom: 0;
  }
  .m-compare-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin: 8px 0;
  }
  .m-compare-box {
    background: var(--field);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 8px 9px;
    min-width: 0;
  }

  @media (max-width: 768px) {
    .verif-cat-strip {
      flex-wrap: nowrap !important;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      padding-bottom: 4px;
      scrollbar-width: none;
    }
    .verif-cat-strip::-webkit-scrollbar {
      display: none;
    }
    .verif-cat-strip > a {
      flex: 0 0 auto;
      white-space: nowrap;
    }
    .verif-filter-toggle {
      display: flex;
    }
    .verif-filter-body {
      margin-top: 10px;
      padding-top: 10px;
      border-top: 1px solid var(--border);
    }
    .verif-filter-body.is-collapsed {
      display: none;
    }
    #verifTreeView,
    #verifFlatView,
    #verifDesktopControls {
      display: none !important;
    }
    #verifMobileView {
      display: block;
    }
    .m-skpd-head .mini-pill {
      min-height: 30px;
      padding: 4px 10px;
      font-size: 0.72rem;
    }
  }

  @media (max-width: 640px) {
    .verif-header-actions {
      display: grid !important;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 6px !important;
      width: 100%;
    }
    .verif-header-actions .btn {
      width: 100%;
      font-size: 0.76rem;
      padding: 7px 8px;
      justify-content: center;
    }
    .verif-kpi-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 8px !important;
    }
    .verif-kpi-grid .card {
      padding: 10px 12px !important;
    }
    .verif-kpi-grid .verif-kpi-val {
      font-size: 1.28rem !important;
    }
    .m-compare-grid {
      grid-template-columns: 1fr;
    }
    #verifikasiModal,
    #importBaselineModal,
    #baselineManualModal {
      padding: 6px;
    }
    #verifikasiModal .modal-box,
    #importBaselineModal .modal-box,
    #baselineManualModal .modal-box {
      width: 100%;
      max-width: 100% !important;
      max-height: 94dvh;
      border-radius: 12px;
    }
    #verifikasiModal .modal-body,
    #importBaselineModal .modal-body,
    #baselineManualModal .modal-body {
      max-height: calc(94dvh - 118px) !important;
      padding: 12px;
    }
    #verifikasiModal input.form-control,
    #verifikasiModal select.form-select,
    #verifikasiModal textarea.form-control,
    #importBaselineModal input.form-control,
    #importBaselineModal select.form-select,
    #baselineManualModal input.form-control,
    #baselineManualModal select.form-select {
      font-size: 16px;
    }
    #verifikasiModal input[type="checkbox"] {
      width: 20px;
      height: 20px;
      flex-shrink: 0;
    }
    .verif-match-table thead {
      display: none;
    }
    .verif-match-table,
    .verif-match-table tbody {
      display: block;
      width: 100%;
    }
    .verif-match-table tr {
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 4px 8px;
      padding: 10px;
      border: 1px solid var(--border);
      border-radius: 8px;
      margin-bottom: 8px;
      background: var(--field);
    }
    .verif-match-table td {
      display: block;
      border: none !important;
      padding: 2px 0 !important;
      background: transparent !important;
    }
    .verif-match-table td:nth-child(1) {
      grid-column: 1;
      align-self: center;
    }
    .verif-match-table td:nth-child(2) {
      grid-column: 2;
      text-align: right;
      align-self: center;
      font-size: 0.84rem;
    }
    .verif-match-table td:nth-child(3) {
      grid-column: 1 / -1;
      margin-top: 2px;
    }
    .verif-match-table td:nth-child(4) {
      grid-column: 1 / -1;
      text-align: left !important;
    }
  }
</style>
<?php
  $queryParams = array_filter([
      'kategori' => $filterKategori ?? '',
      'type'     => $filterType ?? '',
      'month'    => $filterMonth ?? '',
      'skpd_id'  => $filterSkpd ?? '',
      'status'   => $filterStatus ?? '',
      'q'        => $search ?? '',
  ], static fn ($v) => $v !== '' && $v !== null);
  $qs       = http_build_query($queryParams);
  $qsSuffix = $qs !== '' ? '?' . $qs : '';
  $curKat   = (string) ($filterKategori ?? '');
  $katSuffix = $curKat !== '' ? '&kategori=' . urlencode($curKat) : '';
  $activeFilterCount = count($queryParams);
?>

<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-clipboard2-check-fill" style="color:var(--accent);"></i> Verifikasi &amp; Monitoring Berkas SP2D (TA <?= (int) $activeYear ?>)</h1>
    <p class="page-desc">Monitoring berkas usulan &amp; pencocokan 5 kolom Rekap SPM (Gaji &amp; TPP) untuk PPPK-PW, PNS, PPPK Penuh, KD/WKD, TPP PNS &amp; TPP PPPK</p>
  </div>
  <div class="verif-header-actions" style="display:flex; gap:8px; flex-wrap:wrap;">
    <?php if (! empty($isAdminBaseline)): ?>
      <a href="<?= site_url('verifikasi-sp2d/template') ?>" class="btn btn-secondary" title="Unduh Template Excel Gaji (PNS / PPPK / KD_WKD)">
        <i class="bi bi-file-earmark-excel"></i> Template Gaji
      </a>
      <a href="<?= site_url('verifikasi-sp2d/template-tpp') ?>" class="btn btn-secondary" style="border-color:#8b5cf6; color:#7c3aed;" title="Unduh Template Excel TPP (TPP_PNS &amp; TPP_PPPK)">
        <i class="bi bi-file-earmark-excel"></i> Template TPP
      </a>
      <button type="button" class="btn btn-primary" onclick="document.getElementById('importBaselineModal').classList.add('show')">
        <i class="bi bi-cloud-upload"></i> Upload Nilai Dasar
      </button>
      <button type="button" class="btn btn-secondary" style="border-color:var(--accent); color:var(--accent);" onclick="openBaselineModal(null)">
        <i class="bi bi-plus-circle"></i> Input Satuan
      </button>
    <?php endif; ?>
    <?php if ($canAction('export', 'verifikasi-sp2d')): ?>
    <a href="<?= site_url('verifikasi-sp2d/print' . $qsSuffix) ?>" target="_blank" class="btn btn-secondary">
      <i class="bi bi-printer"></i> Cetak Rekap A4
    </a>
    <a href="<?= site_url('verifikasi-sp2d/export' . $qsSuffix) ?>" class="btn btn-success">
      <i class="bi bi-file-earmark-spreadsheet"></i> Ekspor CSV
    </a>
    <?php endif; ?>
  </div>
</div>

<!-- Tab / Pill Kategori Belanja Pegawai -->
<div class="verif-cat-strip" style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px;">
  <a href="<?= site_url('verifikasi-sp2d') ?>" class="btn btn-sm <?= $curKat === '' ? 'btn-primary' : 'btn-secondary' ?>">
    <i class="bi bi-layers"></i> Semua Kategori
  </a>
  <?php foreach ($kategoriLabels as $kKey => $kLbl): ?>
    <a href="<?= site_url('verifikasi-sp2d?kategori=' . urlencode($kKey)) ?>" class="btn btn-sm <?= $curKat === $kKey ? 'btn-primary' : 'btn-secondary' ?>">
      <?= esc($kLbl) ?>
    </a>
  <?php endforeach; ?>
</div>

<!-- Dashboard KPI Monitoring Berkas Usulan SP2D -->
<div class="verif-kpi-grid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(175px, 1fr)); gap:12px; margin-bottom:18px;">
  <a href="<?= site_url('verifikasi-sp2d' . ($curKat !== '' ? '?kategori=' . urlencode($curKat) : '')) ?>" class="card" style="margin-bottom:0; padding:14px 16px; text-decoration:none; color:inherit; border-left:4px solid var(--accent);">
    <div style="font-size:0.73rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">Total Usulan Masuk</div>
    <div class="verif-kpi-val" style="font-size:1.55rem; font-weight:800; color:var(--accent); margin-top:2px;"><?= number_format((int) ($kpi['total_usulan'] ?? 0), 0, ',', '.') ?></div>
    <div style="font-size:0.74rem; color:var(--text-3); margin-top:2px;">Acuan Netto: <?= rupiah((float) ($kpi['total_nilai_sistem'] ?? 0)) ?></div>
  </a>

  <a href="<?= site_url('verifikasi-sp2d?status=belum_dicek' . $katSuffix) ?>" class="card" style="margin-bottom:0; padding:14px 16px; text-decoration:none; color:inherit; border-left:4px solid #64748b;">
    <div style="font-size:0.73rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">Belum Dicek</div>
    <div class="verif-kpi-val" style="font-size:1.55rem; font-weight:800; color:var(--text); margin-top:2px;"><?= number_format((int) ($kpi['belum_dicek'] ?? 0), 0, ',', '.') ?></div>
    <div style="font-size:0.74rem; color:var(--text-3); margin-top:2px;">Menunggu input Rekap SPM</div>
  </a>

  <a href="<?= site_url('verifikasi-sp2d?status=berkas_diterima' . $katSuffix) ?>" class="card" style="margin-bottom:0; padding:14px 16px; text-decoration:none; color:inherit; border-left:4px solid #0284c7;">
    <div style="font-size:0.73rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">Dicetak &amp; Diterima</div>
    <div class="verif-kpi-val" style="font-size:1.55rem; font-weight:800; color:#0284c7; margin-top:2px;"><?= number_format((int) ($kpi['berkas_diterima'] ?? 0), 0, ',', '.') ?></div>
    <div style="font-size:0.74rem; color:var(--text-3); margin-top:2px;"><?= number_format((int) ($kpi['sudah_dicetak'] ?? 0), 0, ',', '.') ?> daftar sudah dicetak</div>
  </a>

  <a href="<?= site_url('verifikasi-sp2d?status=selisih' . $katSuffix) ?>" class="card" style="margin-bottom:0; padding:14px 16px; text-decoration:none; color:inherit; border-left:4px solid var(--error);">
    <div style="font-size:0.73rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">Perlu Revisi / Selisih</div>
    <div class="verif-kpi-val" style="font-size:1.55rem; font-weight:800; color:var(--error); margin-top:2px;"><?= number_format((int) ($kpi['revisi'] ?? 0), 0, ',', '.') ?></div>
    <div style="font-size:0.74rem; color:#dc2626; margin-top:2px;"><?= number_format((int) ($kpi['selisih_count'] ?? 0), 0, ',', '.') ?> selisih SPM vs acuan</div>
  </a>

  <a href="<?= site_url('verifikasi-sp2d?status=sesuai' . $katSuffix) ?>" class="card" style="margin-bottom:0; padding:14px 16px; text-decoration:none; color:inherit; border-left:4px solid var(--success);">
    <div style="font-size:0.73rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">Sesuai &amp; Layak SP2D</div>
    <div class="verif-kpi-val" style="font-size:1.55rem; font-weight:800; color:var(--success); margin-top:2px;"><?= number_format((int) ($kpi['sesuai'] ?? 0), 0, ',', '.') ?></div>
    <div style="font-size:0.74rem; color:var(--text-3); margin-top:2px;">Siap terbit / proses SP2D</div>
  </a>

  <a href="<?= site_url('verifikasi-sp2d?status=sp2d_terbit' . $katSuffix) ?>" class="card" style="margin-bottom:0; padding:14px 16px; text-decoration:none; color:inherit; border-left:4px solid #4f46e5;">
    <div style="font-size:0.73rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">SP2D Terbit</div>
    <div class="verif-kpi-val" style="font-size:1.55rem; font-weight:800; color:#4f46e5; margin-top:2px;"><?= number_format((int) ($kpi['sp2d_terbit'] ?? 0), 0, ',', '.') ?></div>
    <div style="font-size:0.74rem; color:var(--text-3); margin-top:2px;">Selesai SP2D</div>
  </a>
</div>

<!-- Filter Pencarian & Monitoring -->
<div class="card">
  <button type="button" id="verifFilterToggle" class="verif-filter-toggle" onclick="toggleMobileFilter()">
    <span>
      <i class="bi bi-funnel-fill" style="color:var(--accent);"></i> Filter Lanjutan
      <?php if ($activeFilterCount > 0): ?>
        <span class="badge badge-info" style="font-size:0.68rem; margin-left:4px;"><?= $activeFilterCount ?> aktif</span>
      <?php endif; ?>
    </span>
    <span id="verifFilterChevron" style="font-size:0.8rem; color:var(--text-3);">
      <?= $activeFilterCount > 0 ? '<i class="bi bi-chevron-up"></i> Tutup' : '<i class="bi bi-chevron-down"></i> Buka' ?>
    </span>
  </button>
  <form id="verifFilterBody" method="get" action="<?= site_url('verifikasi-sp2d') ?>" class="verif-filter-body <?= $activeFilterCount === 0 ? 'is-collapsed' : '' ?>" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(155px, 1fr)); gap:10px; align-items:end;">
    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label">Kategori</label>
      <select name="kategori" class="form-select">
        <option value="">Semua Kategori</option>
        <?php foreach ($kategoriLabels as $kKey => $kLbl): ?>
          <option value="<?= esc($kKey) ?>" <?= $curKat === $kKey ? 'selected' : '' ?>><?= esc($kLbl) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label">Jenis Gaji</label>
      <select name="type" class="form-select">
        <option value="">Semua Jenis</option>
        <?php foreach ($typeLabels as $tKey => $tLbl): ?>
          <option value="<?= esc($tKey) ?>" <?= ($filterType ?? '') === $tKey ? 'selected' : '' ?>><?= esc($tLbl) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label">Bulan</label>
      <select name="month" class="form-select">
        <option value="">Semua Bulan</option>
        <?php for ($m = 1; $m <= 12; $m++): ?>
          <option value="<?= $m ?>" <?= (int) ($filterMonth ?? 0) === $m ? 'selected' : '' ?>><?= bulan_indo($m) ?></option>
        <?php endfor; ?>
      </select>
    </div>

    <?php if (! empty($canFilterSkpd)): ?>
    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label">SKPD / Unit Kerja</label>
      <select name="skpd_id" class="form-select">
        <option value="">Semua SKPD</option>
        <?php foreach ($skpdList as $s): ?>
          <option value="<?= (int) $s['id_skpd'] ?>" <?= (int) ($filterSkpd ?? 0) === (int) $s['id_skpd'] ? 'selected' : '' ?>>
            <?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label">Status Verifikasi</label>
      <select name="status" class="form-select">
        <option value="">Semua Status</option>
        <?php foreach ($statusMeta as $sKey => $sInfo): ?>
          <option value="<?= esc($sKey) ?>" <?= ($filterStatus ?? '') === $sKey ? 'selected' : '' ?>><?= esc($sInfo['label']) ?></option>
        <?php endforeach; ?>
        <option value="dicetak" <?= ($filterStatus ?? '') === 'dicetak' ? 'selected' : '' ?>>Sudah Dicetak (Daftar Gaji)</option>
        <option value="selisih" <?= ($filterStatus ?? '') === 'selisih' ? 'selected' : '' ?>>Ada Selisih Rekap SPM vs Acuan</option>
      </select>
    </div>

    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label">Cari SKPD / SP2D</label>
      <input type="text" name="q" value="<?= esc($search ?? '') ?>" class="form-control" placeholder="Ketik kata kunci...">
    </div>

    <div style="display:flex; gap:6px;">
      <button type="submit" class="btn btn-primary" style="flex:1;"><i class="bi bi-funnel"></i> Filter</button>
      <a href="<?= site_url('verifikasi-sp2d') ?>" class="btn btn-secondary" title="Reset Filter"><i class="bi bi-arrow-clockwise"></i></a>
    </div>
  </form>
</div>

<?php
$catOrderMap = [
    'pns'        => 1,
    'pppk_penuh' => 2,
    'pppk_pw'    => 3,
    'kd_wkd'     => 4,
    'tpp_pns'    => 5,
    'tpp_pppk'   => 6,
];
$shortKatMap = [
    'pns'        => 'Gaji PNS',
    'pppk_penuh' => 'Gaji PPPK',
    'pppk_pw'    => 'PPPK-PW',
    'kd_wkd'     => 'KD & WKD',
    'tpp_pns'    => 'TPP PNS',
    'tpp_pppk'   => 'TPP PPPK',
];

$preparedRows = [];
$skpdGroups   = [];

foreach ($rows as $r) {
    $stInfo = $statusMeta[$r['status_verifikasi']] ?? $statusMeta['belum_dicek'];
    $katBadgeClass = match ($r['kategori']) {
        'pns'        => 'background:#0284c718; color:#0369a1; border:1px solid #0284c735;',
        'pppk_penuh' => 'background:#05966918; color:#047857; border:1px solid #05966935;',
        'kd_wkd'     => 'background:#d9770618; color:#b45309; border:1px solid #d9770635;',
        'tpp_pns'    => 'background:#7c3aed18; color:#6d28d9; border:1px solid #7c3aed35;',
        'tpp_pppk'   => 'background:#db277718; color:#be185d; border:1px solid #db277735;',
        default      => 'background:#696cff18; color:#4f46e5; border:1px solid #696cff35;',
    };
    $sdBadge = ($r['sumber_dana'] === 'BLUD')
        ? '<span class="badge" style="background:#7c3aed15; color:#7c3aed; border:1px solid #7c3aed30; font-size:0.62rem;">BLUD</span>'
        : '<span class="badge" style="background:#2563eb12; color:#2563eb; border:1px solid #2563eb25; font-size:0.62rem;">APBD</span>';

    $isTppRow    = ! empty($r['is_tpp']);
    $hasRekapSpm = ($r['usulan_employees'] !== null || $r['usulan_amount'] !== null || ($r['usulan_bruto'] ?? null) !== null || $r['usulan_iwp1'] !== null || $r['usulan_iwp8'] !== null || $r['usulan_pph'] !== null);
    $isSelisih   = $hasRekapSpm && empty($r['is_match_system']);

    $statusKey = (string) ($r['status_verifikasi'] ?? 'belum_dicek');
    if ($statusKey === 'sp2d_terbit') {
        $pillClass = 'mp-sp2d';
        $pillIcon  = 'bi-bank';
    } elseif ($statusKey === 'revisi' || $isSelisih) {
        $pillClass = 'mp-revisi';
        $pillIcon  = 'bi-exclamation-triangle-fill';
    } elseif ($statusKey === 'sesuai') {
        $pillClass = 'mp-sesuai';
        $pillIcon  = 'bi-check-circle-fill';
    } elseif ($statusKey === 'berkas_diterima') {
        $pillClass = 'mp-diterima';
        $pillIcon  = 'bi-inbox-fill';
    } else {
        $pillClass = 'mp-belum';
        $pillIcon  = 'bi-hourglass-split';
    }

    $modalPayload = [
        'kategori'            => $r['kategori'],
        'kategori_label'      => $r['kategori_label'],
        'is_tpp'              => $isTppRow ? 1 : 0,
        'is_external'         => $r['is_external'],
        'payment_type'        => $r['payment_type'],
        'payment_id'          => $r['payment_id'],
        'type_label'          => $r['type_label'],
        'nama_skpd'           => $r['nama_skpd'],
        'kode_sub_giat'       => $r['kode_sub_giat'],
        'nama_sub_giat'       => $r['nama_sub_giat'],
        'periode'             => ($r['month'] > 0 ? bulan_indo($r['month']) . ' ' : '') . $r['year'],
        'sys_employees'       => $r['sys_employees'],
        'sys_bruto'           => $r['sys_bruto'] ?? 0,
        'sys_iwp1'            => $r['sys_iwp1'],
        'sys_iwp8'            => $r['sys_iwp8'],
        'sys_pph'             => $r['sys_pph'],
        'sys_amount'          => $r['sys_amount'],
        'usulan_employees'    => $r['usulan_employees'],
        'usulan_bruto'        => $r['usulan_bruto'] ?? null,
        'usulan_iwp1'         => $r['usulan_iwp1'],
        'usulan_iwp8'         => $r['usulan_iwp8'],
        'usulan_pph'          => $r['usulan_pph'],
        'usulan_amount'       => $r['usulan_amount'],
        'chk_daftar_dicetak'  => $r['chk_daftar_dicetak'],
        'chk_rekap_kwitansi'  => $r['chk_rekap_kwitansi'],
        'chk_sptjm'           => $r['chk_sptjm'],
        'chk_rekening_valid'  => $r['chk_rekening_valid'],
        'chk_sesuai_sistem'   => $r['chk_sesuai_sistem'],
        'chk_berkas_diterima' => $r['chk_berkas_diterima'],
        'status_verifikasi'   => $r['status_verifikasi'],
        'tgl_terima_berkas'   => $r['tgl_terima_berkas'],
        'no_spp'              => $r['no_spp'],
        'no_spm'              => $r['no_spm'],
        'no_sp2d'             => $r['no_sp2d'],
        'tgl_sp2d'            => $r['tgl_sp2d'],
        'catatan'             => $r['catatan'],
    ];
    $baselinePayload = ! empty($r['is_external']) ? [
        'id'               => $r['verif_id'],
        'kategori'         => $r['kategori'],
        'jenis_gaji'       => $r['jenis_gaji'],
        'month'            => $r['month'],
        'skpd_id'          => $r['skpd_id'],
        'nama_unit_custom' => $r['nama_unit_custom'] ?? $r['nama_skpd'],
        'sys_employees'    => $r['sys_employees'],
        'sys_bruto'        => $r['sys_bruto'] ?? 0,
        'sys_iwp1'         => $r['sys_iwp1'],
        'sys_iwp8'         => $r['sys_iwp8'],
        'sys_pph'          => $r['sys_pph'],
        'sys_amount'       => $r['sys_amount'],
    ] : null;

    $item = [
        'row'             => $r,
        'stInfo'          => $stInfo,
        'katBadgeClass'   => $katBadgeClass,
        'sdBadge'         => $sdBadge,
        'isTppRow'        => $isTppRow,
        'hasRekapSpm'     => $hasRekapSpm,
        'isSelisih'       => $isSelisih,
        'pillClass'       => $pillClass,
        'pillIcon'        => $pillIcon,
        'shortKat'        => $shortKatMap[$r['kategori']] ?? $r['kategori_label'],
        'modalPayload'    => $modalPayload,
        'baselinePayload' => $baselinePayload,
    ];
    $preparedRows[] = $item;

    $gKey = ((int) ($r['skpd_id'] ?? 0) > 0)
        ? 'skpd_' . (int) $r['skpd_id']
        : 'custom_' . md5(mb_strtolower(trim((string) $r['nama_skpd'])));

    if (! isset($skpdGroups[$gKey])) {
        $skpdGroups[$gKey] = [
            'group_key'      => $gKey,
            'nama_skpd'      => (string) $r['nama_skpd'],
            'sumber_dana'    => (string) ($r['sumber_dana'] ?? 'APBD'),
            'sdBadge'        => $sdBadge,
            'total_netto'    => 0.0,
            'count_done'     => 0,
            'count_revisi'   => 0,
            'count_diterima' => 0,
            'count_belum'    => 0,
            'months_set'     => [],
            'items'          => [],
        ];
    }

    $skpdGroups[$gKey]['total_netto'] += (float) $r['sys_amount'];
    if (in_array($statusKey, ['sesuai', 'sp2d_terbit'], true)) {
        $skpdGroups[$gKey]['count_done']++;
    } elseif ($statusKey === 'revisi' || $isSelisih) {
        $skpdGroups[$gKey]['count_revisi']++;
    } elseif ($statusKey === 'berkas_diterima') {
        $skpdGroups[$gKey]['count_diterima']++;
    } else {
        $skpdGroups[$gKey]['count_belum']++;
    }

    if ((int) ($r['month'] ?? 0) > 0) {
        $skpdGroups[$gKey]['months_set'][(int) $r['month']] = true;
    }
    $skpdGroups[$gKey]['items'][] = $item;
}

uasort($skpdGroups, static fn (array $a, array $b): int => strnatcasecmp($a['nama_skpd'], $b['nama_skpd']));
foreach ($skpdGroups as &$grpRef) {
    usort($grpRef['items'], static function (array $a, array $b) use ($catOrderMap): int {
        $ordA = $catOrderMap[$a['row']['kategori']] ?? 99;
        $ordB = $catOrderMap[$b['row']['kategori']] ?? 99;
        if ($ordA !== $ordB) {
            return $ordA <=> $ordB;
        }
        $mA = (int) ($a['row']['month'] ?? 0);
        $mB = (int) ($b['row']['month'] ?? 0);
        if ($mA !== $mB) {
            return $mB <=> $mA;
        }
        return strcasecmp((string) $a['row']['type_label'], (string) $b['row']['type_label']);
    });
}
unset($grpRef);

$renderDetailCols = static function (array $it) use ($canEditVerif, $isAdminBaseline, $canAction): void {
    $r               = $it['row'];
    $stInfo          = $it['stInfo'];
    $isTppRow        = $it['isTppRow'];
    $hasRekapSpm     = $it['hasRekapSpm'];
    $modalPayload    = $it['modalPayload'];
    $baselinePayload = $it['baselinePayload'];
    $payModKey       = $r['payment_type'] === 'thr' ? 'thr' : ($r['payment_type'] === 'gaji13' ? 'gaji13' : ($r['payment_type'] === 'gaji_susulan' ? 'gaji-susulan' : 'payment'));
?>
            <td>
              <div><span class="badge badge-info" style="font-size:0.7rem;"><?= esc($r['type_label']) ?></span></div>
              <div style="font-size:0.76rem; font-weight:600; margin-top:3px;">
                <?= $r['month'] > 0 ? esc(bulan_indo($r['month'])) . ' ' : '' ?><?= (int) $r['year'] ?>
              </div>
              <?php if ($r['payment_date'] !== ''): ?>
                <div style="font-size:0.71rem; color:var(--text-3);">Tgl: <?= esc(tgl_indo($r['payment_date'])) ?></div>
              <?php endif; ?>
            </td>
            <td class="text-right" style="white-space:nowrap;">
              <div style="font-weight:700;"><?= rupiah((float) $r['sys_amount']) ?></div>
              <div style="font-size:0.73rem; color:var(--text-2); font-weight:600;">JUM.PEG: <?= number_format((int) $r['sys_employees'], 0, ',', '.') ?></div>
              <div style="font-size:0.69rem; color:var(--text-3);">
                <?php if ($isTppRow): ?>
                  Bruto: <?= number_format((float) ($r['sys_bruto'] ?? 0), 0, ',', '.') ?> · IWP 1%: <?= number_format((float) $r['sys_iwp1'], 0, ',', '.') ?> · PPH: <?= number_format((float) $r['sys_pph'], 0, ',', '.') ?>
                <?php else: ?>
                  1%: <?= number_format((float) $r['sys_iwp1'], 0, ',', '.') ?> · 8%: <?= number_format((float) $r['sys_iwp8'], 0, ',', '.') ?> · PPH: <?= number_format((float) $r['sys_pph'], 0, ',', '.') ?>
                <?php endif; ?>
              </div>
            </td>
            <td class="text-right" style="white-space:nowrap;">
              <?php if ($hasRekapSpm): ?>
                <div style="font-weight:700; color:<?= $r['is_match_system'] ? 'var(--success)' : 'var(--error)' ?>;">
                  <?= rupiah((float) ($r['usulan_amount'] ?? 0)) ?>
                </div>
                <div style="font-size:0.73rem; color:var(--text-2);">
                  JUM.PEG: <?= number_format((int) ($r['usulan_employees'] ?? 0), 0, ',', '.') ?>
                </div>
                <div style="font-size:0.69rem; color:var(--text-3);">
                  <?php if ($isTppRow): ?>
                    Bruto: <?= number_format((float) ($r['usulan_bruto'] ?? 0), 0, ',', '.') ?> · IWP 1%: <?= number_format((float) ($r['usulan_iwp1'] ?? 0), 0, ',', '.') ?> · PPH: <?= number_format((float) ($r['usulan_pph'] ?? 0), 0, ',', '.') ?>
                  <?php else: ?>
                    1%: <?= number_format((float) ($r['usulan_iwp1'] ?? 0), 0, ',', '.') ?> · 8%: <?= number_format((float) ($r['usulan_iwp8'] ?? 0), 0, ',', '.') ?> · PPH: <?= number_format((float) ($r['usulan_pph'] ?? 0), 0, ',', '.') ?>
                  <?php endif; ?>
                </div>
                <?php if ($r['is_match_system']): ?>
                  <span class="badge badge-success" style="font-size:0.66rem; margin-top:2px;"><i class="bi bi-check-circle-fill"></i> COCOK (5/5)</span>
                <?php else: ?>
                  <span class="badge badge-danger" style="font-size:0.66rem; margin-top:2px;"><i class="bi bi-exclamation-octagon-fill"></i> SELISIH</span>
                <?php endif; ?>
              <?php else: ?>
                <span style="font-size:0.75rem; color:var(--text-3); font-style:italic;">Belum diinput SPM</span>
              <?php endif; ?>
            </td>
            <td>
              <div style="display:flex; flex-direction:column; gap:3px; font-size:0.72rem;">
                <div>
                  <?php if ($r['chk_daftar_dicetak']): ?>
                    <span class="badge badge-success" style="font-size:0.66rem;"><i class="bi bi-printer-fill"></i> Sudah Dicetak</span>
                  <?php else: ?>
                    <span class="badge badge-secondary" style="font-size:0.66rem;">Belum Dicetak</span>
                  <?php endif; ?>
                  <?php if ($r['chk_berkas_diterima']): ?>
                    <span class="badge badge-info" style="font-size:0.66rem;"><i class="bi bi-inbox-fill"></i> Diterima</span>
                  <?php endif; ?>
                </div>
                <div style="color:var(--text-3);">
                  Kelengkapan: <strong><?= (int) $r['chk_done'] ?>/6</strong>
                  <?= $r['tgl_terima_berkas'] ? ' · Tgl ' . esc(tgl_indo($r['tgl_terima_berkas'])) : '' ?>
                </div>
              </div>
            </td>
            <td>
              <div>
                <span class="badge <?= esc($stInfo['badge']) ?>" style="font-size:0.7rem;">
                  <i class="bi <?= esc($stInfo['icon']) ?>"></i> <?= esc($stInfo['label']) ?>
                </span>
              </div>
              <?php if ($r['no_sp2d'] !== ''): ?>
                <div style="font-size:0.71rem; color:var(--text); margin-top:3px; font-weight:600;">
                  SP2D: <code><?= esc($r['no_sp2d']) ?></code>
                </div>
              <?php endif; ?>
              <?php if ($r['verified_by_name'] !== ''): ?>
                <div style="font-size:0.69rem; color:var(--text-3); margin-top:2px;">
                  Oleh: <?= esc($r['verified_by_name']) ?>
                </div>
              <?php endif; ?>
              <?php if ($r['catatan'] !== ''): ?>
                <div style="font-size:0.71rem; color:var(--text-2); margin-top:2px; max-width:220px;" title="<?= esc($r['catatan']) ?>">
                  <em>"<?= esc(mb_strimwidth($r['catatan'], 0, 50, '...')) ?>"</em>
                </div>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <div style="display:inline-flex; gap:4px; flex-wrap:wrap; justify-content:center;">
                <?php if (! empty($canEditVerif)): ?>
                  <button type="button" class="btn btn-sm btn-primary" onclick='openVerifikasiModal(<?= json_encode($modalPayload, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                    <i class="bi bi-clipboard2-check"></i> Ceklist
                  </button>
                <?php endif; ?>
                <?php if (empty($r['is_external'])): ?>
                  <a href="<?= esc($r['detail_url']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Lihat Detail Gaji">
                    <i class="bi bi-eye"></i>
                  </a>
                  <?php if ($canAction('export', $payModKey)): ?>
                  <a href="<?= esc($r['print_daftar_url']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Daftar Gaji">
                    <i class="bi bi-printer"></i>
                  </a>
                  <?php endif; ?>
                <?php elseif (! empty($isAdminBaseline) && $baselinePayload): ?>
                  <button type="button" class="btn btn-sm btn-secondary" title="Edit Nilai Dasar" onclick='openBaselineModal(<?= json_encode($baselinePayload, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                    <i class="bi bi-pencil-square"></i>
                  </button>
                  <form action="<?= site_url('verifikasi-sp2d/delete-baseline/' . (int) $r['verif_id']) ?>" method="post" style="margin:0;" onsubmit="return confirm('Hapus nilai dasar <?= esc($r['nama_skpd'], 'js') ?>?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus Nilai Dasar"><i class="bi bi-trash"></i></button>
                  </form>
                <?php endif; ?>
              </div>
            </td>
<?php }; ?>

<!-- Tabel Antrean & Monitoring Verifikasi SP2D -->
<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
    <div>
      <h3 style="font-size:1rem; font-weight:700; margin:0;">
        Daftar Monitoring Berkas Usulan (<?= number_format(count($skpdGroups), 0, ',', '.') ?> SKPD · <?= number_format(count($rows), 0, ',', '.') ?> usulan)
      </h3>
      <?php if (empty($canEditVerif)): ?>
        <span class="badge badge-info" style="margin-top:4px;"><i class="bi bi-eye"></i> Mode Monitoring (Hanya Verifikator / Admin BPKAD yang dapat mengisi ceklist)</span>
      <?php endif; ?>
    </div>
    <div id="verifDesktopControls" style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
      <div id="treeActionBtns" style="display:inline-flex; gap:6px;">
        <button type="button" class="btn btn-sm btn-secondary" onclick="expandAllSkpd(true)" title="Buka semua cabang SKPD">
          <i class="bi bi-arrows-expand"></i> Buka Semua
        </button>
        <button type="button" class="btn btn-sm btn-secondary" onclick="expandAllSkpd(false)" title="Tutup semua cabang SKPD">
          <i class="bi bi-arrows-collapse"></i> Tutup Semua
        </button>
      </div>
      <div style="display:inline-flex; gap:4px; padding-left:6px; border-left:1px solid var(--border);">
        <button type="button" id="btnViewTree" class="btn btn-sm btn-primary" onclick="setVerifView('tree')">
          <i class="bi bi-diagram-3"></i> Tree per SKPD
        </button>
        <button type="button" id="btnViewFlat" class="btn btn-sm btn-secondary" onclick="setVerifView('flat')">
          <i class="bi bi-table"></i> Tabel Biasa
        </button>
      </div>
    </div>
  </div>

  <!-- Tampilan 1: Model Tree per SKPD + Mini-Pill Status (Default Desktop) -->
  <div class="table-responsive" id="verifTreeView" data-no-paginate="1">
    <table class="table">
      <thead>
        <tr>
          <th style="width:46px;" class="text-center">No</th>
          <th>Kategori &amp; SKPD / Unit Kerja</th>
          <th>Jenis &amp; Periode</th>
          <th class="text-right">Nilai Dasar / Sistem</th>
          <th class="text-right">Rekap SPM &amp; Kecocokan</th>
          <th>Ceklist Berkas</th>
          <th>Status &amp; Info SP2D</th>
          <th class="text-center" style="width:195px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($skpdGroups)): ?>
          <tr>
            <td colspan="8" class="text-center" style="padding:28px; color:var(--text-3);">
              Belum ada usulan daftar gaji / nilai dasar yang sesuai dengan filter pada TA <?= (int) $activeYear ?>.
            </td>
          </tr>
        <?php else: ?>
          <?php $gIdx = 0; foreach ($skpdGroups as $grp):
            $gKey       = $grp['group_key'];
            $itemCount  = count($grp['items']);
            $multiMonth = count($grp['months_set']) > 1;
            $pctDone    = $itemCount > 0 ? (int) round(($grp['count_done'] / $itemCount) * 100) : 0;
          ?>
            <tr class="skpd-tree-parent" data-group="<?= esc($gKey) ?>" onclick="toggleSkpdGroup('<?= esc($gKey) ?>')">
              <td class="text-center" style="vertical-align:top; padding-top:12px; white-space:nowrap;">
                <i class="bi bi-chevron-right tree-chevron"></i>
                <span style="font-weight:700; margin-left:3px;"><?= ++$gIdx ?></span>
              </td>
              <td colspan="2" style="vertical-align:top;">
                <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                  <span style="font-weight:700; font-size:0.87rem; color:var(--text);"><?= esc($grp['nama_skpd']) ?></span>
                  <?= $grp['sdBadge'] ?>
                  <span class="badge badge-secondary" style="font-size:0.65rem;"><?= $itemCount ?> berkas</span>
                </div>
                <div class="mini-pill-wrap">
                  <?php foreach ($grp['items'] as $cIdx => $it):
                    $r        = $it['row'];
                    $mAbbr    = ($multiMonth && (int) ($r['month'] ?? 0) > 0) ? ' ' . mb_substr(bulan_indo((int) $r['month']), 0, 3) : '';
                    $pillLbl  = sprintf('%02d. %s%s', $cIdx + 1, $it['shortKat'], $mAbbr);
                    $pillHint = $it['shortKat'] . ' · ' . $r['type_label'] . ($r['month'] > 0 ? ' ' . bulan_indo($r['month']) : '') . ' ' . $r['year'] . ' — ' . $it['stInfo']['label'] . ($it['isSelisih'] ? ' (Selisih SPM)' : '');
                    $pillClick = ! empty($canEditVerif)
                        ? 'event.stopPropagation(); openVerifikasiModal(' . json_encode($it['modalPayload'], JSON_HEX_APOS | JSON_HEX_QUOT) . ');'
                        : 'event.stopPropagation(); toggleSkpdGroup(' . json_encode($gKey, JSON_HEX_APOS | JSON_HEX_QUOT) . ', true);';
                  ?>
                    <button type="button"
                      class="mini-pill <?= esc($it['pillClass']) ?>"
                      title="<?= esc($pillHint) ?>"
                      onclick='<?= $pillClick ?>'>
                      <i class="bi <?= esc($it['pillIcon']) ?>"></i>
                      <span><?= esc($pillLbl) ?></span>
                    </button>
                  <?php endforeach; ?>
                </div>
              </td>
              <td class="text-right" style="vertical-align:top; white-space:nowrap;">
                <div style="font-weight:700; color:var(--text);"><?= rupiah($grp['total_netto']) ?></div>
                <div style="font-size:0.69rem; color:var(--text-3);">Total Acuan Netto</div>
              </td>
              <td colspan="2" style="vertical-align:top;">
                <div style="display:flex; align-items:center; justify-content:space-between; max-width:190px; font-size:0.74rem; font-weight:700;">
                  <span style="color:var(--success);"><?= $grp['count_done'] ?>/<?= $itemCount ?> Sesuai/SP2D</span>
                  <span style="color:var(--text-3);"><?= $pctDone ?>%</span>
                </div>
                <div class="tree-progress-track">
                  <div class="tree-progress-fill" style="width:<?= $pctDone ?>%;"></div>
                </div>
                <div style="display:flex; gap:4px; flex-wrap:wrap; margin-top:3px;">
                  <?php if ($grp['count_revisi'] > 0): ?>
                    <span class="badge badge-danger" style="font-size:0.63rem;"><?= $grp['count_revisi'] ?> Revisi/Selisih</span>
                  <?php endif; ?>
                  <?php if ($grp['count_diterima'] > 0): ?>
                    <span class="badge badge-info" style="font-size:0.63rem;"><?= $grp['count_diterima'] ?> Diterima</span>
                  <?php endif; ?>
                  <?php if ($grp['count_belum'] > 0): ?>
                    <span class="badge badge-secondary" style="font-size:0.63rem;"><?= $grp['count_belum'] ?> Belum Dicek</span>
                  <?php endif; ?>
                </div>
              </td>
              <td colspan="2" class="text-right" style="vertical-align:middle;">
                <span class="btn btn-sm btn-secondary tree-toggle-lbl" style="pointer-events:none;">
                  <i class="bi bi-list-nested"></i> Rincian (<?= $itemCount ?>)
                </span>
              </td>
            </tr>
            <?php foreach ($grp['items'] as $cIdx => $it):
              $r         = $it['row'];
              $isLast    = ($cIdx === $itemCount - 1);
              $connector = $isLast ? '└─' : '├─';
            ?>
              <tr class="skpd-tree-child" data-parent="<?= esc($gKey) ?>" style="display:none;">
                <td class="text-center" style="color:var(--text-3); font-size:0.75rem; font-weight:700;">
                  <?= sprintf('%02d', $cIdx + 1) ?>
                </td>
                <td>
                  <div style="display:flex; align-items:flex-start; gap:4px;">
                    <span class="skpd-tree-connector"><?= $connector ?></span>
                    <div>
                      <div style="margin-bottom:3px;">
                        <span style="font-weight:700; font-size:0.76rem; color:var(--text-2); margin-right:3px;"><?= sprintf('%02d.', $cIdx + 1) ?></span>
                        <span class="badge" style="<?= $it['katBadgeClass'] ?> font-size:0.66rem;"><?= esc($r['kategori_label']) ?></span>
                        <?= $it['sdBadge'] ?>
                      </div>
                      <div style="font-size:0.73rem; color:var(--text-3);">
                        <code><?= esc($r['kode_sub_giat']) ?></code> — <?= esc($r['nama_sub_giat']) ?>
                      </div>
                    </div>
                  </div>
                </td>
                <?php $renderDetailCols($it); ?>
              </tr>
            <?php endforeach; ?>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Tampilan 2: Tabel Biasa (Flat Table) -->
  <div class="table-responsive" id="verifFlatView" style="display:none;">
    <table class="table">
      <thead>
        <tr>
          <th style="width:38px;" class="text-center">No</th>
          <th>Kategori &amp; SKPD / Unit Kerja</th>
          <th>Jenis &amp; Periode</th>
          <th class="text-right">Nilai Dasar / Sistem</th>
          <th class="text-right">Rekap SPM &amp; Kecocokan</th>
          <th>Ceklist Berkas</th>
          <th>Status &amp; Info SP2D</th>
          <th class="text-center" style="width:195px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($preparedRows)): ?>
          <tr>
            <td colspan="8" class="text-center" style="padding:28px; color:var(--text-3);">
              Belum ada usulan daftar gaji / nilai dasar yang sesuai dengan filter pada TA <?= (int) $activeYear ?>.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($preparedRows as $i => $it):
            $r = $it['row'];
          ?>
          <tr>
            <td class="text-center"><?= $i + 1 ?></td>
            <td>
              <div style="margin-bottom:3px;">
                <span class="badge" style="<?= $it['katBadgeClass'] ?> font-size:0.65rem;"><?= esc($r['kategori_label']) ?></span>
                <?= $it['sdBadge'] ?>
              </div>
              <div style="font-weight:700; font-size:0.83rem;"><?= esc($r['nama_skpd']) ?></div>
              <div style="font-size:0.73rem; color:var(--text-3);">
                <code><?= esc($r['kode_sub_giat']) ?></code> — <?= esc($r['nama_sub_giat']) ?>
              </div>
            </td>
            <?php $renderDetailCols($it); ?>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Tampilan 3: Mobile Accordion Card View (<= 768px) -->
  <div id="verifMobileView">
    <?php if (empty($skpdGroups)): ?>
      <div class="text-center" style="padding:24px 12px; color:var(--text-3); font-size:0.86rem;">
        Belum ada usulan daftar gaji / nilai dasar yang sesuai dengan filter pada TA <?= (int) $activeYear ?>.
      </div>
    <?php else: ?>
      <div class="m-quick-bar">
        <div style="position:relative;">
          <i class="bi bi-search" style="position:absolute; left:11px; top:50%; transform:translateY(-50%); color:var(--text-3);"></i>
          <input type="search" id="mobileSkpdSearch" class="form-control m-quick-search" placeholder="Cari cepat nama SKPD atau kategori..." style="padding-left:34px; font-size:16px;">
        </div>
        <div class="m-quick-actions">
          <button type="button" class="btn btn-sm btn-secondary" onclick="expandAllMobileSkpd(true)">
            <i class="bi bi-arrows-expand"></i> Buka Semua SKPD
          </button>
          <button type="button" class="btn btn-sm btn-secondary" onclick="expandAllMobileSkpd(false)">
            <i class="bi bi-arrows-collapse"></i> Tutup Semua SKPD
          </button>
        </div>
      </div>

      <div id="mobileSearchEmpty" style="display:none; text-align:center; padding:22px 12px; color:var(--text-3); font-size:0.84rem; border:1px dashed var(--border); border-radius:10px; margin-bottom:10px;">
        Tidak ada SKPD atau berkas yang cocok dengan pencarian Anda.
      </div>

      <?php $mIdx = 0; foreach ($skpdGroups as $grp):
        $gKey       = $grp['group_key'];
        $itemCount  = count($grp['items']);
        $multiMonth = count($grp['months_set']) > 1;
        $pctDone    = $itemCount > 0 ? (int) round(($grp['count_done'] / $itemCount) * 100) : 0;
        $searchTokens = mb_strtolower($grp['nama_skpd']);
        foreach ($grp['items'] as $itTmp) {
            $searchTokens .= ' ' . mb_strtolower($itTmp['shortKat'] . ' ' . $itTmp['row']['kategori_label'] . ' ' . $itTmp['row']['no_sp2d']);
        }
      ?>
        <div class="m-skpd-card" data-mgroup="<?= esc($gKey) ?>" data-search="<?= esc($searchTokens) ?>">
          <div class="m-skpd-head" onclick="toggleMobileSkpd('<?= esc($gKey, 'js') ?>')">
            <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:8px;">
              <div style="display:flex; align-items:flex-start; gap:7px; min-width:0; flex:1;">
                <i class="bi bi-chevron-right tree-chevron" style="margin-top:2px;"></i>
                <div style="min-width:0;">
                  <div style="font-weight:700; font-size:0.9rem; line-height:1.3; color:var(--text);">
                    <?= ++$mIdx ?>. <?= esc($grp['nama_skpd']) ?>
                  </div>
                  <div style="display:flex; align-items:center; gap:5px; flex-wrap:wrap; margin-top:4px;">
                    <?= $grp['sdBadge'] ?>
                    <span class="badge badge-secondary" style="font-size:0.65rem;"><?= $itemCount ?> berkas</span>
                    <span style="font-size:0.74rem; font-weight:700; color:var(--accent);"><?= rupiah($grp['total_netto']) ?></span>
                  </div>
                </div>
              </div>
              <span class="m-toggle-lbl badge badge-secondary" style="font-size:0.67rem; white-space:nowrap;">Rincian</span>
            </div>

            <div style="margin-top:8px;">
              <div style="display:flex; justify-content:space-between; font-size:0.72rem; font-weight:700;">
                <span style="color:var(--success);"><?= $grp['count_done'] ?>/<?= $itemCount ?> Sesuai/SP2D</span>
                <span style="color:var(--text-3);"><?= $pctDone ?>%</span>
              </div>
              <div class="tree-progress-track" style="max-width:100%;">
                <div class="tree-progress-fill" style="width:<?= $pctDone ?>%;"></div>
              </div>
              <?php if ($grp['count_revisi'] > 0 || $grp['count_diterima'] > 0 || $grp['count_belum'] > 0): ?>
                <div style="display:flex; gap:4px; flex-wrap:wrap; margin-top:4px;">
                  <?php if ($grp['count_revisi'] > 0): ?>
                    <span class="badge badge-danger" style="font-size:0.63rem;"><?= $grp['count_revisi'] ?> Revisi/Selisih</span>
                  <?php endif; ?>
                  <?php if ($grp['count_diterima'] > 0): ?>
                    <span class="badge badge-info" style="font-size:0.63rem;"><?= $grp['count_diterima'] ?> Diterima</span>
                  <?php endif; ?>
                  <?php if ($grp['count_belum'] > 0): ?>
                    <span class="badge badge-secondary" style="font-size:0.63rem;"><?= $grp['count_belum'] ?> Belum Dicek</span>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>

            <div class="mini-pill-wrap">
              <?php foreach ($grp['items'] as $cIdx => $it):
                $r       = $it['row'];
                $mAbbr   = ($multiMonth && (int) ($r['month'] ?? 0) > 0) ? ' ' . mb_substr(bulan_indo((int) $r['month']), 0, 3) : '';
                $pillLbl = sprintf('%02d. %s%s', $cIdx + 1, $it['shortKat'], $mAbbr);
                $mClick  = ! empty($canEditVerif)
                    ? 'event.stopPropagation(); openVerifikasiModal(' . json_encode($it['modalPayload'], JSON_HEX_APOS | JSON_HEX_QUOT) . ');'
                    : 'event.stopPropagation(); toggleMobileSkpd(' . json_encode($gKey, JSON_HEX_APOS | JSON_HEX_QUOT) . ', true);';
              ?>
                <button type="button" class="mini-pill <?= esc($it['pillClass']) ?>" onclick='<?= $mClick ?>'>
                  <i class="bi <?= esc($it['pillIcon']) ?>"></i>
                  <span><?= esc($pillLbl) ?></span>
                </button>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="m-skpd-body">
            <?php foreach ($grp['items'] as $cIdx => $it):
              $r               = $it['row'];
              $stInfo          = $it['stInfo'];
              $isTppRow        = $it['isTppRow'];
              $hasRekapSpm     = $it['hasRekapSpm'];
              $modalPayload    = $it['modalPayload'];
              $baselinePayload = $it['baselinePayload'];
            ?>
              <div class="m-child-card">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px;">
                  <div style="min-width:0;">
                    <div style="display:flex; align-items:center; gap:5px; flex-wrap:wrap;">
                      <strong style="font-size:0.78rem; color:var(--text-2);"><?= sprintf('%02d.', $cIdx + 1) ?></strong>
                      <span class="badge" style="<?= $it['katBadgeClass'] ?> font-size:0.66rem;"><?= esc($r['kategori_label']) ?></span>
                      <span class="badge badge-info" style="font-size:0.66rem;"><?= esc($r['type_label']) ?></span>
                    </div>
                    <div style="font-size:0.76rem; font-weight:700; margin-top:4px;">
                      <?= $r['month'] > 0 ? esc(bulan_indo($r['month'])) . ' ' : '' ?><?= (int) $r['year'] ?>
                      <?php if ($r['payment_date'] !== ''): ?>
                        <span style="font-weight:400; color:var(--text-3);">· Tgl <?= esc(tgl_indo($r['payment_date'])) ?></span>
                      <?php endif; ?>
                    </div>
                    <div style="font-size:0.7rem; color:var(--text-3); margin-top:2px; word-break:break-word;">
                      <code><?= esc($r['kode_sub_giat']) ?></code> — <?= esc($r['nama_sub_giat']) ?>
                    </div>
                  </div>
                  <span class="badge <?= esc($stInfo['badge']) ?>" style="font-size:0.68rem; white-space:nowrap;">
                    <i class="bi <?= esc($stInfo['icon']) ?>"></i> <?= esc($stInfo['label']) ?>
                  </span>
                </div>

                <div class="m-compare-grid">
                  <div class="m-compare-box">
                    <div style="font-size:0.66rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">Nilai Dasar / Sistem</div>
                    <div style="font-weight:800; font-size:0.86rem; color:var(--accent); margin-top:2px;"><?= rupiah((float) $r['sys_amount']) ?></div>
                    <div style="font-size:0.72rem; font-weight:600; color:var(--text-2);">JUM.PEG: <?= number_format((int) $r['sys_employees'], 0, ',', '.') ?> org</div>
                    <div style="font-size:0.68rem; color:var(--text-3); line-height:1.35; margin-top:2px;">
                      <?php if ($isTppRow): ?>
                        Bruto: <?= number_format((float) ($r['sys_bruto'] ?? 0), 0, ',', '.') ?><br>
                        IWP 1%: <?= number_format((float) $r['sys_iwp1'], 0, ',', '.') ?> · PPH: <?= number_format((float) $r['sys_pph'], 0, ',', '.') ?>
                      <?php else: ?>
                        1%: <?= number_format((float) $r['sys_iwp1'], 0, ',', '.') ?> · 8%: <?= number_format((float) $r['sys_iwp8'], 0, ',', '.') ?><br>
                        PPH: <?= number_format((float) $r['sys_pph'], 0, ',', '.') ?>
                      <?php endif; ?>
                    </div>
                  </div>

                  <div class="m-compare-box">
                    <div style="font-size:0.66rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">Rekap SPM</div>
                    <?php if ($hasRekapSpm): ?>
                      <div style="font-weight:800; font-size:0.86rem; color:<?= $r['is_match_system'] ? 'var(--success)' : 'var(--error)' ?>; margin-top:2px;">
                        <?= rupiah((float) ($r['usulan_amount'] ?? 0)) ?>
                      </div>
                      <div style="font-size:0.72rem; font-weight:600; color:var(--text-2);">JUM.PEG: <?= number_format((int) ($r['usulan_employees'] ?? 0), 0, ',', '.') ?> org</div>
                      <div style="font-size:0.68rem; color:var(--text-3); line-height:1.35; margin-top:2px;">
                        <?php if ($isTppRow): ?>
                          Bruto: <?= number_format((float) ($r['usulan_bruto'] ?? 0), 0, ',', '.') ?><br>
                          IWP 1%: <?= number_format((float) ($r['usulan_iwp1'] ?? 0), 0, ',', '.') ?> · PPH: <?= number_format((float) ($r['usulan_pph'] ?? 0), 0, ',', '.') ?>
                        <?php else: ?>
                          1%: <?= number_format((float) ($r['usulan_iwp1'] ?? 0), 0, ',', '.') ?> · 8%: <?= number_format((float) ($r['usulan_iwp8'] ?? 0), 0, ',', '.') ?><br>
                          PPH: <?= number_format((float) ($r['usulan_pph'] ?? 0), 0, ',', '.') ?>
                        <?php endif; ?>
                      </div>
                      <div style="margin-top:4px;">
                        <?php if ($r['is_match_system']): ?>
                          <span class="badge badge-success" style="font-size:0.65rem;"><i class="bi bi-check-circle-fill"></i> COCOK (5/5)</span>
                        <?php else: ?>
                          <span class="badge badge-danger" style="font-size:0.65rem;"><i class="bi bi-exclamation-octagon-fill"></i> SELISIH</span>
                        <?php endif; ?>
                      </div>
                    <?php else: ?>
                      <div style="font-size:0.76rem; color:var(--text-3); font-style:italic; margin-top:6px;">Belum diinput SPM</div>
                    <?php endif; ?>
                  </div>
                </div>

                <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:6px; font-size:0.71rem; color:var(--text-3); margin-bottom:8px;">
                  <div>
                    <?php if ($r['chk_daftar_dicetak']): ?>
                      <span class="badge badge-success" style="font-size:0.64rem;"><i class="bi bi-printer-fill"></i> Dicetak</span>
                    <?php else: ?>
                      <span class="badge badge-secondary" style="font-size:0.64rem;">Belum Dicetak</span>
                    <?php endif; ?>
                    <?php if ($r['chk_berkas_diterima']): ?>
                      <span class="badge badge-info" style="font-size:0.64rem;"><i class="bi bi-inbox-fill"></i> Diterima</span>
                    <?php endif; ?>
                    <span style="margin-left:4px;">Kelengkapan: <strong><?= (int) $r['chk_done'] ?>/6</strong></span>
                  </div>
                  <?php if ($r['no_sp2d'] !== ''): ?>
                    <div style="color:var(--text); font-weight:700;">SP2D: <code><?= esc($r['no_sp2d']) ?></code></div>
                  <?php endif; ?>
                </div>

                <?php if ($r['catatan'] !== ''): ?>
                  <div style="font-size:0.71rem; color:var(--text-2); margin-bottom:8px; background:var(--field); padding:5px 8px; border-radius:6px;">
                    <em>"<?= esc($r['catatan']) ?>"</em>
                  </div>
                <?php endif; ?>

                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                  <?php if (! empty($canEditVerif)): ?>
                    <button type="button" class="btn btn-sm btn-primary" style="flex:1; min-width:140px; justify-content:center;" onclick='openVerifikasiModal(<?= json_encode($modalPayload, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                      <i class="bi bi-clipboard2-check"></i> Ceklist &amp; Verifikasi
                    </button>
                  <?php endif; ?>
                  <?php if (empty($r['is_external'])):
                    $mPayModKey = $r['payment_type'] === 'thr' ? 'thr' : ($r['payment_type'] === 'gaji13' ? 'gaji13' : ($r['payment_type'] === 'gaji_susulan' ? 'gaji-susulan' : 'payment'));
                  ?>
                    <a href="<?= esc($r['detail_url']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Lihat Detail Gaji">
                      <i class="bi bi-eye"></i> Detail
                    </a>
                    <?php if ($canAction('export', $mPayModKey)): ?>
                    <a href="<?= esc($r['print_daftar_url']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Daftar Gaji">
                      <i class="bi bi-printer"></i>
                    </a>
                    <?php endif; ?>
                  <?php elseif (! empty($isAdminBaseline) && $baselinePayload): ?>
                    <button type="button" class="btn btn-sm btn-secondary" title="Edit Nilai Dasar" onclick='openBaselineModal(<?= json_encode($baselinePayload, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                      <i class="bi bi-pencil-square"></i> Edit
                    </button>
                    <form action="<?= site_url('verifikasi-sp2d/delete-baseline/' . (int) $r['verif_id']) ?>" method="post" style="margin:0;" onsubmit="return confirm('Hapus nilai dasar <?= esc($r['nama_skpd'], 'js') ?>?');">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-sm btn-danger" title="Hapus Nilai Dasar"><i class="bi bi-trash"></i></button>
                    </form>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<?php if (! empty($canEditVerif)): ?>
<!-- Modal Ceklist & Pencocokan 5 Kolom Rekap SPM oleh Verifikator -->
<div class="modal-backdrop" id="verifikasiModal">
  <div class="modal-box" style="max-width:820px;">
    <form action="<?= site_url('verifikasi-sp2d/save') ?>" method="post" id="verifForm">
      <?= csrf_field() ?>
      <input type="hidden" name="payment_type" id="vm_type">
      <input type="hidden" name="payment_id" id="vm_pid">

      <div class="modal-header">
        <span style="display:flex; align-items:center; gap:8px; font-weight:700;">
          <i class="bi bi-clipboard2-check-fill" style="color:var(--accent);"></i>
          Verifikasi &amp; Pencocokan Rekap SPM vs Nilai Dasar
        </span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('verifikasiModal').classList.remove('show')">✕</button>
      </div>

      <div class="modal-body" style="max-height:76vh; overflow-y:auto;">
        <!-- Header Info Usulan -->
        <div style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:10px 14px; margin-bottom:14px;">
          <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <span class="badge badge-info" id="vm_kat_lbl"></span>
            <span style="font-weight:700; font-size:0.92rem;" id="vm_skpd"></span>
          </div>
          <div style="font-size:0.78rem; color:var(--text-3); margin-top:2px;" id="vm_meta"></div>
        </div>

        <!-- Tabel Pencocokan 5 Kolom: JUM.PEG, 1%, 8%, PPH, Netto -->
        <div style="border:1px solid var(--border); border-radius:var(--radius-sm); padding:12px 14px; margin-bottom:14px;">
          <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
            <strong style="font-size:0.86rem;"><i class="bi bi-arrow-left-right" style="color:var(--accent);"></i> Pencocokan 5 Kolom Rekap SPM terhadap Nilai Dasar</strong>
            <button type="button" class="btn btn-sm btn-secondary" id="vmBtnMatchSys">
              <i class="bi bi-magic"></i> Samakan 5 Kolom dgn Acuan
            </button>
          </div>

          <div class="table-responsive">
            <table class="table verif-match-table" style="margin-bottom:0; font-size:0.81rem;">
              <thead>
                <tr>
                  <th style="width:150px;">Komponen</th>
                  <th class="text-right" style="width:180px;">Nilai Dasar / Sistem</th>
                  <th>Input Rekap SPM (Verifikator)</th>
                  <th style="width:160px;" class="text-center">Kecocokan</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><strong>JUM.PEG</strong> <span style="color:var(--text-3); font-size:0.74rem;">(Orang)</span></td>
                  <td class="text-right" style="font-weight:700; color:var(--accent);" id="vm_sys_emp_lbl">0</td>
                  <td><input type="number" name="usulan_employees" id="vm_usulan_emp" class="form-control" min="0" placeholder="Jumlah pegawai pada SPM"></td>
                  <td class="text-center" id="vm_diff_emp">-</td>
                </tr>
                <tr id="vm_row_bruto" style="display:none;">
                  <td><strong>NILAI SPM BRUTO TPP</strong> <span style="color:var(--text-3); font-size:0.74rem;">(Rp)</span></td>
                  <td class="text-right" style="font-weight:700; color:var(--accent);" id="vm_sys_bruto_lbl">Rp 0</td>
                  <td><input type="text" inputmode="numeric" name="usulan_bruto" id="vm_usulan_bruto" class="form-control rupiah-input" placeholder="Nilai SPM Bruto TPP"></td>
                  <td class="text-center" id="vm_diff_bruto">-</td>
                </tr>
                <tr>
                  <td><strong id="vm_lbl_iwp1">IWP 1%</strong> <span style="color:var(--text-3); font-size:0.74rem;">(Rp)</span></td>
                  <td class="text-right" style="font-weight:700; color:var(--accent);" id="vm_sys_iwp1_lbl">Rp 0</td>
                  <td><input type="text" inputmode="numeric" name="usulan_iwp1" id="vm_usulan_iwp1" class="form-control rupiah-input" placeholder="Nilai IWP 1% pada SPM"></td>
                  <td class="text-center" id="vm_diff_iwp1">-</td>
                </tr>
                <tr id="vm_row_iwp8">
                  <td><strong>BPJS 8%</strong> <span style="color:var(--text-3); font-size:0.74rem;">(Rp)</span></td>
                  <td class="text-right" style="font-weight:700; color:var(--accent);" id="vm_sys_iwp8_lbl">Rp 0</td>
                  <td><input type="text" inputmode="numeric" name="usulan_iwp8" id="vm_usulan_iwp8" class="form-control rupiah-input" placeholder="Nilai 8% pada SPM (0 bila PPPK-PW)"></td>
                  <td class="text-center" id="vm_diff_iwp8">-</td>
                </tr>
                <tr>
                  <td><strong id="vm_lbl_pph">PPH</strong> <span style="color:var(--text-3); font-size:0.74rem;">(Rp)</span></td>
                  <td class="text-right" style="font-weight:700; color:var(--accent);" id="vm_sys_pph_lbl">Rp 0</td>
                  <td><input type="text" inputmode="numeric" name="usulan_pph" id="vm_usulan_pph" class="form-control rupiah-input" placeholder="Nilai PPH pada SPM"></td>
                  <td class="text-center" id="vm_diff_pph">-</td>
                </tr>
                <tr>
                  <td><strong>Netto</strong> <span style="color:var(--text-3); font-size:0.74rem;">(Rp)</span></td>
                  <td class="text-right" style="font-weight:700; color:var(--accent);" id="vm_sys_amt_lbl">Rp 0</td>
                  <td><input type="text" inputmode="numeric" name="usulan_amount" id="vm_usulan_amt" class="form-control rupiah-input" placeholder="Total Netto pada SPM"></td>
                  <td class="text-center" id="vm_diff_amt">-</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div id="vm_match_indicator" style="margin-top:10px; padding:8px 12px; border-radius:var(--radius-sm); font-size:0.79rem; font-weight:700; display:none;"></div>
        </div>

        <!-- 6 Ceklist Kelengkapan Berkas -->
        <div style="border:1px solid var(--border); border-radius:var(--radius-sm); padding:12px 14px; margin-bottom:14px;">
          <strong style="font-size:0.86rem; display:block; margin-bottom:8px;"><i class="bi bi-check2-square" style="color:var(--success);"></i> Ceklist Kelengkapan &amp; Status Berkas</strong>
          <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:8px; font-size:0.81rem;">
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="checkbox" name="chk_daftar_dicetak" id="vm_chk_dicetak" value="1">
              <span>Daftar gaji sudah dicetak oleh SKPD</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="checkbox" name="chk_berkas_diterima" id="vm_chk_diterima" value="1">
              <span>Berkas fisik sudah diterima Verifikator</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="checkbox" name="chk_rekap_kwitansi" id="vm_chk_rekap" value="1">
              <span>Rekap SPM &amp; Kuitansi lengkap</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="checkbox" name="chk_sptjm" id="vm_chk_sptjm" value="1">
              <span>SPTJM bertandatangan lengkap</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="checkbox" name="chk_rekening_valid" id="vm_chk_rekening" value="1">
              <span>Rekening Bank Kalsel &amp; data pegawai valid</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="checkbox" name="chk_sesuai_sistem" id="vm_chk_sesuai" value="1">
              <span>5 Kolom Rekap SPM sama dengan acuan</span>
            </label>
          </div>
        </div>

        <!-- Status & Catatan Verifikasi -->
        <div class="grid-2" style="gap:10px; margin-bottom:10px;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Status Verifikasi Berkas <span style="color:var(--error);">*</span></label>
            <select name="status_verifikasi" id="vm_status" class="form-select" required>
              <?php foreach ($statusMeta as $sKey => $sInfo): ?>
                <option value="<?= esc($sKey) ?>"><?= esc($sInfo['label']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Tanggal Terima Berkas Fisik</label>
            <input type="date" name="tgl_terima_berkas" id="vm_tgl_terima" class="form-control">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Catatan Verifikator</label>
          <textarea name="catatan" id="vm_catatan" class="form-control" rows="2" placeholder="Catatan hasil pemeriksaan atau kekurangan berkas (opsional)..."></textarea>
        </div>

        <!-- Opsional SP2D (dapat diisi belakangan) -->
        <div style="background:var(--field); border:1px dashed var(--border); border-radius:var(--radius-sm); padding:12px 14px;">
          <div style="font-size:0.81rem; font-weight:700; margin-bottom:8px; color:var(--text-2);">
            <i class="bi bi-bank"></i> Info SPP / SPM / SP2D <span style="font-weight:500; color:var(--text-3);">(Opsional — boleh dikosongkan dan diisi belakangan saat terbit)</span>
          </div>
          <div class="grid-4" style="gap:8px;">
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" style="font-size:0.74rem;">No. SPP</label>
              <input type="text" name="no_spp" id="vm_no_spp" class="form-control" placeholder="Opsional">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" style="font-size:0.74rem;">No. SPM</label>
              <input type="text" name="no_spm" id="vm_no_spm" class="form-control" placeholder="Opsional">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" style="font-size:0.74rem;">No. SP2D</label>
              <input type="text" name="no_sp2d" id="vm_no_sp2d" class="form-control" placeholder="Opsional">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" style="font-size:0.74rem;">Tanggal SP2D</label>
              <input type="date" name="tgl_sp2d" id="vm_tgl_sp2d" class="form-control">
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('verifikasiModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Hasil Ceklist</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php if (! empty($isAdminBaseline)): ?>
<!-- Modal Upload Excel Nilai Dasar (Admin / Superadmin) -->
<div class="modal-backdrop" id="importBaselineModal">
  <div class="modal-box" style="max-width:560px;">
    <form action="<?= site_url('verifikasi-sp2d/import-baseline') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="modal-header">
        <span style="display:flex; align-items:center; gap:8px; font-weight:700;">
          <i class="bi bi-cloud-upload-fill" style="color:var(--accent);"></i> Upload Excel Nilai Dasar (PNS / PPPK Penuh / KD &amp; WKD)
        </span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('importBaselineModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info" style="font-size:0.79rem; margin-bottom:14px;">
          <i class="bi bi-info-circle-fill"></i>
          <span>Pilih 1 file <a href="<?= site_url('verifikasi-sp2d/template') ?>" style="font-weight:700; text-decoration:underline;">Template Excel Gaji</a> (<code>PNS / PPPK / KD_WKD</code>) atau <a href="<?= site_url('verifikasi-sp2d/template-tpp') ?>" style="font-weight:700; text-decoration:underline;">Template Excel TPP</a> (<code>TPP_PNS / TPP_PPPK</code>: <code>JUM.PEG</code>, <code>NILAI SPM BRUTO TPP</code>, <code>IWP 1 %</code>, <code>PPH TPP</code>, <code>NETTO</code>). Baris bernilai 0 dilewati.</span>
        </div>

        <div class="grid-3" style="gap:10px;">
          <div class="form-group">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
              <option value="auto" selected>Otomatis dari Kolom KATEGORI di Excel (Gaji / TPP)</option>
              <option value="pns">PNS (Semua baris PNS)</option>
              <option value="pppk_penuh">PPPK Penuh Waktu (Semua baris PPPK)</option>
              <option value="kd_wkd">KD &amp; WKD</option>
              <option value="tpp_pns">TPP PNS (Semua baris TPP PNS)</option>
              <option value="tpp_pppk">TPP PPPK (Semua baris TPP PPPK)</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Jenis Gaji <span style="color:var(--error);">*</span></label>
            <select name="jenis_gaji" class="form-select" required>
              <?php foreach ($typeLabels as $tKey => $tLbl): ?>
                <option value="<?= esc($tKey) ?>"><?= esc($tLbl) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Bulan (TA <?= (int) $activeYear ?>) <span style="color:var(--error);">*</span></label>
            <select name="month" class="form-select" required>
              <?php for ($m = 1; $m <= 12; $m++): ?>
                <option value="<?= $m ?>" <?= $m === (int) ($filterMonth ?: date('n')) ? 'selected' : '' ?>><?= bulan_indo($m) ?></option>
              <?php endfor; ?>
            </select>
          </div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Pilih File Excel (.xlsx) atau CSV (.csv) <span style="color:var(--error);">*</span></label>
          <input type="file" name="excel_file" class="form-control" accept=".xlsx,.csv" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('importBaselineModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-upload"></i> Upload &amp; Simpan Nilai Dasar</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Input / Edit Satuan Nilai Dasar (Tanpa Upload Massal) -->
<div class="modal-backdrop" id="baselineManualModal">
  <div class="modal-box" style="max-width:620px;">
    <form action="<?= site_url('verifikasi-sp2d/save-baseline') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="baseline_id" id="bm_id" value="">

      <div class="modal-header">
        <span style="display:flex; align-items:center; gap:8px; font-weight:700;">
          <i class="bi bi-plus-circle-fill" style="color:var(--accent);"></i> <span id="bm_title">Input Satuan Nilai Dasar (PNS / PPPK Penuh / KD &amp; WKD)</span>
        </span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('baselineManualModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div class="grid-3" style="gap:10px;">
          <div class="form-group">
            <label class="form-label">Kategori <span style="color:var(--error);">*</span></label>
            <select name="kategori" id="bm_kategori" class="form-select" required>
              <option value="pns">PNS</option>
              <option value="pppk_penuh">PPPK Penuh Waktu</option>
              <option value="kd_wkd">KD &amp; WKD</option>
              <option value="tpp_pns">TPP PNS</option>
              <option value="tpp_pppk">TPP PPPK</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Jenis Gaji <span style="color:var(--error);">*</span></label>
            <select name="jenis_gaji" id="bm_jenis" class="form-select" required>
              <?php foreach ($typeLabels as $tKey => $tLbl): ?>
                <option value="<?= esc($tKey) ?>"><?= esc($tLbl) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Bulan (TA <?= (int) $activeYear ?>) <span style="color:var(--error);">*</span></label>
            <select name="month" id="bm_month" class="form-select" required>
              <?php for ($m = 1; $m <= 12; $m++): ?>
                <option value="<?= $m ?>"><?= bulan_indo($m) ?></option>
              <?php endfor; ?>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">SKPD (Mengikuti Master SKPD PW-PAYROLL) <span style="color:var(--error);">*</span></label>
          <select name="skpd_id" id="bm_skpd" class="form-select">
            <option value="0">-- Unit Khusus / Custom (Misal: KD &amp; WKD) --</option>
            <?php foreach ($allSkpdList as $s): ?>
              <option value="<?= (int) $s['id_skpd'] ?>"><?= esc($s['label_hirarki'] ?? ($s['kode_skpd'] . ' - ' . $s['nama_skpd'])) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group" id="bm_custom_wrap">
          <label class="form-label">Nama Unit Custom (Jika tidak memilih SKPD di atas)</label>
          <input type="text" name="nama_unit_custom" id="bm_custom" class="form-control" placeholder="Contoh: KD &amp; WKD (Kepala Daerah &amp; Wakil Kepala Daerah)">
        </div>

        <div class="grid-3" style="gap:10px;">
          <div class="form-group">
            <label class="form-label">JUM.PEG (Orang) <span style="color:var(--error);">*</span></label>
            <input type="number" name="sys_employees" id="bm_emp" class="form-control" min="0" required value="0">
          </div>
          <div class="form-group" id="bm_bruto_wrap" style="display:none;">
            <label class="form-label">NILAI SPM BRUTO TPP (Rp)</label>
            <input type="text" inputmode="numeric" name="sys_bruto" id="bm_bruto" class="form-control rupiah-input" value="0">
          </div>
          <div class="form-group">
            <label class="form-label" id="bm_lbl_iwp1">1% (Rp)</label>
            <input type="text" inputmode="numeric" name="sys_iwp1" id="bm_iwp1" class="form-control rupiah-input" value="0">
          </div>
          <div class="form-group" id="bm_iwp8_wrap">
            <label class="form-label">8% (Rp)</label>
            <input type="text" inputmode="numeric" name="sys_iwp8" id="bm_iwp8" class="form-control rupiah-input" value="0">
          </div>
        </div>

        <div class="grid-2" style="gap:10px;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" id="bm_lbl_pph">PPH (Rp)</label>
            <input type="text" inputmode="numeric" name="sys_pph" id="bm_pph" class="form-control rupiah-input" value="0">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">NETTO (Rp) <span style="color:var(--error);">*</span></label>
            <input type="text" inputmode="numeric" name="sys_amount" id="bm_amt" class="form-control rupiah-input" required value="0">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('baselineManualModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Nilai Dasar</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  var curSys = { isTpp: false, emp: 0, bruto: 0, iwp1: 0, iwp8: 0, pph: 0, amt: 0 };

  function fmtIDR(n) {
    return 'Rp ' + Math.round(n || 0).toLocaleString('id-ID');
  }

  function parseNum(el) {
    if (!el) return null;
    var raw = (el.value || '').trim();
    if (raw === '') return null;
    if (window.parseAngkaId) return window.parseAngkaId(raw);
    return parseFloat(raw.replace(/\./g, '').replace(',', '.')) || 0;
  }

  function setDiffCell(cellId, diff, isRupiah) {
    var cell = document.getElementById(cellId);
    if (!cell) return;
    if (diff === null) {
      cell.innerHTML = '<span style="color:var(--text-3); font-size:0.74rem;">-</span>';
      return;
    }
    var ok = isRupiah ? (Math.abs(diff) < 1) : (diff === 0);
    if (ok) {
      cell.innerHTML = '<span class="badge badge-success" style="font-size:0.68rem;"><i class="bi bi-check-circle-fill"></i> Cocok</span>';
    } else {
      var sign = diff > 0 ? '+' : '-';
      var valTxt = isRupiah ? fmtIDR(Math.abs(diff)) : Math.abs(diff) + ' org';
      cell.innerHTML = '<span class="badge badge-danger" style="font-size:0.68rem;">Selisih ' + sign + valTxt + '</span>';
    }
  }

  function updateMatchIndicator() {
    var ind    = document.getElementById('vm_match_indicator');
    var empV   = parseNum(document.getElementById('vm_usulan_emp'));
    var brutoV = curSys.isTpp ? parseNum(document.getElementById('vm_usulan_bruto')) : null;
    var iwp1V  = parseNum(document.getElementById('vm_usulan_iwp1'));
    var iwp8V  = curSys.isTpp ? null : parseNum(document.getElementById('vm_usulan_iwp8'));
    var pphV   = parseNum(document.getElementById('vm_usulan_pph'));
    var amtV   = parseNum(document.getElementById('vm_usulan_amt'));

    var dEmp   = empV   !== null ? (Math.round(empV) - curSys.emp) : null;
    var dBruto = brutoV !== null ? (brutoV - curSys.bruto) : null;
    var dIwp1  = iwp1V  !== null ? (iwp1V - curSys.iwp1) : null;
    var dIwp8  = iwp8V  !== null ? (iwp8V - curSys.iwp8) : null;
    var dPph   = pphV   !== null ? (pphV - curSys.pph) : null;
    var dAmt   = amtV   !== null ? (amtV - curSys.amt) : null;

    setDiffCell('vm_diff_emp', dEmp, false);
    setDiffCell('vm_diff_bruto', dBruto, true);
    setDiffCell('vm_diff_iwp1', dIwp1, true);
    setDiffCell('vm_diff_iwp8', dIwp8, true);
    setDiffCell('vm_diff_pph', dPph, true);
    setDiffCell('vm_diff_amt', dAmt, true);

    if (!ind) return;
    var col2V = curSys.isTpp ? brutoV : iwp8V;
    var dCol2 = curSys.isTpp ? dBruto : dIwp8;
    if (empV === null && col2V === null && iwp1V === null && pphV === null && amtV === null) {
      ind.style.display = 'none';
      return;
    }

    var allFilled = (empV !== null && col2V !== null && iwp1V !== null && pphV !== null && amtV !== null);
    var allMatch  = allFilled && dEmp === 0 && Math.abs(dCol2) < 1 && Math.abs(dIwp1) < 1 && Math.abs(dPph) < 1 && Math.abs(dAmt) < 1;

    ind.style.display = 'block';
    if (allMatch) {
      ind.style.background = '#dcfce7';
      ind.style.border = '1px solid #86efac';
      ind.style.color = '#166534';
      ind.innerHTML = curSys.isTpp
        ? '<i class="bi bi-check-circle-fill"></i> COCOK 5/5 — Seluruh komponen TPP (JUM.PEG, Bruto TPP, IWP 1%, PPH TPP, NETTO) identik dengan Nilai Dasar.'
        : '<i class="bi bi-check-circle-fill"></i> COCOK 5/5 — Seluruh komponen (JUM.PEG, 1%, 8%, PPH, Netto) pada Rekap SPM identik dengan Nilai Dasar / Sistem.';
    } else if (!allFilled) {
      ind.style.background = '#fef3c7';
      ind.style.border = '1px solid #fcd34d';
      ind.style.color = '#92400e';
      ind.innerHTML = curSys.isTpp
        ? '<i class="bi bi-exclamation-circle-fill"></i> Lengkapi seluruh 5 kolom Rekap SPM TPP (JUM.PEG, Bruto TPP, IWP 1%, PPH TPP, NETTO).'
        : '<i class="bi bi-exclamation-circle-fill"></i> Lengkapi seluruh 5 kolom Rekap SPM (JUM.PEG, 1%, 8%, PPH, Netto) agar status cocok terhitung akurat.';
    } else {
      ind.style.background = '#fef2f2';
      ind.style.border = '1px solid #fecaca';
      ind.style.color = '#991b1b';
      ind.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> TERDAPAT SELISIH — Periksa kolom yang bertanda merah di atas sebelum menyetujui SP2D.';
    }
  }

  function setRupiahInput(el, val) {
    if (!el) return;
    if (val === null || val === undefined || val === '') {
      el.value = '';
      return;
    }
    var n = Math.round(parseFloat(val) || 0);
    if (window.setRupiahValue) {
      window.setRupiahValue(el, n);
    } else {
      el.value = n;
    }
  }

  window.openVerifikasiModal = function (d) {
    var isTpp = !!parseInt(d.is_tpp || 0, 10);
    curSys = {
      isTpp: isTpp,
      emp:   parseInt(d.sys_employees || 0, 10) || 0,
      bruto: parseFloat(d.sys_bruto || 0) || 0,
      iwp1:  parseFloat(d.sys_iwp1 || 0) || 0,
      iwp8:  parseFloat(d.sys_iwp8 || 0) || 0,
      pph:   parseFloat(d.sys_pph || 0) || 0,
      amt:   parseFloat(d.sys_amount || 0) || 0
    };

    document.getElementById('vm_row_bruto').style.display = isTpp ? '' : 'none';
    document.getElementById('vm_row_iwp8').style.display  = isTpp ? 'none' : '';
    document.getElementById('vm_lbl_iwp1').textContent = isTpp ? 'IWP 1 %' : 'IWP 1%';
    document.getElementById('vm_lbl_pph').textContent  = isTpp ? 'PPH TPP' : 'PPH';

    document.getElementById('vm_type').value = d.payment_type || '';
    document.getElementById('vm_pid').value  = d.payment_id || '';
    document.getElementById('vm_kat_lbl').textContent = d.kategori_label || 'PPPK-PW';
    document.getElementById('vm_skpd').textContent = d.nama_skpd || '';
    document.getElementById('vm_meta').textContent = (d.type_label || '') + ' · ' + (d.periode || '') + ' · ' + (d.kode_sub_giat || '') + ' ' + (d.nama_sub_giat || '');

    document.getElementById('vm_sys_emp_lbl').textContent   = curSys.emp.toLocaleString('id-ID') + ' org';
    document.getElementById('vm_sys_bruto_lbl').textContent = fmtIDR(curSys.bruto);
    document.getElementById('vm_sys_iwp1_lbl').textContent  = fmtIDR(curSys.iwp1);
    document.getElementById('vm_sys_iwp8_lbl').textContent  = fmtIDR(curSys.iwp8);
    document.getElementById('vm_sys_pph_lbl').textContent   = fmtIDR(curSys.pph);
    document.getElementById('vm_sys_amt_lbl').textContent   = fmtIDR(curSys.amt);

    document.getElementById('vm_usulan_emp').value = (d.usulan_employees !== null && d.usulan_employees !== undefined) ? d.usulan_employees : '';
    setRupiahInput(document.getElementById('vm_usulan_bruto'), d.usulan_bruto);
    setRupiahInput(document.getElementById('vm_usulan_iwp1'),  d.usulan_iwp1);
    setRupiahInput(document.getElementById('vm_usulan_iwp8'),  d.usulan_iwp8);
    setRupiahInput(document.getElementById('vm_usulan_pph'),   d.usulan_pph);
    setRupiahInput(document.getElementById('vm_usulan_amt'),   d.usulan_amount);

    document.getElementById('vm_chk_dicetak').checked  = !!parseInt(d.chk_daftar_dicetak || 0, 10);
    document.getElementById('vm_chk_rekap').checked    = !!parseInt(d.chk_rekap_kwitansi || 0, 10);
    document.getElementById('vm_chk_sptjm').checked    = !!parseInt(d.chk_sptjm || 0, 10);
    document.getElementById('vm_chk_rekening').checked = !!parseInt(d.chk_rekening_valid || 0, 10);
    document.getElementById('vm_chk_sesuai').checked   = !!parseInt(d.chk_sesuai_sistem || 0, 10);
    document.getElementById('vm_chk_diterima').checked = !!parseInt(d.chk_berkas_diterima || 0, 10);

    document.getElementById('vm_status').value     = d.status_verifikasi || 'belum_dicek';
    document.getElementById('vm_tgl_terima').value = d.tgl_terima_berkas || '';
    document.getElementById('vm_no_spp').value     = d.no_spp || '';
    document.getElementById('vm_no_spm').value     = d.no_spm || '';
    document.getElementById('vm_no_sp2d').value    = d.no_sp2d || '';
    document.getElementById('vm_tgl_sp2d').value   = d.tgl_sp2d || '';
    document.getElementById('vm_catatan').value    = d.catatan || '';

    updateMatchIndicator();
    document.getElementById('verifikasiModal').classList.add('show');
  };

  ['vm_usulan_emp', 'vm_usulan_bruto', 'vm_usulan_iwp1', 'vm_usulan_iwp8', 'vm_usulan_pph', 'vm_usulan_amt'].forEach(function (id) {
    var el = document.getElementById(id);
    if (el) el.addEventListener('input', updateMatchIndicator);
  });

  var btnMatch = document.getElementById('vmBtnMatchSys');
  if (btnMatch) {
    btnMatch.addEventListener('click', function () {
      document.getElementById('vm_usulan_emp').value = curSys.emp;
      if (curSys.isTpp) {
        setRupiahInput(document.getElementById('vm_usulan_bruto'), curSys.bruto);
      } else {
        setRupiahInput(document.getElementById('vm_usulan_iwp8'), curSys.iwp8);
      }
      setRupiahInput(document.getElementById('vm_usulan_iwp1'), curSys.iwp1);
      setRupiahInput(document.getElementById('vm_usulan_pph'),  curSys.pph);
      setRupiahInput(document.getElementById('vm_usulan_amt'),  curSys.amt);
      var chkSesuai = document.getElementById('vm_chk_sesuai');
      if (chkSesuai) chkSesuai.checked = true;
      updateMatchIndicator();
    });
  }

  function syncBaselineFields() {
    var skpdSel = document.getElementById('bm_skpd');
    var wrap    = document.getElementById('bm_custom_wrap');
    if (skpdSel && wrap) {
      wrap.style.display = (parseInt(skpdSel.value || '0', 10) === 0) ? 'block' : 'none';
    }
    var katEl   = document.getElementById('bm_kategori');
    var katVal  = katEl ? katEl.value : 'pns';
    var isTpp   = (katVal === 'tpp_pns' || katVal === 'tpp_pppk');
    var brWrap  = document.getElementById('bm_bruto_wrap');
    var i8Wrap  = document.getElementById('bm_iwp8_wrap');
    var lIwp1   = document.getElementById('bm_lbl_iwp1');
    var lPph    = document.getElementById('bm_lbl_pph');
    if (brWrap) brWrap.style.display = isTpp ? '' : 'none';
    if (i8Wrap) i8Wrap.style.display = isTpp ? 'none' : '';
    if (lIwp1)  lIwp1.textContent = isTpp ? 'IWP 1 % (Rp)' : '1% (Rp)';
    if (lPph)   lPph.textContent  = isTpp ? 'PPH TPP (Rp)' : 'PPH (Rp)';
  }

  var bmSkpdEl = document.getElementById('bm_skpd');
  var bmKatEl  = document.getElementById('bm_kategori');
  if (bmSkpdEl) bmSkpdEl.addEventListener('change', syncBaselineFields);
  if (bmKatEl)  bmKatEl.addEventListener('change', syncBaselineFields);

  window.openBaselineModal = function (d) {
    var modal = document.getElementById('baselineManualModal');
    if (!modal) return;
    if (d) {
      document.getElementById('bm_title').textContent = 'Edit Nilai Dasar';
      document.getElementById('bm_id').value          = d.id || '';
      document.getElementById('bm_kategori').value    = d.kategori || 'pns';
      document.getElementById('bm_jenis').value       = d.jenis_gaji || 'gaji';
      document.getElementById('bm_month').value       = d.month || 1;
      document.getElementById('bm_skpd').value        = d.skpd_id || 0;
      document.getElementById('bm_custom').value      = d.nama_unit_custom || '';
      document.getElementById('bm_emp').value         = d.sys_employees || 0;
      setRupiahInput(document.getElementById('bm_bruto'), d.sys_bruto || 0);
      setRupiahInput(document.getElementById('bm_iwp1'),  d.sys_iwp1 || 0);
      setRupiahInput(document.getElementById('bm_iwp8'),  d.sys_iwp8 || 0);
      setRupiahInput(document.getElementById('bm_pph'),   d.sys_pph || 0);
      setRupiahInput(document.getElementById('bm_amt'),   d.sys_amount || 0);
    } else {
      document.getElementById('bm_title').textContent = 'Input Satuan Nilai Dasar (Gaji / TPP)';
      document.getElementById('bm_id').value          = '';
      document.getElementById('bm_kategori').value    = '<?= $curKat !== '' && $curKat !== 'pppk_pw' ? esc($curKat) : 'pns' ?>';
      document.getElementById('bm_jenis').value       = 'gaji';
      document.getElementById('bm_month').value       = <?= (int) ($filterMonth ?: date('n')) ?>;
      document.getElementById('bm_skpd').value        = '0';
      document.getElementById('bm_custom').value      = '';
      document.getElementById('bm_emp').value         = '0';
      setRupiahInput(document.getElementById('bm_bruto'), 0);
      setRupiahInput(document.getElementById('bm_iwp1'),  0);
      setRupiahInput(document.getElementById('bm_iwp8'),  0);
      setRupiahInput(document.getElementById('bm_pph'),   0);
      setRupiahInput(document.getElementById('bm_amt'),   0);
    }
    syncBaselineFields();
    modal.classList.add('show');
  };

  function updateTreeRowState(parentEl, open) {
    var key = parentEl.getAttribute('data-group');
    var children = document.querySelectorAll('tr.skpd-tree-child[data-parent="' + key + '"]');
    parentEl.classList.toggle('is-open', open);
    for (var i = 0; i < children.length; i++) {
      children[i].style.display = open ? 'table-row' : 'none';
    }
    var lbl = parentEl.querySelector('.tree-toggle-lbl');
    if (lbl) {
      lbl.innerHTML = open
        ? '<i class="bi bi-chevron-up"></i> Tutup'
        : '<i class="bi bi-list-nested"></i> Rincian (' + children.length + ')';
    }
  }

  window.toggleSkpdGroup = function (key, forceOpen) {
    var parentEl = document.querySelector('tr.skpd-tree-parent[data-group="' + key + '"]');
    if (!parentEl) return;
    var nextOpen = (typeof forceOpen === 'boolean') ? forceOpen : !parentEl.classList.contains('is-open');
    updateTreeRowState(parentEl, nextOpen);
  };

  window.expandAllSkpd = function (open) {
    var parents = document.querySelectorAll('tr.skpd-tree-parent');
    for (var i = 0; i < parents.length; i++) {
      updateTreeRowState(parents[i], !!open);
    }
  };

  window.setVerifView = function (mode) {
    var useTree  = (mode !== 'flat');
    var treeWrap = document.getElementById('verifTreeView');
    var flatWrap = document.getElementById('verifFlatView');
    var treeBtns = document.getElementById('treeActionBtns');
    var btnTree  = document.getElementById('btnViewTree');
    var btnFlat  = document.getElementById('btnViewFlat');

    if (treeWrap) treeWrap.style.display = useTree ? '' : 'none';
    if (flatWrap) flatWrap.style.display = useTree ? 'none' : '';
    if (treeBtns) treeBtns.style.display = useTree ? 'inline-flex' : 'none';

    if (btnTree) {
      btnTree.classList.toggle('btn-primary', useTree);
      btnTree.classList.toggle('btn-secondary', !useTree);
    }
    if (btnFlat) {
      btnFlat.classList.toggle('btn-primary', !useTree);
      btnFlat.classList.toggle('btn-secondary', useTree);
    }
    try {
      localStorage.setItem('verif_sp2d_view', useTree ? 'tree' : 'flat');
    } catch (e) {}
  };

  var savedView = 'tree';
  try {
    savedView = localStorage.getItem('verif_sp2d_view') || 'tree';
  } catch (e) {}
  window.setVerifView(savedView);

  window.toggleMobileFilter = function () {
    var body = document.getElementById('verifFilterBody');
    var chev = document.getElementById('verifFilterChevron');
    if (!body) return;
    var collapsed = body.classList.toggle('is-collapsed');
    if (chev) {
      chev.innerHTML = collapsed
        ? '<i class="bi bi-chevron-down"></i> Buka'
        : '<i class="bi bi-chevron-up"></i> Tutup';
    }
  };

  window.toggleMobileSkpd = function (key, forceOpen) {
    var card = document.querySelector('.m-skpd-card[data-mgroup="' + key + '"]');
    if (!card) return;
    var nextOpen = (typeof forceOpen === 'boolean') ? forceOpen : !card.classList.contains('is-open');
    card.classList.toggle('is-open', nextOpen);
    var lbl = card.querySelector('.m-toggle-lbl');
    if (lbl) {
      lbl.textContent = nextOpen ? 'Tutup' : 'Rincian';
    }
  };

  window.expandAllMobileSkpd = function (open) {
    var cards = document.querySelectorAll('.m-skpd-card');
    for (var i = 0; i < cards.length; i++) {
      cards[i].classList.toggle('is-open', !!open);
      var lbl = cards[i].querySelector('.m-toggle-lbl');
      if (lbl) lbl.textContent = open ? 'Tutup' : 'Rincian';
    }
  };

  var mobileSearchEl = document.getElementById('mobileSkpdSearch');
  if (mobileSearchEl) {
    mobileSearchEl.addEventListener('input', function () {
      var q = (mobileSearchEl.value || '').trim().toLowerCase();
      var cards = document.querySelectorAll('.m-skpd-card');
      var visibleCount = 0;
      for (var i = 0; i < cards.length; i++) {
        var hay = cards[i].getAttribute('data-search') || '';
        var show = (q === '' || hay.indexOf(q) !== -1);
        cards[i].style.display = show ? '' : 'none';
        if (show) visibleCount++;
      }
      var emptyMsg = document.getElementById('mobileSearchEmpty');
      if (emptyMsg) {
        emptyMsg.style.display = (visibleCount === 0 && cards.length > 0) ? 'block' : 'none';
      }
    });
  }
})();
</script>
<?= $this->endSection() ?>
