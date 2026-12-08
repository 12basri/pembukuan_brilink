<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<div class="mb-6">
    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800">Catatan Piutang Pelanggan</h1>
    <p class="text-xs sm:text-sm text-slate-500">Catat transaksi pelanggan yang belum dibayar dan kelola pelunasannya.</p>
</div>

<!-- Kartu Ringkasan Piutang -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-rose-600 text-white p-4 rounded-2xl shadow-sm">
        <span class="text-xs text-rose-100 uppercase font-semibold">Total Piutang Belum Lunas</span>
        <div class="text-2xl font-extrabold mt-1">Rp <?= number_format($rekap['total_belum_lunas'], 0, ',', '.') ?></div>
        <div class="text-[11px] text-rose-100 mt-1">Dari <?= $rekap['jumlah_orang'] ?> catatan belum dibayar</div>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <span class="text-xs text-slate-400 uppercase font-semibold">Total Piutang Sudah Lunas</span>
        <div class="text-2xl font-extrabold text-emerald-700 mt-1">Rp <?= number_format($rekap['total_sudah_lunas'], 0, ',', '.') ?></div>
        <div class="text-[11px] text-slate-500 mt-1">Sudah masuk ke Kas Laci / Rekening</div>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-center">
        <span class="text-xs text-slate-400 uppercase font-semibold mb-2">Filter Status Piutang</span>
        <div class="flex gap-1.5 text-xs">
            <a href="<?= base_url('piutang?status=semua') ?>" class="px-3 py-1.5 rounded-lg font-bold border <?= $status_filter === 'semua' ? 'bg-blue-800 text-white border-blue-800' : 'bg-slate-50 text-slate-600' ?>">Semua</a>
            <a href="<?= base_url('piutang?status=belum_lunas') ?>" class="px-3 py-1.5 rounded-lg font-bold border <?= $status_filter === 'belum_lunas' ? 'bg-rose-600 text-white border-rose-600' : 'bg-slate-50 text-slate-600' ?>">Belum Lunas</a>
            <a href="<?= base_url('piutang?status=lunas') ?>" class="px-3 py-1.5 rounded-lg font-bold border <?= $status_filter === 'lunas' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-slate-50 text-slate-600' ?>">Lunas</a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Catatan Piutang -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm h-fit">
        <h2 class="text-sm font-bold text-rose-700 uppercase tracking-wide border-b pb-3 mb-4">+ Catat Piutang Baru</h2>
        <form method="post" action="<?= base_url('piutang/simpan') ?>" class="space-y-3.5 text-xs">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" required placeholder="Contoh: Pak Budi / Ibu Ani" class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">No. HP / WhatsApp (Opsional)</label>
                <input type="text" name="no_hp" placeholder="0812..." class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nominal Transaksi (Rp)</label>
                    <input type="number" name="nominal_piutang" required min="1" placeholder="100000" class="w-full border border-slate-300 rounded-lg px-3 py-2 font-bold">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Biaya Admin (Rp)</label>
                    <input type="number" name="biaya_admin" value="0" min="0" class="w-full border border-slate-300 rounded-lg px-3 py-2 font-bold">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Potong Saldo Rekening Sekarang? (Opsional)</label>
                <select name="potong_rekening" class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    <option value="">-- Tidak Usah (Hanya Catat Piutang) --</option>
                    <?php foreach ($bank as $b) : ?>
                        <option value="<?= $b['id_bank'] ?>">Ya, Potong <?= esc($b['nama_bank']) ?> (Rp <?= number_format($b['saldo_saat_ini'], 0, ',', '.') ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Keterangan Transaksi</label>
                <input type="text" name="keterangan" placeholder="Contoh: Transfer BRI ke anak / Pulsa 50rb..." class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>

            <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-bold py-2.5 rounded-lg shadow-sm transition">
                Simpan Catatan Piutang
            </button>
        </form>
    </div>

    <!-- Daftar Piutang Pelanggan -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Daftar Piutang Pelanggan</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse brilink-table">
                <thead class="bg-slate-100 text-slate-700 font-bold text-center">
                    <tr>
                        <th class="px-3 py-2.5">Tanggal</th>
                        <th class="px-3 py-2.5">Pelanggan</th>
                        <th class="px-3 py-2.5">Total Tagihan</th>
                        <th class="px-3 py-2.5">Status</th>
                        <th class="px-3 py-2.5">Pelunasan / Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php if (empty($piutang)) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-8 text-slate-400">Belum ada catatan piutang pelanggan.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($piutang as $p) : ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-2.5 text-center whitespace-nowrap text-slate-600">
                                    <?= date('d/m/Y H:i', strtotime($p['tgl_piutang'])) ?>
                                </td>
                                <td class="px-3 py-2.5">
                                    <div class="font-bold text-slate-800"><?= esc($p['nama_pelanggan']) ?></div>
                                    <?php if (!empty($p['no_hp'])) : ?>
                                        <div class="text-[11px] text-slate-500">HP: <?= esc($p['no_hp']) ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($p['keterangan'])) : ?>
                                        <div class="text-[11px] text-slate-400 italic"><?= esc($p['keterangan']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-3 py-2.5 text-right">
                                    <div class="font-extrabold text-slate-800">Rp <?= number_format($p['total_tagihan'], 0, ',', '.') ?></div>
                                    <div class="text-[10px] text-slate-400">Pokok: <?= number_format($p['nominal_piutang'], 0, ',', '.') ?> + Adm: <?= number_format($p['biaya_admin'], 0, ',', '.') ?></div>
                                </td>
                                <td class="px-3 py-2.5 text-center">
                                    <?php if ($p['status'] === 'belum_lunas') : ?>
                                        <span class="bg-rose-100 text-rose-700 px-2.5 py-1 rounded-full font-bold text-[11px]">Belum Lunas</span>
                                    <?php else : ?>
                                        <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full font-bold text-[11px]">Lunas</span>
                                        <div class="text-[10px] text-slate-400 mt-1"><?= esc($p['metode_bayar']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-3 py-2.5">
                                    <div class="flex flex-col gap-1.5 items-center">
                                        <?php if ($p['status'] === 'belum_lunas') : ?>
                                            <form method="post" action="<?= base_url('piutang/lunasi/' . $p['id_piutang']) ?>" class="flex items-center gap-1">
                                                <select name="tujuan_dana" class="border border-slate-300 rounded px-1.5 py-1 text-[11px] bg-white">
                                                    <option value="laci">Masuk Kas Laci</option>
                                                    <?php foreach ($bank as $b) : ?>
                                                        <option value="<?= $b['id_bank'] ?>">Masuk <?= esc($b['nama_bank']) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" onclick="return confirm('Tandai piutang a.n <?= esc($p['nama_pelanggan']) ?> LUNAS?')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 py-1 rounded font-bold text-[11px]">
                                                    Lunasi
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <a href="<?= base_url('piutang/hapus/' . $p['id_piutang']) ?>" onclick="return confirm('Hapus catatan piutang ini?')" class="text-red-600 hover:underline text-[11px] font-semibold">Hapus</a>
                                    </div>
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