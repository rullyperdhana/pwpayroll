<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\PaymentModel;
use App\Models\PegawaiModel;
use App\Models\ReportSettingModel;

class PortalPegawaiController extends BaseController
{
    public function login()
    {
        if ($this->session->get('portal_logged_in')) {
            return redirect()->to('/portal-pegawai/dashboard');
        }

        return view('portal/login', [
            'title' => 'Portal Mandiri Pegawai PPPK-PW — Pemprov Kalsel',
        ]);
    }

    public function attemptLogin()
    {
        $nip        = preg_replace('/\s+/', '', (string) $this->request->getPost('nip'));
        $credential = trim((string) $this->request->getPost('credential'));
        $ip         = (string) $this->request->getIPAddress();

        if ($nip === '' || $credential === '') {
            return redirect()->back()->withInput()->with('error', 'NIP PPPK-PW dan Tanggal Lahir / NIK wajib diisi.');
        }

        $db          = \Config\Database::connect();
        $windowStart = date('Y-m-d H:i:s', time() - 900);
        $failCount   = (int) $db->table('login_attempts')
            ->where('success', 0)
            ->where('attempted_at >=', $windowStart)
            ->groupStart()
                ->where('ip_address', $ip)
                ->orWhere('username', 'portal:' . $nip)
            ->groupEnd()
            ->countAllResults();

        if ($failCount >= 5) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak percobaan gagal. Silakan tunggu 15 menit sebelum mencoba kembali.');
        }

        $pegModel = new PegawaiModel();
        $emp      = $pegModel->where('nip', $nip)->first();

        $matched = false;
        if ($emp) {
            $credClean = preg_replace('/[^0-9\-]/', '', $credential);
            $tglDb     = trim((string) ($emp['tgl_lahir'] ?? '')); // YYYY-MM-DD
            $nikDb     = preg_replace('/\s+/', '', (string) ($emp['nik'] ?? ''));

            if ($nikDb !== '' && strlen($credClean) >= 15 && hash_equals($nikDb, $credClean)) {
                $matched = true;
            } elseif ($tglDb !== '' && $tglDb !== '0000-00-00') {
                $ts = strtotime($tglDb);
                $variants = array_filter([
                    $tglDb,
                    $ts ? date('d-m-Y', $ts) : '',
                    $ts ? date('dmY', $ts) : '',
                    $ts ? date('Ymd', $ts) : '',
                ]);
                if (in_array($credClean, $variants, true)) {
                    $matched = true;
                }
            }
        }

        $db->table('login_attempts')->insert([
            'ip_address'   => $ip,
            'username'     => 'portal:' . substr($nip, 0, 30),
            'success'      => $matched ? 1 : 0,
            'attempted_at' => date('Y-m-d H:i:s'),
        ]);

        if (! $matched) {
            return redirect()->back()->withInput()->with('error', 'NIP PPPK-PW atau Tanggal Lahir / NIK KTP tidak sesuai.');
        }

        $this->session->set([
            'portal_logged_in' => true,
            'portal_emp_id'    => (int) $emp['id'],
            'portal_nip'       => $emp['nip'],
            'portal_nama'      => $emp['nama'],
        ]);

        AuditLogger::log('PORTAL_LOGIN', "Pegawai {$emp['nama']} ({$emp['nip']}) masuk ke Portal Mandiri", 'pegawai_pw', (int) $emp['id']);

