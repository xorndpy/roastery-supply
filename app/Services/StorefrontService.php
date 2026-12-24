<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;

/** Data etalase toko yang dipakai bersama oleh Beranda dan Katalog (satu sumber, tampilan konsisten). */
class StorefrontService
{
    public function categoryCards(int $limit = 12): Collection
    {
        $withCount = ['products' => fn ($q) => $q->where('is_active', true)];

        return Category::where('is_active', true)->whereNull('parent_id')
            ->withCount($withCount)
            ->with(['children' => fn ($q) => $q->where('is_active', true)->withCount($withCount)])
            ->orderBy('name')->get()
            ->each(fn ($c) => $c->products_count += $c->children->sum('products_count'))
            ->filter(fn ($c) => $c->products_count > 0)
            ->sortByDesc('products_count')->values()->take($limit);
    }

    public function featured(int $limit = 6): Collection
    {
        return Product::where('is_active', true)->where('is_featured', true)
            ->with(['category', 'brand', 'images'])->withCardStats()->latest()->take($limit)->get();
    }

    public function latest(int $limit = 10): Collection
    {
        return Product::where('is_active', true)
            ->with(['category', 'brand', 'images'])->withCardStats()->latest()->take($limit)->get();
    }
}
