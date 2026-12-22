@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('pengguna.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-yolk-400 px-4 py-2 text-sm font-bold text-tel-900 shadow-sm hover:bg-yolk-500">
            <x-icon name="plus" /> Pengguna baru
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-tel-100 text-left">
            <tr>
                <th class="p-3">Nama</th>
                <th class="p-3">Email</th>
                <th class="p-3">Peran</th>
                <th class="p-3">Status</th>
                <th class="p-3 text-right">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($users as $u)
                <tr class="border-t">
                    <td class="p-3 font-medium">{{ $u->name }}</td>
                    <td class="p-3">{{ $u->email }}</td>
                    <td class="p-3">
                        <span class="rounded px-2 py-0.5 text-xs {{ $u->isKasir() ? 'bg-tel-100 text-tel-700' : 'bg-purple-100 text-purple-700' }}">{{ $u->roleLabel() }}</span>
                    </td>
                    <td class="p-3">
                        <span class="rounded px-2 py-0.5 text-xs {{ $u->active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">{{ $u->active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="p-3 text-right">
                        <a href="{{ route('pengguna.edit', $u) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-tel-50 px-3 py-1.5 text-xs font-semibold text-tel-700 ring-1 ring-tel-200 hover:bg-tel-100">
                            <x-icon name="edit" /> Ubah
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
