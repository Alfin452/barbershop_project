<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        // Ambil Data Master
        $employees = User::where('role', 'employee')->get();
        $shifts = Shift::all();

        // Ambil Data Jadwal (Default bulan ini, atau sesuai filter)
        $month = $request->input('month', date('Y-m'));

        // Query Jadwal dengan Filter
        $schedules = Schedule::with(['user', 'shift'])
            ->where('date', 'like', "$month%")
            ->orderBy('date', 'asc')
            ->orderBy('user_id', 'asc')
            ->get();

        return view('schedules.index', compact('employees', 'shifts', 'schedules', 'month'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'shift_id' => 'required|exists:shifts,id',
            'month' => 'required',
            'days' => 'required|array', // Validasi baru: Wajib pilih minimal 1 hari
        ]);

        try {
            DB::beginTransaction();

            $year = Carbon::parse($request->month)->year;
            $month = Carbon::parse($request->month)->month;
            $daysInMonth = Carbon::parse($request->month)->daysInMonth;

            // Array mapping hari Carbon ke Input Form
            // Carbon: 0=Minggu, 1=Senin, dst.
            $dayMap = [
                0 => 'sunday',
                1 => 'monday',
                2 => 'tuesday',
                3 => 'wednesday',
                4 => 'thursday',
                5 => 'friday',
                6 => 'saturday',
            ];

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $date = Carbon::createFromDate($year, $month, $day);

                // Ambil nama hari dari tanggal yg sedang di-loop (0-6)
                $dayOfWeekIndex = $date->dayOfWeek;
                $dayName = $dayMap[$dayOfWeekIndex];

                // CEK: Apakah hari ini ada di dalam daftar hari yang dicentang bos?
                if (in_array($dayName, $request->days)) {
                    Schedule::updateOrCreate(
                        [
                            'user_id' => $request->user_id,
                            'date' => $date->format('Y-m-d'),
                        ],
                        [
                            'shift_id' => $request->shift_id,
                        ]
                    );
                }
            }

            DB::commit();
            return back()->with('success', 'Jadwal berhasil digenerate untuk hari-hari yang dipilih!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        Schedule::destroy($id);
        return back()->with('success', 'Jadwal dihapus.');
    }

    // Hapus Jadwal Satu Bulan Penuh (Reset)
    public function destroyMonth(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'month' => 'required'
        ]);

        Schedule::where('user_id', $request->user_id)
            ->where('date', 'like', $request->month . '%')
            ->delete();

        return back()->with('success', 'Jadwal satu bulan berhasil di-reset (dikosongkan).');
    }

    // Jadwal untuk Karyawan (Read-only)
    public function mySchedule(Request $request)
    {
        $month = $request->input('month', date('Y-m'));
        $user = \Illuminate\Support\Facades\Auth::user();

        // Query Jadwal dengan Filter
        $schedules = Schedule::with('shift')
            ->where('user_id', $user->id)
            ->where('date', 'like', "$month%")
            ->orderBy('date', 'asc')
            ->get();

        // Map jadwal by date untuk mempermudah render kalender
        $scheduleMap = $schedules->keyBy('date');

        // Jadwal khusus hari ini
        $today = date('Y-m-d');
        $todaySchedule = Schedule::with('shift')
            ->where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        return view('schedules.my_schedule', compact('schedules', 'month', 'scheduleMap', 'todaySchedule'));
    }
}
