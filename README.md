# PW-PAYROLL — Sistem Penggajian PPPK Paruh Waktu Pemprov Kalsel

<p align="center">
  <img src="public/assets/img/logo-kalsel.png" alt="Logo Pemprov Kalsel" width="100" />
</p>

<p align="center">
  <strong>Sistem Informasi Penggajian Terintegrasi Pegawai Pemerintah dengan Perjanjian Kerja Paruh Waktu (PPPK-PW)</strong><br />
  Pemerintah Provinsi Kalimantan Selatan — Siap Pakai Tahun Anggaran 2027
</p>

<p align="center">
  <a href="CHANGELOG.md"><img src="https://img.shields.io/badge/version-v2.24.8-696CFF.svg?style=flat-square" alt="Version v2.24.8" /></a>
  <a href="CHANGELOG.md"><img src="https://img.shields.io/badge/version-v2.26.4-696CFF.svg?style=flat-square" alt="Version v2.26.4" /></a>
  <img src="https://img.shields.io/badge/Theme-Sneat%20UI-696CFF?style=flat-square" alt="Sneat UI" />
  <img src="https://img.shields.io/badge/CodeIgniter-4.7.5-EF4444?style=flat-square&logo=codeigniter&logoColor=white" alt="CodeIgniter 4" />
  <img src="https://img.shields.io/badge/PHP-8.2%20|%208.3-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP Version" />
  <img src="https://img.shields.io/badge/MySQL-8.0+-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Bootstrap%20Icons-1.11+-7952B3?style=flat-square&logo=bootstrap&logoColor=white" alt="Bootstrap Icons" />
  <img src="https://img.shields.io/badge/License-MIT-blue.svg?style=flat-square" alt="License" />
</p>

---

## 📌 Ringkasan Sistem

**PW-PAYROLL** adalah platform aplikasi web penggajian modern yang dirancang khusus untuk memproses, memverifikasi, dan mengelola pembayaran honorarium / gaji Pegawai Pemerintah dengan Perjanjian Kerja Paruh Waktu (**PPPK-PW**) di lingkungan Satuan Kerja Perangkat Daerah (**SKPD**) Pemerintah Provinsi Kalimantan Selatan.

Aplikasi ini dibangun menggunakan arsitektur **CodeIgniter 4 (MVC)** performa tinggi, dirancang untuk menangani ribuan pegawai secara bersamaan, terintegrasi dengan validasi anggaran APBD (SIPD), format transfer perbankan **CMS Bank Kalsel**, kepatuhan perpajakan **PPh 21 TER (PP 58/2023)**, verifikasi slip digital anti-pemalsuan (**QR Code HMAC-SHA256**), serta manajemen hak akses bertingkat (**Dynamic Role-Based Access Control**).

> [!IMPORTANT]
> 📖 **Buku Manual Proses Bisnis (PROBIS) & SOP Resmi**: Panduan lengkap mengenai tata kelola regulasi, siklus penganggaran APBD (DPA SKPD vs DPA PPKD), alur verifikasi berkas usulan gaji, audit rekening Bank Kalsel, hingga petunjuk teknis operasional bagi Operator SKPD, Verifikator BPKAD, dan Pegawai dapat dibaca pada [**Buku Manual PROBIS & SOP Terinci (`MANUAL_BOOK_PROBIS.md`)**](MANUAL_BOOK_PROBIS.md).

---

## 🚀 Fitur Unggulan

### 1. 🔐 Dynamic Role-Based Access Control (RBAC) & Custom User Permissions
- **4 Peran Utama**: `Superadmin`, `Admin`, `Koordinator`, dan `Operator SKPD`.
- **Matriks Hak Akses Granular**: Pengaturan 16 modul sistem dengan 6 jenis hak akses (*View, Create, Edit, Delete, Export, Verify*).
- **Custom User Overrides**: Kemampuan menetapkan hak akses per-pengguna secara individual yang menimpa aturan default peran.
- **Registrasi Operator Mandiri**: Formulir pendaftaran operator SKPD mandiri yang dapat dibuka/tutup dari pengaturan sistem, dilengkapi unggah SK penunjukan dan persetujuan Superadmin.

