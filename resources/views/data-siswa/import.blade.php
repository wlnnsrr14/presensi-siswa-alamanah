<x-app-custom-layout title="Import Data Siswa">
    <x-page-header
        title="Import Data Siswa"
        subtitle="Upload berkas format CSV atau Excel (.xlsx) untuk menambahkan data siswa secara kolektif."
        badge="Batch Import"
        badgeColor="sky"
        :backUrl="route('data-siswa.index')"
        backLabel="Kembali ke Data Siswa"
        :breadcrumb="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Data Siswa', 'url' => route('data-siswa.index')],
            ['label' => 'Import Siswa']
        ]"
    >
        <x-slot:icon>
            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
            </svg>
        </x-slot:icon>
    </x-page-header>

    <div class="flex items-start gap-3 bg-sky-50 border border-sky-200/80 text-sky-900 text-sm rounded-2xl p-4 mb-6 max-w-xl">
        <svg class="w-5 h-5 text-sky-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="text-xs leading-relaxed">
            <p class="font-bold text-sky-950 mb-0.5">Petunjuk Format File:</p>
            <p>Header kolom: <code class="bg-sky-100/80 px-1.5 py-0.5 rounded font-mono font-bold">nis, nama, kelas, jenis_kelamin, tahun_akademik, semester</code>.</p>
            <p class="mt-1 text-sky-800">Kolom <code>nis</code> juga dapat memakai header <code>id_siswa</code> atau <code>nipd</code>. Kolom <code>jenis_kelamin</code> mendukung nilai <code>L</code> / <code>P</code> maupun <code>Laki-laki</code> / <code>Perempuan</code>. Pastikan penulisan nama kelas sesuai dengan data di modul <strong>Data Kelas</strong> (contoh: <code>X PPLG 1</code>). Jika kolom <code>tahun_akademik</code> atau <code>semester</code> di file kosong, nilai default form di bawah yang akan dipakai.</p>
        </div>
    </div>

    @error('file')
        <div class="flex items-center gap-3 bg-rose-50 border border-rose-200/80 text-rose-800 text-sm rounded-xl px-4 py-3 mb-6 max-w-xl">
            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-medium">{{ $message }}</span>
        </div>
    @enderror

    <form method="POST" action="{{ route('data-siswa.import') }}" enctype="multipart/form-data"
          class="bg-white rounded-2xl shadow-xs border border-slate-200/80 p-6 sm:p-8 max-w-xl">
        @csrf
        <div class="space-y-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Tahun Akademik Default <span class="text-slate-400 font-normal">(opsional jika ada di file)</span></label>
                <input type="text" name="tahun_akademik" value="{{ old('tahun_akademik', $tahunAkademikDefault ?? '2024/2025') }}" placeholder="Contoh: 2024/2025"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                <p class="text-[11px] text-slate-400 mt-1">Digunakan untuk mengisi data siswa jika kolom tahun akademik di berkas Excel tidak diisi.</p>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Semester Default <span class="text-slate-400 font-normal">(opsional jika ada di file)</span></label>
                <select name="semester"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                    <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Semester Ganjil</option>
                    <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Semester Genap</option>
                </select>
                <p class="text-[11px] text-slate-400 mt-1">Digunakan untuk mengisi data siswa jika kolom semester di berkas Excel tidak diisi.</p>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Pilih File CSV / Excel <span class="text-rose-500">*</span></label>
                <input type="file" name="file" required accept=".csv,.xlsx,.xls"
                       class="w-full text-sm text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-navy/10 file:text-navy hover:file:bg-navy/20 cursor-pointer border border-slate-200 rounded-xl bg-slate-50/50 p-2">
            </div>
        </div>

        <div class="flex items-center gap-3 mt-8 pt-6 border-t border-slate-100">
            <button type="submit" class="bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white font-semibold text-sm px-6 py-2.5 rounded-xl shadow-sm transition">Proses Import Data</button>
            <a href="{{ route('data-siswa.index') }}" class="text-slate-500 hover:text-slate-700 font-semibold text-sm px-4 py-2.5 transition">Batal</a>
        </div>
    </form>
</x-app-custom-layout>
