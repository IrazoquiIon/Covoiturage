@extends('layouts.app')

@section('title', 'Liste des voitures')

@section('content')
    <h2>Liste des voitures</h2>
    <table>
        <thead>
            <tr>
                <th>Modèle</th>
                <th>Nb Places</th>
                <th>Propriétaire</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($voitures as $voiture)
            <tr>
                <td>{{ $voiture->modele }}</td>
                <td>{{ $voiture->nb_places }}</td>
                <td>
                    @if($voiture->employe)
                        <a href="{{ route('employes.show', $voiture->employe->id) }}">
                            {{ $voiture->employe->prenom }} {{ $voiture->employe->nom }}
                        </a>
                    @else
                        <em>Aucun</em>
                    @endif
                </td>
                <td>
                    <a class="btn" href="{{ route('voitures.show', $voiture->id) }}">Voir</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection