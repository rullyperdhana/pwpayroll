<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Models\KegiatanModel;
use App\Models\PptkModel;
use App\Models\ReportSettingModel;
use App\Models\RkaModel;
use App\Models\SkpdModel;
use App\Models\SubKegiatanModel;

class MasterController extends BaseController
{
    // ==================== MASTER SKPD ====================
    public function skpd()
    {
        if (! $this->canAccess('skpd')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Master SKPD.');
        }

        $skpdModel  = new SkpdModel();
        $search     = trim((string) $this->request->getGet('q'));
        $filterType = trim((string) ($this->request->getGet('view') ?: 'all'));
        if (! in_array($filterType, ['all', 'induk', 'with_sub'], true)) {
            $filterType = 'all';
        }

        $hierarchy = $skpdModel->getHierarchyTree($search, $filterType, $this->activeYear);

        return $this->render('master/skpd', [
            'title'        => 'Master Satuan Kerja Perangkat Daerah (SKPD)',
            'activeMenu'   => 'skpd',
            'tree'         => $hierarchy['tree'],
            'summary'      => $hierarchy['summary'],
            'indukOptions' => $hierarchy['indukOptions'],
            'search'       => $search,
            'filterType'   => $filterType,
        ]);
    }

    /**
     * Kumpulkan data laporan hierarki SKPD + Realisasi SP2D Tahun Anggaran aktif.
     */
    private function buildSkpdReportData(?string $search = null): array
    {
        $model = new SkpdModel();
        $res   = $model->getHierarchyTree($search, 'all', $this->activeYear);
        $db    = \Config\Database::connect();

        $realRows = $db->query("
            SELECT pt.skpd_id, SUM(p.total_amount) AS total_real
            FROM tb_payment p
            INNER JOIN rka_settings r ON r.id = p.rka_id
            INNER JOIN pptk_settings pt ON pt.id = r.pptk_id
            WHERE p.year = ? AND p.workflow_status IN ('sp2d', 'paid', 'disbursed')
            GROUP BY pt.skpd_id
        ", [$this->activeYear])->getResultArray();

        $realisasiMap = [];
        foreach ($realRows as $rr) {
            $realisasiMap[(int) $rr['skpd_id']] = (float) ($rr['total_real'] ?? 0);
        }

        $grandRealisasi = 0.0;
        foreach ($res['tree'] as &$group) {
            $pId          = (int) ($group['id_skpd'] ?? 0);
            $childrenReal = 0.0;
            foreach (($group['children'] ?? []) as $c) {
                $childrenReal += (float) ($realisasiMap[(int) ($c['id_skpd'] ?? 0)] ?? 0);
            }
            $group['children_realisasi'] = $childrenReal;
            $grandRealisasi += (float) ($realisasiMap[$pId] ?? 0) + $childrenReal;
        }
        unset($group);

        return [
            'tree'           => $res['tree'],
            'summary'        => $res['summary'],
            'realisasiMap'   => $realisasiMap,
            'grandRealisasi' => $grandRealisasi,
            'search'         => $search,
            'activeYear'     => $this->activeYear,
        ];
    }

    /**
     * Cetak / Export Laporan Rekapitulasi SKPD ke PDF (A4 Landscape Resmi).
     */
    public function exportSkpdPdf()
    {
        if (! $this->canAccess('skpd')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin mencetak Laporan SKPD.');
        }

        $search = trim((string) $this->request->getGet('q')) ?: null;
        $data   = $this->buildSkpdReportData($search);
        AuditLogger::log('EXPORT_SKPD_PDF', 'Mencetak / Export PDF Laporan Rekapitulasi SKPD TA ' . $this->activeYear, 'skpd');

        return view('master/skpd_print_pdf', $data);
    }

    /**
     * Export Laporan Rekapitulasi SKPD ke Excel (.xls).
     */
    public function exportSkpdExcel()
    {
        if (! $this->canAccess('skpd')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin mengunduh Laporan SKPD.');
        }

        $search = trim((string) $this->request->getGet('q')) ?: null;
        $data   = $this->buildSkpdReportData($search);
        AuditLogger::log('EXPORT_SKPD_EXCEL', 'Mengunduh Excel Laporan Rekapitulasi SKPD TA ' . $this->activeYear, 'skpd');

        $filename = 'Laporan_Rekapitulasi_SKPD_PW_' . date('Ymd_His') . '.xls';
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody(view('master/skpd_export_excel', $data));
    }

    public function saveSkpd()
    {
        $id  = (int) $this->request->getPost('id_skpd');
        $act = $id > 0 ? 'edit' : 'create';
        if (! $this->can($act, 'skpd')) {
            return redirect()->to('/skpd')->with('error', "Akses ditolak: Anda tidak memiliki izin untuk {$act} data SKPD.");
        }

        $model  = new SkpdModel();
        $kode       = trim((string) $this->request->getPost('kode_skpd'));
        $nama       = trim((string) $this->request->getPost('nama_skpd'));
        $isSkpd     = (int) ($this->request->getPost('is_skpd') ?? 1) === 1 ? 1 : 0;
        $sumberDana = trim((string) $this->request->getPost('sumber_dana'));
        if (! in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $sumberDana = 'APBD';
        }

        if ($kode === '' || $nama === '') {
            return redirect()->back()->with('error', 'Kode SKPD dan Nama SKPD wajib diisi.');
        }

        if ($isSkpd === 0 && SkpdModel::extractUnitSuffix($kode) === '0000') {
            return redirect()->back()->with('error', 'Kode Sub-Unit / UPTD / Biro tidak boleh berakhiran .0000 (gunakan .0001 dst).');
        }

        $dupBuilder = $model->where('kode_skpd', $kode);
        if ($id > 0) {
            $dupBuilder->where('id_skpd !=', $id);
        }
        if ($dupBuilder->first()) {
            return redirect()->back()->with('error', "Kode SKPD {$kode} sudah digunakan oleh unit lain.");
        }

        if ($id > 0) {
            $model->update($id, [
                'kode_skpd'   => $kode,
                'nama_skpd'   => $nama,
                'is_skpd'     => $isSkpd,
                'sumber_dana' => $sumberDana,
            ]);

            $cascadePegawai = $this->request->getPost('cascade_pegawai') === '1';
            $cascadeSubUnit = $this->request->getPost('cascade_sub_unit') === '1';
            $affectedMsg    = '';

            if ($cascadePegawai) {
                $db            = \Config\Database::connect();
                $targetSkpdIds = [$id];
                if ($cascadeSubUnit && $isSkpd === 1) {
                    $subIds        = $model->getSubtreeIds($id);
                    $targetSkpdIds = array_values(array_unique(array_merge($targetSkpdIds, $subIds)));
                    $db->table('skpd')->whereIn('id_skpd', $targetSkpdIds)->update(['sumber_dana' => $sumberDana]);
                }

                $db->table('pegawai_pw')
                    ->whereIn('idskpd', $targetSkpdIds)
                    ->update(['sumber_dana' => $sumberDana]);

                $affected    = $db->affectedRows();
                $affectedMsg = " dan {$affected} pegawai di unit terkait berhasil diubah sumber dananya menjadi {$sumberDana}";

                AuditLogger::log(
                    'CASCADE_SKPD_SUMBER_DANA',
                    "Perbarui SKPD ID {$id} ({$nama}) ke {$sumberDana} & sinkronisasi massal {$affected} pegawai",
                    'skpd',
                    $id
                );
            }

            return redirect()->to('/skpd')->with('success', "Data SKPD / Unit Kerja berhasil diperbarui{$affectedMsg}.");
        }

        $model->insert([
            'kode_skpd'   => $kode,
            'nama_skpd'   => $nama,
            'is_skpd'     => $isSkpd,
            'sumber_dana' => $sumberDana,
        ]);
        return redirect()->to('/skpd')->with('success', 'SKPD / Sub-Unit baru berhasil ditambahkan ke dalam hirarki.');
    }

    public function deleteSkpd(int $id)
    {
        if (! $this->can('delete', 'skpd')) {
            return redirect()->to('/skpd')->with('error', 'Akses ditolak: Anda tidak memiliki izin menghapus data SKPD.');
        }

        $model = new SkpdModel();
        $row   = $model->find($id);
        if (! $row) {
            return redirect()->to('/skpd')->with('error', 'Data SKPD tidak ditemukan.');
        }

        if ((int) $row['is_skpd'] === 1 || SkpdModel::extractUnitSuffix((string) $row['kode_skpd']) === '0000') {
            $subtree = $model->getSubtreeIds($id);
            if (count($subtree) > 1) {
                return redirect()->to('/skpd')->with(
                    'error',
                    'SKPD Induk tidak dapat dihapus karena masih memiliki ' . (count($subtree) - 1) . ' Sub-Unit / UPTD / Biro di bawahnya.'
                );
            }
        }

        $db     = \Config\Database::connect();
        $pegCnt = (int) $db->table('pegawai_pw')->where('idskpd', $id)->countAllResults();
        if ($pegCnt > 0) {
            return redirect()->to('/skpd')->with(
                'error',
                "Unit kerja ini tidak dapat dihapus karena masih terhubung dengan {$pegCnt} pegawai PPPK-PW."
            );
        }

        $model->delete($id);
        return redirect()->to('/skpd')->with('success', 'Data SKPD / Sub-Unit berhasil dihapus.');
    }

    /**
     * Pindahkan pegawai dari SKPD Induk ke Sub-Unit agar Sub-Unit mengelola penggajian secara mandiri (1-klik).
     */
    public function makeSubUnitMandiri(int $subSkpdId)
    {
        if (! ($this->isSuper || (($this->currentUser['role'] ?? '') === 'admin'))) {
            return redirect()->to('/skpd')->with('error', 'Akses ditolak: Hanya Admin / Superadmin yang dapat memindahkan pegawai ke Sub-Unit mandiri.');
        }

        $skpdModel = new SkpdModel();
        $sub       = $skpdModel->find($subSkpdId);
        if (! $sub) {
            return redirect()->to('/skpd')->with('error', 'Sub-Unit tidak ditemukan.');
        }

        $suffix = SkpdModel::extractUnitSuffix((string) ($sub['kode_skpd'] ?? ''));
        if ($suffix === '0000') {
            return redirect()->to('/skpd')->with('error', 'Unit ini sudah merupakan SKPD Induk.');
        }

        $prefix     = SkpdModel::extractParentPrefix((string) $sub['kode_skpd']);
        $parentRows = $skpdModel->like('kode_skpd', $prefix . '.', 'after')->findAll();
        $parent     = null;
        foreach ($parentRows as $pr) {
            if (SkpdModel::extractUnitSuffix((string) $pr['kode_skpd']) === '0000') {
                $parent = $pr;
                break;
            }
        }

        if (! $parent) {
            return redirect()->to('/skpd')->with('error', 'SKPD Induk untuk Sub-Unit ini tidak ditemukan.');
        }

        $parentId  = (int) $parent['id_skpd'];
        $selectedIds = $this->request->getPost('pegawai_ids');
        $matchedIds  = [];

        if (is_array($selectedIds) && ! empty($selectedIds)) {
            $cleanIds = array_values(array_filter(array_map('intval', $selectedIds), static fn ($v) => $v > 0));
            if (! empty($cleanIds)) {
                $dbRows = \Config\Database::connect()->table('pegawai_pw')
                    ->select('id')
                    ->where('idskpd', $parentId)
                    ->whereIn('id', $cleanIds)
                    ->get()
                    ->getResultArray();
                $matchedIds = array_map(static fn ($r) => (int) $r['id'], $dbRows);
            }
        } else {
            $targetKey = SkpdModel::normalizeUptKey((string) $sub['nama_skpd']);
            if ($targetKey !== '') {
                $rows = \Config\Database::connect()->table('pegawai_pw')
                    ->select('id, nip, nama, upt, sumber_dana')
                    ->where('idskpd', $parentId)
                    ->where('upt IS NOT NULL', null, false)
                    ->where("TRIM(upt) != ''", null, false)
                    ->get()
                    ->getResultArray();

                foreach ($rows as $r) {
                    if (SkpdModel::normalizeUptKey((string) ($r['upt'] ?? '')) === $targetKey) {
                        $matchedIds[] = (int) $r['id'];
                    }
                }
            }
        }

        if (empty($matchedIds)) {
            return redirect()->to('/skpd')->with('error', 'Tidak ada pegawai yang dipilih atau cocok otomatis pada SKPD Induk. Silakan pilih pegawai dari daftar Induk.');
        }

        $db            = \Config\Database::connect();
        $subSumberDana = (($sub['sumber_dana'] ?? 'APBD') === 'BLUD') ? 'BLUD' : 'APBD';
        $db->transStart();
        $db->table('pegawai_pw')
            ->whereIn('id', $matchedIds)
            ->update([
                'idskpd'      => $subSkpdId,
                'skpd'        => $sub['nama_skpd'],
                'sumber_dana' => $subSumberDana,
                'updated_at'  => date('Y-m-d H:i:s'),
            ]);
        $db->transComplete();

        $countMoved = count($matchedIds);
        AuditLogger::log(
            'SKPD_JADIKAN_MANDIRI',
            "Memindahkan {$countMoved} pegawai dari {$parent['nama_skpd']} ke Sub-Unit {$sub['nama_skpd']} untuk penggajian mandiri",
            'skpd',
            $subSkpdId
        );

        return redirect()->to('/skpd')->with(
            'success',
            "Berhasil memindahkan <strong>{$countMoved} pegawai</strong> dari <strong>{$parent['nama_skpd']}</strong> ke <strong>{$sub['nama_skpd']}</strong>. Sub-Unit ini kini siap mengelola penggajian mandiri (pastikan PPTK, RKA, &amp; Operator Sub-Unit telah disiapkan)."
        );
    }

    /**
     * JSON daftar pegawai pada SKPD Induk untuk modal pilih pegawai Sub-Unit Mandiri.
     */
    public function parentEmployeesJson(int $parentSkpdId)
    {
        if (! ($this->isSuper || (($this->currentUser['role'] ?? '') === 'admin'))) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Akses ditolak.']);
        }

        $rows = \Config\Database::connect()->table('pegawai_pw')
            ->select('id, nip, nama, jabatan, upt, satker')
            ->where('idskpd', $parentSkpdId)
            ->orderBy('upt', 'ASC')
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON(['success' => true, 'employees' => $rows]);
    }

