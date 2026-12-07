<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Perusahaan
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->akses === 'Perusahaan') {
            return $next($request);
        }

        abort(403, 'Akses khusus Perusahaan');
    }
}
