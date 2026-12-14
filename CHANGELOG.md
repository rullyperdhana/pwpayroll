# Catatan Perubahan (Changelog) — PW-PAYROLL

Semua perubahan penting, pembaruan fitur, dan perbaikan bug pada aplikasi **PW-PAYROLL** (Sistem Penggajian PPPK Paruh Waktu Pemerintah Provinsi Kalimantan Selatan) didokumentasikan di berkas ini.

Format penomoran versi mengacu pada prinsip **[Semantic Versioning 2.0.0](https://semver.org/lang/id/)**:
- **MAJOR (`vX.0.0`)**: Perubahan arsitektur besar / pembaharuan regulasi APBD yang mengubah alur secara signifikan.
- **MINOR (`v0.X.0`)**: Penambahan modul baru, fitur baru, atau peningkatan fungsional yang kompatibel ke belakang.
- **PATCH (`v0.0.X`)**: Perbaikan bug (*bug fixes*), penambalan keamanan, pemeliharaan kode, atau penyempurnaan UI.

---

## [v2.33.10] - 2026-12-14

### 🔐 Penguncian Edit Data Pokok & Unit Kerja Pegawai (Khusus Superadmin)
- **Penguncian 9 Atribut Utama Saat Edit Pegawai (`app/Views/pegawai/form.php`, `app/Controllers/PegawaiController.php`)**:
  - Membatasi hak ubah (*edit*) untuk 9 atribut pegawai terdaftar hanya bagi peran `superadmin`: **Nama Lengkap (Beserta Gelar)**, **Tempat Lahir**, **Tanggal Lahir**, **Sumber Dana**, **Golongan / Ruang**, **Nama Jabatan**, **UPT / Bidang / Cabang Dinas**, **Satuan Kerja (Satker)**, serta **Tingkat Ijazah & Pendidikan**.
  - Peran non-`superadmin` (`admin`, `koordinator`, `operator`) tetap dapat mengisi atribut tersebut saat **tambah pegawai baru**, namun saat mengubah data pegawai terdaftar seluruh kolom terkunci (`readonly`/`disabled`) dan nilainya tetap dipertahankan secara ketat di sisi server (`PegawaiController::save()`).
- **Pembatasan Ubah Sumber Dana Massal (`app/Views/pegawai/index.php`, `app/Controllers/PegawaiController.php`)**:
  - Menyembunyikan tombol **Ubah Sumber Dana Massal** dan membatasi aksi `PegawaiController::updateSumberDanaBulk()` khusus untuk `superadmin`.

---

## [v2.33.9] - 2026-12-14

### 🧾 Input Opsional Potongan Pajak Manual pada Form Pegawai
- **Kolom Potongan Pajak Manual (`app/Views/pegawai/form.php`, `app/Controllers/PegawaiController.php`)**:
  - Menambahkan kolom opsional **Potongan Pajak Manual (PPh 21)** pada form tambah/ubah pegawai (`/pegawai/create` & `/pegawai/edit/{id}`).
  - Jika dibiarkan **kosong**, sistem otomatis menghitung PPh 21 sesuai aturan TER (PP 58/2023). Jika diisi angka nominal, nilai potongan pajak manual akan menggantikan kalkulasi TER dan langsung tercermin pada estimasi gaji bersih serta daftar pembayaran gaji.

---

## [v2.33.8] - 2026-12-14

### 🔒 Pembatasan Tombol & Aksi Hitung Pajak TER Massal (Khusus Superadmin)
- **Hanya Superadmin (`app/Views/pegawai/index.php`, `app/Controllers/PegawaiController.php`)**:
  - Menyembunyikan tombol **Hitung Pajak TER Massal** bagi seluruh peran selain `superadmin` (termasuk `admin`, `koordinator`, `operator`, dan `verifikator`).
  - Menambahkan validasi peran `superadmin` pada `PegawaiController::recalculateTaxBulk()` agar aksi hitung pajak massal hanya dapat dieksekusi oleh Superadmin.

---

## [v2.33.7] - 2026-12-14

### 🖨️ Pilihan Cetak Per UPTD / Satker, Jabatan & Sumber Dana (`/pegawai/print`)
- **Filter & Pemisahan Halaman Otomatis Per UPTD (`app/Helpers/payroll_helper.php`, `app/Views/pegawai/print.php`)**:
  - Menambahkan bilah filter interaktif pada pratinjau cetak `/pegawai/print` untuk memilih **Mode** (*Pisah Halaman per UPTD* atau *Gabungan Semua*), memilih **UPTD / Unit Kerja** tertentu (termasuk *Induk SKPD (Tanpa UPT)* maupun `satker`), **Sumber Dana**, dan **Jabatan** tanpa menghilangkan filter utama dari halaman `/pegawai`.
  - Memperluas `render_print_daftar_filter_bar()` dengan parameter opsional `$preserveParams` untuk mempertahankan parameter filter SKPD Induk / Status / NIK / Pencarian saat mengganti opsi cetak.

---

## [v2.33.6] - 2026-12-14

### 🛠️ Perbaikan Error Cetak Daftar Pegawai (`/pegawai/print`)
- **Import `ReportSettingModel` & Timeout Guard (`PegawaiController.php`)**:
  - Menambahkan `use App\Models\ReportSettingModel;` pada `PegawaiController.php` untuk mengatasi error fatal `Class "App\Controllers\ReportSettingModel" not found` saat mengakses `/pegawai/print`.
  - Menambahkan `@set_time_limit(120)` pada `PegawaiController::printList()` untuk mencegah *request timeout* saat mencetak seluruh data pegawai tanpa filter.

---

## [v2.33.5] - 2026-12-14

### 🖨️ Fitur Cetak Daftar Data Pegawai A4 Landscape (`/pegawai/print`)
- **Cetak Daftar Nominatif Data Pegawai (`PegawaiController::printList`, `app/Views/pegawai/print.php`, `app/Views/pegawai/index.php`)**:
  - Menambahkan tombol **Cetak Daftar (A4)** pada halaman Data Pegawai (`/pegawai`) yang mengikuti seluruh filter aktif (SKPD / pohon sub-unit, Status Keaktifan, Sumber Dana, Status NIK, dan kata kunci pencarian) serta menghormati izin RBAC `export` pada modul `pegawai`.
  - Menyediakan lembar cetak resmi format **A4 Landscape** lengkap dengan Kop Surat SKPD, ringkasan filter aktif, tabel nominatif pegawai (NIP, NIK, SKPD/Unit, Jabatan/Gol/PTKP, Sumber Dana, Rekening Bank, Gaji Pokok, Potongan, Gaji Bersih), baris total keseluruhan, dan blok tanda tangan Kepala SKPD serta Bendahara.

---

## [v2.33.4] - 2026-12-14

### 🧹 Kategori Pembersihan Log Riwayat Mutasi Terpisah (`/settings?tab=system`)
- **Pembersihan Log Mutasi Tanpa Menghapus Master Pegawai (`SettingController.php`, `settings/index.php`)**:
  - Menambahkan kategori terpisah **Log Riwayat Mutasi & Perubahan Status (`/mutasi`)** (`mutasi_logs`) pada menu *Pembersihan & Reset Data Uji Coba / Dummy* (`/settings?tab=system`).
  - Memungkinkan Superadmin mengosongkan `riwayat_mutasi_pegawai` secara aman tanpa menyentuh `pegawai_pw`, dengan proteksi validasi **Kode Otorisasi Keamanan dinamis**.

---

## [v2.33.3] - 2026-12-14

### 🔐 Sinkronisasi Tampilan Tombol Aksi dengan Matriks Hak Akses (RBAC UI Guards)
- **Penyembunyian Tombol Otomatis Berdasarkan Hak Akses (`app/Views/**`)**:
  - Membungkus seluruh tombol dan form aksi (`create`, `edit`, `delete`, `export`, `verify`, `mutasi`) di modul Kepegawaian (`pegawai/index.php`, `form.php`, `mutasi.php`, `laporan.php`), Penggajian (`payment/*`, `thr/*`, `gaji13/*`, `gaji_susulan/*`, `verifikasi_sp2d/index.php`), Master & Anggaran (`master/rka.php`, `pptk.php`, `report_settings.php`, `skpd.php`, `perencanaan_anggaran/index.php`), Eksekutif & Monitoring (`dashboard/index.php`, `monitoring/index.php`, `rekon_iwp/index.php`, `executive/index.php`), serta Administrasi (`users/index.php`, `settings/index.php`) menggunakan pengecekan `$canAction(...)` / `$canAccess(...)`.
  - Pengguna (seperti `operator`, `koordinator`, `verifikator`, maupun akun dengan izin kustom) tidak akan lagi melihat tombol untuk aksi yang tidak diizinkan bagi perannya (misal tombol Hapus Pegawai, Tambah/Ubah/Hapus RKA bagi Operator, atau tombol Tambah/Hapus pada Verifikator).
- **Penyelarasan Backend Export Laporan SDM (`app/Controllers/PegawaiController.php`)**:
  - Menambahkan validasi `$this->can('export', 'laporan-pegawai')` pada `printLaporan()` dan `exportLaporanExcel()` agar konsisten dengan hak akses tombol ekspor pada tampilan.

---

## [v2.33.2] - 2026-12-14

### 🛠️ Perbaikan Re-Aktivasi Pegawai BUP oleh Superadmin & Reset Dummy Verifikasi SP2D
- **Re-Aktivasi Pegawai `Pensiun/BUP` → `Aktif` oleh Superadmin (`BaseController.php`, `PegawaiController.php`, `pegawai/index.php`, `mutasi.php`, `form.php`)**:
  - Memperbaiki properti `$this->currentUser` yang belum diinisialisasi pada `BaseController` sehingga pengecekan role `superadmin` pada `processMutasi()` dan `save()` kini berjalan akurat.
  - Saat Superadmin mengaktifkan kembali pegawai `Pensiun/BUP` ke `Aktif`, atribut `tgl_nonaktif`, `no_sk_pensiun`, `tgl_sk_pensiun`, `tmt_pensiun`, dan `file_sk_pensiun` pada profil aktif otomatis dibersihkan (riwayat tetap tersimpan di `riwayat_mutasi_pegawai`), serta opsi **Aktif Kembali** otomatis terpilih saat modal dibuka pada pegawai non-aktif.
- **Pembersihan & Reset Data Uji Coba `/verifikasi-sp2d` (`SettingController.php`, `settings/index.php`)**:
  - Menambahkan kategori **Verifikasi & Ceklist Berkas SP2D (`/verifikasi-sp2d`)** pada menu *Pembersihan & Reset Data Uji Coba / Dummy* (`/settings?tab=system`) untuk mengosongkan `tb_verifikasi_sp2d` (ceklist PPPK-PW & nilai dasar eksternal PNS/PPPK/KD-WKD/TPP), terintegrasi dengan tombol preset transaksi/penuh.
  - Melindungi akun berperan `verifikator` agar tidak ikut terhapus saat membersihkan akun operator SKPD dummy.

---

## [v2.33.1] - 2026-12-14

### 🛡️ Perbaikan Validasi CSRF & Payload Penentuan SKPD Verifikator (`The action you requested is not allowed`)
- **CSRF Berbasis Sesi (`app/Config/Security.php`)**:
  - Mengubah penyimpanan token CSRF dari `cookie` menjadi `session` (*Synchronizer Token Pattern*, `$regenerate = false`) sehingga bebas dari bentrok cookie ganda di belakang reverse proxy/Cloudflare maupun kadaluwarsa token saat membuka beberapa tab sekaligus.
- **Kompresi Payload Pilihan SKPD Verifikator (`app/Views/users/index.php`, `app/Controllers/UserController.php`)**:
  - Menggabungkan pilihan multi-SKPD Verifikator ke dalam 1 field ringkas `verifikator_skpd_csv` saat submit form sehingga tidak memicu pembatasan array POST pada WAF/server.

---

## [v2.33.0] - 2026-12-14

### 🎯 Pembagian Cakupan SKPD Binaan untuk Peran `Verifikator` (`/users` & `/verifikasi-sp2d`)
- **Penugasan Multi-SKPD Verifikator (`UserModel.php`, `UserController.php`, `users/index.php`)**:
  - Menambahkan kolom `verifikator_skpd_ids` (`TEXT NULL`, migrasi otomatis) pada tabel `users`.
  - Saat membuat atau mengedit akun **Verifikator**, Admin/Superadmin kini dapat memilih cakupan **Seluruh SKPD Pemprov Kalsel** *(default)* atau **SKPD Tertentu** menggunakan daftar centang SKPD dengan pencarian cepat (*searchable multi-SKPD checklist*).
  - Tabel daftar pengguna otomatis menampilkan badge jumlah & ringkasan SKPD binaan Verifikator.
- **Penegakan Cakupan SKPD Otomatis (`BaseController.php`, `AuthController.php`, `VerifikasiSp2dController.php`)**:
  - Verifikator dengan SKPD tertentu hanya melihat, memfilter, mencetak, mengekspor, dan memverifikasi berkas SP2D milik SKPD binaannya (langsung berlaku secara *real-time* saat Admin mengubah penugasan SKPD).

---

## [v2.32.4] - 2026-12-13

### 🔒 Pengetatan Login Portal Mandiri Pegawai (Wajib NIP + NIK 16 Digit)
- **Nonaktifkan Autentikasi Tanggal Lahir (`PortalPegawaiController.php`, `auth/login.php`, `portal/login.php`)**:
  - Menghapus opsi login menggunakan tanggal lahir pada Portal Mandiri Pegawai PPPK-PW (karena tanggal lahir dapat ditebak dari 8 digit awal NIP) sehingga kini wajib mencocokkan **NIP + NIK KTP 16 Digit** menggunakan perbandingan *constant-time* (`hash_equals`).
  - Mengubah kolom input NIK menjadi bertipe `password` (*masked*, `inputmode="numeric"`, `maxlength="16"`) lengkap dengan tombol tampil/sembunyikan NIK pada halaman `/login?tab=pegawai` dan `/portal-pegawai`.

---

## [v2.32.3] - 2026-12-13

### 🔍 Monitoring & Filter Kelengkapan NIK Pegawai (`/pegawai`)
- **Statistik & Filter `Status NIK` (`PegawaiModel.php`, `PegawaiController.php`, `pegawai/index.php`)**:
  - Menambahkan pita monitoring kelengkapan NIK di halaman `/pegawai` yang menampilkan jumlah & persentase pegawai yang belum memiliki NIK sesuai cakupan SKPD/filter, lengkap dengan tombol 1-klik **Tampilkan Belum Ada NIK** dan **Export Belum Ada NIK** (`.xls`).
  - Menambahkan filter dropdown **Status NIK** (`Belum Ada NIK` / `Sudah Ada NIK`) yang terintegrasi penuh dengan pagination & **Export Excel**.
  - Menampilkan baris **NIK** di bawah NIP pada setiap baris pegawai beserta indikator peringatan merah **`NIK belum diisi`** bila masih kosong.

---

## [v2.32.2] - 2026-12-13

### 🪪 Upload Batch Update NIK & NPWP Pegawai (`.csv` / `.xlsx`)
- **Tombol & Modal Update NIK & NPWP di `/pegawai` (`Routes.php`, `PegawaiController::importNikNpwp()`, `pegawai/index.php`)**:
  - Menambahkan endpoint `POST pegawai/nik-import` khusus **Superadmin & Admin BPKAD** untuk memperbarui kolom `nik` dan `npwp` secara massal berdasarkan `NIP` tanpa mengubah data gaji, SKPD, jabatan, atau rekening pegawai.
  - Mendukung unggah berkas `.csv` (UTF-8 BOM, format teks Excel `="..."`, delimiter `,` atau `;`) maupun `.xlsx` berisi kolom `NIP`, `NIK`, dan opsional `NPWP`, dengan opsi **Samakan NPWP = NIK (16 Digit)** dan **Hanya isi yang masih kosong**.
  - Diproses menggunakan `updateBatch()` per 500 baris dalam transaksi database sehingga aman dan cepat untuk 6.000+ pegawai, serta tercatat di `AuditLogger` (`IMPORT_NIK_NPWP`).

---

## [v2.32.1] - 2026-12-12

### 🌲 Sidebar Menu Model Tree / Accordion Cerdas
- **Navigasi Sidebar Ringkas & Terstruktur (`public/assets/css/app.css`, `app/Views/layouts/main.php`)**:
  - Menempatkan **Dashboard Utama** di bagian paling atas untuk akses 1 klik tanpa terlipat.
  - Mengubah 5 kelompok menu (**Eksekutif & Pengawasan**, **Kepegawaian (SDM)**, **Penggajian (Payroll)**, **Perencanaan & Anggaran**, **Administrasi & Sistem**) menjadi cabang *tree/accordion* (`.nav-tree-group`) dengan garis indentasi halus.
  - Grup menu halaman aktif otomatis terbuka (`has-active is-open`), badge angka pendaftar *pending* tetap terlihat pada induk **Administrasi & Sistem** saat grup terlipat, dan kondisi buka/tutup per grup tersimpan di `localStorage` (`pw_sidebar_tree_open`).

---

## [v2.32.0] - 2026-12-12

### 🔐 Single Sign-On (SSO) Login dengan Google (OAuth 2.0 / OIDC)
- **Klien OAuth 2.0 Tanpa Dependensi Tambahan (`app/Libraries/GoogleSsoClient.php`)**:
  - Menangani otorisasi `accounts.google.com`, pertukaran `authorization_code` ke `oauth2.googleapis.com/token`, verifikasi profil (`email_verified = true`) via `openidconnect.googleapis.com/v1/userinfo`, serta dukungan filter domain email opsional (`google_sso_allowed_domains`) dan fallback variabel `.env` (`GOOGLE_SSO_CLIENT_ID`, `GOOGLE_SSO_CLIENT_SECRET`).
- **Route & Pencocokan Akun Ketat (`Routes.php`, `AuthController.php`)**:
  - Menambahkan endpoint publik `GET auth/google` (`googleRedirect()`) dan `GET auth/google/callback` (`googleCallback()`) lengkap dengan validasi anti-CSRF `state` berbatas waktu (10 menit), pencocokan eksklusif terhadap akun aktif di tabel `users` berdasarkan alamat email, dukungan pilihan Tahun Anggaran, dan pencatatan `AuditLogger` (`LOGIN_SSO_SUCCESS` / `LOGIN_SSO_FAILED`).
- **Antarmuka Login & Panel Pengaturan (`auth/login.php`, `SettingController.php`, `settings/index.php`)**:
  - Menambahkan tombol **"Masuk dengan Google (SSO)"** pada form login Operator/Verifikator/Admin bila fitur diaktifkan.
  - Menambahkan panel konfigurasi **SSO Google (OAuth 2.0)** pada `/settings?tab=login` lengkap dengan tampilan *Authorized Redirect URI* siap salin (`Salin URI`), Client ID, Client Secret, dan filter domain.

---

## [v2.31.2] - 2026-12-12

### 📱 Optimasi Mobile-First Halaman Verifikasi & Monitoring SP2D (`/verifikasi-sp2d`)
- **Tampilan Kartu Accordion SKPD Khusus Mobile (`app/Views/verifikasi_sp2d/index.php`, `<= 768px`)**:
  - Menampilkan `#verifMobileView` berbentuk kartu SKPD ringkas yang dapat dibuka-tutup per SKPD, lengkap dengan **Mini-Pill Status ukuran jari** (tap langsung ke modal ceklist), progress bar verifikasi, pencarian cepat SKPD *real-time* (`#mobileSkpdSearch`), serta tombol **Buka Semua / Tutup Semua SKPD**.
  - Rincian anak menampilkan perbandingan **Nilai Dasar / Sistem vs Rekap SPM** dalam kartu vertikal tanpa *horizontal scrolling*, status kelengkapan, No. SP2D, dan tombol aksi penuh yang nyaman ditekan di layar smartphone.
- **Tata Letak Header, Kategori, KPI, Filter & Modal Ramah Smartphone (`<= 640px`)**:
  - Tombol header menjadi grid 2 kolom rapat, tab kategori dapat digeser horizontal (*swipeable*), KPI menjadi grid 2 kolom, form filter lanjutan terlipat otomatis (`#verifFilterToggle`), dan tabel 5 kolom di `#verifikasiModal` bertransformasi menjadi kartu bertumpuk bebas *auto-zoom* iOS (`font-size: 16px`).

---

## [v2.31.1] - 2026-12-12

### 🌳 Model Tree per SKPD + Mini-Pill Status pada Monitoring SP2D (`/verifikasi-sp2d`)
- **Tampilan Default Model Tree per SKPD (`app/Views/verifikasi_sp2d/index.php`)**:
  - Mengelompokkan baris monitoring per **SKPD / Unit Kerja** dalam mode lipat (collapsed by default) dengan konektor cabang bernomor (`01.`, `02.`, `03.`, ...) berurutan: `Gaji PNS` → `Gaji PPPK` → `PPPK-PW` → `KD & WKD` → `TPP PNS` → `TPP PPPK`.
  - Setiap baris induk SKPD menampilkan total berkas, total Acuan Netto, progress bar verifikasi (`Sesuai/SP2D`, `Revisi/Selisih`, `Diterima`, `Belum Dicek`), serta deretan **Mini-Pill Status** yang dapat diklik langsung untuk membuka modal ceklist Verifikator (`#verifikasiModal`).
  - Dilengkapi tombol **Buka Semua / Tutup Semua** serta *view switcher* **Tree per SKPD** vs **Tabel Biasa** (tersimpan di `localStorage`).

---

## [v2.31.0] - 2026-12-12

### 💼 Dukungan Verifikasi & Ceklist TPP PNS & TPP PPPK (`/verifikasi-sp2d`)
- **Kategori Baru `TPP PNS` & `TPP PPPK` (`VerifikasiSp2dModel.php`, `VerifikasiSp2dController.php`)**:
  - Menambahkan kolom `sys_bruto` & `usulan_bruto` (migrasi otomatis) serta tab filter kategori **TPP PNS** (`tpp_pns`) dan **TPP PPPK** (`tpp_pppk`).
  - Mendukung 5 komponen standar TPP: **`JUM.PEG`**, **`NILAI SPM BRUTO TPP`**, **`IWP 1 %`**, **`PPH TPP`**, dan **`NETTO`**.
- **Template Excel TPP Tunggal, Upload Massal & Input Satuan (`verifikasi-sp2d/template-tpp`, `verifikasi_sp2d/index.php`, `print.php`)**:
  - Menambahkan tombol **Template TPP** (`.xlsx`) dengan dropdown `KATEGORI` (`TPP_PNS`, `TPP_PPPK`), seluruh SKPD PW-PAYROLL, dan 5 kolom header TPP.
  - Modal ceklist Verifikator & modal Input Satuan Admin otomatis menyesuaikan tampilan kolom (`NILAI SPM BRUTO TPP`, `IWP 1 %`, `PPH TPP`, `NETTO`) untuk baris/kategori TPP, termasuk pada Ekspor CSV & Cetak Rekap A4 Landscape.

---

## [v2.30.1] - 2026-12-12

### 📄 Template Excel Tunggal Nilai Dasar SP2D dengan Pilihan Kolom `KATEGORI`
- **1 Template Excel Multi-Kategori (`VerifikasiSp2dController::downloadTemplate()`)**: Menyatukan template Excel menjadi 1 berkas berisi kolom `KATEGORI` (dengan validasi *dropdown* Excel `PNS,PPPK,KD_WKD`), blok baris SKPD untuk `PNS` & `PPPK`, serta baris `KD_WKD`.
- **Upload Otomatis Multi-Kategori (`VerifikasiSp2dController::importBaseline()`, `verifikasi_sp2d/index.php`)**: Mode default **Otomatis dari Kolom `KATEGORI`** membaca pilihan `PNS` / `PPPK` / `KD_WKD` per baris dalam 1 kali upload (tetap mendukung pilihan fallback kategori tunggal untuk file lama tanpa kolom `KATEGORI`).

---

## [v2.30.0] - 2026-12-12

### 📊 Verifikasi SP2D Multi-Kategori (PNS, PPPK Penuh, KD & WKD) + Upload Nilai Dasar & Pencocokan 5 Kolom SPM
- **Dukungan Multi-Kategori & Pencocokan 5 Kolom Rekap SPM (`VerifikasiSp2dModel.php`, `VerifikasiSp2dController.php`)**:
  - Memperluas `/verifikasi-sp2d` dengan tab & filter kategori: **PPPK Paruh Waktu** (otomatis dari sistem PW-PAYROLL), **PNS**, **PPPK Penuh Waktu**, dan **KD & WKD** (dari aplikasi lain).
  - Menambahkan kolom nilai dasar & Rekap SPM 5 komponen standar: **`JUM.PEG`**, **`1%`**, **`8%`**, **`PPH`**, dan **`Netto`** beserta pencocokan otomatis per kolom dan indikator keseluruhan **`COCOK (5/5)`** vs **`SELISIH`** di modal Verifikator maupun CSV/Cetak A4.
- **Template Excel SKPD PW-PAYROLL, Upload Massal & Input Satuan oleh Admin (`verifikasi_sp2d/index.php`)**:
  - **Download Template Excel (`.xlsx`)**: otomatis memuat seluruh Kode & Nama SKPD dari PW-PAYROLL + baris `KD & WKD` beserta 5 header (`JUM.PEG`, `1%`, `8%`, `PPH`, `Netto`).
  - **Upload Nilai Dasar (`.xlsx` / `.csv`)**: Admin mengunggah nilai dasar acuan per kategori/jenis/bulan; re-upload aman (upsert otomatis) dan melewati baris bernilai `0`.
  - **Input / Edit Satuan**: Admin dapat menambah atau mengoreksi satuan per SKPD atau unit khusus `KD & WKD` tanpa perlu upload ulang seluruh file Excel.

---

## [v2.29.0] - 2026-12-12

### 📋 Modul Verifikasi, Ceklist & Monitoring Berkas SP2D + Peran Baru `Verifikator`
- **Role Baru `Verifikator` (`PermissionManager.php`, `BaseController.php`, `UserController.php`, `users/index.php`)**:
  - Menambahkan peran baru `verifikator` (*Verifikator Berkas SP2D (BPKAD)*) dengan cakupan seluruh SKPD serta penyesuaian otomatis skema ENUM kolom `users.role` via `PermissionManager::ensureRoleSchema()`.
  - Menambahkan modul RBAC `verifikasi-sp2d` (SKPD/Koordinator mendapat akses pantau read-only, Verifikator/Admin/Superadmin mendapat akses ceklist & verifikasi penuh).
- **Dashboard Monitoring & Ceklist Berkas Usulan SP2D (`/verifikasi-sp2d`, `VerifikasiSp2dModel.php`, `VerifikasiSp2dController.php`, `verifikasi_sp2d/index.php`, `verifikasi_sp2d/print.php`)**:
  - Menampilkan 6 kartu KPI monitoring real-time (*Total Usulan Masuk*, *Belum Dicek*, *Dicetak & Diterima*, *Perlu Revisi / Selisih*, *Sesuai & Layak SP2D*, *SP2D Terbit*) untuk **Gaji Bulanan, Gaji Susulan, THR, dan Gaji Ke-13**.
  - Form ceklist simpel oleh Verifikator: input **Jumlah Pegawai & Nominal Usulan** untuk dicocokkan otomatis (`COCOK` vs `SELISIH`) terhadap data sistem PW-PAYROLL, 6 item ceklist kelengkapan (termasuk status *Daftar sudah dicetak* & *Berkas fisik diterima*), status verifikasi, catatan, serta input **No. SPP / SPM / SP2D opsional** yang dapat diisi belakangan.
  - Dilengkapi cetak rekap **A4 Landscape** (`/verifikasi-sp2d/print`) dan **Ekspor CSV** (`/verifikasi-sp2d/export`).

---

## [v2.28.1] - 2026-12-12

### 🛡️ Penguatan Keamanan Pendaftaran Operator (`/register`) & Kebijakan Kata Sandi Wajib Simbol
- **Proteksi Cloudflare Turnstile pada `/register` (`AuthController.php`, `auth/register.php`)**: Menambahkan widget Cloudflare Turnstile pada formulir pendaftaran operator mandiri serta verifikasi server via `TurnstileVerifier::verify()` di `AuthController::attemptRegister()`.
- **Kebijakan Kata Sandi Wajib Simbol (`PasswordPolicy.php`, `auth/register.php`, `auth/profile.php`)**: Memperketat `PasswordPolicy::validate()` agar mewajibkan minimal **1 simbol** (`!@#$%^&*` dll.) selain panjang minimal 8 karakter, huruf besar, huruf kecil, dan angka, lengkap dengan *real-time checklist* 5 aturan di `/register` maupun `/profile`.
- **Wajib Unggah SK Penunjukan Khusus PDF Maks. 2 MB (`AuthController.php`, `auth/register.php`)**: Mengubah unggahan SK Penunjukan dari opsional menjadi **wajib** dengan validasi berlapis di client dan server (khusus file `.pdf`, MIME PDF, pengecekan *magic bytes* `%PDF-`, dan batas ukuran maksimal **2 MB**).

---

## [v2.28.0] - 2026-12-11

### 🚫 Penyesuaian Batas Usia Pensiun (BUP) & Blokir Otomatis + Pop-Out Peringatan di Pembuatan Gaji
- **Pengaturan Usia BUP Global & Per Pegawai (`settings/index.php`, `SettingController.php`, `pegawai/form.php`, `PegawaiController.php`, `PegawaiModel.php`)**:
  - Menambahkan pengaturan **Usia BUP Default Sistem (Tahun)** pada tab **Kebijakan** (`/settings?tab=policy`, default `58`, rentang `40–75` tahun).
  - Menambahkan input **Usia BUP (Tahun)** langsung di form tambah/edit pegawai ([pegawai/form.php](app/Views/pegawai/form.php)) agar pegawai jabatan fungsional tertentu (misal `60` tahun) dapat disesuaikan per orang tanpa mengganggu default sistem.
  - Menyinkronkan perhitungan `getBupWarnings()` pada Dashboard & Riwayat Mutasi dengan pengaturan `default_usia_bup`.
- **Blokir Otomatis Pegawai Melewati TMT BUP + Pop-Out Peringatan (`payroll_helper.php`, 4 Controller & 4 View Pembuatan Gaji)**:
  - Menambahkan helper `default_usia_bup()` dan `evaluate_employee_bup()` (TMT BUP = tanggal 1 bulan berikutnya setelah ulang tahun ke-`usia_bup`).
  - Pada pembuatan **Gaji Bulanan, Gaji Susulan, THR, dan Gaji-13**: pegawai aktif yang sudah memasuki/melewati TMT BUP pada periode gaji tersebut **otomatis dikunci di tabel** dengan badge **`Terkunci BUP (TMT ...)`**, memunculkan **pop-out `#bupBlockedModal`** berisi daftar nama, NIP, tanggal lahir, usia BUP, TMT BUP, dan tombol pintasan ke *Riwayat Mutasi & BUP*, serta ditolak di sisi server saat proses simpan.

---

## [v2.27.1] - 2026-12-11

### 🚀 Optimasi Pembuatan Daftar Gaji Skala Ribuan Pegawai (Anti-Limit `max_input_vars` & `insertBatch`)
- **Kompresi Payload Form ke JSON (`payment/create.php`, `gaji_susulan/create.php`, `thr/create.php`, `gaji13/create.php`)**: Saat menyimpan daftar gaji (Gaji Bulanan, Gaji Susulan, THR, dan Gaji-13), data pilihan pegawai dikompresi di sisi klien ke dalam 1 field `payload_json` dan input per baris dinonaktifkan sebelum submit sehingga tidak melampaui batas `max_input_vars` PHP (default `1000`) ketika memproses 2.500+ pegawai sekaligus, dilengkapi tombol loading anti double-submit.
- **Batch Insert 500 Baris & Batas Eksekusi (`PaymentController`, `GajiSusulanController`, `ThrController`, `Gaji13Controller`)**:
  - Menambahkan dukungan `payload_json` (dengan fallback kompatibel untuk format POST lama) serta `@set_time_limit(180);`.
  - Mengganti loop ribuan query `INSERT` satuan menjadi `insertBatch()` per 500 baris di dalam transaksi database agar penyimpanan ribuan detail pegawai selesai dalam hitungan milidetik tanpa timeout di server produksi.

---

## [v2.27.0] - 2026-12-11

### 🖨️ Cetak Daftar Gaji Pisah Halaman Otomatis per UPT + Pilihan Filter (Bulanan, Susulan, THR, Gaji-13)
- **Helper Terpusat (`payroll_helper.php`, `ThrModel.php`, `Gaji13Model.php`)**: Menambahkan `prepare_print_daftar_groups()` dan `render_print_daftar_filter_bar()` serta melengkapi kolom `upt` dan `satker` pada `ThrModel::getDetails()` dan `Gaji13Model::getDetails()`.
- **Default Pisah Halaman per UPT & Filter Interaktif (`payment/print_daftar.php`, `gaji_susulan/print_daftar.php`, `thr/print_daftar.php`, `gaji13/print_daftar.php`)**:
  - Secara default, pratinjau & cetak Daftar Pembayaran otomatis dipisah per **UPT / Bidang** (*Induk SKPD* di urutan pertama, diikuti setiap UPT dengan nomor urut `1..N`, jumlah total, terbilang, kop surat, dan blok tanda tangan masing-masing halaman).
  - Tersedia toolbar pilihan di bar atas pratinjau (tersembunyi saat print/PDF): **Mode Cetak** (*Pisah Halaman per UPT (Default)* vs *Gabungan Semua*), **Filter UPT**, **Filter Sumber Dana**, dan **Filter Jabatan**.

---

## [v2.26.9] - 2026-12-10

### 📥 Ekspor CSV Lengkap Rincian By Name (Seluruh Pegawai Aktif) (`/perencanaan-anggaran`)
- **Ekspor By Name Tanpa Batas 150 Baris (`PerencanaanAnggaranModel.php`, `PerencanaanAnggaranController.php`, `perencanaan_anggaran/index.php`)**:
  - Menambahkan opsi `detail_limit` pada `calculateSimulation()` (`150` untuk pratinjau cepat di tab, `0` untuk ekspor penuh seluruh pegawai aktif).
  - Menambahkan mode ekspor `mode=byname` yang menghasilkan CSV lengkap berisi NIP (format aman Excel), Nama, Jabatan, Rumpun SIPD, Kode & Nama SKPD, Sumber Dana, Upah Flat/Bln, BPJS 4%/Bln, JKK/Bln, JKM/Bln, komponen setahun, serta Total Beban 1 Tahun.
  - Menambahkan pilihan **Rincian By Name — Semua Pegawai (CSV)** pada dropdown **Ekspor SIPD** dan tombol langsung di header tab **Rincian By Name**.

---

## [v2.26.8] - 2026-12-10

### 🎨 Perbaikan Dropdown Ekspor SIPD Transparan (`/perencanaan-anggaran`)
- **Definisi Variabel `--card` & `--card-hover` (`app.css` & `perencanaan_anggaran/index.php`)**: Memperbaiki menu dropdown **Ekspor SIPD** yang sebelumnya tampak transparan karena variabel CSS `--card` belum terdefinisi. Kini menggunakan `var(--surface, #ffffff)` dengan `z-index: 200` serta menambahkan alias `--card` dan `--card-hover` di `app.css` agar seluruh kartu dan dropdown tampil solid di mode terang maupun gelap.

---

## [v2.26.7] - 2026-12-08

### 🔄 Sinkronisasi Label Persentase JKK & JKM Dinamis pada `/perencanaan-anggaran`
- **Label Dinamis Tampilan, Cetak A4 & Ekspor CSV (`perencanaan_anggaran/index.php`, `print.php`, `PerencanaanAnggaranController.php`)**: Seluruh label persentase **JKK** & **JKM** pada halaman, cetakan dokumen, dan ekspor CSV Perencanaan Anggaran kini otomatis mengikuti tarif aktif yang diatur di **Pengaturan &rarr; Kebijakan** (tidak lagi tertulis statis `0,24%` / `0,72%`).

---

## [v2.26.6] - 2026-12-08

### 🐞 Perbaikan Input Rupiah UMP/UMR & Plafon BPJS (Anti-Error Validasi & Anti-Dobel `00`)
- **Input `rupiah-input` & Parser Aman (`settings/index.php` & `SettingController.php`)**: Mengubah `bpjs_umr` dan `bpjs_max_cap` dari `type="number"` menjadi `type="text" inputmode="numeric" class="form-control rupiah-input"` agar konsisten dengan input nominal lain (tanpa pop-up error `step` browser) serta menambahkan `parseRupiahInput()` di server sehingga format `3.725.000`, `3725000`, `3725000.00`, maupun `3.725.000,00` tersimpan presisi tanpa menambahkan `00` di belakang.

---

## [v2.26.5] - 2026-12-08

### 🐞 Perbaikan Validasi Input UMP/UMR BPJS & Tarif JKK/JKM (`/settings?tab=policy`)
- **Hapus Batasan Kelipatan `step` & Terima Desimal Titik/Koma (`settings/index.php` & `SettingController.php`)**: Sebelumnya input `bpjs_umr` (`step="1000"`), `bpjs_max_cap` (`step="100000"`), dan tarif JKK/JKM (`type="number" step="0.01"`) menolak angka UMP ganjil (misal `3496195`) atau desimal berkoma (`0,24`). Kini `step="1"` untuk UMR/Plafon, input desimal fleksibel (`inputmode="decimal"`) untuk JKK/JKM, serta tarif JKK/JKM ikut tersimpan saat klik tombol *Simpan UMR & Sinkronkan IWP*.

---

## [v2.26.4] - 2026-12-07

### 🏛️ Penyesuaian Model Kop Surat Resmi (Multi-Baris Tata Naskah Dinas Pemprov Kalsel)
- **Form Kop Surat 5 Bagian (`/report-settings`)**: Memperluas input Kop Surat menjadi 5 bagian sesuai standar Tata Naskah Dinas resmi Pemprov Kalsel:
  1. **Baris 1** — Pemerintah Daerah (`PEMERINTAH PROVINSI KALIMANTAN SELATAN`)
  2. **Baris 2** — Nama SKPD / Badan / Dinas (`textarea` mendukung 2 baris via Enter, misal `BADAN PENGELOLAAN KEUANGAN` / `DAN ASET DAERAH`)
  3. **Baris 3** — Alamat Jalan & Kota
  4. **Baris 4** — Keterangan Kawasan / Kompleks / Kode Pos (opsional)
  5. **Baris 5** — Laman / Website, Pos-el / Email, Telepon (opsional)
- **Render Cetak Multi-Baris (`payroll_helper.php`, `MasterController.php`, `ReportSettingModel.php`)**: Menambahkan `parse_kop_fields()` & memperbarui `parse_kop()` serta `render_report_kop()` dengan `nl2br()` sehingga seluruh 15+ dokumen cetak otomatis mendukung Kop Surat multi-baris sambil tetap kompatibel penuh dengan data Kop Surat lama.

---

## [v2.26.3] - 2026-12-06

### 📅 Pengaturan Daftar Tahun Anggaran yang Diaktifkan (`enabled_fiscal_years`)
- **Nonaktifkan Pilihan Tahun Anggaran Lain (`/settings?tab=policy`)**: Menambahkan checkbox **Daftar Tahun Anggaran yang Diaktifkan** (`2026`–`2029`). Apabila Admin hanya mencentang `2027`, maka dropdown di halaman Login (`auth/login.php`) maupun di Header (`layouts/main.php`) **hanya menampilkan Tahun Anggaran 2027** saja, dan percobaan perpindahan ke tahun yang dinonaktifkan otomatis ditolak di server (`AuthController` & `BaseController`).

---

## [v2.26.2] - 2026-12-06

### 🔒 Pengaturan & Penguncian (Lock) Tahun Anggaran Aktif untuk SKPD
- **Menu Pengaturan Tahun Anggaran (`/settings?tab=policy`)**: Menambahkan kartu **Pengaturan & Penguncian Tahun Anggaran (TA)** untuk menetapkan **Tahun Anggaran Aktif** (default `2027`) dan mengaktifkan/menonaktifkan **Kunci Tahun Anggaran untuk SKPD (Operator & Koordinator)**.
- **Penguncian UI & Server-Side (`BaseController`, `AuthController`, `PaymentController`, `GajiSusulanController`, `layouts/main.php`, `auth/login.php`)**:
  - Ketika dikunci, Operator & Koordinator SKPD otomatis terkunci pada Tahun Anggaran Aktif (baik saat login, di dropdown header yang berubah menjadi lencana gembok `TA XXXX`, maupun validasi server saat `switch-year` & penyimpanan daftar gaji).
  - **Admin & Superadmin** tetap bebas berpindah tahun anggaran untuk keperluan arsip maupun perencanaan tahun berikutnya.

---

## [v2.26.1] - 2026-12-06

### 🐞 Perbaikan Error 500 pada Halaman Cetak Rekonsiliasi BPJS & JKK/JKM
- **Null-Safe `report_settings` (`RekonIwpController.php`, `rekon_iwp/print.php`, `perencanaan_anggaran/print.php`, `executive/print.php`)**: Memperbaiki error *Undefined array key* pada PHP 8 ketika tabel `report_settings` belum memiliki data penandatangan (sehingga sebelumnya memicu halaman *"Terjadi Gangguan Sementara"* saat membuka menu Cetak). Kini otomatis memakai nilai default aman & menampilkan pesan rapi apabila data periode masih kosong.

---

## [v2.26.0] - 2026-12-06

### 🛡️ Perhitungan & Rekonsiliasi Pembayaran JKK / JKM (Dinamis & 100% Beban Pemda)
- **Tarif Dinamis JKK & JKM (`TaxCalculator.php`, `SettingController.php`, `settings/index.php`, `PerencanaanAnggaranModel.php`)**: Menambahkan pengaturan persentase tarif **JKK** (default `0,24%`) dan **JKM** (default `0,72%`) dari Gaji Pokok (100% beban Pemda, tidak memotong gaji bersih pegawai) di **Pengaturan &rarr; Kebijakan**, serta menyinkronkannya dengan modul Perencanaan Anggaran.
- **Tab, Grafik, CSV & Cetak Resmi JKK/JKM (`/rekon-iwp`)**:
  - Menambahkan 3 kartu KPI khusus (**Iuran JKK**, **Iuran JKM**, **Total Pembayaran JKK & JKM**) dan menyertakan seri JKK/JKM pada grafik batang bertumpuk per bulan & jenis gaji.
  - Menambahkan tab khusus **Pembayaran JKK & JKM** dengan sub-tampilan **Per Bulan & Jenis Gaji**, **Per SKPD**, dan **Per Jabatan**.
  - Menambahkan kolom JKK, JKM, dan Total JKK+JKM pada seluruh ekspor CSV serta tombol **Cetak Rekon JKK/JKM (A4 Landscape)** tersendiri lengkap dengan Terbilang dan blok tanda tangan resmi.

---

## [v2.25.1] - 2026-12-06

### 📱 Perbaikan Responsif Header / Topbar Anti-Overflow
- **Perbaikan Layout Header (`layouts/main.php` & `public/assets/css/app.css`)**: Memindahkan gaya *inline* `.clock-chip` ke CSS class, menambahkan `min-width: 0` & fleksibilitas pada `.topbar-left`, `.topbar-right`, `.topbar-search`, dan `.skpd-chip`, serta menambahkan *breakpoint* responsif bertahap (`≤1380px`, `≤1180px`, `≤900px`, `≤640px`) sehingga elemen header tidak lagi melebihi lebar layar pada laptop, tablet, maupun ponsel.

---

## [v2.25.0] - 2026-12-05

### 🛡️ Hardening Keamanan Login, Cookie HTTPS, Password Policy & Favicon Pemprov Kalsel
- **Hardening Cookie & HTTPS Production (`Cookie.php`, `Session.php`, `SecurityHeadersFilter.php`, `Filters.php`)**:
  - Flag `Secure` pada cookie otomatis aktif ketika berjalan melalui HTTPS (termasuk di balik Cloudflare / reverse proxy `X-Forwarded-Proto`), tetap kompatibel dengan `localhost` HTTP.
  - Mengaktifkan `$regenerateDestroy = true` pada sesi untuk mencegah *session replay*.
  - Menambahkan filter global `SecurityHeadersFilter` (`X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy`, dan `Strict-Transport-Security` saat HTTPS).
- **Kebijakan Kekuatan Password & Force Change Password (`PasswordPolicy.php`, `AuthController.php`, `AuthFilter.php`, `UserController.php`, `auth/profile.php`, `users/index.php`)**:
  - Mewajibkan kata sandi minimal **8 karakter** dengan kombinasi **huruf besar (A-Z)**, **huruf kecil (a-z)**, dan **angka (0-9)** lengkap dengan indikator *real-time* di halaman Profil.
  - Menambahkan mekanisme **Force Change Password** (`users.must_change_password` & `password_changed_at`, auto-migrasi skema) untuk akun baru yang dibuat Admin atau setelah reset password; pengguna otomatis diarahkan ke `/profile?force_pwd=1` sebelum dapat mengakses menu lain.
- **Favicon Resmi Pemprov Kalimantan Selatan**:
  - Mengganti `public/favicon.ico` bawaan CodeIgniter dengan ikon resmi **Logo Pemerintah Provinsi Kalimantan Selatan** (32×32 & 64×64) serta menyematkan `<link rel="icon">` & `<link rel="apple-touch-icon">` di seluruh halaman utama, login, registrasi, dan portal pegawai.

---

## [v2.24.8] - 2026-12-04

### 🧹 Penghapusan Informasi & Inputan Kolom Tunjangan
- **Pembuatan & Detail Gaji Bulanan (`payment/create.php` & `payment/detail.php`)**: Menghilangkan kolom **Tunjangan** dari tabel pembuatan pembayaran gaji bulanan maupun rincian detail pembayaran gaji.
- **Form Pegawai & Riwayat Gaji (`pegawai/form.php`)**: Menghilangkan kartu ringkasan **Tunjangan**, kolom **Tunjangan** pada tabel Riwayat Perubahan Gaji & modal Pemilih Referensi Standar Gaji, serta inputan **Tunjangan (Rp)** pada modal koreksi riwayat gaji.
- **Referensi Standar Gaji (`referensi_gaji/index.php`)**: Menghilangkan inputan **Tunjangan Default (Rp)** pada modal tambah/ubah referensi dan sub-label `+ Tunj` pada tabel referensi.

---

## [v2.24.7] - 2026-12-04

### 🚨 Peringatan & Pop-Out Blokir Saat Usulan Melebihi Sisa Pagu (`/payment/create`)
- **Banner Peringatan Over-Pagu**: Menampilkan kotak peringatan merah informatif di bawah bar **Kontrol Pagu RKA** saat total usulan pencairan melebihi sisa pagu tersedia, lengkap dengan rincian nominal selisih/kekurangan anggaran.
- **Pop-Out Modal Saat Klik Simpan**: Saat tombol **Simpan & Proses Pembayaran Gaji** diklik dalam kondisi melebihi sisa pagu, sistem menampilkan modal pop-out **Data Tidak Dapat Disimpan** yang menjelaskan rincian Pagu RKA, Realisasi Sebelumnya, Sisa Pagu, Total Usulan, dan Kekurangan Anggaran.

---

## [v2.24.6] - 2026-12-04

### 🎨 Penggabungan Panel Kontrol Pagu RKA ke Bagian 2 (`/payment/create`)
- **Satu Panel Ringkasan Terpadu (`payment/create.php`)**: Memindahkan informasi **Kontrol Pagu RKA** (Pagu, Realisasi Sebelumnya, Sisa Pagu Tersedia, dan *progress bar* serapan) dari kartu bagian **1** ke dalam panel ringkasan bagian **2. Daftar Pegawai Aktif Penerima Gaji**, bergabung langsung dengan jumlah **Pegawai Tercentang**, **Total Bruto (Anggaran Keluar)**, dan **Total Pencairan Bersih**.

---

## [v2.24.5] - 2026-12-04

### 📊 Ringkasan Cepat Pegawai Tercentang & Anggaran Keluar di Atas Tabel Gaji
- **Gaji Bulanan (`/payment/create`)**: Menambahkan panel ringkasan *real-time* tepat di atas tabel bagian **2. Daftar Pegawai Aktif Penerima Gaji** yang menampilkan jumlah **Pegawai Tercentang** (dibanding total tersedia), **Total Bruto (Anggaran Keluar)**, dan **Total Pencairan Bersih** agar operator langsung melihat angka tanpa harus scroll ke bawah.
- **Gaji Susulan (`/gaji-susulan/create`)**: Menambahkan panel ringkasan *real-time* serupa di atas & bawah tabel bagian **2. Pilih Pegawai Penerima Gaji Susulan**, lengkap dengan tombol **Pilih Semua Tersedia**, **Kosongkan**, dan *master checkbox*.

---

## [v2.24.4] - 2026-12-04

### 🧹 Penyederhanaan Pilihan Jenis Perubahan pada Modal Ubah Status Keaktifan
- **Hapus Opsi Mutasi / Pindah Tugas Antar-SKPD**: Menghilangkan pilihan `Mutasi / Pindah Tugas Antar-SKPD / Sub-Unit` pada dropdown **Jenis Perubahan** di modal *Mutasi SKPD / Ubah Status Keaktifan* pada seluruh halaman terkait (`pegawai/form.php`, `pegawai/index.php`, dan `pegawai/mutasi.php`), sehingga fokus pada **Perubahan Status Keaktifan**.

---

## [v2.24.3] - 2026-12-04

### 🐞 Perbaikan Pop-Out Mutasi / Ubah Status Keaktifan Tidak Muncul untuk Operator
- **Hak Akses Operator (`PegawaiController` & `PermissionManager`)**: Sebelumnya pop-out **Mutasi SKPD / Ubah Status Keaktifan** di halaman edit pegawai hanya memeriksa `can('create', 'mutasi')` yang secara default `0` untuk role `operator`, sehingga tombol **Mutasi / Status** dan modal pop-out tidak muncul saat diklik. Kini pengguna dengan izin `edit` pada `pegawai` maupun `create` pada `mutasi` langsung dapat membuka dan menyimpan perubahan status/mutasi (termasuk penyesuaian default RBAC `mutasi.can_create = 1` untuk `operator`).

---

## [v2.24.2] - 2026-12-04

### 🔄 Pop-Out Mutasi SKPD / Ubah Status Keaktifan Langsung dari Form Edit Pegawai
- **Status Keaktifan Terintegrasi Pop-Out (`pegawai/form.php`)**: Pada halaman edit pegawai (`/pegawai/edit/{id}`), klik kolom **Status Keaktifan** atau tombol **Mutasi / Status** kini langsung membuka modal pop-out **Mutasi SKPD / Ubah Status Keaktifan** (lengkap dengan pilihan pindah SKPD, penetapan Pensiun/BUP + upload SK maks 2 MB dengan *progress bar*, dan pencatatan otomatis ke riwayat mutasi).
- **Navigasi Otomatis Pasca-Simpan**: Setelah perubahan status berhasil disimpan via XHR, halaman otomatis mengarahkan kembali ke `/pegawai` jika pegawai dipindahkan ke SKPD lain atau ditetapkan `Pensiun/BUP` oleh operator, atau memuat ulang halaman edit jika pegawai tetap berada pada akses SKPD pengguna.

---

## [v2.24.1] - 2026-12-04

### 🔒 Penetapan Gaji Wajib Mengikuti Tabel Referensi Standar (Tanpa Override SK Individu)
- **Hapus Opsi Override SK Kontrak Individu (`pegawai/form.php`)**: Menghilangkan pilihan `Override SK Kontrak Individu (Nominal Khusus)`, input nomor SK individu, serta blok input manual gaji pada bagian **Penetapan Standar Gaji & Dasar SK Kontrak**. Seluruh penetapan gaji kini dikunci mengikuti **Tabel Referensi Standar Gaji** dengan ringkasan komponen *read-only* otomatis.
- **Validasi Server-Side (`PegawaiController::save`)**: Memaksa `metode_gaji = 'standar'` di server, mewajibkan pemilihan `Referensi Standar Gaji` saat menambah pegawai baru, serta menghitung Gaji Pokok, Tunjangan, PPh 21 (TER), dan IWP 1% langsung dari Tabel Referensi & UMP/UMR aktif.
- **Sinkronisasi Referensi Terpusat (`ReferensiGajiController` & `referensi_gaji/index.php`)**: Menghilangkan toggle kebijakan override SK Individu pada halaman `/referensi-gaji` dan memastikan sinkronisasi massal menerapkan standar referensi ke seluruh pegawai aktif terkait.

---

## [v2.24.0] - 2026-12-04

### 🔒 Penguncian Nominal Gaji (Read-Only) & Bulan Gaji pada `/payment/create`
- **Nominal Gaji Read-Only (UI & Server-Side)**: Menghapus seluruh kolom input manual (`Gaji Pokok`, `Tunjangan`, `Pajak`, `IWP/BPJS`, `Potongan`) pada tabel pembuatan Gaji Bulanan (`/payment/create`) dan menggantinya dengan tampilan nominal *read-only*. Di sisi server (`PaymentController::store`), seluruh nominal ditarik langsung dari Master Pegawai (`pegawai_pw`) agar tidak dapat dimanipulasi.
- **Kunci Bulan Gaji Sesuai Periode**: Ketika membuat pembayaran dari kartu bulan tertentu di `/payment` (`/payment/create?month=X`), pilihan **Bulan Gaji** otomatis terkunci (*locked*) sehingga tidak dapat dipindah-pindah ke bulan lain, dan tanggal pembayaran default mengikuti bulan terpilih.

---

## [v2.23.4] - 2026-12-04

### 📊 Grafik Tren Iuran BPJS per Bulan & Jenis Gaji (`/rekon-iwp`)
- **Grafik Batang Bertumpuk (Stacked Bar — ApexCharts Lokal)**: Menambahkan visualisasi tren **IWP 1% Pegawai** + **BPJS 4% Pemda (4×1%)** per bulan pembayaran & jenis gaji (**Gaji Bulanan** vs **Gaji Susulan**) di halaman `/rekon-iwp`.

---

## [v2.23.3] - 2026-12-04

### 🐞 Perbaikan Tinggi Kartu Blank & Footer Tumpang Tindih di `/rekon-iwp`
- **Perbaikan `.sneat-card` (`app.css` & `rekon_iwp/index.php`)**: Sebelumnya `.sneat-card` memiliki `height: 100%` secara global sehingga kartu filter dan tabel di `/rekon-iwp` (di luar `.sneat-row`) melebar setinggi 100% layar menjadi ruang putih kosong dan menabrak footer. Kini `height: 100%` dibatasi hanya untuk `.sneat-row .sneat-card`, sedangkan `.sneat-card` mandiri memakai `height: auto`.

---

## [v2.23.2] - 2026-12-04

### 📐 Proporsi Grid & Dimensi Grafik Dashboard + Executive BI
- **Perbaikan Grid `.sneat-revenue-split` (`app.css`)**: Menggunakan `minmax(0, 1.55fr) minmax(220px, 0.95fr)` dan `min-width: 0` agar grafik batang dan radial gauge tidak melebar/menyusut tidak proporsional.
- **Dimensi Eksplisit & Proteksi Data Nol**: Menetapkan `width`/`height`/`flex-shrink: 0` eksplisit pada kontainer grafik Bar, Radial Gauge, Sparkline, dan Donut serta isolasi `try/catch` dan `yaxis.min = 0` (termasuk Stacked Bar Executive BI) agar tidak pernah blank.

---

## [v2.23.1] - 2026-12-04

### 🐞 Perbaikan Grafik Blank di Dashboard & Executive BI (Self-Hosted ApexCharts)
- **Bundel Lokal `apexcharts.min.js` (v3.49.2)**: Mengganti pemuatan `https://cdn.jsdelivr.net/npm/apexcharts` (yang sering lambat/terblokir di jaringan ISP atau memuat versi tidak kompatibel) dengan file lokal `public/assets/js/apexcharts.min.js` pada Dashboard Utama dan Executive BI Dashboard.
- **Skala Sumbu Y Stabil**: Menambahkan `min: 0` dan skala default saat seluruh nilai masih 0 agar sumbu dan garis grafik selalu tampil rapi.

---

## [v2.23.0] - 2026-12-04

### 📊 Pemisahan Rekon IWP BPJS per Bulan & Jenis Gaji + Penyeragaman Tema Sneat (`/rekon-iwp`)
- **Dipisah per Bulan Pembayaran & Jenis Gaji**: Perhitungan pada `/rekon-iwp` (tampilan web, cetak A4 Landscape, dan ekspor CSV) tidak lagi menggabungkan lintas bulan; seluruh rekap kini dipisah per **Bulan Pembayaran** dan **Jenis Gaji** (**Gaji Bulanan** & **Gaji Susulan / Rapel**) lengkap dengan filter Jenis Gaji serta tab baru **Per Bulan & Jenis Gaji**.
- **Seragam dengan Tema Dashboard Utama (Sneat UI)**: Memperbarui kartu KPI, filter `.form-select`, dan panel tabel `/rekon-iwp` menggunakan komponen `.sneat-card` & `.sneat-kpi-card` agar konsisten dengan Dashboard Utama pada mode terang maupun gelap.

---

## [v2.22.1] - 2026-12-04

### 🧹 Penyederhanaan Form Komponen Gaji Pegawai (`/pegawai/edit` & `/pegawai/create`)
- **Ringkasan Otomatis (*Read-Only*) pada Mode Standar**: Saat metode penetapan gaji adalah **Ikut Tabel Referensi Standar**, kolom input manual `Gaji Pokok`, `Tunjangan`, `PPh 21`, `IWP/BPJS 1%`, dan `Potongan Lainnya` disembunyikan dan diganti kotak ringkasan otomatis (*read-only*) agar lebih ringkas dan bebas salah ketik.
- **Input Manual Khusus SK Individu**: Kolom input nominal hanya ditampilkan kembali apabila metode diubah ke **Override SK Kontrak Individu**.

---

## [v2.22.0] - 2026-12-04

### 🏥 Referensi Dinamis UMP/UMR BPJS Kesehatan & Kontribusi Pemda 4×1% (`/settings`)
- **Referensi UMP/UMR & Plafon BPJS Terpusat (`/settings?tab=policy`)**: Superadmin kini dapat mengubah nilai **UMP/UMR Acuan BPJS**, **Plafon Batas Atas BPJS**, dan **Dasar SK UMP/UMR** langsung dari Pengaturan Sistem lengkap dengan simulasi otomatis.
- **Tombol 1-Klik Sinkron Massal IWP Seluruh Pegawai Aktif (`POST /settings/sync-bpjs-iwp`)**: Saat terjadi kenaikan UMP/UMR, cukup isi nominal baru lalu klik 1 tombol untuk memperbarui potongan IWP 1% seluruh pegawai aktif secara massal tanpa edit satu per satu.
- **Rumus Seragam BPJS 4% Pemda = 4 × IWP 1% Pegawai**: Seluruh perhitungan di `TaxCalculator`, Rekon IWP (`RekonIwpController`), Rekap Kulit Gaji (`PaymentController` & `GajiSusulanController`), serta `PerencanaanAnggaranModel` kini terpusat dan menghitung porsi 4% Pemda sebesar `4 × pembayaran IWP 1%` berdasarkan referensi UMR & Plafon aktif.

---

## [v2.21.2] - 2026-12-03

### ✨ Penyempurnaan Animasi Kunang-Kunang Hijau & Emas (`/login`)
- **Warna Bioluminesen Hijau + Emas**: Menambahkan variasi warna kunang-kunang **hijau bioluminesen** (`#4ade80` / `#a3e635`) berpadu dengan **kuning emas** (`#facc15`).
- **Kecepatan Lebih Tenang & Lembut**: Menurunkan kecepatan jelajah (`0.22–0.52` px/frame), dorongan kursor yang lebih halus, serta kecepatan kedipan pendaran yang lebih alami.

---

## [v2.21.1] - 2026-12-03

### ✨ Animasi Kunang-Kunang Interaktif terhadap Mouse & Penyetelan Kecepatan (`/login`)
- **Responsif Mouse & Sentuhan**: Partikel kunang-kunang emas pada latar halaman login kini bereaksi secara organik saat kursor mendekat (menyebar lembut dengan sedikit gerak berputar, berpendar lebih terang, dan dilengkapi aura cahaya lembut di sekitar kursor).
- **Penyetelan Kecepatan & Kilau**: Kecepatan jelajah ditingkatkan agar lebih hidup namun tetap halus dengan *damping* otomatis kembali ke kecepatan normal.

---

## [v2.21.0] - 2026-12-03

### ✨ Desain Ulang Halaman Login Modern Navy + Integrasi Cloudflare Turnstile
- **Tampilan Login Modern Navy & Fireflies (`/login`)**: Mengadopsi desain 3-zona vertikal penuh dengan latar gradasi *royal navy*, animasi partikel kunang-kunang emas (`<canvas>`), header & footer *glassmorphism* lengkap dengan jam WITA *real-time*, kartu login putih bersih berpusat, dan tab ganda **Operator/Admin SKPD** & **Pegawai PPPK-PW**.
- **Cloudflare Turnstile (Anti-Bot CAPTCHA)**:
  - Menambahkan verifikator server-side [`TurnstileVerifier.php`](app/Libraries/TurnstileVerifier.php) yang memvalidasi `cf-turnstile-response` pada login Operator/Admin (`AuthController`) maupun Portal Pegawai (`PortalPegawaiController`).
  - Pengaturan **Status Aktif/Nonaktif, Site Key, dan Secret Key Cloudflare Turnstile** tersedia langsung di menu **Pengaturan Sistem → Branding & Login** (`/settings?tab=branding`) serta mendukung variabel `.env` (`TURNSTILE_SITE_KEY` & `TURNSTILE_SECRET_KEY`).

---

## [v2.20.0] - 2026-12-03

### 🖨️ Lampiran Cetak Lengkap Modul Gaji Susulan (`/gaji-susulan`)
- **Daftar Gaji Susulan (`/gaji-susulan/print-daftar/{id}`)**: Format resmi A4 Landscape lengkap dengan Kop Surat SKPD, Periode Susulan, Dasar Pembayaran, rincian Gaji Pokok/Pajak/IWP/Potongan/Bersih, Terbilang, dan 3 kolom tanda tangan (PA/KPA, PPTK, Bendahara Pengeluaran).
- **Rekap Kulit / Kulit Gaji Susulan (`/gaji-susulan/print-rekap/{id}`)**: Format resmi A4 Landscape berisi Ikhtisar Komponen Penghasilan & Potongan, Total Bersih & Terbilang, Rekap per Golongan Ruang, dan Rekap IWP 1% per Jabatan.
- **Cetak Kwitansi Gaji Susulan (`/gaji-susulan/print-kwitansi/{id}`)**: Format resmi A4 Portrait lengkap dengan kontrol No. BKU, Tanggal BKU, pemilih pegawai penerima, rincian per jabatan/Pajak/IWP, dan blok tanda tangan 4 pihak (2×2).
- **Akses Cepat**: Tombol cetak tersedia langsung di halaman daftar `/gaji-susulan` maupun halaman rincian `/gaji-susulan/detail/{id}`.

---

## [v2.19.3] - 2026-12-03

### 🐞 Perbaikan Transaksi Penetapan Pensiun & Sinkronisasi Kolom `riwayat_mutasi_pegawai`
- **Cegah Silent Rollback pada `PegawaiController::processMutasi()`**: Menambahkan pengecekan `$db->transStatus() === false` dan validasi kolom `tgl_sk` / `file_sk` pada `riwayat_mutasi_pegawai` agar penetapan status `Pensiun/BUP` tidak pernah diam-diam batal (yang membuat status pegawai tetap `Aktif` dan masih muncul di daftar pembuatan gaji).
- **Sinkronisasi DB (`SystemUpdater.php`)**: Menambahkan migrasi otomatis kolom `riwayat_mutasi_pegawai.tgl_sk` dan `riwayat_mutasi_pegawai.file_sk`.

---

## [v2.19.2] - 2026-12-03

### 🔒 Kunci Total Data Pegawai Pensiun/BUP (Admin / Superadmin Only)
- **Proteksi Penuh Data Pegawai Pensiun**: Pegawai yang berstatus **`Pensiun/BUP`** kini terkunci penuh bagi `operator` dan `koordinator` — tidak dapat diedit (`form`/`save`), dimutasi (`processMutasi`), dihapus (`delete`), maupun diperbarui rekeningnya melalui import Excel (`importRekeningExcel`). Hanya **Admin / Superadmin** yang berwenang mengubah data pegawai pensiun.
- **Indikator UI**: Tombol aksi pada baris pegawai `Pensiun/BUP` di `/pegawai` otomatis diganti dengan badge **`Terkunci (Pensiun)`** untuk Operator dan Koordinator.

---

## [v2.19.1] - 2026-12-03

### 📤 Progres & Notifikasi Upload SK Pensiun (`/mutasi`) + Batas Maksimal 2 MB
- **Progres Bar & Notifikasi Real-Time (`/mutasi`)**: Saat menyimpan perubahan data dan/atau mengunggah berkas SK Pensiun di halaman `/mutasi`, sistem menampilkan validasi berkas instan, progres unggah (`0%–100%`) secara *real-time*, serta notifikasi status berhasil/gagal yang jelas sebelum halaman dimuat ulang otomatis.
- **Batas Maksimal Upload SK Pensiun 2 MB**: Memperketat batas unggah berkas SK Pensiun menjadi **maksimal 2 MB** di sisi klien (validasi langsung saat memilih file) maupun di sisi server (`PegawaiController::processMutasi` dan `save`), termasuk penanganan error PHP `UPLOAD_ERR_INI_SIZE`.

---

## [v2.19.0] - 2026-12-03

### 🛡️ Penguatan Tata Kelola, Anti-Ganda Gaji & Format Cetak
- **Kunci Aktivasi Kembali Pegawai Khusus Superadmin**: Mengaktifkan kembali pegawai yang berstatus non-Aktif (`Pensiun/BUP`, `Mutasi`, `PPPK Penuh Waktu`, `Mengundurkan Diri`, `Nonaktif`) kini hanya dapat dilakukan oleh level **Superadmin** (diblokir di sisi server & UI pada form edit pegawai maupun modal mutasi).
- **Kunci Status Verifikasi SKPD Khusus Admin/Superadmin**: Setelah daftar **Gaji Bulanan**, **THR**, atau **Gaji Ke-13** berstatus **Terverifikasi SKPD (`verified`)**, Operator dan Koordinator tidak dapat mengubah atau mengembalikannya ke Draft — pembukaan kunci hanya dapat dilakukan oleh **Admin / Superadmin**.
- **Proteksi Anti-Ganda Gaji Bulanan ↔ Gaji Susulan (Maksimal 1x per Bulan)**:
  - Saat membuat **Gaji Susulan**, sistem otomatis mengecek bulan & tahun periode susulan terhadap **Gaji Bulanan** (`tb_payment_detail`) maupun **Gaji Susulan** (`tb_gaji_susulan_detail`) — pegawai yang sudah menerima gaji pada bulan tersebut langsung terkunci di daftar pilih maupun ditolak di sisi server.
  - Saat membuat **Gaji Bulanan**, sistem juga otomatis memblokir pegawai yang sudah menerima **Gaji Susulan** pada bulan & tahun yang sama.
- **Cetakan Rekap Kulit (Kulit Gaji) Landscape**: Mengubah orientasi cetak `print_rekap.php` menjadi **A4 Landscape** (`@page { size: A4 landscape; }`).

---

## [v2.18.0] - 2026-12-02

### 📄 Laporan Rekapitulasi SKPD & Export PDF / Excel (`/skpd`)
- **Laporan PDF A4 Landscape (`/skpd/export-pdf`)**: Pratinjau cetak & simpan PDF laporan hierarki SKPD Induk beserta Sub-Unit, sumber dana (`APBD`/`BLUD`), status penggajian (`Mandiri`/`Terpusat di Induk`), jumlah pegawai, PPTK, Pagu RKA, dan Realisasi SP2D.
- **Export Excel (`/skpd/export-excel`)**: Unduh rekapitulasi lengkap hierarki SKPD dalam format `.xls`.

---

## [v2.17.0] - 2026-12-02

### 🔄 Pengelolaan Penggajian Dua Arah Sub-Unit ↔ SKPD Induk (`/skpd`)
- **Tombol `Pusatkan ke Induk` ([skpd.php](app/Views/master/skpd.php), [MasterController.php](app/Controllers/MasterController.php))**: Kebalikan dari *Jadikan Mandiri*, memungkinkan Admin memindahkan seluruh pegawai Sub-Unit ke SKPD Induk dalam 1 klik (sambil menjaga nama Sub-Unit pada kolom `upt`).
- **Tombol `Jadikan Mandiri` Universal**: Mendukung 1-klik otomatis untuk Sub-Unit yang terdeteksi via `upt` maupun Modal Pemilih Pegawai dari Induk untuk Sub-Unit lainnya.

---

## [v2.16.0] - 2026-12-02

### 🏢 Pengalihan Sub-Unit ke Penggajian Mandiri 1-Klik (`/skpd`)
- **Tombol `Jadikan Mandiri` ([skpd.php](app/Views/master/skpd.php), [MasterController.php](app/Controllers/MasterController.php))**: Admin/Superadmin dapat langsung memindahkan seluruh pegawai pada Sub-Unit yang sebelumnya berstatus *Penggajian Terpusat di Induk* ke `id_skpd` Sub-Unit dalam 1 klik agar Sub-Unit tersebut dapat menyusun daftar penggajian secara mandiri.

---

## [v2.15.2] - 2026-12-02

### 🎨 Akses Domain Root Langsung & Penegasan Hierarki Sidebar
- **Akses Langsung Domain Root ([`.htaccess`](.htaccess), [`index.php`](index.php))**: Menambahkan rewrite internal ke `public/` pada `.htaccess` root serta fallback `index.php` sehingga akses domain utama langsung menuju halaman login tanpa perlu mengetik `/public/login`.
- **Penegasan Kategori & Submenu Sidebar ([app.css](public/assets/css/app.css))**: Header kategori (`.menu-category`) diberi blok beraksen kiri dan submenu (`.nav-item`) dibuat menjorok dengan garis pandu vertikal agar hierarki menu lebih jelas.

---

## [v2.15.0] - 2026-12-01

### 🔐 Security Hardening Audit & Proteksi Deployment Produksi
- **Proteksi Direktori Root & Uploads (`.htaccess` & `public/uploads/.htaccess`)**: Memblokir akses HTTP langsung ke `.env`, `*.sql`, `*.zip`, `composer.*`, `writable/`, `app/`, serta menonaktifkan eksekusi script/SVG pada folder unggahan publik.
- **Anti-Session Fixation & Secure Cookie Otomatis**: Menambahkan `session()->regenerate(true)` saat login Operator/Admin & Portal Pegawai, serta mengaktifkan flag cookie `Secure` otomatis pada koneksi HTTPS.
- **Pengetatan Upload Berkas & Anti-IDOR SK Pensiun**: Memvalidasi MIME type server-side pada registrasi operator, menonaktifkan upload SVG pada logo (anti Stored XSS), mengunci unduhan SK Pensiun sesuai kewenangan SKPD, dan membatasi endpoint Webhook GitHub hanya menerima metode `POST`.

---

## [v2.14.0] - 2026-12-01

### 📊 Upgrade Executive BI Dashboard ke Sneat UI & ApexCharts
- **Executive BI Dashboard (`/executive-dashboard`)**: Memperbarui kartu KPI ke gaya Sneat serta mengganti grafik batang CSS statis menjadi **ApexCharts** interaktif & beranimasi (*Stacked Bar Chart* Gaji Rutin/THR/Gaji-13, *Radial Gauge* Serapan APBD, dan *Donut Chart* komposisi APBD vs BLUD).

---

## [v2.13.0] - 2026-12-01

### 🏦 Batch Update Rekening Pegawai via Excel (.xlsx) untuk Operator SKPD
- **Template Excel Rekening Pre-Filled (`/pegawai/rekening-template`)**: Operator SKPD maupun Admin dapat mengunduh template `.xlsx` yang otomatis sudah terisi daftar pegawai aktif pada SKPD masing-masing (`NIP`, `NAMA`, `NAMA_BANK`, `NO_REKENING`, `NAMA_REKENING`, `NO_HP`, `ALASAN_PERUBAHAN`).
- **Import Batch Update Rekening (`/pegawai/rekening-import`)**: Memperbarui rekening & kontak secara massal dengan penguncian kewenangan SKPD serta pencatatan otomatis ke `BankAccountLogModel` (Audit Rekening Bank).

---

## [v2.12.0] - 2026-12-01

### 🔒 Penonaktifan Update Rekening Mandiri oleh Pribadi Pegawai
- Menghapus akses dan tombol **Aktivasi & Ubah Rekening Bank Kalsel Mandiri** dari halaman Login, Portal Login, dan Dashboard Portal Pegawai.
- Mengunci endpoint `/aktivasi-rekening` dan `/portal-pegawai/rekening` agar perubahan rekening Bank Kalsel sepenuhnya hanya melalui **Operator SKPD / Admin BPKAD**.

---

## [v2.11.0] - 2026-12-01

### 🗄️ Restore Database Mandiri, Penguncian UPT/Satker SKPD, & Koreksi Audit Trail Gaji
- **Restore Database Pure-PHP (`/settings?tab=system`)**: Menambahkan form unggah berkas `.sql` atau `.zip` untuk memulihkan database langsung dari aplikasi (dilengkapi *pre-restore safety snapshot* otomatis).
- **Koreksi & Hapus Riwayat Perubahan Gaji (Admin Only)**: Admin BPKAD/Superadmin kini dapat mengoreksi atau menghapus catatan pada *4. Riwayat Perubahan Gaji (Audit Trail)* serta menyinkronkannya ke data gaji aktif pegawai.
- **Penguncian UPT & Satker per SKPD**: Operator SKPD tidak lagi dapat memilih atau memindahkan pegawai ke UPT/Bidang/Satker milik SKPD lain.

---

## [v2.10.0] - 2026-12-01

### 🛡️ Tata Kelola TMT Gaji, Audit Riwayat Gaji, Popout Alert, & Rollback Pure-PHP
- **Popout Tabel Pemilih Referensi Gaji ([pegawai/form.php](app/Views/pegawai/form.php))**: Mengganti dropdown standar gaji menjadi modal tabel popout dengan pencarian instan dan filter golongan.
- **TMT Berlaku Gaji Wajib & Anti Tumpang Tindih ([PegawaiController.php](app/Controllers/PegawaiController.php))**: Mewajibkan pengisian `tmt_gaji` pada setiap penetapan/perubahan gaji serta memblokir tanggal mundur atau TMT kembar oleh Operator SKPD.
- **Riwayat Perubahan Gaji (`pegawai_gaji_logs`) ([ReferensiGajiModel.php](app/Models/ReferensiGajiModel.php))**: Pencatatan otomatis perubahan gaji pokok, tunjangan, pajak, IWP, metode, nomor SK, TMT, dan alasan perubahan.
- **Popout Alert Global ([main.php](app/Views/layouts/main.php))**: Seluruh notifikasi hasil simpan dan validasi gagal kini tampil sebagai popout modal terpusat.
- **Auto-Backup Snapshot & Rollback Versi Pure-PHP ([SystemUpdater.php](app/Libraries/SystemUpdater.php), [settings/index.php](app/Views/settings/index.php))**: Otomatis menyimpan snapshot kode ke `writable/updates/backups/` sebelum update (maks. 5 versi) serta mendukung rollback 1-klik ke snapshot lokal maupun ke commit GitHub sebelumnya.

---

## [v2.9.0] - 2026-12-01

### 🎨 Transformasi Tema Sneat, Timeline Pembayaran 12 Bulan, & Penyempurnaan Operasional

#### 1. Antarmuka Tema Sneat Admin Dashboard & Halaman Error
- **Desain Sneat Menyeluruh ([app.css](public/assets/css/app.css), [main.php](app/Views/layouts/main.php))**: Menggunakan tipografi **Public Sans**, palet warna `#696CFF` (*Light Mode* `#F5F5F9` & *Dark Mode* `#232333`), *floating detached topbar* dengan kotak pencarian cepat pegawai, indikator garis aktif pada sidebar, dan **User Profile Dropdown** di pojok kanan atas lengkap dengan titik status *online* serta lencana jumlah antrean approval.
- **Dashboard Eksekutif Gaya Sneat ([dashboard/index.php](app/Views/dashboard/index.php))**: Dilengkapi *Welcome Hero Card*, 4 kartu KPI berwarna lembut, grafik batang realisasi bulanan & *radial gauge* serapan pagu berbasis **ApexCharts**, *sparkline* akumulasi belanja, serta *donut chart* komposisi `APBD` vs `BLUD`.
- **Halaman Error & Standalone Konsisten**: Pembaruan [error_404.php](app/Views/errors/html/error_404.php), [error_400.php](app/Views/errors/html/error_400.php), [production.php](app/Views/errors/html/production.php), serta seluruh halaman Portal Pegawai dan Registrasi agar memakai font **Public Sans** dan tema Sneat.
- **Pagination Otomatis Global**: Setiap tabel data dengan lebih dari 15 baris yang belum memakai pagination *server-side* otomatis dilengkapi kontrol pagination (`15 / 25 / 50 / 100 / Semua`) agar halaman tidak memanjang ke bawah.

#### 2. Timeline Pembayaran 12 Bulan & Kuitansi Format Pemprov Kalsel
- **Timeline Pembayaran 12 Bulan (`/payment`)**: Grid 4×3 kartu bulan (Januari–Desember) menampilkan jumlah Sub-Kegiatan, Total Bersih, Total IWP 1%, Jumlah Pegawai, ringkasan status SP2D, tombol `Lihat Detail` (membuka tabel rincian bulan terkait), tombol cepat `+` (langsung ke `/payment/create?month=X`), serta *switcher* `Timeline 12 Bulan` ↔ `Daftar Tabel`.
- **Format Baru Kuitansi Pembayaran ([print_kwitansi.php](app/Views/payment/print_kwitansi.php))**: Disesuaikan dengan standar penatausahaan Pemprov Kalsel (identitas `No. BKU`, `Tanggal`, `Kode Sub`, `Sub Kegiatan`, rincian `Terbilang` & `IWP` per jabatan, garis ganda `Dibayar`, susunan 4 penandatangan 2×2, serta toolbar pratinjau interaktif).

#### 3. Standarisasi Form Pegawai & Aturan IWP BPJS Berbasis UMR
- **Searchable Dropdown & Dropdown BKN (`/pegawai`)**: Pencarian ketik langsung pada pilihan SKPD, Nama Jabatan, UPT/Bidang, Satker, dan Jurusan Pendidikan; dropdown Golongan/Ruang (Gol. I s.d. XI) sesuai jenjang ijazah; serta deteksi otomatis Jenis Kelamin dari digit ke-4 dari belakang NIP (`1` = Laki-Laki, `2` = Perempuan).
- **Aturan IWP / BPJS 1% Berbasis UMR (`Rp 3.725.000`)**: Gaji bruto `<= Rp 3.725.000` otomatis dikenakan IWP **`Rp 37.250`**, sedangkan gaji bruto di atas UMR dihitung **1% dari bruto** (maks. dasar Rp 12.000.000).

#### 4. Integrasi Sumber Dana (`APBD` vs `BLUD`), Halaman Login Dual-Tab, & Utilitas Admin
- **Integrasi Penuh `APBD` vs `BLUD`**: Terhubung di Master SKPD, Master Pegawai (impor/ekspor & ubah massal), Master RKA, Dashboard Utama, Executive BI, Matriks Kepatuhan, Rekon IWP, Gaji Bulanan, THR, Gaji-13, Gaji Susulan, Portal Pegawai, dan seluruh dokumen cetak SPJ (`Kulit Gaji`, `SPTJM`, `Kuitansi`, `Ceklist`, `Slip Gaji`, `SKP`).
- **Halaman Login Dual-Tab (`/login`)**: Satu pintu untuk `Operator / Admin SKPD` dan `Pegawai PPPK-PW`, dilengkapi jam digital WITA *real-time*, deteksi *Caps Lock*, papan pengumuman BPKAD & 4 kartu *highlights* yang dapat diedit dari `/settings?tab=branding`.
- **Koreksi NIP Resmi, Buku Manual In-App (`/settings?tab=manual`), & Pembaruan GitHub (`/settings?tab=update`)**: Penggabungan seluruh pengaturan sistem ke dalam 6 tab rapi di `/settings`, fitur hapus data uji coba dengan otorisasi PIN dinamis, serta penarikan pembaruan otomatis dari GitHub (Git CLI & Pure-PHP ZIP + Webhook).

#### 5. Referensi Standar Gaji Terpusat, Override SK Individu, & Separator Angka Ribuan
- **Modul Referensi Standar Gaji (`/referensi-gaji`, Khusus Admin BPKAD & Superadmin)**: Pengelolaan terpusat daftar standar gaji pokok & tunjangan (`ref_standar_gaji`), plafon batas min/maks, kebijakan kunci operator (`allow_sk_individu_operator`), serta tombol **Sync** massal yang memperbarui gaji pegawai mode standar sekaligus menghitung ulang PPh 21 TER & IWP 1% tanpa mengubah pegawai berstatus `SK Individu`.
- **Metode Penetapan Gaji & Override SK Individu (`/pegawai`)**: Form pegawai kini mendukung pemilihan referensi standar gaji atau mode `SK Kontrak Individu` (wajib nomor SK & validasi plafon), lengkap dengan validasi server-side bagi operator SKPD dan lencana `SK Individu` pada daftar pegawai.
- **Separator Angka Ribuan Global (`.rupiah-input`)**: Seluruh input nominal rupiah (Form Pegawai, Referensi Gaji, Gaji Bulanan, THR, Gaji-13, Master RKA, Pengaturan) otomatis menampilkan pemisah ribuan titik (`2.500.000`) saat diketik dan dibersihkan otomatis saat form dikirim.

---

## [v2.8.0] - 2026-11-08

### 🏦 Modul Mandiri Aktivasi Rekening Bank Kalsel & Nomor WhatsApp (Skema 3: Model Hibrida / Cerdas)

#### 1. Arsitektur Mandiri Aman (Skema 3: Hibrida / Cerdas)
- **Verifikasi Identitas Multi-Faktor (`/aktivasi-rekening`)**: Layanan mandiri yang memungkinkan pegawai mengisi rekening Bank Kalsel dan nomor WhatsApp secara aman dengan memverifikasi 3 variabel identitas resmi: **NIP PPPK-PW**, **NIK KTP 16 Digit**, dan **Unit Kerja (SKPD)**. Dilengkapi proteksi anti-brute force (maks. 10 percobaan gagal per 15 menit per IP).
- **Kondisi A — Aktivasi Perdana (Langsung Aktif / Auto-Approved)**:
  - Berlaku bagi pegawai yang nomor rekeningnya masih kosong di sistem.
  - Setelah verifikasi NIP + NIK + SKPD dan pengunggahan foto buku tabungan Bank Kalsel, data **langsung aktif di basis data `pegawai_pw`**.
  - Sistem otomatis mencatat log ke `bank_account_logs` dan `bank_account_submissions` dengan status `approved`.
  - Mengirimkan pesan konfirmasi tanda terima resmi secara otomatis ke nomor WhatsApp pegawai melalui WhatsApp Gateway.
- **Kondisi B — Perubahan Rekening (Staged / Memerlukan Verifikasi Operator)**:
  - Berlaku bagi pegawai yang sudah memiliki nomor rekening terdaftar.
  - Demi integritas dana APBD dan mencegah manipulasi rekening transfer, perubahan data **TIDAK langsung mengubah database utama**.
  - Permohonan disimpan sementara (*staged*) di tabel `bank_account_submissions` dengan status `pending` beserta alasan perubahan dan berkas pendukung buku tabungan.
  - Notifikasi tanda terima pengajuan dan peringatan keamanan instan dikirim ke nomor WhatsApp pegawai.
- **Deteksi Anti-Fraud Rekening Ganda**: Pengecekan otomatis saat penginputan rekening untuk memastikan nomor rekening belum digunakan oleh pegawai aktif lain.

#### 2. Antarmuka Mandiri & Integrasi Portal Pegawai
- **Halaman Mandiri Interaktif 3 Langkah (`/aktivasi-rekening`)**: Wizard responsif perangkat seluler yang memandu pegawai dari Verifikasi Identitas &rarr; Pengisian Rekening Bank Kalsel, WhatsApp & Unggah Berkas &rarr; Tanda Terima Elektronik dengan opsi cetak bukti.
- **Menu Portal Mandiri Pegawai (`/portal-pegawai/rekening`)**: Bagi pegawai yang telah masuk ke Portal Mandiri, tersedia panel monitoring rekening gaji terdaftar, status pengajuan pending, dan formulir perubahan data tanpa perlu memasukkan ulang identitas.
- **Tautan Cepat Navigasi Portal**: Pintasan langsung pada kartu profil pegawai di Dashboard Portal (`/portal-pegawai/dashboard`) dan halaman login portal (`/portal-pegawai`).

#### 3. Panel Verifikasi Operator SKPD & BPKAD (`/audit-rekening`)
- **Tab Antrean Pengajuan Pegawai**: Tab navigasi baru dengan lencana (*badge*) jumlah pengajuan pending secara *real-time*.
- **Modal Pratinjau Buku Tabungan**: Operator dapat langsung memeriksa kejelasan nama pemilik rekening dan nomor rekening pada foto buku tabungan (format JPG, PNG, atau PDF).
- **Alur Persetujuan (*Approval Flow*)**:
  - Tombol **"Setujui"**: Memperbarui nomor rekening, nama pemilik rekening, dan nomor WhatsApp di `pegawai_pw`, menandai status pengajuan `approved`, mencatat audit trail di `bank_account_logs`, serta mengirim notifikasi WhatsApp bahwa rekening telah aktif untuk penggajian berikutnya.
  - Tombol **"Tolak"**: Menandai pengajuan `rejected` dengan alasan penolakan wajib, mempertahankan rekening lama, dan mengirimkan penjelasan penolakan via WhatsApp ke pegawai.
- **Paginasi & Filter Khusus**: Filter SKPD, status (Semua, Pending, Disetujui, Ditolak), dan pencarian terintegrasi.

#### 4. Perbaikan Bug & Ketahanan Paginasi (*Bug Fixes*)
- **Penanganan Galat `$startNo` pada Pencarian Nihil (`/pegawai`)**: Menginisialisasi variabel nomor urut dan rentang halaman (`$startNo`, `$endNo`, `$countList`, `$totalItems`) sebelum tabel dirender, sehingga pencarian nama/NIP pegawai yang tidak ada di database menampilkan status *"Menampilkan 0 pegawai dari total 0 pegawai"* secara bersih tanpa memicu peringatan PHP.
- **Proteksi Null-Coalescing Operator (`??`)**: Menambahkan fallback aman pada atribut pegawai (seperti `$p['status_ptkp'] ?? 'TK/0'`) pada tabel antarmuka.

---

## [v2.7.1] - 2026-11-07

### ⚡ Optimalisasi Performa, Indeks Database & Peningkatan Keamanan Data

#### 1. Indeks Database Komprehensif (Akselerasi Query & JOIN)
- **`pegawai_pw`**: Penambahan 6 indeks strategis: `idx_pegawai_idskpd (idskpd)`, `idx_pegawai_status_aktif (status_aktif)`, compound index `idx_pegawai_skpd_status (idskpd, status_aktif)`, `idx_pegawai_nik (nik)`, `idx_pegawai_no_rek (no_rekening)`, dan `idx_pegawai_tgl_lahir (tgl_lahir)`. Mengeliminasi full table scan pada 6.322 data pegawai dan mempercepat load halaman Master Pegawai serta kalkulasi BUP.
- **`tb_payment`, `tb_thr`, `tb_gaji13`**: Penambahan indeks `idx_payment_wf (workflow_status)` dan compound `idx_payment_year_wf (year, workflow_status)`.
- **`sub_kegiatan` & `kegiatan`**: Penambahan indeks `idx_sub_giat_giat (id_giat)`, `idx_sub_giat_kode (kode_sub_giat)`, dan `idx_giat_kode (kode_giat)` pada 2.590 data sub-kegiatan APBD.
- **`rka_settings` & `pptk_settings`**: Penambahan indeks relasi `idx_rka_pptk (pptk_id)`, `idx_rka_tahun (tahun)`, `idx_pptk_skpd (skpd_id)`, dan `idx_pptk_tahun (tahun)` untuk mempercepat seluruh operasi query JOIN pada daftar gaji dan Budget Guard.
- **`skpd` & `users`**: Penambahan indeks `idx_skpd_kode`, `idx_skpd_is_skpd`, `idx_users_role`, dan `idx_users_status`.
- **`riwayat_mutasi_pegawai`**: Penambahan indeks `idx_mutasi_dari (dari_skpd_id)` dan `idx_mutasi_ke (ke_skpd_id)`.
- Seluruh indeks telah diterapkan pada database aktif dan disinkronkan ke dalam berkas `database_schema.sql`.

#### 2. Kerapian Paginasi & Pengurangan Beban Memori (*Lightweight Pagination*)
- **Paginasi Dinamis Master Pegawai (`/pegawai`)**: Dukungan dropdown pemilih jumlah data per halaman (15, 25, 50, 100 data) dengan navigasi halaman terstruktur dan informasi rentang baris akurat.
- **Optimalisasi Kolom SELECT (`PegawaiModel::getFiltered`)**: Memilih kolom data spesifik yang diperlukan oleh tampilan antarmuka dan menghindari pengambilan kolom teks besar yang tidak digunakan untuk menghemat memori PHP.
- **Paginasi Modul Penggajian (`/payment`)**: Menerapkan `getPaginatedList` dan `getTotalsSummary` sehingga kartu akumulasi nominal tetap menampilkan grand total keseluruhan secara instan tanpa membebani memori rendering tabel.
- **Paginasi Audit Rekening (`/audit-rekening`)**: Menerapkan `getLogsPaginated` dan navigasi halaman terstruktur pada riwayat mutasi rekening bank.

#### 3. Penguatan Keamanan Data (*Data Security Hardening*)
- **Aktivasi Global CSRF Protection (`Config\Filters.php`)**: Mengaktifkan filter `csrf` pada seluruh request POST untuk mencegah serangan Cross-Site Request Forgery.
- **Aktivasi SecureHeaders Filter (`Config\Filters.php`)**: Mengaktifkan pengiriman header keamanan HTTP standar OWASP:
  - `X-Frame-Options: SAMEORIGIN` (mencegah Clickjacking).
  - `X-Content-Type-Options: nosniff` (mencegah MIME type sniffing).
  - `X-Download-Options: noopen`.
  - `X-Permitted-Cross-Domain-Policies: none`.
  - `Referrer-Policy: same-origin`.
- **Aktivasi InvalidChars Filter (`Config\Filters.php`)**: Melindungi parameter input dari karakter kontrol low-byte dan null byte injection.
- **Pencegahan Kebocoran Hash Password (`UserModel::getUsersWithSkpd`)**: Mengecualikan kolom `password` dari query pemilihan daftar pengguna sehingga hash tidak pernah terkirim ke layer antarmuka.
- **Graceful CSRF Redirection (`Config\Security.php`)**: Mengatur `$redirect = true` agar formulir kedaluwarsa diarahkan kembali secara ramah pengguna dengan pesan peringatan.

---

## [v2.7.0] - 2026-11-07

### 🚀 Fitur Baru: Dashboard & Laporan Analitik Kepegawaian (SDM PPPK-PW)

#### 1. Pusat Analitik & Visualisasi Demografi SDM (`/pegawai/laporan`)
- **Indikator Kinerja Makro Kepegawaian (KPI)**:
  - Total Pegawai Aktif (6.322 orang), status Pensiun/BUP, dan Nonaktif.
  - Komposisi Rasio Gender: Laki-laki vs Perempuan lengkap dengan visual progress ratio bar interaktif.
  - Kepatuhan Integritas Administrasi: Persentase dan jumlah kelengkapan Nomor Rekening Bank Kalsel, Nomor Pokok Wajib Pajak (NPWP), BPJS Kesehatan/Ketenagakerjaan, dan Nomor WhatsApp.
  - Beban Finansial Belanja Pegawai Bulanan: Total Gaji Pokok (Rp 20,69 Miliar / bln), Akumulasi Netto (Take Home Pay), serta Rata-rata Gaji per Pegawai.
- **Distribusi Jenjang Pendidikan Formal**:
  - Pengelompokan kualifikasi akademik: S-1/D-IV (Sarjana), D-III (Diploma Tiga), SMA/SMK/Sederajat, SMP, SD, dan S-2 (Magister) disertai persentase dan bar grafik proporsional.
- **Sebaran Demografi Kelompok Usia Pegawai**:
  - Klasifikasi umur berdasarkan tanggal lahir: `< 30 Tahun (Muda)`, `30 - 39 Tahun (Produktif Awal)`, `40 - 49 Tahun (Produktif Madya)`, `50 - 57 Tahun (Senior)`, dan `>= 58 Tahun (Pra-Pensiun / BUP)`.
  - Peringatan visual khusus untuk pegawai yang memasuki masa pra-pensiun / batas usia pensiun (BUP).
- **Leaderboard Top 10 SKPD**:
  - Menampilkan 10 SKPD dengan alokasi pegawai pendukung terbesar di Pemprov Kalsel (Dinas Pendidikan dan Kebudayaan, RSUD Ulin, RSUD Moch Ansari Saleh, dll) beserta kontribusi persentase terhadap total provinsi.
- **Tabel Rekapitulasi Demografi Seluruh SKPD**:
  - Matriks data lengkap 110+ SKPD: Jumlah pegawai, komposisi gender (L/P), sebaran jenjang pendidikan (S1, D3, SMA, Lain), kelengkapan administrasi (Rekening, NPWP, BPJS), beban belanja gaji pokok, dan estimasi gaji bersih per unit kerja.
  - Dilengkapi fitur pencarian real-time instan berbasis JavaScript untuk memfilter SKPD secara cepat.

#### 2. Cetak Dokumen Profil & Demografi SDM Format A4 Landscape (`/pegawai/laporan/print`)
- Tata letak cetak dokumen eksekutif terkalibrasi presisi untuk ukuran kertas **A4 Landscape**.
- Dilengkapi Kop Surat Resmi Pemprov Kalsel / BKD dinamis melalui `render_report_kop()`.
- Menyajikan ringkasan indikator makro, sub-tabel kualifikasi pendidikan, sub-tabel distribusi usia, dan tabel rekapitulasi per SKPD.
- Format pengesahan resmi berpasangan: Pengadministrasi / Analis SDM Aparatur dan Kepala Badan Kepegawaian Daerah (BKD).

#### 3. Ekspor Data Tabular ke Microsoft Excel (`/pegawai/laporan/export-excel`)
- Unduhan berkas lembar kerja spreadsheet `.xls` yang bersih dan terstruktur.
- Mencakup tabel ringkasan makro, tabel pendidikan, tabel kelompok usia, dan tabel rekapitulasi 110 SKPD dengan baris total otomatis di bagian bawah.
- Format sel teks (`mso-number-format`) disesuaikan agar kode SKPD tidak terpotong leading zeros di Excel.

#### 4. Integrasi Navigasi & Hak Akses Berjenjang
- Modul baru `'laporan-pegawai'` terdaftar di `PermissionManager.php` di bawah kelompok *Kepegawaian (SDM)* dengan izin default bagi peran `admin`, `koordinator`, dan `operator`.
- Penambahan menu sidebar baru **"Dashboard & Laporan SDM"** di navigasi utama.
- Tombol pintasan langsung di header halaman Master Pegawai (`/pegawai`).
- Dukungan filter per SKPD bagi Super Admin & Koordinator, serta pembatasan otomatis sesuai cakupan unit kerja bagi Operator SKPD.

#### 5. Dokumentasi Resmi & Manual Book Proses Bisnis (PROBIS)
- Penerbitan buku panduan resmi **`MANUAL_BOOK_PROBIS.md`** sebagai dokumen Standar Operasional Prosedur (SOP) dan proses bisnis komprehensif penatausahaan penggajian PPPK-PW Pemerintah Provinsi Kalimantan Selatan.
- Memuat 10 bab terstruktur: landasan regulasi, konsep Dual Budgeting APBD (DPA SKPD vs PPKD), RACI Matrix aktor, tata kelola data pegawai & audit rekening anti-fraud, SOP siklus penggajian bulanan/THR/Gaji-13/susulan, 15 butir uji ceklist SPJ A4, verifikasi BPKAD & WhatsApp Gateway, penyaluran CMS Bank Kalsel, layanan mandiri portal pegawai, hingga matriks manajemen risiko & troubleshooting.
- Pembaharuan `README.md` dengan referensi langsung ke Buku Manual PROBIS.

---

## [v2.6.0] - 2026-11-07

### 🚀 Tiga Fitur Unggulan Baru: Audit Rekening Anti-Fraud, WhatsApp Gateway SP2D, & Executive BI Dashboard

#### 1. Pengawasan Khusus Perubahan Rekening Bank (Anti-Fraud & Audit Trail Rekening Bank Kalsel)
- **Tabel Audit Khusus (`bank_account_logs`)**:
  - Rekam jejak terperinci setiap kali terjadi perubahan nomor rekening pegawai: nomor rekening lama vs baru, nama pemilik lama vs baru, nama bank lama vs baru, alasan perubahan, operator, waktu (WITA), dan IP address.
  - Dukungan unggah berkas fisik bukti scan / foto Buku Tabungan Bank Kalsel (`public/uploads/buku_tabungan/`) sebagai bukti keabsahan mutasi rekening.
- **Deteksi Rekening Ganda / Rekening Bersama (*Duplicate Bank Account Anomaly*)**:
  - Algoritma pencarian real-time untuk mendeteksi nomor rekening yang terdaftar pada lebih dari 1 pegawai aktif di seluruh SKPD Pemprov Kalsel.
  - Peringatan sistem dini (*Anti-Fraud Alert*) untuk mencegah penyaluran gaji fiktif atau transfer ganda.
- **Antarmuka Audit Trail Rekening (`/audit-rekening`)**:
  - Halaman audit khusus dengan tab *Riwayat Perubahan Rekening* dan tab *Deteksi Rekening Ganda*.
  - Dilengkapi filter SKPD, pencarian kata kunci, serta tautan pengunduhan / pratinjau scan buku tabungan pegawai.

#### 2. Pelayanan Pegawai — Notifikasi WhatsApp Gateway saat SP2D Cair
- **Integrasi WhatsApp Gateway Multi-Provider (`WhatsAppGateway.php`)**:
  - Mendukung provider populer Fonnte, Wablas, dan Generic REST API HTTP POST dengan normalisasi otomatis nomor ponsel Indonesia (`08...` / `+62...` -> `628...`).
  - Dilengkapi *Mode Simulasi Sandbox* jika token belum diisi admin, sehingga proses pengujian aman tanpa risiko error ataupun pengurangan kuota pesan.
- **Broadcast Otomatis & Manual saat SP2D Terbit**:
  - Saat Admin BPKAD mengesahkan pencairan menjadi `SP2D Cair` pada Gaji Bulanan, THR, atau Gaji-13, sistem otomatis memicu pengiriman pesan WhatsApp kepada seluruh pegawai yang memiliki nomor HP aktif.
  - Tombol pengiriman ulang (*Broadcast Manual*) tersedia di halaman Rincian Pembayaran (`/payment/detail/(:num)`, `/thr/detail/(:num)`, `/gaji13/detail/(:num)`).
- **Template Pesan Dinamis & Variabel**:
  - Template pesan dapat dikonfigurasi melalui menu Pengaturan Global (`/settings`) dengan placeholder dinamis: `{nama}`, `{nip}`, `{bulan}`, `{tahun}`, `{nominal}`, `{no_rekening}`, `{nama_skpd}`, `{no_sp2d}`, `{tgl_sp2d}`, dan `{link_slip}`.
- **Riwayat Log Pesan (`wa_notification_logs`) & Fitur Uji Koneksi**:
  - Setiap percobaan pengiriman tercatat statusnya (*sent / failed* beserta respons gateway dan waktu kirim).
  - Formulir uji coba pengiriman pesan tes langsung ke nomor HP admin di menu Pengaturan Sistem (`/settings`).

#### 3. Analitik Eksekutif — Executive BI Dashboard Monitoring Realisasi Belanja Pegawai
- **Pusat Analitik & Pemantauan Serapan APBD (`/executive-dashboard`)**:
  - Kartu Indikator Kinerja Utama (KPI): Pagu Belanja Pegawai APBD, Total Realisasi SP2D Cair, Sisa Pagu Anggaran, Persentase Serapan, Jumlah Pegawai Aktif, dan Rata-rata Take Home Pay (Netto).
  - Grafik Tren Pengeluaran Bulanan interaktif (12 bulan anggaran: Januari s/d Desember) dengan perbandingan komposisi Gaji Rutin, THR, dan Gaji-13.
- **Analisis Komposisi Klaster Sektor Layanan Publik**:
  - Pengelompokan strategis: Sektor Pendidikan & Kebudayaan, Sektor Kesehatan & Rumah Sakit, serta Sektor Teknis, Operasional & Administrasi Daerah.
  - Membandingkan alokasi pagu, serapan realisasi, dan jumlah pegawai pada tiap sektor.
- **Leaderboard & Matriks Kepatuhan Pengajuan SKPD**:
  - Pemeringkatan serapan pagu, jumlah pegawai, dan status tahapan verifikasi pengajuan SKPD (*SP2D Cair, Verifikasi SKPD, Draft, Belum Mengajukan*) dengan fitur pencarian real-time.
- **Cetak Ringkasan Eksekutif Resmi A4 Landscape (`/executive-dashboard/print`)**:
  - Format dokumen cetak ringkasan eksekutif 1 halaman A4 Landscape siap edar lengkap dengan Kop Surat Resmi Pemprov Kalsel, tabel indikator makro, tabel bulanan, dan kolom tanda tangan pengesahan pimpinan.

---

## [v2.5.1] - 2026-11-07

### 🚀 Fitur Baru: Lembar Kendali & Ceklist Kelengkapan Berkas Usulan Pembayaran Gaji
- **Formulir Ceklist Berkas Standar Penatausahaan Keuangan Daerah**:
  - Menyediakan template resmi **Lembar Kendali & Ceklist Kelengkapan Berkas Usulan Pembayaran Gaji PPPK-PW** terkalibrasi khusus ukuran **A4 Portrait** (1 halaman utuh presisi tanpa terpotong).
  - Dilengkapi Kop Surat Resmi Pemprov Kalsel / SKPD dinamis via `render_report_kop()`.
  - Memuat kartu identitas administrasi: SKPD, Kegiatan, Sub-Kegiatan, Akun Belanja (BAS 5.1.02), ID Pengajuan, Tanggal Bayar, Jumlah Jiwa, Nilai Bruto, Total Potongan, Netto Pembayaran, dan serapan Pagu Anggaran RKA (Budget Guard).
- **Struktur 15 Poin Uji Kelengkapan Dokumen Fisik & Digital**:
  - **Kelompok I (SPJ Utama)**: Surat Pengantar Usulan Pembayaran dari PA/KPA, SPTJM bermaterai, Daftar Pembayaran Gaji, Rekapitulasi (Kulit Gaji), dan Kwitansi Pembayaran Belanja Pegawai.
  - **Kelompok II (Penyaluran Perbankan)**: Daftar Nominatif & Nomor Rekening Bank Kalsel Pegawai Aktif, serta File Pengantar Batch CMS Payroll Bank Kalsel.
  - **Kelompok III (Kepatuhan Jaminan Sosial & Pajak)**: Rekapitulasi Iuran BPJS Kesehatan (IWP 1% & BPJS 4%), Iuran JKK (0,24%) & JKM (0,72%), serta Pemotongan PPh 21 TER (PP 58/2023).
  - **Kelompok IV (Keabsahan Pegawai & Pengendalian Status)**: SK Pengangkatan / Perjanjian Kerja aktif, SPMT / Absensi Presensi Kerja, Verifikasi Batas Usia Pensiun (SK Pensiun BUP), dan Surat Mutasi Pegawai.
  - **Kelompok V (Pengendalian Kas)**: Lembar Ketersediaan Pagu Anggaran Kas DPA Sub-Kegiatan Belanja Pegawai.
- **Interaktivitas Checkbox & Kesimpulan Verifikasi**:
  - Checkbox interaktif di layar browser yang dapat dicentang langsung oleh verifikator atau pembuat daftar, dengan tombol cepat *"Centang Semua"* dan *"Kosongkan"*.
  - Kotak kesimpulan hasil penelitian berkas (*Lengkap & Memenuhi Syarat* vs *Tidak Lengkap / Dikembalikan*) dengan kolom catatan khusus verifikator.
  - Format pengesahan tanda tangan bertingkat 3 pihak (*Triple Signoff*): Pembuat Daftar / Operator SKPD, PPK-SKPD / Verifikator Keuangan, dan Bendahara Pengeluaran SKPD.
- **Dukungan Seluruh Modul Penggajian**:
  - Tersedia tombol akses langsung pada Rincian Gaji Bulanan (`/payment/detail/(:num)`), Tabel Gaji Bulanan (`/payment`), Rincian THR (`/thr/detail/(:num)`), dan Rincian Gaji-13 (`/gaji13/detail/(:num)`).
- **Perbaikan Bug (*Bug Fix*)**:
  - Mengatasi galat `BadMethodCallException: Call to undefined method App\Models\RkaModel::getBudgetGuard` dengan menambahkan method `getBudgetGuard()` pada `RkaModel` serta memprioritaskan pemanggilan `getBudgetSummary()` berbasis `rka_id` pada `PaymentController`, `ThrController`, dan `Gaji13Controller`.

---

## [v2.5.0] - 2026-11-07

### 🚀 Fitur Baru: Unggah Logo Pemprov Kalimantan Selatan & Kop Surat Laporan Dinamis
- **Integrasi Aset Resmi Lambang Daerah Pemprov Kalimantan Selatan**:
  - Menyediakan berkas logo resmi Pemerintah Provinsi Kalimantan Selatan dalam dua format standar:
    * `public/assets/img/logo-kalsel.svg` (Vektor murni 31 KB berkualitas tinggi dan tajam pada semua skala cetak).
    * `public/assets/img/logo-kalsel.png` (Gambar resolusi tinggi 500x698 dengan transparansi RGBA).
- **Mekanisme Unggah Logo Tingkat Global (Sistem Daerah)**:
  - Tersedia di halaman **Pengaturan Sistem Global** (`/settings` - `SettingController`).
  - Berkas unggahan (PNG, SVG, JPG, WebP maks 5 MB) tersimpan di `public/uploads/logo/` dan tercatat pada basis data `system_settings` (`app_logo`).
  - Dilengkapi kotak pratinjau aktif real-time saat memilih file dan opsi pemulihan (*reset*) ke logo default bawaan sistem.
- **Mekanisme Unggah Logo Tingkat SKPD / Instansi**:
  - Tersedia di halaman **Pengaturan Kop Surat & Penandatangan** (`/report-settings` - `MasterController`).
  - Kolom baru `logo_kop` pada tabel `report_settings`.
  - Jika SKPD mengunggah logo unit kerja/dinas tersendiri, kop dokumen SKPD tersebut akan menggunakan logo spesifik tersebut. Jika dikosongkan, sistem otomatis menerapkan logo resmi Pemprov Kalimantan Selatan sebagai logo induk (*intelligent fallback*).
- **Standardisasi Kop Surat Laporan Resmi Seluruh Dokumen Cetak Dinas**:
  - Mengimplementasikan helper `render_report_kop()` dan `get_report_logo_url()` pada `app/Helpers/payroll_helper.php`.
  - Struktur kop presisi berbasis tabel 3 sel yang seimbang: Sel kiri (Logo 75px), Sel tengah (3 baris teks hierarki Pemerintah Daerah, Nama SKPD, dan Alamat terpusat), dan Sel kanan (Penyeimbang 75px) dengan garis pembatas ganda (*double bottom border*).
  - Diterapkan secara menyeluruh pada semua cetakan:
    1. **Daftar Pembayaran Gaji PPPK-PW** (`/payment/print-daftar/(:num)`)
    2. **Rekapitulasi Gaji (Kulit Gaji)** (`/payment/print-rekap/(:num)`)
    3. **Kwitansi SKPD** (`/payment/print-kwitansi/(:num)`)
    4. **Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)** (`/payment/print-sptjm/(:num)`)
    5. **Slip Gaji Pegawai** (`/payment/print-slip/(:num)/(:num)`)
    6. **Daftar Pembayaran THR Keagamaan** (`/thr/print-daftar/(:num)`)
    7. **Rekapitulasi THR Keagamaan** (`/thr/print-rekap/(:num)`)
    8. **Daftar Pembayaran Gaji Ke-13** (`/gaji13/print-daftar/(:num)`)
    9. **Rekapitulasi Gaji Ke-13** (`/gaji13/print-rekap/(:num)`)
    10. **Laporan Rekonsiliasi IWP BPJS Kesehatan** (`/rekon-iwp/print`)
    11. **Lembar Kertas Kerja Perencanaan Anggaran Gaji (DPA SKPD & DPA PPKD)** (`/perencanaan-anggaran/print`)
    12. **Surat Keterangan Penghasilan (SKP)** pada Portal Pegawai (`/portal/cetak-skp`)
