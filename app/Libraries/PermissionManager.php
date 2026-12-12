<?php

namespace App\Libraries;

use Config\Database;

class PermissionManager
{
    /** @var array<string, array<string, mixed>>|null */
    protected static ?array $cachedUserPerms = null;

    private static bool $roleSchemaChecked = false;

    /**
     * Pastikan kolom users.role mendukung seluruh peran termasuk 'verifikator'.
     */
    public static function ensureRoleSchema(): void
    {
        if (self::$roleSchemaChecked) {
            return;
        }
        self::$roleSchemaChecked = true;

        try {
            $db = Database::connect();
            if (! $db->tableExists('users')) {
                return;
            }
            $col = $db->query("SHOW COLUMNS FROM `users` LIKE 'role'")->getRowArray();
            $type = strtolower((string) ($col['Type'] ?? ''));
            if ($type !== '' && str_starts_with($type, 'enum(') && ! str_contains($type, "'verifikator'")) {
                $db->query("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('superadmin','admin','verifikator','koordinator','operator') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL");
            }
        } catch (\Throwable $e) {
            log_message('warning', '[PermissionManager] Gagal memperbarui ENUM users.role: ' . $e->getMessage());
        }
    }

    /**
     * Daftar seluruh modul & menu yang ada di dalam sistem PW-PAYROLL
     * beserta aksi yang didukung oleh modul tersebut.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function getModules(): array
    {
        return [
            // 1. Eksekutif & Pengawasan
            'dashboard' => [
                'category' => 'Eksekutif & Pengawasan',
                'name'     => 'Dashboard Utama',
                'desc'     => 'Ringkasan eksekutif, rekapitulasi pegawai, grafik pagu & status SP2D',
                'url'      => '/dashboard',
                'icon'     => 'bi-grid-1x2',
                'actions'  => ['view'],
            ],
            'monitoring' => [
                'category' => 'Eksekutif & Pengawasan',
                'name'     => 'Matriks Kepatuhan',
                'desc'     => 'Monitoring kepatuhan penggajian SKPD se-Kalsel selama 12 bulan',
                'url'      => '/monitoring',
                'icon'     => 'bi-calendar2-check',
                'actions'  => ['view', 'export'],
            ],
            'rekon-iwp' => [
                'category' => 'Eksekutif & Pengawasan',
                'name'     => 'Rekon IWP BPJS Kesehatan',
                'desc'     => 'Laporan & rekonsiliasi IWP 1% pegawai, 4% Pemda, dan 5% iuran BPJS Kesehatan per SKPD / Jabatan',
                'url'      => '/rekon-iwp',
                'icon'     => 'bi-shield-check',
                'actions'  => ['view', 'export'],
            ],
            'executive-dashboard' => [
                'category' => 'Eksekutif & Pengawasan',
                'name'     => 'Executive BI Dashboard',
                'desc'     => 'Analitik makro belanja pegawai, tren serapan bulanan, klaster sektor & leaderboard SKPD',
                'url'      => '/executive-dashboard',
                'icon'     => 'bi-speedometer2',
                'actions'  => ['view', 'export'],
            ],
            'audit-rekening' => [
                'category' => 'Eksekutif & Pengawasan',
                'name'     => 'Audit Rekening Bank',
                'desc'     => 'Audit trail perubahan rekening Bank Kalsel & deteksi anomali rekening ganda pegawai',
                'url'      => '/audit-rekening',
                'icon'     => 'bi-shield-lock-fill',
                'actions'  => ['view', 'export'],
            ],

            // 2. Kepegawaian (SDM)
            'pegawai' => [
                'category' => 'Kepegawaian (SDM)',
                'name'     => 'Data Pegawai PPPK-PW',
                'desc'     => 'Master NIP, rekening Bank Kalsel, PTKP, PPh 21 TER, BPJS & import Excel',
                'url'      => '/pegawai',
                'icon'     => 'bi-person-lines-fill',
                'actions'  => ['view', 'create', 'edit', 'delete', 'export'],
            ],
            'laporan-pegawai' => [
                'category' => 'Kepegawaian (SDM)',
                'name'     => 'Dashboard & Laporan SDM',
                'desc'     => 'Statistik demografi, komposisi gender, pendidikan, sebaran usia & rekap per SKPD',
                'url'      => '/pegawai/laporan',
                'icon'     => 'bi-bar-chart-line-fill',
                'actions'  => ['view', 'export'],
            ],
            'mutasi' => [
                'category' => 'Kepegawaian (SDM)',
                'name'     => 'Mutasi & Status BUP',
                'desc'     => 'Mutasi pegawai antar-SKPD, status keaktifan & batas usia pensiun 58/60 tahun',
                'url'      => '/mutasi',
                'icon'     => 'bi-arrow-left-right',
                'actions'  => ['view', 'create'],
            ],

            // 3. Penggajian (Payroll)
            'payment' => [
                'category' => 'Penggajian (Payroll)',
                'name'     => 'Gaji Bulanan',
                'desc'     => 'Daftar pembayaran gaji bulanan, cetak SPTJM/Kwitansi & CMS Bank Kalsel',
                'url'      => '/payment',
                'icon'     => 'bi-cash',
                'actions'  => ['view', 'create', 'delete', 'export', 'verify'],
            ],
            'thr' => [
                'category' => 'Penggajian (Payroll)',
                'name'     => 'THR Keagamaan',
                'desc'     => 'Modul pengajuan Tunjangan Hari Raya Keagamaan & workflow SP2D',
                'url'      => '/thr',
                'icon'     => 'bi-stars',
                'actions'  => ['view', 'create', 'delete', 'export', 'verify'],
            ],
            'gaji13' => [
                'category' => 'Penggajian (Payroll)',
                'name'     => 'Gaji Ke-13',
                'desc'     => 'Modul pengajuan Gaji Ketiga Belas tahunan & transfer bank',
                'url'      => '/gaji13',
                'icon'     => 'bi-gift',
                'actions'  => ['view', 'create', 'delete', 'export', 'verify'],
            ],
            'gaji-susulan' => [
                'category' => 'Penggajian (Payroll)',
                'name'     => 'Gaji Susulan / Rapel',
                'desc'     => 'Pembayaran gaji susulan pegawai baru / terlambat & rapelan',
                'url'      => '/gaji-susulan',
                'icon'     => 'bi-clock-history',
                'actions'  => ['view', 'create', 'delete', 'export'],
            ],
            'verifikasi-sp2d' => [
                'category' => 'Penggajian (Payroll)',
                'name'     => 'Verifikasi & Ceklist SP2D',
                'desc'     => 'Ceklist kelengkapan berkas, pencocokan usulan vs sistem, & dashboard monitoring SP2D',
                'url'      => '/verifikasi-sp2d',
                'icon'     => 'bi-clipboard2-check-fill',
                'actions'  => ['view', 'create', 'edit', 'verify', 'export'],
            ],

            // 4. Perencanaan & Anggaran
            'perencanaan-anggaran' => [
                'category' => 'Perencanaan & Anggaran',
                'name'     => 'Perencanaan Anggaran',
                'desc'     => 'Perencanaan kebutuhan belanja upah PPPK-PW, iuran BPJS 4%, JKK 0,24%, dan JKM 0,72% per Jabatan & SKPD (Admin Only)',
                'url'      => '/perencanaan-anggaran',
                'icon'     => 'bi-calculator-fill',
                'actions'  => ['view', 'create', 'edit', 'delete', 'export'],
            ],
            'rka' => [
                'category' => 'Perencanaan & Anggaran',
                'name'     => 'RKA Sub-Kegiatan',
                'desc'     => 'Penetapan pagu belanja pegawai APBD & kontrol sisa pagu (Budget Guard)',
                'url'      => '/rka',
                'icon'     => 'bi-card-checklist',
                'actions'  => ['view', 'create', 'edit', 'delete'],
            ],
            'pptk' => [
                'category' => 'Perencanaan & Anggaran',
                'name'     => 'Pejabat PPTK',
                'desc'     => 'Pejabat Pelaksana Teknis Kegiatan penandatangan dokumen SPJ',
                'url'      => '/pptk',
                'icon'     => 'bi-person-badge',
                'actions'  => ['view', 'create', 'edit', 'delete'],
            ],
            'report-settings' => [
                'category' => 'Perencanaan & Anggaran',
                'name'     => 'Kop & Penandatangan',
                'desc'     => 'Kop surat dinas, NIP & nama Kepala SKPD serta Bendahara Pengeluaran',
                'url'      => '/report-settings',
                'icon'     => 'bi-file-earmark-text',
                'actions'  => ['view', 'edit'],
            ],
            'skpd' => [
                'category' => 'Perencanaan & Anggaran',
                'name'     => 'Master SKPD',
                'desc'     => 'Struktur dinas, badan, biro, UPTD, dan cabang dinas pemprov',
                'url'      => '/skpd',
                'icon'     => 'bi-buildings',
                'actions'  => ['view', 'create', 'edit', 'delete'],
            ],
            'kegiatan' => [
                'category' => 'Perencanaan & Anggaran',
                'name'     => 'Kegiatan APBD',
                'desc'     => 'Daftar kode rekening program, kegiatan, dan sub-kegiatan APBD',
                'url'      => '/kegiatan',
                'icon'     => 'bi-journal-code',
                'actions'  => ['view'],
            ],

            // 5. Administrasi & Sistem
            'users' => [
                'category' => 'Administrasi & Sistem',
                'name'     => 'Pengguna & Approval',
                'desc'     => 'Manajemen akun pengguna, verifikasi permohonan & hak akses peran',
                'url'      => '/users',
                'icon'     => 'bi-person-gear',
                'actions'  => ['view', 'create', 'edit', 'delete'],
            ],
            'audit-logs' => [
                'category' => 'Administrasi & Sistem',
                'name'     => 'Audit Trail Sistem',
                'desc'     => 'Rekam jejak audit keamanan, aktivitas login, dan mutasi data',
                'url'      => '/audit-logs',
                'icon'     => 'bi-journal-check',
                'actions'  => ['view', 'export'],
            ],
            'settings' => [
                'category' => 'Administrasi & Sistem',
                'name'     => 'Pengaturan & Backup',
                'desc'     => 'Kontrol pagu hard lock, modul THR/G13, WhatsApp Gateway, pembaruan sistem GitHub & backup database',
                'url'      => '/settings',
                'icon'     => 'bi-sliders',
                'actions'  => ['view', 'edit', 'export'],
            ],
        ];
    }

    /**
     * Daftar peran yang tersedia di aplikasi
     *
     * @return array<string, string>
     */
    public static function getRoles(): array
    {
        return [
            'operator'    => 'Operator SKPD / Sub-Unit',
            'koordinator' => 'Koordinator SKPD Induk (UPTD / Biro)',
            'verifikator' => 'Verifikator Berkas SP2D (BPKAD)',
            'admin'       => 'Admin Provinsi (BPKAD / BKD)',
            'superadmin'  => 'Superadmin (Akses Penuh)',
        ];
    }

