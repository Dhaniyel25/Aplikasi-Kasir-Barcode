@extends('layouts.app')
@section('title', $sale->code)
@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $isKasir = auth()->user()->isKasir();
        $canRefund = $sale->status !== 'void' && $sale->items->contains(fn ($i) => $i->qty - $i->returned_qty > 0);
        $trxDisc = (int) $sale->discount;
    @endphp

    {{-- Header --}}
    <div class="mb-3 flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <h1 class="break-all font-mono text-lg font-bold text-tel-800">{{ $sale->code }}</h1>
            <p class="text-sm text-gray-500">
                {{ $sale->created_at->format('d/m/Y H:i') }} · {{ $sale->payment_method === 'cash' ? 'Tunai' : strtoupper($sale->payment_method) }} · Kasir: {{ $sale->user?->name ?? '-' }}
            </p>
        </div>
        <div class="grid w-full grid-cols-2 gap-2 text-sm sm:flex sm:w-auto">
            <a href="{{ route('pos.receipt', $sale) }}" target="_blank"
               class="inline-flex items-center justify-center gap-1.5 rounded-lg border bg-white px-3 py-2 font-semibold text-tel-700 hover:bg-tel-50">
                <x-icon name="printer" /> Struk
            </a>
            <a href="{{ route('sales.index') }}"
               class="inline-flex items-center justify-center rounded-lg border bg-white px-3 py-2 text-gray-600 hover:bg-gray-50">&larr; Kembali</a>
        </div>
    </div>

    @if ($sale->status === 'void')
        <div class="mb-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            <strong>Transaksi dibatalkan</strong> pada {{ $sale->voided_at?->format('d/m/Y H:i') }}. Alasan: {{ $sale->void_reason }}
        </div>
    @endif

    {{-- Daftar barang --}}
    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-tel-100 text-left">
            <tr>
                <th class="p-3">Barang</th>
                <th class="hidden p-3 text-right sm:table-cell">Harga</th>
                <th class="p-3 text-center">Qty</th>
                <th class="hidden p-3 text-center sm:table-cell">Sudah diretur</th>
                <th class="p-3 text-right">Subtotal</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($sale->items as $it)
                <tr class="border-t">
                    <td class="p-3">
                        <span class="break-words">{{ $it->name }}</span>
                        <span class="block text-xs text-gray-500 sm:hidden">
                            {{ $rp($it->price) }}
                            @if ($it->returned_qty > 0) · <span class="text-yolk-600">diretur {{ $it->returned_qty }}</span> @endif
                        </span>
                        @if ($it->discount > 0)
                            <span class="block text-xs text-red-600">Diskon {{ $rp($it->discount) }}</span>
                        @endif
                    </td>
                    <td class="hidden p-3 text-right whitespace-nowrap sm:table-cell">{{ $rp($it->price) }}</td>
                    <td class="p-3 text-center">{{ $it->qty }}</td>
                    <td class="hidden p-3 text-center sm:table-cell">{{ $it->returned_qty }}</td>
                    <td class="p-3 text-right whitespace-nowrap">{{ $rp($it->subtotal) }}</td>
                </tr>
            @endforeach

            @if ($trxDisc > 0)
                <tr class="border-t">
                    <td class="p-3 sm:hidden" colspan="2">Subtotal</td>
                    <td class="hidden p-3 sm:table-cell" colspan="4">Subtotal</td>
                    <td class="p-3 text-right whitespace-nowrap">{{ $rp($sale->total + $trxDisc) }}</td>
                </tr>
                <tr class="border-t text-red-600">
                    <td class="p-3 sm:hidden" colspan="2">Diskon transaksi</td>
                    <td class="hidden p-3 sm:table-cell" colspan="4">Diskon transaksi</td>
                    <td class="p-3 text-right whitespace-nowrap">-{{ $rp($trxDisc) }}</td>
                </tr>
            @endif

            <tr class="border-t bg-tel-50 font-bold">
                <td class="p-3 sm:hidden" colspan="2">Total</td>
                <td class="hidden p-3 sm:table-cell" colspan="4">Total</td>
                <td class="p-3 text-right whitespace-nowrap">{{ $rp($sale->total) }}</td>
            </tr>
            </tbody>
        </table>
    </div>

    {{-- Riwayat retur --}}
    @if ($sale->returns->isNotEmpty())
        <div class="mt-4 rounded-xl bg-white p-4 shadow-sm">
            <h2 class="mb-2 font-semibold text-tel-800">Riwayat retur</h2>
            @foreach ($sale->returns as $r)
                <div class="border-t py-2 text-sm">
                    <div class="flex flex-wrap items-start justify-between gap-x-3 gap-y-1">
                        <span class="break-all font-mono text-xs sm:text-sm">{{ $r->code }} · {{ $r->created_at->format('d/m/Y H:i') }}</span>
                        <span class="font-semibold text-yolk-600">{{ $rp($r->refund_amount) }} ({{ $r->refund_method === 'cash' ? 'tunai' : 'QRIS' }})</span>
                    </div>
                    <p class="mt-1 break-words text-gray-600">
                        @foreach ($r->items as $ri) {{ $ri->name }} × {{ $ri->qty }}@if(! $loop->last), @endif @endforeach
                        · {{ $r->restock ? 'masuk stok lagi' : 'tidak masuk stok (rusak)' }}
                        @if ($r->reason) · {{ $r->reason }} @endif
                    </p>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Form retur (admin) --}}
    @if ($canRefund && ! $isKasir)
        <form method="POST" action="{{ route('sales.refund', $sale) }}" onsubmit="return confirm('Simpan retur ini?')"
              class="mt-4 space-y-3 rounded-xl bg-white p-4 shadow-sm">
            @csrf
            <h2 class="font-semibold text-tel-800">Retur barang</h2>
            <p class="text-xs text-gray-500">Isi jumlah yang dikembalikan. Kosongkan atau 0 untuk barang yang tidak diretur. Uang kembali dihitung sesuai yang dibayar pembeli (setelah diskon).</p>

            @foreach ($sale->items as $it)
                @php $left = $it->qty - $it->returned_qty; @endphp
                @if ($left > 0)
                    <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-2 border-t pt-2 text-sm">
                        <span class="min-w-0 flex-1 basis-40 break-words">
                            {{ $it->name }}
                            <span class="block text-xs text-gray-500 sm:inline">(bisa diretur: {{ $left }})</span>
                        </span>
                        <input type="number" name="qty[{{ $it->id }}]" min="0" max="{{ $left }}" value="0" inputmode="numeric"
                               class="w-24 rounded-lg border px-2 py-1.5 text-center">
                    </div>
                @endif
            @endforeach

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-semibold">Uang dikembalikan lewat</label>
                    <select name="refund_method" class="w-full rounded-lg border px-3 py-2">
                        <option value="cash">Tunai</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold">Alasan (opsional)</label>
                    <input name="reason" class="w-full rounded-lg border px-3 py-2">
                </div>
            </div>

            <label class="flex items-start gap-2 text-sm">
                <input type="checkbox" name="restock" value="1" checked class="mt-1">
                <span>Barang masuk stok lagi <span class="text-gray-500">(hilangkan centang jika barang rusak)</span></span>
            </label>

            <button class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-yolk-400 px-5 py-2.5 font-bold text-tel-900 hover:bg-yolk-500 sm:w-auto">
                <x-icon name="check" class="h-5 w-5" /> Simpan retur
            </button>
        </form>
    @endif

    {{-- Form batalkan transaksi (admin) --}}
    @if ($sale->status !== 'void' && $sale->returns->isEmpty() && ! $isKasir)
        <form method="POST" action="{{ route('sales.void', $sale) }}" onsubmit="return confirm('Batalkan SELURUH transaksi ini? Stok akan dikembalikan.')"
              class="mt-4 space-y-3 rounded-xl border border-red-200 bg-white p-4 shadow-sm">
            @csrf
            <h2 class="font-semibold text-red-700">Batalkan transaksi</h2>
            <p class="text-xs text-gray-500">Seluruh barang kembali ke stok dan transaksi tidak dihitung di laporan.</p>
            <input name="reason" required placeholder="Alasan pembatalan" class="w-full rounded-lg border px-3 py-2">
            @error('reason') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            <button class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-red-600 px-5 py-2.5 font-bold text-white hover:bg-red-700 sm:w-auto">
                <x-icon name="trash" class="h-5 w-5" /> Batalkan transaksi
            </button>
        </form>
    @endif
@endsection
