<?php

namespace App\Domain\Corporate\Models;

use Database\Factories\CorporateQuestionnaireFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Questionnaire extends Model
{
    use HasFactory, HasUuids, UsesTenantConnection;

    protected $table = 'corporate_questionnaires';

    protected $appends = [
        'legal_address',
        'factual_business_address',
    ];

    public function casts(): array
    {
        return [
            'representatives' => 'array',
            'major_shareholders_tree' => 'array',
            'major_shareholders_details' => 'array',
            'ubo_tree' => 'array',
            'ubo_details' => 'array',
            'answers' => 'array',
            'business_activities' => 'array',
            'payment_types' => 'array',
            'origin_of_deposited_crypto_assets' => 'array',
            'main_reasons_for_crypto_withdrawals' => 'array',
            'license_for_activity' => 'boolean',
            'date_of_incorporation' => 'date',
            'submitted_at' => 'datetime',
        ];
    }

    public function corporate(): BelongsTo
    {
        return $this->belongsTo(Corporate::class);
    }

    protected function legalAddress(): Attribute
    {
        return Attribute::make(
            get: function () {
                $parts = array_filter([
                    $this->legal_address_line_1,
                    $this->legal_address_line_2,
                    $this->legal_city,
                    $this->legal_state,
                    $this->legal_postcode,
                    $this->legal_country,
                ]);

                return implode(', ', $parts);
            },
        );
    }

    protected function factualBusinessAddress(): Attribute
    {
        return Attribute::make(
            get: function () {
                $parts = array_filter([
                    $this->factual_address_line_1,
                    $this->factual_address_line_2,
                    $this->factual_city,
                    $this->factual_state,
                    $this->factual_postcode,
                    $this->factual_country,
                ]);

                return implode(', ', $parts);
            },
        );
    }

    protected static function newFactory()
    {
        return new CorporateQuestionnaireFactory;
    }
}
