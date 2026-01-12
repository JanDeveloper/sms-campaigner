<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Provera poslednje poruke
$message = \App\Models\Message::latest()->first();

if ($message) {
    echo "=== POSLEDNJA PORUKA ===" . PHP_EOL;
    echo "ID: " . $message->id . PHP_EOL;
    echo "Status: " . $message->status . PHP_EOL;
    echo "SID: " . ($message->provider_message_sid ?? 'Nema') . PHP_EOL;
    echo "Klijent: " . $message->client->name . PHP_EOL;
    echo "Broj: " . $message->client->phone . PHP_EOL;
    echo "Kampanja: " . $message->campaign->name . PHP_EOL;
    echo "Tekst: " . $message->campaign->message_text . PHP_EOL;
    echo "Kreirano: " . $message->created_at . PHP_EOL;
    echo "Poslato: " . ($message->sent_at ?? 'Nije poslato') . PHP_EOL;
    echo "Greška: " . ($message->error ?? 'Nema greške') . PHP_EOL;
} else {
    echo "Nema poruka u bazi!" . PHP_EOL;
}

// Provera svih poruka
echo PHP_EOL . "=== SVE PORUKE ===" . PHP_EOL;
$messages = \App\Models\Message::orderBy('created_at', 'desc')->take(5)->get();
foreach ($messages as $msg) {
    echo "ID: {$msg->id} | Status: {$msg->status} | Broj: {$msg->client->phone} | SID: " . ($msg->provider_message_sid ?? 'Nema') . PHP_EOL;
}
