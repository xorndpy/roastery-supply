@extends('layouts.shop')

@section('title', 'Katalog Produk')

@section('content')

@if($landing)
    @php $promos = $promos->take(5); $multiPromo = $promos->count() > 1; @endphp

    <div x-data="{ tab: 'semua' }">
        <div class="container-x flex gap-2 overflow-x-auto pt-3 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            @foreach(['semua' => 'Semua', 'promo' => 'Promo', 'baru' => 'Produk Baru', 'unggulan' => 'Unggulan'] as $key => $label)
                <button type="button" @click="tab = '{{ $key }}'" :class="tab === '{{ $key }}' ? 'bg-copper-600 text-white' : 'bg-white text-stone-700'" class="shrink-0 rounded-lg border border-stone-200 px-3 py-1.5 text-[13px] font-semibold sm:px-4 sm:py-2 sm:text-sm">{{ $label }}</button>
            @endforeach
        </div>
        <div class="container-x pt-3"><div class="overflow-hidden rounded-2xl">
    {{-- HERO beranda produk: slider 3-5 foto dari Admin > Banner (tampil di "Katalog"); tanpa banner, hero polos. Terpisah dari foto header kategori. --}}
    @if($promos->isNotEmpty())
        <section class="relative isolate overflow-hidden" aria-label="Promo"
                 @if($multiPromo)
                     x-data="{ i: 0, n: {{ $promos->count() }}, timer: null, x: 0,
                               play() { if (!matchMedia('(prefers-reduced-motion: reduce)').matches) this.timer = setInterval(() => { this.i = (this.i + 1) % this.n }, 6000) },
                               stop() { clearInterval(this.timer) } }"
                     x-init="play()" @touchstart.passive="x = $event.touches[0].clientX; stop()"
                     @touchend.passive="const d = $event.changedTouches[0].clientX - x; if (Math.abs(d) > 40) i = (i + (d < 0 ? 1 : n - 1)) % n; play()"
                     @mouseenter="stop()" @mouseleave="stop(); play()"
                 @endif>
            <h1 class="sr-only">Katalog produk {{ $site['site_name'] }}</h1>
            {{-- Pembungkus: lebar banner dibatasi 1920px (= 720px x 8/3) dan diletakkan di tengah. Tanpa ini, di layar lebar (>1920px)
                 banner menyusut ke kiri dan sisanya kosong, serta panah/titik navigasi terlempar ke tepi layar.
                 Sisi kiri-kanan sengaja transparan (ikut warna latar halaman); warna gelap hanya di belakang banner agar transisi antar slide tetap halus. --}}
            <div class="relative mx-auto w-full bg-ink" style="max-width:1920px">
            {{-- HP & tablet: tinggi mengikuti rasio asli banner (teks di banner tidak terpotong). Desktop: rasio tetap 8:3. --}}
            <div class="overflow-hidden lg:aspect-[8/3] lg:max-h-[720px]">
            <div class="flex h-full transition-transform duration-500 ease-out motion-reduce:transition-none" @if($multiPromo) :style="`transform: translateX(-${i * 100}%)`" @endif>
                @foreach($promos as $k => $promo)
                    @php
                        $promoImg = '<img src="' . e(media_url($promo->image)) . '" alt="' . e($promo->title) . '" class="block h-auto w-full lg:h-full lg:object-cover"' . ($k === 0 ? ' fetchpriority="high"' : ' loading="lazy"') . '>';
                    @endphp
                    <div class="w-full shrink-0"
                         @if($multiPromo) :aria-hidden="i !== {{ $k }}" @endif>
                        @if($promo->link)
                            <a href="{{ $promo->link }}" class="block h-full w-full focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-copper-500" @if($multiPromo) :tabindex="i === {{ $k }} ? 0 : -1" @endif>{!! $promoImg !!}</a>
                        @else
                            {!! $promoImg !!}
                        @endif
                    </div>
                @endforeach
            </div>
            </div>

            @if($multiPromo)
                <button type="button" @click="i = (i - 1 + n) % n" class="absolute left-4 top-1/2 hidden h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-black/35 text-white backdrop-blur-sm transition hover:bg-black/55 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:flex" aria-label="Promo sebelumnya">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
                </button>
                <button type="button" @click="i = (i + 1) % n" class="absolute right-4 top-1/2 hidden h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-black/35 text-white backdrop-blur-sm transition hover:bg-black/55 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:flex" aria-label="Promo berikutnya">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
                </button>
            @endif

            @if($multiPromo)
                <div class="absolute bottom-2 left-1/2 flex -translate-x-1/2 items-center gap-2 rounded-full bg-black/30 px-2.5 py-1.5 backdrop-blur-sm sm:bottom-4 sm:px-3 sm:py-2" role="group" aria-label="Pilih promo">
                    @foreach($promos as $k => $promo)
                        <button type="button" @click="i = {{ $k }}" class="h-1.5 rounded-full transition-all duration-300"
                                :class="i === {{ $k }} ? 'w-6 bg-white' : 'w-1.5 bg-white/60 hover:bg-white'"
                                :aria-current="i === {{ $k }} ? 'true' : 'false'" aria-label="Promo {{ $loop->iteration }} dari {{ $promos->count() }}"></button>
                    @endforeach
                </div>
            @endif
            </div>
        </section>
    @else
        <section class="bg-ink text-white">
            <div class="container-x flex flex-col justify-center py-8 sm:py-12">
                <p class="eyebrow !text-copper-300">Toko {{ $site['site_name'] }}</p>
                <h1 class="heading mt-2 max-w-3xl text-2xl leading-tight [text-wrap:balance] sm:text-4xl">Lengkapi kedai kopi Anda dari satu toko.</h1>
                <p class="mt-3 max-w-xl text-sm text-stone-300 sm:text-base">{{ $site['tagline'] }}</p>
            </div>
        </section>
    @endif
        </div></div>
        <div x-show="tab === 'semua'"><x-usp-strip /><x-category-strip :cards="$categoryCards" /></div>
        <div x-show="tab === 'semua' || tab === 'promo'"><x-flash-sale /></div>
        <div x-show="tab === 'semua' || tab === 'baru'"><x-product-rail id="terbaru" title="Produk Terbaru" :products="$latest" href="#semua" /></div>
        <div x-show="tab === 'semua' || tab === 'unggulan'"><x-product-rail id="unggulan" title="Produk Unggulan" :products="$featured" /></div>
        <x-product-rail id="dilihat" title="Terakhir Dilihat" :products="\App\Support\ProductCookie::products(\App\Support\ProductCookie::ids('recent'))" />
    </div>
