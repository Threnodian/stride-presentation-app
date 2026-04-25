<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSession
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah ada 'api_token' di session
        if (!$request->session()->has('api_token')) {
            // Jika tidak ada, tendang balik ke halaman utama (kita anggap halaman utama itu form login)
            return redirect('/')->with('error', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}