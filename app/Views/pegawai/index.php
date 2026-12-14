<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $exportQuery = http_build_query(array_filter([
      'q'            => $search,
      'skpd_id'      => $filterSkpd,
      'scope'        => $filterScope ?? '',
      'status_aktif' => $filterStatus ?? '',
      'sumber_dana'  => $filterSumberDana ?? '',
      'status_nik'   => $filterStatusNik ?? '',
  ]));
  $nikBaseParams = array_filter([
      'q'            => $search,
      'skpd_id'      => $filterSkpd,
      'scope'        => $filterScope ?? '',
      'status_aktif' => $filterStatus ?? '',
      'sumber_dana'  => $filterSumberDana ?? '',
  ]);
  $qsNikKosong = http_build_query(array_merge($nikBaseParams, ['status_nik' => 'kosong']));
  $qsNikAll    = http_build_query($nikBaseParams);
  $nikTotal    = (int) ($nikStats['total'] ?? 0);
  $nikAda      = (int) ($nikStats['ada_nik'] ?? 0);
  $nikKosong   = (int) ($nikStats['kosong_nik'] ?? 0);
  $nikPct      = $nikTotal > 0 ? round(($nikAda / $nikTotal) * 100, 1) : 100;
?>
<div class="page-header">
  <div>
    <h1 class="page-title">Data Pegawai PPPK-PW</h1>
    <p class="page-desc">
      Master pegawai PPPK Paruh Waktu — Total <strong><?= number_format((int) $totalPegawai, 0, ',', '.') ?></strong> pegawai ditemukan
      <?php if (($filterScope ?? '') === 'tree' && $filterSkpd): ?>
        <span class="badge badge-info" style="margin-left:6px;">Akumulasi SKPD Induk + Sub-Unit</span>
      <?php endif; ?>
    </p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <?php if ($canAccess('laporan-pegawai')): ?>
    <a href="<?= site_url('pegawai/laporan') ?>" class="btn btn-outline-primary" style="font-weight:700;">
      <i class="bi bi-bar-chart-line-fill"></i> Dashboard &amp; Laporan SDM
    </a>
    <?php endif; ?>
    <?php if ($canAccess('mutasi')): ?>
    <a href="<?= site_url('mutasi') ?>" class="btn btn-secondary">
      <i class="bi bi-arrow-left-right"></i> Riwayat Mutasi & BUP
    </a>
    <?php endif; ?>
    <?php if (($currentUser['role'] ?? '') === 'superadmin'): ?>
    <button type="button" class="btn btn-secondary" onclick="document.getElementById('recalcTaxModal').classList.add('show')">
      <i class="bi bi-calculator"></i> Hitung Pajak TER Massal
    </button>
    <?php endif; ?>
    <?php if ($canAction('edit', 'pegawai')): ?>
    <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('rekeningExcelModal').classList.add('show')">
      <i class="bi bi-bank2"></i> Update Rekening (Excel)
    </button>
    <?php endif; ?>
    <?php if (($isSuper || $isKoordinator) && $canAction('edit', 'pegawai')): ?>
    <button type="button" class="btn btn-secondary" onclick="document.getElementById('bulkSumberDanaModal').classList.add('show')">
      <i class="bi bi-wallet2"></i> Ubah Sumber Dana Massal
    </button>
    <?php endif; ?>
    <?php if (($isSuper || ($currentUser['role'] ?? '') === 'admin') && $canAction('edit', 'pegawai')): ?>
    <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('nikImportModal').classList.add('show')">
      <i class="bi bi-person-badge"></i> Update NIK &amp; NPWP (.csv/.xlsx)
    </button>
    <?php endif; ?>
    <?php if ($isSuper): ?>
    <a href="<?= site_url('pegawai/koreksi-nip') ?>" class="btn btn-outline-warning" style="font-weight:700;">
      <i class="bi bi-person-vcard"></i> Koreksi NIP
    </a>
    <button type="button" class="btn btn-secondary" onclick="document.getElementById('importExcelModal').classList.add('show')">
      <i class="bi bi-file-earmark-arrow-up"></i> Import Excel (.xlsx)
    </button>
    <?php endif; ?>
    <?php if ($canAction('export', 'pegawai')): ?>
    <a href="<?= site_url('pegawai/print') . ($exportQuery ? '?' . $exportQuery : '') ?>" target="_blank" class="btn btn-outline-primary">
      <i class="bi bi-printer"></i> Cetak Daftar (A4)
    </a>
    <a href="<?= site_url('pegawai/export') . ($exportQuery ? '?' . $exportQuery : '') ?>" class="btn btn-success">
      <i class="bi bi-file-earmark-excel"></i> Export Excel
    </a>
    <?php endif; ?>
    <?php if ($canAction('create', 'pegawai')): ?>
    <a href="<?= site_url('pegawai/create') ?>" class="btn btn-primary">
      <i class="bi bi-person-plus"></i> Tambah Pegawai
    </a>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <?php if ($nikTotal > 0): ?>
    <?php if ($nikKosong > 0): ?>
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; padding:10px 14px; margin-bottom:14px; border-radius:var(--radius-sm); background:#fef2f2; border:1px solid #fecaca; color:#991b1b; font-size:0.82rem;">
        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
          <i class="bi bi-person-exclamation" style="font-size:1.05rem;"></i>
          <span>
            <strong>Monitoring Kelengkapan NIK:</strong>
            <strong><?= number_format($nikKosong, 0, ',', '.') ?></strong> dari <?= number_format($nikTotal, 0, ',', '.') ?> pegawai belum memiliki NIK
            (kelengkapan <strong><?= $nikPct ?>%</strong>).
          </span>
        </div>
        <div style="display:flex; gap:6px; flex-wrap:wrap;">
          <?php if (($filterStatusNik ?? '') === 'kosong'): ?>
            <a href="<?= site_url('pegawai') . ($qsNikAll ? '?' . $qsNikAll : '') ?>" class="btn btn-sm btn-secondary">
              <i class="bi bi-people"></i> Tampilkan Semua
            </a>
          <?php else: ?>
            <a href="<?= site_url('pegawai?' . $qsNikKosong) ?>" class="btn btn-sm btn-danger">
              <i class="bi bi-funnel-fill"></i> Tampilkan Belum Ada NIK (<?= number_format($nikKosong, 0, ',', '.') ?>)
            </a>
          <?php endif; ?>
          <?php if ($canAction('export', 'pegawai')): ?>
          <a href="<?= site_url('pegawai/export?' . $qsNikKosong) ?>" class="btn btn-sm btn-success">
            <i class="bi bi-file-earmark-excel"></i> Export Belum Ada NIK
          </a>
          <?php endif; ?>
        </div>
      </div>
    <?php else: ?>
      <div style="display:flex; align-items:center; gap:8px; padding:8px 14px; margin-bottom:14px; border-radius:var(--radius-sm); background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; font-size:0.8rem;">
        <i class="bi bi-check-circle-fill"></i>
        <span><strong>Monitoring Kelengkapan NIK:</strong> Seluruh <?= number_format($nikTotal, 0, ',', '.') ?> pegawai sudah memiliki NIK (<strong>100% lengkap</strong>).</span>
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <form method="get" action="<?= site_url('pegawai') ?>" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px; align-items:flex-end;">
    <?php if (! empty($canFilterSkpd)): ?>
    <div style="flex:1.2; min-width:240px;">
      <label class="form-label">Filter SKPD / Instansi</label>
      <select name="skpd_id" class="form-select searchable-select" data-search-placeholder="Ketik nama atau kode SKPD...">
        <option value="">-- Semua SKPD dalam Kewenangan --</option>
        <?php foreach ($skpdList as $s): ?>
          <option value="<?= (int) $s['id_skpd'] ?>" <?= (int) $filterSkpd === (int) $s['id_skpd'] ? 'selected' : '' ?>>
            <?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <div style="min-width:175px;">
      <label class="form-label">Status Keaktifan</label>
      <select name="status_aktif" class="form-select">
        <option value="">-- Semua Status --</option>
        <option value="Aktif" <?= ($filterStatus ?? '') === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="nonaktif_all" <?= ($filterStatus ?? '') === 'nonaktif_all' ? 'selected' : '' ?>>Non-Aktif / Mutasi / BUP</option>
        <option value="Pensiun/BUP" <?= ($filterStatus ?? '') === 'Pensiun/BUP' ? 'selected' : '' ?>>Pensiun / BUP</option>
        <option value="Mengundurkan Diri" <?= ($filterStatus ?? '') === 'Mengundurkan Diri' ? 'selected' : '' ?>>Mengundurkan Diri</option>
        <option value="PPPK Penuh Waktu" <?= ($filterStatus ?? '') === 'PPPK Penuh Waktu' ? 'selected' : '' ?>>Diangkat PPPK Penuh Waktu</option>
      </select>
    </div>

    <div style="min-width:145px;">
      <label class="form-label">Sumber Dana</label>
      <select name="sumber_dana" class="form-select">
        <option value="">-- Semua Sumber Dana --</option>
        <option value="APBD" <?= ($filterSumberDana ?? '') === 'APBD' ? 'selected' : '' ?>>APBD</option>
        <option value="BLUD" <?= ($filterSumberDana ?? '') === 'BLUD' ? 'selected' : '' ?>>BLUD</option>
      </select>
    </div>

    <div style="min-width:155px;">
      <label class="form-label">Status NIK</label>
      <select name="status_nik" class="form-select">
        <option value="">-- Semua NIK --</option>
        <option value="kosong" <?= ($filterStatusNik ?? '') === 'kosong' ? 'selected' : '' ?>>Belum Ada NIK</option>
        <option value="ada" <?= ($filterStatusNik ?? '') === 'ada' ? 'selected' : '' ?>>Sudah Ada NIK</option>
      </select>
    </div>

    <div style="flex:1; min-width:220px;">
      <label class="form-label">Cari Pegawai (Nama / NIP / NIK / Rekening)</label>
      <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" placeholder="Ketik nama, NIP, atau no. rekening...">
    </div>

    <div style="min-width:115px;">
      <label class="form-label">Tampilkan</label>
      <select name="per_page" class="form-select" onchange="this.form.submit()">
        <option value="15" <?= ($perPage ?? 25) === 15 ? 'selected' : '' ?>>15 / hal</option>
        <option value="25" <?= ($perPage ?? 25) === 25 ? 'selected' : '' ?>>25 / hal</option>
        <option value="50" <?= ($perPage ?? 25) === 50 ? 'selected' : '' ?>>50 / hal</option>
        <option value="100" <?= ($perPage ?? 25) === 100 ? 'selected' : '' ?>>100 / hal</option>
      </select>
    </div>

    <div style="display:flex; gap:8px;">
      <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
      <?php if ($search !== '' || $filterSkpd || ! empty($filterStatus) || ! empty($filterSumberDana) || ! empty($filterStatusNik)): ?>
        <a href="<?= site_url('pegawai') ?>" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <?php
    $currentPage = ! empty($pager) ? (int) $pager->getCurrentPage('default') : 1;
    $perPageVal  = ! empty($pager) ? (int) $pager->getPerPage('default') : (int) ($perPage ?? 25);
    $totalItems  = (int) ($totalPegawai ?? 0);
    $countList   = count($pegawaiList ?? []);
    $startNo     = $countList > 0 ? (($currentPage - 1) * $perPageVal) + 1 : 0;
    $endNo       = $countList > 0 ? min($startNo + $countList - 1, $totalItems) : 0;
  ?>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:48px;">No</th>
          <th>Nama, NIP & Rekening Bank</th>
          <th>SKPD / Unit Kerja</th>
          <th>Jabatan, PTKP & Status</th>
          <th class="text-right">Gaji Pokok</th>
          <th class="text-right">Potongan</th>
          <th class="text-right">Gaji Bersih</th>
          <th class="text-center" style="width:125px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pegawaiList)): ?>
        <tr>
          <td colspan="8" class="text-center" style="padding:28px; color:var(--text-3);">Tidak ada data pegawai yang sesuai kriteria pencarian.</td>
        </tr>
        <?php else: ?>
          <?php
            foreach ($pegawaiList as $idx => $p):
              $gp    = (float) ($p['gapok'] ?? 0);
              $tj    = (float) ($p['tunjangan'] ?? 0);
              $pot   = (float) ($p['pajak'] ?? 0) + (float) ($p['iwp'] ?? 0) + (float) ($p['potongan'] ?? 0);
              $net   = ($gp + $tj) - $pot;
              $stAkt = $p['status_aktif'] ?? 'Aktif';
              $mutPayload = [
                  'id'              => (int) $p['id'],
                  'nama'            => $p['nama'],
                  'nip'             => $p['nip'],
                  'idskpd'          => (int) $p['idskpd'],
                  'nama_skpd'       => $p['nama_skpd'] ?: $p['skpd'],
                  'status_aktif'    => $stAkt,
                  'no_sk_pensiun'   => $p['no_sk_pensiun'] ?? '',
                  'tgl_sk_pensiun'  => $p['tgl_sk_pensiun'] ?? '',
                  'tmt_pensiun'     => $p['tmt_pensiun'] ?? ($p['tgl_nonaktif'] ?? ''),
                  'file_sk_pensiun' => $p['file_sk_pensiun'] ?? '',
              ];
              $koreksiPayload = [
                  'id'        => (int) $p['id'],
                  'nama'      => $p['nama'],
                  'nip'       => $p['nip'],
                  'nama_skpd' => $p['nama_skpd'] ?: $p['skpd'],
              ];
          ?>
          <tr style="<?= $stAkt !== 'Aktif' ? 'opacity:0.68;' : '' ?>">
            <td><?= $startNo + $idx ?></td>
            <td>
              <div style="font-weight:700; color:var(--text);"><?= esc($p['nama']) ?></div>
              <div style="font-size:0.76rem; color:var(--text-2);">NIP: <code><?= esc($p['nip']) ?></code></div>
              <?php $nikVal = trim((string) ($p['nik'] ?? '')); ?>
              <?php if ($nikVal !== '' && $nikVal !== '-'): ?>
                <div style="font-size:0.74rem; color:var(--text-3);">NIK: <code><?= esc($nikVal) ?></code></div>
              <?php else: ?>
                <div style="font-size:0.73rem; color:var(--error); font-weight:600; margin-top:1px;">
                  <i class="bi bi-exclamation-triangle-fill"></i> NIK belum diisi
                </div>
              <?php endif; ?>
              <?php if (! empty($p['no_rekening'])): ?>
                <div style="font-size:0.74rem; color:var(--success); font-weight:600; margin-top:2px;">
                  <i class="bi bi-bank"></i> <?= esc($p['nama_bank'] ?: 'BANK KALSEL') ?>: <?= esc($p['no_rekening']) ?>
                </div>
              <?php else: ?>
                <div style="font-size:0.73rem; color:var(--warning); margin-top:2px;">
                  <i class="bi bi-exclamation-circle"></i> Rekening belum diisi
                </div>
              <?php endif; ?>
            </td>
            <td>
              <div style="font-weight:600; font-size:0.81rem;"><?= esc($p['nama_skpd'] ?: $p['skpd']) ?></div>
              <?php if (! empty($p['upt']) || ! empty($p['satker'])): ?>
                <div style="font-size:0.75rem; color:var(--text-3);"><?= esc($p['upt'] ?: $p['satker']) ?></div>
              <?php endif; ?>
            </td>
            <td>
              <div style="font-size:0.81rem;"><?= esc($p['jabatan'] ?: '-') ?></div>
              <div style="margin-top:4px; display:flex; gap:4px; flex-wrap:wrap; align-items:center;">
                <?php if (($p['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
                  <span class="badge" style="background:#f3e8ff; color:#7e22ce; border:1px solid #d8b4fe; font-weight:700;"><i class="bi bi-hospital"></i> BLUD</span>
                <?php else: ?>
                  <span class="badge" style="background:#e0f2fe; color:#0369a1; border:1px solid #bae6fd; font-weight:700;"><i class="bi bi-bank"></i> APBD</span>
                <?php endif; ?>
                <?php if (! empty($p['golru'])): ?>
                  <span class="badge badge-info">Gol <?= esc($p['golru']) ?></span>
                <?php endif; ?>
                <span class="badge badge-info"><?= esc($p['status_ptkp'] ?? 'TK/0') ?></span>
                <?php if ($stAkt === 'Aktif'): ?>
                  <span class="badge badge-success">Aktif</span>
                <?php elseif ($stAkt === 'Pensiun/BUP'): ?>
                  <span class="badge badge-danger"><i class="bi bi-person-x-fill"></i> Pensiun/BUP</span>
                  <?php if (! empty($p['file_sk_pensiun'])): ?>
                    <a href="<?= site_url('pegawai/sk-pensiun/' . esc($p['file_sk_pensiun'])) ?>" target="_blank" class="badge" style="background:#fee2e2; color:#991b1b; text-decoration:none; display:inline-flex; align-items:center; gap:3px;" title="Unduh Berkas SK: <?= esc($p['no_sk_pensiun'] ?? '') ?>"><i class="bi bi-file-earmark-pdf-fill"></i> SK Pensiun</a>
                  <?php endif; ?>
                  <?php if (! empty($p['tmt_pensiun'])): ?>
                    <span style="font-size:0.71rem; color:var(--text-3); display:block; width:100%;">TMT: <?= tgl_indo($p['tmt_pensiun']) ?></span>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="badge badge-danger"><?= esc($stAkt) ?></span>
                <?php endif; ?>
              </div>
            </td>
            <td class="text-right">
              <div><?= rupiah($gp) ?></div>
              <?php if ($tj > 0): ?>
                <div style="font-size:0.72rem; color:var(--text-3);">+Tunj <?= rupiah($tj) ?></div>
              <?php endif; ?>
              <?php if (($p['metode_gaji'] ?? 'standar') === 'sk_individu'): ?>
                <span class="badge" style="margin-top:3px; background:#fef3c7; color:#92400e; border:1px solid #fde68a; font-size:0.68rem;" title="SK Kontrak: <?= esc($p['no_sk_gaji'] ?? '-') ?>">
                  <i class="bi bi-file-earmark-text"></i> SK Individu
                </span>
              <?php endif; ?>
              <?php if (! empty($p['tmt_gaji'])): ?>
                <div style="font-size:0.7rem; color:var(--text-3); margin-top:2px;">TMT: <?= esc(date('d/m/Y', strtotime($p['tmt_gaji']))) ?></div>
              <?php endif; ?>
            </td>
            <td class="text-right" style="color:var(--error);">
              <div><?= rupiah($pot) ?></div>
              <div style="font-size:0.71rem; color:var(--text-3);">PPh: <?= rupiah($p['pajak'] ?? 0) ?></div>
            </td>
            <td class="text-right" style="font-weight:700; color:var(--success);"><?= rupiah($net) ?></td>
            <td class="text-center">
              <?php
                $rowCanMutasi = $canAction('create', 'mutasi') || $canAction('edit', 'pegawai');
                $rowCanEdit   = $canAction('edit', 'pegawai');
                $rowCanDelete = $canAction('delete', 'pegawai');
              ?>
              <?php if ($stAkt === 'Pensiun/BUP' && ! $isSuper): ?>
                <span class="badge" style="background:#FEF2F2; color:#991B1B; border:1px solid #FCA5A5; font-size:0.72rem; padding:4px 8px;" title="Data pegawai berstatus Pensiun/BUP terkunci. Hanya Admin / Superadmin yang dapat mengubah.">
                  <i class="bi bi-lock-fill"></i> Terkunci (Pensiun)
                </span>
              <?php elseif (! $isSuper && ! $rowCanMutasi && ! $rowCanEdit && ! $rowCanDelete): ?>
                <span style="font-size:0.75rem; color:var(--text-3);" title="Mode baca saja">—</span>
              <?php else: ?>
              <div style="display:inline-flex; gap:5px;">
                <?php if ($isSuper): ?>
                  <button type="button" class="btn btn-sm btn-outline-warning" title="Koreksi NIP (Khusus Admin / Superadmin)"
                    onclick='openKoreksiNipModal(<?= json_encode($koreksiPayload, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                    <i class="bi bi-person-vcard"></i>
                  </button>
                <?php endif; ?>
                <?php if ($rowCanMutasi): ?>
                  <button type="button" class="btn btn-sm btn-secondary" title="Mutasi SKPD / Ubah Status Keaktifan"
                    onclick='openMutasiModal(<?= json_encode($mutPayload, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                    <i class="bi bi-arrow-left-right"></i>
                  </button>
                <?php endif; ?>
                <?php if ($rowCanEdit): ?>
                  <a href="<?= site_url('pegawai/edit/' . $p['id']) ?>" class="btn btn-sm btn-secondary" title="Ubah Data & Rekening">
                    <i class="bi bi-pencil"></i>
                  </a>
                <?php endif; ?>
                <?php if ($rowCanDelete): ?>
                  <form action="<?= site_url('pegawai/delete/' . $p['id']) ?>" method="post" onsubmit="return confirm('Hapus pegawai <?= esc($p['nama'], 'js') ?>?');" style="margin:0;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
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

  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-top:16px; padding-top:12px; border-top:1px solid var(--border);">
    <div style="font-size:0.84rem; color:var(--text-2);">
      <?php if ($countList > 0): ?>
        Menampilkan <strong><?= $startNo ?></strong> s/d <strong><?= $endNo ?></strong> dari total <strong><?= number_format($totalItems, 0, ',', '.') ?></strong> pegawai
      <?php else: ?>
        Menampilkan <strong>0</strong> pegawai dari total <strong><?= number_format($totalItems, 0, ',', '.') ?></strong> pegawai
      <?php endif; ?>
      <?php if (! empty($pager) && $pager->getPageCount('default') > 1): ?>
        <span style="color:var(--text-3); margin-left:6px;">(Halaman <?= $pager->getCurrentPage('default') ?> dari <?= $pager->getPageCount('default') ?>)</span>
      <?php endif; ?>
    </div>
    <?php if (! empty($pager) && $pager->getPageCount('default') > 1): ?>
    <div class="pagination-wrapper">
      <?= $pager->links('default', 'default_full') ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Mutasi SKPD / Ubah Status Pegawai -->
<div class="modal-backdrop" id="mutasiModal">
  <div class="modal-box" style="max-width:560px;">
    <form action="<?= site_url('pegawai/mutasi') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="pegawai_id" id="mut_id" value="0">
      <div class="modal-header">
        <span><i class="bi bi-arrow-left-right"></i> Mutasi SKPD / Ubah Status Keaktifan</span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('mutasiModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:10px 14px; margin-bottom:14px;">
          <div style="font-weight:700;" id="mut_nama">-</div>
          <div style="font-size:0.78rem; color:var(--text-3);" id="mut_info">-</div>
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
            <?php foreach (($allSkpdList ?? $skpdList) as $s): ?>
              <option value="<?= (int) $s['id_skpd'] ?>"><?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?></option>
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
              <option value="Aktif">Aktif Kembali (Khusus Superadmin)</option>
            <?php endif; ?>
          </select>
        </div>

        <!-- Khusus Pensiun / BUP: Inputan & Upload SK Pensiun -->
        <div id="wrap_pensiun_fields" style="background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:14px; margin-bottom:14px;">
          <div style="font-weight:700; color:#991b1b; font-size:0.88rem; margin-bottom:10px; display:flex; align-items:center; gap:6px;">
            <i class="bi bi-file-earmark-lock-fill"></i> Data & Berkas Penetapan SK Pensiun
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label" style="color:#7f1d1d; font-size:0.8rem;">Nomor SK Pensiun / BUP</label>
              <input type="text" name="no_sk_pensiun" id="mut_no_sk_pensiun" class="form-control" placeholder="Contoh: 800.1.2/145/BKD/2027">
            </div>
            <div class="form-group">
              <label class="form-label" style="color:#7f1d1d; font-size:0.8rem;">Tanggal Surat Keputusan (SK)</label>
              <input type="date" name="tgl_sk_pensiun" id="mut_tgl_sk_pensiun" class="form-control">
            </div>
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label" style="color:#7f1d1d; font-size:0.8rem;">TMT Pensiun / Mulai Berlaku <span style="color:var(--error);">*</span></label>
              <input type="date" name="tmt_pensiun" id="mut_tmt_pensiun" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
              <label class="form-label" style="color:#7f1d1d; font-size:0.8rem;">Unggah Berkas SK Pensiun</label>
              <input type="file" name="file_sk_pensiun" id="mut_file_sk_pensiun" class="form-control" accept=".pdf,.jpg,.jpeg,.png" onchange="if(this.files[0] && this.files[0].size > 2*1024*1024){ alert('Ukuran berkas SK Pensiun melebihi batas maksimal 2 MB.'); this.value=''; }">
              <div style="font-size:0.71rem; color:#b91c1c; margin-top:2px;">Format PDF, JPG, atau PNG (Maks <strong>2 MB</strong>)</div>
            </div>
          </div>
          <div id="mut_existing_file" style="display:none; font-size:0.76rem; margin-top:4px; padding:6px 10px; background:#fff; border:1px solid #fca5a5; border-radius:4px;"></div>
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
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('mutasiModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Hitung Massal Pajak PPh 21 TER & IWP -->
<div class="modal-backdrop" id="recalcTaxModal">
  <div class="modal-box">
    <form action="<?= site_url('pegawai/recalc-tax') ?>" method="post">
      <?= csrf_field() ?>
      <div class="modal-header">
        <span><i class="bi bi-calculator"></i> Hitung Otomatis PPh 21 (TER) & IWP Massal</span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('recalcTaxModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div style="background:var(--accent-soft); padding:12px 14px; border-radius:var(--radius-sm); font-size:0.82rem; color:var(--text-2); margin-bottom:14px;">
          Menghitung ulang potongan <strong>PPh 21 Tarif Efektif Rata-Rata (TER - PP 58/2023)</strong> berdasarkan <code>Gaji Pokok + Tunjangan</code> dan golongan <code>Status PTKP</code> masing-masing pegawai aktif.
        </div>

        <?php if (! empty($canFilterSkpd)): ?>
        <div class="form-group">
          <label class="form-label">Lingkup SKPD yang Dihitung</label>
          <select name="skpd_id" class="form-select">
            <option value="0">-- Seluruh SKPD dalam Kewenangan Anda --</option>
            <?php foreach ($skpdList as $s): ?>
              <option value="<?= (int) $s['id_skpd'] ?>" <?= (int) $filterSkpd === (int) $s['id_skpd'] ? 'selected' : '' ?>>
                <?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php endif; ?>

        <div class="form-group" style="margin-bottom:0;">
          <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-size:0.85rem; font-weight:600;">
            <input type="checkbox" name="recalc_iwp" value="1" checked>
            <?php $activeUmrDisp = \App\Libraries\TaxCalculator::getActiveUmr(); $activeIwpDisp = round($activeUmrDisp * 0.01); ?>
            <span>Sekaligus seragamkan potongan IWP / BPJS 1% (Gaji &le; UMR Rp <?= number_format($activeUmrDisp, 0, ',', '.') ?> &rarr; Rp <?= number_format($activeIwpDisp, 0, ',', '.') ?>; Gaji &gt; UMR &rarr; 1% dari Bruto)</span>
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('recalcTaxModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-lightning-charge"></i> Terapkan Perhitungan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Ubah Massal Sumber Dana Pegawai -->
<div class="modal-backdrop" id="bulkSumberDanaModal">
  <div class="modal-box">
    <form action="<?= site_url('pegawai/update-sumber-dana-bulk') ?>" method="post">
      <?= csrf_field() ?>
      <div class="modal-header">
        <span><i class="bi bi-wallet2"></i> Ubah Sumber Dana Pegawai Massal</span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('bulkSumberDanaModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div style="background:var(--accent-soft); padding:12px 14px; border-radius:var(--radius-sm); font-size:0.82rem; color:var(--text-2); margin-bottom:14px;">
          Fitur ini memungkinkan Anda mengubah klasifikasi sumber dana (<strong>APBD</strong> atau <strong>BLUD</strong>) secara serentak untuk seluruh pegawai pada SKPD / Instansi yang dipilih.
        </div>

        <?php if (! empty($canFilterSkpd)): ?>
        <div class="form-group">
          <label class="form-label">Pilih SKPD / Instansi Target <span style="color:var(--error);">*</span></label>
          <select name="skpd_id" class="form-select">
            <?php if ($isSuper): ?>
              <option value="0">-- Seluruh SKPD Pemprov Kalsel --</option>
            <?php endif; ?>
            <?php foreach ($skpdList as $s): ?>
              <option value="<?= (int) $s['id_skpd'] ?>" <?= (int) $filterSkpd === (int) $s['id_skpd'] ? 'selected' : '' ?>>
                <?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php endif; ?>

        <div class="form-group">
          <label class="form-label">Sumber Dana Baru <span style="color:var(--error);">*</span></label>
          <select name="sumber_dana" class="form-select" style="font-weight:700;">
            <option value="APBD">APBD (Kas Umum Daerah / APBD Murni)</option>
            <option value="BLUD">BLUD (Badan Layanan Umum Daerah - Unit Rumah Sakit)</option>
          </select>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label style="display:flex; align-items:flex-start; gap:8px; cursor:pointer; font-size:0.84rem; font-weight:600; margin-bottom:8px;">
            <input type="checkbox" name="include_sub" value="1" checked style="margin-top:2px;">
            <span>Sertakan juga seluruh Sub-Unit / Biro / UPTD di bawah SKPD Induk terpilih</span>
          </label>
          <label style="display:flex; align-items:flex-start; gap:8px; cursor:pointer; font-size:0.84rem; color:var(--text-2); margin:0;">
            <input type="checkbox" name="sync_skpd" value="1" checked style="margin-top:2px;">
            <span>Sinkronkan juga status Sumber Dana default pada master SKPD tersebut</span>
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('bulkSumberDanaModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary" onclick="return confirm('Apakah Anda yakin ingin mengubah sumber dana seluruh pegawai di SKPD tersebut secara massal?');">
          <i class="bi bi-check2-circle"></i> Terapkan Perubahan Massal
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Update Rekening Bank Massal via Excel (.xlsx) (Operator SKPD & Admin) -->
<div class="modal-backdrop" id="rekeningExcelModal">
  <div class="modal-box" style="max-width:580px;">
    <form action="<?= site_url('pegawai/rekening-import') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="modal-header">
        <span><i class="bi bi-bank2" style="color:var(--accent);"></i> Update Data Rekening Massal via Excel (.xlsx)</span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('rekeningExcelModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div style="background:var(--accent-soft); padding:12px 14px; border-radius:var(--radius-sm); margin-bottom:16px; display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
          <div style="font-size:0.81rem; color:var(--text-2); flex:1; min-width:220px;">
            Template otomatis berisi daftar pegawai aktif pada SKPD Anda (<code>NIP</code>, <code>NAMA</code>, <code>NAMA_BANK</code>, <code>NO_REKENING</code>, <code>NAMA_REKENING</code>, <code>NO_HP</code>). Tinggal isi/ubah nomor rekening lalu unggah kembali.
          </div>
          <a href="<?= site_url('pegawai/rekening-template') . (! empty($filterSkpd) ? '?skpd_id=' . (int) $filterSkpd : '') ?>" class="btn btn-sm btn-primary" style="white-space:nowrap;">
            <i class="bi bi-download"></i> Unduh Template Rekening
          </a>
        </div>

        <div class="form-group">
          <label class="form-label">Pilih Berkas Excel (.xlsx) <span style="color:var(--error);">*</span></label>
          <input type="file" name="rekening_excel_file" class="form-control" accept=".xlsx" required>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Catatan / Alasan Perubahan Default (Untuk Audit Trail Rekening)</label>
          <input type="text" name="default_alasan" class="form-control" value="Update batch rekening Bank Kalsel via Excel" placeholder="Contoh: Pemutakhiran rekening Bank Kalsel SKPD">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('rekeningExcelModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-cloud-upload"></i> Proses Update Rekening</button>
      </div>
    </form>
  </div>
</div>

<?php if ($isSuper || ($currentUser['role'] ?? '') === 'admin'): ?>
<!-- Modal Update Batch NIK & NPWP (.csv / .xlsx) -->
<div class="modal-backdrop" id="nikImportModal">
  <div class="modal-box" style="max-width:560px;">
    <form action="<?= site_url('pegawai/nik-import') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="modal-header">
        <span><i class="bi bi-person-badge" style="color:var(--accent);"></i> Update Batch NIK &amp; NPWP (.csv / .xlsx)</span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('nikImportModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info" style="font-size:0.8rem; margin-bottom:14px;">
          <i class="bi bi-info-circle-fill"></i>
          <span>Unggah berkas <code>.csv</code> (seperti <code>daftar_nik_npwp_pegawai.csv</code>) atau <code>.xlsx</code> berisi kolom <code>NIP</code>, <code>NIK</code>, (dan opsional <code>NPWP</code>). Data gaji, SKPD, jabatan, dan nomor rekening tidak akan berubah.</span>
        </div>

        <div class="form-group">
          <label class="form-label">Pilih Berkas (.csv atau .xlsx) <span style="color:var(--error);">*</span></label>
          <input type="file" name="nik_file" class="form-control" accept=".csv,.xlsx" required>
        </div>

        <div style="display:flex; flex-direction:column; gap:8px; font-size:0.82rem;">
          <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
            <input type="checkbox" name="sync_npwp_with_nik" value="1" checked>
            <span>Samakan <strong>NPWP = NIK</strong> (NPWP Padan NIK 16 Digit)</span>
          </label>
          <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
            <input type="checkbox" name="only_empty_nik" value="1">
            <span>Hanya isi pegawai yang NIK-nya masih kosong (jangan timpa yang sudah ada)</span>
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('nikImportModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-cloud-upload"></i> Proses Update NIK &amp; NPWP</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php if ($isSuper): ?>
<!-- Modal Import Pegawai Excel (.xlsx) -->
<div class="modal-backdrop" id="importExcelModal">
  <div class="modal-box" style="max-width:580px;">
    <form action="<?= site_url('pegawai/import') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="modal-header">
        <span><i class="bi bi-file-earmark-spreadsheet"></i> Import Data Pegawai via Excel (.xlsx)</span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('importExcelModal').classList.remove('show')">✕</button>
      </div>
      <div class="modal-body">
        <div style="background:var(--accent-soft); padding:12px 14px; border-radius:var(--radius-sm); margin-bottom:16px; display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
          <div style="font-size:0.81rem; color:var(--text-2);">
            Mendukung kolom <code>NO_REKENING</code>, <code>NAMA_BANK</code>, <code>NPWP</code>, <code>NO_BPJS</code>, dan <code>STATUS_PTKP</code>.<br>
            Pemetaan SKPD &amp; UPT disesuaikan otomatis dengan master SKPD Pemprov Kalsel.
          </div>
          <a href="<?= site_url('pegawai/template') ?>" class="btn btn-sm btn-primary">
            <i class="bi bi-download"></i> Unduh Template
          </a>
        </div>

        <div class="form-group">
          <label class="form-label">Pilih Berkas Excel (.xlsx) <span style="color:var(--error);">*</span></label>
          <input type="file" name="excel_file" class="form-control" accept=".xlsx" required>
        </div>

        <div class="form-group">
          <label class="form-label">Mode Import Data</label>
          <select name="import_mode" class="form-select">
            <option value="upsert">Sinkronisasi / Tambah &amp; Perbarui Berdasarkan NIP (Rekomendasi)</option>
            <option value="replace">Ganti Seluruh Daftar Pegawai Sesuai File Excel (Replace Master)</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('importExcelModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-cloud-upload"></i> Mulai Import Pegawai</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Koreksi NIP Pegawai (Khusus Admin / Superadmin) -->
<div class="modal-backdrop" id="koreksiNipModal">
  <div class="modal-box" style="max-width:620px;">
    <form action="<?= site_url('pegawai/update-nip') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="kn_modal_id" value="0">
      <input type="hidden" name="redirect_url" value="/pegawai">
      
      <div class="modal-header">
        <span style="display:flex; align-items:center; gap:8px;">
          <i class="bi bi-person-vcard" style="color:var(--accent);"></i> Koreksi NIP Pegawai
        </span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('koreksiNipModal').classList.remove('show')">✕</button>
      </div>
      
      <div class="modal-body">
        <div style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:10px 14px; margin-bottom:14px;">
          <div style="font-weight:700; font-size:0.95rem;" id="kn_modal_nama">-</div>
          <div style="font-size:0.78rem; color:var(--text-3);" id="kn_modal_skpd">-</div>
        </div>

        <!-- Realisasi Belanja Warning / Summary Box -->
        <div id="kn_modal_realisasi_box" style="margin-bottom:14px; background:#EFF6FF; border:1px solid #BFDBFE; border-radius:6px; padding:10px 14px;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
            <span style="font-size:0.76rem; font-weight:800; color:#1E40AF; text-transform:uppercase;">
              <i class="bi bi-cash-coin"></i> Status Realisasi Belanja Terkait
            </span>
            <span class="badge" style="background:#DBEAFE; color:#1E40AF; font-weight:800; font-size:0.72rem;" id="kn_modal_realisasi_badge">
              Memeriksa...
            </span>
          </div>
          <div style="font-size:0.8rem; color:#1E3A8A;" id="kn_modal_realisasi_text">
            Sedang memeriksa riwayat SP2D gaji/THR/gaji13...
          </div>
          <div style="font-size:0.72rem; color:#3B82F6; margin-top:3px;">
            <i class="bi bi-shield-check"></i> Seluruh riwayat realisasi belanja yang pernah cair tetap aman dan otomatis tersambung ke NIP baru.
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">NIP Saat Ini</label>
            <input type="text" id="kn_modal_nip_lama" class="form-control" readonly style="background:var(--field); font-weight:700; cursor:not-allowed;">
          </div>
          <div class="form-group">
            <label class="form-label">NIP Baru (18 Digit) <span style="color:var(--error);">*</span></label>
            <input type="text" name="nip_baru" id="kn_modal_nip_baru" class="form-control" required placeholder="Contoh: 198501012024211001" style="font-weight:700; letter-spacing:0.5px;">
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Nomor SK / Pertek BKN <span style="color:var(--error);">*</span></label>
            <input type="text" name="no_sk_bkn" id="kn_modal_no_sk" class="form-control" required placeholder="Contoh: 1234/B-KP.01.01/SD/D/2026">
          </div>
          <div class="form-group">
            <label class="form-label">Tanggal SK Penetapan</label>
            <input type="date" name="tgl_sk_bkn" id="kn_modal_tgl_sk" class="form-control" value="<?= date('Y-m-d') ?>">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Alasan Resmi Perubahan NIP <span style="color:var(--error);">*</span></label>
          <textarea name="alasan" id="kn_modal_alasan" class="form-control" rows="2" required placeholder="Jelaskan alasan resmi (misal: Perbaikan penetapan BKN Kanreg VIII)..."></textarea>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Unggah Berkas SK BKN (PDF / Gambar - Opsional)</label>
          <input type="file" name="berkas_sk_nip" id="kn_modal_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
          <div style="font-size:0.72rem; color:var(--text-3); margin-top:2px;">
            Maks. 10 MB. Arsip digital audit kepegawaian.
          </div>
        </div>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('koreksiNipModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-warning" style="font-weight:700;" onclick="return confirm('Apakah Anda yakin ingin memproses koreksi NIP pegawai ini? Data riwayat belanja akan tetap utuh.');">
          <i class="bi bi-check2-circle"></i> Eksekusi Koreksi NIP
        </button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function syncMutasiForm() {
  var isMutasi = document.getElementById('mut_jenis').value === 'Mutasi SKPD';
  var isPensiun = !isMutasi && (document.getElementById('mut_status').value === 'Pensiun/BUP');
  document.getElementById('wrap_mut_skpd').style.display = isMutasi ? 'block' : 'none';
  document.getElementById('wrap_mut_status').style.display = isMutasi ? 'none' : 'block';
  document.getElementById('wrap_pensiun_fields').style.display = isPensiun ? 'block' : 'none';
  document.getElementById('wrap_generic_sk').style.display = isPensiun ? 'none' : 'block';
}

function openMutasiModal(p) {
  document.getElementById('mut_id').value = p.id;
  document.getElementById('mut_nama').textContent = p.nama + ' (' + p.nip + ')';
  document.getElementById('mut_info').textContent = 'SKPD Saat Ini: ' + p.nama_skpd + ' · Status: ' + p.status_aktif;
  document.getElementById('mut_ke_skpd').value = p.idskpd || '';
  document.getElementById('mut_jenis').value = 'Perubahan Status';
  
  var mutStatusEl = document.getElementById('mut_status');
  var hasAktifOpt = !!mutStatusEl.querySelector('option[value="Aktif"]');
  if (p.status_aktif && p.status_aktif !== 'Aktif' && hasAktifOpt) {
    mutStatusEl.value = 'Aktif';
  } else {
    mutStatusEl.value = 'Pensiun/BUP';
  }

  document.getElementById('mut_no_sk_pensiun').value = p.no_sk_pensiun || '';
  document.getElementById('mut_tgl_sk_pensiun').value = p.tgl_sk_pensiun || '';
  document.getElementById('mut_tmt_pensiun').value = p.tmt_pensiun || (new Date().toISOString().slice(0, 10));
  document.getElementById('mut_file_sk_pensiun').value = '';

  var existDiv = document.getElementById('mut_existing_file');
  if (p.file_sk_pensiun) {
    existDiv.style.display = 'block';
    existDiv.innerHTML = '<span style="color:#059669;"><i class="bi bi-file-earmark-check-fill"></i> Berkas SK telah ada: <strong>' + p.file_sk_pensiun + '</strong></span> · <a href="<?= site_url('pegawai/sk-pensiun') ?>/' + encodeURIComponent(p.file_sk_pensiun) + '" target="_blank" style="color:#2563EB; font-weight:700;">Buka / Unduh Berkas</a>';
  } else {
    existDiv.style.display = 'none';
    existDiv.innerHTML = '';
  }

  syncMutasiForm();
  document.getElementById('mutasiModal').classList.add('show');
}

function openKoreksiNipModal(p) {
  var modal = document.getElementById('koreksiNipModal');
  if (!modal) return;

  document.getElementById('kn_modal_id').value = p.id;
  document.getElementById('kn_modal_nama').textContent = p.nama;
  document.getElementById('kn_modal_skpd').textContent = (p.nama_skpd || '-') + ' · Status: ' + (p.status_aktif || '-');
  document.getElementById('kn_modal_nip_lama').value = p.nip;
  document.getElementById('kn_modal_nip_baru').value = '';
  document.getElementById('kn_modal_no_sk').value = '';
  document.getElementById('kn_modal_tgl_sk').value = new Date().toISOString().slice(0, 10);
  document.getElementById('kn_modal_alasan').value = '';
  document.getElementById('kn_modal_file').value = '';

  var badge = document.getElementById('kn_modal_realisasi_badge');
  var text = document.getElementById('kn_modal_realisasi_text');
  badge.textContent = 'Memeriksa...';
  text.innerHTML = '<span style="color:#6B7280;"><i class="bi bi-hourglass-split"></i> Memeriksa riwayat realisasi belanja pegawai...</span>';

  modal.classList.add('show');

  fetch('<?= site_url("pegawai/cek-realisasi") ?>/' + p.id)
    .then(function(res) { return res.json(); })
    .then(function(res) {
      if (res && res.success && res.summary) {
        var s = res.summary;
        badge.textContent = s.total_realisasi + ' Transaksi';
        if (s.total_realisasi > 0) {
          text.innerHTML = 'Pegawai ini memiliki <strong>' + s.total_realisasi + ' riwayat realisasi belanja</strong> dengan total pencairan <strong>' + s.total_nominal_formatted + '</strong>.';
        } else {
          text.innerHTML = '<span style="color:#059669;"><i class="bi bi-check-circle"></i> Belum ada riwayat pencairan belanja (SP2D) untuk pegawai ini.</span>';
        }
      } else {
        badge.textContent = 'Status OK';
        text.textContent = 'Riwayat belanja aman.';
      }
    })
    .catch(function(err) {
      badge.textContent = 'Siap Diproses';
      text.textContent = 'Sistem siap memproses koreksi NIP.';
    });
}

// Searchable Select untuk Filter SKPD pada halaman daftar pegawai
(function () {
  var style = document.createElement('style');
  style.textContent =
    '.ss-wrapper{position:relative;width:100%}' +
    '.ss-trigger{width:100%;min-height:39px;padding:7px 32px 7px 12px;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-sm);color:var(--text);font-size:.85rem;text-align:left;cursor:pointer;display:flex;align-items:center;justify-content:space-between;position:relative}' +
    '.ss-trigger:hover,.ss-wrapper.open .ss-trigger{border-color:var(--primary)}' +
    '.ss-trigger-text{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;flex:1}' +
    '.ss-arrow{position:absolute;right:10px;top:50%;transform:translateY(-50%);color:var(--text-3);font-size:.78rem;pointer-events:none}' +
    '.ss-dropdown{display:none;position:absolute;top:calc(100% + 4px);left:0;right:0;min-width:290px;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-sm);box-shadow:0 10px 28px rgba(0,0,0,.16);z-index:999;overflow:hidden}' +
    '.ss-wrapper.open .ss-dropdown{display:block}' +
    '.ss-search-box{padding:8px;background:var(--field);border-bottom:1px solid var(--border);position:sticky;top:0}' +
    '.ss-search-input{width:100%;padding:6px 10px;border:1px solid var(--border);border-radius:6px;font-size:.82rem;background:var(--surface);color:var(--text);outline:none}' +
    '.ss-options{max-height:250px;overflow-y:auto;padding:4px 0}' +
    '.ss-option{padding:7px 12px;font-size:.82rem;color:var(--text);cursor:pointer;line-height:1.35}' +
    '.ss-option:hover{background:var(--accent-soft);color:var(--accent);font-weight:600}' +
    '.ss-option.selected{background:rgba(37,99,235,.1);color:var(--primary);font-weight:700}' +
    '.ss-empty{padding:12px;text-align:center;font-size:.8rem;color:var(--text-3)}';
  document.head.appendChild(style);

  document.querySelectorAll('select.searchable-select').forEach(function (selectEl) {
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
    var searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.className = 'ss-search-input';
    searchInput.placeholder = selectEl.getAttribute('data-search-placeholder') || 'Ketik nama SKPD...';
    searchBox.appendChild(searchInput);
    dropdown.appendChild(searchBox);

    var optionsBox = document.createElement('div');
    optionsBox.className = 'ss-options';
    dropdown.appendChild(optionsBox);
    wrapper.appendChild(dropdown);

    function updateTriggerLabel() {
      var opt = selectEl.options[selectEl.selectedIndex];
      triggerText.textContent = opt ? opt.textContent.trim() : '-- Semua SKPD --';
    }

    function renderOptions(q) {
      var query = (q || '').trim().toLowerCase();
      optionsBox.innerHTML = '';
      var count = 0;
      Array.from(selectEl.options).forEach(function (opt) {
        var text = opt.textContent.trim();
        if (query && text.toLowerCase().indexOf(query) === -1) return;
        var div = document.createElement('div');
        div.className = 'ss-option' + (opt.value === selectEl.value ? ' selected' : '');
        div.textContent = text;
        div.addEventListener('click', function (e) {
          e.stopPropagation();
          selectEl.value = opt.value;
          updateTriggerLabel();
          wrapper.classList.remove('open');
        });
        optionsBox.appendChild(div);
        count++;
      });
      if (count === 0) {
        var empty = document.createElement('div');
        empty.className = 'ss-empty';
        empty.textContent = 'SKPD tidak ditemukan';
        optionsBox.appendChild(empty);
      }
    }

    trigger.addEventListener('click', function (e) {
      e.stopPropagation();
      var isOpen = wrapper.classList.contains('open');
      document.querySelectorAll('.ss-wrapper.open').forEach(function (w) { w.classList.remove('open'); });
      if (!isOpen) {
        wrapper.classList.add('open');
        searchInput.value = '';
        renderOptions('');
        setTimeout(function () { searchInput.focus(); }, 20);
      }
    });
    searchInput.addEventListener('click', function (e) { e.stopPropagation(); });
    searchInput.addEventListener('input', function () { renderOptions(this.value); });
    searchInput.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        var first = optionsBox.querySelector('.ss-option');
        if (first) first.click();
      }
    });
    updateTriggerLabel();
  });

  document.addEventListener('click', function () {
    document.querySelectorAll('.ss-wrapper.open').forEach(function (w) { w.classList.remove('open'); });
  });
})();
</script>
<?= $this->endSection() ?>
