<?php

use App\Livewire\CartComponent;
use App\Livewire\CatalogComponent;
use App\Livewire\CheckoutComponent;
use App\Livewire\HomeComponent;
use App\Livewire\LoginComponent;
use App\Livewire\OrderHistoryComponent;
use App\Livewire\OrderSuccessComponent;
use App\Livewire\PaymentMethodComponent;
use App\Livewire\ProductDetailComponent;
use App\Livewire\ProfileComponent;
use App\Livewire\RegisterComponent;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeComponent::class)->name('home');
Route::get('/menu', CatalogComponent::class)->name('menu');
Route::get('/menu/{slug}', ProductDetailComponent::class)->name('menu.detail');
Route::get('/cart', CartComponent::class)->name('cart');
Route::get('/payment', PaymentMethodComponent::class)->name('payment');
Route::get('/checkout', CheckoutComponent::class)->name('checkout');
Route::get('/order/success/{id}', OrderSuccessComponent::class)->name('order.success');
Route::get('/orders', OrderHistoryComponent::class)->name('orders');
Route::get('/profile', ProfileComponent::class)->name('profile');
Route::get('/login', LoginComponent::class)->name('login');
Route::get('/register', RegisterComponent::class)->name('register');

Route::get('/logout', function () {
    session()->forget('user_name');
    session()->forget('user_email');
    session()->forget('user_phone');

    return redirect()->route('home')->with('show-toast', [
        'type' => 'info',
        'message' => 'Anda telah berhasil logout',
    ]);
})->name('logout');