### 2. 👥 Manajemen Master Pegawai, Koreksi NIP, & Standarisasi BKN
- Pencarian cerdas (*searchable dropdown* SKPD, Jabatan, UPT, Satker, Pendidikan), filter hierarki SKPD/Unit Kerja, dan pemisahan Sumber Dana **`APBD` vs `BLUD`**.
- **Otomatisasi NIP & Golongan**: Deteksi otomatis Jenis Kelamin dari digit ke-4 dari belakang NIP (`1` = Laki-Laki, `2` = Perempuan) serta pemetaan dropdown Golongan PPPK (`I` s.d. `XI`) sesuai jenjang ijazah.
- **Aturan IWP BPJS 1% Berbasis UMR (`Rp 3.725.000`)**: Gaji `<= Rp 3.725.000` otomatis dipotong `Rp 37.250`, dan gaji di atas UMR dihitung `1%` dari penghasilan bruto.
- **Koreksi NIP Resmi BKN**: Pembaruan NIP khusus Superadmin dengan menjaga integritas seluruh riwayat realisasi belanja, mutasi, dan rekening.
- **Impor & Ekspor Excel (`.xlsx` / `.xls`)**: Template resmi dengan mode *Upsert (Sinkronisasi per NIP)* dan pewarisan sumber dana SKPD.

### 3. 📅 Timeline Pembayaran 12 Bulan, Kuitansi Resmi, & Dokumen SPJ
- **Timeline Pembayaran 12 Bulan (`/payment`)**: Tampilan grid 4×3 kartu Januari–Desember (status SP2D, total bersih, IWP, jumlah pegawai & sub-kegiatan) dengan *switcher* ke tampilan tabel daftar.
- **Dokumen Cetak SPJ Lengkap**: Kuitansi format Pemprov Kalsel (rincian per jabatan & 4 penandatangan), Kulit Gaji (Rekapitulasi), Daftar Nominatif, SPTJM, Lembar Ceklist Berkas, dan Slip Gaji ber-QR Code.
- **Deteksi Otomatis BUP (Batas Usia Pensiun)**: Peringatan dini (*early warning*) bagi pegawai yang mendekati usia pensiun (58 dan 60 tahun).
- **Log Riwayat Mutasi**: Pelacakan riwayat perpindahan pegawai antar SKPD secara otomatis.

### 3. 💵 Penggajian Bulanan & Validasi Pagu Anggaran
- **Pencegahan Double-Claim**: Validasi ketat yang mencegah seorang pegawai menerima pembayaran ganda pada sub-kegiatan berbeda dalam bulan yang sama.
- **Budget Guard (Pagu Anggaran Sub-Kegiatan RKA)**: Mengunci dan memverifikasi ketersediaan sisa pagu anggaran APBD sebelum pembuatan daftar gaji dapat disetujui (*Hard Lock* atau *Soft Warning*).
- **Riwayat Penggajian Terakhir**: Memuat otomatis daftar pegawai dari bulan sebelumnya pada sub-kegiatan terkait untuk efisiensi input operator.

### 4. 🧮 Perhitungan Pajak PPh 21 TER (PP No. 58/2023 & PMK 168/2023)
- Implementasi resmi Tarif Efektif Rata-Rata (**TER**) PPh Pasal 21 Kategori **A**, **B**, dan **C**.
- Menghitung potongan wajib BPJS Kesehatan, BPJS Ketenagakerjaan (JKK, JKM), serta potongan dinas/organisasi lainnya secara transparan.

### 5. 📑 Dokumen Cetak Standar APBD & Verifikasi Slip Digital
- **Daftar Pembayaran Gaji (Format Landscape APBD)**: Dokumen penatausahaan keuangan lengkap dengan kop dinas, tanda tangan PPTK, dan Bendahara Pengeluaran.
- **Kwitansi Dinas & SPTJM**: Cetak Kwitansi Pembayaran dan Surat Pernyataan Tanggung Jawab Mutlak langsung dari sistem.
- **Slip Gaji Perorangan dengan QR Code Anti-Pemalsuan**:
  - Dilengkapi generator QR Code SVG mandiri (*zero external CDN dependency*).
  - Tanda tangan digital berbasis hash **HMAC-SHA256**.
  - Halaman verifikasi publik (`/verify/{token}`) untuk menguji keaslian fisik slip gaji tanpa login.

