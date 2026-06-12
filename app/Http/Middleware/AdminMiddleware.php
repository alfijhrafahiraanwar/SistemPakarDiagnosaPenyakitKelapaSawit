<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/login')->with('info', 'Silakan login sebagai admin terlebih dahulu.');
        }

        if (!Auth::user()->is_active) {
            Auth::logout();

            return redirect('/login')->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi admin untuk mengaktifkan kembali.');
        }

        if (!Auth::user()->is_admin) {
            abort(403, 'Anda tidak memiliki akses ke halaman admin.');
        }

        return $next($request);
    }
}
