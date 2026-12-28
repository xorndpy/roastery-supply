@extends('layouts.shop')

@section('title', 'Keranjang Belanja')

@section('content')
@php
    $prev = url()->previous();
    $sameHost = parse_url($prev, PHP_URL_HOST) === request()->getHost();
    $backUrl = ($sameHost && !preg_match('#/(keranjang|cart|checkout)#', $prev)) ? $prev : route('products.index');
@endphp
<x-cart-tabs />
<div class="hidden lg:block"><x-page-header plain title="Keranjang" :crumbs="[['Beranda', route('home')], ['Keranjang']]" /></div>

<div class="container-x py-6 sm:py-10 pb-28 lg:pb-10">
    <a href="{{ $backUrl }}" class="sembunyi-hp mb-4 inline-flex items-center gap-1.5 text-sm text-stone-600 hover:text-stone-900">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
        Kembali
    </a>
    @if(session('success'))<div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</div>@endif
    @if(session('warning'))<div class="mb-5 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">{{ session('warning') }}</div>@endif

    @if(count($cart) > 0)
        <div class="grid items-start gap-6 lg:gap-10 lg:grid-cols-[minmax(0,1fr)_340px]">

            <div class="divide-y divide-stone-200 rounded-xl border border-stone-200 bg-white">
                @foreach($cart as $id => $item)
                    <div class="flex gap-3 p-4 sm:gap-4 sm:p-5">
                        <a href="{{ route('products.show', $item['slug']) }}" class="h-20 w-20 shrink-0 overflow-hidden rounded-lg border border-stone-200 bg-stone-100 sm:h-24 sm:w-24">
                            @if($item['image'])
                                <img src="{{ media_url($item['image']) }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover">
                            @endif
                        </a>

                        <div class="min-w-0 flex-1">
                            <a href="{{ route('products.show', $item['slug']) }}" class="break-words font-medium leading-snug hover:text-copper-600">{{ $item['name'] }}</a>
                            <div class="mt-0.5 text-sm text-stone-500">Rp {{ number_format($item['price'], 0, ',', '.') }}@if(!empty($item['original_price'])) <span class="text-xs text-stone-400 line-through">Rp {{ number_format($item['original_price'], 0, ',', '.') }}</span> <span class="rounded bg-copper-100 px-1.5 text-xs text-copper-800">Flash Sale</span>@endif</div>

                            <div class="mt-3 flex flex-wrap items-center gap-4">
                                {{-- Gaya marketplace: ubah jumlah langsung tersimpan (tanpa tombol "Perbarui"). --}}
                                <div x-data="cartLine({ url: @js(route('customer.cart.update', $id)), id: @js((string) $id), qty: {{ (int) $item['quantity'] }}, max: {{ max(1, (int) $item['stock']) }} })" class="flex flex-col">
                                    <div class="flex items-center gap-3">
                                        <div class="inline-flex h-9 items-center rounded-lg border border-stone-300 bg-white" role="group" aria-label="Jumlah {{ $item['name'] }}">
                                            <button type="button" @click="step(-1)" :disabled="qty <= 1" class="h-full w-9 text-lg text-stone-700 transition hover:text-copper-600 disabled:cursor-not-allowed disabled:text-stone-300" aria-label="Kurangi jumlah">−</button>
                                            <input type="text" inputmode="numeric" autocomplete="off" x-model="qty" @input="digits()" @change="commit()" @keydown.enter.prevent="commit()"
                                                   class="h-full w-12 border-0 border-x border-stone-300 bg-transparent p-0 text-center text-sm font-medium focus:ring-1 focus:ring-copper-500" aria-label="Jumlah">
                                            <button type="button" @click="step(1)" :disabled="qty >= max" class="h-full w-9 text-lg text-stone-700 transition hover:text-copper-600 disabled:cursor-not-allowed disabled:text-stone-300" aria-label="Tambah jumlah">+</button>
                                        </div>
                                        <span class="text-xs text-stone-500">Stok {{ (int) $item['stock'] }}</span>
                                        <span x-show="busy" x-cloak class="text-xs text-stone-400">Menyimpan…</span>
                                    </div>
                                    <p x-show="msg" x-cloak x-text="msg" role="status" class="mt-1.5 text-[13px] text-red-600"></p>
                                </div>
                                <form method="POST" action="{{ route('customer.cart.destroy', $id) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-[13px] text-stone-400 hover:text-red-600">Hapus</button>
                                </form>
                            </div>

                            <div class="mt-3 flex items-baseline justify-between gap-3 border-t border-stone-100 pt-3 text-sm sm:hidden">
                                <span class="text-stone-500">Subtotal</span>
                                <span class="whitespace-nowrap font-semibold" data-line="{{ $id }}">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="hidden shrink-0 text-right sm:block">
                            <div class="text-xs text-stone-500">Subtotal</div>
                            <div class="whitespace-nowrap font-semibold" data-line="{{ $id }}">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="rounded-xl border border-stone-200 bg-white p-4 sm:p-6 lg:sticky lg:top-24">
                <h2 class="heading mb-4 text-lg">Ringkasan Pesanan</h2>
                @php $freeMin = app(\App\Services\ShippingService::class)->freeShippingMin(); @endphp
                @if($freeMin > 0)
                    @php $kurang = max(0, $freeMin - (int) $total); $persen = min(100, (int) floor(((int) $total / $freeMin) * 100)); @endphp
                    <div class="mb-4 rounded-lg border border-copper-100 bg-copper-50 p-3" data-free-min="{{ $freeMin }}">
                        <p class="flex items-start gap-2 text-sm text-stone-700" data-free-msg role="status" aria-live="polite">
                            @if($kurang > 0)
                                <span>Tambah <b class="text-stone-900">Rp {{ number_format($kurang, 0, ',', '.') }}</b> lagi untuk <b class="text-copper-700">gratis ongkir</b>.</span>
                            @else
                                <span><b class="text-copper-700">Selamat!</b> Pesanan Anda mendapat <b class="text-stone-900">gratis ongkir</b>.</span>
                            @endif
                        </p>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-copper-100" role="progressbar" aria-label="Progres gratis ongkir" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $persen }}" data-free-track>
                            <div class="h-full rounded-full bg-brand transition-all duration-300" style="width: {{ $persen }}%" data-free-bar></div>
                        </div>
                    </div>
                @endif
                <div class="flex justify-between py-1.5 text-sm text-stone-500"><span>Subtotal</span><span data-cart-total>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
                <div class="flex justify-between py-1.5 text-sm text-stone-500"><span>Ongkos kirim</span><span data-ship-label>{{ ($freeMin ?? 0) > 0 && (int) $total >= ($freeMin ?? 0) ? 'Gratis' : 'Dihitung saat checkout' }}</span></div>
                <div class="mt-3 flex justify-between border-t border-stone-200 pt-4 text-[17px] font-semibold">
                    <span>Total</span><span class="text-copper-700" data-cart-total>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('customer.checkout.index') }}" class="btn btn-primary mt-5 w-full">Lanjut ke Checkout</a>
                <a href="{{ route('products.index') }}" class="btn btn-outline mt-3 w-full">Lanjut belanja</a>
            </aside>
        </div>
    @else
        <div class="rounded-xl border border-stone-200 bg-white px-6 py-20 text-center">
            <h2 class="heading text-2xl">Keranjang masih kosong</h2>
            <p class="mt-1 text-stone-500">Jelajahi katalog untuk menemukan produk.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-6">Lihat Katalog</a>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
