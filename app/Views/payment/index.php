<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Pembayaran Gaji Bulanan</h1>
    <p class="page-desc">Daftar realisasi & status pencairan SP2D gaji PPPK Paruh Waktu Tahun Anggaran <?= (int) $activeYear ?></p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <?php if (! empty($canVerify)): ?>
      <a href="<?= site_url('monitoring') ?>" class="btn btn-secondary"><i class="bi bi-grid-3x3-gap"></i> Matriks Kepatuhan 12 Bulan</a>
    <?php endif; ?>
    <a href="<?= site_url('payment/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Buat Pembayaran Baru
    </a>
  </div>
</div>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon indigo"><i class="bi bi-file-earmark-check"></i></div>
    <div>
      <div class="stat-value"><?= number_format(count($payments), 0, ',', '.') ?></div>
      <div class="stat-label">Daftar SPJ Gaji Sesuai Filter</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon purple"><i class="bi bi-people"></i></div>
    <div>
      <div class="stat-value"><?= number_format((int) $sumEmployees, 0, ',', '.') ?></div>
      <div class="stat-label">Pegawai Dibayarkan</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon emerald"><i class="bi bi-cash-stack"></i></div>
    <div>
      <div class="stat-value nominal" title="<?= rupiah($sumAmount) ?>"><?= rupiah($sumAmount) ?></div>
      <div class="stat-label" title="Akumulasi Gaji Bersih Sesuai Filter">Akumulasi Gaji Bersih</div>
    </div>
  </div>
</div>

