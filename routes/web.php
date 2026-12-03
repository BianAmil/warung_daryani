<?php

use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

View::composer(['welcome', 'tentang', 'produk', 'produk-detail', 'kontak'], function ($view) {
    $view->with('s', SiteSetting::allAsArray());
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/produk', function () {
    $products = Product::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    return view('produk', compact('products'));
});

Route::get('/produk/{slug}', function (string $slug) {
    $product = Product::query()
        ->where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    return view('produk-detail', compact('product'));
});

Route::get('/kontak', function () {
    return view('kontak');
});
