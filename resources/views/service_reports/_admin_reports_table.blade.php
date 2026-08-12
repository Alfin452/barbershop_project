<div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500 font-semibold">
                    <th class="px-6 py-4">Tanggal</th>
                    @if(Auth::user()->role === 'admin')
                    <th class="px-6 py-4">Karyawan</th>
                    @endif
                    <th class="px-6 py-4">Layanan</th>
                    <th class="px-6 py-4">Harga</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($reports as $report)
                    <tr class="hover:bg-slate-50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800">{{ $report->created_at->translatedFormat('d F Y') }}</div>
                            <div class="text-sm text-emerald-600 font-semibold">{{ $report->created_at->format('H:i') }} WITA</div>
                        </td>
                        @if(Auth::user()->role === 'admin')
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-700">{{ $report->user->name }}</div>
                        </td>
                        @endif
                        <td class="px-6 py-4">
                            <span class="font-medium text-slate-700">{{ $report->service->name ?? 'Paket Booking' }}</span>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-700">
                            Rp {{ number_format($report->price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($report->status === 'pending')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 shadow-sm animate-pulse">Menunggu</span>
                            @elseif($report->status === 'verified')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700" title="Oleh: {{ $report->verifier->name ?? '-' }}">Disetujui</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Ditolak</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @if($report->booking)
                                    @php
                                        $bData = [
                                            'id' => $report->booking->id,
                                            'name' => $report->booking->customer_name,
                                            'phone' => $report->booking->customer_phone ?? '-',
                                            'time' => $report->booking->booking_time->format('d M Y H:i'),
                                            'services' => $report->booking->services ?? [],
                                            'products' => $report->booking->products ?? [],
                                            'total' => $report->price
                                        ];
                                    @endphp
                                    <button type="button" data-booking="{{ json_encode($bData) }}" onclick="showBookingDetails(JSON.parse(this.dataset.booking))" class="p-2 text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors" title="Detail Pesanan">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </button>
                                @endif
                                @if(Auth::user()->role === 'admin' && $report->status === 'pending')
                                    <form action="{{ route('service-reports.verify', $report->id) }}" method="POST" onsubmit="return confirm('Setujui laporan kinerja ini?');" class="inline-block">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="verified">
                                        <button type="submit" class="p-2 text-emerald-600 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition-colors" title="Setujui">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </button>
                                    </form>
                                    <form action="{{ route('service-reports.verify', $report->id) }}" method="POST" onsubmit="return confirm('Tolak laporan kinerja ini?');" class="inline-block">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="p-2 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors" title="Tolak">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </form>
                                @elseif(Auth::user()->role !== 'admin' && $report->status === 'pending')
                                    <form action="{{ route('service-reports.destroy', $report->id) }}" method="POST" onsubmit="return confirm('Batalkan laporan ini?');" class="inline-block">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-400 hover:text-red-600 bg-white border border-slate-200 hover:border-red-200 rounded-lg transition-colors" title="Batal">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 italic">Selesai</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ Auth::user()->role === 'admin' ? 6 : 5 }}" class="px-6 py-12 text-center text-slate-400">
                            Belum ada laporan pekerjaan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
