@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
    <form method="POST" action="{{ route('kategori.store') }}" class="mb-4 flex gap-2 rounded-xl bg-white p-3 shadow-sm">
        @csrf
        <input name="name" value="{{ old('name') }}" placeholder="Nama kategori baru (misal: Minuman)" class="min-w-0 flex-1 rounded-lg border px-3 py-2">
        <button class="inline-flex items-center gap-1.5 rounded-lg bg-yolk-400 px-4 py-2 text-sm font-bold text-tel-900 hover:bg-yolk-500">
            <x-icon name="plus" /> Tambah
        </button>
    </form>
    @error('name') <p class="mb-3 text-sm text-red-600">{{ $message }}</p> @enderror

    <div class="rounded-xl bg-white shadow-sm">
        @forelse ($categories as $c)
            <div class="flex flex-wrap items-center gap-2 border-b px-3 py-3 last:border-0">
                <form method="POST" action="{{ route('kategori.update', $c) }}" class="flex min-w-0 flex-1 basis-56 gap-2">
                    @csrf
                    @method('PUT')
                    <input name="name" value="{{ $c->name }}" class="min-w-0 flex-1 rounded-lg border px-3 py-2 text-sm">
                    <button class="rounded-lg bg-tel-50 px-3 py-2 text-xs font-semibold text-tel-700 ring-1 ring-tel-200 hover:bg-tel-100">Simpan</button>
                </form>
                <a href="{{ route('produk.index', ['category' => $c->id]) }}" class="text-sm text-tel-600">{{ $c->products_count }} produk</a>
                <form method="POST" action="{{ route('kategori.destroy', $c) }}" onsubmit="return confirm('Hapus kategori {{ addslashes($c->name) }}?')">
                    @csrf
                    @method('DELETE')
                    <button title="Hapus" aria-label="Hapus kategori" class="inline-flex items-center rounded-lg bg-red-50 p-2 text-red-600 ring-1 ring-red-200 hover:bg-red-100">
                        <x-icon name="trash" />
                    </button>
                </form>
            </div>
        @empty
            <p class="p-6 text-center text-gray-400">Belum ada kategori.</p>
        @endforelse
    </div>
@endsection
