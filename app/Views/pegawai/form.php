<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $p          = $pegawai ?? [];
  $umrVal     = (float) ($umrAcuan ?? 3725000);
  $umrIwpMin  = (int) round($umrVal * 0.01); // 37.250
  $curIdSkpd  = (int) old('idskpd', $p['idskpd'] ?? ($userSkpdId ?? 0));
  $curNip     = (string) old('nip', $p['nip'] ?? '');
  $curJk      = (string) old('jk', $p['jk'] ?? (\App\Libraries\TaxCalculator::resolveGenderFromNip($curNip) ?? 'LAKI - LAKI'));
  $curIjazah  = (string) old('tk_ijazah', $p['tk_ijazah'] ?? 'SMA/SMK');
  $curGolru   = (string) old('golru', $p['golru'] ?? (\App\Libraries\TaxCalculator::resolveGolruFromIjazah($curIjazah) ?? 'V'));
  $curJabatan = (string) old('jabatan', $p['jabatan'] ?? '');
  $curJnsJab  = (string) old('jenis_jabatan', $p['jenis_jabatan'] ?? 'PELAKSANA');
  $curUpt     = (string) old('upt', $p['upt'] ?? '');
  $curSatker  = ltrim((string) old('satker', $p['satker'] ?? ''), '- ');
  $curPend    = (string) old('nm_pendidikan', $p['nm_pendidikan'] ?? '');
?>

<style>
  /* Custom Searchable Dropdown (Combobox) */
  .ss-wrapper {
    position: relative;
    width: 100%;
  }
  .ss-trigger {
    width: 100%;
    min-height: 39px;
    padding: 7px 32px 7px 12px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    color: var(--text);
    font-size: 0.85rem;
    text-align: left;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
    user-select: none;
  }
  .ss-trigger:hover {
    border-color: var(--primary);
  }
  .ss-wrapper.open .ss-trigger {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
  }
  .ss-trigger-text {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    flex: 1;
  }
  .ss-trigger-text.placeholder {
    color: var(--text-3);
  }
  .ss-arrow {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-3);
    font-size: 0.78rem;
    pointer-events: none;
    transition: transform 0.15s ease;
  }
  .ss-wrapper.open .ss-arrow {
    transform: translateY(-50%) rotate(180deg);
  }
  .ss-dropdown {
    display: none;
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    right: 0;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.16);
    z-index: 999;
    overflow: hidden;
  }
  .ss-wrapper.open .ss-dropdown {
    display: block;
  }
  .ss-search-box {
    padding: 8px;
    background: var(--field);
    border-bottom: 1px solid var(--border);
    position: sticky;
    top: 0;
    z-index: 2;
  }
  .ss-search-input {
    width: 100%;
    padding: 6px 10px 6px 30px;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 0.82rem;
    background: var(--surface);
    color: var(--text);
    outline: none;
  }
  .ss-search-input:focus {
    border-color: var(--primary);
  }
  .ss-search-icon {
    position: absolute;
    left: 17px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-3);
    font-size: 0.8rem;
    pointer-events: none;
  }
  .ss-options {
    max-height: 240px;
    overflow-y: auto;
    padding: 4px 0;
  }
  .ss-option {
    padding: 7px 12px;
    font-size: 0.82rem;
    color: var(--text);
    cursor: pointer;
    line-height: 1.35;
  }
  .ss-option:hover,
  .ss-option.active {
    background: var(--accent-soft);
    color: var(--accent);
    font-weight: 600;
  }
  .ss-option.selected {
    background: rgba(37, 99, 235, 0.1);
    color: var(--primary);
    font-weight: 700;
  }
  .ss-group-label {
    padding: 5px 12px 3px;
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    color: var(--text-3);
    background: var(--field);
    letter-spacing: 0.4px;
  }
  .ss-empty {
    padding: 12px;
    text-align: center;
    font-size: 0.8rem;
    color: var(--text-3);
  }
