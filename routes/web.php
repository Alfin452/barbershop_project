<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController; // <--- Tambah ini di paling atas
use App\Http\Controllers\ProductController; // <--- Jangan lupa import ini di atas
use App\Http\Controllers\TransactionController; // <--- Import di atas
use App\Http\Controllers\PayrollController; // <--- Import ini
use App\Http\Controllers\ScheduleController; // <--- Import di atas
use App\Http\Controllers\UserController; // <--- Import di paling atas
use App\Http\Controllers\DashboardController; // <--- Import di atas
use App\Http\Controllers\ReportController; 
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ServiceReportController;

Route::get('/live-bookings', [\App\Http\Controllers\BookingController::class, 'liveBookings'])->name('bookings.live');

Route::view('/', 'welcome');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
// Grup Route yang perlu Login
Route::middleware(['auth', 'verified'])->group(function () {
    
    // 1. Dashboard (Bisa diakses Admin & Karyawan)
    // Master Data - Kategori
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

    // Master Data - Layanan
    Route::resource('services', \App\Http\Controllers\ServiceController::class)->except(['create', 'show', 'edit']);

    // Master Data - Alat/Aset
    Route::resource('equipments', \App\Http\Controllers\EquipmentController::class)->except(['create', 'show', 'edit']);

    // Master Data - Pelanggan (CRM)
    Route::resource('customers', \App\Http\Controllers\CustomerController::class)->except(['create', 'show', 'edit']);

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

    // 4. Menu Transaksi / Kasir & Stok
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/{id}/print', [TransactionController::class, 'print'])->name('transactions.print');
    
    Route::get('/stock-logs', [\App\Http\Controllers\StockLogController::class, 'index'])->name('stock-logs.index');
    Route::post('/stock-logs', [\App\Http\Controllers\StockLogController::class, 'store'])->name('stock-logs.store');

    // 5. Menu Gaji (Payroll)
    Route::get('/payrolls', [PayrollController::class, 'index'])->name('payrolls.index');
    Route::post('/payrolls', [PayrollController::class, 'store'])->name('payrolls.store');
    Route::delete('/payrolls/{id}', [PayrollController::class, 'destroy'])->name('payrolls.destroy');
    Route::get('/payrolls/{id}/print', [PayrollController::class, 'print'])->name('payrolls.print');
    
    // 6. Menu Pengeluaran Operasional
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('/expenses/{id}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    
    // 7. Menu Bookings (Reservasi)
    Route::resource('bookings', \App\Http\Controllers\BookingController::class)->except(['create', 'show', 'edit', 'update']);
    Route::patch('/bookings/{id}/status', [\App\Http\Controllers\BookingController::class, 'updateStatus'])->name('bookings.status');

    // 8. Menu Input Kinerja (Service Reports)
    Route::get('/service-reports', [ServiceReportController::class, 'index'])->name('service-reports.index');
    Route::post('/service-reports', [\App\Http\Controllers\ServiceReportController::class, 'store'])->name('service-reports.store');
    Route::post('/service-reports/store-booking', [\App\Http\Controllers\ServiceReportController::class, 'storeFromBooking'])->name('service-reports.storeFromBooking');
    Route::delete('/service-reports/{id}', [\App\Http\Controllers\ServiceReportController::class, 'destroy'])->name('service-reports.destroy');
    Route::get('/api/employee/pending-tasks', [\App\Http\Controllers\ServiceReportController::class, 'pendingTasksApi'])->name('api.pending-tasks');
    
    // Notification Polling Route
    Route::get('/api/notifications', [DashboardController::class, 'notificationsApi'])->name('api.notifications');

    // 9. Jadwal Karyawan (Hanya Lihat)
    Route::get('/my-schedule', [ScheduleController::class, 'mySchedule'])->name('schedules.my');

    // KHUSUS ADMIN (Hanya Bos yang bisa akses ini)
    Route::middleware('role:admin')->group(function () {
        Route::get('/api/admin/service-reports', [\App\Http\Controllers\ServiceReportController::class, 'adminReportsApi'])->name('api.admin.service-reports');
        // Contoh: Menu Kelola Jadwal
        Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
        Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
        Route::delete('/schedules/{id}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
        Route::post('/schedules/reset', [ScheduleController::class, 'destroyMonth'])->name('schedules.reset');

        Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);

        Route::patch('/service-reports/{id}/verify', [ServiceReportController::class, 'verify'])->name('service-reports.verify');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print'); // Route Print Baru
    });

    
});

require __DIR__.'/auth.php';