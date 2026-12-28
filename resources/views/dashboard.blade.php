@extends('app')

@section('content')
<h2 class="page-title">Tableau de bord</h2>

<div class="stats">
    <div class="card-v"><div class="stat-value">{{ $nbVehicules }}</div>Véhicules</div>
    <div class="card-v"><div class="stat-value">{{ $nbDocuments }}</div>Documents</div>
    <div class="card-v"><div class="stat-value">{{ $nbBientot }}</div>Expirent bientôt</div>
    <div class="card-v"><div class="stat-value">{{ $nbExpires }}</div>Expirés</div>
</div>

<div class="card-v" id="graphique"
     data-valides="{{ $nbDocuments - $nbBientot - $nbExpires }}"
     data-bientot="{{ $nbBientot }}"
     data-expires="{{ $nbExpires }}">
    <h5>État des documents</h5>

    <div>Valides : {{ $nbDocuments - $nbBientot - $nbExpires }}</div>
    <div class="progress mb-3"><div class="progress-bar badge-ok" id="barreValides"></div></div>

    <div>Expirent bientôt : {{ $nbBientot }}</div>
    <div class="progress mb-3"><div class="progress-bar badge-warning" id="barreBientot"></div></div>

    <div>Expirés : {{ $nbExpires }}</div>
    <div class="progress"><div class="progress-bar badge-danger" id="barreExpires"></div></div>
</div>

<div class="card-v">
    <h5>Prochaines échéances</h5>
    <table class="table mb-0">
        @foreach($prochains as $document)
        <tr>
            <td><span class="plate">{{ $document->vehicule->matricule }}</span></td>
            <td>{{ $document->type }}</td>
            <td><span class="badge-v badge-{{ $document->niveau() }}">{{ $document->date_expiration->format('d/m/Y') }}</span></td>
        </tr>
        @endforeach
    </table>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/dashboard.js') }}"></script>
@endpush
