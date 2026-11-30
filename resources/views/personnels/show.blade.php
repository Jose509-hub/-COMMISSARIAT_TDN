@extends('layouts.app')

@section('content')
    <h1>Fiche Agent : {{ $personnel->prenom }} {{ $personnel->nom }} ({{ $personnel->matricule }})</h1>
    <p><a href="{{ route('personnels.index') }}">← Retour à la liste</a></p>

    <ul>
        <li><strong>Email :</strong> {{ $personnel->user->email }} ({{ $personnel->user->role }})</li>
        <li><strong>Grade :</strong> {{ $personnel->grade }}</li>
        <li><strong>Sexe :</strong> {{ $personnel->sexe }} | <strong>Né(e) le :</strong> {{ $personnel->date_naissance->format('d/m/Y') }}</li>
        <li><strong>Adresse :</strong> {{ $personnel->adresse }}</li>
        <li><strong>Téléphone :</strong> {{ $personnel->telephone }}</li>
        <li><strong>Solde de congés :</strong> {{ $personnel->solde_conges }} jours</li>
    </ul>

    <h3>Historique des Affectations</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Unité / Service</th>
                <th>Poste</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($personnel->affectations as $aff)
                <tr>
                    <td>{{ $aff->unite_ou_service }}</td>
                    <td>{{ $aff->poste }}</td>
                    <td>{{ $aff->date_debut->format('d/m/Y') }}</td>
                    <td>{{ $aff->date_fin ? $aff->date_fin->format('d/m/Y') : '-' }}</td>
                    <td>{{ $aff->est_actuelle ? 'En poste' : 'Terminée' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