    /**
     * Kebalikan dari Jadikan Mandiri: Pusatkan seluruh pegawai Sub-Unit kembali ke SKPD Induk (1-klik).
     */
    public function centralizeSubUnitToParent(int $subSkpdId)
    {
        if (! ($this->isSuper || (($this->currentUser['role'] ?? '') === 'admin'))) {
            return redirect()->to('/skpd')->with('error', 'Akses ditolak: Hanya Admin / Superadmin yang dapat memusatkan pegawai Sub-Unit ke SKPD Induk.');
        }

        $skpdModel = new SkpdModel();
        $sub       = $skpdModel->find($subSkpdId);
        if (! $sub) {
            return redirect()->to('/skpd')->with('error', 'Sub-Unit tidak ditemukan.');
        }

        if (SkpdModel::extractUnitSuffix((string) ($sub['kode_skpd'] ?? '')) === '0000') {
            return redirect()->to('/skpd')->with('error', 'Unit ini sudah merupakan SKPD Induk.');
        }

        $prefix     = SkpdModel::extractParentPrefix((string) $sub['kode_skpd']);
        $parentRows = $skpdModel->like('kode_skpd', $prefix . '.', 'after')->findAll();
        $parent     = null;
        foreach ($parentRows as $pr) {
            if (SkpdModel::extractUnitSuffix((string) $pr['kode_skpd']) === '0000') {
                $parent = $pr;
                break;
            }
        }

        if (! $parent) {
            return redirect()->to('/skpd')->with('error', 'SKPD Induk untuk Sub-Unit ini tidak ditemukan.');
        }

        $parentId = (int) $parent['id_skpd'];
        $db       = \Config\Database::connect();
        $emps     = $db->table('pegawai_pw')
            ->select('id, upt')
            ->where('idskpd', $subSkpdId)
            ->get()
            ->getResultArray();

        if (empty($emps)) {
            return redirect()->to('/skpd')->with('error', 'Tidak ada pegawai langsung pada Sub-Unit ini untuk dipindahkan ke Induk.');
        }

        $now = date('Y-m-d H:i:s');
        $db->transStart();
        foreach ($emps as $e) {
            $uptVal = trim((string) ($e['upt'] ?? ''));
            $db->table('pegawai_pw')->where('id', (int) $e['id'])->update([
                'idskpd'     => $parentId,
                'skpd'       => $parent['nama_skpd'],
                'upt'        => $uptVal !== '' ? $uptVal : $sub['nama_skpd'],
                'updated_at' => $now,
            ]);
        }
        $db->transComplete();

        $cnt = count($emps);
        AuditLogger::log(
            'SKPD_PUSATKAN_INDUK',
            "Memusatkan {$cnt} pegawai dari Sub-Unit {$sub['nama_skpd']} ke SKPD Induk {$parent['nama_skpd']}",
            'skpd',
            $subSkpdId
        );

        return redirect()->to('/skpd')->with(
            'success',
            "Berhasil memusatkan <strong>{$cnt} pegawai</strong> dari <strong>{$sub['nama_skpd']}</strong> ke SKPD Induk <strong>{$parent['nama_skpd']}</strong>."
        );
    }

