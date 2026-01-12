<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Manual dispatch za poruku ID 29
$message = \App\Models\Message::find(29);
if ($message) {
    echo "Dispatching job for Message ID 29..." . PHP_EOL;
    \App\Jobs\SendSmsToClient::dispatch($message);
    echo "Job dispatched!" . PHP_EOL;
} else {
    echo "Poruka ID 29 ne postoji!" . PHP_EOL;
}
