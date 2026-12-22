@extends('layouts.app')
@section('title', $user->exists ? 'Ubah pengguna' : 'Pengguna baru')
@section('content')
    <form method="POST" action="{{ $user->exists ? route('pengguna.update', $user) : route('pengguna.store') }}"
          class="mx-auto max-w-lg space-y-4 rounded-xl bg-white p-5 shadow-sm">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <h1 class="text-lg font-bold text-tel-800">{{ $user->exists ? 'Ubah pengguna' : 'Pengguna baru' }}</h1>

        <div>
            <label class="mb-1 block text-sm font-semibold">Nama</label>
            <input name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border px-3 py-2">
            @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Email (untuk login)</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-lg border px-3 py-2">
            @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Peran</label>
            <select name="role" class="w-full rounded-lg border px-3 py-2">
                @php $role = old('role', $user->role === 'kasir' ? 'kasir' : 'admin'); @endphp
                <option value="kasir" @selected($role === 'kasir')>Kasir (hanya kasir dan transaksi miliknya)</option>
                <option value="admin" @selected($role === 'admin')>Admin (semua menu)</option>
            </select>
        </div>

        <div class="grid gap-3 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-semibold">Password {{ $user->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
                <input type="password" name="password" autocomplete="new-password" class="w-full rounded-lg border px-3 py-2">
                @error('password') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Ulangi password</label>
                <input type="password" name="password_confirmation" autocomplete="new-password" class="w-full rounded-lg border px-3 py-2">
            </div>
        </div>
        <p class="text-xs text-gray-500">Minimal 8 karakter.</p>

        @if ($user->exists)
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="active" value="1" @checked(old('active', $user->active))>
                Akun aktif <span class="text-gray-500">(hilangkan centang untuk menonaktifkan)</span>
            </label>
        @endif

        <div class="flex gap-3">
            <button class="inline-flex items-center gap-2 rounded-lg bg-tel-600 px-5 py-2 font-semibold text-white hover:bg-tel-700">
                <x-icon name="check" class="h-5 w-5" /> Simpan
            </button>
            <a href="{{ route('pengguna.index') }}" class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-gray-600 hover:bg-gray-50">
                <x-icon name="x" /> Batal
            </a>
        </div>
    </form>
@endsection
