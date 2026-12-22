<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceBackendIdleTimeout
{
    private const IDLE_TIMEOUT_SECONDS = 120;

    private const TIMEOUT_MESSAGE = 'Sesi Anda berakhir karena tidak ada aktivitas selama 2 menit. Silakan masuk kembali.';

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $lastActivity = $request->session()->get('backend_last_activity');

            if ($lastActivity !== null && now()->timestamp - (int) $lastActivity >= self::IDLE_TIMEOUT_SECONDS) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json(['message' => self::TIMEOUT_MESSAGE], 401);
                }

                return redirect()->route('login')->with('status', self::TIMEOUT_MESSAGE);
            }

            $request->session()->put('backend_last_activity', now()->timestamp);
        }

        return $next($request);
    }
}
