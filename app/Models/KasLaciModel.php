<?php

namespace App\Models;

use CodeIgniter\Model;

class KasLaciModel extends Model
{
    protected $table            = 'kas_laci';
    protected $primaryKey       = 'id_kas';
    protected $allowedFields    = ['id_user', 'tanggal', 'saldo_awal_laci', 'saldo_akhir_laci'];
}
