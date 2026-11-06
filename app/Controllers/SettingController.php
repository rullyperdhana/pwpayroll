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

        AuditLogger::log('UPDATE_SETTINGS', 'Memperbarui parameter sistem global (Gaji-13, THR, Pagu Guard)', 'system_settings', null, null, $updated);

        return redirect()->to('/settings')->with('success', 'Pengaturan sistem global berhasil diperbarui.');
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
