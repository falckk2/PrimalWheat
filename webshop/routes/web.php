<?php

use App\Http\Controllers\AgentChatController;
use App\Http\Controllers\Community\ConversationController;
use App\Http\Controllers\Community\GrainRequestController;
use App\Http\Controllers\Community\GrainRequestResponseController;
use App\Http\Controllers\Community\MessageController;
use App\Http\Controllers\ContactDetailsController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Marketplace\BidController;
use App\Http\Controllers\Marketplace\FarmerController;
use App\Http\Controllers\Marketplace\ListingController;
use App\Http\Controllers\Marketplace\MarketplaceOrderController;
use App\Http\Controllers\Marketplace\MyListingsController;
use App\Http\Controllers\Marketplace\PurchaseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\MockPaymentController;
use App\Http\Controllers\Shop\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'index'])->name('home');
Route::post('/locale/{locale}', [LocaleController::class, 'update'])->name('locale.update');

// ----- Webshop (no account needed) -----
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{product:slug}', [ShopController::class, 'show'])->name('shop.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{product}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

// ----- Mock payment checkout (testing) -----
Route::get('/pay/mock/{payment}', [MockPaymentController::class, 'show'])->name('payments.mock.show');
Route::post('/pay/mock/{payment}/pay', [MockPaymentController::class, 'pay'])->name('payments.mock.pay');
Route::post('/pay/mock/{payment}/fail', [MockPaymentController::class, 'fail'])->name('payments.mock.fail');

// ----- Farmer directory (public) -----
Route::get('/farmers', [FarmerController::class, 'index'])->name('farmers.index');
Route::get('/farmers/{farmer}', [FarmerController::class, 'show'])->name('farmers.show');

// ----- Marketplace (browsing is public) -----
Route::get('/marketplace', [ListingController::class, 'index'])->name('marketplace.index');
Route::get('/marketplace/listing/{listing}', [ListingController::class, 'show'])->name('marketplace.show');
Route::get('/marketplace/listing/{listing}/status', [BidController::class, 'status'])->name('marketplace.status');

// Buying & bidding requires an account with a complete profile.
Route::middleware(['auth', 'profile.complete'])->group(function () {
    Route::post('/marketplace/listing/{listing}/bid', [BidController::class, 'store'])->name('marketplace.bid');
    Route::post('/marketplace/listing/{listing}/buy', [PurchaseController::class, 'store'])->name('marketplace.buy');
    Route::get('/marketplace/orders', [MarketplaceOrderController::class, 'index'])->name('marketplace.orders.index');
    Route::post('/marketplace/orders/{order}/pay', [MarketplaceOrderController::class, 'pay'])->name('marketplace.orders.pay');
});

// Selling requires an approved farmer account with a complete profile.
Route::middleware(['auth', 'profile.complete', 'farmer'])->group(function () {
    Route::get('/marketplace/sell', [ListingController::class, 'create'])->name('marketplace.create');
    Route::post('/marketplace/sell', [ListingController::class, 'store'])->name('marketplace.store');
    Route::get('/marketplace/listing/{listing}/edit', [ListingController::class, 'edit'])->name('marketplace.edit');
    Route::patch('/marketplace/listing/{listing}', [ListingController::class, 'update'])->name('marketplace.update');
    Route::post('/marketplace/listing/{listing}/cancel', [ListingController::class, 'cancel'])->name('marketplace.cancel');
    Route::get('/marketplace/mine', [MyListingsController::class, 'index'])->name('marketplace.mine');
});

// ----- Farmer contact: conversations & requests (profile required) -----
Route::middleware(['auth', 'profile.complete'])->group(function () {
    Route::get('/messages', [ConversationController::class, 'index'])->name('conversations.index');
    Route::post('/messages', [ConversationController::class, 'store'])->name('conversations.store');
    Route::get('/messages/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');
    Route::post('/messages/{conversation}/reply', [MessageController::class, 'store'])->name('messages.store');

    Route::get('/requests/new', [GrainRequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [GrainRequestController::class, 'store'])->name('requests.store');
    Route::post('/requests/{grainRequest}/close', [GrainRequestController::class, 'close'])->name('requests.close');
    Route::post('/requests/{grainRequest}/respond', [GrainRequestResponseController::class, 'store'])->name('requests.respond');
});

// Request board browsing is public.
Route::get('/requests', [GrainRequestController::class, 'index'])->name('requests.index');
Route::get('/requests/{grainRequest}', [GrainRequestController::class, 'show'])->name('requests.show');

// ----- FAQ & legal -----
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');
Route::view('/terms', 'legal.terms')->name('legal.terms');
Route::view('/privacy', 'legal.privacy')->name('legal.privacy');

// ----- AI grain assistant (proxied to the Python agent service) -----
Route::post('/assistant/chat', [AgentChatController::class, 'chat'])
    ->middleware('throttle:20,1')
    ->name('assistant.chat');

// ----- Account -----
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profile/contact-details', [ContactDetailsController::class, 'edit'])->name('contact-details.edit');
    Route::put('/profile/contact-details', [ContactDetailsController::class, 'update'])->name('contact-details.update');

    Route::get('/orders', [\App\Http\Controllers\Shop\OrderHistoryController::class, 'index'])->name('orders.index');
});

require __DIR__.'/auth.php';
