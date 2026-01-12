<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Helpers\JsonResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->get();
        return view('admin.clients', compact('clients'));
    }

    public function jsonIndex()
    {
        $clients = Client::latest()->get();
        return JsonResponseHelper::success(['clients' => $clients]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'country_code' => 'nullable|string|max:10',
            'active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return JsonResponseHelper::error('Validacija neuspešna', 422, $validator->errors());
        }

        $client = Client::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'country_code' => $request->country_code,
            'active' => $request->boolean('active', true),
        ]);

        return JsonResponseHelper::success(['client' => $client], 'Klijent kreiran');
    }

    public function update(Request $request, Client $client)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'country_code' => 'nullable|string|max:10',
            'active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return JsonResponseHelper::error('Validacija neuspešna', 422, $validator->errors());
        }

        $client->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'country_code' => $request->country_code,
            'active' => $request->boolean('active', true),
        ]);

        return JsonResponseHelper::success(['client' => $client], 'Klijent ažuriran');
    }

    public function destroy(Client $client)
    {
        error_log("ClientController::destroy called");
        
        try {
            $client->delete();
            error_log("Client deleted, calling JsonResponseHelper::success");
            return JsonResponseHelper::success(null, 'Klijent obrisan');
        } catch (\Exception $e) {
            error_log("Error deleting client: " . $e->getMessage());
            return JsonResponseHelper::error('Greška pri brisanju klijenta', 500);
        }
    }

    public function show(Client $client)
    {
        try {
            $client->load('groups', 'messages');
            return JsonResponseHelper::success(['client' => $client]);
        } catch (\Exception $e) {
            return JsonResponseHelper::error('Klijent nije pronađen', 404);
        }
    }
}
