(function () {
    let scanner = null;

    function modal() { return document.getElementById('scan-modal'); }

    function beep() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const o = ctx.createOscillator();
            o.frequency.value = 880;
            o.connect(ctx.destination);
            o.start();
            setTimeout(() => { o.stop(); ctx.close(); }, 120);
        } catch (e) {}
    }

    window.closeScanner = function () {
        modal().classList.add('hidden');
        modal().classList.remove('flex');
        if (scanner) {
            const s = scanner;
            scanner = null;
            s.stop().then(() => s.clear()).catch(() => {});
        }
    };

    /** Buka kamera. callback(kodeBarcode) dipanggil sekali setelah berhasil scan. */
    window.openScanner = function (callback) {
        if (!window.isSecureContext) {
            alert('Kamera butuh HTTPS atau localhost. Lihat Langkah 20 di panduan.');
            return;
        }
        if (typeof Html5Qrcode === 'undefined') {
            alert('Library kamera belum termuat. Cek koneksi internet lalu muat ulang halaman.');
            return;
        }

        modal().classList.remove('hidden');
        modal().classList.add('flex');

        const F = Html5QrcodeSupportedFormats;
        scanner = new Html5Qrcode('scan-reader', {
            formatsToSupport: [F.EAN_13, F.EAN_8, F.UPC_A, F.UPC_E, F.CODE_128, F.CODE_39, F.QR_CODE],
            experimentalFeatures: { useBarCodeDetectorIfSupported: true },
            verbose: false,
        });

        showLoading();
        scanner.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: { width: 260, height: 150 } },
            (text) => {
                beep();
                window.closeScanner();
                if (callback) callback(text);
            },
            () => {}
        ).then(() => hideLoading()).catch((err) => {
            hideLoading();
            alert('Kamera tidak bisa dibuka: ' + err);
            window.closeScanner();
        });
    };
})();
