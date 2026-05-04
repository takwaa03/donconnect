{{-- reservations.blade.php --}}
@extends('layouts.app')
@section('title','Réservations')
@section('content')
<div class="container py-5">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('etudiant.mes-dons') }}" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left"></i></a>
        <div><h3 class="fw-700 mb-0" style="color:#1A1A2E">Réservations pour :</h3><p class="text-muted mb-0">{{ $don->titre }}</p></div>
    </div>
    @forelse($reservations as $res)
    <div class="card mb-3 p-4">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:#e8f5e9;color:#2E7D5E;font-weight:700">{{ substr($res->user->prenom,0,1) }}</div>
                    <strong>{{ $res->user->full_name }}</strong>
                </div>
                <small class="text-muted"><i class="bi bi-envelope me-1"></i>{{ $res->user->email }}</small>
                @if($res->user->telephone)<small class="text-muted ms-3"><i class="bi bi-telephone me-1"></i>{{ $res->user->telephone }}</small>@endif
                @if($res->message)<p class="mt-2 mb-0" style="font-size:.9rem;background:#f8f9fa;padding:8px 12px;border-radius:8px"><i class="bi bi-chat-quote me-1" style="color:#4CAF82"></i>{{ $res->message }}</p>@endif
                <small class="text-muted d-block mt-1"><i class="bi bi-calendar me-1"></i>{{ $res->created_at->format('d/m/Y H:i') }}</small>
            </div>
            <div class="d-flex flex-column align-items-end gap-2">
                {!! $res->statut_badge !!}
                @if($res->statut === 'en_attente')
                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('etudiant.reservations.accepter',$res) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-success"><i class="bi bi-check-lg me-1"></i>Accepter</button></form>
                    <form method="POST" action="{{ route('etudiant.reservations.refuser',$res) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg me-1"></i>Refuser</button></form>
                </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-5"><i class="bi bi-bookmark" style="font-size:4rem;color:#ccc"></i><h5 class="mt-3 text-muted">Aucune réservation pour ce don</h5></div>
    @endforelse
</div>
@endsection