    // ==================== MASTER KEGIATAN & SUB-KEGIATAN ====================
    public function kegiatan()
    {
        if (! $this->canAccess('kegiatan')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Kegiatan APBD.');
        }

        $giatModel = new KegiatanModel();
        $subModel  = new SubKegiatanModel();
        $search    = trim((string) $this->request->getGet('q'));

        return $this->render('master/kegiatan', [
            'title'      => 'Master Kegiatan & Sub-Kegiatan APBD',
            'activeMenu' => 'kegiatan',
            'giatList'   => $giatModel->orderBy('kode_giat', 'ASC')->findAll(),
            'subList'    => $subModel->getWithKegiatan($search, 150),
            'search'     => $search,
        ]);
    }

    public function subByGiat(int $idGiat)
    {
        $subModel = new SubKegiatanModel();
        $rows = $subModel->where('id_giat', $idGiat)->orderBy('kode_sub_giat', 'ASC')->findAll();
        return $this->response->setJSON(['success' => true, 'data' => $rows]);
    }

    // ==================== MASTER PPTK ====================
    public function pptk()
    {
        if (! $this->canAccess('pptk')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Pejabat PPTK.');
        }

        $pptkModel = new PptkModel();
        $search    = trim((string) $this->request->getGet('q'));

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

        return $this->render('master/pptk', [
            'title'      => 'Master Pejabat PPTK',
            'activeMenu' => 'pptk',
            'list'       => $pptkModel->getByYearAndSkpd($this->activeYear, $skpdId, $search, $skpdIds),
            'search'     => $search,
            'filterSkpd' => $skpdId,
            'skpdList'   => $this->getScopedSkpdDropdown(),
        ]);
    }

