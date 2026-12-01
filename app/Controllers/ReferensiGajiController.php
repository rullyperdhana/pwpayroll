<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\TaxCalculator;
use App\Models\ReferensiGajiModel;
use App\Models\SystemSettingModel;

class ReferensiGajiController extends BaseController
{
    private function guardAdminOnly(): bool
    {
        return $this->isSuper || (($this->currentUser['role'] ?? '') === 'admin');
    }

    public function index()
    {
        if (! $this->guardAdminOnly()) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Referensi Standar Gaji hanya dapat dikelola oleh Admin BPKAD / Superadmin agar seluruh nominal terkontrol terpusat.');
        }

        $model    = new ReferensiGajiModel();
        $list     = $model->getAllWithUsageCount();
        $sysModel = new SystemSettingModel();
        $db       = \Config\Database::connect();

        // Daftar jabatan aktif di database untuk dropdown
        $jabRows = $db->query("SELECT DISTINCT TRIM(jabatan) AS val FROM pegawai_pw WHERE jabatan IS NOT NULL AND TRIM(jabatan) != '' ORDER BY val ASC")->getResultArray();
        $jabList = array_values(array_filter(array_map(static fn ($r) => trim((string) $r['val']), $jabRows)));

        $stats = [
            'total_ref'     => count($list),
            'active_ref'    => count(array_filter($list, static fn ($r) => (int) ($r['is_active'] ?? 0) === 1)),
            'total_standar' => (int) $db->table('pegawai_pw')->where('status_aktif', 'Aktif')->where('metode_gaji', 'standar')->countAllResults(),
            'total_custom'  => (int) $db->table('pegawai_pw')->where('status_aktif', 'Aktif')->where('metode_gaji', 'sk_individu')->countAllResults(),
        ];

