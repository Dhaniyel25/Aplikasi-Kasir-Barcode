@extends('layouts.app')
@section('title', $product->exists ? 'Ubah produk' : 'Produk baru')
@section('content')
    <form method="POST"
          action="{{ $product->exists ? route('produk.update', $product) : route('produk.store') }}"
          class="mx-auto max-w-lg space-y-4 rounded-xl bg-white p-6 shadow-sm">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        <h1 class="text-xl font-bold text-tel-800">{{ $product->exists ? 'Ubah produk' : 'Produk baru' }}</h1>

        <div>
            <label class="mb-1 block text-sm font-semibold">Barcode <span class="font-normal text-gray-500">(klik kolom, lalu scan, atau tekan 📷)</span></label>
            <div class="flex gap-2">
                <input id="barcode" name="barcode" value="{{ old('barcode', $product->barcode) }}" autocomplete="off" autofocus
                       onkeydown="if(event.key==='Enter'){event.preventDefault();document.getElementById('name').focus()}"
                       class="w-full rounded-lg border px-3 py-2 font-mono">
                <button type="button" onclick="openScanner(c => { document.getElementById('barcode').value = c; document.getElementById('name').focus(); })"
                        class="rounded-lg bg-yolk-400 px-4 text-xl hover:bg-yolk-500" title="Scan pakai kamera">📷</button>
            </div>
            @error('barcode') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Nama barang</label>
            <input id="name" name="name" value="{{ old('name', $product->name) }}" class="w-full rounded-lg border px-3 py-2">
            @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Kategori</label>
            <select name="category_id" class="w-full rounded-lg border px-3 py-2">
                <option value="">Tanpa kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected((string) old('category_id', $product->category_id) === (string) $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div>
                <label class="mb-1 block text-sm font-semibold">Harga modal</label>
                <input type="number" min="0" inputmode="numeric" name="cost" value="{{ old('cost', $product->cost ?? 0) }}" class="w-full rounded-lg border px-3 py-2">
                @error('cost') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Harga jual</label>
                <input type="number" min="0" inputmode="numeric" name="price" value="{{ old('price', $product->price) }}" class="w-full rounded-lg border px-3 py-2">
                @error('price') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Stok</label>
                <input type="number" min="0" inputmode="numeric" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" class="w-full rounded-lg border px-3 py-2">
                @error('stock') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Stok minimum <span class="font-normal text-gray-500">(peringatan stok menipis jika sisa sama atau di bawah angka ini)</span></label>
            <input type="number" min="0" inputmode="numeric" name="min_stock" value="{{ old('min_stock', $product->min_stock ?? 5) }}" class="w-full rounded-lg border px-3 py-2">
            @error('min_stock') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        @if ($product->exists)
            <p class="rounded-lg bg-yolk-50 p-3 text-xs text-yolk-600">
                Mengubah stok di sini tercatat sebagai <strong>Koreksi</strong> di Riwayat Stok. Untuk belanja barang, pakai menu <strong>Stok Masuk</strong>.
            </p>
        @endif

        <div class="flex gap-3">
            <button class="inline-flex items-center gap-2 rounded-lg bg-tel-600 px-5 py-2 font-semibold text-white hover:bg-tel-700">
                <x-icon name="check" class="h-5 w-5" /> Simpan
            </button>
            <a href="{{ route('produk.index') }}" class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-gray-600 hover:bg-gray-50">
                <x-icon name="x" /> Batal
            </a>
        </div>
    </form>

    @include('partials.camera')
@endsection
