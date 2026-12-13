<x-app-custom-layout title="Profil Saya">
    <x-page-header
        title="Profil Pengguna"
        subtitle="Informasi akun pengguna terdaftar, peran hak akses, dan pengelolaan keamanan password."
        badge="Pengaturan Akun"
        badgeColor="gold"
        :breadcrumb="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Profil Pengguna']
        ]"
    >
        <x-slot:icon>
            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
        </x-slot:icon>

        <x-slot:actions>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-bold text-slate-700 shadow-2xs">
                <span class="w-2 h-2 rounded-full bg-navy"></span>
                <span>Role: {{ ['admin' => 'Administrator', 'guru_bk' => 'Guru BK', 'wali_kelas' => 'Wali Kelas', 'kepala_sekolah' => 'Kepala Sekolah'][auth()->user()->role] ?? '-' }}</span>
            </div>
        </x-slot:actions>
    </x-page-header>

    @if(session('status'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-sm rounded-xl px-4 py-3 mb-6 max-w-2xl shadow-2xs">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-medium">{{ session('status') }}</span>
        </div>
    @endif

    <div class="max-w-2xl space-y-6">
        {{-- Profile Header & Edit Information Card --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="h-24 bg-gradient-to-r from-navy-deep via-navy to-sky-800 p-6"></div>
            <div class="px-6 pb-6 pt-0 relative">
                <div class="-mt-10 mb-4 flex items-end justify-between">
                    <div class="w-20 h-20 rounded-2xl bg-white p-1 shadow-md border border-slate-100 flex items-center justify-center">
                        <div class="w-full h-full rounded-xl bg-gradient-to-br from-navy to-navy-deep text-gold font-extrabold text-2xl flex items-center justify-center shadow-inner">
                            {{ strtoupper(substr(auth()->user()->nama ?? 'U', 0, 1)) }}
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-navy/10 text-navy uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-navy"></span>
                        {{ ['admin' => 'Admin System', 'guru_bk' => 'Guru BK', 'wali_kelas' => 'Wali Kelas', 'kepala_sekolah' => 'Kepala Sekolah'][auth()->user()->role] ?? '-' }}
                    </span>
                </div>

                <div>
                    <h2 class="text-xl font-extrabold text-slate-800">{{ auth()->user()->nama }}</h2>
                    <p class="text-slate-500 text-xs font-mono mt-0.5">@ {{ auth()->user()->username }}</p>
                </div>

                @if(auth()->user()->isAdmin())
                    {{-- Form Edit Khusus Administrator --}}
                    <form method="POST" action="{{ route('profile.update') }}" class="mt-6 pt-6 border-t border-slate-100 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Nama Lengkap</label>
                                <input type="text" value="{{ auth()->user()->nama }}" disabled
                                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-500 cursor-not-allowed">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Username</label>
                                <input type="text" value="{{ auth()->user()->username }}" disabled
                                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm font-mono text-slate-500 cursor-not-allowed">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Email (Reset Password) <span class="text-rose-500">*</span>
                                </label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                                       placeholder="nama@email.com"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all">
                                <p class="text-[11px] text-slate-400 mt-1">Tautan reset password akan dikirim ke email ini jika Anda lupa password.</p>
                                @error('email') <p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Peran Sistem (Role)</label>
                                <input type="text" value="Administrator (Akses Penuh)" disabled
                                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-500 cursor-not-allowed">
                            </div>
                        </div>

                        <div class="pt-3 flex justify-end">
                            <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white font-semibold text-sm px-6 py-2.5 rounded-xl shadow-md shadow-navy/20 hover:shadow-lg transition-all duration-200 cursor-pointer">
                                <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Simpan Perubahan Akun
                            </button>
                        </div>
                    </form>
                @else
                    {{-- Tampilan Informasi Akun User (Read-only, Tidak Dapat Diubah Sendiri) --}}
                    <div class="mt-6 pt-6 border-t border-slate-100 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Lengkap</label>
                                <div class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 font-medium">
                                    {{ auth()->user()->nama }}
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Username</label>
                                <div class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-mono text-slate-800">
                                    {{ auth()->user()->username }}
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Peran Sistem (Role)</label>
                                <div class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 font-medium">
                                    {{ ['guru_bk' => 'Guru BK', 'wali_kelas' => 'Wali Kelas', 'kepala_sekolah' => 'Kepala Sekolah'][auth()->user()->role] ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Ganti Password Card --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Keamanan & Password</h2>
                    <p class="text-xs text-slate-500">Perbarui password akun Anda secara berkala.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update-password') }}" class="space-y-5">
                @csrf
                @method('PATCH')

                <div x-data="{ show: false }">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Password Saat Ini <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="password_lama" required placeholder="Masukkan password lama"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 pr-11 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all"
                               style="padding-left: 1rem; padding-right: 2.75rem;">
                        <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                    @error('password_lama') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div x-data="{ show: false }">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Password Baru <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="password_baru" required minlength="6" placeholder="Minimal 6 karakter"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 pr-11 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all"
                               style="padding-left: 1rem; padding-right: 2.75rem;">
                        <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                    @error('password_baru') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div x-data="{ show: false }">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Konfirmasi Password Baru <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="password_baru_confirmation" required minlength="6" placeholder="Ulangi password baru"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 pr-11 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all"
                               style="padding-left: 1rem; padding-right: 2.75rem;">
                        <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white font-semibold text-sm px-6 py-2.5 rounded-xl shadow-md shadow-navy/20 hover:shadow-lg transition-all duration-200">
                        <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Password Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-custom-layout>
