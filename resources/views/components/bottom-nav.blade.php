<nav class="bottom-nav fixed inset-x-0 bottom-0 z-40 grid grid-cols-4 border-t border-stone-200 bg-white pb-[env(safe-area-inset-bottom)] lg:hidden" aria-label="Navigasi bawah">
    @foreach([
        ['Beranda', route('home'), request()->routeIs('home'), 'M3 11l9-8 9 8v10h-6v-6H9v6H3z'],
        ['Katalog', route('products.index'), request()->routeIs('products.index'), 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
        ['Cari', '#cari', false, 'M11 18a7 7 0 100-14 7 7 0 000 14zM20 20l-4-4'],
        ['Keranjang', route('customer.cart.index'), request()->routeIs('customer.cart.*', 'wishlist.*'), 'M5 8h14l-1 13H6zM9 8V6a3 3 0 016 0v2'],
    ] as [$label, $url, $on, $icon])
        <a href="{{ $url }}" @if($url === '#cari') x-data @click.prevent="$dispatch('buka-cari')" @endif @if($on) aria-current="page" @endif class="flex flex-col items-center gap-0.5 py-2 text-[11px] font-medium {{ $on ? 'text-copper-700' : 'text-stone-500' }}">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>{{ $label }}
        </a>
    @endforeach
</nav>
