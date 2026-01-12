<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\JsonResponse;

class MessageStatusController extends Controller
{
    public function getStatus(Message $message): JsonResponse
    {
        return response()->json([
            'status' => $message->status,
            'message_id' => $message->id,
            'provider_message_sid' => $message->provider_message_sid,
            'sent_at' => $message->sent_at,
            'error' => $message->error,
        ]);
    }
}
