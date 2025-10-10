<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\FaqController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AddressController;
use Livewire\Volt\Volt;
use App\Livewire\Admin\Products\Index;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/about', 'customers.page.about')->name('about');
Route::get('/faq', [FaqController::class, 'index'])->name('faq');
Route::get('/shop', [ProductsController::class, 'index'])->name('shop');
Route::get('/products/{product}', [ProductsController::class, 'show'])->name('products.show');
Route::get('/products/search', [ProductsController::class, 'search'])->name('products.search');

//customers
Route::middleware(['auth','verified','customers'])->group(function(){
    Route::prefix('profile')->group(function(){
        Route::get('/', [ProfileController::class, 'index'])->name('profile');
        Route::get('/create', [ProfileController::class, 'create'])->name('profile.create');
        Route::post('/', [ProfileController::class, 'store'])->name('profile.store');
        Route::get('/{id}/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/{id}', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/{id}', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    // Route::prefix('address')->group(function(){
    //     Route::get('/', [AddressController::class])->name('address');
    //     Route::get('/create')->
    // });
    Route::resource('address', AddressController::class);

    Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart');
    Route::get('/checkout', [App\Http\Controllers\OrdersController::class, 'create'])->name('checkout');
});

// Admin
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'admin'])
    ->name('dashboard');


Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::prefix('admin/products')->group(function () {
        Route::get('/', Index::class)->name('admin.products.index');
        Route::get('/create', \App\Livewire\Admin\Products\Create::class)->name('admin.products.create');
        Route::get('/{product}/edit', \App\Livewire\Admin\Products\Edit::class)->name('admin.products.edit');
    });
    //orders
    Route::prefix('admin/categories')->group(function () {
        Route::get('/', \App\Livewire\Admin\Page\Categories\Index::class)->name('categories');
        Route::get('/create', \App\Livewire\Admin\Page\Categories\Create::class)->name('categories.create');
        Route::get('/{category}/edit', \App\Livewire\Admin\Page\Categories\Edit::class)->name('categories.edit');
    });

    Route::prefix('admin/page/varians')->group(function () {
        Route::get('/', \App\Livewire\Admin\Page\Varians\Index::class)->name('admin.page.varians.index');
        Route::get('/create', \App\Livewire\Admin\Page\Varians\Create::class)->name('admin.page.varians.create');
        Route::get('/{id}/edit', \App\Livewire\Admin\Page\Varians\Edit::class)->name('admin.page.varians.edit');
    });

    Route::get('admin/orders', \App\Livewire\Admin\Page\Order\ManagementOrders::class)->name('orders.index');

    // FAQs
    Route::prefix('admin/faqs')->group(function () {
        Route::get('/', \App\Livewire\Admin\Page\Faq\Index::class)->name('admin.faqs.index');
        Route::get('/create', \App\Livewire\Admin\Page\Faq\Create::class)->name('admin.faqs.create');
        Route::get('/{faq}/edit', \App\Livewire\Admin\Page\Faq\Edit::class)->name('admin.faqs.edit');
    });
});

Route::middleware(['auth','admin'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');
});

require __DIR__.'/auth.php';
