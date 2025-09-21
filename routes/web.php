<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'admin'])
    ->name('dashboard');

Route::view('dashboard/customers', 'dashboard.customers')
    ->middleware(['auth', 'verified', 'customers'])
    ->name('dashboard.customers');

Route::view('admin/categories','livewire.admin.page.categories')
    ->middleware('auth', 'verified', 'admin')
    ->name('categories');

Route::view('admin/products', 'livewire.admin.page.products')
    ->middleware(['auth', 'verified', 'admin'])
    ->name('products');
// use App\Livewire\Admin\Page\ProductsPage;

// Route::middleware(['auth', 'verified', 'admin'])->group(function () {
//     Route::get('livewire.admin.page.products', ProductsPage::class)->name('products');
// });

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');
});

require __DIR__.'/auth.php';
