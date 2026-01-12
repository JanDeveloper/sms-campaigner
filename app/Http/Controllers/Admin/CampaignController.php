<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Helpers\JsonResponseHelper;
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
            return JsonResponseHelper::error('Validacija neuspešna', 422, $validator->errors());
        }

        $campaign = Campaign::create([
            'name' => $request->name,
            'message_text' => $request->message_text,
            'scheduled_at' => $request->scheduled_at,
            'status' => $request->status,
        ]);

        return JsonResponseHelper::success(['campaign' => $campaign], 'Kampanja kreirana');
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
            return JsonResponseHelper::error('Validacija neuspešna', 422, $validator->errors());
        }

        $campaign->update([
            'name' => $request->name,
            'message_text' => $request->message_text,
            'scheduled_at' => $request->scheduled_at,
            'status' => $request->status,
        ]);

        return JsonResponseHelper::success(['campaign' => $campaign], 'Kampanja ažurirana');
    }

    public function destroy(Campaign $campaign)
    {
        try {
            $campaign->delete();
            return JsonResponseHelper::success(null, 'Kampanja obrisana');
        } catch (\Exception $e) {
            return JsonResponseHelper::error('Greška pri brisanju kampanje', 500);
        }
    }

    public function show(Campaign $campaign)
    {
        try {
            $campaign->load('messages', 'groups');
            return JsonResponseHelper::success(['campaign' => $campaign]);
        } catch (\Exception $e) {
            return JsonResponseHelper::error('Greška pri učitavanju kampanje', 500);
        }
    }
}
