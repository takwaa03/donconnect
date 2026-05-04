<?php $__env->startSection('title','Accueil'); ?>
<?php $__env->startSection('content'); ?>
<div class="hero">
    <div class="container text-center">
        <h1 class="mb-3"><i class="bi bi-gift-fill me-3"></i>DonConnect</h1>
        <p class="lead mb-4" style="opacity:.9;font-size:1.2rem">Donnez une seconde vie à vos objets. Trouvez ce dont vous avez besoin, gratuitement.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="<?php echo e(route('carte')); ?>" class="btn btn-light btn-lg rounded-pill px-5"><i class="bi bi-map me-2"></i>Voir la carte</a>
            <?php if(auth()->guard()->guest()): ?><a href="<?php echo e(route('register')); ?>" class="btn btn-outline-light btn-lg rounded-pill px-5"><i class="bi bi-person-plus me-2"></i>Rejoindre</a><?php endif; ?>
        </div>
    </div>
</div>

<div class="container my-5">
    <form method="GET" action="<?php echo e(route('home')); ?>" class="row g-3 align-items-center">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0" name="search" placeholder="Rechercher un don..." value="<?php echo e(request('search')); ?>">
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="categorie">
                <option value="">Toutes les catégories</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($cat); ?>" <?php echo e(request('categorie')==$cat?'selected':''); ?>><?php echo e($cat); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-3"><input type="text" class="form-control" name="ville" placeholder="Ville..." value="<?php echo e(request('ville')); ?>"></div>
        <div class="col-md-1"><button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i></button></div>
    </form>
</div>

<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-600 mb-0" style="color:#1A1A2E"><i class="bi bi-gift me-2" style="color:#4CAF82"></i><?php echo e($dons->total()); ?> don(s) disponible(s)</h4>
    </div>
    <?php if($dons->isEmpty()): ?>
        <div class="text-center py-5"><i class="bi bi-inbox" style="font-size:4rem;color:#ccc"></i><h5 class="mt-3 text-muted">Aucun don trouvé</h5></div>
    <?php else: ?>
        <div class="row g-4">
            <?php $__currentLoopData = $dons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $don): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 col-lg-3">
                <div class="card h-100">
                    <?php if($don->image): ?>
                        <img src="<?php echo e(asset('storage/'.$don->image)); ?>" alt="<?php echo e($don->titre); ?>" class="don-img">
                    <?php else: ?>
                        <div class="don-img d-flex align-items-center justify-content-center" style="background:linear-gradient(135deg,#e8f5e9,#c8e6c9)">
                            <i class="bi bi-gift" style="font-size:3rem;color:#4CAF82"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge-cat"><?php echo e($don->categorie); ?></span>
                            <?php if($don->ville): ?><small class="text-muted"><i class="bi bi-geo-alt me-1"></i><?php echo e($don->ville); ?></small><?php endif; ?>
                        </div>
                        <h6 class="fw-600 mb-2"><?php echo e($don->titre); ?></h6>
                        <p class="text-muted small flex-grow-1"><?php echo e(Str::limit($don->description,80)); ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <small class="text-muted">
                                    <i class="bi bi-person-circle me-1"></i>
                                    <?php if($don->is_anonymous): ?>
                                        <em>Anonyme</em>
                                    <?php else: ?>
                                        <?php echo e($don->user->prenom); ?>

                                    <?php endif; ?>
                                </small>
                                <?php if($don->is_anonymous): ?>
                                    <span class="badge bg-secondary ms-1" style="font-size:.65rem"><i class="bi bi-incognito"></i></span>
                                <?php endif; ?>
                            </div>
                            <a href="<?php echo e(route('dons.show',$don)); ?>" class="btn btn-primary btn-sm rounded-pill px-3">Voir <i class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="mt-4 d-flex justify-content-center"><?php echo e($dons->withQueryString()->links()); ?></div>
    <?php endif; ?>
</div>

<?php if($dons_carte->count() > 0): ?>
<div class="container-fluid px-4 pb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-600" style="color:#1A1A2E"><i class="bi bi-map me-2" style="color:#4CAF82"></i>Dons sur la carte</h4>
        <a href="<?php echo e(route('carte')); ?>" class="btn btn-outline-primary">Voir la carte complète</a>
    </div>
    <div id="miniMap" style="height:350px;border-radius:16px;overflow:hidden"></div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
<?php if($dons_carte->count() > 0): ?>
const donsData = <?php echo json_encode($dons_carte, 15, 512) ?>;
const miniMap = L.map('miniMap').setView([33.8869,9.5375],6);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(miniMap);
const gIcon = L.divIcon({html:'<div style="background:#2E7D5E;width:14px;height:14px;border-radius:50%;border:2px solid white;box-shadow:0 2px 6px rgba(0,0,0,0.3)"></div>',className:'',iconSize:[14,14],iconAnchor:[7,7]});
donsData.forEach(d=>{
    if(d.latitude&&d.longitude){
        const label = d.is_anonymous ? 'Anonyme' : d.titre;
        L.marker([d.latitude,d.longitude],{icon:gIcon}).addTo(miniMap)
         .bindPopup(`<strong>${d.titre}</strong><br><small>${d.is_anonymous?'<em>Anonyme</em>':''} ${d.ville||''}</small><br><a href="/dons/${d.id}" class="btn btn-sm mt-1" style="background:#2E7D5E;color:#fff;border-radius:6px;font-size:.8rem">Voir</a>`);
    }
});
<?php endif; ?>
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/visiteur/index.blade.php ENDPATH**/ ?>