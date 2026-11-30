@extends('layouts.app')

@section('content')
    <h1>Gestion des Patrouilles</h1>

    @if(in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
        <p><a href="{{ route('patrouilles.create') }}">+ Planifier / Lancer une patrouille</a></p>
    @endif

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Mission</th>
                <th>Secteur</th>
                <th>Début / Fin</th>
                <th>Équipements affectés</th>
                <th>Équipe mobilisée</th>
                <th>Statut</th>
                <th>Rapport & Clôture</th>
            </tr>
        </thead>
        <tbody>
            @forelse($patrouilles as $pat)
                <tr>
                    <td>{{ $pat->numero_mission }}</td>
                    <td>{{ $pat->secteur }}</td>
                    <td>
                        {{ $pat->date_heure_debut->format('d/m/Y H:i') }}
                        <br>→ {{ $pat->date_heure_fin ? $pat->date_heure_fin->format('d/m/Y H:i') : 'En cours' }}
                    </td>
                    <td>
                        @forelse($pat->equipements as $eq)
                            • [{{ $eq->categorie }}] {{ $eq->code_equipement }} ({{ $eq->numero_serie_ou_plaque }})<br>
                        @empty
                            <em>Aucun équipement collectif</em>
                        @endforelse
                    </td>
                    <td>
                        @foreach($pat->personnels as $agent)
                            • {{ $agent->prenom }} {{ $agent->nom }} ({{ $agent->matricule }})<br>
                        @endforeach
                    </td>
                    <td><strong>{{ $pat->statut }}</strong></td>
                    <td>
                        @if($pat->statut !== 'TERMINEE')
                            <form action="{{ route('patrouilles.update', $pat) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="statut" value="TERMINEE">
                                <input type="text" name="rapport" placeholder="Compte-rendu de patrouille" required>
                                <button type="submit">Clôturer</button>
                            </form>
                        @else
                            {{ $pat->rapport ?? 'RAS' }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Aucune patrouille enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
