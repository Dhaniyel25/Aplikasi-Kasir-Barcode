@php
    $base = request()->except(['from', 'to', 'page']);
    $curFrom = request('from') ?: null;
    $curTo = request('to') ?: null;
    $today = today()->toDateString();
    $presets = [
        ['Semua', null, null, 'filter'],
        ['Hari ini', $today, $today, 'sun'],
        ['7 hari', today()->subDays(6)->toDateString(), $today, 'calendar'],
        ['Bulan ini', today()->startOfMonth()->toDateString(), $today, 'chart'],
    ];
@endphp
<div class="grid grid-cols-4 gap-1 rounded-xl bg-white p-1 shadow-sm ring-1 ring-tel-100 sm:inline-grid">
    @foreach ($presets as [$label, $pf, $pt, $icon])
        @php $on = $curFrom === $pf && $curTo === $pt; @endphp
        <a href="{{ route($routeName, $pf ? array_merge($base, ['from' => $pf, 'to' => $pt]) : $base) }}"
           class="inline-flex items-center justify-center gap-1.5 rounded-lg px-2 py-2 text-xs font-semibold transition sm:px-3.5 sm:text-sm {{ $on ? 'bg-tel-600 text-white shadow' : 'text-tel-700 hover:bg-tel-50' }}">
            <x-icon :name="$icon" class="hidden h-4 w-4 sm:block" /> {{ $label }}
        </a>
    @endforeach
</div>
