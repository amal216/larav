<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Logiciel;

class LogicielController extends Controller
{
    // GET /api/logiciels
    public function index()
    {
        // Retourne tous les logiciels avec leurs relations
        return Logiciel::all();
    }

    // GET /api/logiciels/{id}
    public function show($id)
    {
        $logiciel = Logiciel::find($id);

        if (!$logiciel) {
            return response()->json(['message' => 'Logiciel non trouvé'], 404);
        }

        return response()->json($logiciel, 200);
    }

    // POST /api/logiciels
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_logiciel' => 'required|string',
            'version' => 'nullable|string',
            'prix' => 'nullable|numeric',
            'plateforme' => 'nullable|string',
            'disponibilite' => 'required|in:en stock,rupture,précommande,sur commande,épuisé,indisponible',
            'description' => 'nullable|string',
            'garantie' => 'nullable|string',
            'duree_garantie' => 'nullable|string',
            'remise' => 'nullable|string'
        ]);

        $logiciel = Logiciel::create($validated);

        return response()->json($logiciel, 201);
    }

    // PUT /api/logiciels/{id}
    public function update(Request $request, $id)
    {
        $logiciel = Logiciel::find($id);

        if (!$logiciel) {
            return response()->json(['message' => 'Logiciel non trouvé'], 404);
        }

        $validated = $request->validate([
            'nom_logiciel' => 'sometimes|string',
            'version' => 'nullable|string',
            'prix' => 'nullable|numeric',
            'plateforme' => 'nullable|string',
            'disponibilite' => 'sometimes|in:en stock,rupture,précommande,sur commande,épuisé,indisponible',
            'description' => 'nullable|string',
            'garantie' => 'nullable|string',
            'duree_garantie' => 'nullable|string',
            'remise' => 'nullable|string'
        ]);

        $logiciel->update($validated);

        return response()->json($logiciel, 200);
    }

    // DELETE /api/logiciels/{id}
    public function destroy($id)
    {
        $logiciel = Logiciel::find($id);

        if (!$logiciel) {
            return response()->json(['message' => 'Logiciel non trouvé'], 404);
        }

        $logiciel->delete();

        return response()->json(['message' => 'Logiciel supprimé avec succès'], 200);
    }
}
