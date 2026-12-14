<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
  <div>
    <h1 class="page-title">Manajemen Pengguna &amp; Hak Akses Peran</h1>
    <p class="page-desc">Kelola akun pengguna, persetujuan operator SKPD, serta konfigurasi hak akses modul dan aksi per Peran (Role)</p>
  </div>
  <?php if ($activeTab === 'users' && $canAction('create', 'users')): ?>
  <button type="button" class="btn btn-primary" onclick="document.getElementById('createUserModal').classList.add('show')">
    <i class="bi bi-person-plus"></i> Buat Pengguna Baru
  </button>
  <?php endif; ?>
</div>

<!-- Tabs Navigasi -->
<div class="nav-tabs">
  <a href="<?= site_url('users?tab=users') ?>" class="tab-link <?= $activeTab === 'users' ? 'active' : '' ?>">
    <i class="bi bi-people"></i> <span>Daftar Pengguna &amp; Approval</span>
    <span class="badge badge-info" style="margin-left:4px;"><?= count($users) ?></span>
  </a>
  <a href="<?= site_url('users?tab=roles') ?>" class="tab-link <?= $activeTab === 'roles' ? 'active' : '' ?>">
    <i class="bi bi-shield-lock"></i> <span>Matriks Hak Akses Peran (Role Permissions)</span>
  </a>
</div>

