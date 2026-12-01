
@extends('layouts.app')

@section('title', 'Nouvelle garde à vue')
@section('page-heading', 'Enregistrement d’une garde à vue')

@section('content')

<div class="mb-4">
    <a href="{{ route('garde-a-vues.index') }}" class="text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Retour à la liste
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-person-lock text-primary me-2"></i>
            Informations de la garde à vue
        </h5>
    </div>

    <div class="card-body">
       
        <form action="{{ route('garde-a-vues.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Affaire concernée *</label>
                    <select name="affaire_id" class="form-select" required>
                        <option value="">Sélectionner une affaire</option>
                        @foreach($affaires as $affaire)
                            <option value="{{ $affaire->id }}"
                                {{ old('affaire_id') == $affaire->id ? 'selected' : '' }}>
                                {{ $affaire->numero_affaire }} - {{ $affaire->titre }}
                            </option>
                        @endforeach
                    </select>

                    @if($affaires->isEmpty())
                        <small class="text-danger">
                            Aucune affaire en cours d'instruction n'est disponible.
                        </small>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Suspect *</label>
                    <select name="suspect_id" class="form-select" required>
                        <option value="">Sélectionner une personne</option>
                        @foreach($personnes as $personne)
                            <option value="{{ $personne->id }}"
                                {{ old('suspect_id') == $personne->id ? 'selected' : '' }}>
                                {{ $personne->prenom }} {{ $personne->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Policier responsable *</label>
                    <select name="policier_id" class="form-select" required>
                        <option value="">Sélectionner un policier</option>
                        @foreach($policiers as $policier)
                            <option value="{{ $policier->id }}"
                                {{ old('policier_id') == $policier->id ? 'selected' : '' }}>
                                {{ $policier->prenom }} {{ $policier->nom }}
                                ({{ $policier->matricule }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Date et heure de début *</label>
                    <input type="datetime-local"
                           name="date_heure_debut"
                           class="form-control"
                           value="{{ old('date_heure_debut') }}"
                           max="{{ now()->format('Y-m-d\TH:i') }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Numéro de cellule *</label>
                    <input type="text"
                           name="numero_cellule"
                           class="form-control"
                           value="{{ old('numero_cellule') }}"
                           placeholder="Ex. : Cellule 01"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Motif de la garde à vue *</label>
                    <input type="text"
                           name="motif"
                           class="form-control"
                           value="{{ old('motif') }}"
                           placeholder="Indiquer le motif"
                           required>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Inventaire de la fouille</label>
                    <textarea name="inventaire_fouille"
                              class="form-control"
                              rows="4"
                              placeholder="Décrire les objets inventoriés...">{{ old('inventaire_fouille') }}</textarea>
                </div>

            </div>

            <div class="mb-4">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-shield-check text-success me-2"></i>
                    Notification des droits
                </h5>

                <div class="form-check mb-3">
                    <input class="form-check-input"
                        type="checkbox"
                        name="droits_notifies"
                        value="1"
                        id="droits_notifies">

                    <label class="form-check-label" for="droits_notifies">
                        Je confirme que les droits légaux du suspect ont été notifiés.
                    </label>
                </div>

                @error('droits_notifies')
                    <div class="text-danger small mt-2">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="alert alert-info mt-4">
                <i class="bi bi-info-circle me-1"></i>
                Le numéro d'écrou et l'échéance légale de 48 heures seront calculés automatiquement.
                La notification des droits sera enregistrée séparément.
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('garde-a-vues.index') }}"
                   class="btn btn-outline-secondary">
                    Annuler
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Enregistrer la garde à vue
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
