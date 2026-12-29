<?php

namespace App\Http\Middleware;

use App\Support\Web;
use Closure;

/**
 * Middleware route: hanya user yang sudah login yang boleh lewat.
 */
class AuthSession
{
    public function handle($request, Closure $next)
    {
        if (!Web::user()) {
            return Web::redirect('/login');
        }

        return $next($request);
    }
}
