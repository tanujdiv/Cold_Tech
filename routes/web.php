<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TaxController;
use App\Http\Controllers\Front\CouponController as FrontCouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CustomerDashboardController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\OrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Front\ReviewController;
use App\Http\Controllers\Front\WishlistController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';


Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::resource('categories', CategoryController::class);

    Route::get(
        '/categories-trash',
        [CategoryController::class, 'trash']
    )->name('categories.trash');

    Route::put(
        '/categories/{id}/restore',
        [CategoryController::class, 'restore']
    )->name('categories.restore');

    Route::delete(
        '/categories/{id}/force-delete',
        [CategoryController::class, 'forceDelete']
    )->name('categories.forceDelete');

    Route::resource('products', ProductController::class);

    Route::delete(
        'product-images/{image}',
        [ProductController::class, 'deleteImage']
    )->name('product.images.delete');

    Route::get(
        '/products-trash',
        [ProductController::class, 'trash']
    )->name('products.trash');

    Route::put(
        '/products/{id}/restore',
        [ProductController::class, 'restore']
    )->name('products.restore');

    Route::delete(
        '/products/{id}/force-delete',
        [ProductController::class, 'forceDelete']
    )->name('products.forceDelete');

    Route::get(
        '/settings',
        [SettingController::class, 'edit']
    )->name('settings.edit');

    Route::post(
        '/settings',
        [SettingController::class, 'update']
    )->name('settings.update');

    Route::resource(
        'sliders',
        SliderController::class
    );


    Route::get(
        '/admin/orders',
        [AdminOrderController::class, 'index']
    )->name('orders.admin.index');

    Route::get(
        '/admin//orders/{order}',
        [AdminOrderController::class, 'show']
    )->name('orders.admin.show');

    Route::post(
        '/admin//orders/{order}/status',
        [AdminOrderController::class, 'updateStatus']
    )->name('orders.admin.status');



    Route::resource(
        'users',
        UserController::class
    )->except([
                'create',
                'store',
                'show'
            ]);


    Route::resource(
        'coupons',
        CouponController::class
    );

    Route::get(
        '/reports',
        [ReportController::class, 'index']
    )->name('reports.index');

    Route::get(
        '/admin/reviews',
        [AdminReviewController::class, 'index']
    )->name('admin.reviews.index');

    Route::delete(
        '/admin/reviews/{review}',
        [AdminReviewController::class, 'destroy']
    )->name('admin.reviews.destroy');

    Route::resource(
        'taxes',
        TaxController::class
    )->except([
                'show'
            ]);


    



});


// without any rules 

Route::get('/', [HomeController::class, 'home'])
    ->name('home');

Route::get('/shop', [HomeController::class, 'products'])
    ->name('shop');

Route::get(
    '/product/{product}',
    [HomeController::class, 'show']
)->name('product.details');

Route::get(
    '/category/{category}',
    [HomeController::class, 'category']
)->name('category.products');



Route::middleware('auth')->group(function () {

    Route::get(
        '/cart',
        [CartController::class, 'index']
    )->name('cart.index');

    Route::post(
        '/cart/add/{product}',
        [CartController::class, 'add']
    )->name('cart.add');

    Route::post(
        '/cart/update/{cart}',
        [CartController::class, 'update']
    )->name('cart.update');

    Route::delete(
        '/cart/remove/{cart}',
        [CartController::class, 'remove']
    )->name('cart.remove');

    Route::get(
        '/checkout',
        [OrderController::class, 'checkout']
    )->name('checkout');

    Route::post(
        '/place-order',
        [OrderController::class, 'placeOrder']
    )->name('place.order');

    Route::get(
        '/order-success/{order}',
        [OrderController::class, 'success']
    )->name('orders.success');

    Route::get(
        '/my-orders',
        [OrderController::class, 'index']
    )->name('orders.index');

    Route::get(
        '/my-orders/{order}',
        [OrderController::class, 'show']
    )->name('orders.show');


    Route::get(
        '/my-orders/{order}/invoice',
        [OrderController::class, 'invoice']
    )->name('orders.invoice');



    Route::get(
        '/customer-dashboard',
        [CustomerDashboardController::class, 'index']
    )->name('customer.dashboard');

    Route::get(
        '/wishlist',
        [WishlistController::class, 'index']
    )->name('wishlist.index');

    Route::post(
        '/wishlist/add/{product}',
        [WishlistController::class, 'add']
    )->name('wishlist.add');

    Route::delete(
        '/wishlist/remove/{wishlist}',
        [WishlistController::class, 'remove']
    )->name('wishlist.remove');

    Route::post(
        '/reviews/{product}',
        [ReviewController::class, 'store']
    )->name('reviews.store');

    Route::delete(
        '/reviews/{review}',
        [ReviewController::class, 'destroy']
    )->name('reviews.destroy');

    Route::post(
        '/apply-coupon',
        [FrontCouponController::class, 'apply']
    )->name('coupon.apply');

    Route::delete(
        '/remove-coupon',
        [FrontCouponController::class, 'remove']
    )->name('coupon.remove');

    Route::post(
        '/razorpay-payment',
        [OrderController::class, 'razorpayPayment']
    )->name('razorpay.payment');



});

