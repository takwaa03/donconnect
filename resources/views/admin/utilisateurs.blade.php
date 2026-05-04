@extends('layouts.admin')
@section('title','Utilisateurs')
@section('content')
<div class="card p-4">
    <form method="GET" class="d-flex gap-3 mb-4">
        <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="{{ request('search') }}" style="max-width:300px">
        <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Chercher</button>
        <a href="{{ route('admin.utilisateurs') }}" class="btn btn-outline-secondary">Réinitialiser</a>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>#</th><th>Utilisateur</th><th>Email</th><th>Téléphone</th><th>Rôle</th><th>Statut</th><th>Inscrit</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td class="text-muted" style="font-size:.85rem">{{ $user->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#e8f5e9;color:#2E7D5E;font-weight:700;font-size:.85rem;flex-shrink:0">{{ substr($user->prenom,0,1) }}</div>
                            <div><strong style="font-size:.9rem">{{ $user->full_name }}</strong></div>
                        </div>
                    </td>
                    <td style="font-size:.85rem">{{ $user->email }}</td>
                    <td style="font-size:.85rem">{{ $user->telephone ?? '-' }}</td>
                    <td><span class="badge {{ $user->role==='admin'?'bg-dark':'bg-primary' }}">{{ ucfirst($user->role) }}</span></td>
                    <td><span class="badge {{ $user->is_active?'bg-success':'bg-danger' }}">{{ $user->is_active?'Actif':'Inactif' }}</span></td>
                    <td style="font-size:.8rem;color:#888">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <form method="POST" action="{{ route('admin.utilisateurs.toggle',$user) }}">@csrf @method('PATCH')
                                <button class="btn btn-sm {{ $user->is_active?'btn-warning':'btn-success' }}" title="{{ $user->is_active?'Désactiver':'Activer' }}"><i class="bi bi-{{ $user->is_active?'pause-fill':'play-fill' }}"></i></button>
                            </form>
                            <form method="POST" action="{{ route('admin.utilisateurs.supprimer',$user) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Aucun utilisateur trouvé</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $users->withQueryString()->links() }}</div>
</div>
@endsection
