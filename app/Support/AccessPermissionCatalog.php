<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Routing\Route as RoutingRoute;

class AccessPermissionCatalog
{
    public static function all(): array
    {
        $permissions = [];

        foreach (config('access.modules') as $module => $label) {
            foreach (array_keys(config('access.actions')) as $action) {
                $permissions[] = "{$module}.{$action}";
            }
        }

        return $permissions;
    }

    public static function forRoute(RoutingRoute $route): ?string
    {
        $name = $route->getName();

        if (!$name || str_starts_with($name, 'profile.') || $name === 'access.denied') {
            return null;
        }

        $prefix = explode('.', $name, 2)[0];
        if (in_array($prefix, ['roles', 'users'], true)) {
            return null;
        }

        $module = config("access.route_aliases.{$prefix}", $prefix);
        if (!array_key_exists($module, config('access.modules'))) {
            return null;
        }

        $method = strtoupper($route->methods()[0] ?? 'GET');
        $suffix = substr($name, strlen($prefix));

        if ($method === 'DELETE') {
            $action = 'delete';
        } elseif (in_array($method, ['PUT', 'PATCH'], true)) {
            $action = 'edit';
        } elseif ($method === 'POST') {
            if (str_ends_with($name, '.import')) {
                $action = 'create';
            } elseif (str_contains($name, '.images.store')) {
                $action = 'create';
            } elseif (str_contains($suffix, '.form-') && str_ends_with($name, '.store')) {
                $action = 'edit';
            } elseif (str_ends_with($name, '.store') && $suffix === '.store') {
                $action = 'create';
            } elseif (str_ends_with($name, '.store')) {
                $action = 'edit';
            } else {
                $action = 'create';
            }
        } elseif (str_ends_with($name, '.create')) {
            $action = 'create';
        } elseif (str_ends_with($name, '.edit')) {
            $action = 'edit';
        } else {
            $action = 'view';
        }

        return "{$module}.{$action}";
    }

    public static function landingRouteFor(User $user): ?string
    {
        foreach (config('access.landing_routes') as $module => $route) {
            if ($user->can("{$module}.view")) {
                return $route;
            }
        }

        return null;
    }
}
