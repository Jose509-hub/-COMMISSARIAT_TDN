<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user() || !$request->user()->est_actif || ! in_array($request->user()->role, $roles, true)) {
            abort(403, 'Accès refusé: Vous n\'avez pas le role requis');
        }
        return $next($request);
    }
}
