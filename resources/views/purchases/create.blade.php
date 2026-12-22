@extends('layouts.app')
@section('title', 'Stok Masuk')
@section('content')
    <div x-data="purchase()" x-init="$refs.q.focus()" class="grid gap-4 lg:grid-cols-3">

        <div class="space-y-3 lg:col-span-2">
            <div class="rounded-xl bg-white p-3 shadow-sm sm:p-4">
                <label class="mb-1 block text-sm font-semibold">Cari barang / scan barcode</label>
                <div class="flex gap-2">
                    <input x-ref="q" x-model="q" @keydown.enter.prevent="find()" @input.debounce.500ms="find()"
                           autocomplete="off" placeholder="Nama atau barcode..."
                           class="min-w-0 flex-1 rounded-lg border-2 border-tel-400 px-4 py-3 focus:outline-none">
                    <button type="button" @click="scanCam()" class="rounded-lg bg-yolk-400 px-4 text-xl hover:bg-yolk-500" title="Scan pakai kamera">📷</button>
                </div>
                <p x-show="msg" x-text="msg" class="mt-2 text-sm font-semibold text-red-600" style="display:none"></p>

                <div x-show="results.length" class="mt-2 divide-y rounded-lg border" style="display:none">
                    <template x-for="p in results" :key="p.id">
                        <button type="button" @click="add(p)" class="flex w-full justify-between gap-2 p-3 text-left text-sm hover:bg-tel-50">
                            <span class="break-words" x-text="p.name"></span>
                            <span class="shrink-0 text-gray-500">stok <span x-text="p.stock"></span></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="rounded-xl bg-white shadow-sm">
                <template x-for="(it, i) in items" :key="it.id">
                    <div class="flex flex-wrap items-end gap-x-3 gap-y-2 border-b px-3 py-3 last:border-0">
                        <div class="min-w-0 flex-1 basis-40">
                            <p class="break-words font-medium" x-text="it.name"></p>
                            <p class="text-xs text-gray-500">stok sekarang <span x-text="it.stock"></span></p>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase text-gray-400">Jumlah</label>
                            <input type="number" min="1" inputmode="numeric" x-model="it.qty" class="w-20 rounded-lg border px-2 py-1.5">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase text-gray-400">Modal / pcs</label>
                            <input type="number" min="0" inputmode="numeric" x-model="it.cost" class="w-28 rounded-lg border px-2 py-1.5">
                        </div>
                        <div class="min-w-[5.5rem] text-right">
                            <p class="text-[10px] uppercase text-gray-400">Subtotal</p>
                            <p class="font-semibold" x-text="rp((Number(it.qty)||0) * (Number(it.cost)||0))"></p>
                        </div>
                        <button type="button" @click="items.splice(i, 1)" title="Hapus" aria-label="Hapus barang"
                                class="inline-flex items-center rounded-lg bg-red-50 p-2 text-red-600 ring-1 ring-red-200 hover:bg-red-100">
                            <x-icon name="trash" />
                        </button>
                    </div>
                </template>
                <p x-show="!items.length" class="p-6 text-center text-gray-400">Belum ada barang. Cari atau scan barang yang dibeli.</p>
            </div>
        </div>

        <div class="h-fit space-y-3 rounded-xl bg-white p-4 shadow-sm lg:sticky lg:top-4">
            <div>
                <label class="mb-1 block text-sm font-semibold">Tanggal belanja</label>
                <input type="date" x-model="date" class="w-full rounded-lg border px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Supplier (opsional)</label>
                <input x-model="supplier" class="w-full rounded-lg border px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Catatan (opsional)</label>
                <input x-model="note" class="w-full rounded-lg border px-3 py-2">
            </div>
            <div class="flex justify-between text-lg">
                <span>Total belanja</span><span class="font-bold" x-text="rp(total)"></span>
            </div>
            <p x-show="err" x-text="err" class="text-sm font-semibold text-red-600" style="display:none"></p>
            <button type="button" @click="save()" :disabled="busy || !items.length"
                    class="w-full rounded-lg bg-tel-600 py-3.5 font-bold text-white hover:bg-tel-700 disabled:opacity-40">SIMPAN STOK MASUK</button>
            <p class="text-xs text-gray-500">Modal barang dihitung rata-rata tertimbang dari stok lama dan stok baru.</p>
        </div>
    </div>

    <script>
        function purchase() {
            return {
                date: '{{ today()->toDateString() }}', supplier: '', note: '',
                q: '', results: [], items: [], msg: '', err: '', busy: false, searching: false,

                get total() { return this.items.reduce((s, i) => s + (Number(i.qty) || 0) * (Number(i.cost) || 0), 0); },
                rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); },

                async find() {
                    const q = this.q.trim();
                    this.msg = '';
                    if (!q) { this.results = []; return; }
                    if (this.searching) return;
                    this.searching = true;

                    const r = await fetch('{{ route('produk.search') }}?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' } });
                    this.results = await r.json();
                    this.searching = false;

                    const exact = this.results.find(p => p.barcode === q);
                    if (exact) { this.add(exact); return; }
                    if (!this.results.length) this.msg = 'Barang "' + q + '" tidak ditemukan. Tambahkan dulu di menu Produk.';
                },

                add(p) {
                    const ex = this.items.find(i => i.id === p.id);
                    if (ex) { ex.qty = (Number(ex.qty) || 0) + 1; }
                    else { this.items.push({ id: p.id, name: p.name, stock: p.stock, qty: 1, cost: p.cost }); }
                    this.q = ''; this.results = []; this.msg = '';
                    this.$refs.q.focus();
                },

                scanCam() { openScanner((c) => { this.q = c; this.find(); }); },

                async save() {
                    if (this.busy) return;
                    this.err = ''; this.busy = true;

                    const r = await fetch('{{ route('stok.masuk.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json', 'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        },
                        body: JSON.stringify({
                            date: this.date, supplier: this.supplier, note: this.note,
                            items: this.items.map(i => ({ id: i.id, qty: Number(i.qty) || 0, cost: Number(i.cost) || 0 })),
                        }),
                    });
                    const d = await r.json();
                    this.busy = false;

                    if (!r.ok) { this.err = d.errors ? Object.values(d.errors)[0][0] : (d.message || 'Gagal menyimpan.'); return; }
                    window.location.href = d.redirect;
                },
            };
        }
    </script>

    @include('partials.camera')
@endsection
