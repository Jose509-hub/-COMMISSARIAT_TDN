@extends('layouts.app')

@section('content')
    <h1>Lancer une Patrouille</h1>
    <p><a href="{{ route('patrouilles.index') }}">← Retour aux patrouilles</a></p>

    <form action="{{ route('patrouilles.store') }}" method="POST">
        @csrf
        <div>
            <label>Numéro de mission (ex: PAT-2026-001) :</label>
            <input type="text" name="numero_mission" value="{{ old('numero_mission') }}" required>
        </div>
        <div>
            <label>Secteur couvert :</label>
            <input type="text" name="secteur" value="{{ old('secteur') }}" placeholder="Ex: Centre-ville, Vertières, Haut-du-Cap" required>
        </div>
        <div>
            <label>Date et heure de début :</label>
            <input type="datetime-local" name="date_heure_debut" value="{{ old('date_heure_debut', now()->format('Y-m-d\TH:i')) }}" required>
        </div>
        <div>
            <label>Date et heure de fin prévue :</label>
            <input type="datetime-local" name="date_heure_fin" value="{{ old('date_heure_fin', now()->addHours(4)->format('Y-m-d\TH:i')) }}" required>
        </div>
        <div>
            <label>Équipements affectés à la patrouille (maintenez Ctrl pour plusieurs) :</label><br>
            <select name="equipements[]" multiple size="4">
             @foreach($equipements as $eq)
                <option value="{{ $eq->id }}" @selected(in_array($eq->id, old('equipements', [])))>
                [{{ $eq->categorie }}] {{ $eq->code_equipement }} - {{ $eq->numero_serie_ou_plaque }}
                </option>
            @endforeach
            </select>
        </div>
        <div>
            <label>Agents mobilisés (minimum 2 — maintenez Ctrl pour sélectionner plusieurs) :</label><br>
            <select name="personnels[]" multiple size="5" required>
                @foreach($personnels as $p)
                    <option value="{{ $p->id }}" @selected(in_array($p->id, old('personnels', [])))>
                        {{ $p->matricule }} - {{ $p->prenom }} {{ $p->nom }} ({{ $p->grade }})
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit">Démarrer la patrouille</button>
    </form>
@endsection
