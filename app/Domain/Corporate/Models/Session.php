<?php

namespace App\Domain\Corporate\Models;

use Database\Factories\CorporateSessionFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Session extends Model
{
    use HasFactory, HasUuids, UsesTenantConnection;

    protected $table = 'corporate_sessions';

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
        ];
    }

    public function corporate(): BelongsTo
    {
        return $this->belongsTo(Corporate::class);
    }

    protected static function newFactory()
    {
        return new CorporateSessionFactory;
    }
}
