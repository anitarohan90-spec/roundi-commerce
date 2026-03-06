<?php

use App\Http\Controllers\Auth\FacebookController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\CartTokenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SsoController;
use App\Http\Controllers\OrderController;
use App\Livewire\OrderSuccess;
use App\Livewire\ProductShow;
use App\Livewire\SearchProducts;
use App\Livewire\StartPage;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// ==========================================
// 1. GLOBAL ROUTES (No Tenant Required)
// ==========================================
Route::get('/', fn () => redirect('/shop/alices-mini-mart'));
Route::get('/r', function () { return view('pages.home'); })->name('pages.home');
Route::get('/csrf-token', fn() => response()->json(['token' => csrf_token()]));
Route::get('/sso', [SsoController::class, 'generate'])->name('sso');
Route::post('/cart/guest-token', [CartTokenController::class, 'generate']);

// Test/Debug routes
Route::get('/test-shop-route', fn() => 'Test route works!');
Route::get('/debug/{slug}', function($slug) {
    $shop = \App\Models\Shop::where('slug', $slug)->first();
    return $shop ? "Shop found: {$shop->name} (ID: {$shop->id})" : "Shop not found: {$slug}";
});

// ==========================================
// 2. TENANT ROUTES (Shop Specific)
// Every route inside here will start with /shop/{tenant}
// ==========================================
Route::prefix('shop/{tenant}')->name('tenant.')->group(function () {
    
    // The main storefront: /shop/alices-mini-mart
    Route::get('/', [ShopController::class, 'show'])->name('shop.show');
    
    // Shop specific search: /shop/alices-mini-mart/search
    Route::get('/search', SearchProducts::class)->name('product.search');
    
    // Shop specific product: /shop/alices-mini-mart/product/milk
    Route::get('/product/{slug}', ProductShow::class)->name('product.show');
    
    // Shop specific checkout/payments initiated by the user
    Route::post('/checkout/pay-online', [PaymentController::class, 'payOnline'])->name('checkout.payOnline');
    Route::post('/checkout/pay-offline', [PaymentController::class, 'payOffline'])->name('checkout.payOffline');
    Route::post('/checkout/pay', [PaymentController::class, 'pay'])->name('checkout.pay');
    Route::get('/payment/pay', [PaymentController::class, 'pay'])->name('payment.pay');
});

// ==========================================
// 3. PAYMENT WEBHOOKS & CALLBACKS
// These stay global because external APIs (Mpesa/Pesapal) won't know your tenant slug
// ==========================================
Route::post('/payments/mpesa/callback', [PaymentController::class, 'mpesaCallback'])->name('mpesa.callback');
Route::get('/payments/pesapal/callback', [PaymentController::class, 'pesapalCallback'])->name('pesapal.callback');
Route::post('/payments/pesapal/ipn', [PaymentController::class, 'pesapalIpn'])->name('pesapal.ipn');
Route::get('/payment/callback/{provider}', [PaymentController::class, 'callback'])->name('payment.callback');

// ==========================================
// 4. USER AUTHENTICATED ROUTES
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
});

