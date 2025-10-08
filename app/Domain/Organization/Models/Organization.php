<?php

namespace App\Domain\Organization\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Multitenancy\Models\Tenant;

class Organization extends Tenant
{
    use HasUuids;
}
