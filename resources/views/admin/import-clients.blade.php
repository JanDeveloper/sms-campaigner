<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import Klijenata</title>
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
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                Odjava
                            </button>
                        </form>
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
                        <a href="/admin" class="flex items-center px-4 py-2 text-gray-700 rounded-md hover:bg-gray-100">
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
                        <a href="/admin/messages" class="flex items-center px-4 py-2 text-gray-700 rounded-md hover:bg-gray-100">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            Poruke
                        </a>
                        <a href="/admin/clients/import" class="flex items-center px-4 py-2 text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-4 4h1a4 4 0 011-8v-2a4 4 0 01-4-4H7a4 4 0 00-4-4v2a4 4 0 01-4 4h8a4 4 0 011-8v6a4 4 0 01-4 4z"></path>
                            </svg>
                            Import Klijenata
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <main class="flex-1 p-6">
                <div class="mb-6">
                    <div class="flex justify-between items-center">
                        <h1 class="text-2xl font-bold text-gray-900">Import Klijenata</h1>
                        <a href="/admin/clients" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            Nazad na Klijente
                        </a>
                    </div>
                </div>

                <!-- Import Form -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <form id="importForm" action="{{ route('clients.import.submit') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Izaberite CSV fajl
                                </label>
                                <input type="file" name="file" accept=".csv" required
                                       class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md p-3 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <div class="mb-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Format CSV fajla:</h3>
                                <div class="bg-gray-50 p-4 rounded-md">
                                    <p class="text-sm text-gray-600 mb-2">
                                        <strong>Format:</strong> name,phone,email,country_code,active
                                    </p>
                                    <p class="text-sm text-gray-600 mb-2">
                                        <strong>Primer:</strong> "Pera Perić","+38161234567","pera@example.com","RS",1
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <strong>Napomena:</strong> Prva reda je header, ostali redovi su podaci.
                                    </p>
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-md text-sm font-medium">
                                    Importuj Klijente
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Export Section -->
                <div class="bg-white shadow rounded-lg mt-6">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Export Klijenata</h3>
                        <p class="text-sm text-gray-600 mb-4">
                            Exportujte sve klijente u CSV formatu.
                        </p>
                        <div class="flex justify-end">
                            <a href="{{ route('clients.export') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md text-sm font-medium">
                                Exportuj Klijente (CSV)
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        document.getElementById('importForm').addEventListener('submit', function(e) {
            console.log('Form submitted');
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Učitavanje...';
        });
    </script>
</body>
</html>
