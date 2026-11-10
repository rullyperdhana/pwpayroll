<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header" style="margin-bottom:20px;">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px;">
    <div>
      <h1 class="page-title" style="margin:0; font-size:1.45rem; font-weight:800; display:flex; align-items:center; gap:10px;">
        <i class="bi bi-shield-check" style="color:var(--primary);"></i> Laporan &amp; Rekonsiliasi IWP BPJS Kesehatan
      </h1>
      <p class="text-muted" style="margin:4px 0 0; font-size:0.85rem;">
        Menu khusus Admin BPKAD &amp; Kasda untuk rekonsiliasi iuran jaminan kesehatan (IWP 1% pegawai + kontribusi 4% Pemprov Kalsel = total 5% BPJS Kesehatan) per SKPD dan per jabatan.
      </p>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <a href="<?= site_url('rekon-iwp/print?' . http_build_query($filter)) ?>" target="_blank" class="btn btn-secondary">
        <i class="bi bi-printer"></i> Cetak Rekon (A4 Landscape)
      </a>
      <div class="btn-group" style="display:inline-flex;">
        <a href="<?= site_url('rekon-iwp/export?' . http_build_query(array_merge($filter, ['export_mode' => 'skpd']))) ?>" class="btn btn-primary">
          <i class="bi bi-file-earmark-excel"></i> Ekspor CSV (per SKPD)
        </a>
        <a href="<?= site_url('rekon-iwp/export?' . http_build_query(array_merge($filter, ['export_mode' => 'jabatan']))) ?>" class="btn btn-outline-primary" style="background:var(--field); border-color:var(--border);">
          <i class="bi bi-diagram-3"></i> CSV (per Jabatan)
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Alert Regulasi Perpres -->
<div class="alert alert-info" style="margin-bottom:20px; font-size:0.83rem; background:rgba(79, 70, 229, 0.06); border:1px solid rgba(79, 70, 229, 0.2); color:var(--text);">
  <i class="bi bi-info-circle-fill" style="color:var(--primary); font-size:1.1rem;"></i>
  <div>
    <strong>Dasar Hukum Iuran Jaminan Kesehatan Aparatur Sipil Negara &amp; PPPK Paruh Waktu:</strong>
    Berdasarkan Perpres No. 75 Tahun 2019 &amp; Perpres No. 64 Tahun 2020, total iuran BPJS Kesehatan adalah <strong>5%</strong> (dengan batas maksimal upah Rp 12.000.000), terdiri dari <strong>1% dipotong dari penghasilan pegawai (IWP)</strong> dan <strong>4% ditanggung oleh Pemerintah Daerah / APBD</strong> sebagai pemberi kerja.
  </div>
</div>

