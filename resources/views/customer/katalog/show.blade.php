@extends('layouts.shop')

@section('title', $product->name)

@php
    $imgs = $product->images->map(fn ($i) => media_url($i->image))->values();
    $soldOut = $product->stock <= 0;
    $wa = !empty($site['contact_whatsapp']) ? preg_replace('/\D/', '', $site['contact_whatsapp']) : null;
    $banner = !empty($site['header_bg_katalog']) ? media_url($site['header_bg_katalog']) : null;
    $fi = $product->flashItem();
    $price = $product->currentPrice();

    // Tiap varian menunjuk ke indeks foto galeri (atau null bila tanpa foto khusus).
    $variants = $product->variants->map(function ($v) use ($product) {
        $idx = $v->product_image_id ? $product->images->search(fn ($i) => (int) $i->id === (int) $v->product_image_id) : false;
        return ['id' => (int) $v->id, 'type' => $v->type, 'name' => $v->name, 'idx' => $idx === false ? null : (int) $idx];
    })->values();

    $state = [
        'imgs' => $imgs->all(), 'idx' => $variants->first()['idx'] ?? 0, 'qty' => 1, 'max' => max($product->stock, 1),
        'variants' => $variants, 'vid' => $variants->first()['id'] ?? null,
        'quote' => false, 'msg' => '',
        'pid' => $product->id, 'pname' => $product->name, 'price' => $price,
    ];

    $ld = array_filter([
        '@context' => 'https://schema.org', '@type' => 'Product', 'name' => $product->name,
        'sku' => $product->sku, 'description' => \Illuminate\Support\Str::limit(strip_tags((string) $product->description), 300, ''),
        'image' => $imgs->all() ?: null,
        'brand' => $product->brand ? ['@type' => 'Brand', 'name' => $product->brand->name] : null,
        'offers' => ['@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => (string) (int) $price,
            'availability' => $soldOut ? 'https://schema.org/OutOfStock' : 'https://schema.org/InStock', 'url' => url()->current()],
        'aggregateRating' => $reviewCount ? ['@type' => 'AggregateRating', 'ratingValue' => $reviewAvg, 'reviewCount' => $reviewCount] : null,
    ]);
@endphp

@push('head')
    <meta property="og:type" content="product">
    <meta property="og:title" content="{{ $product->name }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags((string) $product->description), 150, '') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($imgs->first())<meta property="og:image" content="{{ $imgs->first() }}">@endif
    <link rel="canonical" href="{{ url()->current() }}">
    <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endpush

