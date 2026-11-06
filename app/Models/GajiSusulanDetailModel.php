<?php

namespace App\Models;

use CodeIgniter\Model;

class GajiSusulanDetailModel extends Model
{
    protected $table            = 'tb_gaji_susulan_detail';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'susulan_id', 'employee_id', 'periode_month', 'periode_year',
        'gaji_pokok', 'pajak', 'iwp', 'potongan', 'total_amount', 'keterangan',
    ];
}

