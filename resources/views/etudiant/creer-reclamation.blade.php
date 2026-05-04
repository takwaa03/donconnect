@extends('layouts.app')
@section('title','Nouvelle Réclamation')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('etudiant.reclamations') }}" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left"></i></a>
                <h3 class="fw-700 mb-0" style="color:#1A1A2E">Nouvelle réclamation</h3>
            </div>
            <div class="card p-4">
                @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
                <form method="POST" action="{{ route('etudiant.reclamations.publier') }}">
                    @csrf
                    <div class="mb-3"><label class="form-label fw-500">Sujet *</label><input type="text" name="sujet" class="form-control" value="{{ old('sujet') }}" required placeholder="Décrivez brièvement le problème"></div>
                    <div class="mb-4"><label class="form-label fw-500">Message *</label><textarea name="message" class="form-control" rows="6" required placeholder="Expliquez votre réclamation...">{{ old('message') }}</textarea></div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg"><i class="bi bi-send me-2"></i>Envoyer</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
