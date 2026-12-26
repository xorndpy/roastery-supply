@props(['product'])
@php
    $image = $product->images->first();
    $soldOut = ($product->stock ?? 0) <= 0;
    $fi = $product->flashItem();
    $low = !$soldOut && $product->stock <= ($product->stock_threshold ?? 5);

    // Tampilan foto diatur dari Admin > Pengaturan > Tampilan (berlaku global).
    // Di HP rasio potret dipadatkan jadi persegi supaya kartu tidak terlalu tinggi; mulai tablet ikut pengaturan.
    $ratio = ['portrait' => 'aspect-square sm:aspect-[4/5]', 'square' => 'aspect-square', 'landscape' => 'aspect-[4/3]'][$site['card_ratio'] ?? 'portrait'] ?? 'aspect-square sm:aspect-[4/5]';
    $cover = ($site['card_fit'] ?? 'contain') === 'cover';

    // Rating & terjual (hanya tampil bila datanya dikirim controller dan > 0)
    $ratingCount = (int) ($product->rating_count ?? 0);
    $ratingAvg   = $ratingCount ? (float) $product->rating_avg : null;
    $sold        = (int) ($product->sold_qty ?? 0);
    $soldLabel   = $sold >= 1000 ? rtrim(rtrim(number_format($sold / 1000, 1, ',', '.'), '0'), ',') . 'rb+' : $sold;
@endphp

<div class="group flex h-full flex-col overflow-hidden rounded-lg border border-stone-200 bg-white transition-colors duration-200 hover:border-stone-400">
    <div class="relative">
    <a href="{{ route('products.show', $product->slug) }}" class="relative block {{ $ratio }} overflow-hidden bg-white">
        @if($image)
            <img src="{{ thumb_url($image->image) }}" alt="{{ $product->name }}" loading="lazy" decoding="async" width="480" height="480"
                 onerror="this.onerror=null;this.src='{{ media_url($image->image) }}'"
                 class="h-full w-full mix-blend-multiply {{ $cover ? 'object-cover' : 'object-contain p-2 sm:p-3' }} {{ $soldOut ? 'opacity-50' : '' }}">
        @else
            <div class="flex h-full w-full items-center justify-center bg-stone-100 text-xs text-stone-400">Foto produk</div>
        @endif
        @if($fi || $product->is_featured)
            <div class="absolute left-2 top-2 flex flex-col items-start gap-1 sm:left-3 sm:top-3">
                @if($fi)<span class="rounded-full bg-copper-500 px-2 py-0.5 text-[11px] font-bold text-white">-{{ $fi->discountPercent() }}%</span>@endif
                @if($product->is_featured)<span class="rounded-full bg-brand px-2 py-0.5 text-[11px] font-medium text-white">Unggulan</span>@endif
            </div>
        @endif
    </a>
        @php $liked = in_array($product->id, \App\Support\ProductCookie::ids('wishlist')); @endphp
        <form method="POST" action="{{ route('wishlist.toggle', $product->slug) }}" class="absolute right-2 top-2">
            @csrf
            <button type="submit" aria-pressed="{{ $liked ? 'true' : 'false' }}" aria-label="Wishlist" class="flex h-9 w-9 items-center justify-center rounded-full bg-white shadow {{ $liked ? 'text-red-600' : 'text-stone-500' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="{{ $liked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 20S4 15 4 9a4 4 0 018-1 4 4 0 018 1c0 6-8 11-8 11z"/></svg>
            </button>
        </form>
    </div>

    <div class="flex flex-1 flex-col border-t border-stone-100 p-3 sm:p-4">
        @if($product->brand)
            <span class="truncate text-xs text-stone-500">{{ $product->brand->name }}</span>
        @endif
        <a href="{{ route('products.show', $product->slug) }}" title="{{ $product->name }}" class="mt-1 line-clamp-1 text-[13px] font-medium leading-[1.3] text-stone-900 transition hover:text-brand sm:line-clamp-2 sm:text-[15px] sm:leading-snug">{{ $product->short_name }}</a>

        @if($fi)
            <div class="mt-2 flex flex-wrap items-baseline gap-x-2 sm:mt-3"><span class="font-semibold text-copper-700">Rp {{ number_format($fi->sale_price, 0, ',', '.') }}</span><span class="text-xs text-stone-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span></div>
        @else
        <div class="mt-2 text-[15px] font-semibold text-stone-900 sm:mt-3 sm:text-base">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
        @endif
        @if($ratingCount > 0 || $sold > 0)
            <p class="mt-1.5 flex flex-wrap items-center gap-x-1.5 text-xs text-stone-600">
                @if($ratingCount > 0)
                    <span class="inline-flex items-center gap-0.5">
                        <svg class="h-3.5 w-3.5 text-amber-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3 6.1 20.6l1.3-6.6L2.5 9.4l6.6-.8z"/></svg>
                        <span class="font-medium text-stone-800">{{ number_format($ratingAvg, 1, ',', '.') }}</span>
                        <span class="sr-only">dari 5, {{ $ratingCount }} ulasan</span>
                    </span>
                @endif
                @if($ratingCount > 0 && $sold > 0)<span aria-hidden="true">·</span>@endif
                @if($sold > 0)<span>Terjual {{ $soldLabel }}</span>@endif
            </p>
        @endif
        @if($soldOut || $low)
            <p class="mt-1 flex items-center gap-1.5 text-xs {{ $soldOut ? 'text-red-700' : 'text-amber-700' }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $soldOut ? 'bg-red-600' : 'bg-amber-600' }}" aria-hidden="true"></span>
                {{ $soldOut ? 'Stok habis' : 'Sisa ' . $product->stock }}
            </p>
        @endif

        <form method="POST" action="{{ route('customer.cart.store') }}" class="mt-auto pt-3 sm:pt-5">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="quantity" value="1">
            <button type="submit" @disabled($soldOut) class="btn {{ $soldOut ? 'btn-outline' : 'btn-primary' }} btn-sm w-full gap-1.5 whitespace-nowrap !px-2 max-sm:!h-11 sm:!px-4">
                @if($soldOut)
                    Stok Habis
                @else
                    <svg class="h-4 w-4 shrink-0 sm:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    <span class="sm:hidden">Keranjang</span>
                    <span class="hidden sm:inline">Tambah ke Keranjang</span>
                    <span class="sr-only sm:hidden"> — tambah {{ $product->name }} ke keranjang</span>
                @endif
            </button>
        </form>
        <label class="mt-2 flex min-h-6 cursor-pointer items-center gap-2 text-xs text-stone-600 hover:text-stone-900">
            <input type="checkbox" data-compare-url="{{ route('compare.toggle', $product->slug) }}" aria-label="Bandingkan {{ $product->name }}"
                   @checked(in_array($product->id, array_map('intval', (array) session('compare', [])), true)) onchange="window.toggleCompare(this)"
                   class="h-4 w-4 rounded border-stone-300 text-copper-600 focus:ring-copper-500">
            Bandingkan
        </label>
    </div>
</div>
