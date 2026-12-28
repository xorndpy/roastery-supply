<?php

use App\Http\Controllers\Web\ArticleController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\MilestoneController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\FinanceClosingController;
use App\Http\Controllers\Admin\FlashSaleController;
use App\Http\Controllers\Admin\ServiceTicketController;
use App\Http\Controllers\Admin\TrackingController;
use App\Http\Controllers\Admin\WarrantyController;
use App\Http\Controllers\Web\ServiceController as CustomerServiceController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Web\OnlinePaymentController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// CONTROLLERS
// =========================================================================

// Public / Web
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\LegalController;
use App\Http\Controllers\Web\SitemapController;
use App\Http\Controllers\Web\KatalogController;
use App\Http\Controllers\Web\BotController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Web\OrderController as CustomerOrderController;
use App\Http\Controllers\Web\ProfileController as CustomerProfileController;
use App\Http\Controllers\Web\ReturnController as CustomerReturnController;

// Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ShipmentController;
use App\Http\Controllers\Admin\ReturnController as AdminReturnController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\SearchController as AdminSearchController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\ShippingMethodController;
use App\Http\Controllers\PaymentProofController;
use App\Http\Controllers\ReturnEvidenceController;
use App\Http\Controllers\Web\TestimonialController as CustomerTestimonialController;

/*
|--------------------------------------------------------------------------
| Web Routes - Roastery Supply E-Commerce
|--------------------------------------------------------------------------
|
| Struktur:
| 1. Rute Publik (Guest & Umum)
| 2. Dashboard Redirector
| 3. Rute Customer (Portal Pelanggan)
| 4. Rute Admin & Staff (Admin Panel)
| 5. Breeze Authentication & Profile
|
*/

// =========================================================================
// 1. RUTE PUBLIK
// =========================================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [KatalogController::class, 'index'])->name('products.index');
Route::get('/katalog/saran', [KatalogController::class, 'suggest'])->name('products.suggest');
Route::get('/merek', [KatalogController::class, 'brands'])->name('products.brands');
// Bandingkan produk (pilihan disimpan di sesi). Controller dan halaman sudah ada; rute ini yang menghubungkannya.
Route::get('/bandingkan', [\App\Http\Controllers\Web\CompareController::class, 'index'])->name('compare.index');
Route::post('/bandingkan/{slug}', [\App\Http\Controllers\Web\CompareController::class, 'toggle'])->middleware('throttle:60,1')->name('compare.toggle');
Route::delete('/bandingkan', [\App\Http\Controllers\Web\CompareController::class, 'clear'])->name('compare.clear');
Route::get('/wishlist', [\App\Http\Controllers\Web\WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/{slug}', [\App\Http\Controllers\Web\WishlistController::class, 'toggle'])->middleware('throttle:60,1')->name('wishlist.toggle');
Route::get('/produk/{slug}', [KatalogController::class, 'show'])->name('products.show');
Route::post('/produk/{slug}/penawaran', [\App\Http\Controllers\Web\QuoteController::class, 'store'])->middleware('throttle:5,10')->name('products.quote');
Route::post('/produk/{slug}/ulasan', [\App\Http\Controllers\Web\ReviewController::class, 'store'])->middleware(['auth', 'throttle:10,1'])->name('products.review');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/kebijakan-privasi', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/syarat-ketentuan', [LegalController::class, 'terms'])->name('legal.terms');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'store'])->middleware(['throttle:5,10', 'throttle:20,1440,kontak_harian'])->name('contact.send');
Route::post('/bot', [BotController::class, 'ask'])->middleware('throttle:15,1')->name('bot.ask');
Route::get('/cabang', [HomeController::class, 'branches'])->name('branches.index');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');


// =========================================================================
// 2. DASHBOARD REDIRECTOR
// =========================================================================
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user && $user->hasAnyRole(['super_admin', 'admin', 'staff', 'gudang', 'keuangan'])) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('customer.dashboard');
})->middleware(['auth'])->name('dashboard');


// Keranjang Belanja: guest boleh belanja (session). Login baru diminta saat checkout.
// Insight (blog)
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// Nama route tetap customer.cart.* agar view lama tidak berubah.
Route::prefix('customer/cart')->as('customer.cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/', [CartController::class, 'store'])->name('store');
    Route::patch('/{id}', [CartController::class, 'update'])->name('update');
    Route::delete('/{id}', [CartController::class, 'destroy'])->name('destroy');
});

