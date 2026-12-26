<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\ProductCookie;

class WishlistController extends Controller
{
    public function index()
    {
        return view('customer.wishlist', ['products' => ProductCookie::products(ProductCookie::ids('wishlist'))]);
    }

    public function toggle(string $slug)
    {
        $id = Product::where('slug', $slug)->where('is_active', true)->firstOrFail()->id;
        $ids = ProductCookie::ids('wishlist');
        ProductCookie::put('wishlist', in_array($id, $ids) ? array_values(array_diff($ids, [$id])) : array_merge([$id], $ids), 50);

        return back();
    }
}
