@extends('layouts.shop')
@section('title', 'Wishlist')
@section('content')
<x-cart-tabs />
<div class="container-x py-8">
    <h1 class="heading mb-4 hidden text-xl sm:text-2xl lg:block">Wishlist</h1>
    @if($products->isEmpty())
        <p class="text-sm text-stone-600">Belum ada produk. <a href="{{ route('products.index') }}" class="font-semibold text-copper-700 hover:underline">Lihat katalog</a></p>
    @else
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            @foreach($products as $product)<x-product-card :product="$product" />@endforeach
        </div>
    @endif
</div>
@endsection
