<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Pastikan tidak error kalau $user null
            if ($user && $user->role === 'admin') {
                return redirect('/dashboard');
            }

            if ($user && $user->role === 'penyewa') {
                return redirect('/');
            }

            // fallback
            return redirect('/');
        }

        return $next($request);
    }
}