@section('content')
<div class="container-x pb-10 pt-5 sm:pb-14 sm:pt-6">
    @php
        $prev = url()->previous();
        $okPrev = parse_url($prev, PHP_URL_HOST) === request()->getHost()
            && rtrim(strtok($prev, '?'), '/') !== rtrim(url()->current(), '/')
            && !preg_match('#/(keranjang|cart|checkout|login|register|masuk|daftar)#', $prev);
        $backUrl = $okPrev ? $prev : route('products.index');
        $backLabel = (!$okPrev || rtrim(strtok($prev, '?'), '/') === rtrim(route('products.index'), '/')) ? 'Kembali ke daftar produk' : 'Kembali';
    @endphp
    @php
        $cat = $product->category; $parent = $cat?->parent_id ? \App\Models\Category::find($cat->parent_id) : null;
    @endphp
    <nav aria-label="Breadcrumb" class="mb-5 text-xs text-stone-500">
        <ol class="flex flex-wrap items-center gap-1.5">
            <li><a href="{{ route('home') }}" class="hover:text-stone-900 hover:underline">Beranda</a></li><li aria-hidden="true">›</li>
            <li><a href="{{ route('products.index') }}" class="hover:text-stone-900 hover:underline">Katalog</a></li>
            @if($parent)<li aria-hidden="true">›</li><li><a href="{{ route('products.index', ['category' => $parent->slug]) }}" class="hover:text-stone-900 hover:underline">{{ $parent->name }}</a></li>@endif
            @if($cat)<li aria-hidden="true">›</li><li><a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="hover:text-stone-900 hover:underline">{{ $cat->name }}</a></li>@endif
            <li aria-hidden="true">›</li><li aria-current="page" class="max-w-[16rem] truncate font-medium text-stone-800 sm:max-w-md">{{ $product->name }}</li>
        </ol>
    </nav>
    @if(session('success'))<div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ session('error') }}</div>@endif

    <div class="grid gap-6 md:grid-cols-[1fr_1.15fr] lg:gap-10"
         x-data="{
            ...@js($state),
            get img() { return this.imgs[this.idx] || null },
            go(d) { if (this.imgs.length) this.idx = (this.idx + d + this.imgs.length) % this.imgs.length },
            pick(v) { this.vid = v.id; if (v.idx !== null) this.idx = v.idx },
         }"
         x-init="window.track && window.track('view_item', { id: pid, name: pname, value: price })">

        {{-- Bar beli menempel di bawah layar (HP) --}}
        @if(!$soldOut)
            <div class="fixed inset-x-0 bottom-0 z-40 border-t border-stone-200 bg-white/95 px-4 pt-3 shadow-[0_-4px_16px_rgba(0,0,0,0.08)] backdrop-blur md:hidden" style="padding-bottom:max(.75rem, env(safe-area-inset-bottom))">
                <div class="flex items-center gap-3">
                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] text-stone-500">Total</p>
                        <p class="truncate text-base font-bold text-stone-900" x-text="'Rp ' + (price * qty).toLocaleString('id-ID')"></p>
                    </div>
                    <button type="submit" form="cart-form" class="btn btn-outline shrink-0 !px-3" aria-label="Tambah ke Keranjang">+ Keranjang</button>
                    <button type="submit" form="cart-form" name="buy_now" value="1" class="btn btn-primary shrink-0 !px-4">Beli</button>
                </div>
            </div>
            <style>@media (max-width: 767px) { [data-chat-fab] { bottom: calc(5.5rem + env(safe-area-inset-bottom)) !important; } body { padding-bottom: 5rem; } }</style>
        @endif

        {{-- Galeri --}}
        <div class="md:sticky md:top-24 md:self-start">
            <div style="aspect-ratio:1/1" class="relative overflow-hidden rounded-2xl bg-white shadow-md ring-1 ring-stone-100">
                <template x-if="img"><img :src="img" alt="{{ $product->name }}" class="h-full w-full object-contain p-4 mix-blend-multiply"></template>
                @if($imgs->isEmpty())<div class="flex h-full items-center justify-center text-sm text-stone-400">Foto produk</div>@endif

                @if($imgs->count() > 1)
                    <button type="button" @click="go(-1)" class="absolute left-3 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white shadow ring-1 ring-stone-200 hover:bg-stone-50" aria-label="Foto sebelumnya">
                        <svg class="h-4 w-4 text-stone-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
                    </button>
                    <button type="button" @click="go(1)" class="absolute right-3 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white shadow ring-1 ring-stone-200 hover:bg-stone-50" aria-label="Foto berikutnya">
                        <svg class="h-4 w-4 text-stone-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                    </button>
                @endif

                {{-- Bagikan: pojok kanan atas foto. Area sentuh 44px, tidak bentrok dengan panah foto di tengah. --}}
                <button type="button" onclick="shareProduct(this)"
                        data-url="{{ route('products.show', $product->slug) }}" data-title="{{ $product->name }}"
                        data-text="{{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}"
                        style="top:.75rem;right:.75rem"
                        class="absolute z-10 flex h-11 w-11 items-center justify-center rounded-full bg-white/90 text-stone-700 shadow ring-1 ring-stone-200 transition hover:text-brand focus:outline-none focus-visible:ring-2 focus-visible:ring-copper-500"
                        aria-label="Bagikan {{ $product->name }}" title="Bagikan">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="2.6"/><circle cx="6" cy="12" r="2.6"/><circle cx="18" cy="19" r="2.6"/><path d="M8.3 10.8l7.4-4.3M8.3 13.2l7.4 4.3"/></svg>
                </button>
            </div>

            @if($imgs->count() > 1)
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach($imgs as $n => $src)
                        <button type="button" @click="idx = {{ $n }}" class="h-12 w-12 overflow-hidden rounded-lg border-2 bg-white transition"
                                :class="idx === {{ $n }} ? 'border-copper-500' : 'border-stone-200 hover:border-stone-300'">
                            <img src="{{ $src }}" alt="" class="h-full w-full object-contain p-0.5">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Info --}}
        <div>
            <div class="flex items-start gap-3">
                <div class="min-w-0 flex-1">
                    <div class="text-[11px] font-semibold uppercase tracking-wide text-stone-500">{{ $product->brand->name ?? '' }}</div>
                    <h1 class="mt-1 font-sans text-2xl font-extrabold leading-tight text-slate-900 sm:text-3xl">{{ $product->name }}</h1>
                </div>
            </div>
            <x-share-script />

            @if($reviewCount)
                <a href="#ulasan" class="mt-1.5 inline-flex items-center gap-1.5 text-sm text-stone-600">
                    <span class="text-amber-500">★</span><b>{{ number_format($reviewAvg, 1, ',', '.') }}</b><span class="text-stone-400">({{ $reviewCount }} ulasan)</span>
                </a>
            @endif

            <div class="mt-3 rounded-xl border border-copper-100 bg-gradient-to-r from-white to-copper-50 px-4 py-3 shadow-sm">
                <div class="text-2xl font-extrabold {{ $fi ? 'text-copper-700' : 'text-slate-900' }} sm:text-3xl">Rp {{ number_format($price, 0, ',', '.') }}</div>
                @if($fi)<div class="mt-1 flex items-center gap-2 text-sm"><span class="text-slate-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span><span class="rounded-full bg-copper-500 px-2 py-0.5 text-xs font-bold text-white">-{{ $fi->discountPercent() }}% Flash Sale</span><span class="text-xs text-slate-500">sisa {{ $fi->remaining }}{{ $fi->max_per_order ? ', maks ' . $fi->max_per_order . '/pesanan' : '' }}</span></div>@endif
                <div class="mt-0.5 text-[12px] {{ $soldOut ? 'text-red-700' : 'text-stone-400' }}">
                    {{ $soldOut ? 'Stok habis' : 'Stok tersedia (' . $product->stock . ')' }}@if($product->sku) · SKU {{ $product->sku }}@endif
                </div>
            </div>
            @php $freeMin = app(\App\Services\ShippingService::class)->freeShippingMin(); @endphp
            @if($freeMin > 0)
                <p class="mt-2 flex items-center gap-2 text-[13px] text-stone-600">
                    <svg class="h-4 w-4 shrink-0 text-copper-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7M7 19a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM17 19a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/></svg>
                    Gratis ongkir untuk belanja min. <b class="text-stone-900">Rp {{ number_format($freeMin, 0, ',', '.') }}</b>
                </p>
            @endif

            <form id="cart-form" method="POST" action="{{ route('customer.cart.store') }}" class="mt-4"
                  @submit="window.track && window.track('add_to_cart', { id: pid, name: pname, value: price, qty: qty })">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" :value="qty">
                <input type="hidden" name="variant_id" :value="vid">

                <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
                    @if($variants->isNotEmpty())
                        <div class="mb-4">
                            <div class="mb-2 text-xs font-bold text-slate-900">Varian {{ $variants->first()['type'] }}</div>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="v in variants" :key="v.id">
                                    <button type="button" @click="pick(v)" class="rounded-full border px-4 py-1 text-xs transition"
                                            :class="vid === v.id ? 'border-copper-500 bg-copper-500 text-white' : 'border-stone-300 bg-white text-slate-700 hover:border-stone-400'" x-text="v.name"></button>
                                </template>
                            </div>
                        </div>
                    @endif

                    <div class="text-xs font-bold text-slate-900">Quantity</div>
                    <div class="mt-2 flex items-center gap-2">
                        <button type="button" @click="qty = Math.max(1, qty - 1); msg = ''" class="flex h-8 w-8 items-center justify-center rounded-full border border-stone-200 bg-white shadow hover:text-copper-500" aria-label="Kurangi">−</button>
                        <input type="text" inputmode="numeric" autocomplete="off" :value="qty" aria-label="Jumlah"
                               @change="let v = parseInt($event.target.value.replace(/\D/g, ''), 10); if (isNaN(v) || v < 1) v = 1; if (v > max) { v = max; msg = 'Stok tersedia hanya ' + max + ' unit.' } else { msg = '' } qty = v; $event.target.value = v"
                               class="h-8 w-24 rounded border border-stone-300 bg-white p-0 text-center text-xs focus:border-copper-400 focus:ring-0">
                        <button type="button" @click="if (qty >= max) { msg = 'Stok tersedia hanya ' + max + ' unit.' } else { qty++; msg = '' }" class="flex h-8 w-8 items-center justify-center rounded-full border border-stone-200 bg-white shadow hover:text-copper-500" aria-label="Tambah">+</button>
                    </div>
                    <p x-show="msg" x-cloak x-text="msg" role="status" class="mt-2 text-[13px] text-red-600"></p>
                </div>

                <button type="submit" @disabled($soldOut) class="mt-4 w-full rounded-xl bg-brand py-3.5 text-sm font-bold text-white shadow-lg transition hover:bg-brand-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                    {{ $soldOut ? 'Stok Habis' : 'Tambah ke Keranjang' }}
                </button>
                @unless($soldOut)
                    <button type="submit" name="buy_now" value="1" class="btn btn-outline mt-2 w-full !py-3">Beli Sekarang</button>
                @endunless
            </form>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
            <label class="flex min-h-6 cursor-pointer items-center gap-2 text-sm text-stone-700 hover:text-stone-900">
                <input type="checkbox" data-compare-url="{{ route('compare.toggle', $product->slug) }}" aria-label="Bandingkan {{ $product->name }}"
                       @checked(in_array($product->id, array_map('intval', (array) session('compare', [])), true)) onchange="window.toggleCompare(this)"
                       class="h-4 w-4 rounded border-stone-300 text-copper-600 focus:ring-copper-500">
                Bandingkan dengan produk lain
            </label>
                @if($wa)
                    <a href="https://wa.me/{{ $wa }}?text={{ urlencode('Halo, saya ingin bertanya tentang ' . $product->name) }}" target="_blank" rel="noopener noreferrer"
                       class="rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-stone-50">Tanya via WhatsApp</a>
                @endif
            </div>
            <p class="mt-4 text-[13px] leading-relaxed text-stone-500">Bergaransi resmi. Retur bisa diajukan dari akun Anda, dan ongkir dihitung sesuai alamat.</p>

        </div>
    </div>

    {{-- Deskripsi & spesifikasi --}}
    @php
        $text = trim((string) $product->description);
        $rows = collect($product->specs ?: [])->map(fn ($r) => [$r['key'] ?? '', $r['value'] ?? ''])->all();
        // Spesifikasi yang terlanjur ditulis di deskripsi ("Nama : Nilai") dipisah jadi tabel.
        if ($text !== '') {
            $hasSpecs = !empty($rows); // spesifikasi dari Admin diutamakan
            $lines = preg_split('/\R/', $text);
            $isHead = fn ($l) => (bool) preg_match('/^[A-Z][A-Z &\/]{2,39}$/', trim($l));
            foreach ($lines as $n => $line) {
                if (!$isHead($line)) continue;
                $text = trim(implode("\n", array_slice($lines, 0, $n)));
                foreach ($hasSpecs ? [] : array_slice($lines, $n) as $l) {
                    $l = trim($l);
                    if ($l === '') continue;
                    $rows[] = $isHead($l) ? [$l, null] : array_pad(array_map('trim', explode(':', $l, 2)), 2, '');
                }
                break;
            }
        }
    @endphp
    @if($text !== '' || $rows)
        <section class="mt-10 rounded-xl border border-stone-200 bg-white" x-data="{ tab: '{{ $text !== '' ? 'desk' : 'spek' }}' }">
            <div class="flex gap-6 border-b border-stone-200 px-5">
                @foreach(array_filter(['desk' => $text !== '' ? 'Deskripsi' : null, 'spek' => $rows ? 'Spesifikasi' : null]) as $key => $label)
                    <button type="button" @click="tab = '{{ $key }}'" class="border-b-2 py-3 text-sm font-bold"
                            :class="tab === '{{ $key }}' ? 'border-copper-600 text-copper-700' : 'border-transparent text-stone-500'">{{ $label }}</button>
                @endforeach
            </div>
            <div class="p-5">
                @if($text !== '')
                    <div x-show="tab === 'desk'" class="max-w-3xl text-sm leading-relaxed text-stone-700">{!! nl2br(e($text)) !!}</div>
                @endif
                @if($rows)
                    <table x-show="tab === 'spek'" x-cloak class="w-full max-w-3xl text-sm">
                        @foreach($rows as [$k, $v])
                            <tr class="border-b border-stone-100">
                                @if($v === null)
                                    <th colspan="2" class="pb-2 pt-4 text-left font-bold text-stone-900">{{ $k }}</th>
                                @else
                                    <td class="w-2/5 py-2 pr-4 align-top text-stone-500">{{ $k }}</td>
                                    <td class="py-2 text-stone-800">{{ $v }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </table>
                @endif
            </div>
        </section>
    @endif

    {{-- Ulasan --}}
    <section id="ulasan" class="mt-14 max-w-3xl scroll-mt-24">
        <div class="mb-5 flex items-end justify-between">
            <h2 class="text-xl font-extrabold text-slate-900">Ulasan Pembeli</h2>
            @if($reviewCount)<div class="text-sm text-stone-600"><span class="text-amber-500">★</span> <b>{{ number_format($reviewAvg, 1, ',', '.') }}</b> dari {{ $reviewCount }} ulasan</div>@endif
        </div>

        @if($canReview)
            <form method="POST" action="{{ route('products.review', $product->slug) }}" class="mb-6 space-y-3 rounded-xl border border-stone-200 bg-white p-4 shadow-sm" x-data="{ r: 5 }">
                @csrf
                <div class="text-sm font-bold text-slate-900">Tulis ulasan</div>
                <input type="hidden" name="rating" :value="r">
                <div class="flex gap-1 text-2xl">
                    @foreach(range(1, 5) as $n)
                        <button type="button" @click="r = {{ $n }}" :class="r >= {{ $n }} ? 'text-amber-500' : 'text-stone-300'" aria-label="{{ $n }} bintang">★</button>
                    @endforeach
                </div>
                <textarea name="content" rows="3" required minlength="10" maxlength="1000" placeholder="Ceritakan pengalaman memakai produk ini (min. 10 karakter)" class="w-full rounded-lg border border-stone-300 px-3 py-2.5 text-sm">{{ old('content') }}</textarea>
                @error('content')<p class="text-[13px] text-red-600">{{ $message }}</p>@enderror
                <button type="submit" class="rounded-xl bg-slate-900 px-6 py-2.5 text-sm font-bold text-white hover:bg-slate-800">Kirim Ulasan</button>
            </form>
        @endif

        @forelse($reviews as $rv)
            <article class="border-b border-stone-200 py-5">
                <div class="flex items-center justify-between text-sm">
                    <div class="font-medium">{{ \Illuminate\Support\Str::before($rv->user->name ?? 'Pembeli', ' ') }} <span class="ml-1 rounded bg-emerald-50 px-1.5 py-0.5 text-[11px] font-normal text-emerald-700">Pembeli terverifikasi</span></div>
                    <time class="text-xs text-stone-400">{{ $rv->created_at->translatedFormat('d M Y') }}</time>
                </div>
                <div class="mt-1 text-amber-500" aria-label="{{ $rv->rating }} dari 5">{{ str_repeat('★', $rv->rating) }}<span class="text-stone-300">{{ str_repeat('★', 5 - $rv->rating) }}</span></div>
                <p class="mt-2 text-[14px] leading-relaxed text-slate-500">{!! nl2br(e($rv->content)) !!}</p>
            </article>
        @empty
            <p class="text-sm text-stone-500">Belum ada ulasan. Ulasan bisa ditulis pembeli setelah pesanan selesai.</p>
        @endforelse
    </section>

    @if($relatedProducts->count())
        <section class="mt-16">
            <h2 class="mb-6 text-xl font-extrabold text-slate-900">Produk Terkait</h2>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-5">
                @foreach($relatedProducts as $related)<x-product-card :product="$related" />@endforeach
            </div>
        </section>
    @endif
</div>
<x-product-rail id="dilihat" title="Terakhir Dilihat" :products="$recent" />
@endsection
