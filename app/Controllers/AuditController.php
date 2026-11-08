<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\WhatsAppGateway;
use App\Models\AuditLogModel;
use App\Models\BankAccountLogModel;
use App\Models\BankAccountSubmissionModel;
use App\Models\SkpdModel;
use Config\Database;

class AuditController extends BaseController
{
    public function index()
    {
        if (! $this->canAccess('audit-logs')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Audit Trail.');
        }

        $model  = new AuditLogModel();
        $action = trim((string) $this->request->getGet('action')) ?: null;
        $search = trim((string) $this->request->getGet('q')) ?: null;

        $db      = Database::connect();
        $actions = $db->query("SELECT DISTINCT action FROM audit_logs ORDER BY action ASC")->getResultArray();

        $logs = $model->getFiltered($action, $search, 30);

        return $this->render('audit/index', [
            'title'        => 'Audit Trail & Log Aktivitas Sistem',
            'activeMenu'   => 'audit-logs',
            'logs'         => $logs,
            'pager'        => $model->pager,
            'actions'      => $actions,
            'filterAction' => $action ?? '',
            'search'       => $search ?? '',
        ]);
    }

    /**
     * Audit Trail Perubahan Nomor Rekening Bank Kalsel, Antrean Pengajuan (Skema 3), & Deteksi Rekening Ganda.
     */
    public function rekening()
    {
        if (! $this->canAccess('audit-rekening') && ! $this->canAccess('audit-logs') && ! $this->isSuper && ! $this->isAdminBpkad && ! $this->isKoordinator && ! $this->isSkpdRole) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin melihat audit rekening.');
        }

        $logModel  = new BankAccountLogModel();
        $submModel = new BankAccountSubmissionModel();

        $search  = trim((string) $this->request->getGet('q')) ?: null;
        $skpdId  = (int) $this->request->getGet('skpd_id') ?: null;
        $perPage = (int) ($this->request->getGet('per_page') ?: 25);
        if (! in_array($perPage, [15, 25, 50, 100], true)) {
            $perPage = 25;
        }

        $scopedIds = $this->allowedSkpdIds;

        // Hitung antrean pending yang memerlukan persetujuan operator
        $pendingCount = $submModel->countPending($skpdId, $scopedIds);

        // Status filter untuk tab pengajuan
        $submStatus = trim((string) $this->request->getGet('status')) ?: null;

        $submissions = $submModel->getSubmissionsPaginated($submStatus, $skpdId, $search, $scopedIds, $perPage);
        $submPager   = $submModel->pager;

        $logs       = $logModel->getLogsPaginated($skpdId, $search, $scopedIds, $perPage);
        $duplicates = $logModel->getDuplicateAccounts($scopedIds);
        $skpdList   = $this->getScopedSkpdDropdown();

        // Tentukan tab aktif awal (default: antrean jika ada pending, selain itu riwayat logs)
        $defaultTab = ($pendingCount > 0) ? 'submissions' : 'logs';
        $activeTab  = trim((string) $this->request->getGet('tab')) ?: $defaultTab;
        if (! in_array($activeTab, ['submissions', 'logs', 'dup'], true)) {
            $activeTab = $defaultTab;
        }

