<x-app-layout>
    @section('header')
    <div class="relative z-10">
        <div class="absolute -left-10 -top-10 w-40 h-40 bg-emerald-200/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative flex flex-col md:flex-row md:items-end justify-between gap-4">

            <div>
                <div class="flex items-center text-xs font-semibold text-emerald-600/70 mb-1 uppercase tracking-wider">
                    <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard <span class="mx-2 text-emerald-300">/</span> Absensi
                </div>
                <h2 class="font-black text-3xl tracking-tight text-slate-800">
                    Absensi <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Kehadiran</span>
                </h2>
            </div>

            <div class="flex items-center bg-white border border-emerald-100 shadow-sm rounded-2xl px-5 py-3 transform transition-transform hover:scale-105 duration-300">
                <div class="flex-shrink-0 bg-emerald-50 text-emerald-600 p-2.5 rounded-xl mr-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Hari Ini</p>
                    <p class="text-sm font-bold text-slate-700 leading-none">
                        {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    @endsection

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <div class="lg:col-span-4 space-y-6">
                    <div class="bg-white rounded-3xl p-6 shadow-xl shadow-emerald-100/50 border border-emerald-50 relative overflow-hidden">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-gradient-to-br from-emerald-400 to-green-300 rounded-full opacity-20 blur-xl"></div>

                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-400 flex items-center justify-center text-white text-2xl font-bold shadow-lg shadow-emerald-200">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800">{{ Auth::user()->name }}</h3>
                                <p class="text-sm text-slate-500">{{ Auth::user()->role == 'admin' ? 'Administrator' : 'Barber Staff' }}</p>
                            </div>
                        </div>

                        <div class="mt-6 pt-6 border-t border-slate-100">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Jadwal Shift Hari Ini</p>
                            @if($schedule)
                            <div class="flex items-center justify-between">
                                <span class="text-2xl font-bold text-emerald-600">{{ $schedule->shift->name }}</span>
                                <div class="text-right">
                                    <div class="text-sm font-bold text-slate-700">
                                        {{ \Carbon\Carbon::parse($schedule->shift->start_time)->format('H:i') }}
                                    </div>
                                    <div class="text-xs text-slate-400">Jam Masuk</div>
                                </div>
                            </div>
                            @else
                            <div class="bg-red-50 text-red-500 px-4 py-3 rounded-xl text-sm font-medium flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Tidak ada jadwal shift
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                        <h4 class="font-bold text-slate-700 mb-4">Statistik Bulan Ini</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-4 rounded-2xl bg-emerald-50">
                                <div class="text-2xl font-bold text-emerald-600">{{ $history->where('status', 'ontime')->count() }}</div>
                                <div class="text-xs text-emerald-800">Tepat Waktu</div>
                            </div>
                            <div class="p-4 rounded-2xl bg-amber-50">
                                <div class="text-2xl font-bold text-amber-600">{{ $history->where('status', 'late')->count() }}</div>
                                <div class="text-xs text-amber-800">Terlambat</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 flex flex-col items-center justify-center min-h-[400px] bg-white rounded-[2.5rem] shadow-2xl shadow-emerald-100 border border-white relative overflow-hidden">

                    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5"></div>
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-full h-32 bg-gradient-to-b from-emerald-50 to-transparent"></div>

                    <div class="text-center mb-8 relative z-10">
                        <div id="big-clock" class="text-6xl font-black text-slate-800 tracking-tighter tabular-nums">00:00:00</div>
                        <p class="text-slate-400 font-medium mt-1">Waktu Server Terkini</p>
                    </div>

                    <div class="relative z-10">
                        @if($schedule)
                        <form action="{{ route('attendance.store') }}" method="POST">
                            @csrf

                            @if(!$attendance)
                            <button type="submit" class="group relative w-48 h-48 rounded-full bg-gradient-to-b from-emerald-400 to-emerald-600 shadow-[0_20px_50px_rgba(16,185,129,0.3)] flex flex-col items-center justify-center transition-all duration-300 transform hover:scale-105 active:scale-95 border-4 border-emerald-100 hover:border-emerald-200">
                                <div class="absolute inset-0 rounded-full bg-white opacity-0 group-hover:opacity-10 transition-opacity"></div>
                                <svg class="w-12 h-12 text-white mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                                <span class="text-xl font-bold text-white tracking-widest">MASUK</span>
                                <span class="text-[10px] text-emerald-100 uppercase tracking-widest mt-1">Tap to Check-in</span>
                            </button>

                            @elseif($attendance->in_time && !$attendance->out_time)
                            <button type="submit" class="group relative w-48 h-48 rounded-full bg-gradient-to-b from-rose-400 to-rose-600 shadow-[0_20px_50px_rgba(244,63,94,0.3)] flex flex-col items-center justify-center transition-all duration-300 transform hover:scale-105 active:scale-95 border-4 border-rose-100 hover:border-rose-200">
                                <div class="absolute inset-0 rounded-full bg-white opacity-0 group-hover:opacity-10 transition-opacity"></div>
                                <svg class="w-12 h-12 text-white mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span class="text-xl font-bold text-white tracking-widest">PULANG</span>
                                <span class="text-[10px] text-rose-100 uppercase tracking-widest mt-1">Tap to Check-out</span>
                            </button>

                            <div class="mt-6 text-center">
                                <div class="inline-block px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg text-sm font-semibold">
                                    Masuk jam: {{ \Carbon\Carbon::parse($attendance->in_time)->format('H:i') }}
                                </div>
                            </div>

                            @else
                            <div class="w-48 h-48 rounded-full bg-slate-100 flex flex-col items-center justify-center border-4 border-slate-200">
                                <svg class="w-12 h-12 text-slate-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-lg font-bold text-slate-400">SELESAI</span>
                            </div>
                            @endif
                        </form>
                        @else
                        <div class="w-48 h-48 rounded-full bg-slate-50 flex flex-col items-center justify-center border-4 border-slate-100 text-slate-400 px-4 text-center">
                            <span class="text-sm font-bold">TIDAK ADA JADWAL</span>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <div class="bg-white/80 backdrop-blur-md rounded-3xl p-6 border border-white/50 shadow-lg h-full">
                        <h4 class="font-bold text-slate-700 mb-4 text-sm uppercase tracking-wide">Riwayat Terbaru</h4>

                        <div class="space-y-4">
                            @forelse($history->take(5) as $log)
                            <div class="flex items-center space-x-3 p-3 hover:bg-white rounded-xl transition-colors duration-200 border border-transparent hover:border-slate-100 hover:shadow-sm group">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full {{ $log->status == 'ontime' ? 'bg-emerald-100 text-emerald-600' : ($log->status == 'late' ? 'bg-amber-100 text-amber-600' : 'bg-red-100 text-red-600') }} flex items-center justify-center font-bold text-xs">
                                    {{ \Carbon\Carbon::parse($log->created_at)->format('d') }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-slate-800 truncate">
                                        {{ $log->status == 'ontime' ? 'Tepat Waktu' : ($log->status == 'late' ? 'Terlambat' : 'Alpha') }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        {{ \Carbon\Carbon::parse($log->in_time)->format('H:i') }}
                                        @if($log->out_time) - {{ \Carbon\Carbon::parse($log->out_time)->format('H:i') }} @endif
                                    </p>
                                </div>
                            </div>
                            @empty
                            <p class="text-xs text-slate-400 text-center py-4">Belum ada data.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            }).replace(/\./g, ':');
            document.getElementById('big-clock').textContent = timeString;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
</x-app-layout>