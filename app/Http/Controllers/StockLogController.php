<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockLogController extends Controller
{
    public function index(Request $request)
    {
        $query = StockLog::with(['product', 'user']);

        if ($request->filled('search')) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            })->orWhere('note', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('type') && in_array($request->type, ['in', 'out'])) {
            $query->where('type', $request->type);
        }

        $logs = $query->latest()->paginate(20);
        $products = Product::orderBy('name')->get();

        return view('stock_logs.index', compact('logs', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'qty' => 'required|integer|min:1',
            'note' => 'nullable|string|max:255'
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->type === 'out' && $product->stock < $request->qty) {
            return back()->with('error', 'Stok tidak mencukupi untuk dikeluarkan!');
        }

        // Update Stok
        if ($request->type === 'in') {
            $product->increment('stock', $request->qty);
        } else {
            $product->decrement('stock', $request->qty);
        }

        // Catat Log
        StockLog::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'type' => $request->type,
            'qty' => $request->qty,
            'current_stock' => $product->stock,
            'note' => $request->note ?: ($request->type === 'in' ? 'Ditambahkan manual' : 'Dikurangi manual')
        ]);

        return back()->with('success', 'Berhasil mencatat riwayat stok!');
    }
}
