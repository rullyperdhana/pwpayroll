<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Referensi Standar Gaji PPPK-PW (Kontrol Terpusat)</h1>
    <p class="page-desc">Tabel acuan nominal gaji pokok, tunjangan, dan batas plafon yang dikelola khusus oleh Admin BPKAD / Superadmin</p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <form action="<?= site_url('referensi-gaji/generate-existing') ?>" method="post" style="margin:0;" onsubmit="return confirm('Pindai daftar gaji pegawai eksisting dan tambahkan nominal yang belum terdaftar sebagai referensi?');">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-secondary">
        <i class="bi bi-database-down"></i> Muat dari Daftar Gaji Eksisting
      </button>
    </form>
    <button type="button" class="btn btn-primary" onclick="openRefModal()">
      <i class="bi bi-plus-circle"></i> Tambah Standar Referensi
    </button>
  </div>
</div>

<!-- Statistik Ringkas -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon indigo"><i class="bi bi-table"></i></div>
    <div>
      <div class="stat-value"><?= number_format((int) ($stats['total_ref'] ?? 0), 0, ',', '.') ?></div>
      <div class="stat-label">Total Item Referensi (<?= (int) ($stats['active_ref'] ?? 0) ?> Aktif)</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon emerald"><i class="bi bi-shield-check"></i></div>
    <div>
      <div class="stat-value"><?= number_format((int) ($stats['total_standar'] ?? 0), 0, ',', '.') ?></div>
      <div class="stat-label">Pegawai Ikut Standar Referensi</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon amber"><i class="bi bi-file-earmark-text"></i></div>
    <div>
      <div class="stat-value"><?= number_format((int) ($stats['total_custom'] ?? 0), 0, ',', '.') ?></div>
      <div class="stat-label">Pegawai SK Kontrak Individu</div>
    </div>
  </div>
</div>

<!-- Kebijakan Kontrol Input Operator SKPD -->
<div class="card" style="border-left:4px solid var(--accent); padding:16px 20px;">
  <form action="<?= site_url('referensi-gaji/policy') ?>" method="post" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
    <?= csrf_field() ?>
    <div style="flex:1; min-width:260px;">
      <div style="font-weight:700; font-size:0.94rem; color:var(--text); margin-bottom:3px;">
        <i class="bi bi-lock-fill" style="color:var(--accent);"></i> Kebijakan Kontrol Nominal Gaji pada Wilayah Operator SKPD
      </div>
      <div style="font-size:0.79rem; color:var(--text-3);">
        Atur apakah Operator SKPD diizinkan memasukkan nilai gaji berbeda (berdasarkan SK Kontrak Individu) atau dikunci penuh mengikuti Referensi Admin BPKAD.
      </div>
    </div>
    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
      <select name="allow_sk_individu_operator" class="form-select" style="width:auto; min-width:300px; font-weight:600;">
        <option value="1" <?= ($allowSkIndividuOp ?? '1') === '1' ? 'selected' : '' ?>>Izinkan SK Kontrak Individu (Wajib No. SK &amp; Validasi Plafon)</option>
        <option value="0" <?= ($allowSkIndividuOp ?? '1') !== '1' ? 'selected' : '' ?>>Kunci Ketat (Operator Wajib Ikut Standar Referensi Admin)</option>
      </select>
      <button type="submit" class="btn btn-primary btn-sm" style="padding:8px 16px;">
        <i class="bi bi-check2-circle"></i> Simpan Kebijakan
      </button>
    </div>
  </form>
</div>

