@extends('layouts.app')

@section('content')
    <h1>Modifier l'Équipement {{ $equipement->code_equipement }}</h1>
    <p><a href="{{ route('equipements.index') }}">← Retour à l'inventaire</a></p>

    <form action="{{ route('equipements.update', $equipement) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Code équipement :</label>
            <input type="text" name="code_equipement" value="{{ old('code_equipement', $equipement->code_equipement) }}" required>
        </div>
        <div>
            <label>Catégorie :</label>
            <select name="categorie" required>
                @foreach(['VEHICULE', 'ARME', 'RADIO', 'AUTRE'] as $cat)
                    <option value="{{ $cat }}" @selected(old('categorie', $equipement->categorie) === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>N° Série / Plaque :</label>
            <input type="text" name="numero_serie_ou_plaque" value="{{ old('numero_serie_ou_plaque', $equipement->numero_serie_ou_plaque) }}" required>
        </div>
        <div>
            <label>Kilométrage actuel :</label>
            <input type="number" name="kilometrage_actuel" value="{{ old('kilometrage_actuel', $equipement->kilometrage_actuel) }}" min="0">
        </div>
        <div>
            <label>État technique :</label>
            <select name="etat" required>
                @foreach(['OPERATIONNEL', 'EN_MAINTENANCE', 'HORS_SERVICE'] as $etat)
                    <option value="{{ $etat }}" @selected(old('etat', $equipement->etat) === $etat)>{{ $etat }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit">Mettre à jour</button>
    </form>
@endsection
