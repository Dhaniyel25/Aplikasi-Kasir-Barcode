<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function history(Request $request)
    {
        $movements = StockMovement::with('product:id,name,barcode')
            ->when($request->q, fn ($q, $s) => $q->whereHas(
                'product',
                fn ($p) => $p->where('name', 'like', "%$s%")->orWhere('barcode', 'like', "%$s%")
            ))
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('stock.history', compact('movements'));
    }
}
