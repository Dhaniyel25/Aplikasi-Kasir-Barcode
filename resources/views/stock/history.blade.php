@extends('layouts.app')
@section('title', 'Riwayat Stok')
@section('content')
    @php
        $types = [
            'initial' => ['Stok awal', 'bg-gray-100 text-gray-700'],
            'purchase' => ['Belanja', 'bg-green-100 text-green-700'],
            'sale' => ['Penjualan', 'bg-tel-100 text-tel-700'],
            'return' => ['Retur', 'bg-yolk-100 text-yolk-600'],
            'void' => ['Batal', 'bg-red-100 text-red-700'],
            'adjust' => ['Koreksi', 'bg-purple-100 text-purple-700'],
        ];
    @endphp

    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
        @include('partials.date-presets', ['routeName' => 'stok.riwayat'])
        <a href="{{ route('stok.masuk') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-yolk-400 px-4 py-2 text-sm font-bold text-tel-900 shadow-sm hover:bg-yolk-500">
            <x-icon name="plus" /> Stok masuk
        </a>
    </div>

    <form method="GET" class="mb-3 grid grid-cols-2 gap-2 rounded-xl bg-white p-3 shadow-sm sm:flex sm:flex-wrap sm:items-end">
        <div class="col-span-2 sm:col-span-1">
            <label class="block px-1 text-[11px] text-gray-500">Barang</label>
            <input name="q" value="{{ request('q') }}" placeholder="Nama atau barcode" class="w-full rounded-lg border px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block px-1 text-[11px] text-gray-500">Dari</label>
            <input type="date" name="from" value="{{ request('from') }}" class="w-full rounded-lg border px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block px-1 text-[11px] text-gray-500">Sampai</label>
            <input type="date" name="to" value="{{ request('to') }}" class="w-full rounded-lg border px-3 py-2 text-sm">
        </div>
        <div class="col-span-2 sm:col-span-1">
            <label class="block px-1 text-[11px] text-gray-500">Jenis</label>
            <select name="type" class="w-full rounded-lg border px-3 py-2 text-sm">
                <option value="">Semua jenis</option>
                @foreach ($types as $k => [$label])
                    <option value="{{ $k }}" @selected(request('type') === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-span-2 flex gap-2 sm:col-span-1">
            <button class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-tel-700 px-4 py-2 text-sm font-semibold text-white hover:bg-tel-800">
                <x-icon name="filter" /> Filter
            </button>
            <a href="{{ route('stok.riwayat') }}" class="inline-flex items-center rounded-lg border px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">Reset</a>
        </div>
    </form>

    {{-- Tabel (layar lebar) --}}
    <div class="hidden overflow-x-auto rounded-xl bg-white shadow-sm md:block">
        <table class="w-full text-sm">
            <thead class="bg-tel-100 text-left">
            <tr>
                <th class="p-3">Waktu</th>
                <th class="p-3">Barang</th>
                <th class="p-3">Jenis</th>
                <th class="p-3 text-right">Jumlah</th>
                <th class="p-3 text-right">Stok akhir</th>
                <th class="p-3">Referensi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($movements as $m)
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-3">{{ $m->product?->name }}</td>
                    <td class="p-3"><span class="rounded px-2 py-0.5 text-xs {{ $types[$m->type][1] ?? '' }}">{{ $types[$m->type][0] ?? $m->type }}</span></td>
                    <td class="p-3 text-right font-semibold {{ $m->qty < 0 ? 'text-red-600' : 'text-green-600' }}">{{ $m->qty > 0 ? '+' : '' }}{{ $m->qty }}</td>
                    <td class="p-3 text-right">{{ $m->stock_after }}</td>
                    <td class="p-3 text-xs text-gray-500">{{ $m->ref }} {{ $m->note }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-center text-gray-400">Tidak ada catatan stok pada filter ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Kartu (HP) --}}
    <div class="space-y-2 md:hidden">
        @forelse ($movements as $m)
            <div class="rounded-xl bg-white p-3 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <p class="min-w-0 break-words font-semibold">{{ $m->product?->name }}</p>
                    <span class="shrink-0 rounded px-2 py-0.5 text-xs {{ $types[$m->type][1] ?? '' }}">{{ $types[$m->type][0] ?? $m->type }}</span>
                </div>
                <div class="mt-2 flex items-end justify-between">
                    <div>
                        <p class="text-xs text-gray-500">{{ $m->created_at->format('d/m/Y H:i') }}</p>
                        <p class="text-xs text-gray-500">Stok akhir: <strong class="text-gray-700">{{ $m->stock_after }}</strong></p>
                    </div>
                    <p class="text-2xl font-bold {{ $m->qty < 0 ? 'text-red-600' : 'text-green-600' }}">{{ $m->qty > 0 ? '+' : '' }}{{ $m->qty }}</p>
                </div>
                @if ($m->ref || $m->note)
                    <p class="mt-1 break-words text-xs text-gray-500">{{ $m->ref }} {{ $m->note }}</p>
                @endif
            </div>
        @empty
            <div class="rounded-xl bg-white p-6 text-center text-gray-400 shadow-sm">Tidak ada catatan stok pada filter ini.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $movements->links() }}</div>
@endsection
