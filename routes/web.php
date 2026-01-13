<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController; // <--- Tambah ini di paling atas
use App\Http\Controllers\ProductController; // <--- Jangan lupa import ini di atas
use App\Http\Controllers\TransactionController; // <--- Import di atas
use App\Http\Controllers\PayrollController; // <--- Import ini
use App\Http\Controllers\ScheduleController; // <--- Import di atas
use App\Http\Controllers\UserController; // <--- Import di paling atas
use App\Http\Controllers\DashboardController; // <--- Import di atas
use App\Http\Controllers\ReportController; // <--- Import di atas

Route::view('/', 'welcome');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
// Grup Route yang perlu Login
Route::middleware(['auth', 'verified'])->group(function () {
    
    // 1. Dashboard (Bisa diakses Admin & Karyawan)
    // 2. Menu Absensi
    // Nanti kita buat controller: AttendanceController
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');

    // 3. Menu Stok Barang (Product)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{id}/stock', [ProductController::class, 'updateStock'])->name('products.stock');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');

    // 4. Menu Transaksi / Kasir
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/{id}/print', [TransactionController::class, 'print'])->name('transactions.print');

    // 5. Menu Gaji (Payroll)
    Route::get('/payrolls', [PayrollController::class, 'index'])->name('payrolls.index');
    Route::post('/payrolls', [PayrollController::class, 'store'])->name('payrolls.store');
    Route::delete('/payrolls/{id}', [PayrollController::class, 'destroy'])->name('payrolls.destroy');
    Route::get('/payrolls/{id}/print', [PayrollController::class, 'print'])->name('payrolls.print');
    
    // KHUSUS ADMIN (Hanya Bos yang bisa akses ini)
    Route::middleware('role:admin')->group(function () {
        // Contoh: Menu Kelola Jadwal
        Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
        Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
        Route::delete('/schedules/{id}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
        Route::post('/schedules/reset', [ScheduleController::class, 'destroyMonth'])->name('schedules.reset');

        Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print'); // Route Print Baru
    });

    
});

require __DIR__.'/auth.php';