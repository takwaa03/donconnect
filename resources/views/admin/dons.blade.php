@extends('layouts.admin')
@section('title','Gestion des Dons')
@section('content')
<div class="card p-4">
    <form method="GET" class="d-flex gap-3 mb-4 flex-wrap">
        <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="{{ request('search') }}" style="max-width:250px">
        <select name="statut" class="form-select" style="max-width:180px">
            <option value="">Tous statuts</option>
            <option value="en_attente" {{ request('statut')=='en_attente'?'selected':'' }}>En attente</option>
            <option value="valide" {{ request('statut')=='valide'?'selected':'' }}>Validé</option>
            <option value="rejete" {{ request('statut')=='rejete'?'selected':'' }}>Rejeté</option>
            <option value="reserve" {{ request('statut')=='reserve'?'selected':'' }}>Réservé</option>
        </select>
        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Filtrer</button>
        <a href="{{ route('admin.dons') }}" class="btn btn-outline-secondary">Tout</a>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Don</th><th>Donateur</th><th>Catégorie</th><th>Ville</th><th>Statut</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($dons as $don)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($don->image)<img src="{{ asset('storage/'.$don->image) }}" style="width:45px;height:45px;object-fit:cover;border-radius:8px">
                            @else<div style="width:45px;height:45px;background:#e8f5e9;border-radius:8px;display:flex;align-items:center;justify-content:center"><i class="bi bi-gift" style="color:#4CAF82"></i></div>@endif
                            <div><strong style="font-size:.85rem">{{ Str::limit($don->titre,35) }}</strong><div style="font-size:.75rem;color:#888">{{ Str::limit($don->description,50) }}</div></div>
                        </div>
                    </td>
                    <td style="font-size:.85rem">{{ $don->user->full_name }}</td>
                    <td><span style="font-size:.8rem;background:#e8f5e9;color:#2E7D5E;padding:3px 8px;border-radius:20px">{{ $don->categorie }}</span></td>
                    <td style="font-size:.85rem">{{ $don->ville ?? '-' }}</td>
                    <td>{!! $don->statut_badge !!}</td>
                    <td style="font-size:.8rem;color:#888">{{ $don->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <a href="{{ route('dons.show',$don) }}" class="btn btn-sm btn-outline-primary" target="_blank"><i class="bi bi-eye-fill"></i></a>
                            @if($don->statut === 'en_attente')
                                <form method="POST" action="{{ route('admin.dons.valider',$don) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-success" title="Valider"><i class="bi bi-check-lg"></i></button></form>
                                <form method="POST" action="{{ route('admin.dons.rejeter',$don) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-warning" title="Rejeter"><i class="bi bi-x-lg"></i></button></form>
                            @endif
                            <form method="POST" action="{{ route('admin.dons.supprimer',$don) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i></button></form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aucun don trouvé</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $dons->withQueryString()->links() }}</div>
</div>
@endsection
