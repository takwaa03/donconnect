@extends('layouts.app')
@section('title','Mes Réclamations')
@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-700 mb-0" style="color:#1A1A2E"><i class="bi bi-chat-left-text me-2" style="color:#4CAF82"></i>Mes réclamations</h3>
        <a href="{{ route('etudiant.reclamations.creer') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Nouvelle réclamation</a>
    </div>
    @forelse($reclamations as $rec)
    <div class="card mb-3 p-4">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <h6 class="fw-600 mb-0">{{ $rec->sujet }}</h6>
            {!! $rec->statut_badge !!}
        </div>
        <p class="text-muted" style="font-size:.9rem">{{ $rec->message }}</p>
        @if($rec->reponse_admin)<div class="alert alert-success py-2"><strong><i class="bi bi-reply me-2"></i>Réponse :</strong> {{ $rec->reponse_admin }}</div>@endif
        <small class="text-muted"><i class="bi bi-calendar me-1"></i>{{ $rec->created_at->format('d/m/Y') }}</small>
    </div>
    @empty
    <div class="text-center py-5"><i class="bi bi-chat-left-text" style="font-size:4rem;color:#ccc"></i><h5 class="mt-3 text-muted">Aucune réclamation</h5></div>
    @endforelse
    <div class="mt-3">{{ $reclamations->links() }}</div>
</div>
@endsection
