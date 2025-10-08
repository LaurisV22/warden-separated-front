<?php

namespace App\Domain\Individual\Models;

use Database\Factories\IndividualSessionFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Session extends Model
{
    use HasFactory, HasUuids, UsesTenantConnection;

    protected $table = 'individual_sessions';

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
        ];
    }

    public function individual(): BelongsTo
    {
        return $this->belongsTo(Individual::class);
    }

    protected static function newFactory()
    {
        return new IndividualSessionFactory;
    }
}
