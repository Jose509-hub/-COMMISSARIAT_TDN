
@extends('layouts.app')

@section('title', 'Détails du transfert')
@section('page-heading', 'Détails du transfert')

@section('content')

<div class="mb-4">
    <a href="{{ route('transferts.index') }}" class="text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Retour à la liste
    </a>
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


<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            Transfert {{ $transfert->numero_ordre }}
        </h4>
        <p class="text-muted mb-0">
            Informations détaillées sur le transfert.
        </p>
    </div>

    @if($transfert->statut == 'PLANIFIE')
        <span class="badge bg-warning text-dark fs-6">Planifié</span>
    @elseif($transfert->statut == 'EN_COURS')
        <span class="badge bg-info text-dark fs-6">En cours</span>
    @elseif($transfert->statut == 'TERMINE')
        <span class="badge bg-success fs-6">Terminé</span>
    @endif

    <a href="{{ route('transferts.ordre-pdf', $transfert) }}"
    target="_blank"
    class="btn btn-outline-danger">
        <i class="bi bi-file-earmark-pdf me-1"></i>
        Générer l'ordre de transfert PDF
    </a>
</div>


<div class="row g-4">

    {{-- Informations générales --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-file-text text-primary me-2"></i>
                    Informations générales
                </h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <small class="text-muted">Numéro d'ordre</small>
                    <div class="fw-semibold">{{ $transfert->numero_ordre }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Destination</small>
                    <div class="fw-semibold">{{ $transfert->destination }}</div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Date et heure prévues</small>
                    <div class="fw-semibold">
                        {{ $transfert->date_heure_prevue?->format('d/m/Y à H:i') }}
                    </div>
                </div>

                <div>
                    <small class="text-muted">Statut</small>
                    <div class="fw-semibold">
                        @if($transfert->statut == 'PLANIFIE')
                            Planifié
                        @elseif($transfert->statut == 'EN_COURS')
                            En cours
                        @elseif($transfert->statut == 'TERMINE')
                            Terminé
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    
    {{-- Personne transférée --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-person text-primary me-2"></i>
                    Personne transférée
                </h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <small class="text-muted">Nom complet</small>
                    <div class="fw-semibold">
                        {{ $transfert->gardeAVue->suspect->prenom ?? '' }}
                        {{ $transfert->gardeAVue->suspect->nom ?? 'Non renseigné' }}
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Numéro d'écrou</small>
                    <div class="fw-semibold">
                        {{ $transfert->gardeAVue->numero_ecrou ?? 'Non renseigné' }}
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Affaire concernée</small>
                    <div class="fw-semibold">
                        {{ $transfert->gardeAVue->affaire->numero_affaire ?? 'Non renseignée' }}
                    </div>
                </div>

                <div>
                    <small class="text-muted">Situation</small>
                    <div>
                        @if($transfert->gardeAVue->statut == 'EN_GAV')
                            <span class="badge bg-warning text-dark">En garde à vue</span>
                        @elseif($transfert->gardeAVue->statut == 'DETENTION_PROVISOIRE')
                            <span class="badge bg-secondary">Détention provisoire</span>
                        @else
                            <span class="badge bg-light text-dark">
                                {{ $transfert->gardeAVue->statut ?? 'Non renseignée' }}
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Véhicule --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-truck text-primary me-2"></i>
                    Véhicule affecté
                </h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <small class="text-muted">Code équipement</small>
                    <div class="fw-semibold">
                        {{ $transfert->vehicule->code_equipement ?? 'Non renseigné' }}
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Numéro de série ou plaque</small>
                    <div class="fw-semibold">
                        {{ $transfert->vehicule->numero_serie_ou_plaque ?? 'Non renseigné' }}
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Catégorie</small>
                    <div class="fw-semibold">
                        {{ $transfert->vehicule->categorie ?? 'Non renseignée' }}
                    </div>
                </div>

                <div>
                    <small class="text-muted">État du véhicule</small>
                    <div>
                        @if($transfert->vehicule->etat == 'OPERATIONNEL')
                            <span class="badge bg-success">Opérationnel</span>
                        @elseif($transfert->vehicule->etat == 'EN_MAINTENANCE')
                            <span class="badge bg-warning text-dark">En maintenance</span>
                        @elseif($transfert->vehicule->etat == 'HORS_SERVICE')
                            <span class="badge bg-danger">Hors service</span>
                        @else
                            <span class="badge bg-secondary">Non renseigné</span>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Personnel d'escorte --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-people text-primary me-2"></i>
                    Policiers chargés de l'escorte
                </h5>
            </div>

            <div class="card-body">

                @forelse($personnels as $personnel)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                        <div>
                            <div class="fw-semibold">
                                {{ $personnel->prenom }} {{ $personnel->nom }}
                            </div>

                            <small class="text-muted">
                                {{ $personnel->matricule }}
                            </small>
                        </div>

                        <span class="badge bg-light text-dark">
                            {{ $personnel->grade }}
                        </span>
                    </div>
                @empty
                    <p class="text-muted mb-0">
                        Aucun policier d'escorte renseigné.
                    </p>
                @endforelse

            </div>
        </div>
    </div>

</div>

{{-- Gestion du statut du transfert --}}
<div class="card shadow-sm border-0 mt-4">
    <div class="card-body">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-arrow-repeat text-primary me-2"></i>
            Gestion du transfert
        </h5>

        @if($transfert->statut === 'PLANIFIE')

            <p class="text-muted">
                Ce transfert est planifié. Vous pouvez le démarrer lorsque le déplacement commence.
            </p>

            <form action="{{ route('transferts.statut', $transfert) }}"
                  method="POST"
                  onsubmit="return confirm('Voulez-vous démarrer ce transfert ?')">
                @csrf
                @method('PATCH')

                <input type="hidden" name="statut" value="EN_COURS">

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-play-circle me-1"></i>
                    Démarrer le transfert
                </button>
            </form>

        @elseif($transfert->statut === 'EN_COURS')

            <p class="text-muted">
                Le transfert est actuellement en cours. Vous pouvez le terminer à la fin du déplacement.
            </p>

            <form action="{{ route('transferts.statut', $transfert) }}"
                  method="POST"
                  onsubmit="return confirm('Voulez-vous terminer ce transfert ? Le véhicule sera libéré.')">
                @csrf
                @method('PATCH')

                <input type="hidden" name="statut" value="TERMINE">

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i>
                    Terminer le transfert
                </button>
            </form>

        @else

            <div class="alert alert-success mb-0">
                <i class="bi bi-check-circle me-2"></i>
                Ce transfert est terminé. Le véhicule a été libéré.
            </div>

        @endif

        @error('statut')
            <div class="text-danger small mt-2">
                {{ $message }}
            </div>
        @enderror

    </div>
</div>


@endsection
