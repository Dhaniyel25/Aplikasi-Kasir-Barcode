@extends('layouts.app')
@section('title', 'Produk')
@section('content')
    @php
        $btnLight = 'inline-flex items-center justify-center gap-1.5 rounded-lg border border-tel-200 bg-white px-3.5 py-2 text-sm font-semibold text-tel-700 shadow-sm hover:bg-tel-50';
        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    @endphp

    <div class="mb-4 space-y-3">
        <form method="GET" class="flex gap-2">
            <div class="relative flex-1 sm:max-w-sm">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400"><x-icon name="search" /></span>
                <input name="q" value="{{ request('q') }}" placeholder="Cari nama / barcode"
                       class="w-full rounded-lg border py-2 pl-9 pr-3 text-sm focus:border-tel-500 focus:outline-none">
            </div>
            <button class="inline-flex items-center gap-1.5 rounded-lg bg-tel-700 px-4 py-2 text-sm font-semibold text-white hover:bg-tel-800">
                <x-icon name="search" /> Cari
            </button>
        </form>

        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap">
            <a href="{{ route('produk.create') }}" class="col-span-2 inline-flex items-center justify-center gap-1.5 rounded-lg bg-yolk-400 px-4 py-2 text-sm font-bold text-tel-900 shadow-sm hover:bg-yolk-500 sm:order-last sm:col-span-1 sm:ml-auto">
                <x-icon name="plus" /> Produk baru
            </a>
            <a href="{{ route('produk.import') }}" class="{{ $btnLight }}"><x-icon name="upload" /> Import</a>
            <a href="{{ route('stok.opname') }}" class="{{ $btnLight }}"><x-icon name="clipboard" /> Stok Opname</a>
            <a href="{{ route('produk.export', request()->only('q')) }}" class="{{ $btnLight }}"><x-icon name="download" /> Export</a>
            <a href="{{ route('produk.print', request()->only('q')) }}" target="_blank" class="{{ $btnLight }}"><x-icon name="printer" /> Cetak</a>
        </div>
    </div>

    {{-- Tabel (tablet dan laptop) --}}
    <div class="hidden overflow-x-auto rounded-xl bg-white shadow-sm md:block">
        <table class="w-full text-sm">
            <thead class="bg-tel-100 text-left">
            <tr>
                <th class="p-3">Barcode</th>
                <th class="p-3">Nama</th>
                <th class="p-3 text-right">Modal</th>
                <th class="p-3 text-right">Harga jual</th>
                <th class="p-3 text-center">Stok</th>
                <th class="p-3 text-right">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($products as $p)
                <tr class="border-t hover:bg-tel-50/50">
                    <td class="p-3 font-mono">{{ $p->barcode }}</td>
                    <td class="p-3">{{ $p->name }}@if ($p->category)<span class="block text-xs text-gray-500">{{ $p->category->name }}</span>@endif</td>
                    <td class="p-3 text-right whitespace-nowrap">{{ $rp($p->cost) }}</td>
                    <td class="p-3 text-right whitespace-nowrap">{{ $rp($p->price) }}</td>
                    <td class="p-3 text-center">
                        @if ($p->stock <= $p->min_stock)
                            <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-bold text-red-600">{{ $p->stock }}</span>
                        @else
                            <span class="font-semibold">{{ $p->stock }}</span>
                        @endif
                    </td>
                    <td class="p-3">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('produk.edit', $p) }}" title="Ubah" aria-label="Ubah {{ $p->name }}"
                               class="inline-flex items-center gap-1.5 rounded-lg bg-tel-50 px-3 py-1.5 text-xs font-semibold text-tel-700 ring-1 ring-tel-200 hover:bg-tel-100">
                                <x-icon name="edit" /> <span class="hidden lg:inline">Ubah</span>
                            </a>
                            <form method="POST" action="{{ route('produk.destroy', $p) }}" onsubmit="return confirm('Hapus {{ addslashes($p->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button title="Hapus" aria-label="Hapus {{ $p->name }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 ring-1 ring-red-200 hover:bg-red-100">
                                    <x-icon name="trash" /> <span class="hidden lg:inline">Hapus</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-center text-gray-400">Belum ada produk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Kartu (HP) --}}
    <div class="space-y-2 md:hidden">
        @forelse ($products as $p)
            <div class="rounded-xl bg-white p-3 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="break-words font-semibold">{{ $p->name }}</p>
                        @if ($p->category)<p class="text-xs text-gray-500">{{ $p->category->name }}</p>@endif
                        <p class="font-mono text-xs text-gray-500">{{ $p->barcode }}</p>
                    </div>
                    @if ($p->stock <= 5)
                        <span class="shrink-0 rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-bold text-red-600">Stok {{ $p->stock }}</span>
                    @else
                        <span class="shrink-0 rounded-full bg-tel-100 px-2.5 py-0.5 text-xs font-bold text-tel-700">Stok {{ $p->stock }}</span>
                    @endif
                </div>
                <div class="mt-2 flex justify-between text-sm">
                    <span class="text-gray-500">Modal <strong class="text-gray-700">{{ $rp($p->cost) }}</strong></span>
                    <span class="text-gray-500">Jual <strong class="text-tel-800">{{ $rp($p->price) }}</strong></span>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <a href="{{ route('produk.edit', $p) }}"
                       class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-tel-50 px-3 py-2 text-sm font-semibold text-tel-700 ring-1 ring-tel-200">
                        <x-icon name="edit" /> Ubah
                    </a>
                    <form method="POST" action="{{ route('produk.destroy', $p) }}" onsubmit="return confirm('Hapus {{ addslashes($p->name) }}?')">
                        @csrf
                        @method('DELETE')
                        <button class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-600 ring-1 ring-red-200">
                            <x-icon name="trash" /> Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-xl bg-white p-6 text-center text-gray-400 shadow-sm">Belum ada produk.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
@endsection
