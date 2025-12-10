<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserProfileController;


//HOME
Route::get('/', [HomeController::class, 'home'])->name('home');

//LOGIN & REGISTER
Route::get('/login', [LoginController::class, 'create'])->name('login'); // show form
Route::post('/login', [LoginController::class, 'store'])->name('login.store'); // handle submission
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout'); //User Logout
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/help', function () {
    return view('help_center');
    })->name('help.index');

Route::get('/about', function () {
    return view('about_us');
    })->name('about.index');

//PROFILE
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [UserProfileController::class, 'index']) ->name('profile.index'); // Profile main page
    Route::get('/profile/edit', [UserProfileController::class, 'edit']) ->name('profile.edit'); // Edit profile
    Route::post('/profile/update', [UserProfileController::class, 'update'])->name('profile.update'); // Update profile
    Route::get('/profile/orders', [OrderController::class, 'index'])->name('profile.orders');
    Route::get('/profile/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/profile/password', [UserProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::get('/profile/{user}', [UserProfileController::class, 'show'])->name('profile.show'); // View seller profile
    Route::get('/profile/address', [AddressController::class, 'index'])->name('profile.address');
     Route::resource('addresses', AddressController::class)->only([
        'store', 'update', 'destroy'
    ]);
    Route::post('addresses/{address}/default', [AddressController::class, 'setDefault'])
    ->name('addresses.set_default');



    //ADD PRODUCTS
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/shop', [ProductController::class, 'index'])->name('products.index');

});

Route::middleware('auth')->group(function () {
    // Other profile routes
    Route::get('/profile/listings', [UserProfileController::class, 'myProducts'])->name('profile.products');
    
    // You must also define these routes for the Edit/View/Delete buttons to work
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});


//PRODUCTS & CATEGORIES
Route::resource('products', ProductController::class);
Route::get('/shop', [ProductController::class, 'index'])->name('products.index'); //Main Shop Page
Route::get('/categories/{slug}', [ProductController::class, 'category'])->name('products.category'); //Category Filtered List
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show'); //Product Detail Page
Route::get('/products/{id}/edit', [UserProfileController::class, 'edit'])->name('products.edit');


//CART
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
// routes/web.php

// Route to display the cart page (Your "Your Cart" page)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// Route to handle adding an item (The "Add to Cart" button action)
// Uses Route Model Binding, requiring the product ID in the URL.
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');

// Optional: Routes for updating/removing items are good practice
Route::put('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');

//CHECKOUT & ORDERS
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');
    Route::get('/order/confirmation/{order}', [OrderController::class, 'confirmation'])->name('order.confirmation');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});


