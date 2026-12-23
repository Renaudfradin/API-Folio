<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestrictApiDocumentation
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('production') && ! auth()->check()) {
            return redirect()->guest(route('filament.admin.auth.login'));
        }

        return $next($request);
    }
}
