<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('shipping-addresses', \App\Http\Controllers\ShippingAddressController::class);

    // Products
    Route::get('/products', [\App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [\App\Http\Controllers\ProductController::class, 'show'])->name('products.show');

    // Cart
    Route::post('/cart/add/{product_id}', [\App\Http\Controllers\ShoppingCartController::class, 'addToCart'])->name('cart.add');
    Route::patch('/cart/update/{product_id}', [\App\Http\Controllers\ShoppingCartController::class, 'updateQuantity'])->name('cart.update');
    Route::delete('/cart/remove/{product_id}', [\App\Http\Controllers\ShoppingCartController::class, 'removeItem'])->name('cart.remove');
    Route::delete('/cart/clear', [\App\Http\Controllers\ShoppingCartController::class, 'clearCart'])->name('cart.clear');
    Route::get('/cart', [\App\Http\Controllers\ShoppingCartController::class, 'viewCart'])->name('cart.view');

    // Checkout
    Route::get('/checkout', function () { return view('checkout'); })->name('checkout');
    Route::post('/checkout/place-order', [\App\Http\Controllers\CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');

    // Orders
    Route::get('/orders', function () {
        $orders = auth()->user()->orders;
        return view('orders.index', compact('orders'));
    })->name('orders.index');
    Route::get('/orders/{order}', function (\App\Models\Order $order) {
        if ($order->user_id !== auth()->id()) abort(403);
        return view('orders.show', compact('order'));
    })->name('orders.show');

    // Wishlist
    Route::get('/wishlist', [\App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add/{product_id}', [\App\Http\Controllers\WishlistController::class, 'add'])->name('wishlist.add');
    Route::delete('/wishlist/remove/{product_id}', [\App\Http\Controllers\WishlistController::class, 'remove'])->name('wishlist.remove');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_products' => \App\Models\Product::count(),
            'total_orders' => \App\Models\Order::count(),
            'total_sales' => \App\Models\Order::sum('total_price'),
        ];
        return view('admin.dashboard', compact('stats'));
    })->name('dashboard');

    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('coupons', \App\Http\Controllers\CouponController::class);
});

require __DIR__.'/auth.php';
