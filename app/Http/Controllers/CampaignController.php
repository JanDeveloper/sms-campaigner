<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\JsonResponse;

class CampaignController extends Controller
{
    public function getCampaign(Campaign $campaign): JsonResponse
    {
        return response()->json([
            'success' => true,
            'campaign' => [
                'id' => $campaign->id,
                'name' => $campaign->name,
                'message_text' => $campaign->message_text,
                'created_at' => $campaign->created_at,
            ]
        ]);
    }
}
