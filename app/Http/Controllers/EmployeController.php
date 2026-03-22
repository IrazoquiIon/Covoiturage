<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    // Liste tous les employés
    public function index()
    {
        $employes = Employe::all();
        return view('employes.index', compact('employes'));
    }

    // Affiche le profil d'un employé
    public function show($id)
    {
        $employe = Employe::with('voitures')->findOrFail($id);
        return view('employes.show', compact('employe'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        return view('employes.create');
    }

    // Enregistre un nouvel employé
    public function store(Request $request)
    {
        $request->validate([
            'nom'    => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email'  => 'required|email|unique:employes,email',
        ]);

        Employe::create($request->only('nom', 'prenom', 'email'));

        return redirect()->route('employes.index')
            ->with('success', 'Employé créé avec succès.');
    }

    // Affiche le formulaire de modification
    public function edit($id)
    {
        $employe = Employe::findOrFail($id);
        return view('employes.edit', compact('employe'));
    }

    // Met à jour un employé
    public function update(Request $request, $id)
    {
        $employe = Employe::findOrFail($id);

        $request->validate([
            'nom'    => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email'  => 'required|email|unique:employes,email,' . $id,
        ]);

        $employe->update($request->only('nom', 'prenom', 'email'));

        return redirect()->route('employes.show', $id)
            ->with('success', 'Employé mis à jour.');
    }

    // Supprime un employé
    public function destroy($id)
    {
        $employe = Employe::findOrFail($id);
        $employe->delete();

        return redirect()->route('employes.index')
            ->with('success', 'Employé supprimé.');
    }

    // --- Fonctions spécifiques ---

    // Retourne le nombre de voitures d'un employé (réponse JSON ou vue)
    public function countVoitures($id)
    {
        $employe = Employe::findOrFail($id);
        $count   = $employe->countVoitures();

        return response()->json([
            'employe_id'   => $id,
            'nb_voitures'  => $count,
        ]);
    }

    // Vérifie si l'employé possède un véhicule d'un modèle donné
    public function checkModele(Request $request, $id)
    {
        $employe = Employe::findOrFail($id);
        $modele  = $request->query('modele', '');
        $result  = $employe->checkModele($modele);

        return response()->json([
            'employe_id' => $id,
            'modele'     => $modele,
            'possede'    => $result,        // true / false
        ]);
    }

    // Retourne le statut de l'employé
    public function getStatut($id)
    {
        $employe = Employe::findOrFail($id);

        return response()->json([
            'employe_id' => $id,
            'statut'     => $employe->getStatut(),
        ]);
    }
}
