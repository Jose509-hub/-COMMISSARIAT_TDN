@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 fw-bold mb-0">Ajouter un Équipement</h1>
            <a href="{{ route('equipements.index') }}" class="btn btn-sm btn-outline-secondary">← Retour</a>
        </div>

        <div class="card p-4">
            <form action="{{ route('equipements.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Code équipement (ex: VEH-001, ARM-012)</label>
                    <input type="text" name="code_equipement" class="form-control" value="{{ old('code_equipement') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Catégorie</label>
                    <select name="categorie" class="form-select" required>
                        @foreach(['VEHICULE', 'ARME', 'RADIO', 'AUTRE'] as $cat)
                            <option value="{{ $cat }}" @selected(old('categorie') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Numéro de série ou Plaque d'immatriculation</label>
                    <input type="text" name="numero_serie_ou_plaque" class="form-control" value="{{ old('numero_serie_ou_plaque') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kilométrage actuel (si véhicule)</label>
                    <input type="number" name="kilometrage_actuel" class="form-control" value="{{ old('kilometrage_actuel', 0) }}" min="0">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">État technique</label>
                    <select name="etat" class="form-select" required>
                        @foreach(['OPERATIONNEL', 'EN_MAINTENANCE', 'HORS_SERVICE'] as $etat)
                            <option value="{{ $etat }}" @selected(old('etat') === $etat)>{{ $etat }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Enregistrer l'équipement</button>
            </form>
        </div>
    </div>
</div>
@endsection
