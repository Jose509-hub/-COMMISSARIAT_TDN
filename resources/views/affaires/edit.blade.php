
@extends('layouts.app')

@section('title', 'Modifier une affaire')
@section('page-heading', 'Modification d’une affaire')

@section('content')

<div class="mb-4">
    <a href="{{ route('affaires.show', $affaire) }}" class="text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Retour aux détails
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-pencil-square text-warning me-2"></i>
            Modifier {{ $affaire->numero_affaire }}
        </h5>
    </div>

    <div class="card-body p-4">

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

        <form action="{{ route('affaires.update', $affaire) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Titre de l'affaire *</label>
                    <input type="text"
                           name="titre"
                           class="form-control"
                           value="{{ old('titre', $affaire->titre) }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Qualification pénale *</label>
                    <input type="text"
                           name="qualification_penale"
                           class="form-control"
                           value="{{ old('qualification_penale', $affaire->qualification_penale) }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Enquêteur responsable *</label>
                    <select name="enqueteur_id" class="form-select" required>
                        <option value="">Sélectionner un enquêteur</option>

                        @foreach($personnels as $personnel)
                            <option value="{{ $personnel->id }}"
                                {{ old('enqueteur_id', $affaire->enqueteur_id) == $personnel->id ? 'selected' : '' }}>
                                {{ $personnel->prenom }} {{ $personnel->nom }}
                                — {{ $personnel->matricule }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Commissaire responsable *</label>
                    <select name="commissaire_id" class="form-select" required>
                        <option value="">Sélectionner un commissaire</option>

                        @foreach($personnels as $personnel)
                            <option value="{{ $personnel->id }}"
                                {{ old('commissaire_id', $affaire->commissaire_id) == $personnel->id ? 'selected' : '' }}>
                                {{ $personnel->prenom }} {{ $personnel->nom }}
                                — {{ $personnel->grade }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <hr>
                    <h6 class="fw-bold">Plaintes associées</h6>
                    <p class="text-muted small">
                        Cochez les plaintes que vous souhaitez associer à cette affaire.
                    </p>

                    @php
                        $plaintesSelectionnees = old(
                            'plaintes',
                            $affaire->plaintes->pluck('id')->toArray()
                        );
                    @endphp

                    @forelse($plaintes as $plainte)
                        <div class="form-check border rounded p-3 ps-5 mb-2">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="plaintes[]"
                                value="{{ $plainte->id }}"
                                id="plainte{{ $plainte->id }}"
                                {{ in_array($plainte->id, $plaintesSelectionnees) ? 'checked' : '' }}
                            >

                            <label class="form-check-label w-100" for="plainte{{ $plainte->id }}">
                                <strong>{{ $plainte->numero_pv }}</strong>
                                <span class="text-muted">— {{ $plainte->nature_infraction }}</span>
                                <br>
                                <small class="text-muted">
                                    Victime :
                                    {{ $plainte->victime->prenom ?? '' }}
                                    {{ $plainte->victime->nom ?? 'Non renseignée' }}
                                </small>
                            </label>
                        </div>
                    @empty
                        <div class="alert alert-info">
                            Aucune plainte officiellement enregistrée n'est disponible.
                        </div>
                    @endforelse
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('affaires.show', $affaire) }}" class="btn btn-light border">
                    Annuler
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Enregistrer les modifications
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
