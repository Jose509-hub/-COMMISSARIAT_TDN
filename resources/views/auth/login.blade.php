<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — COMMISSARIAT_TDN (SIGCP)</title>
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap-icons.min.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #0F172A 0%, #14263F 60%, #1E3A5F 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 1rem;
        }
        .login-card {
            background: #FFFFFF;
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
            width: 100%;
            max-width: 430px;
            overflow: hidden;
        }
        .login-header {
            background-color: #14263F;
            color: #FFFFFF;
            padding: 2rem 1.75rem 1.5rem;
            text-align: center;
            border-bottom: 3px solid #2563EB;
        }
        .btn-pnh {
            background-color: #2563EB;
            border-color: #2563EB;
            color: #FFFFFF;
            font-weight: 600;
            padding: 0.65rem;
        }
        .btn-pnh:hover {
            background-color: #1D4ED8;
            color: #FFFFFF;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <i class="bi bi-shield-shaded text-primary" style="font-size: 2.75rem;"></i>
        <h1 class="h4 fw-bold mt-2 mb-1">COMMISSARIAT TDN</h1>
        <p class="small text-white-50 mb-0">Police Nationale d'Haïti — Portail SIGCP</p>
    </div>

    <div class="p-4">
        @if(session('error'))
            <div class="alert alert-danger small py-2">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="matricule" class="form-label fw-semibold small text-uppercase text-muted">
                    Matricule PNH
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person-badge"></i></span>
                    <input type="text"
                           id="matricule"
                           name="matricule"
                           value="{{ old('matricule') }}"
                           class="form-control @error('matricule') is-invalid @enderror"
                           placeholder="Ex: PNH-ADM-001"
                           required
                           autofocus>
                </div>
                @error('matricule')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold small text-uppercase text-muted">
                    Mot de passe
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••••••"
                           required>
                </div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-pnh w-100">
                <i class="bi bi-box-arrow-in-right me-1"></i> Se connecter
            </button>
        </form>
    </div>

    <div class="bg-light px-4 py-3 text-center border-top">
        <small class="text-muted">Accès réservé au personnel habilité • Journal d'audit actif</small>
    </div>
</div>

</body>
</html>
