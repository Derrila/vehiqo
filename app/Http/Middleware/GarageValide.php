<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GarageValide
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user, 401);

        if ($user->role === 'admin') {
            return $next($request);
        }

        abort_unless($user->role === 'garage' && $user->garage?->status === 'valide', 403,
            'Votre garage doit être validé par un administrateur avant de saisir une intervention.');

        return $next($request);
    }
}
