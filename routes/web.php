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
    
    // 1. Laporan Pendapatan (Bisa diakses Admin & Owner)
    Route::middleware('role:admin,owner')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
    });

    // 2. Akses Operasional (Hanya Admin & Employee)
    Route::middleware('role:admin,employee')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
        Route::resource('services', \App\Http\Controllers\ServiceController::class)->except(['create', 'show', 'edit']);
        Route::resource('equipments', \App\Http\Controllers\EquipmentController::class)->except(['create', 'show', 'edit']);
        Route::resource('customers', \App\Http\Controllers\CustomerController::class)->except(['create', 'show', 'edit']);

        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');

        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::put('/products/{id}/stock', [ProductController::class, 'updateStock'])->name('products.stock');
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');

        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
        Route::get('/transactions/{id}/print', [TransactionController::class, 'print'])->name('transactions.print');
        
        Route::get('/stock-logs', [\App\Http\Controllers\StockLogController::class, 'index'])->name('stock-logs.index');
        Route::post('/stock-logs', [\App\Http\Controllers\StockLogController::class, 'store'])->name('stock-logs.store');

        Route::get('/payrolls', [PayrollController::class, 'index'])->name('payrolls.index');
        Route::post('/payrolls', [PayrollController::class, 'store'])->name('payrolls.store');
        Route::delete('/payrolls/{id}', [PayrollController::class, 'destroy'])->name('payrolls.destroy');
        Route::get('/payrolls/{id}/print', [PayrollController::class, 'print'])->name('payrolls.print');
        
        Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::delete('/expenses/{id}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
        
        Route::resource('bookings', \App\Http\Controllers\BookingController::class)->except(['create', 'show', 'edit', 'update']);
        Route::patch('/bookings/{id}/status', [\App\Http\Controllers\BookingController::class, 'updateStatus'])->name('bookings.status');

        Route::get('/service-reports', [ServiceReportController::class, 'index'])->name('service-reports.index');
        Route::post('/service-reports', [\App\Http\Controllers\ServiceReportController::class, 'store'])->name('service-reports.store');
        Route::post('/service-reports/store-booking', [\App\Http\Controllers\ServiceReportController::class, 'storeFromBooking'])->name('service-reports.storeFromBooking');
        Route::delete('/service-reports/{id}', [\App\Http\Controllers\ServiceReportController::class, 'destroy'])->name('service-reports.destroy');
        Route::get('/api/employee/pending-tasks', [\App\Http\Controllers\ServiceReportController::class, 'pendingTasksApi'])->name('api.pending-tasks');
        Route::get('/api/employee/service-reports', [\App\Http\Controllers\ServiceReportController::class, 'employeeReportsApi'])->name('api.employee.service-reports');
        
        Route::get('/api/notifications', [DashboardController::class, 'notificationsApi'])->name('api.notifications');

        Route::get('/my-schedule', [ScheduleController::class, 'mySchedule'])->name('schedules.my');
    });

    // 3. KHUSUS ADMIN
    Route::middleware('role:admin')->group(function () {
        Route::get('/api/admin/service-reports', [\App\Http\Controllers\ServiceReportController::class, 'adminReportsApi'])->name('api.admin.service-reports');
        Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
        Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
        Route::delete('/schedules/{id}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
        Route::post('/schedules/reset', [ScheduleController::class, 'destroyMonth'])->name('schedules.reset');

        Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);

        Route::patch('/service-reports/{id}/verify', [ServiceReportController::class, 'verify'])->name('service-reports.verify');
    });

    
});

require __DIR__.'/auth.php';