- **Penyempurnaan Identitas Visual Aplikasi (Branding)**:
  - **Sidebar Navigasi**: Logo resmi Pemprov Kalsel tampil jernih di sebelah nama aplikasi PW-PAYROLL dan pill versi.
  - **Halaman Login**: Menampilkan lambang resmi pada panel branding desktop dan kartu login versi mobile.

---

## [v2.4.0] - 2026-11-07

### 🚀 Fitur Baru: Pengelolaan SK Pensiun & Proteksi Penguncian Daftar Gaji Otomatis
- **Pencatatan Data & Unggah Berkas SK Pensiun**:
  - Penambahan kolom `no_sk_pensiun`, `tgl_sk_pensiun`, `tmt_pensiun`, dan `file_sk_pensiun` pada tabel `pegawai_pw`, serta kolom `tgl_sk` dan `file_sk` pada `riwayat_mutasi_pegawai`.
  - Formulir penetapan pensiun terintegrasi pada **Modal Mutasi/Perubahan Status** (`/pegawai` & `/mutasi`) dan **Form Master Pegawai** (`/pegawai/edit`), otomatis terbuka saat status `Pensiun/BUP` dipilih.
  - Mendukung unggah berkas fisik SK (PDF, JPG, PNG maks 10MB) yang tersimpan di `public/uploads/sk_pensiun/` dengan penamaan standar `SK_PENSIUN_{NIP}_{TIMESTAMP}.ext`.
  - Endpoint aman `/pegawai/sk-pensiun/(:segment)` dengan otorisasi hak akses untuk melihat/mengunduh dokumen SK asli.
