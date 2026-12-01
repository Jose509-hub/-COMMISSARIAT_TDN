@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 fw-bold mb-0">Enregistrer un Agent & Créer son Compte</h1>
            <a href="{{ route('personnels.index') }}" class="btn btn-sm btn-outline-secondary">← Retour à l'effectif</a>
        </div>

        <div class="card p-4">
            <form action="{{ route('personnels.store') }}" method="POST">
                @csrf

                <h6 class="text-uppercase text-primary fw-bold mb-3 border-bottom pb-2">1. Identité & Fiche Signalétique</h6>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Matricule PNH</label>
                        <input type="text" name="matricule" class="form-control" value="{{ old('matricule') }}" placeholder="Ex: PNH-POL-002" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Prénom</label>
                        <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nom</label>
                        <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Sexe</label>
                        <select name="sexe" class="form-select" required>
                            <option value="M" @selected(old('sexe') === 'M')>Masculin (M)</option>
                            <option value="F" @selected(old('sexe') === 'F')>Féminin (F)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date de naissance</label>
                        <input type="date" name="date_naissance" class="form-control" value="{{ old('date_naissance') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}" placeholder="+509 ..." required>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Grade</label>
                        <input type="text" name="grade" class="form-control" value="{{ old('grade') }}" placeholder="Ex: Agent II, Inspecteur..." required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Adresse</label>
                        <input type="text" name="adresse" class="form-control" value="{{ old('adresse') }}" placeholder="Cap-Haïtien..." required>
                    </div>
                </div>

                <h6 class="text-uppercase text-primary fw-bold mb-3 border-bottom pb-2">2. Affectation Initiale</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Unité ou Service</label>
                        <input type="text" name="unite_ou_service" class="form-control" value="{{ old('unite_ou_service') }}" placeholder="Ex: Police Judiciaire, Accueil..." required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Poste occupé</label>
                        <input type="text" name="poste" class="form-control" value="{{ old('poste') }}" placeholder="Ex: Enquêteur OPJ, Chef de poste..." required>
                    </div>
                </div>

                <h6 class="text-uppercase text-primary fw-bold mb-3 border-bottom pb-2">3. Compte d'Accès Système</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Adresse Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Rôle Système</label>
                        <select name="role" class="form-select" required>
                            @foreach(['Agent', 'Policier', 'Commissaire', 'Admin'] as $role)
                                <option value="{{ $role }}" @selected(old('role') === $role)>{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Mot de passe initial (12 car. min.)</label>
                        <input type="password" name="password" class="form-control" placeholder="Maj, min, chiffre, spécial" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-check-lg me-1"></i> Créer la fiche et activer le compte
                </button>
            </form>
        </div>
    </div>
</div>
@endsection