<?php

namespace App\Domain\Kri\Actions;

use App\Domain\Kri\Models\CddKriSnapshot;
use Illuminate\Support\Str;

class StoreKriSnapshots
{
    public function execute(array $snapshots): int
    {
        $stored = 0;

        foreach ($snapshots as $snapshotData) {
            $this->upsertSnapshot($snapshotData);
            $stored++;
        }

        return $stored;
    }

    protected function upsertSnapshot(array $data): void
    {
        $uniqueKeys = [
            'snapshot_date' => $data['snapshot_date'],
            'entity_type' => $data['entity_type'],
            'entity_id' => $data['entity_id'],
            'metric_type' => $data['metric_type'],
            'metric_name' => $data['metric_name'],
            'risk_level' => $data['risk_level'],
        ];

        $existing = CddKriSnapshot::query()
            ->where($uniqueKeys)
            ->first();

        if ($existing) {
            $existing->update([
                'metric_value' => $data['metric_value'],
                'metric_data' => $data['metric_data'],
                'calculated_at' => $data['calculated_at'],
            ]);
        } else {
            CddKriSnapshot::create(array_merge(
                ['id' => (string) Str::uuid()],
                $data
            ));
        }
    }
}
