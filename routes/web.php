<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExportClientsController;
use App\Http\Controllers\CustomLoginController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ImportExportController;

Route::get('/', function () {
    return response()->json([
        'message' => 'SMS Campaigner API is running',
        'timestamp' => now(),
        'routes' => [
            'admin' => route('dashboard'),
            'login' => route('login'),
            'logout' => route('logout'),
        ]
    ]);
});

Route::get('/admin/clients/export', ExportClientsController::class)->name('clients.export');

Route::get('/app', function () {
    return view('app');
});

Route::get('/statistics', function () {
    $campaigns = \App\Models\Campaign::count();
    $clients = \App\Models\Client::count();
    $messages = \App\Models\Message::count();
    
    return view('statistics', compact('campaigns', 'clients', 'messages'));
});

// Custom login routes
Route::middleware(['guest'])->group(function () {
    Route::get('/admin/login', [CustomLoginController::class, 'showLoginForm'])
        ->name('login');
        
    Route::post('/admin/login', [CustomLoginController::class, 'login'])
        ->name('custom.login.submit');
});

// Protected admin routes
Route::prefix('admin')->middleware(['web'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Filament admin home route (for compatibility)
    Route::get('/filament/admin', [DashboardController::class, 'index'])->name('filament.admin.home');
    
    // Custom logout routes
    Route::get('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/admin/login')->with('success', 'Uspešno ste se odjavili.');
    })->name('logout');
    
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/admin/login')->with('success', 'Uspešno ste se odjavili.');
    })->name('logout.post');
    
    // Resource routes
    Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns');
    Route::post('/campaigns', [CampaignController::class, 'store'])->name('campaigns.store');
    Route::get('/campaigns/{campaign}', [CampaignController::class, 'show'])->name('campaigns.show');
    Route::put('/campaigns/{campaign}', [CampaignController::class, 'update'])->name('campaigns.update');
    Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');
    
    Route::get('/clients', [ClientController::class, 'index'])->name('clients');
    Route::get('/clients/json', [ClientController::class, 'jsonIndex'])->name('clients.json');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}', [ClientController::class, 'show'])->name('clients.show');
    Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');
    Route::get('/clients/import', [ImportExportController::class, 'importForm'])->name('clients.import');
    Route::post('/clients/import', [ImportExportController::class, 'import'])->name('clients.import.submit');
    Route::get('/clients/export', [ImportExportController::class, 'export'])->name('clients.export');
    
    Route::get('/groups', [GroupController::class, 'index'])->name('groups');
    Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');
    Route::get('/groups/{group}', [GroupController::class, 'show'])->name('groups.show');
    Route::put('/groups/{group}', [GroupController::class, 'update'])->name('groups.update');
    Route::delete('/groups/{group}', [GroupController::class, 'destroy'])->name('groups.destroy');
    Route::post('/groups/{group}/add-clients', [GroupController::class, 'addClients'])->name('groups.add-clients');
    Route::post('/groups/{group}/remove-clients', [GroupController::class, 'removeClients'])->name('groups.remove-clients');
    
    Route::get('/messages', [MessageController::class, 'index'])->name('messages');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::put('/messages/{message}', [MessageController::class, 'update'])->name('messages.update');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    Route::post('/messages/send-bulk', [MessageController::class, 'sendBulk'])->name('messages.send-bulk');
});
