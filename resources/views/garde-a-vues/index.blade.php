@extends('layouts.app')

@section('title', 'Gestion des gardes à vue')
@section('page-heading', 'Gestion des gardes à vue')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Gardes à vue</h4>
        <p class="text-muted mb-0">Suivi des personnes placées en garde à vue.</p>
    </div>

    <a href="{{ route('garde-a-vues.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Nouvelle garde à vue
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
        <form method="GET" action="{{ route('garde-a-vues.index') }}">
            <div class="row g-3">
                <div class="col-md-7">
                    <input type="text"
                           name="recherche"
                           class="form-control"
                           placeholder="Rechercher par numéro, suspect ou cellule..."
                           value="{{ request('recherche') }}">
                </div>

                <div class="col-md-3">
                    <select name="statut" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="EN_GAV" {{ request('statut') == 'EN_GAV' ? 'selected' : '' }}>En garde à vue</option>
                        <option value="LIBERE" {{ request('statut') == 'LIBERE' ? 'selected' : '' }}>Libéré</option>
                        <option value="DEFERE_PARQUET" {{ request('statut') == 'DEFERE_PARQUET' ? 'selected' : '' }}>Déféré au parquet</option>
                        <option value="DETENTION_PROVISOIRE" {{ request('statut') == 'DETENTION_PROVISOIRE' ? 'selected' : '' }}>Détention provisoire</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>

                    <a href="{{ route('garde-a-vues.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Liste des gardes à vue</h5>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Numéro d'écrou</th>
                        <th>Suspect</th>
                        <th>Affaire</th>
                        <th>Début</th>
                        <th>Fin légale</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($gardesAVue as $garde)
                        <tr>
                            <td>
                                <strong>{{ $garde->numero_ecrou }}</strong>
                            </td>

                            <td>
                                {{ $garde->suspect->prenom ?? '' }}
                                {{ $garde->suspect->nom ?? 'Non renseigné' }}
                            </td>

                            <td>{{ $garde->affaire->numero_affaire ?? 'Non renseignée' }}</td>

                            <td>{{ $garde->date_heure_debut?->format('d/m/Y H:i') }}</td>

                            <td>
                                <div>
                                    {{ $garde->date_heure_fin_legale?->format('d/m/Y H:i') }}
                                </div>

                                @if($garde->alerte)
                                    <span class="badge
                                        {{ $garde->alerte['couleur'] == 'warning' ? 'bg-warning text-dark' : 'bg-danger' }}
                                        {{ in_array($garde->alerte['niveau'], ['CRITIQUE', 'DEPASSE']) ? 'alerte-clignotante' : '' }}">
                                        @if($garde->alerte['niveau'] == 'ATTENTION')
                                            Échéance proche (36 h)
                                        @elseif($garde->alerte['niveau'] == 'CRITIQUE')
                                            Délai critique (44 h)
                                        @elseif($garde->alerte['niveau'] == 'DEPASSE')
                                            Délai dépassé (48 h)
                                        @endif
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($garde->statut == 'EN_GAV')
                                    <span class="badge bg-warning text-dark">En garde à vue</span>
                                @elseif($garde->statut == 'LIBERE')
                                    <span class="badge bg-success">Libéré</span>
                                @elseif($garde->statut == 'DEFERE_PARQUET')
                                    <span class="badge bg-info text-dark">Déféré au parquet</span>
                                @elseif($garde->statut == 'DETENTION_PROVISOIRE')
                                    <span class="badge bg-secondary">Détention provisoire</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('garde-a-vues.show', $garde) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Détails
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Aucune garde à vue enregistrée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer bg-white">
        {{ $gardesAVue->links() }}
    </div>
</div>

<style>
    .alerte-clignotante {
        animation: clignoter 1s infinite;
    }

    @keyframes clignoter {
        0%, 100% {
            opacity: 1;
        }

        50% {
            opacity: 0.35;
        }
    }
</style>

@endsection