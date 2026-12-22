@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $cards = [
            ['Omzet (setelah retur)', $rp($omzet), 'text-tel-800'],
            ['Modal terjual (HPP)', $rp($hpp), 'text-gray-900'],
            ['Laba kotor', $rp($grossProfit), $grossProfit < 0 ? 'text-red-600' : 'text-green-600'],
            ['Pengeluaran', $rp($expense), 'text-red-600'],
            ['Laba bersih', $rp($netProfit), $netProfit < 0 ? 'text-red-600' : 'text-green-600'],
            ['Transaksi', number_format($trx), 'text-gray-900'],
            ['Barang terjual', number_format($qty) . ' pcs', 'text-gray-900'],
            ['Retur (uang kembali)', $rp($refund), 'text-yolk-600'],
            ['Belanja stok (info)', $rp($purchases), 'text-gray-900'],
            ['Nilai stok (modal tertahan)', $rp($stockValue), 'text-gray-900'],
        ];

        $isToday = $from->isToday() && $to->isToday();
        $is7 = $from->toDateString() === today()->subDays(6)->toDateString() && $to->isToday();
        $isMonth = $from->toDateString() === today()->startOfMonth()->toDateString()
            && in_array($to->toDateString(), [today()->toDateString(), today()->endOfMonth()->toDateString()]);
                $pill = fn ($on) => 'inline-flex items-center justify-center gap-1.5 rounded-lg px-2 py-2 text-sm font-semibold transition sm:px-3.5 '
            . ($on ? 'bg-tel-600 text-white shadow' : 'text-tel-700 hover:bg-tel-50');

        $hasChartData = array_sum(array_map('abs', $chart['omzet'])) + array_sum(array_map('abs', $chart['net'])) > 0;
    @endphp

    <div class="mb-4 flex flex-wrap items-end gap-3">
        <div class="grid w-full grid-cols-3 gap-1 rounded-xl bg-white p-1 shadow-sm ring-1 ring-tel-100 sm:inline-grid sm:w-auto">
            <a href="{{ route('dashboard', ['from' => today()->toDateString(), 'to' => today()->toDateString()]) }}" class="{{ $pill($isToday) }}">
                <x-icon name="sun" /> Hari ini
            </a>
            <a href="{{ route('dashboard', ['from' => today()->subDays(6)->toDateString(), 'to' => today()->toDateString()]) }}" class="{{ $pill($is7) }}">
                <x-icon name="calendar" /> 7 hari
            </a>
            <a href="{{ route('dashboard', ['from' => today()->startOfMonth()->toDateString(), 'to' => today()->toDateString()]) }}" class="{{ $pill($isMonth) }}">
                <x-icon name="chart" /> Bulan ini
            </a>
        </div>

        <form method="GET" class="flex flex-wrap items-end gap-2 rounded-xl bg-white p-2 shadow-sm ring-1 ring-tel-100">
            <div>
                <label class="block px-1 text-[11px] text-gray-500">Dari</label>
                <input type="date" name="from" value="{{ $from->toDateString() }}" class="rounded-lg border px-3 py-1.5 text-sm">
            </div>
            <div>
                <label class="block px-1 text-[11px] text-gray-500">Sampai</label>
                <input type="date" name="to" value="{{ $to->toDateString() }}" class="rounded-lg border px-3 py-1.5 text-sm">
            </div>
            <button class="inline-flex items-center gap-1.5 rounded-lg bg-tel-700 px-4 py-2 text-sm font-semibold text-white hover:bg-tel-800">
                <x-icon name="filter" /> Tampilkan
            </button>
        </form>
    </div>

    <div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-5">
        @foreach ($cards as [$label, $value, $color])
            <div class="rounded-xl border-l-4 border-yolk-400 bg-white p-4 shadow-sm">
                <p class="text-xs text-gray-500">{{ $label }}</p>
                <p class="mt-1 text-lg font-bold {{ $color }}">{{ $value }}</p>
            </div>
        @endforeach
    </div>
    <p class="mt-2 text-xs text-gray-500">Belanja stok tidak dihitung sebagai pengeluaran. Angkanya hanya informasi.</p>

    {{-- Grafik garis --}}
    <div class="mt-4 rounded-xl bg-white p-4 shadow-sm">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-tel-800">Tren omzet dan laba per hari</h2>
            <span class="text-xs text-gray-500">{{ $from->format('d/m/Y') }} – {{ $to->format('d/m/Y') }}</span>
        </div>

        @if ($hasChartData)
            <div class="relative h-64 sm:h-80">
                <canvas id="trendChart"></canvas>
            </div>
            @if (count($chart['labels']) === 1)
                <p class="mt-2 text-xs text-gray-500">Periode 1 hari tampil sebagai titik. Pilih <strong>7 hari</strong> atau <strong>Bulan ini</strong> untuk melihat garis.</p>
            @endif
        @else
            <p class="py-12 text-center text-sm text-gray-400">Belum ada transaksi pada periode ini.</p>
        @endif
    </div>

    <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <div class="rounded-xl bg-white p-4 shadow-sm">
            <h2 class="mb-3 font-semibold text-tel-800">Pembayaran</h2>
            <div class="flex justify-between text-sm"><span>Tunai</span><span class="font-semibold">{{ $rp($cash) }}</span></div>
            <div class="mt-1 flex justify-between text-sm"><span>QRIS</span><span class="font-semibold">{{ $rp($qris) }}</span></div>
        </div>

        <div class="rounded-xl bg-white p-4 shadow-sm">
            <h2 class="mb-3 font-semibold text-tel-800">5 barang terlaris</h2>
            @forelse ($top as $t)
                <div class="flex justify-between border-t py-1.5 text-sm">
                    <span>{{ $t->name }}</span>
                    <span class="font-semibold">{{ $t->sold }} pcs</span>
                </div>
            @empty
                <p class="text-sm text-gray-400">Belum ada data.</p>
            @endforelse
        </div>

        <div class="rounded-xl bg-white p-4 shadow-sm">
            <h2 class="mb-3 font-semibold text-tel-800">Stok menipis (5 atau kurang)</h2>
            @forelse ($lowStock as $p)
                <div class="flex justify-between border-t py-1.5 text-sm">
                    <span>{{ $p->name }}</span>
                    <span class="font-bold {{ $p->stock <= 0 ? 'text-red-600' : 'text-yolk-600' }}">{{ $p->stock }}</span>
                </div>
            @empty
                <p class="text-sm text-gray-400">Semua stok aman.</p>
            @endforelse
        </div>
    </div>

    @if ($hasChartData)
        <script>
            (function () {
                const data = @js($chart);

                const rp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
                const short = (v) => {
                    const a = Math.abs(v), s = v < 0 ? '-' : '';
                    if (a >= 1000000) return s + (a / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt';
                    if (a >= 1000) return s + (a / 1000).toLocaleString('id-ID', { maximumFractionDigits: 0 }) + ' rb';
                    return String(v);
                };

                function draw() {
                    const el = document.getElementById('trendChart');
                    if (!el) return;
                    const many = data.labels.length > 31;

                    new Chart(el, {
                        type: 'line',
                        data: {
                            labels: data.labels,
                            datasets: [
                                { label: 'Omzet', data: data.omzet, borderColor: '#217786', backgroundColor: 'rgba(33,119,134,0.12)', fill: true, tension: 0.3, borderWidth: 2.5, pointRadius: many ? 0 : 3, pointHoverRadius: 5 },
                                { label: 'Laba kotor', data: data.gross, borderColor: '#16a34a', backgroundColor: '#16a34a', tension: 0.3, borderWidth: 2, pointRadius: many ? 0 : 3, pointHoverRadius: 5 },
                                { label: 'Laba bersih', data: data.net, borderColor: '#f59e0b', backgroundColor: '#f59e0b', tension: 0.3, borderWidth: 2, pointRadius: many ? 0 : 3, pointHoverRadius: 5 },
                            ],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: { mode: 'index', intersect: false },
                            plugins: {
                                legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
                                tooltip: { callbacks: { label: (c) => ' ' + c.dataset.label + ': ' + rp(c.parsed.y) } },
                            },
                            scales: {
                                x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 12 } },
                                y: { ticks: { callback: short }, grid: { color: 'rgba(0,0,0,0.06)' } },
                            },
                        },
                    });
                }

                // Muat Chart.js sekali, lalu gambar (aman dengan Turbo)
                if (window.Chart) { draw(); return; }
                let s = document.getElementById('chartjs-lib');
                if (!s) {
                    s = document.createElement('script');
                    s.id = 'chartjs-lib';
                    s.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js';
                    document.head.appendChild(s);
                }
                s.addEventListener('load', draw);
            })();
        </script>
    @endif
@endsection