- **Tampilan Informasi Status & Tombol Aksi Langsung**:
  - Tabel Master Pegawai menampilkan badge merah `Pensiun/BUP`, tanggal TMT pensiun, serta tombol cepat membuka berkas SK.
  - Tabel Early Warning BUP (`/mutasi`) dilengkapi tombol aksi langsung *"Tetapkan Pensiun & SK"* dengan pre-fill tanggal TMT BUP.
  - Tabel Riwayat Mutasi (`/mutasi`) menampilkan rincian tanggal SK dan tautan berkas dokumen SK pensiun pendukung.
- **Proteksi Penguncian Penggajian (Salary Lockout Guaranteed)**:
  - **Pengecualian Otomatis**: Endpoint `employeesForRka` pada modul Gaji Bulanan, Gaji Ke-13, THR, dan Gaji Susulan secara otomatis menyaring dan mengecualikan seluruh pegawai berstatus `Pensiun/BUP` atau Nonaktif.
  - **Validasi Keras Server-side**: Pada method `store()` di seluruh modul penggajian, sistem memvalidasi integritas status keaktifan langsung ke basis data riil — jika terdapat pegawai berstatus pensiun yang diajukan, pembuatan daftar gaji otomatis ditolak dan dibatalkan dengan pesan galat informatif.

