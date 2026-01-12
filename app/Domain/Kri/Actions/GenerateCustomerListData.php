<?php

namespace App\Domain\Kri\Actions;

class GenerateCustomerListData
{
    public function getClassificationIndividuals(string $classification): array
    {
        return [
            [
                'id' => '184001df-71a5-32ef-9801-7d8d6bfe5806',
                'name' => 'Patrick Jane Williamson',
                'email' => 'evans@me.com',
                'risk_level' => 'low',
            ],
            [
                'id' => '614b04c3-95b3-392e-a4d4-1a3137669d5b',
                'name' => 'Sarah Jackson',
                'email' => 'cgcra@yahoo.com',
                'risk_level' => 'medium',
            ],
        ];
    }

    public function getClassificationCorporates(string $classification): array
    {
        return [
            [
                'id' => '970bc6eb-f8be-37b5-911e-900dbb01c783',
                'name' => 'Marinda Electronics, GmbH',
                'email' => 'marial@gmail.com',
                'risk_level' => 'low',
            ],
            [
                'id' => 'be85dfa1-903e-3449-90ef-14589bb3aa92',
                'name' => 'aprekyba@gmail.com',
                'email' => 'marial@gmail.com',
                'risk_level' => 'high',
            ],
        ];
    }

    public function getExpirationProjectionCustomers(): array
    {
        return [
            [
                'id' => '970bc6eb-f8be-37b5-911e-900dbb01c783',
                'name' => 'Marinda Electronics, GmbH',
                'customer_type' => 'company',
                'email' => 'marial@gmail.com',
                'expiration_date' => '2026-03-03 10:00:00',
            ],
            [
                'id' => '184001df-71a5-32ef-9801-7d8d6bfe5806',
                'name' => 'Patrick Jane Williamson',
                'customer_type' => 'private',
                'email' => 'evans@me.com',
                'expiration_date' => '2026-03-02 10:00:00',
            ],
            [
                'id' => 'be85dfa1-903e-3449-90ef-14589bb3aa92',
                'name' => 'aprekyba@gmail.com',
                'customer_type' => 'company',
                'email' => 'marial@gmail.com',
                'expiration_date' => '2026-03-03 10:00:00',
            ],
            [
                'id' => '614b04c3-95b3-392e-a4d4-1a3137669d5b',
                'name' => 'Sarah Jackson',
                'customer_type' => 'private',
                'email' => 'cgcra@yahoo.com',
                'expiration_date' => '2026-03-02 10:00:00',
            ],
        ];
    }

