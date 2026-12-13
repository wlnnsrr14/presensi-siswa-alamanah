<x-guest-layout>
<div class="min-h-screen flex items-center justify-center font-sans p-4 sm:p-6" style="background:#f1f5f9;">

    {{-- ============================================= --}}
    {{-- VERSI DESKTOP (≥1024px) --}}
    {{-- ============================================= --}}
    <div class="hidden lg:flex w-full max-w-3xl bg-white rounded-3xl shadow-xl overflow-hidden min-h-[460px]">

        {{-- Kiri: Ilustrasi Panel --}}
        <div class="w-1/2 relative overflow-hidden flex flex-col items-center justify-center px-8 text-center"
             style="background: linear-gradient(160deg, #006199 0%, #00456e 100%);">

            {{-- Blob dekoratif --}}
            <div class="absolute -top-14 -right-14 w-60 h-60 bg-gold/90 rounded-[60%_40%_30%_70%/60%_30%_70%_40%] rotate-12 opacity-90"></div>
            <div class="absolute -bottom-16 -left-10 w-52 h-52 bg-white/10 rounded-[40%_60%_70%_30%/50%_60%_40%_50%]"></div>

            <div class="relative z-10 text-center">
                {{-- Ilustrasi Shield/Key SVG --}}
                <div class="mx-auto mb-4 w-32 h-32 relative">
                    <div class="absolute inset-0 rounded-full" style="background: rgba(255,212,68,0.2);"></div>
                    <svg class="w-full h-full" viewBox="0 0 160 160" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M80 20L40 40v35c0 30 17 55 40 65 23-10 40-35 40-65V40L80 20z" fill="#FFD444" stroke="#00456e" stroke-width="3"/>
                        <path d="M65 80l10 10 20-20" stroke="#00456e" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="125" cy="45" r="14" fill="#ffffff" opacity="0.9"/>
                        <svg x="115" y="33" width="20" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2C9.24 2 7 4.24 7 7v3H6a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2v-8a2 2 0 00-2-2h-1V7c0-2.76-2.24-5-5-5zm0 2c1.66 0 3 1.34 3 3v3H9V7c0-1.66 1.34-3 3-3zm0 10a2 2 0 110 4 2 2 0 010-4z" fill="#006199"/>
                        </svg>
                    </svg>
                </div>

                <h3 class="text-xl font-extrabold text-white mb-2">Password Baru</h3>
                <p class="text-white/80 text-xs leading-relaxed max-w-xs mx-auto">
                    Buat password baru yang kuat untuk mengamankan akun Anda.
                </p>
            </div>
        </div>

        {{-- Kanan: Form --}}
        <div class="w-1/2 p-8 lg:p-10 flex flex-col justify-center">
            <div class="flex items-center gap-2.5 mb-6">
                <img src="{{ asset('images/logo smk.png') }}" alt="Logo SMK" class="w-9 h-9 object-contain">
                <div class="leading-tight">
                    <p class="text-xs font-bold text-slate-700">SMK Islam Al-Amanah</p>
                    <p class="text-[10px] text-slate-400">Sistem Presensi Siswa</p>
                </div>
            </div>

            <h2 class="text-xl font-bold text-slate-800 mb-1">Buat Password Baru</h2>
            <p class="text-xs text-slate-500 mb-5">
                Masukkan password baru untuk akun Anda.
            </p>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-3.5">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label for="email_d" class="text-slate-600 text-xs font-semibold mb-1 block">Email</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input id="email_d" type="email" name="email" value="{{ old('email', $request->email) }}" required readonly
                               class="w-full rounded-xl border border-slate-200 bg-slate-100 pl-10 pr-3.5 py-2 text-xs text-slate-500 cursor-not-allowed">
                    </div>
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_d" class="text-slate-600 text-xs font-semibold mb-1 block">Password Baru</label>
                    <div class="relative" x-data="{ show: false }">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input id="password_d" :type="show ? 'text' : 'password'" name="password" required autofocus autocomplete="new-password"
                               minlength="6" placeholder="Minimal 6 karakter"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-10 py-2.5 text-sm text-slate-800
                                      focus:outline-none focus:ring-2 focus:ring-navy/30 focus:border-navy focus:bg-white transition"
                               style="padding-left: 2.5rem; padding-right: 2.75rem;">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation_d" class="text-slate-600 text-xs font-semibold mb-1 block">Konfirmasi Password Baru</label>
                    <div class="relative" x-data="{ show: false }">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </span>
                        <input id="password_confirmation_d" :type="show ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password"
                               placeholder="Ulangi password baru"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-10 py-2.5 text-sm text-slate-800
                                      focus:outline-none focus:ring-2 focus:ring-navy/30 focus:border-navy focus:bg-white transition"
                               style="padding-left: 2.5rem; padding-right: 2.75rem;">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                    @error('password_confirmation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        class="w-full flex items-center justify-between bg-navy hover:bg-navy-deep text-white rounded-full pl-5 pr-1.5 py-1.5 font-semibold text-sm transition mt-1">
                    <span>Simpan Password Baru</span>
                    <span class="w-8 h-8 rounded-full bg-gold flex items-center justify-center text-navy shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                </button>
            </form>
        </div>
    </div>

    {{-- ============================================= --}}
    {{-- VERSI MOBILE (<1024px) --}}
    {{-- ============================================= --}}
    <div class="lg:hidden w-full max-w-sm">
        <div class="relative h-48 rounded-t-3xl overflow-hidden flex flex-col items-center justify-center p-5"
             style="background: linear-gradient(160deg, #006199 0%, #00456e 100%);">

            <div class="absolute -top-10 -right-10 w-44 h-44 bg-gold/90 rounded-[60%_40%_30%_70%/60%_30%_70%_40%] rotate-12 opacity-90"></div>
            <div class="absolute -bottom-16 -left-12 w-40 h-40 bg-white/10 rounded-[40%_60%_70%_30%/50%_60%_40%_50%]"></div>

            <div class="relative z-10 text-center">
                <div class="mx-auto mb-2 w-24 h-24 relative">
                    <div class="absolute inset-0 rounded-full" style="background: rgba(255,212,68,0.2);"></div>
                    <svg class="w-full h-full" viewBox="0 0 160 160" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M80 20L40 40v35c0 30 17 55 40 65 23-10 40-35 40-65V40L80 20z" fill="#FFD444" stroke="#00456e" stroke-width="3"/>
                        <path d="M65 80l10 10 20-20" stroke="#00456e" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="125" cy="45" r="14" fill="#ffffff" opacity="0.9"/>
                        <svg x="115" y="33" width="20" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2C9.24 2 7 4.24 7 7v3H6a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2v-8a2 2 0 00-2-2h-1V7c0-2.76-2.24-5-5-5zm0 2c1.66 0 3 1.34 3 3v3H9V7c0-1.66 1.34-3 3-3zm0 10a2 2 0 110 4 2 2 0 010-4z" fill="#006199"/>
                        </svg>
                    </svg>
                </div>

                <h2 class="text-lg font-extrabold text-white leading-tight">Buat Password Baru</h2>
                <p class="text-white/70 text-[11px] mt-1">Amankan akun Anda dengan password baru</p>
            </div>
        </div>

        <div class="bg-white rounded-b-3xl shadow-xl px-6 pt-6 pb-6">
            <form method="POST" action="{{ route('password.store') }}" class="space-y-3.5">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label for="email_m" class="text-slate-600 text-xs font-semibold mb-1 block">Email</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input id="email_m" type="email" name="email" value="{{ old('email', $request->email) }}" required readonly
                               class="w-full rounded-xl border border-slate-200 bg-slate-100 pl-10 pr-3.5 py-2 text-xs text-slate-500 cursor-not-allowed">
                    </div>
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_m" class="text-slate-600 text-xs font-semibold mb-1 block">Password Baru</label>
                    <div class="relative" x-data="{ show: false }">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input id="password_m" :type="show ? 'text' : 'password'" name="password" required autofocus autocomplete="new-password"
                               minlength="6" placeholder="Minimal 6 karakter"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-10 py-2.5 text-sm text-slate-800
                                      focus:outline-none focus:ring-2 focus:ring-navy/30 focus:border-navy focus:bg-white transition"
                               style="padding-left: 2.5rem; padding-right: 2.75rem;">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation_m" class="text-slate-600 text-xs font-semibold mb-1 block">Konfirmasi Password Baru</label>
                    <div class="relative" x-data="{ show: false }">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </span>
                        <input id="password_confirmation_m" :type="show ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password"
                               placeholder="Ulangi password baru"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-10 py-2.5 text-sm text-slate-800
                                      focus:outline-none focus:ring-2 focus:ring-navy/30 focus:border-navy focus:bg-white transition"
                               style="padding-left: 2.5rem; padding-right: 2.75rem;">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                    @error('password_confirmation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        class="w-full flex items-center justify-between bg-navy hover:bg-navy-deep text-white rounded-full pl-5 pr-1.5 py-1.5 font-semibold text-sm transition">
                    <span>Simpan Password Baru</span>
                    <span class="w-8 h-8 rounded-full bg-gold flex items-center justify-center text-navy shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                </button>
            </form>
        </div>
    </div>

</div>
</x-guest-layout>