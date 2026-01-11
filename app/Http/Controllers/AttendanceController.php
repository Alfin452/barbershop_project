<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();

        // 1. Ambil Jadwal Hari Ini
        $schedule = Schedule::with('shift')
            ->where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        // 2. Cek apakah sudah absen hari ini?
        $attendance = null;
        if ($schedule) {
            $attendance = Attendance::where('user_id', $user->id)
                ->where('schedule_id', $schedule->id)
                ->first();
        }

        // 3. Ambil history absensi bulan ini untuk tabel bawah
        $history = Attendance::with(['schedule.shift'])
            ->where('user_id', $user->id)
            ->whereMonth('created_at', Carbon::now()->month)
            ->orderByDesc('created_at')
            ->get();

        return view('attendance.index', compact('schedule', 'attendance', 'history'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();
        $now = Carbon::now();

        // Cari jadwal hari ini
        $schedule = Schedule::where('user_id', $user->id)->where('date', $today)->first();

        if (!$schedule) {
            return back()->with('error', 'Anda tidak memiliki jadwal shift hari ini.');
        }

        // Cek data absensi yang sudah ada
        $attendance = Attendance::where('user_id', $user->id)->where('schedule_id', $schedule->id)->first();

        if (!$attendance) {
            // --- LOGIKA ABSEN MASUK ---

            // Cek Status Terlambat
            // Toleransi misal 15 menit (opsional), di sini kita buat strict sesuai jam shift
            $shiftStart = Carbon::parse($schedule->shift->start_time);
            // Gabungkan tanggal hari ini dengan jam shift untuk perbandingan akurat
            $shiftStartFull = Carbon::parse($schedule->date . ' ' . $schedule->shift->start_time);

            $status = $now->greaterThan($shiftStartFull) ? 'late' : 'ontime';

            Attendance::create([
                'user_id' => $user->id,
                'schedule_id' => $schedule->id,
                'in_time' => $now,
                'status' => $status,
            ]);

            return back()->with('success', 'Berhasil Absen Masuk! Semangat Bekerja.');
        } else {
            // --- LOGIKA ABSEN PULANG ---

            if ($attendance->out_time) {
                return back()->with('error', 'Anda sudah absen pulang hari ini.');
            }

            $attendance->update([
                'out_time' => $now,
            ]);

            return back()->with('success', 'Berhasil Absen Pulang. Hati-hati di jalan!');
        }
    }
}