<!-- Filter Card -->
<div class="card" style="margin-bottom:20px; padding:16px;">
  <form method="get" action="<?= site_url('rekon-iwp') ?>">
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:12px; align-items:flex-end;">
      <div class="form-group" style="margin:0;">
        <label class="form-label" style="font-size:0.8rem; font-weight:700;">Tahun Anggaran</label>
        <select name="year" class="form-control form-control-sm">
          <?php for ($y = 2028; $y >= 2026; $y--): ?>
            <option value="<?= $y ?>" <?= (int) $filter['year'] === $y ? 'selected' : '' ?>>TA <?= $y ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <div class="form-group" style="margin:0;">
        <label class="form-label" style="font-size:0.8rem; font-weight:700;">Bulan Pembayaran</label>
        <select name="month" class="form-control form-control-sm">
          <option value="0" <?= (int) $filter['month'] === 0 ? 'selected' : '' ?>>-- Semua Bulan (Tahunan) --</option>
          <?php for ($m = 1; $m <= 12; $m++): ?>
            <option value="<?= $m ?>" <?= (int) $filter['month'] === $m ? 'selected' : '' ?>><?= bulan_indo($m) ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <div class="form-group" style="margin:0;">
        <label class="form-label" style="font-size:0.8rem; font-weight:700;">SKPD / Unit Kerja</label>
        <select name="skpd_id" class="form-control form-control-sm">
          <option value="0">-- Semua SKPD Pemprov Kalsel --</option>
          <?php foreach ($skpdList as $s): ?>
            <option value="<?= $s['id_skpd'] ?>" <?= (int) $filter['skpd_id'] === (int) $s['id_skpd'] ? 'selected' : '' ?>>
              <?= esc($s['nama_skpd']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group" style="margin:0;">
        <label class="form-label" style="font-size:0.8rem; font-weight:700;">Status SP2D</label>
        <select name="status" class="form-control form-control-sm">
          <option value="all" <?= $filter['status'] === 'all' ? 'selected' : '' ?>>Semua Status</option>
          <option value="sp2d" <?= $filter['status'] === 'sp2d' ? 'selected' : '' ?>>Hanya SP2D Cair</option>
          <option value="verified" <?= $filter['status'] === 'verified' ? 'selected' : '' ?>>Terverifikasi SKPD</option>
          <option value="draft" <?= $filter['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
        </select>
      </div>

      <div class="form-group" style="margin:0;">
        <label class="form-label" style="font-size:0.8rem; font-weight:700;">Sumber Dana</label>
        <select name="sumber_dana" class="form-control form-control-sm" style="font-weight:700;">
          <option value="all" <?= ($filter['sumber_dana'] ?? 'all') === 'all' ? 'selected' : '' ?>>-- Semua (APBD &amp; BLUD) --</option>
          <option value="APBD" <?= ($filter['sumber_dana'] ?? '') === 'APBD' ? 'selected' : '' ?>>APBD (Kasda)</option>
          <option value="BLUD" <?= ($filter['sumber_dana'] ?? '') === 'BLUD' ? 'selected' : '' ?>>BLUD (RSUD)</option>
        </select>
      </div>

      <div style="display:flex; gap:6px;">
        <button type="submit" class="btn btn-sm btn-primary" style="flex:1;">
          <i class="bi bi-funnel"></i> Filter
        </button>
        <a href="<?= site_url('rekon-iwp') ?>" class="btn btn-sm btn-secondary" title="Reset Filter">
          <i class="bi bi-arrow-clockwise"></i>
        </a>
      </div>
    </div>
  </form>
</div>

<!-- KPI Summary Cards -->
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(215px, 1fr)); gap:14px; margin-bottom:24px;">
  <div class="card" style="padding:16px; border-left:4px solid #6366F1; min-width:0; overflow:hidden;">
    <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-3); font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Total Jiwa Pegawai</div>
    <div style="font-size:1.35rem; font-weight:800; color:var(--text); margin-top:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
      <?= number_format($summary['total_jiwa'], 0, ',', '.') ?> <span style="font-size:0.85rem; font-weight:500; color:var(--text-3);">Orang</span>
    </div>
    <div class="kpi-sub-ellipsis" title="Dari <?= $summary['total_skpd'] ?> SKPD / <?= $summary['total_jabatan'] ?> Jabatan">Dari <?= $summary['total_skpd'] ?> SKPD / <?= $summary['total_jabatan'] ?> Jabatan</div>
  </div>

  <div class="card" style="padding:16px; border-left:4px solid #0EA5E9; min-width:0; overflow:hidden;">
    <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-3); font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Dasar Pengenaan Iuran (Bruto)</div>
    <div class="kpi-nominal" style="color:#0EA5E9; margin-top:4px;" title="<?= rupiah($summary['total_bruto']) ?>">
      <?= rupiah($summary['total_bruto']) ?>
    </div>
    <div class="kpi-sub-ellipsis" title="Akumulasi penghasilan kotor pegawai">Akumulasi penghasilan kotor pegawai</div>
  </div>

  <div class="card" style="padding:16px; border-left:4px solid #EF4444; min-width:0; overflow:hidden;">
    <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-3); font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">IWP 1% (Kewajiban Pegawai)</div>
    <div class="kpi-nominal" style="color:#EF4444; margin-top:4px;" title="<?= rupiah($summary['total_iwp_peg']) ?>">
      <?= rupiah($summary['total_iwp_peg']) ?>
    </div>
    <div class="kpi-sub-ellipsis" title="Dipotong langsung dari daftar gaji">Dipotong langsung dari daftar gaji</div>
  </div>

  <div class="card" style="padding:16px; border-left:4px solid #2563EB; min-width:0; overflow:hidden;">
    <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-3); font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Iuran 4% (Beban Pemda / APBD)</div>
    <div class="kpi-nominal" style="color:#2563EB; margin-top:4px;" title="<?= rupiah($summary['total_iwp_pemda']) ?>">
      <?= rupiah($summary['total_iwp_pemda']) ?>
    </div>
    <div class="kpi-sub-ellipsis" title="Beban kewajiban pemberi kerja APBD">Beban kewajiban pemberi kerja APBD</div>
  </div>

  <div class="card" style="padding:16px; border-left:4px solid #10B981; background:linear-gradient(180deg, rgba(16, 185, 129, 0.05) 0%, transparent 100%); min-width:0; overflow:hidden;">
    <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-3); font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Total Iuran 5% (Setor BPJS)</div>
    <div class="kpi-nominal" style="color:#059669; margin-top:4px;" title="<?= rupiah($summary['grand_total_5']) ?>">
      <?= rupiah($summary['grand_total_5']) ?>
    </div>
    <div class="kpi-sub-ellipsis" title="Total setoran kasda ke BPJS Kesehatan">Total setoran kasda ke BPJS</div>
  </div>
