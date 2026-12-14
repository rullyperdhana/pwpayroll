<?php
  [$kop1, $kop2, $kop3] = parse_kop($reportSetting['kop_surat'] ?? null, $skpdLabel ?? 'PEMERINTAH PROVINSI KALIMANTAN SELATAN');
  $namaKepala = ! empty($reportSetting['nama_kepala']) ? $reportSetting['nama_kepala'] : 'Kepala SKPD';
  $nipKepala  = ! empty($reportSetting['nip_kepala']) ? $reportSetting['nip_kepala'] : '-';
  $jabKepala  = ! empty($reportSetting['jabatan_kepala']) ? $reportSetting['jabatan_kepala'] : 'Kepala SKPD / Pengguna Anggaran';
  $namaBend   = ! empty($reportSetting['nama_bendahara']) ? $reportSetting['nama_bendahara'] : 'Operator / Bendahara Pengeluaran';
  $nipBend    = ! empty($reportSetting['nip_bendahara']) ? $reportSetting['nip_bendahara'] : '-';
  $jabBend    = ! empty($reportSetting['jabatan_bendahara']) ? $reportSetting['jabatan_bendahara'] : 'Bendahara Pengeluaran / Pengadministrasi';

  $normalizedRows = [];
  foreach ($rows ?? [] as $r) {
      $uVal = trim((string) ($r['upt'] ?? ''));
      if ($uVal === '') {
          $satkerVal = trim((string) ($r['satker'] ?? ''));
          if ($satkerVal !== '' && $satkerVal !== '-') {
              $r['upt'] = $satkerVal;
          }
      }
      $normalizedRows[] = $r;
  }

  $printPrep   = prepare_print_daftar_groups($normalizedRows);
  $printGroups = $printPrep['groups'];

  $preserveParams = array_filter([
      'q'            => $search ?? '',
      'skpd_id'      => $_GET['skpd_id'] ?? '',
      'scope'        => $_GET['scope'] ?? '',
      'status_aktif' => $filterStatus ?? '',
      'status_nik'   => $filterStatusNik ?? '',
  ], static fn ($v) => $v !== '' && $v !== null);

  $filterTags = [];
  if (! empty($filterStatus)) {
      $filterTags[] = 'Status: ' . ($filterStatus === 'nonaktif_all' ? 'Non-Aktif / Mutasi / BUP' : $filterStatus);
  }
  if ($printPrep['filter_sd'] !== '') {
      $filterTags[] = 'Sumber Dana: ' . $printPrep['filter_sd'];
  } elseif (! empty($filterSumberDana)) {
      $filterTags[] = 'Sumber Dana: ' . $filterSumberDana;
  }
  if (! empty($filterStatusNik)) {
      $filterTags[] = 'NIK: ' . ($filterStatusNik === 'kosong' ? 'Belum Ada NIK' : 'Sudah Ada NIK');
  }
  if ($printPrep['filter_jabatan'] !== '') {
      $filterTags[] = 'Jabatan: ' . $printPrep['filter_jabatan'];
  }
  if (! empty($search)) {
      $filterTags[] = 'Kata Kunci: "' . $search . '"';
  }
  $filterInfo = ! empty($filterTags) ? implode(' · ', $filterTags) : 'Semua Pegawai Sesuai Kewenangan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Nominatif Data Pegawai PPPK-PW - Pemprov Kalsel</title>
  <style>
    @page { size: A4 landscape; margin: 10mm 10mm; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 8pt; color: #000; margin: 0; padding: 14px; line-height: 1.3; }
    .print-bar { background: #EEF2FF; border: 1px solid #C7D2FE; padding: 10px 16px; margin-bottom: 14px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
    .print-btn { background: #1E3A8A; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 13px; }
    .close-btn { background: #fff; color: #374151; border: 1px solid #D1D5DB; padding: 8px 14px; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 13px; }
    .paper-badge { font-size: 11px; background: #fff; color: #374151; padding: 3px 8px; border-radius: 4px; border: 1px solid #D1D5DB; font-weight: 600; margin-left: 6px; }
    .upt-page-section {
      margin-top: 28px;
      padding-top: 20px;
      border-top: 2px dashed #CBD5E1;
    }
    @media print {
      body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; padding: 0; }
      .print-bar { display: none !important; }
      .upt-page-section {
        page-break-before: always;
        margin-top: 0 !important;
        padding-top: 0 !important;
        border-top: none !important;
      }
    }
    .doc-title { text-align: center; font-weight: bold; font-size: 11pt; margin: 8px 0 2px; text-transform: uppercase; line-height: 1.3; }
    .doc-sub { text-align: center; font-size: 8.5pt; font-weight: bold; margin-bottom: 10px; color: #374151; }
    .meta-bar { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 7.8pt; margin-bottom: 8px; border: 1px solid #CBD5E1; background: #F8FAFC; padding: 5px 10px; border-radius: 4px; }

    table.data-grid { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 7.4pt; }
    table.data-grid thead { display: table-header-group; }
    table.data-grid tr { page-break-inside: avoid; }
    table.data-grid th, table.data-grid td { border: 1px solid #000; padding: 4px 5px; vertical-align: top; }
    table.data-grid th { background: #E2E8F0; font-weight: bold; text-align: center; vertical-align: middle; }
    table.data-grid tfoot td { background: #F1F5F9; font-weight: bold; }
    .num { text-align: right; white-space: nowrap; }
    .ctr { text-align: center; }
    .sub { font-size: 6.8pt; color: #374151; }

    .sign-grid { width: 100%; margin-top: 16px; border-collapse: collapse; font-size: 8pt; page-break-inside: avoid; }
    .sign-grid td { width: 50%; text-align: center; vertical-align: top; padding: 4px 18px; }
    .sign-space { height: 50px; }
  </style>
</head>
<body>
  <div class="print-bar">
    <div>
      <strong>Pratinjau Cetak Daftar Data Pegawai PPPK-PW</strong> — <?= esc($skpdLabel) ?>
      <span class="paper-badge"><?= number_format((int) $printPrep['total_filtered'], 0, ',', '.') ?> Pegawai</span>
      <span class="paper-badge">Kertas: A4 (Landscape)</span>
    </div>
    <div style="display:flex; gap:8px;">
      <button type="button" class="close-btn" onclick="window.close()">Tutup</button>
      <button type="button" class="print-btn" onclick="window.print()">Cetak / Simpan PDF (A4)</button>
    </div>
    <?= render_print_daftar_filter_bar($printPrep, $preserveParams) ?>
  </div>

  <?php if (empty($printGroups)): ?>
    <div style="padding:36px; text-align:center; border:1px dashed #CBD5E1; border-radius:8px; color:#64748B;">
      Tidak ada data pegawai yang sesuai dengan filter cetak yang dipilih.
    </div>
  <?php else: ?>
    <?php foreach ($printGroups as $gIdx => $grp):
      $grpRows  = $grp['rows'];
      $grpGapok = 0.0;
      $grpPot   = 0.0;
      $grpNetto = 0.0;
    ?>
      <div class="<?= $gIdx > 0 ? 'upt-page-section' : '' ?>">
        <?= render_report_kop($kop1, $kop2, $kop3, $reportSetting ?? null) ?>

        <div class="doc-title">
          DAFTAR NOMINATIF DATA PEGAWAI PPPK PARUH WAKTU<br>
          <?= esc(strtoupper((string) ($skpdLabel ?? 'PEMERINTAH PROVINSI KALIMANTAN SELATAN'))) ?>
        </div>
        <div class="doc-sub">
          TAHUN ANGGARAN <?= (int) ($activeYear ?? date('Y')) ?> · DICETAK TANGGAL <?= strtoupper(tgl_indo(date('Y-m-d'))) ?>
        </div>

        <div class="meta-bar">
          <div>
            <?php if ($printPrep['mode'] === 'per_upt' || $printPrep['filter_upt'] !== '' || $printPrep['filter_jabatan'] !== ''): ?>
              <strong>Unit / UPTD:</strong> <?= esc($grp['label']) ?> &middot;
            <?php endif; ?>
            <strong>Filter:</strong> <?= esc($filterInfo) ?>
          </div>
          <div><strong>Total Data:</strong> <?= number_format(count($grpRows), 0, ',', '.') ?> Pegawai</div>
        </div>

        <table class="data-grid">
          <thead>
            <tr>
              <th style="width:26px;">No</th>
              <th style="width:17%;">Nama Pegawai / NIP / NIK</th>
              <th style="width:18%;">SKPD / Unit Kerja</th>
              <th style="width:16%;">Jabatan / Gol / PTKP</th>
              <th style="width:10%;">Sumber Dana &amp; Status</th>
              <th style="width:13%;">Rekening Bank</th>
              <th style="width:8.5%;">Gaji Pokok</th>
              <th style="width:9%;">Potongan</th>
              <th style="width:8.5%;">Gaji Bersih</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($grpRows as $idx => $p):
              $gp      = (float) ($p['gapok'] ?? 0);
              $tj      = (float) ($p['tunjangan'] ?? 0);
              $pjk     = (float) ($p['pajak'] ?? 0);
              $iwp     = (float) ($p['iwp'] ?? 0);
              $potLain = (float) ($p['potongan'] ?? 0);
              $pot     = $pjk + $iwp + $potLain;
              $net     = ($gp + $tj) - $pot;

              $grpGapok += $gp;
              $grpPot   += $pot;
              $grpNetto += $net;

              $nikVal  = trim((string) ($p['nik'] ?? ''));
              $unitSub = trim((string) ($p['upt'] ?: ($p['satker'] ?? '')));
            ?>
            <tr>
              <td class="ctr"><?= $idx + 1 ?></td>
              <td>
                <div style="font-weight:bold;"><?= esc($p['nama']) ?></div>
                <div class="sub">NIP: <?= esc($p['nip']) ?></div>
                <div class="sub">NIK: <?= ($nikVal !== '' && $nikVal !== '-') ? esc($nikVal) : 'Belum diisi' ?></div>
              </td>
              <td>
                <div style="font-weight:bold;"><?= esc($p['nama_skpd'] ?: ($p['skpd'] ?? '-')) ?></div>
                <?php if ($unitSub !== ''): ?>
                  <div class="sub"><?= esc($unitSub) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <div><?= esc($p['jabatan'] ?: '-') ?></div>
                <div class="sub">
                  <?= ! empty($p['golru']) ? 'Gol. ' . esc($p['golru']) . ' · ' : '' ?>PTKP: <?= esc($p['status_ptkp'] ?? 'TK/0') ?>
                </div>
              </td>
              <td class="ctr">
                <div style="font-weight:bold;"><?= esc($p['sumber_dana'] ?? 'APBD') ?></div>
                <div class="sub"><?= esc($p['status_aktif'] ?? 'Aktif') ?></div>
              </td>
              <td>
                <?php if (! empty($p['no_rekening'])): ?>
                  <div style="font-weight:bold;"><?= esc($p['nama_bank'] ?: 'BANK KALSEL') ?></div>
                  <div class="sub"><?= esc($p['no_rekening']) ?></div>
                <?php else: ?>
                  <span class="sub">-</span>
                <?php endif; ?>
              </td>
              <td class="num"><?= rupiah($gp) ?></td>
              <td class="num">
                <div><?= rupiah($pot) ?></div>
                <div class="sub">PPh: <?= number_format($pjk, 0, ',', '.') ?> | IWP: <?= number_format($iwp, 0, ',', '.') ?></div>
              </td>
              <td class="num" style="font-weight:bold;"><?= rupiah($net) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="6" class="num">TOTAL <?= esc(strtoupper((string) $grp['label'])) ?> (<?= number_format(count($grpRows), 0, ',', '.') ?> PEGAWAI)</td>
              <td class="num"><?= rupiah($grpGapok) ?></td>
              <td class="num"><?= rupiah($grpPot) ?></td>
              <td class="num"><?= rupiah($grpNetto) ?></td>
            </tr>
          </tfoot>
        </table>

        <table class="sign-grid">
          <tr>
            <td>
              <div>Mengetahui,</div>
              <div><?= esc($jabKepala) ?></div>
              <div class="sign-space"></div>
              <div style="font-weight:bold; text-decoration:underline;"><?= esc($namaKepala) ?></div>
              <div>NIP. <?= esc($nipKepala) ?></div>
            </td>
            <td>
              <div>Banjarbaru, <?= tgl_indo(date('Y-m-d')) ?></div>
              <div><?= esc($jabBend) ?></div>
              <div class="sign-space"></div>
              <div style="font-weight:bold; text-decoration:underline;"><?= esc($namaBend) ?></div>
              <div>NIP. <?= esc($nipBend) ?></div>
            </td>
          </tr>
        </table>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</body>
</html>
