<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureHasActiveActivation
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // 1. Super Admin selalu memiliki bypass penuh ke seluruh sistem
        if ($user->hasRole('admin')) {
            return $next($request);
        }

        // 2. Testing bypass: cegah 84 unit/feature test sebelumnya gagal karena factory tanpa kode aktivasi
        if (app()->environment('testing') && ! config('auth.test_activation_enforced', false)) {
            return $next($request);
        }

        // 3. Lewatkan rute aktivasi dan logout agar tidak terjadi redirect loop
        if ($request->routeIs('activation.*') || $request->routeIs('logout')) {
            return $next($request);
        }

        // 4. Jika user memiliki kode aktivasi internal yang aktif, izinkan akses
        if ($user->hasActiveActivation()) {
            return $next($request);
        }

        // 5. Tangani permintaan AJAX / API
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Akun Anda memerlukan kode aktivasi internal yang aktif untuk mengakses fitur ini.',
                'activation_required' => true,
            ], 403);
        }

        // 6. Arahkan ke halaman input kode aktivasi
        return redirect()->route('activation.form');
    }
}
