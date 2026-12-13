<x-app-custom-layout title="Laporan Rekap">
    <x-page-header
        title="Laporan Rekapitulasi Presensi"
        subtitle="Analisis kehadiran siswa, statistik persentase kehadiran, dan unduh dokumen rekapitulasi resmi."
        badge="Laporan & Arsip"
        badgeColor="sky"
        :breadcrumb="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Laporan Rekapitulasi']
        ]"
    >
        <x-slot:icon>
            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </x-slot:icon>

        @if($ringkasan && $ringkasan['total_siswa'] > 0)
            <x-slot:actions>
                <a href="{{ route('laporan.pdf', ['kelas_id' => $kelasId, 'dari_tanggal' => $dariTanggal, 'sampai_tanggal' => $sampaiTanggal, 'search' => $search, 'tahun_akademik' => $tahunAkademik, 'semester' => $semester ?? 'semua']) }}"
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl shadow-md shadow-navy/20 hover:shadow-lg transition-all duration-200">
                    <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Unduh PDF Laporan
                </a>
            </x-slot:actions>
        @endif
    </x-page-header>

    {{-- Form Filter Komprehensif --}}
    <form method="GET" id="formFilterRekap" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 sm:p-5 mb-8 space-y-3.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-2.5">
            {{-- Filter 1: Cari Nama / NIS --}}
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5 truncate">Cari Siswa</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Nama / NIS..."
                           class="w-full pl-8 pr-2.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50/50 text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all">
                </div>
            </div>

            {{-- Filter 2: Pilihan Kelas (Termasuk Semua Kelas) --}}
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5 truncate">Pilih Kelas</label>
                <select name="kelas_id" id="filterKelasId"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-2.5 py-2 text-xs text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all">
                    <option value="semua" {{ ($kelasId ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ ($kelasId ?? '') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter 3: Tahun Ajaran (Ketik) --}}
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5 truncate">Tahun Ajaran <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <input type="text" name="tahun_akademik" id="filterTahunAkademik" list="tahunListOptions" value="{{ $tahunAkademik ?? '' }}" placeholder="2024/2025" required
                           class="w-full rounded-xl border {{ isset($errors) && $errors->has('tahun_akademik') ? 'border-rose-400 ring-2 ring-rose-200' : 'border-slate-200' }} bg-slate-50/50 px-2.5 py-2 text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all">
                    <datalist id="tahunListOptions">
                        @foreach($tahunList as $th)
                            <option value="{{ $th }}"></option>
                        @endforeach
                    </datalist>
                </div>
                @error('tahun_akademik')
                    <p id="serverTahunError" class="mt-1 text-[11px] font-semibold text-rose-600 flex items-center gap-1">
                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.072 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Filter 4: Semester --}}
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5 truncate">Semester</label>
                <select name="semester" id="filterSemester"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-2.5 py-2 text-xs text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all">
                    <option value="ganjil" {{ ($semester ?? 'ganjil') === 'ganjil' ? 'selected' : '' }}>Semester Ganjil</option>
                    <option value="genap" {{ ($semester ?? '') === 'genap' ? 'selected' : '' }}>Semester Genap</option>
                </select>
            </div>

            {{-- Filter 5: Dari Tanggal --}}
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5 truncate">Dari Tanggal <span class="text-rose-500">*</span></label>
                <input type="date" name="dari_tanggal" id="filterDariTanggal" value="{{ $dariTanggal }}" required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-2 py-2 text-xs text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all">
            </div>

            {{-- Filter 6: Sampai Tanggal --}}
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5 truncate">Sampai Tanggal <span class="text-rose-500">*</span></label>
                <input type="date" name="sampai_tanggal" id="filterSampaiTanggal" value="{{ $sampaiTanggal }}" required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-2 py-2 text-xs text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all">
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100">
            {{-- Info Periode Kalender yang Bersih & Elegan --}}
            <div class="flex items-center gap-2.5 text-xs text-slate-600">
                <div class="w-7 h-7 rounded-lg bg-navy/10 text-navy flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-slate-500 font-medium">Periode Rekap:</span>
                    <span class="inline-flex items-center font-bold text-slate-800 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200/80 text-xs">
                        {{ \Carbon\Carbon::parse($dariTanggal)->translatedFormat('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($sampaiTanggal)->translatedFormat('d M Y') }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                        {{ $semester === 'genap' ? 'Semester Genap' : 'Semester Ganjil' }}
                    </span>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center gap-2">
                @if($search || ($kelasId && $kelasId !== 'semua') || $tahunAkademik || ($semester && $semester !== 'ganjil'))
                    <a href="{{ route('laporan.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-700 px-3 py-2 transition">
                        Reset Filter
                    </a>
                @endif
                <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white text-xs font-bold px-4 py-2 rounded-xl shadow-xs hover:shadow transition-all">
                    <svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Tampilkan Rekap</span>
                </button>
            </div>
        </div>
    </form>

    @if($ringkasan)
        {{-- Ringkasan Statistik --}}
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mb-6">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Siswa</p>
                <p class="text-2xl font-black text-navy mt-1">{{ $ringkasan['total_siswa'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 border-l-4 border-l-emerald-500">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Hadir</p>
                <p class="text-2xl font-black text-emerald-700 mt-1">{{ $ringkasan['total_hadir'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 border-l-4 border-l-amber-400">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Izin</p>
                <p class="text-2xl font-black text-amber-700 mt-1">{{ $ringkasan['total_izin'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 border-l-4 border-l-sky-500">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Sakit</p>
                <p class="text-2xl font-black text-sky-700 mt-1">{{ $ringkasan['total_sakit'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 border-l-4 border-l-rose-500">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Alpa</p>
                <p class="text-2xl font-black text-rose-700 mt-1">{{ $ringkasan['total_alpa'] }}</p>
            </div>
        </div>



        {{-- Action Bar (Export PDF) --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-base font-bold text-slate-800">Detail Rekapitulasi Kehadiran Siswa</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    @if($isSemuaKelas)
                        Data kehadiran otomatis dikelompokkan per kelas (tinggal atur periode tanggal).
                    @else
                        Menampilkan rekapitulasi kehadiran untuk kelas {{ $kelasNama }}.
                    @endif
                </p>
            </div>
            <a href="{{ route('laporan.pdf', ['kelas_id' => $kelasId, 'dari_tanggal' => $dariTanggal, 'sampai_tanggal' => $sampaiTanggal, 'search' => $search, 'tahun_akademik' => $tahunAkademik, 'semester' => $semester ?? 'ganjil']) }}"
               class="inline-flex items-center gap-2 bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs transition-all self-start sm:self-auto">
                <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Unduh PDF Laporan
            </a>
        </div>

        @php
            $rekapPerKelas = $rekap->groupBy('kelas');
            $allSlugs = $rekapPerKelas->keys()->map(fn($k) => \Illuminate\Support\Str::slug($k))->values();
            $isSearching = !empty(trim($search ?? ''));
            // Jika user mencari nama/NIS siswa, memilih kelas tertentu, atau hanya ada 1 kelas, langsung buka otomatis
            $shouldOpenAll = $isSearching || !$isSemuaKelas || $rekapPerKelas->count() === 1;
            if ($shouldOpenAll) {
                $openedMap = [];
                foreach ($allSlugs as $slug) {
                    $openedMap[$slug] = true;
                }
                $initialOpened = json_encode((object) $openedMap);
            } else {
                $initialOpened = '{}';
            }
        @endphp

        <div x-data="{
            opened: {{ $initialOpened }},
            allSlugs: {{ json_encode($allSlugs) }},
            toggle(slug) {
                this.opened[slug] = !this.opened[slug];
            },
            isOpen(slug) {
                return !!this.opened[slug];
            },
            openAndScroll(slug) {
                this.opened[slug] = true;
                this.$nextTick(() => {
                    const el = document.getElementById('kelas-' + slug);
                    if (el) {
                        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            },
            openAll() {
                this.allSlugs.forEach(s => this.opened[s] = true);
            },
            closeAll() {
                this.opened = {};
            }
        }">
            @if($rekap->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-12 text-center text-slate-400">
                    <div class="flex flex-col items-center justify-center">
                        <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="text-sm font-semibold text-slate-600">Belum ada data presensi yang sesuai kriteria filter.</p>
                        <p class="text-xs text-slate-400 mt-1">Coba sesuaikan tanggal, filter kelas, atau tahun ajaran.</p>
                    </div>
                </div>
            @else
                @if($isSemuaKelas && $rekapPerKelas->count() > 1)
                    {{-- Quick Navigation: Daftar Kelompok Kelas --}}
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 sm:p-5 mb-6">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 mb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-navy/10 text-navy flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-slate-800">
                                            Daftar Kelompok Kelas
                                        </h3>
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-navy/10 text-navy">
                                            {{ $rekapPerKelas->count() }} Kelas
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        @if($isSearching)
                                            <span class="text-emerald-700 font-semibold inline-flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                Hasil pencarian nama siswa &mdash; kelas langsung dibuka otomatis.
                                            </span>
                                        @else
                                            Daftar nama siswa tersembunyi secara default. Klik pill atau card kelas untuk melihat nama siswa.
                                        @endif
                                    </p>
                                </div>
                            </div>

                            {{-- Tombol Buka / Tutup Semua --}}
                            <div class="flex items-center gap-2 self-start sm:self-auto shrink-0">
                                <button type="button"
                                        @click="openAll()"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-50 hover:bg-navy hover:text-white text-slate-700 border border-slate-200 transition-all cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                    </svg>
                                    Buka Semua
                                </button>
                                <button type="button"
                                        @click="closeAll()"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 transition-all cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Tutup Semua
                                </button>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 sm:gap-2.5">
                            @foreach($rekapPerKelas as $namaK => $siswas)
                                @php
                                    $slug = \Illuminate\Support\Str::slug($namaK);
                                @endphp
                                <button type="button"
                                        @click="openAndScroll('{{ $slug }}')"
                                        :class="isOpen('{{ $slug }}')
                                            ? 'bg-navy text-white border-navy shadow-sm ring-2 ring-navy/20'
                                            : 'bg-white hover:bg-slate-50 text-slate-700 border-slate-200/90 hover:border-navy/40 hover:shadow-2xs'"
                                        class="inline-flex items-center gap-2 px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-xl text-xs font-semibold border transition-all duration-150 cursor-pointer group">
                                    <span class="font-bold tracking-tight">{{ $namaK }}</span>
                                    <span :class="isOpen('{{ $slug }}')
                                            ? 'bg-white/20 text-white'
                                            : 'bg-slate-100 text-slate-600 group-hover:bg-slate-200/80'"
                                          class="px-2 py-0.5 rounded-md text-[11px] font-bold transition-colors">
                                        {{ $siswas->count() }}
                                    </span>
                                    <svg :class="isOpen('{{ $slug }}') ? 'rotate-180 text-white' : 'text-slate-400 group-hover:text-navy'"
                                         class="w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Kartu & Tabel Rekap per Kelas (Collapsible) --}}
                @foreach($rekapPerKelas as $namaK => $siswas)
                    @php
                        $slug     = \Illuminate\Support\Str::slug($namaK);
                        $clsHadir = $siswas->sum('hadir');
                        $clsIzin  = $siswas->sum('izin');
                        $clsSakit = $siswas->sum('sakit');
                        $clsAlpa  = $siswas->sum('alpa');
                        $clsTotal = $clsHadir + $clsIzin + $clsSakit + $clsAlpa;
                        $clsAvg   = $clsTotal > 0 ? round(($clsHadir / $clsTotal) * 100, 1) : 0;
                    @endphp
                    <div id="kelas-{{ $slug }}"
                         class="bg-white rounded-2xl border transition-all duration-200 overflow-hidden mb-4 scroll-mt-24"
                         :class="isOpen('{{ $slug }}')
                             ? 'border-navy/40 shadow-sm ring-1 ring-navy/15'
                             : 'border-slate-200/80 shadow-xs hover:border-slate-300'">

                        {{-- Header Kelas yang Dapat Diklik untuk Expand/Collapse --}}
                        <div @click="toggle('{{ $slug }}')"
                             class="p-4 sm:p-5 bg-gradient-to-r from-slate-50/80 via-slate-50/40 to-white flex flex-col md:flex-row md:items-center md:justify-between gap-3.5 cursor-pointer select-none transition-colors hover:bg-slate-50">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm shrink-0 transition-colors"
                                     :class="isOpen('{{ $slug }}') ? 'bg-navy text-white shadow-xs' : 'bg-navy/10 text-navy'">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2.5">
                                        <h3 class="font-bold text-slate-800 text-base sm:text-lg">Kelas {{ $namaK }}</h3>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-navy/10 text-navy">
                                            {{ $siswas->count() }} Siswa
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Rata-rata Kehadiran: <strong class="text-emerald-700">{{ $clsAvg }}%</strong>
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between md:justify-end gap-3 flex-wrap">
                                {{-- Badge Ringkasan Cepat --}}
                                <div class="flex items-center gap-1.5 flex-wrap text-xs">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-semibold text-[11px]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Hadir: {{ $clsHadir }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 font-semibold text-[11px]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Izin: {{ $clsIzin }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 font-semibold text-[11px]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                        Sakit: {{ $clsSakit }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 font-semibold text-[11px]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Alpa: {{ $clsAlpa }}
                                    </span>
                                </div>

                                {{-- Tombol Status Buka/Tutup --}}
                                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all border shrink-0"
                                     :class="isOpen('{{ $slug }}')
                                         ? 'bg-navy text-white border-navy shadow-xs'
                                         : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'">
                                    <span x-text="isOpen('{{ $slug }}') ? 'Tutup Daftar Siswa' : 'Lihat Daftar Siswa'"></span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200"
                                         :class="isOpen('{{ $slug }}') ? 'rotate-180' : ''"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Tabel Siswa Kelas Ini (Tampil Saat Card Terbuka) --}}
                        <div x-show="isOpen('{{ $slug }}')"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-2"
                             class="border-t border-slate-200/80 overflow-x-auto">
                            <table class="w-full text-sm text-left min-w-[700px]">
                                <thead class="bg-slate-50 text-slate-500 font-semibold uppercase text-[11px] tracking-wider border-b border-slate-200/80">
                                    <tr>
                                        <th class="px-5 py-3 w-12 text-center">No</th>
                                        <th class="px-6 py-3">Nama Siswa</th>
                                        <th class="px-4 py-3 text-center">Hadir</th>
                                        <th class="px-4 py-3 text-center">Izin</th>
                                        <th class="px-4 py-3 text-center">Sakit</th>
                                        <th class="px-4 py-3 text-center">Alpa</th>
                                        <th class="px-4 py-3 text-center">Total Hari</th>
                                        <th class="px-6 py-3 text-right">Persentase Kehadiran</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($siswas as $idx => $r)
                                        <tr class="hover:bg-slate-50/60 transition-colors">
                                            <td class="px-5 py-3.5 text-center text-xs text-slate-400 font-medium">{{ $loop->iteration }}</td>
                                            <td class="px-6 py-3.5">
                                                <p class="font-bold text-slate-800">{{ $r['nama'] }}</p>
                                                <p class="text-[11px] font-mono text-slate-400">{{ $r['id_siswa'] }} &bull; {{ $r['tahun_akademik'] }}</p>
                                            </td>
                                            <td class="px-4 py-3.5 text-center text-emerald-700 font-semibold">{{ $r['hadir'] }}</td>
                                            <td class="px-4 py-3.5 text-center text-amber-700 font-semibold">{{ $r['izin'] }}</td>
                                            <td class="px-4 py-3.5 text-center text-sky-700 font-semibold">{{ $r['sakit'] }}</td>
                                            <td class="px-4 py-3.5 text-center text-rose-700 font-semibold">{{ $r['alpa'] }}</td>
                                            <td class="px-4 py-3.5 text-center font-bold text-slate-700">{{ $r['total'] }}</td>
                                            <td class="px-6 py-3.5 text-right">
                                                @php
                                                    $pct = $r['persentase'];
                                                    $sw  = $r['status_warning'] ?? ($pct >= 90 ? 'aman' : ($pct >= 75 ? 'pantau' : 'perhatian'));
                                                @endphp
                                                <div class="flex flex-col items-end gap-1">
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold
                                                        {{ $sw === 'aman' ? 'bg-emerald-100 text-emerald-800' : ($sw === 'pantau' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                                        @if($sw === 'perhatian')
                                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                                            Perlu Perhatian
                                                        @elseif($sw === 'pantau')
                                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a8 8 0 100 16A8 8 0 0010 2zm1 11a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v4a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                                            Perlu Dipantau
                                                        @else
                                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                            Aman
                                                        @endif
                                                    </span>
                                                    <span class="text-xs font-bold text-slate-600">{{ number_format($pct, 2) }}%</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    @endif

    {{-- Validasi & Otomatisasi Rentang Tanggal Semester --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('formFilterRekap');
            const tahunInput = document.getElementById('filterTahunAkademik');
            const semesterSelect = document.getElementById('filterSemester');
            const dariTanggalInput = document.getElementById('filterDariTanggal');
            const sampaiTanggalInput = document.getElementById('filterSampaiTanggal');
            const serverError = document.getElementById('serverTahunError');

            // Tambahkan elemen pesan error JS (hidden by default)
            const errorDiv = document.createElement('div');
            errorDiv.id = 'tahunAjaranError';
            errorDiv.className = 'hidden mt-1.5 text-xs font-semibold text-rose-600 flex items-center gap-1';
            errorDiv.innerHTML = '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.072 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg> Tahun Ajaran wajib diisi.';
            tahunInput.closest('.relative').parentElement.appendChild(errorDiv);

            // Fungsi untuk sinkronisasi rentang tanggal berdasarkan Tahun Ajaran & Semester
            function syncSemesterDates() {
                const th = tahunInput.value.trim();
                const sem = semesterSelect.value;
                const match = th.match(/^(\d{4})[\/\-](\d{4})$/);
                if (!match) return;

                const startY = parseInt(match[1]);
                const endY = parseInt(match[2]);

                if (sem === 'genap') {
                    dariTanggalInput.value = `${endY}-01-01`;
                    sampaiTanggalInput.value = `${endY}-06-30`;
                } else {
                    dariTanggalInput.value = `${startY}-07-01`;
                    sampaiTanggalInput.value = `${startY}-12-31`;
                }
            }

            semesterSelect.addEventListener('change', syncSemesterDates);

            // Hilangkan error saat user mulai mengetik tahun ajaran
            tahunInput.addEventListener('input', function () {
                if (tahunInput.value.trim() !== '') {
                    errorDiv.classList.add('hidden');
                    if (serverError) serverError.classList.add('hidden');
                    tahunInput.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
                }
            });

            tahunInput.addEventListener('change', syncSemesterDates);

            // Validasi saat submit
            form.addEventListener('submit', function (e) {
                if (tahunInput.value.trim() === '') {
                    e.preventDefault();
                    errorDiv.classList.remove('hidden');
                    if (serverError) serverError.classList.add('hidden');
                    tahunInput.classList.add('border-rose-400', 'ring-2', 'ring-rose-200');
                    tahunInput.focus();
                }
            });
        });
    </script>
</x-app-custom-layout>