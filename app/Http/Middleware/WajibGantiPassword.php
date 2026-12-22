<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class WajibGantiPassword
{
    public function handle(Request $request, Closure $next)
    {
        return $request->user()->wajib_ganti_password
            ? redirect()->route('password.ganti')
            : $next($request);
    }
}
