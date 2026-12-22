<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WajibGantiPassword
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()->aktif) {
            Auth::logout();

            return redirect()->route('login');
        }

        return $request->user()->wajib_ganti_password
            ? redirect()->route('password.ganti')
            : $next($request);
    }
}
