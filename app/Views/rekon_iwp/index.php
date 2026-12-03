<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $activeUmr = \App\Libraries\TaxCalculator::getActiveUmr();
  $activeCap = \App\Libraries\TaxCalculator::getActiveBpjsCap();
  $srcLabels = [
      'all'     => 'Semua Jenis (Gaji Bulanan & Gaji Susulan)',
      'payment' => 'Gaji Bulanan (Rutin)',
      'susulan' => 'Gaji Susulan / Rapel',
  ];
  $curSrcLabel = $srcLabels[$filter['source'] ?? 'all'] ?? $srcLabels['all'];
?>

<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-shield-check" style="color:var(--accent);"></i> Laporan &amp; Rekonsiliasi IWP BPJS Kesehatan</h1>
    <p class="page-desc">
      Rekonsiliasi iuran BPJS Kesehatan (<strong>IWP 1% Pegawai</strong> + <strong>BPJS 4% Pemda = 4 &times; IWP 1%</strong> = Total 5%) dipisah per bulan pembayaran dan jenis gaji.
    </p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <a href="<?= site_url('rekon-iwp/print?' . http_build_query($filter)) ?>" target="_blank" class="btn btn-secondary">
      <i class="bi bi-printer"></i> Cetak Rekon (A4 Landscape)
    </a>
    <a href="<?= site_url('rekon-iwp/export?' . http_build_query(array_merge($filter, ['export_mode' => 'skpd']))) ?>" class="btn btn-primary">
      <i class="bi bi-file-earmark-spreadsheet"></i> CSV per SKPD
    </a>
    <a href="<?= site_url('rekon-iwp/export?' . http_build_query(array_merge($filter, ['export_mode' => 'jabatan']))) ?>" class="btn btn-outline-primary">
      <i class="bi bi-diagram-3"></i> CSV per Jabatan
    </a>
  </div>
</div>

<!-- Info Regulasi & Referensi UMR Aktif -->
<div class="alert alert-info" style="margin-bottom:18px; align-items:flex-start;">
  <i class="bi bi-info-circle-fill" style="font-size:1.05rem; margin-top:2px;"></i>
  <div style="font-size:0.83rem; line-height:1.5;">
    <strong>Acuan Perhitungan Aktif:</strong>
    UMR Acuan BPJS <strong>Rp <?= number_format($activeUmr, 0, ',', '.') ?></strong> (IWP 1% Min <strong>Rp <?= number_format(round($activeUmr * 0.01), 0, ',', '.') ?></strong>), Plafon Maksimal <strong>Rp <?= number_format($activeCap, 0, ',', '.') ?></strong>, dan Kontribusi <strong>4% Pemda = 4 &times; pembayaran IWP 1%</strong> (Perpres 75/2019 &amp; 64/2020).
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
</div>

<script>
function switchTab(tab) {
  var tabs = ['periode', 'skpd', 'jabatan'];
  var cap  = { periode: 'Periode', skpd: 'Skpd', jabatan: 'Jabatan' };
  tabs.forEach(function (t) {
    var content = document.getElementById('tabContent' + cap[t]);
    var btn     = document.getElementById('btnTab' + cap[t]);
    var active  = (t === tab);
    if (content) content.style.display = active ? 'block' : 'none';
    if (btn) btn.className = active ? 'btn btn-sm btn-primary' : 'btn btn-sm btn-secondary';
  });
}
</script>
<?= $this->endSection() ?>