<?php if ($activeTab === 'users'): ?>
<!-- TAB 1: DAFTAR PENGGUNA & APPROVAL -->
<div class="card">
  <form method="get" action="<?= site_url('users') ?>" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:16px; align-items:flex-end;">
    <input type="hidden" name="tab" value="users">
    <div style="min-width:190px;">
      <label class="form-label">Status Akun</label>
      <select name="status" class="form-select">
        <option value="">-- Semua Status --</option>
        <option value="pending" <?= $filterStatus === 'pending' ? 'selected' : '' ?>>Menunggu Persetujuan (Pending)</option>
        <option value="approved" <?= $filterStatus === 'approved' ? 'selected' : '' ?>>Aktif / Disetujui (Approved)</option>
        <option value="rejected" <?= $filterStatus === 'rejected' ? 'selected' : '' ?>>Ditolak (Rejected)</option>
      </select>
    </div>

    <div style="flex:1; min-width:240px;">
      <label class="form-label">Cari Username / NIP / Email / SKPD</label>
      <input type="text" name="q" value="<?= esc($search ?? '') ?>" class="form-control" placeholder="Ketik NIP, email, atau nama SKPD...">
    </div>

    <div style="display:flex; gap:8px;">
      <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
      <?php if ($filterStatus || $search): ?>
        <a href="<?= site_url('users?tab=users') ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:40px;">No</th>
          <th>Username / NIP &amp; Email</th>
          <th>Peran (Role)</th>
          <th>Hak Akses</th>
          <th>SKPD / Instansi</th>
          <th>Berkas SK</th>
          <th class="text-center">Status</th>
          <th class="text-center">Aksi &amp; Konfigurasi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $i => $u):
          $roleCls = match ($u['role']) {
              'superadmin'  => 'badge-danger',
              'admin'       => 'badge-warning',
              'verifikator' => 'badge-info',
              'koordinator' => 'badge-success',
              default       => 'badge-info',
          };
          $hasCustom = ! empty($u['has_custom_permissions']);
        ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td>
            <div style="font-weight:700;"><?= esc($u['username']) ?></div>
            <div style="font-size:0.76rem; color:var(--text-3);"><?= esc($u['email']) ?></div>
          </td>
          <td>
            <span class="badge <?= $roleCls ?>"><?= esc(strtoupper($u['role'])) ?></span>
          </td>
          <td>
            <?php if ($u['role'] === 'superadmin'): ?>
              <span class="badge badge-danger" title="Superadmin memiliki akses tak terbatas ke semua menu &amp; aksi">Full Root</span>
            <?php elseif ($hasCustom): ?>
              <span class="badge badge-warning" title="Pengguna ini memiliki hak akses kustom yang diatur khusus"><i class="bi bi-sliders"></i> Kustom User</span>
            <?php else: ?>
              <span class="badge badge-info" title="Mengikuti hak akses standar bawaan perannya"><i class="bi bi-diagram-3"></i> Standar Peran</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($u['role'] === 'verifikator'):
              $vIds = \App\Models\UserModel::parseSkpdIds($u['verifikator_skpd_ids'] ?? '');
              if (empty($vIds)): ?>
                <span class="badge badge-info" style="font-size:0.71rem;"><i class="bi bi-globe"></i> Seluruh SKPD Pemprov Kalsel</span>
              <?php else:
                $vNames = array_values(array_filter(array_map(static fn (int $sid): string => (string) ($skpdNameMap[$sid] ?? ''), $vIds)));
                $previewNames = array_slice($vNames, 0, 2);
                $moreCnt = max(0, count($vNames) - count($previewNames));
              ?>
                <span class="badge badge-warning" style="font-size:0.71rem;" title="<?= esc(implode(', ', $vNames)) ?>">
                  <i class="bi bi-building-check"></i> <?= count($vIds) ?> SKPD Binaan
                </span>
                <div style="font-size:0.72rem; color:var(--text-2); margin-top:3px; max-width:260px;" title="<?= esc(implode(', ', $vNames)) ?>">
                  <?= esc(implode(', ', $previewNames)) ?><?= $moreCnt > 0 ? ' <strong>(+' . $moreCnt . ' lainnya)</strong>' : '' ?>
                </div>
              <?php endif; ?>
            <?php else: ?>
              <?= esc($u['nama_skpd'] ?: (in_array($u['role'], ['superadmin', 'admin'], true) ? 'Seluruh SKPD Pemprov Kalsel' : '-')) ?>
              <?php if ($u['role'] === 'koordinator'): ?>
                <div style="font-size:0.72rem; color:var(--success); font-weight:600;">+ Seluruh UPTD / Cabang Dinas / Biro di bawahnya</div>
              <?php endif; ?>
            <?php endif; ?>
          </td>
          <td>
            <?php if (! empty($u['upload_file'])): ?>
              <a href="<?= base_url('uploads/' . $u['upload_file']) ?>" target="_blank" class="btn btn-sm btn-secondary">
                <i class="bi bi-paperclip"></i> Lihat SK
              </a>
            <?php else: ?>
              <span style="color:var(--text-3); font-size:0.78rem;">-</span>
            <?php endif; ?>
          </td>
          <td class="text-center">
            <?php if ($u['status'] === 'approved'): ?>
              <span class="badge badge-success">Approved</span>
            <?php elseif ($u['status'] === 'pending'): ?>
              <span class="badge badge-warning">Pending</span>
            <?php else: ?>
              <span class="badge badge-danger">Rejected</span>
            <?php endif; ?>
          </td>
          <td class="text-center">
            <?php
              $usrCanEdit   = $canAction('edit', 'users');
              $usrCanDelete = $canAction('delete', 'users');
            ?>
            <div style="display:inline-flex; gap:5px; flex-wrap:wrap; justify-content:center;">
              <?php if ($usrCanEdit): ?>
                <?php if ($u['status'] !== 'approved'): ?>
                  <form action="<?= site_url('users/status/' . $u['id']) ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="status" value="approved">
                    <button type="submit" class="btn btn-sm btn-success" title="Setujui Akun"><i class="bi bi-check-lg"></i> Setujui</button>
                  </form>
                <?php endif; ?>

                <?php if ($u['status'] === 'pending'): ?>
                  <form action="<?= site_url('users/status/' . $u['id']) ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="status" value="rejected">
                    <button type="submit" class="btn btn-sm btn-danger" title="Tolak"><i class="bi bi-x-lg"></i></button>
                  </form>
                <?php endif; ?>

                <!-- Edit Pengguna -->
                <button type="button" class="btn btn-sm btn-secondary" title="Edit Pengguna &amp; Peran"
                  onclick="openEditUserModal(<?= (int) $u['id'] ?>, '<?= esc($u['username'], 'js') ?>', '<?= esc($u['email'], 'js') ?>', '<?= esc($u['role'], 'js') ?>', '<?= esc($u['institution'] ?? '', 'js') ?>', '<?= esc($u['verifikator_skpd_ids'] ?? '', 'js') ?>')">
                  <i class="bi bi-pencil-square"></i>
                </button>

                <!-- Tombol Atur Hak Akses User -->
                <?php if ($u['role'] !== 'superadmin'): ?>
                  <button type="button" class="btn btn-sm btn-info" title="Atur Hak Akses Spesifik Pengguna Ini"
                    onclick="openUserPermModal(<?= (int) $u['id'] ?>, '<?= esc($u['username'], 'js') ?>', '<?= esc($u['role'], 'js') ?>')">
                    <i class="bi bi-sliders"></i> Hak Akses
                  </button>
                <?php endif; ?>

                <button type="button" class="btn btn-sm btn-secondary" title="Reset Kata Sandi"
                  onclick="openResetModal(<?= (int) $u['id'] ?>, '<?= esc($u['username'], 'js') ?>')">
                  <i class="bi bi-key"></i>
                </button>
              <?php endif; ?>

              <?php if ($usrCanDelete && (int) $u['id'] !== (int) ($currentUser['id'] ?? 0)): ?>
                <form action="<?= site_url('users/delete/' . $u['id']) ?>" method="post" onsubmit="return confirm('Hapus akun <?= esc($u['username'], 'js') ?>?');" style="margin:0;">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php else: ?>
<!-- TAB 2: MATRIKS HAK AKSES PERAN (ROLE PERMISSIONS) -->
<div class="role-pills">
  <?php foreach ($roles as $rKey => $rLabel): ?>
    <a href="<?= site_url('users?tab=roles&role=' . urlencode($rKey)) ?>" class="role-pill <?= $selectedRole === $rKey ? 'active' : '' ?>">
      <i class="bi <?= match($rKey) {
        'superadmin'  => 'bi-shield-shaded',
        'admin'       => 'bi-shield-check',
        'verifikator' => 'bi-clipboard2-check-fill',
        'koordinator' => 'bi-diagram-3-fill',
        default       => 'bi-person-badge',
      } ?>"></i>
      <span><?= esc($rLabel) ?></span>
    </a>
  <?php endforeach; ?>
