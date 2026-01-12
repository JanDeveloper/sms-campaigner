<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TwilioWebhookController;
use App\Http\Controllers\MessageStatusController;
use App\Http\Controllers\CampaignController;

Route::post('twilio/webhook', TwilioWebhookController::class);
Route::get('messages/{message}/status', [MessageStatusController::class, 'getStatus']);
Route::get('campaigns/{campaign}', [CampaignController::class, 'getCampaign']);
