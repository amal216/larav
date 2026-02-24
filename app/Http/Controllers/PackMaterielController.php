<?php namespace
App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PackMateriel;

class PackMaterielController extends Controller
{
    public function index()
    {
        return PackMateriel::with('pack','materiel','logiciel')->get();
    }

    public function show($id)
    {
        return PackMateriel::with('pack','materiel','logiciel')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pack' => 'required|exists:packs,id_pack',
            'id_logiciel' => 'nullable|exists:logiciels,id_logiciel',
            'id_materiel' => 'nullable|exists:materiels,id_materiel',
            'prix' => 'nullable|numeric',
            'remise' => 'nullable|numeric',
            'montant_total' => 'nullable|numeric',
            'quantite' => 'nullable|integer|min:1'
        ]);

        return PackMateriel::create($validated);
    }

    public function update(Request $request, $id)
    {
        $packMateriel = PackMateriel::findOrFail($id);
        $packMateriel->update($request->all());
        return $packMateriel;
    }

    public function destroy($id)
    {
        $packMateriel = PackMateriel::findOrFail($id);
        $packMateriel->delete();
        return response()->json(['message' => 'PackMateriel supprimé']);
    }
}
