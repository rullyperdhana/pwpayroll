<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $totalAktif = (int) ($macro['total_aktif'] ?? 0);
  $totalLaki  = (int) ($macro['total_laki'] ?? 0);
  $totalPerem = (int) ($macro['total_perempuan'] ?? 0);
  $pctLaki    = $totalAktif > 0 ? round(($totalLaki / $totalAktif) * 100, 1) : 0;
  $pctPerem   = $totalAktif > 0 ? round(($totalPerem / $totalAktif) * 100, 1) : 0;

  $pctRek  = $totalAktif > 0 ? round(((int) ($macro['total_rek'] ?? 0) / $totalAktif) * 100, 1) : 0;
  $pctNpwp = $totalAktif > 0 ? round(((int) ($macro['total_npwp'] ?? 0) / $totalAktif) * 100, 1) : 0;
  $pctBpjs = $totalAktif > 0 ? round(((int) ($macro['total_bpjs'] ?? 0) / $totalAktif) * 100, 1) : 0;
  $pctHp   = $totalAktif > 0 ? round(((int) ($macro['total_hp'] ?? 0) / $totalAktif) * 100, 1) : 0;

  $totalApbd    = (int) ($macro['total_apbd'] ?? 0);
  $totalBlud    = (int) ($macro['total_blud'] ?? 0);
  $sumGapokApbd = (float) ($macro['sum_gapok_apbd'] ?? 0);
  $sumGapokBlud = (float) ($macro['sum_gapok_blud'] ?? 0);
  $pctApbd      = $totalAktif > 0 ? round(($totalApbd / $totalAktif) * 100, 1) : 0;
  $pctBlud      = $totalAktif > 0 ? round(($totalBlud / $totalAktif) * 100, 1) : 0;

  $selSumberDana = $selectedSumberDana ?? '';
  $queryParts = [];
  if (! empty($selectedSkpd)) {
      $queryParts['skpd_id'] = $selectedSkpd;
  }
  if ($selSumberDana !== '') {
      $queryParts['sumber_dana'] = $selSumberDana;
  }
  $filterParam = ! empty($queryParts) ? '?' . http_build_query($queryParts) : '';
?>

