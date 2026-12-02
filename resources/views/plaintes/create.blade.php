@extends('layouts.app')

@section('title', 'Enregistrer une plainte')
@section('page-heading', 'Nouvelle plainte')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Enregistrement d'une plainte</h4>
    <p class="text-muted">
        Remplissez les informations relatives aux faits signalés.
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('plaintes.store') }}" method="POST">
            @csrf

            {{-- Informations générales --}}
            <h6 class="text-primary fw-bold mb-3">
                <i class="bi bi-file-earmark-text me-2"></i>
                Informations générales
            </h6>

            <div class="row g-3">

                {{-- Policier --}}
                <div class="col-md-6">
                    <label class="form-label">Policier responsable *</label>

                    <select name="policier_id"
                            class="form-select @error('policier_id') is-invalid @enderror"
                            required>

                        <option value="">Sélectionner un policier</option>

                        @foreach($policiers as $policier)
                            <option value="{{ $policier->id }}"
                                {{ old('policier_id') == $policier->id ? 'selected' : '' }}>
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

                {{-- Victime + Bouton raccourci Nouveau citoyen --}}
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label mb-0">Victime *</label>
                        <a href="{{ route('personnes.create', ['redirect_to' => route('plaintes.create')]) }}"
                           class="btn btn-sm btn-outline-primary py-0 px-2">
                            <i class="bi bi-person-plus me-1"></i> Nouveau citoyen
                        </a>
                    </div>

                    <select name="victime_id"
                            class="form-select @error('victime_id') is-invalid @enderror"
                            required>

                        <option value="">Sélectionner une victime</option>

                        @foreach($personnes as $personne)
                            <option value="{{ $personne->id }}"
                                {{ (old('victime_id') ?? request('victime_id')) == $personne->id ? 'selected' : '' }}>
                                {{ $personne->prenom }}
                                {{ mb_strtoupper($personne->nom) }}
                            </option>
                        @endforeach

                    </select>

                    @error('victime_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Date de dépôt --}}
                <div class="col-md-6">
                    <label class="form-label">Date et heure du dépôt *</label>

                    <input type="datetime-local"
                           name="date_depot"
                           class="form-control @error('date_depot') is-invalid @enderror"
                           value="{{ old('date_depot', now()->format('Y-m-d\TH:i')) }}"
                           required>

                    @error('date_depot')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Date des faits --}}
                <div class="col-md-6">
                    <label class="form-label">Date et heure des faits *</label>

                    <input type="datetime-local"
                           name="date_faits"
                           class="form-control @error('date_faits') is-invalid @enderror"
                           value="{{ old('date_faits') }}"
                           required>

                    @error('date_faits')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-4">

            {{-- Informations sur les faits --}}
            <h6 class="text-primary fw-bold mb-3">
                <i class="bi bi-geo-alt me-2"></i>
                Informations sur les faits
            </h6>

            <div class="row g-3">

                {{-- Lieu --}}
                <div class="col-md-6">
                    <label class="form-label">Lieu des faits *</label>

                    <input type="text"
                           name="lieu_faits"
                           class="form-control @error('lieu_faits') is-invalid @enderror"
                           value="{{ old('lieu_faits') }}"
                           placeholder="Ex : Delmas 33, Port-au-Prince"
                           required>

                    @error('lieu_faits')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nature de l'infraction --}}
                <div class="col-md-6">
                    <label class="form-label">Nature de l'infraction *</label>

                    <input type="text"
                           name="nature_infraction"
                           class="form-control @error('nature_infraction') is-invalid @enderror"
                           value="{{ old('nature_infraction') }}"
                           placeholder="Ex : Vol, escroquerie..."
                           required>

                    @error('nature_infraction')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="col-12">
                    <label class="form-label">Description détaillée des faits *</label>

                    <textarea name="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="5"
                              placeholder="Décrivez les faits signalés..."
                              required>{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-4">

            {{-- Boutons --}}
            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('plaintes.index') }}"
                   class="btn btn-light border">
                    Annuler
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Enregistrer comme brouillon
                </button>

            </div>

        </form>

    </div>
</div>

@endsection