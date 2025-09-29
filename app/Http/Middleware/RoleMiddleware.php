<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
{
    $user = $request->user();
    if (!$user) abort(403);

    // ADMIN = superuser, boleh akses semua
    if ($user->role === 'admin') return $next($request);

    if (!in_array($user->role, $roles)) abort(403, 'Unauthorized');
    return $next($request);
}
}
