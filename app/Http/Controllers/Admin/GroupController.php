<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Client;
use App\Helpers\JsonResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::withCount('clients')->latest()->get();
        return view('admin.groups', compact('groups'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return JsonResponseHelper::error('Validacija neuspešna', 422, $validator->errors());
        }

        $group = Group::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return JsonResponseHelper::success(['group' => $group], 'Grupa kreirana');
    }

    public function update(Request $request, Group $group)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return JsonResponseHelper::error('Validacija neuspešna', 422, $validator->errors());
        }

        $group->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return JsonResponseHelper::success(['group' => $group], 'Grupa ažurirana');
    }

    public function destroy(Group $group)
    {
        try {
            $group->delete();
            return JsonResponseHelper::success(null, 'Grupa obrisana');
        } catch (\Exception $e) {
            return JsonResponseHelper::error('Greška pri brisanju grupe', 500);
        }
    }

    public function show(Group $group)
    {
        try {
            $group->load('clients');
            return JsonResponseHelper::success(['group' => $group]);
        } catch (\Exception $e) {
            return JsonResponseHelper::error('Grupa nije pronađena', 404);
        }
    }

    public function addClients(Request $request, Group $group)
    {
        $validator = Validator::make($request->all(), [
            'client_ids' => 'required|array',
            'client_ids.*' => 'exists:clients,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $group->clients()->syncWithoutDetaching($request->client_ids);

        return response()->json(['success' => true, 'message' => 'Klijenti su uspešno dodati u grupu']);
    }

    public function removeClients(Request $request, Group $group)
    {
        $validator = Validator::make($request->all(), [
            'client_ids' => 'required|array',
            'client_ids.*' => 'exists:clients,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $group->clients()->detach($request->client_ids);

        return response()->json(['success' => true, 'message' => 'Klijenti su uspešno uklonjeni iz grupe']);
    }
}
