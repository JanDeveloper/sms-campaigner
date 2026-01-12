<?php

namespace App\Imports;

use App\Models\Group;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;

class GroupsImport implements ToModel, WithHeadingRow, WithBatchInserts
{
    public function model(array $row)
    {
        $name = trim((string)($row['name'] ?? ''));
        if ($name === '') { return null; }
        return Group::updateOrCreate(
            ['name' => $name],
            ['description' => (string)($row['description'] ?? null)]
        );
    }
    public function batchSize(): int { return 500; }
}
