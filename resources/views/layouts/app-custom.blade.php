<!DOCTYPE html>
<html lang="id" class="overflow-x-clip">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Sistem Presensi' }} - SMK Islam Al-Amanah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>[x-cloak] { display: none !important; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased overflow-x-clip" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        <aside
               class="fixed inset-y-0 left-0 z-30 w-64 h-dvh lg:h-auto text-white shrink-0 overflow-hidden flex flex-col
                      -translate-x-full lg:translate-x-0 lg:static
                      transition-transform duration-300 lg:transition-none
                      bg-gradient-to-b from-[#002b47] via-[#004e7c] to-[#001f35] border-r border-white/10 shadow-2xl"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

            {{-- Ambient Decorative Glow Elegan --}}
            <div class="absolute -top-20 -left-20 w-56 h-56 bg-sky-400/15 rounded-full blur-2xl transform-gpu pointer-events-none"></div>
            <div class="absolute bottom-16 -right-16 w-52 h-52 bg-gold/15 rounded-full blur-2xl transform-gpu pointer-events-none"></div>

            {{-- Brand Header --}}
            <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10 relative z-10 bg-white/[0.03]">
                <div class="absolute top-0 inset-x-0 h-0.5 bg-gradient-to-r from-transparent via-gold/40 to-transparent"></div>
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-white/20 to-white/5 border border-white/20 shadow-md shadow-navy-deep/40 p-1.5 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/logo smk.png') }}" class="w-full h-full object-contain">
                </div>
                <div class="leading-tight">
                    <p class="text-sm font-bold tracking-wide text-white">SMK Islam<br>Al-Amanah</p>
                    <p class="text-[11px] text-white/60 font-medium mt-0.5">Presensi & Kehadiran</p>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-3.5 py-5 space-y-1.5 text-sm font-medium overflow-y-auto relative z-10">
                @php $isDashboardActive = request()->routeIs('dashboard'); @endphp
                <a href="{{ route('dashboard') }}"
                   class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors duration-150 group
                          {{ $isDashboardActive ? 'bg-gradient-to-r from-white/20 via-white/12 to-white/5 text-white font-bold shadow-sm border border-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                    @if($isDashboardActive)
                        <span class="absolute left-1 top-2.5 bottom-2.5 w-1 rounded-full bg-gradient-to-b from-gold to-amber-400"></span>
                    @endif
                    <svg class="w-5 h-5 {{ $isDashboardActive ? 'text-gold' : 'text-white/60 group-hover:text-gold transition-colors' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>

                @if(auth()->user()->isAdmin())
                    @php $isKelolaUserActive = request()->routeIs('kelola-user.*'); @endphp
                    <a href="{{ route('kelola-user.index') }}"
                       class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors duration-150 group
                              {{ $isKelolaUserActive ? 'bg-gradient-to-r from-white/20 via-white/12 to-white/5 text-white font-bold shadow-sm border border-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if($isKelolaUserActive)
                            <span class="absolute left-1 top-2.5 bottom-2.5 w-1 rounded-full bg-gradient-to-b from-gold to-amber-400"></span>
                        @endif
                        <svg class="w-5 h-5 {{ $isKelolaUserActive ? 'text-gold' : 'text-white/60 group-hover:text-gold transition-colors' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        Kelola User
                    </a>

                    @php $isDataKelasActive = request()->routeIs('data-kelas.*'); @endphp
                    <a href="{{ route('data-kelas.index') }}"
                       class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors duration-150 group
                              {{ $isDataKelasActive ? 'bg-gradient-to-r from-white/20 via-white/12 to-white/5 text-white font-bold shadow-sm border border-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if($isDataKelasActive)
                            <span class="absolute left-1 top-2.5 bottom-2.5 w-1 rounded-full bg-gradient-to-b from-gold to-amber-400"></span>
                        @endif
                        <svg class="w-5 h-5 {{ $isDataKelasActive ? 'text-gold' : 'text-white/60 group-hover:text-gold transition-colors' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        Data Kelas
                    </a>

                    @php $isDataSiswaActive = request()->routeIs('data-siswa.*'); @endphp
                    <a href="{{ route('data-siswa.index') }}"
                       class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors duration-150 group
                              {{ $isDataSiswaActive ? 'bg-gradient-to-r from-white/20 via-white/12 to-white/5 text-white font-bold shadow-sm border border-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if($isDataSiswaActive)
                            <span class="absolute left-1 top-2.5 bottom-2.5 w-1 rounded-full bg-gradient-to-b from-gold to-amber-400"></span>
                        @endif
                        <svg class="w-5 h-5 {{ $isDataSiswaActive ? 'text-gold' : 'text-white/60 group-hover:text-gold transition-colors' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Data Siswa
                    </a>
                @endif

                @if(auth()->user()->role === 'guru_bk')
                    @php $isPresensiActive = request()->routeIs('presensi.*'); @endphp
                    <a href="{{ route('presensi.index') }}"
                       class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors duration-150 group
                              {{ $isPresensiActive ? 'bg-gradient-to-r from-white/20 via-white/12 to-white/5 text-white font-bold shadow-sm border border-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                        @if($isPresensiActive)
                            <span class="absolute left-1 top-2.5 bottom-2.5 w-1 rounded-full bg-gradient-to-b from-gold to-amber-400"></span>
                        @endif
                        <svg class="w-5 h-5 {{ $isPresensiActive ? 'text-gold' : 'text-white/60 group-hover:text-gold transition-colors' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Input Presensi
                    </a>
                @endif

                @php $isLaporanActive = request()->routeIs('laporan.*'); @endphp
                <a href="{{ route('laporan.index') }}"
                   class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors duration-150 group
                          {{ $isLaporanActive ? 'bg-gradient-to-r from-white/20 via-white/12 to-white/5 text-white font-bold shadow-sm border border-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                    @if($isLaporanActive)
                        <span class="absolute left-1 top-2.5 bottom-2.5 w-1 rounded-full bg-gradient-to-b from-gold to-amber-400"></span>
                    @endif
                    <svg class="w-5 h-5 {{ $isLaporanActive ? 'text-gold' : 'text-white/60 group-hover:text-gold transition-colors' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Laporan Rekap
                </a>

                @php $isProfileActive = request()->routeIs('profile.*'); @endphp
                <a href="{{ route('profile.edit') }}"
                   class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors duration-150 group
                          {{ $isProfileActive ? 'bg-gradient-to-r from-white/20 via-white/12 to-white/5 text-white font-bold shadow-sm border border-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                    @if($isProfileActive)
                        <span class="absolute left-1 top-2.5 bottom-2.5 w-1 rounded-full bg-gradient-to-b from-gold to-amber-400"></span>
                    @endif
                    <svg class="w-5 h-5 {{ $isProfileActive ? 'text-gold' : 'text-white/60 group-hover:text-gold transition-colors' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Profil Saya
                </a>
            </nav>

            {{-- Logout & User Badge --}}
            <div class="px-3.5 py-4 border-t border-white/10 space-y-2 relative z-10 bg-white/[0.02]">
                <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-gradient-to-r from-white/10 via-white/5 to-transparent border border-white/15 backdrop-blur-xs shadow-xs">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-gold to-amber-500 text-navy-deep flex items-center justify-center font-black text-xs shrink-0 shadow-sm">
                        {{ strtoupper(substr(auth()->user()->nama ?? 'U', 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1 leading-tight">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->nama ?? 'Pengguna' }}</p>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-gold animate-pulse"></span>
                            <p class="text-[10px] text-gold uppercase tracking-wider font-extrabold">
                                @if(auth()->user()->isAdmin())
                                    Admin
                                @elseif(auth()->user()->role === 'guru_bk')
                                    Guru BK
                                @elseif(auth()->user()->role === 'wali_kelas')
                                    Wali Kelas
                                @else
                                    Kepala Sekolah
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-rose-300 hover:bg-rose-500/20 hover:text-rose-100 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- OVERLAY (mobile) --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
             class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-20 lg:hidden" x-cloak></div>

        {{-- MAIN CONTENT --}}
        <div class="flex-1 flex flex-col min-w-0">

            {{-- TOPBAR (mobile hamburger) --}}
            <header class="lg:hidden flex items-center justify-between bg-white border-b border-slate-200/80 px-4 py-3 sticky top-0 z-10 shadow-xs">
                <button @click="sidebarOpen = true" class="p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <svg class="w-6 h-6 text-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="font-bold text-navy text-sm">{{ $title ?? 'Dashboard' }}</span>
                <span class="w-6"></span>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

    {{-- Global Custom Alert & Confirm Modal --}}
    <div id="app-dialog-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 max-w-md w-full overflow-hidden">
            <div class="p-5 sm:p-6">
                <div class="flex items-start gap-3.5">
                    <div id="app-dialog-icon-wrap" class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 id="app-dialog-title" class="text-base font-bold text-slate-800">Peringatan</h3>
                        <p id="app-dialog-message" class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed whitespace-pre-line"></p>
                    </div>
                </div>
            </div>
            <div class="px-5 sm:px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" id="app-dialog-cancel"
                        class="hidden px-4 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="button" id="app-dialog-ok"
                        class="px-4 py-2 rounded-xl bg-navy hover:bg-navy-deep text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('app-dialog-modal');
            const titleEl = document.getElementById('app-dialog-title');
            const msgEl = document.getElementById('app-dialog-message');
            const iconWrap = document.getElementById('app-dialog-icon-wrap');
            const cancelBtn = document.getElementById('app-dialog-cancel');
            const okBtn = document.getElementById('app-dialog-ok');
            let onConfirmCb = null;

            function openModal({ title, message, isConfirm, okText, danger, onConfirm }) {
                titleEl.textContent = title || (isConfirm ? 'Konfirmasi' : 'Peringatan');
                msgEl.textContent = message || '';
                onConfirmCb = onConfirm || null;

                iconWrap.className = danger
                    ? 'w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0'
                    : 'w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0';

                okBtn.textContent = okText || (isConfirm ? 'Ya, Lanjutkan' : 'Mengerti');
                okBtn.className = danger
                    ? 'px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs transition-colors cursor-pointer'
                    : 'px-4 py-2 rounded-xl bg-navy hover:bg-navy-deep text-white text-xs font-bold shadow-xs transition-colors cursor-pointer';

                if (isConfirm) {
                    cancelBtn.classList.remove('hidden');
                } else {
                    cancelBtn.classList.add('hidden');
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                onConfirmCb = null;
            }

            cancelBtn.addEventListener('click', closeModal);
            okBtn.addEventListener('click', function () {
                const cb = onConfirmCb;
                closeModal();
                if (typeof cb === 'function') cb();
            });

            window.showAppAlert = function (message, title = 'Peringatan') {
                openModal({ title, message, isConfirm: false });
            };

            window.showAppConfirm = function (message, onConfirm, title = 'Konfirmasi', danger = false, okText = 'Ya, Lanjutkan') {
                openModal({ title, message, isConfirm: true, onConfirm, danger, okText });
            };

            window.confirmFormSubmit = function (event, message, title = 'Konfirmasi Hapus', danger = true, okText = 'Ya, Hapus') {
                event.preventDefault();
                const form = event.target.closest('form');
                window.showAppConfirm(message, function () {
                    if (form) form.submit();
                }, title, danger, okText);
                return false;
            };
        })();
    </script>
</body>
</html>