### 🌟 Peningkatan Besar: Perencanaan Anggaran Dual Budgeting (DPA SKPD vs DPA PPKD) & Rincian Jabatan Spesifik
- **Pemisahan Penganggaran APBD (Dual Budgeting Segregation)**:
  - **Pagu Belanja Gaji Pokok (6.322 Pegawai Aktif)**: Dianggarkan pada masing-masing **DPA SKPD Induk beserta Unit Turunannya** (Rp 248.335.135.500 / 12 bln, Rp 269 M / 13 bln, Rp 289 M / 14 bln).
  - **Pagu Premi Jaminan Sosial Pemda**: Disentralisasikan pada **DPA PPKD BPKAD** (BPJS 4%: Rp 9.931.874.920, JKK 0,24%: Rp 595.912.496, JKM 0,72%: Rp 1.787.737.487 -> Total Pagu PPKD: Rp 12.315.524.903).
  - Grand Total Kebutuhan APBD: **Rp 260.650.660.403**.
- **Penjabaran Hierarkis SKPD Induk & Seluruh Unit Turunannya**:
  - Pohon hierarki 41 SKPD Induk dan 69 Unit Turunan (Kantor Induk, UPTD, Balai, Biro Sekretariat Daerah, dan UPPD Samsat Bakeuda).
  - Dilengkapi rollup jumlah jiwa dan pagu gaji lengkap (1 bulan, 12 bulan, 13 bulan, dan 14 bulan).
