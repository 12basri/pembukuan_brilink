<?php

namespace App\Controllers;

use App\Models\BankModel;
use App\Models\JenisTransaksiModel;

class MasterController extends BaseController
{
    protected $bankModel;
    protected $jenisModel;

    public function __construct()
    {
        $this->bankModel  = new BankModel();
        $this->jenisModel = new JenisTransaksiModel();
    }

    // --- KELOLA BANK / REKENING ---
    public function getBank()
    {
        return $this->response->setJSON($this->bankModel->findAll());
    }

    public function simpanBank()
    {
        $saldoAwal = (float) $this->request->getPost('saldo_awal');
        $this->bankModel->insert([
            'nama_bank'      => $this->request->getPost('nama_bank'),
            'nomor_rekening' => $this->request->getPost('nomor_rekening'),
            'saldo_awal'     => $saldoAwal,
            'saldo_saat_ini' => $saldoAwal,
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Data bank berhasil ditambahkan']);
    }

    public function updateBank($id)
    {
        $this->bankModel->update($id, [
            'nama_bank'      => $this->request->getPost('nama_bank'),
            'nomor_rekening' => $this->request->getPost('nomor_rekening'),
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Data bank berhasil diperbarui']);
    }

    public function topupBank($id)
    {
        $bank = $this->bankModel->find($id);
        if (!$bank) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Bank tidak ditemukan']);
        }

        $nominalTopup = (float) $this->request->getPost('nominal_topup');
        $saldoBaru = $bank['saldo_saat_ini'] + $nominalTopup;

        $this->bankModel->update($id, [
            'saldo_saat_ini' => $saldoBaru
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Saldo rekening ' . $bank['nama_bank'] . ' berhasil ditambahkan'
        ]);
    }

    public function hapusBank($id)
    {
        $this->bankModel->delete($id);
        return $this->response->setJSON(['status' => 'success', 'message' => 'Data bank berhasil dihapus']);
    }

    // --- KELOLA JENIS TRANSAKSI ---
    public function getJenisTransaksi()
    {
        return $this->response->setJSON($this->jenisModel->findAll());
    }

    public function simpanJenisTransaksi()
    {
        $this->jenisModel->insert([
            'nama_transaksi' => $this->request->getPost('nama_transaksi'),
            'keterangan'     => $this->request->getPost('keterangan'),
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Jenis transaksi berhasil ditambahkan']);
    }
}
