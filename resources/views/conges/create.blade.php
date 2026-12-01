@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 fw-bold mb-0">Soumettre une Demande de Congé</h1>
            <a href="{{ route('conges.index') }}" class="btn btn-sm btn-outline-secondary">← Retour aux congés</a>
        </div>

        <div class="card p-4">
            <form action="{{ route('conges.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Date de début</label>
                        <input type="date" name="date_debut" class="form-control" value="{{ old('date_debut') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Date de fin</label>
                        <input type="date" name="date_fin" class="form-control" value="{{ old('date_fin') }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Motif de la demande</label>
                    <textarea name="motif" rows="3" class="form-control" placeholder="Ex: Congé annuel, permission familiale..." required>{{ old('motif') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-send me-1"></i> Envoyer la demande
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
