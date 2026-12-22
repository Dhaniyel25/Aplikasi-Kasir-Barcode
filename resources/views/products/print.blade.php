<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Produk</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 5px 8px; }
        th { background: #eee; text-align: left; }
        .r { text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
<h2 style="margin:0">Daftar Produk</h2>
<p style="margin:4px 0 12px">Dicetak {{ now()->format('d/m/Y H:i') }}</p>
<p class="no-print"><a href="#" onclick="window.print();return false">Cetak lagi</a></p>

<table>
    <thead>
    <tr><th>No</th><th>Barcode</th><th>Nama</th><th class="r">Modal</th><th class="r">Harga jual</th><th class="r">Stok</th></tr>
    </thead>
    <tbody>
    @foreach ($products as $i => $p)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $p->barcode }}</td>
            <td>{{ $p->name }}</td>
            <td class="r">{{ number_format($p->cost, 0, ',', '.') }}</td>
            <td class="r">{{ number_format($p->price, 0, ',', '.') }}</td>
            <td class="r">{{ $p->stock }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
    <tr>
        <td colspan="3"><strong>Total nilai stok (modal)</strong></td>
        <td class="r" colspan="3"><strong>Rp {{ number_format($products->sum(fn ($p) => $p->cost * $p->stock), 0, ',', '.') }}</strong></td>
    </tr>
    </tfoot>
</table>
</body>
</html>
