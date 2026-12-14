<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $totalAllReal = $totalRealisasi + ($totalGaji13 ?? 0) + ($totalThr ?? 0);
  $persenSerap  = $totalPagu > 0 ? min(100, round(($totalAllReal / $totalPagu) * 100, 1)) : 0;
  $sisaPagu     = max(0, (float) $totalPagu - (float) $totalAllReal);
  $sp2dPct      = $totalTransaksi > 0 ? round(((int) ($sp2dTransaksi ?? 0) / $totalTransaksi) * 100) : 0;

  $monthlyLabels  = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  $monthlyAmounts = [];
  $monthlyEmps    = [];
  for ($m = 1; $m <= 12; $m++) {
      $row              = $monthlyMap[$m] ?? null;
      $monthlyAmounts[] = round(((float) ($row['amount'] ?? 0)) / 1000000, 2); // dalam Juta Rp
      $monthlyEmps[]    = (int) ($row['employees'] ?? 0);
  }
?>

<?php if (($currentUser['role'] ?? '') === 'superadmin' && ($pendingCount ?? 0) > 0): ?>
<div class="alert alert-warning" style="justify-content:space-between; flex-wrap:wrap;">
  <div style="display:flex; align-items:center; gap:10px;">
    <i class="bi bi-bell-fill"></i>
    <span>Terdapat <strong><?= (int) $pendingCount ?> permohonan akun Operator SKPD</strong> yang menunggu persetujuan (approval).</span>
  </div>
  <a href="<?= site_url('users?status=pending') ?>" class="btn btn-sm btn-primary">Tinjau Sekarang</a>
</div>
<?php endif; ?>

<?php if (! empty($bupWarnings)): ?>
<div class="alert alert-warning" style="justify-content:space-between; flex-wrap:wrap;">
  <div style="display:flex; align-items:center; gap:10px;">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <span>
      <strong>Early Warning BUP:</strong> Terdapat <strong><?= count($bupWarnings) ?> pegawai aktif</strong> yang memasuki Batas Usia Pensiun (BUP) pada/sebelum TA <?= (int) $activeYear ?>. Pastikan verifikasi penghentian gaji agar bebas TGR.
    </span>
  </div>
  <?php if ($canAccess('mutasi')): ?>
  <a href="<?= site_url('mutasi') ?>" class="btn btn-sm btn-secondary">Lihat Daftar BUP</a>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- BARIS 1 SNEAT: HERO CARD (8 KOLOM) + 2 KPI CARD (4 KOLOM) -->
