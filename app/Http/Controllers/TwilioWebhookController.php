<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TwilioWebhookController extends Controller
{
    public function __invoke(Request $request): Response
    {
        // Logujemo svaki webhook poziv
        \Log::info('Twilio webhook pozvan', [
            'all_data' => $request->all(),
            'sid' => $request->input('MessageSid'),
            'status' => $request->input('MessageStatus'),
        ]);

        $sid = $request->input('MessageSid');
        $status = $request->input('MessageStatus');

        if ($sid) {
            $message = Message::where('provider_message_sid', $sid)->first();
            if ($message) {
                \Log::info('Poruka pronađena i ažurirana', [
                    'message_id' => $message->id,
                    'old_status' => $message->status,
                    'new_status' => $status,
                ]);
                
                $message->update([
                    'status' => $status ?? $message->status,
                ]);
            } else {
                \Log::warning('Poruka nije pronađena za SID', ['sid' => $sid]);
            }
        } else {
            \Log::warning('Nema MessageSid u webhook pozivu');
        }

        return response()->noContent();
    }
}
