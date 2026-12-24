@php
    // Bar info tipis di atas header: gratis ongkir (bila diatur), bantuan, lacak pesanan, kontak.
    $freeMin = app(\App\Services\ShippingService::class)->freeShippingMin();
    $phone = $site['contact_phone'] ?? null;
@endphp
@if($freeMin > 0 || $phone)
    <div class="bg-stone-900 text-xs text-stone-200">
        <div class="container-x flex min-h-9 items-center justify-center gap-4 py-1.5 sm:justify-between">
            <p class="flex items-center gap-2 text-center">
                @if($freeMin > 0)
                    <svg class="h-4 w-4 shrink-0 text-copper-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7M7 19a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM17 19a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/></svg>
                    <span>Gratis ongkir untuk belanja min. <b class="text-white">Rp {{ number_format($freeMin, 0, ',', '.') }}</b></span>
                @else
                    <span>{{ $site['tagline'] }}</span>
                @endif
            </p>
            <nav aria-label="Tautan cepat" class="hidden items-center gap-5 sm:flex">
                <a href="{{ route('faq') }}" class="hover:text-white">Bantuan</a>
                <a href="{{ route('customer.orders.index') }}" class="hover:text-white">Lacak Pesanan</a>
                @if($phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="hover:text-white">{{ $phone }}</a>@endif
            </nav>
        </div>
    </div>
@endif
