<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script src="{{ asset('js/camera-scan.js') }}"></script>

<div id="scan-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-4 shadow-xl">
        <div class="mb-2 flex items-center justify-between">
            <h2 class="font-bold text-tel-800">📷 Arahkan kamera ke barcode</h2>
            <button type="button" onclick="closeScanner()" class="rounded-lg bg-gray-200 px-3 py-1 text-sm">Tutup</button>
        </div>
        <div id="scan-reader" class="overflow-hidden rounded-lg"></div>
    </div>
</div>
