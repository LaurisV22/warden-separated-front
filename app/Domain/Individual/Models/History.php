<?php

namespace App\Domain\Individual\Models;

use App\Domain\Shared\Enums\RiskLevel;
use Database\Factories\IndividualHistoryFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class History extends Model
{
    use HasFactory, HasUuids, UsesTenantConnection;

    protected $table = 'individual_histories';

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
            'risk_level_from' => RiskLevel::class,
            'risk_level_to' => RiskLevel::class,
        ];
    }

    public function individual(): BelongsTo
    {
        return $this->belongsTo(Individual::class);
    }

    public function causer(): MorphTo
    {
        return $this->morphTo();
    }

    protected static function newFactory()
    {
        return new IndividualHistoryFactory;
    }
}
