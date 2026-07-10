<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan</title>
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
                <p class="text-slate-500 mt-1 font-medium">
                    @if($isDaily)
                        Laporan Pendapatan Harian ({{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }})
                    @else
                        Laporan Pendapatan Bulanan ({{ \Carbon\Carbon::parse($startDate)->translatedFormat('M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('M Y') }})
                    @endif
                </p>
            </div>
            <div class="text-right">
                <p class="text-sm font-bold text-slate-800">Tanggal Cetak</p>
                <p class="text-xs text-slate-500">{{ now()->translatedFormat('d F Y') }}</p>
            </div>
        </div>
        
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-emerald-50 text-emerald-800 text-sm uppercase tracking-wide">
                    <th class="py-3 px-4 font-bold border-b border-emerald-200 rounded-tl-lg">Periode</th>
                    <th class="py-3 px-4 font-bold border-b border-emerald-200 text-center">Jumlah Transaksi</th>
                    <th class="py-3 px-4 font-bold border-b border-emerald-200 text-right rounded-tr-lg">Pendapatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($data as $d)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="py-3 px-4 font-medium">
                        @if($isDaily)
                            {{ \Carbon\Carbon::parse($d->period)->translatedFormat('d F Y') }}
                        @else
                            {{ \Carbon\Carbon::parse($d->period)->translatedFormat('F Y') }}
                        @endif
                    </td>
                    <td class="py-3 px-4 text-center">{{ $d->total_transactions }}</td>
                    <td class="py-3 px-4 text-right font-bold text-emerald-600">Rp {{ number_format($d->total_revenue, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-12 text-center text-xs text-slate-400">
            <p>Laporan ini dicetak secara otomatis oleh sistem {{ $setting->shop_name ?? 'Barbershop' }}.</p>
        </div>
    </div>
</body>
</html>