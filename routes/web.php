<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BorrowController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ✅ Landing Page
Route::get('/', [HomeController::class, 'index'])->name('beranda');

// ✅ Detail Buku (Public)
Route::get('/buku/{book}', [HomeController::class, 'show'])->name('buku.show');


// ✅ Semua fitur setelah login
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // =========================
    // 📚 BUKU
    // =========================
    Route::post('/books/import', [BookController::class, 'import'])->name('books.import');
    Route::resource('books', BookController::class);

    // =========================
    // 👨‍🎓 SISWA
    // =========================
    Route::post('/students/import', [StudentController::class, 'import'])->name('students.import');
    Route::resource('students', StudentController::class);

    // =========================
    // 📖 PEMINJAMAN
    // =========================
    Route::get('/borrows/export/pdf', [BorrowController::class, 'exportPdf'])->name('borrows.pdf');
    Route::get('/borrows/export/excel', [BorrowController::class, 'exportExcel'])->name('borrows.excel');
    Route::resource('borrows', BorrowController::class);
});


// ✅ Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';