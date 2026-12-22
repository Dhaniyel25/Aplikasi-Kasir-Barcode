@extends('layouts.app')
@section('title', 'Shift')
@section('content')
    @php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

    @if (! $shift)
        <form method="POST" action="{{ route('shift.open') }}" class="mx-auto max-w-md space-y-4 rounded-xl bg-white p-5 shadow-sm">
            @csrf
            <div>
                <h1 class="text-lg font-bold text-tel-800">Buka shift</h1>
                <p class="text-sm text-gray-500">Hitung uang yang ada di laci kas sekarang, lalu isi sebagai modal awal.</p>
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold">Modal awal laci (Rp)</label>
                <input type="number" name="opening_cash" min="0" inputmode="numeric" value="{{ old('opening_cash', 0) }}" autofocus
                       class="w-full rounded-lg border px-3 py-3 text-lg">
                @error('opening_cash') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-tel-600 px-5 py-3 font-bold text-white hover:bg-tel-700">
                <x-icon name="check" class="h-5 w-5" /> Buka shift
            </button>
        </form>
    @else
        <div class="mx-auto max-w-md space-y-4 rounded-xl bg-white p-5 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="h-3 w-3 rounded-full bg-green-500"></span>
                <h1 class="text-lg font-bold text-tel-800">Shift sedang berjalan</h1>
            </div>

            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Kasir</span><span class="font-semibold">{{ auth()->user()->name }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Dibuka</span><span class="font-semibold">{{ $shift->opened_at->format('d/m/Y H:i') }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Modal awal</span><span class="font-semibold">{{ $rp($shift->opening_cash) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Jumlah transaksi</span><span class="font-semibold">{{ number_format($live['count']) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Total penjualan</span><span class="font-semibold">{{ $rp($live['total']) }}</span></div>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('pos.index') }}" class="inline-flex items-center justify-center rounded-lg bg-tel-600 px-4 py-2.5 font-bold text-white hover:bg-tel-700">Ke Kasir</a>
                <a href="{{ route('shift.close') }}" class="inline-flex items-center justify-center rounded-lg bg-red-50 px-4 py-2.5 font-bold text-red-600 ring-1 ring-red-200 hover:bg-red-100">Tutup shift</a>
            </div>
        </div>
    @endif

    <p class="mt-4 text-center text-sm">
        <a href="{{ route('shift.riwayat') }}" class="font-semibold text-tel-600">Lihat riwayat shift &rarr;</a>
    </p>
@endsection
