<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COMMISSARIAT TDN - SIGCP</title>
</head>
<body>
    <nav>
        <a href="{{ route('dashboard') }}">Tableau de bord</a>

        @if(auth()->user()->role === 'Admin')
            <a href="{{ route('personnels.index') }}">Personnel & Comptes</a>
            <a href="{{ route('audit.index') }}">Journal d'audit</a>
        @endif

        <a href="{{ route('conges.index') }}">Mes congés</a>
        <a href="{{ route('equipements.index') }}">Équipements</a>
        <a href="{{ route('patrouilles.index') }}">Patrouilles</a>

        <div>
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <a href="{{ route('password.edit') }}">Mot de passe</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Se déconnecter</button>
            </form>
        </div>
    </nav>

    <hr>

    <div>
        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        @if($errors->any())
            <ul style="color: red;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </div>

    <main>
        @yield('content')
    </main>
</body>
</html>
