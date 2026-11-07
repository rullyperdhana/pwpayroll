<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\SystemSettingModel;

class SettingController extends BaseController
{
    public function index()
    {
        if (! $this->canAccess('settings')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Pengaturan Sistem.');
        }

        $model = new SystemSettingModel();
        return $this->render('settings/index', [
            'title'      => 'Pengaturan Sistem Global & Backup Database',
            'activeMenu' => 'settings',
            'settings'   => $model->getMap(),
            'rows'       => $model->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function save()
    {
        if (! $this->can('edit', 'settings')) {
            return redirect()->to('/settings')->with('error', 'Akses ditolak: Anda tidak memiliki izin mengubah pengaturan sistem.');
        }

        $model = new SystemSettingModel();
        $keys  = [
            'gaji13_enabled',
            'gaji13_calc_type',
            'gaji13_fix_value',
            'gaji13_reference_month',
            'thr_enabled',
            'thr_calc_type',
            'thr_fix_value',
            'thr_reference_month',
            'budget_guard_mode',
            'allow_registration',
            'wa_enabled',
            'wa_provider',
            'wa_api_url',
            'wa_api_token',
            'wa_template_gaji',
            'wa_template_thr',
            'wa_template_gaji13',
        ];

        $updated = [];
        foreach ($keys as $k) {
            $val = $this->request->getPost($k);
            if ($val !== null) {
                $clean = trim((string) $val);
                $model->setVal($k, $clean);
                $updated[$k] = $clean;
            }
        }

        // Upload Logo Resmi Pemerintah Daerah (Pemprov Kalsel)
        if ($this->request->getPost('reset_logo') === '1') {
            $model->setVal('app_logo', 'assets/img/logo-kalsel.png');
            $updated['app_logo'] = 'assets/img/logo-kalsel.png';
        } else {
            $logoFile = $this->request->getFile('app_logo_file');
            if ($logoFile && $logoFile->isValid() && ! $logoFile->hasMoved()) {
                $allowedMimes = ['image/png', 'image/jpeg', 'image/jpg', 'image/svg+xml', 'image/webp'];
                if (! in_array($logoFile->getMimeType(), $allowedMimes, true)) {
                    return redirect()->back()->withInput()->with('error', 'Format logo tidak didukung. Harap unggah berkas PNG, JPG, SVG, atau WebP.');
                }
                if ($logoFile->getSizeByUnit('mb') > 5) {
                    return redirect()->back()->withInput()->with('error', 'Ukuran berkas logo melebihi 5 MB.');
                }
                $uploadDir = FCPATH . 'uploads/logo/';
                if (! is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $ext = $logoFile->getExtension() ?: 'png';
                $filename = 'logo_pemprov_' . time() . '.' . $ext;
                $logoFile->move($uploadDir, $filename);

                $model->setVal('app_logo', 'uploads/logo/' . $filename);
                $updated['app_logo'] = 'uploads/logo/' . $filename;
            }
        }

        AuditLogger::log('UPDATE_SETTINGS', 'Memperbarui parameter sistem global dan logo daerah', 'system_settings', null, null, $updated);

        return redirect()->to('/settings')->with('success', 'Pengaturan sistem global berhasil diperbarui.');
    }

    /**
     * Kembalikan Logo Pemprov ke file aset default.
     */
    public function resetLogo()
    {
        if (! $this->can('edit', 'settings')) {
            return redirect()->to('/settings')->with('error', 'Akses ditolak: Anda tidak memiliki izin.');
        }
        $model = new SystemSettingModel();
        $model->setVal('app_logo', 'assets/img/logo-kalsel.png');
        AuditLogger::log('RESET_LOGO', 'Mengembalikan logo resmi ke default Pemprov Kalimantan Selatan', 'system_settings', null, null, ['app_logo' => 'assets/img/logo-kalsel.png']);
        return redirect()->to('/settings')->with('success', 'Logo resmi berhasil dikembalikan ke standar Pemerintah Provinsi Kalimantan Selatan.');
    }

    /**
     * Uji coba pengiriman pesan WhatsApp Gateway.
     */
    public function testWa()
    {
        if (! $this->can('edit', 'settings')) {
            return redirect()->to('/settings')->with('error', 'Akses ditolak.');
        }

        $phone = trim((string) $this->request->getPost('test_phone'));
        if (empty($phone)) {
            return redirect()->to('/settings')->with('error', 'Nomor WhatsApp tujuan tes tidak boleh kosong.');
        }

        $msg = "Halo! Ini adalah pesan uji coba WhatsApp Gateway dari Sistem PW-PAYROLL Pemerintah Provinsi Kalimantan Selatan (" . date('d/m/Y H:i:s') . " WITA). Layanan aktif dan siap digunakan.";

        $res = \App\Libraries\WhatsAppGateway::sendSingle($phone, $msg);
        if ($res['success']) {
            $simText = ! empty($res['simulated']) ? ' (Mode Simulasi Sandbox - Token belum diisi)' : '';
            return redirect()->to('/settings')->with('success', 'Uji coba pesan WhatsApp berhasil dikirim ke ' . $phone . $simText);
        }

        return redirect()->to('/settings')->with('error', 'Gagal mengirim pesan WhatsApp: ' . ($res['message'] ?? 'Error gateway'));
    }

    /**
     * Pure-PHP One-Click MySQL Database Dump (.sql) for Disaster Recovery.
     */
    public function backupDb()
    {
        if (! $this->can('export', 'settings')) {
            return redirect()->to('/settings')->with('error', 'Akses ditolak: Anda tidak memiliki izin mengunduh cadangan database.');
        }

        $db     = \Config\Database::connect();
        $dbName = $db->getDatabase();
        $tables = $db->listTables();

        $out   = [];
        $out[] = "-- ============================================================================";
        $out[] = "-- PW-PAYROLL Pemerintah Provinsi Kalimantan Selatan — Database Backup";
        $out[] = "-- Database : {$dbName}";
        $out[] = "-- Generated: " . date('Y-m-d H:i:s') . " WITA";
        $out[] = "-- ============================================================================\n";
        $out[] = "SET NAMES utf8mb4;";
        $out[] = "SET FOREIGN_KEY_CHECKS = 0;\n";

        foreach ($tables as $table) {
            $createRow = $db->query("SHOW CREATE TABLE `{$table}`")->getRowArray();
            $createSql = $createRow['Create Table'] ?? '';
            if ($createSql === '') {
                continue;
            }

            $out[] = "-- ----------------------------------------------------------------------------";
            $out[] = "-- Struktur & Data Tabel `{$table}`";
            $out[] = "-- ----------------------------------------------------------------------------";
            $out[] = "DROP TABLE IF EXISTS `{$table}`;";
            $out[] = $createSql . ";\n";

            $rows = $db->query("SELECT * FROM `{$table}`")->getResultArray();
            if (! empty($rows)) {
                $cols    = array_keys($rows[0]);
                $colList = '`' . implode('`, `', $cols) . '`';
                $chunks  = array_chunk($rows, 250);

                foreach ($chunks as $chunk) {
                    $valTuples = [];
                    foreach ($chunk as $r) {
                        $escapedVals = [];
                        foreach ($r as $v) {
                            $escapedVals[] = ($v === null) ? 'NULL' : $db->escape($v);
                        }
                        $valTuples[] = '(' . implode(', ', $escapedVals) . ')';
                    }
                    $out[] = "INSERT INTO `{$table}` ({$colList}) VALUES\n" . implode(",\n", $valTuples) . ";";
                }
                $out[] = "";
            }
        }

        $out[] = "SET FOREIGN_KEY_CHECKS = 1;\n";

        AuditLogger::log('BACKUP_DB', "Mengunduh full backup SQL database ({$dbName})");

        $filename = 'Backup_PW_PAYROLL_Kalsel_' . date('Ymd_His') . '.sql';

        return $this->response
            ->setHeader('Content-Type', 'application/sql; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody(implode("\n", $out));
    }
}
