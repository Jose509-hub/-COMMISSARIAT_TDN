@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Inventaire des Équipements</h1>
        <p class="text-muted mb-0">Gestion du parc matériel (véhicules, armes, radios)</p>
    </div>
    @if(in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
        <a href="{{ route('equipements.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Ajouter un équipement
        </a>
    @endif
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Catégorie</th>
                    <th>N° Série / Plaque</th>
                    <th>Kilométrage</th>
                    <th>État</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($equipements as $eq)
                    <tr>
                        <td class="fw-semibold">{{ $eq->code_equipement }}</td>
                        <td><span class="badge bg-secondary-subtle text-dark">{{ $eq->categorie }}</span></td>
                        <td>{{ $eq->numero_serie_ou_plaque }}</td>
                        <td>{{ $eq->categorie === 'VEHICULE' ? number_format($eq->kilometrage_actuel, 0, ',', ' ') . ' km' : '-' }}</td>
                        <td>
                            <span class="badge {{ $eq->etat === 'OPERATIONNEL' ? 'bg-success-subtle text-success' : ($eq->etat === 'EN_MAINTENANCE' ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger') }}">
                                {{ $eq->etat }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $eq->statut === 'DISPONIBLE' ? 'bg-primary-subtle text-primary' : 'bg-dark' }}">
                                {{ $eq->statut }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('equipements.show', $eq) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-clock-history me-1"></i> Historique
                            </a>
                            @if(in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
                                <a href="{{ route('equipements.edit', $eq) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Aucun équipement enregistré.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
