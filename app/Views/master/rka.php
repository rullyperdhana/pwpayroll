<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">RKA Sub-Kegiatan & Pagu Anggaran (TA <?= (int) $activeYear ?>)</h1>
    <p class="page-desc">Pengaturan Sub-Kegiatan RKA, Pejabat PPTK pengampu, dan monitoring realisasi anggaran</p>
  </div>
  <?php if ($canAction('create', 'rka')): ?>
  <button type="button" class="btn btn-primary" onclick="openRkaModal()">
    <i class="bi bi-plus-circle"></i> Tambah RKA Sub-Kegiatan
  </button>
  <?php endif; ?>
</div>

<div class="card">
  <form method="get" action="<?= site_url('rka') ?>" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:16px; align-items:flex-end;">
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
    <div style="width:165px;">
      <label class="form-label">Sumber Dana</label>
      <select name="sumber_dana" class="form-select">
        <option value="">-- Semua Dana --</option>
        <option value="APBD" <?= ($filterSumberDana ?? '') === 'APBD' ? 'selected' : '' ?>>APBD Murni</option>
        <option value="BLUD" <?= ($filterSumberDana ?? '') === 'BLUD' ? 'selected' : '' ?>>BLUD</option>
      </select>
    </div>
    <?php endif; ?>

    <div style="flex:1; min-width:220px;">
      <label class="form-label">Cari Kode / Sub-Kegiatan / PPTK</label>
      <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" placeholder="Ketik kata kunci...">
    </div>

    <div style="display:flex; gap:8px;">
      <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
      <?php if ($search !== '' || $filterSkpd || ! empty($filterSumberDana)): ?>
        <a href="<?= site_url('rka') ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:45px;">No</th>
          <th>SKPD & PPTK</th>
          <th>Kegiatan & Sub-Kegiatan</th>
          <th class="text-right">Pagu Anggaran</th>
          <th class="text-right">Realisasi</th>
          <th class="text-right">Sisa Pagu</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($list)): ?>
        <tr>
          <td colspan="7" class="text-center" style="padding:26px; color:var(--text-3);">Belum ada data RKA Sub-Kegiatan pada TA <?= (int) $activeYear ?>.</td>
        </tr>
        <?php else: ?>
          <?php foreach ($list as $i => $r):
            $pagu = (float) $r['pagu_anggaran'];
            $real = (float) $r['realisasi_anggaran'];
            $sisa = $pagu - $real;
          ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td>
              <div style="font-weight:700; font-size:0.82rem;">
                <?= esc($r['nama_skpd']) ?>
                <?php $sd = $r['sumber_dana'] ?? 'APBD'; ?>
                <span class="badge <?= $sd === 'BLUD' ? 'badge-warning' : 'badge-info' ?>" style="font-size:0.65rem; padding:1px 6px; margin-left:4px;"><?= esc($sd) ?></span>
              </div>
              <div style="font-size:0.75rem; color:var(--text-3);">PPTK: <?= esc($r['nama_pptk']) ?></div>
            </td>
            <td>
              <div style="font-weight:600; font-size:0.82rem;"><code><?= esc($r['kode_sub_giat']) ?></code> — <?= esc($r['nama_sub_giat']) ?></div>
              <div style="font-size:0.74rem; color:var(--text-3);">Giat: <?= esc($r['kode_giat']) ?> <?= esc($r['nama_giat']) ?></div>
            </td>
            <td class="text-right" style="font-weight:600;"><?= rupiah($pagu) ?></td>
            <td class="text-right" style="color:var(--success); font-weight:700;">
              <?= rupiah($real) ?>
              <div style="font-size:0.72rem; color:var(--text-3);"><?= (int) $r['jumlah_bulan_bayar'] ?>x bayar</div>
            </td>
            <td class="text-right" style="font-weight:600; color:<?= $sisa < 0 ? 'var(--error)' : 'var(--text)' ?>;"><?= rupiah($sisa) ?></td>
            <td class="text-center">
              <?php
                $rkaCanEdit   = $canAction('edit', 'rka');
                $rkaCanDelete = $canAction('delete', 'rka');
              ?>
              <?php if (! $rkaCanEdit && ! $rkaCanDelete): ?>
                <span style="font-size:0.75rem; color:var(--text-3);">—</span>
              <?php else: ?>
              <div style="display:inline-flex; gap:5px;">
                <?php if ($rkaCanEdit): ?>
                <button type="button" class="btn btn-sm btn-secondary"
                  onclick='openRkaModal(<?= json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                  <i class="bi bi-pencil"></i>
                </button>
                <?php endif; ?>
                <?php if ($rkaCanDelete): ?>
                <form action="<?= site_url('rka/delete/' . $r['id']) ?>" method="post" onsubmit="return confirm('Hapus RKA Sub-Kegiatan ini?');" style="margin:0;">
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