    /**
     * Kembalikan matriks izin standar (default) per peran
     *
     * @return array<string, array<string, int>>
     */
    public static function getDefaultPermissionsForRole(string $role): array
    {
        $modules = self::getModules();
        $res     = [];

        foreach ($modules as $mKey => $mDef) {
            $row = [
                'can_view'   => 0,
                'can_create' => 0,
                'can_edit'   => 0,
                'can_delete' => 0,
                'can_export' => 0,
                'can_verify' => 0,
            ];

            if ($role === 'superadmin') {
                $row['can_view']   = 1;
                $row['can_create'] = in_array('create', $mDef['actions'], true) ? 1 : 0;
                $row['can_edit']   = in_array('edit', $mDef['actions'], true) ? 1 : 0;
                $row['can_delete'] = in_array('delete', $mDef['actions'], true) ? 1 : 0;
                $row['can_export'] = in_array('export', $mDef['actions'], true) ? 1 : 0;
                $row['can_verify'] = in_array('verify', $mDef['actions'], true) ? 1 : 0;
            } elseif ($role === 'admin') {
                if (in_array($mKey, ['dashboard', 'monitoring', 'rekon-iwp', 'executive-dashboard', 'audit-rekening', 'pegawai', 'laporan-pegawai', 'mutasi', 'payment', 'thr', 'gaji13', 'gaji-susulan', 'verifikasi-sp2d', 'perencanaan-anggaran', 'rka', 'pptk', 'report-settings', 'skpd', 'kegiatan', 'users', 'audit-logs', 'settings'], true)) {
                    $row['can_view'] = 1;
                }
                if (in_array($mKey, ['pegawai', 'mutasi', 'payment', 'thr', 'gaji13', 'gaji-susulan', 'verifikasi-sp2d', 'perencanaan-anggaran', 'rka', 'pptk', 'skpd', 'users'], true)) {
                    $row['can_create'] = 1;
                }
                if (in_array($mKey, ['pegawai', 'verifikasi-sp2d', 'perencanaan-anggaran', 'rka', 'pptk', 'report-settings', 'skpd', 'users', 'settings'], true)) {
                    $row['can_edit'] = 1;
                }
                if (in_array($mKey, ['perencanaan-anggaran', 'rka', 'pptk', 'users'], true)) {
                    $row['can_delete'] = 1;
                }
                if (in_array($mKey, ['monitoring', 'rekon-iwp', 'executive-dashboard', 'audit-rekening', 'pegawai', 'laporan-pegawai', 'payment', 'thr', 'gaji13', 'gaji-susulan', 'verifikasi-sp2d', 'perencanaan-anggaran', 'audit-logs', 'settings'], true)) {
                    $row['can_export'] = 1;
                }
                if (in_array($mKey, ['payment', 'thr', 'gaji13', 'verifikasi-sp2d'], true)) {
                    $row['can_verify'] = 1;
                }
            } elseif ($role === 'verifikator') {
                if (in_array($mKey, ['dashboard', 'verifikasi-sp2d', 'monitoring', 'rekon-iwp', 'payment', 'thr', 'gaji13', 'gaji-susulan', 'pegawai'], true)) {
                    $row['can_view'] = 1;
                }
                if ($mKey === 'verifikasi-sp2d') {
                    $row['can_create'] = 1;
                    $row['can_edit']   = 1;
                }
                if (in_array($mKey, ['verifikasi-sp2d', 'payment', 'thr', 'gaji13'], true)) {
                    $row['can_verify'] = 1;
                }
                if (in_array($mKey, ['verifikasi-sp2d', 'payment', 'thr', 'gaji13', 'gaji-susulan', 'rekon-iwp'], true)) {
                    $row['can_export'] = 1;
                }
            } elseif ($role === 'koordinator') {
                if (in_array($mKey, ['dashboard', 'monitoring', 'rekon-iwp', 'executive-dashboard', 'audit-rekening', 'pegawai', 'laporan-pegawai', 'mutasi', 'payment', 'thr', 'gaji13', 'gaji-susulan', 'verifikasi-sp2d', 'rka', 'pptk', 'report-settings'], true)) {
                    $row['can_view'] = 1;
                }
                if (in_array($mKey, ['pegawai', 'mutasi', 'payment', 'thr', 'gaji13', 'gaji-susulan', 'rka', 'pptk'], true)) {
                    $row['can_create'] = 1;
                }
                if (in_array($mKey, ['pegawai', 'rka', 'pptk', 'report-settings'], true)) {
                    $row['can_edit'] = 1;
                }
                if (in_array($mKey, ['rka', 'pptk'], true)) {
                    $row['can_delete'] = 0;
                }
                if (in_array($mKey, ['monitoring', 'rekon-iwp', 'executive-dashboard', 'audit-rekening', 'pegawai', 'laporan-pegawai', 'payment', 'thr', 'gaji13', 'gaji-susulan'], true)) {
                    $row['can_export'] = 1;
                }
                if (in_array($mKey, ['payment', 'thr', 'gaji13'], true)) {
                    $row['can_verify'] = 1;
                }
            } elseif ($role === 'operator') {
                if (in_array($mKey, ['dashboard', 'pegawai', 'laporan-pegawai', 'mutasi', 'payment', 'thr', 'gaji13', 'gaji-susulan', 'verifikasi-sp2d', 'rka', 'pptk', 'report-settings'], true)) {
                    $row['can_view'] = 1;
                }
                if (in_array($mKey, ['pegawai', 'mutasi', 'payment', 'thr', 'gaji13', 'gaji-susulan', 'pptk'], true)) {
                    $row['can_create'] = 1;
                }
                if (in_array($mKey, ['pegawai', 'pptk', 'report-settings'], true)) {
                    $row['can_edit'] = 1;
                }
                if (in_array($mKey, ['payment', 'gaji-susulan'], true)) {
                    $row['can_delete'] = 1; // Hapus draft pengajuan gaji milik sendiri
                }
                if (in_array($mKey, ['pegawai', 'payment', 'thr', 'gaji13', 'gaji-susulan'], true)) {
                    $row['can_export'] = 1;
                }
                $row['can_verify'] = 0;
            }

            $res[$mKey] = $row;
        }

        return $res;
    }

