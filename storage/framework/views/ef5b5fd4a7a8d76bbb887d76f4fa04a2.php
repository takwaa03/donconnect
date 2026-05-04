<?php $__env->startSection('title','Mon Espace'); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row mb-4">
        <div class="col">
            <h3 class="fw-700" style="color:#1A1A2E">Bonjour, <?php echo e(Auth::user()->prenom); ?> 👋</h3>
            <p class="text-muted">Voici un aperçu de votre activité sur DonConnect</p>
        </div>
        <div class="col-auto">
            <a href="<?php echo e(route('etudiant.dons.creer')); ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Publier un don</a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3"><div class="card p-4 text-center" style="border-top:4px solid #2E7D5E"><h2 class="fw-700" style="color:#2E7D5E"><?php echo e($stats['dons_publies']); ?></h2><p class="text-muted mb-0">Dons publiés</p></div></div>
        <div class="col-md-3"><div class="card p-4 text-center" style="border-top:4px solid #4CAF82"><h2 class="fw-700" style="color:#4CAF82"><?php echo e($stats['dons_valides']); ?></h2><p class="text-muted mb-0">Dons validés</p></div></div>
        <div class="col-md-3"><div class="card p-4 text-center" style="border-top:4px solid #FF8C42"><h2 class="fw-700" style="color:#FF8C42"><?php echo e($stats['reservations']); ?></h2><p class="text-muted mb-0">Réservations</p></div></div>
        <div class="col-md-3"><div class="card p-4 text-center" style="border-top:4px solid #42A5F5"><h2 class="fw-700" style="color:#42A5F5"><?php echo e($stats['reclamations']); ?></h2><p class="text-muted mb-0">Réclamations</p></div></div>
    </div>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-600 mb-0">Mes derniers dons</h6>
                    <a href="<?php echo e(route('etudiant.mes-dons')); ?>" class="btn btn-sm btn-outline-success">Voir tout</a>
                </div>
                <?php $__empty_1 = true; $__currentLoopData = $mes_dons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $don): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                    <?php if($don->image): ?><img src="<?php echo e(asset('storage/'.$don->image)); ?>" style="width:50px;height:50px;object-fit:cover;border-radius:10px">
                    <?php else: ?><div style="width:50px;height:50px;background:#e8f5e9;border-radius:10px;display:flex;align-items:center;justify-content:center"><i class="bi bi-gift" style="color:#4CAF82"></i></div><?php endif; ?>
                    <div class="flex-grow-1">
                        <strong style="font-size:.9rem"><?php echo e($don->titre); ?></strong>
                        <?php if($don->is_anonymous): ?><span class="badge bg-secondary ms-1" style="font-size:.7rem"><i class="bi bi-incognito me-1"></i>Anonyme</span><?php endif; ?>
                        <div style="font-size:.8rem;color:#888"><?php echo e($don->created_at->format('d/m/Y')); ?></div>
                    </div>
                    <?php echo $don->statut_badge; ?>

                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="text-muted text-center py-3">Vous n'avez pas encore publié de don</p><?php endif; ?>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card p-4">
                <h6 class="fw-600 mb-3">Actions rapides</h6>
                <div class="d-grid gap-2">
                    <a href="<?php echo e(route('etudiant.dons.creer')); ?>" class="btn btn-primary text-start"><i class="bi bi-plus-circle me-2"></i>Publier un don</a>
                    <a href="<?php echo e(route('etudiant.mes-dons')); ?>" class="btn btn-outline-success text-start"><i class="bi bi-gift me-2"></i>Mes dons</a>
                    <a href="<?php echo e(route('etudiant.historique-reservations')); ?>" class="btn btn-outline-info text-start"><i class="bi bi-clock-history me-2"></i>Mes réservations</a>
                    <a href="<?php echo e(route('etudiant.reclamations.creer')); ?>" class="btn btn-outline-warning text-start"><i class="bi bi-chat me-2"></i>Faire une réclamation</a>
                    <a  href="<?php echo e(route('etudiant.reclamations')); ?>"  class="btn btn-outline-warning text-start" style="color:#56701e"><i class="bi bi-chat me-2"></i>Mes réclamations</a>
                   
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/etudiant/dashboard.blade.php ENDPATH**/ ?>