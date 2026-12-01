
@extends('layouts.app')

@section('title', 'Détails de la personne')
@section('page-heading', 'Détails de la personne')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Informations du citoyen</h4>
        <p class="text-muted mb-0">Consultez les détails de cette personne.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('personnes.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
        
        <a href="{{ route('personnes.edit', $personne) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> Modifier
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="d-flex align-items-center mb-4">
            <div class="rounded-circle bg-primary-subtle text-primary p-3 me-3">
                <i class="bi bi-person-fill fs-2"></i>
            </div>

            <div>
                <h4 class="fw-bold mb-1">{{ $personne->nom_complet }}</h4>
                <span class="text-muted">Identifiant : #{{ $personne->id }}</span>
            </div>
        </div>

        <hr>

        <h6 class="text-primary fw-bold mb-3">Informations personnelles</h6>

        <div class="row g-4">
            <div class="col-md-6">
                <small class="text-muted d-block">Nom</small>
                <strong>{{ $personne->nom }}</strong>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block">Prénom</small>
                <strong>{{ $personne->prenom }}</strong>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block">Sexe</small>
                <strong>{{ $personne->sexe === 'M' ? 'Masculin' : 'Féminin' }}</strong>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block">Date de naissance</small>
                <strong>{{ $personne->date_naissance->format('d/m/Y') }}</strong>
            </div>
        </div>

        <hr class="my-4">

        <h6 class="text-primary fw-bold mb-3">Pièce d'identité</h6>

        <div class="row g-4">
            <div class="col-md-6">
                <small class="text-muted d-block">Possède une pièce d'identité</small>
                <strong>{{ $personne->a_piece_identite ? 'Oui' : 'Non' }}</strong>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block">Type de pièce</small>
                <strong>{{ $personne->type_piece }}</strong>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block">Numéro de pièce</small>
                <strong>{{ $personne->numero_piece }}</strong>
            </div>
        </div>

        <hr class="my-4">

        <h6 class="text-primary fw-bold mb-3">Coordonnées</h6>

        <div class="row g-4">
            <div class="col-md-6">
                <small class="text-muted d-block">Commune</small>
                <strong>{{ $personne->commune }}</strong>
            </div>

            <div class="col-md-6">
                <small class="text-muted d-block">Téléphone</small>
                <strong>{{ $personne->telephone ?? 'Non renseigné' }}</strong>
            </div>

            <div class="col-12">
                <small class="text-muted d-block">Adresse complète</small>
                <strong>{{ $personne->adresse_complete }}</strong>
            </div>
        </div>

        <hr class="my-4">

        <div class="row">
            <div class="col-md-6">
                <small class="text-muted d-block">Date d'enregistrement</small>
                <strong>{{ $personne->created_at->format('d/m/Y à H:i') }}</strong>
            </div>
        </div>

    </div>
</div>

@endsection
