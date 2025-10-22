<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->header('X-Role') !== 'customer') {
            return response()->json(['message' => 'Unauthorized - Customer only'], 403);
        }

        return $next($request);
    }
}
