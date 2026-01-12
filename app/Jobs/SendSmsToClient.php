<?php

namespace App\Jobs;

use App\Models\Message as MessageModel;
use App\Services\TwilioSms;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class SendSmsToClient implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 120;

    public function __construct(public MessageModel $message)
    {
    }

    public function handle(TwilioSms $twilio): void
    {
        \Log::info('SendSmsToClient job started', [
            'message_id' => $this->message->id,
            'status' => $this->message->status,
            'phone' => $this->message->client->phone,
            'text' => $this->message->campaign->message_text,
        ]);

        if ($this->message->status !== 'queued') {
            \Log::info('Message not queued, skipping', [
                'message_id' => $this->message->id,
                'status' => $this->message->status,
            ]);
            return;
        }

        try {
            \Log::info('Calling TwilioSms::send', [
                'message_id' => $this->message->id,
                'to' => $this->message->client->phone,
                'body' => $this->message->campaign->message_text,
            ]);

            $result = $twilio->send($this->message->client->phone, $this->message->campaign->message_text);
            
            \Log::info('TwilioSms::send result', [
                'message_id' => $this->message->id,
                'result' => $result,
            ]);

            $this->message->update([
                'status' => 'sent',
                'provider_message_sid' => $result['sid'] ?? null,
                'sent_at' => now(),
                'error' => null,
            ]);
        } catch (Throwable $e) {
            \Log::error('SendSmsToClient job failed', [
                'message_id' => $this->message->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            $this->message->update([
                'status' => 'failed',
                'error' => $e->getMessage(),
            ]);
            $this->release(60);
        }
    }
}
