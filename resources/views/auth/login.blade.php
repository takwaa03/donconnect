@extends('layouts.app')
@section('title','Connexion')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="text-center mb-4">
                <h2 class="fw-700" style="color:#1A1A2E"><i class="bi bi-gift-fill me-2" style="color:#4CAF82"></i>DonConnect</h2>
                <p class="text-muted">Connectez-vous à votre compte</p>
            </div>
            <div class="card p-4">
                @if($errors->any())
                    <div class="alert alert-danger py-2">@foreach($errors->all() as $e)<div><i class="bi bi-exclamation-circle me-2"></i>{{ $e }}</div>@endforeach</div>
                @endif
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-500">Email</label>
                        <div class="input-group"><span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-500">Mot de passe</label>
                        <div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" required></div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" name="remember" id="rem">
                        <label class="form-check-label" for="rem">Se souvenir de moi</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg"><i class="bi bi-box-arrow-in-right me-2"></i>Se connecter</button>
                </form>
                <hr>
                <p class="text-center mb-0">Pas de compte ? <a href="{{ route('register') }}" style="color:#2E7D5E;font-weight:600">S'inscrire</a></p>
            </div>
            <div class="card mt-3 p-3" style="background:#f0faf5;border:1.5px solid #c8e6c9">
                <h6 class="fw-600 mb-2" style="color:#2E7D5E"><i class="bi bi-info-circle me-2"></i>Comptes de démonstration</h6>
                <small class="text-muted"><strong>Admin :</strong> admin@donconnect.com / password<br><strong>Étudiant :</strong> etudiant@donconnect.com / password</small>
            </div>
        </div>
    </div>
</div>
@endsection
