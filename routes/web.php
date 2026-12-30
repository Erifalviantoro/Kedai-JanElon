
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\LoyaltyPointController;
use App\Http\Controllers\LoyaltyVoucherController;

use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductManagementController;
use App\Http\Controllers\Admin\CategoryManagementController;
use App\Http\Controllers\Admin\CustomerManagementController;
use App\Http\Controllers\Admin\SalesReportController;
use App\Http\Controllers\Admin\TestimonialManagementController;
use App\Http\Controllers\Admin\ComplaintManagementController;
use App\Http\Controllers\Admin\PromotionManagementController;
use App\Http\Controllers\Admin\LoyaltyPointManagementController;
use App\Http\Controllers\Admin\KasbonManagementController;
use App\Http\Controllers\Admin\StockReportController;


/*
|--------------------------------------------------------------------------
| WEBSITE PUBLIK
|--------------------------------------------------------------------------
| Pengunjung dan pelanggan boleh melihat beranda dan produk.
| Pengelola akan diarahkan ke dashboard pengelola.
*/

Route::middleware('bukan-pengelola')->group(function () {

    // BERANDA
    Route::get('/', [HomeController::class, 'index'])
        ->name('home');

    // PRODUK
    Route::get('/produk', [ProductController::class, 'index'])
        ->name('products.index');

    Route::get('/produk/{id}', [ProductController::class, 'show'])
        ->name('products.show');

    Route::get('/kategori/{id}', [ProductController::class, 'category'])
        ->name('products.category');

});


/*
|--------------------------------------------------------------------------
| DASHBOARD SETELAH LOGIN
|--------------------------------------------------------------------------
| Pengelola masuk ke dashboard pengelola.
| Pelanggan masuk ke beranda website.
*/

Route::get('/dashboard', function () {

    if (auth()->user()->role === 'pengelola') {
        return redirect()->route('admin.dashboard');
    }

    if (auth()->user()->role === 'pelanggan') {
        return redirect()->route('home');
    }

    abort(403, 'Role akun tidak dikenali.');

})->middleware('auth')->name('dashboard');


/*
|--------------------------------------------------------------------------
| FITUR KHUSUS PELANGGAN
|--------------------------------------------------------------------------
| Semua fitur berikut wajib login sebagai pelanggan.
*/