</style>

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
    <?php
      $isSuperadminOnly = (($currentUser['role'] ?? '') === 'superadmin');
      $lockMasterEdit   = ! empty($p['id']) && ! $isSuperadminOnly;
    ?>
    <h3 style="font-size:1rem; font-weight:700; margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px;">
      <span><i class="bi bi-person-vcard"></i> 1. Identitas &amp; Unit Kerja Pegawai</span>
      <?php if ($lockMasterEdit): ?>
        <span style="font-size:0.74rem; font-weight:600; color:var(--warning); background:rgba(245, 158, 11, 0.12); padding:3px 9px; border-radius:999px;">
          <i class="bi bi-shield-lock-fill"></i> Identitas Pokok &amp; Unit Kerja Terkunci (Khusus Superadmin)
        </span>
      <?php endif; ?>
    </h3>

    <?php if (! empty($canFilterSkpd)): ?>
    <div class="form-group">
      <label class="form-label">SKPD / Unit Kerja Penempatan <span style="color:var(--error);">*</span></label>
      <select name="idskpd" id="f_idskpd" class="form-select searchable-select" data-search-placeholder="Ketik nama atau kode SKPD untuk mencari..." required>
        <option value="">-- Pilih atau Ketik Nama SKPD / Sub-Unit --</option>
        <?php foreach ($skpdList as $s): ?>
          <option value="<?= (int) $s['id_skpd'] ?>"
                  data-sumber-dana="<?= esc($s['sumber_dana'] ?? 'APBD') ?>"
                  <?= $curIdSkpd === (int) $s['id_skpd'] ? 'selected' : '' ?>>
            <?= esc($s['label_hirarki'] ?? ($s['kode_skpd'] . ' — ' . $s['nama_skpd'])) ?> [<?= esc($s['sumber_dana'] ?? 'APBD') ?>]
          </option>
        <?php endforeach; ?>
      </select>
      <div style="font-size:0.73rem; color:var(--text-3); margin-top:3px;">
        <i class="bi bi-search"></i> Klik kolom di atas lalu ketik nama SKPD untuk mencari cepat.
      </div>
    </div>
    <?php else: ?>
      <input type="hidden" name="idskpd" id="f_idskpd" value="<?= (int) $curIdSkpd ?>">
    <?php endif; ?>

    <div class="grid-3">
      <div class="form-group">
        <label class="form-label">NIP PPPK-PW <span style="color:var(--error);">*</span></label>
        <?php if (! empty($p['id'])): ?>
          <div style="display:flex; gap:6px;">
            <input type="text" name="nip" id="f_nip" class="form-control" readonly value="<?= esc($curNip) ?>" style="background:var(--field); font-weight:700; cursor:not-allowed;" title="NIP terkunci. Gunakan tombol Koreksi NIP untuk memperbarui NIP.">
            <?php if (! empty($isSuper)): ?>
              <a href="<?= site_url('pegawai/koreksi-nip?id=' . $p['id']) ?>" class="btn btn-warning" style="white-space:nowrap;" title="Koreksi NIP resmi berdasar SK BKN">
                <i class="bi bi-person-vcard"></i> Koreksi NIP
              </a>
            <?php endif; ?>
          </div>
          <div style="font-size:0.73rem; color:var(--text-3); margin-top:3px;">
            <i class="bi bi-lock-fill" style="color:var(--warning);"></i> NIP terkunci demi integritas historis realisasi belanja. Koreksi NIP diproses melalui fitur <strong>Koreksi NIP</strong>.
          </div>
        <?php else: ?>
          <input type="text" name="nip" id="f_nip" class="form-control" required maxlength="20" value="<?= esc($curNip) ?>" placeholder="Contoh: 199205142025211001 (18 digit)">
          <div style="font-size:0.73rem; color:var(--text-3); margin-top:3px;">
            <i class="bi bi-info-circle"></i> Digit ke-4 dari belakang otomatis menentukan Jenis Kelamin (<code>1</code> = Laki-Laki, <code>2</code> = Perempuan).
          </div>
        <?php endif; ?>
      </div>
      <div class="form-group">
        <label class="form-label">Nama Lengkap (Beserta Gelar) <span style="color:var(--error);">*</span> <?= $lockMasterEdit ? '<i class="bi bi-lock-fill" style="color:var(--warning); font-size:0.75rem;" title="Hanya dapat diubah oleh Superadmin"></i>' : '' ?></label>
        <input type="text" name="nama" id="f_nama" class="form-control" required <?= $lockMasterEdit ? 'readonly style="background:var(--field); cursor:not-allowed;" title="Nama Lengkap hanya dapat diubah oleh Superadmin"' : '' ?> value="<?= esc(old('nama', $p['nama'] ?? '')) ?>" placeholder="Nama lengkap pegawai">
      </div>
      <div class="form-group">
        <label class="form-label">NIK KTP</label>
        <input type="text" name="nik" class="form-control" maxlength="16" value="<?= esc(old('nik', $p['nik'] ?? '')) ?>" placeholder="16 digit NIK">
      </div>
    </div>

    <div class="grid-4">
      <div class="form-group">
        <label class="form-label">Tempat Lahir <?= $lockMasterEdit ? '<i class="bi bi-lock-fill" style="color:var(--warning); font-size:0.75rem;" title="Hanya dapat diubah oleh Superadmin"></i>' : '' ?></label>
        <input type="text" name="tempat_lahir" class="form-control" <?= $lockMasterEdit ? 'readonly style="background:var(--field); cursor:not-allowed;" title="Tempat Lahir hanya dapat diubah oleh Superadmin"' : '' ?> value="<?= esc(old('tempat_lahir', $p['tempat_lahir'] ?? '')) ?>" placeholder="Kota/Kabupaten tempat lahir">
      </div>
      <div class="form-group">
        <label class="form-label">Tanggal Lahir <?= $lockMasterEdit ? '<i class="bi bi-lock-fill" style="color:var(--warning); font-size:0.75rem;" title="Hanya dapat diubah oleh Superadmin"></i>' : '' ?></label>
        <input type="date" name="tgl_lahir" id="f_tgl_lahir" class="form-control" <?= $lockMasterEdit ? 'readonly style="background:var(--field); cursor:not-allowed;" title="Tanggal Lahir hanya dapat diubah oleh Superadmin"' : '' ?> value="<?= esc(old('tgl_lahir', $p['tgl_lahir'] ?? '')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Usia BUP (Tahun)</label>
        <?php $sysBupDef = default_usia_bup($sysSettings ?? []); ?>
        <input type="number" name="usia_bup" id="f_usia_bup" class="form-control" min="40" max="75" value="<?= esc(old('usia_bup', $p['usia_bup'] ?? '')) ?>" placeholder="Default <?= (int) $sysBupDef ?> thn">
        <div style="font-size:0.71rem; color:var(--text-3); margin-top:3px;">Kosongkan untuk default sistem (<?= (int) $sysBupDef ?> thn); isi misal 60 jika jabatan fungsional.</div>
      </div>
      <div class="form-group">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jk" id="f_jk" class="form-select">
          <option value="LAKI - LAKI" <?= $curJk === 'LAKI - LAKI' ? 'selected' : '' ?>>LAKI - LAKI (Kode NIP: 1)</option>
          <option value="PEREMPUAN" <?= $curJk === 'PEREMPUAN' ? 'selected' : '' ?>>PEREMPUAN (Kode NIP: 2)</option>
        </select>
        <div id="nipGenderHint" style="font-size:0.72rem; color:#059669; margin-top:3px; font-weight:600; display:none;"></div>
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
        <?php
          $origStatus     = (string) ($p['status_aktif'] ?? 'Aktif');
          $stAkt          = old('status_aktif', $origStatus);
          $lockReactivate = ! empty($p['id']) && $origStatus !== 'Aktif' && ! $isSuperadminOnly;
          $stBadgeClass   = $origStatus === 'Aktif' ? 'badge-success' : ($origStatus === 'Pensiun/BUP' ? 'badge-danger' : 'badge-warning');
        ?>
        <?php if (! empty($p['id'])): ?>
          <input type="hidden" name="status_aktif" id="f_status_aktif" value="<?= esc($origStatus) ?>">
          <div style="display:flex; gap:6px; align-items:stretch;">
            <div class="form-control" style="flex:1; display:flex; align-items:center; justify-content:space-between; background:var(--surface); min-height:38px; <?= ! empty($canMutasi) ? 'cursor:pointer;' : '' ?>" <?= ! empty($canMutasi) ? 'onclick="openFormMutasiModal()"' : '' ?>>
              <span class="badge <?= $stBadgeClass ?>" style="font-size:0.78rem;"><?= esc($origStatus) ?></span>
              <?php if (! empty($canMutasi)): ?>
                <span style="font-size:0.74rem; color:var(--accent); font-weight:600;"><i class="bi bi-arrow-left-right"></i> Ubah</span>
              <?php endif; ?>
            </div>
            <?php if (! empty($canMutasi)): ?>
              <button type="button" class="btn btn-secondary btn-sm" onclick="openFormMutasiModal()" title="Mutasi SKPD / Ubah Status Keaktifan" style="white-space:nowrap;">
                <i class="bi bi-arrow-left-right"></i> Mutasi / Status
              </button>
            <?php endif; ?>
          </div>
          <div style="font-size:0.71rem; color:var(--text-3); margin-top:3px;">
            <?php if ($lockReactivate): ?>
              <span style="color:var(--warning);"><i class="bi bi-shield-lock-fill"></i> Status <strong><?= esc($origStatus) ?></strong> hanya dapat diaktifkan kembali oleh <strong>Superadmin</strong>.</span>
            <?php else: ?>
              Klik untuk membuka pop-out <strong>Mutasi SKPD / Ubah Status Keaktifan</strong>.
            <?php endif; ?>
          </div>
        <?php else: ?>
          <select name="status_aktif" id="f_status_aktif" class="form-select">
            <?php foreach (['Aktif', 'Mutasi', 'Pensiun/BUP', 'PPPK Penuh Waktu', 'Mengundurkan Diri', 'Nonaktif'] as $st): ?>
              <option value="<?= $st ?>" <?= $stAkt === $st ? 'selected' : '' ?>><?= $st ?></option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>
      </div>
      <div class="form-group">
        <label class="form-label">Sumber Dana <span style="color:var(--error);">*</span> <?= $lockMasterEdit ? '<i class="bi bi-lock-fill" style="color:var(--warning); font-size:0.75rem;" title="Hanya dapat diubah oleh Superadmin"></i>' : '' ?></label>
        <?php $sdVal = old('sumber_dana', $p['sumber_dana'] ?? 'APBD'); ?>
        <?php if ($lockMasterEdit): ?>
          <input type="hidden" name="sumber_dana" value="<?= esc($sdVal) ?>">
        <?php endif; ?>
        <select name="<?= $lockMasterEdit ? '_sumber_dana_ro' : 'sumber_dana' ?>" id="f_sumber_dana" class="form-select" <?= $lockMasterEdit ? 'disabled' : '' ?> style="font-weight:700; <?= $lockMasterEdit ? 'background:var(--field); cursor:not-allowed;' : '' ?>">
          <option value="APBD" <?= $sdVal === 'APBD' ? 'selected' : '' ?>>APBD (Kas Daerah)</option>
          <option value="BLUD" <?= $sdVal === 'BLUD' ? 'selected' : '' ?>>BLUD (Layanan RSUD)</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Golongan / Ruang <span style="color:var(--error);">*</span> <?= $lockMasterEdit ? '<i class="bi bi-lock-fill" style="color:var(--warning); font-size:0.75rem;" title="Hanya dapat diubah oleh Superadmin"></i>' : '' ?></label>
        <?php if ($lockMasterEdit): ?>
          <input type="hidden" name="golru" value="<?= esc($curGolru) ?>">
        <?php endif; ?>
        <select name="<?= $lockMasterEdit ? '_golru_ro' : 'golru' ?>" id="f_golru" class="form-select" <?= $lockMasterEdit ? 'disabled style="background:var(--field); cursor:not-allowed;"' : 'required' ?>>
          <?php foreach ($golruOptions as $gCode => $gLabel): ?>
            <option value="<?= esc($gCode) ?>" <?= strcasecmp($curGolru, $gCode) === 0 ? 'selected' : '' ?>>
              <?= esc($gLabel) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <!-- Keterangan Ketentuan Golongan PPPK -->
    <div style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:10px 14px; margin-bottom:14px; font-size:0.76rem; color:var(--text-2); line-height:1.45;">
      <div style="font-weight:700; color:var(--text); margin-bottom:4px;">
        <i class="bi bi-mortarboard-fill" style="color:var(--primary);"></i> Ketentuan Penyetaraan Golongan / Ruang Berdasarkan Jenjang Pendidikan:
      </div>
      <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:3px 16px;">
        <div>&bull; <strong>Golongan I:</strong> Lulusan Sekolah Dasar (SD)</div>
        <div>&bull; <strong>Golongan IV:</strong> Lulusan Sekolah Menengah Pertama (SMP)</div>
        <div>&bull; <strong>Golongan V:</strong> Lulusan SMA/SMK / Diploma I (D1) — <em>Teknis/Administrasi Pemula</em></div>
        <div>&bull; <strong>Golongan VI &amp; VII:</strong> Lulusan D2 (Gol. VI) s/d D3 (Gol. VII) — <em>Tenaga Terampil</em></div>
        <div>&bull; <strong>Golongan IX:</strong> Lulusan Sarjana (S1) / Diploma IV (D4) — <em>Ahli Pertama</em></div>
        <div>&bull; <strong>Golongan X &amp; XI:</strong> Lulusan Magister S2 (Gol. X) / Doktor S3 (Gol. XI)</div>
      </div>
    </div>

    <div class="grid-3">
      <div class="form-group">
        <label class="form-label">Nama Jabatan <span style="color:var(--error);">*</span> <?= $lockMasterEdit ? '<i class="bi bi-lock-fill" style="color:var(--warning); font-size:0.75rem;" title="Hanya dapat diubah oleh Superadmin"></i>' : '' ?></label>
        <?php if ($lockMasterEdit): ?>
          <input type="hidden" name="jabatan" value="<?= esc($p['jabatan'] ?? $curJabatan) ?>">
        <?php endif; ?>
        <select name="<?= $lockMasterEdit ? '_jabatan_ro' : 'jabatan' ?>" id="f_jabatan" class="form-select searchable-select" data-search-placeholder="Ketik nama jabatan untuk mencari..." <?= $lockMasterEdit ? 'disabled' : 'required' ?>>
          <option value="">-- Pilih Nama Jabatan --</option>
          <?php foreach ($jabatanList as $jb): ?>
            <option value="<?= esc($jb) ?>" <?= strcasecmp($curJabatan, $jb) === 0 ? 'selected' : '' ?>><?= esc($jb) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Jenis Jabatan</label>
        <select name="jenis_jabatan" id="f_jenis_jabatan" class="form-select">
          <?php foreach ($jenisJabatanList as $jj): ?>
            <option value="<?= esc($jj) ?>" <?= strcasecmp($curJnsJab, $jj) === 0 ? 'selected' : '' ?>><?= esc($jj) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">UPT / Bidang / Cabang Dinas <?= $lockMasterEdit ? '<i class="bi bi-lock-fill" style="color:var(--warning); font-size:0.75rem;" title="Hanya dapat diubah oleh Superadmin"></i>' : '' ?></label>
        <?php if ($lockMasterEdit): ?>
          <input type="hidden" name="upt" value="<?= esc($p['upt'] ?? $curUpt) ?>">
        <?php endif; ?>
        <select name="<?= $lockMasterEdit ? '_upt_ro' : 'upt' ?>" id="f_upt" class="form-select searchable-select" data-search-placeholder="Ketik nama UPT / Bidang / Sekolah..." <?= $lockMasterEdit ? 'disabled' : '' ?>>
          <option value="">-- Induk SKPD / Tanpa UPT Khusus --</option>
          <?php foreach ($uptList as $up): ?>
            <option value="<?= esc($up) ?>" <?= strcasecmp($curUpt, $up) === 0 ? 'selected' : '' ?>><?= esc($up) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="grid-3">
      <div class="form-group">
        <label class="form-label">Satuan Kerja (Satker) <?= $lockMasterEdit ? '<i class="bi bi-lock-fill" style="color:var(--warning); font-size:0.75rem;" title="Hanya dapat diubah oleh Superadmin"></i>' : '' ?></label>
        <?php if ($lockMasterEdit): ?>
          <input type="hidden" name="satker" value="<?= esc($p['satker'] ?? $curSatker) ?>">
        <?php endif; ?>
        <select name="<?= $lockMasterEdit ? '_satker_ro' : 'satker' ?>" id="f_satker" class="form-select searchable-select" data-search-placeholder="Ketik nama Sub Bagian / Seksi / Satker..." <?= $lockMasterEdit ? 'disabled' : '' ?>>
          <option value="">-- Pilih Satuan Kerja (Satker) --</option>
          <?php foreach ($satkerList as $sk): ?>
            <option value="<?= esc($sk) ?>" <?= strcasecmp($curSatker, $sk) === 0 ? 'selected' : '' ?>><?= esc($sk) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Tingkat Ijazah &amp; Pendidikan <?= $lockMasterEdit ? '<i class="bi bi-lock-fill" style="color:var(--warning); font-size:0.75rem;" title="Hanya dapat diubah oleh Superadmin"></i>' : '' ?></label>
        <?php if ($lockMasterEdit): ?>
          <input type="hidden" name="tk_ijazah" value="<?= esc($p['tk_ijazah'] ?? $curIjazah) ?>">
          <input type="hidden" name="nm_pendidikan" value="<?= esc($p['nm_pendidikan'] ?? $curPend) ?>">
        <?php endif; ?>
        <div style="display:grid; grid-template-columns:135px 1fr; gap:8px;">
          <select name="<?= $lockMasterEdit ? '_tk_ijazah_ro' : 'tk_ijazah' ?>" id="f_tk_ijazah" class="form-select" title="Tingkat Ijazah" <?= $lockMasterEdit ? 'disabled style="background:var(--field); cursor:not-allowed;"' : '' ?>>
            <option value="">-- Ijazah --</option>
            <?php foreach ($ijazahOptions as $ijCode => $ijLbl): ?>
              <option value="<?= esc($ijCode) ?>" <?= strcasecmp($curIjazah, $ijCode) === 0 ? 'selected' : '' ?>><?= esc($ijCode) ?></option>
            <?php endforeach; ?>
          </select>
          <select name="<?= $lockMasterEdit ? '_nm_pendidikan_ro' : 'nm_pendidikan' ?>" id="f_nm_pendidikan" class="form-select searchable-select" data-search-placeholder="Ketik jurusan pendidikan..." <?= $lockMasterEdit ? 'disabled' : '' ?>>
            <option value="">-- Pilih Jurusan Pendidikan --</option>
            <?php foreach ($pendidikanList as $pd): ?>
              <option value="<?= esc($pd) ?>" <?= strcasecmp($curPend, $pd) === 0 ? 'selected' : '' ?>><?= esc($pd) ?></option>
            <?php endforeach; ?>
          </select>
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
        <label class="form-label" style="color:#7f1d1d;">Unggah Berkas SK Pensiun (PDF, JPG, PNG — Maks. 2 MB)</label>
        <input type="file" name="file_sk_pensiun" class="form-control" accept=".pdf,.jpg,.jpeg,.png" onchange="if(this.files[0] && this.files[0].size > 2*1024*1024){ alert('Ukuran berkas SK Pensiun melebihi batas maksimal 2 MB.'); this.value=''; }">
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
      <i class="bi bi-bank"></i> 2. Data Rekening Penyaluran Gaji (Bank Kalsel), Pajak &amp; BPJS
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
      <div>
        <h3 style="font-size:1rem; font-weight:700; margin:0;">
          <i class="bi bi-calculator"></i> 3. Komponen Gaji &amp; Potongan Default (Per Bulan)
        </h3>
        <div style="font-size:0.76rem; color:var(--text-3); margin-top:3px;">
          Ketentuan BPJS/IWP 1%: Gaji di bawah/sama dengan UMR (<strong>Rp <?= number_format($umrVal, 0, ',', '.') ?></strong>) &rarr; IWP = <strong>Rp <?= number_format($umrIwpMin, 0, ',', '.') ?></strong>. Gaji di atas UMR &rarr; dihitung <strong>1%</strong> dari Gaji.
        </div>
      </div>
      <button type="button" class="btn btn-sm btn-secondary" id="btnAutoTax">
        <i class="bi bi-magic"></i> Hitung Otomatis PPh 21 (TER) &amp; IWP 1%
      </button>
    </div>

    <div id="taxInfoBanner" style="display:none; background:var(--accent-soft); padding:10px 14px; border-radius:var(--radius-sm); font-size:0.81rem; color:var(--accent); font-weight:600; margin-bottom:14px;"></div>

    <?php
      $curRefGajiId  = (int) old('ref_gaji_id', $p['ref_gaji_id'] ?? 0);
      $curTmtGaji    = old('tmt_gaji', $p['tmt_gaji'] ?? '');
      $curCatGaji    = old('catatan_gaji', $p['catatan_gaji'] ?? '');
      $prevTmtDb     = (string) ($p['tmt_gaji'] ?? '');
      foreach (($gajiHistory ?? []) as $ghRow) {
          if (! empty($ghRow['tmt_gaji']) && ($prevTmtDb === '' || $ghRow['tmt_gaji'] > $prevTmtDb)) {
              $prevTmtDb = (string) $ghRow['tmt_gaji'];
          }
      }
    ?>
    <div style="background:var(--field); border:1px solid var(--border); border-left:4px solid var(--accent); border-radius:var(--radius-sm); padding:14px 16px; margin-bottom:16px;">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
        <div style="font-weight:700; font-size:0.9rem; color:var(--text); display:flex; align-items:center; gap:6px;">
          <i class="bi bi-journal-check" style="color:var(--accent);"></i> Penetapan Standar Gaji &amp; Dasar SK Kontrak
        </div>
        <span class="badge" style="background:var(--accent-soft); color:var(--accent); border:1px solid rgba(79,70,229,0.22); font-size:0.74rem;">
          <i class="bi bi-shield-lock-fill"></i> Semua Mengikuti Tabel Referensi Standar Gaji
        </span>
      </div>

      <input type="hidden" name="metode_gaji" id="f_metode_gaji" value="standar">

      <div class="grid-2" style="margin-bottom:10px;">
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Metode Penetapan Gaji</label>
          <div class="form-control" style="background:var(--surface); color:var(--text); font-weight:600; display:flex; align-items:center; justify-content:space-between; min-height:38px; cursor:not-allowed;">
            <span><i class="bi bi-table" style="color:var(--accent); margin-right:6px;"></i> Ikut Tabel Referensi Standar Gaji</span>
            <i class="bi bi-lock-fill" style="color:var(--text-3); font-size:0.82rem;"></i>
          </div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Referensi Standar Gaji <span style="color:var(--error);">*</span></label>
          <?php
            $selectedRefRow = null;
            foreach (($refGajiList ?? []) as $rgItem) {
                if ((int) $rgItem['id'] === $curRefGajiId) {
                    $selectedRefRow = $rgItem;
                    break;
                }
            }
            $selectedRefLabel = $selectedRefRow
                ? ('[' . $selectedRefRow['kode_referensi'] . '] ' . $selectedRefRow['nama_referensi'] . ' — Rp ' . number_format((float) $selectedRefRow['gapok_referensi'], 0, ',', '.'))
                : '-- Pilih Referensi Standar Gaji --';
          ?>
          <input type="hidden" name="ref_gaji_id" id="f_ref_gaji_id" value="<?= $curRefGajiId > 0 ? $curRefGajiId : '' ?>">
          <div style="display:flex; gap:6px; align-items:stretch;">
            <div id="refGajiSelectedBox" class="form-control" style="flex:1; display:flex; align-items:center; justify-content:space-between; background:var(--surface); cursor:pointer; font-size:0.84rem; min-height:38px;" onclick="openRefGajiPicker()">
              <span id="refGajiSelectedText" style="color:<?= $selectedRefRow ? 'var(--text)' : 'var(--text-3)' ?>; font-weight:<?= $selectedRefRow ? '600' : '400' ?>; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                <?= esc($selectedRefLabel) ?>
              </span>
              <i class="bi bi-search" style="color:var(--accent); margin-left:8px;"></i>
            </div>
            <button type="button" class="btn btn-primary btn-sm" onclick="openRefGajiPicker()" style="white-space:nowrap;">
              <i class="bi bi-table"></i> Pilih
            </button>
            <button type="button" class="btn btn-secondary btn-sm" id="btnResetRefGaji" onclick="clearRefGajiSelection()" title="Kosongkan pilihan referensi" style="<?= $curRefGajiId > 0 ? '' : 'display:none;' ?>">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>
          <div id="refGajiRangeHint" style="font-size:0.72rem; color:var(--text-3); margin-top:4px;"></div>
        </div>
      </div>

      <div class="grid-2" style="margin-top:10px;">
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">TMT Berlaku Gaji <span style="color:var(--error);">*</span></label>
          <input type="date" name="tmt_gaji" id="f_tmt_gaji" class="form-control" value="<?= esc($curTmtGaji) ?>" <?= $prevTmtDb !== '' ? 'min="' . esc($prevTmtDb) . '"' : '' ?> required>
          <div style="font-size:0.71rem; color:var(--text-3); margin-top:3px;">
            Wajib diisi sebagai acuan tanggal mulai berlaku gaji/SK
            <?php if ($prevTmtDb !== ''): ?>
              (TMT sebelumnya: <strong><?= esc(date('d/m/Y', strtotime($prevTmtDb))) ?></strong>)
            <?php endif; ?>
          </div>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Catatan Dasar Penetapan / SK</label>
          <input type="text" name="catatan_gaji" id="f_catatan_gaji" class="form-control" value="<?= esc($curCatGaji) ?>" placeholder="Contoh: Penyesuaian SK Kontrak / Rapel">
        </div>
      </div>
    </div>

    <?php
      $autoTaxCheck = \App\Libraries\TaxCalculator::calculateComponents(
          (float) ($p['gapok'] ?? 0),
          (float) ($p['tunjangan'] ?? 0),
          (string) ($p['status_ptkp'] ?? 'TK/0'),
          (float) ($p['potongan'] ?? 0)
      );
      $savedPajakNum    = (float) ($p['pajak'] ?? 0);
      $isExistingManual = ! empty($p['id']) && abs($savedPajakNum - (float) ($autoTaxCheck['pajak'] ?? 0)) >= 1;
      $pajakManualInit  = old('pajak_manual', $isExistingManual ? number_format($savedPajakNum, 0, ',', '.') : '');
    ?>
    <!-- Ringkasan Otomatis (Read-Only) Mengikuti Tabel Referensi Standar Gaji -->
    <div id="wrap_auto_gaji_summary" style="display:block; background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:14px 16px; margin-bottom:14px;">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
        <div style="font-size:0.82rem; font-weight:700; color:var(--text);">
          <i class="bi bi-shield-check" style="color:#059669;"></i> Ringkasan Otomatis Komponen Gaji (Mengikuti Tabel Referensi &amp; UMP/UMR BPJS)
        </div>
        <span style="font-size:0.72rem; color:var(--text-3);">Read-only — ubah via Tabel Referensi di atas</span>
      </div>
      <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:10px;">
        <div style="background:var(--surface); border:1px solid var(--border); border-radius:8px; padding:9px 12px;">
          <div style="font-size:0.71rem; color:var(--text-3); font-weight:600;">Gaji Pokok</div>
          <div id="sum_gapok" style="font-size:0.95rem; font-weight:800; color:var(--text); margin-top:2px;">Rp 0</div>
        </div>
        <div style="background:var(--surface); border:1px solid var(--border); border-radius:8px; padding:9px 12px;">
          <div style="font-size:0.71rem; color:var(--text-3); font-weight:600;">PPh 21 (TER)</div>
          <div id="sum_pajak" style="font-size:0.95rem; font-weight:800; color:var(--error); margin-top:2px;">Rp 0</div>
        </div>
        <div style="background:var(--surface); border:1px solid var(--border); border-radius:8px; padding:9px 12px;">
          <div style="font-size:0.71rem; color:var(--text-3); font-weight:600;">IWP / BPJS 1%</div>
          <div id="sum_iwp" style="font-size:0.95rem; font-weight:800; color:var(--error); margin-top:2px;">Rp 0</div>
        </div>
        <div style="background:var(--success-bg); border:1px solid #a7f3d0; border-radius:8px; padding:9px 12px;">
          <div style="font-size:0.71rem; color:#065f46; font-weight:700;">Estimasi Gaji Bersih</div>
          <div id="sum_bersih" style="font-size:1rem; font-weight:900; color:var(--success); margin-top:2px;">Rp 0</div>
        </div>
      </div>
      <div id="sum_iwp_hint" style="font-size:0.73rem; color:var(--primary); font-weight:600; margin-top:8px;"></div>
      <div class="form-group" style="margin-top:12px; margin-bottom:0; padding-top:12px; border-top:1px dashed var(--border);">
        <label class="form-label" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px;">
          <span><i class="bi bi-pencil-square" style="color:var(--accent);"></i> Potongan Pajak Manual (PPh 21) <span style="font-weight:400; color:var(--text-3);">(Opsional)</span></span>
          <span id="pajakModeBadge" class="badge <?= $isExistingManual ? 'badge-warning' : 'badge-info' ?>" style="font-size:0.68rem;">
            <?= $isExistingManual ? 'Input Manual' : 'Otomatis PPh 21 TER' ?>
          </span>
        </label>
        <input type="text" inputmode="numeric" name="pajak_manual" id="f_pajak_manual" class="form-control rupiah-input" value="<?= esc($pajakManualInit) ?>" placeholder="Kosongkan untuk otomatis PPh 21 TER — isi nominal (Rp) jika ingin input pajak manual">
        <div style="font-size:0.72rem; color:var(--text-3); margin-top:3px;">
          Biarkan <strong>kosong</strong> agar sistem menghitung otomatis sesuai PPh 21 TER (PP 58/2023). Isi angka jika pegawai dikenakan potongan pajak secara manual (langsung memotong estimasi gaji bersih dan terbawa ke daftar gaji).
        </div>
      </div>
    </div>

    <!-- Nilai tersembunyi untuk kalkulasi & sinkronisasi referensi (divalidasi penuh di server) -->
    <input type="hidden" name="gapok" id="f_gapok" value="<?= (float) old('gapok', $p['gapok'] ?? 0) ?>">
    <input type="hidden" name="tunjangan" id="f_tunjangan" value="<?= (float) old('tunjangan', $p['tunjangan'] ?? 0) ?>">
    <input type="hidden" name="pajak" id="f_pajak" value="<?= (float) old('pajak', $p['pajak'] ?? 0) ?>">
    <input type="hidden" name="iwp" id="f_iwp" value="<?= (float) old('iwp', $p['iwp'] ?? 0) ?>">
    <input type="hidden" name="potongan" id="f_potongan" value="<?= (float) old('potongan', $p['potongan'] ?? 0) ?>">

    <div class="grid-2">
      <div class="form-group">
        <label class="form-label">Keterangan / Catatan Kepegawaian Tambahan</label>
        <input type="text" name="keterangan" class="form-control" value="<?= esc(old('keterangan', $p['keterangan'] ?? '')) ?>" placeholder="Catatan kepegawaian tambahan (opsional)">
      </div>
      <?php if (! empty($p['id'])): ?>
      <div class="form-group">
        <label class="form-label"><i class="bi bi-clock-history" style="color:var(--accent);"></i> Catatan / Alasan Perubahan Gaji (Tercatat di Riwayat)</label>
        <input type="text" name="alasan_ubah_gaji" class="form-control" value="<?= esc(old('alasan_ubah_gaji', '')) ?>" placeholder="Contoh: Penyesuaian SK Kontrak Baru / Perubahan PTKP">
      </div>
      <?php endif; ?>
    </div>

    <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:18px;">
      <a href="<?= site_url('pegawai') ?>" class="btn btn-secondary">Batal</a>
      <?php if ((! empty($p['id']) && $canAction('edit', 'pegawai')) || (empty($p['id']) && $canAction('create', 'pegawai'))): ?>
      <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Data Pegawai</button>
      <?php endif; ?>
    </div>
  </div>

  <?php if (! empty($p['id'])): ?>
  <!-- Card 4: Riwayat Perubahan Gaji (Audit Trail) -->
  <div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:14px; padding-bottom:10px; border-bottom:1px solid var(--border);">
      <div>
        <h3 style="font-size:1rem; font-weight:700; margin:0;">
          <i class="bi bi-clock-history" style="color:var(--accent);"></i> 4. Riwayat Perubahan Gaji (Audit Trail)
        </h3>
        <div style="font-size:0.76rem; color:var(--text-3); margin-top:2px;">
          Mencatat setiap perubahan nominal gaji pokok, pajak, IWP, metode penetapan, maupun sinkronisasi referensi secara otomatis.
        </div>
      </div>
      <span class="badge badge-info"><?= count($gajiHistory ?? []) ?> Catatan</span>
    </div>

    <?php if (empty($gajiHistory)): ?>
      <div style="padding:18px; text-align:center; color:var(--text-3); font-size:0.84rem; background:var(--field); border-radius:var(--radius-sm);">
        Belum ada riwayat perubahan gaji yang tercatat sejak fitur riwayat aktif. Perubahan gaji berikutnya akan otomatis terekam di sini.
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Waktu</th>
              <th>Sumber / Metode</th>
              <th class="text-right">Gaji Pokok (Lama &rarr; Baru)</th>
              <th>Catatan / Alasan &amp; No. SK</th>
              <th>Diubah Oleh</th>
              <?php if (! empty($isAdminGajiRole)): ?>
                <th class="text-center">Aksi Admin</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($gajiHistory as $gh): ?>
              <tr>
                <td style="white-space:nowrap; font-size:0.78rem; color:var(--text-2);">
                  <?= esc(date('d/m/Y H:i', strtotime($gh['created_at']))) ?>
                </td>
                <td>
                  <?php if (($gh['sumber_aksi'] ?? '') === 'SYNC_REFERENSI'): ?>
                    <span class="badge badge-info" style="font-size:0.7rem;">Sync Referensi</span>
                  <?php elseif (($gh['sumber_aksi'] ?? '') === 'INISIALISASI'): ?>
                    <span class="badge badge-success" style="font-size:0.7rem;">Penetapan Awal</span>
                  <?php else: ?>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Edit Form</span>
                  <?php endif; ?>
                  <div style="font-size:0.72rem; color:var(--text-3); margin-top:3px;">
                    <?= ($gh['metode_baru'] ?? 'standar') === 'sk_individu' ? 'SK Individu' : 'Standar Ref' ?>
                    <?php if (! empty($gh['kode_ref_baru'])): ?>
                      (<code><?= esc($gh['kode_ref_baru']) ?></code>)
                    <?php endif; ?>
                  </div>
                </td>
                <td class="text-right" style="font-size:0.8rem;">
                  <?php if ((float) $gh['gapok_lama'] > 0 && (float) $gh['gapok_lama'] !== (float) $gh['gapok_baru']): ?>
                    <span style="color:var(--text-3); text-decoration:line-through;">Rp <?= number_format((float) $gh['gapok_lama'], 0, ',', '.') ?></span>
                    &rarr;
                  <?php endif; ?>
                  <strong style="color:var(--text);">Rp <?= number_format((float) $gh['gapok_baru'], 0, ',', '.') ?></strong>
                </td>
                <td style="font-size:0.79rem;">
                  <div><?= esc($gh['alasan_perubahan'] ?: '-') ?></div>
                  <?php if (! empty($gh['tmt_gaji'])): ?>
                    <div style="font-size:0.72rem; color:var(--success); font-weight:600;">TMT Berlaku: <?= esc(date('d/m/Y', strtotime($gh['tmt_gaji']))) ?></div>
                  <?php endif; ?>
                  <?php if (! empty($gh['no_sk_gaji'])): ?>
                    <div style="font-size:0.72rem; color:var(--accent);">No. SK: <?= esc($gh['no_sk_gaji']) ?></div>
                  <?php endif; ?>
                </td>
                <td style="font-size:0.78rem; color:var(--text-2);">
                  <?= esc($gh['changed_by_name'] ?: 'Sistem') ?>
                </td>
                <?php if (! empty($isAdminGajiRole)): ?>
                  <td class="text-center" style="white-space:nowrap;">
                    <button type="button" class="btn btn-sm btn-secondary" title="Koreksi Riwayat Gaji" onclick='openGajiLogModal(<?= json_encode([
                        'id'               => (int) $gh['id'],
                        'tmt_gaji'         => $gh['tmt_gaji'] ?? '',
                        'no_sk_gaji'       => $gh['no_sk_gaji'] ?? '',
                        'gapok_baru'       => (float) $gh['gapok_baru'],
                        'tunjangan_baru'   => (float) $gh['tunjangan_baru'],
                        'alasan_perubahan' => $gh['alasan_perubahan'] ?? '',
                    ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                      <i class="bi bi-pencil-square"></i> Ubah
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" title="Hapus Catatan Riwayat" onclick="deleteGajiLog(<?= (int) $gh['id'] ?>)">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </td>
                <?php endif; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</form>

