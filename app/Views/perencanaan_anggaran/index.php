<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $jkkRatePA = \App\Libraries\TaxCalculator::getActiveJkkRate();
  $jkmRatePA = \App\Libraries\TaxCalculator::getActiveJkmRate();
  $jkkLblPA  = rtrim(rtrim(number_format($jkkRatePA, 2, ',', ''), '0'), ',') . '%';
  $jkmLblPA  = rtrim(rtrim(number_format($jkmRatePA, 2, ',', ''), '0'), ',') . '%';
?>

<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:18px; flex-wrap:wrap; gap:12px;">
  <div>
    <div style="display:flex; align-items:center; gap:8px;">
      <h1 class="page-title" style="margin:0;">Perencanaan Anggaran Belanja PPPK-PW</h1>
      <span class="badge badge-info" style="font-size:0.75rem; text-transform:uppercase;">Admin BPKAD</span>
      <?php if (! empty($activeScenario)): ?>
        <span class="badge <?= $activeScenario['status'] === 'final' ? 'badge-success' : 'badge-warning' ?>" style="font-size:0.75rem;">
          <i class="bi bi-bookmark-fill" style="margin-right:3px;"></i>
          Skenario: <?= esc($activeScenario['judul']) ?> (<?= strtoupper($activeScenario['status']) ?>)
        </span>
      <?php else: ?>
        <span class="badge badge-secondary" style="font-size:0.75rem;">Simulasi Langsung Database</span>
      <?php endif; ?>
    </div>
    <div class="page-subtitle" style="margin-top:4px;">
      Perhitungan Kebutuhan Belanja Jasa Tenaga (Upah Flat) &amp; Premi Jaminan Sosial Pemda (BPJS 4%, JKK <?= esc($jkkLblPA) ?>, JKM <?= esc($jkmLblPA) ?>) — Rekening Akun BAS <strong>5.1.02 (Barang &amp; Jasa)</strong>
    </div>
  </div>

  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <?php if ($canAction('create', 'perencanaan-anggaran') || $canAction('edit', 'perencanaan-anggaran')): ?>
    <!-- Tombol Simpan Skenario -->
    <button type="button" class="btn btn-primary" onclick="openSaveModal()">
      <i class="bi bi-floppy-fill"></i> Simpan Skenario
    </button>
    <?php endif; ?>

    <?php if ($canAction('export', 'perencanaan-anggaran')): ?>
    <!-- Tombol Cetak Dokumen A4 -->
    <a href="<?= site_url('perencanaan-anggaran/print?' . http_build_query(array_merge($filter, ['scenario_id' => $activeScenario['id'] ?? 0, 'mode' => 'rka']))) ?>" target="_blank" class="btn btn-secondary">
      <i class="bi bi-printer-fill"></i> Cetak Kertas Kerja (A4)
    </a>

    <!-- Dropdown Ekspor CSV/Excel SIPD -->
    <div style="position:relative; display:inline-block;" id="exportDropdownWrap">
      <button type="button" class="btn btn-secondary" onclick="toggleExportMenu()">
        <i class="bi bi-file-earmark-spreadsheet-fill" style="color:#059669;"></i> Ekspor SIPD <i class="bi bi-chevron-down" style="font-size:0.75rem;"></i>
      </button>
      <div id="exportMenu" style="display:none; position:absolute; right:0; top:100%; margin-top:4px; background:var(--surface, #ffffff); border:1px solid var(--border); border-radius:8px; box-shadow:0 12px 28px rgba(0,0,0,0.18); z-index:200; min-width:240px; padding:6px 0;">
        <a href="<?= site_url('perencanaan-anggaran/export?' . http_build_query(array_merge($filter, ['mode' => 'rka']))) ?>" style="display:block; padding:8px 14px; color:var(--text); text-decoration:none; font-size:0.85rem;" onmouseover="this.style.background='var(--field)'" onmouseout="this.style.background='transparent'">
          <i class="bi bi-table" style="color:#2563EB; margin-right:6px;"></i> Format RKA SIPD-RI (CSV)
        </a>
        <a href="<?= site_url('perencanaan-anggaran/export?' . http_build_query(array_merge($filter, ['mode' => 'gaji_skpd_tree']))) ?>" style="display:block; padding:8px 14px; color:var(--text); text-decoration:none; font-size:0.85rem;" onmouseover="this.style.background='var(--field)'" onmouseout="this.style.background='transparent'">
          <i class="bi bi-diagram-2" style="color:#059669; margin-right:6px;"></i> Gaji per SKPD &amp; Turunan (CSV)
        </a>
        <a href="<?= site_url('perencanaan-anggaran/export?' . http_build_query(array_merge($filter, ['mode' => 'gaji']))) ?>" style="display:block; padding:8px 14px; color:var(--text); text-decoration:none; font-size:0.85rem;" onmouseover="this.style.background='var(--field)'" onmouseout="this.style.background='transparent'">
          <i class="bi bi-cash-stack" style="color:#059669; margin-right:6px;"></i> Khusus Anggaran Gaji (CSV)
        </a>
        <a href="<?= site_url('perencanaan-anggaran/export?' . http_build_query(array_merge($filter, ['mode' => 'skpd']))) ?>" style="display:block; padding:8px 14px; color:var(--text); text-decoration:none; font-size:0.85rem;" onmouseover="this.style.background='var(--field)'" onmouseout="this.style.background='transparent'">
          <i class="bi bi-buildings" style="color:#10B981; margin-right:6px;"></i> Rekap per SKPD (CSV)
        </a>
        <a href="<?= site_url('perencanaan-anggaran/export?' . http_build_query(array_merge($filter, ['mode' => 'jabatan']))) ?>" style="display:block; padding:8px 14px; color:var(--text); text-decoration:none; font-size:0.85rem;" onmouseover="this.style.background='var(--field)'" onmouseout="this.style.background='transparent'">
          <i class="bi bi-diagram-3" style="color:#8B5CF6; margin-right:6px;"></i> Rekap per Jabatan Spesifik (CSV)
        </a>
        <div style="border-top:1px solid var(--border); margin:4px 0;"></div>
        <a href="<?= site_url('perencanaan-anggaran/export?' . http_build_query(array_merge($filter, ['mode' => 'byname']))) ?>" style="display:block; padding:8px 14px; color:var(--text); text-decoration:none; font-size:0.85rem; font-weight:600;" onmouseover="this.style.background='var(--field)'" onmouseout="this.style.background='transparent'">
          <i class="bi bi-people-fill" style="color:#0D9488; margin-right:6px;"></i> Rincian By Name — Semua Pegawai (CSV)
        </a>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php
  $grandTotal = (float) ($summary['grand_total'] ?? 0);
  $totalUpah  = (float) ($summary['total_upah'] ?? 0);
  $totalPpkd  = (float) ($summary['pagu_dpa_ppkd_total'] ?? 0);
  $pctUpah    = $grandTotal > 0 ? round(($totalUpah / $grandTotal) * 100, 1) : 0;
  $pctPpkd    = $grandTotal > 0 ? round(($totalPpkd / $grandTotal) * 100, 1) : 0;
?>

<style>
  .budget-board-card {
    margin-bottom: 20px;
    padding: 0;
    overflow: hidden;
    border: 1px solid var(--border);
    border-radius: var(--radius, 10px);
    background: var(--card);
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
  }
  .budget-board-header {
    padding: 12px 20px;
    background: var(--card-hover);
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
  }
  .budget-board-grid {
    display: grid;
    grid-template-columns: 1.15fr 1fr 1.1fr;
    gap: 0;
  }
  .budget-board-col {
    padding: 20px 22px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-width: 0;
  }
  .budget-board-col:not(:last-child) {
    border-right: 1px solid var(--border);
  }
  .budget-hero-col {
    background: linear-gradient(145deg, rgba(16, 185, 129, 0.05) 0%, transparent 100%);
  }
  .budget-nominal-hero {
    font-size: clamp(1.4rem, 1.8vw, 2rem);
    font-weight: 900;
    color: #059669;
    margin: 8px 0 4px 0;
    line-height: 1.2;
    font-variant-numeric: tabular-nums;
    letter-spacing: -0.5px;
  }
  .budget-nominal-pillar {
    font-size: clamp(1.2rem, 1.5vw, 1.6rem);
    font-weight: 900;
    margin: 6px 0 4px 0;
    line-height: 1.2;
    font-variant-numeric: tabular-nums;
  }
  @media (max-width: 1024px) {
    .budget-board-grid {
      grid-template-columns: 1fr;
    }
    .budget-board-col:not(:last-child) {
      border-right: none;
      border-bottom: 1px solid var(--border);
    }
  }
</style>

<!-- PAPAN RINGKASAN EKSEKUTIF ANGGARAN (EXECUTIVE BUDGET BOARD) -->
<div class="budget-board-card">
  <!-- Header Metadata -->
  <div class="budget-board-header">
    <div style="display:flex; align-items:center; gap:8px;">
      <span style="background:var(--accent); color:#fff; border-radius:6px; padding:3px 8px; font-size:0.75rem; font-weight:800; letter-spacing:0.5px;">
        <i class="bi bi-pie-chart-fill"></i> RINGKASAN EKSEKUTIF
      </span>
      <strong style="color:var(--text); font-size:0.95rem;">Kebutuhan Anggaran Belanja PPPK-PW Tahun Anggaran <?= $filter['year'] ?></strong>
    </div>
    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; font-size:0.78rem;">
      <span class="badge" style="background:#e0f2fe; color:#0369a1; font-weight:700; border:1px solid #bae6fd;">
        <i class="bi bi-wallet2"></i> Sumber Dana: <?= esc($filter['sumber_dana']) ?>
      </span>
      <span class="badge badge-info">
        <i class="bi bi-people-fill"></i> <?= number_format($summary['total_pegawai'], 0, ',', '.') ?> Pegawai Aktif
      </span>
      <?php if (! empty($activeScenario)): ?>
        <span class="badge badge-success">
          <i class="bi bi-bookmark-fill"></i> <?= esc($activeScenario['judul']) ?> (<?= strtoupper($activeScenario['status']) ?>)
        </span>
      <?php endif; ?>
    </div>
  </div>

  <!-- 3-Panel Grid: Grand Total + Pilar 1 DPA SKPD + Pilar 2 DPA PPKD -->
  <div class="budget-board-grid">
    
    <!-- PANEL 1: HERO - GRAND TOTAL APBD -->
    <div class="budget-board-col budget-hero-col">
      <div>
        <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-3); font-weight:800; letter-spacing:0.5px; display:flex; align-items:center; gap:6px;">
          <i class="bi bi-bank" style="color:#059669;"></i> Total Kebutuhan Anggaran (Grand Total)
        </div>
        <div class="budget-nominal-hero" title="<?= rupiah($summary['grand_total']) ?>">
          <?= rupiah($summary['grand_total']) ?>
        </div>
        <div style="font-size:0.8rem; color:var(--text-2); line-height:1.45;">
          Alokasi kumulatif belanja upah flat &amp; premi jaminan sosial pemberi kerja (Pemda) untuk <strong><?= number_format($summary['total_pegawai'], 0, ',', '.') ?> Jiwa</strong> PPPK-PW.
        </div>
      </div>

      <!-- Ratio Visual Distribution Bar -->
      <div style="margin-top:16px; padding-top:12px; border-top:1px dashed var(--border);">
        <div style="display:flex; justify-content:space-between; font-size:0.75rem; margin-bottom:5px; font-weight:700;">
          <span style="color:#2563EB;">Gaji: <?= $pctUpah ?>%</span>
          <span style="color:#7C3AED;">Jamsos PPKD: <?= $pctPpkd ?>%</span>
        </div>
        <div style="height:8px; background:#EDE9FE; border-radius:4px; overflow:hidden; display:flex;">
          <div style="width:<?= $pctUpah ?>%; height:100%; background:#2563EB;" title="Belanja Gaji: <?= $pctUpah ?>%"></div>
          <div style="width:<?= $pctPpkd ?>%; height:100%; background:#7C3AED;" title="Premi Jaminan Sosial: <?= $pctPpkd ?>%"></div>
        </div>
      </div>
    </div>

    <!-- PANEL 2: PILAR 1 - BELANJA GAJI PADA DPA SKPD -->
    <div class="budget-board-col">
      <div>
        <div style="display:flex; justify-content:space-between; align-items:center;">
          <span style="background:#EFF6FF; color:#1D4ED8; font-size:0.7rem; font-weight:800; padding:2px 7px; border-radius:4px; border:1px solid #BFDBFE;">
            PILAR 1 &bull; DPA SKPD
          </span>
          <span style="font-size:0.72rem; color:var(--text-3); font-weight:600;">Koefisien: <?= $filter['durasi_upah'] ?> Bln</span>
        </div>
        <div style="font-size:0.78rem; font-weight:700; color:var(--text); margin-top:6px;">Belanja Gaji / Jasa Tenaga</div>
        <div class="budget-nominal-pillar" style="color:#1D4ED8;" title="<?= rupiah($summary['total_upah']) ?>">
          <?= rupiah($summary['total_upah']) ?>
        </div>
        <div style="font-size:0.75rem; color:var(--text-3);">
          Akun BAS: <code style="font-size:0.75rem;">5.1.02.02.01.0013</code>
        </div>
      </div>

      <div style="margin-top:14px; padding-top:10px; border-top:1px dashed var(--border); font-size:0.78rem; display:flex; flex-direction:column; gap:4px;">
        <div style="display:flex; justify-content:space-between; color:var(--text-2);">
          <span>Beban Riil per Bulan:</span>
          <strong><?= rupiah($summary['total_gaji_bln']) ?></strong>
        </div>
        <div style="display:flex; justify-content:space-between; color:var(--text-2);">
          <span>Pagu Reguler 12 Bulan:</span>
          <span style="color:#1D4ED8; font-weight:700;"><?= rupiah($summary['pagu_dpa_skpd_12bln']) ?></span>
        </div>
        <?php if ((int)$filter['durasi_upah'] > 12): ?>
        <div style="display:flex; justify-content:space-between; color:#059669; font-weight:700;">
          <span>Termasuk Alokasi THR / G13:</span>
          <span><?= rupiah($summary['total_upah'] - $summary['pagu_dpa_skpd_12bln']) ?></span>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- PANEL 3: PILAR 2 - PREMI JAMINAN SOSIAL PADA DPA PPKD (BPKAD) -->
    <div class="budget-board-col">
      <div>
        <div style="display:flex; justify-content:space-between; align-items:center;">
          <span style="background:#F5F3FF; color:#6D28D9; font-size:0.7rem; font-weight:800; padding:2px 7px; border-radius:4px; border:1px solid #DDD6FE;">
            PILAR 2 &bull; DPA PPKD BPKAD
          </span>
          <span style="font-size:0.72rem; color:var(--text-3); font-weight:600;">Beban Pemberi Kerja</span>
        </div>
        <div style="font-size:0.78rem; font-weight:700; color:var(--text); margin-top:6px;">Premi Jaminan Sosial (BPJS, JKK, JKM)</div>
        <div class="budget-nominal-pillar" style="color:#6D28D9;" title="<?= rupiah($summary['pagu_dpa_ppkd_total']) ?>">
          <?= rupiah($summary['pagu_dpa_ppkd_total']) ?>
        </div>
        <div style="font-size:0.75rem; color:var(--text-3);">
          Akun BAS: <code style="font-size:0.75rem;">5.1.01.03.07.xxxx</code>
        </div>
      </div>

      <!-- Itemized 3 Jamsos Components -->
      <div style="margin-top:14px; padding-top:10px; border-top:1px dashed var(--border); font-size:0.77rem; display:flex; flex-direction:column; gap:5px;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
          <span style="color:var(--text-2); display:flex; align-items:center; gap:5px;">
            <span style="width:7px; height:7px; border-radius:50%; background:#7C3AED; display:inline-block;"></span>
            BPJS Kesehatan (4%):
          </span>
          <strong style="color:#7C3AED;"><?= rupiah($summary['total_bpjs']) ?></strong>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center;">
          <span style="color:var(--text-2); display:flex; align-items:center; gap:5px;">
            <span style="width:7px; height:7px; border-radius:50%; background:#D97706; display:inline-block;"></span>
            JKK Pemda (<?= esc($jkkLblPA) ?>):
          </span>
          <strong style="color:#D97706;"><?= rupiah($summary['total_jkk']) ?></strong>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center;">
          <span style="color:var(--text-2); display:flex; align-items:center; gap:5px;">
            <span style="width:7px; height:7px; border-radius:50%; background:#DC2626; display:inline-block;"></span>
            JKM Pemda (<?= esc($jkmLblPA) ?>):
          </span>
          <strong style="color:#DC2626;"><?= rupiah($summary['total_jkm']) ?></strong>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- FILTER & SIMULATION PARAMETERS FORM -->