Route::middleware('auth')->group(function () {
    // Orders
    Route::get('/order-success', fn() => view('pages.order'))->name('pages.order');
    Route::get('/orders/{order}', OrderSuccess::class)->name('orders.show');
    Route::get('/orders/{order}/success', [OrderController::class, 'success'])->name('orders.success');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice.pdf');
    
    // Profile & Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::redirect('settings', 'settings/profile');
    
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

// ==========================================
// 5. AUTHENTICATION & SOCIALITE
// ==========================================
Volt::route('/login', 'auth.login')->name('login');
Volt::route('/register', 'auth.register')->name('register');

Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');
Route::get('/auth/facebook/redirect', [FacebookController::class, 'redirect'])->name('auth.facebook.redirect');
Route::get('/auth/facebook/callback', [FacebookController::class, 'callback'])->name('auth.facebook.callback');

require __DIR__ . '/auth.php';
// use App\Http\Controllers\Auth\FacebookController;
// use App\Http\Controllers\Auth\GoogleController;
// use App\Http\Controllers\CartTokenController;
// use App\Http\Controllers\ProfileController;
// use App\Http\Controllers\PaymentController;
// use App\Http\Controllers\ShopController;
// use App\Http\Controllers\SsoController;
// use App\Livewire\OrderSuccess;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\OrderController;
// use App\Livewire\ProductShow;
// use Livewire\Volt\Volt;
// use App\Livewire\SearchProducts;
// use App\Livewire\StartPage;


// // 🌐 Global landing page (no tenant/shop)
// // Root redirect - MUST come before the shop route
// Route::get('/', fn () => redirect('/shop/alices-mini-mart'));
// Route::get('/r', function () { return view('pages.home');})->name('pages.home');

// // Test route for debugging
// Route::get('/test-shop-route', function() {
//     return 'Test route works!';
// });

// // Shop routes - comes after root redirect
// // Notice the :slug added to the parameter
// Route::get('/shop/{shop:slug}', [ShopController::class, 'show'])
//     ->name('shop.show')
//     ->where('shop', '[a-zA-Z0-9\-]+');

// // Debug route
// Route::get('/debug/{slug}', function($slug) {
//     $shop = \App\Models\Shop::where('slug', $slug)->first();
//     if ($shop) {
//         return "Shop found: " . $shop->name . " (ID: " . $shop->id . ")";
//     }
//     return "Shop not found for slug: " . $slug;
// });




// // 3. OTHER SPECIFIC ROUTES: These should follow the non-parameterized routes
// Route::get('/search', SearchProducts::class)->name('product.search');
// Route::get('/product/{slug}', ProductShow::class)->name('product.show');
// Route::get('/csrf-token', fn() => response()->json(['token' => csrf_token()]));
// Route::get('/.well-known/appspecific/com.chrome.devtools.json', function () {
//     return response()->json([
//         'status' => 'ok',
//         'message' => 'No devtools integration available',
//     ]);
// });
// Route::get('/sso', [SsoController::class, 'generate'])->name('sso');
// Route::get('/orders/{order}/success', [OrderController::class, 'success'])->name('orders.success');
// Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice.pdf');
// Route::get('/order-success', function () {
//     return view('pages.order');
// })->name('pages.order');
// Route::post('/cart/guest-token', [CartTokenController::class, 'generate']);
// Route::get('/product/{slug}', ProductShow::class)->name('product.show');
// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::view('/dashboard', 'dashboard')->name('dashboard');
// });
// Route::middleware('auth')->group(function () {
//     Route::get('/orders/{order}', OrderSuccess::class)->name('orders.show');
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::put('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
//     Route::redirect('settings', 'settings/profile');
//     Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
//     Volt::route('settings/password', 'settings.password')->name('settings.password');
//     Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
// });
// // Volt auth pages
// Volt::route('/login', 'auth.login')->name('login');
// Volt::route('/register', 'auth.register')->name('register');
// // Socialite routes
// Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('auth.google.redirect');
// Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');
// Route::get('/auth/facebook/redirect', [FacebookController::class, 'redirect'])->name('auth.facebook.redirect');
// Route::get('/auth/facebook/callback', [FacebookController::class, 'callback'])->name('auth.facebook.callback');
// // Payments
// Route::middleware('web')->group(function () {
//     // Customer-initiated
//     Route::post('/checkout/pay', [PaymentController::class, 'pay'])->name('checkout.pay');
//     // M-Pesa callback (Daraja posts JSON)
//     Route::post('/payments/mpesa/callback', [PaymentController::class, 'mpesaCallback'])->name('mpesa.callback');
//     // Pesapal browser callback (user returns)
//     Route::get('/payments/pesapal/callback', [PaymentController::class, 'pesapalCallback'])->name('pesapal.callback');
//     // Pesapal IPN (server-to-server)
//     Route::post('/payments/pesapal/ipn', [PaymentController::class, 'pesapalIpn'])->name('pesapal.ipn');
//     // ✅ Payments
//     Route::get('/payment/pay', [PaymentController::class, 'pay'])->name('payment.pay');
//     // Route::post('/payment/pay', [PaymentController::class, 'pay'])->name('payment.pay');
//     Route::get('/payment/callback/{provider}', [PaymentController::class, 'callback'])->name('payment.callback');
//     Route::post('/checkout/pay-online', [PaymentController::class, 'payOnline'])->name('checkout.payOnline');
//     Route::post('/checkout/pay-offline', [PaymentController::class, 'payOffline'])->name('checkout.payOffline');
// });

// require __DIR__ . '/auth.php';
