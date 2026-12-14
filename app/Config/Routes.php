<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Auth Routes (Operator / Admin)
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');
$routes->get('auth/google', 'AuthController::googleRedirect');
$routes->get('auth/google/callback', 'AuthController::googleCallback');

// Public Employee Self-Service Portal & QR Slip Verification
$routes->get('portal-pegawai', 'PortalPegawaiController::login');
$routes->post('portal-pegawai/login', 'PortalPegawaiController::attemptLogin');
$routes->get('portal-pegawai/dashboard', 'PortalPegawaiController::dashboard');
$routes->get('portal-pegawai/rekening', 'PortalPegawaiController::rekening');
$routes->post('portal-pegawai/rekening/save', 'PortalPegawaiController::saveRekening');
$routes->get('portal-pegawai/slip/(:num)', 'PortalPegawaiController::printSlip/$1');
$routes->get('portal-pegawai/skp', 'PortalPegawaiController::printSkp');
$routes->get('portal-pegawai/logout', 'PortalPegawaiController::logout');
$routes->get('verify-slip', 'PortalPegawaiController::verifySlip');

// Modul Publik Mandiri: Aktivasi & Pembaruan Rekening Bank Kalsel (Skema 3)
$routes->get('aktivasi-rekening', 'AktivasiRekeningController::index');
$routes->post('aktivasi-rekening/verify', 'AktivasiRekeningController::verifyIdentity');
$routes->post('aktivasi-rekening/save', 'AktivasiRekeningController::save');

