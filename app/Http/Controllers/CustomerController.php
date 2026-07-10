<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
        }

        $customers = $query->orderBy('name')->get();
        return view('customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'preferences' => 'nullable|string',
        ]);

        Customer::create($request->all());

        // Redirect back to Kasir if the request came from Kasir's shortcut
        if ($request->has('from_pos')) {
            return redirect()->route('transactions.index')->with('success', 'Pelanggan berhasil ditambahkan!');
        }

        return redirect()->route('customers.index')->with('success', 'Data Pelanggan berhasil ditambahkan!');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'preferences' => 'nullable|string',
            'points' => 'required|integer|min:0',
        ]);

        $customer = Customer::findOrFail($id);
        $customer->update($request->all());

        return redirect()->route('customers.index')->with('success', 'Data Pelanggan berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Data Pelanggan berhasil dihapus!');
    }
}
