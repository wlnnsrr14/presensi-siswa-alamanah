<x-app-custom-layout title="Edit Kelas">
    <x-page-header
        title="Edit Data Kelas"
        subtitle="Perbarui identitas rombongan belajar dan kejuruan untuk kelas {{ $kelas->nama_kelas }}."
        badge="Mode Pembaruan"
        badgeColor="amber"
        :backUrl="route('data-kelas.index')"
        backLabel="Kembali ke Data Kelas"
        :breadcrumb="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Data Kelas', 'url' => route('data-kelas.index')],
            ['label' => 'Edit Kelas']
        ]"
    >
        <x-slot:icon>
            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
        </x-slot:icon>
    </x-page-header>

    <form method="POST" action="{{ route('data-kelas.update', $kelas) }}" class="bg-white rounded-2xl shadow-xs border border-slate-200/80 p-6 sm:p-8 max-w-xl">
        @csrf
        @method('PUT')
        <div class="space-y-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Kelas <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                @error('nama_kelas') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Jurusan / Program Keahlian <span class="text-rose-500">*</span></label>
                <input type="text" name="jurusan" value="{{ old('jurusan', $kelas->jurusan) }}" required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                @error('jurusan') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-3 mt-8 pt-6 border-t border-slate-100">
            <button type="submit" class="bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white font-semibold text-sm px-6 py-2.5 rounded-xl shadow-sm transition">Simpan Perubahan</button>
            <a href="{{ route('data-kelas.index') }}" class="text-slate-500 hover:text-slate-700 font-semibold text-sm px-4 py-2.5 transition">Batal</a>
        </div>
    </form>
</x-app-custom-layout>