@else
    @php
        $curSlug = request('category');
        $current = $curSlug
            ? ($categories->firstWhere('slug', $curSlug) ?? $categories->flatMap(fn ($c) => $c->children)->firstWhere('slug', $curSlug))
            : null;
        $parentCat = $current ? ($current->parent_id ? $categories->firstWhere('id', $current->parent_id) : $current) : null;
        $pillCats = $parentCat ? $parentCat->children : collect();
    @endphp

    {{-- Header ringkas ala toko online: breadcrumb + judul (bukan banner besar) --}}
    <div class="border-b border-stone-200 bg-white">
        <div class="container-x py-4 sm:py-5">
            <nav aria-label="Breadcrumb" class="text-xs text-stone-500">
                <ol class="flex flex-wrap items-center gap-1.5">
                    <li><a href="{{ route('home') }}" class="hover:text-stone-900 hover:underline">Beranda</a></li>
                    <li aria-hidden="true">›</li>
                    <li><a href="{{ route('products.index') }}" @if(!$current) aria-current="page" class="font-medium text-stone-800" @else class="hover:text-stone-900 hover:underline" @endif>Katalog</a></li>
                    @if($current && $parentCat && $current->id !== $parentCat->id)
                        <li aria-hidden="true">›</li>
                        <li><a href="{{ route('products.index', ['category' => $parentCat->slug]) }}" class="hover:text-stone-900 hover:underline">{{ $parentCat->name }}</a></li>
                    @endif
                    @if($current)
                        <li aria-hidden="true">›</li>
                        <li aria-current="page" class="font-medium text-stone-800">{{ $current->name }}</li>
                    @endif
                </ol>
            </nav>
            <h1 class="heading mt-2 text-xl sm:text-2xl">{{ $current ? $current->name : (request('search') ? 'Hasil untuk “' . request('search') . '”' : 'Katalog Produk') }}</h1>
            @if($current && $current->description)
                <p class="mt-1 max-w-2xl text-sm text-stone-600">{{ \Illuminate\Support\Str::limit(strip_tags((string) $current->description), 160) }}</p>
            @elseif(!$current && !request('search'))
                <p class="mt-1 text-sm text-stone-600">{{ $site['tagline'] }}</p>
            @endif
        </div>
    </div>
    <div class="hidden lg:block"><x-category-strip :cards="$categoryCards" /></div>
