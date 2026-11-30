@extends('layouts.app')

@section('content')
    <h1>Gestion des Congés</h1>
    <p>Solde disponible : <strong>{{ auth()->user()->personnel->solde_conges }} jours</strong></p>
    <p><a href="{{ route('conges.create') }}">+ Soumettre une demande de congé</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                @if(in_array(auth()->user()->role, ['Commissaire', 'Admin']))
                    <th>Agent</th>
                @endif
                <th>Période</th>
                <th>Durée</th>
                <th>Motif</th>
                <th>Statut</th>
                <th>Traité par</th>
                @if(auth()->user()->role === 'Commissaire')
                    <th>Décision</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($conges as $conge)
                <tr>
                    @if(in_array(auth()->user()->role, ['Commissaire', 'Admin']))
                        <td>{{ $conge->personnel->prenom }} {{ $conge->personnel->nom }} ({{ $conge->personnel->matricule }})</td>
                    @endif
                    <td>Du {{ $conge->date_debut->format('d/m/Y') }} au {{ $conge->date_fin->format('d/m/Y') }}</td>
                    <td>{{ $conge->date_debut->diffInDays($conge->date_fin) + 1 }} j</td>
                    <td>{{ $conge->motif }}</td>
                    <td>
                        {{ $conge->statut }}
                        @if($conge->motif_refus)
                            <br><small>Motif refus : {{ $conge->motif_refus }}</small>
                        @endif
                    </td>
                    <td>{{ $conge->valideur ? $conge->valideur->prenom . ' ' . $conge->valideur->nom : '-' }}</td>

                    @if(auth()->user()->role === 'Commissaire')
                        <td>
                            @if($conge->statut === 'EN_ATTENTE')
                                <form action="{{ route('conges.update', $conge) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="statut" value="VALIDE">
                                    <button type="submit">Valider</button>
                                </form>

                                <form action="{{ route('conges.update', $conge) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="statut" value="REFUSE">
                                    <input type="text" name="motif_refus" placeholder="Motif du refus" required>
                                    <button type="submit">Refuser</button>
                                </form>
                            @else
                                <em>Déjà traité</em>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="7">Aucune demande de congé enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
