<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $module, string $action): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasPermission($module, $action)) {
            abort(403, 'Unauthorized: You do not have permission to ' . $action . ' ' . $module . '.');
        }

        return $next($request);
    }
}