### 6. 🏦 Format Transfer Perbankan (CMS Bank Kalsel)
- Ekspor berkas transaksi batch transfer penggajian yang kompatibel langsung dengan sistem perbankan **Corporate Internet Banking (CMS) Bank Kalsel**.

### 7. 🎁 Modul Tambahan: THR Keagamaan, Gaji Ke-13 & Gaji Susulan (Rapel)
- Modul Tunjangan Hari Raya (THR) dan Gaji Ke-13 dengan metode perhitungan fleksibel (*Fix Rate* atau *Proporsional berdasarkan TMT*).
- Modul Gaji Susulan / Rapel kekurangan gaji untuk pegawai susulan atau mutasi.
- Kontrol sentral aktivasi modul dari panel Superadmin.

### 8. 📊 Dashboard Statistik & Monitoring 12 Bulan
- Visualisasi realisasi anggaran total, tren bulanan, alokasi per SKPD, dan rekapitulasi status berkas (*Draft, Diajukan, Diverifikasi, Dicairkan*).

### 9. 🛡️ Audit Trail & Keamanan Sistem
- Pencatatan seluruh aksi pengguna (*create, update, delete, verify, export, login*) ke dalam tabel `audit_logs` beserta IP address dan user agent.
- Proteksi CSRF Token, enkripsi session, dan proteksi SQL Injection aktif di seluruh endpoint.
- Antarmuka responsif dengan sidebar navigasi drawer yang mendukung perangkat layar sentuh dan ponsel (*Mobile-Ready*).

### 10. 🏛️ Perencanaan Anggaran Dual Budgeting (DPA SKPD vs DPA PPKD) & Rincian Jabatan Spesifik
- **Pemisahan Penganggaran APBD Otomatis**:
  - **Pagu Belanja Gaji Pokok (6.322 Pegawai Aktif)**: Dianggarkan pada masing-masing **DPA SKPD Induk beserta Unit Turunannya** (UPTD, Balai, Biro, UPPD Samsat) sebesar Rp 248.335.135.500 (12 bln), Rp 269 M (13 bln), dan Rp 289 M (14 bln).
  - **Pagu Premi Jaminan Sosial Pemda**: Disentralisasikan penuh pada **DPA PPKD BPKAD** (BPJS 4%: Rp 9,93 Miliar, JKK 0,24%: Rp 595,9 Juta, JKM 0,72%: Rp 1,78 Miliar -> Total Pagu PPKD: **Rp 12.315.524.903**).
  - **Total Belanja APBD**: Terhitung presisi sebesar **Rp 260.650.660.403**.
- **Penjabaran Hierarki Pohon SKPD & Rincian Jabatan**:
  - Struktur pohon 41 SKPD Induk dan 69 Unit Turunan dengan agregasi rollup jiwa dan pagu.
  - Penjabaran baris rincian jabatan (`↳ • [Nama Jabatan]`) di bawah tiap unit dengan jumlah jiwa, gaji 1 bln, 12 bln, 13 bln, dan 14 bln.
  - Tombol interaktif buka/tutup rincian jabatan, pencarian terintegrasi, cetak lembar kerja resmi A4, dan ekspor CSV format SIPD 443 baris data riil.

### 11. 🔒 Pengelolaan SK Pensiun & Proteksi Penguncian Daftar Gaji Otomatis
- **Pencatatan & Unggah Berkas SK Pensiun**:
  - Kolom nomor SK, tanggal SK, TMT pensiun, serta unggah berkas fisik SK (PDF, JPG, PNG) pada Modal Mutasi dan Form Master Pegawai.
  - Penyimpanan berkas aman di `public/uploads/sk_pensiun/` dengan endpoint unduh terotentikasi `/pegawai/sk-pensiun/(:segment)`.
  - Tombol aksi *"Tetapkan Pensiun & SK"* langsung pada tabel Early Warning BUP (`/mutasi`).
