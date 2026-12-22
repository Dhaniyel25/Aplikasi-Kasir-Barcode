@extends('layouts.app')
@section('title', 'Ganti Password')
@section('content')
    <form method="POST" action="{{ route('akun.update') }}" class="mx-auto max-w-md space-y-4 rounded-xl bg-white p-5 shadow-sm">
        @csrf
        @method('PUT')

        <div>
            <h1 class="text-lg font-bold text-tel-800">Ganti password</h1>
            <p class="text-sm text-gray-500">{{ auth()->user()->name }} · {{ auth()->user()->email }}</p>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Password sekarang</label>
            <input type="password" name="current_password" autocomplete="current-password" class="w-full rounded-lg border px-3 py-2">
            @error('current_password') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-semibold">Password baru (minimal 8 karakter)</label>
            <input type="password" name="password" autocomplete="new-password" class="w-full rounded-lg border px-3 py-2">
            @error('password') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-semibold">Ulangi password baru</label>
            <input type="password" name="password_confirmation" autocomplete="new-password" class="w-full rounded-lg border px-3 py-2">
        </div>

        <button class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-tel-600 px-5 py-2.5 font-semibold text-white hover:bg-tel-700">
            <x-icon name="check" class="h-5 w-5" /> Simpan password
        </button>
    </form>
@endsection
