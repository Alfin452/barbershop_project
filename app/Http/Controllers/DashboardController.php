<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data Ringkasan Hari Ini
        $today = Carbon::today();

        // Omzet Hari Ini
        $todayIncome = Transaction::whereDate('created_at', $today)->sum('total_amount');

        // Transaksi Hari Ini (Jumlah Struk)
        $todayTransactionCount = Transaction::whereDate('created_at', $today)->count();

        // Karyawan Hadir Hari Ini (PERBAIKAN DI SINI)
        // Kita cukup menghitung jumlah data absensi hari ini.
        $presentEmployees = Attendance::whereDate('created_at', $today)->count();

        // Total Karyawan Aktif
        $totalEmployees = User::where('role', 'employee')->count();

        // 2. Notifikasi Stok Menipis (Kurang dari 5)
        $lowStocks = Product::where('type', 'goods')
            ->where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->take(5) // Ambil 5 teratas
            ->get();

        // 3. Transaksi Terbaru (5 Terakhir)
        $recentTransactions = Transaction::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'todayIncome',
            'todayTransactionCount',
            'presentEmployees',
            'totalEmployees',
            'lowStocks',
            'recentTransactions'
        ));
    }
}
