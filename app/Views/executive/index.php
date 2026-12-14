<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-speedometer2" style="color:var(--accent);"></i> Executive BI Dashboard Belanja Pegawai</h1>
    <p class="page-desc">Pusat Analitik Eksekutif Pemantauan Serapan APBD, Tren Bulanan, Klaster Sektor &amp; Leaderboard Kepatuhan SKPD Pemerintah Provinsi Kalimantan Selatan</p>
  </div>
  <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
    <!-- Filter Tahun Anggaran & Sumber Dana -->
    <form method="get" action="<?= site_url('executive-dashboard') ?>" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
      <label class="form-label" style="margin-bottom:0; font-size:0.85rem; font-weight:700;">Tahun:</label>
      <select name="year" class="form-select" onchange="this.form.submit()" style="width:105px; font-weight:700;">
        <?php foreach ([2025, 2026, 2027, 2028] as $y): ?>
          <option value="<?= $y ?>" <?= $year === $y ? 'selected' : '' ?>><?= $y ?></option>
        <?php endforeach; ?>
      </select>

      <label class="form-label" style="margin-bottom:0; font-size:0.85rem; font-weight:700;">Sumber Dana:</label>
      <select name="sumber_dana" class="form-select" onchange="this.form.submit()" style="width:170px; font-weight:700;">
        <option value="" <?= empty($sumberDana) ? 'selected' : '' ?>>-- Semua (APBD &amp; BLUD) --</option>
        <option value="APBD" <?= ($sumberDana ?? '') === 'APBD' ? 'selected' : '' ?>>APBD (Kasda)</option>
        <option value="BLUD" <?= ($sumberDana ?? '') === 'BLUD' ? 'selected' : '' ?>>BLUD (RSUD)</option>
      </select>
    </form>

    <?php if ($canAction('export', 'executive-dashboard')): ?>
    <a href="<?= site_url('executive-dashboard/print?year=' . $year . (! empty($sumberDana) ? '&sumber_dana=' . urlencode($sumberDana) : '')) ?>" target="_blank" class="btn btn-outline-primary" style="font-weight:700;">
      <i class="bi bi-printer-fill"></i> Cetak Ringkasan Eksekutif A4
    </a>
    <?php endif; ?>
  </div>
</div>