    public function savePptk()
    {
        $id  = (int) $this->request->getPost('id');
        $act = $id > 0 ? 'edit' : 'create';
        if (! $this->can($act, 'pptk')) {
            return redirect()->to('/pptk')->with('error', "Akses ditolak: Anda tidak memiliki izin untuk {$act} data PPTK.");
        }

        $model   = new PptkModel();
        $nip     = trim((string) $this->request->getPost('nip_pptk'));
        $nama    = trim((string) $this->request->getPost('nama_pptk'));
        $pangkat = trim((string) $this->request->getPost('pangkat_pptk'));
        $skpdId  = ($this->isSuper || $this->isKoordinator)
            ? (int) $this->request->getPost('skpd_id')
            : (int) $this->userSkpdId;

        if ($nip === '' || $nama === '' || ! $skpdId || ! $this->canAccessSkpd($skpdId)) {
            return redirect()->back()->with('error', 'NIP, Nama PPTK, dan SKPD wajib diisi sesuai kewenangan.');
        }

        if ($id > 0) {
            $existing = $model->find($id);
            if (! $existing || ! $this->canAccessSkpd((int) $existing['skpd_id'])) {
                return redirect()->to('/pptk')->with('error', 'Akses ditolak.');
            }
            $model->update($id, [
                'nip_pptk'     => $nip,
                'nama_pptk'    => $nama,
                'pangkat_pptk' => $pangkat,
                'skpd_id'      => $skpdId,
            ]);
            return redirect()->to('/pptk')->with('success', 'Data PPTK berhasil diperbarui.');
        }

        $model->insert([
            'tahun'        => $this->activeYear,
            'nip_pptk'     => $nip,
            'nama_pptk'    => $nama,
            'pangkat_pptk' => $pangkat,
            'skpd_id'      => $skpdId,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);
        return redirect()->to('/pptk')->with('success', 'Data PPTK berhasil ditambahkan.');
    }

    public function deletePptk(int $id)
    {
        if (! $this->can('delete', 'pptk')) {
            return redirect()->to('/pptk')->with('error', 'Akses ditolak: Anda tidak memiliki izin menghapus data PPTK.');
        }

        $model = new PptkModel();
        $row   = $model->find($id);
        if (! $row || ! $this->canAccessSkpd((int) $row['skpd_id'])) {
            return redirect()->to('/pptk')->with('error', 'Akses ditolak.');
        }
        $model->delete($id);
        return redirect()->to('/pptk')->with('success', 'Data PPTK berhasil dihapus.');
    }

    // ==================== MASTER RKA ====================
    public function rka()
    {
        if (! $this->canAccess('rka')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka RKA Sub-Kegiatan.');
        }

        $rkaModel  = new RkaModel();
        $pptkModel = new PptkModel();
        $giatModel = new KegiatanModel();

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

        return $this->render('master/rka', [
            'title'            => 'Master RKA / Sub-Kegiatan Anggaran',
            'activeMenu'       => 'rka',
            'list'             => $rkaModel->getWithDetails($this->activeYear, $skpdId, $search, $skpdIds, $sumberDana ?: null),
            'pptkList'         => $pptkModel->getByYearAndSkpd(
                $this->activeYear,
                ($this->isSuper || $this->isKoordinator) ? null : $this->userSkpdId,
                null,
                $this->isKoordinator ? $this->allowedSkpdIds : null
            ),
            'giatList'         => $giatModel->orderBy('kode_giat', 'ASC')->findAll(),
            'skpdList'         => $this->getScopedSkpdDropdown(),
            'search'           => $search,
            'filterSkpd'       => $skpdId,
            'filterSumberDana' => $sumberDana,
        ]);
    }

    public function saveRka()
    {
        $id  = (int) $this->request->getPost('id');
        $act = $id > 0 ? 'edit' : 'create';
        if (! $this->can($act, 'rka')) {
            return redirect()->to('/rka')->with('error', "Akses ditolak: Anda tidak memiliki izin untuk {$act} pagu RKA.");
        }

        $rkaModel    = new RkaModel();
        $pptkId      = (int) $this->request->getPost('pptk_id');
        $kodeGiat    = trim((string) $this->request->getPost('kode_giat'));
        $namaGiat    = trim((string) $this->request->getPost('nama_giat'));
        $kodeSubGiat = trim((string) $this->request->getPost('kode_sub_giat'));
        $namaSubGiat = trim((string) $this->request->getPost('nama_sub_giat'));
        $pagu        = (float) ($this->request->getPost('pagu_anggaran') ?: 0);

        if (! $pptkId || $kodeSubGiat === '' || $namaSubGiat === '') {
            return redirect()->back()->with('error', 'Pejabat PPTK dan Sub-Kegiatan wajib diisi.');
        }

        $pptk = (new PptkModel())->find($pptkId);
        if (! $pptk || ! $this->canAccessSkpd((int) $pptk['skpd_id'])) {
            return redirect()->to('/rka')->with('error', 'PPTK tidak valid atau akses ditolak.');
        }

        $payload = [
            'pptk_id'       => $pptkId,
            'kode_giat'     => $kodeGiat,
            'nama_giat'     => $namaGiat,
            'kode_sub_giat' => $kodeSubGiat,
            'nama_sub_giat' => $namaSubGiat,
            'pagu_anggaran' => $pagu,
            'tahun'         => (string) $this->activeYear,
        ];

        if ($id > 0) {
            $rkaModel->update($id, $payload);
            return redirect()->to('/rka')->with('success', 'Data RKA berhasil diperbarui.');
        }

        $payload['created_at'] = date('Y-m-d H:i:s');
        $rkaModel->insert($payload);
        return redirect()->to('/rka')->with('success', 'Sub-Kegiatan RKA baru berhasil ditambahkan.');
    }

    public function deleteRka(int $id)
    {
        if (! $this->can('delete', 'rka')) {
            return redirect()->to('/rka')->with('error', 'Akses ditolak: Anda tidak memiliki izin menghapus pagu RKA.');
        }

        $rkaModel = new RkaModel();
        $rka      = $rkaModel->findDetail($id);
        if (! $rka || ! $this->canAccessSkpd((int) $rka['skpd_id'])) {
            return redirect()->to('/rka')->with('error', 'Akses ditolak.');
        }
        $rkaModel->delete($id);
        return redirect()->to('/rka')->with('success', 'Data RKA berhasil dihapus.');
    }

    // ==================== PENGATURAN CETAK LAPORAN (REPORT SETTINGS) ====================
    public function reportSettings()
    {
        if (! $this->canAccess('report-settings')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Kop & Penandatangan.');
        }

        $repModel = new ReportSettingModel();

        if ($this->isSuper) {
            $selectedSkpdId = (int) ($this->request->getGet('skpd_id') ?: ($this->userSkpdId ?: 97));
        } elseif ($this->isKoordinator) {
            $reqSkpd        = (int) ($this->request->getGet('skpd_id') ?: 0);
            $selectedSkpdId = ($reqSkpd && $this->canAccessSkpd($reqSkpd)) ? $reqSkpd : (int) $this->userSkpdId;
        } else {
            $selectedSkpdId = (int) $this->userSkpdId;
        }

        return $this->render('master/report_settings', [
            'title'          => 'Pengaturan Kop Surat & Penandatangan',
            'activeMenu'     => 'reports',
            'selectedSkpdId' => $selectedSkpdId,
            'setting'        => $repModel->getBySkpd($selectedSkpdId),
            'skpdList'       => $this->getScopedSkpdDropdown(),
        ]);
    }

    public function saveReportSettings()
    {
        if (! $this->can('edit', 'report-settings')) {
            return redirect()->to('/report-settings')->with('error', 'Akses ditolak: Anda tidak memiliki izin mengubah Kop & Penandatangan.');
        }

        $skpdId = ($this->isSuper || $this->isKoordinator)
            ? (int) $this->request->getPost('skpdid')
            : (int) $this->userSkpdId;

        if (! $skpdId || ! $this->canAccessSkpd($skpdId)) {
            return redirect()->back()->with('error', 'SKPD tidak valid atau di luar kewenangan.');
        }

        $stripPipe = static fn (string $s): string => trim(str_replace('|', ' ', $s));
        $kop1 = $stripPipe((string) $this->request->getPost('kop_line1'));
        $kop2 = $stripPipe((string) $this->request->getPost('kop_line2'));
        $kop3 = $stripPipe((string) $this->request->getPost('kop_line3'));
        $kop4 = $stripPipe((string) $this->request->getPost('kop_line4'));
        $kop5 = $stripPipe((string) $this->request->getPost('kop_line5'));

        $payload = [
            'skpdid'            => $skpdId,
            'kop_surat'         => $kop1 . '|' . $kop2 . '|' . $kop3 . '|' . $kop4 . '|' . $kop5,
            'nama_kepala'       => trim((string) $this->request->getPost('nama_kepala')),
            'nip_kepala'        => trim((string) $this->request->getPost('nip_kepala')),
            'pangkat_kepala'    => trim((string) $this->request->getPost('pangkat_kepala')),
            'jabatan_kepala'    => trim((string) $this->request->getPost('jabatan_kepala')),
            'nama_bendahara'    => trim((string) $this->request->getPost('nama_bendahara')),
            'nip_bendahara'     => trim((string) $this->request->getPost('nip_bendahara')),
            'pangkat_bendahara' => trim((string) $this->request->getPost('pangkat_bendahara')),
            'jabatan_bendahara' => trim((string) $this->request->getPost('jabatan_bendahara')),
        ];

        $repModel = new ReportSettingModel();
        $existing = $repModel->where('skpdid', $skpdId)->first();

        // Cek unggahan logo kop surat SKPD
        $logoFile = $this->request->getFile('logo_kop');
        if ($logoFile && $logoFile->isValid() && ! $logoFile->hasMoved()) {
            $allowedMimes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
            $ext          = strtolower((string) ($logoFile->getExtension() ?: $logoFile->getClientExtension()));
            if (! in_array($logoFile->getMimeType(), $allowedMimes, true) || ! in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                return redirect()->back()->withInput()->with('error', 'Format logo SKPD tidak didukung demi keamanan. Harap unggah PNG, JPG, atau WebP.');
            }
            if ($logoFile->getSizeByUnit('mb') > 5) {
                return redirect()->back()->withInput()->with('error', 'Ukuran berkas logo SKPD melebihi 5 MB.');
            }
            $uploadDir = FCPATH . 'uploads/logo/';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = 'logo_skpd_' . $skpdId . '_' . time() . '.' . $ext;
            $logoFile->move($uploadDir, $filename);
            $payload['logo_kop'] = 'uploads/logo/' . $filename;
        } elseif ($this->request->getPost('remove_logo_kop') === '1') {
            $payload['logo_kop'] = null;
        }

        if ($existing) {
            $repModel->update($existing['id'], $payload);
        } else {
            $repModel->insert($payload);
        }

        return redirect()->to('/report-settings?skpd_id=' . $skpdId)->with('success', 'Pengaturan Kop Surat dan Penandatangan berhasil disimpan.');
    }
}

