@extends('layouts.app')
@section('title', 'Kasir')
@section('content')
    @include('partials.shift-banner')
    <div x-data="pos()" @keydown.window.f2.prevent="$refs.scan.focus()"
         class="grid gap-4 pb-24 lg:grid-cols-5 lg:pb-0">

        <div class="space-y-3 lg:col-span-3">
            <div class="rounded-xl bg-white p-3 shadow-sm sm:p-4">
                <label class="mb-1 block text-sm font-semibold">Scan barcode <span class="hidden font-normal text-gray-500 sm:inline">(tekan F2 jika kursor hilang)</span></label>
                <div class="flex gap-2">
                    <input x-ref="scan" x-model="code" @keydown.enter.prevent="scan()" type="text" autocomplete="off"
                           class="min-w-0 flex-1 rounded-lg border-2 border-tel-400 px-4 py-3 text-lg focus:outline-none"
                           placeholder="Scan atau ketik barcode...">
                    <button type="button" @click="scanCamera()" class="rounded-lg bg-yolk-400 px-4 text-xl font-bold text-tel-900 hover:bg-yolk-500" title="Scan pakai kamera">📷</button>
                </div>
                <p x-show="msg" x-text="msg" class="mt-2 text-sm font-semibold text-red-600" style="display:none"></p>
            </div>

            <div class="rounded-xl bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b px-3 py-2 text-sm">
                    <span class="font-semibold text-tel-800">Keranjang · <span x-text="count + ' barang'"></span></span>
                    <div class="flex gap-2">
                        <button type="button" @click="hold()" :disabled="!items.length"
                                class="rounded-lg bg-yolk-100 px-3 py-1.5 text-xs font-semibold text-yolk-600 disabled:opacity-40">Tahan</button>
                        <button type="button" @click="showHeld = true"
                                class="rounded-lg bg-tel-50 px-3 py-1.5 text-xs font-semibold text-tel-700 ring-1 ring-tel-200">Panggil (<span x-text="held.length"></span>)</button>
                    </div>
                </div>

                <template x-for="(it, i) in items" :key="it.id">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2 border-b px-3 py-3 last:border-0">
                        <div class="min-w-0 flex-1 basis-40">
                            <p class="break-words font-medium" x-text="it.name"></p>
                            <p class="text-xs text-gray-500" x-text="rp(it.price)"></p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="dec(it, i)" class="h-9 w-9 rounded-lg bg-gray-200 text-lg font-bold">-</button>
                            <span class="w-8 text-center font-semibold" x-text="it.qty"></span>
                            <button type="button" @click="inc(it)" class="h-9 w-9 rounded-lg bg-gray-200 text-lg font-bold">+</button>
                        </div>
                        @if ($canDiscount)
                            <div class="w-24">
                                <label class="block text-[10px] uppercase text-gray-400">Diskon (Rp)</label>
                                <input type="number" min="0" inputmode="numeric" x-model="it.disc" class="w-full rounded-lg border px-2 py-1.5 text-sm">
                            </div>
                        @endif
                        <p class="min-w-[5.5rem] text-right font-semibold" x-text="rp(line(it))"></p>
                        <button type="button" @click="items.splice(i, 1)" title="Hapus" aria-label="Hapus barang"
                                class="inline-flex items-center rounded-lg bg-red-50 p-2 text-red-600 ring-1 ring-red-200 hover:bg-red-100">
                            <x-icon name="trash" />
                        </button>
                    </div>
                </template>

                <p x-show="!items.length" class="p-6 text-center text-gray-400">Belum ada barang. Scan barcode untuk mulai.</p>
            </div>
        </div>

        <div x-ref="payPanel" class="h-fit scroll-mt-20 space-y-3 rounded-xl bg-white p-4 shadow-sm lg:sticky lg:top-4 lg:col-span-2">
            <div class="space-y-1 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><span x-text="rp(subtotal)"></span></div>
                @if ($canDiscount)
                    <div class="flex items-center gap-2">
                        <span class="shrink-0">Diskon</span>
                        <select x-model="dtype" class="rounded-lg border px-2 py-1.5">
                            <option value="rp">Rp</option>
                            <option value="percent">%</option>
                        </select>
                        <input type="number" min="0" inputmode="numeric" x-model="dval" class="min-w-0 flex-1 rounded-lg border px-2 py-1.5 text-right">
                    </div>
                    <div x-show="trxDisc > 0" class="flex justify-between text-red-600" style="display:none">
                        <span>Potongan</span><span x-text="'-' + rp(trxDisc)"></span>
                    </div>
                @endif
            </div>

            <div class="flex justify-between border-t pt-2 text-lg">
                <span>Total</span>
                <span class="font-bold" x-text="rp(total)"></span>
            </div>

            <div class="grid grid-cols-3 gap-2 text-center text-sm">
                <template x-for="m in [['cash','Tunai'],['qris','QRIS'],['split','Split']]" :key="m[0]">
                    <button type="button" @click="method = m[0]"
                            :class="method === m[0] ? 'border-tel-600 bg-tel-50 font-bold text-tel-700' : 'border-gray-300'"
                            class="rounded-lg border-2 py-2.5" x-text="m[1]"></button>
                </template>
            </div>

            <div x-show="method === 'split'" style="display:none">
                <label class="mb-1 block text-sm font-semibold">Dibayar QRIS (Rp)</label>
                <input x-model="qris" type="number" min="0" inputmode="numeric" class="w-full rounded-lg border px-3 py-2 text-lg">
                <p class="mt-1 text-xs text-gray-500">Sisa tunai: <span class="font-semibold" x-text="rp(Math.max(cashDue, 0))"></span></p>
            </div>

            <p x-show="method === 'qris'" class="rounded-lg bg-amber-50 p-3 text-xs text-amber-800" style="display:none">
                Tunjukkan QRIS toko. Pastikan uang sudah masuk, baru tekan Bayar.
            </p>

            <div x-show="method !== 'qris'">
                <label class="mb-1 block text-sm font-semibold">Uang tunai diterima (Rp)</label>
                <input x-model="cash" @keydown.enter.prevent="pay()" type="number" min="0" inputmode="numeric" class="w-full rounded-lg border px-3 py-2 text-lg">
                <button type="button" @click="cash = Math.max(cashDue, 0)" class="mt-2 rounded-lg bg-tel-50 px-3 py-1.5 text-xs font-semibold text-tel-700 ring-1 ring-tel-200">Uang pas</button>
            </div>

            <div class="flex justify-between">
                <span>Kembalian</span>
                <span class="font-bold" :class="change < 0 ? 'text-red-600' : 'text-green-600'" x-text="rp(Math.max(change, 0))"></span>
            </div>

            <button type="button" @click="pay()" :disabled="busy || !valid"
                    class="w-full rounded-lg bg-tel-600 py-3.5 font-bold text-white hover:bg-tel-700 disabled:opacity-40">BAYAR DAN CETAK STRUK</button>
            <button type="button" @click="reset()" class="w-full py-1 text-sm text-gray-500">Kosongkan keranjang</button>
        </div>

        {{-- Bar total melayang (HP dan tablet) --}}
        <div class="fixed inset-x-0 bottom-0 z-30 flex items-center justify-between gap-3 border-t bg-white/95 p-3 shadow-lg backdrop-blur lg:hidden">
            <div>
                <p class="text-xs text-gray-500" x-text="count + ' barang'"></p>
                <p class="text-lg font-bold text-tel-800" x-text="rp(total)"></p>
            </div>
            <button type="button" :disabled="!items.length"
                    @click="$refs.payPanel.scrollIntoView({ behavior: 'smooth', block: 'start' })"
                    class="rounded-lg bg-tel-600 px-6 py-3 font-bold text-white disabled:opacity-40">Bayar ▸</button>
        </div>

        {{-- Daftar transaksi yang ditahan --}}
        <div x-cloak x-show="showHeld" @click.self="showHeld = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div class="max-h-[80vh] w-full max-w-md overflow-y-auto rounded-2xl bg-white p-4 shadow-xl">
                <div class="mb-2 flex items-center justify-between">
                    <h2 class="font-bold text-tel-800">Transaksi ditahan</h2>
                    <button type="button" @click="showHeld = false" class="rounded-lg bg-gray-200 px-3 py-1 text-sm">Tutup</button>
                </div>

                <template x-for="h in held" :key="h.id">
                    <div class="border-t py-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="break-words font-semibold" x-text="h.note || 'Tanpa catatan'"></p>
                                <p class="text-xs text-gray-500" x-text="h.time + ' · ' + h.items.length + ' jenis barang'"></p>
                            </div>
                            <p class="shrink-0 font-bold" x-text="rp(heldTotal(h))"></p>
                        </div>
                        <div class="mt-2 grid grid-cols-2 gap-2">
                            <button type="button" @click="recall(h)" class="rounded-lg bg-tel-600 py-2 text-sm font-semibold text-white">Panggil</button>
                            <button type="button" @click="dropHeld(h)" class="rounded-lg bg-red-50 py-2 text-sm font-semibold text-red-600 ring-1 ring-red-200">Hapus</button>
                        </div>
                    </div>
                </template>

                <p x-show="!held.length" class="py-6 text-center text-gray-400">Belum ada transaksi yang ditahan.</p>
                <p class="mt-2 text-xs text-gray-400">Tersimpan di browser perangkat ini. Tidak tampil di perangkat lain.</p>
            </div>
        </div>
    </div>

    <script>
        function pos() {
            return {
                canDiscount: @js($canDiscount),
                code: '', msg: '', items: [], busy: false,
                method: 'cash', cash: '', qris: '',
                dtype: 'rp', dval: '',
                held: [], showHeld: false,

                init() {
                    this.$nextTick(() => this.$refs.scan.focus());
                    try { this.held = JSON.parse(localStorage.getItem('pos_held_v1') || '[]'); } catch (e) { this.held = []; }
                },

                // ===== Perhitungan =====
                line(i) { return Math.max(0, i.price * i.qty - (Number(i.disc) || 0)); },
                discOf(sub, type, val) {
                    const v = Number(val) || 0;
                    if (!v) return 0;
                    const d = type === 'percent' ? Math.round(sub * Math.min(v, 100) / 100) : v;
                    return Math.min(d, sub);
                },
                calcTotal(items, type, val) {
                    const sub = items.reduce((s, i) => s + Math.max(0, i.price * i.qty - (Number(i.disc) || 0)), 0);
                    return sub - this.discOf(sub, type, val);
                },
                heldTotal(h) { return this.calcTotal(h.items, h.dtype, h.dval); },

                get count() { return this.items.reduce((s, i) => s + i.qty, 0); },
                get subtotal() { return this.items.reduce((s, i) => s + this.line(i), 0); },
                get trxDisc() { return this.canDiscount ? this.discOf(this.subtotal, this.dtype, this.dval) : 0; },
                get total() { return this.subtotal - this.trxDisc; },
                get qrisAmt() {
                    if (this.method === 'qris') return this.total;
                    if (this.method === 'split') return Number(this.qris) || 0;
                    return 0;
                },
                get cashDue() { return this.total - this.qrisAmt; },
                get change() { return this.method === 'qris' ? 0 : (Number(this.cash) || 0) - this.cashDue; },
                get valid() {
                    if (!this.items.length) return false;
                    if (this.method === 'qris') return true;
                    if (this.method === 'split' && (this.qrisAmt < 1 || this.qrisAmt >= this.total)) return false;
                    return this.change >= 0;
                },
                rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); },

                reset() {
                    this.items = []; this.cash = ''; this.qris = ''; this.msg = '';
                    this.method = 'cash'; this.dtype = 'rp'; this.dval = '';
                    this.$refs.scan.focus();
                },

                // ===== Tahan transaksi =====
                saveHeld() {
                    try { localStorage.setItem('pos_held_v1', JSON.stringify(this.held)); } catch (e) {}
                },
                pushHeld(note) {
                    this.held.push({
                        id: Date.now(),
                        time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }),
                        note: note,
                        items: JSON.parse(JSON.stringify(this.items)),
                        dtype: this.dtype, dval: this.dval,
                    });
                    this.saveHeld();
                },
                hold() {
                    if (!this.items.length) return;
                    const note = prompt('Catatan (misalnya nama pelanggan), boleh dikosongkan:', '');
                    if (note === null) return;
                    this.pushHeld(note.trim());
                    this.reset();
                },
                recall(h) {
                    if (this.items.length) this.pushHeld('Otomatis (keranjang sebelumnya)');
                    this.items = h.items;
                    this.dtype = h.dtype || 'rp';
                    this.dval = h.dval || '';
                    this.cash = ''; this.qris = ''; this.method = 'cash';
                    this.held = this.held.filter(x => x.id !== h.id);
                    this.saveHeld();
                    this.showHeld = false;
                    this.$nextTick(() => this.$refs.scan.focus());
                },
                dropHeld(h) {
                    if (!confirm('Hapus transaksi yang ditahan ini?')) return;
                    this.held = this.held.filter(x => x.id !== h.id);
                    this.saveHeld();
                },

                // ===== Scan dan bayar =====
                scanCamera() {
                    openScanner((c) => { this.code = c; this.scan(); });
                },

                async scan() {
                    const c = this.code.trim();
                    this.code = '';
                    if (!c) return;
                    this.msg = '';

                    const r = await fetch('{{ url('/kasir/produk') }}/' + encodeURIComponent(c), { headers: { Accept: 'application/json' } });
                    if (!r.ok) { this.msg = 'Barcode ' + c + ' tidak ditemukan.'; return; }

                    const p = await r.json();
                    const ex = this.items.find(i => i.id === p.id);
                    if (ex) {
                        this.inc(ex);
                    } else if (p.stock < 1) {
                        this.msg = 'Stok ' + p.name + ' habis.';
                    } else {
                        this.items.push({ ...p, qty: 1, disc: '' });
                    }
                    this.$refs.scan.focus();
                },

                inc(it) {
                    if (it.qty + 1 > it.stock) { this.msg = 'Stok ' + it.name + ' hanya ' + it.stock + '.'; return; }
                    it.qty++;
                },
                dec(it, i) {
                    if (it.qty > 1) it.qty--; else this.items.splice(i, 1);
                },

                async pay() {
                    if (this.busy || !this.valid) return;
                    this.msg = '';
                    this.busy = true;

                    const r = await fetch('{{ route('pos.checkout') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        },
                        body: JSON.stringify({
                            items: this.items.map(i => ({ id: i.id, qty: i.qty, discount: this.canDiscount ? (Number(i.disc) || 0) : 0 })),
                            discount_type: this.dtype,
                            discount_value: this.canDiscount ? (Number(this.dval) || 0) : 0,
                            method: this.method,
                            cash: this.method === 'qris' ? 0 : (Number(this.cash) || 0),
                            qris: this.qrisAmt,
                        }),
                    });
                    const d = await r.json();
                    this.busy = false;

                    if (!r.ok) {
                        this.msg = d.errors ? Object.values(d.errors)[0][0] : (d.message || 'Gagal menyimpan transaksi.');
                        return;
                    }
                    window.location.href = d.receipt_url;
                },
            };
        }
    </script>

    @include('partials.camera')
@endsection
