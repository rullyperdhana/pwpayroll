<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $missingRekCount = 0;
  foreach ($details as $dt) {
      if (empty($dt['no_rekening'])) {
          $missingRekCount++;
      }
  }
  $wf = $header['workflow_status'] ?? 'draft';
?>
<div class="page-header">
  <div>
    <h1 class="page-title">
      Rincian Pembayaran Gaji — <?= bulan_indo((int) $header['month']) ?> <?= (int) $header['year'] ?>
      <span style="margin-left:8px; vertical-align:middle;"><?= workflow_badge($wf) ?></span>
    </h1>
    <p class="page-desc"><?= esc($header['nama_skpd']) ?> · Sub-Kegiatan <?= esc($header['kode_sub_giat']) ?></p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <a href="<?= site_url('payment') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Daftar Gaji</a>
    <?php if ($canAction('export', 'payment')): ?>
    <a href="<?= site_url('payment/print-daftar/' . $header['id']) ?>" target="_blank" class="btn btn-primary">
      <i class="bi bi-printer"></i> Cetak Daftar Gaji
    </a>
    <a href="<?= site_url('payment/print-rekap/' . $header['id']) ?>" target="_blank" class="btn btn-primary" style="background:#0284C7; border-color:#0284C7;">
      <i class="bi bi-file-earmark-text"></i> Cetak Rekap (Kulit Gaji)
    </a>
    <a href="<?= site_url('payment/print-kwitansi/' . $header['id']) ?>" target="_blank" class="btn btn-secondary">
      <i class="bi bi-receipt-cutoff"></i> Cetak Kwitansi
    </a>
    <a href="<?= site_url('payment/print-sptjm/' . $header['id']) ?>" target="_blank" class="btn btn-secondary">
      <i class="bi bi-shield-check"></i> Cetak SPTJM
    </a>
    <a href="<?= site_url('payment/print-checklist/' . $header['id']) ?>" target="_blank" class="btn btn-secondary" style="background:#059669; color:#fff; border-color:#059669;" title="Cetak Lembar Ceklist Kelengkapan Berkas Usulan Pembayaran Gaji">
      <i class="bi bi-check2-square"></i> Cetak Ceklist Berkas
    </a>
    <a href="<?= site_url('payment/export-bank/' . $header['id']) ?>" class="btn btn-success">
      <i class="bi bi-bank"></i> Export CMS Bank Kalsel
    </a>
    <a href="<?= site_url('payment/export/' . $header['id']) ?>" class="btn btn-secondary">
      <i class="bi bi-file-earmark-excel"></i> Export Excel
    </a>
    <?php endif; ?>
  </div>
</div>

<?php if ($missingRekCount > 0): ?>
<div class="alert alert-warning">
  <i class="bi bi-exclamation-triangle-fill"></i>
  <span>Terdapat <strong><?= $missingRekCount ?> pegawai</strong> dalam daftar ini yang belum memiliki Nomor Rekening Bank Kalsel pada Master Pegawai. Harap lengkapi sebelum mengunggah file CMS ke Bank Kalsel.</span>
</div>
<?php endif; ?>

