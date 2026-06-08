<?php

use App\Http\Controllers\AdminRentalController;
use App\Http\Controllers\CampingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

// 2. MODIFIKASI DASHBOARD BREEZE: Alihkan halaman otomatis sesuai role setelah login sukses
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('catalog');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 1. Route Khusus Customer (Harus Login & Role-nya 'user')
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/catalog', [RentalController::class, 'index'])->name('catalog');
    Route::post('/cart/add/{id}', [RentalController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [RentalController::class, 'cart'])->name('cart.show');
    Route::post('/checkout', [RentalController::class, 'checkout'])->name('cart.checkout');
    Route::post('/cart/cancel', [RentalController::class, 'cancelCart'])->name('cart.cancel');
    Route::get('/my-rentals', [RentalController::class, 'myRentals'])->name('my-rentals');
});

// 2. Route Khusus Admin (Harus Login & Role-nya 'admin')
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Jalur Manajemen Transaksi & Laporan Admin (AdminRentalController)
    Route::get('/admin/dashboard', [AdminRentalController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/booking/{id}/status/{status}', [AdminRentalController::class, 'updateStatus'])->name('admin.status.update');
    Route::get('/admin/report', [AdminRentalController::class, 'report'])->name('admin.report');

    // 3. TAMBAHAN CRUD: Route Master Alat Camping (Mengarah ke CampingController)
    Route::get('/admin/camping', [CampingController::class, 'index'])->name('admin.camping.index');
    Route::get('/admin/camping/create', [CampingController::class, 'create'])->name('admin.camping.create');
    Route::post('/admin/camping/store', [CampingController::class, 'store'])->name('admin.camping.store');
    Route::get('/admin/camping/{id}/edit', [CampingController::class, 'edit'])->name('admin.camping.edit');
    Route::post('/admin/camping/{id}/update', [CampingController::class, 'update'])->name('admin.camping.update');
    Route::delete('/admin/camping/{id}/delete', [CampingController::class, 'destroy'])->name('admin.camping.delete');
});

require __DIR__.'/auth.php';