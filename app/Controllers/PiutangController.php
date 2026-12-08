<?php

namespace App\Controllers;

use App\Models\BankModel;
use App\Models\KasLaciModel;
use App\Models\PiutangModel;

class PiutangController extends BaseController
{
    protected $piutangModel;
    protected $bankModel;
    protected $kasLaciModel;

    public function __construct()
    {
        $this->piutangModel = new PiutangModel();
        $this->bankModel    = new BankModel();
        $this->kasLaciModel = new KasLaciModel();
    }

    // 1. HALAMAN UTAMA CATATAN PIUTANG
    public function index()
    {
        $statusFilter = $this->request->getGet('status') ?? 'semua';

        $builder = $this->piutangModel->orderBy('status', 'ASC')->orderBy('tgl_piutang', 'DESC');
        if ($statusFilter === 'belum_lunas' || $statusFilter === 'lunas') {
            $builder->where('status', $statusFilter);
        }

        $piutang = $builder->findAll();

        // Hitung Ringkasan Piutang
        $semuaData = $this->piutangModel->findAll();
        $totalBelumLunas = 0;
        $jumlahOrangBelumLunas = 0;
        $totalSudahLunas = 0;

        foreach ($semuaData as $p) {
            if ($p['status'] === 'belum_lunas') {
                $totalBelumLunas += $p['total_tagihan'];
                $jumlahOrangBelumLunas++;
            } else {
                $totalSudahLunas += $p['total_tagihan'];
            }
        }

        return view('pembukuan/piutang', [
            'title'         => 'Catatan Piutang Pelanggan - BRILink',
            'active_menu'   => 'piutang',
            'status_filter' => $statusFilter,
            'piutang'       => $piutang,
            'bank'          => $this->bankModel->findAll(),
            'rekap'         => [
                'total_belum_lunas' => $totalBelumLunas,
                'jumlah_orang'      => $jumlahOrangBelumLunas,
                'total_sudah_lunas' => $totalSudahLunas,
            ],
        ]);
    }

    // 2. SIMPAN CATATAN PIUTANG BARU
    public function simpan()
    {
        $nominal    = (float) $this->request->getPost('nominal_piutang');
        $biayaAdmin = (float) $this->request->getPost('biaya_admin');
        $total      = $nominal + $biayaAdmin;

        $this->piutangModel->insert([
            'tgl_piutang'     => date('Y-m-d H:i:s'),
            'nama_pelanggan'  => $this->request->getPost('nama_pelanggan'),
            'no_hp'           => $this->request->getPost('no_hp'),
            'nominal_piutang' => $nominal,
            'biaya_admin'     => $biayaAdmin,
            'total_tagihan'   => $total,
            'keterangan'      => $this->request->getPost('keterangan'),
            'status'          => 'belum_lunas',
        ]);

        // Opsional: Jika saat transaksi saldo rekening agen ikut terpotong
        $idBankPotong = $this->request->getPost('potong_rekening');
        if (!empty($idBankPotong)) {
            $bank = $this->bankModel->find($idBankPotong);
            if ($bank) {
                $this->bankModel->update($idBankPotong, [
                    'saldo_saat_ini' => $bank['saldo_saat_ini'] - $nominal
                ]);
            }
        }

        return redirect()->to('/piutang')->with('success', 'Catatan piutang berhasil ditambahkan!');
    }

    // 3. TANDAI LUNAS (OTOMATIS TAMBAH KAS LACI ATAU REKENING BANK)
    public function lunasi($id)
    {
        $piutang = $this->piutangModel->find($id);
        if (!$piutang || $piutang['status'] === 'lunas') {
            return redirect()->back()->with('error', 'Data piutang tidak valid atau sudah lunas.');
        }

        $tujuanDana = $this->request->getPost('tujuan_dana'); // 'laci' atau id_bank
        $totalBayar = (float) $piutang['total_tagihan'];
        $labelMetode = 'Tunai Kas Laci';

        if ($tujuanDana === 'laci') {
            $tanggal = date('Y-m-d');
            $kasLaci = $this->kasLaciModel->where('tanggal', $tanggal)->first();
            if ($kasLaci) {
                $this->kasLaciModel->update($kasLaci['id_kas'], [
                    'saldo_akhir_laci' => $kasLaci['saldo_akhir_laci'] + $totalBayar
                ]);
            } else {
                $this->kasLaciModel->insert([
                    'tanggal'          => $tanggal,
                    'saldo_awal_laci'  => 0,
                    'saldo_akhir_laci' => $totalBayar,
                ]);
            }
        } else {
            $bank = $this->bankModel->find($tujuanDana);
            if ($bank) {
                $this->bankModel->update($bank['id_bank'], [
                    'saldo_saat_ini' => $bank['saldo_saat_ini'] + $totalBayar
                ]);
                $labelMetode = 'Transfer ke ' . $bank['nama_bank'];
            }
        }

        $this->piutangModel->update($id, [
            'status'       => 'lunas',
            'tgl_lunas'    => date('Y-m-d H:i:s'),
            'metode_bayar' => $labelMetode,
        ]);

        return redirect()->to('/piutang')->with('success', 'Piutang a.n ' . $piutang['nama_pelanggan'] . ' telah LUNAS! Saldo ' . $labelMetode . ' otomatis bertambah.');
    }

    // 4. HAPUS CATATAN PIUTANG
    public function hapus($id)
    {
        $this->piutangModel->delete($id);
        return redirect()->to('/piutang')->with('success', 'Catatan piutang berhasil dihapus.');
    }
}
