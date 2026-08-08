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

    public function notificationsApi()
    {
        if (\Illuminate\Support\Facades\Auth::user()->role === 'admin') {
            $count = \App\Models\ServiceReport::where('status', 'pending')->count();
            $items = \App\Models\ServiceReport::with('user')->where('status', 'pending')->orderBy('created_at', 'desc')->take(5)->get()->map(function($item) {
                return [
                    'title' => ($item->user->name ?? 'Karyawan') . ' menyelesaikan tugas',
                    'subtitle' => 'Rp ' . number_format($item->price, 0, ',', '.') . ' - Menunggu',
                    'time' => $item->created_at->diffForHumans(),
                    'url' => route('service-reports.index')
                ];
            });
        } else {
            $count = \App\Models\Booking::where('user_id', \Illuminate\Support\Facades\Auth::id())
                ->where('status', 'pending')
                ->whereDate('booking_time', '>=', now()->timezone('Asia/Makassar')->toDateString())
                ->count();
            $items = \App\Models\Booking::where('user_id', \Illuminate\Support\Facades\Auth::id())
                ->where('status', 'pending')
                ->whereDate('booking_time', '>=', now()->timezone('Asia/Makassar')->toDateString())
                ->orderBy('booking_time', 'asc')
                ->take(5)
                ->get()->map(function($item) {
                    return [
                        'title' => 'Booking: ' . $item->customer_name,
                        'subtitle' => \Carbon\Carbon::parse($item->booking_time)->timezone('Asia/Makassar')->translatedFormat('d M Y, H:i') . ' WITA',
                        'time' => $item->created_at->diffForHumans(),
                        'url' => route('service-reports.index')
                    ];
                });
        }
        
        return response()->json([
            'count' => $count,
            'items' => $items
        ]);
    }
}
