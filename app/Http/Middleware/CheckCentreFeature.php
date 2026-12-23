<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCentreFeature
{
    public function handle(Request $request, Closure $next, string $featureKey): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasCentreFeature($featureKey)) {
            abort(403, 'This feature (' . $featureKey . ') is disabled for the selected Centre.');
        }

        return $next($request);
    }
}
