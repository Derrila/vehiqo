<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion | Vehiqo</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-page">
<main class="auth-container">
    <a class="auth-brand" href="/"><span class="auth-brand-mark">V</span><span>vehiqo<span class="auth-brand-dot">.</span></span></a>
    <section class="auth-card">
        <div class="auth-card-body">
        <div class="auth-eyebrow">ESPACE DE TRAVAIL</div>
        <h1 class="auth-title">Connexion</h1>
        <p class="auth-subtitle">Retrouvez votre espace et l’activité de votre garage.</p>
        @if ($errors->any())
            <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="mb-3"><label class="form-label" for="email">Adresse e-mail</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus></div>
            <div class="mb-3"><label class="form-label" for="password">Mot de passe</label><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required></div>
            <label class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" value="1"><span class="form-check-label">Rester connecté</span></label>
            <button class="btn auth-submit w-100" type="submit">Se connecter</button>
        </form>
        <p class="text-center mt-4 mb-0">Pas encore de compte ? <a href="{{ route('register') }}">Inscrire mon garage</a></p>
        </div>
    </section>
</main>
</body>
</html>
