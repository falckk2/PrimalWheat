<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Marketplace trading, requests and messaging require a complete profile
 * (contact information + address). The webshop itself does not.
 */
class EnsureProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->hasCompleteProfile()) {
            return redirect()
                ->route('contact-details.edit')
                ->with('warning', __('Please complete your contact details and address first.'));
        }

        return $next($request);
    }
}
