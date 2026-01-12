<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Grupe - SMS Campaigner</title>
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
                        <a href="/admin/groups" class="flex items-center px-4 py-2 text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Grupe
                        </a>
                        <a href="/admin/messages" class="flex items-center px-4 py-2 text-gray-700 rounded-md hover:bg-gray-100">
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
                        <h1 class="text-2xl font-bold text-gray-900">Grupe Klijenata</h1>
                        <button onclick="showCreateModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            Nova Grupa
                        </button>
                    </div>
                </div>

                <!-- Groups Table -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Naziv Grupe</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Opis</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Broj Klijenata</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Akcije</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($groups as $group)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $group->name }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">{{ $group->description ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $group->clients_count }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="editGroup({{ $group->id }})" class="text-indigo-600 hover:text-indigo-900 mr-3">Izmeni</button>
                                        <button onclick="manageClients({{ $group->id }})" class="text-green-600 hover:text-green-900 mr-3">Klijenti</button>
                                        <button onclick="deleteGroup({{ $group->id }})" class="text-red-600 hover:text-red-900">Obriši</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                        Nema grupa
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Create/Edit Modal -->
    <div id="groupModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900" id="modalTitle">Nova Grupa</h3>
                <form id="groupForm" class="mt-4 space-y-4">
                    @csrf
                    <input type="hidden" id="groupId" name="id">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Naziv grupe</label>
                        <input type="text" id="groupName" name="name" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Opis</label>
                        <textarea id="groupDescription" name="description" rows="3"
                                  class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="hideModal()" class="bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded-md text-sm font-medium">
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

    <!-- Manage Clients Modal -->
    <div id="manageClientsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-10 mx-auto p-5 border w-4/5 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900" id="manageModalTitle">Upravljanje Klijentima</h3>
                <div class="mt-4">
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Available Clients -->
                        <div>
                            <h4 class="text-md font-medium text-gray-800 mb-2">Dostupni Klijenti</h4>
                            <div class="border rounded-md p-2 h-64 overflow-y-auto">
                                <div id="availableClients" class="space-y-2">
                                    <!-- Will be populated by JavaScript -->
                                </div>
                            </div>
                        </div>
                        
                        <!-- Group Clients -->
                        <div>
                            <h4 class="text-md font-medium text-gray-800 mb-2">Klijenti u Grupi</h4>
                            <div class="border rounded-md p-2 h-64 overflow-y-auto">
                                <div id="groupClients" class="space-y-2">
                                    <!-- Will be populated by JavaScript -->
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-4">
                        <button type="button" onclick="hideManageModal()" class="bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded-md text-sm font-medium">
                            Zatvori
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showCreateModal() {
            document.getElementById('modalTitle').textContent = 'Nova Grupa';
            document.getElementById('groupForm').reset();
            document.getElementById('groupId').value = '';
            document.getElementById('groupModal').classList.remove('hidden');
        }

        function hideModal() {
            document.getElementById('groupModal').classList.add('hidden');
        }

        function hideManageModal() {
            // Update client count when closing modal
            const groupClientsDiv = document.getElementById('groupClients');
            if (groupClientsDiv) {
                const clientDivs = groupClientsDiv.querySelectorAll('div.flex.items-center');
                const currentCount = clientDivs.length;
                console.log('Closing modal - updating client count to:', currentCount);
                
                // Find which group is currently being managed
                const modalTitle = document.getElementById('manageModalTitle').textContent;
                const groupMatch = modalTitle.match(/Upravljanje Klijentima: (.+)/);
                if (groupMatch) {
                    const groupName = groupMatch[1];
                    // Find the group row by name
                    const rows = document.querySelectorAll('tbody tr');
                    rows.forEach((row, index) => {
                        const nameCell = row.querySelector('td:nth-child(1) div');
                        if (nameCell && nameCell.textContent.trim() === groupName) {
                            const countCell = row.querySelector('td:nth-child(3) div');
                            if (countCell) {
                                const newDiv = document.createElement('div');
                                newDiv.className = 'text-sm text-gray-900';
                                newDiv.textContent = currentCount;
                                countCell.parentNode.replaceChild(newDiv, countCell);
                                console.log('Updated client count on modal close:', currentCount);
                                return;
                            }
                        }
                    });
                }
            }
            
            document.getElementById('manageClientsModal').classList.add('hidden');
        }

        function editGroup(id) {
            console.log('Editing group with ID:', id);
            fetch(`/admin/groups/${id}`)
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.text();
                })
                .then(text => {
                    console.log('Group edit response text:', text);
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
                        console.log('Removed BOM character from group edit response');
                    }
                    
                    // Remove any other invalid characters
                    cleanText = cleanText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                    
                    console.log('Group edit cleaned text:', cleanText);
                    return JSON.parse(cleanText);
                })
                .then(data => {
                    console.log('Parsed group data:', data);
                    if (data.error) {
                        throw new Error(data.error);
                    }
                    const group = data.data ? data.data.group : data.group;
                    console.log('Group data:', group);
                    document.getElementById('modalTitle').textContent = 'Izmeni Grupu';
                    document.getElementById('groupId').value = group.id;
                    document.getElementById('groupName').value = group.name;
                    document.getElementById('groupDescription').value = group.description || '';
                    document.getElementById('groupModal').classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Greška pri učitavanju grupe: ' + error.message);
                });
        }

        function deleteGroup(id) {
            console.log('Deleting group with ID:', id);
            if (confirm('Da li ste sigurni da želite da obrišete ovu grupu?')) {
                fetch(`/admin/groups/${id}`, {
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
                    console.log('Group delete response text:', text);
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
                        console.log('Removed BOM character from group delete response');
                    }
                    
                    // Remove any other invalid characters
                    cleanText = cleanText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                    
                    console.log('Group delete cleaned text:', cleanText);
                    return JSON.parse(cleanText);
                })
                .then(data => {
                    console.log('Parsed group delete data:', data);
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Greška pri brisanju grupe');
                    }
                })
                .catch(error => {
                    console.error('JSON.parse error:', error);
                    console.error('This might be a BOM issue in response');
                    alert('Greška pri brisanju grupe: ' + error.message);
                });
            }
        }

        function updateClientCount(groupId, newCount) {
            console.log('Updating client count for group', groupId, 'to', newCount);
            // Find the row for this group and update the client count
            const rows = document.querySelectorAll('tbody tr');
            console.log('Found rows:', rows.length);
            
            rows.forEach((row, index) => {
                // Try multiple ways to find the right row
                const manageButton = row.querySelector(`button[onclick*="manageClients(${groupId})"]`);
                const editButton = row.querySelector(`button[onclick*="editGroup(${groupId})"]`);
                
                if (manageButton || editButton) {
                    console.log('Found matching row at index', index);
                    const countCell = row.querySelector('td:nth-child(3) div');
                    console.log('Count cell element:', countCell);
                    if (countCell) {
                        console.log('Current count textContent:', countCell.textContent);
                        console.log('Current count innerHTML:', countCell.innerHTML);
                        console.log('Current count innerText:', countCell.innerText);
                        console.log('Setting new count to:', newCount);
                        
                        // Complete replacement of the div element
                        const newDiv = document.createElement('div');
                        newDiv.className = 'text-sm text-gray-900';
                        newDiv.textContent = newCount;
                        
                        // Replace the old div with the new one
                        countCell.parentNode.replaceChild(newDiv, countCell);
                        
                        console.log('After update - newDiv textContent:', newDiv.textContent);
                        console.log('Updated count successfully');
                        return; // Stop after finding the right row
                    } else {
                        console.log('Count cell not found in row', index);
                        console.log('Row HTML:', row.innerHTML);
                    }
                }
            });
        }

        function manageClients(groupId) {
            // Load group and all clients
            Promise.all([
                fetch(`/admin/groups/${groupId}`).then(r => r.text()),
                fetch('/admin/clients/json').then(r => r.text())
            ])
            .then(([groupText, clientsText]) => {
                console.log('Manage clients - group text:', groupText);
                console.log('Manage clients - clients text:', clientsText);
                
                // Clean BOM from both responses
                let cleanGroupText = groupText;
                
                // Remove ALL possible BOM characters from group text
                cleanGroupText = cleanGroupText.replace(/^\uFEFF/, ''); // Unicode BOM
                cleanGroupText = cleanGroupText.replace(/^\xEF\xBB\xBF/, ''); // UTF-8 BOM
                cleanGroupText = cleanGroupText.replace(/^\u200B/, ''); // Zero-width space
                cleanGroupText = cleanGroupText.replace(/^\u2060/, ''); // Word joiner
                
                // Remove any other BOM characters at start
                while (cleanGroupText.length > 0 && (cleanGroupText.charCodeAt(0) === 0xFEFF || 
                       cleanGroupText.charCodeAt(0) === 0xBB || 
                       cleanGroupText.charCodeAt(0) === 0xEF)) {
                    cleanGroupText = cleanGroupText.slice(1);
                    console.log('Removed BOM character from group text in manage clients');
                }
                
                // Remove any other invalid characters
                cleanGroupText = cleanGroupText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                
                let cleanClientsText = clientsText;
                
                // Remove ALL possible BOM characters from clients text
                cleanClientsText = cleanClientsText.replace(/^\uFEFF/, ''); // Unicode BOM
                cleanClientsText = cleanClientsText.replace(/^\xEF\xBB\xBF/, ''); // UTF-8 BOM
                cleanClientsText = cleanClientsText.replace(/^\u200B/, ''); // Zero-width space
                cleanClientsText = cleanClientsText.replace(/^\u2060/, ''); // Word joiner
                
                // Remove any other BOM characters at start
                while (cleanClientsText.length > 0 && (cleanClientsText.charCodeAt(0) === 0xFEFF || 
                       cleanClientsText.charCodeAt(0) === 0xBB || 
                       cleanClientsText.charCodeAt(0) === 0xEF)) {
                    cleanClientsText = cleanClientsText.slice(1);
                    console.log('Removed BOM character from clients text in manage clients');
                }
                
                // Remove any other invalid characters
                cleanClientsText = cleanClientsText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                
                console.log('Cleaned group text:', cleanGroupText);
                console.log('Cleaned clients text:', cleanClientsText);
                
                const groupData = JSON.parse(cleanGroupText);
                const clientsData = JSON.parse(cleanClientsText);
                
                const group = groupData.data ? groupData.data.group : groupData.group;
                const allClients = clientsData.data ? clientsData.data.clients : clientsData.clients;
                
                console.log('Group data:', group);
                console.log('All clients:', allClients);
                
                // Separate clients in group and available clients
                const groupClientIds = group.clients ? group.clients.map(c => c.id) : [];
                const availableClients = allClients ? allClients.filter(c => !groupClientIds.includes(c.id)) : [];
                
                // Populate available clients
                const availableDiv = document.getElementById('availableClients');
                availableDiv.innerHTML = availableClients.map(client => `
                    <div class="flex items-center justify-between p-2 border rounded hover:bg-gray-50">
                        <span>${client.name} (${client.phone})</span>
                        <button onclick="addClientToGroup(${groupId}, ${client.id})" class="text-green-600 hover:text-green-900">
                            Dodaj
                        </button>
                    </div>
                `).join('');
                
                // Populate group clients
                const groupDiv = document.getElementById('groupClients');
                groupDiv.innerHTML = group.clients.map(client => `
                    <div class="flex items-center justify-between p-2 border rounded hover:bg-gray-50">
                        <span>${client.name} (${client.phone})</span>
                        <button onclick="removeClientFromGroup(${groupId}, ${client.id})" class="text-red-600 hover:text-red-900">
                            Ukloni
                        </button>
                    </div>
                `).join('');
                
                document.getElementById('manageModalTitle').textContent = `Upravljanje Klijentima: ${group.name}`;
                document.getElementById('manageClientsModal').classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error in manageClients:', error);
                alert('Greška pri učitavanju klijenata: ' + error.message);
            });
        }

        function addClientToGroup(groupId, clientId) {
            console.log('Adding client', clientId, 'to group', groupId);
            fetch(`/admin/groups/${groupId}/add-clients`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    client_ids: [clientId]
                })
            })
            .then(response => {
                console.log('Add client response status:', response.status);
                return response.text();
            })
            .then(text => {
                console.log('Add client response text:', text);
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
                    console.log('Removed BOM character from add client response');
                }
                
                // Remove any other invalid characters
                cleanText = cleanText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                
                console.log('Add client cleaned text:', cleanText);
                const data = JSON.parse(cleanText);
                
                if (data.success) {
                    console.log('Client added successfully, refreshing modal...');
                    try {
                        manageClients(groupId); // Refresh modal
                        // Update client count in the main table after modal refresh
                        setTimeout(() => {
                            const groupClientsDiv = document.getElementById('groupClients');
                            console.log('Group clients div:', groupClientsDiv);
                            if (groupClientsDiv) {
                                // Count only the client divs, not all children
                                const clientDivs = groupClientsDiv.querySelectorAll('div.flex.items-center');
                                const newCount = clientDivs.length;
                                console.log('New count from modal (client divs only):', newCount);
                                console.log('Calling updateClientCount with groupId:', groupId, 'count:', newCount);
                                updateClientCount(groupId, newCount);
                            } else {
                                console.log('Group clients div not found');
                            }
                        }, 500);
                    } catch (error) {
                        console.error('Error refreshing modal:', error);
                        // Don't close modal on error, just log it
                    }
                } else {
                    alert('Greška pri dodavanju klijenta');
                }
            })
            .catch(error => {
                console.error('JSON.parse error:', error);
                console.error('This might be a BOM issue in add client response');
                alert('Greška pri dodavanju klijenta: ' + error.message);
            });
        }

        function removeClientFromGroup(groupId, clientId) {
            console.log('Removing client', clientId, 'from group', groupId);
            fetch(`/admin/groups/${groupId}/remove-clients`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    client_ids: [clientId]
                })
            })
            .then(response => {
                console.log('Remove client response status:', response.status);
                return response.text();
            })
            .then(text => {
                console.log('Remove client response text:', text);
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
                    console.log('Removed BOM character from remove client response');
                }
                
                // Remove any other invalid characters
                cleanText = cleanText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                
                console.log('Remove client cleaned text:', cleanText);
                const data = JSON.parse(cleanText);
                
                if (data.success) {
                    console.log('Client removed successfully, refreshing modal...');
                    try {
                        manageClients(groupId); // Refresh modal
                        // Update client count in the main table after modal refresh
                        setTimeout(() => {
                            const groupClientsDiv = document.getElementById('groupClients');
                            console.log('Group clients div:', groupClientsDiv);
                            if (groupClientsDiv) {
                                // Count only the client divs, not all children
                                const clientDivs = groupClientsDiv.querySelectorAll('div.flex.items-center');
                                const newCount = clientDivs.length;
                                console.log('New count from modal (client divs only):', newCount);
                                console.log('Calling updateClientCount with groupId:', groupId, 'count:', newCount);
                                updateClientCount(groupId, newCount);
                            } else {
                                console.log('Group clients div not found');
                            }
                        }, 500);
                    } catch (error) {
                        console.error('Error refreshing modal:', error);
                        // Don't close modal on error, just log it
                    }
                } else {
                    alert('Greška pri uklanjanju klijenta');
                }
            })
            .catch(error => {
                console.error('JSON.parse error:', error);
                console.error('This might be a BOM issue in remove client response');
                alert('Greška pri uklanjanju klijenta: ' + error.message);
            });
        }

        document.getElementById('groupForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const groupId = document.getElementById('groupId').value;
            const url = groupId ? `/admin/groups/${groupId}` : '/admin/groups';
            const method = groupId ? 'PUT' : 'POST';
            
            const data = {
                name: formData.get('name'),
                description: formData.get('description')
            };
            
            fetch(url, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-HTTP-Method-Override': method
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
                console.log('Group form submit response text:', text);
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
                    console.log('Removed BOM character from group form submit response');
                }
                
                // Remove any other invalid characters
                cleanText = cleanText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                
                console.log('Group form submit cleaned text:', cleanText);
                return JSON.parse(cleanText);
            })
            .then(data => {
                if (data.success) {
                    hideModal();
                    location.reload();
                } else {
                    if (data.errors) {
                        let errorMessages = '';
                        for (const field in data.errors) {
                            errorMessages += field + ': ' + data.errors[field].join(', ') + '\n';
                        }
                        alert('Greške pri čuvanju:\n' + errorMessages);
                    } else {
                        alert('Greška pri čuvanju grupe');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Greška pri čuvanju grupe: ' + error.message);
            });
        });
    </script>
</body>
</html>