- **Proteksi Penguncian Penggajian (Salary Lockout)**:
  - Pegawai berstatus `Pensiun/BUP` otomatis disaring dan dikecualikan dari pemilihan pegawai saat pembuatan daftar gaji.
  - Validasi ketat sisi server (`store()`) pada Gaji Bulanan, Gaji Ke-13, THR, dan Gaji Susulan secara otomatis menolak pembuatan daftar gaji jika terdapat pegawai berstatus pensiun.

### 12. 🏛️ Pengelolaan Logo Resmi Pemprov Kalsel & Kop Laporan Dinamis
- **Integrasi Aset Lambang Daerah Resmi**:
  - Menyediakan berkas resmi logo Pemerintah Provinsi Kalimantan Selatan: `public/assets/img/logo-kalsel.svg` (vektor tajam) dan `public/assets/img/logo-kalsel.png` (resolusi tinggi transparansi RGBA).
- **Pengaturan Tingkat Global & SKPD**:
  - **Global**: Pengaturan logo di `/settings` (`system_settings.app_logo`) dengan pratinjau interaktif real-time dan tombol pemulihan ke logo standar default.
  - **SKPD**: Pengaturan logo khusus unit kerja di `/report-settings` (`report_settings.logo_kop`) dengan *intelligent fallback* ke logo Pemprov bila tidak diunggah.
- **Standardisasi Kop Surat Dokumen Cetak Dinas**:
  - Format standar tabel 3 sel (Logo 75px, Typography 3 baris terpusat, Spacer 75px) dengan garis ganda resmi (`border-bottom: 3px double #000;`).
  - Diterapkan pada 12 dokumen cetak: Daftar Pembayaran Gaji, Rekapitulasi (Kulit Gaji), Kwitansi, SPTJM, Slip Gaji, Daftar & Rekap THR, Daftar & Rekap Gaji-13, Rekon IWP BPJS Kesehatan, Kertas Kerja Perencanaan Anggaran DPA SKPD & PPKD, serta SKP Portal Pegawai.
- **Branding Antarmuka**:
  - Lambang Pemprov Kalsel menghiasi Sidebar Navigasi dan Halaman Login (Desktop Brand Panel & Mobile Card).

### 13. 📋 Lembar Kendali & Ceklist Kelengkapan Berkas Usulan Pembayaran Gaji
- **Standar Format Ceklist Verifikasi SPJ Pembayaran**:
  - Dokumen cetak 1 halaman presisi terkalibrasi khusus ukuran **A4 Portrait** dengan Kop Surat Resmi Pemprov Kalsel / SKPD.
  - Kartu identitas pengajuan lengkap: SKPD, Program, Kegiatan, Sub-Kegiatan, Akun Belanja (BAS 5.1.02), Tanggal Bayar, Jumlah Jiwa, Nilai Bruto, Total Potongan, Netto Pembayaran, dan serapan Pagu Anggaran RKA (Budget Guard).
  - **15 Butir Uji Kelengkapan**: Dibagi menjadi 5 kelompok verifikasi (Dokumen Utama SPJ, Penyaluran Rekening Bank Kalsel & CMS Payroll, Kepatuhan BPJS Kesehatan & PPh 21 TER, Keabsahan Data Pegawai & Pengendalian Pensiun BUP/Mutasi, serta Ketersediaan Pagu Kas DPA).
  - Checkbox interaktif di browser, tombol cepat *"Centang Semua"*, kotak kesimpulan verifikasi (*Lengkap / Dikembalikan*), dan pengesahan bertingkat 3 pihak (Pembuat Daftar, PPK-SKPD, dan Bendahara Pengeluaran).
  - Terintegrasi langsung pada modul Gaji Bulanan, THR Keagamaan, dan Gaji Ke-13.

