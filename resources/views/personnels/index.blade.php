@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Gestion du Personnel & Comptes</h1>
        <p class="text-muted mb-0">Effectif du commissariat, grades, affectations et accès utilisateurs</p>
    </div>
    <a href="{{ route('personnels.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i> Nouvel agent / compte
    </a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom & Prénom</th>
                    <th>Grade</th>
                    <th>Unité / Poste</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($personnels as $p)
                    @php
                        $affectationActuelle = $p->affectations->where('est_actuelle', true)->first() ?? $p->affectations->last();
                    @endphp
                    <tr>
                        <td class="fw-semibold font-monospace">{{ $p->matricule }}</td>
                        <td>
                            <div class="fw-semibold">{{ $p->prenom }} {{ $p->nom }}</div>
                            <small class="text-muted">{{ $p->user?->email }}</small>
                        </td>
                        <td><span class="badge bg-secondary-subtle text-dark">{{ $p->grade }}</span></td>
                        <td class="small">
                            @if($affectationActuelle)
                                <div>{{ $affectationActuelle->unite_ou_service }}</div>
                                <small class="text-muted">{{ $affectationActuelle->poste }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $p->user?->role ?? '-' }}</span></td>
                        <td>
                            @if($p->user?->est_actif)
                                <span class="badge bg-success-subtle text-success">Actif</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">Désactivé</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('personnels.edit', $p) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil me-1"></i> Modifier
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Aucun membre du personnel enregistré.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection