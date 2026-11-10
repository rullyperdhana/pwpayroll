<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $p = $pegawai ?? []; ?>
<div class="page-header">
  <div>
    <h1 class="page-title"><?= ! empty($p['id']) ? 'Ubah Data Pegawai PPPK-PW' : 'Tambah Pegawai PPPK-PW Baru' ?></h1>
    <p class="page-desc">Kelola identitas kepegawaian, rekening penyaluran Bank Kalsel, parameter pajak PTKP, serta komponen gaji</p>
  </div>
  <a href="<?= site_url('pegawai') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<form action="<?= site_url('pegawai/save') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= (int) ($p['id'] ?? 0) ?>">

  <div class="card">
    <h3 style="font-size:1rem; font-weight:700; margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--border);">
      <i class="bi bi-person-vcard"></i> 1. Identitas & Unit Kerja Pegawai
    </h3>

    <?php if (! empty($canFilterSkpd)): ?>
    <div class="form-group">
      <label class="form-label">SKPD / Unit Kerja Penempatan <span style="color:var(--error);">*</span></label>
      <select name="idskpd" class="form-select" required>
        <option value="">-- Pilih SKPD / Sub-Unit --</option>
        <?php foreach ($skpdList as $s): ?>
          <option value="<?= (int) $s['id_skpd'] ?>" <?= (int) ($p['idskpd'] ?? 0) === (int) $s['id_skpd'] ? 'selected' : '' ?>>
            <?= esc($s['label_hirarki'] ?? ($s['kode_skpd'] . ' — ' . $s['nama_skpd'])) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <div class="grid-3">
      <div class="form-group">
        <label class="form-label">NIP PPPK-PW <span style="color:var(--error);">*</span></label>
        <?php if (! empty($p['id'])): ?>
          <div style="display:flex; gap:6px;">
            <input type="text" name="nip" class="form-control" readonly value="<?= esc(old('nip', $p['nip'] ?? '')) ?>" style="background:var(--field); font-weight:700; cursor:not-allowed;" title="NIP terkunci. Gunakan tombol Koreksi NIP untuk memperbarui NIP.">
            <?php if (! empty($isSuper)): ?>
              <a href="<?= site_url('pegawai/koreksi-nip?id=' . $p['id']) ?>" class="btn btn-warning" style="white-space:nowrap;" title="Koreksi NIP resmi berdasar SK BKN">
                <i class="bi bi-person-vcard"></i> Koreksi NIP
              </a>
            <?php endif; ?>
          </div>
          <div style="font-size:0.73rem; color:var(--text-3); margin-top:3px;">
            <i class="bi bi-lock-fill" style="color:var(--warning);"></i> NIP terkunci demi integritas historis realisasi belanja. Koreksi NIP hanya dapat diproses oleh Admin/Superadmin melalui fitur <strong>Koreksi NIP</strong>.
          </div>
        <?php else: ?>
          <input type="text" name="nip" class="form-control" required value="<?= esc(old('nip', '')) ?>" placeholder="18 digit NIP">
        <?php endif; ?>
      </div>
      <div class="form-group">
        <label class="form-label">Nama Lengkap (Beserta Gelar) <span style="color:var(--error);">*</span></label>
        <input type="text" name="nama" id="f_nama" class="form-control" required value="<?= esc(old('nama', $p['nama'] ?? '')) ?>" placeholder="Nama lengkap pegawai">
      </div>
      <div class="form-group">
        <label class="form-label">NIK KTP</label>
        <input type="text" name="nik" class="form-control" value="<?= esc(old('nik', $p['nik'] ?? '')) ?>" placeholder="16 digit NIK">
      </div>
    </div>

    <div class="grid-3">
      <div class="form-group">
        <label class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control" value="<?= esc(old('tempat_lahir', $p['tempat_lahir'] ?? '')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tgl_lahir" class="form-control" value="<?= esc(old('tgl_lahir', $p['tgl_lahir'] ?? '')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Jenis Kelamin</label>
        <?php $jkVal = old('jk', $p['jk'] ?? 'LAKI - LAKI'); ?>
        <select name="jk" class="form-select">
          <option value="LAKI - LAKI" <?= $jkVal === 'LAKI - LAKI' ? 'selected' : '' ?>>LAKI - LAKI</option>
          <option value="PEREMPUAN" <?= $jkVal === 'PEREMPUAN' ? 'selected' : '' ?>>PEREMPUAN</option>
        </select>
      </div>
    </div>

    <div class="grid-4">
      <div class="form-group">
        <label class="form-label">Agama</label>
        <?php $agamaVal = old('agama', $p['agama'] ?? 'Islam'); ?>
        <select name="agama" class="form-select">
          <?php foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $ag): ?>
            <option value="<?= $ag ?>" <?= strcasecmp((string) $agamaVal, $ag) === 0 ? 'selected' : '' ?>><?= $ag ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Status Keaktifan</label>
        <?php $stAkt = old('status_aktif', $p['status_aktif'] ?? 'Aktif'); ?>
        <select name="status_aktif" id="f_status_aktif" class="form-select">
          <?php foreach (['Aktif', 'Mutasi', 'Pensiun/BUP', 'PPPK Penuh Waktu', 'Mengundurkan Diri', 'Nonaktif'] as $st): ?>
            <option value="<?= $st ?>" <?= $stAkt === $st ? 'selected' : '' ?>><?= $st ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Sumber Dana <span style="color:var(--error);">*</span></label>
        <?php $sdVal = old('sumber_dana', $p['sumber_dana'] ?? 'APBD'); ?>
        <select name="sumber_dana" class="form-select" style="font-weight:700;">
          <option value="APBD" <?= $sdVal === 'APBD' ? 'selected' : '' ?>>APBD (Kas Daerah)</option>
          <option value="BLUD" <?= $sdVal === 'BLUD' ? 'selected' : '' ?>>BLUD (Layanan RSUD)</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Golongan / Ruang</label>
        <input type="text" name="golru" class="form-control" value="<?= esc(old('golru', $p['golru'] ?? 'IX')) ?>" placeholder="Contoh: V / VII / IX">
      </div>
    </div>

    <div class="grid-3">
      <div class="form-group">
        <label class="form-label">Nama Jabatan</label>
        <input type="text" name="jabatan" class="form-control" value="<?= esc(old('jabatan', $p['jabatan'] ?? '')) ?>" placeholder="Contoh: Penata Layanan Operasional">
      </div>
      <div class="form-group">
        <label class="form-label">Jenis Jabatan</label>
        <input type="text" name="jenis_jabatan" class="form-control" value="<?= esc(old('jenis_jabatan', $p['jenis_jabatan'] ?? 'Pelaksana')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">UPT / Bidang / Cabang Dinas</label>
        <input type="text" name="upt" class="form-control" value="<?= esc(old('upt', $p['upt'] ?? '')) ?>">
      </div>
    </div>

    <div class="grid-3">
      <div class="form-group">
        <label class="form-label">Satuan Kerja (Satker)</label>
        <input type="text" name="satker" class="form-control" value="<?= esc(old('satker', $p['satker'] ?? '')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Tingkat Ijazah & Pendidikan</label>
        <div style="display:flex; gap:8px;">
          <input type="text" name="tk_ijazah" class="form-control" style="max-width:100px;" placeholder="S-1/SMA" value="<?= esc(old('tk_ijazah', $p['tk_ijazah'] ?? '')) ?>">
          <input type="text" name="nm_pendidikan" class="form-control" placeholder="Jurusan Pendidikan" value="<?= esc(old('nm_pendidikan', $p['nm_pendidikan'] ?? '')) ?>">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Masa Kerja (Tahun / Bulan)</label>
        <div style="display:flex; gap:8px;">
          <input type="number" name="mk_thn" class="form-control" placeholder="Thn" value="<?= esc(old('mk_thn', $p['mk_thn'] ?? '0')) ?>">
          <input type="number" name="mk_bln" class="form-control" placeholder="Bln" value="<?= esc(old('mk_bln', $p['mk_bln'] ?? '0')) ?>">
        </div>
      </div>
    </div>

    <!-- Section Khusus Pensiun / BUP & Unggah Berkas SK Pensiun -->
    <div id="wrap_pensiun_form" style="background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:16px; margin-top:16px; <?= $stAkt === 'Pensiun/BUP' ? '' : 'display:none;' ?>">
      <div style="font-weight:700; color:#991b1b; font-size:0.95rem; margin-bottom:12px; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-file-earmark-lock-fill"></i> Penetapan Masa Pensiun &amp; Berkas SK Pensiun
      </div>
      <div class="grid-3">
        <div class="form-group">
          <label class="form-label" style="color:#7f1d1d;">Nomor SK Pensiun / BUP</label>
          <input type="text" name="no_sk_pensiun" class="form-control" value="<?= esc(old('no_sk_pensiun', $p['no_sk_pensiun'] ?? '')) ?>" placeholder="Contoh: 800.1.2/145/BKD/2027">
        </div>
        <div class="form-group">
          <label class="form-label" style="color:#7f1d1d;">Tanggal Surat Keputusan (SK)</label>
          <input type="date" name="tgl_sk_pensiun" class="form-control" value="<?= esc(old('tgl_sk_pensiun', $p['tgl_sk_pensiun'] ?? '')) ?>">
        </div>
        <div class="form-group">
          <label class="form-label" style="color:#7f1d1d;">TMT Pensiun / Efektif Berlaku</label>
          <input type="date" name="tmt_pensiun" class="form-control" value="<?= esc(old('tmt_pensiun', $p['tmt_pensiun'] ?? ($p['tgl_nonaktif'] ?? date('Y-m-d')))) ?>">
        </div>
      </div>
      <div class="form-group" style="margin-top:8px;">
        <label class="form-label" style="color:#7f1d1d;">Unggah Berkas SK Pensiun (PDF, JPG, PNG — Maks. 10MB)</label>
        <input type="file" name="file_sk_pensiun" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
        <?php if (! empty($p['file_sk_pensiun'])): ?>
          <div style="margin-top:6px; font-size:0.8rem;">
            <span style="color:#059669;"><i class="bi bi-file-earmark-check-fill"></i> Berkas SK telah tersimpan: <strong><?= esc($p['file_sk_pensiun']) ?></strong></span>
            &nbsp;·&nbsp;
            <a href="<?= site_url('pegawai/sk-pensiun/' . esc($p['file_sk_pensiun'])) ?>" target="_blank" class="btn btn-sm btn-outline" style="padding:2px 8px; font-size:0.75rem;">
              <i class="bi bi-eye"></i> Buka / Unduh SK
            </a>
          </div>
        <?php endif; ?>
      </div>
      <div style="font-size:0.78rem; color:#991b1b; margin-top:8px; line-height:1.4;">
        <i class="bi bi-shield-lock-fill"></i> <strong>Proteksi Penggajian Otomatis:</strong> Pegawai yang berstatus <strong>Pensiun/BUP</strong> secara otomatis <strong>dikunci</strong> dan tidak akan dapat dibuatkan dalam daftar Gaji Bulanan, Gaji 13, THR, maupun Gaji Susulan.
      </div>
    </div>
  </div>

  <!-- Card 2: Rekening Bank Kalsel, NPWP, BPJS & PTKP -->
  <div class="card">
    <h3 style="font-size:1rem; font-weight:700; margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--border);">
      <i class="bi bi-bank"></i> 2. Data Rekening Penyaluran Gaji (Bank Kalsel), Pajak & BPJS
    </h3>

    <div class="grid-3">
      <div class="form-group">
        <label class="form-label">Nama Bank Penyalur</label>
        <?php $bankVal = old('nama_bank', $p['nama_bank'] ?? 'BANK KALSEL'); ?>
        <select name="nama_bank" class="form-select">
          <?php foreach (['BANK KALSEL', 'BANK KALSEL SYARIAH', 'BRI', 'BNI', 'MANDIRI', 'BSI'] as $bk): ?>
            <option value="<?= $bk ?>" <?= $bankVal === $bk ? 'selected' : '' ?>><?= $bk ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Nomor Rekening Bank</label>
        <input type="text" name="no_rekening" class="form-control" value="<?= esc(old('no_rekening', $p['no_rekening'] ?? '')) ?>" placeholder="Contoh: 0010001234567">
      </div>
      <div class="form-group">
        <label class="form-label">Nama Pemilik Rekening</label>
        <input type="text" name="nama_rekening" class="form-control" value="<?= esc(old('nama_rekening', $p['nama_rekening'] ?? ($p['nama'] ?? ''))) ?>" placeholder="Sesuai buku tabungan">
      </div>
    </div>

    <div class="grid-4">
      <div class="form-group">
        <label class="form-label">Status PTKP (PPh 21 TER)</label>
        <?php $ptkpVal = old('status_ptkp', $p['status_ptkp'] ?? 'TK/0'); ?>
        <select name="status_ptkp" id="f_ptkp" class="form-select">
          <?php foreach ($ptkpOptions as $code => $lbl): ?>
            <option value="<?= esc($code) ?>" <?= $ptkpVal === $code ? 'selected' : '' ?>><?= esc($lbl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">NPWP / NIK Padan Pajak</label>
        <input type="text" name="npwp" class="form-control" value="<?= esc(old('npwp', $p['npwp'] ?? '')) ?>" placeholder="15 / 16 digit NPWP">
      </div>
      <div class="form-group">
        <label class="form-label">Nomor Kartu BPJS Kesehatan</label>
        <input type="text" name="no_bpjs" class="form-control" value="<?= esc(old('no_bpjs', $p['no_bpjs'] ?? '')) ?>" placeholder="13 digit No. JKN">
      </div>
      <div class="form-group">
        <label class="form-label"><i class="bi bi-whatsapp" style="color:#059669;"></i> Nomor WhatsApp / HP</label>
        <input type="text" name="no_hp" class="form-control" value="<?= esc(old('no_hp', $p['no_hp'] ?? '')) ?>" placeholder="08xxxxxxxxxx">
      </div>
    </div>

    <?php if (! empty($p['id']) && ! empty($p['no_rekening'])): ?>
    <div style="margin-top:14px; background:var(--field); border:1px solid var(--border); border-left:4px solid var(--accent); border-radius:var(--radius-sm); padding:12px 16px;">
      <div style="font-weight:700; font-size:0.88rem; color:var(--text); display:flex; align-items:center; gap:6px; margin-bottom:8px;">
        <i class="bi bi-shield-lock-fill" style="color:var(--accent);"></i> Kontrol Pengawasan Rekening Bank (Anti-Fraud Audit)
      </div>
      <div style="font-size:0.78rem; color:var(--text-3); margin-bottom:10px;">
        Jika Anda mengubah Nomor Rekening di atas, sistem akan mencatat riwayat perubahan ke Audit Trail Rekening Bank. Harap lengkapi alasan dan bukti pendukung.
      </div>
      <div class="grid-2">
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Alasan Perubahan Rekening</label>
          <input type="text" name="alasan_ubah_rekening" class="form-control" placeholder="Contoh: Buku tabungan hilang / Rekening dorman">
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Upload Scan/Foto Buku Tabungan Baru (Opsional)</label>
          <input type="file" name="file_buku_tabungan" class="form-control" accept="image/jpeg,image/png,application/pdf">
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- Card 3: Komponen Gaji & Kalkulator Pajak Otomatis -->
  <div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--border);">
      <h3 style="font-size:1rem; font-weight:700; margin:0;">
        <i class="bi bi-calculator"></i> 3. Komponen Gaji & Potongan Default (Per Bulan)
      </h3>
      <button type="button" class="btn btn-sm btn-secondary" id="btnAutoTax">
        <i class="bi bi-magic"></i> Hitung Otomatis PPh 21 (TER) & IWP 1%
      </button>
    </div>

    <div id="taxInfoBanner" style="display:none; background:var(--accent-soft); padding:10px 14px; border-radius:var(--radius-sm); font-size:0.81rem; color:var(--accent); font-weight:600; margin-bottom:14px;"></div>

    <div class="grid-3">
      <div class="form-group">
        <label class="form-label">Gaji Pokok / Upah PPPK-PW (Rp)</label>
        <input type="number" step="1" name="gapok" id="f_gapok" class="form-control calc-input" value="<?= (float) old('gapok', $p['gapok'] ?? 0) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Tunjangan (Rp)</label>
        <input type="number" step="1" name="tunjangan" id="f_tunjangan" class="form-control calc-input" value="<?= (float) old('tunjangan', $p['tunjangan'] ?? 0) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Potongan Pajak PPh 21 (Rp)</label>
        <input type="number" step="1" name="pajak" id="f_pajak" class="form-control calc-input" value="<?= (float) old('pajak', $p['pajak'] ?? 0) ?>">
      </div>
    </div>

    <div class="grid-3">
      <div class="form-group">
        <label class="form-label">Potongan IWP / BPJS 1% (Rp)</label>
        <input type="number" step="1" name="iwp" id="f_iwp" class="form-control calc-input" value="<?= (float) old('iwp', $p['iwp'] ?? 0) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Potongan Lainnya (Rp)</label>
        <input type="number" step="1" name="potongan" id="f_potongan" class="form-control calc-input" value="<?= (float) old('potongan', $p['potongan'] ?? 0) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Estimasi Gaji Bersih Diterima</label>
        <div id="f_bersih" style="padding:9px 13px; border-radius:var(--radius-sm); background:var(--success-bg); color:var(--success); font-weight:800; font-size:1rem;">
          Rp 0
        </div>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Keterangan / Catatan Tambahan</label>
      <input type="text" name="keterangan" class="form-control" value="<?= esc(old('keterangan', $p['keterangan'] ?? '')) ?>" placeholder="Catatan kepegawaian tambahan (opsional)">
    </div>

    <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:18px;">
      <a href="<?= site_url('pegawai') ?>" class="btn btn-secondary">Batal</a>
      <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Data Pegawai</button>
    </div>
  </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  (function () {
    function recalc() {
      var gp  = parseFloat(document.getElementById('f_gapok').value) || 0;
      var tj  = parseFloat(document.getElementById('f_tunjangan').value) || 0;
      var pjk = parseFloat(document.getElementById('f_pajak').value) || 0;
      var iwp = parseFloat(document.getElementById('f_iwp').value) || 0;
      var pot = parseFloat(document.getElementById('f_potongan').value) || 0;
      var net = (gp + tj) - (pjk + iwp + pot);
      document.getElementById('f_bersih').textContent = 'Rp ' + Math.round(net).toLocaleString('id-ID');
    }

    document.querySelectorAll('.calc-input').forEach(function (el) {
      el.addEventListener('input', recalc);
    });

    document.getElementById('btnAutoTax').addEventListener('click', function () {
      var gp   = parseFloat(document.getElementById('f_gapok').value) || 0;
      var tj   = parseFloat(document.getElementById('f_tunjangan').value) || 0;
      var ptkp = document.getElementById('f_ptkp').value || 'TK/0';
      var pot  = parseFloat(document.getElementById('f_potongan').value) || 0;

      var url = '<?= site_url('pegawai/preview-tax') ?>?gapok=' + encodeURIComponent(gp)
              + '&tunjangan=' + encodeURIComponent(tj)
              + '&ptkp=' + encodeURIComponent(ptkp)
              + '&potongan=' + encodeURIComponent(pot);

      fetch(url, { headers: { 'Accept': 'application/json' } })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.success) return;
          var d = res.data;
          document.getElementById('f_pajak').value = d.pajak;
          document.getElementById('f_iwp').value = d.iwp;
          var banner = document.getElementById('taxInfoBanner');
          banner.style.display = 'block';
          banner.textContent = 'Kalkulasi TER Kategori ' + d.kategori_ter + ' (Tarif ' + d.tarif_ter_persen + '% dari Bruto Rp '
            + Math.round(d.bruto).toLocaleString('id-ID') + '): PPh 21 = Rp ' + Math.round(d.pajak).toLocaleString('id-ID')
            + ' · IWP/BPJS 1% = Rp ' + Math.round(d.iwp).toLocaleString('id-ID');
          recalc();
        });
    });

    var stSelect = document.getElementById('f_status_aktif');
    var pensiunWrap = document.getElementById('wrap_pensiun_form');
    if (stSelect && pensiunWrap) {
      stSelect.addEventListener('change', function () {
        pensiunWrap.style.display = this.value === 'Pensiun/BUP' ? 'block' : 'none';
      });
    }

    recalc();
  })();
</script>
<?= $this->endSection() ?>
