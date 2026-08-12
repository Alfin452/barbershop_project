<?php

namespace App\Http\Controllers;

use App\Models\ServiceReport;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceReportController extends Controller
{
    private function buildReportQuery(Request $request, $userId = null)
    {
        $query = ServiceReport::with(['user', 'booking', 'service', 'verifier']);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->whereHas('user', function ($q2) use ($searchTerm) {
                    $q2->where('name', 'like', "%{$searchTerm}%");
                })
                ->orWhereHas('booking', function ($q2) use ($searchTerm) {
                    $q2->where('customer_name', 'like', "%{$searchTerm}%");
                })
                ->orWhereHas('service', function ($q2) use ($searchTerm) {
                    $q2->where('name', 'like', "%{$searchTerm}%");
                });
            });
        }

        return $query;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $pending_bookings = collect();
        
        if ($user->role === 'admin') {
            $reports = $this->buildReportQuery($request)->orderBy('created_at', 'desc')->take(100)->get();
        } else {
            $reports = $this->buildReportQuery($request, $user->id)
                ->orderBy('created_at', 'desc')
                ->take(100)
                ->get();
                
            $pending_bookings = \App\Models\Booking::where('user_id', $user->id)
                ->where('status', 'pending')
                ->orderBy('booking_time', 'asc')
                ->get();
        }
        
        $services = Service::all();
        $products = \App\Models\Product::all();

        return view('service_reports.index', compact('reports', 'services', 'products', 'pending_bookings'));
    }

    public function pendingTasksApi()
    {
        $user = Auth::user();
        if ($user->role === 'admin') return response()->json(['html' => '', 'count' => 0]);

        $pending_bookings = \App\Models\Booking::where('user_id', $user->id)
            ->where('status', 'pending')
            ->orderBy('booking_time', 'asc')
            ->get();

        $html = view('service_reports._pending_tasks', compact('pending_bookings'))->render();
        return response()->json(['html' => $html, 'count' => $pending_bookings->count()]);
    }

    public function adminReportsApi(Request $request)
    {
        if (Auth::user()->role !== 'admin') return response()->json(['html' => '']);
        
        $reports = $this->buildReportQuery($request)->orderBy('created_at', 'desc')->take(100)->get();
        
        $html = view('service_reports._admin_reports_table', compact('reports'))->render();
        return response()->json(['html' => $html]);
    }

    public function employeeReportsApi(Request $request)
    {
        $user = Auth::user();
        $reports = $this->buildReportQuery($request, $user->id)->orderBy('created_at', 'desc')->take(100)->get();
        
        $html = view('service_reports._admin_reports_table', compact('reports'))->render();
        return response()->json(['html' => $html]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
        ]);

        $service = Service::findOrFail($request->service_id);

        ServiceReport::create([
            'user_id' => Auth::id(),
            'service_id' => $service->id,
            'price' => $service->price,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Laporan pekerjaan berhasil dikirim dan menunggu verifikasi.');
    }

    public function storeFromBooking(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
        ]);

        $booking = \App\Models\Booking::findOrFail($request->booking_id);

        if ($booking->user_id !== Auth::id() || $booking->status !== 'pending') {
            abort(403, 'Tugas tidak valid atau sudah diselesaikan.');
        }

        // Validasi waktu: tidak bisa diselesaikan jika belum harinya di WITA (Asia/Makassar)
        $bookingDate = \Carbon\Carbon::parse($booking->booking_time)->timezone('Asia/Makassar')->startOfDay();
        $today = now()->timezone('Asia/Makassar')->startOfDay();

        if ($bookingDate->greaterThan($today)) {
            abort(403, 'Tugas ini belum bisa diselesaikan karena belum mencapai hari jadwalnya (WITA).');
        }

        $services = is_array($booking->services) ? $booking->services : [];
        if (count($services) == 0 && !empty($booking->service_id)) {
            $services = [$booking->service_id];
        }
        
        $products = is_array($booking->products) ? $booking->products : [];

        // Hitung total harga dan cari primary service
        $totalPrice = 0;
        $primaryServiceId = null;

        foreach ($services as $serviceId) {
            $service = \App\Models\Service::find($serviceId);
            if ($service) {
                if (!$primaryServiceId) $primaryServiceId = $service->id;
                $totalPrice += $service->price;
            }
        }
        
        foreach ($products as $productId) {
            $product = \App\Models\Product::find($productId);
            if ($product) {
                $totalPrice += $product->price;
            }
        }

        // Buat 1 laporan paket untuk seluruh booking
        ServiceReport::create([
            'user_id' => Auth::id(),
            'service_id' => $primaryServiceId,
            'booking_id' => $booking->id,
            'price' => $totalPrice,
            'status' => 'pending'
        ]);

        $booking->update(['status' => 'completed']);

        return back()->with('success', 'Pekerjaan berhasil diselesaikan dan menunggu verifikasi Admin.');
    }

    public function verify(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:verified,rejected'
        ]);

        $report = ServiceReport::with('booking')->findOrFail($id);
        $report->update([
            'status' => $request->status,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        // Automasi Transaksi & Stok jika disetujui dan berasal dari Booking
        if ($request->status === 'verified' && $report->booking) {
            $booking = $report->booking;
            
            // Cek apakah transaksi untuk booking ini sudah dibuat
            // Jika ada beberapa service dalam 1 booking, kita pastikan transaksi cuma dibuat 1 kali
            $existingTx = \App\Models\Transaction::where('booking_id', $booking->id)->first();
            
            if (!$existingTx) {
                $totalAmount = 0;
                $itemsToInsert = [];

                // 1. Masukkan Layanan
                $services = is_array($booking->services) ? $booking->services : [];
                if (count($services) == 0 && !empty($booking->service_id)) {
                    $services = [$booking->service_id];
                }
                
                foreach ($services as $svcId) {
                    $svc = \App\Models\Service::find($svcId);
                    if ($svc) {
                        $totalAmount += $svc->price;
                        $itemsToInsert[] = [
                            'service_id' => $svc->id,
                            'price' => $svc->price,
                            'qty' => 1,
                        ];
                    }
                }

                // 2. Masukkan Produk & Potong Stok
                $products = is_array($booking->products) ? $booking->products : [];
                foreach ($products as $prodId) {
                    $prod = \App\Models\Product::find($prodId);
                    if ($prod && $prod->stock > 0) {
                        $totalAmount += $prod->price;
                        $itemsToInsert[] = [
                            'product_id' => $prod->id,
                            'price' => $prod->price,
                            'qty' => 1,
                        ];
                        
                        // Potong stok
                        $prod->decrement('stock', 1);
                        $prod->refresh(); // Ambil stok terbaru
                        \App\Models\StockLog::create([
                            'product_id' => $prod->id,
                            'user_id' => Auth::id(),
                            'type' => 'out',
                            'qty' => 1,
                            'current_stock' => $prod->stock,
                            'note' => 'Penjualan Otomatis (Booking #' . $booking->id . ')'
                        ]);
                    }
                }

                // Buat Transaksi
                $transaction = \App\Models\Transaction::create([
                    'invoice_code' => 'INV-' . time() . '-' . rand(100, 999),
                    'user_id' => $booking->user_id, // Karyawan yang mengerjakan
                    'booking_id' => $booking->id,
                    'total_amount' => $totalAmount,
                    'pay_amount' => $totalAmount,
                    'change_amount' => 0,
                ]);

                // Buat Transaction Items
                foreach ($itemsToInsert as $item) {
                    $item['transaction_id'] = $transaction->id;
                    \App\Models\TransactionItem::create($item);
                }
            }
        }

        $statusText = $request->status === 'verified' ? 'disetujui' : 'ditolak';
        return back()->with('success', "Laporan berhasil $statusText.");
    }

    public function destroy($id)
    {
        $report = ServiceReport::findOrFail($id);
        
        // Karyawan hanya bisa menghapus jika masih pending
        if (Auth::user()->role !== 'admin' && ($report->user_id !== Auth::id() || $report->status !== 'pending')) {
            abort(403, 'Anda tidak bisa menghapus laporan ini.');
        }

        $report->delete();
        return back()->with('success', 'Laporan berhasil dihapus.');
    }
}
