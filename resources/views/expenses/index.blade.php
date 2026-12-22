@extends('layouts.app')
@section('title', 'Pengeluaran')
@section('content')
    @php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

    <form method="POST" action="{{ route('pengeluaran.store') }}" class="mb-4 grid gap-3 rounded-xl bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-5">
        @csrf
        <div>
            <label class="mb-1 block text-xs font-semibold">Tanggal</label>
            <input type="date" name="date" value="{{ old('date', today()->toDateString()) }}" class="w-full rounded-lg border px-3 py-2">
            @error('date') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold">Kategori</label>
            <select name="category" class="w-full rounded-lg border px-3 py-2">
                @foreach (\App\Models\Expense::CATEGORIES as $c)
                    <option value="{{ $c }}" @selected(old('category') === $c)>{{ $c }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold">Keterangan</label>
            <input name="description" value="{{ old('description') }}" class="w-full rounded-lg border px-3 py-2">
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold">Jumlah (Rp)</label>
            <input type="number" min="1" inputmode="numeric" name="amount" value="{{ old('amount') }}" class="w-full rounded-lg border px-3 py-2">
            @error('amount') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="flex items-end sm:col-span-2 lg:col-span-1">
            <button class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-tel-600 py-2.5 font-semibold text-white hover:bg-tel-700">
                <x-icon name="check" class="h-5 w-5" /> Simpan
            </button>
        </div>
    </form>

    <form method="GET" class="mb-3 grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-end">
        <input type="date" name="from" value="{{ $from }}" class="rounded-lg border px-3 py-2 text-sm">
        <input type="date" name="to" value="{{ $to }}" class="rounded-lg border px-3 py-2 text-sm">
        <button class="col-span-2 inline-flex items-center justify-center gap-1.5 rounded-lg bg-tel-700 px-4 py-2 text-sm font-semibold text-white hover:bg-tel-800 sm:col-span-1">
            <x-icon name="filter" /> Filter
        </button>
        <span class="col-span-2 rounded-lg bg-red-50 px-3 py-2 text-center font-bold text-red-600 ring-1 ring-red-200 sm:col-span-1 sm:ml-auto">Total: {{ $rp($total) }}</span>
    </form>

    {{-- Tabel (tablet dan laptop) --}}
    <div class="hidden overflow-x-auto rounded-xl bg-white shadow-sm md:block">
        <table class="w-full text-sm">
            <thead class="bg-tel-100 text-left">
            <tr>
                <th class="p-3">Tanggal</th>
                <th class="p-3">Kategori</th>
                <th class="p-3">Keterangan</th>
                <th class="p-3 text-right">Jumlah</th>
                <th class="p-3 text-right">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($expenses as $e)
                <tr class="border-t hover:bg-tel-50/50">
                    <td class="p-3 whitespace-nowrap">{{ $e->date->format('d/m/Y') }}</td>
                    <td class="p-3">{{ $e->category }}</td>
                    <td class="p-3">{{ $e->description }}</td>
                    <td class="p-3 text-right whitespace-nowrap">{{ $rp($e->amount) }}</td>
                    <td class="p-3">
                        <div class="flex justify-end">
                            <form method="POST" action="{{ route('pengeluaran.destroy', $e) }}" onsubmit="return confirm('Hapus pengeluaran ini?')">
                                @csrf
                                @method('DELETE')
                                <button title="Hapus" aria-label="Hapus pengeluaran"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 ring-1 ring-red-200 hover:bg-red-100">
                                    <x-icon name="trash" /> <span class="hidden lg:inline">Hapus</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-6 text-center text-gray-400">Belum ada pengeluaran pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Kartu (HP) --}}
    <div class="space-y-2 md:hidden">
        @forelse ($expenses as $e)
            <div class="rounded-xl bg-white p-3 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="font-semibold">{{ $e->category }}</p>
                        <p class="text-xs text-gray-500">{{ $e->date->format('d/m/Y') }}</p>
                    </div>
                    <p class="shrink-0 text-lg font-bold text-red-600">{{ $rp($e->amount) }}</p>
                </div>
                @if ($e->description)
                    <p class="mt-1 break-words text-sm text-gray-600">{{ $e->description }}</p>
                @endif
                <form method="POST" action="{{ route('pengeluaran.destroy', $e) }}" onsubmit="return confirm('Hapus pengeluaran ini?')" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-600 ring-1 ring-red-200">
                        <x-icon name="trash" /> Hapus
                    </button>
                </form>
            </div>
        @empty
            <div class="rounded-xl bg-white p-6 text-center text-gray-400 shadow-sm">Belum ada pengeluaran pada periode ini.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $expenses->links() }}</div>
@endsection
