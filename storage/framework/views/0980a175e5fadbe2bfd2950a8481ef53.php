<?php $__env->startSection('title','Nouvelle Réclamation'); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="<?php echo e(route('etudiant.reclamations')); ?>" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left"></i></a>
                <h3 class="fw-700 mb-0" style="color:#1A1A2E">Nouvelle réclamation</h3>
            </div>
            <div class="card p-4">
                <?php if($errors->any()): ?><div class="alert alert-danger"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
                <form method="POST" action="<?php echo e(route('etudiant.reclamations.publier')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3"><label class="form-label fw-500">Sujet *</label><input type="text" name="sujet" class="form-control" value="<?php echo e(old('sujet')); ?>" required placeholder="Décrivez brièvement le problème"></div>
                    <div class="mb-4"><label class="form-label fw-500">Message *</label><textarea name="message" class="form-control" rows="6" required placeholder="Expliquez votre réclamation..."><?php echo e(old('message')); ?></textarea></div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg"><i class="bi bi-send me-2"></i>Envoyer</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/etudiant/creer-reclamation.blade.php ENDPATH**/ ?>