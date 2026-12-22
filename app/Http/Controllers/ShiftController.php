<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shift = Shift::currentFor(auth()->id());
        $live = $shift ? $shift->computeSummary() : null;

        return view('shift.index', compact('shift', 'live'));
    }

    public function open(Request $request)
    {
        if (Shift::currentFor(auth()->id())) {
            return redirect()->route('shift.index')->with('error', 'Shift Anda sudah terbuka.');
        }

        $d = $request->validate(['opening_cash' => ['required', 'integer', 'min:0']]);

        $shift = Shift::create([
            'user_id' => auth()->id(),
            'opened_at' => now(),
            'opening_cash' => $d['opening_cash'],
        ]);

        ActivityLog::record('shift', "Membuka shift #{$shift->id}, modal Rp " . number_format($d['opening_cash'], 0, ',', '.'));

        return redirect()->route('pos.index')->with('success', 'Shift dibuka. Selamat bekerja!');
    }

    public function closeForm()
    {
        $shift = Shift::currentFor(auth()->id());

        if (! $shift) {
            return redirect()->route('shift.index')->with('error', 'Tidak ada shift yang terbuka.');
        }

        return view('shift.close', compact('shift'));
    }

    public function close(Request $request)
    {
        $shift = Shift::currentFor(auth()->id());

        if (! $shift) {
            return redirect()->route('shift.index')->with('error', 'Tidak ada shift yang terbuka.');
        }

        $d = $request->validate([
            'closing_cash' => ['required', 'integer', 'min:0'],
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        $summary = $shift->computeSummary();
        $diff = (int) $d['closing_cash'] - $summary['expected'];

        $shift->update([
            'closed_at' => now(),
            'closing_cash' => $d['closing_cash'],
            'expected_cash' => $summary['expected'],
            'difference' => $diff,
            'note' => $d['note'] ?? null,
            'summary' => $summary,
        ]);

        ActivityLog::record('shift', "Menutup shift #{$shift->id}, selisih Rp " . number_format($diff, 0, ',', '.'));

        return redirect()->route('shift.show', $shift)->with('success', 'Shift ditutup.');
    }

    public function show(Shift $shift)
    {
        abort_if(auth()->user()->isKasir() && $shift->user_id !== auth()->id(), 403);

        $shift->load('user');
        $summary = $shift->isOpen() ? $shift->computeSummary() : ($shift->summary ?: $shift->computeSummary());

        return view('shift.show', compact('shift', 'summary'));
    }

    public function history(Request $request)
    {
        $shifts = Shift::with('user')
            ->when(auth()->user()->isKasir(), fn ($q) => $q->where('user_id', auth()->id()))
            ->when($request->from, fn ($q, $d) => $q->whereDate('opened_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('opened_at', '<=', $d))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('shift.history', compact('shifts'));
    }
}
