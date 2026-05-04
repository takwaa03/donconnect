@extends('layouts.app')
@section('title','Modifier le don')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('etudiant.mes-dons') }}" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left me-1"></i>Retour</a>
                <h3 class="fw-700 mb-0" style="color:#1A1A2E">Modifier le don</h3>
            </div>
            <div class="card p-4">
                @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
                <form method="POST" action="{{ route('etudiant.dons.update',$don) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">

                        {{-- MODE ANONYME --}}
                        <div class="col-12">
                            <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background:#f0faf5;border:1.5px solid #c8e6c9">
                                <div>
                                    <strong><i class="bi bi-incognito me-2" style="color:#2E7D5E"></i>Mode anonyme</strong>
                                    <div style="font-size:.85rem;color:#666">Votre nom ne sera pas affiché publiquement.</div>
                                </div>
                                <div class="form-check form-switch mb-0 ms-3">
                                    <input class="form-check-input" type="checkbox" name="is_anonymous" id="isAnon" value="1" {{ old('is_anonymous', $don->is_anonymous) ? 'checked' : '' }} style="width:2.5rem;height:1.3rem;cursor:pointer">
                                    <label class="form-check-label fw-500" for="isAnon" id="anonLabel">{{ $don->is_anonymous ? 'Activé' : 'Désactivé' }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12"><label class="form-label fw-500">Titre *</label><input type="text" name="titre" class="form-control" value="{{ old('titre',$don->titre) }}" required></div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Catégorie *</label>
                            <select name="categorie" class="form-select" required>
                                @foreach(['Électronique','Vêtements','Livres','Mobilier','Sport','Jeux','Cuisine','Outils','Autre'] as $c)
                                    <option value="{{ $c }}" {{ old('categorie',$don->categorie)==$c?'selected':'' }}>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">État *</label>
                            <select name="etat_objet" class="form-select" required>
                                <option value="neuf" {{ old('etat_objet',$don->etat_objet)=='neuf'?'selected':'' }}>Neuf</option>
                                <option value="bon_etat" {{ old('etat_objet',$don->etat_objet)=='bon_etat'?'selected':'' }}>Bon état</option>
                                <option value="acceptable" {{ old('etat_objet',$don->etat_objet)=='acceptable'?'selected':'' }}>Acceptable</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label fw-500">Description *</label><textarea name="description" class="form-control" rows="4" required>{{ old('description',$don->description) }}</textarea></div>
                        <div class="col-md-6"><label class="form-label fw-500">Ville *</label><input type="text" name="ville" class="form-control" value="{{ old('ville',$don->ville) }}" required></div>
                        <div class="col-md-6"><label class="form-label fw-500">Nouvelle photo</label><input type="file" name="image" class="form-control" accept="image/*"></div>
                        @if($don->image)<div class="col-12"><label class="form-label text-muted">Photo actuelle :</label><img src="{{ asset('storage/'.$don->image) }}" style="max-height:150px;border-radius:10px" class="d-block"></div>@endif
                        <input type="hidden" name="latitude" id="lat" value="{{ old('latitude',$don->latitude) }}">
                        <input type="hidden" name="longitude" id="lng" value="{{ old('longitude',$don->longitude) }}">
                        <div class="col-12">
                            <label class="form-label fw-500"><i class="bi bi-geo-alt me-1" style="color:#2E7D5E"></i>Localisation <small class="text-muted">(cliquez pour modifier)</small></label>
                            <div id="mapPicker" style="height:250px;border-radius:12px;border:1.5px solid #e0e0e0"></div>
                        </div>
                        <div class="col-12 d-flex gap-3">
                            <button type="submit" class="btn btn-primary px-5"><i class="bi bi-check-circle me-2"></i>Mettre à jour</button>
                            <a href="{{ route('etudiant.mes-dons') }}" class="btn btn-outline-secondary px-4">Annuler</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
const anonChk = document.getElementById('isAnon');
const anonLbl = document.getElementById('anonLabel');
anonChk.addEventListener('change', () => { anonLbl.textContent = anonChk.checked ? 'Activé' : 'Désactivé'; });
const iLat={{ $don->latitude ?? 33.8869 }},iLng={{ $don->longitude ?? 9.5375 }};
const map=L.map('mapPicker').setView([iLat,iLng],{{ $don->latitude?13:6 }});
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
let marker=@if($don->latitude)L.marker([iLat,iLng]).addTo(map)@else null @endif;
map.on('click',function(e){
    const{lat,lng}=e.latlng;if(marker)map.removeLayer(marker);
    marker=L.marker([lat,lng]).addTo(map);
    document.getElementById('lat').value=lat.toFixed(8);document.getElementById('lng').value=lng.toFixed(8);
});
</script>
@endsection
