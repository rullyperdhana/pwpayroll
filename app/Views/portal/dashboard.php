<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Portal Pegawai PPPK-PW') ?></title>
  <script>
    (function () {
      var t = null;
      try { t = localStorage.getItem('theme'); } catch (e) {}
      if (!t) t = (window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
  <div style="max-width:1040px; margin:0 auto; padding:24px 18px;">
    <header style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; padding:16px 20px; background:var(--surface); border:1px solid var(--border); border-radius:14px; margin-bottom:20px;">
      <div style="display:flex; align-items:center; gap:12px;">
        <div style="width:42px; height:42px; border-radius:12px; display:grid; place-items:center; background:linear-gradient(135deg,#059669,#10B981); color:#fff; font-weight:800;">
          <i class="bi bi-person-check-fill"></i>
        </div>
        <div>
          <div style="font-weight:800; font-size:1rem;"><?= esc($emp['nama']) ?></div>
          <div style="font-size:0.78rem; color:var(--text-3);">NIP: <code><?= esc($emp['nip']) ?></code> &middot; <?= esc($emp['nama_skpd'] ?: $emp['skpd']) ?></div>
        </div>
      </div>

      <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <a href="<?= site_url('portal-pegawai/rekening') ?>" class="btn btn-secondary">
          <i class="bi bi-bank2"></i> Rekening Bank &amp; Kontak
        </a>
        <a href="<?= site_url('portal-pegawai/skp') ?>" target="_blank" class="btn btn-primary">
          <i class="bi bi-file-earmark-medical"></i> Cetak SKP
        </a>
        <a href="<?= site_url('portal-pegawai/logout') ?>" class="btn btn-secondary">
          <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
      </div>
    </header>

    <?php
      $gp  = (float) ($emp['gapok'] ?? 0);
      $tj  = (float) ($emp['tunjangan'] ?? 0);
      $pot = (float) ($emp['pajak'] ?? 0) + (float) ($emp['iwp'] ?? 0) + (float) ($emp['potongan'] ?? 0);
      $net = ($gp + $tj) - $pot;
    ?>

    <div class="card">
      <h3 style="font-size:0.98rem; font-weight:700; margin-bottom:12px;"><i class="bi bi-person-vcard"></i> Profil Kepegawaian &amp; Rekening Gaji</h3>
      <div class="grid-3">
        <div>
          <div style="font-size:0.74rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">Unit Kerja, Sumber Dana &amp; Jabatan</div>
          <div style="font-weight:700; margin-top:2px;">
            <?= esc($emp['nama_skpd'] ?: $emp['skpd']) ?>
            <?php $sdEmp = $emp['sumber_dana'] ?: ($emp['skpd_sumber_dana'] ?? 'APBD'); ?>
            <span class="badge <?= $sdEmp === 'BLUD' ? 'badge-warning' : 'badge-info' ?>" style="font-size:0.65rem; padding:1px 6px; margin-left:4px;"><?= esc($sdEmp) ?></span>
          </div>
          <div style="font-size:0.82rem; color:var(--text-2);"><?= esc($emp['jabatan'] ?: '-') ?> (Gol. <?= esc($emp['golru'] ?: '-') ?>)</div>
        </div>
        <div>
          <div style="font-size:0.74rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">Rekening Penerima &amp; Pajak</div>
          <div style="font-weight:700; margin-top:2px;"><?= esc($emp['nama_bank'] ?: 'BANK KALSEL') ?> — <code><?= esc($emp['no_rekening'] ?: 'Belum terdaftar') ?></code></div>
          <div style="font-size:0.82rem; color:var(--text-2);">PTKP: <strong><?= esc($emp['status_ptkp'] ?? 'TK/0') ?></strong> &middot; Status: <strong><?= esc($emp['status_aktif'] ?? 'Aktif') ?></strong></div>
          <div style="margin-top:6px;">
            <a href="<?= site_url('portal-pegawai/rekening') ?>" style="font-size:0.75rem; color:var(--accent); text-decoration:none; font-weight:700;">
              <i class="bi bi-pencil-square"></i> <?= empty($emp['no_rekening']) ? 'Aktivasi Rekening Sekarang &rarr;' : 'Ubah Rekening / No. HP &rarr;' ?>
            </a>
          </div>
        </div>
        <div style="background:var(--accent-soft); padding:12px 16px; border-radius:var(--radius-sm); min-width:0; overflow:hidden;">
          <div style="font-size:0.73rem; color:var(--accent); font-weight:700; text-transform:uppercase; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Penghasilan Bersih Standar / Bln</div>
          <div class="kpi-nominal" style="color:var(--accent); margin-top:2px;" title="<?= rupiah($net) ?>"><?= rupiah($net) ?></div>
          <div class="kpi-sub-ellipsis" title="Bruto <?= rupiah($gp + $tj) ?> &minus; Potongan <?= rupiah($pot) ?>">Bruto <?= rupiah($gp + $tj) ?> &minus; Potongan <?= rupiah($pot) ?></div>
        </div>
      </div>
    </div>

    <div class="card">
      <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-receipt"></i> Riwayat Slip Gaji Bulanan (<?= count($slips) ?> Periode)</h3>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Periode Gaji</th>
              <th>Tanggal SPJ</th>
              <th>Status Pencairan</th>
              <th class="text-right">Penghasilan Kotor</th>
              <th class="text-right">Potongan</th>
              <th class="text-right">Gaji Bersih</th>
              <th class="text-center">Unduh Slip QR</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($slips)): ?>
            <tr>
              <td colspan="7" class="text-center" style="padding:26px; color:var(--text-3);">Belum ada riwayat daftar pembayaran gaji bulanan yang diterbitkan.</td>
            </tr>
            <?php else: ?>
              <?php foreach ($slips as $sl):
                $kotor = (float) $sl['gaji_pokok'] + (float) $sl['tunjangan'];
                $pots  = (float) $sl['pajak'] + (float) $sl['iwp'] + (float) $sl['potongan'];
              ?>
              <tr>
                <td style="font-weight:700;"><?= bulan_indo((int) $sl['month']) ?> <?= (int) $sl['year'] ?></td>
                <td><?= tgl_indo($sl['payment_date']) ?></td>
                <td><?= workflow_badge($sl['workflow_status'] ?? 'draft') ?></td>
                <td class="text-right"><?= rupiah($kotor) ?></td>
                <td class="text-right" style="color:var(--error);"><?= rupiah($pots) ?></td>
                <td class="text-right" style="font-weight:800; color:var(--success);"><?= rupiah($sl['total_amount']) ?></td>
                <td class="text-center">
                  <a href="<?= site_url('portal-pegawai/slip/' . $sl['payment_id']) ?>" target="_blank" class="btn btn-sm btn-primary">
                    <i class="bi bi-qr-code"></i> Cetak Slip
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <?php if (! empty($thrList) || ! empty($gaji13List)): ?>
    <div class="grid-2">
      <div class="card">
        <h3 style="font-size:0.95rem; font-weight:700; margin-bottom:10px;"><i class="bi bi-stars"></i> Riwayat THR Keagamaan</h3>
        <?php if (empty($thrList)): ?>
          <div style="font-size:0.82rem; color:var(--text-3);">Belum ada data THR.</div>
        <?php else: ?>
          <?php foreach ($thrList as $tr): ?>
            <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid var(--border); font-size:0.84rem;">
              <span>TA <?= (int) $tr['year'] ?> (<?= tgl_indo($tr['payment_date']) ?>)</span>
              <strong style="color:var(--success);"><?= rupiah($tr['total_amount']) ?></strong>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div class="card">
        <h3 style="font-size:0.95rem; font-weight:700; margin-bottom:10px;"><i class="bi bi-gift"></i> Riwayat Gaji Ke-13</h3>
        <?php if (empty($gaji13List)): ?>
          <div style="font-size:0.82rem; color:var(--text-3);">Belum ada data Gaji Ke-13.</div>
        <?php else: ?>
          <?php foreach ($gaji13List as $g13): ?>
            <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid var(--border); font-size:0.84rem;">
              <span>TA <?= (int) $g13['year'] ?> (<?= tgl_indo($g13['payment_date']) ?>)</span>
              <strong style="color:var(--success);"><?= rupiah($g13['total_amount']) ?></strong>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <footer style="text-align:center; padding:24px 0 10px; font-size:0.78rem; color:var(--text-3);">
      PW-PAYROLL <?= app_version() ?> &middot; Pemerintah Provinsi Kalimantan Selatan &middot; TA <?= date('Y') ?>
    </footer>
  </div>
</body>
</html>

