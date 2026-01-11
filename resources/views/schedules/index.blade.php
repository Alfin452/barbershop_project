<x-app-layout>
    @section('header')
    <div class="relative z-10">
        <div class="absolute -left-10 -top-10 w-40 h-40 bg-emerald-400/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="flex items-center text-xs font-semibold text-emerald-600/70 mb-1 uppercase tracking-wider">
                    <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard <span class="mx-2 text-emerald-300">/</span> Admin
                </div>
                <h2 class="font-black text-3xl tracking-tight text-slate-800">
                    Atur <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Jadwal Shift</span>
                </h2>
            </div>
        </div>
    </div>
    @endsection

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success') || session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                class="fixed top-5 right-5 z-50 transform transition-all duration-500"
                x-transition:enter="translate-x-full opacity-0"
                x-transition:enter-end="translate-x-0 opacity-100">
                <div class="flex items-center p-4 bg-white rounded-xl shadow-2xl border-l-4 {{ session('success') ? 'border-emerald-500' : 'border-red-500' }}">
                    <div class="mr-3 {{ session('success') ? 'text-emerald-500' : 'text-red-500' }}">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-slate-800 text-sm">{{ session('success') ? 'Berhasil' : 'Gagal' }}</p>
                        <p class="text-xs text-slate-500">{{ session('success') ?? session('error') }}</p>
                    </div>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

                <div class="lg:col-span-1 bg-white rounded-3xl shadow-lg shadow-emerald-100 border border-slate-100 p-6 sticky top-6 z-20">
                    <div class="mb-6 pb-4 border-b border-slate-100">
                        <h3 class="font-bold text-slate-800 text-lg">Generator Jadwal</h3>
                        <p class="text-xs text-slate-400">Atur shift bulanan berdasarkan hari</p>
                    </div>

                    <form action="{{ route('schedules.store') }}" method="POST">
                        @csrf
                        <div class="space-y-6">

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">1. Pilih Karyawan</label>
                                <div class="relative">
                                    <select name="user_id" class="w-full rounded-xl border-slate-200 bg-slate-50 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500 font-bold text-slate-700 cursor-pointer appearance-none px-4 py-3">
                                        @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">2. Pilih Bulan</label>
                                <input type="month" name="month" value="{{ $month }}" class="w-full rounded-xl border-slate-200 bg-slate-50 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500 font-bold text-slate-700 cursor-pointer px-4 py-2">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">3. Pilih Hari Aktif</label>

                                <div class="grid grid-cols-4 gap-2">
                                    @php
                                    $days = [
                                    'Sen' => 'monday', 'Sel' => 'tuesday', 'Rab' => 'wednesday',
                                    'Kam' => 'thursday', 'Jum' => 'friday', 'Sab' => 'saturday', 'Min' => 'sunday'
                                    ];
                                    @endphp

                                    @foreach($days as $label => $val)
                                    <label class="cursor-pointer relative group">
                                        <input type="checkbox" name="days[]" value="{{ $val }}" class="peer sr-only">

                                        <div class="h-12 w-full rounded-xl border-2 border-slate-200 bg-white flex items-center justify-center text-xs font-bold text-slate-400 transition-all duration-200
                                                    group-hover:border-emerald-300 group-hover:text-emerald-500
                                                    peer-checked:bg-emerald-500 peer-checked:border-emerald-500 peer-checked:text-white
                                                    peer-checked:shadow-lg peer-checked:shadow-emerald-200 peer-checked:scale-105">
                                            {{ $label }}
                                        </div>
                                    </label>
                                    @endforeach
                                </div>
                                <p class="text-[10px] text-slate-400 mt-2 text-center">*Klik hari untuk menandai (Hijau = Aktif)</p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">4. Tentukan Shift</label>
                                <div class="grid grid-cols-1 gap-3">
                                    @foreach($shifts as $shift)
                                    @php
                                    $isPagi = \Illuminate\Support\Str::contains(strtolower($shift->name), 'pagi');
                                    $isSiang = \Illuminate\Support\Str::contains(strtolower($shift->name), 'siang');
                                    @endphp

                                    <label class="cursor-pointer relative group block">
                                        <input type="radio" name="shift_id" value="{{ $shift->id }}" class="peer sr-only" required>

                                        <div class="p-3 rounded-xl border-2 border-slate-100 bg-slate-50 hover:bg-white hover:border-emerald-200 transition-all duration-200 flex items-center gap-4
                                                            peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:shadow-md">

                                            <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center border shadow-sm transition-transform peer-checked:scale-110
                                                                    {{ $isPagi ? 'bg-amber-100 border-amber-200 text-amber-500' :
                                                                       ($isSiang ? 'bg-sky-100 border-sky-200 text-sky-500' : 'bg-slate-200 border-slate-300 text-slate-500') }}">

                                                @if($isPagi)
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                                                </svg>
                                                @elseif($isSiang)
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                                </svg>
                                                @else
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                @endif
                                            </div>

                                            <div class="flex-1">
                                                <span class="block text-sm font-bold text-slate-700 peer-checked:text-emerald-800 transition-colors">{{ $shift->name }}</span>
                                                <span class="block text-xs text-slate-400 font-mono mt-0.5 group-hover:text-emerald-500 transition-colors">
                                                    {{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}
                                                </span>
                                            </div>

                                            <div class="absolute right-4 text-emerald-600 opacity-0 transform scale-50 peer-checked:opacity-100 peer-checked:scale-100 transition-all duration-300">
                                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <button type="submit" class="w-full py-3 bg-emerald-600 text-white font-bold rounded-xl shadow-lg shadow-emerald-200 hover:bg-emerald-700 hover:-translate-y-1 transition-all">
                                Simpan Jadwal
                            </button>
                        </div>
                    </form>

                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'reset-schedule-modal')" class="w-full py-2.5 border border-red-200 text-red-500 font-bold rounded-xl hover:bg-red-50 transition-colors text-xs uppercase tracking-wide">
                            Hapus Jadwal Bulan Ini
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-white">
                        <div>
                            <h3 class="font-bold text-slate-800 text-lg">Daftar Jadwal</h3>
                            <p class="text-xs text-slate-400">Bulan: {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</p>
                        </div>

                        <form method="GET" action="{{ route('schedules.index') }}" class="flex gap-2">
                            <input type="month" name="month" value="{{ $month }}" class="rounded-lg border-slate-200 text-xs py-1 px-2" onchange="this.form.submit()">
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">Tanggal</th>
                                    <th class="px-6 py-4">Karyawan</th>
                                    <th class="px-6 py-4">Shift</th>
                                    <th class="px-6 py-4 text-center">Jam</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($schedules as $sch)
                                <tr class="hover:bg-emerald-50/30 transition-colors">
                                    <td class="px-6 py-3 font-bold text-slate-700">
                                        {{ \Carbon\Carbon::parse($sch->date)->isoFormat('dddd, D') }}
                                    </td>
                                    <td class="px-6 py-3">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-600">
                                                {{ substr($sch->user->name, 0, 1) }}
                                            </div>
                                            <span class="text-slate-600 font-medium text-xs">{{ $sch->user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3">
                                        @php
                                        $isPagi = \Illuminate\Support\Str::contains(strtolower($sch->shift->name), 'pagi');
                                        $isSiang = \Illuminate\Support\Str::contains(strtolower($sch->shift->name), 'siang');
                                        @endphp

                                        @if($isPagi)
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-100 text-amber-700 shadow-sm">
                                            <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                                            </svg>
                                            <span class="text-[11px] font-bold tracking-wide uppercase">{{ $sch->shift->name }}</span>
                                        </div>
                                        @elseif($isSiang)
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-sky-50 border border-sky-100 text-sky-700 shadow-sm">
                                            <svg class="w-4 h-4 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                            </svg>
                                            <span class="text-[11px] font-bold tracking-wide uppercase">{{ $sch->shift->name }}</span>
                                        </div>
                                        @else
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-600 shadow-sm">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span class="text-[11px] font-bold tracking-wide uppercase">{{ $sch->shift->name }}</span>
                                        </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-center text-slate-500 text-xs font-mono">
                                        {{ \Carbon\Carbon::parse($sch->shift->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($sch->shift->end_time)->format('H:i') }}
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <form action="{{ route('schedules.destroy', $sch->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal tanggal ini saja?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-10 h-10 text-slate-200 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span>Belum ada jadwal di bulan ini.</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <x-modal name="reset-schedule-modal" focusable>
        <div class="p-6 bg-white">
            <h2 class="text-lg font-bold text-red-600 mb-6 pb-4 border-b border-red-100">Reset Jadwal Karyawan</h2>

            <form method="post" action="{{ route('schedules.reset') }}">
                @csrf
                <div class="space-y-4">
                    <p class="text-sm text-slate-600 mb-4">Tindakan ini akan <strong>menghapus semua jadwal</strong> untuk karyawan terpilih pada bulan yang dipilih. Data yang dihapus tidak dapat dikembalikan.</p>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Karyawan</label>
                        <select name="user_id" class="w-full rounded-xl border-slate-300 focus:border-red-500 focus:ring-red-500 font-medium text-slate-700">
                            @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Bulan</label>
                        <input type="month" name="month" required class="w-full rounded-xl border-slate-300 focus:border-red-500 focus:ring-red-500 font-medium text-slate-700"
                            value="{{ date('Y-m') }}">
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 font-medium text-sm hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 text-white font-medium text-sm hover:bg-red-700 shadow-sm transition-colors">Ya, Hapus Jadwal</button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>