// Authenticated Routes (Superadmin, Admin, Koordinator, Operator)
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');
    $routes->post('switch-year', 'AuthController::switchYear');
    $routes->get('profile', 'AuthController::profile');
    $routes->post('profile/password', 'AuthController::updatePassword');

    // Data Pegawai PPPK-PW, Pajak TER, Mutasi / BUP & Dashboard Laporan SDM
    $routes->get('pegawai', 'PegawaiController::index');
    $routes->get('pegawai/laporan', 'PegawaiController::laporan');
    $routes->get('pegawai/laporan/print', 'PegawaiController::printLaporan');
    $routes->get('pegawai/laporan/export-excel', 'PegawaiController::exportLaporanExcel');
    $routes->get('pegawai/create', 'PegawaiController::form');
    $routes->get('pegawai/edit/(:num)', 'PegawaiController::form/$1');
    $routes->post('pegawai/save', 'PegawaiController::save');
    $routes->post('pegawai/delete/(:num)', 'PegawaiController::delete/$1');
    $routes->get('pegawai/export', 'PegawaiController::export');
    $routes->get('pegawai/print', 'PegawaiController::printList');
    $routes->get('pegawai/preview-tax', 'PegawaiController::previewTax');
    $routes->post('pegawai/recalc-tax', 'PegawaiController::recalculateTaxBulk');
    $routes->post('pegawai/update-sumber-dana-bulk', 'PegawaiController::updateSumberDanaBulk');
    $routes->get('mutasi', 'PegawaiController::mutasiIndex');
    $routes->post('pegawai/mutasi', 'PegawaiController::processMutasi');
    $routes->post('pegawai/gaji-log/update/(:num)', 'PegawaiController::updateGajiLog/$1');
    $routes->post('pegawai/gaji-log/delete/(:num)', 'PegawaiController::deleteGajiLog/$1');
    $routes->get('pegawai/rekening-template', 'PegawaiController::downloadRekeningTemplate');
    $routes->post('pegawai/rekening-import', 'PegawaiController::importRekeningExcel');
    $routes->post('pegawai/nik-import', 'PegawaiController::importNikNpwp');
    $routes->get('pegawai/sk-pensiun/(:segment)', 'PegawaiController::downloadSkPensiun/$1');
    $routes->get('pegawai/koreksi-nip', 'PegawaiController::koreksiNipIndex');
    $routes->get('pegawai/cek-realisasi/(:num)', 'PegawaiController::cekRealisasiJson/$1');
    $routes->post('pegawai/update-nip', 'PegawaiController::updateNip');
    $routes->get('pegawai/download-sk-nip/(:segment)', 'PegawaiController::downloadSkNip/$1');

    // Pembayaran Gaji Bulanan (Rutin), Workflow SP2D & CMS Bank Kalsel
    $routes->get('payment', 'PaymentController::index');
    $routes->get('payment/create', 'PaymentController::create');
    $routes->get('payment/employees-for-rka', 'PaymentController::employeesForRka');
    $routes->post('payment/store', 'PaymentController::store');
    $routes->get('payment/detail/(:num)', 'PaymentController::detail/$1');
    $routes->post('payment/workflow/(:num)', 'PaymentController::updateWorkflow/$1');
    $routes->post('payment/broadcast-wa/(:num)', 'PaymentController::broadcastWa/$1');
    $routes->get('payment/export-bank/(:num)', 'PaymentController::exportBankCms/$1');
    $routes->post('payment/delete/(:num)', 'PaymentController::delete/$1');
    $routes->get('payment/print-daftar/(:num)', 'PaymentController::printDaftar/$1');
    $routes->get('payment/print-rekap/(:num)', 'PaymentController::printRekap/$1');
    $routes->get('payment/print-kwitansi/(:num)', 'PaymentController::printKwitansi/$1');
    $routes->get('payment/print-sptjm/(:num)', 'PaymentController::printSptjm/$1');
    $routes->get('payment/print-checklist/(:num)', 'PaymentController::printChecklist/$1');
    $routes->get('payment/print-slip/(:num)/(:num)', 'PaymentController::printSlip/$1/$2');
    $routes->get('payment/export/(:num)', 'PaymentController::exportExcel/$1');

    // Modul Tunjangan Hari Raya (THR) Keagamaan
    $routes->get('thr', 'ThrController::index');
    $routes->get('thr/create', 'ThrController::create');
    $routes->get('thr/employees-for-rka', 'ThrController::employeesForRka');
    $routes->post('thr/store', 'ThrController::store');
    $routes->get('thr/detail/(:num)', 'ThrController::detail/$1');
    $routes->post('thr/workflow/(:num)', 'ThrController::updateWorkflow/$1');
    $routes->post('thr/broadcast-wa/(:num)', 'ThrController::broadcastWa/$1');
    $routes->get('thr/export-bank/(:num)', 'ThrController::exportBankCms/$1');
    $routes->get('thr/print-daftar/(:num)', 'ThrController::printDaftar/$1');
    $routes->get('thr/print-rekap/(:num)', 'ThrController::printRekap/$1');
    $routes->get('thr/print-checklist/(:num)', 'ThrController::printChecklist/$1');
    $routes->post('thr/delete/(:num)', 'ThrController::delete/$1');

    // Modul Gaji Ke-13
    $routes->get('gaji13', 'Gaji13Controller::index');
    $routes->get('gaji13/create', 'Gaji13Controller::create');
    $routes->get('gaji13/employees-for-rka', 'Gaji13Controller::employeesForRka');
    $routes->post('gaji13/store', 'Gaji13Controller::store');
    $routes->get('gaji13/detail/(:num)', 'Gaji13Controller::detail/$1');
    $routes->post('gaji13/workflow/(:num)', 'Gaji13Controller::updateWorkflow/$1');
    $routes->post('gaji13/broadcast-wa/(:num)', 'Gaji13Controller::broadcastWa/$1');
    $routes->get('gaji13/export-bank/(:num)', 'Gaji13Controller::exportBankCms/$1');
    $routes->get('gaji13/print-daftar/(:num)', 'Gaji13Controller::printDaftar/$1');
    $routes->get('gaji13/print-rekap/(:num)', 'Gaji13Controller::printRekap/$1');
    $routes->get('gaji13/print-checklist/(:num)', 'Gaji13Controller::printChecklist/$1');
    $routes->post('gaji13/delete/(:num)', 'Gaji13Controller::delete/$1');

    // Modul Gaji Susulan / Rapel
    $routes->get('gaji-susulan', 'GajiSusulanController::index');
    $routes->get('gaji-susulan/create', 'GajiSusulanController::create');
    $routes->get('gaji-susulan/employees-for-rka', 'GajiSusulanController::employeesForRka');
    $routes->post('gaji-susulan/store', 'GajiSusulanController::store');
    $routes->get('gaji-susulan/detail/(:num)', 'GajiSusulanController::detail/$1');
    $routes->get('gaji-susulan/print-daftar/(:num)', 'GajiSusulanController::printDaftar/$1');
    $routes->get('gaji-susulan/print-rekap/(:num)', 'GajiSusulanController::printRekap/$1');
    $routes->get('gaji-susulan/print-kwitansi/(:num)', 'GajiSusulanController::printKwitansi/$1');
    $routes->post('gaji-susulan/delete/(:num)', 'GajiSusulanController::delete/$1');

    // Modul Verifikasi & Monitoring Ceklist Berkas SP2D
    $routes->get('verifikasi-sp2d', 'VerifikasiSp2dController::index');
    $routes->post('verifikasi-sp2d/save', 'VerifikasiSp2dController::save');
    $routes->get('verifikasi-sp2d/template', 'VerifikasiSp2dController::downloadTemplate');
    $routes->get('verifikasi-sp2d/template-tpp', 'VerifikasiSp2dController::downloadTppTemplate');
    $routes->post('verifikasi-sp2d/import-baseline', 'VerifikasiSp2dController::importBaseline');
    $routes->post('verifikasi-sp2d/save-baseline', 'VerifikasiSp2dController::saveBaseline');
    $routes->post('verifikasi-sp2d/delete-baseline/(:num)', 'VerifikasiSp2dController::deleteBaseline/$1');
    $routes->get('verifikasi-sp2d/export', 'VerifikasiSp2dController::exportCsv');
    $routes->get('verifikasi-sp2d/print', 'VerifikasiSp2dController::printMonitoring');

    // Master PPTK, RKA, Kegiatan AJAX & Pengaturan Cetak
    $routes->get('pptk', 'MasterController::pptk');
    $routes->post('pptk/save', 'MasterController::savePptk');
    $routes->post('pptk/delete/(:num)', 'MasterController::deletePptk/$1');

    $routes->get('rka', 'MasterController::rka');
    $routes->post('rka/save', 'MasterController::saveRka');
    $routes->post('rka/delete/(:num)', 'MasterController::deleteRka/$1');
    $routes->get('kegiatan/sub-by-giat/(:num)', 'MasterController::subByGiat/$1');

    $routes->get('report-settings', 'MasterController::reportSettings');
    $routes->post('report-settings/save', 'MasterController::saveReportSettings');
});