<div class="card">
  <div class="grid-3">
    <div>
      <div style="font-size:0.75rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">SKPD & Sub-Kegiatan</div>
      <div style="font-weight:700; margin-top:4px;">
        <?= esc($header['nama_skpd']) ?>
        <?php if (($header['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
          <span class="badge" style="background:#7c3aed15; color:#7c3aed; border:1px solid #7c3aed30; font-size:0.68rem; margin-left:4px;">BLUD</span>
        <?php else: ?>
          <span class="badge" style="background:#2563eb12; color:#2563eb; border:1px solid #2563eb25; font-size:0.68rem; margin-left:4px;">APBD</span>
        <?php endif; ?>
      </div>
      <div style="font-size:0.83rem; color:var(--text-2); margin-top:2px;">
        <code><?= esc($header['kode_sub_giat']) ?></code> — <?= esc($header['nama_sub_giat']) ?>
      </div>
      <?php if (! empty($budget) && $budget['pagu'] > 0): ?>
        <div style="font-size:0.76rem; color:var(--text-3); margin-top:6px;">
          Serapan Pagu RKA: <strong><?= $budget['persen'] ?>%</strong> (Sisa: <?= rupiah($budget['sisa']) ?>)
        </div>
      <?php endif; ?>
    </div>
    <div>
      <div style="font-size:0.75rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">Pejabat Pelaksana & Kwitansi</div>
      <div style="font-size:0.84rem; margin-top:4px;"><strong>PPTK:</strong> <?= esc($header['nama_pptk'] ?: '-') ?> (<?= esc($header['nip_pptk'] ?: '-') ?>)</div>
      <div style="font-size:0.84rem;"><strong>Penerima:</strong> <?= esc($header['nama_penerima'] ?: '-') ?> (<?= esc($header['jabatan_penerima'] ?: '-') ?>)</div>
      <div style="font-size:0.82rem; color:var(--text-3);"><strong>Tanggal Bayar:</strong> <?= tgl_indo($header['payment_date']) ?></div>
    </div>
    <div style="background:var(--accent-soft); padding:14px 16px; border-radius:var(--radius-sm);">
      <div style="font-size:0.75rem; color:var(--accent); text-transform:uppercase; font-weight:700;">Total Dibayarkan (<?= (int) $header['total_employees'] ?> Pegawai)</div>
      <div style="font-size:1.45rem; font-weight:800; color:var(--accent); margin-top:2px;"><?= rupiah($header['total_amount']) ?></div>
      <div style="font-size:0.76rem; color:var(--text-2); font-style:italic; margin-top:2px;">Terbilang: <?= esc(terbilang($header['total_amount'])) ?></div>
    </div>
  </div>
</div>

<!-- Panel Workflow Verifikasi SKPD vs Pencairan SP2D BPKAD -->
<div class="card" style="border-left: 4px solid <?= ($isAdminBpkad ? 'var(--accent)' : 'var(--primary)') ?>;">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
    <div>
      <h3 style="font-size:1rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
        <?php if ($isAdminBpkad): ?>
          <i class="bi bi-bank" style="color:var(--accent);"></i> Penerbitan Dokumen &amp; Pengesahan SP2D (Wewenang Admin BPKAD)
        <?php else: ?>
          <i class="bi bi-shield-check" style="color:var(--primary);"></i> Verifikasi Kebenaran Daftar Gaji (Wewenang SKPD)
        <?php endif; ?>
      </h3>
      <p style="font-size:0.8rem; color:var(--text-3); margin-top:3px; margin-bottom:0;">
        <?php if ($isAdminBpkad): ?>
          Sebagai Admin BPKAD, Anda bertugas meneliti daftar nominatif SKPD, menerbitkan SP2D, dan mencatat Nomor serta Tanggal pencairan SP2D.
        <?php else: ?>
          Pihak SKPD bertanggung jawab memverifikasi kebenaran nominatif pegawai, nomor rekening, dan besaran gaji. Data SP2D dicatat oleh Admin BPKAD.
        <?php endif; ?>
      </p>
    </div>
    <div style="display:flex; align-items:center; gap:6px;">
      <span style="font-size:0.75rem; color:var(--text-3);">Status:</span>
      <?= workflow_badge($wf) ?>
    </div>
  </div>

  <?php $canWfPay = $isAdminBpkad ? $canAction('verify', 'payment') : ($canAction('verify', 'payment') || $canAction('create', 'payment')); ?>
  <form action="<?= site_url('payment/workflow/' . $header['id']) ?>" method="post">
    <?= csrf_field() ?>

    <?php if ($isAdminBpkad): ?>
      <!-- TAMPILAN ADMIN BPKAD: INPUT LENGKAP TERMASUK SP2D -->
      <div class="grid-3" style="align-items:flex-end;">
        <div class="form-group">
          <label class="form-label">Status Pencairan (BPKAD)</label>
          <select name="workflow_status" class="form-select">
            <option value="draft" <?= $wf === 'draft' ? 'selected' : '' ?>>1. Draft SKPD (Kembalikan / Revisi)</option>
            <option value="verified" <?= $wf === 'verified' ? 'selected' : '' ?>>2. Terverifikasi Benar oleh SKPD</option>
            <option value="sp2d" <?= $wf === 'sp2d' ? 'selected' : '' ?>>3. SP2D Terbit / Cair (Selesai)</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Nomor SP2D BPKAD <span style="color:var(--error);">*</span></label>
          <input type="text" name="no_sp2d" class="form-control" value="<?= esc($header['no_sp2d'] ?? '') ?>" placeholder="Contoh: 0012/SP2D-GJ/BPKAD/2027">
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Terbit SP2D</label>
          <input type="date" name="tgl_sp2d" class="form-control" value="<?= esc($header['tgl_sp2d'] ?? '') ?>">
        </div>
      </div>
      <div style="display:flex; justify-content:flex-end; margin-top:10px;">
        <?php if ($canWfPay): ?>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check2-circle"></i> Simpan Status &amp; Data SP2D BPKAD
        </button>
        <?php endif; ?>
      </div>

    <?php else: ?>
      <!-- TAMPILAN SKPD: HANYA SAMPAI VERIFIKASI BAHWA DAFTAR SUDAH BENAR -->
      <div class="grid-3" style="align-items:flex-start;">
        <div class="form-group">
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
              <option value="draft" <?= $wf === 'draft' ? 'selected' : '' ?>>Draft Internal (Masih Perlu Perbaikan)</option>
              <option value="verified">Terverifikasi Benar (Selesai SKPD - Siap Lampiran)</option>
            </select>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label class="form-label">Status Verifikator SKPD</label>
          <div style="background:var(--field); border:1px solid var(--border); padding:9px 12px; border-radius:var(--radius-sm); font-size:0.83rem;">
            <?php if (! empty($header['verified_at'])): ?>
              <div style="font-weight:700; color:var(--primary);">
                <i class="bi bi-shield-check"></i> Telah Diverifikasi Benar
              </div>
              <div style="font-size:0.75rem; color:var(--text-3); margin-top:2px;">
                Waktu: <?= tgl_indo($header['verified_at']) ?>
              </div>
            <?php else: ?>
              <div style="color:var(--text-3); font-style:italic;">
                <i class="bi bi-clock"></i> Belum diverifikasi final
              </div>
              <div style="font-size:0.72rem; color:var(--text-3); margin-top:2px;">
                Daftar ini akan menjadi lampiran pengajuan ke BPKAD.
              </div>
            <?php endif; ?>
          </div>
        </div>

        <div class="form-group">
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
                Nomor &amp; tanggal SP2D akan diinput oleh BPKAD setelah verifikasi.
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <?php if ($canWfPay && ! in_array($wf, ['verified', 'spm', 'sp2d'], true)): ?>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px; padding-top:10px; border-top:1px dashed var(--border);">
          <small class="text-muted"><i class="bi bi-info-circle"></i> Pastikan seluruh data pegawai dan nominal telah sesuai. Setelah diverifikasi, status akan terkunci dan hanya Admin/Superadmin yang dapat membuka kembali.</small>
          <button type="submit" class="btn btn-success">
            <i class="bi bi-check2-circle"></i> Verifikasi Daftar (Sudah Benar &amp; Siap Diajukan)
          </button>
        </div>
      <?php endif; ?>
    <?php endif; ?>

  </form>
</div>

<!-- Card Pelayanan Pegawai: Notifikasi WhatsApp Gateway (SP2D Cair) -->
<div class="card" style="border-left: 4px solid #10b981;">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div>
      <h3 style="font-size:1rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-whatsapp" style="color:#10b981; font-size:1.2rem;"></i> Pelayanan Pegawai — Notifikasi WhatsApp Gateway (SP2D Cair)
      </h3>
      <p style="font-size:0.8rem; color:var(--text-3); margin-top:3px; margin-bottom:0;">
        Pengiriman pesan konfirmasi pencairan gaji ke rekening Bank Kalsel &amp; tautan slip digital langsung ke nomor WhatsApp pegawai.
      </p>
    </div>
    <div>
      <?php if ($wf === 'sp2d'): ?>
        <form action="<?= site_url('payment/broadcast-wa/' . $header['id']) ?>" method="post" onsubmit="return confirm('Kirim notifikasi WhatsApp ke seluruh pegawai dalam daftar pembayaran ini?');" style="display:inline;">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-sm" style="background:#10b981; color:#fff; border:none; font-weight:700;">
            <i class="bi bi-broadcast"></i> Broadcast Pesan WhatsApp
          </button>
        </form>
      <?php else: ?>
        <button type="button" class="btn btn-sm btn-secondary" disabled title="Notifikasi otomatis aktif setelah status menjadi SP2D Cair">
          <i class="bi bi-lock-fill"></i> Broadcast Terkunci (Menunggu SP2D)
        </button>
      <?php endif; ?>
    </div>
  </div>

  <?php if (! empty($waStats) && $waStats['total'] > 0): ?>
    <div style="margin-top:14px; padding-top:12px; border-top:1px dashed var(--border); display:flex; gap:20px; flex-wrap:wrap; align-items:center;">
      <div style="font-size:0.82rem;">
        <span style="color:var(--text-3);">Terkirim:</span>
        <strong style="color:#10b981;"><?= (int) $waStats['sent'] ?></strong>
      </div>
      <div style="font-size:0.82rem;">
        <span style="color:var(--text-3);">Gagal:</span>
        <strong style="color:#ef4444;"><?= (int) $waStats['failed'] ?></strong>
      </div>
      <div style="font-size:0.82rem;">
        <span style="color:var(--text-3);">Total Riwayat:</span>
        <strong><?= (int) $waStats['total'] ?></strong>
      </div>
      <div style="font-size:0.82rem;">
        <span style="color:var(--text-3);">Terakhir Dikirim:</span>
        <span><?= $waStats['last_sent'] ? esc($waStats['last_sent']) . ' WITA' : '-' ?></span>
      </div>
    </div>
  <?php else: ?>
    <div style="margin-top:12px; font-size:0.8rem; color:var(--text-3);">
      <i class="bi bi-info-circle"></i> Belum ada notifikasi WhatsApp yang dikirim untuk daftar pembayaran ini. Notifikasi akan terkirim otomatis saat status disahkan menjadi SP2D Cair, atau dapat dikirim ulang sewaktu-waktu melalui tombol di atas.
    </div>
  <?php endif; ?>
</div>

<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
    <h3 style="font-size:1rem; font-weight:700;">Daftar Nominatif Pegawai Penerima (<?= count($details) ?> Orang)</h3>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:45px;">No</th>
          <th>Nama Pegawai, NIP & Rekening</th>
          <th>Jabatan / Gol</th>
          <th class="text-right">Gaji Pokok</th>
          <th class="text-right">Pajak</th>
          <th class="text-right">IWP / BPJS</th>
          <th class="text-right">Potongan Lain</th>
          <th class="text-right">Jumlah Bersih</th>
          <th class="text-center">Slip QR</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $sGapok = 0; $sTunj = 0; $sPjk = 0; $sIwp = 0; $sPot = 0; $sNet = 0;
          foreach ($details as $i => $d):
            $sGapok += (float) $d['gaji_pokok'];
            $sTunj  += (float) $d['tunjangan'];
            $sPjk   += (float) $d['pajak'];
            $sIwp   += (float) $d['iwp'];
            $sPot   += (float) $d['potongan'];
            $sNet   += (float) $d['total_amount'];
        ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td>
            <div style="font-weight:700;">
              <?= esc($d['nama']) ?>
              <?php if (($d['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
                <span class="badge" style="background:#7c3aed15; color:#7c3aed; border:1px solid #7c3aed30; font-size:0.62rem; margin-left:4px;">BLUD</span>
              <?php else: ?>
                <span class="badge" style="background:#2563eb12; color:#2563eb; border:1px solid #2563eb25; font-size:0.62rem; margin-left:4px;">APBD</span>
              <?php endif; ?>
            </div>
            <div style="font-size:0.75rem; color:var(--text-3);">NIP: <?= esc($d['nip']) ?></div>
            <?php if (! empty($d['no_rekening'])): ?>
              <div style="font-size:0.73rem; color:var(--success);"><i class="bi bi-bank"></i> <?= esc($d['nama_bank'] ?: 'BANK KALSEL') ?> — <?= esc($d['no_rekening']) ?></div>
            <?php else: ?>
              <div style="font-size:0.73rem; color:var(--warning);">Rekening belum diisi</div>
            <?php endif; ?>
          </td>
          <td>
            <div style="font-size:0.81rem;"><?= esc($d['jabatan'] ?: '-') ?></div>
            <?php if (! empty($d['golru'])): ?>
              <span class="badge badge-info"><?= esc($d['golru']) ?></span>
            <?php endif; ?>
          </td>
          <td class="text-right"><?= rupiah($d['gaji_pokok']) ?></td>
          <td class="text-right"><?= rupiah($d['pajak']) ?></td>
          <td class="text-right"><?= rupiah($d['iwp']) ?></td>
          <td class="text-right"><?= rupiah($d['potongan']) ?></td>
          <td class="text-right" style="font-weight:800; color:var(--success);"><?= rupiah($d['total_amount']) ?></td>
          <td class="text-center">
            <?php if ($canAction('export', 'payment')): ?>
            <a href="<?= site_url('payment/print-slip/' . $header['id'] . '/' . $d['employee_id']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Slip Gaji Ber-QR Code">
              <i class="bi bi-qr-code"></i> Slip
            </a>
            <?php else: ?>—<?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr style="background:var(--field); font-weight:800;">
          <td colspan="3" class="text-right">JUMLAH TOTAL</td>
          <td class="text-right"><?= rupiah($sGapok) ?></td>
          <td class="text-right"><?= rupiah($sPjk) ?></td>
          <td class="text-right"><?= rupiah($sIwp) ?></td>
          <td class="text-right"><?= rupiah($sPot) ?></td>
          <td class="text-right" style="color:var(--success);"><?= rupiah($sNet) ?></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<?php
  $rekapJabatan = $summary['rekapJabatan'] ?? [];
  if (! empty($rekapJabatan)):
?>
<div class="card" style="margin-top:20px;">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; flex-wrap:wrap; gap:10px;">
    <div>
      <h3 style="font-size:1rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-diagram-3" style="color:var(--primary);"></i> Rekapitulasi Iuran Wajib Pegawai (IWP 1%) Berdasarkan Jabatan
      </h3>
      <p style="font-size:0.8rem; color:var(--text-3); margin-top:3px; margin-bottom:0;">
        Pengelompokan rincian potongan IWP 1% pegawai per jabatan pada daftar gaji. Kontribusi 4% Pemda dan total 5% iuran BPJS Kesehatan tersedia pada menu Rekon BPJS Admin.
      </p>
    </div>
    <a href="<?= site_url('payment/print-rekap/' . $header['id']) ?>" target="_blank" class="btn btn-sm btn-secondary">
      <i class="bi bi-printer"></i> Cetak Rekap (Kulit Gaji)
    </a>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:45px;">No</th>
          <th>Jabatan Pegawai PPPK-PW</th>
          <th class="text-center" style="width:110px;">Pegawai</th>
          <th class="text-right">Total Bruto</th>
          <th class="text-right" style="color:var(--error);">IWP 1% (Pegawai)</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $noJ = 1;
          $totJmlPeg = 0; $totBrutoJ = 0; $totIwpPegJ = 0;
          foreach ($rekapJabatan as $rj):
            $totJmlPeg  += $rj['count'];
            $totBrutoJ  += $rj['bruto'];
            $totIwpPegJ += $rj['iwp_pegawai'];
        ?>
        <tr>
          <td><?= $noJ++ ?></td>
          <td><strong><?= esc($rj['jabatan']) ?></strong></td>
          <td class="text-center"><span class="badge badge-info"><?= (int) $rj['count'] ?> org</span></td>
          <td class="text-right"><?= rupiah($rj['bruto']) ?></td>
          <td class="text-right" style="font-weight:700; color:var(--error);"><?= rupiah($rj['iwp_pegawai']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr style="background:var(--field); font-weight:800;">
          <td colspan="2" class="text-right">TOTAL KESELURUHAN</td>
          <td class="text-center"><span class="badge badge-success"><?= $totJmlPeg ?> org</span></td>
          <td class="text-right"><?= rupiah($totBrutoJ) ?></td>
          <td class="text-right" style="color:var(--error);"><?= rupiah($totIwpPegJ) ?></td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
