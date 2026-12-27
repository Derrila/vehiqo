@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width:760px">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h1 class="h3 mb-1">État de votre demande</h1><p class="text-muted mb-0">{{ auth()->user()->garage?->nom }}</p></div>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-secondary" type="submit">Déconnexion</button></form>
    </div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (! $garage)
        <div class="alert alert-warning">Aucun dossier garage n’est associé à ce compte. Contactez l’administrateur.</div>
    @elseif ($garage->status === 'valide')
        <div class="alert alert-success"><strong>Garage validé.</strong> Vous pouvez maintenant saisir des interventions.</div>
        <a class="btn btn-dark" href="{{ route('interventions.create') }}">Saisir une intervention</a>
        <a class="btn btn-outline-dark" href="{{ route('interventions.index') }}">Voir l’historique</a>
    @elseif ($garage->status === 'refuse')
        <div class="alert alert-danger"><strong>Demande refusée.</strong>@if ($garage->motif_refus)<div class="mt-2">Motif : {{ $garage->motif_refus }}</div>@endif</div>
    @else
        <div class="alert alert-warning"><strong>Validation en attente.</strong> Un administrateur doit valider le garage avant de pouvoir enregistrer des interventions.</div>
    @endif
</div>
@endsection
