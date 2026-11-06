<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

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
      Perhitungan Kebutuhan Belanja Jasa Tenaga (Upah Flat) &amp; Premi Jaminan Sosial Pemda (BPJS 4%, JKK 0,24%, JKM 0,72%) — Rekening Akun BAS <strong>5.1.02 (Barang &amp; Jasa)</strong>
    </div>
  </div>

  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <!-- Tombol Simpan Skenario -->
    <button type="button" class="btn btn-primary" onclick="openSaveModal()">
      <i class="bi bi-floppy-fill"></i> Simpan Skenario
    </button>

    <!-- Tombol Cetak Dokumen A4 -->
    <a href="<?= site_url('perencanaan-anggaran/print?' . http_build_query(array_merge($filter, ['scenario_id' => $activeScenario['id'] ?? 0, 'mode' => 'rka']))) ?>" target="_blank" class="btn btn-secondary">
      <i class="bi bi-printer-fill"></i> Cetak Kertas Kerja (A4)
    </a>

    <!-- Dropdown Ekspor CSV/Excel SIPD -->
    <div style="position:relative; display:inline-block;" id="exportDropdownWrap">
      <button type="button" class="btn btn-secondary" onclick="toggleExportMenu()">
        <i class="bi bi-file-earmark-spreadsheet-fill" style="color:#059669;"></i> Ekspor SIPD <i class="bi bi-chevron-down" style="font-size:0.75rem;"></i>
      </button>
      <div id="exportMenu" style="display:none; position:absolute; right:0; top:100%; margin-top:4px; background:var(--card); border:1px solid var(--border); border-radius:8px; box-shadow:0 10px 25px rgba(0,0,0,0.15); z-index:100; min-width:220px; padding:6px 0;">
        <a href="<?= site_url('perencanaan-anggaran/export?' . http_build_query(array_merge($filter, ['mode' => 'rka']))) ?>" style="display:block; padding:8px 14px; color:var(--text); text-decoration:none; font-size:0.85rem;" onmouseover="this.style.background='var(--field)'" onmouseout="this.style.background='transparent'">
          <i class="bi bi-table" style="color:#2563EB; margin-right:6px;"></i> Format RKA SIPD-RI (CSV)
        </a>
        <a href="<?= site_url('perencanaan-anggaran/export?' . http_build_query(array_merge($filter, ['mode' => 'skpd']))) ?>" style="display:block; padding:8px 14px; color:var(--text); text-decoration:none; font-size:0.85rem;" onmouseover="this.style.background='var(--field)'" onmouseout="this.style.background='transparent'">
          <i class="bi bi-buildings" style="color:#10B981; margin-right:6px;"></i> Rekap per SKPD (CSV)
        </a>
        <a href="<?= site_url('perencanaan-anggaran/export?' . http_build_query(array_merge($filter, ['mode' => 'jabatan']))) ?>" style="display:block; padding:8px 14px; color:var(--text); text-decoration:none; font-size:0.85rem;" onmouseover="this.style.background='var(--field)'" onmouseout="this.style.background='transparent'">
          <i class="bi bi-diagram-3" style="color:#8B5CF6; margin-right:6px;"></i> Rekap per Jabatan Spesifik (CSV)
        </a>
      </div>
    </div>
  </div>
</div>

