<?php

use App\Http\Controllers\Auth\FacebookController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\CartTokenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SsoController;
use App\Livewire\OrderSuccess;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Livewire\ProductShow;
use Livewire\Volt\Volt;
use App\Livewire\SearchProducts;




// 🌐 Global landing page (no tenant/shop)
// Route::get('/',function   [ShopController::class, 'home'])->name('home');
Route::get('/', function () { return view('pages.home');})->name('pages.home');

$adminPanelPath = 'admin';
$shopPanelPath  = 'manage';

Route::get('{shop:slug}', [ShopController::class, 'show'])
    ->name('shop.show')
    ->where('shop', '^(?!' . $adminPanelPath . '|' . $shopPanelPath . ').+');
// The regex means:
// ^(?!...) -> Start of string, not followed by
// 'admin|manage' -> 'admin' OR 'manage'
// .+ -> followed by one or more characters

// 🏪 Individual shop landing page
// Route::get('{shop:slug}', [ShopController::class, 'show'])->name('shop.show');


// 3. OTHER SPECIFIC ROUTES: These should follow the non-parameterized routes
Route::get('/search', SearchProducts::class)->name('product.search');
Route::get('/product/{slug}', ProductShow::class)->name('product.show');

Route::get('/csrf-token', fn() => response()->json(['token' => csrf_token()]));
Route::get('/.well-known/appspecific/com.chrome.devtools.json', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'No devtools integration available',
    ]);
});
Route::get('/sso', [SsoController::class, 'generate'])->name('sso');
Route::get('/orders/{order}/success', [OrderController::class, 'success'])->name('orders.success');
Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice.pdf');
Route::get('/order-success', function () {
    return view('pages.order');
})->name('pages.order');
Route::post('/cart/guest-token', [CartTokenController::class, 'generate']);
Route::get('/product/{slug}', ProductShow::class)->name('product.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
});
Route::middleware('auth')->group(function () {
    Route::get('/orders/{order}', OrderSuccess::class)->name('orders.show');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

// Volt auth pages
Volt::route('/login', 'auth.login')->name('login');
Volt::route('/register', 'auth.register')->name('register');

// Socialite routes
Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');
Route::get('/auth/facebook/redirect', [FacebookController::class, 'redirect'])->name('auth.facebook.redirect');
Route::get('/auth/facebook/callback', [FacebookController::class, 'callback'])->name('auth.facebook.callback');

// Payments
Route::middleware('web')->group(function () {
    // Customer-initiated
    Route::post('/checkout/pay', [PaymentController::class, 'pay'])->name('checkout.pay');

    // M-Pesa callback (Daraja posts JSON)
    Route::post('/payments/mpesa/callback', [PaymentController::class, 'mpesaCallback'])->name('mpesa.callback');

    // Pesapal browser callback (user returns)
    Route::get('/payments/pesapal/callback', [PaymentController::class, 'pesapalCallback'])->name('pesapal.callback');

    // Pesapal IPN (server-to-server)
    Route::post('/payments/pesapal/ipn', [PaymentController::class, 'pesapalIpn'])->name('pesapal.ipn');
    // ✅ Payments
    Route::get('/payment/pay', [PaymentController::class, 'pay'])->name('payment.pay');
    // Route::post('/payment/pay', [PaymentController::class, 'pay'])->name('payment.pay');
    Route::get('/payment/callback/{provider}', [PaymentController::class, 'callback'])->name('payment.callback');
    Route::post('/checkout/pay-online', [PaymentController::class, 'payOnline'])->name('checkout.payOnline');
    Route::post('/checkout/pay-offline', [PaymentController::class, 'payOffline'])->name('checkout.payOffline');
});

require __DIR__ . '/auth.php';
