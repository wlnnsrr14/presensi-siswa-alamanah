<x-app-custom-layout title="Kenaikan Kelas">
    <x-page-header
        title="Proses Kenaikan Kelas & Kelulusan"
        subtitle="Menaikkan tingkat siswa ke jenjang berikutnya secara otomatis dan memperbarui tahun akademik tanpa menghapus riwayat presensi."
        badge="Tahun Ajaran Baru"
        badgeColor="indigo"
        :backUrl="route('data-siswa.index')"
        backLabel="Kembali ke Data Siswa"
        :breadcrumb="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Data Siswa', 'url' => route('data-siswa.index')],
            ['label' => 'Kenaikan Kelas']
        ]"
    >
        <x-slot:icon>
            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
            </svg>
        </x-slot:icon>
    </x-page-header>

    {{-- Notifikasi Status / Pesan Sukses --}}
    @if(session('status'))
        <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200/80 p-4 text-emerald-800 flex items-start gap-3 shadow-xs">
            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-1 text-xs sm:text-sm font-semibold leading-relaxed">
                {{ session('status') }}
            </div>
        </div>
    @endif

    {{-- Notifikasi Error Validasi --}}
    @if($errors->any())
        <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200/80 p-4 text-rose-800 flex items-start gap-3 shadow-xs">
            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-1 text-xs sm:text-sm font-semibold leading-relaxed">
                @foreach($errors->all() as $err)
                    <p>{{ $err }}</p>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Info Card Alur Kenaikan Kelas --}}
    <div class="bg-gradient-to-br from-navy via-navy-deep to-slate-900 rounded-2xl p-6 mb-8 text-white shadow-lg relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-gold/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10">
            <div class="flex items-center gap-2.5 mb-3">
                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-gold/20 text-gold-light border border-gold/30">
                    Sistem Otomatis & Pemilihan Jurusan
                </span>
                <h3 class="text-base sm:text-lg font-bold">Aturan Alur Kenaikan Kelas</h3>
            </div>
           

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3.5 border border-white/10">
                    <div class="flex items-center justify-between mb-1.5 font-bold text-sky-300">
                        <span>Tingkat X (10)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                        <span>Pilihan Konsentrasi (11)</span>
                    </div>
                    <p class="text-slate-300 text-[11px]">Siswa memilih konsentrasi keahlian (XI RPL, XI PG, XI TSM, dll) sesuai Kurikulum Merdeka.</p>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3.5 border border-white/10">
                    <div class="flex items-center justify-between mb-1.5 font-bold text-amber-300">
                        <span>Tingkat XI (11)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                        <span>Tingkat XII (12)</span>
                    </div>
                    <p class="text-slate-300 text-[11px]">Siswa naik ke kelas 12 dengan jurusan dan rombel yang sama.</p>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3.5 border border-white/10">
                    <div class="flex items-center justify-between mb-1.5 font-bold text-emerald-300">
                        <span>Tingkat XII (12)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                        <span>Lulus (Arsip)</span>
                    </div>
                    <p class="text-slate-300 text-[11px]">Status berubah menjadi "Lulus", tersimpan aman di riwayat dan tidak muncul di presensi harian.</p>
                </div>
            </div>
        </div>
    </div>

    @if(empty($siswaByKelas))
        <div class="bg-white rounded-2xl border border-slate-200/80 p-8 sm:p-12 text-center shadow-xs">
            <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h4 class="text-base font-bold text-slate-800 mb-1">
                @if(!empty($sudahNaikCount) && $sudahNaikCount > 0)
                    Semua Siswa Telah Berhasil Dipromosikan!
                @else
                    Tidak Ada Siswa Aktif yang Perlu Dipromosikan
                @endif
            </h4>
            <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto mb-5">
                @if(!empty($sudahNaikCount) && $sudahNaikCount > 0)
                    Sebanyak <strong>{{ $sudahNaikCount }}</strong> siswa telah berada di Tahun Akademik <strong>{{ $suggestedTahun }}</strong>. Tidak ada siswa yang tertinggal di tahun sebelumnya ({{ $currentTahun }}).
                @else
                    Seluruh data siswa aktif telah dipetakan atau tidak ditemukan data di tahun akademik {{ $currentTahun }}.
                @endif
            </p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="{{ route('data-siswa.index', ['tahun_akademik' => $suggestedTahun]) }}"
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-navy to-navy-deep text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl shadow-xs transition hover:opacity-90">
                    <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Lihat Data Siswa ({{ $suggestedTahun }})</span>
                </a>
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('data-siswa.proses-naik-kelas') }}" id="form-naik-kelas"
              onsubmit="return validateFullSubmit()">
            @csrf
            <input type="hidden" name="tahun_akademik_asal" value="{{ $currentTahun }}">
            <input type="hidden" name="action_kelas_id" id="action_kelas_id_input" value="">
            <input type="hidden" name="siswa_naik_json" id="siswa_naik_json_input" value="">
            <input type="hidden" name="siswa_target_kelas_json" id="siswa_target_kelas_json_input" value="">

            {{-- Input Tahun Akademik Baru & Semester --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-7 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Tahun Akademik Baru <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <div class="relative flex-1">
                                <input type="text" name="tahun_akademik_baru"
                                       value="{{ old('tahun_akademik_baru', $suggestedTahun) }}"
                                       required placeholder="Contoh: 2025/2026"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                            </div>
                            <span class="text-xs text-slate-500 shrink-0 self-center">
                                Sebelumnya: <strong class="text-slate-700">{{ $currentTahun }}</strong>
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-2">
                            Ketik tahun akademik baru, misalnya: <code class="text-navy font-bold">2026/2027</code>.
                        </p>
                        @error('tahun_akademik_baru')
                            <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Semester <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" value="Semester Ganjil" readonly
                               class="w-full rounded-xl border border-slate-200 bg-slate-100/90 px-4 py-2.5 text-sm font-bold text-slate-700 focus:outline-none cursor-not-allowed">
                        <input type="hidden" name="semester" value="Ganjil">
                        <p class="text-[11px] text-slate-400 mt-2">
                            Tahun ajaran baru otomatis dimulai pada <strong>Semester Ganjil</strong> (tidak bisa diubah).
                        </p>
                        @error('semester')
                            <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                @if(!empty($sudahNaikCount) && $sudahNaikCount > 0)
                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span>Status Progres: <strong>{{ $sudahNaikCount }}</strong> siswa telah dipromosikan ke {{ $suggestedTahun }}.</span>
                        <a href="{{ route('data-siswa.index', ['tahun_akademik' => $suggestedTahun]) }}" class="text-navy hover:underline font-bold">
                            Lihat Siswa yang Sudah Naik &rarr;
                        </a>
                    </div>
                @endif
            </div>

            {{-- Filter Global & Informasi --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 sm:p-5 mb-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <span>Pemeriksaan Siswa Per Kelas</span>
                        <span class="text-[11px] font-normal text-slate-500">(Hilangkan centang jika ada siswa yang tinggal kelas)</span>
                    </h4>
                    <p class="text-xs text-slate-500 mt-0.5">Gunakan kolom pencarian di bawah untuk mencari nama siswa dengan cepat di kelas masing-masing.</p>
                </div>

                {{-- Pencarian Cepat Lintas Semua Kelas --}}
                <div class="relative w-full md:w-80">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" id="global-student-search" oninput="filterAllClasses(this.value)"
                           placeholder="Cari nama siswa di semua kelas..."
                           class="w-full pl-10 pr-9 py-2 text-xs sm:text-sm rounded-xl border border-slate-200 bg-slate-50/50 text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                    <button type="button" id="clear-global-search" onclick="clearGlobalSearch()"
                            class="hidden absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Accordion Daftar Siswa per Kelas --}}
            <div class="space-y-4 mb-8">
                @foreach($siswaByKelas as $index => $item)
                    @php
                        $kelas = $item['kelas'];
                        $nextKelas = $item['next_kelas'];
                        $siswaList = $item['siswa'];
                        $isLulus = ($nextKelas === 'LULUS');
                        $isKelas10 = $item['is_kelas_10'] ?? (bool) preg_match('/^(kelas\s+)?(x|10)\b/i', $kelas->nama_kelas);
                    @endphp

                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden transition-all duration-200 class-accordion-item"
                         id="accordion-kelas-{{ $kelas->id }}"
                         x-data="{ open: true, search: '' }"
                         x-effect="if (search) open = true">
                        
                        {{-- Header Kelas --}}
                        <div class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/70 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <button type="button" @click="open = !open" class="text-slate-400 hover:text-slate-600 transition p-1">
                                    <svg class="w-5 h-5 transform transition-transform" :class="{'rotate-180': !open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm sm:text-base font-bold text-slate-800 nama-kelas-text">{{ $kelas->nama_kelas }}</span>
                                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                        @if($isLulus)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                                LULUS
                                            </span>
                                        @elseif($isKelas10)
                                            {{-- Sesuai Gambar Catatan: Naik ke kelas : [Pilih Kelas v] [Naik Kelas] --}}
                                            <div class="inline-flex flex-wrap items-center gap-2 bg-amber-50/90 border border-amber-300/80 rounded-xl px-3 py-1.5 shadow-2xs">
                                                <span class="text-xs font-bold text-amber-900 flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                                    </svg>
                                                    Naik ke kelas :
                                                </span>
                                                <select name="target_kelas[{{ $kelas->id }}]"
                                                        id="target_kelas_{{ $kelas->id }}"
                                                        onchange="handleTargetKelasChange('{{ $kelas->id }}', this.value)"
                                                        class="rounded-lg border border-amber-300 bg-white px-2.5 py-1 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500 transition shadow-2xs">
                                                    <option value="">Pilih Kelas</option>
                                                    @foreach($pilihanKelas11 as $pilihan)
                                                        <option value="{{ $pilihan }}">{{ $pilihan }}</option>
                                                    @endforeach
                                                </select>

                                                <button type="button"
                                                        onclick="submitKenaikanKelas10('{{ $kelas->id }}', '{{ $kelas->nama_kelas }}')"
                                                        title="Naikkan siswa yang dicentang di kelas ini ke kelas tujuan yang dipilih"
                                                        class="inline-flex items-center gap-1.5 bg-amber-600 hover:bg-amber-700 active:bg-amber-800 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-xs hover:shadow transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    <span>Naik Kelas</span>
                                                </button>
                                            </div>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-navy/10 text-navy">
                                                {{ $nextKelas }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $kelas->jurusan }} &bull; {{ $siswaList->count() }} Siswa</p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
                                {{-- Input Pencarian Nama Khusus di Kelas Ini --}}
                                <div class="relative flex-1 sm:w-60">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" x-model="search" placeholder="Cari nama di {{ $kelas->nama_kelas }}..."
                                           class="w-full pl-8 pr-7 py-1.5 text-xs rounded-xl border border-slate-200 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                                    <button type="button" x-show="search" @click="search = ''"
                                            class="absolute inset-y-0 right-0 pr-2 flex items-center text-slate-400 hover:text-slate-600">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>

                                <button type="button"
                                        onclick="checkAllClass('class-group-{{ $kelas->id }}', true)"
                                        class="text-xs font-semibold px-2.5 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 transition shadow-2xs">
                                    Centang Semua
                                </button>
                                <button type="button"
                                        onclick="checkAllClass('class-group-{{ $kelas->id }}', false)"
                                        class="text-xs font-semibold px-2.5 py-1.5 rounded-xl bg-white border border-slate-200 text-rose-600 hover:bg-rose-50 transition shadow-2xs">
                                    Batal Semua
                                </button>
                            </div>
                        </div>

                        {{-- Daftar Siswa di Kelas Ini --}}
                        <div x-show="open" class="p-4 sm:p-5" id="class-group-{{ $kelas->id }}">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2.5">
                                @foreach($siswaList as $s)
                                    <div class="student-item-card flex flex-col justify-between p-2.5 rounded-xl border border-slate-200/80 hover:bg-slate-50/80 transition select-none"
                                         data-search="{{ strtolower($s->nama . ' ' . $s->id_siswa) }}"
                                         x-show="!search || '{{ strtolower(addslashes($s->nama . ' ' . $s->id_siswa)) }}'.includes(search.toLowerCase())"
                                         x-data="{ isChecked: true }"
                                         :class="{ 'border-rose-300 bg-rose-50/50 shadow-2xs': !isChecked }">
                                        <label class="flex items-center gap-3 cursor-pointer">
                                            <input type="checkbox" name="siswa_naik[]" value="{{ $s->id }}" checked
                                                   @change="isChecked = $el.checked"
                                                   class="siswa-checkbox rounded text-navy focus:ring-navy w-4 h-4">
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center justify-between gap-1.5">
                                                    <p class="text-xs font-bold truncate" :class="isChecked ? 'text-slate-800' : 'text-rose-700'">
                                                        {{ $s->nama }}
                                                    </p>
                                                    <span x-show="!isChecked" class="text-[10px] font-bold text-rose-700 px-1.5 py-0.5 rounded-md bg-rose-100 border border-rose-200 shrink-0">
                                                        Tinggal
                                                    </span>
                                                </div>
                                                <p class="text-[11px] font-mono text-slate-400">{{ $s->id_siswa }} &bull; {{ $s->jenis_kelamin }}</p>
                                            </div>
                                        </label>

                                        @if($isKelas10)
                                            <div class="mt-2 pt-2 border-t border-slate-200/60 flex items-center justify-between gap-1.5 text-[11px]" x-show="isChecked">
                                                <span class="text-slate-500 font-semibold text-[10px] shrink-0">Tujuan:</span>
                                                <select name="siswa_target_kelas[{{ $s->id }}]"
                                                        class="student-target-select student-target-select-{{ $kelas->id }} w-full text-xs font-semibold rounded-lg border border-slate-200 bg-white py-1 px-2 text-slate-700 focus:outline-none focus:ring-1 focus:ring-amber-500 transition">
                                                    <option value="">Ikuti Pilihan Kelas di Atas</option>
                                                    @foreach($pilihanKelas11 as $pilihan)
                                                        <option value="{{ $pilihan }}">{{ $pilihan }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Tombol Aksi di Bawah --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs text-slate-500 text-center sm:text-left">
                    <p class="font-medium text-slate-700">Pastikan pengecekan siswa tinggal kelas sudah selesai sebelum memproses.</p>
                    <p>Setelah kenaikan kelas, Anda dapat mengunggah siswa baru kelas 10 melalui menu Import Excel.</p>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <a href="{{ route('data-siswa.index') }}"
                       class="flex-1 sm:flex-none text-center px-5 py-2.5 text-xs sm:text-sm font-semibold rounded-xl text-slate-600 hover:bg-slate-100 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white text-xs sm:text-sm font-bold px-6 py-2.5 rounded-xl shadow-md shadow-navy/20 hover:shadow-lg transition">
                        <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        Proses Kenaikan Seluruh Kelas
                    </button>
                </div>
            </div>
        </form>

        <script>
            function handleTargetKelasChange(kelasId, val) {
                const customInput = document.getElementById('target_kelas_custom_' + kelasId);
                if (customInput) {
                    if (val === '__custom__') {
                        customInput.classList.remove('hidden');
                        customInput.focus();
                    } else {
                        customInput.classList.add('hidden');
                    }
                }

                // Update label opsi pertama di dropdown per siswa
                const studentSelects = document.querySelectorAll('.student-target-select-' + kelasId);
                studentSelects.forEach(select => {
                    const firstOpt = select.options[0];
                    if (firstOpt) {
                        if (val && val !== '__custom__') {
                            firstOpt.text = 'Ikuti Kelas (' + val + ')';
                        } else {
                            firstOpt.text = 'Ikuti Pilihan Kelas di Atas';
                        }
                    }
                });

                syncTargetKelasOptions();
            }

            function syncTargetKelasOptions() {
                const selects = Array.from(document.querySelectorAll('select[id^="target_kelas_"]'));
                const selectedValues = selects.map(s => s.value).filter(v => v !== '');

                selects.forEach(select => {
                    const currentVal = select.value;
                    Array.from(select.options).forEach(opt => {
                        if (!opt.value) return;
                        const usedElsewhere = selectedValues.includes(opt.value) && opt.value !== currentVal;
                        opt.disabled = usedElsewhere;
                    });
                });
            }

            function prepareDataBeforeSubmit() {
                // 1. Kumpulkan semua ID siswa yang dicentang (siswa_naik) ke dalam JSON
                const checkedIds = [];
                document.querySelectorAll('input.siswa-checkbox:checked').forEach(cb => {
                    checkedIds.push(parseInt(cb.value));
                });
                const naikJsonInput = document.getElementById('siswa_naik_json_input');
                if (naikJsonInput) {
                    naikJsonInput.value = JSON.stringify(checkedIds);
                }

                // 2. Kumpulkan target kelas custom per siswa jika ada (siswa_target_kelas) ke dalam JSON
                const studentTargetMap = {};
                document.querySelectorAll('select.student-target-select').forEach(sel => {
                    if (sel.value) {
                        const match = sel.name.match(/\[(\d+)\]/);
                        if (match) {
                            studentTargetMap[match[1]] = sel.value;
                        }
                    }
                });
                const targetJsonInput = document.getElementById('siswa_target_kelas_json_input');
                if (targetJsonInput) {
                    targetJsonInput.value = JSON.stringify(studentTargetMap);
                }

                // 3. Matikan / hapus atribut name dari ratusan input checkbox dan select individu
                // Ini SANGAT PENTING untuk mencegah terpotongnya data akibat batasan max_input_vars (1000) pada PHP server!
                document.querySelectorAll('input.siswa-checkbox, select.student-target-select').forEach(el => {
                    el.removeAttribute('name');
                });
            }

            function submitKenaikanKelas10(kelasId, namaKelas) {
                const tahunInput = document.querySelector('input[name="tahun_akademik_baru"]');
                if (tahunInput && !tahunInput.value.trim()) {
                    showAppAlert('Harap isi Tahun Akademik Baru terlebih dahulu di bagian atas formulir.');
                    tahunInput.focus();
                    return;
                }

                const select = document.getElementById('target_kelas_' + kelasId);
                let targetName = select ? select.value : '';
                if (targetName === '__custom__') {
                    const customInput = document.getElementById('target_kelas_custom_' + kelasId);
                    targetName = customInput ? customInput.value.trim() : '';
                }

                if (!targetName) {
                    showAppAlert('Silakan pilih "Naik ke kelas" untuk ' + namaKelas + ' terlebih dahulu (misal: XI RPL, XI PG, dll).');
                    if (select) select.focus();
                    return;
                }

                const container = document.getElementById('class-group-' + kelasId);
                const checkedBoxes = container ? container.querySelectorAll('input.siswa-checkbox:checked') : [];
                if (checkedBoxes.length === 0) {
                    showAppAlert('Tidak ada siswa yang dicentang di ' + namaKelas + '. Centang minimal 1 siswa yang akan dinaikkan ke ' + targetName + '.');
                    return;
                }

                showAppConfirm(
                    'Naikkan ' + checkedBoxes.length + ' siswa terpilih dari ' + namaKelas + ' ke ' + targetName + '?',
                    function () {
                        const actionInput = document.getElementById('action_kelas_id_input');
                        if (actionInput) {
                            actionInput.value = kelasId;
                        }
                        prepareDataBeforeSubmit();
                        document.getElementById('form-naik-kelas').submit();
                    },
                    'Konfirmasi Kenaikan Kelas',
                    false,
                    'Ya, Naikkan'
                );
            }

            function validateFullSubmit() {
                const tahunInput = document.querySelector('input[name="tahun_akademik_baru"]');
                if (tahunInput && !tahunInput.value.trim()) {
                    showAppAlert('Harap isi Tahun Akademik Baru terlebih dahulu sebelum memproses.');
                    tahunInput.focus();
                    return false;
                }

                // VALIDASI KELAS 10: Periksa apakah semua kelas 10 sudah ditentukan kelas tujuannya
                const kelas10Selects = document.querySelectorAll('select[id^="target_kelas_"]');
                let missingKelas10 = [];

                kelas10Selects.forEach(select => {
                    const kelasId = select.id.replace('target_kelas_', '');
                    let targetVal = select.value;
                    if (targetVal === '__custom__') {
                        const customInput = document.getElementById('target_kelas_custom_' + kelasId);
                        targetVal = customInput ? customInput.value.trim() : '';
                    }

                    if (!targetVal) {
                        const accEl = document.getElementById('accordion-kelas-' + kelasId);
                        const namaEl = accEl ? accEl.querySelector('.nama-kelas-text') : null;
                        const namaKelas = namaEl ? namaEl.textContent.trim() : ('Kelas ID ' + kelasId);
                        missingKelas10.push({ id: kelasId, name: namaKelas, element: select });
                    }
                });

                if (missingKelas10.length > 0) {
                    showNaikKelasWarningModal(missingKelas10);
                    return false;
                }

                const actionInput = document.getElementById('action_kelas_id_input');
                if (actionInput) {
                    actionInput.value = '';
                }

                showAppConfirm(
                    'Apakah Anda yakin ingin memproses kenaikan kelas untuk seluruh kelas sekarang? Pastikan Tahun Akademik Baru dan siswa yang tinggal kelas sudah benar.',
                    function () {
                        prepareDataBeforeSubmit();
                        document.getElementById('form-naik-kelas').submit();
                    },
                    'Konfirmasi Kenaikan Kelas',
                    false,
                    'Ya, Proses'
                );
                return false;
            }

            function checkAllClass(containerId, isChecked) {
                const container = document.getElementById(containerId);
                if (container) {
                    const checkboxes = container.querySelectorAll('input[type="checkbox"]');
                    checkboxes.forEach(cb => {
                        cb.checked = isChecked;
                        cb.dispatchEvent(new Event('change'));
                    });
                }
            }

            function filterAllClasses(query) {
                const q = query.trim().toLowerCase();
                const clearBtn = document.getElementById('clear-global-search');
                if (clearBtn) {
                    if (q) {
                        clearBtn.classList.remove('hidden');
                    } else {
                        clearBtn.classList.add('hidden');
                    }
                }

                const accordions = document.querySelectorAll('.class-accordion-item');
                accordions.forEach(acc => {
                    const studentCards = acc.querySelectorAll('.student-item-card');
                    let matchCount = 0;

                    studentCards.forEach(card => {
                        const text = card.getAttribute('data-search') || '';
                        if (!q || text.includes(q)) {
                            card.style.display = '';
                            matchCount++;
                        } else {
                            card.style.display = 'none';
                        }
                    });

                    if (q) {
                        if (matchCount > 0) {
                            acc.style.display = '';
                            if (acc.__x && acc.__x.$data) {
                                acc.__x.$data.open = true;
                            }
                        } else {
                            acc.style.display = 'none';
                        }
                    } else {
                        acc.style.display = '';
                    }
                });
            }

            function clearGlobalSearch() {
                const input = document.getElementById('global-student-search');
                if (input) {
                    input.value = '';
                    filterAllClasses('');
                }
            }

            let pendingMissingKelas = [];

            function showNaikKelasWarningModal(missingList) {
                pendingMissingKelas = missingList;
                const listEl = document.getElementById('naik-kelas-warning-list');
                listEl.innerHTML = missingList.map(k =>
                    `<li class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-amber-50/80 border border-amber-100 text-xs font-semibold text-slate-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                        <span>${k.name}</span>
                    </li>`
                ).join('');
                const modal = document.getElementById('naik-kelas-warning-modal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeNaikKelasWarningModal() {
                const modal = document.getElementById('naik-kelas-warning-modal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');

                if (pendingMissingKelas.length > 0) {
                    const first = pendingMissingKelas[0];
                    const firstAcc = document.getElementById('accordion-kelas-' + first.id);
                    if (firstAcc && firstAcc.__x && firstAcc.__x.$data) {
                        firstAcc.__x.$data.open = true;
                    }
                    first.element.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    first.element.focus();
                }
            }
        </script>

        {{-- Modal Peringatan Kelas Tujuan Belum Dipilih --}}
        <div id="naik-kelas-warning-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 max-w-md w-full overflow-hidden">
                <div class="p-5 sm:p-6">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-base font-bold text-slate-800">Kenaikan Kelas Belum Dapat Diproses</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Kelas tujuan untuk tingkat 10 berikut belum dipilih. Silakan pilih <span class="font-semibold text-slate-700">Naik ke kelas</span> terlebih dahulu:
                            </p>
                        </div>
                    </div>

                    <ul id="naik-kelas-warning-list" class="mt-4 max-h-48 overflow-y-auto space-y-1.5 pr-1"></ul>
                </div>

                <div class="px-5 sm:px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end">
                    <button type="button" onclick="closeNaikKelasWarningModal()"
                            class="px-4 py-2 rounded-xl bg-navy hover:bg-navy-deep text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                        Mengerti
                    </button>
                </div>
            </div>
        </div>
    @endif
</x-app-custom-layout>