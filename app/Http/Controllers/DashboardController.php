<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SaleReturn;
use App\Models\SaleReturnItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Carbon\CarbonPeriod;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $from = $request->filled('from') ? Carbon::parse($request->from)->startOfDay() : now()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->to)->endOfDay() : now()->endOfDay();
        $range = [$from, $to];
        $dates = [$from->toDateString(), $to->toDateString()];

        $sales = fn () => Sale::where('status', 'paid')->whereBetween('created_at', $range);
        $items = fn () => SaleItem::whereHas('sale', fn ($q) => $q->where('status', 'paid'))
            ->whereBetween('created_at', $range);
        $returns = fn () => SaleReturn::whereBetween('created_at', $range);
        $retItems = fn () => SaleReturnItem::whereBetween('created_at', $range);

        $gross = (int) $sales()->sum('total');
        $refund = (int) $returns()->sum('refund_amount');
        $refundQris = (int) $returns()->where('refund_method', 'qris')->sum('refund_amount');
        $omzet = $gross - $refund;
        $qris = (int) $sales()->sum('qris_amount') - $refundQris;
        $trx = $sales()->count();

        $hpp = (int) $items()->sum(DB::raw('cost * qty'))
            - (int) $retItems()->where('restocked', true)->sum(DB::raw('cost * qty'));
        $qty = (int) $items()->sum('qty') - (int) $retItems()->sum('qty');
        $expense = (int) Expense::whereBetween('date', $dates)->sum('amount');

        // ---- Data grafik garis (per hari) ----
        $byDay = fn ($query, string $expr, string $col = 'created_at') => $query
            ->selectRaw("DATE($col) as d, SUM($expr) as v")
            ->groupBy('d')
            ->pluck('v', 'd');

        $gSales = $byDay($sales(), 'total');
        $gRefund = $byDay($returns(), 'refund_amount');
        $gHpp = $byDay($items(), 'cost * qty');
        $gRetHpp = $byDay($retItems()->where('restocked', true), 'cost * qty');
        $gExpense = $byDay(Expense::whereBetween('date', $dates), 'amount', 'date');

        $chart = ['labels' => [], 'omzet' => [], 'gross' => [], 'net' => []];
        foreach (CarbonPeriod::create($from->copy()->startOfDay(), $to->copy()->startOfDay()) as $day) {
            $d = $day->toDateString();
            $o = (int) ($gSales[$d] ?? 0) - (int) ($gRefund[$d] ?? 0);
            $h = (int) ($gHpp[$d] ?? 0) - (int) ($gRetHpp[$d] ?? 0);
            $e = (int) ($gExpense[$d] ?? 0);

            $chart['labels'][] = $day->format('d/m');
            $chart['omzet'][] = $o;
            $chart['gross'][] = $o - $h;
            $chart['net'][] = $o - $h - $e;
        }

        return view('dashboard', [
            'from' => $from,
            'to' => $to,
            'omzet' => $omzet,
            'hpp' => $hpp,
            'grossProfit' => $omzet - $hpp,
            'expense' => $expense,
            'netProfit' => $omzet - $hpp - $expense,
            'trx' => $trx,
            'avg' => $trx ? (int) round($omzet / $trx) : 0,
            'qty' => $qty,
            'refund' => $refund,
            'qris' => $qris,
            'cash' => $omzet - $qris,
            'purchases' => (int) Purchase::whereBetween('date', $dates)->sum('total'),
            'stockValue' => (int) Product::sum(DB::raw('cost * stock')),
            'lowStock' => Product::whereColumn('stock', '<=', 'min_stock')->orderBy('stock')->limit(10)->get(),
            'top' => $items()
                ->selectRaw('name, SUM(qty - returned_qty) as sold')
                ->groupBy('name')
                ->havingRaw('SUM(qty - returned_qty) > 0')
                ->orderByDesc('sold')
                ->limit(5)
                ->get(),
            'chart' => $chart,
        ]);
    }
}
