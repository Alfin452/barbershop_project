<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('latestLog.user'); // Load data user dari log terakhir

        // 1. Filter Pencarian Nama
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 2. Filter Tipe (Barang/Jasa)
        if ($request->has('type') && $request->type != 'all') {
            $query->where('type', $request->type);
        }

        $products = $query->orderBy('updated_at', 'desc')->get();

        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'type' => 'required|in:goods,service',
            'stock' => 'nullable|integer'
        ]);

        // Jika Jasa, stok otomatis 0
        $stock = $request->type === 'service' ? 0 : ($request->stock ?? 0);

        $product = Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'type' => $request->type,
            'stock' => $stock
        ]);

        // Catat log awal jika ada stok barang
        if ($request->type === 'goods' && $stock > 0) {
            StockLog::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(), // Siapa yang input
                'type' => 'in',
                'qty' => $stock,
                'current_stock' => $stock
            ]);
        }

        return back()->with('success', 'Produk/Layanan berhasil ditambahkan!');
    }

    // Fungsi Khusus Menambah/Mengurangi Stok
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
            'type' => 'required|in:in,out', // Masuk atau Keluar (Rusak/Hilang/Dipakai Sendiri)
        ]);

        $product = Product::findOrFail($id);

        if ($request->type === 'out' && $product->stock < $request->qty) {
            return back()->with('error', 'Stok tidak cukup untuk dikurangi!');
        }

        // Hitung stok baru
        $newStock = $request->type === 'in'
            ? $product->stock + $request->qty
            : $product->stock - $request->qty;

        // Update Master Produk
        $product->update(['stock' => $newStock]);

        // Catat di Buku Log (PENTING: User ID disimpan)
        StockLog::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(), // <--- Ini kuncinya, ketahuan siapa yg input
            'type' => $request->type,
            'qty' => $request->qty,
            'current_stock' => $newStock,
        ]);

        $msg = $request->type === 'in' ? 'Stok berhasil ditambahkan.' : 'Stok berhasil dikurangi.';
        return back()->with('success', $msg);
    }

    // Hapus Produk
    public function destroy($id)
    {
        Product::destroy($id);
        return back()->with('success', 'Produk dihapus.');
    }

    // Tambahkan method ini di dalam class ProductController

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'type' => 'required|in:goods,service',
        ]);

        $product = Product::findOrFail($id);

        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'type' => $request->type,
        ]);

        return back()->with('success', 'Informasi produk berhasil diperbarui.');
    }
}