<?php if (! empty($p['id']) && ! empty($isAdminGajiRole)): ?>
<!-- Form Hapus Log Gaji (Khusus Admin) -->
<form id="gajiLogDeleteForm" method="post" style="display:none;">
  <?= csrf_field() ?>
</form>

<!-- Modal Koreksi Riwayat Perubahan Gaji (Khusus Admin) -->
<div class="modal-backdrop" id="gajiLogEditModal" style="z-index:1060;">
  <div class="modal-box" style="max-width:540px; width:95%;">
    <div class="modal-header">
      <div class="modal-title"><i class="bi bi-pencil-square" style="color:var(--accent);"></i> Koreksi Riwayat Perubahan Gaji</div>
      <button type="button" class="btn btn-sm btn-secondary" onclick="closeGajiLogModal()"><i class="bi bi-x-lg"></i></button>
    </div>
    <form id="gajiLogEditForm" method="post">
      <?= csrf_field() ?>
      <div class="modal-body">
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">TMT Berlaku Gaji</label>
            <input type="date" name="tmt_gaji" id="gl_tmt" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Nomor SK (Opsional)</label>
            <input type="text" name="no_sk_gaji" id="gl_sk" class="form-control" placeholder="Nomor SK Kontrak">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Gaji Pokok (Rp)</label>
          <input type="text" inputmode="numeric" name="gapok_baru" id="gl_gapok" class="form-control rupiah-input" required>
        </div>
        <input type="hidden" name="tunjangan_baru" id="gl_tunj" value="0">
        <div class="form-group">
          <label class="form-label">Catatan / Alasan Koreksi</label>
          <input type="text" name="alasan_perubahan" id="gl_alasan" class="form-control" required>
        </div>
        <label style="display:flex; align-items:center; gap:8px; font-size:0.82rem; cursor:pointer;">
          <input type="checkbox" name="sync_to_pegawai" value="1" checked>
          <span>Sinkronkan koreksi ini ke data gaji aktif pegawai (TMT, Gapok, Pajak &amp; IWP)</span>
        </label>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeGajiLogModal()">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Koreksi</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- Modal Popout Tabel Pemilih Referensi Standar Gaji -->
