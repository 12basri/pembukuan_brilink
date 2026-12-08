<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login - Pembukuan BRILink</title>

    <!-- PWA Meta & Manifest -->
    <meta name="theme-color" content="#1e3a8a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="BRILink Kas">
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('icons/icon-192.png') ?>">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 flex items-center justify-center min-h-screen px-4">

    <div class="bg-white p-8 rounded-2xl shadow-md w-full max-w-sm border border-slate-200">
        <!-- Logo & Judul Aplikasi -->
        <div class="text-center mb-6">
            <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-gradient-to-br from-blue-900 to-blue-700 p-2.5 flex items-center justify-center shadow-md overflow-hidden">
                <img src="<?= base_url('icons/icon-192.png') ?>" alt="Logo BRILink" class="w-full h-full object-contain rounded-xl" onerror="this.style.display='none'; document.getElementById('fallbackLogo').classList.remove('hidden');">
                <svg id="fallbackLogo" class="hidden w-9 h-9 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h1 class="text-xl font-extrabold text-blue-800 tracking-tight">PEMBUKUAN BRILINK</h1>
            <p class="text-xs text-slate-500 mt-1">Silakan masuk untuk memulai shift kasir</p>
        </div>

        <div id="alertBox" class="hidden bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded-lg text-xs mb-4"></div>

        <form id="formLogin" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                <input type="text" name="username" required class="w-full px-3 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-blue-600" placeholder="Masukkan username">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                <div class="relative">
                    <input type="password" id="inputPassword" name="password" required class="w-full pl-3 pr-10 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-blue-600" placeholder="••••••••">
                    <button type="button" id="togglePassword" title="Lihat/Sembunyikan Password" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-blue-700 focus:outline-none">
                        <!-- Ikon Mata Terbuka (Lihat Password) -->
                        <svg id="iconEyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        <!-- Ikon Mata Tertutup (Sembunyikan Password) -->
                        <svg id="iconEyeClosed" class="hidden w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 rounded-lg text-sm shadow-sm transition">
                Masuk
            </button>
        </form>

        <!-- Tombol Install PWA (Otomatis muncul jika browser mendukung instalasi) -->
        <div id="pwaInstallBox" class="hidden mt-5 pt-4 border-t border-slate-200 text-center">
            <button type="button" id="btnInstallPwa" class="w-full bg-amber-400 hover:bg-amber-500 text-blue-950 font-bold py-2 px-4 rounded-lg text-xs shadow-sm transition">
                + Install Aplikasi BRILink
            </button>
        </div>
    </div>

    <script>
        // Toggle Lihat / Sembunyikan Password
        const inputPassword = document.getElementById('inputPassword');
        const togglePassword = document.getElementById('togglePassword');
        const iconEyeOpen = document.getElementById('iconEyeOpen');
        const iconEyeClosed = document.getElementById('iconEyeClosed');

        togglePassword.addEventListener('click', () => {
            const isPassword = inputPassword.getAttribute('type') === 'password';
            inputPassword.setAttribute('type', isPassword ? 'text' : 'password');
            iconEyeOpen.classList.toggle('hidden', isPassword);
            iconEyeClosed.classList.toggle('hidden', !isPassword);
        });

        // Proses Login AJAX
        document.getElementById('formLogin').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const alertBox = document.getElementById('alertBox');

            const res = await fetch('<?= base_url('login') ?>', {
                method: 'POST',
                body: formData
            });
            const data = await res.json();

            if (res.ok && data.status === 'success') {
                window.location.href = '<?= base_url('/') ?>';
            } else {
                alertBox.textContent = data.message || 'Login gagal';
                alertBox.classList.remove('hidden');
            }
        });

        // Registrasi Service Worker PWA
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('<?= base_url('sw.js') ?>');
            });
        }

        // Handler Tombol Install PWA
        let deferredPrompt;
        const installBox = document.getElementById('pwaInstallBox');
        const btnInstall = document.getElementById('btnInstallPwa');

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            installBox.classList.remove('hidden');
        });

        btnInstall.addEventListener('click', async () => {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            await deferredPrompt.userChoice;
            deferredPrompt = null;
            installBox.classList.add('hidden');
        });
    </script>
</body>

</html>