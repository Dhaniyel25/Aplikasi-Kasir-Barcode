<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('items')->latest('date')->latest('id')->paginate(15);

        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        return view('purchases.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'supplier' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.cost' => 'required|integer|min:0',
        ]);

        $purchase = DB::transaction(function () use ($data) {
            $code = 'PB-' . now()->format('Ymd-His') . '-' . random_int(100, 999);
            $total = 0;
            $rows = [];

            foreach ($data['items'] as $it) {
                $p = Product::lockForUpdate()->findOrFail($it['id']);
                $qty = (int) $it['qty'];
                $cost = (int) $it['cost'];

                // Modal rata-rata tertimbang
                $newCost = $p->stock > 0
                    ? (int) round(($p->stock * $p->cost + $qty * $cost) / ($p->stock + $qty))
                    : $cost;

                $p->update(['cost' => $newCost, 'stock' => $p->stock + $qty]);
                StockMovement::log($p, 'purchase', $qty, $code, $data['supplier'] ?? null, $cost);

                $total += $qty * $cost;
                $rows[] = [
                    'product_id' => $p->id,
                    'name' => $p->name,
                    'qty' => $qty,
                    'cost' => $cost,
                    'subtotal' => $qty * $cost,
                ];
            }

            $purchase = Purchase::create([
                'code' => $code,
                'supplier' => $data['supplier'] ?? null,
                'date' => $data['date'],
                'total' => $total,
                'note' => $data['note'] ?? null,
            ]);
            $purchase->items()->createMany($rows);

            return $purchase;
        });

        session()->flash('success', "Stok masuk tersimpan ({$purchase->code}).");

        return response()->json(['redirect' => route('stok.riwayat')]);
    }
}
