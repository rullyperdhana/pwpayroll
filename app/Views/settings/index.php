<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$curTab = $activeTab ?? 'policy';
?>

<style>
    .settings-tabs {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        border-bottom: 2px solid var(--border);
        margin-bottom: 22px;
        padding-bottom: 0;
    }

    .settings-tab-btn {
        appearance: none;
        background: transparent;
        border: none;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        padding: 11px 18px;
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--text-3);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border-radius: 8px 8px 0 0;
        transition: all 0.18s ease;
    }

    .settings-tab-btn:hover {
        color: var(--text);
        background: var(--field);
    }

    .settings-tab-btn.active {
        color: var(--accent);
        border-bottom-color: var(--accent);
        background: var(--accent-soft);
    }

    .settings-tab-pane {
        display: none;
        animation: fadeInTab 0.2s ease;
    }

    .settings-tab-pane.active {
        display: block;
    }

    @keyframes fadeInTab {
        from {
            opacity: 0;
            transform: translateY(4px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Styling Buku Manual & Dokumentasi In-App */
    .manual-layout {
        display: grid;
        grid-template-columns: 290px 1fr;
        gap: 20px;
        align-items: start;
    }

    @media (max-width: 992px) {
        .manual-layout {
            grid-template-columns: 1fr;
        }
    }

    .manual-toc-card {
        position: sticky;
        top: 84px;
        max-height: calc(100vh - 110px);
        overflow-y: auto;
        padding: 16px;
    }

    .manual-toc-link {
        display: block;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 0.78rem;
        color: var(--text-2);
        text-decoration: none;
        line-height: 1.35;
        transition: all 0.15s ease;
        border-left: 2px solid transparent;
    }

    .manual-toc-link:hover {
        background: var(--field);
        color: var(--accent);
        border-left-color: var(--accent);
    }

    .manual-toc-link.toc-lv2 {
        font-weight: 700;
        color: var(--text);
        margin-top: 6px;
        background: rgba(59, 130, 246, .04);
    }

    .manual-toc-link.toc-lv3 {
        padding-left: 20px;
        font-size: 0.75rem;
        color: var(--text-3);
    }

    .manual-reader-card {
        padding: 28px 34px;
        line-height: 1.7;
        font-size: 0.9rem;
        color: var(--text);
    }

    .manual-reader-card .md-h1 {
        font-size: 1.45rem;
        font-weight: 800;
        margin: 10px 0 14px;
        color: var(--text);
    }

    .manual-reader-card .md-h2 {
        font-size: 1.18rem;
        font-weight: 800;
        margin: 28px 0 12px;
        padding-bottom: 8px;
        border-bottom: 2px solid var(--border);
        color: var(--accent);
        scroll-margin-top: 90px;
    }

    .manual-reader-card .md-h3 {
        font-size: 1rem;
        font-weight: 700;
        margin: 20px 0 8px;
        color: var(--text);
        scroll-margin-top: 90px;
    }

    .manual-reader-card .md-h4 {
        font-size: 0.92rem;
        font-weight: 700;
        margin: 14px 0 6px;
        color: var(--text-2);
    }

    .manual-reader-card .md-p {
        margin: 0 0 12px;
        color: var(--text-2);
    }

    .manual-reader-card .md-list {
        margin: 0 0 14px 20px;
        padding: 0;
        color: var(--text-2);
    }

    .manual-reader-card .md-list li {
        margin-bottom: 5px;
    }

    .manual-reader-card .md-blockquote {
        margin: 14px 0;
        padding: 12px 16px;
        background: var(--accent-soft);
        border-left: 4px solid var(--accent);
        border-radius: 0 8px 8px 0;
        color: var(--text);
        font-size: 0.85rem;
    }

    .manual-reader-card .md-inline-code {
        background: var(--field);
        border: 1px solid var(--border);
        padding: 1px 6px;
        border-radius: 5px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.82em;
        color: var(--accent);
    }

    .manual-reader-card .md-code-wrapper,
    .manual-reader-card .md-diagram-box {
        margin: 14px 0;
        border: 1px solid var(--border);
        border-radius: 10px;
        overflow: hidden;
        background: #0f172a;
    }

    .manual-reader-card .md-diagram-header {
        background: rgba(59, 130, 246, .15);
        color: #93c5fd;
        padding: 7px 14px;
        font-size: 0.76rem;
        font-weight: 700;
        border-bottom: 1px solid rgba(255, 255, 255, .08);
    }

    .manual-reader-card .md-code {
        margin: 0;
        padding: 14px 16px;
        overflow-x: auto;
        color: #e2e8f0;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.78rem;
        line-height: 1.5;
    }

    .manual-reader-card .md-table-wrap {
        margin: 14px 0 18px;
        border: 1px solid var(--border);
        border-radius: 10px;
        overflow-x: auto;
    }

    .manual-reader-card .md-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.82rem;
    }

    .manual-reader-card .md-table th {
        background: var(--field);
        color: var(--text);
        font-weight: 700;
        padding: 10px 12px;
        border-bottom: 2px solid var(--border);
    }

    .manual-reader-card .md-table td {
        padding: 9px 12px;
        border-bottom: 1px solid var(--border);
        color: var(--text-2);
        vertical-align: top;
    }

    .manual-reader-card .md-hr {
        border: none;
        border-top: 1px solid var(--border);
        margin: 24px 0;
    }

    .doc-subtab-btn {
        padding: 8px 14px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--surface);
        color: var(--text-2);
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }

    .doc-subtab-btn.active {
        background: var(--accent);
        color: #fff;
        border-color: var(--accent);
    }

    mark.manual-hl {
        background: #fef08a;
        color: #1e293b;
        padding: 0 3px;
        border-radius: 3px;
    }
</style>

<div class="page-header">
    <div>
        <h1 class="page-title">Pengaturan Sistem, Pembaruan &amp; Buku Manual</h1>
        <p class="page-desc">Pusat kendali parameter penggajian, branding daerah, gateway WhatsApp, pembaruan aplikasi
            GitHub, backup database, dan buku manual SOP</p>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <button type="button" class="btn btn-secondary" onclick="switchSettingsTab('manual')">
            <i class="bi bi-book-half" style="color:var(--accent);"></i> Buka Buku Manual &amp; SOP
        </button>
        <?php if ($canAction('export', 'settings')): ?>
        <a href="<?= site_url('settings/backup-db') ?>" class="btn btn-success">
            <i class="bi bi-cloud-arrow-down-fill"></i> Download Full Backup (.sql)
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- NAVIGASI TAB KATEGORI PENGATURAN -->
<div class="settings-tabs" role="tablist">
    <button type="button" class="settings-tab-btn <?= $curTab === 'policy' ? 'active' : '' ?>"
        onclick="switchSettingsTab('policy')" id="btn-tab-policy">
        <i class="bi bi-sliders"></i>
        <span>1. Kebijakan &amp; Parameter Gaji</span>
    </button>

    <button type="button" class="settings-tab-btn <?= $curTab === 'branding' ? 'active' : '' ?>"
        onclick="switchSettingsTab('branding')" id="btn-tab-branding">
        <i class="bi bi-image"></i>
        <span>2. Branding &amp; Logo Daerah</span>
    </button>

    <button type="button" class="settings-tab-btn <?= $curTab === 'whatsapp' ? 'active' : '' ?>"
        onclick="switchSettingsTab('whatsapp')" id="btn-tab-whatsapp">
        <i class="bi bi-whatsapp" style="color:#10b981;"></i>
        <span>3. WhatsApp Gateway</span>
    </button>

    <?php if (!empty($isSuper)): ?>
        <button type="button" class="settings-tab-btn <?= $curTab === 'update' ? 'active' : '' ?>"
            onclick="switchSettingsTab('update')" id="btn-tab-update">
            <i class="bi bi-cloud-arrow-down-fill" style="color:#3B82F6;"></i>
            <span>4. Pembaruan Sistem (GitHub)</span>
            <?php if (!empty($isUpToDate)): ?>
                <span class="badge badge-success" style="font-size:0.65rem; padding:2px 6px;">Terbaru</span>
            <?php else: ?>
                <span class="badge badge-warning" style="font-size:0.65rem; padding:2px 6px;">Update</span>
            <?php endif; ?>
        </button>
    <?php endif; ?>

    <button type="button" class="settings-tab-btn <?= $curTab === 'system' ? 'active' : '' ?>"
        onclick="switchSettingsTab('system')" id="btn-tab-system">
        <i class="bi bi-hdd-stack"></i>
        <span>5. Backup &amp; Reset Data</span>
    </button>

    <button type="button" class="settings-tab-btn <?= $curTab === 'manual' ? 'active' : '' ?>"
        onclick="switchSettingsTab('manual')" id="btn-tab-manual">
        <i class="bi bi-book-half" style="color:#8b5cf6;"></i>
        <span>6. Buku Manual &amp; Catatan Admin</span>
    </button>
</div>

<!-- ==========================================================================
     TAB 1: KEBIJAKAN & PARAMETER GAJI
     ========================================================================== -->
<div class="settings-tab-pane <?= $curTab === 'policy' ? 'active' : '' ?>" id="pane-policy">
    <form action="<?= site_url('settings/save') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="active_tab" value="policy">

        <div class="grid-2" style="align-items:start;">
            <div>
                <!-- Kebijakan Pengunci Pagu Anggaran -->
                <div class="card">
                    <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-shield-lock"
                            style="color:var(--accent);"></i> Kebijakan Pengunci Pagu Anggaran RKA (Budget Guard)</h3>
                    <?php $bgMode = $settings['budget_guard_mode'] ?? 'hard'; ?>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Mode Validasi Pagu Sub-Kegiatan saat Input Gaji / THR /
                            Gaji-13</label>
                        <select name="budget_guard_mode" class="form-select">
                            <option value="hard" <?= $bgMode === 'hard' ? 'selected' : '' ?>>Ketat / Hard Lock — Tolak
                                otomatis jika
                                pengajuan melebihi sisa pagu RKA (Rekomendasi)</option>
                            <option value="soft" <?= $bgMode === 'soft' ? 'selected' : '' ?>>Peringatan / Soft Warning —
                                Tampilkan
                                peringatan merah namun tetap izinkan simpan</option>
                        </select>
                    </div>
                </div>

                <!-- Kebijakan Batas Usia Pensiun (BUP) -->
                <div class="card">
                    <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-person-x"
                            style="color:#DC2626;"></i> Kebijakan Batas Usia Pensiun (BUP)</h3>
                    <?php $defBup = default_usia_bup($settings ?? []); ?>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Usia BUP Default Sistem (Tahun)</label>
                        <input type="number" name="default_usia_bup" class="form-control" min="40" max="75"
                            value="<?= (int) $defBup ?>" required>
                        <div style="font-size:0.75rem; color:var(--text-3); margin-top:6px; line-height:1.45;">
                            Berlaku bagi pegawai yang kolom <strong>Usia BUP</strong>-nya belum diisi khusus di Master Pegawai (umumnya <strong>58 tahun</strong>; jabatan fungsional/tertentu dapat diatur per pegawai di menu Edit Pegawai). Pegawai yang bulan pembayarannya sudah mencapai/melewati <strong>TMT BUP (tanggal 1 bulan berikutnya setelah ulang tahun BUP)</strong> otomatis diblokir dengan pop-out pada saat pembuatan daftar gaji.
                        </div>
                    </div>
                </div>

                <!-- Parameter THR Keagamaan -->
                <div class="card">
                    <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-stars"
                            style="color:#F59E0B;"></i> Parameter Modul THR Keagamaan</h3>

                    <div class="form-group">
                        <label class="form-label">Status Akses Modul THR untuk Operator SKPD</label>
                        <?php $thrEn = $settings['thr_enabled'] ?? '1'; ?>
                        <select name="thr_enabled" class="form-select">
                            <option value="1" <?= $thrEn === '1' ? 'selected' : '' ?>>Dibuka / Aktif (Operator &amp;
                                Koordinator SKPD
                                dapat menginput)</option>
                            <option value="0" <?= $thrEn !== '1' ? 'selected' : '' ?>>Ditutup / Nonaktif (Hanya Superadmin
                                &amp; Admin)
                            </option>
                        </select>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Metode Hitung Default THR</label>
                            <?php $thrCt = $settings['thr_calc_type'] ?? 'fix'; ?>
                            <select name="thr_calc_type" class="form-select">
                                <option value="fix" <?= $thrCt === 'fix' ? 'selected' : '' ?>>Nominal Fix Merata</option>
                                <option value="proporsional" <?= $thrCt === 'proporsional' ? 'selected' : '' ?>>
                                    Proporsional (n/12)
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nominal Fix THR (Rp)</label>
                            <input type="text" inputmode="numeric" name="thr_fix_value"
                                class="form-control rupiah-input"
                                value="<?= esc($settings['thr_fix_value'] ?? '600000') ?>">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Bulan Acuan THR</label>
                        <?php $thrRm = (int) ($settings['thr_reference_month'] ?? 3); ?>
                        <select name="thr_reference_month" class="form-select">
                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?= $m ?>" <?= $thrRm === $m ? 'selected' : '' ?>><?= bulan_indo($m) ?> (Bulan
                                    ke-<?= $m ?>)
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <!-- Parameter Gaji Ke-13 -->
                <div class="card">
                    <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-gift"
                            style="color:#8B5CF6;"></i> Parameter Modul Gaji Ke-13</h3>

                    <div class="form-group">
                        <label class="form-label">Status Akses Modul Gaji Ke-13 untuk Operator SKPD</label>
                        <?php $en = $settings['gaji13_enabled'] ?? '0'; ?>
                        <select name="gaji13_enabled" class="form-select">
                            <option value="1" <?= $en === '1' ? 'selected' : '' ?>>Dibuka / Aktif (Operator &amp;
                                Koordinator SKPD dapat
                                menginput)</option>
                            <option value="0" <?= $en !== '1' ? 'selected' : '' ?>>Ditutup / Nonaktif (Hanya Superadmin
                                &amp; Admin)
                            </option>
                        </select>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Metode Hitung Default Gaji-13</label>
                            <?php $ct = $settings['gaji13_calc_type'] ?? 'fix'; ?>
                            <select name="gaji13_calc_type" class="form-select">
                                <option value="fix" <?= $ct === 'fix' ? 'selected' : '' ?>>Nominal Fix Merata</option>
                                <option value="proporsional" <?= $ct === 'proporsional' ? 'selected' : '' ?>>Proporsional
                                    (n/12)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nominal Fix Gaji-13 (Rp)</label>
                            <input type="text" inputmode="numeric" name="gaji13_fix_value"
                                class="form-control rupiah-input"
                                value="<?= esc($settings['gaji13_fix_value'] ?? '600000') ?>">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Bulan Acuan Gaji Ke-13</label>
                        <?php $rm = (int) ($settings['gaji13_reference_month'] ?? 6); ?>
                        <select name="gaji13_reference_month" class="form-select">
                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?= $m ?>" <?= $rm === $m ? 'selected' : '' ?>><?= bulan_indo($m) ?> (Bulan
                                    ke-<?= $m ?>)
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <!-- Pengaturan & Penguncian Tahun Anggaran (TA) -->
                <?php
                $activeFyVal = (int) ($settings['active_fiscal_year'] ?? 2027);
                $lockFySkpd  = ($settings['lock_fiscal_year_skpd'] ?? '0') === '1';
                $rawEnabledFy = trim((string) ($settings['enabled_fiscal_years'] ?? ''));
                $enabledFyArr = [];
                if ($rawEnabledFy !== '') {
                    foreach (explode(',', $rawEnabledFy) as $fyPart) {
                        $fyInt = (int) trim($fyPart);
                        if ($fyInt >= 2020 && $fyInt <= 2035) {
                            $enabledFyArr[] = $fyInt;
                        }
                    }
                }
                if (empty($enabledFyArr)) {
                    $enabledFyArr = [$activeFyVal];
                }
                ?>
                <div class="card" style="border-left: 4px solid #2563EB;">
                    <h3 style="font-size:1rem; font-weight:700; margin-bottom:12px;">
                        <i class="bi bi-calendar-lock-fill" style="color:#2563EB;"></i> Pengaturan &amp; Penguncian Tahun Anggaran (TA)
                    </h3>
                    <div style="font-size:0.79rem; color:var(--text-2); margin-bottom:12px; line-height:1.45;">
                        Tetapkan <strong>Tahun Anggaran Aktif</strong> serta pilih tahun mana saja yang boleh tampil di dropdown Login &amp; Header.
                        Jika hanya <strong>1 tahun</strong> yang dicentang (misal hanya <strong>2027</strong>), maka pilihan tahun anggaran di seluruh aplikasi hanya akan menampilkan tahun <strong>2027</strong> saja.
                    </div>
                    <div class="grid-2" style="margin-bottom:12px;">
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">Tahun Anggaran Aktif</label>
                            <select name="active_fiscal_year" class="form-select" style="font-weight:700;">
                                <?php for ($fy = 2029; $fy >= 2026; $fy--): ?>
                                    <option value="<?= $fy ?>" <?= $activeFyVal === $fy ? 'selected' : '' ?>>Tahun Anggaran <?= $fy ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">Kunci Tahun Anggaran untuk SKPD</label>
                            <select name="lock_fiscal_year_skpd" class="form-select" style="font-weight:600;">
                                <option value="1" <?= $lockFySkpd ? 'selected' : '' ?>>Terkunci (SKPD wajib ikut TA <?= $activeFyVal ?>)</option>
                                <option value="0" <?= ! $lockFySkpd ? 'selected' : '' ?>>Terbuka (SKPD boleh pilih dari tahun aktif)</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Daftar Tahun Anggaran yang Diaktifkan (Tampil di Pilihan Login &amp; Header)</label>
                        <div style="display:flex; gap:14px; flex-wrap:wrap; padding:10px 14px; background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm);">
                            <?php for ($fy = 2026; $fy <= 2029; $fy++): ?>
                                <?php $isCheckedFy = in_array($fy, $enabledFyArr, true) || $fy === $activeFyVal; ?>
                                <label style="display:inline-flex; align-items:center; gap:6px; font-size:0.84rem; font-weight:600; cursor:pointer; margin:0;">
                                    <input type="checkbox" name="enabled_fiscal_years[]" value="<?= $fy ?>" <?= $isCheckedFy ? 'checked' : '' ?>>
                                    <span>TA <?= $fy ?><?= $fy === $activeFyVal ? ' <span class="badge badge-info" style="font-size:0.65rem;">Aktif</span>' : '' ?></span>
                                </label>
                            <?php endfor; ?>
                        </div>
                        <div style="font-size:0.72rem; color:var(--text-3); margin-top:4px;">
                            Hilangkan centang pada tahun lain (misal hanya centang <strong>TA <?= $activeFyVal ?></strong>) agar pilihan tahun lain tidak muncul di halaman Login maupun Header.
                        </div>
                    </div>
                </div>

                <!-- Referensi UMP/UMR BPJS Kesehatan (JKN) & Tarif JKK/JKM -->
                <?php
                $bpjsUmrVal = (float) ($settings['bpjs_umr'] ?? \App\Libraries\TaxCalculator::UMR_DEFAULT);
                $bpjsCapVal = (float) ($settings['bpjs_max_cap'] ?? \App\Libraries\TaxCalculator::BPJS_MAX_CAP);
                $bpjsSkVal  = (string) ($settings['bpjs_sk_dasar'] ?? '');
                $jkkRateVal = (float) ($settings['jkk_rate_pct'] ?? \App\Libraries\TaxCalculator::JKK_RATE_DEFAULT);
                $jkmRateVal = (float) ($settings['jkm_rate_pct'] ?? \App\Libraries\TaxCalculator::JKM_RATE_DEFAULT);
                $minIwp1    = round($bpjsUmrVal * 0.01);
                $minBpjs4   = round($minIwp1 * 4);
                ?>
                <div class="card" style="border-left: 4px solid #059669;">
                    <h3 style="font-size:1rem; font-weight:700; margin-bottom:12px;">
                        <i class="bi bi-heart-pulse-fill" style="color:#059669;"></i> Referensi UMP/UMR BPJS Kesehatan &amp; Tarif JKK/JKM
                    </h3>
                    <div style="font-size:0.79rem; color:var(--text-2); margin-bottom:12px; line-height:1.45;">
                        Ubah nilai <strong>UMP/UMR Acuan</strong> serta tarif <strong>JKK &amp; JKM</strong> di sini apabila ada penyesuaian regulasi tahunan.
                        Rumus otomatis: <strong>IWP 1%</strong> = <code>1% &times; UMR</code> (jika gaji &le; UMR) atau
                        <code>1% &times; min(Bruto, Plafon)</code>; <strong>BPJS 4% Pemda</strong> =
                        <code>4 &times; IWP 1%</code>; <strong>JKK &amp; JKM</strong> = <code>Tarif % &times; Gaji Pokok</code> (100% beban Pemda).
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Nilai UMP/UMR Acuan BPJS (Rp)</label>
                            <input type="text" inputmode="numeric" name="bpjs_umr" id="set_bpjs_umr" class="form-control rupiah-input"
                                value="<?= (int) $bpjsUmrVal ?>" oninput="updateBpjsPreview()" placeholder="3.725.000">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Plafon Batas Atas BPJS (Rp)</label>
                            <input type="text" inputmode="numeric" name="bpjs_max_cap" id="set_bpjs_cap" class="form-control rupiah-input"
                                value="<?= (int) $bpjsCapVal ?>" placeholder="12.000.000">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Tarif JKK Pemda (% dari Gaji Pokok)</label>
                            <input type="text" inputmode="decimal" name="jkk_rate_pct" id="set_jkk_rate" class="form-control"
                                value="<?= esc(rtrim(rtrim(number_format($jkkRateVal, 4, '.', ''), '0'), '.')) ?>" placeholder="0.24">
                            <div style="font-size:0.71rem; color:var(--text-3); margin-top:2px;">Default ASN/PPPK: <strong>0,24%</strong> (boleh ketik titik/koma, misal <code>0.24</code> atau <code>0,24</code>)</div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tarif JKM Pemda (% dari Gaji Pokok)</label>
                            <input type="text" inputmode="decimal" name="jkm_rate_pct" id="set_jkm_rate" class="form-control"
                                value="<?= esc(rtrim(rtrim(number_format($jkmRateVal, 4, '.', ''), '0'), '.')) ?>" placeholder="0.72">
                            <div style="font-size:0.71rem; color:var(--text-3); margin-top:2px;">Default ASN/PPPK: <strong>0,72%</strong> (BPJS TK: <code>0.30</code> / <code>0,30</code>)</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Dasar SK UMP/UMR (Opsional)</label>
                        <input type="text" name="bpjs_sk_dasar" id="set_bpjs_sk" class="form-control"
                            value="<?= esc($bpjsSkVal) ?>"
                            placeholder="Contoh: SK Gubernur Kalsel tentang UMP Tahun 2027">
                    </div>
                    <div id="bpjsRefPreview"
                        style="background:#ECFDF5; border:1px solid #A7F3D0; color:#065F46; border-radius:8px; padding:10px 12px; font-size:0.8rem; margin-bottom:12px; line-height:1.5;">
                        <div><i class="bi bi-calculator"></i> <strong>Simulasi Minimal (&le; UMR):</strong></div>
                        <div>&bull; Potongan IWP 1% Pegawai: <strong id="prev_iwp1">Rp
                                <?= number_format($minIwp1, 0, ',', '.') ?></strong></div>
                        <div>&bull; Kontribusi BPJS 4% Pemda (4 &times; IWP 1%): <strong id="prev_bpjs4">Rp
                                <?= number_format($minBpjs4, 0, ',', '.') ?></strong></div>
                        <div>&bull; Total Iuran 5% BPJS Kesehatan: <strong id="prev_bpjs5">Rp
                                <?= number_format($minIwp1 + $minBpjs4, 0, ',', '.') ?></strong></div>
                    </div>
                    <?php if ($canAction('edit', 'settings')): ?>
                    <button type="submit" formaction="<?= site_url('settings/sync-bpjs-iwp') ?>" class="btn btn-success"
                        style="width:100%; justify-content:center; font-weight:700;"
                        onclick="return confirm('Simpan nilai UMP/UMR terbaru dan sinkronkan ulang potongan IWP BPJS 1% seluruh pegawai aktif sekarang?');">
                        <i class="bi bi-arrow-repeat"></i> Simpan UMR &amp; Sinkronkan IWP Seluruh Pegawai Aktif
                    </button>
                    <?php endif; ?>
                </div>

                <!-- Pendaftaran Akun Operator SKPD -->
                <div class="card" style="border-left: 4px solid var(--accent);">
                    <h3 style="font-size:1rem; font-weight:700; margin-bottom:14px;"><i class="bi bi-person-plus"></i>
                        Pendaftaran
                        Akun Operator SKPD (Registrasi Mandiri)</h3>
                    <?php $allowReg = $settings['allow_registration'] ?? '1'; ?>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Status Form Registrasi Operator Baru (<code>/register</code>)</label>
                        <select name="allow_registration" class="form-select">
                            <option value="1" <?= $allowReg === '1' ? 'selected' : '' ?>>Dibuka / Aktif — Operator SKPD
                                baru dapat
                                mendaftar mandiri via halaman Login</option>
                            <option value="0" <?= $allowReg !== '1' ? 'selected' : '' ?>>Ditutup / Nonaktif — Form
                                registrasi ditutup
                                (Akun hanya dibuat manual oleh Superadmin)</option>
                        </select>
                        <small class="text-muted" style="display:block; margin-top:8px; line-height:1.45;">
                            <i class="bi bi-info-circle"></i> Jika dinonaktifkan, tautan registrasi di halaman login
                            akan bertanda
                            terkunci dan URL <code>/register</code> otomatis dialihkan kembali ke login.
                        </small>
                    </div>
                </div>

                <?php if ($canAction('edit', 'settings')): ?>
                <button type="submit" class="btn btn-primary"
                    style="padding:11px 22px; font-size:0.95rem; font-weight:700; width:100%; justify-content:center;">
                    <i class="bi bi-check2-circle"></i> Simpan Kebijakan &amp; Parameter Gaji
                </button>
                <?php endif; ?>
            </div>
        </div>
    </form>