<!-- KPI Makro APBD Cards (Sneat Style) -->
<div class="sneat-row">
  <!-- Card 1: Pagu APBD -->
  <div class="sneat-col-3">
    <div class="sneat-kpi-card" style="height:100%;">
      <div class="sneat-kpi-top">
        <div class="sneat-avatar-box" style="background:rgba(105,108,255,.14); color:#696CFF;">
          <i class="bi bi-wallet2"></i>
        </div>
        <span class="badge badge-info" style="font-size:0.7rem;">TA <?= $year ?></span>
      </div>
      <div>
        <div style="font-size:0.78rem; color:var(--text-3); font-weight:600; margin-bottom:4px;">Total Pagu Belanja Pegawai</div>
        <div class="kpi-nominal" style="color:var(--text); font-size:1.25rem;" title="<?= rupiah($totalPagu) ?>">
          <?= rupiah($totalPagu) ?>
        </div>
        <div class="kpi-sub-ellipsis" style="margin-top:6px;" title="Alokasi RKA Sub-Kegiatan PPPK-PW">
          Alokasi RKA Sub-Kegiatan PPPK-PW
        </div>
      </div>
    </div>
  </div>

  <!-- Card 2: Realisasi Total SP2D -->
  <div class="sneat-col-3">
    <div class="sneat-kpi-card" style="height:100%;">
      <div class="sneat-kpi-top">
        <div class="sneat-avatar-box" style="background:rgba(113,221,55,.16); color:#56CA00;">
          <i class="bi bi-cash-stack"></i>
        </div>
        <span class="badge badge-success" style="font-size:0.7rem;">SP2D Cair</span>
      </div>
      <div>
        <div style="font-size:0.78rem; color:var(--text-3); font-weight:600; margin-bottom:4px;">Realisasi Terbit SP2D</div>
        <div class="kpi-nominal" style="color:var(--success); font-size:1.25rem;" title="<?= rupiah($totalRealisasi) ?>">
          <?= rupiah($totalRealisasi) ?>
        </div>
        <div class="kpi-sub-ellipsis" style="margin-top:6px;" title="Gaji: <?= rupiah($gajiCair) ?> | THR &amp; G13: <?= rupiah($thrCair + $gaji13Cair) ?>">
          Gaji: <?= rupiah($gajiCair) ?> &middot; THR/G13: <?= rupiah($thrCair + $gaji13Cair) ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Card 3: Sisa Pagu & Serapan -->
  <div class="sneat-col-3">
    <div class="sneat-kpi-card" style="height:100%;">
      <div class="sneat-kpi-top">
        <div class="sneat-avatar-box" style="background:rgba(255,171,0,.16); color:#FFAB00;">
          <i class="bi bi-pie-chart-fill"></i>
        </div>
        <span class="badge <?= $persenSerapan >= 80 ? 'badge-success' : ($persenSerapan >= 50 ? 'badge-info' : 'badge-warning') ?>" style="font-size:0.7rem;">
          <?= $persenSerapan ?>% Serap
        </span>
      </div>
      <div>
        <div style="font-size:0.78rem; color:var(--text-3); font-weight:600; margin-bottom:4px;">Sisa Pagu APBD</div>
        <div class="kpi-nominal" style="color:#FFAB00; font-size:1.25rem;" title="<?= rupiah($sisaPagu) ?>">
          <?= rupiah($sisaPagu) ?>
        </div>
        <div style="height:6px; background:var(--field); border-radius:4px; overflow:hidden; margin-top:10px;">
          <div style="width:<?= min(100, $persenSerapan) ?>%; height:100%; background:#FFAB00; border-radius:4px; transition:width .8s ease;"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Card 4: Demografi Pegawai & Rata-rata Take Home Pay -->
  <div class="sneat-col-3">
    <div class="sneat-kpi-card" style="height:100%;">
      <div class="sneat-kpi-top">
        <div class="sneat-avatar-box" style="background:rgba(3,195,236,.15); color:#03C3EC;">
          <i class="bi bi-people-fill"></i>
        </div>
        <span class="badge badge-info" style="font-size:0.7rem;">SDM Aktif</span>
      </div>
      <div>
        <div style="font-size:0.78rem; color:var(--text-3); font-weight:600; margin-bottom:4px;">Pegawai Aktif &amp; Rata-rata Netto</div>
        <div class="kpi-nominal" style="color:var(--text); font-size:1.25rem;">
          <?= number_format($totalPegawaiAktif) ?> <span style="font-size:0.85rem; font-weight:600; color:var(--text-3);">Orang</span>
        </div>
        <div class="kpi-sub-ellipsis" style="margin-top:6px;" title="APBD: <?= number_format((int) ($pegApbd ?? 0)) ?> | BLUD: <?= number_format((int) ($pegBlud ?? 0)) ?> | Avg. Netto: <?= rupiah($avgNetto) ?>">
          APBD: <strong><?= number_format((int) ($pegApbd ?? 0)) ?></strong> &middot; BLUD: <strong><?= number_format((int) ($pegBlud ?? 0)) ?></strong> &bull; Avg: <?= rupiah($avgNetto) ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Visualisasi Tren Pengeluaran Bulanan (ApexCharts Sneat Style) -->
<?php
  $execLabels = [];
  $execGaji   = [];
  $execThr    = [];
  $execG13    = [];
  foreach ($monthlyTrend as $mt) {
      $execLabels[] = substr($mt['month_name'], 0, 3);
      $execGaji[]   = round(((float) ($mt['gaji'] ?? 0)) / 1000000, 2);
      $execThr[]    = round(((float) ($mt['thr'] ?? 0)) / 1000000, 2);
      $execG13[]    = round(((float) ($mt['gaji13'] ?? 0)) / 1000000, 2);
  }
