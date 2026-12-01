
@extends('layouts.app')

@section('title', 'Nouvelle audition')
@section('page-heading', 'Enregistrer une audition')

@section('content')

<div class="mb-4">
    <a href="{{ route('affaires.show', $affaire) }}"
       class="text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>
        Retour à l'affaire
    </a>

    <h4 class="fw-bold mt-2 mb-1">Nouvelle audition</h4>
    <p class="text-muted mb-0">
        Affaire : {{ $affaire->numero_affaire }} - {{ $affaire->titre }}
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-mic text-primary me-2"></i>
            Informations de l'audition
        </h5>
    </div>

    <div class="card-body">

        <form action="{{ route('affaires.auditions.store', $affaire) }}"
              method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Personne auditionnée
                    </label>

                    <select name="personne_id" class="form-select" required>
                        <option value="">Choisir une personne</option>

                        @foreach($personnes as $personne)
                            <option value="{{ $personne->id }}"
                                {{ old('personne_id') == $personne->id ? 'selected' : '' }}>
                                {{ $personne->prenom }} {{ $personne->nom }}
                            </option>
                        @endforeach
                    </select>

                    @error('personne_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Policier responsable
                    </label>

                    <select name="policier_id" class="form-select" required>
                        <option value="">Choisir un policier</option>

                        @foreach($personnels as $personnel)
                            <option value="{{ $personnel->id }}"
                                {{ old('policier_id') == $personnel->id ? 'selected' : '' }}>
                                {{ $personnel->prenom }} {{ $personnel->nom }}
                                - {{ $personnel->matricule }}
                            </option>
                        @endforeach
                    </select>

                    @error('policier_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Date et heure de l'audition
                    </label>

                    <input type="datetime-local"
                           name="date_audition"
                           class="form-control"
                           value="{{ old('date_audition') }}"
                           required>

                    @error('date_audition')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Qualité de la personne
                    </label>

                    <select name="qualite_personne" class="form-select" required>
                        <option value="">Choisir une qualité</option>

                        <option value="VICTIME"
                            {{ old('qualite_personne') == 'VICTIME' ? 'selected' : '' }}>
                            Victime
                        </option>

                        <option value="TEMOIN"
                            {{ old('qualite_personne') == 'TEMOIN' ? 'selected' : '' }}>
                            Témoin
                        </option>

                        <option value="SUSPECT"
                            {{ old('qualite_personne') == 'SUSPECT' ? 'selected' : '' }}>
                            Suspect
                        </option>
                    </select>

                    @error('qualite_personne')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        Compte rendu de l'audition
                    </label>

                    <textarea name="compte_rendu"
                              class="form-control"
                              rows="6"
                              required
                              minlength="10"
                              placeholder="Saisir le compte rendu de l'audition...">{{ old('compte_rendu') }}</textarea>

                    @error('compte_rendu')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('affaires.show', $affaire) }}"
                   class="btn btn-light border">
                    Annuler
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Enregistrer l'audition
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
