@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('content')
    <div class="mb-3">@include('partials.date-presets', ['routeName' => 'log.index'])</div>

    <form method="GET" class="mb-3 grid grid-cols-2 gap-2 rounded-xl bg-white p-3 shadow-sm sm:flex sm:flex-wrap sm:items-end">
        <div class="col-span-2 sm:col-span-1">
            <label class="block px-1 text-[11px] text-gray-500">Cari keterangan</label>
            <input name="q" value="{{ request('q') }}" class="w-full rounded-lg border px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block px-1 text-[11px] text-gray-500">Dari</label>
            <input type="date" name="from" value="{{ request('from') }}" class="w-full rounded-lg border px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block px-1 text-[11px] text-gray-500">Sampai</label>
            <input type="date" name="to" value="{{ request('to') }}" class="w-full rounded-lg border px-3 py-2 text-sm">
        </div>
        <div class="col-span-2 sm:col-span-1">
            <label class="block px-1 text-[11px] text-gray-500">Jenis</label>
            <select name="action" class="w-full rounded-lg border px-3 py-2 text-sm">
                <option value="">Semua</option>
                @foreach ($actions as $a)
                    <option value="{{ $a }}" @selected(request('action') === $a)>{{ ucfirst($a) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-span-2 flex gap-2 sm:col-span-1">
            <button class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-tel-700 px-4 py-2 text-sm font-semibold text-white hover:bg-tel-800">
                <x-icon name="filter" /> Filter
            </button>
            <a href="{{ route('log.index') }}" class="inline-flex items-center rounded-lg border px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">Reset</a>
        </div>
    </form>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-tel-100 text-left">
            <tr>
                <th class="p-3">Waktu</th>
                <th class="p-3">Pengguna</th>
                <th class="p-3">Jenis</th>
                <th class="p-3">Keterangan</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($logs as $l)
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">{{ $l->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-3">{{ $l->user?->name ?? '-' }}</td>
                    <td class="p-3"><span class="rounded bg-tel-100 px-2 py-0.5 text-xs text-tel-700">{{ ucfirst($l->action) }}</span></td>
                    <td class="p-3">{{ $l->description }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-6 text-center text-gray-400">Belum ada catatan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
