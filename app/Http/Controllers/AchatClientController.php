<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AchatClient;

class AchatClientController extends Controller
{
    public function index()
    {
        return AchatClient::with('client','materiel','pack','abonnement')->get();
    }

    public function show($id)
    {
        return AchatClient::with('client','materiel','pack','abonnement')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_client' => 'required|exists:clients,id_client',
            'type_offre' => 'nullable|in:materiel,logiciel,pack,abonnement',
            'id_materiel' => 'nullable|exists:materiels,id_materiel',
            'id_pack' => 'nullable|exists:packs,id_pack',
            'id_abonnement' => 'nullable|exists:abonnements,id_abonnement',
            'prix' => 'nullable|numeric',
            'quantite' => 'nullable|integer|min:1',
            'date_achat' => 'required|date',
            'prix_unitaire' => 'required|numeric',
            'montant_total' => 'required|numeric'
        ]);

        return AchatClient::create($validated);
    }

    public function update(Request $request, $id)
    {
        $achat = AchatClient::findOrFail($id);
        $achat->update($request->all());
        return $achat;
    }

    public function destroy($id)
    {
        $achat = AchatClient::findOrFail($id);
        $achat->delete();
        return response()->json(['message' => 'Achat supprimé']);
    }
}
