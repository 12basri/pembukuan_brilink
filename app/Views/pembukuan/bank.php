<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<div class="mb-6">
    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800">Rekening Bank & Deposit Agen</h1>
    <p class="text-xs sm:text-sm text-slate-500">Kelola daftar rekening operasional dan tambah deposit saldo (Top Up).</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Rekening Bank -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm h-fit">
        <h2 class="text-sm font-bold text-blue-800 uppercase tracking-wide border-b pb-3 mb-4">+ Tambah Rekening Bank</h2>
        <form method="post" action="<?= base_url('bank/simpan') ?>" class="space-y-3.5 text-xs">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Bank / Akun</label>
                <input type="text" name="nama_bank" required placeholder="Contoh: BRI 1 / MANDIRI / DANA" class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nomor Rekening</label>
                <input type="text" name="nomor_rekening" placeholder="Opsional..." class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Saldo Awal (Rp)</label>
                <input type="number" name="saldo_awal" value="0" required class="w-full border border-slate-300 rounded-lg px-3 py-2 font-bold">
            </div>
            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-2.5 rounded-lg shadow-sm transition">
                Simpan Rekening Bank
            </button>
        </form>
    </div>

    <!-- Daftar Rekening Bank + Form Top Up -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Daftar Rekening Terdaftar</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse brilink-table">
                <thead class="bg-slate-100 text-slate-700 font-bold text-center">
                    <tr>
                        <th class="px-3 py-2.5">Nama Bank</th>
                        <th class="px-3 py-2.5">No. Rekening</th>
                        <th class="px-3 py-2.5">Saldo Saat Ini</th>
                        <th class="px-3 py-2.5">Top Up Deposit</th>
                        <th class="px-3 py-2.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php if (empty($bank)) : ?>
                        <tr><td colspan="5" class="text-center py-6 text-slate-400">Belum ada data rekening bank.</td></tr>
                    <?php else : ?>
                        <?php foreach ($bank as $b) : ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-2.5 font-bold text-blue-900"><?= esc($b['nama_bank']) ?></td>
                                <td class="px-3 py-2.5 text-center"><?= esc($b['nomor_rekening'] ?: '-') ?></td>
                                <td class="px-3 py-2.5 text-right font-extrabold text-slate-800">Rp <?= number_format($b['saldo_saat_ini'], 0, ',', '.') ?></td>
                                <td class="px-3 py-2.5">
                                    <form method="post" action="<?= base_url('bank/topup/' . $b['id_bank']) ?>" class="flex items-center gap-1.5">
                                        <input type="number" name="nominal_topup" placeholder="Nominal Rp..." required class="w-28 border border-slate-300 rounded px-2 py-1 text-xs">
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-2.5 py-1 rounded font-bold">+ Tambah</button>
                                    </form>
                                </td>
                                <td class="px-3 py-2.5 text-center">
                                    <a href="<?= base_url('bank/hapus/' . $b['id_bank']) ?>" onclick="return confirm('Hapus rekening bank ini?')" class="text-red-600 hover:underline font-semibold">Hapus</a>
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