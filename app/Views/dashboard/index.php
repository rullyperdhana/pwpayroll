<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Dashboard Eksekutif</h1>
    <p class="page-desc">Ringkasan penggajian PPPK Paruh Waktu Pemerintah Provinsi Kalimantan Selatan — Tahun Anggaran <?= (int) $activeYear ?></p>
  </div>
  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <?php if (! empty($canVerify)): ?>
      <a href="<?= site_url('monitoring') ?>" class="btn btn-secondary"><i class="bi bi-calendar2-check"></i> Matriks Kepatuhan</a>
    <?php endif; ?>
    <a href="<?= site_url('pegawai') ?>" class="btn btn-secondary"><i class="bi bi-people"></i> Data Pegawai</a>
    <a href="<?= site_url('payment/create') ?>" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Buat Pembayaran Gaji</a>
  </div>
</div>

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
  <a href="<?= site_url('mutasi') ?>" class="btn btn-sm btn-secondary">Lihat Daftar BUP</a>
</div>
<?php endif; ?>

<?php
  $totalAllReal = $totalRealisasi + ($totalGaji13 ?? 0) + ($totalThr ?? 0);
  $persenSerap  = $totalPagu > 0 ? min(100, round(($totalAllReal / $totalPagu) * 100, 2)) : 0;
  $maxMonthVal  = 1.0;
  foreach ($monthlyMap as $mm) {
      if ((float) $mm['amount'] > $maxMonthVal) {
          $maxMonthVal = (float) $mm['amount'];
      }
  }
?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon indigo"><i class="bi bi-people-fill"></i></div>
    <div>
      <div class="stat-value"><?= number_format($totalPegawai, 0, ',', '.') ?></div>
      <div class="stat-label" title="Pegawai Aktif <?= $isSuper ? '(' . number_format($totalSkpd, 0, ',', '.') . ' Unit)' : ($isKoordinator ? '(' . $totalSkpd . ' Unit)' : 'SKPD Anda') ?>">
        Pegawai Aktif &bull; <span style="color:#2563eb; font-weight:700;">APBD: <?= number_format((int) ($pegawaiApbd ?? 0), 0, ',', '.') ?></span> | <span style="color:#7c3aed; font-weight:700;">BLUD: <?= number_format((int) ($pegawaiBlud ?? 0), 0, ',', '.') ?></span>
      </div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon emerald"><i class="bi bi-cash-coin"></i></div>
    <div>
      <div class="stat-value nominal" title="<?= rupiah($totalRealisasi) ?>"><?= rupiah($totalRealisasi) ?></div>
      <div class="stat-label" title="APBD: <?= rupiah($realisasiApbd ?? 0) ?> | BLUD: <?= rupiah($realisasiBlud ?? 0) ?>">
        Gaji Bulanan (<?= (int) ($sp2dTransaksi ?? 0) ?>/<?= (int) $totalTransaksi ?> SP2D Cair)
      </div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon amber"><i class="bi bi-pie-chart-fill"></i></div>
    <div>
      <div class="stat-value nominal" title="<?= rupiah($totalPagu) ?>"><?= rupiah($totalPagu) ?></div>
      <div class="stat-label" title="Pagu RKA TA <?= (int) $activeYear ?> (Serapan <?= $persenSerap ?>%)">
        Pagu RKA TA <?= (int) $activeYear ?> (Serapan <?= $persenSerap ?>%)
      </div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon purple"><i class="bi bi-stars"></i></div>
    <div>
      <div class="stat-value nominal" title="Total: <?= rupiah(($totalThr ?? 0) + ($totalGaji13 ?? 0)) ?> (THR: <?= rupiah($totalThr ?? 0) ?> + Gaji 13: <?= rupiah($totalGaji13 ?? 0) ?>)"><?= rupiah(($totalThr ?? 0) + ($totalGaji13 ?? 0)) ?></div>
      <div class="stat-label" title="THR: <?= rupiah($totalThr ?? 0) ?> | Gaji-13: <?= rupiah($totalGaji13 ?? 0) ?>">
        Akumulasi THR &amp; Gaji-13
      </div>
    </div>
  </div>
</div>

