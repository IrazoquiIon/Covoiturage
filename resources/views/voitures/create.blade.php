@extends('layouts.app')

@section('title', 'Ajouter une voiture')

@section('content')
    <h2>Ajouter une voiture pour {{ $employe->prenom }} {{ $employe->nom }}</h2>

    <form method="POST" action="{{ route('voitures.store') }}">
        @csrf
        <input type="hidden" name="employe_id" value="{{ $employe->id }}">

        <label>Modèle :</label>
        <input type="text" name="modele" required>

        <label>Nb places :</label>
        <input type="number" name="nb_places" min="1" max="9" required>

        <button class="btn" type="submit">Ajouter</button>
    </form>
@endsection