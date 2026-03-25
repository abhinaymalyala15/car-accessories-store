<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CarModelController as AdminCarModelController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Frontend\BrowseByCarController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\CategoryController as FrontendCategoryController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NewArrivalsController;
use App\Http\Controllers\Frontend\OffersController;
use App\Http\Controllers\Frontend\ProductController as FrontendProductController;
use App\Http\Controllers\Frontend\ShopController;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/category/{slug}', [FrontendCategoryController::class, 'show'])->name('category.show');
Route::get('/product/{slug}', [FrontendProductController::class, 'show'])->name('product.show');
Route::get('/new-arrivals', [NewArrivalsController::class, 'index'])->name('new-arrivals');
Route::get('/offers', [OffersController::class, 'index'])->name('offers');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit')->middleware('throttle:6,1');
Route::get('/browse-by-car', [BrowseByCarController::class, 'index'])->name('browse-by-car.index');
Route::get('/browse-by-car/model/{carModel}', [BrowseByCarController::class, 'products'])->name('browse-by-car.products');
Route::get('/browse-by-car/clear-my-car', [BrowseByCarController::class, 'clearSelectedCar'])->name('browse-by-car.clear-selected');
Route::get('/browse-by-car/{brandSlug}', [BrowseByCarController::class, 'brand'])->name('browse-by-car.brand');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store')->middleware('throttle:10,1');
Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

// Data check (for verifying seeded data - only in local/debug)
Route::get('/data-check', function () {
    if (! app()->environment('local') && ! config('app.debug')) {
        abort(404);
    }
    return response()->json([
        'message' => 'Database check',
        'counts' => [
            'brands' => Brand::count(),
            'categories' => Category::count(),
            'products' => Product::count(),
            'customers' => Customer::count(),
            'orders' => Order::count(),
        ],
        'sample_order' => Order::with('items.product')->first()?->toArray(),
    ], 200, [], JSON_PRETTY_PRINT);
})->name('data-check');

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminAuthController::class, 'showLoginForm'])->name('index');
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login']);

    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout')->middleware('admin.auth');

    Route::middleware('admin.auth')->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::resource('brands', AdminBrandController::class)->except(['show']);
        Route::resource('car-models', AdminCarModelController::class)->except(['show'])->parameters(['car-models' => 'carModel']);
        Route::resource('products', AdminProductController::class)->except(['show']);
    });
});
