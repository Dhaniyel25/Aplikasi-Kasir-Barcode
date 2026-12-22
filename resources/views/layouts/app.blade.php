<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    @php $brand = \App\Models\Setting::value('store_name', config('app.name')); @endphp
    <title>@yield('title') - {{ $brand }}</title>
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="bg-tel-50 text-gray-800" x-data="{ open: false }" :class="open && 'overflow-hidden lg:overflow-auto'">
@php
    $icons = [
        'dashboard' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z',
        'cart' => 'M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z',
        'doc' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
        'cube' => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'upload' => 'M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5',
        'download' => 'M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3',
        'clipboard' => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z',
        'bag' => 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
        'cash' => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z',
        'logout' => 'M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9',
        'menu' => 'M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5',
        'close' => 'M6 18L18 6M6 6l12 12',
        'users' => 'M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z',
        'sliders' => 'M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75',
        'key' => 'M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z',
        'shield' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
        'tag' => 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3zM6 6h.008v.008H6V6z',
        'clock' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
    ];

    $isKasir = auth()->user()->isKasir();

    // [label, route, pola route aktif, icon, hanya admin?]
    $menu = [
        'Utama' => [
            ['Dashboard', 'dashboard', ['dashboard'], 'dashboard', true],
            ['Kasir', 'pos.index', ['pos.*'], 'cart', false],
            ['Shift', 'shift.index', ['shift.*'], 'clock', false],
            ['Transaksi', 'sales.index', ['sales.*'], 'doc', false],
        ],
        'Barang & Stok' => [
            ['Produk', 'produk.index', ['produk.index', 'produk.create', 'produk.edit'], 'cube', true],
            ['Kategori', 'kategori.index', ['kategori.*'], 'tag', true],
            ['Import Produk', 'produk.import', ['produk.import*'], 'upload', true],
            ['Stok Masuk', 'stok.masuk', ['stok.masuk*'], 'download', true],
            ['Stok Opname', 'stok.opname', ['stok.opname*'], 'clipboard', true],
            ['Riwayat Stok', 'stok.riwayat', ['stok.riwayat'], 'doc', true],
            ['Riwayat Belanja', 'stok.riwayat.belanja', ['stok.riwayat.belanja'], 'bag', true],
        ],
        'Keuangan' => [
            ['Pengeluaran', 'pengeluaran.index', ['pengeluaran.*'], 'cash', true],
        ],
        'Pengaturan' => [
            ['Pengguna', 'pengguna.index', ['pengguna.*'], 'users', true],
            ['Pengaturan Toko', 'pengaturan.index', ['pengaturan.*'], 'sliders', true],
            ['Log Aktivitas', 'log.index', ['log.*'], 'shield', true],
        ],
        'Akun' => [
            ['Ganti Password', 'akun.edit', ['akun.*'], 'key', false],
        ],
    ];

    $svg = fn ($k, $c = 'h-5 w-5') => '<svg width="20" height="20" class="'.$c.' shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="'.$icons[$k].'"/></svg>';
@endphp

{{-- Top bar (HP) --}}
<header class="sticky top-0 z-30 flex items-center gap-3 bg-tel-700 px-4 py-3 text-white shadow lg:hidden">
    <button type="button" @click="open = true" class="rounded-lg p-1 hover:bg-tel-600" aria-label="Buka menu">{!! $svg('menu', 'h-6 w-6') !!}</button>
    <span class="truncate font-bold text-yolk-300">🥚 {{ $brand }}</span>
    <span class="ml-auto truncate text-sm text-tel-100">@yield('title')</span>
</header>

{{-- Backdrop (HP) --}}
<div x-cloak x-show="open" x-transition.opacity @click="open = false" class="fixed inset-0 z-40 bg-black/50 lg:hidden"></div>

{{-- Sidebar --}}
<aside class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-gradient-to-b from-tel-800 to-tel-900 text-white shadow-xl transition-transform duration-200 lg:translate-x-0"
       :class="open ? '!translate-x-0' : ''">
    <div class="flex items-center justify-between px-5 py-4">
        <div class="flex min-w-0 items-center gap-2">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-yolk-400 text-xl">🥚</span>
            <span class="truncate font-bold leading-tight">{{ $brand }}</span>
        </div>
        <button type="button" @click="open = false" class="rounded-lg p-1 hover:bg-white/10 lg:hidden" aria-label="Tutup menu">{!! $svg('close') !!}</button>
    </div>

    <nav class="flex-1 space-y-5 overflow-y-auto px-3 pb-4">
        @foreach ($menu as $group => $items)
            @php
                $items = array_filter($items, fn ($i) => \Illuminate\Support\Facades\Route::has($i[1]) && ! ($isKasir && $i[4]));
            @endphp
            @if ($items)
                <div>
                    <p class="mb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-tel-300">{{ $group }}</p>
                    @foreach ($items as [$label, $route, $match, $icon])
                        @php $active = request()->routeIs(...$match); @endphp
                        <a href="{{ route($route) }}"
                           class="mb-0.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition {{ $active ? 'bg-yolk-400 font-semibold text-tel-900 shadow' : 'text-tel-100 hover:bg-white/10' }}">
                            {!! $svg($icon) !!}
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        @endforeach
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="border-t border-white/10 p-3">
        @csrf
        <div class="mb-2 flex items-center gap-3 px-2">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-tel-600 font-bold uppercase">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
            <div class="min-w-0">
                <p class="truncate text-sm">{{ auth()->user()->name }}</p>
                <p class="text-[11px] text-tel-300">{{ auth()->user()->roleLabel() }}</p>
            </div>
        </div>
        <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-white/10 px-3 py-2 text-sm hover:bg-white/20">
            {!! $svg('logout', 'h-4 w-4') !!} Keluar
        </button>
    </form>
</aside>

{{-- Konten --}}
<div class="lg:pl-64">
    <main class="mx-auto max-w-7xl p-4 lg:p-6">
        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-100 px-4 py-2 text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-100 px-4 py-2 text-red-800">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>
@include('partials.loader')
</body>
</html>