</div>

<!-- ==========================================================================
     TAB 2: BRANDING & LOGO DAERAH
     ========================================================================== -->
<div class="settings-tab-pane <?= $curTab === 'branding' ? 'active' : '' ?>" id="pane-branding">
    <form action="<?= site_url('settings/save') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="active_tab" value="branding">

        <div class="card" style="max-width:720px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <h3 style="font-size:1.05rem; font-weight:700; margin:0;"><i class="bi bi-image"
                        style="color:var(--accent);"></i> Logo Resmi Pemerintah Daerah (Pemprov Kalimantan Selatan)</h3>
                <span class="badge badge-info" style="font-size:0.75rem;"><i class="bi bi-award-fill"></i> Kop &amp;
                    Identitas
                    Visual</span>
            </div>

            <div
                style="display:flex; gap:18px; align-items:center; background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:16px; margin-bottom:18px;">
                <div
                    style="width:90px; height:90px; background:#fff; border:1px solid var(--border); border-radius:10px; display:flex; align-items:center; justify-content:center; padding:8px; flex-shrink:0; box-shadow:0 1px 3px rgba(0,0,0,0.06);">
                    <img id="previewGlobalLogo" src="<?= esc(get_report_logo_url()) ?>" alt="Logo Pemprov Kalsel"
                        style="max-height:100%; max-width:100%; object-fit:contain;">
                </div>
                <div style="flex:1; min-width:0;">
                    <div style="font-weight:700; font-size:0.95rem; color:var(--text); margin-bottom:4px;">Lambang Resmi
                        Daerah
                        Aktif</div>
                    <div style="font-size:0.8rem; color:var(--text-3); word-break:break-all; margin-bottom:6px;">
                        Path Berkas: <code><?= esc($settings['app_logo'] ?? 'assets/img/logo-kalsel.png') ?></code>
                    </div>
                    <div style="font-size:0.82rem; color:var(--text-2); line-height:1.45;">
                        Digunakan secara otomatis pada seluruh Kop Dokumen Cetak SPJ (Daftar Nominatif, Kulit Gaji,
                        Kwitansi,
                        SPTJM), Slip Gaji Digital, Halaman Login, serta Sidebar Navigasi.
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Unggah File Logo Baru (Opsional)</label>
                <input type="file" name="app_logo_file" id="app_logo_file" class="form-control"
                    accept="image/png,image/jpeg,image/svg+xml,image/webp">
                <small class="text-muted" style="display:block; margin-top:6px; font-size:0.78rem; line-height:1.4;">
                    Format didukung: <strong>PNG transparan</strong> (direkomendasikan), <strong>SVG</strong>,
                    <strong>JPG</strong>, <strong>WebP</strong> (Maksimal ukuran berkas 5 MB).
                </small>
            </div>

            <div class="form-group" style="margin-bottom:20px;">
                <label
                    style="display:flex; align-items:center; gap:8px; font-size:0.86rem; cursor:pointer; color:var(--text-2); font-weight:600;">
                    <input type="checkbox" name="reset_logo" id="reset_logo" value="1">
                    <span>Kembalikan ke Logo Default Resmi Pemprov Kalimantan Selatan (Aset Bawaan)</span>
                </label>
            </div>

            <?php if ($canAction('edit', 'settings')): ?>
            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary" style="font-weight:700; padding:10px 20px;">
                    <i class="bi bi-check2-circle"></i> Simpan Pengaturan Branding &amp; Halaman Login
                </button>
            </div>
            <?php endif; ?>
        </div>

        <!-- Kustomisasi Konten Halaman Login (Poin 5: Kartu Highlights & Papan Pengumuman BPKAD) -->
        <?php
        $defBadge = 'Sistem Informasi Penggajian Terintegrasi BPKAD';
        $defHeroT = 'Sistem Pembayaran Gaji PPPK Paruh Waktu';
        $defHeroSub = 'Platform terpadu penatausahaan belanja pegawai, daftar gaji bulanan, THR, Gaji Ke-13, gaji susulan, serta pencetakan Kuitansi, Kulit Gaji, dan SPTJM SKPD se-Provinsi Kalimantan Selatan.';
        $defF1T = 'Multi Sumber Dana (APBD & BLUD)';
        $defF1D = 'Pemisahan & konsolidasi otomatis belanja pegawai Kas Daerah (APBD) dan unit BLUD RSUD.';
        $defF2T = 'Integrasi CMS Bank Kalsel';
        $defF2D = 'Ekspor batch payroll siap unggah & verifikasi perubahan rekening berlapis anti-fraud.';
        $defF3T = 'Pajak PPh 21 TER & IWP BPJS';
        $defF3D = 'Kalkulasi otomatis tarif efektif PP 58/2023 serta potongan IWP 1% berdasar ketentuan UMR.';
        $defF4T = 'Dokumen SPJ & Slip QR Digital';
        $defF4D = 'Cetak Kuitansi, Kulit Gaji, SPTJM, Ceklist SPJ, serta Slip Gaji & SKP ber-QR Code.';
        $defAnnTitle = 'Informasi Penatausahaan Gaji PPPK Paruh Waktu:';
        $defAnnText = 'Pastikan seluruh pegawai penerima gaji telah memiliki Nomor Rekening Aktif Bank Kalsel dan status keaktifan/BUP telah diperbarui sebelum mengajukan verifikasi daftar gaji ke BPKAD.';
        $annEn = $settings['login_announce_enabled'] ?? '1';
        ?>
        <div class="card" style="margin-top:18px; border-left:4px solid var(--primary);">
            <div
                style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
                <div>
                    <h3 style="font-size:1.05rem; font-weight:700; margin:0;">
                        <i class="bi bi-window-sidebar" style="color:var(--primary);"></i> Kustomisasi Konten Halaman
                        Login
                        (Highlights &amp; Pengumuman BPKAD)
                    </h3>
                    <div style="font-size:0.8rem; color:var(--text-3); margin-top:3px;">
                        Ubah teks judul, 4 kartu <em>highlight</em> fitur, serta papan pengumuman resmi BPKAD yang
                        tampil di sebelah
                        kiri Halaman Login (<code>/login</code>).
                    </div>
                </div>
                <a href="<?= site_url('logout') ?>" class="btn btn-sm btn-secondary"
                    title="Lihat tampilan di halaman Login">
                    <i class="bi bi-box-arrow-up-right"></i> Halaman Login
                </a>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Label Badge Atas</label>
                    <input type="text" name="login_badge_text" class="form-control"
                        value="<?= esc($settings['login_badge_text'] ?? $defBadge) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Judul Utama Halaman Login</label>
                    <input type="text" name="login_hero_title" class="form-control"
                        value="<?= esc($settings['login_hero_title'] ?? $defHeroT) ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Sub-Judul Halaman Login</label>
                <textarea name="login_hero_subtitle" rows="2"
                    class="form-control"><?= esc($settings['login_hero_subtitle'] ?? $defHeroSub) ?></textarea>
            </div>

            <div
                style="font-weight:700; font-size:0.86rem; color:var(--text); margin:14px 0 10px; padding-bottom:6px; border-bottom:1px solid var(--border);">
                <i class="bi bi-grid-fill" style="color:var(--accent);"></i> 4 Kartu Highlights Fitur (Panel Kiri Login)
            </div>

            <div class="grid-2">
                <div
                    style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:12px;">
                    <div class="form-group">
                        <label class="form-label">Kartu 1 — Judul</label>
                        <input type="text" name="login_feat1_title" class="form-control"
                            value="<?= esc($settings['login_feat1_title'] ?? $defF1T) ?>">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Kartu 1 — Deskripsi Singkat</label>
                        <input type="text" name="login_feat1_desc" class="form-control"
                            value="<?= esc($settings['login_feat1_desc'] ?? $defF1D) ?>">
                    </div>
                </div>

                <div
                    style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:12px;">
                    <div class="form-group">
                        <label class="form-label">Kartu 2 — Judul</label>
                        <input type="text" name="login_feat2_title" class="form-control"
                            value="<?= esc($settings['login_feat2_title'] ?? $defF2T) ?>">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Kartu 2 — Deskripsi Singkat</label>
                        <input type="text" name="login_feat2_desc" class="form-control"
                            value="<?= esc($settings['login_feat2_desc'] ?? $defF2D) ?>">
                    </div>
                </div>

                <div
                    style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:12px;">
                    <div class="form-group">
                        <label class="form-label">Kartu 3 — Judul</label>
                        <input type="text" name="login_feat3_title" class="form-control"
                            value="<?= esc($settings['login_feat3_title'] ?? $defF3T) ?>">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Kartu 3 — Deskripsi Singkat</label>
                        <input type="text" name="login_feat3_desc" class="form-control"
                            value="<?= esc($settings['login_feat3_desc'] ?? $defF3D) ?>">
                    </div>
                </div>

                <div
                    style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:12px;">
                    <div class="form-group">
                        <label class="form-label">Kartu 4 — Judul</label>
                        <input type="text" name="login_feat4_title" class="form-control"
                            value="<?= esc($settings['login_feat4_title'] ?? $defF4T) ?>">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Kartu 4 — Deskripsi Singkat</label>
                        <input type="text" name="login_feat4_desc" class="form-control"
                            value="<?= esc($settings['login_feat4_desc'] ?? $defF4D) ?>">
                    </div>
                </div>
            </div>

            <div
                style="font-weight:700; font-size:0.86rem; color:var(--text); margin:18px 0 10px; padding-bottom:6px; border-bottom:1px solid var(--border);">
                <i class="bi bi-megaphone-fill" style="color:#10b981;"></i> Papan Pengumuman Resmi BPKAD di Halaman
                Login
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Status Tampilan Kotak Pengumuman</label>
                    <select name="login_announce_enabled" class="form-select">
                        <option value="1" <?= $annEn === '1' ? 'selected' : '' ?>>Tampilkan di Halaman Login</option>
                        <option value="0" <?= $annEn !== '1' ? 'selected' : '' ?>>Sembunyikan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Judul Kotak Pengumuman</label>
                    <input type="text" name="login_announce_title" class="form-control"
                        value="<?= esc($settings['login_announce_title'] ?? $defAnnTitle) ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Isi Pesan Pengumuman BPKAD</label>
                <textarea name="login_announce_text" rows="2"
                    class="form-control"><?= esc($settings['login_announce_text'] ?? $defAnnText) ?></textarea>
            </div>

            <!-- Keamanan Login: Cloudflare Turnstile (Anti-Bot CAPTCHA) -->
            <?php
            $tsEnabled = $settings['turnstile_enabled'] ?? '0';
            $tsSiteKey = $settings['turnstile_site_key'] ?? '';
            $tsSecret = $settings['turnstile_secret_key'] ?? '';
            ?>
            <div
                style="font-weight:700; font-size:0.86rem; color:var(--text); margin:18px 0 10px; padding-bottom:6px; border-bottom:1px solid var(--border);">
                <i class="bi bi-shield-lock-fill" style="color:#0284c7;"></i> Keamanan Login — Cloudflare Turnstile
                (CAPTCHA)
            </div>
            <div
                style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:14px; margin-bottom:14px;">
                <div style="font-size:0.78rem; color:var(--text-2); margin-bottom:10px; line-height:1.45;">
                    Aktifkan <strong>Cloudflare Turnstile</strong> untuk melindungi halaman login dari serangan
                    bot/brute-force tanpa mengganggu pengguna. Dapatkan <em>Site Key</em> dan <em>Secret Key</em> gratis
                    di <a href="https://dash.cloudflare.com/?to=/:account/turnstile" target="_blank"
                        rel="noopener">Cloudflare Dashboard &rarr; Turnstile</a>.
                </div>
                <div class="grid-3">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Status Cloudflare Turnstile</label>
                        <select name="turnstile_enabled" class="form-select">
                            <option value="0" <?= $tsEnabled !== '1' ? 'selected' : '' ?>>Nonaktif</option>
                            <option value="1" <?= $tsEnabled === '1' ? 'selected' : '' ?>>Aktif (Wajib saat Login)</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Turnstile Site Key</label>
                        <input type="text" name="turnstile_site_key" class="form-control" value="<?= esc($tsSiteKey) ?>"
                            placeholder="Contoh: 0x4AAAAAAA...">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Turnstile Secret Key</label>
                        <input type="password" name="turnstile_secret_key" class="form-control"
                            value="<?= esc($tsSecret) ?>" placeholder="Contoh: 0x4AAAAAAA...">
                    </div>
                </div>
            </div>

            <!-- Single Sign-On (SSO): Login dengan Google (OAuth 2.0 / OIDC) -->
            <?php
            $gSsoEnabled  = $settings['google_sso_enabled'] ?? '0';
            $gSsoClientId = $settings['google_sso_client_id'] ?? '';
            $gSsoSecret   = $settings['google_sso_client_secret'] ?? '';
            $gSsoDomains  = $settings['google_sso_allowed_domains'] ?? '';
            $gSsoCallback = \App\Libraries\GoogleSsoClient::getRedirectUri();
            ?>
            <div
                style="font-weight:700; font-size:0.86rem; color:var(--text); margin:18px 0 10px; padding-bottom:6px; border-bottom:1px solid var(--border);">
                <i class="bi bi-google" style="color:#ea4335;"></i> Single Sign-On (SSO) — Login dengan Google (OAuth 2.0)
            </div>
            <div
                style="background:var(--field); border:1px solid var(--border); border-radius:var(--radius-sm); padding:14px; margin-bottom:14px;">
                <div style="font-size:0.78rem; color:var(--text-2); margin-bottom:10px; line-height:1.5;">
                    Izinkan Operator SKPD, Verifikator, Admin, dan Superadmin masuk menggunakan akun Google yang email-nya sudah terdaftar &amp; aktif di menu <strong>Pengguna (<code>/users</code>)</strong>.
                    Buat Client ID di <a href="https://console.cloud.google.com/apis/credentials" target="_blank" rel="noopener">Google Cloud Console &rarr; Credentials</a> dan pastikan status <em>OAuth Consent Screen</em> sudah <strong>Publish App (In Production)</strong> agar tidak dibatasi 100 pengguna testing.
                </div>

                <div class="form-group" style="margin-bottom:12px;">
                    <label class="form-label" style="font-size:0.76rem;">Authorized Redirect URI (Salin ke Google Cloud Console)</label>
                    <div style="display:flex; gap:6px; align-items:center;">
                        <input type="text" id="googleSsoRedirectUri" class="form-control" readonly value="<?= esc($gSsoCallback) ?>" style="font-family:monospace; font-size:0.8rem;">
                        <button type="button" class="btn btn-sm btn-secondary" style="white-space:nowrap;"
                            onclick="var el=document.getElementById('googleSsoRedirectUri'); el.select(); if(navigator.clipboard){navigator.clipboard.writeText(el.value);} this.innerHTML='<i class=\'bi bi-check2\'></i> Disalin';">
                            <i class="bi bi-clipboard"></i> Salin URI
                        </button>
                    </div>
                </div>

                <div class="grid-2" style="gap:10px; margin-bottom:10px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Status SSO Google</label>
                        <select name="google_sso_enabled" class="form-select">
                            <option value="0" <?= $gSsoEnabled !== '1' ? 'selected' : '' ?>>Nonaktif</option>
                            <option value="1" <?= $gSsoEnabled === '1' ? 'selected' : '' ?>>Aktif (Tampilkan Tombol Google di Login)</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Filter Domain Email Diizinkan (Opsional)</label>
                        <input type="text" name="google_sso_allowed_domains" class="form-control"
                            value="<?= esc($gSsoDomains) ?>" placeholder="Kosongkan agar semua domain Gmail/Workspace diizinkan">
                    </div>
                </div>

                <div class="grid-2" style="gap:10px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Google OAuth Client ID</label>
                        <input type="text" name="google_sso_client_id" class="form-control"
                            value="<?= esc($gSsoClientId) ?>" placeholder="Contoh: 1234567890-abc....apps.googleusercontent.com">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Google OAuth Client Secret</label>
                        <input type="password" name="google_sso_client_secret" class="form-control"
                            value="<?= esc($gSsoSecret) ?>" placeholder="Contoh: GOCSPX-...">
                    </div>
                </div>
            </div>

            <?php if ($canAction('edit', 'settings')): ?>
            <div style="display:flex; justify-content:flex-end; margin-top:10px;">
                <button type="submit" class="btn btn-primary" style="font-weight:700; padding:10px 22px;">
                    <i class="bi bi-check2-circle"></i> Simpan Konten &amp; Keamanan Login
                </button>
            </div>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- ==========================================================================
     TAB 3: WHATSAPP GATEWAY
     ========================================================================== -->
