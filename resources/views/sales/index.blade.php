@extends('layouts.app')
@section('title', 'Transaksi')
@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $badge = function ($s) {
            if ($s->status === 'void') return ['Dibatalkan', 'bg-red-100 text-red-700'];
            if ($s->returns->isNotEmpty()) return ['Ada retur', 'bg-yolk-100 text-yolk-600'];
            return ['Lunas', 'bg-green-100 text-green-700'];
        };
    @endphp

    <div class="mb-3">@include('partials.date-presets', ['routeName' => 'sales.index'])</div>

    <form method="GET" class="mb-3 grid grid-cols-2 gap-2 rounded-xl bg-white p-3 shadow-sm sm:flex sm:flex-wrap sm:items-end">
        <div class="col-span-2 sm:col-span-1">
            <label class="block px-1 text-[11px] text-gray-500">Kode transaksi</label>
            <input name="q" value="{{ request('q') }}" placeholder="Cari kode" class="w-full rounded-lg border px-3 py-2 text-sm">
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
            <label class="block px-1 text-[11px] text-gray-500">Status</label>
            <select name="status" class="w-full rounded-lg border px-3 py-2 text-sm">
                <option value="">Semua</option>
                <option value="paid" @selected(request('status') === 'paid')>Lunas</option>
                <option value="void" @selected(request('status') === 'void')>Dibatalkan</option>
            </select>
        </div>
        <div class="col-span-2 flex gap-2 sm:col-span-1">
            <button class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-tel-700 px-4 py-2 text-sm font-semibold text-white hover:bg-tel-800">
                <x-icon name="filter" /> Filter
            </button>
            <a href="{{ route('sales.index') }}" class="inline-flex items-center rounded-lg border px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">Reset</a>
        </div>
    </form>

    <div class="mb-3 flex flex-wrap gap-2 text-sm">
        <span class="rounded-lg bg-tel-100 px-3 py-1.5 text-tel-800">Transaksi lunas: <strong>{{ number_format($summary['count']) }}</strong></span>
        <span class="rounded-lg bg-tel-100 px-3 py-1.5 text-tel-800">Total penjualan: <strong>{{ $rp($summary['total']) }}</strong> <span class="text-xs text-tel-600">(sebelum retur)</span></span>
    </div>

    {{-- Tabel (layar lebar) --}}
    <div class="hidden overflow-x-auto rounded-xl bg-white shadow-sm md:block">
        <table class="w-full text-sm">
            <thead class="bg-tel-100 text-left">
            <tr>
                <th class="p-3">Kode</th>
                <th class="p-3">Waktu</th>
                <th class="p-3">Metode</th>
                <th class="p-3 text-right">Total</th>
                <th class="p-3">Status</th>
                <th class="p-3"></th>
            </tr>
            </thead>
            <tbody>
            @forelse ($sales as $s)
                @php [$bLabel, $bClass] = $badge($s); @endphp
                <tr class="border-t {{ $s->status === 'void' ? 'bg-red-50 text-gray-500' : '' }}">
                    <td class="p-3 font-mono">{{ $s->code }}</td>
                    <td class="p-3 whitespace-nowrap">{{ $s->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-3 uppercase">{{ $s->payment_method === 'cash' ? 'Tunai' : $s->payment_method }}</td>
                    <td class="p-3 text-right {{ $s->status === 'void' ? 'line-through' : '' }}">{{ $rp($s->total) }}</td>
                    <td class="p-3"><span class="rounded px-2 py-0.5 text-xs {{ $bClass }}">{{ $bLabel }}</span></td>
                    <td class="p-3 text-right"><a href="{{ route('sales.show', $s) }}" class="text-tel-600">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-center text-gray-400">Tidak ada transaksi pada filter ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Kartu (HP) --}}
    <div class="space-y-2 md:hidden">
        @forelse ($sales as $s)
            @php [$bLabel, $bClass] = $badge($s); @endphp
            <a href="{{ route('sales.show', $s) }}" class="block rounded-xl bg-white p-3 shadow-sm {{ $s->status === 'void' ? 'bg-red-50' : '' }}">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="truncate font-mono text-sm font-semibold">{{ $s->code }}</p>
                        <p class="text-xs text-gray-500">{{ $s->created_at->format('d/m/Y H:i') }} · {{ $s->payment_method === 'cash' ? 'Tunai' : strtoupper($s->payment_method) }}</p>
                    </div>
                    <span class="shrink-0 rounded px-2 py-0.5 text-xs {{ $bClass }}">{{ $bLabel }}</span>
                </div>
                <p class="mt-2 text-right text-lg font-bold {{ $s->status === 'void' ? 'text-gray-400 line-through' : 'text-tel-800' }}">{{ $rp($s->total) }}</p>
            </a>
        @empty
            <div class="rounded-xl bg-white p-6 text-center text-gray-400 shadow-sm">Tidak ada transaksi pada filter ini.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $sales->links() }}</div>
@endsection
