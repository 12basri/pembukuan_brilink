<?php

namespace App\Controllers;

use App\Models\BankModel;
use App\Models\JenisTransaksiModel;
use App\Models\KasLaciModel;
use App\Models\TransaksiModel;

class PembukuanController extends BaseController
{
    protected $bankModel;
    protected $jenisModel;
    protected $kasLaciModel;
    protected $transaksiModel;

    public function __construct()
    {
        $this->bankModel      = new BankModel();
        $this->jenisModel     = new JenisTransaksiModel();
        $this->kasLaciModel   = new KasLaciModel();
        $this->transaksiModel = new TransaksiModel();
    }

    // 1. DASHBOARD RINGKASAN HARIAN
    public function index()
    {
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');

        $transaksi = $this->transaksiModel
            ->select('transaksi_brilink.*, master_jenis_transaksi.nama_transaksi, master_bank.nama_bank')
            ->join('master_jenis_transaksi', 'master_jenis_transaksi.id_jenis = transaksi_brilink.id_jenis')
            ->join('master_bank', 'master_bank.id_bank = transaksi_brilink.id_bank')
            ->where('DATE(transaksi_brilink.tgl_transaksi)', $tanggal)
            ->orderBy('transaksi_brilink.no_transaksi', 'ASC')
            ->findAll();

        $totalNominal = 0;
        $admTunai     = 0;
        $admNonTunai  = 0;

        foreach ($transaksi as $t) {
            $totalNominal += $t['nominal'];
            $admTunai     += $t['adm_tunai'];
            $admNonTunai  += $t['adm_non_tunai'];
        }

        return view('pembukuan/index', [
            'title'       => 'Dashboard Pembukuan BRILink',
            'active_menu' => 'dashboard',
            'tanggal'     => $tanggal,
            'bank'        => $this->bankModel->findAll(),
            'kas_laci'    => $this->kasLaciModel->where('tanggal', $tanggal)->first(),
            'transaksi'   => $transaksi,
            'rekap'       => [
                'total_transaksi'     => count($transaksi),
                'total_nominal'       => $totalNominal,
                'total_adm_tunai'     => $admTunai,
                'total_adm_non_tunai' => $admNonTunai,
                'total_laba_bersih'   => $admTunai + $admNonTunai,
            ],
        ]);
    }

    // 2. HALAMAN INPUT TRANSAKSI TERPISAH
    public function inputTransaksi()
    {
        $tanggal = date('Y-m-d');
        return view('pembukuan/input_transaksi', [
            'title'       => 'Input Transaksi - BRILink',
            'active_menu' => 'input_transaksi',
            'bank'        => $this->bankModel->findAll(),
            'jenis'       => $this->jenisModel->findAll(),
            'kas_laci'    => $this->kasLaciModel->where('tanggal', $tanggal)->first(),
        ]);
    }

