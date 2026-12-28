{{-- HP: Keranjang & Wishlist jadi satu tempat --}}
<nav class="container-x flex gap-2 pt-4 lg:hidden" aria-label="Keranjang dan wishlist">
    <button type="button" onclick="history.length > 1 ? history.back() : location.assign('{{ route('products.index') }}')"
            class="flex w-10 shrink-0 items-center justify-center rounded-lg border border-stone-200 bg-white text-stone-700" aria-label="Kembali">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
    </button>
    @foreach(['customer.cart.index' => 'Keranjang', 'wishlist.index' => 'Wishlist'] as $route => $label)
        <a href="{{ route($route) }}" class="flex-1 rounded-lg border border-stone-200 py-2 text-center text-sm font-semibold {{ request()->routeIs($route) ? 'bg-copper-600 text-white' : 'bg-white text-stone-700' }}">{{ $label }}</a>
    @endforeach
</nav>
