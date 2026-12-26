@php
    $vouchers = \App\Models\Voucher::active()->where('is_public', true)
        ->where(fn ($q) => $q->whereNull('start_at')->orWhere('start_at', '<=', now()))
        ->where(fn ($q) => $q->whereNull('end_at')->orWhere('end_at', '>=', now()))
        ->where(fn ($q) => $q->whereNull('quota')->orWhere('quota', 0)->orWhereColumn('used_count', '<', 'quota'))
        ->take(3)->get();
@endphp
@if($vouchers->isNotEmpty())
    <section class="container-x pt-6" aria-label="Voucher">
        <h2 class="heading mb-3 text-lg sm:text-xl">Voucher untukmu</h2>
        <ul class="grid gap-3 md:grid-cols-3">
            @foreach($vouchers as $v)
                <li class="flex items-center justify-between gap-3 rounded-xl border-2 border-dashed border-copper-500 bg-copper-50 p-4" x-data="{ ok: false }">
                    <div>
                        <p class="font-bold text-copper-700">{{ $v->benefit }}</p>
                        <p class="text-xs text-stone-600">Min. Rp {{ number_format((float) $v->min_purchase, 0, ',', '.') }} · {{ $v->code }}@if($v->is_new_member_only) · member baru @endif</p>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" @click="navigator.clipboard?.writeText(@js($v->code)).then(() => ok = true)" x-text="ok ? 'Tersalin' : 'Salin'">Salin</button>
                </li>
            @endforeach
        </ul>
    </section>
@endif