<div class="modal-backdrop" id="refGajiPickerModal" style="z-index:1050;">
  <div class="modal-box" style="max-width:920px; width:96%;">
    <div class="modal-header">
      <div>
        <div class="modal-title"><i class="bi bi-table" style="color:var(--accent);"></i> Pilih Referensi Standar Gaji PPPK-PW</div>
        <div style="font-size:0.76rem; color:var(--text-3);">Cari berdasarkan kode, nama standar, golongan, jabatan, atau nominal gaji</div>
      </div>
      <button type="button" class="btn btn-sm btn-secondary" onclick="closeRefGajiPicker()"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="modal-body" style="padding:16px 20px;">
      <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
        <div style="flex:1; min-width:240px; position:relative;">
          <input type="text" id="refPickerSearch" class="form-control" placeholder="Ketik kata kunci pencarian (misal: Gol IX, 2500000, Guru, APBD, REF-001)..." autofocus>
        </div>
        <select id="refPickerGolFilter" class="form-select" style="width:auto; min-width:150px;">
          <option value="">Semua Golongan</option>
          <?php foreach ($golruOptions as $gCode => $gLabel): ?>
            <option value="<?= esc($gCode) ?>">Gol. <?= esc($gCode) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="table-wrap" style="max-height:420px; overflow-y:auto; border:1px solid var(--border); border-radius:var(--radius-sm);">
        <table class="table" id="refPickerTable" style="margin:0;">
          <thead style="position:sticky; top:0; z-index:2; background:var(--surface);">
            <tr>
              <th>Kode</th>
              <th>Nama Standar &amp; Jabatan</th>
              <th>Gol</th>
              <th>Dana</th>
              <th class="text-right">Gaji Pokok</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($refGajiList)): ?>
              <tr><td colspan="6" class="text-center" style="padding:24px; color:var(--text-3);">Belum ada item Referensi Standar Gaji yang aktif.</td></tr>
            <?php else: ?>
              <?php foreach ($refGajiList as $rg): ?>
                <?php
                  $searchStr = strtolower(
                      ($rg['kode_referensi'] ?? '') . ' ' .
                      ($rg['nama_referensi'] ?? '') . ' ' .
                      ($rg['golru'] ?? '') . ' ' .
                      ($rg['jabatan'] ?? '') . ' ' .
                      ($rg['sumber_dana'] ?? 'SEMUA') . ' ' .
                      (int) ($rg['gapok_referensi'] ?? 0) . ' ' .
                      number_format((float) ($rg['gapok_referensi'] ?? 0), 0, ',', '.')
                  );
                ?>
                <tr class="ref-picker-row"
                    data-id="<?= (int) $rg['id'] ?>"
                    data-gol="<?= esc(strtoupper((string) ($rg['golru'] ?? ''))) ?>"
                    data-search="<?= esc($searchStr) ?>">
                  <td><code><?= esc($rg['kode_referensi']) ?></code></td>
                  <td>
                    <div style="font-weight:700; font-size:0.83rem; color:var(--text);"><?= esc($rg['nama_referensi']) ?></div>
                    <?php if (! empty($rg['jabatan'])): ?>
                      <div style="font-size:0.74rem; color:var(--text-3);"><?= esc($rg['jabatan']) ?></div>
                    <?php endif; ?>
                    <?php if (! empty($rg['batas_min']) || ! empty($rg['batas_maks'])): ?>
                      <div style="font-size:0.71rem; color:var(--text-3);">
                        Plafon SK: Rp <?= number_format((float) ($rg['batas_min'] ?? 0), 0, ',', '.') ?> s/d <?= ! empty($rg['batas_maks']) ? 'Rp ' . number_format((float) $rg['batas_maks'], 0, ',', '.') : 'Bebas' ?>
                      </div>
                    <?php endif; ?>
                  </td>
                  <td><?= ! empty($rg['golru']) ? '<span class="badge badge-info">Gol ' . esc($rg['golru']) . '</span>' : '<span style="color:var(--text-3);">-</span>' ?></td>
                  <td><span class="badge" style="background:var(--field); color:var(--text-2); border:1px solid var(--border);"><?= esc($rg['sumber_dana'] ?? 'SEMUA') ?></span></td>
                  <td class="text-right" style="font-weight:700; white-space:nowrap;">Rp <?= number_format((float) $rg['gapok_referensi'], 0, ',', '.') ?></td>
                  <td class="text-center">
                    <button type="button" class="btn btn-sm btn-primary" onclick='selectRefGajiRow(<?= json_encode([
                        'id'        => (int) $rg['id'],
                        'kode'      => $rg['kode_referensi'],
                        'nama'      => $rg['nama_referensi'],
                        'gapok'     => (float) $rg['gapok_referensi'],
                        'tunjangan' => (float) $rg['tunjangan_referensi'],
                        'min'       => (float) ($rg['batas_min'] ?? 0),
                        'max'       => (float) ($rg['batas_maks'] ?? 0),
                    ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                      <i class="bi bi-check2"></i> Pilih
                    </button>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="modal-footer" style="justify-content:space-between;">
      <span id="refPickerCountInfo" style="font-size:0.78rem; color:var(--text-3);">Menampilkan <?= count($refGajiList ?? []) ?> referensi</span>
      <button type="button" class="btn btn-secondary" onclick="closeRefGajiPicker()">Tutup</button>
    </div>
  </div>
