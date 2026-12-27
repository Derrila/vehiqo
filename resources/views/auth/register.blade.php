<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inscription garage | Vehiqo</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-page">
<main class="auth-container auth-container-wide">
    <a class="auth-brand" href="/"><span class="auth-brand-mark">V</span><span>vehiqo<span class="auth-brand-dot">.</span></span></a>
    <section class="auth-card">
        <div class="auth-card-body">
        <div class="auth-eyebrow">CRÉER UN ESPACE</div>
        <h1 class="auth-title">Inscrire mon garage</h1>
        <p class="auth-subtitle">Votre demande sera examinée par un administrateur avant l’accès aux interventions.</p>
        @if ($errors->any())
            <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="mb-3"><label class="form-label" for="name">Nom du responsable</label><input class="form-control" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required></div>
            <div class="mb-3"><label class="form-label" for="garage_name">Nom du garage</label><input class="form-control" id="garage_name" name="garage_name" value="{{ old('garage_name') }}" required></div>
            <div class="mb-3"><label class="form-label" for="ville">Ville</label><input class="form-control" id="ville" name="ville" value="{{ old('ville') }}" required></div>
            <div class="mb-3"><label class="form-label" for="email">Adresse e-mail</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></div>
            <div class="row"><div class="col-md-6 mb-3"><label class="form-label" for="password">Mot de passe</label><input class="form-control" id="password" name="password" type="password" autocomplete="new-password" required></div><div class="col-md-6 mb-3"><label class="form-label" for="password_confirmation">Confirmer</label><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div></div>
            <button class="btn auth-submit w-100" type="submit">Envoyer la demande</button>
        </form>
        <p class="text-center mt-4 mb-0">Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>
        </div>
    </section>
</main>
</body>
</html>
