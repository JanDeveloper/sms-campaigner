<?php

namespace App\Jobs;

use App\Models\Campaign;
use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DispatchCampaign implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Campaign $campaign)
    {
    }

    public function handle(): void
    {
        $clients = $this->campaign->groups()->with('clients')->get()->pluck('clients')->flatten()->unique('id');

        foreach ($clients as $client) {
            $message = Message::firstOrCreate(
                [
                    'campaign_id' => $this->campaign->id,
                    'client_id' => $client->id,
                ],
                [
                    'status' => 'queued',
                ]
            );

            SendSmsToClient::dispatch($message);
        }

        $this->campaign->update(['status' => 'dispatched']);
    }
}
