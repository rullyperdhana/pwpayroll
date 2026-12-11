<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\Gaji13DetailModel;
use App\Models\Gaji13Model;
use App\Models\PegawaiModel;
use App\Models\ReportSettingModel;
use App\Models\RkaModel;

class Gaji13Controller extends BaseController
{
    public function index()
    {
        if (! $this->canAccess('gaji13')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka modul Gaji Ke-13.');
        }

        if (! $this->isSuper && ($this->sysSettings['gaji13_enabled'] ?? '0') !== '1') {
            return redirect()->to('/dashboard')->with('error', 'Modul Gaji Ke-13 saat ini belum dibuka oleh Administrator.');
        }

        $model      = new Gaji13Model();
        $search     = trim((string) $this->request->getGet('q'));
        $sumberDana = strtoupper(trim((string) $this->request->getGet('sumber_dana')));
        if (! in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $sumberDana = '';
        }

        if ($this->isSuper) {
            $skpdId  = ($this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== '') ? (int) $this->request->getGet('skpd_id') : null;
            $skpdIds = null;
        } elseif ($this->isKoordinator) {
            $reqSkpd = ($this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== '') ? (int) $this->request->getGet('skpd_id') : null;
            $skpdId  = ($reqSkpd && $this->canAccessSkpd($reqSkpd)) ? $reqSkpd : null;
            $skpdIds = $skpdId ? null : $this->allowedSkpdIds;
        } else {
            $skpdId  = $this->userSkpdId;
            $skpdIds = null;
        }

        $list = $model->getList($this->activeYear, $skpdId, $search, $skpdIds, $sumberDana ?: null);

        return $this->render('gaji13/index', [
            'title'            => 'Modul Gaji Ke-13',
            'activeMenu'       => 'gaji13',
            'list'             => $list,
            'search'           => $search,
            'filterSkpd'       => $skpdId,
            'filterSumberDana' => $sumberDana,
            'skpdList'         => $this->getScopedSkpdDropdown(),
        ]);
    }

    public function create()
    {
        if (! $this->can('create', 'gaji13')) {
            return redirect()->to('/gaji13')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuat pengajuan Gaji Ke-13.');
        }

        if (! $this->isSuper && ($this->sysSettings['gaji13_enabled'] ?? '0') !== '1') {
            return redirect()->to('/dashboard')->with('error', 'Modul Gaji Ke-13 belum diaktifkan.');
        }

        $rkaModel = new RkaModel();
        $rkaList  = $rkaModel->getWithDetails(
            $this->activeYear,
            ($this->isSuper || $this->isKoordinator) ? null : $this->userSkpdId,
            null,
            $this->isKoordinator ? $this->allowedSkpdIds : null
        );

        return $this->render('gaji13/create', [
            'title'      => 'Proses Pembayaran Gaji Ke-13',
            'activeMenu' => 'gaji13',
            'rkaList'    => $rkaList,
            'calcType'   => $this->sysSettings['gaji13_calc_type'] ?? 'fix',
            'fixValue'   => (float) ($this->sysSettings['gaji13_fix_value'] ?? 600000),
        ]);
    }

