{{-- Teks berjalan di bawah navbar. Berhenti saat di-hover; diam bila prefers-reduced-motion. --}}
@php
    $freeMin = app(\App\Services\ShippingService::class)->freeShippingMin();
    $items = \App\Models\Banner::active()->forPlacement('katalog')->orderBy('sort_order')->pluck('title')->filter()->values();
    if ($freeMin > 0) $items->push('Gratis ongkir min. belanja Rp ' . number_format($freeMin, 0, ',', '.'));
    if (!empty($site['tagline'])) $items->push($site['tagline']);
@endphp
@if($items->isNotEmpty())
    <div class="ticker border-b border-copper-100 bg-copper-50 py-2 text-[13px] text-copper-900">
        <div class="ticker-track">
            @foreach([false, true] as $copy)
                <ul class="ticker-list" @if($copy) aria-hidden="true" @endif>
                    @foreach($items as $item)<li>{{ $item }}</li>@endforeach
                </ul>
            @endforeach
        </div>
    </div>
@endif
