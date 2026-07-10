<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipment;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::with('category');
        
        if ($request->has('condition') && $request->condition != '') {
            $query->where('condition', $request->condition);
        }
        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }
        
        $equipments = $query->orderBy('name', 'asc')->get();
        $categories = \App\Models\Category::orderBy('name', 'asc')->get();

        return view('equipments.index', compact('equipments', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'qty' => 'required|integer|min:0',
            'condition' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'description' => 'nullable|string'
        ]);

        Equipment::create($validated);
        return back()->with('success', 'Data alat/aset berhasil ditambahkan!');
    }

    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'qty' => 'required|integer|min:0',
            'condition' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'description' => 'nullable|string'
        ]);

        $equipment->update($validated);
        return back()->with('success', 'Data alat/aset berhasil diperbarui!');
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();
        return back()->with('success', 'Data alat/aset berhasil dihapus!');
    }
}
