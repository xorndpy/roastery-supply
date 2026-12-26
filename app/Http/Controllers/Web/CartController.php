<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $carts)
    {
    }

    /**
     * Tampilkan halaman cart. Harga & stok disegarkan dari database.
     */
    public function index()
    {
        ['cart' => $cart, 'total' => $total, 'notices' => $notices] = $this->carts->refresh();

        if ($notices) {
            session()->flash('warning', implode(' ', $notices));
        }

        return view('customer.cart.index', compact('cart', 'total'));
    }

    /**
     * Tambah produk ke cart (guest boleh; login diminta saat checkout).
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:999',
            'variant_id' => 'nullable|integer',
        ]);

        $product = Product::with(['images', 'variants'])
            ->where('is_active', true)
            ->find($request->product_id);

        if (!$product) {
            return back()->with('error', 'Produk tidak tersedia.');
        }

        // Varian: wajib milik produk ini. Bila produk punya varian tapi tidak dipilih (mis. tombol cepat
        // di katalog), pakai varian pertama. Keranjang menyimpan satu varian per produk.
        $variant = null;
        if ($request->filled('variant_id')) {
            $variant = $product->variants->firstWhere('id', (int) $request->variant_id);
            if (!$variant) {
                return back()->with('error', 'Varian tidak valid.');
            }
        } elseif ($product->variants->isNotEmpty()) {
            $variant = $product->variants->first();
        }

        $cart = session()->get('cart', []);
        $newQty = ($cart[$product->id]['quantity'] ?? 0) + (int) $request->quantity;

        if ($newQty > $product->stock) {
            return back()->with('error', "Stok tidak mencukupi (tersisa {$product->stock}).");
        }

        $cart[$product->id] = [
            'id' => $product->id,
            'name' => $variant ? "{$product->name} ({$variant->type}: {$variant->name})" : $product->name,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'weight' => (int) $product->weight,
            'price' => $product->currentPrice(),
            'variant_id' => $variant?->id,
            'quantity' => $newQty,
            'image' => $product->images->first()->image ?? null,
            'stock' => $product->stock,
        ];

        session()->put('cart', $cart);

        if ($request->boolean('buy_now')) {
            return redirect()->route('customer.cart.index');
        }

        // Tetap di halaman asal (detail produk / katalog) supaya pembeli bisa lanjut belanja; toast menawarkan "Lihat keranjang".
        return redirect()->to(url()->previous(route('products.index')))
            ->with('cart_added', ['name' => $cart[$product->id]['name'], 'qty' => $newQty]);
    }

    /**
     * Update quantity produk di cart.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:999',
        ], [
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.integer'  => 'Jumlah harus berupa angka.',
            'quantity.min'      => 'Jumlah minimal 1.',
            'quantity.max'      => 'Jumlah maksimal 999.',
        ]);

        $json = $request->expectsJson();
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return $json ? response()->json(['message' => 'Produk tidak ada di keranjang.'], 404) : back()->with('error', 'Produk tidak ada di keranjang.');
        }

        $product = Product::where('is_active', true)->find($id);

        if (!$product) {
            unset($cart[$id]);
            session()->put('cart', $cart);

            return $json ? response()->json(['message' => 'Produk sudah tidak tersedia dan dihapus dari keranjang.'], 404) : back()->with('error', 'Produk sudah tidak tersedia dan dihapus dari keranjang.');
        }

        $requested = (int) $request->quantity;

        if ($requested > $product->stock) {
            // Gaya marketplace: dari layar keranjang, jumlah otomatis disesuaikan ke stok yang ada (bukan ditolak).
            if ($json && $product->stock >= 1) {
                $message = "Stok tersedia hanya {$product->stock}. Jumlah disesuaikan.";
                $requested = (int) $product->stock;
            } else {
                $message = "Stok tidak mencukupi (tersisa {$product->stock}).";

                return $json ? response()->json(['message' => $message], 422) : back()->with('error', $message);
            }
        }

        $cart[$id]['quantity'] = $requested;
        $cart[$id]['stock'] = (int) $product->stock;
        session()->put('cart', $cart);

        if (!$json) {
            return back()->with('success', 'Keranjang diperbarui.');
        }

        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $total = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);

        return response()->json([
            'quantity'            => $requested,
            'max'                 => (int) $product->stock,
            'message'             => $message ?? null,
            'line_subtotal_label' => $rp($cart[$id]['price'] * $requested),
            'total_label'         => $rp($total),
            'total'               => (int) $total,
        ]);
    }

    /**
     * Hapus produk dari cart.
     */
    public function destroy($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
