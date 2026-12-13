<x-app-custom-layout title="Input Presensi">
    <x-page-header
        title="Input Presensi Siswa"
        subtitle="Pilih kelas dan tanggal kegiatan belajar mengajar untuk mencatat presensi harian."
        badge="Presensi & Kehadiran"
        badgeColor="emerald"
        :breadcrumb="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Input Presensi']
        ]"
    >
        <x-slot:icon>
            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </x-slot:icon>

        <x-slot:actions>
            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-semibold text-slate-700 shadow-2xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Hari Ini: {{ \Carbon\Carbon::today()->locale('id')->settings(['formatFunction' => 'translatedFormat'])->translatedFormat('d F Y') }}</span>
            </div>
        </x-slot:actions>
    </x-page-header>

    @if(session('status') || session('success'))
        @php
            $statusMessage = session('status') ?? session('success');
        @endphp

        {{-- Floating Toast Notification (Melayang di pojok kanan atas / atas layar HP) --}}
        <div x-data="{ 
                showToast: true, 
                progress: 100, 
                currentTime: '',
                isPaused: false 
             }"
             x-init="
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                currentTime = `${hours}:${minutes} WIB`;

                const duration = 9000; // 9 detik (lebih santai dan mudah dibaca)
                const step = (50 / duration) * 100;
                let interval = setInterval(() => {
                    if (!isPaused) {
                        progress -= step;
                        if (progress <= 0) {
                            showToast = false;
                            clearInterval(interval);
                        }
                    }
                }, 50);
             "
             @mouseenter="isPaused = true"
             @mouseleave="isPaused = false"
             x-show="showToast"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="-translate-y-4 opacity-0 scale-95"
             x-transition:enter-end="translate-y-0 opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0 opacity-100 scale-100"
             x-transition:leave-end="-translate-y-2 opacity-0 scale-95"
             class="fixed top-4 inset-x-4 sm:inset-x-auto sm:top-5 sm:right-6 sm:w-96 z-50 select-none drop-shadow-2xl"
             x-cloak>
            <div class="relative overflow-hidden bg-gradient-to-r from-navy-deep via-navy to-navy-deep text-white rounded-2xl border border-white/20 shadow-2xl shadow-navy/40 p-4">
                {{-- Garis aksen emas di atas --}}
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-gold via-amber-300 to-gold"></div>
                
                {{-- Ambient glow dekoratif --}}
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-gold/15 rounded-full blur-xl pointer-events-none"></div>

                <div class="relative flex items-start gap-3.5">
                    {{-- Icon Badge Emas --}}
                    <div class="w-10 h-10 rounded-xl bg-gold/20 border border-gold/40 text-gold flex items-center justify-center shrink-0 shadow-sm mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    {{-- Isi Notifikasi --}}
                    <div class="flex-1 min-w-0 pr-1">
                        <div class="flex items-center gap-2 mb-0.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-gold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-gold animate-pulse"></span>
                                Presensi Berhasil
                            </span>
                            <span class="text-[10px] text-white/50">•</span>
                            <span class="text-[10px] text-white/70 font-medium" x-text="currentTime">{{ \Carbon\Carbon::now()->setTimezone('Asia/Jakarta')->format('H:i') }} WIB</span>
                        </div>
                        <p class="text-sm font-bold text-white leading-snug">
                            {{ $statusMessage }}
                        </p>
                        <p class="text-xs text-white/75 mt-0.5">
                            Data kehadiran siswa telah berhasil disimpan.
                        </p>
                    </div>

                    {{-- Tombol Tutup --}}
                    <button @click="showToast = false" type="button" class="text-white/60 hover:text-white hover:bg-white/10 p-1.5 rounded-lg transition-colors -mr-1 -mt-1 shrink-0" title="Tutup Notifikasi">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Progress Bar Timer (9 detik, halus) --}}
                <div class="mt-3 w-full bg-white/10 rounded-full h-1 overflow-hidden">
                    <div class="bg-gradient-to-r from-gold to-amber-300 h-full rounded-full transition-all duration-100 ease-linear"
                         :style="`width: ${progress}%`"></div>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ showError: true }" x-show="showError"
             class="relative overflow-hidden bg-rose-600 text-white rounded-2xl border border-white/15 shadow-lg p-4 sm:p-5 mb-6">
            <div class="relative flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-white/20 text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-rose-200">Terjadi Kesalahan</span>
                        <p class="text-sm font-bold text-white mt-0.5">{{ session('error') }}</p>
                    </div>
                </div>
                <button @click="showError = false" type="button" class="text-white/60 hover:text-white p-2 rounded-xl transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    @endif

    {{-- Form filter kelas & tanggal --}}
    <form method="GET" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 sm:p-6 mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-end gap-3.5 sm:gap-4">
        <div class="flex-1 min-w-0 sm:min-w-[200px]">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 sm:mb-2">Kelas <span class="text-rose-500">*</span></label>
            <select name="kelas_id" required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 sm:px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all">
                <option value="" disabled {{ !$kelasId ? 'selected' : '' }}>Pilih kelas...</option>
                @foreach($kelasList as $k)
                    <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex-1 min-w-0 sm:min-w-[200px]">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 sm:mb-2">Tanggal Presensi <span class="text-rose-500">*</span></label>
            <input type="date" name="tanggal" value="{{ $tanggal }}" required max="{{ now()->format('Y-m-d') }}"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 sm:px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all">
        </div>

        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white text-xs sm:text-sm font-semibold px-4 sm:px-5 py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer whitespace-nowrap shrink-0">
            <svg class="w-4 h-4 text-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            Tampilkan Siswa
        </button>
    </form>

    {{-- Daftar siswa untuk diisi presensinya --}}
    @if($kelasId)
        @if($siswaList->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-12 text-center text-slate-400">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <p class="font-medium text-slate-600">Belum Ada Siswa</p>
                <p class="text-xs text-slate-400 mt-1">Kelas yang dipilih belum memiliki data siswa terdaftar.</p>
            </div>
        @else
            <form method="POST" action="{{ route('presensi.store') }}">
                @csrf
                <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                <input type="hidden" name="tanggal" value="{{ $tanggal }}">

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    {{-- Header Tabel Presensi --}}
                    <div class="p-3.5 sm:p-4 bg-slate-50 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-2.5">
                        <div class="min-w-0">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-700 block sm:inline">Daftar Presensi ({{ count($siswaList) }} Siswa)</span>
                            <span class="text-[11px] text-slate-500 sm:ml-2 block sm:inline">Tanggal: <strong class="text-slate-800">{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</strong></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="setSemuaHadir()"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 active:scale-95 border border-emerald-200/80 rounded-xl transition-all cursor-pointer shadow-2xs"
                                    title="Atur semua status siswa menjadi Hadir sekaligus">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Set Semua Hadir</span>
                            </button>
                        </div>
                    </div>

                    {{-- Tabel Presensi: 100% Pas 1 Layar HP Tanpa Geser Horizontal --}}
                    <div class="w-full">
                        <style>
                            @media (max-width: 639px) {
                                .col-jenis-kelamin { display: none !important; }
                            }
                        </style>
                        <table class="w-full text-sm text-left table-fixed sm:table-auto">
                            <thead class="bg-slate-50/70 text-slate-500 font-semibold uppercase text-[11px] tracking-wider border-b border-slate-200/80">
                                <tr>
                                    <th class="px-3 sm:px-6 py-3 sm:py-3.5">Nama Siswa</th>
                                    <th class="col-jenis-kelamin px-6 py-3.5">Jenis Kelamin</th>
                                    <th class="px-3 sm:px-6 py-3 sm:py-3.5 text-right sm:text-left w-36 xs:w-40 sm:w-56">Status Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($siswaList as $s)
                                    @php $statusSaatIni = $presensiExisting[$s->id]->status ?? null; @endphp
                                    <tr x-data="{ currentStatus: '{{ $statusSaatIni ?? '' }}' }"
                                        class="hover:bg-slate-50/70 transition-colors">
                                        <td class="px-3 sm:px-6 py-3 sm:py-4">
                                            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                                                <div class="w-8 h-8 rounded-full bg-navy/10 text-navy flex items-center justify-center font-bold text-xs shrink-0 ring-2 ring-navy/5">
                                                    {{ strtoupper(substr($s->nama, 0, 1)) }}
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <p class="text-slate-800 font-bold text-xs sm:text-sm leading-tight truncate sm:whitespace-normal" title="{{ $s->nama }}">{{ $s->nama }}</p>
                                                    <div class="flex items-center gap-1.5 mt-0.5 text-[11px] text-slate-400">
                                                        <span class="font-mono">NIS: {{ $s->id_siswa }}</span>
                                                        <span class="sm:hidden text-slate-300">•</span>
                                                        @if($s->jenis_kelamin == 'Laki-laki')
                                                            <span class="sm:hidden inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-100">L</span>
                                                        @else
                                                            <span class="sm:hidden inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-100">P</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="col-jenis-kelamin px-6 py-4 text-slate-600 text-xs whitespace-nowrap">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium {{ $s->jenis_kelamin == 'Laki-laki' ? 'bg-sky-50 text-sky-700 border border-sky-100' : 'bg-rose-50 text-rose-700 border border-rose-100' }}">
                                                {{ $s->jenis_kelamin }}
                                            </span>
                                        </td>
                                        <td class="px-3 sm:px-6 py-3 sm:py-4 text-right sm:text-left">
                                            <select name="status[{{ $s->id }}]" required
                                                    x-model="currentStatus"
                                                    :class="{
                                                        'bg-emerald-50/80 border-emerald-300 text-emerald-800 font-bold': currentStatus === 'Hadir',
                                                        'bg-amber-50/80 border-amber-300 text-amber-800 font-bold': currentStatus === 'Izin',
                                                        'bg-sky-50/80 border-sky-300 text-sky-800 font-bold': currentStatus === 'Sakit',
                                                        'bg-rose-50/80 border-rose-300 text-rose-800 font-bold': currentStatus === 'Alpa',
                                                        'bg-slate-50/70 border-slate-200 text-slate-700 font-medium': !currentStatus
                                                    }"
                                                    class="w-full max-w-[130px] xs:max-w-[145px] sm:max-w-none sm:w-56 rounded-xl border px-2 sm:px-3.5 py-2 text-xs sm:text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all cursor-pointer">
                                                <option value="" disabled {{ !$statusSaatIni ? 'selected' : '' }}>-- Status --</option>
                                                <option value="Hadir" {{ $statusSaatIni == 'Hadir' ? 'selected' : '' }}>🟢 Hadir</option>
                                                <option value="Izin" {{ $statusSaatIni == 'Izin' ? 'selected' : '' }}>🟡 Izin</option>
                                                <option value="Sakit" {{ $statusSaatIni == 'Sakit' ? 'selected' : '' }}>🔵 Sakit</option>
                                                <option value="Alpa" {{ $statusSaatIni == 'Alpa' ? 'selected' : '' }}>🔴 Alpa</option>
                                            </select>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <p class="text-[11px] text-slate-400">
                        💡 Tips: Gunakan <strong>Set Semua Hadir</strong> untuk mengisi otomatis.
                    </p>
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white font-semibold text-xs sm:text-sm px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer whitespace-nowrap shrink-0">
                            <svg class="w-4 h-4 text-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Simpan Presensi</span>
                        </button>
                    </div>
                </div>
            </form>

            <script>
                function setSemuaHadir() {
                    document.querySelectorAll('select[name^="status["]').forEach(select => {
                        select.value = 'Hadir';
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                        select.dispatchEvent(new Event('input', { bubbles: true }));
                    });
                }
            </script>
        @endif
    @endif
</x-app-custom-layout>