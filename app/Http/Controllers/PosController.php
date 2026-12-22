<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PosController extends Controller
{
    private function canDiscount(): bool
    {
        return ! auth()->user()->isKasir() || Setting::value('kasir_discount', '1') === '1';
    }

    public function index()
    {
        $shift = \App\Models\Shift::currentFor(auth()->id());

        if (! $shift && Setting::value('require_shift', '0') === '1') {
            return redirect()->route('shift.index')->with('error', 'Buka shift dulu sebelum berjualan.');
        }

        return view('pos.index', ['canDiscount' => $this->canDiscount(), 'shift' => $shift]);
    }

    public function lookup(string $barcode)
    {
        $p = Product::where('barcode', trim($barcode))->first(['id', 'barcode', 'name', 'price', 'stock']);

        return $p
            ? response()->json($p)
            : response()->json(['message' => 'Tidak ditemukan'], 404);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.discount' => 'nullable|integer|min:0',
            'discount_type' => 'nullable|in:rp,percent',
            'discount_value' => 'nullable|integer|min:0',
            'method' => 'required|in:cash,qris,split',
            'cash' => 'nullable|integer|min:0',
            'qris' => 'nullable|integer|min:0',
        ]);

        $canDiscount = $this->canDiscount();

        $shift = \App\Models\Shift::currentFor(auth()->id());
        if (! $shift && Setting::value('require_shift', '0') === '1') {
            throw ValidationException::withMessages(['shift' => 'Buka shift dulu sebelum berjualan.']);
        }

        $sale = DB::transaction(function () use ($data, $canDiscount, $shift) {
            $subtotal = 0;
            $rows = [];
            $moves = [];

            foreach ($data['items'] as $it) {
                $p = Product::lockForUpdate()->findOrFail($it['id']);

                if ($p->stock < $it['qty']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$p->name} tidak cukup (sisa {$p->stock}).",
                    ]);
                }

                $gross = $p->price * $it['qty'];
                $disc = $canDiscount ? min((int) ($it['discount'] ?? 0), $gross) : 0;
                $sub = $gross - $disc;
                $subtotal += $sub;

                $rows[] = [
                    'product_id' => $p->id,
                    'name' => $p->name,
                    'price' => $p->price,
                    'cost' => $p->cost,
                    'qty' => $it['qty'],
                    'discount' => $disc,
                    'subtotal' => $sub,
                ];
                $p->decrement('stock', $it['qty']);
                $moves[] = [$p, (int) $it['qty']];
            }

            // Diskon seluruh transaksi
            $trxDisc = 0;
            $val = (int) ($data['discount_value'] ?? 0);
            if ($canDiscount && $val > 0) {
                $trxDisc = ($data['discount_type'] ?? 'rp') === 'percent'
                    ? (int) round($subtotal * min($val, 100) / 100)
                    : min($val, $subtotal);
            }
            $total = $subtotal - $trxDisc;

            $method = $data['method'];
            $qris = match ($method) {
                'qris' => $total,
                'split' => (int) ($data['qris'] ?? 0),
                default => 0,
            };

            if ($method === 'split' && ($qris < 1 || $qris >= $total)) {
                throw ValidationException::withMessages(['qris' => 'Nominal QRIS harus lebih dari 0 dan kurang dari total.']);
            }

            $cashDue = $total - $qris;
            $cash = $method === 'qris' ? 0 : (int) ($data['cash'] ?? 0);

            if ($cash < $cashDue) {
                throw ValidationException::withMessages(['cash' => 'Uang tunai kurang.']);
            }

            $sale = Sale::create([
                'code' => 'TRX-' . now()->format('Ymd-His') . '-' . random_int(100, 999),
                'user_id' => auth()->id(),
                'shift_id' => $shift?->id,
                'payment_method' => $method,
                'total' => $total,
                'discount' => $trxDisc,
                'qris_amount' => $qris,
                'paid' => $cash + $qris,
                'change_amount' => $cash - $cashDue,
            ]);
            $sale->items()->createMany($rows);

            foreach ($moves as [$p, $qty]) {
                StockMovement::log($p, 'sale', -$qty, $sale->code);
            }

            return $sale;
        });

        return response()->json(['receipt_url' => route('pos.receipt', $sale)]);
    }

    public function receipt(Sale $sale)
    {
        $sale->load('items', 'user');

        return view('pos.receipt', compact('sale'));
    }
}