<div class="settings-tab-pane <?= $curTab === 'whatsapp' ? 'active' : '' ?>" id="pane-whatsapp">
    <div class="grid-2" style="align-items:start;">
        <!-- Form Konfigurasi WhatsApp -->
        <div>
            <form action="<?= site_url('settings/save') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="active_tab" value="whatsapp">

                <div class="card" style="border-left: 4px solid #10b981;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                        <h3
                            style="font-size:1rem; font-weight:700; margin:0; display:flex; align-items:center; gap:8px;">
                            <i class="bi bi-whatsapp" style="color:#10b981;"></i> Konfigurasi Gateway WhatsApp (SP2D
                            Cair)
                        </h3>
                        <span class="badge badge-success" style="font-size:0.75rem;"><i
                                class="bi bi-lightning-charge-fill"></i>
                            Notifikasi Otomatis</span>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Status Gateway WhatsApp</label>
                            <?php $waEn = $settings['wa_enabled'] ?? '1'; ?>
                            <select name="wa_enabled" class="form-select">
                                <option value="1" <?= $waEn === '1' ? 'selected' : '' ?>>Aktif (Kirim notifikasi saat SP2D
                                    Cair)</option>
                                <option value="0" <?= $waEn !== '1' ? 'selected' : '' ?>>Nonaktif (Matikan layanan pesan)
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Penyedia Gateway (Provider)</label>
                            <?php $waProv = $settings['wa_provider'] ?? 'fonnte'; ?>
                            <select name="wa_provider" class="form-select">
                                <option value="fonnte" <?= $waProv === 'fonnte' ? 'selected' : '' ?>>Fonnte (Rekomendasi
                                    Indonesia)
                                </option>
                                <option value="wablas" <?= $waProv === 'wablas' ? 'selected' : '' ?>>Wablas</option>
                                <option value="generic" <?= $waProv === 'generic' ? 'selected' : '' ?>>Generic HTTP POST /
                                    REST API
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">URL Endpoint API Gateway</label>
                        <input type="text" name="wa_api_url" class="form-control"
                            value="<?= esc($settings['wa_api_url'] ?? 'https://api.fonnte.com/send') ?>"
                            placeholder="https://api.fonnte.com/send">
                    </div>

                    <div class="form-group">
                        <label class="form-label">API Token / Kunci Otorisasi</label>
                        <input type="password" name="wa_api_token" class="form-control"
                            value="<?= esc($settings['wa_api_token'] ?? '') ?>"
                            placeholder="Masukkan API Token / Authorization Bearer (Kosongkan jika simulasi)">
                        <small class="text-muted" style="display:block; margin-top:4px;">
                            <i class="bi bi-shield-check"></i> Jika token dikosongkan, sistem berjalan dalam
                            <strong>Mode Simulasi
                                Sandbox</strong> (aman untuk uji coba tanpa pulsa/kredit terpotong).
                        </small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Template Pesan Gaji Bulanan</label>
                        <textarea name="wa_template_gaji" class="form-control"
                            rows="3"><?= esc($settings['wa_template_gaji'] ?? 'Yth. Bpk/Ibu {nama} (NIP. {nip}), Gaji PPPK-PW Anda bulan {bulan} {tahun} sebesar {nominal} telah dicairkan ke rekening Bank Kalsel Anda ({no_rekening}) melalui SP2D No. {no_sp2d} tgl {tgl_sp2d}. Cek slip digital Anda di: {link_slip}.') ?></textarea>
                        <small class="text-muted" style="display:block; margin-top:4px; font-size:0.75rem;">
                            Placeholder: <code>{nama}</code>, <code>{nip}</code>, <code>{bulan}</code>,
                            <code>{tahun}</code>,
                            <code>{nominal}</code>, <code>{no_rekening}</code>, <code>{nama_skpd}</code>,
                            <code>{no_sp2d}</code>,
                            <code>{tgl_sp2d}</code>, <code>{link_slip}</code>
                        </small>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Template THR Keagamaan</label>
                            <textarea name="wa_template_thr" class="form-control"
                                rows="3"><?= esc($settings['wa_template_thr'] ?? 'Yth. Bpk/Ibu {nama}, THR Keagamaan PPPK-PW TA {tahun} sebesar {nominal} telah dicairkan ke rekening Bank Kalsel ({no_rekening}). Terima kasih.') ?></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Template Gaji Ke-13</label>
                            <textarea name="wa_template_gaji13" class="form-control"
                                rows="3"><?= esc($settings['wa_template_gaji13'] ?? 'Yth. Bpk/Ibu {nama}, Gaji Ke-13 PPPK-PW TA {tahun} sebesar {nominal} telah dicairkan ke rekening Bank Kalsel ({no_rekening}). Terima kasih.') ?></textarea>
                        </div>
                    </div>

                    <?php if ($canAction('edit', 'settings')): ?>
                    <button type="submit" class="btn btn-primary"
                        style="width:100%; font-weight:700; padding:10px 18px; justify-content:center;">
                        <i class="bi bi-check2-circle"></i> Simpan Konfigurasi WhatsApp Gateway
                    </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Panel Uji Coba Kirim Pesan WhatsApp -->
        <div>
            <div class="card" style="border-left:4px solid #059669;">
                <h3
                    style="font-size:1rem; font-weight:700; margin:0 0 8px 0; display:flex; align-items:center; gap:8px;">
                    <i class="bi bi-send-check" style="color:#059669;"></i> Uji Coba Pengiriman Pesan WhatsApp
                </h3>
                <p style="font-size:0.82rem; color:var(--text-2); margin-bottom:16px; line-height:1.5;">
                    Kirim pesan tes ke nomor ponsel Anda untuk memastikan API Token dan URL Gateway berfungsi dengan
                    baik sebelum
                    digunakan untuk penyiaran massal SP2D.
                </p>

                <form action="<?= site_url('settings/test-wa') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label">Nomor WhatsApp Tujuan Uji Coba <span
                                style="color:var(--error);">*</span></label>
                        <input type="text" name="test_phone" class="form-control"
                            placeholder="Contoh: 08123456789 atau 628123456789" required>
                    </div>
                    <?php if ($canAction('edit', 'settings')): ?>
                    <button type="submit" class="btn"
                        style="background:#059669; color:#fff; font-weight:700; padding:10px 18px; width:100%; justify-content:center;">
                        <i class="bi bi-send-fill"></i> Kirim Pesan Tes WhatsApp Sekarang
                    </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     TAB 4: PEMBARUAN SISTEM (GITHUB AUTO-UPDATER)
     ========================================================================== -->
