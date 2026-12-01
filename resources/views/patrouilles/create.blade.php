@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 fw-bold mb-0">Lancer une Patrouille</h1>
            <a href="{{ route('patrouilles.index') }}" class="btn btn-sm btn-outline-secondary">← Retour aux patrouilles</a>
        </div>

        <div class="card p-4">
            <form action="{{ route('patrouilles.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Numéro de mission</label>
                        <input type="text" name="numero_mission" class="form-control" value="{{ old('numero_mission') }}" placeholder="Ex: PAT-2026-001" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Secteur couvert</label>
                        <input type="text" name="secteur" class="form-control" value="{{ old('secteur') }}" placeholder="Ex: Centre-ville, Vertières, Haut-du-Cap" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Date et heure de début</label>
                        <input type="datetime-local" name="date_heure_debut" class="form-control" value="{{ old('date_heure_debut', now()->format('Y-m-d\TH:i')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Date et heure de fin prévue</label>
                        <input type="datetime-local" name="date_heure_fin" class="form-control" value="{{ old('date_heure_fin', now()->addHours(4)->format('Y-m-d\TH:i')) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Équipements affectés à la patrouille (maintenez Ctrl pour plusieurs)</label>
                    <select name="equipements[]" multiple size="4" class="form-select">
                        @foreach($equipements as $eq)
                            <option value="{{ $eq->id }}" @selected(in_array($eq->id, old('equipements', [])))>
                                [{{ $eq->categorie }}] {{ $eq->code_equipement }} - {{ $eq->numero_serie_ou_plaque }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Agents mobilisés (minimum 2 — agents actifs hors congés)</label>
                    <select name="personnels[]" multiple size="5" class="form-select" required>
                        @foreach($personnels as $p)
                            <option value="{{ $p->id }}" @selected(in_array($p->id, old('personnels', [])))>
                                {{ $p->matricule }} - {{ $p->prenom }} {{ $p->nom }} ({{ $p->grade }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-compass me-1"></i> Démarrer la patrouille
                </button>
            </form>
        </div>
    </div>
</div>
@endsection