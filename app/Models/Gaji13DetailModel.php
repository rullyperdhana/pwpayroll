<?php

namespace App\Models;

use CodeIgniter\Model;

class Gaji13DetailModel extends Model
{
    protected $table            = 'tb_gaji13_detail';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'gaji13_id', 'employee_id', 'gaji_pokok', 'bulan_kerja',
        'gaji13_bruto', 'pajak', 'iwp', 'potongan', 'total_amount', 'created_at',
    ];
}