    /**
     * Memastikan data role_permissions terisi awal jika kosong
     */
    public static function seedDefaultsIfEmpty(): void
    {
        $db = Database::connect();
        $cnt = (int) $db->table('role_permissions')->countAllResults();
        if ($cnt > 0) {
            return;
        }

        $roles = array_keys(self::getRoles());
        foreach ($roles as $r) {
            $perms = self::getDefaultPermissionsForRole($r);
            foreach ($perms as $menuKey => $p) {
                $db->table('role_permissions')->insert([
                    'role'       => $r,
                    'menu_key'   => $menuKey,
                    'can_view'   => $p['can_view'],
                    'can_create' => $p['can_create'],
                    'can_edit'   => $p['can_edit'],
                    'can_delete' => $p['can_delete'],
                    'can_export' => $p['can_export'],
                    'can_verify' => $p['can_verify'],
                ]);
            }
        }
    }

    /**
     * Ambil seluruh matriks izin untuk sebuah peran (Role)
     *
     * @return array<string, array<string, int>>
     */
    public static function getRolePermissions(string $role): array
    {
        self::ensureRoleSchema();
        self::seedDefaultsIfEmpty();
        $db   = Database::connect();
        $rows = $db->table('role_permissions')->where('role', $role)->get()->getResultArray();

        $modules = self::getModules();
        $map     = [];
        foreach ($rows as $r) {
            $map[$r['menu_key']] = [
                'can_view'   => (int) $r['can_view'],
                'can_create' => (int) $r['can_create'],
                'can_edit'   => (int) $r['can_edit'],
                'can_delete' => (int) $r['can_delete'],
                'can_export' => (int) $r['can_export'],
                'can_verify' => (int) $r['can_verify'],
            ];
        }

        // Lengkapi jika ada menu baru yang belum ada barisnya
        $defaults = self::getDefaultPermissionsForRole($role);
        foreach ($modules as $k => $m) {
            if (! isset($map[$k])) {
                $map[$k] = $defaults[$k] ?? [
                    'can_view'   => 0,
                    'can_create' => 0,
                    'can_edit'   => 0,
                    'can_delete' => 0,
                    'can_export' => 0,
                    'can_verify' => 0,
                ];
            }
        }

        return $map;
    }

