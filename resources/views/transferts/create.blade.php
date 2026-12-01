
@extends('layouts.app')

@section('title', 'Nouveau transfert')
@section('page-heading', 'Enregistrement d’un transfert')

@section('content')

<div class="mb-4">
    <a href="{{ route('transferts.index') }}" class="text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Retour à la liste
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-truck text-primary me-2"></i>
            Informations du transfert
        </h5>
    </div>

    <div class="card-body">

        <form action="{{ route('transferts.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Personne à transférer *</label>

                    <select name="garde_a_vue_id"
                        class="form-select @error('garde_a_vue_id') is-invalid @enderror"
                        required>
                        <option value="">Sélectionner une personne</option>

                        @foreach($gardesAVue as $garde)
                            <option value="{{ $garde->id }}"
                                {{ old('garde_a_vue_id') == $garde->id ? 'selected' : '' }}>
                                {{ $garde->suspect->prenom ?? '' }}
                                {{ $garde->suspect->nom ?? 'Nom inconnu' }}
                                — {{ $garde->numero_ecrou }}
                                ({{ $garde->statut == 'EN_GAV' ? 'En garde à vue' : 'Détention provisoire' }})
                            </option>
                        @endforeach
                    </select>

                    @if($gardesAVue->isEmpty())
                        <small class="text-danger">
                            Aucune personne admissible au transfert n'est disponible.
                        </small>
                    @endif

                    @error('garde_a_vue_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Véhicule *</label>

                    <select name="vehicule_id"
                        class="form-select @error('vehicule_id') is-invalid @enderror"
                        required>
                        <option value="">Sélectionner un véhicule</option>

                        @foreach($vehicules as $vehicule)
                            <option value="{{ $vehicule->id }}"
                                {{ old('vehicule_id') == $vehicule->id ? 'selected' : '' }}>
                                {{ $vehicule->code_equipement }}
                                — {{ $vehicule->numero_serie_ou_plaque }}
                            </option>
                        @endforeach
                    </select>

                    @if($vehicules->isEmpty())
                        <small class="text-danger">
                            Aucun véhicule opérationnel et disponible.
                        </small>
                    @endif

                    @error('vehicule_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Destination *</label>

                    <input type="text"
                           name="destination"
                           class="form-control @error('destination') is-invalid @enderror"
                           value="{{ old('destination') }}"
                           placeholder="Ex. : Commissariat central"
                           required>

                    @error('destination')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Date et heure prévues *</label>

                    <input type="datetime-local"
                           name="date_heure_prevue"
                           class="form-control @error('date_heure_prevue') is-invalid @enderror"
                           value="{{ old('date_heure_prevue') }}"
                           required>

                    @error('date_heure_prevue')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        Policiers chargés de l'escorte *
                    </label>

                    <select name="personnel_ids[]"
                            class="form-select @error('personnel_ids') is-invalid @enderror"
                            multiple
                            size="6"
                            required>
                        @foreach($personnels as $personnel)
                            <option value="{{ $personnel->id }}"
                                {{ in_array($personnel->id, old('personnel_ids', [])) ? 'selected' : '' }}>
                                {{ $personnel->matricule }}
                                — {{ $personnel->prenom }} {{ $personnel->nom }}
                                ({{ $personnel->grade }})
                            </option>
                        @endforeach
                    </select>

                    <small class="text-muted">
                        Maintenez la touche Ctrl pour sélectionner plusieurs policiers.
                        Deux policiers au minimum sont obligatoires.
                    </small>

                    @if($personnels->count() < 2)
                        <div class="text-danger small mt-1">
                            Il faut au moins deux policiers enregistrés pour organiser un transfert.
                        </div>
                    @endif

                    @error('personnel_ids')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    @error('personnel_ids.*')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="alert alert-info mt-4">
                <i class="bi bi-info-circle me-1"></i>
                Le numéro d'ordre sera généré automatiquement.
                Le transfert sera enregistré avec le statut « Planifié ».
                Au moins deux policiers et un véhicule disponible sont nécessaires.
                La vérification des conflits d'affectation utilise un créneau technique de deux heures.
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('transferts.index') }}"
                   class="btn btn-outline-secondary">
                    Annuler
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Enregistrer le transfert
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
