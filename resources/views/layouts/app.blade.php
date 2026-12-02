<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGCP — COMMISSARIAT_TDN</title>

    <!-- Bootstrap 5 & Bootstrap Icons (100% local) -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap-icons.min.css') }}" rel="stylesheet">

    <style>
        :root {
            --pnh-navy: #14263F;
            --pnh-navy-hover: #1E3A5F;
            --pnh-blue: #2563EB;
            --pnh-bg: #F8FAFC;
            --pnh-success: #16A34A;
            --pnh-border: #E2E8F0;
        }

        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--pnh-bg);
            color: #0F172A;
            min-height: 100vh;
            display: flex;
            margin: 0;
        }

        /* Sidebar Bleu Nuit */
        .sidebar {
            width: 265px;
            background-color: var(--pnh-navy);
            color: #FFFFFF;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: 0.4px;
        }

        .sidebar-section {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94A3B8;
            padding: 1rem 1.5rem 0.35rem;
            font-weight: 600;
        }

        .sidebar .nav-link {
            color: #CBD5E1;
            padding: 0.6rem 1.5rem;
            font-size: 0.92rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            border-left: 3px solid transparent;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: var(--pnh-navy-hover);
            color: #FFFFFF;
            border-left-color: var(--pnh-blue);
        }

        /* Contenu principal */
        .main-wrapper {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--pnh-border);
            padding: 0.85rem 1.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .content-area {
            padding: 1.75rem;
            flex-grow: 1;
        }

        /* Cartes & Boutons institutionnels */
        .card {
            background-color: #FFFFFF;
            border: 1px solid var(--pnh-border);
            border-radius: 0.75rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .btn-primary {
            background-color: var(--pnh-blue) !important;
            border-color: var(--pnh-blue) !important;
            color: #FFFFFF !important;
            font-weight: 500;
        }

        .btn-success {
            background-color: var(--pnh-success) !important;
            border-color: var(--pnh-success) !important;
            color: #FFFFFF !important;
            font-weight: 500;
        }

        .table thead th {
            background-color: #F1F5F9;
            color: #334155;
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-bottom: 1px solid var(--pnh-border);
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand d-flex align-items-center gap-2">
            <i class="bi bi-shield-shaded text-primary fs-4"></i>
            <div>
                <div>COMMISSARIAT TDN</div>
                <small class="text-white-50 fw-normal" style="font-size: 0.72rem;">PNH • Système SIGCP</small>
            </div>
        </div>

        <nav class="nav flex-column mt-2">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i> Tableau de bord
            </a>

            <div class="sidebar-section">Judiciaire & Enquêtes</div>
            <a class="nav-link {{ request()->routeIs('personnes.*') ? 'active' : '' }}" href="{{ route('personnes.index') }}">
                <i class="bi bi-people"></i> Citoyens
            </a>
            <a class="nav-link {{ request()->routeIs('plaintes.*') ? 'active' : '' }}" href="{{ route('plaintes.index') }}">
                <i class="bi bi-file-earmark-text"></i> Plaintes
            </a>

            @if(in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
                <a class="nav-link {{ request()->routeIs('affaires.*') ? 'active' : '' }}" href="{{ route('affaires.index') }}">
                    <i class="bi bi-folder2-open"></i> Affaires
                </a>

            <div class="sidebar-section">Garde à vue & Détention</div>
                <a class="nav-link {{ request()->routeIs('garde-a-vues.*') ? 'active' : '' }}" href="{{ route('garde-a-vues.index') }}">
                    <i class="bi bi-lock"></i> Gardes à vue (48h)
                </a>
                <a class="nav-link {{ request()->routeIs('transferts.*') ? 'active' : '' }}" href="{{ route('transferts.index') }}">
                    <i class="bi bi-truck"></i> Transferts
                </a>
            @endif

            <div class="sidebar-section">Opérations & Logistique</div>
            <a class="nav-link {{ request()->routeIs('equipements.*') ? 'active' : '' }}" href="{{ route('equipements.index') }}">
                <i class="bi bi-box-seam"></i> Équipements
            </a>
            <a class="nav-link {{ request()->routeIs('patrouilles.*') ? 'active' : '' }}" href="{{ route('patrouilles.index') }}">
                <i class="bi bi-compass"></i> Patrouilles
            </a>
            <a class="nav-link {{ request()->routeIs('conges.*') ? 'active' : '' }}" href="{{ route('conges.index') }}">
                <i class="bi bi-calendar-check"></i> Congés
            </a>

            @if(auth()->user()->role === 'Admin')
                <div class="sidebar-section">Administration & Sécurité</div>
                <a class="nav-link {{ request()->routeIs('personnels.*') ? 'active' : '' }}" href="{{ route('personnels.index') }}">
                    <i class="bi bi-person-badge"></i> Personnel & Comptes
                </a>
                <a class="nav-link {{ request()->routeIs('audit.*') ? 'active' : '' }}" href="{{ route('audit.index') }}">
                    <i class="bi bi-journal-check"></i> Journal d'audit
                </a>
            @endif
        </nav>
    </aside>

    <!-- CONTENU PRINCIPAL -->
    <div class="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
                    <i class="bi bi-person-circle me-1"></i>
                    {{ auth()->user()->personnel?->prenom }} {{ auth()->user()->personnel?->nom }}
                    ({{ auth()->user()->personnel?->matricule }})
                </span>
                <span class="badge bg-dark px-2 py-2">{{ auth()->user()->role }}</span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('password.edit') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-key"></i> Mot de passe
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-box-arrow-right"></i> Déconnexion
                    </button>
                </form>
            </div>
        </header>

        <main class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
