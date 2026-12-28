@extends('app')

@section('content')
<h2 class="page-title">Ajouter un document</h2>

<div class="card-v">
    {{-- enctype est obligatoire pour envoyer un fichier --}}
    <form method="post" action="{{ route('document.store') }}" enctype="multipart/form-data">
        @csrf
        @include('documents.form')

        <div class="mb-3">
            <label class="form-label" for="fichier">Fichier (PDF, JPG, PNG - 2 Mo max)</label>
            <input class="form-control" type="file" id="fichier" name="fichier">
            <div class="text-danger" id="fileError"></div>
        </div>

        <button class="btn-v" type="submit">Enregistrer</button>
        <a class="btn-v-outline" href="{{ route('document.index') }}">Annuler</a>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/documents.js') }}"></script>
@endpush
