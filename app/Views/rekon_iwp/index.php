<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $activeUmr = \App\Libraries\TaxCalculator::getActiveUmr();
  $activeCap = \App\Libraries\TaxCalculator::getActiveBpjsCap();
  $jkkRate   = (float) ($summary['jkk_rate'] ?? \App\Libraries\TaxCalculator::getActiveJkkRate());
  $jkmRate   = (float) ($summary['jkm_rate'] ?? \App\Libraries\TaxCalculator::getActiveJkmRate());
  $jkkLbl    = rtrim(rtrim(number_format($jkkRate, 2, ',', ''), '0'), ',') . '%';
  $jkmLbl    = rtrim(rtrim(number_format($jkmRate, 2, ',', ''), '0'), ',') . '%';
  $srcLabels = [
      'all'     => 'Semua Jenis (Gaji Bulanan & Gaji Susulan)',
      'payment' => 'Gaji Bulanan (Rutin)',
      'susulan' => 'Gaji Susulan / Rapel',
  ];
  $curSrcLabel = $srcLabels[$filter['source'] ?? 'all'] ?? $srcLabels['all'];
?>

<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-shield-check" style="color:var(--accent);"></i> Laporan &amp; Rekonsiliasi IWP BPJS Kesehatan &amp; JKK/JKM</h1>
    <p class="page-desc">
      Rekonsiliasi iuran <strong>BPJS Kesehatan</strong> (IWP 1% Pegawai + BPJS 4% Pemda) serta <strong>JKK <?= esc($jkkLbl) ?> &amp; JKM <?= esc($jkmLbl) ?></strong> (100% beban Pemda) dipisah per bulan pembayaran dan jenis gaji.
    </p>
  </div>
  <?php if ($canAction('export', 'rekon-iwp')): ?>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <a href="<?= site_url('rekon-iwp/print?' . http_build_query($filter)) ?>" target="_blank" class="btn btn-secondary">
      <i class="bi bi-printer"></i> Cetak Rekon BPJS (A4)
    </a>
    <a href="<?= site_url('rekon-iwp/print?' . http_build_query(array_merge($filter, ['doc' => 'jkk']))) ?>" target="_blank" class="btn btn-warning" style="color:#fff;">
      <i class="bi bi-printer-fill"></i> Cetak Rekon JKK/JKM (A4)
    </a>
    <a href="<?= site_url('rekon-iwp/export?' . http_build_query(array_merge($filter, ['export_mode' => 'skpd']))) ?>" class="btn btn-primary">
      <i class="bi bi-file-earmark-spreadsheet"></i> CSV per SKPD
    </a>
    <a href="<?= site_url('rekon-iwp/export?' . http_build_query(array_merge($filter, ['export_mode' => 'jabatan']))) ?>" class="btn btn-outline-primary">
      <i class="bi bi-diagram-3"></i> CSV per Jabatan
    </a>
  </div>
  <?php endif; ?>
</div>

<!-- Info Regulasi & Referensi UMR Aktif -->
<div class="alert alert-info" style="margin-bottom:18px; align-items:flex-start;">
  <i class="bi bi-info-circle-fill" style="font-size:1.05rem; margin-top:2px;"></i>
  <div style="font-size:0.83rem; line-height:1.5;">
    <strong>Acuan Perhitungan Aktif:</strong>
    UMR Acuan BPJS <strong>Rp <?= number_format($activeUmr, 0, ',', '.') ?></strong> (IWP 1% Min <strong>Rp <?= number_format(round($activeUmr * 0.01), 0, ',', '.') ?></strong>), Plafon Maksimal <strong>Rp <?= number_format($activeCap, 0, ',', '.') ?></strong>, Kontribusi <strong>4% Pemda = 4 &times; IWP 1%</strong>; serta <strong>JKK <?= esc($jkkLbl) ?></strong> &amp; <strong>JKM <?= esc($jkmLbl) ?></strong> dari <strong>Gaji Pokok</strong> (100% beban Pemda, tidak memotong gaji bersih pegawai — tarif dapat diubah di <em>Pengaturan &rarr; Kebijakan</em>).
  </div>
</div>