- **Rincian Jabatan Spesifik (`↳ •`)**:
  - Menampilkan rincian jabatan riil (`pegawai_pw.jabatan`) di bawah setiap unit kerja dengan jumlah jiwa dan pagu per jabatan.
  - Dilengkapi kontrol tombol toggle *"Tampilkan / Sembunyikan Rincian Jabatan"*, tombol Buka/Tutup Semua Turunan, dan filter pencarian instan cerdas.
- **Dokumen Cetak Resmi A4 & Ekspor CSV Hierarkis**:
  - Lembar Cetak Kertas Kerja A4 Landscape resmi memuat pohon penjabaran gaji SKPD dan rincian jabatan.
  - Ekspor CSV `Gaji per SKPD & Turunan (CSV)` (`mode=gaji_skpd_tree`) memuat 443 baris data hierarki riil hingga ke tingkat jabatan.

---

## [v2.3.1] - 2026-11-06

### 🔧 Penyempurnaan: Volume Koefisien Bulan & Kontrol Input Form Perencanaan Anggaran
- **Penyelarasan Volume Koefisien Bulan**:
  - Mengubah default volume koefisien bulan menjadi **12 Bulan Penuh (Seragam)** untuk seluruh komponen (Upah, BPJS 4%, JKK 0,24%, JKM 0,72%) sesuai standar penganggaran tahunan APBD.
  - Memperbaiki prioritas kalkulasi sehingga form input durasi (`durasi_upah`, `durasi_bpjs`, `durasi_jkk`, `durasi_jkm`) langsung dipatuhi secara dinamis ketika diubah oleh pengguna.
