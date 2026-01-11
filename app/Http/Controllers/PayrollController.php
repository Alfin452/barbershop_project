<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; // Pastikan import Carbon di atas

class PayrollController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Logika: Admin lihat semua, Karyawan cuma lihat punya sendiri
        if ($user->role === 'admin') {
            $payrolls = Payroll::with('user')->orderBy('created_at', 'desc')->get();
            // Ambil list karyawan untuk dropdown input gaji
            $employees = User::where('role', 'employee')->get();
        } else {
            $payrolls = Payroll::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
            $employees = [];
        }

        return view('payrolls.index', compact('payrolls', 'employees'));
    }

    public function store(Request $request)
    {
        // Hanya Admin yang boleh input
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'month' => 'required', // Input date (YYYY-MM)
            'amount' => 'required|numeric|min:0',
            'note' => 'nullable|string',
        ]);

        // UBAH FORMAT TANGGAL JADI TEKS (Contoh: 2026-01 -> Januari 2026)
        $formattedMonth = Carbon::parse($request->month)->translatedFormat('F Y');

        Payroll::create([
            'user_id' => $request->user_id,
            'month' => $formattedMonth, // Simpan format teks cantik
            'amount' => $request->amount,
            'note' => $request->note,
            'is_paid' => true,
        ]);

        return back()->with('success', 'Gaji berhasil diinput & dikirim ke karyawan.');
    }

    // Cetak Slip Gaji
    public function print($id)
    {
        $payroll = Payroll::with('user')->findOrFail($id);

        // Proteksi: Karyawan gaboleh liat slip gaji orang lain
        if (Auth::user()->role !== 'admin' && Auth::user()->id !== $payroll->user_id) {
            abort(403);
        }

        return view('payrolls.print', compact('payroll'));
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        Payroll::destroy($id);
        return back()->with('success', 'Data gaji dihapus.');
    }
}
