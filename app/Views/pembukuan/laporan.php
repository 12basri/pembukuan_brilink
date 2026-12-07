<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<?php
$queryExport = http_build_query([
    'periode'   => $periode ?? 'semua',
    'tgl_awal'  => $tgl_awal ?? '',
    'tgl_akhir' => $tgl_akhir ?? '',
    'id_bank'   => $id_bank ?? '',
]);
?>

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800">Laporan Pembukuan BRILink</h1>
        <p class="text-xs sm:text-sm text-slate-500">Menampilkan: <strong class="text-blue-800"><?= esc($label_periode ?? 'Semua Periode') ?></strong></p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <a href="<?= base_url('transaksi/export?' . $queryExport) ?>" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-xs sm:text-sm font-bold shadow-sm transition flex items-center gap-1.5">
            <span>Export Excel</span>
        </a>
        <a href="<?= base_url('transaksi/export-pdf?' . $queryExport) ?>" target="_blank" class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 rounded-lg text-xs sm:text-sm font-bold shadow-sm transition flex items-center gap-1.5">
            <span>Export / Cetak PDF</span>
        </a>
    </div>
</div>

<!-- Tab Filter Cepat Periode (Semua / Harian / Mingguan / Bulanan / Tahunan) -->
<div class="flex flex-wrap items-center gap-2 mb-4">
    <?php
    $opsiPeriode = [
        'semua'    => 'Semua Data',
        'harian'   => 'Hari Ini',
        'mingguan' => 'Minggu Ini',
        'bulanan'  => 'Bulan Ini',
        'tahunan'  => 'Tahun Ini',
    ];
    foreach ($opsiPeriode as $key => $label) :
        $isActive = ($periode ?? 'semua') === $key;
        $urlTab   = base_url('laporan?periode=' . $key . (!empty($id_bank) ? '&id_bank=' . $id_bank : ''));
    ?>
        <a href="<?= $urlTab ?>" class="px-3.5 py-2 rounded-xl text-xs font-bold transition border <?= $isActive ? 'bg-blue-800 text-white border-blue-800 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-100' ?>">
            <?= $label ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Filter Custom Tanggal & Rekening Bank -->
