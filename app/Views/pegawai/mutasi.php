<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Riwayat Mutasi & Monitoring BUP Pegawai</h1>
    <p class="page-desc">Pencatatan perpindahan antar-SKPD, perubahan status keaktifan, serta peringatan dini Batas Usia Pensiun (BUP) TA <?= (int) $activeYear ?></p>
  </div>
  <a href="<?= site_url('pegawai') ?>" class="btn btn-secondary"><i class="bi bi-people"></i> Kembali ke Master Pegawai</a>
</div>

<?php if (! empty($bupWarnings)): ?>
<div class="card" style="border-left:4px solid var(--warning);">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:12px;">
    <div>
      <h3 style="font-size:1rem; font-weight:700; color:var(--warning);">
        <i class="bi bi-exclamation-triangle-fill"></i> Peringatan Dini Batas Usia Pensiun (BUP) — Tahun <?= (int) $activeYear ?> (<?= count($bupWarnings) ?> Pegawai Aktif)
      </h3>
      <div style="font-size:0.79rem; color:var(--text-3);">
        Pegawai berikut mencapai usia BUP pada atau sebelum TA <?= (int) $activeYear ?> namun masih berstatus <strong>Aktif</strong>. Pastikan penghentian gaji dilakukan tepat bulan BUP agar terhindar dari TGR.
      </div>
    </div>
  </div>

  <div class="table-responsive" style="max-height:290px; overflow-y:auto;">
    <table class="table">
      <thead>
        <tr>
          <th>Nama & NIP</th>
          <th>SKPD / Unit Kerja</th>
          <th>Tgl Lahir</th>
          <th class="text-center">Usia BUP</th>
          <th>Tanggal Jatuh BUP</th>
          <th class="text-right">Gaji Pokok</th>
          <th class="text-center">Tindak Lanjut</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($bupWarnings as $bw): ?>
        <tr>
          <td>
            <div style="font-weight:700;"><?= esc($bw['nama']) ?></div>
            <div style="font-size:0.76rem; color:var(--text-3);">NIP: <code><?= esc($bw['nip']) ?></code></div>
          </td>
          <td style="font-size:0.82rem; font-weight:600;"><?= esc($bw['nama_skpd']) ?></td>
          <td><?= tgl_indo($bw['tgl_lahir']) ?></td>
          <td class="text-center"><span class="badge badge-warning"><?= (int) $bw['bup_age'] ?> Thn</span></td>
          <td style="font-weight:700; color:var(--error);"><?= tgl_indo($bw['tgl_bup']) ?></td>
          <td class="text-right"><?= rupiah($bw['gapok']) ?></td>
          <td class="text-center">
            <a href="<?= site_url('pegawai?q=' . urlencode($bw['nip'])) ?>" class="btn btn-sm btn-secondary">
              Proses Status BUP
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
    <h3 style="font-size:1rem; font-weight:700; margin:0;"><i class="bi bi-clock-history"></i> Log Riwayat Mutasi & Perubahan Status Pegawai</h3>
    <form method="get" action="<?= site_url('mutasi') ?>" style="display:flex; gap:8px;">
      <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" style="width:250px;" placeholder="Cari nama, NIP, atau No. SK...">
      <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:48px;">No</th>
          <th>Tanggal Efektif</th>
          <th>Pegawai & NIP</th>
          <th>Jenis Perubahan</th>
          <th>SKPD Asal &rarr; Tujuan</th>
          <th>Perubahan Status</th>
          <th>Nomor SK & Catatan</th>
          <th>Petugas</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($list)): ?>
        <tr>
          <td colspan="8" class="text-center" style="padding:28px; color:var(--text-3);">Belum ada riwayat mutasi atau perubahan status keaktifan pegawai.</td>
        </tr>
        <?php else: ?>
          <?php foreach ($list as $i => $row): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td style="font-weight:600;"><?= tgl_indo($row['tgl_efektif']) ?></td>
            <td>
              <div style="font-weight:700;"><?= esc($row['nama_pegawai']) ?></div>
              <div style="font-size:0.76rem; color:var(--text-3);"><code><?= esc($row['nip']) ?></code></div>
            </td>
            <td>
              <span class="badge <?= $row['jenis_perubahan'] === 'Mutasi SKPD' ? 'badge-info' : 'badge-warning' ?>">
                <?= esc($row['jenis_perubahan']) ?>
              </span>
            </td>
            <td style="font-size:0.8rem;">
              <?php if ((int) $row['dari_skpd_id'] !== (int) $row['ke_skpd_id']): ?>
                <div><?= esc($row['nama_skpd_asal'] ?: '-') ?></div>
                <div style="color:var(--accent); font-weight:700;">&rarr; <?= esc($row['nama_skpd_tujuan'] ?: '-') ?></div>
              <?php else: ?>
                <span><?= esc($row['nama_skpd_asal'] ?: '-') ?></span>
              <?php endif; ?>
            </td>
            <td>
              <span class="badge badge-info"><?= esc($row['status_sebelum']) ?></span>
              &rarr;
              <span class="badge <?= $row['status_sesudah'] === 'Aktif' ? 'badge-success' : 'badge-danger' ?>"><?= esc($row['status_sesudah']) ?></span>
            </td>
            <td style="font-size:0.8rem;">
              <?php if (! empty($row['no_sk'])): ?>
                <div><strong>SK:</strong> <?= esc($row['no_sk']) ?></div>
              <?php endif; ?>
              <div style="color:var(--text-3);"><?= esc($row['keterangan'] ?: '-') ?></div>
            </td>
            <td style="font-size:0.78rem; color:var(--text-3);">
              <?= esc($row['dibuat_oleh'] ?: '-') ?>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

