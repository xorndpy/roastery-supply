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
    <div class="ticker border-b border-stone-200 bg-white py-2 text-[13px] font-medium text-stone-800">
        <div class="ticker-track">
            @foreach([false, true] as $copy)
                <ul class="ticker-list" @if($copy) aria-hidden="true" @endif>
                    @for($r = 0, $n = (int) ceil(6 / $items->count()); $r < $n; $r++)
                        @foreach($items as $item)<li class="flex items-center gap-3"><span class="h-2 w-2 shrink-0 rounded-full bg-[#6b3f26]" aria-hidden="true"></span>{{ $item }}</li>@endforeach
                    @endfor
                </ul>
            @endforeach
        </div>
    </div>
@endif
