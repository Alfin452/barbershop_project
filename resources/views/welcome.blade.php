<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Barbershop') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-slate-50 font-sans text-slate-800">

    <nav class="absolute top-0 w-full z-50 px-6 py-6 flex justify-between items-center max-w-7xl mx-auto left-0 right-0">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-emerald-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-emerald-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0 0L3 3" />
                </svg>
            </div>
            <span class="font-bold text-xl tracking-tight text-slate-800">Hijau Daun</span>
        </div>

        @if (Route::has('login'))
        <div class="flex gap-4">
            @auth
            <a href="{{ url('/dashboard') }}" class="font-bold text-slate-700 hover:text-emerald-600 transition">Dashboard</a>
            @else
            <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-sm shadow-lg shadow-emerald-200 hover:bg-emerald-700 hover:-translate-y-0.5 transition-all">Masuk / Login</a>
            @endauth
        </div>
        @endif
    </nav>

    <div class="relative min-h-screen flex flex-col justify-center overflow-hidden pt-20 pb-10">
        <div class="absolute top-20 right-0 w-96 h-96 bg-emerald-200/40 rounded-full blur-3xl -mr-20"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-teal-200/40 rounded-full blur-3xl -ml-20"></div>

        <div class="relative max-w-7xl mx-auto px-6 z-10 w-full mt-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                <!-- Text Area -->
                <div class="text-left">
                    <span class="inline-block py-1.5 px-4 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-600 text-xs font-bold uppercase tracking-widest mb-6">
                        Sistem Manajemen Terbaik
                    </span>
                    <h1 class="text-5xl md:text-7xl font-black text-slate-900 mb-6 tracking-tight leading-tight">
                        Kelola Barbershop <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Tanpa Ribet.</span>
                    </h1>
                    <p class="text-lg text-slate-500 mb-10 max-w-xl leading-relaxed">
                        Aplikasi kasir, manajemen stok, penggajian, dan absensi karyawan yang terintegrasi dalam satu platform modern.
                    </p>

                    <div class="flex justify-start gap-4">
                        <a href="{{ route('login') }}" class="px-8 py-4 rounded-2xl bg-slate-900 text-white font-bold text-lg shadow-xl shadow-slate-300 hover:bg-emerald-600 transition-all transform hover:-translate-y-1">
                            Mulai Sekarang
                        </a>
                    </div>
                </div>

                <!-- Live Board Area -->
                <div class="relative w-full max-w-md mx-auto lg:ml-auto lg:mr-0">
                    <div class="absolute inset-0 bg-gradient-to-tr from-emerald-300 to-teal-400 transform skew-y-2 rounded-3xl -z-10 shadow-lg shadow-emerald-200/50"></div>
                    
                    <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white p-6 md:p-8 h-[450px] flex flex-col">
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                            <div>
                                <h2 class="text-2xl font-black text-slate-800 flex items-center gap-2">
                                    <svg class="w-6 h-6 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    Live Board
                                </h2>
                                <p class="text-sm text-slate-500 mt-1">Antrian booking secara real-time</p>
                            </div>
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                            </span>
                        </div>
                        
                        <div id="landing-live-queue" class="flex-1 overflow-y-auto space-y-3 pr-2">
                            <div class="flex items-center justify-center h-full text-slate-400 text-sm font-medium">
                                Memuat antrian...
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 mt-32 w-full z-10 relative">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 bg-white rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:border-emerald-100 transition-all group">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Kasir Pintar</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Catat transaksi dengan cepat, hitung kembalian otomatis, dan cetak struk profesional.</p>
                </div>

                <div class="p-8 bg-white rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:border-emerald-100 transition-all group">
                    <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Payroll & Gaji</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Hitung gaji karyawan, kelola bonus, dan cetak slip gaji digital dengan mudah.</p>
                </div>

                <div class="p-8 bg-white rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:border-emerald-100 transition-all group">
                    <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Absensi Modern</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Pantau kehadiran karyawan secara real-time dengan sistem shift yang fleksibel.</p>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="text-center py-8 text-slate-400 text-sm mt-auto relative z-10">
        &copy; {{ date('Y') }} Hijau Daun Barbershop System. All rights reserved.
    </footer>

    <script>
        function fetchLiveQueue() {
            fetch('{{ route("bookings.live") }}')
                .then(res => res.json())
                .then(data => {
                    const container = document.getElementById('landing-live-queue');
                    if(!Array.isArray(data) || data.length === 0) {
                        container.innerHTML = '<div class="flex items-center justify-center h-full text-slate-400 text-sm font-medium italic">Belum ada antrian.</div>';
                        return;
                    }

                    let html = '';
                    data.forEach((booking, index) => {
                        const isNew = index === 0;
                        html += `
                            <div class="p-4 rounded-2xl border transition-all ${isNew ? 'bg-emerald-50 border-emerald-200' : 'bg-slate-50 border-slate-100'}">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="text-xs font-bold ${isNew ? 'text-emerald-600' : 'text-slate-500'} mb-1">
                                            ${booking.time} 
                                            ${isNew ? '<span class="inline-block ml-1 w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>' : ''}
                                        </p>
                                        <p class="font-bold text-slate-800 text-base">${booking.customer_name}</p>
                                    </div>
                                    ${booking.assigned_to ? `<div class="text-right"><p class="text-[10px] text-slate-400 font-bold uppercase">Karyawan</p><p class="text-xs font-bold text-slate-700">${booking.assigned_to}</p></div>` : ''}
                                </div>
                            </div>
                        `;
                    });
                    
                    if(container.innerHTML !== html) {
                        container.innerHTML = html;
                    }
                })
                .catch(err => console.error(err));
        }

        setInterval(fetchLiveQueue, 4000);
        fetchLiveQueue();
    </script>
</body>
</html>