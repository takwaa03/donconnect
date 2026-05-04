@extends('layouts.admin')
@section('title','Gestion des Avis')
@section('content')

{{-- Stats --}}
<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="stat-card green"><div class="d-flex justify-content-between align-items-start"><div><h3>{{ $stats['total'] }}</h3><p class="mb-0 opacity-75">Total avis</p></div><i class="bi bi-star-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
    <div class="col-md-3"><div class="stat-card orange"><div class="d-flex justify-content-between align-items-start"><div><h3>{{ $stats['moyenne'] }}<small style="font-size:1.2rem">/5</small></h3><p class="mb-0 opacity-75">Note moyenne</p></div><i class="bi bi-award-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
    <div class="col-md-3"><div class="stat-card blue"><div class="d-flex justify-content-between align-items-start"><div><h3>{{ $stats['visibles'] }}</h3><p class="mb-0 opacity-75">Visibles</p></div><i class="bi bi-eye-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
    <div class="col-md-3"><div class="stat-card red"><div class="d-flex justify-content-between align-items-start"><div><h3>{{ $stats['masques'] }}</h3><p class="mb-0 opacity-75">Masqués</p></div><i class="bi bi-eye-slash-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
</div>

<div class="card p-4">
    {{-- Filtres --}}
    <form method="GET" class="d-flex gap-3 mb-4 flex-wrap">
        <select name="rating" class="form-select" style="max-width:160px">
            <option value="">Toutes les notes</option>
            @for($i=5;$i>=1;$i--)
            <option value="{{ $i }}" {{ request('rating')==$i?'selected':'' }}>{{ $i }} étoile{{ $i>1?'s':'' }}</option>
            @endfor
        </select>
        <select name="visibility" class="form-select" style="max-width:160px">
            <option value="">Tous</option>
            <option value="visible" {{ request('visibility')=='visible'?'selected':'' }}>Visibles</option>
            <option value="masque" {{ request('visibility')=='masque'?'selected':'' }}>Masqués</option>
        </select>
        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Filtrer</button>
        <a href="{{ route('admin.reviews') }}" class="btn btn-outline-secondary">Tout afficher</a>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Évaluateur</th>
                    <th>Don évalué</th>
                    <th>Donateur évalué</th>
                    <th>Note</th>
                    <th>Commentaire</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                <tr class="{{ !$review->is_visible ? 'table-secondary' : '' }}">
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;background:#e8f5e9;color:#2E7D5E;font-weight:700;font-size:.8rem">{{ substr($review->user->prenom,0,1) }}</div>
                            <span style="font-size:.85rem">{{ $review->user->full_name }}</span>
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('dons.show',$review->don) }}" target="_blank" style="font-size:.85rem;color:#2E7D5E;text-decoration:none">
                            {{ Str::limit($review->don->titre,30) }}
                        </a>
                    </td>
                    <td style="font-size:.85rem">{{ $review->reviewedUser->full_name }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-1">
                            {!! $review->stars_html !!}
                            <strong class="ms-1">{{ $review->rating }}/5</strong>
                        </div>
                    </td>
                    <td style="font-size:.85rem;max-width:200px">
                        {{ $review->commentaire ? Str::limit($review->commentaire,60) : '—' }}
                    </td>
                    <td style="font-size:.8rem;color:#888">{{ $review->created_at->format('d/m/Y') }}</td>
                    <td>
                        @if($review->is_visible)
                            <span class="badge bg-success">Visible</span>
                        @else
                            <span class="badge bg-secondary">Masqué</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <form method="POST" action="{{ route('admin.reviews.toggle',$review) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm {{ $review->is_visible ? 'btn-warning' : 'btn-success' }}"
                                    title="{{ $review->is_visible ? 'Masquer' : 'Afficher' }}">
                                    <i class="bi bi-{{ $review->is_visible ? 'eye-slash' : 'eye' }}-fill"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.reviews.supprimer',$review) }}" onsubmit="return confirm('Supprimer cet avis ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Aucun avis trouvé</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $reviews->withQueryString()->links() }}</div>
</div>
@endsection
