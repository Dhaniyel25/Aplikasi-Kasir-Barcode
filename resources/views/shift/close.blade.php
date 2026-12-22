@extends('layouts.app')
@section('title', 'Tutup Shift')
@section('content')
    <form method="POST" action="{{ route('shift.close.store') }}" x-data="cashCount()"
          @submit="if (!confirm('Tutup shift sekarang? Setelah ditutup, hasilnya tidak bisa diubah.')) $event.preventDefault()"
          class="mx-auto max-w-lg space-y-4 rounded-xl bg-white p-5 shadow-sm">
        @csrf

        <div>
            <h1 class="text-lg font-bold text-tel-800">Tutup shift</h1>
            <p class="text-sm text-gray-500">Hitung <strong>semua uang di laci</strong>, lalu isi jumlah lembar atau koin tiap pecahan. Uang yang seharusnya ada akan ditampilkan setelah Anda menyimpan.</p>
        </div>

        <div class="divide-y rounded-lg border">
            <template x-for="d in denoms" :key="d">
                <div class="flex items-center justify-between gap-3 px-3 py-2">
                    <span class="w-24 font-medium" x-text="rp(d)"></span>
                    <input type="number" min="0" inputmode="numeric" placeholder="0" x-model.number="counts[d]" @input="cash = sum"
                           class="w-24 rounded-lg border px-2 py-1.5 text-center">
                    <span class="w-28 text-right text-sm text-gray-500" x-text="rp(d * (Number(counts[d]) || 0))"></span>
                </div>
            </template>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Total uang di laci (Rp)</label>
            <input type="number" name="closing_cash" min="0" inputmode="numeric" x-model="cash" required
                   class="w-full rounded-lg border px-3 py-3 text-lg font-bold">
            <p class="mt-1 text-xs text-gray-500">Terisi otomatis dari hitungan pecahan. Boleh diketik langsung jika lebih mudah.</p>
            @error('closing_cash') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Catatan (opsional)</label>
            <input name="note" value="{{ old('note') }}" placeholder="Misalnya: ada uang receh kurang" class="w-full rounded-lg border px-3 py-2">
        </div>

        <div class="grid grid-cols-2 gap-2">
            <a href="{{ route('shift.index') }}" class="inline-flex items-center justify-center rounded-lg border px-4 py-2.5 text-gray-600 hover:bg-gray-50">Batal</a>
            <button class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 font-bold text-white hover:bg-red-700">Tutup shift</button>
        </div>
    </form>

    <script>
        function cashCount() {
            return {
                denoms: [100000, 50000, 20000, 10000, 5000, 2000, 1000, 500, 200, 100],
                counts: {},
                cash: '',
                get sum() {
                    return Object.entries(this.counts).reduce((s, [d, q]) => s + Number(d) * (Number(q) || 0), 0);
                },
                rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); },
            };
        }
    </script>
@endsection
