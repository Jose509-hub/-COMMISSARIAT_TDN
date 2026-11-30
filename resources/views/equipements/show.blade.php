@extends('layouts.app')

@section('content')
    <h1>Équipement : {{ $equipement->code_equipement }} ({{ $equipement->categorie }})</h1>
    <p><a href="{{ route('equipements.index') }}">← Retour à l'inventaire</a></p>

    <ul>
        <li><strong>N° Série / Plaque :</strong> {{ $equipement->numero_serie_ou_plaque }}</li>
        <li><strong>État :</strong> {{ $equipement->etat }} | <strong>Statut :</strong> {{ $equipement->statut }}</li>
        @if($equipement->categorie === 'VEHICULE')
            <li><strong>Kilométrage actuel :</strong> {{ $equipement->kilometrage_actuel }} km</li>
        @endif
    </ul>

        @if($equipement->statut === 'DISPONIBLE' && $equipement->etat === 'OPERATIONNEL' && in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
        <h3>Attribuer cet équipement à un agent</h3>
        <form action="{{ route('equipements.attribuer', $equipement) }}" method="POST">
            @csrf
            <select name="personnel_id" required>
                <option value="">-- Choisir un agent --</option>
                @foreach($personnels as $p)
                    <option value="{{ $p->id }}">{{ $p->matricule }} - {{ $p->prenom }} {{ $p->nom }}</option>
                @endforeach
            </select>
            <input type="text" name="observation_retour" placeholder="Observation de sortie (optionnel)">
            <button type="submit">Attribuer</button>
        </form>
        @endif

    <h3>Historique des Attributions</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Agent</th>
                <th>Sortie</th>
                <th>Retour</th>
                <th>Km Départ / Retour</th>
                <th>Observation</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($equipement->attributions as $att)
                <tr>
                    <td>{{ $att->personnel->prenom }} {{ $att->personnel->nom }} ({{ $att->personnel->matricule }})</td>
                    <td>{{ $att->date_sortie->format('d/m/Y H:i') }}</td>
                    <td>{{ $att->date_retour ? $att->date_retour->format('d/m/Y H:i') : 'En cours' }}</td>
                    <td>{{ $att->kilometrage_depart ?? '-' }} / {{ $att->kilometrage_retour ?? '-' }}</td>
                    <td>{{ $att->observation_retour ?? '-' }}</td>
                    <td>
                        @if(is_null($att->date_retour))
                            @if(in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
                                <form action="{{ route('attributions.retourner', $att) }}" method="POST">
                                    @csrf
                                    <select name="etat_retour" required>
                                        <option value="OPERATIONNEL">Opérationnel</option>
                                        <option value="EN_MAINTENANCE">En maintenance</option>
                                        <option value="HORS_SERVICE">Hors service</option>
                                    </select>
                                    @if($equipement->categorie === 'VEHICULE')
                                        <input type="number" name="kilometrage_retour" value="{{ $equipement->kilometrage_actuel }}" min="{{ $att->kilometrage_depart }}" required>
                                    @endif
                                    <input type="text" name="observation_retour" placeholder="Observation retour">
                                    <button type="submit">Enregistrer retour</button>
                                </form>
                            @else
                                <em>Sortie en cours</em>
                            @endif
                        @else
                            <em>Clôturé</em>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Aucune attribution enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
