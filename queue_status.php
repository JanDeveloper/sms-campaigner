<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Proveri da li je queue worker pokrenut
echo "=== QUEUE STATUS ===" . PHP_EOL;
echo "Queue driver: " . config('queue.default') . PHP_EOL;
echo "Queue connection: " . config('queue.connections.' . config('queue.default') . '.driver') . PHP_EOL;

// Proveri da li postoji supervisior ili process
echo PHP_EOL . "=== QUEUE WORKER CHECK ===" . PHP_EOL;
echo "Da bi queue jobovi radili automatski, treba pokrenuti:" . PHP_EOL;
echo "php artisan queue:work" . PHP_EOL;
echo "ILI" . PHP_EOL;
echo "php artisan queue:listen" . PHP_EOL;
echo "ILI" . PHP_EOL;
echo "composer run dev" . PHP_EOL;