- **Tombol Pilihan Cepat (Preset)**:
  - Menyediakan tombol cepat: *12 Bln (Reguler)*, *13 Bln (+ Gaji 13)*, dan *14 Bln (+ THR)* dengan volume jaminan sosial (BPJS, JKK, JKM) seragam 12 bulan penuh.

---

## [v2.3.0] - 2026-11-06

### 🚀 Modul Baru: Perencanaan Anggaran Belanja Jasa & Jaminan Sosial PPPK-PW (Admin BPKAD)
- **Modul Perencanaan Anggaran Mandiri (`/perencanaan-anggaran`)**:
  - Dikhususkan eksklusif untuk **Admin BPKAD / Superadmin** guna menyusun dokumen perencanaan kebutuhan anggaran tahun anggaran berikutnya (RKA / DPA) untuk PPPK Paruh Waktu.
  - Memetakan belanja ke **Akun Standar BAS 5.1.02 (Belanja Barang & Jasa)** kelompok Belanja Jasa Tenaga / PPPK-PW (bukan Belanja Pegawai 5.1.01).
- **Dasar Kalkulasi Berbasis Data Gaji Flat Riil Database**:
  - Mengambil nilai upah pokok (`gapok`) dan tunjangan riil dari master data `pegawai_pw`, mengingat sistem penggajian PPPK Paruh Waktu bersifat *flat rate*.
  - Mengkalkulasi 4 komponen belanja APBD secara otomatis:
    1. **Belanja Jasa Tenaga (Upah Flat)**: `Upah × n Bulan`
    2. **Belanja Iuran Jaminan Kesehatan (BPJS 4% Pemda)**: `4% × Upah Bruto` (dibatasi plafon upah maks Rp 12.000.000,- sesuai Perpres 64/2020) `× n Bulan`
    3. **Belanja Iuran Jaminan Kecelakaan Kerja (JKK 0,24% Pemda)**: `0,24% × Gaji Pokok` (beban 100% Pemda sesuai PP 70/2015) `× n Bulan`
    4. **Belanja Iuran Jaminan Kematian (JKM 0,72% Pemda)**: `0,72% × Gaji Pokok` (beban 100% Pemda sesuai PP 70/2015) `× n Bulan`
