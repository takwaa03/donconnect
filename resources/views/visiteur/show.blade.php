@extends('layouts.app')
@section('title',$don->titre)
@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-7">
            @if($don->image)
                <img src="{{ asset('storage/'.$don->image) }}" alt="{{ $don->titre }}" class="img-fluid rounded-4 mb-4 w-100" style="max-height:450px;object-fit:cover">
            @else
                <div class="rounded-4 mb-4 d-flex align-items-center justify-content-center" style="height:300px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9)">
                    <i class="bi bi-gift" style="font-size:5rem;color:#4CAF82"></i>
                </div>
            @endif

            {{-- REVIEWS --}}
            <div class="card p-4 mt-2">
                <h5 class="fw-600 mb-3"><i class="bi bi-star-fill me-2" style="color:#FFB300"></i>Avis & Notes
                    <span class="badge bg-secondary ms-2" style="font-size:.8rem">{{ $reviews->count() }}</span>
                </h5>
                @forelse($reviews as $review)
                <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#e8f5e9;color:#2E7D5E;font-weight:700">
                        {{ substr($review->user->prenom,0,1) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong style="font-size:.9rem">{{ $review->user->prenom }}</strong>
                                <span class="ms-2">{!! $review->stars_html !!}</span>
                            </div>
                            <small class="text-muted">{{ $review->created_at->format('d/m/Y') }}</small>
                        </div>
                        @if($review->commentaire)
                            <p class="mb-0 mt-1 text-muted" style="font-size:.9rem">{{ $review->commentaire }}</p>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-muted text-center py-2">Aucun avis pour ce don.</p>
                @endforelse

                {{-- Formulaire review pour réservant accepté --}}
                @auth
                    @if($peut_reviewer)
                        @if($a_deja_reviewe)
                            <div class="alert alert-success py-2 mb-0"><i class="bi bi-check-circle me-2"></i>Vous avez déjà laissé un avis.</div>
                        @else
                        <div class="mt-3 p-3" style="background:#f8fdf9;border-radius:12px;border:1.5px solid #c8e6c9">
                            <h6 class="fw-600 mb-3"><i class="bi bi-pencil-square me-2" style="color:#2E7D5E"></i>Laisser un avis</h6>
                            <form method="POST" action="{{ route('dons.review',$don) }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-500">Note *</label>
                                    <div class="d-flex gap-2" id="starRating">
                                        @for($i=1;$i<=5;$i++)
                                            <i class="bi bi-star-fill star-btn" data-val="{{ $i }}" style="font-size:1.8rem;cursor:pointer;color:#ccc;transition:color .1s" data-val="{{ $i }}"></i>
                                        @endfor
                                    </div>
                                    <input type="hidden" name="rating" id="ratingInput" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-500">Commentaire (optionnel)</label>
                                    <textarea name="commentaire" class="form-control" rows="3" placeholder="Partagez votre expérience..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="bi bi-send me-2"></i>Publier l'avis</button>
                            </form>
                        </div>
                        @endif
                    @endif
                @endauth
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="badge-cat">{{ $don->categorie }}</span>
                    <div class="d-flex align-items-center gap-2">
                        @if($don->is_anonymous)<span class="badge bg-secondary"><i class="bi bi-incognito me-1"></i>Anonyme</span>@endif
                        {!! $don->statut_badge !!}
                    </div>
                </div>
                <h2 class="fw-700 mb-2">{{ $don->titre }}</h2>
                <p class="text-muted mb-3">{{ $don->description }}</p>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1"><i class="bi bi-boxes me-2"></i>État : <strong>{{ str_replace('_',' ',$don->etat_objet) }}</strong></small>
                    @if($don->ville)<small class="text-muted d-block mb-1"><i class="bi bi-geo-alt me-2"></i>Ville : <strong>{{ $don->ville }}</strong></small>@endif
                    <small class="text-muted d-block mb-1"><i class="bi bi-person me-2"></i>Donateur :
                        <strong>{{ $don->auteur_nom }}</strong>
                        @if(!$don->is_anonymous && $don->user->reviewsRecus()->where('is_visible',true)->count() > 0)
                            <span class="ms-1">{!! $don->user->stars_html !!}</span>
                            <small class="text-muted">({{ $don->user->moyenne_rating }}/5)</small>
                        @endif
                    </small>
                    <small class="text-muted d-block"><i class="bi bi-calendar me-2"></i>Publié le : <strong>{{ $don->created_at->format('d/m/Y') }}</strong></small>
                </div>

                @auth
                    @if(Auth::user()->role === 'etudiant' && $don->user_id !== Auth::id())
                        @if($don->statut === 'valide')
                            @if($deja_reserve)
                                <div class="alert alert-info py-2"><i class="bi bi-info-circle me-2"></i>Vous avez déjà réservé ce don.</div>
                            @else
                                <form method="POST" action="{{ route('dons.reserver',$don) }}">@csrf
                                    <div class="mb-3"><label class="form-label fw-500">Message (optionnel)</label>
                                        <textarea class="form-control" name="message" rows="3" placeholder="Présentez-vous..."></textarea></div>
                                    <button type="submit" class="btn btn-primary w-100 btn-lg"><i class="bi bi-bookmark-heart me-2"></i>Réserver ce don</button>
                                </form>
                            @endif
                        @else
                            <div class="alert alert-warning py-2"><i class="bi bi-hourglass me-2"></i>Ce don n'est plus disponible.</div>
                        @endif
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary w-100 btn-lg"><i class="bi bi-box-arrow-in-right me-2"></i>Connectez-vous pour réserver</a>
                @endauth
            </div>

            @if($don->latitude && $don->longitude)
            <div class="card mt-3 p-3">
                <h6 class="fw-600 mb-2"><i class="bi bi-geo-alt me-2" style="color:#2E7D5E"></i>Localisation</h6>
                <div id="mapDetail" style="height:200px;border-radius:10px"></div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
@if($don->latitude && $don->longitude)
<script>
const map=L.map('mapDetail').setView([{{ $don->latitude }},{{ $don->longitude }}],13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
L.marker([{{ $don->latitude }},{{ $don->longitude }}]).addTo(map).bindPopup('<strong>{{ $don->titre }}</strong><br>{{ $don->ville }}').openPopup();
</script>
@endif
<script>
// Star rating interaction
const stars = document.querySelectorAll('.star-btn');
const input = document.getElementById('ratingInput');
if (stars.length) {
    stars.forEach(star => {
        star.addEventListener('mouseover', () => {
            stars.forEach(s => s.style.color = s.dataset.val <= star.dataset.val ? '#FFB300' : '#ccc');
        });
        star.addEventListener('mouseout', () => {
            const val = input ? input.value : 0;
            stars.forEach(s => s.style.color = s.dataset.val <= val ? '#FFB300' : '#ccc');
        });
        star.addEventListener('click', () => {
            if(input) input.value = star.dataset.val;
            stars.forEach(s => s.style.color = s.dataset.val <= star.dataset.val ? '#FFB300' : '#ccc');
        });
    });
}
</script>
@endsection
