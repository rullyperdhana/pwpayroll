<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\GajiSusulanDetailModel;
use App\Models\GajiSusulanModel;
use App\Models\PaymentModel;
use App\Models\PegawaiModel;
use App\Models\ReportSettingModel;
use App\Models\RkaModel;

class GajiSusulanController extends BaseController
{
    public function index()
    {
        if (! $this->canAccess('gaji-susulan')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Gaji Susulan.');
        }

        $sumberDana = strtoupper(trim((string) $this->request->getGet('sumber_dana')));
        if (! in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $sumberDana = '';
        }

        $model = new GajiSusulanModel();
        $list  = $model->getList(
            $this->activeYear,
            ($this->isSuper || $this->isKoordinator) ? null : $this->userSkpdId,
            $this->isKoordinator ? $this->allowedSkpdIds : null,
            $sumberDana ?: null
        );

        return $this->render('gaji_susulan/index', [
            'title'            => 'Modul Gaji Susulan / Rapel',
            'activeMenu'       => 'gaji-susulan',
            'list'             => $list,
            'filterSumberDana' => $sumberDana,
        ]);
    }

    public function create()
    {
        if (! $this->can('create', 'gaji-susulan')) {
            return redirect()->to('/gaji-susulan')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuat pengajuan Gaji Susulan.');
        }

        $rkaModel = new RkaModel();
        $rkaList  = $rkaModel->getWithDetails(
            $this->activeYear,
            ($this->isSuper || $this->isKoordinator) ? null : $this->userSkpdId,
            null,
            $this->isKoordinator ? $this->allowedSkpdIds : null
        );

        return $this->render('gaji_susulan/create', [
            'title'      => 'Buat Pembayaran Gaji Susulan',
            'activeMenu' => 'gaji-susulan',
            'rkaList'    => $rkaList,
        ]);
    }

    /**
     * AJAX: Ambil daftar pegawai aktif pada SKPD RKA beserta status apakah sudah menerima
     * Gaji Bulanan atau Gaji Susulan pada bulan & tahun periode yang akan disusul.
     */
    public function employeesForRka()
    {
        $rkaId        = (int) $this->request->getGet('rka_id');
        $periodeMonth = (int) ($this->request->getGet('periode_month') ?: date('n'));
        $periodeYear  = (int) ($this->request->getGet('periode_year') ?: $this->activeYear);

        $rkaModel = new RkaModel();
        $rka      = $rkaModel->findDetail($rkaId);
        if (! $rka || ! $this->canAccessSkpd((int) $rka['skpd_id'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'RKA tidak valid atau di luar akses SKPD Anda.']);
        }

        $skpdId    = (int) $rka['skpd_id'];
        $pegModel  = new PegawaiModel();
        $employees = $pegModel->where('idskpd', $skpdId)
            ->where('status_aktif', 'Aktif')
            ->orderBy('nama', 'ASC')
            ->findAll();

        $paymentModel  = new PaymentModel();
        $alreadyPaid   = $paymentModel->getAlreadyPaidMap($skpdId, $periodeMonth, $periodeYear);
        $defaultBupAge = default_usia_bup($this->sysSettings);

        foreach ($employees as &$emp) {
            $bupInfo              = evaluate_employee_bup($emp, $periodeYear, $periodeMonth, $defaultBupAge);
            $emp['bup_blocked']   = $bupInfo['blocked'];
            $emp['bup_age']       = $bupInfo['bup_age'];
            $emp['tgl_lahir_ind'] = $bupInfo['tgl_lahir'] ? tgl_indo($bupInfo['tgl_lahir']) : '-';
            $emp['tmt_bup']       = $bupInfo['tmt_bup'];
            $emp['tmt_bup_indo']  = $bupInfo['tmt_bup_indo'];
        }
        unset($emp);

        return $this->response->setJSON([
            'success'      => true,
            'employees'    => $employees,
            'alreadyPaid'  => $alreadyPaid,
            'periodeLabel' => bulan_indo($periodeMonth) . ' ' . $periodeYear,
        ]);
    }

