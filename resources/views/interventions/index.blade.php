@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><h1 class="h3 mb-1">Historique des interventions</h1><p class="text-muted mb-0">Les enregistrements sont conservés, corrections comprises.</p></div><a class="btn btn-dark" href="{{ route('interventions.create') }}">Nouvelle intervention</a></div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('warning'))<div class="alert alert-warning">{{ session('warning') }}</div>@endif
    <div class="card border-0 shadow-sm"><div class="card-body"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Date</th><th>Matricule / véhicule</th><th>Garage</th><th>Type</th><th>Km</th><th>Pièces</th><th>Total</th><th>État</th></tr></thead><tbody>
    @forelse ($interventions as $intervention)
        <tr><td>{{ $intervention->date_intervention->format('d/m/Y') }}</td><td>{{ $vehiclePlates[$intervention->vehicle_id] ?? ('#'.$intervention->vehicle_id) }}</td><td>{{ $intervention->garage->nom }}</td><td>{{ $intervention->type->libelle }}</td><td>{{ number_format($intervention->km, 0, ',', ' ') }} @if ($intervention->km_anomaly)<span class="badge text-bg-danger">Anomalie</span>@endif</td><td>@forelse ($intervention->parts as $part)<div>{{ $part->nom }} ({{ $part->pivot->quantite }}) — {{ number_format($part->pivot->prix, 2, ',', ' ') }} DH / unité</div>@empty<span class="text-muted">—</span>@endforelse</td><td>{{ number_format($intervention->cout, 2, ',', ' ') }} DH</td><td>@if ($intervention->facture_path)<a href="{{ route('interventions.facture', $intervention) }}" class="d-block">Facture</a>@endif @if ($intervention->corrected_intervention_id)<span class="badge text-bg-info">Correction #{{ $intervention->corrected_intervention_id }}</span>@else{{ $intervention->statut }}@endif</td></tr>
    @empty<tr><td colspan="8" class="text-center text-muted py-5">Aucune intervention enregistrée.</td></tr>@endforelse
    </tbody></table></div>{{ $interventions->links() }}</div></div>
</div>
@endsection