### 14. 🛡️ Pengawasan Khusus Rekening Bank Kalsel & Modul Mandiri Pegawai (Skema 3 Hibrida / Cerdas)
- **Modul Mandiri Aktivasi Rekening & Kontak (`/aktivasi-rekening`)**:
  - Pegawai dapat melakukan aktivasi dan pembaruan nomor rekening Bank Kalsel serta nomor WhatsApp secara mandiri melalui verifikasi 3 variabel resmi: **NIP PPPK-PW**, **NIK KTP 16 Digit**, dan **Unit Kerja (SKPD)** dengan proteksi anti-brute force.
  - **Kondisi A (Aktivasi Perdana / Rekening Kosong)**: Data divalidasi dan **langsung aktif otomatis di master `pegawai_pw`**, dicatat di audit log, serta dikonfirmasi via WhatsApp Gateway.
  - **Kondisi B (Perubahan / Ganti Rekening)**: Data **tidak langsung mengubah master** demi keamanan dana APBD, melainkan ditampung sementara (*staged*) di antrean `bank_account_submissions` berstatus `pending` untuk diverifikasi Operator SKPD/BPKAD.
- **Antrean Verifikasi Operator SKPD (`/audit-rekening`)**:
  - Tab *Antrean Pengajuan Pegawai (Skema 3)* dengan badge counter pending, modal pratinjau foto buku tabungan (JPG/PNG/PDF), serta tombol *Setujui* dan *Tolak* (dengan alasan penolakan wajib). Notifikasi WhatsApp otomatis terkirim pada setiap keputusan verifikasi.
- **Tabel Log Khusus Mutasi Rekening (`bank_account_logs`)**:
  - Rekam jejak lengkap per pegawai saat nomor rekening diubah: nomor rekening lama vs baru, nama pemilik rekening lama vs baru, nama bank lama vs baru, alasan perubahan, operator pengubah, IP address, dan stempel waktu WITA.
  - Berkas fisik scan/foto Buku Tabungan Bank Kalsel tersimpan aman di `public/uploads/buku_tabungan/`.
- **Deteksi Anomali Rekening Ganda (*Anti-Fraud Alert*)**:
  - Deteksi otomatis jika sebuah nomor rekening digunakan bersama oleh lebih dari satu pegawai aktif untuk mencegah rekening fiktif atau salah sasaran transfer.

### 15. 📱 Pelayanan Pegawai — Notifikasi WhatsApp Gateway (SP2D Cair)
- **Integrasi Multi-Provider Gateway**:
  - Mendukung provider Fonnte, Wablas, dan Generic REST API dengan normalisasi format nomor HP internasional Indonesia (`628...`).
  - Dilengkapi *Mode Simulasi Sandbox* otomatis jika token API belum diisi admin.
- **Broadcast Otomatis & Manual**:
  - Otomatis terkirim ke seluruh pegawai dalam daftar pembayaran saat status pencairan disahkan menjadi `SP2D Cair` oleh Admin BPKAD.
  - Tombol pengiriman ulang manual (*Broadcast WhatsApp*) di halaman Rincian Pembayaran Gaji, THR, dan Gaji-13.
- **Template Pesan Dinamis**:
  - Mendukung placeholder variabel: `{nama}`, `{nip}`, `{bulan}`, `{tahun}`, `{nominal}`, `{no_rekening}`, `{nama_skpd}`, `{no_sp2d}`, `{tgl_sp2d}`, dan `{link_slip}`.
- **Log Riwayat Pengiriman & Uji Coba**:
  - Riwayat pengiriman tercatat di `wa_notification_logs` dan formulir pengujian koneksi (*Test WhatsApp*) di menu `/settings`.

### 16. 📈 Executive BI Dashboard Monitoring Realisasi Belanja Pegawai
- **Pusat Analitik Serapan APBD (`/executive-dashboard`)**:
  - Indikator Kinerja Utama (KPI): Pagu Belanja Pegawai, Realisasi SP2D Cair, Sisa Pagu, Persentase Serapan, Jumlah Pegawai Aktif, dan Rata-rata Take Home Pay (Netto).
  - Grafik tren pengeluaran bulanan 12 bulan anggaran (Januari s/d Desember) membandingkan realisasi Gaji Rutin, THR, dan Gaji-13.
- **Analisis Klaster Sektor Strategis**:
  - Klaster Pendidikan & Kebudayaan, Klaster Kesehatan & Rumah Sakit, serta Klaster Teknis, Operasional & Administrasi Daerah.
