<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Proveri queue jobs
$jobs = \Illuminate\Support\Facades\DB::table('jobs')->get();
echo "=== QUEUE JOBS ===" . PHP_EOL;
echo "Broj jobova: " . $jobs->count() . PHP_EOL;

foreach ($jobs as $job) {
    echo "Job ID: {$job->id}" . PHP_EOL;
    echo "Queue: {$job->queue}" . PHP_EOL;
    echo "Attempts: {$job->attempts}" . PHP_EOL;
    echo "Created: {$job->created_at}" . PHP_EOL;
    echo "---" . PHP_EOL;
}

// Proveri failed jobs
$failedJobs = \Illuminate\Support\Facades\DB::table('failed_jobs')->get();
echo "=== FAILED JOBS ===" . PHP_EOL;
echo "Broj failed jobova: " . $failedJobs->count() . PHP_EOL;

foreach ($failedJobs as $job) {
    echo "Failed Job ID: {$job->id}" . PHP_EOL;
    echo "Exception: {$job->exception}" . PHP_EOL;
    echo "---" . PHP_EOL;
}
