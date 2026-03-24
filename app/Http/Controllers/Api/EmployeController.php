<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employe;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    // Lister tous les employés (GET /api/employes)
    public function index()
    {
        return Employe::all(); // Laravel transforme automatiquement en JSON
    }

    // Afficher un employé (GET /api/employes/{id})
    public function show($id)
    {
        return Employe::findOrFail($id); // Retourne 404 si non trouvé 
    }

    // Créer un employé (POST /api/employes)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email|unique:employes',
        ]);

        $employe = Employe::create($validated);
        return response()->json($employe, 201); // Statut 201: Created 
    }

    // Supprimer (DELETE /api/employes/{id})
    public function destroy($id)
    {
        Employe::destroy($id);
        return response()->json(['message' => 'Employé supprimé']);
    }
}