Route::middleware(['auth', 'pelanggan'])->group(function () {

    // ==========================================
    // KERANJANG
    // ==========================================

    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/keranjang/tambah/{id}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::patch('/keranjang/update/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/keranjang/hapus/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');


    // ==========================================
    // CHECKOUT
    // ==========================================

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/checkout/berhasil/{id}', [CheckoutController::class, 'success'])
        ->name('checkout.success');


    // ==========================================
    // PROFILE PELANGGAN
    // ==========================================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // ==========================================
    // RIWAYAT PESANAN
    // ==========================================

    Route::get('/riwayat-pesanan', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/riwayat-pesanan/{id}', [OrderController::class, 'show'])
        ->name('orders.show');


    // ==========================================
    // TESTIMONI
    // ==========================================

    Route::get('/testimoni/tambah', [TestimonialController::class, 'create'])
        ->name('testimonials.create');

    Route::post('/testimoni', [TestimonialController::class, 'store'])
        ->name('testimonials.store');


    // ==========================================
    // PENGADUAN
    // ==========================================

    Route::get('/pengaduan', [ComplaintController::class, 'index'])
        ->name('complaints.index');

    Route::get('/pengaduan/tambah', [ComplaintController::class, 'create'])
        ->name('complaints.create');

    Route::post('/pengaduan', [ComplaintController::class, 'store'])
        ->name('complaints.store');

    Route::get('/pengaduan/{id}', [ComplaintController::class, 'show'])
        ->name('complaints.show');


    // ==========================================
    // POIN LOYALITAS
    // ==========================================

    Route::get('/poin-saya', [LoyaltyPointController::class, 'index'])
        ->name('loyalty-points.index');
    
    Route::get('/voucher-saya', [LoyaltyVoucherController::class, 'index'])
    ->name('loyalty-vouchers.index');

    Route::post('/voucher-saya/tukar', [LoyaltyVoucherController::class, 'redeem'])
    ->name('loyalty-vouchers.redeem');


// PEMBATALAN PESANAN
    Route::patch('/pesanan/{id}/batal', [OrderController::class, 'cancel'])
    ->name('orders.cancel');

    // Halaman pembayaran.
    Route::get('/pembayaran/{id}', [CheckoutController::class, 'payment'])
        ->name('checkout.payment');

    // Mengirim bukti pembayaran.
    Route::post('/pembayaran/{id}/bukti', [CheckoutController::class, 'submitPayment'])
        ->name('checkout.submitPayment');


    // Notifikasi pelanggan.
    Route::get('/notifikasi', [\App\Http\Controllers\NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifikasi/{id}/baca', [\App\Http\Controllers\NotificationController::class, 'read'])
        ->name('notifications.read');

    Route::post('/notifikasi/baca-semua', [\App\Http\Controllers\NotificationController::class, 'readAll'])
        ->name('notifications.readAll');

});


/*
|--------------------------------------------------------------------------
| AREA PENGELOLA / ADMIN
|--------------------------------------------------------------------------
| Hanya akun dengan role pengelola yang boleh masuk.
*/

Route::middleware(['auth', 'pengelola'])
    ->prefix('pengelola')
    ->name('admin.')
    ->group(function () {


        // ==========================================
        // DASHBOARD
        // ==========================================

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // ==========================================
        // PENGELOLAAN PESANAN
        // ==========================================

        Route::get('/pesanan', [OrderManagementController::class, 'index'])
            ->name('orders.index');

        Route::patch('/pesanan/{id}/status', [OrderManagementController::class, 'updateStatus'])
            ->name('orders.updateStatus');

        Route::get('/pesanan/{id}/invoice', [OrderManagementController::class, 'invoice'])
            ->name('orders.invoice');

        Route::get('/pesanan/{id}/detail', [OrderManagementController::class, 'show'])
            ->name('orders.show');


        // ==========================================
        // PENGELOLAAN PRODUK
        // ==========================================

        Route::get('/produk', [ProductManagementController::class, 'index'])
            ->name('products.index');

        Route::get('/produk/tambah', [ProductManagementController::class, 'create'])
            ->name('products.create');

        Route::post('/produk', [ProductManagementController::class, 'store'])
            ->name('products.store');

        Route::get('/produk/{id}/edit', [ProductManagementController::class, 'edit'])
            ->name('products.edit');

        Route::put('/produk/{id}', [ProductManagementController::class, 'update'])
            ->name('products.update');

        Route::delete('/produk/{id}', [ProductManagementController::class, 'destroy'])
            ->name('products.destroy');


        // ==========================================
        // PENGELOLAAN KATEGORI
        // ==========================================

        Route::get('/kategori', [CategoryManagementController::class, 'index'])
            ->name('categories.index');

        Route::get('/kategori/tambah', [CategoryManagementController::class, 'create'])
            ->name('categories.create');

        Route::post('/kategori', [CategoryManagementController::class, 'store'])
            ->name('categories.store');

        Route::get('/kategori/{id}/edit', [CategoryManagementController::class, 'edit'])
            ->name('categories.edit');

        Route::put('/kategori/{id}', [CategoryManagementController::class, 'update'])
            ->name('categories.update');

        Route::delete('/kategori/{id}', [CategoryManagementController::class, 'destroy'])
            ->name('categories.destroy');


        // ==========================================
        // PENGELOLAAN PELANGGAN
        // ==========================================

        Route::get('/pelanggan', [CustomerManagementController::class, 'index'])
            ->name('customers.index');

        Route::get('/pelanggan/{id}', [CustomerManagementController::class, 'show'])
            ->name('customers.show');


        // ==========================================
        // LAPORAN PENJUALAN
        // ==========================================

        Route::get('/laporan-penjualan', [SalesReportController::class, 'index'])
            ->name('reports.sales');


        // ==========================================
        // PENGELOLAAN TESTIMONI
        // ==========================================

        Route::get('/testimoni', [TestimonialManagementController::class, 'index'])
            ->name('testimonials.index');

        Route::patch('/testimoni/{id}/status', [TestimonialManagementController::class, 'updateStatus'])
            ->name('testimonials.updateStatus');

        Route::delete('/testimoni/{id}', [TestimonialManagementController::class, 'destroy'])
            ->name('testimonials.destroy');


        // ==========================================
        // PENGELOLAAN PENGADUAN
        // ==========================================

        Route::get('/pengaduan', [ComplaintManagementController::class, 'index'])
            ->name('complaints.index');

        Route::get('/pengaduan/{id}', [ComplaintManagementController::class, 'show'])
            ->name('complaints.show');

        Route::put('/pengaduan/{id}', [ComplaintManagementController::class, 'update'])
            ->name('complaints.update');


        // ==========================================
        // MANAJEMEN PROMOSI
        // ==========================================

        Route::get('/promosi', [PromotionManagementController::class, 'index'])
            ->name('promotions.index');

        Route::get('/promosi/tambah', [PromotionManagementController::class, 'create'])
            ->name('promotions.create');

        Route::post('/promosi', [PromotionManagementController::class, 'store'])
            ->name('promotions.store');

        Route::get('/promosi/{id}/edit', [PromotionManagementController::class, 'edit'])
            ->name('promotions.edit');

        Route::put('/promosi/{id}', [PromotionManagementController::class, 'update'])
            ->name('promotions.update');

        Route::delete('/promosi/{id}', [PromotionManagementController::class, 'destroy'])
            ->name('promotions.destroy');


        // ==========================================
        // PROGRAM POIN LOYALITAS
        // ==========================================

        Route::get('/poin-loyalitas', [LoyaltyPointManagementController::class, 'index'])
            ->name('loyalty-points.index');

        Route::get('/poin-loyalitas/{id}', [LoyaltyPointManagementController::class, 'show'])
            ->name('loyalty-points.show');

        Route::post('/poin-loyalitas/{id}', [LoyaltyPointManagementController::class, 'store'])
            ->name('loyalty-points.store');


        // ==========================================
        // MANAJEMEN KASBON
        // ==========================================

        Route::get('/kasbon', [KasbonManagementController::class, 'index'])
            ->name('kasbons.index');

        Route::get('/kasbon/tambah', [KasbonManagementController::class, 'create'])
            ->name('kasbons.create');

        Route::post('/kasbon', [KasbonManagementController::class, 'store'])
            ->name('kasbons.store');

        Route::get('/kasbon/{id}', [KasbonManagementController::class, 'show'])
            ->name('kasbons.show');

        Route::post('/kasbon/{id}/bayar', [KasbonManagementController::class, 'pay'])
            ->name('kasbons.pay');


        // ==========================================
        // LAPORAN STOK BARANG
        // ==========================================

        Route::get('/laporan-stok', [StockReportController::class, 'index'])
            ->name('stock-reports.index');

        Route::get('/laporan-stok/cetak', [StockReportController::class, 'print'])
            ->name('stock-reports.print');
        
        // Verifikasi pembayaran.
        Route::patch('/pesanan/{id}/pembayaran/verifikasi', [
            OrderManagementController::class,
            'verifyPayment'
        ])->name('orders.verifyPayment');

        // Menolak pembayaran.
        Route::patch('/pesanan/{id}/pembayaran/tolak', [
            OrderManagementController::class,
            'rejectPayment'
        ])->name('orders.rejectPayment');

        // Konfirmasi pembayaran tunai.
        Route::patch('/pesanan/{id}/pembayaran/tunai', [
            OrderManagementController::class,
            'confirmCashPayment'
        ])->name('orders.confirmCashPayment');

    });


require __DIR__.'/auth.php';
