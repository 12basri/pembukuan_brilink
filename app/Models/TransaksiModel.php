<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi_brilink';
    protected $primaryKey       = 'no_transaksi';
    protected $allowedFields    = [
        'tgl_transaksi', 'id_user', 'id_jenis', 'id_bank', 'nominal',
        'adm_tunai', 'adm_non_tunai',
        'saldo_rekening_masuk', 'saldo_rekening_keluar', 'sisa_saldo_rekening',
        'saldo_laci_masuk', 'saldo_laci_keluar', 'sisa_saldo_laci',
        'keterangan_tambahan'
    ];

    public function getLaporanLengkap($tanggal = null)
    {
        $builder = $this->db->table($this->table . ' t')
            ->select('
                t.*,
                u.nama_lengkap AS nama_kasir,
                j.nama_transaksi,
                b.nama_bank
            ')
            ->join('users u', 't.id_user = u.id_user')
            ->join('master_jenis_transaksi j', 't.id_jenis = j.id_jenis')
            ->join('master_bank b', 't.id_bank = b.id_bank')
            ->orderBy('t.no_transaksi', 'ASC');

        if ($tanggal) {
            $builder->where('DATE(t.tgl_transaksi)', $tanggal);
        }

        return $builder->get()->getResultArray();
    }
}