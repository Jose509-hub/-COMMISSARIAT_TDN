
@extends('layouts.app')

@section('title', 'Détails de la garde à vue')
@section('page-heading', 'Détails de la garde à vue')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mt-2 mb-1">{{ $gardeAVue->numero_ecrou }}</h4>
        <span class="text-muted">Dossier : {{ $gardeAVue->affaire->numero_affaire }}</span>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('garde-a-vues.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(isset($gardeAVue->alerte) && $gardeAVue->alerte)
    <div class="alert alert-{{ $gardeAVue->alerte['couleur'] }}
        {{ in_array($gardeAVue->alerte['niveau'], ['CRITIQUE', 'DEPASSE']) ? 'alerte-clignotante' : '' }}
        d-flex align-items-center mb-4"
        role="alert">

        <i class="bi bi-exclamation-triangle-fill me-2 fs-4"></i>

        <div>
            <strong>{{ $gardeAVue->alerte['niveau'] }}</strong>
            <div>{{ $gardeAVue->alerte['message'] }}</div>
        </div>
    </div>
@endif

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Informations générales</h5>
            </div>

            <div class="card-body">
                <div class="row g-4">

                    <div class="col-md-6">
                        <small class="text-muted d-block">Numéro d'écrou</small>
                        <strong>{{ $gardeAVue->numero_ecrou }}</strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Affaire</small>
                        <strong>{{ $gardeAVue->affaire->numero_affaire }}</strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Suspect</small>
                        <strong>
                            {{ $gardeAVue->suspect->prenom }}
                            {{ $gardeAVue->suspect->nom }}
                        </strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Policier responsable</small>
                        <strong>
                            {{ $gardeAVue->policier->prenom ?? '' }}
                            {{ $gardeAVue->policier->nom ?? 'Non renseigné' }}
                        </strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Début de la garde à vue</small>
                        <strong>{{ $gardeAVue->date_heure_debut->format('d/m/Y à H:i') }}</strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Fin légale prévue</small>
                        <strong>{{ $gardeAVue->date_heure_fin_legale->format('d/m/Y à H:i') }}</strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Numéro de cellule</small>
                        <strong>{{ $gardeAVue->numero_cellule }}</strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Motif</small>
                        <strong>{{ $gardeAVue->motif }}</strong>
                    </div>

                    <div class="col-12">
                        <small class="text-muted d-block">Inventaire de la fouille</small>
                        <p class="mb-0">
                            {{ $gardeAVue->inventaire_fouille ?: 'Aucun inventaire renseigné.' }}
                        </p>
                    </div>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Notification des droits</h5>
            </div>

            <div class="card-body">
                @if($gardeAVue->droits_notifies)
                    <span class="badge bg-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Droits notifiés
                    </span>
                @else
                    <span class="badge bg-warning text-dark">
                        Droits non notifiés
                    </span>
                @endif

            </div>
        </div>

    </div>

    <div class="col-lg-4">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">État de la garde à vue</h5>
            </div>

            <div class="card-body">

                @if($gardeAVue->statut == 'EN_GAV')
                    <span class="badge bg-warning text-dark fs-6">En garde à vue</span>
                @elseif($gardeAVue->statut == 'LIBERE')
                    <span class="badge bg-success fs-6">Libéré</span>
                @elseif($gardeAVue->statut == 'DEFERE_PARQUET')
                    <span class="badge bg-info text-dark fs-6">Déféré au parquet</span>
                @elseif($gardeAVue->statut == 'DETENTION_PROVISOIRE')
                    <span class="badge bg-secondary fs-6">Détention provisoire</span>
                @endif

                <hr>

                @if($gardeAVue->statut == 'EN_GAV')
                    

                    <form action="{{ route('garde-a-vues.statut', $gardeAVue) }}"
                          method="POST"
                          onsubmit="return confirm('Confirmer le changement de statut ?')">
                        @csrf
                        @method('PATCH')

                        <label class="form-label fw-semibold">Nouvelle situation</label>

                        <select name="statut" class="form-select mb-3" required>
                            <option value="">Choisir une situation</option>
                            <option value="LIBERE">Libérer</option>
                            <option value="DEFERE_PARQUET">Déférer au parquet</option>
                            <option value="DETENTION_PROVISOIRE">Détention provisoire</option>
                        </select>

                        <button type="submit" class="btn btn-primary w-100">
                            Enregistrer le changement
                        </button>
                    </form>
                @else
                    <p class="text-muted mb-0">
                        Cette garde à vue n'est plus active. Son statut ne peut plus être modifié depuis cette fiche.
                    </p>
                @endif

            </div>
        </div>

    </div>

</div>

<style>
    .alerte-clignotante {
        animation: clignoter 1s infinite;
    }

    @keyframes clignoter {
        0%, 100% {
            opacity: 1;
        }

        50% {
            opacity: 0.35;
        }
    }
</style>

@endsection