- **Leaderboard Kepatuhan Pengajuan SKPD**:
  - Peringkat serapan anggaran, jumlah pegawai, dan status tahapan pengajuan dokumen SKPD (*SP2D Cair, Verifikasi SKPD, Draft, Belum Mengajukan*).
- **Cetak Ringkasan Eksekutif Resmi A4 Landscape (`/executive-dashboard/print`)**:
  - Format cetak 1 halaman A4 Landscape resmi lengkap dengan Kop Surat Pemprov Kalsel, tabel indikator makro, tabel bulanan, dan kolom tanda tangan pengesahan pimpinan.

### 17. 👥 Dashboard & Laporan Analitik Kepegawaian (SDM PPPK-PW)
- **Pusat Analisis Data Demografi Terpadu (`/pegawai/laporan`)**:
  - Kartu Indikator Makro: Total Pegawai Aktif (6.322 orang), status Pensiun/BUP, dan Nonaktif.
  - Komposisi Rasio Gender: Visual bar interaktif persentase Laki-laki vs Perempuan.
  - Kepatuhan Integritas Administrasi: Persentase kelengkapan Nomor Rekening Bank Kalsel, NPWP, BPJS Kesehatan/Ketenagakerjaan, dan No WhatsApp.
  - Beban Finansial Belanja Pegawai Bulanan: Total Gaji Pokok (Rp 20,69 Miliar / bln), Take Home Pay Bersih, dan rata-rata per pegawai.
- **Distribusi Jenjang Pendidikan & Sebaran Usia**:
  - Visualisasi kualifikasi akademik: S1/D4, D3, SMA/SMK, SMP, SD, dan S2.
  - Sebaran kelompok usia: `< 30 Thn (Muda)`, `30-39 Thn (Produktif Awal)`, `40-49 Thn (Produktif Madya)`, `50-57 Thn (Senior)`, dan `>= 58 Thn (Pra-Pensiun / BUP)`.
- **Leaderboard Top 10 SKPD & Rekapitulasi Lengkap 110+ SKPD**:
  - Peringkat 10 unit kerja dengan alokasi tenaga pendukung terbesar di Pemprov Kalsel.
  - Tabel matriks demografi seluruh SKPD (total pegawai, gender, pendidikan, rekening, NPWP, BPJS, gapok, dan estimasi netto) dengan fitur pencarian real-time instan.
- **Cetak Profil Dokumen A4 Landscape (`/pegawai/laporan/print`)**:
  - Format cetak dokumen eksekutif A4 Landscape resmi lengkap dengan Kop Surat Pemprov Kalsel dan pengesahan pejabat kepegawaian BKD.
- **Ekspor Lembar Kerja Excel (`/pegawai/laporan/export-excel`)**:
  - Ekspor seluruh data demografi makro, pendidikan, usia, dan tabel SKPD ke format spreadsheet `.xls`.

### 18. ⚡ Akselerasi Database (23 Indeks Strategis) & Paginasi Berkinerja Tinggi
- **23 Indeks Database Terpasang**:
  - Penambahan indeks strategis pada tabel utama: `pegawai_pw` (`idskpd`, `status_aktif`, `nik`, `no_rekening`, `tgl_lahir`), `tb_payment`/`thr`/`gaji13` (`workflow_status`), `sub_kegiatan` (`id_giat`, `kode_sub_giat`), `rka_settings`, `pptk_settings`, `skpd`, dan `bank_account_submissions`.
  - Mengeliminasi *full-table scan* pada pencarian dan operasi JOIN data 6.322 pegawai aktif se-Kalsel.
- **Paginasi Ringan Dinamis (*Lightweight Pagination*)**:
  - Paginasi modular pada Master Pegawai (`/pegawai`), Daftar Gaji (`/payment`), dan Audit Rekening (`/audit-rekening`) dengan opsi pemilih jumlah data per halaman (15, 25, 50, 100).
  - Optimasi pemilihan kolom SELECT pada model database untuk menghemat alokasi memori PHP.
  - Penanganan kasus hasil pencarian nihil (*zero-result search*) secara aman dan *graceful* tanpa galat PHP.

