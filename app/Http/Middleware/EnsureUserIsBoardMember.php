<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsBoardMember
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            ! $user ||
            (! $user->is_board_member && ! $user->is_admin)
        ) {
            abort(403, 'Board access is restricted to authorized board members.');
        }

        return $next($request);
    }
}