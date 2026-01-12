<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Campaign;
use App\Models\Client;
use App\Helpers\JsonResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::with(['campaign', 'client'])->latest()->paginate(50);
        return view('admin.messages', compact('messages'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'campaign_id' => 'required|exists:campaigns,id',
            'client_id' => 'required|exists:clients,id',
            'message_text' => 'required|string|max:1000',
            'status' => 'required|in:pending,sent,delivered,failed',
        ]);

        if ($validator->fails()) {
            return JsonResponseHelper::error('Validacija neuspešna', 422, $validator->errors());
        }

        $message = Message::create([
            'campaign_id' => $request->campaign_id,
            'client_id' => $request->client_id,
            'message_text' => $request->message_text,
            'status' => $request->status,
        ]);

        return JsonResponseHelper::success(['message' => $message], 'Poruka je uspešno kreirana');
    }

    public function update(Request $request, Message $message)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,sent,delivered,failed',
        ]);

        if ($validator->fails()) {
            return JsonResponseHelper::error('Validacija neuspešna', 422, $validator->errors());
        }

        $message->update([
            'status' => $request->status,
        ]);

        return JsonResponseHelper::success(['message' => $message], 'Status poruke je uspešno ažuriran');
    }

    public function destroy(Message $message)
    {
        try {
            $message->delete();
            return JsonResponseHelper::success(null, 'Poruka je uspešno obrisana');
        } catch (\Exception $e) {
            return JsonResponseHelper::error('Greška pri brisanju poruke', 500);
        }
    }

    public function show(Message $message)
    {
        try {
            $message->load(['campaign', 'client']);
            return JsonResponseHelper::success(['message' => $message]);
        } catch (\Exception $e) {
            return JsonResponseHelper::error('Poruka nije pronađena', 404);
        }
    }

    public function sendBulk(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'campaign_id' => 'required|exists:campaigns,id',
            'client_ids' => 'required|array',
            'client_ids.*' => 'exists:clients,id',
        ]);

        if ($validator->fails()) {
            return JsonResponseHelper::error('Validacija neuspešna', 422, $validator->errors());
        }

        $campaign = \App\Models\Campaign::find($request->campaign_id);
        if (!$campaign) {
            return JsonResponseHelper::error('Kampanja ne postoji', 404);
        }

        $messages = [];
        $campaignId = $request->campaign_id;
        
        foreach ($request->client_ids as $clientId) {
            // Check if message already exists for this campaign and client
            $existingMessage = Message::where('campaign_id', $campaignId)
                                        ->where('client_id', $clientId)
                                        ->first();
            
            if (!$existingMessage) {
                $message = Message::create([
                    'campaign_id' => $campaignId,
                    'client_id' => $clientId,
                    'message_text' => $campaign->message_text,
                    'status' => 'queued',
                ]);
                
                // Dispatch job for SMS sending
                \App\Jobs\SendSmsToClient::dispatch($message);
                
                $messages[] = $message;
            }
        }

        return JsonResponseHelper::success(['messages_sent' => count($messages)], "Uspešno poslato " . count($messages) . " poruka");
    }
}