    public function simpanTransaksi()
    {
        $tanggal = date('Y-m-d');
        $idBank  = $this->request->getPost('id_bank');

        $kasLaci = $this->kasLaciModel->where('tanggal', $tanggal)->first();
        if (!$kasLaci) {
            $this->kasLaciModel->insert([
                'tanggal'          => $tanggal,
                'saldo_awal_laci'  => 0,
                'saldo_akhir_laci' => 0,
            ]);
            $kasLaci = $this->kasLaciModel->where('tanggal', $tanggal)->first();
        }

        $sumberDana  = $this->request->getPost('sumber_dana'); // 'rekening' atau 'laci'
        $nominal     = (float) $this->request->getPost('nominal');
        $admTunai    = (float) $this->request->getPost('adm_tunai');
        $admNonTunai = (float) $this->request->getPost('adm_non_tunai');

        $rekMasuk   = 0;
        $rekKeluar  = 0;
        $laciMasuk  = 0;
        $laciKeluar = 0;

        if ($idBank === 'laci') {
            // Menggunakan saldo Kas Laci -> Laci berkurang, Saldo Rekening otomatis bertambah
            $bankDefault = $this->bankModel->first();
            if (!$bankDefault) {
                return redirect()->back()->with('error', 'Tambahkan minimal 1 rekening bank di master terlebih dahulu.');
            }

            $dbIdBank     = $bankDefault['id_bank'];
            $laciKeluar   = $nominal;
            $laciMasuk    = $admTunai;
            $rekMasuk     = $nominal + $admNonTunai;
            $sisaRekening = $bankDefault['saldo_saat_ini'] + $rekMasuk;
            $sisaLaci     = $kasLaci['saldo_akhir_laci'] + $laciMasuk - $laciKeluar;

            $this->bankModel->update($dbIdBank, ['saldo_saat_ini' => $sisaRekening]);
        } else {
            $bank = $this->bankModel->find($idBank);
            if (!$bank) {
                return redirect()->back()->with('error', 'Rekening bank tidak ditemukan!');
            }

            $dbIdBank = $idBank;
            if ($sumberDana === 'rekening') {
                // Via Saldo Rekening: Rekening berkurang, Laci bertambah
                $rekKeluar = $nominal;
                $rekMasuk  = $admNonTunai;
                $laciMasuk = $nominal + $admTunai;
            } else {
                // Via Tunai Laci: Laci berkurang, Rekening bertambah
                $laciKeluar = $nominal;
                $laciMasuk  = $admTunai;
                $rekMasuk   = $nominal + $admNonTunai;
            }

            $sisaRekening = $bank['saldo_saat_ini'] + $rekMasuk - $rekKeluar;
            $sisaLaci     = $kasLaci['saldo_akhir_laci'] + $laciMasuk - $laciKeluar;

            $this->bankModel->update($dbIdBank, ['saldo_saat_ini' => $sisaRekening]);
        }

        $this->transaksiModel->insert([
            'tgl_transaksi'         => date('Y-m-d H:i:s'),
            'id_jenis'              => $this->request->getPost('id_jenis'),
            'id_bank'               => $dbIdBank,
            'nominal'               => $nominal,
            'adm_tunai'             => $admTunai,
            'adm_non_tunai'         => $admNonTunai,
            'saldo_rekening_masuk'  => $rekMasuk,
            'saldo_rekening_keluar' => $rekKeluar,
            'sisa_saldo_rekening'   => $sisaRekening,
            'saldo_laci_masuk'      => $laciMasuk,
            'saldo_laci_keluar'     => $laciKeluar,
            'sisa_saldo_laci'       => $sisaLaci,
            'keterangan_tambahan'   => ($idBank === 'laci' ? '[Kas Laci] ' : '') . $this->request->getPost('keterangan_tambahan'),
        ]);

        $this->kasLaciModel->update($kasLaci['id_kas'], ['saldo_akhir_laci' => $sisaLaci]);

        return redirect()->to('/')->with('success', 'Transaksi berhasil disimpan! Saldo Rekening & Laci otomatis diperbarui.');
    }

    public function hapusTransaksi($id)
    {
        $trx = $this->transaksiModel->find($id);
        if (!$trx) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
        }

        $bank = $this->bankModel->find($trx['id_bank']);
        if ($bank) {
            $saldoBankKembali = $bank['saldo_saat_ini'] - $trx['saldo_rekening_masuk'] + $trx['saldo_rekening_keluar'];
            $this->bankModel->update($bank['id_bank'], ['saldo_saat_ini' => $saldoBankKembali]);
        }

        $tglTrx  = date('Y-m-d', strtotime($trx['tgl_transaksi']));
        $kasLaci = $this->kasLaciModel->where('tanggal', $tglTrx)->first();
        if ($kasLaci) {
            $saldoLaciKembali = $kasLaci['saldo_akhir_laci'] - $trx['saldo_laci_masuk'] + $trx['saldo_laci_keluar'];
            $this->kasLaciModel->update($kasLaci['id_kas'], ['saldo_akhir_laci' => $saldoLaciKembali]);
        }

