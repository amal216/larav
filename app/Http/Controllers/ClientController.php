<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    public function index()
    {
        return Client::all();
    }
    public function show($id)
    {

        $client = Client::find($id);


        if (!$client) {
            return response()->json([
                'message' => 'Client non trouvé'
            ], 404);
        }
        return response()->json($client, 200);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'nullable|string',
            'numero' => 'nullable|string',
            'email' => 'nullable|email',
            'pays' => 'nullable|string',
            'ville' => 'nullable|string',
            'localisation' => 'nullable|string',
            'gerant' => 'nullable|string',
            'projet' => 'nullable|string',
            'canal_contact' => 'nullable|string',
            'statut' => 'nullable|string'
        ]);

        return Client::create($validated);
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);
        $client->update($request->all());
        return $client;
    }

    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();
        return response()->json(['message' => 'Client supprimé']);
    }
}
