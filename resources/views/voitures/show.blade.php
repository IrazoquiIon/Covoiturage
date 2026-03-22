@extends('layouts.app')

@section('title', 'Voiture ' . $voiture->modele)

@section('content')
    <h2>Voiture</h2>

    <div class="info-box">
        <table>
            <tr><th>Modèle</th><th>Nb Place</th></tr>
            <tr><td>{{ $voiture->modele }}</td><td>{{ $voiture->nb_places }}</td></tr>
        </table>
    </div>

    <h3>Propriétaires</h3>

    <div class="info-box">
        <strong>Informations principales de M. {{ $voiture->employe->nom }}</strong>
        <table>
            <tr><td><strong>Nom</strong></td><td>{{ $voiture->employe->nom }}</td></tr>
            <tr><td><strong>Prénom</strong></td><td>{{ $voiture->employe->prenom }}</td></tr>
            <tr><td><strong>Email</strong></td><td>{{ $voiture->employe->email }}</td></tr>
            <tr><td><strong>NbVoiture</strong></td><td>{{ $voiture->employe->countVoitures() }}</td></tr>
        </table>
    </div>
@endsection