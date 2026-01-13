<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // 1. TAMPILKAN DATA DI LAYAR (INDEX)
    public function index()
    {
        // Data 1: Omzet
        $revenueReport = Transaction::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('SUM(total_amount) as total_revenue'),
            DB::raw('COUNT(*) as total_transactions')
        )->groupBy('month')->orderBy('month', 'desc')->limit(6)->get();

        // Data 2: Kinerja
        $topEmployees = Transaction::select('user_id', DB::raw('COUNT(*) as total_services'), DB::raw('SUM(total_amount) as total_generated'))
            ->with('user')->groupBy('user_id')->orderBy('total_generated', 'desc')->take(5)->get();

        // Data 3: Stok
        $stockReport = Product::where('type', 'goods')->orderBy('stock', 'asc')->take(10)->get();

        // Data 4: Gaji
        $payrollReport = Payroll::select('month', DB::raw('SUM(amount) as total_expense'), DB::raw('COUNT(*) as total_employees_paid'))
            ->groupBy('month')->orderBy('month', 'desc')->get();

        // Data 5: Absensi
        $attendanceReport = User::where('role', 'employee')
            ->withCount(['attendances' => function ($query) {
                $query->whereMonth('created_at', now()->month);
            }])->get();

        return view('reports.index', compact('revenueReport', 'topEmployees', 'stockReport', 'payrollReport', 'attendanceReport'));
    }

    // 2. CETAK PDF (SATU BLADE KHUSUS UNTUK SATU REPORT)
    public function print(Request $request)
    {
        $type = $request->query('type'); // Ambil parameter ?type=...
        $setting = Setting::first();

        switch ($type) {
            case 'omzet':
                $data = Transaction::select(
                    DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                    DB::raw('SUM(total_amount) as total_revenue'),
                    DB::raw('COUNT(*) as total_transactions')
                )->groupBy('month')->orderBy('month', 'desc')->get();

                return view('reports.pdf.omzet', compact('data', 'setting'));

            case 'kinerja':
                $data = Transaction::select('user_id', DB::raw('COUNT(*) as total_services'), DB::raw('SUM(total_amount) as total_generated'))
                    ->with('user')->groupBy('user_id')->orderBy('total_generated', 'desc')->get();

                return view('reports.pdf.kinerja', compact('data', 'setting'));

            case 'stok':
                $data = Product::where('type', 'goods')->orderBy('stock', 'asc')->get();
                return view('reports.pdf.stok', compact('data', 'setting'));

            case 'gaji':
                $data = Payroll::select('month', DB::raw('SUM(amount) as total_expense'), DB::raw('COUNT(*) as total_employees_paid'))
                    ->groupBy('month')->orderBy('month', 'desc')->get();
                return view('reports.pdf.gaji', compact('data', 'setting'));

            case 'absensi':
                $data = User::where('role', 'employee')
                    ->withCount(['attendances' => function ($query) {
                        $query->whereMonth('created_at', now()->month);
                    }])->get();
                return view('reports.pdf.absensi', compact('data', 'setting'));

            default:
                return back();
        }
    }
}
