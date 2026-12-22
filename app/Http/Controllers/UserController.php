<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['users' => User::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('users.form', ['user' => new User(['role' => 'kasir', 'active' => true])]);
    }

    public function store(Request $request)
    {
        $d = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'kasir'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create($d + ['active' => true]);
        ActivityLog::record('pengguna', "Membuat akun {$user->name} ({$user->roleLabel()})");

        return redirect()->route('pengguna.index')->with('success', 'Akun dibuat.');
    }

    public function edit(User $user)
    {
        return view('users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $d = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'kasir'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);
        $active = $request->boolean('active');

        if ($user->id === auth()->id() && (! $active || $d['role'] === 'kasir')) {
            return back()->withInput()->with('error', 'Anda tidak bisa menonaktifkan atau menurunkan akun Anda sendiri.');
        }

        if (blank($d['password'] ?? null)) {
            unset($d['password']);
        }

        $user->update($d + ['active' => $active]);
        ActivityLog::record('pengguna', "Mengubah akun {$user->name} ({$user->roleLabel()}, " . ($active ? 'aktif' : 'nonaktif') . ')');

        return redirect()->route('pengguna.index')->with('success', 'Akun diperbarui.');
    }
}
