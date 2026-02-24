<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Projet;

class ProjetController extends Controller
{
    public function index()
    {
        return Projet::with('client')->get();
    }

    public function show($id)
    {
        return Projet::with('client')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_client' => 'required|exists:clients,id_client',
            'nom_projet' => 'required|string',
            'type_activite' => 'required|string',
            'localisation' => 'nullable|string',
            'ville' => 'nullable|string',
            'pays' => 'nullable|string',
            'description' => 'nullable|string'
        ]);

        return Projet::create($validated);
    }

    public function update(Request $request, $id)
    {
        $projet = Projet::findOrFail($id);
        $projet->update($request->all());
        return $projet;
    }

    public function destroy($id)
    {
        $projet = Projet::findOrFail($id);
        $projet->delete();
        return response()->json(['message' => 'Projet supprimé']);
    }
}
