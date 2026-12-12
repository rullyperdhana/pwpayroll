<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
  $queryParams = array_filter([
      'type'    => $filterType ?? '',
      'month'   => $filterMonth ?? '',
      'skpd_id' => $filterSkpd ?? '',
      'status'  => $filterStatus ?? '',
      'q'       => $search ?? '',
  ], static fn ($v) => $v !== '' && $v !== null);
  $qs = http_build_query($queryParams);
  $qsSuffix = $qs !== '' ? '?' . $qs : '';
?>

<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-clipboard2-check-fill" style="color:var(--accent);"></i> Verifikasi &amp; Monitoring Berkas SP2D (TA <?= (int) $activeYear ?>)</h1>
    <p class="page-desc">Monitoring berkas usulan daftar gaji yang sudah dicetak/diterima, pencocokan usulan vs sistem, serta pengisian ceklist oleh Verifikator</p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <a href="<?= site_url('verifikasi-sp2d/print' . $qsSuffix) ?>" target="_blank" class="btn btn-secondary">
      <i class="bi bi-printer"></i> Cetak Rekap A4
    </a>
    <a href="<?= site_url('verifikasi-sp2d/export' . $qsSuffix) ?>" class="btn btn-success">
      <i class="bi bi-file-earmark-spreadsheet"></i> Ekspor CSV
    </a>
  </div>
</div>

<!-- Dashboard KPI Monitoring Berkas Usulan SP2D -->
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(175px, 1fr)); gap:12px; margin-bottom:18px;">
  <a href="<?= site_url('verifikasi-sp2d') ?>" class="card" style="margin-bottom:0; padding:14px 16px; text-decoration:none; color:inherit; border-left:4px solid var(--accent);">
    <div style="font-size:0.73rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">Total Usulan Masuk</div>
    <div style="font-size:1.55rem; font-weight:800; color:var(--accent); margin-top:2px;"><?= number_format((int) ($kpi['total_usulan'] ?? 0), 0, ',', '.') ?></div>
    <div style="font-size:0.74rem; color:var(--text-3); margin-top:2px;">Nilai: <?= rupiah((float) ($kpi['total_nilai_sistem'] ?? 0)) ?></div>
  </a>

  <a href="<?= site_url('verifikasi-sp2d?status=belum_dicek') ?>" class="card" style="margin-bottom:0; padding:14px 16px; text-decoration:none; color:inherit; border-left:4px solid #64748b;">
    <div style="font-size:0.73rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">Belum Dicek</div>
    <div style="font-size:1.55rem; font-weight:800; color:var(--text); margin-top:2px;"><?= number_format((int) ($kpi['belum_dicek'] ?? 0), 0, ',', '.') ?></div>
    <div style="font-size:0.74rem; color:var(--text-3); margin-top:2px;">Menunggu ceklist verifikator</div>
  </a>

  <a href="<?= site_url('verifikasi-sp2d?status=berkas_diterima') ?>" class="card" style="margin-bottom:0; padding:14px 16px; text-decoration:none; color:inherit; border-left:4px solid #0284c7;">
    <div style="font-size:0.73rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">Dicetak &amp; Diterima</div>
    <div style="font-size:1.55rem; font-weight:800; color:#0284c7; margin-top:2px;"><?= number_format((int) ($kpi['berkas_diterima'] ?? 0), 0, ',', '.') ?></div>
    <div style="font-size:0.74rem; color:var(--text-3); margin-top:2px;"><?= number_format((int) ($kpi['sudah_dicetak'] ?? 0), 0, ',', '.') ?> daftar sudah dicetak</div>
  </a>

  <a href="<?= site_url('verifikasi-sp2d?status=revisi') ?>" class="card" style="margin-bottom:0; padding:14px 16px; text-decoration:none; color:inherit; border-left:4px solid var(--error);">
    <div style="font-size:0.73rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">Perlu Revisi / Selisih</div>
    <div style="font-size:1.55rem; font-weight:800; color:var(--error); margin-top:2px;"><?= number_format((int) ($kpi['revisi'] ?? 0), 0, ',', '.') ?></div>
    <div style="font-size:0.74rem; color:#dc2626; margin-top:2px;"><?= number_format((int) ($kpi['selisih_count'] ?? 0), 0, ',', '.') ?> selisih usulan vs sistem</div>
  </a>

  <a href="<?= site_url('verifikasi-sp2d?status=sesuai') ?>" class="card" style="margin-bottom:0; padding:14px 16px; text-decoration:none; color:inherit; border-left:4px solid var(--success);">
    <div style="font-size:0.73rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">Sesuai &amp; Layak SP2D</div>
    <div style="font-size:1.55rem; font-weight:800; color:var(--success); margin-top:2px;"><?= number_format((int) ($kpi['sesuai'] ?? 0), 0, ',', '.') ?></div>
    <div style="font-size:0.74rem; color:var(--text-3); margin-top:2px;">Siap terbit / proses SP2D</div>
  </a>

  <a href="<?= site_url('verifikasi-sp2d?status=sp2d_terbit') ?>" class="card" style="margin-bottom:0; padding:14px 16px; text-decoration:none; color:inherit; border-left:4px solid #4f46e5;">
    <div style="font-size:0.73rem; font-weight:700; color:var(--text-3); text-transform:uppercase;">SP2D Terbit</div>
    <div style="font-size:1.55rem; font-weight:800; color:#4f46e5; margin-top:2px;"><?= number_format((int) ($kpi['sp2d_terbit'] ?? 0), 0, ',', '.') ?></div>
    <div style="font-size:0.74rem; color:var(--text-3); margin-top:2px;">Selesai SP2D</div>
  </a>
