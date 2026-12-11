
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Tableau de bord') · JIRAMA Équipements</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- CSS principal --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    @stack('styles')
</head>

<body>

<div class="app-shell">

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">

        {{-- BRAND --}}
        <a class="brand" href="{{ route('dashboard') }}">

            <span class="brand-mark">
                <img
                    src="{{ asset('images/jirama-logo.png') }}"
                    alt="Logo JIRAMA"
                    class="brand-logo"
                >
            </span>

            <span class="brand-text">
                <strong>JIRAMA</strong>
                <small>GESTION IT</small>
            </span>

        </a>

        {{-- SIDEBAR NAVIGATION --}}
        <nav class="side-nav">

            <div class="sidebar-label">ESPACE DE TRAVAIL</div>

            <a href="{{ route('dashboard') }}"
               class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Tableau de bord</span>
            </a>

            <a href="{{ route('equipements.index') }}"
               class="side-link {{ request()->routeIs('equipements.*') ? 'active' : '' }}">
                <i class="bi bi-pc-display"></i>
                <span>Équipements</span>
            </a>

            <a href="{{ route('affectations.index') }}"
               class="side-link {{ request()->routeIs('affectations.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i>
                <span>Affectations</span>
            </a>

            <a href="{{ route('maintenances.index') }}"
               class="side-link {{ request()->routeIs('maintenances.*') ? 'active' : '' }}">
                <i class="bi bi-tools"></i>
                <span>Maintenances</span>
            </a>

            @if(auth()->user()->hasAnyRole(['admin', 'responsable_informatique']))

                <div class="sidebar-label mt-4">PARAMÉTRAGE</div>

                <a href="{{ route('categories.index') }}"
                   class="side-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    <span>Catégories</span>
                </a>

                <a href="{{ route('services.index') }}"
                   class="side-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3"></i>
                    <span>Services</span>
                </a>

                <a href="{{ route('localisations.index') }}"
                   class="side-link {{ request()->routeIs('localisations.*') ? 'active' : '' }}">
                    <i class="bi bi-geo-alt"></i>
                    <span>Localisations</span>
                </a>

            @endif

            @if(auth()->user()->hasRole('admin'))

                <a href="{{ route('utilisateurs.index') }}"
                   class="side-link {{ request()->routeIs('utilisateurs.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Utilisateurs</span>
                </a>

            @endif

            @if(auth()->user()->hasAnyRole(['admin', 'responsable_informatique', 'responsable_service']))

                <div class="sidebar-label mt-4">ANALYSE</div>

                <a href="{{ route('rapports.index') }}"
                   class="side-link {{ request()->routeIs('rapports.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Rapports</span>
                </a>

            @endif

        </nav>

        {{-- SIDEBAR BOTTOM --}}
        <div class="sidebar-bottom">

            <div class="support-card">
                <span class="support-icon">
                    <i class="bi bi-shield-check"></i>
                </span>

                <strong>Gestion sécurisée</strong>

                <p>Vos données d'inventaire sont centralisées.</p>
            </div>

            <div class="sidebar-foot">
                JIRAMA · Système de gestion
                <br>
                <span>Version 1.0.0</span>
            </div>

        </div>

    </aside>

    {{-- MAIN PANEL --}}
    <div class="main-panel">

        {{-- TOPBAR --}}
        <header class="topbar">

            <button
                type="button"
                class="btn icon-btn d-lg-none"
                id="sidebarToggle"
                aria-label="Ouvrir le menu"
            >
                <i class="bi bi-list"></i>
            </button>

            <div class="topbar-context">
                <span class="eyebrow">PLATEFORME DE GESTION</span>
                <strong>@yield('page-heading', 'Vue d’ensemble')</strong>
            </div>

            <div class="topbar-actions">

                <div class="today-label d-none d-md-flex">
                    <i class="bi bi-calendar3"></i>
                    {{ now()->locale('fr')->translatedFormat('l d F Y') }}
                </div>

                <div class="dropdown">

                    <button
                        type="button"
                        class="user-menu"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >

                        <span class="avatar">
                            {{ strtoupper(substr(auth()->user()->prenom ?: auth()->user()->nom, 0, 1) . substr(auth()->user()->nom, 0, 1)) }}
                        </span>

                        <span class="user-meta d-none d-sm-block">
                            <strong>{{ auth()->user()->full_name }}</strong>
                            <small>{{ auth()->user()->role_label }}</small>
                        </span>

                        <i class="bi bi-chevron-down"></i>

                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                        <li>
                            <span class="dropdown-item-text small text-muted">
                                {{ auth()->user()->email }}
                            </span>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Déconnexion
                                </button>
                            </form>
                        </li>

                    </ul>

                </div>

            </div>

        </header>

        {{-- CONTENT --}}
        <main class="content-area">

            @include('partials.flash')

            @yield('content')

        </main>

        {{-- FOOTER --}}
        <footer class="main-footer">

            <span>
                © {{ date('Y') }} JIRAMA · Gestion des équipements informatiques
            </span>

            <span>
                Plateforme interne de suivi et de traçabilité
            </span>

        </footer>

    </div>

</div>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- JS principal --}}
<script src="{{ asset('js/app.js') }}"></script>

@stack('scripts')

</body>
</html>
