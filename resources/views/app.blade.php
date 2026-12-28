<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>VEHIQO — Passeport Numérique Automobile</title>
    <!-- Bootstrap local (offline) -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <!-- CSS personnalisé Vehiqo -->
    <link rel="stylesheet" href="{{ asset('css/vehiqo.css') }}">
</head>
<body>

<div class="app-shell">
    <button class="btn-v menu-toggle" id="menuToggle" type="button">Menu</button>

    <!-- Barre de navigation latérale (Sidebar Dark) -->
    <aside class="sidebar-dark">
        <div>
            <a href="{{ route('dashboard') }}" class="sidebar-brand">
                <span class="brand-title">vehiqo<span>.</span></span>
                <span class="brand-sub">Passeport Auto</span>
            </a>

            <div class="menu-label">MENU</div>

            <a href="/dashboard" class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}">
                <span>Tableau de bord</span>
                <span style="color:#8D9295;">›</span>
            </a>
            <a href="/documents" class="sidebar-link {{ request()->is('document*') ? 'active' : '' }}">
                <span>Documents</span>
                <span style="color:#8D9295;">›</span>
            </a>
        </div>

        <!-- Carte profil utilisateur en bas -->
        <div class="sidebar-profile">
            <div class="d-flex align-items-center" style="gap: 10px;">
                <div class="avatar-circle">M</div>
                <div>
                    <div style="font-size: 0.85rem; font-weight: 700; color: #FFFFFF; line-height: 1.2;">
                        Utilisateur
                    </div>
                    <small style="color: #8D9295; font-size: 0.72rem;">Membre</small>
                </div>
            </div>
            <span style="color: #8D9295;">›</span>
        </div>
    </aside>

    <!-- Contenu principal de la page -->
    <div class="main-workspace">
        <main>
            @yield('content')
        </main>
    </div>
</div>

<!-- Bootstrap JS local -->
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<!-- JavaScript Native Vehiqo -->
<script src="{{ asset('js/vehiqo.js') }}"></script>
@stack('scripts')
</body>
</html>
