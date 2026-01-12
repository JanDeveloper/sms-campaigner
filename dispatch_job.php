<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Proveri queue konfiguraciju
echo "=== QUEUE KONFIGURACIJA ===" . PHP_EOL;
echo "Queue driver: " . config('queue.default') . PHP_EOL;
echo "Queue connection: " . config('queue.connections.' . config('queue.default') . '.driver') . PHP_EOL;

// Manual dispatch job
$message = \App\Models\Message::latest()->first();
if ($message) {
    echo "Dispatching job..." . PHP_EOL;
    \App\Jobs\SendSmsToClient::dispatch($message);
    echo "Job dispatched!" . PHP_EOL;
}