</div>

<!-- Card Tab Switcher -->
<div class="card" style="margin-bottom:20px;">
  <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border); padding:10px 18px; flex-wrap:wrap; gap:10px;">
    <div style="display:flex; gap:8px;">
      <button type="button" class="btn btn-sm btn-primary" id="btnTabSkpd" onclick="switchTab('skpd')">
        <i class="bi bi-buildings"></i> Rekon per SKPD (<?= count($rekapSkpd) ?>)
      </button>
      <button type="button" class="btn btn-sm btn-secondary" id="btnTabJabatan" onclick="switchTab('jabatan')">
        <i class="bi bi-diagram-3"></i> Rekon per Jabatan (<?= count($rekapJabatan) ?>)
      </button>
    </div>
    <div style="font-size:0.8rem; color:var(--text-3);">
      Periode: <strong>TA <?= $filter['year'] ?></strong> <?= $filter['month'] > 0 ? '— Bulan ' . bulan_indo($filter['month']) : '(Akumulasi Tahunan)' ?>
    </div>
  </div>

  <!-- TAB 1: REKAPITULASI PER SKPD -->
  <div id="tabContentSkpd" style="display:block; padding:0;">
    <div class="table-responsive">
      <table class="table" style="margin:0;">
        <thead>
          <tr>
            <th style="width:40px;">No</th>
            <th style="width:140px;">Kode SKPD</th>
            <th>Nama SKPD / Unit Kerja</th>
            <th class="text-center" style="width:80px;">Jiwa</th>
            <th class="text-right">Penghasilan Bruto</th>
            <th class="text-right" style="color:var(--error);">IWP 1% (Pegawai)</th>
            <th class="text-right" style="color:var(--primary);">Iuran 4% (Pemda)</th>
            <th class="text-right" style="color:var(--success);">Total 5% (BPJS)</th>
            <th class="text-center" style="width:110px;">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rekapSkpd)): ?>
            <tr>
              <td colspan="9" class="text-center py-4 text-muted">
                <i class="bi bi-inbox" style="font-size:2rem; display:block; margin-bottom:6px;"></i>
                Tidak ada data pembayaran yang sesuai dengan kriteria filter.
              </td>
            </tr>
          <?php else: ?>
            <?php
              $noS = 1;
              $totPegS = 0; $totBrutoS = 0; $totIwpPegS = 0; $totIwpPemS = 0; $totIuranS = 0;
              foreach ($rekapSkpd as $rs):
                $totPegS    += $rs['count'];
                $totBrutoS  += $rs['bruto'];
                $totIwpPegS += $rs['iwp_pegawai'];
                $totIwpPemS += $rs['iwp_pemda'];
                $totIuranS  += $rs['total_iuran'];
            ?>
            <tr>
              <td><?= $noS++ ?></td>
              <td><code><?= esc($rs['kode_skpd']) ?></code></td>
              <td>
                <strong><?= esc($rs['nama_skpd']) ?></strong>
                <?php if (($rs['sumber_dana'] ?? 'APBD') === 'BLUD'): ?>
                  <span class="badge" style="background:#7c3aed15; color:#7c3aed; border:1px solid #7c3aed30; font-size:0.63rem; margin-left:4px;">BLUD</span>
                <?php else: ?>
                  <span class="badge" style="background:#2563eb12; color:#2563eb; border:1px solid #2563eb25; font-size:0.63rem; margin-left:4px;">APBD</span>
                <?php endif; ?>
              </td>
              <td class="text-center"><span class="badge badge-info"><?= $rs['count'] ?> org</span></td>
              <td class="text-right"><?= rupiah($rs['bruto']) ?></td>
              <td class="text-right" style="font-weight:700; color:var(--error);"><?= rupiah($rs['iwp_pegawai']) ?></td>
              <td class="text-right" style="color:var(--primary);"><?= rupiah($rs['iwp_pemda']) ?></td>
              <td class="text-right" style="font-weight:800; color:var(--success);"><?= rupiah($rs['total_iuran']) ?></td>
              <td class="text-center">
                <span class="badge <?= str_contains(strtolower($rs['status_label']), 'sp2d') ? 'badge-success' : 'badge-warning' ?>" style="font-size:0.72rem;">
                  <?= esc($rs['status_label']) ?>
                </span>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
        <?php if (! empty($rekapSkpd)): ?>
        <tfoot>
          <tr style="background:var(--field); font-weight:800;">
            <td colspan="3" class="text-right">TOTAL KESELURUHAN SKPD</td>
            <td class="text-center"><span class="badge badge-success"><?= $totPegS ?> org</span></td>
            <td class="text-right"><?= rupiah($totBrutoS) ?></td>
            <td class="text-right" style="color:var(--error);"><?= rupiah($totIwpPegS) ?></td>
            <td class="text-right" style="color:var(--primary);"><?= rupiah($totIwpPemS) ?></td>
            <td class="text-right" style="color:var(--success);"><?= rupiah($totIuranS) ?></td>
            <td></td>
          </tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>
  </div>

  <!-- TAB 2: REKAPITULASI PER JABATAN -->
  <div id="tabContentJabatan" style="display:none; padding:0;">
    <div class="table-responsive">
      <table class="table" style="margin:0;">
        <thead>
          <tr>
            <th style="width:40px;">No</th>
            <th>Nama Jabatan Pegawai PPPK-PW</th>
            <th class="text-center" style="width:90px;">Pegawai</th>
            <th class="text-right">Penghasilan Bruto</th>
            <th class="text-right" style="color:var(--error);">IWP 1% (Pegawai)</th>
            <th class="text-right" style="color:var(--primary);">Iuran 4% (Pemda)</th>
            <th class="text-right" style="color:var(--success);">Total 5% (BPJS)</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rekapJabatan)): ?>
            <tr>
              <td colspan="7" class="text-center py-4 text-muted">
                Tidak ada data pembayaran per jabatan.
              </td>
            </tr>
          <?php else: ?>
            <?php
              $noJ = 1;
              $totPegJ = 0; $totBrutoJ = 0; $totIwpPegJ = 0; $totIwpPemJ = 0; $totIuranJ = 0;
              foreach ($rekapJabatan as $rj):
                $totPegJ    += $rj['count'];
                $totBrutoJ  += $rj['bruto'];
                $totIwpPegJ += $rj['iwp_pegawai'];
                $totIwpPemJ += $rj['iwp_pemda'];
                $totIuranJ  += $rj['total_iuran'];
            ?>
            <tr>
              <td><?= $noJ++ ?></td>
              <td><strong><?= esc($rj['jabatan']) ?></strong></td>
              <td class="text-center"><span class="badge badge-info"><?= $rj['count'] ?> org</span></td>
              <td class="text-right"><?= rupiah($rj['bruto']) ?></td>
              <td class="text-right" style="font-weight:700; color:var(--error);"><?= rupiah($rj['iwp_pegawai']) ?></td>
              <td class="text-right" style="color:var(--primary);"><?= rupiah($rj['iwp_pemda']) ?></td>
              <td class="text-right" style="font-weight:800; color:var(--success);"><?= rupiah($rj['total_iuran']) ?></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
        <?php if (! empty($rekapJabatan)): ?>
        <tfoot>
          <tr style="background:var(--field); font-weight:800;">
            <td colspan="2" class="text-right">TOTAL KESELURUHAN JABATAN</td>
            <td class="text-center"><span class="badge badge-success"><?= $totPegJ ?> org</span></td>
            <td class="text-right"><?= rupiah($totBrutoJ) ?></td>
            <td class="text-right" style="color:var(--error);"><?= rupiah($totIwpPegJ) ?></td>
            <td class="text-right" style="color:var(--primary);"><?= rupiah($totIwpPemJ) ?></td>
            <td class="text-right" style="color:var(--success);"><?= rupiah($totIuranJ) ?></td>
          </tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>
  </div>
</div>

<script>
  function switchTab(mode) {
    var tabSkpd = document.getElementById('tabContentSkpd');
    var tabJabatan = document.getElementById('tabContentJabatan');
    var btnSkpd = document.getElementById('btnTabSkpd');
    var btnJabatan = document.getElementById('btnTabJabatan');

    if (mode === 'jabatan') {
      tabSkpd.style.display = 'none';
      tabJabatan.style.display = 'block';
      btnSkpd.className = 'btn btn-sm btn-secondary';
      btnJabatan.className = 'btn btn-sm btn-primary';
    } else {
      tabSkpd.style.display = 'block';
      tabJabatan.style.display = 'none';
      btnSkpd.className = 'btn btn-sm btn-primary';
      btnJabatan.className = 'btn btn-sm btn-secondary';
    }
  }
</script>
<?= $this->endSection() ?>

