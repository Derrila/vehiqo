<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Vehiqo')</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <button class="btn-v menu-toggle" id="menuToggle" type="button" aria-controls="sidebar" aria-expanded="false">Menu</button>
    <aside class="sidebar" id="sidebar">
        <div>
            <a class="brand" href="{{ auth()->check() && auth()->user()->isAdmin() ? route('admin.garages.index') : (auth()->check() ? route('garage.status') : route('login')) }}">Vehiqo</a>
            <div class="menu-label">ESPACE DE TRAVAIL</div>
            @auth
                @if (auth()->user()->isAdmin())
                    <a class="nav-item-v" href="{{ route('admin.garages.index') }}">Validation des garages</a>
                @elseif (auth()->user()->role === 'garage')
                    <a class="nav-item-v" href="{{ route('garage.status') }}">Mon garage</a>
                    @if (auth()->user()->garage?->status === 'valide')
                        <a class="nav-item-v" href="{{ route('interventions.index') }}">Interventions</a>
                        <a class="nav-item-v" href="{{ route('interventions.create') }}">Nouvelle intervention</a>
                    @endif
                @endif
            @endauth
        </div>
        @auth
            <div class="sidebar-profile">
                <div class="profile-identity">
                    <div class="avatar-circle">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="profile-copy">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->role === 'admin' ? 'Administrateur' : 'Garage' }}</small>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-link" type="submit" aria-label="Déconnexion" title="Déconnexion">↗</button>
                </form>
            </div>
        @endauth
    </aside>
    <main class="workspace">
        @yield('content')
    </main>
</div>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
