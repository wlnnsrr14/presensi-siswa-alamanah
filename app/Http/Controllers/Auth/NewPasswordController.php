<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $token = $request->route('token');
        $email = $request->email;

        // Validasi: Wajib menyertakan token dan email dari link resmi email
        if (!$token || !$email) {
            return redirect()->route('password.request')->withErrors([
                'username' => 'Akses ditolak. Halaman reset password hanya dapat diakses melalui link resmi yang dikirimkan ke email.',
            ]);
        }

        $user = User::where('email', $email)->first();

        // Validasi: Token harus terdaftar dan masih berlaku di sistem (maksimal 60 detik)
        if (!$user || !Password::broker()->tokenExists($user, $token)) {
            return redirect()->route('password.request')->withErrors([
                'username' => 'Tautan reset password tidak valid atau sudah kedaluwarsa (lebih dari 60 detik). Silakan ajukan reset password baru.',
            ]);
        }

        return view('auth.reset-password', [
            'request' => $request,
            'defaultEmail' => $email,
        ]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        // Reset password user menggunakan token broker resmi
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Password berhasil diperbarui. Silakan login menggunakan password baru.');
        }

        return redirect()->route('password.request')->withErrors([
            'username' => 'Tautan reset password tidak valid atau sudah kedaluwarsa (lebih dari 60 detik). Silakan ajukan reset password baru.',
        ]);
    }
}
