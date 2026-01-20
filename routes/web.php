<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Pages\Home;
use App\Livewire\Pages\About;
use App\Livewire\Pages\Services;
use App\Livewire\Pages\Products;
use App\Livewire\Pages\Contact;
use App\Livewire\Pages\ProductDetail;

Route::get('/language/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['tr', 'en'], true), 404);

    session()->put('locale', $locale);
    app()->setLocale($locale);

    $currentName = request()->route()?->getName() ?? '';

    if ($currentName === '') {
        return redirect($locale === 'en' ? '/en' : '/');
    }

    $base = explode('.', $currentName)[0];

    if ($locale === 'en') {
        return Route::has($base . '.en')
            ? redirect()->route($base . '.en')
            : redirect('/en');
    }

    return Route::has($base)
        ? redirect()->route($base)
        : redirect('/');
})->name('language.switch');

Route::get('/', Home::class)->name('home');
Route::get('/hakkimizda', About::class)->name('about');
Route::get('/hizmetler', Services::class)->name('services');
Route::get('/urunler', Products::class)->name('products');
Route::get('/urunler/{category:slug}', Products::class)->name('products.category');
Route::get('/urunler/detay/{slug}', ProductDetail::class)->name('product.detail');
Route::get('/iletisim', Contact::class)->name('contact');

Route::prefix('en')->group(function () {
    Route::get('/', Home::class)->name('home.en');
    Route::get('/about', About::class)->name('about.en');
    Route::get('/services', Services::class)->name('services.en');
    Route::get('/products', Products::class)->name('products.en');
    Route::get('/products/{category:slug}', Products::class)->name('products.category.en');
    Route::get('/products/detail/{slug}', ProductDetail::class)->name('product.detail.en');
    Route::get('/contact', Contact::class)->name('contact.en');
});