<?php if (!empty($isSuper)): ?>
    <div class="settings-tab-pane <?= $curTab === 'update' ? 'active' : '' ?>" id="pane-update">

        <!-- Log Output Konsol Terakhir (Jika ada aktivitas update) -->
        <?php if (!empty($recentLogs)): ?>
            <div class="card" style="background:#0f172a; border-color:#1e293b; color:#f8fafc; margin-bottom:20px;">
                <div
                    style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; border-bottom:1px solid #334155; padding-bottom:8px;">
                    <span style="font-size:0.85rem; font-weight:700; color:#38bdf8; display:flex; align-items:center; gap:6px;">
                        <i class="bi bi-terminal-fill"></i> Log Eksekusi Pembaruan Terakhir
                    </span>
                    <span style="font-size:0.75rem; color:#94a3b8;"><?= date('d/m/Y H:i:s') ?></span>
                </div>
                <pre
                    style="margin:0; padding:8px 0; font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace; font-size:0.78rem; line-height:1.5; color:#e2e8f0; white-space:pre-wrap; word-break:break-all; max-height:220px; overflow-y:auto;"><?php foreach ($recentLogs as $lg): ?><?= esc($lg) . "\n" ?><?php endforeach; ?></pre>
            </div>
        <?php endif; ?>

        <!-- STATUS KOMPARASI COMMIT LOKAL VS GITHUB -->
        <div class="card" style="margin-bottom:20px;">
            <div
                style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
                <div>
                    <h3 style="font-size:1.05rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
                        <i class="bi bi-github" style="color:var(--text);"></i> Status Sinkronisasi Repositori GitHub
                    </h3>
                    <div style="font-size:0.8rem; color:var(--text-3); margin-top:2px;">
                        Tarik pembaruan kode aplikasi langsung dari GitHub tanpa memerlukan akses File Manager atau SSH
                        terminal VPS.
                    </div>
                </div>
                <div style="display:flex; gap:8px; align-items:center;">
                    <?php if (!empty($isUpToDate)): ?>
                        <span class="badge badge-success" style="font-size:0.82rem; padding:6px 12px;">
                            <i class="bi bi-check-circle-fill"></i> Versi Sistem Terbaru (Up-to-Date)
                        </span>
                    <?php else: ?>
                        <span class="badge badge-warning" style="font-size:0.82rem; padding:6px 12px;">
                            <i class="bi bi-arrow-down-circle-fill"></i> Pembaruan Tersedia di GitHub
                        </span>
                    <?php endif; ?>
                    <a href="<?= site_url('settings?tab=update') ?>" class="btn btn-sm btn-secondary"
                        title="Segarkan Status">
                        <i class="bi bi-arrow-clockwise"></i> Cek Ulang
                    </a>
                </div>
            </div>

            <div class="grid-2" style="gap:16px;">
                <!-- Commit Lokal Server -->
                <div style="background:var(--field); border:1px solid var(--border); border-radius:8px; padding:14px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <span style="font-size:0.75rem; font-weight:800; color:var(--text-3); text-transform:uppercase;">
                            <i class="bi bi-hdd-network"></i> Versi di Server Anda Saat Ini
                        </span>
                        <span class="badge"
                            style="background:#e2e8f0; color:#334155; font-family:monospace; font-weight:700;">
                            <?= esc($local['short_hash'] ?? '-') ?>
                        </span>
                    </div>
                    <div style="font-weight:700; font-size:0.92rem; color:var(--text); margin-bottom:4px;">
                        <?= esc($local['message'] ?? 'Tidak ada data commit') ?>
                    </div>
                    <div style="font-size:0.78rem; color:var(--text-3);">
                        Oleh: <strong><?= esc($local['author'] ?? '-') ?></strong> &bull; Waktu:
                        <?= esc($local['date'] ?? '-') ?>
                    </div>
                    <div style="font-size:0.72rem; color:var(--text-3); margin-top:6px;">
                        Sumber Info: <code><?= esc($local['source'] ?? '-') ?></code>
                    </div>
                </div>

                <!-- Commit Remote GitHub -->
                <div style="background:var(--field); border:1px solid var(--border); border-radius:8px; padding:14px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <span style="font-size:0.75rem; font-weight:800; color:var(--text-3); text-transform:uppercase;">
                            <i class="bi bi-cloud-check"></i> Commit Terbaru di GitHub (Branch:
                            <?= esc($diag['github_branch'] ?? 'main') ?>)
                        </span>
                        <?php if (!empty($remote['data']['short_hash'])): ?>
                            <span class="badge badge-info" style="font-family:monospace; font-weight:700;">
                                <?= esc($remote['data']['short_hash']) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($remote['success']) && !empty($remote['data'])): ?>
                        <div style="font-weight:700; font-size:0.92rem; color:var(--text); margin-bottom:4px;">
                            <?= esc($remote['data']['message'] ?? '-') ?>
                        </div>
                        <div style="font-size:0.78rem; color:var(--text-3);">
                            Oleh: <strong><?= esc($remote['data']['author'] ?? '-') ?></strong> &bull; Waktu:
                            <?= esc($remote['data']['date'] ?? '-') ?>
                        </div>
                        <div style="font-size:0.74rem; margin-top:6px;">
                            <a href="<?= esc($remote['data']['html_url']) ?>" target="_blank"
                                style="color:var(--accent); font-weight:700; text-decoration:none;">
                                <i class="bi bi-box-arrow-up-right"></i> Lihat Rincian Commit di GitHub
                            </a>
                        </div>
                    <?php else: ?>
                        <div style="font-size:0.83rem; color:var(--text-2); margin-top:4px;">
                            <?= esc($remote['message'] ?? 'Tidak dapat membaca commit GitHub API.') ?>
                        </div>
                        <div style="font-size:0.74rem; color:var(--text-3); margin-top:6px;">
                            <em>Tip: Anda tetap dapat menarik kode via tombol di bawah meskipun status API tidak terbaca.</em>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tombol Aksi Update -->
            <div
                style="margin-top:20px; padding-top:16px; border-top:1px solid var(--border); display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                <!-- Mode Auto (Cerdas) -->
                <form action="<?= site_url('system-update/pull') ?>" method="post" style="margin:0;"
                    onsubmit="return confirm('Mulai proses update otomatis dari GitHub? Sistem akan menarik file terbaru dan menyinkronkan database.');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="engine" value="auto">
                    <button type="submit" class="btn btn-primary" style="font-weight:700; padding:10px 18px;">
                        <i class="bi bi-lightning-charge-fill"></i> Tarik Pembaruan Sekarang (Rekomendasi Cerdas)
                    </button>
                </form>

                <!-- Mode Git Pull Langsung -->
                <?php if (!empty($diag['supports_git'])): ?>
                    <form action="<?= site_url('system-update/pull') ?>" method="post" style="margin:0;"
                        onsubmit="return confirm('Jalankan Git Pull?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="engine" value="git">
                        <button type="submit" class="btn btn-secondary" title="Jalankan git pull origin branch">
                            <i class="bi bi-git"></i> Tarik via Git CLI
                        </button>
                    </form>
                <?php endif; ?>

                <!-- Mode Pure-PHP ZIP -->
                <?php if (!empty($diag['supports_zip'])): ?>
                    <form action="<?= site_url('system-update/pull') ?>" method="post" style="margin:0;"
                        onsubmit="return confirm('Jalankan Pure-PHP ZIP Extractor?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="engine" value="zip">
                        <button type="submit" class="btn btn-secondary"
                            title="Ekstraksi file ZIP via PHP murni (tanpa git binary/SSH)">
                            <i class="bi bi-file-earmark-zip"></i> Tarik via Pure-PHP ZIP
                        </button>
                    </form>
                <?php endif; ?>

                <!-- Sinkronisasi Skema Database Manual -->
                <form action="<?= site_url('system-update/sync-db') ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-primary"
                        title="Pastikan tabel baru seperti nip_change_logs dan kolom baru sudah terbuat">
                        <i class="bi bi-database-check"></i> Sinkronisasi Skema Database
                    </button>
                </form>

                <!-- Bersihkan Cache -->
                <form action="<?= site_url('system-update/clear-cache') ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-secondary"
                        title="Bersihkan cache CodeIgniter & reset OPcache">
                        <i class="bi bi-trash"></i> Bersihkan Cache
                    </button>
                </form>
            </div>
        </div>

        <div class="grid-2" style="align-items:start; gap:20px; margin-bottom:24px;">
            <!-- DIAGNOSTIK SERVER VPS -->
            <div class="card" style="margin-bottom:0;">
                <h3 style="font-size:1rem; font-weight:800; margin-bottom:14px; display:flex; align-items:center; gap:8px;">
                    <i class="bi bi-cpu" style="color:var(--accent);"></i> Diagnostik Lingkungan Server VPS
                </h3>

                <table class="table" style="font-size:0.83rem; margin-bottom:12px;">
                    <tbody>
                        <tr>
                            <td><strong>Versi PHP Server</strong></td>
                            <td class="text-right"><code><?= PHP_VERSION ?></code></td>
                        </tr>
                        <tr>
                            <td><strong>Fungsi Shell (exec)</strong></td>
                            <td class="text-right">
                                <?php if (!empty($diag['can_exec'])): ?>
                                    <span class="badge badge-success"><i class="bi bi-check"></i> Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-warning" title="Dinonaktifkan via php.ini disable_functions"><i
                                            class="bi bi-x"></i> Dinonaktifkan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Aplikasi Git Binary</strong></td>
                            <td class="text-right">
                                <?php if (!empty($diag['has_git_binary'])): ?>
                                    <span class="badge badge-success"><i class="bi bi-check"></i>
                                        <?= esc($diag['git_version'] ?? 'Terpasang') ?></span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Tidak Terdeteksi</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Repositori Git Lokal (.git)</strong></td>
                            <td class="text-right">
                                <?php if (!empty($diag['is_git_repo'])): ?>
                                    <span class="badge badge-success"><i class="bi bi-check"></i> Terhubung</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Tidak Ada .git</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Ekstensi PHP ZipArchive</strong></td>
                            <td class="text-right">
                                <?php if (!empty($diag['has_zip_archive'])): ?>
                                    <span class="badge badge-success"><i class="bi bi-check"></i> Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Tidak Aktif</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Ekstensi PHP cURL</strong></td>
                            <td class="text-right">
                                <?php if (!empty($diag['has_curl'])): ?>
                                    <span class="badge badge-success"><i class="bi bi-check"></i> Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Tidak Aktif</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Izin Tulis Folder Root</strong></td>
                            <td class="text-right">
                                <?php if (!empty($diag['is_root_writable'])): ?>
                                    <span class="badge badge-success"><i class="bi bi-check"></i> Dapat Ditulisi</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Terkunci (Read Only)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr style="background:var(--accent-soft);">
                            <td><strong>Mesin Rekomendasi</strong></td>
                            <td class="text-right">
                                <?php if (($diag['preferred_engine'] ?? '') === 'git'): ?>
                                    <strong style="color:var(--accent);"><i class="bi bi-git"></i> Git CLI (Tercepat)</strong>
                                <?php elseif (($diag['preferred_engine'] ?? '') === 'zip'): ?>
                                    <strong style="color:#059669;"><i class="bi bi-file-earmark-zip"></i> Pure-PHP ZIP (Tanpa
                                        SSH)</strong>
                                <?php else: ?>
                                    <strong style="color:var(--error);"><i class="bi bi-exclamation-octagon"></i> Perlu
                                        Penyesuaian
                                        Izin</strong>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div
                    style="background:var(--field); border-radius:6px; padding:10px 12px; font-size:0.75rem; color:var(--text-3); line-height:1.4;">
                    <i class="bi bi-shield-check" style="color:var(--success);"></i> <strong>Jaminan Keamanan Data:</strong>
                    Pembaruan kode <strong>tidak akan pernah</strong> menimpa berkas <code>.env</code> (koneksi database),
                    folder
                    berkas unggahan <code>public/uploads/</code>, maupun log transaksi <code>writable/</code>.
                </div>
            </div>

            <!-- KONFIGURASI GITHUB REPOSITORY -->
            <div class="card" style="margin-bottom:0;">
                <h3 style="font-size:1rem; font-weight:800; margin-bottom:14px; display:flex; align-items:center; gap:8px;">
                    <i class="bi bi-sliders" style="color:var(--accent);"></i> Konfigurasi Repositori GitHub
                </h3>

                <form action="<?= site_url('system-update/save-config') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label class="form-label">Repositori GitHub (Owner/Repo) <span
                                style="color:var(--error);">*</span></label>
                        <input type="text" name="github_repo" class="form-control"
                            value="<?= esc($diag['github_repo'] ?? 'rullyperdhana/pwpayroll') ?>" required
                            placeholder="Contoh: rullyperdhana/pwpayroll">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Branch Target <span style="color:var(--error);">*</span></label>
                        <input type="text" name="github_branch" class="form-control"
                            value="<?= esc($diag['github_branch'] ?? 'main') ?>" required placeholder="Contoh: main">
                    </div>

                    <div class="form-group">
                        <label class="form-label">GitHub Personal Access Token (PAT) <span
                                style="font-size:0.75rem; color:var(--text-3);">(Opsional)</span></label>
                        <input type="password" name="github_token" class="form-control"
                            placeholder="<?= !empty($diag['has_token']) ? 'Token telah tersimpan (Biarkan kosong jika tidak diubah)' : 'Wajib diisi jika repositori bersifat Private (github_pat_...)' ?>"
                            autocomplete="off">
                        <div style="font-size:0.72rem; color:var(--text-3); margin-top:3px;">
                            Hanya diperlukan jika repository GitHub di-setting <strong>Private</strong> atau untuk
                            meningkatkan batas
                            kuota request GitHub API.
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Secret Key Webhook</label>
                        <div style="display:flex; gap:6px;">
                            <input type="text" name="github_webhook_secret" id="inp_webhook_secret" class="form-control"
                                value="<?= esc($diag['webhook_secret'] ?? '') ?>" required readonly
                                style="font-family:monospace; background:var(--field);">
                            <button type="button" class="btn btn-secondary" onclick="copyWebhookSecret()"
                                title="Salin Secret"><i class="bi bi-clipboard"></i></button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary"
                        style="width:100%; font-weight:700; justify-content:center;">
                        <i class="bi bi-check2-circle"></i> Simpan Konfigurasi GitHub
                    </button>
                </form>
            </div>
        </div>

        <!-- OTOMASI GITHUB WEBHOOK (AUTO DEPLOY SAAT GIT PUSH) -->
        <div class="card" style="border-left:4px solid #3B82F6;">
            <div
                style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px; flex-wrap:wrap; gap:10px;">
                <div>
                    <h3
                        style="font-size:1rem; font-weight:800; margin:0 0 4px 0; color:#1D4ED8; display:flex; align-items:center; gap:8px;">
                        <i class="bi bi-arrow-repeat"></i> Otomasi Penuh: Update Otomatis saat Anda Melakukan "git push"
                    </h3>
                    <div style="font-size:0.83rem; color:var(--text-2);">
                        Anda tidak perlu membuka aplikasi untuk mengupdate! Cukup pasang <strong>GitHub Webhook</strong>
                        sekali saja,
                        maka setiap kali Anda melakukan <code>git push origin main</code> dari laptop, server VPS akan
                        memperbarui
                        dirinya sendiri seketika.
                    </div>
                </div>
                <span class="badge badge-info" style="font-weight:700;">Zero-Click Deployment</span>
            </div>

            <div
                style="background:var(--field); border:1px solid var(--border); border-radius:8px; padding:14px; margin-bottom:14px;">
                <div class="grid-2" style="gap:14px;">
                    <div>
                        <label
                            style="font-size:0.76rem; font-weight:700; color:var(--text-3); display:block; margin-bottom:4px;">1.
                            PAYLOAD URL (Masukkan di GitHub):</label>
                        <div style="display:flex; gap:6px;">
                            <input type="text" id="inp_webhook_url" class="form-control"
                                value="<?= esc($webhookUrl ?? site_url('system-update/webhook')) ?>" readonly
                                style="font-family:monospace; font-size:0.8rem; background:#fff;">
                            <button type="button" class="btn btn-sm btn-secondary" onclick="copyWebhookUrl()"><i
                                    class="bi bi-clipboard"></i> Salin</button>
                        </div>
                    </div>
                    <div>
                        <label
                            style="font-size:0.76rem; font-weight:700; color:var(--text-3); display:block; margin-bottom:4px;">2.
                            SECRET (Masukkan di GitHub):</label>
                        <div style="display:flex; gap:6px;">
                            <input type="text" id="inp_webhook_secret_display" class="form-control"
                                value="<?= esc($diag['webhook_secret'] ?? '') ?>" readonly
                                style="font-family:monospace; font-size:0.8rem; background:#fff;">
                            <button type="button" class="btn btn-sm btn-secondary" onclick="copyWebhookSecret()"><i
                                    class="bi bi-clipboard"></i> Salin</button>
                        </div>
                    </div>
                </div>
            </div>

            <div style="font-size:0.8rem; color:var(--text-2); line-height:1.6;">
                <strong>Langkah Pemasangan di GitHub (Hanya 1 Menit):</strong>
                <ol style="margin:6px 0 0 18px; padding:0;">
                    <li>Buka repository Anda di GitHub:
                        <code>https://github.com/<?= esc($diag['github_repo'] ?? 'rullyperdhana/pwpayroll') ?></code>
                    </li>
                    <li>Klik menu <strong>Settings</strong> &rarr; pilih <strong>Webhooks</strong> di bilah navigasi kiri
                        &rarr;
                        klik tombol <strong>Add webhook</strong>.</li>
                    <li>Tempelkan <strong>Payload URL</strong> dan <strong>Secret</strong> di atas.</li>
                    <li>Pada opsi <em>Content type</em>, pilih <strong>application/json</strong>.</li>
                    <li>Pada bagian <em>Which events would you like to trigger this webhook?</em>, pilih <strong>Just the
                            push
                            event</strong>.</li>
                    <li>Pastikan kotak centang <strong>Active</strong> tercentang, lalu klik <strong>Add webhook</strong>.
                        Selesai!
                    </li>
                </ol>
            </div>
        </div>

        <!-- PEMULIHAN & ROLLBACK VERSI APLIKASI -->
        <div class="card" style="border:1px solid #f59e0b; border-left:5px solid #f59e0b; margin-top:20px;">
            <div
                style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
                <div>
                    <h3 style="font-size:1.05rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px;">
                        <i class="bi bi-arrow-counterclockwise" style="color:#d97706;"></i> Pemulihan &amp; Rollback ke
                        Versi
                        Sebelumnya
                    </h3>
                    <div style="font-size:0.8rem; color:var(--text-3); margin-top:3px;">
                        Apabila pembaruan terbaru mengalami kendala/bug, pulihkan kode aplikasi ke snapshot lokal sebelum
                        update atau
                        pilih commit GitHub sebelumnya tanpa mengganggu database &amp; <code>.env</code>.
                    </div>
                </div>
                <span class="badge badge-warning">Auto-Snapshot Aktif</span>
            </div>

            <div class="grid-2" style="gap:18px; align-items:start;">
                <!-- Snapshot Backup Lokal -->
                <div style="background:var(--field); border:1px solid var(--border); border-radius:8px; padding:14px;">
                    <div style="font-weight:700; font-size:0.88rem; margin-bottom:8px;">
                        <i class="bi bi-archive" style="color:var(--accent);"></i> Snapshot Lokal Otomatis (Maks. 5 Terbaru)
                    </div>
                    <?php if (empty($codeBackups)): ?>
                        <div style="font-size:0.8rem; color:var(--text-3); padding:10px 0;">
                            Belum ada snapshot lokal. Snapshot akan otomatis dibuat setiap kali Anda menjalankan update mulai
                            versi ini.
                        </div>
                    <?php else: ?>
                        <div class="table-wrap">
                            <table class="table" style="font-size:0.78rem; margin:0;">
                                <thead>
                                    <tr>
                                        <th>Snapshot</th>
                                        <th>Waktu</th>
                                        <th class="text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($codeBackups as $bk): ?>
                                        <tr>
                                            <td>
                                                <code style="font-size:0.74rem;"><?= esc($bk['filename']) ?></code>
                                                <div style="font-size:0.7rem; color:var(--text-3);"><?= esc($bk['size_mb']) ?> MB
                                                </div>
                                            </td>
                                            <td style="white-space:nowrap;"><?= esc($bk['created_at']) ?></td>
                                            <td class="text-right">
                                                <form action="<?= site_url('system-update/rollback-local') ?>" method="post"
                                                    style="margin:0;"
                                                    onsubmit="return confirm('Pulihkan kode aplikasi ke snapshot <?= esc($bk['filename']) ?>?');">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="filename" value="<?= esc($bk['filename']) ?>">
                                                    <button type="submit" class="btn btn-sm btn-warning"
                                                        style="padding:4px 10px; font-size:0.74rem;">
                                                        <i class="bi bi-arrow-counterclockwise"></i> Rollback
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Rollback ke Commit GitHub Sebelumnya -->
                <div style="background:var(--field); border:1px solid var(--border); border-radius:8px; padding:14px;">
                    <div style="font-weight:700; font-size:0.88rem; margin-bottom:8px;">
                        <i class="bi bi-github" style="color:var(--text);"></i> Rollback ke Commit GitHub Sebelumnya
                        (Pure-PHP ZIP)
                    </div>

                    <form action="<?= site_url('system-update/rollback-commit') ?>" method="post"
                        style="display:flex; gap:6px; margin-bottom:10px;"
                        onsubmit="return confirm('Unduh & terapkan kode dari commit GitHub ini?');">
                        <?= csrf_field() ?>
                        <input type="text" name="commit_hash" class="form-control"
                            placeholder="Tempel hash commit (misal: 7c850d8)..." required
                            style="font-family:monospace; font-size:0.8rem;">
                        <button type="submit" class="btn btn-sm btn-warning" style="white-space:nowrap;">
                            <i class="bi bi-cloud-arrow-down"></i> Terapkan
                        </button>
                    </form>

                    <?php if (!empty($recentCommits)): ?>
                        <div style="max-height:220px; overflow-y:auto;">
                            <table class="table" style="font-size:0.76rem; margin:0;">
                                <tbody>
                                    <?php foreach ($recentCommits as $cm): ?>
                                        <tr>
                                            <td>
                                                <code><?= esc($cm['short_hash']) ?></code>
                                                <div style="font-weight:600; color:var(--text);"><?= esc($cm['message']) ?></div>
                                                <div style="font-size:0.69rem; color:var(--text-3);"><?= esc($cm['date']) ?></div>
                                            </td>
                                            <td class="text-right" style="vertical-align:middle;">
                                                <form action="<?= site_url('system-update/rollback-commit') ?>" method="post"
                                                    style="margin:0;"
                                                    onsubmit="return confirm('Rollback ke commit <?= esc($cm['short_hash']) ?> (<?= esc(addslashes($cm['message'])) ?>)?');">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="commit_hash" value="<?= esc($cm['hash']) ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-warning"
                                                        style="padding:3px 8px; font-size:0.72rem;">
                                                        Pilih
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div style="font-size:0.76rem; color:var(--text-3);">
                            Daftar commit tidak termuat (periksa koneksi/token GitHub), namun Anda tetap dapat menempelkan hash
                            commit
                            secara manual di atas.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- ==========================================================================
     TAB 5: BACKUP, RESET DATA DUMMY & INFO SISTEM
     ========================================================================== -->
