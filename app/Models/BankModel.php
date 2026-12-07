<?php

namespace App\Models;

use CodeIgniter\Model;

class BankModel extends Model
{
    protected $table         = 'master_bank';
    protected $primaryKey    = 'id_bank';
    protected $allowedFields = ['nama_bank', 'nomor_rekening', 'saldo_awal', 'saldo_saat_ini'];
}
