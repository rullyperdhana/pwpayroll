<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
  .skpd-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 16px;
  }
  .skpd-view-pills {
    display: inline-flex;
    background: var(--field);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 3px;
    gap: 3px;
  }
  .skpd-view-pill {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.79rem;
    font-weight: 600;
    color: var(--text-2);
    text-decoration: none;
    transition: all .15s ease;
    white-space: nowrap;
  }
  .skpd-view-pill:hover { color: var(--text); }
  .skpd-view-pill.active {
    background: var(--surface);
    color: var(--accent);
    box-shadow: var(--shadow-sm);
  }
  .row-induk td {
    background: var(--surface);
    border-top: 1px solid var(--border);
  }
  .row-induk:hover td {
    background: var(--field) !important;
  }
  .row-induk td:first-child {
    border-left: 3px solid var(--accent);
  }
  .row-child td {
    background: var(--field);
    font-size: 0.82rem;
  }
  [data-theme="dark"] .row-child td {
    background: rgba(30, 41, 59, 0.48);
  }
  .row-child:hover td {
    background: var(--accent-soft) !important;
  }
  .row-child.is-collapsed {
    display: none;
  }
  .tree-toggle-btn {
    width: 26px;
    height: 26px;
    border-radius: 6px;
    border: 1px solid var(--border);
    background: var(--field);
    color: var(--text-2);
    display: inline-grid;
    place-items: center;
    cursor: pointer;
    flex-shrink: 0;
    transition: all .15s ease;
    font-size: 0.8rem;
  }
  .tree-toggle-btn:hover {
    border-color: var(--accent);
    color: var(--accent);
    background: var(--accent-soft);
  }
  .tree-node-icon {
    width: 26px;
    height: 26px;
    border-radius: 6px;
    background: var(--accent-soft);
    color: var(--accent);
    display: inline-grid;
    place-items: center;
    flex-shrink: 0;
    font-size: 0.82rem;
  }
  .tree-branch {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    padding-left: 18px;
  }
  .tree-connector {
    color: var(--text-3);
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 0.9rem;
    line-height: 1.35;
    user-select: none;
    flex-shrink: 0;
  }
  .kode-chip {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 0.77rem;
    padding: 3px 7px;
    border-radius: 6px;
    background: var(--field);
    border: 1px solid var(--border);
    color: var(--text-2);
    white-space: nowrap;
    display: inline-block;
  }
  .row-child .kode-chip {
    background: var(--surface);
  }
  .kode-chip .sfx-induk {
    color: var(--accent);
    font-weight: 700;
  }
  .kode-chip .sfx-sub {
    color: var(--purple);
    font-weight: 700;
  }
  .sub-breakdown {
    font-size: 0.71rem;
    color: var(--text-3);
    margin-top: 3px;
    line-height: 1.25;
  }
  .badge-purple {
    background: rgba(139, 92, 246, .13);
    color: var(--purple);
  }
  .badge-muted {
    background: var(--surface);
    border: 1px solid var(--border);
    color: var(--text-2);
  }
  .match-highlight {
    outline: 2px solid var(--accent-ring);
  }
</style>

<div class="page-header">
  <div>
    <h1 class="page-title">Master Hirarki SKPD & Unit Kerja</h1>
    <p class="page-desc">
      Struktur organisasi Satuan Kerja Perangkat Daerah (SKPD Induk) beserta Biro, UPTD, BLUD, dan UPPD Pemerintah Provinsi Kalimantan Selatan
    </p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <a href="<?= site_url('skpd/export-pdf') . (! empty($search) ? '?q=' . urlencode($search) : '') ?>" target="_blank" class="btn btn-outline-primary">
      <i class="bi bi-file-earmark-pdf-fill"></i> Laporan PDF
    </a>
    <a href="<?= site_url('skpd/export-excel') . (! empty($search) ? '?q=' . urlencode($search) : '') ?>" class="btn btn-success">
      <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
    </a>
    <?php if ($canAction('create', 'skpd')): ?>
    <button type="button" class="btn btn-secondary" onclick="openSkpdModal(null, 0, '')">
      <i class="bi bi-diagram-3"></i> Tambah Sub-Unit / UPTD
    </button>
    <button type="button" class="btn btn-primary" onclick="openSkpdModal(null, 1, '')">
      <i class="bi bi-plus-circle"></i> Tambah SKPD Induk
    </button>
    <?php endif; ?>
  </div>
</div>