<!-- Filter Card (Sneat Theme) -->
<div class="sneat-card" style="padding:18px 20px; margin-bottom:20px; height:auto;">
  <form method="get" action="<?= site_url('rekon-iwp') ?>">
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(165px, 1fr)); gap:12px; align-items:flex-end;">
      <div class="form-group" style="margin:0;">
        <label class="form-label">Tahun Anggaran</label>
        <select name="year" class="form-select">
          <?php for ($y = 2028; $y >= 2026; $y--): ?>
            <option value="<?= $y ?>" <?= (int) $filter['year'] === $y ? 'selected' : '' ?>>TA <?= $y ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <div class="form-group" style="margin:0;">
        <label class="form-label">Bulan Pembayaran</label>
        <select name="month" class="form-select">
          <option value="0" <?= (int) $filter['month'] === 0 ? 'selected' : '' ?>>-- Semua Bulan (Per Bulan) --</option>
          <?php for ($m = 1; $m <= 12; $m++): ?>
            <option value="<?= $m ?>" <?= (int) $filter['month'] === $m ? 'selected' : '' ?>><?= bulan_indo($m) ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <div class="form-group" style="margin:0;">
        <label class="form-label">Jenis Gaji</label>
        <select name="source" class="form-select">
          <option value="all" <?= ($filter['source'] ?? 'all') === 'all' ? 'selected' : '' ?>>Semua (Bulanan &amp; Susulan)</option>
          <option value="payment" <?= ($filter['source'] ?? '') === 'payment' ? 'selected' : '' ?>>Gaji Bulanan (Rutin)</option>
          <option value="susulan" <?= ($filter['source'] ?? '') === 'susulan' ? 'selected' : '' ?>>Gaji Susulan / Rapel</option>
        </select>
      </div>

      <div class="form-group" style="margin:0;">
        <label class="form-label">SKPD / Unit Kerja</label>
        <select name="skpd_id" class="form-select">
          <option value="0">-- Semua SKPD Pemprov Kalsel --</option>
          <?php foreach ($skpdList as $s): ?>
            <option value="<?= (int) $s['id_skpd'] ?>" <?= (int) $filter['skpd_id'] === (int) $s['id_skpd'] ? 'selected' : '' ?>>
              <?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group" style="margin:0;">
        <label class="form-label">Status SP2D</label>
        <select name="status" class="form-select">
          <option value="all" <?= $filter['status'] === 'all' ? 'selected' : '' ?>>Semua Status</option>
          <option value="sp2d" <?= $filter['status'] === 'sp2d' ? 'selected' : '' ?>>Hanya SP2D Cair</option>
          <option value="verified" <?= $filter['status'] === 'verified' ? 'selected' : '' ?>>Terverifikasi SKPD</option>
          <option value="draft" <?= $filter['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
        </select>
      </div>

      <div class="form-group" style="margin:0;">
        <label class="form-label">Sumber Dana</label>
        <select name="sumber_dana" class="form-select">
          <option value="all" <?= ($filter['sumber_dana'] ?? 'all') === 'all' ? 'selected' : '' ?>>Semua (APBD &amp; BLUD)</option>
          <option value="APBD" <?= ($filter['sumber_dana'] ?? '') === 'APBD' ? 'selected' : '' ?>>APBD (Kasda)</option>
          <option value="BLUD" <?= ($filter['sumber_dana'] ?? '') === 'BLUD' ? 'selected' : '' ?>>BLUD (RSUD)</option>
        </select>
      </div>

      <div style="display:flex; gap:6px;">
        <button type="submit" class="btn btn-primary" style="flex:1; justify-content:center;">
          <i class="bi bi-funnel"></i> Filter
        </button>
        <a href="<?= site_url('rekon-iwp') ?>" class="btn btn-secondary" title="Reset Filter">
          <i class="bi bi-arrow-clockwise"></i>
        </a>
      </div>
    </div>
  </form>
</div>

<!-- KPI Summary Cards (Sneat Dashboard Style) -->
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:16px; margin-bottom:22px;">
  <div class="sneat-kpi-card">
    <div class="sneat-kpi-top">
      <div class="sneat-avatar-box" style="background:var(--accent-soft); color:var(--accent);">
        <i class="bi bi-people-fill"></i>
      </div>
      <span class="badge badge-info" style="font-size:0.7rem;"><?= (int) ($summary['total_periode'] ?? 0) ?> Periode</span>
    </div>
    <div>
      <div style="font-size:0.8rem; font-weight:600; color:var(--text-3); margin-bottom:4px;">Total Jiwa Pegawai</div>
      <div style="font-size:1.35rem; font-weight:700; color:var(--text); line-height:1.2;">
        <?= number_format($summary['total_jiwa'], 0, ',', '.') ?> <span style="font-size:0.82rem; font-weight:500; color:var(--text-3);">Orang</span>
      </div>
      <div class="kpi-sub-ellipsis" style="margin-top:6px;">Dari <?= (int) $summary['total_skpd'] ?> SKPD &bull; <?= (int) $summary['total_jabatan'] ?> Jabatan</div>
    </div>
  </div>

  <div class="sneat-kpi-card">
    <div class="sneat-kpi-top">
      <div class="sneat-avatar-box" style="background:var(--info-bg); color:#0097B8;">
        <i class="bi bi-wallet2"></i>
      </div>
    </div>
    <div>
      <div style="font-size:0.8rem; font-weight:600; color:var(--text-3); margin-bottom:4px;">Dasar Penghasilan (Bruto)</div>
      <div class="kpi-nominal" style="color:var(--text);" title="<?= rupiah($summary['total_bruto']) ?>"><?= rupiah($summary['total_bruto']) ?></div>
      <div class="kpi-sub-ellipsis" style="margin-top:6px;">Akumulasi bruto sesuai filter</div>
    </div>
  </div>

  <div class="sneat-kpi-card">
    <div class="sneat-kpi-top">
      <div class="sneat-avatar-box" style="background:var(--error-bg); color:var(--error);">
        <i class="bi bi-person-dash-fill"></i>
      </div>
    </div>
    <div>
      <div style="font-size:0.8rem; font-weight:600; color:var(--text-3); margin-bottom:4px;">IWP 1% (Pegawai)</div>
      <div class="kpi-nominal" style="color:var(--error);" title="<?= rupiah($summary['total_iwp_peg']) ?>"><?= rupiah($summary['total_iwp_peg']) ?></div>
      <div class="kpi-sub-ellipsis" style="margin-top:6px;">Dipotong langsung dari gaji</div>
    </div>
  </div>

  <div class="sneat-kpi-card">
    <div class="sneat-kpi-top">
      <div class="sneat-avatar-box" style="background:var(--accent-soft); color:var(--accent);">
        <i class="bi bi-building-check"></i>
      </div>
    </div>
    <div>
      <div style="font-size:0.8rem; font-weight:600; color:var(--text-3); margin-bottom:4px;">BPJS 4% (Pemda / 4&times;1%)</div>
      <div class="kpi-nominal" style="color:var(--accent);" title="<?= rupiah($summary['total_iwp_pemda']) ?>"><?= rupiah($summary['total_iwp_pemda']) ?></div>
      <div class="kpi-sub-ellipsis" style="margin-top:6px;">4 &times; pembayaran IWP 1% pegawai</div>
    </div>
  </div>

  <div class="sneat-kpi-card">
    <div class="sneat-kpi-top">
      <div class="sneat-avatar-box" style="background:var(--success-bg); color:var(--success);">
        <i class="bi bi-heart-pulse-fill"></i>
      </div>
    </div>
    <div>
      <div style="font-size:0.8rem; font-weight:600; color:var(--text-3); margin-bottom:4px;">Total Iuran 5% (BPJS)</div>
      <div class="kpi-nominal" style="color:var(--success);" title="<?= rupiah($summary['grand_total_5']) ?>"><?= rupiah($summary['grand_total_5']) ?></div>
      <div class="kpi-sub-ellipsis" style="margin-top:6px;">Total setoran ke BPJS Kesehatan</div>
    </div>
  </div>
</div>

<!-- KPI Summary Cards JKK & JKM (100% Beban Pemda) -->
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px; margin-bottom:22px;">
  <div class="sneat-kpi-card" style="border-left:3px solid #D97706;">
    <div class="sneat-kpi-top">
      <div class="sneat-avatar-box" style="background:#FEF3C7; color:#D97706;">
        <i class="bi bi-shield-plus"></i>
      </div>
      <span class="badge badge-warning" style="font-size:0.7rem;">Beban Pemda</span>
    </div>
    <div>
      <div style="font-size:0.8rem; font-weight:600; color:var(--text-3); margin-bottom:4px;">Iuran JKK (<?= esc($jkkLbl) ?>)</div>
      <div class="kpi-nominal" style="color:#D97706;" title="<?= rupiah($summary['total_jkk'] ?? 0) ?>"><?= rupiah($summary['total_jkk'] ?? 0) ?></div>
      <div class="kpi-sub-ellipsis" style="margin-top:6px;"><?= esc($jkkLbl) ?> &times; Gaji Pokok (<?= rupiah($summary['total_gapok'] ?? 0) ?>)</div>
    </div>
  </div>

  <div class="sneat-kpi-card" style="border-left:3px solid #EA580C;">
    <div class="sneat-kpi-top">
      <div class="sneat-avatar-box" style="background:#FFEDD5; color:#EA580C;">
        <i class="bi bi-umbrella-fill"></i>
      </div>
      <span class="badge badge-warning" style="font-size:0.7rem;">Beban Pemda</span>
    </div>
    <div>
      <div style="font-size:0.8rem; font-weight:600; color:var(--text-3); margin-bottom:4px;">Iuran JKM (<?= esc($jkmLbl) ?>)</div>
      <div class="kpi-nominal" style="color:#EA580C;" title="<?= rupiah($summary['total_jkm'] ?? 0) ?>"><?= rupiah($summary['total_jkm'] ?? 0) ?></div>
      <div class="kpi-sub-ellipsis" style="margin-top:6px;"><?= esc($jkmLbl) ?> &times; Gaji Pokok (tidak potong gaji)</div>
    </div>
  </div>

  <div class="sneat-kpi-card" style="border-left:3px solid #0D9488;">
    <div class="sneat-kpi-top">
      <div class="sneat-avatar-box" style="background:#CCFBF1; color:#0D9488;">
        <i class="bi bi-cash-coin"></i>
      </div>
      <span class="badge badge-success" style="font-size:0.7rem;">JKK + JKM</span>
    </div>
    <div>
      <div style="font-size:0.8rem; font-weight:600; color:var(--text-3); margin-bottom:4px;">Total Pembayaran JKK &amp; JKM</div>
      <div class="kpi-nominal" style="color:#0D9488;" title="<?= rupiah($summary['grand_total_jkk_jkm'] ?? 0) ?>"><?= rupiah($summary['grand_total_jkk_jkm'] ?? 0) ?></div>
      <div class="kpi-sub-ellipsis" style="margin-top:6px;">Total setoran JKK + JKM Pemda</div>
    </div>
  </div>
</div>

<!-- Grafik Batang Bertumpuk: Tren Iuran BPJS & JKK/JKM per Bulan & Jenis Gaji -->
<?php
  $chartLabels = [];
  $chartIwp1   = [];
  $chartBpjs4  = [];
  $chartJkk    = [];
  $chartJkm    = [];
  foreach (($rekapPeriode ?? []) as $rp) {
      $shortMon      = mb_substr(bulan_indo((int) $rp['month']), 0, 3);
      $shortType     = ($rp['source_key'] ?? '') === 'susulan' ? 'Susulan' : 'Bulanan';
      $chartLabels[] = $shortMon . ' ' . (int) $rp['year'] . ' (' . $shortType . ')';
      $chartIwp1[]   = round((float) $rp['iwp_pegawai']);
      $chartBpjs4[]  = round((float) $rp['iwp_pemda']);
      $chartJkk[]    = round((float) ($rp['jkk'] ?? 0));
      $chartJkm[]    = round((float) ($rp['jkm'] ?? 0));
  }
?>
<div class="sneat-card" style="padding:18px 22px; margin-bottom:20px; height:auto;">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:8px;">
    <div>
      <h3 style="font-size:1.02rem; font-weight:700; margin:0; color:var(--text);">
        <i class="bi bi-bar-chart-fill" style="color:var(--accent); margin-right:6px;"></i>Tren Iuran BPJS Kesehatan &amp; JKK/JKM per Bulan &amp; Jenis Gaji
      </h3>
      <div style="font-size:0.77rem; color:var(--text-3); margin-top:2px;">
        Perbandingan <strong>IWP 1%</strong>, <strong>BPJS 4% Pemda</strong>, <strong>JKK <?= esc($jkkLbl) ?></strong>, dan <strong>JKM <?= esc($jkmLbl) ?></strong> — TA <?= (int) $filter['year'] ?>
      </div>
    </div>
    <span class="badge badge-info" style="font-size:0.72rem;"><?= count($chartLabels) ?> Periode</span>
  </div>
  <?php if (empty($chartLabels)): ?>
    <div style="padding:36px 16px; text-align:center; color:var(--text-3); font-size:0.84rem;">
      <i class="bi bi-bar-chart" style="font-size:1.8rem; display:block; margin-bottom:6px; opacity:0.5;"></i>
      Belum ada data pembayaran pada periode filter ini untuk ditampilkan pada grafik.
    </div>
  <?php else: ?>
    <div id="rekonBpjsBarChart" style="width:100%; height:280px;"></div>
  <?php endif; ?>
</div>

<!-- Tabbed Rekon Card (Sneat Style) -->
<div class="sneat-card" style="padding:0; overflow:hidden; height:auto;">
  <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border); padding:14px 20px; flex-wrap:wrap; gap:10px;">
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <button type="button" class="btn btn-sm btn-primary" id="btnTabPeriode" onclick="switchTab('periode')">
        <i class="bi bi-calendar3"></i> Per Bulan &amp; Jenis Gaji (<?= count($rekapPeriode ?? []) ?>)
      </button>
      <button type="button" class="btn btn-sm btn-secondary" id="btnTabSkpd" onclick="switchTab('skpd')">
        <i class="bi bi-buildings"></i> Per SKPD (<?= count($rekapSkpd) ?>)
      </button>
      <button type="button" class="btn btn-sm btn-secondary" id="btnTabJabatan" onclick="switchTab('jabatan')">
        <i class="bi bi-diagram-3"></i> Per Jabatan (<?= count($rekapJabatan) ?>)
      </button>
      <button type="button" class="btn btn-sm btn-secondary" id="btnTabJkk" onclick="switchTab('jkk')">
        <i class="bi bi-shield-plus"></i> Pembayaran JKK &amp; JKM
      </button>
    </div>
    <div style="font-size:0.79rem; color:var(--text-3);">
      <strong>TA <?= (int) $filter['year'] ?></strong>
      &middot; <?= $filter['month'] > 0 ? 'Bulan ' . bulan_indo((int) $filter['month']) : 'Dipisah per Bulan' ?>
      &middot; <?= esc($curSrcLabel) ?>
    </div>
  </div>

  <!-- TAB 1: REKAPITULASI PER BULAN & JENIS GAJI -->
  <div id="tabContentPeriode" style="display:block;">
    <div class="table-responsive">
      <table class="table" style="margin:0;">
        <thead>
          <tr>
            <th style="width:45px;">No</th>
            <th>Bulan Pembayaran</th>
            <th>Jenis Gaji</th>
            <th class="text-center">Jumlah SKPD</th>
            <th class="text-center">Jumlah Jiwa</th>
            <th class="text-right">Penghasilan Bruto</th>
            <th class="text-right" style="color:var(--error);">IWP 1% (Pegawai)</th>
            <th class="text-right" style="color:var(--accent);">BPJS 4% (Pemda)</th>
            <th class="text-right" style="color:var(--success);">Total 5% (BPJS)</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rekapPeriode)): ?>
            <tr>
              <td colspan="9" class="text-center" style="padding:32px; color:var(--text-3);">
                <i class="bi bi-inbox" style="font-size:2rem; display:block; margin-bottom:6px;"></i>
                Tidak ada data pembayaran yang sesuai dengan kriteria filter.
              </td>
            </tr>
          <?php else: ?>
            <?php
              $noP = 1;
              $totPegP = 0; $totBrP = 0; $totIwp1P = 0; $totIwp4P = 0; $totIwp5P = 0;
              foreach ($rekapPeriode as $rp):
                $totPegP  += $rp['count'];
                $totBrP   += $rp['bruto'];
                $totIwp1P += $rp['iwp_pegawai'];
                $totIwp4P += $rp['iwp_pemda'];
                $totIwp5P += $rp['total_iuran'];
            ?>
            <tr>
              <td><?= $noP++ ?></td>
              <td>
                <a href="<?= site_url('rekon-iwp?' . http_build_query(array_merge($filter, ['month' => $rp['month'], 'source' => $rp['source_key']]))) ?>" style="font-weight:700; color:var(--text); text-decoration:none;">
                  <?= bulan_indo((int) $rp['month']) ?> <?= (int) $rp['year'] ?>
                </a>
              </td>
              <td>
                <?php if ($rp['source_key'] === 'susulan'): ?>
                  <span class="badge badge-warning"><i class="bi bi-clock-history"></i> <?= esc($rp['source_type']) ?></span>
                <?php else: ?>
                  <span class="badge badge-info"><i class="bi bi-cash-stack"></i> <?= esc($rp['source_type']) ?></span>
                <?php endif; ?>
              </td>
              <td class="text-center"><span class="badge" style="background:var(--field); color:var(--text-2); border:1px solid var(--border);"><?= (int) $rp['skpd_count'] ?> SKPD</span></td>
              <td class="text-center"><span class="badge badge-info"><?= number_format($rp['count'], 0, ',', '.') ?> org</span></td>
              <td class="text-right"><?= rupiah($rp['bruto']) ?></td>
              <td class="text-right" style="font-weight:700; color:var(--error);"><?= rupiah($rp['iwp_pegawai']) ?></td>
              <td class="text-right" style="color:var(--accent); font-weight:600;"><?= rupiah($rp['iwp_pemda']) ?></td>
              <td class="text-right" style="font-weight:800; color:var(--success);"><?= rupiah($rp['total_iuran']) ?></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
        <?php if (! empty($rekapPeriode)): ?>
        <tfoot>
          <tr style="background:var(--field); font-weight:800;">
            <td colspan="4" class="text-right">TOTAL KESELURUHAN</td>
            <td class="text-center"><span class="badge badge-success"><?= number_format($totPegP, 0, ',', '.') ?> baris</span></td>
            <td class="text-right"><?= rupiah($totBrP) ?></td>
            <td class="text-right" style="color:var(--error);"><?= rupiah($totIwp1P) ?></td>
            <td class="text-right" style="color:var(--accent);"><?= rupiah($totIwp4P) ?></td>
            <td class="text-right" style="color:var(--success);"><?= rupiah($totIwp5P) ?></td>
          </tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>
  </div>

  <!-- TAB 2: REKAPITULASI PER SKPD (DIPISAH PER BULAN & JENIS GAJI) -->
  <div id="tabContentSkpd" style="display:none;">
    <div class="table-responsive">
      <table class="table" style="margin:0;">
        <thead>
          <tr>
            <th style="width:40px;">No</th>
            <th style="width:120px;">Bulan</th>
            <th style="width:115px;">Jenis Gaji</th>
            <th>SKPD / Unit Kerja</th>
            <th class="text-center" style="width:80px;">Jiwa</th>
            <th class="text-right">Penghasilan Bruto</th>
            <th class="text-right" style="color:var(--error);">IWP 1%</th>
            <th class="text-right" style="color:var(--accent);">BPJS 4% Pemda</th>
            <th class="text-right" style="color:var(--success);">Total 5%</th>
            <th class="text-center" style="width:105px;">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rekapSkpd)): ?>
            <tr>
              <td colspan="10" class="text-center" style="padding:32px; color:var(--text-3);">
                Tidak ada data pembayaran SKPD yang sesuai filter.
              </td>
            </tr>
          <?php else: ?>
            <?php
              $noS = 1;
              $totPegS = 0; $totBrutoS = 0; $totIwpPegS = 0; $totIwpPemS = 0; $totIuranS = 0;
              foreach ($rekapSkpd as $rs):
                $totPegS    += $rs['count'];
                $totBrutoS  += $rs['bruto'];
                $totIwpPegS += $rs['iwp_pegawai'];
                $totIwpPemS += $rs['iwp_pemda'];
                $totIuranS  += $rs['total_iuran'];
            ?>
            <tr>
              <td><?= $noS++ ?></td>
              <td style="font-weight:600; white-space:nowrap;"><?= bulan_indo((int) $rs['month']) ?> <?= (int) $rs['year'] ?></td>
              <td>
                <?php if (($rs['source_key'] ?? '') === 'susulan'): ?>
                  <span class="badge badge-warning" style="font-size:0.7rem;">Gaji Susulan</span>
                <?php else: ?>
                  <span class="badge badge-info" style="font-size:0.7rem;">Gaji Bulanan</span>
                <?php endif; ?>
              </td>
              <td>
                <div style="font-weight:700;"><?= esc($rs['nama_skpd']) ?>
                  <span class="badge <?= ($rs['sumber_dana'] ?? 'APBD') === 'BLUD' ? 'badge-warning' : 'badge-info' ?>" style="font-size:0.62rem; padding:1px 5px; margin-left:4px;"><?= esc($rs['sumber_dana'] ?? 'APBD') ?></span>
                </div>
                <div style="font-size:0.74rem; color:var(--text-3);"><code><?= esc($rs['kode_skpd']) ?></code></div>
              </td>
              <td class="text-center"><span class="badge badge-info"><?= $rs['count'] ?> org</span></td>
              <td class="text-right"><?= rupiah($rs['bruto']) ?></td>
              <td class="text-right" style="font-weight:700; color:var(--error);"><?= rupiah($rs['iwp_pegawai']) ?></td>
              <td class="text-right" style="color:var(--accent); font-weight:600;"><?= rupiah($rs['iwp_pemda']) ?></td>
              <td class="text-right" style="font-weight:800; color:var(--success);"><?= rupiah($rs['total_iuran']) ?></td>
              <td class="text-center">
                <span class="badge <?= str_contains(strtolower($rs['status_label']), 'sp2d') ? 'badge-success' : 'badge-warning' ?>" style="font-size:0.7rem;">
                  <?= esc($rs['status_label']) ?>
                </span>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
        <?php if (! empty($rekapSkpd)): ?>
        <tfoot>
          <tr style="background:var(--field); font-weight:800;">
            <td colspan="4" class="text-right">TOTAL KESELURUHAN SKPD</td>
            <td class="text-center"><span class="badge badge-success"><?= number_format($totPegS, 0, ',', '.') ?></span></td>
            <td class="text-right"><?= rupiah($totBrutoS) ?></td>
            <td class="text-right" style="color:var(--error);"><?= rupiah($totIwpPegS) ?></td>
            <td class="text-right" style="color:var(--accent);"><?= rupiah($totIwpPemS) ?></td>
            <td class="text-right" style="color:var(--success);"><?= rupiah($totIuranS) ?></td>
            <td></td>
          </tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>
  </div>

  <!-- TAB 3: REKAPITULASI PER JABATAN (DIPISAH PER BULAN & JENIS GAJI) -->
  <div id="tabContentJabatan" style="display:none;">
    <div class="table-responsive">
      <table class="table" style="margin:0;">
        <thead>
          <tr>
            <th style="width:40px;">No</th>
            <th style="width:120px;">Bulan</th>
            <th style="width:115px;">Jenis Gaji</th>
            <th>Nama Jabatan Pegawai PPPK-PW</th>
            <th class="text-center" style="width:80px;">Jiwa</th>
            <th class="text-right">Penghasilan Bruto</th>
            <th class="text-right" style="color:var(--error);">IWP 1%</th>
            <th class="text-right" style="color:var(--accent);">BPJS 4% Pemda</th>
            <th class="text-right" style="color:var(--success);">Total 5%</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rekapJabatan)): ?>
            <tr>
              <td colspan="9" class="text-center" style="padding:32px; color:var(--text-3);">
                Tidak ada data jabatan yang sesuai filter.
              </td>
            </tr>
          <?php else: ?>
            <?php
              $noJ = 1;
              $totPegJ = 0; $totBrutoJ = 0; $totIwpPegJ = 0; $totIwpPemJ = 0; $totIuranJ = 0;
              foreach ($rekapJabatan as $rj):
                $totPegJ    += $rj['count'];
                $totBrutoJ  += $rj['bruto'];
                $totIwpPegJ += $rj['iwp_pegawai'];
                $totIwpPemJ += $rj['iwp_pemda'];
                $totIuranJ  += $rj['total_iuran'];
            ?>
            <tr>
              <td><?= $noJ++ ?></td>
              <td style="font-weight:600; white-space:nowrap;"><?= bulan_indo((int) $rj['month']) ?> <?= (int) $rj['year'] ?></td>
              <td>
                <?php if (($rj['source_key'] ?? '') === 'susulan'): ?>
                  <span class="badge badge-warning" style="font-size:0.7rem;">Gaji Susulan</span>
                <?php else: ?>
                  <span class="badge badge-info" style="font-size:0.7rem;">Gaji Bulanan</span>
                <?php endif; ?>
              </td>
              <td><strong><?= esc($rj['jabatan']) ?></strong></td>
              <td class="text-center"><span class="badge badge-info"><?= $rj['count'] ?> org</span></td>
              <td class="text-right"><?= rupiah($rj['bruto']) ?></td>
              <td class="text-right" style="font-weight:700; color:var(--error);"><?= rupiah($rj['iwp_pegawai']) ?></td>
              <td class="text-right" style="color:var(--accent); font-weight:600;"><?= rupiah($rj['iwp_pemda']) ?></td>
              <td class="text-right" style="font-weight:800; color:var(--success);"><?= rupiah($rj['total_iuran']) ?></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
        <?php if (! empty($rekapJabatan)): ?>
        <tfoot>
          <tr style="background:var(--field); font-weight:800;">
            <td colspan="4" class="text-right">TOTAL KESELURUHAN JABATAN</td>
            <td class="text-center"><span class="badge badge-success"><?= number_format($totPegJ, 0, ',', '.') ?></span></td>
            <td class="text-right"><?= rupiah($totBrutoJ) ?></td>
            <td class="text-right" style="color:var(--error);"><?= rupiah($totIwpPegJ) ?></td>
            <td class="text-right" style="color:var(--accent);"><?= rupiah($totIwpPemJ) ?></td>
            <td class="text-right" style="color:var(--success);"><?= rupiah($totIuranJ) ?></td>
          </tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>
  </div>

  <!-- TAB 4: PERHITUNGAN & PEMBAYARAN JKK / JKM (100% BEBAN PEMDA) -->
  <div id="tabContentJkk" style="display:none;">
    <div style="padding:12px 20px; background:var(--field); border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
      <div style="display:flex; gap:6px; flex-wrap:wrap;">
        <button type="button" class="btn btn-sm btn-primary" id="btnJkkSubPeriode" onclick="switchJkkSub('periode')">Per Bulan &amp; Jenis Gaji</button>
        <button type="button" class="btn btn-sm btn-secondary" id="btnJkkSubSkpd" onclick="switchJkkSub('skpd')">Per SKPD</button>
        <button type="button" class="btn btn-sm btn-secondary" id="btnJkkSubJabatan" onclick="switchJkkSub('jabatan')">Per Jabatan</button>
      </div>
      <div style="font-size:0.78rem; color:var(--text-2);">
        Tarif Aktif: <strong>JKK <?= esc($jkkLbl) ?></strong> + <strong>JKM <?= esc($jkmLbl) ?></strong> dari Gaji Pokok (100% beban Pemda)
      </div>
    </div>

    <!-- JKK Sub 1: Per Bulan & Jenis Gaji -->
    <div id="jkkSubPeriode" class="table-responsive">
      <table class="table" style="margin:0;">
        <thead>
          <tr>
            <th style="width:45px;">No</th>
            <th>Bulan Pembayaran</th>
            <th>Jenis Gaji</th>
            <th class="text-center">Jumlah SKPD</th>
            <th class="text-center">Jumlah Jiwa</th>
            <th class="text-right">Dasar Gaji Pokok</th>
            <th class="text-right" style="color:#D97706;">JKK (<?= esc($jkkLbl) ?>)</th>
            <th class="text-right" style="color:#EA580C;">JKM (<?= esc($jkmLbl) ?>)</th>
            <th class="text-right" style="color:#0D9488;">Total JKK + JKM</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rekapPeriode)): ?>
            <tr><td colspan="9" class="text-center" style="padding:32px; color:var(--text-3);">Tidak ada data pembayaran JKK/JKM pada filter ini.</td></tr>
          <?php else: ?>
            <?php
              $nJp = 1; $tJpCnt = 0; $tJpGp = 0; $tJpJkk = 0; $tJpJkm = 0; $tJpTot = 0;
              foreach ($rekapPeriode as $rp):
                $tJpCnt += $rp['count'];
                $tJpGp  += $rp['gapok'];
                $tJpJkk += $rp['jkk'];
                $tJpJkm += $rp['jkm'];
                $tJpTot += $rp['total_jkk_jkm'];
            ?>
            <tr>
              <td><?= $nJp++ ?></td>
              <td style="font-weight:700;"><?= bulan_indo((int) $rp['month']) ?> <?= (int) $rp['year'] ?></td>
              <td>
                <?php if ($rp['source_key'] === 'susulan'): ?>
                  <span class="badge badge-warning"><i class="bi bi-clock-history"></i> <?= esc($rp['source_type']) ?></span>
                <?php else: ?>
                  <span class="badge badge-info"><i class="bi bi-cash-stack"></i> <?= esc($rp['source_type']) ?></span>
                <?php endif; ?>
              </td>
              <td class="text-center"><span class="badge" style="background:var(--field); color:var(--text-2); border:1px solid var(--border);"><?= (int) $rp['skpd_count'] ?> SKPD</span></td>
              <td class="text-center"><span class="badge badge-info"><?= number_format($rp['count'], 0, ',', '.') ?> org</span></td>
              <td class="text-right"><?= rupiah($rp['gapok']) ?></td>
              <td class="text-right" style="font-weight:700; color:#D97706;"><?= rupiah($rp['jkk']) ?></td>
              <td class="text-right" style="font-weight:700; color:#EA580C;"><?= rupiah($rp['jkm']) ?></td>
              <td class="text-right" style="font-weight:800; color:#0D9488;"><?= rupiah($rp['total_jkk_jkm']) ?></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
        <?php if (! empty($rekapPeriode)): ?>
        <tfoot>
          <tr style="background:var(--field); font-weight:800;">
            <td colspan="4" class="text-right">TOTAL KESELURUHAN JKK &amp; JKM</td>
            <td class="text-center"><span class="badge badge-success"><?= number_format($tJpCnt, 0, ',', '.') ?> baris</span></td>
            <td class="text-right"><?= rupiah($tJpGp) ?></td>
            <td class="text-right" style="color:#D97706;"><?= rupiah($tJpJkk) ?></td>
            <td class="text-right" style="color:#EA580C;"><?= rupiah($tJpJkm) ?></td>
            <td class="text-right" style="color:#0D9488;"><?= rupiah($tJpTot) ?></td>
          </tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>

    <!-- JKK Sub 2: Per SKPD -->
    <div id="jkkSubSkpd" class="table-responsive" style="display:none;">
      <table class="table" style="margin:0;">
        <thead>
          <tr>
            <th style="width:40px;">No</th>
            <th style="width:120px;">Bulan</th>
            <th style="width:115px;">Jenis Gaji</th>
            <th>SKPD / Unit Kerja</th>
            <th class="text-center" style="width:80px;">Jiwa</th>
            <th class="text-right">Dasar Gaji Pokok</th>
            <th class="text-right" style="color:#D97706;">JKK (<?= esc($jkkLbl) ?>)</th>
            <th class="text-right" style="color:#EA580C;">JKM (<?= esc($jkmLbl) ?>)</th>
            <th class="text-right" style="color:#0D9488;">Total JKK + JKM</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rekapSkpd)): ?>
            <tr><td colspan="9" class="text-center" style="padding:32px; color:var(--text-3);">Tidak ada data SKPD pada filter ini.</td></tr>
          <?php else: ?>
            <?php
              $nJs = 1; $tJsCnt = 0; $tJsGp = 0; $tJsJkk = 0; $tJsJkm = 0; $tJsTot = 0;
              foreach ($rekapSkpd as $rs):
                $tJsCnt += $rs['count'];
                $tJsGp  += $rs['gapok'];
                $tJsJkk += $rs['jkk'];
                $tJsJkm += $rs['jkm'];
                $tJsTot += $rs['total_jkk_jkm'];
            ?>
            <tr>
              <td><?= $nJs++ ?></td>
              <td style="font-weight:600; white-space:nowrap;"><?= bulan_indo((int) $rs['month']) ?> <?= (int) $rs['year'] ?></td>
              <td><span class="badge <?= ($rs['source_key'] ?? '') === 'susulan' ? 'badge-warning' : 'badge-info' ?>" style="font-size:0.7rem;"><?= esc($rs['source_type']) ?></span></td>
              <td>
                <div style="font-weight:700;"><?= esc($rs['nama_skpd']) ?></div>
                <div style="font-size:0.74rem; color:var(--text-3);"><code><?= esc($rs['kode_skpd']) ?></code></div>
              </td>
              <td class="text-center"><span class="badge badge-info"><?= $rs['count'] ?> org</span></td>
              <td class="text-right"><?= rupiah($rs['gapok']) ?></td>
              <td class="text-right" style="font-weight:700; color:#D97706;"><?= rupiah($rs['jkk']) ?></td>
              <td class="text-right" style="font-weight:700; color:#EA580C;"><?= rupiah($rs['jkm']) ?></td>
              <td class="text-right" style="font-weight:800; color:#0D9488;"><?= rupiah($rs['total_jkk_jkm']) ?></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
        <?php if (! empty($rekapSkpd)): ?>
        <tfoot>
          <tr style="background:var(--field); font-weight:800;">
            <td colspan="4" class="text-right">TOTAL KESELURUHAN SKPD</td>
            <td class="text-center"><span class="badge badge-success"><?= number_format($tJsCnt, 0, ',', '.') ?></span></td>
            <td class="text-right"><?= rupiah($tJsGp) ?></td>
            <td class="text-right" style="color:#D97706;"><?= rupiah($tJsJkk) ?></td>
            <td class="text-right" style="color:#EA580C;"><?= rupiah($tJsJkm) ?></td>
            <td class="text-right" style="color:#0D9488;"><?= rupiah($tJsTot) ?></td>
          </tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>

    <!-- JKK Sub 3: Per Jabatan -->
    <div id="jkkSubJabatan" class="table-responsive" style="display:none;">
      <table class="table" style="margin:0;">
        <thead>
          <tr>
            <th style="width:40px;">No</th>
            <th style="width:120px;">Bulan</th>
            <th style="width:115px;">Jenis Gaji</th>
            <th>Nama Jabatan Pegawai PPPK-PW</th>
            <th class="text-center" style="width:80px;">Jiwa</th>
            <th class="text-right">Dasar Gaji Pokok</th>
            <th class="text-right" style="color:#D97706;">JKK (<?= esc($jkkLbl) ?>)</th>
            <th class="text-right" style="color:#EA580C;">JKM (<?= esc($jkmLbl) ?>)</th>
            <th class="text-right" style="color:#0D9488;">Total JKK + JKM</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rekapJabatan)): ?>
            <tr><td colspan="9" class="text-center" style="padding:32px; color:var(--text-3);">Tidak ada data jabatan pada filter ini.</td></tr>
          <?php else: ?>
            <?php
              $nJj = 1; $tJjCnt = 0; $tJjGp = 0; $tJjJkk = 0; $tJjJkm = 0; $tJjTot = 0;
              foreach ($rekapJabatan as $rj):
                $tJjCnt += $rj['count'];
                $tJjGp  += $rj['gapok'];
                $tJjJkk += $rj['jkk'];
                $tJjJkm += $rj['jkm'];
                $tJjTot += $rj['total_jkk_jkm'];
            ?>
            <tr>
              <td><?= $nJj++ ?></td>
              <td style="font-weight:600; white-space:nowrap;"><?= bulan_indo((int) $rj['month']) ?> <?= (int) $rj['year'] ?></td>
              <td><span class="badge <?= ($rj['source_key'] ?? '') === 'susulan' ? 'badge-warning' : 'badge-info' ?>" style="font-size:0.7rem;"><?= esc($rj['source_type']) ?></span></td>
              <td><strong><?= esc($rj['jabatan']) ?></strong></td>
              <td class="text-center"><span class="badge badge-info"><?= $rj['count'] ?> org</span></td>
              <td class="text-right"><?= rupiah($rj['gapok']) ?></td>
              <td class="text-right" style="font-weight:700; color:#D97706;"><?= rupiah($rj['jkk']) ?></td>
              <td class="text-right" style="font-weight:700; color:#EA580C;"><?= rupiah($rj['jkm']) ?></td>
              <td class="text-right" style="font-weight:800; color:#0D9488;"><?= rupiah($rj['total_jkk_jkm']) ?></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
        <?php if (! empty($rekapJabatan)): ?>
        <tfoot>
          <tr style="background:var(--field); font-weight:800;">
            <td colspan="4" class="text-right">TOTAL KESELURUHAN JABATAN</td>
            <td class="text-center"><span class="badge badge-success"><?= number_format($tJjCnt, 0, ',', '.') ?></span></td>
            <td class="text-right"><?= rupiah($tJjGp) ?></td>
            <td class="text-right" style="color:#D97706;"><?= rupiah($tJjJkk) ?></td>
            <td class="text-right" style="color:#EA580C;"><?= rupiah($tJjJkm) ?></td>
            <td class="text-right" style="color:#0D9488;"><?= rupiah($tJjTot) ?></td>
          </tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>
  </div>
