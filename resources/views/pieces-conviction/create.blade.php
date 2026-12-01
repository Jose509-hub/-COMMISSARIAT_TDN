
@extends('layouts.app')

@section('title', 'Nouvelle pièce à conviction')
@section('page-heading', 'Enregistrer une pièce à conviction')

@section('content')

<div class="mb-4">
    <a href="{{ route('affaires.show', $affaire) }}"
       class="text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>
        Retour à l'affaire
    </a>

    <h4 class="fw-bold mt-2 mb-1">Nouvelle pièce à conviction</h4>

    <p class="text-muted mb-0">
        Affaire : {{ $affaire->numero_affaire }} - {{ $affaire->titre }}
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-box-seam text-primary me-2"></i>
            Informations de la pièce
        </h5>
    </div>

    <div class="card-body">

        <form action="{{ route('affaires.pieces.store', $affaire) }}"
              method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Agent responsable de la saisie
                    </label>

                    <select name="agent_saisie_id" class="form-select" required>
                        <option value="">Choisir un agent</option>

                        @foreach($personnels as $personnel)
                            <option value="{{ $personnel->id }}"
                                {{ old('agent_saisie_id') == $personnel->id ? 'selected' : '' }}>
                                {{ $personnel->prenom }} {{ $personnel->nom }}
                                - {{ $personnel->matricule }}
                            </option>
                        @endforeach
                    </select>

                    @error('agent_saisie_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Date et heure de saisie
                    </label>

                    <input type="datetime-local"
                           name="date_saisie"
                           class="form-control"
                           value="{{ old('date_saisie') }}"
                           max="{{ now()->format('Y-m-d\TH:i') }}"
                           required>

                    @error('date_saisie')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        Description de la pièce
                    </label>

                    <textarea name="description"
                              class="form-control"
                              rows="4"
                              minlength="5"
                              required
                              placeholder="Décrire la pièce à conviction...">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        Emplacement de conservation
                    </label>

                    <input type="text"
                           name="emplacement"
                           class="form-control"
                           maxlength="255"
                           value="{{ old('emplacement') }}"
                           placeholder="Ex. : Salle des scellés, armoire 02..."
                           required>

                    @error('emplacement')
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
                    Enregistrer la pièce
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
