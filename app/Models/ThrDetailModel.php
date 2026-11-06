<?php

namespace App\Models;

use CodeIgniter\Model;

class ThrDetailModel extends Model
{
    protected $table            = 'tb_thr_detail';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'thr_id', 'employee_id', 'gaji_pokok', 'bulan_kerja',
        'thr_bruto', 'pajak', 'iwp', 'potongan', 'total_amount', 'created_at',
    ];
}

