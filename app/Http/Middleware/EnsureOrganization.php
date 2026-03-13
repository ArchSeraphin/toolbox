<?php

namespace App\Http\Middleware;

use App\Models\Organization;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrganization
{
    /**
     * Resolve the organization from the route and verify the user belongs to it.
     * Shares the organization with all views.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $organization = $request->route('organization');

        // If the route parameter is a slug string, resolve it
        if (is_string($organization)) {
            $organization = Organization::where('slug', $organization)->firstOrFail();
            $request->route()->setParameter('organization', $organization);
        }

        if (!$organization) {
            abort(404);
        }

        $user = $request->user();

        if (!$user->organizations->contains($organization->id)) {
            abort(403, 'Vous n\'avez pas accès à cette organisation.');
        }

        // Share the current organization with views and store in request
        view()->share('currentOrganization', $organization);
        $request->attributes->set('organization', $organization);

        return $next($request);
    }
}
