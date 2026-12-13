<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        return view('profil.index');
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        // Hanya Administrator yang dapat mengubah data identitas profil dan email
        if (!$user->isAdmin()) {
            abort(403, 'Perubahan data profil akun hanya dapat dilakukan oleh Administrator.');
        }

        $request->validate([
            'email' => 'required|email|max:100|unique:users,email,' . $user->id,
        ], [
            'email.unique' => 'Alamat email ini sudah digunakan oleh akun lain.',
        ]);

        $newEmail = strtolower(trim($request->email));

        $user->update([
            'email' => $newEmail,
        ]);

        // Jika user adalah admin, sinkronkan juga nilai ADMIN_RESET_EMAIL di file .env jika ada
        if ($user->role === 'admin' && file_exists(base_path('.env'))) {
            try {
                $envPath = base_path('.env');
                $envContent = file_get_contents($envPath);
                if (preg_match('/^ADMIN_RESET_EMAIL=.*/m', $envContent)) {
                    $envContent = preg_replace('/^ADMIN_RESET_EMAIL=.*/m', 'ADMIN_RESET_EMAIL=' . $newEmail, $envContent);
                    file_put_contents($envPath, $envContent);
                }
            } catch (\Exception $e) {
                // Abaikan jika .env tidak dapat ditulis
            }
        }

        return back()->with('status', 'Email akun berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|string|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama yang Anda masukkan salah.']);
        }

        $user->update(['password' => Hash::make($request->password_baru)]);

        return back()->with('status', 'Password berhasil diperbarui.');
    }
}
