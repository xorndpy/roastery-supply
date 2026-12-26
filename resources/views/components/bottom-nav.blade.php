<nav class="bottom-nav fixed inset-x-0 bottom-0 z-40 grid grid-cols-5 border-t border-stone-200 bg-white pb-[env(safe-area-inset-bottom)] lg:hidden" aria-label="Navigasi bawah">
    @foreach([
        ['Beranda', route('home'), request()->routeIs('home'), 'M3 11l9-8 9 8v10h-6v-6H9v6H3z'],
        ['Katalog', route('products.index'), request()->routeIs('products.index'), 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
        ['Wishlist', route('wishlist.index'), request()->routeIs('wishlist.*'), 'M12 20S4 15 4 9a4 4 0 018-1 4 4 0 018 1c0 6-8 11-8 11z'],
        ['Keranjang', route('customer.cart.index'), request()->routeIs('customer.cart.*'), 'M5 8h14l-1 13H6zM9 8V6a3 3 0 016 0v2'],
        ['Akun', auth()->check() ? route('profile.edit') : route('login'), request()->routeIs('profile.*', 'login'), 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0'],
    ] as [$label, $url, $on, $icon])
        <a href="{{ $url }}" @if($on) aria-current="page" @endif class="flex flex-col items-center gap-0.5 py-2 text-[11px] font-medium {{ $on ? 'text-copper-700' : 'text-stone-500' }}">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>{{ $label }}
        </a>
    @endforeach
</nav>
