<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Service;
use App\Models\PieceJointe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class CourrierController extends Controller
{
    public function index(Request $request)
    {
        $query = Courrier::with(['serviceDestinataire', 'serviceEmetteur', 'createur']);

        // Filtres
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $courriers = $query->orderBy('created_at', 'desc')->paginate(15);
        $services = Service::all();

        return view('courriers.index', compact('courriers', 'services'));
    }

    public function create()
    {
        $services = Service::all();
        return view('courriers.create', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:entrant,sortant',
            'objet' => 'required|string|max:255',
            'contenu' => 'nullable|string',
            'date_courrier' => 'required|date',
            'priorite' => 'required|in:normale,urgente,très urgente',
            
            'expediteur' => 'required_if:type,entrant|nullable|string|max:255',
            'expediteur_adresse' => 'nullable|string|max:255',
            'date_reception' => 'required_if:type,entrant|nullable|date',
            'service_destinataire_id' => 'required_if:type,entrant|nullable|exists:services,id',
            
            'destinataire' => 'required_if:type,sortant|nullable|string|max:255',
            'destinataire_adresse' => 'nullable|string|max:255',
            'date_envoi' => 'required_if:type,sortant|nullable|date',
            'service_emetteur_id' => 'required_if:type,sortant|nullable|exists:services,id',
            
            'date_echeance' => 'nullable|date|after:today',
            'observation' => 'nullable|string',
            'pieces_jointes.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        $validated = $request->validate([
    'type' => 'required|in:entrant,sortant',
    'objet' => 'required|string|max:255',
    // ...
    
    // ENTRANT
    'expediteur' => 'required_if:type,entrant|nullable|string|max:255',
    'date_reception' => 'required_if:type,entrant|nullable|date',
    'service_destinataire_id' => 'required_if:type,entrant|nullable|exists:services,id',
    
    // SORTANT ✅
    'destinataire' => 'required_if:type,sortant|nullable|string|max:255',
    'date_envoi' => 'required_if:type,sortant|nullable|date',
    'service_emetteur_id' => 'required_if:type,sortant|nullable|exists:services,id',
    
    'date_echeance' => 'nullable|date|after:today',
    'observation' => 'nullable|string',
    'pieces_jointes.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
]);

        DB::beginTransaction();
        try {
            $validated['reference'] = Courrier::generateReference();
            $validated['created_by'] = Auth::id();

            $courrier = Courrier::create($validated);

            if ($request->hasFile('pieces_jointes')) {
                foreach ($request->file('pieces_jointes') as $file) {
                    $this->uploadPieceJointe($courrier, $file);
                }
            }

            DB::commit();

            return redirect()
                ->route('courriers.show', $courrier)
                ->with('success', 'Courrier créé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function show(Courrier $courrier)
    {
        $courrier->load([
            'serviceDestinataire',
            'serviceEmetteur',
            'createur',
            'piecesJointes.uploadedBy',
        ]);

        return view('courriers.show', compact('courrier'));
    }

    public function edit(Courrier $courrier)
    {
        $services = Service::all();
        return view('courriers.edit', compact('courrier', 'services'));
    }

    public function update(Request $request, Courrier $courrier)
    {
        $validated = $request->validate([
            'objet' => 'required|string|max:255',
            'contenu' => 'nullable|string',
            'priorite' => 'required|in:normale,urgente,très urgente',
            'statut' => 'required|in:reçu,en cours,traité,archivé',
            'observation' => 'nullable|string',
        ]);

        $courrier->update($validated);

        return redirect()
            ->route('courriers.show', $courrier)
            ->with('success', 'Courrier modifié avec succès !');
    }

    public function destroy(Courrier $courrier)
    {
        $courrier->delete();

        return redirect()
            ->route('courriers.index')
            ->with('success', 'Courrier archivé avec succès !');
    }

    private function uploadPieceJointe(Courrier $courrier, $file)
    {
        $nomOriginal = $file->getClientOriginalName();
        $nomFichier = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $chemin = $file->storeAs('courriers/' . $courrier->id, $nomFichier, 'public');

        PiecesJointe::create([
            'courrier_id' => $courrier->id,
            'nom_fichier' => $nomFichier,
            'nom_original' => $nomOriginal,
            'chemin' => $chemin,
            'type_mime' => $file->getMimeType(),
            'taille' => $file->getSize(),
            'uploaded_by' => Auth::id(),
        ]);
    }
    
}