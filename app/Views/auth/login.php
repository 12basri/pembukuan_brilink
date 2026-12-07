<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pembukuan BRILink</title>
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
    </div>

    <script>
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
    </script>
</body>

</html>