<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $wf = $header['workflow_status'] ?? 'draft';
  $missingRekCount = 0;
  foreach ($details as $dt) {
      if (empty($dt['no_rekening'])) {
          $missingRekCount++;
      }
  }
?>
<div class="page-header">
  <div>
    <h1 class="page-title">
      Rincian THR Keagamaan — TA <?= (int) $header['year'] ?>
      <span style="margin-left:8px; vertical-align:middle;"><?= workflow_badge($wf) ?></span>
    </h1>
    <p class="page-desc"><?= esc($header['nama_skpd']) ?> · <?= esc($header['kode_sub_giat']) ?> — <?= esc($header['nama_sub_giat']) ?></p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <a href="<?= site_url('thr') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    <?php if ($canAction('export', 'thr')): ?>
    <a href="<?= site_url('thr/print-daftar/' . $header['id']) ?>" target="_blank" class="btn btn-primary">
      <i class="bi bi-printer"></i> Cetak Daftar THR
    </a>
    <a href="<?= site_url('thr/print-rekap/' . $header['id']) ?>" target="_blank" class="btn btn-primary" style="background:#0284C7; border-color:#0284C7;">
      <i class="bi bi-file-earmark-text"></i> Cetak Rekap (Kulit Gaji)
    </a>
    <a href="<?= site_url('thr/print-checklist/' . $header['id']) ?>" target="_blank" class="btn btn-secondary" style="background:#059669; color:#fff; border-color:#059669;" title="Cetak Lembar Ceklist Kelengkapan Berkas Usulan THR">
      <i class="bi bi-check2-square"></i> Cetak Ceklist Berkas
    </a>
    <a href="<?= site_url('thr/export-bank/' . $header['id']) ?>" class="btn btn-success">
      <i class="bi bi-bank"></i> Export CMS Bank Kalsel
    </a>
    <?php endif; ?>
  </div>
</div>

<?php if ($missingRekCount > 0): ?>
<div class="alert alert-warning">
  <i class="bi bi-exclamation-triangle-fill"></i>
  <span>Terdapat <strong><?= $missingRekCount ?> pegawai</strong> dalam daftar ini yang belum memiliki Nomor Rekening Bank Kalsel pada Master Pegawai.</span>
</div>
<?php endif; ?>

<div class="card">
  <div class="grid-3">
    <div>
      <div style="font-size:0.75rem; color:var(--text-3); font-weight:700; text-transform:uppercase;">SKPD, Sumber Dana &amp; PPTK</div>
      <div style="font-weight:700; margin-top:3px;">
        <?= esc($header['nama_skpd']) ?>
        <?php $sdHdr = $header['sumber_dana'] ?? 'APBD'; ?>
        <span class="badge <?= $sdHdr === 'BLUD' ? 'badge-warning' : 'badge-info' ?>" style="font-size:0.68rem; margin-left:4px;"><?= esc($sdHdr) ?></span>
      </div>
      <div style="font-size:0.83rem; color:var(--text-2);">PPTK: <?= esc($header['nama_pptk'] ?: '-') ?></div>
    </div>
    <div>
      <div style="font-size:0.75rem; color:var(--text-3); font-weight:700; text-transform:uppercase;">Metode & Tanggal Bayar</div>
      <div style="font-weight:700; margin-top:3px;">
        <?= $header['jenis_perhitungan'] === 'fix' ? 'Nominal Fix (' . rupiah($header['nilai_fix']) . ')' : 'Proporsional Masa Kerja' ?>
      </div>
      <div style="font-size:0.83rem; color:var(--text-2);">Tanggal: <?= tgl_indo($header['payment_date']) ?></div>
    </div>
    <div style="background:var(--accent-soft); padding:12px 16px; border-radius:var(--radius-sm);">
      <div style="font-size:0.75rem; color:var(--accent); font-weight:700;">TOTAL THR KEAGAMAAN (<?= (int) $header['total_employees'] ?> ORANG)</div>
      <div style="font-size:1.35rem; font-weight:800; color:var(--accent);"><?= rupiah($header['total_amount']) ?></div>
    </div>
  </div>
