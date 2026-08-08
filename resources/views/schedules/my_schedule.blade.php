<x-app-layout>
<div class="max-w-6xl mx-auto">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Jadwal Saya</h1>
            <p class="text-slate-500 mt-1">Cek jadwal shift kerja bulanan Anda di sini.</p>
        </div>
        
        <form method="GET" action="{{ route('schedules.my') }}" class="flex items-center gap-2 bg-white p-2 rounded-xl border border-slate-200 shadow-sm">
            <input type="month" name="month" value="{{ $month }}" class="border-none bg-transparent focus:ring-0 text-sm font-bold text-slate-700 cursor-pointer" onchange="this.form.submit()">
        </form>
    </div>

    <!-- Info Card: Hari Ini -->
    <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-3xl p-6 md:p-8 text-white shadow-lg shadow-emerald-500/30 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white opacity-5 blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-48 h-48 rounded-full bg-black opacity-10 blur-2xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-center md:text-left">
                <p class="text-emerald-100 font-medium mb-1 tracking-wide uppercase text-sm">Status Hari Ini ({{ \Carbon\Carbon::now()->translatedFormat('d M Y') }})</p>
                @if($todaySchedule)
                    <h2 class="text-3xl md:text-4xl font-black mb-2">{{ $todaySchedule->shift->name }}</h2>
                    <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-xl text-sm font-bold">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ \Carbon\Carbon::parse($todaySchedule->shift->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($todaySchedule->shift->end_time)->format('H:i') }}
                    </div>
                @else
                    <h2 class="text-3xl md:text-4xl font-black mb-2 text-emerald-50">Sedang Libur</h2>
                    <div class="inline-flex items-center gap-2 bg-black/20 backdrop-blur-sm px-4 py-2 rounded-xl text-sm font-bold">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Selamat beristirahat!
                    </div>
                @endif
            </div>
            
            <div class="hidden md:block">
                <div class="w-24 h-24 bg-white/10 rounded-full flex items-center justify-center backdrop-blur-md border border-white/20">
                    <svg class="w-12 h-12 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar Grid -->
    <style>
        .custom-calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
        }
    </style>
    
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-xl font-black text-slate-800">Kalender {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</h3>
            <div class="flex items-center gap-4 text-xs font-bold text-slate-500">
                <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded bg-emerald-100 border border-emerald-300"></div> Masuk</div>
                <div class="flex items-center gap-1.5"><div class="w-3 h-3 rounded bg-slate-50 border border-slate-200"></div> Libur</div>
            </div>
        </div>

        @php
            $year = \Carbon\Carbon::parse($month)->year;
            $monthNum = \Carbon\Carbon::parse($month)->month;
            $daysInMonth = \Carbon\Carbon::parse($month)->daysInMonth;
            $firstDay = \Carbon\Carbon::create($year, $monthNum, 1);
            $firstDayOfWeek = $firstDay->dayOfWeek; // 0 = Sunday
        @endphp

        <!-- Calendar Container (Responsive scroll on mobile) -->
        <div class="overflow-x-auto">
            <div class="min-w-[700px]">
                <div class="custom-calendar-grid gap-px bg-slate-100">
                    @php $days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']; @endphp
                    @foreach($days as $d)
                        <div class="bg-slate-50 py-4 text-center text-xs font-black text-slate-400 uppercase tracking-wider">{{ $d }}</div>
                    @endforeach

                    @for($i = 0; $i < $firstDayOfWeek; $i++)
                        <div class="bg-white p-3 min-h-[120px] opacity-20"></div>
                    @endfor

                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $currentDateStr = sprintf('%04d-%02d-%02d', $year, $monthNum, $day);
                            $hasSchedule = isset($scheduleMap[$currentDateStr]);
                            $isToday = $currentDateStr === date('Y-m-d');
                        @endphp
                        
                        <div class="bg-white p-3 min-h-[120px] relative transition-colors {{ $isToday ? 'ring-2 ring-inset ring-emerald-500 bg-emerald-50/30' : 'hover:bg-slate-50' }}">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-sm font-bold w-7 h-7 flex items-center justify-center rounded-full {{ $isToday ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-600' }}">
                                    {{ $day }}
                                </span>
                            </div>

                            @if($hasSchedule)
                                <div class="mt-2 text-xs p-2.5 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-sm transition-transform hover:-translate-y-0.5">
                                    <div class="font-black text-emerald-900 mb-0.5">{{ $scheduleMap[$currentDateStr]->shift->name }}</div>
                                    <div class="font-medium opacity-80">{{ \Carbon\Carbon::parse($scheduleMap[$currentDateStr]->shift->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($scheduleMap[$currentDateStr]->shift->end_time)->format('H:i') }}</div>
                                </div>
                            @else
                                <div class="mt-2 text-xs p-2.5 rounded-xl bg-slate-50 text-slate-400 border border-slate-100 italic text-center font-medium">
                                    Libur
                                </div>
                            @endif
                        </div>
                    @endfor
                    
                    {{-- Fill remaining grid cells to keep it balanced (total cells in grid % 7 == 0) --}}
                    @php
                        $totalCells = $firstDayOfWeek + $daysInMonth;
                        $remainingCells = (7 - ($totalCells % 7)) % 7;
                    @endphp
                    @for($i = 0; $i < $remainingCells; $i++)
                        <div class="bg-white p-3 min-h-[120px] opacity-20"></div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
