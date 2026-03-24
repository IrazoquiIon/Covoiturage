@extends('layouts.app')

@section('title', 'Profil de ' . $employe->nom)

@section('content')
    <h2>Profil Employé</h2>

    <div class="info-box">
        <strong>Informations principales de M. {{ $employe->nom }}</strong>
        <table>
            <tr><td><strong>Nom</strong></td><td>{{ $employe->nom }}</td></tr>
            <tr><td><strong>Prénom</strong></td><td>{{ $employe->prenom }}</td></tr>
            <tr><td><strong>Email</strong></td><td>{{ $employe->email }}</td></tr>
            <tr><td><strong>NbVoiture</strong></td><td>{{ $employe->countVoitures() }}</td></tr>
        </table>
    </div>

    <h3>Activité</h3>
    <p><strong>Statut :</strong> {{ $employe->getStatut() }}</p>

    @if($employe->countVoitures() === 0)
        <p><em>Cet employé ne possède aucune voiture.</em></p>
    @else
        <p>
            <form method="GET" action="{{ route('employes.show', $employe->id) }}" style="display:inline;">
                <input type="text" name="modele" placeholder="Modèle à chercher" value="{{ request('modele') }}">
                <button class="btn" type="submit">Vérifier</button>
                <span>
                    @if(request()->has('modele'))
                        {{ $employe->checkModele(request('modele')) ? 'YES' : 'NO' }}
                    @endif
                </span>
            </form>
        </p>


    @foreach($employe->voitures as $i => $voiture)
        <p>
            <strong>Voiture {{ $i + 1 }}</strong>
            <a class="btn" href="{{ route('voitures.show', $voiture->id) }}">Voir</a>
        </p>
    @endforeach
    @endif

@endsection

@if(session('bus_error'))
    <p style="color: red; font-weight: bold;">{{ session('bus_error') }}</p>
@endif