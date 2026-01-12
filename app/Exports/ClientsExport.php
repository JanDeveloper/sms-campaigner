<?php

namespace App\Exports;

use App\Models\Client;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ClientsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Client::with('groups')->orderBy('id')->get();
    }

    public function headings(): array
    {
        return ['phone','name','email','country_code','active','groups'];
    }

    public function map($client): array
    {
        return [
            $client->phone,
            $client->name,
            $client->email,
            $client->country_code,
            $client->active ? 1 : 0,
            $client->groups->pluck('name')->implode(', '),
        ];
    }
}
