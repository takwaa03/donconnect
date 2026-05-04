<?php $__env->startSection('title','Mes Réclamations'); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-700 mb-0" style="color:#1A1A2E"><i class="bi bi-chat-left-text me-2" style="color:#4CAF82"></i>Mes réclamations</h3>
        <a href="<?php echo e(route('etudiant.reclamations.creer')); ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Nouvelle réclamation</a>
    </div>
    <?php $__empty_1 = true; $__currentLoopData = $reclamations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card mb-3 p-4">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <h6 class="fw-600 mb-0"><?php echo e($rec->sujet); ?></h6>
            <?php echo $rec->statut_badge; ?>

        </div>
        <p class="text-muted" style="font-size:.9rem"><?php echo e($rec->message); ?></p>
        <?php if($rec->reponse_admin): ?><div class="alert alert-success py-2"><strong><i class="bi bi-reply me-2"></i>Réponse :</strong> <?php echo e($rec->reponse_admin); ?></div><?php endif; ?>
        <small class="text-muted"><i class="bi bi-calendar me-1"></i><?php echo e($rec->created_at->format('d/m/Y')); ?></small>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="text-center py-5"><i class="bi bi-chat-left-text" style="font-size:4rem;color:#ccc"></i><h5 class="mt-3 text-muted">Aucune réclamation</h5></div>
    <?php endif; ?>
    <div class="mt-3"><?php echo e($reclamations->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_v2\donconnect\resources\views/etudiant/reclamations.blade.php ENDPATH**/ ?>