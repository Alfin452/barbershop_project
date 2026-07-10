<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with('service');
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('search')) {
            $query->where('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $request->search . '%');
        }

        $bookings = $query->orderBy('booking_time', 'asc')->paginate(15);
        $services = Service::orderBy('name')->get();

        return view('bookings.index', compact('bookings', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'booking_date' => 'required|date_format:Y-m-d',
            'booking_time' => 'required|date_format:H:i',
            'service_id' => 'nullable|exists:services,id',
            'notes' => 'nullable|string'
        ]);

        $validated['booking_time'] = $request->booking_date . ' ' . $request->booking_time;
        $validated['status'] = 'pending';
        
        unset($validated['booking_date']);

        Booking::create($validated);

        return back()->with('success', 'Jadwal Booking berhasil ditambahkan!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,completed,cancelled'
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);

        return back()->with('success', 'Status Booking berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();
        return back()->with('success', 'Booking berhasil dihapus!');
    }
}
