<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\PegawaiExcelImporter;
use App\Libraries\TaxCalculator;
use App\Models\MutasiModel;
use App\Models\NipChangeLogModel;
use App\Models\PegawaiModel;
use App\Models\ReportSettingModel;
use App\Models\SkpdModel;
use ZipArchive;

class PegawaiController extends BaseController
{
    public function index()
    {
        if (! $this->canAccess('pegawai')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Data Pegawai.');
        }

        $pegawaiModel = new PegawaiModel();
        $skpdModel    = new SkpdModel();

        $search      = trim((string) $this->request->getGet('q'));
        $scope       = trim((string) $this->request->getGet('scope'));
        $statusAktif = trim((string) $this->request->getGet('status_aktif')) ?: null;
        $sumberDana  = trim((string) $this->request->getGet('sumber_dana')) ?: null;
        $statusNik   = trim((string) $this->request->getGet('status_nik')) ?: null;
        if (! in_array($statusNik, ['kosong', 'ada'], true)) {
            $statusNik = null;
        }

        if ($this->isSuper) {
            $skpdId  = ($this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== '')
                ? (int) $this->request->getGet('skpd_id')
                : null;
            $skpdIds = ($skpdId && $scope === 'tree') ? $skpdModel->getSubtreeIds($skpdId) : null;
        } elseif ($this->isKoordinator) {
            $reqSkpd = ($this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== '')
                ? (int) $this->request->getGet('skpd_id')
                : null;
            if ($reqSkpd && $this->canAccessSkpd($reqSkpd)) {
                $skpdId  = $reqSkpd;
                $skpdIds = ($scope === 'tree') ? $skpdModel->getSubtreeIds($reqSkpd) : null;
            } else {
                $skpdId  = null;
                $skpdIds = $this->allowedSkpdIds;
            }
        } else {
            $skpdId  = $this->userSkpdId;
            $skpdIds = null;
        }

        $perPage = (int) ($this->request->getGet('per_page') ?: 25);
        if (! in_array($perPage, [15, 25, 50, 100], true)) {
            $perPage = 25;
        }

        $this->syncPegawaiStandards();

        $pegawaiList = $pegawaiModel->getFiltered($skpdId, $search, $perPage, $skpdIds, $statusAktif, $sumberDana, $statusNik);
        $nikStats    = $pegawaiModel->getNikStats($skpdId, $skpdIds, $statusAktif, $sumberDana);

        return $this->render('pegawai/index', [
            'title'            => 'Data Pegawai PPPK-PW',
            'activeMenu'       => 'pegawai',
            'pegawaiList'      => $pegawaiList,
            'pager'            => $pegawaiModel->pager,
            'totalPegawai'     => $pegawaiModel->pager->getTotal('default'),
            'search'           => $search,
            'filterSkpd'       => $skpdId,
            'filterScope'      => $scope,
            'filterStatus'     => $statusAktif,
            'filterSumberDana' => $sumberDana,
            'filterStatusNik'  => $statusNik,
            'nikStats'         => $nikStats,
            'perPage'          => $perPage,
            'skpdList'         => $this->getScopedSkpdDropdown(),
            'allSkpdList'      => $skpdModel->getOrderedForDropdown(),
        ]);
    }

    public function form(?int $id = null)
    {
        $act = $id ? 'edit' : 'create';
        if (! $this->can($act, 'pegawai')) {
            return redirect()->to('/pegawai')->with('error', "Akses ditolak: Anda tidak memiliki izin untuk {$act} data pegawai.");
        }

        $this->syncPegawaiStandards();

        $pegawaiModel = new PegawaiModel();

        $pegawai = null;
        if ($id) {
            $pegawai = $pegawaiModel->find($id);
            if (! $pegawai) {
                return redirect()->to('/pegawai')->with('error', 'Data pegawai tidak ditemukan.');
            }
            if (! $this->canAccessSkpd((int) $pegawai['idskpd'])) {
                return redirect()->to('/pegawai')->with('error', 'Akses ditolak ke pegawai SKPD lain.');
            }
            if (($pegawai['status_aktif'] ?? '') === 'Pensiun/BUP' && ! $this->isSuper) {
                return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Data pegawai berstatus Pensiun/BUP terkunci dan hanya dapat diubah oleh Admin / Superadmin.');
            }
        }

        $dropdownData = $this->getPegawaiDropdownOptions($pegawai);
        $refGajiModel = new \App\Models\ReferensiGajiModel();

        return $this->render('pegawai/form', array_merge([
            'title'             => $id ? 'Ubah Data Pegawai PPPK-PW' : 'Tambah Pegawai PPPK-PW',
            'activeMenu'        => 'pegawai',
            'pegawai'           => $pegawai,
            'skpdList'          => $this->getScopedSkpdDropdown(),
            'allSkpdList'       => (new SkpdModel())->getOrderedForDropdown(),
            'ptkpOptions'       => TaxCalculator::PTKP_OPTIONS,
            'golruOptions'      => TaxCalculator::GOLRU_OPTIONS,
            'ijazahOptions'     => TaxCalculator::IJAZAH_OPTIONS,
            'umrAcuan'          => TaxCalculator::getActiveUmr(),
            'bpjsCap'           => TaxCalculator::getActiveBpjsCap(),
            'refGajiList'       => $refGajiModel->getActiveList(),
            'gajiHistory'       => $id ? $refGajiModel->getGajiHistory((int) $id) : [],
            'allowSkIndividuOp' => '0',
            'canEditCustomGaji' => false,
            'canMutasi'         => $this->can('create', 'mutasi') || $this->can('edit', 'pegawai'),
        ], $dropdownData));
    }

