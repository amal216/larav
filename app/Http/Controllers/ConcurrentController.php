<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Concurrent;

class ConcurrentController extends Controller
{
    public function index()
    {
        return Concurrent::with('historique')->get();
    }

    public function show($id)
    {
        return Concurrent::with('historique')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string',
            'secteur' => 'required|string',
            'numero' => 'nullable|string',
            'email' => 'nullable|email',
            'site_web' => 'nullable|string',
            'pays' => 'required|string',
            'ville' => 'required|string',
            'localisation' => 'nullable|string',
            'points_forts' => 'nullable|string',
            'points_faibles' => 'nullable|string',
            'part_de_marche' => 'nullable|string',
            'strategie_prix' => 'nullable|string',
            'strategie_marketing' => 'nullable|string',
            'remarques' => 'nullable|string'
        ]);

        return Concurrent::create($validated);
    }

    public function update(Request $request, $id)
    {
        $concurrent = Concurrent::findOrFail($id);
        $concurrent->update($request->all());
        return $concurrent;
    }

    public function destroy($id)
    {
        $concurrent = Concurrent::findOrFail($id);
        $concurrent->delete();
        return response()->json(['message' => 'Concurrent supprimé']);
    }
}