    /**
     * Simpan matriks izin baru untuk sebuah peran (Role)
     *
     * @param array<string, array<string, int>> $matrix
     */
    public static function saveRolePermissions(string $role, array $matrix): void
    {
        $db      = Database::connect();
        $modules = self::getModules();

        foreach ($modules as $mKey => $mDef) {
            $perm = $matrix[$mKey] ?? [];

            // Superadmin selalu memiliki view = 1
            $canView   = ($role === 'superadmin') ? 1 : (! empty($perm['can_view']) ? 1 : 0);
            $canCreate = in_array('create', $mDef['actions'], true) && ! empty($perm['can_create']) ? 1 : 0;
            $canEdit   = in_array('edit', $mDef['actions'], true) && ! empty($perm['can_edit']) ? 1 : 0;
            $canDelete = in_array('delete', $mDef['actions'], true) && ! empty($perm['can_delete']) ? 1 : 0;
            $canExport = in_array('export', $mDef['actions'], true) && ! empty($perm['can_export']) ? 1 : 0;
            $canVerify = in_array('verify', $mDef['actions'], true) && ! empty($perm['can_verify']) ? 1 : 0;

            if ($role === 'superadmin') {
                $canCreate = in_array('create', $mDef['actions'], true) ? 1 : 0;
                $canEdit   = in_array('edit', $mDef['actions'], true) ? 1 : 0;
                $canDelete = in_array('delete', $mDef['actions'], true) ? 1 : 0;
                $canExport = in_array('export', $mDef['actions'], true) ? 1 : 0;
                $canVerify = in_array('verify', $mDef['actions'], true) ? 1 : 0;
            }

            $existing = $db->table('role_permissions')
                ->where('role', $role)
                ->where('menu_key', $mKey)
                ->get()
                ->getRowArray();

            $data = [
                'can_view'   => $canView,
                'can_create' => $canCreate,
                'can_edit'   => $canEdit,
                'can_delete' => $canDelete,
                'can_export' => $canExport,
                'can_verify' => $canVerify,
            ];

            if ($existing) {
                $db->table('role_permissions')->where('id', (int) $existing['id'])->update($data);
            } else {
                $data['role']     = $role;
                $data['menu_key'] = $mKey;
                $db->table('role_permissions')->insert($data);
            }
        }
    }

