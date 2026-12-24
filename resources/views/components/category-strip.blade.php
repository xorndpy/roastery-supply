@props(['cards'])
@if($cards->isNotEmpty())
    <section class="container-x pt-5 sm:pt-8" aria-label="Kategori produk">
        <x-rail>
            @foreach($cards as $c)
                <a href="{{ route('products.index', ['category' => $c->slug]) }}" class="group flex w-[88px] shrink-0 snap-start flex-col items-center text-center first:ml-auto last:mr-auto sm:w-[120px]">
                    @if(!empty($c->image))
                        <img src="{{ media_url($c->image) }}" alt="" loading="lazy" class="h-14 w-14 object-contain transition duration-300 group-hover:scale-110 sm:h-20 sm:w-20">
                    @else
                        <span class="heading flex h-14 w-14 items-center justify-center rounded-full bg-copper-50 text-2xl text-copper-600 sm:h-20 sm:w-20">{{ \Illuminate\Support\Str::substr($c->name, 0, 1) }}</span>
                    @endif
                    <span class="mt-2 text-xs font-semibold text-stone-800 group-hover:text-copper-700 sm:text-[13px]">{{ $c->name }}</span>
                </a>
            @endforeach
        </x-rail>
    </section>
@endif
