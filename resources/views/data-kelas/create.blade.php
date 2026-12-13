<x-app-custom-layout title="Tambah Kelas">
    <x-page-header
        title="Tambah Kelas Baru"
        subtitle="Daftarkan rombongan belajar baru dan program keahlian ke dalam sistem."
        badge="Formulir Kelas"
        badgeColor="emerald"
        :backUrl="route('data-kelas.index')"
        backLabel="Kembali ke Data Kelas"
        :breadcrumb="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Data Kelas', 'url' => route('data-kelas.index')],
            ['label' => 'Tambah Kelas']
        ]"
    >
        <x-slot:icon>
            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </x-slot:icon>
    </x-page-header>

    <form method="POST" action="{{ route('data-kelas.store') }}" class="bg-white rounded-2xl shadow-xs border border-slate-200/80 p-6 sm:p-8 max-w-xl">
        @csrf
        <div class="space-y-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Kelas <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_kelas" value="{{ old('nama_kelas') }}" required placeholder="Contoh: XI TKJ 1"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                @error('nama_kelas') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Jurusan / Program Keahlian <span class="text-rose-500">*</span></label>
                <input type="text" name="jurusan" value="{{ old('jurusan') }}" required placeholder="Contoh: Teknik Komputer dan Jaringan"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                @error('jurusan') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-3 mt-8 pt-6 border-t border-slate-100">
            <button type="submit" class="bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white font-semibold text-sm px-6 py-2.5 rounded-xl shadow-sm transition">Simpan Kelas</button>
            <a href="{{ route('data-kelas.index') }}" class="text-slate-500 hover:text-slate-700 font-semibold text-sm px-4 py-2.5 transition">Batal</a>
        </div>
    </form>
</x-app-custom-layout>