<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Pecah setiap elemen yang mengandung | menjadi array flat
        $allowed = collect($roles)
            ->flatMap(fn($r) => explode('|', $r))
            ->toArray();

        if (!auth()->check() || !in_array(auth()->user()->role, $allowed)) {
            abort(403);
        }

        return $next($request);
    }
}