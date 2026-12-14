<x-app-custom-layout title="Dashboard">

    {{-- Welcome Banner --}}
    <div class="relative overflow-hidden bg-gradient-to-r from-navy-deep via-navy to-sky-800 text-white rounded-2xl sm:rounded-3xl p-4 sm:p-8 shadow-xl shadow-navy/15 mb-6 sm:mb-8 border border-white/10">
        {{-- Islamic Geometric Pattern Background --}}
        <svg class="absolute inset-0 w-full h-full pointer-events-none opacity-80" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="islamic-pattern-user" width="60" height="60" patternUnits="userSpaceOnUse">
                    <!-- 8-pointed star in center -->
                    <g stroke="#ffffff" stroke-width="1.2" stroke-opacity="0.13" fill="none">
                        <rect x="11" y="11" width="38" height="38" rx="1" />
                        <rect x="11" y="11" width="38" height="38" rx="1" transform="rotate(45 30 30)" />
                    </g>
                    <!-- Inner gold ring in center of star -->
                    <circle cx="30" cy="30" r="12" fill="none" stroke="#FFD444" stroke-width="1" stroke-opacity="0.22" />
                    <circle cx="30" cy="30" r="2" fill="#FFD444" fill-opacity="0.3" />
                    <!-- Corner accent diamonds between stars -->
                    <g stroke="#FFD444" stroke-width="1" stroke-opacity="0.14" fill="none">
                        <rect x="-6" y="-6" width="12" height="12" transform="rotate(45 0 0)" />
                        <rect x="54" y="-6" width="12" height="12" transform="rotate(45 60 0)" />
                        <rect x="-6" y="54" width="12" height="12" transform="rotate(45 0 60)" />
                        <rect x="54" y="54" width="12" height="12" transform="rotate(45 60 60)" />
                    </g>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#islamic-pattern-user)" />
        </svg>

        {{-- Decorative Arch (Kubah/Mihrab) Outline on the right --}}
        <div class="absolute -right-6 -bottom-8 w-44 sm:w-56 h-48 sm:h-64 pointer-events-none opacity-20 hidden sm:block">
            <div class="w-full h-full border-4 border-b-0 border-gold rounded-t-full relative">
                <div class="absolute inset-2 border-2 border-b-0 border-dashed border-white/60 rounded-t-full"></div>
            </div>
        </div>

        {{-- Decorative SVG glow backgrounds --}}
        <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute right-1/4 -top-16 w-56 h-56 bg-gold/15 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute left-1/2 -bottom-12 w-40 h-40 bg-sky-400/10 rounded-full blur-xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4 sm:gap-5">
            <div>
                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-2 sm:mb-3">
                    <div class="inline-flex items-center gap-1.5 sm:gap-2 px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-white/10 backdrop-blur-md text-[11px] sm:text-xs font-semibold text-white/90 border border-white/15 shadow-2xs">
                        <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>{{ \Carbon\Carbon::now()->locale('id')->settings(['formatFunction' => 'translatedFormat'])->translatedFormat('l, d F Y') }}</span>
                    </div>
                    <span class="inline-flex items-center gap-1 sm:gap-1.5 px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full bg-gold/20 text-gold border border-gold/30 text-[10px] sm:text-[11px] font-bold tracking-wide uppercase">
                        <span class="w-1.5 h-1.5 rounded-full bg-gold animate-pulse"></span>
                        @if(auth()->user()->role === 'guru_bk')
                            Guru BK
                        @elseif(auth()->user()->role === 'wali_kelas')
                            Wali Kelas
                        @else
                            Kepala Sekolah
                        @endif
                    </span>
                </div>
                <h1 class="text-lg sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-white leading-tight">
                    Selamat Datang, {{ auth()->user()->nama }}! 👋
                </h1>
                <p class="text-white/80 text-xs sm:text-base mt-1 sm:mt-1.5 max-w-xl font-normal leading-relaxed">
                    Pemantauan kehadiran harian & sistem peringatan dini (early warning) presensi siswa SMK Islam Al-Amanah.
                </p>
            </div>
            <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                @if(auth()->user()->role === 'guru_bk')
                <a href="{{ route('presensi.index') }}"
                   class="inline-flex items-center gap-1.5 sm:gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-xl bg-white/15 hover:bg-white text-white hover:text-navy text-[11px] sm:text-sm font-bold backdrop-blur-md border border-white/20 shadow-sm transition-all duration-200">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Input Presensi
                </a>
                @endif
                <a href="{{ route('laporan.index') }}"
                   class="inline-flex items-center gap-1.5 sm:gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-xl bg-gold hover:bg-amber-300 text-navy text-[11px] sm:text-sm font-bold shadow-md shadow-black/10 transition-all duration-200">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Rekap Laporan
                </a>
            </div>
        </div>
    </div>

    {{-- Statistik Presensi Hari Ini --}}
    <div class="mb-6 sm:mb-8">
        <div class="flex items-center justify-between mb-3 sm:mb-4">
            <h2 class="text-sm sm:text-base font-bold text-slate-800 flex items-center gap-2">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Presensi Hari Ini
            </h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-5">
            {{-- Hadir --}}
            <div class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 border-l-4 border-l-emerald-500 group">
                <div class="flex items-center justify-between mb-1.5 sm:mb-2">
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-500 uppercase tracking-wider">Hadir</span>
                    <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                </div>
                <p class="text-xl sm:text-3xl font-black text-slate-800 group-hover:scale-105 transition-transform duration-200 origin-left">{{ $statistikPresensi['hadir'] }}</p>
            </div>

            {{-- Izin --}}
            <div class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 border-l-4 border-l-amber-400 group">
                <div class="flex items-center justify-between mb-1.5 sm:mb-2">
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-500 uppercase tracking-wider">Izin</span>
                    <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p class="text-xl sm:text-3xl font-black text-slate-800 group-hover:scale-105 transition-transform duration-200 origin-left">{{ $statistikPresensi['izin'] }}</p>
            </div>

            {{-- Sakit --}}
            <div class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 border-l-4 border-l-sky-500 group">
                <div class="flex items-center justify-between mb-1.5 sm:mb-2">
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-500 uppercase tracking-wider">Sakit</span>
                    <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L5.605 15.12a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </span>
                </div>
                <p class="text-xl sm:text-3xl font-black text-slate-800 group-hover:scale-105 transition-transform duration-200 origin-left">{{ $statistikPresensi['sakit'] }}</p>
            </div>

            {{-- Alpa --}}
            <div class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 border-l-4 border-l-rose-500 group">
                <div class="flex items-center justify-between mb-1.5 sm:mb-2">
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-500 uppercase tracking-wider">Alpa</span>
                    <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </span>
                </div>
                <p class="text-xl sm:text-3xl font-black text-slate-800 group-hover:scale-105 transition-transform duration-200 origin-left">{{ $statistikPresensi['alpa'] }}</p>
            </div>
        </div>
    </div>

    {{-- Kelas belum input --}}
    <div class="mb-6 sm:mb-10">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-sm transition-all p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 mb-3 sm:mb-4 pb-3 sm:pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5 sm:gap-3">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-200/60 flex items-center justify-center shrink-0 shadow-2xs">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm sm:text-base font-bold text-slate-800 leading-tight">Kelas Belum Diinput Presensinya Hari Ini</h2>
                        <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">
                            @if(auth()->user()->role === 'guru_bk')
                                Klik nama kelas di bawah untuk langsung membuka formulir input presensi.
                            @else
                                Daftar kelas yang belum menyelesaikan pengisian absensi harian.
                            @endif
                        </p>
                    </div>
                </div>

                @if(count($kelasBelumInput) > 0)
                    <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-full text-[10px] sm:text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200/70 shrink-0 self-start sm:self-auto shadow-2xs">
                        <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        {{ count($kelasBelumInput) }} Kelas Belum Presensi
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-full text-[10px] sm:text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/70 shrink-0 self-start sm:self-auto shadow-2xs">
                        <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-emerald-500"></span>
                        Semua Kelas Selesai
                    </span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2 sm:gap-2.5 pt-1">
                @forelse($kelasBelumInput as $kelas)
                    @if(auth()->user()->role === 'guru_bk')
                        <a href="{{ route('presensi.index', ['kelas_id' => $kelas->id, 'tanggal' => \Carbon\Carbon::today()->format('Y-m-d')]) }}"
                           title="Klik untuk langsung input presensi kelas {{ $kelas->nama_kelas }}"
                           class="group inline-flex items-center gap-1.5 sm:gap-2 bg-slate-50 hover:bg-gradient-to-r hover:from-navy hover:to-navy-deep text-slate-700 hover:text-white border border-slate-200/90 hover:border-navy text-[11px] sm:text-sm font-semibold px-2.5 sm:px-3.5 py-1.5 sm:py-2.5 rounded-xl transition-all duration-200 shadow-2xs hover:shadow-md hover:shadow-navy/20 hover:-translate-y-0.5">
                            <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-lg bg-amber-100/80 group-hover:bg-white/20 text-amber-700 group-hover:text-gold flex items-center justify-center transition-colors">
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </span>
                            <span>{{ $kelas->nama_kelas }}</span>
                            <span class="inline-flex items-center gap-0.5 text-[9px] sm:text-[10px] font-bold uppercase tracking-wider px-1.5 py-0.5 rounded-md bg-amber-100 text-amber-800 group-hover:bg-gold/25 group-hover:text-gold transition-colors ml-0.5">
                                Input
                                <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </a>
                    @else
                        <span class="inline-flex items-center gap-1.5 sm:gap-2 bg-slate-50 text-slate-700 border border-slate-200/80 text-[11px] sm:text-sm font-semibold px-2.5 sm:px-3.5 py-1.5 sm:py-2.5 rounded-xl shadow-2xs">
                            <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-lg bg-amber-100/80 text-amber-700 flex items-center justify-center">
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </span>
                            <span>{{ $kelas->nama_kelas }}</span>
                        </span>
                    @endif
                @empty
                    <div class="w-full flex items-center gap-2.5 sm:gap-3 p-3 sm:p-4 bg-emerald-50/60 rounded-xl border border-emerald-100 text-emerald-800">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <p class="text-xs sm:text-sm font-medium">Semua kelas telah selesai menginput data presensi hari ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Early Warning Siswa --}}
    <div class="mb-6 sm:mb-8">
        <div class="flex items-center justify-between mb-3 sm:mb-4">
            <h2 class="text-sm sm:text-base font-bold text-slate-800 flex items-center gap-2">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                Early Warning Siswa
            </h2>
        </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-6 sm:mb-10" x-data="{ ewTab: '{{ $siswaPerhatian->isNotEmpty() ? 'perhatian' : ($siswaPantau->isNotEmpty() ? 'pantau' : 'aman') }}' }">
        {{-- Legend + Summary Counter (Filter Tabs) --}}
        <div class="grid grid-cols-3 divide-x divide-slate-100 border-b border-slate-100 bg-slate-50/30">
            {{-- Perhatian --}}
            <button type="button" @click="ewTab = 'perhatian'"
                    class="relative flex flex-col items-center justify-center gap-0.5 sm:gap-1 py-3 px-1.5 sm:py-4 sm:px-3 text-center transition-all cursor-pointer focus:outline-none"
                    :class="ewTab === 'perhatian' ? 'bg-rose-50/80' : 'bg-white hover:bg-rose-50/40 opacity-65 hover:opacity-100'">
                <span class="text-lg sm:text-3xl font-black text-rose-600">{{ $earlyWarningSummary['perhatian'] }}</span>
                <div class="flex items-center justify-center gap-1 sm:gap-1.5">
                    <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-rose-500 inline-block shrink-0"></span>
                    <span class="text-[9px] sm:text-[11px] font-bold text-rose-700 uppercase tracking-tight sm:tracking-wide leading-tight">Perlu Perhatian</span>
                </div>
                <span class="text-[8.5px] sm:text-[10px] text-slate-500 leading-tight">Kehadiran &lt; 75%</span>
                <span x-show="ewTab === 'perhatian'" class="absolute bottom-0 inset-x-4 sm:inset-x-8 h-0.5 sm:h-1 rounded-t-full bg-rose-500"></span>
            </button>
            {{-- Pantau --}}
            <button type="button" @click="ewTab = 'pantau'"
                    class="relative flex flex-col items-center justify-center gap-0.5 sm:gap-1 py-3 px-1.5 sm:py-4 sm:px-3 text-center transition-all cursor-pointer focus:outline-none"
                    :class="ewTab === 'pantau' ? 'bg-amber-50/80' : 'bg-white hover:bg-amber-50/40 opacity-65 hover:opacity-100'">
                <span class="text-lg sm:text-3xl font-black text-amber-600">{{ $earlyWarningSummary['pantau'] }}</span>
                <div class="flex items-center justify-center gap-1 sm:gap-1.5">
                    <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-amber-400 inline-block shrink-0"></span>
                    <span class="text-[9px] sm:text-[11px] font-bold text-amber-700 uppercase tracking-tight sm:tracking-wide leading-tight">Perlu Dipantau</span>
                </div>
                <span class="text-[8.5px] sm:text-[10px] text-slate-500 leading-tight">Kehadiran 75–89%</span>
                <span x-show="ewTab === 'pantau'" class="absolute bottom-0 inset-x-4 sm:inset-x-8 h-0.5 sm:h-1 rounded-t-full bg-amber-400"></span>
            </button>
            {{-- Aman --}}
            <button type="button" @click="ewTab = 'aman'"
                    class="relative flex flex-col items-center justify-center gap-0.5 sm:gap-1 py-3 px-1.5 sm:py-4 sm:px-3 text-center transition-all cursor-pointer focus:outline-none"
                    :class="ewTab === 'aman' ? 'bg-emerald-50/80' : 'bg-white hover:bg-emerald-50/40 opacity-65 hover:opacity-100'">
                <span class="text-lg sm:text-3xl font-black text-emerald-600">{{ $earlyWarningSummary['aman'] }}</span>
                <div class="flex items-center justify-center gap-1 sm:gap-1.5">
                    <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-emerald-500 inline-block shrink-0"></span>
                    <span class="text-[9px] sm:text-[11px] font-bold text-emerald-700 uppercase tracking-tight sm:tracking-wide leading-tight">Aman</span>
                </div>
                <span class="text-[8.5px] sm:text-[10px] text-slate-500 leading-tight">Kehadiran ≥ 90%</span>
                <span x-show="ewTab === 'aman'" class="absolute bottom-0 inset-x-4 sm:inset-x-8 h-0.5 sm:h-1 rounded-t-full bg-emerald-500"></span>
            </button>
        </div>

        {{-- Student Lists --}}
        <div class="p-3.5 sm:p-5">
            {{-- Tab: Perlu Perhatian --}}
            <div x-show="ewTab === 'perhatian'">
                @if($siswaPerhatian->isEmpty())
                    <div class="flex flex-col items-center justify-center py-6 text-center">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-emerald-100 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs sm:text-sm font-semibold text-slate-700">Tidak ada siswa pada kategori Perlu Perhatian</p>
                        <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Tidak ada siswa dengan kehadiran di bawah 75% bulan ini.</p>
                    </div>
                @else
                    <div class="mb-5 sm:mb-6" x-data="{ 
                        page: 1, 
                        perPage: 5, 
                        total: {{ $siswaPerhatian->count() }},
                        get totalPages() { return Math.ceil(this.total / this.perPage) || 1; },
                        nextPage() { if(this.page < this.totalPages) this.page++; },
                        prevPage() { if(this.page > 1) this.page--; }
                    }">
                        <div class="flex items-center justify-between gap-2 sm:gap-3 mb-2.5 sm:mb-3">
                            <div class="flex items-center gap-1.5 sm:gap-2">
                                <span class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-bold bg-rose-100 text-rose-800">
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    Perlu Perhatian
                                </span>
                                <span class="text-[10px] sm:text-xs text-slate-500">Kehadiran &lt; 75%</span>
                            </div>
                            <span class="text-[11px] sm:text-xs font-semibold text-slate-500">
                                Total: <span class="text-rose-600 font-bold">{{ $siswaPerhatian->count() }}</span> siswa
                            </span>
                        </div>

                        <div class="space-y-1.5 sm:space-y-2">
                            @foreach($siswaPerhatian as $s)
                                <div x-show="Math.ceil({{ $loop->iteration }} / perPage) === page"
                                     @if($loop->iteration > 5) style="display: none;" @endif
                                     class="flex items-center gap-2.5 sm:gap-3 p-2.5 sm:p-3.5 rounded-xl bg-rose-50 border border-rose-100 hover:border-rose-200 transition-colors">
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-rose-200 text-rose-800 flex items-center justify-center text-[10px] sm:text-xs font-black shrink-0">
                                        {{ strtoupper(substr($s['nama'], 0, 1)) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs sm:text-sm font-bold text-slate-800 truncate">{{ $s['nama'] }}</p>
                                        <p class="text-[9.5px] sm:text-[11px] text-slate-500 leading-snug">
                                            <span class="font-semibold text-slate-700">{{ $s['kelas'] }}</span> &bull;
                                            Hadir: <span class="font-semibold text-emerald-600">{{ $s['hadir'] }}x</span> &bull;
                                            Izin: <span class="font-semibold text-amber-600">{{ $s['izin'] }}x</span> &bull;
                                            Sakit: <span class="font-semibold text-sky-600">{{ $s['sakit'] }}x</span> &bull;
                                            Alpa: <span class="font-semibold text-rose-600">{{ $s['alpa'] }}x</span>
                                        </p>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <span class="text-sm sm:text-lg font-black text-rose-600">{{ $s['persentase'] }}%</span>
                                        <div class="w-12 sm:w-20 h-1 sm:h-1.5 bg-rose-100 rounded-full mt-0.5 sm:mt-1 overflow-hidden">
                                            <div class="h-full bg-rose-500 rounded-full transition-all duration-500" style="width: {{ $s['persentase'] }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Pagination di Bawah Daftar Siswa --}}
                        <div class="mt-4 pt-3.5 flex items-center justify-between border-t border-rose-100/70">
                            <span class="text-[11px] sm:text-xs text-slate-500">
                                Halaman <span class="font-bold text-slate-700" x-text="page">1</span> dari <span class="font-bold text-slate-700" x-text="totalPages">{{ ceil($siswaPerhatian->count() / 5) }}</span>
                                <span class="text-slate-400">({{ $siswaPerhatian->count() }} siswa)</span>
                            </span>
                            <div class="inline-flex items-center gap-1.5 bg-white border border-slate-200 rounded-xl p-1 shadow-2xs">
                                {{-- Sebelumnya --}}
                                <button type="button" 
                                    @click="prevPage()" 
                                    :disabled="page <= 1"
                                    title="Halaman Sebelumnya"
                                    class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-600 hover:text-rose-600 hover:bg-rose-50 disabled:opacity-30 disabled:cursor-not-allowed transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                </button>

                                {{-- Halaman Saat Ini --}}
                                <span class="px-2.5 py-0.5 text-xs font-bold text-rose-700 bg-rose-50 rounded-lg select-none">
                                    <span x-text="page">1</span> / <span x-text="totalPages">{{ ceil($siswaPerhatian->count() / 5) }}</span>
                                </span>

                                {{-- Berikutnya --}}
                                <button type="button" 
                                    @click="nextPage()" 
                                    :disabled="page >= totalPages"
                                    title="Halaman Berikutnya"
                                    class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-600 hover:text-rose-600 hover:bg-rose-50 disabled:opacity-30 disabled:cursor-not-allowed transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Tab: Perlu Dipantau --}}
            <div x-show="ewTab === 'pantau'" x-cloak>
                @if($siswaPantau->isEmpty())
                    <div class="flex flex-col items-center justify-center py-6 text-center">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-emerald-100 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs sm:text-sm font-semibold text-slate-700">Tidak ada siswa pada kategori Perlu Dipantau</p>
                        <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Tidak ada siswa dengan kehadiran 75–89% bulan ini.</p>
                    </div>
                @else
                    <div x-data="{ 
                        page: 1, 
                        perPage: 5, 
                        total: {{ $siswaPantau->count() }},
                        get totalPages() { return Math.ceil(this.total / this.perPage) || 1; },
                        nextPage() { if(this.page < this.totalPages) this.page++; },
                        prevPage() { if(this.page > 1) this.page--; }
                    }">
                        <div class="flex items-center justify-between gap-2 sm:gap-3 mb-2.5 sm:mb-3">
                            <div class="flex items-center gap-1.5 sm:gap-2">
                                <span class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-bold bg-amber-100 text-amber-800">
                                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a8 8 0 100 16A8 8 0 0010 2zm1 11a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v4a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    Perlu Dipantau
                                </span>
                                <span class="text-[10px] sm:text-xs text-slate-500">Kehadiran 75–89%</span>
                            </div>
                            <span class="text-[11px] sm:text-xs font-semibold text-slate-500">
                                Total: <span class="text-amber-600 font-bold">{{ $siswaPantau->count() }}</span> siswa
                            </span>
                        </div>

                        <div class="space-y-1.5 sm:space-y-2">
                            @foreach($siswaPantau as $s)
                                <div x-show="Math.ceil({{ $loop->iteration }} / perPage) === page"
                                     @if($loop->iteration > 5) style="display: none;" @endif
                                     class="flex items-center gap-2.5 sm:gap-3 p-2.5 sm:p-3.5 rounded-xl bg-amber-50 border border-amber-100 hover:border-amber-200 transition-colors">
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-amber-200 text-amber-800 flex items-center justify-center text-[10px] sm:text-xs font-black shrink-0">
                                        {{ strtoupper(substr($s['nama'], 0, 1)) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs sm:text-sm font-bold text-slate-800 truncate">{{ $s['nama'] }}</p>
                                        <p class="text-[9.5px] sm:text-[11px] text-slate-500 leading-snug">
                                            <span class="font-semibold text-slate-700">{{ $s['kelas'] }}</span> &bull;
                                            Hadir: <span class="font-semibold text-emerald-600">{{ $s['hadir'] }}x</span> &bull;
                                            Izin: <span class="font-semibold text-amber-600">{{ $s['izin'] }}x</span> &bull;
                                            Sakit: <span class="font-semibold text-sky-600">{{ $s['sakit'] }}x</span> &bull;
                                            Alpa: <span class="font-semibold text-rose-600">{{ $s['alpa'] }}x</span>
                                        </p>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <span class="text-sm sm:text-lg font-black text-amber-600">{{ $s['persentase'] }}%</span>
                                        <div class="w-12 sm:w-20 h-1 sm:h-1.5 bg-amber-100 rounded-full mt-0.5 sm:mt-1 overflow-hidden">
                                            <div class="h-full bg-amber-400 rounded-full transition-all duration-500" style="width: {{ $s['persentase'] }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Pagination di Bawah Daftar Siswa --}}
                        <div class="mt-4 pt-3.5 flex items-center justify-between border-t border-amber-100/70">
                            <span class="text-[11px] sm:text-xs text-slate-500">
                                Halaman <span class="font-bold text-slate-700" x-text="page">1</span> dari <span class="font-bold text-slate-700" x-text="totalPages">{{ ceil($siswaPantau->count() / 5) }}</span>
                                <span class="text-slate-400">({{ $siswaPantau->count() }} siswa)</span>
                            </span>
                            <div class="inline-flex items-center gap-1.5 bg-white border border-slate-200 rounded-xl p-1 shadow-2xs">
                                {{-- Sebelumnya --}}
                                <button type="button" 
                                    @click="prevPage()" 
                                    :disabled="page <= 1"
                                    title="Halaman Sebelumnya"
                                    class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-600 hover:text-amber-600 hover:bg-amber-50 disabled:opacity-30 disabled:cursor-not-allowed transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                </button>

                                {{-- Halaman Saat Ini --}}
                                <span class="px-2.5 py-0.5 text-xs font-bold text-amber-700 bg-amber-50 rounded-lg select-none">
                                    <span x-text="page">1</span> / <span x-text="totalPages">{{ ceil($siswaPantau->count() / 5) }}</span>
                                </span>

                                {{-- Berikutnya --}}
                                <button type="button" 
                                    @click="nextPage()" 
                                    :disabled="page >= totalPages"
                                    title="Halaman Berikutnya"
                                    class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-600 hover:text-amber-600 hover:bg-amber-50 disabled:opacity-30 disabled:cursor-not-allowed transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Tab: Aman --}}
            <div x-show="ewTab === 'aman'" x-cloak>
                @if($siswaAman->isEmpty())
                    <div class="flex flex-col items-center justify-center py-6 text-center">
                        <p class="text-xs sm:text-sm font-semibold text-slate-700">Belum ada data siswa pada kategori Aman</p>
                        <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Belum ada siswa dengan kehadiran ≥ 90% bulan ini.</p>
                    </div>
                @else
                    <div x-data="{ 
                        page: 1, 
                        perPage: 5, 
                        total: {{ $siswaAman->count() }},
                        get totalPages() { return Math.ceil(this.total / this.perPage) || 1; },
                        nextPage() { if(this.page < this.totalPages) this.page++; },
                        prevPage() { if(this.page > 1) this.page--; }
                    }">
                        <div class="flex items-center justify-between gap-2 sm:gap-3 mb-2.5 sm:mb-3">
                            <div class="flex items-center gap-1.5 sm:gap-2">
                                <span class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-bold bg-emerald-100 text-emerald-800">
                                    Aman
                                </span>
                                <span class="text-[10px] sm:text-xs text-slate-400">Kehadiran ≥ 90%</span>
                            </div>
                            <span class="text-[10px] sm:text-xs font-semibold text-slate-500">Total: {{ $siswaAman->count() }} siswa</span>
                        </div>

                        <div class="space-y-2 sm:space-y-2.5">
                            @foreach($siswaAman as $index => $s)
                                <div x-show="Math.floor({{ $index }} / perPage) + 1 === page" x-cloak
                                     class="flex items-center gap-2.5 sm:gap-4 p-2.5 sm:p-3.5 rounded-xl bg-emerald-50/50 border border-emerald-100 hover:border-emerald-200 transition-colors">
                                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-extrabold text-xs sm:text-sm shrink-0">
                                        {{ strtoupper(substr($s['nama'], 0, 1)) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs sm:text-sm font-bold text-slate-800 truncate">{{ $s['nama'] }}</p>
                                        <p class="text-[9.5px] sm:text-[11px] text-slate-500 leading-snug">
                                            <span class="font-semibold text-slate-700">{{ $s['kelas'] }}</span> &bull;
                                            Hadir: <span class="font-semibold text-emerald-600">{{ $s['hadir'] }}x</span> &bull;
                                            Izin: <span class="font-semibold text-amber-600">{{ $s['izin'] }}x</span> &bull;
                                            Sakit: <span class="font-semibold text-sky-600">{{ $s['sakit'] }}x</span> &bull;
                                            Alpa: <span class="font-semibold text-rose-600">{{ $s['alpa'] }}x</span>
                                        </p>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <span class="text-sm sm:text-lg font-black text-emerald-600">{{ $s['persentase'] }}%</span>
                                        <div class="w-12 sm:w-20 h-1 sm:h-1.5 bg-emerald-100 rounded-full mt-0.5 sm:mt-1 overflow-hidden">
                                            <div class="h-full bg-emerald-500 rounded-full transition-all duration-500" style="width: {{ $s['persentase'] }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 pt-3.5 flex items-center justify-between border-t border-emerald-100/70">
                            <span class="text-[11px] sm:text-xs text-slate-500">
                                Halaman <span class="font-bold text-slate-700" x-text="page">1</span> dari <span class="font-bold text-slate-700" x-text="totalPages">{{ ceil($siswaAman->count() / 5) }}</span>
                                <span class="text-slate-400">({{ $siswaAman->count() }} siswa)</span>
                            </span>
                            <div class="inline-flex items-center gap-1.5 bg-white border border-slate-200 rounded-xl p-1 shadow-2xs">
                                <button type="button" @click="prevPage()" :disabled="page <= 1" title="Halaman Sebelumnya"
                                    class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-600 hover:text-emerald-600 hover:bg-emerald-50 disabled:opacity-30 disabled:cursor-not-allowed transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <span class="px-2.5 py-0.5 text-xs font-bold text-emerald-700 bg-emerald-50 rounded-lg select-none">
                                    <span x-text="page">1</span> / <span x-text="totalPages">{{ ceil($siswaAman->count() / 5) }}</span>
                                </span>
                                <button type="button" @click="nextPage()" :disabled="page >= totalPages" title="Halaman Berikutnya"
                                    class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-600 hover:text-emerald-600 hover:bg-emerald-50 disabled:opacity-30 disabled:cursor-not-allowed transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    </div>

    {{-- Grafik Statistik Kehadiran --}}
    <div class="mb-6">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-6">
            <div class="flex items-center justify-between mb-4 sm:mb-6">
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-navy shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                        </svg>
                        Statistik Kehadiran 7 Hari Terakhir
                    </h2>
                    <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">Tren status kehadiran siswa dalam kurun waktu 7 hari kerja terakhir.</p>
                </div>
            </div>

            <div class="relative w-full h-[240px] sm:h-[340px]">
                <canvas id="grafikKehadiran"></canvas>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('grafikKehadiran').getContext('2d');

            const gradHadir = ctx.createLinearGradient(0, 0, 0, 300);
            gradHadir.addColorStop(0, 'rgba(22, 163, 74, 0.25)');
            gradHadir.addColorStop(1, 'rgba(22, 163, 74, 0.0)');

            const gradIzin = ctx.createLinearGradient(0, 0, 0, 300);
            gradIzin.addColorStop(0, 'rgba(245, 158, 11, 0.25)');
            gradIzin.addColorStop(1, 'rgba(245, 158, 11, 0.0)');

            const gradSakit = ctx.createLinearGradient(0, 0, 0, 300);
            gradSakit.addColorStop(0, 'rgba(2, 132, 199, 0.25)');
            gradSakit.addColorStop(1, 'rgba(2, 132, 199, 0.0)');

            const gradAlpa = ctx.createLinearGradient(0, 0, 0, 300);
            gradAlpa.addColorStop(0, 'rgba(225, 29, 72, 0.25)');
            gradAlpa.addColorStop(1, 'rgba(225, 29, 72, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($dataGrafik['grafikLabel']),
                    datasets: [
                        {
                            label: 'Hadir',
                            data: @json($dataGrafik['grafikHadir']),
                            borderColor: '#16a34a',
                            backgroundColor: gradHadir,
                            fill: true,
                            tension: 0.35,
                            pointBackgroundColor: '#16a34a',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                        },
                        {
                            label: 'Izin',
                            data: @json($dataGrafik['grafikIzin']),
                            borderColor: '#f59e0b',
                            backgroundColor: gradIzin,
                            fill: true,
                            tension: 0.35,
                            pointBackgroundColor: '#f59e0b',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                        },
                        {
                            label: 'Sakit',
                            data: @json($dataGrafik['grafikSakit']),
                            borderColor: '#0284c7',
                            backgroundColor: gradSakit,
                            fill: true,
                            tension: 0.35,
                            pointBackgroundColor: '#0284c7',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                        },
                        {
                            label: 'Alpa',
                            data: @json($dataGrafik['grafikAlpa']),
                            borderColor: '#e11d48',
                            backgroundColor: gradAlpa,
                            fill: true,
                            tension: 0.35,
                            pointBackgroundColor: '#e11d48',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                        },
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 16,
                                font: { family: 'Plus Jakarta Sans', size: 12, weight: 600 }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            titleFont: { family: 'Plus Jakarta Sans', size: 13, weight: 'bold' },
                            bodyFont: { family: 'Plus Jakarta Sans', size: 12 },
                            padding: 12,
                            cornerRadius: 10,
                            boxPadding: 6,
                            usePointStyle: true
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: 'Plus Jakarta Sans', size: 11, weight: 500 }, color: '#64748b' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(226, 232, 240, 0.6)' },
                            ticks: { stepSize: 1, font: { family: 'Plus Jakarta Sans', size: 11, weight: 500 }, color: '#64748b' }
                        }
                    }
                }
            });
        });
    </script>
</x-app-custom-layout>