    /**
     * Reset izin peran kembali ke default
     */
    public static function resetRoleToDefault(string $role): void
    {
        $defaults = self::getDefaultPermissionsForRole($role);
        self::saveRolePermissions($role, $defaults);
    }

    /**
     * Ambil izin efektif untuk seorang user (apakah custom atau bawaan role)
     *
     * @return array<string, array<string, int>>
     */
    public static function getUserPermissions(int $userId): array
    {
        $db   = Database::connect();
        $user = $db->table('users')->where('id', $userId)->get()->getRowArray();
        if (! $user) {
            return self::getDefaultPermissionsForRole('operator');
        }

        $role = (string) $user['role'];
        if ($role === 'superadmin') {
            return self::getDefaultPermissionsForRole('superadmin');
        }

        // Jika user memiliki custom permissions
        if (! empty($user['has_custom_permissions'])) {
            $rows = $db->table('user_permissions')->where('user_id', $userId)->get()->getResultArray();
            if (! empty($rows)) {
                $map     = [];
                $modules = self::getModules();
                foreach ($rows as $r) {
                    $map[$r['menu_key']] = [
                        'can_view'   => (int) $r['can_view'],
                        'can_create' => (int) $r['can_create'],
                        'can_edit'   => (int) $r['can_edit'],
                        'can_delete' => (int) $r['can_delete'],
                        'can_export' => (int) $r['can_export'],
                        'can_verify' => (int) $r['can_verify'],
                    ];
                }
                foreach ($modules as $k => $m) {
                    if (! isset($map[$k])) {
                        $map[$k] = [
                            'can_view'   => 0,
                            'can_create' => 0,
                            'can_edit'   => 0,
                            'can_delete' => 0,
                            'can_export' => 0,
                            'can_verify' => 0,
                        ];
                    }
                }
                return $map;
            }
        }

        // Default ambil dari role
        return self::getRolePermissions($role);
    }

