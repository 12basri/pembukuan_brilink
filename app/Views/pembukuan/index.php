<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<!-- Header Halaman -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800">Dashboard Pembukuan</h1>
        <p class="text-xs sm:text-sm text-slate-500">Pantau mutasi rekening, kas laci, dan keuntungan admin harian.</p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <form method="get" action="<?= base_url('/') ?>" class="flex items-center bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 shadow-sm">
            <span class="text-xs font-semibold text-slate-500 mr-2">Tanggal:</span>
            <input type="date" name="tanggal" value="<?= esc($tanggal) ?>" onchange="this.form.submit()" class="text-xs sm:text-sm font-semibold text-slate-700 focus:outline-none">
        </form>

        <a href="<?= base_url('transaksi/input') ?>" class="bg-blue-700 hover:bg-blue-800 text-white px-3.5 py-2 rounded-lg text-xs sm:text-sm font-bold shadow-sm transition">
            + Input Transaksi Baru
        </a>

        <a href="<?= base_url('transaksi/export?tanggal=' . $tanggal) ?>" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-2 rounded-lg text-xs sm:text-sm font-semibold shadow-sm transition">
            Export Excel
        </a>
    </div>
</div>

<!-- 1. KARTU KPI RINGKASAN -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-gradient-to-br from-emerald-600 to-teal-700 text-white p-4 rounded-2xl shadow-md">
        <p class="text-xs font-medium text-emerald-100 uppercase tracking-wider">Keuntungan Admin Hari Ini</p>
        <h3 class="text-2xl font-extrabold mt-1">Rp <?= number_format($rekap['total_laba_bersih'], 0, ',', '.') ?></h3>
        <div class="mt-3 pt-2 border-t border-white/15 flex justify-between text-[11px] text-emerald-100">
            <span>Tunai: <strong>Rp <?= number_format($rekap['total_adm_tunai'], 0, ',', '.') ?></strong></span>
            <span>Non-Tunai: <strong>Rp <?= number_format($rekap['total_adm_non_tunai'], 0, ',', '.') ?></strong></span>
        </div>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Nominal Transaksi</p>
        <h3 class="text-2xl font-extrabold text-slate-800 mt-1">Rp <?= number_format($rekap['total_nominal'], 0, ',', '.') ?></h3>
        <div class="mt-3 pt-2 border-t border-slate-100 text-[11px] text-slate-500">Total Volume Perputaran Uang</div>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Jumlah Transaksi</p>
        <h3 class="text-2xl font-extrabold text-slate-800 mt-1"><?= $rekap['total_transaksi'] ?> <span class="text-sm font-medium text-slate-400">Trx</span></h3>
        <div class="mt-3 pt-2 border-t border-slate-100 text-[11px] text-slate-500">Tercatat dalam buku kas hari ini</div>
    </div>

    <div class="bg-gradient-to-br from-amber-500 to-orange-600 text-white p-4 rounded-2xl shadow-md">
        <div class="flex justify-between items-start">
            <p class="text-xs font-medium text-amber-100 uppercase tracking-wider">Uang Tunai Di Laci</p>
            <a href="<?= base_url('kas-laci') ?>" class="text-[10px] bg-white/20 hover:bg-white/30 px-2 py-0.5 rounded font-bold">Atur &rarr;</a>
        </div>
        <h3 class="text-2xl font-extrabold mt-1">Rp <?= number_format($kas_laci['saldo_akhir_laci'] ?? 0, 0, ',', '.') ?></h3>
        <div class="mt-3 pt-2 border-t border-white/15 text-[11px] text-amber-100">
            Modal Awal Laci: <strong>Rp <?= number_format($kas_laci['saldo_awal_laci'] ?? 0, 0, ',', '.') ?></strong>
        </div>
    </div>
</div>

<!-- 2. SALDO REKENING PER BANK -->
<div class="mb-6">
    <div class="flex justify-between items-center mb-3">
        <h2 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Posisi Saldo Rekening Bank</h2>
        <a href="<?= base_url('bank') ?>" class="text-xs font-bold text-blue-700 hover:underline">Kelola & Top Up Rekening &rarr;</a>
    </div>
    <?php if (empty($bank)) : ?>
        <div class="bg-amber-50 border border-amber-300 text-amber-800 p-4 rounded-xl text-xs">
            Belum ada rekening bank terdaftar. Silakan buka menu <strong><a href="<?= base_url('bank') ?>" class="underline">Rekening Bank</a></strong> di sebelah kiri untuk menambahkan.
        </div>
    <?php else : ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <?php foreach ($bank as $b) : ?>
                <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-xs font-extrabold text-blue-800 uppercase"><?= esc($b['nama_bank']) ?></span>
                        <span class="text-[10px] bg-blue-50 text-blue-700 px-2 py-0.5 rounded font-medium"><?= esc($b['nomor_rekening'] ?: '-') ?></span>
                    </div>
                    <div class="text-lg font-extrabold text-slate-800 mt-1">Rp <?= number_format($b['saldo_saat_ini'], 0, ',', '.') ?></div>
                    <div class="mt-2 pt-2 border-t border-slate-100 text-[11px] text-slate-400">
                        Saldo Awal: Rp <?= number_format($b['saldo_awal'], 0, ',', '.') ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- 3. TABEL PEMBUKUAN HARIAN -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-5 py-3.5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Buku Kas & Mutasi Transaksi Hari Ini</h2>
        <span class="text-xs text-slate-500">Tanggal: <?= esc($tanggal) ?></span>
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
                    <th rowspan="2" class="px-2.5 py-2.5">Aksi</th>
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
                        <td colspan="14" class="text-center py-8 text-slate-400">Belum ada transaksi tercatat pada tanggal ini.</td>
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
                            <td class="px-2.5 py-2.5 text-center">
                                <a href="<?= base_url('transaksi/hapus/' . $t['no_transaksi']) ?>" onclick="return confirm('Batalkan transaksi ini? Saldo akan otomatis dikembalikan.')" class="text-xs bg-red-50 hover:bg-red-100 text-red-600 px-2.5 py-1 rounded font-semibold">Batal</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->include('layout/footer') ?>