<div class="settings-tab-pane <?= $curTab === 'system' ? 'active' : '' ?>" id="pane-system">
    <div class="grid-2" style="align-items:start; margin-bottom:20px;">
        <!-- Informasi Versi & Lingkungan -->
        <div class="card" style="margin-bottom:0;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                <h3 style="font-size:1rem; font-weight:700; margin:0;"><i class="bi bi-info-circle-fill"
                        style="color:var(--accent);"></i> Informasi Versi &amp; Lingkungan Sistem</h3>
                <span class="badge badge-success" style="font-size:0.75rem;"><i class="bi bi-check-circle"></i> Versi
                    Stabil</span>
            </div>
            <div class="table-responsive">
                <table class="table" style="margin-bottom:0;">
                    <tbody>
                        <tr>
                            <td style="font-weight:600; width:42%;">Versi Aplikasi</td>
                            <td>
                                <strong>PW-PAYROLL <?= app_version() ?></strong>
                                <span class="text-muted"
                                    style="font-size:0.8rem; margin-left:4px;">(<?= app_codename() ?>)</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;">Tanggal Rilis / Build</td>
                            <td><?= app_build_date() ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;">Framework &amp; Runtime</td>
                            <td>CodeIgniter <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?> (PHP
                                <?= esc(PHP_VERSION) ?>)
                            </td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;">Database Engine</td>
                            <td>MySQL 8.0+ (InnoDB)</td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;">Catatan Rilis</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-secondary"
                                    onclick="document.getElementById('modalChangelog').style.display='flex'">
                                    <i class="bi bi-journal-text"></i> Buka Catatan Versi (Changelog)
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pencadangan Database Mandiri -->
        <div class="card" style="border-left:4px solid #10b981; margin-bottom:0;">
            <h3 style="font-size:1rem; font-weight:700; margin:0 0 8px 0; display:flex; align-items:center; gap:8px;">
                <i class="bi bi-database-down" style="color:#10b981;"></i> 1. Pencadangan Mandiri (Backup Database .sql)
            </h3>
            <p style="font-size:0.83rem; color:var(--text-2); line-height:1.55; margin-bottom:16px;">
                Unduh salinan lengkap seluruh struktur tabel dan isi data (<code>CREATE TABLE</code> &amp;
                <code>INSERT INTO</code>) dalam format berkas standar SQL (<code>.sql</code>). <strong>Sangat disarankan
                    mengunduh backup terlebih dahulu sebelum melakukan penghapusan data dummy di bawah.</strong>
            </p>
            <?php if ($canAction('export', 'settings')): ?>
            <a href="<?= site_url('settings/backup-db') ?>" class="btn btn-success"
                style="width:100%; justify-content:center; font-weight:700; padding:11px 18px;">
                <i class="bi bi-cloud-arrow-down-fill"></i> Download Full Backup Database (.sql)
            </a>
            <?php endif; ?>

            <?php if (!empty($isSuper)): ?>
                <div style="margin-top:16px; padding-top:14px; border-top:1px dashed var(--border);">
                    <div
                        style="font-weight:700; font-size:0.86rem; color:var(--text); margin-bottom:6px; display:flex; align-items:center; gap:6px;">
                        <i class="bi bi-database-up" style="color:var(--warning);"></i> Pulihkan Database (Restore dari File
                        .sql /
                        .zip)
                    </div>
                    <div style="font-size:0.76rem; color:var(--text-3); margin-bottom:10px; line-height:1.45;">
                        Unggah berkas <code>.sql</code> hasil backup di atas (atau arsip <code>.zip</code> yang berisi
                        <code>.sql</code>). Sistem otomatis membuat snapshot pengaman sebelum menimpa database.
                    </div>
                    <form action="<?= site_url('settings/restore-db') ?>" method="post" enctype="multipart/form-data"
                        onsubmit="return confirm('PERHATIAN: Seluruh data database saat ini akan ditimpa dengan isi berkas backup yang Anda unggah. Lanjutkan proses Restore Database?');">
                        <?= csrf_field() ?>
                        <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                            <input type="file" name="sql_file" class="form-control" accept=".sql,.zip" required
                                style="flex:1; min-width:200px;">
                            <button type="submit" class="btn btn-warning" style="font-weight:700; white-space:nowrap;">
                                <i class="bi bi-arrow-counterclockwise"></i> Restore Database
                            </button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($isSuper)): ?>
        <?php $cs = $cleanerStats ?? []; ?>
        <!-- PANEL PEMBERSIHAN & RESET DATA UJI COBA / DUMMY -->
        <div class="card" style="border-left:4px solid #EF4444;">
            <div
                style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                <div>
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                        <h3
                            style="font-size:1.05rem; font-weight:800; margin:0; color:#B91C1C; display:flex; align-items:center; gap:8px;">
                            <i class="bi bi-trash3-fill"></i> 2. Pembersihan &amp; Reset Data Uji Coba / Dummy (Siap
                            Produksi)
                        </h3>
                        <span class="badge badge-danger" style="font-size:0.72rem; text-transform:uppercase;">Khusus Admin /
                            Superadmin</span>
                    </div>
                    <p style="font-size:0.83rem; color:var(--text-2); margin:0; line-height:1.5;">
                        Gunakan fitur ini setelah tahap uji coba (UAT) selesai untuk mengosongkan data simulasi/dummy secara
                        selektif
                        maupun menyeluruh sebelum menginput data riil.
                    </p>
                </div>

                <!-- Tombol Preset Cepat -->
                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                    <button type="button" class="btn btn-sm btn-secondary" onclick="applyCleanerPreset('transactions')"
                        title="Hanya hapus pengajuan Gaji, THR, G13 & Susulan (Data Pegawai tetap utuh)">
                        <i class="bi bi-receipt"></i> Preset: Hanya Transaksi Gaji
                    </button>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="applyCleanerPreset('employees')"
                        title="Hapus Transaksi Gaji + Data Pegawai (Siap Import Excel Pegawai Baru)">
                        <i class="bi bi-people"></i> Preset: Transaksi + Pegawai
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="applyCleanerPreset('full')"
                        title="Centang semua data operasional dummy untuk persiapan Go-Live">
                        <i class="bi bi-stars"></i> Preset: Bersihkan Semua Data Dummy
                    </button>
                </div>
            </div>

            <!-- Info Data Master yang Diproteksi -->
            <div
                style="background:#EFF6FF; border:1px solid #BFDBFE; border-radius:8px; padding:12px 14px; margin-bottom:18px; font-size:0.81rem; color:#1E3A8A; line-height:1.5;">
                <i class="bi bi-shield-lock-fill" style="color:#2563EB;"></i> <strong>Data Referensi Sistem yang Dijamin
                    Tetap
                    Utuh (Tidak Dihapus):</strong>
                Struktur <strong>110 Master SKPD &amp; UPTD Pemprov Kalsel</strong> (<code>skpd</code>), <strong>Master Kode
                    Rekening Kegiatan &amp; Sub-Kegiatan APBD</strong> (<code>kegiatan</code> &amp;
                <code>sub_kegiatan</code>),
                <strong>Pengaturan Sistem &amp; Matriks RBAC</strong>, serta <strong>Akun Superadmin / Admin</strong> tidak
                akan
                pernah dihapus sehingga aplikasi langsung siap digunakan.
            </div>

            <form action="<?= site_url('settings/purge-dummy-data') ?>" method="post" id="formPurgeDummy"
                onsubmit="return confirmPurgeSubmit();">
                <?= csrf_field() ?>

                <div class="grid-2" style="gap:14px; margin-bottom:16px;">
                    <!-- Kategori 1: Transaksi & Realisasi Penggajian -->
                    <label
                        style="display:flex; align-items:flex-start; gap:12px; padding:14px; background:var(--field); border:1px solid var(--border); border-radius:8px; cursor:pointer;">
                        <input type="checkbox" name="categories[]" value="payroll_transactions" class="chk-cleaner"
                            style="margin-top:3px; transform:scale(1.15);">
                        <div style="flex:1;">
                            <div
                                style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:4px;">
                                <strong style="font-size:0.9rem; color:var(--text);">1. Transaksi &amp; Realisasi
                                    Penggajian</strong>
                                <span class="badge badge-info" style="font-size:0.72rem;">
                                    <?= number_format((int) ($cs['payroll_transactions']['total'] ?? 0), 0, ',', '.') ?>
                                    Dokumen /
                                    <?= number_format((int) ($cs['payroll_transactions']['total_detail'] ?? 0), 0, ',', '.') ?>
                                    Baris
                                </span>
                            </div>
                            <div style="font-size:0.77rem; color:var(--text-3); line-height:1.45;">
                                Menghapus seluruh daftar Gaji Bulanan
                                (<?= (int) ($cs['payroll_transactions']['payment'] ?? 0) ?>), THR
                                (<?= (int) ($cs['payroll_transactions']['thr'] ?? 0) ?>), Gaji Ke-13
                                (<?= (int) ($cs['payroll_transactions']['gaji13'] ?? 0) ?>), Gaji Susulan
                                (<?= (int) ($cs['payroll_transactions']['susulan'] ?? 0) ?>), Log WA, serta ceklist SP2D PPPK-PW terkait.
                            </div>
                        </div>
                    </label>

                    <!-- Kategori 1b: Verifikasi & Ceklist Berkas SP2D (/verifikasi-sp2d) -->
                    <label
                        style="display:flex; align-items:flex-start; gap:12px; padding:14px; background:var(--field); border:1px solid var(--border); border-radius:8px; cursor:pointer;">
                        <input type="checkbox" name="categories[]" value="verifikasi_sp2d" class="chk-cleaner"
                            style="margin-top:3px; transform:scale(1.15);">
                        <div style="flex:1;">
                            <div
                                style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:4px;">
                                <strong style="font-size:0.9rem; color:var(--text);">Verifikasi &amp; Ceklist Berkas SP2D
                                    (<code>/verifikasi-sp2d</code>)</strong>
                                <span class="badge badge-info" style="font-size:0.72rem;">
                                    <?= number_format((int) ($cs['verifikasi_sp2d']['total'] ?? 0), 0, ',', '.') ?>
                                    Rekord
                                </span>
                            </div>
                            <div style="font-size:0.77rem; color:var(--text-3); line-height:1.45;">
                                Menghapus seluruh hasil Ceklist Verifikator &amp; Rekap SPM PPPK-PW
                                (<?= (int) ($cs['verifikasi_sp2d']['pppk_pw'] ?? 0) ?>) serta Upload Nilai Dasar eksternal
                                PNS, PPPK Penuh, KD/WKD &amp; TPP
                                (<?= (int) ($cs['verifikasi_sp2d']['external'] ?? 0) ?>).
                            </div>
                        </div>
                    </label>

                    <!-- Kategori 2: Perencanaan Anggaran & Pagu RKA -->
                    <label
                        style="display:flex; align-items:flex-start; gap:12px; padding:14px; background:var(--field); border:1px solid var(--border); border-radius:8px; cursor:pointer;">
                        <input type="checkbox" name="categories[]" value="budget_planning" class="chk-cleaner"
                            style="margin-top:3px; transform:scale(1.15);">
                        <div style="flex:1;">
                            <div
                                style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:4px;">
                                <strong style="font-size:0.9rem; color:var(--text);">2. Perencanaan Anggaran &amp; Pagu
                                    RKA</strong>
                                <span class="badge badge-info" style="font-size:0.72rem;">
                                    <?= number_format((int) ($cs['budget_planning']['total'] ?? 0), 0, ',', '.') ?> Baris
                                </span>
                            </div>
                            <div style="font-size:0.77rem; color:var(--text-3); line-height:1.45;">
                                Menghapus Kertas Kerja Perencanaan Anggaran
                                (<?= (int) ($cs['budget_planning']['perencanaan'] ?? 0) ?>)
                                dan Penetapan Pagu RKA Sub-Kegiatan SKPD
                                (<?= (int) ($cs['budget_planning']['rka'] ?? 0) ?>).
                            </div>
                        </div>
                    </label>

                    <!-- Kategori 3: Data Pegawai & Riwayat SDM -->
                    <label
                        style="display:flex; align-items:flex-start; gap:12px; padding:14px; background:var(--field); border:1px solid var(--border); border-radius:8px; cursor:pointer;">
                        <input type="checkbox" name="categories[]" value="employees_data" class="chk-cleaner"
                            style="margin-top:3px; transform:scale(1.15);">
                        <div style="flex:1;">
                            <div
                                style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:4px;">
                                <strong style="font-size:0.9rem; color:var(--text);">3. Master Data Pegawai &amp; Riwayat
                                    SDM</strong>
                                <span class="badge badge-warning" style="font-size:0.72rem;">
                                    <?= number_format((int) ($cs['employees_data']['pegawai'] ?? 0), 0, ',', '.') ?> Pegawai
                                </span>
                            </div>
                            <div style="font-size:0.77rem; color:var(--text-3); line-height:1.45;">
                                Menghapus Master Pegawai PPPK-PW, Riwayat Mutasi
                                (<?= (int) ($cs['employees_data']['mutasi'] ?? 0) ?>),
                                Log Koreksi NIP (<?= (int) ($cs['employees_data']['nip_logs'] ?? 0) ?>), Pengajuan Rekening
                                (<?= (int) ($cs['employees_data']['bank_subm'] ?? 0) ?>), dan Akun Portal Pegawai.
                            </div>
                        </div>
                    </label>

                    <!-- Kategori 3b: Log Riwayat Mutasi & Perubahan Status (Terpisah) -->
                    <label
                        style="display:flex; align-items:flex-start; gap:12px; padding:14px; background:var(--field); border:1px solid var(--border); border-radius:8px; cursor:pointer;">
                        <input type="checkbox" name="categories[]" value="mutasi_logs" class="chk-cleaner"
                            style="margin-top:3px; transform:scale(1.15);">
                        <div style="flex:1;">
                            <div
                                style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:4px;">
                                <strong style="font-size:0.9rem; color:var(--text);">Log Riwayat Mutasi &amp; Perubahan Status
                                    (<code>/mutasi</code>)</strong>
                                <span class="badge badge-info" style="font-size:0.72rem;">
                                    <?= number_format((int) ($cs['mutasi_logs']['total'] ?? 0), 0, ',', '.') ?> Riwayat
                                </span>
                            </div>
                            <div style="font-size:0.77rem; color:var(--text-3); line-height:1.45;">
                                Mengosongkan catatan Log Riwayat Mutasi &amp; Perubahan Status Pegawai
                                (<code>riwayat_mutasi_pegawai</code>) secara terpisah tanpa menghapus Master Data Pegawai.
                            </div>
                        </div>
                    </label>

                    <!-- Kategori 4: Pejabat Penandatangan & PPTK -->
                    <label
                        style="display:flex; align-items:flex-start; gap:12px; padding:14px; background:var(--field); border:1px solid var(--border); border-radius:8px; cursor:pointer;">
                        <input type="checkbox" name="categories[]" value="signatories_settings" class="chk-cleaner"
                            style="margin-top:3px; transform:scale(1.15);">
                        <div style="flex:1;">
                            <div
                                style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:4px;">
                                <strong style="font-size:0.9rem; color:var(--text);">4. Pejabat Penandatangan &amp; PPTK
                                    SKPD</strong>
                                <span class="badge badge-info" style="font-size:0.72rem;">
                                    <?= number_format((int) ($cs['signatories_settings']['total'] ?? 0), 0, ',', '.') ?>
                                    Data
                                </span>
                            </div>
                            <div style="font-size:0.77rem; color:var(--text-3); line-height:1.45;">
                                Menghapus daftar Pejabat PPTK (<?= (int) ($cs['signatories_settings']['pptk'] ?? 0) ?>)
                                serta konfigurasi
                                Kop Surat &amp; Nama Kepala/Bendahara SKPD
                                (<?= (int) ($cs['signatories_settings']['report'] ?? 0) ?>).
                            </div>
                        </div>
                    </label>

                    <!-- Kategori 5: Akun Operator & Koordinator SKPD -->
                    <label
                        style="display:flex; align-items:flex-start; gap:12px; padding:14px; background:var(--field); border:1px solid var(--border); border-radius:8px; cursor:pointer;">
                        <input type="checkbox" name="categories[]" value="operator_users" class="chk-cleaner"
                            style="margin-top:3px; transform:scale(1.15);">
                        <div style="flex:1;">
                            <div
                                style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:4px;">
                                <strong style="font-size:0.9rem; color:var(--text);">5. Akun Operator &amp; Koordinator
                                    SKPD</strong>
                                <span class="badge badge-info" style="font-size:0.72rem;">
                                    <?= number_format((int) ($cs['operator_users']['total'] ?? 0), 0, ',', '.') ?> Akun
                                </span>
                            </div>
                            <div style="font-size:0.77rem; color:var(--text-3); line-height:1.45;">
                                Menghapus akun pengguna dummy berstatus Operator &amp; Koordinator SKPD. <strong>Akun
                                    Superadmin, Admin &amp; Verifikator BPKAD tetap aman dipertahankan.</strong>
                            </div>
                        </div>
                    </label>

                    <!-- Kategori 6: Log Audit & Riwayat Keamanan -->
                    <label
                        style="display:flex; align-items:flex-start; gap:12px; padding:14px; background:var(--field); border:1px solid var(--border); border-radius:8px; cursor:pointer;">
                        <input type="checkbox" name="categories[]" value="security_logs" class="chk-cleaner"
                            style="margin-top:3px; transform:scale(1.15);">
                        <div style="flex:1;">
                            <div
                                style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:4px;">
                                <strong style="font-size:0.9rem; color:var(--text);">6. Log Audit Trail &amp; Riwayat
                                    Login</strong>
                                <span class="badge badge-info" style="font-size:0.72rem;">
                                    <?= number_format((int) ($cs['security_logs']['total'] ?? 0), 0, ',', '.') ?> Log
                                </span>
                            </div>
                            <div style="font-size:0.77rem; color:var(--text-3); line-height:1.45;">
                                Mengosongkan rekam jejak Audit Trail
                                (<?= number_format((int) ($cs['security_logs']['audit'] ?? 0), 0, ',', '.') ?>) dan catatan
                                percobaan
                                login selama masa uji coba.
                            </div>
                        </div>
                    </label>
                </div>

                <!-- Opsi Bersihkan Berkas Fisik Unggahan -->
                <div
                    style="background:var(--field); border:1px solid var(--border); border-radius:8px; padding:12px 14px; margin-bottom:18px;">
                    <label
                        style="display:flex; align-items:center; gap:10px; cursor:pointer; font-size:0.85rem; font-weight:600; color:var(--text);">
                        <input type="checkbox" name="clean_uploaded_files" id="chk_clean_files" value="1"
                            style="transform:scale(1.15);">
                        <span>Hapus juga berkas fisik dokumen dummy yang telah diunggah (<code>uploads/sk_pensiun</code>,
                            <code>uploads/sk_nip</code>, <code>uploads/buku_tabungan</code>) — <em>Logo Daerah tetap
                                aman</em></span>
                    </label>
                </div>

                <!-- Kotak Konfirmasi Pengaman Berlapis -->
                <div
                    style="background:#FEF2F2; border:1px solid #FECACA; border-radius:8px; padding:16px; display:flex; align-items:flex-end; justify-content:space-between; flex-wrap:wrap; gap:16px;">
                    <div style="flex:1; min-width:260px;">
                        <label class="form-label"
                            style="color:#991B1B; font-weight:800; font-size:0.84rem; margin-bottom:6px;">
                            <i class="bi bi-shield-lock-fill"></i> Konfirmasi Keamanan: Masukkan Kode Otorisasi <span
                                style="color:var(--error);">*</span>
                        </label>
                        <input type="password" name="confirm_text" id="inp_confirm_purge" class="form-control"
                            placeholder="Masukkan Kode Otorisasi..." required autocomplete="new-password"
                            style="border-color:#FCA5A5; font-weight:800; letter-spacing:2px;">
                    </div>
                    <div>
                        <button type="submit" class="btn btn-danger"
                            style="padding:11px 22px; font-weight:800; font-size:0.9rem;">
                            <i class="bi bi-trash3-fill"></i> Eksekusi Penghapusan Data Terpilih
                        </button>
                    </div>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<!-- ==========================================================================
     TAB 6: BUKU MANUAL PROBIS, SOP & CATATAN OPERASIONAL ADMIN
     ========================================================================== -->
<div class="settings-tab-pane <?= $curTab === 'manual' ? 'active' : '' ?>" id="pane-manual">

    <!-- 1. Catatan Operasional Internal Admin (Tersimpan di Database) -->
    <div class="card"
        style="margin-bottom:20px; border:1px solid rgba(139,92,246,.35); background:linear-gradient(180deg, rgba(139,92,246,.05) 0%, var(--surface) 100%);">
        <div
            style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
            <div style="display:flex; align-items:center; gap:10px;">
                <div
                    style="width:38px; height:38px; border-radius:10px; background:rgba(139,92,246,.14); color:#8b5cf6; display:grid; place-items:center; font-size:1.15rem;">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
                <div>
                    <h3 style="font-size:1rem; font-weight:800; margin:0; color:var(--text);">Catatan Operasional
                        Internal Admin
                        (Memo &amp; Pengingat Khusus)</h3>
                    <div style="font-size:0.78rem; color:var(--text-3);">Gunakan kolom ini untuk menyimpan catatan
                        internal admin,
                        jadwal rekonsiliasi BPKAD/BKD, atau SOP khusus daerah langsung di dalam aplikasi.</div>
                </div>
            </div>
            <button type="button" class="btn btn-secondary" style="font-size:0.78rem; padding:6px 12px;"
                onclick="toggleAdminNotesForm()">
                <i class="bi bi-pencil-square"></i> Ubah / Sembunyikan Catatan
            </button>
        </div>

        <?php $adminNotesVal = trim((string) ($settings['admin_manual_notes'] ?? '')); ?>
        <?php if ($adminNotesVal !== ''): ?>
            <div id="adminNotesDisplay"
                style="background:var(--surface); border:1px solid var(--border); border-left:4px solid #8b5cf6; border-radius:8px; padding:12px 16px; font-size:0.85rem; line-height:1.6; color:var(--text); white-space:pre-wrap; margin-bottom:10px;">
                <?= esc($adminNotesVal) ?>
            </div>
        <?php else: ?>
            <div id="adminNotesDisplay"
                style="font-size:0.82rem; color:var(--text-3); font-style:italic; margin-bottom:8px;">
                Belum ada catatan khusus yang disimpan. Klik "Ubah / Sembunyikan Catatan" untuk menambahkan catatan internal
                admin.</div>
        <?php endif; ?>

        <form action="<?= site_url('settings/save') ?>" method="post" id="adminNotesForm"
            style="display:<?= $adminNotesVal === '' ? 'block' : 'none' ?>; margin-top:10px;">
            <?= csrf_field() ?>
            <input type="hidden" name="active_tab" value="manual">
            <div class="form-group" style="margin-bottom:10px;">
                <textarea name="admin_manual_notes" class="form-control" rows="4"
                    placeholder="Tuliskan catatan penting admin di sini (misal: Jadwal Cut-Off pengajuan gaji tiap tanggal 25, kontak PIC Bank Kalsel, dsb)..."><?= esc($adminNotesVal) ?></textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="submit" class="btn btn-primary" style="font-size:0.82rem; padding:7px 16px;">
                    <i class="bi bi-save2"></i> Simpan Catatan Admin
                </button>
            </div>
        </form>
    </div>

    <!-- 2. Toolbar Pemilih Dokumen, Pencarian Cepat & Cetak -->
    <div class="card" style="margin-bottom:20px; padding:16px 20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
            <!-- Pemilih Dokumen -->
            <div style="display:flex; gap:8px; flex-wrap:wrap;" role="tablist">
                <button type="button" class="doc-subtab-btn active" id="btn-doc-probis"
                    onclick="switchManualDoc('probis')">
                    <i class="bi bi-book-half"></i> Buku Manual PROBIS &amp; SOP Lengkap
                    <span class="badge"
                        style="font-size:0.65rem; background:rgba(255,255,255,.2); color:inherit;"><?= esc((string) ($manualBook['size_kb'] ?? 0)) ?>
                        KB</span>
                </button>
                <button type="button" class="doc-subtab-btn" id="btn-doc-readme" onclick="switchManualDoc('readme')">
                    <i class="bi bi-file-earmark-code"></i> Dokumentasi Teknis (README)
                    <span class="badge"
                        style="font-size:0.65rem; background:var(--field); color:var(--text-3);"><?= esc((string) ($readmeDoc['size_kb'] ?? 0)) ?>
                        KB</span>
                </button>
                <button type="button" class="doc-subtab-btn" id="btn-doc-changelog"
                    onclick="switchManualDoc('changelog')">
                    <i class="bi bi-clock-history"></i> Riwayat Pembaruan (CHANGELOG)
                    <span class="badge"
                        style="font-size:0.65rem; background:var(--field); color:var(--text-3);"><?= esc((string) ($changelogDoc['size_kb'] ?? 0)) ?>
                        KB</span>
                </button>
            </div>

            <!-- Pencarian & Tombol Cetak -->
            <div
                style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; flex:1; max-width:480px; justify-content:flex-end;">
                <div style="position:relative; flex:1; min-width:220px;">
                    <i class="bi bi-search"
                        style="position:absolute; left:11px; top:50%; transform:translateY(-50%); color:var(--text-3); font-size:0.85rem;"></i>
                    <input type="text" id="manualSearchInput" class="form-control"
                        placeholder="Cari bab, rumus PPh 21, BPJS, NIP, atau topik..."
                        style="padding-left:34px; font-size:0.82rem;" oninput="filterManualContent(this.value)">
                </div>
                <span id="manualSearchCount"
                    style="font-size:0.75rem; font-weight:700; color:var(--accent); display:none;"></span>
                <button type="button" class="btn btn-secondary" style="font-size:0.8rem; white-space:nowrap;"
                    onclick="printManualDocument()">
                    <i class="bi bi-printer"></i> Cetak / PDF
                </button>
            </div>
        </div>
    </div>

    <!-- 3. DOKUMEN 1: BUKU MANUAL PROBIS & SOP (MANUAL_BOOK_PROBIS.md) -->
    <div id="doc-view-probis" class="manual-doc-view">
        <div class="manual-layout">
            <!-- Daftar Isi Kiri (Sticky) -->
            <div class="card manual-toc-card">
                <div
                    style="font-size:0.78rem; font-weight:800; text-transform:uppercase; letter-spacing:0.5px; color:var(--accent); margin-bottom:10px; display:flex; align-items:center; gap:6px;">
                    <i class="bi bi-list-nested"></i> Daftar Isi Buku Manual
                </div>
                <div
                    style="font-size:0.72rem; color:var(--text-3); margin-bottom:10px; padding-bottom:8px; border-bottom:1px solid var(--border);">
                    Sumber: <code>MANUAL_BOOK_PROBIS.md</code><br>
                    Diperbarui: <?= esc($manualBook['updated_at'] ?? '-') ?>
                </div>
                <nav class="manual-toc-nav">
                    <?php foreach (($manualBook['toc'] ?? []) as $item): ?>
                        <a href="#<?= esc($item['id']) ?>" class="manual-toc-link toc-lv<?= (int) $item['level'] ?>">
                            <?= esc($item['text']) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </div>

            <!-- Isi Buku Manual Kanan -->
            <div class="card manual-reader-card" id="reader-body-probis">
                <?= $manualBook['html'] ?? '' ?>
            </div>
        </div>
    </div>

    <!-- 4. DOKUMEN 2: DOKUMENTASI TEKNIS & INSTALASI (README.md) -->
    <div id="doc-view-readme" class="manual-doc-view" style="display:none;">
        <div class="manual-layout">
            <div class="card manual-toc-card">
                <div
                    style="font-size:0.78rem; font-weight:800; text-transform:uppercase; letter-spacing:0.5px; color:var(--accent); margin-bottom:10px; display:flex; align-items:center; gap:6px;">
                    <i class="bi bi-list-nested"></i> Daftar Isi Teknis (README)
                </div>
                <div
                    style="font-size:0.72rem; color:var(--text-3); margin-bottom:10px; padding-bottom:8px; border-bottom:1px solid var(--border);">
                    Sumber: <code>README.md</code><br>
                    Diperbarui: <?= esc($readmeDoc['updated_at'] ?? '-') ?>
                </div>
                <nav class="manual-toc-nav">
                    <?php foreach (($readmeDoc['toc'] ?? []) as $item): ?>
                        <a href="#<?= esc($item['id']) ?>" class="manual-toc-link toc-lv<?= (int) $item['level'] ?>">
                            <?= esc($item['text']) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </div>

            <div class="card manual-reader-card" id="reader-body-readme">
                <?= $readmeDoc['html'] ?? '' ?>
            </div>
        </div>
    </div>

    <!-- 5. DOKUMEN 3: RIWAYAT PEMBARUAN LENGKAP (CHANGELOG.md) -->
    <div id="doc-view-changelog" class="manual-doc-view" style="display:none;">
        <div class="manual-layout">
            <div class="card manual-toc-card">
                <div
                    style="font-size:0.78rem; font-weight:800; text-transform:uppercase; letter-spacing:0.5px; color:var(--accent); margin-bottom:10px; display:flex; align-items:center; gap:6px;">
                    <i class="bi bi-list-nested"></i> Daftar Versi Rilis
                </div>
                <div
                    style="font-size:0.72rem; color:var(--text-3); margin-bottom:10px; padding-bottom:8px; border-bottom:1px solid var(--border);">
                    Sumber: <code>CHANGELOG.md</code><br>
                    Diperbarui: <?= esc($changelogDoc['updated_at'] ?? '-') ?>
                </div>
                <nav class="manual-toc-nav">
                    <?php foreach (($changelogDoc['toc'] ?? []) as $item): ?>
                        <a href="#<?= esc($item['id']) ?>" class="manual-toc-link toc-lv<?= (int) $item['level'] ?>">
                            <?= esc($item['text']) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </div>

            <div class="card manual-reader-card" id="reader-body-changelog">
                <?= $changelogDoc['html'] ?? '' ?>
            </div>
        </div>
    </div>

