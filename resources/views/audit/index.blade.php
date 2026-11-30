@extends('layouts.app')

@section('content')
    <h1>Journal d'Audit & Traçabilité</h1>

    <form method="GET" action="{{ route('audit.index') }}">
        <select name="action">
            <option value="">-- Toutes les actions --</option>
            @foreach(['CREATE', 'UPDATE', 'DELETE'] as $act)
                <option value="{{ $act }}" @selected(request('action') === $act)>{{ $act }}</option>
            @endforeach
        </select>

        <input type="text" name="modele" value="{{ request('modele') }}" placeholder="Modèle (ex: Personnel, Conge)">
        <button type="submit">Filtrer</button>
        <a href="{{ route('audit.index') }}">Réinitialiser</a>
    </form>

    <br>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Date & Heure</th>
                <th>Utilisateur</th>
                <th>Adresse IP</th>
                <th>Action</th>
                <th>Cible (ID)</th>
                <th>Anciennes valeurs</th>
                <th>Nouvelles valeurs</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $log->user ? $log->user->name . ' (' . $log->user->role . ')' : 'Système' }}</td>
                    <td>{{ $log->adresse_ip }}</td>
                    <td><strong>{{ $log->action }}</strong></td>
                    <td>{{ $log->modele_cible }} #{{ $log->modele_id }}</td>
                    <td><pre>{{ $log->anciennes_valeurs ? json_encode($log->anciennes_valeurs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '-' }}</pre></td>
                    <td><pre>{{ $log->nouvelles_valeurs ? json_encode($log->nouvelles_valeurs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '-' }}</pre></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Aucune trace enregistrée pour le moment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div>
        {{ $logs->links() }}
    </div>
@endsection
