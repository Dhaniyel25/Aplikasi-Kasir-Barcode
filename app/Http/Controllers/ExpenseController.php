<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $query = Expense::whereBetween('date', [$from, $to]);
        $total = (int) (clone $query)->sum('amount');
        $expenses = $query->orderByDesc('date')->orderByDesc('id')->paginate(20)->withQueryString();

        return view('expenses.index', compact('expenses', 'total', 'from', 'to'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'category' => ['required', Rule::in(Expense::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1'],
        ]);

        Expense::create($data);

        return back()->with('success', 'Pengeluaran dicatat.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return back()->with('success', 'Pengeluaran dihapus.');
    }
}
