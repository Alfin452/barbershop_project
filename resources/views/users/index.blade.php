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
                    Dashboard <span class="mx-2 text-emerald-300">/</span> Admin
                </div>
                <h2 class="font-black text-3xl tracking-tight text-slate-800">
                    Data <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Karyawan</span>
                </h2>
            </div>

            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-user-modal')"
                class="group relative flex items-center justify-center gap-2 bg-slate-900 text-white px-6 py-3 rounded-xl shadow-lg shadow-slate-200 hover:shadow-xl hover:shadow-emerald-500/20 hover:-translate-y-1 transition-all duration-300">
                <svg class="w-5 h-5 text-emerald-400 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <span class="font-bold text-sm tracking-wide">Tambah Akun</span>
            </button>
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
                                <th class="px-6 py-4">Nama Lengkap</th>
                                <th class="px-6 py-4">Email / Username</th>
                                <th class="px-6 py-4 text-center">Jabatan</th>
                                <th class="px-6 py-4 text-center">Tanggal Gabung</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($users as $user)
                            <tr class="hover:bg-emerald-50/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-white shadow-sm
                                                    {{ $user->role == 'admin' ? 'bg-slate-800' : 'bg-emerald-500' }}">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <span class="font-bold text-slate-700 text-sm">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600 font-medium">
                                    {{ $user->email }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($user->role == 'admin')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        👑 OWNER / ADMIN
                                    </span>
                                    @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                        ✂️ KARYAWAN
                                    </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center text-slate-400 text-xs">
                                    {{ $user->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'edit-user-modal-{{ $user->id }}')"
                                            class="p-2 bg-white border border-slate-200 text-slate-400 rounded-lg hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 transition-all" title="Edit / Reset Password">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </button>

                                        @if(auth()->id() !== $user->id)
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin hapus akun {{ $user->name }}? Data Absensi & Gaji juga akan hilang.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 bg-white border border-slate-200 text-slate-400 rounded-lg hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-all" title="Hapus Akun">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                        @endif
                                    </div>

                                    <x-modal name="edit-user-modal-{{ $user->id }}" focusable>
                                        <div class="p-6 bg-white">
                                            <h2 class="text-lg font-bold text-slate-800 mb-6 pb-4 border-b border-slate-100">Edit Akun: {{ $user->name }}</h2>

                                            <form method="post" action="{{ route('users.update', $user->id) }}">
                                                @csrf @method('PUT')
                                                <div class="space-y-4">
                                                    <div>
                                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                                                        <input type="text" name="name" value="{{ $user->name }}" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-bold text-slate-700">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Email (Login)</label>
                                                        <input type="email" name="email" value="{{ $user->email }}" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium text-slate-700">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jabatan</label>
                                                        <select name="role" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium text-slate-700">
                                                            <option value="employee" {{ $user->role == 'employee' ? 'selected' : '' }}>Karyawan</option>
                                                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin / Owner</option>
                                                        </select>
                                                    </div>
                                                    <div class="pt-4 border-t border-slate-100">
                                                        <p class="text-xs text-orange-500 mb-2 font-bold">⚠️ Ganti Password (Opsional)</p>
                                                        <div class="grid grid-cols-2 gap-4">
                                                            <input type="password" name="password" placeholder="Password Baru" class="w-full rounded-xl border-slate-300 focus:border-emerald-500">
                                                            <input type="password" name="password_confirmation" placeholder="Ulangi Password" class="w-full rounded-xl border-slate-300 focus:border-emerald-500">
                                                        </div>
                                                        <p class="text-[10px] text-slate-400 mt-1">Biarkan kosong jika tidak ingin mengganti password.</p>
                                                    </div>
                                                </div>
                                                <div class="mt-8 flex justify-end gap-3">
                                                    <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 font-medium text-sm hover:bg-slate-50">Batal</button>
                                                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-medium text-sm hover:bg-emerald-700 shadow-sm transition-colors">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </x-modal>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400">Tidak ada data.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="add-user-modal" focusable>
        <div class="p-6 bg-white">
            <h2 class="text-lg font-bold text-slate-800 mb-6 pb-4 border-b border-slate-100">Tambah Akun Baru</h2>

            <form method="post" action="{{ route('users.store') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-bold text-slate-700" placeholder="Contoh: Budi Santoso">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Email (Untuk Login)</label>
                        <input type="email" name="email" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium text-slate-700" placeholder="budi@barber.com">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jabatan</label>
                        <select name="role" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium text-slate-700">
                            <option value="employee">Karyawan</option>
                            <option value="admin">Admin / Owner</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Password</label>
                            <input type="password" name="password" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Ulangi Password</label>
                            <input type="password" name="password_confirmation" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 font-medium text-sm hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white font-medium text-sm hover:bg-emerald-600 shadow-sm transition-colors">Buat Akun</button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>