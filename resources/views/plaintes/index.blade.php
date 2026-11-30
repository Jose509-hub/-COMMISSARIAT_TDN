@extends('layouts.app')

@section('title', 'Gestion des plaintes')
@section('page-heading', 'Gestion des plaintes')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Liste des plaintes</h4>
        <p class="text-muted mb-0">
            Consultez et gérez les plaintes enregistrées.
        </p>
    </div>

    <a href="{{ route('plaintes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Nouvelle plainte
    </a>
</div>
{{-- Recherche et filtrage --}}

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('plaintes.index') }}" method="GET">
            <div class="row g-3 align-items-end">

                <div class="col-md-5">
                    <label class="form-label">Rechercher une plainte</label>
                    <input
                        type="text"
                        name="recherche"
                        class="form-control"
                        placeholder="Numéro PV, nom, prénom ou infraction..."
                        value="{{ request('recherche') }}"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="BROUILLON"
                            {{ request('statut') == 'BROUILLON' ? 'selected' : '' }}>
                            Brouillon
                        </option>
                        <option value="ENREGISTREE"
                            {{ request('statut') == 'ENREGISTREE' ? 'selected' : '' }}>
                            Enregistrée
                        </option>
                        <option value="EN_COURS_INSTRUCTION"
                            {{ request('statut') == 'EN_COURS_INSTRUCTION' ? 'selected' : '' }}>
                            En cours d'instruction
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>
                        Rechercher
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('plaintes.index') }}"
                       class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Réinitialiser
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>


@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>N°</th>
                        <th>Victime</th>
                        <th>Nature de l'infraction</th>
                        <th>Date des faits</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($plaintes as $plainte)
                        <tr>
                            <td>
                                {{ $plainte->numero_pv ?? 'Non attribué' }}
                            </td>

                            <td>
                                {{ $plainte->victime->prenom }}
                                {{ mb_strtoupper($plainte->victime->nom) }}
                            </td>

                            <td>{{ $plainte->nature_infraction }}</td>

                            <td>
                                {{ $plainte->date_faits->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                @if($plainte->statut === 'BROUILLON')
                                    <span class="badge bg-secondary">
                                        Brouillon
                                    </span>
                                @elseif($plainte->statut === 'ENREGISTREE')
                                    <span class="badge bg-success">
                                        Enregistrée
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        En cours d'instruction
                                    </span>
                                @endif
                            </td>

                            <td class="text-end">
                                <a href="{{ route('plaintes.show', $plainte) }}"
                                   class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('plaintes.edit', $plainte) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('plaintes.destroy', $plainte) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette plainte ?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Aucune plainte enregistrée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $plaintes->links() }}
        </div>

    </div>
</div>

@endsection