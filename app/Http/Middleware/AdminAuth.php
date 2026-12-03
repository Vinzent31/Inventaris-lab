<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika admin belum login
        if (!$request->session()->has('admin_id')) {

            // Arahkan ke halaman login admin
            return redirect()->route('admin.login');
        }

        // Jika sudah login, lanjutkan ke halaman tujuan
        return $next($request);
    }
}