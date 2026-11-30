@extends('layouts.app')

@section('content')
    <h1>Gestion du Personnel & Comptes</h1>
    <p><a href="{{ route('personnels.create') }}">+ Ajouter un membre du personnel</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom & Prénom</th>
                <th>Grade</th>
                <th>Rôle</th>
                <th>Service / Poste actuel</th>
                <th>Solde Congés</th>
                <th>Statut Compte</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($personnels as $personnel)
                @php
                    $actuelle = $personnel->affectations->where('est_actuelle', true)->first();
                @endphp
                <tr>
                    <td>{{ $personnel->matricule }}</td>
                    <td>{{ $personnel->prenom }} {{ $personnel->nom }}</td>
                    <td>{{ $personnel->grade }}</td>
                    <td>{{ $personnel->user->role }}</td>
                    <td>
                        {{ $actuelle ? $actuelle->unite_ou_service . ' (' . $actuelle->poste . ')' : 'Non affecté' }}
                    </td>
                    <td>{{ $personnel->solde_conges }} j</td>
                    <td>{{ $personnel->user->est_actif ? 'Actif' : 'Désactivé' }}</td>
                    <td>
                        <a href="{{ route('personnels.show', $personnel) }}">Détails</a> |
                        <a href="{{ route('personnels.edit', $personnel) }}">Modifier</a> |
                        <form action="{{ route('personnels.destroy', $personnel) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">
                                {{ $personnel->user->est_actif ? 'Désactiver' : 'Réactiver' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Aucun membre du personnel enregistré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