?>
<div class="sneat-row">
  <div class="sneat-col-8">
    <div class="sneat-card" style="padding:20px 22px;">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:8px;">
        <div>
          <h3 style="font-size:1.02rem; font-weight:700; margin:0; color:var(--text);">
            Tren Realisasi Pengeluaran Bulanan (TA <?= $year ?>)
          </h3>
          <div style="font-size:0.78rem; color:var(--text-3);">
            Grafik interaktif SP2D Gaji Rutin, THR Keagamaan, dan Gaji Ke-13 (dalam Juta Rp)
          </div>
        </div>
      </div>
      <div id="execMonthlyApexChart" style="width:100%; height:280px;"></div>
    </div>
  </div>

  <div class="sneat-col-4">
    <div class="sneat-card" style="padding:20px 22px; justify-content:space-between;">
      <div>
        <h3 style="font-size:1.02rem; font-weight:700; margin:0; color:var(--text);">Serapan Pagu &amp; Komposisi SDM</h3>
        <div style="font-size:0.78rem; color:var(--text-3);">Persentase serapan anggaran &amp; sebaran sumber dana</div>
      </div>
      <div id="execSerapanRadial" style="width:100%; max-width:220px; height:200px; margin:0 auto;"></div>
      <div style="display:flex; align-items:center; justify-content:space-between; padding-top:12px; border-top:1px solid var(--border-soft); gap:12px;">
        <div style="font-size:0.8rem;">
          <div style="color:var(--text-3); font-size:0.73rem;">Komposisi Pegawai</div>
          <div style="font-weight:700; color:var(--text); margin-top:2px;">
            APBD: <?= number_format((int) ($pegApbd ?? 0)) ?> &middot; BLUD: <?= number_format((int) ($pegBlud ?? 0)) ?>
          </div>
        </div>
        <div id="execSumberDanaDonut" style="width:96px; height:96px; flex-shrink:0;"></div>
      </div>
    </div>
  </div>
</div>

<div class="card" style="margin-bottom:20px;">
  <div style="margin-bottom:12px;">
    <h3 style="font-size:1rem; font-weight:700; margin:0; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-table" style="color:var(--accent);"></i> Rincian Realisasi Pengeluaran 12 Bulan (TA <?= $year ?>)
    </h3>
  </div>

  <!-- Rincian Tabel 12 Bulan -->
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>Bulan Anggaran</th>
          <th class="text-end">Gaji Rutin (Rp)</th>
          <th class="text-end">THR Keagamaan (Rp)</th>
          <th class="text-end">Gaji Ke-13 (Rp)</th>
          <th class="text-end">Total Realisasi (Rp)</th>
          <th class="text-center">Pegawai Terbayar</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($monthlyTrend as $mt): ?>
        <tr>
          <td style="font-weight:700;"><?= $mt['month_name'] ?> <?= $year ?></td>
          <td class="text-end"><?= rupiah($mt['gaji']) ?></td>
          <td class="text-end"><?= rupiah($mt['thr']) ?></td>
          <td class="text-end"><?= rupiah($mt['gaji13']) ?></td>
          <td class="text-end" style="font-weight:800; color:var(--text);"><?= rupiah($mt['total']) ?></td>
          <td class="text-center">
            <?php if ($mt['total_pegawai'] > 0): ?>
              <span class="badge badge-success"><?= number_format($mt['total_pegawai']) ?> orang</span>
            <?php else: ?>
              <span style="color:var(--text-3); font-size:0.78rem;">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Komposisi Klaster Sektor Layanan Publik -->
