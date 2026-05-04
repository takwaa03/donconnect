@extends('layouts.app')
@section('title','Mon Espace')
@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col">
            <h3 class="fw-700" style="color:#1A1A2E">Bonjour, {{ Auth::user()->prenom }} 👋</h3>
            <p class="text-muted">Voici un aperçu de votre activité sur DonConnect</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('etudiant.dons.creer') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Publier un don</a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3"><div class="card p-4 text-center" style="border-top:4px solid #2E7D5E"><h2 class="fw-700" style="color:#2E7D5E">{{ $stats['dons_publies'] }}</h2><p class="text-muted mb-0">Dons publiés</p></div></div>
        <div class="col-md-3"><div class="card p-4 text-center" style="border-top:4px solid #4CAF82"><h2 class="fw-700" style="color:#4CAF82">{{ $stats['dons_valides'] }}</h2><p class="text-muted mb-0">Dons validés</p></div></div>
        <div class="col-md-3"><div class="card p-4 text-center" style="border-top:4px solid #FF8C42"><h2 class="fw-700" style="color:#FF8C42">{{ $stats['reservations'] }}</h2><p class="text-muted mb-0">Réservations</p></div></div>
        <div class="col-md-3"><div class="card p-4 text-center" style="border-top:4px solid #42A5F5"><h2 class="fw-700" style="color:#42A5F5">{{ $stats['reclamations'] }}</h2><p class="text-muted mb-0">Réclamations</p></div></div>
    </div>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-600 mb-0">Mes derniers dons</h6>
                    <a href="{{ route('etudiant.mes-dons') }}" class="btn btn-sm btn-outline-success">Voir tout</a>
                </div>
                @forelse($mes_dons as $don)
                <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                    @if($don->image)<img src="{{ asset('storage/'.$don->image) }}" style="width:50px;height:50px;object-fit:cover;border-radius:10px">
                    @else<div style="width:50px;height:50px;background:#e8f5e9;border-radius:10px;display:flex;align-items:center;justify-content:center"><i class="bi bi-gift" style="color:#4CAF82"></i></div>@endif
                    <div class="flex-grow-1">
                        <strong style="font-size:.9rem">{{ $don->titre }}</strong>
                        @if($don->is_anonymous)<span class="badge bg-secondary ms-1" style="font-size:.7rem"><i class="bi bi-incognito me-1"></i>Anonyme</span>@endif
                        <div style="font-size:.8rem;color:#888">{{ $don->created_at->format('d/m/Y') }}</div>
                    </div>
                    {!! $don->statut_badge !!}
                </div>
                @empty<p class="text-muted text-center py-3">Vous n'avez pas encore publié de don</p>@endforelse
            </div>
        </div>

        <div class="col-md-5">
            <div class="card p-4">
                <h6 class="fw-600 mb-3">Actions rapides</h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('etudiant.dons.creer') }}" class="btn btn-primary text-start"><i class="bi bi-plus-circle me-2"></i>Publier un don</a>
                    <a href="{{ route('etudiant.mes-dons') }}" class="btn btn-outline-success text-start"><i class="bi bi-gift me-2"></i>Mes dons</a>
                    <a href="{{ route('etudiant.historique-reservations') }}" class="btn btn-outline-info text-start"><i class="bi bi-clock-history me-2"></i>Mes réservations</a>
                    <a href="{{ route('etudiant.reclamations.creer') }}" class="btn btn-outline-warning text-start"><i class="bi bi-chat me-2"></i>Faire une réclamation</a>
                    <a  href="{{ route('etudiant.reclamations') }}"  class="btn btn-outline-warning text-start" style="color:#56701e"><i class="bi bi-chat me-2"></i>Mes réclamations</a>
                   
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
