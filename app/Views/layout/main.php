<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard Pembukuan BRILink') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        table.brilink-table th,
        table.brilink-table td {
            border: 1px solid #e2e8f0;
        }

        .table-scroll::-webkit-scrollbar {
            height: 8px;
        }

        .table-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- Navbar Gradien Atas -->
    <nav class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 text-white shadow-lg sticky top-0 z-30">
        <div class="px-4 sm:px-6 py-3.5 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <!-- Tombol Toggle Sidebar di Mobile -->
                <button onclick="document.getElementById('sidebarMenu').classList.toggle('hidden')" class="lg:hidden bg-white/15 p-2 rounded-lg text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <div class="bg-white/15 p-2 rounded-lg backdrop-blur-sm">
                    <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center space-x-2">
                        <span class="font-extrabold text-base sm:text-lg tracking-tight">AGEN BRILINK</span>
                        <span class="text-[10px] font-bold bg-amber-400 text-blue-950 px-2 py-0.5 rounded-full uppercase">
                            <?= esc(session()->get('role') ?? 'Kasir') ?>
                        </span>
                    </div>
                    <p class="text-[11px] text-blue-200 hidden sm:block">Sistem Pembukuan & Monitoring Kas Harian</p>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="text-right hidden sm:block">
                    <div class="text-xs text-blue-200">Petugas Shift</div>
                    <div class="text-sm font-semibold"><?= esc(session()->get('nama_lengkap') ?? 'Petugas') ?></div>
                </div>
                <a href="<?= base_url('logout') ?>" class="bg-red-500/90 hover:bg-red-600 text-white px-3.5 py-2 rounded-lg text-xs font-semibold shadow-sm transition flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>Keluar</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Wrapper Utama: Sidebar Kiri + Konten Kanan -->
    <div class="flex flex-1">
        <?php $menu = $active_menu ?? 'dashboard'; ?>

        <!-- SIDEBAR MENU KIRI -->
        <aside id="sidebarMenu" class="hidden lg:flex flex-col w-64 bg-white border-r border-slate-200 shrink-0 justify-between">
            <div class="p-4 space-y-1.5">
                <div class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">Menu Utama</div>

                <a href="<?= base_url('/') ?>" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition <?= $menu === 'dashboard' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' ?>">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Dashboard & Transaksi</span>
                </a>

                <div class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Pengelolaan Saldo & Master</div>

                <a href="<?= base_url('kas-laci') ?>" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition <?= $menu === 'kas_laci' ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' ?>">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span>Kas Laci Harian</span>
                </a>

                <a href="<?= base_url('bank') ?>" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition <?= $menu === 'bank' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' ?>">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                    <span>Rekening Bank</span>
                </a>

                <a href="<?= base_url('jenis-transaksi') ?>" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition <?= $menu === 'jenis_transaksi' ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' ?>">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                    <span>Jenis Transaksi</span>
                </a>
            </div>

            <div class="p-4 border-t border-slate-100 text-[11px] text-slate-400">
                Pembukuan Agen BRILink &copy; <?= date('Y') ?>
            </div>
        </aside>

        <!-- KONTEN HALAMAN UTAMA -->
        <main class="flex-1 p-4 sm:p-6 overflow-x-hidden">
            <!-- Notifikasi Global -->
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="mb-5 bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold flex justify-between items-center">
                    <span><?= esc(session()->getFlashdata('success')) ?></span>
                    <button onclick="this.parentElement.remove()" class="font-bold text-base">&times;</button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="mb-5 bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-xl text-xs font-semibold flex justify-between items-center">
                    <span><?= esc(session()->getFlashdata('error')) ?></span>
                    <button onclick="this.parentElement.remove()" class="font-bold text-base">&times;</button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <?= $this->renderSection('scripts') ?>
</body>

</html>