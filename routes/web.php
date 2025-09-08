<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\CategoryController;

// Admin Controllers
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\Admin\ShelfController as AdminShelfController;

// ====================
// Halaman utama (user)
// ====================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Buku (user)
Route::get('/books', [BookController::class, 'index'])->name('books.index');      // list/search/filter
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show'); // detail + form pinjam

// Peminjaman (user)
Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');

// Kategori (user)
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

// Auth (Breeze)
require __DIR__ . '/auth.php';

// ====================
// Admin area (butuh login + role admin)
// ====================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('shelves', AdminShelfController::class);
        Route::resource('books', AdminBookController::class);
        Route::resource('loans', AdminLoanController::class)->only(['index', 'update', 'destroy']);

        // aksi pengembalian buku
        Route::post('loans/{loan}/return', [AdminLoanController::class, 'return'])->name('loans.return');
    });


// Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {
//     Route::view('/', 'admin.dashboard')->name('dashboard');

//     Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
//     Route::resource('shelves',    \App\Http\Controllers\Admin\ShelfController::class);
//     Route::resource('books',      \App\Http\Controllers\Admin\BookController::class);
//     Route::resource('loans',      \App\Http\Controllers\Admin\LoanController::class)->only(['index','update','destroy']);

//     // aksi pengembalian buku
//     Route::post('loans/{loan}/return', [\App\Http\Controllers\Admin\LoanController::class,'return'])->name('loans.return');
// });




// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// require __DIR__.'/auth.php';


