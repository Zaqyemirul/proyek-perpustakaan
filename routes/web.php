<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublisherController; // PASTIKAN INI ADA

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [BookController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

// GRUP UNTUK SEMUA HAL YANG MEMBUTUHKAN LOGIN
Route::middleware('auth')->group(function () {
    // Route untuk profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route untuk aksi meminjam dan mengembalikan buku
    Route::post('/books/{book}/borrow', [BookController::class, 'borrow'])->name('books.borrow');
    Route::post('/loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');

    // GRUP UNTUK RUTE KHUSUS ADMIN
    Route::middleware('admin')->group(function () {
        // CRUD Buku
        Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
        Route::post('/books', [BookController::class, 'store'])->name('books.store');
        Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
        Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
        Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

        // CRUD Penerbit (INI YANG HILANG DARI KODEMU)
        Route::resource('publishers', PublisherController::class);

        // Daftar Peminjaman
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    });
});

require __DIR__.'/auth.php';