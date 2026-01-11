<x-guest-layout>
    <div class="flex min-h-screen bg-white">

        <div class="hidden lg:flex w-1/2 bg-slate-900 relative overflow-hidden items-center justify-center">
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-900 to-slate-900 z-0"></div>
            <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#10b981 1px, transparent 1px); background-size: 32px 32px;"></div>

            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl"></div>

            <div class="relative z-10 text-center px-12">
                <div class="w-20 h-20 bg-emerald-500 rounded-2xl mx-auto flex items-center justify-center text-white mb-8 shadow-2xl shadow-emerald-500/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0 0L3 3" />
                    </svg>
                </div>
                <h2 class="text-4xl font-black text-white mb-4 tracking-tight">Hijau Daun</h2>
                <p class="text-emerald-100/70 text-lg leading-relaxed">
                    Sistem manajemen barbershop profesional untuk mengelola bisnis Anda dengan lebih efisien dan modern.
                </p>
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
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Selamat Datang</h2>
                    <p class="mt-2 text-sm text-slate-500">Silakan masukkan akun Anda untuk melanjutkan.</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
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