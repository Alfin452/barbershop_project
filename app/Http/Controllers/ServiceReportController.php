<?php

namespace App\Http\Controllers;

use App\Models\ServiceReport;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceReportController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            $reports = ServiceReport::with(['user', 'service', 'verifier'])->orderBy('created_at', 'desc')->get();
        } else {
            $reports = ServiceReport::with(['service', 'verifier'])
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }
        
        $services = Service::all();

        return view('service_reports.index', compact('reports', 'services'));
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

    public function verify(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:verified,rejected'
        ]);

        $report = ServiceReport::findOrFail($id);
        $report->update([
            'status' => $request->status,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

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
