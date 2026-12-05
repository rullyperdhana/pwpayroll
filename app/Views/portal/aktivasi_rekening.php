<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Aktivasi Rekening Bank Kalsel Mandiri — Pemprov Kalsel') ?></title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-kalsel.png?v=' . APP_VERSION) ?>">
  <link rel="shortcut icon" href="<?= base_url('favicon.ico?v=' . APP_VERSION) ?>">
  <link rel="apple-touch-icon" href="<?= base_url('assets/img/logo-kalsel.png?v=' . APP_VERSION) ?>">
  <script>
    (function () {
      var t = null;
      try { t = localStorage.getItem('theme'); } catch (e) {}
      if (!t) t = (window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
  <style>
    .self-wrap {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px 18px;
      background: radial-gradient(circle at top right, rgba(16,185,129,0.12), transparent 55%),
                  radial-gradient(circle at bottom left, rgba(37,99,235,0.08), transparent 55%),
                  var(--bg);
    }
    .self-card {
      width: 100%;
      max-width: 680px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 32px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }
    .step-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 14px;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 700;
      background: var(--border);
      color: var(--text-2);
    }
    .step-pill.active {
      background: var(--accent);
      color: #fff;
    }
    .info-emp-box {
      background: rgba(16, 185, 129, 0.08);
      border: 1px solid rgba(16, 185, 129, 0.3);
      border-radius: 12px;
      padding: 16px;
      margin-bottom: 20px;
    }
    .receipt-box {
      background: var(--surface-2);
      border: 2px dashed var(--border);
      border-radius: 14px;
      padding: 22px;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <main class="self-wrap">
    <div class="self-card">

      <!-- Header -->
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:16px; border-bottom:1px solid var(--border);">
        <div style="display:flex; align-items:center; gap:12px;">
          <div style="width:44px; height:44px; border-radius:12px; display:grid; place-items:center; background:linear-gradient(135deg,#059669,#10B981); color:#fff; font-size:1.3rem;">
            <i class="bi bi-bank2"></i>
          </div>
          <div>
            <div style="font-weight:800; font-size:1.05rem;">AKTIVASI REKENING MANDIRI</div>
            <div style="font-size:0.75rem; color:var(--text-3);">PPPK Paruh Waktu &middot; Pemprov Kalimantan Selatan</div>
          </div>
        </div>
        <a href="<?= site_url('portal-pegawai') ?>" class="btn btn-sm btn-secondary" title="Kembali ke Portal">
          <i class="bi bi-arrow-left"></i> Portal Pegawai
        </a>
      </div>

      <!-- Step Progress Indicator -->
      <div style="display:flex; gap:10px; margin-bottom:24px; align-items:center; flex-wrap:wrap;">
        <div class="step-pill active" id="pillStep1">
          <i class="bi bi-1-circle-fill"></i> Verifikasi NIP &amp; NIK
        </div>
        <i class="bi bi-chevron-right" style="font-size:0.75rem; color:var(--text-3);"></i>
        <div class="step-pill" id="pillStep2">
          <i class="bi bi-2-circle"></i> Input Rekening Bank Kalsel
        </div>
        <i class="bi bi-chevron-right" style="font-size:0.75rem; color:var(--text-3);"></i>
        <div class="step-pill" id="pillStep3">
          <i class="bi bi-3-circle"></i> Selesai
        </div>
      </div>

      <!-- Alert Box -->
      <div id="alertBox" style="display:none; padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:0.86rem; line-height:1.5;"></div>

      <!-- =================================================================== -->
      <!-- STEP 1: FORM VERIFIKASI IDENTITAS (NIP, NIK, SKPD) -->
      <!-- =================================================================== -->
      <div id="sectionStep1">
        <h2 style="font-size:1.15rem; font-weight:800; margin-bottom:6px;">Langkah 1: Verifikasi Identitas Pegawai</h2>
        <p style="font-size:0.84rem; color:var(--text-3); margin-bottom:20px; line-height:1.5;">
          Demi keamanan data dan mencegah penyalahgunaan, silakan masukkan NIP, NIK KTP (16 digit), dan Unit Kerja SKPD tempat Anda bertugas.
        </p>

        <form id="formVerify" onsubmit="handleVerify(event)">
          <?= csrf_field() ?>
          
          <div class="form-group" style="margin-bottom:16px;">
            <label class="form-label">NIP PPPK Paruh Waktu (18 Digit) <span style="color:var(--error);">*</span></label>
            <input type="text" id="verifyNip" name="nip" class="form-control" placeholder="Contoh: 199201012025211001" maxlength="25" required autofocus
                   value="<?= esc($prefill['nip'] ?? '') ?>">
          </div>

          <div class="form-group" style="margin-bottom:16px;">
            <label class="form-label">NIK KTP (16 Digit Angka) <span style="color:var(--error);">*</span></label>
            <input type="password" id="verifyNik" name="nik" class="form-control" placeholder="16 digit NIK pada e-KTP Anda" maxlength="16" required
                   value="<?= esc($prefill['nik'] ?? '') ?>" autocomplete="off">
            <small style="font-size:0.74rem; color:var(--text-3); margin-top:4px; display:block;">
              <i class="bi bi-shield-lock"></i> NIK digunakan sebagai kunci verifikasi pemilik data dan tidak disebarluaskan.
            </small>
          </div>

          <div class="form-group" style="margin-bottom:24px;">
            <label class="form-label">Unit Kerja (SKPD) <span style="color:var(--error);">*</span></label>
            <select id="verifySkpd" name="skpd_id" class="form-select" required>
              <option value="">-- Pilih Unit Kerja / SKPD --</option>
              <?php foreach ($skpdList as $skpd): ?>
                <option value="<?= (int) $skpd['id_skpd'] ?>" <?= isset($prefill['idskpd']) && (int) $prefill['idskpd'] === (int) $skpd['id_skpd'] ? 'selected' : '' ?>>
                  <?= esc($skpd['label_hirarki'] ?? $skpd['nama_skpd']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <button type="submit" id="btnVerify" class="btn btn-primary" style="width:100%; padding:12px; font-weight:700; font-size:0.95rem;">
            <i class="bi bi-shield-check"></i> Verifikasi Identitas Saya
          </button>
        </form>
      </div>

      <!-- =================================================================== -->
      <!-- STEP 2: FORM INPUT REKENING BANK KALSEL & NOMOR WHATSAPP -->
      <!-- =================================================================== -->
      <div id="sectionStep2" style="display:none;">
        <h2 style="font-size:1.15rem; font-weight:800; margin-bottom:6px;">Langkah 2: Input Rekening Bank Kalsel &amp; Kontak</h2>
        
        <!-- Info Pegawai Terverifikasi -->
        <div class="info-emp-box">
          <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:8px;">
            <div>
              <div style="font-size:0.75rem; color:#065f46; text-transform:uppercase; font-weight:700;">Identitas Terverifikasi</div>
              <div style="font-size:1.05rem; font-weight:800; color:#065f46;" id="empNama">—</div>
            </div>
            <span id="badgeMode" class="badge badge-success">Aktivasi Perdana</span>
          </div>
          <div style="font-size:0.80rem; color:var(--text-2); display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:6px;">
            <div><strong>NIP:</strong> <span id="empNip">—</span></div>
            <div><strong>NIK:</strong> <span id="empNik">—</span></div>
            <div style="grid-column: 1 / -1;"><strong>SKPD:</strong> <span id="empSkpd">—</span></div>
            <div style="grid-column: 1 / -1;"><strong>Jabatan:</strong> <span id="empJabatan">—</span></div>
          </div>
        </div>

        <!-- Alert jika ada pending submission -->
        <div id="alertPendingNotice" style="display:none; background:#fef3c7; border:1px solid #f59e0b; border-radius:10px; padding:14px; margin-bottom:18px; color:#92400e; font-size:0.85rem; line-height:1.5;">
          <i class="bi bi-hourglass-split" style="font-size:1.1rem; vertical-align:middle; margin-right:4px;"></i>
          <strong>Pengajuan Sedang Diproses:</strong> Anda sudah memiliki pengajuan perubahan rekening (<span id="pendingNoticeId">#</span>) yang sedang menunggu verifikasi oleh Operator SKPD.
        </div>

        <form id="formRekening" onsubmit="handleSaveRekening(event)" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" id="saveEmployeeId" name="employee_id">
          <input type="hidden" id="saveNip" name="nip">
          <input type="hidden" id="saveNik" name="nik">
          <input type="hidden" id="saveSkpdId" name="skpd_id">

          <!-- Rekening Saat Ini (Jika Kondisi B) -->
          <div id="rowRekLama" style="display:none; background:var(--surface-2); border:1px solid var(--border); border-radius:10px; padding:12px 14px; margin-bottom:16px;">
            <div style="font-size:0.74rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">Nomor Rekening Terdaftar Saat Ini</div>
            <div style="font-size:1.05rem; font-weight:800; font-family:monospace; color:#dc2626; margin-top:2px;" id="dispRekLama">—</div>
            <div style="font-size:0.78rem; color:var(--text-2);" id="dispNamaRekLama">—</div>
          </div>

          <!-- Bank Penyalur -->
          <div class="form-group" style="margin-bottom:14px;">
            <label class="form-label">Bank Penyalur Gaji</label>
            <input type="text" class="form-control" value="BANK KALSEL (PT Bank Pembangunan Daerah Kalimantan Selatan)" readonly style="background:var(--surface-2); font-weight:700;">
            <small style="font-size:0.74rem; color:var(--text-3);">Sesuai regulasi penggajian Pemprov Kalsel, rekening wajib Bank Kalsel.</small>
          </div>

          <!-- Nomor Rekening Baru -->
          <div class="grid-2" style="gap:12px; margin-bottom:14px;">
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label">Nomor Rekening Bank Kalsel <span style="color:var(--error);">*</span></label>
              <input type="text" id="noRekBaru" name="no_rek_baru" class="form-control" placeholder="Contoh: 0010301012345" required maxlength="20" style="font-family:monospace; font-weight:700; font-size:1rem;">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label">Ulangi Nomor Rekening <span style="color:var(--error);">*</span></label>
              <input type="text" id="noRekBaruConfirm" name="no_rek_baru_confirm" class="form-control" placeholder="Ketik ulang nomor rekening" required maxlength="20" style="font-family:monospace; font-weight:700; font-size:1rem;">
            </div>
          </div>

          <!-- Nama Pemilik Rekening -->
          <div class="form-group" style="margin-bottom:14px;">
            <label class="form-label">Nama Pemilik Rekening (Sesuai Buku Tabungan) <span style="color:var(--error);">*</span></label>
            <input type="text" id="namaRekBaru" name="nama_rek_baru" class="form-control" placeholder="Contoh: AHMAD FAUZI" required style="text-transform:uppercase; font-weight:600;">
            <small style="font-size:0.74rem; color:var(--text-3);">Harus sama persis dengan nama yang tertera di buku tabungan.</small>
          </div>

          <!-- Nomor WhatsApp Aktif -->
          <div class="form-group" style="margin-bottom:14px;">
            <label class="form-label">Nomor WhatsApp Aktif <span style="color:var(--error);">*</span></label>
            <div style="display:flex; align-items:center;">
              <span style="background:var(--border); padding:8px 12px; border-radius:8px 0 0 8px; font-weight:700; font-size:0.88rem; border:1px solid var(--border); border-right:none;">+62</span>
              <input type="text" id="noHpBaru" name="no_hp_baru" class="form-control" placeholder="81234567890" required style="border-radius:0 8px 8px 0; font-weight:600;">
            </div>
            <small style="font-size:0.74rem; color:var(--text-3);">Notifikasi aktivasi dan info SP2D penggajian akan dikirimkan ke nomor WhatsApp ini.</small>
          </div>

          <!-- Alasan Perubahan (Kondisi B) -->
          <div class="form-group" id="groupAlasan" style="display:none; margin-bottom:14px;">
            <label class="form-label">Alasan Perubahan Rekening <span style="color:var(--error);">*</span></label>
            <textarea id="alasanPerubahan" name="alasan" class="form-control" rows="2" placeholder="Contoh: Rekening lama tertutup / buku tabungan hilang / migrasi kantor cabang"></textarea>
          </div>

          <!-- Berkas Foto Buku Tabungan -->
          <div class="form-group" style="margin-bottom:24px;">
            <label class="form-label">Foto / Scan Halaman Depan Buku Tabungan <span style="color:var(--error);">*</span></label>
            <input type="file" id="fileBukuTabungan" name="file_buku_tabungan" class="form-control" accept="image/jpeg,image/png,image/jpg,application/pdf" required>
            <small style="font-size:0.74rem; color:var(--text-3); display:block; margin-top:4px;">
              <i class="bi bi-info-circle"></i> Pastikan foto menampilkan <strong>Nomor Rekening</strong> dan <strong>Nama Pemilik</strong> secara jelas dan tidak buram (Format: JPG, PNG, atau PDF. Maks. 2 MB).
            </small>
          </div>

          <div style="display:flex; gap:10px;">
            <button type="button" class="btn btn-secondary" onclick="backToStep1()" style="flex:1;">
              <i class="bi bi-arrow-left"></i> Kembali
            </button>
            <button type="submit" id="btnSubmitRekening" class="btn btn-primary" style="flex:2; font-weight:700;">
              <i class="bi bi-send-check-fill"></i> Kirim &amp; Simpan Data
            </button>
          </div>
        </form>
      </div>

      <!-- =================================================================== -->
      <!-- STEP 3: TANDA TERIMA ELEKTRONIK (RECEIPT) -->
      <!-- =================================================================== -->
      <div id="sectionStep3" style="display:none;">
        <div style="text-align:center; padding:10px 0;">
          <div id="iconStatus" style="width:64px; height:64px; border-radius:50%; display:grid; place-items:center; margin:0 auto 16px; font-size:2rem; background:#dcfce7; color:#16a34a;">
            <i class="bi bi-check-lg"></i>
          </div>
          <h2 id="receiptTitle" style="font-size:1.3rem; font-weight:800; margin-bottom:6px;">Aktivasi Rekening Berhasil!</h2>
          <p id="receiptDesc" style="font-size:0.86rem; color:var(--text-2); max-width:480px; margin:0 auto 20px; line-height:1.5;">
            Nomor rekening Anda telah tersimpan dan diverifikasi otomatis oleh sistem.
          </p>
        </div>

        <div class="receipt-box">
          <div style="display:flex; justify-content:space-between; border-bottom:1px solid var(--border); padding-bottom:10px; margin-bottom:12px;">
            <span style="font-size:0.78rem; color:var(--text-3); text-transform:uppercase; font-weight:700;">Nomor Antrean / Bukti</span>
            <span id="rcptId" style="font-family:monospace; font-weight:800; color:var(--accent);">#000</span>
          </div>

          <div style="font-size:0.82rem; line-height:1.8;">
            <div style="display:flex; justify-content:space-between;">
              <span style="color:var(--text-3);">Nama Pegawai:</span>
              <strong id="rcptNama">—</strong>
            </div>
            <div style="display:flex; justify-content:space-between;">
              <span style="color:var(--text-3);">NIP PPPK-PW:</span>
              <strong id="rcptNip" style="font-family:monospace;">—</strong>
            </div>
            <div style="display:flex; justify-content:space-between;">
              <span style="color:var(--text-3);">Unit Kerja (SKPD):</span>
              <span id="rcptSkpd" style="text-align:right; max-width:260px;">—</span>
            </div>
            <div style="display:flex; justify-content:space-between; margin-top:8px; padding-top:8px; border-top:1px dashed var(--border);">
              <span style="color:var(--text-3);">Bank Penyalur:</span>
              <strong>BANK KALSEL</strong>
            </div>
            <div style="display:flex; justify-content:space-between;">
              <span style="color:var(--text-3);">Nomor Rekening:</span>
              <strong id="rcptRek" style="font-family:monospace; font-size:0.95rem; color:#16a34a;">—</strong>
            </div>
            <div style="display:flex; justify-content:space-between;">
              <span style="color:var(--text-3);">Atas Nama:</span>
              <strong id="rcptNamaRek">—</strong>
            </div>
            <div style="display:flex; justify-content:space-between;">
              <span style="color:var(--text-3);">WhatsApp Penerima:</span>
              <strong id="rcptWa" style="font-family:monospace;">—</strong>
            </div>
            <div style="display:flex; justify-content:space-between; margin-top:8px; padding-top:8px; border-top:1px dashed var(--border);">
              <span style="color:var(--text-3);">Status Pengajuan:</span>
              <span id="rcptStatusBadge" class="badge badge-success">AKTIF</span>
            </div>
            <div style="display:flex; justify-content:space-between;">
              <span style="color:var(--text-3);">Waktu Transaksi:</span>
              <span id="rcptWaktu" style="font-family:monospace; font-size:0.78rem;">—</span>
            </div>
          </div>
        </div>

        <div style="margin-top:24px; display:flex; gap:10px; flex-wrap:wrap;">
          <a href="<?= site_url('portal-pegawai') ?>" class="btn btn-primary" style="flex:1; text-align:center; padding:12px; font-weight:700;">
            <i class="bi bi-box-arrow-in-right"></i> Masuk ke Portal Pegawai
          </a>
          <button type="button" class="btn btn-secondary" onclick="window.print()" style="padding:12px 18px;">
            <i class="bi bi-printer"></i> Cetak Bukti
          </button>
        </div>
      </div>

    </div>
  </main>

  <script>
    let verifiedEmpData = null;

    function showAlert(type, message) {
      const box = document.getElementById('alertBox');
      box.style.display = 'block';
      if (type === 'error') {
        box.style.background = '#fee2e2';
        box.style.color = '#991b1b';
        box.style.border = '1px solid #ef4444';
        box.innerHTML = '<i class="bi bi-exclamation-triangle-fill" style="margin-right:6px;"></i> ' + message;
      } else if (type === 'warning') {
        box.style.background = '#fef3c7';
        box.style.color = '#92400e';
        box.style.border = '1px solid #f59e0b';
        box.innerHTML = '<i class="bi bi-exclamation-circle-fill" style="margin-right:6px;"></i> ' + message;
      } else {
        box.style.background = '#dcfce7';
        box.style.color = '#166534';
        box.style.border = '1px solid #86efac';
        box.innerHTML = '<i class="bi bi-check-circle-fill" style="margin-right:6px;"></i> ' + message;
      }
    }

    function hideAlert() {
      document.getElementById('alertBox').style.display = 'none';
    }

    // Handle Verifikasi Identitas
    async function handleVerify(e) {
      e.preventDefault();
      hideAlert();

      const btn = document.getElementById('btnVerify');
      const nip = document.getElementById('verifyNip').value.trim();
      const nik = document.getElementById('verifyNik').value.trim();
      const skpdId = document.getElementById('verifySkpd').value;

      if (!nip || !nik || !skpdId) {
        showAlert('error', 'Silakan lengkapi NIP, NIK 16 digit, dan Unit Kerja SKPD.');
        return;
      }

      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Memverifikasi data kepegawaian...';

      const formData = new FormData();
      formData.append('nip', nip);
      formData.append('nik', nik);
      formData.append('skpd_id', skpdId);

      // CSRF token
      const csrfName = '<?= csrf_token() ?>';
      const csrfHash = document.querySelector('input[name="' + csrfName + '"]').value;
      formData.append(csrfName, csrfHash);

      try {
        const resp = await fetch('<?= site_url('aktivasi-rekening/verify') ?>', {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const res = await resp.json();

        if (!res.success) {
          showAlert('error', res.message || 'Verifikasi gagal. Periksa kembali NIP, NIK, dan Unit Kerja.');
          btn.disabled = false;
          btn.innerHTML = '<i class="bi bi-shield-check"></i> Verifikasi Identitas Saya';
          return;
        }

        verifiedEmpData = res.data;
        showStep2(res.data, nik);
      } catch (err) {
        showAlert('error', 'Terjadi gangguan jaringan saat memverifikasi. Silakan coba lagi.');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-shield-check"></i> Verifikasi Identitas Saya';
      }
    }

    function showStep2(data, rawNik) {
      document.getElementById('sectionStep1').style.display = 'none';
      document.getElementById('sectionStep2').style.display = 'block';

      document.getElementById('pillStep1').className = 'step-pill';
      document.getElementById('pillStep2').className = 'step-pill active';

      document.getElementById('empNama').textContent = data.nama;
      document.getElementById('empNip').textContent = data.nip;
      document.getElementById('empNik').textContent = data.masked_nik;
      document.getElementById('empSkpd').textContent = data.nama_skpd;
      document.getElementById('empJabatan').textContent = data.jabatan;

      document.getElementById('saveEmployeeId').value = data.employee_id;
      document.getElementById('saveNip').value = data.nip;
      document.getElementById('saveNik').value = rawNik;
      document.getElementById('saveSkpdId').value = data.idskpd;

      const badge = document.getElementById('badgeMode');
      const rowLama = document.getElementById('rowRekLama');
      const grpAlasan = document.getElementById('groupAlasan');
      const alasanInput = document.getElementById('alasanPerubahan');

      if (data.mode === 'aktivasi_awal') {
        badge.className = 'badge badge-success';
        badge.textContent = 'Aktivasi Perdana (Langsung Aktif)';
        rowLama.style.display = 'none';
        grpAlasan.style.display = 'none';
        alasanInput.required = false;
      } else {
        badge.className = 'badge badge-warning';
        badge.textContent = 'Perubahan Rekening (Perlu Verifikasi)';
        rowLama.style.display = 'block';
        document.getElementById('dispRekLama').textContent = data.no_rekening_lama || '—';
        document.getElementById('dispNamaRekLama').textContent = data.nama_rek_lama ? 'a.n ' + data.nama_rek_lama : '';
        grpAlasan.style.display = 'block';
        alasanInput.required = true;
      }

      if (data.no_hp_lama) {
        let cleanHp = data.no_hp_lama.replace(/^62/, '').replace(/^0/, '');
        document.getElementById('noHpBaru').value = cleanHp;
      }

      if (data.has_pending && data.pending_info) {
        document.getElementById('alertPendingNotice').style.display = 'block';
        document.getElementById('pendingNoticeId').textContent = '#' + data.pending_info.id;
      } else {
        document.getElementById('alertPendingNotice').style.display = 'none';
      }
    }

    function backToStep1() {
      document.getElementById('sectionStep2').style.display = 'none';
      document.getElementById('sectionStep1').style.display = 'block';

      document.getElementById('pillStep2').className = 'step-pill';
      document.getElementById('pillStep1').className = 'step-pill active';

      const btn = document.getElementById('btnVerify');
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-shield-check"></i> Verifikasi Identitas Saya';
    }

    // Handle Simpan Rekening
    async function handleSaveRekening(e) {
      e.preventDefault();
      hideAlert();

      const noRek = document.getElementById('noRekBaru').value.trim();
      const noRekConf = document.getElementById('noRekBaruConfirm').value.trim();
      const namaRek = document.getElementById('namaRekBaru').value.trim();
      const noHp = document.getElementById('noHpBaru').value.trim();
      const fileInput = document.getElementById('fileBukuTabungan');

      if (noRek !== noRekConf) {
        showAlert('error', 'Nomor rekening dan konfirmasi nomor rekening tidak cocok.');
        return;
      }

      if (fileInput.files.length === 0) {
        showAlert('error', 'Foto buku tabungan Bank Kalsel wajib diunggah.');
        return;
      }

      const file = fileInput.files[0];
      if (file.size > 2 * 1024 * 1024) {
        showAlert('error', 'Ukuran foto buku tabungan melebihi 2 MB. Silakan kompres atau pilih berkas yang lebih kecil.');
        return;
      }

      const btn = document.getElementById('btnSubmitRekening');
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Mengunggah & Memproses...';

      const form = document.getElementById('formRekening');
      const formData = new FormData(form);

      // CSRF token
      const csrfName = '<?= csrf_token() ?>';
      const csrfHash = document.querySelector('input[name="' + csrfName + '"]').value;
      formData.set(csrfName, csrfHash);

      try {
        const resp = await fetch('<?= site_url('aktivasi-rekening/save') ?>', {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const res = await resp.json();

        if (!res.success) {
          showAlert('error', res.message || 'Gagal menyimpan rekening.');
          btn.disabled = false;
          btn.innerHTML = '<i class="bi bi-send-check-fill"></i> Kirim & Simpan Data';
          return;
        }

        showReceipt(res);
      } catch (err) {
        showAlert('error', 'Terjadi kesalahan sistem saat mengirim data. Pastikan jaringan stabil.');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-send-check-fill"></i> Kirim & Simpan Data';
      }
    }

    function showReceipt(res) {
      document.getElementById('sectionStep2').style.display = 'none';
      document.getElementById('sectionStep3').style.display = 'block';

      document.getElementById('pillStep2').className = 'step-pill';
      document.getElementById('pillStep3').className = 'step-pill active';

      const rcpt = res.receipt;
      document.getElementById('rcptId').textContent = '#' + rcpt.submission_id;
      document.getElementById('rcptNama').textContent = rcpt.nama;
      document.getElementById('rcptNip').textContent = rcpt.nip;
      document.getElementById('rcptSkpd').textContent = rcpt.skpd;
      document.getElementById('rcptRek').textContent = rcpt.no_rek_baru;
      document.getElementById('rcptNamaRek').textContent = rcpt.nama_rek_baru;
      document.getElementById('rcptWa').textContent = '+' + rcpt.no_hp_baru;
      document.getElementById('rcptWaktu').textContent = rcpt.waktu;

      const icon = document.getElementById('iconStatus');
      const title = document.getElementById('receiptTitle');
      const desc = document.getElementById('receiptDesc');
      const statusBadge = document.getElementById('rcptStatusBadge');

      if (res.status === 'approved') {
        icon.style.background = '#dcfce7';
        icon.style.color = '#16a34a';
        icon.innerHTML = '<i class="bi bi-check-lg"></i>';
        title.textContent = 'Aktivasi Rekening Berhasil!';
        desc.textContent = 'Rekening Bank Kalsel Anda telah aktif langsung di sistem PW-PAYROLL untuk penyaluran gaji berikutnya. Notifikasi konfirmasi telah dikirimkan ke WhatsApp Anda.';
        statusBadge.className = 'badge badge-success';
        statusBadge.textContent = 'AKTIF / TERVERIFIKASI';
      } else {
        icon.style.background = '#fef3c7';
        icon.style.color = '#d97706';
        icon.innerHTML = '<i class="bi bi-hourglass-split"></i>';
        title.textContent = 'Pengajuan Perubahan Terkirim!';
        desc.textContent = 'Pengajuan perubahan rekening Anda telah masuk ke antrean verifikasi Operator SKPD demi keamanan rekening gaji. Anda akan menerima notifikasi WhatsApp setelah operator menyetujuinya.';
        statusBadge.className = 'badge badge-warning';
        statusBadge.textContent = 'MENUNGGU VERIFIKASI OPERATOR';
      }
    }
  </script>
</body>
</html>

