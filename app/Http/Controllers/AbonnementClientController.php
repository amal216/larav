<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class AbonnementClientController extends Controller
{
    // Lister tous les clients avec leurs abonnements
    public function index()
    {
        return Client::with('abonnements')->get();
    }

    // Afficher un client avec ses abonnements
    public function show($id_client)
    {
        $client = Client::with('abonnements')->findOrFail($id_client);
        return $client;
    }

    // Ajouter un abonnement à un client
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_client' => 'required|exists:clients,id_client',
            'id_abonnement' => 'required|exists:abonnements,id_abonnement',
            'type_abonnement' => 'required|in:premium,standard,basic',
            'durée' => 'required|in:1mois,3mois,6mois,1an',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'status' => 'required|in:suspendu,actif,expiré,inactif',
            'commentaire' => 'nullable|string'
        ]);

        $client = Client::findOrFail($validated['id_client']);

        // Ajouter l'abonnement via attach
        $client->abonnements()->attach($validated['id_abonnement'], [
            'type_abonnement' => $validated['type_abonnement'],
            'durée' => $validated['durée'],
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'status' => $validated['status'],
            'commentaire' => $validated['commentaire'],
        ]);

        return response()->json(['message' => 'Abonnement ajouté au client']);
    }

    // Mettre à jour un abonnement existant pour un client
    public function update(Request $request, $id_client, $id_abonnement)
    {
        $validated = $request->validate([
            'type_abonnement' => 'nullable|in:premium,standard,basic',
            'durée' => 'nullable|in:1mois,3mois,6mois,1an',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'status' => 'nullable|in:suspendu,actif,expiré,inactif',
            'commentaire' => 'nullable|string',
        ]);

        $client = Client::findOrFail($id_client);

        $client->abonnements()->updateExistingPivot($id_abonnement, $validated);

        return response()->json(['message' => 'Abonnement client mis à jour']);
    }

    // Supprimer un abonnement d’un client
    public function destroy($id_client, $id_abonnement)
    {
        $client = Client::findOrFail($id_client);
        $client->abonnements()->detach($id_abonnement);

        return response()->json(['message' => 'Abonnement client supprimé']);
    }
}
