# BUKU MANUAL PROSES BISNIS (PROBIS) & STANDAR OPERASIONAL PROSEDUR (SOP)
## SISTEM PENGGAJIAN TERINTEGRASI PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA PARUH WAKTU (PW-PAYROLL)
### PEMERINTAH PROVINSI KALIMANTAN SELATAN — TAHUN ANGGARAN 2027

---

<p align="center">
  <img src="public/assets/img/logo-kalsel.png" alt="Logo Pemprov Kalsel" width="110" /><br>
  <strong>PEMERINTAH PROVINSI KALIMANTAN SELATAN</strong><br>
  <strong>BADAN PENGELOLA KEUANGAN DAN ASET DAERAH (BPKAD)</strong><br>
  <strong>BADAN KEPEGAWAIAN DAERAH (BKD)</strong><br>
  <em>Kompleks Perkantoran Pemerintah Provinsi Kalimantan Selatan, Jl. Dharma Praja No. 1, Banjarbaru</em>
</p>

---

## 📑 DAFTAR ISI

1. [Bab I: Pendahuluan & Gambaran Umum Sistem](#bab-i-pendahuluan--gambaran-umum-sistem)
   - [1.1 Latar Belakang & Urgensi](#11-latar-belakang--urgensi)
   - [1.2 Dasar Hukum & Regulasi Penggajian PPPK-PW](#12-dasar-hukum--regulasi-penggajian-pppk-pw)
   - [1.3 Maksud, Tujuan, dan Ruang Lingkup](#13-maksud-tujuan-dan-ruang-lingkup)
   - [1.4 Arsitektur Ekosistem & Integrasi Antar-Lembaga](#14-arsitektur-ekosistem--integrasi-antar-lembaga)
   - [1.5 Matriks Hak Akses & Tanggung Jawab Aktor (RACI Matrix)](#15-matriks-hak-akses--tanggung-jawab-aktor-raci-matrix)
2. [Bab II: Standar Tata Kelola Penganggaran APBD (Dual Budgeting)](#bab-ii-standar-tata-kelola-penganggaran-apbd-dual-budgeting)
   - [2.1 Konsep Dual Budgeting: DPA SKPD vs DPA PPKD](#21-konsep-dual-budgeting-dpa-skpd-vs-dpa-ppkd)
   - [2.2 Alokasi Belanja Gaji Pokok pada 110 SKPD & Unit Kerja](#22-alokasi-belanja-gaji-pokok-pada-110-skpd--unit-kerja)
   - [2.3 Sentralisasi Premi Jaminan Sosial pada DPA PPKD BPKAD](#23-sentralisasi-premi-jaminan-sosial-pada-dpa-ppkd-bpkad)
   - [2.4 Mekanisme Penguncian Anggaran (Budget Guard APBD)](#24-mekanisme-penguncian-anggaran-budget-guard-apbd)
   - [2.5 Rekonsiliasi Iuran Wajib Pegawai (Rekon IWP) BPJS Kesehatan](#25-rekonsiliasi-iuran-wajib-pegawai-rekon-iwp-bpjs-kesehatan)
3. [Bab III: Pengelolaan Data Induk Pegawai & Integritas Rekening (Anti-Fraud)](#bab-iii-pengelolaan-data-induk-pegawai--integritas-rekening-anti-fraud)
   - [3.1 Standar Perekaman & Pemutakhiran Data Pegawai](#31-standar-perekaman--pemutakhiran-data-pegawai)
   - [3.2 Prosedur Impor Massal Excel (.xlsx) dengan Fitur Sinkronisasi NIP](#32-prosedur-impor-massal-excel-xlsx-dengan-fitur-sinkronisasi-nip)
   - [3.3 Tata Kelola Mutasi Pegawai Antar-SKPD](#33-tata-kelola-mutasi-pegawai-antar-skpd)
   - [3.4 Pengendalian Batas Usia Pensiun (BUP 58 & 60 Tahun) & SK Pensiun](#34-pengendalian-batas-usia-pensiun-bup-58--60-tahun--sk-pensiun)
   - [3.5 Kebijakan Penguncian Gaji Otomatis (Salary Lockout)](#35-kebijakan-penguncian-gaji-otomatis-salary-lockout)
   - [3.6 Audit Trail Mutasi Rekening Bank Kalsel & Deteksi Rekening Ganda](#36-audit-trail-mutasi-rekening-bank-kalsel--deteksi-rekening-ganda)
4. [Bab IV: Standar Operasional Prosedur (SOP) Siklus Penggajian](#bab-iv-standar-operasional-prosedur-sop-siklus-penggajian)
   - [4.1 Alur Kerja Penggajian End-to-End](#41-alur-kerja-penggajian-end-to-end)
   - [4.2 SOP Pengajuan Gaji Rutin Bulanan](#42-sop-pengajuan-gaji-rutin-bulanan)
   - [4.3 SOP Pengajuan Tunjangan Hari Raya (THR Keagamaan)](#43-sop-pengajuan-tunjangan-hari-raya-thr-keagamaan)
   - [4.4 SOP Pengajuan Gaji Ke-13 (Bantuan Pendidikan)](#44-sop-pengajuan-gaji-ke-13-bantuan-pendidikan)
   - [4.5 SOP Pengajuan Gaji Susulan / Rapel Kekurangan Gaji](#45-sop-pengajuan-gaji-susulan--rapel-kekurangan-gaji)
   - [4.6 Formulasi Pajak PPh 21 TER (PP 58/2023) & Pemotongan BPJS](#46-formulasi-pajak-pph-21-ter-pp-582023--pemotongan-bpjs)
5. [Bab V: Penjaminan Mutu Berkas & Ceklist Kelengkapan SPJ](#bab-v-penjaminan-mutu-berkas--ceklist-kelengkapan-spj)
   - [5.1 Standar Format Lembar Kendali & Ceklist Usulan Gaji](#51-standar-format-lembar-kendali--ceklist-usulan-gaji)
   - [5.2 15 Butir Uji Kepatuhan Kelengkapan Berkas Administrasi](#52-15-butir-uji-kepatuhan-kelengkapan-berkas-administrasi)
   - [5.3 Standardisasi Dokumen SPJ Cetak (Daftar, Rekapitulasi, Kwitansi, SPTJM)](#53-standardisasi-dokumen-spj-cetak-daftar-rekapitulasi-kwitansi-sptjm)
   - [5.4 Tata Kelola Kop Surat Resmi Pemprov Kalsel & SKPD](#54-tata-kelola-kop-surat-resmi-pemprov-kalsel--skpd)
6. [Bab VI: Verifikasi BPKAD, Penerbitan SP2D & Notifikasi WhatsApp Gateway](#bab-vi-verifikasi-bpkad-penerbitan-sp2d--notifikasi-whatsapp-gateway)
   - [6.1 Prosedur Verifikasi Perbendaharaan oleh Kuasa BUD (BPKAD)](#61-prosedur-verifikasi-perbendaharaan-oleh-kuasa-bud-bpkad)
   - [6.2 Alur Perubahan Siklus Status Dokumen](#62-alur-perubahan-siklus-status-dokumen)
   - [6.3 Otomasi Penyiaran Notifikasi WhatsApp Gateway (SP2D Cair)](#63-otomasi-penyiaran-notifikasi-whatsapp-gateway-sp2d-cair)
   - [6.4 Pengelolaan Template Pesan & Pemantauan Log Transmisi](#64-pengelolaan-template-pesan--pemantauan-log-transmisi)
7. [Bab VII: Penyaluran Gaji Perbankan (CMS Corporate Bank Kalsel)](#bab-vii-penyaluran-gaji-perbankan-cms-corporate-bank-kalsel)
   - [7.1 Format Berkas Ekspor Payroll CMS Bank Kalsel](#71-format-berkas-ekspor-payroll-cms-bank-kalsel)
   - [7.2 Prosedur Upload & Approval Batch Transfer Bank Kalsel](#72-prosedur-upload--approval-batch-transfer-bank-kalsel)
   - [7.3 Penanganan Tolakan Transfer / Retur Rekening](#73-penanganan-tolakan-transfer--retur-rekening)
8. [Bab VIII: Portal Layanan Mandiri Pegawai (Self-Service Portal)](#bab-viii-portal-layanan-mandiri-pegawai-self-service-portal)
   - [8.1 Prosedur Akses Mandiri Pegawai (NIP & NIK)](#81-prosedur-akses-mandiri-pegawai-nip--nik)
   - [8.2 Pengunduhan Slip Gaji Digital Mandiri](#82-pengunduhan-slip-gaji-digital-mandiri)
   - [8.3 Mekanisme Keamanan Anti-Pemalsuan (QR Code HMAC-SHA256)](#83-mekanisme-keamanan-anti-pemalsuan-qr-code-hmac-sha256)
   - [8.4 Pencetakan Sasaran Kinerja Pegawai (SKP) Paruh Waktu](#84-pencetakan-sasaran-kinerja-pegawai-skp-paruh-waktu)
9. [Bab IX: Pengawasan Eksekutif, Analitika SDM & Audit Trail](#bab-ix-pengawasan-eksekutif-analitika-sdm--audit-trail)
   - [9.1 Executive Business Intelligence (BI) Dashboard APBD](#91-executive-business-intelligence-bi-dashboard-apbd)
   - [9.2 Dashboard Profil Demografi & Laporan Analitik SDM](#92-dashboard-profil-demografi--laporan-analitik-sdm)
   - [9.3 Rekapitulasi Laporan Cetak A4 Landscape & Ekspor Excel](#93-rekapitulasi-laporan-cetak-a4-landscape--ekspor-excel)
   - [9.4 Audit Trail & Rekam Jejak Forensik Sistem](#94-audit-trail--rekam-jejak-forensik-sistem)
10. [Bab X: Manajemen Risiko, Troubleshooting & FAQ](#bab-x-manajemen-risiko-troubleshooting--faq)
    - [10.1 Matriks Analisis Risiko & Strategi Mitigasi](#101-matriks-analisis-risiko--strategi-mitigasi)
    - [10.2 Panduan Solusi Cepat (Troubleshooting)](#102-panduan-solusi-cepat-troubleshooting)
    - [10.3 Pertanyaan yang Sering Diajukan (FAQ)](#103-pertanyaan-yang-sering-diajukan-faq)
11. [Lampiran-Lampiran Resmi](#lampiran-lampiran-resmi)

---

## BAB I: PENDAHULUAN & GAMBARAN UMUM SISTEM

### 1.1 Latar Belakang & Urgensi
Pemerintah Provinsi Kalimantan Selatan menaungi **6.322 Pegawai Pemerintah dengan Perjanjian Kerja Paruh Waktu (PPPK-PW)** yang tersebar pada **110 Satuan Kerja Perangkat Daerah (SKPD)**, Unit Pelaksana Teknis Daerah (UPTD), Rumah Sakit Umum Daerah (RSUD), Cabang Dinas, Balai, dan UPPD Samsat. 

Pengelolaan penggajian bagi PPPK-PW memiliki kompleksitas tata kelola tersendiri yang berbeda dengan ASN PNS/PPPK Penuh Waktu:
1. **Regulasi Anggaran APBD**: Pemisahan pembebanan belanja antara Gaji Pokok pada masing-masing DPA SKPD dengan Iuran Jaminan Sosial (BPJS Kesehatan & Ketenagakerjaan) yang dipusatkan pada DPA PPKD BPKAD.
2. **Kepatuhan Fiskal & Pajak**: Penerapan skema **Tarif Efektif Rata-Rata (TER) PPh Pasal 21** sesuai **Peraturan Pemerintah Nomor 58 Tahun 2023** dan **PMK Nomor 168 Tahun 2023**.
3. **Integritas Penyaluran Perbankan**: Wajib disalurkan melalui rekening tabungan **PT Bank Pembangunan Daerah Kalimantan Selatan (Bank Kalsel)** secara non-tunai melalui platform Corporate Internet Banking (CMS).
4. **Pencegahan Anomali & Fraud**: Risiko pembayaran fiktif, klaim ganda (*double-claim*) antar sub-kegiatan, penggunaan nomor rekening bank bersama/ganda, dan pembayaran bagi aparatur yang telah memasuki Batas Usia Pensiun (BUP).

Aplikasi **PW-PAYROLL** dihadirkan sebagai instrumen digital terpadu untuk memastikan seluruh siklus penganggaran, perhitungan, verifikasi, pencairan SP2D, hingga pelaporan berjalan secara **akuntabel, transparan, tepat jumlah, tepat waktu, dan bebas manipulasi**.

### 1.2 Dasar Hukum & Regulasi Penggajian PPPK-PW
1. **Undang-Undang Nomor 20 Tahun 2023** tentang Aparatur Sipil Negara.
2. **Undang-Undang Nomor 1 Tahun 2004** tentang Perbendaharaan Negara.
3. **Peraturan Pemerintah Nomor 49 Tahun 2018** tentang Manajemen Pegawai Pemerintah dengan Perjanjian Kerja.
4. **Peraturan Pemerintah Nomor 12 Tahun 2019** tentang Pengelolaan Keuangan Daerah.
5. **Peraturan Pemerintah Nomor 58 Tahun 2023** tentang Tarif Pemotongan Pajak Penghasilan Pasal 21 atas Penghasilan Sehubungan dengan Pekerjaan, Jasa, atau Kegiatan Wajib Pajak Orang Pribadi.
6. **Peraturan Menteri Keuangan Nomor 168 Tahun 2023** tentang Petunjuk Pelaksanaan Pemotongan Pajak atas Penghasilan Sehubungan dengan Pekerjaan, Jasa, atau Kegiatan Orang Pribadi.
7. **Peraturan Menteri Dalam Negeri Nomor 77 Tahun 2020** tentang Pedoman Teknis Pengelolaan Keuangan Daerah.
8. **Peraturan Gubernur Kalimantan Selatan** tentang Penjabaran Anggaran Pendapatan dan Belanja Daerah (APBD) Provinsi Kalimantan Selatan Tahun Anggaran Bersangkutan.

### 1.3 Maksud, Tujuan, dan Ruang Lingkup
- **Maksud**: Menyediakan pedoman baku proses bisnis bagi seluruh pihak yang terlibat dalam penatausahaan belanja honorarium/gaji PPPK Paruh Waktu di lingkungan Pemerintah Provinsi Kalimantan Selatan.
- **Tujuan**:
  - Menyeragamkan tata cara penyusunan, verifikasi, dan pertanggungjawaban daftar gaji PPPK-PW.
  - Memitigasi potensi kelebihan bayar, salah transfer, pemalsuan slip gaji, dan kebocoran anggaran kas daerah.
  - Mempercepat proses penerbitan SP2D dan penyaluran gaji ke rekening aparatur.
  - Memberikan kepastian transparansi bagi pegawai melalui notifikasi instan WhatsApp dan portal slip gaji digital.
- **Ruang Lingkup**: Meliputi perencanaan anggaran DPA SKPD/PPKD, pengelolaan master pegawai, verifikasi berkas usulan pembayaran, pengesahan SP2D BPKAD, transfer CMS Bank Kalsel, rekonsiliasi BPJS, hingga audit analitik eksekutif.

### 1.4 Arsitektur Ekosistem & Integrasi Antar-Lembaga

```mermaid
flowchart TD
    subgraph PERENCANAAN["1. SIKLUS PERENCANAAN APBD"]
        SIPD["SIPD-RI / DPA APBD Kalsel"] --> DPA_SKPD["DPA SKPD: Belanja Gaji Pokok (110 Unit)"]
        SIPD --> DPA_PPKD["DPA PPKD: Iuran Jaminan Sosial Pemda (BPKAD)"]
    end

    subgraph INVENTARIS["2. INTEGRITAS DATA & PEGAWAI"]
        BKD["BKD Kalsel (Master SK PPPK-PW)"] --> PEGAWAI["Master Pegawai PW-PAYROLL (6.322 Jiwa)"]
        BANK_DATA["Buku Tabungan Fisik"] --> AUDIT_REK["Audit Trail Rekening & Anti-Fraud"]
        AUDIT_REK --> PEGAWAI
    end

    subgraph PENATAUSAHAAN["3. PENATAUSAHAAN & VERIFIKASI"]
        DPA_SKPD --> RKA_GUARD["Budget Guard (Validasi Pagu APBD)"]
        PEGAWAI --> RKA_GUARD
        RKA_GUARD --> FORM_GAJI["Penyusunan Usulan Gaji / THR / Gaji-13"]
        FORM_GAJI --> CEKLIST["Lembar Kendali 15 Butir Ceklist Berkas SPJ"]
        CEKLIST --> PENGAJUAN["Pengajuan Resmi ke BPKAD"]
    end

    subgraph PENCAIRAN["4. VERIFIKASI BPKAD & REALISASI"]
        PENGAJUAN --> BPKAD_VERIF["Verifikasi Kuasa BUD (BPKAD)"]
        BPKAD_VERIF --> SP2D["Penerbitan SP2D Cair"]
        SP2D --> CMS["Format Transfer Batch CMS Bank Kalsel"]
        CMS --> BANK_KALSEL["Server CMS Bank Kalsel (Penyaluran Real)"]
        SP2D --> WA["WhatsApp Gateway Broadcast"]
        WA --> HP_PEGAWAI["Ponsel Pegawai (Notifikasi SP2D Cair)"]
    end

    subgraph PELAYANAN["5. LAYANAN MANDIRI & AUDIT"]
        SP2D --> PORTAL["Portal Mandiri Pegawai (NIP/NIK)"]
        PORTAL --> SLIP_QR["Slip Gaji Digital (HMAC-SHA256 QR)"]
        SP2D --> REKON["Rekon IWP BPJS Kesehatan & Ketenagakerjaan"]
        SP2D --> BI_DASHBOARD["Executive BI Dashboard APBD & Demografi SDM"]
    end
```

### 1.5 Matriks Hak Akses & Tanggung Jawab Aktor (RACI Matrix)

Sistem menerapkan **Dynamic Role-Based Access Control (RBAC)** dengan 4 peran hirarkis:
- **R (Responsible)**: Pihak yang bertanggung jawab langsung menyelesaikan proses.
- **A (Accountable)**: Pihak penanggung jawab mutlak yang mengesahkan/menyetujui hasil kerja.
- **C (Consulted)**: Pihak yang dimintai keterangan, verifikasi, atau data pendukung.
- **I (Informed)**: Pihak yang menerima informasi/laporan perkembangan proses.

| Tahapan Proses Bisnis | Superadmin | Admin BPKAD | Koordinator (Inspektorat/BKD) | Operator SKPD | Pegawai PPPK-PW |
| :--- | :---: | :---: | :---: | :---: | :---: |
| Konfigurasi Sistem, RKA & Parameter | **A / R** | C | I | I | - |
| Perekaman & Mutasi Master Pegawai | A | C | C | **R** | I |
| Perubahan Rekening & Upload Buku Tabungan | A | C | C | **R** | I |
| Deteksi Anomali Rekening Ganda | I | **A / R** | **A / R** | C | - |
| Penyusunan Usulan Gaji, THR, & Gaji-13 | - | I | I | **A / R** | - |
| Pengisian Lembar Kendali & Ceklist SPJ | - | C | I | **A / R** | - |
| Verifikasi Berkas Pengajuan SKPD | - | **A / R** | C | I | - |
| Pengesahan Status SP2D Cair | - | **A / R** | I | I | I |
| Ekspor & Upload CMS Bank Kalsel | - | **A / R** | I | I | - |
| Broadcast WhatsApp Gateway SP2D | A | **R** | I | I | **I** |
| Akses Slip Gaji Digital Mandiri | - | - | - | - | **A / R** |
| Monitoring Executive BI & Demografi SDM | A | **R** | **R** | I | - |
| Rekon IWP BPJS Kesehatan 1% & 4% | I | **A / R** | C | I | - |

---

## BAB II: STANDAR TATA KELOLA PENGANGGARAN APBD (DUAL BUDGETING)

### 2.1 Konsep Dual Budgeting: DPA SKPD vs DPA PPKD
Pemerintah Provinsi Kalimantan Selatan menerapkan mekanisme penganggaran **Dual Budgeting Model** untuk belanja PPPK-PW:
1. **Belanja Gaji Pokok (Honorarium)**: Dianggarkan langsung pada **Dokumen Pelaksanaan Anggaran (DPA) masing-masing SKPD** menggunakan kode rekening Akun Belanja Pegawai (Sub Rincian Objek Belanja Gaji Pokok PPPK-PW - Kode BAS `5.1.02.xx.xx.xxxx`).
2. **Belanja Premi Jaminan Sosial Pemda**: Dianggarkan terpusat (*centralized budgeting*) pada **DPA Pejabat Pengelola Keuangan Daerah (PPKD) BPKAD** untuk mempermudah konsolidasi pembayaran premi ke kas BPJS Kesehatan dan BPJS Ketenagakerjaan.

```text
┌────────────────────────────────────────────────────────────────────────┐
│                   TOTAL APBD PPPK-PW PROV. KALSEL                      │
│                          Rp 260.650.660.403                            │
└───────────────────────────────────┬────────────────────────────────────┘
                                    │
         ┌──────────────────────────┴──────────────────────────┐
         ▼                                                     ▼
┌─────────────────────────────────┐   ┌──────────────────────────────────┐
│        DPA 110 SKPD & UPTD      │   │          DPA PPKD BPKAD          │
│   Gaji Pokok 6.322 Pegawai      │   │    Premi Jaminan Sosial Pemda    │
│      Rp 248.335.135.500         │   │         Rp 12.315.524.903        │
└─────────────────────────────────┘   └─────────────────┬────────────────┘
                                                        │
                      ┌─────────────────────────────────┼────────────────────────────────┐
                      ▼                                 ▼                                ▼
         ┌─────────────────────────┐       ┌────────────────────────┐       ┌─────────────────────────┐
         │     BPJS Kes 4% Pemda   │       │     JKK 0,24% Pemda    │       │     JKM 0,72% Pemda     │
         │     Rp 9.933.405.420    │       │       Rp 595.992.325   │       │     Rp 1.786.127.158    │
         └─────────────────────────┘       └────────────────────────┘       └─────────────────────────┘
```

### 2.2 Alokasi Belanja Gaji Pokok pada 110 SKPD & Unit Kerja
Data induk penatausahaan membagi belanja pegawai ke dalam **41 SKPD Induk** dan **69 Unit Turunan (UPTD, Balai, Biro, UPPD Samsat, Cabang Dinas, dan RSUD)**.
- Total Pegawai Aktif: **6.322 Jiwa**.
- Total Pagu Belanja Pokok 1 Bulan: **Rp 20.694.594.625,00**.
- Total Pagu Belanja Pokok 12 Bulan: **Rp 248.335.135.500,00**.
- Simulasi Kebutuhan 13 Bulan (Termasuk THR): **Rp 269.029.730.125,00**.
- Simulasi Kebutuhan 14 Bulan (Termasuk THR & Gaji-13): **Rp 289.724.324.750,00**.

### 2.3 Sentralisasi Premi Jaminan Sosial pada DPA PPKD BPKAD
Pemerintah Daerah membayarkan premi jaminan sosial atas gaji PPPK-PW dengan persentase regulasi resmi:
1. **BPJS Kesehatan (Iuran Pemda 4%)**: Dihitung dari batas dasar penghasilan sesuai ketentuan BPJS Kesehatan, dengan total alokasi tahunan sebesar **Rp 9.933.405.420,00**.
2. **BPJS Ketenagakerjaan - Jaminan Kecelakaan Kerja (JKK 0,24%)**: Alokasi tahunan sebesar **Rp 595.992.325,00**.
3. **BPJS Ketenagakerjaan - Jaminan Kematian (JKM 0,72%)**: Alokasi tahunan sebesar **Rp 1.786.127.158,00**.
- **Akumulasi Beban PPKD Pemprov Kalsel**: **Rp 12.315.524.903,00**.

### 2.4 Mekanisme Penguncian Anggaran (Budget Guard APBD)
Untuk mencegah *over-spending* (realisasi melebihi pagu DPA), sistem dilengkapi modul **Budget Guard**:
- **Perekaman Pagu**: Operator mencatatkan Pagu Anggaran per Sub-Kegiatan pada menu **Pengaturan RKA** (`/rka`).
- **Validasi Sisa Pagu**:
  $$\text{Sisa Pagu} = \text{Pagu DPA} - (\text{Realisasi SP2D Cair} + \text{Nominal Usulan Baru})$$
- **Mode Kontrol**:
  - **Mode Hard Lock**: Sistem menolak secara mutlak penyimpanan usulan daftar gaji jika $\text{Sisa Pagu} < 0$. Operator harus melakukan pergeseran anggaran terlebih dahulu di SIPD.
  - **Mode Soft Warning**: Sistem menampilkan peringatan tegas bersimbol merah jika pagu menipis atau melampaui alokasi bulanan ideal ($> \frac{1}{12} \text{ Pagu Tahunan}$).

### 2.5 Rekonsiliasi Iuran Wajib Pegawai (Rekon IWP) BPJS Kesehatan
Setiap bulan, potongan IWP 1% dari gaji pegawai dan iuran Pemda 4% direkonsiliasikan melalui menu **Rekon IWP** (`/rekon-iwp`):
- Membandingkan jumlah jiwa terbayar vs data kepesertaan aktif BPJS KC Banjarmasin.
- Menghasilkan **Berita Acara Rekonsiliasi (BAR)** resmi bertandatangan Pejabat BPKAD dan Pimpinan BPJS Kesehatan.

---

## BAB III: PENGELOLAAN DATA INDUK PEGAWAI & INTEGRITAS REKENING (ANTI-FRAUD)

### 3.1 Standar Perekaman & Pemutakhiran Data Pegawai
Perekaman pegawai dilakukan pada menu **Data Pegawai** (`/pegawai`) dengan data mandatori (*mandatory fields*):
1. **Identitas Pokok**: NIP (18 Digit), NIK (16 Digit KTP valid), Nama Lengkap dengan Gelar, Tempat & Tanggal Lahir, Jenis Kelamin.
2. **Kualifikasi & Formasi**: Jenjang Ijazah Terakhir (`S-1`, `D-III`, `SMA/SMK`, dll), Nama Jurusan/Pendidikan, Jabatan Formasi Paruh Waktu, Unit Kerja / SKPD Induk, dan Sub-Unit Kerja / UPTD.
3. **Data Finansial & Administrasi**:
   - Gaji Pokok (Standar SK Gubernur).
   - Tunjangan Tambahan (jika dialokasikan).
   - Status PTKP Pajak: `TK/0`, `TK/1`, `TK/2`, `TK/3`, `K/0`, `K/1`, `K/2`, `K/3`.
   - NPWP (15 atau 16 digit format baru).
   - Nomor Kartu Peserta BPJS Kesehatan.
   - Nama Bank: Wajib **BANK KALSEL**.
   - Nomor Rekening Bank Kalsel (Aktif dan atas nama pribadi pegawai bersangkutan).
   - Nomor Handphone / WhatsApp aktif (format diawali `08...` atau `628...`).

### 3.2 Prosedur Impor Massal Excel (.xlsx) dengan Fitur Sinkronisasi NIP
Untuk pembaharuan massal awal tahun atau pergantian SKPD:
1. Unduh **Template Resmi Excel Pegawai PPPK-PW** via tombol *"Unduh Template Excel"* (`/pegawai/template`).
2. Isi kolom data tanpa mengubah format dan urutan header tabel.
3. Unggah file pada modal *"Impor Data Pegawai"*.
4. Sistem memproses secara otomatis menggunakan metode **Upsert**:
   - Jika **NIP telah ada** dalam database: Sistem melakukan pembaruan data (*Update*) tanpa menduplikasi data.
   - Jika **NIP belum ada**: Sistem menambahkan pegawai baru (*Insert*).

### 3.3 Tata Kelola Mutasi Pegawai Antar-SKPD
Bila pegawai dipindahkan dari satu SKPD ke SKPD lain:
1. Operator SKPD asal atau Koordinator membuka halaman rincian pegawai &rarr; Pilih tombol **"Mutasi SKPD"**.
2. Masukkan SKPD Tujuan, Tanggal Berlaku (TMT), Nomor Surat Keputusan (SK) Mutasi, dan Alasan Kepindahan.
3. Sistem memindahkan kepemilikan data ke SKPD tujuan, dan mencatat riwayat pemindahan pada log **Mutasi Pegawai** (`/mutasi`).
4. Gaji pegawai pada bulan berikutnya otomatis menjadi kewajiban SKPD baru.

### 3.4 Pengendalian Batas Usia Pensiun (BUP 58 & 60 Tahun) & SK Pensiun
Sistem menjalankan algoritma kalkulasi umur otomatis berbasis tanggal lahir:
- **Peringatan Dini (Early Warning)**:
  - Pegawai berusia $\ge 57$ tahun ditandai sebagai **Mendekati Pensiun (Pra-BUP)**.
  - Pegawai berusia $\ge 58$ tahun (tenaga teknis/administrasi) atau $\ge 60$ tahun (guru/fungsional tertentu) ditandai sebagai **Wajib BUP**.
- **Perekaman SK Pensiun**:
  - Operator mencatat Nomor SK Pensiun, Tanggal SK, TMT Pensiun, serta mengunggah scan berkas SK fisik (PDF/JPG/PNG).
  - Berkas tersimpan aman pada storage terenkripsi dan dapat diunduh oleh verifikator melalui `/pegawai/sk-pensiun/(:segment)`.

### 3.5 Kebijakan Penguncian Gaji Otomatis (Salary Lockout)
Untuk menjamin tidak ada uang negara yang terbayar kepada pegawai non-aktif:
- Pegawai berstatus `Pensiun/BUP`, `Meninggal Dunia`, atau `Nonaktif/Berhenti`:
  - **Otomatis Dikeluarkan (Excluded)** dari daftar checklist pemilihan pegawai saat pembuatan usulan gaji baru.
  - **Validasi Sisi Server (Backend Enforcement)**: Method `store()` pada Controller `PaymentController`, `ThrController`, dan `Gaji13Controller` melakukan validasi ganda. Pengajuan akan ditolak seketika (*Exception Block*) jika terdeteksi manipulasi request yang menyertakan ID pegawai nonaktif.

### 3.6 Modul Mandiri Rekening Bank Kalsel & Audit Trail (Skema 3: Model Hibrida / Cerdas)
Untuk memberikan kemudahan bagi pegawai PPPK-PW sekaligus menjamin keamanan dana APBD dari risiko pengalihan rekening gaji secara tidak sah, sistem menerapkan **Skema 3: Model Hibrida / Cerdas**:

```mermaid
flowchart TD
    START([Pegawai Buka /aktivasi-rekening atau Portal]) --> VERIF[1. Verifikasi Multi-Faktor: NIP + NIK 16 Digit + SKPD]
    VERIF --> CEK_STATUS{Pegawai Aktif & Cocok?}
    CEK_STATUS -- Tidak --> REJECT_AUTH[Tolak Akses & Catat Percobaan Gagal]
    CEK_STATUS -- Ya --> INPUT_DATA[2. Input No Rekening Bank Kalsel, Nama Pemilik, No WA & Foto Buku Tabungan]
    INPUT_DATA --> CEK_DUPLIKAT{Rekening Dipakai Pegawai Lain?}
    CEK_DUPLIKAT -- Ya --> REJECT_FRAUD[Peringatan Anti-Fraud: Rekening Ganda Dilarang]
    CEK_DUPLIKAT -- Tidak --> CEK_KONDISI{Kondisi Rekening Saat Ini}
    
    CEK_KONDISI -- "Kondisi A: Rekening Kosong (Aktivasi Perdana)" --> AUTO_APPROVE[3A. Langsung Aktif di Master pegawai_pw]
    AUTO_APPROVE --> LOG_PERDANA[Catat ke bank_account_logs & submissions 'approved']
    LOG_PERDANA --> WA_PERDANA[Kirim Notifikasi WhatsApp Konfirmasi Langsung Aktif]
    WA_PERDANA --> FINISH_A([Selesai - Rekening Aktif Siap Gaji])
    
    CEK_KONDISI -- "Kondisi B: Sudah Ada Rekening (Ganti Rekening)" --> STAGE_PENDING[3B. Simpan Sementara di bank_account_submissions 'pending']
    STAGE_PENDING --> WA_ALERT[Kirim WA Peringatan Tanda Terima Pengajuan ke Pegawai]
    WA_ALERT --> OPERATOR_QUEUE[4. Masuk Antrean Verifikasi Operator SKPD /audit-rekening]
    OPERATOR_QUEUE --> OPERATOR_REVIEW{Operator Periksa Fisik Buku Tabungan}
    OPERATOR_REVIEW -- Disetujui --> OP_APPROVE[Operator Klik 'Setujui': Perbarui pegawai_pw, Catat Audit Log]
    OP_APPROVE --> WA_OP_OK[Kirim WA: Rekening Baru Telah Disetujui & Aktif]
    OPERATOR_REVIEW -- Ditolak --> OP_REJECT[Operator Klik 'Tolak' + Alasan Penolakan Wajib]
    OP_REJECT --> WA_OP_NO[Kirim WA: Pengajuan Ditolak + Penjelasan Penyebab]
```

#### Aturan Bisnis & Mekanisme Pengamanan Skema 3:
1. **Verifikasi Identitas Multi-Faktor**:
   - Pegawai wajib mencocokkan 3 data kunci: **NIP 18 Digit**, **NIK e-KTP 16 Digit**, dan **Unit Kerja (SKPD)** tempat bertugas.
   - Sistem dilengkapi proteksi *anti-brute force* yang membatasi maksimal 10 kegagalan per 15 menit per alamat IP.
2. **Kondisi A — Aktivasi Rekening Perdana (Langsung Aktif)**:
   - Berlaku jika `pegawai_pw.no_rekening` berstatus `NULL` atau kosong.
   - Karena sebelumnya belum ada rekening yang bisa dirugikan, sistem memverifikasi berkas dan **langsung mengaktifkan rekening** di tabel master `pegawai_pw`.
   - Log audit dicatat di `bank_account_logs` dan `bank_account_submissions` (status `approved`).
   - Sistem secara otomatis mengirimkan pesan konfirmasi tanda terima resmi ke nomor WhatsApp pegawai.
3. **Kondisi B — Perubahan Rekening (Menunggu Verifikasi Operator)**:
   - Berlaku jika pegawai sudah memiliki nomor rekening terdaftar di sistem.
   - Demi mencegah pembajakan rekening transfer gaji oleh pihak tidak berwenang, data perubahan **TIDAK langsung merubah database master**.
   - Data ditampung sementara (*staged*) di tabel `bank_account_submissions` dengan status `pending` beserta alasan perubahan dan berkas scan buku tabungan.
   - WhatsApp Gateway langsung mengirimkan peringatan keamanan ke pegawai: *"Jika Anda tidak merasa mengajukan perubahan ini, segera hubungi Operator SKPD"*.
4. **Panel Verifikasi Operator & Admin SKPD (`/audit-rekening`)**:
   - **Tab Antrean Pengajuan Pegawai (Skema 3)**: Menampilkan badge counter jumlah pengajuan pending.
   - **Pratinjau Berkas**: Operator dapat melihat zoom foto halaman depan buku tabungan Bank Kalsel (JPG, PNG, atau PDF) untuk mencocokkan nomor rekening dan nama pemilik rekening secara visual.
   - **Tombol Setujui**: Mengesahkan rekening baru ke `pegawai_pw`, menandai status `approved`, mencatat stempel waktu dan user verifikator di `bank_account_logs`, serta mengirim notifikasi WhatsApp sukses ke pegawai.
   - **Tombol Tolak**: Menandai status `rejected` dengan kewajiban mengisi alasan penolakan, mempertahankan rekening lama pegawai agar pembayaran gaji tidak terganggu, serta mengirimkan pesan WhatsApp penjelasan kepada pegawai.
5. **Deteksi Rekening Ganda (Anti-Fraud)**:
   - Tab *Deteksi Rekening Ganda* menampilkan peringatan merah jika sebuah nomor rekening terdaftar pada $\ge 2$ pegawai aktif guna mencegah rekening fiktif atau transfer ganda.

### 3.7 Tata Kelola Koreksi NIP Pegawai Pasca-Realisasi Belanja Resmi BKN
Dalam operasional kepegawaian, terkadang terbit Surat Keputusan (SK) atau Pertimbangan Teknis (Pertek) dari BKN terkait perbaikan digit NIP (misal koreksi tanggal lahir, TMT, atau kode jenis kelamin) bagi aparatur yang **sudah memiliki realisasi belanja gaji/THR/gaji-13 masa lalu**:
1. **Otoritas Khusus Admin / Superadmin**:
   - Operator SKPD dilarang keras mengubah NIP pada form edit biasa (`/pegawai/edit/{id}`) yang berstatus *read-only*.
   - Koreksi hanya dapat dieksekusi oleh Admin BPKAD / BKD melalui menu **Koreksi NIP Pegawai** (`/pegawai/koreksi-nip`) atau tombol aksi <i class="bi bi-person-vcard"></i> di tabel data pegawai.
2. **Integritas Relasional Realisasi Belanja Tetap Utuh**:
   - Seluruh pembukuan SP2D historis (`tb_payment_detail`, `tb_thr_detail`, `tb_gaji13_detail`, `tb_gaji_susulan_detail`) terhubung menggunakan relasi entitas permanen `employee_id` (kunci primer integer).
   - Pengubahan NIP master secara otomatis memperbarui tampilan slip gaji dan laporan realisasi tanpa memutuskan mata rantai pembukuan keuangan APBD.
3. **Audit Trail & Berkas SK BKN Wajib**:
   - Setiap pengubahan wajib mencantumkan Nomor SK BKN, Tanggal SK, Alasan Resmi tertulis, serta unggahan arsip digital berkas penetapan BKN (PDF/gambar maks. 10 MB).
   - Dicatat permanen pada tabel `nip_change_logs`, `riwayat_mutasi_pegawai`, dan `audit_logs`.
4. **Sinkronisasi Otomatis Akun Portal**:
   - Username akun login mandiri pegawai diubah otomatis dari `portal:<NIP_LAMA>` menjadi `portal:<NIP_BARU>`, sehingga pegawai dapat langsung masuk ke portal dengan NIP barunya.

---

## BAB IV: STANDAR OPERASIONAL PROSEDUR (SOP) SIKLUS PENGGAJIAN

### 4.1 Alur Kerja Penggajian End-to-End

```mermaid
flowchart TD
    START([Mulai Siklus Penggajian]) --> PILIH_RKA[1. Operator Pilih SKPD, Tahun, Bulan & Sub-Kegiatan RKA]
    PILIH_RKA --> CHECK_RKA{Pagu Tersedia?}
    CHECK_RKA -- Tidak --> REVISI_RKA[Ajukan Pergeseran Kas di SIPD]
    REVISI_RKA --> PILIH_RKA
    CHECK_RKA -- Ya --> AMBIL_DATA[2. Pilih Pegawai: Manual / 'Salin Bulan Lalu']
    
    AMBIL_DATA --> CEK_DOUBLE{Ada Double-Claim / Status Pensiun?}
    CEK_DOUBLE -- Ya --> FILTER_PEG[Sistem Otomatis Tolak & Keluarkan Pegawai Bermasalah]
    FILTER_PEG --> HITUNG
    CEK_DOUBLE -- Tidak --> HITUNG[3. Hitung Otomatis: Gapok + Tunjangan - PPh 21 TER - BPJS]
    
    HITUNG --> SIMPAN_DRAFT[4. Simpan Sebagai 'Draft Pengajuan']
    SIMPAN_DRAFT --> CETAK_SPJ[5. Cetak Berkas: Daftar Gaji, Rekapitulasi, Kwitansi, SPTJM]
    CETAK_SPJ --> ISI_CEKLIST[6. Isi & Verifikasi 15 Butir Lembar Kendali Ceklist SPJ]
    ISI_CEKLIST --> TTD_BERKAS[7. Penandatanganan Fisik: Pembuat Daftar, PPTK, & Bendahara]
    TTD_BERKAS --> AJUKAN[8. Operator Ubah Status: 'Diajukan ke BPKAD']
    
    AJUKAN --> BPKAD_CEK{9. Verifikasi Perbendaharaan BPKAD}
    BPKAD_CEK -- Tidak Lengkap / Ditolak --> REJECT[Status 'Ditolak' & Dikembalikan ke SKPD]
    REJECT --> SIMPAN_DRAFT
    
    BPKAD_CEK -- Lengkap & Sah --> APPROVE[Status 'Diverifikasi BPKAD']
    APPROVE --> TERBIT_SP2D[10. Input No SP2D & Tanggal SP2D -> Status 'SP2D Cair']
    
    TERBIT_SP2D --> TRIGGER_WA[11. WhatsApp Gateway Otomatis Broadcast Pesan ke Pegawai]
    TERBIT_SP2D --> UNDUH_CMS[12. BPKAD Unduh File Transaksi CMS Bank Kalsel]
    UNDUH_CMS --> EXEC_BANK[13. Eksekusi Batch Transfer di CMS Corporate Bank Kalsel]
    EXEC_BANK --> PEGAWAI_TERIMA([14. Gaji Masuk Rekening Pegawai & Slip Digital Siap di Portal])
```

### 4.2 SOP Pengajuan Gaji Rutin Bulanan
1. **Jadwal Pengajuan**: Tanggal 20 s/d 25 setiap bulan berjalan (untuk pembayaran gaji tanggal 1 bulan berikutnya).
2. **Langkah-langkah di Aplikasi**:
   - Masuk ke menu **Gaji Bulanan** (`/payment`) &rarr; Klik **"Buat Pengajuan Baru"**.
   - Tentukan SKPD, Bulan Pembayaran, dan Sub-Kegiatan RKA DPA SKPD.
   - Gunakan fitur **"Salin dari Bulan Lalu"** untuk memuat daftar pegawai bulan sebelumnya secara instan.
   - Tambahkan/kurangi pegawai bila terjadi mutasi atau pegawai pensiun.
   - Tekan **"Simpan Daftar Gaji"**.
   - Cetak Berkas SPJ & Lembar Kendali Ceklist.
   - Klik **"Ajukan ke BPKAD"**.

### 4.3 SOP Pengajuan Tunjangan Hari Raya (THR Keagamaan)
1. **Dasar Pelaksanaan**: Diterbitkan menjelang Hari Raya Idul Fitri mengacu pada Peraturan Pemerintah / SE Gubernur terkait THR.
2. **Langkah-langkah di Aplikasi**:
   - Masuk ke menu **Tunjangan Hari Raya (THR)** (`/thr`).
   - Pilih metode kalkulasi THR:
     - **Metode Penuh (Full 1 Bulan Gaji Pokok)**: Diberikan bagi pegawai dengan masa kerja $\ge 12$ bulan.
     - **Metode Proporsional**: Dihitung otomatis berbasis TMT:
       $$\text{Nominal THR} = \frac{\text{Masa Kerja (Bulan)}}{12} \times \text{Gaji Pokok}$$
   - Simpan dan proses verifikasi sesuai standar SPJ.

### 4.4 SOP Pengajuan Gaji Ke-13 (Bantuan Pendidikan)
1. **Dasar Pelaksanaan**: Diterbitkan pada pertengahan tahun anggaran (menjelang tahun ajaran baru sekolah).
2. **Langkah-langkah di Aplikasi**:
   - Masuk ke menu **Gaji Ke-13** (`/gaji13`).
   - Sistem menetapkan nominal 1 bulan gaji pokok sesuai ketentuan DPA yang berlaku.
   - Proses pengajuan dan verifikasi identik dengan alur Gaji Bulanan.

### 4.5 SOP Pengajuan Gaji Susulan / Rapel Kekurangan Gaji
1. Digunakan khusus bagi aparatur yang terlambat pengusulannya karena proses administrasi SK pengangkatan, mutasi masuk antar-instansi, atau perbaikan nomor rekening yang tertolak transfer.
2. Dikelola melalui menu **Gaji Susulan** (`/gaji-susulan`) dengan mencantumkan bulan acuan (*reference month*) yang disusulkan.

### 4.6 Formulasi Pajak PPh 21 TER (PP 58/2023) & Pemotongan BPJS
Sistem secara otomatis menghitung kewajiban perpajakan dan jaminan sosial tanpa kalkulasi manual:

1. **PPh Pasal 21 Skema TER Bulanan**:
   - Pegawai dikelompokkan ke dalam 3 Kategori TER:
     - **Kategori A**: PTKP `TK/0` (Rp 54 jt), `TK/1` (Rp 58,5 jt), `K/0` (Rp 58,5 jt).
     - **Kategori B**: PTKP `TK/2`, `TK/3`, `K/1`, `K/2`.
     - **Kategori C**: PTKP `K/3`.
   - Mengambil persentase tarif berdasarkan layer penghasilan bruto bulanan ($0\% \text{ s.d. } 34\%$).
   - Formula:
     $$\text{PPh 21 TER} = \text{Penghasilan Bruto} \times \text{Tarif TER}(\text{Kategori}, \text{Bruto})$$
2. **Iuran BPJS Kesehatan Pegawai (IWP 1%)**:
   $$\text{IWP 1\%} = 1\% \times \text{Dasar Perhitungan (Batas Maksimum Regulasi)}$$
3. **Take Home Pay (Penghasilan Bersih / Netto)**:
   $$\text{Netto} = (\text{Gaji Pokok} + \text{Tunjangan}) - (\text{PPh 21} + \text{IWP 1\%} + \text{Potongan Lain})$$

---

## BAB V: PENJAMINAN MUTU BERKAS & CEKLIST KELENGKAPAN SPJ

### 5.1 Standar Format Lembar Kendali & Ceklist Usulan Gaji
Setiap usulan pembayaran gaji, THR, dan Gaji-13 wajib disertai **Lembar Kendali & Ceklist Kelengkapan Berkas Usulan Pembayaran Gaji** (`/payment/checklist/(:num)`). Dokumen ini terkalibrasi presisi pada ukuran kertas **A4 Portrait (1 Halaman Utuh)** dan bertindak sebagai instrumen audit kepatuhan internal SKPD sebelum berkas diserahkan ke BPKAD.

### 5.2 15 Butir Uji Kepatuhan Kelengkapan Berkas Administrasi

| No | Kategori Pengujian | Uraian Butir Verifikasi Kepatuhan |
| :---: | :--- | :--- |
| **1** | Dokumen Utama SPJ | Surat Pengantar Usulan Pembayaran Pembayaran Gaji ditandatangani Kepala SKPD / KPA. |
| **2** | Dokumen Utama SPJ | Daftar Pembayaran Gaji PPPK-PW terformat Landscape resmi dengan tanda tangan lengkap. |
| **3** | Dokumen Utama SPJ | Rekapitulasi Pembayaran Gaji (Lembar Kulit Gaji) sesuai jumlah jiwa dan total netto. |
| **4** | Dokumen Utama SPJ | Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) bermaterai cukup ditandatangani Pengguna Anggaran. |
| **5** | Dokumen Utama SPJ | Kwitansi Pembayaran Dinas bermaterai sah ditandatangani Bendahara Pengeluaran & PPTK. |
| **6** | Penyaluran Perbankan | Seluruh pegawai terdaftar memiliki nomor rekening aktif pada **PT Bank Kalsel**. |
| **7** | Penyaluran Perbankan | Nama pemilik rekening identik dengan nama pegawai pada SK pengangkatan (tanpa perantara). |
| **8** | Penyaluran Perbankan | File transaksi ekspor CMS Payroll Bank Kalsel telah tervalidasi dan siap ditransfer. |
| **9** | BPJS & Perpajakan | Pemotongan Iuran Wajib Pegawai (IWP 1%) BPJS Kesehatan telah dihitung secara akurat. |
| **10** | BPJS & Perpajakan | Perhitungan potongan PPh Pasal 21 telah sesuai skema TER PP 58/2023 & PMK 168/2023. |
| **11** | BPJS & Perpajakan | Seluruh nomor NPWP dan nomor kartu kepesertaan BPJS pegawai tercantum lengkap. |
| **12** | Validitas Kepegawaian | Tidak terdapat nama pegawai yang telah mencapai Batas Usia Pensiun (BUP) atau nonaktif. |
| **13** | Validitas Kepegawaian | Tidak terdapat double-claim (pembayaran ganda) pada sub-kegiatan lain dalam bulan yang sama. |
| **14** | Validitas Kepegawaian | Telah dilakukan verifikasi fisik atas surat keterangan masih aktif bekerja dari atasan langsung. |
| **15** | Ketersediaan Pagu DPA | Total usulan pembayaran tidak melampaui sisa pagu anggaran Sub-Kegiatan RKA DPA SKPD. |

### 5.3 Standardisasi Dokumen SPJ Cetak (Daftar, Rekapitulasi, Kwitansi, SPTJM)
Sistem menyediakan dokumen cetak langsung yang memenuhi standar akuntansi keuangan daerah:
1. **Daftar Pembayaran Gaji (A4 Landscape)**: Menampilkan rincian tabel per orang (NIP, NIK, Golru, No Rekening, Gapok, Tunjangan, PPh 21, IWP, Potongan, Netto, dan Kolom Tanda Tangan/Paraf).
2. **Rekapitulasi Gaji / Kulit Gaji (A4 Portrait)**: Ringkasan belanja per golongan, per jenis potongan, serta terbilang huruf rupiah resmi.
3. **Kwitansi Pembayaran (A4 Portrait)**: Bukti kas pengeluaran dengan pengesahan Bendahara Pengeluaran dan PPTK.
4. **SPTJM (A4 Portrait)**: Pernyataan tanggung jawab mutlak mutasi kepegawaian dan kepatuhan perpajakan.

### 5.4 Tata Kelola Kop Surat Resmi Pemprov Kalsel & SKPD
Seluruh dokumen cetak wajib menampilkan Kop Surat Resmi yang diatur seragam melalui fungsi helper [`render_report_kop()`](file:///Users/rullyperdhana/Documents/pwpayroll/app/Helpers/payroll_helper.php):
- **Logo Daerah**: Sisi kiri berukuran lebar 75px (menggunakan Logo Vektor Pemprov Kalsel resmi atau logo khusus SKPD).
- **Tipografi Kop**: Teks tengah 3 baris:
  - Baris 1: `PEMERINTAH PROVINSI KALIMANTAN SELATAN` (Bold, font 11-12pt).
  - Baris 2: `[NAMA RESMI SKPD / BADAN / DINAS]` (Bold, font 12-14pt).
  - Baris 3: `[Alamat Kantor, No Telp/Fax, Website, dan Kode Pos]` (Regular, font 8-9pt).
- **Garis Pembatas Kop**: Garis ganda standar dinas (`border-bottom: 3px double #000;`).

---

## BAB VI: VERIFIKASI BPKAD, PENERBITAN SP2D & NOTIFIKASI WHATSAPP GATEWAY

### 6.1 Prosedur Verifikasi Perbendaharaan oleh Kuasa BUD (BPKAD)
Setelah operator SKPD mengajukan berkas secara elektronik di aplikasi:
1. Verifikator Bidang Perbendaharaan BPKAD membuka menu **Gaji Bulanan** &rarr; Memilih berkas berstatus **"Diajukan ke BPKAD"**.
2. Verifikator meneliti kesesuaian nilai bruto, netto, jumlah jiwa, kelengkapan 15 butir ceklist, dan sisa pagu kas DPA.
3. Bila ditemukan ketidaksesuaian, verifikator menekan tombol **"Tolak / Kembalikan"** disertai catatan perbaikan.
4. Bila berkas valid, verifikator menekan tombol **"Verifikasi Berkas"** (Status berubah menjadi `Diverifikasi BPKAD`).

### 6.2 Alur Perubahan Siklus Status Dokumen

```mermaid
stateDiagram-v2
    [*] --> Draft : Dibuat oleh Operator SKPD
    Draft --> Diajukan : Operator Lengkapi Berkas & Ceklist SPJ
    Diajukan --> Draft : Dibatalkan oleh Operator
    Diajukan --> Ditolak : BPKAD Menemukan Anomali Berkas
    Ditolak --> Draft : Operator Perbaiki Data
    Diajukan --> Diverifikasi : BPKAD Setujui Hasil Penelitian
    Diverifikasi --> SP2D_Cair : Admin Input Nomor & Tanggal SP2D
    SP2D_Cair --> [*] : Gaji Disalurkan ke Rekening Pegawai
```

### 6.3 Otomasi Penyiaran Notifikasi WhatsApp Gateway (SP2D Cair)
Saat status pembayaran disahkan menjadi `SP2D Cair`, sistem secara background mengeksekusi service **WhatsApp Gateway** ([`app/Libraries/WhatsAppGateway.php`](file:///Users/rullyperdhana/Documents/pwpayroll/app/Libraries/WhatsAppGateway.php)):
1. Menyeleksi seluruh pegawai terdaftar pada daftar pembayaran tersebut yang memiliki nomor telepon valid.
2. Menormalisasi nomor telepon ke standar internasional (misal `08123456789` &rarr; `628123456789`).
3. Mengirimkan pesan notifikasi resmi pencairan gaji dengan format:

```text
Yth. Bapak/Ibu [NAMA LENGKAP] (NIP: [NIP]),

Gaji PPPK Paruh Waktu Anda untuk periode [BULAN] [TAHUN] telah dinyatakan CAIR melalui SP2D No: [NO_SP2D] tanggal [TGL_SP2D].

Detail Pembayaran:
- SKPD: [NAMA SKPD]
- Jumlah Netto: Rp [NOMINAL_NETTO]
- Bank Penyalur: BANK KALSEL
- No. Rekening: [NO_REKENING]

Slip gaji resmi ber-barcode dapat diunduh pada portal mandiri:
[LINK_SLIP_DIGITAL]

Terima kasih atas dedikasi dan kinerja Anda untuk Banua Kalimantan Selatan.
-- BPKAD & BKD Provinsi Kalimantan Selatan --
```

### 6.4 Pengelolaan Template Pesan & Pemantauan Log Transmisi
- Administrator dapat mengubah redaksi template pesan pada menu **Pengaturan Sistem** (`/settings`).
- Ketersediaan placeholder: `{nama}`, `{nip}`, `{bulan}`, `{tahun}`, `{nominal}`, `{no_rekening}`, `{nama_skpd}`, `{no_sp2d}`, `{tgl_sp2d}`, `{link_slip}`.
- Seluruh riwayat transmisi tersimpan di tabel `wa_notification_logs` dan dapat dipantau di halaman rincian pembayaran untuk keperluan re-broadcast manual jika terdapat pesan yang gagal terkirim karena kendala jaringan seluler pegawai.

---

## BAB VII: PENYALURAN GAJI PERBANKAN (CMS CORPORATE BANK KALSEL)

### 7.1 Format Berkas Ekspor Payroll CMS Bank Kalsel
Untuk mengeksekusi transfer ribuan rekening pegawai secara serentak tanpa input manual di teller:
1. Pada halaman rincian pembayaran yang telah berstatus `SP2D Cair`, Admin BPKAD menekan tombol **"Ekspor CMS Bank Kalsel"** (`/payment/export-bank/(:num)`).
2. Sistem mengompilasi berkas terstruktur sesuai spesifikasi teknis **Corporate Internet Banking PT Bank Kalsel**:
   - Nomor Rekening Sumber (Kas Daerah BPKAD).
   - Nomor Rekening Tujuan (Bank Kalsel Pegawai).
   - Nama Pemilik Rekening Tujuan.
   - Nominal Transfer Bersih (Netto).
   - Berita Acara / Keterangan Transfer (`GAJI PW [BULAN] [TAHUN] [NIP]`).

### 7.2 Prosedur Upload & Approval Batch Transfer Bank Kalsel
1. Bendahara Pengeluaran / Operator Kasda login ke portal web **CMS Corporate Bank Kalsel**.
2. Masuk ke menu **Payroll Transfer** &rarr; **Upload Batch File**.
3. Unggah file hasil ekspor dari aplikasi PW-PAYROLL.
4. Lakukan verifikasi total record jiwa dan total nominal debet-kredit.
5. Kuasa BUD / Pejabat Pemegang Token Otorisator melakukan otorisasi (*Approve*) menggunakan token enkripsi fisik.
6. Bank Kalsel mengeksekusi transfer otomatis ke rekening pegawai secara *real-time*.

### 7.3 Penanganan Tolakan Transfer / Retur Rekening
Bila terjadi retur (gagal kredit akibat rekening dormant/tutup buku):
1. Pihak Bank Kalsel menerbitkan daftar nota retur perbankan.
2. Operator SKPD menelusuri pegawai terkait dan memintakan buku tabungan rekening baru yang aktif.
3. Operator mencatatkan nomor rekening baru pada menu **Data Pegawai** & mengunggah scan buku tabungan baru.
4. Nominal retur disalurkan kembali melalui usulan **Gaji Susulan** pada periode berjalan.

---

## BAB VIII: PORTAL LAYANAN MANDIRI PEGAWAI (SELF-SERVICE PORTAL)

### 8.1 Prosedur Akses Mandiri Pegawai (NIP & NIK)
Pegawai PPPK-PW tidak memerlukan username/password khusus yang rumit:
1. Buka alamat portal mandiri: `http://[domain-aplikasi]/portal-pegawai`.
2. Masukkan **NIP (18 Digit)** dan **NIK (16 Digit KTP)** yang terdaftar resmi di BKD.
3. Sistem memverifikasi kecocokan NIP & NIK. Jika valid, pegawai langsung diarahkan ke Dashboard Pribadi.

### 8.2 Pengunduhan Slip Gaji Digital Mandiri
- Menampilkan kartu identitas kepegawaian, jabatan, golongan, dan unit kerja.
- Menampilkan riwayat pembayaran gaji bulanan, THR, dan Gaji-13 yang telah berstatus `SP2D Cair`.
- Tombol **"Cetak Slip Gaji"** menghasilkan dokumen slip gaji digital resmi format PDF/Cetak Browser siap simpan.

### 8.3 Mekanisme Keamanan Anti-Pemalsuan (QR Code HMAC-SHA256)
Setiap lembar slip gaji yang dicetak memuat **Kode QR Dinamis Berpengaman Kriptografi**:
- **Generator Mandiri (Self-Contained SVG)**: Dihasilkan langsung oleh aplikasi tanpa ketergantungan API pihak ketiga atau internet eksternal.
- **Tanda Tangan Digital HMAC-SHA256**: Menggabungkan data rahasia:
  $$\text{Signature} = \text{HMAC-SHA256}(\text{ID Bayar} + \text{NIP} + \text{Netto} + \text{Tgl SP2D}, \text{APP\_KEY})$$
- **Verifikasi Publik Cepat Tanpa Login (`/verify/{token}`)**:
  - Pihak perbankan (misal saat pegawai mengajukan kredit pembiayaan perumahan) atau pihak ketiga cukup memindai (*scan*) QR Code pada fisik slip menggunakan kamera ponsel.
  - Browser otomatis membuka halaman validasi resmi Pemprov Kalsel yang menampilkan keaslian slip, status SP2D, nilai netto riil, dan stempel stempel verifikasi hijau.
  - Jika isi nominal slip telah diedit/dipalsukan secara manual, sistem validasi akan menampilkan peringatan merah: **"DOKUMEN TIDAK VALID / PALSU"**.

### 8.4 Pencetakan Sasaran Kinerja Pegawai (SKP) Paruh Waktu
Pegawai dapat mencetak Formulir Penilaian Sasaran Kinerja Pegawai (SKP) Paruh Waktu secara mandiri melalui menu **Cetak SKP** (`/portal-pegawai/skp`) lengkap dengan target kinerja periodik dan kolom tanda tangan atasan langsung.

### 8.5 Modul Aktivasi & Pembaruan Rekening Bank Kalsel Mandiri
Pegawai PPPK-PW dapat mengelola dan memutakhirkan rekening penerimaan gaji serta nomor kontak aktif melalui 2 jalur mandiri:
1. **Jalur Publik Cepat (`/aktivasi-rekening`)**:
   - Dapat diakses langsung oleh pegawai tanpa memerlukan login portal.
   - Menggunakan panduan interaktif Wizard 3 Langkah:
     - **Langkah 1 (Verifikasi Identitas Multi-Faktor)**: Memasukkan NIP 18 Digit, NIK e-KTP 16 Digit, dan memilih Unit Kerja (SKPD). Dilindungi pembatas frekuensi (*rate limiting* maks. 10 percobaan gagal per 15 menit per IP). NIK KTP disamarkan (*masked*) demi privasi.
     - **Langkah 2 (Pengisian Data & Berkas)**: Memasukkan Nomor Rekening Bank Kalsel (dengan konfirmasi nomor rekening ganda untuk mencegah typo), Nama Pemilik Rekening sesuai Buku Tabungan, Nomor WhatsApp Aktif (diawali `08...` atau `628...`), Alasan Perubahan (wajib diisi jika kondisi pergantian rekening), dan mengunggah Foto/Scan Halaman Depan Buku Tabungan (format JPG, PNG, atau PDF maks. 2 MB).
     - **Langkah 3 (Tanda Terima Elektronik)**: Menampilkan bukti nomor antrean transaksi, status aktivasi (*Aktif Langsung* untuk aktivasi perdana atau *Menunggu Verifikasi Operator* untuk pergantian rekening), serta tombol cetak bukti fisik.
2. **Jalur Portal Mandiri Terintegrasi (`/portal-pegawai/rekening`)**:
   - Bagi pegawai yang telah masuk ke Portal Mandiri, tersedia panel khusus untuk memantau rekening gaji terdaftar, riwayat pengajuan sebelumnya (beserta catatan operator jika ditolak), dan formulir pengajuan tanpa perlu memasukkan ulang NIK e-KTP.
   - Pintasan langsung dapat diakses dari kartu profil kepegawaian pada Dashboard Portal (`/portal-pegawai/dashboard`) dan halaman login portal (`/portal-pegawai`).

---

## BAB IX: PENGAWASAN EKSEKUTIF, ANALITIKA SDM & AUDIT TRAIL

### 9.1 Executive Business Intelligence (BI) Dashboard APBD
Khusus bagi Gubernur, Sekretaris Daerah, Kepala BPKAD, dan Kepala BKD, sistem menyediakan **Executive BI Dashboard** (`/executive-dashboard`):
- **Kartu KPI Fiskal**: Total Pagu RKA APBD, Total Realisasi SP2D Cair, Sisa Pagu Kas, dan Persentase Serapan Provinsi.
- **Grafik Tren 12 Bulan Anggaran**: Membandingkan serapan bulanan Gaji Rutin, THR, dan Gaji-13 sepanjang tahun berjalan.
- **Analisis Klaster 3 Sektor Strategis**:
  1. *Klaster Pendidikan & Kebudayaan*: Sekolah Menengah Atas (SMA), SMK, SLB, dan Balai Tekkomdik.
  2. *Klaster Kesehatan & Rumah Sakit*: RSUD Ulin, RSUD Moch Ansari Saleh, RS Jiwa Sambang Lihum, dan Laboratorium Kesehatan.
  3. *Klaster Teknis, Operasional & Administrasi*: Dinas PUPR, Dishub, Satpol PP, Balai Benih, UPPD Samsat, dan Sekretariat Daerah.
- **Leaderboard SKPD**: Pemantauan langsung peringkat SKPD dengan serapan tertinggi dan SKPD yang belum menyelesaikan pengajuan.

### 9.2 Dashboard Profil Demografi & Laporan Analitik SDM
Menyajikan analisis kepegawaian komprehensif bagi BKD dan Badan Pengawasan (`/pegawai/laporan`):
- **Sebaran Gender**: Rasio jumlah pegawai Laki-laki vs Perempuan beserta visual bar ratio interaktif.
- **Tingkat Kualifikasi Pendidikan**: Distribusi lulusan S1/D4, D3, SMA/SMK, SMP, SD, dan S2 untuk pertimbangan kebijakan pengembangan kompetensi ASN.
- **Piramida Usia & Pensiun**: Pemetaan aparatur usia muda (<30 thn), produktif awal (30-39 thn), madya (40-49 thn), senior (50-57 thn), dan masa pra-pensiun ($\ge 58$ thn).
- **Kepatuhan Administrasi**: Persentase kepemilikan rekening Bank Kalsel, kepemilikan NPWP, dan kepesertaan BPJS aktif per SKPD.

### 9.3 Rekapitulasi Laporan Cetak A4 Landscape & Ekspor Excel
- **Cetak Laporan Profil SDM A4 Landscape (`/pegawai/laporan/print`)**: Dokumen formal 1 halaman A4 Landscape siap edar dengan Kop Dinas dan pengesahan pejabat kepegawaian BKD.
- **Ekspor Excel Tabular (`/pegawai/laporan/export-excel`)**: Format lembar kerja `.xls` komprehensif 110 SKPD dengan format sel teks (`mso-number-format`) untuk pengolahan data lanjutan di Microsoft Excel.

### 9.4 Audit Trail & Rekam Jejak Forensik Sistem
Seluruh interaksi pengguna yang melibatkan manipulasi data keuangan dicatat secara non-editable pada tabel `audit_logs` (`/audit-logs`):
- Timestamp akurat zona waktu Indonesia Tengah (WITA).
- Identitas Pengguna (User ID, Nama, Username, dan Role).
- Nama Modul & Jenis Aksi (`LOGIN`, `LOGOUT`, `CREATE`, `UPDATE`, `DELETE`, `VERIFY`, `EXPORT`).
- Parameter Data Sebelum vs Sesudah Pengubahan.
- Alamat IP Pengguna (*IP Address*) dan User-Agent Perangkat/Browser.

### 9.5 Pusat Pembaruan Sistem Otomatis (GitHub In-App Updater & Deployment Tanpa File Manager VPS)
Untuk mengatasi kendala di mana pengelola aplikasi/administrator **tidak memiliki hak akses File Manager, cPanel, FTP, maupun SSH terminal pada server VPS**, PW-PAYROLL dilengkapi dengan modul **Pembaruan Sistem Terintegrasi** pada menu **Pengaturan & Backup** (`/settings?tab=update`):
1. **Dukungan Mesin Ganda (Dual-Engine Updater)**:
   - **Mesin 1 (Git CLI Native)**: Mengeksekusi `git fetch` dan `git pull origin <branch>` jika fungsi `exec()` dan binary `git` aktif di server.
   - **Mesin 2 (Pure-PHP ZIP Extractor)**: Mengunduh arsip zip repositori langsung dari GitHub via cURL dan mengekstraknya menggunakan ekstensi standar `ZipArchive` PHP. Bekerja 100% tanpa memerlukan akses shell/SSH atau aplikasi git di server.
2. **Jaminan Proteksi Data & Konfigurasi Server (Anti-Overwrite)**:
   - Berkas konfigurasi rahasia `.env` (koneksi database dan app key) **dikecualikan secara ketat** dari penimpaan.
   - Direktori `public/uploads/` (berkas SK Pensiun, SK BKN, logo dinas, dan foto buku tabungan) dipertahankan dan tidak akan dihapus.
   - Folder `writable/` (cache, sesi pengguna, dan log) tetap aman.
3. **Tugas Otomatis Pasca-Update (Post-Update Tasks)**:
   - Reset OPcache PHP dan penghapusan berkas cache CodeIgniter 4 di `writable/cache/`.
   - **Sinkronisasi Skema Database Otomatis**: Mendeteksi dan membuat tabel baru (seperti `nip_change_logs`) atau kolom baru (seperti `sumber_dana`, `file_sk_pensiun`) jika belum ada di database server.
4. **Otomasi Zero-Click via GitHub Webhook**:
   - Mendukung integrasi Webhook GitHub (`/system-update/webhook`) dengan verifikasi tanda tangan digital HMAC SHA-256.
   - Setiap kali pengembang/admin melakukan `git push origin main` dari komputer lokal, server VPS akan otomatis menarik pembaruan dalam hitungan detik tanpa perlu membuka web app.

### 9.6 Pembersihan & Reset Data Uji Coba / Dummy (Transisi UAT ke Go-Live Produksi)
Setelah rangkaian pengujian fungsional (*User Acceptance Test*) selesai menggunakan data simulasi/dummy, Superadmin/Admin dapat membersihkan data secara selektif maupun menyeluruh melalui menu **Pengaturan & Backup &rarr; Tab 5: Backup & Reset Data** (`/settings?tab=system`):
1. **6 Kategori Pembersihan Granular dengan Indikator Jumlah Baris Real-Time**:
   - **Kategori 1 (`payroll_transactions`)**: Mengosongkan transaksi Gaji Bulanan, THR, Gaji Ke-13, Gaji Susulan, dan Log WA.
   - **Kategori 2 (`budget_planning`)**: Mengosongkan Kertas Kerja Perencanaan Anggaran dan Penetapan Pagu RKA Sub-Kegiatan.
   - **Kategori 3 (`employees_data`)**: Mengosongkan Master Pegawai PPPK-PW, Riwayat Mutasi, Log Koreksi NIP, Pengajuan Rekening, dan Akun Portal Pegawai.
   - **Kategori 4 (`signatories_settings`)**: Mengosongkan daftar Pejabat PPTK dan pengaturan Kop/Penandatangan SKPD.
   - **Kategori 5 (`operator_users`)**: Menghapus akun pengguna dummy berstatus Operator & Koordinator SKPD (akun Superadmin/Admin tetap dipertahankan).
   - **Kategori 6 (`security_logs`)**: Mengosongkan log Audit Trail dan riwayat percobaan login selama masa uji coba.
   - **Opsi Berkas Fisik**: Menghapus dokumen unggahan dummy (`uploads/sk_pensiun`, `uploads/sk_nip`, `uploads/buku_tabungan`) dengan tetap menjaga Logo Pemprov.
2. **Proteksi Data Master Referensi**:
   - Struktur 110 Master SKPD & UPTD (`skpd`), Kode Rekening Kegiatan & Sub-Kegiatan APBD (`kegiatan`, `sub_kegiatan`), serta Akun Superadmin/Admin dijamin **tidak akan pernah terhapus**.
3. **Pengaman Konfirmasi Berlapis**:
   - Mewajibkan pengisian **Kode Otorisasi Keamanan Khusus** secara eksplisit untuk mencegah penghapusan oleh pihak yang tidak berkepentingan.

### 9.7 Buku Manual Digital Terintegrasi & Catatan Operasional Admin (In-App Documentation)
Seluruh naskah **Buku Manual Proses Bisnis & SOP (`MANUAL_BOOK_PROBIS.md`)**, **Dokumentasi Teknis (`README.md`)**, dan **Riwayat Pembaruan (`CHANGELOG.md`)** tertanam langsung di dalam aplikasi pada menu **Pengaturan & Backup &rarr; Tab 6: Buku Manual & SOP** (`/settings?tab=manual`):
1. **Akses Tanpa Perlu Membuka GitHub**: Administrator dapat membaca seluruh panduan SOP, rumus perhitungan pajak/BPJS, dan panduan troubleshooting langsung dari antarmuka aplikasi.
2. **Pencarian Instan & Daftar Isi Interaktif**: Dilengkapi fitur pencarian kata kunci real-time, navigasi bab cepat, serta tombol cetak Buku Manual (A4/PDF).
3. **Catatan Internal Admin (Admin Sticky Notes)**: Menyediakan lembar catatan khusus di dalam aplikasi bagi Administrator untuk menyimpan pengingat operasional, jadwal rekonsiliasi daerah, atau catatan khusus internal.

---

## BAB X: MANAJEMEN RISIKO, TROUBLESHOOTING & FAQ

### 10.1 Matriks Analisis Risiko & Strategi Mitigasi

| Identifikasi Risiko | Tingkat Risiko | Dampak Potensial | Tindakan Mitigasi Preventif Sistem PW-PAYROLL |
| :--- | :---: | :--- | :--- |
| **Klaim Ganda (Double-Claim)** | **TINGGI** | Pegawai menerima gaji dobel dari 2 sub-kegiatan atau SKPD berbeda. | Validasi komparasi NIP unik otomatis pada level database & controller saat simpan usulan. |
| **Penyaluran Gaji Pensiun** | **TINGGI** | Kerugian kas daerah karena membayar aparatur yang telah BUP. | Fitur Salary Lockout & Early Warning BUP yang otomatis mengecualikan pegawai pensiun. |
| **Rekening Bank Fiktif / Ganda** | **TINGGI** | Manipulasi penyaluran honorarium ke rekening perantara. | Modul Audit Trail Rekening, kewajiban upload bukti buku tabungan, dan deteksi duplikat rekening. |
| **Realisasi Melampaui Pagu APBD** | **SEDANG** | Defisit kas daerah dan temuan pemeriksaan BPK-RI. | Modul Budget Guard dengan mode *Hard Lock* yang menolak usulan jika sisa pagu $< 0$. |
| **Pemalsuan Fisik Slip Gaji** | **SEDANG** | Penyalahgunaan slip gaji untuk pinjaman bank fiktif. | Enkripsi digital HMAC-SHA256 QR Code dengan verifikasi publik tanpa login `/verify/{token}`. |
| **Gagal Transmisi Notifikasi WA** | **RENDAH** | Pegawai tidak mengetahui status pencairan gaji. | Log riwayat pengiriman transparan dan tombol pengiriman ulang (*Resend Broadcast*) manual. |

### 10.2 Panduan Solusi Cepat (Troubleshooting)

#### 1. Pegawai Tidak Muncul Saat Pembuatan Usulan Gaji Baru
- **Penyebab**: Status pegawai bukan `Aktif` (misal terdata `Pensiun/BUP`, `Nonaktif`), atau pegawai telah masuk dalam daftar usulan gaji lain pada bulan yang sama.
- **Solusi**: Cek data pegawai di menu Master Pegawai. Pastikan statusnya `Aktif`. Periksa apakah nama bersangkutan sudah terinput pada usulan sub-kegiatan lain.

#### 2. Usulan Pembayaran Ditolak Sistem ("Pagu Anggaran Tidak Mencukupi")
- **Penyebab**: Total bruto usulan melebihi sisa pagu sub-kegiatan pada pengaturan RKA.
- **Solusi**: Periksa nominal pagu di menu **Pengaturan RKA** (`/rka`). Pastikan nilai pagu sesuai dengan DPA terbaru di SIPD-RI. Lakukan penyesuaian jika telah ada pergeseran kas resmi.

#### 3. Notifikasi WhatsApp Gateway Gagal Terkirim
- **Penyebab**: Kuota API provider habis, token API belum diisi di Pengaturan Sistem, atau format nomor handphone pegawai tidak valid (misal nomor telepon rumah/kurang digit).
- **Solusi**: Masuk ke menu **Pengaturan Sistem** (`/settings`) &rarr; Cek saldo kuota gateway & lakukan tes pengiriman pesan mandiri (*Test WhatsApp*). Perbaiki nomor handphone pegawai dengan awalan `08...` pada Master Pegawai.

#### 4. Gagal Upload Berkas Payroll di CMS Bank Kalsel
- **Penyebab**: Terdapat karakter khusus pada nama pegawai (koma ganda, tanda petik tak standar) atau format nomor rekening tidak memenuhi standar digit Bank Kalsel.
- **Solusi**: Buka file ekspor CSV, periksa baris yang ditolak oleh sistem CMS Bank Kalsel. Perbaiki penulisan karakter di Master Pegawai aplikasi lalu lakukan ekspor ulang.

#### 5. Pegawai Gagal Verifikasi di Modul Aktivasi Mandiri (`/aktivasi-rekening`)
- **Penyebab**: Data NIP, NIK 16 digit, atau Unit Kerja SKPD yang dimasukkan tidak cocok dengan basis data master pegawai yang ada di BKD/SKPD, atau pegawai tercatat berstatus nonaktif.
- **Solusi**: Pastikan pegawai memasukkan 16 digit NIK sesuai e-KTP dan memilih SKPD yang sesuai dengan SK penempatan. Jika NIK pada database belum terisi atau salah ketik, Operator SKPD dapat memutakhirkannya terlebih dahulu di menu Master Pegawai.

#### 6. Pengajuan Perubahan Rekening Pegawai Tertahan dalam Status Pending
- **Penyebab**: Sesuai regulasi Skema 3 Hibrida, pergantian rekening yang sudah ada tidak langsung aktif otomatis demi mencegah pembajakan rekening transfer gaji.
- **Solusi**: Operator SKPD membuka menu **Audit Rekening** (`/audit-rekening`) &rarr; Tab **Antrean Pengajuan Pegawai (Skema 3)** &rarr; Klik tombol *"Cek Buku Tabungan"* untuk memeriksa kejelasan fisik buku tabungan &rarr; Klik tombol *"Setujui"* jika nama dan nomor rekening sesuai, atau *"Tolak"* disertai alasan penolakan tertulis.

#### 7. Peringatan Keamanan: "Nomor Rekening Tersebut Sudah Terdaftar pada Pegawai Lain"
- **Penyebab**: Fitur Anti-Fraud mendeteksi bahwa nomor rekening Bank Kalsel yang diinput telah aktif digunakan oleh pegawai lain di Pemprov Kalsel.
- **Solusi**: Rekening bersama tidak diizinkan untuk penyaluran gaji APBD. Pegawai wajib menggunakan nomor rekening atas nama pribadi yang terpisah. Minta pegawai membuka rekening mandiri di kantor cabang Bank Kalsel terdekat.

### 10.3 Pertanyaan yang Sering Diajukan (FAQ)

**Q1: Apakah pegawai PPPK-PW yang baru diangkat di pertengahan bulan bisa langsung diusulkan gajinya?**  
*A1: Bisa. Operator SKPD cukup mendaftarkan pegawai baru tersebut pada Master Pegawai, menetapkan TMT pengangkatan, lalu mengikutsertakannya pada daftar pengajuan Gaji Rutin bulan berikutnya atau melalui modul Gaji Susulan bila SK terbit terlambat.*

**Q2: Mengapa potongan PPh 21 seorang pegawai berbeda nominalnya dengan bulan lalu padahal gaji pokoknya sama?**  
*A2: Perbedaan dapat terjadi apabila pegawai menerima penghasilan tambahan bruto (seperti rapel kekurangan atau honor tambahan yang diakumulasikan) yang menyebabkan layer penghasilan brutonya berpindah ke persentase TER yang lebih tinggi, atau terjadi pembaruan status PTKP (misal dari TK/0 menjadi K/1).*

**Q3: Siapa yang berhak menyetujui penghapusan data pegawai dari sistem?**  
*A3: Penghapusan fisik data pegawai (Hard Delete) hanya dapat dilakukan oleh Superadmin BPKAD dan wajib menyertakan alasan tertulis. Untuk pegawai yang mengundurkan diri atau pensiun, operator SKPD tidak boleh menghapus data, melainkan cukup mengubah status keaktifannya menjadi `Pensiun/BUP` atau `Nonaktif` agar riwayat historis gaji masa lalunya tetap terjaga secara akuntabel.*

**Q4: Apakah pegawai baru yang belum punya nomor rekening bisa mengaktifkan sendiri tanpa login ke aplikasi?**  
*A4: Ya, sangat bisa. Pegawai cukup membuka tautan `/aktivasi-rekening` di browser ponsel/komputer, memverifikasi NIP + NIK KTP + SKPD, lalu memasukkan nomor rekening Bank Kalsel, nomor WhatsApp, serta mengunggah foto buku tabungan. Sesuai aturan Skema 3 Kondisi A, rekening akan langsung aktif seketika (Auto-Approved).*

**Q5: Bagaimana jika server VPS kami online namun kami tidak memiliki akses File Manager atau SSH cPanel untuk mengupdate kode?**  
*A5: Anda tidak perlu meminta akses File Manager atau SSH ke penyedia hosting! Sistem PW-PAYROLL telah dilengkapi fitur **Pusat Pembaruan Sistem** (`/system-update`). Cukup buka menu tersebut dengan akun Admin/Superadmin, lalu klik **"Tarik Pembaruan Sekarang"**. Sistem akan otomatis mengunduh pembaruan dari repositori GitHub, menimpa berkas kode yang diperbarui (dengan tetap memproteksi berkas `.env` dan `uploads/`), menyinkronkan tabel/kolom database baru, dan membersihkan cache aplikasi. Anda juga dapat memasang **GitHub Webhook** agar setiap kali Anda melakukan `git push origin main` dari laptop, server VPS otomatis terupdate secara instan (Zero-Click Deployment).*

---

## LAMPIRAN-LAMPIRAN RESMI

### Lampiran 1: Bagan Akun Standar (BAS) Pemprov Kalsel untuk PPPK-PW
- **Akun Utama**: `5` (Belanja Daerah)
- **Kelompok**: `5.1` (Belanja Operasi)
- **Jenis**: `5.1.02` (Belanja Barang, Jasa, dan Pegawai)
- **Objek Belanja Gaji PPPK-PW**: `5.1.02.02.01.xxxx` (Honorarium / Gaji Pokok PPPK Paruh Waktu)
- **Objek Belanja Iuran Jaminan Kesehatan PPKD**: `5.1.02.04.01.xxxx` (Iuran BPJS Kesehatan 4% Pemerintah Daerah)
- **Objek Belanja Iuran JKK PPKD**: `5.1.02.04.02.xxxx` (Iuran Jaminan Kecelakaan Kerja 0,24%)
- **Objek Belanja Iuran JKM PPKD**: `5.1.02.04.03.xxxx` (Iuran Jaminan Kematian 0,72%)

### Lampiran 2: Format Standar Kode Penomoran Dokumen SPJ
- **Daftar Pembayaran Gaji**: `[NO]/GAJI-PW/[KODE-SKPD]/[BULAN-ROMAWI]/[TAHUN]`
- **Kwitansi Pembayaran**: `[NO]/KW-PW/[KODE-SKPD]/[BULAN-ROMAWI]/[TAHUN]`
- **SPTJM Pengeluaran**: `[NO]/SPTJM-PW/[KODE-SKPD]/[BULAN-ROMAWI]/[TAHUN]`
- **Lembar Kendali Ceklist**: `[NO]/CK-PW/[KODE-SKPD]/[BULAN-ROMAWI]/[TAHUN]`

---

<p align="center">
  <strong>Ditetapkan di Banjarbaru, Provinsi Kalimantan Selatan</strong><br>
  <strong>TIM PENGEMBANG SISTEM PENGGAJIAN TERPADU PEMPROV KALSEL</strong><br>
  <em>Versi Dokumen: 2.8.0 — Tahun Anggaran 2027</em>
</p>

