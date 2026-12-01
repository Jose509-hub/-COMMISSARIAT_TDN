@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Gestion des Patrouilles</h1>
        <p class="text-muted mb-0">Suivi des rondes de sécurité, équipages et rapports terrain</p>
    </div>

    @if(in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
        <a href="{{ route('patrouilles.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Planifier / Lancer une patrouille
        </a>
    @endif
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Mission</th>
                    <th>Secteur</th>
                    <th>Début / Fin</th>
                    <th>Équipements affectés</th>
                    <th>Équipe mobilisée</th>
                    <th>Statut</th>
                    <th>Rapport & Clôture</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patrouilles as $pat)
                    <tr>
                        <td class="fw-semibold">{{ $pat->numero_mission }}</td>
                        <td><i class="bi bi-geo-alt text-primary me-1"></i>{{ $pat->secteur }}</td>
                        <td class="small">
                            <div><strong>Début :</strong> {{ $pat->date_heure_debut->format('d/m/Y H:i') }}</div>
                            <div><strong>Fin :</strong> {{ $pat->date_heure_fin ? $pat->date_heure_fin->format('d/m/Y H:i') : 'En cours' }}</div>
                        </td>
                        <td class="small">
                            @forelse($pat->equipements as $eq)
                                <span class="badge bg-secondary-subtle text-dark d-inline-block mb-1">
                                    [{{ $eq->categorie }}] {{ $eq->code_equipement }}
                                </span><br>
                            @empty
                                <span class="text-muted fst-italic">Aucun équipement collectif</span>
                            @endforelse
                        </td>
                        <td class="small">
                            @foreach($pat->personnels as $agent)
                                <div>• {{ $agent->prenom }} {{ $agent->nom }} <span class="text-muted">({{ $agent->matricule }})</span></div>
                            @endforeach
                        </td>
                        <td>
                            <span class="badge {{ $pat->statut === 'TERMINEE' ? 'bg-success-subtle text-success' : ($pat->statut === 'EN_COURS' ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-dark') }}">
                                {{ $pat->statut }}
                            </span>
                        </td>
                        <td>
                            @if($pat->statut !== 'TERMINEE')
                                <form action="{{ route('patrouilles.update', $pat) }}" method="POST" class="d-flex gap-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="statut" value="TERMINEE">
                                    <input type="text" name="rapport" class="form-control form-control-sm" placeholder="Compte-rendu..." required>
                                    <button type="submit" class="btn btn-sm btn-success">Clôturer</button>
                                </form>
                            @else
                                <span class="small text-muted">{{ $pat->rapport ?? 'RAS' }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Aucune patrouille enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
