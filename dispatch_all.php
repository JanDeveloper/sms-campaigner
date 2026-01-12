<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Manual dispatch za sve queued poruke
$messages = \App\Models\Message::where('status', 'queued')->get();
foreach ($messages as $message) {
    echo "Dispatching job for Message ID: {$message->id}" . PHP_EOL;
    \App\Jobs\SendSmsToClient::dispatch($message);
}

echo "Dispatched {$messages->count()} jobs" . PHP_EOL;
