@extends('layouts.app')

@section('title', 'Modifier une plainte')
@section('page-heading', 'Modification d’une plainte')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Modifier les informations</h4>
    <p class="text-muted">
        Corrigez les informations de la plainte sélectionnée.
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('plaintes.update', $plainte) }}" method="POST">
            @csrf
            @method('PUT')

            <h6 class="text-primary fw-bold mb-3">
                <i class="bi bi-file-earmark-text me-2"></i>
                Informations générales
            </h6>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Policier responsable *</label>

                    <select name="policier_id"
                            class="form-select @error('policier_id') is-invalid @enderror"
                            required>

                        <option value="">Sélectionner un policier</option>

                        @foreach($policiers as $policier)
                            <option value="{{ $policier->id }}"
                                {{ old('policier_id', $plainte->policier_id) == $policier->id ? 'selected' : '' }}>
                                {{ $policier->matricule }} -
                                {{ $policier->prenom }} {{ $policier->nom }}
                                ({{ $policier->grade }})
                            </option>
                        @endforeach

                    </select>

                    @error('policier_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Victime *</label>

                    <select name="victime_id"
                            class="form-select @error('victime_id') is-invalid @enderror"
                            required>

                        <option value="">Sélectionner une victime</option>

                        @foreach($personnes as $personne)
                            <option value="{{ $personne->id }}"
                                {{ old('victime_id', $plainte->victime_id) == $personne->id ? 'selected' : '' }}>
                                {{ $personne->prenom }}
                                {{ mb_strtoupper($personne->nom) }}
                            </option>
                        @endforeach

                    </select>

                    @error('victime_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Date et heure du dépôt *</label>

                    <input type="datetime-local"
                           name="date_depot"
                           class="form-control @error('date_depot') is-invalid @enderror"
                           value="{{ old('date_depot', $plainte->date_depot->format('Y-m-d\TH:i')) }}"
                           required>

                    @error('date_depot')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Date et heure des faits *</label>

                    <input type="datetime-local"
                           name="date_faits"
                           class="form-control @error('date_faits') is-invalid @enderror"
                           value="{{ old('date_faits', $plainte->date_faits->format('Y-m-d\TH:i')) }}"
                           required>

                    @error('date_faits')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-4">

            <h6 class="text-primary fw-bold mb-3">
                <i class="bi bi-geo-alt me-2"></i>
                Informations sur les faits
            </h6>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Lieu des faits *</label>

                    <input type="text"
                           name="lieu_faits"
                           class="form-control @error('lieu_faits') is-invalid @enderror"
                           value="{{ old('lieu_faits', $plainte->lieu_faits) }}"
                           required>

                    @error('lieu_faits')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nature de l'infraction *</label>

                    <input type="text"
                           name="nature_infraction"
                           class="form-control @error('nature_infraction') is-invalid @enderror"
                           value="{{ old('nature_infraction', $plainte->nature_infraction) }}"
                           required>

                    @error('nature_infraction')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Description détaillée des faits *</label>

                    <textarea name="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="5"
                              required>{{ old('description', $plainte->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('plaintes.show', $plainte) }}"
                   class="btn btn-light border">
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