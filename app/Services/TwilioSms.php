<?php

namespace App\Services;

class TwilioSms
{
    protected string $from;

    public function __construct()
    {
        $this->from = config('services.twilio.from', env('TWILIO_FROM'));
    }

    public function send(string $to, string $body): array
    {
        \Log::info('Slanje SMS poruke', [
            'to' => $to,
            'body' => $body,
            'from' => $this->from,
            'callback_url' => url('/api/twilio/webhook'),
        ]);

        $accountSid = env('TWILIO_SID');
        $authToken = env('TWILIO_TOKEN');
        $from = env('TWILIO_FROM');

        $url = "https://api.twilio.com/2010-04-01/Accounts/{$accountSid}/Messages.json";
        $data = [
            'From' => $from,
            'To' => $to,
            'Body' => $body,
            'StatusCallback' => url('/api/twilio/webhook'),
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded',
            'Authorization: Basic ' . base64_encode("{$accountSid}:{$authToken}")
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $responseData = json_decode($response, true);

        \Log::info('SMS odgovor', [
            'http_code' => $httpCode,
            'response' => $responseData,
        ]);

        if ($httpCode == 201 && isset($responseData['sid'])) {
            return [
                'sid' => $responseData['sid'],
                'status' => $responseData['status'] ?? 'sent',
            ];
        } else {
            return [
                'sid' => null,
                'status' => 'failed',
                'error' => $responseData['message'] ?? 'Unknown error',
            ];
        }
    }
}