window.updateFreeShipping = function (total) {
    const box = document.querySelector('[data-free-min]'); if (!box) return;
    const min = parseInt(box.dataset.freeMin, 10), left = Math.max(0, min - total), pct = Math.min(100, Math.floor(total / min * 100));
    const rp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
    box.querySelector('[data-free-msg]').innerHTML = '<span>' + (left > 0
        ? 'Tambah <b class="text-stone-900">' + rp(left) + '</b> lagi untuk <b class="text-copper-700">gratis ongkir</b>.'
        : '<b class="text-copper-700">Selamat!</b> Pesanan Anda mendapat <b class="text-stone-900">gratis ongkir</b>.') + '</span>';
    box.querySelector('[data-free-bar]').style.width = pct + '%';
    box.querySelector('[data-free-track]').setAttribute('aria-valuenow', pct);
    const ship = document.querySelector('[data-ship-label]'); if (ship) ship.textContent = left > 0 ? 'Dihitung saat checkout' : 'Gratis';
};
function cartLine(cfg) {
    return {
        qty: cfg.qty, max: cfg.max, busy: false, msg: '', timer: null, seq: 0,
        digits() { this.qty = String(this.qty).replace(/\D/g, ''); },
        step(d) { this.set(Number(this.qty) + d); },
        commit() { this.set(this.qty); },
        set(v) {
            v = parseInt(v, 10);
            if (isNaN(v) || v < 1) v = 1;
            if (v > this.max) { v = this.max; this.msg = 'Stok tersedia hanya ' + this.max + '.'; } else { this.msg = ''; }
            this.qty = v;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.save(), 350);       // simpan otomatis setelah berhenti mengetik
        },
        async save() {
            const mine = ++this.seq; this.busy = true;
            try {
                const res = await fetch(cfg.url, { method: 'PATCH', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body: JSON.stringify({ quantity: this.qty }) });
                const j = await res.json();
                if (mine !== this.seq) return;                     // sudah ada perubahan yang lebih baru
                if (!res.ok) { this.msg = j.message || 'Gagal memperbarui jumlah.'; return; }
                this.qty = j.quantity; this.max = j.max;
                if (j.message) this.msg = j.message;
                document.querySelectorAll('[data-line="' + cfg.id + '"]').forEach(e => e.textContent = j.line_subtotal_label);
                document.querySelectorAll('[data-cart-total]').forEach(e => e.textContent = j.total_label);
                if (window.updateFreeShipping) window.updateFreeShipping(j.total);
            } catch (e) { this.msg = 'Koneksi bermasalah. Coba lagi.'; }
            finally { if (mine === this.seq) this.busy = false; }
        },
    };
}
</script>
@endpush
