<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\PaymentDetailModel;
use App\Models\PaymentModel;
use App\Models\PegawaiModel;
use App\Models\ReportSettingModel;
use App\Models\RkaModel;

class PaymentController extends BaseController
{
    public function index()
    {
        if (! $this->canAccess('payment')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Gaji Bulanan.');
        }

        $paymentModel = new PaymentModel();

        $month      = $this->request->getGet('month') ? (int) $this->request->getGet('month') : null;
        $search     = trim((string) $this->request->getGet('q'));
        $wfStatus   = trim((string) $this->request->getGet('wf')) ?: null;
        $sumberDana = trim((string) $this->request->getGet('sumber_dana')) ?: null;
        if ($sumberDana !== null && ! in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $sumberDana = null;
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

        $perPage = (int) ($this->request->getGet('per_page') ?: 25);
        if (! in_array($perPage, [15, 25, 50, 100], true)) {
            $perPage = 25;
        }

        $summary = $paymentModel->getTotalsSummary($this->activeYear, $month, $skpdId, $search, $skpdIds, $wfStatus, $sumberDana);
        $sumAmount    = (float) ($summary['sum_amount'] ?? 0);
        $sumEmployees = (int) ($summary['sum_employees'] ?? 0);
        $totalPayments= (int) ($summary['total_count'] ?? 0);

        $viewMode = trim((string) $this->request->getGet('view'));
        if (! in_array($viewMode, ['timeline', 'table'], true)) {
            $viewMode = ($month || $search !== '') ? 'table' : 'timeline';
        }

        $timelineMap = $paymentModel->getMonthlyTimelineSummary($this->activeYear, $skpdId, $search, $skpdIds, $wfStatus, $sumberDana);
        $payments    = $paymentModel->getPaginatedList($this->activeYear, $month, $skpdId, $search, $perPage, $skpdIds, $wfStatus, $sumberDana);

        return $this->render('payment/index', [
            'title'            => 'Pembayaran Gaji Bulanan',
            'activeMenu'       => 'payment',
            'viewMode'         => $viewMode,
            'timelineMap'      => $timelineMap,
            'payments'         => $payments,
            'pager'            => $paymentModel->pager,
            'totalPayments'    => $totalPayments,
            'perPage'          => $perPage,
            'filterMonth'      => $month,
            'filterSkpd'       => $skpdId,
            'filterWorkflow'   => $wfStatus,
            'filterSumberDana' => $sumberDana,
            'search'           => $search,
            'sumAmount'        => $sumAmount,
            'sumEmployees'     => $sumEmployees,
            'skpdList'         => $this->getScopedSkpdDropdown(),
        ]);
    }

    public function create()
    {
        if (! $this->can('create', 'payment')) {
            return redirect()->to('/payment')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuat pengajuan gaji.');
        }

        $rkaModel = new RkaModel();
        $rkaList  = $rkaModel->getWithDetails(
            $this->activeYear,
            ($this->isSuper || $this->isKoordinator) ? null : $this->userSkpdId,
            null,
            $this->isKoordinator ? $this->allowedSkpdIds : null
        );

        return $this->render('payment/create', [
            'title'      => 'Buat Pembayaran Gaji Baru',
            'activeMenu' => 'payment',
            'rkaList'    => $rkaList,
            'guardMode'  => $this->sysSettings['budget_guard_mode'] ?? 'hard',
        ]);
    }

    public function employeesForRka()
    {
        $rkaId = (int) $this->request->getGet('rka_id');
        $month = (int) ($this->request->getGet('month') ?: date('n'));
        $year  = (int) ($this->request->getGet('year') ?: $this->activeYear);

        $rkaModel = new RkaModel();
        $rka      = $rkaModel->findDetail($rkaId);
        if (! $rka) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'RKA tidak ditemukan.']);
        }
        if (! $this->canAccessSkpd((int) $rka['skpd_id'])) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Akses ditolak.']);
        }

        $paymentModel = new PaymentModel();
        $dup = $paymentModel->where('rka_id', $rkaId)->where('month', $month)->where('year', $year)->first();
        if ($dup) {
            return $this->response->setJSON([
                'success'     => false,
                'duplicateId' => (int) $dup['id'],
                'message'     => 'Pembayaran bulan ' . bulan_indo($month) . ' ' . $year . ' untuk Sub-Kegiatan ini sudah ada.',
            ]);
        }

        $pegawaiModel   = new PegawaiModel();
        $repModel       = new ReportSettingModel();
        $employees      = $pegawaiModel->getBySkpd((int) $rka['skpd_id'], true);
        $employees      = array_values(array_filter($employees, fn ($e) => ($e['status_aktif'] ?? 'Aktif') === 'Aktif'));
        $alreadyPaidMap = $paymentModel->getAlreadyPaidMap((int) $rka['skpd_id'], $month, $year);
        $prevRkaEmpIds  = $paymentModel->getPreviousRkaEmployeeIds($rkaId);
        $repSetting     = $repModel->getBySkpd((int) $rka['skpd_id']);
        $budget         = $rkaModel->getBudgetSummary($rkaId, $year);
        $defaultBupAge  = default_usia_bup($this->sysSettings);

        $result = [];
        foreach ($employees as $emp) {
            $eid       = (int) $emp['id'];
            $gapok     = (float) ($emp['gapok'] ?? 0);
            $tunjangan = (float) ($emp['tunjangan'] ?? 0);
            $pajak     = (float) ($emp['pajak'] ?? 0);
            $iwp       = (float) ($emp['iwp'] ?? 0);
            $potongan  = (float) ($emp['potongan'] ?? 0);
            $bersih    = ($gapok + $tunjangan) - ($pajak + $iwp + $potongan);

            $bupInfo     = evaluate_employee_bup($emp, $year, $month, $defaultBupAge);
            $paidIn      = $alreadyPaidMap[$eid] ?? null;
            $preselected = ! $bupInfo['blocked'] && ($paidIn === null) && (empty($prevRkaEmpIds) || in_array($eid, $prevRkaEmpIds, true));

            $result[] = [
                'id'           => $eid,
                'nip'          => $emp['nip'],
                'nama'         => $emp['nama'],
                'jabatan'      => $emp['jabatan'],
                'golru'        => $emp['golru'],
                'no_rekening'  => $emp['no_rekening'] ?? '',
                'status_ptkp'  => $emp['status_ptkp'] ?? 'TK/0',
                'sumber_dana'  => $emp['sumber_dana'] ?? 'APBD',
                'gapok'        => $gapok,
                'tunjangan'    => $tunjangan,
                'pajak'        => $pajak,
                'iwp'          => $iwp,
                'potongan'     => $potongan,
                'total'        => $bersih,
                'paid_in'      => $paidIn,
                'preselected'  => $preselected,
                'bup_blocked'  => $bupInfo['blocked'],
                'bup_age'      => $bupInfo['bup_age'],
                'tgl_lahir'    => $bupInfo['tgl_lahir'] ? tgl_indo($bupInfo['tgl_lahir']) : '-',
                'tmt_bup'      => $bupInfo['tmt_bup'],
                'tmt_bup_indo' => $bupInfo['tmt_bup_indo'],
            ];
        }

        return $this->response->setJSON([
            'success'      => true,
            'rka'          => $rka,
            'budget'       => $budget,
            'guardMode'    => $this->sysSettings['budget_guard_mode'] ?? 'hard',
            'repSetting'   => $repSetting,
            'hasPrevGroup' => ! empty($prevRkaEmpIds),
            'employees'    => $result,
        ]);
    }

    public function store()
    {
        if (! $this->can('create', 'payment')) {
            return redirect()->to('/payment')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuat pengajuan gaji.');
        }

        @set_time_limit(180);

        $rkaId       = (int) $this->request->getPost('rka_id');
        $month       = (int) $this->request->getPost('month');
        $year        = $this->fiscalYearLocked ? $this->activeYear : (int) $this->request->getPost('year');
        $paymentDate = (string) $this->request->getPost('payment_date');

        $payloadRaw = trim((string) $this->request->getPost('payload_json'));
        $payload    = $payloadRaw !== '' ? json_decode($payloadRaw, true) : null;
        if (is_array($payload) && isset($payload['emp_ids'])) {
            $selectedIds = (array) $payload['emp_ids'];
            $notesPost   = (array) ($payload['emp_notes'] ?? []);
        } else {
            $selectedIds = (array) $this->request->getPost('emp_ids');
            $notesPost   = (array) $this->request->getPost('emp_notes');
        }

        if (! $rkaId || ! $month || ! $year || $paymentDate === '' || empty($selectedIds)) {
            return redirect()->back()->with('error', 'Harap pilih Sub-Kegiatan (RKA), tanggal pembayaran, dan minimal 1 pegawai penerima.');
        }

        $rkaModel = new RkaModel();
        $rka      = $rkaModel->findDetail($rkaId);
        if (! $rka || ! $this->canAccessSkpd((int) $rka['skpd_id'])) {
            return redirect()->to('/payment')->with('error', 'Sub-Kegiatan tidak valid atau akses ditolak.');
        }

        $paymentModel = new PaymentModel();
        if ($paymentModel->where('rka_id', $rkaId)->where('month', $month)->where('year', $year)->first()) {
            return redirect()->back()->with('error', 'Pembayaran gaji pada Sub-Kegiatan dan periode tersebut sudah pernah dibuat.');
        }

        $alreadyPaidMap = $paymentModel->getAlreadyPaidMap((int) $rka['skpd_id'], $month, $year);
        $gapokPost      = (array) $this->request->getPost('gapok');
        $tunjPost       = (array) $this->request->getPost('tunjangan');
        $pajakPost      = (array) $this->request->getPost('pajak');
        $iwpPost        = (array) $this->request->getPost('iwp');
        $potPost        = (array) $this->request->getPost('potongan');

        $repModel = new ReportSettingModel();
        $rep      = $repModel->getBySkpd((int) $rka['skpd_id']);

        // Proteksi Ketat: Pegawai berstatus Pensiun / Tidak Aktif dilarang masuk daftar gaji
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
            return redirect()->back()->with('error', 'Gagal memproses daftar gaji: Terdapat pegawai yang berstatus Pensiun / Tidak Aktif sehingga tidak dapat diikutsertakan dalam daftar gaji: ' . implode(', ', $pensiunList));
        }

        // Tarik nominal resmi langsung dari Master Pegawai (pegawai_pw) agar nominal tidak bisa diubah manual saat pembuatan gaji
        $empRows = $db->table('pegawai_pw')
            ->select('id, nip, nama, tgl_lahir, usia_bup, gapok, tunjangan, pajak, iwp, potongan')
            ->whereIn('id', $selectedIntIds)
            ->where('idskpd', (int) $rka['skpd_id'])
            ->where('status_aktif', 'Aktif')
            ->get()
            ->getResultArray();

        $defaultBupAge  = default_usia_bup($this->sysSettings);
        $bupBlockedList = [];
        $empMap         = [];
        foreach ($empRows as $er) {
            $bupInfo = evaluate_employee_bup($er, $year, $month, $defaultBupAge);
            if ($bupInfo['blocked']) {
                $bupBlockedList[] = "{$er['nama']} (NIP: {$er['nip']} — BUP {$bupInfo['bup_age']} thn, TMT {$bupInfo['tmt_bup_indo']})";
                continue;
            }
            $empMap[(int) $er['id']] = $er;
        }

        if (! empty($bupBlockedList)) {
            return redirect()->back()->with('error', 'Ditolak Otomatis (Melewati BUP): Terdapat pegawai aktif yang sudah memasuki/melewati Batas Usia Pensiun pada periode ' . bulan_indo($month) . ' ' . $year . ': ' . implode(', ', $bupBlockedList));
        }

        $detailRows = [];
        $grandTotal = 0.0;

        foreach ($selectedIntIds as $eid) {
            if (isset($alreadyPaidMap[$eid]) || ! isset($empMap[$eid])) {
                continue;
            }
            $em  = $empMap[$eid];
            $gp  = (float) ($em['gapok'] ?? 0);
            $tj  = (float) ($em['tunjangan'] ?? 0);
            $pjk = (float) ($em['pajak'] ?? 0);
            $iwp = (float) ($em['iwp'] ?? 0);
            $pot = (float) ($em['potongan'] ?? 0);
            $tot = ($gp + $tj) - ($pjk + $iwp + $pot);

            $grandTotal += $tot;
            $detailRows[] = [
                'employee_id'  => $eid,
                'gaji_pokok'   => $gp,
                'tunjangan'    => $tj,
                'pajak'        => $pjk,
                'iwp'          => $iwp,
                'potongan'     => $pot,
                'total_amount' => $tot,
                'notes'        => trim((string) ($notesPost[$eid] ?? '')) ?: null,
                'created_at'   => date('Y-m-d H:i:s'),
            ];
        }

        if (empty($detailRows)) {
            return redirect()->back()->with('error', 'Tidak ada pegawai valid yang dapat diproses.');
        }

        // Real-time Budget Guard validation
        $budget    = $rkaModel->getBudgetSummary($rkaId, $year);
        $guardMode = $this->sysSettings['budget_guard_mode'] ?? 'hard';
        if ($budget['pagu'] > 0 && $grandTotal > $budget['sisa'] && $guardMode === 'hard') {
            return redirect()->back()->with(
                'error',
                sprintf(
                    'Pengajuan ditolak oleh Pengunci Pagu RKA! Total pencairan (%s) melebihi Sisa Pagu Sub-Kegiatan (%s dari total pagu %s).',
                    rupiah($grandTotal),
                    rupiah(max(0, $budget['sisa'])),
                    rupiah($budget['pagu'])
                )
            );
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $paymentId = (int) $paymentModel->insert([
            'rka_id'            => $rkaId,
            'month'             => $month,
            'year'              => $year,
            'payment_date'      => $paymentDate,
            'total_amount'      => $grandTotal,
            'total_employees'   => count($detailRows),
            'notes'             => trim((string) $this->request->getPost('notes')) ?: null,
            'nama_penerima'     => trim((string) $this->request->getPost('nama_penerima')) ?: null,
            'jabatan_penerima'  => trim((string) $this->request->getPost('jabatan_penerima')) ?: null,
            'nip_kepala'        => $rep['nip_kepala'] ?: null,
            'nama_kepala'       => $rep['nama_kepala'] ?: null,
            'jabatan_kepala'    => $rep['jabatan_kepala'] ?: null,
            'nip_bendahara'     => $rep['nip_bendahara'] ?: null,
            'nama_bendahara'    => $rep['nama_bendahara'] ?: null,
            'jabatan_bendahara' => $rep['jabatan_bendahara'] ?: null,
            'workflow_status'   => 'draft',
            'created_by'        => (int) $this->session->get('user_id'),
            'created_at'        => date('Y-m-d H:i:s'),
        ], true);

        foreach ($detailRows as &$dr) {
            $dr['payment_id'] = $paymentId;
        }
        unset($dr);
        foreach (array_chunk($detailRows, 500) as $chunk) {
            $db->table('tb_payment_detail')->insertBatch($chunk);
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->with('error', 'Gagal menyimpan transaksi pembayaran ke database.');
        }

        AuditLogger::log(
            'CREATE_PAYMENT',
            "Membuat daftar gaji bulan " . bulan_indo($month) . " {$year} ({$rka['nama_skpd']}) sejumlah " . rupiah($grandTotal),
            'tb_payment',
            $paymentId,
            null,
            ['month' => $month, 'year' => $year, 'employees' => count($detailRows), 'total' => $grandTotal]
        );

        return redirect()->to('/payment/detail/' . $paymentId)->with('success', 'Pembayaran gaji bulan ' . bulan_indo($month) . ' ' . $year . ' berhasil disimpan!');
    }

    public function detail(int $id)
    {
        $data = $this->loadAuthorizedPayment($id);
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }

        $rkaModel = new RkaModel();
        $budget   = $rkaModel->getBudgetSummary((int) $data['header']['rka_id'], (int) $data['header']['year']);

        $waLogModel = new \App\Models\WaNotificationLogModel();
        $waStats    = $waLogModel->getStatsByPayment($id, 'gaji');
        $waLogs     = $waLogModel->getLogsByPayment($id, 'gaji', 50);

        return $this->render('payment/detail', array_merge($data, $this->buildRekapSummary($data['details']), [
            'title'      => 'Rincian Pembayaran Gaji #' . $id,
            'activeMenu' => 'payment',
            'budget'     => $budget,
            'waStats'    => $waStats,
            'waLogs'     => $waLogs,
        ]));
    }

    /**
     * Update status verifikasi SKPD & pencairan SP2D oleh BPKAD.
     * SKPD: Verifikasi kebenaran daftar gaji (draft -> verified).
     * BPKAD: Penerbitan dan penginputan data SP2D (verified -> sp2d).
     */
    public function updateWorkflow(int $id)
    {
        $paymentModel = new PaymentModel();
        $header       = $paymentModel->getFullHeader($id);
        if (! $header || ! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/payment')->with('error', 'Data tidak ditemukan atau akses ditolak.');
        }

        $currentStatus = $header['workflow_status'] ?? 'draft';
        $newStatus     = trim((string) $this->request->getPost('workflow_status'));

        if ($this->isSkpdRole) {
            // KEWENANGAN SKPD: HANYA SAMPAI VERIFIKASI BAHWA DAFTAR SUDAH BENAR
            if (! $this->can('verify', 'payment') && ! $this->can('create', 'payment')) {
                return redirect()->to('/payment')->with('error', 'Akses ditolak: Anda tidak memiliki izin memverifikasi daftar gaji.');
            }

            if ($newStatus === 'sp2d') {
                return redirect()->back()->with('error', 'Akses ditolak: Pihak SKPD hanya berwenang memverifikasi kebenaran daftar gaji. Penginputan dan penerbitan SP2D merupakan wewenang Admin BPKAD.');
            }

            if (! in_array($newStatus, ['draft', 'verified'], true)) {
                $newStatus = 'draft';
            }

            if ($currentStatus === 'sp2d') {
                return redirect()->back()->with('error', 'Daftar gaji telah berstatus SP2D Cair dan terkunci. Hubungi Admin BPKAD jika memerlukan pembatalan atau revisi.');
            }

            if (in_array($currentStatus, ['verified', 'spm'], true)) {
                return redirect()->back()->with('error', 'Daftar gaji sudah diverifikasi SKPD dan terkunci. Pembukaan kembali status ke Draft hanya dapat dilakukan oleh Admin / Superadmin.');
            }

            $noSpp   = $header['no_spp'] ?? null;
            $noSpm   = $header['no_spm'] ?? null;
            // SP2D tetap tidak berubah (hanya BPKAD yang berhak mengisi)
            $noSp2d  = $header['no_sp2d'] ?? null;
            $tglSp2d = $header['tgl_sp2d'] ?? null;

            $actionMessage = ($newStatus === 'verified')
                ? 'Daftar gaji berhasil diverifikasi oleh SKPD dan siap diajukan untuk penerbitan SP2D BPKAD.'
                : 'Status daftar gaji dikembalikan ke Draft SKPD untuk perbaikan data.';
        } else {
            // KEWENANGAN ADMIN BPKAD / SUPERADMIN: KONTROL PENUH ATAS SP2D
            if (! $this->can('verify', 'payment')) {
                return redirect()->to('/payment')->with('error', 'Akses ditolak: Anda tidak memiliki izin verifikasi perbendaharaan BPKAD.');
            }

            if (! in_array($newStatus, ['draft', 'verified', 'sp2d'], true)) {
                $newStatus = 'draft';
            }

            $noSpp   = $header['no_spp'] ?? null;
            $noSpm   = $header['no_spm'] ?? null;
            $noSp2d  = trim((string) $this->request->getPost('no_sp2d')) ?: null;
            $tglSp2d = trim((string) $this->request->getPost('tgl_sp2d')) ?: null;

            if ($newStatus === 'sp2d') {
                if (empty($noSp2d)) {
                    return redirect()->back()->with('error', 'Harap masukkan Nomor SP2D BPKAD untuk mengesahkan status SP2D Cair.');
                }
                if (empty($tglSp2d)) {
                    $tglSp2d = date('Y-m-d');
                }
            }

            $actionMessage = ($newStatus === 'sp2d')
                ? 'Data SP2D berhasil dicatat dan status pencairan gaji disahkan menjadi SP2D Cair.'
                : 'Status pencairan gaji berhasil diperbarui oleh Admin BPKAD.';
        }

        $upd = [
            'workflow_status' => $newStatus,
            'no_spp'          => $noSpp,
            'no_spm'          => $noSpm,
            'no_sp2d'         => $noSp2d,
            'tgl_sp2d'        => $tglSp2d,
            'updated_by'      => (int) $this->session->get('user_id'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ];

        if (in_array($newStatus, ['verified', 'sp2d'], true)) {
            $upd['verified_by'] = (int) $this->session->get('user_id');
            $upd['verified_at'] = date('Y-m-d H:i:s');
        }

        $paymentModel->update($id, $upd);

        $waInfo = '';
        if ($newStatus === 'sp2d' && $currentStatus !== 'sp2d') {
            try {
                $broadcastRes = \App\Libraries\WhatsAppGateway::broadcastPayment($id, 'gaji');
                if (($broadcastRes['sent'] ?? 0) > 0) {
                    $waInfo = " Notifikasi WhatsApp SP2D Cair otomatis terkirim ke {$broadcastRes['sent']} pegawai.";
                }
            } catch (\Throwable $e) {
                log_message('error', 'WA Broadcast Error: ' . $e->getMessage());
            }
        }

        AuditLogger::log(
            'WORKFLOW_PAYMENT',
            "Memperbarui status pencairan Gaji #{$id} ({$header['nama_skpd']}) menjadi " . workflow_label($newStatus),
            'tb_payment',
            $id,
            ['workflow_status' => $currentStatus, 'no_sp2d' => $header['no_sp2d'] ?? null],
            ['workflow_status' => $newStatus, 'no_spp' => $noSpp, 'no_spm' => $noSpm, 'no_sp2d' => $noSp2d]
        );

        return redirect()->to('/payment/detail/' . $id)->with('success', $actionMessage . $waInfo);
    }

    /**
     * Broadcast manual notifikasi WhatsApp SP2D Cair ke seluruh pegawai.
     */
    public function broadcastWa(int $id)
    {
        $paymentModel = new PaymentModel();
        $header       = $paymentModel->getFullHeader($id);
        if (! $header || ! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/payment')->with('error', 'Data tidak ditemukan atau akses ditolak.');
        }

        if (($header['workflow_status'] ?? '') !== 'sp2d') {
            return redirect()->back()->with('error', 'Broadcast WhatsApp hanya dapat dikirim jika status pembayaran sudah SP2D Cair.');
        }

        try {
            $res = \App\Libraries\WhatsAppGateway::broadcastPayment($id, 'gaji');
            $msg = "Hasil Broadcast WhatsApp: {$res['sent']} terkirim, {$res['failed']} gagal, {$res['no_phone']} tanpa nomor WA (Total {$res['total']} pegawai).";
            return redirect()->to('/payment/detail/' . $id)->with('success', $msg);
        } catch (\Throwable $e) {
            return redirect()->to('/payment/detail/' . $id)->with('error', 'Gagal mengirim broadcast WhatsApp: ' . $e->getMessage());
        }
    }

    /**
     * Export Cash Management System (CMS) Bank Kalsel CSV Payroll File.
     */
    public function exportBankCms(int $id)
    {
        if (! $this->can('export', 'payment')) {
            return redirect()->to('/payment')->with('error', 'Akses ditolak: Anda tidak memiliki izin mengunduh file CMS Bank Kalsel.');
        }

        $data = $this->loadAuthorizedPayment($id);
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }

        $h       = $data['header'];
        $details = $data['details'];
        $periode = strtoupper(bulan_indo((int) $h['month'])) . ' ' . $h['year'];

        $lines   = [];
        $lines[] = implode(';', [
            'NO_URUT',
            'NO_REKENING_TUJUAN',
            'NAMA_PEMILIK_REKENING',
            'NAMA_BANK',
            'KODE_BANK',
            'NOMINAL_GAJI_BERSIH',
            'NIP_PEGAWAI',
            'KETERANGAN_TRANSFER',
        ]);

        foreach ($details as $idx => $d) {
            $bank   = strtoupper(trim((string) ($d['nama_bank'] ?: 'BANK KALSEL')));
            $kdBank = str_contains($bank, 'KALSEL') ? '122' : '000';
            $norek  = preg_replace('/\s+/', '', (string) ($d['no_rekening'] ?? ''));
            $nmRek  = trim((string) ($d['nama_rekening'] ?: $d['nama']));
            $net    = (int) round((float) $d['total_amount']);
            $ket    = "GAJI PPPK-PW {$periode} - {$h['nama_skpd']}";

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

        AuditLogger::log(
            'EXPORT_BANK_CMS',
            "Mengunduh file CMS Payroll Bank Kalsel untuk Gaji #{$id} ({$h['nama_skpd']} - {$periode})",
            'tb_payment',
            $id
        );

        $slugSkpd = preg_replace('/[^A-Za-z0-9]/', '_', (string) $h['nama_skpd']);
        $filename = "CMS_BankKalsel_Gaji_{$slugSkpd}_" . bulan_indo((int) $h['month']) . "_{$h['year']}.csv";

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody("\xEF\xBB\xBF" . implode("\r\n", $lines));
    }

    public function delete(int $id)
    {
        if (! $this->can('delete', 'payment')) {
            return redirect()->to('/payment')->with('error', 'Akses ditolak: Anda tidak memiliki izin menghapus pengajuan gaji.');
        }

        $paymentModel = new PaymentModel();
        $header       = $paymentModel->getFullHeader($id);
        if (! $header) {
            return redirect()->to('/payment')->with('error', 'Data pembayaran tidak ditemukan.');
        }
        if (! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/payment')->with('error', 'Akses ditolak.');
        }
        if (($header['workflow_status'] ?? 'draft') === 'sp2d') {
            return redirect()->back()->with('error', 'Daftar gaji yang telah berstatus SP2D Cair terkunci dan tidak dapat dihapus.');
        }

        $db = \Config\Database::connect();
        $db->transStart();
        $db->table('tb_payment_detail')->where('payment_id', $id)->delete();
        $paymentModel->delete($id);
        $db->transComplete();

        AuditLogger::log(
            'DELETE_PAYMENT',
            "Menghapus daftar gaji #{$id} ({$header['nama_skpd']} - " . bulan_indo((int) $header['month']) . " {$header['year']})",
            'tb_payment',
            $id,
            ['total_amount' => $header['total_amount'], 'total_employees' => $header['total_employees']]
        );

        return redirect()->to('/payment')->with('success', 'Transaksi pembayaran gaji berhasil dihapus.');
    }

    public function printDaftar(int $id)
    {
        $data = $this->loadAuthorizedPayment($id);
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }
        return view('payment/print_daftar', $data);
    }

    /**
     * Cetak Rekapitulasi Pembayaran Gaji (Kulit Gaji SIMGAJI).
     */
    public function printRekap(int $id)
    {
        $data = $this->loadAuthorizedPayment($id);
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }

        $data = array_merge($data, $this->buildRekapSummary($data['details']));
        return view('payment/print_rekap', $data);
    }

    public function printKwitansi(int $id)
    {
        $data = $this->loadAuthorizedPayment($id);
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }
        $data = array_merge($data, $this->buildRekapSummary($data['details']));
        return view('payment/print_kwitansi', $data);
    }

    public function printSptjm(int $id)
    {
        $data = $this->loadAuthorizedPayment($id);
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }
        return view('payment/print_sptjm', $data);
    }

    /**
     * Cetak Lembar Ceklist & Kendali Kelengkapan Berkas Usulan Pembayaran Gaji.
     */
    public function printChecklist(int $id)
    {
        $data = $this->loadAuthorizedPayment($id);
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }

        $rkaModel             = new \App\Models\RkaModel();
        $rkaId                = (int) ($data['header']['rka_id'] ?? 0);
        $data['budget']       = $rkaId > 0
            ? $rkaModel->getBudgetSummary($rkaId, (int) $data['header']['year'])
            : $rkaModel->getBudgetGuard((int) ($data['header']['skpd_id'] ?? 0), (string) ($data['header']['kode_sub_giat'] ?? ''), (int) ($data['header']['year'] ?? date('Y')));
        $data['summary']      = $this->buildRekapSummary($data['details']);
        $data['payment_type'] = 'gaji';

        return view('payment/print_checklist', $data);
    }

    public function printSlip(int $id, int $employeeId)
    {
        $data = $this->loadAuthorizedPayment($id);
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }

        $selected = null;
        foreach ($data['details'] as $d) {
            if ((int) $d['employee_id'] === $employeeId) {
                $selected = $d;
                break;
            }
        }
        if (! $selected) {
            return redirect()->to('/payment/detail/' . $id)->with('error', 'Data slip pegawai tidak ditemukan.');
        }

        $data['slip'] = $selected;
        return view('payment/print_slip', $data);
    }

    public function exportExcel(int $id)
    {
        $data = $this->loadAuthorizedPayment($id);
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }

        $h        = $data['header'];
        $filename = 'Daftar_Gaji_' . preg_replace('/[^A-Za-z0-9]/', '_', $h['nama_skpd']) . '_' . bulan_indo((int) $h['month']) . '_' . $h['year'] . '.xls';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody(view('payment/export_excel', $data));
    }

    private function loadAuthorizedPayment(int $id)
    {
        $paymentModel = new PaymentModel();
        $header       = $paymentModel->getFullHeader($id);
        if (! $header) {
            return redirect()->to('/payment')->with('error', 'Data pembayaran tidak ditemukan.');
        }
        if (! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/payment')->with('error', 'Akses ditolak ke SKPD lain.');
        }

        $repModel = new ReportSettingModel();
        return [
            'header'        => $header,
            'details'       => $paymentModel->getDetails($id),
            'reportSetting' => $repModel->getBySkpd((int) $header['skpd_id']),
        ];
    }

    private function buildRekapSummary(array $details): array
    {
        $rekapGolru   = [];
        $rekapJabatan = [];
        $rekapSatker  = [];
        $totGp = 0; $totTj = 0; $totPjk = 0; $totIwp = 0; $totPot = 0; $totNet = 0;

        foreach ($details as $d) {
            $g   = trim((string) ($d['golru'] ?: '-'));
            $j   = trim((string) ($d['jabatan'] ?: 'Tenaga Administrasi / Umum'));
            $s   = trim((string) ($d['satker'] ?: ($d['upt'] ?: 'Induk SKPD')));
            $gp  = (float) $d['gaji_pokok'];
            $tj  = (float) $d['tunjangan'];
            $br  = $gp + $tj;
            $pjk = (float) $d['pajak'];
            $iwp = (float) $d['iwp'];
            $pot = (float) $d['potongan'];
            $net = (float) $d['total_amount'];

            $totGp  += $gp;
            $totTj  += $tj;
            $totPjk += $pjk;
            $totIwp += $iwp;
            $totPot += $pot;
            $totNet += $net;

            // 1. Rekapitulasi Beban per Golongan
            if (! isset($rekapGolru[$g])) {
                $rekapGolru[$g] = [
                    'golru' => $g,
                    'count' => 0,
                    'gp'    => 0,
                    'tj'    => 0,
                    'bruto' => 0,
                    'pajak' => 0,
                    'iwp'   => 0,
                    'pot'   => 0,
                    'net'   => 0,
                ];
            }
            $rekapGolru[$g]['count']++;
            $rekapGolru[$g]['gp']    += $gp;
            $rekapGolru[$g]['tj']    += $tj;
            $rekapGolru[$g]['bruto'] += $br;
            $rekapGolru[$g]['pajak'] += $pjk;
            $rekapGolru[$g]['iwp']   += $iwp;
            $rekapGolru[$g]['pot']   += $pot;
            $rekapGolru[$g]['net']   += $net;

            // 2. Rekapitulasi Iuran Wajib Pegawai (IWP 1%) Dikelompokkan Berdasarkan Jabatan
            if (! isset($rekapJabatan[$j])) {
                $rekapJabatan[$j] = [
                    'jabatan'     => $j,
                    'count'       => 0,
                    'gp'          => 0,
                    'tj'          => 0,
                    'bruto'       => 0,
                    'iwp_pegawai' => 0, // 1% Potongan Pegawai
                    'iwp_pemda'   => 0, // 4% Kontribusi Pemprov Kalsel
                    'total_iuran' => 0, // 5% Total Iuran BPJS Kesehatan
                    'pajak'       => 0,
                    'net'         => 0,
                ];
            }
            $iwpPemda = \App\Libraries\TaxCalculator::calculateBpjs4Percent($br, $iwp);
            $rekapJabatan[$j]['count']++;
            $rekapJabatan[$j]['gp']          += $gp;
            $rekapJabatan[$j]['tj']          += $tj;
            $rekapJabatan[$j]['bruto']       += $br;
            $rekapJabatan[$j]['iwp_pegawai'] += $iwp;
            $rekapJabatan[$j]['iwp_pemda']   += $iwpPemda;
            $rekapJabatan[$j]['total_iuran'] += ($iwp + $iwpPemda);
            $rekapJabatan[$j]['pajak']       += $pjk;
            $rekapJabatan[$j]['net']         += $net;

            // 3. Rekapitulasi Satker / UPTD
            if (! isset($rekapSatker[$s])) {
                $rekapSatker[$s] = ['satker' => $s, 'count' => 0, 'net' => 0, 'iwp' => 0];
            }
            $rekapSatker[$s]['count']++;
            $rekapSatker[$s]['net'] += $net;
            $rekapSatker[$s]['iwp'] += $iwp;
        }

        ksort($rekapGolru);
        ksort($rekapJabatan);
        ksort($rekapSatker);

        return [
            'summary' => [
                'tot_gp'          => $totGp,
                'tot_tj'          => $totTj,
                'tot_bruto'       => $totGp + $totTj,
                'tot_pajak'       => $totPjk,
                'tot_iwp'         => $totIwp,
                'tot_iwp_pemda'   => array_sum(array_column($rekapJabatan, 'iwp_pemda')),
                'tot_total_iuran' => array_sum(array_column($rekapJabatan, 'total_iuran')),
                'tot_pot'         => $totPot,
                'tot_net'         => $totNet,
                'rekapGolru'      => $rekapGolru,
                'rekapJabatan'    => $rekapJabatan,
                'rekapSatker'     => $rekapSatker,
            ],
        ];
    }
}
