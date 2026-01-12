<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Poruke</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-semibold text-gray-900">SMS Campaigner Admin</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-700">
                            @if(Auth::check())
                                Dobrodošli, {{ Auth::user()->name }}
                            @else
                                Dobrodošli, Guest
                            @endif
                        </span>
                        @if(Auth::check())
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                    Odjava
                                </button>
                            </form>
                        @else
                            <a href="/admin/login" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                Prijava
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Sidebar Navigation -->
        <div class="flex">
            <!-- Sidebar -->
            <div class="w-64 bg-white shadow-md min-h-screen">
                <div class="p-4">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Navigacija</h2>
                    <nav class="space-y-2">
                        <a href="/app" class="flex items-center px-4 py-2 text-gray-700 rounded-md hover:bg-gray-100">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Početna
                        </a>
                        <a href="/admin/filament/admin" class="flex items-center px-4 py-2 text-gray-700 rounded-md hover:bg-gray-100">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Dashboard
                        </a>
                        <a href="/admin/campaigns" class="flex items-center px-4 py-2 text-gray-700 rounded-md hover:bg-gray-100">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                            Kampanje
                        </a>
                        <a href="/admin/clients" class="flex items-center px-4 py-2 text-gray-700 rounded-md hover:bg-gray-100">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Klijenti
                        </a>
                        <a href="/admin/groups" class="flex items-center px-4 py-2 text-gray-700 rounded-md hover:bg-gray-100">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Grupe
                        </a>
                        <a href="/admin/messages" class="flex items-center px-4 py-2 text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            Poruke
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <main class="flex-1 p-6">
                <div class="mb-6">
                    <div class="flex justify-between items-center">
                        <h1 class="text-2xl font-bold text-gray-900">Poruke</h1>
                        <div class="flex space-x-3">
                            <button onclick="showSendModal()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                Pošalji Poruke
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Messages Table -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kampanja</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Klijent</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Poruka</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-red-100" style="min-width: 200px; width: 200px; background-color: yellow !important;">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Datum</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Akcije</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($messages as $message)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $message->campaign->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $message->client->name }} ({{ $message->client->phone }})</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900 max-w-xs truncate">{{ $message->message_text }}</div>
                                    </td>
                                    <td class="px-6 py-4 bg-blue-100" style="min-width: 200px; width: 200px; background-color: lightblue !important;">
                                        @switch($message->status)
                                            @case('pending')
                                                <span class="px-3 py-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800" style="white-space: normal; word-wrap: break-word; min-width: 150px; display: inline-block;" data-message-id="{{ $message->id }}">Na čekanju</span>
                                            @break
                                            @case('sent')
                                                <span class="px-3 py-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800" style="white-space: normal; word-wrap: break-word; min-width: 150px; display: inline-block;" data-message-id="{{ $message->id }}">Poslata</span>
                                            @break
                                            @case('delivered')
                                                <span class="px-3 py-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800" style="white-space: normal; word-wrap: break-word; min-width: 150px; display: inline-block;" data-message-id="{{ $message->id }}">Isporučena</span>
                                            @break
                                            @case('failed')
                                                <span class="px-3 py-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800" style="white-space: normal; word-wrap: break-word; min-width: 150px; display: inline-block;" data-message-id="{{ $message->id }}">Neuspešna</span>
                                            @break
                                        @endswitch
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $message->created_at->format('d.m.Y H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="updateStatus({{ $message->id }}, '{{ $message->status }}')" class="text-indigo-600 hover:text-indigo-900 mr-3">Izmeni Status</button>
                                        <button onclick="deleteMessage({{ $message->id }})" class="text-red-600 hover:text-red-900">Obriši</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        Nema poruka
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                        <div class="flex-1 flex justify-between sm:hidden">
                            @if ($messages->onFirstPage())
                                <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium text-gray-700 bg-white rounded-md">
                                    Prethodna
                                </span>
                            @else
                                <a href="{{ $messages->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                    Prethodna
                                </a>
                            @endif
                            
                            @if ($messages->hasMorePages())
                                <a href="{{ $messages->nextPageUrl() }}" class="relative ml-3 inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                    Sledeća
                                </a>
                            @else
                                <span class="relative ml-3 inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium text-gray-700 bg-white rounded-md">
                                    Sledeća
                                </span>
                            @endif
                        </div>
                        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm text-gray-700">
                                    Prikaz <span class="font-medium">{{ $messages->firstItem() }}</span> do 
                                    <span class="font-medium">{{ $messages->lastItem() }}</span> od 
                                    <span class="font-medium">{{ $messages->total() }}</span> rezultata
                                </p>
                            </div>
                            <div>
                                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                                    @if ($messages->onFirstPage())
                                        <span class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-gray-50 text-sm font-medium text-gray-500">
                                            Prethodna
                                        </span>
                                    @else
                                        <a href="{{ $messages->previousPageUrl() }}" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                            Prethodna
                                        </a>
                                    @endif
                                    
                                    <!-- Current page -->
                                    <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-indigo-50 text-sm font-medium text-indigo-600">
                                        {{ $messages->currentPage() }}
                                    </span>
                                    
                                    @if ($messages->hasMorePages())
                                        <a href="{{ $messages->nextPageUrl() }}" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                            Sledeća
                                        </a>
                                    @else
                                        <span class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-gray-50 text-sm font-medium text-gray-500">
                                            Sledeća
                                        </span>
                                    @endif
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Send Messages Modal -->
    <div id="sendModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900">Pošalji Poruke</h3>
                <form id="sendForm" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kampanja</label>
                        <select id="campaignId" name="campaign_id" required onchange="loadCampaignText(this.value)"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Izaberite kampanju</option>
                            @foreach (\App\Models\Campaign::all() as $campaign)
                                <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div id="campaignTextContainer" class="hidden">
                        <label class="block text-sm font-medium text-gray-700">Tekst poruke</label>
                        <div id="campaignText" class="mt-1 p-3 bg-gray-100 border border-gray-300 rounded-md text-sm text-gray-900"></div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Grupe</label>
                        <select id="groupId" name="group_id" onchange="loadGroupClients(this.value)"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Izaberite grupu (svi klijenti)</option>
                            @foreach (\App\Models\Group::all() as $group)
                                <option value="{{ $group->id }}">{{ $group->name }} ({{ $group->clients_count }} klijenata)</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Klijenti</label>
                        <select id="clientIds" name="client_ids[]" multiple required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            @foreach (\App\Models\Client::where('active', true)->get() as $client)
                                <option value="{{ $client->id }}" data-group="{{ $client->groups->pluck('id')->implode(',') }}">{{ $client->name }} ({{ $client->phone }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="hideSendModal()" class="bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded-md text-sm font-medium">
                            Otkaži
                        </button>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            Pošalji
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Update Status Modal -->
    <div id="statusModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900">Izmeni Status Poruke</h3>
                <form id="statusForm" class="mt-4 space-y-4">
                    @csrf
                    <input type="hidden" id="messageId" name="message_id">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select id="messageStatus" name="status" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="pending">Na čekanju</option>
                            <option value="sent">Poslata</option>
                            <option value="delivered">Isporučena</option>
                            <option value="failed">Neuspešna</option>
                        </select>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="hideStatusModal()" class="bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded-md text-sm font-medium">
                            Otkaži
                        </button>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            Sačuvaj
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showSendModal() {
            document.getElementById('sendModal').classList.remove('hidden');
        }

        function hideSendModal() {
            document.getElementById('sendModal').classList.add('hidden');
        }

        function showStatusModal() {
            document.getElementById('statusModal').classList.remove('hidden');
        }

        function hideStatusModal() {
            document.getElementById('statusModal').classList.add('hidden');
        }

        function loadCampaignText(campaignId) {
            console.log('Loading campaign text for:', campaignId);
            
            if (!campaignId) {
                document.getElementById('campaignTextContainer').classList.add('hidden');
                return;
            }
            
            // Fetch campaign text
            fetch(`/admin/campaigns/${campaignId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success && data.campaign) {
                        document.getElementById('campaignText').textContent = data.campaign.message_text;
                        document.getElementById('campaignTextContainer').classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error loading campaign text:', error);
                });
        }

        function loadGroupClients(groupId) {
            console.log('Loading clients for group:', groupId);
            
            if (!groupId) {
                // If no group selected, show all clients
                const clientSelect = document.getElementById('clientIds');
                const options = clientSelect.querySelectorAll('option');
                options.forEach(option => {
                    option.selected = false;
                    option.disabled = false;
                });
                return;
            }
            
            // Fetch group clients
            fetch(`/admin/groups/${groupId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.text();
                })
                .then(text => {
                    // Remove BOM and any other invalid characters
                    let cleanText = text;
                    
                    // Remove ALL possible BOM characters
                    cleanText = cleanText.replace(/^\uFEFF/, ''); // Unicode BOM
                    cleanText = cleanText.replace(/^\xEF\xBB\xBF/, ''); // UTF-8 BOM
                    cleanText = cleanText.replace(/^\u200B/, ''); // Zero-width space
                    cleanText = cleanText.replace(/^\u2060/, ''); // Word joiner
                    
                    // Remove any other BOM characters at start
                    while (cleanText.length > 0 && (cleanText.charCodeAt(0) === 0xFEFF || 
                           cleanText.charCodeAt(0) === 0xBB || 
                           cleanText.charCodeAt(0) === 0xEF)) {
                        cleanText = cleanText.slice(1);
                        console.log('Removed BOM character from group clients response');
                    }
                    
                    // Remove any other invalid characters
                    cleanText = cleanText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                    
                    console.log('Group clients cleaned text:', cleanText);
                    const data = JSON.parse(cleanText);
                    
                    if (data.success && data.data && data.data.group && data.data.group.clients) {
                        const groupClients = data.data.group.clients.map(client => client.id);
                        const clientSelect = document.getElementById('clientIds');
                        const options = clientSelect.querySelectorAll('option');
                        
                        options.forEach(option => {
                            const clientId = parseInt(option.value);
                            const isInGroup = groupClients.includes(clientId);
                            
                            option.selected = isInGroup;
                            // Don't disable options - disabled options don't get sent with FormData
                            // option.disabled = isInGroup && groupId !== ''; 
                            
                            console.log(`Client ${clientId}: ${isInGroup ? 'selected' : 'not selected'}`);
                        });
                    }
                })
                .catch(error => {
                    console.error('Error loading group clients:', error);
                });
        }

        function updateStatus(id, currentStatus) {
            document.getElementById('messageId').value = id;
            document.getElementById('messageStatus').value = currentStatus;
            showStatusModal();
        }

        function deleteMessage(id) {
            console.log('Deleting message with ID:', id);
            if (confirm('Da li ste sigurni da želite da obrišete ovu poruku?')) {
                fetch(`/admin/messages/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.text();
                })
                .then(text => {
                    console.log('Message delete response text:', text);
                    // Remove BOM and any other invalid characters
                    let cleanText = text;
                    
                    // Remove ALL possible BOM characters
                    cleanText = cleanText.replace(/^\uFEFF/, ''); // Unicode BOM
                    cleanText = cleanText.replace(/^\xEF\xBB\xBF/, ''); // UTF-8 BOM
                    cleanText = cleanText.replace(/^\u200B/, ''); // Zero-width space
                    cleanText = cleanText.replace(/^\u2060/, ''); // Word joiner
                    
                    // Remove any other BOM characters at start
                    while (cleanText.length > 0 && (cleanText.charCodeAt(0) === 0xFEFF || 
                           cleanText.charCodeAt(0) === 0xBB || 
                           cleanText.charCodeAt(0) === 0xEF)) {
                        cleanText = cleanText.slice(1);
                        console.log('Removed BOM character from message delete response');
                    }
                    
                    // Remove any other invalid characters
                    cleanText = cleanText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                    
                    console.log('Message delete cleaned text:', cleanText);
                    return JSON.parse(cleanText);
                })
                .then(data => {
                    console.log('Parsed message delete data:', data);
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Greška pri brisanju poruke');
                    }
                })
                .catch(error => {
                    console.error('JSON.parse error:', error);
                    console.error('This might be a BOM issue in message delete response');
                    alert('Greška pri brisanju poruke: ' + error.message);
                });
            }
        }

        document.getElementById('sendForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const clientIds = formData.getAll('client_ids[]');
            console.log('Selected client IDs:', clientIds);
            console.log('Client IDs length:', clientIds.length);
            
            const data = {
                campaign_id: formData.get('campaign_id'),
                client_ids: clientIds,
                message_text: formData.get('message_text')
            };
            
            console.log('Sending data:', data);
            
            fetch('/admin/messages/send-bulk', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    return response.text().then(text => {
                        console.log('Error response text:', text);
                        let cleanText = text;
                        if (cleanText.charCodeAt(0) === 0xFEFF) {
                            cleanText = cleanText.slice(1);
                        }
                        cleanText = cleanText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                        try {
                            const errorData = JSON.parse(cleanText);
                            throw new Error(`HTTP error! status: ${response.status}, errors: ${JSON.stringify(errorData)}`);
                        } catch (e) {
                            throw new Error(`HTTP error! status: ${response.status}, response: ${cleanText}`);
                        }
                    });
                }
                return response.text();
            })
            .then(text => {
                console.log('Send bulk response text:', text);
                // Remove BOM and any other invalid characters
                let cleanText = text;
                
                // Remove ALL possible BOM characters
                cleanText = cleanText.replace(/^\uFEFF/, ''); // Unicode BOM
                cleanText = cleanText.replace(/^\xEF\xBB\xBF/, ''); // UTF-8 BOM
                cleanText = cleanText.replace(/^\u200B/, ''); // Zero-width space
                cleanText = cleanText.replace(/^\u2060/, ''); // Word joiner
                
                // Remove any other BOM characters at start
                while (cleanText.length > 0 && (cleanText.charCodeAt(0) === 0xFEFF || 
                       cleanText.charCodeAt(0) === 0xBB || 
                       cleanText.charCodeAt(0) === 0xEF)) {
                    cleanText = cleanText.slice(1);
                    console.log('Removed BOM character from send bulk response');
                }
                
                // Remove any other invalid characters
                cleanText = cleanText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                
                console.log('Send bulk cleaned text:', cleanText);
                return JSON.parse(cleanText);
            })
            .then(data => {
                if (data.success) {
                    hideSendModal();
                    alert(`Uspešno poslato ${data.messages_sent} poruka!`);
                    location.reload();
                } else {
                    if (data.errors) {
                        let errorMessages = '';
                        for (const field in data.errors) {
                            errorMessages += field + ': ' + data.errors[field].join(', ') + '\n';
                        }
                        alert('Greške pri slanju:\n' + errorMessages);
                    } else {
                        alert('Greška pri slanju poruka');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Greška pri slanju poruka: ' + error.message);
            });
        });

        document.getElementById('statusForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const messageId = formData.get('message_id');
            const data = {
                status: formData.get('status')
            };
            
            fetch(`/admin/messages/${messageId}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-HTTP-Method-Override': 'PUT'
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.text();
            })
            .then(text => {
                console.log('Status update response text:', text);
                // Remove BOM and any other invalid characters
                let cleanText = text;
                
                // Remove ALL possible BOM characters
                cleanText = cleanText.replace(/^\uFEFF/, ''); // Unicode BOM
                cleanText = cleanText.replace(/^\xEF\xBB\xBF/, ''); // UTF-8 BOM
                cleanText = cleanText.replace(/^\u200B/, ''); // Zero-width space
                cleanText = cleanText.replace(/^\u2060/, ''); // Word joiner
                
                // Remove any other BOM characters at start
                while (cleanText.length > 0 && (cleanText.charCodeAt(0) === 0xFEFF || 
                       cleanText.charCodeAt(0) === 0xBB || 
                       cleanText.charCodeAt(0) === 0xEF)) {
                    cleanText = cleanText.slice(1);
                    console.log('Removed BOM character from status update response');
                }
                
                // Remove any other invalid characters
                cleanText = cleanText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                
                console.log('Status update cleaned text:', cleanText);
                return JSON.parse(cleanText);
            })
            .then(data => {
                if (data.success) {
                    hideStatusModal();
                    location.reload();
                } else {
                    if (data.errors) {
                        let errorMessages = '';
                        for (const field in data.errors) {
                            errorMessages += field + ': ' + data.errors[field].join(', ') + '\n';
                        }
                        alert('Greške pri čuvanju:\n' + errorMessages);
                    } else {
                        alert('Greška pri čuvanju statusa');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Greška pri čuvanju statusa: ' + error.message);
            });
        });
    </script>
    
    <!-- Auto-refresh statusa svakih 5 sekundi -->
    <script>
        function refreshStatus() {
            const statusCells = document.querySelectorAll('[data-message-id]');
            
            statusCells.forEach(cell => {
                const messageId = cell.getAttribute('data-message-id');
                
                fetch(`/api/messages/${messageId}/status`)
                    .then(response => response.json())
                    .then(data => {
                        const currentStatus = cell.textContent.trim();
                        const newStatusText = getStatusText(data.status);
                        
                        if (newStatusText !== currentStatus) {
                            cell.textContent = newStatusText;
                            cell.className = getStatusClass(data.status);
                            
                            // Ako je status promenjen na 'sent' ili 'delivered', dodajemo vizuelni efekat
                            if (data.status === 'sent' || data.status === 'delivered') {
                                cell.classList.add('bg-green-100', 'text-green-800', 'font-semibold');
                                setTimeout(() => {
                                    cell.classList.remove('bg-green-100', 'text-green-800', 'font-semibold');
                                }, 2000);
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching status:', error);
                    });
            });
        }
        
        function getStatusText(status) {
            switch(status) {
                case 'sent': return 'Poslata';
                case 'delivered': return 'Isporučena';
                case 'failed': return 'Neuspešna';
                case 'queued': return 'U redu';
                case 'pending': return 'Na čekanju';
                default: return status;
            }
        }
        
        function getStatusClass(status) {
            switch(status) {
                case 'sent': return 'px-3 py-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800';
                case 'delivered': return 'px-3 py-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800';
                case 'failed': return 'px-3 py-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800';
                case 'queued': return 'px-3 py-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800';
                case 'pending': return 'px-3 py-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800';
                default: return 'px-3 py-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800';
            }
        }
        
        // Osvežavaj status svakih 5 sekundi
        setInterval(refreshStatus, 5000);
        
        // Prikaži indikator da je auto-refresh aktivan
        document.addEventListener('DOMContentLoaded', function() {
            const header = document.querySelector('h1');
            if (header) {
                const indicator = document.createElement('span');
                indicator.className = 'ml-2 text-xs bg-green-500 text-white px-2 py-1 rounded-full';
                indicator.textContent = 'Auto-refresh';
                header.appendChild(indicator);
            }
        });
    </script>
</body>
</html>