    public function employeesForRka()
    {
        $rkaId    = (int) $this->request->getGet('rka_id');
        $calcType = (string) ($this->request->getGet('calc_type') ?: ($this->sysSettings['gaji13_calc_type'] ?? 'fix'));
        $fixVal   = (float) ($this->request->getGet('nilai_fix') ?? ($this->sysSettings['gaji13_fix_value'] ?? 600000));

        $rkaModel = new RkaModel();
        $rka      = $rkaModel->findDetail($rkaId);
        if (! $rka || ! $this->canAccessSkpd((int) $rka['skpd_id'])) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'RKA tidak valid.']);
        }

        $db       = \Config\Database::connect();
        $paidRows = $db->query(
            "SELECT d.employee_id FROM tb_gaji13_detail d
             JOIN tb_gaji13 g ON g.id = d.gaji13_id
             JOIN rka_settings r ON r.id = g.rka_id
             JOIN pptk_settings pt ON pt.id = r.pptk_id
             WHERE pt.skpd_id = ? AND g.year = ?",
            [(int) $rka['skpd_id'], $this->activeYear]
        )->getResultArray();
        $paidIds = array_map(static fn ($x) => (int) $x['employee_id'], $paidRows);

        $pegawaiModel  = new PegawaiModel();
        $employees     = $pegawaiModel->getBySkpd((int) $rka['skpd_id'], true);
        $employees     = array_values(array_filter($employees, fn ($e) => ($e['status_aktif'] ?? 'Aktif') === 'Aktif'));
        $refMonth      = (int) ($this->sysSettings['gaji13_reference_month'] ?? date('n'));
        $defaultBupAge = default_usia_bup($this->sysSettings);

        $result = [];
        foreach ($employees as $emp) {
            $eid        = (int) $emp['id'];
            $gapok      = (float) ($emp['gapok'] ?? 0);
            $bulanKerja = 12.0;
            $bruto      = ($calcType === 'fix') ? $fixVal : round($gapok * ($bulanKerja / 12.0), 2);
            $pajak      = 0.0;
            $total      = $bruto - $pajak;
            $bupInfo    = evaluate_employee_bup($emp, $this->activeYear, $refMonth, $defaultBupAge);

            $result[] = [
                'id'           => $eid,
                'nip'          => $emp['nip'],
                'nama'         => $emp['nama'],
                'jabatan'      => $emp['jabatan'],
                'golru'        => $emp['golru'],
                'gapok'        => $gapok,
                'bulan_kerja'  => $bulanKerja,
                'bruto'        => $bruto,
                'pajak'        => $pajak,
                'total'        => $total,
                'alreadyPaid'  => in_array($eid, $paidIds, true),
                'bup_blocked'  => $bupInfo['blocked'],
                'bup_age'      => $bupInfo['bup_age'],
                'tgl_lahir'    => $bupInfo['tgl_lahir'] ? tgl_indo($bupInfo['tgl_lahir']) : '-',
                'tmt_bup'      => $bupInfo['tmt_bup'],
                'tmt_bup_indo' => $bupInfo['tmt_bup_indo'],
            ];
        }

        return $this->response->setJSON([
            'success'   => true,
            'rka'       => $rka,
            'employees' => $result,
        ]);
    }

    public function store()
    {
        if (! $this->can('create', 'gaji13')) {
            return redirect()->to('/gaji13')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuat pengajuan Gaji Ke-13.');
        }

        @set_time_limit(180);

        $rkaId       = (int) $this->request->getPost('rka_id');
        $calcType    = (string) ($this->request->getPost('jenis_perhitungan') ?: 'fix');
        $fixVal      = (float) ($this->request->getPost('nilai_fix') ?: 600000);
        $paymentDate = (string) $this->request->getPost('payment_date');

        $payloadRaw = trim((string) $this->request->getPost('payload_json'));
        $payload    = $payloadRaw !== '' ? json_decode($payloadRaw, true) : null;
        if (is_array($payload) && isset($payload['rows']) && is_array($payload['rows'])) {
            $selectedIds = [];
            $gapokPost   = [];
            $bulanPost   = [];
            $brutoPost   = [];
            $pajakPost   = [];
            foreach ($payload['rows'] as $row) {
                $eid = (int) ($row['id'] ?? 0);
                if ($eid <= 0) {
                    continue;
                }
                $selectedIds[]   = $eid;
                $gapokPost[$eid] = $row['gapok'] ?? 0;
                $bulanPost[$eid] = $row['bulan_kerja'] ?? 12;
                $brutoPost[$eid] = $row['bruto'] ?? 0;
                $pajakPost[$eid] = $row['pajak'] ?? 0;
            }
        } else {
            $selectedIds = (array) $this->request->getPost('emp_ids');
            $gapokPost   = (array) $this->request->getPost('gapok');
            $bulanPost   = (array) $this->request->getPost('bulan_kerja');
            $brutoPost   = (array) $this->request->getPost('bruto');
            $pajakPost   = (array) $this->request->getPost('pajak');
        }

        if (! $rkaId || $paymentDate === '' || empty($selectedIds)) {
            return redirect()->back()->with('error', 'Pilih Sub-Kegiatan, tanggal pembayaran, dan minimal 1 pegawai penerima.');
        }

        $rkaModel = new RkaModel();
        $rka      = $rkaModel->findDetail($rkaId);
        if (! $rka || ! $this->canAccessSkpd((int) $rka['skpd_id'])) {
            return redirect()->to('/gaji13')->with('error', 'Akses ditolak.');
        }

        // Proteksi Ketat: Pegawai berstatus Pensiun / Tidak Aktif dilarang masuk daftar Gaji Ke-13
        $selectedIntIds = array_map('intval', $selectedIds);
        $db = \Config\Database::connect();
        $blockedEmployees = $db->table('pegawai_pw')
            ->select('id, nip, nama, status_aktif, tmt_pensiun')
            ->whereIn('id', $selectedIntIds)
            ->where('status_aktif !=', 'Aktif')
            ->get()
            ->getResultArray();

        if (! empty($blockedEmployees)) {
            $pensiunList = [];
            foreach ($blockedEmployees as $be) {
                $statusLabel = $be['status_aktif'] === 'Pensiun/BUP' ? 'PENSIUN / BUP' : $be['status_aktif'];
                $pensiunList[] = "{$be['nama']} (NIP: {$be['nip']} — Status: {$statusLabel})";
            }
            return redirect()->back()->with('error', 'Gagal memproses daftar Gaji Ke-13: Terdapat pegawai yang berstatus Pensiun / Tidak Aktif sehingga tidak dapat diikutsertakan: ' . implode(', ', $pensiunList));
        }

        // Proteksi Otomatis BUP: Blokir pegawai aktif yang sudah melewati TMT BUP
        $payTs         = strtotime($paymentDate);
        $checkYear     = $payTs ? (int) date('Y', $payTs) : $this->activeYear;
        $checkMonth    = $payTs ? (int) date('n', $payTs) : (int) ($this->sysSettings['gaji13_reference_month'] ?? date('n'));
        $defaultBupAge = default_usia_bup($this->sysSettings);
        $activeCheck   = $db->table('pegawai_pw')
            ->select('id, nip, nama, tgl_lahir, usia_bup')
            ->whereIn('id', $selectedIntIds)
            ->get()
            ->getResultArray();
        $bupBlockedList = [];
        foreach ($activeCheck as $ac) {
            $bupInfo = evaluate_employee_bup($ac, $checkYear, $checkMonth, $defaultBupAge);
            if ($bupInfo['blocked']) {
                $bupBlockedList[] = "{$ac['nama']} (NIP: {$ac['nip']} — BUP {$bupInfo['bup_age']} thn, TMT {$bupInfo['tmt_bup_indo']})";
            }
        }
        if (! empty($bupBlockedList)) {
            return redirect()->back()->with('error', 'Ditolak Otomatis (Melewati BUP): Terdapat pegawai yang sudah memasuki/melewati Batas Usia Pensiun: ' . implode(', ', $bupBlockedList));
        }

        $detailRows = [];
        $grandTotal = 0.0;

        foreach ($selectedIds as $rawId) {
            $eid   = (int) $rawId;
            $gp    = (float) ($gapokPost[$eid] ?? 0);
            $bln   = (float) ($bulanPost[$eid] ?? 12);
            $bruto = (float) ($brutoPost[$eid] ?? ($calcType === 'fix' ? $fixVal : round($gp * $bln / 12, 2)));
            $pjk   = (float) ($pajakPost[$eid] ?? 0);
            $tot   = $bruto - $pjk;
            $grandTotal += $tot;

            $detailRows[] = [
                'employee_id'  => $eid,
                'gaji_pokok'   => $gp,
                'bulan_kerja'  => $bln,
                'gaji13_bruto' => $bruto,
                'pajak'        => $pjk,
                'iwp'          => 0,
                'potongan'     => 0,
                'total_amount' => $tot,
                'created_at'   => date('Y-m-d H:i:s'),
            ];
        }

        $budget    = $rkaModel->getBudgetSummary($rkaId, $this->activeYear);
        $guardMode = $this->sysSettings['budget_guard_mode'] ?? 'hard';
        if ($budget['pagu'] > 0 && $grandTotal > $budget['sisa'] && $guardMode === 'hard') {
            return redirect()->back()->with(
                'error',
                sprintf(
                    'Pengajuan Gaji Ke-13 ditolak oleh Pengunci Pagu RKA! Total pencairan (%s) melebihi Sisa Pagu (%s).',
                    rupiah($grandTotal),
                    rupiah(max(0, $budget['sisa']))
                )
            );
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $g13Model = new Gaji13Model();
        $g13Id    = (int) $g13Model->insert([
            'year'              => $this->activeYear,
            'rka_id'            => $rkaId,
            'jenis_perhitungan' => $calcType,
            'nilai_fix'         => $calcType === 'fix' ? $fixVal : null,
            'payment_date'      => $paymentDate,
            'total_employees'   => count($detailRows),
            'total_amount'      => $grandTotal,
            'nama_penerima'     => trim((string) $this->request->getPost('nama_penerima')) ?: 'Bendahara Pengeluaran',
            'jabatan_penerima'  => trim((string) $this->request->getPost('jabatan_penerima')) ?: 'Bendahara Pengeluaran',
            'notes'             => trim((string) $this->request->getPost('notes')) ?: null,
            'workflow_status'   => 'draft',
            'created_at'        => date('Y-m-d H:i:s'),
        ], true);

        foreach ($detailRows as &$dr) {
            $dr['gaji13_id'] = $g13Id;
        }
        unset($dr);
        foreach (array_chunk($detailRows, 500) as $chunk) {
            $db->table('tb_gaji13_detail')->insertBatch($chunk);
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->with('error', 'Gagal menyimpan transaksi pembayaran Gaji Ke-13 ke database.');
        }

        AuditLogger::log(
            'CREATE_GAJI13',
            "Membuat daftar Gaji Ke-13 TA {$this->activeYear} ({$rka['nama_skpd']}) sejumlah " . rupiah($grandTotal),
            'tb_gaji13',
            $g13Id,
            null,
            ['employees' => count($detailRows), 'total' => $grandTotal]
        );

        return redirect()->to('/gaji13/detail/' . $g13Id)->with('success', 'Pembayaran Gaji Ke-13 berhasil disimpan!');
    }

    public function detail(int $id)
    {
        $model  = new Gaji13Model();
        $header = $model->getFullHeader($id);
        if (! $header || ! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/gaji13')->with('error', 'Data Gaji Ke-13 tidak ditemukan.');
        }

        $repModel   = new ReportSettingModel();
        $waLogModel = new \App\Models\WaNotificationLogModel();
        $waStats    = $waLogModel->getStatsByPayment($id, 'gaji13');
        $waLogs     = $waLogModel->getLogsByPayment($id, 'gaji13', 50);

        return $this->render('gaji13/detail', [
            'title'         => 'Rincian Gaji Ke-13 #' . $id,
            'activeMenu'    => 'gaji13',
            'header'        => $header,
            'details'       => $model->getDetails($id),
            'reportSetting' => $repModel->getBySkpd((int) $header['skpd_id']),
            'waStats'       => $waStats,
            'waLogs'        => $waLogs,
        ]);
    }

    /**
     * Update status verifikasi SKPD & pencairan SP2D Gaji Ke-13 oleh BPKAD.
     */
    public function updateWorkflow(int $id)
    {
        $model  = new Gaji13Model();
        $header = $model->getFullHeader($id);
        if (! $header || ! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/gaji13')->with('error', 'Akses ditolak.');
        }

        $currentStatus = $header['workflow_status'] ?? 'draft';
        $newStatus     = trim((string) $this->request->getPost('workflow_status'));

        if ($this->isSkpdRole) {
            if (! $this->can('verify', 'gaji13') && ! $this->can('create', 'gaji13')) {
                return redirect()->to('/gaji13')->with('error', 'Akses ditolak: Anda tidak memiliki izin memverifikasi daftar Gaji Ke-13.');
            }

            if ($newStatus === 'sp2d') {
                return redirect()->back()->with('error', 'Akses ditolak: Pihak SKPD hanya berwenang memverifikasi kebenaran daftar Gaji Ke-13. Input data SP2D dilakukan oleh Admin BPKAD.');
            }

            if (! in_array($newStatus, ['draft', 'verified'], true)) {
                $newStatus = 'draft';
            }

            if ($currentStatus === 'sp2d') {
                return redirect()->back()->with('error', 'Daftar Gaji Ke-13 telah terbit SP2D dan terkunci.');
            }

            if (in_array($currentStatus, ['verified', 'spm'], true)) {
                return redirect()->back()->with('error', 'Daftar Gaji Ke-13 sudah diverifikasi SKPD dan terkunci. Pembukaan kembali status ke Draft hanya dapat dilakukan oleh Admin / Superadmin.');
            }

            $noSp2d    = $header['no_sp2d'] ?? null;
            $tglSp2d   = $header['tgl_sp2d'] ?? null;
            $actionMsg = ($newStatus === 'verified')
                ? 'Daftar Gaji Ke-13 berhasil diverifikasi oleh SKPD dan siap diajukan untuk penerbitan SP2D BPKAD.'
                : 'Status daftar Gaji Ke-13 dikembalikan ke Draft SKPD untuk perbaikan.';
        } else {
            if (! $this->can('verify', 'gaji13')) {
                return redirect()->to('/gaji13')->with('error', 'Akses ditolak: Anda tidak memiliki izin verifikasi perbendaharaan BPKAD.');
            }

            if (! in_array($newStatus, ['draft', 'verified', 'sp2d'], true)) {
                $newStatus = 'draft';
            }

            $noSp2d  = trim((string) $this->request->getPost('no_sp2d')) ?: null;
            $tglSp2d = trim((string) $this->request->getPost('tgl_sp2d')) ?: null;

            if ($newStatus === 'sp2d') {
                if (empty($noSp2d)) {
                    return redirect()->back()->with('error', 'Harap isi Nomor SP2D BPKAD untuk status SP2D Cair.');
                }
                if (empty($tglSp2d)) {
                    $tglSp2d = date('Y-m-d');
                }
            }

            $actionMsg = ($newStatus === 'sp2d')
                ? 'Data SP2D berhasil dicatat dan status pencairan Gaji Ke-13 disahkan menjadi SP2D Cair.'
                : 'Status pencairan Gaji Ke-13 diperbarui oleh Admin BPKAD.';
        }

        $model->update($id, [
            'workflow_status' => $newStatus,
            'no_sp2d'         => $noSp2d,
            'tgl_sp2d'        => $tglSp2d,
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);

        $waInfo = '';
        if ($newStatus === 'sp2d' && $currentStatus !== 'sp2d') {
            try {
                $broadcastRes = \App\Libraries\WhatsAppGateway::broadcastPayment($id, 'gaji13');
                if (($broadcastRes['sent'] ?? 0) > 0) {
                    $waInfo = " Notifikasi WhatsApp SP2D Cair otomatis terkirim ke {$broadcastRes['sent']} pegawai.";
                }
            } catch (\Throwable $e) {
                log_message('error', 'WA Gaji13 Broadcast Error: ' . $e->getMessage());
            }
        }

        AuditLogger::log('WORKFLOW_GAJI13', "Update status Gaji Ke-13 #{$id} -> " . workflow_label($newStatus), 'tb_gaji13', $id);

        return redirect()->to('/gaji13/detail/' . $id)->with('success', $actionMsg . $waInfo);
    }

    /**
     * Broadcast manual notifikasi WhatsApp SP2D Cair ke seluruh pegawai penerima Gaji Ke-13.
     */
    public function broadcastWa(int $id)
    {
        $model  = new Gaji13Model();
        $header = $model->getFullHeader($id);
        if (! $header || ! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/gaji13')->with('error', 'Data tidak ditemukan atau akses ditolak.');
        }

        if (($header['workflow_status'] ?? '') !== 'sp2d') {
            return redirect()->back()->with('error', 'Broadcast WhatsApp hanya dapat dikirim jika status pembayaran sudah SP2D Cair.');
        }

        try {
            $res = \App\Libraries\WhatsAppGateway::broadcastPayment($id, 'gaji13');
            $msg = "Hasil Broadcast WhatsApp Gaji Ke-13: {$res['sent']} terkirim, {$res['failed']} gagal, {$res['no_phone']} tanpa nomor WA (Total {$res['total']} pegawai).";
            return redirect()->to('/gaji13/detail/' . $id)->with('success', $msg);
        } catch (\Throwable $e) {
            return redirect()->to('/gaji13/detail/' . $id)->with('error', 'Gagal mengirim broadcast WhatsApp: ' . $e->getMessage());
        }
    }

    public function exportBankCms(int $id)
    {
        if (! $this->can('export', 'gaji13')) {
            return redirect()->to('/gaji13')->with('error', 'Akses ditolak: Anda tidak memiliki izin mengunduh file CMS Bank Kalsel.');
        }

        $model  = new Gaji13Model();
        $header = $model->getFullHeader($id);
        if (! $header || ! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/gaji13')->with('error', 'Akses ditolak.');
        }

        $details = $model->getDetails($id);
        $lines   = [implode(';', [
            'NO_URUT', 'NO_REKENING_TUJUAN', 'NAMA_PEMILIK_REKENING', 'NAMA_BANK',
            'KODE_BANK', 'NOMINAL_BERSIH', 'NIP_PEGAWAI', 'KETERANGAN_TRANSFER',
        ])];

        foreach ($details as $idx => $d) {
            $bank   = strtoupper(trim((string) ($d['nama_bank'] ?: 'BANK KALSEL')));
            $kdBank = str_contains($bank, 'KALSEL') ? '122' : '000';
            $norek  = preg_replace('/\s+/', '', (string) ($d['no_rekening'] ?? ''));
            $nmRek  = trim((string) ($d['nama_rekening'] ?: $d['nama']));
            $net    = (int) round((float) $d['total_amount']);
            $ket    = "GAJI KE-13 PPPK-PW TA {$header['year']} - {$header['nama_skpd']}";

            $lines[] = implode(';', [
                $idx + 1,
                $norek !== '' ? $norek : 'BELUM_DIISI',
                str_replace(';', ',', $nmRek),
                $bank,
                $kdBank,
                $net,
                $d['nip'],
                str_replace(';', ',', mb_substr($ket, 0, 80)),
            ]);
        }

        AuditLogger::log('EXPORT_BANK_CMS', "Mengunduh CMS Bank Kalsel Gaji Ke-13 #{$id}", 'tb_gaji13', $id);

        $slugSkpd = preg_replace('/[^A-Za-z0-9]/', '_', (string) $header['nama_skpd']);
        $filename = "CMS_BankKalsel_Gaji13_{$slugSkpd}_{$header['year']}.csv";

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody("\xEF\xBB\xBF" . implode("\r\n", $lines));
    }

    public function printDaftar(int $id)
    {
        if (! $this->can('export', 'gaji13')) {
            return redirect()->to('/gaji13')->with('error', 'Akses ditolak: Anda tidak memiliki izin mencetak daftar Gaji Ke-13.');
        }

        $model  = new Gaji13Model();
        $header = $model->getFullHeader($id);
        if (! $header || ! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/gaji13')->with('error', 'Data tidak ditemukan.');
        }
        $repModel = new ReportSettingModel();
        return view('gaji13/print_daftar', [
            'header'        => $header,
            'details'       => $model->getDetails($id),
            'reportSetting' => $repModel->getBySkpd((int) $header['skpd_id']),
        ]);
    }

    public function printRekap(int $id)
    {
        if (! $this->can('export', 'gaji13')) {
            return redirect()->to('/gaji13')->with('error', 'Akses ditolak: Anda tidak memiliki izin mencetak rekap Gaji Ke-13.');
        }

        $model  = new Gaji13Model();
        $header = $model->getFullHeader($id);
        if (! $header || ! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/gaji13')->with('error', 'Data tidak ditemukan.');
        }

        $details  = $model->getDetails($id);
        $repModel = new ReportSettingModel();
        $summary  = $this->buildRekapSummary($details);

        return view('gaji13/print_rekap', [
            'header'        => $header,
            'details'       => $details,
            'reportSetting' => $repModel->getBySkpd((int) $header['skpd_id']),
            'summary'       => $summary,
        ]);
    }

    /**
     * Cetak Lembar Ceklist Kelengkapan Berkas Usulan Pembayaran Gaji Ke-13.
     */
    public function printChecklist(int $id)
    {
        if (! $this->can('export', 'gaji13')) {
            return redirect()->to('/gaji13')->with('error', 'Akses ditolak: Anda tidak memiliki izin mencetak ceklist berkas.');
        }

        $model  = new Gaji13Model();
        $header = $model->getFullHeader($id);
        if (! $header || ! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/gaji13')->with('error', 'Data tidak ditemukan.');
        }

        $details  = $model->getDetails($id);
        $repModel = new ReportSettingModel();
        $rkaModel = new \App\Models\RkaModel();
        $rkaId    = (int) ($header['rka_id'] ?? 0);
        $budget   = $rkaId > 0
            ? $rkaModel->getBudgetSummary($rkaId, (int) $header['year'])
            : $rkaModel->getBudgetGuard((int) ($header['skpd_id'] ?? 0), (string) ($header['kode_sub_giat'] ?? ''), (int) ($header['year'] ?? date('Y')));
        $summary  = $this->buildRekapSummary($details);

        return view('payment/print_checklist', [
            'header'        => $header,
            'details'       => $details,
            'reportSetting' => $repModel->getBySkpd((int) $header['skpd_id']),
            'summary'       => $summary,
            'budget'        => $budget,
            'payment_type'  => 'gaji13',
        ]);
    }

    private function buildRekapSummary(array $details): array
    {
        $rekapGolru   = [];
        $rekapJabatan = [];
        $totGp = 0; $totBruto = 0; $totPjk = 0; $totIwp = 0; $totPot = 0; $totNet = 0;

        foreach ($details as $d) {
            $g   = trim((string) ($d['golru'] ?: '-'));
            $j   = trim((string) ($d['jabatan'] ?: 'Tenaga Administrasi / Umum'));
            $gp  = (float) $d['gaji_pokok'];
            $br  = (float) ($d['gaji13_bruto'] ?? $gp);
            $pjk = (float) $d['pajak'];
            $iwp = (float) $d['iwp'];
            $pot = (float) $d['potongan'];
            $net = (float) $d['total_amount'];

            $totGp    += $gp;
            $totBruto += $br;
            $totPjk   += $pjk;
            $totIwp   += $iwp;
            $totPot   += $pot;
            $totNet   += $net;

            if (! isset($rekapGolru[$g])) {
                $rekapGolru[$g] = [
                    'golru' => $g,
                    'count' => 0,
                    'gp'    => 0,
                    'bruto' => 0,
                    'pajak' => 0,
                    'iwp'   => 0,
                    'pot'   => 0,
                    'net'   => 0,
                ];
            }
            $rekapGolru[$g]['count']++;
            $rekapGolru[$g]['gp']    += $gp;
            $rekapGolru[$g]['bruto'] += $br;
            $rekapGolru[$g]['pajak'] += $pjk;
            $rekapGolru[$g]['iwp']   += $iwp;
            $rekapGolru[$g]['pot']   += $pot;
            $rekapGolru[$g]['net']   += $net;

            // Rekapitulasi IWP per Jabatan
            if (! isset($rekapJabatan[$j])) {
                $rekapJabatan[$j] = [
                    'jabatan'     => $j,
                    'count'       => 0,
                    'bruto'       => 0,
                    'iwp_pegawai' => 0,
                    'iwp_pemda'   => 0,
                    'total_iuran' => 0,
                ];
            }
            $iwpPem = round(min($br, 12000000.0) * 0.04);
            $rekapJabatan[$j]['count']++;
            $rekapJabatan[$j]['bruto']       += $br;
            $rekapJabatan[$j]['iwp_pegawai'] += $iwp;
            $rekapJabatan[$j]['iwp_pemda']   += $iwpPem;
            $rekapJabatan[$j]['total_iuran'] += ($iwp + $iwpPem);
        }

        ksort($rekapGolru);
        ksort($rekapJabatan);

        return [
            'tot_gp'       => $totGp,
            'tot_bruto'    => $totBruto,
            'tot_pajak'    => $totPjk,
            'tot_iwp'      => $totIwp,
            'tot_pot'      => $totPot,
            'tot_net'      => $totNet,
            'rekapGolru'   => $rekapGolru,
            'rekapJabatan' => $rekapJabatan,
        ];
    }

    public function delete(int $id)
    {
        if (! $this->can('delete', 'gaji13')) {
            return redirect()->to('/gaji13')->with('error', 'Akses ditolak: Anda tidak memiliki izin menghapus pengajuan Gaji Ke-13.');
        }

        $model  = new Gaji13Model();
        $header = $model->getFullHeader($id);
        if (! $header || ! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/gaji13')->with('error', 'Akses ditolak.');
        }
        if (($header['workflow_status'] ?? 'draft') === 'sp2d') {
            return redirect()->back()->with('error', 'Daftar Gaji Ke-13 berstatus SP2D Cair terkunci.');
        }

        $db = \Config\Database::connect();
        $db->transStart();
        $db->table('tb_gaji13_detail')->where('gaji13_id', $id)->delete();
        $model->delete($id);
        $db->transComplete();

        AuditLogger::log('DELETE_GAJI13', "Menghapus daftar Gaji Ke-13 #{$id} ({$header['nama_skpd']})", 'tb_gaji13', $id);

        return redirect()->to('/gaji13')->with('success', 'Data Gaji Ke-13 berhasil dihapus.');
    }
}
