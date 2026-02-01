<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Nouveau Courrier') }}
            </h2>
            <a href="{{ route('courriers.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                ← Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if ($errors->any())
                        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded-lg p-4">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('courriers.store') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Type de courrier -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Type de courrier *</label>
                            <div class="flex gap-4">
                                <label class="flex items-center">
                                    <input type="radio" name="type" value="entrant" class="mr-2" required checked onchange="toggleFields()">
                                    <span class="text-sm">Courrier Entrant</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="type" value="sortant" class="mr-2" required onchange="toggleFields()">
                                    <span class="text-sm">Courrier Sortant</span>
                                </label>
                            </div>
                        </div>

                        <!-- Objet -->
                        <div class="mb-4">
                            <label for="objet" class="block text-sm font-medium text-gray-700 mb-1">Objet *</label>
                            <input type="text" name="objet" id="objet" value="{{ old('objet') }}" 
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>

                        <!-- Contenu -->
                        <div class="mb-4">
                            <label for="contenu" class="block text-sm font-medium text-gray-700 mb-1">Contenu</label>
                            <textarea name="contenu" id="contenu" rows="4" 
                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('contenu') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <!-- Date du courrier -->
                            <div>
                                <label for="date_courrier" class="block text-sm font-medium text-gray-700 mb-1">Date du courrier *</label>
                                <input type="date" name="date_courrier" id="date_courrier" value="{{ old('date_courrier', date('Y-m-d')) }}" 
                                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>

                            <!-- Priorité -->
                            <div>
                                <label for="priorite" class="block text-sm font-medium text-gray-700 mb-1">Priorité *</label>
                                <select name="priorite" id="priorite" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="normale" {{ old('priorite') == 'normale' ? 'selected' : '' }}>Normale</option>
                                    <option value="urgente" {{ old('priorite') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                                    <option value="très urgente" {{ old('priorite') == 'très urgente' ? 'selected' : '' }}>Très Urgente</option>
                                </select>
                            </div>
                        </div>

                        <!-- CHAMPS COURRIER ENTRANT -->
                        <div id="champs-entrant" class="border-t pt-4 mb-4">
                            <h3 class="text-lg font-semibold mb-3 text-indigo-600">Informations Courrier Entrant</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="expediteur" class="block text-sm font-medium text-gray-700 mb-1">Expéditeur *</label>
                                    <input type="text" name="expediteur" id="expediteur" value="{{ old('expediteur') }}" 
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                                <div>
                                    <label for="expediteur_adresse" class="block text-sm font-medium text-gray-700 mb-1">Adresse expéditeur</label>
                                    <input type="text" name="expediteur_adresse" id="expediteur_adresse" value="{{ old('expediteur_adresse') }}" 
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="date_reception" class="block text-sm font-medium text-gray-700 mb-1">Date de réception *</label>
                                    <input type="date" name="date_reception" id="date_reception" value="{{ old('date_reception', date('Y-m-d')) }}" 
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                                <div>
                                    <label for="service_destinataire_id" class="block text-sm font-medium text-gray-700 mb-1">Service destinataire *</label>
                                    <select name="service_destinataire_id" id="service_destinataire_id" 
                                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">-- Sélectionnez un service --</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}" {{ old('service_destinataire_id') == $service->id ? 'selected' : '' }}>
                                                {{ $service->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- CHAMPS COURRIER SORTANT -->
                        <div id="champs-sortant" class="border-t pt-4 mb-4 hidden">
                            <h3 class="text-lg font-semibold mb-3 text-green-600">Informations Courrier Sortant</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="destinataire" class="block text-sm font-medium text-gray-700 mb-1">Destinataire *</label>
                                    <input type="text" name="destinataire" id="destinataire" value="{{ old('destinataire') }}" 
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                                <div>
                                    <label for="destinataire_adresse" class="block text-sm font-medium text-gray-700 mb-1">Adresse destinataire</label>
                                    <input type="text" name="destinataire_adresse" id="destinataire_adresse" value="{{ old('destinataire_adresse') }}" 
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="date_envoi" class="block text-sm font-medium text-gray-700 mb-1">Date d'envoi *</label>
                                    <input type="date" name="date_envoi" id="date_envoi" value="{{ old('date_envoi', date('Y-m-d')) }}" 
                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                                <div>
                                    <label for="service_emetteur_id" class="block text-sm font-medium text-gray-700 mb-1">Service émetteur *</label>
                                    <select name="service_emetteur_id" id="service_emetteur_id" 
                                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">-- Sélectionnez un service --</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}" {{ old('service_emetteur_id') == $service->id ? 'selected' : '' }}>
                                                {{ $service->nom }}
                                                
                    
                                                
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Date d'échéance et Observation -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 border-t pt-4">
                            <div>
                                <label for="date_echeance" class="block text-sm font-medium text-gray-700 mb-1">Date d'échéance</label>
                                <input type="date" name="date_echeance" id="date_echeance" value="{{ old('date_echeance') }}" 
                                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="observation" class="block text-sm font-medium text-gray-700 mb-1">Observations</label>
                            <textarea name="observation" id="observation" rows="3" 
                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('observation') }}</textarea>
                        </div>

                        <!-- Pièces jointes -->
                        <div class="mb-6 border-t pt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pièces jointes (PDF, Images, Word - Max 10MB chacun)</label>
                            <input type="file" name="pieces_jointes[]" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" 
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="text-xs text-gray-500 mt-1">Vous pouvez sélectionner plusieurs fichiers</p>
                        </div>

                        <!-- Boutons -->
                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('courriers.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                                Annuler
                            </a>
                            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Enregistrer le courrier
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleFields() {
            const type = document.querySelector('input[name="type"]:checked').value;
            const champsEntrant = document.getElementById('champs-entrant');
            const champsSortant = document.getElementById('champs-sortant');

            if (type === 'entrant') {
                champsEntrant.classList.remove('hidden');
                champsSortant.classList.add('hidden');
                
                // Required fields pour entrant
                document.getElementById('expediteur').required = true;
                document.getElementById('date_reception').required = true;
                document.getElementById('service_destinataire_id').required = true;
                
                // Pas required pour sortant
                document.getElementById('destinataire').required = false;
                document.getElementById('date_envoi').required = false;
                document.getElementById('service_emetteur_id').required = false;
            } else {
                champsEntrant.classList.add('hidden');
                champsSortant.classList.remove('hidden');
                
                // Pas required pour entrant
                document.getElementById('expediteur').required = false;
                document.getElementById('date_reception').required = false;
                document.getElementById('service_destinataire_id').required = false;
                
                // Required fields pour sortant
                document.getElementById('destinataire').required = true;
                document.getElementById('date_envoi').required = true;
                document.getElementById('service_emetteur_id').required = true;
            }
        }

        // Initialiser au chargement
        document.addEventListener('DOMContentLoaded', toggleFields);
    </script>
</x-app-layout>