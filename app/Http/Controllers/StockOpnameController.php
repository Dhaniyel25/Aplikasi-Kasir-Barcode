<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get(['id', 'barcode', 'name', 'stock']);

        return view('stock.opname', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:products,id',
            'items.*.count' => 'required|integer|min:0',
        ]);

        $changed = 0;

        DB::transaction(function () use ($data, &$changed) {
            foreach ($data['items'] as $it) {
                $p = Product::lockForUpdate()->find($it['id']);
                $old = (int) $p->stock;
                $new = (int) $it['count'];

                if ($new === $old) {
                    continue;
                }

                $p->update(['stock' => $new]);
                StockMovement::log($p, 'adjust', $new - $old, null, 'Stok opname');
                $changed++;
            }
        });

        \App\Models\ActivityLog::record('opname', "Stok opname: $changed barang disesuaikan");
        session()->flash('success', "Stok opname disimpan. $changed barang disesuaikan.");

        return response()->json(['redirect' => route('stok.riwayat', ['type' => 'adjust'])]);
    }
}
