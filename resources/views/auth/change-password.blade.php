@extends('layouts.app')

@section('content')
    <h1>Changer mon mot de passe</h1>

    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="current_password">Mot de passe actuel :</label>
            <input type="password" id="current_password" name="current_password" required>
        </div>

        <div>
            <label for="password">Nouveau mot de passe (12 caractères min. : majuscule, minuscule, chiffre, spécial) :</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div>
            <label for="password_confirmation">Confirmer le nouveau mot de passe :</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button type="submit">Mettre à jour mon mot de passe</button>
    </form>
@endsection