<div class="card" style="margin-bottom:20px;">
  <div style="margin-bottom:16px;">
    <h3 style="font-size:1.05rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-pie-chart-fill" style="color:var(--accent);"></i> Komposisi Belanja Berdasarkan Klaster Sektor Pemprov Kalsel
    </h3>
    <p style="font-size:0.8rem; color:var(--text-3); margin-top:3px; margin-bottom:0;">
      Distribusi alokasi pagu dan realisasi serapan anggaran pada sektor strategis pemerintahan daerah
    </p>
  </div>

  <div class="grid-3">
    <?php foreach ($clusters as $cKey => $c): ?>
    <div class="card" style="border-top:4px solid <?= $c['color'] ?>; background:var(--card); margin-bottom:0; padding:18px;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
        <div style="display:flex; align-items:center; gap:8px;">
          <i class="bi <?= $c['icon'] ?>" style="font-size:1.3rem; color:<?= $c['color'] ?>;"></i>
          <h4 style="font-size:0.92rem; font-weight:800; margin:0; color:var(--text);"><?= esc($c['nama']) ?></h4>
        </div>
        <span class="badge" style="background:<?= $c['color'] ?>20; color:<?= $c['color'] ?>; font-weight:700;">
          <?= $c['persen'] ?>% Serap
        </span>
      </div>
      <div style="font-size:0.76rem; color:var(--text-3); margin-bottom:12px; line-height:1.4;">
        <?= esc($c['deskripsi']) ?>
      </div>

      <div style="display:flex; justify-content:space-between; font-size:0.82rem; margin-bottom:6px;">
        <span style="color:var(--text-3);">Pegawai &amp; Unit:</span>
        <strong><?= number_format($c['total_pegawai']) ?> Org (<?= $c['total_skpd'] ?> SKPD)</strong>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:0.82rem; margin-bottom:6px;">
        <span style="color:var(--text-3);">Alokasi Pagu:</span>
        <strong><?= rupiah($c['pagu']) ?></strong>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:0.82rem; margin-bottom:12px;">
        <span style="color:var(--text-3);">Realisasi Terbit:</span>
        <strong style="color:<?= $c['color'] ?>;"><?= rupiah($c['realisasi']) ?></strong>
      </div>

      <div style="height:6px; background:var(--field); border-radius:3px; overflow:hidden;">
        <div style="width:<?= min(100, $c['persen']) ?>%; height:100%; background:<?= $c['color'] ?>; border-radius:3px;"></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Leaderboard & Kepatuhan Pengajuan SKPD -->
