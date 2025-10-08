<?php

namespace App\Domain\Organization;

use App\Domain\Organization\Models\Organization;
use Illuminate\Http\Request;
use Spatie\Multitenancy\Contracts\IsTenant;
use Spatie\Multitenancy\TenantFinder\TenantFinder;

class SubdomainTenantFinder extends TenantFinder
{
    public function findForRequest(Request $request): ?IsTenant
    {
        $subdomain = explode('.', $request->getHost())[0];

        // @todo exclude specific subdomains
//        if (str_starts_with($request->getHost(), config('settings.app_domain'))) {
//            return null;
//        }
//
//        if (str_starts_with($request->getHost(), config('settings.domain'))) {
//            return null;
//        }

        return Organization::query()->where('domain', $subdomain)->first();
    }
}
