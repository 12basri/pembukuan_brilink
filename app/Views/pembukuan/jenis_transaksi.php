<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<div class="mb-6">
    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800">Master Jenis Transaksi</h1>
    <p class="text-xs sm:text-sm text-slate-500">Kelola pilihan kategori layanan transaksi agen BRILink.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Jenis Transaksi -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm h-fit">
        <h2 class="text-sm font-bold text-emerald-800 uppercase tracking-wide border-b pb-3 mb-4">+ Tambah Jenis Transaksi</h2>
        <form method="post" action="<?= base_url('jenis-transaksi/simpan') ?>" class="space-y-3.5 text-xs">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Transaksi</label>
                <input type="text" name="nama_transaksi" required placeholder="Contoh: Tarik Tunai / Transfer BRI / Top Up DANA" class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Keterangan</label>
                <input type="text" name="keterangan" placeholder="Catatan singkat..." class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-lg shadow-sm transition">
                Simpan Jenis Transaksi
            </button>
        </form>
    </div>

    <!-- Tabel Jenis Transaksi -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Daftar Jenis Transaksi</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse brilink-table">
                <thead class="bg-slate-100 text-slate-700 font-bold text-center">
                    <tr>
                        <th class="px-3 py-2.5 w-12">No</th>
                        <th class="px-3 py-2.5">Nama Transaksi</th>
                        <th class="px-3 py-2.5">Keterangan</th>
                        <th class="px-3 py-2.5 w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php if (empty($jenis)) : ?>
                        <tr>
                            <td colspan="4" class="text-center py-6 text-slate-400">Belum ada jenis transaksi terdaftar.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($jenis as $i => $j) : ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-2.5 text-center font-semibold"><?= $i + 1 ?></td>
                                <td class="px-3 py-2.5 font-bold text-slate-800"><?= esc($j['nama_transaksi']) ?></td>
                                <td class="px-3 py-2.5 text-slate-500"><?= esc($j['keterangan'] ?: '-') ?></td>
                                <td class="px-3 py-2.5 text-center">
                                    <a href="<?= base_url('jenis-transaksi/hapus/' . $j['id_jenis']) ?>" onclick="return confirm('Hapus jenis transaksi ini?')" class="text-red-600 hover:underline font-semibold">Hapus</a>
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