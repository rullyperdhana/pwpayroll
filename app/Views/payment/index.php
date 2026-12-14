<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $curView    = $viewMode ?? 'timeline';
  $baseFilter = array_filter([
      'skpd_id'     => $filterSkpd,
      'wf'          => $filterWorkflow ?? '',
      'sumber_dana' => $filterSumberDana ?? '',
      'q'           => $search,
      'per_page'    => $perPage ?? 25,
  ]);
  $timelineUrl = site_url('payment') . '?' . http_build_query(array_merge($baseFilter, ['view' => 'timeline']));
  $tableUrl    = site_url('payment') . '?' . http_build_query(array_merge($baseFilter, ['view' => 'table', 'month' => $filterMonth]));
?>

<style>
  .timeline-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
  }
  @media (max-width: 1200px) {
    .timeline-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  }
  @media (max-width: 900px) {
    .timeline-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 560px) {
    .timeline-grid { grid-template-columns: 1fr; }
  }
  .tl-card {
    background: var(--surface);
    border: 1px solid var(--border-soft);
    border-top: 3px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
    padding: 16px 18px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 12px;
    transition: transform .18s ease, box-shadow .18s ease;
    min-width: 0;
  }
  .tl-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow);
  }
  .tl-card.state-sp2d { border-top-color: var(--success); }
  .tl-card.state-prog { border-top-color: var(--accent); }
  .tl-card.state-empty { border-top-color: var(--border); opacity: 0.88; }

  .tl-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
  }
  .tl-month {
    font-size: 1rem;
    font-weight: 700;
    color: var(--text);
  }
  .tl-meta {
    display: flex;
    flex-direction: column;
    gap: 5px;
    font-size: 0.81rem;
    color: var(--text-2);
  }
  .tl-row {
    display: flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .tl-row i {
    font-size: 0.88rem;
    color: var(--text-3);
    flex-shrink: 0;
  }
  .tl-chips {
    display: flex;
    align-items: center;
    gap: 5px;
    margin-top: 3px;
    flex-wrap: wrap;
  }
  .tl-dot-chip {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: var(--accent-soft);
    color: var(--accent);
    border: 1px solid var(--accent-ring);
    display: grid;
    place-items: center;
    font-size: 0.65rem;
    font-weight: 700;
  }
  .tl-dot-chip.ok {
    background: var(--success-bg);
    color: var(--success);
    border-color: rgba(43, 147, 19, 0.25);
  }
  .tl-plus-chip {
    padding: 2px 8px;
    border-radius: 999px;
    background: var(--field);
    border: 1px solid var(--border);
    color: var(--text-3);
    font-size: 0.7rem;
    font-weight: 700;
  }
  .tl-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding-top: 6px;
  }
  .tl-btn-add {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    display: grid;
    place-items: center;
    background: var(--field);
    border: 1px solid var(--border);
    color: var(--accent);
    font-size: 1rem;
    font-weight: 700;
    flex-shrink: 0;
    transition: all .15s ease;
  }
  .tl-btn-add:hover {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
  }
</style>

<div class="page-header">
  <div>
    <h1 class="page-title">Timeline &amp; Daftar Pembayaran Gaji — TA <?= (int) $activeYear ?></h1>
    <p class="page-desc">Monitoring realisasi belanja gaji PPPK Paruh Waktu, potongan IWP 1%, dan status SP2D per bulan</p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
    <div style="display:inline-flex; background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-sm); padding:3px; gap:4px;">
      <a href="<?= $timelineUrl ?>" class="btn btn-sm <?= $curView === 'timeline' ? 'btn-primary' : 'btn-secondary' ?>" style="border:none;">
        <i class="bi bi-grid-fill"></i> Timeline 12 Bulan
      </a>
      <a href="<?= $tableUrl ?>" class="btn btn-sm <?= $curView === 'table' ? 'btn-primary' : 'btn-secondary' ?>" style="border:none;">
        <i class="bi bi-table"></i> Daftar Tabel
      </a>
    </div>
    <?php if (! empty($canVerify)): ?>
      <a href="<?= site_url('monitoring') ?>" class="btn btn-secondary"><i class="bi bi-calendar2-check"></i> Matriks Kepatuhan</a>
    <?php endif; ?>
    <?php if ($canAction('create', 'payment')): ?>
    <a href="<?= site_url('payment/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Buat Pembayaran
    </a>
    <?php endif; ?>
  </div>
</div>

