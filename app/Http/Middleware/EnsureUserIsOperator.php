<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsOperator
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role !== 'operator') {
            return new JsonResponse(['message' => 'Доступ ограничен'], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
