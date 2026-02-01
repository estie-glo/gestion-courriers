<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestion des Courriers
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between mb-4">
                        <h3 class="text-lg font-semibold">Liste des courriers</h3>
                        <a href="{{ route('courriers.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                            Nouveau courrier
                        </a>
                    </div>

                    @if($courriers->count() > 0)

                    <div class="mb-4 flex gap-4">
    <form method="GET" action="{{ route('courriers.index') }}" class="flex gap-2">
        <select name="type" class="border-gray-300 rounded-md shadow-sm">
            <option value="">Tous les types</option>
            <option value="entrant" {{ request('type') === 'entrant' ? 'selected' : '' }}>Entrants</option>
            <option value="sortant" {{ request('type') === 'sortant' ? 'selected' : '' }}>Sortants</option>
        </select>
        
        <select name="statut" class="border-gray-300 rounded-md shadow-sm">
            <option value="">Tous les statuts</option>
            <option value="reçu" {{ request('statut') === 'reçu' ? 'selected' : '' }}>Reçu</option>
            <option value="en cours" {{ request('statut') === 'en cours' ? 'selected' : '' }}>En cours</option>
            <option value="traité" {{ request('statut') === 'traité' ? 'selected' : '' }}>Traité</option>
            <option value="archivé" {{ request('statut') === 'archivé' ? 'selected' : '' }}>Archivé</option>
        </select>
        
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
            Filtrer
        </button>
        
        <a href="{{ route('courriers.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
            Réinitialiser
        </a>
    </form>
</div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                               <thead class="bg-gray-50">
    <tr>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Référence</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Objet</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expéditeur/Dest.</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
    </tr>
</thead>
                              <tbody class="bg-white divide-y divide-gray-200">
    @foreach($courriers as $courrier)
    <tr>
        <td class="px-6 py-4 whitespace-nowrap">{{ $courrier->reference }}</td>
        <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 py-1 text-xs rounded {{ $courrier->type === 'entrant' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                {{ ucfirst($courrier->type) }}
            </span>
        </td>
        <td class="px-6 py-4">{{ $courrier->objet }}</td>
        
        <!-- NOUVELLE COLONNE : Expéditeur/Destinataire -->
        <td class="px-6 py-4">
            @if($courrier->type === 'entrant')
                <span class="text-sm text-gray-600">De: {{ $courrier->expediteur }}</span>
            @else
                <span class="text-sm text-gray-600">À: {{ $courrier->destinataire }}</span>
            @endif
        </td>
        
        <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2 py-1 text-xs rounded {{ $courrier->statut === 'traité' ? 'bg-green-100 text-green-800' : 'bg-gray-100' }}">
                {{ ucfirst($courrier->statut) }}
            </span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">{{ $courrier->date_courrier->format('d/m/Y') }}</td>
        <td class="px-6 py-4 whitespace-nowrap">
            <a href="{{ route('courriers.show', $courrier) }}" class="text-indigo-600 hover:text-indigo-900">Voir</a>
        </td>
    </tr>
    @endforeach
</tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $courriers->links() }}
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">Aucun courrier enregistré</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>