        return redirect()->to('/portal-pegawai/dashboard');
    }

    public function dashboard()
    {
        if (! $this->session->get('portal_logged_in')) {
            return redirect()->to('/portal-pegawai')->with('error', 'Silakan masuk menggunakan NIP dan Tanggal Lahir / NIK Anda.');
        }

        $empId = (int) $this->session->get('portal_emp_id');
        $db    = \Config\Database::connect();

        $emp = $db->table('pegawai_pw p')
            ->select('p.*, s.nama_skpd, s.kode_skpd')
            ->join('skpd s', 's.id_skpd = p.idskpd', 'left')
            ->where('p.id', $empId)
            ->get()
            ->getRowArray();

        if (! $emp) {
            $this->session->remove(['portal_logged_in', 'portal_emp_id', 'portal_nip', 'portal_nama']);
            return redirect()->to('/portal-pegawai')->with('error', 'Data pegawai tidak ditemukan.');
        }

        $slips = $db->query(
            "SELECT d.*, p.id AS payment_id, p.month, p.year, p.payment_date, p.workflow_status, p.no_sp2d,
                    r.kode_sub_giat, r.nama_sub_giat, s.nama_skpd
             FROM tb_payment_detail d
             JOIN tb_payment p ON p.id = d.payment_id
             JOIN rka_settings r ON r.id = p.rka_id
             JOIN pptk_settings pt ON pt.id = r.pptk_id
             JOIN skpd s ON s.id_skpd = pt.skpd_id
             WHERE d.employee_id = ?
             ORDER BY p.year DESC, p.month DESC",
            [$empId]
        )->getResultArray();

        $thrList = $db->query(
            "SELECT d.*, t.year, t.payment_date, t.workflow_status, t.no_sp2d
             FROM tb_thr_detail d
             JOIN tb_thr t ON t.id = d.thr_id
             WHERE d.employee_id = ?
             ORDER BY t.year DESC",
            [$empId]
        )->getResultArray();

        $gaji13List = $db->query(
            "SELECT d.*, g.year, g.payment_date, g.workflow_status, g.no_sp2d
             FROM tb_gaji13_detail d
             JOIN tb_gaji13 g ON g.id = d.gaji13_id
             WHERE d.employee_id = ?
             ORDER BY g.year DESC",
            [$empId]
        )->getResultArray();

        return view('portal/dashboard', [
            'title'      => 'Portal Slip Gaji & SKP — ' . $emp['nama'],
            'emp'        => $emp,
            'slips'      => $slips,
            'thrList'    => $thrList,
            'gaji13List' => $gaji13List,
        ]);
    }

    public function printSlip(int $paymentId)
    {
        if (! $this->session->get('portal_logged_in')) {
            return redirect()->to('/portal-pegawai')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $empId        = (int) $this->session->get('portal_emp_id');
        $paymentModel = new PaymentModel();
        $header       = $paymentModel->getFullHeader($paymentId);
        if (! $header) {
            return redirect()->to('/portal-pegawai/dashboard')->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $details  = $paymentModel->getDetails($paymentId);
        $selected = null;
        foreach ($details as $d) {
            if ((int) $d['employee_id'] === $empId) {
                $selected = $d;
                break;
            }
        }
        if (! $selected) {
            return redirect()->to('/portal-pegawai/dashboard')->with('error', 'Slip gaji tidak ditemukan untuk akun Anda.');
        }

        $repModel = new ReportSettingModel();
        return view('payment/print_slip', [
            'header'        => $header,
            'slip'          => $selected,
            'reportSetting' => $repModel->getBySkpd((int) $header['skpd_id']),
        ]);
    }

    public function printSkp()
    {
        $empId = 0;
        if ($this->session->get('portal_logged_in')) {
            $empId = (int) $this->session->get('portal_emp_id');
        } elseif ($this->session->get('logged_in') && $this->request->getGet('emp_id')) {
            $reqEmp = (new PegawaiModel())->find((int) $this->request->getGet('emp_id'));
            if ($reqEmp && $this->canAccessSkpd((int) $reqEmp['idskpd'])) {
                $empId = (int) $reqEmp['id'];
            }
        }

        if ($empId <= 0) {
            return redirect()->to('/portal-pegawai')->with('error', 'Silakan masuk terlebih dahulu untuk mencetak SKP.');
        }

        $db  = \Config\Database::connect();
        $emp = $db->table('pegawai_pw p')
            ->select('p.*, s.nama_skpd, s.kode_skpd')
            ->join('skpd s', 's.id_skpd = p.idskpd', 'left')
            ->where('p.id', $empId)
            ->get()
            ->getRowArray();

        if (! $emp) {
            return redirect()->to('/portal-pegawai')->with('error', 'Pegawai tidak ditemukan.');
        }

        $latestSlip = $db->query(
            "SELECT d.*, p.month, p.year, p.payment_date
             FROM tb_payment_detail d
             JOIN tb_payment p ON p.id = d.payment_id
             WHERE d.employee_id = ?
             ORDER BY p.year DESC, p.month DESC LIMIT 1",
            [$empId]
        )->getRowArray();

        $year     = (int) ($latestSlip['year'] ?? 2027);
        $repModel = new ReportSettingModel();

        return view('portal/print_skp', [
            'emp'           => $emp,
            'latestSlip'    => $latestSlip,
            'year'          => $year,
            'reportSetting' => $repModel->getBySkpd((int) $emp['idskpd']),
        ]);
    }

    public function logout()
    {
        $this->session->remove(['portal_logged_in', 'portal_emp_id', 'portal_nip', 'portal_nama']);
        return redirect()->to('/portal-pegawai')->with('success', 'Anda telah keluar dari Portal Pegawai.');
    }

    /**
     * Public QR Code Document Verification Endpoint (/verify-slip?t=...)
     */
    public function verifySlip()
    {
        $token  = trim((string) $this->request->getGet('t'));
        $parsed = $token !== '' ? parse_slip_token($token) : null;
        $record = null;

        if ($parsed !== null) {
            $db = \Config\Database::connect();
            if ($parsed['type'] === 'M') {
                $record = $db->query(
                    "SELECT d.*, p.month, p.year, p.payment_date, p.workflow_status, p.no_sp2d,
                            e.nip, e.nama, e.jabatan, s.nama_skpd
                     FROM tb_payment_detail d
                     JOIN tb_payment p ON p.id = d.payment_id
                     JOIN pegawai_pw e ON e.id = d.employee_id
                     JOIN rka_settings r ON r.id = p.rka_id
                     JOIN pptk_settings pt ON pt.id = r.pptk_id
                     JOIN skpd s ON s.id_skpd = pt.skpd_id
                     WHERE d.payment_id = ? AND d.employee_id = ? LIMIT 1",
                    [$parsed['doc_id'], $parsed['emp_id']]
                )->getRowArray();
                if ($record) {
                    $record['jenis_dokumen'] = 'Slip Gaji Bulanan PPPK Paruh Waktu';
                    $record['periode_label'] = bulan_indo((int) $record['month']) . ' ' . $record['year'];
                }
            } elseif ($parsed['type'] === 'S') {
                $emp = $db->table('pegawai_pw p')
                    ->select('p.*, s.nama_skpd')
                    ->join('skpd s', 's.id_skpd = p.idskpd', 'left')
                    ->where('p.id', $parsed['emp_id'])
                    ->get()
                    ->getRowArray();
                if ($emp) {
                    $gp  = (float) ($emp['gapok'] ?? 0);
                    $tj  = (float) ($emp['tunjangan'] ?? 0);
                    $pot = (float) ($emp['pajak'] ?? 0) + (float) ($emp['iwp'] ?? 0) + (float) ($emp['potongan'] ?? 0);
                    $record = [
                        'jenis_dokumen'   => 'Surat Keterangan Penghasilan (SKP) PPPK-PW',
                        'periode_label'   => 'Tahun Anggaran ' . $parsed['doc_id'],
                        'nama'            => $emp['nama'],
                        'nip'             => $emp['nip'],
                        'jabatan'         => $emp['jabatan'],
                        'nama_skpd'       => $emp['nama_skpd'] ?: $emp['skpd'],
                        'total_amount'    => ($gp + $tj) - $pot,
                        'workflow_status' => 'verified',
                        'payment_date'    => date('Y-m-d'),
                    ];
                }
            }
        }

        return view('portal/verify_slip', [
            'title'   => 'Verifikasi Dokumen Elektronik — PW-PAYROLL Pemprov Kalsel',
            'token'   => $token,
            'isValid' => ($parsed !== null && $record !== null),
            'record'  => $record,
        ]);
    }
}