    public function getCompletionDetailsCustomers(string $day, string $riskLevel): array
    {
        $allCustomers = [
            'Monday' => [
                [
                    'id' => '184001df-71a5-32ef-9801-7d8d6bfe5806',
                    'name' => 'Patrick Jane Williamson',
                    'customer_type' => 'private',
                    'email' => 'evans@me.com',
                    'risk_level' => $riskLevel,
                ],
                [
                    'id' => '614b04c3-95b3-392e-a4d4-1a3137669d5b',
                    'name' => 'Sarah Jackson',
                    'customer_type' => 'private',
                    'email' => 'cgcra@yahoo.com',
                    'risk_level' => $riskLevel,
                ],
            ],
            'Tuesday' => [
                [
                    'id' => '970bc6eb-f8be-37b5-911e-900dbb01c783',
                    'name' => 'Marinda Electronics, GmbH',
                    'customer_type' => 'company',
                    'email' => 'marial@gmail.com',
                    'risk_level' => $riskLevel,
                ],
                [
                    'id' => 'be85dfa1-903e-3449-90ef-14589bb3aa92',
                    'name' => 'Tech Solutions Ltd.',
                    'customer_type' => 'company',
                    'email' => 'info@techsolutions.com',
                    'risk_level' => $riskLevel,
                ],
            ],
            'Wednesday' => [
                [
                    'id' => 'c7a8b9d0-1234-5678-9abc-def012345678',
                    'name' => 'Emily Rodriguez',
                    'customer_type' => 'private',
                    'email' => 'emily.r@example.com',
                    'risk_level' => $riskLevel,
                ],
            ],
            'Thursday' => [
                [
                    'id' => 'd8b9c0e1-2345-6789-abcd-ef0123456789',
                    'name' => 'Global Trading Corp',
                    'customer_type' => 'company',
                    'email' => 'contact@globaltrading.com',
                    'risk_level' => $riskLevel,
                ],
                [
                    'id' => 'e9c0d1f2-3456-789a-bcde-f01234567890',
                    'name' => 'Michael Chen',
                    'customer_type' => 'private',
                    'email' => 'mchen@email.com',
                    'risk_level' => $riskLevel,
                ],
                [
                    'id' => 'f0d1e2f3-4567-89ab-cdef-012345678901',
                    'name' => 'Innovation Labs Ltd.',
                    'customer_type' => 'company',
                    'email' => 'hello@innovationlabs.com',
                    'risk_level' => $riskLevel,
                ],
            ],
            'Friday' => [
                [
                    'id' => '01e2f3g4-5678-9abc-def0-123456789012',
                    'name' => 'Anna Schmidt',
                    'customer_type' => 'private',
                    'email' => 'a.schmidt@mail.de',
                    'risk_level' => $riskLevel,
                ],
                [
                    'id' => '12f3g4h5-6789-abcd-ef01-234567890123',
                    'name' => 'Prime Investments GmbH',
                    'customer_type' => 'company',
                    'email' => 'info@primeinvest.de',
                    'risk_level' => $riskLevel,
                ],
            ],
            'Saturday' => [
                [
                    'id' => '23g4h5i6-789a-bcde-f012-345678901234',
                    'name' => 'David Kim',
                    'customer_type' => 'private',
                    'email' => 'dkim@webmail.com',
                    'risk_level' => $riskLevel,
                ],
            ],
            'Sunday' => [
                [
                    'id' => '34h5i6j7-89ab-cdef-0123-456789012345',
                    'name' => 'Sunset Enterprises',
                    'customer_type' => 'company',
                    'email' => 'admin@sunset-ent.com',
                    'risk_level' => $riskLevel,
                ],
                [
                    'id' => '45i6j7k8-9abc-def0-1234-567890123456',
                    'name' => 'Maria Gonzalez',
                    'customer_type' => 'private',
                    'email' => 'mgonzalez@correo.es',
                    'risk_level' => $riskLevel,
                ],
            ],
        ];

        if ($day && isset($allCustomers[$day])) {
            return $allCustomers[$day];
        }

        return collect($allCustomers)->flatten(1)->all();
    }

    public function getExpiredFilesCustomers(): array
    {
        return [
            [
                'id' => '970bc6eb-f8be-37b5-911e-900dbb01c783',
                'name' => 'Marinda Electronics, GmbH',
                'customer_type' => 'company',
                'email' => 'marial@gmail.com',
                'expiration_date' => '2024-01-15 10:00:00',
            ],
            [
                'id' => '184001df-71a5-32ef-9801-7d8d6bfe5806',
                'name' => 'Patrick Jane Williamson',
                'customer_type' => 'private',
                'email' => 'evans@me.com',
                'expiration_date' => '2024-02-20 10:00:00',
            ],
            [
                'id' => 'be85dfa1-903e-3449-90ef-14589bb3aa92',
                'name' => 'Tech Solutions Ltd.',
                'customer_type' => 'company',
                'email' => 'info@techsolutions.com',
                'expiration_date' => '2024-03-10 10:00:00',
            ],
            [
                'id' => '614b04c3-95b3-392e-a4d4-1a3137669d5b',
                'name' => 'Sarah Jackson',
                'customer_type' => 'private',
                'email' => 'cgcra@yahoo.com',
                'expiration_date' => '2024-01-25 10:00:00',
            ],
        ];
    }

    public function getRiskLevelLabel(string $riskLevel): string
    {
        $labels = [
            'very_high' => 'Very high',
            'high' => 'High',
            'medium' => 'Medium',
            'low' => 'Low',
            'prohibited' => 'Prohibited',
        ];

        return $labels[$riskLevel] ?? 'Unknown';
    }

    public function calculateHighRiskCustomerRate(): int
    {
        return 12;
    }
}
