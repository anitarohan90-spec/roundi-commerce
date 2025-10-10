<?php

namespace App\Filament\Traits;

use Filament\Facades\Filament;

trait UsesTenantRoutes
{
    protected function tenantRoute(string $name, array $params = []): string
    {
        $tenant = Filament::getTenant();

        if (!$tenant) {
            return '#';
        }

        try {
            if (app('router')->has($name)) {
                return route($name, array_merge($params, ['tenant' => $tenant->slug]));
            }
        } catch (\Throwable $e) {
            // silently fail
        }

        return '#';
    }
}