@php
    // Strip keunggulan ringkas di bawah banner. Item ke-3 menampilkan ambang gratis ongkir bila diatur di Pengaturan.
    $freeMin = app(\App\Services\ShippingService::class)->freeShippingMin();
    $perks = [
        ['Produk lengkap', 'Untuk kedai & roastery', 'M3 9l1.5-5h15L21 9M4 9v11h16V9M9 20v-6h6v6'],
        ['Lacak pesanan', 'Langsung dari akun', 'M3 7h11v9H3zM14 10h4l3 3v3h-7M7 19a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM17 19a1.5 1.5 0 100-3 1.5 1.5 0 000 3z'],
        $freeMin > 0
            ? ['Gratis ongkir', 'Min. Rp ' . number_format($freeMin, 0, ',', '.'), 'M3 7h18v12H3zM3 7l2-3h14l2 3M16 13h2']
            : ['Ongkir otomatis', 'Sesuai alamat tujuan', 'M3 7h18v12H3zM3 7l2-3h14l2 3M16 13h2'],
        ['Retur mudah', 'Ajukan dari akun', 'M4 12a8 8 0 018-8 8 8 0 016 2.6M20 4v4h-4M20 12a8 8 0 01-8 8 8 8 0 01-6-2.6M4 20v-4h4'],
        ['Garansi & servis', 'Suku cadang & perbaikan', 'M12 15a6 6 0 100-12 6 6 0 000 12zM8.5 14l-1.5 7 5-3 5 3-1.5-7'],
        ['Konsultasi gratis', 'Pilih produk yang tepat', 'M4 14v-2a8 8 0 0116 0v2M4 14h3v5H5a1 1 0 01-1-1zM20 14h-3v5h2a1 1 0 001-1zM17 19c0 1.5-2 2-5 2'],
    ];
@endphp
<section class="container-x pt-4 sm:pt-6" aria-label="Keunggulan berbelanja">
    <ul class="flex gap-5 overflow-x-auto rounded-xl border border-stone-200 bg-white px-4 py-3 [scrollbar-width:none] sm:grid sm:grid-cols-3 sm:gap-x-6 sm:gap-y-3 lg:grid-cols-6 [&::-webkit-scrollbar]:hidden">
        @foreach($perks as [$ttl, $sub, $icon])
            <li class="flex shrink-0 items-center gap-2.5 max-sm:w-[176px]">
                <svg class="h-6 w-6 shrink-0 text-copper-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                <span class="min-w-0 leading-tight">
                    <span class="block text-[13px] font-semibold text-stone-900">{{ $ttl }}</span>
                    <span class="block truncate text-xs text-stone-500">{{ $sub }}</span>
                </span>
            </li>
        @endforeach
    </ul>
</section>
