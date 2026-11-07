<?php

namespace App\Libraries;

use App\Models\SystemSettingModel;
use App\Models\WaNotificationLogModel;

class WhatsAppGateway
{
    protected static ?array $settings = null;

    /**
     * Dapatkan konfigurasi WhatsApp Gateway dari basis data.
     */
    public static function getSettings(): array
    {
        if (self::$settings === null) {
            $model = new SystemSettingModel();
            self::$settings = $model->getMap();
        }
        return self::$settings;
    }

    /**
     * Format nomor ponsel ke standar internasional Indonesia (62xxxxxxxxxxx).
     */
    public static function normalizePhone(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        // Hapus karakter non-angka
        $clean = preg_replace('/[^0-9]/', '', $phone);
        if (empty($clean) || strlen($clean) < 9) {
            return null;
        }

        // Awalan 08 -> 628
        if (str_starts_with($clean, '0')) {
            $clean = '62' . substr($clean, 1);
        } elseif (str_starts_with($clean, '8')) {
            $clean = '628' . substr($clean, 1);
        }

        return $clean;
    }

    /**
     * Kirim satu pesan WhatsApp langsung ke gateway penyedia.
     */
    public static function sendSingle(string $targetPhone, string $message): array
    {
        $phone = self::normalizePhone($targetPhone);
        if (! $phone) {
            return ['success' => false, 'message' => 'Nomor WhatsApp tidak valid.'];
        }

        $cfg      = self::getSettings();
        $enabled  = ($cfg['wa_enabled'] ?? '1') === '1';
        $provider = strtolower(trim((string) ($cfg['wa_provider'] ?? 'fonnte')));
        $apiUrl   = trim((string) ($cfg['wa_api_url'] ?? 'https://api.fonnte.com/send'));
        $apiToken = trim((string) ($cfg['wa_api_token'] ?? ''));

        if (! $enabled) {
            return ['success' => false, 'message' => 'Gateway WhatsApp dinonaktifkan di Pengaturan Sistem.'];
        }

        if (empty($apiToken)) {
            // Simulasi berhasil jika token belum diisi (Development / Sandbox Ready)
            return [
                'success' => true,
                'simulated' => true,
                'message' => 'Simulasi sukses (Token Gateway belum diatur di Pengaturan Sistem).',
                'response' => json_encode(['status' => 'simulated', 'target' => $phone]),
            ];
        }

        // HTTP POST via cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 4);

        if ($provider === 'fonnte') {
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: ' . $apiToken,
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, [
                'target'  => $phone,
                'message' => $message,
            ]);
        } elseif ($provider === 'wablas') {
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: ' . $apiToken,
                'Content-Type: application/json',
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
                'phone'   => $phone,
                'message' => $message,
            ]));
        } else {
            // Generic provider
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $apiToken,
                'Content-Type: application/json',
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
                'target'  => $phone,
                'phone'   => $phone,
                'message' => $message,
            ]));
        }

        $res = curl_exec($ch);
        $err = curl_error($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($err) {
            return ['success' => false, 'message' => 'Koneksi Gateway Gagal: ' . $err, 'response' => $err];
        }

        $success = ($code >= 200 && $code < 300);
        return [
            'success'  => $success,
            'message'  => $success ? 'Pesan terkirim ke gateway' : 'Gateway HTTP ' . $code,
            'response' => (string) $res,
        ];
    }

    /**
     * Broadcast notifikasi SP2D Cair ke seluruh pegawai dalam daftar pembayaran.
     */
    public static function broadcastPayment(int $paymentId, string $type = 'gaji'): array
    {
        $db = \Config\Database::connect();
        $cfg = self::getSettings();
        $logModel = new WaNotificationLogModel();

        // 1. Ambil data Header & Detail
        if ($type === 'thr') {
            $header = $db->table('tb_thr t')
                ->select('t.*, s.nama_skpd')
                ->join('skpd s', 's.id_skpd = t.skpd_id', 'left')
                ->where('t.id', $paymentId)->get()->getRowArray();
            $details = $db->table('tb_thr_detail d')
                ->select('d.*, e.nip, e.nama, e.no_hp, e.no_rekening')
                ->join('pegawai_pw e', 'e.id = d.employee_id', 'left')
                ->where('d.thr_id', $paymentId)->get()->getResultArray();
            $template = $cfg['wa_template_thr'] ?? 'Yth. Bpk/Ibu {nama}, THR Keagamaan PPPK-PW TA {tahun} sebesar {nominal} telah dicairkan ke rekening Bank Kalsel Anda ({no_rekening}).';
        } elseif ($type === 'gaji13') {
            $header = $db->table('tb_gaji13 g')
                ->select('g.*, s.nama_skpd')
                ->join('skpd s', 's.id_skpd = g.skpd_id', 'left')
                ->where('g.id', $paymentId)->get()->getRowArray();
            $details = $db->table('tb_gaji13_detail d')
                ->select('d.*, e.nip, e.nama, e.no_hp, e.no_rekening')
                ->join('pegawai_pw e', 'e.id = d.employee_id', 'left')
                ->where('d.gaji13_id', $paymentId)->get()->getResultArray();
            $template = $cfg['wa_template_gaji13'] ?? 'Yth. Bpk/Ibu {nama}, Gaji Ke-13 PPPK-PW TA {tahun} sebesar {nominal} telah dicairkan ke rekening Bank Kalsel Anda ({no_rekening}).';
        } else {
            $header = $db->table('tb_payment p')
                ->select('p.*, s.nama_skpd')
                ->join('skpd s', 's.id_skpd = p.skpd_id', 'left')
                ->where('p.id', $paymentId)->get()->getRowArray();
            $details = $db->table('tb_payment_detail d')
                ->select('d.*, e.nip, e.nama, e.no_hp, e.no_rekening')
                ->join('pegawai_pw e', 'e.id = d.employee_id', 'left')
                ->where('d.payment_id', $paymentId)->get()->getResultArray();
            $template = $cfg['wa_template_gaji'] ?? 'Yth. Bpk/Ibu {nama} (NIP. {nip}), Gaji PPPK-PW Anda bulan {bulan} {tahun} sebesar {nominal} telah dicairkan ke rekening Bank Kalsel Anda ({no_rekening}) melalui SP2D No. {no_sp2d} tgl {tgl_sp2d}. Cek slip digital Anda di: {link_slip}.';
        }

        if (! $header || empty($details)) {
            return ['total' => 0, 'sent' => 0, 'failed' => 0, 'no_phone' => 0];
        }

        $sentCount    = 0;
        $failedCount  = 0;
        $noPhoneCount = 0;
        $now          = date('Y-m-d H:i:s');
        $baseUrl      = function_exists('base_url') ? base_url() : 'https://payroll.kalselprov.go.id';

        foreach ($details as $d) {
            $phone = self::normalizePhone($d['no_hp'] ?? null);
            if (! $phone) {
                $noPhoneCount++;
                continue;
            }

            // Ganti placeholder template
            $nominalRupiah = function_exists('rupiah') ? rupiah($d['total_amount']) : 'Rp ' . number_format((float) $d['total_amount'], 0, ',', '.');
            $bulanIndo     = function_exists('bulan_indo') ? bulan_indo((int) ($header['month'] ?? date('n'))) : (string) ($header['month'] ?? '');
            $tglSp2dIndo   = function_exists('tgl_indo') ? tgl_indo($header['tgl_sp2d'] ?? date('Y-m-d')) : (string) ($header['tgl_sp2d'] ?? '');
            $slipUrl       = rtrim($baseUrl, '/') . '/portal-pegawai/slip/' . (int) $paymentId;

            $message = str_replace([
                '{nama}',
                '{nip}',
                '{bulan}',
                '{tahun}',
                '{nominal}',
                '{no_rekening}',
                '{nama_skpd}',
                '{no_sp2d}',
                '{tgl_sp2d}',
                '{link_slip}',
            ], [
                $d['nama'] ?? '-',
                $d['nip'] ?? '-',
                $bulanIndo,
                (string) ($header['year'] ?? date('Y')),
                $nominalRupiah,
                $d['no_rekening'] ?: '-',
                $header['nama_skpd'] ?? 'Pemprov Kalsel',
                $header['no_sp2d'] ?: '-',
                $tglSp2dIndo,
                $slipUrl,
            ], $template);

            // Eksekusi kirim
            $result = self::sendSingle($phone, $message);
            $status = $result['success'] ? 'sent' : 'failed';

            if ($result['success']) {
                $sentCount++;
            } else {
                $failedCount++;
            }

            // Catat ke log
            $logModel->insert([
                'payment_type' => $type,
                'payment_id'   => $paymentId,
                'employee_id'  => (int) ($d['employee_id'] ?? 0),
                'nip'          => $d['nip'] ?? '',
                'nama'         => $d['nama'] ?? '',
                'no_hp'        => $phone,
                'pesan'        => $message,
                'status'       => $status,
                'response'     => $result['response'] ?? $result['message'],
                'sent_at'      => $result['success'] ? $now : null,
                'created_at'   => $now,
            ]);
        }

        return [
            'total'    => count($details),
            'sent'     => $sentCount,
            'failed'   => $failedCount,
            'no_phone' => $noPhoneCount,
        ];
    }
}
