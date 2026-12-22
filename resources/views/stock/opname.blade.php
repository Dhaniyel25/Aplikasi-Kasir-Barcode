@extends('layouts.app')
@section('title', 'Stok Opname')
@section('content')
    <div x-data="opname()" x-init="$refs.q.focus()" class="space-y-3 pb-24">

        <div class="rounded-xl bg-white p-3 shadow-sm sm:p-4">
            <div class="flex gap-2">
                <input x-ref="q" x-model="q" @keydown.enter.prevent="enter()" autocomplete="off"
                       placeholder="Cari nama atau scan barcode..."
                       class="min-w-0 flex-1 rounded-lg border-2 border-tel-400 px-4 py-3 focus:outline-none">
                <button type="button" @click="scanCam()" class="rounded-lg bg-yolk-400 px-4 text-xl hover:bg-yolk-500" title="Scan pakai kamera">📷</button>
            </div>
            <label class="mt-2 flex items-start gap-2 text-sm">
                <input type="checkbox" x-model="autoPlus" class="mt-1">
                <span><strong>Mode scan hitung:</strong> setiap scan barcode = stok fisik +1</span>
            </label>
            <p x-show="msg" x-text="msg" class="mt-2 text-sm font-semibold" :class="ok ? 'text-green-600' : 'text-red-600'" style="display:none"></p>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
            <span>Dihitung <strong x-text="counted"></strong> dari <span x-text="products.length"></span> · Selisih <strong x-text="changed"></strong> barang</span>
            <label class="flex items-center gap-2"><input type="checkbox" x-model="onlyUncounted"> Sembunyikan yang sudah dihitung</label>
        </div>

        <div class="rounded-xl bg-white shadow-sm">
            <template x-for="p in shown" :key="p.id">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 border-b px-3 py-3 last:border-0"
                     :class="p.count !== '' && Number(p.count) !== p.stock ? 'bg-yolk-50' : ''">
                    <div class="min-w-0 flex-1 basis-40">
                        <p class="break-words font-medium" x-text="p.name"></p>
                        <p class="font-mono text-xs text-gray-500" x-text="p.barcode"></p>
                    </div>
                    <div class="flex items-end gap-3">
                        <div class="text-center">
                            <p class="text-[10px] uppercase text-gray-400">Sistem</p>
                            <p class="py-1.5 font-semibold" x-text="p.stock"></p>
                        </div>
                        <div class="text-center">
                            <p class="text-[10px] uppercase text-gray-400">Fisik</p>
                            <input type="number" min="0" inputmode="numeric" x-model="p.count" :id="'cnt-' + p.id"
                                   @keydown.enter.prevent="q = ''; $refs.q.focus()"
                                   class="w-20 rounded-lg border px-2 py-1.5 text-center">
                        </div>
                        <div class="w-14 text-center">
                            <p class="text-[10px] uppercase text-gray-400">Selisih</p>
                            <p class="py-1.5 font-semibold"
                               :class="diff(p) === null ? 'text-gray-300' : (diff(p) < 0 ? 'text-red-600' : (diff(p) > 0 ? 'text-green-600' : 'text-gray-500'))"
                               x-text="diff(p) === null ? '-' : (diff(p) > 0 ? '+' : '') + diff(p)"></p>
                        </div>
                    </div>
                </div>
            </template>
            <p x-show="!shown.length" class="p-6 text-center text-gray-400">Tidak ada barang yang cocok.</p>
        </div>
        <p x-show="shown.length >= 100" class="text-xs text-gray-500" style="display:none">Menampilkan 100 barang pertama. Persempit pencarian untuk melihat yang lain.</p>

        <div class="fixed bottom-0 left-0 right-0 z-30 border-t bg-white/95 p-3 shadow-lg backdrop-blur lg:left-64">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-3">
                <span class="text-sm"><strong x-text="changed"></strong> barang akan disesuaikan</span>
                <button type="button" @click="save()" :disabled="busy || !changed"
                        class="rounded-lg bg-tel-600 px-5 py-2.5 font-bold text-white hover:bg-tel-700 disabled:opacity-40">SIMPAN OPNAME</button>
            </div>
        </div>
    </div>

    <script>
        function opname() {
            return {
                products: @js($products->map(fn ($p) => ['id' => $p->id, 'barcode' => (string) $p->barcode, 'name' => $p->name, 'stock' => (int) $p->stock, 'count' => ''])->values()),
                q: '', autoPlus: false, onlyUncounted: false, msg: '', ok: true, busy: false,

                get shown() {
                    const s = this.q.trim().toLowerCase();
                    return this.products
                        .filter(p => (!this.onlyUncounted || p.count === '')
                            && (!s || p.name.toLowerCase().includes(s) || p.barcode.toLowerCase().includes(s)))
                        .slice(0, 100);
                },
                get counted() { return this.products.filter(p => p.count !== '').length; },
                get changed() { return this.products.filter(p => p.count !== '' && Number(p.count) !== p.stock).length; },
                diff(p) { return p.count === '' ? null : Number(p.count) - p.stock; },
                say(t, ok) { this.msg = t; this.ok = ok; },

                enter() {
                    const q = this.q.trim();
                    if (!q) return;
                    const p = this.products.find(x => x.barcode === q);
                    if (!p) {
                        if (!this.shown.length) this.say('Tidak ditemukan: ' + q, false);
                        return;
                    }
                    if (this.autoPlus) {
                        p.count = (p.count === '' ? 0 : Number(p.count)) + 1;
                        this.say(p.name + ': stok fisik ' + p.count, true);
                        this.q = '';
                    } else {
                        this.say('', true);
                        this.$nextTick(() => document.getElementById('cnt-' + p.id)?.focus());
                    }
                },

                scanCam() { openScanner((c) => { this.q = c; this.enter(); }); },

                async save() {
                    const items = this.products
                        .filter(p => p.count !== '' && Number(p.count) !== p.stock)
                        .map(p => ({ id: p.id, count: Number(p.count) }));
                    if (!items.length) { this.say('Belum ada perubahan.', false); return; }
                    if (!confirm('Simpan ' + items.length + ' perubahan stok?')) return;

                    this.busy = true;
                    const r = await fetch('{{ route('stok.opname.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json', 'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        },
                        body: JSON.stringify({ items }),
                    });
                    const d = await r.json();
                    this.busy = false;

                    if (!r.ok) { this.say(d.errors ? Object.values(d.errors)[0][0] : (d.message || 'Gagal menyimpan.'), false); return; }
                    window.location.href = d.redirect;
                },
            };
        }
    </script>

    @include('partials.camera')
@endsection
