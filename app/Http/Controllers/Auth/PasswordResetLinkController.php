<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class PasswordResetLinkController extends Controller
{
    public function create()
    {
        return response()
            ->view('auth.forgot-password')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['username' => 'required|string']);

        // Batasi pengiriman ulang link reset dengan jeda waktu (cooldown 60 detik)
        $lastSent = session('password_reset_last_sent');
        $cooldown = 60;
        if ($lastSent && (time() - $lastSent) < $cooldown) {
            $remaining = $cooldown - (time() - $lastSent);
            return back()
                ->withErrors(['username' => 'Mohon tunggu ' . $remaining . ' detik sebelum meminta kirim ulang link reset.'])
                ->withInput();
        }

        $user = User::where('username', $request->username)->first();

        // Username tidak terdaftar
        if (!$user) {
            return back()->withErrors(['username' => 'Username tidak terdaftar dalam sistem.'])->withInput();
        }

        // Bukan admin -> arahkan hubungi Admin, TIDAK kirim email
        if ($user->role !== 'admin') {
            return back()->with('info', 'Reset password untuk akun ini dilakukan oleh Admin. Silakan hubungi Admin sekolah.')->withInput();
        }

        // Gunakan email yang tersimpan di akun Admin, atau fallback ke config .env
        $resetEmail = $user->email ?: config('mail.admin_reset_email');

        if (!$resetEmail) {
            return back()->withErrors(['username' => 'Email untuk akun Admin belum dikonfigurasi. Silakan hubungi pengelola sistem.'])->withInput();
        }

        // Jika user belum memiliki email di database, isi dengan reset email
        if (empty($user->email)) {
            $user->email = $resetEmail;
            $user->save();
        }

        try {
            $status = Password::sendResetLink(['email' => $resetEmail]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('SMTP Error: ' . $e->getMessage());
            return back()->withErrors([
                'username' => 'Gagal terhubung ke server email Gmail (koneksi SMTP diblokir atau dibatasi oleh penyedia internet/Wi-Fi). Silakan periksa jaringan internet Anda.'
            ])->withInput();
        }

        if ($status === Password::RESET_LINK_SENT) {
            session(['password_reset_last_sent' => time()]);
            return redirect()->route('password.request')->with('status', 'Link reset password telah dikirim ke email Anda (' . $resetEmail . ').')->withInput();
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors([
                'username' => 'Permintaan reset password terlalu cepat. Mohon tunggu 60 detik sebelum mengirim ulang.',
            ])->withInput();
        }

        return back()->withErrors(['username' => 'Gagal mengirim email reset. Coba lagi nanti.'])->withInput();
    }
}