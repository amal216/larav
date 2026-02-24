<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AvisClient;

class AvisClientController extends Controller
{
    public function index()
    {
        return AvisClient::with('client')->get();
    }

    public function show($id)
    {
        return AvisClient::with('client')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_client' => 'required|exists:clients,id_client',
            'id_service_collecte' => 'nullable|integer',
            'projet' => 'nullable|string',
            'date_appel' => 'nullable|date',
            'note_globale' => 'nullable|integer|min:1|max:5',
            'note_service' => 'nullable|integer|min:1|max:5',
            'note_qualite' => 'nullable|integer|min:1|max:5',
            'note_prix' => 'nullable|integer|min:1|max:5',
            'note_livraison' => 'nullable|integer|min:1|max:5',
            'note_facilite_utilisation' => 'nullable|integer|min:1|max:5',
            'note_service_apres_vente' => 'nullable|integer|min:1|max:5',
            'canal_collecte' => 'nullable|string',
            'point_positif' => 'nullable|string',
            'point_negatif' => 'nullable|string',
            'suggestion_amelioration' => 'nullable|string',
            'type_produit' => 'nullable|string',
            'nom_produit' => 'nullable|string',
            'recommande' => 'nullable|boolean',
            'niveau_satisfaction' => 'nullable|integer|min:1|max:5',
            'incident' => 'nullable|string',
            'niveau_urgence' => 'nullable|integer|min:1|max:5',
            'date_traitement' => 'nullable|date',
            'commentaire' => 'nullable|string',
        ]);

        return AvisClient::create($validated);
    }

    public function update(Request $request, $id)
    {
        $avis = AvisClient::findOrFail($id);
        $avis->update($request->all());
        return $avis;
    }

    public function destroy($id)
    {
        $avis = AvisClient::findOrFail($id);
        $avis->delete();
        return response()->json(['message' => 'Avis supprimé']);
    }
}
