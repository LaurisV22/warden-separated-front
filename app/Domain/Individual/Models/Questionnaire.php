<?php

namespace App\Domain\Individual\Models;

use App\Domain\Shared\Enums\Gender;
use App\Domain\Shared\Enums\MaritalStatus;
use Database\Factories\IndividualQuestionnaireFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Questionnaire extends Model
{
    use HasFactory, HasUuids, UsesTenantConnection;

    protected $table = 'individual_questionnaires';

    protected function casts(): array
    {
        return [
            'answers' => 'json',
            'date_of_birth' => 'date',
            'gender' => Gender::class,
            'marital_status' => MaritalStatus::class,
            'submitted_at' => 'datetime',
        ];
    }

    public function individual(): BelongsTo
    {
        return $this->belongsTo(Individual::class);
    }

    protected static function newFactory()
    {
        return new IndividualQuestionnaireFactory;
    }
}
