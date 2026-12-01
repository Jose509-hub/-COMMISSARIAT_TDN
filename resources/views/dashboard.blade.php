@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="h3 fw-bold mb-1">Tableau de Bord Opérationnel</h1>
        <p class="text-muted mb-0">Vue d'ensemble en temps réel du commissariat — {{ now()->format('d/m/Y') }}</p>
    </div>

    @if(in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
        <div class="d-flex gap-2">
            <a href="{{ route('exports.plaintes') }}" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-excel me-1"></i> Exporter Plaintes (.xlsx)
            </a>
            <a href="{{ route('exports.affaires') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-file-earmark-excel me-1"></i> Exporter Affaires (.xlsx)
            </a>
        </div>
    @endif
</div>

<!-- CARTES KPI EN TEMPS RÉEL -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Plaintes ce mois</span>
                    <h2 class="fw-bold mt-2 mb-0 text-primary">{{ $plaintesMois }}</h2>
                    <small class="text-muted">Total cumulé : {{ $totalPlaintes }}</small>
                </div>
                <span class="badge bg-primary-subtle text-primary p-2 fs-5"><i class="bi bi-file-earmark-text"></i></span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Gardes à vue actives</span>
                    <h2 class="fw-bold mt-2 mb-0 text-danger">{{ $gavActives }}</h2>
                    <small class="text-muted">Délai légal max : 48h</small>
                </div>
                <span class="badge bg-danger-subtle text-danger p-2 fs-5"><i class="bi bi-lock"></i></span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Taux d'élucidation</span>
                    <h2 class="fw-bold mt-2 mb-0 text-success">{{ $tauxElucidation }}%</h2>
                    <small class="text-muted">{{ $affairesResolues }} / {{ $totalAffaires }} affaires traitées</small>
                </div>
                <span class="badge bg-success-subtle text-success p-2 fs-5"><i class="bi bi-graph-up-arrow"></i></span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Véhicules disponibles</span>
                    <h2 class="fw-bold mt-2 mb-0">{{ $vehiculesDisponibles }} <span class="fs-6 text-muted fw-normal">/ {{ $totalVehicules }}</span></h2>
                    <small class="text-muted">{{ $patrouillesEnCours }} patrouille(s) en cours</small>
                </div>
                <span class="badge bg-secondary-subtle text-dark p-2 fs-5"><i class="bi bi-car-front"></i></span>
            </div>
        </div>
    </div>
</div>

<!-- GRAPHIQUES CHART.JS -->
<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3">Répartition des Affaires par Statut</h5>
            <canvas id="affairesChart" height="140"></canvas>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3">État des Plaintes Enregistrées</h5>
            <canvas id="plaintesChart" height="180"></canvas>
        </div>
    </div>
</div>

<!-- INDICATEURS RH & ACTIVITÉS RÉCENTES -->
<div class="row g-3">
    <div class="col-md-6">
        <div class="card p-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-clock-history me-1 text-primary"></i> Dernières plaintes déposées</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Réf / PV</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dernieresPlaintes as $pl)
                            <tr>
                                <td>{{ $pl->numero_pv ?? 'PL-' . $pl->id }}</td>
                                <td><span class="badge bg-secondary">{{ $pl->statut }}</span></td>
                                <td>{{ $pl->created_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted">Aucune plainte enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-exclamation-octagon me-1 text-danger"></i> Gardes à vue en cours</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Suspect</th>
                            <th>Début GAV</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($gavEnCoursListe as $gav)
                            <tr>
                                <td>{{ $gav->suspect?->prenom }} {{ $gav->suspect?->nom }}</td>
                                <td>{{ \Carbon\Carbon::parse($gav->date_heure_debut)->format('d/m/Y H:i') }}</td>
                                <td><span class="badge bg-danger">{{ $gav->statut }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted">Aucune garde à vue active.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/chart.umd.min.js') }}"></script>
<script>
    if (typeof Chart !== 'undefined') {
        new Chart(document.getElementById('affairesChart'), {
            type: 'bar',
            data: {
                labels: ['Ouvertes', 'En instruction', 'Transmises Parquet', 'Clôturées'],
                datasets: [{
                    label: 'Nombre d\'affaires',
                    data: [
                        {{ $statsAffaires['OUVERTE'] }},
                        {{ $statsAffaires['EN_COURS_INSTRUCTION'] }},
                        {{ $statsAffaires['TRANSMISE_PARQUET'] }},
                        {{ $statsAffaires['CLOTUREE'] }}
                    ],
                    backgroundColor: ['#2563EB', '#F59E0B', '#14263F', '#16A34A'],
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        new Chart(document.getElementById('plaintesChart'), {
            type: 'doughnut',
            data: {
                labels: ['Brouillon', 'Enregistrées', 'En instruction'],
                datasets: [{
                    data: [
                        {{ $statsPlaintes['BROUILLON'] }},
                        {{ $statsPlaintes['ENREGISTREE'] }},
                        {{ $statsPlaintes['EN_COURS_INSTRUCTION'] }}
                    ],
                    backgroundColor: ['#94A3B8', '#2563EB', '#16A34A']
                }]
            },
            options: { responsive: true }
        });
    }
</script>
@endpush
