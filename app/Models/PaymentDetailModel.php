<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentDetailModel extends Model
{
    protected $table            = 'tb_payment_detail';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'payment_id', 'employee_id', 'gaji_pokok', 'pajak', 'iwp',
        'tunjangan', 'potongan', 'total_amount', 'notes', 'created_at', 'updated_at',
    ];
}