    public function store()
    {
        if (! $this->can('create', 'gaji-susulan')) {
            return redirect()->to('/gaji-susulan')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuat pengajuan Gaji Susulan.');
        }

        @set_time_limit(180);

        $rkaId        = (int) $this->request->getPost('rka_id');
        $paymentDate  = (string) $this->request->getPost('payment_date');
        $dasar        = trim((string) $this->request->getPost('dasar_pembayaran'));
        $periodeMonth = (int) $this->request->getPost('periode_month');
        $periodeYear  = $this->fiscalYearLocked ? $this->activeYear : (int) ($this->request->getPost('periode_year') ?: $this->activeYear);

        $payloadRaw = trim((string) $this->request->getPost('payload_json'));
        $payload    = $payloadRaw !== '' ? json_decode($payloadRaw, true) : null;
        if (is_array($payload) && isset($payload['emp_ids'])) {
            $selectedIds = (array) $payload['emp_ids'];
        } else {
            $selectedIds = (array) $this->request->getPost('emp_ids');
        }

        if (! $rkaId || $paymentDate === '' || ! $periodeMonth || empty($selectedIds)) {
            return redirect()->back()->with('error', 'Harap lengkapi RKA, periode bulan susulan, tanggal bayar, dan pilih pegawai.');
        }

        $rkaModel = new RkaModel();
        $rka      = $rkaModel->findDetail($rkaId);
        if (! $rka || ! $this->canAccessSkpd((int) $rka['skpd_id'])) {
            return redirect()->to('/gaji-susulan')->with('error', 'Akses ditolak.');
        }

        // Proteksi Ketat: Pegawai berstatus Pensiun / Tidak Aktif dilarang masuk daftar Gaji Susulan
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
            return redirect()->back()->with('error', 'Gagal memproses Gaji Susulan: Terdapat pegawai yang berstatus Pensiun / Tidak Aktif sehingga tidak dapat diikutsertakan: ' . implode(', ', $pensiunList));
        }

        // Proteksi Otomatis BUP: Blokir pegawai aktif yang sudah melewati TMT BUP pada periode gaji susulan
        $defaultBupAge  = default_usia_bup($this->sysSettings);
        $activeCheck    = $db->table('pegawai_pw')
            ->select('id, nip, nama, tgl_lahir, usia_bup')
            ->whereIn('id', $selectedIntIds)
            ->get()
            ->getResultArray();
        $bupBlockedList = [];
        foreach ($activeCheck as $ac) {
            $bupInfo = evaluate_employee_bup($ac, $periodeYear, $periodeMonth, $defaultBupAge);
            if ($bupInfo['blocked']) {
                $bupBlockedList[] = "{$ac['nama']} (NIP: {$ac['nip']} — BUP {$bupInfo['bup_age']} thn, TMT {$bupInfo['tmt_bup_indo']})";
            }
        }
        if (! empty($bupBlockedList)) {
            return redirect()->back()->with('error', 'Ditolak Otomatis (Melewati BUP): Terdapat pegawai yang sudah memasuki/melewati Batas Usia Pensiun pada periode ' . bulan_indo($periodeMonth) . ' ' . $periodeYear . ': ' . implode(', ', $bupBlockedList));
        }

        // Proteksi Anti-Ganda: Maksimal 1x penerimaan gaji per bulan (cek Gaji Bulanan & Gaji Susulan pada periode yang sama)
        $dupMessages = [];

        $dupMonthly = $db->table('tb_payment_detail d')
            ->select('d.employee_id, e.nama, e.nip')
            ->join('tb_payment p', 'p.id = d.payment_id', 'inner')
            ->join('pegawai_pw e', 'e.id = d.employee_id', 'left')
            ->whereIn('d.employee_id', $selectedIntIds)
            ->where('p.month', $periodeMonth)
            ->where('p.year', $periodeYear)
            ->get()
            ->getResultArray();

        foreach ($dupMonthly as $dm) {
            $dupMessages[(int) $dm['employee_id']] = ($dm['nama'] ?: 'ID#' . $dm['employee_id']) . ' (NIP: ' . ($dm['nip'] ?: '-') . ' — Sudah ada Gaji Bulanan)';
        }

        $dupSusulan = $db->table('tb_gaji_susulan_detail sd')
            ->select('sd.employee_id, e.nama, e.nip')
            ->join('pegawai_pw e', 'e.id = sd.employee_id', 'left')
            ->whereIn('sd.employee_id', $selectedIntIds)
            ->where('sd.periode_month', $periodeMonth)
            ->where('sd.periode_year', $periodeYear)
            ->get()
            ->getResultArray();

        foreach ($dupSusulan as $ds) {
            $eid = (int) $ds['employee_id'];
            if (! isset($dupMessages[$eid])) {
                $dupMessages[$eid] = ($ds['nama'] ?: 'ID#' . $eid) . ' (NIP: ' . ($ds['nip'] ?: '-') . ' — Sudah ada Gaji Susulan)';
            }
        }

