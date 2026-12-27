<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Product;
use Illuminate\Http\Request;

/** API baca saja untuk aplikasi mobile. */
class ApiController extends Controller
{
    public function home()
    {
        return response()->json([
            'banners' => Banner::active()->forPlacement('katalog')->orderBy('sort_order')->get()
                ->filter(fn ($b) => $b->image)->map(fn ($b) => url(media_url($b->image)))->values(),
        ]);
    }

    public function products(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $page = Product::where('is_active', true)->with(['brand', 'images', 'category'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->latest()->paginate(20);

        return response()->json([
            'data' => $page->getCollection()->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'brand' => $p->brand?->name,
                'category' => $p->category?->name,
                'price' => (float) $p->currentPrice(),
                'stock' => (int) $p->stock,
                'image' => ($img = $p->images->first()?->image) ? url(media_url($img)) : null,
                'description' => trim(html_entity_decode(strip_tags((string) $p->description))),
            ]),
            'next' => $page->hasMorePages() ? $page->currentPage() + 1 : null,
        ]);
    }
}
