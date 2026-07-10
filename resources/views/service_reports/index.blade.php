<x-app-layout>
    <div class="p-4 sm:p-8">
        <div class="max-w-7xl mx-auto">
            
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-black text-emerald-900 leading-tight">
                        {{ Auth::user()->role === 'admin' ? 'Verifikasi Kinerja Karyawan' : 'Laporan Pekerjaan Saya' }}
                    </h2>
                    <p class="text-emerald-600/80 text-sm mt-1">
                        {{ Auth::user()->role === 'admin' ? 'Setujui atau tolak laporan pekerjaan yang disubmit oleh karyawan.' : 'Catat pekerjaan/layanan yang baru saja Anda selesaikan.' }}
                    </p>
                </div>
                
                @if(Auth::user()->role !== 'admin')
                <button onclick="document.getElementById('addReportModal').classList.remove('hidden')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-emerald-200 transition-all flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Input Pekerjaan
                </button>
                @endif
            </div>

            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl relative flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-emerald-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-emerald-800 uppercase bg-emerald-50/50 border-b border-emerald-100">
                            <tr>
                                <th class="px-6 py-4 font-black">Tanggal</th>
                                @if(Auth::user()->role === 'admin')
                                <th class="px-6 py-4 font-black">Karyawan</th>
                                @endif
                                <th class="px-6 py-4 font-black">Layanan</th>
                                <th class="px-6 py-4 font-black">Harga</th>
                                <th class="px-6 py-4 font-black text-center">Status</th>
                                <th class="px-6 py-4 font-black text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-50">
                            @forelse($reports as $report)
                                <tr class="hover:bg-emerald-50/30 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-emerald-900">{{ $report->created_at->format('d M Y') }}</div>
                                        <div class="text-xs text-emerald-500">{{ $report->created_at->format('H:i') }} WIB</div>
                                    </td>
                                    @if(Auth::user()->role === 'admin')
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-emerald-700">{{ $report->user->name }}</div>
                                    </td>
                                    @endif
                                    <td class="px-6 py-4">
                                        <span class="font-medium text-emerald-800">{{ $report->service->name }}</span>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-emerald-600">
                                        Rp {{ number_format($report->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($report->status === 'pending')
                                            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-bold border border-orange-200">Pending</span>
                                        @elseif($report->status === 'verified')
                                            <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-bold border border-emerald-200" title="Oleh: {{ $report->verifier->name ?? '-' }}">Verified</span>
                                        @else
                                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold border border-red-200">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        @if(Auth::user()->role === 'admin' && $report->status === 'pending')
                                            <div class="flex justify-end gap-2">
                                                <form action="{{ route('service-reports.verify', $report->id) }}" method="POST" onsubmit="return confirm('Setujui laporan kinerja ini?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="verified">
                                                    <button type="submit" class="bg-emerald-100 text-emerald-700 hover:bg-emerald-200 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors">Setujui</button>
                                                </form>
                                                <form action="{{ route('service-reports.verify', $report->id) }}" method="POST" onsubmit="return confirm('Tolak laporan kinerja ini?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors">Tolak</button>
                                                </form>
                                            </div>
                                        @elseif(Auth::user()->role !== 'admin' && $report->status === 'pending')
                                            <form action="{{ route('service-reports.destroy', $report->id) }}" method="POST" onsubmit="return confirm('Batalkan laporan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 font-medium bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors text-xs">Batal</button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400 italic">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->role === 'admin' ? 6 : 5 }}" class="px-6 py-12 text-center text-emerald-500 font-medium">Belum ada laporan pekerjaan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    @if(Auth::user()->role !== 'admin')
    <!-- Modal Input Pekerjaan -->
    <div id="addReportModal" class="fixed inset-0 z-50 hidden bg-emerald-900/40 backdrop-blur-sm overflow-y-auto h-full w-full flex items-center justify-center">
        <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-xl border border-emerald-100">
            <div class="flex items-center justify-between p-5 border-b border-emerald-50">
                <h3 class="text-lg font-black text-emerald-900">Input Pekerjaan</h3>
                <button onclick="document.getElementById('addReportModal').classList.add('hidden')" class="text-emerald-400 hover:text-emerald-600 hover:bg-emerald-50 p-1.5 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <form action="{{ route('service-reports.store') }}" method="POST" class="p-5">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-1.5">Pilih Layanan</label>
                        <select name="service_id" required class="w-full bg-emerald-50/50 border border-emerald-200 text-emerald-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                            <option value="">-- Pilih Layanan --</option>
                            @foreach($services as $svc)
                                <option value="{{ $svc->id }}">{{ $svc->name }} - Rp {{ number_format($svc->price, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-emerald-600 mt-2">Harga otomatis mengikuti tarif master data layanan.</p>
                    </div>
                </div>
                
                <div class="mt-6 flex gap-3">
                    <button type="button" onclick="document.getElementById('addReportModal').classList.add('hidden')" class="w-full px-4 py-2.5 text-sm font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="w-full px-4 py-2.5 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-lg shadow-emerald-200 transition-colors">Submit Laporan</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</x-app-layout>