<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-bar-chart-line-fill" style="color:var(--accent);"></i> Dashboard &amp; Laporan SDM PPPK-PW</h1>
    <p class="page-desc">Pusat Analisis Data Demografi Pegawai, Struktur Gender, Sebaran Usia, Jenjang Pendidikan, Kepatuhan Administrasi &amp; Rekapitulasi SKPD</p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
    <!-- Filter SKPD & Sumber Dana -->
    <form method="get" action="<?= site_url('pegawai/laporan') ?>" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
      <?php if ($canFilterSkpd): ?>
      <select name="skpd_id" class="form-select" onchange="this.form.submit()" style="min-width:220px; font-weight:600;">
        <option value="">-- Seluruh SKPD Pemprov Kalsel --</option>
        <?php foreach ($skpdList as $s): ?>
          <option value="<?= (int) $s['id_skpd'] ?>" <?= $selectedSkpd === (int) $s['id_skpd'] ? 'selected' : '' ?>>
            <?= esc($s['nama_skpd']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?php endif; ?>

      <select name="sumber_dana" class="form-select" onchange="this.form.submit()" style="min-width:170px; font-weight:700;">
        <option value="" <?= $selSumberDana === '' ? 'selected' : '' ?>>-- Semua Sumber Dana --</option>
        <option value="APBD" <?= $selSumberDana === 'APBD' ? 'selected' : '' ?>>APBD (Kasda)</option>
        <option value="BLUD" <?= $selSumberDana === 'BLUD' ? 'selected' : '' ?>>BLUD (RSUD)</option>
      </select>
    </form>

    <?php if ($canAction('export', 'laporan-pegawai')): ?>
    <a href="<?= site_url('pegawai/laporan/print' . $filterParam) ?>" target="_blank" class="btn btn-outline-primary" style="font-weight:700;">
      <i class="bi bi-printer-fill"></i> Cetak Profil SDM A4
    </a>
    <a href="<?= site_url('pegawai/laporan/export-excel' . $filterParam) ?>" class="btn btn-success" style="font-weight:700;">
      <i class="bi bi-file-earmark-excel-fill"></i> Ekspor Excel (.xls)
    </a>
    <?php endif; ?>
    <?php if ($canAccess('pegawai')): ?>
    <a href="<?= site_url('pegawai') ?>" class="btn btn-secondary">
      <i class="bi bi-person-lines-fill"></i> Master Pegawai
    </a>
    <?php endif; ?>
  </div>
</div>

<!-- 4 KPI Makro Demografi SDM -->
<div class="grid-4" style="margin-bottom:20px;">
  <!-- Card 1: Total Pegawai Aktif -->
  <div class="card" style="padding:16px 18px; border-left:4px solid var(--accent); margin-bottom:0; min-width:0; overflow:hidden;">
    <div style="font-size:0.75rem; color:var(--text-3); text-transform:uppercase; font-weight:700; letter-spacing:0.5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
      Total Pegawai Aktif
    </div>
    <div class="kpi-nominal" style="color:var(--text); margin-top:4px;">
      <?= number_format($totalAktif, 0, ',', '.') ?> <span style="font-size:0.85rem; font-weight:600; color:var(--text-3);">Orang</span>
    </div>
    <div class="kpi-sub-ellipsis" title="Pensiun: <?= number_format((int) ($macro['total_pensiun'] ?? 0)) ?> | Nonaktif: <?= number_format((int) ($macro['total_nonaktif'] ?? 0)) ?>">
      Pensiun: <strong><?= number_format((int) ($macro['total_pensiun'] ?? 0)) ?></strong> | Nonaktif: <strong><?= number_format((int) ($macro['total_nonaktif'] ?? 0)) ?></strong>
    </div>
  </div>

  <!-- Card 2: Komposisi Gender -->
  <div class="card" style="padding:16px 18px; border-left:4px solid #2563eb; margin-bottom:0; min-width:0; overflow:hidden;">
    <div style="font-size:0.75rem; color:var(--text-3); text-transform:uppercase; font-weight:700; letter-spacing:0.5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
      Komposisi Jenis Kelamin
    </div>
    <div style="display:flex; justify-content:space-between; align-items:baseline; margin-top:4px; gap:8px;">
      <div style="font-size:clamp(1rem, 1.2vw, 1.2rem); font-weight:800; color:#2563eb; white-space:nowrap;">
        <i class="bi bi-gender-male"></i> <?= number_format($totalLaki, 0, ',', '.') ?> <span style="font-size:0.75rem; font-weight:600;">(<?= $pctLaki ?>%)</span>
      </div>
      <div style="font-size:clamp(1rem, 1.2vw, 1.2rem); font-weight:800; color:#ec4899; white-space:nowrap;">
        <i class="bi bi-gender-female"></i> <?= number_format($totalPerem, 0, ',', '.') ?> <span style="font-size:0.75rem; font-weight:600;">(<?= $pctPerem ?>%)</span>
      </div>
    </div>
    <!-- Visual Gender Ratio Bar -->
    <div style="height:6px; background:#ec4899; border-radius:3px; overflow:hidden; margin-top:10px; display:flex;">
      <div style="width:<?= $pctLaki ?>%; height:100%; background:#2563eb;"></div>
    </div>
  </div>

  <!-- Card 3: Kepatuhan Dokumen & Bank Kalsel -->
  <div class="card" style="padding:16px 18px; border-left:4px solid #059669; margin-bottom:0; min-width:0; overflow:hidden;">
    <div style="font-size:0.75rem; color:var(--text-3); text-transform:uppercase; font-weight:700; letter-spacing:0.5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
      Integritas Rekening &amp; Pajak
    </div>
    <div class="kpi-nominal" style="color:#059669; margin-top:4px;">
      Rekening: <?= $pctRek ?>% <span style="font-size:0.78rem; font-weight:500; color:var(--text-3);">(<?= number_format((int) ($macro['total_rek'] ?? 0)) ?>)</span>
    </div>
    <div class="kpi-sub-ellipsis" title="NPWP: <?= $pctNpwp ?>% | BPJS: <?= $pctBpjs ?>% | No HP: <?= $pctHp ?>%">
      NPWP: <strong><?= $pctNpwp ?>%</strong> | BPJS: <strong><?= $pctBpjs ?>%</strong> | No HP: <strong><?= $pctHp ?>%</strong>
    </div>
  </div>

  <!-- Card 4: Beban Finansial Gaji Bulanan -->
  <div class="card" style="padding:16px 18px; border-left:4px solid #d97706; margin-bottom:0; min-width:0; overflow:hidden;">
    <div style="font-size:0.75rem; color:var(--text-3); text-transform:uppercase; font-weight:700; letter-spacing:0.5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
      Total Beban Gaji Pokok (1 Bln)
    </div>
    <div class="kpi-nominal" style="color:#d97706; margin-top:4px;" title="<?= rupiah((float) ($macro['sum_gapok'] ?? 0)) ?>">
      <?= rupiah((float) ($macro['sum_gapok'] ?? 0)) ?>
    </div>
    <div class="kpi-sub-ellipsis" title="Take Home Pay Bersih: <?= rupiah((float) ($macro['sum_netto'] ?? 0)) ?>">
      Take Home Pay: <strong><?= rupiah((float) ($macro['sum_netto'] ?? 0)) ?></strong>
    </div>
  </div>
</div>

<!-- Komposisi Sumber Pembiayaan: APBD vs BLUD -->
<div class="card" style="margin-bottom:20px; background:linear-gradient(135deg, rgba(37,99,235,0.03) 0%, rgba(124,58,237,0.03) 100%); border:1px solid rgba(99,102,241,0.2);">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:12px;">
    <div>
      <h3 style="font-size:0.95rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-wallet2" style="color:#6366f1;"></i> Komposisi Pembiayaan &amp; Sumber Dana (APBD vs BLUD)
      </h3>
      <div style="font-size:0.8rem; color:var(--text-2); margin-top:2px;">
        Distribusi penggajian pegawai PPPK-PW berdasarkan beban Kas Umum Daerah (APBD Murni) dan Unit Layanan Kesehatan (BLUD).
      </div>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <span class="badge" style="background:#2563eb15; color:#2563eb; font-weight:700; border:1px solid #2563eb30;">APBD: <?= number_format($totalApbd, 0, ',', '.') ?> orang (<?= $pctApbd ?>%)</span>
      <span class="badge" style="background:#7c3aed15; color:#7c3aed; font-weight:700; border:1px solid #7c3aed30;">BLUD: <?= number_format($totalBlud, 0, ',', '.') ?> orang (<?= $pctBlud ?>%)</span>
    </div>
  </div>

  <div style="height:10px; background:#7c3aed; border-radius:5px; overflow:hidden; display:flex; margin-bottom:14px;">
    <div style="width:<?= $pctApbd ?>%; height:100%; background:#2563eb;" title="APBD: <?= $pctApbd ?>%"></div>
  </div>

  <div class="grid-2" style="margin:0; gap:12px;">
    <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:12px 14px; display:flex; justify-content:space-between; align-items:center;">
      <div>
        <div style="font-size:0.75rem; color:#2563eb; font-weight:700; text-transform:uppercase;">
          <i class="bi bi-bank"></i> APBD (Kas Umum Daerah)
        </div>
        <div style="font-size:1.1rem; font-weight:800; color:var(--text); margin-top:2px;">
          <?= number_format($totalApbd, 0, ',', '.') ?> <span style="font-size:0.8rem; font-weight:500; color:var(--text-3);">Pegawai</span>
        </div>
      </div>
      <div style="text-align:right;">
        <div style="font-size:0.72rem; color:var(--text-3);">Beban Gaji Pokok/Bln</div>
        <div style="font-size:0.95rem; font-weight:800; color:#2563eb;"><?= rupiah($sumGapokApbd) ?></div>
      </div>
    </div>

    <div style="background:var(--card); border:1px solid var(--border); border-radius:8px; padding:12px 14px; display:flex; justify-content:space-between; align-items:center;">
      <div>
        <div style="font-size:0.75rem; color:#7c3aed; font-weight:700; text-transform:uppercase;">
          <i class="bi bi-hospital"></i> BLUD (Rumah Sakit Daerah)
        </div>
        <div style="font-size:1.1rem; font-weight:800; color:var(--text); margin-top:2px;">
          <?= number_format($totalBlud, 0, ',', '.') ?> <span style="font-size:0.8rem; font-weight:500; color:var(--text-3);">Pegawai</span>
        </div>
      </div>
      <div style="text-align:right;">
        <div style="font-size:0.72rem; color:var(--text-3);">Beban Gaji Pokok/Bln</div>
        <div style="font-size:0.95rem; font-weight:800; color:#7c3aed;"><?= rupiah($sumGapokBlud) ?></div>
      </div>
    </div>
  </div>
</div>

<!-- Grid Analitik: Pendidikan & Kelompok Usia -->
<div class="grid-2" style="margin-bottom:20px; align-items:stretch;">
  <!-- Card: Distribusi Jenjang Pendidikan -->
  <div class="card" style="margin-bottom:0;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
      <h3 style="font-size:1rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-mortarboard-fill" style="color:var(--accent);"></i> Distribusi Jenjang Pendidikan Formal
      </h3>
      <span class="badge badge-info" style="font-size:0.75rem;">Kualifikasi SDM</span>
    </div>

    <div style="display:flex; flex-direction:column; gap:12px;">
      <?php
        $maxEdu = ! empty($eduRows) ? max(array_column($eduRows, 'total')) : 1;
        foreach ($eduRows as $er):
          $pct = $totalAktif > 0 ? round(($er['total'] / $totalAktif) * 100, 1) : 0;
          $barWidth = $maxEdu > 0 ? ($er['total'] / $maxEdu) * 100 : 0;
      ?>
      <div>
        <div style="display:flex; justify-content:space-between; font-size:0.83rem; margin-bottom:4px;">
          <span style="font-weight:700; color:var(--text);"><?= esc($er['jenjang']) ?></span>
          <span><strong><?= number_format($er['total'], 0, ',', '.') ?></strong> orang (<?= $pct ?>%)</span>
        </div>
        <div style="height:7px; background:var(--field); border-radius:4px; overflow:hidden;">
          <div style="width:<?= $barWidth ?>%; height:100%; background:var(--accent); border-radius:4px;"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Card: Piramida / Distribusi Kelompok Usia -->
  <div class="card" style="margin-bottom:0;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
      <h3 style="font-size:1rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-hourglass-split" style="color:#d97706;"></i> Sebaran Demografi Kelompok Usia Pegawai
      </h3>
      <span class="badge badge-warning" style="font-size:0.75rem;">Produktivitas &amp; BUP</span>
    </div>

    <div style="display:flex; flex-direction:column; gap:12px;">
      <?php
        $maxAge = ! empty($ageRows) ? max(array_column($ageRows, 'total')) : 1;
        foreach ($ageRows as $ar):
          $pct = $totalAktif > 0 ? round(($ar['total'] / $totalAktif) * 100, 1) : 0;
          $barWidth = $maxAge > 0 ? ($ar['total'] / $maxAge) * 100 : 0;
          $isRetire = str_contains($ar['kelompok_usia'], 'Pra-Pensiun');
      ?>
      <div>
        <div style="display:flex; justify-content:space-between; font-size:0.83rem; margin-bottom:4px;">
          <span style="font-weight:700; color:<?= $isRetire ? '#dc2626' : 'var(--text)' ?>;">
            <?= esc($ar['kelompok_usia']) ?>
          </span>
          <span><strong><?= number_format($ar['total'], 0, ',', '.') ?></strong> orang (<?= $pct ?>%)</span>
        </div>
        <div style="height:7px; background:var(--field); border-radius:4px; overflow:hidden;">
          <div style="width:<?= $barWidth ?>%; height:100%; background:<?= $isRetire ? '#dc2626' : '#2563eb' ?>; border-radius:4px;"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Top 10 SKPD dengan Pegawai Terbanyak -->
<div class="card" style="margin-bottom:20px;">
  <div style="margin-bottom:14px;">
    <h3 style="font-size:1rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-trophy-fill" style="color:#eab308;"></i> 10 SKPD dengan Jumlah Pegawai PPPK-PW Terbanyak
    </h3>
    <p style="font-size:0.8rem; color:var(--text-3); margin-top:3px; margin-bottom:0;">
      Persebaran satuan kerja perangkat daerah dengan alokasi tenaga pendukung terbesar di Pemprov Kalsel
    </p>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:40px;">No</th>
          <th>Nama SKPD / Unit Kerja</th>
          <th style="width:140px;" class="text-center">Jumlah Pegawai</th>
          <th style="width:130px;" class="text-center">Gender (L / P)</th>
          <th style="width:130px;" class="text-center">Pendidikan (S1 / SMA)</th>
          <th class="text-end" style="width:180px;">Beban Gaji Pokok (1 Bln)</th>
          <th class="text-center" style="width:110px;">% Provinsi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($topSkpd as $ts): 
          $pctProv = $totalAktif > 0 ? round(($ts['total_pegawai'] / $totalAktif) * 100, 1) : 0;
        ?>
        <tr>
          <td><?= $no++ ?></td>
          <td>
            <div style="font-weight:700; font-size:0.86rem; color:var(--text);">
              <?= esc($ts['nama_skpd']) ?>
              <?php if (($ts['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
                <span class="badge" style="background:#7c3aed15; color:#7c3aed; border:1px solid #7c3aed30; font-size:0.65rem; margin-left:4px;">BLUD</span>
              <?php else: ?>
                <span class="badge" style="background:#2563eb12; color:#2563eb; border:1px solid #2563eb25; font-size:0.65rem; margin-left:4px;">APBD</span>
              <?php endif; ?>
            </div>
            <div style="font-size:0.72rem; color:var(--text-3); font-family:monospace;"><?= esc($ts['kode_skpd'] ?: '-') ?></div>
          </td>
          <td class="text-center">
            <span class="badge badge-info" style="font-size:0.85rem; padding:4px 10px; font-weight:700;">
              <?= number_format($ts['total_pegawai'], 0, ',', '.') ?> orang
            </span>
          </td>
          <td class="text-center" style="font-size:0.82rem;">
            <span style="color:#2563eb; font-weight:700;"><?= $ts['laki'] ?> L</span> / 
            <span style="color:#ec4899; font-weight:700;"><?= $ts['perempuan'] ?> P</span>
          </td>
          <td class="text-center" style="font-size:0.82rem;">
            <?= $ts['s1'] ?> S1 / <?= $ts['sma'] ?> SMA
          </td>
          <td class="text-end" style="font-size:0.84rem; font-weight:700; color:var(--text);">
            <?= rupiah((float) $ts['total_gapok']) ?>
          </td>
          <td class="text-center">
            <span class="badge <?= $pctProv >= 10 ? 'badge-danger' : ($pctProv >= 3 ? 'badge-primary' : 'badge-secondary') ?>">
              <?= $pctProv ?>%
            </span>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Tabel Rekapitulasi Lengkap Demografi Seluruh SKPD -->
<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
    <div>
      <h3 style="font-size:1.05rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-table" style="color:var(--accent);"></i> Rekapitulasi Demografi Pegawai PPPK-PW per SKPD
      </h3>
      <p style="font-size:0.8rem; color:var(--text-3); margin-top:3px; margin-bottom:0;">
        Daftar seluruh unit kerja perangkat daerah beserta komposisi gender, pendidikan, dan beban belanja gaji
      </p>
    </div>
    <div style="min-width:260px;">
      <input type="text" id="filterSkpdTable" class="form-control" placeholder="Cari nama SKPD..." onkeyup="filterLaporanTable()">
    </div>
  </div>

  <div class="table-responsive">
    <table class="table" id="laporanSkpdTable">
      <thead>
        <tr>
          <th style="width:40px;">No</th>
          <th>Nama SKPD</th>
          <th class="text-center" style="width:90px;">Total</th>
          <th class="text-center" style="width:80px;">L</th>
          <th class="text-center" style="width:80px;">P</th>
          <th class="text-center" style="width:75px;">S1</th>
          <th class="text-center" style="width:75px;">D3</th>
          <th class="text-center" style="width:75px;">SMA</th>
          <th class="text-center" style="width:75px;">Lain</th>
          <th class="text-center" style="width:85px;">Bank</th>
          <th class="text-center" style="width:85px;">NPWP</th>
          <th class="text-center" style="width:85px;">BPJS</th>
          <th class="text-end" style="width:145px;">Total Gapok (Rp)</th>
          <th class="text-end" style="width:145px;">Total Netto (Rp)</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($skpdRows)): ?>
        <tr>
          <td colspan="14" class="text-center" style="padding:28px; color:var(--text-3);">
            Tidak ada data pegawai pada unit kerja yang dipilih.
          </td>
        </tr>
        <?php else: ?>
          <?php 
            $no = 1;
            $sumPeg = 0; $sumL = 0; $sumP = 0;
            $sumS1 = 0; $sumD3 = 0; $sumSma = 0; $sumLain = 0;
            $sumRek = 0; $sumNpwp = 0; $sumBpjs = 0;
            $sumGapok = 0.0; $sumNetto = 0.0;
            foreach ($skpdRows as $sr):
              $sumPeg   += (int) $sr['total_pegawai'];
              $sumL     += (int) $sr['laki'];
              $sumP     += (int) $sr['perempuan'];
              $sumS1    += (int) $sr['s1'];
              $sumD3    += (int) $sr['d3'];
              $sumSma   += (int) $sr['sma'];
              $sumLain  += (int) $sr['lain'];
              $sumRek   += (int) $sr['rek_ok'];
              $sumNpwp  += (int) $sr['npwp_ok'];
              $sumBpjs  += (int) $sr['bpjs_ok'];
              $sumGapok += (float) $sr['total_gapok'];
              $sumNetto += (float) $sr['total_netto'];
          ?>
          <tr>
            <td><?= $no++ ?></td>
            <td>
              <div style="font-weight:700; font-size:0.85rem; color:var(--text);">
                <?= esc($sr['nama_skpd']) ?>
                <?php if (($sr['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
                  <span class="badge" style="background:#7c3aed15; color:#7c3aed; border:1px solid #7c3aed30; font-size:0.65rem; margin-left:4px;">BLUD</span>
                <?php else: ?>
                  <span class="badge" style="background:#2563eb12; color:#2563eb; border:1px solid #2563eb25; font-size:0.65rem; margin-left:4px;">APBD</span>
                <?php endif; ?>
              </div>
              <div style="font-size:0.72rem; color:var(--text-3); font-family:monospace;"><?= esc($sr['kode_skpd'] ?: '-') ?></div>
            </td>
            <td class="text-center font-bold" style="font-size:0.88rem;"><?= number_format($sr['total_pegawai']) ?></td>
            <td class="text-center" style="color:#2563eb; font-weight:600;"><?= number_format($sr['laki']) ?></td>
            <td class="text-center" style="color:#ec4899; font-weight:600;"><?= number_format($sr['perempuan']) ?></td>
            <td class="text-center"><?= number_format($sr['s1']) ?></td>
            <td class="text-center"><?= number_format($sr['d3']) ?></td>
            <td class="text-center"><?= number_format($sr['sma']) ?></td>
            <td class="text-center"><?= number_format($sr['lain']) ?></td>
            <td class="text-center">
              <?= $sr['rek_ok'] === $sr['total_pegawai'] ? '<span class="badge badge-success"><i class="bi bi-check"></i> ' . $sr['rek_ok'] . '</span>' : '<span class="badge badge-warning">' . $sr['rek_ok'] . '</span>' ?>
            </td>
            <td class="text-center"><?= number_format($sr['npwp_ok']) ?></td>
            <td class="text-center"><?= number_format($sr['bpjs_ok']) ?></td>
            <td class="text-end" style="font-size:0.82rem;"><?= rupiah($sr['total_gapok']) ?></td>
            <td class="text-end" style="font-size:0.82rem; font-weight:700; color:var(--text);"><?= rupiah($sr['total_netto']) ?></td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
      <?php if (! empty($skpdRows)): ?>
      <tfoot>
        <tr style="background:var(--field); font-weight:800; border-top:2px solid var(--border);">
          <td colspan="2" class="text-center">TOTAL KESELURUHAN</td>
          <td class="text-center"><?= number_format($sumPeg) ?></td>
          <td class="text-center" style="color:#2563eb;"><?= number_format($sumL) ?></td>
          <td class="text-center" style="color:#ec4899;"><?= number_format($sumP) ?></td>
          <td class="text-center"><?= number_format($sumS1) ?></td>
          <td class="text-center"><?= number_format($sumD3) ?></td>
          <td class="text-center"><?= number_format($sumSma) ?></td>
          <td class="text-center"><?= number_format($sumLain) ?></td>
          <td class="text-center"><?= number_format($sumRek) ?></td>
          <td class="text-center"><?= number_format($sumNpwp) ?></td>
          <td class="text-center"><?= number_format($sumBpjs) ?></td>
          <td class="text-end"><?= rupiah($sumGapok) ?></td>
          <td class="text-end" style="color:var(--text);"><?= rupiah($sumNetto) ?></td>
        </tr>
      </tfoot>
      <?php endif; ?>
    </table>
  </div>
</div>

<script>
function filterLaporanTable() {
  const input = document.getElementById("filterSkpdTable");
  const filter = input.value.toUpperCase();
  const table = document.getElementById("laporanSkpdTable");
  const tr = table.getElementsByTagName("tr");

  for (let i = 1; i < tr.length - 1; i++) {
    const td = tr[i].getElementsByTagName("td")[1];
    if (td) {
      const txtValue = td.textContent || td.innerText;
      if (txtValue.toUpperCase().indexOf(filter) > -1) {
        tr[i].style.display = "";
      } else {
        tr[i].style.display = "none";
      }
    }
  }
}
</script>
<?= $this->endSection() ?>
