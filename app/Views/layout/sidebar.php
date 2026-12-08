<?php $menu = $active_menu ?? 'dashboard'; ?>

<!-- SIDEBAR MENU KIRI PENUH -->
<aside id="sidebarMenu" class="hidden lg:flex flex-col w-64 bg-gradient-to-b from-blue-950 via-blue-900 to-blue-800 text-white shrink-0 lg:sticky lg:top-0 lg:h-screen z-30 shadow-xl">
    <!-- Identitas Agen BRILink -->
    <div class="p-5 border-b border-white/10 flex items-center space-x-3">
        <div class="bg-white/15 p-2.5 rounded-xl backdrop-blur-sm shrink-0">
            <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <div class="min-w-0">
            <div class="font-extrabold text-base tracking-tight truncate">AGEN BRILINK</div>
            <span class="inline-block mt-0.5 text-[10px] font-bold bg-amber-400 text-blue-950 px-2 py-0.5 rounded-full uppercase">
                <?= esc(session()->get('role') ?? 'Kasir') ?>
            </span>
        </div>
    </div>

    <!-- Daftar Menu Navigasi -->
    <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto">
        <div class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-blue-300/80">Operasional Harian</div>

        <a href="<?= base_url('/') ?>" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition <?= $menu === 'dashboard' ? 'bg-amber-400 text-blue-950 shadow-md' : 'text-blue-100 hover:bg-white/10' ?>">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span>Dashboard Harian</span>
        </a>

        <a href="<?= base_url('transaksi/input') ?>" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition <?= $menu === 'input_transaksi' ? 'bg-amber-400 text-blue-950 shadow-md' : 'text-blue-100 hover:bg-white/10' ?>">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Input Transaksi</span>
        </a>

        <a href="<?= base_url('laporan') ?>" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition <?= $menu === 'laporan' ? 'bg-amber-400 text-blue-950 shadow-md' : 'text-blue-100 hover:bg-white/10' ?>">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <span>Laporan Keseluruhan</span>
        </a>

        <a href="<?= base_url('piutang') ?>" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition <?= $menu === 'piutang' ? 'bg-amber-400 text-blue-950 shadow-md' : 'text-blue-100 hover:bg-white/10' ?>">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
            </svg>
            <span>Catatan Piutang</span>
        </a>

        <div class="px-3 pt-4 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-blue-300/80">Pengelolaan Saldo & Master</div>

        <a href="<?= base_url('kas-laci') ?>" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition <?= $menu === 'kas_laci' ? 'bg-amber-400 text-blue-950 shadow-md' : 'text-blue-100 hover:bg-white/10' ?>">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <span>Kas Laci Harian</span>
        </a>

        <a href="<?= base_url('bank') ?>" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition <?= $menu === 'bank' ? 'bg-amber-400 text-blue-950 shadow-md' : 'text-blue-100 hover:bg-white/10' ?>">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
            </svg>
            <span>Rekening Bank</span>
        </a>

        <a href="<?= base_url('jenis-transaksi') ?>" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition <?= $menu === 'jenis_transaksi' ? 'bg-amber-400 text-blue-950 shadow-md' : 'text-blue-100 hover:bg-white/10' ?>">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
            </svg>
            <span>Jenis Transaksi</span>
        </a>
    </nav>

    <!-- Info Petugas & Tombol Keluar di Bawah Sidebar Kiri -->
    <div class="p-4 border-t border-white/10 bg-blue-950/40 space-y-3">
        <div class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-full bg-amber-400 text-blue-950 font-extrabold text-xs flex items-center justify-center shrink-0">
                <?= strtoupper(substr(session()->get('nama_lengkap') ?? 'P', 0, 1)) ?>
            </div>
            <div class="min-w-0">
                <div class="text-[10px] text-blue-300">Petugas Shift</div>
                <div class="text-xs font-bold text-white truncate"><?= esc(session()->get('nama_lengkap') ?? 'Petugas') ?></div>
            </div>
        </div>

        <a href="<?= base_url('logout') ?>" class="w-full bg-red-500/90 hover:bg-red-600 text-white py-2 px-3 rounded-xl text-xs font-bold shadow-sm transition flex items-center justify-center space-x-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            <span>Keluar</span>
        </a>
    </div>
</aside>

<!-- PEMBUKA AREA KANAN (KONTEN + FOOTER) -->
<div class="flex-1 flex flex-col min-w-0">
    <main class="flex-1 p-4 sm:p-6">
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