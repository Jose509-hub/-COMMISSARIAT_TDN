@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Journal d'Audit & Traçabilité</h1>
        <p class="text-muted mb-0">Historique immuable des actions sensibles et tentatives de connexion</p>
    </div>
    <span class="badge bg-dark px-3 py-2"><i class="bi bi-shield-lock me-1"></i> Lecture seule</span>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Date & Heure</th>
                    <th>Utilisateur</th>
                    <th>Adresse IP</th>
                    <th>Action</th>
                    <th>Cible</th>
                    <th>Détails (Avant → Après)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="small text-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="small">
                            @if($log->user)
                                <strong>{{ $log->user->personnel?->matricule ?? $log->user->email }}</strong>
                                <span class="text-muted">({{ $log->user->role }})</span>
                            @else
                                <span class="text-muted">Système / Non connecté</span>
                            @endif
                        </td>
                        <td class="small font-monospace">{{ $log->adresse_ip }}</td>
                        <td>
                            <span class="badge {{ $log->action === 'DELETE' || $log->action === 'LOGIN_LOCKED' ? 'bg-danger-subtle text-danger' : ($log->action === 'CREATE' ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary') }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="small fw-semibold">{{ $log->modele_cible }} #{{ $log->modele_id }}</td>
                        <td class="small">
                            @if($log->nouvelles_valeurs)
                                <code class="text-dark">{{ Str::limit(json_encode($log->nouvelles_valeurs, JSON_UNESCAPED_UNICODE), 95) }}</code>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Aucune entrée dans le journal d'audit.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($logs, 'links'))
        <div class="mt-3">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