</div>

<!-- Filter Pencarian & Monitoring -->
<div class="card">
  <form method="get" action="<?= site_url('verifikasi-sp2d') ?>" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:10px; align-items:end;">
    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label">Jenis Gaji</label>
      <select name="type" class="form-select">
        <option value="">Semua Jenis</option>
        <?php foreach ($typeLabels as $tKey => $tLbl): ?>
          <option value="<?= esc($tKey) ?>" <?= ($filterType ?? '') === $tKey ? 'selected' : '' ?>><?= esc($tLbl) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label">Bulan</label>
      <select name="month" class="form-select">
        <option value="">Semua Bulan</option>
        <?php for ($m = 1; $m <= 12; $m++): ?>
          <option value="<?= $m ?>" <?= (int) ($filterMonth ?? 0) === $m ? 'selected' : '' ?>><?= bulan_indo($m) ?></option>
        <?php endfor; ?>
      </select>
    </div>

    <?php if (! empty($canFilterSkpd)): ?>
    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label">SKPD / Unit Kerja</label>
      <select name="skpd_id" class="form-select">
        <option value="">Semua SKPD</option>
        <?php foreach ($skpdList as $s): ?>
          <option value="<?= (int) $s['id_skpd'] ?>" <?= (int) ($filterSkpd ?? 0) === (int) $s['id_skpd'] ? 'selected' : '' ?>>
            <?= esc($s['label_hirarki'] ?? $s['nama_skpd']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label">Status Verifikasi</label>
      <select name="status" class="form-select">
        <option value="">Semua Status</option>
        <?php foreach ($statusMeta as $sKey => $sInfo): ?>
          <option value="<?= esc($sKey) ?>" <?= ($filterStatus ?? '') === $sKey ? 'selected' : '' ?>><?= esc($sInfo['label']) ?></option>
        <?php endforeach; ?>
        <option value="dicetak" <?= ($filterStatus ?? '') === 'dicetak' ? 'selected' : '' ?>>Sudah Dicetak (Daftar Gaji)</option>
        <option value="selisih" <?= ($filterStatus ?? '') === 'selisih' ? 'selected' : '' ?>>Ada Selisih Usulan vs Sistem</option>
      </select>
    </div>

    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label">Cari SKPD / Sub-Keg / SP2D</label>
      <input type="text" name="q" value="<?= esc($search ?? '') ?>" class="form-control" placeholder="Ketik kata kunci...">
    </div>

    <div style="display:flex; gap:6px;">
      <button type="submit" class="btn btn-primary" style="flex:1;"><i class="bi bi-funnel"></i> Filter</button>
      <a href="<?= site_url('verifikasi-sp2d') ?>" class="btn btn-secondary" title="Reset Filter"><i class="bi bi-arrow-clockwise"></i></a>
    </div>
  </form>
</div>

<!-- Tabel Antrean & Monitoring Verifikasi SP2D -->
<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
    <h3 style="font-size:1rem; font-weight:700; margin:0;">
      Daftar Monitoring Berkas Usulan Gaji (<?= number_format(count($rows), 0, ',', '.') ?> usulan)
    </h3>
    <?php if (empty($canEditVerif)): ?>
      <span class="badge badge-info"><i class="bi bi-eye"></i> Mode Monitoring (Hanya Verifikator / Admin BPKAD yang dapat mengisi ceklist)</span>
    <?php endif; ?>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th style="width:40px;" class="text-center">No</th>
          <th>SKPD &amp; Sub-Kegiatan</th>
          <th>Jenis &amp; Periode</th>
          <th class="text-right">Data Sistem</th>
          <th class="text-right">Data Usulan &amp; Kecocokan</th>
          <th>Ceklist Berkas</th>
          <th>Status &amp; Info SP2D</th>
          <th class="text-center" style="width:185px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
          <tr>
            <td colspan="8" class="text-center" style="padding:28px; color:var(--text-3);">
              Belum ada usulan daftar gaji yang sesuai dengan filter pada TA <?= (int) $activeYear ?>.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($rows as $i => $r):
            $stInfo = $statusMeta[$r['status_verifikasi']] ?? $statusMeta['belum_dicek'];
            $sdBadge = ($r['sumber_dana'] === 'BLUD')
              ? '<span class="badge" style="background:#7c3aed15; color:#7c3aed; border:1px solid #7c3aed30; font-size:0.62rem;">BLUD</span>'
              : '<span class="badge" style="background:#2563eb12; color:#2563eb; border:1px solid #2563eb25; font-size:0.62rem;">APBD</span>';
            $modalPayload = [
                'payment_type'        => $r['payment_type'],
                'payment_id'          => $r['payment_id'],
                'type_label'          => $r['type_label'],
                'nama_skpd'           => $r['nama_skpd'],
                'kode_sub_giat'       => $r['kode_sub_giat'],
                'nama_sub_giat'       => $r['nama_sub_giat'],
                'periode'             => ($r['month'] > 0 ? bulan_indo($r['month']) . ' ' : '') . $r['year'],
                'sys_employees'       => $r['sys_employees'],
                'sys_amount'          => $r['sys_amount'],
                'usulan_employees'    => $r['usulan_employees'],
                'usulan_amount'       => $r['usulan_amount'],
                'chk_daftar_dicetak'  => $r['chk_daftar_dicetak'],
                'chk_rekap_kwitansi'  => $r['chk_rekap_kwitansi'],
                'chk_sptjm'           => $r['chk_sptjm'],
                'chk_rekening_valid'  => $r['chk_rekening_valid'],
                'chk_sesuai_sistem'   => $r['chk_sesuai_sistem'],
                'chk_berkas_diterima' => $r['chk_berkas_diterima'],
                'status_verifikasi'   => $r['status_verifikasi'],
                'tgl_terima_berkas'   => $r['tgl_terima_berkas'],
                'no_spp'              => $r['no_spp'],
                'no_spm'              => $r['no_spm'],
                'no_sp2d'             => $r['no_sp2d'],
                'tgl_sp2d'            => $r['tgl_sp2d'],
                'catatan'             => $r['catatan'],
            ];
          ?>
          <tr>
            <td class="text-center"><?= $i + 1 ?></td>
            <td>
              <div style="font-weight:700; font-size:0.83rem;"><?= esc($r['nama_skpd']) ?> <?= $sdBadge ?></div>
              <div style="font-size:0.74rem; color:var(--text-3);">
                <code><?= esc($r['kode_sub_giat']) ?></code> — <?= esc($r['nama_sub_giat']) ?>
              </div>
            </td>
            <td>
              <div><span class="badge badge-info" style="font-size:0.7rem;"><?= esc($r['type_label']) ?></span></div>
              <div style="font-size:0.76rem; font-weight:600; margin-top:3px;">
                <?= $r['month'] > 0 ? esc(bulan_indo($r['month'])) . ' ' : '' ?><?= (int) $r['year'] ?>
              </div>
              <div style="font-size:0.71rem; color:var(--text-3);">Tgl: <?= $r['payment_date'] ? esc(tgl_indo($r['payment_date'])) : '-' ?></div>
            </td>
            <td class="text-right" style="white-space:nowrap;">
              <div style="font-weight:700;"><?= rupiah((float) $r['sys_amount']) ?></div>
              <div style="font-size:0.73rem; color:var(--text-3);"><?= number_format((int) $r['sys_employees'], 0, ',', '.') ?> pegawai</div>
            </td>
            <td class="text-right" style="white-space:nowrap;">
              <?php if ($r['usulan_employees'] !== null && $r['usulan_amount'] !== null): ?>
                <div style="font-weight:700; color:<?= $r['is_match_system'] ? 'var(--success)' : 'var(--error)' ?>;">
                  <?= rupiah((float) $r['usulan_amount']) ?>
                </div>
                <div style="font-size:0.73rem; color:var(--text-3);">
                  <?= number_format((int) $r['usulan_employees'], 0, ',', '.') ?> pegawai
                </div>
                <?php if ($r['is_match_system']): ?>
                  <span class="badge badge-success" style="font-size:0.66rem; margin-top:2px;"><i class="bi bi-check-circle-fill"></i> COCOK</span>
                <?php else: ?>
                  <span class="badge badge-danger" style="font-size:0.66rem; margin-top:2px;"><i class="bi bi-exclamation-octagon-fill"></i> SELISIH</span>
                <?php endif; ?>
              <?php else: ?>
                <span style="font-size:0.75rem; color:var(--text-3); font-style:italic;">Belum diinput</span>
              <?php endif; ?>
            </td>
            <td>
              <div style="display:flex; flex-direction:column; gap:3px; font-size:0.72rem;">
                <div>
                  <?php if ($r['chk_daftar_dicetak']): ?>
                    <span class="badge badge-success" style="font-size:0.66rem;"><i class="bi bi-printer-fill"></i> Sudah Dicetak</span>
                  <?php else: ?>
                    <span class="badge badge-secondary" style="font-size:0.66rem;">Belum Dicetak</span>
                  <?php endif; ?>
                  <?php if ($r['chk_berkas_diterima']): ?>
                    <span class="badge badge-info" style="font-size:0.66rem;"><i class="bi bi-inbox-fill"></i> Diterima</span>
                  <?php endif; ?>
                </div>
                <div style="color:var(--text-3);">
                  Kelengkapan: <strong><?= (int) $r['chk_done'] ?>/6</strong>
                  <?= $r['tgl_terima_berkas'] ? ' · Tgl ' . esc(tgl_indo($r['tgl_terima_berkas'])) : '' ?>
                </div>
              </div>
            </td>
            <td>
              <div>
                <span class="badge <?= esc($stInfo['badge']) ?>" style="font-size:0.7rem;">
                  <i class="bi <?= esc($stInfo['icon']) ?>"></i> <?= esc($stInfo['label']) ?>
                </span>
              </div>
              <?php if ($r['no_sp2d'] !== ''): ?>
                <div style="font-size:0.71rem; color:var(--text); margin-top:3px; font-weight:600;">
                  SP2D: <code><?= esc($r['no_sp2d']) ?></code>
                </div>
              <?php endif; ?>
              <?php if ($r['verified_by_name'] !== ''): ?>
                <div style="font-size:0.69rem; color:var(--text-3); margin-top:2px;">
                  Oleh: <?= esc($r['verified_by_name']) ?>
                </div>
              <?php endif; ?>
              <?php if ($r['catatan'] !== ''): ?>
                <div style="font-size:0.71rem; color:var(--text-2); margin-top:2px; max-width:220px;" title="<?= esc($r['catatan']) ?>">
                  <em>"<?= esc(mb_strimwidth($r['catatan'], 0, 55, '...')) ?>"</em>
                </div>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <div style="display:inline-flex; gap:4px; flex-wrap:wrap; justify-content:center;">
                <?php if (! empty($canEditVerif)): ?>
                  <button type="button" class="btn btn-sm btn-primary" onclick='openVerifikasiModal(<?= json_encode($modalPayload, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                    <i class="bi bi-clipboard2-check"></i> Ceklist
                  </button>
                <?php endif; ?>
                <a href="<?= esc($r['detail_url']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Lihat Detail Gaji">
                  <i class="bi bi-eye"></i>
                </a>
                <a href="<?= esc($r['print_daftar_url']) ?>" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Daftar Gaji">
                  <i class="bi bi-printer"></i>
                </a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if (! empty($canEditVerif)): ?>
<!-- Modal Ceklist & Verifikasi Berkas SP2D -->
<div class="modal-backdrop" id="verifikasiModal">
  <div class="modal-box" style="max-width:740px;">
    <form action="<?= site_url('verifikasi-sp2d/save') ?>" method="post" id="verifForm">
      <?= csrf_field() ?>
      <input type="hidden" name="payment_type" id="vm_type">
      <input type="hidden" name="payment_id" id="vm_pid">

      <div class="modal-header">
        <span style="display:flex; align-items:center; gap:8px; font-weight:700;">
          <i class="bi bi-clipboard2-check-fill" style="color:var(--accent);"></i>
          Verifikasi &amp; Ceklist Berkas Usulan SP2D
        </span>
        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('verifikasiModal').classList.remove('show')">✕</button>
      </div>

      <div class="modal-body" style="max-height:74vh; overflow-y:auto;">
        <!-- Header Info Usulan -->
        <div style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:10px 14px; margin-bottom:14px;">
          <div style="font-weight:700; font-size:0.9rem;" id="vm_skpd"></div>
          <div style="font-size:0.78rem; color:var(--text-3); margin-top:2px;" id="vm_meta"></div>
        </div>

        <!-- Pencocokan Data Usulan vs Sistem -->
        <div style="border:1px solid var(--border); border-radius:var(--radius-sm); padding:12px 14px; margin-bottom:14px;">
          <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
            <strong style="font-size:0.86rem;"><i class="bi bi-arrow-left-right" style="color:var(--accent);"></i> Pencocokan Data Daftar Gaji yang Diusulkan vs Sistem</strong>
            <button type="button" class="btn btn-sm btn-secondary" id="vmBtnMatchSys">
              <i class="bi bi-magic"></i> Samakan dgn Data Sistem
            </button>
          </div>

          <div class="grid-2" style="gap:12px;">
            <div style="background:var(--accent-soft); border:1px solid rgba(105,108,255,0.22); border-radius:var(--radius-sm); padding:10px 12px;">
              <div style="font-size:0.72rem; font-weight:700; color:var(--accent); text-transform:uppercase;">Tercatat di Sistem</div>
              <div style="margin-top:4px; font-size:0.84rem;">Jumlah Pegawai: <strong id="vm_sys_emp_lbl">0</strong> org</div>
              <div style="font-size:0.95rem; font-weight:800; color:var(--accent);" id="vm_sys_amt_lbl">Rp 0</div>
            </div>

            <div style="display:grid; gap:8px;">
              <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" style="font-size:0.76rem;">Jumlah Pegawai Diusulkan (Berkas Fisik)</label>
                <input type="number" name="usulan_employees" id="vm_usulan_emp" class="form-control" min="0" placeholder="Contoh: 120">
              </div>
              <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" style="font-size:0.76rem;">Total Nilai Bersih Diusulkan (Rp)</label>
                <input type="text" inputmode="numeric" name="usulan_amount" id="vm_usulan_amt" class="form-control rupiah-input" placeholder="Nominal pada berkas usulan">
              </div>
            </div>
          </div>

          <div id="vm_match_indicator" style="margin-top:10px; padding:8px 12px; border-radius:var(--radius-sm); font-size:0.79rem; font-weight:700; display:none;"></div>
        </div>

        <!-- 6 Ceklist Kelengkapan Berkas -->
        <div style="border:1px solid var(--border); border-radius:var(--radius-sm); padding:12px 14px; margin-bottom:14px;">
          <strong style="font-size:0.86rem; display:block; margin-bottom:8px;"><i class="bi bi-check2-square" style="color:var(--success);"></i> Ceklist Kelengkapan &amp; Status Berkas</strong>
          <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:8px; font-size:0.81rem;">
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="checkbox" name="chk_daftar_dicetak" id="vm_chk_dicetak" value="1">
              <span>Daftar gaji sudah dicetak oleh SKPD</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="checkbox" name="chk_berkas_diterima" id="vm_chk_diterima" value="1">
              <span>Berkas fisik sudah diterima Verifikator</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="checkbox" name="chk_rekap_kwitansi" id="vm_chk_rekap" value="1">
              <span>Rekap (Kulit Gaji) &amp; Kuitansi lengkap</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="checkbox" name="chk_sptjm" id="vm_chk_sptjm" value="1">
              <span>SPTJM bertandatangan lengkap</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="checkbox" name="chk_rekening_valid" id="vm_chk_rekening" value="1">
              <span>Rekening Bank Kalsel &amp; data pegawai valid</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
              <input type="checkbox" name="chk_sesuai_sistem" id="vm_chk_sesuai" value="1">
              <span>Jumlah &amp; nominal usulan sama dengan sistem</span>
            </label>
          </div>
        </div>

        <!-- Status & Catatan Verifikasi -->
        <div class="grid-2" style="gap:10px; margin-bottom:10px;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Status Verifikasi Berkas <span style="color:var(--error);">*</span></label>
            <select name="status_verifikasi" id="vm_status" class="form-select" required>
              <?php foreach ($statusMeta as $sKey => $sInfo): ?>
                <option value="<?= esc($sKey) ?>"><?= esc($sInfo['label']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Tanggal Terima Berkas Fisik</label>
            <input type="date" name="tgl_terima_berkas" id="vm_tgl_terima" class="form-control">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Catatan Verifikator</label>
          <textarea name="catatan" id="vm_catatan" class="form-control" rows="2" placeholder="Catatan hasil pemeriksaan atau kekurangan berkas (opsional)..."></textarea>
        </div>

        <!-- Opsional SP2D (dapat diisi belakangan) -->
        <div style="background:var(--field); border:1px dashed var(--border); border-radius:var(--radius-sm); padding:12px 14px;">
          <div style="font-size:0.81rem; font-weight:700; margin-bottom:8px; color:var(--text-2);">
            <i class="bi bi-bank"></i> Info SPP / SPM / SP2D <span style="font-weight:500; color:var(--text-3);">(Opsional — boleh dikosongkan dan diisi belakangan saat terbit)</span>
          </div>
          <div class="grid-4" style="gap:8px;">
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" style="font-size:0.74rem;">No. SPP</label>
              <input type="text" name="no_spp" id="vm_no_spp" class="form-control" placeholder="Opsional">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" style="font-size:0.74rem;">No. SPM</label>
              <input type="text" name="no_spm" id="vm_no_spm" class="form-control" placeholder="Opsional">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" style="font-size:0.74rem;">No. SP2D</label>
              <input type="text" name="no_sp2d" id="vm_no_sp2d" class="form-control" placeholder="Opsional">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" style="font-size:0.74rem;">Tanggal SP2D</label>
              <input type="date" name="tgl_sp2d" id="vm_tgl_sp2d" class="form-control">
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('verifikasiModal').classList.remove('show')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Hasil Ceklist</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  var curSysEmp = 0;
  var curSysAmt = 0;

  function fmtIDR(n) {
    return 'Rp ' + Math.round(n || 0).toLocaleString('id-ID');
  }

  function updateMatchIndicator() {
    var ind   = document.getElementById('vm_match_indicator');
    var empEl = document.getElementById('vm_usulan_emp');
    var amtEl = document.getElementById('vm_usulan_amt');
    if (!ind || !empEl || !amtEl) return;

    var rawEmp = (empEl.value || '').trim();
    var rawAmt = (amtEl.value || '').trim();
    if (rawEmp === '' || rawAmt === '') {
      ind.style.display = 'none';
      return;
    }

    var uEmp = parseInt(rawEmp, 10) || 0;
    var uAmt = window.parseAngkaId ? window.parseAngkaId(rawAmt) : (parseFloat(rawAmt.replace(/\./g, '').replace(',', '.')) || 0);
    var empDiff = uEmp - curSysEmp;
    var amtDiff = uAmt - curSysAmt;
    var ok = (empDiff === 0) && (Math.abs(amtDiff) < 1);

    ind.style.display = 'block';
    if (ok) {
      ind.style.background = '#dcfce7';
      ind.style.border = '1px solid #86efac';
      ind.style.color = '#166534';
      ind.innerHTML = '<i class="bi bi-check-circle-fill"></i> COCOK DENGAN SISTEM — Jumlah pegawai (' + curSysEmp + ') dan nilai bersih (' + fmtIDR(curSysAmt) + ') identik.';
    } else {
      ind.style.background = '#fef2f2';
      ind.style.border = '1px solid #fecaca';
      ind.style.color = '#991b1b';
      ind.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> TERDAPAT SELISIH — Pegawai: ' + (empDiff >= 0 ? '+' : '') + empDiff + ' org, Nominal: ' + (amtDiff >= 0 ? '+' : '-') + fmtIDR(Math.abs(amtDiff)) + '.';
    }
  }

  window.openVerifikasiModal = function (d) {
    curSysEmp = parseInt(d.sys_employees || 0, 10) || 0;
    curSysAmt = parseFloat(d.sys_amount || 0) || 0;

    document.getElementById('vm_type').value = d.payment_type || '';
    document.getElementById('vm_pid').value  = d.payment_id || '';
    document.getElementById('vm_skpd').textContent = d.nama_skpd || '';
    document.getElementById('vm_meta').textContent = (d.type_label || '') + ' · ' + (d.periode || '') + ' · ' + (d.kode_sub_giat || '') + ' ' + (d.nama_sub_giat || '');

    document.getElementById('vm_sys_emp_lbl').textContent = curSysEmp.toLocaleString('id-ID');
    document.getElementById('vm_sys_amt_lbl').textContent = fmtIDR(curSysAmt);

    var empInput = document.getElementById('vm_usulan_emp');
    var amtInput = document.getElementById('vm_usulan_amt');
    empInput.value = (d.usulan_employees !== null && d.usulan_employees !== undefined) ? d.usulan_employees : '';
    if (window.setRupiahValue) {
      if (d.usulan_amount !== null && d.usulan_amount !== undefined) {
        window.setRupiahValue(amtInput, Math.round(d.usulan_amount));
      } else {
        amtInput.value = '';
      }
    } else {
      amtInput.value = (d.usulan_amount !== null && d.usulan_amount !== undefined) ? Math.round(d.usulan_amount) : '';
    }

    document.getElementById('vm_chk_dicetak').checked  = !!parseInt(d.chk_daftar_dicetak || 0, 10);
    document.getElementById('vm_chk_rekap').checked    = !!parseInt(d.chk_rekap_kwitansi || 0, 10);
    document.getElementById('vm_chk_sptjm').checked    = !!parseInt(d.chk_sptjm || 0, 10);
    document.getElementById('vm_chk_rekening').checked = !!parseInt(d.chk_rekening_valid || 0, 10);
    document.getElementById('vm_chk_sesuai').checked   = !!parseInt(d.chk_sesuai_sistem || 0, 10);
    document.getElementById('vm_chk_diterima').checked = !!parseInt(d.chk_berkas_diterima || 0, 10);

    document.getElementById('vm_status').value     = d.status_verifikasi || 'belum_dicek';
    document.getElementById('vm_tgl_terima').value = d.tgl_terima_berkas || '';
    document.getElementById('vm_no_spp').value     = d.no_spp || '';
    document.getElementById('vm_no_spm').value     = d.no_spm || '';
    document.getElementById('vm_no_sp2d').value    = d.no_sp2d || '';
    document.getElementById('vm_tgl_sp2d').value   = d.tgl_sp2d || '';
    document.getElementById('vm_catatan').value    = d.catatan || '';

    updateMatchIndicator();
    document.getElementById('verifikasiModal').classList.add('show');
  };

  var empEl = document.getElementById('vm_usulan_emp');
  var amtEl = document.getElementById('vm_usulan_amt');
  var btnMatch = document.getElementById('vmBtnMatchSys');
  if (empEl) empEl.addEventListener('input', updateMatchIndicator);
  if (amtEl) amtEl.addEventListener('input', updateMatchIndicator);
  if (btnMatch) {
    btnMatch.addEventListener('click', function () {
      if (empEl) empEl.value = curSysEmp;
      if (amtEl) {
        if (window.setRupiahValue) {
          window.setRupiahValue(amtEl, Math.round(curSysAmt));
        } else {
          amtEl.value = Math.round(curSysAmt);
        }
      }
      var chkSesuai = document.getElementById('vm_chk_sesuai');
      if (chkSesuai) chkSesuai.checked = true;
      updateMatchIndicator();
    });
  }
})();
</script>
<?= $this->endSection() ?>
