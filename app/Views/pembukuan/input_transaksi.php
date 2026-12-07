<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<div class="mb-6">
    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800">Input Transaksi BRILink</h1>
    <p class="text-xs sm:text-sm text-slate-500">Pilih jenis alur transaksi di bawah ini; mutasi Rekening dan Laci akan dihitung otomatis.</p>
</div>

<!-- Info Saldo Terkini Sebagai Acuan Kasir -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    <div class="bg-amber-50 border border-amber-200 p-3.5 rounded-xl">
        <span class="text-[11px] font-bold text-amber-800 uppercase">Saldo Uang Tunai Laci</span>
        <div class="text-lg font-extrabold text-amber-950 mt-0.5">Rp <?= number_format($kas_laci['saldo_akhir_laci'] ?? 0, 0, ',', '.') ?></div>
    </div>
    <?php foreach ($bank as $b) : ?>
        <div class="bg-blue-50 border border-blue-200 p-3.5 rounded-xl">
            <span class="text-[11px] font-bold text-blue-800 uppercase">Saldo <?= esc($b['nama_bank']) ?></span>
            <div class="text-lg font-extrabold text-blue-950 mt-0.5">Rp <?= number_format($b['saldo_saat_ini'], 0, ',', '.') ?></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="max-w-3xl bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
    <!-- Pilihan Mode Transaksi (2 Kartu Besar) -->
    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">1. Pilih Sumber Transaksi yang Digunakan:</label>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mb-6">
        <button type="button" id="btnModeRekening" onclick="pilihMode('rekening')" class="text-left p-4 rounded-xl border-2 border-blue-600 bg-blue-50/70 transition">
            <div class="flex items-center justify-between mb-1">
                <span class="font-extrabold text-sm text-blue-900">Via Saldo Rekening</span>
                <span class="text-[10px] font-bold bg-blue-600 text-white px-2 py-0.5 rounded-full">Transfer / Top Up / PPOB</span>
            </div>
            <p class="text-[11px] text-slate-600">Saldo Rekening berkurang sesuai nominal, uang tunai masuk ke Laci.</p>
        </button>

        <button type="button" id="btnModeLaci" onclick="pilihMode('laci')" class="text-left p-4 rounded-xl border-2 border-slate-200 bg-white hover:border-amber-400 transition">
            <div class="flex items-center justify-between mb-1">
                <span class="font-extrabold text-sm text-slate-800">Via Tunai Laci</span>
                <span class="text-[10px] font-bold bg-amber-500 text-white px-2 py-0.5 rounded-full">Tarik Tunai</span>
            </div>
            <p class="text-[11px] text-slate-600">Uang tunai keluar dari Laci, saldo masuk ke Rekening Bank.</p>
        </button>
    </div>

    <!-- Form Detail Transaksi -->
    <form method="post" action="<?= base_url('transaksi/simpan') ?>" class="space-y-4 text-xs">
        <input type="hidden" name="sumber_dana" id="sumberDana" value="rekening">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Jenis Transaksi</label>
                <select name="id_jenis" id="selectJenis" required class="w-full border border-slate-300 rounded-lg px-3 py-2.5 bg-white font-medium">
                    <option value="">-- Pilih Jenis Transaksi --</option>
                    <?php foreach ($jenis as $j) : ?>
                        <option value="<?= $j['id_jenis'] ?>"><?= esc($j['nama_transaksi']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Rekening Bank / Kas Laci yang Dipakai</label>
                <select name="id_bank" id="selectBank" onchange="cekPilihanKas()" required class="w-full border border-slate-300 rounded-lg px-3 py-2.5 bg-white font-medium">
                    <option value="">-- Pilih Bank / Kas Laci --</option>
                    <option value="laci" class="font-bold text-amber-800 bg-amber-50">
                        Kas Laci (Tunai: Rp <?= number_format($kas_laci['saldo_akhir_laci'] ?? 0, 0, ',', '.') ?>)
                    </option>
                    <?php foreach ($bank as $b) : ?>
                        <option value="<?= $b['id_bank'] ?>"><?= esc($b['nama_bank']) ?> (Saldo: Rp <?= number_format($b['saldo_saat_ini'], 0, ',', '.') ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nominal Transaksi (Rp)</label>
                <input type="number" name="nominal" id="inputNominal" oninput="updatePreview()" value="0" min="1" required class="w-full border border-slate-300 rounded-lg px-3 py-2.5 font-extrabold text-sm text-slate-800">
            </div>

            <div>
                <label class="block font-semibold text-emerald-700 mb-1">Biaya Admin Tunai (+Laci)</label>
                <input type="number" name="adm_tunai" id="inputAdmTunai" oninput="updatePreview()" value="0" min="0" class="w-full border border-emerald-300 bg-emerald-50/40 rounded-lg px-3 py-2.5 font-bold text-emerald-900">
            </div>

            <div>
                <label class="block font-semibold text-blue-700 mb-1">Biaya Admin Non-Tunai (+Rekening)</label>
                <input type="number" name="adm_non_tunai" id="inputAdmNonTunai" oninput="updatePreview()" value="0" min="0" class="w-full border border-blue-300 bg-blue-50/40 rounded-lg px-3 py-2.5 font-bold text-blue-900">
            </div>
        </div>

        <div>
            <label class="block font-semibold text-slate-700 mb-1">Keterangan / Nama Pelanggan / No. Tujuan</label>
            <input type="text" name="keterangan_tambahan" placeholder="Contoh: Transfer a.n Budi / Tarik Tunai BRI..." class="w-full border border-slate-300 rounded-lg px-3 py-2.5">
        </div>

        <!-- Ringkasan Pratinjau Pergerakan Saldo -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <div class="text-[11px] font-bold text-slate-500 uppercase mb-2.5">Simulasi Mutasi Saldo Otomatis:</div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-[11px]">
                <div class="bg-white p-2.5 rounded-lg border border-blue-200">
                    <span class="text-slate-400 block">Rekening Masuk</span>
                    <strong class="text-blue-700 text-xs" id="prevRekMasuk">Rp 0</strong>
                </div>
                <div class="bg-white p-2.5 rounded-lg border border-blue-200">
                    <span class="text-slate-400 block">Rekening Keluar</span>
                    <strong class="text-red-600 text-xs" id="prevRekKeluar">Rp 0</strong>
                </div>
                <div class="bg-white p-2.5 rounded-lg border border-emerald-200">
                    <span class="text-slate-400 block">Laci Masuk</span>
                    <strong class="text-emerald-700 text-xs" id="prevLaciMasuk">Rp 0</strong>
                </div>
                <div class="bg-white p-2.5 rounded-lg border border-emerald-200">
                    <span class="text-slate-400 block">Laci Keluar</span>
                    <strong class="text-red-600 text-xs" id="prevLaciKeluar">Rp 0</strong>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="<?= base_url('/') ?>" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-600 font-semibold hover:bg-slate-50">Batal</a>
            <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-bold px-6 py-2.5 rounded-lg shadow-sm transition">
                Simpan Transaksi
            </button>
        </div>
    </form>
</div>

<script>
    const formatRp = (angka) => 'Rp ' + new Intl.NumberFormat('id-ID').format(angka || 0);

    function pilihMode(mode) {
        document.getElementById('sumberDana').value = mode;
        const btnRek = document.getElementById('btnModeRekening');
        const btnLaci = document.getElementById('btnModeLaci');
        const selBank = document.getElementById('selectBank');

        if (mode === 'rekening') {
            btnRek.className = 'text-left p-4 rounded-xl border-2 border-blue-600 bg-blue-50/70 transition';
            btnLaci.className = 'text-left p-4 rounded-xl border-2 border-slate-200 bg-white hover:border-amber-400 transition';
            if (selBank.value === 'laci') selBank.value = '';
        } else {
            btnLaci.className = 'text-left p-4 rounded-xl border-2 border-amber-500 bg-amber-50/70 transition';
            btnRek.className = 'text-left p-4 rounded-xl border-2 border-slate-200 bg-white hover:border-blue-400 transition';
        }
        updatePreview();
    }

    function cekPilihanKas() {
        const selBank = document.getElementById('selectBank').value;
        if (selBank === 'laci') {
            pilihMode('laci');
        }
        updatePreview();
    }

    function updatePreview() {
        const sumber = document.getElementById('sumberDana').value;
        const selBank = document.getElementById('selectBank').value;
        const nominal = parseFloat(document.getElementById('inputNominal').value) || 0;
        const admTunai = parseFloat(document.getElementById('inputAdmTunai').value) || 0;
        const admNonTunai = parseFloat(document.getElementById('inputAdmNonTunai').value) || 0;

        let rekMasuk = 0,
            rekKeluar = 0,
            laciMasuk = 0,
            laciKeluar = 0;

        if (selBank === 'laci') {
            // Transaksi murni memakai Kas Laci (tanpa memengaruhi saldo bank)
            laciKeluar = nominal;
            laciMasuk = admTunai;
            rekMasuk = admNonTunai;
        } else if (sumber === 'rekening') {
            rekKeluar = nominal;
            rekMasuk = admNonTunai;
            laciMasuk = nominal + admTunai;
        } else {
            // Via Tunai Laci dengan rekening bank tertentu (Tarik Tunai)
            laciKeluar = nominal;
            laciMasuk = admTunai;
            rekMasuk = nominal + admNonTunai;
        }

        document.getElementById('prevRekMasuk').textContent = formatRp(rekMasuk);
        document.getElementById('prevRekKeluar').textContent = formatRp(rekKeluar);
        document.getElementById('prevLaciMasuk').textContent = formatRp(laciMasuk);
        document.getElementById('prevLaciKeluar').textContent = formatRp(laciKeluar);
    }
</script>

<?= $this->include('layout/footer') ?>