@extends('layouts.admin')
@section('title','Tableau de bord')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="stat-card green"><div class="d-flex justify-content-between align-items-start"><div><h3>{{ $stats['total_users'] }}</h3><p class="mb-0 opacity-75">Utilisateurs</p></div><i class="bi bi-people-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
    <div class="col-md-3"><div class="stat-card orange"><div class="d-flex justify-content-between align-items-start"><div><h3>{{ $stats['total_dons'] }}</h3><p class="mb-0 opacity-75">Total Dons</p></div><i class="bi bi-gift-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
    <div class="col-md-3"><div class="stat-card blue"><div class="d-flex justify-content-between align-items-start"><div><h3>{{ $stats['dons_en_attente'] }}</h3><p class="mb-0 opacity-75">En attente</p></div><i class="bi bi-hourglass-split" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
    <div class="col-md-3"><div class="stat-card red"><div class="d-flex justify-content-between align-items-start"><div><h3>{{ $stats['reclamations_attente'] }}</h3><p class="mb-0 opacity-75">Réclamations</p></div><i class="bi bi-chat-left-text-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
</div>

{{-- Reviews row --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card p-4 d-flex flex-row align-items-center gap-4">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:60px;height:60px;background:linear-gradient(135deg,#FFB300,#FF8F00);color:#fff;font-size:1.6rem;flex-shrink:0">
                <i class="bi bi-star-fill"></i>
            </div>
            <div>
                <h3 class="fw-700 mb-0" style="color:#1A1A2E">{{ $stats['total_reviews'] }} <small style="font-size:1rem;color:#888">avis</small></h3>
                <p class="text-muted mb-1">Note moyenne : <strong style="color:#FFB300">{{ $stats['moyenne_rating'] }}/5</strong></p>
                <a href="{{ route('admin.reviews') }}" class="btn btn-sm btn-outline-warning">Gérer les avis</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4 d-flex flex-row align-items-center gap-4">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:60px;height:60px;background:linear-gradient(135deg,#2E7D5E,#4CAF82);color:#fff;font-size:1.6rem;flex-shrink:0">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <h3 class="fw-700 mb-0" style="color:#1A1A2E">{{ $stats['dons_valides'] }} <small style="font-size:1rem;color:#888">validés</small></h3>
                <p class="text-muted mb-1">sur {{ $stats['total_dons'] }} dons au total</p>
                <a href="{{ route('admin.dons') }}" class="btn btn-sm btn-outline-success">Gérer les dons</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-600 mb-0">Derniers dons à valider</h6>
                <a href="{{ route('admin.dons') }}" class="btn btn-sm btn-outline-success">Voir tout</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Titre</th><th>Utilisateur</th><th>Statut</th><th>Action</th></tr></thead>
                    <tbody>
                        @foreach($recent_dons as $don)
                        <tr>
                            <td>
                                <strong>{{ Str::limit($don->titre,28) }}</strong>
                                @if($don->is_anonymous)<span class="badge bg-secondary ms-1" style="font-size:.7rem"><i class="bi bi-incognito"></i></span>@endif
                            </td>
                            <td>{{ $don->user->full_name }}</td>
                            <td>{!! $don->statut_badge !!}</td>
                            <td>
                                @if($don->statut === 'en_attente')
                                <form method="POST" action="{{ route('admin.dons.valider',$don) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-success" title="Valider"><i class="bi bi-check"></i></button></form>
                                <form method="POST" action="{{ route('admin.dons.rejeter',$don) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-danger" title="Rejeter"><i class="bi bi-x"></i></button></form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-600 mb-0">Derniers inscrits</h6>
                <a href="{{ route('admin.utilisateurs') }}" class="btn btn-sm btn-outline-success">Voir tout</a>
            </div>
            @foreach($recent_users as $user)
            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#e8f5e9;color:#2E7D5E;font-weight:700">{{ substr($user->prenom,0,1) }}</div>
                <div class="flex-grow-1">
                    <strong style="font-size:.9rem">{{ $user->full_name }}</strong>
                    <div style="font-size:.8rem;color:#888">{{ $user->email }}</div>
                </div>
                <span class="badge {{ $user->is_active?'bg-success':'bg-danger' }}">{{ $user->is_active?'Actif':'Inactif' }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
