@extends('layouts.app')
@section('title', 'Laporan Shift')
@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $s = $summary;
        $diff = $shift->difference;
    @endphp

    <style>
        @media print {
            aside, header, .no-print { display: none !important; }
            .lg\:pl-64 { padding-left: 0 !important; }
            body { background: #fff !important; }
        }
    </style>

    <div class="mx-auto max-w-xl space-y-4">
        <div class="no-print flex flex-wrap items-center justify-between gap-2">
            <a href="{{ route('shift.riwayat') }}" class="text-sm text-gray-600">&larr; Riwayat shift</a>
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 rounded-lg border bg-white px-4 py-2 text-sm font-semibold text-tel-700 hover:bg-tel-50">
                <x-icon name="printer" /> Cetak
            </button>
        </div>

        <div class="space-y-4 rounded-xl bg-white p-5 shadow-sm">
            <div class="text-center">
                <h1 class="text-lg font-bold text-tel-800">{{ \App\Models\Setting::value('store_name') }}</h1>
                <p class="text-sm text-gray-500">Laporan shift #{{ $shift->id }}</p>
            </div>

            <div class="space-y-1 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Kasir</span><span class="font-semibold">{{ $shift->user->name }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Dibuka</span><span>{{ $shift->opened_at->format('d/m/Y H:i') }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Ditutup</span><span>{{ $shift->closed_at ? $shift->closed_at->format('d/m/Y H:i') : 'Masih berjalan' }}</span></div>
            </div>

            <div class="space-y-1 border-t pt-3 text-sm">
                <div class="flex justify-between"><span>Jumlah transaksi</span><span class="font-semibold">{{ number_format($s['count']) }}</span></div>
                <div class="flex justify-between"><span>Total penjualan</span><span class="font-semibold">{{ $rp($s['total']) }}</span></div>
                <div class="flex justify-between text-gray-500"><span>&nbsp;&nbsp;Diskon transaksi diberikan</span><span>{{ $rp($s['discount']) }}</span></div>
                <div class="flex justify-between text-gray-500"><span>&nbsp;&nbsp;Penjualan tunai</span><span>{{ $rp($s['cash_sales']) }}</span></div>
                <div class="flex justify-between text-gray-500"><span>&nbsp;&nbsp;Penjualan QRIS</span><span>{{ $rp($s['qris_sales']) }}</span></div>
                <div class="flex justify-between text-gray-500"><span>&nbsp;&nbsp;Retur QRIS (info)</span><span>{{ $rp($s['refund_qris']) }}</span></div>
            </div>

            <div class="space-y-1 border-t pt-3 text-sm">
                <div class="flex justify-between"><span>Modal awal laci</span><span>{{ $rp($shift->opening_cash) }}</span></div>
                <div class="flex justify-between"><span>+ Penjualan tunai</span><span>{{ $rp($s['cash_sales']) }}</span></div>
                <div class="flex justify-between"><span>− Retur tunai</span><span>{{ $rp($s['refund_cash']) }}</span></div>
                @if ($s['voided_other'] > 0)
                    <div class="flex justify-between"><span>− Pembatalan transaksi shift lain</span><span>{{ $rp($s['voided_other']) }}</span></div>
                @endif
                <div class="flex justify-between border-t pt-1 font-bold"><span>Uang seharusnya di laci</span><span>{{ $rp($s['expected']) }}</span></div>
            </div>

            @if ($shift->closed_at)
                <div class="space-y-1 border-t pt-3 text-sm">
                    <div class="flex justify-between"><span>Uang dihitung kasir</span><span class="font-semibold">{{ $rp($shift->closing_cash) }}</span></div>
                    <div class="flex items-center justify-between rounded-lg px-3 py-2 text-base font-bold {{ $diff == 0 ? 'bg-green-50 text-green-700' : ($diff > 0 ? 'bg-yolk-50 text-yolk-600' : 'bg-red-50 text-red-700') }}">
                        <span>{{ $diff == 0 ? 'Pas' : ($diff > 0 ? 'Lebih' : 'Kurang') }}</span>
                        <span>{{ $diff > 0 ? '+' : '' }}{{ $rp($diff) }}</span>
                    </div>
                    @if ($shift->note)
                        <p class="pt-1 text-gray-600">Catatan: {{ $shift->note }}</p>
                    @endif
                </div>
            @else
                <p class="rounded-lg bg-yolk-50 p-3 text-sm text-yolk-600">Shift ini belum ditutup. Angka di atas masih bisa berubah.</p>
            @endif
        </div>
    </div>
@endsection