<!-- Ringkasan KPI -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon indigo"><i class="bi bi-file-earmark-check"></i></div>
    <div>
      <div class="stat-value"><?= number_format((int) ($totalPayments ?? count($payments)), 0, ',', '.') ?></div>
      <div class="stat-label">Total Berkas SPJ Sesuai Filter</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon purple"><i class="bi bi-people"></i></div>
    <div>
      <div class="stat-value"><?= number_format((int) $sumEmployees, 0, ',', '.') ?></div>
      <div class="stat-label">Akumulasi Pegawai Dibayarkan</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon emerald"><i class="bi bi-cash-stack"></i></div>
    <div>
      <div class="stat-value nominal" title="<?= rupiah($sumAmount) ?>"><?= rupiah($sumAmount) ?></div>
      <div class="stat-label" title="Akumulasi Gaji Bersih Sesuai Filter">Akumulasi Gaji Bersih</div>
    </div>
  </div>
</div>

<!-- Filter Bar -->
<div class="card" style="padding:16px 20px; margin-bottom:20px;">
  <form method="get" action="<?= site_url('payment') ?>" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
    <input type="hidden" name="view" value="<?= esc($curView) ?>">

    <?php if ($curView === 'table'): ?>
    <div style="min-width:150px;">
      <label class="form-label">Bulan Gaji</label>
      <select name="month" class="form-select">
        <option value="">-- Semua Bulan --</option>
        <?php for ($m = 1; $m <= 12; $m++): ?>
          <option value="<?= $m ?>" <?= (int) $filterMonth === $m ? 'selected' : '' ?>><?= bulan_indo($m) ?></option>
        <?php endfor; ?>
      </select>
    </div>
    <?php endif; ?>

    <?php if (! empty($canFilterSkpd)): ?>
    <div style="flex:1; min-width:210px;">
      <label class="form-label">SKPD / Unit Kerja</label>
      <select name="skpd_id" class="form-select">
        <option value="">-- Semua SKPD --</option>
        <?php foreach ($skpdList as $s): ?>
          <option value="<?= (int) $s['id_skpd'] ?>" <?= (int) $filterSkpd === (int) $s['id_skpd'] ? 'selected' : '' ?>>
            <?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <div style="min-width:155px;">
      <label class="form-label">Status Pencairan</label>
      <select name="wf" class="form-select">
        <option value="">-- Semua Status --</option>
        <option value="draft" <?= ($filterWorkflow ?? '') === 'draft' ? 'selected' : '' ?>>Draft SKPD</option>
        <option value="verified" <?= ($filterWorkflow ?? '') === 'verified' ? 'selected' : '' ?>>Terverifikasi SKPD</option>
        <option value="sp2d" <?= ($filterWorkflow ?? '') === 'sp2d' ? 'selected' : '' ?>>SP2D Cair</option>
      </select>
    </div>

    <div style="min-width:145px;">
      <label class="form-label">Sumber Dana</label>
      <select name="sumber_dana" class="form-select">
        <option value="">-- Semua --</option>
        <option value="APBD" <?= ($filterSumberDana ?? '') === 'APBD' ? 'selected' : '' ?>>APBD (Kasda)</option>
        <option value="BLUD" <?= ($filterSumberDana ?? '') === 'BLUD' ? 'selected' : '' ?>>BLUD (RSUD)</option>
      </select>
    </div>

    <div style="flex:1; min-width:190px;">
      <label class="form-label">Cari Sub-Kegiatan / No. SP2D</label>
      <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" placeholder="Sub-kegiatan, penerima, atau No. SP2D...">
    </div>

    <div style="display:flex; gap:8px;">
      <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Terapkan</button>
      <?php if ($filterMonth || $filterSkpd || ! empty($filterWorkflow) || ! empty($filterSumberDana) || $search !== ''): ?>
        <a href="<?= site_url('payment?view=' . esc($curView)) ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<?php if ($curView === 'timeline'): ?>