        return $this->render('audit/rekening', [
            'title'        => 'Pengawasan & Verifikasi Rekening Bank Kalsel',
            'activeMenu'   => 'audit-rekening',
            'submissions'  => $submissions,
            'submPager'    => $submPager,
            'pendingCount' => $pendingCount,
            'submStatus'   => $submStatus,
            'activeTab'    => $activeTab,
            'logs'         => $logs,
            'pager'        => $logModel->pager,
            'totalLogs'    => $logModel->pager->getTotal('default'),
            'duplicates'   => $duplicates,
            'skpdList'     => $skpdList,
            'canFilterSkpd'=> ($this->isSuper || $this->isKoordinator || count($skpdList) > 1),
            'search'       => $search ?? '',
            'selectedSkpd' => $skpdId,
            'perPage'      => $perPage,
        ]);
    }

    /**
     * Setujui (Approve) Pengajuan Perubahan Rekening Pegawai (Skema 3).
     */
    public function approveSubmission(int $id)
    {
        if (! $this->canAccess('audit-rekening') && ! $this->canAccess('audit-logs') && ! $this->isSuper && ! $this->isAdminBpkad && ! $this->isKoordinator && ! $this->isSkpdRole) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin menyetujui perubahan rekening.');
        }

        $submModel = new BankAccountSubmissionModel();
        $subm      = $submModel->find($id);

        if (! $subm) {
            return redirect()->back()->with('error', 'Data pengajuan rekening tidak ditemukan.');
        }

        if ($subm['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Pengajuan ini sudah diproses sebelumnya (Status: ' . $subm['status'] . ').');
        }

        if (! $this->canAccessSkpd((int) $subm['skpd_id'])) {
            return redirect()->back()->with('error', 'Akses ditolak: Unit kerja di luar kewenangan akun Anda.');
        }

        $catatan  = trim((string) $this->request->getPost('catatan')) ?: 'Pengajuan perubahan rekening disetujui setelah verifikasi buku tabungan.';
        $userId   = (int) $this->session->get('user_id');
        $username = (string) ($this->session->get('username') ?: 'operator');
        $now      = date('Y-m-d H:i:s');
        $ip       = (string) $this->request->getIPAddress();

        $db = Database::connect();

        // 1. Perbarui Master Data Pegawai di pegawai_pw
        $upData = [
            'no_rekening'   => $subm['no_rek_baru'],
            'nama_bank'     => $subm['bank_baru'] ?: 'BANK KALSEL',
            'nama_rekening' => $subm['nama_rek_baru'],
            'updated_at'    => $now,
        ];
        if (! empty($subm['no_hp_baru'])) {
            $upData['no_hp'] = $subm['no_hp_baru'];
        }
        $db->table('pegawai_pw')->where('id', (int) $subm['employee_id'])->update($upData);

        // 2. Catat riwayat audit resmi di bank_account_logs
        $logModel = new BankAccountLogModel();
        $logModel->insert([
            'employee_id'         => (int) $subm['employee_id'],
            'nip'                 => $subm['nip'],
            'nama'                => $subm['nama'],
            'skpd_id'             => (int) $subm['skpd_id'],
            'nama_skpd'           => $subm['nama_skpd'],
            'bank_lama'           => $subm['bank_lama'] ?: 'BANK KALSEL',
            'no_rek_lama'         => $subm['no_rek_lama'] ?: '-',
            'nama_rek_lama'       => $subm['nama_rek_lama'] ?: '-',
            'bank_baru'           => $subm['bank_baru'] ?: 'BANK KALSEL',
            'no_rek_baru'         => $subm['no_rek_baru'],
            'nama_rek_baru'       => $subm['nama_rek_baru'],
            'alasan'              => 'Disetujui Operator (ID #' . $subm['id'] . '): ' . ($subm['alasan'] ?: 'Perubahan rekening'),
            'file_buku_tabungan'  => $subm['file_buku_tabungan'],
            'changed_by_user_id'  => $userId,
            'changed_by_username' => $username,
            'ip_address'          => $ip,
            'created_at'          => $now,
        ]);

        // 3. Update status pengajuan di bank_account_submissions
        $submModel->update($id, [
            'status'               => 'approved',
            'catatan_verifikator'  => $catatan,
            'verified_by_user_id'  => $userId,
            'verified_by_username' => $username,
            'verified_at'          => $now,
            'updated_at'           => $now,
        ]);

        // 4. Kirim notifikasi WhatsApp ke pegawai
        $targetPhone = $subm['no_hp_baru'] ?: $subm['no_hp_lama'];
        if (! empty($targetPhone)) {
            $waMsg = "Halo Bapak/Ibu *{$subm['nama']}*,\n\n"
                   . "Kabar baik! Pengajuan perubahan nomor rekening Bank Kalsel Anda telah *DISETUJUI* oleh Operator SKPD.\n\n"
                   . "✅ *Rincian Rekening Baru Aktif:*\n"
                   . "• Bank Penyalur: BANK KALSEL\n"
                   . "• No. Rekening: *{$subm['no_rek_baru']}*\n"
                   . "• Atas Nama: {$subm['nama_rek_baru']}\n"
                   . "• Catatan Verifikasi: {$catatan}\n\n"
                   . "Rekening baru Anda telah resmi terpasang di sistem PW-PAYROLL dan siap digunakan untuk penyaluran gaji berikutnya.";
            WhatsAppGateway::sendSingle($targetPhone, $waMsg);
        }

        AuditLogger::log(
            'APPROVE_REKENING_SUBMISSION',
            "Operator {$username} menyetujui perubahan rekening {$subm['nama']} ({$subm['nip']}) ke {$subm['no_rek_baru']}",
            'bank_account_submissions',
            $id
        );

        return redirect()->to('/audit-rekening?tab=submissions')->with('success', 'Pengajuan rekening atas nama ' . $subm['nama'] . ' berhasil disetujui & master data pegawai telah diperbarui.');
    }

    /**
     * Tolak (Reject) Pengajuan Perubahan Rekening Pegawai.
     */
    public function rejectSubmission(int $id)
    {
        if (! $this->canAccess('audit-rekening') && ! $this->canAccess('audit-logs') && ! $this->isSuper && ! $this->isAdminBpkad && ! $this->isKoordinator && ! $this->isSkpdRole) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $submModel = new BankAccountSubmissionModel();
        $subm      = $submModel->find($id);

        if (! $subm) {
            return redirect()->back()->with('error', 'Data pengajuan tidak ditemukan.');
        }

        if ($subm['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        if (! $this->canAccessSkpd((int) $subm['skpd_id'])) {
            return redirect()->back()->with('error', 'Akses ditolak: Unit kerja di luar kewenangan akun Anda.');
        }

        $catatan = trim((string) $this->request->getPost('catatan'));
        if (empty($catatan)) {
            return redirect()->back()->with('error', 'Alasan penolakan wajib diisi agar pegawai mengetahui alasan berkas belum dapat diterima.');
        }

        $userId   = (int) $this->session->get('user_id');
        $username = (string) ($this->session->get('username') ?: 'operator');
        $now      = date('Y-m-d H:i:s');

        // Update status menjadi 'rejected'
        $submModel->update($id, [
            'status'               => 'rejected',
            'catatan_verifikator'  => $catatan,
            'verified_by_user_id'  => $userId,
            'verified_by_username' => $username,
            'verified_at'          => $now,
            'updated_at'           => $now,
        ]);

        // Kirim WhatsApp pemberitahuan penolakan
        $targetPhone = $subm['no_hp_baru'] ?: $subm['no_hp_lama'];
        if (! empty($targetPhone)) {
            $waMsg = "Halo Bapak/Ibu *{$subm['nama']}*,\n\n"
                   . "Mohon maaf, pengajuan perubahan nomor rekening Bank Kalsel Anda *TIDAK DAPAT DISETUJUI* oleh Operator SKPD.\n\n"
                   . "⚠️ *Alasan Penolakan:*\n"
                   . "{$catatan}\n\n"
                   . "Rekening Anda tetap menggunakan rekening lama (" . ($subm['no_rek_lama'] ?: '-') . ").\n"
                   . "Silakan ajukan kembali melalui Portal Pegawai atau hubungi Operator Kepegawaian SKPD Anda dengan melampirkan foto buku tabungan yang jelas.";
            WhatsAppGateway::sendSingle($targetPhone, $waMsg);
        }

        AuditLogger::log(
            'REJECT_REKENING_SUBMISSION',
            "Operator {$username} menolak pengajuan ganti rekening {$subm['nama']}. Alasan: {$catatan}",
            'bank_account_submissions',
            $id
        );

        return redirect()->to('/audit-rekening?tab=submissions')->with('warning', 'Pengajuan perubahan rekening telah ditolak. Notifikasi penjelasan telah dikirim ke WhatsApp pegawai.');
    }

    /**
     * Unduh berkas scan/foto buku tabungan pendukung perubahan rekening.
     */
    public function downloadBukuTabungan(string $filename)
    {
        if (! $this->canAccess('audit-rekening') && ! $this->canAccess('audit-logs') && ! $this->isSuper && ! $this->isAdminBpkad && ! $this->isKoordinator && ! $this->isSkpdRole) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $cleanFilename = basename($filename);
        $filepath      = FCPATH . 'uploads/buku_tabungan/' . $cleanFilename;

        if (! file_exists($filepath)) {
            return redirect()->back()->with('error', 'Berkas buku tabungan tidak ditemukan di server.');
        }

        return $this->response->download($filepath, null);
    }
}
