<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::query()
            ->when(auth()->user()->isKasir(), fn ($q) => $q->where('user_id', auth()->id()))
            ->when($request->q, fn ($q, $s) => $q->where('code', 'like', "%$s%"))
            ->when($request->from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->when(in_array($request->status, ['paid', 'void']), fn ($q) => $q->where('status', $request->status));

        $summary = [
            'count' => (clone $query)->where('status', 'paid')->count(),
            'total' => (int) (clone $query)->where('status', 'paid')->sum('total'),
        ];

        $sales = $query->with('returns')->latest('id')->paginate(20)->withQueryString();

        return view('sales.index', compact('sales', 'summary'));
    }

    public function show(Sale $sale)
    {
        abort_if(auth()->user()->isKasir() && $sale->user_id !== auth()->id(), 403);

        $sale->load('items', 'returns.items', 'user');

        return view('sales.show', compact('sale'));
    }

    /** Batalkan seluruh transaksi: stok kembali, tidak dihitung di laporan */
    public function void(Request $request, Sale $sale)
    {
        $data = $request->validate(['reason' => 'required|string|max:255']);

        try {
            DB::transaction(function () use ($sale, $data) {
                $sale = Sale::lockForUpdate()->findOrFail($sale->id);

                if ($sale->status === 'void') {
                    throw new RuntimeException('Transaksi ini sudah dibatalkan.');
                }
                if ($sale->returns()->exists()) {
                    throw new RuntimeException('Transaksi ini sudah pernah diretur, tidak bisa dibatalkan. Gunakan retur untuk sisa barang.');
                }

                foreach ($sale->items as $it) {
                    $p = Product::lockForUpdate()->find($it->product_id);
                    $p->increment('stock', $it->qty);
                    StockMovement::log($p, 'void', (int) $it->qty, $sale->code, $data['reason']);
                }

                $sale->update([
                    'status' => 'void',
                    'void_reason' => $data['reason'],
                    'voided_at' => now(),
                    'void_shift_id' => \App\Models\Shift::currentFor(auth()->id())?->id,
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        ActivityLog::record('batal', "Membatalkan {$sale->code}: {$data['reason']}");

        return back()->with('success', 'Transaksi dibatalkan dan stok dikembalikan.');
    }

    /** Retur sebagian barang */
    public function refund(Request $request, Sale $sale)
    {
        $data = $request->validate([
            'qty' => 'required|array',
            'qty.*' => 'nullable|integer|min:0',
            'refund_method' => 'required|in:cash,qris',
            'reason' => 'nullable|string|max:255',
        ]);
        $restock = $request->boolean('restock');

        try {
            [$total, $code] = DB::transaction(function () use ($sale, $data, $restock) {
                $sale = Sale::lockForUpdate()->findOrFail($sale->id);

                if ($sale->status === 'void') {
                    throw new RuntimeException('Transaksi ini sudah dibatalkan.');
                }

                $lines = [];
                foreach ($sale->items as $it) {
                    $q = (int) ($data['qty'][$it->id] ?? 0);
                    if ($q < 1) {
                        continue;
                    }
                    $left = $it->qty - $it->returned_qty;
                    if ($q > $left) {
                        throw new RuntimeException("Jumlah retur {$it->name} melebihi sisa yang bisa diretur ($left).");
                    }
                    $lines[] = [$it, $q];
                }

                if (! $lines) {
                    throw new RuntimeException('Isi jumlah retur untuk minimal satu barang.');
                }

                // Uang kembali proporsional terhadap yang benar-benar dibayar (setelah diskon barang dan diskon transaksi)
                $beforeTrxDisc = $sale->total + $sale->discount;
                $factor = $beforeTrxDisc > 0 ? $sale->total / $beforeTrxDisc : 1;
                $lineRefund = fn ($it, $q) => (int) round($it->subtotal * $q / $it->qty * $factor);

                $total = array_sum(array_map(fn ($l) => $lineRefund($l[0], $l[1]), $lines));

                $ret = SaleReturn::create([
                    'code' => 'RTR-' . now()->format('Ymd-His') . '-' . random_int(100, 999),
                    'user_id' => auth()->id(),
                    'shift_id' => \App\Models\Shift::currentFor(auth()->id())?->id,
                    'sale_id' => $sale->id,
                    'refund_amount' => $total,
                    'refund_method' => $data['refund_method'],
                    'restock' => $restock,
                    'reason' => $data['reason'] ?? null,
                ]);

                foreach ($lines as [$it, $q]) {
                    $ret->items()->create([
                        'sale_item_id' => $it->id,
                        'product_id' => $it->product_id,
                        'name' => $it->name,
                        'qty' => $q,
                        'price' => $it->price,
                        'cost' => $it->cost,
                        'subtotal' => $lineRefund($it, $q),
                        'restocked' => $restock,
                    ]);
                    $it->increment('returned_qty', $q);

                    if ($restock) {
                        $p = Product::lockForUpdate()->find($it->product_id);
                        $p->increment('stock', $q);
                        StockMovement::log($p, 'return', $q, $ret->code, 'Retur ' . $sale->code);
                    }
                }

                return [$total, $ret->code];
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        ActivityLog::record('retur', "Retur {$code} atas {$sale->code}: Rp " . number_format($total, 0, ',', '.'));

        return back()->with('success', 'Retur dicatat. Kembalikan uang Rp ' . number_format($total, 0, ',', '.') . ' ke pelanggan.');
    }
}
