<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }

        // Map role string -> number
        $map = ['admin' => 1, 'user' => 2];

        // Tolak kalau role tidak cocok (jangan redirect biar tidak loop)
        if (isset($map[$role]) && (int) $user->role !== $map[$role]) {
            abort(403, 'Akses ditolak untuk role ini.');
        }

        return $next($request);
    }
}
