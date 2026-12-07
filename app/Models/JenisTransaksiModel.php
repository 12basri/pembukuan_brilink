<?php

namespace App\Models;

use CodeIgniter\Model;

class JenisTransaksiModel extends Model
{
    protected $table         = 'master_jenis_transaksi';
    protected $primaryKey    = 'id_jenis';
    protected $allowedFields = ['nama_transaksi', 'keterangan'];
}