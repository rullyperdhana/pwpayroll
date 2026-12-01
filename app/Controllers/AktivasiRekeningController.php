<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\WhatsAppGateway;
use App\Models\BankAccountLogModel;
use App\Models\BankAccountSubmissionModel;
use App\Models\SkpdModel;
use Config\Database;

class AktivasiRekeningController extends BaseController
{
    /**
     * Halaman Publik Mandiri: Aktivasi Rekening Bank Kalsel & Nomor WhatsApp Pegawai PPPK-PW.
     */
    public function index()
    {
        return redirect()->to('/login')->with('error', 'Fitur aktivasi/update rekening mandiri oleh pegawai telah dinonaktifkan. Hubungi Operator SKPD / Admin BPKAD untuk pembaruan rekening.');
    }

    private function _disabledIndex()
    {
        $skpdModel = new SkpdModel();
        $skpdList  = $skpdModel->getOrderedForDropdown();

        // Cek apakah pegawai sudah login via portal
        $prefill = null;
        if ($this->session->get('portal_logged_in') && $this->session->get('portal_emp_id')) {
            $db  = Database::connect();
            $emp = $db->table('pegawai_pw p')
                ->select('p.id, p.idskpd, p.nip, p.nama, p.nik, p.jabatan, p.skpd, p.no_rekening, p.nama_bank, p.nama_rekening, p.no_hp')
                ->where('p.id', (int) $this->session->get('portal_emp_id'))
                ->get()
                ->getRowArray();
            if ($emp) {
                $prefill = $emp;
            }
        }

        return view('portal/aktivasi_rekening', [
            'title'    => 'Aktivasi & Pembaruan Rekening Bank Kalsel Mandiri — Pemprov Kalsel',
            'skpdList' => $skpdList,
            'prefill'  => $prefill,
        ]);
    }

    /**
     * Endpoint Verifikasi Identitas Pegawai (NIP, NIK 16 Digit, dan Unit Kerja SKPD).
     */
    public function verifyIdentity()
    {
        return $this->response->setStatusCode(403)->setJSON([
            'success' => false,
            'message' => 'Fitur aktivasi/update rekening mandiri oleh pegawai telah dinonaktifkan.',
        ]);
    }

