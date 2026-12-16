<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApprovedUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            abort(401);
        }
        if ($user->isSuspended()) {
            abort(403, 'User account is suspended');
        }
        if (! $user->isApproved()) {
            abort(403, 'User account is waiting for admin approval');
        }

        return $next($request);
    }
}