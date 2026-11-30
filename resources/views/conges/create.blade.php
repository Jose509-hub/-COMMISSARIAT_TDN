@extends('layouts.app')

@section('content')
    <h1>Nouvelle demande de congé</h1>
    <p>Votre solde actuel est de : <strong>{{ $soldeActuel }} jours</strong></p>
    <p><a href="{{ route('conges.index') }}">← Retour aux congés</a></p>

    <form action="{{ route('conges.store') }}" method="POST">
        @csrf
        <div>
            <label>Date de début :</label>
            <input type="date" name="date_debut" value="{{ old('date_debut') }}" required>
        </div>
        <div>
            <label>Date de fin :</label>
            <input type="date" name="date_fin" value="{{ old('date_fin') }}" required>
        </div>
        <div>
            <label>Motif :</label>
            <textarea name="motif" rows="3" required>{{ old('motif') }}</textarea>
        </div>
        <button type="submit">Envoyer la demande</button>
    </form>
@endsection
