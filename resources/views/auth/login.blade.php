<x-guest-layout>
    <div class="flex min-h-screen bg-white">

        <div class="hidden lg:flex w-1/2 bg-slate-900 relative overflow-hidden items-center justify-center">
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-900 to-slate-900 z-0"></div>
            <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#10b981 1px, transparent 1px); background-size: 32px 32px;"></div>

            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl"></div>

            <div class="relative z-10 text-center px-12 w-full max-w-xl">
                <div class="w-16 h-16 bg-emerald-500 rounded-2xl mx-auto flex items-center justify-center text-white mb-4 shadow-2xl shadow-emerald-500/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0 0L3 3" />
                    </svg>
                </div>
                <h2 class="text-3xl font-black text-white tracking-tight">Hijau Daun</h2>
                @if($role === 'karyawan')
                <div x-data="jobBoard()" x-init="fetchJobs()" class="mt-8 text-left w-full mx-auto">
                    
                    <!-- Header Live Antrean -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8 px-2">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-lg shadow-emerald-500/30 flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-3xl font-black text-white tracking-tight leading-none mb-1.5">Live Board</h3>
                                <p class="text-xs font-bold text-emerald-400/80 uppercase tracking-widest">Real-time Task</p>
                            </div>
                        </div>
                        
                        <div class="px-5 py-2.5 rounded-2xl bg-slate-800/80 border border-slate-700 shadow-inner flex items-center gap-3 backdrop-blur-md w-fit self-start sm:self-auto">
                            <div class="relative flex h-3 w-3">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.8)]"></span>
                            </div>
                            <div class="flex items-baseline gap-2 border-l border-slate-700 pl-4">
                                <span x-text="jobs.length" class="text-emerald-400 font-black text-2xl leading-none font-mono"></span>
                                <span class="text-slate-300 text-xs font-bold uppercase tracking-widest">Antrean</span>
                            </div>
                        </div>
                    </div>

                    <!-- Container List -->
                    <div class="bg-slate-800/40 backdrop-blur-xl rounded-3xl p-2 border border-white/10 shadow-2xl h-[420px] overflow-hidden flex flex-col">
                        
                        <div class="flex-1 overflow-y-auto p-4 space-y-4 custom-scrollbar">
                            
                            <!-- State: Loading -->
                            <template x-if="loading && jobs.length === 0">
                                <div class="h-full flex flex-col items-center justify-center text-slate-400 space-y-4 animate-pulse">
                                    <div class="w-12 h-12 rounded-full border-4 border-emerald-500/30 border-t-emerald-500 animate-spin"></div>
                                    <p class="font-medium tracking-wide">Menghubungkan ke server...</p>
                                </div>
                            </template>

                            <!-- State: Kosong -->
                            <template x-if="!loading && jobs.length === 0">
                                <div class="h-full flex flex-col items-center justify-center text-slate-400 opacity-70 transition-all hover:opacity-100">
                                    <svg class="w-20 h-20 mb-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <p class="text-lg font-medium text-slate-300">Belum ada antrean.</p>
                                    <p class="text-sm text-slate-500 mt-1">Sistem siap menerima booking baru.</p>
                                </div>
                            </template>

                            <!-- State: Ada Data -->
                            <template x-for="(job, index) in jobs" :key="job.id">
                                <div class="group relative bg-white/5 hover:bg-white/10 transition-all duration-300 rounded-2xl p-5 border border-white/5 hover:border-emerald-500/30 shadow-lg"
                                     x-bind:style="'animation: slideIn 0.3s ease-out forwards ' + (index * 0.1) + 's; opacity: 0;'">
                                    
                                    <!-- Aksen garis hijau -->
                                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1.5 h-0 bg-emerald-400 rounded-r-full transition-all duration-300 group-hover:h-3/4"></div>

                                    <div class="flex justify-between items-start">
                                        <div class="pl-3">
                                            <div class="flex items-center gap-2 mb-1.5">
                                                <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                <span class="text-sm text-emerald-300 font-bold tracking-wider" x-text="job.time"></span>
                                            </div>
                                            <h4 class="text-2xl text-white font-black tracking-tight" x-text="job.customer_name"></h4>
                                        </div>
                                        <div class="bg-slate-900/80 px-3 py-1.5 rounded-xl border border-slate-700/50 flex flex-col items-center shadow-inner">
                                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-0.5">Item</span>
                                            <span class="text-lg text-emerald-400 font-black leading-none" x-text="job.items_count"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4 pt-4 border-t border-white/10 flex items-center pl-3">
                                        <div class="w-8 h-8 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-400 mr-3 border border-emerald-500/30">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                        </div>
                                        <div>
                                            <p class="text-xs text-slate-400">Dikerjakan oleh:</p>
                                            <p class="text-sm text-white font-bold" x-text="job.assigned_to"></p>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <style>
                    @keyframes slideIn {
                        from { opacity: 0; transform: translateY(10px); }
                        to { opacity: 1; transform: translateY(0); }
                    }
                    /* Custom Scrollbar for dark mode */
                    .custom-scrollbar::-webkit-scrollbar {
                        width: 6px;
                    }
                    .custom-scrollbar::-webkit-scrollbar-track {
                        background: rgba(255, 255, 255, 0.02);
                        border-radius: 10px;
                    }
                    .custom-scrollbar::-webkit-scrollbar-thumb {
                        background: rgba(255, 255, 255, 0.1);
                        border-radius: 10px;
                    }
                    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                        background: rgba(255, 255, 255, 0.2);
                    }
                </style>

                <script>
                    function jobBoard() {
                        return {
                            jobs: [],
                            loading: true,
                            fetchJobs() {
                                fetch('{{ route("bookings.live") }}')
                                    .then(res => res.json())
                                    .then(data => {
                                        this.jobs = data;
                                        this.loading = false;
                                    })
                                    .catch(err => console.error(err));
                                
                                setInterval(() => {
                                    fetch('{{ route("bookings.live") }}')
                                        .then(res => res.json())
                                        .then(data => {
                                            this.jobs = data;
                                        });
                                }, 5000);
                            }
                        }
                    }
                </script>
                @else
                <p class="text-emerald-100/70 text-lg leading-relaxed">
                    Sistem manajemen barbershop profesional untuk mengelola bisnis Anda secara rahasia dan aman.
                </p>
                @endif
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-24 bg-white">
            <div class="w-full max-w-md space-y-8">

                <div class="lg:hidden text-center mb-8">
                    <div class="w-12 h-12 bg-emerald-600 rounded-xl mx-auto flex items-center justify-center text-white mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0 0L3 3" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800">Hijau Daun</h2>
                </div>

                <div>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">
                        @if($role === 'admin')
                            Portal Admin
                        @elseif($role === 'owner')
                            Portal Owner
                        @else
                            Portal Karyawan
                        @endif
                    </h2>
                    <p class="mt-2 text-sm text-slate-500">
                        @if($role === 'admin')
                            Silakan masukkan akun administrator Anda.
                        @elseif($role === 'owner')
                            Silakan masukkan akun Owner Anda untuk memantau bisnis.
                        @else
                            Silakan masukkan akun karyawan Anda.
                        @endif
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ $postUrl }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Email Address</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                            class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500 font-medium text-slate-700 bg-slate-50 placeholder-slate-400 transition-all"
                            placeholder="nama@email.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500 font-medium text-slate-700 bg-slate-50 placeholder-slate-400 transition-all"
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500" name="remember">
                            <span class="ms-2 text-sm text-slate-500">Ingat Saya</span>
                        </label>

                        @if (Route::has('password.request'))
                        <a class="text-sm font-bold text-emerald-600 hover:text-emerald-800 transition-colors" href="{{ route('password.request') }}">
                            Lupa Password?
                        </a>
                        @endif
                    </div>

                    <button type="submit" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-lg shadow-emerald-200 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all transform hover:-translate-y-1">
                        Masuk ke Dashboard
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>