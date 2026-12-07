<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportSettingModel extends Model
{
    protected $table            = 'report_settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'skpdid', 'kop_surat', 'logo_kop',
        'nama_kepala', 'nip_kepala', 'pangkat_kepala', 'jabatan_kepala',
        'nama_bendahara', 'nip_bendahara', 'pangkat_bendahara', 'jabatan_bendahara',
    ];

    public function getBySkpd(int $skpdId): array
    {
        $row = $this->where('skpdid', $skpdId)->first();
        if ($row) {
            return $row;
        }

        $skpd = $this->db->table('skpd')->where('id_skpd', $skpdId)->get()->getRowArray();
        $namaSkpd = $skpd['nama_skpd'] ?? 'SATUAN KERJA PERANGKAT DAERAH';

        return [
            'id'                => null,
            'skpdid'            => $skpdId,
            'kop_surat'         => "PEMERINTAH PROVINSI KALIMANTAN SELATAN|{$namaSkpd}|Jalan Dharma Praja Banjarbaru, Kalimantan Selatan|(Kawasan Perkantoran Pemerintah Provinsi Kalimantan Selatan)|",
            'logo_kop'          => null,
            'nama_kepala'       => '',
            'nip_kepala'        => '',
            'pangkat_kepala'    => '',
            'jabatan_kepala'    => 'Kepala SKPD',
            'nama_bendahara'    => '',
            'nip_bendahara'     => '',
            'pangkat_bendahara' => '',
            'jabatan_bendahara' => 'Bendahara Pengeluaran',
        ];
    }
}

