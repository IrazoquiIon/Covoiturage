<?php

namespace App\Http\Controllers;

use App\Models\Voiture;
use App\Models\Employe;
use Illuminate\Http\Request;

class VoitureController extends Controller
{
    // Liste toutes les voitures
    public function index()
    {
        $voitures = Voiture::with('employe')->get();
        return view('voitures.index', compact('voitures'));
    }

    // Affiche le détail d'une voiture
    public function show($id)
    {
        $voiture = Voiture::with('employe')->findOrFail($id);
        return view('voitures.show', compact('voiture'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        //
    }

    // Enregistre une nouvelle voiture
    public function store(Request $request)
    {
        $request->validate([
            'modele'     => 'required|string|max:255',
            'nb_places'  => 'required|integer|min:1|max:9',
            'employe_id' => 'required|exists:employes,id',
        ]);

        Voiture::create($request->only('modele', 'nb_places', 'employe_id'));

        return redirect()->route('voitures.index')
            ->with('success', 'Voiture créée avec succès.');
    }

    // Affiche le formulaire de modification
    public function edit($id)
    {
        $voiture  = Voiture::findOrFail($id);
        $employes = Employe::all();
        return view('voitures.edit', compact('voiture', 'employes'));
    }

    // Met à jour une voiture
    public function update(Request $request, $id)
    {
        $voiture = Voiture::findOrFail($id);

        $request->validate([
            'modele'     => 'required|string|max:255',
            'nb_places'  => 'required|integer|min:1|max:9',
            'employe_id' => 'required|exists:employes,id',
        ]);

        $voiture->update($request->only('modele', 'nb_places', 'employe_id'));

        return redirect()->route('voitures.show', $id)
            ->with('success', 'Voiture mise à jour.');
    }

    // Supprime une voiture
    public function destroy($id)
    {
        $voiture = Voiture::findOrFail($id);
        $voiture->delete();

        return redirect()->route('voitures.index')
            ->with('success', 'Voiture supprimée.');
    }

    // --- Fonctions bonus ---

    // 1. Liste les voitures ayant suffisamment de places
    //    GET /voitures/capacite/{nb}
    public function parCapacite($nb)
    {
        $voitures = Voiture::where('nb_places', '>=', $nb)
            ->with('employe')
            ->get();

        return view('voitures.index', compact('voitures'));
    }

    // 2. Transfère une voiture à un autre employé
    //    PATCH /voitures/{id}/transferer
    public function transferer(Request $request, $id)
    {
        $request->validate([
            'employe_id' => 'required|exists:employes,id',
        ]);

        $voiture = Voiture::findOrFail($id);
        $voiture->update(['employe_id' => $request->employe_id]);

        return redirect()->route('voitures.show', $id)
            ->with('success', 'Voiture transférée avec succès.');
    }

    public function createPourEmploye($id)
    {
        $employe = Employe::findOrFail($id);
        return view('voitures.create', compact('employe'));
    }
}
