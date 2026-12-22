@extends('layouts.app')
@section('title', 'Riwayat Belanja')
@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-lg font-bold text-tel-800">Riwayat belanja stok</h1>
        <a href="{{ route('stok.masuk') }}" class="rounded-lg bg-tel-600 px-4 py-2 font-semibold text-white">+ Stok masuk</a>
    </div>

    <div class="space-y-3">
        @forelse ($purchases as $p)
            <div class="rounded-xl bg-white p-4 shadow-sm">
                <div class="flex flex-wrap justify-between gap-2">
                    <div>
                        <span class="font-mono text-sm font-semibold">{{ $p->code }}</span>
                        <span class="ml-2 text-sm text-gray-500">{{ $p->date->format('d/m/Y') }}</span>
                        @if ($p->supplier) <span class="ml-2 text-sm">· {{ $p->supplier }}</span> @endif
                    </div>
                    <span class="font-bold">Rp {{ number_format($p->total, 0, ',', '.') }}</span>
                </div>
                <ul class="mt-2 text-sm text-gray-700">
                    @foreach ($p->items as $it)
                        <li class="flex justify-between border-t py-1">
                            <span>{{ $it->name }} × {{ $it->qty }}</span>
                            <span>@ Rp {{ number_format($it->cost, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                @if ($p->note) <p class="mt-1 text-xs text-gray-500">{{ $p->note }}</p> @endif
            </div>
        @empty
            <div class="rounded-xl bg-white p-6 text-center text-gray-400 shadow-sm">Belum ada belanja stok.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $purchases->links() }}</div>
@endsection
