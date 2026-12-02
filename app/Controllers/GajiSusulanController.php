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

        $paymentModel = new PaymentModel();
        $alreadyPaid  = $paymentModel->getAlreadyPaidMap($skpdId, $periodeMonth, $periodeYear);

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

        $rkaId        = (int) $this->request->getPost('rka_id');
        $paymentDate  = (string) $this->request->getPost('payment_date');
        $dasar        = trim((string) $this->request->getPost('dasar_pembayaran'));
        $periodeMonth = (int) $this->request->getPost('periode_month');
        $periodeYear  = (int) ($this->request->getPost('periode_year') ?: $this->activeYear);
        $selectedIds  = (array) $this->request->getPost('emp_ids');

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
            return redirect()->back()->withInput()->with('error', 'Gagal memproses Gaji Susulan: Terdapat pegawai yang berstatus Pensiun / Tidak Aktif sehingga tidak dapat diikutsertakan: ' . implode(', ', $pensiunList));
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

        $detailModel = new GajiSusulanDetailModel();
        foreach ($detailRows as $dr) {
            $dr['susulan_id'] = $susulanId;
            $detailModel->insert($dr);
        }

        $db->transComplete();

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
}
