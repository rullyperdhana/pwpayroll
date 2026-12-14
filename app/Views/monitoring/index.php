<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $curMonth = (int) date('n');
  $curStat  = $monthStats[$curMonth] ?? ['done' => 0, 'sp2d' => 0, 'pct' => 0, 'amount' => 0];
  $shortMonths = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
?>
<style>
  .matrix-wrap { overflow-x: auto; border: 1px solid var(--border); border-radius: var(--radius-sm); }
  .matrix-table { width: 100%; border-collapse: collapse; font-size: 0.78rem; }
  .matrix-table th, .matrix-table td { border-bottom: 1px solid var(--border); border-right: 1px solid var(--border); padding: 7px 8px; }
  .matrix-table thead th { background: var(--field); font-weight: 700; position: sticky; top: 0; z-index: 2; }
  .matrix-sticky { position: sticky; left: 0; background: var(--surface); z-index: 1; min-width: 260px; max-width: 310px; }
  .matrix-table thead .matrix-sticky { z-index: 3; background: var(--field); }
  .m-cell { text-align: center; min-width: 62px; }
  .m-pill { display: inline-flex; flex-direction: column; align-items: center; justify-content: center; width: 52px; padding: 3px 4px; border-radius: 6px; font-size: 0.69rem; font-weight: 700; text-decoration: none; line-height: 1.2; transition: transform .12s; }
  .m-pill:hover { transform: scale(1.06); }
  .m-sp2d { background: var(--success-bg); color: var(--success); border: 1px solid rgba(16,185,129,.35); }
  .m-proc { background: #E0F2FE; color: #0369A1; border: 1px solid #7DD3FC; }
  .m-draft { background: var(--warning-bg); color: var(--warning); border: 1px solid rgba(245,158,11,.35); }
  .m-empty { color: var(--text-3); opacity: 0.45; font-size: 0.75rem; }
</style>

<div class="page-header">
  <div>
    <h1 class="page-title">Monitoring Kepatuhan Penggajian Bulanan (TA <?= (int) $activeYear ?>)</h1>
    <p class="page-desc">
      Matriks pengawasan realisasi gaji &amp; SP2D pada <strong><?= (int) $totalActiveUnits ?> Satker / Unit Kerja Aktif</strong> dari Januari s.d. Desember <?= (int) $activeYear ?>
    </p>
  </div>
  <div style="display:flex; gap:8px;">
    <?php if ($canAccess('payment')): ?>
    <a href="<?= site_url('payment') ?>" class="btn btn-secondary"><i class="bi bi-cash-stack"></i> Daftar Pembayaran</a>
    <?php endif; ?>
    <?php if ($canAction('create', 'payment')): ?>
    <a href="<?= site_url('payment/create') ?>" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Input Gaji</a>
    <?php endif; ?>
  </div>
</div>

<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
  <div class="stat-card">
    <div class="stat-icon indigo"><i class="bi bi-buildings"></i></div>
    <div>
      <div class="stat-value"><?= (int) $totalActiveUnits ?></div>
      <div class="stat-label">Unit Kerja Penggajian Aktif</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon emerald"><i class="bi bi-check2-all"></i></div>
    <div>
      <div class="stat-value"><?= (int) $curStat['done'] ?> / <?= (int) $totalActiveUnits ?> <span style="font-size:0.85rem; color:var(--text-3);">(<?= $curStat['pct'] ?>%)</span></div>
      <div class="stat-label">Kepatuhan Bulan <?= bulan_indo($curMonth) ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon purple"><i class="bi bi-shield-check"></i></div>
    <div>
      <div class="stat-value"><?= (int) $curStat['sp2d'] ?> Satker</div>
      <div class="stat-label">SP2D Cair Bulan <?= bulan_indo($curMonth) ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon amber"><i class="bi bi-exclamation-octagon"></i></div>
    <div>
      <div class="stat-value"><?= max(0, (int) $totalActiveUnits - (int) $curStat['done']) ?> Satker</div>
      <div class="stat-label">Belum Input Gaji <?= bulan_indo($curMonth) ?></div>
    </div>
  </div>
</div>

<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
    <form method="get" action="<?= site_url('monitoring') ?>" style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end; flex:1;">
      <?php if ($isSuper && ! empty($indukOptions)): ?>
      <div style="min-width:260px; flex:1;">
        <label class="form-label">Filter Hirarki SKPD Induk</label>
        <select name="induk_id" class="form-select">
          <option value="0">-- Seluruh SKPD Induk & Sub-Unit (<?= (int) $totalActiveUnits ?> Unit) --</option>
          <?php foreach ($indukOptions as $opt): ?>
            <option value="<?= (int) $opt['id_skpd'] ?>" <?= (int) $filterInduk === (int) $opt['id_skpd'] ? 'selected' : '' ?>>
              <?= esc($opt['kode_skpd'] . ' — ' . $opt['nama_skpd']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>

      <div style="min-width:220px; flex:1;">
        <label class="form-label">Cari Nama / Kode Unit Kerja</label>
        <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" placeholder="Ketik nama dinas, biro, RSUD, UPTD...">
      </div>

      <div style="min-width:155px;">
        <label class="form-label">Sumber Dana</label>
        <select name="sumber_dana" class="form-select">
          <option value="">-- Semua --</option>
          <option value="APBD" <?= ($filterSumberDana ?? '') === 'APBD' ? 'selected' : '' ?>>APBD (Kasda)</option>
          <option value="BLUD" <?= ($filterSumberDana ?? '') === 'BLUD' ? 'selected' : '' ?>>BLUD (RSUD)</option>
        </select>
      </div>

      <div style="min-width:120px;">
        <label class="form-label">Tampilkan</label>
        <select name="per_page" class="form-select" onchange="this.form.submit()">
          <option value="10" <?= ($perPage ?? 20) === 10 ? 'selected' : '' ?>>10 / hal</option>
          <option value="20" <?= ($perPage ?? 20) === 20 ? 'selected' : '' ?>>20 / hal</option>
          <option value="25" <?= ($perPage ?? 20) === 25 ? 'selected' : '' ?>>25 / hal</option>
          <option value="50" <?= ($perPage ?? 20) === 50 ? 'selected' : '' ?>>50 / hal</option>
          <option value="100" <?= ($perPage ?? 20) === 100 ? 'selected' : '' ?>>100 / hal</option>
        </select>
      </div>

      <div style="display:flex; gap:8px;">
        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Terapkan</button>
        <?php if ($search !== '' || $filterInduk > 0 || ! empty($filterSumberDana) || (isset($perPage) && (int) $perPage !== 20)): ?>
          <a href="<?= site_url('monitoring') ?>" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
      </div>
    </form>

    <div style="display:flex; gap:10px; align-items:center; font-size:0.76rem; flex-wrap:wrap;">
      <span class="m-pill m-sp2d" style="width:auto; padding:3px 8px;">SP2D Cair</span>
      <span class="m-pill m-proc" style="width:auto; padding:3px 8px;">Terverifikasi SKPD</span>
      <span class="m-pill m-draft" style="width:auto; padding:3px 8px;">Draft SKPD</span>
      <span style="color:var(--text-3);">— Belum Input</span>
    </div>
  </div>

  <?php
    $currentPage = ! empty($pager) ? (int) $pager->getCurrentPage('default') : 1;
    $perPageVal  = ! empty($pager) ? (int) $pager->getPerPage('default') : (int) ($perPage ?? 20);
    $totalItems  = (int) ($totalActiveUnits ?? 0);
    $countList   = count($units ?? []);
    $startNo     = $countList > 0 ? (($currentPage - 1) * $perPageVal) + 1 : 0;
    $endNo       = $countList > 0 ? min($startNo + $countList - 1, $totalItems) : 0;
  ?>

  <div class="matrix-wrap" style="max-height:640px;">
    <table class="matrix-table">
      <thead>
        <tr>
          <th style="width:38px; text-align:center;">No</th>
          <th class="matrix-sticky">Satuan Kerja / Unit Penggajian</th>
          <th class="text-center" style="width:65px;">Pegawai Aktif</th>
          <?php for ($m = 1; $m <= 12; $m++): ?>
          <th class="m-cell">
            <div><?= $shortMonths[$m] ?></div>
            <div style="font-size:0.68rem; font-weight:600; color:var(--accent);"><?= $monthStats[$m]['pct'] ?>%</div>
          </th>
          <?php endfor; ?>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($units)): ?>
        <tr>
          <td colspan="15" class="text-center" style="padding:28px; color:var(--text-3);">Tidak ada unit kerja yang cocok dengan pencarian.</td>
        </tr>
        <?php else: ?>
          <?php $no = $startNo; foreach ($units as $u):
            $pegAktif = (int) $u['pegawai_aktif'];
          ?>
          <tr>
            <td class="text-center" style="font-size:0.74rem; color:var(--text-3); font-weight:700;"><?= $no++ ?></td>
            <td class="matrix-sticky" style="<?= ! empty($u['is_sub']) ? 'padding-left:20px;' : 'font-weight:700;' ?>">
              <div style="font-weight:<?= ! empty($u['is_sub']) ? '600' : '700' ?>; line-height:1.25;">
                <?= ! empty($u['is_sub']) ? '↳ ' : '' ?><?= esc($u['nama_skpd']) ?>
                <?php if (($u['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
                  <span class="badge" style="background:#7c3aed15; color:#7c3aed; border:1px solid #7c3aed30; font-size:0.62rem; margin-left:3px;">BLUD</span>
                <?php else: ?>
                  <span class="badge" style="background:#2563eb12; color:#2563eb; border:1px solid #2563eb25; font-size:0.62rem; margin-left:3px;">APBD</span>
                <?php endif; ?>
              </div>
              <div style="font-size:0.69rem; color:var(--text-3); font-family:monospace;"><?= esc($u['kode_skpd']) ?></div>
            </td>
            <td class="text-center" style="font-weight:700;"><?= number_format($pegAktif, 0, ',', '.') ?></td>

            <?php for ($m = 1; $m <= 12; $m++):
              $cell = $u['months'][$m] ?? null;
            ?>
            <td class="m-cell">
              <?php if (! $cell): ?>
                <span class="m-empty">&mdash;</span>
              <?php else:
                $st  = $cell['status'];
                $cls = $st === 'sp2d' ? 'm-sp2d' : (in_array($st, ['verified', 'spm'], true) ? 'm-proc' : 'm-draft');
                $lbl = $st === 'sp2d' ? 'SP2D' : (in_array($st, ['verified', 'spm'], true) ? 'VERIF' : 'DRAFT');
                $href = $cell['tx_count'] === 1
                    ? site_url('payment/detail/' . $cell['payment_id'])
                    : site_url('payment?skpd_id=' . $u['id_skpd'] . '&month=' . $m);
              ?>
                <a href="<?= $href ?>" class="m-pill <?= $cls ?>"
                   title="<?= esc($u['nama_skpd']) ?> — <?= bulan_indo($m) ?>: <?= (int) $cell['paid_emp'] ?>/<?= $pegAktif ?> peg (<?= rupiah($cell['amount']) ?>)">
                  <span><?= $lbl ?></span>
                  <span style="font-weight:500; font-size:0.64rem;"><?= (int) $cell['paid_emp'] ?> org</span>
                </a>
              <?php endif; ?>
            </td>
            <?php endfor; ?>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-top:16px; padding-top:12px; border-top:1px solid var(--border);">
    <div style="font-size:0.84rem; color:var(--text-2);">
      <?php if ($countList > 0): ?>
        Menampilkan <strong><?= $startNo ?></strong> s/d <strong><?= $endNo ?></strong> dari total <strong><?= number_format($totalItems, 0, ',', '.') ?></strong> Satker / Unit Kerja Aktif
      <?php else: ?>
        Menampilkan <strong>0</strong> unit kerja dari total <strong><?= number_format($totalItems, 0, ',', '.') ?></strong> unit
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