@endif

{{-- SEMUA PRODUK --}}
<div id="semua" class="container-x {{ $landing ? 'pb-10 pt-8 sm:pb-12 sm:pt-12' : 'pb-10 pt-4 sm:pb-12 sm:pt-6' }}">

    @if($landing)
        <h2 class="heading mb-3 text-lg sm:mb-4 sm:text-xl">Semua Produk</h2>
    @endif

    @php
        $current   = $current ?? null;
        $parentCat = $parentCat ?? null;
        $pillCats  = $pillCats ?? collect();
        // Pill: sub-kategori dari kategori aktif; bila tidak ada, kategori utama.
        $pills = $pillCats->isNotEmpty() ? $pillCats : $categories;
        $allLabel = $pillCats->isNotEmpty() ? 'Semua ' . $parentCat->name : 'Semua';
        $allSlug = $pillCats->isNotEmpty() ? $parentCat->slug : null;
        $allUrl = route('products.index', array_merge(request()->except('page', 'category'), $allSlug ? ['category' => $allSlug] : []));
        $allActive = $allSlug ? ($current && $current->id === $parentCat->id) : !request('category');
        $filterKeys = ['brand', 'min_price', 'max_price', 'in_stock'];
        $activeCount = (request('brand') ? 1 : 0) + ((request('min_price') || request('max_price')) ? 1 : 0) + (request()->boolean('in_stock') ? 1 : 0);
        $resetUrl = route('products.index', request()->except(array_merge($filterKeys, ['page'])));
    @endphp

    {{-- Desktop: sidebar filter tetap terlihat (gaya marketplace). Di HP dipakai pill kategori + laci filter di bawah. --}}
    @php
        $catCount = fn ($c) => $c->products_count + $c->children->sum('products_count');
        $presets = [
            ['Di bawah Rp 5 jt', null, 5000000], ['Rp 5 jt – 25 jt', 5000000, 25000000],
            ['Rp 25 jt – 100 jt', 25000000, 100000000], ['Di atas Rp 100 jt', 100000000, null],
        ];
    @endphp
    <div x-data="filterDrawer" @keydown.escape.window="filters && close()" class="lg:grid lg:grid-cols-[250px_minmax(0,1fr)] lg:items-start lg:gap-7">
    <aside class="hidden lg:block" aria-label="Filter produk">
        <div class="sticky top-24 space-y-5 rounded-xl border border-stone-200 bg-white p-4">
            <div class="flex items-center justify-between">
                <h2 class="!text-sm font-bold text-stone-900">Filter</h2>
                @if($activeCount || request('category'))
                    <a href="{{ route('products.index', request()->only('search', 'sort')) }}" class="text-xs font-medium text-copper-700 hover:underline">Reset</a>
                @endif
            </div>

            <nav aria-label="Kategori">
                <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-stone-500">Kategori</h3>
                <ul class="space-y-0.5 text-sm">
                    <li><a href="{{ route('products.index', request()->except('page', 'category')) }}" @if(!request('category')) aria-current="page" @endif
                           class="flex items-center justify-between rounded-md px-2 py-1.5 {{ !request('category') ? 'bg-copper-50 font-semibold text-copper-700' : 'text-stone-700 hover:bg-stone-50' }}">Semua kategori</a></li>
                    @foreach($categories as $cat)
                        @php $catActive = request('category') === $cat->slug; $childActive = $cat->children->contains('slug', request('category')); @endphp
                        <li>
                            <a href="{{ route('products.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}" @if($catActive) aria-current="page" @endif
                               class="flex items-center justify-between rounded-md px-2 py-1.5 {{ $catActive ? 'bg-copper-50 font-semibold text-copper-700' : ($childActive ? 'font-semibold text-stone-900' : 'text-stone-700 hover:bg-stone-50') }}">
                                <span>{{ $cat->name }}</span><span class="text-xs font-normal text-stone-400">{{ $catCount($cat) }}</span>
                            </a>
                            @if(($catActive || $childActive) && $cat->children->isNotEmpty())
                                <ul class="ml-3 mt-0.5 space-y-0.5 border-l border-stone-200 pl-2">
                                    @foreach($cat->children as $child)
                                        @php $ch = request('category') === $child->slug; @endphp
                                        <li><a href="{{ route('products.index', array_merge(request()->except('page'), ['category' => $child->slug])) }}" @if($ch) aria-current="page" @endif
                                               class="flex items-center justify-between rounded-md px-2 py-1 {{ $ch ? 'font-semibold text-copper-700' : 'text-stone-600 hover:text-stone-900' }}"><span>{{ $child->name }}</span><span class="text-xs text-stone-400">{{ $child->products_count }}</span></a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>

            @if($brands->isNotEmpty())
                <fieldset>
                    <legend class="mb-2 text-xs font-semibold uppercase tracking-wide text-stone-500">Merek</legend>
                    <div class="max-h-44 space-y-0.5 overflow-y-auto pr-1 text-sm">
                        <label class="flex min-h-9 cursor-pointer items-center gap-2 rounded-md px-2 hover:bg-stone-50">
                            <input type="radio" name="brand" value="" form="filter-form" :disabled="!lg" @checked(!request('brand')) onchange="this.form.submit()" class="h-4 w-4 border-stone-300 text-copper-600 focus:ring-copper-500"> Semua merek
                        </label>
                        @foreach($brands as $brand)
                            <label class="flex min-h-9 cursor-pointer items-center gap-2 rounded-md px-2 hover:bg-stone-50">
                                <input type="radio" name="brand" value="{{ $brand->slug }}" form="filter-form" :disabled="!lg" @checked(request('brand') == $brand->slug) onchange="this.form.submit()" class="h-4 w-4 border-stone-300 text-copper-600 focus:ring-copper-500"> {{ $brand->name }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endif

            <fieldset>
                <legend class="mb-2 text-xs font-semibold uppercase tracking-wide text-stone-500">Harga</legend>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($presets as [$lab, $min, $max])
                        @php $on = (int) request('min_price') === (int) $min && (int) request('max_price') === (int) $max && (request('min_price') || request('max_price')); @endphp
                        <a href="{{ route('products.index', array_merge(request()->except('page', 'min_price', 'max_price'), array_filter(['min_price' => $min, 'max_price' => $max]))) }}"
                           class="rounded-full border px-2.5 py-1 text-xs {{ $on ? 'border-brand bg-brand text-white' : 'border-stone-300 text-stone-700 hover:border-stone-500' }}">{{ $lab }}</a>
                    @endforeach
                </div>
                <div class="mt-2 flex items-center gap-1.5">
                    <input type="number" name="min_price" form="filter-form" :disabled="!lg" min="0" inputmode="numeric" value="{{ request('min_price') }}" placeholder="Min" class="field !px-2 !py-1.5 text-sm" aria-label="Harga minimum">
                    <span class="text-stone-400" aria-hidden="true">–</span>
                    <input type="number" name="max_price" form="filter-form" :disabled="!lg" min="0" inputmode="numeric" value="{{ request('max_price') }}" placeholder="Maks" class="field !px-2 !py-1.5 text-sm" aria-label="Harga maksimum">
                </div>
            </fieldset>

            <label class="flex min-h-9 cursor-pointer items-center gap-2 text-sm text-stone-800">
                <input type="checkbox" name="in_stock" form="filter-form" :disabled="!lg" value="1" @checked(request()->boolean('in_stock')) onchange="this.form.submit()" class="h-4 w-4 rounded border-stone-300 text-copper-600 focus:ring-copper-500">
                Hanya yang stoknya tersedia
            </label>

            <button type="submit" form="filter-form" class="btn btn-primary btn-sm w-full">Terapkan</button>
        </div>
    </aside>

    <div class="min-w-0">
    <div>

        {{-- Toolbar: pill kategori, cari, urutkan, tombol Filter --}}
        <form id="filter-form" method="GET" action="{{ route('products.index') }}#semua" class="rounded-2xl border border-stone-200 bg-white">
            @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif

            <nav aria-label="Kategori" class="px-3 pt-3 sm:px-4 sm:pt-4 lg:hidden">
                <div class="-mx-3 flex gap-2 overflow-x-auto px-3 pb-3 [scrollbar-width:none] sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0 sm:pb-4 [&::-webkit-scrollbar]:hidden">
                    <a href="{{ $allUrl }}" @if($allActive) aria-current="page" @endif
                       class="inline-flex h-9 shrink-0 items-center rounded-full border px-3.5 text-[13px] transition {{ $allActive ? 'border-brand bg-brand text-white' : 'border-stone-300 text-stone-700 hover:border-stone-500' }}">{{ $allLabel }}</a>
                    @foreach($pills as $pill)
                        @php $pillActive = request('category') === $pill->slug; @endphp
                        <a href="{{ route('products.index', array_merge(request()->except('page'), ['category' => $pill->slug])) }}" @if($pillActive) aria-current="page" @endif
                           class="inline-flex h-9 shrink-0 items-center rounded-full border px-3.5 text-[13px] transition {{ $pillActive ? 'border-brand bg-brand text-white' : 'border-stone-300 text-stone-700 hover:border-stone-500' }}">{{ $pill->name }}</a>
                    @endforeach
                </div>
            </nav>

            <div class="flex flex-wrap items-center gap-2 border-t border-stone-100 p-3 sm:gap-3 sm:p-4 lg:border-t-0 lg:py-3">
                <p class="hidden text-sm font-medium text-stone-700 lg:block" role="status">{{ $products->total() }} produk</p>
                <div class="hidden">
                    <label for="f-search" class="sr-only">Cari produk</label>
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l4 4"/></svg>
                    <input id="f-search" type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama, SKU, deskripsi…" enterkeyhint="search" class="field !pl-9 max-sm:!text-base">
                </div>

                <div class="flex w-full items-center gap-2 sm:ml-auto sm:w-auto">
                    <label for="f-sort" class="sr-only">Urutkan</label>
                    <select id="f-sort" name="sort" onchange="this.form.submit()" class="field min-w-0 flex-1 sm:w-auto sm:flex-none sm:pr-9">
                        <option value="latest" @selected(request('sort', 'latest') == 'latest')>Terbaru</option>
                        <option value="price_asc" @selected(request('sort') == 'price_asc')>Harga Terendah</option>
                        <option value="price_desc" @selected(request('sort') == 'price_desc')>Harga Tertinggi</option>
                        <option value="name_asc" @selected(request('sort') == 'name_asc')>Nama A–Z</option>
                    </select>
                    <button type="button" x-ref="trigger" @click="open()" aria-haspopup="dialog" :aria-expanded="filters.toString()" class="btn btn-outline shrink-0 gap-2 lg:hidden">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/></svg>
                        Filter
                        @if($activeCount)
                            <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-brand px-1.5 text-[11px] font-semibold text-white" aria-hidden="true">{{ $activeCount }}</span>
                            <span class="sr-only">({{ $activeCount }} filter aktif)</span>
                        @endif
                    </button>
                </div>
            </div>
        </form>

        {{-- Drawer filter: panel kanan di desktop, bottom-sheet di HP. Input memakai atribut form="filter-form". --}}
        <div x-show="filters" x-cloak x-transition.opacity.duration.200ms @click="close()" class="fixed inset-0 z-[70] bg-black/40"></div>
        <div x-show="filters" x-cloak x-ref="panel" @keydown.tab="trap($event)"
             role="dialog" aria-modal="true" aria-labelledby="filter-title"
             x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
             x-transition:enter-start="translate-y-full sm:translate-y-0 sm:translate-x-full"
             x-transition:enter-end="translate-y-0 sm:translate-x-0"
             x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
             x-transition:leave-start="translate-y-0 sm:translate-x-0"
             x-transition:leave-end="translate-y-full sm:translate-y-0 sm:translate-x-full"
             class="fixed inset-x-0 bottom-0 z-[71] flex max-h-[88vh] flex-col rounded-t-2xl bg-white shadow-2xl sm:inset-y-0 sm:left-auto sm:right-0 sm:max-h-none sm:w-[400px] sm:rounded-none sm:rounded-l-2xl">
            <div class="flex items-center justify-between border-b border-stone-200 px-5 py-3">
                <h2 id="filter-title" class="heading text-xl">Filter</h2>
                <button type="button" @click="close()" class="flex h-11 w-11 items-center justify-center rounded-full text-stone-600 hover:bg-stone-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-copper-500" aria-label="Tutup filter">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <div class="flex-1 space-y-6 overflow-y-auto px-5 py-5">
                <div>
                    <label for="f-brand" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.08em] text-stone-600">Merek</label>
                    <select id="f-brand" name="brand" form="filter-form" :disabled="lg" class="field">
                        <option value="">Semua Merek</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->slug }}" @selected(request('brand') == $brand->slug)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                <fieldset>
                    <legend class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.08em] text-stone-600">Harga (Rp)</legend>
                    <div class="flex items-center gap-2">
                        <input type="number" name="min_price" form="filter-form" :disabled="lg" min="0" inputmode="numeric" value="{{ request('min_price') }}" placeholder="Min" class="field" aria-label="Harga minimum">
                        <span class="text-stone-500" aria-hidden="true">–</span>
                        <input type="number" name="max_price" form="filter-form" :disabled="lg" min="0" inputmode="numeric" value="{{ request('max_price') }}" placeholder="Maks" class="field" aria-label="Harga maksimum">
                    </div>
                </fieldset>

                <label class="flex min-h-11 cursor-pointer items-center gap-3 text-[15px] text-stone-800">
                    <input type="checkbox" name="in_stock" form="filter-form" :disabled="lg" value="1" @checked(request()->boolean('in_stock')) class="h-5 w-5 rounded border-stone-300 text-copper-600 focus:ring-copper-500">
                    Hanya yang stoknya tersedia
                </label>
            </div>

            <div class="flex gap-3 border-t border-stone-200 px-5 pt-4 pb-[max(1rem,env(safe-area-inset-bottom))]">
                <a href="{{ $resetUrl }}" class="btn btn-outline flex-1">Reset</a>
                <button type="submit" form="filter-form" class="btn btn-primary flex-[2]">Terapkan</button>
            </div>
        </div>
    </div>

    <div class="min-w-0 {{ $landing ? '' : 'mt-5' }}">
        @if($landing)
            <p class="mb-3 text-sm text-stone-600 lg:hidden" role="status">{{ $products->total() }} produk</p>
        @else
            @php
                $chips = array_filter([
                    'brand'     => $brands->firstWhere('slug', request('brand'))->name ?? null,
                    'search'    => request('search') ? '“' . request('search') . '”' : null,
                    'min_price' => request('min_price') ? 'Min Rp ' . number_format((int) request('min_price'), 0, ',', '.') : null,
                    'max_price' => request('max_price') ? 'Maks Rp ' . number_format((int) request('max_price'), 0, ',', '.') : null,
                    'in_stock'  => request()->boolean('in_stock') ? 'Stok tersedia' : null,
                ]);
            @endphp
            <div class="mb-4 flex flex-wrap items-center gap-x-4 gap-y-2">
                <span class="text-sm text-stone-600 lg:hidden" role="status">{{ $products->total() }} produk</span>
                @foreach($chips as $key => $label)
                    <a href="{{ route('products.index', request()->except($key, 'page')) }}" class="inline-flex min-h-8 items-center gap-1.5 rounded-full border border-stone-300 bg-white px-3 py-1 text-xs text-stone-700 transition hover:border-copper-500" aria-label="Hapus filter {{ $label }}">
                        {{ $label }} <span aria-hidden="true">×</span>
                    </a>
                @endforeach
            </div>
        @endif

        @if($products->count())
            <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 sm:gap-4 lg:grid-cols-3 lg:gap-4 xl:grid-cols-4">
                @foreach($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            <div class="mt-10">{{ $products->links() }}</div>
        @else
            <div class="rounded-xl border border-stone-200 bg-white px-6 py-14 text-center">
                <svg class="mx-auto h-10 w-10 text-stone-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5M8.5 11h5"/></svg>
                <p class="mt-3 font-semibold text-stone-800">Produk tidak ditemukan</p>
                <p class="mt-1 text-sm text-stone-500">Coba kata kunci yang lebih umum, atau hapus beberapa filter.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm mt-4">Reset semua filter</a>
            </div>
        @endif
    </div>
    </div>
    </div>
</div>
@endsection
