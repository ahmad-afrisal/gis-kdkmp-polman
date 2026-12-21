<?php

namespace App\Http\Middleware;

use App\Support\AccessPermissionCatalog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoutePermission
{
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();
        $permission = $route ? AccessPermissionCatalog::forRoute($route) : null;

        if ($permission === null) {
            abort_unless(
                $route && (
                    str_starts_with((string) $route->getName(), 'profile.')
                    || in_array(explode('.', (string) $route->getName())[0], ['roles', 'users'], true)
                    || $route->getName() === 'access.denied'
                ),
                403
            );

            return $next($request);
        }

        abort_unless($request->user()->can($permission), 403);

        return $next($request);
    }
}