// Pengawasan Kepatuhan Multi-Unit, Executive BI Dashboard, Rekon IWP & Audit Rekening
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('monitoring', 'MonitoringController::index');
    $routes->get('rekon-iwp', 'RekonIwpController::index');
    $routes->get('rekon-iwp/print', 'RekonIwpController::print');
    $routes->get('rekon-iwp/export', 'RekonIwpController::export');

    // Executive BI Dashboard Monitoring Realisasi Belanja Pegawai
    $routes->get('executive-dashboard', 'ExecutiveController::index');
    $routes->get('executive-dashboard/print', 'ExecutiveController::print');

    // Audit Rekening Bank Kalsel (Anti-Fraud) & Verifikasi Pengajuan Rekening (Skema 3)
    $routes->get('audit-rekening', 'AuditController::rekening');
    $routes->post('audit-rekening/approve/(:num)', 'AuditController::approveSubmission/$1');
    $routes->post('audit-rekening/reject/(:num)', 'AuditController::rejectSubmission/$1');
    $routes->get('audit-rekening/buku-tabungan/(:segment)', 'AuditController::downloadBukuTabungan/$1');

    // Modul Perencanaan Anggaran Belanja PPPK-PW & Iuran Pemda (Admin BPKAD Only)
    $routes->get('perencanaan-anggaran', 'PerencanaanAnggaranController::index');
    $routes->post('perencanaan-anggaran/save', 'PerencanaanAnggaranController::saveScenario');
    $routes->post('perencanaan-anggaran/delete/(:num)', 'PerencanaanAnggaranController::deleteScenario/$1');
    $routes->get('perencanaan-anggaran/print', 'PerencanaanAnggaranController::print');
    $routes->get('perencanaan-anggaran/export', 'PerencanaanAnggaranController::export');

    // Referensi Standar Gaji Terpusat (Admin BPKAD & Superadmin Only)
    $routes->get('referensi-gaji', 'ReferensiGajiController::index');
    $routes->post('referensi-gaji/save', 'ReferensiGajiController::save');
    $routes->post('referensi-gaji/delete/(:num)', 'ReferensiGajiController::delete/$1');
    $routes->post('referensi-gaji/policy', 'ReferensiGajiController::savePolicy');
    $routes->post('referensi-gaji/sync/(:num)', 'ReferensiGajiController::syncEmployees/$1');
    $routes->post('referensi-gaji/generate-existing', 'ReferensiGajiController::generateFromExisting');
});

