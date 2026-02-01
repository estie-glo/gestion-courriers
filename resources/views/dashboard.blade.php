<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Message de bienvenue -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">
                        Bienvenue, {{ Auth::user()->full_name ?? Auth::user()->name }} ! 👋
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <span class="font-semibold">Email :</span> {{ Auth::user()->email }}
                        </div>
                        <div>
                            <span class="font-semibold">Rôle :</span> 
                            <span class="px-2 py-1 bg-indigo-100 text-indigo-800 rounded">
                                {{ Auth::user()->role->nom ?? 'N/A' }}
                            </span>
                        </div>
                        <div>
                            <span class="font-semibold">Service :</span> {{ Auth::user()->service->nom ?? 'Aucun' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- ADMIN -->
            @if(Auth::user()->isAdmin())
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Total Courriers</p>
                                <p class="text-3xl font-bold text-indigo-600">{{ \App\Models\Courrier::count() }}</p>
                            </div>
                            <svg class="w-12 h-12 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">En cours</p>
                                <p class="text-3xl font-bold text-yellow-600">{{ \App\Models\Courrier::where('statut', 'en cours')->count() }}</p>
                            </div>
                            <svg class="w-12 h-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Utilisateurs</p>
                                <p class="text-3xl font-bold text-green-600">{{ \App\Models\User::count() }}</p>
                            </div>
                            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Services</p>
                                <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Service::count() }}</p>
                            </div>
                            <svg class="w-12 h-12 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">Accès rapides</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="{{ route('courriers.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-semibold text-indigo-600">📬 Gestion des courriers</h4>
                            <p class="text-sm text-gray-600">Voir tous les courriers</p>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-semibold text-green-600">👥 Gestion utilisateurs</h4>
                            <p class="text-sm text-gray-600">Gérer les comptes</p>
                        </a>
                        <a href="{{ route('admin.services.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-semibold text-purple-600">🏢 Gestion services</h4>
                            <p class="text-sm text-gray-600">Gérer les services</p>
                        </a>
                    </div>
                </div>
            @endif

            <!-- SECRÉTARIAT -->
            @if(Auth::user()->isSecretariat())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Courriers reçus</p>
                                <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Courrier::where('statut', 'reçu')->count() }}</p>
                            </div>
                            <svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">En cours</p>
                                <p class="text-3xl font-bold text-yellow-600">{{ \App\Models\Courrier::where('statut', 'en cours')->count() }}</p>
                            </div>
                            <svg class="w-12 h-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Traités</p>
                                <p class="text-3xl font-bold text-green-600">{{ \App\Models\Courrier::where('statut', 'traité')->count() }}</p>
                            </div>
                            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">Actions rapides</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="{{ route('courriers.create') }}" class="block p-4 border-2 border-indigo-500 rounded-lg hover:bg-indigo-50 text-center">
                            <h4 class="font-semibold text-indigo-600 text-lg">➕ Nouveau courrier</h4>
                            <p class="text-sm text-gray-600">Enregistrer un courrier</p>
                        </a>
                        <a href="{{ route('courriers.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-semibold text-gray-800">📋 Liste des courriers</h4>
                            <p class="text-sm text-gray-600">Voir tous les courriers</p>
                        </a>
                    </div>
                </div>
            @endif

            <!-- RESPONSABLE -->
            @if(Auth::user()->isResponsable())
                @php
                    $serviceId = Auth::user()->service_id;
                    $courriersService = \App\Models\Courrier::where('service_destinataire_id', $serviceId)->count();
                    $courriersEnCours = \App\Models\Courrier::where('service_destinataire_id', $serviceId)->where('statut', 'en cours')->count();
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Courriers mon service</p>
                                <p class="text-3xl font-bold text-blue-600">{{ $courriersService }}</p>
                            </div>
                            <svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">En cours</p>
                                <p class="text-3xl font-bold text-yellow-600">{{ $courriersEnCours }}</p>
                            </div>
                            <svg class="w-12 h-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Membres équipe</p>
                                <p class="text-3xl font-bold text-green-600">{{ \App\Models\User::where('service_id', $serviceId)->count() }}</p>
                            </div>
                            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">Gestion de votre service</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="{{ route('courriers.index') }}" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-semibold text-indigo-600">📬 Courriers du service</h4>
                            <p class="text-sm text-gray-600">Gérer les courriers</p>
                        </a>
                        <a href="#" class="block p-4 border rounded-lg hover:bg-gray-50">
                            <h4 class="font-semibold text-green-600">👥 Mon équipe</h4>
                            <p class="text-sm text-gray-600">Voir les agents</p>
                        </a>
                    </div>
                </div>
            @endif

            <!-- AGENT -->
            @if(Auth::user()->role && Auth::user()->role->nom === 'Agent')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Mes courriers</p>
                                <p class="text-3xl font-bold text-blue-600">0</p>
                            </div>
                            <svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">En attente</p>
                                <p class="text-3xl font-bold text-yellow-600">0</p>
                            </div>
                            <svg class="w-12 h-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">Mes tâches</h3>
                    <p class="text-gray-600">Aucun courrier affecté pour le moment</p>
                </div>
            @endif
        </div>
    </div>


    <div class="bg-white p-6 rounded-lg shadow">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-600">Courriers sortants</p>
            <p class="text-3xl font-bold text-green-600">{{ \App\Models\Courrier::where('type', 'sortant')->count() }}</p>
        </div>
        <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
        </svg>
    </div>
</div>
</x-app-layout>