    public function save()
    {
        $id  = (int) $this->request->getPost('id');
        $act = $id > 0 ? 'edit' : 'create';
        if (! $this->can($act, 'pegawai')) {
            return redirect()->to('/pegawai')->with('error', "Akses ditolak: Anda tidak memiliki izin untuk {$act} data pegawai.");
        }

        $pegawaiModel = new PegawaiModel();
        $skpdModel    = new SkpdModel();
        $nip  = trim((string) $this->request->getPost('nip'));
        $nama = trim((string) $this->request->getPost('nama'));

        if ($nip === '' || $nama === '') {
            return redirect()->back()->withInput()->with('error', 'NIP dan Nama Lengkap pegawai wajib diisi.');
        }

        if ($this->isSuper || $this->isKoordinator) {
            $idskpd = (int) ($this->request->getPost('idskpd') ?: $this->userSkpdId);
            if (! $this->canAccessSkpd($idskpd)) {
                return redirect()->back()->withInput()->with('error', 'SKPD yang dipilih di luar kewenangan Anda.');
            }
        } else {
            $idskpd = (int) $this->userSkpdId;
        }

        $existing = null;
        if ($id > 0) {
            $existing = $pegawaiModel->find($id);
            if (! $existing) {
                return redirect()->to('/pegawai')->with('error', 'Data pegawai tidak ditemukan.');
            }
            if (! $this->canAccessSkpd((int) $existing['idskpd'])) {
                return redirect()->to('/pegawai')->with('error', 'Akses ditolak.');
            }
            if (($existing['status_aktif'] ?? '') === 'Pensiun/BUP' && ! $this->isSuper) {
                return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Data pegawai berstatus Pensiun/BUP terkunci dan hanya dapat diubah oleh Admin / Superadmin.');
            }

            // Keamanan Integritas NIP: NIP pegawai terdaftar tidak boleh diubah melalui form edit reguler
            if ((string) $existing['nip'] !== $nip) {
                if ($this->isSuper) {
                    return redirect()->back()->withInput()->with('error', 'Perubahan NIP pegawai harus diproses melalui menu resmi "Koreksi NIP" dengan menyertakan dasar SK BKN.');
                }
                $nip = (string) $existing['nip'];
            }
        }

        $skpdRow     = $skpdModel->find($idskpd);
        $namaSkpd    = $skpdRow['nama_skpd'] ?? '';
        $isAdminRole = $this->isSuper || (($this->currentUser['role'] ?? '') === 'admin');

        // Kunci UPT & Satker agar Operator SKPD tidak dapat memindahkan pegawai ke unit SKPD lain
        $uptPost    = trim((string) $this->request->getPost('upt'));
        $satkerPost = trim((string) $this->request->getPost('satker'));
        if (! $isAdminRole) {
            $dbCheck = \Config\Database::connect();
            if ($uptPost !== '' && strcasecmp($uptPost, trim((string) ($existing['upt'] ?? ''))) !== 0) {
                $allowedUpt = (int) $dbCheck->query(
                    "SELECT COUNT(*) AS c FROM pegawai_pw WHERE idskpd = ? AND UPPER(TRIM(upt)) = UPPER(?)",
                    [$idskpd, $uptPost]
                )->getRow()->c;
                if ($allowedUpt === 0) {
                    return redirect()->back()->withInput()->with('error', 'UPT / Bidang / Cabang Dinas yang dipilih bukan bagian dari SKPD Anda. Pemindahan lintas SKPD hanya dapat dilakukan oleh Admin.');
                }
            }
            if ($satkerPost !== '' && strcasecmp($satkerPost, trim((string) ($existing['satker'] ?? ''))) !== 0) {
                $allowedSat = (int) $dbCheck->query(
                    "SELECT COUNT(*) AS c FROM pegawai_pw WHERE idskpd = ? AND UPPER(TRIM(satker)) = UPPER(?)",
                    [$idskpd, $satkerPost]
                )->getRow()->c;
                if ($allowedSat === 0) {
                    return redirect()->back()->withInput()->with('error', 'Satuan Kerja (Satker) yang dipilih bukan bagian dari SKPD Anda. Pemindahan lintas SKPD hanya dapat dilakukan oleh Admin.');
                }
            }
        }
        $statusAktif      = trim((string) ($this->request->getPost('status_aktif') ?: 'Aktif'));
        $isSuperadminOnly = ((string) $this->session->get('role') === 'superadmin') || (($this->currentUser['role'] ?? '') === 'superadmin');

        // Keamanan Status Keaktifan: Hanya Superadmin yang berwenang mengaktifkan kembali pegawai non-Aktif
        if ($existing && ($existing['status_aktif'] ?? 'Aktif') !== 'Aktif' && $statusAktif === 'Aktif' && ! $isSuperadminOnly) {
            return redirect()->back()->withInput()->with('error', 'Akses ditolak: Mengaktifkan kembali pegawai yang berstatus "' . ($existing['status_aktif'] ?? 'Nonaktif') . '" hanya dapat dilakukan oleh Superadmin.');
        }
        $sumberDana  = trim((string) $this->request->getPost('sumber_dana'));
        if (! in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $sumberDana = ($skpdRow['sumber_dana'] ?? 'APBD') === 'BLUD' ? 'BLUD' : 'APBD';
        }
        $tglNonaktif = trim((string) $this->request->getPost('tgl_nonaktif')) ?: null;
        $noSkPensiun  = trim((string) $this->request->getPost('no_sk_pensiun')) ?: null;
        $tglSkPensiun = $this->request->getPost('tgl_sk_pensiun') ?: null;
        $tmtPensiun   = $this->request->getPost('tmt_pensiun') ?: null;

        if ($statusAktif === 'Aktif') {
            $tglNonaktif = null;
        } elseif ($statusAktif === 'Pensiun/BUP') {
            $tglNonaktif = $tmtPensiun ?: ($tglNonaktif ?: date('Y-m-d'));
        } elseif ($tglNonaktif === null) {
            $tglNonaktif = date('Y-m-d');
        }

        // Upload berkas SK Pensiun jika diunggah (Maks 2 MB)
        $uploadedSkPensiun = null;
        $fileSk = $this->request->getFile('file_sk_pensiun');
        if ($fileSk && $fileSk->getError() !== UPLOAD_ERR_NO_FILE) {
            if ($fileSk->getError() === UPLOAD_ERR_INI_SIZE || $fileSk->getError() === UPLOAD_ERR_FORM_SIZE) {
                return redirect()->back()->withInput()->with('error', 'Ukuran berkas SK Pensiun melebihi batas maksimal 2 MB.');
            }
            if (! $fileSk->isValid() || $fileSk->hasMoved()) {
                return redirect()->back()->withInput()->with('error', 'Gagal mengunggah berkas SK Pensiun: ' . $fileSk->getErrorString());
            }
            $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
            if (! in_array($fileSk->getMimeType(), $allowedMimes, true)) {
                return redirect()->back()->withInput()->with('error', 'Format berkas SK Pensiun tidak valid. Harap gunakan format PDF, JPG, atau PNG.');
            }
            if ($fileSk->getSize() > 2 * 1024 * 1024) {
                return redirect()->back()->withInput()->with('error', 'Ukuran berkas SK Pensiun melebihi batas maksimal 2 MB.');
            }
            $uploadDir = FCPATH . 'uploads/sk_pensiun/';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $cleanNip          = preg_replace('/[^0-9A-Za-z]/', '', $nip);
            $uploadedSkPensiun = 'SK_PENSIUN_' . $cleanNip . '_' . time() . '.' . $fileSk->getExtension();
            $fileSk->move($uploadDir, $uploadedSkPensiun);
        }

        $jkPosted  = trim((string) $this->request->getPost('jk')) ?: 'LAKI - LAKI';
        $jkFromNip = TaxCalculator::resolveGenderFromNip($nip);
        $jkFinal   = $jkFromNip ?? $jkPosted;

        $tkIjazah     = trim((string) $this->request->getPost('tk_ijazah'));
        $golruPost    = strtoupper(trim((string) $this->request->getPost('golru')));
        $golruFinal   = $golruPost !== '' ? $golruPost : (TaxCalculator::resolveGolruFromIjazah($tkIjazah) ?? 'V');
        $tempatLahir  = trim((string) $this->request->getPost('tempat_lahir'));
        $tglLahir     = $this->request->getPost('tgl_lahir') ?: null;
        $jabatan      = trim((string) $this->request->getPost('jabatan'));
        $upt          = trim((string) $this->request->getPost('upt'));
        $satker       = trim((string) $this->request->getPost('satker'));
        $nmPendidikan = trim((string) $this->request->getPost('nm_pendidikan'));

        // Kebijakan Otorisasi Edit Pegawai: 9 data pokok & unit kerja berikut hanya dapat diubah oleh Superadmin
        if ($existing && ! $isSuperadminOnly) {
            $nama         = (string) ($existing['nama'] ?? $nama);
            $tempatLahir  = (string) ($existing['tempat_lahir'] ?? '');
            $tglLahir     = ($existing['tgl_lahir'] ?? '') !== '' ? $existing['tgl_lahir'] : null;
            $sumberDana   = in_array((string) ($existing['sumber_dana'] ?? ''), ['APBD', 'BLUD'], true)
                ? (string) $existing['sumber_dana']
                : $sumberDana;
            $golruFinal   = (string) ($existing['golru'] ?? $golruFinal);
            $jabatan      = (string) ($existing['jabatan'] ?? '');
            $upt          = (string) ($existing['upt'] ?? '');
            $satker       = (string) ($existing['satker'] ?? '');
            $tkIjazah     = (string) ($existing['tk_ijazah'] ?? '');
            $nmPendidikan = (string) ($existing['nm_pendidikan'] ?? '');
        }

        $isAdmin     = $this->isSuper || (($this->currentUser['role'] ?? '') === 'admin');
        $refGajiId   = (int) ($this->request->getPost('ref_gaji_id') ?: 0);
        // Semua penetapan gaji wajib mengikuti Tabel Referensi Standar Gaji (tanpa override SK Individu)
        $metodeGaji  = 'standar';
        $noSkGaji    = '';
        $catatanGaji = trim((string) $this->request->getPost('catatan_gaji'));

        $refRow = null;
        if ($refGajiId > 0) {
            $refRow = (new \App\Models\ReferensiGajiModel())->find($refGajiId);
        }

        if (! $refRow && $id === 0) {
            return redirect()->back()->withInput()->with('error', 'Referensi Standar Gaji wajib dipilih dari Tabel Referensi Standar Gaji.');
        }

        $ptkpCode = trim((string) ($this->request->getPost('status_ptkp') ?: 'TK/0'));
        $potVal   = $existing ? (float) ($existing['potongan'] ?? 0) : 0.0;

        if ($refRow) {
            $gapokVal = (float) $refRow['gapok_referensi'];
            $tunjVal  = (float) $refRow['tunjangan_referensi'];
            $taxCalc  = TaxCalculator::calculateComponents($gapokVal, $tunjVal, $ptkpCode, $potVal);
            $pajakVal = (float) ($taxCalc['pajak'] ?? 0);
            $iwpVal   = (float) ($taxCalc['iwp'] ?? 0);
        } else {
            // Pegawai lama yang belum ditautkan ke ref_gaji_id: pertahankan nilai eksisting & hitung ulang pajak/IWP sesuai PTKP/UMR aktif
            $gapokVal = (float) ($existing['gapok'] ?? 0);
            $tunjVal  = (float) ($existing['tunjangan'] ?? 0);
            $taxCalc  = TaxCalculator::calculateComponents($gapokVal, $tunjVal, $ptkpCode, $potVal);
            $pajakVal = (float) ($taxCalc['pajak'] ?? 0);
            $iwpVal   = (float) ($taxCalc['iwp'] ?? 0);
        }

        // Override potongan pajak secara manual apabila kolom Potongan Pajak Manual diisi
        $pajakManualRaw = trim((string) ($this->request->getPost('pajak_manual') ?? ''));
        if ($pajakManualRaw !== '') {
            $manualDigits = preg_replace('/[^\d]/', '', $pajakManualRaw);
            if ($manualDigits !== '') {
                $manualPajak = (float) $manualDigits;
                $pajakVal    = max(0.0, min($manualPajak, $gapokVal + $tunjVal));
            }
        }

        $tmtGajiPost = trim((string) $this->request->getPost('tmt_gaji'));
        $isGajiChanged = false;
        if ($id > 0 && $existing) {
            $isGajiChanged = (
                round((float) ($existing['gapok'] ?? 0), 2) !== round($gapokVal, 2)
                || round((float) ($existing['tunjangan'] ?? 0), 2) !== round($tunjVal, 2)
                || round((float) ($existing['pajak'] ?? 0), 2) !== round($pajakVal, 2)
                || round((float) ($existing['iwp'] ?? 0), 2) !== round($iwpVal, 2)
                || round((float) ($existing['potongan'] ?? 0), 2) !== round($potVal, 2)
                || (string) ($existing['metode_gaji'] ?? 'standar') !== $metodeGaji
                || (int) ($existing['ref_gaji_id'] ?? 0) !== $refGajiId
                || trim((string) ($existing['no_sk_gaji'] ?? '')) !== $noSkGaji
            );
        } elseif ($gapokVal > 0 || $tunjVal > 0) {
            $isGajiChanged = true;
        }

        if ($tmtGajiPost === '' && ($isGajiChanged || $gapokVal > 0 || $tunjVal > 0)) {
            return redirect()->back()->withInput()->with('error', 'TMT Berlaku Gaji wajib diisi setiap kali menetapkan atau mengubah komponen gaji pegawai.');
        }

        // Validasi anti tumpang tindih TMT Berlaku Gaji
        if ($id > 0 && $existing && $isGajiChanged && $tmtGajiPost !== '') {
            $dbLog   = \Config\Database::connect();
            $prevTmt = trim((string) ($existing['tmt_gaji'] ?? ''));
            if ($dbLog->tableExists('pegawai_gaji_logs')) {
                $maxRow = $dbLog->query("SELECT MAX(tmt_gaji) AS max_tmt FROM pegawai_gaji_logs WHERE pegawai_id = ? AND tmt_gaji IS NOT NULL", [$id])->getRowArray();
                $logMax = trim((string) ($maxRow['max_tmt'] ?? ''));
                if ($logMax !== '' && ($prevTmt === '' || $logMax > $prevTmt)) {
                    $prevTmt = $logMax;
                }
            }

            if ($prevTmt !== '' && ! $isAdmin) {
                if ($tmtGajiPost < $prevTmt) {
                    return redirect()->back()->withInput()->with(
                        'error',
                        'TMT Berlaku Gaji (' . date('d/m/Y', strtotime($tmtGajiPost)) . ') tidak boleh lebih awal dari TMT gaji sebelumnya (' . date('d/m/Y', strtotime($prevTmt)) . ') agar tidak terjadi tumpang tindih periode.'
                    );
                }
                if ($tmtGajiPost === $prevTmt) {
                    return redirect()->back()->withInput()->with(
                        'error',
                        'TMT Berlaku Gaji (' . date('d/m/Y', strtotime($tmtGajiPost)) . ') tidak boleh sama persis dengan TMT perubahan gaji sebelumnya. Pilih tanggal TMT baru atau hubungi Admin BPKAD untuk koreksi.'
                    );
                }
            }
        }

        $rawBup = (int) $this->request->getPost('usia_bup');

        $payload = [
            'idskpd'        => $idskpd,
            'nip'           => $nip,
            'nama'          => $nama,
            'tempat_lahir'  => $tempatLahir,
            'tgl_lahir'     => $tglLahir,
            'usia_bup'      => ($rawBup >= 40 && $rawBup <= 75) ? $rawBup : null,
            'jk'            => $jkFinal,
            'status'        => trim((string) $this->request->getPost('status')) ?: 'PPPK Paruh Waktu',
            'agama'         => trim((string) $this->request->getPost('agama')),
            'nik'           => trim((string) $this->request->getPost('nik')),
            'golru'         => $golruFinal,
            'tmt_golru'     => $this->request->getPost('tmt_golru') ?: null,
            'jabatan'       => $jabatan,
            'eselon'        => trim((string) $this->request->getPost('eselon')),
            'jenis_jabatan' => trim((string) $this->request->getPost('jenis_jabatan')),
            'tmt_jabatan'   => $this->request->getPost('tmt_jabatan') ?: null,
            'skpd'          => $namaSkpd,
            'upt'           => $upt,
            'satker'        => $satker,
            'mk_thn'        => trim((string) $this->request->getPost('mk_thn')) ?: '0',
            'mk_bln'        => trim((string) $this->request->getPost('mk_bln')) ?: '0',
            'tk_ijazah'     => $tkIjazah,
            'nm_pendidikan' => $nmPendidikan,
            'th_lulus'      => trim((string) $this->request->getPost('th_lulus')),
            'keterangan'    => trim((string) $this->request->getPost('keterangan')),
            'no_rekening'   => trim((string) $this->request->getPost('no_rekening')) ?: null,
            'nama_bank'     => trim((string) ($this->request->getPost('nama_bank') ?: 'BANK KALSEL')),
            'nama_rekening' => trim((string) ($this->request->getPost('nama_rekening') ?: $nama)),
            'npwp'          => trim((string) $this->request->getPost('npwp')) ?: null,
            'no_bpjs'       => trim((string) $this->request->getPost('no_bpjs')) ?: null,
            'no_hp'         => trim((string) $this->request->getPost('no_hp')) ?: null,
            'status_ptkp'   => trim((string) ($this->request->getPost('status_ptkp') ?: 'TK/0')),
            'status_aktif'    => $statusAktif,
            'sumber_dana'     => $sumberDana,
            'tgl_nonaktif'    => $tglNonaktif,
            'no_sk_pensiun'   => $statusAktif === 'Pensiun/BUP' ? $noSkPensiun : ($statusAktif === 'Aktif' ? null : ($existing['no_sk_pensiun'] ?? null)),
            'tgl_sk_pensiun'  => $statusAktif === 'Pensiun/BUP' ? $tglSkPensiun : ($statusAktif === 'Aktif' ? null : ($existing['tgl_sk_pensiun'] ?? null)),
            'tmt_pensiun'     => $statusAktif === 'Pensiun/BUP' ? ($tmtPensiun ?: $tglNonaktif) : ($statusAktif === 'Aktif' ? null : ($existing['tmt_pensiun'] ?? null)),
            'ref_gaji_id'   => $refGajiId > 0 ? $refGajiId : null,
            'metode_gaji'   => 'standar',
            'no_sk_gaji'    => null,
            'tmt_gaji'      => $this->request->getPost('tmt_gaji') ?: null,
            'catatan_gaji'  => $catatanGaji ?: null,
            'gapok'         => $gapokVal,
            'tunjangan'     => $tunjVal,
            'pajak'         => $pajakVal,
            'iwp'           => $iwpVal,
            'potongan'      => $potVal,
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        if ($uploadedSkPensiun) {
            $payload['file_sk_pensiun'] = $uploadedSkPensiun;
        }

        // Upload berkas scan/foto Buku Tabungan Bank Kalsel jika diunggah
        $uploadedBukuTabungan = null;
        $fileBuku = $this->request->getFile('file_buku_tabungan');
        if ($fileBuku && $fileBuku->isValid() && ! $fileBuku->hasMoved()) {
            $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
            if (in_array($fileBuku->getMimeType(), $allowedMimes, true) && $fileBuku->getSizeByUnit('mb') <= 10) {
                $uploadDir = FCPATH . 'uploads/buku_tabungan/';
                if (! is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $cleanNip             = preg_replace('/[^0-9A-Za-z]/', '', $nip);
                $uploadedBukuTabungan = 'TABUNGAN_' . $cleanNip . '_' . time() . '.' . $fileBuku->getExtension();
                $fileBuku->move($uploadDir, $uploadedBukuTabungan);
            }
        }

        if ($id > 0 && $existing) {
            // Anti-Fraud Audit Trail: Deteksi perubahan rekening bank
            $oldRek = trim((string) ($existing['no_rekening'] ?? ''));
            $newRek = trim((string) ($payload['no_rekening'] ?? ''));
            if ($oldRek !== '' && $newRek !== '' && $oldRek !== $newRek) {
                $alasanRek = trim((string) $this->request->getPost('alasan_ubah_rekening')) ?: 'Perubahan nomor rekening pegawai';
                (new \App\Models\BankAccountLogModel())->insert([
                    'employee_id'         => $id,
                    'nip'                 => $nip,
                    'nama'                => $nama,
                    'skpd_id'             => $idskpd,
                    'nama_skpd'           => $namaSkpd,
                    'bank_lama'           => (string) ($existing['nama_bank'] ?? 'BANK KALSEL'),
                    'no_rek_lama'         => $oldRek,
                    'nama_rek_lama'       => (string) ($existing['nama_rekening'] ?? $existing['nama']),
                    'bank_baru'           => (string) ($payload['nama_bank'] ?? 'BANK KALSEL'),
                    'no_rek_baru'         => $newRek,
                    'nama_rek_baru'       => (string) ($payload['nama_rekening'] ?? $nama),
                    'alasan'              => $alasanRek,
                    'file_buku_tabungan'  => $uploadedBukuTabungan,
                    'changed_by_user_id'  => (int) ($this->session->get('user_id') ?? 0),
                    'changed_by_username' => (string) ($this->session->get('username') ?? 'system'),
                    'ip_address'          => (string) $this->request->getIPAddress(),
                    'created_at'          => date('Y-m-d H:i:s'),
                ]);
            }

            $pegawaiModel->update($id, $payload);

            $alasanGaji = trim((string) $this->request->getPost('alasan_ubah_gaji'));
            if ($alasanGaji === '') {
                $alasanGaji = $catatanGaji !== '' ? $catatanGaji : 'Pembaruan data gaji pegawai';
            }
            (new \App\Models\ReferensiGajiModel())->logGajiChange($existing, $payload, [
                'pegawai_id'       => $id,
                'sumber_aksi'      => 'FORM_PEGAWAI',
                'alasan_perubahan' => $alasanGaji,
                'changed_by'       => (int) ($this->session->get('user_id') ?? 0),
                'changed_by_name'  => (string) ($this->currentUser['nama_lengkap'] ?? ($this->session->get('username') ?? 'User')),
            ]);

            $auditFields = ['idskpd', 'gapok', 'tunjangan', 'pajak', 'iwp', 'potongan', 'no_rekening', 'no_hp', 'status_ptkp', 'status_aktif'];
            $oldDiff     = [];
            $newDiff     = [];
            foreach ($auditFields as $af) {
                if ((string) ($existing[$af] ?? '') !== (string) ($payload[$af] ?? '')) {
                    $oldDiff[$af] = $existing[$af] ?? null;
                    $newDiff[$af] = $payload[$af] ?? null;
                }
            }
            if (! empty($newDiff)) {
                AuditLogger::log(
                    'UPDATE_PEGAWAI',
                    "Memperbarui komponen gaji/data pegawai {$nama} ({$nip})",
                    'pegawai_pw',
                    $id,
                    $oldDiff,
                    $newDiff
                );
            }

            if ($statusAktif === 'Pensiun/BUP' && ($existing['status_aktif'] ?? '') !== 'Pensiun/BUP') {
                (new MutasiModel())->insert([
                    'pegawai_id'      => $id,
                    'nip'             => $nip,
                    'nama_pegawai'    => $nama,
                    'jenis_perubahan' => 'Pensiun/BUP',
                    'dari_skpd_id'    => (int) $existing['idskpd'],
                    'ke_skpd_id'      => (int) $idskpd,
                    'status_sebelum'  => (string) ($existing['status_aktif'] ?? 'Aktif'),
                    'status_sesudah'  => 'Pensiun/BUP',
                    'no_sk'           => $noSkPensiun,
                    'tgl_sk'          => $tglSkPensiun,
                    'file_sk'         => $uploadedSkPensiun ?: ($existing['file_sk_pensiun'] ?? null),
                    'tgl_efektif'     => $tmtPensiun ?: $tglNonaktif,
                    'keterangan'      => 'Penetapan status pensiun/BUP melalui edit data pegawai',
                    'created_by'      => (int) $this->session->get('user_id'),
                    'created_at'      => date('Y-m-d H:i:s'),
                ]);
            }

            return redirect()->to('/pegawai')->with('success', 'Data pegawai ' . $nama . ' berhasil diperbarui.');
        }

        $payload['created_at'] = date('Y-m-d H:i:s');
        $newId = (int) $pegawaiModel->insert($payload, true);

        if ($newId > 0) {
            (new \App\Models\ReferensiGajiModel())->logGajiChange([], $payload, [
                'pegawai_id'       => $newId,
                'sumber_aksi'      => 'INISIALISASI',
                'alasan_perubahan' => $catatanGaji !== '' ? $catatanGaji : 'Penetapan gaji awal pegawai baru',
                'changed_by'       => (int) ($this->session->get('user_id') ?? 0),
                'changed_by_name'  => (string) ($this->currentUser['nama_lengkap'] ?? ($this->session->get('username') ?? 'User')),
            ]);
        }

        AuditLogger::log(
            'CREATE_PEGAWAI',
            "Menambahkan pegawai baru {$nama} ({$nip}) pada {$namaSkpd}",
            'pegawai_pw',
            $newId,
            null,
            ['nip' => $nip, 'idskpd' => $idskpd, 'gapok' => $payload['gapok']]
        );

        return redirect()->to('/pegawai')->with('success', 'Pegawai baru ' . $nama . ' berhasil ditambahkan.');
    }

    /**
     * AJAX endpoint for TaxCalculator preview on employee form.
     */
    public function previewTax()
    {
        $gapok = (float) ($this->request->getGet('gapok') ?: 0);
        $tunj  = (float) ($this->request->getGet('tunjangan') ?: 0);
        $ptkp  = trim((string) ($this->request->getGet('ptkp') ?: 'TK/0'));
        $pot   = (float) ($this->request->getGet('potongan') ?: 0);

        return $this->response->setJSON([
            'success' => true,
            'data'    => TaxCalculator::calculateComponents($gapok, $tunj, $ptkp, $pot),
        ]);
    }

    /**
     * Bulk recalculate PPh 21 TER (and optionally 1% IWP) for employees in selected/scoped SKPD.
     */
    public function recalculateTaxBulk()
    {
        if (($this->currentUser['role'] ?? '') !== 'superadmin') {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Hitung Pajak TER Massal hanya dapat dijalankan oleh Superadmin.');
        }

        $targetSkpdId = (int) ($this->request->getPost('skpd_id') ?: 0);
        $includeIwp   = $this->request->getPost('recalc_iwp') === '1';

        $db      = \Config\Database::connect();
        $builder = $db->table('pegawai_pw')->where('status_aktif', 'Aktif');

        if ($this->isSuper) {
            if ($targetSkpdId > 0) {
                $builder->where('idskpd', $targetSkpdId);
            }
        } elseif ($this->isKoordinator) {
            if ($targetSkpdId > 0 && $this->canAccessSkpd($targetSkpdId)) {
                $builder->where('idskpd', $targetSkpdId);
            } else {
                $builder->whereIn('idskpd', $this->allowedSkpdIds ?: [0]);
            }
        } else {
            $builder->where('idskpd', (int) $this->userSkpdId);
        }

        $rows    = $builder->get()->getResultArray();
        $updated = 0;

        $db->transStart();
        foreach ($rows as $r) {
            $calc = TaxCalculator::calculateComponents(
                (float) ($r['gapok'] ?? 0),
                (float) ($r['tunjangan'] ?? 0),
                (string) ($r['status_ptkp'] ?: 'TK/0'),
                (float) ($r['potongan'] ?? 0)
            );
            $upd = ['pajak' => $calc['pajak']];
            if ($includeIwp) {
                $upd['iwp'] = $calc['iwp'];
            }
            $db->table('pegawai_pw')->where('id', (int) $r['id'])->update($upd);
            $updated++;
        }
        $db->transComplete();

        AuditLogger::log(
            'BULK_RECALC_TAX',
            "Hitung massal PPh 21 TER" . ($includeIwp ? ' & IWP 1%' : '') . " untuk {$updated} pegawai",
            'pegawai_pw',
            $targetSkpdId ?: null
        );

        return redirect()->back()->with('success', "Perhitungan otomatis PPh 21 (TER)" . ($includeIwp ? ' & IWP 1%' : '') . " berhasil diterapkan pada {$updated} pegawai aktif.");
    }

    /**
     * Bulk update Sumber Dana (APBD vs BLUD) for employees in selected SKPD (and optionally sub-units).
     */
    public function updateSumberDanaBulk()
    {
        $isSuperadminOnly = ((string) $this->session->get('role') === 'superadmin')
            || (($this->currentUser['role'] ?? '') === 'superadmin');
        if (! $isSuperadminOnly) {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Perubahan Sumber Dana Massal hanya dapat dilakukan oleh Superadmin.');
        }

        $targetSkpdId = (int) ($this->request->getPost('skpd_id') ?: 0);
        $sumberDana   = trim((string) $this->request->getPost('sumber_dana'));
        $includeSub   = $this->request->getPost('include_sub') === '1';
        $syncSkpd     = $this->request->getPost('sync_skpd') === '1';

        if (! in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            return redirect()->to('/pegawai')->with('error', 'Sumber dana yang dipilih tidak valid (harus APBD atau BLUD).');
        }

        $skpdModel = new \App\Models\SkpdModel();
        $db        = \Config\Database::connect();

        $targetSkpdIds = [];
        if ($this->isSuper) {
            if ($targetSkpdId > 0) {
                $targetSkpdIds = [$targetSkpdId];
                if ($includeSub) {
                    $subIds        = $skpdModel->getSubtreeIds($targetSkpdId);
                    $targetSkpdIds = array_values(array_unique(array_merge($targetSkpdIds, $subIds)));
                }
            } else {
                $targetSkpdIds = null;
            }
        } elseif ($this->isKoordinator) {
            if ($targetSkpdId > 0 && $this->canAccessSkpd($targetSkpdId)) {
                $targetSkpdIds = [$targetSkpdId];
                if ($includeSub) {
                    $subIds        = $skpdModel->getSubtreeIds($targetSkpdId);
                    $allowedSubIds = array_intersect($subIds, $this->allowedSkpdIds ?: []);
                    $targetSkpdIds = array_values(array_unique(array_merge($targetSkpdIds, $allowedSubIds)));
                }
            } else {
                $targetSkpdIds = $this->allowedSkpdIds ?: [0];
            }
        } else {
            $targetSkpdIds = [(int) $this->userSkpdId];
        }

        $db->transStart();

        $builder = $db->table('pegawai_pw');
        if (! empty($targetSkpdIds)) {
            $builder->whereIn('idskpd', $targetSkpdIds);
        }
        $builder->update(['sumber_dana' => $sumberDana]);
        $affectedPegawai = $db->affectedRows();

        if ($syncSkpd) {
            $skpdBuilder = $db->table('skpd');
            if (! empty($targetSkpdIds)) {
                $skpdBuilder->whereIn('id_skpd', $targetSkpdIds);
            }
            $skpdBuilder->update(['sumber_dana' => $sumberDana]);
        }

        $db->transComplete();

        AuditLogger::log(
            'BULK_UPDATE_SUMBER_DANA',
            "Ubah massal Sumber Dana menjadi {$sumberDana} untuk {$affectedPegawai} pegawai" . ($targetSkpdId ? " (SKPD ID {$targetSkpdId})" : ''),
            'pegawai_pw',
            $targetSkpdId ?: null
        );

        return redirect()->to('/pegawai')->with('success', "Berhasil mengubah Sumber Dana menjadi {$sumberDana} secara massal pada {$affectedPegawai} pegawai.");
    }

    /**
     * Riwayat Mutasi & Status Keaktifan Pegawai page.
     */
    public function mutasiIndex()
    {
        if (! $this->canAccess('mutasi')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Mutasi & Status BUP.');
        }

        $mutasiModel = new MutasiModel();
        $pegModel    = new PegawaiModel();
        $search      = trim((string) $this->request->getGet('q')) ?: null;

        $bupWarnings = $pegModel->getBupWarnings($this->activeYear, $this->allowedSkpdIds, 50, default_usia_bup($this->sysSettings));

        return $this->render('pegawai/mutasi', [
            'title'       => 'Mutasi & Status Keaktifan Pegawai',
            'activeMenu'  => 'mutasi',
            'list'        => $mutasiModel->getList($this->allowedSkpdIds, $search, 200),
            'bupWarnings' => $bupWarnings,
            'search'      => $search ?? '',
            'allSkpdList' => (new SkpdModel())->orderBy('kode_skpd', 'ASC')->findAll(),
        ]);
    }

    /**
     * Execute employee SKPD mutation or status change without deleting historical payroll rows.
     */
    public function processMutasi()
    {
        $isAjax  = $this->request->isAJAX();
        $respond = function (bool $ok, string $msg, ?string $redirectTo = null) use ($isAjax) {
            if ($isAjax) {
                if ($ok) {
                    $this->session->setFlashdata('success', $msg);
                }
                return $this->response->setJSON([
                    'success'    => $ok,
                    'message'    => $msg,
                    'csrf_token' => csrf_token(),
                    'csrf_hash'  => csrf_hash(),
                ]);
            }
            $redir = $redirectTo ? redirect()->to($redirectTo) : redirect()->back();
            return $redir->with($ok ? 'success' : 'error', $msg);
        };

        if (! $this->can('create', 'mutasi') && ! $this->can('edit', 'pegawai')) {
            return $respond(false, 'Akses ditolak: Anda tidak memiliki izin memproses mutasi atau perubahan status pegawai.', '/mutasi');
        }

        $pegId        = (int) $this->request->getPost('pegawai_id');
        $jenis        = trim((string) $this->request->getPost('jenis_perubahan'));
        $keSkpdId     = (int) ($this->request->getPost('ke_skpd_id') ?: 0);
        $statusBaru   = trim((string) ($this->request->getPost('status_baru') ?: 'Aktif'));
        $noSk         = trim((string) $this->request->getPost('no_sk')) ?: null;
        $tglEfektif   = trim((string) ($this->request->getPost('tgl_efektif') ?: date('Y-m-d')));
        $keterangan   = trim((string) $this->request->getPost('keterangan')) ?: null;
        $noSkPensiun  = trim((string) $this->request->getPost('no_sk_pensiun')) ?: null;
        $tglSkPensiun = $this->request->getPost('tgl_sk_pensiun') ?: null;
        $tmtPensiun   = $this->request->getPost('tmt_pensiun') ?: null;

        $pegModel = new PegawaiModel();
        $peg      = $pegModel->find($pegId);
        if (! $peg || ! $this->canAccessSkpd((int) $peg['idskpd'])) {
            return $respond(false, 'Pegawai tidak ditemukan atau di luar akses SKPD Anda.');
        }

        $dariSkpdId       = (int) $peg['idskpd'];
        $statusSebelum    = (string) ($peg['status_aktif'] ?? 'Aktif');
        $isSuperadminOnly = ((string) $this->session->get('role') === 'superadmin') || (($this->currentUser['role'] ?? '') === 'superadmin');
        $skpdModel        = new SkpdModel();

        // Kunci Pegawai Pensiun/BUP: Operator/Koordinator tidak dapat mengubah data/status pegawai yang sudah Pensiun/BUP
        if ($statusSebelum === 'Pensiun/BUP' && ! $this->isSuper) {
            return $respond(false, 'Akses ditolak: Pegawai berstatus Pensiun/BUP telah terkunci. Hanya Admin / Superadmin yang dapat mengubah data atau statusnya.');
        }

        // Keamanan Status Keaktifan: Hanya Superadmin yang berwenang mengaktifkan kembali pegawai non-Aktif
        $akanAktifKembali = ($jenis === 'Mutasi SKPD')
            ? ($statusSebelum !== 'Aktif')
            : ($statusSebelum !== 'Aktif' && $statusBaru === 'Aktif');
        if ($akanAktifKembali && ! $isSuperadminOnly) {
            return $respond(false, 'Akses ditolak: Mengaktifkan kembali pegawai yang berstatus "' . $statusSebelum . '" hanya dapat dilakukan oleh Superadmin.');
        }

        // Upload berkas SK Pensiun jika diunggah (Maks 2 MB)
        $fileSkName = null;
        $fileSk = $this->request->getFile('file_sk_pensiun');
        if ($fileSk && $fileSk->getError() !== UPLOAD_ERR_NO_FILE) {
            if ($fileSk->getError() === UPLOAD_ERR_INI_SIZE || $fileSk->getError() === UPLOAD_ERR_FORM_SIZE) {
                return $respond(false, 'Ukuran berkas SK Pensiun melebihi batas maksimal (2 MB).');
            }
            if (! $fileSk->isValid() || $fileSk->hasMoved()) {
                return $respond(false, 'Gagal mengunggah berkas SK Pensiun: ' . $fileSk->getErrorString());
            }
            $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
            if (! in_array($fileSk->getMimeType(), $allowedMimes, true)) {
                return $respond(false, 'Format berkas SK Pensiun tidak didukung. Harap unggah file PDF, JPG, atau PNG.');
            }
            if ($fileSk->getSize() > 2 * 1024 * 1024) {
                return $respond(false, 'Ukuran berkas SK Pensiun melebihi batas maksimal (2 MB).');
            }
            $uploadDir = FCPATH . 'uploads/sk_pensiun/';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $cleanNip   = preg_replace('/[^0-9A-Za-z]/', '', (string) $peg['nip']);
            $fileSkName = 'SK_PENSIUN_' . $cleanNip . '_' . time() . '.' . $fileSk->getExtension();
            $fileSk->move($uploadDir, $fileSkName);
        }

        $updateData = ['updated_at' => date('Y-m-d H:i:s')];

        if ($jenis === 'Mutasi SKPD') {
            if ($keSkpdId <= 0 || $keSkpdId === $dariSkpdId) {
                return $respond(false, 'Pilih SKPD / Unit Kerja tujuan yang berbeda dari SKPD asal.');
            }
            $skpdTujuan = $skpdModel->find($keSkpdId);
            if (! $skpdTujuan) {
                return $respond(false, 'SKPD tujuan tidak ditemukan.');
            }
            $updateData['idskpd']       = $keSkpdId;
            $updateData['skpd']         = $skpdTujuan['nama_skpd'];
            $updateData['status_aktif'] = 'Aktif';
            $updateData['tgl_nonaktif'] = null;
            $statusBaru                 = 'Aktif';
        } else {
            $keSkpdId                   = $dariSkpdId;
            $updateData['status_aktif'] = $statusBaru;
            $effectiveDate              = ($statusBaru === 'Pensiun/BUP' && $tmtPensiun) ? $tmtPensiun : $tglEfektif;
            $updateData['tgl_nonaktif'] = ($statusBaru === 'Aktif') ? null : $effectiveDate;

            if ($statusBaru === 'Pensiun/BUP') {
                $noSk = $noSkPensiun ?: $noSk;
                $updateData['no_sk_pensiun']  = $noSk;
                $updateData['tgl_sk_pensiun'] = $tglSkPensiun;
                $updateData['tmt_pensiun']    = $effectiveDate;
                if ($fileSkName) {
                    $updateData['file_sk_pensiun'] = $fileSkName;
                }
            } elseif ($statusBaru === 'Aktif') {
                $updateData['no_sk_pensiun']   = null;
                $updateData['tgl_sk_pensiun']  = null;
                $updateData['tmt_pensiun']     = null;
                $updateData['file_sk_pensiun'] = null;
            }
        }

        $db = \Config\Database::connect();
        $mutasiPayload = [
            'pegawai_id'      => $pegId,
            'nip'             => $peg['nip'],
            'nama_pegawai'    => $peg['nama'],
            'jenis_perubahan' => ($statusBaru === 'Pensiun/BUP' ? 'Pensiun/BUP' : $jenis),
            'dari_skpd_id'    => $dariSkpdId,
            'ke_skpd_id'      => $keSkpdId,
            'status_sebelum'  => $statusSebelum,
            'status_sesudah'  => $statusBaru,
            'no_sk'           => $noSk,
            'tgl_efektif'     => ($statusBaru === 'Pensiun/BUP' && $tmtPensiun) ? $tmtPensiun : $tglEfektif,
            'keterangan'      => $keterangan,
            'created_by'      => (int) $this->session->get('user_id'),
            'created_at'      => date('Y-m-d H:i:s'),
        ];
        if ($db->fieldExists('tgl_sk', 'riwayat_mutasi_pegawai')) {
            $mutasiPayload['tgl_sk'] = ($statusBaru === 'Pensiun/BUP' ? $tglSkPensiun : null);
        }
        if ($db->fieldExists('file_sk', 'riwayat_mutasi_pegawai')) {
            $mutasiPayload['file_sk'] = $fileSkName ?: ($peg['file_sk_pensiun'] ?? null);
        }

        $db->transStart();

        $pegModel->update($pegId, $updateData);
        (new MutasiModel())->insert($mutasiPayload);

        $db->transComplete();

        if ($db->transStatus() === false) {
            $dbErr = $db->error();
            return $respond(false, 'Gagal menyimpan perubahan ke database: ' . ($dbErr['message'] ?? 'Kesalahan transaksi database.'));
        }

        AuditLogger::log(
            'MUTASI_PEGAWAI',
            "{$jenis}: {$peg['nama']} ({$peg['nip']}) -> Status: {$statusBaru}" . ($fileSkName ? " [SK Pensiun diunggah: {$fileSkName}]" : ''),
            'pegawai_pw',
            $pegId,
            ['idskpd' => $dariSkpdId, 'status_aktif' => $statusSebelum],
            ['idskpd' => $keSkpdId, 'status_aktif' => $statusBaru, 'no_sk' => $noSk, 'file_sk' => $fileSkName]
        );

        $successMsg = "Perubahan status pegawai {$peg['nama']} ({$statusSebelum} → {$statusBaru}) berhasil disimpan"
            . ($fileSkName ? " beserta berkas SK Pensiun ({$fileSkName})." : " dan tercatat dalam riwayat.");

        return $respond(true, $successMsg);
    }

    /**
     * Download or stream uploaded SK Pensiun file securely.
     */
    public function downloadSkPensiun(string $filename)
    {
        if (! $this->canAccess('pegawai') && ! $this->canAccess('mutasi')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka berkas SK Pensiun.');
        }

        $filename = basename($filename);
        $empOwner = (new PegawaiModel())->where('file_sk_pensiun', $filename)->first();
        if (! $empOwner || ! $this->canAccessSkpd((int) ($empOwner['idskpd'] ?? 0))) {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Anda tidak berwenang mengakses berkas SK Pensiun pegawai SKPD lain.');
        }

        $filePath = FCPATH . 'uploads/sk_pensiun/' . $filename;

        if (! file_exists($filePath) || ! is_file($filePath)) {
            return redirect()->back()->with('error', 'Berkas SK Pensiun tidak ditemukan pada server penyimpanan.');
        }

        $mime = mime_content_type($filePath) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->setBody(file_get_contents($filePath));
    }

    public function delete(int $id)
    {
        if (! $this->can('delete', 'pegawai')) {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Anda tidak memiliki izin menghapus data pegawai.');
        }

        $pegawaiModel = new PegawaiModel();
        $pegawai      = $pegawaiModel->find($id);
        if (! $pegawai) {
            return redirect()->to('/pegawai')->with('error', 'Data pegawai tidak ditemukan.');
        }
        if (! $this->canAccessSkpd((int) $pegawai['idskpd'])) {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak.');
        }
        if (($pegawai['status_aktif'] ?? '') === 'Pensiun/BUP' && ! $this->isSuper) {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Data pegawai berstatus Pensiun/BUP terkunci dan hanya dapat dikelola oleh Admin / Superadmin.');
        }

        // Prevent deleting if historical payroll rows exist -> advise status nonaktif instead
        $db     = \Config\Database::connect();
        $hasPay = (int) $db->table('tb_payment_detail')->where('employee_id', $id)->countAllResults();
        if ($hasPay > 0) {
            return redirect()->to('/pegawai')->with(
                'error',
                "Pegawai {$pegawai['nama']} sudah memiliki riwayat pembayaran gaji. Gunakan menu Mutasi / Ubah Status (BUP/Berhenti) agar histori SPJ tetap utuh."
            );
        }

        $pegawaiModel->delete($id);

        AuditLogger::log(
            'DELETE_PEGAWAI',
            "Menghapus data pegawai {$pegawai['nama']} ({$pegawai['nip']})",
            'pegawai_pw',
            $id,
            ['nip' => $pegawai['nip'], 'nama' => $pegawai['nama']]
        );

        return redirect()->to('/pegawai')->with('success', 'Data pegawai ' . $pegawai['nama'] . ' berhasil dihapus.');
    }

    public function export()
    {
        if (! $this->can('export', 'pegawai')) {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Anda tidak memiliki izin mengunduh data pegawai.');
        }

        $pegawaiModel = new PegawaiModel();
        $skpdModel    = new SkpdModel();
        $search       = trim((string) $this->request->getGet('q'));
        $scope        = trim((string) $this->request->getGet('scope'));
        $statusAktif  = trim((string) $this->request->getGet('status_aktif')) ?: null;
        $sumberDana   = trim((string) $this->request->getGet('sumber_dana')) ?: null;
        $statusNik    = trim((string) $this->request->getGet('status_nik')) ?: null;
        if (! in_array($statusNik, ['kosong', 'ada'], true)) {
            $statusNik = null;
        }

        if ($this->isSuper) {
            $skpdId  = ($this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== '') ? (int) $this->request->getGet('skpd_id') : null;
            $skpdIds = ($skpdId && $scope === 'tree') ? $skpdModel->getSubtreeIds($skpdId) : null;
        } elseif ($this->isKoordinator) {
            $reqSkpd = ($this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== '') ? (int) $this->request->getGet('skpd_id') : null;
            $skpdId  = ($reqSkpd && $this->canAccessSkpd($reqSkpd)) ? $reqSkpd : null;
            $skpdIds = $skpdId ? (($scope === 'tree') ? $skpdModel->getSubtreeIds($skpdId) : null) : $this->allowedSkpdIds;
        } else {
            $skpdId  = $this->userSkpdId;
            $skpdIds = null;
        }

        @set_time_limit(120);
        $rows = $pegawaiModel->getAllForExport($skpdId, $search, $skpdIds, $statusAktif, $sumberDana, $statusNik);

        $filename = 'Data_Pegawai_PPPK_PW_' . date('Ymd_His') . '.xls';
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody(view('pegawai/export_excel', ['rows' => $rows]));
    }

    /**
     * Cetak Daftar Data Pegawai PPPK-PW (Format A4 Landscape) sesuai filter aktif.
     */
    public function printList()
    {
        if (! $this->canAccess('pegawai') || ! $this->can('export', 'pegawai')) {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Anda tidak memiliki izin mencetak daftar pegawai.');
        }

        $pegawaiModel = new PegawaiModel();
        $skpdModel    = new SkpdModel();
        $search       = trim((string) $this->request->getGet('q'));
        $scope        = trim((string) $this->request->getGet('scope'));
        $statusAktif  = trim((string) $this->request->getGet('status_aktif')) ?: null;
        $sumberDana   = trim((string) $this->request->getGet('sumber_dana')) ?: null;
        $statusNik    = trim((string) $this->request->getGet('status_nik')) ?: null;
        if (! in_array($statusNik, ['kosong', 'ada'], true)) {
            $statusNik = null;
        }

        if ($this->isSuper || ($this->isVerifikator && $this->allowedSkpdIds === null)) {
            $skpdId  = ($this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== '')
                ? (int) $this->request->getGet('skpd_id')
                : null;
            $skpdIds = ($skpdId && $scope === 'tree') ? $skpdModel->getSubtreeIds($skpdId) : null;
        } elseif ($this->isKoordinator || $this->isVerifikator) {
            $reqSkpd = ($this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== '')
                ? (int) $this->request->getGet('skpd_id')
                : null;
            $skpdId  = ($reqSkpd && $this->canAccessSkpd($reqSkpd)) ? $reqSkpd : null;
            $skpdIds = $skpdId ? (($scope === 'tree') ? $skpdModel->getSubtreeIds($reqSkpd) : null) : $this->allowedSkpdIds;
        } else {
            $skpdId  = $this->userSkpdId;
            $skpdIds = null;
        }

        @set_time_limit(120);
        $rows = $pegawaiModel->getAllForExport($skpdId, $search, $skpdIds, $statusAktif, $sumberDana, $statusNik);

        if ($skpdId && $skpdId > 0) {
            $skpdRow   = $skpdModel->find($skpdId);
            $skpdLabel = (string) ($skpdRow['nama_skpd'] ?? 'SKPD #' . $skpdId);
            if ($scope === 'tree') {
                $skpdLabel .= ' (+ Sub-Unit)';
            }
        } elseif (! empty($this->allowedSkpdIds)) {
            $skpdLabel = 'SKPD dalam Kewenangan (' . count($this->allowedSkpdIds) . ' Unit)';
        } else {
            $skpdLabel = 'Seluruh SKPD Pemprov Kalimantan Selatan';
        }

        $reportSetting = (new ReportSettingModel())->getBySkpd($skpdId ?: ($this->userSkpdId ?: 0));

        AuditLogger::log('PRINT_PEGAWAI', 'Mencetak Daftar Data Pegawai PPPK-PW (' . count($rows) . ' pegawai)', 'pegawai_pw');

        return view('pegawai/print', [
            'rows'             => $rows,
            'reportSetting'    => $reportSetting,
            'skpdLabel'        => $skpdLabel,
            'filterStatus'     => $statusAktif ?? '',
            'filterSumberDana' => $sumberDana ?? '',
            'filterStatusNik'  => $statusNik ?? '',
            'search'           => $search,
            'activeYear'       => $this->activeYear,
        ]);
    }

    public function importExcel()
    {
        if (! $this->isSuper) {
            return redirect()->to('/pegawai')->with('error', 'Fitur Import Excel hanya dapat diakses oleh Admin / Superadmin.');
        }

        $file = $this->request->getFile('excel_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->to('/pegawai')->with('error', 'Harap pilih berkas Excel (.xlsx) yang valid untuk diimpor.');
        }

        $ext = strtolower($file->getClientExtension());
        if ($ext !== 'xlsx') {
            return redirect()->to('/pegawai')->with('error', 'Format berkas harus Microsoft Excel (.xlsx) sesuai template resmi.');
        }

        $mode = $this->request->getPost('import_mode') === 'replace' ? 'replace' : 'upsert';

        $tmpDir = WRITEPATH . 'uploads';
        if (! is_dir($tmpDir)) {
            mkdir($tmpDir, 0775, true);
        }
        $tmpName = $file->getRandomName();
        $file->move($tmpDir, $tmpName);
        $fullPath = $tmpDir . DIRECTORY_SEPARATOR . $tmpName;

        try {
            @set_time_limit(180);
            $importer = new PegawaiExcelImporter();
            $stats    = $importer->importFile($fullPath, $mode);
            @unlink($fullPath);

            AuditLogger::log(
                'IMPORT_PEGAWAI_EXCEL',
                "Import Excel mode={$mode}: total={$stats['total']}, baru={$stats['inserted']}, update={$stats['updated']}",
                'pegawai_pw'
            );

            $msg = sprintf(
                'Import Excel selesai! Total diproses: %s pegawai (%s ditambahkan baru, %s diperbarui)%s.',
                number_format($stats['total'], 0, ',', '.'),
                number_format($stats['inserted'], 0, ',', '.'),
                number_format($stats['updated'], 0, ',', '.'),
                $stats['unmapped'] > 0 ? ' — ' . $stats['unmapped'] . ' baris belum terpetakan SKPD-nya' : ''
            );

            return redirect()->to('/pegawai')->with('success', $msg);
        } catch (\Throwable $e) {
            @unlink($fullPath);
            return redirect()->to('/pegawai')->with('error', 'Gagal mengimpor file Excel: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        if (! $this->isSuper) {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak.');
        }

        $headers = [
            'NO', 'NIP', 'NAMA', 'TEMPAT_LAHIR', 'TGL_LAHIR', 'JK', 'STATUS', 'AGAMA',
            'GOLRU', 'TMT_GOLRU', 'JABATAN', 'ESELON', 'JENIS_JABATAN', 'TMT_JABATAN',
            'SKPD', 'UPT', 'SATKER', 'MK_THN', 'MK_BLN', 'TK_IJAZAH', 'NM_PENDIDIKAN',
            'TH_LULUS', 'USIA', 'USIA_BUP', 'KETERANGAN', 'GAPOK',
            'TUNJANGAN', 'PAJAK', 'IWP', 'POTONGAN',
            'NO_REKENING', 'NAMA_BANK', 'NPWP', 'NO_BPJS', 'STATUS_PTKP', 'SUMBER_DANA',
        ];
        $sample = [
            '1', '199001012025211001', 'CONTOH NAMA PEGAWAI, S.Kom', 'BANJARMASIN', '01-01-1990',
            'LAKI - LAKI', 'PPPK PARUH WAKTU', 'ISLAM', 'IX', '01-11-2026',
            'PENATA LAYANAN OPERASIONAL', '-', 'PELAKSANA', '01-11-2026',
            'BADAN PENGELOLAAN KEUANGAN DAN ASET DAERAH', '-', 'SUB BAGIAN UMUM DAN KEPEGAWAIAN',
            '0', '0', 'S-1', 'TEKNIK INFORMATIKA', '2014', '37 TAHUN 0 BULAN', '58 TAHUN', '', '3400000',
            '0', '0', '34000', '0',
            '0010001234567', 'BANK KALSEL', '1234567890123456', '0001234567890', 'TK/0', 'APBD',
        ];

        $colName = static function (int $idx): string {
            $s = '';
            $n = $idx + 1;
            while ($n > 0) {
                $m = ($n - 1) % 26;
                $s = chr(65 + $m) . $s;
                $n = intdiv($n - $m, 26);
            }
            return $s;
        };

        $buildRowXml = static function (int $rNum, array $vals) use ($colName): string {
            $xml = '<row r="' . $rNum . '">';
            foreach ($vals as $i => $v) {
                $ref = $colName($i) . $rNum;
                $xml .= '<c r="' . $ref . '" t="inlineStr"><is><t>' . htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</t></is></c>';
            }
            return $xml . '</row>';
        };

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>' . $buildRowXml(1, $headers) . $buildRowXml(2, $sample) . '</sheetData>'
            . '</worksheet>';

        $tmpFile = tempnam(sys_get_temp_dir(), 'tpl_pw_') . '.xlsx';
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Worksheet" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        $bytes = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="Template_Pegawai_PW.xlsx"')
            ->setBody($bytes);
    }

    /**
     * Unduh Template Excel (.xlsx) Update Rekening Bank Massal (Pre-filled Pegawai Sesuai Kewenangan SKPD).
     */
    public function downloadRekeningTemplate()
    {
        if (! $this->can('edit', 'pegawai') && ! $this->can('view', 'pegawai')) {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Anda tidak memiliki izin mengunduh template rekening.');
        }

        $db      = \Config\Database::connect();
        $builder = $db->table('pegawai_pw p')
            ->select('p.nip, p.nama, COALESCE(s.nama_skpd, p.skpd) AS nama_skpd, p.nama_bank, p.no_rekening, p.nama_rekening, p.no_hp')
            ->join('skpd s', 's.id_skpd = p.idskpd', 'left')
            ->where('p.status_aktif', 'Aktif')
            ->orderBy('nama_skpd', 'ASC')
            ->orderBy('p.nama', 'ASC');

        $reqSkpd = (int) ($this->request->getGet('skpd_id') ?: 0);
        if ($this->isSuper) {
            if ($reqSkpd > 0) {
                $builder->where('p.idskpd', $reqSkpd);
            }
        } elseif ($this->isKoordinator) {
            if ($reqSkpd > 0 && $this->canAccessSkpd($reqSkpd)) {
                $builder->where('p.idskpd', $reqSkpd);
            } elseif (! empty($this->allowedSkpdIds)) {
                $builder->whereIn('p.idskpd', $this->allowedSkpdIds);
            } else {
                $builder->where('p.idskpd', $this->userSkpdId);
            }
        } else {
            $builder->where('p.idskpd', $this->userSkpdId);
        }

        $rows    = $builder->get()->getResultArray();
        $headers = ['NO', 'NIP', 'NAMA', 'SKPD', 'NAMA_BANK', 'NO_REKENING', 'NAMA_REKENING', 'NO_HP', 'ALASAN_PERUBAHAN'];

        $colName = static function (int $idx): string {
            $s = '';
            $n = $idx + 1;
            while ($n > 0) {
                $m = ($n - 1) % 26;
                $s = chr(65 + $m) . $s;
                $n = intdiv($n - $m, 26);
            }
            return $s;
        };

        $buildRowXml = static function (int $rNum, array $vals) use ($colName): string {
            $xml = '<row r="' . $rNum . '">';
            foreach ($vals as $i => $v) {
                $ref = $colName($i) . $rNum;
                $xml .= '<c r="' . $ref . '" t="inlineStr"><is><t>' . htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</t></is></c>';
            }
            return $xml . '</row>';
        };

        $rowsXml = $buildRowXml(1, $headers);
        if (empty($rows)) {
            $rowsXml .= $buildRowXml(2, ['1', '199001012025211001', 'CONTOH NAMA PEGAWAI', 'SKPD CONTOH', 'BANK KALSEL', '0010001234567', 'CONTOH NAMA PEGAWAI', '081234567890', 'Aktivasi rekening baru']);
        } else {
            $no = 1;
            foreach ($rows as $r) {
                $rowsXml .= $buildRowXml($no + 1, [
                    (string) $no,
                    (string) ($r['nip'] ?? ''),
                    (string) ($r['nama'] ?? ''),
                    (string) ($r['nama_skpd'] ?? ''),
                    (string) (($r['nama_bank'] ?? '') ?: 'BANK KALSEL'),
                    (string) ($r['no_rekening'] ?? ''),
                    (string) (($r['nama_rekening'] ?? '') ?: ($r['nama'] ?? '')),
                    (string) ($r['no_hp'] ?? ''),
                    '',
                ]);
                $no++;
            }
        }

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . '</worksheet>';

        $tmpFile = tempnam(sys_get_temp_dir(), 'tpl_rek_') . '.xlsx';
        $zip     = new \ZipArchive();
        $zip->open($tmpFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Update_Rekening" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        $bytes = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="Template_Update_Rekening_PW_' . date('Ymd') . '.xlsx"')
            ->setBody($bytes);
    }

    /**
     * Proses Batch Update Rekening Bank Pegawai via Excel (.xlsx) oleh Operator SKPD / Admin.
     */
    public function importRekeningExcel()
    {
        if (! $this->can('edit', 'pegawai')) {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Anda tidak memiliki izin memperbarui data rekening pegawai.');
        }

        $file = $this->request->getFile('rekening_excel_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->to('/pegawai')->with('error', 'Harap pilih berkas Excel (.xlsx) yang valid.');
        }

        if (strtolower((string) $file->getClientExtension()) !== 'xlsx') {
            return redirect()->to('/pegawai')->with('error', 'Format berkas harus Microsoft Excel (.xlsx) sesuai template resmi.');
        }

        $defaultAlasan = trim((string) $this->request->getPost('default_alasan')) ?: 'Update batch rekening via Excel oleh Operator/Admin';

        $tmpDir = WRITEPATH . 'uploads';
        if (! is_dir($tmpDir)) {
            @mkdir($tmpDir, 0775, true);
        }
        $tmpName = $file->getRandomName();
        $file->move($tmpDir, $tmpName);
        $fullPath = $tmpDir . DIRECTORY_SEPARATOR . $tmpName;

        try {
            @set_time_limit(180);
            $importer = new PegawaiExcelImporter();
            $rows     = $importer->parseXlsx($fullPath);
            @unlink($fullPath);

            if (empty($rows)) {
                return redirect()->to('/pegawai')->with('error', 'Berkas Excel kosong atau tidak memiliki baris data.');
            }

            $pegawaiModel = new PegawaiModel();
            $logModel     = new \App\Models\BankAccountLogModel();
            $skpdModel    = new SkpdModel();
            $skpdNames    = [];
            foreach ($skpdModel->findAll() as $sr) {
                $skpdNames[(int) $sr['id_skpd']] = (string) $sr['nama_skpd'];
            }

            $updated   = 0;
            $unchanged = 0;
            $notFound  = 0;
            $denied    = 0;

            foreach ($rows as $row) {
                $nip = preg_replace('/\D/', '', (string) ($row['NIP'] ?? ($row['NIP_PPPK'] ?? '')));
                if ($nip === '' || strlen($nip) < 10) {
                    continue;
                }

                $emp = $pegawaiModel->where('nip', $nip)->first();
                if (! $emp) {
                    $notFound++;
                    continue;
                }

                $empSkpdId = (int) ($emp['idskpd'] ?? 0);
                if (! $this->canAccessSkpd($empSkpdId)) {
                    $denied++;
                    continue;
                }

                if (! $this->isSuper && ($emp['status_aktif'] ?? '') === 'Pensiun/BUP') {
                    $unchanged++;
                    continue;
                }

                $rawRek = trim((string) ($row['NO_REKENING'] ?? ($row['NO_REK'] ?? '')));
                $newRek = preg_replace('/[^0-9A-Za-z]/', '', $rawRek);
                if ($newRek === '') {
                    $unchanged++;
                    continue;
                }

                $newBank = strtoupper(trim((string) ($row['NAMA_BANK'] ?? ''))) ?: ((string) ($emp['nama_bank'] ?: 'BANK KALSEL'));
                $newNama = trim((string) ($row['NAMA_REKENING'] ?? '')) ?: ((string) ($emp['nama_rekening'] ?: $emp['nama']));
                $newHp   = trim((string) ($row['NO_HP'] ?? ($row['NO_WA'] ?? '')));
                $alasan  = trim((string) ($row['ALASAN_PERUBAHAN'] ?? '')) ?: $defaultAlasan;

                $oldRek  = trim((string) ($emp['no_rekening'] ?? ''));
                $oldBank = trim((string) ($emp['nama_bank'] ?? ''));
                $oldNama = trim((string) ($emp['nama_rekening'] ?? ''));
                $oldHp   = trim((string) ($emp['no_hp'] ?? ''));

                $updPayload = [];
                if ($newRek !== $oldRek) {
                    $updPayload['no_rekening'] = $newRek;
                }
                if ($newBank !== $oldBank) {
                    $updPayload['nama_bank'] = $newBank;
                }
                if ($newNama !== $oldNama) {
                    $updPayload['nama_rekening'] = $newNama;
                }
                if ($newHp !== '' && $newHp !== $oldHp) {
                    $updPayload['no_hp'] = $newHp;
                }

                if (empty($updPayload)) {
                    $unchanged++;
                    continue;
                }

                $updPayload['updated_at'] = date('Y-m-d H:i:s');
                $pegawaiModel->update((int) $emp['id'], $updPayload);

                if ($oldRek !== '' && $newRek !== $oldRek) {
                    $logModel->insert([
                        'employee_id'         => (int) $emp['id'],
                        'nip'                 => (string) $emp['nip'],
                        'nama'                => (string) $emp['nama'],
                        'skpd_id'             => $empSkpdId,
                        'nama_skpd'           => $skpdNames[$empSkpdId] ?? (string) ($emp['skpd'] ?? ''),
                        'bank_lama'           => $oldBank ?: 'BANK KALSEL',
                        'no_rek_lama'         => $oldRek,
                        'nama_rek_lama'       => $oldNama ?: (string) $emp['nama'],
                        'bank_baru'           => $newBank,
                        'no_rek_baru'         => $newRek,
                        'nama_rek_baru'       => $newNama,
                        'alasan'              => $alasan,
                        'file_buku_tabungan'  => null,
                        'changed_by_user_id'  => (int) ($this->session->get('user_id') ?? 0),
                        'changed_by_username' => (string) ($this->session->get('username') ?? 'system'),
                        'ip_address'          => (string) $this->request->getIPAddress(),
                        'created_at'          => date('Y-m-d H:i:s'),
                    ]);
                }

                $updated++;
            }

            AuditLogger::log(
                'IMPORT_REKENING_EXCEL',
                "Batch update rekening Excel: diperbarui={$updated}, tidak berubah={$unchanged}, tidak ditemukan={$notFound}, ditolak_skpd={$denied}",
                'pegawai_pw'
            );

            $msg = "Update Rekening Excel selesai! <strong>{$updated} pegawai diperbarui</strong>"
                . ($unchanged > 0 ? ", {$unchanged} dilewati (tidak berubah/kosong)" : '')
                . ($notFound > 0 ? ", {$notFound} NIP tidak ditemukan" : '')
                . ($denied > 0 ? ", {$denied} ditolak (di luar SKPD Anda)" : '') . '.';

            return redirect()->to('/pegawai')->with('success', $msg);
        } catch (\Throwable $e) {
            @unlink($fullPath);
            return redirect()->to('/pegawai')->with('error', 'Gagal memproses Excel rekening: ' . $e->getMessage());
        }
    }

    /**
     * Upload & Update Batch NIK (+ Opsional NPWP = NIK) berdasarkan NIP via CSV/XLSX.
     */
    public function importNikNpwp()
    {
        if (! $this->isSuper && ($this->currentUser['role'] ?? '') !== 'admin') {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Hanya Superadmin / Admin BPKAD yang dapat memperbarui NIK & NPWP massal.');
        }

        $file = $this->request->getFile('nik_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->to('/pegawai')->with('error', 'Harap pilih berkas CSV (.csv) atau Excel (.xlsx) yang valid.');
        }

        $ext = strtolower((string) $file->getClientExtension());
        if (! in_array($ext, ['csv', 'xlsx'], true)) {
            return redirect()->to('/pegawai')->with('error', 'Format berkas harus .csv (misal: daftar_nik_npwp_pegawai.csv) atau .xlsx.');
        }

        $syncNpwp     = $this->request->getPost('sync_npwp_with_nik') === '1';
        $onlyEmptyNik = $this->request->getPost('only_empty_nik') === '1';

        $tmpDir = WRITEPATH . 'uploads';
        if (! is_dir($tmpDir)) {
            @mkdir($tmpDir, 0775, true);
        }
        $tmpName  = $file->getRandomName();
        $file->move($tmpDir, $tmpName);
        $fullPath = $tmpDir . DIRECTORY_SEPARATOR . $tmpName;

        try {
            @set_time_limit(180);
            $rows = [];

            if ($ext === 'xlsx') {
                $importer = new PegawaiExcelImporter();
                $rows     = $importer->parseXlsx($fullPath);
            } else {
                $fh = fopen($fullPath, 'r');
                if (! $fh) {
                    throw new \RuntimeException('Tidak dapat membaca berkas CSV.');
                }
                $firstLine = fgets($fh);
                if ($firstLine === false) {
                    fclose($fh);
                    throw new \RuntimeException('Berkas CSV kosong.');
                }
                $firstLine = preg_replace('/^\xEF\xBB\xBF/', '', $firstLine);
                $delim     = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';
                rewind($fh);

                $headerRow = fgetcsv($fh, 0, $delim);
                if (! is_array($headerRow)) {
                    fclose($fh);
                    throw new \RuntimeException('Header CSV tidak valid.');
                }
                $headers = [];
                foreach ($headerRow as $idx => $h) {
                    $hClean = preg_replace('/^\xEF\xBB\xBF/', '', (string) $h);
                    $hNorm  = strtoupper(trim(preg_replace('/[^A-Za-z0-9]+/', '_', $hClean), '_'));
                    $headers[$idx] = $hNorm;
                }

                while (($csvRow = fgetcsv($fh, 0, $delim)) !== false) {
                    if (! is_array($csvRow) || (count($csvRow) === 1 && trim((string) $csvRow[0]) === '')) {
                        continue;
                    }
                    $assoc = [];
                    foreach ($headers as $idx => $hKey) {
                        if ($hKey !== '') {
                            $assoc[$hKey] = $csvRow[$idx] ?? '';
                        }
                    }
                    $rows[] = $assoc;
                }
                fclose($fh);
            }

            if (empty($rows)) {
                return redirect()->to('/pegawai')->with('error', 'Berkas kosong atau tidak memiliki baris data yang dapat dibaca.');
            }

            $db      = \Config\Database::connect();
            $dbRows  = $db->table('pegawai_pw')->select('id, nip, nik, npwp')->get()->getResultArray();
            $byNip   = [];
            foreach ($dbRows as $er) {
                $k = preg_replace('/\D/', '', (string) ($er['nip'] ?? ''));
                if ($k !== '') {
                    $byNip[$k] = $er;
                }
            }

            $deduped   = [];
            $invalid   = 0;
            foreach ($rows as $row) {
                $nip = preg_replace('/\D/', '', (string) ($row['NIP'] ?? ($row['NIP_PPPK'] ?? '')));
                $nik = preg_replace('/\D/', '', (string) ($row['NIK'] ?? ($row['NIK_KTP'] ?? '')));
                if ($nip === '' || strlen($nip) < 10 || $nik === '' || strlen($nik) < 12) {
                    $invalid++;
                    continue;
                }
                $npwpCsv = preg_replace('/\D/', '', (string) ($row['NPWP'] ?? ''));
                $deduped[$nip] = [
                    'nip'  => $nip,
                    'nik'  => $nik,
                    'npwp' => $npwpCsv,
                ];
            }

            $updates   = [];
            $unchanged = 0;
            $skipped   = 0;
            $notFound  = 0;

            foreach ($deduped as $nip => $item) {
                if (! isset($byNip[$nip])) {
                    $notFound++;
                    continue;
                }

                $emp     = $byNip[$nip];
                $oldNik  = preg_replace('/\D/', '', (string) ($emp['nik'] ?? ''));
                $oldNpwp = preg_replace('/\D/', '', (string) ($emp['npwp'] ?? ''));

                if ($onlyEmptyNik && $oldNik !== '') {
                    $skipped++;
                    continue;
                }

                $newNik  = $item['nik'];
                $newNpwp = $syncNpwp
                    ? $newNik
                    : ($item['npwp'] !== '' ? $item['npwp'] : (string) ($emp['npwp'] ?? ''));

                if ($oldNik === $newNik && (! $syncNpwp || $oldNpwp === $newNpwp) && ($item['npwp'] === '' || $oldNpwp === $newNpwp)) {
                    $unchanged++;
                    continue;
                }

                $updates[] = [
                    'id'   => (int) $emp['id'],
                    'nik'  => $newNik,
                    'npwp' => $newNpwp,
                ];
            }

            if (! empty($updates)) {
                $db->transStart();
                foreach (array_chunk($updates, 500) as $chunk) {
                    $db->table('pegawai_pw')->updateBatch($chunk, 'id');
                }
                $db->transComplete();
                if ($db->transStatus() === false) {
                    throw new \RuntimeException('Transaksi database gagal saat menyimpan batch NIK/NPWP.');
                }
            }

            $updatedCount = count($updates);
            AuditLogger::log(
                'IMPORT_NIK_NPWP',
                "Upload batch NIK/NPWP ({$ext}): diperbarui={$updatedCount}, tidak_berubah={$unchanged}, dilewati={$skipped}, tidak_ditemukan={$notFound}, invalid={$invalid}",
                'pegawai_pw'
            );

            $msg = "Update NIK &amp; NPWP selesai! <strong>{$updatedCount} pegawai diperbarui</strong>"
                . ($unchanged > 0 ? ", {$unchanged} sudah sama" : '')
                . ($skipped > 0 ? ", {$skipped} dilewati (NIK sudah terisi)" : '')
                . ($notFound > 0 ? ", {$notFound} NIP tidak ditemukan di database ini" : '')
                . ($invalid > 0 ? ", {$invalid} baris diabaikan (format NIP/NIK tidak lengkap)" : '') . '.';

            return redirect()->to('/pegawai')->with('success', $msg);
        } catch (\Throwable $e) {
            return redirect()->to('/pegawai')->with('error', 'Gagal memproses file NIK/NPWP: ' . $e->getMessage());
        } finally {
            @unlink($fullPath);
        }
    }

    /**
     * Dashboard & Laporan Analitik Kepegawaian (SDM PPPK-PW).
     */
    public function laporan()
    {
        if (! $this->canAccess('laporan-pegawai') && ! $this->canAccess('pegawai')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin membuka Laporan Kepegawaian.');
        }

        $skpdId = $this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== ''
            ? (int) $this->request->getGet('skpd_id')
            : null;
        $sumberDana = trim((string) $this->request->getGet('sumber_dana')) ?: null;
        if ($sumberDana !== null && ! in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $sumberDana = null;
        }

        if (! $this->isSuper && ! $this->isKoordinator) {
            $skpdId = (int) $this->userSkpdId;
        }

        $scopedIds = $this->allowedSkpdIds;
        $data      = $this->getLaporanData($skpdId, $scopedIds, $sumberDana);

        return $this->render('pegawai/laporan', array_merge($data, [
            'title'              => 'Dashboard & Laporan Data Pegawai PPPK-PW',
            'activeMenu'         => 'laporan-pegawai',
            'skpdList'           => $this->getScopedSkpdDropdown(),
            'selectedSkpd'       => $skpdId,
            'selectedSumberDana' => $sumberDana,
        ]));
    }

    /**
     * Cetak Laporan Profil Kepegawaian Format A4 Landscape Resmi.
     */
    public function printLaporan()
    {
        if (! $this->canAccess('laporan-pegawai') && ! $this->canAccess('pegawai')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }
        if (! $this->can('export', 'laporan-pegawai')) {
            return redirect()->to('/pegawai/laporan')->with('error', 'Akses ditolak: Anda tidak memiliki izin mencetak Laporan SDM.');
        }

        $skpdId = $this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== ''
            ? (int) $this->request->getGet('skpd_id')
            : null;
        $sumberDana = trim((string) $this->request->getGet('sumber_dana')) ?: null;
        if ($sumberDana !== null && ! in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $sumberDana = null;
        }

        if (! $this->isSuper && ! $this->isKoordinator) {
            $skpdId = (int) $this->userSkpdId;
        }

        $scopedIds = $this->allowedSkpdIds;
        $data      = $this->getLaporanData($skpdId, $scopedIds, $sumberDana);

        $repModel = new \App\Models\ReportSettingModel();
        $rep      = $repModel->getBySkpd($skpdId ?: 0);

        return view('pegawai/print_laporan', array_merge($data, [
            'reportSetting'      => $rep,
            'selectedSkpd'       => $skpdId,
            'selectedSumberDana' => $sumberDana,
            'sysSettings'        => $this->sysSettings,
        ]));
    }

    /**
     * Ekspor Rekapitulasi Demografi Pegawai per SKPD ke Excel (.xls).
     */
    public function exportLaporanExcel()
    {
        if (! $this->canAccess('laporan-pegawai') && ! $this->canAccess('pegawai')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }
        if (! $this->can('export', 'laporan-pegawai')) {
            return redirect()->to('/pegawai/laporan')->with('error', 'Akses ditolak: Anda tidak memiliki izin mengekspor Laporan SDM.');
        }

        $skpdId = $this->request->getGet('skpd_id') !== null && $this->request->getGet('skpd_id') !== ''
            ? (int) $this->request->getGet('skpd_id')
            : null;
        $sumberDana = trim((string) $this->request->getGet('sumber_dana')) ?: null;
        if ($sumberDana !== null && ! in_array($sumberDana, ['APBD', 'BLUD'], true)) {
            $sumberDana = null;
        }

        if (! $this->isSuper && ! $this->isKoordinator) {
            $skpdId = (int) $this->userSkpdId;
        }

        $scopedIds = $this->allowedSkpdIds;
        $data      = $this->getLaporanData($skpdId, $scopedIds, $sumberDana);

        $filename = 'Laporan_Demografi_Pegawai_PW_' . date('Ymd_His') . '.xls';
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody(view('pegawai/export_laporan_excel', $data));
    }

    /**
     * Mengumpulkan metrik demografi, pendidikan, usia, dan rekapitulasi SKPD.
     */
    protected function getLaporanData(?int $skpdId = null, ?array $scopedSkpdIds = null, ?string $sumberDana = null): array
    {
        $db = \Config\Database::connect();

        // Kondisi WHERE untuk pegawai
        $wherePeg  = " WHERE 1=1";
        $pegParams = [];
        if ($skpdId) {
            $wherePeg   .= " AND p.idskpd = ?";
            $pegParams[] = $skpdId;
        } elseif (! empty($scopedSkpdIds)) {
            $ph        = implode(',', array_fill(0, count($scopedSkpdIds), '?'));
            $wherePeg .= " AND p.idskpd IN ({$ph})";
            $pegParams = array_merge($pegParams, $scopedSkpdIds);
        }
        if ($sumberDana) {
            $wherePeg   .= " AND p.sumber_dana = ?";
            $pegParams[] = $sumberDana;
        }

        // 1. Ringkasan Makro Kepegawaian
        $macroSql = "
            SELECT
                COUNT(*) AS total_terdaftar,
                SUM(CASE WHEN p.status_aktif = 'Aktif' THEN 1 ELSE 0 END) AS total_aktif,
                SUM(CASE WHEN p.status_aktif = 'Pensiun/BUP' THEN 1 ELSE 0 END) AS total_pensiun,
                SUM(CASE WHEN p.status_aktif NOT IN ('Aktif', 'Pensiun/BUP') THEN 1 ELSE 0 END) AS total_nonaktif,
                SUM(CASE WHEN UPPER(p.jk) LIKE '%LAKI%' AND p.status_aktif = 'Aktif' THEN 1 ELSE 0 END) AS total_laki,
                SUM(CASE WHEN UPPER(p.jk) LIKE '%PEREMPUAN%' AND p.status_aktif = 'Aktif' THEN 1 ELSE 0 END) AS total_perempuan,
                SUM(CASE WHEN p.no_rekening IS NOT NULL AND TRIM(p.no_rekening) != '' AND p.status_aktif = 'Aktif' THEN 1 ELSE 0 END) AS total_rek,
                SUM(CASE WHEN p.npwp IS NOT NULL AND TRIM(p.npwp) != '' AND p.status_aktif = 'Aktif' THEN 1 ELSE 0 END) AS total_npwp,
                SUM(CASE WHEN p.no_bpjs IS NOT NULL AND TRIM(p.no_bpjs) != '' AND p.status_aktif = 'Aktif' THEN 1 ELSE 0 END) AS total_bpjs,
                SUM(CASE WHEN p.no_hp IS NOT NULL AND TRIM(p.no_hp) != '' AND p.status_aktif = 'Aktif' THEN 1 ELSE 0 END) AS total_hp,
                SUM(CASE WHEN p.sumber_dana = 'APBD' AND p.status_aktif = 'Aktif' THEN 1 ELSE 0 END) AS total_apbd,
                SUM(CASE WHEN p.sumber_dana = 'BLUD' AND p.status_aktif = 'Aktif' THEN 1 ELSE 0 END) AS total_blud,
                COALESCE(SUM(CASE WHEN p.sumber_dana = 'APBD' AND p.status_aktif = 'Aktif' THEN p.gapok ELSE 0 END), 0) AS sum_gapok_apbd,
                COALESCE(SUM(CASE WHEN p.sumber_dana = 'BLUD' AND p.status_aktif = 'Aktif' THEN p.gapok ELSE 0 END), 0) AS sum_gapok_blud,
                COALESCE(SUM(CASE WHEN p.status_aktif = 'Aktif' THEN p.gapok ELSE 0 END), 0) AS sum_gapok,
                COALESCE(SUM(CASE WHEN p.status_aktif = 'Aktif' THEN p.tunjangan ELSE 0 END), 0) AS sum_tunjangan,
                COALESCE(SUM(CASE WHEN p.status_aktif = 'Aktif' THEN p.pajak + p.iwp + p.potongan ELSE 0 END), 0) AS sum_potongan,
                COALESCE(SUM(CASE WHEN p.status_aktif = 'Aktif' THEN (p.gapok + p.tunjangan - p.pajak - p.iwp - p.potongan) ELSE 0 END), 0) AS sum_netto,
                COALESCE(AVG(CASE WHEN p.status_aktif = 'Aktif' THEN (p.gapok + p.tunjangan - p.pajak - p.iwp - p.potongan) ELSE NULL END), 0) AS avg_netto
            FROM pegawai_pw p
            {$wherePeg}
        ";
        $macro = $db->query($macroSql, $pegParams)->getRowArray();

        // 2. Distribusi Jenjang Pendidikan
        $eduSql = "
            SELECT 
                CASE 
                    WHEN p.tk_ijazah IN ('S-1', 'S1', 'D-IV', 'DIV') THEN 'S-1 / D-IV (Sarjana)'
                    WHEN p.tk_ijazah IN ('D-III', 'D3') THEN 'D-III (Diploma Tiga)'
                    WHEN p.tk_ijazah IN ('SMA/SMK', 'SMA', 'SMK') THEN 'SMA / SMK / Sederajat'
                    WHEN p.tk_ijazah IN ('SMP') THEN 'SMP / Sederajat'
                    WHEN p.tk_ijazah IN ('SD') THEN 'SD / Sederajat'
                    WHEN p.tk_ijazah IN ('S-2', 'S2') THEN 'S-2 (Magister)'
                    ELSE 'Lainnya / Non-Formal'
                END AS jenjang,
                COUNT(*) AS total
            FROM pegawai_pw p
            {$wherePeg} AND p.status_aktif = 'Aktif'
            GROUP BY jenjang
            ORDER BY total DESC
        ";
        $eduRows = $db->query($eduSql, $pegParams)->getResultArray();

        // 3. Distribusi Kelompok Usia
        $ageSql = "
            SELECT 
                CASE 
                    WHEN TIMESTAMPDIFF(YEAR, p.tgl_lahir, CURDATE()) < 30 THEN '< 30 Tahun (Muda)'
                    WHEN TIMESTAMPDIFF(YEAR, p.tgl_lahir, CURDATE()) BETWEEN 30 AND 39 THEN '30 - 39 Tahun (Produktif Awal)'
                    WHEN TIMESTAMPDIFF(YEAR, p.tgl_lahir, CURDATE()) BETWEEN 40 AND 49 THEN '40 - 49 Tahun (Produktif Madya)'
                    WHEN TIMESTAMPDIFF(YEAR, p.tgl_lahir, CURDATE()) BETWEEN 50 AND 57 THEN '50 - 57 Tahun (Senior)'
                    ELSE '>= 58 Tahun (Pra-Pensiun / BUP)'
                END AS kelompok_usia,
                COUNT(*) AS total
            FROM pegawai_pw p
            {$wherePeg} AND p.status_aktif = 'Aktif' AND p.tgl_lahir IS NOT NULL
            GROUP BY kelompok_usia
            ORDER BY FIELD(kelompok_usia, '< 30 Tahun (Muda)', '30 - 39 Tahun (Produktif Awal)', '40 - 49 Tahun (Produktif Madya)', '50 - 57 Tahun (Senior)', '>= 58 Tahun (Pra-Pensiun / BUP)')
        ";
        $ageRows = $db->query($ageSql, $pegParams)->getResultArray();

        // 4. Rekapitulasi per SKPD
        $skpdWhere  = " WHERE 1=1";
        $skpdParams = [];
        $joinPegCond = "p.idskpd = s.id_skpd AND p.status_aktif = 'Aktif'";
        if ($sumberDana) {
            $joinPegCond .= " AND p.sumber_dana = ?";
            $skpdParams[] = $sumberDana;
        }
        if ($skpdId) {
            $skpdWhere   .= " AND s.id_skpd = ?";
            $skpdParams[] = $skpdId;
        } elseif (! empty($scopedSkpdIds)) {
            $ph          = implode(',', array_fill(0, count($scopedSkpdIds), '?'));
            $skpdWhere  .= " AND s.id_skpd IN ({$ph})";
            $skpdParams  = array_merge($skpdParams, $scopedSkpdIds);
        }

        $skpdSummarySql = "
            SELECT 
                s.id_skpd, s.kode_skpd, s.nama_skpd, s.sumber_dana,
                COUNT(p.id) AS total_pegawai,
                SUM(CASE WHEN UPPER(p.jk) LIKE '%LAKI%' THEN 1 ELSE 0 END) AS laki,
                SUM(CASE WHEN UPPER(p.jk) LIKE '%PEREMPUAN%' THEN 1 ELSE 0 END) AS perempuan,
                SUM(CASE WHEN p.tk_ijazah IN ('S-1', 'S1', 'D-IV', 'DIV', 'S-2', 'S2') THEN 1 ELSE 0 END) AS s1,
                SUM(CASE WHEN p.tk_ijazah IN ('D-III', 'D3', 'D-II', 'D-I') THEN 1 ELSE 0 END) AS d3,
                SUM(CASE WHEN p.tk_ijazah IN ('SMA/SMK', 'SMA', 'SMK') THEN 1 ELSE 0 END) AS sma,
                SUM(CASE WHEN p.tk_ijazah IN ('SMP', 'SD') OR p.tk_ijazah NOT IN ('S-1', 'S1', 'D-IV', 'DIV', 'S-2', 'S2', 'D-III', 'D3', 'D-II', 'D-I', 'SMA/SMK', 'SMA', 'SMK') THEN 1 ELSE 0 END) AS lain,
                SUM(CASE WHEN p.no_rekening IS NOT NULL AND TRIM(p.no_rekening) != '' THEN 1 ELSE 0 END) AS rek_ok,
                SUM(CASE WHEN p.npwp IS NOT NULL AND TRIM(p.npwp) != '' THEN 1 ELSE 0 END) AS npwp_ok,
                SUM(CASE WHEN p.no_bpjs IS NOT NULL AND TRIM(p.no_bpjs) != '' THEN 1 ELSE 0 END) AS bpjs_ok,
                SUM(CASE WHEN p.no_hp IS NOT NULL AND TRIM(p.no_hp) != '' THEN 1 ELSE 0 END) AS hp_ok,
                COALESCE(SUM(p.gapok), 0) AS total_gapok,
                COALESCE(SUM(p.gapok + p.tunjangan - p.pajak - p.iwp - p.potongan), 0) AS total_netto
            FROM skpd s
            LEFT JOIN pegawai_pw p ON {$joinPegCond}
            {$skpdWhere}
            GROUP BY s.id_skpd, s.kode_skpd, s.nama_skpd, s.sumber_dana
            HAVING total_pegawai > 0
            ORDER BY total_pegawai DESC, s.nama_skpd ASC
        ";
        $skpdRows = $db->query($skpdSummarySql, $skpdParams)->getResultArray();

        // 5. Top 10 SKPD
        $topSkpd = array_slice($skpdRows, 0, 10);

        return [
            'macro'       => $macro,
            'eduRows'     => $eduRows,
            'ageRows'     => $ageRows,
            'skpdRows'    => $skpdRows,
            'topSkpd'     => $topSkpd,
            'totalActive' => (int) ($macro['total_aktif'] ?? 0),
        ];
    }

    /**
     * Halaman Khusus Admin / Superadmin: Koreksi NIP Pegawai & Riwayat Log Perubahan.
     */
    public function koreksiNipIndex()
    {
        if (! $this->isSuper) {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Fitur Koreksi NIP hanya dapat diakses oleh Admin / Superadmin.');
        }

        $pegModel       = new PegawaiModel();
        $skpdModel      = new SkpdModel();
        $changeLogModel = new NipChangeLogModel();

        $selectedId   = (int) ($this->request->getGet('id') ?: 0);
        $searchLog    = trim((string) $this->request->getGet('q_log')) ?: null;
        $selectedEmp  = null;
        $realisasiEmp = null;

        if ($selectedId > 0) {
            $selectedEmp = $pegModel->find($selectedId);
            if ($selectedEmp) {
                $skpdRow                  = $skpdModel->find((int) $selectedEmp['idskpd']);
                $selectedEmp['nama_skpd'] = $skpdRow['nama_skpd'] ?? $selectedEmp['skpd'];
                $realisasiEmp             = $this->getRealisasiSummary($selectedId);
            }
        }

        $logs = $changeLogModel->getLogs($searchLog, 20);

        return $this->render('pegawai/koreksi_nip', [
            'title'        => 'Koreksi NIP Pegawai (Otoritas Khusus Admin)',
            'activeMenu'   => 'koreksi-nip',
            'selectedEmp'  => $selectedEmp,
            'realisasiEmp' => $realisasiEmp,
            'logs'         => $logs,
            'pager'        => $changeLogModel->pager,
            'searchLog'    => $searchLog,
            'allSkpdList'  => $skpdModel->getOrderedForDropdown(),
        ]);
    }

    /**
     * AJAX Endpoint: Cek ringkasan riwayat realisasi belanja pegawai.
     */
    public function cekRealisasiJson(int $employeeId)
    {
        if (! $this->isSuper) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Akses ditolak']);
        }

        $pegModel = new PegawaiModel();
        $emp      = $pegModel->find($employeeId);
        if (! $emp) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Pegawai tidak ditemukan']);
        }

        $summary = $this->getRealisasiSummary($employeeId);
        return $this->response->setJSON([
            'employee'  => [
                'id'      => (int) $emp['id'],
                'nama'    => $emp['nama'],
                'nip'     => $emp['nip'],
                'skpd'    => $emp['skpd'],
                'jabatan' => $emp['jabatan'],
            ],
            'realisasi' => $summary,
        ]);
    }

    /**
     * Proses Pembaruan / Koreksi NIP Pegawai (Admin / Superadmin Only).
     */
    public function updateNip()
    {
        if (! $this->isSuper) {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak: Hanya Admin / Superadmin yang dapat melakukan koreksi NIP.');
        }

        $id       = (int) $this->request->getPost('id');
        $nipBaru  = preg_replace('/\s+/', '', (string) $this->request->getPost('nip_baru'));
        $noSkBkn  = trim((string) $this->request->getPost('no_sk_bkn'));
        $tglSkBkn = trim((string) $this->request->getPost('tgl_sk_bkn')) ?: null;
        $alasan   = trim((string) $this->request->getPost('alasan'));

        if ($id <= 0 || $nipBaru === '' || $noSkBkn === '' || $alasan === '') {
            return redirect()->back()->withInput()->with('error', 'Semua kolom bertanda bintang (Pegawai, NIP Baru, Nomor SK BKN, dan Alasan) wajib diisi.');
        }

        $pegModel = new PegawaiModel();
        $emp      = $pegModel->find($id);
        if (! $emp) {
            return redirect()->back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        $nipLama = (string) $emp['nip'];
        if ($nipLama === $nipBaru) {
            return redirect()->back()->withInput()->with('error', 'NIP Baru tidak boleh sama persis dengan NIP saat ini.');
        }

        // Cek duplikasi NIP pada pegawai lain
        $duplicate = $pegModel->where('nip', $nipBaru)->where('id !=', $id)->first();
        if ($duplicate) {
            return redirect()->back()->withInput()->with('error', "NIP {$nipBaru} sudah digunakan oleh pegawai lain: {$duplicate['nama']} (SKPD: {$duplicate['skpd']}).");
        }

        // Upload berkas bukti SK jika diunggah
        $uploadedSkNip = null;
        $fileSk        = $this->request->getFile('berkas_sk_nip');
        if ($fileSk && $fileSk->isValid() && ! $fileSk->hasMoved()) {
            $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
            if (! in_array($fileSk->getMimeType(), $allowedMimes, true)) {
                return redirect()->back()->withInput()->with('error', 'Format berkas SK tidak valid. Harap gunakan format PDF, JPG, atau PNG.');
            }
            if ($fileSk->getSizeByUnit('mb') > 10) {
                return redirect()->back()->withInput()->with('error', 'Ukuran berkas SK melebihi 10 MB.');
            }

            $uploadDir = FCPATH . 'uploads/sk_nip/';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $cleanNip      = preg_replace('/[^0-9A-Za-z]/', '', $nipBaru);
            $uploadedSkNip = 'SK_NIP_' . $cleanNip . '_' . time() . '.' . $fileSk->getExtension();
            $fileSk->move($uploadDir, $uploadedSkNip);
        }

        // Kumpulkan data riwayat realisasi belanja terkait
        $realisasi = $this->getRealisasiSummary($id);

        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Update NIP di master pegawai_pw
        $updNipData = [
            'nip'        => $nipBaru,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $jkFromNewNip = TaxCalculator::resolveGenderFromNip($nipBaru);
        if ($jkFromNewNip !== null) {
            $updNipData['jk'] = $jkFromNewNip;
        }
        $db->table('pegawai_pw')->where('id', $id)->update($updNipData);

        // 2. Update riwayat mutasi
        $db->table('riwayat_mutasi_pegawai')->where('pegawai_id', $id)->update([
            'nip' => $nipBaru,
        ]);

        // 3. Update bank account logs & submissions
        $db->table('bank_account_logs')->where('employee_id', $id)->update([
            'nip' => $nipBaru,
        ]);
        $db->table('bank_account_submissions')->where('employee_id', $id)->update([
            'nip' => $nipBaru,
        ]);

        // 4. Update username portal akun pegawai jika pernah dibuat
        $db->table('users')
            ->groupStart()
                ->where('username', 'portal:' . $nipLama)
                ->orWhere('username', 'portal:' . substr($nipLama, 0, 30))
            ->groupEnd()
            ->update([
                'username' => 'portal:' . substr($nipBaru, 0, 30),
            ]);

        // 5. Catat log perubahan NIP permanen
        $skpdModel = new SkpdModel();
        $skpdRow   = $skpdModel->find((int) $emp['idskpd']);
        $namaSkpd  = $skpdRow['nama_skpd'] ?? $emp['skpd'];

        (new NipChangeLogModel())->insert([
            'employee_id'              => $id,
            'nip_lama'                 => $nipLama,
            'nip_baru'                 => $nipBaru,
            'nama_pegawai'             => $emp['nama'],
            'skpd_id'                  => (int) $emp['idskpd'],
            'nama_skpd'                => $namaSkpd,
            'alasan'                   => $alasan,
            'no_sk_bkn'                => $noSkBkn,
            'tgl_sk_bkn'               => $tglSkBkn,
            'berkas_sk'                => $uploadedSkNip,
            'jumlah_realisasi_terkait' => (int) $realisasi['count'],
            'detail_realisasi'         => json_encode($realisasi['items'], JSON_UNESCAPED_UNICODE),
            'changed_by_user_id'       => (int) ($this->session->get('user_id') ?? 0),
            'changed_by_username'      => (string) ($this->session->get('username') ?? 'admin'),
            'ip_address'               => (string) $this->request->getIPAddress(),
            'created_at'               => date('Y-m-d H:i:s'),
        ]);

        // 6. Catat riwayat mutasi / perubahan administrasi
        (new MutasiModel())->insert([
            'pegawai_id'      => $id,
            'nip'             => $nipBaru,
            'nama_pegawai'    => $emp['nama'],
            'jenis_perubahan' => 'Koreksi NIP Resmi BKN',
            'dari_skpd_id'    => (int) $emp['idskpd'],
            'ke_skpd_id'      => (int) $emp['idskpd'],
            'status_sebelum'  => 'NIP Lama: ' . $nipLama,
            'status_sesudah'  => 'NIP Baru: ' . $nipBaru,
            'no_sk'           => $noSkBkn,
            'tgl_efektif'     => $tglSkBkn ?: date('Y-m-d'),
            'keterangan'      => "Koreksi NIP oleh Admin: {$alasan} (Terkait {$realisasi['count']} realisasi belanja)",
            'created_by'      => (int) $this->session->get('user_id'),
            'created_at'      => date('Y-m-d H:i:s'),
        ]);

        // 7. Catat audit trail global
        AuditLogger::log(
            'KOREKSI_NIP',
            "Koreksi NIP {$emp['nama']} dari {$nipLama} menjadi {$nipBaru}. Dasar SK: {$noSkBkn}. Realisasi belanja terkait: {$realisasi['count']}",
            'pegawai_pw',
            $id,
            ['nip' => $nipLama],
            ['nip' => $nipBaru]
        );

        $db->transComplete();

        $realisasiNote = $realisasi['count'] > 0
            ? " dan {$realisasi['count']} riwayat realisasi belanja (Rp " . number_format($realisasi['total_nominal'], 0, ',', '.') . ") tetap terjaga utuh."
            : ".";

        $redirectUrl = trim((string) $this->request->getPost('redirect_url'));
        if ($redirectUrl === '' || ! str_starts_with($redirectUrl, '/')) {
            $redirectUrl = '/pegawai/koreksi-nip';
        }

        return redirect()->to($redirectUrl)->with(
            'success',
            "NIP pegawai <strong>{$emp['nama']}</strong> berhasil diperbarui menjadi <code>{$nipBaru}</code>{$realisasiNote}"
        );
    }

    /**
     * Unduh Berkas SK BKN Koreksi NIP.
     */
    public function downloadSkNip(string $filename)
    {
        if (! $this->isSuper) {
            return redirect()->to('/pegawai')->with('error', 'Akses ditolak.');
        }

        $filename = basename($filename);
        $filepath = FCPATH . 'uploads/sk_nip/' . $filename;
        if (! is_file($filepath)) {
            return redirect()->back()->with('error', 'Berkas SK tidak ditemukan di server.');
        }

        return $this->response->download($filepath, null);
    }

    /**
     * Mengumpulkan ringkasan seluruh riwayat pembayaran gaji/THR/gaji13/susulan seorang pegawai.
     */
    protected function getRealisasiSummary(int $employeeId): array
    {
        $db           = \Config\Database::connect();
        $items        = [];
        $totalNominal = 0.0;
        $namaBulan    = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        // 1. Gaji Bulanan Rutin
        $gajiRows = $db->table('tb_payment_detail d')
            ->select('d.gaji_pokok, d.total_amount, p.month, p.year, p.payment_date, p.workflow_status, p.no_sp2d, p.tgl_sp2d')
            ->join('tb_payment p', 'p.id = d.payment_id')
            ->where('d.employee_id', $employeeId)
            ->orderBy('p.year', 'DESC')
            ->orderBy('p.month', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($gajiRows as $gr) {
            $nom           = (float) ($gr['total_amount'] ?? $gr['gaji_pokok']);
            $totalNominal += $nom;
            $m             = (int) ($gr['month'] ?? 0);
            $items[]       = [
                'kategori'  => 'Gaji Bulanan',
                'periode'   => ($namaBulan[$m] ?? "Bulan {$m}") . ' ' . $gr['year'],
                'tgl_bayar' => $gr['payment_date'],
                'nominal'   => $nom,
                'status'    => $gr['workflow_status'],
                'no_sp2d'   => $gr['no_sp2d'] ?: '-',
            ];
        }

        // 2. THR Keagamaan
        $thrRows = $db->table('tb_thr_detail d')
            ->select('d.total_amount, t.year, t.payment_date, t.workflow_status, t.no_sp2d')
            ->join('tb_thr t', 't.id = d.thr_id')
            ->where('d.employee_id', $employeeId)
            ->orderBy('t.year', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($thrRows as $tr) {
            $nom           = (float) $tr['total_amount'];
            $totalNominal += $nom;
            $items[]       = [
                'kategori'  => 'THR Keagamaan',
                'periode'   => 'Tahun ' . $tr['year'],
                'tgl_bayar' => $tr['payment_date'],
                'nominal'   => $nom,
                'status'    => $tr['workflow_status'],
                'no_sp2d'   => $tr['no_sp2d'] ?: '-',
            ];
        }

        // 3. Gaji-13
        $g13Rows = $db->table('tb_gaji13_detail d')
            ->select('d.total_amount, g.year, g.payment_date, g.workflow_status, g.no_sp2d')
            ->join('tb_gaji13 g', 'g.id = d.gaji13_id')
            ->where('d.employee_id', $employeeId)
            ->orderBy('g.year', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($g13Rows as $gr) {
            $nom           = (float) $gr['total_amount'];
            $totalNominal += $nom;
            $items[]       = [
                'kategori'  => 'Gaji Ke-13',
                'periode'   => 'Tahun ' . $gr['year'],
                'tgl_bayar' => $gr['payment_date'],
                'nominal'   => $nom,
                'status'    => $gr['workflow_status'],
                'no_sp2d'   => $gr['no_sp2d'] ?: '-',
            ];
        }

        // 4. Gaji Susulan
        $susulanRows = $db->table('tb_gaji_susulan_detail d')
            ->select('d.total_amount, d.periode_month, d.periode_year, s.created_at, s.no_sp2d')
            ->join('tb_gaji_susulan s', 's.id = d.susulan_id')
            ->where('d.employee_id', $employeeId)
            ->get()
            ->getResultArray();

        foreach ($susulanRows as $sr) {
            $nom           = (float) $sr['total_amount'];
            $totalNominal += $nom;
            $m             = (int) ($sr['periode_month'] ?? 0);
            $items[]       = [
                'kategori'  => 'Gaji Susulan',
                'periode'   => ($namaBulan[$m] ?? "Bulan {$m}") . ' ' . $sr['periode_year'],
                'tgl_bayar' => substr((string) $sr['created_at'], 0, 10),
                'nominal'   => $nom,
                'status'    => 'sp2d',
                'no_sp2d'   => $sr['no_sp2d'] ?: '-',
            ];
        }

        return [
            'count'         => count($items),
            'total_nominal' => $totalNominal,
            'items'         => $items,
        ];
    }

    /**
     * Sinkronisasi otomatis standar data kepegawaian pada tabel pegawai_pw:
     * 1. Golongan / Ruang dari Tingkat Ijazah apabila masih kosong
     * 2. Jenis Kelamin dari digit ke-4 dari belakang NIP (1 = LAKI - LAKI, 2 = PEREMPUAN)
     * 3. Potongan IWP 1% sesuai ketentuan UMR Rp 3.725.000 (<= UMR -> Rp 37.250; > UMR -> 1% Bruto)
     */
    private function syncPegawaiStandards(): void
    {
        try {
            $db = \Config\Database::connect();

            // 1. Isi Golongan / Ruang otomatis berdasarkan Tingkat Ijazah jika masih kosong
            $db->query("
                UPDATE pegawai_pw
                SET golru = CASE UPPER(TRIM(tk_ijazah))
                    WHEN 'SD'      THEN 'I'
                    WHEN 'SMP'     THEN 'IV'
                    WHEN 'SLTP'    THEN 'IV'
                    WHEN 'SMA'     THEN 'V'
                    WHEN 'SMK'     THEN 'V'
                    WHEN 'SMA/SMK' THEN 'V'
                    WHEN 'SLTA'    THEN 'V'
                    WHEN 'D-I'     THEN 'V'
                    WHEN 'D-II'    THEN 'VI'
                    WHEN 'D-III'   THEN 'VII'
                    WHEN 'D-IV'    THEN 'IX'
                    WHEN 'S-1'     THEN 'IX'
                    WHEN 'S1'      THEN 'IX'
                    WHEN 'S-2'     THEN 'X'
                    WHEN 'S2'      THEN 'X'
                    WHEN 'S-3'     THEN 'XI'
                    WHEN 'S3'      THEN 'XI'
                    ELSE golru
                END
                WHERE (golru IS NULL OR TRIM(golru) = '')
                  AND tk_ijazah IS NOT NULL AND TRIM(tk_ijazah) != ''
            ");

            // 2. Sinkronisasi Jenis Kelamin dari digit ke-4 dari belakang NIP (1 = LAKI - LAKI, 2 = PEREMPUAN)
            $db->query("
                UPDATE pegawai_pw
                SET jk = CASE SUBSTRING(TRIM(nip), -4, 1)
                    WHEN '1' THEN 'LAKI - LAKI'
                    WHEN '2' THEN 'PEREMPUAN'
                    ELSE jk
                END
                WHERE LENGTH(TRIM(nip)) >= 15
                  AND SUBSTRING(TRIM(nip), -4, 1) IN ('1', '2')
                  AND (
                    (SUBSTRING(TRIM(nip), -4, 1) = '1' AND (jk IS NULL OR jk != 'LAKI - LAKI'))
                    OR
                    (SUBSTRING(TRIM(nip), -4, 1) = '2' AND (jk IS NULL OR jk != 'PEREMPUAN'))
                  )
            ");

            // 3. Sinkronisasi IWP 1% sesuai referensi UMR & Plafon BPJS aktif
            $umrVal = TaxCalculator::getActiveUmr();
            $capVal = TaxCalculator::getActiveBpjsCap();
            $minIwp = round($umrVal * 0.01);
            $db->query(
                "UPDATE pegawai_pw
                 SET iwp = CASE
                     WHEN (COALESCE(gapok, 0) + COALESCE(tunjangan, 0)) <= ? THEN ?
                     ELSE ROUND(LEAST(COALESCE(gapok, 0) + COALESCE(tunjangan, 0), ?) * 0.01)
                 END
                 WHERE (COALESCE(gapok, 0) + COALESCE(tunjangan, 0)) > 0
                   AND (
                     ((COALESCE(gapok, 0) + COALESCE(tunjangan, 0)) <= ? AND COALESCE(iwp, 0) != ?)
                     OR
                     ((COALESCE(gapok, 0) + COALESCE(tunjangan, 0)) > ? AND COALESCE(iwp, 0) != ROUND(LEAST(COALESCE(gapok, 0) + COALESCE(tunjangan, 0), ?) * 0.01))
                   )",
                [$umrVal, $minIwp, $capVal, $umrVal, $minIwp, $umrVal, $capVal]
            );
        } catch (\Throwable $e) {
            log_message('error', 'syncPegawaiStandards error: ' . $e->getMessage());
        }
    }

    /**
     * Kumpulkan opsi dropdown terstandarisasi untuk Form Pegawai (Jabatan, Jenis Jabatan, UPT, Satker, Pendidikan).
     */
    private function getPegawaiDropdownOptions(?array $currentPegawai = null): array
    {
        $db = \Config\Database::connect();

        // 1. Daftar Jabatan
        $defaultJabatan = [
            'OPERATOR LAYANAN OPERASIONAL',
            'PENATA LAYANAN OPERASIONAL',
            'PENGELOLA LAYANAN OPERASIONAL',
            'PENGELOLA UMUM OPERASIONAL',
            'PENGADMINISTRASI PERKANTORAN',
            'PRANATA TRANTIBUM',
            'GURU AHLI PERTAMA',
            'PERAWAT AHLI PERTAMA',
            'PERAWAT TERAMPIL',
            'BIDAN AHLI PERTAMA',
            'BIDAN TERAMPIL',
            'NUTRISIONIS AHLI PERTAMA',
            'NUTRISIONIS TERAMPIL',
            'ADMINISTRATOR KESEHATAN AHLI PERTAMA',
            'DOKTER AHLI PERTAMA',
            'DOKTER GIGI AHLI PERTAMA',
            'PEREKAM MEDIS TERAMPIL',
            'ARSIPARIS TERAMPIL',
            'ARSIPARIS AHLI PERTAMA',
            'PRANATA HUMAS TERAMPIL',
            'PRANATA HUMAS AHLI PERTAMA',
            'PRANATA KOMPUTER TERAMPIL',
            'PRANATA KOMPUTER AHLI PERTAMA',
            'PENYULUH PERTANIAN AHLI PERTAMA',
        ];
        $jabRows = $db->query("SELECT DISTINCT TRIM(jabatan) AS val FROM pegawai_pw WHERE jabatan IS NOT NULL AND TRIM(jabatan) != '' ORDER BY val ASC")->getResultArray();
        $jabMap  = [];
        foreach ($defaultJabatan as $j) {
            $jabMap[mb_strtoupper($j, 'UTF-8')] = $j;
        }
        foreach ($jabRows as $r) {
            $v = trim((string) $r['val']);
            if ($v !== '' && $v !== '-') {
                $jabMap[mb_strtoupper($v, 'UTF-8')] = $v;
            }
        }
        if (! empty($currentPegawai['jabatan'])) {
            $curJ = trim((string) $currentPegawai['jabatan']);
            if ($curJ !== '') {
                $jabMap[mb_strtoupper($curJ, 'UTF-8')] = $curJ;
            }
        }
        ksort($jabMap);

        // 2. Jenis Jabatan
        $defaultJenisJabatan = ['PELAKSANA', 'FUNGSIONAL', 'TEKNIS', 'ADMINISTRASI'];
        $jjRows = $db->query("SELECT DISTINCT TRIM(jenis_jabatan) AS val FROM pegawai_pw WHERE jenis_jabatan IS NOT NULL AND TRIM(jenis_jabatan) != '' ORDER BY val ASC")->getResultArray();
        $jjMap  = [];
        foreach ($defaultJenisJabatan as $jj) {
            $jjMap[mb_strtoupper($jj, 'UTF-8')] = $jj;
        }
        foreach ($jjRows as $r) {
            $v = trim((string) $r['val']);
            if ($v !== '' && $v !== '-') {
                $jjMap[mb_strtoupper($v, 'UTF-8')] = mb_strtoupper($v, 'UTF-8');
            }
        }

        // 3. UPT / Bidang / Cabang Dinas (Global & Per SKPD)
        $uptRows   = $db->query("SELECT DISTINCT idskpd, TRIM(upt) AS val FROM pegawai_pw WHERE upt IS NOT NULL AND TRIM(upt) != '' ORDER BY val ASC")->getResultArray();
        $uptMap    = [];
        $uptBySkpd = [];
        foreach ($uptRows as $r) {
            $v   = trim((string) $r['val']);
            $sid = (int) ($r['idskpd'] ?? 0);
            if ($v === '' || $v === '-') {
                continue;
            }
            $key          = mb_strtoupper($v, 'UTF-8');
            $uptMap[$key] = $v;
            if ($sid > 0) {
                $uptBySkpd[$sid][$key] = $v;
            }
        }
        if (! empty($currentPegawai['upt'])) {
            $curU = trim((string) $currentPegawai['upt']);
            if ($curU !== '') {
                $uptMap[mb_strtoupper($curU, 'UTF-8')] = $curU;
            }
        }
        ksort($uptMap);
        foreach ($uptBySkpd as $sid => $arr) {
            ksort($arr);
            $uptBySkpd[$sid] = array_values($arr);
        }

        // 4. Satuan Kerja (Satker) (Global & Per SKPD)
        $satkerRows   = $db->query("SELECT DISTINCT idskpd, TRIM(satker) AS val FROM pegawai_pw WHERE satker IS NOT NULL AND TRIM(satker) != '' ORDER BY val ASC")->getResultArray();
        $satkerMap    = [];
        $satkerBySkpd = [];
        foreach ($satkerRows as $r) {
            $v   = ltrim(trim((string) $r['val']), '- ');
            $sid = (int) ($r['idskpd'] ?? 0);
            if ($v === '' || $v === '-') {
                continue;
            }
            $key             = mb_strtoupper($v, 'UTF-8');
            $satkerMap[$key] = $v;
            if ($sid > 0) {
                $satkerBySkpd[$sid][$key] = $v;
            }
        }
        if (! empty($currentPegawai['satker'])) {
            $curS = trim((string) $currentPegawai['satker']);
            if ($curS !== '') {
                $satkerMap[mb_strtoupper($curS, 'UTF-8')] = $curS;
            }
        }
        ksort($satkerMap);
        foreach ($satkerBySkpd as $sid => $arr) {
            ksort($arr);
            $satkerBySkpd[$sid] = array_values($arr);
        }

        // 5. Jurusan Pendidikan (nm_pendidikan)
        $pendRows = $db->query("SELECT DISTINCT TRIM(nm_pendidikan) AS val FROM pegawai_pw WHERE nm_pendidikan IS NOT NULL AND TRIM(nm_pendidikan) != '' ORDER BY val ASC")->getResultArray();
        $pendMap  = [];
        foreach ($pendRows as $r) {
            $v = trim((string) $r['val']);
            if ($v === '' || $v === '-') {
                continue;
            }
            $pendMap[mb_strtoupper($v, 'UTF-8')] = $v;
        }
        if (! empty($currentPegawai['nm_pendidikan'])) {
            $curP = trim((string) $currentPegawai['nm_pendidikan']);
            if ($curP !== '') {
                $pendMap[mb_strtoupper($curP, 'UTF-8')] = $curP;
            }
        }
        ksort($pendMap);

        $isAdminOpt  = $this->isSuper || (($this->currentUser['role'] ?? '') === 'admin');
        $scopedSid   = (int) ($currentPegawai['idskpd'] ?? $this->userSkpdId);
        $uptFinal    = $isAdminOpt ? array_values($uptMap) : ($uptBySkpd[$scopedSid] ?? []);
        $satkerFinal = $isAdminOpt ? array_values($satkerMap) : ($satkerBySkpd[$scopedSid] ?? []);
        if (! $isAdminOpt && ! empty($currentPegawai['upt'])) {
            $cu = trim((string) $currentPegawai['upt']);
            if ($cu !== '' && ! in_array($cu, $uptFinal, true)) {
                $uptFinal[] = $cu;
            }
        }
        if (! $isAdminOpt && ! empty($currentPegawai['satker'])) {
            $cs = trim((string) $currentPegawai['satker']);
            if ($cs !== '' && ! in_array($cs, $satkerFinal, true)) {
                $satkerFinal[] = $cs;
            }
        }

        return [
            'jabatanList'      => array_values($jabMap),
            'jenisJabatanList' => array_values($jjMap),
            'uptList'          => $uptFinal,
            'uptBySkpd'        => $uptBySkpd,
            'satkerList'       => $satkerFinal,
            'satkerBySkpd'     => $satkerBySkpd,
            'pendidikanList'   => array_values($pendMap),
        ];
    }

    /**
     * Koreksi entri Riwayat Perubahan Gaji (Khusus Admin / Superadmin).
     */
    public function updateGajiLog(int $logId)
    {
        $isAdmin = $this->isSuper || (($this->currentUser['role'] ?? '') === 'admin');
        if (! $isAdmin) {
            return redirect()->back()->with('error', 'Akses ditolak: Hanya Admin BPKAD / Superadmin yang dapat mengoreksi riwayat perubahan gaji.');
        }

        $db  = \Config\Database::connect();
        $log = $db->table('pegawai_gaji_logs')->where('id', $logId)->get()->getRowArray();
        if (! $log) {
            return redirect()->back()->with('error', 'Catatan riwayat gaji tidak ditemukan.');
        }

        $pegawaiId = (int) $log['pegawai_id'];
        $tmtBaru   = trim((string) $this->request->getPost('tmt_gaji')) ?: null;
        $noSkBaru  = trim((string) $this->request->getPost('no_sk_gaji')) ?: null;
        $gapokBaru = (float) ($this->request->getPost('gapok_baru') ?: 0);
        $tunjBaru  = (float) ($this->request->getPost('tunjangan_baru') ?: 0);
        $alasan    = trim((string) $this->request->getPost('alasan_perubahan')) ?: 'Koreksi riwayat gaji oleh Admin';
        $syncPeg   = $this->request->getPost('sync_to_pegawai') === '1';

        $db->table('pegawai_gaji_logs')->where('id', $logId)->update([
            'tmt_gaji'         => $tmtBaru,
            'no_sk_gaji'       => $noSkBaru,
            'gapok_baru'       => $gapokBaru,
            'tunjangan_baru'   => $tunjBaru,
            'alasan_perubahan' => $alasan,
        ]);

        if ($syncPeg) {
            $peg = (new PegawaiModel())->find($pegawaiId);
            if ($peg) {
                $calc = TaxCalculator::calculateComponents(
                    $gapokBaru,
                    $tunjBaru,
                    (string) ($peg['status_ptkp'] ?: 'TK/0'),
                    (float) ($peg['potongan'] ?? 0)
                );
                $db->table('pegawai_pw')->where('id', $pegawaiId)->update([
                    'tmt_gaji'   => $tmtBaru,
                    'no_sk_gaji' => $noSkBaru ?? ($peg['no_sk_gaji'] ?? null),
                    'gapok'      => $gapokBaru,
                    'tunjangan'  => $tunjBaru,
                    'pajak'      => $calc['pajak'],
                    'iwp'        => $calc['iwp'],
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        AuditLogger::log('KOREKSI_GAJI_LOG', "Admin mengoreksi riwayat gaji #{$logId} pegawai ID {$pegawaiId} (TMT: " . ($tmtBaru ?: '-') . ", Gapok: {$gapokBaru})", 'pegawai_gaji_logs', $logId);

        return redirect()->to('/pegawai/edit/' . $pegawaiId)->with('success', 'Catatan riwayat perubahan gaji berhasil dikoreksi' . ($syncPeg ? ' dan disinkronkan ke data gaji aktif pegawai.' : '.'));
    }

    /**
     * Hapus entri Riwayat Perubahan Gaji yang salah input (Khusus Admin / Superadmin).
     */
    public function deleteGajiLog(int $logId)
    {
        $isAdmin = $this->isSuper || (($this->currentUser['role'] ?? '') === 'admin');
        if (! $isAdmin) {
            return redirect()->back()->with('error', 'Akses ditolak: Hanya Admin BPKAD / Superadmin yang dapat menghapus riwayat perubahan gaji.');
        }

        $db  = \Config\Database::connect();
        $log = $db->table('pegawai_gaji_logs')->where('id', $logId)->get()->getRowArray();
        if (! $log) {
            return redirect()->back()->with('error', 'Catatan riwayat gaji tidak ditemukan.');
        }

        $pegawaiId = (int) $log['pegawai_id'];
        $db->table('pegawai_gaji_logs')->where('id', $logId)->delete();

        // Sinkronkan TMT aktif pegawai ke log terbaru yang tersisa (jika ada)
        $latest = $db->query("SELECT tmt_gaji FROM pegawai_gaji_logs WHERE pegawai_id = ? ORDER BY id DESC LIMIT 1", [$pegawaiId])->getRowArray();
        $db->table('pegawai_pw')->where('id', $pegawaiId)->update([
            'tmt_gaji'   => $latest['tmt_gaji'] ?? null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        AuditLogger::log('HAPUS_GAJI_LOG', "Admin menghapus catatan riwayat gaji #{$logId} pegawai ID {$pegawaiId}", 'pegawai_gaji_logs', $logId);

        return redirect()->to('/pegawai/edit/' . $pegawaiId)->with('success', 'Catatan riwayat perubahan gaji berhasil dihapus.');
    }
}
