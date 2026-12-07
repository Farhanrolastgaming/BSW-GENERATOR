<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => [
                'required', 
                'email',
                'exists:users,email',
            ],
        ], [
            'email.required' => 'Silakan masukkan alamat email akun Anda.',
            'email.email' => 'Format email yang dimasukkan tidak valid.',
            'email.exists' => 'Akun tersebut tidak terdaftar!',
        ]);

        // Send reset link
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Link reset password telah dikirim ke email Anda! Silakan periksa kotak masuk atau spam.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Gagal mengirim link reset: ' . __($status)]);
    }
}
