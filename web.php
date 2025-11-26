<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Redirect dashboard ke products (opsional, untuk kenyamanan)
Route::get('/dashboard', function () {
    return redirect()->route('products.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Middleware Auth untuk melindungi halaman admin 
Route::middleware('auth')->group(function () {
    // Route Resource untuk Produk
    // Ini otomatis membuat route: GET /products (index), GET /products/create, POST /products, dll.
    Route::resource('products', ProductController::class);
    
    // Profile routes bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php'; // Ini memuat route /login, /register, /logout [cite: 46]
