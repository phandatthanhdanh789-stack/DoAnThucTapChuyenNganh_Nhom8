<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Str;

use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\Admin\SanPhamController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Models\SanPham;

/*
|--------------------------------------------------------------------------
| USER - TRANG CHÍNH
|--------------------------------------------------------------------------
*/

// Trang chủ
Route::get('/', [HomeController::class, 'index'])
    ->name('home')
    ->defaults('section', 'home');

// Menu bánh
Route::get('/menu-banh', [HomeController::class, 'index'])
    ->name('menubanh')
    ->defaults('section', 'menu-banh');

// Liên hệ
Route::get('/lien-he', [HomeController::class, 'index'])
    ->name('lienhe')
    ->defaults('section', 'contact');

// Cửa hàng
Route::get('/cua-hang', [HomeController::class, 'index'])
    ->name('cuahang')
    ->defaults('section', 'shop');

// Tin tức
Route::get('/tin-tuc', [HomeController::class, 'index'])
    ->name('tintuc')
    ->defaults('section', 'news');

// Chi tiết sản phẩm
Route::get('/product/{slug}', function ($slug) {
    $product = SanPham::where('slug', $slug)->firstOrFail();

    if (!empty($product->hinh)) {
        if (Str::startsWith($product->hinh, '/img')) {
            $product->hinh = asset($product->hinh);
        } else {
            $product->hinh = asset('storage/app/public/' . $product->hinh);
        }
    } else {
        $product->hinh = null;
    }

    return Inertia::render('User/ProductDetail', [
        'product' => $product,
    ]);
})->name('product.detail');

/*
|--------------------------------------------------------------------------
| GIỎ HÀNG – BẮT BUỘC ĐĂNG NHẬP
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout');
});

/*
|--------------------------------------------------------------------------
| ADMIN – KIỂM TRA EMAIL TRỰC TIẾP
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        $user = Auth::user();

        // Chỉ cho phép admin
        if (!$user || $user->email !== 'phandatthanhdanh789@gmail.com') {
            return redirect()->route('home');
        }

        return Inertia::render('Admin/index', [
            'laravelVersion' => \Illuminate\Foundation\Application::VERSION,
            'phpVersion'     => PHP_VERSION,
        ]);
    })->name('dashboard');
    // Quản lý khách hàng
    Route::get('/customers', [AdminCustomerController::class, 'index'])
    ->name('customers.index');
    
    Route::get('/customers/{id}/orders', [AdminCustomerController::class, 'showOrders'])->name('customers.orders');

    // Quản lý sản phẩm
    Route::get('/products', [SanPhamController::class, 'index'])->name('products.index');
    Route::post('/products', [SanPhamController::class, 'store'])->name('products.store');
    Route::put('/products/{id}', [SanPhamController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [SanPhamController::class, 'destroy'])->name('products.destroy');

   // Quản lý đơn hàng
Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');

// Thêm route cập nhật trạng thái đơn hàng (PUT)
Route::put('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

// Doanh thu
Route::get('/revenue', [AdminOrderController::class, 'getRevenue'])->name('orders.revenue');

});

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN / REGISTER)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
