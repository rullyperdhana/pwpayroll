<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\PasswordPolicy;
use App\Libraries\PermissionManager;
use App\Models\SkpdModel;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        PermissionManager::ensureRoleSchema();
        $userModel = new UserModel();
        $skpdModel = new SkpdModel();

        $activeTab    = ($this->request->getGet('tab') === 'roles') ? 'roles' : 'users';
        $selectedRole = trim((string) $this->request->getGet('role')) ?: 'operator';
        $validRoles   = PermissionManager::getRoles();

        if (! array_key_exists($selectedRole, $validRoles)) {
            $selectedRole = 'operator';
        }

        $status   = trim((string) $this->request->getGet('status')) ?: null;
        $search   = trim((string) $this->request->getGet('q')) ?: null;
        $skpdList = $skpdModel->getOrderedForDropdown();
        $skpdMap  = [];
        foreach ($skpdList as $s) {
            $skpdMap[(int) $s['id_skpd']] = (string) ($s['nama_skpd'] ?? '');
        }

        return $this->render('users/index', [
            'title'        => 'Manajemen Pengguna & Pengaturan Hak Akses Peran',
            'activeMenu'   => 'users',
            'activeTab'    => $activeTab,
            'selectedRole' => $selectedRole,
            'roles'        => $validRoles,
            'modules'      => PermissionManager::getModules(),
            'roleMatrix'   => PermissionManager::getRolePermissions($selectedRole),
            'users'        => $userModel->getUsersWithSkpd($status, $search),
            'skpdList'     => $skpdList,
            'skpdNameMap'  => $skpdMap,
            'filterStatus' => $status,
            'search'       => $search,
        ]);
    }

    public function updateStatus(int $id)
    {
        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['approved', 'rejected', 'pending'], true)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $userModel = new UserModel();
        $target    = $userModel->find($id);
        $userModel->update($id, ['status' => $status]);

        $label = $status === 'approved' ? 'disetujui' : ($status === 'rejected' ? 'ditolak' : 'diubah ke pending');
        AuditLogger::log('USER_STATUS', "Status akun " . ($target['username'] ?? "#{$id}") . " {$label}", 'users', $id);

        return redirect()->to('/users')->with('success', 'Status akun pengguna berhasil ' . $label . '.');
    }

    public function store()
    {
        PermissionManager::ensureRoleSchema();
        PasswordPolicy::ensureSchemaColumn();
        UserModel::ensureVerifikatorSkpdSchema();

        $username    = trim((string) $this->request->getPost('username'));
        $email       = trim((string) $this->request->getPost('email'));
        $password    = (string) $this->request->getPost('password');
        $role        = (string) $this->request->getPost('role');
        $institution = trim((string) $this->request->getPost('institution'));
        $mustChange  = $this->request->getPost('must_change_password') === '0' ? 0 : 1;

        if ($username === '' || $email === '') {
            return redirect()->back()->with('error', 'Username dan email wajib diisi.');
        }

        $pwdCheck = PasswordPolicy::validate($password);
        if (! $pwdCheck['valid']) {
            return redirect()->back()->with('error', $pwdCheck['message']);
        }

        $validRole = in_array($role, ['superadmin', 'admin', 'verifikator', 'koordinator', 'operator'], true) ? $role : 'operator';
        if (in_array($validRole, ['operator', 'koordinator'], true) && $institution === '') {
            return redirect()->back()->with('error', 'Pilih SKPD / Instansi untuk akun Operator atau Koordinator SKPD Induk.');
        }

        $verifSkpdCsv = null;
        if ($validRole === 'verifikator') {
            $verifScope = (string) $this->request->getPost('verif_scope');
            if ($verifScope === 'selected') {
                $rawCsv    = trim((string) $this->request->getPost('verifikator_skpd_csv'));
                $postedIds = $this->request->getPost('verifikator_skpd_ids');
                $cleanIds  = $rawCsv !== ''
                    ? UserModel::parseSkpdIds($rawCsv)
                    : (is_array($postedIds) ? UserModel::parseSkpdIds(implode(',', array_map('strval', $postedIds))) : []);
                if (empty($cleanIds)) {
                    return redirect()->back()->with('error', 'Pilih minimal 1 SKPD untuk Verifikator dengan cakupan SKPD tertentu, atau pilih Seluruh SKPD.');
                }
                $verifSkpdCsv = implode(',', $cleanIds);
            }
        }

        $userModel = new UserModel();
        if ($userModel->where('username', $username)->orWhere('email', $email)->first()) {
            return redirect()->back()->with('error', 'Username atau email sudah digunakan.');
        }

        $newId = (int) $userModel->insert([
            'username'                => $username,
            'email'                   => $email,
            'password'                => password_hash($password, PASSWORD_BCRYPT),
            'role'                    => $validRole,
            'has_custom_permissions'  => 0,
            'institution'             => in_array($validRole, ['operator', 'koordinator'], true) ? $institution : '',
            'verifikator_skpd_ids'    => $verifSkpdCsv,
            'app_access'              => 'payroll',
            'status'                  => 'approved',
            'must_change_password'    => $mustChange,
        ], true);

        $scopeLog = ($validRole === 'verifikator' && $verifSkpdCsv !== null)
            ? ' [SKPD Verifikator: ' . count(explode(',', $verifSkpdCsv)) . ' SKPD]'
            : '';
        AuditLogger::log('CREATE_USER', "Membuat akun baru {$username} dengan peran {$validRole}{$scopeLog}" . ($mustChange ? ' (wajib ganti password saat login pertama)' : ''), 'users', $newId);

        return redirect()->to('/users')->with('success', 'Akun pengguna ' . $username . ' (' . strtoupper($validRole) . ') berhasil dibuat.');
    }

    public function updateUser(int $id)
    {
        PermissionManager::ensureRoleSchema();
        UserModel::ensureVerifikatorSkpdSchema();
        $userModel = new UserModel();
        $target    = $userModel->find($id);
        if (! $target) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $email       = trim((string) $this->request->getPost('email'));
        $role        = (string) $this->request->getPost('role');
        $institution = trim((string) $this->request->getPost('institution'));

        $validRole = in_array($role, ['superadmin', 'admin', 'verifikator', 'koordinator', 'operator'], true) ? $role : $target['role'];

        if (in_array($validRole, ['operator', 'koordinator'], true) && $institution === '') {
            return redirect()->back()->with('error', 'Pilih SKPD / Instansi untuk akun Operator atau Koordinator.');
        }

        $verifSkpdCsv = null;
        if ($validRole === 'verifikator') {
            $verifScope = (string) $this->request->getPost('verif_scope');
            if ($verifScope === 'selected') {
                $rawCsv    = trim((string) $this->request->getPost('verifikator_skpd_csv'));
                $postedIds = $this->request->getPost('verifikator_skpd_ids');
                $cleanIds  = $rawCsv !== ''
                    ? UserModel::parseSkpdIds($rawCsv)
                    : (is_array($postedIds) ? UserModel::parseSkpdIds(implode(',', array_map('strval', $postedIds))) : []);
                if (empty($cleanIds)) {
                    return redirect()->back()->with('error', 'Pilih minimal 1 SKPD untuk Verifikator dengan cakupan SKPD tertentu, atau pilih Seluruh SKPD.');
                }
                $verifSkpdCsv = implode(',', $cleanIds);
            }
        }

        // Email duplicate check if changed
        if ($email !== '' && $email !== $target['email']) {
            $existing = $userModel->where('email', $email)->where('id !=', $id)->first();
            if ($existing) {
                return redirect()->back()->with('error', 'Alamat email sudah digunakan oleh pengguna lain.');
            }
        }

        $userModel->update($id, [
            'email'                => $email ?: $target['email'],
            'role'                 => $validRole,
            'institution'          => in_array($validRole, ['operator', 'koordinator'], true) ? $institution : '',
            'verifikator_skpd_ids' => $verifSkpdCsv,
        ]);

        $scopeLog = ($validRole === 'verifikator')
            ? ($verifSkpdCsv !== null ? ' · Cakupan: ' . count(explode(',', $verifSkpdCsv)) . ' SKPD tertentu' : ' · Cakupan: Seluruh SKPD')
            : '';
        AuditLogger::log('UPDATE_USER', "Memperbarui profil pengguna {$target['username']} (Peran: " . strtoupper($validRole) . "{$scopeLog})", 'users', $id);

        return redirect()->to('/users')->with('success', 'Data pengguna ' . $target['username'] . ' berhasil diperbarui.');
    }

    public function resetPassword(int $id)
    {
        PasswordPolicy::ensureSchemaColumn();

        $newPassword = (string) $this->request->getPost('new_password');
        $mustChange  = $this->request->getPost('must_change_password') === '0' ? 0 : 1;

        $pwdCheck = PasswordPolicy::validate($newPassword);
        if (! $pwdCheck['valid']) {
            return redirect()->back()->with('error', $pwdCheck['message']);
        }

        $userModel = new UserModel();
        $target    = $userModel->find($id);
        $userModel->update($id, [
            'password'             => password_hash($newPassword, PASSWORD_BCRYPT),
            'must_change_password' => $mustChange,
        ]);

        AuditLogger::log('RESET_USER_PASSWORD', "Reset kata sandi untuk akun " . ($target['username'] ?? "#{$id}") . ($mustChange ? ' (wajib ganti password saat login berikutnya)' : ''), 'users', $id);

        return redirect()->to('/users')->with('success', 'Kata sandi pengguna berhasil direset' . ($mustChange ? ' dan pengguna diwajibkan mengganti kata sandi saat login berikutnya.' : '.'));
    }

    public function delete(int $id)
    {
        if ($id === (int) $this->session->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }
        $userModel = new UserModel();
        $target    = $userModel->find($id);
        $userModel->delete($id);

        AuditLogger::log('DELETE_USER', "Menghapus akun pengguna " . ($target['username'] ?? "#{$id}"), 'users', $id);

        return redirect()->to('/users')->with('success', 'Akun pengguna berhasil dihapus.');
    }

    /**
     * Simpan pembaruan matriks hak akses per peran (Role Permissions)
     */
    public function saveRolePermissions()
    {
        $role  = (string) $this->request->getPost('role');
        $perms = (array) $this->request->getPost('perms');

        $validRoles = PermissionManager::getRoles();
        if (! array_key_exists($role, $validRoles)) {
            return redirect()->to('/users?tab=roles')->with('error', 'Peran (Role) tidak valid.');
        }

        PermissionManager::saveRolePermissions($role, $perms);

        AuditLogger::log(
            'UPDATE_ROLE_PERMS',
            "Memperbarui hak akses matriks peran: " . ($validRoles[$role] ?? $role),
            'role_permissions'
        );

        return redirect()->to('/users?tab=roles&role=' . urlencode($role))
            ->with('success', 'Matriks hak akses untuk peran ' . strtoupper($role) . ' (' . ($validRoles[$role] ?? '') . ') berhasil disimpan.');
    }

    /**
     * Reset hak akses peran ke pengaturan pabrik (default)
     */
    public function resetRolePermissions()
    {
        $role = (string) $this->request->getPost('role');
        $validRoles = PermissionManager::getRoles();

        if (! array_key_exists($role, $validRoles)) {
            return redirect()->to('/users?tab=roles')->with('error', 'Peran tidak valid.');
        }

        PermissionManager::resetRoleToDefault($role);

        AuditLogger::log(
            'RESET_ROLE_PERMS',
            "Mereset hak akses peran " . ($validRoles[$role] ?? $role) . " ke default",
            'role_permissions'
        );

        return redirect()->to('/users?tab=roles&role=' . urlencode($role))
            ->with('success', 'Hak akses peran ' . strtoupper($role) . ' berhasil dikembalikan ke standar awal sistem.');
    }

    /**
     * AJAX: Ambil data izin kustom pengguna untuk modal
     */
    public function getUserPermissionsAjax(int $id)
    {
        $userModel = new UserModel();
        $user      = $userModel->find($id);

        if (! $user) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Pengguna tidak ditemukan.']);
        }

        $role      = (string) $user['role'];
        $rolePerms = PermissionManager::getRolePermissions($role);
        $userPerms = PermissionManager::getUserPermissions($id);
        $modules   = PermissionManager::getModules();

        return $this->response->setJSON([
            'success'                 => true,
            'user'                    => [
                'id'                      => (int) $user['id'],
                'username'                => $user['username'],
                'email'                   => $user['email'],
                'role'                    => $user['role'],
                'institution'             => $user['institution'],
                'has_custom_permissions' => (int) ($user['has_custom_permissions'] ?? 0),
            ],
            'modules'                 => $modules,
            'role_permissions'        => $rolePerms,
            'user_permissions'        => $userPerms,
        ]);
    }

    /**
     * Simpan pengaturan hak akses khusus seorang user
     */
    public function saveUserPermissions(int $id)
    {
        $userModel = new UserModel();
        $user      = $userModel->find($id);

        if (! $user) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $useRoleDefault = ($this->request->getPost('use_role_default') === '1');
        $hasCustom      = ! $useRoleDefault;
        $perms          = (array) $this->request->getPost('perms');

        PermissionManager::saveUserPermissions($id, $hasCustom, $perms);

        $msg = $hasCustom
            ? "Hak akses kustom khusus untuk pengguna {$user['username']} berhasil disimpan."
            : "Pengguna {$user['username']} dikembalikan menggunakan hak akses standar peran (" . strtoupper($user['role']) . ").";

        AuditLogger::log('USER_PERMISSIONS', $msg, 'users', $id);

        return redirect()->to('/users')->with('success', $msg);
    }
}
