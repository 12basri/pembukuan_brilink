</main>

<!-- Footer -->
<footer class="bg-white border-t border-slate-200 mt-auto py-3 px-4 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-center sm:justify-between gap-2">
    <span>&copy; <?= date('Y') ?> Sistem Pembukuan Agen BRILink</span>
    <button type="button" id="btnInstallFooter" class="hidden bg-blue-900 hover:bg-blue-950 text-white px-3 py-1 rounded-lg font-bold text-[11px] shadow-sm transition">
        + Install Aplikasi BRILink
    </button>
</footer>
</div>

<script>
    // Registrasi Service Worker PWA
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('<?= base_url('sw.js') ?>');
        });
    }

    // Handler Tombol Install PWA (Footer & Header Mobile)
    let deferredPrompt;
    const btnMobile = document.getElementById('btnInstallMobile');
    const btnFooter = document.getElementById('btnInstallFooter');

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        if (btnMobile) btnMobile.classList.remove('hidden');
        if (btnFooter) btnFooter.classList.remove('hidden');
    });

    const triggerInstall = async () => {
        if (!deferredPrompt) return;
        deferredPrompt.prompt();
        await deferredPrompt.userChoice;
        deferredPrompt = null;
        if (btnMobile) btnMobile.classList.add('hidden');
        if (btnFooter) btnFooter.classList.add('hidden');
    };

    if (btnMobile) btnMobile.addEventListener('click', triggerInstall);
    if (btnFooter) btnFooter.addEventListener('click', triggerInstall);
</script>

<?= $this->renderSection('scripts') ?>
</body>

</html>