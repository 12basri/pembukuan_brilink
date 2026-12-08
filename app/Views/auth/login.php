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

    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-sm border border-slate-200">
        <div class="text-center mb-6">
            <h1 class="text-xl font-bold text-blue-800">PEMBUKUAN BRILINK</h1>
            <p class="text-xs text-slate-500 mt-1">Silakan masuk untuk memulai shift kasir</p>
        </div>

        <div id="alertBox" class="hidden bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded text-xs mb-4"></div>

        <form id="formLogin" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                <input type="text" name="username" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-blue-600" placeholder="Masukkan username">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-blue-600" placeholder="••••••••">
            </div>
            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2 rounded-lg text-sm transition">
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