<!-- Modal RKA -->
<div class="modal-backdrop" id="rkaModal">
  <div class="modal-box" style="max-width:680px;">
    <form action="<?= site_url('rka/save') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="r_id" value="0">
      <div class="modal-header">
        <span id="r_modal_title">Tambah RKA Sub-Kegiatan</span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="closeRkaModal()">✕</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Pejabat PPTK Pengampu (TA <?= (int) $activeYear ?>) <span style="color:var(--error);">*</span></label>
          <select name="pptk_id" id="r_pptk_id" class="form-select" required>
            <option value="">-- Pilih Pejabat PPTK --</option>
            <?php foreach ($pptkList as $pt): ?>
              <option value="<?= (int) $pt['id'] ?>">
                <?= $isSuper ? '[' . esc($pt['nama_skpd']) . '] ' : '' ?><?= esc($pt['nama_pptk']) ?> (<?= esc($pt['nip_pptk']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group" style="background:var(--field); padding:12px; border-radius:var(--radius-sm); border:1px solid var(--border);">
          <label class="form-label">Bantuan Pilih Cepat dari Master Kegiatan APBD (Opsional)</label>
          <select id="r_giat_helper" class="form-select" style="margin-bottom:8px;">
            <option value="">-- Pilih Master Kegiatan untuk mengisi otomatis --</option>
            <?php foreach ($giatList as $g): ?>
              <option value="<?= (int) $g['id_giat'] ?>" data-kode="<?= esc($g['kode_giat']) ?>" data-nama="<?= esc($g['nama_giat']) ?>">
                <?= esc($g['kode_giat']) ?> — <?= esc($g['nama_giat']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <select id="r_sub_helper" class="form-select">
            <option value="">-- Pilih Master Sub-Kegiatan --</option>
          </select>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Kode Kegiatan</label>
            <input type="text" name="kode_giat" id="r_kode_giat" class="form-control" placeholder="Contoh: 5.02.01.1.02">
          </div>
          <div class="form-group">
            <label class="form-label">Nama Kegiatan</label>
            <input type="text" name="nama_giat" id="r_nama_giat" class="form-control" placeholder="Administrasi Keuangan Perangkat Daerah">
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Kode Sub-Kegiatan <span style="color:var(--error);">*</span></label>
            <input type="text" name="kode_sub_giat" id="r_kode_sub" class="form-control" required placeholder="Contoh: 5.02.01.1.02.0001">
          </div>
          <div class="form-group">
            <label class="form-label">Nama Sub-Kegiatan <span style="color:var(--error);">*</span></label>
            <input type="text" name="nama_sub_giat" id="r_nama_sub" class="form-control" required placeholder="Penyediaan Gaji dan Tunjangan ASN">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Pagu Anggaran Sub-Kegiatan (Rp)</label>
          <input type="text" inputmode="numeric" name="pagu_anggaran" id="r_pagu" class="form-control rupiah-input" value="0">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeRkaModal()">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan RKA</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function openRkaModal(row) {
  document.getElementById('r_id').value = row ? row.id : 0;
  document.getElementById('r_pptk_id').value = row ? row.pptk_id : '';
  document.getElementById('r_kode_giat').value = row ? (row.kode_giat || '') : '';
  document.getElementById('r_nama_giat').value = row ? (row.nama_giat || '') : '';
  document.getElementById('r_kode_sub').value = row ? (row.kode_sub_giat || '') : '';
  document.getElementById('r_nama_sub').value = row ? (row.nama_sub_giat || '') : '';
  window.setRupiahValue(document.getElementById('r_pagu'), row ? (row.pagu_anggaran || 0) : 0);
  document.getElementById('r_modal_title').textContent = row ? 'Ubah RKA Sub-Kegiatan' : 'Tambah RKA Sub-Kegiatan';
  document.getElementById('rkaModal').classList.add('show');
}
function closeRkaModal() {
  document.getElementById('rkaModal').classList.remove('show');
}

document.getElementById('r_giat_helper').addEventListener('change', function () {
  var opt = this.options[this.selectedIndex];
  var subSel = document.getElementById('r_sub_helper');
  if (!this.value) return;
  document.getElementById('r_kode_giat').value = opt.getAttribute('data-kode') || '';
  document.getElementById('r_nama_giat').value = opt.getAttribute('data-nama') || '';
  subSel.innerHTML = '<option value="">Memuat sub-kegiatan...</option>';
  fetch('<?= site_url('kegiatan/sub-by-giat/') ?>' + encodeURIComponent(this.value))
    .then(function (r) { return r.json(); })
    .then(function (res) {
      var h = '<option value="">-- Pilih Sub-Kegiatan --</option>';
      (res.data || []).forEach(function (s) {
        h += '<option value="' + s.id_sub_giat + '" data-kode="' + s.kode_sub_giat.replace(/"/g, '&quot;') + '" data-nama="' + s.nama_sub_giat.replace(/"/g, '&quot;') + '">' +
             s.kode_sub_giat + ' — ' + s.nama_sub_giat + '</option>';
      });
      subSel.innerHTML = h;
    });
});

document.getElementById('r_sub_helper').addEventListener('change', function () {
  var opt = this.options[this.selectedIndex];
  if (!this.value) return;
  document.getElementById('r_kode_sub').value = opt.getAttribute('data-kode') || '';
  document.getElementById('r_nama_sub').value = opt.getAttribute('data-nama') || '';
});
</script>
<?= $this->endSection() ?>

