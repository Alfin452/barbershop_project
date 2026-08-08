<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    private function getFilteredData(Request $request)
    {
        $tab = $request->query('tab', $request->query('type', 'omzet'));
        $data = [];

        if ($tab === 'omzet') {
            $startDate = $request->query('start_date', Carbon::now()->subMonths(5)->startOfMonth()->toDateString());
            $endDate = $request->query('end_date', Carbon::now()->endOfMonth()->toDateString());
            $diffDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate));
            
            $isDaily = $diffDays <= 60;
            $format = $isDaily ? "%Y-%m-%d" : "%Y-%m";
            
            $summary = Transaction::select(
                DB::raw("DATE_FORMAT(created_at, '$format') as period"),
                DB::raw('SUM(total_amount) as total_revenue'),
                DB::raw('COUNT(*) as total_transactions')
            )
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupBy('period')
            ->orderBy('period', 'desc')
            ->get();

            $data = Transaction::with(['customer', 'user', 'items.service', 'items.product'])
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            return compact('tab', 'data', 'summary', 'startDate', 'endDate', 'isDaily');
        } 
        
        elseif ($tab === 'kinerja') {
            $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
            $endDate = $request->query('end_date', Carbon::now()->endOfMonth()->toDateString());

            $summary = \App\Models\ServiceReport::select('user_id', DB::raw('COUNT(*) as total_services'), DB::raw('SUM(price) as total_generated'))
                ->with('user')
                ->where('status', 'verified')
                ->whereBetween('verified_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->groupBy('user_id')
                ->orderBy('total_generated', 'desc')
                ->get();
                
            $data = \App\Models\ServiceReport::with(['user', 'service', 'booking.customer'])
                ->where('status', 'verified')
                ->whereBetween('verified_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->orderBy('verified_at', 'desc')
                ->get()
                ->groupBy('user_id');
                
            return compact('tab', 'data', 'summary', 'startDate', 'endDate');
        } 
        
        elseif ($tab === 'stok') {
            $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
            $endDate = $request->query('end_date', Carbon::now()->endOfMonth()->toDateString());
            $status = $request->query('stock_status', 'semua');
            $sort = $request->query('sort_by', 'lowest');
            
            $products = Product::where('type', 'goods')->get();

            // Dapatkan stok awal secara efisien (hanya id log terakhir per barang sebelum start_date)
            $latestLogIds = \App\Models\StockLog::select(DB::raw('MAX(id) as id'))
                ->where('created_at', '<', $startDate . ' 00:00:00')
                ->groupBy('product_id')
                ->pluck('id');

            // Ambil data log aktual berdasarkan ID terakhir tersebut
            $logsBefore = \App\Models\StockLog::whereIn('id', $latestLogIds)
                ->get()
                ->keyBy('product_id');

            // Dapatkan mutasi stok dalam rentang waktu terpilih
            $movements = \App\Models\StockLog::select('product_id', 'type', DB::raw('SUM(qty) as total'))
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->groupBy('product_id', 'type')
                ->get();

            $movementsMapped = [];
            foreach ($movements as $m) {
                $movementsMapped[$m->product_id][$m->type] = $m->total;
            }

            $data = collect();
            foreach ($products as $p) {
                $opening = isset($logsBefore[$p->id]) ? $logsBefore[$p->id]->current_stock : 0;
                $in = $movementsMapped[$p->id]['in'] ?? 0;
                $out = $movementsMapped[$p->id]['out'] ?? 0;
                $closing = $opening + $in - $out;

                // Terapkan Filter Status pada Stok Akhir
                if ($status === 'menipis' && ($closing < 1 || $closing > 5)) continue;
                if ($status === 'habis' && $closing > 0) continue;

                $p->opening_stock = $opening;
                $p->in_stock = $in;
                $p->out_stock = $out;
                $p->closing_stock = $closing;

                $data->push($p);
            }

            // Terapkan Pengurutan
            if ($sort === 'lowest') {
                $data = $data->sortBy('closing_stock')->values();
            } elseif ($sort === 'highest') {
                $data = $data->sortByDesc('closing_stock')->values();
            } elseif ($sort === 'name') {
                $data = $data->sortBy('name')->values();
            }

            return compact('tab', 'data', 'status', 'sort', 'startDate', 'endDate');
        }

        elseif ($tab === 'top_services') {
            $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
            $endDate = $request->query('end_date', Carbon::now()->endOfMonth()->toDateString());

            $data = \App\Models\TransactionItem::select('service_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(price * qty) as total_revenue'))
                ->whereNotNull('service_id')
                ->whereHas('transaction', function($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                })
                ->with('service')
                ->groupBy('service_id')
                ->orderBy('total_revenue', 'desc')
                ->get();
            return compact('tab', 'data', 'startDate', 'endDate');
        }

        elseif ($tab === 'top_customers') {
            $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
            $endDate = $request->query('end_date', Carbon::now()->endOfMonth()->toDateString());

            $data = Transaction::select('customer_id', DB::raw('COUNT(*) as total_visits'), DB::raw('SUM(total_amount) as total_spent'))
                ->whereNotNull('customer_id')
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->with('customer')
                ->groupBy('customer_id')
                ->orderBy('total_spent', 'desc')
                ->get();
            return compact('tab', 'data', 'startDate', 'endDate');
        }

        elseif ($tab === 'busiest_days') {
            $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
            $endDate = $request->query('end_date', Carbon::now()->endOfMonth()->toDateString());

            $data = Transaction::select(
                    DB::raw('DAYNAME(created_at) as day_name'), 
                    DB::raw('DAYOFWEEK(created_at) as day_num'), 
                    DB::raw('COUNT(*) as total_visits'), 
                    DB::raw('SUM(total_amount) as total_revenue')
                )
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->groupBy('day_name', 'day_num')
                ->orderBy('day_num')
                ->get();
            return compact('tab', 'data', 'startDate', 'endDate');
        }

        elseif ($tab === 'stock_movement') {
            $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
            $endDate = $request->query('end_date', Carbon::now()->endOfMonth()->toDateString());

            $data = \App\Models\StockLog::select('product_id', 
                    DB::raw("SUM(CASE WHEN type='in' THEN qty ELSE 0 END) as total_in"), 
                    DB::raw("SUM(CASE WHEN type='out' THEN qty ELSE 0 END) as total_out")
                )
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->with('product')
                ->groupBy('product_id')
                ->get();
            return compact('tab', 'data', 'startDate', 'endDate');
        }

        elseif ($tab === 'equipment_assets') {
            $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
            $endDate = $request->query('end_date', Carbon::now()->endOfMonth()->toDateString());

            $summary = \App\Models\Equipment::select('condition', DB::raw('SUM(qty) as total_qty'))
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->groupBy('condition')
                ->get();

            $data = \App\Models\Equipment::with('category')->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->orderBy('created_at', 'desc')
                ->get();

            return compact('tab', 'data', 'summary', 'startDate', 'endDate');
        }



        elseif ($tab === 'profit_loss') {
            $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->toDateString());
            $endDate = $request->query('end_date', Carbon::now()->endOfMonth()->toDateString());

            $revenueTransactions = Transaction::with('customer')
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->orderBy('created_at', 'desc')
                ->get();

            $expenseList = \App\Models\Expense::whereBetween('date', [$startDate, $endDate])
                ->orderBy('date', 'desc')
                ->get();

            $revenue = $revenueTransactions->sum('total_amount');
            $expense = $expenseList->sum('amount');
            
            $data = [
                'revenue' => $revenue,
                'expense' => $expense,
                'profit' => $revenue - $expense,
                'revenue_details' => $revenueTransactions,
                'expense_details' => $expenseList,
            ];
            
            return compact('tab', 'data', 'startDate', 'endDate');
        }

        return compact('tab', 'data');
    }

    public function index(Request $request)
    {
        $filtered = $this->getFilteredData($request);
        return view('reports.index', $filtered);
    }

    public function print(Request $request)
    {
        $filtered = $this->getFilteredData($request);
        $setting = Setting::first();
        $tab = $filtered['tab'];
        $data = $filtered['data'];

        if ($tab === 'omzet') {
            return view('reports.pdf.omzet', array_merge($filtered, compact('setting')));
        } elseif ($tab === 'kinerja') {
            return view('reports.pdf.kinerja', array_merge($filtered, compact('setting')));
        } elseif ($tab === 'stok') {
            return view('reports.pdf.stok', array_merge($filtered, compact('setting')));
        } elseif ($tab === 'top_services') {
            return view('reports.pdf.top_services', array_merge($filtered, compact('setting')));
        } elseif ($tab === 'top_customers') {
            return view('reports.pdf.top_customers', array_merge($filtered, compact('setting')));
        } elseif ($tab === 'busiest_days') {
            return view('reports.pdf.busiest_days', array_merge($filtered, compact('setting')));
        } elseif ($tab === 'stock_movement') {
            return view('reports.pdf.stock_movement', array_merge($filtered, compact('setting')));
        } elseif ($tab === 'equipment_assets') {
            return view('reports.pdf.equipment_assets', array_merge($filtered, compact('setting')));
        } elseif ($tab === 'profit_loss') {
            return view('reports.pdf.profit_loss', array_merge($filtered, compact('setting')));
        }

        return back();
    }
}
