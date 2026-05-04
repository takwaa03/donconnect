<?php $__env->startSection('title','Publier un don'); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="<?php echo e(route('etudiant.mes-dons')); ?>" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left me-1"></i>Retour</a>
                <h3 class="fw-700 mb-0" style="color:#1A1A2E">Publier un don</h3>
            </div>
            <div class="card p-4">
                <?php if($errors->any()): ?><div class="alert alert-danger"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><i class="bi bi-x-circle me-2"></i><?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
                <form method="POST" action="<?php echo e(route('etudiant.dons.publier')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3">

                        
                        <div class="col-12">
                            <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background:#f0faf5;border:1.5px solid #c8e6c9">
                                <div>
                                    <strong><i class="bi bi-incognito me-2" style="color:#2E7D5E"></i>Mode anonyme</strong>
                                    <div style="font-size:.85rem;color:#666">Votre nom ne sera pas affiché publiquement sur ce don.</div>
                                </div>
                                <div class="form-check form-switch mb-0 ms-3">
                                    <input class="form-check-input" type="checkbox" name="is_anonymous" id="isAnon" value="1" <?php echo e(old('is_anonymous') ? 'checked' : ''); ?> style="width:2.5rem;height:1.3rem;cursor:pointer">
                                    <label class="form-check-label fw-500" for="isAnon" id="anonLabel">Désactivé</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12"><label class="form-label fw-500">Titre *</label><input type="text" name="titre" class="form-control" value="<?php echo e(old('titre')); ?>" placeholder="Ex: Vélo de ville en bon état" required></div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Catégorie *</label>
                            <select name="categorie" class="form-select" required><option value="">-- Choisir --</option>
                                <?php $__currentLoopData = ['Électronique','Vêtements','Livres','Mobilier','Sport','Jeux','Cuisine','Outils','Autre']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c); ?>" <?php echo e(old('categorie')==$c?'selected':''); ?>><?php echo e($c); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">État *</label>
                            <select name="etat_objet" class="form-select" required>
                                <option value="neuf" <?php echo e(old('etat_objet')=='neuf'?'selected':''); ?>>Neuf</option>
                                <option value="bon_etat" <?php echo e(old('etat_objet','bon_etat')=='bon_etat'?'selected':''); ?>>Bon état</option>
                                <option value="acceptable" <?php echo e(old('etat_objet')=='acceptable'?'selected':''); ?>>Acceptable</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label fw-500">Description *</label><textarea name="description" class="form-control" rows="4" placeholder="Décrivez l'objet..." required><?php echo e(old('description')); ?></textarea></div>
                        <div class="col-md-6"><label class="form-label fw-500">Ville *</label><input type="text" name="ville" class="form-control" value="<?php echo e(old('ville')); ?>" placeholder="Ex: Tunis" required></div>
                        <div class="col-md-6"><label class="form-label fw-500">Photo</label><input type="file" name="image" class="form-control" accept="image/*" id="imgInput"></div>
                        <div class="col-12" id="prevDiv" style="display:none"><img id="prevImg" src="" class="img-fluid rounded-3" style="max-height:200px"></div>
                        <input type="hidden" name="latitude" id="lat" value="<?php echo e(old('latitude')); ?>">
                        <input type="hidden" name="longitude" id="lng" value="<?php echo e(old('longitude')); ?>">
                        <div class="col-12">
                            <label class="form-label fw-500"><i class="bi bi-geo-alt me-1" style="color:#2E7D5E"></i>Localisation <small class="text-muted">(cliquez sur la carte)</small></label>
                            <div id="mapPicker" style="height:280px;border-radius:12px;border:1.5px solid #e0e0e0"></div>
                            <small class="text-muted mt-1 d-block" id="coordDisplay">Aucune position sélectionnée</small>
                        </div>
                        <div class="col-12 mt-2"><button type="submit" class="btn btn-primary btn-lg px-5"><i class="bi bi-send me-2"></i>Publier le don</button></div>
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
anonLbl.textContent = anonChk.checked ? 'Activé' : 'Désactivé';
anonChk.addEventListener('change', () => { anonLbl.textContent = anonChk.checked ? 'Activé' : 'Désactivé'; });

document.getElementById('imgInput').addEventListener('change',function(e){
    const f=e.target.files[0];if(f){const r=new FileReader();r.onload=e=>{document.getElementById('prevImg').src=e.target.result;document.getElementById('prevDiv').style.display='block'};r.readAsDataURL(f)}
});
const map=L.map('mapPicker').setView([33.8869,9.5375],6);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(map);
let marker=null;
map.on('click',function(e){
    const{lat,lng}=e.latlng;if(marker)map.removeLayer(marker);
    marker=L.marker([lat,lng]).addTo(map);
    document.getElementById('lat').value=lat.toFixed(8);document.getElementById('lng').value=lng.toFixed(8);
    document.getElementById('coordDisplay').textContent=`Position : ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/etudiant/creer-don.blade.php ENDPATH**/ ?>