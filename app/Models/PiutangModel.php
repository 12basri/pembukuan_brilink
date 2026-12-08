<?php

namespace App\Models;

use CodeIgniter\Model;

class PiutangModel extends Model
{
    protected $table            = 'piutang_brilink';
    protected $primaryKey       = 'id_piutang';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'tgl_piutang',
        'nama_pelanggan',
        'no_hp',
        'nominal_piutang',
        'biaya_admin',
        'total_tagihan',
        'keterangan',
        'status',
        'tgl_lunas',
        'metode_bayar',
    ];
}