<div class="grid-2" style="align-items:start;">
  <!-- Grafik Realisasi Bulanan -->
  <div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
      <div>
        <h3 style="font-size:1rem; font-weight:700;">Tren Realisasi Gaji Bulanan (TA <?= (int) $activeYear ?>)</h3>
        <div style="font-size:0.78rem; color:var(--text-3);">Rekapitulasi pencairan gaji PPPK-PW per bulan</div>
      </div>
      <a href="<?= site_url('payment') ?>" class="btn btn-sm btn-secondary">Lihat Semua</a>
    </div>

    <div style="display:flex; flex-direction:column; gap:10px;">
      <?php for ($m = 1; $m <= 12; $m++):
        $row = $monthlyMap[$m] ?? null;
        $amt = (float) ($row['amount'] ?? 0);
        $emp = (int) ($row['employees'] ?? 0);
        $tx  = (int) ($row['tx_count'] ?? 0);
        $pct = $amt > 0 ? max(4, round(($amt / $maxMonthVal) * 100)) : 0;
      ?>
      <div>
        <div style="display:flex; justify-content:space-between; font-size:0.8rem; margin-bottom:3px;">
          <span style="font-weight:600; color:var(--text-2);"><?= bulan_indo($m) ?></span>
          <span>
            <?php if ($amt > 0): ?>
              <strong><?= rupiah($amt) ?></strong>
              <span style="color:var(--text-3); font-size:0.75rem;">(<?= number_format($emp, 0, ',', '.') ?> peg · <?= $tx ?> RKA)</span>
            <?php else: ?>
              <span style="color:var(--text-3);">Belum ada realisasi</span>
            <?php endif; ?>
          </span>
        </div>
        <div style="height:8px; background:var(--field); border-radius:99px; overflow:hidden; border:1px solid var(--border);">
          <div style="height:100%; width:<?= $pct ?>%; background:linear-gradient(90deg, #4F46E5, #8B5CF6); border-radius:99px;"></div>
        </div>
      </div>
      <?php endfor; ?>
    </div>
  </div>

  <!-- Kolom Kanan: Top SKPD + Pintasan Modul Cepat -->
  <div>
    <?php if ($isSuper && ! empty($topSkpd)): ?>
    <div class="card">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
        <div>
          <h3 style="font-size:1rem; font-weight:700;">Unit Kerja dengan Pegawai PPPK-PW Terbanyak</h3>
          <div style="font-size:0.78rem; color:var(--text-3);">6 instansi terbesar berdasarkan jumlah personel aktif</div>
        </div>
        <a href="<?= site_url('skpd') ?>" class="btn btn-sm btn-secondary">Master SKPD</a>
      </div>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>SKPD / Instansi</th>
              <th class="text-right">Pegawai</th>
              <th class="text-right">Estimasi Gapok/Bln</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($topSkpd as $ts): ?>
            <tr>
              <td style="font-weight:600; font-size:0.81rem;">
                <?= esc($ts['nama_skpd']) ?>
                <?php if (($ts['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
                  <span class="badge" style="background:#7c3aed15; color:#7c3aed; border:1px solid #7c3aed30; font-size:0.63rem; margin-left:4px;">BLUD</span>
                <?php else: ?>
                  <span class="badge" style="background:#2563eb12; color:#2563eb; border:1px solid #2563eb25; font-size:0.63rem; margin-left:4px;">APBD</span>
                <?php endif; ?>
              </td>
              <td class="text-right"><span class="badge badge-info"><?= number_format((int) $ts['jumlah_pegawai'], 0, ',', '.') ?> org</span></td>
              <td class="text-right" style="font-weight:600;"><?= rupiah($ts['estimasi_gapok']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>

    <div class="card">
      <h3 style="font-size:1rem; font-weight:700; margin-bottom:10px;">Pintasan Modul Cepat</h3>
      <div class="grid-2" style="gap:10px;">
        <a href="<?= site_url('payment/create') ?>" class="btn btn-secondary" style="justify-content:flex-start; padding:12px;">
          <i class="bi bi-cash-stack" style="color:var(--accent); font-size:1.1rem;"></i> Input Gaji Bulanan
        </a>
        <a href="<?= site_url('thr') ?>" class="btn btn-secondary" style="justify-content:flex-start; padding:12px;">
          <i class="bi bi-stars" style="color:var(--warning); font-size:1.1rem;"></i> Proses THR Keagamaan
        </a>
        <a href="<?= site_url('gaji13') ?>" class="btn btn-secondary" style="justify-content:flex-start; padding:12px;">
          <i class="bi bi-gift" style="color:var(--purple); font-size:1.1rem;"></i> Proses Gaji Ke-13
        </a>
        <a href="<?= site_url('mutasi') ?>" class="btn btn-secondary" style="justify-content:flex-start; padding:12px;">
          <i class="bi bi-arrow-left-right" style="color:var(--success); font-size:1.1rem;"></i> Mutasi &amp; Cek BUP
        </a>
      </div>
      <?php if (($missingRekCount ?? 0) > 0): ?>
      <div style="margin-top:12px; padding:10px 12px; background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); font-size:0.79rem; display:flex; justify-content:space-between; align-items:center; gap:8px;">
        <span><i class="bi bi-bank" style="color:var(--accent);"></i> <strong><?= number_format((int) $missingRekCount, 0, ',', '.') ?> pegawai</strong> belum dilengkapi No. Rekening Bank Kalsel</span>
        <a href="<?= site_url('pegawai') ?>" style="font-weight:700;">Lengkapi &rarr;</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Daftar Pembayaran Terbaru -->
<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
    <div>
      <h3 style="font-size:1rem; font-weight:700;">Transaksi Pembayaran Gaji Terbaru (TA <?= (int) $activeYear ?>)</h3>
      <div style="font-size:0.78rem; color:var(--text-3);">10 daftar pembayaran gaji terakhir yang tercatat di sistem</div>
    </div>
    <a href="<?= site_url('payment') ?>" class="btn btn-sm btn-secondary">Semua Pembayaran</a>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>Periode</th>
          <th>SKPD & Sub-Kegiatan</th>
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
                  <span class="badge" style="background:#7c3aed15; color:#7c3aed; border:1px solid #7c3aed30; font-size:0.63rem; margin-left:4px;">BLUD</span>
                <?php else: ?>
                  <span class="badge" style="background:#2563eb12; color:#2563eb; border:1px solid #2563eb25; font-size:0.63rem; margin-left:4px;">APBD</span>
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
                <i class="bi bi-eye"></i> Detail & Cetak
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
