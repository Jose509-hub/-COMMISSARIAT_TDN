
@extends('layouts.app')

@section('title', 'Gestion des transferts')
@section('page-heading', 'Gestion des transferts')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Transferts</h4>
        <p class="text-muted mb-0">Suivi des transferts de personnes et des équipes d'escorte.</p>
    </div>

    <a href="{{ route('transferts.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Nouveau transfert
    </a>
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

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('transferts.index') }}">
            <div class="row g-3">
                <div class="col-md-7">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Rechercher par numéro d'ordre ou destination..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="statut" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="PLANIFIE" {{ request('statut') == 'PLANIFIE' ? 'selected' : '' }}>
                            Planifié
                        </option>
                        <option value="EN_COURS" {{ request('statut') == 'EN_COURS' ? 'selected' : '' }}>
                            En cours
                        </option>
                        <option value="TERMINE" {{ request('statut') == 'TERMINE' ? 'selected' : '' }}>
                            Terminé
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>

                    <a href="{{ route('transferts.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Liste des transferts</h5>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Numéro d'ordre</th>
                        <th>Personne transférée</th>
                        <th>Destination</th>
                        <th>Véhicule</th>
                        <th>Date prévue</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transferts as $transfert)
                        <tr>
                            <td>
                                <strong>{{ $transfert->numero_ordre }}</strong>
                            </td>

                            <td>
                                {{ $transfert->gardeAVue->suspect->prenom ?? '' }}
                                {{ $transfert->gardeAVue->suspect->nom ?? 'Non renseigné' }}
                            </td>

                            <td>{{ $transfert->destination }}</td>

                            <td>
                                {{ $transfert->vehicule->numero_serie_ou_plaque ?? 'Non renseigné' }}
                            </td>

                            <td>
                                {{ $transfert->date_heure_prevue?->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                @if($transfert->statut == 'PLANIFIE')
                                    <span class="badge bg-warning text-dark">Planifié</span>
                                @elseif($transfert->statut == 'EN_COURS')
                                    <span class="badge bg-info text-dark">En cours</span>
                                @elseif($transfert->statut == 'TERMINE')
                                    <span class="badge bg-success">Terminé</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('transferts.show', $transfert) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Détails
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Aucun transfert enregistré.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer bg-white">
        {{ $transferts->links() }}
    </div>
</div>

@endsection
