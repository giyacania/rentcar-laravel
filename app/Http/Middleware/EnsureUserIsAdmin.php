<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akses ditolak. Halaman tersebut khusus untuk Administrator.',
                ], 403);
            }

            return redirect()
                ->route('customer.sewa.index')
                ->with('error', 'Akses ditolak. Halaman tersebut khusus untuk Administrator.');
        }

        return $next($request);
    }
}
