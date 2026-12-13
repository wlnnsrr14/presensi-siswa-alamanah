<x-guest-layout>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .login-wrap { font-family: 'Plus Jakarta Sans', sans-serif; }

    /* ── Background ── */
    .login-bg {
        background-color: #f1f5f9;
    }

    /* ── Input focus glow ── */
    .login-input:focus {
        outline: none;
        border-color: #006199;
        box-shadow: 0 0 0 3px rgba(0, 97, 153, 0.15);
        background: #fff;
    }

    /* ── Submit button shine ── */
    .btn-masuk {
        background: linear-gradient(90deg, #006199 0%, #0077b8 100%);
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
    }
    .btn-masuk::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12), transparent);
        transform: translateX(-100%);
        transition: transform 0.4s ease;
    }
    .btn-masuk:hover::after { transform: translateX(100%); }
    .btn-masuk:hover { box-shadow: 0 6px 20px rgba(0,97,153,0.45); }

    /* ── Gold accent bar ── */
    .gold-bar {
        background: linear-gradient(90deg, #c8a028, #e8c048, #c8a028);
    }



    /* ── Desktop panel (blob) ── */
    .desk-panel {
        background: linear-gradient(160deg, #006199 0%, #00456e 100%);
    }

    /* ── Mobile hero ── */
    @media (max-width: 1023px) {
        .mobile-hero {
            min-height: 180px;
        }
    }
</style>

<div class="login-wrap login-bg min-h-screen flex items-center justify-center p-4 sm:p-6 overflow-x-hidden">

    {{-- ============================================= --}}
    {{-- VERSI DESKTOP (≥1024px)                      --}}
    {{-- ============================================= --}}
    <div class="hidden lg:flex w-full max-w-[860px] rounded-[2rem] overflow-hidden shadow-2xl" style="min-height:500px;">

        {{-- Kiri: Form Panel --}}
        <div class="w-[55%] bg-white flex flex-col justify-center px-12 py-10 relative">

            {{-- Gold top bar --}}
            <div class="gold-bar absolute top-0 left-0 right-0 h-1 rounded-t-none"></div>

            {{-- Logo + Nama --}}
            <div class="flex items-center gap-3 mb-8">
                <img src="{{ asset('images/logo smk.png') }}" alt="Logo SMK" class="w-11 h-11 object-contain">
                <div>
                    <p class="text-[13px] font-bold text-slate-800 leading-tight">SMK Islam Al-Amanah</p>
                    <p class="text-[11px] text-slate-400 font-medium">Salem &ndash; Brebes</p>
                </div>
            </div>

            {{-- Heading form --}}
            <h2 class="text-[1.6rem] font-extrabold text-slate-800 leading-tight mb-1">Masuk ke Akun Anda</h2>
            <p class="text-slate-400 text-[13px] mb-7">Gunakan username &amp; password dari Admin sekolah.</p>

            <x-auth-session-status class="mb-4 text-xs text-emerald-700" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label for="username_d" value="Username" class="text-slate-500 text-xs font-semibold mb-1.5 block" />
                    <input id="username_d" type="text" name="username" value="{{ old('username') }}" required autofocus
                           class="login-input w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 transition">
                    <x-input-error :messages="$errors->get('username')" class="mt-1" />
                </div>

                <div x-data="{ show: false }">
                    <x-input-label for="password_d" value="Password" class="text-slate-500 text-xs font-semibold mb-1.5 block" />
                    <div class="relative">
                        <input id="password_d" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                               class="login-input w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 transition"
                               style="padding-right: 2.75rem;">
                        <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="flex items-center gap-1.5 text-xs text-slate-500 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-navy focus:ring-navy">
                        Ingat saya
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-xs font-semibold text-[#006199] hover:underline" href="{{ route('password.request') }}">Lupa Password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-masuk w-full flex items-center justify-between text-white rounded-xl px-5 py-3 font-bold text-sm mt-2">
                    <span>Masuk</span>
                    <span class="w-7 h-7 rounded-lg bg-white/20 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </span>
                </button>
            </form>

            <p class="text-[11px] text-slate-400 mt-6">
                Tidak dapat membuat akun sendiri &mdash; hubungi Admin sekolah untuk memperoleh akses.
            </p>
        </div>

        {{-- Kanan: Info Panel --}}
        <div class="w-[45%] desk-panel relative overflow-hidden flex flex-col items-center justify-center px-10 text-center">

            {{-- Blob gold besar (pojok kanan atas) --}}
            <div class="absolute -top-16 -right-16 w-72 h-72 rounded-[60%_40%_35%_65%/55%_35%_65%_45%] rotate-6"
                 style="background: #c8a028; opacity: 0.88;"></div>

            {{-- Blob navy kecil (pojok kiri bawah) --}}
            <div class="absolute -bottom-16 -left-10 w-52 h-52 bg-white/10 rounded-[40%_60%_70%_30%/50%_60%_40%_50%]"></div>

            {{-- Cincin dekoratif samar --}}
            <div class="absolute top-8 right-8 w-20 h-20 rounded-full border-2 border-white/10"></div>
            <div class="absolute bottom-10 left-8 w-12 h-12 rounded-full border-2 border-white/10"></div>

            {{-- Dots dekoratif --}}
            <div class="absolute top-5 left-5 flex flex-col gap-1.5">
                <div class="flex gap-1.5">
                    <span class="w-1 h-1 rounded-full bg-white/20"></span>
                    <span class="w-1 h-1 rounded-full bg-white/20"></span>
                    <span class="w-1 h-1 rounded-full bg-white/20"></span>
                </div>
                <div class="flex gap-1.5">
                    <span class="w-1 h-1 rounded-full bg-white/20"></span>
                    <span class="w-1 h-1 rounded-full bg-white/20"></span>
                    <span class="w-1 h-1 rounded-full bg-white/20"></span>
                </div>
                <div class="flex gap-1.5">
                    <span class="w-1 h-1 rounded-full bg-white/20"></span>
                    <span class="w-1 h-1 rounded-full bg-white/20"></span>
                    <span class="w-1 h-1 rounded-full bg-white/20"></span>
                </div>
            </div>

            <div class="relative z-10 text-center">
                <p class="text-5xl mb-4">👋</p>
                <h3 class="text-2xl font-extrabold text-white mb-2">Selamat Datang</h3>
                <p class="text-white/80 text-xs leading-relaxed max-w-xs mx-auto">
                    Sistem Informasi Presensi Siswa<br>
                    <span class="font-semibold text-white/95">SMK Islam Al-Amanah</span><br>
                    Salem, Brebes
                </p>

                {{-- Gold divider --}}
                <div class="flex items-center justify-center gap-2 mt-4">
                    <span class="h-px w-8 bg-white/30"></span>
                    <span class="w-1.5 h-1.5 rounded-full" style="background:#e8c048;"></span>
                    <span class="h-px w-8 bg-white/30"></span>
                </div>
            </div>
        </div>
    </div>


    {{-- ============================================= --}}
    {{-- VERSI MOBILE (<1024px)                       --}}
    {{-- ============================================= --}}
    <div class="lg:hidden w-full max-w-[345px] sm:max-w-sm mx-auto shadow-2xl rounded-[1.75rem] overflow-hidden">

        {{-- Hero atas --}}
        <div class="mobile-hero desk-panel relative overflow-hidden flex flex-col justify-between p-5 pb-6">

            {{-- Blob gold besar (pojok kanan atas) --}}
            <div class="absolute -top-10 -right-10 w-44 h-44 rounded-[60%_40%_35%_65%/55%_35%_65%_45%] rotate-6 pointer-events-none"
                 style="background: #c8a028; opacity: 0.88;"></div>

            {{-- Blob navy kecil (pojok kiri bawah) --}}
            <div class="absolute -bottom-10 -left-10 w-36 h-36 bg-white/10 rounded-[40%_60%_70%_30%/50%_60%_40%_50%] pointer-events-none"></div>

            {{-- Cincin dekoratif samar --}}
            <div class="absolute bottom-5 right-5 w-12 h-12 rounded-full border-2 border-white/15 pointer-events-none"></div>

            {{-- Dots dekoratif kiri bawah --}}
            <div class="absolute bottom-4 left-4 flex flex-col gap-1.5 z-0 pointer-events-none">
                <div class="flex gap-1.5">
                    <span class="w-1 h-1 rounded-full bg-white/25"></span>
                    <span class="w-1 h-1 rounded-full bg-white/25"></span>
                    <span class="w-1 h-1 rounded-full bg-white/25"></span>
                </div>
                <div class="flex gap-1.5">
                    <span class="w-1 h-1 rounded-full bg-white/25"></span>
                    <span class="w-1 h-1 rounded-full bg-white/25"></span>
                    <span class="w-1 h-1 rounded-full bg-white/25"></span>
                </div>
            </div>

            {{-- Baris 1: Logo & Nama SMK (kiri) --}}
            <div class="relative z-10 flex items-center gap-2.5">
                <img src="{{ asset('images/logo smk.png') }}" alt="Logo SMK"
                     class="w-10 h-10 object-contain shrink-0"
                     style="filter: drop-shadow(0 2px 6px rgba(0,0,0,0.35));">
                <div class="leading-snug">
                    <p class="text-sm font-bold text-white">SMK Islam Al-Amanah</p>
                    <p class="text-[11px] text-white/70 font-medium">Salem &ndash; Brebes</p>
                </div>
            </div>

            {{-- Baris 2: Selamat Datang (center) --}}
            <div class="relative z-10 mt-4 text-center">
                <p class="text-white/60 text-[10px] font-semibold tracking-widest uppercase mb-1">Sistem Presensi Siswa</p>
                <h2 class="text-white font-extrabold"
                    style="font-size: 1.6rem; letter-spacing: -0.02em; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">
                    Selamat Datang
                </h2>
                {{-- Gold divider kecil --}}
                <div class="flex items-center justify-center gap-2 mt-2">
                    <span class="h-px w-6 bg-white/30"></span>
                    <span class="w-1.5 h-1.5 rounded-full" style="background:#e8c048;"></span>
                    <span class="h-px w-6 bg-white/30"></span>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white px-5 pt-6 pb-6 relative">

            {{-- Gold mini bar dekoratif --}}
            <div class="flex gap-1 mb-4">
                <div class="gold-bar h-1 w-8 rounded-full"></div>
                <div class="h-1 w-3 bg-slate-200 rounded-full"></div>
                <div class="h-1 w-2 bg-slate-100 rounded-full"></div>
            </div>

            <p class="text-slate-400 text-xs mb-4">Masuk pakai username &amp; password dari Admin.</p>

            <x-auth-session-status class="mb-3 text-xs text-emerald-700" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-3.5">
                @csrf

                <div>
                    <x-input-label for="username_m" value="Username" class="text-slate-500 text-xs font-semibold mb-1 block" />
                    <input id="username_m" type="text" name="username" value="{{ old('username') }}" required autofocus
                           class="login-input w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 transition">
                    <x-input-error :messages="$errors->get('username')" class="mt-1" />
                </div>

                <div x-data="{ show: false }">
                    <x-input-label for="password_m" value="Password" class="text-slate-500 text-xs font-semibold mb-1 block" />
                    <div class="relative">
                        <input id="password_m" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                               class="login-input w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 transition"
                               style="padding-right: 2.75rem;">
                        <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div class="flex items-center justify-between pt-0.5 text-xs">
                    <label class="flex items-center gap-1.5 text-slate-500 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-navy focus:ring-navy">
                        Ingat saya
                    </label>
                    @if (Route::has('password.request'))
                        <a class="font-semibold text-[#006199] hover:underline" href="{{ route('password.request') }}">Lupa Password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-masuk w-full flex items-center justify-between text-white rounded-xl px-4 py-2.5 font-bold text-sm mt-1">
                    <span>Masuk</span>
                    <span class="w-7 h-7 rounded-lg bg-white/20 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </span>
                </button>
            </form>

            <p class="text-[11px] text-slate-400 text-center mt-4">
                Tidak dapat membuat akun sendiri &mdash; hubungi Admin sekolah.
            </p>
        </div>
    </div>

</div>
<script>
    localStorage.removeItem('pwd_reset_cooldown_until');
    window.addEventListener('pageshow', (event) => {
        localStorage.removeItem('pwd_reset_cooldown_until');
        if (event.persisted) {
            window.location.reload();
        }
    });
</script>
</x-guest-layout>