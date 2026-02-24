<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Materiel;

class MaterielController extends Controller
{
    public function index()
    {
        return Materiel::all();
    }

    public function show($id)
    {
        $materiel = Materiel::with('pack')->find($id);

        if (!$materiel) {
            return response()->json([
                'message' => 'Matériel non trouvé'
            ], 404);
        }
        return response()->json($materiel, 200);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_materiel' => 'required|string',
            'categorie' => 'nullable|string',
            'prix' => 'nullable|numeric',
            'disponibilite' => 'required|in:en stock,rupture,précommande,sur commande,épuisé,indisponible',
            'garantie' => 'nullable|in:oui,non',
            'duree_garantie' => 'nullable|in:1 an,6 mois',
            'gamme' => 'nullable|in:excellente,moyenne',
            'description' => 'nullable|string'
        ]);

        return Materiel::create($validated);
    }

    public function update(Request $request, $id)
    {
        $materiel = Materiel::findOrFail($id);
        $materiel->update($request->all());
        return $materiel;
    }

    public function destroy($id)
    {
        $materiel = Materiel::findOrFail($id);
        $materiel->delete();
        return response()->json(['message' => 'Matériel supprimé']);
    }
}