// Master SKPD, Kegiatan & Import
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->post('pegawai/import', 'PegawaiController::importExcel');
    $routes->get('pegawai/template', 'PegawaiController::downloadTemplate');

    $routes->get('skpd', 'MasterController::skpd');
    $routes->get('skpd/export-pdf', 'MasterController::exportSkpdPdf');
    $routes->get('skpd/export-excel', 'MasterController::exportSkpdExcel');
    $routes->post('skpd/save', 'MasterController::saveSkpd');
    $routes->post('skpd/delete/(:num)', 'MasterController::deleteSkpd/$1');
    $routes->post('skpd/make-mandiri/(:num)', 'MasterController::makeSubUnitMandiri/$1');
    $routes->post('skpd/pusatkan-induk/(:num)', 'MasterController::centralizeSubUnitToParent/$1');
    $routes->get('skpd/parent-employees/(:num)', 'MasterController::parentEmployeesJson/$1');
    $routes->get('kegiatan', 'MasterController::kegiatan');
});

// Superadmin Only Routes
$routes->group('', ['filter' => 'auth:superadmin'], static function (RouteCollection $routes) {
    $routes->get('users', 'UserController::index');
    $routes->post('users/store', 'UserController::store');
    $routes->post('users/update/(:num)', 'UserController::updateUser/$1');
    $routes->post('users/status/(:num)', 'UserController::updateStatus/$1');
    $routes->post('users/reset-password/(:num)', 'UserController::resetPassword/$1');
    $routes->post('users/delete/(:num)', 'UserController::delete/$1');
    $routes->post('users/role-permissions', 'UserController::saveRolePermissions');
    $routes->post('users/role-permissions/reset', 'UserController::resetRolePermissions');
    $routes->get('users/permissions/(:num)', 'UserController::getUserPermissionsAjax/$1');
    $routes->post('users/permissions/(:num)', 'UserController::saveUserPermissions/$1');

    $routes->get('audit-logs', 'AuditController::index');

    $routes->get('settings', 'SettingController::index');
    $routes->post('settings/save', 'SettingController::save');
    $routes->post('settings/sync-bpjs-iwp', 'SettingController::syncBpjsIwp');
    $routes->post('settings/reset-logo', 'SettingController::resetLogo');
    $routes->post('settings/test-wa', 'SettingController::testWa');
    $routes->get('settings/backup-db', 'SettingController::backupDb');
    $routes->post('settings/restore-db', 'SettingController::restoreDb');
    $routes->post('settings/purge-dummy-data', 'SettingController::purgeDummyData');

    // Pembaruan Sistem (GitHub Pull, Pure-PHP ZIP & Sync)
    $routes->get('system-update', 'SystemUpdateController::index');
    $routes->post('system-update/pull', 'SystemUpdateController::pull');
    $routes->post('system-update/save-config', 'SystemUpdateController::saveConfig');
    $routes->post('system-update/sync-db', 'SystemUpdateController::syncDb');
    $routes->post('system-update/clear-cache', 'SystemUpdateController::clearCache');
    $routes->post('system-update/rollback-local', 'SystemUpdateController::rollbackLocal');
    $routes->post('system-update/rollback-commit', 'SystemUpdateController::rollbackCommit');
});

// GitHub Webhook Endpoint (Terbuka untuk payload GitHub, divalidasi via HMAC SHA-256 / secret)
$routes->post('system-update/webhook', 'SystemUpdateController::webhook');
