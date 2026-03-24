<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Voiture;
use Illuminate\Http\Request;

class VoitureController extends Controller
{
    // GET /api/voitures : Liste toutes les voitures
    public function index()
    {
        return Voiture::all(); // Laravel transforme automatiquement en JSON 
    }

    // POST /api/voitures : Créer une voiture
    public function store(Request $request)
    {
        $validated = $request->validate([
            'modele' => 'required|string',
            'nb_places' => 'required|integer|min:1|max:9',
            'employe_id' => 'required|exists:employes,id',
        ]);

        $voiture = Voiture::create($validated);
        return response()->json($voiture, 201); // 201 = Created
    }

    // GET /api/voitures/{id} : Détails d'une voiture
    public function show($id)
    {
        return Voiture::findOrFail($id); // Renvoie une 404 si l'ID n'existe pas
    }

    // PUT /api/voitures/{id} : Modifier une voiture
    public function update(Request $request, $id)
    {
        $voiture = Voiture::findOrFail($id);
        
        $validated = $request->validate([
            'modele' => 'string',
            'nb_places' => 'integer|min:1|max:9',
        ]);

        $voiture->update($validated);
        return response()->json($voiture); // Réponse JSON 200 OK 
    }

    // DELETE /api/voitures/{id} : Supprimer
    public function destroy($id)
    {
        Voiture::destroy($id);
        return response()->json(['message' => 'Voiture supprimée']);
    }
}
