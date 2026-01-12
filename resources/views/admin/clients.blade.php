<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Klijenti - SMS Campaigner</title>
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
                        <a href="/admin/clients" class="flex items-center px-4 py-2 text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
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
                        <h1 class="text-2xl font-bold text-gray-900">Klijenti</h1>
                        <div class="flex space-x-3">
                            <button onclick="showCreateModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                Novi Klijent
                            </button>
                            <button onclick="showImportModal()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                Importuj Klijente
                            </button>
                        </div>
                    </div>

                <!-- Clients Table -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Naziv</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telefon</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Akcije</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($clients as $client)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $client->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $client->phone }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $client->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($client->active)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktivan</span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Neaktivan</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="editClient({{ $client->id }})" class="text-indigo-600 hover:text-indigo-900 mr-3">Izmeni</button>
                                        <button onclick="deleteClient({{ $client->id }})" class="text-red-600 hover:text-red-900">Obriši</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                        Nema klijenata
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
    <div id="clientModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900" id="modalTitle">Novi Klijent</h3>
                <form id="clientForm" class="mt-4 space-y-4">
                    @csrf
                    <input type="hidden" id="clientId" name="id">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Naziv klijenta</label>
                        <input type="text" id="clientName" name="name" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Telefon</label>
                        <input type="text" id="clientPhone" name="phone" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="clientEmail" name="email"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pozivni broj države</label>
                        <input type="text" id="clientCountryCode" name="country_code" placeholder="npr. RS"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" id="clientActive" name="active" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Aktivan</span>
                        </label>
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

    <!-- Import Modal -->
    <div id="importModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900">Importuj Klijente</h3>
                <form id="importForm" class="mt-4 space-y-4" action="/admin/clients/import" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">CSV ili Excel fajl</label>
                        <input type="file" name="file" accept=".csv,.xlsx,.xls" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div class="text-sm text-gray-600 mb-4">
                        <p class="font-medium">Format CSV fajla:</p>
                        <p>name,phone,email,country_code,active</p>
                        <p class="text-xs">Primer: "Pera Perić","+38161234567","pera@example.com","RS",1</p>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="hideImportModal()" class="bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded-md text-sm font-medium">
                            Otkaži
                        </button>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            Importuj
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showCreateModal() {
            document.getElementById('modalTitle').textContent = 'Novi Klijent';
            document.getElementById('clientForm').reset();
            document.getElementById('clientId').value = '';
            document.getElementById('clientModal').classList.remove('hidden');
        }

        function showImportModal() {
            document.getElementById('importModal').classList.remove('hidden');
        }

        function hideModal() {
            document.getElementById('clientModal').classList.add('hidden');
        }

        function hideImportModal() {
            document.getElementById('importModal').classList.add('hidden');
        }

        function editClient(id) {
            fetch(`/admin/clients/${id}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.text();
                })
                .then(text => {
                    console.log('Edit response text:', text);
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
                        console.log('Removed BOM character from edit response');
                    }
                    
                    // Remove any other invalid characters
                    cleanText = cleanText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                    
                    console.log('Edit cleaned text:', cleanText);
                    return JSON.parse(cleanText);
                })
                .then(data => {
                    console.log('Parsed edit data:', data);
                    if (data.error) {
                        throw new Error(data.error);
                    }
                    const client = data.data ? data.data.client : data.client;
                    console.log('Client data:', client);
                    document.getElementById('modalTitle').textContent = 'Izmeni Klijenta';
                    document.getElementById('clientId').value = client.id;
                    document.getElementById('clientName').value = client.name;
                    document.getElementById('clientPhone').value = client.phone;
                    document.getElementById('clientEmail').value = client.email || '';
                    document.getElementById('clientCountryCode').value = client.country_code || '';
                    document.getElementById('clientActive').checked = client.active;
                    document.getElementById('clientModal').classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Greška pri učitavanju klijenta: ' + error.message);
                });
        }

        function deleteClient(id) {
            console.log('deleteClient called with id:', id);
            
            if (!confirm('Da li ste sigurni da želite da obrišete ovog klijenta?')) {
                return;
            }
            
            console.log('Sending DELETE request to:', `/admin/clients/${id}`);
            
            fetch(`/admin/clients/${id}`, {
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
                console.log('Response text:', text);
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
                    console.log('Removed BOM character');
                }
                
                // Remove any other invalid characters
                cleanText = cleanText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                
                console.log('Cleaned text:', cleanText);
                console.log('First 5 chars:', cleanText.substring(0, 5));
                
                return JSON.parse(cleanText);
            })
            .then(data => {
                console.log('Parsed data:', data);
                if (data.success) {
                    location.reload();
                } else {
                    alert('Greška pri brisanju klijenta');
                }
            })
            .catch(error => {
                console.error('JSON.parse error:', error);
                console.error('This might be a BOM issue in the response');
                alert('Greška pri brisanju klijenta: ' + error.message);
            });
        }

        document.getElementById('clientForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const clientId = document.getElementById('clientId').value;
            const url = clientId ? `/admin/clients/${clientId}` : '/admin/clients';
            const method = clientId ? 'PUT' : 'POST';
            
            const data = {
                name: formData.get('name'),
                phone: formData.get('phone'),
                email: formData.get('email'),
                country_code: formData.get('country_code'),
                active: formData.has('active') ? 1 : 0
            };
            
            console.log('Sending data:', data);
            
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
                console.log('Form submit response text:', text);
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
                    console.log('Removed BOM character from form submit response');
                }
                
                // Remove any other invalid characters
                cleanText = cleanText.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
                
                console.log('Form submit cleaned text:', cleanText);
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
                        alert('Greška pri čuvanju klijenta');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Greška pri čuvanju klijenta: ' + error.message);
            });
        });
    </script>
</body>
</html>
