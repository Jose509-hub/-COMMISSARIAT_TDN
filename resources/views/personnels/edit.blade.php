@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 fw-bold mb-0">Modifier {{ $personnel->prenom }} {{ $personnel->nom }} ({{ $personnel->matricule }})</h1>
            <a href="{{ route('personnels.index') }}" class="btn btn-sm btn-outline-secondary">← Retour à l'effectif</a>
        </div>

        <div class="card p-4">
            <form action="{{ route('personnels.update', $personnel) }}" method="POST">
                @csrf
                @method('PUT')

                <h6 class="text-uppercase text-primary fw-bold mb-3 border-bottom pb-2">1. Informations du Personnel</h6>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Matricule PNH</label>
                        <input type="text" name="matricule" class="form-control" value="{{ old('matricule', $personnel->matricule) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Prénom</label>
                        <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $personnel->prenom) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nom</label>
                        <input type="text" name="nom" class="form-control" value="{{ old('nom', $personnel->nom) }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Grade</label>
                        <input type="text" name="grade" class="form-control" value="{{ old('grade', $personnel->grade) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="text" name="telephone" class="form-control" value="{{ old('telephone', $personnel->telephone) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Solde congés (jours)</label>
                        <input type="number" name="solde_conges" class="form-control" value="{{ old('solde_conges', $personnel->solde_conges) }}" min="0" required>
                    </div>
                </div>

                <h6 class="text-uppercase text-primary fw-bold mb-3 border-bottom pb-2">2. Nouvelle Affectation (optionnel — clôture la précédente)</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nouvelle Unité / Service</label>
                        <input type="text" name="unite_ou_service" class="form-control" value="{{ old('unite_ou_service') }}" placeholder="Laisser vide si inchangé">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nouveau Poste</label>
                        <input type="text" name="poste" class="form-control" value="{{ old('poste') }}" placeholder="Laisser vide si inchangé">
                    </div>
                </div>

                <h6 class="text-uppercase text-primary fw-bold mb-3 border-bottom pb-2">3. Compte Utilisateur & Sécurité</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Rôle Système</label>
                        <select name="role" class="form-select" required>
                            @foreach(['Agent', 'Policier', 'Commissaire', 'Admin'] as $role)
                                <option value="{{ $role }}" @selected(old('role', $personnel->user?->role) === $role)>{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Statut du compte (RG-01)</label>
                        <select name="est_actif" class="form-select" required>
                            <option value="1" @selected(old('est_actif', $personnel->user?->est_actif) == 1)>Actif (Autorisé)</option>
                            <option value="0" @selected(old('est_actif', $personnel->user?->est_actif) == 0)>Désactivé / Suspendu</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nouveau mot de passe (optionnel)</label>
                        <input type="password" name="password" class="form-control" placeholder="Laisser vide si inchangé">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i> Enregistrer les modifications
                </button>
            </form>
        </div>
    </div>
</div>
@endsection