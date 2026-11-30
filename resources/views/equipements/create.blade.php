@extends('layouts.app')

@section('content')
    <h1>Ajouter un Équipement</h1>
    <p><a href="{{ route('equipements.index') }}">← Retour à l'inventaire</a></p>

    <form action="{{ route('equipements.store') }}" method="POST">
        @csrf
        <div>
            <label>Code équipement (ex: VEH-001, ARM-012) :</label>
            <input type="text" name="code_equipement" value="{{ old('code_equipement') }}" required>
        </div>
        <div>
            <label>Catégorie :</label>
            <select name="categorie" required>
                @foreach(['VEHICULE', 'ARME', 'RADIO', 'AUTRE'] as $cat)
                    <option value="{{ $cat }}" @selected(old('categorie') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Numéro de série ou Plaque d'immatriculation :</label>
            <input type="text" name="numero_serie_ou_plaque" value="{{ old('numero_serie_ou_plaque') }}" required>
        </div>
        <div>
            <label>Kilométrage actuel (si véhicule) :</label>
            <input type="number" name="kilometrage_actuel" value="{{ old('kilometrage_actuel', 0) }}" min="0">
        </div>
        <div>
            <label>État technique :</label>
            <select name="etat" required>
                @foreach(['OPERATIONNEL', 'EN_MAINTENANCE', 'HORS_SERVICE'] as $etat)
                    <option value="{{ $etat }}" @selected(old('etat') === $etat)>{{ $etat }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit">Enregistrer</button>
    </form>
@endsection
