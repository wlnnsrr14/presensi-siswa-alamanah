<x-app-custom-layout title="Edit Siswa">
    <x-page-header
        title="Edit Data Siswa"
        subtitle="Perbarui data profil, NISN, atau kelas untuk siswa {{ $siswa->nama }}."
        badge="Mode Pembaruan"
        badgeColor="amber"
        :backUrl="route('data-siswa.index')"
        backLabel="Kembali ke Data Siswa"
        :breadcrumb="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Data Siswa', 'url' => route('data-siswa.index')],
            ['label' => 'Edit Siswa']
        ]"
    >
        <x-slot:icon>
            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
        </x-slot:icon>
    </x-page-header>

    <form method="POST" action="{{ route('data-siswa.update', $siswa) }}" class="bg-white rounded-2xl shadow-xs border border-slate-200/80 p-6 sm:p-8 max-w-xl">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">NIS <span class="text-rose-500">*</span></label>
                <input type="text" name="id_siswa" value="{{ old('id_siswa', $siswa->id_siswa) }}" required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                @error('id_siswa') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $siswa->nama) }}" required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                @error('nama') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Kelas <span class="text-rose-500">*</span></label>
                <select name="kelas_id" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                    <option value="" disabled>Pilih kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id', $siswa->kelas_id) == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
                @error('kelas_id') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Jenis Kelamin <span class="text-rose-500">*</span></label>
                <select name="jenis_kelamin" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                    <option value="" disabled>Pilih jenis kelamin</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Tahun Akademik <span class="text-rose-500">*</span></label>
                <input type="text" name="tahun_akademik" value="{{ old('tahun_akademik', $siswa->tahun_akademik) }}" required placeholder="Contoh: 2024/2025"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                <p class="text-[11px] text-slate-400 mt-1">Ketik tahun akademik siswa, contoh: <code class="text-navy font-semibold">2024/2025</code></p>
                @error('tahun_akademik') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Semester <span class="text-rose-500">*</span></label>
                <select name="semester" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                    <option value="Ganjil" {{ old('semester', $siswa->semester ?? 'Ganjil') == 'Ganjil' ? 'selected' : '' }}>Semester Ganjil</option>
                    <option value="Genap" {{ old('semester', $siswa->semester ?? 'Ganjil') == 'Genap' ? 'selected' : '' }}>Semester Genap</option>
                </select>
                @error('semester') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Status Siswa <span class="text-rose-500">*</span></label>
                <select name="status" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                    <option value="aktif" {{ old('status', $siswa->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="lulus" {{ old('status', $siswa->status) == 'lulus' ? 'selected' : '' }}>Lulus</option>
                </select>
                <p class="text-[11px] text-slate-400 mt-1">Siswa dengan status <span class="font-semibold text-slate-600">Lulus</span> tidak akan muncul di form input presensi harian.</p>
                @error('status') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-3 mt-8 pt-6 border-t border-slate-100">
            <button type="submit" class="bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white font-semibold text-sm px-6 py-2.5 rounded-xl shadow-sm transition">Simpan Perubahan</button>
            <a href="{{ route('data-siswa.index') }}" class="text-slate-500 hover:text-slate-700 font-semibold text-sm px-4 py-2.5 transition">Batal</a>
        </div>
    </form>
</x-app-custom-layout>
