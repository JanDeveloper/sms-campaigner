<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Client;
use App\Models\Group;
use App\Models\Message;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $stats = [
            'total_campaigns' => Campaign::count(),
            'active_campaigns' => Campaign::whereIn('status', ['draft', 'scheduled', 'sending'])->count(),
            'total_clients' => Client::count(),
            'active_clients' => Client::where('active', true)->count(),
            'total_groups' => Group::count(),
            'total_messages' => Message::count(),
            'pending_messages' => Message::where('status', 'pending')->count(),
            'sent_messages' => Message::where('status', 'sent')->count(),
            'delivered_messages' => Message::where('status', 'delivered')->count(),
            'failed_messages' => Message::where('status', 'failed')->count(),
        ];

        // Get recent campaigns
        $recentCampaigns = Campaign::withCount('messages')
            ->latest()
            ->take(5)
            ->get();

        // Get message status distribution
        $messageStats = Message::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        // Get campaign status distribution
        $campaignStats = Campaign::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        return view('admin.dashboard', compact('stats', 'recentCampaigns', 'messageStats', 'campaignStats'));
    }
}