<div class="card">
  <form method="get" action="<?= site_url('payment') ?>" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px; align-items:flex-end;">
    <div style="min-width:155px;">
      <label class="form-label">Bulan Gaji</label>
      <select name="month" class="form-select">
        <option value="">-- Semua Bulan --</option>
        <?php for ($m = 1; $m <= 12; $m++): ?>
          <option value="<?= $m ?>" <?= (int) $filterMonth === $m ? 'selected' : '' ?>><?= bulan_indo($m) ?></option>
        <?php endfor; ?>
      </select>
    </div>

    <?php if (! empty($canFilterSkpd)): ?>
    <div style="flex:1; min-width:210px;">
      <label class="form-label">SKPD / Unit Kerja</label>
      <select name="skpd_id" class="form-select">
        <option value="">-- Semua SKPD --</option>
        <?php foreach ($skpdList as $s): ?>
          <option value="<?= (int) $s['id_skpd'] ?>" <?= (int) $filterSkpd === (int) $s['id_skpd'] ? 'selected' : '' ?>>
            <?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <div style="min-width:155px;">
      <label class="form-label">Status Pencairan</label>
      <select name="wf" class="form-select">
        <option value="">-- Semua Status --</option>
        <option value="draft" <?= ($filterWorkflow ?? '') === 'draft' ? 'selected' : '' ?>>Draft SKPD</option>
        <option value="verified" <?= ($filterWorkflow ?? '') === 'verified' ? 'selected' : '' ?>>Terverifikasi SKPD</option>
        <option value="sp2d" <?= ($filterWorkflow ?? '') === 'sp2d' ? 'selected' : '' ?>>SP2D Cair</option>
      </select>
    </div>

    <div style="min-width:150px;">
      <label class="form-label">Sumber Dana</label>
      <select name="sumber_dana" class="form-select">
        <option value="">-- Semua --</option>
        <option value="APBD" <?= ($filterSumberDana ?? '') === 'APBD' ? 'selected' : '' ?>>APBD (Kasda)</option>
        <option value="BLUD" <?= ($filterSumberDana ?? '') === 'BLUD' ? 'selected' : '' ?>>BLUD (RSUD)</option>
      </select>
    </div>

    <div style="flex:1; min-width:200px;">
      <label class="form-label">Cari Sub-Kegiatan / No. SP2D</label>
      <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" placeholder="Sub-kegiatan, penerima, atau No. SP2D...">
    </div>

    <div style="min-width:115px;">
      <label class="form-label">Tampilkan</label>
      <select name="per_page" class="form-select" onchange="this.form.submit()">
        <option value="15" <?= ($perPage ?? 25) === 15 ? 'selected' : '' ?>>15 / hal</option>
        <option value="25" <?= ($perPage ?? 25) === 25 ? 'selected' : '' ?>>25 / hal</option>
        <option value="50" <?= ($perPage ?? 25) === 50 ? 'selected' : '' ?>>50 / hal</option>
        <option value="100" <?= ($perPage ?? 25) === 100 ? 'selected' : '' ?>>100 / hal</option>
      </select>
    </div>

    <div style="display:flex; gap:8px;">
      <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Terapkan</button>
      <?php if ($filterMonth || $filterSkpd || ! empty($filterWorkflow) || ! empty($filterSumberDana) || $search !== ''): ?>
        <a href="<?= site_url('payment') ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:45px;">No</th>
          <th>Periode & Tgl Bayar</th>
          <th>SKPD & RKA Sub-Kegiatan</th>
          <th>Status & SP2D</th>
          <th class="text-center">Pegawai</th>
          <th class="text-right">Total Bersih</th>
          <th class="text-center">Dokumen & Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($payments)): ?>
        <tr>
          <td colspan="7" class="text-center" style="padding:28px; color:var(--text-3);">Belum ada data pembayaran gaji yang sesuai filter.</td>
        </tr>
        <?php else: ?>
          <?php foreach ($payments as $i => $p): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td>
              <span class="badge badge-info"><?= bulan_indo((int) $p['month']) ?> <?= (int) $p['year'] ?></span>
              <div style="font-size:0.76rem; color:var(--text-3); margin-top:4px;">
                <i class="bi bi-calendar3"></i> <?= tgl_indo($p['payment_date']) ?>
              </div>
            </td>
            <td>
              <div style="font-weight:700; font-size:0.83rem;">
                <?= esc($p['nama_skpd']) ?>
                <?php if (($p['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
                  <span class="badge" style="background:#7c3aed15; color:#7c3aed; border:1px solid #7c3aed30; font-size:0.63rem; margin-left:4px;">BLUD</span>
                <?php else: ?>
                  <span class="badge" style="background:#2563eb12; color:#2563eb; border:1px solid #2563eb25; font-size:0.63rem; margin-left:4px;">APBD</span>
                <?php endif; ?>
              </div>
              <div style="font-size:0.77rem; color:var(--text-2);"><?= esc($p['kode_sub_giat']) ?> — <?= esc($p['nama_sub_giat']) ?></div>
            </td>
            <td>
              <?= workflow_badge($p['workflow_status'] ?? 'draft') ?>
              <?php if (! empty($p['no_sp2d'])): ?>
                <div style="font-size:0.73rem; color:var(--text-2); margin-top:3px;">SP2D: <code><?= esc($p['no_sp2d']) ?></code></div>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <span class="badge badge-success"><?= (int) $p['total_employees'] ?> org</span>
            </td>
            <td class="text-right" style="font-weight:800; color:var(--text);"><?= rupiah($p['total_amount']) ?></td>
            <td class="text-center">
              <div style="display:inline-flex; gap:5px; flex-wrap:wrap; justify-content:center;">
                <a href="<?= site_url('payment/detail/' . $p['id']) ?>" class="btn btn-sm btn-primary" title="Lihat Rincian & SP2D">
                  <i class="bi bi-eye"></i> Rincian
                </a>
                <a href="<?= site_url('payment/export-bank/' . $p['id']) ?>" class="btn btn-sm btn-success" title="Unduh File CMS Payroll Bank Kalsel">
                  <i class="bi bi-bank"></i> CMS
                </a>
                <a href="<?= site_url('payment/print-daftar/' . $p['id']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Daftar Gaji">
                  <i class="bi bi-printer"></i>
                </a>
                <a href="<?= site_url('payment/print-rekap/' . $p['id']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Rekap Gaji (Kulit Gaji)">
                  <i class="bi bi-file-earmark-text"></i>
                </a>
                <a href="<?= site_url('payment/print-checklist/' . $p['id']) ?>" target="_blank" class="btn btn-sm btn-secondary" style="color:#059669;" title="Cetak Ceklist Kelengkapan Berkas">
                  <i class="bi bi-check2-square"></i>
                </a>
                <?php if (($p['workflow_status'] ?? 'draft') !== 'sp2d'): ?>
                <form action="<?= site_url('payment/delete/' . $p['id']) ?>" method="post" onsubmit="return confirm('Hapus daftar pembayaran gaji bulan <?= bulan_indo((int) $p['month']) ?> ini?');" style="margin:0;">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if (! empty($pager) && $pager->getPageCount('default') > 0): ?>
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-top:16px; padding-top:12px; border-top:1px solid var(--border);">
    <div style="font-size:0.84rem; color:var(--text-2);">
      Menampilkan <?= count($payments) ?> dari total <strong><?= number_format((int) ($totalPayments ?? count($payments)), 0, ',', '.') ?></strong> berkas pembayaran
      <?php if ($pager->getPageCount('default') > 1): ?>
        <span style="color:var(--text-3); margin-left:6px;">(Halaman <?= $pager->getCurrentPage('default') ?> dari <?= $pager->getPageCount('default') ?>)</span>
      <?php endif; ?>
    </div>
    <div class="pagination-wrapper">
      <?= $pager->links('default', 'default_full') ?>
    </div>
  </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