<!-- TAMPILAN TIMELINE 12 BULAN (4x3 GRID SNEAT) -->
<div class="timeline-grid" style="margin-bottom:24px;">
  <?php for ($m = 1; $m <= 12; $m++):
    $tm      = $timelineMap[$m] ?? ['sub_keg_count' => 0, 'tx_count' => 0, 'total_amount' => 0, 'total_employees' => 0, 'total_iwp' => 0, 'sp2d_count' => 0, 'verified_count' => 0, 'draft_count' => 0];
    $subCnt  = (int) $tm['sub_keg_count'];
    $txCnt   = (int) $tm['tx_count'];
    $sp2dCnt = (int) $tm['sp2d_count'];
    $isEmpty = ($txCnt === 0);
    $allSp2d = ($txCnt > 0 && $sp2dCnt === $txCnt);

    $stateClass = $isEmpty ? 'state-empty' : ($allSp2d ? 'state-sp2d' : 'state-prog');
    $badgeClass = $isEmpty ? 'badge-warning' : ($allSp2d ? 'badge-success' : 'badge-info');
    $detailUrl  = site_url('payment') . '?' . http_build_query(array_merge($baseFilter, ['view' => 'table', 'month' => $m]));
    $createUrl  = site_url('payment/create?month=' . $m);
  ?>
  <div class="tl-card <?= $stateClass ?>">
    <div>
      <div class="tl-head">
        <div class="tl-month"><?= bulan_indo($m) ?></div>
        <span class="badge <?= $badgeClass ?>" style="font-size:0.68rem; text-transform:uppercase; letter-spacing:0.4px;">
          <?= number_format($subCnt, 0, ',', '.') ?> SUB KEG.
        </span>
      </div>

      <div class="tl-meta" style="margin-top:12px;">
        <div class="tl-row">
          <i class="bi bi-wallet2"></i>
          <span>Total: <strong style="color:var(--text);"><?= rupiah($tm['total_amount']) ?></strong></span>
        </div>
        <div class="tl-row">
          <i class="bi bi-heart-pulse" style="color:var(--error);"></i>
          <span style="color:var(--error); font-weight:600;">IWP: <strong><?= rupiah($tm['total_iwp']) ?></strong></span>
        </div>
        <div class="tl-row">
          <i class="bi bi-people"></i>
          <span>Pegawai: <strong style="color:var(--text);"><?= number_format((int) $tm['total_employees'], 0, ',', '.') ?> orang</strong></span>
        </div>
        <div style="margin-top:3px;">
          <div style="font-size:0.74rem; color:var(--text-3); display:flex; align-items:center; gap:5px;">
            <i class="bi bi-diagram-3"></i> Sub Kegiatan &amp; Status:
          </div>
          <div class="tl-chips">
            <?php if ($isEmpty): ?>
              <span class="tl-plus-chip">Belum ada realisasi</span>
            <?php else: ?>
              <?php if ($sp2dCnt > 0): ?>
                <span class="badge badge-success" style="font-size:0.65rem;"><?= $sp2dCnt ?> SP2D</span>
              <?php endif; ?>
              <?php if ((int) $tm['verified_count'] > 0): ?>
                <span class="badge badge-info" style="font-size:0.65rem;"><?= (int) $tm['verified_count'] ?> Verif</span>
              <?php endif; ?>
              <?php if ((int) $tm['draft_count'] > 0): ?>
                <span class="badge badge-warning" style="font-size:0.65rem;"><?= (int) $tm['draft_count'] ?> Draft</span>
              <?php endif; ?>
              <?php if ($subCnt > 3): ?>
                <span class="tl-plus-chip">+<?= number_format($subCnt - 3, 0, ',', '.') ?></span>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="tl-actions">
      <a href="<?= $detailUrl ?>" class="btn btn-sm <?= $allSp2d ? 'btn-success' : ($isEmpty ? 'btn-secondary' : 'btn-primary') ?>" style="flex:1; justify-content:center;">
        <i class="bi bi-eye"></i> Lihat Detail
      </a>
      <?php if ($canAction('create', 'payment')): ?>
      <a href="<?= $createUrl ?>" class="tl-btn-add" title="Buat Pembayaran Gaji Bulan <?= bulan_indo($m) ?>">
        <i class="bi bi-plus-lg"></i>
      </a>
      <?php endif; ?>
    </div>
  </div>
  <?php endfor; ?>
</div>

