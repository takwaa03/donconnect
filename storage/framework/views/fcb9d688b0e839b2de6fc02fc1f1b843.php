<?php $__env->startSection('title','Mes Dons'); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-700 mb-0" style="color:#1A1A2E"><i class="bi bi-gift me-2" style="color:#4CAF82"></i>Mes dons</h3>
        <a href="<?php echo e(route('etudiant.dons.creer')); ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Publier un don</a>
    </div>
    <?php if($dons->isEmpty()): ?>
        <div class="text-center py-5">
            <i class="bi bi-gift" style="font-size:5rem;color:#ccc"></i>
            <h5 class="mt-3 text-muted">Vous n'avez pas encore publié de don</h5>
            <a href="<?php echo e(route('etudiant.dons.creer')); ?>" class="btn btn-primary mt-3">Publier mon premier don</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php $__currentLoopData = $dons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $don): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <?php if($don->image): ?><img src="<?php echo e(asset('storage/'.$don->image)); ?>" class="don-img" alt="">
                    <?php else: ?><div class="don-img d-flex align-items-center justify-content-center" style="background:#e8f5e9"><i class="bi bi-gift" style="font-size:3rem;color:#4CAF82"></i></div><?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex gap-1 flex-wrap">
                                <span style="font-size:.78rem;background:#e8f5e9;color:#2E7D5E;padding:3px 8px;border-radius:20px"><?php echo e($don->categorie); ?></span>
                                <?php if($don->is_anonymous): ?><span class="badge bg-secondary" style="font-size:.7rem"><i class="bi bi-incognito me-1"></i>Anonyme</span><?php endif; ?>
                            </div>
                            <?php echo $don->statut_badge; ?>

                        </div>
                        <h6 class="fw-600"><?php echo e($don->titre); ?></h6>
                        <p class="text-muted small flex-grow-1"><?php echo e(Str::limit($don->description,70)); ?></p>
                        <?php if($don->reservations_count > 0): ?>
                            <div class="alert alert-info py-1 px-2 mb-2" style="font-size:.8rem">
                                <i class="bi bi-bookmark-fill me-1"></i><?php echo e($don->reservations_count); ?> réservation(s)
                                <a href="<?php echo e(route('etudiant.reservations',$don)); ?>" class="ms-2 text-decoration-none fw-600">Gérer</a>
                            </div>
                        <?php endif; ?>
                        <div class="d-flex gap-2 mt-2">
                            <a href="<?php echo e(route('etudiant.dons.edit',$don)); ?>" class="btn btn-sm btn-outline-primary flex-fill"><i class="bi bi-pencil me-1"></i>Modifier</a>
                            <form method="POST" action="<?php echo e(route('etudiant.dons.supprimer',$don)); ?>" onsubmit="return confirm('Supprimer ce don ?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="mt-4 d-flex justify-content-center"><?php echo e($dons->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/etudiant/mes-dons.blade.php ENDPATH**/ ?>