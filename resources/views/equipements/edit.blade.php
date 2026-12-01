@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 fw-bold mb-0">Modifier {{ $equipement->code_equipement }}</h1>
            <a href="{{ route('equipements.index') }}" class="btn btn-sm btn-outline-secondary">← Retour</a>
        </div>

        <div class="card p-4">
            <form action="{{ route('equipements.update', $equipement) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Code équipement</label>
                    <input type="text" name="code_equipement" class="form-control" value="{{ old('code_equipement', $equipement->code_equipement) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Catégorie</label>
                    <select name="categorie" class="form-select" required>
                        @foreach(['VEHICULE', 'ARME', 'RADIO', 'AUTRE'] as $cat)
                            <option value="{{ $cat }}" @selected(old('categorie', $equipement->categorie) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">N° Série / Plaque</label>
                    <input type="text" name="numero_serie_ou_plaque" class="form-control" value="{{ old('numero_serie_ou_plaque', $equipement->numero_serie_ou_plaque) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kilométrage actuel</label>
                    <input type="number" name="kilometrage_actuel" class="form-control" value="{{ old('kilometrage_actuel', $equipement->kilometrage_actuel) }}" min="0">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">État technique</label>
                    <select name="etat" class="form-select" required>
                        @foreach(['OPERATIONNEL', 'EN_MAINTENANCE', 'HORS_SERVICE'] as $etat)
                            <option value="{{ $etat }}" @selected(old('etat', $equipement->etat) === $etat)>{{ $etat }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Mettre à jour</button>
            </form>
        </div>
    </div>
</div>
@endsection