</div>

<div class="card" style="border-left: 4px solid <?= ($isAdminBpkad ? 'var(--accent)' : 'var(--primary)') ?>;">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:12px;">
    <div>
      <h3 style="font-size:0.98rem; font-weight:800; margin:0;">
        <?php if ($isAdminBpkad): ?>
          <i class="bi bi-bank" style="color:var(--accent);"></i> Pengesahan SP2D THR Keagamaan (Wewenang Admin BPKAD)
        <?php else: ?>
          <i class="bi bi-shield-check" style="color:var(--primary);"></i> Verifikasi Kebenaran Daftar THR (Wewenang SKPD)
        <?php endif; ?>
      </h3>
      <p style="font-size:0.8rem; color:var(--text-3); margin-top:2px; margin-bottom:0;">
        <?php if ($isAdminBpkad): ?>
          Admin BPKAD berwenang meneliti berkas pengajuan THR dari SKPD dan mencatat Nomor serta Tanggal SP2D.
        <?php else: ?>
          Pihak SKPD bertanggung jawab memverifikasi kebenaran nominal THR. Data SP2D akan dicatat oleh BPKAD.
        <?php endif; ?>
      </p>
    </div>
    <span style="font-size:0.75rem; color:var(--text-3);">Status: <?= workflow_badge($wf) ?></span>
  </div>

  <?php $canWfThr = $isAdminBpkad ? $canAction('verify', 'thr') : ($canAction('verify', 'thr') || $canAction('create', 'thr')); ?>
  <form action="<?= site_url('thr/workflow/' . $header['id']) ?>" method="post">
    <?= csrf_field() ?>

    <?php if ($isAdminBpkad): ?>
      <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
        <div style="min-width:220px;">
          <label class="form-label">Status Pencairan (BPKAD)</label>
          <select name="workflow_status" class="form-select">
            <option value="draft" <?= $wf === 'draft' ? 'selected' : '' ?>>1. Draft SKPD (Kembalikan)</option>
            <option value="verified" <?= $wf === 'verified' ? 'selected' : '' ?>>2. Terverifikasi Benar oleh SKPD</option>
            <option value="sp2d" <?= $wf === 'sp2d' ? 'selected' : '' ?>>3. SP2D Terbit / Cair (Selesai)</option>
          </select>
        </div>
        <div style="flex:1; min-width:200px;">
          <label class="form-label">Nomor SP2D BPKAD <span style="color:var(--error);">*</span></label>
          <input type="text" name="no_sp2d" class="form-control" value="<?= esc($header['no_sp2d'] ?? '') ?>" placeholder="Nomor SP2D BPKAD">
        </div>
        <div style="width:170px;">
          <label class="form-label">Tanggal SP2D</label>
          <input type="date" name="tgl_sp2d" class="form-control" value="<?= esc($header['tgl_sp2d'] ?? '') ?>">
        </div>
        <?php if ($canWfThr): ?>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan SP2D</button>
        <?php endif; ?>
      </div>

    <?php else: ?>
      <div style="display:flex; gap:16px; flex-wrap:wrap; align-items:flex-start;">
        <div style="min-width:260px;">
          <label class="form-label">Verifikasi Internal SKPD</label>
          <?php if ($wf === 'sp2d'): ?>
            <div style="background:var(--field); border:1px solid var(--border); padding:9px 12px; border-radius:var(--radius-sm); font-size:0.88rem; font-weight:700; color:var(--success);">
              <i class="bi bi-lock-fill"></i> SP2D Telah Terbit / Cair
            </div>
            <input type="hidden" name="workflow_status" value="sp2d">
          <?php elseif (in_array($wf, ['verified', 'spm'], true)): ?>
            <div style="background:#EFF6FF; border:1px solid #BFDBFE; padding:9px 12px; border-radius:var(--radius-sm); font-size:0.85rem; font-weight:700; color:#1E40AF;">
              <i class="bi bi-shield-lock-fill"></i> Terverifikasi SKPD (Terkunci)
            </div>
            <div style="font-size:0.72rem; color:var(--text-3); margin-top:4px;">
              Hanya <strong>Admin / Superadmin</strong> yang dapat membuka kembali status ke Draft.
            </div>
            <input type="hidden" name="workflow_status" value="verified">
          <?php else: ?>
            <select name="workflow_status" class="form-select">
              <option value="draft" <?= $wf === 'draft' ? 'selected' : '' ?>>Draft Internal (Masih Perlu Koreksi)</option>
              <option value="verified">Terverifikasi Benar (Selesai SKPD - Siap Diajukan)</option>
            </select>
          <?php endif; ?>
        </div>

        <div style="flex:1; min-width:260px;">
          <label class="form-label">Data SP2D BPKAD</label>
          <div style="background:var(--field); border:1px solid var(--border); padding:9px 12px; border-radius:var(--radius-sm); font-size:0.83rem;">
            <?php if (! empty($header['no_sp2d'])): ?>
              <div style="font-weight:700; color:var(--success);">
                <i class="bi bi-check-circle-fill"></i> No. SP2D: <?= esc($header['no_sp2d']) ?>
              </div>
              <div style="font-size:0.75rem; color:var(--text-3); margin-top:2px;">
                Tanggal: <?= tgl_indo($header['tgl_sp2d']) ?> (Diterbitkan oleh Admin BPKAD)
              </div>
            <?php else: ?>
              <div style="color:var(--text-3); font-style:italic;">
                <i class="bi bi-hourglass-split"></i> Belum Diterbitkan BPKAD
              </div>
              <div style="font-size:0.72rem; color:var(--text-3); margin-top:2px;">
                Nomor &amp; tanggal SP2D akan dicatat oleh BPKAD setelah verifikasi.
              </div>
            <?php endif; ?>
          </div>
        </div>

        <?php if ($canWfThr && ! in_array($wf, ['verified', 'spm', 'sp2d'], true)): ?>
        <div style="align-self:flex-end;">
          <button type="submit" class="btn btn-success">
            <i class="bi bi-check2-circle"></i> Verifikasi Daftar (Sudah Benar)
          </button>
        </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

  </form>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:45px;">No</th>
          <th>Nama Pegawai & NIP</th>
          <th>Rekening Bank</th>
          <th>Jabatan / Gol</th>
          <th class="text-right">Gapok Acuan</th>
          <th class="text-center">Bulan Kerja</th>
          <th class="text-right">THR Bruto</th>
          <th class="text-right">Pajak</th>
          <th class="text-right">Bersih Diterima</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($details as $i => $d): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td>
            <div style="font-weight:700;">
              <?= esc($d['nama']) ?>
              <?php $sdEmp = $d['sumber_dana'] ?? ($header['sumber_dana'] ?? 'APBD'); ?>
              <span class="badge <?= $sdEmp === 'BLUD' ? 'badge-warning' : 'badge-info' ?>" style="font-size:0.62rem; padding:1px 5px; margin-left:4px;"><?= esc($sdEmp) ?></span>
            </div>
            <div style="font-size:0.76rem; color:var(--text-3);">NIP: <?= esc($d['nip']) ?></div>
          </td>
          <td style="font-size:0.8rem;">
            <?php if (! empty($d['no_rekening'])): ?>
              <div style="font-weight:600;"><?= esc($d['nama_bank'] ?: 'BANK KALSEL') ?></div>
              <code><?= esc($d['no_rekening']) ?></code>
            <?php else: ?>
              <span class="badge badge-warning">Belum diisi</span>
            <?php endif; ?>
          </td>
          <td><?= esc($d['jabatan'] ?: '-') ?> <?= $d['golru'] ? '(' . esc($d['golru']) . ')' : '' ?></td>
          <td class="text-right"><?= rupiah($d['gaji_pokok']) ?></td>
          <td class="text-center"><?= (float) $d['bulan_kerja'] ?> bln</td>
          <td class="text-right"><?= rupiah($d['thr_bruto']) ?></td>
          <td class="text-right"><?= rupiah($d['pajak']) ?></td>
          <td class="text-right" style="font-weight:800; color:var(--success);"><?= rupiah($d['total_amount']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

