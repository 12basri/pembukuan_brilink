<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<div class="mb-6">
    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800">Kas Laci Harian</h1>
    <p class="text-xs sm:text-sm text-slate-500">Atur modal uang tunai awal di laci kasir, tambah uang tunai laci, atau hapus riwayat.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Buka/Edit Modal Awal Laci -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm h-fit">
        <h2 class="text-sm font-bold text-amber-600 uppercase tracking-wide border-b pb-3 mb-4">+ Buka / Atur Modal Awal Laci</h2>
        <form method="post" action="<?= base_url('kas-laci/buka') ?>" class="space-y-4 text-xs">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="<?= esc($tanggal) ?>" required class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-slate-50 font-semibold">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nominal Uang Tunai Awal (Rp)</label>
                <input type="number" name="saldo_awal_laci" value="<?= esc($hari_ini['saldo_awal_laci'] ?? 5000000) ?>" required class="w-full border border-slate-300 rounded-lg px-3 py-2 font-bold text-sm">
            </div>
            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-2.5 rounded-lg shadow-sm transition">
                Simpan Modal Awal Laci
            </button>
        </form>
    </div>

    <!-- Riwayat Kas Laci + Tambah Saldo + Hapus -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Riwayat Buku Kas Laci</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse brilink-table">
                <thead class="bg-slate-100 text-slate-700 font-bold text-center">
                    <tr>
                        <th class="px-3 py-2.5">Tanggal</th>
                        <th class="px-3 py-2.5">Modal Awal Laci</th>
                        <th class="px-3 py-2.5">Saldo Terkini Laci</th>
                        <th class="px-3 py-2.5">Tambah Uang Laci</th>
                        <th class="px-3 py-2.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php if (empty($riwayat)) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-6 text-slate-400">Belum ada data kas laci.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($riwayat as $r) : ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-2.5 text-center font-semibold whitespace-nowrap"><?= esc($r['tanggal']) ?></td>
                                <td class="px-3 py-2.5 text-right text-slate-600">Rp <?= number_format($r['saldo_awal_laci'], 0, ',', '.') ?></td>
                                <td class="px-3 py-2.5 text-right font-extrabold text-amber-700">Rp <?= number_format($r['saldo_akhir_laci'], 0, ',', '.') ?></td>
                                <td class="px-3 py-2.5">
                                    <form method="post" action="<?= base_url('kas-laci/tambah/' . $r['id_kas']) ?>" class="flex items-center gap-1.5">
                                        <input type="number" name="nominal_tambah" placeholder="Nominal Rp..." min="1" required class="w-28 border border-slate-300 rounded px-2 py-1 text-xs">
                                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white px-2.5 py-1 rounded font-bold whitespace-nowrap">+ Tambah</button>
                                    </form>
                                </td>
                                <td class="px-3 py-2.5 text-center">
                                    <a href="<?= base_url('kas-laci/hapus/' . $r['id_kas']) ?>" onclick="return confirm('Hapus catatan kas laci tanggal <?= esc($r['tanggal']) ?>?')" class="text-red-600 hover:underline font-semibold">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>