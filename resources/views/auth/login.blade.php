<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>Login - {{ config('app.name') }}</title>
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-tel-200 to-tel-50 p-4">
<form method="POST" action="{{ route('login.attempt') }}" class="w-full max-w-sm space-y-4 rounded-2xl border-t-4 border-yolk-400 bg-white p-6 shadow-lg">
    @csrf
    <div class="text-center">
        <div class="text-4xl">🥚</div>
        <h1 class="text-xl font-bold text-tel-800">{{ config('app.name') }}</h1>
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" autofocus class="w-full rounded-lg border px-3 py-2 focus:border-tel-500 focus:outline-none">
        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold">Password</label>
        <input type="password" name="password" class="w-full rounded-lg border px-3 py-2 focus:border-tel-500 focus:outline-none">
    </div>

    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="remember" value="1"> Ingat saya
    </label>

    <button class="w-full rounded-lg bg-tel-600 py-2 font-bold text-white hover:bg-tel-700">Masuk</button>
</form>
@include('partials.loader')
</body>
</html>