<form method="get" action="<?= base_url('laporan') ?>" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
    <input type="hidden" name="periode" value="custom">
    <div>
        <label class="block font-semibold text-slate-600 mb-1">Dari Tanggal</label>
        <input type="date" name="tgl_awal" value="<?= esc($tgl_awal) ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
        <input type="date" name="tgl_akhir" value="<?= esc($tgl_akhir) ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block font-semibold text-slate-600 mb-1">Filter Rekening Bank</label>
        <select name="id_bank" class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
            <option value="">-- Semua Bank --</option>
            <?php foreach ($bank as $b) : ?>
                <option value="<?= $b['id_bank'] ?>" <?= $id_bank == $b['id_bank'] ? 'selected' : '' ?>><?= esc($b['nama_bank']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="flex items-end gap-2">
        <button type="submit" class="flex-1 bg-blue-700 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-lg transition">Terapkan Filter</button>
        <a href="<?= base_url('laporan') ?>" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2 px-3 rounded-lg">Reset</a>
    </div>
</form>

<!-- Ringkasan Akumulasi -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-emerald-600 text-white p-4 rounded-2xl shadow-sm">
        <span class="text-xs text-emerald-100 uppercase font-semibold">Total Keuntungan Admin</span>
        <div class="text-2xl font-extrabold mt-1">Rp <?= number_format($summary['laba_bersih'], 0, ',', '.') ?></div>
        <div class="text-[11px] text-emerald-100 mt-1">Tunai: Rp <?= number_format($summary['adm_tunai'], 0, ',', '.') ?> | Non-Tunai: Rp <?= number_format($summary['adm_non_tunai'], 0, ',', '.') ?></div>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <span class="text-xs text-slate-400 uppercase font-semibold">Total Perputaran Nominal</span>
        <div class="text-2xl font-extrabold text-slate-800 mt-1">Rp <?= number_format($summary['nominal'], 0, ',', '.') ?></div>
        <div class="text-[11px] text-slate-500 mt-1">Dari <?= $summary['total_trx'] ?> transaksi tercatat</div>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <span class="text-xs text-slate-400 uppercase font-semibold">Total Mutasi Masuk / Keluar</span>
        <div class="text-xs font-bold text-blue-800 mt-1.5">Rek: +<?= number_format($summary['rek_masuk'], 0, ',', '.') ?> / -<?= number_format($summary['rek_keluar'], 0, ',', '.') ?></div>
        <div class="text-xs font-bold text-emerald-800 mt-1">Laci: +<?= number_format($summary['laci_masuk'], 0, ',', '.') ?> / -<?= number_format($summary['laci_keluar'], 0, ',', '.') ?></div>
    </div>
</div>

<!-- Tabel Keseluruhan -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-5 py-3.5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Tabel Mutasi Transaksi</h2>
        <span class="text-xs font-semibold text-slate-500">Total: <?= $summary['total_trx'] ?> Baris</span>
    </div>

    <div class="overflow-x-auto table-scroll">
        <table class="w-full text-xs text-left border-collapse brilink-table">
            <thead class="bg-slate-100 text-slate-700 text-center font-bold">
                <tr>
                    <th rowspan="2" class="px-2.5 py-2.5">NO.</th>
                    <th rowspan="2" class="px-3 py-2.5">Tgl. Transaksi</th>
                    <th rowspan="2" class="px-3 py-2.5">Jenis Transaksi</th>
                    <th rowspan="2" class="px-3 py-2.5">Jenis Bank</th>
                    <th rowspan="2" class="px-3 py-2.5">Nominal</th>
                    <th colspan="2" class="px-2 py-1.5 bg-amber-100/80 text-amber-900">Administrasi</th>
                    <th colspan="2" class="px-2 py-1.5 bg-blue-100/80 text-blue-900">Saldo Rekening</th>
                    <th rowspan="2" class="px-3 py-2.5 bg-blue-200/70 text-blue-950">Sisa Saldo Rekening</th>
                    <th colspan="2" class="px-2 py-1.5 bg-emerald-100/80 text-emerald-900">Saldo Laci</th>
                    <th rowspan="2" class="px-3 py-2.5 bg-emerald-200/70 text-emerald-950">Sisa Saldo Laci</th>
                    <th rowspan="2" class="px-3 py-2.5">Keterangan</th>
                </tr>
                <tr>
                    <th class="px-2.5 py-1.5 bg-amber-50 text-amber-800">Tunai</th>
                    <th class="px-2.5 py-1.5 bg-amber-50 text-amber-800">Non Tunai</th>
                    <th class="px-2.5 py-1.5 bg-blue-50 text-blue-800">Masuk</th>
                    <th class="px-2.5 py-1.5 bg-blue-50 text-blue-800">Keluar</th>
                    <th class="px-2.5 py-1.5 bg-emerald-50 text-emerald-800">Masuk</th>
                    <th class="px-2.5 py-1.5 bg-emerald-50 text-emerald-800">Keluar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if (empty($transaksi)) : ?>
                    <tr>
                        <td colspan="14" class="text-center py-8 text-slate-400">Belum ada data transaksi pada periode ini.</td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($transaksi as $i => $t) : ?>
                        <tr class="hover:bg-slate-50/90 text-right">
                            <td class="px-2.5 py-2.5 text-center font-semibold text-slate-500"><?= $i + 1 ?></td>
                            <td class="px-3 py-2.5 text-center whitespace-nowrap text-slate-600"><?= esc($t['tgl_transaksi']) ?></td>
                            <td class="px-3 py-2.5 text-left font-semibold text-slate-800"><?= esc($t['nama_transaksi']) ?></td>
                            <td class="px-3 py-2.5 text-center"><span class="bg-slate-100 text-slate-700 px-2 py-0.5 rounded font-medium"><?= esc($t['nama_bank']) ?></span></td>
                            <td class="px-3 py-2.5 font-bold text-slate-800"><?= number_format($t['nominal'], 0, ',', '.') ?></td>
                            <td class="px-2.5 py-2.5 text-amber-700"><?= number_format($t['adm_tunai'], 0, ',', '.') ?></td>
                            <td class="px-2.5 py-2.5 text-amber-700"><?= number_format($t['adm_non_tunai'], 0, ',', '.') ?></td>
                            <td class="px-2.5 py-2.5 text-blue-700"><?= number_format($t['saldo_rekening_masuk'], 0, ',', '.') ?></td>
                            <td class="px-2.5 py-2.5 text-red-600"><?= number_format($t['saldo_rekening_keluar'], 0, ',', '.') ?></td>
                            <td class="px-3 py-2.5 font-bold bg-blue-50/60 text-blue-950"><?= number_format($t['sisa_saldo_rekening'], 0, ',', '.') ?></td>
                            <td class="px-2.5 py-2.5 text-emerald-700"><?= number_format($t['saldo_laci_masuk'], 0, ',', '.') ?></td>
                            <td class="px-2.5 py-2.5 text-red-600"><?= number_format($t['saldo_laci_keluar'], 0, ',', '.') ?></td>
                            <td class="px-3 py-2.5 font-bold bg-emerald-50/60 text-emerald-950"><?= number_format($t['sisa_saldo_laci'], 0, ',', '.') ?></td>
                            <td class="px-3 py-2.5 text-left text-slate-500"><?= esc($t['keterangan_tambahan'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <?php if (!empty($transaksi)) : ?>
                <tfoot class="bg-slate-100 font-extrabold text-slate-800 text-right border-t-2 border-slate-300">
                    <tr>
                        <td colspan="4" class="px-3 py-2.5 text-center uppercase">Total Keseluruhan</td>
                        <td class="px-3 py-2.5"><?= number_format($summary['nominal'], 0, ',', '.') ?></td>
                        <td class="px-2.5 py-2.5 text-amber-800"><?= number_format($summary['adm_tunai'], 0, ',', '.') ?></td>
                        <td class="px-2.5 py-2.5 text-amber-800"><?= number_format($summary['adm_non_tunai'], 0, ',', '.') ?></td>
                        <td class="px-2.5 py-2.5 text-blue-800"><?= number_format($summary['rek_masuk'], 0, ',', '.') ?></td>
                        <td class="px-2.5 py-2.5 text-red-700"><?= number_format($summary['rek_keluar'], 0, ',', '.') ?></td>
                        <td class="px-3 py-2.5 bg-blue-100/70">-</td>
                        <td class="px-2.5 py-2.5 text-emerald-800"><?= number_format($summary['laci_masuk'], 0, ',', '.') ?></td>
                        <td class="px-2.5 py-2.5 text-red-700"><?= number_format($summary['laci_keluar'], 0, ',', '.') ?></td>
                        <td class="px-3 py-2.5 bg-emerald-100/70">-</td>
                        <td></td>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<?= $this->include('layout/footer') ?>