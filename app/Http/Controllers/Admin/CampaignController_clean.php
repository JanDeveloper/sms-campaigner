<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::with('messages')->latest()->get();
        return view('admin.campaigns', compact('campaigns'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'message_text' => 'required|string',
            'scheduled_at' => 'nullable|date|after:now',
            'status' => 'required|in:draft,scheduled,sending,sent,failed',
        ]);

        if ($validator->fails()) {
            $json = json_encode(['errors' => $validator->errors()], JSON_UNESCAPED_UNICODE);
            return response($json, 422, ['Content-Type' => 'application/json; charset=utf-8']);
        }

        $campaign = Campaign::create([
            'name' => $request->name,
            'message_text' => $request->message_text,
            'scheduled_at' => $request->scheduled_at,
            'status' => $request->status,
        ]);

        $json = json_encode(['success' => true, 'campaign' => $campaign], JSON_UNESCAPED_UNICODE);
        return response($json, 200, ['Content-Type' => 'application/json; charset=utf-8']);
    }

    public function update(Request $request, Campaign $campaign)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'message_text' => 'required|string',
            'scheduled_at' => 'nullable|date|after:now',
            'status' => 'required|in:draft,scheduled,sending,sent,failed',
        ]);

        if ($validator->fails()) {
            $json = json_encode(['errors' => $validator->errors()], JSON_UNESCAPED_UNICODE);
            return response($json, 422, ['Content-Type' => 'application/json; charset=utf-8']);
        }

        $campaign->update([
            'name' => $request->name,
            'message_text' => $request->message_text,
            'scheduled_at' => $request->scheduled_at,
            'status' => $request->status,
        ]);

        $json = json_encode(['success' => true, 'campaign' => $campaign], JSON_UNESCAPED_UNICODE);
        return response($json, 200, ['Content-Type' => 'application/json; charset=utf-8']);
    }

    public function destroy(Campaign $campaign)
    {
        try {
            $campaign->delete();
            $json = json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
            return response($json, 200, ['Content-Type' => 'application/json; charset=utf-8']);
        } catch (\Exception $e) {
            $json = json_encode(['error' => 'Greška pri brisanju kampanje'], JSON_UNESCAPED_UNICODE);
            return response($json, 500, ['Content-Type' => 'application/json; charset=utf-8']);
        }
    }

    public function show(Campaign $campaign)
    {
        try {
            $campaign->load('messages', 'groups');
            $json = json_encode(['campaign' => $campaign], JSON_UNESCAPED_UNICODE);
            return response($json, 200, ['Content-Type' => 'application/json; charset=utf-8']);
        } catch (\Exception $e) {
            $json = json_encode(['error' => 'Kampanja nije pronađena'], JSON_UNESCAPED_UNICODE);
            return response($json, 404, ['Content-Type' => 'application/json; charset=utf-8']);
        }
    }
}
