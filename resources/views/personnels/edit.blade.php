@extends('layouts.app')

@section('content')
    <h1>Modifier {{ $personnel->prenom }} {{ $personnel->nom }}</h1>
    <p><a href="{{ route('personnels.index') }}">← Retour à la liste</a></p>

    @php
        $actuelle = $personnel->affectations->where('est_actuelle', true)->first();
    @endphp

    <form action="{{ route('personnels.update', $personnel) }}" method="POST">
        @csrf
        @method('PUT')

        <fieldset>
            <legend>Compte de connexion</legend>
            <div>
                <label>Email :</label>
                <input type="email" name="email" value="{{ old('email', $personnel->user->email) }}" required>
            </div>
            <div>
                <label>Nouveau mot de passe (laisser vide pour ne pas changer) :</label>
                <input type="password" name="password">
            </div>
            <div>
                <label>Rôle système :</label>
                <select name="role" required>
                    @foreach(['Agent', 'Policier', 'Commissaire', 'Admin'] as $role)
                        <option value="{{ $role }}" @selected(old('role', $personnel->user->role) === $role)>{{ $role }}</option>
                    @endforeach
                </select>
            </div>
        </fieldset>

        <fieldset>
            <legend>Informations civiles & PNH</legend>
            <div>
                <label>Matricule :</label>
                <input type="text" name="matricule" value="{{ old('matricule', $personnel->matricule) }}" required>
            </div>
            <div>
                <label>Nom :</label>
                <input type="text" name="nom" value="{{ old('nom', $personnel->nom) }}" required>
            </div>
            <div>
                <label>Prénom :</label>
                <input type="text" name="prenom" value="{{ old('prenom', $personnel->prenom) }}" required>
            </div>
            <div>
                <label>Sexe :</label>
                <select name="sexe" required>
                    <option value="M" @selected(old('sexe', $personnel->sexe) === 'M')>Masculin (M)</option>
                    <option value="F" @selected(old('sexe', $personnel->sexe) === 'F')>Féminin (F)</option>
                </select>
            </div>
            <div>
                <label>Date de naissance :</label>
                <input type="date" name="date_naissance" value="{{ old('date_naissance', $personnel->date_naissance->format('Y-m-d')) }}" required>
            </div>
            <div>
                <label>Grade :</label>
                <input type="text" name="grade" value="{{ old('grade', $personnel->grade) }}" required>
            </div>
            <div>
                <label>Adresse :</label>
                <input type="text" name="adresse" value="{{ old('adresse', $personnel->adresse) }}" required>
            </div>
            <div>
                <label>Téléphone :</label>
                <input type="text" name="telephone" value="{{ old('telephone', $personnel->telephone) }}" required>
            </div>
            <div>
                <label>Solde de congés :</label>
                <input type="number" name="solde_conges" value="{{ old('solde_conges', $personnel->solde_conges) }}" min="0" required>
            </div>
        </fieldset>

        <fieldset>
            <legend>Affectation actuelle (modifier créera une nouvelle ligne d'historique)</legend>
            <div>
                <label>Unité ou Service :</label>
                <input type="text" name="unite_ou_service" value="{{ old('unite_ou_service', $actuelle?->unite_ou_service) }}" required>
            </div>
            <div>
                <label>Poste :</label>
                <input type="text" name="poste" value="{{ old('poste', $actuelle?->poste) }}" required>
            </div>
        </fieldset>

        <button type="submit">Mettre à jour</button>
    </form>
@endsection
