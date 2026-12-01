<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - SIGCP PNH</title>
</head>
<body>
    <div>
        <h2>Connexion au système SIGCP</h2>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div>
                <label for="matricule">Matricule PNH :</label>
                <input type="text" id="matricule" name="matricule" value="{{ old('matricule') }}" placeholder="Ex: PNH-ADM-001" required autofocus>
                @error('matricule')
                    <div style="color:red;">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <input type="password" name="password" placeholder="Mot de passe" required>
            </div>

            <button type="submit">Se connecter</button>
        </form>
    </div>
</body>
</html>
