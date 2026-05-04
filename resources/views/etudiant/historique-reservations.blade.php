@extends('layouts.app')
@section('title','Historique des Réservations')
@section('content')
<div class="container py-5">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('etudiant.dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left"></i></a>
        <h3 class="fw-700 mb-0" style="color:#1A1A2E">
            <i class="bi bi-clock-history me-2" style="color:#4CAF82"></i>Historique des réservations
        </h3>
    </div>

    @if($reservations->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-bookmark" style="font-size:5rem;color:#ccc"></i>
            <h5 class="mt-3 text-muted">Aucune réservation pour l'instant</h5>
            <a href="{{ route('home') }}" class="btn btn-primary mt-3">Parcourir les dons</a>
        </div>
    @else
    <div class="row g-4">
        @foreach($reservations as $res)
        <div class="col-12">
            <div class="card p-4">
                <div class="row align-items-center">
                    {{-- Image du don --}}
                    <div class="col-auto">
                        @if($res->don->image)
                            <img src="{{ asset('storage/'.$res->don->image) }}" style="width:80px;height:80px;object-fit:cover;border-radius:12px" alt="">
                        @else
                            <div style="width:80px;height:80px;background:#e8f5e9;border-radius:12px;display:flex;align-items:center;justify-content:center">
                                <i class="bi bi-gift" style="font-size:2rem;color:#4CAF82"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Infos don --}}
                    <div class="col">
                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                            <div>
                                <h6 class="fw-600 mb-1">
                                    <a href="{{ route('dons.show',$res->don) }}" style="color:#1A1A2E;text-decoration:none">
                                        {{ $res->don->titre }}
                                    </a>
                                </h6>
                                <div class="d-flex gap-3 flex-wrap">
                                    <small class="text-muted"><i class="bi bi-tag me-1"></i>{{ $res->don->categorie }}</small>
                                    @if($res->don->ville)<small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $res->don->ville }}</small>@endif
                                    <small class="text-muted"><i class="bi bi-person me-1"></i>{{ $res->don->auteur_nom }}</small>
                                </div>

                                {{-- Note du donateur --}}
                                @if(!$res->don->is_anonymous)
                                    @php $nbAvis = $res->don->user->reviewsRecus()->where('is_visible',true)->count(); @endphp
                                    @if($nbAvis > 0)
                                    <div class="mt-1">
                                        {!! $res->don->user->stars_html !!}
                                        <small class="text-muted ms-1">({{ $res->don->user->moyenne_rating }}/5 — {{ $nbAvis }} avis)</small>
                                    </div>
                                    @endif
                                @endif
                            </div>

                            {{-- Statut réservation --}}
                            <div class="text-end">
                                {!! $res->statut_badge !!}
                                <div class="mt-1"><small class="text-muted"><i class="bi bi-calendar me-1"></i>{{ $res->created_at->format('d/m/Y') }}</small></div>
                            </div>
                        </div>

                        {{-- Message envoyé --}}
                        @if($res->message)
                            <div class="mt-2 px-3 py-2" style="background:#f8f9fa;border-radius:8px;font-size:.85rem">
                                <i class="bi bi-chat-quote me-1 text-muted"></i><em>{{ $res->message }}</em>
                            </div>
                        @endif

                        {{-- Bouton laisser avis si accepté --}}
                        @if($res->statut === 'accepte')
                            @php
                                $aDejaReviewe = \App\Models\Review::where('don_id',$res->don->id)->where('user_id',Auth::id())->exists();
                            @endphp
                            <div class="mt-3">
                                @if($aDejaReviewe)
                                    <span class="badge bg-success"><i class="bi bi-star-fill me-1"></i>Avis déjà publié</span>
                                @else
                                    <button class="btn btn-sm btn-outline-warning" data-bs-toggle="collapse" data-bs-target="#reviewForm{{ $res->id }}">
                                        <i class="bi bi-star me-1"></i>Laisser un avis
                                    </button>
                                    <div class="collapse mt-3" id="reviewForm{{ $res->id }}">
                                        <div class="p-3" style="background:#fffdf0;border-radius:10px;border:1.5px solid #ffe082">
                                            <form method="POST" action="{{ route('dons.review',$res->don) }}">
                                                @csrf
                                                <div class="mb-3">
                                                    <label class="form-label fw-500">Note *</label>
                                                    <div class="d-flex gap-2 star-group" id="stars-{{ $res->id }}">
                                                        @for($i=1;$i<=5;$i++)
                                                            <i class="bi bi-star-fill star-btn" data-val="{{ $i }}" data-group="{{ $res->id }}" style="font-size:1.8rem;cursor:pointer;color:#ccc;transition:color .1s"></i>
                                                        @endfor
                                                    </div>
                                                    <input type="hidden" name="rating" id="ratingInput-{{ $res->id }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-500">Commentaire (optionnel)</label>
                                                    <textarea name="commentaire" class="form-control" rows="2" placeholder="Partagez votre expérience..."></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-warning btn-sm"><i class="bi bi-send me-1"></i>Publier</button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $reservations->links() }}
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
// Star rating for each form
document.querySelectorAll('.star-btn').forEach(star => {
    const group = star.dataset.group;
    const groupStars = document.querySelectorAll(`.star-btn[data-group="${group}"]`);
    const input = document.getElementById(`ratingInput-${group}`);

    star.addEventListener('mouseover', () => {
        groupStars.forEach(s => s.style.color = s.dataset.val <= star.dataset.val ? '#FFB300' : '#ccc');
    });
    star.addEventListener('mouseout', () => {
        const val = input ? input.value : 0;
        groupStars.forEach(s => s.style.color = s.dataset.val <= val ? '#FFB300' : '#ccc');
    });
    star.addEventListener('click', () => {
        if(input) input.value = star.dataset.val;
        groupStars.forEach(s => s.style.color = s.dataset.val <= star.dataset.val ? '#FFB300' : '#ccc');
    });
});
</script>
@endsection
