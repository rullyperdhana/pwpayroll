<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Master Pejabat PPTK (TA <?= (int) $activeYear ?>)</h1>
    <p class="page-desc">Daftar Pejabat Pelaksana Teknis Kegiatan pengampu anggaran gaji PPPK Paruh Waktu</p>
  </div>
  <?php if ($canAction('create', 'pptk')): ?>
  <button type="button" class="btn btn-primary" onclick="openPptkModal()">
    <i class="bi bi-person-plus"></i> Tambah Pejabat PPTK
  </button>
  <?php endif; ?>
</div>

<div class="card">
  <form method="get" action="<?= site_url('pptk') ?>" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:16px; align-items:flex-end;">
    <?php if (! empty($canFilterSkpd)): ?>
    <div style="flex:1; min-width:240px;">
      <label class="form-label">Filter SKPD</label>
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

    <div style="flex:1; min-width:220px;">
      <label class="form-label">Cari Nama / NIP PPTK</label>
      <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" placeholder="Ketik nama atau NIP...">
    </div>

    <div style="display:flex; gap:8px;">
      <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
      <?php if ($search !== '' || $filterSkpd): ?>
        <a href="<?= site_url('pptk') ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:45px;">No</th>
          <th>Nama PPTK & NIP</th>
          <th>Pangkat / Golongan</th>
          <th>SKPD / Instansi</th>
          <th class="text-center">Tahun</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($list)): ?>
        <tr>
          <td colspan="6" class="text-center" style="padding:26px; color:var(--text-3);">Belum ada data PPTK pada Tahun Anggaran <?= (int) $activeYear ?>.</td>
        </tr>
        <?php else: ?>
          <?php foreach ($list as $i => $row): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td>
              <div style="font-weight:700;"><?= esc($row['nama_pptk']) ?></div>
              <div style="font-size:0.76rem; color:var(--text-3);">NIP: <code><?= esc($row['nip_pptk']) ?></code></div>
            </td>
            <td><?= esc($row['pangkat_pptk'] ?: '-') ?></td>
            <td style="font-weight:600;"><?= esc($row['nama_skpd']) ?></td>
            <td class="text-center"><span class="badge badge-info"><?= (int) $row['tahun'] ?></span></td>
            <td class="text-center">
              <?php
                $pptkCanEdit   = $canAction('edit', 'pptk');
                $pptkCanDelete = $canAction('delete', 'pptk');
              ?>
              <?php if (! $pptkCanEdit && ! $pptkCanDelete): ?>
                <span style="font-size:0.75rem; color:var(--text-3);">—</span>
              <?php else: ?>
              <div style="display:inline-flex; gap:5px;">
                <?php if ($pptkCanEdit): ?>
                <button type="button" class="btn btn-sm btn-secondary"
                  onclick='openPptkModal(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                  <i class="bi bi-pencil"></i>
                </button>
                <?php endif; ?>
                <?php if ($pptkCanDelete): ?>
                <form action="<?= site_url('pptk/delete/' . $row['id']) ?>" method="post" onsubmit="return confirm('Hapus pejabat PPTK ini?');" style="margin:0;">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                </form>
                <?php endif; ?>
              </div>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal PPTK -->
<div class="modal-backdrop" id="pptkModal">
  <div class="modal-box">
    <form action="<?= site_url('pptk/save') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="p_id" value="0">
      <div class="modal-header">
        <span id="p_modal_title">Tambah Pejabat PPTK</span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="closePptkModal()">✕</button>
      </div>
      <div class="modal-body">
        <?php if (! empty($canFilterSkpd)): ?>
        <div class="form-group">
          <label class="form-label">SKPD / Instansi <span style="color:var(--error);">*</span></label>
          <select name="skpd_id" id="p_skpd_id" class="form-select" required>
            <option value="">-- Pilih SKPD --</option>
            <?php foreach ($skpdList as $s): ?>
              <option value="<?= (int) $s['id_skpd'] ?>"><?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php endif; ?>
        <div class="form-group">
          <label class="form-label">NIP PPTK <span style="color:var(--error);">*</span></label>
          <input type="text" name="nip_pptk" id="p_nip" class="form-control" required placeholder="18 digit NIP">
        </div>
        <div class="form-group">
          <label class="form-label">Nama Lengkap PPTK <span style="color:var(--error);">*</span></label>
          <input type="text" name="nama_pptk" id="p_nama" class="form-control" required placeholder="Nama beserta gelar">
        </div>
        <div class="form-group">
          <label class="form-label">Pangkat / Golongan</label>
          <input type="text" name="pangkat_pptk" id="p_pangkat" class="form-control" placeholder="Contoh: Pembina (IV/a)">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closePptkModal()">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan PPTK</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function openPptkModal(row) {
  document.getElementById('p_id').value = row ? row.id : 0;
  document.getElementById('p_nip').value = row ? row.nip_pptk : '';
  document.getElementById('p_nama').value = row ? row.nama_pptk : '';
  document.getElementById('p_pangkat').value = row ? (row.pangkat_pptk || '') : '';
  var skpdSel = document.getElementById('p_skpd_id');
  if (skpdSel) skpdSel.value = row ? row.skpd_id : '';
  document.getElementById('p_modal_title').textContent = row ? 'Ubah Pejabat PPTK' : 'Tambah Pejabat PPTK (TA <?= (int) $activeYear ?>)';
  document.getElementById('pptkModal').classList.add('show');
}
function closePptkModal() {
  document.getElementById('pptkModal').classList.remove('show');
}
</script>
<?= $this->endSection() ?>

