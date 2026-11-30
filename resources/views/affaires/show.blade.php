
@extends('layouts.app')

@section('title', 'Détails de l’affaire')
@section('page-heading', 'Détails de l’affaire')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mt-2 mb-1">{{ $affaire->titre }}</h4>
        <span class="text-muted">{{ $affaire->numero_affaire }}</span>
    </div>

    @if($affaire->statut == 'OUVERTE')
        <a href="{{ route('affaires.edit', $affaire) }}" class="btn btn-warning">
            <i class="bi bi-pencil-square me-1"></i> Modifier
        </a>
    @endif

    <div class="d-flex gap-2">
        <a href="{{ route('affaires.index') }}" class="btn btn-light border">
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

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Veuillez corriger les erreurs suivantes :</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">

    <div class="col-lg-8">

        {{-- Informations générales --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-folder2-open text-primary me-2"></i>
                    Informations générales
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-4">

                    <div class="col-md-6">
                        <small class="text-muted d-block">Numéro de l'affaire</small>
                        <strong>{{ $affaire->numero_affaire }}</strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Titre</small>
                        <strong>{{ $affaire->titre }}</strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Qualification pénale</small>
                        <strong>{{ $affaire->qualification_penale }}</strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Date d'ouverture</small>
                        <strong>{{ $affaire->date_ouverture?->format('d/m/Y à H:i') }}</strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Enquêteur responsable</small>
                        <strong>
                            {{ $affaire->enqueteur->prenom ?? '' }}
                            {{ $affaire->enqueteur->nom ?? 'Non renseigné' }}
                        </strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Commissaire responsable</small>
                        <strong>
                            {{ $affaire->commissaire->prenom ?? '' }}
                            {{ $affaire->commissaire->nom ?? 'Non désigné' }}
                        </strong>
                    </div>

                </div>
            </div>
        </div>

        {{-- Plaintes associées --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-journal-text text-primary me-2"></i>
                    Plaintes associées
                    <span class="badge bg-primary ms-1">{{ $affaire->plaintes->count() }}</span>
                </h5>
            </div>

            <div class="card-body">
                @forelse($affaire->plaintes as $plainte)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong class="text-primary">{{ $plainte->numero_pv }}</strong>

                                <p class="mb-1 mt-2">
                                    <strong>Infraction :</strong>
                                    {{ $plainte->nature_infraction }}
                                </p>

                                <p class="mb-1">
                                    <strong>Victime :</strong>
                                    {{ $plainte->victime->prenom ?? '' }}
                                    {{ $plainte->victime->nom ?? 'Non renseignée' }}
                                </p>

                                <small class="text-muted">
                                    Date de dépôt :
                                    {{ $plainte->date_depot?->format('d/m/Y H:i') }}
                                </small>
                            </div>

                            <a href="{{ route('plaintes.show', $plainte) }}"
                               class="btn btn-sm btn-outline-primary">
                                Consulter
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-journal-x fs-1 d-block mb-2"></i>
                        Aucune plainte associée à cette affaire.
                    </div>
                @endforelse
            </div>
        </div>


        {{-- Auditions --}}
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-mic text-primary me-2"></i>
                    Auditions
                    <span class="badge bg-primary ms-1">
                        {{ $affaire->auditions->count() }}
                    </span>
                </h5>

                @if($affaire->statut === 'EN_COURS_INSTRUCTION')
                    <a href="{{ route('affaires.auditions.create', $affaire) }}"
                    class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>
                        Nouvelle audition
                    </a>
                @endif
            </div>

            <div class="card-body">
                @forelse($affaire->auditions as $audition)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <strong>
                                {{ $audition->personne->prenom ?? '' }}
                                {{ $audition->personne->nom ?? 'Personne inconnue' }}
                            </strong>

                            <span class="badge bg-info text-dark">
                                {{ $audition->qualite_personne }}
                            </span>
                        </div>

                        <p class="small text-muted mb-2 mt-2">
                            <i class="bi bi-calendar me-1"></i>
                            {{ $audition->date_audition?->format('d/m/Y à H:i') }}

                            <span class="mx-2">|</span>

                            Policier :
                            {{ $audition->policier->prenom ?? '' }}
                            {{ $audition->policier->nom ?? 'Non renseigné' }}
                        </p>

                        <p class="mb-0" style="white-space: pre-line;">{{ $audition->compte_rendu }}</p>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-mic-mute fs-1 d-block mb-2"></i>
                        Aucune audition enregistrée pour cette affaire.
                    </div>
                @endforelse
            </div>
        </div>


        {{-- Pièces à conviction --}}
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-box-seam text-primary me-2"></i>
                    Pièces à conviction
                    <span class="badge bg-primary ms-1">
                        {{ $affaire->piecesConviction->count() }}
                    </span>
                </h5>

                @if($affaire->statut === 'EN_COURS_INSTRUCTION')
                    <a href="{{ route('affaires.pieces.create', $affaire) }}"
                    class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>
                        Nouvelle pièce
                    </a>
                @endif
            </div>

            <div class="card-body">
                @forelse($affaire->piecesConviction as $piece)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <strong class="text-primary">
                                {{ $piece->code_scelle }}
                            </strong>

                            <small class="text-muted">
                                {{ $piece->date_saisie?->format('d/m/Y à H:i') }}
                            </small>
                        </div>

                        <p class="mt-2 mb-2">
                            {{ $piece->description }}
                        </p>

                        <p class="mb-1">
                            <strong>Emplacement :</strong>
                            {{ $piece->emplacement }}
                        </p>

                        <small class="text-muted">
                            Agent de saisie :
                            {{ $piece->agentSaisie->prenom ?? '' }}
                            {{ $piece->agentSaisie->nom ?? 'Non renseigné' }}
                        </small>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-box fs-1 d-block mb-2"></i>
                        Aucune pièce à conviction enregistrée pour cette affaire.
                    </div>
                @endforelse
            </div>
        </div>


        {{-- Gardes à vue --}}
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-person-lock text-primary me-2"></i>
                    Gardes à vue
                    <span class="badge bg-primary ms-1">
                        {{ $affaire->gardesAVue->count() }}
                    </span>
                </h5>
            </div>

            <div class="card-body">
                @forelse($affaire->gardesAVue as $gardeAVue)
                    <div class="border rounded p-3 mb-3">

                        <div class="d-flex justify-content-between align-items-start">
                            <strong class="text-primary">
                                {{ $gardeAVue->numero_ecrou }}
                            </strong>

                            @if($gardeAVue->statut === 'EN_GAV')
                                <span class="badge bg-warning text-dark">En cours</span>
                            @elseif($gardeAVue->statut === 'LIBERE')
                                <span class="badge bg-success">Libéré</span>
                            @elseif($gardeAVue->statut === 'DEFERE_PARQUET')
                                <span class="badge bg-info text-dark">Déféré au parquet</span>
                            @elseif($gardeAVue->statut === 'DETENTION_PROVISOIRE')
                                <span class="badge bg-secondary">Détention provisoire</span>
                            @endif
                        </div>

                        <p class="mb-1 mt-3">
                            <strong>Suspect :</strong>
                            {{ $gardeAVue->suspect->prenom ?? '' }}
                            {{ $gardeAVue->suspect->nom ?? 'Non renseigné' }}
                        </p>

                        <p class="mb-1">
                            <strong>Policier responsable :</strong>
                            {{ $gardeAVue->policier->prenom ?? '' }}
                            {{ $gardeAVue->policier->nom ?? 'Non renseigné' }}
                        </p>

                        <p class="mb-1">
                            <strong>Motif :</strong>
                            {{ $gardeAVue->motif }}
                        </p>

                        <p class="mb-1">
                            <strong>Début :</strong>
                            {{ $gardeAVue->date_heure_debut?->format('d/m/Y à H:i') }}
                        </p>

                        <p class="mb-0">
                            <strong>Fin légale :</strong>
                            {{ $gardeAVue->date_heure_fin_legale?->format('d/m/Y à H:i') }}
                        </p>

                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                        Aucune garde à vue associée à cette affaire.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <div class="col-lg-4">

        {{-- État de l'affaire --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">État de l'affaire</h5>
            </div>

            <div class="card-body">

                @if($affaire->statut == 'OUVERTE')
                    <span class="badge bg-primary fs-6">Ouverte</span>
                @elseif($affaire->statut == 'EN_COURS_INSTRUCTION')
                    <span class="badge bg-warning text-dark fs-6">En cours d'instruction</span>
                @elseif($affaire->statut == 'TRANSMISE_PARQUET')
                    <span class="badge bg-info text-dark fs-6">Transmise au parquet</span>
                @elseif($affaire->statut == 'CLOTUREE')
                    <span class="badge bg-success fs-6">Clôturée</span>
                @endif

                <hr>

                <small class="text-muted d-block mb-1">Résumé final</small>

                @if($affaire->note_cloture)
                    <p class="mb-0">{{ $affaire->note_cloture }}</p>
                @else
                    <p class="text-muted mb-0">Aucun résumé final pour le moment.</p>
                @endif

            </div>
        </div>

        {{-- Passage en instruction --}}
        @if($affaire->statut == 'OUVERTE')
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold">Instruction de l'affaire</h6>

                    <p class="text-muted small">
                        Confirmer le début de l'instruction de ce dossier.
                    </p>

                    <form action="{{ route('affaires.instruction', $affaire) }}"
                          method="POST"
                          onsubmit="return confirm('Confirmer le passage de cette affaire en instruction ?')">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-warning w-100">
                            <i class="bi bi-play-circle me-1"></i>
                            Commencer l'instruction
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Transmission ou clôture --}}
        @if($affaire->statut == 'EN_COURS_INSTRUCTION')
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-send text-primary me-2"></i>
                        Finalisation du dossier
                    </h6>
                </div>

                <div class="card-body">
                    <p class="text-muted small">
                        Rédiger le résumé final puis choisir la décision concernant cette affaire.
                    </p>

                    <form action="{{ route('affaires.finaliser', $affaire) }}"
                          method="POST"
                          onsubmit="return confirm('Confirmer cette décision ? Cette opération verrouillera le dossier.')">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Résumé final
                            </label>

                            <textarea name="note_cloture"
                                      class="form-control"
                                      rows="5"
                                      minlength="10"
                                      required
                                      placeholder="Présenter le résumé final de l'affaire...">{{ old('note_cloture') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Décision
                            </label>

                            <select name="decision" class="form-select" required>
                                <option value="">Choisir une décision</option>
                                <option value="TRANSMISE_PARQUET"
                                    {{ old('decision') == 'TRANSMISE_PARQUET' ? 'selected' : '' }}>
                                    Transmettre au parquet
                                </option>
                                <option value="CLOTUREE"
                                    {{ old('decision') == 'CLOTUREE' ? 'selected' : '' }}>
                                    Clôturer l'affaire
                                </option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle me-1"></i>
                            Confirmer la décision
                        </button>
                    </form>
                </div>
            </div>
        @endif

        @if(in_array($affaire->statut, ['TRANSMISE_PARQUET', 'CLOTUREE']))
            <div class="alert alert-secondary">
                <i class="bi bi-lock-fill me-1"></i>
                Ce dossier est finalisé et ne peut plus être modifié.
            </div>
        @endif

    </div>

</div>

@endsection
