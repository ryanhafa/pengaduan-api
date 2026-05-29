<?php
namespace App\Http\Middleware;

use Closure;

class IsAdmin
{
    public function handle($request, Closure $next, $role)
    {
        if ($request->user()?->role !== $role) {
            return response()->json(['message' => 'Akses ditolak'], 403);
        }
        return $next($request);
    }
}