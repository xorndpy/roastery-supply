<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function __construct(private OrderService $orders)
    {
    }

    /**
     * List semua pesanan customer.
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['items', 'payment'])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    /**
     * Detail pesanan.
     */
    /** Beli lagi: masukkan kembali item pesanan ke keranjang dengan harga & stok terkini. */
    public function reorder($orderNumber)
    {
        $order = $this->findOwn($orderNumber, ['items.product.images', 'items.product.variants']);
        $cart = session()->get('cart', []);
        $added = 0;

        foreach ($order->items as $item) {
            $product = $item->product;
            if (!$product || !$product->is_active || $product->stock < 1) {
                continue;
            }
            $variant = $product->variants->firstWhere('id', $item->variant_id) ?? $product->variants->first();
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $variant ? "{$product->name} ({$variant->type}: {$variant->name})" : $product->name,
                'slug' => $product->slug,
                'sku' => $product->sku,
                'weight' => (int) $product->weight,
                'price' => $product->currentPrice(),
                'variant_id' => $variant?->id,
                'quantity' => min($product->stock, max($cart[$product->id]['quantity'] ?? 0, $item->quantity)),
                'image' => $product->images->first()->image ?? null,
                'stock' => $product->stock,
            ];
            $added++;
        }
        session()->put('cart', $cart);

        return redirect()->route('customer.cart.index')
            ->with($added ? 'success' : 'error', $added ? 'Produk dimasukkan ke keranjang. Cek jumlah dan harga terbaru.' : 'Produk pada pesanan ini sedang tidak tersedia.');
    }

    public function show($orderNumber)
    {
        $order = $this->findOwn($orderNumber, ['items.product', 'payment', 'shipment', 'return', 'testimonial']);

        $returnEligible = $order->status === 'selesai' && !$order->return
            && app(\App\Services\ReturnService::class)->ineligibleReason($order) === null;

        return view('customer.orders.show', compact('order', 'returnEligible'));
    }

    /**
     * Upload bukti pembayaran. Jumlah selalu = total order (tidak dipercaya dari form).
     * Upload ulang diizinkan jika bukti sebelumnya ditolak, atau masih menunggu (diganti).
     */
    public function pay(Request $request, $orderNumber)
    {
        $order = $this->findOwn($orderNumber);

        if ($order->status !== 'menunggu_bayar') {
            return back()->with('error', 'Pesanan ini sudah tidak menunggu pembayaran.');
        }

        // Midtrans aktif: transfer manual baru ditutup (bukti lama yang masih diproses tetap boleh diganti).
        if (app(\App\Services\Payments\MidtransService::class)->configured() && !$order->payments()->whereNull('provider')->exists()) {
            return back()->with('error', 'Silakan bayar lewat tombol Bayar Sekarang.');
        }

        $validated = $request->validate([
            'method' => 'required|string|max:50',
            'proof_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'note' => 'nullable|string|max:500',
        ]);

        // Disk 'local' = privat (storage/app/private); dibuka lewat PaymentProofController.
        $path = $request->file('proof_image')->store('payments', 'local');

        try {
            DB::transaction(function () use ($order, $validated, $path) {
                $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

                if ($order->status !== 'menunggu_bayar') {
                    throw new DomainException('Pesanan ini sudah tidak menunggu pembayaran.');
                }

                if ($order->payments()->where('status', 'review')->whereNull('reviewed_at')->exists()) {
                    throw new DomainException('Pembayaran online Anda sedang kami tinjau. Tidak perlu mengunggah bukti lagi.');
                }

                $pending = $order->payments()->where('status', 'pending')->lockForUpdate()->first();

                $attributes = [
                    'method' => $validated['method'],
                    'amount' => $order->total,
                    'proof_image' => $path,
                    'status' => 'pending',
                    'note' => $validated['note'] ?? null,
                ];

                if ($pending) {
                    $old = $pending->proof_image;
                    $pending->update($attributes);
                    if ($old) {
                        $this->deleteProof($old);
                    }
                } else {
                    // Bukti yang ditolak tetap tersimpan sebagai riwayat.
                    $order->payments()->create($attributes);
                }
            });
        } catch (DomainException $e) {
            $this->deleteProof($path);

            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }

    /**
     * Customer membatalkan pesanan sendiri (hanya sebelum bayar diverifikasi).
     */
    public function cancel($orderNumber)
    {
        $order = $this->findOwn($orderNumber);

        try {
            $this->orders->cancel($order, 'Dibatalkan oleh customer.', auth()->id(), ['menunggu_bayar']);
        } catch (DomainException) {
            return back()->with('error', 'Pesanan yang sudah dibayar tidak bisa dibatalkan sendiri. Ajukan pembatalan ke admin lewat WhatsApp di halaman pesanan.');
        }

        return back()->with('success', 'Pesanan dibatalkan.');
    }

    /**
     * Customer konfirmasi barang diterima -> selesai.
     */
    public function received($orderNumber)
    {
        $order = $this->findOwn($orderNumber);

        try {
            $this->orders->complete($order);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Terima kasih! Pesanan ditandai selesai.');
    }

    public function invoice($orderNumber)
    {
        $order = $this->findOwn($orderNumber, ['customer', 'items', 'payment']);

        $pdf = Pdf::loadView('pdf.invoice', compact('order'))->setPaper('a4');
        $name = 'invoice-' . $order->order_number . '.pdf';

        // ?lihat=1 -> buka di tab baru; default -> langsung terunduh.
        return request()->boolean('lihat') ? $pdf->stream($name) : $pdf->download($name);
    }

    private function deleteProof(string $path): void
    {
        Storage::disk('local')->delete($path);
        Storage::disk('public')->delete($path); // sisa file lama sebelum migrasi privat
    }

    private function findOwn(string $orderNumber, array $with = []): Order
    {
        return Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->with($with)
            ->firstOrFail();
    }
}