<!-- KPI SUMMARY CARDS -->
<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); margin-bottom:18px;">
  <!-- Total Jiwa -->
  <div class="card stat-card" style="padding:14px;">
    <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-3); font-weight:700;">PPPK-PW Aktif</div>
    <div style="font-size:1.45rem; font-weight:900; color:var(--text); margin-top:2px;">
      <?= number_format($summary['total_pegawai'], 0, ',', '.') ?> <span style="font-size:0.85rem; font-weight:500; color:var(--text-3);">Jiwa</span>
    </div>
    <div style="font-size:0.72rem; color:var(--text-3); margin-top:2px;">Basis data database riil</div>
  </div>

  <!-- Belanja Upah (1 Tahun) -->
  <div class="card stat-card" style="padding:14px; border-left:4px solid #3B82F6;">
    <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-3); font-weight:700;">Belanja Upah/Honor</div>
    <div style="font-size:1.25rem; font-weight:900; color:#2563EB; margin-top:2px;">
      <?= rupiah($summary['total_upah']) ?>
    </div>
    <div style="font-size:0.72rem; color:var(--text-3); margin-top:2px;">Koefisien: <?= $filter['durasi_upah'] ?> Bulan (Flat Riil)</div>
  </div>

  <!-- BPJS 4% Pemda -->
  <div class="card stat-card" style="padding:14px; border-left:4px solid #8B5CF6;">
    <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-3); font-weight:700;">BPJS 4% (Beban Pemda)</div>
    <div style="font-size:1.25rem; font-weight:900; color:#7C3AED; margin-top:2px;">
      <?= rupiah($summary['total_bpjs']) ?>
    </div>
    <div style="font-size:0.72rem; color:var(--text-3); margin-top:2px;">Plafon maks upah 12jt</div>
  </div>

  <!-- JKK 0,24% Pemda -->
  <div class="card stat-card" style="padding:14px; border-left:4px solid #F59E0B;">
    <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-3); font-weight:700;">JKK 0,24% Pemda</div>
    <div style="font-size:1.25rem; font-weight:900; color:#D97706; margin-top:2px;">
      <?= rupiah($summary['total_jkk']) ?>
    </div>
    <div style="font-size:0.72rem; color:var(--text-3); margin-top:2px;">Koefisien: <?= $filter['durasi_jkk'] ?> Bulan</div>
  </div>

  <!-- JKM 0,72% Pemda -->
  <div class="card stat-card" style="padding:14px; border-left:4px solid #EF4444;">
    <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-3); font-weight:700;">JKM 0,72% Pemda</div>
    <div style="font-size:1.25rem; font-weight:900; color:#DC2626; margin-top:2px;">
      <?= rupiah($summary['total_jkm']) ?>
    </div>
    <div style="font-size:0.72rem; color:var(--text-3); margin-top:2px;">Koefisien: <?= $filter['durasi_jkm'] ?> Bulan</div>
  </div>

  <!-- GRAND TOTAL -->
  <div class="card stat-card" style="padding:14px; border-left:4px solid #10B981; background:linear-gradient(180deg, rgba(16, 185, 129, 0.06) 0%, transparent 100%);">
    <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-3); font-weight:700;">Grand Total APBD</div>
    <div style="font-size:1.35rem; font-weight:900; color:#059669; margin-top:2px;">
      <?= rupiah($summary['grand_total']) ?>
    </div>
    <div style="font-size:0.72rem; color:var(--text-3); margin-top:2px;">Upah + BPJS 4% + JKK + JKM</div>
  </div>
</div>

