<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Facades\Cookie;

/** Daftar id produk di cookie terenkripsi (wishlist & terakhir dilihat), tanpa migrasi. */
class ProductCookie
{
    public static function ids(string $name): array
    {
        $queued = Cookie::queued($name)?->getValue();

        return array_values(array_filter(array_map('intval', explode(',', (string) ($queued ?? request()->cookie($name))))));
    }

    public static function put(string $name, array $ids, int $max): void
    {
        Cookie::queue($name, implode(',', array_slice($ids, 0, $max)), 60 * 24 * 365);
    }

    public static function products(array $ids)
    {
        return Product::where('is_active', true)->whereIn('id', $ids)->with(['brand', 'images', 'category'])->get()
            ->sortBy(fn ($p) => array_search($p->id, $ids))->values();
    }
}
