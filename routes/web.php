<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\OrderController as UserOrderController;
use App\Http\Controllers\User\ProductReviewController;
use App\Http\Controllers\User\ShopController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik (tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/produk', [ShopController::class, 'index'])->name('shop.index');
Route::get('/produk/{product:slug}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/kategori/{category:slug}', [ShopController::class, 'category'])->name('shop.category');
Route::post('/asisten/chat', [ChatbotController::class, 'reply'])->middleware('throttle:20,1')->name('chatbot.reply');
Route::post('/pembayaran/midtrans/notifikasi', MidtransNotificationController::class)
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('midtrans.notification');

/*
|--------------------------------------------------------------------------
| Rute Pelanggan (middleware: auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Keranjang
    Route::prefix('keranjang')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/', [CartController::class, 'store'])->name('store');
        Route::patch('/{cart}', [CartController::class, 'update'])->name('update');
        Route::delete('/{cart}', [CartController::class, 'destroy'])->name('destroy');
    });

    // Checkout
    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('index');
        Route::post('/ongkir', [CheckoutController::class, 'quote'])->name('quote');
        Route::post('/', [CheckoutController::class, 'store'])->name('store');
    });

    // Pesanan milik pelanggan
    Route::prefix('pesanan')->name('orders.')->group(function () {
        Route::get('/', [UserOrderController::class, 'index'])->name('index');
        Route::get('/{order}', [UserOrderController::class, 'show'])->name('show');
        Route::post('/{order}/bayar-midtrans', [UserOrderController::class, 'payWithMidtrans'])->name('midtrans.pay');
        Route::post('/{order}/bukti-bayar', [UserOrderController::class, 'uploadProof'])->name('proof');
        Route::post('/{order}/beli-lagi', [UserOrderController::class, 'buyAgain'])->name('buy-again');
    });
    Route::post('/produk/{product}/ulasan', [ProductReviewController::class, 'store'])->name('products.reviews.store');
});

/*
|--------------------------------------------------------------------------
| Rute Admin (middleware: auth + role:admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('profil', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profil', [AdminProfileController::class, 'update'])->name('profile.update');

        Route::resource('categories', AdminCategoryController::class)->except('show');
        Route::resource('products', AdminProductController::class)->except('show');

        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

        Route::get('laporan', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('laporan/cetak', [AdminReportController::class, 'print'])->name('reports.print');
    });

/*
|--------------------------------------------------------------------------
| Rute autentikasi (login, register, logout)
|--------------------------------------------------------------------------
| Form autentikasi disediakan langsung oleh aplikasi.
*/
require __DIR__.'/auth.php';