</div>

<!-- Modal Changelog / Catatan Versi -->
<div id="modalChangelog" class="modal-backdrop"
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:9999; align-items:center; justify-content:center; padding:20px;">
    <div
        style="background:var(--surface); border:1px solid var(--border); border-radius:14px; max-width:680px; width:100%; max-height:85vh; display:flex; flex-direction:column; box-shadow:var(--shadow-lg);">
        <div
            style="padding:18px 24px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:10px;">
                <div
                    style="width:36px; height:36px; border-radius:10px; background:var(--accent-soft); color:var(--accent); display:grid; place-items:center; font-size:1.1rem;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <h3 style="font-size:1.05rem; font-weight:800; margin:0;">Catatan Rilis &amp; Riwayat Versi
                        (Changelog)</h3>
                    <div style="font-size:0.75rem; color:var(--text-3);">Aplikasi PW-PAYROLL Pemprov Kalimantan Selatan
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-secondary btn-icon"
                onclick="document.getElementById('modalChangelog').style.display='none'">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div style="padding:24px; overflow-y:auto; flex:1; font-size:0.88rem; line-height:1.6;">
            <!-- Versi 2.33.10 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--accent); padding-left:14px;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.33.10</strong>
                    <span class="badge badge-success" style="font-size:0.7rem;">Rilis Terbaru</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">14 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Penguncian Edit 9 Atribut Pokok &amp; Unit Kerja Pegawai (<code>/pegawai</code>)</strong>: Membatasi perubahan <strong>Nama Lengkap (Beserta Gelar)</strong>, <strong>Tempat Lahir</strong>, <strong>Tanggal Lahir</strong>, <strong>Sumber Dana</strong>, <strong>Golongan / Ruang</strong>, <strong>Nama Jabatan</strong>, <strong>UPT / Bidang / Cabang Dinas</strong>, <strong>Satuan Kerja (Satker)</strong>, serta <strong>Tingkat Ijazah &amp; Pendidikan</strong> pada data pegawai terdaftar khusus hanya untuk <code>superadmin</code> (beserta pembatasan tombol &amp; aksi <strong>Ubah Sumber Dana Massal</strong>).</li>
                </ul>
            </div>

            <!-- Versi 2.33.9 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.33.9</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Pajak Manual</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">14 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Input Opsional Potongan Pajak Manual (<code>/pegawai</code>)</strong>: Menambahkan kolom kosong <strong>Potongan Pajak Manual (PPh 21)</strong> pada form pegawai. Jika dibiarkan kosong, pajak dihitung otomatis sesuai PPh 21 TER; jika diisi nominal, sistem menggunakan potongan pajak manual tersebut.</li>
                </ul>
            </div>

            <!-- Versi 2.33.8 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.33.8</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">RBAC Pajak</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">14 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Pembatasan Hitung Pajak TER Massal Khusus Superadmin (<code>/pegawai</code>)</strong>: Menyembunyikan tombol <strong>Hitung Pajak TER Massal</strong> bagi peran selain <code>superadmin</code> serta menegakkan validasi peran pada <code>PegawaiController::recalculateTaxBulk()</code>.</li>
                </ul>
            </div>

            <!-- Versi 2.33.7 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.33.7</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Cetak Per UPTD</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">14 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Pilihan Cetak Per UPTD, Jabatan &amp; Sumber Dana (<code>/pegawai/print</code>)</strong>: Menambahkan pilihan mode cetak (<em>Pisah Halaman per UPT</em> vs <em>Gabungan Semua</em>) serta filter <strong>UPT / Satker</strong>, <strong>Sumber Dana</strong>, dan <strong>Jabatan</strong> langsung di pratinjau cetak Data Pegawai, sambil tetap mempertahankan filter dari halaman <code>/pegawai</code>.</li>
                </ul>
            </div>

            <!-- Versi 2.33.6 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.33.6</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Fix Cetak Pegawai</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">14 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Perbaikan Error Cetak Daftar Pegawai (<code>/pegawai/print</code>)</strong>: Menambahkan <code>use App\Models\ReportSettingModel;</code> pada <code>PegawaiController.php</code> dan <code>@set_time_limit(120)</code> pada <code>printList()</code> agar fitur cetak A4 Landscape dapat berjalan normal tanpa error kelas tidak ditemukan atau <em>timeout</em> pada daftar besar.</li>
                </ul>
            </div>

            <!-- Versi 2.33.5 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.33.5</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Cetak Pegawai</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">14 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Fitur Cetak Daftar Data Pegawai A4 Landscape (<code>/pegawai/print</code>)</strong>: Menambahkan tombol <strong>Cetak Daftar (A4)</strong> pada halaman Data Pegawai (<code>/pegawai</code>) yang mengikuti filter aktif (SKPD, Status Keaktifan, Sumber Dana, Status NIK, pencarian) dan terlindungi hak akses <code>export</code>. Lengkap dengan Kop Surat SKPD, rekap total gaji, serta kolom tanda tangan resmi.</li>
                </ul>
            </div>

            <!-- Versi 2.33.4 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.33.4</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Reset Log Mutasi</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">14 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Kategori Pembersihan Log Riwayat Mutasi Terpisah (<code>/settings?tab=system</code>)</strong>: Menambahkan opsi kategori terpisah <strong>Log Riwayat Mutasi &amp; Perubahan Status (<code>/mutasi</code>)</strong> pada fitur Pembersihan &amp; Reset Data Uji Coba / Dummy (terlindungi validasi Kode Otorisasi Keamanan dinamis khusus Superadmin) sehingga catatan mutasi pada <code>riwayat_mutasi_pegawai</code> dapat dikosongkan tanpa menghapus Master Data Pegawai.</li>
                </ul>
            </div>

            <!-- Versi 2.33.3 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.33.3</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">RBAC UI Guards</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">14 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Sinkronisasi Tampilan Tombol Aksi dengan Matriks Hak Akses (RBAC UI Guards)</strong>: Menyembunyikan seluruh tombol aksi (<em>Tambah, Ubah, Hapus, Mutasi, Ekspor/Cetak, Verifikasi SP2D, Simpan Pengaturan, Backup</em>) secara otomatis pada seluruh modul apabila peran atau kustomisasi hak akses pengguna tidak mengizinkannya (contoh: tombol Hapus pada Data Pegawai, tombol Tambah/Edit/Hapus RKA, atau tombol Tambah/Verifikasi pada Verifikator tidak akan muncul bagi pengguna tanpa izin).</li>
                    <li><strong>Penyelarasan Backend Export Laporan SDM (<code>PegawaiController</code>)</strong>: Menambahkan pengecekan hak akses <code>export</code> pada rute cetak &amp; ekspor Excel Laporan SDM (<code>laporan-pegawai</code>) agar konsisten dengan visibilitas tombol di tampilan.</li>
                </ul>
            </div>

            <!-- Versi 2.33.2 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.33.2</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Fix BUP &amp; Reset</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">14 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Perbaikan Aktifkan Kembali Pegawai BUP oleh Superadmin</strong>: Memperbaiki inisialisasi <code>$this->currentUser</code> pada <code>BaseController</code> sehingga Superadmin dapat mengubah kembali status pegawai <code>Pensiun/BUP</code> menjadi <code>Aktif</code> (sekaligus membersihkan atribut SK/TMT pensiun lama).</li>
                    <li><strong>Pembersihan Data Dummy Verifikasi SP2D (<code>/verifikasi-sp2d</code>)</strong>: Menambahkan kategori <strong>Verifikasi &amp; Ceklist Berkas SP2D</strong> pada menu Pembersihan &amp; Reset Data Uji Coba / Dummy (<code>/settings?tab=system</code>) serta melindungi akun Verifikator BPKAD dari penghapusan akun operator dummy.</li>
                </ul>
            </div>

            <!-- Versi 2.33.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.33.1</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Fix CSRF</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">14 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Perbaikan CSRF &amp; Simpan SKPD Verifikator</strong>: Mengalihkan CSRF ke mode sesi server (<em>Synchronizer Token Pattern</em>) dan merampingkan pengiriman daftar SKPD Verifikator menjadi 1 field ringkas agar bebas dari error <em>The action you requested is not allowed</em> saat menyimpan perubahan pengguna.</li>
                </ul>
            </div>

            <!-- Versi 2.33.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.33.0</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">SKPD Verifikator</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">14 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Pembagian SKPD Binaan Verifikator (<code>/users</code> &amp; <code>/verifikasi-sp2d</code>)</strong>: Admin kini dapat menetapkan peran <strong>Verifikator</strong> untuk membuka <strong>Seluruh SKPD Pemprov Kalsel</strong> maupun <strong>SKPD Tertentu</strong> (multi-pilih dengan pencarian), yang otomatis membatasi daftar, filter, cetak, ekspor, dan verifikasi SP2D sesuai SKPD binaannya.</li>
                </ul>
            </div>

            <!-- Versi 2.32.4 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.32.4</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Portal NIP+NIK</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">13 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Pengetatan Login Portal Mandiri Pegawai</strong>: Mematikan opsi login menggunakan Tanggal Lahir (yang mudah ditebak dari 8 digit awal NIP) sehingga Portal Pegawai kini mewajibkan <strong>NIP + NIK KTP 16 Digit</strong> dengan kolom input bertipe sandi (<em>masked</em>).</li>
                </ul>
            </div>

            <!-- Versi 2.32.3 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.32.3</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Monitoring NIK</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">13 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Monitoring &amp; Filter Kelengkapan NIK Pegawai (<code>/pegawai</code>)</strong>: Menambahkan pita monitoring jumlah pegawai tanpa NIK + tombol 1-klik <strong>Tampilkan Belum Ada NIK</strong> &amp; <strong>Export Belum Ada NIK</strong>, filter dropdown <strong>Status NIK</strong>, serta tampilan NIK &amp; peringatan <em>NIK belum diisi</em> di tabel pegawai.</li>
                </ul>
            </div>

            <!-- Versi 2.32.2 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.32.2</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Update NIK/NPWP</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">13 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Upload Batch Update NIK &amp; NPWP (<code>/pegawai</code>)</strong>: Menambahkan tombol <strong>Update NIK &amp; NPWP (.csv/.xlsx)</strong> untuk Superadmin &amp; Admin guna memperbarui NIK &amp; NPWP (opsional <code>NPWP = NIK</code>) per <code>NIP</code> secara massal dalam 1 klik tanpa mengubah data gaji maupun rekening.</li>
                </ul>
            </div>

            <!-- Versi 2.32.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.32.1</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Sidebar Tree</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">12 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Sidebar Menu Model Tree / Accordion Cerdas</strong>: Menjadikan 5 kategori menu samping dapat dibuka-tutup rapi dengan garis cabang halus, <strong>Dashboard Utama</strong> tetap 1-klik di atas, auto-buka grup halaman aktif, badge pending terlihat saat terlipat, dan preferensi tersimpan otomatis di browser.</li>
                </ul>
            </div>

            <!-- Versi 2.32.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.32.0</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">SSO Google</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">12 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Single Sign-On (SSO) Login dengan Google (OAuth 2.0 / OIDC)</strong>: Menambahkan tombol <strong>Masuk dengan Google (SSO)</strong> pada halaman login beserta panel konfigurasi Client ID, Client Secret, Authorized Redirect URI siap salin, dan filter domain opsional di menu Pengaturan Sistem (<code>/settings?tab=login</code>) dengan pencocokan ketat akun aktif di PW-PAYROLL.</li>
                </ul>
            </div>

            <!-- Versi 2.31.2 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.31.2</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Mobile-First SP2D</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">12 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Optimasi Mobile-First Verifikasi SP2D (<code>/verifikasi-sp2d</code>)</strong>: Kartu accordion per SKPD khusus smartphone tanpa scroll horizontal, pencarian cepat instan SKPD, strip kategori geser horizontal, filter lanjutan lipat otomatis, KPI 2 kolom, serta modal ceklist 5 kolom bertumpuk yang nyaman di layar HP.</li>
                </ul>
            </div>

            <!-- Versi 2.31.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.31.1</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Tree SKPD</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">12 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Model Tree per SKPD + Mini-Pill Status (<code>/verifikasi-sp2d</code>)</strong>: Daftar monitoring usulan dikelompokkan ringkas per SKPD dalam tampilan pohon (<em>collapsed by default</em>), dilengkapi deretan <strong>Mini-Pill Status</strong> klik-langsung ke modal ceklist, tombol <strong>Buka Semua / Tutup Semua</strong>, serta pengalih <strong>Tree per SKPD</strong> vs <strong>Tabel Biasa</strong>.</li>
                </ul>
            </div>

            <!-- Versi 2.31.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.31.0</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">TPP PNS &amp; PPPK</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">12 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Verifikasi &amp; Ceklist TPP PNS &amp; TPP PPPK (<code>/verifikasi-sp2d</code>)</strong>: Menambahkan kategori <strong>TPP PNS</strong> &amp; <strong>TPP PPPK</strong> beserta Template Excel TPP tunggal (<code>JUM.PEG</code>, <code>NILAI SPM BRUTO TPP</code>, <code>IWP 1 %</code>, <code>PPH TPP</code>, <code>NETTO</code>), upload massal, input satuan, dan pencocokan 5 kolom Rekap SPM oleh Verifikator.</li>
                </ul>
            </div>

            <!-- Versi 2.30.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.30.1</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Template Tunggal</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">12 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Template Excel Tunggal + Kolom Pilihan <code>KATEGORI</code></strong>: Template &amp; upload nilai dasar SP2D disederhanakan menjadi 1 file dengan pilihan dropdown <code>PNS</code> / <code>PPPK</code> / <code>KD_WKD</code> per baris.</li>
                </ul>
            </div>

            <!-- Versi 2.30.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.30.0</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Multi-Kategori SP2D</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">12 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Ceklist SP2D Multi-Kategori (PNS, PPPK Penuh, KD &amp; WKD) + 5 Kolom Rekap SPM</strong>: Penambahan tab kategori, download Template Excel SKPD PW-PAYROLL (<code>JUM.PEG</code>, <code>1%</code>, <code>8%</code>, <code>PPH</code>, <code>Netto</code>), upload Excel nilai dasar &amp; input/edit satuan oleh Admin, serta pencocokan otomatis 5 kolom Rekap SPM oleh Verifikator.</li>
                </ul>
            </div>

            <!-- Versi 2.29.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.29.0</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Verifikasi SP2D</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">12 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Role Baru <code>Verifikator</code> &amp; Modul Verifikasi SP2D (<code>/verifikasi-sp2d</code>)</strong>: Dashboard monitoring berkas yang sudah dicetak/diterima (Gaji Bulanan, Susulan, THR, Gaji-13), form ceklist verifikator untuk mencocokkan usulan fisik vs sistem (<code>COCOK</code> / <code>SELISIH</code>), kolom SPP/SPM/SP2D opsional (bisa diisi belakangan), cetak rekap A4 &amp; ekspor CSV.</li>
                </ul>
            </div>

            <!-- Versi 2.28.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.28.1</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Keamanan Register</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">12 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Proteksi Cloudflare Turnstile di <code>/register</code></strong>: Formulir pendaftaran operator mandiri kini dilengkapi verifikasi Cloudflare Turnstile.</li>
                    <li><strong>Kata Sandi Wajib Simbol</strong>: Kebijakan kata sandi pada <code>/register</code>, <code>/profile</code>, dan manajemen user kini mewajibkan minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, angka, dan <strong>simbol</strong>.</li>
                    <li><strong>SK Penunjukan Wajib PDF Maks. 2 MB</strong>: Unggahan SK Penunjukan pada pendaftaran operator kini wajib berformat PDF asli maksimal 2 MB.</li>
                </ul>
            </div>

            <!-- Versi 2.28.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.28.0</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Proteksi BUP</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">11 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Pengaturan Usia BUP (Global &amp; Per Pegawai)</strong>: Menambahkan pengaturan <em>Usia BUP Default Sistem</em> di <code>/settings?tab=policy</code> serta input <em>Usia BUP (Tahun)</em> per pegawai di form Edit Pegawai.</li>
                    <li><strong>Blokir Otomatis + Pop-Out Pegawai Melewati BUP</strong>: Pada pembuatan Gaji Bulanan, Gaji Susulan, THR, dan Gaji-13, pegawai aktif yang melewati TMT BUP (tanggal 1 bulan berikutnya) otomatis dikunci, memunculkan pop-out daftar rincian BUP beserta pintasan ke Riwayat Mutasi &amp; BUP, dan ditolak di server.</li>
                </ul>
            </div>

            <!-- Versi 2.27.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.27.1</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Performa Batch</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">11 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Optimasi Simpan Daftar Gaji Ribuan Pegawai (Anti-<code>max_input_vars</code> &amp; Batch Insert)</strong>: Memperbaiki kegagalan simpan di server produksi saat memproses 2.500+ pegawai pada Gaji Bulanan, Gaji Susulan, THR, dan Gaji-13 dengan mengompresi payload form ke <code>payload_json</code> serta mengganti ribuan query satuan menjadi <code>insertBatch()</code> per 500 baris.</li>
                </ul>
            </div>

            <!-- Versi 2.27.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.27.0</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Cetak per UPT</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">11 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Cetak Daftar Gaji Pisah Halaman Otomatis per UPT + Filter Pilihan</strong>: Pada cetak Daftar Gaji Bulanan, Gaji Susulan, THR, dan Gaji-13, halaman default otomatis dipisah per <strong>UPT / Bidang</strong> (lengkap dengan nomor urut, subtotal, terbilang, dan tanda tangan masing-masing), serta dilengkapi pilihan Mode (*Pisah per UPT* / *Gabungan Semua*), Filter UPT, Sumber Dana, dan Jabatan.</li>
                </ul>
            </div>

            <!-- Versi 2.26.9 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.26.9</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Ekspor By Name</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">10 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Ekspor CSV Lengkap Rincian By Name (<code>/perencanaan-anggaran</code>)</strong>: Menambahkan tombol ekspor CSV seluruh pegawai aktif (tanpa batasan pratinjau 150 baris) lengkap dengan rincian per bulan &amp; setahun (Upah, BPJS 4%, JKK, JKM) di tab <em>Rincian By Name</em> maupun dropdown <em>Ekspor SIPD</em>.</li>
                </ul>
            </div>

            <!-- Versi 2.26.8 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.26.8</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Dropdown Fix</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">10 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Perbaikan Menu Dropdown Ekspor SIPD Transparan</strong>: Menambahkan alias CSS <code>--card</code> / <code>--card-hover</code> di <code>app.css</code> serta memastikan latar dropdown <em>Ekspor SIPD</em> pada <code>/perencanaan-anggaran</code> tampil solid dan mudah dibaca di mode terang maupun gelap.</li>
                </ul>
            </div>

            <!-- Versi 2.26.7 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.26.7</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Label Dinamis</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">08 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Label Tarif JKK/JKM Dinamis di Perencanaan Anggaran</strong>: Menyelaraskan seluruh label persentase JKK &amp; JKM pada tampilan, cetakan A4, dan ekspor CSV <code>/perencanaan-anggaran</code> agar otomatis mengikuti tarif aktif di Pengaturan.</li>
                </ul>
            </div>

            <!-- Versi 2.26.6 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.26.6</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Input BPJS</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">08 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Format Input Rupiah Konsisten untuk UMP/UMR &amp; Plafon BPJS</strong>: Mengganti <code>type="number"</code> pada <em>UMP/UMR Acuan</em> &amp; <em>Plafon BPJS</em> menjadi input Rupiah terformat (<code>rupiah-input</code>) serta memperbaiki parser server agar desimal <code>.00</code>/<code>,00</code> tidak menambah dua angka nol (<code>00</code>) di belakang.</li>
                </ul>
            </div>

            <!-- Versi 2.26.5 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.26.5</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Validasi BPJS</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">08 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Perbaikan Validasi Input UMP/UMR BPJS &amp; Tarif JKK/JKM</strong>: Mengubah <code>step</code> input UMR/Plafon menjadi <code>1</code> (menerima nominal ganjil seperti Rp 3.496.195), mengubah input tarif JKK/JKM menerima desimal titik maupun koma (<code>0.24</code> / <code>0,24</code>), serta ikut menyimpan tarif JKK/JKM saat tombol sinkronisasi BPJS diklik.</li>
                </ul>
            </div>

            <!-- Versi 2.26.4 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.26.4</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Kop Surat</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">07 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Model Kop Surat Resmi Multi-Baris (<code>/report-settings</code>)</strong>: Menambahkan dukungan input 5 bagian sesuai Tata Naskah Dinas Pemprov Kalsel (Pemerintah Daerah, Nama SKPD 1–2 baris, Alamat, Keterangan Kawasan, serta Laman/Pos-el/Telepon) lengkap dengan pratinjau langsung &amp; render cetak di seluruh dokumen PDF.</li>
                </ul>
            </div>

            <!-- Versi 2.26.3 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.26.3</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Pilihan TA</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Aktif/Nonaktif Pilihan Tahun Anggaran</strong>: Menambahkan pilihan centang <em>Daftar Tahun Anggaran yang Diaktifkan</em> di <em>Pengaturan &rarr; Kebijakan</em>. Jika hanya TA 2027 yang dicentang, dropdown di Login &amp; Header hanya menampilkan tahun 2027 saja.</li>
                </ul>
            </div>

            <!-- Versi 2.26.2 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.26.2</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Kunci TA</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Pengaturan &amp; Penguncian Tahun Anggaran (TA)</strong>: Menambahkan pengaturan <strong>Tahun Anggaran Aktif</strong> &amp; toggle <strong>Kunci TA untuk SKPD</strong> di <em>Pengaturan &rarr; Kebijakan</em>. Saat terkunci, Operator/Koordinator SKPD otomatis dikunci pada TA aktif (di Login, Header, dan saat menyimpan gaji), sementara Admin/Superadmin tetap bebas berpindah tahun.</li>
                </ul>
            </div>

            <!-- Versi 2.26.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.26.1</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Perbaikan Cetak</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Perbaikan Error Cetak Rekon BPJS &amp; JKK/JKM</strong>: Menambahkan pengaman <em>null-safe</em> untuk data penandatangan (<code>report_settings</code>) pada template cetak Rekon IWP, Perencanaan Anggaran, dan Executive Dashboard agar tidak memicu error PHP 8 ketika pengaturan kop/pejabat belum diisi atau data kosong.</li>
                </ul>
            </div>

            <!-- Versi 2.26.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.26.0</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">JKK / JKM</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Tarif Dinamis JKK &amp; JKM di Pengaturan</strong>: Menambahkan konfigurasi tarif <strong>JKK</strong> (default 0,24%) &amp; <strong>JKM</strong> (default 0,72%) dari Gaji Pokok (100% beban Pemda, tidak memotong gaji bersih) yang langsung terhubung ke Rekon IWP dan Perencanaan Anggaran.</li>
                    <li><strong>Rekonsiliasi &amp; Cetak Pembayaran JKK/JKM (<code>/rekon-iwp</code>)</strong>: Menambahkan KPI JKK/JKM, seri grafik, tab khusus <em>Pembayaran JKK &amp; JKM</em> (per Bulan/Jenis Gaji, per SKPD, per Jabatan), kolom JKK/JKM pada CSV, serta tombol cetak resmi <strong>Rekon JKK/JKM (A4 Landscape)</strong>.</li>
                </ul>
            </div>

            <!-- Versi 2.25.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.25.1</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Header Responsif</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Perbaikan Responsif Header / Topbar</strong>: Menata ulang lebar fleksibel kotak pencarian, chip SKPD, dan jam WITA pada header dengan <em>breakpoint</em> bertahap agar menu header tidak lagi melewati/melebihi batas layar.</li>
                </ul>
            </div>

            <!-- Versi 2.25.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.25.0</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Keamanan &amp; Favicon</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">05 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Hardening Cookie &amp; HTTPS Production</strong>: Flag <code>Secure</code> cookie otomatis aktif di HTTPS (termasuk Cloudflare/proxy), <code>regenerateDestroy = true</code>, serta HTTP Security Headers (HSTS, <code>X-Frame-Options</code>, <code>nosniff</code>, <code>Referrer-Policy</code>, <code>Permissions-Policy</code>).</li>
                    <li><strong>Kebijakan Password &amp; Force Change Password</strong>: Kata sandi wajib minimal 8 karakter (huruf besar, huruf kecil, angka) dengan checklist <em>real-time</em>, serta wajib ganti kata sandi saat login pertama / pasca-reset password oleh Admin.</li>
                    <li><strong>Favicon Logo Pemprov Kalsel</strong>: Mengganti ikon bawaan CodeIgniter pada tab browser (<code>favicon.ico</code> &amp; seluruh layout) dengan logo resmi Pemerintah Provinsi Kalimantan Selatan.</li>
                </ul>
            </div>

            <!-- Versi 2.24.8 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.24.8</strong>
                    <span class="badge badge-success" style="font-size:0.7rem;">Rilis Terbaru</span>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">UI Ringkas</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Hapus Informasi &amp; Inputan Tunjangan</strong>: Menghilangkan kolom &amp; input <em>Tunjangan</em> dari form/detail gaji bulanan, form pegawai &amp; riwayat gaji, serta modal Referensi Standar Gaji agar tampilan lebih ringkas sesuai skema PPPK-PW.</li>
                </ul>
            </div>

            <!-- Versi 2.24.7 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.24.7</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Proteksi Pagu</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Peringatan &amp; Pop-Out Melebihi Sisa Pagu (<code>/payment/create</code>)</strong>: Menambahkan banner peringatan merah di panel <em>Kontrol Pagu RKA</em> serta modal pop-out <em>Data Tidak Dapat Disimpan</em> saat tombol Simpan diklik dalam kondisi total usulan melebihi sisa anggaran yang tersedia.</li>
                </ul>
            </div>

            <!-- Versi 2.24.6 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.24.6</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Kontrol Pagu</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Penggabungan Kontrol Pagu RKA ke Bagian 2 (<code>/payment/create</code>)</strong>: Memindahkan panel <em>Kontrol Pagu RKA</em> dari bagian 1 ke dalam panel ringkasan bagian <strong>2. Daftar Pegawai Aktif Penerima Gaji</strong> bersama informasi jumlah pegawai tercentang &amp; anggaran keluar.</li>
                </ul>
            </div>

            <!-- Versi 2.24.5 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.24.5</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Ringkasan Gaji</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Ringkasan Pegawai &amp; Anggaran di Atas Tabel Gaji (<code>/payment/create</code> &amp; <code>/gaji-susulan/create</code>)</strong>: Menampilkan jumlah <strong>Pegawai Tercentang</strong>, <strong>Total Bruto (Anggaran Keluar)</strong>, dan <strong>Total Pencairan Bersih</strong> secara <em>real-time</em> tepat di bagian atas daftar pegawai agar langsung terlihat tanpa perlu scroll ke bawah.</li>
                </ul>
            </div>

            <!-- Versi 2.24.4 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.24.4</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Ubah Status</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Hapus Opsi Mutasi Antar-SKPD pada Jenis Perubahan</strong>: Menghilangkan pilihan <em>Mutasi / Pindah Tugas Antar-SKPD / Sub-Unit</em> di pop-out <em>Ubah Status Keaktifan</em> pada halaman daftar pegawai, edit pegawai, dan mutasi.</li>
                </ul>
            </div>

            <!-- Versi 2.24.3 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.24.3</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Perbaikan Akses</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Perbaikan Pop-Out Ubah Status untuk Operator</strong>: Memperbaiki tombol &amp; modal pop-out <em>Mutasi SKPD / Ubah Status Keaktifan</em> di <code>/pegawai/edit/{id}</code> yang sebelumnya tidak muncul pada akun <code>operator</code> karena pengecekan izin <code>mutasi.can_create</code>.</li>
                </ul>
            </div>

            <!-- Versi 2.24.2 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.24.2</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Pop-Out Mutasi</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Pop-Out Mutasi / Ubah Status dari Form Edit Pegawai (<code>/pegawai/edit/{id}</code>)</strong>: Mengubah <strong>Status Keaktifan</strong> pada halaman edit pegawai kini langsung memunculkan pop-out <em>Mutasi SKPD / Ubah Status Keaktifan</em> (termasuk unggah SK Pensiun &amp; pencatatan riwayat mutasi otomatis) agar tidak membingungkan operator.</li>
                </ul>
            </div>

            <!-- Versi 2.24.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.24.1</strong>
                    <span class="badge" style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Standar Gaji</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Wajib Tabel Referensi Standar Gaji (<code>/pegawai</code>)</strong>: Menghapus opsi
                        <em>Override SK Kontrak Individu</em> dan input nominal manual; seluruh penetapan gaji pegawai
                        kini terkunci mengikuti <strong>Tabel Referensi Standar Gaji</strong> (UI &amp; server-side).
                    </li>
                    <li><strong>Kebijakan Terpusat (<code>/referensi-gaji</code>)</strong>: Menghapus toggle izin
                        override SK Individu dan memastikan sinkronisasi massal berlaku seragam bagi seluruh pegawai
                        aktif.</li>
                </ul>
            </div>

            <!-- Versi 2.24.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.24.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Kunci
                        Gaji</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Nominal Gaji Read-Only (<code>/payment/create</code>)</strong>: Menghapus input manual
                        Gaji Pokok/Tunjangan/Pajak/IWP/Potongan di tabel pembuatan gaji dan menarik nominal langsung
                        dari Master Pegawai di server.</li>
                    <li><strong>Kunci Bulan Gaji</strong>: Bulan pembayaran yang dipilih dari kartu timeline di
                        <code>/payment</code> kini otomatis terkunci agar tidak berpindah bulan.
                    </li>
                </ul>
            </div>

            <!-- Versi 2.23.4 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.23.4</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Grafik
                        BPJS</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Grafik Tren Iuran BPJS (<code>/rekon-iwp</code>)</strong>: Menambahkan grafik batang
                        bertumpuk (IWP 1% Pegawai + BPJS 4% Pemda) per bulan &amp; jenis gaji menggunakan ApexCharts
                        lokal.</li>
                </ul>
            </div>

            <!-- Versi 2.23.3 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.23.3</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Fix
                        Layout</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Perbaikan Layout Kartu Blank di <code>/rekon-iwp</code></strong>: Membatasi
                        <code>height: 100%</code> hanya untuk <code>.sneat-row .sneat-card</code> agar kartu filter
                        &amp; tabel di <code>/rekon-iwp</code> tidak melebar kosong dan tidak menabrak footer.
                    </li>
                </ul>
            </div>

            <!-- Versi 2.23.2 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.23.2</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Proporsi
                        Grafik</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Proporsi &amp; Dimensi Grafik Dashboard / Executive BI</strong>: Memperbaiki CSS grid
                        <code>.sneat-revenue-split</code> (<code>minmax(0, ...)</code>), dimensi eksplisit
                        Donut/Sparkline/Radial, serta skala sumbu Y untuk Stacked Bar saat data masih 0.
                    </li>
                </ul>
            </div>

            <!-- Versi 2.23.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.23.1</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">ApexCharts
                        Lokal</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Perbaikan Grafik Blank (Dashboard &amp; Executive BI)</strong>: Memindahkan library
                        <code>ApexCharts v3.49.2</code> ke aset lokal (<code>public/assets/js/apexcharts.min.js</code>)
                        agar tidak lagi bergantung pada CDN eksternal <code>jsDelivr</code>.
                    </li>
                </ul>
            </div>

            <!-- Versi 2.23.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.23.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Rekon
                        IWP</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Rekon IWP BPJS per Bulan &amp; Jenis Gaji (<code>/rekon-iwp</code>)</strong>: Memisahkan
                        perhitungan per Bulan Pembayaran dan Jenis Gaji (Gaji Bulanan &amp; Gaji Susulan) di tabel,
                        cetak PDF, serta ekspor CSV.</li>
                    <li><strong>Penyeragaman Tema Sneat</strong>: Tampilan kartu KPI, filter, dan tabel
                        <code>/rekon-iwp</code> kini seragam dengan Dashboard Utama.
                    </li>
                </ul>
            </div>

            <!-- Versi 2.22.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.22.1</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Form
                        Pegawai</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Form Gaji Pegawai Lebih Ringkas (<code>/pegawai</code>)</strong>: Pada mode
                        <em>Referensi Standar</em>, input manual komponen gaji diganti kartu ringkasan otomatis
                        (<em>read-only</em>); input manual hanya muncul pada mode <em>Override SK Individu</em>.
                    </li>
                </ul>
            </div>

            <!-- Versi 2.22.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.22.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Ref
                        UMR BPJS</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">04 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Referensi UMP/UMR &amp; Plafon BPJS Terpusat (<code>/settings</code>)</strong>: Ubah
                        nilai UMR saat ada kenaikan tahunan + tombol 1-klik <strong>Sinkronkan IWP Seluruh Pegawai
                            Aktif</strong> tanpa edit 1 per 1.</li>
                    <li><strong>Kontribusi BPJS 4% Pemda = 4 &times; IWP 1%</strong>: Diseragamkan di seluruh sistem
                        (Rekon IWP, Kulit Gaji, dan Perencanaan Anggaran).</li>
                </ul>
            </div>

            <!-- Versi 2.21.2 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.21.2</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Animasi
                        Login</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">03 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Kunang-Kunang Hijau &amp; Emas Lebih Lembut (<code>/login</code>)</strong>: Menambahkan
                        warna kunang-kunang hijau bioluminesen dan memperlambat gerak serta dorongan mouse agar lebih
                        tenang dan elegan.</li>
                </ul>
            </div>

            <!-- Versi 2.21.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.21.1</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Animasi
                        Interaktif</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">03 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Animasi Login Interaktif (<code>/login</code>)</strong>: Partikel kunang-kunang emas
                        kini responsif terhadap gerakan mouse/sentuhan dengan pendaran lebih terang dan kecepatan
                        jelajah yang lebih hidup &amp; halus.</li>
                </ul>
            </div>

            <!-- Versi 2.21.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.21.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Login
                        &amp; Turnstile</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">03 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Desain Baru Halaman Login (<code>/login</code>)</strong>: Tema <em>Royal Navy</em>
                        modern dengan animasi partikel kunang-kunang emas, header &amp; footer <em>glassmorphism</em>,
                        jam WITA real-time, serta kartu login berpusat.</li>
                    <li><strong>Integrasi Cloudflare Turnstile</strong>: Proteksi CAPTCHA modern pada login
                        Operator/Admin &amp; Portal Pegawai dengan konfigurasi Site Key &amp; Secret Key langsung di
                        Pengaturan Sistem.</li>
                </ul>
            </div>

            <!-- Versi 2.20.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.20.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Cetak
                        Susulan</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">03 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Lampiran Cetak Lengkap Gaji Susulan (<code>/gaji-susulan</code>)</strong>: Menambahkan
                        cetak resmi <strong>Daftar Gaji</strong> (A4 Landscape), <strong>Rekap Kulit / Kulit
                            Gaji</strong> (A4 Landscape), dan <strong>Kwitansi</strong> (A4 Portrait) yang seragam
                        dengan lampiran Gaji Bulanan.</li>
                </ul>
            </div>

            <!-- Versi 2.19.3 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.19.3</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Fix
                        Pensiun</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">03 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Perbaikan Transaksi Penetapan Pensiun/BUP</strong>: Menambahkan validasi
                        <code>transStatus()</code> dan sinkronisasi kolom <code>riwayat_mutasi_pegawai.tgl_sk</code>
                        &amp; <code>file_sk</code> agar perubahan status <code>Pensiun/BUP</code> tersimpan pasti dan
                        pegawai tidak lagi muncul di daftar pembuatan gaji.
                    </li>
                </ul>
            </div>

            <!-- Versi 2.19.2 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.19.2</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Kunci
                        Pensiun</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">03 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Kunci Total Data Pegawai Pensiun/BUP</strong>: Operator &amp; Koordinator tidak dapat
                        mengubah, memutasi, menghapus, atau memperbarui rekening pegawai berstatus
                        <code>Pensiun/BUP</code>. Perubahan hanya dapat dilakukan oleh <strong>Admin /
                            Superadmin</strong>.
                    </li>
                </ul>
            </div>

            <!-- Versi 2.19.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.19.1</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Upload
                        SK Pensiun</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">03 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Progres &amp; Notifikasi Upload SK Pensiun (<code>/mutasi</code>)</strong>: Menampilkan
                        validasi file langsung, progress bar unggah real-time (0%–100%), dan notifikasi status
                        simpan/unggah.</li>
                    <li><strong>Batas Upload SK Pensiun Maksimal 2 MB</strong>: Validasi 2 MB diterapkan di sisi klien
                        maupun server (<code>/mutasi</code> &amp; <code>/pegawai</code>).</li>
                </ul>
            </div>

            <!-- Versi 2.19.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.19.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Tata
                        Kelola</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">03 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Kunci Aktivasi Kembali Pegawai (Superadmin Only)</strong>: Operator &amp; Koordinator
                        tidak dapat mengaktifkan kembali pegawai yang sudah non-Aktif (Pensiun/Berhenti/Nonaktif).</li>
                    <li><strong>Kunci Status Verifikasi Gaji</strong>: Daftar Gaji Bulanan, THR, dan Gaji-13 yang sudah
                        berstatus <code>Terverifikasi SKPD</code> otomatis terkunci bagi Operator/Koordinator dan hanya
                        dapat dibuka kembali oleh Admin/Superadmin.</li>
                    <li><strong>Anti-Ganda Gaji Bulanan &harr; Gaji Susulan</strong>: Validasi maksimal 1x penerimaan
                        penghasilan per bulan secara dua arah antara Gaji Bulanan dan Gaji Susulan (UI &amp; Server).
                    </li>
                    <li><strong>Cetakan Rekap Kulit (Kulit Gaji) Landscape</strong>: Orientasi cetak Rekap Kulit diubah
                        ke <strong>A4 Landscape</strong>.</li>
                </ul>
            </div>

            <!-- Versi 2.18.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.18.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Laporan
                        SKPD</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">02 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Laporan Rekapitulasi SKPD (PDF &amp; Excel)</strong>: Tombol <code>Laporan PDF</code>
                        dan <code>Export Excel</code> di <code>/skpd</code> yang menampilkan hierarki SKPD, sumber dana,
                        status penggajian, pegawai, PPTK, Pagu RKA, dan Realisasi SP2D.</li>
                </ul>
            </div>

            <!-- Versi 2.17.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.17.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">SKPD
                        2-Arah</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">02 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Tombol Dua Arah di Master SKPD (<code>/skpd</code>)</strong>: Menambahkan tombol
                        <code>Pusatkan ke Induk</code> (memindahkan pegawai Sub-Unit ke Induk) serta
                        <code>Jadikan Mandiri</code> universal (1-klik otomatis &amp; modal pemilih pegawai).
                    </li>
                </ul>
            </div>

            <!-- Versi 2.16.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.16.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">SKPD
                        Mandiri</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">02 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Tombol 1-Klik <code>Jadikan Mandiri</code> di Master SKPD (<code>/skpd</code>)</strong>:
                        Memindahkan seluruh pegawai Sub-Unit dari SKPD Induk ke Sub-Unit secara otomatis apabila
                        Sub-Unit menyusun daftar penggajian sendiri.</li>
                </ul>
            </div>

            <!-- Versi 2.15.2 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.15.2</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">UI
                        &amp; Routing</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">02 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Akses Langsung Domain Root</strong>: Rewrite internal <code>.htaccess</code> root &amp;
                        fallback <code>index.php</code> agar URL utama langsung mengarah ke login tanpa mengetik
                        <code>/public/login</code>.
                    </li>
                    <li><strong>Penegasan Kategori &amp; Submenu Sidebar</strong>: Header kategori beraksen kiri serta
                        indentasi submenu dengan garis pandu vertikal.</li>
                </ul>
            </div>

            <!-- Versi 2.15.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.15.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Security</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">01 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Security Hardening Produksi</strong>: Penambahan root <code>.htaccess</code> &amp;
                        <code>public/uploads/.htaccess</code> (anti-eksposur <code>.env</code>/<code>.sql</code> &amp;
                        anti-RCE/XSS), regenerasi sesi anti-<em>Session Fixation</em>, cookie <code>Secure</code>
                        otomatis di HTTPS, proteksi lintas-SKPD pada berkas SK Pensiun, serta pembatasan Webhook hanya
                        <code>POST</code>.
                    </li>
                </ul>
            </div>

            <!-- Versi 2.14.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.14.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Executive
                        BI</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">01 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Executive BI Dashboard Sneat &amp; ApexCharts
                            (<code>/executive-dashboard</code>)</strong>: Kartu
                        KPI bergaya Sneat beserta grafik interaktif &amp; beranimasi ApexCharts (Stacked Bar
                        Gaji/THR/G13, Radial
                        Gauge Serapan, &amp; Donut APBD/BLUD).</li>
                </ul>
            </div>

            <!-- Versi 2.13.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.13.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Rekening
                        Excel</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">01 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Batch Update Rekening via Excel (<code>/pegawai</code>)</strong>: Operator SKPD &amp;
                        Admin dapat
                        mengunduh template <code>.xlsx</code> yang sudah terisi daftar pegawai SKPD lalu mengunggah
                        perubahan
                        rekening &amp; No. HP secara massal (lengkap dengan Audit Rekening Bank).</li>
                    <li><strong>Penonaktifan Update Rekening Mandiri Pegawai</strong>: Perubahan rekening sepenuhnya
                        melalui
                        Operator SKPD / Admin BPKAD.</li>
                </ul>
            </div>

            <!-- Versi 2.11.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.11.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Restore
                        DB</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">01 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Restore Database Pure-PHP (<code>/settings?tab=system</code>)</strong>: Unggah berkas
                        <code>.sql</code> / <code>.zip</code> langsung dari browser dengan snapshot pengaman otomatis
                        sebelum
                        restore.
                    </li>
                    <li><strong>Koreksi &amp; Hapus Riwayat Gaji (Admin Only)</strong>: Admin dapat mengoreksi atau
                        menghapus
                        catatan pada <em>4. Riwayat Perubahan Gaji</em> serta memperbaiki TMT Gaji.</li>
                    <li><strong>Penguncian UPT &amp; Satker per SKPD</strong>: Operator SKPD dikunci hanya pada unit
                        kerja milik
                        SKPD masing-masing.</li>
                </ul>
            </div>

            <!-- Versi 2.10.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.10.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">TMT
                        &amp; Rollback</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">01 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Popout Tabel Pemilih Referensi Gaji</strong>: Pencarian referensi standar gaji cepat
                        berbasis
                        modal tabel &amp; filter golongan di Form Pegawai.</li>
                    <li><strong>TMT Berlaku Gaji Wajib &amp; Anti Tumpang Tindih</strong>: Validasi tanggal efektif gaji
                        beserta
                        audit log riwayat perubahan gaji (<code>pegawai_gaji_logs</code>).</li>
                    <li><strong>Popout Alert Global</strong>: Notifikasi simpan &amp; validasi tampil jelas dalam popout
                        modal.
                    </li>
                    <li><strong>Auto-Backup Snapshot &amp; Rollback Pure-PHP</strong>: Snapshot kode otomatis sebelum
                        update serta
                        pemulihan ke snapshot lokal atau commit GitHub sebelumnya.</li>
                </ul>
            </div>

            <!-- Versi 2.9.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.9.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">UI
                        &amp; Referensi</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">01 Desember 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Transformasi Tema Sneat &amp; Pagination Otomatis Global</strong>: Antarmuka Sneat
                        Light/Dark Mode
                        dengan font Public Sans, dashboard ApexCharts, serta pagination otomatis untuk tabel &gt; 15
                        baris.</li>
                    <li><strong>Timeline Pembayaran 12 Bulan &amp; Kuitansi Pemprov Kalsel</strong>: Grid kartu
                        Januari–Desember
                        di <code>/payment</code> dan format kuitansi standar BKU/IWP/2×2 penandatangan.</li>
                    <li><strong>Referensi Standar Gaji Terpusat (<code>/referensi-gaji</code>) &amp; SK
                            Individu</strong>: Kontrol
                        nominal gaji oleh Admin BPKAD/Superadmin, sinkronisasi massal, dan dukungan override SK kontrak
                        individu
                        dengan validasi plafon.</li>
                    <li><strong>Separator Angka Ribuan Global</strong>: Seluruh input nominal gaji, tunjangan, pajak,
                        THR,
                        Gaji-13, dan pagu otomatis memformat titik ribuan (<code>2.500.000</code>) saat diketik.</li>
                </ul>
            </div>

            <!-- Versi 2.4.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.4.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Auto-Updater</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">10 November 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Pusat Pembaruan Sistem Otomatis (GitHub Auto-Updater)</strong>: Menarik pembaruan kode
                        langsung
                        dari GitHub via Git CLI atau Pure-PHP ZIP Extractor tanpa perlu akses File Manager/SSH VPS,
                        dilengkapi
                        proteksi anti-overwrite <code>.env</code> &amp; <code>uploads/</code> serta dukungan GitHub
                        Webhook.</li>
                    <li><strong>Fitur Koreksi NIP Pegawai Pasca-Realisasi Belanja (Admin Only)</strong>: Memperbarui NIP
                        berdasarkan SK/Pertek BKN dengan menjaga keutuhan seluruh riwayat transaksi SP2D gaji, THR, dan
                        Gaji-13.
                    </li>
                    <li><strong>Klasifikasi Sumber Dana APBD &amp; BLUD</strong>: Dukungan pemisahan sumber dana pegawai
                        dan SKPD
                        beserta fitur perubahan massal per instansi.</li>
                </ul>
            </div>

            <!-- Versi 2.3.1 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.3.1</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Perencanaan</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 November 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Penyelarasan Volume Koefisien Bulan</strong>: Menyeragamkan default volume bulan menjadi
                        12 Bulan
                        penuh sesuai standar tahun anggaran APBD, serta memprioritaskan input formulir pengguna secara
                        dinamis saat
                        melakukan hitung ulang.</li>
                </ul>
            </div>

            <!-- Versi 2.3.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.95;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.3.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Modul
                        Perencanaan</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 November 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Modul Baru: Perencanaan Anggaran Belanja PPPK-PW
                            (<code>/perencanaan-anggaran</code>)</strong>:
                        Menghadirkan modul perencanaan kebutuhan belanja berbasis Akun BAS <strong>5.1.02 (Belanja
                            Barang &amp;
                            Jasa)</strong> khusus <strong>Admin BPKAD / Superadmin</strong> untuk penyusunan usulan
                        RKA/DPA APBD.</li>
                    <li><strong>Basis Data Gaji Flat Riil Database</strong>: Mengagregasi data upah pokok dan tunjangan
                        secara
                        riil dari master data <code>pegawai_pw</code>, serta menghitung otomatis 4 komponen beban APBD
                        (Upah Flat,
                        Iuran BPJS 4% Pemda plafon 12jt, Iuran JKK 0,24% Pemda, Iuran JKM 0,72% Pemda).</li>
                </ul>
            </div>

            <!-- Versi 2.2.0 -->
            <div style="margin-bottom:24px; border-left:3px solid var(--text-3); padding-left:14px; opacity:.9;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.2.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Kulit
                        Gaji SIMGAJI</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">06 November 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li><strong>Dokumen Cetak Baru: Rekapitulasi Gaji (Kulit Gaji SIMGAJI)</strong>: Menghadirkan
                        dokumen sampul
                        rekapitulasi eksekutif (*Kulit Gaji*) yang memuat ikhtisar komponen belanja pegawai, tabel
                        rekapitulasi
                        beban per golongan ruang, dan lembar pengesahan tanda tangan 3 pejabat.</li>
                </ul>
            </div>

            <!-- Versi 2.0.0 -->
            <div style="border-left:3px solid var(--text-3); padding-left:14px; opacity:.85;">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <strong style="font-size:1rem; color:var(--text);">Versi 2.0.0</strong>
                    <span class="badge"
                        style="font-size:0.7rem; background:var(--field); color:var(--text-2); border:1px solid var(--border);">Major
                        Upgrade</span>
                    <span style="font-size:0.75rem; color:var(--text-3); margin-left:auto;">05 November 2026</span>
                </div>
                <ul style="margin:0 0 0 16px; padding:0;">
                    <li>Migrasi penuh ke <strong>CodeIgniter 4.7.5</strong> &amp; <strong>PHP 8.2+ / 8.3</strong> dengan
                        database
                        <strong>MySQL 8.0+</strong>.
                    </li>
                    <li>Implementasi perhitungan <strong>PPh 21 TER (PP 58/2023 &amp; PMK 168/2023)</strong>,
                        <strong>CMS Bank
                            Kalsel</strong>, dan <strong>QR Code SVG HMAC-SHA256</strong>.
                    </li>
                </ul>
            </div>
        </div>

        <div
            style="padding:14px 24px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
            <span style="font-size:0.78rem; color:var(--text-3);">Standar Penomoran Versi: Semantic Versioning
                (vMAJOR.MINOR.PATCH)</span>
            <button type="button" class="btn btn-secondary"
                onclick="document.getElementById('modalChangelog').style.display='none'">Tutup</button>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function switchSettingsTab(tabKey) {
        var panes = document.querySelectorAll('.settings-tab-pane');
        var btns = document.querySelectorAll('.settings-tab-btn');

        panes.forEach(function (el) { el.classList.remove('active'); });
        btns.forEach(function (el) { el.classList.remove('active'); });

        var targetPane = document.getElementById('pane-' + tabKey);
        var targetBtn = document.getElementById('btn-tab-' + tabKey);

        if (targetPane) targetPane.classList.add('active');
        if (targetBtn) targetBtn.classList.add('active');

        // Perbarui query parameter URL tanpa reload halaman agar jika di-refresh tetap di tab yang sama
        if (window.history && window.history.replaceState) {
            var url = new URL(window.location.href);
            url.searchParams.set('tab', tabKey);
            window.history.replaceState({}, '', url.toString());
        }
    }

    document.getElementById('app_logo_file')?.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                var pv = document.getElementById('previewGlobalLogo');
                if (pv) pv.src = e.target.result;
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    function copyWebhookUrl() {
        var copyText = document.getElementById("inp_webhook_url");
        if (!copyText) return;
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value).then(function () {
            alert("Payload URL Webhook berhasil disalin ke clipboard!");
        });
    }

    function copyWebhookSecret() {
        var copyText = document.getElementById("inp_webhook_secret");
        if (!copyText) return;
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value).then(function () {
            alert("Secret Key Webhook berhasil disalin ke clipboard!");
        });
    }

    function applyCleanerPreset(mode) {
        var boxes = document.querySelectorAll('.chk-cleaner');
        var chkFiles = document.getElementById('chk_clean_files');
        boxes.forEach(function (cb) {
            if (mode === 'transactions') {
                cb.checked = (cb.value === 'payroll_transactions' || cb.value === 'verifikasi_sp2d');
            } else if (mode === 'employees') {
                cb.checked = (cb.value === 'payroll_transactions' || cb.value === 'verifikasi_sp2d' || cb.value === 'employees_data' || cb.value === 'mutasi_logs');
            } else if (mode === 'full') {
                cb.checked = true;
            }
        });
        if (chkFiles) {
            chkFiles.checked = (mode === 'employees' || mode === 'full');
        }
        var inpConfirm = document.getElementById('inp_confirm_purge');
        if (inpConfirm) {
            inpConfirm.focus();
        }
    }

    function confirmPurgeSubmit() {
        var checkedCount = document.querySelectorAll('.chk-cleaner:checked').length;
        var chkFiles = document.getElementById('chk_clean_files');
        var hasFiles = chkFiles && chkFiles.checked;

        if (checkedCount === 0 && !hasFiles) {
            alert('Silakan centang minimal satu kategori data yang ingin dibersihkan.');
            return false;
        }

        var inp = document.getElementById('inp_confirm_purge');
        if (!inp || inp.value.trim() === '') {
            alert('Masukkan Kode Otorisasi Keamanan terlebih dahulu.');
            if (inp) inp.focus();
            return false;
        }

        return confirm('PERINGATAN AKHIR:\nData pada kategori yang dicentang akan dihapus secara permanen untuk persiapan produksi.\n\nApakah Anda yakin sudah mengunduh Backup SQL dan ingin melanjutkan penghapusan?');
    }

    var activeManualDocKey = 'probis';

    function toggleAdminNotesForm() {
        var form = document.getElementById('adminNotesForm');
        if (!form) return;
        form.style.display = (form.style.display === 'none') ? 'block' : 'none';
    }

    function switchManualDoc(docKey) {
        activeManualDocKey = docKey;
        var views = document.querySelectorAll('.manual-doc-view');
        var btns = document.querySelectorAll('.doc-subtab-btn');

        views.forEach(function (el) { el.style.display = 'none'; });
        btns.forEach(function (el) { el.classList.remove('active'); });

        var targetView = document.getElementById('doc-view-' + docKey);
        var targetBtn = document.getElementById('btn-doc-' + docKey);

        if (targetView) targetView.style.display = 'block';
        if (targetBtn) targetBtn.classList.add('active');

        var searchInput = document.getElementById('manualSearchInput');
        if (searchInput && searchInput.value.trim() !== '') {
            filterManualContent(searchInput.value);
        }
    }

    function filterManualContent(query) {
        var q = (query || '').trim().toLowerCase();
        var container = document.getElementById('reader-body-' + activeManualDocKey);
        var countEl = document.getElementById('manualSearchCount');
        if (!container) return;

        var blocks = container.querySelectorAll('h1, h2, h3, h4, p, li, tr, blockquote, pre');
        if (q === '') {
            blocks.forEach(function (el) {
                el.style.backgroundColor = '';
                el.style.outline = '';
            });
            if (countEl) countEl.style.display = 'none';
            return;
        }

        var matchCount = 0;
        var firstMatch = null;
        blocks.forEach(function (el) {
            var txt = (el.textContent || '').toLowerCase();
            if (txt.indexOf(q) !== -1) {
                matchCount++;
                el.style.backgroundColor = 'rgba(250, 204, 21, 0.18)';
                el.style.outline = '1px solid rgba(234, 179, 8, 0.45)';
                if (!firstMatch) firstMatch = el;
            } else {
                el.style.backgroundColor = '';
                el.style.outline = '';
            }
        });

        if (countEl) {
            countEl.style.display = 'inline-block';
            countEl.textContent = matchCount + ' cocok';
        }
        if (firstMatch) {
            firstMatch.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    function printManualDocument() {
        var container = document.getElementById('reader-body-' + activeManualDocKey);
        if (!container) return;

        var win = window.open('', '_blank', 'width=960,height=800');
        if (!win) {
            window.print();
            return;
        }
        win.document.write('<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Buku Manual & SOP - PW-PAYROLL Pemprov Kalsel</title>');
        win.document.write('<style>body{font-family:Arial,sans-serif;line-height:1.6;color:#111827;padding:24px 36px;font-size:11pt;} h1,h2,h3{color:#1e3a8a;} h2{border-bottom:2px solid #cbd5e1;padding-bottom:6px;margin-top:24px;} table{width:100%;border-collapse:collapse;margin:12px 0;font-size:9.5pt;} th,td{border:1px solid #cbd5e1;padding:7px 10px;text-align:left;vertical-align:top;} th{background:#f1f5f9;} pre,code{background:#f8fafc;border:1px solid #e2e8f0;padding:2px 5px;border-radius:4px;font-family:monospace;font-size:9pt;} pre{padding:12px;overflow-x:auto;} blockquote{border-left:4px solid #2563eb;padding:8px 14px;background:#eff6ff;margin:12px 0;}</style>');
        win.document.write('</head><body>');
        win.document.write(container.innerHTML);
        win.document.write('<script>window.onload=function(){window.print();};<\/script></body></html>');
        win.document.close();
    }

    function updateBpjsPreview() {
        var raw = (document.getElementById('set_bpjs_umr') || {}).value || '0';
        var umr = (typeof window.parseAngkaId === 'function') ? window.parseAngkaId(raw) : (parseFloat(String(raw).replace(/\./g, '').replace(',', '.')) || 0);
        var iwp1 = Math.round(umr * 0.01);
        var bpjs4 = Math.round(iwp1 * 4);
        var el1 = document.getElementById('prev_iwp1');
        var el4 = document.getElementById('prev_bpjs4');
        var el5 = document.getElementById('prev_bpjs5');
        if (el1) el1.textContent = 'Rp ' + iwp1.toLocaleString('id-ID');
        if (el4) el4.textContent = 'Rp ' + bpjs4.toLocaleString('id-ID');
        if (el5) el5.textContent = 'Rp ' + (iwp1 + bpjs4).toLocaleString('id-ID');
    }
</script>
<?= $this->endSection() ?>