<!-- FILTER & SIMULATION PARAMETERS FORM -->
<div class="card" style="padding:16px 20px; margin-bottom:18px;">
  <form action="<?= site_url('perencanaan-anggaran') ?>" method="get" id="filterForm">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; border-bottom:1px solid var(--border); padding-bottom:8px; flex-wrap:wrap; gap:8px;">
      <div style="font-weight:700; font-size:0.9rem; color:var(--text); display:flex; align-items:center; gap:6px;">
        <i class="bi bi-sliders2"></i> Parameter Simulasi Anggaran TA <?= $filter['year'] ?>
      </div>
      <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
        <span style="font-size:0.75rem; color:var(--text-3); font-weight:600;">Pilihan Cepat Volume:</span>
        <button type="button" class="btn btn-xs btn-secondary" onclick="setPlanPreset(12, 12, 12, 12)" title="Setel Seragam 12 Bulan Penuh (Standar Penganggaran Tahunan)">
          <i class="bi bi-calendar-check" style="color:#059669;"></i> Seragam 12 Bln
        </button>
        <button type="button" class="btn btn-xs btn-secondary" onclick="setPlanPreset(12, 10, 12, 12)" title="BPJS 10 Bln, Upah/JKK/JKM 12 Bln">
          <i class="bi bi-calendar-range" style="color:#2563EB;"></i> BPJS 10 Bln
        </button>
        <a href="<?= site_url('perencanaan-anggaran?year=' . $filter['year'] . '&preset=historic') ?>" class="btn btn-xs btn-secondary" title="Gunakan Pola Persis Dokumen SIPD Sebelumnya (BPJS Operator & Penata 9 bln, Guru & Nakes 10 bln, JKK/JKM 12 bln)">
          <i class="bi bi-file-earmark-text" style="color:#D97706;"></i> Pola SIPD Sebelumnya (9 &amp; 10 Bln)
        </a>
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

      <!-- Koefisien Bulan Upah -->
      <div class="form-group" style="margin:0;">
        <label class="form-label" style="font-size:0.78rem; font-weight:700;">Bulan Upah/Honor</label>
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
        <label class="form-label" style="font-size:0.78rem; font-weight:700;">Bulan JKK 0,24%</label>
        <div style="display:flex; align-items:center; gap:4px;">
          <input type="number" name="durasi_jkk" min="1" max="14" value="<?= $filter['durasi_jkk'] ?>" class="form-control form-control-sm">
          <span style="font-size:0.8rem; color:var(--text-3);">Bln</span>
        </div>
      </div>

      <!-- Koefisien Bulan JKM -->
      <div class="form-group" style="margin:0;">
        <label class="form-label" style="font-size:0.78rem; font-weight:700;">Bulan JKM 0,72%</label>
        <div style="display:flex; align-items:center; gap:4px;">
          <input type="number" name="durasi_jkm" min="1" max="14" value="<?= $filter['durasi_jkm'] ?>" class="form-control form-control-sm">
          <span style="font-size:0.8rem; color:var(--text-3);">Bln</span>
        </div>
      </div>

      <!-- Sumber Dana -->
      <div class="form-group" style="margin:0; grid-column:span 2;">
        <label class="form-label" style="font-size:0.78rem; font-weight:700;">Sumber Dana SIPD</label>
        <input type="text" name="sumber_dana" value="<?= esc($filter['sumber_dana']) ?>" class="form-control form-control-sm" placeholder="Contoh: PAD / Sisa Dana Pengeluaran">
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

