@extends('app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title mb-0">Documents</h2>
    <a class="btn-v" href="{{ route('document.create') }}">+ Ajouter</a>
</div>

@if(session('successMsg'))
    <div class="alert alert-success">{{ session('successMsg') }}</div>
@endif

<div class="card-v table-responsive">
    <table class="table align-middle">
        <thead>
            <tr><th>Véhicule</th><th>Type</th><th>Expiration</th><th>Action</th></tr>
        </thead>
        <tbody>
            @foreach($documents as $document)
            <tr>
                <td><span class="plate">{{ $document->vehicule->matricule }}</span></td>
                <td>{{ $document->type }}</td>
                <td><span class="badge-v badge-{{ $document->niveau() }}">{{ $document->date_expiration->format('d/m/Y') }}</span></td>
                <td>
                    <a class="btn btn-sm btn-outline-dark" href="{{ route('document.download', $document->id) }}">Télécharger</a>
                    <a class="btn btn-sm btn-outline-dark" href="{{ route('document.show', $document->id) }}">Modifier</a>
                    <form action="{{ route('document.destroy', $document->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $documents->links() }}
</div>
@endsection
