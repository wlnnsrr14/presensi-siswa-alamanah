<x-app-custom-layout title="Data Siswa">
    <div x-data="{ showModalGantiSemester: false }">
        <x-page-header
            title="Data Siswa"
            subtitle="Kelola direktori siswa, alokasi kelas, tahun akademik, dan siklus kenaikan kelas secara terpusat."
            :breadcrumb="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => 'Data Siswa']
            ]"
        >
            <x-slot:icon>
                <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v7" />
                </svg>
            </x-slot:icon>

            <x-slot:actions>
                {{-- Dropdown Siklus Akademik --}}
                <div x-data="{ openAkademik: false }" class="relative" @click.away="openAkademik = false">
                    <button type="button" @click="openAkademik = !openAkademik"
                            class="inline-flex items-center gap-2 bg-white border border-slate-200/90 text-slate-700 hover:text-navy hover:bg-slate-50 hover:border-navy/30 text-xs sm:text-sm font-bold px-3.5 py-2.5 rounded-xl shadow-xs hover:shadow-sm transition-all duration-200">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        <span>Siklus Akademik</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 transform transition-transform duration-200" :class="{'rotate-180': openAkademik}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="openAkademik" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                         class="absolute right-0 mt-2 w-72 rounded-2xl bg-white shadow-xl border border-slate-200/90 p-2 z-50">
                        <div class="px-3 py-2 border-b border-slate-100 mb-1">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pilihan Siklus Siswa</p>
                        </div>
                        <div class="space-y-1">
                            {{-- Ganti Semester --}}
                            <button type="button" @click="showModalGantiSemester = true; openAkademik = false"
                                    class="w-full flex items-start gap-3 p-2.5 rounded-xl hover:bg-emerald-50/70 transition text-left group">
                                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 group-hover:scale-105 transition-transform">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-slate-800 group-hover:text-emerald-800">Ganti Semester</span>
                                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700">Tengah Thn</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5 leading-tight">Ganti Ganjil / Genap tanpa naik kelas.</p>
                                </div>
                            </button>

                            {{-- Naik Kelas & Kelulusan --}}
                            <a href="{{ route('data-siswa.naik-kelas') }}"
                               class="w-full flex items-start gap-3 p-2.5 rounded-xl hover:bg-amber-50/70 transition text-left group">
                                <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 group-hover:scale-105 transition-transform">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-slate-800 group-hover:text-amber-800">Naik Kelas & Lulus</span>
                                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-amber-100 text-amber-700">Akhir Thn</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5 leading-tight">Kenaikan jenjang & kelulusan siswa.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Tombol Import --}}
                <a href="{{ route('data-siswa.import-form') }}"
                   class="inline-flex items-center gap-2 bg-white border border-slate-200/90 text-slate-700 hover:text-navy hover:bg-slate-50 hover:border-navy/30 text-xs sm:text-sm font-bold px-3.5 py-2.5 rounded-xl shadow-xs hover:shadow-sm transition-all duration-200">
                    <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    <span>Import Excel</span>
                </a>

                {{-- Tombol Tambah Siswa --}}
                <a href="{{ route('data-siswa.create') }}"
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl shadow-md shadow-navy/20 hover:shadow-lg transition-all duration-200">
                    <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Siswa</span>
                </a>
            </x-slot:actions>
        </x-page-header>

    @if(session('status'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-sm rounded-xl px-4 py-3 mb-6 shadow-2xs">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-medium">{{ session('status') }}</span>
        </div>
    @endif

    {{-- Filter & Status Tabs --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs mb-6 p-4 space-y-4">
        {{-- Status Filter Tabs (Hanya Aktif & Lulus) --}}
        <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider mr-2">Status:</span>

            {{-- Tab Aktif: HIJAU saat terpilih --}}
            <a href="{{ request()->fullUrlWithQuery(['status' => 'aktif', 'tahun_akademik' => $tahunAkademik, 'page' => 1]) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ ($status ?? 'aktif') === 'aktif' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
               @if(($status ?? 'aktif') === 'aktif') style="background-color: #059669; color: #ffffff;" @endif>
                <span>Aktif</span>
                <span class="text-[10px] px-1.5 py-0.2 rounded-full {{ ($status ?? 'aktif') === 'aktif' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $countAktif }}</span>
            </a>

            {{-- Tab Lulus: ABU-ABU GELAP saat terpilih --}}
            <a href="{{ request()->fullUrlWithQuery(['status' => 'lulus', 'tahun_akademik' => $tahunAkademik, 'page' => 1]) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ ($status ?? '') === 'lulus' ? 'bg-slate-700 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
               @if(($status ?? '') === 'lulus') style="background-color: #334155; color: #ffffff;" @endif>
                <span>Lulus</span>
                <span class="text-[10px] px-1.5 py-0.2 rounded-full {{ ($status ?? '') === 'lulus' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $countLulus }}</span>
            </a>
        </div>

        {{-- Form Pencarian & Filter --}}
        <form method="GET" class="flex flex-wrap items-center gap-3" onsubmit="return validateDataSiswaFilter(this)">
            <input type="hidden" name="status" value="{{ $status ?? 'aktif' }}">

            {{-- Cari Nama / NIS --}}
            <div class="relative flex-1 min-w-[200px] max-w-sm">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIS..."
                       class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-slate-200 bg-slate-50/50 text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all">
            </div>

            {{-- Filter Kelas --}}
            <select name="kelas_id"
                    class="rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $k)
                    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>

            {{-- Filter Tahun Akademik (Ketik Teks, Wajib Diisi) --}}
            <div class="relative">
                <input type="text" name="tahun_akademik" id="filter_tahun_akademik"
                       value="{{ request('tahun_akademik', $tahunAkademik) }}"
                       list="listTahunAkademik"
                       required
                       placeholder="Tahun Akademik (Wajib)..."
                       class="rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all w-48">
                <datalist id="listTahunAkademik">
                    @foreach($tahunList as $thn)
                        <option value="{{ $thn }}"></option>
                    @endforeach
                </datalist>
            </div>

            {{-- Filter Semester (Hanya Ganjil dan Genap) --}}
            <select name="semester"
                    class="rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all">
                <option value="Ganjil" {{ request('semester', $semester ?? 'Ganjil') === 'Ganjil' ? 'selected' : '' }}>Semester Ganjil</option>
                <option value="Genap" {{ request('semester', $semester ?? 'Ganjil') === 'Genap' ? 'selected' : '' }}>Semester Genap</option>
            </select>

            <button type="submit"
                    class="bg-navy hover:bg-navy-deep text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-xs transition">
                Terapkan
            </button>

            @if(request('search') || request('kelas_id') || (request('tahun_akademik') && request('tahun_akademik') !== $tahunDefault) || (request('semester') && request('semester') !== 'Ganjil') || (request('status') && request('status') !== 'aktif'))
                <a href="{{ route('data-siswa.index') }}"
                   class="text-xs text-slate-500 hover:text-slate-700 font-semibold px-2 py-2">
                    Reset Filter
                </a>
            @endif
        </form>
    </div>

    {{-- Tabel Siswa --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto scrollbar-thin">
            <table class="w-full text-left border-collapse min-w-[980px]">
                <thead class="bg-slate-50/80 text-slate-500 font-semibold uppercase text-[11px] tracking-wider border-b border-slate-200/80 whitespace-nowrap">
                    <tr>
                        <th class="py-3.5 px-4 text-left w-24">NIS</th>
                        <th class="py-3.5 px-4 text-left min-w-[200px]">Nama Siswa</th>
                        <th class="py-3.5 px-4 text-left w-28">Kelas</th>
                        <th class="py-3.5 px-4 text-left w-32">Jenis Kelamin</th>
                        <th class="py-3.5 px-4 text-center w-36">Tahun Akademik</th>
                        <th class="py-3.5 px-4 text-center w-28">Semester</th>
                        <th class="py-3.5 px-4 text-center w-32">Status</th>
                        <th class="py-3.5 px-4 text-right w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($siswa as $s)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3 px-4 font-mono text-xs font-semibold text-slate-600 whitespace-nowrap">
                                {{ $s->id_siswa }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="text-xs sm:text-[13px] font-semibold text-slate-800 tracking-tight" title="{{ $s->nama }}">{{ $s->nama }}</span>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200/70 whitespace-nowrap">
                                    {{ $s->kelas->nama_kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($s->jenis_kelamin === 'Laki-laki')
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200/60 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span>
                                        Laki-laki
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-0.5 rounded-full bg-violet-50 text-violet-700 border border-violet-200/60 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-violet-500 shrink-0"></span>
                                        Perempuan
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center font-mono text-xs font-medium text-slate-600 whitespace-nowrap">
                                {{ $s->tahun_akademik ?? '-' }}
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                @if(($s->semester ?? '') === 'Genap')
                                    <span class="inline-flex items-center text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200/60 whitespace-nowrap">
                                        Genap
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200/60 whitespace-nowrap">
                                        Ganjil
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                @if($s->status === 'lulus')
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200/80 shadow-2xs whitespace-nowrap">
                                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        Lulus
                                    </span>
                                @elseif($s->status === 'tinggal')
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 shadow-2xs whitespace-nowrap"
                                          title="Siswa aktif bersekolah (mengulang di kelas ini)">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                                        <span>Aktif <span class="text-amber-700 font-semibold">(Tinggal Kelas)</span></span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/80 shadow-2xs whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                        Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('data-siswa.edit', $s) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 transition-all border border-amber-200/60"
                                       title="Edit Siswa">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('data-siswa.destroy', $s) }}" method="POST"
                                          onsubmit="return confirmFormSubmit(event, 'Hapus siswa {{ $s->nama }}?')" class="inline-block">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 transition-all border border-rose-200/60"
                                                title="Hapus Siswa">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-10 h-10 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <p>Belum ada data siswa yang sesuai kriteria.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $siswa->links() }}</div>

    @if($siswa->total() > 0)
        <div class="mt-8 pt-6 border-t border-slate-200/80 flex justify-end">
            <form action="{{ route('data-siswa.destroy-all') }}" method="POST"
                  onsubmit="return confirmFormSubmit(event, 'Yakin ingin menghapus SELURUH data siswa? Tindakan ini tidak bisa dibatalkan.', 'Konfirmasi Hapus Semua', true, 'Ya, Hapus Semua')">
                @csrf @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-1.5 text-rose-600 hover:text-rose-700 text-xs font-semibold px-3 py-2 rounded-lg bg-rose-50 border border-rose-200/60 hover:bg-rose-100 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Hapus Seluruh Data Siswa
                </button>
            </form>
        </div>
    @endif

    {{-- Modal Ganti Semester (Tanpa Naik Kelas) --}}
    <div x-show="showModalGantiSemester"
         x-cloak
         x-effect="document.body.style.overflow = showModalGantiSemester ? 'hidden' : ''"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-3 sm:p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <div class="relative bg-white rounded-2xl sm:rounded-3xl max-w-lg w-full shadow-2xl border border-slate-200/90 overflow-hidden flex flex-col max-h-[92vh] my-auto"
             @click.away="showModalGantiSemester = false">

            {{-- Header (Fixed / Shrink-0) --}}
            <div class="flex items-center justify-between gap-3 px-5 sm:px-6 py-4 border-b border-slate-100 bg-slate-50/70 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800 truncate">Ganti Semester (Pertengahan Tahun)</h3>
                        <p class="text-[11px] sm:text-xs text-slate-500 truncate">Pindah semester tanpa kenaikan kelas / kelulusan</p>
                    </div>
                </div>
                <button type="button" @click="showModalGantiSemester = false"
                        class="text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 p-1.5 rounded-lg transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Scrollable Form Content --}}
            <form action="{{ route('data-siswa.ganti-semester') }}" method="POST"
                  onsubmit="return confirmFormSubmit(event, 'Apakah Anda yakin ingin mengganti semester aktif untuk seluruh siswa aktif sekarang?', 'Konfirmasi Ganti Semester', false, 'Ya, Ganti Semester')"
                  class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf

                <div class="p-5 sm:p-6 overflow-y-auto space-y-4 flex-1">
                   

                    {{-- Form Fields --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Tahun Akademik <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="tahun_akademik" value="{{ $tahunAkademik }}" required readonly
                               class="w-full rounded-xl border border-slate-200 bg-slate-100/90 px-4 py-2.5 text-sm font-bold text-slate-700 focus:outline-none cursor-not-allowed">
                        <p class="text-[11px] text-slate-400 mt-1">Tahun akademik tidak berubah saat pergantian semester pertengahan tahun.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Pilih Semester Baru <span class="text-rose-500">*</span>
                        </label>
                        <select name="semester_baru" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                            <option value="Genap" {{ ($semester ?? 'Ganjil') === 'Ganjil' ? 'selected' : '' }}>Semester Genap</option>
                            <option value="Ganjil" {{ ($semester ?? 'Ganjil') === 'Genap' ? 'selected' : '' }}>Semester Ganjil</option>
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1">
                            Pilih <strong>Semester Genap</strong> jika memasuki pertengahan tahun ajaran baru.
                        </p>
                    </div>
                </div>

                {{-- Footer: Always Pinned at Bottom, Never Cut Off --}}
                <div class="px-5 sm:px-6 py-3.5 border-t border-slate-200/80 bg-slate-50/90 flex items-center justify-end gap-3 shrink-0">
                    <button type="button" @click="showModalGantiSemester = false"
                            class="px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl text-slate-600 hover:text-slate-800 hover:bg-slate-200/60 transition">
                        Batal
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl shadow-md shadow-emerald-600/20 hover:shadow-lg transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Pergantian Semester
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>

    <script>
        function validateDataSiswaFilter(form) {
            const input = form.querySelector('input[name="tahun_akademik"]');
            if (!input || !input.value.trim()) {
                showAppAlert('Tahun Akademik wajib diisi.');
                if (input) input.focus();
                return false;
            }
            return true;
        }
    </script>
</x-app-custom-layout>