// =========================================================================
// 3. RUTE CUSTOMER (Portal Pelanggan)
// Middleware: auth
// =========================================================================
Route::prefix('customer')
    ->as('customer.')
    ->middleware(['auth'])
    ->group(function () {

        // Dashboard Customer
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

        // Checkout
        // Checkout butuh email terverifikasi (middleware 'verified'): notifikasi pesanan harus sampai ke email aktif.
        Route::prefix('checkout')->as('checkout.')->middleware('verified')->group(function () {
            Route::get('/', [CheckoutController::class, 'index'])->name('index');
            Route::post('/', [CheckoutController::class, 'store'])->name('store');
            Route::get('/shipping', [CheckoutController::class, 'shippingOptions'])->middleware('throttle:60,1')->name('shipping');
            Route::post('/voucher', [CheckoutController::class, 'applyVoucher'])->middleware('throttle:10,1')->name('voucher');
            Route::delete('/voucher', [CheckoutController::class, 'removeVoucher'])->name('voucher.remove');
        });

        // Riwayat Order & Detail
        Route::prefix('orders')->as('orders.')->group(function () {
            Route::get('/', [CustomerOrderController::class, 'index'])->name('index');
            Route::get('/{orderNumber}', [CustomerOrderController::class, 'show'])->name('show');
            Route::post('/{orderNumber}/reorder', [CustomerOrderController::class, 'reorder'])->middleware('throttle:20,1')->name('reorder');
            Route::post('/{orderNumber}/pay', [CustomerOrderController::class, 'pay'])->name('pay');
            Route::post('/{orderNumber}/pay-online', [OnlinePaymentController::class, 'start'])->middleware('throttle:20,1')->name('pay-online');
            Route::get('/{orderNumber}/payment-status', [OnlinePaymentController::class, 'status'])->middleware('throttle:90,1')->name('payment-status');
            Route::post('/{orderNumber}/cancel', [CustomerOrderController::class, 'cancel'])->name('cancel');
            Route::post('/{orderNumber}/received', [CustomerOrderController::class, 'received'])->name('received');
            Route::get('/{orderNumber}/invoice', [CustomerOrderController::class, 'invoice'])->name('invoice');
            Route::get('/{orderNumber}/proof', [PaymentProofController::class, 'customer'])->name('proof');
            Route::post('/{orderNumber}/testimonial', [CustomerTestimonialController::class, 'store'])->name('testimonial');
        });

        // Garansi & servis
        Route::prefix('service')->as('service.')->group(function () {
            Route::get('/', [CustomerServiceController::class, 'index'])->name('index');
            Route::get('/baru', [CustomerServiceController::class, 'create'])->name('create');
            Route::post('/', [CustomerServiceController::class, 'store'])->middleware('throttle:10,1')->name('store');
            Route::get('/{number}', [CustomerServiceController::class, 'show'])->name('show');
            Route::post('/{number}/cancel', [CustomerServiceController::class, 'cancel'])->name('cancel');
            Route::post('/{number}/respond', [CustomerServiceController::class, 'respond'])->name('respond');
            Route::get('/{number}/photo/{n}', [CustomerServiceController::class, 'photo'])->whereNumber('n')->name('photo');
        });

        // Pengajuan Retur
        Route::prefix('returns')->as('returns.')->group(function () {
            Route::get('/', [CustomerReturnController::class, 'index'])->name('index');
            Route::get('/create/{orderNumber?}', [CustomerReturnController::class, 'create'])->name('create');
            Route::post('/', [CustomerReturnController::class, 'store'])->name('store');
            Route::get('/{id}/evidence/{n}', [ReturnEvidenceController::class, 'customer'])->whereNumber(['id', 'n'])->name('evidence');
            Route::get('/{id}', [CustomerReturnController::class, 'show'])->name('show');
        });

        // Profil Pelanggan
        Route::prefix('profile')->as('profile.')->group(function () {
            Route::get('/', [CustomerProfileController::class, 'edit'])->name('edit');
            Route::patch('/', [CustomerProfileController::class, 'update'])->name('update');
        });

        // Buku alamat
        Route::prefix('alamat')->as('addresses.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Web\AddressController::class, 'index'])->name('index');
            Route::get('/baru', [\App\Http\Controllers\Web\AddressController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Web\AddressController::class, 'store'])->name('store');
            Route::get('/{address}/ubah', [\App\Http\Controllers\Web\AddressController::class, 'edit'])->name('edit');
            Route::put('/{address}', [\App\Http\Controllers\Web\AddressController::class, 'update'])->name('update');
            Route::post('/{address}/utama', [\App\Http\Controllers\Web\AddressController::class, 'makeDefault'])->name('default');
            Route::delete('/{address}', [\App\Http\Controllers\Web\AddressController::class, 'destroy'])->name('destroy');
        });
    });


