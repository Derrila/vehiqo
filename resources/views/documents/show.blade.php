@extends('app')

@section('content')
<h2 class="page-title">Modifier le document</h2>

<div class="card-v">
    <form method="post" action="{{ route('document.update', $document->id) }}">
        @csrf
        @method('PUT')
        @include('documents.form')

        <button class="btn-v" type="submit">Modifier</button>
        <a class="btn-v-outline" href="{{ route('document.index') }}">Annuler</a>
    </form>
</div>
@endsection
