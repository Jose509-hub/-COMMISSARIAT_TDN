
@extends('layouts.app')

@section('title', 'Gestion des affaires')
@section('page-heading', 'Gestion des affaires')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Liste des affaires</h4>
        <p class="text-muted mb-0">Gestion et suivi des dossiers judiciaires</p>
    </div>

    <a href="{{ route('affaires.create') }}" class="btn btn-primary">
        <i class="bi bi-folder-plus me-1"></i>
        Nouvelle affaire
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
        <form action="{{ route('affaires.index') }}" method="GET">
            <div class="row g-3">

                <div class="col-md-7">
                    <label class="form-label fw-semibold">Rechercher</label>
                    <input
                        type="text"
                        name="recherche"
                        class="form-control"
                        placeholder="Numéro, titre ou qualification pénale..."
                        value="{{ request('recherche') }}"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="OUVERTE" {{ request('statut') == 'OUVERTE' ? 'selected' : '' }}>Ouverte</option>
                        <option value="EN_COURS_INSTRUCTION" {{ request('statut') == 'EN_COURS_INSTRUCTION' ? 'selected' : '' }}>En instruction</option>
                        <option value="TRANSMISE_PARQUET" {{ request('statut') == 'TRANSMISE_PARQUET' ? 'selected' : '' }}>Transmise au parquet</option>
                        <option value="CLOTUREE" {{ request('statut') == 'CLOTUREE' ? 'selected' : '' }}>Clôturée</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-search me-1"></i> Filtrer
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-folder2-open text-primary me-2"></i>
            Affaires enregistrées
        </h5>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Numéro</th>
                        <th>Titre</th>
                        <th>Qualification pénale</th>
                        <th>Enquêteur</th>
                        <th>Date d'ouverture</th>
                        <th>Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($affaires as $affaire)
                        <tr>
                            <td class="fw-semibold text-primary">
                                {{ $affaire->numero_affaire }}
                            </td>

                            <td>{{ $affaire->titre }}</td>

                            <td>{{ $affaire->qualification_penale }}</td>

                            <td>
                                {{ $affaire->enqueteur->prenom ?? '' }}
                                {{ $affaire->enqueteur->nom ?? 'Non renseigné' }}
                            </td>

                            <td>
                                {{ $affaire->date_ouverture?->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                @if($affaire->statut == 'OUVERTE')
                                    <span class="badge bg-primary">Ouverte</span>
                                @elseif($affaire->statut == 'EN_COURS_INSTRUCTION')
                                    <span class="badge bg-warning text-dark">En instruction</span>
                                @elseif($affaire->statut == 'TRANSMISE_PARQUET')
                                    <span class="badge bg-info text-dark">Transmise au parquet</span>
                                @elseif($affaire->statut == 'CLOTUREE')
                                    <span class="badge bg-success">Clôturée</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('affaires.show', $affaire) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Consulter">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @if($affaire->statut == 'OUVERTE')
                                    <a href="{{ route('affaires.edit', $affaire) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('affaires.destroy', $affaire) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer cette affaire ?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                                Aucune affaire trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    @if($affaires->hasPages())
        <div class="card-footer bg-white">
            {{ $affaires->links() }}
        </div>
    @endif
</div>

@endsection
