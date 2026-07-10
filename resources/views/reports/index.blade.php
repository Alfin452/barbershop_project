<x-app-layout>
    @section('header')
    <div class="relative z-10 text-center">
        <div class="absolute -left-10 -top-10 w-40 h-40 bg-emerald-400/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-400/10 rounded-full blur-3xl pointer-events-none"></div>

        <h2 class="font-black text-3xl tracking-tight text-slate-800 relative inline-block">
            Laporan <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">
                @php
                    $titles = [
                        'omzet' => 'Keuangan',
                        'kinerja' => 'Kinerja',
                        'stok' => 'Stok Barang',
                        'top_services' => 'Layanan Terlaris',
                        'top_customers' => 'Pelanggan Loyal',
                        'busiest_days' => 'Tren Hari Sibuk',
                        'stock_movement' => 'Mutasi Stok',
                        'equipment_assets' => 'Aset Peralatan',
                        'booking_analytics' => 'Analisis Booking',
                        'profit_loss' => 'Laba Rugi'
                    ];
                @endphp
                {{ $titles[$tab] ?? 'Analitik' }}
            </span>
            <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-12 h-1 bg-emerald-500 rounded-full"></div>
        </h2>
        <p class="text-slate-500 text-sm mt-3">Pilih kategori laporan untuk melihat data dan mencetak PDF</p>
    </div>
    @endsection

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden min-h-[400px]">

                @if($tab === 'omzet')
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Laporan Omzet</h3>
                            <p class="text-xs text-slate-500">
                                @if($isDaily)
                                    Harian ({{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }})
                                @else
                                    Bulanan ({{ \Carbon\Carbon::parse($startDate)->translatedFormat('M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('M Y') }})
                                @endif
                            </p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="omzet">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'omzet', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">Periode</th>
                                    <th class="px-6 py-4 text-center">Transaksi</th>
                                    <th class="px-6 py-4 text-right">Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($data as $rev)
                                <tr>
                                    <td class="px-6 py-4 font-bold">
                                        @if($isDaily)
                                            {{ \Carbon\Carbon::parse($rev->period)->translatedFormat('d F Y') }}
                                        @else
                                            {{ \Carbon\Carbon::parse($rev->period)->translatedFormat('F Y') }}
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">{{ $rev->total_transactions }}</td>
                                    <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($rev->total_revenue, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @elseif($tab === 'kinerja')
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Kinerja Karyawan</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="kinerja">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'kinerja', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Cetak PDF
                            </a>
                        </div>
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
                                @foreach($data as $emp)
                                <tr>
                                    <td class="px-6 py-4 font-bold">{{ $emp->user->name }}</td>
                                    <td class="px-6 py-4 text-center">{{ $emp->total_services }} Customer</td>
                                    <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($emp->total_generated, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @elseif($tab === 'stok')
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Stok Barang</h3>
                            <p class="text-xs text-slate-500">Menampilkan {{ count($data) }} Barang.</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="stok">
                                <select name="stock_status" class="text-sm border-slate-200 rounded-lg py-1.5">
                                    <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Stok</option>
                                    <option value="menipis" {{ $status === 'menipis' ? 'selected' : '' }}>Menipis (1-5)</option>
                                    <option value="habis" {{ $status === 'habis' ? 'selected' : '' }}>Habis (0)</option>
                                </select>
                                <select name="sort_by" class="text-sm border-slate-200 rounded-lg py-1.5">
                                    <option value="lowest" {{ $sort === 'lowest' ? 'selected' : '' }}>Terendah</option>
                                    <option value="highest" {{ $sort === 'highest' ? 'selected' : '' }}>Tertinggi</option>
                                    <option value="name" {{ $sort === 'name' ? 'selected' : '' }}>A-Z</option>
                                </select>
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Urutkan</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'stok', 'stock_status' => $status, 'sort_by' => $sort]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Cetak PDF
                            </a>
                        </div>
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
                                @foreach($data as $stock)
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

                @elseif($tab === 'top_services')
                <!-- Top Services Tab -->
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Layanan Terlaris</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="top_services">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'top_services', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg> Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-1">
                            <canvas id="topServicesChart"></canvas>
                        </div>
                        <div class="md:col-span-2 overflow-x-auto border border-slate-100 rounded-xl">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                    <tr>
                                        <th class="px-6 py-4">Layanan</th>
                                        <th class="px-6 py-4 text-center">Jumlah Dipesan</th>
                                        <th class="px-6 py-4 text-right">Total Pendapatan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @foreach($data as $item)
                                    <tr>
                                        <td class="px-6 py-4 font-bold">{{ $item->service->name ?? 'Layanan Terhapus' }}</td>
                                        <td class="px-6 py-4 text-center">{{ $item->total_qty }}x</td>
                                        <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                    @if(count($data) === 0)
                                    <tr><td colspan="3" class="px-6 py-8 text-center text-slate-500">Tidak ada data di periode ini.</td></tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @elseif($tab === 'top_customers')
                <!-- Top Customers Tab -->
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Pelanggan Loyal</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="top_customers">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'top_customers', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg> Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">Nama Pelanggan</th>
                                    <th class="px-6 py-4">No. HP</th>
                                    <th class="px-6 py-4 text-center">Total Kunjungan</th>
                                    <th class="px-6 py-4 text-right">Total Belanja</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($data as $cust)
                                <tr>
                                    <td class="px-6 py-4 font-bold">{{ $cust->customer->name ?? 'Pelanggan Umum' }}</td>
                                    <td class="px-6 py-4">{{ $cust->customer->phone ?? '-' }}</td>
                                    <td class="px-6 py-4 text-center font-bold">{{ $cust->total_visits }}x</td>
                                    <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($cust->total_spent, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @elseif($tab === 'busiest_days')
                <!-- Busiest Days Tab -->
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Tren Hari Sibuk</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="busiest_days">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'busiest_days', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg> Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="mb-8 h-64 w-full flex justify-center">
                            <canvas id="busiestDaysChart"></canvas>
                        </div>
                        <div class="overflow-x-auto border border-slate-100 rounded-xl">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                    <tr>
                                        <th class="px-6 py-4">Hari</th>
                                        <th class="px-6 py-4 text-center">Total Kunjungan</th>
                                        <th class="px-6 py-4 text-right">Total Pendapatan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @php
                                        $hariIndo = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
                                    @endphp
                                    @foreach($data as $day)
                                    <tr>
                                        <td class="px-6 py-4 font-bold">{{ $hariIndo[$day->day_name] ?? $day->day_name }}</td>
                                        <td class="px-6 py-4 text-center">{{ $day->total_visits }}</td>
                                        <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($day->total_revenue, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @elseif($tab === 'stock_movement')
                <!-- Stock Movement Tab -->
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Mutasi Stok Barang</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="stock_movement">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'stock_movement', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg> Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">Nama Barang</th>
                                    <th class="px-6 py-4 text-center">Stok Masuk (In)</th>
                                    <th class="px-6 py-4 text-center">Stok Keluar (Out)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($data as $mov)
                                <tr>
                                    <td class="px-6 py-4 font-bold">{{ $mov->product->name ?? 'Barang Terhapus' }}</td>
                                    <td class="px-6 py-4 text-center text-emerald-600 font-bold">+{{ $mov->total_in }}</td>
                                    <td class="px-6 py-4 text-center text-red-500 font-bold">-{{ $mov->total_out }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @elseif($tab === 'equipment_assets')
                <!-- Equipment Assets Tab -->
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Kondisi Aset Peralatan</h3>
                            <p class="text-xs text-slate-500">Statistik Peralatan Barbershop.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('reports.print', ['type' => 'equipment_assets']) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg> Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-1">
                            <canvas id="equipmentChart"></canvas>
                        </div>
                        <div class="md:col-span-2 overflow-x-auto border border-slate-100 rounded-xl">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                    <tr>
                                        <th class="px-6 py-4">Kondisi</th>
                                        <th class="px-6 py-4 text-center">Total Item</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @foreach($data as $eq)
                                    <tr>
                                        <td class="px-6 py-4 font-bold">{{ $eq->condition }}</td>
                                        <td class="px-6 py-4 text-center font-bold">{{ $eq->total_qty }} Item</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @elseif($tab === 'booking_analytics')
                <!-- Booking Analytics Tab -->
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Analisis Keberhasilan Booking</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="booking_analytics">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'booking_analytics', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg> Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">Status Booking</th>
                                    <th class="px-6 py-4 text-center">Total Reservasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($data as $b)
                                <tr>
                                    <td class="px-6 py-4 font-bold">
                                        @if($b->status === 'Pending')
                                            <span class="text-yellow-600">Menunggu (Pending)</span>
                                        @elseif($b->status === 'Confirmed')
                                            <span class="text-emerald-600">Selesai (Confirmed)</span>
                                        @else
                                            <span class="text-red-500">Dibatalkan (Cancelled)</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center font-bold">{{ $b->total }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @elseif($tab === 'profit_loss')
                <!-- Profit Loss Tab -->
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Laporan Laba Rugi</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="profit_loss">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'profit_loss', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg> Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-emerald-50 rounded-2xl p-6 border border-emerald-100 text-center">
                                <p class="text-emerald-600 text-sm font-bold mb-1">Total Pendapatan (Omzet)</p>
                                <h3 class="text-3xl font-black text-emerald-700">Rp {{ number_format($data['revenue'], 0, ',', '.') }}</h3>
                            </div>
                            <div class="bg-red-50 rounded-2xl p-6 border border-red-100 text-center">
                                <p class="text-red-600 text-sm font-bold mb-1">Total Pengeluaran (Operasional)</p>
                                <h3 class="text-3xl font-black text-red-700">Rp {{ number_format($data['expense'], 0, ',', '.') }}</h3>
                            </div>
                            <div class="{{ $data['profit'] >= 0 ? 'bg-blue-50 border-blue-100' : 'bg-orange-50 border-orange-100' }} rounded-2xl p-6 border text-center">
                                <p class="{{ $data['profit'] >= 0 ? 'text-blue-600' : 'text-orange-600' }} text-sm font-bold mb-1">Laba Bersih</p>
                                <h3 class="text-3xl font-black {{ $data['profit'] >= 0 ? 'text-blue-700' : 'text-orange-700' }}">Rp {{ number_format($data['profit'], 0, ',', '.') }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        @if($tab === 'top_services' && count($data) > 0)
                            new Chart(document.getElementById('topServicesChart'), {
                                type: 'doughnut',
                                data: {
                                    labels: {!! json_encode($data->map(fn($i) => $i->service->name ?? 'Lainnya')) !!},
                                    datasets: [{
                                        data: {!! json_encode($data->pluck('total_qty')) !!},
                                        backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#6366f1', '#ec4899', '#8b5cf6']
                                    }]
                                },
                                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
                            });
                        @elseif($tab === 'equipment_assets' && count($data) > 0)
                            new Chart(document.getElementById('equipmentChart'), {
                                type: 'pie',
                                data: {
                                    labels: {!! json_encode($data->pluck('condition')) !!},
                                    datasets: [{
                                        data: {!! json_encode($data->pluck('total_qty')) !!},
                                        backgroundColor: ['#10b981', '#f59e0b', '#ef4444']
                                    }]
                                },
                                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
                            });
                        @elseif($tab === 'busiest_days' && count($data) > 0)
                            @php
                                $hariIndoList = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
                                $labels = $data->map(fn($d) => $hariIndoList[$d->day_name] ?? $d->day_name);
                            @endphp
                            new Chart(document.getElementById('busiestDaysChart'), {
                                type: 'bar',
                                data: {
                                    labels: {!! json_encode($labels) !!},
                                    datasets: [{
                                        label: 'Total Kunjungan',
                                        data: {!! json_encode($data->pluck('total_visits')) !!},
                                        backgroundColor: '#10b981'
                                    }]
                                },
                                options: { responsive: true, maintainAspectRatio: false }
                            });
                        @endif
                    });
                </script>

            </div>
        </div>
    </div>
</x-app-layout>