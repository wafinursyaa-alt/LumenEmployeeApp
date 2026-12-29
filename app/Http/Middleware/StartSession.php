<?php

namespace App\Http\Middleware;

use App\Support\Web;
use Closure;

/**
 * Middleware global: memulai sesi dan memeriksa token CSRF
 * pada setiap request POST.
 */
class StartSession
{
    public function handle($request, Closure $next)
    {
        Web::boot();

        if ($request->isMethod('post') && !Web::validToken($request->input('_token'))) {
            return response(
                '<h1>419</h1><p>Sesi berakhir atau token tidak valid. <a href="/login">Kembali</a></p>',
                419
            );
        }

        return $next($request);
    }
}
