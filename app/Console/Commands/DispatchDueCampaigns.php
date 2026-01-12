<?php

namespace App\Console\Commands;

use App\Jobs\DispatchCampaign;
use App\Models\Campaign;
use Illuminate\Console\Command;

class DispatchDueCampaigns extends Command
{
    protected $signature = 'campaigns:dispatch-due';
    protected $description = 'Dispatch SMS campaigns that are due (scheduled_at <= now) and not yet dispatched';

    public function handle(): int
    {
        $due = Campaign::query()
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->whereIn('status', ['draft','pending'])
            ->get();

        foreach ($due as $campaign) {
            DispatchCampaign::dispatch($campaign);
            $campaign->update(['status' => 'pending']);
            $this->info("Dispatched campaign: {$campaign->id} ({$campaign->name})");
        }

        return self::SUCCESS;
    }
}
