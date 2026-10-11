<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ValidateTokenExpiry
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $token = session('token');
        $tokenExpiry = session('token_expiry');
        $user = session('user');

        // If no token, skip validation
        if (!$token) {
            return $next($request);
        }

        // If token expiry not set, set default to 24 hours from now
        if (!$tokenExpiry) {
            session(['token_expiry' => now()->addHours(24)->timestamp]);
            return $next($request);
        }

        // If token expired, clear session
        if (now()->timestamp > $tokenExpiry) {
            session()->forget(['token', 'user', 'profile_photo', 'cover_photo', 'token_expiry', 'cart']);

            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Session expired'], 401);
            }

            return redirect()->route('login')->with('error', 'Session anda telah berakhir, silakan login kembali');
        }

        return $next($request);
    }
}