</div>

<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px; margin-bottom:18px;">
    <div>
      <h2 style="font-size:1.15rem; font-weight:800; display:flex; align-items:center; gap:8px;">
        <i class="bi bi-sliders" style="color:var(--accent);"></i>
        Konfigurasi Hak Akses Peran: <span style="color:var(--accent);"><?= esc($roles[$selectedRole] ?? strtoupper($selectedRole)) ?></span>
      </h2>
      <p style="font-size:0.85rem; color:var(--text-3); margin-top:4px;">
        Tentukan menu mana saja yang boleh dibuka oleh peran ini serta batasan aksi (Tambah, Ubah, Hapus, Ekspor/Cetak, dan Verifikasi SP2D).
      </p>
    </div>

    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <button type="button" class="btn btn-sm btn-secondary" onclick="toggleAllPermCheckboxes(true)">
        <i class="bi bi-check-all"></i> Centang Semua
      </button>
      <button type="button" class="btn btn-sm btn-secondary" onclick="toggleAllPermCheckboxes(false)">
        <i class="bi bi-dash-circle"></i> Hapus Semua
      </button>
      <form action="<?= site_url('users/role-permissions/reset') ?>" method="post" onsubmit="return confirm('Kembalikan hak akses peran <?= esc(strtoupper($selectedRole)) ?> ke standar default sistem?');" style="margin:0;">
        <?= csrf_field() ?>
        <input type="hidden" name="role" value="<?= esc($selectedRole) ?>">
        <button type="submit" class="btn btn-sm btn-secondary" title="Kembalikan ke Default">
          <i class="bi bi-arrow-counterclockwise"></i> Reset ke Default
        </button>
      </form>
    </div>
  </div>

  <?php if ($selectedRole === 'superadmin'): ?>
    <div class="alert alert-warning">
      <i class="bi bi-shield-exclamation"></i>
      <span>Peran <strong>Superadmin</strong> memiliki wewenang penuh tanpa batas ke seluruh modul dan aksi sistem untuk menjamin ketersediaan akses administrasi utama.</span>
    </div>
  <?php endif; ?>

  <form action="<?= site_url('users/role-permissions') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="role" value="<?= esc($selectedRole) ?>">

    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th style="min-width:240px;">Menu / Modul Sistem</th>
            <th class="text-center" style="width:110px;" title="Boleh membuka menu &amp; melihat data">Buka Menu<br><small style="font-weight:400;">(View)</small></th>
            <th class="text-center" style="width:100px;" title="Boleh menambah data baru">Tambah<br><small style="font-weight:400;">(Create)</small></th>
            <th class="text-center" style="width:100px;" title="Boleh mengubah / edit data">Ubah<br><small style="font-weight:400;">(Edit)</small></th>
            <th class="text-center" style="width:100px;" title="Boleh menghapus data">Hapus<br><small style="font-weight:400;">(Delete)</small></th>
            <th class="text-center" style="width:110px;" title="Boleh mengunduh laporan Excel/Cetak/CMS Bank">Ekspor/Cetak<br><small style="font-weight:400;">(Export)</small></th>
            <th class="text-center" style="width:120px;" title="Boleh verifikasi daftar SKPD dan pengesahan SP2D BPKAD">Verifikasi<br><small style="font-weight:400;">(Approval)</small></th>
          </tr>
        </thead>
        <tbody>
          <?php
          $currentCat = '';
          foreach ($modules as $mKey => $mDef):
            if ($mDef['category'] !== $currentCat):
              $currentCat = $mDef['category'];
          ?>
            <tr>
              <td colspan="7" class="perm-category-header">
                <i class="bi bi-folder2-open"></i> <?= esc($currentCat) ?>
              </td>
            </tr>
          <?php
            endif;
            $p = $roleMatrix[$mKey] ?? [];
            $canV = ! empty($p['can_view']);
            $canC = ! empty($p['can_create']);
            $canE = ! empty($p['can_edit']);
            $canD = ! empty($p['can_delete']);
            $canX = ! empty($p['can_export']);
            $canP = ! empty($p['can_verify']);
          ?>
          <tr>
            <td>
              <div style="font-weight:700; display:flex; align-items:center; gap:8px;">
                <i class="bi <?= esc($mDef['icon']) ?>" style="color:var(--accent);"></i>
                <?= esc($mDef['name']) ?>
                <code style="font-size:0.72rem; color:var(--text-3); font-weight:400;"><?= esc($mDef['url']) ?></code>
              </div>
              <div style="font-size:0.77rem; color:var(--text-3); margin-top:2px;">
                <?= esc($mDef['desc']) ?>
              </div>
            </td>

            <!-- Buka Menu (View) -->
            <td class="text-center">
              <input type="checkbox" class="perm-check perm-action-view" name="perms[<?= $mKey ?>][can_view]" value="1"
                <?= $canV ? 'checked' : '' ?> <?= $selectedRole === 'superadmin' ? 'disabled' : '' ?>>
            </td>

            <!-- Tambah (Create) -->
            <td class="text-center">
              <?php if (in_array('create', $mDef['actions'], true)): ?>
                <input type="checkbox" class="perm-check perm-action-other" name="perms[<?= $mKey ?>][can_create]" value="1"
                  <?= $canC ? 'checked' : '' ?> <?= $selectedRole === 'superadmin' ? 'disabled' : '' ?>>
              <?php else: ?>
                <span style="color:var(--text-3); font-size:0.8rem;">-</span>
              <?php endif; ?>
            </td>

            <!-- Ubah (Edit) -->
            <td class="text-center">
              <?php if (in_array('edit', $mDef['actions'], true)): ?>
                <input type="checkbox" class="perm-check perm-action-other" name="perms[<?= $mKey ?>][can_edit]" value="1"
                  <?= $canE ? 'checked' : '' ?> <?= $selectedRole === 'superadmin' ? 'disabled' : '' ?>>
              <?php else: ?>
                <span style="color:var(--text-3); font-size:0.8rem;">-</span>
              <?php endif; ?>
            </td>

            <!-- Hapus (Delete) -->
            <td class="text-center">
              <?php if (in_array('delete', $mDef['actions'], true)): ?>
                <input type="checkbox" class="perm-check perm-action-other" name="perms[<?= $mKey ?>][can_delete]" value="1"
                  <?= $canD ? 'checked' : '' ?> <?= $selectedRole === 'superadmin' ? 'disabled' : '' ?>>
              <?php else: ?>
                <span style="color:var(--text-3); font-size:0.8rem;">-</span>
              <?php endif; ?>
            </td>

            <!-- Ekspor (Export) -->
            <td class="text-center">
              <?php if (in_array('export', $mDef['actions'], true)): ?>
                <input type="checkbox" class="perm-check perm-action-other" name="perms[<?= $mKey ?>][can_export]" value="1"
                  <?= $canX ? 'checked' : '' ?> <?= $selectedRole === 'superadmin' ? 'disabled' : '' ?>>
              <?php else: ?>
                <span style="color:var(--text-3); font-size:0.8rem;">-</span>
              <?php endif; ?>
            </td>

            <!-- Verifikasi (Verify) -->
            <td class="text-center">
              <?php if (in_array('verify', $mDef['actions'], true)): ?>
                <input type="checkbox" class="perm-check perm-action-other" name="perms[<?= $mKey ?>][can_verify]" value="1"
                  <?= $canP ? 'checked' : '' ?> <?= $selectedRole === 'superadmin' ? 'disabled' : '' ?>>
              <?php else: ?>
                <span style="color:var(--text-3); font-size:0.8rem;">-</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if ($selectedRole !== 'superadmin'): ?>
    <div style="display:flex; justify-content:flex-end; margin-top:20px;">
      <button type="submit" class="btn btn-primary" style="padding:11px 24px; font-weight:700;">
        <i class="bi bi-check2-circle"></i> Simpan Matriks Hak Akses Peran: <?= esc(strtoupper($selectedRole)) ?>
      </button>
    </div>
    <?php endif; ?>
  </form>
