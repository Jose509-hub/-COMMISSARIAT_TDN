@extends('layouts.app')

@section('content')
    <h1>Ajouter un membre du personnel</h1>
    <p><a href="{{ route('personnels.index') }}">← Retour à la liste</a></p>

    <form action="{{ route('personnels.store') }}" method="POST">
        @csrf

        <fieldset>
            <legend>Compte de connexion</legend>
            <div>
                <label>Email :</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div>
                <label>Mot de passe temporaire :</label>
                <input type="password" name="password" required>
            </div>
            <div>
                <label>Rôle système :</label>
                <select name="role" required>
                    <option value="Agent" @selected(old('role') === 'Agent')>Agent</option>
                    <option value="Policier" @selected(old('role') === 'Policier')>Policier</option>
                    <option value="Commissaire" @selected(old('role') === 'Commissaire')>Commissaire</option>
                    <option value="Admin" @selected(old('role') === 'Admin')>Admin</option>
                </select>
            </div>
        </fieldset>

        <fieldset>
            <legend>Informations civiles & PNH</legend>
            <div>
                <label>Matricule (ex: PNH-2024-0105) :</label>
                <input type="text" name="matricule" value="{{ old('matricule') }}" required>
            </div>
            <div>
                <label>Nom :</label>
                <input type="text" name="nom" value="{{ old('nom') }}" required>
            </div>
            <div>
                <label>Prénom :</label>
                <input type="text" name="prenom" value="{{ old('prenom') }}" required>
            </div>
            <div>
                <label>Sexe :</label>
                <select name="sexe" required>
                    <option value="M" @selected(old('sexe') === 'M')>Masculin (M)</option>
                    <option value="F" @selected(old('sexe') === 'F')>Féminin (F)</option>
                </select>
            </div>
            <div>
                <label>Date de naissance :</label>
                <input type="date" name="date_naissance" value="{{ old('date_naissance') }}" required>
            </div>
            <div>
                <label>Grade :</label>
                <input type="text" name="grade" value="{{ old('grade') }}" required>
            </div>
            <div>
                <label>Adresse :</label>
                <input type="text" name="adresse" value="{{ old('adresse') }}" required>
            </div>
            <div>
                <label>Téléphone :</label>
                <input type="text" name="telephone" value="{{ old('telephone') }}" placeholder="+509 3700-0000" required>
            </div>
            <div>
                <label>Solde de congés initial (jours) :</label>
                <input type="number" name="solde_conges" value="{{ old('solde_conges', 20) }}" min="0" required>
            </div>
        </fieldset>

        <fieldset>
            <legend>Affectation initiale</legend>
            <div>
                <label>Unité ou Service :</label>
                <input type="text" name="unite_ou_service" value="{{ old('unite_ou_service') }}" required>
            </div>
            <div>
                <label>Poste :</label>
                <input type="text" name="poste" value="{{ old('poste') }}" required>
            </div>
        </fieldset>

        <button type="submit">Enregistrer</button>
    </form>
@endsection