// =========================================================================
// 4. RUTE ADMIN & STAFF (Admin Panel)
// Pintu masuk: role staff/admin/super_admin. Setiap fitur dijaga permission
// (can:<permission>) sehingga matriks Role & Hak Akses (menu Role) benar-benar berlaku.
// Super Admin lolos semua lewat Gate::before di AppServiceProvider.
// =========================================================================
Route::prefix('admin')
    ->as('admin.')
    ->middleware(['auth', 'role:staff|admin|super_admin|gudang|keuangan'])
    ->group(function () {

        // Resource dengan izin terpisah per aksi. create harus terdaftar sebelum {param}.
        $crud = function (string $name, string $controller, string $perm, array $except = []) {
            $reg = fn (string $ability, array $only) => Route::middleware("can:{$ability}_{$perm}")
                ->group(fn () => Route::resource($name, $controller)->only(array_diff($only, $except)));

            $reg('create', ['create', 'store']);
            $reg('edit', ['edit', 'update']);
            $reg('delete', ['destroy']);
            $reg('view', ['index', 'show']);
        };

        // Dashboard
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.alt');
        Route::get('/dashboard/calendar', [AdminDashboardController::class, 'calendar'])->name('dashboard.calendar')->middleware('can:view_orders');
        Route::post('/dashboard/target', [AdminDashboardController::class, 'setTarget'])->name('dashboard.target')->middleware('can:view_finance');

        Route::get('/search', AdminSearchController::class)->name('search');

        // Katalog
        $crud('products', ProductController::class, 'products');
        Route::patch('products/{product}/toggle-active', [ProductController::class, 'toggleActive'])->name('products.toggle-active')->middleware('can:edit_products');
        Route::patch('products/{product}/toggle-featured', [ProductController::class, 'toggleFeatured'])->name('products.toggle-featured')->middleware('can:edit_products');

        $crud('categories', CategoryController::class, 'categories');
        Route::patch('categories/{category}/toggle-active', [CategoryController::class, 'toggleActive'])->name('categories.toggle-active')->middleware('can:edit_categories');

        $crud('brands', BrandController::class, 'brands');
        Route::patch('brands/{brand}/toggle-active', [BrandController::class, 'toggleActive'])->name('brands.toggle-active')->middleware('can:edit_brands');

        // Stok
        Route::prefix('stock')->as('stock.')->group(function () {
            Route::get('/', [StockController::class, 'index'])->name('index')->middleware('can:view_stock');
            Route::get('/history', [StockController::class, 'history'])->name('history')->middleware('can:view_stock');
            Route::post('/adjust', [StockController::class, 'adjust'])->name('adjust')->middleware('can:manage_stock');
        });

        // Pembelian & Supplier
        Route::prefix('pembelian')->as('purchases.')->group(function () {
            $c = \App\Http\Controllers\Admin\PurchaseController::class;
            Route::get('/', [$c, 'index'])->name('index')->middleware('can:view_stock');
            Route::get('/baru', [$c, 'create'])->name('create')->middleware('can:manage_stock');
            Route::post('/', [$c, 'store'])->name('store')->middleware('can:manage_stock');
            Route::get('/{purchase}', [$c, 'show'])->name('show')->middleware('can:view_stock');
            Route::get('/{purchase}/ubah', [$c, 'edit'])->name('edit')->middleware('can:manage_stock');
            Route::put('/{purchase}', [$c, 'update'])->name('update')->middleware('can:manage_stock');
            Route::post('/{purchase}/pesan', [$c, 'order'])->name('order')->middleware('can:manage_stock');
            Route::post('/{purchase}/terima', [$c, 'receive'])->name('receive')->middleware('can:manage_stock');
            Route::post('/{purchase}/batal', [$c, 'cancel'])->name('cancel')->middleware('can:manage_stock');
        });
        Route::prefix('supplier')->as('suppliers.')->group(function () {
            $c = \App\Http\Controllers\Admin\SupplierController::class;
            Route::get('/', [$c, 'index'])->name('index')->middleware('can:view_stock');
            Route::get('/baru', [$c, 'create'])->name('create')->middleware('can:manage_stock');
            Route::post('/', [$c, 'store'])->name('store')->middleware('can:manage_stock');
            Route::get('/{supplier}/ubah', [$c, 'edit'])->name('edit')->middleware('can:manage_stock');
            Route::put('/{supplier}', [$c, 'update'])->name('update')->middleware('can:manage_stock');
            Route::delete('/{supplier}', [$c, 'destroy'])->name('destroy')->middleware('can:manage_stock');
        });

        // Penjualan - Orders
        Route::prefix('orders')->as('orders.')->group(function () {
            Route::get('/', [AdminOrderController::class, 'index'])->name('index')->middleware('can:view_orders');
            Route::get('/export', [AdminOrderController::class, 'export'])->name('export')->middleware(['can:view_orders', 'can:export_reports']);
            Route::post('/bulk', [AdminOrderController::class, 'bulk'])->name('bulk')->middleware('can:view_orders');
            Route::post('/bulk-surat-jalan', [AdminOrderController::class, 'bulkDeliveryNotes'])->name('bulk-delivery-notes')->middleware('can:view_orders');
            Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show')->middleware('can:view_orders');
            Route::post('/{order}/confirm-payment', [AdminOrderController::class, 'confirmPayment'])->name('confirm-payment')->middleware('can:verify_payments');
            Route::post('/{order}/track', [TrackingController::class, 'sync'])->name('track')->middleware('can:ship_orders');
            Route::post('/{order}/process', [AdminOrderController::class, 'process'])->name('process')->middleware('can:process_orders');
            Route::post('/{order}/prepare-shipment', [AdminOrderController::class, 'prepareShipment'])->name('prepare-shipment')->middleware('can:manage_shipments');
            Route::post('/{order}/ship', [AdminOrderController::class, 'ship'])->name('ship')->middleware('can:ship_orders');
            Route::post('/{order}/complete', [AdminOrderController::class, 'complete'])->name('complete')->middleware('can:complete_orders');
            Route::post('/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('cancel')->middleware('can:cancel_orders');
            Route::get('/{order}/invoice', [AdminOrderController::class, 'invoice'])->name('invoice')->middleware('can:download_invoices');
            Route::get('/{order}/surat-jalan', [AdminOrderController::class, 'deliveryNote'])->name('delivery-note')->middleware('can:view_orders');
        });

        // Penjualan - Payments
        Route::prefix('payments')->as('payments.')->group(function () {
            Route::get('/', [PaymentController::class, 'index'])->name('index')->middleware('can:verify_payments');
            Route::get('/{payment}/proof', [PaymentProofController::class, 'admin'])->name('proof')->middleware('can:verify_payments');
            Route::get('/{payment}', [PaymentController::class, 'show'])->name('show')->middleware('can:verify_payments');
            Route::post('/{payment}/verify', [PaymentController::class, 'verify'])->name('verify')->middleware('can:verify_payments');
            Route::post('/{payment}/reject', [PaymentController::class, 'reject'])->name('reject')->middleware('can:reject_payments');
            Route::post('/{payment}/sync', [PaymentController::class, 'sync'])->name('sync')->middleware('can:verify_payments');
            Route::post('/{payment}/approve', [PaymentController::class, 'approve'])->name('approve')->middleware('can:verify_payments');
            Route::post('/{payment}/resolve', [PaymentController::class, 'resolve'])->name('resolve')->middleware('can:verify_payments');
        });

        // Penjualan - Shipments
        Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index')->middleware('can:manage_shipments');
        Route::get('/shipments/input-cepat', [ShipmentController::class, 'quick'])->name('shipments.quick')->middleware('can:manage_shipments');
        Route::post('/shipments/input-cepat/{order}', [ShipmentController::class, 'quickSave'])->name('shipments.quick-save')->middleware('can:manage_shipments');
        Route::patch('/shipments/{shipment}', [ShipmentController::class, 'update'])->name('shipments.update')->middleware('can:manage_shipments');

        // Tarif pengiriman per wilayah
        Route::prefix('shipping-methods')->as('shipping.')->group(function () {
            Route::get('/', [ShippingMethodController::class, 'index'])->name('index')->middleware('can:view_shipping_rates');
            Route::get('/create', [ShippingMethodController::class, 'create'])->name('create')->middleware('can:manage_shipping_rates');
            Route::post('/', [ShippingMethodController::class, 'store'])->name('store')->middleware('can:manage_shipping_rates');
            Route::get('/{shippingMethod}/edit', [ShippingMethodController::class, 'edit'])->name('edit')->middleware('can:view_shipping_rates');
            Route::put('/{shippingMethod}', [ShippingMethodController::class, 'update'])->name('update')->middleware('can:manage_shipping_rates');
            Route::delete('/{shippingMethod}', [ShippingMethodController::class, 'destroy'])->name('destroy')->middleware('can:manage_shipping_rates');
            Route::post('/{shippingMethod}/rates', [ShippingMethodController::class, 'storeRate'])->name('rates.store')->middleware('can:manage_shipping_rates');
            Route::post('/{shippingMethod}/rates/bulk', [ShippingMethodController::class, 'bulkRates'])->name('rates.bulk')->middleware('can:manage_shipping_rates');
            Route::delete('/{shippingMethod}/rates/{rate}', [ShippingMethodController::class, 'destroyRate'])->name('rates.destroy')->middleware('can:manage_shipping_rates');
        });

        // Penjualan - Returns
        Route::prefix('returns')->as('returns.')->group(function () {
            Route::get('/', [AdminReturnController::class, 'index'])->name('index')->middleware('can:view_returns');
            Route::get('/{returnOrder}/evidence/{n}', [ReturnEvidenceController::class, 'admin'])->whereNumber('n')->name('evidence')->middleware('can:view_returns');
            Route::get('/{returnOrder}', [AdminReturnController::class, 'show'])->name('show')->middleware('can:view_returns');
            Route::post('/{returnOrder}/approve', [AdminReturnController::class, 'approve'])->name('approve')->middleware('can:approve_returns');
            Route::post('/{returnOrder}/reject', [AdminReturnController::class, 'reject'])->name('reject')->middleware('can:reject_returns');
            Route::post('/{returnOrder}/refunded', [AdminReturnController::class, 'refunded'])->name('refunded')->middleware('can:approve_returns');
        });

        // Pelanggan
        Route::prefix('customers')->as('customers.')->group(function () {
            Route::get('/', [CustomerController::class, 'index'])->name('index')->middleware('can:view_customers');
            Route::get('/export', [CustomerController::class, 'export'])->name('export')->middleware('can:export_customers');
            Route::get('/{customer}', [CustomerController::class, 'show'])->name('show')->middleware('can:view_customers');
        });

        // Keuangan (laba rugi, HPP, biaya operasional)
        Route::prefix('keuangan')->as('finance.')->group(function () {
            Route::get('/laba-rugi', [FinanceController::class, 'profit'])->name('profit')->middleware('can:view_profit');
            Route::get('/laba-rugi/export', [FinanceController::class, 'profitExport'])->name('profit.export')->middleware(['can:view_profit', 'can:export_reports']);
            Route::get('/laba-rugi/pdf', [FinanceController::class, 'profitPdf'])->name('profit.pdf')->middleware(['can:view_profit', 'can:export_reports']);
            Route::get('/laba-rugi/xlsx', [FinanceController::class, 'profitXlsx'])->name('profit.xlsx')->middleware(['can:view_profit', 'can:export_reports']);
            Route::get('/hpp', [FinanceController::class, 'costs'])->name('costs')->middleware('can:view_costs');
            Route::put('/hpp', [FinanceController::class, 'updateCosts'])->name('costs.update')->middleware('can:manage_costs');
            Route::get('/tutup-buku', [FinanceClosingController::class, 'index'])->name('closings')->middleware('can:view_profit');
            Route::post('/tutup-buku', [FinanceClosingController::class, 'store'])->name('closings.store')->middleware('can:close_finance');
            Route::delete('/tutup-buku/{closing}', [FinanceClosingController::class, 'reopen'])->name('closings.reopen')->middleware('can:close_finance');
        });
        Route::get('expenses/{expense}/attachment', [ExpenseController::class, 'attachment'])->name('expenses.attachment')->middleware('can:view_expenses');
        Route::post('expenses/copy-recurring', [ExpenseController::class, 'copyRecurring'])->name('expenses.copy-recurring')->middleware('can:create_expenses');
        $crud('expenses', ExpenseController::class, 'expenses', ['show']);

        // Purna jual: tiket servis & garansi
        Route::prefix('service')->as('service.')->group(function () {
            Route::get('/', [ServiceTicketController::class, 'index'])->name('index')->middleware('can:view_service');
            Route::get('/{ticket}', [ServiceTicketController::class, 'show'])->whereNumber('ticket')->name('show')->middleware('can:view_service');
            Route::put('/{ticket}', [ServiceTicketController::class, 'update'])->whereNumber('ticket')->name('update')->middleware('can:manage_service');
            Route::post('/{ticket}/pay', [ServiceTicketController::class, 'pay'])->whereNumber('ticket')->name('pay')->middleware('can:manage_service');
            Route::get('/{ticket}/photo/{n}', [ServiceTicketController::class, 'photo'])->whereNumber(['ticket', 'n'])->name('photo')->middleware('can:view_service');
        });
        Route::prefix('warranties')->as('warranties.')->group(function () {
            Route::get('/', [WarrantyController::class, 'index'])->name('index')->middleware('can:view_warranties');
            Route::put('/{warranty}', [WarrantyController::class, 'update'])->whereNumber('warranty')->name('update')->middleware('can:manage_warranties');
            Route::post('/{warranty}/void', [WarrantyController::class, 'void'])->whereNumber('warranty')->name('void')->middleware('can:manage_warranties');
        });

        // Pemasaran
        $crud('vouchers', VoucherController::class, 'vouchers', ['show']);
        $crud('flash-sales', FlashSaleController::class, 'flash_sales', ['show']);
        $crud('banners', BannerController::class, 'banners', ['show']);
        Route::post('banners/reorder', [BannerController::class, 'reorder'])->name('banners.reorder')->middleware('can:edit_banners');
        Route::prefix('testimonials')->as('testimonials.')->group(function () {
            Route::get('/', [TestimonialController::class, 'index'])->name('index')->middleware('can:view_testimonials');
            Route::get('/create', [TestimonialController::class, 'create'])->name('create')->middleware('can:approve_testimonials');
            Route::post('/', [TestimonialController::class, 'store'])->name('store')->middleware('can:approve_testimonials');
            Route::get('/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('edit')->middleware('can:approve_testimonials');
            Route::put('/{testimonial}', [TestimonialController::class, 'update'])->name('update')->middleware('can:approve_testimonials');
            Route::patch('/{testimonial}/toggle-approval', [TestimonialController::class, 'toggleApproval'])->name('toggle-approval')->middleware('can:approve_testimonials');
            Route::patch('/{testimonial}/toggle-featured', [TestimonialController::class, 'toggleFeatured'])->name('toggle-featured')->middleware('can:approve_testimonials');
            Route::delete('/{testimonial}', [TestimonialController::class, 'destroy'])->name('destroy')->middleware('can:delete_testimonials');
        });

        // Konten (CMS)
        Route::post('articles/upload-image', [AdminArticleController::class, 'uploadImage'])->name('articles.upload-image')->middleware('can:edit_articles');
        Route::patch('articles/{article}/toggle-publish', [AdminArticleController::class, 'togglePublish'])->name('articles.toggle-publish')->middleware('can:edit_articles');
        $crud('articles', AdminArticleController::class, 'articles', ['show']);
        $crud('milestones', MilestoneController::class, 'milestones', ['show']);
        $crud('faqs', FaqController::class, 'faqs', ['show']);
        $crud('partners', PartnerController::class, 'partners', ['show']);
        $crud('branches', BranchController::class, 'branches', ['show']);
        // Hero beranda (slideshow foto) - memakai izin Pengaturan
        Route::prefix('hero')->as('hero.')->group(function () {
            Route::get('/', [HeroSlideController::class, 'index'])->name('index')->middleware('can:view_settings');
            Route::post('/', [HeroSlideController::class, 'store'])->name('store')->middleware('can:edit_settings');
            Route::post('/reorder', [HeroSlideController::class, 'reorder'])->name('reorder')->middleware('can:edit_settings');
            Route::patch('/{slide}/toggle', [HeroSlideController::class, 'toggle'])->name('toggle')->middleware('can:edit_settings');
            Route::delete('/{slide}', [HeroSlideController::class, 'destroy'])->name('destroy')->middleware('can:edit_settings');
        });

        Route::prefix('footer-logos')->as('footer-logos.')->controller(\App\Http\Controllers\Admin\FooterLogoController::class)->group(function () {
            Route::get('/', 'index')->name('index')->middleware('can:view_settings');
            Route::post('/{group}', 'store')->name('store')->middleware('can:edit_settings');
            Route::delete('/{group}', 'destroy')->name('destroy')->middleware('can:edit_settings');
        });

        Route::prefix('settings')->as('settings.')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('index')->middleware('can:view_settings');
            Route::put('/', [SettingController::class, 'update'])->name('update')->middleware('can:edit_settings');
        });
        Route::prefix('messages')->as('messages.')->group(function () {
            Route::get('/', [ContactMessageController::class, 'index'])->name('index')->middleware('can:view_contact_messages');
            Route::get('/{message}', [ContactMessageController::class, 'show'])->name('show')->middleware('can:view_contact_messages');
            Route::patch('/{message}/read', [ContactMessageController::class, 'markAsRead'])->name('mark-as-read')->middleware('can:reply_contact_messages');
            Route::patch('/{message}/replied', [ContactMessageController::class, 'markReplied'])->name('mark-replied')->middleware('can:reply_contact_messages');
            Route::delete('/{message}', [ContactMessageController::class, 'destroy'])->name('destroy')->middleware('can:delete_contact_messages');
        });

        // Laporan
        Route::prefix('reports')->as('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index')->middleware('can:view_reports');
            Route::get('/sales', [ReportController::class, 'sales'])->name('sales')->middleware('can:view_reports');
            Route::get('/export-excel', [ReportController::class, 'exportExcel'])->name('export-excel')->middleware('can:export_reports');
            Route::get('/export-pdf', [ReportController::class, 'exportPdf'])->name('export-pdf')->middleware('can:export_reports');
        });

        // Administrasi (PRD 6.7): user, role, log
        $crud('users', UserController::class, 'users');
        Route::prefix('roles')->as('roles.')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index')->middleware('can:view_roles');
            Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit')->middleware('can:manage_roles');
            Route::put('/{role}', [RoleController::class, 'update'])->name('update')->middleware('can:manage_roles');
        });
        Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index')->middleware('can:view_activity_logs');
    });


// =========================================================================
// 5. BREEZE AUTHENTICATION & PROFILE
// =========================================================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Webhook Midtrans (POST /webhooks/midtrans) didaftarkan di bootstrap/app.php, di luar grup 'web',
// supaya tidak kena CSRF/sesi. Jangan didaftarkan lagi di sini (nama route ganda + kena CSRF).

// API aplikasi mobile (Flutter)
Route::prefix('api/v1')->controller(\App\Http\Controllers\Web\ApiController::class)
    ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)->group(function () {
        Route::post('/login', 'login')->middleware('throttle:5,1');
        Route::post('/register', 'register')->middleware('throttle:3,1');
        Route::get('/home', 'home')->middleware('throttle:60,1');
        Route::get('/products', 'products')->middleware('throttle:60,1');
        Route::get('/orders', 'orders')->middleware('throttle:30,1');
        Route::post('/checkout', 'checkoutLink')->middleware('throttle:60,1');
    });
Route::get('/app-checkout', [\App\Http\Controllers\Web\ApiController::class, 'checkout'])->name('app.checkout')->middleware('throttle:60,1');
