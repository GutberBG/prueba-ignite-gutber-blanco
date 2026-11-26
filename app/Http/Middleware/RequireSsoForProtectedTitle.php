<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireSsoForProtectedTitle
{
    public function handle(Request $request, Closure $next): Response
    {
        $title = $request->route('title');

        if ($title !== null && !(bool) $title->requires_sso) {
            return $next($request);
        }

        if ($request->user('sanctum') === null) {
            return response()->json([
                'code' => 'SSO_REQUIRED',
                'message' => 'Authentication is required to access this title.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}