        $this->transaksiModel->delete($id);
        return redirect()->back()->with('success', 'Transaksi dibatalkan & saldo dikembalikan.');
    }

    // HELPER FILTER LAPORAN (HARIAN, MINGGUAN, BULANAN, TAHUNAN, CUSTOM)
    private function getFilteredLaporan()
    {
        $periode  = $this->request->getGet('periode') ?? 'semua';
        $tglAwal  = $this->request->getGet('tgl_awal');
        $tglAkhir = $this->request->getGet('tgl_akhir');
        $idBank   = $this->request->getGet('id_bank');

        $hariIni = date('Y-m-d');

        if ($periode === 'harian') {
            $tglAwal      = $hariIni;
            $tglAkhir     = $hariIni;
            $labelPeriode = 'Harian (' . date('d/m/Y') . ')';
        } elseif ($periode === 'mingguan') {
            $tglAwal      = date('Y-m-d', strtotime('monday this week'));
            $tglAkhir     = date('Y-m-d', strtotime('sunday this week'));
            $labelPeriode = 'Mingguan (' . date('d/m/Y', strtotime($tglAwal)) . ' - ' . date('d/m/Y', strtotime($tglAkhir)) . ')';
        } elseif ($periode === 'bulanan') {
            $tglAwal      = date('Y-m-01');
            $tglAkhir     = date('Y-m-t');
            $labelPeriode = 'Bulanan (' . date('F Y') . ')';
        } elseif ($periode === 'tahunan') {
            $tglAwal      = date('Y-01-01');
            $tglAkhir     = date('Y-12-31');
            $labelPeriode = 'Tahunan (Tahun ' . date('Y') . ')';
        } else {
            if (!empty($tglAwal) || !empty($tglAkhir)) {
                $labelPeriode = 'Periode ' . ($tglAwal ?: 'Awal') . ' s/d ' . ($tglAkhir ?: 'Sekarang');
            } else {
                $labelPeriode = 'Semua Periode Transaksi';
            }
        }

        $builder = $this->transaksiModel
            ->select('transaksi_brilink.*, master_jenis_transaksi.nama_transaksi, master_bank.nama_bank')
            ->join('master_jenis_transaksi', 'master_jenis_transaksi.id_jenis = transaksi_brilink.id_jenis')
            ->join('master_bank', 'master_bank.id_bank = transaksi_brilink.id_bank');

        if (!empty($tglAwal)) {
            $builder->where('DATE(transaksi_brilink.tgl_transaksi) >=', $tglAwal);
        }
        if (!empty($tglAkhir)) {
            $builder->where('DATE(transaksi_brilink.tgl_transaksi) <=', $tglAkhir);
        }
        if (!empty($idBank)) {
            $builder->where('transaksi_brilink.id_bank', $idBank);
        }

        $transaksi = $builder->orderBy('transaksi_brilink.no_transaksi', 'ASC')->findAll();

        $summary = [
            'total_trx'     => count($transaksi),
            'nominal'       => 0,
            'adm_tunai'     => 0,
            'adm_non_tunai' => 0,
            'laba_bersih'   => 0,
            'rek_masuk'     => 0,
            'rek_keluar'    => 0,
            'laci_masuk'    => 0,
            'laci_keluar'   => 0,
        ];

        foreach ($transaksi as $t) {
            $summary['nominal']       += $t['nominal'];
            $summary['adm_tunai']     += $t['adm_tunai'];
            $summary['adm_non_tunai'] += $t['adm_non_tunai'];
            $summary['rek_masuk']     += $t['saldo_rekening_masuk'];
            $summary['rek_keluar']    += $t['saldo_rekening_keluar'];
            $summary['laci_masuk']    += $t['saldo_laci_masuk'];
            $summary['laci_keluar']   += $t['saldo_laci_keluar'];
        }
        $summary['laba_bersih'] = $summary['adm_tunai'] + $summary['adm_non_tunai'];

        return [
            'periode'       => $periode,
            'label_periode' => $labelPeriode,
            'tgl_awal'      => $tglAwal,
            'tgl_akhir'     => $tglAkhir,
            'id_bank'       => $idBank,
            'transaksi'     => $transaksi,
            'summary'       => $summary,
        ];
    }

    // 3. HALAMAN LAPORAN KESELURUHAN
    public function laporan()
    {
        $filter = $this->getFilteredLaporan();

        return view('pembukuan/laporan', [
            'title'         => 'Laporan Keseluruhan Transaksi - BRILink',
            'active_menu'   => 'laporan',
            'periode'       => $filter['periode'],
            'label_periode' => $filter['label_periode'],
            'tgl_awal'      => $filter['tgl_awal'],
            'tgl_akhir'     => $filter['tgl_akhir'],
            'id_bank'       => $filter['id_bank'],
            'bank'          => $this->bankModel->findAll(),
            'transaksi'     => $filter['transaksi'],
            'summary'       => $filter['summary'],
        ]);
    }

    // 4. HALAMAN KAS LACI
    public function kasLaci()
    {
        $tanggal = date('Y-m-d');
        return view('pembukuan/kas_laci', [
            'title'       => 'Kelola Kas Laci - BRILink',
            'active_menu' => 'kas_laci',
            'tanggal'     => $tanggal,
            'hari_ini'    => $this->kasLaciModel->where('tanggal', $tanggal)->first(),
            'riwayat'     => $this->kasLaciModel->orderBy('tanggal', 'DESC')->findAll(30),
        ]);
    }

    public function bukaKasLaci()
    {
        $tanggal   = $this->request->getPost('tanggal') ?: date('Y-m-d');
        $saldoAwal = (float) $this->request->getPost('saldo_awal_laci');
        $cek       = $this->kasLaciModel->where('tanggal', $tanggal)->first();

        if ($cek) {
            $selisih = $saldoAwal - $cek['saldo_awal_laci'];
            $this->kasLaciModel->update($cek['id_kas'], [
                'saldo_awal_laci'  => $saldoAwal,
                'saldo_akhir_laci' => $cek['saldo_akhir_laci'] + $selisih,
            ]);
        } else {
            $this->kasLaciModel->insert([
                'tanggal'          => $tanggal,
                'saldo_awal_laci'  => $saldoAwal,
                'saldo_akhir_laci' => $saldoAwal,
            ]);
        }

        return redirect()->to('/kas-laci')->with('success', 'Saldo awal kas laci berhasil disimpan!');
    }

    public function tambahSaldoLaci($id)
    {
        $kas = $this->kasLaciModel->find($id);
        if ($kas) {
            $nominal = (float) $this->request->getPost('nominal_tambah');
            $this->kasLaciModel->update($id, [
                'saldo_akhir_laci' => $kas['saldo_akhir_laci'] + $nominal,
            ]);
            return redirect()->to('/kas-laci')->with('success', 'Uang tunai laci tanggal ' . $kas['tanggal'] . ' berhasil ditambahkan sebesar Rp ' . number_format($nominal, 0, ',', '.'));
        }
        return redirect()->to('/kas-laci')->with('error', 'Data kas laci tidak ditemukan.');
    }

    public function hapusKasLaci($id)
    {
        $kas = $this->kasLaciModel->find($id);
        if ($kas) {
            $this->kasLaciModel->delete($id);
            return redirect()->to('/kas-laci')->with('success', 'Data kas laci tanggal ' . $kas['tanggal'] . ' berhasil dihapus.');
        }
        return redirect()->to('/kas-laci')->with('error', 'Data kas laci tidak ditemukan.');
    }

    // 5. HALAMAN REKENING BANK
    public function bank()
    {
        return view('pembukuan/bank', [
            'title'       => 'Kelola Rekening Bank - BRILink',
            'active_menu' => 'bank',
            'bank'        => $this->bankModel->findAll(),
        ]);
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

        return redirect()->to('/bank')->with('success', 'Rekening bank baru berhasil ditambahkan!');
    }

    public function topupBank($id)
    {
        $bank = $this->bankModel->find($id);
        if ($bank) {
            $nominal = (float) $this->request->getPost('nominal_topup');
            $this->bankModel->update($id, [
                'saldo_saat_ini' => $bank['saldo_saat_ini'] + $nominal
            ]);
        }
        return redirect()->to('/bank')->with('success', 'Saldo rekening ' . ($bank['nama_bank'] ?? '') . ' berhasil ditambahkan!');
    }

    public function hapusBank($id)
    {
        $this->bankModel->delete($id);
        return redirect()->to('/bank')->with('success', 'Rekening bank berhasil dihapus.');
    }

    // 6. HALAMAN JENIS TRANSAKSI
    public function jenisTransaksi()
    {
        return view('pembukuan/jenis_transaksi', [
            'title'       => 'Kelola Jenis Transaksi - BRILink',
            'active_menu' => 'jenis_transaksi',
            'jenis'       => $this->jenisModel->findAll(),
        ]);
    }

    public function simpanJenisTransaksi()
    {
        $this->jenisModel->insert([
            'nama_transaksi' => $this->request->getPost('nama_transaksi'),
            'keterangan'     => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/jenis-transaksi')->with('success', 'Jenis transaksi baru berhasil ditambahkan!');
    }

    public function hapusJenisTransaksi($id)
    {
        $this->jenisModel->delete($id);
        return redirect()->to('/jenis-transaksi')->with('success', 'Jenis transaksi berhasil dihapus.');
    }

    // EXPORT EXCEL (.XLS RAPI DENGAN HEADER & TOTAL)
    public function exportExcel()
    {
        $tanggal = $this->request->getGet('tanggal');
        if (!empty($tanggal)) {
            $transaksi = $this->transaksiModel
                ->select('transaksi_brilink.*, master_jenis_transaksi.nama_transaksi, master_bank.nama_bank')
                ->join('master_jenis_transaksi', 'master_jenis_transaksi.id_jenis = transaksi_brilink.id_jenis')
                ->join('master_bank', 'master_bank.id_bank = transaksi_brilink.id_bank')
                ->where('DATE(transaksi_brilink.tgl_transaksi)', $tanggal)
                ->orderBy('transaksi_brilink.no_transaksi', 'ASC')
                ->findAll();

            $labelPeriode = 'Harian (' . $tanggal . ')';
            $namaFile     = 'Pembukuan_BRILink_' . $tanggal . '.xls';
        } else {
            $filter       = $this->getFilteredLaporan();
            $transaksi    = $filter['transaksi'];
            $labelPeriode = $filter['label_periode'];
            $namaFile     = 'Laporan_BRILink_' . ucfirst($filter['periode']) . '_' . date('Y-m-d') . '.xls';
        }

        $totNominal = 0;
        $totAdmTunai = 0;
        $totAdmNonTunai = 0;
        $totRekMasuk = 0;
        $totRekKeluar = 0;
        $totLaciMasuk = 0;
        $totLaciKeluar = 0;

        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"$namaFile\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="utf-8"></head><body>';
        echo '<h3>LAPORAN PEMBUKUAN AGEN BRILINK</h3>';
        echo '<p><strong>Periode:</strong> ' . esc($labelPeriode) . ' | <strong>Dicetak:</strong> ' . date('d/m/Y H:i') . '</p>';
        echo '<table border="1" cellpadding="5" cellspacing="0">';
        echo '<thead style="background-color:#dbeafe; font-weight:bold; text-align:center;">
                <tr>
                    <th rowspan="2">NO</th>
                    <th rowspan="2">Tgl. Transaksi</th>
                    <th rowspan="2">Jenis Transaksi</th>
                    <th rowspan="2">Bank</th>
                    <th rowspan="2">Nominal</th>
                    <th colspan="2">Administrasi</th>
                    <th colspan="2">Saldo Rekening</th>
                    <th rowspan="2">Sisa Saldo Rekening</th>
                    <th colspan="2">Saldo Laci</th>
                    <th rowspan="2">Sisa Saldo Laci</th>
                    <th rowspan="2">Keterangan</th>
                </tr>
                <tr>
                    <th>Tunai</th>
                    <th>Non Tunai</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                </tr>
              </thead><tbody>';

        foreach ($transaksi as $i => $r) {
            $totNominal     += $r['nominal'];
            $totAdmTunai    += $r['adm_tunai'];
            $totAdmNonTunai += $r['adm_non_tunai'];
            $totRekMasuk    += $r['saldo_rekening_masuk'];
            $totRekKeluar   += $r['saldo_rekening_keluar'];
            $totLaciMasuk   += $r['saldo_laci_masuk'];
            $totLaciKeluar  += $r['saldo_laci_keluar'];

            echo '<tr>
                    <td align="center">' . ($i + 1) . '</td>
                    <td align="center">' . esc($r['tgl_transaksi']) . '</td>
                    <td>' . esc($r['nama_transaksi']) . '</td>
                    <td align="center">' . esc($r['nama_bank']) . '</td>
                    <td align="right">' . $r['nominal'] . '</td>
                    <td align="right">' . $r['adm_tunai'] . '</td>
                    <td align="right">' . $r['adm_non_tunai'] . '</td>
                    <td align="right">' . $r['saldo_rekening_masuk'] . '</td>
                    <td align="right">' . $r['saldo_rekening_keluar'] . '</td>
                    <td align="right">' . $r['sisa_saldo_rekening'] . '</td>
                    <td align="right">' . $r['saldo_laci_masuk'] . '</td>
                    <td align="right">' . $r['saldo_laci_keluar'] . '</td>
                    <td align="right">' . $r['sisa_saldo_laci'] . '</td>
                    <td>' . esc($r['keterangan_tambahan'] ?: '-') . '</td>
                  </tr>';
        }

        echo '</tbody><tfoot style="background-color:#f1f5f9; font-weight:bold;">
                <tr>
                    <td colspan="4" align="center">TOTAL KESELURUHAN</td>
                    <td align="right">' . $totNominal . '</td>
                    <td align="right">' . $totAdmTunai . '</td>
                    <td align="right">' . $totAdmNonTunai . '</td>
                    <td align="right">' . $totRekMasuk . '</td>
                    <td align="right">' . $totRekKeluar . '</td>
                    <td align="center">-</td>
                    <td align="right">' . $totLaciMasuk . '</td>
                    <td align="right">' . $totLaciKeluar . '</td>
                    <td align="center">-</td>
                    <td></td>
                </tr>
              </tfoot></table></body></html>';
        exit;
    }

    // EXPORT / CETAK PDF
    public function exportPdf()
    {
        $filter   = $this->getFilteredLaporan();
        $namaBank = 'Semua Rekening Bank';
        if (!empty($filter['id_bank'])) {
            $b = $this->bankModel->find($filter['id_bank']);
            if ($b) {
                $namaBank = $b['nama_bank'];
            }
        }

        return view('pembukuan/laporan_pdf', [
            'label_periode' => $filter['label_periode'],
            'nama_bank'     => $namaBank,
            'transaksi'     => $filter['transaksi'],
            'summary'       => $filter['summary'],
        ]);
    }
}
