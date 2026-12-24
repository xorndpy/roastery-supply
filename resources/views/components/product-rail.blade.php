@props(['id', 'title', 'products', 'href' => null, 'linkLabel' => 'Lihat semua'])
@if($products->isNotEmpty())
    <section class="container-x pt-6 sm:pt-10" aria-labelledby="{{ $id }}-title">
        <div class="mb-3 flex items-center justify-between gap-4 sm:mb-4">
            <h2 id="{{ $id }}-title" class="heading text-lg sm:text-xl">{{ $title }}</h2>
            @if($href)<a href="{{ $href }}" class="text-sm font-medium text-copper-700 hover:underline">{{ $linkLabel }}</a>@endif
        </div>
        <x-rail>
            @foreach($products as $product)
                <div class="w-[176px] shrink-0 snap-start sm:w-[230px] lg:w-[250px]"><x-product-card :product="$product" /></div>
            @endforeach
        </x-rail>
    </section>
@endif
