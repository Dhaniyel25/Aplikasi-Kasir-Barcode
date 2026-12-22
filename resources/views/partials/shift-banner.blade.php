@php $shift = $shift ?? null; @endphp
@if ($shift)
    <div class="mb-3 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-white px-4 py-2 text-sm shadow-sm ring-1 ring-tel-100">
        <span><span class="mr-1 inline-block h-2.5 w-2.5 rounded-full bg-green-500"></span>Shift dibuka {{ $shift->opened_at->format('H:i') }} · modal Rp {{ number_format($shift->opening_cash, 0, ',', '.') }}</span>
        <a href="{{ route('shift.close') }}" class="font-semibold text-red-600">Tutup shift</a>
    </div>
@elseif (\App\Models\Setting::value('require_shift', '0') !== '1')
    <div class="mb-3 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-yolk-50 px-4 py-2 text-sm text-yolk-600 ring-1 ring-yolk-300">
        <span>Belum ada shift yang dibuka. Penjualan tidak masuk hitungan kas.</span>
        <a href="{{ route('shift.index') }}" class="font-semibold">Buka shift</a>
    </div>
@endif
