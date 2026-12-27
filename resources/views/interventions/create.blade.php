@extends('layouts.app')

@section('content')
<div class="container py-3" style="max-width:980px">
    <div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h3 mb-1">Nouvelle intervention</h1><p class="text-muted mb-0">Une intervention enregistrée reste dans l’historique.</p></div><a class="btn btn-outline-secondary" href="{{ route('interventions.index') }}">Historique</a></div>
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @if ($types->isEmpty())<div class="alert alert-warning">Aucun type d’intervention disponible. Lancez le seed des types d’intervention.</div>@endif
    @if ($vehicles->isEmpty())<div class="alert alert-info">La liste des véhicules apparaîtra après l’installation de la partie véhicules. Les routes utilisent la table <code>vehicles</code> et le champ <code>matricule</code>.</div>@endif
    <form class="card border-0 shadow-sm" method="POST" action="{{ route('interventions.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="card-body p-4">
            @if (auth()->user()->isAdmin())<div class="mb-3"><label class="form-label" for="garage_id">Garage réalisateur</label><select class="form-select" id="garage_id" name="garage_id" required><option value="">Choisir un garage validé</option>@foreach ($garages as $garage)<option value="{{ $garage->id }}" @selected(old('garage_id') == $garage->id)>{{ $garage->nom }} — {{ $garage->ville }}</option>@endforeach</select></div>@endif
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="matricule">Matricule du véhicule</label><input class="form-control" id="matricule" name="matricule" list="vehicle-list" value="{{ old('matricule') }}" required><datalist id="vehicle-list">@foreach ($vehicles as $vehicle)<option value="{{ $vehicle->matricule }}">{{ trim(($vehicle->marque ?? '').' '.($vehicle->modele ?? '')) }}</option>@endforeach</datalist></div>
                <div class="col-md-6"><label class="form-label" for="type_id">Type d’intervention</label><select class="form-select" id="type_id" name="type_id" required><option value="">Choisir un type</option>@foreach ($types as $type)<option value="{{ $type->id }}" @selected(old('type_id') == $type->id)>{{ $type->libelle }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label" for="date_intervention">Date</label><input class="form-control" id="date_intervention" name="date_intervention" type="date" max="{{ now()->toDateString() }}" value="{{ old('date_intervention', now()->toDateString()) }}" required></div>
                <div class="col-md-4"><label class="form-label" for="km">Kilométrage (km)</label><input class="form-control" id="km" name="km" type="number" min="0" value="{{ old('km') }}" required><div id="kmWarning" class="form-text text-danger" role="status"></div></div>
                <div class="col-md-4"><label class="form-label" for="labor">Main-d’œuvre (DH)</label><input class="form-control" id="labor" name="labor" type="number" min="0" step="0.01" value="{{ old('labor', '0') }}"></div>
                <div class="col-12"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea></div>
                <div class="col-12"><div class="d-flex justify-content-between align-items-center"><label class="form-label mb-0">Pièces utilisées</label><button class="btn btn-sm btn-outline-dark" id="addPart" type="button">Ajouter une pièce</button></div><div id="parts" class="mt-2"></div></div>
                <div class="col-md-6"><label class="form-label" for="facture">Facture (PDF ou image, 10 Mo max.)</label><input class="form-control" id="facture" name="facture" type="file" accept=".pdf,.jpg,.jpeg,.png"></div>
                <div class="col-md-6 d-flex align-items-end justify-content-md-end"><strong>Total : <span id="total">0.00 DH</span></strong></div>
                <div class="col-12"><label class="form-label" for="corrected_intervention_id">Intervention corrigée (facultatif)</label><input class="form-control" id="corrected_intervention_id" name="corrected_intervention_id" type="number" min="1" value="{{ old('corrected_intervention_id') }}"><div class="form-text">Une correction crée une nouvelle ligne et conserve l’enregistrement initial.</div></div>
            </div>
        </div>
        <div class="card-footer bg-white border-0 px-4 pb-4"><button class="btn btn-dark" type="submit" @disabled($types->isEmpty())>Enregistrer l’intervention</button></div>
    </form>
</div>
@endsection

@push('scripts')<script src="{{ asset('js/intervention.js') }}"></script>@endpush