</div>

<?php if (! empty($p['id']) && ! empty($canMutasi)): ?>
<!-- Modal Mutasi SKPD / Ubah Status Keaktifan (Langsung dari Halaman Edit Pegawai) -->
<div class="modal-backdrop" id="mutasiModal">
  <div class="modal-box" style="max-width:560px;">
    <form id="mutasiForm" action="<?= site_url('pegawai/mutasi') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="pegawai_id" id="mut_id" value="<?= (int) $p['id'] ?>">
      <div class="modal-header">
        <span><i class="bi bi-arrow-left-right"></i> Mutasi SKPD / Ubah Status Keaktifan</span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('mutasiModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:10px 14px; margin-bottom:14px;">
          <div style="font-weight:700;" id="mut_nama"><?= esc(($p['nama'] ?? '-') . ' (' . ($p['nip'] ?? '-') . ')') ?></div>
          <div style="font-size:0.78rem; color:var(--text-3);" id="mut_info">SKPD Saat Ini: <?= esc($p['skpd'] ?? '-') ?> · Status: <?= esc($p['status_aktif'] ?? 'Aktif') ?></div>
        </div>

        <div class="form-group">
          <label class="form-label">Jenis Perubahan <span style="color:var(--error);">*</span></label>
          <select name="jenis_perubahan" id="mut_jenis" class="form-select" onchange="syncMutasiForm()">
            <option value="Perubahan Status" selected>Perubahan Status Keaktifan (Pensiun/BUP / Berhenti / PPPK Penuh Waktu)</option>
          </select>
        </div>

        <div class="form-group" id="wrap_mut_skpd" style="display:none;">
          <label class="form-label">SKPD / Sub-Unit Tujuan <span style="color:var(--error);">*</span></label>
          <select name="ke_skpd_id" id="mut_ke_skpd" class="form-select">
            <option value="">-- Pilih SKPD / Unit Kerja Tujuan --</option>
            <?php foreach (($allSkpdList ?? []) as $s): ?>
              <option value="<?= (int) $s['id_skpd'] ?>" <?= (int) ($p['idskpd'] ?? 0) === (int) $s['id_skpd'] ? 'selected' : '' ?>>
                <?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group" id="wrap_mut_status">
          <label class="form-label">Status Keaktifan Baru <span style="color:var(--error);">*</span></label>
          <select name="status_baru" id="mut_status" class="form-select" onchange="syncMutasiForm()">
            <option value="Pensiun/BUP">Pensiun / Mencapai BUP</option>
            <option value="PPPK Penuh Waktu">Diangkat PPPK Penuh Waktu</option>
            <option value="Mengundurkan Diri">Mengundurkan Diri / Putus Kontrak</option>
            <option value="Nonaktif">Nonaktif Sementara</option>
            <?php if (($currentUser['role'] ?? '') === 'superadmin'): ?>
              <option value="Aktif" <?= (($p['status_aktif'] ?? 'Aktif') !== 'Aktif') ? 'selected' : '' ?>>Aktif Kembali (Khusus Superadmin)</option>
            <?php endif; ?>
          </select>
        </div>

        <!-- Khusus Pensiun / BUP: Inputan & Upload SK Pensiun -->
        <div id="wrap_pensiun_fields" style="background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:14px; margin-bottom:14px;">
          <div style="font-weight:700; color:#991b1b; font-size:0.88rem; margin-bottom:10px; display:flex; align-items:center; gap:6px;">
            <i class="bi bi-file-earmark-lock-fill"></i> Data &amp; Berkas Penetapan SK Pensiun
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label" style="color:#7f1d1d; font-size:0.8rem;">Nomor SK Pensiun / BUP</label>
              <input type="text" name="no_sk_pensiun" id="mut_no_sk_pensiun" class="form-control" value="<?= esc($p['no_sk_pensiun'] ?? '') ?>" placeholder="Contoh: 800.1.2/145/BKD/2027">
            </div>
            <div class="form-group">
              <label class="form-label" style="color:#7f1d1d; font-size:0.8rem;">Tanggal Surat Keputusan (SK)</label>
              <input type="date" name="tgl_sk_pensiun" id="mut_tgl_sk_pensiun" class="form-control" value="<?= esc($p['tgl_sk_pensiun'] ?? '') ?>">
            </div>
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label" style="color:#7f1d1d; font-size:0.8rem;">TMT Pensiun / Mulai Berlaku <span style="color:var(--error);">*</span></label>
              <input type="date" name="tmt_pensiun" id="mut_tmt_pensiun" class="form-control" value="<?= esc($p['tmt_pensiun'] ?? date('Y-m-d')) ?>">
            </div>
            <div class="form-group">
              <label class="form-label" style="color:#7f1d1d; font-size:0.8rem;">Unggah Berkas SK Pensiun</label>
              <input type="file" name="file_sk_pensiun" id="mut_file_sk_pensiun" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
              <div style="font-size:0.71rem; color:#b91c1c; margin-top:2px;">Format PDF, JPG, atau PNG (Maks <strong>2 MB</strong>)</div>
              <div id="mut_file_feedback" style="display:none; font-size:0.74rem; margin-top:5px; padding:5px 8px; border-radius:5px;"></div>
            </div>
          </div>
          <?php if (! empty($p['file_sk_pensiun'])): ?>
            <div id="mut_existing_file" style="font-size:0.76rem; margin-top:4px; padding:6px 10px; background:#fff; border:1px solid #fca5a5; border-radius:4px;">
              <span style="color:#059669;"><i class="bi bi-file-earmark-check-fill"></i> Berkas SK telah ada: <strong><?= esc($p['file_sk_pensiun']) ?></strong></span>
              · <a href="<?= site_url('pegawai/sk-pensiun/' . urlencode($p['file_sk_pensiun'])) ?>" target="_blank" style="color:#2563EB; font-weight:700;">Buka / Unduh Berkas</a>
            </div>
          <?php endif; ?>
          <div style="font-size:0.75rem; color:#991b1b; margin-top:8px; line-height:1.4;">
            <i class="bi bi-shield-lock-fill"></i> <strong>Proteksi Otomatis:</strong> Pegawai yang berstatus <strong>Pensiun/BUP</strong> akan langsung dikunci dan tidak dapat dibuatkan daftar Gaji Bulanan, Gaji 13, THR, maupun Gaji Susulan.
          </div>
        </div>

        <!-- Generic SK untuk Mutasi SKPD / Status Lainnya -->
        <div id="wrap_generic_sk" style="display:none;">
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label">Nomor SK / Dokumen Dasar</label>
              <input type="text" name="no_sk" id="mut_no_sk" class="form-control" placeholder="Contoh: 800.1.2/145/BKD/2027">
            </div>
            <div class="form-group">
              <label class="form-label">Tanggal Efektif Berlaku</label>
              <input type="date" name="tgl_efektif" id="mut_tgl_efektif" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
          </div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Keterangan / Catatan Alasan</label>
          <input type="text" name="keterangan" id="mut_keterangan" class="form-control" placeholder="Catatan alasan pensiun / mutasi / pemberhentian...">
        </div>

        <!-- Panel Progres & Notifikasi Perubahan Data / Upload SK Pensiun -->
        <div id="mut_progress_wrap" style="display:none; margin-top:14px; padding:12px 14px; border-radius:8px; border:1px solid #BFDBFE; background:#EFF6FF;">
          <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.8rem; font-weight:700; color:#1E40AF; margin-bottom:6px;">
            <span id="mut_progress_label"><i class="bi bi-cloud-arrow-up-fill"></i> Mengunggah berkas &amp; menyimpan perubahan...</span>
            <span id="mut_progress_pct">0%</span>
          </div>
          <div style="width:100%; height:8px; background:#DBEAFE; border-radius:999px; overflow:hidden;">
            <div id="mut_progress_bar" style="width:0%; height:100%; background:#2563EB; transition:width 0.2s ease;"></div>
          </div>
        </div>
        <div id="mut_result_alert" style="display:none; margin-top:12px; padding:10px 14px; border-radius:8px; font-size:0.82rem; font-weight:600;"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" id="mut_cancel_btn" onclick="document.getElementById('mutasiModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary" id="mut_submit_btn"><i class="bi bi-check2-circle"></i> Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  (function () {
    var UMR_ACUAN     = <?= json_encode($umrVal) ?>;
    var UMR_IWP_MIN   = <?= json_encode($umrIwpMin) ?>;
    var UPT_BY_SKPD   = <?= json_encode($uptBySkpd ?? [], JSON_UNESCAPED_UNICODE) ?>;
    var ALL_UPT       = <?= json_encode($uptList ?? [], JSON_UNESCAPED_UNICODE) ?>;
    var SATKER_BY_SKPD= <?= json_encode($satkerBySkpd ?? [], JSON_UNESCAPED_UNICODE) ?>;
    var ALL_SATKER    = <?= json_encode($satkerList ?? [], JSON_UNESCAPED_UNICODE) ?>;

    // 1. Inisialisasi Komponen Searchable Select (Dropdown + Live Search)
    var ssInstances = {};

    function initSearchableSelect(selectEl) {
      if (!selectEl || selectEl.dataset.ssInit === '1') return;
      selectEl.dataset.ssInit = '1';
      selectEl.style.display = 'none';

      var wrapper = document.createElement('div');
      wrapper.className = 'ss-wrapper';
      selectEl.parentNode.insertBefore(wrapper, selectEl);
      wrapper.appendChild(selectEl);

      var trigger = document.createElement('button');
      trigger.type = 'button';
      trigger.className = 'ss-trigger';
      var triggerText = document.createElement('span');
      triggerText.className = 'ss-trigger-text';
      var arrow = document.createElement('i');
      arrow.className = 'bi bi-chevron-down ss-arrow';
      trigger.appendChild(triggerText);
      trigger.appendChild(arrow);
      wrapper.appendChild(trigger);

      var dropdown = document.createElement('div');
      dropdown.className = 'ss-dropdown';
      var searchBox = document.createElement('div');
      searchBox.className = 'ss-search-box';
      var searchIcon = document.createElement('i');
      searchIcon.className = 'bi bi-search ss-search-icon';
      var searchInput = document.createElement('input');
      searchInput.type = 'text';
      searchInput.className = 'ss-search-input';
      searchInput.placeholder = selectEl.getAttribute('data-search-placeholder') || 'Ketik untuk mencari...';
      searchBox.appendChild(searchIcon);
      searchBox.appendChild(searchInput);
      dropdown.appendChild(searchBox);

      var optionsBox = document.createElement('div');
      optionsBox.className = 'ss-options';
      dropdown.appendChild(optionsBox);
      wrapper.appendChild(dropdown);

      function updateTriggerLabel() {
        var opt = selectEl.options[selectEl.selectedIndex];
        if (opt && opt.value !== '') {
          triggerText.textContent = opt.textContent.trim();
          triggerText.classList.remove('placeholder');
        } else {
          var firstOpt = selectEl.options[0];
          triggerText.textContent = firstOpt ? firstOpt.textContent.trim() : '-- Pilih --';
          triggerText.classList.add('placeholder');
        }
      }

      function renderOptions(query) {
        var q = (query || '').trim().toLowerCase();
        optionsBox.innerHTML = '';
        var count = 0;

        function appendOptionEl(opt) {
          var text = opt.textContent.trim();
          if (q && text.toLowerCase().indexOf(q) === -1 && opt.value.toLowerCase().indexOf(q) === -1) {
            return;
          }
          var div = document.createElement('div');
          div.className = 'ss-option' + (opt.value === selectEl.value ? ' selected' : '');
          div.textContent = text;
          div.addEventListener('click', function (e) {
            e.stopPropagation();
            selectEl.value = opt.value;
            updateTriggerLabel();
            wrapper.classList.remove('open');
            selectEl.dispatchEvent(new Event('change', { bubbles: true }));
          });
          optionsBox.appendChild(div);
          count++;
        }

        Array.from(selectEl.children).forEach(function (child) {
          if (child.tagName === 'OPTGROUP') {
            var prevCount = count;
            var groupLabel = document.createElement('div');
            groupLabel.className = 'ss-group-label';
            groupLabel.textContent = child.label;
            optionsBox.appendChild(groupLabel);
            Array.from(child.children).forEach(appendOptionEl);
            if (count === prevCount) {
              optionsBox.removeChild(groupLabel);
            }
          } else if (child.tagName === 'OPTION') {
            appendOptionEl(child);
          }
        });

        if (count === 0) {
          var empty = document.createElement('div');
          empty.className = 'ss-empty';
          empty.textContent = 'Data tidak ditemukan untuk "' + query + '"';
          optionsBox.appendChild(empty);
        }
      }

      if (selectEl.disabled) {
        trigger.disabled = true;
        trigger.style.background = 'var(--field)';
        trigger.style.cursor = 'not-allowed';
        trigger.style.opacity = '0.85';
      }

      trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        if (selectEl.disabled) return;
        var isOpen = wrapper.classList.contains('open');
        document.querySelectorAll('.ss-wrapper.open').forEach(function (w) {
          w.classList.remove('open');
        });
        if (!isOpen) {
          wrapper.classList.add('open');
          searchInput.value = '';
          renderOptions('');
          setTimeout(function () { searchInput.focus(); }, 20);
        }
      });

      searchInput.addEventListener('click', function (e) { e.stopPropagation(); });
      searchInput.addEventListener('input', function () {
        renderOptions(this.value);
      });
      searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          var firstMatch = optionsBox.querySelector('.ss-option');
          if (firstMatch) firstMatch.click();
        } else if (e.key === 'Escape') {
          wrapper.classList.remove('open');
        }
      });

      updateTriggerLabel();
      ssInstances[selectEl.id] = {
        refresh: function () {
          updateTriggerLabel();
          renderOptions(searchInput.value);
        }
      };
    }

    document.querySelectorAll('select.searchable-select').forEach(initSearchableSelect);
    document.addEventListener('click', function () {
      document.querySelectorAll('.ss-wrapper.open').forEach(function (w) {
        w.classList.remove('open');
      });
    });

    // 2. Prioritaskan UPT & Satker Sesuai SKPD yang Dipilih + Auto-Sync Sumber Dana
    var skpdEl = document.getElementById('f_idskpd');
    var uptEl  = document.getElementById('f_upt');
    var satEl  = document.getElementById('f_satker');
    var sdEl   = document.getElementById('f_sumber_dana');

    function rebuildScopedSelect(selectEl, scopedArr, allArr, emptyLabel) {
      if (!selectEl || selectEl.disabled) return;
      var curVal = selectEl.value;
      selectEl.innerHTML = '';

      var emptyOpt = document.createElement('option');
      emptyOpt.value = '';
      emptyOpt.textContent = emptyLabel;
      selectEl.appendChild(emptyOpt);

      var isAdminRole = <?= json_encode((bool) (($isSuper ?? false) || (($currentUser['role'] ?? '') === 'admin'))) ?>;
      var scopedSet = {};

      if (scopedArr && scopedArr.length > 0) {
        var grp1 = document.createElement('optgroup');
        grp1.label = 'Unit pada SKPD Terpilih (' + scopedArr.length + ')';
        scopedArr.forEach(function (v) {
          scopedSet[v.toUpperCase()] = true;
          var o = document.createElement('option');
          o.value = v;
          o.textContent = v;
          if (curVal && curVal.toUpperCase() === v.toUpperCase()) o.selected = true;
          grp1.appendChild(o);
        });
        selectEl.appendChild(grp1);
      }

      if (isAdminRole) {
        var extraArr = allArr.filter(function (v) { return !scopedSet[v.toUpperCase()]; });
        if (extraArr.length > 0) {
          if (scopedArr && scopedArr.length > 0) {
            var grp2 = document.createElement('optgroup');
            grp2.label = 'Unit SKPD Lainnya (Khusus Admin)';
            extraArr.forEach(function (v) {
              var o = document.createElement('option');
              o.value = v;
              o.textContent = v;
              if (curVal && curVal.toUpperCase() === v.toUpperCase()) o.selected = true;
              grp2.appendChild(o);
            });
            selectEl.appendChild(grp2);
          } else {
            extraArr.forEach(function (v) {
              var o = document.createElement('option');
              o.value = v;
              o.textContent = v;
              if (curVal && curVal.toUpperCase() === v.toUpperCase()) o.selected = true;
              selectEl.appendChild(o);
            });
          }
        }
      } else if (curVal && !scopedSet[curVal.toUpperCase()]) {
        // Pertahankan nilai eksisting pegawai jika belum terindeks di SKPD ini
        var keepOpt = document.createElement('option');
        keepOpt.value = curVal;
        keepOpt.textContent = curVal;
        keepOpt.selected = true;
        selectEl.appendChild(keepOpt);
      }

      if (ssInstances[selectEl.id]) {
        ssInstances[selectEl.id].refresh();
      }
    }

    function onSkpdChange(isInitial) {
      if (!skpdEl) return;
      var sid = parseInt(skpdEl.value, 10) || 0;
      if (!isInitial && skpdEl.tagName === 'SELECT' && sdEl && !sdEl.disabled) {
        var selOpt = skpdEl.options[skpdEl.selectedIndex];
        var skpdSd = selOpt ? selOpt.getAttribute('data-sumber-dana') : '';
        if (skpdSd === 'APBD' || skpdSd === 'BLUD') {
          sdEl.value = skpdSd;
        }
      }
      rebuildScopedSelect(uptEl, UPT_BY_SKPD[sid] || [], ALL_UPT, '-- Induk SKPD / Tanpa UPT Khusus --');
      rebuildScopedSelect(satEl, SATKER_BY_SKPD[sid] || [], ALL_SATKER, '-- Pilih Satuan Kerja (Satker) --');
    }

    if (skpdEl) {
      skpdEl.addEventListener('change', function () { onSkpdChange(false); });
      onSkpdChange(true);
    }

    // 3. Auto-Deteksi Jenis Kelamin (& Tanggal Lahir) dari NIP (Digit ke-4 dari Belakang: 1 = LAKI-LAKI, 2 = PEREMPUAN)
    var nipEl      = document.getElementById('f_nip');
    var jkEl       = document.getElementById('f_jk');
    var tglLahirEl = document.getElementById('f_tgl_lahir');
    var nipHintEl  = document.getElementById('nipGenderHint');

    function detectFromNip() {
      if (!nipEl || !jkEl) return;
      var digits = (nipEl.value || '').replace(/\D/g, '');
      if (digits.length >= 4) {
        var digit4Back = digits.charAt(digits.length - 4);
        if (digit4Back === '1') {
          jkEl.value = 'LAKI - LAKI';
          if (nipHintEl) {
            nipHintEl.style.display = 'block';
            nipHintEl.textContent = '✓ Otomatis dari NIP (Digit ke-4 dari belakang = 1 → LAKI - LAKI)';
          }
        } else if (digit4Back === '2') {
          jkEl.value = 'PEREMPUAN';
          if (nipHintEl) {
            nipHintEl.style.display = 'block';
            nipHintEl.textContent = '✓ Otomatis dari NIP (Digit ke-4 dari belakang = 2 → PEREMPUAN)';
          }
        } else if (nipHintEl) {
          nipHintEl.style.display = 'none';
        }
      } else if (nipHintEl) {
        nipHintEl.style.display = 'none';
      }

      // Isi Tanggal Lahir otomatis dari 8 digit awal NIP jika masih kosong
      if (digits.length >= 8 && tglLahirEl && !tglLahirEl.value && !tglLahirEl.readOnly && !tglLahirEl.disabled) {
        var y = parseInt(digits.substring(0, 4), 10);
        var m = parseInt(digits.substring(4, 6), 10);
        var d = parseInt(digits.substring(6, 8), 10);
        if (y >= 1950 && y <= 2015 && m >= 1 && m <= 12 && d >= 1 && d <= 31) {
          tglLahirEl.value = digits.substring(0, 4) + '-' + digits.substring(4, 6) + '-' + digits.substring(6, 8);
        }
      }
    }

    if (nipEl) {
      nipEl.addEventListener('input', detectFromNip);
      nipEl.addEventListener('change', detectFromNip);
      detectFromNip();
    }

    // 4. Sinkronisasi Dua Arah antara Tingkat Ijazah & Golongan / Ruang
    var ijazahEl = document.getElementById('f_tk_ijazah');
    var golruEl  = document.getElementById('f_golru');
    var ijazahToGolruMap = {
      'SD': 'I',
      'SMP': 'IV',
      'SMA/SMK': 'V',
      'D-I': 'V',
      'D-II': 'VI',
      'D-III': 'VII',
      'D-IV': 'IX',
      'S-1': 'IX',
      'S-2': 'X',
      'S-3': 'XI'
    };
    var golruToDefaultIjazahMap = {
      'I': 'SD',
      'IV': 'SMP',
      'V': 'SMA/SMK',
      'VI': 'D-II',
      'VII': 'D-III',
      'IX': 'S-1',
      'X': 'S-2',
      'XI': 'S-3'
    };

    if (ijazahEl && golruEl) {
      ijazahEl.addEventListener('change', function () {
        if (ijazahEl.disabled || golruEl.disabled) return;
        var mappedGol = ijazahToGolruMap[this.value];
        if (mappedGol) {
          golruEl.value = mappedGol;
        }
      });
      golruEl.addEventListener('change', function () {
        if (ijazahEl.disabled || golruEl.disabled) return;
        var curIj = ijazahEl.value;
        var currentMapped = ijazahToGolruMap[curIj];
        if (currentMapped !== this.value && golruToDefaultIjazahMap[this.value]) {
          ijazahEl.value = golruToDefaultIjazahMap[this.value];
        }
      });
    }

    // Auto-set Jenis Jabatan saat Nama Jabatan dipilih
    var jabEl    = document.getElementById('f_jabatan');
    var jnsJabEl = document.getElementById('f_jenis_jabatan');
    if (jabEl && jnsJabEl) {
      jabEl.addEventListener('change', function () {
        var v = (this.value || '').toUpperCase();
        if (!v) return;
        if (v.indexOf('AHLI') !== -1 || v.indexOf('TERAMPIL') !== -1 || v.indexOf('GURU') !== -1 || v.indexOf('DOKTER') !== -1 || v.indexOf('PERAWAT') !== -1 || v.indexOf('BIDAN') !== -1) {
          jnsJabEl.value = 'FUNGSIONAL';
        } else if (v.indexOf('OPERASIONAL') !== -1 || v.indexOf('PENGADMINISTRASI') !== -1 || v.indexOf('PRANATA TRANTIBUM') !== -1) {
          jnsJabEl.value = 'PELAKSANA';
        }
      });
    }

    // 5. Kalkulasi Komponen Gaji & Ketentuan IWP BPJS 1% Berdasarkan UMR (Rp 3.725.000 -> Rp 37.250)
    var gapokEl       = document.getElementById('f_gapok');
    var tunjEl        = document.getElementById('f_tunjangan');
    var pajakEl       = document.getElementById('f_pajak');
    var pajakManualEl = document.getElementById('f_pajak_manual');
    var pajakModeBadge = document.getElementById('pajakModeBadge');
    var iwpEl         = document.getElementById('f_iwp');
    var potEl         = document.getElementById('f_potongan');
    var iwpHint = document.getElementById('iwpRuleHint');

    function calcStandardIwp(bruto) {
      if (bruto <= 0) return 0;
      if (bruto <= UMR_ACUAN) return UMR_IWP_MIN;
      return Math.round(Math.min(bruto, <?= (float) ($bpjsCap ?? \App\Libraries\TaxCalculator::getActiveBpjsCap()) ?>) * 0.01);
    }

    function updateIwpHint(bruto, curIwp) {
      var msg = '';
      if (bruto > 0) {
        if (bruto <= UMR_ACUAN) {
          msg = '✓ Gaji ≤ UMR (Rp ' + UMR_ACUAN.toLocaleString('id-ID') + ') → Potongan IWP 1% ditetapkan Rp ' + UMR_IWP_MIN.toLocaleString('id-ID');
        } else {
          msg = '✓ Gaji > UMR (Rp ' + UMR_ACUAN.toLocaleString('id-ID') + ') → Potongan IWP 1% dari Bruto = Rp ' + Math.round(curIwp).toLocaleString('id-ID');
        }
      }
      if (iwpHint) iwpHint.textContent = msg;
      var sumHint = document.getElementById('sum_iwp_hint');
      if (sumHint) sumHint.textContent = msg;
    }

    function recalc(autoUpdateIwp) {
      var gp    = window.parseAngkaId(gapokEl.value);
      var tj    = window.parseAngkaId(tunjEl.value);
      var bruto = gp + tj;

      if (autoUpdateIwp && bruto > 0) {
        window.setRupiahValue(iwpEl, calcStandardIwp(bruto));
      }

      var rawManual = pajakManualEl ? String(pajakManualEl.value || '').trim() : '';
      var isManualPajak = rawManual !== '';
      var pjk = isManualPajak
        ? Math.max(0, window.parseAngkaId(rawManual))
        : window.parseAngkaId(pajakEl.value);
      if (pajakModeBadge) {
        pajakModeBadge.textContent = isManualPajak ? 'Input Manual' : 'Otomatis PPh 21 TER';
        pajakModeBadge.className = 'badge ' + (isManualPajak ? 'badge-warning' : 'badge-info');
      }
      var iwp = window.parseAngkaId(iwpEl.value);
      var pot = window.parseAngkaId(potEl.value);
      var net = bruto - (pjk + iwp + pot);

      var fmt = function (v) { return 'Rp ' + Math.round(v || 0).toLocaleString('id-ID'); };
      var fBersih = document.getElementById('f_bersih');
      if (fBersih) fBersih.textContent = fmt(net);

      var sGp = document.getElementById('sum_gapok');
      var sTj = document.getElementById('sum_tunj');
      var sPj = document.getElementById('sum_pajak');
      var sIw = document.getElementById('sum_iwp');
      var sNt = document.getElementById('sum_bersih');
      if (sGp) sGp.textContent = fmt(gp);
      if (sTj) sTj.textContent = fmt(tj);
      if (sPj) sPj.textContent = fmt(pjk);
      if (sIw) sIw.textContent = fmt(iwp);
      if (sNt) sNt.textContent = fmt(net);

      updateIwpHint(bruto, iwp);
    }

    gapokEl.addEventListener('input', function () { recalc(true); });
    tunjEl.addEventListener('input', function () { recalc(true); });
    pajakEl.addEventListener('input', function () { recalc(false); });
    if (pajakManualEl) {
      pajakManualEl.addEventListener('input', function () { recalc(false); });
    }
    iwpEl.addEventListener('input', function () { recalc(false); });
    potEl.addEventListener('input', function () { recalc(false); });

    document.getElementById('btnAutoTax').addEventListener('click', function () {
      if (pajakManualEl) {
        pajakManualEl.value = '';
      }
      var gp   = window.parseAngkaId(gapokEl.value);
      var tj   = window.parseAngkaId(tunjEl.value);
      var ptkp = document.getElementById('f_ptkp').value || 'TK/0';
      var pot  = window.parseAngkaId(potEl.value);

      var url = '<?= site_url('pegawai/preview-tax') ?>?gapok=' + encodeURIComponent(gp)
              + '&tunjangan=' + encodeURIComponent(tj)
              + '&ptkp=' + encodeURIComponent(ptkp)
              + '&potongan=' + encodeURIComponent(pot);

      fetch(url, { headers: { 'Accept': 'application/json' } })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.success) return;
          var d = res.data;
          window.setRupiahValue(pajakEl, d.pajak);
          window.setRupiahValue(iwpEl, d.iwp);
          var banner    = document.getElementById('taxInfoBanner');
          banner.style.display = 'block';
          var iwpKet = d.is_under_umr
            ? ('Gaji ≤ UMR Rp ' + Math.round(d.umr).toLocaleString('id-ID') + ' → IWP Tetap Rp ' + Math.round(d.iwp).toLocaleString('id-ID'))
            : ('Gaji > UMR → IWP 1% = Rp ' + Math.round(d.iwp).toLocaleString('id-ID'));
          banner.textContent = 'Kalkulasi TER Kategori ' + d.kategori_ter + ' (Tarif ' + d.tarif_ter_persen + '% dari Bruto Rp '
            + Math.round(d.bruto).toLocaleString('id-ID') + '): PPh 21 = Rp ' + Math.round(d.pajak).toLocaleString('id-ID')
            + ' · ' + iwpKet;
          recalc(false);
        });
    });

    var stSelect = document.getElementById('f_status_aktif');
    var pensiunWrap = document.getElementById('wrap_pensiun_form');
    if (stSelect && pensiunWrap) {
      stSelect.addEventListener('change', function () {
        pensiunWrap.style.display = this.value === 'Pensiun/BUP' ? 'block' : 'none';
      });
    }

    // 6. Penetapan Standar Gaji (Popout Table Picker — Semua Mengikuti Tabel Referensi Standar)
    var REF_GAJI_MAP = <?= json_encode(array_column(array_map(static function ($rg) {
        return [
            'id'        => (int) $rg['id'],
            'kode'      => $rg['kode_referensi'],
            'nama'      => $rg['nama_referensi'],
            'gapok'     => (float) $rg['gapok_referensi'],
            'tunjangan' => (float) $rg['tunjangan_referensi'],
        ];
    }, $refGajiList ?? []), null, 'id'), JSON_UNESCAPED_UNICODE) ?>;

    var metodeEl     = document.getElementById('f_metode_gaji');
    var refGajiEl    = document.getElementById('f_ref_gaji_id');
    var refSelText   = document.getElementById('refGajiSelectedText');
    var btnResetRef  = document.getElementById('btnResetRefGaji');
    var rangeHint    = document.getElementById('refGajiRangeHint');

    function getSelectedRefObj() {
      var idVal = refGajiEl ? String(refGajiEl.value || '') : '';
      return (idVal && REF_GAJI_MAP[idVal]) ? REF_GAJI_MAP[idVal] : null;
    }

    function syncGajiMethodUI(applyRefValues) {
      if (!refGajiEl) return;
      var refObj = getSelectedRefObj();

      if (refSelText) {
        if (refObj) {
          refSelText.textContent = '[' + refObj.kode + '] ' + refObj.nama + ' — Rp ' + Math.round(refObj.gapok).toLocaleString('id-ID');
          refSelText.style.color = 'var(--text)';
          refSelText.style.fontWeight = '600';
        } else {
          refSelText.textContent = '-- Pilih Referensi Standar Gaji --';
          refSelText.style.color = 'var(--text-3)';
          refSelText.style.fontWeight = '400';
        }
      }
      if (btnResetRef) {
        btnResetRef.style.display = refObj ? 'inline-flex' : 'none';
      }
      if (rangeHint) {
        rangeHint.textContent = refObj
          ? ('Gaji Pokok Acuan: Rp ' + Math.round(refObj.gapok).toLocaleString('id-ID'))
          : 'Pilih standar gaji dari Tabel Referensi Admin BPKAD.';
      }

      if (applyRefValues && refObj) {
        window.setRupiahValue(gapokEl, refObj.gapok || 0);
        window.setRupiahValue(tunjEl, refObj.tunjangan || 0);
        recalc(true);
        var btnTax = document.getElementById('btnAutoTax');
        if (btnTax) btnTax.click();
      }
    }

    window.openRefGajiPicker = function () {
      var modal = document.getElementById('refGajiPickerModal');
      if (!modal) return;
      modal.classList.add('show');
      var searchIn = document.getElementById('refPickerSearch');
      if (searchIn) {
        searchIn.value = '';
        filterRefPicker();
        setTimeout(function () { searchIn.focus(); }, 60);
      }
    };

    window.closeRefGajiPicker = function () {
      var modal = document.getElementById('refGajiPickerModal');
      if (modal) modal.classList.remove('show');
    };

    window.selectRefGajiRow = function (row) {
      if (!row || !refGajiEl) return;
      refGajiEl.value = String(row.id);
      syncGajiMethodUI(true);
      window.closeRefGajiPicker();
    };

    window.clearRefGajiSelection = function () {
      if (!refGajiEl) return;
      refGajiEl.value = '';
      syncGajiMethodUI(false);
    };

    function filterRefPicker() {
      var q   = (document.getElementById('refPickerSearch')?.value || '').trim().toLowerCase();
      var gol = (document.getElementById('refPickerGolFilter')?.value || '').trim().toUpperCase();
      var curId = refGajiEl ? String(refGajiEl.value || '') : '';
      var vis = 0;

      document.querySelectorAll('#refPickerTable tr.ref-picker-row').forEach(function (tr) {
        var rowSearch = tr.getAttribute('data-search') || '';
        var rowGol    = tr.getAttribute('data-gol') || '';
        var matchQ    = !q || rowSearch.indexOf(q) !== -1;
        var matchGol  = !gol || rowGol === gol;
        var show      = matchQ && matchGol;
        tr.style.display = show ? '' : 'none';
        tr.style.background = (tr.getAttribute('data-id') === curId) ? 'var(--accent-soft)' : '';
        if (show) vis++;
      });

      var infoEl = document.getElementById('refPickerCountInfo');
      if (infoEl) infoEl.textContent = 'Menampilkan ' + vis + ' referensi';
    }

    var refSearchEl = document.getElementById('refPickerSearch');
    var refGolEl    = document.getElementById('refPickerGolFilter');
    if (refSearchEl) refSearchEl.addEventListener('input', filterRefPicker);
    if (refGolEl) refGolEl.addEventListener('change', filterRefPicker);

    if (metodeEl) {
      metodeEl.addEventListener('change', function () { syncGajiMethodUI(true); });
    }
    syncGajiMethodUI(false);

    // 7. Validasi Anti Tumpang Tindih TMT Berlaku Gaji
    var PREV_TMT_GAJI = <?= json_encode($prevTmtDb) ?>;
    var IS_ADMIN_ROLE = <?= json_encode((bool) (($isSuper ?? false) || (($currentUser['role'] ?? '') === 'admin'))) ?>;
    var ORIG_GAJI_SIG = <?= json_encode(
        (! empty($p['id']))
            ? (round((float) ($p['gapok'] ?? 0), 2) . '|' . round((float) ($p['tunjangan'] ?? 0), 2) . '|' . round((float) ($p['pajak'] ?? 0), 2) . '|' . round((float) ($p['iwp'] ?? 0), 2) . '|' . round((float) ($p['potongan'] ?? 0), 2) . '|' . ($p['metode_gaji'] ?? 'standar') . '|' . (int) ($p['ref_gaji_id'] ?? 0))
            : ''
    ) ?>;
    var tmtEl = document.getElementById('f_tmt_gaji');
    var formEl = tmtEl ? tmtEl.closest('form') : null;

    function getCurrentGajiSig() {
      return (
        Math.round(window.parseAngkaId(gapokEl.value) * 100) / 100 + '|' +
        Math.round(window.parseAngkaId(tunjEl.value) * 100) / 100 + '|' +
        Math.round(window.parseAngkaId(pajakEl.value) * 100) / 100 + '|' +
        Math.round(window.parseAngkaId(iwpEl.value) * 100) / 100 + '|' +
        Math.round(window.parseAngkaId(potEl.value) * 100) / 100 + '|' +
        (metodeEl ? metodeEl.value : 'standar') + '|' +
        (parseInt(refGajiEl ? refGajiEl.value : '0', 10) || 0)
      );
    }

    function fmtTglId(iso) {
      if (!iso || iso.indexOf('-') === -1) return iso || '';
      var pts = iso.split('-');
      return pts[2] + '/' + pts[1] + '/' + pts[0];
    }

    if (tmtEl && PREV_TMT_GAJI && !IS_ADMIN_ROLE) {
      tmtEl.addEventListener('change', function () {
        var val = (this.value || '').trim();
        if (val && val < PREV_TMT_GAJI) {
          window.showPopoutAlert(
            'error',
            'TMT Gaji Tumpang Tindih',
            'Tanggal TMT Berlaku Gaji (<strong>' + fmtTglId(val) + '</strong>) tidak boleh lebih awal dari TMT gaji sebelumnya (<strong>' + fmtTglId(PREV_TMT_GAJI) + '</strong>).'
          );
          this.value = PREV_TMT_GAJI;
        }
      });
    }

    if (formEl && tmtEl) {
      formEl.addEventListener('submit', function (e) {
        var tmtVal = (tmtEl.value || '').trim();
        var changed = (ORIG_GAJI_SIG !== '' && getCurrentGajiSig() !== ORIG_GAJI_SIG);
        if (!tmtVal) {
          e.preventDefault();
          window.showPopoutAlert('error', 'TMT Gaji Wajib Diisi', 'Harap isi tanggal <strong>TMT Berlaku Gaji</strong> sebelum menyimpan data pegawai.');
          return;
        }
        if (PREV_TMT_GAJI && changed && !IS_ADMIN_ROLE) {
          if (tmtVal < PREV_TMT_GAJI) {
            e.preventDefault();
            window.showPopoutAlert('error', 'TMT Gaji Tumpang Tindih', 'Tanggal TMT Berlaku Gaji tidak boleh lebih awal dari TMT sebelumnya (<strong>' + fmtTglId(PREV_TMT_GAJI) + '</strong>).');
            return;
          }
          if (tmtVal === PREV_TMT_GAJI) {
            e.preventDefault();
            window.showPopoutAlert('error', 'TMT Gaji Sama Dengan Sebelumnya', 'Anda mengubah komponen gaji. Pilih tanggal <strong>TMT Berlaku Gaji baru</strong> (setelah ' + fmtTglId(PREV_TMT_GAJI) + ') agar riwayat periode tidak tumpang tindih.');
            return;
          }
        }
      });
    }

    window.openGajiLogModal = function (row) {
      var modal = document.getElementById('gajiLogEditModal');
      var f     = document.getElementById('gajiLogEditForm');
      if (!modal || !f || !row) return;
      f.action = '<?= site_url('pegawai/gaji-log/update/') ?>' + row.id;
      document.getElementById('gl_tmt').value    = row.tmt_gaji || '';
      document.getElementById('gl_sk').value     = row.no_sk_gaji || '';
      window.setRupiahValue(document.getElementById('gl_gapok'), row.gapok_baru || 0);
      window.setRupiahValue(document.getElementById('gl_tunj'), row.tunjangan_baru || 0);
      document.getElementById('gl_alasan').value = row.alasan_perubahan || '';
      modal.classList.add('show');
    };

    window.closeGajiLogModal = function () {
      var modal = document.getElementById('gajiLogEditModal');
      if (modal) modal.classList.remove('show');
    };

    window.deleteGajiLog = function (id) {
      if (!confirm('Hapus catatan riwayat perubahan gaji ini? TMT aktif pegawai akan disinkronkan ke riwayat sebelumnya.')) return;
      var df = document.getElementById('gajiLogDeleteForm');
      if (!df) return;
      df.action = '<?= site_url('pegawai/gaji-log/delete/') ?>' + id;
      df.submit();
    };

    recalc(false);

    // 9. Pop-out Mutasi SKPD / Ubah Status Keaktifan langsung dari Halaman Edit Pegawai
    var MUT_MAX_BYTES = 2 * 1024 * 1024;
    var IS_SUPER_OR_ADMIN = <?= json_encode((bool) ($isSuper ?? false)) ?>;

    window.syncMutasiForm = function () {
      var jEl = document.getElementById('mut_jenis');
      var sEl = document.getElementById('mut_status');
      if (!jEl || !sEl) return;
      var isMutasi  = jEl.value === 'Mutasi SKPD';
      var isPensiun = !isMutasi && (sEl.value === 'Pensiun/BUP');
      var wSkpd = document.getElementById('wrap_mut_skpd');
      var wStat = document.getElementById('wrap_mut_status');
      var wPens = document.getElementById('wrap_pensiun_fields');
      var wGen  = document.getElementById('wrap_generic_sk');
      if (wSkpd) wSkpd.style.display = isMutasi ? 'block' : 'none';
      if (wStat) wStat.style.display = isMutasi ? 'none' : 'block';
      if (wPens) wPens.style.display = isPensiun ? 'block' : 'none';
      if (wGen)  wGen.style.display  = isPensiun ? 'none' : 'block';
    };

    function showMutResultAlert(ok, msg) {
      var ra = document.getElementById('mut_result_alert');
      if (!ra) return;
      ra.style.display = 'block';
      if (ok) {
        ra.style.background = '#ECFDF5';
        ra.style.border = '1px solid #6EE7B7';
        ra.style.color = '#065F46';
        ra.innerHTML = '<i class="bi bi-check-circle-fill"></i> ' + msg;
      } else {
        ra.style.background = '#FEF2F2';
        ra.style.border = '1px solid #FCA5A5';
        ra.style.color = '#991B1B';
        ra.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> ' + msg;
      }
    }

    window.openFormMutasiModal = function () {
      var modal = document.getElementById('mutasiModal');
      if (!modal) return;
      var fb = document.getElementById('mut_file_feedback');
      var pw = document.getElementById('mut_progress_wrap');
      var ra = document.getElementById('mut_result_alert');
      var pb = document.getElementById('mut_progress_bar');
      var pp = document.getElementById('mut_progress_pct');
      var fi = document.getElementById('mut_file_sk_pensiun');
      var sb = document.getElementById('mut_submit_btn');
      if (fb) { fb.style.display = 'none'; fb.innerHTML = ''; }
      if (pw) pw.style.display = 'none';
      if (ra) { ra.style.display = 'none'; ra.innerHTML = ''; }
      if (pb) { pb.style.width = '0%'; pb.style.background = '#2563EB'; }
      if (pp) pp.textContent = '0%';
      if (fi) fi.value = '';
      if (sb) { sb.disabled = false; sb.innerHTML = '<i class="bi bi-check2-circle"></i> Simpan Perubahan'; }
      window.syncMutasiForm();
      modal.classList.add('show');
    };

    var mutFileInput = document.getElementById('mut_file_sk_pensiun');
    var mutFb        = document.getElementById('mut_file_feedback');
    if (mutFileInput && mutFb) {
      mutFileInput.addEventListener('change', function () {
        var f = this.files && this.files[0];
        if (!f) { mutFb.style.display = 'none'; mutFb.innerHTML = ''; return; }
        var sizeMb = (f.size / (1024 * 1024)).toFixed(2);
        var ext = (f.name.split('.').pop() || '').toLowerCase();
        if (['pdf', 'jpg', 'jpeg', 'png'].indexOf(ext) === -1) {
          mutFb.style.display = 'block';
          mutFb.style.background = '#FEF2F2';
          mutFb.style.border = '1px solid #FCA5A5';
          mutFb.style.color = '#991B1B';
          mutFb.innerHTML = '<i class="bi bi-x-circle-fill"></i> Format <strong>.' + ext + '</strong> tidak didukung. Gunakan PDF, JPG, atau PNG.';
          this.value = '';
          return;
        }
        if (f.size > MUT_MAX_BYTES) {
          mutFb.style.display = 'block';
          mutFb.style.background = '#FEF2F2';
          mutFb.style.border = '1px solid #FCA5A5';
          mutFb.style.color = '#991B1B';
          mutFb.innerHTML = '<i class="bi bi-exclamation-octagon-fill"></i> Ukuran berkas <strong>' + sizeMb + ' MB</strong> melebihi batas maksimal <strong>2 MB</strong>.';
          this.value = '';
          return;
        }
        mutFb.style.display = 'block';
        mutFb.style.background = '#ECFDF5';
        mutFb.style.border = '1px solid #6EE7B7';
        mutFb.style.color = '#065F46';
        mutFb.innerHTML = '<i class="bi bi-check-circle-fill"></i> Berkas siap diunggah: <strong>' + f.name + '</strong> (' + sizeMb + ' MB)';
      });
    }

    var mutForm = document.getElementById('mutasiForm');
    if (mutForm) {
      mutForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var f = mutFileInput && mutFileInput.files && mutFileInput.files[0];
        if (f && f.size > MUT_MAX_BYTES) {
          showMutResultAlert(false, 'Ukuran berkas SK Pensiun melebihi batas maksimal 2 MB.');
          return;
        }
        var submitBtn = document.getElementById('mut_submit_btn');
        var progWrap  = document.getElementById('mut_progress_wrap');
        var progBar   = document.getElementById('mut_progress_bar');
        var progPct   = document.getElementById('mut_progress_pct');
        var progLbl   = document.getElementById('mut_progress_label');
        var resAlert  = document.getElementById('mut_result_alert');
        var jenisVal  = (document.getElementById('mut_jenis')?.value || '');
        var statusVal = (document.getElementById('mut_status')?.value || '');

        if (resAlert) resAlert.style.display = 'none';
        if (progWrap) progWrap.style.display = 'block';
        if (progBar)  { progBar.style.width = '10%'; progBar.style.background = '#2563EB'; }
        if (progPct)  progPct.textContent = '10%';
        if (progLbl)  progLbl.innerHTML = f
          ? '<i class="bi bi-cloud-arrow-up-fill"></i> Mengunggah berkas SK Pensiun (' + f.name + ')...'
          : '<i class="bi bi-arrow-repeat"></i> Menyimpan perubahan status / mutasi pegawai...';
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Memproses...';
        }

        var xhr = new XMLHttpRequest();
        xhr.open('POST', mutForm.getAttribute('action'), true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        xhr.upload.addEventListener('progress', function (ev) {
          if (ev.lengthComputable) {
            var pct = Math.min(95, Math.round((ev.loaded / ev.total) * 100));
            if (progBar) progBar.style.width = pct + '%';
            if (progPct) progPct.textContent = pct + '%';
            if (pct >= 95 && progLbl) {
              progLbl.innerHTML = '<i class="bi bi-database-check"></i> Memproses &amp; mencatat riwayat di server...';
            }
          }
        });

        xhr.onreadystatechange = function () {
          if (xhr.readyState !== 4) return;
          var res = null;
          try { res = JSON.parse(xhr.responseText); } catch (err) { res = null; }
          if (res && res.csrf_token && res.csrf_hash) {
            var csrfInput = mutForm.querySelector('input[name="' + res.csrf_token + '"]');
            if (csrfInput) csrfInput.value = res.csrf_hash;
          }
          if (xhr.status >= 200 && xhr.status < 300 && res && res.success) {
            if (progBar) { progBar.style.width = '100%'; progBar.style.background = '#059669'; }
            if (progPct) progPct.textContent = '100%';
            if (progLbl) progLbl.innerHTML = '<i class="bi bi-check-circle-fill"></i> Selesai! Memuat ulang...';
            showMutResultAlert(true, res.message || 'Perubahan berhasil disimpan.');
            var shouldGoIndex = (jenisVal === 'Mutasi SKPD') || (statusVal === 'Pensiun/BUP' && !IS_SUPER_OR_ADMIN);
            setTimeout(function () {
              if (shouldGoIndex) {
                window.location.href = '<?= site_url('pegawai') ?>';
              } else {
                window.location.reload();
              }
            }, 900);
          } else {
            if (progWrap) progWrap.style.display = 'none';
            if (submitBtn) {
              submitBtn.disabled = false;
              submitBtn.innerHTML = '<i class="bi bi-check2-circle"></i> Simpan Perubahan';
            }
            var errMsg = (res && res.message) ? res.message : 'Gagal menyimpan perubahan (HTTP ' + xhr.status + '). Periksa ukuran file (maks 2 MB) dan coba lagi.';
            showMutResultAlert(false, errMsg);
          }
        };

        xhr.onerror = function () {
          if (progWrap) progWrap.style.display = 'none';
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check2-circle"></i> Simpan Perubahan';
          }
          showMutResultAlert(false, 'Koneksi terputus saat mengunggah data. Silakan coba lagi.');
        };

        xhr.send(new FormData(mutForm));
      });
    }
  })();
</script>
<?= $this->endSection() ?>
