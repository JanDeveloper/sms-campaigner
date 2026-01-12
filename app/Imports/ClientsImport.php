<?php

namespace App\Imports;

use App\Models\Client;
use App\Models\Group;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\NumberParseException;

class ClientsImport implements ToModel, WithHeadingRow, WithBatchInserts, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    protected int $created = 0;
    protected int $updated = 0;
    protected int $groupsAttached = 0;

    public function model(array $row)
    {
        $raw = trim((string)($row['phone'] ?? ''));
        if ($raw === '') { return null; }

        $util = PhoneNumberUtil::getInstance();
        try {
            $region = null;
            $cc = (string)($row['country_code'] ?? '');
            if (! str_starts_with($raw, '+') && $cc !== '') { $region = strtoupper($cc); }
            $proto = $util->parse($raw, $region);
            if (! $util->isValidNumber($proto)) { return null; }
            $phone = $util->format($proto, PhoneNumberFormat::E164);
        } catch (NumberParseException $e) {
            return null;
        }

        $attributes = [ 'phone' => $phone ];
        $values = [
            'name' => (string)($row['name'] ?? ''),
            'email' => (string)($row['email'] ?? null),
            'country_code' => (string)($row['country_code'] ?? null),
            'active' => isset($row['active']) ? in_array(Str::lower((string)$row['active']), ['1','true','yes','da'], true) : true,
        ];

        $client = Client::updateOrCreate($attributes, $values);
        if ($client->wasRecentlyCreated) { $this->created++; } else { $this->updated++; }

        $groups = (string)($row['groups'] ?? '');
        if ($groups !== '') {
            $names = collect(explode(',', $groups))->map(fn($n) => trim((string)$n))->filter();
            if ($names->isNotEmpty()) {
                $groupIds = $names->map(fn($name) => Group::firstOrCreate(['name' => $name])->id)->all();
                $before = $client->groups()->count();
                $client->groups()->syncWithoutDetaching($groupIds);
                $after = $client->groups()->count();
                $this->groupsAttached += max(0, $after - $before);
            }
        }

        return $client;
    }

    public function batchSize(): int { return 500; }

    public function rules(): array
    {
        return [
            '*.phone' => ['required','string','max:32'],
            '*.name' => ['nullable','string','max:255'],
            '*.email' => ['nullable','email'],
            '*.country_code' => ['nullable','string','max:5'],
            '*.active' => ['nullable'],
            '*.groups' => ['nullable','string'],
        ];
    }

    public function getSummary(): array
    {
        return [
            'created' => $this->created,
            'updated' => $this->updated,
            'groups_attached' => $this->groupsAttached,
            'failures' => count($this->failures()),
        ];
    }
}
