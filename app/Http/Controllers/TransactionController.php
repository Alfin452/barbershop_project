<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index()
    {
        // 1. Ambil Produk & Layanan
        $products = Product::where('stock', '>', 0)
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($item) {
                $item->item_type = 'product';
                return $item;
            });

        $services = \App\Models\Service::orderBy('name', 'asc')
            ->get()
            ->map(function ($item) {
                $item->item_type = 'service';
                return $item;
            });

        $mergedItems = $products->concat($services)->sortBy('name');
        $customers = \App\Models\Customer::orderBy('name')->get();

        // 2. Ambil Transaksi HARI INI (untuk daftar di bawah)
        $todayTransactions = Transaction::with('user')
            ->whereDate('created_at', Carbon::today())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('transactions.index', compact('mergedItems', 'todayTransactions', 'customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cart' => 'required|array', // Data keranjang dikirim sebagai array JSON
            'pay_amount' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
        ]);

        $cart = $request->cart; // Array of [id, qty, price]

        // Validasi Pembayaran
        if ($request->pay_amount < $request->total_amount) {
            return back()->with('error', 'Uang pembayaran kurang!');
        }

        try {
            DB::beginTransaction();

            // 1. Buat Header Transaksi
            $transaction = Transaction::create([
                'invoice_code' => 'INV-' . time() . '-' . Auth::id(),
                'user_id' => Auth::id(),
                'customer_id' => $request->customer_id,
                'total_amount' => $request->total_amount,
                'pay_amount' => $request->pay_amount,
                'change_amount' => $request->pay_amount - $request->total_amount,
            ]);

            // Jika ada pelanggan, tambah poin 1 dan update last visit
            if ($request->customer_id) {
                $customer = \App\Models\Customer::find($request->customer_id);
                if ($customer) {
                    $customer->increment('points');
                    $customer->update(['last_visit_at' => now()]);
                }
            }

            // 2. Proses Item Belanja
            foreach ($cart as $item) {
                if (isset($item['item_type']) && $item['item_type'] == 'service') {
                    $service = \App\Models\Service::find($item['id']);

                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'service_id' => $service->id,
                        'qty' => $item['qty'],
                        'price' => $service->price,
                    ]);
                } else {
                    $product = Product::find($item['id']);

                    // Simpan ke Detail Transaksi
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $product->id,
                        'qty' => $item['qty'],
                        'price' => $product->price,
                    ]);

                    // 3. Kurangi Stok
                    if ($product->stock < $item['qty']) {
                        throw new \Exception("Stok {$product->name} tidak cukup!");
                    }

                    $product->decrement('stock', $item['qty']);

                    // Catat Log Pengurangan Stok
                    StockLog::create([
                        'product_id' => $product->id,
                        'user_id' => Auth::id(),
                        'type' => 'out',
                        'qty' => $item['qty'],
                        'current_stock' => $product->stock,
                        'note' => 'Terjual di Transaksi #' . $transaction->invoice_code
                    ]);
                }
            }

            DB::commit();
            return back()->with('success', 'Transaksi Berhasil! Kembalian: Rp ' . number_format($transaction->change_amount, 0, ',', '.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Transaksi Gagal: ' . $e->getMessage());
        }
    }

    public function print($id)
    {
        $transaction = Transaction::with(['items.product', 'items.service', 'user'])->findOrFail($id);
        return view('transactions.print', compact('transaction'));
    }
}
