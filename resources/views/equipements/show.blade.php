@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">{{ $equipement->code_equipement }} <span class="badge bg-secondary ms-1">{{ $equipement->categorie }}</span></h1>
        <p class="text-muted mb-0">N° Série / Plaque : <strong>{{ $equipement->numero_serie_ou_plaque }}</strong></p>
    </div>
    <a href="{{ route('equipements.index') }}" class="btn btn-outline-secondary">← Retour à l'inventaire</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3">
            <span class="text-muted small text-uppercase">État technique</span>
            <h5 class="fw-bold mt-1 mb-0">{{ $equipement->etat }}</h5>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <span class="text-muted small text-uppercase">Disponibilité</span>
            <h5 class="fw-bold mt-1 mb-0">{{ $equipement->statut }}</h5>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <span class="text-muted small text-uppercase">Kilométrage actuel</span>
            <h5 class="fw-bold mt-1 mb-0">{{ $equipement->categorie === 'VEHICULE' ? number_format($equipement->kilometrage_actuel, 0, ',', ' ') . ' km' : 'Non applicable' }}</h5>
        </div>
    </div>
</div>

@if($equipement->statut === 'DISPONIBLE' && $equipement->etat === 'OPERATIONNEL' && in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
    <div class="card p-4 mb-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-person-plus text-primary me-1"></i> Attribuer cet équipement à un agent</h5>
        <form action="{{ route('equipements.attribuer', $equipement) }}" method="POST" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Agent bénéficiaire</label>
                <select name="personnel_id" class="form-select" required>
                    <option value="">-- Choisir un agent --</option>
                    @foreach($personnels as $p)
                        <option value="{{ $p->id }}">{{ $p->matricule }} - {{ $p->prenom }} {{ $p->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Observation de sortie</label>
                <input type="text" name="observation_retour" class="form-control" placeholder="Optionnel">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Attribuer</button>
            </div>
        </form>
    </div>
@endif

<div class="card p-3">
    <h5 class="fw-bold mb-3">Historique des Attributions</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Agent</th>
                    <th>Sortie</th>
                    <th>Retour</th>
                    <th>Km Départ / Retour</th>
                    <th>Observation</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($equipement->attributions as $att)
                    <tr>
                        <td>{{ $att->personnel->prenom }} {{ $att->personnel->nom }} <small class="text-muted">({{ $att->personnel->matricule }})</small></td>
                        <td>{{ $att->date_sortie->format('d/m/Y H:i') }}</td>
                        <td>{{ $att->date_retour ? $att->date_retour->format('d/m/Y H:i') : 'En cours' }}</td>
                        <td>{{ $att->kilometrage_depart ?? '-' }} / {{ $att->kilometrage_retour ?? '-' }}</td>
                        <td>{{ $att->observation_retour ?? '-' }}</td>
                        <td>
                            @if(is_null($att->date_retour))
                                @if(in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
                                    <form action="{{ route('attributions.retourner', $att) }}" method="POST" class="d-flex flex-wrap gap-1">
                                        @csrf
                                        <select name="etat_retour" class="form-select form-select-sm" style="width:auto;" required>
                                            <option value="OPERATIONNEL">Opérationnel</option>
                                            <option value="EN_MAINTENANCE">En maintenance</option>
                                            <option value="HORS_SERVICE">Hors service</option>
                                        </select>
                                        @if($equipement->categorie === 'VEHICULE')
                                            <input type="number" name="kilometrage_retour" class="form-control form-control-sm" style="width:110px;" value="{{ $equipement->kilometrage_actuel }}" min="{{ $att->kilometrage_depart }}" required>
                                        @endif
                                        <input type="text" name="observation_retour" class="form-control form-control-sm" style="width:140px;" placeholder="Obs. retour">
                                        <button type="submit" class="btn btn-sm btn-success">Retourner</button>
                                    </form>
                                @else
                                    <span class="badge bg-warning-subtle text-warning">Sortie en cours</span>
                                @endif
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Clôturé</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Aucune attribution enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
