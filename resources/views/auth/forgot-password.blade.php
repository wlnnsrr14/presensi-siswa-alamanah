<x-guest-layout>
@php
    $lastSent = session('password_reset_last_sent');
    $serverRemaining = ($lastSent && (time() - $lastSent) < 60) ? (60 - (time() - $lastSent)) : 0;
    $initialSent = (session('status') && !session('info') && $serverRemaining > 0) ? 'true' : 'false';
    $isUser = session('info') ? 'true' : 'false';
@endphp

<div x-data="forgotPasswordHandler({{ $initialSent }}, {{ $serverRemaining }}, {{ $isUser }})"
     class="min-h-screen flex items-center justify-center font-sans p-4 sm:p-6" style="background:#f1f5f9;">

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
                {{-- Ilustrasi Gembok SVG --}}
                <div class="mx-auto mb-4 w-32 h-32 relative">
                    <div class="absolute inset-0 rounded-full" style="background: rgba(255,212,68,0.2);"></div>
                    <svg class="w-full h-full" viewBox="0 0 160 160" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="48" y="72" width="64" height="50" rx="10" fill="#FFD444" stroke="#00456e" stroke-width="3"/>
                        <path d="M60 72V56a20 20 0 0 1 40 0v16" stroke="#ffffff" stroke-width="5" stroke-linecap="round" fill="none"/>
                        <circle cx="80" cy="93" r="7" fill="#00456e"/>
                        <rect x="77" y="97" width="6" height="12" rx="3" fill="#00456e"/>
                        <circle cx="118" cy="52" r="16" fill="#ffffff" opacity="0.9"/>
                        <path d="M110 52l5 5 10-10" stroke="#006199" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                <h3 class="text-xl font-extrabold text-white mb-2">Lupa Password?</h3>
                <p class="text-white/80 text-xs leading-relaxed max-w-xs mx-auto">
                    Masukkan username Anda dan kami akan mengirimkan tautan reset ke email Admin terdaftar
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

            <h2 class="text-xl font-bold text-slate-800 mb-1">Reset Password</h2>
            <p class="text-xs text-slate-500 mb-4">
                Masukkan username Anda untuk menerima tautan reset password.
            </p>

            {{-- Alert Khusus Admin (Tautan Berhasil Dikirim) --}}
            @if (session('status'))
                <div class="bg-emerald-50 border border-emerald-200/90 text-emerald-800 text-xs rounded-2xl p-3.5 mb-4 shadow-2xs">
                    <div class="flex items-center gap-2 font-bold text-emerald-800 mb-1">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Tautan Berhasil Dikirim</span>
                    </div>
                    <p class="text-[11px] text-emerald-700 leading-relaxed">{{ session('status') }}</p>
                </div>
            @endif

            {{-- Alert Khusus User (Hanya teks notifikasi tanpa judul tautan terkirim) --}}
            @if (session('info'))
                <div class="bg-amber-50 border border-amber-200/90 text-amber-900 text-xs rounded-2xl p-3.5 mb-4 shadow-2xs">
                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-xs text-amber-800 leading-relaxed font-medium">
                            {{ session('info') }}
                        </p>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" @submit="submitForm($event)" class="space-y-4">
                @csrf

                <div>
                    <label for="username_d" class="text-slate-600 text-xs font-semibold mb-1 block">Username</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </span>
                        <input id="username_d" type="text" name="username" value="{{ old('username') }}" required autofocus
                               placeholder="Masukkan username Anda"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-3.5 py-2.5 text-sm text-slate-800
                                      focus:outline-none focus:ring-2 focus:ring-navy/30 focus:border-navy focus:bg-white transition">
                    </div>
                    @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        :disabled="countdown > 0 || submitting"
                        :class="countdown > 0 ? 'bg-slate-200 text-slate-500 cursor-not-allowed border border-slate-300' : 'bg-navy hover:bg-navy-deep text-white cursor-pointer shadow-md shadow-navy/20 hover:shadow-lg'"
                        class="w-full flex items-center justify-between rounded-full pl-5 pr-1.5 py-1.5 font-semibold text-sm transition-all duration-200 mt-1">
                    
                    {{-- State: Sedang Mengirim --}}
                    <span x-show="submitting" x-cloak class="flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Mengirim link...</span>
                    </span>

                    {{-- State: Cooldown Hitungan Detik --}}
                    <span x-show="!submitting && countdown > 0" x-cloak class="flex items-center gap-2 text-xs sm:text-sm">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Kirim Ulang (<span class="font-mono font-bold text-amber-700" x-text="countdown + ' detik'"></span>)</span>
                    </span>

                    {{-- State: Kirim Ulang Siap --}}
                    <span x-show="!submitting && countdown === 0 && hasSent" x-cloak class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Kirim Ulang Link Reset</span>
                    </span>

                    {{-- State: Belum Pernah Kirim --}}
                    <span x-show="!submitting && countdown === 0 && !hasSent">
                        Kirim Link Reset
                    </span>

                    <span class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 transition-colors"
                          :class="countdown > 0 ? 'bg-slate-300 text-slate-500' : 'bg-gold text-navy'">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </span>
                </button>

                <a href="{{ route('login') }}" onclick="localStorage.removeItem('pwd_reset_cooldown_until')" class="flex items-center justify-center gap-1.5 text-xs text-navy font-medium mt-2 hover:underline transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke halaman login
                </a>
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
                        <rect x="48" y="72" width="64" height="50" rx="10" fill="#FFD444" stroke="#00456e" stroke-width="3"/>
                        <path d="M60 72V56a20 20 0 0 1 40 0v16" stroke="#ffffff" stroke-width="5" stroke-linecap="round" fill="none"/>
                        <circle cx="80" cy="93" r="7" fill="#00456e"/>
                        <rect x="77" y="97" width="6" height="12" rx="3" fill="#00456e"/>
                        <circle cx="118" cy="52" r="16" fill="#ffffff" opacity="0.9"/>
                        <path d="M110 52l5 5 10-10" stroke="#006199" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                <h2 class="text-lg font-extrabold text-white leading-tight">Lupa Password?</h2>
                <p class="text-white/70 text-[11px] mt-1">Masukkan username untuk reset password</p>
            </div>
        </div>

        <div class="bg-white rounded-b-3xl shadow-xl px-6 pt-6 pb-6">
            {{-- Alert Khusus Admin (Tautan Berhasil Dikirim) --}}
            @if (session('status'))
                <div class="bg-emerald-50 border border-emerald-200/90 text-emerald-800 text-xs rounded-2xl p-3.5 mb-4 shadow-2xs">
                    <div class="flex items-center gap-2 font-bold text-emerald-800 mb-1">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Tautan Berhasil Dikirim</span>
                    </div>
                    <p class="text-[11px] text-emerald-700 leading-relaxed">{{ session('status') }}</p>
                </div>
            @endif

            {{-- Alert Khusus User (Hanya teks notifikasi tanpa judul tautan terkirim) --}}
            @if (session('info'))
                <div class="bg-amber-50 border border-amber-200/90 text-amber-900 text-xs rounded-2xl p-3.5 mb-4 shadow-2xs">
                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-xs text-amber-800 leading-relaxed font-medium">
                            {{ session('info') }}
                        </p>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" @submit="submitForm($event)" class="space-y-4">
                @csrf

                <div>
                    <label for="username_m" class="text-slate-600 text-xs font-semibold mb-1 block">Username</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </span>
                        <input id="username_m" type="text" name="username" value="{{ old('username') }}" required autofocus
                               placeholder="Masukkan username Anda"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-3.5 py-2.5 text-sm text-slate-800
                                      focus:outline-none focus:ring-2 focus:ring-navy/30 focus:border-navy focus:bg-white transition">
                    </div>
                    @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        :disabled="countdown > 0 || submitting"
                        :class="countdown > 0 ? 'bg-slate-200 text-slate-500 cursor-not-allowed border border-slate-300' : 'bg-navy hover:bg-navy-deep text-white cursor-pointer shadow-md shadow-navy/20 hover:shadow-lg'"
                        class="w-full flex items-center justify-between rounded-full pl-5 pr-1.5 py-1.5 font-semibold text-sm transition-all duration-200">
                    
                    {{-- State: Sedang Mengirim --}}
                    <span x-show="submitting" x-cloak class="flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Mengirim link...</span>
                    </span>

                    {{-- State: Cooldown Hitungan Detik --}}
                    <span x-show="!submitting && countdown > 0" x-cloak class="flex items-center gap-2 text-xs">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Kirim Ulang (<span class="font-mono font-bold text-amber-700" x-text="countdown + ' detik'"></span>)</span>
                    </span>

                    {{-- State: Kirim Ulang Siap --}}
                    <span x-show="!submitting && countdown === 0 && hasSent" x-cloak class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Kirim Ulang Link Reset</span>
                    </span>

                    {{-- State: Belum Pernah Kirim --}}
                    <span x-show="!submitting && countdown === 0 && !hasSent">
                        Kirim Link Reset
                    </span>

                    <span class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 transition-colors"
                          :class="countdown > 0 ? 'bg-slate-300 text-slate-500' : 'bg-gold text-navy'">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </span>
                </button>

                <a href="{{ route('login') }}" onclick="localStorage.removeItem('pwd_reset_cooldown_until')" class="flex items-center justify-center gap-1.5 text-xs text-navy font-medium mt-2 hover:underline transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke login
                </a>
            </form>
        </div>
    </div>

