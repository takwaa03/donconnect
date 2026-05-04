<?php $__env->startSection('title','Modifier le don'); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="<?php echo e(route('etudiant.mes-dons')); ?>" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left me-1"></i>Retour</a>
                <h3 class="fw-700 mb-0" style="color:#1A1A2E">Modifier le don</h3>
            </div>
            <div class="card p-4">
                <?php if($errors->any()): ?><div class="alert alert-danger"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
                <form method="POST" action="<?php echo e(route('etudiant.dons.update',$don)); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <div class="row g-3">

                        
                        <div class="col-12">
                            <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background:#f0faf5;border:1.5px solid #c8e6c9">
                                <div>
                                    <strong><i class="bi bi-incognito me-2" style="color:#2E7D5E"></i>Mode anonyme</strong>
                                    <div style="font-size:.85rem;color:#666">Votre nom ne sera pas affiché publiquement.</div>
                                </div>
                                <div class="form-check form-switch mb-0 ms-3">
                                    <input class="form-check-input" type="checkbox" name="is_anonymous" id="isAnon" value="1" <?php echo e(old('is_anonymous', $don->is_anonymous) ? 'checked' : ''); ?> style="width:2.5rem;height:1.3rem;cursor:pointer">
                                    <label class="form-check-label fw-500" for="isAnon" id="anonLabel"><?php echo e($don->is_anonymous ? 'Activé' : 'Désactivé'); ?></label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12"><label class="form-label fw-500">Titre *</label><input type="text" name="titre" class="form-control" value="<?php echo e(old('titre',$don->titre)); ?>" required></div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Catégorie *</label>
                            <select name="categorie" class="form-select" required>
                                <?php $__currentLoopData = ['Électronique','Vêtements','Livres','Mobilier','Sport','Jeux','Cuisine','Outils','Autre']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($c); ?>" <?php echo e(old('categorie',$don->categorie)==$c?'selected':''); ?>><?php echo e($c); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">État *</label>
                            <select name="etat_objet" class="form-select" required>
                                <option value="neuf" <?php echo e(old('etat_objet',$don->etat_objet)=='neuf'?'selected':''); ?>>Neuf</option>
                                <option value="bon_etat" <?php echo e(old('etat_objet',$don->etat_objet)=='bon_etat'?'selected':''); ?>>Bon état</option>
                                <option value="acceptable" <?php echo e(old('etat_objet',$don->etat_objet)=='acceptable'?'selected':''); ?>>Acceptable</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label fw-500">Description *</label><textarea name="description" class="form-control" rows="4" required><?php echo e(old('description',$don->description)); ?></textarea></div>
                        <div class="col-md-6"><label class="form-label fw-500">Ville *</label><input type="text" name="ville" class="form-control" value="<?php echo e(old('ville',$don->ville)); ?>" required></div>
                        <div class="col-md-6"><label class="form-label fw-500">Nouvelle photo</label><input type="file" name="image" class="form-control" accept="image/*"></div>
                        <?php if($don->image): ?><div class="col-12"><label class="form-label text-muted">Photo actuelle :</label><img src="<?php echo e(asset('storage/'.$don->image)); ?>" style="max-height:150px;border-radius:10px" class="d-block"></div><?php endif; ?>
                        <input type="hidden" name="latitude" id="lat" value="<?php echo e(old('latitude',$don->latitude)); ?>">
                        <input type="hidden" name="longitude" id="lng" value="<?php echo e(old('longitude',$don->longitude)); ?>">
                        <div class="col-12">
                            <label class="form-label fw-500"><i class="bi bi-geo-alt me-1" style="color:#2E7D5E"></i>Localisation <small class="text-muted">(cliquez pour modifier)</small></label>
                            <div id="mapPicker" style="height:250px;border-radius:12px;border:1.5px solid #e0e0e0"></div>
                        </div>
                        <div class="col-12 d-flex gap-3">
                            <button type="submit" class="btn btn-primary px-5"><i class="bi bi-check-circle me-2"></i>Mettre à jour</button>
                            <a href="<?php echo e(route('etudiant.mes-dons')); ?>" class="btn btn-outline-secondary px-4">Annuler</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script>
const anonChk = document.getElementById('isAnon');
const anonLbl = document.getElementById('anonLabel');
anonChk.addEventListener('change', () => { anonLbl.textContent = anonChk.checked ? 'Activé' : 'Désactivé'; });
const iLat=<?php echo e($don->latitude ?? 33.8869); ?>,iLng=<?php echo e($don->longitude ?? 9.5375); ?>;
const map=L.map('mapPicker').setView([iLat,iLng],<?php echo e($don->latitude?13:6); ?>);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
let marker=<?php if($don->latitude): ?>L.marker([iLat,iLng]).addTo(map)<?php else: ?> null <?php endif; ?>;
map.on('click',function(e){
    const{lat,lng}=e.latlng;if(marker)map.removeLayer(marker);
    marker=L.marker([lat,lng]).addTo(map);
    document.getElementById('lat').value=lat.toFixed(8);document.getElementById('lng').value=lng.toFixed(8);
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/etudiant/edit-don.blade.php ENDPATH**/ ?>