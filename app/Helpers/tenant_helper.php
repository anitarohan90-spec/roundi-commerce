<?php
namespace App\Helpers;

use App\Services\TenantService;

if (! function_exists('tenant')) {
    function tenant(): ?\App\Models\Shop
    {
        return app(TenantService::class)->getTenant();
    }
}

