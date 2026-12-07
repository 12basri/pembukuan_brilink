<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\BankModel;
use App\Models\KasLaciModel;
use App\Models\JenisTransaksiModel;

class TransaksiController extends BaseController
{
    protected $transaksiModel;
    protected $bankModel;
    protected $kasLaciModel;
    protected $jenisModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->bankModel      = new BankModel();
        $this->kasLaciModel   = new KasLaciModel();
        $this->jenisModel     = new JenisTransaksiModel();
    }

    // 1. Ambil Data Pembukuan (Bisa filter per tanggal)
    public function index()
    {
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');

        $data = [
            'transaksi' => $this->transaksiModel->getLaporanLengkap($tanggal),
            'bank'      => $this->bankModel->findAll(),
            'kas_laci'  => $this->kasLaciModel->where('tanggal', $tanggal)->first(),
            'jenis'     => $this->jenisModel->findAll()
        ];

        return $this->response->setJSON($data);
    }

    // 2. Simpan Transaksi Baru + Hitung Sisa Saldo Otomatis
    public function store()
    {
        $db = \Config\Database::connect();
        $db->transStart(); // Mulai transaksi database agar aman

        $idBank  = $this->request->getPost('id_bank');
        $idJenis = $this->request->getPost('id_jenis');
        $idUser  = session()->get('id_user') ?? $this->request->getPost('id_user');
        $tanggal = date('Y-m-d');

        $nominal      = (float) $this->request->getPost('nominal');
        $admTunai     = (float) $this->request->getPost('adm_tunai');
        $admNonTunai  = (float) $this->request->getPost('adm_non_tunai');

        $rekMasuk     = (float) $this->request->getPost('saldo_rekening_masuk');
        $rekKeluar    = (float) $this->request->getPost('saldo_rekening_keluar');

        $laciMasuk    = (float) $this->request->getPost('saldo_laci_masuk');
        $laciKeluar   = (float) $this->request->getPost('saldo_laci_keluar');

        // Ambil data saldo bank terakhir
        $bank = $this->bankModel->find($idBank);
        if (!$bank) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Bank tidak ditemukan']);
        }

        // Ambil data kas laci hari ini
        $kasLaci = $this->kasLaciModel->where('tanggal', $tanggal)->first();
        if (!$kasLaci) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Saldo awal laci hari ini belum dibuka']);
        }

        // Hitung Sisa Saldo Rekening Terbaru
        // Rumus: Saldo Saat Ini + Rekening Masuk - Rekening Keluar
        $sisaSaldoRekening = $bank['saldo_saat_ini'] + $rekMasuk - $rekKeluar;

        // Hitung Sisa Saldo Laci Terbaru
        // Rumus: Saldo Laci Terakhir + Laci Masuk - Laci Keluar
        $sisaSaldoLaci = $kasLaci['saldo_akhir_laci'] + $laciMasuk - $laciKeluar;

        // 1. Insert ke tabel transaksi_brilink
        $this->transaksiModel->insert([
            'tgl_transaksi'         => date('Y-m-d H:i:s'),
            'id_user'               => $idUser,
            'id_jenis'              => $idJenis,
            'id_bank'               => $idBank,
            'nominal'               => $nominal,
            'adm_tunai'             => $admTunai,
            'adm_non_tunai'         => $admNonTunai,
            'saldo_rekening_masuk'  => $rekMasuk,
            'saldo_rekening_keluar' => $rekKeluar,
            'sisa_saldo_rekening'   => $sisaSaldoRekening,
            'saldo_laci_masuk'      => $laciMasuk,
            'saldo_laci_keluar'     => $laciKeluar,
            'sisa_saldo_laci'       => $sisaSaldoLaci,
            'keterangan_tambahan'   => $this->request->getPost('keterangan_tambahan')
        ]);

        // 2. Update saldo_saat_ini di master_bank
        $this->bankModel->update($idBank, [
            'saldo_saat_ini' => $sisaSaldoRekening
        ]);

        // 3. Update saldo_akhir_laci di kas_laci
        $this->kasLaciModel->update($kasLaci['id_kas'], [
            'saldo_akhir_laci' => $sisaSaldoLaci
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan transaksi']);
        }

        return $this->response->setJSON([
            'status'              => 'success',
            'message'             => 'Transaksi berhasil dicatat',
            'sisa_saldo_rekening' => $sisaSaldoRekening,
            'sisa_saldo_laci'     => $sisaSaldoLaci
        ]);
    }

    // 3. Input Saldo Awal Laci Harian (Buka Kasir)
    public function bukaKasLaci()
    {
        $tanggal = date('Y-m-d');
        $cek = $this->kasLaciModel->where('tanggal', $tanggal)->first();

        if ($cek) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Kas laci hari ini sudah dibuka']);
        }

        $saldoAwal = (float) $this->request->getPost('saldo_awal_laci');
        $idUser    = session()->get('id_user') ?? $this->request->getPost('id_user');

        $this->kasLaciModel->insert([
            'id_user'          => $idUser,
            'tanggal'          => $tanggal,
            'saldo_awal_laci'  => $saldoAwal,
            'saldo_akhir_laci' => $saldoAwal
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Saldo awal kas laci berhasil disimpan']);
    }

    // 4. Hapus / Batalkan Transaksi (Void) + Kembalikan Saldo Otomatis
    public function hapusTransaksi($noTransaksi)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $trx = $this->transaksiModel->find($noTransaksi);
        if (!$trx) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Transaksi tidak ditemukan']);
        }

        // Ambil data bank terkait
        $bank = $this->bankModel->find($trx['id_bank']);
        // Ambil data kas laci pada tanggal transaksi tersebut dibuat
        $tanggalTrx = date('Y-m-d', strtotime($trx['tgl_transaksi']));
        $kasLaci = $this->kasLaciModel->where('tanggal', $tanggalTrx)->first();

        // Rollback Saldo Rekening (Kebalikan dari saat simpan)
        if ($bank) {
            $saldoBankKembali = $bank['saldo_saat_ini'] - $trx['saldo_rekening_masuk'] + $trx['saldo_rekening_keluar'];
            $this->bankModel->update($bank['id_bank'], ['saldo_saat_ini' => $saldoBankKembali]);
        }

        // Rollback Saldo Laci
        if ($kasLaci) {
            $saldoLaciKembali = $kasLaci['saldo_akhir_laci'] - $trx['saldo_laci_masuk'] + $trx['saldo_laci_keluar'];
            $this->kasLaciModel->update($kasLaci['id_kas'], ['saldo_akhir_laci' => $saldoLaciKembali]);
        }

        // Hapus data transaksi
        $this->transaksiModel->delete($noTransaksi);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'message' => 'Gagal membatalkan transaksi']);
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Transaksi dibatalkan dan saldo telah dikembalikan']);
    }

    // 5. Rekap Ringkasan Keuntungan & Tutup Kas Harian
    public function rekapHarian()
    {
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');
        $db = \Config\Database::connect();

        // Hitung total mutasi & total laba admin hari ini
        $ringkasan = $db->table('transaksi_brilink')
            ->select('
                COUNT(no_transaksi) AS total_transaksi,
                COALESCE(SUM(nominal), 0) AS total_nominal,
                COALESCE(SUM(adm_tunai), 0) AS total_adm_tunai,
                COALESCE(SUM(adm_non_tunai), 0) AS total_adm_non_tunai,
                COALESCE(SUM(adm_tunai + adm_non_tunai), 0) AS total_laba_bersih,
                COALESCE(SUM(saldo_rekening_masuk), 0) AS total_rek_masuk,
                COALESCE(SUM(saldo_rekening_keluar), 0) AS total_rek_keluar,
                COALESCE(SUM(saldo_laci_masuk), 0) AS total_laci_masuk,
                COALESCE(SUM(saldo_laci_keluar), 0) AS total_laci_keluar
            ')
            ->where('DATE(tgl_transaksi)', $tanggal)
            ->get()
            ->getRowArray();

        $kasLaci = $this->kasLaciModel->where('tanggal', $tanggal)->first();
        $saldoBank = $this->bankModel->findAll();

        return $this->response->setJSON([
            'tanggal'    => $tanggal,
            'ringkasan'  => $ringkasan,
            'kas_laci'   => $kasLaci,
            'saldo_bank' => $saldoBank
        ]);
    }

    // 6. Export Laporan ke CSV (Langsung bisa dibuka di Microsoft Excel)
    public function exportExcel()
    {
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');
        $data = $this->transaksiModel->getLaporanLengkap($tanggal);

        $filename = "Pembukuan_BRILink_" . $tanggal . ".csv";

        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: text/csv; charset=UTF-8");

        $file = fopen('php://output', 'w');

        // Header Kolom sesuai gambar Anda
        fputcsv($file, [
            'NO.',
            'Tgl. Transaksi',
            'Jenis Transaksi',
            'Jenis Bank',
            'Nominal',
            'Adm Tunai',
            'Adm Non Tunai',
            'Saldo Rekening Masuk',
            'Saldo Rekening Keluar',
            'Sisa Saldo Rekening',
            'Saldo Laci Masuk',
            'Saldo Laci Keluar',
            'Sisa Saldo Laci',
            'Kasir'
        ]);

        $no = 1;
        foreach ($data as $row) {
            fputcsv($file, [
                $no++,
                $row['tgl_transaksi'],
                $row['nama_transaksi'],
                $row['nama_bank'],
                $row['nominal'],
                $row['adm_tunai'],
                $row['adm_non_tunai'],
                $row['saldo_rekening_masuk'],
                $row['saldo_rekening_keluar'],
                $row['sisa_saldo_rekening'],
                $row['saldo_laci_masuk'],
                $row['saldo_laci_keluar'],
                $row['sisa_saldo_laci'],
                $row['nama_kasir']
            ]);
        }

        fclose($file);
        exit;
    }
}