</div>

<script>
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            window.location.reload();
        }
    });

    function forgotPasswordHandler(initialStatusSent, serverRemaining = 0, isUser = false) {
        return {
            countdown: 0,
            submitting: false,
            timerInterval: null,
            hasSent: Boolean(initialStatusSent),

            init() {
                // Jika user non-admin atau sisa waktu cooldown di server sudah habis, bersihkan state
                if (isUser || serverRemaining <= 0) {
                    localStorage.removeItem('pwd_reset_cooldown_until');
                    this.countdown = 0;
                    this.hasSent = false;
                    return;
                }

                const now = Math.floor(Date.now() / 1000);
                const serverTarget = now + serverRemaining;
                let targetTimestamp = parseInt(localStorage.getItem('pwd_reset_cooldown_until') || '0', 10);

                // Sinkronkan sisa waktu berdasarkan server (tanpa fallback ulang ke 60 detik)
                if (!targetTimestamp || targetTimestamp <= now || targetTimestamp > serverTarget + 2) {
                    targetTimestamp = serverTarget;
                    localStorage.setItem('pwd_reset_cooldown_until', targetTimestamp);
                }

                this.countdown = Math.max(0, targetTimestamp - now);
                this.hasSent = true;
                if (this.countdown > 0) {
                    this.startTimer();
                }
            },

            startTimer() {
                if (this.timerInterval) clearInterval(this.timerInterval);
                this.timerInterval = setInterval(() => {
                    const now = Math.floor(Date.now() / 1000);
                    const targetTimestamp = parseInt(localStorage.getItem('pwd_reset_cooldown_until') || '0', 10);
                    const remaining = targetTimestamp - now;

                    if (remaining > 0) {
                        this.countdown = remaining;
                    } else {
                        this.countdown = 0;
                        clearInterval(this.timerInterval);
                        localStorage.removeItem('pwd_reset_cooldown_until');
                    }
                }, 1000);
            },

            submitForm(e) {
                if (this.countdown > 0 || this.submitting) {
                    e.preventDefault();
                    return false;
                }
                this.submitting = true;
                return true;
            }
        };
    }
</script>
</x-guest-layout>
