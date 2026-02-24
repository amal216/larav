<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pack;

class PackController extends Controller
{
    public function index()
    {
        return Pack::all();
    }

    public function show($id)
    {
        try {
            $pack = Pack::with('materiels','achats')->findOrFail($id);
            return response()->json($pack, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Pack non trouvé',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_pack' => 'required|string',
            'prix' => 'nullable|numeric',
            'disponibilite' => 'required|in:en stock,rupture,précommande,sur commande,épuisé,indisponible',
            'garantie' => 'nullable|in:oui,non',
            'duree_garantie' => 'nullable|in:1 an,6 mois',
            'description' => 'nullable|string'
        ]);

        return Pack::create($validated);
    }

    public function update(Request $request, $id)
    {
        try {
            $pack = Pack::findOrFail($id);
            $pack->update($request->all());
            return response()->json($pack, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Impossible de mettre à jour le pack',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $pack = Pack::findOrFail($id);
            $pack->delete();
            return response()->json(['message' => 'Pack supprimé'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Impossible de supprimer le pack',
                'error' => $e->getMessage()
            ], 404);
        }
    }
}