### 19. 🔒 Penguatan Keamanan Siber Standar OWASP
- **CSRF Protection Global (`Config\Filters.php`)**: Seluruh request POST wajib menyertakan token CSRF dengan masa kedaluwarsa otomatis dan pengalihan ramah pengguna.
- **Header Keamanan HTTP Standar OWASP (`SecureHeaders`)**:
  - `X-Frame-Options: SAMEORIGIN` (Mencegah eksploitasi Clickjacking).
  - `X-Content-Type-Options: nosniff` (Mencegah eksploitasi MIME-type sniffing).
  - `X-Download-Options: noopen`.
  - `X-Permitted-Cross-Domain-Policies: none`.
  - `Referrer-Policy: same-origin`.
- **Proteksi Sanitasi Input (`InvalidChars`)**: Memblokir serangan injeksi karakter low-byte dan null byte pada seluruh parameter request.
- **Isolasi Hash Password Pengguna**: Query daftar akun mengecualikan kolom `password` dari result set antarmuka untuk mencegah potensi kebocoran hash kredensial.

---

## 🛠️ Kebutuhan Sistem

- **Sistem Operasi**: Linux / macOS / Windows
- **Web Server**: Apache 2.4+ / Nginx (dengan modul `mod_rewrite` aktif)
- **PHP**: Versi **8.2.x** atau **8.3.x**
- **Ekstensi PHP Wajib**:
  - `ext-intl`
  - `ext-mbstring`
  - `ext-mysqli` / `ext-pdo_mysql`
  - `ext-json`
  - `ext-curl`
  - `ext-gd` (untuk pengolahan gambar / avatar)
  - `ext-zip` (untuk baca-tulis file Excel Phpoffice/PhpSpreadsheet)
- **Database**: **MySQL 8.0+** atau **MariaDB 10.5+**

---

## 📥 Panduan Instalasi Cepat

### 1. Klon Repositori
```bash
git clone https://github.com/rullyperdhana/pwpayroll.git
cd pwpayroll
```

### 2. Pasang Dependensi Composer
```bash
composer install --no-dev --optimize-autoloader
```

### 3. Konfigurasi Lingkungan (`.env`)
Salin file konfigurasi contoh `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` dan sesuaikan parameter berikut:
```ini
CI_ENVIRONMENT = production

# URL Aplikasi
app.baseURL = 'http://localhost:8080/'

# Kunci Enkripsi HMAC (ganti dengan string acak 32 karakter)
encryption.key = 'ganti_dengan_kunci_acak_rahasia_anda_disini'

# Konfigurasi Database MySQL
database.default.hostname = localhost
database.default.database = pwpayroll
database.default.username = root
database.default.password = password_database_anda
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 4. Impor Struktur & Master Database
Buat database baru di MySQL (misal `pwpayroll`), lalu impor file `database_schema.sql`:
```bash
mysql -u root -p pwpayroll < database_schema.sql
```
*File `database_schema.sql` sudah mencakup seluruh struktur tabel, master SKPD Kalimantan Selatan, master kegiatan & sub-kegiatan APBD, pengaturan sistem default, 64 matriks hak akses RBAC, dan 1 akun administrator utama.*

### 5. Atur Izin Direktori Writable
Pastikan direktori temporary dan upload memiliki izin tulis:
```bash
chmod -R 775 writable public/uploads
```

### 6. Jalankan Server Pengembangan
Jalankan menggunakan CodeIgniter Spark CLI:
```bash
php spark serve --port 8080
```
Buka browser dan arahkan ke: `http://localhost:8080`

---

## 🔑 Kredensial Administrator Default

Setelah mengimpor `database_schema.sql`, gunakan kredensial bawaan berikut untuk masuk ke aplikasi:

| Parameter | Nilai Default |
| :--- | :--- |
| **URL Login** | `/login` |
| **Username** | `admin` |
| **Password** | `admin123` |
| **Peran (Role)** | `superadmin` |
| **Tahun Anggaran** | `2027` |

> [!CAUTION]
> **Penting untuk Keamanan**: Segera masuk ke menu **Pengaturan Pengguna** (`/users`) dan ubah nama pengguna serta kata sandi default administrator sesaat setelah instalasi berhasil dilakukan di lingkungan produksi!