- **Penyusunan Kertas Kerja RKA SIPD-RI per Rumpun Jabatan**:
  - Menyusun rincian belanja ke dalam 7 klaster nomenklatur jabatan pelaksana:
    * `5.1.02.02.0002.00014` / `22` / `30` / `08`: **Jabatan Guru**
    * `5.1.02.02.0002.00016` / `24` / `32` / `09`: **Jabatan Tenaga Kesehatan**
    * `5.1.02.02.0002.00018` / `26` / `34` / `10`: **Jabatan Pengelola Umum Operasional**
    * `5.1.02.02.0002.00019` / `27` / `35` / `11`: **Jabatan Operator Layanan Operasional**
    * `5.1.02.02.0002.00020` / `28` / `36` / `12`: **Jabatan Pengelola Layanan Operasional**
    * `5.1.02.02.0002.00021` / `29` / `37` / `13`: **Jabatan Penata Layanan Operasional**
    * `5.1.02.02.0002.00015` / `23` / `07` / `02`: **Jabatan Petugas Layanan Operasional / Non ASN**
  - Dilengkapi koefisien volume perkalian SIPD: `[Jumlah Orang] × [Jumlah Bulan]`, satuan `Orang / Bulan`, spesifikasi rentang upah, tag `[#]`, dan sub-rincian `[-]`.
- **Manajemen Skenario & Cetak Kertas Kerja (A4 Landscape)**:
  - Dukungan penyimpanan skenario draf / final untuk bahan review TAPD dan pengesahan DPA.
  - Cetak lembar kerja format A4 Landscape dengan tanda watermark **DRAF** jika berstatus draf, atau stempel resmi bila final.
  - Fitur **Ekspor CSV/Excel SIPD-RI** dengan format tabel yang siap disalin langsung ke modul input rincian belanja sub-kegiatan SIPD-RI.
- **Proteksi Akses Menu (RBAC)**:
  - Menu hanya muncul dan dapat diakses oleh level **Admin** dan **Superadmin**. Pengguna level SKPD, PPTK, atau operator tidak memiliki akses.

---

## [v2.2.3] - 2026-11-06