</div>

<script>
function switchTab(tab) {
  var tabs = ['periode', 'skpd', 'jabatan', 'jkk'];
  var cap  = { periode: 'Periode', skpd: 'Skpd', jabatan: 'Jabatan', jkk: 'Jkk' };
  tabs.forEach(function (t) {
    var content = document.getElementById('tabContent' + cap[t]);
    var btn     = document.getElementById('btnTab' + cap[t]);
    var active  = (t === tab);
    if (content) content.style.display = active ? 'block' : 'none';
    if (btn) btn.className = active ? 'btn btn-sm btn-primary' : 'btn btn-sm btn-secondary';
  });
}
function switchJkkSub(sub) {
  var subs = ['periode', 'skpd', 'jabatan'];
  var cap  = { periode: 'Periode', skpd: 'Skpd', jabatan: 'Jabatan' };
  subs.forEach(function (s) {
    var el  = document.getElementById('jkkSub' + cap[s]);
    var btn = document.getElementById('btnJkkSub' + cap[s]);
    var act = (s === sub);
    if (el) el.style.display = act ? 'block' : 'none';
    if (btn) btn.className = act ? 'btn btn-sm btn-primary' : 'btn btn-sm btn-secondary';
  });
}
</script>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (! empty($chartLabels)): ?>
<script src="<?= base_url('assets/js/apexcharts.min.js?v=' . APP_VERSION) ?>"></script>
<script>
(function () {
  function initRekonChart() {
    if (typeof ApexCharts === 'undefined') return;
    var el = document.getElementById('rekonBpjsBarChart');
    if (!el) return;

    var isDark      = document.documentElement.getAttribute('data-theme') === 'dark';
    var labelColor  = isDark ? '#A3A4CC' : '#8592A3';
    var borderColor = isDark ? '#444564' : '#ECEEF1';

    var labels = <?= json_encode($chartLabels, JSON_UNESCAPED_UNICODE) ?>;
    var sIwp1  = <?= json_encode($chartIwp1) ?>;
    var sBpjs4 = <?= json_encode($chartBpjs4) ?>;
    var sJkk   = <?= json_encode($chartJkk) ?>;
    var sJkm   = <?= json_encode($chartJkm) ?>;

    try {
      new ApexCharts(el, {
        chart: {
          type: 'bar',
          width: '100%',
          height: 280,
          stacked: true,
          toolbar: { show: false },
          fontFamily: 'Public Sans, Inter, sans-serif'
        },
        series: [
          { name: 'IWP 1% (Pegawai)', data: sIwp1 },
          { name: 'BPJS 4% (Pemda)',  data: sBpjs4 },
          { name: 'JKK <?= esc($jkkLbl) ?> (Pemda)', data: sJkk },
          { name: 'JKM <?= esc($jkmLbl) ?> (Pemda)', data: sJkm }
        ],
        colors: ['#F43F5E', '#696CFF', '#F59E0B', '#0D9488'],
        plotOptions: {
          bar: {
            borderRadius: 6,
            columnWidth: labels.length <= 4 ? '34%' : '48%'
          }
        },
        dataLabels: { enabled: false },
        legend: {
          position: 'top',
          horizontalAlign: 'right',
          labels: { colors: labelColor }
        },
        grid: {
          borderColor: borderColor,
          strokeDashArray: 4,
          padding: { top: -6, bottom: -4 }
        },
        xaxis: {
          categories: labels,
          axisBorder: { show: false },
          axisTicks: { show: false },
          labels: { style: { colors: labelColor, fontSize: '12px' } }
        },
        yaxis: {
          min: 0,
          labels: {
            style: { colors: labelColor, fontSize: '11px' },
            formatter: function (v) {
              if (v >= 1000000) return 'Rp ' + (v / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' Jt';
              if (v >= 1000)    return 'Rp ' + Math.round(v / 1000).toLocaleString('id-ID') + ' Rb';
              return 'Rp ' + Math.round(v).toLocaleString('id-ID');
            }
          }
        },
        tooltip: {
          shared: true,
          intersect: false,
          y: {
            formatter: function (v) { return 'Rp ' + Math.round(v || 0).toLocaleString('id-ID'); }
          }
        }
      }).render();
    } catch (e) {
      console.error('RekonBpjsChart error:', e);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initRekonChart);
  } else {
    initRekonChart();
  }
})();
</script>
<?php endif; ?>
<?= $this->endSection() ?>
