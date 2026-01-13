<x-app-layout>
    @section('header')
    <div class="relative z-10 text-center">
        <div class="absolute -left-10 -top-10 w-40 h-40 bg-emerald-400/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-400/10 rounded-full blur-3xl pointer-events-none"></div>

        <h2 class="font-black text-3xl tracking-tight text-slate-800 relative inline-block">
            Pusat <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Laporan</span>
            <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-12 h-1 bg-emerald-500 rounded-full"></div>
        </h2>
        <p class="text-slate-500 text-sm mt-3">Pilih kategori laporan untuk melihat data dan mencetak PDF</p>
    </div>
    @endsection

    <div class="py-8" x-data="{ activeTab: 'omzet' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-wrap justify-center gap-2 mb-8 p-1.5 bg-white rounded-2xl border border-slate-100 shadow-sm w-fit mx-auto">
                <button @click="activeTab = 'omzet'" :class="activeTab === 'omzet' ? 'bg-emerald-500 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'" class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all">1. Keuangan</button>
                <button @click="activeTab = 'kinerja'" :class="activeTab === 'kinerja' ? 'bg-emerald-500 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'" class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all">2. Kinerja</button>
                <button @click="activeTab = 'stok'" :class="activeTab === 'stok' ? 'bg-emerald-500 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'" class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all">3. Stok Barang</button>
                <button @click="activeTab = 'gaji'" :class="activeTab === 'gaji' ? 'bg-emerald-500 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'" class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all">4. Penggajian</button>
                <button @click="activeTab = 'absensi'" :class="activeTab === 'absensi' ? 'bg-emerald-500 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'" class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all">5. Absensi</button>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden min-h-[400px]">

                <div x-show="activeTab === 'omzet'" x-transition.opacity>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Laporan Omzet</h3>
                            <p class="text-xs text-slate-500">Preview 6 bulan terakhir.</p>
                        </div>
                        <a href="{{ route('reports.print', ['type' => 'omzet']) }}" target="_blank" class="flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Laporan Omzet
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">Bulan</th>
                                    <th class="px-6 py-4 text-center">Transaksi</th>
                                    <th class="px-6 py-4 text-right">Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($revenueReport as $rev)
                                <tr>
                                    <td class="px-6 py-4 font-bold">{{ \Carbon\Carbon::parse($rev->month)->translatedFormat('F Y') }}</td>
                                    <td class="px-6 py-4 text-center">{{ $rev->total_transactions }}</td>
                                    <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($rev->total_revenue, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div x-show="activeTab === 'kinerja'" x-transition.opacity style="display: none;">
                    <div class="p-6 border-b border-slate-100 bg-blue-50/50 flex justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Kinerja Karyawan</h3>
                            <p class="text-xs text-slate-500">Top 5 Karyawan Rajin.</p>
                        </div>
                        <a href="{{ route('reports.print', ['type' => 'kinerja']) }}" target="_blank" class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-xs font-bold rounded-lg shadow hover:bg-blue-700 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Laporan Kinerja
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">Nama</th>
                                    <th class="px-6 py-4 text-center">Layanan</th>
                                    <th class="px-6 py-4 text-right">Total Omzet</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($topEmployees as $emp)
                                <tr>
                                    <td class="px-6 py-4 font-bold">{{ $emp->user->name }}</td>
                                    <td class="px-6 py-4 text-center">{{ $emp->total_services }} Customer</td>
                                    <td class="px-6 py-4 text-right font-bold text-blue-600">Rp {{ number_format($emp->total_generated, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div x-show="activeTab === 'stok'" x-transition.opacity style="display: none;">
                    <div class="p-6 border-b border-slate-100 bg-orange-50/50 flex justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Stok Barang</h3>
                            <p class="text-xs text-slate-500">Preview 10 Barang Teratas.</p>
                        </div>
                        <a href="{{ route('reports.print', ['type' => 'stok']) }}" target="_blank" class="flex items-center gap-2 px-4 py-2 bg-orange-600 text-white text-xs font-bold rounded-lg shadow hover:bg-orange-700 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Laporan Stok
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">Barang</th>
                                    <th class="px-6 py-4 text-right">Harga</th>
                                    <th class="px-6 py-4 text-center">Stok Sisa</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($stockReport as $stock)
                                <tr>
                                    <td class="px-6 py-4 font-bold">{{ $stock->name }}</td>
                                    <td class="px-6 py-4 text-right">Rp {{ number_format($stock->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-center {{ $stock->stock <= 5 ? 'text-red-500 font-bold' : '' }}">{{ $stock->stock }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div x-show="activeTab === 'gaji'" x-transition.opacity style="display: none;">
                    <div class="p-6 border-b border-slate-100 bg-purple-50/50 flex justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Riwayat Gaji</h3>
                            <p class="text-xs text-slate-500">Preview penggajian.</p>
                        </div>
                        <a href="{{ route('reports.print', ['type' => 'gaji']) }}" target="_blank" class="flex items-center gap-2 px-4 py-2 bg-purple-600 text-white text-xs font-bold rounded-lg shadow hover:bg-purple-700 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Laporan Gaji
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">Periode</th>
                                    <th class="px-6 py-4 text-center">Jml Karyawan</th>
                                    <th class="px-6 py-4 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($payrollReport as $pay)
                                <tr>
                                    <td class="px-6 py-4 font-bold">{{ $pay->month }}</td>
                                    <td class="px-6 py-4 text-center">{{ $pay->total_employees_paid }}</td>
                                    <td class="px-6 py-4 text-right font-bold text-purple-600">Rp {{ number_format($pay->total_expense, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div x-show="activeTab === 'absensi'" x-transition.opacity style="display: none;">
                    <div class="p-6 border-b border-slate-100 bg-teal-50/50 flex justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Absensi</h3>
                            <p class="text-xs text-slate-500">Kehadiran bulan ini.</p>
                        </div>
                        <a href="{{ route('reports.print', ['type' => 'absensi']) }}" target="_blank" class="flex items-center gap-2 px-4 py-2 bg-teal-600 text-white text-xs font-bold rounded-lg shadow hover:bg-teal-700 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Laporan Absensi
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">Nama</th>
                                    <th class="px-6 py-4">Jabatan</th>
                                    <th class="px-6 py-4 text-right">Total Hadir</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($attendanceReport as $att)
                                <tr>
                                    <td class="px-6 py-4 font-bold">{{ $att->name }}</td>
                                    <td class="px-6 py-4 uppercase text-xs">{{ $att->role }}</td>
                                    <td class="px-6 py-4 text-right">{{ $att->attendances_count }} Hari</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>