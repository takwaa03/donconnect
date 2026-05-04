@extends('layouts.app')
@section('title','Mes Dons')
@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-700 mb-0" style="color:#1A1A2E"><i class="bi bi-gift me-2" style="color:#4CAF82"></i>Mes dons</h3>
        <a href="{{ route('etudiant.dons.creer') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Publier un don</a>
    </div>
    @if($dons->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-gift" style="font-size:5rem;color:#ccc"></i>
            <h5 class="mt-3 text-muted">Vous n'avez pas encore publié de don</h5>
            <a href="{{ route('etudiant.dons.creer') }}" class="btn btn-primary mt-3">Publier mon premier don</a>
        </div>
    @else
        <div class="row g-4">
            @foreach($dons as $don)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    @if($don->image)<img src="{{ asset('storage/'.$don->image) }}" class="don-img" alt="">
                    @else<div class="don-img d-flex align-items-center justify-content-center" style="background:#e8f5e9"><i class="bi bi-gift" style="font-size:3rem;color:#4CAF82"></i></div>@endif
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex gap-1 flex-wrap">
                                <span style="font-size:.78rem;background:#e8f5e9;color:#2E7D5E;padding:3px 8px;border-radius:20px">{{ $don->categorie }}</span>
                                @if($don->is_anonymous)<span class="badge bg-secondary" style="font-size:.7rem"><i class="bi bi-incognito me-1"></i>Anonyme</span>@endif
                            </div>
                            {!! $don->statut_badge !!}
                        </div>
                        <h6 class="fw-600">{{ $don->titre }}</h6>
                        <p class="text-muted small flex-grow-1">{{ Str::limit($don->description,70) }}</p>
                        @if($don->reservations_count > 0)
                            <div class="alert alert-info py-1 px-2 mb-2" style="font-size:.8rem">
                                <i class="bi bi-bookmark-fill me-1"></i>{{ $don->reservations_count }} réservation(s)
                                <a href="{{ route('etudiant.reservations',$don) }}" class="ms-2 text-decoration-none fw-600">Gérer</a>
                            </div>
                        @endif
                        <div class="d-flex gap-2 mt-2">
                            <a href="{{ route('etudiant.dons.edit',$don) }}" class="btn btn-sm btn-outline-primary flex-fill"><i class="bi bi-pencil me-1"></i>Modifier</a>
                            <form method="POST" action="{{ route('etudiant.dons.supprimer',$don) }}" onsubmit="return confirm('Supprimer ce don ?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $dons->links() }}</div>
    @endif
</div>
@endsection
