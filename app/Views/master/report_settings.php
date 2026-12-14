<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $kf   = parse_kop_fields($setting['kop_surat'] ?? null);
  $kop1 = $kf['line1'];
  $kop2 = $kf['line2'];
  $kop3 = $kf['line3'];
  $kop4 = $kf['line4'];
  $kop5 = $kf['line5'];
?>
<div class="page-header">
  <div>
    <h1 class="page-title">Pengaturan Kop Surat & Penandatangan</h1>
    <p class="page-desc">Konfigurasi Kop Dinas resmi (multi-baris nama SKPD, alamat, kawasan, laman &amp; pos-el), Kepala SKPD / PA, dan Bendahara Pengeluaran</p>
  </div>
</div>

<?php if (! empty($canFilterSkpd)): ?>
<div class="card">
  <form method="get" action="<?= site_url('report-settings') ?>" style="display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap;">
    <div style="flex:1; min-width:260px;">
      <label class="form-label">Pilih SKPD yang Akan Dikonfigurasi</label>
      <select name="skpd_id" class="form-select" onchange="this.form.submit()">
        <?php foreach ($skpdList as $s): ?>
          <option value="<?= (int) $s['id_skpd'] ?>" <?= (int) $selectedSkpdId === (int) $s['id_skpd'] ? 'selected' : '' ?>>
            <?= esc($s['label_hirarki'] ?? ($s['kode_skpd'] . ' — ' . $s['nama_skpd'])) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary"><i class="bi bi-arrow-repeat"></i> Muat Pengaturan SKPD</button>
  </form>
</div>
<?php endif; ?>

