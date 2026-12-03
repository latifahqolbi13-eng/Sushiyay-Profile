<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('user_id') || session('role') !== 'admin') {
            return redirect('/login')->with('error', 'Akses ditolak! Halaman ini khusus Admin.');
        }

        return $next($request);
    }
}
