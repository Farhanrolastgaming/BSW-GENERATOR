<?php

namespace App\Http\Controllers;

use App\Models\ActivationCode;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivationController extends Controller
{
    /**
     * Tampilkan formulir input kode aktivasi internal.
     */
    public function showForm()
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasActiveActivation()) {
            return redirect()->route('dashboard')->with('info', 'Akun Anda sudah memiliki lisensi aktivasi internal yang aktif.');
        }

        // Cek apakah akun ini sebelumnya pernah memiliki kode tapi dicabut atau kedaluwarsa
        $isRevoked = ActivationCode::where('user_id', $user->id)
            ->where('is_active', false)
            ->exists();

        $revokedCode = $isRevoked 
            ? ActivationCode::where('user_id', $user->id)->where('is_active', false)->latest('revoked_at')->first()
            : null;

        $expiredCode = ActivationCode::where('user_id', $user->id)
            ->where('is_active', true)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->latest('expires_at')
            ->first();

        $isExpired = $expiredCode !== null;

        return view('auth.activate', compact('isRevoked', 'revokedCode', 'isExpired', 'expiredCode'));
    }

    /**
     * Proses klaim / verifikasi kode aktivasi internal.
     */
    public function activate(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ], [
            'code.required' => 'Silakan masukkan kode aktivasi yang diberikan oleh Super Admin.',
        ]);

        $cleanCode = strtoupper(trim($request->code));
        $user = Auth::user();

        $activation = ActivationCode::where('code', $cleanCode)->first();

        if (! $activation) {
            return back()->withInput()->withErrors([
                'code' => 'Kode aktivasi tidak valid. Pastikan Anda memasukkan kode yang benar dari Super Admin internal.',
            ]);
        }

        if (! $activation->is_active) {
            return back()->withInput()->withErrors([
                'code' => 'Kode aktivasi ini telah dinonaktifkan / dicabut. Silakan hubungi Super Admin untuk mendapatkan kode baru.',
            ]);
        }

        if ($activation->isExpired()) {
            return back()->withInput()->withErrors([
                'code' => 'Kode aktivasi ini sudah kedaluwarsa pada ' . $activation->expires_at->format('d M Y') . '. Silakan hubungi Super Admin untuk mendapatkan kode baru.',
            ]);
        }

        if ($activation->user_id && $activation->user_id !== $user->id) {
            return back()->withInput()->withErrors([
                'code' => 'Kode aktivasi ini sudah digunakan oleh akun lain.',
            ]);
        }

        // Lepaskan kode lama milik user ini jika ada
        ActivationCode::where('user_id', $user->id)
            ->where('id', '!=', $activation->id)
            ->update([
                'user_id' => null,
            ]);

        // Hubungkan kode baru ke user ini
        $activation->update([
            'user_id' => $user->id,
            'is_active' => true,
            'activated_at' => $activation->activated_at ?: now(),
            'revoked_at' => null,
        ]);

        // Catat di ActivityLog jika model tersedia
        try {
            if (class_exists(ActivityLog::class)) {
                ActivityLog::create([
                    'user_id' => $user->id,
                    'action' => 'Aktivasi Lisensi Internal: ' . $activation->code . ($activation->note ? ' (' . $activation->note . ')' : ''),
                ]);
            }
        } catch (\Throwable $e) {
            // Ignore logging error
        }

        return redirect()->route('dashboard')->with('success', 'Kode aktivasi berhasil diverifikasi! Akses fitur GenAutoPress kini aktif.');
    }
}
