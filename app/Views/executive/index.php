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

    <a href="<?= site_url('executive-dashboard/print?year=' . $year . (! empty($sumberDana) ? '&sumber_dana=' . urlencode($sumberDana) : '')) ?>" target="_blank" class="btn btn-outline-primary" style="font-weight:700;">
      <i class="bi bi-printer-fill"></i> Cetak Ringkasan Eksekutif A4
    </a>
  </div>
</div>

<!-- KPI Makro APBD Cards -->
<div class="grid-4" style="margin-bottom:20px;">
  <!-- Card 1: Pagu APBD -->
  <div class="card" style="padding:16px 18px; border-left:4px solid #2563eb; margin-bottom:0; min-width:0; overflow:hidden;">
    <div style="font-size:0.75rem; color:var(--text-3); text-transform:uppercase; font-weight:700; letter-spacing:0.5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
      Total Pagu Belanja Pegawai (TA <?= $year ?>)
    </div>
    <div class="kpi-nominal" style="color:#2563eb; margin-top:4px;" title="<?= rupiah($totalPagu) ?>">
      <?= rupiah($totalPagu) ?>
    </div>
    <div class="kpi-sub-ellipsis" title="Alokasi RKA Sub-Kegiatan PPPK-PW">
      Alokasi RKA Sub-Kegiatan PPPK-PW
    </div>
  </div>

  <!-- Card 2: Realisasi Total SP2D -->
  <div class="card" style="padding:16px 18px; border-left:4px solid #059669; margin-bottom:0; min-width:0; overflow:hidden;">
    <div style="font-size:0.75rem; color:var(--text-3); text-transform:uppercase; font-weight:700; letter-spacing:0.5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
      Realisasi Terbit SP2D (Cair)
    </div>
    <div class="kpi-nominal" style="color:#059669; margin-top:4px;" title="<?= rupiah($totalRealisasi) ?>">
      <?= rupiah($totalRealisasi) ?>
    </div>
    <div class="kpi-sub-ellipsis" title="Gaji: <?= rupiah($gajiCair) ?> | THR &amp; G13: <?= rupiah($thrCair + $gaji13Cair) ?>">
      Gaji: <?= rupiah($gajiCair) ?> | THR &amp; G13: <?= rupiah($thrCair + $gaji13Cair) ?>
    </div>
  </div>

  <!-- Card 3: Sisa Pagu & Serapan -->
  <div class="card" style="padding:16px 18px; border-left:4px solid #d97706; margin-bottom:0; min-width:0; overflow:hidden;">
    <div style="display:flex; justify-content:space-between; align-items:baseline; gap:8px;">
      <div style="font-size:0.75rem; color:var(--text-3); text-transform:uppercase; font-weight:700; letter-spacing:0.5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
        Sisa Pagu APBD
      </div>
      <span class="badge <?= $persenSerapan >= 80 ? 'badge-success' : ($persenSerapan >= 50 ? 'badge-info' : 'badge-warning') ?>" style="font-size:0.72rem; padding:2px 6px; flex-shrink:0;">
        <?= $persenSerapan ?>% Serap
      </span>
    </div>
    <div class="kpi-nominal" style="color:#d97706; margin-top:4px;" title="<?= rupiah($sisaPagu) ?>">
      <?= rupiah($sisaPagu) ?>
    </div>
    <!-- Visual Progress Bar -->
    <div style="height:6px; background:var(--field); border-radius:3px; overflow:hidden; margin-top:8px;">
      <div style="width:<?= min(100, $persenSerapan) ?>%; height:100%; background:#d97706; border-radius:3px;"></div>
    </div>
  </div>

  <!-- Card 4: Demografi Pegawai & Rata-rata Take Home Pay -->
  <div class="card" style="padding:16px 18px; border-left:4px solid var(--accent); margin-bottom:0; min-width:0; overflow:hidden;">
    <div style="font-size:0.75rem; color:var(--text-3); text-transform:uppercase; font-weight:700; letter-spacing:0.5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
      Pegawai Aktif &amp; Rata-rata Netto
    </div>
    <div class="kpi-nominal" style="color:var(--text); margin-top:4px;">
      <?= number_format($totalPegawaiAktif) ?> <span style="font-size:0.85rem; font-weight:600; color:var(--text-3);">Orang</span>
    </div>
    <div class="kpi-sub-ellipsis" title="APBD: <?= number_format((int) ($pegApbd ?? 0)) ?> | BLUD: <?= number_format((int) ($pegBlud ?? 0)) ?> | Avg. Netto: <?= rupiah($avgNetto) ?>">
      APBD: <strong><?= number_format((int) ($pegApbd ?? 0)) ?></strong> | BLUD: <strong><?= number_format((int) ($pegBlud ?? 0)) ?></strong> &bull; Avg: <?= rupiah($avgNetto) ?>
    </div>
  </div>
