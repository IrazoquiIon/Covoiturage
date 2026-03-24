@extends('layouts.app')

@section('title', 'Liste des employés')

@section('content')
    <h2>Liste des employés</h2>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employes as $employe)
            <tr>
                <td>{{ $employe->nom }}</td>
                <td>{{ $employe->prenom }}</td>
                <td>{{ $employe->email }}</td>
                <td>
                    <a class="btn" href="{{ route('employes.show', $employe->id) }}">Voir</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
@if(session('error'))
    <p style="color: red;">{{ session('error') }}</p>
@endif