<!-- Summary Cards -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon indigo"><i class="bi bi-buildings"></i></div>
    <div>
      <div class="stat-value"><?= number_format((int) $summary['total_induk'], 0, ',', '.') ?></div>
      <div class="stat-label">SKPD Induk (<?= (int) $summary['induk_with_sub'] ?> memiliki Sub-Unit)</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon purple"><i class="bi bi-diagram-3"></i></div>
    <div>
      <div class="stat-value"><?= number_format((int) $summary['total_subunit'], 0, ',', '.') ?></div>
      <div class="stat-label">Sub-Unit / Biro / UPTD / UPPD</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon amber"><i class="bi bi-journal-bookmark"></i></div>
    <div>
      <div class="stat-value"><?= number_format((int) $summary['total_all'], 0, ',', '.') ?></div>
      <div class="stat-label">Total Satker Terdaftar (.0000 – .0014)</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon emerald"><i class="bi bi-people"></i></div>
    <div>
      <div class="stat-value"><?= number_format((int) $summary['grand_pegawai'], 0, ',', '.') ?></div>
      <div class="stat-label">Total Pegawai PPPK-PW (TA <?= esc($activeYear) ?>)</div>
    </div>
  </div>
</div>

<div class="card">
  <!-- Toolbar: Search + View Filter + Expand/Collapse -->
  <div class="skpd-toolbar">
    <form method="get" action="<?= site_url('skpd') ?>" style="display:flex; gap:8px; flex:1; min-width:260px; max-width:480px;">
      <input type="hidden" name="view" value="<?= esc($filterType) ?>">
      <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" placeholder="Cari kode atau nama SKPD, Biro, UPTD, UPPD...">
      <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
      <?php if ($search !== ''): ?>
        <a href="<?= site_url('skpd?view=' . urlencode($filterType)) ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </form>

    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
      <?php
        $qParam = $search !== '' ? '&q=' . urlencode($search) : '';
      ?>
      <div class="skpd-view-pills">
        <a href="<?= site_url('skpd?view=all' . $qParam) ?>" class="skpd-view-pill <?= $filterType === 'all' ? 'active' : '' ?>">
          <i class="bi bi-diagram-2"></i> Hirarki Lengkap
        </a>
        <a href="<?= site_url('skpd?view=induk' . $qParam) ?>" class="skpd-view-pill <?= $filterType === 'induk' ? 'active' : '' ?>">
          <i class="bi bi-building"></i> Ringkasan Induk
        </a>
        <a href="<?= site_url('skpd?view=with_sub' . $qParam) ?>" class="skpd-view-pill <?= $filterType === 'with_sub' ? 'active' : '' ?>">
          <i class="bi bi-node-plus"></i> Memiliki Sub-Unit
        </a>
      </div>

      <?php if ($filterType !== 'induk'): ?>
      <div style="display:inline-flex; gap:6px;">
        <button type="button" class="btn btn-sm btn-secondary" onclick="toggleAllGroups(true)" title="Tampilkan seluruh Sub-Unit">
          <i class="bi bi-arrows-expand"></i> Buka Semua
        </button>
        <button type="button" class="btn btn-sm btn-secondary" onclick="toggleAllGroups(false)" title="Sembunyikan seluruh Sub-Unit">
          <i class="bi bi-arrows-collapse"></i> Tutup Semua
        </button>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:58px;">No</th>
          <th style="width:215px;">Kode SKPD / Unit</th>
          <th>Hirarki SKPD Induk & Sub-Unit Kerja</th>
          <th class="text-center" style="width:165px;">Pegawai PPPK-PW</th>
          <th class="text-center" style="width:95px;">PPTK</th>
          <th class="text-right" style="width:165px;">Total Pagu RKA</th>
          <th class="text-center" style="width:130px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($tree)): ?>
          <tr>
            <td colspan="7" class="text-center" style="padding:36px 16px; color:var(--text-3);">
              <i class="bi bi-inbox" style="font-size:1.6rem; display:block; margin-bottom:6px;"></i>
              Tidak ada SKPD atau Sub-Unit yang sesuai dengan pencarian <strong><?= esc($search) ?></strong>.
            </td>
          </tr>
        <?php endif; ?>

        <?php foreach ($tree as $idx => $parent): ?>
          <?php
            $parentNo    = $idx + 1;
            $parentId    = (int) $parent['id_skpd'];
            $children    = $parent['children'] ?? [];
            $hasRendered = count($children) > 0;
            $totalKids   = (int) $parent['child_count'];
            $pPrefix     = (string) $parent['prefix'];
            $pSuffix     = (string) $parent['suffix'];
            $groupKey    = 'grp_' . $parentId;

            $parentEditPayload = [
                'id_skpd'     => $parentId,
                'kode_skpd'   => $parent['kode_skpd'],
                'nama_skpd'   => $parent['nama_skpd'],
                'is_skpd'     => (int) $parent['is_skpd'],
                'sumber_dana' => $parent['sumber_dana'] ?? 'APBD',
                'prefix'      => $pPrefix,
            ];
          ?>
          <!-- Parent SKPD Induk Row -->
          <tr class="row-induk <?= ! empty($parent['is_matched']) ? 'match-highlight' : '' ?>" data-group-parent="<?= $groupKey ?>">
            <td style="font-weight:800; color:var(--text-2);"><?= $parentNo ?></td>
            <td>
              <span class="kode-chip">
                <?= esc($pPrefix) ?>.<span class="sfx-induk"><?= esc($pSuffix) ?></span>
              </span>
            </td>
            <td>
              <div style="display:flex; align-items:flex-start; gap:10px;">
                <?php if ($hasRendered): ?>
                  <button type="button" class="tree-toggle-btn" id="btn_<?= $groupKey ?>" onclick="toggleSkpdGroup('<?= $groupKey ?>')" title="Buka / Tutup Sub-Unit">
                    <i class="bi bi-chevron-down" id="ico_<?= $groupKey ?>"></i>
                  </button>
                <?php else: ?>
                  <span class="tree-node-icon" title="SKPD Mandiri">
                    <i class="bi bi-building"></i>
                  </span>
                <?php endif; ?>

                <div style="min-width:0;">
                  <div style="font-weight:700; color:var(--text); line-height:1.35;">
                    <?= esc($parent['nama_skpd']) ?>
                  </div>
                  <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap; margin-top:4px;">
                    <span class="badge badge-info">SKPD Induk</span>
                    <?php if (($parent['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
                      <span class="badge" style="background:#f3e8ff; color:#7e22ce; border:1px solid #d8b4fe; font-weight:700;"><i class="bi bi-hospital"></i> BLUD</span>
                    <?php else: ?>
                      <span class="badge" style="background:#e0f2fe; color:#0369a1; border:1px solid #bae6fd; font-weight:700;"><i class="bi bi-bank"></i> APBD</span>
                    <?php endif; ?>
                    <?php if ($totalKids > 0): ?>
                      <span class="badge badge-purple" style="cursor:<?= $hasRendered ? 'pointer' : 'default' ?>;"
                        <?= $hasRendered ? "onclick=\"toggleSkpdGroup('{$groupKey}')\"" : '' ?>>
                        <i class="bi bi-diagram-3" style="margin-right:4px;"></i> <?= $totalKids ?> Sub-Unit
                      </span>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </td>

            <!-- Rollup Pegawai Column -->
            <td class="text-center">
              <?php if ((int) $parent['rollup_pegawai'] > 0): ?>
                <a href="<?= site_url('pegawai?skpd_id=' . $parentId . ($totalKids > 0 ? '&scope=tree' : '')) ?>"
                   class="badge badge-info" style="font-size:0.79rem; padding:3px 10px;"
                   title="Lihat seluruh pegawai pada <?= esc($parent['nama_skpd']) ?>">
                  <?= number_format((int) $parent['rollup_pegawai'], 0, ',', '.') ?>
                </a>
              <?php else: ?>
                <span class="badge badge-muted">0</span>
              <?php endif; ?>

              <?php if ($totalKids > 0): ?>
                <?php if ((int) $parent['sub_pegawai'] > 0): ?>
                  <div class="sub-breakdown">
                    <a href="<?= site_url('pegawai?skpd_id=' . $parentId) ?>" style="color:inherit; text-decoration:underline dotted;" title="Pegawai Kantor Induk">
                      Induk: <?= number_format((int) $parent['direct_pegawai'], 0, ',', '.') ?>
                    </a>
                    &bull; Sub: <?= number_format((int) $parent['sub_pegawai'], 0, ',', '.') ?>
                  </div>
                <?php elseif ((int) $parent['centralized_in_sub'] > 0): ?>
                  <div class="sub-breakdown" title="Penggajian Sub-Unit dikelola terpusat pada SKPD Induk">
                    Induk/Sekolah: <?= number_format(max(0, (int) $parent['direct_pegawai'] - (int) $parent['centralized_in_sub']), 0, ',', '.') ?>
                    &bull; UPTD: <?= number_format((int) $parent['centralized_in_sub'], 0, ',', '.') ?>
                  </div>
                <?php endif; ?>
              <?php endif; ?>
            </td>

            <!-- Rollup PPTK Column -->
            <td class="text-center">
              <div style="font-weight:700;"><?= (int) $parent['rollup_pptk'] ?></div>
              <?php if ($totalKids > 0 && (int) $parent['sub_pptk'] > 0): ?>
                <div class="sub-breakdown">Induk: <?= (int) $parent['direct_pptk'] ?> &bull; Sub: <?= (int) $parent['sub_pptk'] ?></div>
              <?php endif; ?>
            </td>

            <!-- Rollup Pagu RKA Column -->
            <td class="text-right">
              <div style="font-weight:700;"><?= rupiah($parent['rollup_pagu']) ?></div>
              <?php if ($totalKids > 0 && (float) $parent['sub_pagu'] > 0): ?>
                <div class="sub-breakdown">Induk: <?= rupiah($parent['direct_pagu']) ?></div>
              <?php endif; ?>
            </td>

            <!-- Actions -->
            <td class="text-center">
              <?php
                $skpdCanCreate = $canAction('create', 'skpd');
                $skpdCanEdit   = $canAction('edit', 'skpd');
                $skpdCanDelete = $canAction('delete', 'skpd');
              ?>
              <?php if (! $skpdCanCreate && ! $skpdCanEdit && ! $skpdCanDelete): ?>
                <span style="font-size:0.75rem; color:var(--text-3);">—</span>
              <?php else: ?>
              <div style="display:inline-flex; gap:5px;">
                <?php if ($skpdCanCreate): ?>
                <button type="button" class="btn btn-sm btn-secondary"
                  title="Tambah Sub-Unit / UPTD / Biro di bawah <?= esc($parent['nama_skpd']) ?>"
                  onclick='openSkpdModal(null, 0, <?= json_encode($pPrefix, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                  <i class="bi bi-node-plus"></i>
                </button>
                <?php endif; ?>
                <?php if ($skpdCanEdit): ?>
                <button type="button" class="btn btn-sm btn-secondary" title="Ubah SKPD Induk"
                  onclick='openSkpdModal(<?= json_encode($parentEditPayload, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                  <i class="bi bi-pencil"></i>
                </button>
                <?php endif; ?>
                <?php if ($skpdCanDelete): ?>
                <form action="<?= site_url('skpd/delete/' . $parentId) ?>" method="post"
                  onsubmit="return confirm('Hapus SKPD Induk <?= esc(addslashes($parent['nama_skpd'])) ?>?');" style="margin:0;">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-danger" title="Hapus SKPD"><i class="bi bi-trash"></i></button>
                </form>
                <?php endif; ?>
              </div>
              <?php endif; ?>
            </td>
          </tr>

          <!-- Child Sub-Unit / UPTD / Biro / UPPD Rows -->
          <?php foreach ($children as $cIdx => $child): ?>
            <?php
              $isLastChild = ($cIdx === count($children) - 1);
              $connector   = $isLastChild ? '└─' : '├─';
              $childId     = (int) $child['id_skpd'];
              $cPrefix     = (string) $child['prefix'];
              $cSuffix     = (string) $child['suffix'];
              $cPeg        = (int) $child['total_pegawai'];
              $cCentPeg    = (int) ($child['centralized_pegawai'] ?? 0);

              $childEditPayload = [
                  'id_skpd'     => $childId,
                  'kode_skpd'   => $child['kode_skpd'],
                  'nama_skpd'   => $child['nama_skpd'],
                  'is_skpd'     => (int) $child['is_skpd'],
                  'sumber_dana' => $child['sumber_dana'] ?? 'APBD',
                  'prefix'      => $cPrefix,
              ];
            ?>
            <tr class="row-child <?= ! empty($child['is_matched']) ? 'match-highlight' : '' ?>" data-group-child="<?= $groupKey ?>">
              <td style="color:var(--text-3); font-size:0.76rem; padding-left:18px;">
                <?= $parentNo . '.' . ($cIdx + 1) ?>
              </td>
              <td>
                <span class="kode-chip">
                  <?= esc($cPrefix) ?>.<span class="sfx-sub"><?= esc($cSuffix) ?></span>
                </span>
              </td>
              <td>
                <div class="tree-branch">
                  <span class="tree-connector"><?= $connector ?></span>
                  <div>
                    <div style="font-weight:600; color:var(--text); line-height:1.35;">
                      <?= esc($child['nama_skpd']) ?>
                    </div>
                    <div style="display:flex; align-items:center; gap:6px; margin-top:3px; flex-wrap:wrap;">
                      <span class="badge badge-muted"><?= esc($child['unit_label']) ?></span>
                      <?php if (($child['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
                        <span class="badge" style="background:#f3e8ff; color:#7e22ce; border:1px solid #d8b4fe; font-weight:700; font-size:0.7rem;"><i class="bi bi-hospital"></i> BLUD</span>
                      <?php endif; ?>
                      <?php if ($cPeg === 0 && $cCentPeg > 0): ?>
                        <span class="badge badge-warning" title="Administrasi gaji & DPA terpusat pada <?= esc($parent['nama_skpd']) ?>">
                          Penggajian Terpusat di Induk
                        </span>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </td>

              <td class="text-center">
                <?php if ($cPeg > 0): ?>
                  <a href="<?= site_url('pegawai?skpd_id=' . $childId) ?>" class="badge badge-success" title="Lihat pegawai <?= esc($child['nama_skpd']) ?>">
                    <?= number_format($cPeg, 0, ',', '.') ?>
                  </a>
                <?php elseif ($cCentPeg > 0): ?>
                  <a href="<?= site_url('pegawai?skpd_id=' . $parentId . '&q=' . urlencode((string) $child['centralized_upt_name'])) ?>"
                     class="badge badge-warning"
                     title="Lihat <?= $cCentPeg ?> pegawai penempatan unit ini (terdaftar pada SKPD Induk)">
                    <?= number_format($cCentPeg, 0, ',', '.') ?>
                  </a>
                  <div class="sub-breakdown">via Induk</div>
                <?php else: ?>
                  <span class="badge badge-muted">0</span>
                <?php endif; ?>
              </td>

              <td class="text-center" style="color:var(--text-2);"><?= (int) $child['total_pptk'] ?></td>
              <td class="text-right" style="font-weight:600; color:var(--text-2);"><?= rupiah($child['total_pagu']) ?></td>

              <td class="text-center">
                <div style="display:inline-flex; gap:5px; align-items:center;">
                  <?php if ($cPeg > 0 && ! empty($isSuper)): ?>
                    <form action="<?= site_url('skpd/pusatkan-induk/' . $childId) ?>" method="post" style="margin:0;"
                      onsubmit="return confirm('Pusatkan <?= $cPeg ?> pegawai dari Sub-Unit <?= esc(addslashes($child['nama_skpd'])) ?> ke SKPD Induk <?= esc(addslashes($parent['nama_skpd'])) ?>?');">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-sm btn-outline-warning" title="Pusatkan <?= $cPeg ?> pegawai Sub-Unit ini ke SKPD Induk" style="font-weight:700; white-space:nowrap;">
                        <i class="bi bi-arrow-90deg-up"></i> Pusatkan ke Induk
                      </button>
                    </form>
                  <?php elseif ($cPeg === 0 && ! empty($isSuper)): ?>
                    <?php if ($cCentPeg > 0): ?>
                      <form action="<?= site_url('skpd/make-mandiri/' . $childId) ?>" method="post" style="margin:0;"
                        onsubmit="return confirm('Pindahkan <?= $cCentPeg ?> pegawai dari <?= esc(addslashes($parent['nama_skpd'])) ?> ke Sub-Unit <?= esc(addslashes($child['nama_skpd'])) ?> agar Sub-Unit mengelola daftar gaji sendiri?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-warning" title="Pindahkan <?= $cCentPeg ?> pegawai dari Induk ke Sub-Unit ini agar membuat daftar gaji mandiri" style="font-weight:700; white-space:nowrap;">
                          <i class="bi bi-box-arrow-in-right"></i> Jadikan Mandiri
                        </button>
                      </form>
                    <?php else: ?>
                      <button type="button" class="btn btn-sm btn-outline-primary" title="Pilih pegawai dari SKPD Induk untuk dipindahkan ke Sub-Unit ini agar mandiri" style="font-weight:700; white-space:nowrap;"
                        onclick='openMandiriPickerModal(<?= json_encode([
                            'sub_id'      => $childId,
                            'sub_nama'    => $child['nama_skpd'],
                            'parent_id'   => $parentId,
                            'parent_nama' => $parent['nama_skpd'],
                        ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                        <i class="bi bi-box-arrow-in-right"></i> Jadikan Mandiri
                      </button>
                    <?php endif; ?>
                  <?php endif; ?>
                  <?php if ($canAction('edit', 'skpd')): ?>
                  <button type="button" class="btn btn-sm btn-secondary" title="Ubah Sub-Unit"
                    onclick='openSkpdModal(<?= json_encode($childEditPayload, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                    <i class="bi bi-pencil"></i>
                  </button>
                  <?php endif; ?>
                  <?php if ($canAction('delete', 'skpd')): ?>
                  <form action="<?= site_url('skpd/delete/' . $childId) ?>" method="post"
                    onsubmit="return confirm('Hapus Sub-Unit <?= esc(addslashes($child['nama_skpd'])) ?>?');" style="margin:0;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus Sub-Unit"><i class="bi bi-trash"></i></button>
                  </form>
                  <?php endif; ?>
                  <?php if (empty($isSuper) && ! $canAction('edit', 'skpd') && ! $canAction('delete', 'skpd')): ?>
                    <span style="font-size:0.75rem; color:var(--text-3);">—</span>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah / Ubah SKPD & Sub-Unit -->
<div class="modal-backdrop" id="skpdModal">
  <div class="modal-box">
    <form action="<?= site_url('skpd/save') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="id_skpd" id="m_id_skpd" value="0">
      <div class="modal-header">
        <span id="m_skpd_title">Tambah SKPD / Unit Kerja</span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="closeSkpdModal()">✕</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Tingkat Hirarki Unit <span style="color:var(--error);">*</span></label>
          <select name="is_skpd" id="m_is_skpd" class="form-select" onchange="handleHirarkiTypeChange()">
            <option value="1">SKPD Induk (Kode berakhiran .0000)</option>
            <option value="0">Sub-Unit / Biro / UPTD / UPPD (Di bawah SKPD Induk)</option>
          </select>
        </div>

        <div class="form-group" id="wrap_parent_skpd" style="display:none;">
          <label class="form-label">Pilih SKPD Induk Naungan <span style="color:var(--error);">*</span></label>
          <select id="m_parent_prefix" class="form-select" onchange="handleParentSelectChange()">
            <option value="">-- Pilih SKPD Induk --</option>
            <?php foreach ($indukOptions as $opt): ?>
              <option value="<?= esc($opt['prefix']) ?>" data-next-kode="<?= esc($opt['next_child_kode']) ?>">
                <?= esc($opt['kode_skpd']) ?> — <?= esc($opt['nama_skpd']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div style="font-size:0.75rem; color:var(--text-3); margin-top:4px;">
            Memilih SKPD Induk akan otomatis mengisi Kode Sub-Unit urut berikutnya.
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Kode SKPD / Sub-Unit <span style="color:var(--error);">*</span></label>
          <input type="text" name="kode_skpd" id="m_kode_skpd" class="form-control" required placeholder="Contoh: 4.01.0.00.0.00.01.0000">
          <div id="m_kode_hint" style="font-size:0.75rem; color:var(--text-3); margin-top:4px;">
            Format Kemendagri: akhiran <code>.0000</code> untuk SKPD Induk, <code>.0001</code> dst. untuk Sub-Unit.
          </div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Nama SKPD / Sub-Unit Kerja <span style="color:var(--error);">*</span></label>
          <input type="text" name="nama_skpd" id="m_nama_skpd" class="form-control" required placeholder="Nama lengkap SKPD, Biro, UPTD, atau UPPD">
        </div>

        <div class="form-group" style="margin-top:14px; margin-bottom:0;">
          <label class="form-label">Sumber Dana Standar <span style="color:var(--error);">*</span></label>
          <select name="sumber_dana" id="m_sumber_dana" class="form-select" style="font-weight:700;">
            <option value="APBD">APBD (Kas Daerah / APBD Murni)</option>
            <option value="BLUD">BLUD (Badan Layanan Umum Daerah - Rumah Sakit)</option>
          </select>
          <div style="font-size:0.75rem; color:var(--text-3); margin-top:4px;">
            Pegawai baru yang didaftarkan pada unit ini secara default akan mewarisi sumber dana ini.
          </div>
        </div>

        <div id="wrap_cascade_options" style="margin-top:14px; padding:12px; background:var(--field); border-radius:6px; border:1px solid var(--border); display:none;">
          <div style="font-weight:700; font-size:0.8rem; color:var(--text); margin-bottom:8px;">
            <i class="bi bi-arrow-repeat" style="color:var(--accent);"></i> Sinkronisasi Massal Sumber Dana Pegawai
          </div>
          <label style="display:flex; align-items:flex-start; gap:8px; font-size:0.82rem; font-weight:600; cursor:pointer; margin-bottom:6px;">
            <input type="checkbox" name="cascade_pegawai" value="1" id="m_cascade_pegawai" checked style="margin-top:2px;">
            <span>Perbarui sumber dana seluruh pegawai di SKPD/Unit ini sesuai pilihan di atas</span>
          </label>
          <label id="wrap_cascade_sub" style="display:flex; align-items:flex-start; gap:8px; font-size:0.8rem; color:var(--text-2); cursor:pointer; margin:0; padding-left:22px;">
            <input type="checkbox" name="cascade_sub_unit" value="1" id="m_cascade_sub_unit" checked style="margin-top:2px;">
            <span>Sertakan juga seluruh Sub-Unit / Biro / UPTD di bawah naungan SKPD Induk ini</span>
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeSkpdModal()">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Data</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Pilih Pegawai dari Induk untuk Sub-Unit Mandiri -->
<div class="modal-backdrop" id="mandiriPickerModal" style="z-index:1060;">
  <div class="modal-box" style="max-width:780px; width:95%;">
    <div class="modal-header">
      <div>
        <div class="modal-title"><i class="bi bi-box-arrow-in-right" style="color:var(--accent);"></i> Jadikan Sub-Unit Mandiri: <span id="mpSubNama"></span></div>
        <div style="font-size:0.76rem; color:var(--text-3);">Pilih pegawai dari <strong id="mpParentNama"></strong> untuk dipindahkan ke Sub-Unit ini</div>
      </div>
      <button type="button" class="btn btn-sm btn-secondary" onclick="closeMandiriPickerModal()"><i class="bi bi-x-lg"></i></button>
    </div>
    <form id="mandiriPickerForm" method="post">
      <?= csrf_field() ?>
      <div class="modal-body" style="padding:16px 20px;">
        <div style="display:flex; gap:8px; margin-bottom:10px; align-items:center;">
          <input type="text" id="mpSearch" class="form-control" placeholder="Cari NIP, nama pegawai, UPT, atau satker..." style="flex:1;">
          <button type="button" class="btn btn-sm btn-secondary" onclick="toggleAllMandiriVisible(true)">Pilih Tampil</button>
          <button type="button" class="btn btn-sm btn-secondary" onclick="toggleAllMandiriVisible(false)">Batal</button>
        </div>
        <div class="table-wrap" style="max-height:360px; overflow-y:auto; border:1px solid var(--border); border-radius:var(--radius-sm);">
          <table class="table" style="font-size:0.8rem; margin:0;">
            <thead style="position:sticky; top:0; background:var(--surface); z-index:2;">
              <tr>
                <th style="width:36px;" class="text-center">#</th>
                <th>Pegawai / NIP</th>
                <th>UPT / Satker Saat Ini</th>
              </tr>
            </thead>
            <tbody id="mpTbody">
              <tr><td colspan="3" class="text-center" style="padding:20px;">Memuat data pegawai...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer" style="justify-content:space-between;">
        <span id="mpSelectedInfo" style="font-size:0.8rem; color:var(--text-2);">0 pegawai dipilih</span>
        <div style="display:flex; gap:8px;">
          <button type="button" class="btn btn-secondary" onclick="closeMandiriPickerModal()">Batal</button>
          <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Pindahkan &amp; Jadikan Mandiri</button>
        </div>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function toggleSkpdGroup(groupKey, forceExpand) {
  var rows = document.querySelectorAll('tr[data-group-child="' + groupKey + '"]');
  if (!rows.length) return;

  var currentlyCollapsed = rows[0].classList.contains('is-collapsed');
  var shouldExpand = (typeof forceExpand === 'boolean') ? forceExpand : currentlyCollapsed;

  rows.forEach(function (r) {
    if (shouldExpand) {
      r.classList.remove('is-collapsed');
    } else {
      r.classList.add('is-collapsed');
    }
  });

  var ico = document.getElementById('ico_' + groupKey);
  if (ico) {
    ico.className = shouldExpand ? 'bi bi-chevron-down' : 'bi bi-chevron-right';
  }
}

function toggleAllGroups(expand) {
  var parents = document.querySelectorAll('tr[data-group-parent]');
  parents.forEach(function (p) {
    var key = p.getAttribute('data-group-parent');
    if (key) toggleSkpdGroup(key, expand);
  });
}

function handleHirarkiTypeChange() {
  var isSkpd = document.getElementById('m_is_skpd').value === '1';
  var wrapParent = document.getElementById('wrap_parent_skpd');
  var kodeInput = document.getElementById('m_kode_skpd');
  var idVal = parseInt(document.getElementById('m_id_skpd').value || '0', 10);

  wrapParent.style.display = isSkpd ? 'none' : 'block';

  if (!isSkpd && idVal === 0) {
    handleParentSelectChange();
  } else if (isSkpd && idVal === 0 && kodeInput.value !== '' && !kodeInput.value.endsWith('.0000')) {
    kodeInput.value = kodeInput.value.replace(/\.\d{4}$/, '.0000');
  }
}

function handleParentSelectChange() {
  var sel = document.getElementById('m_parent_prefix');
  var opt = sel.options[sel.selectedIndex];
  var idVal = parseInt(document.getElementById('m_id_skpd').value || '0', 10);
  if (!opt || !opt.value) return;

  var nextKode = opt.getAttribute('data-next-kode') || '';
  var kodeInput = document.getElementById('m_kode_skpd');
  if (idVal === 0 && nextKode) {
    kodeInput.value = nextKode;
  }
}

function openSkpdModal(row, defaultIsSkpd, defaultParentPrefix) {
  var idEl = document.getElementById('m_id_skpd');
  var kodeEl = document.getElementById('m_kode_skpd');
  var namaEl = document.getElementById('m_nama_skpd');
  var typeEl = document.getElementById('m_is_skpd');
  var parentEl = document.getElementById('m_parent_prefix');
  var sdEl = document.getElementById('m_sumber_dana');
  var titleEl = document.getElementById('m_skpd_title');

  var wrapCascade = document.getElementById('wrap_cascade_options');
  var wrapSub = document.getElementById('wrap_cascade_sub');

  if (row) {
    idEl.value = row.id_skpd;
    kodeEl.value = row.kode_skpd || '';
    namaEl.value = row.nama_skpd || '';
    typeEl.value = String(row.is_skpd ?? 1);
    parentEl.value = row.prefix || '';
    if (sdEl) sdEl.value = row.sumber_dana || 'APBD';
    if (wrapCascade) wrapCascade.style.display = 'block';
    if (wrapSub) wrapSub.style.display = (parseInt(row.is_skpd, 10) === 1) ? 'flex' : 'none';
    titleEl.textContent = (parseInt(row.is_skpd, 10) === 1) ? 'Ubah SKPD Induk' : 'Ubah Sub-Unit / UPTD / Biro';
  } else {
    var isInduk = (typeof defaultIsSkpd === 'number') ? defaultIsSkpd : 1;
    idEl.value = 0;
    kodeEl.value = '';
    namaEl.value = '';
    typeEl.value = String(isInduk);
    parentEl.value = defaultParentPrefix || '';
    if (sdEl) sdEl.value = 'APBD';
    if (wrapCascade) wrapCascade.style.display = 'none';
    titleEl.textContent = (isInduk === 1) ? 'Tambah SKPD Induk Baru' : 'Tambah Sub-Unit / UPTD / Biro';
  }

  handleHirarkiTypeChange();
  document.getElementById('skpdModal').classList.add('show');
}

function closeSkpdModal() {
  document.getElementById('skpdModal').classList.remove('show');
}

function openMandiriPickerModal(info) {
  var modal = document.getElementById('mandiriPickerModal');
  var form  = document.getElementById('mandiriPickerForm');
  var tbody = document.getElementById('mpTbody');
  if (!modal || !form || !tbody) return;

  form.action = '<?= site_url('skpd/make-mandiri/') ?>' + info.sub_id;
  document.getElementById('mpSubNama').textContent = info.sub_nama || '';
  document.getElementById('mpParentNama').textContent = info.parent_nama || '';
  document.getElementById('mpSearch').value = '';
  document.getElementById('mpSelectedInfo').textContent = '0 pegawai dipilih';
  tbody.innerHTML = '<tr><td colspan="3" class="text-center" style="padding:20px;">Memuat pegawai dari SKPD Induk...</td></tr>';
  modal.classList.add('show');

  fetch('<?= site_url('skpd/parent-employees/') ?>' + info.parent_id, { headers: { 'Accept': 'application/json' } })
    .then(function (r) { return r.json(); })
    .then(function (res) {
      if (!res.success || !res.employees || !res.employees.length) {
        tbody.innerHTML = '<tr><td colspan="3" class="text-center" style="padding:20px; color:var(--text-3);">Tidak ada pegawai terdaftar di SKPD Induk ini.</td></tr>';
        return;
      }
      var html = '';
      res.employees.forEach(function (e) {
        var s = ((e.nama || '') + ' ' + (e.nip || '') + ' ' + (e.upt || '') + ' ' + (e.satker || '')).toLowerCase().replace(/"/g, '');
        html += '<tr class="mp-row" data-search="' + s + '">' +
          '<td class="text-center"><input type="checkbox" class="mp-cb" name="pegawai_ids[]" value="' + e.id + '" onchange="updateMpCount()"></td>' +
          '<td><div style="font-weight:700;">' + (e.nama || '') + '</div><div style="font-size:0.73rem; color:var(--text-3);">' + (e.nip || '') + '</div></td>' +
          '<td><div style="font-size:0.78rem;">' + (e.upt || '-') + '</div><div style="font-size:0.72rem; color:var(--text-3);">' + (e.satker || '') + '</div></td>' +
        '</tr>';
      });
      tbody.innerHTML = html;
    });
}

function closeMandiriPickerModal() {
  document.getElementById('mandiriPickerModal').classList.remove('show');
}

function updateMpCount() {
  var cnt = document.querySelectorAll('#mpTbody .mp-cb:checked').length;
  document.getElementById('mpSelectedInfo').textContent = cnt + ' pegawai dipilih';
}

function toggleAllMandiriVisible(checked) {
  document.querySelectorAll('#mpTbody tr.mp-row').forEach(function (tr) {
    if (tr.style.display === 'none') return;
    var cb = tr.querySelector('.mp-cb');
    if (cb) cb.checked = checked;
  });
  updateMpCount();
}

document.getElementById('mpSearch')?.addEventListener('input', function () {
  var q = (this.value || '').trim().toLowerCase();
  document.querySelectorAll('#mpTbody tr.mp-row').forEach(function (tr) {
    tr.style.display = (!q || (tr.getAttribute('data-search') || '').indexOf(q) !== -1) ? '' : 'none';
  });
});
</script>
<?= $this->endSection() ?>
