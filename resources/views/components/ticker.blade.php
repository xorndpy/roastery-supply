{{-- Teks berjalan di bawah navbar. Berhenti saat di-hover; diam bila prefers-reduced-motion. --}}
@php
    $items = collect(preg_split('/\R/', (string) ($site['ticker_text'] ?? '')))->map(fn ($t) => trim($t))->filter()->values();
    if ($items->isEmpty()) {
        $freeMin = app(\App\Services\ShippingService::class)->freeShippingMin();
        $items = \App\Models\Banner::active()->forPlacement('katalog')->orderBy('sort_order')->pluck('title')
            ->filter(fn ($t) => mb_strlen(trim((string) $t)) > 3)->values();
        if ($freeMin > 0) $items->push('Gratis ongkir min. belanja Rp ' . number_format($freeMin, 0, ',', '.'));
        if (!empty($site['tagline'])) $items->push($site['tagline']);
    }
@endphp
@if($items->isNotEmpty())
    <div class="ticker bg-copper-600 py-2 text-[13px] font-semibold text-white">
        <div class="ticker-track">
            @foreach([false, true] as $copy)
                <ul class="ticker-list" @if($copy) aria-hidden="true" @endif>
                    @foreach($items as $item)<li class="flex items-center gap-2"><svg class="h-4 w-4 shrink-0 text-yellow-300" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13 2 4 14h6l-1 8 9-12h-6z"/></svg>{{ $item }}</li>@endforeach
                </ul>
            @endforeach
        </div>
    </div>
@endif