        return $this->render('referensi_gaji/index', [
            'title'                => 'Referensi Standar Gaji PPPK-PW (Admin BPKAD)',
            'activeMenu'           => 'referensi-gaji',
            'list'                 => $list,
            'stats'                => $stats,
            'golruOptions'         => TaxCalculator::GOLRU_OPTIONS,
            'jabatanList'          => $jabList,
            'allowSkIndividuOp'    => $sysModel->getVal('allow_sk_individu_operator', '1'),
        ]);
    }

    public function generateFromExisting()
    {
        if (! $this->guardAdminOnly()) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $model = new ReferensiGajiModel();
        $model->ensureSchema();
        $res = $model->seedFromExistingPegawai();

        AuditLogger::log('REFERENSI_GAJI', 'GENERATE_EXISTING', 'Generate referensi standar gaji dari data pegawai eksisting: ' . $res['created'] . ' item baru, ' . $res['linked'] . ' pegawai terhubung');

        return redirect()->to('/referensi-gaji')->with(
            'success',
            'Berhasil memuat dari daftar gaji eksisting: ' . $res['created'] . ' item referensi baru dibuat dan ' . $res['linked'] . ' pegawai dihubungkan.'
        );
    }

    public function save()
    {
        if (! $this->guardAdminOnly()) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $model = new ReferensiGajiModel();
        $model->ensureSchema();

        $id          = (int) $this->request->getPost('id');
        $kode        = strtoupper(trim((string) $this->request->getPost('kode_referensi')));
        $nama        = trim((string) $this->request->getPost('nama_referensi'));
        $golru       = strtoupper(trim((string) $this->request->getPost('golru'))) ?: null;
        $jabatan     = trim((string) $this->request->getPost('jabatan')) ?: null;
        $sumberDana  = strtoupper(trim((string) $this->request->getPost('sumber_dana')));
        if (! in_array($sumberDana, ['SEMUA', 'APBD', 'BLUD'], true)) {
            $sumberDana = 'SEMUA';
        }

        $gapok     = (float) ($this->request->getPost('gapok_referensi') ?: 0);
        $tunjangan = (float) ($this->request->getPost('tunjangan_referensi') ?: 0);
        $bMinRaw   = $this->request->getPost('batas_min');
        $bMaxRaw   = $this->request->getPost('batas_maks');
        $batasMin  = ($bMinRaw !== null && $bMinRaw !== '') ? (float) $bMinRaw : null;
        $batasMaks = ($bMaxRaw !== null && $bMaxRaw !== '') ? (float) $bMaxRaw : null;
        $dasar     = trim((string) $this->request->getPost('dasar_hukum')) ?: null;
        $isActive  = $this->request->getPost('is_active') === '0' ? 0 : 1;

        if ($kode === '' || $nama === '' || $gapok <= 0) {
            return redirect()->back()->withInput()->with('error', 'Kode Referensi, Nama Standar, dan Nominal Gaji Pokok wajib diisi (> 0).');
        }
        if ($batasMin !== null && $batasMaks !== null && $batasMin > $batasMaks) {
            return redirect()->back()->withInput()->with('error', 'Batas Minimal tidak boleh lebih besar dari Batas Maksimal.');
        }

        $payload = [
            'kode_referensi'      => $kode,
            'nama_referensi'      => $nama,
            'golru'               => $golru,
            'jabatan'             => $jabatan,
            'sumber_dana'         => $sumberDana,
            'gapok_referensi'     => $gapok,
            'tunjangan_referensi' => $tunjangan,
            'batas_min'           => $batasMin,
            'batas_maks'          => $batasMaks,
            'dasar_hukum'         => $dasar,
            'is_active'           => $isActive,
            'updated_at'          => date('Y-m-d H:i:s'),
        ];

        if ($id > 0) {
            $model->update($id, $payload);
            AuditLogger::log('UPDATE_REF_GAJI', "Memperbarui Referensi Gaji {$kode} ({$nama}) sebesar " . rupiah($gapok), 'ref_standar_gaji', $id);
            return redirect()->to('/referensi-gaji')->with('success', "Referensi Standar Gaji <strong>{$nama}</strong> berhasil diperbarui.");
        }

        $payload['created_by'] = (int) ($this->session->get('user_id') ?? 0);
        $payload['created_at'] = date('Y-m-d H:i:s');
        $newId = (int) $model->insert($payload, true);

        AuditLogger::log('CREATE_REF_GAJI', "Menambahkan Referensi Gaji {$kode} ({$nama}) sebesar " . rupiah($gapok), 'ref_standar_gaji', $newId);
        return redirect()->to('/referensi-gaji')->with('success', "Referensi Standar Gaji <strong>{$nama}</strong> berhasil ditambahkan.");
    }

    public function delete(int $id)
    {
        if (! $this->guardAdminOnly()) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $model = new ReferensiGajiModel();
        $row   = $model->find($id);
        if (! $row) {
            return redirect()->to('/referensi-gaji')->with('error', 'Data referensi tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $db->table('pegawai_pw')->where('ref_gaji_id', $id)->update(['ref_gaji_id' => null]);
        $model->delete($id);

        AuditLogger::log('DELETE_REF_GAJI', "Menghapus Referensi Gaji {$row['kode_referensi']} ({$row['nama_referensi']})", 'ref_standar_gaji', $id);
        return redirect()->to('/referensi-gaji')->with('success', 'Referensi Standar Gaji berhasil dihapus.');
    }

    /**
     * Simpan kebijakan apakah Operator SKPD diizinkan mengisi nominal SK Kontrak Individu.
     */
    public function savePolicy()
    {
        if (! $this->guardAdminOnly()) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $val = $this->request->getPost('allow_sk_individu_operator') === '0' ? '0' : '1';
        $sysModel = new SystemSettingModel();
        $sysModel->setVal('allow_sk_individu_operator', $val);

        AuditLogger::log('UPDATE_REF_GAJI_POLICY', 'Mengubah kebijakan input SK Kontrak Individu oleh Operator menjadi: ' . ($val === '1' ? 'Diizinkan (Wajib No. SK & Validasi Plafon)' : 'Terkunci (Khusus Admin)'), 'system_settings');

        return redirect()->to('/referensi-gaji')->with('success', 'Kebijakan kontrol nominal gaji Operator SKPD berhasil diperbarui.');
    }

    /**
     * Terapkan nominal Referensi Standar Gaji ke seluruh pegawai yang terhubung (melindungi pegawai dengan metode sk_individu).
     */
    public function syncEmployees(int $id)
    {
        if (! $this->guardAdminOnly()) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $model = new ReferensiGajiModel();
        $ref   = $model->find($id);
        if (! $ref) {
            return redirect()->to('/referensi-gaji')->with('error', 'Referensi gaji tidak ditemukan.');
        }

        $db      = \Config\Database::connect();
        $builder = $db->table('pegawai_pw')
            ->where('status_aktif', 'Aktif')
            ->where('metode_gaji !=', 'sk_individu');

        // Cocokkan berdasarkan ref_gaji_id atau kombinasi golongan/jabatan/sumber_dana
        $builder->groupStart()
            ->where('ref_gaji_id', $id);
        if (! empty($ref['golru']) || ! empty($ref['jabatan'])) {
            $builder->orGroupStart();
            if (! empty($ref['golru'])) {
                $builder->where('golru', $ref['golru']);
            }
            if (! empty($ref['jabatan'])) {
                $builder->where('jabatan', $ref['jabatan']);
            }
            if (($ref['sumber_dana'] ?? 'SEMUA') !== 'SEMUA') {
                $builder->where('sumber_dana', $ref['sumber_dana']);
            }
            $builder->groupEnd();
        }
        $builder->groupEnd();

        $rows    = $builder->get()->getResultArray();
        $updated = 0;

        $gapok = (float) $ref['gapok_referensi'];
        $tunj  = (float) $ref['tunjangan_referensi'];

        $db->transStart();
        $uid   = (int) ($this->session->get('user_id') ?? 0);
        $uname = (string) ($this->currentUser['nama_lengkap'] ?? ($this->currentUser['username'] ?? 'Admin'));
        foreach ($rows as $r) {
            $calc = TaxCalculator::calculateComponents(
                $gapok,
                $tunj,
                (string) ($r['status_ptkp'] ?: 'TK/0'),
                (float) ($r['potongan'] ?? 0)
            );
            $tmtSync = trim((string) $this->request->getPost('tmt_gaji')) ?: date('Y-m-01');
            $newVals = [
                'ref_gaji_id' => $id,
                'metode_gaji' => 'standar',
                'tmt_gaji'    => $tmtSync,
                'gapok'       => $gapok,
                'tunjangan'   => $tunj,
                'pajak'       => $calc['pajak'],
                'iwp'         => $calc['iwp'],
                'updated_at'  => date('Y-m-d H:i:s'),
            ];
            $db->table('pegawai_pw')->where('id', (int) $r['id'])->update($newVals);
            $model->logGajiChange($r, array_merge($r, $newVals), [
                'pegawai_id'       => (int) $r['id'],
                'sumber_aksi'      => 'SYNC_REFERENSI',
                'alasan_perubahan' => 'Sinkronisasi massal Referensi ' . $ref['kode_referensi'] . ' (' . $ref['nama_referensi'] . ')',
                'changed_by'       => $uid,
                'changed_by_name'  => $uname,
            ]);
            $updated++;
        }
        $db->transComplete();

        AuditLogger::log('SYNC_REF_GAJI', "Sinkronisasi Referensi {$ref['kode_referensi']} ke {$updated} pegawai aktif (melindungi SK Kontrak Individu)", 'ref_standar_gaji', $id);

        return redirect()->to('/referensi-gaji')->with(
            'success',
            "Sinkronisasi selesai! <strong>{$updated} pegawai aktif</strong> diperbarui mengikuti <strong>{$ref['nama_referensi']}</strong> (pegawai berstatus SK Kontrak Individu tetap terlindungi)."
        );
    }
}
