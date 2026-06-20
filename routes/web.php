<?php

use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Rute yang hanya bisa diakses JIKA SUDAH LOGIN
Route::middleware('auth')->group(function () {
    // Jika user sudah login mengakses http://127.0.0.1:8000/, langsung dilempar ke dashboard
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [TransactionController::class, 'dashboard'])->name('dashboard');
    Route::get('/jurnal', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/jurnal', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/jurnal/export-csv', [TransactionController::class, 'exportCsv'])->name('transactions.export_csv');

    // ==========================================
    // TAMBAHAN RUTE BARU (EDIT, UPDATE, DESTROY)
    // ==========================================
    // 1. Rute untuk menampilkan halaman edit transaksi
    Route::get('/jurnal/{id}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
    
    // 2. Rute untuk menyimpan perubahan dari halaman edit
    Route::put('/jurnal/{id}', [TransactionController::class, 'update'])->name('transactions.update');
    
    // 3. Rute untuk menghapus data transaksi
    Route::delete('/jurnal/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
});

// FIX ALERT: Rute robots.txt buatan agar melewati Middleware SecurityHeaders global
// Diletakkan di luar 'auth' agar ZAP/crawler bisa membacanya dengan aman
Route::get('/robots.txt', function () {
    return response("User-agent: *\nDisallow:", 200)
            ->header('Content-Type', 'text/plain');
});

// Mengaktifkan kembali rute login/logout bawaan Laravel
require __DIR__.'/auth.php';