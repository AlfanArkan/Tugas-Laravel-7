<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // simulasi admin: kirim header Authorization: admin di Postman
        if ($request->header('Authorization') !== 'admin') {
            return response()->json(['message' => 'Unauthorized - Admin only'], 403);
        }

        return $next($request);
    }
}