<?php else: ?>
<!-- TAMPILAN TABEL DAFTAR PEMBAYARAN -->
<div class="card">
  <?php if ($filterMonth): ?>
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px; padding-bottom:12px; border-bottom:1px solid var(--border-soft);">
      <div style="font-weight:700; font-size:0.96rem; color:var(--text);">
        <i class="bi bi-calendar-check" style="color:var(--accent);"></i>
        Rincian Pembayaran Bulan <strong><?= bulan_indo((int) $filterMonth) ?> <?= (int) $activeYear ?></strong>
      </div>
      <a href="<?= $timelineUrl ?>" class="btn btn-sm btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Timeline 12 Bulan
      </a>
    </div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:45px;">No</th>
          <th>Periode &amp; Tgl Bayar</th>
          <th>SKPD &amp; RKA Sub-Kegiatan</th>
          <th>Status &amp; SP2D</th>
          <th class="text-center">Pegawai</th>
          <th class="text-right">Total Bersih</th>
          <th class="text-center">Dokumen &amp; Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($payments)): ?>
        <tr>
          <td colspan="7" class="text-center" style="padding:28px; color:var(--text-3);">Belum ada data pembayaran gaji yang sesuai filter.</td>
        </tr>
        <?php else: ?>
          <?php foreach ($payments as $i => $p): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td>
              <span class="badge badge-info"><?= bulan_indo((int) $p['month']) ?> <?= (int) $p['year'] ?></span>
              <div style="font-size:0.76rem; color:var(--text-3); margin-top:4px;">
                <i class="bi bi-calendar3"></i> <?= tgl_indo($p['payment_date']) ?>
              </div>
            </td>
            <td>
              <div style="font-weight:700; font-size:0.83rem;">
                <?= esc($p['nama_skpd']) ?>
                <?php if (($p['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
                  <span class="badge" style="background:var(--info-bg); color:#0097B8; font-size:0.63rem; margin-left:4px;">BLUD</span>
                <?php else: ?>
                  <span class="badge badge-info" style="font-size:0.63rem; margin-left:4px;">APBD</span>
                <?php endif; ?>
              </div>
              <div style="font-size:0.77rem; color:var(--text-2);"><?= esc($p['kode_sub_giat']) ?> — <?= esc($p['nama_sub_giat']) ?></div>
            </td>
            <td>
              <?= workflow_badge($p['workflow_status'] ?? 'draft') ?>
              <?php if (! empty($p['no_sp2d'])): ?>
                <div style="font-size:0.73rem; color:var(--text-2); margin-top:3px;">SP2D: <code><?= esc($p['no_sp2d']) ?></code></div>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <span class="badge badge-success"><?= (int) $p['total_employees'] ?> org</span>
            </td>
            <td class="text-right" style="font-weight:800; color:var(--text);"><?= rupiah($p['total_amount']) ?></td>
            <td class="text-center">
              <div style="display:inline-flex; gap:5px; flex-wrap:wrap; justify-content:center;">
                <a href="<?= site_url('payment/detail/' . $p['id']) ?>" class="btn btn-sm btn-primary" title="Lihat Rincian & SP2D">
                  <i class="bi bi-eye"></i> Rincian
                </a>
                <?php if ($canAction('export', 'payment')): ?>
                <a href="<?= site_url('payment/export-bank/' . $p['id']) ?>" class="btn btn-sm btn-success" title="Unduh File CMS Payroll Bank Kalsel">
                  <i class="bi bi-bank"></i> CMS
                </a>
                <a href="<?= site_url('payment/print-daftar/' . $p['id']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Daftar Gaji">
                  <i class="bi bi-printer"></i>
                </a>
                <a href="<?= site_url('payment/print-rekap/' . $p['id']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Rekap Gaji (Kulit Gaji)">
                  <i class="bi bi-file-earmark-text"></i>
                </a>
                <a href="<?= site_url('payment/print-checklist/' . $p['id']) ?>" target="_blank" class="btn btn-sm btn-secondary" style="color:var(--success);" title="Cetak Ceklist Kelengkapan Berkas">
                  <i class="bi bi-check2-square"></i>
                </a>
                <?php endif; ?>
                <?php if (($p['workflow_status'] ?? 'draft') !== 'sp2d' && $canAction('delete', 'payment')): ?>
                <form action="<?= site_url('payment/delete/' . $p['id']) ?>" method="post" onsubmit="return confirm('Hapus daftar pembayaran gaji bulan <?= bulan_indo((int) $p['month']) ?> ini?');" style="margin:0;">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if (! empty($pager) && $pager->getPageCount('default') > 0): ?>
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-top:16px; padding-top:12px; border-top:1px solid var(--border-soft);">
    <div style="font-size:0.84rem; color:var(--text-2);">
      Menampilkan <?= count($payments) ?> dari total <strong><?= number_format((int) ($totalPayments ?? count($payments)), 0, ',', '.') ?></strong> berkas pembayaran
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
<?php endif; ?>
<?= $this->endSection() ?>
