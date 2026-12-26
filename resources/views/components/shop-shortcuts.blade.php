{{-- Baris pintasan berikon di beranda toko --}}
@php
    $links = [
        ['Semua Produk', route('products.index') . '#semua', 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
        ['Wishlist', route('wishlist.index'), 'M12 20S4 15 4 9a4 4 0 018-1 4 4 0 018 1c0 6-8 11-8 11z'],
        ['Merek', route('products.brands'), 'M3 12V4h8l10 10-8 8zM7.5 8.5h.01'],
        ['Bandingkan', route('compare.index'), 'M7 7h13l-3-3M17 17H4l3 3'],
        ['Artikel', route('articles.index'), 'M5 3h14v18H5zM8 8h8M8 12h8M8 16h5'],
        ['Cabang', route('branches.index'), 'M12 21s7-6 7-12a7 7 0 10-14 0c0 6 7 12 7 12zM12 11.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z'],
        ['Konsultasi', route('contact.index'), 'M4 5h16v11H9l-5 4z'],
    ];
@endphp
<nav class="container-x pt-4 sm:pt-6" aria-label="Pintasan">
    <ul class="grid grid-cols-3 gap-y-4 rounded-xl border border-stone-200 bg-white px-2 py-4 sm:grid-cols-7">
        @foreach($links as [$label, $url, $icon])
            <li>
                <a href="{{ $url }}" class="group flex flex-col items-center gap-2 text-center text-xs font-semibold text-stone-800 hover:text-copper-700">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-copper-50 text-copper-600 transition group-hover:scale-110 group-hover:bg-copper-600 group-hover:text-white">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                    </span>
                    {{ $label }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
