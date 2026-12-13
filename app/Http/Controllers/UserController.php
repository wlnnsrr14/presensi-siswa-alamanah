<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', '!=', 'admin');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('username', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->orderBy('nama')->paginate(10)->withQueryString();

        return view('kelola-user.index', compact('users'));
    }

    public function create()
    {
        $kepalaSekolahExists = User::where('role', 'kepala_sekolah')->exists();
        return view('kelola-user.create', compact('kepalaSekolahExists'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'role' => [
                'required',
                'in:guru_bk,kepala_sekolah,wali_kelas',
                function ($attribute, $value, $fail) {
                    if ($value === 'kepala_sekolah' && User::where('role', 'kepala_sekolah')->exists()) {
                        $fail('User dengan peran Kepala Sekolah sudah ada. Hanya boleh ada 1 Kepala Sekolah.');
                    }
                },
            ],
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('kelola-user.index')
            ->with('status', 'User berhasil ditambahkan.');
    }

    public function edit(User $kelolaUser)
    {
        abort_if($kelolaUser->role === 'admin', 403);
        $kepalaSekolahExists = User::where('role', 'kepala_sekolah')->where('id', '!=', $kelolaUser->id)->exists();
        return view('kelola-user.edit', ['user' => $kelolaUser, 'kepalaSekolahExists' => $kepalaSekolahExists]);
    }

    public function update(Request $request, User $kelolaUser)
    {
        abort_if($kelolaUser->role === 'admin', 403);

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($kelolaUser->id)],
            'role' => [
                'required',
                'in:guru_bk,kepala_sekolah,wali_kelas',
                function ($attribute, $value, $fail) use ($kelolaUser) {
                    if ($value === 'kepala_sekolah' && User::where('role', 'kepala_sekolah')->where('id', '!=', $kelolaUser->id)->exists()) {
                        $fail('User dengan peran Kepala Sekolah sudah ada. Hanya boleh ada 1 Kepala Sekolah.');
                    }
                },
            ],
        ]);

        $kelolaUser->update($validated);

        return redirect()->route('kelola-user.index')
            ->with('status', 'User berhasil diperbarui.');
    }

    public function destroy(User $kelolaUser)
    {
        abort_if($kelolaUser->role === 'admin', 403);
        $kelolaUser->delete();

        return redirect()->route('kelola-user.index')
            ->with('status', 'User berhasil dihapus.');
    }

    // Reset password oleh Admin (bukan lewat resource route standar)
    public function resetPassword(Request $request, User $kelolaUser)
    {
        abort_if($kelolaUser->role === 'admin', 403);

        $validated = $request->validate([
            'password' => 'required|string|min:6',
        ]);

        $kelolaUser->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('kelola-user.index')
            ->with('status', 'Password ' . $kelolaUser->nama . ' berhasil direset.');
    }
}