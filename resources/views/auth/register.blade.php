@extends('layouts.app')
@section('title',"S'inscrire")
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="text-center mb-4">
                <h2 class="fw-700" style="color:#1A1A2E"><i class="bi bi-gift-fill me-2" style="color:#4CAF82"></i>DonConnect</h2>
                <p class="text-muted">Créez votre compte gratuitement</p>
            </div>
            <div class="card p-4">
                @if($errors->any())
                    <div class="alert alert-danger">@foreach($errors->all() as $e)<div><i class="bi bi-x-circle me-2"></i>{{ $e }}</div>@endforeach</div>
                @endif
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label fw-500">Prénom *</label><input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}" required></div>
                        <div class="col-md-6 mb-3"><label class="form-label fw-500">Nom *</label><input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required></div>
                    </div>
                    <div class="mb-3"><label class="form-label fw-500">Email *</label>
                        <div class="input-group"><span class="input-group-text"><i class="bi bi-envelope"></i></span><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
                    </div>
                    <div class="mb-3"><label class="form-label fw-500">Téléphone</label>
                        <div class="input-group"><span class="input-group-text"><i class="bi bi-telephone"></i></span><input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}"></div>
                    </div>
                    <div class="mb-3"><label class="form-label fw-500">Mot de passe *</label>
                        <div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span><input type="password" name="password" class="form-control" required></div>
                    </div>
                    <div class="mb-4"><label class="form-label fw-500">Confirmer le mot de passe *</label>
                        <div class="input-group"><span class="input-group-text"><i class="bi bi-lock-fill"></i></span><input type="password" name="password_confirmation" class="form-control" required></div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg"><i class="bi bi-person-check me-2"></i>Créer mon compte</button>
                </form>
                <hr><p class="text-center mb-0">Déjà un compte ? <a href="{{ route('login') }}" style="color:#2E7D5E;font-weight:600">Se connecter</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