<!-- TABS NAVIGATION -->
<div class="card" style="margin-bottom:20px;">
  <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border); padding:10px 18px; flex-wrap:wrap; gap:10px;">
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <button type="button" class="btn btn-sm btn-primary" id="btnTabRka" onclick="switchPlanTab('rka')">
        <i class="bi bi-table"></i> Kertas Kerja RKA SIPD (<?= count($rekapRumpun) ?> Rumpun)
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
          <?php foreach ($rekapRumpun as $cr): ?>
            <?php if ($cr['count'] === 0) continue; ?>

            <!-- 1. BPJS Kesehatan 4% Pemda -->
            <tr style="background:rgba(37, 99, 235, 0.03);">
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
                <?php if (! empty($cr['jabatan_breakdown'])): ?>
                  <div style="margin-top:6px; font-size:0.72rem; color:var(--text-2); background:rgba(37, 99, 235, 0.06); padding:4px 8px; border-radius:4px; border-left:3px solid #2563EB;">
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
                <?= number_format($cr['count'], 0, ',', '.') ?> Orang &times; <?= $cr['durasi_bpjs'] ?> Bulan
              </td>
              <td class="text-center" style="color:var(--text-3);">Orang / Bulan</td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($cr['avg_bpjs_bln'], false) ?></td>
              <td class="text-right" style="font-weight:800; color:#2563EB; font-family:monospace;"><?= rupiah($cr['anggaran_bpjs']) ?></td>
            </tr>

            <!-- 2. Jaminan Kecelakaan Kerja (JKK 0,24%) -->
            <tr style="background:rgba(245, 158, 11, 0.03);">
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
                  Spesifikasi: <?= esc($cr['spesifikasi_upah']) ?> (0,24% Beban Pemda)
                </div>
              </td>
              <td class="text-center" style="font-weight:700; white-space:nowrap;">
                <?= number_format($cr['count'], 0, ',', '.') ?> Orang &times; <?= $cr['durasi_jkk'] ?> Bulan
              </td>
              <td class="text-center" style="color:var(--text-3);">Orang / Bulan</td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($cr['avg_jkk_bln'], false) ?></td>
              <td class="text-right" style="font-weight:800; color:#D97706; font-family:monospace;"><?= rupiah($cr['anggaran_jkk']) ?></td>
            </tr>

            <!-- 3. Jaminan Kematian (JKM 0,72%) -->
            <tr style="background:rgba(239, 68, 68, 0.03);">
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
                  Spesifikasi: <?= esc($cr['spesifikasi_upah']) ?> (0,72% Beban Pemda)
                </div>
              </td>
              <td class="text-center" style="font-weight:700; white-space:nowrap;">
                <?= number_format($cr['count'], 0, ',', '.') ?> Orang &times; <?= $cr['durasi_jkm'] ?> Bulan
              </td>
              <td class="text-center" style="color:var(--text-3);">Orang / Bulan</td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($cr['avg_jkm_bln'], false) ?></td>
              <td class="text-right" style="font-weight:800; color:#DC2626; font-family:monospace;"><?= rupiah($cr['anggaran_jkm']) ?></td>
            </tr>

            <!-- 4. Belanja Jasa Tenaga (Upah Flat) -->
            <tr style="border-bottom:2px solid var(--border);">
              <td style="font-weight:700; font-family:monospace; color:var(--text);">
                <?= esc($cr['kode_upah']) ?>
              </td>
              <td>
                <div style="font-weight:800; color:var(--text);"><?= esc('Belanja Jasa Tenaga PPPK Paruh Waktu pada ' . $cr['label']) ?></div>
                <div style="font-size:0.75rem; color:var(--text-2); margin-top:2px; font-weight:700;">
                  [#] <?= esc('Belanja Jasa Tenaga PPPK Paruh Waktu pada ' . $cr['label']) ?>
                </div>
                <div style="font-size:0.72rem; color:var(--text-3);">
                  Sumber Dana: <strong><?= esc($cr['sumber_dana']) ?></strong>
                </div>
                <div style="font-size:0.75rem; font-weight:600; margin-top:3px; color:var(--text);">
                  [-] <?= esc($cr['sub_upah']) ?>
                </div>
                <div style="font-size:0.7rem; color:var(--text-3); font-style:italic;">
                  Spesifikasi: Upah Flat Sesuai Database Riil
                </div>
              </td>
              <td class="text-center" style="font-weight:700; white-space:nowrap;">
                <?= number_format($cr['count'], 0, ',', '.') ?> Orang &times; <?= $cr['durasi_upah'] ?> Bulan
              </td>
              <td class="text-center" style="color:var(--text-3);">Orang / Bulan</td>
              <td class="text-right" style="font-family:monospace;"><?= rupiah($cr['avg_bruto_bln'], false) ?></td>
              <td class="text-right" style="font-weight:800; color:var(--text); font-family:monospace;"><?= rupiah($cr['anggaran_upah']) ?></td>
            </tr>
          <?php endforeach; ?>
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

  <!-- TAB 2: REKAPITULASI PER JABATAN SPESIFIK -->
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
            <th class="text-right" style="color:#D97706;">JKK 0,24%</th>
            <th class="text-right" style="color:#DC2626;">JKM 0,72%</th>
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

  <!-- TAB 3: REKAPITULASI PER SKPD -->
  <div id="tabContentSkpd" style="display:none; padding:0;">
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
            <th class="text-right" style="color:#D97706;">JKK 0,24%</th>
            <th class="text-right" style="color:#DC2626;">JKM 0,72%</th>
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
    <div style="padding:10px 18px; background:var(--field); border-bottom:1px solid var(--border); font-size:0.8rem; color:var(--text-2);">
      Menampilkan sampel data <strong><?= count($detailPegawai) ?></strong> dari total <strong><?= number_format($total_pegawai_count, 0, ',', '.') ?></strong> pegawai aktif di database untuk verifikasi nominal flat riil perorangan.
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
                    <a href="<?= site_url('perencanaan-anggaran/print?year=' . $sc['tahun_anggaran'] . '&scenario_id=' . $sc['id'] . '&mode=rka') ?>" target="_blank" class="btn btn-xs btn-secondary" title="Cetak Kertas Kerja">
                      <i class="bi bi-printer"></i>
                    </a>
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
    var tabs = ['rka', 'jabatan', 'skpd', 'detail', 'skenario'];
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
</script>

<?= $this->endSection() ?>