        if (! empty($dupMessages)) {
            $periodeText = bulan_indo($periodeMonth) . ' ' . $periodeYear;
            return redirect()->back()->withInput()->with(
                'error',
                'Gagal memproses Gaji Susulan: Pegawai hanya dapat menerima penghasilan maksimal 1x pada bulan ' . $periodeText . '. Pegawai berikut sudah terdaftar: ' . implode('; ', array_values($dupMessages))
            );
        }

        $pegawaiModel = new PegawaiModel();
        $detailRows   = [];
        $grandTotal   = 0.0;

        foreach ($selectedIds as $rawId) {
            $emp = $pegawaiModel->find((int) $rawId);
            if (! $emp) {
                continue;
            }
            $gp  = (float) ($emp['gapok'] ?? 0);
            $pjk = (float) ($emp['pajak'] ?? 0);
            $iwp = (float) ($emp['iwp'] ?? 0);
            $pot = (float) ($emp['potongan'] ?? 0);
            $tot = $gp - ($pjk + $iwp + $pot);
            $grandTotal += $tot;

            $detailRows[] = [
                'employee_id'   => (int) $emp['id'],
                'periode_month' => $periodeMonth,
                'periode_year'  => $periodeYear,
                'gaji_pokok'    => $gp,
                'pajak'         => $pjk,
                'iwp'           => $iwp,
                'potongan'      => $pot,
                'total_amount'  => $tot,
                'keterangan'    => null,
            ];
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $susulanModel = new GajiSusulanModel();
        $susulanId    = (int) $susulanModel->insert([
            'rka_id'           => $rkaId,
            'year'             => $this->activeYear,
            'payment_date'     => $paymentDate,
            'dasar_pembayaran' => $dasar ?: null,
            'total_employees'  => count($detailRows),
            'total_amount'     => $grandTotal,
            'nama_penerima'    => trim((string) $this->request->getPost('nama_penerima')) ?: 'Bendahara Pengeluaran',
            'jabatan_penerima' => trim((string) $this->request->getPost('jabatan_penerima')) ?: 'Bendahara Pengeluaran',
            'notes'            => trim((string) $this->request->getPost('notes')) ?: null,
            'created_by'       => (int) $this->session->get('user_id'),
            'created_at'       => date('Y-m-d H:i:s'),
        ], true);

        foreach ($detailRows as &$dr) {
            $dr['susulan_id'] = $susulanId;
        }
        unset($dr);
        foreach (array_chunk($detailRows, 500) as $chunk) {
            $db->table('tb_gaji_susulan_detail')->insertBatch($chunk);
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->with('error', 'Gagal menyimpan transaksi Gaji Susulan ke database.');
        }

        AuditLogger::log('CREATE_SUSULAN', "Membuat Gaji Susulan #{$susulanId} ({$rka['nama_skpd']})", 'tb_gaji_susulan', $susulanId);

        return redirect()->to('/gaji-susulan/detail/' . $susulanId)->with('success', 'Pembayaran Gaji Susulan berhasil disimpan!');
    }

    public function detail(int $id)
    {
        $model  = new GajiSusulanModel();
        $header = $model->getFullHeader($id);
        if (! $header || ! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/gaji-susulan')->with('error', 'Data tidak ditemukan.');
        }

        $repModel = new ReportSettingModel();
        return $this->render('gaji_susulan/detail', [
            'title'         => 'Rincian Gaji Susulan #' . $id,
            'activeMenu'    => 'gaji-susulan',
            'header'        => $header,
            'details'       => $model->getDetails($id),
            'reportSetting' => $repModel->getBySkpd((int) $header['skpd_id']),
        ]);
    }

    public function delete(int $id)
    {
        if (! $this->can('delete', 'gaji-susulan')) {
            return redirect()->to('/gaji-susulan')->with('error', 'Akses ditolak: Anda tidak memiliki izin menghapus pengajuan Gaji Susulan.');
        }

        $model  = new GajiSusulanModel();
        $header = $model->getFullHeader($id);
        if (! $header || ! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/gaji-susulan')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();
        $db->transStart();
        $db->table('tb_gaji_susulan_detail')->where('susulan_id', $id)->delete();
        $model->delete($id);
        $db->transComplete();

        AuditLogger::log('DELETE_SUSULAN', "Menghapus Gaji Susulan #{$id} ({$header['nama_skpd']})", 'tb_gaji_susulan', $id);

        return redirect()->to('/gaji-susulan')->with('success', 'Data Gaji Susulan berhasil dihapus.');
    }

    /**
     * Cetak Daftar Pembayaran Gaji Susulan (A4 Landscape).
     */
    public function printDaftar(int $id)
    {
        $data = $this->loadAuthorizedSusulan($id);
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }
        return view('gaji_susulan/print_daftar', $data);
    }