<form action="<?= site_url('report-settings/save') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <input type="hidden" name="skpdid" value="<?= (int) $selectedSkpdId ?>">

  <div class="grid-2" style="align-items:start;">
    <div class="card">
      <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-card-heading"></i> 1. Kop Surat Resmi SKPD</h3>

      <div class="form-group">
        <label class="form-label">Baris 1 — Pemerintah Daerah</label>
        <input type="text" name="kop_line1" id="k_l1" class="form-control" value="<?= esc($kop1) ?>" placeholder="PEMERINTAH PROVINSI KALIMANTAN SELATAN">
      </div>
      <div class="form-group">
        <label class="form-label">Baris 2 — Nama SKPD / Badan / Dinas <span style="font-size:0.73rem; color:var(--text-3); font-weight:400;">(tekan Enter jika 2 baris)</span></label>
        <textarea name="kop_line2" id="k_l2" class="form-control" rows="2" style="resize:vertical; font-weight:700;" placeholder="BADAN PENGELOLAAN KEUANGAN&#10;DAN ASET DAERAH"><?= esc($kop2) ?></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Baris 3 — Alamat Jalan &amp; Kota</label>
        <input type="text" name="kop_line3" id="k_l3" class="form-control" value="<?= esc($kop3) ?>" placeholder="Jalan Dharma Praja Banjarbaru, Kalimantan Selatan">
      </div>
      <div class="form-group">
        <label class="form-label">Baris 4 — Keterangan Kawasan / Kompleks / Kode Pos <span style="font-size:0.73rem; color:var(--text-3); font-weight:400;">(Opsional)</span></label>
        <input type="text" name="kop_line4" id="k_l4" class="form-control" value="<?= esc($kop4) ?>" placeholder="(Kawasan Perkantoran Pemerintah Provinsi Kalimantan Selatan)">
      </div>
      <div class="form-group">
        <label class="form-label">Baris 5 — Laman / Website, Pos-el / Email, Telepon <span style="font-size:0.73rem; color:var(--text-3); font-weight:400;">(Opsional)</span></label>
        <input type="text" name="kop_line5" id="k_l5" class="form-control" value="<?= esc($kop5) ?>" placeholder="Laman https://bpkad.kalselprov.go.id/, Pos-el bpkad@kalselprov.go.id">
      </div>

      <div class="form-group" style="margin-top:14px;">
        <label class="form-label">Logo Kop Surat Laporan SKPD</label>
        <div style="display:flex; gap:12px; align-items:center; margin-bottom:8px;">
          <div style="width:58px; height:58px; background:#fff; border:1px solid var(--border); border-radius:6px; display:flex; align-items:center; justify-content:center; padding:4px; flex-shrink:0;">
            <img id="pv_logo" src="<?= esc(get_report_logo_url($setting)) ?>" alt="Logo Kop" style="max-height:100%; max-width:100%; object-fit:contain;">
          </div>
          <div style="flex:1;">
            <input type="file" name="logo_kop" id="logo_kop_input" class="form-control" accept="image/png,image/jpeg,image/svg+xml,image/webp">
            <small class="text-muted" style="display:block; margin-top:4px; font-size:0.75rem;">
              Format: PNG transparan, SVG, JPG (Maks. 5 MB). Jika tidak diunggah, otomatis menggunakan <strong>Logo Standar Pemprov Kalimantan Selatan</strong>.
            </small>
          </div>
        </div>
        <?php if (! empty($setting['logo_kop'])): ?>
          <label style="display:flex; align-items:center; gap:6px; font-size:0.8rem; color:var(--danger); cursor:pointer; margin-top:6px;">
            <input type="checkbox" name="remove_logo_kop" value="1">
            <span>Hapus logo khusus SKPD ini dan kembali ke Logo Standar Pemprov Kalsel</span>
          </label>
        <?php endif; ?>
      </div>

      <div style="margin-top:16px;">
        <div class="form-label">Pratinjau Tampilan Kop Cetak:</div>
        <div style="background:#fff; color:#000; padding:14px 16px; border:1px solid var(--border); border-radius:var(--radius-sm);">
          <table style="width:100%; border-collapse:collapse; border-bottom:3px solid #000; padding-bottom:8px;">
            <tr>
              <td style="width:72px; vertical-align:middle; text-align:center; padding:0 8px 6px 0;">
                <img id="pv_kop_img" src="<?= esc(get_report_logo_url($setting)) ?>" alt="Logo Pemprov Kalsel" style="max-height:76px; max-width:64px; object-fit:contain; display:inline-block;">
              </td>
              <td style="vertical-align:middle; text-align:center; padding:0 4px 6px;">
                <div id="pv_1" style="font-size:0.86rem; font-weight:700; text-transform:uppercase; line-height:1.2;"><?= nl2br(esc($kop1)) ?></div>
                <div id="pv_2" style="font-size:1.05rem; font-weight:800; text-transform:uppercase; margin:2px 0; line-height:1.18;"><?= nl2br(esc($kop2)) ?></div>
                <div id="pv_3" style="font-size:0.74rem; line-height:1.32;"><?= esc($kop3) ?></div>
                <div id="pv_4" style="font-size:0.74rem; line-height:1.32; <?= $kop4 === '' ? 'display:none;' : '' ?>"><?= esc($kop4) ?></div>
                <div id="pv_5" style="font-size:0.74rem; line-height:1.32; <?= $kop5 === '' ? 'display:none;' : '' ?>"><?= esc($kop5) ?></div>
              </td>
              <td style="width:24px; text-align:center; vertical-align:middle;"></td>
            </tr>
          </table>
        </div>
      </div>

      <div style="margin-top:20px; background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:14px 16px;">
        <div style="font-weight:700; font-size:0.88rem; display:flex; align-items:center; gap:8px; color:var(--text);">
          <i class="bi bi-file-earmark-check" style="color:var(--primary);"></i> Standar Ukuran Kertas &amp; Watermark
        </div>
        <div style="font-size:0.8rem; color:var(--text-2); margin-top:6px; line-height:1.5;">
          <div>• <strong>Ukuran Kertas Default:</strong> <code>A4 (ISO 216)</code> terkalibrasi untuk seluruh dokumen cetak (Daftar Gaji, THR, Gaji-13, Kwitansi, SPTJM, dan Slip Gaji).</div>
          <div>• <strong>Ketentuan Status Draf:</strong> Setiap daftar yang masih berstatus <code>draft</code> otomatis mencetak watermark tulisan <strong>DRAF</strong> besar melintang untuk menjaga keamanan dokumen dinas.</div>
        </div>
      </div>
    </div>

    <div>
      <div class="card">
        <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-person-check"></i> 2. Kepala SKPD / Pengguna Anggaran</h3>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Nama Lengkap & Gelar</label>
            <input type="text" name="nama_kepala" class="form-control" value="<?= esc($setting['nama_kepala'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">NIP</label>
            <input type="text" name="nip_kepala" class="form-control" value="<?= esc($setting['nip_kepala'] ?? '') ?>">
          </div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Pangkat / Golongan</label>
            <input type="text" name="pangkat_kepala" class="form-control" value="<?= esc($setting['pangkat_kepala'] ?? '') ?>" placeholder="Pembina Utama Muda (IV/c)">
          </div>
          <div class="form-group">
            <label class="form-label">Sebutan Jabatan pada Tanda Tangan</label>
            <input type="text" name="jabatan_kepala" class="form-control" value="<?= esc($setting['jabatan_kepala'] ?? '') ?>" placeholder="Kepala Dinas / Kepala Badan">
          </div>
        </div>
      </div>

      <div class="card">
        <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-wallet"></i> 3. Bendahara Pengeluaran</h3>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Nama Lengkap & Gelar</label>
            <input type="text" name="nama_bendahara" class="form-control" value="<?= esc($setting['nama_bendahara'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">NIP</label>
            <input type="text" name="nip_bendahara" class="form-control" value="<?= esc($setting['nip_bendahara'] ?? '') ?>">
          </div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Pangkat / Golongan</label>
            <input type="text" name="pangkat_bendahara" class="form-control" value="<?= esc($setting['pangkat_bendahara'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Sebutan Jabatan</label>
            <input type="text" name="jabatan_bendahara" class="form-control" value="<?= esc($setting['jabatan_bendahara'] ?? '') ?>" placeholder="Bendahara Pengeluaran">
          </div>
        </div>

        <?php if ($canAction('edit', 'report-settings')): ?>
        <div style="display:flex; justify-content:flex-end; margin-top:8px;">
          <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Pengaturan Cetak</button>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function escHtmlKop(s) {
  return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}
['1','2','3','4','5'].forEach(function (n) {
  var inp = document.getElementById('k_l' + n);
  var pv  = document.getElementById('pv_' + n);
  if (!inp || !pv) return;
  inp.addEventListener('input', function () {
    var val = this.value;
    if (n === '2') {
      pv.innerHTML = escHtmlKop(val).replace(/\r?\n/g, '<br>');
    } else {
      pv.textContent = val;
    }
    if (n === '4' || n === '5') {
      pv.style.display = val.trim() === '' ? 'none' : 'block';
    }
  });
});

document.getElementById('logo_kop_input')?.addEventListener('change', function () {
  if (this.files && this.files[0]) {
    var reader = new FileReader();
    reader.onload = function (e) {
      var pv1 = document.getElementById('pv_logo');
      var pv2 = document.getElementById('pv_kop_img');
      if (pv1) pv1.src = e.target.result;
      if (pv2) pv2.src = e.target.result;
    };
    reader.readAsDataURL(this.files[0]);
  }
});
</script>
<?= $this->endSection() ?>