<!-- Tabel Daftar Referensi Standar Gaji -->
<div class="card">
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:45px;">No</th>
          <th>Kode &amp; Nama Standar Referensi</th>
          <th>Golongan / Jabatan</th>
          <th>Sumber Dana</th>
          <th class="text-right">Gaji Pokok Acuan</th>
          <th class="text-right">Plafon Min – Maks</th>
          <th class="text-center">Pegawai</th>
          <th class="text-center">Status</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($list)): ?>
        <tr>
          <td colspan="9" class="text-center" style="padding:28px; color:var(--text-3);">Belum ada data referensi standar gaji.</td>
        </tr>
        <?php else: ?>
          <?php foreach ($list as $i => $r): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td>
              <div style="font-weight:700; font-size:0.85rem; color:var(--text);">
                <code><?= esc($r['kode_referensi']) ?></code> — <?= esc($r['nama_referensi']) ?>
              </div>
              <?php if (! empty($r['dasar_hukum'])): ?>
                <div style="font-size:0.74rem; color:var(--text-3); margin-top:2px;"><?= esc($r['dasar_hukum']) ?></div>
              <?php endif; ?>
            </td>
            <td>
              <div><strong><?= ! empty($r['golru']) ? 'Gol. ' . esc($r['golru']) : 'Semua Golongan' ?></strong></div>
              <div style="font-size:0.74rem; color:var(--text-3);"><?= esc($r['jabatan'] ?: 'Semua Jabatan') ?></div>
            </td>
            <td>
              <?php $sd = $r['sumber_dana'] ?? 'SEMUA'; ?>
              <span class="badge <?= $sd === 'BLUD' ? 'badge-warning' : ($sd === 'APBD' ? 'badge-info' : 'badge-success') ?>">
                <?= esc($sd) ?>
              </span>
            </td>
            <td class="text-right">
              <div style="font-weight:800; color:var(--text);"><?= rupiah($r['gapok_referensi']) ?></div>
              <?php if ((float) ($r['tunjangan_referensi'] ?? 0) > 0): ?>
                <div style="font-size:0.73rem; color:var(--text-3);">+ Tunj: <?= rupiah($r['tunjangan_referensi']) ?></div>
              <?php endif; ?>
            </td>
            <td class="text-right" style="font-size:0.78rem; color:var(--text-2);">
              <?php if ($r['batas_min'] !== null || $r['batas_maks'] !== null): ?>
                <?= $r['batas_min'] !== null ? rupiah($r['batas_min']) : '0' ?> s/d<br>
                <?= $r['batas_maks'] !== null ? rupiah($r['batas_maks']) : '∞' ?>
              <?php else: ?>
                <span style="color:var(--text-3);">Tanpa batas</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <span class="badge badge-info"><?= number_format((int) ($r['jumlah_pegawai'] ?? 0), 0, ',', '.') ?> org</span>
            </td>
            <td class="text-center">
              <?php if ((int) ($r['is_active'] ?? 1) === 1): ?>
                <span class="badge badge-success">Aktif</span>
              <?php else: ?>
                <span class="badge badge-danger">Nonaktif</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <div style="display:inline-flex; gap:5px; flex-wrap:wrap; justify-content:center;">
                <form action="<?= site_url('referensi-gaji/sync/' . $r['id']) ?>" method="post" onsubmit="return confirm('Terapkan nominal <?= esc($r['nama_referensi']) ?> ke seluruh pegawai aktif berstatus Standar (pegawai SK Kontrak Individu tetap terlindungi)?');" style="margin:0;">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-success" title="Terapkan ke Pegawai Standar">
                    <i class="bi bi-arrow-repeat"></i> Sync
                  </button>
                </form>
                <button type="button" class="btn btn-sm btn-secondary" onclick='openRefModal(<?= json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' title="Ubah">
                  <i class="bi bi-pencil"></i>
                </button>
                <form action="<?= site_url('referensi-gaji/delete/' . $r['id']) ?>" method="post" onsubmit="return confirm('Hapus referensi standar gaji ini?');" style="margin:0;">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah / Ubah Referensi Gaji -->
