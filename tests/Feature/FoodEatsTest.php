<?php

use App\Services\CartService;

beforeEach(function () {
    CartService::clearCart();
});

test('home page renders successfully', function () {
    $this->get('/')
        ->assertStatus(200)
        ->assertSee('FoodEats')
        ->assertSee('PROMO HARI INI')
        ->assertSee('KATEGORI PILIHAN');
});

test('catalog page renders successfully', function () {
    $this->get('/menu')
        ->assertStatus(200)
        ->assertSee('KATALOG MENU')
        ->assertSee('Pizza Pepperoni Brutal');
});

test('product detail page renders successfully', function () {
    $this->get('/menu/pizza-pepperoni-brutal')
        ->assertStatus(200)
        ->assertSee('Pizza Pepperoni Brutal')
        ->assertSee('PILIH Ukuran')
        ->assertSee('TAMBAH KE KERANJANG');
});

test('cart page renders successfully', function () {
    $this->get('/cart')
        ->assertStatus(200)
        ->assertSee('DETAIL KERANJANG')
        ->assertSee('KOSONG MELOMPONG');
});

test('checkout page redirects to menu when cart is empty', function () {
    $this->get('/checkout')
        ->assertStatus(302)
        ->assertRedirect('/menu');
});

test('checkout page renders when cart is not empty', function () {
    // Add item to cart
    CartService::addToCart(1, 1, ['Ukuran' => 'Reguler'], [], '');

    $this->get('/checkout')
        ->assertStatus(200)
        ->assertSee('CHECKOUT PESANAN')
        ->assertSee('ALAMAT LENGKAP');
});

test('profile page renders successfully', function () {
    $this->get('/profile')
        ->assertStatus(200)
        ->assertSee('PROFIL SAYA');
});

test('login page renders successfully', function () {
    $this->get('/login')
        ->assertStatus(200)
        ->assertSee('LOGIN MEMBER');
});

test('register page renders successfully', function () {
    $this->get('/register')
        ->assertStatus(200)
        ->assertSee('DAFTAR AKUN BARU');
});
