@extends('layouts.app')
@section('title', 'Pengaturan Toko')
@section('content')
    <form method="POST" action="{{ route('pengaturan.update') }}" class="mx-auto max-w-2xl space-y-5">
        @csrf
        @method('PUT')

        <div class="space-y-4 rounded-xl bg-white p-5 shadow-sm">
            <h2 class="font-bold text-tel-800">Identitas toko dan struk</h2>

            <div>
                <label class="mb-1 block text-sm font-semibold">Nama toko</label>
                <input name="store_name" value="{{ old('store_name', $s['store_name']) }}" class="w-full rounded-lg border px-3 py-2">
                @error('store_name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Alamat</label>
                <input name="store_address" value="{{ old('store_address', $s['store_address']) }}" class="w-full rounded-lg border px-3 py-2">
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-semibold">Telepon</label>
                    <input name="store_phone" value="{{ old('store_phone', $s['store_phone']) }}" class="w-full rounded-lg border px-3 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold">Ukuran kertas struk</label>
                    <select name="paper" class="w-full rounded-lg border px-3 py-2">
                        <option value="58" @selected(old('paper', $s['paper']) === '58')>58 mm (kecil)</option>
                        <option value="80" @selected(old('paper', $s['paper']) === '80')>80 mm (besar)</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Tulisan di bawah struk</label>
                <input name="receipt_footer" value="{{ old('receipt_footer', $s['receipt_footer']) }}" class="w-full rounded-lg border px-3 py-2">
            </div>
        </div>

        @if (\Illuminate\Support\Facades\Route::has('kategori.index') || \Illuminate\Support\Facades\Route::has('shift.index'))
            <div class="space-y-3 rounded-xl bg-white p-5 shadow-sm">
                <h2 class="font-bold text-tel-800">Kebijakan kasir</h2>

                @if (\Illuminate\Support\Facades\Route::has('kategori.index'))
                    <input type="hidden" name="kasir_discount_present" value="1">
                    <label class="flex items-start gap-2 text-sm">
                        <input type="checkbox" name="kasir_discount" value="1" class="mt-1" @checked($s['kasir_discount'] === '1')>
                        <span>Kasir boleh memberi diskon <span class="block text-xs text-gray-500">Jika dimatikan, hanya admin yang bisa memberi diskon.</span></span>
                    </label>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('shift.index'))
                    <input type="hidden" name="require_shift_present" value="1">
                    <label class="flex items-start gap-2 text-sm">
                        <input type="checkbox" name="require_shift" value="1" class="mt-1" @checked($s['require_shift'] === '1')>
                        <span>Wajib buka shift sebelum berjualan <span class="block text-xs text-gray-500">Kasir harus mengisi modal awal laci sebelum membuka halaman Kasir.</span></span>
                    </label>
                @endif
            </div>
        @endif

        <button class="inline-flex items-center gap-2 rounded-lg bg-tel-600 px-6 py-2.5 font-bold text-white hover:bg-tel-700">
            <x-icon name="check" class="h-5 w-5" /> Simpan pengaturan
        </button>
    </form>
@endsection
