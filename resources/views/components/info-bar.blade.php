@php
    // Bar atas: jaminan toko di tengah.
    $freeMin = app(\App\Services\ShippingService::class)->freeShippingMin();
    $months = (int) (($site['warranty_default_months'] ?? null) ?: 12);
    $perks = [
        ['Garansi ' . ($months % 12 === 0 ? ($months / 12) . ' Tahun' : $months . ' Bulan'), 'M12 3l7 3v5c0 5-3 8-7 10-4-2-7-5-7-10V6zM9 12l2 2 4-4'],
        [$freeMin > 0 ? 'Gratis Ongkir*' : 'Ongkir Otomatis', 'M3 7h11v9H3zM14 10h4l3 3v3h-7M7 19a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM17 19a1.5 1.5 0 100-3 1.5 1.5 0 000 3z'],
        ['Produk Original', 'M12 21a9 9 0 100-18 9 9 0 000 18zM8 12l3 3 5-6'],
    ];
@endphp
<div class="bg-copper-700 text-xs text-white">
    <div class="container-x relative flex min-h-9 items-center justify-center py-1.5">
        <ul class="flex w-full items-center justify-between gap-2 text-[11px] font-semibold sm:w-auto sm:justify-center sm:gap-8 sm:text-xs">
            @foreach($perks as [$label, $icon])
                <li class="flex items-center gap-1 whitespace-nowrap sm:gap-1.5" @if($label === 'Gratis Ongkir*') title="Min. belanja Rp {{ number_format($freeMin, 0, ',', '.') }}" @endif>
                    <svg class="h-3.5 w-3.5 shrink-0 sm:h-4 sm:w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>{{ $label }}
                </li>
            @endforeach
        </ul>
    </div>
</div>
