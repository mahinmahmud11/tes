<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Auto logout user jika tidak ada aktivitas dalam waktu yang ditentukan.
 * Waktu idle diatur di .env: IDLE_TIMEOUT_MINUTES (default 120 = 2 jam).
 */
class CheckIdleTimeout
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();
        $idleMinutes = (int) config('session.idle_timeout_minutes', 120);

        // Ambil last_activity_at dari DB (sebelum di-update) untuk cek idle
        $lastActivity = $user->last_activity_at;

        if ($idleMinutes > 0 && $lastActivity && now()->diffInMinutes($lastActivity) >= $idleMinutes) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Sesi berakhir karena tidak ada aktivitas. Silakan login kembali.');
        }

        // Update last activity
        $user->update(['last_activity_at' => now()]);

        return $next($request);
    }
}
