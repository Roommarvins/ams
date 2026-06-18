<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAlumni
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAlumni()) {
            abort(403, 'Alumni access required.');
        }

        return $next($request);
    }
}
