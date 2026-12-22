@extends('layouts.app')
@section('title', 'Import Produk')
@section('content')
    <div class="mx-auto max-w-2xl space-y-4">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h1 class="mb-3 text-lg font-bold text-tel-800">Import produk dari Excel / CSV</h1>
            <ol class="list-decimal space-y-1 pl-5 text-sm text-gray-700">
                <li><a href="{{ route('produk.template') }}" class="font-semibold text-tel-600 underline">Unduh template CSV</a> (atau pakai hasil <em>Export CSV</em> dari menu Produk).</li>
                <li>Buka di Excel, isi kolom <strong>barcode, nama, modal, harga_jual, stok</strong>. Boleh copy-paste dari nota supplier.</li>
                <li>Simpan: <strong>File &gt; Save As &gt; CSV</strong>.</li>
                <li>Upload di bawah ini.</li>
            </ol>
            <p class="mt-3 rounded-lg bg-yolk-50 p-3 text-xs text-yolk-600">
                ⚠️ Excel suka mengubah barcode panjang jadi <strong>8.99E+12</strong>. Sebelum mengetik barcode, <strong>blok kolom barcode → klik kanan → Format Cells → Text</strong>.
            </p>
        </div>

        <form method="POST" action="{{ route('produk.import.store') }}" enctype="multipart/form-data" class="space-y-4 rounded-xl bg-white p-5 shadow-sm">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-semibold">File CSV</label>
                <input type="file" name="file" accept=".csv,.txt" required class="w-full rounded-lg border p-2 text-sm">
                @error('file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <p class="mb-1 text-sm font-semibold">Jika barcode sudah ada di sistem, stoknya:</p>
                <label class="mb-1 flex items-start gap-2 text-sm"><input type="radio" name="mode" value="skip" class="mt-1" checked> <span><strong>Abaikan stok</strong>: hanya perbarui nama, modal, harga jual.</span></label>
                <label class="mb-1 flex items-start gap-2 text-sm"><input type="radio" name="mode" value="replace" class="mt-1"> <span><strong>Ganti</strong> dengan angka di file (cocok untuk opname).</span></label>
                <label class="flex items-start gap-2 text-sm"><input type="radio" name="mode" value="add" class="mt-1"> <span><strong>Tambah</strong> angka di file ke stok sekarang.</span></label>
            </div>

            <button class="rounded-lg bg-tel-600 px-6 py-2 font-bold text-white hover:bg-tel-700">Import sekarang</button>
        </form>

        @if (session('import_errors'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="mb-1 font-semibold">Baris yang dilewati:</p>
                <ul class="list-disc pl-5">
                    @foreach (session('import_errors') as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection
