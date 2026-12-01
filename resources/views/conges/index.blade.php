@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Gestion des Congés</h1>
        <p class="text-muted mb-0">
            @if(auth()->user()->personnel)
                Votre solde actuel : <span class="badge bg-primary-subtle text-primary fs-6">{{ auth()->user()->personnel->solde_conges }} jour(s)</span>
            @else
                Suivi des absences et permissions du personnel
            @endif
        </p>
    </div>

    <a href="{{ route('conges.create') }}" class="btn btn-primary">
        <i class="bi bi-calendar-plus me-1"></i> Demander un congé
    </a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Agent</th>
                    <th>Période</th>
                    <th>Durée</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    @if(in_array(auth()->user()->role, ['Admin', 'Commissaire']))
                        <th class="text-end">Décision</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($conges as $conge)
                    <tr>
                        <td class="fw-semibold">
                            {{ $conge->personnel->prenom }} {{ $conge->personnel->nom }}
                            <small class="text-muted d-block">{{ $conge->personnel->matricule }}</small>
                        </td>
                        <td class="small">
                            Du <strong>{{ \Carbon\Carbon::parse($conge->date_debut)->format('d/m/Y') }}</strong><br>
                            Au <strong>{{ \Carbon\Carbon::parse($conge->date_fin)->format('d/m/Y') }}</strong>
                        </td>
                        <td>
                            <span class="badge bg-secondary-subtle text-dark">
                                {{ \Carbon\Carbon::parse($conge->date_debut)->diffInDays(\Carbon\Carbon::parse($conge->date_fin)) + 1 }} j
                            </span>
                        </td>
                        <td class="small">{{ $conge->motif }}</td>
                        <td>
                            <span class="badge {{ $conge->statut === 'VALIDE' ? 'bg-success-subtle text-success' : ($conge->statut === 'REFUSE' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning') }}">
                                {{ $conge->statut }}
                            </span>
                        </td>
                        @if(in_array(auth()->user()->role, ['Admin', 'Commissaire']))
                            <td class="text-end">
                                @if($conge->statut === 'EN_ATTENTE')
                                    <form action="{{ route('conges.update', $conge) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="statut" value="VALIDE">
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-lg"></i> Valider
                                        </button>
                                    </form>
                                    <form action="{{ route('conges.update', $conge) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="statut" value="REFUSE">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-x-lg"></i> Refuser
                                        </button>
                                    </form>
                                @else
                                    <span class="small text-muted">Traité</span>
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Aucune demande de congé enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection