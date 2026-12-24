{{-- Panel saran pencarian. Dipakai di dalam elemen dengan x-data="suggest(...)". --}}
<div x-ref="panel" x-show="open" x-cloak x-transition.opacity.duration.120ms
     @keydown.arrow-down.prevent="step($event, 1)" @keydown.arrow-up.prevent="step($event, -1)" @keydown.escape.stop="$refs.input.focus(); $nextTick(() => close())"
     id="{{ $id }}" aria-label="Saran pencarian"
     class="absolute inset-x-0 top-full z-[60] mt-2 overflow-hidden rounded-2xl border border-stone-200 bg-white text-left shadow-xl">
    <p class="sr-only" aria-live="polite" x-text="open ? total + ' saran tersedia' : ''"></p>
    <template x-if="items.length">
        <div>
            <p class="px-4 pb-1 pt-3 text-[11px] font-semibold uppercase tracking-wide text-stone-500">Produk</p>
            <ul>
                <template x-for="p in items" :key="p.url">
                    <li>
                        <a :href="p.url" data-sug class="flex items-center gap-3 px-4 py-2 hover:bg-stone-50 focus:bg-stone-50 focus:outline-none">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-stone-200 bg-white">
                                <img x-show="p.thumb" :src="p.thumb" alt="" class="h-full w-full object-contain mix-blend-multiply">
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-medium text-stone-900" x-text="p.name"></span>
                                <span class="block truncate text-xs text-stone-500" x-text="p.brand"></span>
                            </span>
                            <span class="shrink-0 text-sm font-semibold text-copper-700" x-text="p.price"></span>
                        </a>
                    </li>
                </template>
            </ul>
        </div>
    </template>
    <template x-if="cats.length || brands.length">
        <div class="border-t border-stone-100 px-4 py-3">
            <p class="pb-1.5 text-[11px] font-semibold uppercase tracking-wide text-stone-500">Kategori &amp; merek</p>
            <div class="flex flex-wrap gap-2">
                <template x-for="c in cats" :key="c.url"><a :href="c.url" data-sug class="rounded-full border border-stone-300 px-3 py-1 text-xs text-stone-700 hover:border-stone-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-copper-500" x-text="c.name"></a></template>
                <template x-for="b in brands" :key="b.url"><a :href="b.url" data-sug class="rounded-full border border-stone-300 px-3 py-1 text-xs text-stone-700 hover:border-stone-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-copper-500" x-text="b.name"></a></template>
            </div>
        </div>
    </template>
    <button type="submit" class="block w-full border-t border-stone-100 bg-stone-50 px-4 py-2.5 text-left text-sm font-medium text-copper-700 hover:bg-stone-100 focus:outline-none focus-visible:bg-stone-100">
        Lihat semua hasil untuk “<span x-text="q"></span>”
    </button>
</div>
