<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;
use App\Models\Brand;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    /** Tambahan data kartu produk: rating rata-rata (ulasan disetujui) dan jumlah terjual (pesanan selesai). */
    private function withCardStats($query)
    {
        return $query
            ->withAvg(['reviews as rating_avg' => fn ($r) => $r->where('is_approved', true)], 'rating')
            ->withCount(['reviews as rating_count' => fn ($r) => $r->where('is_approved', true)])
            ->withSum(['orderItems as sold_qty' => fn ($o) => $o->whereHas('order', fn ($x) => $x->where('status', 'selesai'))], 'quantity');
    }

    /** Saran pencarian (autocomplete): produk, kategori, dan merek yang cocok dengan kata kunci. */
    public function suggest(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['q' => $q, 'products' => [], 'categories' => [], 'brands' => []]);
        }
        $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';

        $products = Product::where('is_active', true)
            ->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('sku', 'like', $like))
            ->with(['brand', 'images'])->orderBy('name')->take(6)->get()
            ->map(fn ($p) => [
                'name'  => $p->name,
                'brand' => $p->brand?->name,
                'price' => 'Rp ' . number_format((int) $p->price, 0, ',', '.'),
                'url'   => route('products.show', $p->slug),
                'thumb' => ($img = $p->images->first()) ? thumb_url($img->image) : null,
            ]);
        $categories = Category::where('is_active', true)->where('name', 'like', $like)->orderBy('name')->take(3)->get()
            ->map(fn ($c) => ['name' => $c->name, 'url' => route('products.index', ['category' => $c->slug])]);
        $brands = Brand::where('is_active', true)->where('name', 'like', $like)->orderBy('name')->take(3)->get()
            ->map(fn ($b) => ['name' => $b->name, 'url' => route('products.index', ['brand' => $b->slug])]);

        return response()->json(['q' => $q, 'products' => $products, 'categories' => $categories, 'brands' => $brands]);
    }

    public function index(Request $request)
    {
        $query = $this->withCardStats(Product::where('is_active', true)
            ->with(['category', 'brand', 'images']));

        // Filter kategori
        if ($request->category) {
            // Kategori induk juga menampilkan produk dari sub-kategorinya.
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category)
                  ->orWhereHas('parent', fn ($p) => $p->where('slug', $request->category));
            });
        }

        // Filter merek
        if ($request->brand) {
            $query->whereHas('brand', function ($q) use ($request) {
                $q->where('slug', $request->brand);
            });
        }

        // Search (nama, SKU, deskripsi)
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('sku', 'like', "%{$s}%")
                ->orWhere('description', 'like', "%{$s}%"));
        }

        // Hanya produk yang sedang flash sale (tautan "Lihat semua" di etalase).
        if ($request->boolean('flash')) {
            $query->whereIn('id', app(\App\Services\FlashSaleService::class)->items()->keys()->all());
        }
        // Harga & stok
        if ($request->filled('min_price')) $query->where('price', '>=', (int) $request->min_price);
        if ($request->filled('max_price')) $query->where('price', '<=', (int) $request->max_price);
        if ($request->boolean('in_stock')) $query->where('stock', '>', 0);

        // Sorting
        $sort = $request->sort ?? 'latest';
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        // Filter kategori: hanya yang berisi produk (termasuk sub-kategori); kategori yang sedang dipilih tetap tampil.
        $wc = ['products' => fn ($q) => $q->where('is_active', true)];
        $categories = Category::where('is_active', true)->whereNull('parent_id')
            ->withCount($wc)->with(['children' => fn ($q) => $q->where('is_active', true)->withCount($wc)])
            ->orderBy('name')->get()
            ->filter(fn ($c) => $c->products_count + $c->children->sum('products_count') > 0 || $c->slug === $request->category)
            ->values();
        $brands = Brand::where('is_active', true)->get();

        // Beranda toko (tanpa filter, halaman 1): hero kategori + terbaru + sorotan.
        $landing = !array_filter($request->except('page', 'sort')) && (int) $request->query('page', 1) <= 1;
        $categoryCards = app(\App\Services\StorefrontService::class)->categoryCards();
        $featured = collect();
        $latest = collect();
        $promos = collect();
        if ($landing) {
            // Foto promosi/penjualan: Admin > Banner > Tampil di "Katalog"
            $promos = Banner::active()->forPlacement('katalog')->orderBy('sort_order')->orderBy('id')->take(6)->get();
            $store = app(\App\Services\StorefrontService::class);
            $featured = $store->featured();
            $latest = $store->latest();
        }

        return view('customer.katalog.index', compact('products', 'categories', 'brands', 'landing', 'categoryCards', 'featured', 'latest', 'promos'));
    }

    public function brands()
    {
        $brands = Brand::where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')->get();

        return view('customer.katalog.brands', compact('brands'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'brand', 'images', 'variants'])
            ->firstOrFail();

        $seen = \App\Support\ProductCookie::ids('recent');
        $recent = \App\Support\ProductCookie::products(array_values(array_diff($seen, [$product->id])));
        \App\Support\ProductCookie::put('recent', array_values(array_unique(array_merge([$product->id], $seen))), 8);

        // Produk terkait (kategori sama)
        $relatedProducts = Product::where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        $reviews = $product->reviews()->with('user:id,name')->limit(20)->get();
        $reviewCount = $product->reviews()->count();
        $reviewAvg = $reviewCount ? round((float) $product->reviews()->avg('rating'), 1) : null;

        // Hanya pembeli dengan pesanan selesai yang belum pernah mengulas yang boleh menulis.
        $canReview = false;
        if (auth()->check()) {
            $bought = \App\Models\Order::where('user_id', auth()->id())->where('status', 'selesai')
                ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))->exists();
            $already = \App\Models\ProductReview::where('product_id', $product->id)->where('user_id', auth()->id())->exists();
            $canReview = $bought && !$already;
        }

        return view('customer.katalog.show', compact('product', 'relatedProducts', 'reviews', 'reviewCount', 'reviewAvg', 'canReview', 'recent'));
    }
}