<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
    <div>
      <h3 style="font-size:1.05rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-award-fill" style="color:var(--accent);"></i> Matriks &amp; Leaderboard Kepatuhan Pengajuan SKPD
      </h3>
      <p style="font-size:0.8rem; color:var(--text-3); margin-top:3px; margin-bottom:0;">
        Peringkat jumlah pegawai, serapan anggaran, dan status kelengkapan dokumen pengajuan per SKPD
      </p>
    </div>
    <form method="get" action="<?= site_url('executive-dashboard') ?>" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
      <input type="hidden" name="year" value="<?= $year ?>">
      <?php if (! empty($sumberDana)): ?>
        <input type="hidden" name="sumber_dana" value="<?= esc($sumberDana) ?>">
      <?php endif; ?>
      <div style="min-width:220px;">
        <input type="text" name="q" value="<?= esc($search ?? '') ?>" class="form-control" placeholder="Cari nama SKPD, kode, atau klaster..." style="font-size:0.84rem;">
      </div>
      <div>
        <select name="per_page" class="form-select" onchange="this.form.submit()" style="font-size:0.84rem; min-width:110px;">
          <option value="10" <?= ($perPage ?? 15) === 10 ? 'selected' : '' ?>>10 / hal</option>
          <option value="15" <?= ($perPage ?? 15) === 15 ? 'selected' : '' ?>>15 / hal</option>
          <option value="25" <?= ($perPage ?? 15) === 25 ? 'selected' : '' ?>>25 / hal</option>
          <option value="50" <?= ($perPage ?? 15) === 50 ? 'selected' : '' ?>>50 / hal</option>
          <option value="100" <?= ($perPage ?? 15) === 100 ? 'selected' : '' ?>>100 / hal</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search"></i> Cari</button>
      <?php if (! empty($search) || ! empty($sumberDana) || (isset($perPage) && (int) $perPage !== 15)): ?>
        <a href="<?= site_url('executive-dashboard?year=' . $year) ?>" class="btn btn-secondary btn-sm">Reset</a>
      <?php endif; ?>
    </form>
  </div>

  <?php
    $countList   = count($skpdLeaderboard ?? []);
    $totalItems  = (int) ($totalSkpd ?? 0);
    $currentPage = ! empty($pager) ? (int) $pager->getCurrentPage('default') : 1;
    $perPageVal  = ! empty($pager) ? (int) $pager->getPerPage('default') : (int) ($perPage ?? 15);
    $startNo     = $countList > 0 ? (($currentPage - 1) * $perPageVal) + 1 : 0;
    $endNo       = $countList > 0 ? min($startNo + $countList - 1, $totalItems) : 0;
  ?>

  <div class="table-responsive">
    <table class="table" id="leaderboardTable">
      <thead>
        <tr>
          <th style="width:45px;">No</th>
          <th>Nama SKPD / Unit Kerja</th>
          <th style="width:180px;">Klaster Sektor</th>
          <th class="text-center" style="width:110px;">Pegawai</th>
          <th class="text-end" style="width:160px;">Pagu APBD (Rp)</th>
          <th class="text-end" style="width:160px;">Realisasi (Rp)</th>
          <th class="text-center" style="width:100px;">% Serap</th>
          <th class="text-center" style="width:150px;">Status Terakhir</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($skpdLeaderboard)): ?>
        <tr>
          <td colspan="8" class="text-center" style="padding:28px; color:var(--text-3);">Belum ada data SKPD untuk tahun anggaran ini atau pencarian tidak ditemukan.</td>
        </tr>
        <?php else: ?>
          <?php $no = $startNo; foreach ($skpdLeaderboard as $sl): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td>
              <div style="font-weight:700; font-size:0.86rem; color:var(--text);">
                <?= esc($sl['nama_skpd']) ?>
                <?php if (($sl['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
                  <span class="badge" style="background:#7c3aed15; color:#7c3aed; border:1px solid #7c3aed30; font-size:0.65rem; margin-left:4px;">BLUD</span>
                <?php else: ?>
                  <span class="badge" style="background:#2563eb12; color:#2563eb; border:1px solid #2563eb25; font-size:0.65rem; margin-left:4px;">APBD</span>
                <?php endif; ?>
              </div>
              <div style="font-size:0.72rem; color:var(--text-3); font-family:monospace;"><?= esc($sl['kode_skpd'] ?: '-') ?></div>
            </td>
            <td>
              <span style="font-size:0.78rem; color:var(--text-2);"><?= esc($sl['cluster']) ?></span>
            </td>
            <td class="text-center font-bold">
              <?= number_format($sl['pegawai']) ?>
            </td>
            <td class="text-end" style="font-size:0.82rem;"><?= rupiah($sl['pagu']) ?></td>
            <td class="text-end" style="font-size:0.82rem; font-weight:700; color:var(--text);"><?= rupiah($sl['realisasi']) ?></td>
            <td class="text-center">
              <span class="badge <?= $sl['persen'] >= 75 ? 'badge-success' : ($sl['persen'] >= 40 ? 'badge-info' : 'badge-warning') ?>">
                <?= $sl['persen'] ?>%
              </span>
            </td>
            <td class="text-center">
              <span class="badge <?= $sl['status_badge'] ?>"><?= $sl['status_label'] ?></span>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-top:16px; padding-top:12px; border-top:1px solid var(--border);">
    <div style="font-size:0.84rem; color:var(--text-2);">
      <?php if ($countList > 0): ?>
        Menampilkan <strong><?= $startNo ?></strong> s/d <strong><?= $endNo ?></strong> dari total <strong><?= number_format($totalItems, 0, ',', '.') ?></strong> SKPD
      <?php else: ?>
        Menampilkan <strong>0</strong> SKPD dari total <strong><?= number_format($totalItems, 0, ',', '.') ?></strong> SKPD
      <?php endif; ?>
      <?php if (! empty($pager) && $pager->getPageCount('default') > 1): ?>
        <span style="color:var(--text-3); margin-left:6px;">(Halaman <?= $pager->getCurrentPage('default') ?> dari <?= $pager->getPageCount('default') ?>)</span>
      <?php endif; ?>
    </div>
    <?php if (! empty($pager) && $pager->getPageCount('default') > 1): ?>
    <div class="pagination-wrapper">
      <?= $pager->links('default', 'default_full') ?>
    </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/apexcharts.min.js?v=' . APP_VERSION) ?>"></script>
<script>
  (function () {
    function initExecutiveCharts() {
      if (typeof ApexCharts === 'undefined') return;

    var isDark       = document.documentElement.getAttribute('data-theme') === 'dark';
    var labelColor   = isDark ? '#A3A4CC' : '#8592A3';
    var borderColor  = isDark ? '#444564' : '#ECEEF1';
    var headingColor = isDark ? '#CBCBE2' : '#32475C';

    var labels       = <?= json_encode($execLabels) ?>;
    var gajiSeries   = <?= json_encode($execGaji) ?>;
    var thrSeries    = <?= json_encode($execThr) ?>;
    var g13Series    = <?= json_encode($execG13) ?>;
    var persenSerap  = <?= json_encode((float) $persenSerapan) ?>;
    var pegApbd      = <?= json_encode((int) ($pegApbd ?? 0)) ?>;
    var pegBlud      = <?= json_encode((int) ($pegBlud ?? 0)) ?>;

    var maxExec = Math.max.apply(null, gajiSeries.concat(thrSeries, g13Series, [0]));

    var barEl = document.getElementById('execMonthlyApexChart');
    if (barEl) {
      try {
        new ApexCharts(barEl, {
          chart: {
            type: 'bar',
            width: '100%',
            height: 280,
            stacked: true,
            toolbar: { show: false },
            fontFamily: 'Public Sans, Inter, sans-serif',
            animations: { enabled: true, easing: 'easeinout', speed: 700 }
          },
          series: [
            { name: 'Gaji Rutin', data: gajiSeries },
            { name: 'THR Keagamaan', data: thrSeries },
            { name: 'Gaji Ke-13', data: g13Series }
          ],
          plotOptions: {
            bar: { borderRadius: 6, columnWidth: '45%' }
          },
          colors: ['#696CFF', '#71DD37', '#FFAB00'],
          dataLabels: { enabled: false },
          legend: {
            position: 'top',
            horizontalAlign: 'right',
            labels: { colors: labelColor }
          },
          grid: {
            borderColor: borderColor,
            strokeDashArray: 4,
            padding: { top: -8, bottom: -5 }
          },
          xaxis: {
            categories: labels,
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: { style: { colors: labelColor, fontSize: '12px' } }
          },
          yaxis: {
            min: 0,
            max: maxExec <= 0 ? 10 : undefined,
            labels: {
              style: { colors: labelColor, fontSize: '11px' },
              formatter: function (v) { return v > 0 ? (v.toLocaleString('id-ID') + ' Jt') : '0'; }
            }
          },
          tooltip: {
            y: {
              formatter: function (v) { return 'Rp ' + Math.round(v * 1000000).toLocaleString('id-ID'); }
            }
          }
        }).render();
      } catch (e) { console.error('ExecBar error:', e); }
    }

    var radEl = document.getElementById('execSerapanRadial');
    if (radEl) {
      try {
        new ApexCharts(radEl, {
          chart: {
            type: 'radialBar',
            width: '100%',
            height: 200,
            fontFamily: 'Public Sans, Inter, sans-serif'
          },
          series: [Math.min(100, Math.max(0, Number(persenSerap) || 0))],
          labels: ['Serapan APBD'],
          colors: ['#696CFF'],
          plotOptions: {
            radialBar: {
              startAngle: -135,
              endAngle: 135,
              hollow: { size: '64%' },
              track: { background: isDark ? '#32344B' : '#ECEEF1' },
              dataLabels: {
                name: { offsetY: 20, color: labelColor, fontSize: '12px', fontWeight: 600 },
                value: {
                  offsetY: -12,
                  color: headingColor,
                  fontSize: '22px',
                  fontWeight: 700,
                  formatter: function (val) { return val + '%'; }
                }
              }
            }
          },
          fill: {
            type: 'gradient',
            gradient: {
              shade: 'dark',
              shadeIntensity: 0.4,
              gradientToColors: ['#03C3EC'],
              stops: [0, 100]
            }
          },
          stroke: { dashArray: 4 }
        }).render();
      } catch (e) { console.error('ExecRadial error:', e); }
    }

    var donutEl = document.getElementById('execSumberDanaDonut');
    if (donutEl) {
      try {
        new ApexCharts(donutEl, {
          chart: {
            type: 'donut',
            width: 96,
            height: 96,
            sparkline: { enabled: true }
          },
          series: (pegApbd + pegBlud > 0) ? [pegApbd, pegBlud] : [1, 0],
          labels: ['APBD', 'BLUD'],
          colors: ['#696CFF', '#03C3EC'],
          plotOptions: {
            pie: { donut: { size: '68%' } }
          }
        }).render();
      } catch (e) { console.error('ExecDonut error:', e); }
    }
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initExecutiveCharts);
    } else {
      initExecutiveCharts();
    }
  })();
</script>
<?= $this->endSection() ?>

