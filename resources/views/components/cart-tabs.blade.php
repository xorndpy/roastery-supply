{{-- HP: Keranjang & Wishlist jadi satu tempat --}}
<nav class="container-x flex gap-2 pt-4 lg:hidden" aria-label="Keranjang dan wishlist">
    @foreach(['customer.cart.index' => 'Keranjang', 'wishlist.index' => 'Wishlist'] as $route => $label)
        <a href="{{ route($route) }}" class="flex-1 rounded-lg border border-stone-200 py-2 text-center text-sm font-semibold {{ request()->routeIs($route) ? 'bg-copper-600 text-white' : 'bg-white text-stone-700' }}">{{ $label }}</a>
    @endforeach
</nav>
