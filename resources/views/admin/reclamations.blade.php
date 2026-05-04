@extends('layouts.admin')
@section('title','Réclamations')
@section('content')
<div class="card p-4">
    <form method="GET" class="d-flex gap-3 mb-4">
        <select name="statut" class="form-select" style="max-width:180px">
            <option value="">Tous statuts</option>
            <option value="en_attente" {{ request('statut')=='en_attente'?'selected':'' }}>En attente</option>
            <option value="traite" {{ request('statut')=='traite'?'selected':'' }}>Traité</option>
            <option value="ferme" {{ request('statut')=='ferme'?'selected':'' }}>Fermé</option>
        </select>
        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Filtrer</button>
    </form>
    @forelse($reclamations as $rec)
    <div class="card mb-3 p-3" style="border-radius:12px;border:1px solid #eee">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
                <h6 class="fw-600 mb-1">{{ $rec->sujet }}</h6>
                <small class="text-muted"><i class="bi bi-person me-1"></i>{{ $rec->user->full_name }} &nbsp;•&nbsp; <i class="bi bi-calendar me-1"></i>{{ $rec->created_at->format('d/m/Y H:i') }}</small>
            </div>
            {!! $rec->statut_badge !!}
        </div>
        <p class="text-muted mb-3" style="font-size:.9rem">{{ $rec->message }}</p>
        @if($rec->reponse_admin)
            <div class="alert alert-success py-2 mb-3"><strong><i class="bi bi-reply me-2"></i>Réponse admin :</strong><br>{{ $rec->reponse_admin }}</div>
        @endif
        @if($rec->statut === 'en_attente')
        <form method="POST" action="{{ route('admin.reclamations.repondre',$rec) }}">@csrf
            <div class="d-flex gap-2">
                <textarea name="reponse_admin" class="form-control" rows="2" placeholder="Votre réponse..." required></textarea>
                <button type="submit" class="btn btn-primary px-3"><i class="bi bi-send-fill"></i></button>
            </div>
        </form>
        @endif
    </div>
    @empty
    <div class="text-center text-muted py-4"><i class="bi bi-chat-left-text" style="font-size:3rem;color:#ccc"></i><p class="mt-2">Aucune réclamation</p></div>
    @endforelse
    <div class="mt-3">{{ $reclamations->withQueryString()->links() }}</div>
</div>
@endsection
