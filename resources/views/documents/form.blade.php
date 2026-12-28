{{-- Champs communs à l'ajout et à la modification --}}
@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="mb-3">
    <label class="form-label" for="vehicule_id">Véhicule</label>
    <select class="form-select" id="vehicule_id" name="vehicule_id" required>
        @foreach($vehicules as $vehicule)
            <option value="{{ $vehicule->id }}" @selected(old('vehicule_id', $document->vehicule_id ?? '') == $vehicule->id)>
                {{ $vehicule->matricule }} - {{ $vehicule->marque }} {{ $vehicule->modele }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label" for="type">Type</label>
    <select class="form-select" id="type" name="type" required>
        @foreach(['Assurance', 'Visite technique', 'Vignette', 'Carte grise'] as $type)
            <option @selected(old('type', $document->type ?? '') == $type)>{{ $type }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label" for="date_emission">Date d'émission</label>
    <input class="form-control" type="date" id="date_emission" name="date_emission"
           value="{{ old('date_emission', isset($document) ? $document->date_emission?->format('Y-m-d') : '') }}">
</div>

<div class="mb-3">
    <label class="form-label" for="date_expiration">Date d'expiration</label>
    <input class="form-control" type="date" id="date_expiration" name="date_expiration"
           value="{{ old('date_expiration', isset($document) ? $document->date_expiration->format('Y-m-d') : '') }}">
</div>
