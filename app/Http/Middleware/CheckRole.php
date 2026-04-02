<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        $roles = array_filter(array_map('trim', explode('|', $role)));

        if (! $user || ! isset($user->role) || ! in_array($user->role, $roles, true)) {
            return response()->json([
                'message' => 'Forbidden',
                'code' => 403,
            ], 403);
        }

        return $next($request);
    }
}
