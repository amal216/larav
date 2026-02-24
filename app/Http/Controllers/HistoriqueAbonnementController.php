<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HistoriqueAbonnement;

class HistoriqueAbonnementController extends Controller
{
    public function index()
    {
        return HistoriqueAbonnement::with('client','abonnement','concurrent')->get();
    }

    public function show($id)
    {
        return HistoriqueAbonnement::with('client','abonnement','concurrent')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_client' => 'required|exists:clients,id_client',
            'id_abonnement' => 'nullable|exists:abonnements,id_abonnement',
            'id_concurrent' => 'nullable|exists:concurrents,id_concurrent',
            'type_evenement' => 'required|in:souscription,renouvellement,resiliation,changement_concurrent',
            'date_evenement' => 'required|date',
            'raison_changement' => 'nullable|string',
            'commentaire' => 'nullable|string'
        ]);

        return HistoriqueAbonnement::create($validated);
    }

    public function update(Request $request, $id)
    {
        $historique = HistoriqueAbonnement::findOrFail($id);
        $historique->update($request->all());
        return $historique;
    }

    public function destroy($id)
    {
        $historique = HistoriqueAbonnement::findOrFail($id);
        $historique->delete();
        return response()->json(['message' => 'Historique supprimé']);
    }
}
