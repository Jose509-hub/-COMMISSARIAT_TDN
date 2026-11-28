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
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
                @error('email')
                    <span style="color:red">{{ $message }}</span>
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