    /**
     * Cetak Rekapitulasi Pembayaran Gaji Susulan / Kulit Gaji (A4 Landscape).
     */
    public function printRekap(int $id)
    {
        $data = $this->loadAuthorizedSusulan($id);
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }
        $data = array_merge($data, $this->buildRekapSummary($data['details']));
        return view('gaji_susulan/print_rekap', $data);
    }

    /**
     * Cetak Kuitansi Pembayaran Gaji Susulan (A4 Portrait).
     */
    public function printKwitansi(int $id)
    {
        $data = $this->loadAuthorizedSusulan($id);
        if ($data instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $data;
        }
        $data = array_merge($data, $this->buildRekapSummary($data['details']));
        return view('gaji_susulan/print_kwitansi', $data);
    }

    private function loadAuthorizedSusulan(int $id)
    {
        $model  = new GajiSusulanModel();
        $header = $model->getFullHeader($id);
        if (! $header) {
            return redirect()->to('/gaji-susulan')->with('error', 'Data Gaji Susulan tidak ditemukan.');
        }
        if (! $this->canAccessSkpd((int) $header['skpd_id'])) {
            return redirect()->to('/gaji-susulan')->with('error', 'Akses ditolak ke SKPD lain.');
        }

        $details  = $model->getDetails($id);
        $repModel = new ReportSettingModel();

        $periodes = [];
        foreach ($details as $d) {
            $key = sprintf('%04d-%02d', (int) ($d['periode_year'] ?? $header['year']), (int) ($d['periode_month'] ?? 1));
            $periodes[$key] = bulan_indo((int) ($d['periode_month'] ?? 1)) . ' ' . (int) ($d['periode_year'] ?? $header['year']);
        }
        ksort($periodes);
        $header['periode_label'] = ! empty($periodes)
            ? implode(', ', array_values($periodes))
            : ('TA ' . (int) $header['year']);

        return [
            'header'        => $header,
            'details'       => $details,
            'reportSetting' => $repModel->getBySkpd((int) $header['skpd_id']),
        ];
    }

    private function buildRekapSummary(array $details): array
    {
        $rekapGolru   = [];
        $rekapJabatan = [];
        $rekapSatker  = [];
        $totGp = 0.0; $totTj = 0.0; $totPjk = 0.0; $totIwp = 0.0; $totPot = 0.0; $totNet = 0.0;

        foreach ($details as $d) {
            $g   = trim((string) ($d['golru'] ?: '-'));
            $j   = trim((string) ($d['jabatan'] ?: 'Tenaga Administrasi / Umum'));
            $s   = trim((string) ($d['satker'] ?: ($d['upt'] ?: 'Induk SKPD')));
            $gp  = (float) ($d['gaji_pokok'] ?? 0);
            $tj  = (float) ($d['tunjangan'] ?? 0);
            $br  = $gp + $tj;
            $pjk = (float) ($d['pajak'] ?? 0);
            $iwp = (float) ($d['iwp'] ?? 0);
            $pot = (float) ($d['potongan'] ?? 0);
            $net = (float) ($d['total_amount'] ?? 0);

            $totGp  += $gp;
            $totTj  += $tj;
            $totPjk += $pjk;
            $totIwp += $iwp;
            $totPot += $pot;
            $totNet += $net;

            if (! isset($rekapGolru[$g])) {
                $rekapGolru[$g] = [
                    'golru' => $g, 'count' => 0, 'gp' => 0, 'tj' => 0,
                    'bruto' => 0, 'pajak' => 0, 'iwp' => 0, 'pot' => 0, 'net' => 0,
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

            if (! isset($rekapJabatan[$j])) {
                $rekapJabatan[$j] = [
                    'jabatan' => $j, 'count' => 0, 'gp' => 0, 'tj' => 0, 'bruto' => 0,
                    'iwp_pegawai' => 0, 'iwp_pemda' => 0, 'total_iuran' => 0, 'pajak' => 0, 'net' => 0,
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
