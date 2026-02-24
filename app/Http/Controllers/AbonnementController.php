<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Abonnement;

class AbonnementController extends Controller
{
    public function index()
    {
        return Abonnement::all();
    }

    public function show($id)
    {
        $abonnement = Abonnement::find($id);

        if (!$abonnement) {
            return response()->json([
                'message' => 'Abonnement non trouvé'
            ], 404);
        }

        return response()->json($abonnement, 200);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_abonnement' => 'required|string',
            'id_logiciel' => 'required|exists:logiciels,id_logiciel',
            'prix' => 'nullable|numeric',
            'commentaire' => 'nullable|string'
        ]);

        return Abonnement::create($validated);
    }

    public function update(Request $request, $id)
    {
        $abonnement = Abonnement::findOrFail($id);
        $abonnement->update($request->all());
        return $abonnement;
    }

    public function destroy($id)
    {
        $abonnement = Abonnement::findOrFail($id);
        $abonnement->delete();
        return response()->json(['message' => 'Abonnement supprimé']);
    }
}
