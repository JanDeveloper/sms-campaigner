<?php

namespace App\Imports;

use App\Models\Campaign;
use App\Models\Group;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;

class CampaignsImport implements ToModel, WithHeadingRow, WithBatchInserts
{
    public function model(array $row)
    {
        $name = trim((string)($row['name'] ?? ''));
        if ($name === '') { return null; }

        $campaign = Campaign::updateOrCreate(
            ['name' => $name],
            [
                'message_text' => (string)($row['message_text'] ?? ''),
                'scheduled_at' => ($row['scheduled_at'] ?? null) ? Carbon::parse((string)$row['scheduled_at']) : null,
                'status' => (string)($row['status'] ?? 'draft'),
            ]
        );

        $groups = (string)($row['groups'] ?? '');
        if ($groups !== '') {
            $names = collect(explode(',', $groups))->map(fn($n) => trim((string)$n))->filter();
            if ($names->isNotEmpty()) {
                $ids = $names->map(fn($n) => Group::firstOrCreate(['name' => $n])->id)->all();
                $campaign->groups()->sync($ids);
            }
        }

        return $campaign;
    }
    public function batchSize(): int { return 500; }
}
