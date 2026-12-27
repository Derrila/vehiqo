@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><h1 class="h3 mb-1">Administration</h1><p class="text-muted mb-0">Validation des garages et gestion des accès.</p></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-secondary" type="submit">Déconnexion</button></form></div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <section class="card border-0 shadow-sm mb-4"><div class="card-body">
        <h2 class="h5 mb-3">Garages</h2>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Garage</th><th>Responsable</th><th>Ville</th><th>État</th><th class="text-end">Décision</th></tr></thead><tbody>
        @forelse ($garages as $garage)
            <tr>
                <td>{{ $garage->nom }}</td>
                <td>{{ $garage->user->name }}<small class="d-block text-muted">{{ $garage->user->email }}</small></td>
                <td>{{ $garage->ville }}</td>
                <td>
                    <span id="status-{{ $garage->id }}" class="badge text-bg-{{ $garage->status === 'valide' ? 'success' : ($garage->status === 'refuse' ? 'danger' : 'warning') }}">
                        {{ $garage->status === 'valide' ? 'Validé' : ($garage->status === 'refuse' ? 'Refusé' : 'En attente') }}
                    </span>
                    @if ($garage->status === 'refuse' && $garage->motif_refus)<small class="d-block text-muted mt-1">{{ $garage->motif_refus }}</small>@endif
                </td>
                <td class="text-end">
                    @if ($garage->status === 'en_attente')
                        <button class="btn btn-sm btn-success" data-garage="{{ $garage->id }}" data-status="valide" type="button">Valider</button>
                        <button class="btn btn-sm btn-outline-danger" data-garage="{{ $garage->id }}" data-status="refuse" type="button">Refuser</button>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
            </tr>
        @empty<tr><td colspan="5" class="text-center text-muted py-4">Aucun garage inscrit.</td></tr>@endforelse
        </tbody></table></div>{{ $garages->links() }}
    </div></section>
    <section class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5 mb-3">Comptes utilisateurs</h2>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Garage</th><th>État</th><th></th></tr></thead><tbody>
        @forelse ($users as $user)
            <tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role }}</td><td>{{ $user->garage?->nom ?? '—' }}</td><td><span id="user-status-{{ $user->id }}">{{ $user->status }}</span></td><td class="text-end">@if (! $user->isAdmin())<button class="btn btn-sm btn-outline-dark" data-user="{{ $user->id }}" data-status="{{ $user->status === 'actif' ? 'suspendu' : 'actif' }}" type="button">{{ $user->status === 'actif' ? 'Suspendre' : 'Réactiver' }}</button>@endif</td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">Aucun compte.</td></tr>@endforelse
        </tbody></table></div>{{ $users->links() }}
    </div></section>
</div>
@endsection

@push('scripts')<script src="{{ asset('js/garages.js') }}"></script>@endpush