</div>
<?php endif; ?>

<!-- Modal Buat User Baru -->
<div class="modal-backdrop" id="createUserModal">
  <div class="modal-box">
    <form action="<?= site_url('users/store') ?>" method="post" onsubmit="updateVerifSkpdCount('u')">
      <?= csrf_field() ?>
      <div class="modal-header">
        <span>Buat Akun Pengguna Baru</span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('createUserModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Username / NIP <span style="color:var(--error);">*</span></label>
          <input type="text" name="username" class="form-control" required placeholder="NIP 18 digit atau username">
        </div>
        <div class="form-group">
          <label class="form-label">Alamat Email <span style="color:var(--error);">*</span></label>
          <input type="email" name="email" class="form-control" required placeholder="operator@kalselprov.go.id">
        </div>
        <div class="form-group">
          <label class="form-label">Kata Sandi Awal <span style="color:var(--error);">*</span></label>
          <input type="password" name="password" class="form-control" required minlength="8" placeholder="Min. 8 karakter (Huruf Besar, Kecil & Angka)">
          <div style="font-size:0.72rem; color:var(--text-3); margin-top:3px;">Wajib kombinasi huruf besar (A-Z), huruf kecil (a-z), dan angka (0-9).</div>
          <label style="display:flex; align-items:center; gap:7px; font-size:0.78rem; margin-top:8px; cursor:pointer;">
            <input type="hidden" name="must_change_password" value="0">
            <input type="checkbox" name="must_change_password" value="1" checked>
            <span>Wajib ganti kata sandi saat login pertama (Force Change Password)</span>
          </label>
        </div>
        <div class="form-group">
          <label class="form-label">Peran (Role)</label>
          <select name="role" id="u_role" class="form-select" onchange="syncUserRoleSkpd('u_role', 'u_skpd_wrap', 'u_verif_skpd_wrap')">
            <option value="operator">Operator SKPD / Sub-Unit</option>
            <option value="koordinator">Koordinator SKPD Induk (Membawahi UPTD / Biro)</option>
            <option value="verifikator">Verifikator Berkas SP2D (BPKAD)</option>
            <option value="admin">Admin Provinsi (BPKAD / BKD)</option>
            <option value="superadmin">Superadmin</option>
          </select>
        </div>
        <div class="form-group" id="u_skpd_wrap">
          <label class="form-label">SKPD / Instansi <span style="color:var(--error);">*</span></label>
          <select name="institution" class="form-select">
            <option value="">-- Pilih SKPD --</option>
            <?php foreach ($skpdList as $s): ?>
              <option value="<?= (int) $s['id_skpd'] ?>"><?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?></option>
            <?php endforeach; ?>
          </select>
          <div style="font-size:0.74rem; color:var(--text-3); margin-top:4px;">
            Untuk peran <strong>Koordinator SKPD Induk</strong>, pilih SKPD Induk (<code>.0000</code>) agar otomatis membawahi seluruh UPTD/Cabang Dinas/Biro di bawahnya.
          </div>
        </div>
        <div class="form-group" id="u_verif_skpd_wrap" style="display:none;">
          <label class="form-label">Cakupan SKPD yang Diverifikasi</label>
          <div style="display:flex; flex-direction:column; gap:6px; background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:10px 12px; margin-bottom:8px; font-size:0.82rem;">
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="radio" name="verif_scope" value="all" id="u_verif_scope_all" checked onchange="toggleVerifSkpdPicker('u')">
              <span><strong>Seluruh SKPD Pemprov Kalsel</strong> (bisa memverifikasi semua SKPD)</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="radio" name="verif_scope" value="selected" id="u_verif_scope_sel" onchange="toggleVerifSkpdPicker('u')">
              <span><strong>SKPD Tertentu</strong> (admin memilih SKPD binaan khusus verifikator ini)</span>
            </label>
          </div>
          <div id="u_verif_picker" style="display:none; border:1px solid var(--border); border-radius:var(--radius-sm); padding:10px;">
            <input type="hidden" name="verifikator_skpd_csv" id="u_verif_csv" value="">
            <div style="display:flex; gap:6px; align-items:center; margin-bottom:8px; flex-wrap:wrap;">
              <input type="text" class="form-control" style="flex:1; min-width:160px; font-size:0.8rem; padding:6px 10px;" placeholder="Cari nama SKPD..." oninput="filterVerifSkpdList('u', this.value)">
              <button type="button" class="btn btn-sm btn-secondary" onclick="setAllVerifSkpd('u', true)">Pilih Semua</button>
              <button type="button" class="btn btn-sm btn-secondary" onclick="setAllVerifSkpd('u', false)">Hapus</button>
              <span class="badge badge-info" id="u_verif_count" style="font-size:0.72rem;">0 dipilih</span>
            </div>
            <div id="u_verif_list" style="max-height:190px; overflow-y:auto; display:flex; flex-direction:column; gap:4px; font-size:0.79rem;">
              <?php foreach ($skpdList as $s): ?>
                <label class="verif-skpd-item" data-label="<?= esc(mb_strtolower($s['label_hirarki'] ?? $s['nama_skpd'])) ?>" style="display:flex; align-items:center; gap:8px; padding:3px 4px; cursor:pointer; border-radius:4px;">
                  <input type="checkbox" class="js-verif-skpd-cb" value="<?= (int) $s['id_skpd'] ?>" onchange="updateVerifSkpdCount('u')">
                  <span><?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('createUserModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit User -->
<div class="modal-backdrop" id="editUserModal">
  <div class="modal-box">
    <form action="" method="post" id="editUserForm" onsubmit="updateVerifSkpdCount('e')">
      <?= csrf_field() ?>
      <div class="modal-header">
        <span>Edit Pengguna: <strong id="editUsernameLabel"></strong></span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('editUserModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Alamat Email</label>
          <input type="email" name="email" id="editEmail" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Peran (Role)</label>
          <select name="role" id="editRole" class="form-select" onchange="syncUserRoleSkpd('editRole', 'editSkpdWrap', 'editVerifSkpdWrap')">
            <option value="operator">Operator SKPD / Sub-Unit</option>
            <option value="koordinator">Koordinator SKPD Induk (Membawahi UPTD / Biro)</option>
            <option value="verifikator">Verifikator Berkas SP2D (BPKAD)</option>
            <option value="admin">Admin Provinsi (BPKAD / BKD)</option>
            <option value="superadmin">Superadmin</option>
          </select>
        </div>
        <div class="form-group" id="editSkpdWrap">
          <label class="form-label">SKPD / Instansi</label>
          <select name="institution" id="editInstitution" class="form-select">
            <option value="">-- Pilih SKPD --</option>
            <?php foreach ($skpdList as $s): ?>
              <option value="<?= (int) $s['id_skpd'] ?>"><?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group" id="editVerifSkpdWrap" style="display:none;">
          <label class="form-label">Cakupan SKPD yang Diverifikasi</label>
          <div style="display:flex; flex-direction:column; gap:6px; background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:10px 12px; margin-bottom:8px; font-size:0.82rem;">
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="radio" name="verif_scope" value="all" id="e_verif_scope_all" checked onchange="toggleVerifSkpdPicker('e')">
              <span><strong>Seluruh SKPD Pemprov Kalsel</strong> (bisa memverifikasi semua SKPD)</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="radio" name="verif_scope" value="selected" id="e_verif_scope_sel" onchange="toggleVerifSkpdPicker('e')">
              <span><strong>SKPD Tertentu</strong> (admin memilih SKPD binaan khusus verifikator ini)</span>
            </label>
          </div>
          <div id="e_verif_picker" style="display:none; border:1px solid var(--border); border-radius:var(--radius-sm); padding:10px;">
            <input type="hidden" name="verifikator_skpd_csv" id="e_verif_csv" value="">
            <div style="display:flex; gap:6px; align-items:center; margin-bottom:8px; flex-wrap:wrap;">
              <input type="text" id="e_verif_search" class="form-control" style="flex:1; min-width:160px; font-size:0.8rem; padding:6px 10px;" placeholder="Cari nama SKPD..." oninput="filterVerifSkpdList('e', this.value)">
              <button type="button" class="btn btn-sm btn-secondary" onclick="setAllVerifSkpd('e', true)">Pilih Semua</button>
              <button type="button" class="btn btn-sm btn-secondary" onclick="setAllVerifSkpd('e', false)">Hapus</button>
              <span class="badge badge-info" id="e_verif_count" style="font-size:0.72rem;">0 dipilih</span>
            </div>
            <div id="e_verif_list" style="max-height:190px; overflow-y:auto; display:flex; flex-direction:column; gap:4px; font-size:0.79rem;">
              <?php foreach ($skpdList as $s): ?>
                <label class="verif-skpd-item" data-label="<?= esc(mb_strtolower($s['label_hirarki'] ?? $s['nama_skpd'])) ?>" style="display:flex; align-items:center; gap:8px; padding:3px 4px; cursor:pointer; border-radius:4px;">
                  <input type="checkbox" class="js-verif-skpd-cb" value="<?= (int) $s['id_skpd'] ?>" onchange="updateVerifSkpdCount('e')">
                  <span><?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('editUserModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Kustomisasi Hak Akses Khusus User -->
<div class="modal-backdrop" id="userPermModal">
  <div class="modal-box" style="max-width:850px; max-height:88vh;">
    <form action="" method="post" id="userPermForm">
      <?= csrf_field() ?>
      <div class="modal-header">
        <span>Pengaturan Hak Akses Spesifik: <strong id="uPermUsername"></strong></span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('userPermModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div style="background:var(--field); padding:12px 16px; border-radius:var(--radius-sm); margin-bottom:16px;">
          <div style="font-size:0.85rem; font-weight:700; color:var(--text); margin-bottom:8px;">
            Pilih Mode Hak Akses untuk Pengguna Ini:
          </div>
          <div style="display:flex; flex-direction:column; gap:8px;">
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-size:0.88rem;">
              <input type="radio" name="use_role_default" value="1" id="uPermRadioDefault" onchange="toggleUserPermTable()">
              <span><strong>Ikuti Standar Peran (<span id="uPermRoleName"></span>)</strong> — Hak akses selalu sinkron otomatis dengan matriks perannya</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-size:0.88rem;">
              <input type="radio" name="use_role_default" value="0" id="uPermRadioCustom" onchange="toggleUserPermTable()">
              <span><strong>Kustomisasi Hak Akses Khusus</strong> — Sesuaikan modul &amp; aksi khusus bagi pengguna ini saja (override peran)</span>
            </label>
          </div>
        </div>

        <div id="uPermTableWrapper" style="display:none;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
            <span style="font-size:0.82rem; color:var(--text-3);">Centang modul mana saja yang boleh dibuka dan aksi yang diizinkan untuk pengguna ini:</span>
            <div style="display:flex; gap:6px;">
              <button type="button" class="btn btn-sm btn-secondary" onclick="toggleUserPermCheckboxes(true)">Centang Semua</button>
              <button type="button" class="btn btn-sm btn-secondary" onclick="toggleUserPermCheckboxes(false)">Hapus Semua</button>
            </div>
          </div>

          <div class="table-responsive" style="max-height:48vh; overflow-y:auto;">
            <table class="table">
              <thead style="position:sticky; top:0; z-index:10;">
                <tr>
                  <th>Modul / Menu</th>
                  <th class="text-center" style="width:75px;">Buka</th>
                  <th class="text-center" style="width:75px;">Tambah</th>
                  <th class="text-center" style="width:75px;">Ubah</th>
                  <th class="text-center" style="width:75px;">Hapus</th>
                  <th class="text-center" style="width:75px;">Ekspor</th>
                  <th class="text-center" style="width:75px;">Verify</th>
                </tr>
              </thead>
              <tbody id="uPermTbody">
                <!-- Diisi otomatis oleh JavaScript -->
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('userPermModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Hak Akses Pengguna</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Reset Password -->
<div class="modal-backdrop" id="resetPwdModal">
  <div class="modal-box" style="max-width:440px;">
    <form action="" method="post" id="resetPwdForm">
      <?= csrf_field() ?>
      <div class="modal-header">
        <span>Reset Kata Sandi: <strong id="resetUsername"></strong></span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('resetPwdModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Kata Sandi Baru (Min. 8 Karakter)</label>
          <input type="password" name="new_password" class="form-control" required minlength="8" placeholder="Min. 8 karakter (Huruf Besar, Kecil & Angka)">
          <div style="font-size:0.72rem; color:var(--text-3); margin-top:3px;">Wajib kombinasi huruf besar (A-Z), huruf kecil (a-z), dan angka (0-9).</div>
          <label style="display:flex; align-items:center; gap:7px; font-size:0.78rem; margin-top:10px; cursor:pointer;">
            <input type="hidden" name="must_change_password" value="0">
            <input type="checkbox" name="must_change_password" value="1" checked>
            <span>Wajib ganti kata sandi saat login berikutnya (Force Change Password)</span>
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('resetPwdModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Kata Sandi</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function syncUserRoleSkpd(roleElemId, wrapElemId, verifWrapId) {
  var r = document.getElementById(roleElemId).value;
  document.getElementById(wrapElemId).style.display = (r === 'operator' || r === 'koordinator') ? 'block' : 'none';
  if (verifWrapId) {
    var vw = document.getElementById(verifWrapId);
    if (vw) vw.style.display = (r === 'verifikator') ? 'block' : 'none';
  }
}

function toggleVerifSkpdPicker(prefix) {
  var isSel = document.getElementById(prefix + '_verif_scope_sel').checked;
  var picker = document.getElementById(prefix + '_verif_picker');
  if (picker) picker.style.display = isSel ? 'block' : 'none';
  updateVerifSkpdCount(prefix);
}

function updateVerifSkpdCount(prefix) {
  var list = document.getElementById(prefix + '_verif_list');
  var badge = document.getElementById(prefix + '_verif_count');
  var csvEl = document.getElementById(prefix + '_verif_csv');
  if (!list) return;
  var checked = list.querySelectorAll('input[type="checkbox"]:checked');
  var vals = [];
  checked.forEach(function (cb) { vals.push(cb.value); });
  if (badge) badge.textContent = vals.length + ' dipilih';
  if (csvEl) csvEl.value = vals.join(',');
}

function filterVerifSkpdList(prefix, query) {
  var list = document.getElementById(prefix + '_verif_list');
  if (!list) return;
  var q = (query || '').trim().toLowerCase();
  list.querySelectorAll('.verif-skpd-item').forEach(function (lbl) {
    var hay = lbl.getAttribute('data-label') || '';
    lbl.style.display = (q === '' || hay.indexOf(q) !== -1) ? 'flex' : 'none';
  });
}

function setAllVerifSkpd(prefix, checked) {
  var list = document.getElementById(prefix + '_verif_list');
  if (!list) return;
  list.querySelectorAll('.verif-skpd-item').forEach(function (lbl) {
    if (lbl.style.display !== 'none') {
      var cb = lbl.querySelector('input[type="checkbox"]');
      if (cb) cb.checked = checked;
    }
  });
  updateVerifSkpdCount(prefix);
}

function openEditUserModal(id, username, email, role, institution, verifSkpdCsv) {
  document.getElementById('editUsernameLabel').textContent = username;
  document.getElementById('editEmail').value = email;
  document.getElementById('editRole').value = role;
  document.getElementById('editInstitution').value = institution;
  syncUserRoleSkpd('editRole', 'editSkpdWrap', 'editVerifSkpdWrap');

  var ids = (verifSkpdCsv || '').split(',').map(function (x) { return x.trim(); }).filter(Boolean);
  var list = document.getElementById('e_verif_list');
  var searchEl = document.getElementById('e_verif_search');
  if (searchEl) {
    searchEl.value = '';
    filterVerifSkpdList('e', '');
  }
  if (list) {
    list.querySelectorAll('input[type="checkbox"]').forEach(function (cb) {
      cb.checked = ids.indexOf(cb.value) !== -1;
    });
  }
  if (ids.length > 0) {
    document.getElementById('e_verif_scope_sel').checked = true;
  } else {
    document.getElementById('e_verif_scope_all').checked = true;
  }
  toggleVerifSkpdPicker('e');

  document.getElementById('editUserForm').action = '<?= rtrim(site_url('users/update'), '/') ?>/' + id;
  document.getElementById('editUserModal').classList.add('show');
}

function openResetModal(id, username) {
  document.getElementById('resetUsername').textContent = username;
  document.getElementById('resetPwdForm').action = '<?= rtrim(site_url('users/reset-password'), '/') ?>/' + id;
  document.getElementById('resetPwdModal').classList.add('show');
}

function toggleAllPermCheckboxes(checked) {
  var boxes = document.querySelectorAll('.perm-check:not([disabled])');
  boxes.forEach(function (b) {
    b.checked = checked;
  });
}

function toggleUserPermTable() {
  var isCustom = document.getElementById('uPermRadioCustom').checked;
  document.getElementById('uPermTableWrapper').style.display = isCustom ? 'block' : 'none';
}

function toggleUserPermCheckboxes(checked) {
  var boxes = document.querySelectorAll('#uPermTbody input[type="checkbox"]');
  boxes.forEach(function (b) {
    b.checked = checked;
  });
}

function openUserPermModal(userId, username, role) {
  document.getElementById('uPermUsername').textContent = username;
  document.getElementById('uPermRoleName').textContent = role.toUpperCase();
  document.getElementById('userPermForm').action = '<?= site_url('users/permissions/') ?>' + userId;

  var tbody = document.getElementById('uPermTbody');
  tbody.innerHTML = '<tr><td colspan="7" class="text-center" style="padding:20px;">Memuat data hak akses...</td></tr>';
  document.getElementById('userPermModal').classList.add('show');

  fetch('<?= site_url('users/permissions/') ?>' + userId)
    .then(function (res) { return res.json(); })
    .then(function (data) {
      if (!data.success) {
        alert(data.message || 'Gagal memuat hak akses.');
        return;
      }

      var hasCustom = data.user.has_custom_permissions === 1;
      if (hasCustom) {
        document.getElementById('uPermRadioCustom').checked = true;
      } else {
        document.getElementById('uPermRadioDefault').checked = true;
      }
      toggleUserPermTable();

      // Render Matrix Table for this User
      var modules = data.modules;
      var perms = data.user_permissions || {};
      var html = '';
      var currentCat = '';

      for (var mKey in modules) {
        if (!modules.hasOwnProperty(mKey)) continue;
        var mDef = modules[mKey];
        if (mDef.category !== currentCat) {
          currentCat = mDef.category;
          html += '<tr><td colspan="7" class="perm-category-header"><i class="bi bi-folder2-open"></i> ' + currentCat + '</td></tr>';
        }

        var p = perms[mKey] || {};
        var canV = p.can_view ? 'checked' : '';
        var canC = p.can_create ? 'checked' : '';
        var canE = p.can_edit ? 'checked' : '';
        var canD = p.can_delete ? 'checked' : '';
        var canX = p.can_export ? 'checked' : '';
        var canP = p.can_verify ? 'checked' : '';

        html += '<tr>';
        html += '<td><div style="font-weight:700;"><i class="bi ' + mDef.icon + '" style="color:var(--accent);"></i> ' + mDef.name + '</div></td>';
        html += '<td class="text-center"><input type="checkbox" class="perm-check" name="perms[' + mKey + '][can_view]" value="1" ' + canV + '></td>';

        // Create
        if (mDef.actions.indexOf('create') !== -1) {
          html += '<td class="text-center"><input type="checkbox" class="perm-check" name="perms[' + mKey + '][can_create]" value="1" ' + canC + '></td>';
        } else {
          html += '<td class="text-center"><span style="color:var(--text-3);">-</span></td>';
        }

        // Edit
        if (mDef.actions.indexOf('edit') !== -1) {
          html += '<td class="text-center"><input type="checkbox" class="perm-check" name="perms[' + mKey + '][can_edit]" value="1" ' + canE + '></td>';
        } else {
          html += '<td class="text-center"><span style="color:var(--text-3);">-</span></td>';
        }

        // Delete
        if (mDef.actions.indexOf('delete') !== -1) {
          html += '<td class="text-center"><input type="checkbox" class="perm-check" name="perms[' + mKey + '][can_delete]" value="1" ' + canD + '></td>';
        } else {
          html += '<td class="text-center"><span style="color:var(--text-3);">-</span></td>';
        }

        // Export
        if (mDef.actions.indexOf('export') !== -1) {
          html += '<td class="text-center"><input type="checkbox" class="perm-check" name="perms[' + mKey + '][can_export]" value="1" ' + canX + '></td>';
        } else {
          html += '<td class="text-center"><span style="color:var(--text-3);">-</span></td>';
        }

        // Verify
        if (mDef.actions.indexOf('verify') !== -1) {
          html += '<td class="text-center"><input type="checkbox" class="perm-check" name="perms[' + mKey + '][can_verify]" value="1" ' + canP + '></td>';
        } else {
          html += '<td class="text-center"><span style="color:var(--text-3);">-</span></td>';
        }

        html += '</tr>';
      }

      tbody.innerHTML = html;
    })
    .catch(function (err) {
      tbody.innerHTML = '<tr><td colspan="7" class="text-center" style="color:var(--error); padding:20px;">Gagal memuat data hak akses pengguna.</td></tr>';
    });
}
</script>
<?= $this->endSection() ?>