### 🐛 Perbaikan Bug (Patch): Helper Nama Bulan pada Rekon IWP
- **Penanganan Fungsi `nama_bulan()` / `bulan_indo()`**:
  - Memperbaiki `Call to undefined function nama_bulan()` pada view [`app/Views/rekon_iwp/index.php`](file:///Users/rullyperdhana/Documents/pwpayroll/app/Views/rekon_iwp/index.php) dan [`app/Views/rekon_iwp/print.php`](file:///Users/rullyperdhana/Documents/pwpayroll/app/Views/rekon_iwp/print.php) dengan menyelaraskannya ke fungsi standar `bulan_indo()`.
  - Mendaftarkan fungsi `nama_bulan(int $bulan)` secara permanen sebagai alias resmi di [`app/Helpers/payroll_helper.php`](file:///Users/rullyperdhana/Documents/pwpayroll/app/Helpers/payroll_helper.php) untuk mencegah error serupa di masa mendatang.

---

## [v2.2.2] - 2026-11-06

### 🛡️ Menu Khusus Rekonsiliasi IWP BPJS Kesehatan Admin & Penyesuaian Kulit Gaji
- **Penyederhanaan Tabel IWP pada Berkas Penggajian (Kulit Gaji & Detail)**:
  - Kolom *Iuran 4% Pemda* dan *Total Iuran 5% BPJS* disembunyikan dari lembar cetak Kulit Gaji (`/payment/print-rekap`, `/thr/print-rekap`, `/gaji13/print-rekap`) serta dari tampilan rincian gaji (`/payment/detail`).
  - Dokumen kulit gaji kini berfokus secara murni pada potongan riil penghasilan pegawai: **IWP 1% Berdasarkan Jabatan**, menjaga lampiran SPP/SPM tetap ringkas dan sesuai format pertanggungjawaban dinas.
- **Menu Khusus Baru: Rekon IWP BPJS Kesehatan (`/rekon-iwp`)**:
  - Menghadirkan modul rekonsiliasi dan pelaporan resmi khusus Admin BPKAD, Kasda, dan Superadmin untuk penatausahaan dan penyetoran iuran jaminan kesehatan ke BPJS Kesehatan (KC Banjarmasin & KC Barabai).
  - **KPI Eksekutif Otomatis**: Total Jiwa Pegawai, Dasar Pengenaan Iuran (Bruto), IWP 1% Pegawai, Iuran 4% Beban APBD Pemprov Kalsel, dan Grand Total Iuran 5% Setoran BPJS.
  - **Tampilan Tab Ganda**:
    1. *Rekon per SKPD*: Rekapitulasi per instansi unit kerja lengkap dengan status pencairan SP2D.
    2. *Rekon per Jabatan*: Pengelompokan seluruh pegawai berdasarkan formasi/jabatan dengan rincian 1% pekerja, 4% Pemda, dan 5% total iuran.
  - **Filter Komprehensif**: Berdasarkan Tahun Anggaran, Bulan Pembayaran (Bulanan atau Akumulasi Tahunan), Unit SKPD, dan Status SP2D.
  - **Cetak Dokumen Dinas A4 Landscape**: Format laporan resmi `/rekon-iwp/print` dengan Kop Dinas Pemprov Kalsel, teks Terbilang, dan lembar pengesahan tanda tangan BPKAD, Kuasa BUD, dan BPJS Kesehatan.
  - **Ekspor CSV Terpisah**: Tombol ekspor data per SKPD dan per Jabatan yang kompatibel dengan sistem rekonsiliasi perbankan/BPJS Kesehatan.

---

## [v2.2.1] - 2026-11-06

### 👥 Pengelompokan Iuran Wajib Pegawai (IWP / BPJS) Berdasarkan Jabatan
- **Rekapitulasi IWP per Jabatan Pegawai**:
  - Menghadirkan pengelompokan resmi potongan Iuran Wajib Pegawai (IWP / JKN BPJS Kesehatan) berdasarkan **Nama Jabatan** pegawai PPPK Paruh Waktu (e.g. Tenaga Guru, Tenaga Teknis/Administrasi, Pengemudi, Pramubakti, dll).
  - Membantu SKPD dan Badan Pengelola Keuangan dan Aset Daerah (BPKAD) menyusun pelaporan berkala iuran jaminan kesehatan ke PT Taspen / BPJS Kesehatan sesuai Perpres No. 75/2019 & No. 64/2020.
- **Rincian Komponen Iuran (Porsi Pekerja & Pemberi Kerja)**:
  - **IWP 1% (Kewajiban Pegawai)**: Potongan 1% dari penghasilan pegawai yang dipotong langsung pada daftar gaji.
  - **Iuran 4% (Kontribusi Pemprov Kalsel)**: Beban kewajiban pemberi kerja sebesar 4% yang ditanggung APBD.
  - **Total Iuran 5% (Total Setoran BPJS)**: Akumulasi total iuran 5% per jabatan yang disetorkan ke kas BPJS Kesehatan.
- **Penyajian Terpadu pada Kulit Gaji (Bagian III)**:
  - Menambahkan tabel **"III. Rekapitulasi Iuran Wajib Pegawai (IWP / BPJS) Berdasarkan Jabatan"** pada lembar cetak Kulit Gaji (*Executive Summary / Rekap Gaji*) untuk:
    - Gaji Bulanan: `/payment/print-rekap/(:num)`
    - THR Keagamaan: `/thr/print-rekap/(:num)`
    - Gaji Ke-13: `/gaji13/print-rekap/(:num)`
  - Tabel memuat: Nomor, Nama Jabatan, Jumlah Jiwa Pegawai, Total Penghasilan Bruto, IWP 1% Pegawai, Iuran 4% Pemda, Total Iuran 5%, serta catatan kaki regulasi Perpres.
- **Tampilan Interaktif di Halaman Rincian Penggajian**:
  - Kartu ringkasan interaktif *Rekapitulasi IWP Berdasarkan Jabatan* disematkan langsung di bawah daftar nominatif pada layar `/payment/detail/(:num)` lengkap dengan badge jumlah jiwa dan shortcut tombol cetak kulit gaji.

---

## [v2.2.0] - 2026-11-06

### 📑 Modul Baru: Cetak Rekapitulasi Pembayaran Gaji (Kulit Gaji SIMGAJI)
- **Dokumen Sampul Berkas Penggajian Resmi (Kulit Gaji)**:
  - Menghadirkan dokumen sampul rekapitulasi eksekutif (*Executive Summary / Cover Sheet*) yang menjadi lembar muka berkas SPP/SPM/SP2D sesuai standar penatausahaan SIMGAJI dan audit BPK/Inspektorat.
  - Tersedia terintegrasi pada seluruh modul penggajian:
    - **Gaji Bulanan**: `/payment/print-rekap/(:num)`
    - **THR Keagamaan**: `/thr/print-rekap/(:num)`
    - **Gaji Ke-13**: `/gaji13/print-rekap/(:num)`
- **Muatan Komprehensif Lembar Kulit Gaji**:
  1. **Kop Dinas 3 Baris & Metadata APBD**: Nama SKPD, kode Sub-Kegiatan, tanggal bayar, pejabat PPTK, Bendahara Pengeluaran, dan nomor SP2D BPKAD.
  2. **Ikhtisar Komponen Belanja Pegawai**:
     - *Bagian A*: Total Gaji Pokok, Tunjangan, dan Total Bruto.
     - *Bagian B*: Potongan Pajak PPh 21 TER, IWP 1% (BPJS Kesehatan), Potongan Lainnya, dan Total Potongan.
     - *Bagian C*: Total Bersih yang Dibayarkan (Highlight) dan teks Terbilang resmi rupiah.
  3. **Tabel Rekapitulasi Beban per Golongan Ruang**: Pengelompokan jumlah jiwa, gaji pokok, tunjangan, pajak, dan penerimaan bersih per Golongan PPPK.
  4. **Lembar Pengesahan Tanda Tangan 3 Pihak**: Pengguna Anggaran (Kepala SKPD), PPTK, dan Bendahara Pengeluaran.
- **Standarisasi Kertas & Proteksi Status**:
  - Diformat proporsional pada kertas **A4 Portrait** (muat 1 lembar bersih).
  - Otomatis memuat watermark dan pita peringatan **`DRAF`** jika status masih draft; dokumen menjadi bersih saat berstatus *Terverifikasi SKPD* atau *SP2D Cair*.
- **Integrasi Tombol Cetak**:
  - Tombol aksi *"Cetak Rekap (Kulit Gaji)"* di bilah atas halaman detail dan ikon dokumen rekap pada tabel daftar modul.

---

## [v2.1.3] - 2026-11-06

### 🖨️ Standarisasi Kertas A4 & Proteksi Watermark DRAF Otomatis
- **Default Ukuran Kertas A4 (ISO 216)**:
  - Seluruh modul cetak dokumen resmi kini terkalibrasi default ke ukuran kertas **A4**:
    - **A4 Landscape**: Daftar Nominatif Pembayaran Gaji PPPK-PW Bulanan (`/payment/print-daftar`), Daftar Pembayaran THR Keagamaan (`/thr/print-daftar`), dan Daftar Pembayaran Gaji Ke-13 (`/gaji13/print-daftar`).
    - **A4 Portrait**: Kwitansi Pembayaran (`/payment/print-kwitansi`), Surat Pernyataan Tanggung Jawab Mutlak/SPTJM (`/payment/print-sptjm`), dan Slip Gaji Pegawai (`/payment/print-slip`).
  - Penyesuaian Slip Gaji Pegawai yang sebelumnya diatur A5 menjadi A4 Portrait dengan tata letak proporsional dan kartu slip berpusat rapi.
- **Pencetakan Watermark Tulisan DRAF Otomatis**:
  - Jika transaksi penggajian masih berstatus **`draft`**, sistem otomatis memunculkan:
    1. **Watermark Tulisan "DRAF" Melintang**: Tampil diagonal 96pt di tengah halaman dengan garis pembatas putus-putus transparan, otomatis berulang di seluruh lembar cetak fisik maupun PDF.
    2. **Pita Peringatan Header**: Peringatan resmi `*** DRAF — BELUM DIVERIFIKASI SKPD (TIDAK BERLAKU UNTUK PENCAIRAN) ***`.
    3. **Badge Pratinjau**: Indikator status visual pada bilah alat pratinjau cetak (*print bar*).
  - Ketika berkas disahkan statusnya menjadi *Terverifikasi SKPD* (`verified`) atau *SP2D Cair* (`sp2d`), seluruh tanda DRAF otomatis hilang dan dokumen dicetak bersih sebagai dokumen dinas resmi.
- **Penyelarasan Pengaturan Dokumen Cetak**:
  - Penambahan informasi standar kertas A4 dan ketentuan watermark draf pada menu Pengaturan Kop & Penandatangan (`/report-settings`).

---

## [v2.1.2] - 2026-11-06

### ⚡ Penyederhanaan Alur Workflow (Streamlined 3-Tier Workflow)
- **Penghapusan Status & Input Dokumen SPM**:
  - Berdasarkan alur perbendaharaan daerah (SIPD-RI), penyusunan SPP dan SPM di SKPD baru dapat diproses setelah daftar nominatif gaji di aplikasi PW-PAYROLL berstatus benar/terverifikasi dan dicetak sebagai dokumen lampiran wajib.
  - Menghilangkan status perantara `spm` (*SPM Terbit / SPM Diajukan*) yang sebelumnya redundan pada seluruh modul penggajian (`tb_payment`, `tb_thr`, `tb_gaji13`).
  - Alur status resmi disederhanakan menjadi 3 tingkatan yang terukur:
    1. **`draft` (Draft SKPD)**: Penyusunan nominatif pegawai, perhitungan gaji/tunjangan/potongan pajak PPh 21 TER, dan perbaikan data internal oleh SKPD.
    2. **`verified` (Terverifikasi SKPD)**: Verifikasi kebenaran daftar nominatif oleh pihak SKPD; daftar gaji sah dan siap menjadi lampiran pengajuan ke BPKAD.
    3. **`sp2d` (SP2D Cair BPKAD)**: Pengesahan dan pencatatan Nomor SP2D serta Tanggal SP2D oleh Admin BPKAD setelah pencairan dana oleh Kas Daerah.
- **Pembersihan Antarmuka & Controller**:
  - Menghapus input Nomor SPM dari antarmuka verifikasi SKPD dan panel Admin BPKAD.
  - Memperbarui filter pencarian status pada tabel Gaji Bulanan (`/payment`) menjadi: *Draft SKPD*, *Terverifikasi SKPD*, dan *SP2D Cair*.
  - Menyelaraskan matriks monitoring kepatuhan 12 bulan (`/monitoring`) dengan status 3-tier (*SP2D Cair*, *Terverifikasi SKPD*, *Draft SKPD*).
  - Menjaga kompatibilitas database untuk riwayat data terdahulu.

---

## [v2.1.1] - 2026-11-06

### 🔄 Perubahan Alur Kerja & Pemisahan Wewenang (Workflow Separation)
- **Pemisahan Wewenang SKPD vs Admin BPKAD pada Pencairan Gaji, THR, & Gaji-13**:
  - **Pihak SKPD (Operator & Koordinator)**:
    - Hanya berwenang menyusun daftar nominatif dan melakukan **Verifikasi Kebenaran Daftar Gaji** (`draft` &rarr; `verified` / Diajukan ke BPKAD).
    - Berwenang mengisi atau memperbarui Nomor Dokumen SPP dan SPM SKPD.
    - Dilarang keras mengubah status menjadi `sp2d` atau menginput Nomor & Tanggal SP2D.
    - Field SP2D ditampilkan sebagai informasi berstatus menunggu verifikasi dari BPKAD.
  - **Pihak Admin BPKAD / Superadmin**:
    - Berwenang meneliti berkas pengajuan SKPD yang sudah berstatus `verified`.
    - Berwenang mengesahkan pencairan menjadi **`sp2d` (SP2D Cair / Siap Bayar)**.
    - Berwenang menginput dan memperbarui **Nomor SP2D BPKAD** dan **Tanggal SP2D**.
    - Berwenang menolak atau mengembalikan berkas ke `draft` jika terdapat koreksi.
- **Proteksi Keamanan Backend**:
  - Penolakan otomatis pada controller `PaymentController`, `ThrController`, dan `Gaji13Controller` jika pengguna dengan peran SKPD mencoba mengubah status transaksi menjadi `sp2d` secara langsung.
  - Validasi wajib isi Nomor SP2D saat Admin BPKAD mengubah status menjadi SP2D Cair.
- **Penyempurnaan Antarmuka (UI/UX)**:
  - Header panel dinamis dengan identitas wewenang (*Wewenang SKPD* vs *Wewenang Admin BPKAD*).
  - Tampilan indikator status SP2D yang jelas bagi SKPD saat menunggu maupun setelah SP2D diterbitkan.

---

## [v2.1.0] - 2026-11-06

### 🚀 Fitur Baru & Peningkatan (Added & Improved)
- **Role-Based Access Control (RBAC) Dinamis**:
  - Matriks hak akses interaktif mencakup 16 modul sistem dengan 6 jenis aksi (*View, Create, Edit, Delete, Export, Verify*).
  - Fitur *Custom User Overrides*: Memungkinkan pemberian hak akses khusus per-pengguna secara individual yang menimpa izin default peran.
  - Pustaka inti [`app/Libraries/PermissionManager.php`](file:///Users/rullyperdhana/Documents/pwpayroll/app/Libraries/PermissionManager.php) dan helper `can_access_menu()` serta `can_action()`.
  - Tabel database baru: `role_permissions` dan `user_permissions`.
- **Pengelompokan Navigasi Side Menu Berdasarkan Fungsi**:
  - Penataan ulang menu ke dalam 4 kategori hierarkis:
    1. **Eksekutif & Pengawasan**: Dashboard Utama & Matriks Kepatuhan 12 Bulan.
    2. **Kepegawaian (SDM)**: Data Pegawai PPPK-PW & Riwayat Mutasi / Deteksi Usia Pensiun (BUP).
    3. **Penggajian (Payroll)**: Gaji Bulanan, THR Keagamaan, Gaji Ke-13, dan Gaji Susulan / Rapel.
    4. **Master & Administrasi**: SKPD, Kegiatan & Sub-Kegiatan SIPD, PPTK, RKA, Manajemen Pengguna & Hak Akses, Audit Trail, Pengaturan & Backup Database.
- **Dukungan Responsif Perangkat Mobile (Mobile-Ready)**:
  - Perbaikan tombol toggle hamburger dan transisi mulus sidebar collapse pada desktop.
  - Implementasi *drawer navigation* mobile dengan backdrop transparan dan gesture penutupan otomatis saat tautan diklik.
  - Optimalisasi tabel berdimensi lebar dengan pembungkus *responsive table scroll*.
- **Kontrol Sentral Pendaftaran Operator SKPD**:
  - Fitur saklar buka/tutup form registrasi mandiri (`/register`) dari menu Pengaturan Global Superadmin.
- **Skema Database Bersih & Bebas Data Rahasia**:
  - Penyediaan berkas `database_schema.sql` (379 KB) yang mencakup struktur 24 tabel, master nomenklatur 119 SKPD Kalsel, master kegiatan APBD, 64 izin RBAC default, dan 1 akun superadmin standar tanpa memuat data pribadi pegawai.
- **Sistem Versi Terpusat**:
  - Pengenalan konstanta `APP_VERSION`, `APP_BUILD_DATE`, `APP_CODENAME` dan helper `app_version()` di seluruh tampilan aplikasi.

### 🔒 Keamanan & Privasi (Security)
- Pengecualian berkas rahasia (`*.sql` riil, `*.xlsx` kepegawaian, `REMOTE/`, `.env`) melalui konfigurasi ketat `.gitignore`.
- Sanitasi kredensial bawaan dan placeholder contoh pada antarmuka login.

---

## [v2.0.0] - 2026-11-05

### 🚀 Pembaruan Besar (Major Release)
- **Modernisasi Arsitektur & Framework**:
  - Migrasi menyeluruh ke **CodeIgniter 4.7.5** dan **PHP 8.2+ / 8.3**.
  - Migrasi basis data ke **MySQL 8.0+** dengan dukungan integritas relasional InnoDB.
- **Kesiapan Tahun Anggaran 2027**:
  - Integrasi master pegawai aktif sebanyak **6.322 pegawai** PPPK Paruh Waktu se-Kalimantan Selatan.
  - Penyesuaian hierarki SKPD, UPTD, UPPD, dan Biro Pemprov Kalsel.
- **Pajak Penghasilan PPh 21 TER**:
  - Implementasi Tarif Efektif Rata-Rata sesuai **PP No. 58 Tahun 2023** dan **PMK No. 168 Tahun 2023** Kategori A, B, dan C.
- **Integrasi Perbankan (CMS Bank Kalsel)**:
  - Format ekspor otomatis berkas batch penggajian untuk Corporate Internet Banking Bank Kalsel.
- **Verifikasi Slip Gaji Digital Anti-Pemalsuan**:
  - Generator QR Code berbasis SVG mandiri tanpa dependensi internet / CDN.
  - Tanda tangan digital berbasis hash **HMAC-SHA256** dan portal publik verifikasi keaslian dokumen (`/verify-slip`).
- **Pengunci Pagu Anggaran (Budget Guard)**:
  - Validasi sisa pagu anggaran Sub-Kegiatan RKA APBD sebelum transaksi penggajian disahkan.
- **Modul Penggajian Lengkap**:
  - Modul Gaji Bulanan, Tunjangan Hari Raya (THR Keagamaan), Gaji Ke-13, dan Gaji Susulan / Rapel.
- **Audit Trail & Monitoring Real-Time**:
  - Pencatatan seluruh aksi penatausahaan dan login ke tabel `audit_logs`.
  - Matriks pengawasan kepatuhan penggajian bulanan 12 bulan per-SKPD.

---

## [v1.0.0] - 2024 / 2025

### 📌 Rilis Awal (Initial Legacy Version)
- Rilis awal penatausahaan penggajian dan honorarium pegawai non-ASN / PPPK-PW.
- Modul dasar input pegawai, pembuatan daftar pembayaran gaji manual, dan cetak kwitansi.