    private function _disabledVerifyIdentity()
    {
        $nip    = preg_replace('/\D/', '', (string) $this->request->getPost('nip'));
        $nik    = preg_replace('/\D/', '', (string) $this->request->getPost('nik'));
        $skpdId = (int) $this->request->getPost('skpd_id');
        $ip     = (string) $this->request->getIPAddress();

        if (empty($nip) || strlen($nip) < 10) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'NIP wajib diisi dengan benar.',
            ]);
        }

        if (empty($nik) || strlen($nik) !== 16) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'NIK KTP harus tepat 16 digit angka.',
            ]);
        }

        if ($skpdId <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Silakan pilih Unit Kerja (SKPD) tempat Anda bertugas.',
            ]);
        }

        // Rate limiting: cegah brute force percobaan pencocokan data
        $db          = Database::connect();
        $windowStart = date('Y-m-d H:i:s', time() - 900);
        $failCount   = (int) $db->table('login_attempts')
            ->where('success', 0)
            ->where('attempted_at >=', $windowStart)
            ->groupStart()
                ->where('ip_address', $ip)
                ->orWhere('username', 'rek_verify:' . $nip)
            ->groupEnd()
            ->countAllResults();

        if ($failCount >= 10) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terlalu banyak percobaan yang tidak cocok. Silakan tunggu 15 menit atau hubungi Operator Kepegawaian SKPD Anda.',
            ]);
        }

        // Query pencocokan presisi NIP + NIK + SKPD
        $emp = $db->table('pegawai_pw p')
            ->select('p.id, p.idskpd, p.nip, p.nama, p.nik, p.jabatan, p.skpd, p.no_rekening, p.nama_bank, p.nama_rekening, p.no_hp, p.status_aktif, s.nama_skpd')
            ->join('skpd s', 's.id_skpd = p.idskpd', 'left')
            ->where('p.nip', $nip)
            ->where('p.nik', $nik)
            ->where('p.idskpd', $skpdId)
            ->get()
            ->getRowArray();

        $matched = ($emp !== null);

        // Catat attempt
        $db->table('login_attempts')->insert([
            'ip_address'   => $ip,
            'username'     => 'rek_verify:' . substr($nip, 0, 30),
            'success'      => $matched ? 1 : 0,
            'attempted_at' => date('Y-m-d H:i:s'),
        ]);

        if (! $matched) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak cocok! Pastikan NIP, NIK 16 digit, dan Unit Kerja SKPD sesuai dengan berkas resmi Anda.',
            ]);
        }

        if (($emp['status_aktif'] ?? 'Aktif') !== 'Aktif') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Status kepegawaian Anda tercatat ' . ($emp['status_aktif'] ?: 'Nonaktif') . '. Layanan aktivasi mandiri hanya untuk pegawai berstatus Aktif.',
            ]);
        }

        $submModel = new BankAccountSubmissionModel();
        $pending   = $submModel->where('employee_id', (int) $emp['id'])
            ->where('status', 'pending')
            ->orderBy('id', 'DESC')
            ->first();

        $currentRek   = trim((string) ($emp['no_rekening'] ?? ''));
        $hasRekening  = ($currentRek !== '');
        $mode         = $hasRekening ? 'perubahan_rekening' : 'aktivasi_awal';

        // Masked NIK: 4 digit depan + bintang + 4 digit belakang
        $cleanNik  = (string) $emp['nik'];
        $maskedNik = strlen($cleanNik) >= 8
            ? substr($cleanNik, 0, 4) . str_repeat('•', strlen($cleanNik) - 8) . substr($cleanNik, -4)
            : str_repeat('•', strlen($cleanNik));

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Identitas pegawai berhasil diverifikasi.',
            'data'    => [
                'employee_id'      => (int) $emp['id'],
                'nip'              => $emp['nip'],
                'nama'             => $emp['nama'],
                'jabatan'          => $emp['jabatan'] ?: '-',
                'nama_skpd'        => $emp['nama_skpd'] ?: $emp['skpd'],
                'idskpd'           => (int) $emp['idskpd'],
                'masked_nik'       => $maskedNik,
                'mode'             => $mode,
                'no_rekening_lama' => $currentRek,
                'nama_bank_lama'   => $emp['nama_bank'] ?: 'BANK KALSEL',
                'nama_rek_lama'    => $emp['nama_rekening'] ?: '',
                'no_hp_lama'       => $emp['no_hp'] ?: '',
                'has_pending'      => ($pending !== null),
                'pending_info'     => $pending ? [
                    'id'          => (int) $pending['id'],
                    'created_at'  => $pending['created_at'],
                    'no_rek_baru' => $pending['no_rek_baru'],
                    'status'      => $pending['status'],
                ] : null,
            ],
        ]);
    }

    /**
     * Simpan Pengajuan Aktivasi / Perubahan Rekening Bank (Skema 3: Model Hibrida / Cerdas).
     */
    public function save()
    {
        return $this->response->setStatusCode(403)->setJSON([
            'success' => false,
            'message' => 'Fitur aktivasi/update rekening mandiri oleh pegawai telah dinonaktifkan.',
        ]);
    }

    private function _disabledSave()
    {
        $employeeId = (int) $this->request->getPost('employee_id');
        $nip        = preg_replace('/\D/', '', (string) $this->request->getPost('nip'));
        $nik        = preg_replace('/\D/', '', (string) $this->request->getPost('nik'));
        $skpdId     = (int) $this->request->getPost('skpd_id');

        $noRekBaru        = preg_replace('/\D/', '', (string) $this->request->getPost('no_rek_baru'));
        $noRekBaruConfirm = preg_replace('/\D/', '', (string) $this->request->getPost('no_rek_baru_confirm'));
        $namaRekBaru      = strtoupper(trim((string) $this->request->getPost('nama_rek_baru')));
        $noHpBaru         = trim((string) $this->request->getPost('no_hp_baru'));
        $alasan           = trim((string) $this->request->getPost('alasan'));
        $ip               = (string) $this->request->getIPAddress();
        $userAgent        = substr((string) ($this->request->getUserAgent() ?? ''), 0, 250);

        // 1. Verifikasi Ulang Keamanan Identitas Server-Side
        $db  = Database::connect();
        $emp = $db->table('pegawai_pw p')
            ->select('p.*, s.nama_skpd')
            ->join('skpd s', 's.id_skpd = p.idskpd', 'left')
            ->where('p.id', $employeeId)
            ->where('p.nip', $nip)
            ->where('p.nik', $nik)
            ->where('p.idskpd', $skpdId)
            ->get()
            ->getRowArray();

        if (! $emp) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Autentikasi data gagal. Pastikan NIP, NIK, dan Unit Kerja sesuai.',
            ]);
        }

        if (($emp['status_aktif'] ?? 'Aktif') !== 'Aktif') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pegawai tidak berstatus aktif.',
            ]);
        }

        // Cek pengajuan pending yang sedang berjalan
        $submModel = new BankAccountSubmissionModel();
        $hasPending = $submModel->hasPendingSubmission($employeeId);
        if ($hasPending) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda masih memiliki permohonan rekening yang sedang menunggu verifikasi Operator SKPD. Mohon tunggu proses tersebut selesai.',
            ]);
        }

        // 2. Validasi Nomor Rekening Bank Kalsel
        if (strlen($noRekBaru) < 8 || strlen($noRekBaru) > 20) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Nomor rekening Bank Kalsel harus berupa angka antara 8 hingga 20 digit.',
            ]);
        }

        if ($noRekBaru !== $noRekBaruConfirm) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Konfirmasi nomor rekening tidak sama dengan nomor rekening baru.',
            ]);
        }

        // 3. Validasi Nama Pemilik Rekening
        if (strlen($namaRekBaru) < 3) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Nama pemilik rekening wajib diisi sesuai yang tercetak pada buku tabungan.',
            ]);
        }

        // 4. Validasi & Normalisasi Nomor WhatsApp
        $cleanPhone = WhatsAppGateway::normalizePhone($noHpBaru);
        if (! $cleanPhone || strlen($cleanPhone) < 10 || strlen($cleanPhone) > 16) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Nomor WhatsApp tidak valid. Format: 08xxxxxxxxxx atau 628xxxxxxxxxx.',
            ]);
        }

        // 5. Anti-Fraud: Cek apakah nomor rekening sudah dipakai oleh pegawai aktif lain
        $duplicate = $db->table('pegawai_pw')
            ->select('id, nip, nama')
            ->where('no_rekening', $noRekBaru)
            ->where('id !=', $employeeId)
            ->where('status_aktif', 'Aktif')
            ->get()
            ->getRowArray();

        if ($duplicate) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Peringatan Keamanan: Nomor rekening tersebut sudah terdaftar pada pegawai lain di sistem. Demi keamanan dana penggajian, penggunaan rekening bersama tidak diizinkan. Silakan hubungi Operator SKPD / BPKAD.',
            ]);
        }

        // 6. Validasi Unggah Berkas Buku Tabungan
        $file = $this->request->getFile('file_buku_tabungan');
        if (! $file || ! $file->isValid()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Foto / scan halaman depan buku tabungan Bank Kalsel wajib diunggah.',
            ]);
        }

        $validMimes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
        if (! in_array($file->getMimeType(), $validMimes, true)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Format berkas buku tabungan harus berupa JPG, PNG, atau PDF.',
            ]);
        }

        if ($file->getSizeByUnit('kb') > 2048) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ukuran berkas buku tabungan maksimal 2 MB.',
            ]);
        }

        // Simpan berkas ke public/uploads/buku_tabungan/
        $uploadDir = FCPATH . 'uploads/buku_tabungan';
        if (! is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }

        $ext      = $file->guessExtension() ?: 'jpg';
        $filename = 'buku_' . $employeeId . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move($uploadDir, $filename);

        $currentRek  = trim((string) ($emp['no_rekening'] ?? ''));
        $isPerdana   = ($currentRek === '');
        $skpdNama    = (string) ($emp['nama_skpd'] ?: $emp['skpd']);

        // =========================================================================
        // SKEMA 3 IMPLEMENTATION
        // =========================================================================

        if ($isPerdana) {
            // ---------------------------------------------------------------------
            // KONDISI A: AKTIVASI AWAL / PERDANA (LANGSUNG AKTIF / AUTO-APPROVED)
            // ---------------------------------------------------------------------

            // 1. Langsung update data di master pegawai_pw
            $db->table('pegawai_pw')
                ->where('id', $employeeId)
                ->update([
                    'no_rekening'   => $noRekBaru,
                    'nama_bank'     => 'BANK KALSEL',
                    'nama_rekening' => $namaRekBaru,
                    'no_hp'         => $cleanPhone,
                    'updated_at'    => date('Y-m-d H:i:s'),
                ]);

            // 2. Catat riwayat audit di bank_account_logs
            $logModel = new BankAccountLogModel();
            $logModel->insert([
                'employee_id'         => $employeeId,
                'nip'                 => $emp['nip'],
                'nama'                => $emp['nama'],
                'skpd_id'             => (int) $emp['idskpd'],
                'nama_skpd'           => $skpdNama,
                'bank_lama'           => '-',
                'no_rek_lama'         => '-',
                'nama_rek_lama'       => '-',
                'bank_baru'           => 'BANK KALSEL',
                'no_rek_baru'         => $noRekBaru,
                'nama_rek_baru'       => $namaRekBaru,
                'alasan'              => 'Aktivasi rekening perdana mandiri oleh pegawai',
                'file_buku_tabungan'  => $filename,
                'changed_by_user_id'  => null,
                'changed_by_username' => 'MANDIRI: ' . $emp['nip'],
                'ip_address'          => $ip,
                'created_at'          => date('Y-m-d H:i:s'),
            ]);

            // 3. Catat di bank_account_submissions dengan status 'approved'
            $submissionId = $submModel->insert([
                'employee_id'          => $employeeId,
                'nip'                  => $emp['nip'],
                'nama'                 => $emp['nama'],
                'skpd_id'              => (int) $emp['idskpd'],
                'nama_skpd'            => $skpdNama,
                'submission_type'      => 'aktivasi_awal',
                'bank_lama'            => null,
                'no_rek_lama'          => null,
                'nama_rek_lama'        => null,
                'no_hp_lama'           => $emp['no_hp'] ?: null,
                'bank_baru'            => 'BANK KALSEL',
                'no_rek_baru'          => $noRekBaru,
                'nama_rek_baru'        => $namaRekBaru,
                'no_hp_baru'           => $cleanPhone,
                'alasan'               => 'Aktivasi rekening perdana mandiri',
                'file_buku_tabungan'   => $filename,
                'status'               => 'approved',
                'catatan_verifikator'  => 'Aktivasi mandiri perdana diverifikasi otomatis oleh sistem.',
                'verified_by_user_id'  => null,
                'verified_by_username' => 'SISTEM (AUTO-VERIFIED)',
                'verified_at'          => date('Y-m-d H:i:s'),
                'ip_address'           => $ip,
                'user_agent'           => $userAgent,
                'created_at'           => date('Y-m-d H:i:s'),
            ]);

            // 4. Kirim Konfirmasi WhatsApp
            $waMessage = "Halo Bapak/Ibu *{$emp['nama']}*,\n\n"
                       . "Selamat! Aktivasi rekening Bank Kalsel Anda untuk penyaluran gaji PPPK-PW Pemprov Kalsel telah *BERHASIL & LANGSUNG AKTIF*.\n\n"
                       . "📋 *Rincian Rekening:* \n"
                       . "• NIP: {$emp['nip']}\n"
                       . "• Bank Penyalur: BANK KALSEL\n"
                       . "• No. Rekening: *{$noRekBaru}*\n"
                       . "• Atas Nama: {$namaRekBaru}\n"
                       . "• No. WhatsApp: {$cleanPhone}\n"
                       . "• Unit Kerja: {$skpdNama}\n\n"
                       . "Data telah tersimpan di sistem PW-PAYROLL. Simpan pesan ini sebagai bukti aktivasi resmi.";
            WhatsAppGateway::sendSingle($cleanPhone, $waMessage);

            // Audit Trail
            AuditLogger::log(
                'AKTIVASI_REKENING_PERDANA',
                "Pegawai {$emp['nama']} ({$emp['nip']}) melakukan aktivasi rekening perdana Bank Kalsel: {$noRekBaru}",
                'pegawai_pw',
                $employeeId
            );

            return $this->response->setJSON([
                'success' => true,
                'mode'    => 'aktivasi_awal',
                'status'  => 'approved',
                'message' => 'Aktivasi rekening Bank Kalsel berhasil! Rekening Anda telah aktif langsung untuk penyaluran gaji berikutnya.',
                'receipt' => [
                    'submission_id' => (int) $submissionId,
                    'nama'          => $emp['nama'],
                    'nip'           => $emp['nip'],
                    'skpd'          => $skpdNama,
                    'no_rek_baru'   => $noRekBaru,
                    'nama_rek_baru' => $namaRekBaru,
                    'no_hp_baru'    => $cleanPhone,
                    'waktu'         => date('d/m/Y H:i:s'),
                ],
            ]);

        } else {
            // ---------------------------------------------------------------------
            // KONDISI B: PERUBAHAN / GANTI REKENING (STAGED / BUTUH VERIFIKASI)
            // ---------------------------------------------------------------------

            if (empty($alasan)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Alasan perubahan rekening wajib diisi (misal: buku tabungan hilang, pembaruan data, dll).',
                ]);
            }

            // TIDAK merubah pegawai_pw sekarang! Masukkan ke antrean verifikasi
            $submissionId = $submModel->insert([
                'employee_id'          => $employeeId,
                'nip'                  => $emp['nip'],
                'nama'                 => $emp['nama'],
                'skpd_id'              => (int) $emp['idskpd'],
                'nama_skpd'            => $skpdNama,
                'submission_type'      => 'perubahan_rekening',
                'bank_lama'            => $emp['nama_bank'] ?: 'BANK KALSEL',
                'no_rek_lama'          => $emp['no_rekening'],
                'nama_rek_lama'        => $emp['nama_rekening'],
                'no_hp_lama'           => $emp['no_hp'] ?: null,
                'bank_baru'            => 'BANK KALSEL',
                'no_rek_baru'          => $noRekBaru,
                'nama_rek_baru'        => $namaRekBaru,
                'no_hp_baru'           => $cleanPhone,
                'alasan'               => $alasan,
                'file_buku_tabungan'   => $filename,
                'status'               => 'pending',
                'catatan_verifikator'  => null,
                'ip_address'           => $ip,
                'user_agent'           => $userAgent,
                'created_at'           => date('Y-m-d H:i:s'),
            ]);

            // Kirim Notifikasi WhatsApp Peringatan / Tanda Terima Pengajuan
            $waMessage = "Halo Bapak/Ibu *{$emp['nama']}*,\n\n"
                       . "Pengajuan perubahan nomor rekening Bank Kalsel Anda telah kami terima (*ID Antrean: #{$submissionId}*).\n\n"
                       . "🔒 *Rincian Pengajuan:* \n"
                       . "• NIP: {$emp['nip']}\n"
                       . "• Rekening Lama: {$emp['no_rekening']} ({$emp['nama_rekening']})\n"
                       . "• Rekening Baru: *{$noRekBaru}* ({$namaRekBaru})\n"
                       . "• No. WhatsApp Baru: {$cleanPhone}\n"
                       . "• Alasan: {$alasan}\n"
                       . "• Status: *MENUNGGU VERIFIKASI OPERATOR SKPD*\n\n"
                       . "Demi integritas dan keamanan penyaluran gaji Anda, rekening master belum berubah sampai berkas buku tabungan diverifikasi oleh Operator SKPD / BPKAD.\n"
                       . "Jika Anda *TIDAK MERASA* mengajukan perubahan ini, segera hubungi Operator SKPD Anda untuk membatalkannya.";
            WhatsAppGateway::sendSingle($cleanPhone, $waMessage);

            // Audit Trail
            AuditLogger::log(
                'PENGAJUAN_GANTI_REKENING',
                "Pegawai {$emp['nama']} ({$emp['nip']}) mengajukan ganti rekening ke {$noRekBaru} (ID: #{$submissionId})",
                'bank_account_submissions',
                (int) $submissionId
            );

            return $this->response->setJSON([
                'success' => true,
                'mode'    => 'perubahan_rekening',
                'status'  => 'pending',
                'message' => 'Pengajuan perubahan rekening berhasil dikirim dan tersimpan di antrean verifikasi Operator SKPD.',
                'receipt' => [
                    'submission_id'    => (int) $submissionId,
                    'nama'             => $emp['nama'],
                    'nip'              => $emp['nip'],
                    'skpd'             => $skpdNama,
                    'no_rek_lama'      => $emp['no_rekening'],
                    'nama_rek_lama'    => $emp['nama_rekening'],
                    'no_rek_baru'      => $noRekBaru,
                    'nama_rek_baru'    => $namaRekBaru,
                    'no_hp_baru'       => $cleanPhone,
                    'alasan'           => $alasan,
                    'waktu'            => date('d/m/Y H:i:s'),
                ],
            ]);
        }
    }
}