    /**
     * Simpan kustomisasi izin khusus per user
     *
     * @param array<string, array<string, int>> $matrix
     */
    public static function saveUserPermissions(int $userId, bool $hasCustom, array $matrix = []): void
    {
        $db = Database::connect();
        $db->table('users')->where('id', $userId)->update([
            'has_custom_permissions' => $hasCustom ? 1 : 0,
        ]);

        $db->table('user_permissions')->where('user_id', $userId)->delete();

        if (! $hasCustom) {
            return;
        }

        $modules = self::getModules();
        foreach ($modules as $mKey => $mDef) {
            $perm = $matrix[$mKey] ?? [];

            $db->table('user_permissions')->insert([
                'user_id'    => $userId,
                'menu_key'   => $mKey,
                'can_view'   => ! empty($perm['can_view']) ? 1 : 0,
                'can_create' => in_array('create', $mDef['actions'], true) && ! empty($perm['can_create']) ? 1 : 0,
                'can_edit'   => in_array('edit', $mDef['actions'], true) && ! empty($perm['can_edit']) ? 1 : 0,
                'can_delete' => in_array('delete', $mDef['actions'], true) && ! empty($perm['can_delete']) ? 1 : 0,
                'can_export' => in_array('export', $mDef['actions'], true) && ! empty($perm['can_export']) ? 1 : 0,
                'can_verify' => in_array('verify', $mDef['actions'], true) && ! empty($perm['can_verify']) ? 1 : 0,
            ]);
        }
    }

    /**
     * Periksa apakah pengguna saat ini berhak melakukan sebuah aksi pada menu tertentu.
     *
     * @param string $action 'view', 'create', 'edit', 'delete', 'export', 'verify'
     * @param string $menuKey 'pegawai', 'payment', 'thr', dll.
     */
    public static function can(string $action, string $menuKey, ?int $userId = null, ?string $role = null): bool
    {
        $session = session();
        if ($userId === null) {
            $userId = (int) $session->get('user_id');
        }
        if ($role === null) {
            $role = (string) $session->get('role');
        }

        // Superadmin selalu diizinkan untuk semua aksi
        if ($role === 'superadmin') {
            return true;
        }

        if (! $userId) {
            return false;
        }

        // Ambil izin user (dengan cache request jika ada)
        $perms = self::getUserPermissions($userId);
        if (! isset($perms[$menuKey])) {
            return false;
        }

        $col = 'can_' . strtolower($action);
        return ! empty($perms[$menuKey][$col]);
    }

    /**
     * Periksa apakah pengguna berhak membuka menu tertentu
     */
    public static function canAccessMenu(string $menuKey, ?int $userId = null, ?string $role = null): bool
    {
        return self::can('view', $menuKey, $userId, $role);
    }
}