<div class="sneat-row">
  <div class="sneat-col-8">
    <div class="sneat-card" style="padding:22px 26px; justify-content:space-between;">
      <div style="display:flex; align-items:center; justify-content:space-between; gap:20px; flex-wrap:wrap;">
        <div style="flex:1; min-width:240px;">
          <h2 style="font-size:1.25rem; font-weight:700; color:var(--accent); margin-bottom:8px;">
            Selamat Datang, <?= esc($currentUser['username'] ?? 'Admin') ?>! 🎉
          </h2>
          <p style="font-size:0.89rem; color:var(--text-2); line-height:1.58; margin-bottom:18px;">
            Serapan realisasi belanja PPPK Paruh Waktu Tahun Anggaran <strong><?= (int) $activeYear ?></strong> saat ini mencapai
            <strong style="color:var(--text);"><?= $persenSerap ?>%</strong> dari total pagu RKA
            (<strong><?= rupiah($totalAllReal) ?></strong>).
          </p>
          <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <?php if ($canAction('create', 'payment')): ?>
            <a href="<?= site_url('payment/create') ?>" class="btn btn-primary btn-sm" style="padding:8px 16px;">
              <i class="bi bi-plus-circle"></i> Buat Pembayaran Gaji
            </a>
            <?php endif; ?>
            <?php if ($canAccess('payment')): ?>
            <a href="<?= site_url('payment') ?>" class="btn btn-outline-primary btn-sm" style="padding:8px 16px;">
              Lihat Daftar Gaji
            </a>
            <?php endif; ?>
            <?php if ($canAccess('monitoring')): ?>
            <a href="<?= site_url('monitoring') ?>" class="btn btn-secondary btn-sm" style="padding:8px 14px;">
              <i class="bi bi-calendar2-check"></i> Matriks Kepatuhan
            </a>
            <?php endif; ?>
          </div>
        </div>

        <!-- Ilustrasi SVG Gaya Sneat -->
        <div style="flex-shrink:0; display:flex; align-items:flex-end; justify-content:center;">
          <svg width="165" height="126" viewBox="0 0 180 135" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <ellipse cx="90" cy="124" rx="74" ry="8" fill="rgba(105,108,255,0.12)"/>
            <rect x="26" y="24" width="128" height="84" rx="10" fill="var(--field)" stroke="var(--border)" stroke-width="2"/>
            <rect x="36" y="34" width="54" height="8" rx="4" fill="#696CFF"/>
            <rect x="36" y="48" width="38" height="6" rx="3" fill="var(--border)"/>
            <rect x="36" y="72" width="14" height="26" rx="4" fill="#696CFF" fill-opacity="0.35"/>
            <rect x="56" y="60" width="14" height="38" rx="4" fill="#696CFF" fill-opacity="0.65"/>
            <rect x="76" y="48" width="14" height="50" rx="4" fill="#696CFF"/>
            <circle cx="124" cy="68" r="22" fill="#E8FADF" stroke="#71DD37" stroke-width="2.5"/>
            <path d="M115 68.5L121 74.5L134 61.5" stroke="#2B9313" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="146" cy="26" r="10" fill="#FFF2D6"/>
            <path d="M146 21V31M141 26H151" stroke="#FFAB00" stroke-width="2" stroke-linecap="round"/>
          </svg>
        </div>
      </div>
    </div>
  </div>

  <div class="sneat-col-4">
    <div class="sneat-subgrid-2" style="height:100%;">
      <!-- KPI 1: Pegawai Aktif -->
      <div class="sneat-kpi-card">
        <div class="sneat-kpi-top">
          <div class="sneat-avatar-box" style="background:var(--success-bg); color:var(--success);">
            <i class="bi bi-people-fill"></i>
          </div>
          <a href="<?= site_url('pegawai') ?>" style="color:var(--text-3); font-size:1rem;" title="Lihat Data Pegawai"><i class="bi bi-three-dots-vertical"></i></a>
        </div>
        <div>
          <div style="font-size:0.82rem; font-weight:600; color:var(--text-3); margin-bottom:4px;">Pegawai Aktif</div>
          <div style="font-size:1.45rem; font-weight:700; color:var(--text); line-height:1.2;"><?= number_format($totalPegawai, 0, ',', '.') ?></div>
          <div style="font-size:0.75rem; font-weight:600; color:var(--success); margin-top:8px;">
            <i class="bi bi-arrow-up-short"></i> APBD: <?= number_format((int) ($pegawaiApbd ?? 0), 0, ',', '.') ?> &bull; BLUD: <?= number_format((int) ($pegawaiBlud ?? 0), 0, ',', '.') ?>
          </div>
        </div>
      </div>

      <!-- KPI 2: Realisasi Gaji Bulanan -->
      <div class="sneat-kpi-card">
        <div class="sneat-kpi-top">
          <div class="sneat-avatar-box" style="background:var(--info-bg); color:#0097B8;">
            <i class="bi bi-cash-coin"></i>
          </div>
          <a href="<?= site_url('payment') ?>" style="color:var(--text-3); font-size:1rem;" title="Lihat Pembayaran"><i class="bi bi-three-dots-vertical"></i></a>
        </div>
        <div>
          <div style="font-size:0.82rem; font-weight:600; color:var(--text-3); margin-bottom:4px;">Gaji Bulanan</div>
          <div class="kpi-nominal" style="color:var(--text);" title="<?= rupiah($totalRealisasi) ?>"><?= rupiah($totalRealisasi) ?></div>
          <div style="font-size:0.75rem; font-weight:600; color:#0097B8; margin-top:8px;">
            <i class="bi bi-check2-circle"></i> <?= (int) ($sp2dTransaksi ?? 0) ?> / <?= (int) $totalTransaksi ?> SP2D Cair (<?= $sp2dPct ?>%)
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- BARIS 2 SNEAT: TOTAL REALISASI & SERAPAN PAGU (8 KOLOM) + KPI & RINGKASAN (4 KOLOM) -->
<div class="sneat-row">
  <div class="sneat-col-8">
    <div class="sneat-card">
      <div class="sneat-revenue-split">
        <div>
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
            <div>
              <h3 style="font-size:1.05rem; font-weight:700; color:var(--text); margin:0;">Realisasi Gaji Bulanan</h3>
              <div style="font-size:0.76rem; color:var(--text-3);">Grafik pencairan per bulan (dalam Juta Rupiah) — TA <?= (int) $activeYear ?></div>
            </div>
            <?php if ($canAccess('executive-dashboard')): ?>
            <a href="<?= site_url('executive-dashboard') ?>" class="btn btn-sm btn-secondary">Executive BI</a>
            <?php endif; ?>
          </div>
          <div id="sneatMonthlyBarChart" style="width:100%; height:265px;"></div>
        </div>

        <div class="sneat-revenue-right">
          <span class="badge badge-info" style="margin-bottom:6px;">Tahun Anggaran <?= (int) $activeYear ?></span>
          <div id="sneatSerapanRadial" style="width:100%; max-width:220px; height:200px; margin:0 auto;"></div>
          <div style="font-size:0.82rem; font-weight:600; color:var(--text-2); margin-top:-6px; margin-bottom:14px;">
            Sisa Pagu: <strong><?= rupiah($sisaPagu) ?></strong>
          </div>

          <div style="display:flex; gap:14px; width:100%; justify-content:center; flex-wrap:wrap;">
            <div style="display:flex; align-items:center; gap:8px;">
              <div class="sneat-avatar-box" style="width:34px; height:34px; font-size:0.95rem; background:var(--accent-soft); color:var(--accent);">
                <i class="bi bi-bank"></i>
              </div>
              <div>
                <div style="font-size:0.71rem; color:var(--text-3);">APBD</div>
                <div style="font-size:0.8rem; font-weight:700; color:var(--text);"><?= rupiah($realisasiApbd ?? 0) ?></div>
              </div>
            </div>
            <div style="display:flex; align-items:center; gap:8px;">
              <div class="sneat-avatar-box" style="width:34px; height:34px; font-size:0.95rem; background:var(--info-bg); color:#0097B8;">
                <i class="bi bi-hospital"></i>
              </div>
              <div>
                <div style="font-size:0.71rem; color:var(--text-3);">BLUD</div>
                <div style="font-size:0.8rem; font-weight:700; color:var(--text);"><?= rupiah($realisasiBlud ?? 0) ?></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="sneat-col-4">
    <div class="sneat-subgrid-2">
      <!-- KPI 3: Pagu RKA -->
      <div class="sneat-kpi-card">
        <div class="sneat-kpi-top">
          <div class="sneat-avatar-box" style="background:var(--error-bg); color:var(--error);">
            <i class="bi bi-pie-chart-fill"></i>
          </div>
          <a href="<?= site_url('rka') ?>" style="color:var(--text-3); font-size:1rem;" title="Lihat Master RKA"><i class="bi bi-three-dots-vertical"></i></a>
        </div>
        <div>
          <div style="font-size:0.82rem; font-weight:600; color:var(--text-3); margin-bottom:4px;">Total Pagu RKA</div>
          <div class="kpi-nominal" style="color:var(--text);" title="<?= rupiah($totalPagu) ?>"><?= rupiah($totalPagu) ?></div>
          <div style="font-size:0.74rem; font-weight:600; color:var(--error); margin-top:8px;">
            Serapan <?= $persenSerap ?>%
          </div>
        </div>
      </div>

      <!-- KPI 4: Akumulasi THR & Gaji 13 -->
      <div class="sneat-kpi-card">
        <div class="sneat-kpi-top">
          <div class="sneat-avatar-box" style="background:var(--accent-soft); color:var(--accent);">
            <i class="bi bi-stars"></i>
          </div>
          <a href="<?= site_url('thr') ?>" style="color:var(--text-3); font-size:1rem;" title="Lihat THR & Gaji-13"><i class="bi bi-three-dots-vertical"></i></a>
        </div>
        <div>
          <div style="font-size:0.82rem; font-weight:600; color:var(--text-3); margin-bottom:4px;">THR &amp; Gaji-13</div>
          <div class="kpi-nominal" style="color:var(--text);" title="<?= rupiah(($totalThr ?? 0) + ($totalGaji13 ?? 0)) ?>"><?= rupiah(($totalThr ?? 0) + ($totalGaji13 ?? 0)) ?></div>
          <div style="font-size:0.74rem; font-weight:600; color:var(--success); margin-top:8px;">
            THR: <?= rupiah($totalThr ?? 0) ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Profile Report-style Card: Ringkasan & Pintasan Cepat -->
    <div class="sneat-kpi-card" style="flex:1;">
      <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px;">
        <div>
          <div style="font-weight:700; font-size:0.95rem; color:var(--text);">Total Akumulasi Belanja</div>
          <span class="badge badge-warning" style="margin-top:4px;">TA <?= (int) $activeYear ?></span>
          <div style="font-size:1.22rem; font-weight:700; color:var(--text); margin-top:10px;"><?= rupiah($totalAllReal) ?></div>
        </div>
        <div id="sneatSparklineChart" style="width:130px; height:76px; flex-shrink:0;"></div>
      </div>

      <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:8px; margin-top:12px; padding-top:12px; border-top:1px dashed var(--border-soft);">
        <?php if ($canAction('create', 'payment')): ?>
        <a href="<?= site_url('payment/create') ?>" class="btn btn-secondary btn-sm" style="justify-content:flex-start;">
          <i class="bi bi-cash-stack" style="color:var(--accent);"></i> Input Gaji
        </a>
        <?php endif; ?>
        <?php if ($canAccess('thr')): ?>
        <a href="<?= site_url('thr') ?>" class="btn btn-secondary btn-sm" style="justify-content:flex-start;">
          <i class="bi bi-stars" style="color:var(--warning);"></i> THR
        </a>
        <?php endif; ?>
        <?php if ($canAccess('gaji13')): ?>
        <a href="<?= site_url('gaji13') ?>" class="btn btn-secondary btn-sm" style="justify-content:flex-start;">
          <i class="bi bi-gift" style="color:#0097B8;"></i> Gaji-13
        </a>
        <?php endif; ?>
        <?php if ($canAccess('mutasi')): ?>
        <a href="<?= site_url('mutasi') ?>" class="btn btn-secondary btn-sm" style="justify-content:flex-start;">
          <i class="bi bi-arrow-left-right" style="color:var(--success);"></i> Mutasi &amp; BUP
        </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- BARIS 3 SNEAT: KOMPOSISI SUMBER DANA + TOP SKPD + TRANSAKSI TERBARU -->