---

## 📁 Struktur Direktori Proyek

```text
pwpayroll/
├── app/
│   ├── Config/              # Konfigurasi CI4 (Routes, App, Database, dll.)
│   ├── Controllers/         # Controller MVC (Auth, Pegawai, Payment, Users, dll.)
│   ├── Helpers/             # Helper fungsi penggajian & izin (payroll_helper.php)
│   ├── Libraries/           # Core library: PermissionManager, QR Generator, dll.
│   ├── Models/              # Model data entitas database
│   └── Views/               # Template tampilan Blade-like (Layout, Modul UI)
├── public/                  # Document Root Web Server
│   ├── assets/              # Berkas statis CSS, JS, Gambar, Vendor Icons
│   ├── uploads/             # Direktori penyimpanan berkas dinamis
│   ├── index.php            # Entry point aplikasi
│   └── .htaccess            # Pengaturan rewrite Apache
├── writable/                # Cache, Session, Logs, Debugbar (Tidak dipublikasikan)
├── database_schema.sql      # Template skema & data master bersih (Siap pakai)
├── MANUAL_BOOK_PROBIS.md    # Buku manual proses bisnis (PROBIS) & SOP resmi
├── CHANGELOG.md             # Catatan rilis & riwayat versi aplikasi
├── .env.example             # Contoh template konfigurasi environment
├── .gitignore               # Konfigurasi proteksi berkas rahasia
├── composer.json            # Daftar pustaka PHP dependensi
└── README.md                # Dokumentasi teknis proyek
```

---

## 🏷️ Standar Versi & Riwayat Perubahan (Changelog)

Aplikasi ini menerapkan standar resmi **[Semantic Versioning 2.0.0](https://semver.org/lang/id/)** (`vMAJOR.MINOR.PATCH`) untuk memudahkan pemeliharaan dan pelacakan riwayat perbaikan:

| Tipe Versi | Format | Contoh | Kapan Digunakan |
| :--- | :--- | :--- | :--- |
| **MAJOR** | `vX.0.0` | `v3.0.0` | Perubahan arsitektur besar / pembaharuan regulasi APBD yang tidak kompatibel ke belakang |
| **MINOR** | `v0.X.0` | `v2.2.0` | Penambahan modul baru, fitur baru, atau peningkatan fungsional yang kompatibel |
| **PATCH** | `v0.0.X` | `v2.1.1` | Perbaikan bug (*bug fixes*), penambalan keamanan, pemeliharaan kode, atau penyempurnaan UI |

- **Konfigurasi Versi Terpusat**: Versi didefinisikan pada konstanta `APP_VERSION` dan `APP_BUILD_DATE` di [`app/Config/Constants.php`](file:///Users/rullyperdhana/Documents/pwpayroll/app/Config/Constants.php), serta dapat dipanggil di seluruh view/controller via helper `app_version()`.
- **Visibilitas Antarmuka**: Nomor versi tampil konsisten pada Sidebar, Halaman Login, Halaman Pengaturan Sistem, dan Portal Mandiri Pegawai.
- **Riwayat Perubahan**: Seluruh log perubahan terdokumentasi lengkap di berkas [**`CHANGELOG.md`**](CHANGELOG.md) dan dapat diakses langsung dari tombol modal **Catatan Versi** di menu `/settings`.

---

## 🔒 Kebijakan Keamanan & Privasi Data

Repositori publik ini mematuhi standar perlindungan data pribadi (**PDP**):
- Seluruh data pribadi pegawai, NIP, nomor rekening perbankan, dan besaran gaji riil **TIDAK disertakan** dalam berkas repositori ini.
- Berkas `database_schema.sql` hanya berisi definisi struktur tabel dan data nomenklatur instansi resmi/publik.
- Berkas kredensial, kunci API lokal, dan berkas dump database riil telah dikecualikan secara permanen melalui `.gitignore`.

---

## 👥 Pengembang & Lisensi

- **Pengembang**: Tim Pengembang Sistem Penggajian Pemprov Kalimantan Selatan
- **Lisensi**: Proyek ini dilisensikan di bawah lisensi [MIT License](LICENSE).
