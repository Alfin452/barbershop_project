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
                    Dashboard <span class="mx-2 text-emerald-300">/</span> Keuangan
                </div>
                <h2 class="font-black text-3xl tracking-tight text-slate-800">
                    Payroll & <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Gaji</span>
                </h2>
            </div>

            @if(Auth::user()->role === 'admin')
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'input-payroll-modal')"
                class="group relative flex items-center justify-center gap-2 bg-slate-900 text-white px-6 py-3 rounded-xl shadow-lg shadow-slate-200 hover:shadow-xl hover:shadow-emerald-500/20 hover:-translate-y-1 transition-all duration-300">
                <svg class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span class="font-bold text-sm">Input Gaji</span>
            </button>
            @endif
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

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Periode Bulan</th>
                                @if(Auth::user()->role === 'admin')
                                <th class="px-6 py-4">Nama Karyawan</th>
                                @endif
                                <th class="px-6 py-4 text-right">Nominal Gaji</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($payrolls as $payroll)
                            <tr class="hover:bg-emerald-50/30 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-700">
                                    {{ $payroll->month }}
                                    <div class="text-[10px] text-slate-400 font-normal">Input: {{ $payroll->created_at->format('d M Y') }}</div>
                                </td>

                                @if(Auth::user()->role === 'admin')
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-xs font-bold text-emerald-700 border-2 border-white shadow-sm">
                                            {{ substr($payroll->user->name, 0, 1) }}
                                        </div>
                                        <span class="text-slate-600 font-medium">{{ $payroll->user->name }}</span>
                                    </div>
                                </td>
                                @endif

                                <td class="px-6 py-4 text-right font-black text-emerald-600 text-base">
                                    Rp {{ number_format($payroll->amount, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                        DIBAYAR
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('payrolls.print', $payroll->id) }}" target="_blank"
                                            class="p-2 bg-white border border-slate-200 text-slate-500 rounded-lg hover:bg-slate-800 hover:text-white transition-all" title="Cetak Slip">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                            </svg>
                                        </a>

                                        @if(Auth::user()->role === 'admin')
                                        <form action="{{ route('payrolls.destroy', $payroll->id) }}" method="POST" onsubmit="return confirm('Hapus data gaji ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 bg-white border border-slate-200 text-red-400 rounded-lg hover:bg-red-500 hover:text-white transition-all" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ Auth::user()->role === 'admin' ? 5 : 4 }}" class="px-6 py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-slate-200 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Belum ada data gaji.</span>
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

    @if(Auth::user()->role === 'admin')
    <x-modal name="input-payroll-modal" focusable>
        <div class="p-6 bg-white">
            <h2 class="text-lg font-bold text-slate-800 mb-6 pb-4 border-b border-slate-100">Input Gaji Karyawan</h2>

            <form method="post" action="{{ route('payrolls.store') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Karyawan</label>
                        <select name="user_id" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium text-slate-700 cursor-pointer">
                            @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Periode Bulan</label>
                        <input type="month" name="month" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium text-slate-700 cursor-pointer"
                            value="{{ date('Y-m') }}">
                        <p class="text-[10px] text-slate-400 mt-1">*Pilih bulan dan tahun penggajian</p>
                    </div>

                    <div x-data="{ displayVal: '', realVal: '' }">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Total Gaji (Rp)</label>
                        <input type="hidden" name="amount" x-model="realVal">
                        <input type="text" x-model="displayVal"
                            @input="realVal = $event.target.value.replace(/[^0-9]/g, ''); displayVal = realVal.replace(/\B(?=(\d{3})+(?!\d))/g, '.')"
                            class="w-full text-right font-bold text-xl rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-emerald-700"
                            placeholder="0" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Catatan / Bonus</label>
                        <textarea name="note" rows="2" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm" placeholder="Contoh: Termasuk bonus kerajinan..."></textarea>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 font-medium text-sm hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white font-medium text-sm hover:bg-emerald-600 shadow-sm transition-colors">Simpan & Kirim</button>
                </div>
            </form>
        </div>
    </x-modal>
    @endif
</x-app-layout>