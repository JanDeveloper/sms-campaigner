<?php

namespace App\Http\Controllers;

use App\Exports\ClientsExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportClientsController extends Controller
{
    public function __invoke()
    {
        return Excel::download(new ClientsExport, 'clients.xlsx');
    }
}
