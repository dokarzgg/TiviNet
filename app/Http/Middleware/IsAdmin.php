<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Memastikan pengguna sudah login dan memiliki status administrator.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Silakan login terlebih dahulu untuk mengakses halaman admin.']);
        }

        if (! $request->user()->is_admin) {
            abort(403, 'Akses ditolak. Halaman ini hanya dapat diakses oleh administrator.');
        }

        return $next($request);
    }
}
