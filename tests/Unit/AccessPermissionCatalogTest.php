<?php

namespace Tests\Unit;

use App\Support\AccessPermissionCatalog;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route as RouteFacade;
use Tests\TestCase;

class AccessPermissionCatalogTest extends TestCase
{
    public function test_resource_routes_map_to_their_module_actions(): void
    {
        $this->assertSame(
            'cooperations.view',
            AccessPermissionCatalog::forRoute(new Route(['GET'], '/cooperations', ['as' => 'cooperations.index']))
        );
        $this->assertSame(
            'cooperations.create',
            AccessPermissionCatalog::forRoute(new Route(['POST'], '/cooperations', ['as' => 'cooperations.store']))
        );
        $this->assertSame(
            'cooperations.edit',
            AccessPermissionCatalog::forRoute(new Route(['PUT'], '/cooperations/{cooperation}', ['as' => 'cooperations.update']))
        );
        $this->assertSame(
            'cooperations.delete',
            AccessPermissionCatalog::forRoute(new Route(['DELETE'], '/cooperations/{cooperation}', ['as' => 'cooperations.destroy']))
        );
    }

    public function test_custom_and_aliased_routes_map_to_their_module_actions(): void
    {
        $this->assertSame(
            'bussiness-assistants.edit',
            AccessPermissionCatalog::forRoute(new Route(
                ['POST'],
                '/bussiness-assistants/{assistant}/form-1',
                ['as' => 'bussiness-assistants.form-1.store']
            ))
        );
        $this->assertSame(
            'existing-cooperatives.create',
            AccessPermissionCatalog::forRoute(new Route(
                ['POST'],
                '/existing-cooperatives/import',
                ['as' => 'existing-cooperatives.import']
            ))
        );
        $this->assertSame(
            'dashboard.view',
            AccessPermissionCatalog::forRoute(new Route(['GET'], '/rat/2025', ['as' => 'rat.2025']))
        );
    }

    public function test_every_route_permission_middleware_route_has_a_catalog_entry(): void
    {
        foreach (RouteFacade::getRoutes() as $route) {
            $middleware = $route->getAction('middleware') ?? [];
            $middleware = is_array($middleware) ? $middleware : [$middleware];

            if (in_array('route.permission', $middleware, true)) {
                $permission = AccessPermissionCatalog::forRoute($route);
                $name = $route->getName();

                if ($permission === null) {
                    $prefix = explode('.', (string) $name, 2)[0];
                    $this->assertTrue(
                        str_starts_with((string) $name, 'profile.')
                            || in_array($prefix, ['roles', 'users'], true),
                        "Route [{$name}] has no permission mapping."
                    );
                }
            }
        }
    }
}
