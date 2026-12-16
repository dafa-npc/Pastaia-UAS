<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

// ===== Halaman Publik (tanpa login) =====
Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/tentang', [KatalogController::class, 'about'])->name('about');
Route::get('/menu/{menu}', [KatalogController::class, 'show'])->name('katalog.show');

// ===== Autentikasi =====
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===== Halaman Admin (wajib login) =====
Route::middleware('auth')->prefix('admin')->group(function () {
    // Route export harus berada SEBELUM resource agar tidak dianggap sebagai {menu}
    Route::get('menus/export-pdf', [MenuController::class, 'exportPdf'])->name('menus.export-pdf');
    Route::resource('menus', MenuController::class);
});

Route::get('/storage/{path}', function ($path) {
    $file = storage_path('app/public/' . $path);
    if (!file_exists($file)) {
        abort(404);
    }
    return response()->file($file);
})->where('path', '.*');