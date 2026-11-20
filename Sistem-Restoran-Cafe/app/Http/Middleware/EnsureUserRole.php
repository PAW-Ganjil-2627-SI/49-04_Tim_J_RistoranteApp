<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($roles === [] || ! in_array($user->role, $roles, true)) {
            abort(Response::HTTP_FORBIDDEN, 'Akses ditolak.');
        }

        return $next($request);
    }
}