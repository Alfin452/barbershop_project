<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kinerja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            @page { size: A4 portrait; margin: 15mm; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; background-color: white !important; }
            .no-print { display: none; }
            .shadow-sm { box-shadow: none !important; border: none !important; }
            .max-w-4xl { max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
        }
    </style>
</head>
<body onload="setTimeout(() => window.print(), 500)" class="bg-slate-50 text-slate-800 font-sans antialiased p-8 print:p-0 print:bg-white">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-slate-200 print:max-w-none print:shadow-none print:border-0 print:rounded-none print:p-0">
        <div class="border-b-2 border-emerald-500 pb-6 mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-black text-emerald-600">{{ $setting->shop_name ?? 'Barbershop' }}</h1>
                <p class="text-slate-500 mt-1 font-medium">Laporan Kinerja Karyawan<br><span class="text-xs">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</span></p>
            </div>
            <div class="text-right">
                <p class="text-sm font-bold text-slate-800">Tanggal Cetak</p>
                <p class="text-xs text-slate-500">{{ now()->translatedFormat('d F Y') }}</p>
            </div>
        </div>
        
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-emerald-50 text-emerald-800 text-sm uppercase tracking-wide">
                    <th class="py-3 px-4 font-bold border-b border-emerald-200 rounded-tl-lg">Nama Karyawan</th>
                    <th class="py-3 px-4 font-bold border-b border-emerald-200 text-center">Pelanggan Dilayani</th>
                    <th class="py-3 px-4 font-bold border-b border-emerald-200 text-right rounded-tr-lg">Total Omzet</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($summary as $d)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="py-3 px-4 font-medium">{{ $d->user->name }}</td>
                    <td class="py-3 px-4 text-center">{{ $d->total_services }}</td>
                    <td class="py-3 px-4 text-right font-bold text-emerald-600">Rp {{ number_format($d->total_generated, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-8">
            <h2 class="text-xl font-bold text-slate-800 mb-2">Log Aktivitas Karyawan Terperinci</h2>
            
            @foreach($data as $userId => $reports)
                @php $employeeName = $reports->first()->user->name ?? 'Karyawan (Dihapus)'; @endphp
                <h3 class="text-lg font-bold text-slate-800 mt-6 mb-2 border-b-2 border-emerald-500 pb-2">
                    {{ $employeeName }} <span class="text-sm font-normal text-slate-500">({{ count($reports) }} aktivitas)</span>
                </h3>
                <table class="w-full text-left border-collapse text-sm mb-4">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600 uppercase tracking-wide text-xs">
                            <th class="py-2 px-3 font-bold border-b border-slate-200">Waktu</th>
                            <th class="py-2 px-3 font-bold border-b border-slate-200">Customer</th>
                            <th class="py-2 px-3 font-bold border-b border-slate-200">Layanan</th>
                            <th class="py-2 px-3 font-bold border-b border-slate-200 text-right">Omzet</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($reports as $rep)
                        <tr>
                            <td class="py-2 px-3 text-xs">{{ \Carbon\Carbon::parse($rep->verified_at)->format('d/m/y H:i') }}</td>
                            <td class="py-2 px-3 text-xs">{{ $rep->booking->customer->name ?? 'Umum' }}</td>
                            <td class="py-2 px-3 text-xs font-medium">{{ $rep->service->name ?? '-' }}</td>
                            <td class="py-2 px-3 text-right font-bold text-emerald-600 text-xs">Rp {{ number_format($rep->price, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endforeach
        </div>

        <div class="mt-12 text-center text-xs text-slate-400">
            <p>Laporan ini dicetak secara otomatis oleh sistem {{ $setting->shop_name ?? 'Barbershop' }}.</p>
        </div>
    </div>
</body>
</html>