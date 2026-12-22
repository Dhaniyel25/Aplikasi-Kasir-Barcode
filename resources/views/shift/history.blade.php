@extends('layouts.app')
@section('title', 'Riwayat Shift')
@section('content')
    @php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

    <div class="mb-3">@include('partials.date-presets', ['routeName' => 'shift.riwayat'])</div>

    <form method="GET" class="mb-3 grid grid-cols-2 gap-2 rounded-xl bg-white p-3 shadow-sm sm:flex sm:items-end">
        <div>
            <label class="block px-1 text-[11px] text-gray-500">Dari</label>
            <input type="date" name="from" value="{{ request('from') }}" class="w-full rounded-lg border px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block px-1 text-[11px] text-gray-500">Sampai</label>
            <input type="date" name="to" value="{{ request('to') }}" class="w-full rounded-lg border px-3 py-2 text-sm">
        </div>
        <div class="col-span-2 flex gap-2 sm:col-span-1">
            <button class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-tel-700 px-4 py-2 text-sm font-semibold text-white hover:bg-tel-800">
                <x-icon name="filter" /> Filter
            </button>
            <a href="{{ route('shift.riwayat') }}" class="inline-flex items-center rounded-lg border px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">Reset</a>
        </div>
    </form>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-tel-100 text-left">
            <tr>
                <th class="p-3">Kasir</th>
                <th class="p-3">Dibuka</th>
                <th class="p-3">Ditutup</th>
                <th class="p-3 text-right">Modal</th>
                <th class="p-3 text-right">Seharusnya</th>
                <th class="p-3 text-right">Dihitung</th>
                <th class="p-3 text-right">Selisih</th>
                <th class="p-3 text-right"></th>
            </tr>
            </thead>
            <tbody>
            @forelse ($shifts as $sh)
                <tr class="border-t">
                    <td class="p-3 font-medium">{{ $sh->user->name }}</td>
                    <td class="p-3 whitespace-nowrap">{{ $sh->opened_at->format('d/m/Y H:i') }}</td>
                    <td class="p-3 whitespace-nowrap">{{ $sh->closed_at ? $sh->closed_at->format('d/m/Y H:i') : 'Berjalan' }}</td>
                    <td class="p-3 text-right whitespace-nowrap">{{ $rp($sh->opening_cash) }}</td>
                    <td class="p-3 text-right whitespace-nowrap">{{ $sh->closed_at ? $rp($sh->expected_cash) : '-' }}</td>
                    <td class="p-3 text-right whitespace-nowrap">{{ $sh->closed_at ? $rp($sh->closing_cash) : '-' }}</td>
                    <td class="p-3 text-right whitespace-nowrap font-semibold {{ ! $sh->closed_at ? '' : ($sh->difference == 0 ? 'text-green-600' : ($sh->difference > 0 ? 'text-yolk-600' : 'text-red-600')) }}">
                        {{ $sh->closed_at ? (($sh->difference > 0 ? '+' : '') . $rp($sh->difference)) : '-' }}
                    </td>
                    <td class="p-3 text-right"><a href="{{ route('shift.show', $sh) }}" class="text-tel-600">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="p-6 text-center text-gray-400">Belum ada shift.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $shifts->links() }}</div>
@endsection
