<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(Auth::user()->role ?? false)
                        <h3 class="text-2xl font-bold mb-4">Bienvenue, {{ Auth::user()->full_name }} ! 👋</h3>
                        <p class="mb-2"><strong>Email :</strong> {{ Auth::user()->email }}</p>
                        <p class="mb-2"><strong>Rôle :</strong> {{ Auth::user()->role->nom }}</p>
                        <p class="mb-4"><strong>Service :</strong> {{ Auth::user()->service->nom ?? 'Aucun' }}</p>
                    @else
                        <h3 class="text-2xl font-bold mb-4">Bienvenue, {{ Auth::user()->name }} ! 👋</h3>
                        <p class="mb-2"><strong>Email :</strong> {{ Auth::user()->email }}</p>
                    @endif
                    
                    <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded">
                        <p class="text-green-800 font-semibold">✅ L'authentification fonctionne parfaitement !</p>
                        @if(Auth::user()->role ?? false)
                            <p class="text-sm text-green-600 mt-2">
                                Vous êtes connecté en tant que <strong>{{ Auth::user()->role->nom }}</strong>
                            </p>
                        @else
                            <p class="text-sm text-green-600 mt-2">
                                Continuez avec <code class="bg-green-100 px-2 py-1 rounded">feature/roles</code> pour ajouter les rôles.
                            </p>
                        @endif
                    </div>

                    @if(Auth::user()->role ?? false)
                        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-blue-600">Courriers reçus</p>
                                        <p class="text-2xl font-bold text-blue-900">0</p>
                                    </div>
                                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"></path>
                                    </svg>
                                </div>
                            </div>

                            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-yellow-600">En cours</p>
                                        <p class="text-2xl font-bold text-yellow-900">0</p>
                                    </div>
                                    <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>

                            <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-green-600">Traités</p>
                                        <p class="text-2xl font-bold text-green-900">0</p>
                                    </div>
                                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>