<div class="card" style="padding:16px 20px; margin-bottom:18px;">
  <form action="<?= site_url('perencanaan-anggaran') ?>" method="get" id="filterForm">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; border-bottom:1px solid var(--border); padding-bottom:8px; flex-wrap:wrap; gap:8px;">
      <div style="font-weight:700; font-size:0.9rem; color:var(--text); display:flex; align-items:center; gap:6px;">
        <i class="bi bi-sliders2"></i> Parameter Simulasi Anggaran TA <?= $filter['year'] ?>
      </div>
      <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
        <span style="font-size:0.75rem; color:var(--text-3); font-weight:600;">Pilihan Cepat:</span>
        <button type="button" class="btn btn-xs btn-secondary" onclick="setPlanPreset(12, 12, 12, 12)" title="Setel Gaji 12 Bulan Penuh (Standar Tahunan)">
          <i class="bi bi-calendar-check" style="color:#059669;"></i> 12 Bln (Reguler)
        </button>
        <button type="button" class="btn btn-xs btn-secondary" onclick="setPlanPreset(13, 12, 12, 12)" title="Setel Gaji 13 Bulan (Termasuk Gaji ke-13)">
          <i class="bi bi-cash" style="color:#2563EB;"></i> 13 Bln (+ Gaji 13)
        </button>
        <button type="button" class="btn btn-xs btn-secondary" onclick="setPlanPreset(14, 12, 12, 12)" title="Setel Gaji 14 Bulan (Termasuk Gaji ke-13 & THR)">
          <i class="bi bi-gift" style="color:#7C3AED;"></i> 14 Bln (+ THR)
        </button>
      </div>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap:12px; align-items:flex-end;">
      <!-- Tahun Anggaran -->
      <div class="form-group" style="margin:0;">
        <label class="form-label" style="font-size:0.78rem; font-weight:700;">Tahun Anggaran</label>
        <select name="year" class="form-control form-control-sm">
          <?php for ($y = 2028; $y >= 2026; $y--): ?>
            <option value="<?= $y ?>" <?= (int) $filter['year'] === $y ? 'selected' : '' ?>>TA <?= $y ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <!-- Koefisien Bulan Gaji -->
      <div class="form-group" style="margin:0;">
        <label class="form-label" style="font-size:0.78rem; font-weight:700;">Bulan Gaji (1-14)</label>
        <div style="display:flex; align-items:center; gap:4px;">
          <input type="number" name="durasi_upah" min="1" max="14" value="<?= $filter['durasi_upah'] ?>" class="form-control form-control-sm">
          <span style="font-size:0.8rem; color:var(--text-3);">Bln</span>
        </div>
      </div>

      <!-- Koefisien Bulan BPJS -->
      <div class="form-group" style="margin:0;">
        <label class="form-label" style="font-size:0.78rem; font-weight:700;">Bulan BPJS 4%</label>
        <div style="display:flex; align-items:center; gap:4px;">
          <input type="number" name="durasi_bpjs" min="1" max="14" value="<?= $filter['durasi_bpjs'] ?>" class="form-control form-control-sm">
          <span style="font-size:0.8rem; color:var(--text-3);">Bln</span>
        </div>
      </div>

      <!-- Koefisien Bulan JKK -->
      <div class="form-group" style="margin:0;">
        <label class="form-label" style="font-size:0.78rem; font-weight:700;">Bulan JKK <?= esc($jkkLblPA) ?></label>
        <div style="display:flex; align-items:center; gap:4px;">
          <input type="number" name="durasi_jkk" min="1" max="14" value="<?= $filter['durasi_jkk'] ?>" class="form-control form-control-sm">
          <span style="font-size:0.8rem; color:var(--text-3);">Bln</span>
        </div>
      </div>

      <!-- Koefisien Bulan JKM -->
      <div class="form-group" style="margin:0;">
        <label class="form-label" style="font-size:0.78rem; font-weight:700;">Bulan JKM <?= esc($jkmLblPA) ?></label>
        <div style="display:flex; align-items:center; gap:4px;">
          <input type="number" name="durasi_jkm" min="1" max="14" value="<?= $filter['durasi_jkm'] ?>" class="form-control form-control-sm">
          <span style="font-size:0.8rem; color:var(--text-3);">Bln</span>
        </div>
      </div>

      <!-- Sumber Dana -->
      <div class="form-group" style="margin:0; grid-column:span 2;">
        <label class="form-label" style="font-size:0.78rem; font-weight:700;">Sumber Dana Pendanaan</label>
        <select name="sumber_dana" class="form-control form-control-sm" style="font-weight:700;">
          <option value="SEMUA" <?= strtoupper($filter['sumber_dana']) === 'SEMUA' ? 'selected' : '' ?>>-- Semua Sumber Dana (APBD &amp; BLUD) --</option>
          <option value="APBD" <?= strtoupper($filter['sumber_dana']) === 'APBD' ? 'selected' : '' ?>>APBD (Kas Umum Daerah / APBD Murni)</option>
          <option value="BLUD" <?= strtoupper($filter['sumber_dana']) === 'BLUD' ? 'selected' : '' ?>>BLUD (Badan Layanan Umum Daerah - RSUD)</option>
        </select>
      </div>

      <!-- SKPD Filter -->
      <div class="form-group" style="margin:0;">
        <label class="form-label" style="font-size:0.78rem; font-weight:700;">Filter SKPD</label>
        <select name="skpd_id" class="form-control form-control-sm">
          <option value="0">-- Seluruh SKPD Pemprov --</option>
          <?php foreach ($skpdList as $sk): ?>
            <option value="<?= $sk['id_skpd'] ?>" <?= (int) $filter['skpd_id'] === (int) $sk['id_skpd'] ? 'selected' : '' ?>>
              <?= esc($sk['kode_skpd'] ? $sk['kode_skpd'] . ' - ' : '') ?><?= esc($sk['nama_skpd']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Tombol Hitung -->
      <div style="display:flex; gap:6px;">
        <button type="submit" class="btn btn-sm btn-primary" style="height:32px;">
          <i class="bi bi-arrow-repeat"></i> Hitung Ulang
        </button>
        <a href="<?= site_url('perencanaan-anggaran') ?>" class="btn btn-sm btn-secondary" style="height:32px;" title="Reset Parameter">
          <i class="bi bi-x-circle"></i>
        </a>
      </div>
    </div>
  </form>
</div>

<!-- DUAL BUDGETING REGULATORY NOTE -->
<div class="card" style="margin-bottom:18px; border:1px solid #C7D2FE; background:linear-gradient(135deg, #F8FAFC 0%, #EEF2FF 100%); padding:12px 18px;">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
    <div style="display:flex; align-items:center; gap:8px;">
      <span style="background:#4F46E5; color:#fff; border-radius:6px; padding:3px 8px; font-size:0.72rem; font-weight:800; letter-spacing:0.5px;">
        <i class="bi bi-shield-check"></i> DUAL BUDGETING SIPD
      </span>
      <span style="color:#1E1B4B; font-weight:700; font-size:0.88rem;">
        Pedoman Penganggaran Belanja PPPK-PW pada APBD:
      </span>
      <span style="font-size:0.82rem; color:#374151;">
        <strong>Pilar 1 DPA SKPD</strong> (Belanja Gaji Akun <code>5.1.02</code>) &amp; <strong>Pilar 2 DPA PPKD BPKAD</strong> (Premi Jamsos Akun <code>5.1.01</code>)
      </span>
    </div>
    <div style="font-size:0.75rem; color:#4338CA; font-weight:600;">
      <i class="bi bi-info-circle-fill"></i> Permendagri 90/2019 &bull; PP 70/2015 &bull; Perpres 64/2020
    </div>
  </div>
</div>

<!-- TABS NAVIGATION -->
<div class="card" style="margin-bottom:20px;">
  <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border); padding:10px 18px; flex-wrap:wrap; gap:10px;">
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <button type="button" class="btn btn-sm btn-primary" id="btnTabRka" onclick="switchPlanTab('rka')">
        <i class="bi bi-table"></i> Kertas Kerja RKA SIPD (<?= count($rekapRumpun) ?> Rumpun)
      </button>
      <button type="button" class="btn btn-sm btn-secondary" id="btnTabGaji" onclick="switchPlanTab('gaji')">
        <i class="bi bi-cash-stack"></i> Kalkulasi Anggaran Gaji (<?= rupiah($summary['total_upah'], false) ?>)
      </button>
      <button type="button" class="btn btn-sm btn-secondary" id="btnTabJabatan" onclick="switchPlanTab('jabatan')">
        <i class="bi bi-diagram-3"></i> Rekap per Jabatan (<?= count($rekapJabatanSpesifik) ?>)
      </button>
      <button type="button" class="btn btn-sm btn-secondary" id="btnTabSkpd" onclick="switchPlanTab('skpd')">
        <i class="bi bi-buildings"></i> Rekap per SKPD (<?= count($rekapSkpd) ?>)
      </button>
      <button type="button" class="btn btn-sm btn-secondary" id="btnTabDetail" onclick="switchPlanTab('detail')">
        <i class="bi bi-people"></i> Rincian By Name (<?= min(150, $total_pegawai_count) ?>/<?= $total_pegawai_count ?>)
      </button>
      <button type="button" class="btn btn-sm btn-secondary" id="btnTabSkenario" onclick="switchPlanTab('skenario')">
        <i class="bi bi-folder-check"></i> Skenario Tersimpan (<?= count($savedScenarios) ?>)
      </button>
    </div>

    <div style="font-size:0.8rem; color:var(--text-3);">
      Tahun Anggaran: <strong>TA <?= $filter['year'] ?></strong> | Status: <strong style="color:var(--primary);"><?= ! empty($activeScenario) ? strtoupper($activeScenario['status']) : 'DRAF SIMULASI' ?></strong>
    </div>
  </div>

  <!-- TAB 1: KERTAS KERJA RKA SIPD-RI (Persis Screenshot User) -->
  <div id="tabContentRka" style="display:block; padding:0;">
    <div style="padding:12px 18px; background:rgba(37, 99, 235, 0.05); border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
      <div>
        <span style="font-weight:800; color:var(--primary); font-size:0.9rem;">
          <i class="bi bi-check-circle-fill"></i> Total Terhitung: <?= number_format($summary['total_pegawai'], 0, ',', '.') ?> Jiwa PPPK Paruh Waktu
        </span>
        <span style="font-size:0.8rem; color:var(--text-2); margin-left:8px;">
          (100% Seluruh Pegawai Berdasarkan Jabatan Terpetakan ke Akun RKA SIPD-RI Permendagri 90/2019)
        </span>
      </div>
      <div style="display:flex; gap:6px; flex-wrap:wrap;">
        <?php foreach ($rekapRumpun as $cr): ?>
          <?php if ($cr['count'] === 0) continue; ?>
          <span class="badge badge-secondary" style="font-size:0.72rem; padding:4px 8px;">
            <?= esc($cr['label']) ?>: <strong><?= number_format($cr['count'], 0, ',', '.') ?> Jiwa</strong>
          </span>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table" style="margin:0; font-size:0.85rem;">
        <thead>
          <tr style="background:var(--card-hover);">
            <th style="width:170px;">Kode Rekening</th>
            <th>Uraian Rekening Belanja &amp; Rincian Komponen</th>
            <th style="width:190px;" class="text-center">Koefisien Volume</th>
            <th style="width:100px;" class="text-center">Satuan</th>
            <th style="width:140px;" class="text-right">Harga Satuan (Rp)</th>
            <th style="width:170px;" class="text-right">Jumlah Total (Rp)</th>
          </tr>
        </thead>
        <tbody>
          <!-- ======================================================== -->
          <!-- I. BELANJA GAJI / JASA TENAGA PPPK PARUH WAKTU (6 RUMPUN) -->
          <!-- ======================================================== -->
          <tr style="background:#F0FDF4; border-top:2px solid #16A34A; border-bottom:1px solid #BBF7D0;">
            <td colspan="6" style="padding:10px 16px;">
              <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                <span style="font-weight:900; color:#166534; font-size:0.92rem;">
                  <i class="bi bi-cash-stack" style="margin-right:6px;"></i> I. BELANJA GAJI / JASA TENAGA PPPK PARUH WAKTU (AKUN BAS 5.1.02.02.0002.00008 s/d 00013)
                </span>
                <span style="font-size:0.75rem; color:#15803D; font-weight:700;">
                  Koefisien: <?= $filter['durasi_upah'] ?> Bulan &bull; Gaji Flat Database Riil (Gapok + Tunjangan)
                </span>
              </div>
            </td>
          </tr>
          <?php foreach ($rekapRumpun as $cr): ?>
            <?php if ($cr['count'] === 0) continue; ?>
            <tr style="background:rgba(22, 163, 74, 0.02); border-bottom:1px solid var(--border);">
              <td style="font-weight:700; font-family:monospace; color:#15803D;">
                <?= esc($cr['kode_upah']) ?>
              </td>
              <td>
                <div style="font-weight:800; color:var(--text);"><?= esc('Belanja Gaji / Jasa Tenaga PPPK Paruh Waktu pada ' . $cr['label']) ?></div>
                <div style="font-size:0.75rem; color:#15803D; margin-top:2px; font-weight:700;">
                  [#] <?= esc('Belanja Gaji PPPK Paruh Waktu pada ' . $cr['label']) ?>
                </div>
                <div style="font-size:0.72rem; color:var(--text-3);">
                  Sumber Dana: <strong><?= esc($cr['sumber_dana']) ?></strong>
                </div>
                <div style="font-size:0.75rem; font-weight:600; margin-top:3px; color:var(--text);">
                  [-] <?= esc($cr['sub_upah']) ?>
                </div>
                <div style="font-size:0.7rem; color:var(--text-3); font-style:italic;">
                  Spesifikasi: Gaji Flat Riil Database (<?= esc($cr['spesifikasi_upah']) ?>)
                </div>
                <?php if (! empty($cr['jabatan_breakdown'])): ?>
                  <div style="margin-top:6px; font-size:0.72rem; color:var(--text-2); background:rgba(22, 163, 74, 0.06); padding:4px 8px; border-radius:4px; border-left:3px solid #16A34A;">
                    <strong style="color:var(--text);"><i class="bi bi-people-fill"></i> Komposisi <?= count($cr['jabatan_breakdown']) ?> Jabatan Riil (<?= number_format($cr['count'], 0, ',', '.') ?> Jiwa):</strong>
                    <?php
                      $jItems = [];
                      foreach ($cr['jabatan_breakdown'] as $jName => $jCnt) {
                          $jItems[] = '<span style="font-weight:600;">' . esc($jName) . '</span> (' . number_format($jCnt, 0, ',', '.') . ' orang)';
                      }
                      echo implode(' &bull; ', $jItems);
                    ?>
                  </div>
                <?php endif; ?>
              </td>
              <td class="text-center" style="font-weight:700; white-space:nowrap;">
                <?= number_format($cr['count'], 0, ',', '.') ?> Orang &times; <?= $cr['durasi_upah'] ?> Bulan
              </td>
              <td class="text-center" style="color:var(--text-3);">Orang / Bulan</td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($cr['avg_bruto_bln'], false) ?></td>
              <td class="text-right" style="font-weight:800; color:#15803D; font-family:monospace;"><?= rupiah($cr['anggaran_upah']) ?></td>
            </tr>
          <?php endforeach; ?>
          <tr style="background:#F0FDF4; font-weight:800; border-bottom:2px solid #BBF7D0;">
            <td colspan="5" class="text-right" style="padding:10px 14px; font-size:0.85rem; color:#166534;">SUB TOTAL BELANJA GAJI PPPK PARUH WAKTU:</td>
            <td class="text-right" style="font-weight:900; color:#166534; font-family:monospace; padding:10px 14px; font-size:1rem;">
              <?= rupiah($summary['total_upah']) ?>
            </td>
          </tr>

          <!-- ======================================================== -->
          <!-- II. BELANJA IURAN JAMINAN KESEHATAN (BPJS 4% PEMDA)     -->
          <!-- ======================================================== -->
          <tr style="background:#EFF6FF; border-top:2px solid #2563EB; border-bottom:1px solid #BFDBFE;">
            <td colspan="6" style="padding:10px 16px;">
              <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                <span style="font-weight:900; color:#1E40AF; font-size:0.92rem;">
                  <i class="bi bi-shield-plus" style="margin-right:6px;"></i> II. BELANJA IURAN JAMINAN KESEHATAN (BPJS 4% BEBAN PEMDA) (AKUN BAS 5.1.02.02.0002.00014 s/d 00021)
                </span>
                <span style="font-size:0.75rem; color:#1D4ED8; font-weight:700;">
                  Koefisien: <?= $filter['durasi_bpjs'] ?> Bulan &bull; Plafon Maks Upah Rp 12.000.000 (Perpres 64/2020)
                </span>
              </div>
            </td>
          </tr>
          <?php foreach ($rekapRumpun as $cr): ?>
            <?php if ($cr['count'] === 0) continue; ?>
            <tr style="background:rgba(37, 99, 235, 0.02); border-bottom:1px solid var(--border);">
              <td style="font-weight:700; font-family:monospace; color:var(--primary);">
                <?= esc($cr['kode_bpjs']) ?>
              </td>
              <td>
                <div style="font-weight:800; color:var(--text);"><?= esc('Belanja Iuran Jaminan Kesehatan bagi PPPK Paruh Waktu pada ' . $cr['label']) ?></div>
                <div style="font-size:0.75rem; color:#2563EB; margin-top:2px; font-weight:700;">
                  [#] <?= esc('Belanja Iuran Jaminan Kesehatan bagi PPPK Paruh Waktu pada ' . $cr['label']) ?>
                </div>
                <div style="font-size:0.72rem; color:var(--text-3);">
                  Sumber Dana: <strong><?= esc($cr['sumber_dana']) ?></strong>
                </div>
                <div style="font-size:0.75rem; font-weight:600; margin-top:3px; color:var(--text);">
                  [-] <?= esc($cr['sub_bpjs']) ?>
                </div>
                <div style="font-size:0.7rem; color:var(--text-3); font-style:italic;">
                  Spesifikasi: Belanja Iuran Jaminan Kesehatan bagi PPPK Paruh Waktu (4% Beban Pemda)
                </div>
              </td>
              <td class="text-center" style="font-weight:700; white-space:nowrap;">
                <?= number_format($cr['count'], 0, ',', '.') ?> Orang &times; <?= $cr['durasi_bpjs'] ?> Bulan
              </td>
              <td class="text-center" style="color:var(--text-3);">Orang / Bulan</td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($cr['avg_bpjs_bln'], false) ?></td>
              <td class="text-right" style="font-weight:800; color:#2563EB; font-family:monospace;"><?= rupiah($cr['anggaran_bpjs']) ?></td>
            </tr>
          <?php endforeach; ?>
          <tr style="background:#EFF6FF; font-weight:800; border-bottom:2px solid #BFDBFE;">
            <td colspan="5" class="text-right" style="padding:10px 14px; font-size:0.85rem; color:#1E40AF;">SUB TOTAL IURAN JAMINAN KESEHATAN (4% PEMDA):</td>
            <td class="text-right" style="font-weight:900; color:#1E40AF; font-family:monospace; padding:10px 14px; font-size:1rem;">
              <?= rupiah($summary['total_bpjs']) ?>
            </td>
          </tr>

          <!-- ======================================================== -->
          <!-- III. BELANJA IURAN JAMINAN KECELAKAAN KERJA (JKK 0,24%)   -->
          <!-- ======================================================== -->
          <tr style="background:#FFFBEB; border-top:2px solid #D97706; border-bottom:1px solid #FDE68A;">
            <td colspan="6" style="padding:10px 16px;">
              <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                <span style="font-weight:900; color:#92400E; font-size:0.92rem;">
                  <i class="bi bi-shield-check" style="margin-right:6px;"></i> III. BELANJA IURAN JAMINAN KECELAKAAN KERJA (JKK <?= esc($jkkLblPA) ?> BEBAN PEMDA) (AKUN BAS 5.1.02.02.0002.00022 s/d 00029)
                </span>
                <span style="font-size:0.75rem; color:#B45309; font-weight:700;">
                  Koefisien: <?= $filter['durasi_jkk'] ?> Bulan &bull; Tarif <?= esc($jkkLblPA) ?> dari Gaji Pokok (PP 70/2015)
                </span>
              </div>
            </td>
          </tr>
          <?php foreach ($rekapRumpun as $cr): ?>
            <?php if ($cr['count'] === 0) continue; ?>
            <tr style="background:rgba(245, 158, 11, 0.02); border-bottom:1px solid var(--border);">
              <td style="font-weight:700; font-family:monospace; color:#D97706;">
                <?= esc($cr['kode_jkk']) ?>
              </td>
              <td>
                <div style="font-weight:800; color:var(--text);"><?= esc('Belanja Iuran Jaminan Kecelakaan Kerja bagi PPPK Paruh Waktu pada ' . $cr['label']) ?></div>
                <div style="font-size:0.75rem; color:#D97706; margin-top:2px; font-weight:700;">
                  [#] <?= esc('Belanja Iuran Jaminan Kecelakaan Kerja bagi PPPK Paruh Waktu pada ' . $cr['label']) ?>
                </div>
                <div style="font-size:0.72rem; color:var(--text-3);">
                  Sumber Dana: <strong><?= esc($cr['sumber_dana']) ?></strong>
                </div>
                <div style="font-size:0.75rem; font-weight:600; margin-top:3px; color:var(--text);">
                  [-] <?= esc($cr['sub_jkk']) ?>
                </div>
                <div style="font-size:0.7rem; color:var(--text-3); font-style:italic;">
                  Spesifikasi: <?= esc($cr['spesifikasi_upah']) ?> (<?= esc($jkkLblPA) ?> Beban Pemda)
                </div>
              </td>
              <td class="text-center" style="font-weight:700; white-space:nowrap;">
                <?= number_format($cr['count'], 0, ',', '.') ?> Orang &times; <?= $cr['durasi_jkk'] ?> Bulan
              </td>
              <td class="text-center" style="color:var(--text-3);">Orang / Bulan</td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($cr['avg_jkk_bln'], false) ?></td>
              <td class="text-right" style="font-weight:800; color:#D97706; font-family:monospace;"><?= rupiah($cr['anggaran_jkk']) ?></td>
            </tr>
          <?php endforeach; ?>
          <tr style="background:#FFFBEB; font-weight:800; border-bottom:2px solid #FDE68A;">
            <td colspan="5" class="text-right" style="padding:10px 14px; font-size:0.85rem; color:#92400E;">SUB TOTAL IURAN JKK (<?= esc($jkkLblPA) ?> PEMDA):</td>
            <td class="text-right" style="font-weight:900; color:#92400E; font-family:monospace; padding:10px 14px; font-size:1rem;">
              <?= rupiah($summary['total_jkk']) ?>
            </td>
          </tr>

          <!-- ======================================================== -->
          <!-- IV. BELANJA IURAN JAMINAN KEMATIAN (JKM 0,72%)           -->
          <!-- ======================================================== -->
          <tr style="background:#FEF2F2; border-top:2px solid #DC2626; border-bottom:1px solid #FECACA;">
            <td colspan="6" style="padding:10px 16px;">
              <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                <span style="font-weight:900; color:#991B1B; font-size:0.92rem;">
                  <i class="bi bi-heart-pulse" style="margin-right:6px;"></i> IV. BELANJA IURAN JAMINAN KEMATIAN (JKM <?= esc($jkmLblPA) ?> BEBAN PEMDA) (AKUN BAS 5.1.02.02.0002.00030 s/d 00037)
                </span>
                <span style="font-size:0.75rem; color:#B91C1C; font-weight:700;">
                  Koefisien: <?= $filter['durasi_jkm'] ?> Bulan &bull; Tarif <?= esc($jkmLblPA) ?> dari Gaji Pokok (PP 70/2015)
                </span>
              </div>
            </td>
          </tr>
          <?php foreach ($rekapRumpun as $cr): ?>
            <?php if ($cr['count'] === 0) continue; ?>
            <tr style="background:rgba(239, 68, 68, 0.02); border-bottom:1px solid var(--border);">
              <td style="font-weight:700; font-family:monospace; color:#DC2626;">
                <?= esc($cr['kode_jkm']) ?>
              </td>
              <td>
                <div style="font-weight:800; color:var(--text);"><?= esc('Belanja Iuran Jaminan Kematian bagi PPPK Paruh Waktu pada ' . $cr['label']) ?></div>
                <div style="font-size:0.75rem; color:#DC2626; margin-top:2px; font-weight:700;">
                  [#] <?= esc('Belanja Iuran Jaminan Kematian bagi PPPK Paruh Waktu pada ' . $cr['label']) ?>
                </div>
                <div style="font-size:0.72rem; color:var(--text-3);">
                  Sumber Dana: <strong><?= esc($cr['sumber_dana']) ?></strong>
                </div>
                <div style="font-size:0.75rem; font-weight:600; margin-top:3px; color:var(--text);">
                  [-] <?= esc($cr['sub_jkm']) ?>
                </div>
                <div style="font-size:0.7rem; color:var(--text-3); font-style:italic;">
                  Spesifikasi: <?= esc($cr['spesifikasi_upah']) ?> (<?= esc($jkmLblPA) ?> Beban Pemda)
                </div>
              </td>
              <td class="text-center" style="font-weight:700; white-space:nowrap;">
                <?= number_format($cr['count'], 0, ',', '.') ?> Orang &times; <?= $cr['durasi_jkm'] ?> Bulan
              </td>
              <td class="text-center" style="color:var(--text-3);">Orang / Bulan</td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($cr['avg_jkm_bln'], false) ?></td>
              <td class="text-right" style="font-weight:800; color:#DC2626; font-family:monospace;"><?= rupiah($cr['anggaran_jkm']) ?></td>
            </tr>
          <?php endforeach; ?>
          <tr style="background:#FEF2F2; font-weight:800; border-bottom:2px solid #FECACA;">
            <td colspan="5" class="text-right" style="padding:10px 14px; font-size:0.85rem; color:#991B1B;">SUB TOTAL IURAN JKM (<?= esc($jkmLblPA) ?> PEMDA):</td>
            <td class="text-right" style="font-weight:900; color:#991B1B; font-family:monospace; padding:10px 14px; font-size:1rem;">
              <?= rupiah($summary['total_jkm']) ?>
            </td>
          </tr>
        </tbody>
        <tfoot>
          <tr style="background:var(--card-hover); font-weight:900; font-size:0.95rem;">
            <td colspan="5" class="text-right" style="padding:14px;">TOTAL KEBUTUHAN ANGGARAN BELANJA BARANG &amp; JASA (APBD):</td>
            <td class="text-right" style="color:#059669; font-family:monospace; padding:14px; font-size:1.1rem; border-top:2px solid var(--border);">
              <?= rupiah($summary['grand_total']) ?>
            </td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- TAB KHUSUS: KALKULASI ANGGARAN BELANJA GAJI PPPK PARUH WAKTU -->
  <div id="tabContentGaji" style="display:none; padding:0;">
    <div style="padding:14px 20px; background:#F0FDF4; border-bottom:1px solid #BBF7D0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <div style="font-weight:800; font-size:1.05rem; color:#166534; display:flex; align-items:center; gap:8px;">
          <i class="bi bi-cash-stack"></i> Kalkulasi Proyeksi Anggaran Belanja Gaji PPPK Paruh Waktu
        </div>
        <div style="font-size:0.8rem; color:#15803D; margin-top:2px;">
          Perhitungan kebutuhan alokasi belanja gaji pokok flat berbasis database riil untuk seluruh <strong><?= number_format($summary['total_pegawai'], 0, ',', '.') ?> Jiwa</strong> pegawai aktif.
        </div>
      </div>
      <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
        <span style="font-size:0.75rem; color:#166534; font-weight:700;">Simulasi Jumlah Bulan Gaji:</span>
        <button type="button" class="btn btn-xs <?= (int) $filter['durasi_upah'] === 12 ? 'btn-success' : 'btn-secondary' ?>" onclick="setPlanPreset(12, <?= $filter['durasi_bpjs'] ?>, <?= $filter['durasi_jkk'] ?>, <?= $filter['durasi_jkm'] ?>)">
          12 Bulan (Reguler)
        </button>
        <button type="button" class="btn btn-xs <?= (int) $filter['durasi_upah'] === 13 ? 'btn-primary' : 'btn-secondary' ?>" onclick="setPlanPreset(13, <?= $filter['durasi_bpjs'] ?>, <?= $filter['durasi_jkk'] ?>, <?= $filter['durasi_jkm'] ?>)">
          13 Bulan (+ Gaji 13)
        </button>
        <button type="button" class="btn btn-xs <?= (int) $filter['durasi_upah'] === 14 ? 'btn-warning' : 'btn-secondary' ?>" onclick="setPlanPreset(14, <?= $filter['durasi_bpjs'] ?>, <?= $filter['durasi_jkk'] ?>, <?= $filter['durasi_jkm'] ?>)">
          14 Bulan (+ Gaji 13 &amp; THR)
        </button>
      </div>
    </div>

    <!-- KARTU KOMPARASI 3 SKEMA PEMBAYARAN GAJI -->
    <div style="padding:16px 20px; background:var(--card); border-bottom:1px solid var(--border);">
      <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:14px;">
        <!-- Card 1: Gaji Bulanan -->
        <div style="background:var(--field); border:1px solid var(--border); border-radius:8px; padding:12px 16px;">
          <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-3); font-weight:700;">Kebutuhan Gaji 1 Bulan</div>
          <div style="font-size:1.35rem; font-weight:900; color:var(--text); margin-top:3px;">
            <?= rupiah($summary['total_gaji_bln']) ?>
          </div>
          <div style="font-size:0.73rem; color:var(--text-3); margin-top:2px;">
            Rata-rata: <strong><?= rupiah($summary['total_pegawai'] > 0 ? $summary['total_gaji_bln'] / $summary['total_pegawai'] : 0, false) ?></strong> / pegawai
          </div>
        </div>

        <!-- Card 2: Skema 12 Bulan -->
        <div style="background:rgba(22, 163, 74, 0.05); border:1px solid #BBF7D0; border-radius:8px; padding:12px 16px; border-left:4px solid #16A34A;">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <span style="font-size:0.75rem; text-transform:uppercase; color:#15803D; font-weight:700;">Skema 12 Bulan (Reguler)</span>
            <?php if ((int) $filter['durasi_upah'] === 12): ?><span class="badge badge-success" style="font-size:0.65rem;">AKTIF</span><?php endif; ?>
          </div>
          <div style="font-size:1.35rem; font-weight:900; color:#166534; margin-top:3px;">
            <?= rupiah($summary['total_gaji_12bln']) ?>
          </div>
          <div style="font-size:0.73rem; color:#15803D; margin-top:2px;">
            Standar gaji flat 12 bulan penuh (Jan - Des)
          </div>
        </div>

        <!-- Card 3: Skema 13 Bulan (+ Gaji 13) -->
        <div style="background:rgba(37, 99, 235, 0.05); border:1px solid #BFDBFE; border-radius:8px; padding:12px 16px; border-left:4px solid #2563EB;">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <span style="font-size:0.75rem; text-transform:uppercase; color:#1D4ED8; font-weight:700;">Skema 13 Bulan (+ Gaji 13)</span>
            <?php if ((int) $filter['durasi_upah'] === 13): ?><span class="badge badge-primary" style="font-size:0.65rem;">AKTIF</span><?php endif; ?>
          </div>
          <div style="font-size:1.35rem; font-weight:900; color:#1E40AF; margin-top:3px;">
            <?= rupiah($summary['total_gaji_13bln']) ?>
          </div>
          <div style="font-size:0.73rem; color:#1D4ED8; margin-top:2px;">
            Tambahan 1 bulan gaji: <strong>+<?= rupiah($summary['total_gaji_bln']) ?></strong>
          </div>
        </div>

        <!-- Card 4: Skema 14 Bulan (+ Gaji 13 & THR) -->
        <div style="background:rgba(124, 58, 237, 0.05); border:1px solid #DDD6FE; border-radius:8px; padding:12px 16px; border-left:4px solid #7C3AED;">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <span style="font-size:0.75rem; text-transform:uppercase; color:#6D28D9; font-weight:700;">Skema 14 Bulan (+ THR)</span>
            <?php if ((int) $filter['durasi_upah'] === 14): ?><span class="badge badge-warning" style="font-size:0.65rem;">AKTIF</span><?php endif; ?>
          </div>
          <div style="font-size:1.35rem; font-weight:900; color:#5B21B6; margin-top:3px;">
            <?= rupiah($summary['total_gaji_14bln']) ?>
          </div>
          <div style="font-size:0.73rem; color:#6D28D9; margin-top:2px;">
            Tambahan Gaji 13 &amp; THR: <strong>+<?= rupiah($summary['total_gaji_bln'] * 2) ?></strong>
          </div>
        </div>
      </div>
    </div>

    <!-- TABEL 1: REKAPITULASI ANGGARAN GAJI 6 RUMPUN SIPD -->
    <div style="padding:14px 20px 8px 20px; font-weight:800; font-size:0.9rem; color:var(--text); border-bottom:1px solid var(--border); background:var(--card-hover);">
      <i class="bi bi-diagram-3"></i> Rekapitulasi Anggaran Belanja Gaji Menurut 6 Rumpun Akun RKA SIPD-RI
    </div>
    <div class="table-responsive">
      <table class="table" style="margin:0; font-size:0.85rem;">
        <thead>
          <tr style="background:var(--field);">
            <th style="width:40px;">No</th>
            <th>Rumpun Akun Belanja Gaji SIPD-RI</th>
            <th class="text-center" style="width:75px;">Jiwa</th>
            <th class="text-right">Rata-rata Gaji/Bln</th>
            <th class="text-right">Total Gaji / Bulan</th>
            <th class="text-right" style="color:#166534;">Anggaran 12 Bulan</th>
            <th class="text-right" style="color:#1E40AF;">Anggaran 13 Bulan (+Gaji 13)</th>
            <th class="text-right" style="color:#5B21B6;">Anggaran 14 Bulan (+THR)</th>
            <th class="text-center" style="width:65px;">Porsi</th>
          </tr>
        </thead>
        <tbody>
          <?php $noRg = 1; foreach ($rekapRumpun as $cr): ?>
            <?php if ($cr['count'] === 0) continue; ?>
            <?php $porsi = $summary['total_gaji_bln'] > 0 ? ($cr['tot_gaji_bln'] / $summary['total_gaji_bln']) * 100 : 0; ?>
            <tr>
              <td class="text-center"><?= $noRg++ ?></td>
              <td>
                <div style="font-weight:700; color:var(--text);"><?= esc($cr['label']) ?></div>
                <div style="font-size:0.72rem; color:var(--text-3); font-family:monospace;"><?= esc($cr['kode_upah']) ?></div>
              </td>
              <td class="text-center" style="font-weight:700;"><?= number_format($cr['count'], 0, ',', '.') ?></td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($cr['avg_bruto_bln'], false) ?></td>
              <td class="text-right" style="font-family:monospace; font-weight:700;"><?= rupiah($cr['tot_gaji_bln']) ?></td>
              <td class="text-right" style="font-family:monospace; font-weight:700; color:#166534;"><?= rupiah($cr['gaji_12bln']) ?></td>
              <td class="text-right" style="font-family:monospace; color:#1E40AF;"><?= rupiah($cr['gaji_13bln']) ?></td>
              <td class="text-right" style="font-family:monospace; color:#5B21B6;"><?= rupiah($cr['gaji_14bln']) ?></td>
              <td class="text-center"><span class="badge badge-secondary" style="font-size:0.7rem;"><?= number_format($porsi, 1) ?>%</span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr style="background:var(--card-hover); font-weight:900; border-top:2px solid var(--border);">
            <td colspan="2" class="text-right">TOTAL KEBUTUHAN GAJI SE-PEMDA:</td>
            <td class="text-center" style="color:var(--primary); font-size:0.95rem;"><?= number_format($summary['total_pegawai'], 0, ',', '.') ?></td>
            <td class="text-right" style="font-family:monospace;"><?= rupiah($summary['total_pegawai'] > 0 ? $summary['total_gaji_bln'] / $summary['total_pegawai'] : 0, false) ?></td>
            <td class="text-right" style="font-family:monospace; color:var(--text); font-size:0.95rem;"><?= rupiah($summary['total_gaji_bln']) ?></td>
            <td class="text-right" style="font-family:monospace; color:#166534; font-size:0.95rem;"><?= rupiah($summary['total_gaji_12bln']) ?></td>
            <td class="text-right" style="font-family:monospace; color:#1E40AF; font-size:0.95rem;"><?= rupiah($summary['total_gaji_13bln']) ?></td>
            <td class="text-right" style="font-family:monospace; color:#5B21B6; font-size:0.95rem;"><?= rupiah($summary['total_gaji_14bln']) ?></td>
            <td class="text-center">100%</td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- TABEL 2: RINCIAN ANGGARAN GAJI PER JABATAN RIIL (19 JABATAN) -->
    <div style="padding:14px 20px 8px 20px; font-weight:800; font-size:0.9rem; color:var(--text); border-bottom:1px solid var(--border); border-top:2px solid var(--border); background:var(--card-hover);">
      <i class="bi bi-people"></i> Rincian Anggaran Belanja Gaji Menurut 19 Jabatan Riil di Database
    </div>
    <div class="table-responsive">
      <table class="table" style="margin:0; font-size:0.85rem;">
        <thead>
          <tr style="background:var(--field);">
            <th style="width:40px;">No</th>
            <th>Nama Jabatan Riil Pegawai PPPK-PW</th>
            <th style="width:160px;">Rumpun SIPD</th>
            <th class="text-center" style="width:70px;">Jiwa</th>
            <th class="text-right">Gaji Min</th>
            <th class="text-right">Gaji Max</th>
            <th class="text-right">Rata-rata Gaji</th>
            <th class="text-right">Kebutuhan Gaji / Bulan</th>
            <th class="text-right" style="color:#166534;">Anggaran Gaji 12 Bulan</th>
            <th class="text-right" style="color:#1E40AF;">Anggaran Gaji 13 Bulan</th>
          </tr>
        </thead>
        <tbody>
          <?php $noJg = 1; foreach ($rekapJabatanSpesifik as $rj): ?>
            <tr>
              <td class="text-center"><?= $noJg++ ?></td>
              <td style="font-weight:700; color:var(--text);"><?= esc($rj['jabatan']) ?></td>
              <td><span class="badge badge-secondary" style="font-size:0.7rem;"><?= esc(strtoupper($rj['cluster_key'])) ?></span></td>
              <td class="text-center" style="font-weight:700;"><?= number_format($rj['count'], 0, ',', '.') ?></td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($rj['min_bruto'], false) ?></td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($rj['max_bruto'], false) ?></td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($rj['avg_bruto'], false) ?></td>
              <td class="text-right" style="font-family:monospace; font-weight:700;"><?= rupiah($rj['tot_bruto_bln']) ?></td>
              <td class="text-right" style="font-family:monospace; font-weight:700; color:#166534;"><?= rupiah($rj['gaji_12bln']) ?></td>
              <td class="text-right" style="font-family:monospace; color:#1E40AF;"><?= rupiah($rj['gaji_13bln']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr style="background:var(--card-hover); font-weight:900; border-top:2px solid var(--border);">
            <td colspan="3" class="text-right">TOTAL KESELURUHAN (19 JABATAN RIIL):</td>
            <td class="text-center" style="color:var(--primary); font-size:0.95rem;"><?= number_format($summary['total_pegawai'], 0, ',', '.') ?> Jiwa</td>
            <td class="text-right" style="font-family:monospace;">Rp 1.915.500</td>
            <td class="text-right" style="font-family:monospace;">Rp 6.000.000</td>
            <td class="text-right" style="font-family:monospace;"><?= rupiah($summary['total_pegawai'] > 0 ? $summary['total_gaji_bln'] / $summary['total_pegawai'] : 0, false) ?></td>
            <td class="text-right" style="font-family:monospace; color:var(--text); font-size:0.95rem;"><?= rupiah($summary['total_gaji_bln']) ?></td>
            <td class="text-right" style="font-family:monospace; color:#166534; font-size:0.95rem;"><?= rupiah($summary['total_gaji_12bln']) ?></td>
            <td class="text-right" style="font-family:monospace; color:#1E40AF; font-size:0.95rem;"><?= rupiah($summary['total_gaji_13bln']) ?></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- TABEL 3: PENJABARAN ANGGARAN BELANJA GAJI PER SKPD INDUK & UNIT TURUNANNYA (HIERARCHICAL TREE) -->
    <div style="padding:14px 20px; font-weight:800; font-size:0.92rem; color:var(--text); border-bottom:1px solid var(--border); border-top:2px solid var(--border); background:var(--card-hover); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
      <div>
        <div style="display:flex; align-items:center; gap:8px;">
          <i class="bi bi-diagram-2" style="color:#059669; font-size:1.1rem;"></i>
          <span>Penjabaran Anggaran Gaji per SKPD Induk &amp; Unit Turunannya (DPA SKPD)</span>
          <span class="badge badge-success" style="font-size:0.7rem;"><?= count($gajiSkpdTree) ?> SKPD Induk</span>
        </div>
        <div style="font-size:0.75rem; color:var(--text-3); font-weight:500; margin-top:2px;">
          Alokasi pagu belanja gaji yang dianggarkan pada DPA masing-masing SKPD Induk beserta unit turunannya (UPTD, Balai, Biro Setda, UPPD Samsat).
        </div>
      </div>
      <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
        <div style="position:relative;">
          <i class="bi bi-search" style="position:absolute; left:9px; top:50%; transform:translateY(-50%); font-size:0.75rem; color:var(--text-3);"></i>
          <input type="text" id="treeSearchInput" placeholder="Cari SKPD / UPTD / Jabatan..." onkeyup="filterSkpdTree()" style="padding:4px 10px 4px 28px; font-size:0.8rem; border-radius:6px; border:1px solid var(--border); background:var(--field); color:var(--text); width:240px;">
        </div>
        <button type="button" class="btn btn-xs btn-secondary" onclick="expandAllBranches()" title="Buka seluruh rincian unit turunan">
          <i class="bi bi-arrows-expand"></i> Buka Semua
        </button>
        <button type="button" class="btn btn-xs btn-secondary" onclick="collapseAllBranches()" title="Tutup seluruh rincian unit turunan">
          <i class="bi bi-arrows-collapse"></i> Tutup Semua
        </button>
        <button type="button" class="btn btn-xs btn-secondary" id="btnToggleJabatan" onclick="toggleJabatanVisibility()" title="Sembunyikan / Tampilkan Baris Rincian Jabatan">
          <i class="bi bi-person-lines-fill" style="color:#059669;"></i> <span id="lblToggleJabatan">Sembunyikan Jabatan</span>
        </button>
        <a href="<?= site_url('perencanaan-anggaran/export?' . http_build_query(array_merge($filter, ['mode' => 'gaji_skpd_tree']))) ?>" class="btn btn-xs btn-primary">
          <i class="bi bi-file-earmark-spreadsheet-fill"></i> Unduh CSV Pohon
        </a>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table" id="skpdTreeTable" style="margin:0; font-size:0.84rem;">
        <thead>
          <tr style="background:var(--field);">
            <th style="width:40px;" class="text-center">No</th>
            <th style="width:170px;">Kode SKPD</th>
            <th>Satuan Kerja Perangkat Daerah (SKPD) &amp; Rincian Jabatan</th>
            <th style="width:125px;" class="text-center">Klasifikasi</th>
            <th class="text-center" style="width:70px;">Jiwa</th>
            <th class="text-right">Gaji 1 Bulan (Flat)</th>
            <th class="text-right" style="color:#166534;">Anggaran 12 Bln (Reguler)</th>
            <th class="text-right" style="color:#1E40AF;">Anggaran 13 Bln (+Gaji 13)</th>
            <th class="text-right" style="color:#5B21B6;">Anggaran 14 Bln (+THR)</th>
          </tr>
        </thead>
        <tbody>
          <?php $noTree = 1; foreach ($gajiSkpdTree as $bIdx => $branch): ?>
            <?php
              $hasKids = $branch['has_children'];
              $searchString = strtolower($branch['kode_skpd'] . ' ' . $branch['nama_skpd'] . ' ' . $branch['unit_label']);
              if (! empty($branch['induk_item'])) {
                  $searchString .= ' ' . strtolower($branch['induk_item']['nama_skpd']);
                  if (! empty($branch['induk_item']['jabatan'])) {
                      foreach ($branch['induk_item']['jabatan'] as $j) {
                          $searchString .= ' ' . strtolower($j['nama_jabatan']);
                      }
                  }
              }
              if (! empty($branch['children'])) {
                  foreach ($branch['children'] as $ck) {
                      $searchString .= ' ' . strtolower($ck['kode_skpd'] . ' ' . $ck['nama_skpd'] . ' ' . $ck['unit_label']);
                      if (! empty($ck['jabatan'])) {
                          foreach ($ck['jabatan'] as $j) {
                              $searchString .= ' ' . strtolower($j['nama_jabatan']);
                          }
                      }
                  }
              }
              if (! empty($branch['rollup_jabatan'])) {
                  foreach ($branch['rollup_jabatan'] as $j) {
                      $searchString .= ' ' . strtolower($j['nama_jabatan']);
                  }
              }
            ?>
            <!-- Baris Induk Cabang / Parent Branch -->
            <tr class="tree-branch-header <?= $hasKids ? 'has-kids' : 'no-kids' ?>"
                id="branch-row-<?= $bIdx ?>"
                data-branch-id="<?= $bIdx ?>"
                data-search="<?= esc($searchString) ?>"
                style="cursor:pointer; background:rgba(37, 99, 235, 0.03); border-top:1px solid var(--border);"
                onclick="toggleBranch(<?= $bIdx ?>)">
              <td class="text-center" style="font-weight:700; color:var(--text-3);"><?= $noTree++ ?></td>
              <td style="font-family:monospace; font-weight:700; color:var(--primary); white-space:nowrap;">
                <i class="bi bi-chevron-down tree-chevron" id="chevron-<?= $bIdx ?>" style="font-size:0.75rem; color:#2563EB; margin-right:4px; display:inline-block; transition:transform 0.15s ease;"></i>
                <?= esc($branch['kode_skpd']) ?>
              </td>
              <td>
                <div style="font-weight:800; color:var(--text); display:inline-flex; align-items:center; gap:6px; flex-wrap:wrap;">
                  <span><?= esc($branch['nama_skpd']) ?></span>
                  <?php if ($hasKids): ?>
                    <span class="badge badge-primary" style="font-size:0.68rem; font-weight:700; border-radius:12px; padding:2px 8px;">
                      <?= $branch['child_count'] ?> Sub-Unit
                    </span>
                  <?php endif; ?>
                  <span class="badge badge-secondary" style="font-size:0.68rem; font-weight:700; border-radius:12px; padding:2px 8px; background:rgba(0,0,0,0.06); color:var(--text-2);">
                    <?= count($branch['rollup_jabatan']) ?> Jabatan
                  </span>
                </div>
              </td>
              <td class="text-center">
                <span class="badge <?= $hasKids ? 'badge-primary' : 'badge-secondary' ?>" style="font-size:0.68rem; font-weight:700;">
                  <?= esc($branch['unit_label']) ?>
                </span>
              </td>
              <td class="text-center" style="font-weight:800; color:var(--text); font-size:0.9rem;">
                <?= number_format($branch['rollup_count'], 0, ',', '.') ?>
              </td>
              <td class="text-right" style="font-family:monospace; font-weight:700; color:var(--text);">
                <?= rupiah($branch['rollup_gaji_bln']) ?>
              </td>
              <td class="text-right" style="font-family:monospace; font-weight:800; color:#166534;">
                <?= rupiah($branch['rollup_gaji_12']) ?>
              </td>
              <td class="text-right" style="font-family:monospace; font-weight:700; color:#1E40AF;">
                <?= rupiah($branch['rollup_gaji_13']) ?>
              </td>
              <td class="text-right" style="font-family:monospace; font-weight:700; color:#5B21B6;">
                <?= rupiah($branch['rollup_gaji_14']) ?>
              </td>
            </tr>

            <!-- KASUS A: SKPD Induk memiliki Sub-Unit Turunan -->
            <?php if ($hasKids): ?>
              
              <!-- 1. Baris Kantor Induk (jika ada pegawai) -->
              <?php if (! empty($branch['induk_item'])): ?>
                <?php $ii = $branch['induk_item']; ?>
                <tr class="tree-child-row tree-child-of-<?= $bIdx ?>"
                    data-branch-id="<?= $bIdx ?>"
                    data-search="<?= strtolower(esc($ii['kode_skpd'] . ' ' . $ii['nama_skpd'])) ?>"
                    style="background:rgba(241, 245, 249, 0.45); border-bottom:1px solid #E2E8F0; font-weight:700;">
                  <td></td>
                  <td style="font-family:monospace; font-size:0.78rem; color:var(--text-2); padding-left:14px; white-space:nowrap;">
                    ↳ <?= esc($ii['kode_skpd']) ?>
                  </td>
                  <td style="padding-left:16px;">
                    <div style="display:inline-flex; align-items:center; gap:6px;">
                      <span style="font-weight:700; color:var(--text);">
                        <i class="bi bi-building" style="color:#64748B; margin-right:4px;"></i> Kantor Induk <?= esc($branch['nama_skpd']) ?>
                      </span>
                      <?php if (! empty($ii['jabatan'])): ?>
                        <span class="badge" style="font-size:0.62rem; background:#E2E8F0; color:#475569;">
                          <?= count($ii['jabatan']) ?> Jabatan
                        </span>
                      <?php endif; ?>
                    </div>
                  </td>
                  <td class="text-center">
                    <span class="badge badge-secondary" style="font-size:0.65rem; background:#E2E8F0; color:#334155;">
                      <?= esc($ii['unit_label']) ?>
                    </span>
                  </td>
                  <td class="text-center" style="font-weight:700; color:var(--text);">
                    <?= number_format($ii['count'], 0, ',', '.') ?>
                  </td>
                  <td class="text-right" style="font-family:monospace; font-weight:700; color:var(--text);">
                    <?= rupiah($ii['gaji_bln']) ?>
                  </td>
                  <td class="text-right" style="font-family:monospace; font-weight:700; color:#166534;">
                    <?= rupiah($ii['gaji_12bln']) ?>
                  </td>
                  <td class="text-right" style="font-family:monospace; font-weight:700; color:#1E40AF;">
                    <?= rupiah($ii['gaji_13bln']) ?>
                  </td>
                  <td class="text-right" style="font-family:monospace; font-weight:700; color:#5B21B6;">
                    <?= rupiah($ii['gaji_14bln']) ?>
                  </td>
                </tr>

                <!-- 1.1 Rincian Jabatan di Kantor Induk -->
                <?php if (! empty($ii['jabatan'])): ?>
                  <?php foreach ($ii['jabatan'] as $j): ?>
                    <tr class="tree-child-row tree-jabatan-row tree-child-of-<?= $bIdx ?>"
                        data-branch-id="<?= $bIdx ?>"
                        data-search="<?= strtolower(esc($ii['kode_skpd'] . ' ' . $j['nama_jabatan'])) ?>"
                        style="background:rgba(255, 255, 255, 0.7); border-bottom:1px dashed #E2E8F0; font-size:0.79rem;">
                      <td></td>
                      <td style="font-family:monospace; font-size:0.72rem; color:var(--text-3); padding-left:28px; white-space:nowrap;">
                        ↳ &bull;
                      </td>
                      <td style="padding-left:32px;">
                        <span style="font-weight:600; color:var(--text-2);">
                          <i class="bi bi-person-fill" style="color:#64748B; margin-right:4px; font-size:0.75rem;"></i> <?= esc($j['nama_jabatan']) ?>
                        </span>
                      </td>
                      <td class="text-center">
                        <span class="badge" style="font-size:0.62rem; background:#F1F5F9; color:#475569; border:1px solid #E2E8F0;">
                          Jabatan Induk
                        </span>
                      </td>
                      <td class="text-center" style="font-weight:700; color:var(--text-2);">
                        <?= number_format($j['count'], 0, ',', '.') ?>
                      </td>
                      <td class="text-right" style="font-family:monospace; color:var(--text-2);">
                        <?= rupiah($j['gaji_bln']) ?>
                      </td>
                      <td class="text-right" style="font-family:monospace; font-weight:700; color:#166534;">
                        <?= rupiah($j['gaji_12bln']) ?>
                      </td>
                      <td class="text-right" style="font-family:monospace; color:#1E40AF;">
                        <?= rupiah($j['gaji_13bln']) ?>
                      </td>
                      <td class="text-right" style="font-family:monospace; color:#5B21B6;">
                        <?= rupiah($j['gaji_14bln']) ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              <?php endif; ?>

              <!-- 2. Baris Sub-Unit / Turunan (UPTD, Balai, Biro, UPPD Samsat, dll.) -->
              <?php if (! empty($branch['children'])): ?>
                <?php foreach ($branch['children'] as $child): ?>
                  <tr class="tree-child-row tree-child-of-<?= $bIdx ?>"
                      data-branch-id="<?= $bIdx ?>"
                      data-search="<?= strtolower(esc($child['kode_skpd'] . ' ' . $child['nama_skpd'] . ' ' . $child['unit_label'])) ?>"
                      style="background:rgba(248, 250, 252, 0.7); border-bottom:1px solid #E2E8F0; font-weight:700;">
                    <td></td>
                    <td style="font-family:monospace; font-size:0.78rem; color:var(--text-2); padding-left:14px; white-space:nowrap;">
                      ↳ <?= esc($child['kode_skpd']) ?>
                    </td>
                    <td style="padding-left:16px;">
                      <div style="display:inline-flex; align-items:center; gap:6px;">
                        <span style="font-weight:700; color:var(--text);">
                          <i class="bi bi-building-gear" style="color:#0284C7; margin-right:4px;"></i> <?= esc($child['nama_skpd']) ?>
                        </span>
                        <?php if (! empty($child['jabatan'])): ?>
                          <span class="badge" style="font-size:0.62rem; background:#DBEAFE; color:#1E40AF;">
                            <?= count($child['jabatan']) ?> Jabatan
                          </span>
                        <?php endif; ?>
                      </div>
                    </td>
                    <td class="text-center">
                      <span class="badge badge-info" style="font-size:0.65rem;">
                        <?= esc($child['unit_label']) ?>
                      </span>
                    </td>
                    <td class="text-center" style="font-weight:700; color:var(--text);">
                      <?= number_format($child['count'], 0, ',', '.') ?>
                    </td>
                    <td class="text-right" style="font-family:monospace; font-weight:700; color:var(--text);">
                      <?= rupiah($child['gaji_bln']) ?>
                    </td>
                    <td class="text-right" style="font-family:monospace; font-weight:700; color:#166534;">
                      <?= rupiah($child['gaji_12bln']) ?>
                    </td>
                    <td class="text-right" style="font-family:monospace; font-weight:700; color:#1E40AF;">
                      <?= rupiah($child['gaji_13bln']) ?>
                    </td>
                    <td class="text-right" style="font-family:monospace; font-weight:700; color:#5B21B6;">
                      <?= rupiah($child['gaji_14bln']) ?>
                    </td>
                  </tr>

                  <!-- 2.1 Rincian Jabatan di Sub-Unit Tersebut -->
                  <?php if (! empty($child['jabatan'])): ?>
                    <?php foreach ($child['jabatan'] as $j): ?>
                      <tr class="tree-child-row tree-jabatan-row tree-child-of-<?= $bIdx ?>"
                          data-branch-id="<?= $bIdx ?>"
                          data-search="<?= strtolower(esc($child['kode_skpd'] . ' ' . $child['nama_skpd'] . ' ' . $j['nama_jabatan'])) ?>"
                          style="background:rgba(255, 255, 255, 0.7); border-bottom:1px dashed #E2E8F0; font-size:0.79rem;">
                        <td></td>
                        <td style="font-family:monospace; font-size:0.72rem; color:var(--text-3); padding-left:28px; white-space:nowrap;">
                          ↳ &bull;
                        </td>
                        <td style="padding-left:32px;">
                          <span style="font-weight:600; color:var(--text-2);">
                            <i class="bi bi-person-fill" style="color:#0284C7; margin-right:4px; font-size:0.75rem;"></i> <?= esc($j['nama_jabatan']) ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="badge" style="font-size:0.62rem; background:#EFF6FF; color:#1D4ED8; border:1px solid #DBEAFE;">
                            Jabatan Sub-Unit
                          </span>
                        </td>
                        <td class="text-center" style="font-weight:700; color:var(--text-2);">
                          <?= number_format($j['count'], 0, ',', '.') ?>
                        </td>
                        <td class="text-right" style="font-family:monospace; color:var(--text-2);">
                          <?= rupiah($j['gaji_bln']) ?>
                        </td>
                        <td class="text-right" style="font-family:monospace; font-weight:700; color:#166534;">
                          <?= rupiah($j['gaji_12bln']) ?>
                        </td>
                        <td class="text-right" style="font-family:monospace; color:#1E40AF;">
                          <?= rupiah($j['gaji_13bln']) ?>
                        </td>
                        <td class="text-right" style="font-family:monospace; color:#5B21B6;">
                          <?= rupiah($j['gaji_14bln']) ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                <?php endforeach; ?>
              <?php endif; ?>

            <!-- KASUS B: SKPD Tunggal (Tanpa Sub-Unit Turunan, misal RSUD Ulin / Dispar / Inspektorat) -->
            <?php else: ?>
              <?php if (! empty($branch['rollup_jabatan'])): ?>
                <?php foreach ($branch['rollup_jabatan'] as $j): ?>
                  <tr class="tree-child-row tree-jabatan-row tree-child-of-<?= $bIdx ?>"
                      data-branch-id="<?= $bIdx ?>"
                      data-search="<?= strtolower(esc($branch['kode_skpd'] . ' ' . $branch['nama_skpd'] . ' ' . $j['nama_jabatan'])) ?>"
                      style="background:rgba(255, 255, 255, 0.7); border-bottom:1px dashed #E2E8F0; font-size:0.79rem;">
                    <td></td>
                    <td style="font-family:monospace; font-size:0.72rem; color:var(--text-3); padding-left:18px; white-space:nowrap;">
                      ↳ &bull;
                    </td>
                    <td style="padding-left:22px;">
                      <span style="font-weight:600; color:var(--text-2);">
                        <i class="bi bi-person-fill" style="color:#059669; margin-right:4px; font-size:0.75rem;"></i> <?= esc($j['nama_jabatan']) ?>
                      </span>
                    </td>
                    <td class="text-center">
                      <span class="badge" style="font-size:0.62rem; background:#F0FDF4; color:#166534; border:1px solid #DCFCE7;">
                        Jabatan SKPD
                      </span>
                    </td>
                    <td class="text-center" style="font-weight:700; color:var(--text-2);">
                      <?= number_format($j['count'], 0, ',', '.') ?>
                    </td>
                    <td class="text-right" style="font-family:monospace; color:var(--text-2);">
                      <?= rupiah($j['gaji_bln']) ?>
                    </td>
                    <td class="text-right" style="font-family:monospace; font-weight:700; color:#166534;">
                      <?= rupiah($j['gaji_12bln']) ?>
                    </td>
                    <td class="text-right" style="font-family:monospace; color:#1E40AF;">
                      <?= rupiah($j['gaji_13bln']) ?>
                    </td>
                    <td class="text-right" style="font-family:monospace; color:#5B21B6;">
                      <?= rupiah($j['gaji_14bln']) ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            <?php endif; ?>

          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr style="background:var(--card-hover); font-weight:900; border-top:2px solid var(--border);">
            <td colspan="4" class="text-right" style="padding:12px 16px;">
              TOTAL KEBUTUHAN BELANJA GAJI SE-PEMPROV (41 SKPD INDUK):
            </td>
            <td class="text-center" style="color:var(--primary); font-size:0.95rem;">
              <?= number_format($summary['total_pegawai'], 0, ',', '.') ?> Jiwa
            </td>
            <td class="text-right" style="font-family:monospace; font-size:0.95rem; color:var(--text);">
              <?= rupiah($summary['total_gaji_bln']) ?>
            </td>
            <td class="text-right" style="font-family:monospace; font-size:0.95rem; color:#166534;">
              <?= rupiah($summary['total_gaji_12bln']) ?>
            </td>
            <td class="text-right" style="font-family:monospace; font-size:0.95rem; color:#1E40AF;">
              <?= rupiah($summary['total_gaji_13bln']) ?>
            </td>
            <td class="text-right" style="font-family:monospace; font-size:0.95rem; color:#5B21B6;">
              <?= rupiah($summary['total_gaji_14bln']) ?>
            </td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- TAB 3: REKAPITULASI PER JABATAN SPESIFIK -->
  <div id="tabContentJabatan" style="display:none; padding:0;">
    <div class="table-responsive">
      <table class="table" style="margin:0;">
        <thead>
          <tr>
            <th style="width:40px;">No</th>
            <th>Nama Jabatan Pegawai PPPK-PW</th>
            <th style="width:160px;">Rumpun Akun SIPD</th>
            <th class="text-center" style="width:70px;">Jiwa</th>
            <th class="text-right">Rata-rata Upah/Bln</th>
            <th class="text-right">Belanja Upah</th>
            <th class="text-right" style="color:#7C3AED;">BPJS 4%</th>
            <th class="text-right" style="color:#D97706;">JKK <?= esc($jkkLblPA) ?></th>
            <th class="text-right" style="color:#DC2626;">JKM <?= esc($jkmLblPA) ?></th>
            <th class="text-right" style="color:#059669;">Total Anggaran</th>
          </tr>
        </thead>
        <tbody>
          <?php $noJ = 1; foreach ($rekapJabatanSpesifik as $rj): ?>
            <tr>
              <td class="text-center"><?= $noJ++ ?></td>
              <td style="font-weight:700;"><?= esc($rj['jabatan']) ?></td>
              <td><span class="badge badge-secondary" style="font-size:0.7rem;"><?= esc(strtoupper($rj['cluster_key'])) ?></span></td>
              <td class="text-center" style="font-weight:700;"><?= number_format($rj['count'], 0, ',', '.') ?></td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($rj['count'] > 0 ? $rj['tot_bruto_bln'] / $rj['count'] : 0, false) ?></td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($rj['anggaran_upah'], false) ?></td>
              <td class="text-right" style="font-family:monospace; color:#7C3AED;"><?= rupiah($rj['anggaran_bpjs'], false) ?></td>
              <td class="text-right" style="font-family:monospace; color:#D97706;"><?= rupiah($rj['anggaran_jkk'], false) ?></td>
              <td class="text-right" style="font-family:monospace; color:#DC2626;"><?= rupiah($rj['anggaran_jkm'], false) ?></td>
              <td class="text-right" style="font-family:monospace; font-weight:800; color:#059669;"><?= rupiah($rj['total_anggaran']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr style="background:var(--card-hover); font-weight:800; border-top:2px solid var(--border);">
            <td colspan="3" class="text-right">TOTAL KESELURUHAN (<?= count($rekapJabatanSpesifik) ?> JABATAN RIIL):</td>
            <td class="text-center" style="font-weight:900; color:var(--primary);"><?= number_format($summary['total_pegawai'], 0, ',', '.') ?> Jiwa</td>
            <td class="text-right">-</td>
            <td class="text-right" style="font-family:monospace;"><?= rupiah($summary['total_upah'], false) ?></td>
            <td class="text-right" style="font-family:monospace; color:#7C3AED;"><?= rupiah($summary['total_bpjs'], false) ?></td>
            <td class="text-right" style="font-family:monospace; color:#D97706;"><?= rupiah($summary['total_jkk'], false) ?></td>
            <td class="text-right" style="font-family:monospace; color:#DC2626;"><?= rupiah($summary['total_jkm'], false) ?></td>
            <td class="text-right" style="font-family:monospace; font-weight:900; color:#059669;"><?= rupiah($summary['grand_total']) ?></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- TAB 4: REKAPITULASI PER SKPD -->
  <div id="tabContentSkpd" style="display:none; padding:0;">
    <div style="padding:10px 18px; background:#EFF6FF; border-bottom:1px solid #BFDBFE; font-size:0.8rem; color:#1E40AF; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
      <div>
        <i class="bi bi-info-circle-fill"></i> <strong>Pemisahan Alokasi DPA:</strong>
        Kolom <em>Belanja Upah (Gaji)</em> dianggarkan pada <strong>DPA SKPD masing-masing</strong>, sedangkan <em>BPJS 4%, JKK, dan JKM</em> dianggarkan terpusat pada <strong>DPA BPKAD selaku PPKD</strong>.
      </div>
      <button type="button" class="btn btn-xs btn-primary" onclick="switchPlanTab('gaji')">
        <i class="bi bi-diagram-2"></i> Buka Rincian Gaji per SKPD &amp; Turunannya
      </button>
    </div>
    <div class="table-responsive">
      <table class="table" style="margin:0;">
        <thead>
          <tr>
            <th style="width:40px;">No</th>
            <th style="width:130px;">Kode SKPD</th>
            <th>Nama Satuan Kerja Perangkat Daerah (SKPD)</th>
            <th class="text-center" style="width:70px;">Jiwa</th>
            <th class="text-right">Belanja Upah</th>
            <th class="text-right" style="color:#7C3AED;">BPJS 4%</th>
            <th class="text-right" style="color:#D97706;">JKK <?= esc($jkkLblPA) ?></th>
            <th class="text-right" style="color:#DC2626;">JKM <?= esc($jkmLblPA) ?></th>
            <th class="text-right" style="color:#059669;">Total Alokasi SKPD</th>
          </tr>
        </thead>
        <tbody>
          <?php $noS = 1; foreach ($rekapSkpd as $rs): ?>
            <tr>
              <td class="text-center"><?= $noS++ ?></td>
              <td style="font-family:monospace; font-weight:600;"><?= esc($rs['kode_skpd']) ?></td>
              <td style="font-weight:700;"><?= esc($rs['nama_skpd']) ?></td>
              <td class="text-center" style="font-weight:700;"><?= number_format($rs['count'], 0, ',', '.') ?></td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($rs['anggaran_upah'], false) ?></td>
              <td class="text-right" style="font-family:monospace; color:#7C3AED;"><?= rupiah($rs['anggaran_bpjs'], false) ?></td>
              <td class="text-right" style="font-family:monospace; color:#D97706;"><?= rupiah($rs['anggaran_jkk'], false) ?></td>
              <td class="text-right" style="font-family:monospace; color:#DC2626;"><?= rupiah($rs['anggaran_jkm'], false) ?></td>
              <td class="text-right" style="font-family:monospace; font-weight:800; color:#059669;"><?= rupiah($rs['total_anggaran']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr style="background:var(--card-hover); font-weight:800; border-top:2px solid var(--border);">
            <td colspan="3" class="text-right">TOTAL KESELURUHAN (<?= count($rekapSkpd) ?> SKPD):</td>
            <td class="text-center" style="font-weight:900; color:var(--primary);"><?= number_format($summary['total_pegawai'], 0, ',', '.') ?> Jiwa</td>
            <td class="text-right" style="font-family:monospace;"><?= rupiah($summary['total_upah'], false) ?></td>
            <td class="text-right" style="font-family:monospace; color:#7C3AED;"><?= rupiah($summary['total_bpjs'], false) ?></td>
            <td class="text-right" style="font-family:monospace; color:#D97706;"><?= rupiah($summary['total_jkk'], false) ?></td>
            <td class="text-right" style="font-family:monospace; color:#DC2626;"><?= rupiah($summary['total_jkm'], false) ?></td>
            <td class="text-right" style="font-family:monospace; font-weight:900; color:#059669;"><?= rupiah($summary['grand_total']) ?></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- TAB 4: RINCIAN BY NAME -->
  <div id="tabContentDetail" style="display:none; padding:0;">
    <div style="padding:10px 18px; background:var(--field); border-bottom:1px solid var(--border); font-size:0.8rem; color:var(--text-2); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
      <span>
        Menampilkan pratinjau <strong><?= count($detailPegawai) ?></strong> dari total <strong><?= number_format($total_pegawai_count, 0, ',', '.') ?></strong> pegawai aktif di database untuk verifikasi nominal flat riil perorangan.
      </span>
      <?php if ($canAction('export', 'perencanaan-anggaran')): ?>
      <a href="<?= site_url('perencanaan-anggaran/export?' . http_build_query(array_merge($filter, ['mode' => 'byname']))) ?>" class="btn btn-sm btn-success" style="font-weight:700; white-space:nowrap;">
        <i class="bi bi-file-earmark-spreadsheet-fill"></i> Ekspor Semua By Name (<?= number_format($total_pegawai_count, 0, ',', '.') ?> Pegawai — CSV)
      </a>
      <?php endif; ?>
    </div>
    <div class="table-responsive">
      <table class="table" style="margin:0;">
        <thead>
          <tr>
            <th style="width:40px;">No</th>
            <th>NIP &amp; Nama Pegawai</th>
            <th>Jabatan &amp; Rumpun</th>
            <th>SKPD / Unit Kerja</th>
            <th class="text-right">Upah Flat/Bln</th>
            <th class="text-right" style="color:#7C3AED;">BPJS 4%/Bln</th>
            <th class="text-right" style="color:#D97706;">JKK/Bln</th>
            <th class="text-right" style="color:#DC2626;">JKM/Bln</th>
            <th class="text-right" style="color:#059669;">Total Beban 1 Thn</th>
          </tr>
        </thead>
        <tbody>
          <?php $noD = 1; foreach ($detailPegawai as $dp): ?>
            <tr>
              <td class="text-center"><?= $noD++ ?></td>
              <td>
                <div style="font-weight:700;"><?= esc($dp['nama']) ?></div>
                <div style="font-size:0.75rem; color:var(--text-3); font-family:monospace;"><?= esc($dp['nip']) ?></div>
              </td>
              <td>
                <div style="font-weight:600;"><?= esc($dp['jabatan']) ?></div>
                <div style="font-size:0.7rem; color:var(--text-3);"><?= esc($dp['cluster_label']) ?></div>
              </td>
              <td style="font-size:0.8rem; color:var(--text-2);"><?= esc($dp['skpd']) ?></td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($dp['bruto_bln'], false) ?></td>
              <td class="text-right" style="font-family:monospace; color:#7C3AED;"><?= rupiah($dp['bpjs_bln'], false) ?></td>
              <td class="text-right" style="font-family:monospace; color:#D97706;"><?= rupiah($dp['jkk_bln'], false) ?></td>
              <td class="text-right" style="font-family:monospace; color:#DC2626;"><?= rupiah($dp['jkm_bln'], false) ?></td>
              <td class="text-right" style="font-family:monospace; font-weight:800; color:#059669;"><?= rupiah($dp['total_setahun']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- TAB 5: DAFTAR SKENARIO TERSIMPAN -->
  <div id="tabContentSkenario" style="display:none; padding:0;">
    <div class="table-responsive">
      <table class="table" style="margin:0;">
        <thead>
          <tr>
            <th style="width:40px;">No</th>
            <th>Judul Skenario Perencanaan</th>
            <th class="text-center" style="width:90px;">Tahun</th>
            <th class="text-center" style="width:80px;">Jiwa</th>
            <th class="text-right">Grand Total APBD</th>
            <th class="text-center" style="width:100px;">Status</th>
            <th>Catatan</th>
            <th style="width:120px;">Dibuat Pada</th>
            <th class="text-center" style="width:130px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($savedScenarios)): ?>
            <tr>
              <td colspan="9" class="text-center py-4 text-muted">
                <i class="bi bi-inbox" style="font-size:2rem; display:block; margin-bottom:6px;"></i>
                Belum ada skenario yang tersimpan untuk TA <?= $filter['year'] ?>. Klik tombol "Simpan Skenario" di atas untuk menyimpan draf atau menetapkan dokumen final.
              </td>
            </tr>
          <?php else: ?>
            <?php $noSc = 1; foreach ($savedScenarios as $sc): ?>
              <tr>
                <td class="text-center"><?= $noSc++ ?></td>
                <td>
                  <strong style="color:var(--text);"><?= esc($sc['judul']) ?></strong>
                  <div style="font-size:0.72rem; color:var(--text-3);">
                    Durasi: Upah <?= $sc['durasi_upah'] ?> bln, BPJS <?= $sc['durasi_bpjs'] ?> bln, JKK/JKM <?= $sc['durasi_jkk'] ?> bln
                  </div>
                </td>
                <td class="text-center" style="font-weight:700;">TA <?= $sc['tahun_anggaran'] ?></td>
                <td class="text-center"><?= number_format($sc['total_pegawai'], 0, ',', '.') ?></td>
                <td class="text-right" style="font-weight:800; color:#059669; font-family:monospace;">
                  <?= rupiah($sc['grand_total']) ?>
                </td>
                <td class="text-center">
                  <span class="badge <?= $sc['status'] === 'final' ? 'badge-success' : 'badge-warning' ?>" style="text-transform:uppercase;">
                    <?= esc($sc['status']) ?>
                  </span>
                </td>
                <td style="font-size:0.8rem; color:var(--text-2);"><?= esc($sc['catatan'] ?: '-') ?></td>
                <td style="font-size:0.75rem; color:var(--text-3);"><?= tgl_indo(substr($sc['created_at'], 0, 10)) ?></td>
                <td class="text-center">
                  <div style="display:flex; justify-content:center; gap:4px;">
                    <a href="<?= site_url('perencanaan-anggaran?year=' . $sc['tahun_anggaran'] . '&scenario_id=' . $sc['id']) ?>" class="btn btn-xs btn-primary" title="Buka Skenario">
                      <i class="bi bi-folder2-open"></i> Buka
                    </a>
                    <?php if ($canAction('export', 'perencanaan-anggaran')): ?>
                    <a href="<?= site_url('perencanaan-anggaran/print?year=' . $sc['tahun_anggaran'] . '&scenario_id=' . $sc['id'] . '&mode=rka') ?>" target="_blank" class="btn btn-xs btn-secondary" title="Cetak Kertas Kerja">
                      <i class="bi bi-printer"></i>
                    </a>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- MODAL SIMPAN SKENARIO -->
<div id="modalSaveScenario" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center; padding:16px;">
  <div class="card" style="width:100%; max-width:540px; border-radius:12px; box-shadow:0 20px 40px rgba(0,0,0,0.25); overflow:hidden;">
    <div style="display:flex; justify-content:space-between; align-items:center; padding:16px 20px; border-bottom:1px solid var(--border); background:var(--card-hover);">
      <div style="font-weight:800; font-size:1rem; color:var(--text); display:flex; align-items:center; gap:8px;">
        <i class="bi bi-floppy-fill" style="color:var(--primary);"></i> Simpan Skenario Perencanaan
      </div>
      <button type="button" class="btn btn-xs btn-secondary btn-icon" onclick="closeSaveModal()">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <form action="<?= site_url('perencanaan-anggaran/save') ?>" method="post" style="padding:20px; margin:0;">
      <?= csrf_field() ?>
      <input type="hidden" name="tahun_anggaran" value="<?= $filter['year'] ?>">
      <input type="hidden" name="durasi_upah" value="<?= $filter['durasi_upah'] ?>">
      <input type="hidden" name="durasi_bpjs" value="<?= $filter['durasi_bpjs'] ?>">
      <input type="hidden" name="durasi_jkk" value="<?= $filter['durasi_jkk'] ?>">
      <input type="hidden" name="durasi_jkm" value="<?= $filter['durasi_jkm'] ?>">
      <input type="hidden" name="sumber_dana" value="<?= esc($filter['sumber_dana']) ?>">
      <input type="hidden" name="scenario_id" value="<?= $activeScenario['id'] ?? 0 ?>">

      <div class="form-group" style="margin-bottom:14px;">
        <label class="form-label" style="font-weight:700;">Judul Skenario Perencanaan</label>
        <input type="text" name="judul" class="form-control" required value="<?= esc($activeScenario['judul'] ?? 'Rencana Kebutuhan Belanja PPPK-PW TA ' . $filter['year']) ?>" placeholder="Misal: RKA Belanja PPPK-PW TA 2027 (Pagu Induk)">
      </div>

      <div class="form-group" style="margin-bottom:14px;">
        <label class="form-label" style="font-weight:700;">Status Dokumen Perencanaan</label>
        <select name="status" class="form-control">
          <option value="draf" <?= ($activeScenario['status'] ?? 'draf') === 'draf' ? 'selected' : '' ?>>DRAF (Dokumen Belum Final / Masih Simulasi)</option>
          <option value="final" <?= ($activeScenario['status'] ?? '') === 'final' ? 'selected' : '' ?>>FINAL (Dokumen Definitif Pengajuan TAPD)</option>
        </select>
        <div style="font-size:0.75rem; color:var(--text-3); margin-top:4px;">
          * Status "DRAF" akan menampilkan tanda watermark <strong>DRAF</strong> pada cetakan kertas kerja A4.
        </div>
      </div>

      <div class="form-group" style="margin-bottom:14px;">
        <label class="form-label" style="font-weight:700;">Catatan / Dasar Kebijakan</label>
        <textarea name="catatan" rows="3" class="form-control" placeholder="Tuliskan catatan pertimbangan, nomor surat TAPD, atau rincian kebijakan..."><?= esc($activeScenario['catatan'] ?? '') ?></textarea>
      </div>

      <div style="background:var(--field); padding:10px 14px; border-radius:8px; border:1px solid var(--border); margin-bottom:16px;">
        <div style="font-size:0.75rem; color:var(--text-3);">Ringkasan Anggaran yang Disimpan:</div>
        <div style="display:flex; justify-content:space-between; margin-top:4px;">
          <span>Total Pegawai: <strong><?= number_format($summary['total_pegawai'], 0, ',', '.') ?> Jiwa</strong></span>
          <span style="font-weight:800; color:#059669;"><?= rupiah($summary['grand_total']) ?></span>
        </div>
      </div>

      <div style="display:flex; justify-content:flex-end; gap:8px;">
        <button type="button" class="btn btn-secondary" onclick="closeSaveModal()">Batal</button>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check-lg"></i> Simpan Skenario
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  function setPlanPreset(upah, bpjs, jkk, jkm) {
    var u = document.querySelector('input[name="durasi_upah"]');
    var b = document.querySelector('input[name="durasi_bpjs"]');
    var k = document.querySelector('input[name="durasi_jkk"]');
    var m = document.querySelector('input[name="durasi_jkm"]');
    if (u) u.value = upah;
    if (b) b.value = bpjs;
    if (k) k.value = jkk;
    if (m) m.value = jkm;
    var form = document.getElementById('filterForm');
    if (form) form.submit();
  }

  function switchPlanTab(tabKey) {
    var tabs = ['rka', 'gaji', 'jabatan', 'skpd', 'detail', 'skenario'];
    tabs.forEach(function(t) {
      var btn = document.getElementById('btnTab' + t.charAt(0).toUpperCase() + t.slice(1));
      var content = document.getElementById('tabContent' + t.charAt(0).toUpperCase() + t.slice(1));
      if (btn && content) {
        if (t === tabKey) {
          btn.className = 'btn btn-sm btn-primary';
          content.style.display = 'block';
        } else {
          btn.className = 'btn btn-sm btn-secondary';
          content.style.display = 'none';
        }
      }
    });
  }

  function toggleExportMenu() {
    var m = document.getElementById('exportMenu');
    m.style.display = (m.style.display === 'none' || m.style.display === '') ? 'block' : 'none';
  }

  document.addEventListener('click', function(e) {
    var wrap = document.getElementById('exportDropdownWrap');
    var m = document.getElementById('exportMenu');
    if (wrap && m && !wrap.contains(e.target)) {
      m.style.display = 'none';
    }
  });

  function openSaveModal() {
    var modal = document.getElementById('modalSaveScenario');
    if (modal) modal.style.display = 'flex';
  }

  function closeSaveModal() {
    var modal = document.getElementById('modalSaveScenario');
    if (modal) modal.style.display = 'none';
  }

  var showJabatan = true;

  function toggleJabatanVisibility() {
    showJabatan = !showJabatan;
    var jRows = document.querySelectorAll('.tree-jabatan-row');
    jRows.forEach(function(r) {
      var bIdx = r.getAttribute('data-branch-id');
      var chevron = document.getElementById('chevron-' + bIdx);
      var isBranchOpen = chevron && chevron.classList.contains('bi-chevron-down');
      if (isBranchOpen) {
        r.style.display = showJabatan ? '' : 'none';
      }
    });

    var lbl = document.getElementById('lblToggleJabatan');
    var btn = document.getElementById('btnToggleJabatan');
    if (lbl) {
      lbl.innerText = showJabatan ? 'Sembunyikan Jabatan' : 'Tampilkan Jabatan';
    }
    if (btn) {
      btn.title = showJabatan ? 'Klik untuk sembunyikan baris rincian jabatan' : 'Klik untuk tampilkan baris rincian jabatan';
    }
  }

  function toggleBranch(bIdx) {
    var rows = document.querySelectorAll('.tree-child-of-' + bIdx);
    var chevron = document.getElementById('chevron-' + bIdx);
    if (!rows || rows.length === 0) return;
    var isHidden = rows[0].style.display === 'none';

    rows.forEach(function(r) {
      if (r.classList.contains('tree-jabatan-row') && !showJabatan) {
        r.style.display = 'none';
      } else {
        r.style.display = isHidden ? '' : 'none';
      }
    });

    if (chevron) {
      if (isHidden) {
        chevron.classList.remove('bi-chevron-right');
        chevron.classList.add('bi-chevron-down');
      } else {
        chevron.classList.remove('bi-chevron-down');
        chevron.classList.add('bi-chevron-right');
      }
    }
  }

  function expandAllBranches() {
    var childRows = document.querySelectorAll('.tree-child-row');
    childRows.forEach(function(r) {
      if (r.classList.contains('tree-jabatan-row') && !showJabatan) {
        r.style.display = 'none';
      } else {
        r.style.display = '';
      }
    });
    var chevrons = document.querySelectorAll('.tree-chevron');
    chevrons.forEach(function(c) {
      c.classList.remove('bi-chevron-right');
      c.classList.add('bi-chevron-down');
    });
  }

  function collapseAllBranches() {
    var childRows = document.querySelectorAll('.tree-child-row');
    childRows.forEach(function(r) {
      r.style.display = 'none';
    });
    var chevrons = document.querySelectorAll('.tree-chevron');
    chevrons.forEach(function(c) {
      c.classList.remove('bi-chevron-down');
      c.classList.add('bi-chevron-right');
    });
  }

  function filterSkpdTree() {
    var input = document.getElementById('treeSearchInput');
    var q = input ? input.value.toLowerCase().trim() : '';
    var branchRows = document.querySelectorAll('.tree-branch-header');

    branchRows.forEach(function(bRow) {
      var bIdx = bRow.getAttribute('data-branch-id');
      var bSearch = bRow.getAttribute('data-search') || '';
      var childRows = document.querySelectorAll('.tree-child-of-' + bIdx);
      var chevron = document.getElementById('chevron-' + bIdx);

      if (q === '') {
        bRow.style.display = '';
        childRows.forEach(function(cr) {
          if (cr.classList.contains('tree-jabatan-row') && !showJabatan) {
            cr.style.display = 'none';
          } else {
            cr.style.display = '';
          }
        });
        if (chevron) {
          chevron.classList.remove('bi-chevron-right');
          chevron.classList.add('bi-chevron-down');
        }
        return;
      }

      var branchMatch = bSearch.indexOf(q) !== -1;
      var hasAnyChildMatch = false;

      childRows.forEach(function(cr) {
        var cSearch = cr.getAttribute('data-search') || '';
        if (cSearch.indexOf(q) !== -1 || branchMatch) {
          cr.style.display = '';
          hasAnyChildMatch = true;
        } else {
          cr.style.display = 'none';
        }
      });

      if (branchMatch || hasAnyChildMatch) {
        bRow.style.display = '';
        if (chevron) {
          chevron.classList.remove('bi-chevron-right');
          chevron.classList.add('bi-chevron-down');
        }
      } else {
        bRow.style.display = 'none';
      }
    });
  }
</script>

<?= $this->endSection() ?>

