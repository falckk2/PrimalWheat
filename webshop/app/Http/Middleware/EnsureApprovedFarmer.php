<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApprovedFarmer
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->isApprovedFarmer()) {
            abort(403, __('Only approved farmers/producers can sell on the marketplace.'));
        }

        return $next($request);
    }
}
