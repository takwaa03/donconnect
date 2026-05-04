{{-- profil.blade.php --}}
@extends('layouts.app')
@section('title','Mon Profil')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <h3 class="fw-700 mb-4" style="color:#1A1A2E"><i class="bi bi-person-circle me-2" style="color:#4CAF82"></i>Mon profil</h3>
            <div class="card p-4">
                @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
                <form method="POST" action="{{ route('etudiant.profil.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="text-center mb-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:80px;height:80px;background:#e8f5e9;font-size:2rem;font-weight:700;color:#2E7D5E">{{ substr($user->prenom,0,1) }}</div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label fw-500">Prénom</label><input type="text" name="prenom" class="form-control" value="{{ old('prenom',$user->prenom) }}" required></div>
                        <div class="col-md-6"><label class="form-label fw-500">Nom</label><input type="text" name="nom" class="form-control" value="{{ old('nom',$user->nom) }}" required></div>
                        <div class="col-12"><label class="form-label fw-500">Email</label><input type="email" class="form-control" value="{{ $user->email }}" disabled></div>
                        <div class="col-md-6"><label class="form-label fw-500">Téléphone</label><input type="text" name="telephone" class="form-control" value="{{ old('telephone',$user->telephone) }}"></div>
                        <div class="col-md-6"><label class="form-label fw-500">Adresse</label><input type="text" name="adresse" class="form-control" value="{{ old('adresse',$user->adresse) }}"></div>
                        <div class="col-12"><hr><h6 class="fw-600">Changer le mot de passe</h6></div>
                        <div class="col-md-6"><label class="form-label fw-500">Nouveau mot de passe</label><input type="password" name="password" class="form-control" placeholder="Laisser vide si inchangé"></div>
                        <div class="col-md-6"><label class="form-label fw-500">Confirmer</label><input type="password" name="password_confirmation" class="form-control"></div>
                        <div class="col-12"><button type="submit" class="btn btn-primary px-5"><i class="bi bi-check-circle me-2"></i>Sauvegarder</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
