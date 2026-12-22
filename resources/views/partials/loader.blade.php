<div id="global-loader" style="display:none" class="fixed inset-0 z-[100] items-center justify-center bg-white/60 backdrop-blur-sm" role="status" aria-label="Memuat">
    <div class="relative flex h-16 w-16 items-center justify-center">
        <div class="absolute inset-0 animate-spin rounded-full border-4 border-dashed border-tel-600"></div>
        <div class="h-3 w-3 rounded-full bg-yolk-400"></div>
    </div>
</div>

<script>
    (function () {
        if (window.__loaderReady) return; // skrip ini hanya dipasang sekali
        window.__loaderReady = true;

        let count = 0, timer = null, failsafe = null;
        const el = () => document.getElementById('global-loader');

        window.showLoading = function () {
            count++;
            if (count === 1) timer = setTimeout(() => { const e = el(); if (e) e.style.display = 'flex'; }, 150);
        };

        window.hideLoading = function () {
            count = Math.max(0, count - 1);
            if (count === 0) {
                clearTimeout(timer);
                const e = el(); if (e) e.style.display = 'none';
            }
        };

        function reset() {
            count = 0;
            clearTimeout(timer);
            clearTimeout(failsafe);
            const e = el(); if (e) e.style.display = 'none';
        }

        function navigating() {
            showLoading();
            clearTimeout(failsafe);
            failsafe = setTimeout(reset, 20000); // pengaman otomatis
        }

        // fetch milik Turbo (pindah halaman / kirim form) ditangani lewat event Turbo di bawah
        function isTurbo(input, init) {
            const h = (init && init.headers) || (input && input.headers);
            if (!h) return false;
            return h.get ? !!h.get('X-Turbo-Request-Id') : !!h['X-Turbo-Request-Id'];
        }

        // Semua fetch lain (bayar, simpan, dll.)
        const _fetch = window.fetch.bind(window);
        window.fetch = function (input, init) {
            const url = String(input && input.url ? input.url : input);
            if (isTurbo(input, init) || /\/cari(\?|$)/.test(url) || (init && init.noLoader)) return _fetch(input, init);
            showLoading();
            return _fetch(input, init).finally(hideLoading);
        };

        // Turbo: pindah halaman dan kirim form
        document.addEventListener('turbo:visit', navigating);
        document.addEventListener('turbo:submit-start', navigating);
        document.addEventListener('turbo:load', reset);
        document.addEventListener('turbo:render', reset);
        document.addEventListener('turbo:fetch-request-error', reset);
        document.addEventListener('turbo:submit-end', function (e) {
            if (!e.detail.success) reset(); // form gagal/validasi: matikan loading
        });

        // Link unduhan/cetak: biarkan browser memprosesnya langsung (bukan lewat Turbo)
        document.addEventListener('turbo:before-visit', function (e) {
            if (/export|template|print|struk|receipt/i.test(new URL(e.detail.url).pathname)) {
                e.preventDefault();
                window.location.href = e.detail.url;
            }
        });

        // Tombol Kembali browser
        window.addEventListener('pageshow', function (e) { if (e.persisted) reset(); });
    })();
</script>
