<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Audit Trail &amp; Log Aktivitas Sistem</h1>
    <p class="page-desc">Rekam jejak seluruh perubahan gaji, mutasi pegawai, persetujuan SP2D, ekspor CMS Bank, dan autentikasi pengguna</p>
  </div>
</div>

<div class="card">
  <form method="get" action="<?= site_url('audit-logs') ?>" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px; align-items:flex-end;">
    <div style="min-width:220px;">
      <label class="form-label">Filter Jenis Aksi</label>
      <select name="action" class="form-select">
        <option value="">-- Semua Aktivitas --</option>
        <?php foreach ($actions as $act): ?>
          <option value="<?= esc($act['action']) ?>" <?= $filterAction === $act['action'] ? 'selected' : '' ?>>
            <?= esc($act['action']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div style="flex:1; min-width:240px;">
      <label class="form-label">Cari Pengguna / Deskripsi / IP Address</label>
      <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" placeholder="Ketik username, NIP, kata kunci, atau alamat IP...">
    </div>

    <div style="display:flex; gap:8px;">
      <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
      <?php if ($filterAction || $search): ?>
        <a href="<?= site_url('audit-logs') ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:155px;">Waktu (WITA)</th>
          <th style="width:170px;">Pengguna &amp; Role</th>
          <th style="width:160px;">Kode Aksi</th>
          <th>Deskripsi Aktivitas</th>
          <th style="width:125px;">IP Address</th>
          <th class="text-center" style="width:95px;">Data Diff</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($logs)): ?>
        <tr>
          <td colspan="6" class="text-center" style="padding:28px; color:var(--text-3);">Belum ada catatan aktivitas yang sesuai pencarian.</td>
        </tr>
        <?php else: ?>
          <?php foreach ($logs as $lg):
            $act = (string) $lg['action'];
            $badgeCls = str_contains($act, 'DELETE') || str_contains($act, 'FAILED') || str_contains($act, 'BLOCKED')
                ? 'badge-danger'
                : (str_contains($act, 'CREATE') || str_contains($act, 'SUCCESS') ? 'badge-success' : 'badge-info');
            $hasDiff = ! empty($lg['old_values']) || ! empty($lg['new_values']);
          ?>
          <tr>
            <td style="font-size:0.78rem; font-family:monospace; color:var(--text-2);"><?= esc($lg['created_at']) ?></td>
            <td>
              <div style="font-weight:700; font-size:0.82rem;"><?= esc($lg['username'] ?: 'guest') ?></div>
              <div style="font-size:0.72rem; color:var(--text-3); text-transform:uppercase;"><?= esc($lg['role'] ?: '-') ?></div>
            </td>
            <td><span class="badge <?= $badgeCls ?>"><?= esc($act) ?></span></td>
            <td style="font-size:0.83rem;">
              <?= esc($lg['description']) ?>
              <?php if (! empty($lg['entity_type'])): ?>
                <span style="font-size:0.73rem; color:var(--text-3);">(<code><?= esc($lg['entity_type']) ?><?= $lg['entity_id'] ? '#' . (int) $lg['entity_id'] : '' ?></code>)</span>
              <?php endif; ?>
            </td>
            <td style="font-size:0.78rem; font-family:monospace;"><?= esc($lg['ip_address'] ?: '-') ?></td>
            <td class="text-center">
              <?php if ($hasDiff): ?>
                <button type="button" class="btn btn-sm btn-secondary"
                  onclick='showDiffModal(<?= json_encode([
                      "action" => $lg["action"],
                      "desc"   => $lg["description"],
                      "old"    => $lg["old_values"] ? json_decode($lg["old_values"], true) : null,
                      "new"    => $lg["new_values"] ? json_decode($lg["new_values"], true) : null,
                  ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                  <i class="bi bi-code-square"></i> Diff
                </button>
              <?php else: ?>
                <span style="color:var(--text-3); font-size:0.75rem;">—</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if (isset($pager)): ?>
    <div style="margin-top:16px; display:flex; justify-content:flex-end;">
      <?= $pager->links('default', 'default_full') ?>
    </div>
  <?php endif; ?>
</div>

<!-- Modal JSON Diff -->
<div class="modal-backdrop" id="diffModal">
  <div class="modal-box" style="max-width:640px;">
    <div class="modal-header">
      <span id="diffTitle">Rincian Perubahan Data</span>
      <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('diffModal').classList.remove('show')">✕</button>
    </div>
    <div class="modal-body">
      <div id="diffDesc" style="font-size:0.84rem; margin-bottom:12px; font-weight:600;"></div>
      <div class="grid-2">
        <div>
          <div style="font-size:0.75rem; font-weight:700; color:var(--error); margin-bottom:4px;">NILAI SEBELUM (OLD)</div>
          <pre id="diffOld" style="background:var(--field); border:1px solid var(--border); padding:10px; border-radius:8px; font-size:0.76rem; overflow:auto; max-height:280px;"></pre>
        </div>
        <div>
          <div style="font-size:0.75rem; font-weight:700; color:var(--success); margin-bottom:4px;">NILAI SESUDAH (NEW)</div>
          <pre id="diffNew" style="background:var(--field); border:1px solid var(--border); padding:10px; border-radius:8px; font-size:0.76rem; overflow:auto; max-height:280px;"></pre>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function showDiffModal(d) {
  document.getElementById('diffTitle').textContent = 'Detail Perubahan — ' + d.action;
  document.getElementById('diffDesc').textContent = d.desc || '';
  document.getElementById('diffOld').textContent = d.old ? JSON.stringify(d.old, null, 2) : '(Tidak ada data awal)';
  document.getElementById('diffNew').textContent = d.new ? JSON.stringify(d.new, null, 2) : '(Tidak ada data baru)';
  document.getElementById('diffModal').classList.add('show');
}
</script>
<?= $this->endSection() ?>