</div>

<!-- Visualisasi Tren Pengeluaran Bulanan (Bar Chart & Tabel) -->
<div class="card" style="margin-bottom:20px;">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
    <div>
      <h3 style="font-size:1.05rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-graph-up-arrow" style="color:var(--accent);"></i> Tren Realisasi Pengeluaran Belanja Pegawai Bulanan (TA <?= $year ?>)
      </h3>
      <p style="font-size:0.8rem; color:var(--text-3); margin-top:3px; margin-bottom:0;">
        Grafik serapan SP2D belanja gaji rutin bulanan, THR Keagamaan, dan Gaji Ke-13 selama 12 bulan anggaran
      </p>
    </div>
    <div style="display:flex; gap:14px; font-size:0.8rem; font-weight:600;">
      <span style="display:flex; align-items:center; gap:6px;"><span style="width:12px; height:12px; background:#2563eb; border-radius:2px; display:inline-block;"></span> Gaji Rutin</span>
      <span style="display:flex; align-items:center; gap:6px;"><span style="width:12px; height:12px; background:#059669; border-radius:2px; display:inline-block;"></span> THR Keagamaan</span>
      <span style="display:flex; align-items:center; gap:6px;"><span style="width:12px; height:12px; background:#d97706; border-radius:2px; display:inline-block;"></span> Gaji Ke-13</span>
    </div>
  </div>

  <?php
    $maxMonthly = 1.0;
    foreach ($monthlyTrend as $mt) {
      if ($mt['total'] > $maxMonthly) {
        $maxMonthly = $mt['total'];
      }
    }
  ?>

  <!-- SVG / CSS Responsive Bar Chart -->
  <div style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:20px 16px 12px 16px; margin-bottom:18px;">
    <div style="display:flex; align-items:flex-end; gap:8px; height:220px; padding-bottom:30px; position:relative; border-bottom:1px solid var(--border);">
      <?php foreach ($monthlyTrend as $mNum => $mt):
        $barHeightPct = $maxMonthly > 0 ? ($mt['total'] / $maxMonthly) * 100 : 0;
        $gajiPct  = $mt['total'] > 0 ? ($mt['gaji'] / $mt['total']) * 100 : 0;
        $thrPct   = $mt['total'] > 0 ? ($mt['thr'] / $mt['total']) * 100 : 0;
        $g13Pct   = $mt['total'] > 0 ? ($mt['gaji13'] / $mt['total']) * 100 : 0;
      ?>
      <div style="flex:1; height:100%; display:flex; flex-direction:column; justify-content:flex-end; align-items:center; position:relative;"
           title="<?= $mt['month_name'] ?>: Total <?= rupiah($mt['total']) ?> (<?= number_format($mt['total_pegawai']) ?> pegawai)">
        
        <?php if ($mt['total'] > 0): ?>
          <div style="font-size:0.68rem; font-weight:700; color:var(--text); margin-bottom:4px; transform:scale(0.9);">
            <?= $mt['total'] >= 1000000000 ? round($mt['total'] / 1000000000, 1) . 'M' : ($mt['total'] >= 1000000 ? round($mt['total'] / 1000000, 1) . 'Jt' : rupiah($mt['total'])) ?>
          </div>
        <?php endif; ?>

        <div style="width:80%; max-width:42px; height:<?= max(4, $barHeightPct) ?>%; border-radius:4px 4px 0 0; overflow:hidden; display:flex; flex-direction:column; justify-content:flex-end; background:<?= $mt['total'] > 0 ? '#e2e8f0' : 'rgba(0,0,0,0.04)' ?>;">
          <?php if ($mt['gaji13'] > 0): ?>
            <div style="height:<?= $g13Pct ?>%; background:#d97706;" title="Gaji 13: <?= rupiah($mt['gaji13']) ?>"></div>
          <?php endif; ?>
          <?php if ($mt['thr'] > 0): ?>
            <div style="height:<?= $thrPct ?>%; background:#059669;" title="THR: <?= rupiah($mt['thr']) ?>"></div>
          <?php endif; ?>
          <?php if ($mt['gaji'] > 0): ?>
            <div style="height:<?= $gajiPct ?>%; background:#2563eb;" title="Gaji: <?= rupiah($mt['gaji']) ?>"></div>
          <?php endif; ?>
        </div>

        <div style="position:absolute; bottom:-26px; font-size:0.75rem; font-weight:700; color:var(--text-2);">
          <?= substr($mt['month_name'], 0, 3) ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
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

