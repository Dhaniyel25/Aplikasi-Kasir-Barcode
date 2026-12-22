@php
    $s = fn ($k) => \App\Models\Setting::value($k);
    $paper = $s('paper') === '80' ? '80' : '58';
    $width = $paper === '80' ? '72mm' : '48mm';
    $fmt = fn ($n) => number_format($n, 0, ',', '.');
    $trxDisc = (int) ($sale->discount ?? 0);
@endphp
    <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $sale->code }}</title>
    <style>
        @page { size: {{ $paper }}mm auto; margin: 0; }
        body { font-family: monospace; font-size: {{ $paper === '80' ? '13px' : '11px' }}; width: {{ $width }}; margin: 0 auto; padding: 8px 2mm; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 1px 0; }
        .r { text-align: right; }
        .c { text-align: center; }
        hr { border: 0; border-top: 1px dashed #000; margin: 6px 0; }
        @media print { .no-print { display: none; } body { padding-top: 0; } }
        @media screen and (max-width: 360px) { body { width: auto; } }
    </style>
</head>
<body onload="window.print()">
<div class="c">
    <strong>{{ $s('store_name') }}</strong><br>
    @if ($s('store_address')) {{ $s('store_address') }}<br> @endif
    @if ($s('store_phone')) Telp {{ $s('store_phone') }}<br> @endif
</div>
<hr>
{{ $sale->code }}<br>
@if ($sale->status === 'void')
    <strong>*** DIBATALKAN ***</strong><br>
@endif
{{ $sale->created_at->format('d/m/Y H:i') }}<br>
Kasir: {{ $sale->user?->name ?? '-' }}
<hr>
<table>
    @foreach ($sale->items as $it)
        <tr><td colspan="2">{{ $it->name }}</td></tr>
        <tr>
            <td>{{ $it->qty }} x {{ $fmt($it->price) }}</td>
            <td class="r">{{ $fmt($it->subtotal + (int) ($it->discount ?? 0)) }}</td>
        </tr>
        @if ((int) ($it->discount ?? 0) > 0)
            <tr><td>&nbsp;&nbsp;Diskon</td><td class="r">-{{ $fmt($it->discount) }}</td></tr>
        @endif
    @endforeach
</table>
<hr>
<table>
    @if ($trxDisc > 0)
        <tr><td>SUBTOTAL</td><td class="r">{{ $fmt($sale->total + $trxDisc) }}</td></tr>
        <tr><td>DISKON</td><td class="r">-{{ $fmt($trxDisc) }}</td></tr>
    @endif
    <tr><td>TOTAL</td><td class="r"><strong>{{ $fmt($sale->total) }}</strong></td></tr>
    <tr><td>METODE</td><td class="r">{{ $sale->payment_method === 'cash' ? 'TUNAI' : strtoupper($sale->payment_method) }}</td></tr>
    @if ($sale->qris_amount > 0)
        <tr><td>QRIS</td><td class="r">{{ $fmt($sale->qris_amount) }}</td></tr>
    @endif
    @if ($sale->payment_method !== 'qris')
        <tr><td>TUNAI</td><td class="r">{{ $fmt($sale->paid - $sale->qris_amount) }}</td></tr>
        <tr><td>KEMBALI</td><td class="r">{{ $fmt($sale->change_amount) }}</td></tr>
    @endif
</table>
<hr>
<div class="c">{!! nl2br(e($s('receipt_footer'))) !!}</div>

<p class="no-print c">
    <a href="{{ route('pos.index') }}">&larr; Kembali ke kasir</a> |
    <a href="{{ route('sales.show', $sale) }}">Detail</a> |
    <a href="#" onclick="window.print();return false">Cetak lagi</a>
</p>
</body>
</html>
