<x-app-custom-layout title="Edit User">
    <x-page-header
        title="Edit Data User"
        subtitle="Perbarui data profil, nama lengkap, atau hak akses akun pengguna {{ $user->nama }}."
        badge="Mode Pembaruan"
        badgeColor="amber"
        :backUrl="route('kelola-user.index')"
        backLabel="Kembali ke Kelola User"
        :breadcrumb="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Kelola User', 'url' => route('kelola-user.index')],
            ['label' => 'Edit User']
        ]"
    >
        <x-slot:icon>
            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
        </x-slot:icon>
    </x-page-header>

    <form method="POST" action="{{ route('kelola-user.update', $user) }}" class="bg-white rounded-2xl shadow-xs border border-slate-200/80 p-6 sm:p-8 max-w-xl">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                @error('nama') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Username <span class="text-rose-500">*</span></label>
                <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                @error('username') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Role <span class="text-rose-500">*</span></label>
                <select name="role" required class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                    <option value="guru_bk" {{ old('role', $user->role) == 'guru_bk' ? 'selected' : '' }}>Guru BK</option>
                    <option value="wali_kelas" {{ old('role', $user->role) == 'wali_kelas' ? 'selected' : '' }}>Wali Kelas</option>
                    @if(empty($kepalaSekolahExists) || $user->role === 'kepala_sekolah')
                        <option value="kepala_sekolah" {{ old('role', $user->role) == 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                    @else
                        <option value="kepala_sekolah" disabled class="text-slate-400 bg-slate-100">Kepala Sekolah (Sudah Ada)</option>
                    @endif
                </select>
                @if(!empty($kepalaSekolahExists) && $user->role !== 'kepala_sekolah')
                    <p class="text-[11px] text-amber-600 mt-1.5 flex items-center gap-1 font-medium">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        Role Kepala Sekolah sudah terisi oleh user lain. Hanya boleh ada 1 Kepala Sekolah.
                    </p>
                @endif
                @error('role') <p class="text-rose-500 text-xs font-medium mt-1.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-3 mt-8 pt-6 border-t border-slate-100">
            <button type="submit" class="bg-gradient-to-r from-navy to-navy-deep hover:from-navy-deep hover:to-navy text-white font-semibold text-sm px-6 py-2.5 rounded-xl shadow-sm transition">Simpan Perubahan</button>
            <a href="{{ route('kelola-user.index') }}" class="text-slate-500 hover:text-slate-700 font-semibold text-sm px-4 py-2.5 transition">Batal</a>
        </div>
    </form>
</x-app-custom-layout>