@extends('layouts.app')
@section('title','Carte des dons')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-4 col-lg-3">
            <div class="card p-3 mb-3" style="position:sticky;top:80px;max-height:calc(100vh - 100px);overflow-y:auto">
                <h6 class="fw-600 mb-3"><i class="bi bi-list-ul me-2" style="color:#2E7D5E"></i>{{ $dons->count() }} don(s)</h6>
                @foreach($dons as $don)
                <div class="card mb-2 p-2 don-item" style="cursor:pointer;border:1.5px solid transparent;transition:all .2s" data-lat="{{ $don->latitude }}" data-lng="{{ $don->longitude }}" data-id="{{ $don->id }}">
                    <div class="d-flex gap-2">
                        @if($don->image)
                            <img src="{{ asset('storage/'.$don->image) }}" style="width:50px;height:50px;object-fit:cover;border-radius:8px" alt="">
                        @else
                            <div style="width:50px;height:50px;background:#e8f5e9;border-radius:8px;display:flex;align-items:center;justify-content:center"><i class="bi bi-gift" style="color:#4CAF82"></i></div>
                        @endif
                        <div><strong style="font-size:.85rem">{{ Str::limit($don->titre,30) }}</strong><div style="font-size:.75rem;color:#888"><i class="bi bi-geo-alt me-1"></i>{{ $don->ville }}</div></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="col-md-8 col-lg-9">
            <div id="map" style="height:calc(100vh - 120px);border-radius:16px"></div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
const dons=@json($dons);
const map=L.map('map').setView([33.8869,9.5375],6);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(map);
const markers={};
const icon=L.divIcon({html:'<div style="background:#2E7D5E;width:18px;height:18px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,0.3)"></div>',className:'',iconSize:[18,18],iconAnchor:[9,9],popupAnchor:[0,-9]});
dons.forEach(d=>{
    if(d.latitude&&d.longitude){
        const m=L.marker([d.latitude,d.longitude],{icon}).addTo(map);
        const img=d.image?`<img src="/storage/${d.image}" style="width:100%;height:100px;object-fit:cover;border-radius:8px;margin-bottom:8px">`:'';
        m.bindPopup(`<div style="width:180px">${img}<strong>${d.titre}</strong><br><small style="color:#888">${d.ville||''}</small><br><a href="/dons/${d.id}" class="btn btn-sm mt-2" style="background:#2E7D5E;color:#fff;border-radius:6px;font-size:.8rem">Voir le don</a></div>`);
        markers[d.id]=m;
    }
});
document.querySelectorAll('.don-item').forEach(el=>{
    el.addEventListener('click',()=>{
        const lat=parseFloat(el.dataset.lat),lng=parseFloat(el.dataset.lng),id=el.dataset.id;
        if(lat&&lng){map.setView([lat,lng],14);if(markers[id])markers[id].openPopup();}
        document.querySelectorAll('.don-item').forEach(i=>i.style.borderColor='transparent');
        el.style.borderColor='#2E7D5E';
    });
});
</script>
@endsection