<div class="modal-backdrop" id="refModal">
  <div class="modal-box" style="max-width:680px;">
    <form action="<?= site_url('referensi-gaji/save') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="rf_id" value="0">
      <div class="modal-header">
        <span id="rf_title">Tambah Referensi Standar Gaji</span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="closeRefModal()">✕</button>
      </div>
      <div class="modal-body">
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Kode Referensi <span style="color:var(--error);">*</span></label>
            <input type="text" name="kode_referensi" id="rf_kode" class="form-control" required placeholder="Contoh: STD-GOL-IX">
          </div>
          <div class="form-group">
            <label class="form-label">Sumber Dana</label>
            <select name="sumber_dana" id="rf_sd" class="form-select">
              <option value="SEMUA">SEMUA (APBD &amp; BLUD)</option>
              <option value="APBD">APBD Murni (Kas Daerah)</option>
              <option value="BLUD">BLUD (Unit RSUD)</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Nama Standar Referensi <span style="color:var(--error);">*</span></label>
          <input type="text" name="nama_referensi" id="rf_nama" class="form-control" required placeholder="Contoh: Standar Golongan IX (S-1 / D-IV)">
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Berlaku untuk Golongan (Opsional)</label>
            <select name="golru" id="rf_golru" class="form-select">
              <option value="">-- Semua Golongan --</option>
              <?php foreach ($golruOptions as $gCode => $gLbl): ?>
                <option value="<?= esc($gCode) ?>"><?= esc($gLbl) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Berlaku untuk Jabatan (Opsional)</label>
            <select name="jabatan" id="rf_jabatan" class="form-select">
              <option value="">-- Semua Jabatan --</option>
              <?php foreach ($jabatanList as $jb): ?>
                <option value="<?= esc($jb) ?>"><?= esc($jb) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Gaji Pokok Acuan (Rp) <span style="color:var(--error);">*</span></label>
            <input type="text" inputmode="numeric" name="gapok_referensi" id="rf_gapok" class="form-control rupiah-input" required value="0">
          </div>
          <div class="form-group">
            <label class="form-label">Tunjangan Default (Rp)</label>
            <input type="text" inputmode="numeric" name="tunjangan_referensi" id="rf_tunj" class="form-control rupiah-input" value="0">
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Plafon Batas Minimal SK Individu (Rp)</label>
            <input type="text" inputmode="numeric" name="batas_min" id="rf_min" class="form-control rupiah-input" placeholder="Kosongkan jika bebas">
          </div>
          <div class="form-group">
            <label class="form-label">Plafon Batas Maksimal SK Individu (Rp)</label>
            <input type="text" inputmode="numeric" name="batas_maks" id="rf_max" class="form-control rupiah-input" placeholder="Kosongkan jika bebas">
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Dasar Hukum / Keterangan SK</label>
            <input type="text" name="dasar_hukum" id="rf_dasar" class="form-control" placeholder="Contoh: SK Gubernur / SSH TA 2027">
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Status Aktif</label>
            <select name="is_active" id="rf_active" class="form-select">
              <option value="1">Aktif (Tersedia di Form Pegawai)</option>
              <option value="0">Nonaktif</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeRefModal()">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Referensi</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function openRefModal(row) {
  document.getElementById('rf_id').value      = row ? row.id : 0;
  document.getElementById('rf_kode').value    = row ? (row.kode_referensi || '') : '';
  document.getElementById('rf_nama').value    = row ? (row.nama_referensi || '') : '';
  document.getElementById('rf_golru').value   = row ? (row.golru || '') : '';
  document.getElementById('rf_jabatan').value = row ? (row.jabatan || '') : '';
  document.getElementById('rf_sd').value      = row ? (row.sumber_dana || 'SEMUA') : 'SEMUA';
  window.setRupiahValue(document.getElementById('rf_gapok'), row ? (row.gapok_referensi || 0) : 0);
  window.setRupiahValue(document.getElementById('rf_tunj'), row ? (row.tunjangan_referensi || 0) : 0);
  window.setRupiahValue(document.getElementById('rf_min'), (row && row.batas_min !== null) ? row.batas_min : '');
  window.setRupiahValue(document.getElementById('rf_max'), (row && row.batas_maks !== null) ? row.batas_maks : '');
  document.getElementById('rf_dasar').value   = row ? (row.dasar_hukum || '') : '';
  document.getElementById('rf_active').value  = row ? (row.is_active ?? 1) : 1;
  document.getElementById('rf_title').textContent = row ? 'Ubah Referensi Standar Gaji' : 'Tambah Referensi Standar Gaji';
  document.getElementById('refModal').classList.add('show');
}
function closeRefModal() {
  document.getElementById('refModal').classList.remove('show');
}
</script>
<?= $this->endSection() ?>