<div class="sneat-row">
  <!-- Kolom 1 (4 Kolom): Komposisi Sumber Dana (Order Statistics Style) -->
  <div class="sneat-col-4">
    <div class="sneat-card">
      <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px;">
        <div>
          <h3 style="font-size:1rem; font-weight:700; margin:0; color:var(--text);">Komposisi Sumber Dana</h3>
          <div style="font-size:0.76rem; color:var(--text-3);">Distribusi Pegawai &amp; Belanja APBD vs BLUD</div>
        </div>
        <?php if ($canAccess('pegawai/laporan') || $canAccess('laporan-pegawai')): ?>
        <a href="<?= site_url('pegawai/laporan') ?>" class="btn btn-sm btn-secondary">Laporan SDM</a>
        <?php endif; ?>
      </div>

      <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:10px;">
        <div>
          <div style="font-size:1.55rem; font-weight:700; color:var(--text); line-height:1.15;"><?= number_format($totalPegawai, 0, ',', '.') ?></div>
          <div style="font-size:0.76rem; color:var(--text-3);">Total Pegawai Aktif</div>
        </div>
        <div id="sneatSumberDanaDonut" style="width:120px; height:120px; flex-shrink:0;"></div>
      </div>

      <div>
        <div class="sneat-list-item">
          <div class="sneat-avatar-box" style="width:36px; height:36px; background:var(--accent-soft); color:var(--accent);">
            <i class="bi bi-building-check"></i>
          </div>
          <div style="flex:1; min-width:0;">
            <div style="font-weight:700; font-size:0.84rem; color:var(--text);">APBD Murni (Kas Daerah)</div>
            <div style="font-size:0.74rem; color:var(--text-3);">Realisasi: <?= rupiah($realisasiApbd ?? 0) ?></div>
          </div>
          <div style="font-weight:700; font-size:0.86rem; color:var(--text);"><?= number_format((int) ($pegawaiApbd ?? 0), 0, ',', '.') ?> org</div>
        </div>

        <div class="sneat-list-item">
          <div class="sneat-avatar-box" style="width:36px; height:36px; background:var(--info-bg); color:#0097B8;">
            <i class="bi bi-hospital"></i>
          </div>
          <div style="flex:1; min-width:0;">
            <div style="font-weight:700; font-size:0.84rem; color:var(--text);">BLUD (Unit RSUD)</div>
            <div style="font-size:0.74rem; color:var(--text-3);">Realisasi: <?= rupiah($realisasiBlud ?? 0) ?></div>
          </div>
          <div style="font-weight:700; font-size:0.86rem; color:var(--text);"><?= number_format((int) ($pegawaiBlud ?? 0), 0, ',', '.') ?> org</div>
        </div>

        <?php if (($missingRekCount ?? 0) > 0): ?>
        <div class="sneat-list-item">
          <div class="sneat-avatar-box" style="width:36px; height:36px; background:var(--warning-bg); color:var(--warning);">
            <i class="bi bi-exclamation-circle"></i>
          </div>
          <div style="flex:1; min-width:0;">
            <div style="font-weight:700; font-size:0.83rem; color:var(--text);">Rekening Belum Lengkap</div>
            <div style="font-size:0.74rem; color:var(--text-3);">Perlu dilengkapi sebelum CMS Bank</div>
          </div>
          <a href="<?= site_url('pegawai') ?>" class="badge badge-warning"><?= number_format((int) $missingRekCount, 0, ',', '.') ?> org</a>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Kolom 2 (4 Kolom): Top SKPD Terbesar (Transactions-style List) -->
  <div class="sneat-col-4">
    <div class="sneat-card">
      <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px;">
        <div>
          <h3 style="font-size:1rem; font-weight:700; margin:0; color:var(--text);">Unit Kerja Terbesar</h3>
          <div style="font-size:0.76rem; color:var(--text-3);">Estimasi belanja gaji pokok per bulan</div>
        </div>
        <?php if ($canAccess('skpd')): ?>
        <a href="<?= site_url('skpd') ?>" class="btn btn-sm btn-secondary">SKPD</a>
        <?php endif; ?>
      </div>

      <?php if ($isSuper && ! empty($topSkpd)): ?>
        <div>
          <?php
            $iconPalette = [
                ['bg' => 'var(--accent-soft)', 'fg' => 'var(--accent)'],
                ['bg' => 'var(--success-bg)',  'fg' => 'var(--success)'],
                ['bg' => 'var(--info-bg)',     'fg' => '#0097B8'],
                ['bg' => 'var(--warning-bg)',  'fg' => 'var(--warning)'],
                ['bg' => 'var(--error-bg)',    'fg' => 'var(--error)'],
                ['bg' => 'var(--accent-soft)', 'fg' => 'var(--accent)'],
            ];
            foreach ($topSkpd as $idx => $ts):
              $pal = $iconPalette[$idx % count($iconPalette)];
              $sd  = $ts['sumber_dana'] ?? 'APBD';
          ?>
          <div class="sneat-list-item">
            <div class="sneat-avatar-box" style="width:36px; height:36px; background:<?= $pal['bg'] ?>; color:<?= $pal['fg'] ?>; font-size:0.85rem; font-weight:800;">
              <?= $idx + 1 ?>
            </div>
            <div style="flex:1; min-width:0;">
              <div style="font-weight:600; font-size:0.81rem; color:var(--text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?= esc($ts['nama_skpd']) ?>">
                <?= esc($ts['nama_skpd']) ?>
              </div>
              <div style="font-size:0.72rem; color:var(--text-3);">
                <?= number_format((int) $ts['jumlah_pegawai'], 0, ',', '.') ?> pegawai &bull;
                <span style="font-weight:700; color:<?= $sd === 'BLUD' ? '#7c3aed' : 'var(--accent)' ?>;"><?= esc($sd) ?></span>
              </div>
            </div>
            <div style="text-align:right; font-weight:700; font-size:0.81rem; color:var(--text); white-space:nowrap;">
              <?= rupiah($ts['estimasi_gapok']) ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div style="padding:20px 0; text-align:center; color:var(--text-3); font-size:0.84rem; margin:auto 0;">
          <i class="bi bi-building" style="font-size:1.8rem; display:block; margin-bottom:8px; color:var(--accent);"></i>
          Anda masuk pada lingkup unit kerja <strong><?= esc($currentUser['nama_skpd'] ?? 'SKPD') ?></strong> dengan <strong><?= number_format($totalPegawai, 0, ',', '.') ?></strong> pegawai aktif.
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Kolom 3 (4 Kolom): Status Transaksi & Rekap Terbaru -->
  <div class="sneat-col-4">
    <div class="sneat-card">
      <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px;">
        <div>
          <h3 style="font-size:1rem; font-weight:700; margin:0; color:var(--text);">Ringkasan Pencairan</h3>
          <div style="font-size:0.76rem; color:var(--text-3);">Status SP2D &amp; daftar gaji terbaru</div>
        </div>
        <?php if ($canAccess('payment')): ?>
        <a href="<?= site_url('payment') ?>" class="btn btn-sm btn-secondary">Semua</a>
        <?php endif; ?>
      </div>

      <?php if (! empty($recentPayments)): ?>
        <div>
          <?php foreach (array_slice($recentPayments, 0, 5) as $rp):
            $wf = $rp['workflow_status'] ?? 'draft';
            $icBg = $wf === 'sp2d' ? 'var(--success-bg)' : ($wf === 'verified' || $wf === 'spm' ? 'var(--info-bg)' : 'var(--warning-bg)');
            $icFg = $wf === 'sp2d' ? 'var(--success)' : ($wf === 'verified' || $wf === 'spm' ? '#0097B8' : 'var(--warning)');
            $icNm = $wf === 'sp2d' ? 'bi-check-circle-fill' : ($wf === 'verified' || $wf === 'spm' ? 'bi-shield-check' : 'bi-pencil-square');
          ?>
          <div class="sneat-list-item">
            <div class="sneat-avatar-box" style="width:36px; height:36px; background:<?= $icBg ?>; color:<?= $icFg ?>;">
              <i class="bi <?= $icNm ?>"></i>
            </div>
            <div style="flex:1; min-width:0;">
              <a href="<?= site_url('payment/detail/' . $rp['id']) ?>" style="font-weight:700; font-size:0.81rem; color:var(--text); display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?= esc($rp['nama_skpd']) ?>">
                <?= esc($rp['nama_skpd']) ?>
              </a>
              <div style="font-size:0.72rem; color:var(--text-3);">
                <?= bulan_indo((int) $rp['month']) ?> <?= (int) $rp['year'] ?> &bull; <?= (int) $rp['total_employees'] ?> org
              </div>
            </div>
            <div style="text-align:right; white-space:nowrap;">
              <div style="font-weight:700; font-size:0.81rem; color:var(--text);"><?= rupiah($rp['total_amount']) ?></div>
              <div style="font-size:0.68rem; font-weight:700; color:<?= $icFg ?>;"><?= esc(workflow_label($wf)) ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div style="padding:24px 0; text-align:center; color:var(--text-3); font-size:0.84rem; margin:auto 0;">
          Belum ada transaksi gaji tercatat pada TA <?= (int) $activeYear ?>.
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- TABEL LENGKAP TRANSAKSI TERBARU -->
<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
    <div>
      <h3 style="font-size:1rem; font-weight:700; margin:0; color:var(--text);">Transaksi Pembayaran Gaji Terbaru (TA <?= (int) $activeYear ?>)</h3>
      <div style="font-size:0.78rem; color:var(--text-3);">10 daftar pembayaran gaji terakhir yang tercatat di sistem</div>
    </div>
    <?php if ($canAccess('payment')): ?>
    <a href="<?= site_url('payment') ?>" class="btn btn-sm btn-secondary">Semua Pembayaran</a>
    <?php endif; ?>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>Periode</th>
          <th>SKPD &amp; Sub-Kegiatan</th>
          <th>Tanggal Bayar</th>
          <th>Status SP2D</th>
          <th class="text-center">Pegawai</th>
          <th class="text-right">Total Dibayarkan</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($recentPayments)): ?>
        <tr>
          <td colspan="7" class="text-center" style="padding:28px; color:var(--text-3);">Belum ada transaksi pembayaran pada Tahun Anggaran <?= (int) $activeYear ?>.</td>
        </tr>
        <?php else: ?>
          <?php foreach ($recentPayments as $rp): ?>
          <tr>
            <td>
              <span class="badge badge-info"><?= bulan_indo((int) $rp['month']) ?> <?= (int) $rp['year'] ?></span>
            </td>
            <td>
              <div style="font-weight:700; font-size:0.83rem;">
                <?= esc($rp['nama_skpd']) ?>
                <?php if (($rp['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
                  <span class="badge" style="background:var(--info-bg); color:#0097B8; font-size:0.63rem; margin-left:4px;">BLUD</span>
                <?php else: ?>
                  <span class="badge badge-info" style="font-size:0.63rem; margin-left:4px;">APBD</span>
                <?php endif; ?>
              </div>
              <div style="font-size:0.76rem; color:var(--text-3);"><?= esc($rp['kode_sub_giat']) ?> — <?= esc($rp['nama_sub_giat']) ?></div>
            </td>
            <td><?= tgl_indo($rp['payment_date']) ?></td>
            <td><?= workflow_badge($rp['workflow_status'] ?? 'draft') ?></td>
            <td class="text-center"><strong><?= (int) $rp['total_employees'] ?></strong> org</td>
            <td class="text-right" style="font-weight:700; color:var(--success);"><?= rupiah($rp['total_amount']) ?></td>
            <td class="text-center">
              <a href="<?= site_url('payment/detail/' . $rp['id']) ?>" class="btn btn-sm btn-secondary">
                <i class="bi bi-eye"></i> Detail &amp; Cetak
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/apexcharts.min.js?v=' . APP_VERSION) ?>"></script>
<script>
  (function () {
    function initDashboardCharts() {
      if (typeof ApexCharts === 'undefined') return;

      var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      var labelColor = isDark ? '#A3A4CC' : '#8592A3';
      var borderColor = isDark ? '#444564' : '#ECEEF1';
      var headingColor = isDark ? '#CBCBE2' : '#32475C';

      var monthlyLabels  = <?= json_encode($monthlyLabels) ?>;
      var monthlyAmounts = <?= json_encode($monthlyAmounts) ?>;
      var persenSerap    = <?= json_encode((float) $persenSerap) ?>;
      var pegApbd        = <?= json_encode((int) ($pegawaiApbd ?? 0)) ?>;
      var pegBlud        = <?= json_encode((int) ($pegawaiBlud ?? 0)) ?>;
      var maxMonthly     = Math.max.apply(null, monthlyAmounts.concat([0]));

      // 1. Sneat Bar Chart: Realisasi Gaji Bulanan
      var barEl = document.getElementById('sneatMonthlyBarChart');
      if (barEl) {
        try {
          new ApexCharts(barEl, {
            chart: {
              type: 'bar',
              width: '100%',
              height: 265,
              toolbar: { show: false },
              fontFamily: 'Public Sans, Inter, sans-serif'
            },
            series: [{
              name: 'Realisasi (Juta Rp)',
              data: monthlyAmounts
            }],
            plotOptions: {
              bar: {
                borderRadius: 6,
                columnWidth: '42%'
              }
            },
            colors: ['#696CFF'],
            dataLabels: { enabled: false },
            grid: {
              borderColor: borderColor,
              strokeDashArray: 4,
              padding: { top: -8, bottom: -4 }
            },
            xaxis: {
              categories: monthlyLabels,
              axisBorder: { show: false },
              axisTicks: { show: false },
              labels: { style: { colors: labelColor, fontSize: '12px' } }
            },
            yaxis: {
              min: 0,
              max: maxMonthly <= 0 ? 10 : undefined,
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
        } catch (e) { console.error('BarChart error:', e); }
      }

      // 2. Sneat Radial Gauge: Serapan Pagu RKA
      var radEl = document.getElementById('sneatSerapanRadial');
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
            labels: ['Serapan Pagu'],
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
        } catch (e) { console.error('RadialChart error:', e); }
      }

      // 3. Sneat Sparkline Area: Tren Realisasi Bulanan
      var sparkEl = document.getElementById('sneatSparklineChart');
      if (sparkEl) {
        try {
          new ApexCharts(sparkEl, {
            chart: {
              type: 'line',
              width: 130,
              height: 76,
              sparkline: { enabled: true }
            },
            series: [{ name: 'Realisasi', data: monthlyAmounts }],
            colors: ['#FFAB00'],
            stroke: { width: 3, curve: 'smooth' },
            yaxis: { min: 0, max: maxMonthly <= 0 ? 10 : undefined },
            tooltip: {
              fixed: { enabled: false },
              x: { show: false },
              y: {
                title: { formatter: function () { return ''; } },
                formatter: function (v) { return v.toLocaleString('id-ID') + ' Jt'; }
              }
            }
          }).render();
        } catch (e) { console.error('SparklineChart error:', e); }
      }

      // 4. Sneat Donut Chart: Komposisi APBD vs BLUD
      var donutEl = document.getElementById('sneatSumberDanaDonut');
      if (donutEl) {
        try {
          new ApexCharts(donutEl, {
            chart: {
              type: 'donut',
              width: 120,
              height: 120,
              sparkline: { enabled: true }
            },
            series: (pegApbd + pegBlud > 0) ? [pegApbd, pegBlud] : [1, 0],
            labels: ['APBD', 'BLUD'],
            colors: ['#696CFF', '#03C3EC'],
            plotOptions: {
              pie: {
                donut: {
                  size: '70%',
                  labels: {
                    show: true,
                    total: {
                      show: true,
                      label: 'Pegawai',
                      fontSize: '10px',
                      color: labelColor,
                      formatter: function () { return (pegApbd + pegBlud).toLocaleString('id-ID'); }
                    }
                  }
                }
              }
            }
          }).render();
        } catch (e) { console.error('DonutChart error:', e); }
      }
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initDashboardCharts);
    } else {
      initDashboardCharts();
    }
  })();
</script>
<?= $this->endSection() ?>
